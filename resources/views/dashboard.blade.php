<x-app-layout>
    <div
        class="mx-auto w-full max-w-5xl px-4 py-8 sm:px-6 sm:py-10"
        style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Segoe UI', sans-serif;"
    >
        @php
            $user = auth()->user();

            $dashboardData = [
                'user' => [
                    'name' => $user->name,
                    'handle' => '@'.strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $user->name) ?? ''),
                    'email' => $user->email,
                    'memberSince' => $user->created_at?->format('M j, Y') ?? '',
                ],
                'stats' => [
                    'totalPosts' => \App\Models\Post::count(),
                    'myPosts' => $user->posts()->count(),
                ],
                'recentPosts' => $user->posts()
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(fn ($post) => [
                        'id' => $post->id,
                        'title' => $post->description,
                        'date' => $post->created_at?->format('M j, Y · g:i A') ?? '',
                        'createdAt' => $post->created_at?->toISOString() ?? '',
                        'url' => route('posts.show', $post),
                    ])
                    ->values(),
                'postsUrl' => route('posts.index'),
            ];
        @endphp

        <script type="application/json" id="dashboard-data">@json($dashboardData)</script>

        <div id="dashboard">
            <h1 class="text-[28px] font-bold tracking-[-0.02em] text-black">
                {{ __('Dashboard') }}
            </h1>
            <p class="mt-2 text-[14px] text-[#536471]">
                {{ __("You're logged in!") }}
            </p>
            <noscript>
                <p class="mt-2 text-[14px] text-[#536471]">
                    <a href="{{ route('posts.index') }}" class="font-semibold text-violet-600 hover:underline">
                        {{ __('Go to posts') }}
                    </a>
                </p>
            </noscript>
        </div>
    </div>
</x-app-layout>
