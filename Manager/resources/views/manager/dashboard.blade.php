    @extends('layouts.app')

    @section('title', 'Dashboard - Inventory Manager')

    @section('content')

    {{-- @var int $totalProducts --}}
    {{-- @var int $inStock --}}
    {{-- @var int $lowStock --}}
    {{-- @var int $outOfStock --}}
    {{-- @var int $totalOrders --}}
    {{-- @var array $ordersChartData --}}
    {{-- @var array $stockChartData --}}
    {{-- @var string $userRole --}}
    {{-- @var \Illuminate\Database\Eloquent\Collection $recentProducts --}}
    {{-- @var \Illuminate\Database\Eloquent\Collection $recentOrders --}}

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-500 mt-1 text-sm">Overview of your inventory and orders status</p>
    </div>

    <!-- Stats Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center space-x-5 transition-transform hover:-translate-y-1">
            <div class="flex-shrink-0 bg-blue-100 text-blue-600 rounded-full p-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Total Products</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalProducts ?? 0 }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center space-x-5 transition-transform hover:-translate-y-1">
            <div class="flex-shrink-0 bg-yellow-100 text-yellow-600 rounded-full p-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Low Stock</p>
                <p class="text-2xl font-bold text-yellow-600">{{ $lowStock ?? 0 }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center space-x-5 transition-transform hover:-translate-y-1">
            <div class="flex-shrink-0 bg-red-100 text-red-600 rounded-full p-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Out of Stock</p>
                <p class="text-2xl font-bold text-red-600">{{ $outOfStock ?? 0 }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center space-x-5 transition-transform hover:-translate-y-1">
            <div class="flex-shrink-0 bg-purple-100 text-purple-600 rounded-full p-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Total Orders</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalOrders ?? 0 }}</p>
            </div>
        </div>

    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        <!-- Orders Donut Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Orders by Status</h2>
            <div class="relative h-64 w-full flex justify-center">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>

        <!-- Inventory Bar Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Inventory Stock Status</h2>
            <div class="relative h-64 w-full">
                <canvas id="stockChart"></canvas>
            </div>
        </div>

    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @if(in_array($userRole, ['customer_manager', 'sales_manager']))
            <!-- Recent Orders Table -->
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">Recent Orders</h2>
                <a href="{{ route('orders.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors duration-150">View all &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Order ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Order Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($recentOrders ?? [] as $order)
                            @php
                                $orderId = $order?->order_id ?? 'N/A';
                                $customerName = $order?->user?->name ?? 'N/A';
                                $totalAmount = (float)($order?->total_amount ?? 0);
                                $createdDate = $order?->created_at?->format('M d, Y') ?? 'N/A';
                                $status = $order?->order_status ?? '';
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors duration-100">
                                <td class="px-6 py-4 text-sm font-mono text-gray-700">{{ $orderId }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $customerName }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">${{ number_format($totalAmount, 2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $createdDate }}</td>
                                <td class="px-6 py-4">
                                    @if($status === 'Pending')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Pending</span>
                                    @elseif($status === 'Shipped')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Shipped</span>
                                    @elseif($status === 'Cancelled')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Cancelled</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">{{ $status ?: 'Unknown' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-400 text-sm">No orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <!-- Recent Products Table -->
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">Recent Products</h2>
                <a href="{{ route('products.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors duration-150">View all &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">SKU</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Cost Price</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($recentProducts ?? [] as $product)
                            @php
                                $sku = $product?->SKU ?? 'N/A';
                                $name = $product?->name ?? 'N/A';
                                $productId = $product?->product_id ?? 0;
                                $costPrice = (float)($product?->cost_price ?? 0);
                                $qty = $product?->quantity ?? 0;
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors duration-100">
                                <td class="px-6 py-4 text-sm font-mono text-gray-700">{{ $sku }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    <a href="{{ route('products.show', $productId) }}" class="hover:text-blue-600 transition-colors duration-150">
                                        {{ $name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">${{ number_format($costPrice, 2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $qty }}</td>
                                <td class="px-6 py-4">
                                    @if($qty == 0)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Out of Stock</span>
                                    @elseif($qty < 20)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Low Stock</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">In Stock</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-400 text-sm">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Data passed from the server
        const chartsData = {
            orders: {!! json_encode($ordersChartData ?? [0, 0, 0]) !!},
            stock: {!! json_encode($stockChartData ?? [0, 0, 0]) !!}    
        };

        // Orders Donut Chart
        const ordersCtx = document.getElementById('ordersChart').getContext('2d');
        new Chart(ordersCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Shipped', 'Cancelled'],
                datasets: [{
                    data: chartsData.orders,
                    backgroundColor: ['#F59E0B', '#3B82F6', '#EF4444'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { family: "'Inter', sans-serif" }
                        }
                    }
                },
                cutout: '70%'
            }
        });

        // Inventory Bar Chart
        const stockCtx = document.getElementById('stockChart').getContext('2d');
        new Chart(stockCtx, {
            type: 'bar',
            data: {
                labels: ['In Stock', 'Low Stock', 'Out of Stock'],
                datasets: [{
                    label: 'Number of Products',
                    data: chartsData.stock,
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderRadius: 6,
                    borderWidth: 0,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F3F4F6', drawBorder: false },
                        ticks: { precision: 0, font: { family: "'Inter', sans-serif" } }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { font: { family: "'Inter', sans-serif" } }
                    }
                }
            }
        });
    });
</script>

    @endsection
