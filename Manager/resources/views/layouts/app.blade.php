<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventory Manager')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-700 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                        <svg class="w-8 h-8 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                        </svg>
                        <span class="text-xl font-bold tracking-tight">Inventory Manager</span>
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2 rounded-md text-sm font-medium transition-colors duration-150
                              {{ request()->routeIs('dashboard') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600' }}">
                        Dashboard
                    </a>
                    @can('manage-products')
                        <a href="{{ route('products.index') }}"
                           class="px-4 py-2 rounded-md text-sm font-medium transition-colors duration-150
                                  {{ request()->routeIs('products.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600' }}">
                            Products
                        </a>
                    @endcan
                    @can('manage-orders')
                        <a href="{{ route('orders.index') }}"
                           class="px-4 py-2 rounded-md text-sm font-medium transition-colors duration-150
                                  {{ request()->routeIs('orders.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600' }}">
                            Orders
                        </a>
                    @endcan
                </div>

                <div class="flex items-center space-x-3">
                    <span class="text-blue-200 text-sm hidden sm:block">{{ auth()->user()->name ?? 'Manager' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="bg-blue-800 hover:bg-blue-900 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors duration-150">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        @if(session('success'))
            <div class="mb-6 flex items-center bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg shadow-sm">
                <svg class="w-5 h-5 mr-3 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 flex items-center bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg shadow-sm">
                <svg class="w-5 h-5 mr-3 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="bg-white border-t border-gray-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <p class="text-center text-sm text-gray-500">&copy; {{ date('Y') }} Inventory Manager System. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
