@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan')
@section('page_subtitle', 'Analisis omzet, jumlah transaksi, barang terjual, dan estimasi keuntungan')

@section('content')
    <div class="space-y-6">
        <!-- Period Selector -->
        <div class="flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:flex-row sm:items-center sm:justify-between">
            <div class="inline-flex rounded-xl bg-slate-100 p-1">
                @foreach (['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan'] as $key => $label)
                    <a href="{{ route('reports.index', ['period' => $key, 'date' => $referenceDate]) }}"
                        class="rounded-lg px-4 py-1.5 text-xs font-semibold transition {{ $period === $key ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('reports.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="date" name="date" value="{{ $referenceDate }}"
                    class="rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2 text-xs font-medium text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                <button type="submit"
                    class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800">
                    Tampilkan
                </button>
            </form>
        </div>

        <div class="flex items-center justify-between">
            <p class="text-xs font-medium text-slate-500">
                Periode aktif: <strong class="text-slate-800">{{ $periodLabel }}</strong>
            </p>
            <p class="text-[11px] text-slate-400">
                Estimasi keuntungan dihitung dari harga beli &amp; harga jual saat transaksi tercatat.
            </p>
        </div>

        <!-- 4 Metric Cards -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Omzet</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">
                    Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jumlah Transaksi</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">
                    {{ number_format($summary['total_transactions'], 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Kue Terjual</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">
                    {{ \App\Models\Product::formatQty($summary['total_items_sold']) }}
                    <span class="text-sm font-medium text-slate-400">pcs / kg</span>
                </p>
            </div>

            <div class="rounded-2xl border border-emerald-200/80 bg-emerald-50/50 p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Estimasi Keuntungan</p>
                <p class="mt-2 text-2xl font-bold text-emerald-700">
                    Rp {{ number_format($summary['estimated_profit'], 0, ',', '.') }}
                </p>
                <p class="mt-1 text-[11px] text-emerald-600/80">
                    Modal: Rp {{ number_format($summary['total_cost'], 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- Breakdown per Tanggal -->
        <div class="rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Rekap Harian pada Periode</h2>
                <p class="text-xs text-slate-400">Ringkasan per tanggal untuk periode {{ $periodLabel }}</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3 text-center">Transaksi</th>
                            <th class="px-6 py-3 text-center">Barang Terjual</th>
                            <th class="px-6 py-3 text-right">Omzet</th>
                            <th class="px-6 py-3 text-right">Estimasi Keuntungan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($dailyBreakdown as $row)
                            <tr class="hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-6 py-3.5 font-medium text-slate-800">
                                    {{ \Carbon\Carbon::parse($row->sale_date)->translatedFormat('d F Y') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-center text-slate-600">
                                    {{ $row->tx_count }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-center text-slate-600">
                                    {{ \App\Models\Product::formatQty($row->items_sold) }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right font-semibold text-slate-900">
                                    Rp {{ number_format((float) $row->revenue, 0, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right font-semibold text-emerald-700">
                                    Rp {{ number_format((float) $row->profit, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-400">
                                    Belum ada transaksi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
