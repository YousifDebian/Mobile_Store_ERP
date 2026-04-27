<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Store') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Filters & Search -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl mb-8 p-6 border border-gray-100">
                <form method="GET" action="{{ route('products.index') }}" class="flex flex-col md:flex-row gap-4 justify-between items-center">
                    <div class="w-full md:w-1/2">
                        <label for="search" class="sr-only">Search</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" class="block w-full pl-11 pr-4 py-3 border-0 ring-1 ring-gray-200 rounded-xl leading-5 bg-gray-50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm transition duration-200" placeholder="Search products...">
                        </div>
                    </div>
                    
                    <div class="w-full md:w-auto flex items-center gap-3">
                        <label for="sort" class="text-sm text-gray-500 font-medium whitespace-nowrap">Sort by:</label>
                        <div class="relative">
                            <select name="sort" id="sort" onchange="this.form.submit()" class="appearance-none bg-gray-50 block w-full pl-4 pr-10 py-3 text-sm font-medium border-0 ring-1 ring-gray-200 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 rounded-xl transition duration-200">
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Arrivals</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Product Grid -->
            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-xl hover:-translate-y-1 transition duration-300 group relative flex flex-col h-full">
                            
                            @if($product->quantity < 5 && $product->quantity > 0)
                                <span class="absolute top-4 right-4 bg-orange-100 text-orange-800 text-xs font-bold px-3 py-1 rounded-full border border-orange-200">Low Stock</span>
                            @elseif($product->quantity == 0)
                                <span class="absolute top-4 right-4 bg-red-100 text-red-800 text-xs font-bold px-3 py-1 rounded-full border border-red-200">Out of Stock</span>
                            @endif

                            <div class="mb-4 pt-6">
                                <span class="text-xs font-mono text-indigo-400 bg-indigo-50 px-2 py-1 rounded-md mb-3 inline-block">SKU: {{ $product->SKU }}</span>
                                <a href="{{ route('products.show', $product->product_id) }}" class="block">
                                    <h3 class="text-xl font-bold text-gray-900 leading-tight mb-2 group-hover:text-indigo-600 transition duration-150 line-clamp-2">
                                        {{ $product->name }}
                                    </h3>
                                </a>
                                <p class="text-sm text-gray-500 line-clamp-3 mb-4">
                                    {{ $product->description ?: 'No description available for this product.' }}
                                </p>
                            </div>
                            
                            <div class="mt-auto border-t border-gray-50 pt-4 flex items-center justify-between">
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-400 font-medium uppercase tracking-wider">Price</span>
                                    <span class="text-2xl font-black text-gray-900">${{ number_format($product->cost_price, 2) }}</span>
                                </div>
                                
                                <form action="{{ route('cart.add', $product->product_id) }}" method="POST">
                                    @csrf
                                    <button type="submit" @if($product->quantity == 0) disabled @endif class="flex items-center justify-center w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white hover:shadow-lg hover:shadow-indigo-200 transition-all duration-200 disabled:bg-gray-100 disabled:text-gray-400 disabled:shadow-none disabled:cursor-not-allowed" title="Add to Cart">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center max-w-2xl mx-auto">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">No products found</h3>
                    <p class="text-gray-500 mb-8 text-lg">Try adjusting your search or filter to find what you're looking for.</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-xl text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition duration-150">
                        Clear Filters
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
