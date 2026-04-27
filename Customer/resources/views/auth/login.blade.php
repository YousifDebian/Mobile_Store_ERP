<x-guest-layout>
    <div class="mb-10">
        <p class="text-xs font-bold uppercase tracking-widest text-indigo-500 mb-3">Customer Portal</p>
        <h2 class="text-4xl font-black text-gray-900 tracking-tight leading-tight">Welcome back</h2>
        <p class="text-gray-400 mt-2 font-medium text-sm">Sign in to access your account and orders.</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 text-sm rounded-2xl font-medium">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
            <input
                id="email" name="email" type="email"
                value="{{ old('email') }}"
                required autofocus autocomplete="username"
                placeholder="you@example.com"
                class="form-input"
            />
            @error('email')
                <p class="mt-2 text-xs font-semibold text-red-500 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-sm font-bold text-gray-700">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-indigo-500 hover:text-indigo-700 transition-colors">
                        Forgot password?
                    </a>
                @endif
            </div>
            <input
                id="password" name="password" type="password"
                required autocomplete="current-password"
                placeholder="••••••••"
                class="form-input"
            />
            @error('password')
                <p class="mt-2 text-xs font-semibold text-red-500 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Remember me -->
        <div class="flex items-center">
            <input id="remember_me" name="remember" type="checkbox"
                class="w-4 h-4 rounded-md border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
            <label for="remember_me" class="ml-3 text-sm font-medium text-gray-600 cursor-pointer">
                Remember me for 30 days
            </label>
        </div>

        <!-- Submit -->
        <div class="pt-2">
            <button type="submit" class="submit-btn">
                Sign in to your account
            </button>
        </div>

        <!-- Divider -->
        <div class="flex items-center gap-4 py-2">
            <div class="flex-1 h-px bg-gray-100"></div>
            <span class="text-xs text-gray-400 font-semibold">OR</span>
            <div class="flex-1 h-px bg-gray-100"></div>
        </div>

        <!-- Register link -->
        <a href="{{ route('register') }}"
           class="flex items-center justify-center w-full py-3.5 px-6 rounded-2xl border-2 border-gray-100 hover:border-indigo-200 hover:bg-indigo-50/50 text-gray-700 hover:text-indigo-700 font-bold text-sm transition-all duration-200">
            Create a new account
        </a>
    </form>
</x-guest-layout>
