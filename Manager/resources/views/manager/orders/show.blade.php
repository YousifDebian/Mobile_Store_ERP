@extends('layouts.app')

@section('title', 'Order #' . $order->order_id . ' - Inventory Manager')

@section('content')

<div class="mb-6">
    <nav class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
        <a href="{{ route('orders.index') }}" class="hover:text-blue-600 transition-colors duration-150">Orders</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">Order #{{ $order->order_id }}</span>
    </nav>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Order #{{ $order->order_id }}</h1>
            <p class="text-gray-500 mt-1 text-sm">Placed on {{ \Carbon\Carbon::parse($order->order_date)->format('F d, Y \a\t H:i') }}</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('orders.edit', $order->order_id) }}"
               class="inline-flex items-center px-5 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Order
            </a>
            <form method="POST" action="{{ route('orders.destroy', $order->order_id) }}"
                  onsubmit="return confirm('Are you sure you want to delete this order?')">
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

    {{-- Main Info --}}
    <div class="lg:col-span-2 space-y-6">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50">
                <h2 class="text-base font-semibold text-gray-800">Order Information</h2>
            </div>
            <div class="px-6 py-6">
                <div class="grid grid-cols-2 gap-x-8 gap-y-5">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Order ID</p>
                        <p class="text-sm font-mono font-semibold text-gray-900 bg-gray-50 px-3 py-2 rounded-lg border border-gray-100">#{{ $order->order_id }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Status</p>
                        <div class="mt-1">
                            @if($order->order_status === 'Pending')
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700">
                                    <span class="w-2 h-2 rounded-full bg-yellow-500 mr-2"></span>Pending
                                </span>
                            @elseif($order->order_status === 'Shipped')
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-blue-100 text-blue-700">
                                    <span class="w-2 h-2 rounded-full bg-blue-500 mr-2"></span>Shipped
                                </span>
                            @elseif($order->order_status === 'Cancelled')
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-red-100 text-red-700">
                                    <span class="w-2 h-2 rounded-full bg-red-500 mr-2"></span>Cancelled
                                </span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Total Price</p>
                        <p class="text-2xl font-bold text-gray-900">${{ number_format($order->total_price, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Total Amount</p>
                        <p class="text-sm font-medium text-gray-900">{{ $order->total_amount }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Order Date</p>
                        <p class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Customer</p>
                        <p class="text-sm font-medium text-gray-900">
                            @if($order->user)
                                {{ $order->user->name }}
                                <br>
                                <span class="text-gray-400 text-xs ml-1">email: {{ $order->user->email }}</span>
                                <br>
                                <span class="text-gray-400 text-xs ml-1">Phone: {{ $order->user->phone }}</span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Sidebar --}}
    <div class="space-y-6">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50">
                <h2 class="text-base font-semibold text-gray-800">Timeline</h2>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Order Placed</p>
                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y') }}</p>
                    </div>
                </div>
                @if($order->created_at)
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Record Created</p>
                            <p class="text-xs text-gray-400">{{ $order->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                @endif
                @if($order->updated_at && $order->updated_at != $order->created_at)
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Last Updated</p>
                            <p class="text-xs text-gray-400">{{ $order->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <a href="{{ route('orders.index') }}"
           class="flex items-center justify-center w-full px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition-colors duration-150">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Orders
        </a>

    </div>
</div>

@endsection
