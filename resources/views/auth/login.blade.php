<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BloodRelay — Sign In / Register</title>
    <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Outfit', sans-serif;
            background: #070306;
            color: #fff;
            overflow: hidden;
            margin: 0;
        }

        /* 1. Continuous Moving Red Gradient Blobs */
        @keyframes blobFloatA {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(110px, 80px) scale(1.25); }
            66% { transform: translate(-60px, 120px) scale(0.92); }
        }
        @keyframes blobFloatB {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(-120px, -80px) scale(1.2); }
            66% { transform: translate(70px, -50px) scale(0.9); }
        }
        @keyframes blobFloatC {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            50% { transform: translate(80px, -90px) scale(1.3); }
        }
        .blob-a { animation: blobFloatA 9s ease-in-out infinite; }
        .blob-b { animation: blobFloatB 11s ease-in-out infinite; }
        .blob-c { animation: blobFloatC 13s ease-in-out infinite; }

        /* 2. Floating 3D + Heartbeat */
        @keyframes float3D {
            0%, 100% { transform: translateY(0px) rotateY(0deg); }
            50% { transform: translateY(-18px) rotateY(20deg); }
        }
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); box-shadow: 0 0 30px rgba(239, 68, 68, 0.35); }
            15% { transform: scale(1.18); box-shadow: 0 0 60px rgba(239, 68, 68, 0.85); }
            30% { transform: scale(1); }
            45% { transform: scale(1.12); box-shadow: 0 0 45px rgba(239, 68, 68, 0.65); }
        }
        .float-3d { animation: float3D 4.8s ease-in-out infinite; }
        .heartbeat { animation: heartbeat 1.5s ease-in-out infinite; }

        /* 3. Smooth Slide Auth Container */
        .auth-container {
            position: relative;
            width: 920px;
            max-width: 96vw;
            min-height: 560px;
            border-radius: 28px;
            overflow: hidden;
            background: rgba(16, 7, 12, 0.82);
            backdrop-filter: blur(22px);
            border: 1px solid rgba(239, 68, 68, 0.25);
            box-shadow: 0 30px 90px rgba(220, 38, 38, 0.32);
            transition: transform 0.12s ease-out;
        }
        .form-panel {
            position: absolute;
            top: 0;
            height: 100%;
            width: 50%;
            transition: all 0.65s cubic-bezier(0.68, -0.15, 0.27, 1.15);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
        }
        .sign-in-panel { left: 0; z-index: 2; }
        .sign-up-panel { left: 0; opacity: 0; z-index: 1; }

        .auth-container.right-panel-active .sign-in-panel { transform: translateX(100%); opacity: 0; }
        .auth-container.right-panel-active .sign-up-panel { transform: translateX(100%); opacity: 1; z-index: 5; }

        .overlay-wrapper {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform 0.65s cubic-bezier(0.68, -0.15, 0.27, 1.15);
            z-index: 100;
        }
        .auth-container.right-panel-active .overlay-wrapper { transform: translateX(-100%); }

        .overlay {
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: transform 0.65s cubic-bezier(0.68, -0.15, 0.27, 1.15);
            background: linear-gradient(135deg, #450a0a 0%, #b91c1c 50%, #1a0509 100%);
        }
        .auth-container.right-panel-active .overlay { transform: translateX(50%); }

        .overlay-panel {
            position: absolute;
            top: 0;
            width: 50%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2.5rem;
        }
        .overlay-left { left: 0; }
        .overlay-right { right: 0; }

        /* 4. Glowing Border + Smooth Label Movement on Input Focus */
        .glow-group {
            position: relative;
            margin-bottom: 1.15rem;
        }
        .glow-input {
            width: 100%;
            background: rgba(10, 4, 8, 0.92) !important;
            border: 1.5px solid rgba(255, 255, 255, 0.2) !important;
            color: #fff !important;
            border-radius: 0.85rem;
            padding: 1.25rem 1rem 0.55rem 1rem;
            font-size: 0.95rem;
            outline: none !important;
            transition: border-color 0.3s ease, box-shadow 0.3s ease, transform 0.2s ease;
        }
        .glow-input:focus {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.28), 0 0 26px rgba(239, 68, 68, 0.6) !important;
            transform: scale(1.015);
        }
        .glow-label {
            position: absolute;
            left: 1rem;
            top: 0.9rem;
            color: #94a3b8;
            font-size: 0.9rem;
            pointer-events: none;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .glow-input:focus + .glow-label,
        .glow-input:not(:placeholder-shown) + .glow-label {
            top: 0.28rem;
            left: 0.95rem;
            font-size: 0.68rem;
            font-weight: 800;
            color: #f87171;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center relative">

    <!-- Blood Cell Floating Particle Canvas -->
    <canvas id="bloodCanvas" class="fixed inset-0 pointer-events-none z-0"></canvas>

    <!-- Continuous Moving Red Gradient Blobs (with Parallax Wrapper) -->
    <div id="parallaxBg" class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="blob-a absolute -top-24 -left-24 w-[32rem] h-[32rem] rounded-full bg-red-600/45 blur-[110px]"></div>
        <div class="blob-b absolute -bottom-28 -right-24 w-[34rem] h-[34rem] rounded-full bg-rose-700/45 blur-[120px]"></div>
        <div class="blob-c absolute top-1/3 left-1/3 w-72 h-72 rounded-full bg-red-500/25 blur-[95px]"></div>
    </div>

    <!-- Smooth Sliding Auth Container -->
    <div class="auth-container relative z-10" id="authContainer">

        <!-- SIGN IN FORM -->
        <div class="form-panel sign-in-panel">
            <h2 class="text-3xl font-black mb-1">Welcome Back</h2>
            <p class="text-xs text-slate-400 mb-6">Sign in to BloodRelay Emergency Network</p>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-red-500/20 border border-red-400/40 text-xs text-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="glow-group">
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder=" " class="glow-input" autocomplete="email">
                    <label class="glow-label">Email Address</label>
                </div>

                <div class="glow-group">
                    <input type="password" name="password" required placeholder=" " class="glow-input" autocomplete="current-password">
                    <label class="glow-label">Password</label>
                </div>

                <button type="submit"
                        class="w-full mt-2 bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-red-600/40 transition transform hover:-translate-y-0.5 active:scale-95">
                    Sign In &rarr;
                </button>
            </form>
        </div>

        <!-- REGISTER FORM -->
        <div class="form-panel sign-up-panel">
            <h2 class="text-3xl font-black mb-1">Create Account</h2>
            <p class="text-xs text-slate-400 mb-5">Join the 10 km geo-matched donor network</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="glow-group">
                    <input type="text" name="name" required placeholder=" " class="glow-input">
                    <label class="glow-label">Full Name</label>
                </div>

                <div class="glow-group">
                    <input type="email" name="email" required placeholder=" " class="glow-input">
                    <label class="glow-label">Email Address</label>
                </div>

                <div class="glow-group">
                    <input type="password" name="password" required placeholder=" " class="glow-input">
                    <label class="glow-label">Password</label>
                </div>

                <div class="glow-group">
                    <input type="password" name="password_confirmation" required placeholder=" " class="glow-input">
                    <label class="glow-label">Confirm Password</label>
                </div>

                <button type="submit"
                        class="w-full mt-1 bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 text-white font-bold py-3 rounded-xl shadow-lg shadow-red-600/40 transition transform hover:-translate-y-0.5 active:scale-95">
                    Register Now &rarr;
                </button>
            </form>
        </div>

        <!-- SLIDING OVERLAY WITH 3D HEART & BLOOD DROP -->
        <div class="overlay-wrapper">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <div class="parallax-icon float-3d w-24 h-24 rounded-full bg-white/10 border border-white/30 flex items-center justify-center mb-5 heartbeat">
                        <svg class="w-12 h-12 text-red-400" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-black mb-2">Already a Hero?</h2>
                    <p class="text-xs text-red-100 mb-6 max-w-xs">Sign in to manage active emergency requests and medicine stocks.</p>
                    <button type="button" id="signInBtn"
                            class="px-8 py-2.5 rounded-full border-2 border-white text-white font-bold text-sm hover:bg-white hover:text-red-900 transition">
                        Sign In
                    </button>
                </div>

                <div class="overlay-panel overlay-right">
                    <div class="parallax-icon float-3d w-28 h-28 rounded-full bg-white/10 border border-white/30 flex items-center justify-center mb-5 heartbeat">
                        <svg class="w-14 h-14 text-red-400" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-black mb-2">BloodRelay</h2>
                    <p class="text-xs text-red-100 mb-6 max-w-xs">New donor or pharmacy? Create your account and start saving lives.</p>
                    <button type="button" id="signUpBtn"
                            class="px-8 py-2.5 rounded-full border-2 border-white text-white font-bold text-sm hover:bg-white hover:text-red-900 transition">
                        Create Account
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // 1. Smooth Sliding Toggle
        const container = document.getElementById('authContainer');
        document.getElementById('signUpBtn').addEventListener('click', () => container.classList.add('right-panel-active'));
        document.getElementById('signInBtn').addEventListener('click', () => container.classList.remove('right-panel-active'));

        // 2. Mouse Movement Parallax (Background Blobs + Auth Card + Icons)
        const bg = document.getElementById('parallaxBg');
        document.addEventListener('mousemove', (e) => {
            const x = (e.clientX / window.innerWidth) - 0.5;
            const y = (e.clientY / window.innerHeight) - 0.5;

            if (bg) bg.style.transform = `translate(${x * -35}px, ${y * -35}px)`;
            if (container) container.style.transform = `perspective(1200px) rotateY(${x * 5}deg) rotateX(${-y * 5}deg)`;
            document.querySelectorAll('.parallax-icon').forEach(icon => {
                icon.style.marginLeft = `${x * 20}px`;
                icon.style.marginTop = `${y * 20}px`;
            });
        });

        // 3. Blood Cell Floating Particles Canvas
        const canvas = document.getElementById('bloodCanvas');
        const ctx = canvas.getContext('2d');
        let w, h, cells = [];
        const resize = () => { w = canvas.width = window.innerWidth; h = canvas.height = window.innerHeight; };
        window.addEventListener('resize', resize);
        resize();

        for (let i = 0; i < 32; i++) {
            cells.push({
                x: Math.random() * w,
                y: Math.random() * h,
                r: Math.random() * 11 + 5,
                vx: (Math.random() - 0.5) * 0.8,
                vy: (Math.random() - 0.5) * 0.6 - 0.35,
                angle: Math.random() * Math.PI * 2,
                vAngle: (Math.random() - 0.5) * 0.025,
                alpha: Math.random() * 0.45 + 0.15
            });
        }

        function animate() {
            ctx.clearRect(0, 0, w, h);
            cells.forEach(c => {
                c.x += c.vx;
                c.y += c.vy;
                c.angle += c.vAngle;
                if (c.y < -30) c.y = h + 30;
                if (c.x < -30) c.x = w + 30;
                if (c.x > w + 30) c.x = -30;

                ctx.save();
                ctx.translate(c.x, c.y);
                ctx.rotate(c.angle);
                ctx.globalAlpha = c.alpha;

                ctx.beginPath();
                ctx.ellipse(0, 0, c.r, c.r * 0.72, 0, 0, Math.PI * 2);
                ctx.fillStyle = '#ef4444';
                ctx.fill();

                ctx.beginPath();
                ctx.ellipse(0, 0, c.r * 0.45, c.r * 0.28, 0, 0, Math.PI * 2);
                ctx.fillStyle = '#450a0a';
                ctx.fill();
                ctx.restore();
            });
            requestAnimationFrame(animate);
        }
        animate();
    </script>
</body>
</html>