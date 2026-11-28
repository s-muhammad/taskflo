<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VerificationCode;
use App\Services\AmootSms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ], [
            'identifier.required' => 'شماره تلفن را وارد کنید.',
            'password.required' => 'رمز عبور را وارد کنید.',
        ]);

        $identifier = $this->normalizePhone($credentials['identifier']);

        if (Auth::attempt(['phone' => $identifier, 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            Auth::user()->update([
                'last_activity' => now(),
            ]);

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'identifier' => 'شماره تلفن یا رمز عبور صحیح نیست.',
        ])->withInput($request->only('identifier'));
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge(['phone' => $this->normalizePhone((string) $request->input('phone'))]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users,phone',
            'password' => 'required|string|min:6',
        ], [
            'name.required' => 'نام و نام خانوادگی را وارد کنید.',
            'phone.required' => 'شماره تلفن را وارد کنید.',
            'phone.unique' => 'این شماره تلفن قبلاً ثبت شده است.',
            'password.min' => 'رمز عبور باید حداقل ۶ کاراکتر باشد.',
        ]);

        $phone = $validated['phone'];
        $token = (string) Str::uuid();
        $code = $this->generateCode();
        $data = [
            'name' => $validated['name'],
            'phone' => $phone,
            'password' => $validated['password'],
        ];

        // Invalidate any code that is still pending for the same phone.
        $this->deletePendingCodes('register', [$phone]);

        if (! (new AmootSms)->send($phone, $code)) {
            return back()->withErrors([
                'phone' => 'ارسال پیامک با مشکل مواجه شد. لطفاً بعداً تلاش کنید.',
            ])->withInput();
        }

        $this->storeCode($token, $phone, VerificationCode::CHANNEL_PHONE, $code, 'register', $data);

        session([
            'verify_token' => $token,
            'verify_type' => 'register',
            'verify_destinations' => [
                ['channel' => VerificationCode::CHANNEL_PHONE, 'value' => $phone],
            ],
        ]);

        return redirect()->route('verify.code.form');
    }

    public function verifyCodeForm()
    {
        $token = session('verify_token');
        $type = session('verify_type', 'register');

        if (! $token) {
            return redirect()->route($type === 'reset' ? 'forgot.password.form' : 'register');
        }

        $destinations = session('verify_destinations', []);

        return view('auth.verify-code', compact('destinations', 'type'));
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $token = session('verify_token');
        $type = session('verify_type', 'register');

        if (! $token) {
            return redirect()->route($type === 'reset' ? 'forgot.password.form' : 'register');
        }

        $verification = VerificationCode::where('token', $token)
            ->where('type', $type)
            ->where('expires_at', '>', now())
            ->first();

        if (! $verification || $verification->code !== $request->code) {
            $hasCode = VerificationCode::where('token', $token)->where('type', $type)->exists();

            return back()->withErrors([
                'code' => $hasCode ? 'کد وارد شده نامعتبر یا منقضی شده است.' : 'کد منقضی شده است. لطفاً دوباره تلاش کنید.',
            ]);
        }

        if ($type === 'register') {
            $data = $verification->data;

            User::create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
            ]);

            VerificationCode::where('token', $token)->delete();
            $this->forgetVerificationSession();

            return redirect()->route('login')->with('success', 'ثبت‌نام با موفقیت انجام شد.');
        }

        if ($type === 'reset') {
            $identifier = session('verify_identifier', $verification->identifier);
            $channel = session('verify_channel', $verification->channel);

            VerificationCode::where('token', $token)->delete();
            $this->forgetVerificationSession();

            session([
                'reset_identifier' => $identifier,
                'reset_channel' => $channel,
            ]);

            return redirect()->route('reset.password.form');
        }

        return redirect('/');
    }

    public function forgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
        ], [
            'identifier.required' => 'شماره تلفن را وارد کنید.',
        ]);

        $identifier = $this->normalizePhone((string) $request->identifier);
        $channel = VerificationCode::CHANNEL_PHONE;

        $user = User::where('phone', $identifier)->first();

        if (! $user) {
            return back()->withErrors([
                'identifier' => 'کاربری با این شماره تلفن یافت نشد.',
            ])->withInput($request->only('identifier'));
        }

        $token = (string) Str::uuid();
        $code = $this->generateCode();

        $this->deletePendingCodes('reset', [$identifier]);

        if (! (new AmootSms)->send($identifier, $code)) {
            return back()->withErrors([
                'identifier' => 'ارسال پیامک با مشکل مواجه شد. لطفاً بعداً تلاش کنید.',
            ])->withInput($request->only('identifier'));
        }

        $this->storeCode($token, $identifier, $channel, $code, 'reset');

        session([
            'verify_token' => $token,
            'verify_type' => 'reset',
            'verify_identifier' => $identifier,
            'verify_channel' => $channel,
            'verify_destinations' => [
                ['channel' => $channel, 'value' => $identifier],
            ],
        ]);

        return redirect()->route('verify.code.form');
    }

    public function resetPasswordForm()
    {
        $identifier = session('reset_identifier');

        if (! $identifier) {
            return redirect()->route('forgot.password.form');
        }

        return view('auth.reset-password', compact('identifier'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:6',
        ], [
            'password.min' => 'رمز عبور باید حداقل ۶ کاراکتر باشد.',
        ]);

        $identifier = session('reset_identifier');
        $channel = session('reset_channel', VerificationCode::CHANNEL_PHONE);

        if (! $identifier) {
            return redirect()->route('forgot.password.form');
        }

        User::where($channel, $identifier)->update([
            'password' => Hash::make($request->password),
        ]);

        session()->forget(['reset_identifier', 'reset_channel']);

        return redirect()->route('login')->with('success', 'رمز عبور با موفقیت تغییر کرد.');
    }

    public function redirectToGoogle()
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (! $clientId || ! $clientSecret) {
            return redirect()->route('login')->withErrors([
                'google' => 'ورود با گوگل هنوز پیکربندی نشده است. با شماره تلفن وارد شوید.',
            ]);
        }

        $state = Str::random(40);
        session(['google_oauth_state' => $state]);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $this->googleRedirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function handleGoogleCallback(Request $request)
    {
        $state = (string) $request->session()->pull('google_oauth_state');

        if (! $state || ! hash_equals($state, (string) $request->query('state'))) {
            return redirect()->route('login')->withErrors([
                'google' => 'درخواست ورود با گوگل معتبر نیست. دوباره تلاش کنید.',
            ]);
        }

        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'google' => 'ورود با گوگل لغو شد.',
            ]);
        }

        $code = (string) $request->query('code');

        if ($code === '') {
            return redirect()->route('login')->withErrors([
                'google' => 'کد ورود گوگل دریافت نشد. دوباره تلاش کنید.',
            ]);
        }

        try {
            $tokenResponse = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => $this->googleRedirectUri(),
                'grant_type' => 'authorization_code',
                'code' => $code,
            ]);

            if (! $tokenResponse->successful()) {
                Log::warning('Google token exchange failed', ['response' => $tokenResponse->json()]);

                return redirect()->route('login')->withErrors([
                    'google' => 'ورود با گوگل ناموفق بود. دوباره تلاش کنید.',
                ]);
            }

            $accessToken = $tokenResponse->json('access_token');

            $profileResponse = Http::withToken((string) $accessToken)
                ->timeout(15)
                ->get('https://www.googleapis.com/oauth2/v3/userinfo');

            if (! $profileResponse->successful()) {
                Log::warning('Google profile request failed', ['response' => $profileResponse->json()]);

                return redirect()->route('login')->withErrors([
                    'google' => 'دریافت اطلاعات حساب گوگل ناموفق بود. دوباره تلاش کنید.',
                ]);
            }

            $profile = $profileResponse->json();
            $email = mb_strtolower(trim((string) ($profile['email'] ?? '')));
            $googleId = trim((string) ($profile['sub'] ?? ''));

            if ($email === '' || $googleId === '') {
                return redirect()->route('login')->withErrors([
                    'google' => 'ایمیل حساب گوگل در دسترس نیست. دوباره تلاش کنید.',
                ]);
            }

            $user = User::where('google_id', $googleId)->first()
                ?? User::where('email', $email)->first();

            if ($user) {
                $user->forceFill([
                    'google_id' => $googleId,
                    'email' => $email,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();
            } else {
                $user = User::create([
                    'name' => trim((string) ($profile['name'] ?? '')) ?: Str::before($email, '@'),
                    'email' => $email,
                    'password' => Str::random(40),
                ]);

                $user->forceFill([
                    'google_id' => $googleId,
                    'email_verified_at' => now(),
                ])->save();
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            $user->update(['last_activity' => now()]);

            return redirect()->intended('/');
        } catch (Throwable $e) {
            Log::error('Google login failed', ['message' => $e->getMessage()]);

            return redirect()->route('login')->withErrors([
                'google' => 'ورود با گوگل ناموفق بود. لطفاً دوباره تلاش کنید.',
            ]);
        }
    }

    public function logout()
    {
        auth()->logout();

        return redirect()->intended('/');
    }

    private function googleRedirectUri(): string
    {
        return (string) (config('services.google.redirect') ?: route('google.callback'));
    }

    private function normalizePhone(string $phone): string
    {
        $phone = trim($phone);
        $phone = str_replace(
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            $phone
        );

        $phone = preg_replace('/[^\d+]/', '', $phone) ?? '';

        return match (true) {
            str_starts_with($phone, '+98') => '0'.substr($phone, 3),
            str_starts_with($phone, '0098') => '0'.substr($phone, 4),
            str_starts_with($phone, '98') && strlen($phone) === 12 => '0'.substr($phone, 2),
            default => $phone,
        };
    }

    private function generateCode(): string
    {
        return (string) random_int(100000, 999999);
    }

    private function storeCode(
        string $token,
        string $identifier,
        string $channel,
        string $code,
        string $type,
        ?array $data = null
    ): void {
        VerificationCode::create([
            'token' => $token,
            'identifier' => $identifier,
            'channel' => $channel,
            'code' => $code,
            'type' => $type,
            'data' => $data,
            'expires_at' => now()->addMinutes(5),
        ]);
    }

    private function deletePendingCodes(string $type, array $identifiers): void
    {
        if (empty($identifiers)) {
            return;
        }

        VerificationCode::where('type', $type)
            ->whereIn('identifier', $identifiers)
            ->delete();

        VerificationCode::where('expires_at', '<', now())->delete();
    }

    private function forgetVerificationSession(): void
    {
        session()->forget([
            'verify_token',
            'verify_type',
            'verify_identifier',
            'verify_channel',
            'verify_destinations',
        ]);
    }
}
