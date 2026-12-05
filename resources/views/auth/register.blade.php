<x-guest-layout>
    <div class="mb-8 text-center">
        <h1 class="text-[28px] font-semibold leading-tight tracking-[-0.035em] text-black sm:text-[32px]">
            {{ __('Create your account') }}
        </h1>
        <p class="mt-2 text-[13px] leading-relaxed text-[#6e6e73]">
            {{ __('Go live on YouTube, Twitch, and any stream key in one click.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-[13px] font-semibold text-[#1d1d1f]">{{ __('Name') }}</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                placeholder="{{ __('Your name') }}"
                class="mt-2 h-11 w-full rounded-2xl border border-transparent bg-[#f1f1f3] px-4 text-[14px] text-[#1d1d1f] shadow-sm outline-none transition placeholder:text-[#8e8e93] focus:border-violet-400 focus:bg-white focus:ring-2 focus:ring-violet-500/20"
                required
                autofocus
                autocomplete="name"
            >
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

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
                placeholder="{{ __('At least 8 characters') }}"
                class="mt-2 h-11 w-full rounded-2xl border border-transparent bg-[#f1f1f3] px-4 text-[14px] text-[#1d1d1f] shadow-sm outline-none transition placeholder:text-[#8e8e93] focus:border-violet-400 focus:bg-white focus:ring-2 focus:ring-violet-500/20"
                required
                autocomplete="new-password"
            >
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-[13px] font-semibold text-[#1d1d1f]">{{ __('Confirm Password') }}</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                placeholder="{{ __('Repeat your password') }}"
                class="mt-2 h-11 w-full rounded-2xl border border-transparent bg-[#f1f1f3] px-4 text-[14px] text-[#1d1d1f] shadow-sm outline-none transition placeholder:text-[#8e8e93] focus:border-violet-400 focus:bg-white focus:ring-2 focus:ring-violet-500/20"
                required
                autocomplete="new-password"
            >
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="ios-button h-11 w-full px-6 text-[14px]">
            {{ __('Create account') }}
        </button>
    </form>

    <p class="mt-6 text-center text-[13px] text-[#6e6e73]">
        {{ __('Already registered?') }}
        <a href="{{ route('login') }}" class="font-semibold text-violet-600 underline-offset-4 hover:underline">
            {{ __('Log in') }}
        </a>
    </p>
</x-guest-layout>
