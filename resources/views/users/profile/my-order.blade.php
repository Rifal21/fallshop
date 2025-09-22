<x-layouts.app :title="__('My Orders')">
    <div class="p-6">
        <h2 class="text-2xl font-bold mb-6">Pesanan Saya</h2>

        @if ($orders->isEmpty())
            <p class="text-gray-500 dark:text-gray-400">Belum ada pesanan.</p>
        @else
            <div class="overflow-x-auto">
                <table class="table-auto w-full border-collapse border border-gray-300 dark:border-neutral-700">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-neutral-700">
                            <th class="px-4 py-2 border border-gray-300 dark:border-neutral-600 text-left">Invoice</th>
                            <th class="px-4 py-2 border border-gray-300 dark:border-neutral-600 text-left">Tanggal</th>
                            <th class="px-4 py-2 border border-gray-300 dark:border-neutral-600 text-left">Produk</th>
                            <th class="px-4 py-2 border border-gray-300 dark:border-neutral-600 text-left">Total</th>
                            <th class="px-4 py-2 border border-gray-300 dark:border-neutral-600 text-left">Status</th>
                            <th class="px-4 py-2 border border-gray-300 dark:border-neutral-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            @php
                                $status = strtolower($order->status);
                                $statusClasses = match ($status) {
                                    'pending'
                                        => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-200',
                                    'success' => 'bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-200',
                                    'gagal', 'failed' => 'bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-200',
                                    default => 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800 align-top">
                                <td class="px-4 py-2 border border-gray-300 dark:border-neutral-600">
                                    #{{ $order->invoice_number }}</td>
                                <td class="px-4 py-2 border border-gray-300 dark:border-neutral-600">
                                    {{ $order->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-2 border border-gray-300 dark:border-neutral-600">
                                    <ul class="list-disc list-inside">
                                        @foreach ($order->orderItems as $item)
                                            <li>{{ $item->product->name }} x {{ $item->quantity }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-4 py-2 border border-gray-300 dark:border-neutral-600">Rp
                                    {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="px-4 py-2 border border-gray-300 dark:border-neutral-600">
                                    <span class="px-3 py-1 rounded-full {{ $statusClasses }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 border border-gray-300 dark:border-neutral-600 text-center">
                                    @if ($order->status === 'pending')
                                        <a href="{{ $order->payment_url }}"
                                            class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">Bayar</a>
                                    @else
                                        <a href="{{ route('orders.show', $order->id) }}"
                                            class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">Detail</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginasi -->
            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
