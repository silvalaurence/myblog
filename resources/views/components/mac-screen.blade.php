@props(['posts' => null, 'large' => false])

@php
    $screenPosts = $posts ?? [
        ['author' => 'Mira Reyes', 'title' => 'I started keeping a list of co-op games we can finish in one evening. What should go on it?'],
        ['author' => 'Toni Santos', 'title' => 'My favorite setup upgrade was moving the mic closer and turning its gain down. The keyboard sounds much quieter in my clips now.'],
        ['author' => 'Alex Navarro', 'title' => 'I cut a ten-minute gameplay video down to three minutes. The funny bit worked better once we got to it sooner.'],
    ];
@endphp

<div class="[perspective:1400px]">
    <div id="ios-screen" class="screen-3d rounded-[20px] bg-gradient-to-r from-[#ff8a5b] via-[#a855f7] to-[#6d28d9] p-1.5 sm:rounded-[26px] sm:p-2.5 shadow-[0_40px_80px_-30px_rgba(124,58,237,0.55)]">
        <div
            class="overflow-hidden rounded-[15px] bg-[#0c0c0e] sm:rounded-[19px] text-white"
            role="region"
            aria-label="{{ __('Mini myblog') }}"
            x-data="{
                activePost: null,
                trigger: null,
                feedScroll: 0,
                openPost(index, trigger) {
                    this.trigger = trigger;
                    this.feedScroll = this.$refs.viewport.scrollTop;
                    this.activePost = index;
                    this.$nextTick(() => {
                        this.$refs.viewport.scrollTop = 0;
                        this.$refs.back.focus({ preventScroll: true });
                    });
                },
                closePost() {
                    this.activePost = null;
                    this.$nextTick(() => {
                        this.$refs.viewport.scrollTop = this.feedScroll;
                        this.trigger.focus({ preventScroll: true });
                    });
                }
            }"
            x-on:keydown.escape="if (activePost !== null) closePost()"
        >
            <div class="relative flex items-center justify-between px-5 pt-3 text-[11px] text-white/80" aria-hidden="true">
                <span class="font-semibold">9:41</span>
                <div class="absolute left-1/2 top-2 h-[18px] w-[74px] -translate-x-1/2 rounded-full bg-black">
                    <span class="absolute right-1.5 top-1/2 h-[6px] w-[6px] -translate-y-1/2 rounded-full bg-[#0c1016] ring-1 ring-white/10"></span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="h-[9px] w-[14px]" viewBox="0 0 17 11" fill="currentColor">
                        <rect x="0" y="7" width="3" height="4" rx="0.8" />
                        <rect x="4.5" y="5" width="3" height="6" rx="0.8" />
                        <rect x="9" y="2.5" width="3" height="8.5" rx="0.8" />
                        <rect x="13.5" y="0" width="3" height="11" rx="0.8" />
                    </svg>
                    <svg class="h-[10px] w-[13px]" viewBox="0 0 16 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                        <path d="M1.5 4.2a9.5 9.5 0 0 1 13 0" />
                        <path d="M4.2 7a5.6 5.6 0 0 1 7.6 0" />
                        <circle cx="8" cy="10.2" r="1.1" fill="currentColor" stroke="none" />
                    </svg>
                    <svg class="h-[10px] w-[20px]" viewBox="0 0 25 13" fill="none">
                        <rect x="0.5" y="0.5" width="18" height="12" rx="3" stroke="currentColor" stroke-opacity="0.5" />
                        <rect x="2" y="2" width="15" height="9" rx="1.8" fill="currentColor" />
                        <path d="M21 4v5" stroke="currentColor" stroke-opacity="0.5" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-2 border-b border-white/10 px-4 py-3 sm:px-5">
                <div class="flex items-center gap-2.5">
                    <x-application-logo class="size-5 text-[#a855f7]" />
                    <span class="text-sm font-semibold">myblog</span>
                    @if ($posts === null)
                        <span class="rounded-full bg-white/10 px-2.5 py-1 text-xs text-white/75">{{ __('Sample feed') }}</span>
                    @endif
                </div>
                <a href="{{ auth()->check() ? route('posts.create') : route('register') }}" class="inline-flex min-h-11 items-center gap-2 rounded-full sm:min-h-9 bg-violet-600 px-3 text-xs font-semibold text-white hover:bg-violet-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-300">
                    {{ auth()->check() ? __('Write a post') : __('Join myblog') }}
                </a>
            </div>

            <div x-ref="viewport" tabindex="0" role="group" aria-label="{{ __('Scrollable mini feed') }}" @class([
                'mini-feed-viewport max-h-[52svh] overflow-y-auto focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-violet-300 bg-[radial-gradient(60%_80%_at_50%_20%,rgba(124,58,237,0.28),transparent_70%)] px-4 py-3 sm:px-5',
                'h-64 sm:h-80 lg:h-[360px]' => $large,
                'h-[200px] sm:h-[220px]' => ! $large,
            ])>
                <div x-show="activePost === null" class="mx-auto max-w-2xl">
                    <p class="mb-2 text-sm font-semibold text-white/90">{{ __('Latest posts') }}</p>
                    <ul class="overflow-hidden rounded-xl border border-white/10 bg-black/25">
                        @forelse ($screenPosts as $post)
                            <li class="border-b border-white/10 last:border-b-0">
                                <button
                                    type="button"
                                    x-on:click="openPost({{ $loop->index }}, $event.currentTarget)"
                                    class="flex min-h-12 w-full items-start gap-3 px-3 py-2.5 text-left hover:bg-white/10 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-violet-300"
                                >
                                    <span aria-hidden="true" class="grid size-7 shrink-0 place-items-center rounded-full bg-violet-400/25 text-xs font-semibold text-violet-100">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($post['author'], 0, 1)) }}
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-xs font-semibold text-white">{{ $post['author'] }}</span>
                                        <span class="mt-0.5 line-clamp-2 break-words text-xs leading-normal text-white/75">{{ $post['title'] }}</span>
                                    </span>
                                    <svg aria-hidden="true" class="mt-1 size-4 shrink-0 text-violet-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6" /></svg>
                                </button>
                            </li>
                        @empty
                            <li class="px-3 py-6 text-sm text-white/75">{{ __('No posts yet.') }}</li>
                        @endforelse
                    </ul>
                </div>

                <div x-show="activePost !== null" style="display: none" class="mx-auto max-w-2xl">
                    <button type="button" x-ref="back" x-on:click="closePost()" class="mb-3 inline-flex min-h-11 items-center gap-2 rounded-md sm:min-h-9 px-2 text-sm font-medium text-violet-200 hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-violet-300">
                        <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6" /></svg>
                        {{ __('Back to mini feed') }}
                    </button>

                    @foreach ($screenPosts as $post)
                        <article x-show="activePost === {{ $loop->index }}" class="rounded-xl border border-white/10 bg-black/25 p-4">
                            <p class="break-words text-sm font-semibold">{{ $post['author'] }}</p>
                            @if (! empty($post['date']))
                                <time datetime="{{ $post['createdAt'] }}" class="mt-1 block text-xs text-white/70">{{ $post['date'] }}</time>
                            @endif
                            <p class="mt-3 whitespace-pre-wrap break-words text-sm leading-relaxed text-white/90">{{ $post['title'] }}</p>
                            @if (! empty($post['url']))
                                <a href="{{ $post['url'] }}" class="mt-2 inline-flex min-h-11 items-center rounded text-xs font-semibold text-violet-200 sm:min-h-9 hover:underline focus-visible:outline-2 focus-visible:outline-violet-300">{{ __('Open full post') }}</a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
