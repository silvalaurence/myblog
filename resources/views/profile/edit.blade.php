<x-app-layout>
    <div
        class="mx-auto w-full max-w-3xl px-4 py-8 sm:px-6 sm:py-10"
        style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Segoe UI', sans-serif;"
    >
        <div class="mb-6">
            <h1 class="text-[32px] font-bold leading-tight tracking-[-0.02em] text-black sm:text-[34px]">
                {{ __('Profile') }}
            </h1>
            <p class="mt-1 text-[13px] text-[#8e8e93]">
                {{ __('Manage your account information and security.') }}
            </p>
        </div>

        <div class="space-y-5">
            <div class="rounded-[20px] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,40,0.06),0_10px_28px_-14px_rgba(16,24,40,0.22)] ring-1 ring-black/5 sm:p-7">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="rounded-[20px] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,40,0.06),0_10px_28px_-14px_rgba(16,24,40,0.22)] ring-1 ring-black/5 sm:p-7">
                @include('profile.partials.update-password-form')
            </div>

            <div class="rounded-[20px] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,40,0.06),0_10px_28px_-14px_rgba(16,24,40,0.22)] ring-1 ring-black/5 sm:p-7">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
