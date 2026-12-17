@extends('layouts.app')

@section('title', 'Transaksi Kasir')
@section('page_title', 'Transaksi Kasir')
@section('page_subtitle', 'Halaman utama pencatatan transaksi penjualan')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Katalog Produk Aktif</h2>
                    <p class="text-xs text-slate-400">{{ $products->count() }} produk siap dijual</p>
                </div>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                    Fondasi POS
                </span>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach ($products as $product)
                    <div class="flex items-center justify-between rounded-xl border border-slate-200/80 p-4 transition hover:border-emerald-300">
                        <div class="min-w-0 pr-3">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $product->name }}</p>
                            <p class="text-xs text-slate-400">{{ $product->sku }} &middot; Stok: {{ $product->stock }}</p>
                        </div>
                        <p class="shrink-0 text-sm font-bold text-emerald-700">
                            Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <h2 class="text-sm font-semibold text-slate-900">Keranjang Belanja</h2>
            <p class="mt-1 text-xs text-slate-400">Ringkasan transaksi aktif</p>

            <div class="my-8 rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-4 py-10 text-center">
                <p class="text-sm font-medium text-slate-500">Keranjang masih kosong</p>
                <p class="mt-1 text-xs text-slate-400">Alur checkout kasir dapat ditambahkan pada tahap pengembangan berikutnya.</p>
            </div>

            <div class="space-y-2 border-t border-slate-100 pt-4 text-sm">
                <div class="flex justify-between text-slate-500">
                    <span>Subtotal</span>
                    <span>Rp 0</span>
                </div>
                <div class="flex justify-between font-bold text-slate-900">
                    <span>Total</span>
                    <span>Rp 0</span>
                </div>
            </div>
        </div>
    </div>
@endsection
