<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('error'))
                <div class="mb-8 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Checkout Form -->
                <div class="w-full lg:w-2/3">
                    <div class="bg-white shadow-sm sm:rounded-3xl border border-gray-100 overflow-hidden p-8 sm:p-12 relative">
                        <h3 class="text-2xl font-black text-gray-900 mb-8 border-b border-gray-100 pb-6">Payment Details</h3>
                        
                        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                            @csrf
                            
                            <div class="mb-10 bg-indigo-50 border border-indigo-100 rounded-2xl p-6 relative overflow-hidden">
                                <div class="absolute -right-6 -top-6 text-indigo-100/50">
                                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/></svg>
                                </div>
                                <div class="relative z-10 flex items-start">
                                    <svg class="w-6 h-6 text-indigo-600 mr-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <div>
                                        <h4 class="font-bold text-indigo-900 mb-1">Demo Environment</h4>
                                        <p class="text-sm text-indigo-700 leading-relaxed">No actual payment will be processed. By clicking "Complete Order", your order will be instantly recorded in the secure shared database.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gray-50 p-8 rounded-2xl mb-10 border border-gray-200">
                                <h4 class="font-bold text-gray-900 mb-6 text-lg">Billing Information</h4>
                                <div class="flex items-center gap-5 bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                                    <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-inner">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900 text-lg">{{ Auth::user()->name }}</p>
                                        <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex justify-end pt-4 border-t border-gray-100">
                                <button type="submit" class="inline-flex items-center justify-center px-10 py-5 border border-transparent text-xl font-black rounded-2xl text-white bg-gray-900 hover:bg-black focus:outline-none focus:ring-4 focus:ring-gray-300 transition shadow-xl hover:-translate-y-0.5 w-full sm:w-auto">
                                    Complete Order • ${{ number_format($subtotal, 2) }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-white shadow-sm sm:rounded-3xl border border-gray-100 p-8 sticky top-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Order Summary</h3>
                        
                        <div class="space-y-4 mb-8 max-h-72 overflow-y-auto pr-4 custom-scrollbar">
                            @foreach($cart as $id => $details)
                                <div class="flex items-center gap-4 py-3 border-b border-gray-50 last:border-0">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold text-gray-900 truncate leading-snug mb-1">{{ $details['name'] }}</p>
                                        <p class="text-xs font-mono text-gray-400">SKU: {{ $details['sku'] }}</p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <div class="text-sm font-bold text-indigo-600 mb-1">
                                            ${{ number_format($details['price'] * $details['quantity'], 2) }}
                                        </div>
                                        <div class="text-xs text-gray-500 font-medium">Qty: {{ $details['quantity'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="space-y-4 border-t border-gray-100 pt-6 bg-gray-50 -mx-8 px-8 -mb-8 pb-8 rounded-b-3xl mt-6">
                            <div class="flex justify-between text-gray-500 font-medium">
                                <span>Items ({{ $totalItems }})</span>
                                <span>${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-500 font-medium">
                                <span>Shipping</span>
                                <span class="text-green-600 font-bold uppercase text-xs mt-1">Free</span>
                            </div>
                            <div class="flex justify-between items-end mt-4 pt-4 border-t border-gray-200">
                                <span class="text-lg font-bold text-gray-900">Total</span>
                                <span class="text-3xl font-black text-gray-900">${{ number_format($subtotal, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e5e7eb;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #d1d5db;
        }
    </style>
</x-app-layout>
