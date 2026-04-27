<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ModernStore</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Inter', sans-serif; }

        body {
            background: #06060f;
            overflow: hidden;
            height: 100vh;
        }

        /* Animated mesh gradient background */
        .bg-mesh {
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 50%, rgba(99, 102, 241, 0.18) 0%, transparent 60%),
                radial-gradient(ellipse 60% 80% at 80% 20%, rgba(139, 92, 246, 0.15) 0%, transparent 60%),
                radial-gradient(ellipse 50% 70% at 60% 80%, rgba(59, 130, 246, 0.12) 0%, transparent 60%),
                #06060f;
            animation: meshMove 12s ease-in-out infinite alternate;
        }
        @keyframes meshMove {
            0%   { background-position: 0% 0%; }
            100% { background-position: 100% 100%; }
        }

        /* Grid overlay */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* Floating particles */
        .particle {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
        }
        .p1 { width: 4px; height: 4px; background: rgba(99,102,241,0.6); top: 15%; left: 20%; animation: drift 7s ease-in-out infinite; }
        .p2 { width: 3px; height: 3px; background: rgba(139,92,246,0.5); top: 70%; left: 75%; animation: drift 9s ease-in-out infinite reverse; }
        .p3 { width: 5px; height: 5px; background: rgba(59,130,246,0.4); top: 40%; left: 85%; animation: drift 11s ease-in-out infinite 2s; }
        .p4 { width: 2px; height: 2px; background: rgba(167,139,250,0.7); top: 80%; left: 30%; animation: drift 8s ease-in-out infinite 1s; }
        .p5 { width: 4px; height: 4px; background: rgba(99,102,241,0.5); top: 25%; left: 60%; animation: drift 10s ease-in-out infinite 3s; }
        @keyframes drift {
            0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.6; }
            33%  { transform: translate(20px, -30px) scale(1.2); opacity: 1; }
            66%  { transform: translate(-15px, 15px) scale(0.8); opacity: 0.4; }
        }

        /* Card */
        .card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow: 0 40px 100px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.08);
        }

        /* Entrance animation */
        .slide-up {
            animation: slideUp 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.25s; }
        .delay-3 { animation-delay: 0.4s; }

        /* Logo pulse */
        .logo-glow {
            box-shadow: 0 0 30px rgba(99, 102, 241, 0.5);
            animation: logoPulse 3s ease-in-out infinite;
        }
        @keyframes logoPulse {
            0%, 100% { box-shadow: 0 0 20px rgba(99,102,241,0.4); }
            50%       { box-shadow: 0 0 40px rgba(99,102,241,0.7), 0 0 80px rgba(139,92,246,0.3); }
        }

        /* Button hover effects */
        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #7c7ff1, #a78bfa);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .btn-primary:hover::before { opacity: 1; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 15px 40px rgba(99,102,241,0.5); }
        .btn-primary span { position: relative; z-index: 1; }

        .btn-ghost {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            transition: all 0.3s ease;
        }
        .btn-ghost:hover {
            background: rgba(255,255,255,0.12);
            border-color: rgba(255,255,255,0.25);
            transform: translateY(-2px);
        }

        /* Divider line */
        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        }
    </style>
</head>
<body>
    <div class="bg-mesh"></div>
    <div class="bg-grid"></div>

    <!-- Particles -->
    <div class="particle p1"></div>
    <div class="particle p2"></div>
    <div class="particle p3"></div>
    <div class="particle p4"></div>
    <div class="particle p5"></div>

    <!-- Center content -->
    <div class="relative z-10 h-screen flex flex-col items-center justify-center px-6">

        <!-- Logo -->
        <div class="slide-up delay-1 mb-12 flex flex-col items-center">
            <div class="logo-glow w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl flex items-center justify-center mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <h1 class="text-4xl font-black text-white tracking-tight">ModernStore</h1>
            <p class="text-white/40 mt-2 font-medium">Premium Mobile Experience</p>
        </div>

        <!-- Card with buttons -->
        <div class="slide-up delay-2 card rounded-3xl p-8 w-full max-w-sm">
            <div class="divider mb-8">
                <span class="text-white/30 text-xs font-semibold uppercase tracking-widest">Customer Portal</span>
            </div>

            <div class="space-y-4">
                <!-- Login -->
                <a href="{{ route('login') }}" class="btn-primary flex items-center justify-between w-full px-6 py-4 rounded-2xl text-white font-bold text-base group">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span>Login</span>
                    </span>
                    <svg class="w-4 h-4 opacity-60 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <!-- Register -->
                <a href="{{ route('register') }}" class="btn-ghost flex items-center justify-between w-full px-6 py-4 rounded-2xl text-white font-bold text-base group">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        <span>Register</span>
                    </span>
                    <svg class="w-4 h-4 opacity-60 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Footer hint -->
        <div class="slide-up delay-3 mt-8 text-center">
            <p class="text-white/20 text-xs font-medium">Authorized customers only</p>
        </div>

    </div>
</body>
</html>
