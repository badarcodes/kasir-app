@extends('layouts.app')

@section('title', 'Data Barang')
@section('page_title', 'Data Barang')
@section('page_subtitle', 'Daftar seluruh produk yang tersedia di toko')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Daftar Barang</h2>
                <p class="text-xs text-slate-400">Menampilkan {{ $products->count() }} barang terdaftar</p>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500">
                Modul CRUD siap dikembangkan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="px-6 py-3">SKU</th>
                        <th class="px-6 py-3">Nama Barang</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3 text-right">Harga Beli</th>
                        <th class="px-6 py-3 text-right">Harga Jual</th>
                        <th class="px-6 py-3 text-right">Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $product)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs font-medium text-slate-500">
                                {{ $product->sku }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 font-medium text-slate-900">
                                {{ $product->name }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-slate-600">
                                {{ $product->category?->name ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-right text-slate-500">
                                Rp {{ number_format((float) $product->purchase_price, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-right font-semibold text-slate-900">
                                Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $product->isLowStock() ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                    {{ $product->stock }} {{ $product->unit }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-400">
                                Belum ada data barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
