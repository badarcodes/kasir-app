@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaction->invoice_number)
@section('page_title', 'Detail Transaksi')
@section('page_subtitle', $transaction->invoice_number . ' — ' . $transaction->transacted_at?->format('d M Y, H:i'))

@section('content')
    <div class="mx-auto max-w-3xl space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('transactions.index') }}"
                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                &larr; Kembali ke Riwayat
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('transactions.receipt', ['transaction' => $transaction, 'size' => '58mm', 'autoprint' => 1]) }}" target="_blank"
                    class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                    Cetak Nota 58mm
                </a>
                <a href="{{ route('transactions.receipt', ['transaction' => $transaction, 'size' => '80mm', 'autoprint' => 1]) }}" target="_blank"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                    Cetak Nota 80mm
                </a>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <div class="grid grid-cols-2 gap-4 border-b border-slate-100 pb-5 text-sm sm:grid-cols-4">
                <div>
                    <p class="text-xs text-slate-400">Nomor Nota</p>
                    <p class="mt-0.5 font-mono text-xs font-bold text-slate-900">{{ $transaction->invoice_number }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Tanggal</p>
                    <p class="mt-0.5 font-medium text-slate-800">{{ $transaction->transacted_at?->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Pelanggan</p>
                    <p class="mt-0.5 font-medium text-slate-800">{{ $transaction->customer_name ?: 'Pelanggan Umum' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Metode Bayar</p>
                    <p class="mt-0.5 font-semibold uppercase text-slate-800">{{ $transaction->payment_method }}</p>
                </div>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="py-2.5">Barang</th>
                            <th class="py-2.5 text-center">Jumlah</th>
                            <th class="py-2.5 text-right">Harga</th>
                            <th class="py-2.5 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($transaction->items as $item)
                            <tr>
                                <td class="py-3 font-medium text-slate-800">{{ $item->product_name }}</td>
                                <td class="py-3 text-center text-slate-600">
                                    {{ \App\Models\Product::formatQty($item->quantity) }}
                                    <span class="text-xs uppercase text-slate-400">{{ $item->unit }}</span>
                                </td>
                                <td class="py-3 text-right text-slate-600">
                                    Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}
                                    <span class="text-xs text-slate-400">/{{ $item->unit }}</span>
                                </td>
                                <td class="py-3 text-right font-semibold text-slate-900">
                                    Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-5 space-y-2 border-t border-slate-100 pt-4 text-sm">
                <div class="flex justify-between text-slate-500">
                    <span>Total Belanja</span>
                    <span class="font-bold text-slate-900">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Uang Pembayaran</span>
                    <span class="font-medium text-slate-800">Rp {{ number_format((float) $transaction->paid_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-emerald-700">
                    <span class="font-semibold">Kembalian</span>
                    <span class="font-bold">Rp {{ number_format((float) $transaction->change_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
