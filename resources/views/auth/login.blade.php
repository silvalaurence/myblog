<x-guest-layout>
    <div class="mb-8 text-center">
        <h1 class="text-[28px] font-semibold leading-tight tracking-[-0.035em] text-black sm:text-[32px]">
            {{ __('Welcome back') }}
        </h1>
        <p class="mt-2 text-[13px] leading-relaxed text-[#6e6e73]">
            {{ __('Log in to pick up right where you left off.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-[13px] font-semibold text-[#1d1d1f]">{{ __('Email') }}</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                placeholder="you@example.com"
                class="mt-2 h-11 w-full rounded-2xl border border-transparent bg-[#f1f1f3] px-4 text-[14px] text-[#1d1d1f] shadow-sm outline-none transition placeholder:text-[#8e8e93] focus:border-violet-400 focus:bg-white focus:ring-2 focus:ring-violet-500/20"
                required
                autofocus
                autocomplete="username"
            >
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-[13px] font-semibold text-[#1d1d1f]">{{ __('Password') }}</label>
            <input
                id="password"
                name="password"
                type="password"
                placeholder="{{ __('Your password') }}"
                class="mt-2 h-11 w-full rounded-2xl border border-transparent bg-[#f1f1f3] px-4 text-[14px] text-[#1d1d1f] shadow-sm outline-none transition placeholder:text-[#8e8e93] focus:border-violet-400 focus:bg-white focus:ring-2 focus:ring-violet-500/20"
                required
                autocomplete="current-password"
            >
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
            <label for="remember_me" class="inline-flex min-h-11 items-center gap-2 text-[13px] text-[#6e6e73]">
                <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded-md border-gray-300 accent-violet-600 shadow-sm focus:ring-violet-500">
                <span>{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="inline-flex min-h-11 items-center text-[13px] font-semibold text-violet-600 underline-offset-4 hover:underline">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <button type="submit" class="ios-button h-11 w-full px-6 text-[14px]">
            {{ __('Log in') }}
        </button>
    </form>

    <p class="mt-6 text-center text-[13px] text-[#6e6e73]">
        {{ __('New to my blog?') }}
        <a href="{{ route('register') }}" class="font-semibold text-violet-600 underline-offset-4 hover:underline">
            {{ __('Create an account') }}
        </a>
    </p>
</x-guest-layout>
