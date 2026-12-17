@extends('layouts.app')

@section('title', 'Laporan')
@section('page_title', 'Laporan')
@section('page_subtitle', 'Ringkasan performa penjualan toko')

@section('content')
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Penjualan Hari Ini</p>
            <p class="mt-2 text-xl font-bold text-slate-900">
                Rp {{ number_format($summary['today_sales'], 0, ',', '.') }}
            </p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Penjualan Bulan Ini</p>
            <p class="mt-2 text-xl font-bold text-slate-900">
                Rp {{ number_format($summary['month_sales'], 0, ',', '.') }}
            </p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Penjualan</p>
            <p class="mt-2 text-xl font-bold text-emerald-700">
                Rp {{ number_format($summary['total_sales'], 0, ',', '.') }}
            </p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Transaksi Selesai</p>
            <p class="mt-2 text-xl font-bold text-slate-900">
                {{ number_format($summary['total_transactions'], 0, ',', '.') }}
            </p>
        </div>
    </div>
@endsection
