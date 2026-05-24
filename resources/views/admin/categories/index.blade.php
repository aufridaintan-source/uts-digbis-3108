@extends('layouts.admin')

@section('title', 'Kelola Kategori - Admin')
@section('page_title', 'Kelola Kategori')
@section('page_subtitle', 'Tambah, ubah, dan hapus kategori dengan mudah.')

@section('content')
<div class="grid gap-8 lg:grid-cols-[1fr_2fr]">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
        <h2 class="text-2xl font-bold text-slate-900 mb-4">Form Tambah Kategori</h2>
        <form id="category-form" action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2" for="name">Nama Kategori</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}"
                    class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                    placeholder="Masukkan nama kategori" required>
                @error('name')
                    <p class="text-rose-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2" for="image_url">Gambar Kategori</label>
                <input id="image_url" name="image_url" type="text" value="{{ old('image_url') }}"
                    class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                    placeholder="https://example.com/category-image.png">
                @error('image_url')
                    <p class="text-rose-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
            <p id="add-category-error" class="text-rose-600 text-sm mt-2 hidden"></p>
            <button type="submit"
                class="w-full inline-flex justify-center rounded-3xl bg-indigo-600 px-6 py-4 text-white font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">Simpan Kategori</button>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Daftar Kategori</h2>
                <p class="text-sm text-slate-500">Kolom id, nama, dibuat, dan diubah.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end w-full lg:w-auto">
                <span class="text-sm text-slate-400">Total {{ $categories->total() }} kategori</span>
                <form action="{{ route('admin.categories.index') }}" method="GET" class="w-full sm:w-auto">
                    <label for="search" class="sr-only">Cari Kategori</label>
                    <input id="search" name="search" type="search" value="{{ request('search') }}" placeholder="Cari kategori berdasarkan nama"
                        class="w-full sm:w-80 rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10" />
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                    <tr>
                        <th class="px-6 py-4 w-16">ID</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Gambar</th>
                        <th class="px-6 py-4">Dibuat</th>
                        <th class="px-6 py-4">Diubah</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y border-t">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-5 font-bold text-slate-600">{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="px-6 py-5 font-semibold text-slate-800">{{ $category->name }}</td>
                            <td class="px-6 py-5">
                                @if($category->image_url)
                                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="h-12 w-12 rounded-full object-cover border border-slate-200" />
                                @else
                                    <span class="text-xs uppercase text-slate-400">Tidak ada</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-sm text-slate-500">{{ $category->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-5 text-sm text-slate-500">{{ $category->updated_at->format('d M Y') }}</td>
                            <td class="px-6 py-5">
                                <div class="flex gap-2">
                                    <button type="button"
                                        data-category-id="{{ $category->id }}"
                                        data-category-name="{{ $category->name }}"
                                        data-category-image-url="{{ $category->image_url }}"
                                        data-update-url="{{ route('admin.categories.update', $category->id) }}"
                                        onclick="openCategoryModal(this)"
                                        class="inline-flex items-center justify-center rounded-2xl border border-indigo-100 bg-indigo-50 px-4 py-2 text-xs font-bold text-indigo-600 hover:bg-indigo-100 transition">Edit</button>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center rounded-2xl border border-rose-100 bg-rose-50 px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-100 transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-8 py-6 bg-slate-50 border-t">
            {{ $categories->links() }}
        </div>
    </div>
</div>

<div id="category-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="relative w-full max-w-2xl rounded-[2rem] bg-white p-8 shadow-2xl">
        <button type="button" onclick="closeCategoryModal()" aria-label="Tutup"
            class="absolute right-4 top-4 inline-flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
            &times;
        </button>

        <h3 class="text-2xl font-bold text-slate-900 mb-4">Edit Nama Kategori</h3>

        <form id="category-edit-form" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit-category-id" name="category_id" value="">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2" for="edit-category-name">Nama Kategori</label>
                <input id="edit-category-name" name="name" type="text"
                    class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                    required>
                <p id="edit-category-error" class="text-rose-600 text-sm mt-2 hidden"></p>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2" for="edit-image-url">Gambar Kategori</label>
                <input id="edit-image-url" name="image_url" type="text"
                    class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                    placeholder="https://example.com/category-image.png">
            </div>

            <div class="flex flex-wrap gap-3 justify-end pt-2">
                <button type="button" onclick="closeCategoryModal()"
                    class="rounded-3xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100 transition">Batal</button>
                <button type="submit"
                    class="rounded-3xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white hover:bg-indigo-700 transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    const categoryList = @json($categories->map(fn($category) => ['id' => $category->id, 'name' => strtolower($category->name)]));

    function normalizeCategoryName(name) {
        return name.trim().toLowerCase();
    }

    function isDuplicateCategory(name, excludeId = null) {
        const normalized = normalizeCategoryName(name);
        return categoryList.some((category) => category.id !== excludeId && category.name === normalized);
    }

    function showError(elementId, message) {
        const error = document.getElementById(elementId);
        error.textContent = message;
        error.classList.remove('hidden');
    }

    function clearError(elementId) {
        const error = document.getElementById(elementId);
        error.textContent = '';
        error.classList.add('hidden');
    }

    function openCategoryModal(button) {
        const modal = document.getElementById('category-modal');
        const form = document.getElementById('category-edit-form');
        const input = document.getElementById('edit-category-name');
        const imageUrlInput = document.getElementById('edit-image-url');
        const hiddenId = document.getElementById('edit-category-id');

        const name = button.dataset.categoryName;
        const imageUrl = button.dataset.categoryImageUrl || '';
        const updateUrl = button.dataset.updateUrl;
        const categoryId = Number(button.dataset.categoryId);

        form.action = updateUrl;
        input.value = name;
        imageUrlInput.value = imageUrl;
        hiddenId.value = categoryId;
        clearError('edit-category-error');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCategoryModal() {
        const modal = document.getElementById('category-modal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    document.getElementById('category-form').addEventListener('submit', function (event) {
        const nameInput = document.getElementById('name');
        const name = nameInput.value;

        if (isDuplicateCategory(name)) {
            event.preventDefault();
            showError('add-category-error', 'Nama kategori sudah ada. Gunakan nama lain.');
        } else {
            clearError('add-category-error');
        }
    });

    document.getElementById('category-edit-form').addEventListener('submit', function (event) {
        const nameInput = document.getElementById('edit-category-name');
        const hiddenId = document.getElementById('edit-category-id');
        const name = nameInput.value;
        const categoryId = Number(hiddenId.value);

        if (isDuplicateCategory(name, categoryId)) {
            event.preventDefault();
            showError('edit-category-error', 'Nama kategori sudah ada. Gunakan nama lain.');
        } else {
            clearError('edit-category-error');
        }
    });

    document.getElementById('name').addEventListener('input', function () {
        clearError('add-category-error');
    });

    document.getElementById('edit-category-name').addEventListener('input', function () {
        clearError('edit-category-error');
    });
</script>
@endsection
