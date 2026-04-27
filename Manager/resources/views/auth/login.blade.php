<x-guest-layout>
    <style>
        /* Custom Styles for Login Page */
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .form-input {
            transition: all 0.3s ease;
            border: 1.5px solid #E2E8F0;
        }
        .form-input:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        .login-btn {
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            transition: all 0.3s ease;
        }
        .login-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        .bg-image {
            background: linear-gradient(135deg, #1E3A8A 0%, #3B82F6 100%);
        }
        .glass-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>

    <div class="fixed inset-0 min-h-screen flex overflow-hidden">
        <!-- Left Side: Visuals -->
        <div class="hidden lg:flex lg:w-1/2 bg-image relative items-center justify-center p-12">
            <div class="absolute inset-0 bg-blue-900/40"></div>
            <div class="relative z-10 max-w-lg text-white">
                <div class="mb-8 flex items-center gap-3">
                    <div class="p-3 bg-white/20 backdrop-blur-md rounded-2xl border border-white/30">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                        </svg>
                    </div>
                    <span class="text-3xl font-bold tracking-tight">MiniStore. <span class="text-blue-200">Admin</span></span>
                </div>
                <h1 class="text-5xl font-extrabold mb-6 leading-tight">Empowering Your Inventory Management.</h1>
                <p class="text-xl text-blue-50/90 leading-relaxed font-medium">
                    Manage your store products, track orders, and monitor your inventory in one unified dashboard.
                </p>
                
                <div class="mt-12 flex gap-4">
                    <div class="flex -space-x-3">
                        @for($i = 1; $i <= 4; $i++)
                            <div class="w-10 h-10 rounded-full border-2 border-blue-400 overflow-hidden bg-slate-200">
                                <img src="https://i.pravatar.cc/100?img={{ $i+10 }}" alt="User">
                            </div>
                        @endfor
                    </div>
                    <div class="text-sm">
                        <p class="font-bold">Join the Admin Team</p>
                        <p class="text-blue-200">Processing hundreds of orders daily.</p>
                    </div>
                </div>
            </div>
            
            <!-- Bottom Glass Panel -->
            <div class="absolute bottom-12 left-12 right-12 glass-header p-6 rounded-2xl flex items-center justify-between text-white/80">
                <div class="flex items-center gap-6 text-sm font-medium">
                   <span>© 2026 MiniStore.</span>
                   <a href="#" class="hover:text-white">Help Center</a>
                   <a href="#" class="hover:text-white">Privacy</a>
                </div>
                <div class="flex gap-4">
                    <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                    <span class="text-[10px] uppercase tracking-widest font-bold">System Status: Online</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-slate-50 relative">
            <div class="absolute top-8 right-8 lg:hidden">
                <div class="flex items-center gap-2">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                    </svg>
                    <span class="text-xl font-bold text-slate-800">MiniStore.</span>
                </div>
            </div>

            <div class="w-full max-w-md">
                <div class="mb-10 text-center lg:text-left">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-2">Welcome Back!</h2>
                    <p class="text-slate-500 font-medium">Please enter your credentials to access the admin portal.</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-6" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5 ml-1">Email Address</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                            </div>
                            <input id="email" 
                                   class="form-input block w-full pl-11 pr-4 py-3 bg-white rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none transition-all" 
                                   type="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus 
                                   placeholder="name@company.com"
                                   autocomplete="username" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 ml-1" />
                    </div>

                    <!-- Password -->
                    <div x-data="{ show: false }">
                        <div class="flex justify-between items-center mb-1.5 ml-1">
                            <label for="password" class="block text-sm font-bold text-slate-700">Password</label>
                            @if (Route::has('password.request'))
                                <a class="text-xs font-bold text-blue-600 hover:text-blue-700 transition-colors" href="{{ route('password.request') }}">
                                    Forgot Password?
                                </a>
                            @endif
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <input id="password" 
                                   class="form-input block w-full pl-11 pr-11 py-3 bg-white rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none transition-all" 
                                   x-bind:type="show ? 'text' : 'password'"
                                   name="password" 
                                   required 
                                   placeholder="••••••••"
                                   autocomplete="current-password" />
                            
                            <button type="button" 
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                                    @click="show = !show">
                                <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z" /></svg>
                                <svg x-show="show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825a9.56 9.56 0 01-1.875.175c-4.478 0-8.268-2.943-9.542-7 1.002-3.364 3.843-6 7.542-7.575M15 12a3 3 0 00-6 0 3 3 0 006 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" /></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 ml-1" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between ml-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="rounded-md border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500 focus:ring-offset-0 w-4 h-4 transition-all" name="remember">
                            <span class="ms-2 text-sm font-medium text-slate-600">Keep me logged in</span>
                        </label>
                    </div>

                    <button type="submit" class="login-btn w-full py-3.5 px-4 rounded-xl text-white font-bold text-lg shadow-lg shadow-blue-200 focus:outline-none active:scale-[0.98] transition-all">
                        Sign In to Portal
                    </button>
                    
                    <div class="text-center mt-6">
                        <p class="text-xs text-slate-400 font-medium">
                            Authorized personnel only. All activities are logged for security purposes.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
