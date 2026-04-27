<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Shopping Cart') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-8 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @if(count($cart) > 0)
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Cart Items -->
                    <div class="w-full lg:w-2/3">
                        <div class="bg-white shadow-sm sm:rounded-2xl border border-gray-100 overflow-hidden">
                            
                            <div class="px-8 py-6 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                                <h3 class="text-lg font-bold text-gray-900">Items in your cart</h3>
                                <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-bold rounded-full">{{ count($cart) }} Items</span>
                            </div>

                            <ul class="divide-y divide-gray-100">
                                @foreach($cart as $id => $details)
                                    <li class="p-8 flex flex-col sm:flex-row gap-6 hover:bg-gray-50 transition duration-150">
                                        
                                        <div class="flex-1 flex flex-col justify-between">
                                            <div class="mb-4">
                                                <div class="flex items-start justify-between">
                                                    <div>
                                                        <span class="text-xs font-mono text-gray-400 mb-1 inline-block">SKU: {{ $details['sku'] }}</span>
                                                        <a href="{{ route('products.show', $id) }}" class="block">
                                                            <h4 class="text-xl font-bold text-gray-900 hover:text-indigo-600 transition leading-tight mb-2">{{ $details['name'] }}</h4>
                                                        </a>
                                                    </div>
                                                    <div class="text-right ml-4">
                                                        <p class="text-2xl font-black text-indigo-600">${{ number_format($details['price'], 2) }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100/50">
                                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center bg-white border border-gray-200 rounded-lg p-1 shadow-sm">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="product_id" value="{{ $id }}">
                                                    <label for="quantity-{{ $id }}" class="sr-only">Quantity</label>
                                                    <span class="px-3 text-sm font-medium text-gray-500">Qty</span>
                                                    <input type="number" name="quantity" id="quantity-{{ $id }}" value="{{ $details['quantity'] }}" min="1" class="w-16 h-8 text-center border-0 bg-transparent p-0 text-gray-900 focus:ring-0 font-bold" onchange="this.form.submit()">
                                                </form>

                                                <form action="{{ route('cart.remove') }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="product_id" value="{{ $id }}">
                                                    <button type="submit" class="inline-flex items-center text-sm font-medium text-red-500 hover:text-red-700 px-3 py-2 rounded-lg hover:bg-red-50 transition">
                                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                        Remove
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="w-full lg:w-1/3">
                        <div class="bg-indigo-900 shadow-xl rounded-2xl p-8 sticky top-6 relative overflow-hidden">
                            <!-- Background decoration -->
                            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500 opacity-20 rounded-full blur-2xl transform translate-x-1/2 -translate-y-1/2"></div>
                            
                            <h3 class="text-xl font-bold text-white mb-8 relative z-10">Order Summary</h3>
                            
                            <div class="space-y-4 mb-8 relative z-10">
                                <div class="flex justify-between text-indigo-100">
                                    <span class="text-sm">Subtotal</span>
                                    <span class="font-medium">${{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-indigo-100">
                                    <span class="text-sm">Shipping</span>
                                    <span class="text-green-400 font-bold tracking-wide uppercase text-xs mt-0.5">Free Delivery</span>
                                </div>
                                <div class="border-t border-indigo-700/50 pt-6 mt-6 flex justify-between items-end">
                                    <span class="text-lg font-medium text-white">Total</span>
                                    <span class="text-4xl font-black text-white tracking-tight">${{ number_format($subtotal, 2) }}</span>
                                </div>
                            </div>

                            <div class="relative z-10 space-y-3">
                                <a href="{{ route('checkout.index') }}" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl text-lg font-bold text-indigo-900 bg-white hover:bg-indigo-50 focus:outline-none focus:ring-4 focus:ring-indigo-400 transition shadow-lg shadow-black/10">
                                    Proceed to Checkout
                                </a>
                                <a href="{{ route('products.index') }}" class="w-full flex justify-center py-3 px-4 rounded-xl text-sm font-medium text-indigo-200 hover:text-white hover:bg-indigo-800 transition">
                                    Continue Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-16 md:p-24 text-center max-w-3xl mx-auto">
                    <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-8 border border-gray-100">
                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <h3 class="text-3xl font-black text-gray-900 mb-4 tracking-tight">Your cart is empty</h3>
                    <p class="text-gray-500 mb-10 text-lg">Looks like you haven't added anything to your cart yet. Discover our premium collection.</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center px-8 py-4 border border-transparent text-lg font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                        Start Shopping
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
