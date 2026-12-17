@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page_title', 'Tambah Barang')
@section('page_subtitle', 'Tambahkan produk baru ke inventaris toko')

@section('content')
    <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs sm:p-8">
        <form method="POST" action="{{ route('products.store') }}" class="space-y-6">
            @csrf

            @include('products._form')

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('products.index') }}"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                    Kembali
                </a>
                <button type="submit"
                    class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                    Simpan Barang
                </button>
            </div>
        </form>
    </div>
@endsection
