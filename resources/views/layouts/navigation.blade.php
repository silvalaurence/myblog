@php
    $accountUser = Auth::user();
    $userMenuData = [
        'name' => $accountUser->name,
        'email' => $accountUser->email,
        'profileUrl' => route('profile.edit'),
        'logoutUrl' => route('logout'),
        'csrfToken' => csrf_token(),
    ];
@endphp

<nav aria-label="{{ __('Main navigation') }}" class="sticky top-0 z-40 border-b border-[#e6e0ed] bg-white">
    <div class="mx-auto flex h-16 max-w-[84rem] items-center gap-3 px-4 sm:gap-8 sm:px-6 xl:px-8">
        <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-2 rounded-md text-lg font-semibold tracking-tight text-[#241e2c] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-violet-700">
            <x-application-logo class="size-6 text-violet-700 sm:size-7" />
            <span>myblog</span>
        </a>

        <div class="flex h-full items-stretch gap-3 sm:gap-5">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" :aria-current="request()->routeIs('dashboard') ? 'page' : null">
                {{ __('Feed') }}
            </x-nav-link>
            <x-nav-link :href="route('posts.index')" :active="request()->routeIs('posts.*')" :aria-current="request()->routeIs('posts.index') ? 'page' : null">
                {{ __('Posts') }}
            </x-nav-link>
        </div>

        <div class="ml-auto flex shrink-0 items-center">
            <script type="application/json" id="user-menu-data">@json($userMenuData)</script>
            <div id="user-menu">
                <a href="{{ route('profile.edit') }}" class="rounded-md px-2 py-2 text-sm font-medium text-violet-800">{{ __('Profile') }}</a>
            </div>
        </div>
    </div>
</nav>
