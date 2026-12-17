@extends('layouts.app')

@section('title', 'Data Kue')
@section('page_title', 'Data Barang / Kue')
@section('page_subtitle', 'Kelola daftar kue, harga per pcs & per kg, serta stok toko kue')

@section('content')
    <div class="space-y-5">
        <!-- Toolbar: Search, Filter & Tambah -->
        <div class="flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('products.index') }}" class="flex flex-1 flex-col gap-2.5 sm:flex-row sm:items-center">
                <div class="relative flex-1 max-w-md">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Cari nama atau kode kue..."
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2 pl-10 pr-3.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                </div>

                <select name="category_id"
                    class="rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2 text-sm text-slate-700 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white transition duration-150 hover:bg-slate-800">
                        Cari
                    </button>
                    @if ($search !== '' || $categoryId)
                        <a href="{{ route('products.index') }}"
                            class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-medium text-slate-600 transition duration-150 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <a href="{{ route('products.create') }}"
                class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition duration-150 hover:bg-emerald-700 hover:shadow-md">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Kue</span>
            </a>
        </div>

        <!-- Table -->
        <div class="rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Daftar Kue</h2>
                    <p class="text-xs text-slate-400">Menampilkan {{ $products->total() }} item kue</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="px-6 py-3">Kode</th>
                            <th class="px-6 py-3">Nama Kue</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3 text-right">Harga / Pcs</th>
                            <th class="px-6 py-3 text-right">Harga / Kg</th>
                            <th class="px-6 py-3 text-right">Stok</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($products as $product)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs font-semibold text-slate-600">
                                    {{ $product->sku }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 font-medium text-slate-900">
                                    {{ $product->name }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-slate-600">
                                    {{ $product->category?->name ?? '-' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                    @if ($product->sellsPerPcs())
                                        <span class="font-semibold text-slate-900">Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</span>
                                        <span class="block text-[11px] text-slate-400">Modal: Rp {{ number_format((float) $product->purchase_price, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-xs text-slate-300">-</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                    @if ($product->sellsPerKg())
                                        <span class="font-semibold text-amber-800">Rp {{ number_format((float) $product->selling_price_kg, 0, ',', '.') }}</span>
                                        <span class="block text-[11px] text-slate-400">Modal: Rp {{ number_format((float) $product->purchase_price_kg, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-xs text-slate-300">-</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                    <div class="flex flex-col items-end gap-1">
                                        @if ($product->sellsPerPcs())
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ (float) $product->stock <= 0 ? 'bg-rose-50 text-rose-700' : ((float) $product->stock <= (float) $product->min_stock ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                                {{ \App\Models\Product::formatQty($product->stock) }} pcs
                                            </span>
                                        @endif
                                        @if ($product->sellsPerKg())
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ (float) $product->stock_kg <= 0 ? 'bg-rose-50 text-rose-700' : ((float) $product->stock_kg <= 2 ? 'bg-amber-50 text-amber-700' : 'bg-sky-50 text-sky-700') }}">
                                                {{ \App\Models\Product::formatQty($product->stock_kg) }} kg
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('products.edit', $product) }}"
                                            class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 transition duration-150 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('products.destroy', $product) }}"
                                            data-confirm="Hapus kue {{ $product->name }} secara permanen?"
                                            data-confirm-title="Hapus Data Kue?"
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
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-400">
                                    Tidak ada kue yang cocok dengan pencarian Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="border-t border-slate-100 px-6 py-4">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
