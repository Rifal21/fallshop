<x-layouts.app :title="__('Products')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <!-- Top 3 Cards -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-2">
            <!-- Card: Tambah Produk -->
            <div
                class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-black dark:bg-neutral-800 p-6">
                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Tambah Produk</h3>
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Kategori -->
                        <div>
                            <label for="category_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kategori*</label>
                            <select id="category_id" name="category_id" required
                                class="mt-1 py-3 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 shadow-sm">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Nama -->
                        <div>
                            <label for="name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Produk*</label>
                            <input type="text" id="name" name="name" required
                                class="mt-1 py-3 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 shadow-sm">
                        </div>

                        <!-- Slug -->
                        <div>
                            <label for="slug"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Slug*</label>
                            <input type="text" id="slug" name="slug" required readonly
                                class="mt-1 py-3 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 shadow-sm">
                        </div>

                        <!-- Harga -->
                        <div>
                            <label for="price"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga*</label>
                            <input type="text" id="price" name="price" required
                                class="mt-1 py-3 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 shadow-sm">
                        </div>

                        <!-- Stok -->
                        <div>
                            <label for="stock"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Stok*</label>
                            <input type="number" id="stock" name="stock" required
                                class="mt-1 py-3 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 shadow-sm">
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status*</label>
                            <select id="status" name="status"
                                class="mt-1 py-3 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 shadow-sm">
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="description"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi*</label>
                        <textarea id="description" name="description" rows="3" required
                            class="mt-1 py-3 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 shadow-sm"></textarea>
                    </div>

                    <!-- Upload Image -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gambar</label>
                        <div id="dropzone"
                            class="flex flex-col items-center justify-center w-full p-6 border-2 border-dashed rounded-lg cursor-pointer transition hover:border-indigo-500 dark:border-neutral-600 dark:hover:border-indigo-400">
                            <svg class="w-10 h-10 text-gray-400 mb-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16V4a1 1 0 011-1h8a1 1 0 011 1v12m-4 0v4m-4-4h8m-8 0H7z" />
                            </svg>
                            <p class="text-gray-600 dark:text-gray-300 text-sm">Tarik & lepas gambar di sini atau klik
                                untuk pilih</p>
                            <input type="file" id="image" name="image" class="hidden" accept="image/*">
                        </div>
                        <div id="preview" class="mt-3"></div>
                    </div>

                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition">
                        Simpan
                    </button>
                </form>
            </div>


            <!-- Card: Statistik -->
            <div
                class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-black dark:bg-neutral-800 p-6 flex items-center justify-center">
                <div class="text-center">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Produk</h3>
                    <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $productCount ?? 0 }}</p>
                </div>
            </div>

        </div>

        @include('admin.products.edit')
        @include('admin.products.show')

        <!-- DataTable -->
        <div
            class="relative h-full flex-1 overflow-auto rounded-xl border border-neutral-200 dark:border-neutral-200 bg-neutral-800 dark:bg-neutral-800 p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Daftar Produk</h3>
            <table id="productsTable" class="stripe hover w-full text-sm text-left text-gray-300 dark:text-gray-300">
                <thead
                    class="bg-gray-100 dark:bg-gray-200 text-gray-200 dark:text-gray-200 border-b border-neutral-200">
                    <tr>
                        <th class="px-4 py-2">Gambar</th>
                        <th class="px-4 py-2">Nama</th>
                        <th class="px-4 py-2">Kategori</th>
                        <th class="px-4 py-2">Harga</th>
                        <th class="px-4 py-2">Stok</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Dibuat</th>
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
                $('#productsTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('products.data') }}",
                    responsive: true,
                    columns: [{
                            data: 'image',
                            name: 'image'
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'category',
                            name: 'category'
                        },
                        {
                            data: 'price',
                            name: 'price'
                        },
                        {
                            data: 'stock',
                            name: 'stock'
                        },
                        {
                            data: 'status',
                            name: 'status'
                        },
                        {
                            data: 'created_at',
                            name: 'created_at',
                            render: function(data, type, row) {
                                if (type === 'display' || type === 'filter') {
                                    return moment(data).format('D MMMM YYYY');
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

            document.addEventListener("DOMContentLoaded", function() {
                const nameInput = document.getElementById("name");
                const slugInput = document.getElementById("slug");
                const dropzone = document.getElementById("dropzone");
                const fileInput = document.getElementById("image");
                const preview = document.getElementById("preview");

                // Slug auto-generate
                nameInput.addEventListener("keyup", function() {
                    let slug = nameInput.value
                        .toLowerCase()
                        .replace(/[^a-z0-9\s-]/g, '')
                        .trim()
                        .replace(/\s+/g, '-');
                    slugInput.value = slug;
                });

                // Dropzone click
                dropzone.addEventListener("click", () => fileInput.click());

                // Dropzone drag & drop
                dropzone.addEventListener("dragover", (e) => {
                    e.preventDefault();
                    dropzone.classList.add("border-indigo-500", "bg-indigo-50", "dark:bg-neutral-700");
                });

                dropzone.addEventListener("dragleave", () => {
                    dropzone.classList.remove("border-indigo-500", "bg-indigo-50", "dark:bg-neutral-700");
                });

                dropzone.addEventListener("drop", (e) => {
                    e.preventDefault();
                    dropzone.classList.remove("border-indigo-500", "bg-indigo-50", "dark:bg-neutral-700");
                    fileInput.files = e.dataTransfer.files;
                    previewImage(fileInput.files[0]);
                });

                // File pilih manual
                fileInput.addEventListener("change", () => {
                    if (fileInput.files.length > 0) {
                        previewImage(fileInput.files[0]);
                    }
                });

                // Preview image
                function previewImage(file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.innerHTML =
                            `<img src="${e.target.result}" class="max-h-40 rounded-lg border mt-2">`;
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Hapus produk
            $(document).on('click', '.deleteBtn', function() {
                let id = $(this).data('id');

                Swal.fire({
                    title: 'Apakah kamu yakin?',
                    text: "Produk ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/products/${id}`,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function() {
                                $('#productsTable').DataTable().ajax.reload();

                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    timerProgressBar: true,
                                    title: 'Terhapus!',
                                    text: 'Produk berhasil dihapus.',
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
