<!-- Modal Edit Produk -->
<div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 bg-opacity-50">
    <div class="bg-white dark:bg-neutral-800 p-6 rounded-lg shadow-lg w-full max-w-lg">
        <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Edit Produk</h3>
        <form id="editForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" id="editId" name="id">

            <!-- Nama Produk -->
            <div>
                <label for="editName" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama
                    Produk</label>
                <input type="text" id="editName" name="name"
                    class="mt-1 py-2 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 sm:text-sm">
            </div>

            <!-- Slug -->
            <div class="mt-3">
                <label for="editSlug" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Slug</label>
                <input type="text" id="editSlug" name="slug"
                    class="mt-1 py-2 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 sm:text-sm"
                    readonly>
            </div>

            <!-- Harga -->
            <div class="mt-3">
                <label for="editPrice" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga</label>
                <input type="number" id="editPrice" name="price"
                    class="mt-1 py-2 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 sm:text-sm">
            </div>

            <!-- Stok -->
            <div class="mt-3">
                <label for="editStock" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Stok</label>
                <input type="number" id="editStock" name="stock"
                    class="mt-1 py-2 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 sm:text-sm">
            </div>

            <!-- Kategori -->
            <div class="mt-3">
                <label for="editCategory"
                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kategori</label>
                <select id="editCategory" name="category_id"
                    class="mt-1 py-2 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 sm:text-sm">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div class="mt-3">
                <label for="editStatus"
                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                <select id="editStatus" name="status"
                    class="mt-1 py-2 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 sm:text-sm">
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>
            </div>

            <!-- Gambar -->
            <div class="mt-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gambar</label>
                <input type="file" id="editImage" name="image" class="block w-full text-sm text-gray-500">
                <div id="editPreview" class="mt-3"></div>
            </div>

            <!-- Deskripsi -->
            <div class="mt-3">
                <label for="editDescription"
                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi</label>
                <textarea id="editDescription" name="description" rows="3"
                    class="mt-1 py-2 px-3 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-700 dark:text-gray-100 sm:text-sm"></textarea>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" id="closeModal"
                    class="px-4 py-2 rounded-lg bg-gray-300 dark:bg-neutral-600 text-gray-800 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-neutral-500">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("click", function(e) {
        const btn = e.target.closest(".editBtn");
        if (!btn) return;

        let id = btn.dataset.id;

        fetch(`/products/${id}/edit`)
            .then(res => res.json())
            .then(data => {
                document.getElementById("editId").value = data.id;
                document.getElementById("editName").value = data.name;
                document.getElementById("editSlug").value = data.slug;
                document.getElementById("editPrice").value = data.price;
                document.getElementById("editStock").value = data.stock;
                document.getElementById("editCategory").value = data.category_id;
                document.getElementById("editStatus").value = data.status;
                document.getElementById("editDescription").value = data.description;

                const storageUrl = "{{ asset('storage') }}/"; // prefix dari Laravel

                if (data.image) {
                    document.getElementById("editPreview").innerHTML =
                        `<img src="${storageUrl}${data.image}" class="max-h-40 rounded-lg border">`;
                } else {
                    document.getElementById("editPreview").innerHTML = "";
                }

                // set action form
                document.getElementById("editForm").setAttribute("action", `/products/${id}`);

                // tampilkan modal
                document.getElementById("editModal").classList.remove("hidden");
                document.getElementById("editModal").classList.add("flex");
            });
    });

    // Tutup modal
    document.getElementById("closeModal").addEventListener("click", function() {
        document.getElementById("editModal").classList.add("hidden");
        document.getElementById("editModal").classList.remove("flex");
    });
</script>
