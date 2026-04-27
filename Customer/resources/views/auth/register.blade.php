<x-guest-layout>
    <div class="mb-10">
        <p class="text-xs font-bold uppercase tracking-widest text-indigo-500 mb-3">New Here?</p>
        <h2 class="text-4xl font-black text-gray-900 tracking-tight leading-tight">Create account</h2>
        <p class="text-gray-400 mt-2 font-medium text-sm">Join ModernStore and start shopping today.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
            <input
                id="name" name="name" type="text"
                value="{{ old('name') }}"
                required autofocus autocomplete="name"
                placeholder="John Doe"
                class="form-input"
            />
            @error('name')
                <p class="mt-2 text-xs font-semibold text-red-500 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
            <input
                id="email" name="email" type="email"
                value="{{ old('email') }}"
                required autocomplete="username"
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
            <label for="password" class="block text-sm font-bold text-gray-700 mb-2">Password</label>
            <input
                id="password" name="password" type="password"
                required autocomplete="new-password"
                placeholder="Min. 8 characters"
                class="form-input"
            />
            @error('password')
                <p class="mt-2 text-xs font-semibold text-red-500 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">Confirm Password</label>
            <input
                id="password_confirmation" name="password_confirmation" type="password"
                required autocomplete="new-password"
                placeholder="Re-enter your password"
                class="form-input"
            />
            @error('password_confirmation')
                <p class="mt-2 text-xs font-semibold text-red-500 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Submit -->
        <div class="pt-2">
            <button type="submit" class="submit-btn">
                Create My Account
            </button>
        </div>

        <!-- Divider -->
        <div class="flex items-center gap-4 py-2">
            <div class="flex-1 h-px bg-gray-100"></div>
            <span class="text-xs text-gray-400 font-semibold">OR</span>
            <div class="flex-1 h-px bg-gray-100"></div>
        </div>

        <!-- Login link -->
        <a href="{{ route('login') }}"
           class="flex items-center justify-center w-full py-3.5 px-6 rounded-2xl border-2 border-gray-100 hover:border-indigo-200 hover:bg-indigo-50/50 text-gray-700 hover:text-indigo-700 font-bold text-sm transition-all duration-200">
            Already have an account? Sign in
        </a>
    </form>
</x-guest-layout>
