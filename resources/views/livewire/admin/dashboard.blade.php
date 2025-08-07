<div>
<x-slot name="header">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-[#471eff] text-white rounded-md shadow hover:bg-indigo-700 transition">
            + Add Product
        </a>
    </div>
</x-slot>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6 flex items-center">
        <div class="bg-[#471eff] text-white rounded-full p-3 mr-4 flex items-center justify-center">
            <span class="material-icons">attach_money</span>
        </div>
        <div>
            <div class="text-gray-500 text-sm">Total Sales</div>
            <div class="text-2xl font-bold">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6 flex items-center">
        <div class="bg-[#471eff] text-white rounded-full p-3 mr-4 flex items-center justify-center">
            <span class="material-icons">shopping_bag</span>
        </div>
        <div>
            <div class="text-gray-500 text-sm">Total Orders</div>
            <div class="text-2xl font-bold">{{ $totalOrders }}</div>
        </div>
                    </div>
    <div class="bg-white rounded-lg shadow p-6 flex items-center">
        <div class="bg-[#471eff] text-white rounded-full p-3 mr-4 flex items-center justify-center">
            <span class="material-icons">inventory_2</span>
            </div>
        <div>
            <div class="text-gray-500 text-sm">Total Products</div>
            <div class="text-2xl font-bold">{{ $totalProducts }}</div>
                    </div>
            </div>
    <div class="bg-white rounded-lg shadow p-6 flex items-center">
        <div class="bg-[#471eff] text-white rounded-full p-3 mr-4 flex items-center justify-center">
            <span class="material-icons">groups</span>
                    </div>
        <div>
            <div class="text-gray-500 text-sm">Total Customers</div>
            <div class="text-2xl font-bold">{{ $totalCustomers }}</div>
            </div>
                    </div>
            </div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8 mt-8">
    <div class="col-span-2 bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Sales Last 7 Days</h2>
        @if(count($salesChart) > 0)
        <div class="h-72" x-data="{
                    chart: null,
                    init() {
                        this.chart = new ApexCharts(this.$refs.chart, {
                            chart: {
                                type: 'area',
                        height: 280,
                        toolbar: { show: false }
                            },
                            series: [{
                                name: 'Sales',
                                data: @js($salesChart->pluck('total'))
                            }],
                            xaxis: {
                                categories: @js($salesChart->pluck('date')),
                                type: 'datetime'
                            },
                            yaxis: {
                                labels: {
                                    formatter: function (value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            },
                    colors: ['#471eff'],
                    stroke: { curve: 'smooth' },
                            fill: {
                                type: 'gradient',
                                gradient: {
                                    shadeIntensity: 1,
                                    opacityFrom: 0.7,
                                    opacityTo: 0.9,
                                    stops: [0, 90, 100]
                                }
                            },
                    dataLabels: { enabled: false }
                        });
                        this.chart.render();
                    }
                }">
                    <div x-ref="chart"></div>
                </div>
        @else
        <div class="flex flex-col items-center justify-center h-60 text-gray-400">
            <span class="material-icons text-6xl mb-2">show_chart</span>
            <div class="text-lg">Belum ada data penjualan</div>
        </div>
        @endif
            </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Top Products</h2>
        @if(count($topProducts) > 0)
        <ul class="divide-y divide-gray-200">
                        @foreach($topProducts as $product)
                <li class="py-4 flex items-center">
                    <div class="w-12 h-12 rounded-full overflow-hidden bg-gray-100 flex items-center justify-center mr-4">
                                        @if($product->images)
                                            @php
                                                $images = is_array($product->images) ? $product->images : json_decode($product->images, true);
                                            @endphp
                            <img class="object-cover w-full h-full" src="{{ asset('storage/products/' . $images[0]) }}" alt="{{ $product->name }}">
                        @else
                            <span class="material-icons text-3xl text-gray-300">inventory_2</span>
                                        @endif
                                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                        <div class="text-xs text-gray-500">{{ $product->total_sold }} sold</div>
                                    </div>
                    <a href="{{ route('admin.products.index') }}" class="ml-4 text-[#471eff] hover:underline text-xs font-semibold">View</a>
                            </li>
                        @endforeach
                    </ul>
        <div class="mt-4">
            <a href="{{ route('admin.products.index') }}" class="block w-full text-center py-2 rounded bg-[#471eff] text-white font-semibold hover:bg-indigo-700 transition">View all</a>
                </div>
        @else
        <div class="flex flex-col items-center justify-center h-60 text-gray-400">
            <span class="material-icons text-6xl mb-2">inventory_2</span>
            <div class="text-lg">Belum ada produk terjual</div>
                </div>
        @endif
            </div>
        </div>

<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h2 class="text-lg font-semibold mb-4">Recent Orders</h2>
    @if(count($recentOrders) > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-3"></th>
                                        </tr>
                                    </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($recentOrders as $order)
                                            <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $order->order_number }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                        {{ ucfirst($order->status) }}
                                                    </span>
                                                </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-[#471eff] hover:underline">View</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
    @else
    <div class="flex flex-col items-center justify-center h-60 text-gray-400">
        <span class="material-icons text-6xl mb-2">shopping_bag</span>
        <div class="text-lg">Belum ada order masuk</div>
    </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@endpush
</div>