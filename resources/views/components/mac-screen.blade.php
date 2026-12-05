<div class="[perspective:1400px]">
    <div id="ios-screen" class="screen-3d rounded-[26px] bg-gradient-to-r from-[#ff8a5b] via-[#a855f7] to-[#6d28d9] p-2.5 shadow-[0_40px_80px_-30px_rgba(124,58,237,0.55)]">
        <div class="overflow-hidden rounded-[19px] bg-[#0c0c0e] text-white">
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

            <div class="flex flex-wrap items-center gap-x-4 gap-y-3 border-b border-white/10 px-5 py-4 text-[13px]">
                <span class="flex items-center gap-2.5 font-semibold">
                    <svg class="h-5 w-5 text-[#a855f7]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="6" width="12" height="12" rx="3" />
                        <path d="m15 10 6-3.5v11L15 14z" />
                    </svg>
                    Weekly product update
                </span>
                <span class="rounded-full bg-white/10 px-2.5 py-1 text-[11px] font-medium text-white/70">Episode 12</span>

                <div class="ml-auto flex items-center gap-4">
                    <span
                        x-data="{ count: 0 }"
                        x-init="const target = 1284; const duration = 1700; const start = performance.now(); const tick = (now) => { const progress = Math.min((now - start) / duration, 1); const eased = 1 - Math.pow(1 - progress, 4); count = Math.round(target * eased); if (progress < 1) { requestAnimationFrame(tick); } }; requestAnimationFrame(tick);"
                        class="flex items-center gap-1.5 text-[12px] text-white/60"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6-10-6-10-6Z" />
                            <circle cx="12" cy="12" r="2.5" />
                        </svg>
                        <span x-text="count.toLocaleString('en-US')" class="tabular-nums"></span> watching
                    </span>
                    <span class="flex -space-x-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#f97316] text-[10px] font-semibold ring-2 ring-[#0c0c0e]">A</span>
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#0a84ff] text-[10px] font-semibold ring-2 ring-[#0c0c0e]">M</span>
                    </span>
                    <button
                        type="button"
                        x-on:click="live = !live"
                        x-bind:class="live ? 'bg-[#ff3b30]' : 'bg-[#34c759]'"
                        x-text="live ? 'End stream' : 'Start stream'"
                        class="rounded-full px-3 py-1.5 text-[11px] font-semibold transition-transform duration-200 active:scale-95"
                    >End stream</button>
                </div>
            </div>

            <div class="relative flex h-[180px] items-center justify-center bg-[radial-gradient(60%_80%_at_50%_20%,rgba(124,58,237,0.28),transparent_70%)] sm:h-[220px]">
                <div class="absolute left-6 top-6 h-24 w-40 rounded-xl bg-white/[0.04] ring-1 ring-white/10 sm:h-32 sm:w-52"></div>
                <div class="absolute bottom-6 right-6 h-20 w-44 rounded-xl bg-white/[0.04] ring-1 ring-white/10 sm:h-24 sm:w-56"></div>
                <div class="relative text-center">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-medium text-white/70 ring-1 ring-white/10">
                        <span x-bind:class="live ? 'bg-[#34c759]' : 'bg-[#8e8e93]'" class="h-1.5 w-1.5 rounded-full"></span>
                        <span x-text="live ? 'Live studio' : 'Stream paused'">Live studio</span>
                    </span>
                    <p class="mt-4 text-[20px] font-semibold tracking-[-0.02em] text-white/90 sm:text-[26px]">Your show, ready to go live.</p>
                </div>
            </div>
        </div>
    </div>
</div>
