@extends('layouts.app')

@section('title', 'Kategori')
@section('page_title', 'Kategori Barang')
@section('page_subtitle', 'Kelola kategori untuk mengelompokkan data barang')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Form Tambah / Edit Kategori -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs h-fit">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">
                        {{ $editingCategory ? 'Edit Kategori' : 'Tambah Kategori' }}
                    </h2>
                    <p class="text-xs text-slate-400">
                        {{ $editingCategory ? 'Perbarui informasi kategori terpilih' : 'Buat kategori barang baru' }}
                    </p>
                </div>
                @if ($editingCategory)
                    <a href="{{ route('categories.index') }}"
                        class="text-xs font-medium text-slate-500 hover:text-slate-700">
                        Batal
                    </a>
                @endif
            </div>

            <form method="POST"
                action="{{ $editingCategory ? route('categories.update', $editingCategory) : route('categories.store') }}"
                class="space-y-4">
                @csrf
                @if ($editingCategory)
                    @method('PUT')
                @endif

                <div>
                    <label for="name" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Nama Kategori <span class="text-rose-500">*</span>
                    </label>
                    <input id="name" name="name" type="text" required
                        value="{{ old('name', $editingCategory?->name) }}"
                        placeholder="Contoh: Makanan Ringan"
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Deskripsi
                    </label>
                    <textarea id="description" name="description" rows="3"
                        placeholder="Keterangan singkat kategori (opsional)"
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">{{ old('description', $editingCategory?->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <button type="submit"
                        class="inline-flex flex-1 items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition duration-150 hover:bg-emerald-700 hover:shadow-md">
                        {{ $editingCategory ? 'Simpan Perubahan' : 'Tambah Kategori' }}
                    </button>
                    @if ($editingCategory)
                        <a href="{{ route('categories.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition duration-150 hover:border-slate-300 hover:bg-slate-100 hover:text-slate-900">
                            Batal
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Daftar Kategori -->
        <div class="rounded-2xl border border-slate-200/80 bg-white shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Daftar Kategori</h2>
                    <p class="text-xs text-slate-400">Total {{ $categories->count() }} kategori tersimpan</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Deskripsi</th>
                            <th class="px-6 py-3 text-center">Barang</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($categories as $category)
                            <tr class="transition hover:bg-slate-50/70 {{ $editingCategory?->id === $category->id ? 'bg-emerald-50/40' : '' }}">
                                <td class="whitespace-nowrap px-6 py-3.5 font-semibold text-slate-800">
                                    {{ $category->name }}
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-500">
                                    {{ $category->description ?: '-' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-center">
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">
                                        {{ $category->products_count }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('categories.index', ['edit' => $category->id]) }}"
                                            class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                            data-confirm="Hapus kategori {{ $category->name }}? Barang di kategori ini tetap tersimpan tanpa kategori."
                                            data-confirm-title="Hapus Kategori?"
                                            data-confirm-button="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-medium text-rose-600 transition duration-150 hover:border-rose-300 hover:bg-rose-600 hover:text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-400">
                                    Belum ada kategori. Silakan tambahkan kategori pertama di sebelah kiri.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
