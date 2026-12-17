<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'BloodRelay Login') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #fff5f5 0%, #fef2f2 45%, #f1f5f9 100%);
            color: #1e293b;
            overflow-x: hidden;
        }
        @keyframes blobFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(40px, -30px) scale(1.15); }
        }
        @keyframes float3D {
            0%, 100% { transform: translateY(0px) rotateY(0deg); }
            50% { transform: translateY(-16px) rotateY(15deg); }
        }
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            15% { transform: scale(1.14); }
            30% { transform: scale(1); }
            45% { transform: scale(1.1); }
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .blob { animation: blobFloat 11s ease-in-out infinite; }
        .float-3d { animation: float3D 5s ease-in-out infinite; }
        .heartbeat { animation: heartbeat 1.6s ease-in-out infinite; }
        .slide-in { animation: slideIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        input[type="text"], input[type="email"], input[type="password"] {
            background: #ffffff !important;
            border: 1.5px solid #e2e8f0 !important;
            color: #0f172a !important;
            border-radius: 0.75rem !important;
            padding: 0.75rem 1rem !important;
            transition: all 0.25s ease !important;
        }
        input:focus {
            border-color: #e11d48 !important;
            box-shadow: 0 0 0 4px rgba(225, 29, 72, 0.14) !important;
            outline: none !important;
        }
        label { color: #334155 !important; font-weight: 700 !important; font-size: 0.85rem !important; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Soft Red Gradient Blobs -->
    <div class="blob fixed -top-32 -left-32 w-96 h-96 rounded-full bg-rose-200/70 blur-[110px] pointer-events-none"></div>
    <div class="blob fixed -bottom-32 -right-24 w-[30rem] h-[30rem] rounded-full bg-red-100/80 blur-[120px] pointer-events-none" style="animation-delay: -5s;"></div>

    <div class="w-full max-w-5xl grid md:grid-cols-2 rounded-3xl overflow-hidden border border-rose-100 bg-white shadow-[0_25px_70px_rgba(190,18,60,0.12)] relative z-10">

        <!-- Left Side: Royal Crimson Brand Panel -->
        <div class="hidden md:flex flex-col items-center justify-center p-10 bg-gradient-to-br from-rose-600 via-red-700 to-rose-900 text-white relative">
            <div class="float-3d relative flex items-center justify-center mb-8">
                <div class="w-40 h-40 rounded-full bg-white/15 border-2 border-white/40 flex items-center justify-center shadow-2xl heartbeat">
                    <svg class="w-20 h-20 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                </div>
                <div class="absolute -top-4 -right-6 w-12 h-12 rounded-xl bg-white text-rose-600 shadow-lg flex items-center justify-center float-3d" style="animation-delay: -1.5s;">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
                    </svg>
                </div>
            </div>

            <h2 class="text-3xl font-black tracking-tight text-center">BloodRelay</h2>
            <p class="text-sm text-rose-100 text-center mt-2 max-w-xs leading-relaxed">
                Premium Healthcare Network for 10 km geo-matched blood donor dispatch &amp; emergency medicine tracking.
            </p>
        </div>

        <!-- Right Side: Crisp White Form Panel -->
        <div class="p-8 sm:p-10 flex flex-col justify-center bg-white slide-in">
            <div class="md:hidden text-center mb-6">
                <h2 class="text-2xl font-black text-slate-900">Blood<span class="text-rose-600">Relay</span></h2>
            </div>

            {{ $slot }}

            <div class="mt-6 text-center text-xs text-slate-500">
                @if (request()->routeIs('login'))
                    New here? <a href="{{ route('register') }}" class="text-rose-600 font-bold hover:underline">Create an account &rarr;</a>
                @else
                    Already have an account? <a href="{{ route('login') }}" class="text-rose-600 font-bold hover:underline">Sign in &rarr;</a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>