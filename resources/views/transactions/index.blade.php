@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page_title', 'Riwayat Transaksi')
@section('page_subtitle', 'Daftar seluruh transaksi penjualan yang telah tercatat')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-xs">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Semua Transaksi</h2>
                <p class="text-xs text-slate-400">Total {{ $transactions->count() }} transaksi tersimpan</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="px-6 py-3">Invoice</th>
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">Item</th>
                        <th class="px-6 py-3">Metode</th>
                        <th class="px-6 py-3 text-right">Total</th>
                        <th class="px-6 py-3 text-right">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $tx)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-6 py-3.5 font-semibold text-slate-800">
                                {{ $tx->invoice_number }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-slate-600">
                                {{ $tx->customer_name ?: 'Pelanggan Umum' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-slate-500">
                                {{ $tx->items_count }} item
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
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-400">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
