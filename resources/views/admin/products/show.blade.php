<!-- Modal Show -->
<div id="showModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 bg-opacity-50">
    <div class="bg-white dark:bg-neutral-800 rounded-xl shadow-lg w-full max-w-3xl overflow-hidden">
        <div class="flex flex-col md:flex-row">
            <!-- Gambar Produk -->
            <div class="md:w-1/2 bg-gray-100 dark:bg-neutral-700 flex items-center justify-center">
                <img id="showImage" src="" alt="Produk"
                    class="max-h-96 w-auto object-cover rounded-lg shadow-md m-4">
            </div>

            <!-- Detail Produk -->
            <div class="md:w-1/2 p-6">
                <h3 id="showName" class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-2"></h3>
                <p id="showCategory" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 mb-4"></p>

                <p id="showDescription" class="text-gray-600 dark:text-gray-300 mb-4 leading-relaxed"></p>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Harga</p>
                        <p id="showPrice" class="font-semibold text-gray-800 dark:text-gray-200"></p>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Stok</p>
                        <p id="showStock" class="font-semibold text-gray-800 dark:text-gray-200"></p>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Status</p>
                        <span id="showStatus" class="inline-block px-2 py-1 rounded-full text-xs font-medium"></span>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Dibuat</p>
                        <p id="showCreatedAt" class="font-semibold text-gray-800 dark:text-gray-200"></p>
                    </div>
                </div>

                <div class="flex justify-end mt-6">
                    <button type="button" id="closeShowModal"
                        class="px-4 py-2 rounded-lg bg-gray-300 dark:bg-neutral-600 text-gray-800 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-neutral-500">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script>
        $(document).on('click', '.showBtn', function() {
            let id = $(this).data('id');

            $.get(`/products/${id}`, function(data) {
                // Isi modal
                $('#showName').text(data.name);
                $('#showCategory').text(data.category?.name ?? '-');
                $('#showDescription').text(data.description);
                $('#showPrice').text(`Rp ${new Intl.NumberFormat('id-ID').format(data.price)}`);
                $('#showStock').text(data.stock);

                // Status badge
                if (data.status === 'active') {
                    $('#showStatus')
                        .text('Aktif')
                        .removeClass()
                        .addClass(
                            'inline-block px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-200'
                        );
                } else {
                    $('#showStatus')
                        .text('Nonaktif')
                        .removeClass()
                        .addClass(
                            'inline-block px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-200'
                        );
                }

                // Gambar
                if (data.image) {
                    $('#showImage').attr('src', data.image.startsWith('http') ? data.image :
                        `/storage/${data.image}`);
                } else {
                    $('#showImage').attr('src', 'https://via.placeholder.com/400x400?text=No+Image');
                }

                // Tanggal
                $('#showCreatedAt').text(moment(data.created_at).format('D MMMM YYYY'));

                // Tampilkan modal
                $('#showModal').removeClass('hidden').addClass('flex');
            });
        });

        $('#closeShowModal').on('click', function() {
            $('#showModal').removeClass('flex').addClass('hidden');
        });
    </script>
@endpush
