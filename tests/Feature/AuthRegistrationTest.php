<?php

use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('registers with a phone number and verifies the sms code', function () {
    Http::fake([
        'portal.amootsms.com/*' => Http::response(['Status' => 1]),
    ]);

    $this->post('/register', [
        'name' => 'کاربر تلفنی',
        'phone' => '09120000001',
        'password' => 'secret123',
    ])->assertRedirect(route('verify.code.form'));

    $verification = VerificationCode::where('identifier', '09120000001')
        ->where('channel', VerificationCode::CHANNEL_PHONE)
        ->first();

    expect($verification)->not->toBeNull();

    $this->post('/verify-code', ['code' => $verification->code])
        ->assertRedirect(route('login'));

    $user = User::where('phone', '09120000001')->first();

    expect($user)->not->toBeNull();
    expect($user->email)->toBeNull();
});

test('requires a phone number to register', function () {
    $this->post('/register', [
        'name' => 'بدون شماره',
        'password' => 'secret123',
    ])->assertSessionHasErrors(['phone']);
});

test('can log in with a phone number', function () {
    $user = User::factory()->create([
        'phone' => '09120000002',
        'email' => null,
        'password' => Hash::make('secret123'),
    ]);

    $this->post('/login', [
        'identifier' => '09120000002',
        'password' => 'secret123',
    ])->assertRedirect('/');

    $this->assertAuthenticatedAs($user);
});

test('can reset the password through a phone code', function () {
    Http::fake([
        'portal.amootsms.com/*' => Http::response(['Status' => 1]),
    ]);

    $user = User::factory()->create([
        'phone' => '09120000003',
        'email' => null,
        'password' => Hash::make('old-password'),
    ]);

    $this->post('/forgot-password', [
        'identifier' => '09120000003',
    ])->assertRedirect(route('verify.code.form'));

    $verification = VerificationCode::where('identifier', '09120000003')
        ->where('type', 'reset')
        ->first();

    expect($verification)->not->toBeNull();

    $this->post('/verify-code', ['code' => $verification->code])
        ->assertRedirect(route('reset.password.form'));

    $this->post('/reset-password', [
        'password' => 'new-password',
    ])->assertRedirect(route('login'));

    expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue();
});

test('creates a new user when logging in with google', function () {
    Http::fake([
        'oauth2.googleapis.com/token' => Http::response(['access_token' => 'fake-token']),
        'www.googleapis.com/oauth2/v3/userinfo' => Http::response([
            'sub' => 'google-user-1',
            'email' => 'google-user@example.com',
            'name' => 'کاربر گوگل',
        ]),
    ]);

    $this->withSession(['google_oauth_state' => 'state-123'])
        ->get('/auth/google/callback?state=state-123&code=fake-code')
        ->assertRedirect('/');

    $this->assertAuthenticated();

    $user = User::where('email', 'google-user@example.com')->first();

    expect($user)->not->toBeNull();
    expect($user->google_id)->toBe('google-user-1');
    expect($user->phone)->toBeNull();
});

test('links an existing phone account when logging in with google', function () {
    Http::fake([
        'oauth2.googleapis.com/token' => Http::response(['access_token' => 'fake-token']),
        'www.googleapis.com/oauth2/v3/userinfo' => Http::response([
            'sub' => 'google-user-2',
            'email' => 'linked-user@example.com',
            'name' => 'کاربر لینک شده',
        ]),
    ]);

    $user = User::factory()->create([
        'phone' => '09120000004',
        'email' => 'linked-user@example.com',
        'google_id' => null,
        'password' => Hash::make('secret123'),
    ]);

    $this->withSession(['google_oauth_state' => 'state-456'])
        ->get('/auth/google/callback?state=state-456&code=fake-code')
        ->assertRedirect('/');

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->google_id)->toBe('google-user-2');
});
