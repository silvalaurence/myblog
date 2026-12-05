<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#08080a">

        @include('layouts.page-title')
        <link rel="icon" type="image/svg+xml" href="{{ asset('myblog-logo.svg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        class="min-h-screen bg-[#f5f5f7] text-[#1d1d1f] antialiased"
        style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Segoe UI', sans-serif;"
    >
        <div class="flex min-h-svh flex-col lg:flex-row">
            <main class="flex min-w-0 flex-1 items-center justify-center bg-white px-4 py-6 sm:px-10 sm:py-10 lg:min-h-svh lg:basis-1/2">
                <div class="w-full max-w-md">
                    <a href="{{ route('home') }}" class="mb-4 inline-flex min-h-11 items-center gap-2 rounded-md text-lg font-bold tracking-tight focus-visible:outline-2 focus-visible:outline-violet-700 lg:hidden">
                        <x-application-logo class="size-7 text-violet-700" />
                        <span>myblog</span>
                    </a>

                    {{ $slot }}
                </div>
            </main>

            <section class="relative flex min-w-0 flex-col justify-center overflow-hidden bg-[#08080a] px-4 py-8 sm:px-6 lg:order-first lg:min-h-svh lg:basis-1/2 lg:px-10 lg:pb-12 lg:pt-24">
                <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                    <div class="absolute inset-0 bg-[radial-gradient(60%_55%_at_15%_10%,rgba(124,58,237,0.14),transparent_70%),radial-gradient(45%_45%_at_85%_15%,rgba(59,130,246,0.10),transparent_70%)]"></div>

                    <div class="live-popups absolute inset-0 hidden lg:block" data-live-popups></div>
                </div>

                <a href="{{ route('home') }}" class="absolute left-8 top-8 z-10 hidden min-h-11 items-center gap-2.5 text-lg font-bold tracking-tight text-white lg:inline-flex">
                    <x-application-logo class="size-8 text-[#a855f7]" />
                    <span>myblog</span>
                </a>

                <div class="mac-screen-tilt relative z-10 mx-auto w-full max-w-[560px]">
                    <x-mac-screen />
                </div>

                <p class="relative z-10 mx-auto mt-5 max-w-md text-center text-[13px] text-white/70 lg:mt-10">
                    {{ __('A community blog for YouTubers, streamers, and gamers.') }}
                </p>
            </section>
        </div>
    </body>
</html>
