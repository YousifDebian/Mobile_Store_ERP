@extends('layouts.app')

@section('title', $product->name . ' - Inventory Manager')

@section('content')

<div class="mb-6">
    <nav class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
        <a href="{{ route('products.index') }}" class="hover:text-blue-600 transition-colors duration-150">Products</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ $product->name }}</span>
    </nav>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h1>
            <p class="text-gray-500 mt-1 text-sm font-mono">SKU: {{ $product->SKU }}</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('products.edit', $product->product_id) }}"
               class="inline-flex items-center px-5 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <form method="POST" action="{{ route('products.destroy', $product->product_id) }}"
                  onsubmit="return confirm('Are you sure you want to delete this product?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 space-y-6">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50">
                <h2 class="text-base font-semibold text-gray-800">Product Information</h2>
            </div>
            <div class="px-6 py-6 space-y-5">

                <div class="grid grid-cols-2 gap-x-8 gap-y-5">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">SKU</p>
                        <p class="text-sm font-mono font-medium text-gray-900 bg-gray-50 px-3 py-2 rounded-lg border border-gray-100">{{ $product->SKU }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Product ID</p>
                        <p class="text-sm font-mono font-medium text-gray-900 bg-gray-50 px-3 py-2 rounded-lg border border-gray-100">{{ $product->product_id }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Name</p>
                        <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Cost Price</p>
                        <p class="text-sm font-bold text-gray-900 text-lg">${{ number_format($product->cost_price, 2) }}</p>
                    </div>
                </div>

                @if($product->description)
                    <div class="border-t border-gray-100 pt-5">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Description</p>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $product->description }}</p>
                    </div>
                @endif

            </div>
        </div>

    </div>

    <div class="space-y-6">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50">
                <h2 class="text-base font-semibold text-gray-800">Stock Status</h2>
            </div>
            <div class="px-6 py-6 text-center">
                <div class="text-5xl font-bold mb-3
                    {{ $product->quantity == 0 ? 'text-red-600' : ($product->quantity < 20 ? 'text-yellow-600' : 'text-green-600') }}">
                    {{ $product->quantity }}
                </div>
                <p class="text-sm text-gray-500 mb-4">units in stock</p>
                @if($product->quantity == 0)
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-red-100 text-red-700">
                        <span class="w-2 h-2 rounded-full bg-red-500 mr-2"></span>
                        Out of Stock
                    </span>
                @elseif($product->quantity < 20)
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700">
                        <span class="w-2 h-2 rounded-full bg-yellow-500 mr-2"></span>
                        Low Stock
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                        <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                        In Stock
                    </span>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50">
                <h2 class="text-base font-semibold text-gray-800">Meta</h2>
            </div>
            <div class="px-6 py-5 space-y-3">
                @if($product->created_at)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Created</span>
                        <span class="font-medium text-gray-800">{{ $product->created_at->format('M d, Y') }}</span>
                    </div>
                @endif
                @if($product->updated_at)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Last Updated</span>
                        <span class="font-medium text-gray-800">{{ $product->updated_at->format('M d, Y') }}</span>
                    </div>
                @endif
                @if($product->user)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Managed by</span>
                        <span class="font-medium text-gray-800">{{ $product->user->name }}</span>
                    </div>
                @endif
            </div>
        </div>

        <a href="{{ route('products.index') }}"
           class="flex items-center justify-center w-full px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition-colors duration-150">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Products
        </a>

    </div>
</div>

@endsection
