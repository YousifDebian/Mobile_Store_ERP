@extends('layouts.app')

@section('title', 'Orders - Inventory Manager')

@section('content')

<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
        <p class="text-gray-500 mt-1 text-sm">View and manage all customer orders</p>
    </div>
</div>

{{-- Archive & Status Filter Tabs --}}
<div class="flex items-center space-x-2 mb-6 overflow-x-auto pb-1">
    <a href="{{ route('orders.index') }}"
       class="whitespace-nowrap px-4 py-2 rounded-full text-sm font-semibold border transition-colors duration-150
       {{ !request('archive') ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400 hover:text-blue-600' }}">
        Active Orders
    </a>
    <a href="{{ route('orders.index', ['archive' => 'true']) }}"
       class="whitespace-nowrap px-4 py-2 rounded-full text-sm font-semibold border transition-colors duration-150
       {{ request('archive') == 'true' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400 hover:text-blue-600' }}">
        Archived
    </a>
    <div class="h-6 w-px bg-gray-300 mx-2"></div>
    @foreach(['all' => 'All Status', 'Pending' => 'Pending', 'Shipped' => 'Shipped', 'Cancelled' => 'Cancelled'] as $val => $label)
        <a href="{{ route('orders.index', array_merge(request()->query(), ['status' => $val === 'all' ? null : $val])) }}"
           class="whitespace-nowrap px-3 py-1.5 rounded-full text-xs font-medium border transition-colors duration-150
           {{ (request('status') == $val || ($val === 'all' && !request('status')))
               ? 'bg-gray-800 text-white border-gray-800'
               : 'bg-white text-gray-500 border-gray-200 hover:border-gray-400' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="px-6 py-4 border-b border-gray-100">
        <form method="GET" action="{{ route('orders.index') }}" class="flex flex-col sm:flex-row gap-3">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            @if(request('archive'))
                <input type="hidden" name="archive" value="true">
            @endif
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search by order ID or status..."
                       class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150">
            </div>
            <button type="submit"
                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors duration-150">
                Search
            </button>
            @if(request('search') || request('status') || request('archive'))
                <a href="{{ route('orders.index') }}"
                   class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition-colors duration-150">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Order ID</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Price</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Order Date</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 transition-colors duration-100 {{ $order->trashed() ? 'opacity-75' : '' }}">
                        <td class="px-6 py-4 text-sm font-mono font-semibold text-gray-700">#{{ $order->order_id }}</td>
                        <td class="px-6 py-4">
                            @if($order->order_status === 'Pending')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 mr-1.5"></span>Pending
                                </span>
                            @elseif($order->order_status === 'Shipped')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-1.5"></span>Shipped
                                </span>
                            @elseif($order->order_status === 'Cancelled')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span>Cancelled
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">${{ number_format($order->total_price, 2) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $order->total_amount }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                @if($order->trashed())
                                    <form method="POST" action="{{ route('orders.restore', $order->order_id) }}"
                                          onsubmit="return confirm('Restore this order?')">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 text-xs font-semibold rounded-md transition-colors duration-150">
                                            Restore
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('orders.show', $order->order_id) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-md transition-colors duration-150">
                                        View
                                    </a>
                                    <a href="{{ route('orders.edit', $order->order_id) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-yellow-50 hover:bg-yellow-100 text-yellow-700 text-xs font-semibold rounded-md transition-colors duration-150">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('orders.destroy', $order->order_id) }}"
                                          onsubmit="return confirm('Delete this order?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold rounded-md transition-colors duration-150">
                                            Archive
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <svg class="mx-auto w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p class="text-gray-400 text-sm font-medium">No orders found.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
            {{ $orders->links() }}
        </div>
    @endif

</div>

@endsection
