<x-app-layout>
    <div
        data-instant-history
        class="mx-auto w-full max-w-[600px] px-4 py-8 sm:px-6 sm:py-10"
        style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Segoe UI', sans-serif;"
    >
        <div>
            <h1 class="text-[32px] font-bold leading-tight tracking-[-0.02em] text-black sm:text-[34px]">
                {{ __('Posts') }}
            </h1>
            <p class="mt-1 text-[13px] text-[#8e8e93]">
                {{ $posts->total() }} {{ __('posts') }} &middot; {{ __('Latest first') }}
            </p>
        </div>

        <div class="mt-6">
            @if (session('status'))
                <p class="mb-4 rounded-2xl bg-[#e8f8ee] px-4 py-3 text-[14px] font-medium text-[#1d7a3a]">
                    {{ session('status') }}
                </p>
            @endif

            @php
                $feedPosts = $posts->getCollection()->map(fn ($post) => [
                    'id' => $post->id,
                    'title' => $post->description,
                    'author' => $post->user->name,
                    'handle' => '@'.strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $post->user->name) ?? ''),
                    'date' => $post->created_at?->format('M j, Y · g:i A') ?? '',
                    'createdAt' => $post->created_at?->toISOString() ?? '',
                    'url' => route('posts.show', $post),
                    'updateUrl' => route('posts.update', $post),
                    'canEdit' => (int) $post->user_id === (int) auth()->id(),
                ])->values();

                $feedData = [
                    'posts' => $feedPosts,
                    'storeUrl' => route('posts.store'),
                    'currentUser' => [
                        'name' => auth()->user()->name,
                        'handle' => '@'.strtolower(preg_replace('/[^a-zA-Z0-9]/', '', auth()->user()->name) ?? ''),
                    ],
                ];
            @endphp

            <script type="application/json" id="posts-feed-data">@json($feedData)</script>

            <div id="posts-feed">
                <p class="text-[14px] text-[#536471]">{{ __('Loading posts…') }}</p>
                <noscript>
                    <p class="mt-2 text-[14px] text-[#536471]">
                        {{ __('Enable JavaScript to post inline, or') }}
                        <a href="{{ route('posts.create') }}" class="font-semibold text-violet-600 hover:underline">
                            {{ __('create a post') }}
                        </a>.
                    </p>
                </noscript>
            </div>

            <div class="mt-6">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
