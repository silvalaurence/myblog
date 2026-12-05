<x-app-layout>
    @php
        $fromFeed = request()->query('from') === 'feed';
        $feedPage = request()->integer('page', 1);
        $backUrl = $fromFeed ? route('dashboard', [
            'feed' => request()->query('feed') === 'mine' ? 'mine' : null,
            'page' => $feedPage > 1 ? $feedPage : null,
        ]) : route('posts.index');
    @endphp

    <div
        @if ($fromFeed) data-instant-history @endif
        class="mx-auto w-full max-w-[600px] px-4 py-8 sm:px-6 sm:py-10"
        style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Segoe UI', sans-serif;"
    >
        <a href="{{ $backUrl }}" @if ($fromFeed) data-no-page-transition @endif class="inline-flex items-center gap-1.5 text-[14px] font-semibold text-violet-600 hover:underline">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
            </svg>
            {{ $fromFeed ? __('Back to feed') : __('Back to posts') }}
        </a>

        @if (session('status'))
            <p class="mb-4 mt-4 rounded-2xl bg-[#e8f8ee] px-4 py-3 text-[14px] font-medium text-[#1d7a3a]">
                {{ session('status') }}
            </p>
        @endif

        <article
            class="mt-4 border border-[#eff3f4] bg-white px-4 py-3"
            x-data="{ editing: false }"
        >
            <div class="flex gap-3">
                <span class="h-11 w-11 shrink-0 overflow-hidden rounded-full bg-[#cfd9de]" aria-hidden="true">
                    <svg viewBox="0 0 40 40" class="h-full w-full">
                        <circle cx="20" cy="14.5" r="6.5" fill="#ffffff" opacity="0.95" />
                        <path d="M6.5 35.5c1.8-6.8 7-10.2 13.5-10.2s11.7 3.4 13.5 10.2Z" fill="#ffffff" opacity="0.95" />
                    </svg>
                </span>

                <div class="min-w-0 flex-1">
                    <div class="flex items-baseline gap-1.5">
                        <span class="truncate text-[15px] font-bold text-[#0f1419]">
                            {{ $post->user->name }}
                        </span>
                        <span class="truncate text-[14px] text-[#536471]">
                            {{ '@'.strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $post->user->name) ?? '') }}
                        </span>
                    </div>

                    <p x-show="!editing" class="mt-1 text-[16px] leading-relaxed text-[#0f1419] [overflow-wrap:anywhere]">
                        {{ $post->description }}
                    </p>

                    @if ((int) $post->user_id === (int) auth()->id())
                        <form
                            x-show="editing"
                            x-cloak
                            method="post"
                            action="{{ route('posts.update', $post) }}"
                            class="mt-1"
                        >
                            @csrf
                            @method('put')

                            <textarea
                                id="description"
                                name="description"
                                rows="3"
                                maxlength="255"
                                required
                                autofocus
                                class="w-full rounded-xl border border-input bg-transparent px-3 py-2 text-[15px] shadow-none outline-none focus:border-violet-400 focus:ring-2 focus:ring-violet-500/20"
                            >{{ old('description', $post->description) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />

                            <div class="mt-2 flex items-center justify-end gap-2">
                                <button
                                    type="button"
                                    x-on:click="editing = false"
                                    class="inline-flex h-8 items-center justify-center rounded-full px-4 text-[13px] font-semibold text-[#536471] transition hover:bg-[#f2f2f7]"
                                >
                                    {{ __('Cancel') }}
                                </button>
                                <button type="submit" class="ios-button h-8 px-4 text-[13px]">
                                    {{ __('Save') }}
                                </button>
                            </div>
                        </form>
                    @endif

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-[#e5e5ea] pt-3">
                        <time
                            datetime="{{ $post->created_at?->toISOString() }}"
                            title="{{ $post->created_at?->toISOString() }}"
                            class="text-[13px] text-[#536471]"
                        >
                            {{ $post->created_at?->format('M j, Y · g:i A') }}
                        </time>

                        @if ((int) $post->user_id === (int) auth()->id())
                            <div class="ml-auto flex shrink-0 items-center gap-2">
                                <button
                                    type="button"
                                    x-show="!editing"
                                    x-on:click="editing = true"
                                    class="rounded-full bg-[#f2f2f7] px-3 py-1 text-[12px] font-semibold text-violet-600 transition hover:bg-violet-100"
                                >
                                    {{ __('Edit') }}
                                </button>

                                <form method="post" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('{{ __('Are you sure you want to delete this post?') }}');">
                                    @csrf
                                    @method('delete')
                                    <button
                                        type="submit"
                                        class="rounded-full bg-[#f2f2f7] px-3 py-1 text-[12px] font-semibold text-red-600 transition hover:bg-red-50"
                                    >
                                        {{ __('Delete') }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </article>
    </div>
</x-app-layout>
