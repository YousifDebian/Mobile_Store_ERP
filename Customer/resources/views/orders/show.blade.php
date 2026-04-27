<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
            <a href="{{ route('orders.index') }}" class="text-gray-500 hover:text-indigo-600 transition-colors">My Orders</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span>Order #{{ str_pad($order->order_id, 8, '0', STR_PAD_LEFT) }}</span>
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white shadow-sm sm:rounded-2xl border border-gray-100 overflow-hidden">
                <!-- Order Header -->
                <div class="border-b border-gray-100 bg-gray-50/50 p-6 sm:p-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
                    <div>
                        <h1 class="text-2xl font-extrabold text-gray-900 mb-2">Order Details</h1>
                        <p class="text-gray-500">Placed on {{ \Carbon\Carbon::parse($order->order_date)->format('F d, Y - h:i A') }}</p>
                    </div>
                    <div class="text-right">
                        <div class="inline-flex mb-2">
                            @if(strtolower($order->order_status) == 'pending')
                                <span class="px-4 py-1.5 bg-yellow-100 text-yellow-800 text-sm font-bold rounded-full border border-yellow-200 shadow-sm">Pending</span>
                            @elseif(strtolower($order->order_status) == 'processing')
                                <span class="px-4 py-1.5 bg-blue-100 text-blue-800 text-sm font-bold rounded-full border border-blue-200 shadow-sm">Processing</span>
                            @elseif(strtolower($order->order_status) == 'completed' || strtolower($order->order_status) == 'delivered')
                                <span class="px-4 py-1.5 bg-green-100 text-green-800 text-sm font-bold rounded-full border border-green-200 shadow-sm">Completed</span>
                            @elseif(strtolower($order->order_status) == 'cancelled')
                                <span class="px-4 py-1.5 bg-red-100 text-red-800 text-sm font-bold rounded-full border border-red-200 shadow-sm">Cancelled</span>
                            @else
                                <span class="px-4 py-1.5 bg-gray-100 text-gray-800 text-sm font-bold rounded-full border border-gray-200 shadow-sm">{{ $order->order_status }}</span>
                            @endif
                        </div>
                        <p class="text-sm font-bold text-gray-700">Order ID: #{{ str_pad($order->order_id, 8, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="p-6 sm:p-8">
                    <h2 class="text-lg font-bold text-gray-900 mb-6 border-b border-gray-100 pb-2">Items Included</h2>
                    <div class="space-y-6">
                        @foreach($order->orderItems as $item)
                            <div class="flex items-center gap-6">
                                <div class="w-20 h-20 bg-gray-100 rounded-xl flex-shrink-0 border border-gray-200 overflow-hidden flex items-center justify-center">
                                    @if($item->product && $item->product->image_url)
                                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-base font-bold text-gray-900">{{ $item->product ? $item->product->name : 'Unknown Product' }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">Quantity: {{ $item->quantity }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-base font-bold text-gray-900">${{ number_format($item->price_at_time, 2) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="border-t border-gray-100 bg-gray-50/50 p-6 sm:p-8">
                    <div class="max-w-xs ml-auto">
                        <div class="flex justify-between items-center py-2 text-sm text-gray-600">
                            <span>Subtotal ({{ $order->total_amount }} items)</span>
                            <span>${{ number_format($order->total_price, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 text-sm text-gray-600 border-b border-gray-200">
                            <span>Shipping</span>
                            <span>$0.00</span>
                        </div>
                        <div class="flex justify-between items-center py-3">
                            <span class="text-base font-bold text-gray-900">Total</span>
                            <span class="text-xl font-black text-indigo-600">${{ number_format($order->total_price, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('orders.index') }}" class="inline-flex items-center text-sm font-bold text-indigo-600 hover:text-indigo-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Orders
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
