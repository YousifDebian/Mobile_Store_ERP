@extends('layouts.app')

@section('title', 'Edit Product - Inventory Manager')

@section('content')

<div class="mb-6">
    <nav class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
        <a href="{{ route('products.index') }}" class="hover:text-blue-600 transition-colors duration-150">Products</a>
        <span>/</span>
        <a href="{{ route('products.show', $product->product_id) }}" class="hover:text-blue-600 transition-colors duration-150">{{ $product->name }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">Edit</span>
    </nav>
    <h1 class="text-2xl font-bold text-gray-900">Edit Product</h1>
    <p class="text-gray-500 mt-1 text-sm">Update the details for <span class="font-medium text-gray-700">{{ $product->name }}</span></p>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-800">Product Details</h2>
            <span class="text-xs font-mono text-gray-400 bg-gray-100 px-2 py-1 rounded">ID: {{ $product->product_id }}</span>
        </div>

        <form method="POST" action="{{ route('products.update', $product->product_id) }}" class="px-6 py-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="SKU" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    SKU <span class="text-red-500">*</span>
                </label>
                <input type="text"
                    id="SKU"
                    name="SKU"
                    value="{{ old('SKU', $product->SKU) }}"
                    placeholder="e.g. PROD-001"
                    class="w-full px-4 py-2.5 border rounded-lg text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150
                              {{ $errors->has('SKU') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                @error('SKU')
                <p class="mt-1.5 text-xs text-red-600 flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    {{ $message }}
                </p>
                @enderror
            </div>

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Name <span class="text-red-500">*</span>
                </label>
                <input type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $product->name) }}"
                    placeholder="Product name"
                    class="w-full px-4 py-2.5 border rounded-lg text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150
                              {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                @error('name')
                <p class="mt-1.5 text-xs text-red-600 flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    {{ $message }}
                </p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">Description</label>
                <textarea id="description"
                    name="description"
                    rows="4"
                    placeholder="Optional product description..."
                    class="w-full px-4 py-2.5 border rounded-lg text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 resize-none
                                 {{ $errors->has('description') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">{{ old('description', $product->description) }}</textarea>
                @error('description')
                <p class="mt-1.5 text-xs text-red-600 flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    {{ $message }}
                </p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="cost_price" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Cost Price <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">$</span>
                        <input type="number"
                            id="cost_price"
                            name="cost_price"
                            value="{{ old('cost_price', $product->cost_price) }}"
                            placeholder="0.00"
                            step="0.01"
                            min="0"
                            class="w-full pl-8 pr-4 py-2.5 border rounded-lg text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150
                                      {{ $errors->has('cost_price') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                    </div>
                    @error('cost_price')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Quantity <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                        id="quantity"
                        name="quantity"
                        value="{{ old('quantity', $product->quantity) }}"
                        placeholder="0"
                        min="0"
                        class="w-full px-4 py-2.5 border rounded-lg text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150
                                  {{ $errors->has('quantity') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                    @error('quantity')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>
            </div>

            {{-- Footer الأزرار --}}
            <div class="flex items-center justify-between pt-2 border-t border-gray-100">

                {{-- زر الحذف على اليسار — form منفصل بس جوه نفس الـ div --}}
                <button type="button"
                    onclick="document.getElementById('delete-form').submit()"
                    class="px-5 py-2.5 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-semibold rounded-lg transition-colors duration-150">
                    Delete Product
                </button>

                {{-- Cancel + Update على اليمين --}}
                <div class="flex items-center space-x-3">
                    <a href="{{ route('products.show', $product->product_id) }}"
                        class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition-colors duration-150">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors duration-150">
                        Update Product
                    </button>
                </div>

            </div>
        </form>

        
        <form id="delete-form"
            method="POST"
            action="{{ route('products.destroy', $product->product_id) }}"
            onsubmit="return confirm('Are you sure you want to delete this product? This cannot be undone.')">
            @csrf
            @method('DELETE')
        </form>

    </div>
</div>

@endsection
