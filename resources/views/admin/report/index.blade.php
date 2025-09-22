<x-layouts.app :title="__('Report Orders')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <!-- Info Card -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-1">
            <div
                class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-neutral-800 p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Info</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                    Daftar semua pesanan pelanggan. Kamu bisa memantau status pembayaran, status pengiriman, serta
                    detail produk yang dipesan.
                </p>
            </div>
        </div>

        <!-- DataTable -->
        <div
            class="relative h-full flex-1 overflow-auto rounded-xl border border-neutral-200 dark:border-neutral-200 bg-neutral-800 p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Report Transactions</h3>
            <table id="ordersTable" class="stripe hover w-full text-sm text-left text-gray-300 dark:text-gray-300">
                <thead class="bg-gray-100 text-gray-200 dark:text-gray-200 border-b border-neutral-200">
                    <tr>
                        <th class="px-4 py-2">Invoice</th>
                        <th class="px-4 py-2">Pelanggan</th>
                        <th class="px-4 py-2">Total</th>
                        <th class="px-4 py-2">Metode Bayar</th>
                        <th class="px-4 py-2">Status Bayar</th>
                        <th class="px-4 py-2">Status Pesanan</th>
                        <th class="px-4 py-2">Tanggal</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
        <script src="https://cdn.datatables.net/2.3.4/js/dataTables.tailwindcss.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.30.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.30.1/locale/id.min.js"></script>
        <script>
            $(function() {
                $('#ordersTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('report.data') }}",
                    responsive: true,
                    columns: [{
                            data: 'invoice_number',
                            name: 'invoice_number'
                        },
                        {
                            data: 'user',
                            name: 'user'
                        },
                        {
                            data: 'total',
                            name: 'total'
                        },
                        {
                            data: 'payment_method',
                            name: 'payment_method'
                        },
                        {
                            data: 'payment_status',
                            name: 'payment_status',
                            render: function(data, type) {
                                if (type === 'display') {
                                    let badgeClass = 'bg-gray-500';
                                    switch (data) {
                                        case 'Unpaid':
                                            badgeClass = 'bg-red-500 text-white';
                                            break;
                                        case 'Paid':
                                            badgeClass = 'bg-green-500 text-white';
                                            break;
                                        case 'Failed':
                                        case 'gagal':
                                            badgeClass = 'bg-red-500 text-white';
                                            break;
                                    }
                                    return `<span class="px-2 py-1 rounded text-xs font-semibold ${badgeClass}">${data}</span>`;
                                }
                                return data;
                            }
                        },
                        {
                            data: 'status',
                            name: 'status',
                            render: function(data, type) {
                                if (type === 'display') {
                                    let badgeClass = 'bg-gray-500';
                                    switch (data) {
                                        case 'Pending':
                                            badgeClass = 'bg-yellow-500 text-white';
                                            break;
                                        case 'Success':
                                            badgeClass = 'bg-green-500 text-white';
                                            break;
                                        case 'Failed':
                                        case 'gagal':
                                            badgeClass = 'bg-red-500 text-white';
                                            break;
                                    }
                                    return `<span class="px-2 py-1 rounded text-xs font-semibold ${badgeClass}">${data}</span>`;
                                }
                                return data;
                            }
                        },
                        {
                            data: 'created_at',
                            name: 'created_at',
                            render: function(data, type) {
                                if (type === 'display' || type === 'filter') {
                                    return moment(data).format('D MMMM YYYY HH:mm');
                                }
                                return data;
                            }
                        },
                        {
                            data: 'aksi',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    dom: '<"flex justify-between items-center mb-4"lf>rt<"flex justify-between items-center mt-4"ip>'
                });
            });

            // Hapus order
            $(document).on('click', '.deleteBtn', function() {
                let id = $(this).data('id');

                Swal.fire({
                    title: 'Apakah kamu yakin?',
                    text: "Pesanan ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/orders/${id}`,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function() {
                                $('#ordersTable').DataTable().ajax.reload();

                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    timerProgressBar: true,
                                    title: 'Terhapus!',
                                    text: 'Pesanan berhasil dihapus.',
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            },
                            error: function() {
                                Swal.fire({
                                    title: 'Gagal!',
                                    text: 'Terjadi kesalahan saat menghapus.',
                                    icon: 'error'
                                });
                            }
                        });
                    }
                });
            });
        </script>
    @endpush
</x-layouts.app>
