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
        <div class="flex min-h-screen flex-col lg:flex-row">
            <section class="flex flex-col justify-between gap-8 bg-[#f3eef9] p-6 text-[#241e2c] sm:p-10 lg:min-h-screen lg:w-1/2 lg:justify-start lg:gap-20 lg:p-12">
                <a href="{{ route('home') }}" class="flex w-fit items-center gap-2 rounded-md text-lg font-semibold tracking-tight focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-violet-700">
                    <x-application-logo class="size-7 text-violet-700" />
                    <span>myblog</span>
                </a>

                <div class="max-w-md">
                    <p class="text-2xl font-semibold leading-tight tracking-tight sm:text-3xl">{{ __('A community blog for creators and gamers') }}</p>
                    <p class="mt-3 text-sm leading-relaxed text-[#62596f] sm:text-base">{{ __('Share what you’re playing or making with other gamers, YouTubers, and streamers.') }}</p>
                </div>
            </section>

            <!-- Right: the form -->
            <main class="flex flex-1 items-center justify-center bg-white px-6 py-12 sm:px-10 lg:w-1/2">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
