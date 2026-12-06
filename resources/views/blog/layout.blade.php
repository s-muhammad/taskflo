@php
    $siteLogo = setting('site_logo');
@endphp
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'وبلاگ ' . setting('site_title'))</title>
    <meta name="description" content="@yield('meta_description', 'وبلاگ ' . setting('site_title'))">
    <meta name="robots" content="@yield('robots', 'noindex, nofollow')">
    @vite(['resources/js/app.js','resources/css/app.css'])
    <link href="{{asset('/font/vazir-font-v16.1.0/Vazir.woff')}}" rel="stylesheet">
    <style>
        body { font-family: 'Vazirmatn', sans-serif; }

        .article-content h2 {
            font-size: 1.15rem;
            font-weight: 800;
            color: #1e1b4b;
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }
        .article-content h3 {
            font-size: 1rem;
            font-weight: 700;
            color: #312e81;
            margin-top: 1.25rem;
            margin-bottom: 0.4rem;
            line-height: 1.5;
        }
        .article-content p {
            margin-bottom: 0.875rem;
            line-height: 1.85;
        }
        .article-content strong {
            font-weight: 700;
            color: #4f46e5;
        }
        .article-content ul, .article-content ol {
            padding-right: 1.25rem;
            margin-bottom: 1.125rem;
        }
        .article-content li {
            margin-bottom: 0.3rem;
            line-height: 1.8;
        }
        .article-content blockquote {
            border-right: 4px solid #818cf8;
            background: #eef2ff;
            padding: 0.875rem 1.125rem;
            margin: 1rem 0;
            border-radius: 0 12px 12px 0;
            color: #374151;
            font-style: italic;
        }
        .article-content a {
            color: #4f46e5;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .article-content a:hover {
            color: #3730a3;
        }
        .article-content img {
            display: block;
            width: 100%;
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            margin: 1rem 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .article-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.25rem 0;
            border-radius: 12px;
            overflow: hidden;
        }
        .article-content th {
            background: #eef2ff;
            color: #312e81;
            font-weight: 700;
            padding: 0.75rem 1rem;
            text-align: right;
            border: 1px solid #e0e7ff;
        }
        .article-content td {
            padding: 0.625rem 1rem;
            border: 1px solid #e5e7eb;
        }
        .article-content tr:nth-child(even) {
            background: #f9fafb;
        }
    </style>
    @stack('head')
</head>
<body class="bg-gray-50 text-gray-900 antialiased selection:bg-indigo-200 selection:text-indigo-900 overflow-x-hidden">

<!-- Navigation -->
<nav class="bg-white/70 backdrop-blur-xl sticky top-0 z-50 border-b border-gray-100/80 shadow-sm shadow-gray-100/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-10">
                <a href="{{url('/')}}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center overflow-hidden shrink-0 {{ $siteLogo ? '' : 'bg-gradient-to-br from-indigo-500 to-indigo-700 text-white font-black text-lg shadow-lg shadow-indigo-500/25 group-hover:shadow-indigo-500/40 transition-shadow' }}">
                        @if($siteLogo)
                            <img src="{{ asset($siteLogo) }}" alt="{{ setting('site_title') }}" class="w-full h-full object-contain p-1">
                        @else
                            T
                        @endif
                    </div>
                    <span class="font-extrabold text-lg text-gray-800 tracking-tight hidden sm:block">{{ setting('site_title') }}</span>
                </a>
                <div class="flex items-center gap-1 text-sm font-semibold">
                    <a href="{{url('/')}}" class="px-4 py-2 rounded-xl text-gray-500 hover:text-indigo-600 hover:bg-indigo-50/70 transition-all">صفحه اصلی</a>
                    <a href="{{url('/blog')}}" class="px-4 py-2 rounded-xl bg-indigo-50/80 text-indigo-600 border border-indigo-100">وبلاگ</a>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold shadow-lg shadow-indigo-600/25 hover:shadow-indigo-600/40 hover:-translate-y-0.5 transition-all duration-300">
                    ورود به پنل
                    <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                </a>
            </div>
        </div>
    </div>
</nav>

@yield('main')

<!-- Footer -->
<footer class="bg-gray-900 text-gray-400 mt-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center overflow-hidden shrink-0 {{ $siteLogo ? '' : 'bg-gradient-to-br from-indigo-500 to-indigo-700 text-white font-black text-lg' }}">
                    @if($siteLogo)
                        <img src="{{ asset($siteLogo) }}" alt="{{ setting('site_title') }}" class="w-full h-full object-contain p-1">
                    @else
                        T
                    @endif
                </div>
                <span class="font-extrabold text-lg text-white tracking-tight">{{ setting('site_title') }}</span>
            </div>
            <p class="text-center text-sm text-gray-500">© ۱۴۰۵ تمامی حقوق برای {{ setting('site_title') }} محفوظ است.</p>
            <div class="flex items-center justify-start md:justify-end gap-3">
                @if(setting('social_github'))
                    <a href="{{ setting('social_github') }}" target="_blank" class="w-9 h-9 rounded-xl bg-gray-800 hover:bg-indigo-600 flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </a>
                @endif
                @if(setting('social_linkedin'))
                    <a href="{{ setting('social_linkedin') }}" target="_blank" class="w-9 h-9 rounded-xl bg-gray-800 hover:bg-indigo-600 flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                @endif
                @if(setting('social_instagram'))
                    <a href="{{ setting('social_instagram') }}" target="_blank" class="w-9 h-9 rounded-xl bg-gray-800 hover:bg-indigo-600 flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                @endif
                @if(setting('social_youtube'))
                    <a href="{{ setting('social_youtube') }}" target="_blank" class="w-9 h-9 rounded-xl bg-gray-800 hover:bg-indigo-600 flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                @endif
            </div>
        </div>
    </div>
</footer>

</body>
</html>
