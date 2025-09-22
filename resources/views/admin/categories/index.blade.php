<x-layouts.app :title="__('Categories')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <!-- Top 3 Cards -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <!-- Card: Tambah Kategori -->
            <div
                class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-black dark:bg-neutral-800 p-6">
                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Tambah Kategori</h3>
                <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama
                            Kategori*</label>
                        <input type="text" id="name" name="name"
                            class="mt-1 py-3 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            required>
                    </div>
                    <div>
                        <label for="slug"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Slug*</label>
                        <input type="text" id="slug" name="slug"
                            class="mt-1 py-3 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            required readonly>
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
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Kategori digunakan di Produk
                    </h3>
                    <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $categoryCount ?? 0 }}</p>
                </div>
            </div>

            <!-- Card: Placeholder / Info -->
            <div
                class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-neutral-800 dark:bg-neutral-800 p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Info</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                    Tambahkan kategori untuk mengelompokkan produk. Data di bawah otomatis akan muncul di tabel.
                </p>
            </div>
        </div>
        <!-- Modal Edit -->
        <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 bg-opacity-50">
            <div class="bg-white dark:bg-neutral-800 p-6 rounded-lg shadow-lg w-full max-w-lg">
                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Edit Kategori</h3>
                <form id="editForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="editId" name="id">

                    <div>
                        <label for="editName" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama
                            Kategori</label>
                        <input type="text" id="editName" name="name"
                            class="mt-1 py-2 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 sm:text-sm">
                    </div>

                    <div class="mt-3">
                        <label for="editSlug"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Slug</label>
                        <input type="text" id="editSlug" name="slug"
                            class="mt-1 py-2 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 sm:text-sm"
                            readonly>
                    </div>

                    <div class="mt-3">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gambar</label>
                        <input type="file" id="editImage" name="image" class="block w-full text-sm text-gray-500">
                        <div id="editPreview" class="mt-3"></div>
                    </div>

                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" id="closeModal"
                            class="px-4 py-2 rounded-lg bg-gray-300 dark:bg-neutral-600 text-gray-800 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-neutral-500">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>


        <!-- Bottom: DataTable -->
        <div
            class="relative h-full flex-1 overflow-auto rounded-xl border border-neutral-200 dark:border-neutral-200 bg-neutral-800 dark:bg-neutral-800 p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Daftar Kategori</h3>
            <table id="categoriesTable" class="stripe hover w-full text-sm text-left text-gray-300 dark:text-gray-300">
                <thead
                    class="bg-gray-100 dark:bg-gray-200 text-gray-200 dark:text-gray-200 border-b border-neutral-200">
                    <tr>
                        <th class="px-4 py-2">Gambar</th>
                        <th class="px-4 py-2">Nama</th>
                        <th class="px-4 py-2">Slug</th>
                        <th class="px-4 py-2">Jumlah Produk</th>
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
                $('#categoriesTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('categories.data') }}",
                    responsive: true,
                    columns: [{
                            data: 'image',
                            name: 'image',
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'slug',
                            name: 'slug'
                        },
                        {
                            data: 'products_count',
                            name: 'products_count',
                            searchable: false,
                            orderable: false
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
        </script>
        <script>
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

            $(document).on('click', '.editBtn', function() {
                let id = $(this).data('id');

                // Ambil data kategori (bisa lewat route JSON)
                $.get(`/categories/${id}/edit`, function(data) {
                    $('#editId').val(data.id);
                    $('#editName').val(data.name);
                    $('#editSlug').val(data.slug);

                    if (data.image) {
                        $('#editPreview').html(
                            `<img src="{{ asset('/storage/${data.image}') }}" class="max-h-40 rounded-lg border">`
                        );
                    } else {
                        $('#editPreview').html('');
                    }

                    $('#editForm').attr('action', `/categories/${id}`);
                    $('#editModal').removeClass('hidden').addClass('flex');
                });
            });

            // Close modal
            $('#closeModal').on('click', function() {
                $('#editModal').removeClass('flex').addClass('hidden');
            });

            // Hapus
            $(document).on('click', '.deleteBtn', function() {
                let id = $(this).data('id');

                Swal.fire({
                    title: 'Apakah kamu yakin?',
                    text: "Data kategori ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/categories/${id}`,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function() {
                                $('#categoriesTable').DataTable().ajax.reload();

                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    timerProgressBar: true,
                                    title: 'Terhapus!',
                                    text: 'Kategori berhasil dihapus.',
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
