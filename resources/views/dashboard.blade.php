<x-app-layout>
    <x-slot:title>{{ __('Feed · myblog') }}</x-slot:title>

    @php
        $dashboardData = [
            'user' => [
                'name' => $user->name,
                'memberSince' => $user->created_at?->format('M j, Y'),
            ],
            'stats' => ['total' => $totalPosts, 'mine' => $myPosts],
            'posts' => $posts->getCollection()->map(fn ($post) => [
                'id' => $post->id,
                'author' => $post->user?->name ?? __('Deleted account'),
                'description' => $post->description,
                'date' => $post->created_at?->format('M j, Y'),
                'createdAt' => $post->created_at?->toISOString(),
                'url' => route('posts.show', [
                    'post' => $post,
                    'from' => 'feed',
                    'feed' => $onlyMine ? 'mine' : null,
                    'page' => $posts->currentPage() > 1 ? $posts->currentPage() : null,
                ]),
            ])->values(),
            'onlyMine' => $onlyMine,
            'previousPage' => $posts->previousPageUrl(),
            'nextPage' => $posts->nextPageUrl(),
            'allUrl' => route('dashboard'),
            'mineUrl' => route('dashboard', ['feed' => 'mine']),
            'postsUrl' => route('posts.index'),
            'profileUrl' => route('profile.edit'),
            'storeUrl' => route('posts.store'),
            'csrfToken' => csrf_token(),
            'draft' => old('description', ''),
            'error' => $errors->first('description'),
        ];
    @endphp

    <script type="application/json" id="dashboard-data">@json($dashboardData)</script>

    <div id="dashboard" data-instant-history>
        <div class="mx-auto max-w-3xl px-4 py-8">
            <h1 class="text-2xl font-semibold">{{ __('Feed') }}</h1>
            <a href="{{ route('posts.index') }}" class="mt-3 inline-block text-violet-700 underline">{{ __('Browse posts') }}</a>
        </div>
    </div>
</x-app-layout>
