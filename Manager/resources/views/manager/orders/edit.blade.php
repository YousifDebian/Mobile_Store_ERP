@extends('layouts.app')

@section('title', 'Edit Order #' . $order->order_id . ' - Inventory Manager')

@section('content')

<div class="mb-6">
    <nav class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
        <a href="{{ route('orders.index') }}" class="hover:text-blue-600 transition-colors duration-150">Orders</a>
        <span>/</span>
        <a href="{{ route('orders.show', $order->order_id) }}" class="hover:text-blue-600 transition-colors duration-150">Order #{{ $order->order_id }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">Edit</span>
    </nav>
    <h1 class="text-2xl font-bold text-gray-900">Edit Order #{{ $order->order_id }}</h1>
    <p class="text-gray-500 mt-1 text-sm">Update the order details below</p>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-800">Order Details</h2>
            <span class="text-xs font-mono text-gray-400 bg-gray-100 px-2 py-1 rounded">ID: {{ $order->order_id }}</span>
        </div>

        {{-- فورم التحديث الرئيسي --}}
        <form id="update-form" method="POST" action="{{ route('orders.update', $order->order_id) }}" class="px-6 py-6 space-y-6">
            @csrf
            @method('PUT')

            {{-- Order Status --}}
            <div>
                <label for="order_status" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Order Status <span class="text-red-500">*</span>
                </label>
                <select id="order_status"
                        name="order_status"
                        class="w-full px-4 py-2.5 border rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 bg-white
                               {{ $errors->has('order_status') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                    @foreach(['Pending', 'Shipped', 'Cancelled'] as $status)
                        <option value="{{ $status }}" {{ old('order_status', $order->order_status) === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
                @error('order_status')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Total Price --}}
            <div>
                <label for="total_price" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Total Price <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">$</span>
                    <input type="number"
                           id="total_price"
                           name="total_price"
                           value="{{ old('total_price', $order->total_price) }}"
                           placeholder="0.00"
                           step="0.01"
                           min="0"
                           class="w-full pl-8 pr-4 py-2.5 border rounded-lg text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150
                                  {{ $errors->has('total_price') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                </div>
                @error('total_price')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Total Amount --}}
            <div>
                <label for="total_amount" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Total Amount <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="total_amount"
                       name="total_amount"
                       value="{{ old('total_amount', $order->total_amount) }}"
                       placeholder="e.g. 5 items"
                       maxlength="30"
                       class="w-full px-4 py-2.5 border rounded-lg text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150
                              {{ $errors->has('total_amount') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                @error('total_amount')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Order Date --}}
            <div>
                <label for="order_date" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Order Date <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local"
                       id="order_date"
                       name="order_date"
                       value="{{ old('order_date', \Carbon\Carbon::parse($order->order_date)->format('Y-m-d\TH:i')) }}"
                       class="w-full px-4 py-2.5 border rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150
                              {{ $errors->has('order_date') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                @error('order_date')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Actions Row --}}
            <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                {{-- زر الحذف: يستدعي فورم الحذف الخارجي --}}
                <button type="button"
                        onclick="if(confirm('Delete this order permanently?')) document.getElementById('delete-form').submit();"
                        class="px-5 py-2.5 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-semibold rounded-lg transition-colors duration-150">
                    Delete Order
                </button>

                <div class="flex items-center space-x-3">
                    <a href="{{ route('orders.show', $order->order_id) }}"
                       class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition-colors duration-150">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-6 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors duration-150">
                        Update Order
                    </button>
                </div>
            </div>
        </form>

        {{-- فورم الحذف المخفي (منفصل تماماً) --}}
        <form id="delete-form" method="POST" action="{{ route('orders.destroy', $order->order_id) }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>

    </div>
</div>

@endsection
