@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page_title', 'Riwayat Transaksi')
@section('page_subtitle', 'Cari transaksi, filter berdasarkan tanggal, dan cetak ulang nota')

@section('content')
    <div class="space-y-5">
        <!-- Search & Date Filter -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
            <form method="GET" action="{{ route('transactions.index') }}" class="grid grid-cols-1 gap-3 md:grid-cols-12 md:items-end">
                <div class="md:col-span-4">
                    <label for="search" class="mb-1 block text-xs font-semibold text-slate-600">
                        Cari Nomor Nota / Pelanggan
                    </label>
                    <input id="search" name="search" type="text" value="{{ $search }}"
                        placeholder="INV-... atau nama pelanggan"
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                </div>

                <div class="md:col-span-3">
                    <label for="start_date" class="mb-1 block text-xs font-semibold text-slate-600">
                        Dari Tanggal
                    </label>
                    <input id="start_date" name="start_date" type="date" value="{{ $startDate }}"
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                </div>

                <div class="md:col-span-3">
                    <label for="end_date" class="mb-1 block text-xs font-semibold text-slate-600">
                        Sampai Tanggal
                    </label>
                    <input id="end_date" name="end_date" type="date" value="{{ $endDate }}"
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                </div>

                <div class="flex items-center gap-2 md:col-span-2">
                    <button type="submit"
                        class="flex-1 rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800">
                        Filter
                    </button>
                    @if ($search !== '' || $startDate || $endDate)
                        <a href="{{ route('transactions.index') }}"
                            class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Daftar Transaksi</h2>
                    <p class="text-xs text-slate-400">Menampilkan {{ $transactions->total() }} transaksi</p>
                </div>
                <div class="rounded-xl bg-emerald-50 px-3.5 py-1.5 text-xs font-semibold text-emerald-700">
                    Total Omzet: Rp {{ number_format($filteredTotal, 0, ',', '.') }}
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="px-6 py-3">Nomor Transaksi</th>
                            <th class="px-6 py-3">Pelanggan</th>
                            <th class="px-6 py-3">Item</th>
                            <th class="px-6 py-3">Metode</th>
                            <th class="px-6 py-3 text-right">Total</th>
                            <th class="px-6 py-3 text-right">Tanggal</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($transactions as $tx)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs font-semibold text-slate-800">
                                    {{ $tx->invoice_number }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-slate-700">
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
                                <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('transactions.show', $tx) }}"
                                            class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 transition hover:bg-slate-100">
                                            Detail
                                        </a>
                                        <a href="{{ route('transactions.receipt', ['transaction' => $tx, 'size' => '58mm']) }}" target="_blank"
                                            class="rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100">
                                            58mm
                                        </a>
                                        <a href="{{ route('transactions.receipt', ['transaction' => $tx, 'size' => '80mm']) }}" target="_blank"
                                            class="rounded-lg border border-sky-200 bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 transition hover:bg-sky-100">
                                            80mm
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-400">
                                    Tidak ada transaksi yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($transactions->hasPages())
                <div class="border-t border-slate-100 px-6 py-4">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
