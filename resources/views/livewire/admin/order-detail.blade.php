<div class="px-0 md:px-0 py-6">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Order Details</h1>
                <p class="text-sm text-gray-500">Order #{{ $order->order_number }}</p>
            </div>
            <div>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 bg-[#471eff] text-white rounded-md shadow hover:bg-indigo-700 transition">
                    <span class="material-icons mr-2">arrow_back</span> Back to Orders
                </a>
            </div>
        </div>
        @if($order)
        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2">
            <!-- Order Information -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Order Information</h3>
                    <div class="mt-5 border-t border-gray-200">
                        <dl class="divide-y divide-gray-200">
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Order Number</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $order->order_number }}</dd>
                            </div>
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Order Date</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $order->created_at->format('d M Y H:i') }}</dd>
                            </div>
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">
                                    <select wire:change="updateStatus($event.target.value)" class="block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6 {{ 
                                        $order->status === 'pending' ? 'bg-yellow-50 text-yellow-800' :
                                        ($order->status === 'processing' ? 'bg-blue-50 text-blue-800' :
                                        ($order->status === 'shipped' ? 'bg-purple-50 text-purple-800' :
                                        ($order->status === 'delivered' ? 'bg-green-50 text-green-800' :
                                        'bg-red-50 text-red-800'))
                                    }}">
                                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </dd>
                            </div>
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Payment Status</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ 
                                        $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' :
                                        ($order->payment_status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                        'bg-red-100 text-red-800')
                                    }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </dd>
                            </div>
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Total Amount</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
            <!-- Customer Information -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Customer Information</h3>
                    <div class="mt-5 border-t border-gray-200">
                        <dl class="divide-y divide-gray-200">
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Name</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $order->shipping_name }}</dd>
                            </div>
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $order->shipping_phone }}</dd>
                            </div>
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Address</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                    {{ $order->shipping_address }}<br>
                                    {{ $order->shipping_city }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}
                                </dd>
                            </div>
                            @if($order->notes)
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Notes</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $order->notes }}</dd>
                            </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>
        </div>
        <!-- Order Items -->
        <div class="mt-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Order Items</h3>
                    <div class="mt-5">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead>
                                <tr>
                                    <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Product</th>
                                    <th class="px-3 py-3.5 text-right text-sm font-semibold text-gray-900">Price</th>
                                    <th class="px-3 py-3.5 text-right text-sm font-semibold text-gray-900">Quantity</th>
                                    <th class="px-3 py-3.5 text-right text-sm font-semibold text-gray-900">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($order->items as $item)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-0 flex items-center">
                                        @if($item->product && $item->product->images)
                                            @php
                                                if (is_array($item->product->images)) {
                                                    $images = $item->product->images;
                                                } elseif (is_string($item->product->images)) {
                                                    $images = json_decode($item->product->images, true) ?? [];
                                                } else {
                                                    $images = [];
                                                }
                                            @endphp
                                            @if(!empty($images))
                                                <img src="{{ asset('storage/products/' . $images[0]) }}" alt="{{ $item->product_name }}" class="h-10 w-10 rounded-full mr-3">
                                            @endif
                                        @else
                                            <span class="material-icons text-2xl text-gray-300 mr-3">inventory_2</span>
                                        @endif
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $item->product_name }}</div>
                                            @if($item->product)
                                                <div class="text-gray-500 text-xs">{{ $item->product->category->name }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-right text-sm text-gray-500">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-right text-sm text-gray-500">{{ $item->quantity }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-right text-sm text-gray-500">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="pl-4 pr-3 pt-4 text-right text-sm font-semibold text-gray-900 sm:pl-0">Total</th>
                                    <td class="pl-3 pr-4 pt-4 text-right text-sm font-semibold text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @if($order->midtrans_response)
        <!-- Payment Information -->
        <div class="mt-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Payment Information</h3>
                    <div class="mt-5 border-t border-gray-200">
                        <dl class="divide-y divide-gray-200">
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Transaction ID</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $order->midtrans_transaction_id }}</dd>
                            </div>
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Payment Method</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $order->payment_method }}</dd>
                            </div>
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Payment Date</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $order->paid_at ? $order->paid_at->format('d M Y H:i') : '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
        @endif
        @else
        <div class="flex flex-col items-center justify-center h-60 text-gray-400">
            <span class="material-icons text-6xl mb-2">shopping_bag</span>
            <div class="text-lg">Order tidak ditemukan</div>
        </div>
        @endif
    </div>
</div>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">