<div class="bg-gray-50">
    <div class="mx-auto max-w-2xl px-4 pb-24 pt-16 sm:px-6 lg:max-w-7xl lg:px-8">
        <h2 class="text-lg font-medium text-gray-900 mb-8">Payment</h2>

        <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="px-4 py-6 sm:px-6">
                <dl class="grid grid-cols-1 gap-6 text-sm">
                    <div>
                        <dt class="font-medium text-gray-900">Order number</dt>
                        <dd class="mt-1 text-gray-500">{{ $order->order_number }}</dd>
                    </div>

                    <div>
                        <dt class="font-medium text-gray-900">Shipping address</dt>
                        <dd class="mt-1 text-gray-500">
                            <address class="not-italic">
                                <span class="block">{{ $order->shipping_name }}</span>
                                <span class="block">{{ $order->shipping_phone }}</span>
                                <span class="block">{{ $order->shipping_address }}</span>
                                <span class="block">{{ $order->shipping_city }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}</span>
                            </address>
                        </dd>
                    </div>

                    <div>
                        <dt class="font-medium text-gray-900">Total amount</dt>
                        <dd class="mt-1 font-medium text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="border-t border-gray-200 px-4 py-6 sm:px-6">
                <button
                    type="button"
                    id="pay-button"
                    class="w-full rounded-md border border-transparent bg-indigo-600 px-4 py-3 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-50"
                >
                    Pay now
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
    const payButton = document.querySelector('#pay-button');
    payButton.addEventListener('click', function(e) {
        e.preventDefault();

        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                window.location.href = '{{ route('dashboard') }}';
            },
            onPending: function(result) {
                window.location.href = '{{ route('dashboard') }}';
            },
            onError: function(result) {
                alert('Payment failed! Please try again.');
            },
            onClose: function() {
                alert('You closed the payment window without completing the payment.');
            }
        });
    });
</script>
@endpush