@extends('auth.layout')
@section('main')
    <div class="bg-white rounded-2xl sm:rounded-3xl shadow-xl shadow-gray-200/60 p-6 sm:p-8 border border-gray-100">

        <div class="text-center mb-6">
            <h2 class="text-xl sm:text-2xl font-black text-gray-900">ایجاد حساب جدید 🚀</h2>
            <p class="text-gray-500 mt-2 text-sm">چند ثانیه بیشتر تا شروع مدیریت هوشمند کارها</p>
        </div>

        <x-auth.google-button label="ثبت‌نام با گوگل" />

        <div class="flex items-center gap-3 my-5">
            <span class="flex-1 h-px bg-gray-200"></span>
            <span class="text-xs text-gray-400">یا با شماره تلفن</span>
            <span class="flex-1 h-px bg-gray-200"></span>
        </div>

        <div class="bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs leading-6 rounded-xl px-4 py-3 mb-5">
            کد تأیید به شماره تلفنی که وارد می‌کنید ارسال می‌شود.
        </div>

        <form action="{{ route('register.post') }}" method="post" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">نام و نام خانوادگی</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all"
                    placeholder="مثال: علی احمدی"
                >
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">شماره تلفن</label>
                <input
                    type="tel"
                    name="phone"
                    value="{{ old('phone') }}"
                    dir="ltr"
                    inputmode="numeric"
                    class="w-full px-4 py-3 text-right bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all"
                    placeholder="09xxxxxxxxx"
                >
                @error('phone')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">رمز عبور</label>
                <input
                    type="password"
                    name="password"
                    autocomplete="new-password"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all"
                    placeholder="حداقل ۶ کاراکتر"
                >
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full bg-gradient-to-l from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-indigo-500/25 focus:ring-4 focus:ring-indigo-200 transition-all mt-2"
            >
                ایجاد حساب کاربری
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6 sm:mt-8">
            قبلاً ثبت‌نام کرده‌اید؟
            <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline transition-all">وارد شوید</a>
        </p>
    </div>
@endsection
