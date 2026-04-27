<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Confirmed') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 text-center">
            
            <div class="bg-white shadow-sm sm:rounded-2xl border border-gray-100 p-12">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 text-green-500">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                
                <h1 class="text-4xl font-extrabold text-gray-900 mb-4">Thank you for your order!</h1>
                <p class="text-lg text-gray-500 mb-8">Your order has been placed successfully and has been sent to our managers for processing.</p>
                
                <div class="bg-gray-50 rounded-xl p-6 mb-8 inline-block text-left w-full max-w-sm mx-auto border border-gray-200">
                    <p class="text-sm text-gray-500 mb-1">Order Number</p>
                    <p class="font-bold text-gray-900 text-xl mb-4">#{{ str_pad($order->order_id, 8, '0', STR_PAD_LEFT) }}</p>
                    
                    <p class="text-sm text-gray-500 mb-1">Total Paid</p>
                    <p class="font-bold text-indigo-600 text-xl">${{ number_format($order->total_price, 2) }}</p>
                </div>
                
                <div class="flex flex-col sm:flex-row justify-center gap-4 mt-8">
                    <a href="{{ route('orders.show', $order->order_id) }}" class="inline-flex items-center justify-center px-8 py-4 border-2 border-indigo-600 text-lg font-bold rounded-xl text-indigo-600 bg-white hover:bg-indigo-50 transition shadow-sm hover:shadow-md">
                        View Order Details
                    </a>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-lg hover:shadow-xl">
                        Continue Shopping
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
