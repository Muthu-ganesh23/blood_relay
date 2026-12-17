<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'BloodRelay') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700|inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #0b090c;
            color: #f8fafc;
            overflow-x: hidden;
            padding-bottom: 48px;
        }
        h1, h2, h3, .font-display { font-family: 'Space Grotesk', sans-serif; }

        /* 1. Continuous Moving Red Gradient Blobs */
        @keyframes blobDrift1 {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(75px, 55px) scale(1.22); }
            66% { transform: translate(-45px, 85px) scale(0.92); }
        }
        @keyframes blobDrift2 {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(-70px, -55px) scale(1.18); }
            66% { transform: translate(55px, -35px) scale(0.9); }
        }
        .blob-1 { animation: blobDrift1 10s ease-in-out infinite; }
        .blob-2 { animation: blobDrift2 12s ease-in-out infinite; }

        /* 2. Floating Heart Animation */
        @keyframes heartFloat {
            0%, 100% { transform: translateY(0px) rotate(-2deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }
        .animate-heart-float { animation: heartFloat 4.2s ease-in-out infinite; }

        /* 3. Heartbeat Pulse Animation */
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); filter: drop-shadow(0 0 18px rgba(244, 63, 94, 0.45)); }
            14% { transform: scale(1.18); filter: drop-shadow(0 0 38px rgba(244, 63, 94, 0.9)); }
            28% { transform: scale(1); }
            42% { transform: scale(1.14); filter: drop-shadow(0 0 30px rgba(244, 63, 94, 0.75)); }
            70% { transform: scale(1); }
        }
        .animate-heartbeat { animation: heartbeat 1.5s ease-in-out infinite; }

        /* 4. Pulse Ring Expand */
        @keyframes ringPulse {
            0% { transform: scale(0.65); opacity: 0.7; }
            100% { transform: scale(1.65); opacity: 0; }
        }
        .pulse-ring { animation: ringPulse 2.6s ease-out infinite; }

        /* 5. Cursor Spotlight Glow */
        #cursorSpotlight {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 1;
            background: radial-gradient(600px circle at var(--mx, 50%) var(--my, 50%), rgba(225, 29, 72, 0.14), transparent 45%);
            transition: background 0.1s ease;
        }

        /* 6. Live ECG Monitor Line Animation */
        @keyframes ecgDraw {
            0% { stroke-dashoffset: 1000; opacity: 0.4; }
            50% { opacity: 1; }
            100% { stroke-dashoffset: 0; opacity: 0.6; }
        }
        .ecg-path {
            stroke-dasharray: 1000;
            stroke-dashoffset: 1000;
            animation: ecgDraw 4s linear infinite;
        }

        /* 7. Scroll Reveal Animation */
        .reveal-card {
            opacity: 0;
            transform: translateY(45px) scale(0.97);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-card.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* 8. Radar Sweep */
        @keyframes radarSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .radar-sweep {
            background: conic-gradient(from 0deg, rgba(225, 29, 72, 0.55) 0deg, transparent 70deg);
            animation: radarSpin 3.2s linear infinite;
        }

        /* 9. Bottom Fixed Marquee Ticker */
        @keyframes tickerMove {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .ticker-track {
            display: flex;
            width: max-content;
            animation: tickerMove 28s linear infinite;
        }
        .ticker-track:hover { animation-play-state: paused; }

        /* 10. Floating Label Glowing Inputs */
        .glow-group { position: relative; }
        .glow-input {
            width: 100%;
            background: rgba(20, 14, 18, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #fff;
            border-radius: 0.9rem;
            padding: 1.15rem 1rem 0.5rem 1rem;
            outline: none;
            transition: all 0.25s ease;
        }
        .glow-input:focus {
            border-color: #f43f5e;
            box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.22);
        }
        .glow-label {
            position: absolute;
            left: 1rem;
            top: 0.85rem;
            color: #94a3b8;
            font-size: 0.9rem;
            pointer-events: none;
            transition: all 0.22s ease;
        }
        .glow-input:focus + .glow-label,
        .glow-input:not(:placeholder-shown) + .glow-label,
        select.glow-input + .glow-label {
            top: 0.26rem;
            font-size: 0.65rem;
            font-weight: 700;
            color: #fda4af;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .royal-glass {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.06), rgba(220, 38, 38, 0.04));
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
    </style>

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="antialiased relative min-h-screen">

    <!-- Continuous Moving Red Gradient Blobs (Background) -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="blob-1 absolute -top-28 -left-24 w-[28rem] h-[28rem] rounded-full bg-rose-600/25 blur-[120px]"></div>
        <div class="blob-2 absolute bottom-0 right-0 w-[30rem] h-[30rem] rounded-full bg-red-800/25 blur-[130px]"></div>
        <div class="blob-1 absolute top-1/2 left-1/3 w-72 h-72 rounded-full bg-rose-900/20 blur-[100px]" style="animation-delay:-4s;"></div>
    </div>

    <!-- Cursor Spotlight Layer -->
    <div id="cursorSpotlight"></div>

    <div class="relative z-10">
        @include('layouts.navigation')

        <main>
            {{ $slot }}
        </main>
    </div>

    <!-- Bottom Fixed Minimal Marquee Ticker -->
    <div class="fixed bottom-0 inset-x-0 z-40 bg-[#120d11]/95 backdrop-blur-md border-t border-rose-500/20 py-2 overflow-hidden">
        <div class="ticker-track text-[11px] font-semibold tracking-[0.18em] uppercase text-rose-200/80">
            <span class="mx-8">10 km Haversine Geo-Radius Matching Active</span>
            <span class="mx-4 text-rose-500">&bull;</span>
            <span class="mx-8">90-Day Donor Cooldown Verification ON</span>
            <span class="mx-4 text-rose-500">&bull;</span>
            <span class="mx-8">Automated 7-Day Medicine Expiry Alerts</span>
            <span class="mx-4 text-rose-500">&bull;</span>
            <span class="mx-8">RLY-XXXXXX Instant Relay Code Dispatch</span>
            <span class="mx-4 text-rose-500">&bull;</span>
            <span class="mx-8">10 km Haversine Geo-Radius Matching Active</span>
            <span class="mx-4 text-rose-500">&bull;</span>
            <span class="mx-8">90-Day Donor Cooldown Verification ON</span>
            <span class="mx-4 text-rose-500">&bull;</span>
            <span class="mx-8">Automated 7-Day Medicine Expiry Alerts</span>
            <span class="mx-4 text-rose-500">&bull;</span>
        </div>
    </div>

    <script>
        document.addEventListener('mousemove', (e) => {
            document.documentElement.style.setProperty('--mx', e.clientX + 'px');
            document.documentElement.style.setProperty('--my', e.clientY + 'px');
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                }
            });
        }, { threshold: 0.14 });

        document.querySelectorAll('.reveal-card').forEach(el => observer.observe(el));
    </script>
</body>
</html>