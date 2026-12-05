<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#08080a">

        @include('layouts.page-title')
        <link rel="icon" type="image/svg+xml" href="{{ asset('myblog-logo.svg') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/latest-posts.tsx'])

        <style>
            [x-cloak] { display: none !important; }
            html { scroll-behavior: smooth; -webkit-tap-highlight-color: transparent; }
            body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Segoe UI', sans-serif; }

            @keyframes rise-in {
                from { opacity: 0; transform: translateY(18px); }
                to { opacity: 1; transform: none; }
            }
            @keyframes soft-wiggle {
                0%, 100% { transform: rotate(0deg); }
                20% { transform: rotate(-4deg); }
                45% { transform: rotate(3deg); }
                70% { transform: rotate(-1.5deg); }
            }
            @keyframes chip-pop {
                0% { opacity: 0; transform: scale(0.55); }
                55% { opacity: 1; transform: scale(1.12); }
                75% { transform: scale(0.96); }
                100% { opacity: 1; transform: none; }
            }
            .rise { animation: rise-in 0.8s cubic-bezier(0.22, 1, 0.36, 1) backwards; }
            .wiggle { animation: soft-wiggle 0.5s cubic-bezier(0.36, 0.07, 0.19, 0.97) backwards; }
            .chip-pop {
                animation: chip-pop 0.7s cubic-bezier(0.22, 1, 0.36, 1) backwards;
                transform-origin: center;
                transition: transform 0.42s cubic-bezier(0.34, 1.56, 0.64, 1);
            }
            .chip-pop:hover { transform: scale(1.09); }
            .chip-pop:active { transform: scale(0.96); }
            .screen-3d { transform-style: preserve-3d; will-change: transform; }
            .spring { transition-timing-function: cubic-bezier(0.32, 0.72, 0, 1); }

            .get-started {
                position: relative;
                isolation: isolate;
                overflow: hidden;
                color: #fff;
                font-weight: 600;
                text-shadow: 0 1px 1px rgba(76, 29, 149, 0.45);
                background: linear-gradient(135deg, #7c3aed 0%, #a855f7 48%, #6366f1 100%);
                background-size: 220% 220%;
                border-radius: 999px;
                transform: skewX(-12deg);
                transform-origin: center;
                box-shadow:
                    inset 0 1px 0 rgba(255, 255, 255, 0.5),
                    inset 0 -2px 5px rgba(76, 29, 149, 0.38),
                    0 10px 18px -8px rgba(124, 58, 237, 0.75),
                    0 2px 4px rgba(76, 29, 149, 0.25);
                transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.35s ease;
            }

            .get-started-label { display: inline-block; transform: skewX(12deg); }

            .get-started::before {
                content: '';
                position: absolute;
                inset: 0;
                z-index: -1;
                pointer-events: none;
                opacity: 0.22;
                mix-blend-mode: soft-light;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
                background-size: 90px 90px;
            }

            .get-started::after {
                content: '';
                position: absolute;
                inset: 1px 8% auto;
                height: 45%;
                border-radius: inherit;
                pointer-events: none;
                background: linear-gradient(to bottom, rgba(255, 255, 255, 0.36), rgba(255, 255, 255, 0));
            }

            .get-started:hover {
                transform: translateY(-2px) scale(1.04) skewX(-12deg);
                box-shadow:
                    inset 0 1px 0 rgba(255, 255, 255, 0.55),
                    inset 0 -2px 6px rgba(76, 29, 149, 0.42),
                    0 18px 30px -10px rgba(124, 58, 237, 0.85),
                    0 4px 8px rgba(76, 29, 149, 0.3);
            }

            .get-started:active { transform: translateY(1px) scale(0.98) skewX(-12deg); }

            @media (prefers-reduced-motion: reduce) {
                html { scroll-behavior: auto; }
                .rise, .wiggle, .chip-pop { animation: none !important; }
                .chip-pop, .chip-pop:hover, .chip-pop:active { transform: none !important; transition: none !important; }
                .get-started:hover, .get-started:active { transform: skewX(-12deg) !important; transition: none !important; }
                *, *::before, *::after { transition-duration: 0.01ms !important; }
            }
        </style>
    </head>
    <body
        x-data="{
            showPreview: true,
            wiggle(element) {
                element.classList.remove('wiggle');
                void element.offsetWidth;
                element.classList.add('wiggle');
            }
        }"
        class="min-h-screen bg-[#08080a] p-3 text-[#1d1d1f] antialiased sm:p-5"
    >
        <div class="relative mx-auto min-h-[calc(100vh-1.5rem)] overflow-hidden rounded-[28px] bg-white shadow-[0_30px_80px_-30px_rgba(0,0,0,0.45)] sm:min-h-[calc(100vh-2.5rem)]">
            {{-- Three.js ambience, with a CSS gradient fallback --}}
            <div id="hero-backdrop" class="pointer-events-none absolute inset-x-0 top-0 h-[900px] overflow-hidden" aria-hidden="true">
                <div class="absolute inset-0 bg-[radial-gradient(60%_55%_at_15%_10%,rgba(124,58,237,0.10),transparent_70%),radial-gradient(45%_45%_at_85%_15%,rgba(59,130,246,0.08),transparent_70%)]"></div>
                <canvas id="hero-canvas" class="absolute inset-0 h-full w-full opacity-70"></canvas>
            </div>

            <div class="relative z-10">
                <header class="mx-auto flex h-[84px] max-w-[1240px] items-center gap-8 px-6 sm:px-8">
                    <a href="#top" class="flex shrink-0 items-center gap-2.5" aria-label="myblog home">
                        <img src="{{ asset('myblog-logo.svg') }}" alt="" class="h-8 w-8">
                        <span class="text-[18px] font-bold tracking-[-0.035em]">myblog</span>
                    </a>

                    <a href="{{ route('register') }}" class="get-started ml-auto inline-flex h-10 items-center justify-center px-6 text-[14px]">
                        <span class="get-started-label">Get started</span>
                    </a>
                </header>

                <section class="relative mx-auto max-w-[1040px] cursor-pointer px-6 pb-24 pt-20 text-center select-none sm:pt-28" title="Click to stamp">
                    <h1 class="rise text-[42px] font-semibold leading-[1.08] tracking-[-0.045em] text-black sm:text-[64px]" aria-label="A blog for YouTubers, streamers, and gamers" style="animation-delay: 40ms">
                        <span class="block">A blog for</span>
                        <span class="mt-4 flex flex-wrap items-center justify-center gap-2.5 text-[clamp(1rem,4vw,3rem)] tracking-tight sm:gap-3">
                            <span class="chip-pop inline-flex items-center gap-2.5 whitespace-nowrap rounded-full bg-[#f1f1f3] px-4 py-1 sm:px-5" style="animation-delay: 180ms">
                                <span class="relative flex h-[26px] w-[26px] shrink-0 items-center justify-center sm:h-[30px] sm:w-[30px]">
                                    <svg id="youtube-fallback" class="absolute inset-0 h-full w-full transition-opacity duration-300" viewBox="0 0 24 24" aria-hidden="true">
                                        <rect width="24" height="24" rx="7" fill="#FF0033" />
                                        <path d="M10 8.2 16 12l-6 3.8z" fill="white" />
                                    </svg>
                                    <canvas id="youtube-3d" class="absolute inset-0 h-full w-full opacity-0 transition-opacity duration-300" aria-hidden="true"></canvas>
                                </span>
                                YouTubers
                            </span>
                            <span class="chip-pop inline-flex items-center gap-2.5 whitespace-nowrap rounded-full bg-[#f1f1f3] px-4 py-1 sm:px-5" style="animation-delay: 260ms">
                                <span class="relative flex h-[26px] w-[26px] shrink-0 items-center justify-center sm:h-[30px] sm:w-[30px]">
                                    <svg id="twitch-fallback" class="absolute inset-0 h-full w-full transition-opacity duration-300" viewBox="0 0 24 24" aria-hidden="true">
                                        <rect width="24" height="24" rx="7" fill="#9146FF" />
                                        <path d="M7 5.5h11v9l-3.7 3.7h-2.6l-2.5 2.3V18H7z" fill="none" stroke="white" stroke-width="1.6" stroke-linejoin="round" />
                                    </svg>
                                    <canvas id="twitch-3d" class="absolute inset-0 h-full w-full opacity-0 transition-opacity duration-300" aria-hidden="true"></canvas>
                                </span>
                                streamers
                            </span>
                            <span class="chip-pop inline-flex items-center gap-2.5 whitespace-nowrap rounded-full bg-[#f1f1f3] px-4 py-1 sm:px-5" style="animation-delay: 340ms">
                                <span class="relative flex h-[26px] w-[26px] shrink-0 items-center justify-center sm:h-[30px] sm:w-[30px]">
                                    <svg id="gamepad-fallback" class="absolute inset-0 h-full w-full transition-opacity duration-300" viewBox="0 0 24 24" aria-hidden="true">
                                        <rect width="24" height="24" rx="7" fill="#0A84FF" />
                                        <path d="M8 8h8a3 3 0 0 1 3 2.4l1 4.2a1.8 1.8 0 0 1-3 1.7l-2-1.8H9l-2 1.8a1.8 1.8 0 0 1-3-1.7l1-4.2A3 3 0 0 1 8 8Z" fill="none" stroke="white" stroke-width="1.5" />
                                        <path d="M8 10v4m-2-2h4m4 0h.1m2-1h.1" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                                    </svg>
                                    <canvas id="gamepad-3d" class="absolute inset-0 h-full w-full opacity-0 transition-opacity duration-300" aria-hidden="true"></canvas>
                                </span>
                                gamers
                            </span>
                        </span>
                    </h1>
                    <p class="rise mx-auto mt-4 max-w-xl text-base leading-6 text-[#52525b] sm:text-lg" style="animation-delay: 420ms">
                        Share what you’re playing and making.
                    </p>

                    <div class="pointer-events-none absolute inset-x-6 bottom-0 flex justify-center" aria-hidden="true">
                        <canvas id="stamp-canvas" class="h-20 w-full max-w-[22rem]"></canvas>
                    </div>
                </section>

                <section id="features" class="relative mx-auto max-w-[1000px] px-6 pb-28">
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
                                    Creator and gaming posts
                                </span>
                                <span class="rounded-full bg-white/10 px-2.5 py-1 text-[11px] font-medium text-white/70">Feed preview</span>

                                <div class="ml-auto flex items-center gap-4">
                                    <span
                                        x-data="{ count: 0 }"
                                        x-init="const target = {{ ($posts ?? null) instanceof \Illuminate\Pagination\LengthAwarePaginator ? $posts->total() : 0 }}; const duration = 1700; const start = performance.now(); const tick = (now) => { const progress = Math.min((now - start) / duration, 1); const eased = 1 - Math.pow(1 - progress, 4); count = Math.round(target * eased); if (progress < 1) { requestAnimationFrame(tick); } }; requestAnimationFrame(tick);"
                                        class="flex items-center gap-1.5 text-[12px] text-white/60"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                            <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6-10-6-10-6Z" />
                                            <circle cx="12" cy="12" r="2.5" />
                                        </svg>
                                        <span x-text="count.toLocaleString('en-US')" class="tabular-nums"></span> posts
                                    </span>
                                    <span class="flex -space-x-2">
                                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#f97316] text-[10px] font-semibold ring-2 ring-[#0c0c0e]">A</span>
                                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#0a84ff] text-[10px] font-semibold ring-2 ring-[#0c0c0e]">M</span>
                                    </span>
                                    <button
                                        type="button"
                                        x-on:click="showPreview = !showPreview"
                                        x-bind:class="showPreview ? 'bg-[#ff3b30]' : 'bg-[#34c759]'"
                                        x-text="showPreview ? 'Hide preview' : 'Show preview'"
                                        class="rounded-full px-3 py-1.5 text-[11px] font-semibold transition-transform duration-200 active:scale-95"
                                    >Hide preview</button>
                                </div>
                            </div>

                            <div class="relative flex h-[280px] items-center justify-center bg-[radial-gradient(60%_80%_at_50%_20%,rgba(124,58,237,0.28),transparent_70%)] sm:h-[360px]">
                                <div class="absolute left-6 top-6 h-24 w-40 rounded-xl bg-white/[0.04] ring-1 ring-white/10 sm:h-32 sm:w-52"></div>
                                <div class="absolute bottom-6 right-6 h-20 w-44 rounded-xl bg-white/[0.04] ring-1 ring-white/10 sm:h-24 sm:w-56"></div>
                                <div class="relative text-center">
                                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-medium text-white/70 ring-1 ring-white/10">
                                        <span x-bind:class="showPreview ? 'bg-[#34c759]' : 'bg-[#8e8e93]'" class="h-1.5 w-1.5 rounded-full"></span>
                                        <span x-text="showPreview ? 'Community feed' : 'Preview hidden'">Community feed</span>
                                    </span>
                                    <p class="mt-4 text-[20px] font-semibold tracking-[-0.02em] text-white/90 sm:text-[26px]" x-show="showPreview">What are you playing this week?</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </section>

                @php
                    $latestPostItems = isset($posts) && $posts instanceof \Illuminate\Pagination\AbstractPaginator
                        ? $posts->getCollection()
                        : collect($posts ?? []);

                    $latestPostCards = $latestPostItems
                        ->take(6)
                        ->map(fn ($post) => [
                            'id' => $post->id,
                            'title' => $post->description,
                            'author' => $post->user?->name ?? 'Unknown',
                            'date' => $post->created_at?->format('M j, Y · g:i A') ?? '',
                            'createdAt' => $post->created_at?->toISOString() ?? '',
                            'url' => route('posts.show', $post),
                        ])
                        ->values();
                @endphp

                <section id="latest-posts" class="relative mx-auto max-w-[1000px] px-6 pb-28">
                    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <h2 class="text-[28px] font-semibold tracking-[-0.03em] text-black sm:text-[32px]">
                                {{ __('Latest posts') }}
                            </h2>
                        </div>

                        <a href="{{ route('posts.index') }}" class="text-[13px] font-semibold text-violet-600 underline-offset-4 hover:underline">
                            {{ __('View all posts') }}
                        </a>
                    </div>

                    <script type="application/json" id="latest-posts-data">@json($latestPostCards)</script>

                    <div id="latest-posts-cards">
                        <p class="text-[13px] text-[#6e6e73]">{{ __('Loading latest posts…') }}</p>
                    </div>
                </section>
            </div>
        </div>

        <script type="module">
            import * as THREE from 'https://cdn.jsdelivr.net/npm/three@0.161.0/build/three.module.js';

            const container = document.getElementById('hero-backdrop');
            const canvas = document.getElementById('hero-canvas');

            if (container && canvas) {
                try {
                    const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: false });
                    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));

                    const scene = new THREE.Scene();
                    const camera = new THREE.OrthographicCamera(-1, 1, 1, -1, 0, 1);
                    const uniforms = {
                        uTime: { value: 0 },
                        uAspect: { value: 1 },
                    };

                    const material = new THREE.ShaderMaterial({
                        uniforms,
                        transparent: true,
                        depthTest: false,
                        depthWrite: false,
                        vertexShader: `
                            varying vec2 vUv;
                            void main() {
                                vUv = uv;
                                gl_Position = vec4(position, 1.0);
                            }
                        `,
                        fragmentShader: `
                            precision mediump float;
                            varying vec2 vUv;
                            uniform float uTime;
                            uniform float uAspect;

                            void main() {
                                vec2 uv = vUv;
                                uv.x = (uv.x - 0.5) * uAspect + 0.5;

                                vec2 p1 = vec2(0.16 + 0.04 * sin(uTime * 0.22), 0.76 + 0.03 * cos(uTime * 0.19));
                                vec2 p2 = vec2(0.86 + 0.03 * cos(uTime * 0.17), 0.68 + 0.04 * sin(uTime * 0.23));
                                vec2 p3 = vec2(0.52 + 0.05 * sin(uTime * 0.13), 0.14 + 0.03 * cos(uTime * 0.21));

                                float d1 = exp(-length((uv - p1) * vec2(1.2, 1.0)) * 7.0);
                                float d2 = exp(-length((uv - p2) * vec2(1.1, 1.0)) * 8.0);
                                float d3 = exp(-length((uv - p3) * vec2(1.3, 1.0)) * 9.0);

                                vec3 color = vec3(0.49, 0.23, 0.93) * d1
                                           + vec3(0.35, 0.45, 0.98) * d2
                                           + vec3(0.93, 0.30, 0.65) * d3;
                                float alpha = clamp((d1 + d2 + d3) * 0.32, 0.0, 0.38);

                                gl_FragColor = vec4(color, alpha);
                            }
                        `,
                    });

                    scene.add(new THREE.Mesh(new THREE.PlaneGeometry(2, 2), material));

                    const resize = () => {
                        const width = container.clientWidth;
                        const height = container.clientHeight;
                        renderer.setSize(width, height, false);
                        uniforms.uAspect.value = width / Math.max(height, 1);
                    };

                    resize();
                    window.addEventListener('resize', resize);

                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        renderer.render(scene, camera);
                    } else {
                        const clock = new THREE.Clock();
                        const animate = () => {
                            uniforms.uTime.value = clock.getElapsedTime();
                            renderer.render(scene, camera);
                            requestAnimationFrame(animate);
                        };
                        animate();
                    }
                } catch (error) {
                    console.warn('Three.js backdrop unavailable', error);
                }
            }

            const roundedRect = (width, height, radius) => {
                const x = -width / 2;
                const y = -height / 2;
                const shape = new THREE.Shape();
                shape.moveTo(x + radius, y);
                shape.lineTo(x + width - radius, y);
                shape.quadraticCurveTo(x + width, y, x + width, y + radius);
                shape.lineTo(x + width, y + height - radius);
                shape.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
                shape.lineTo(x + radius, y + height);
                shape.quadraticCurveTo(x, y + height, x, y + height - radius);
                shape.lineTo(x, y + radius);
                shape.quadraticCurveTo(x, y, x + radius, y);
                return shape;
            };

            const extrude = (shape, depth, bevel) => new THREE.ExtrudeGeometry(shape, {
                depth,
                bevelEnabled: true,
                bevelThickness: bevel,
                bevelSize: bevel,
                bevelSegments: 3,
                curveSegments: 16,
            });

            const mount3DLogo = ({ canvasId, fallbackId, bodyShape, color, overlays = [] }) => {
                const logoCanvas = document.getElementById(canvasId);
                const logoFallback = document.getElementById(fallbackId);

                if (!logoCanvas || !logoFallback) {
                    return;
                }

                try {
                    const renderer = new THREE.WebGLRenderer({ canvas: logoCanvas, alpha: true, antialias: true });
                    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
                    renderer.outputColorSpace = THREE.SRGBColorSpace;

                    const scene = new THREE.Scene();
                    const camera = new THREE.PerspectiveCamera(34, 1, 0.1, 100);
                    camera.position.z = 5.2;

                    scene.add(new THREE.AmbientLight(0xffffff, 1.1));
                    const keyLight = new THREE.DirectionalLight(0xffffff, 2.2);
                    keyLight.position.set(-2, 3, 5);
                    scene.add(keyLight);
                    const rimLight = new THREE.DirectionalLight(0xff8fb0, 1.2);
                    rimLight.position.set(3, -2, 2);
                    scene.add(rimLight);

                    const group = new THREE.Group();
                    group.add(new THREE.Mesh(
                        extrude(bodyShape, 0.34, 0.07),
                        new THREE.MeshStandardMaterial({ color, roughness: 0.32, metalness: 0.15 })
                    ));

                    overlays.forEach((overlay) => {
                        const mesh = new THREE.Mesh(
                            extrude(overlay.shape, 0.1, 0.03),
                            new THREE.MeshStandardMaterial({ color: overlay.color ?? 0xffffff, roughness: 0.25, metalness: 0.05 })
                        );
                        mesh.position.z = 0.42;
                        group.add(mesh);
                    });

                    group.rotation.set(0.08, -0.35, 0);
                    scene.add(group);

                    const resizeLogo = () => {
                        const size = Math.max(logoCanvas.clientWidth, 1);
                        renderer.setSize(size, size, false);
                        camera.aspect = 1;
                        camera.updateProjectionMatrix();
                    };

                    resizeLogo();
                    logoCanvas.classList.remove('opacity-0');
                    logoFallback.classList.add('opacity-0');

                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        renderer.render(scene, camera);
                    } else {
                        const clock = new THREE.Clock();
                        const animateLogo = () => {
                            const time = clock.getElapsedTime();
                            group.rotation.y = -0.35 + Math.sin(time * 0.7) * 0.25;
                            group.rotation.x = 0.08 + Math.sin(time * 0.5) * 0.09;
                            renderer.render(scene, camera);
                            requestAnimationFrame(animateLogo);
                        };
                        animateLogo();
                    }
                } catch (error) {
                    console.warn('Three.js logo unavailable', error);
                }
            };

            const youtubeGlyph = new THREE.Shape();
            youtubeGlyph.moveTo(-0.35, -0.5);
            youtubeGlyph.lineTo(0.72, 0);
            youtubeGlyph.lineTo(-0.35, 0.5);
            youtubeGlyph.closePath();

            const twitchScale = 0.062;
            const twitchPoint = (x, y) => [(x - 12) * twitchScale, (12 - y) * twitchScale];

            const addTwitchPolygon = (target, points) => {
                points.forEach(([x, y], index) => {
                    const [px, py] = twitchPoint(x, y);
                    if (index === 0) {
                        target.moveTo(px, py);
                    } else {
                        target.lineTo(px, py);
                    }
                });
                target.closePath();
            };

            const twitchBody = new THREE.Shape();
            addTwitchPolygon(twitchBody, [
                [6, 0], [1.714, 4.286], [1.714, 19.714], [6.857, 19.714],
                [6.857, 24], [11.143, 19.714], [14.571, 19.714], [22.286, 12],
                [22.286, 0],
            ]);

            const twitchCutout = new THREE.Path();
            addTwitchPolygon(twitchCutout, [
                [20.571, 1.714], [6.857, 1.714], [6.857, 14.571], [10.714, 14.571],
                [10.714, 17.571], [13.714, 14.571], [17.143, 14.571], [20.571, 11.143],
            ]);
            twitchBody.holes.push(twitchCutout);

            const twitchBarOne = new THREE.Shape();
            addTwitchPolygon(twitchBarOne, [
                [11.571, 4.714], [13.286, 4.714], [13.286, 9.857], [11.571, 9.857],
            ]);

            const twitchBarTwo = new THREE.Shape();
            addTwitchPolygon(twitchBarTwo, [
                [16.286, 4.714], [18, 4.714], [18, 9.857], [16.286, 9.857],
            ]);

            const gamepadGlyph = new THREE.Shape();
            gamepadGlyph.moveTo(-0.65, 0.43);
            gamepadGlyph.lineTo(0.65, 0.43);
            gamepadGlyph.quadraticCurveTo(0.86, 0.43, 0.92, 0.18);
            gamepadGlyph.lineTo(1.03, -0.35);
            gamepadGlyph.quadraticCurveTo(1.07, -0.55, 0.88, -0.55);
            gamepadGlyph.lineTo(0.43, -0.22);
            gamepadGlyph.lineTo(-0.43, -0.22);
            gamepadGlyph.lineTo(-0.88, -0.55);
            gamepadGlyph.quadraticCurveTo(-1.07, -0.55, -1.03, -0.35);
            gamepadGlyph.lineTo(-0.92, 0.18);
            gamepadGlyph.quadraticCurveTo(-0.86, 0.43, -0.65, 0.43);
            gamepadGlyph.closePath();

            mount3DLogo({
                canvasId: 'youtube-3d',
                fallbackId: 'youtube-fallback',
                bodyShape: roundedRect(2.5, 1.75, 0.5),
                color: 0xff0033,
                overlays: [{ shape: youtubeGlyph }],
            });

            mount3DLogo({
                canvasId: 'twitch-3d',
                fallbackId: 'twitch-fallback',
                bodyShape: roundedRect(2.5, 1.75, 0.5),
                color: 0x9146ff,
                overlays: [{ shape: twitchBody }, { shape: twitchBarOne }, { shape: twitchBarTwo }],
            });

            mount3DLogo({
                canvasId: 'gamepad-3d',
                fallbackId: 'gamepad-fallback',
                bodyShape: roundedRect(2.5, 1.75, 0.5),
                color: 0x0a84ff,
                overlays: [{ shape: gamepadGlyph }],
            });
            const stampCanvas = document.getElementById('stamp-canvas');

            if (stampCanvas) {
                try {
                    const hero = stampCanvas.closest('section');
                    const renderer = new THREE.WebGLRenderer({ canvas: stampCanvas, alpha: true, antialias: true });
                    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));

                    const scene = new THREE.Scene();
                    const camera = new THREE.OrthographicCamera(-8, 8, 2.75, -2.75, 0.1, 100);
                    camera.position.z = 7;

                    const stampTextureCanvas = document.createElement('canvas');
                    stampTextureCanvas.width = 1200;
                    stampTextureCanvas.height = 300;
                    const context = stampTextureCanvas.getContext('2d');

                    context.save();
                    context.translate(600, 150);
                    context.rotate(-0.035);
                    context.strokeStyle = 'rgba(220, 38, 38, 0.9)';
                    context.lineWidth = 10;
                    context.strokeRect(-540, -112, 1080, 224);
                    context.lineWidth = 3;
                    context.strokeRect(-522, -94, 1044, 188);
                    context.fillStyle = 'rgba(220, 38, 38, 0.95)';
                    context.font = '800 148px Inter, Arial, sans-serif';
                    context.textAlign = 'center';
                    context.textBaseline = 'middle';
                    context.fillText('HELLO WORLD', 0, 8);
                    context.globalCompositeOperation = 'destination-out';
                    for (let i = 0; i < 90; i += 1) {
                        context.beginPath();
                        context.arc((Math.random() - 0.5) * 1020, (Math.random() - 0.5) * 190, Math.random() * 3.2, 0, Math.PI * 2);
                        context.fill();
                    }
                    context.restore();

                    const texture = new THREE.CanvasTexture(stampTextureCanvas);
                    texture.colorSpace = THREE.SRGBColorSpace;

                    const stampMaterial = new THREE.MeshBasicMaterial({ map: texture, transparent: true, opacity: 0, depthWrite: false });
                    const shadowMaterial = new THREE.MeshBasicMaterial({ map: texture, color: 0x7f1d1d, transparent: true, opacity: 0, depthWrite: false });
                    const geometry = new THREE.PlaneGeometry(12.5, 3.125);

                    const stamp = new THREE.Mesh(geometry, stampMaterial);
                    const shadow = new THREE.Mesh(geometry, shadowMaterial);
                    shadow.position.set(0.12, -0.12, -0.05);

                    const group = new THREE.Group();
                    group.add(shadow, stamp);
                    group.rotation.z = -0.1;
                    group.visible = false;
                    scene.add(group);

                    const resizeStamp = () => {
                        const width = stampCanvas.clientWidth;
                        const height = stampCanvas.clientHeight;
                        const aspect = width / Math.max(height, 1);
                        const viewHeight = Math.max(5.5, 16 / aspect);
                        renderer.setSize(width, height, false);
                        camera.left = -viewHeight * aspect / 2;
                        camera.right = viewHeight * aspect / 2;
                        camera.top = viewHeight / 2;
                        camera.bottom = -viewHeight / 2;
                        camera.updateProjectionMatrix();
                        renderer.render(scene, camera);
                    };

                    resizeStamp();
                    window.addEventListener('resize', resizeStamp);

                    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    let stamped = false;

                    const showStamp = () => {
                        if (stamped) {
                            return;
                        }
                        stamped = true;
                        group.visible = true;

                        if (reducedMotion) {
                            group.scale.setScalar(1);
                            stampMaterial.opacity = 0.92;
                            shadowMaterial.opacity = 0.2;
                            renderer.render(scene, camera);
                            return;
                        }

                        const start = performance.now();
                        const duration = 820;

                        const tick = (now) => {
                            const progress = Math.min((now - start) / duration, 1);
                            let scale;
                            let rotation;
                            let opacity;

                            if (progress < 0.45) {
                                const eased = 1 - Math.pow(1 - progress / 0.45, 3);
                                scale = 1.2 - 0.45 * eased;
                                rotation = -0.16 + 0.06 * eased;
                                opacity = Math.min(1, eased * 2.6);
                            } else if (progress < 0.7) {
                                const eased = (progress - 0.45) / 0.25;
                                scale = 0.75 + 0.35 * eased;
                                rotation = -0.1 + 0.02 * eased;
                                opacity = 1;
                            } else {
                                const eased = (progress - 0.7) / 0.3;
                                scale = 1.1 - 0.1 * eased;
                                rotation = -0.08;
                                opacity = 1;
                            }

                            group.scale.setScalar(scale);
                            group.rotation.z = rotation;
                            stampMaterial.opacity = opacity * 0.94;
                            shadowMaterial.opacity = opacity * 0.2;
                            renderer.render(scene, camera);

                            if (progress < 1) {
                                requestAnimationFrame(tick);
                            }
                        };

                        requestAnimationFrame(tick);
                    };

                    hero.addEventListener('click', showStamp);
                } catch (error) {
                    console.warn('Three.js stamp unavailable', error);
                }
            }
            const iosScreen = document.getElementById('ios-screen');

            if (iosScreen) {
                const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                if (reduced) {
                    iosScreen.style.transform = 'rotateX(6deg) rotateY(-4deg)';
                } else {
                    let targetX = 6;
                    let targetY = -4;
                    let currentX = 6;
                    let currentY = -4;
                    let hovering = false;

                    iosScreen.addEventListener('mousemove', (event) => {
                        const rect = iosScreen.getBoundingClientRect();
                        targetY = ((event.clientX - rect.left) / rect.width - 0.5) * 12;
                        targetX = -((event.clientY - rect.top) / rect.height - 0.5) * 9;
                        hovering = true;
                    });

                    iosScreen.addEventListener('mouseleave', () => {
                        hovering = false;
                    });

                    const clock = new THREE.Clock();

                    const animateScreen = () => {
                        const time = clock.getElapsedTime();

                        if (!hovering) {
                            targetX = 6 + Math.sin(time * 0.45) * 1.5;
                            targetY = -4 + Math.sin(time * 0.32) * 1.5;
                        }

                        currentX += (targetX - currentX) * 0.09;
                        currentY += (targetY - currentY) * 0.09;

                        const drift = hovering ? -6 : Math.sin(time * 0.6) * 3;
                        iosScreen.style.transform = `rotateX(${currentX}deg) rotateY(${currentY}deg) translateY(${drift}px)`;

                        requestAnimationFrame(animateScreen);
                    };

                    animateScreen();
                }
            }
        </script>
    </body>
</html>
