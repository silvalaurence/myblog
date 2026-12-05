<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ __('A community blog for YouTubers, streamers, and gamers to share updates and find out what others are playing and making.') }}">

        @include('layouts.page-title')
        <link rel="icon" type="image/svg+xml" href="{{ asset('myblog-logo.svg') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/latest-posts.tsx'])
    </head>
    <body class="min-h-screen bg-[#f8f6fb] text-[#241e2c] antialiased">
        <header class="border-b border-[#e6e0ed] bg-white">
            <nav aria-label="{{ __('Main navigation') }}" class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 rounded-md text-lg font-semibold tracking-tight focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-violet-700">
                    <x-application-logo class="size-7 text-violet-700" />
                    <span>myblog</span>
                </a>
                @guest
                    <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-violet-50 focus-visible:outline-2 focus-visible:outline-violet-700">{{ __('Log in') }}</a>
                @endguest
            </nav>
        </header>

        <main class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <section aria-labelledby="community-title" class="border-b border-[#e6e0ed] py-12 sm:py-16 lg:py-20">
                <h1 id="community-title" class="max-w-3xl text-4xl font-semibold leading-tight tracking-tight sm:text-6xl">
                    {{ __('A community blog for creators and gamers') }}
                </h1>
                <p class="mt-4 max-w-xl text-base leading-relaxed text-[#62596f] sm:text-lg">
                    {{ __('A place for YouTubers, streamers, and anyone who loves games. Share what you’re playing or making, ask for advice, and see what others are posting.') }}
                </p>
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="inline-flex min-h-11 items-center rounded-lg bg-violet-700 px-4 text-sm font-semibold text-white hover:bg-violet-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-700">
                        {{ auth()->check() ? __('Open the feed') : __('Join myblog') }}
                    </a>
                    <a href="#latest-posts" class="inline-flex min-h-11 items-center rounded-lg border border-[#e6e0ed] bg-white px-4 text-sm font-semibold text-violet-800 hover:bg-violet-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-700">
                        {{ __('Read latest posts') }}
                    </a>
                </div>
            </section>

            @php
                $latestPostItems = isset($posts) && $posts instanceof \Illuminate\Pagination\AbstractPaginator
                    ? $posts->getCollection()
                    : collect($posts ?? []);

                $latestPostCards = $latestPostItems
                    ->take(6)
                    ->map(fn ($post) => [
                        'id' => $post->id,
                        'title' => $post->description,
                        'author' => $post->user?->name ?? 'Unknown',
                        'date' => $post->created_at?->format('M j, Y · g:i A') ?? '',
                        'createdAt' => $post->created_at?->toISOString() ?? '',
                        'url' => route('posts.show', $post),
                    ])
                    ->values();
            @endphp

            <section id="latest-posts" aria-labelledby="latest-posts-title" class="scroll-mt-6 py-8 sm:py-10">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <h2 id="latest-posts-title" class="text-2xl font-semibold tracking-tight">{{ __('Latest posts') }}</h2>
                    @auth
                        <a href="{{ route('posts.index') }}" class="rounded text-sm font-semibold text-violet-800 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-700">{{ __('View all posts') }}</a>
                    @endauth
                </div>
                <script type="application/json" id="latest-posts-data">@json($latestPostCards)</script>
                <div id="latest-posts-cards">
                    <p class="text-sm text-[#62596f]">{{ __('Loading latest posts…') }}</p>
                </div>
            </section>
        </main>
    </body>
</html>
