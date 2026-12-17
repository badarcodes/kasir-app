@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan penjualan, transaksi, dan stok barang toko Anda')

@section('content')
    <div class="space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            <!-- Ringkasan Penjualan -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs transition hover:border-emerald-200 hover:shadow-md hover:shadow-slate-200/40">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ringkasan Penjualan</p>
                        <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">
                            Rp {{ number_format($totalSales, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-500">
                    <span>Hari ini: <strong class="font-semibold text-emerald-700">Rp {{ number_format($todaySales, 0, ',', '.') }}</strong></span>
                    <span>Bulan ini: <strong class="font-semibold text-slate-700">Rp {{ number_format($monthSales, 0, ',', '.') }}</strong></span>
                </div>
            </div>

            <!-- Jumlah Transaksi -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs transition hover:border-sky-200 hover:shadow-md hover:shadow-slate-200/40">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jumlah Transaksi</p>
                        <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">
                            {{ number_format($totalTransactions, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-500">
                    <span>Hari ini: <strong class="font-semibold text-sky-700">{{ $todayTransactions }} transaksi</strong></span>
                    <span class="text-slate-400">Status selesai</span>
                </div>
            </div>

            <!-- Jumlah Barang -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs transition hover:border-amber-200 hover:shadow-md hover:shadow-slate-200/40">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jumlah Barang</p>
                        <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">
                            {{ number_format($totalProducts, 0, ',', '.') }}
                            <span class="text-sm font-medium text-slate-400">item</span>
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-500">
                    <span>Stok: <strong class="font-semibold text-slate-700">{{ \App\Models\Product::formatQty($totalStock) }} pcs</strong> &middot; <strong class="font-semibold text-amber-700">{{ \App\Models\Product::formatQty($totalStockKg) }} kg</strong></span>
                    <span>
                        <strong class="{{ $lowStockCount > 0 ? 'text-amber-600' : 'text-emerald-600' }}">
                            {{ $lowStockCount }} menipis
                        </strong>
                    </span>
                </div>
            </div>
        </div>

        <!-- Secondary Section -->
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <!-- Transaksi Terbaru -->
            <div class="rounded-2xl border border-slate-200/80 bg-white shadow-xs xl:col-span-2">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Transaksi Terbaru</h2>
                        <p class="text-xs text-slate-400">5 transaksi terakhir yang tercatat</p>
                    </div>
                </div>

                @if ($recentTransactions->isEmpty())
                    <div class="px-6 py-12 text-center text-sm text-slate-400">
                        Belum ada transaksi tercatat.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                    <th class="px-6 py-3">Invoice</th>
                                    <th class="px-6 py-3">Pelanggan</th>
                                    <th class="px-6 py-3">Metode</th>
                                    <th class="px-6 py-3 text-right">Total</th>
                                    <th class="px-6 py-3 text-right">Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($recentTransactions as $tx)
                                    <tr class="transition hover:bg-slate-50/70">
                                        <td class="whitespace-nowrap px-6 py-3.5 font-semibold text-slate-800">
                                            {{ $tx->invoice_number }}
                                            <span class="block text-[11px] font-normal text-slate-400">{{ $tx->items_count }} item</span>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-3.5 text-slate-600">
                                            {{ $tx->customer_name ?: 'Pelanggan Umum' }}
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-3.5">
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold uppercase text-slate-600">
                                                {{ $tx->payment_method }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-3.5 text-right font-semibold text-slate-900">
                                            Rp {{ number_format((float) $tx->total_amount, 0, ',', '.') }}
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-3.5 text-right text-xs text-slate-400">
                                            {{ $tx->transacted_at?->format('d M Y, H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Stok Menipis -->
            <div class="rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Stok Menipis</h2>
                        <p class="text-xs text-slate-400">Barang mendekati batas minimum</p>
                    </div>
                </div>

                @if ($lowStockProducts->isEmpty())
                    <div class="px-6 py-12 text-center text-sm text-slate-400">
                        Semua stok barang dalam kondisi aman.
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($lowStockProducts as $product)
                            <div class="flex items-center justify-between gap-3 px-6 py-3.5">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-slate-800">{{ $product->name }}</p>
                                    <p class="text-xs text-slate-400">
                                        {{ $product->sku }} &middot; {{ $product->category?->name ?? 'Tanpa Kategori' }}
                                    </p>
                                </div>
                                <div class="flex shrink-0 flex-col items-end gap-1">
                                    @if ($product->sellsPerPcs() && (float) $product->stock <= (float) $product->min_stock)
                                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-amber-600/15">
                                            Sisa {{ \App\Models\Product::formatQty($product->stock) }} pcs
                                        </span>
                                    @endif
                                    @if ($product->sellsPerKg() && (float) $product->stock_kg <= min(2, (float) $product->min_stock))
                                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-amber-600/15">
                                            Sisa {{ \App\Models\Product::formatQty($product->stock_kg) }} kg
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
