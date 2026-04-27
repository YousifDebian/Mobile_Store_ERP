<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2 text-sm text-gray-500 font-medium">
            <a href="{{ route('products.index') }}" class="hover:text-indigo-600 transition">Store</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-gray-900 truncate max-w-[200px] sm:max-w-xs">{{ $product->name }}</span>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-8 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl flex items-center shadow-sm">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-4 shrink-0">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="font-medium">{{ session('success') }}</span>
                    <a href="{{ route('cart.index') }}" class="ml-auto inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-green-700 bg-green-100 hover:bg-green-200 transition">
                        View Cart
                    </a>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 p-8 sm:p-16 relative">
                
                <!-- Background Decoration -->
                <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-indigo-50 opacity-50 blur-3xl pointer-events-none"></div>

                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-6">
                        <span class="inline-flex items-center px-3 py-1 rounded-md text-sm font-mono font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                            SKU: {{ $product->SKU }}
                        </span>
                        
                        @if($product->quantity > 0)
                            <div class="flex items-center space-x-2 bg-green-50 px-3 py-1 rounded-full border border-green-100">
                                <span class="flex h-2.5 w-2.5 relative">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                                </span>
                                <span class="text-sm font-bold text-green-700">{{ $product->quantity }} in stock</span>
                            </div>
                        @else
                            <div class="flex items-center space-x-2 bg-red-50 px-3 py-1 rounded-full border border-red-100">
                                <span class="flex h-2.5 w-2.5 relative">
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></span>
                                </span>
                                <span class="text-sm font-bold text-red-700">Out of Stock</span>
                            </div>
                        @endif
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-black text-gray-900 mb-6 leading-tight tracking-tight">
                        {{ $product->name }}
                    </h1>
                    
                    <div class="text-5xl font-black text-indigo-600 mb-10 tracking-tight">
                        ${{ number_format($product->cost_price, 2) }}
                    </div>

                    <div class="prose prose-lg text-gray-600 mb-12 max-w-none leading-relaxed">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Product Description</h3>
                        <p>{{ $product->description ?: 'No description available for this product.' }}</p>
                    </div>

                    <form action="{{ route('cart.add', $product->product_id) }}" method="POST" class="mt-8 pt-8 border-t border-gray-100">
                        @csrf
                        <div class="flex flex-col sm:flex-row gap-4">
                            <button type="submit" @if($product->quantity <= 0) disabled @endif class="flex-1 flex items-center justify-center px-8 py-5 border border-transparent text-lg font-bold rounded-2xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200 disabled:bg-gray-200 disabled:text-gray-400 disabled:cursor-not-allowed transition duration-200 shadow-lg shadow-indigo-200 disabled:shadow-none">
                                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                Add to Cart
                            </button>
                            <a href="{{ route('products.index') }}" class="flex items-center justify-center px-8 py-5 border-2 border-gray-200 text-lg font-bold rounded-2xl text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-300 transition duration-200">
                                Continue Shopping
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Related Products -->
            @if($relatedProducts->count() > 0)
                <div class="mt-16 sm:mt-24">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-2xl font-bold text-gray-900">You may also like</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($relatedProducts as $related)
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition duration-300 group flex flex-col h-full">
                                <span class="text-xs font-mono text-gray-400 mb-2">SKU: {{ $related->SKU }}</span>
                                <a href="{{ route('products.show', $related->product_id) }}" class="block mb-4 flex-grow">
                                    <h3 class="text-base font-bold text-gray-900 leading-snug group-hover:text-indigo-600 transition line-clamp-2">{{ $related->name }}</h3>
                                </a>
                                <div class="mt-auto border-t border-gray-50 pt-4 flex items-center justify-between">
                                    <p class="text-lg font-black text-indigo-600">${{ number_format($related->cost_price, 2) }}</p>
                                    <a href="{{ route('products.show', $related->product_id) }}" class="text-gray-400 hover:text-indigo-600">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
