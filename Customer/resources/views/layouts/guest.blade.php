<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ModernStore') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { font-family: 'Inter', sans-serif; }

        /* Animated left panel gradient */
        .panel-bg {
            background: linear-gradient(160deg, #312e81 0%, #4c1d95 40%, #1e1b4b 100%);
            background-size: 200% 200%;
            animation: panelShift 8s ease infinite;
            position: relative;
            overflow: hidden;
        }
        @keyframes panelShift {
            0%   { background-position: 0% 0%; }
            50%  { background-position: 100% 100%; }
            100% { background-position: 0% 0%; }
        }

        /* Orb decorations */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(70px);
            pointer-events: none;
        }
        .orb-a { width: 350px; height: 350px; background: rgba(139,92,246,0.3); top: -80px; left: -80px; animation: orbFloat 9s ease-in-out infinite; }
        .orb-b { width: 280px; height: 280px; background: rgba(99,102,241,0.2); bottom: -60px; right: -60px; animation: orbFloat 12s ease-in-out infinite reverse; }
        .orb-c { width: 200px; height: 200px; background: rgba(167,139,250,0.15); top: 50%; left: 50%; transform: translate(-50%,-50%); animation: orbFloat 7s ease-in-out infinite 2s; }
        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0); }
            50%       { transform: translate(20px, -20px); }
        }

        /* Grid overlay on left panel */
        .panel-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 48px 48px;
        }

        /* Nav buttons on left panel */
        .nav-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.5rem;
            border-radius: 16px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.25s ease;
            cursor: pointer;
            text-decoration: none;
        }
        .nav-btn-active {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: #fff;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2), inset 0 1px 0 rgba(255,255,255,0.15);
        }
        .nav-btn-inactive {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.55);
        }
        .nav-btn-inactive:hover {
            background: rgba(255,255,255,0.07);
            border-color: rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.85);
            transform: translateY(-1px);
        }

        /* Logo glow */
        .logo-icon {
            box-shadow: 0 0 25px rgba(167,139,250,0.5);
            animation: logoGlow 3s ease-in-out infinite;
        }
        @keyframes logoGlow {
            0%, 100% { box-shadow: 0 0 20px rgba(167,139,250,0.4); }
            50%       { box-shadow: 0 0 40px rgba(167,139,250,0.7); }
        }

        /* Form inputs */
        .form-input {
            display: block;
            width: 100%;
            padding: 0.875rem 1.125rem;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            font-size: 0.9375rem;
            color: #0f172a;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .form-input:focus {
            background: #fff;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.1);
        }
        .form-input::placeholder { color: #94a3b8; }

        /* Submit button */
        .submit-btn {
            width: 100%;
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: #fff;
            font-weight: 800;
            font-size: 1rem;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.25s ease;
            box-shadow: 0 8px 24px rgba(99,102,241,0.4);
            letter-spacing: 0.01em;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(99,102,241,0.55);
        }
        .submit-btn:active { transform: translateY(0); }
        .submit-btn::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent);
            animation: shimmer 3.5s infinite;
        }
        @keyframes shimmer {
            0%   { left: -100%; }
            100% { left: 200%; }
        }

        /* Right panel slide in */
        .form-panel {
            animation: formSlide 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes formSlide {
            from { opacity: 0; transform: translateX(30px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* Left content fade up */
        .panel-content {
            animation: panelFadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }
        @keyframes panelFadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Badge */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border-radius: 100px;
            padding: 8px 16px;
            font-size: 0.75rem;
            font-weight: 600;
            color: rgba(255,255,255,0.6);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
    </style>
</head>
<body class="bg-white" style="overflow:hidden; height:100vh;">

<div class="flex h-screen">

    {{-- ===== LEFT PANEL ===== --}}
    <div class="hidden lg:flex lg:w-5/12 xl:w-[42%] panel-bg flex-col">
        <div class="orb orb-a"></div>
        <div class="orb orb-b"></div>
        <div class="orb orb-c"></div>
        <div class="panel-grid"></div>

        <div class="relative z-10 flex flex-col h-full p-10 xl:p-14 panel-content">
            
            <!-- Logo -->
            <a href="{{ route('welcome') }}" class="flex items-center gap-3 mb-auto">
                <div class="logo-icon w-11 h-11 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <span class="text-xl font-black text-white tracking-tight">ModernStore</span>
            </a>

            <!-- Center: Navigation buttons -->
            <div class="flex flex-col gap-4 my-auto">
                <div class="badge mb-6">
                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
                    Customer Portal
                </div>

                <a href="{{ route('login') }}" class="nav-btn {{ request()->routeIs('login') ? 'nav-btn-active' : 'nav-btn-inactive' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-base font-bold">Login</div>
                            <div class="text-xs opacity-60 font-normal mt-0.5">Access your account</div>
                        </div>
                    </div>
                    <svg class="w-4 h-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <a href="{{ route('register') }}" class="nav-btn {{ request()->routeIs('register') ? 'nav-btn-active' : 'nav-btn-inactive' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-base font-bold">Register</div>
                            <div class="text-xs opacity-60 font-normal mt-0.5">Create a new account</div>
                        </div>
                    </div>
                    <svg class="w-4 h-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <!-- Bottom note -->
            <p class="text-white/25 text-xs font-medium mt-auto">
                © {{ date('Y') }} ModernStore · Authorized customers only
            </p>
        </div>
    </div>

    {{-- ===== RIGHT PANEL (Form) ===== --}}
    <div class="w-full lg:w-7/12 xl:w-[58%] flex flex-col justify-center items-center px-8 sm:px-16 lg:px-20 xl:px-28 bg-white overflow-y-auto form-panel">
        
        <!-- Mobile logo -->
        <div class="lg:hidden mb-10 flex items-center gap-3">
            <div class="w-10 h-10 bg-indigo-600 rounded-2xl flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <span class="text-xl font-black text-gray-900 tracking-tight">ModernStore</span>
        </div>

        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </div>

</div>

</body>
</html>
