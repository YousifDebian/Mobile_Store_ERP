<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Orders') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white shadow-sm sm:rounded-2xl border border-gray-100 p-8">
                <h1 class="text-3xl font-extrabold text-gray-900 mb-8">Order History</h1>

                @if($orders->isEmpty())
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">No orders yet</h3>
                        <p class="mt-2 text-gray-500">You haven't placed any orders yet. Start exploring our store!</p>
                        <div class="mt-6">
                            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 shadow-md transition-colors">
                                Browse Products
                            </a>
                        </div>
                    </div>
                @else
                    <div class="space-y-6">
                        @foreach($orders as $order)
                            <div class="bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition-shadow duration-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div>
                                    <div class="flex items-center gap-3 mb-2">
                                        <h3 class="text-lg font-bold text-gray-900">Order #{{ str_pad($order->order_id, 8, '0', STR_PAD_LEFT) }}</h3>
                                        @if(strtolower($order->order_status) == 'pending')
                                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full">Pending</span>
                                        @elseif(strtolower($order->order_status) == 'processing')
                                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full">Processing</span>
                                        @elseif(strtolower($order->order_status) == 'completed' || strtolower($order->order_status) == 'delivered')
                                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full">Completed</span>
                                        @elseif(strtolower($order->order_status) == 'cancelled')
                                            <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-bold rounded-full">Cancelled</span>
                                        @else
                                            <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs font-bold rounded-full">{{ $order->order_status }}</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-500 mb-1">Placed on {{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y') }}</p>
                                    <p class="text-sm font-semibold text-gray-700">{{ $order->total_amount }} Items &bull; <span class="text-indigo-600 font-bold">${{ number_format($order->total_price, 2) }}</span></p>
                                </div>
                                
                                <div>
                                    <a href="{{ route('orders.show', $order->order_id) }}" class="inline-flex items-center px-4 py-2 bg-gray-50 hover:bg-gray-100 border border-gray-200 text-gray-700 text-sm font-bold rounded-xl transition-colors whitespace-nowrap">
                                        View Details
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
