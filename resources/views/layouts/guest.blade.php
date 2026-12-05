<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#08080a">

        <title>{{ config('app.name', 'Laravel') }}</title>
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
            <!-- Left: the Mac screen from the landing page -->
            <section
                class="relative flex min-h-[340px] flex-col justify-center overflow-hidden bg-[#08080a] px-6 py-12 lg:min-h-screen lg:w-1/2 lg:px-12"
                x-data="{ live: true }"
            >
                <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                    <div class="absolute inset-0 bg-[radial-gradient(60%_55%_at_15%_10%,rgba(124,58,237,0.14),transparent_70%),radial-gradient(45%_45%_at_85%_15%,rgba(59,130,246,0.10),transparent_70%)]"></div>

                    <div class="live-popups absolute inset-0 hidden lg:block" data-live-popups></div>
                </div>

                <a href="/" class="absolute left-8 top-8 z-10 flex items-center gap-2.5 text-[18px] font-bold tracking-[-0.035em] text-white">
                    <x-application-logo class="h-8 w-8 text-[#a855f7]" />
                    my blog
                </a>

                <div class="mac-screen-tilt relative z-10 mx-auto w-full max-w-[560px]">
                    <x-mac-screen />
                </div>

                <p class="relative z-10 mx-auto mt-10 max-w-md text-center text-[13px] text-white/50">
                    {{ __('Go live on YouTube, Twitch, and any stream key in one click.') }}
                </p>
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
