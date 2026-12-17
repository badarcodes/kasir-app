@extends('layouts.app')

@section('title', 'Kategori')
@section('page_title', 'Kategori')
@section('page_subtitle', 'Pengelompokan barang untuk memudahkan pencarian dan laporan')

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($categories as $category)
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-emerald-200">
                <div class="flex items-start justify-between gap-2">
                    <h2 class="text-sm font-semibold text-slate-900">{{ $category->name }}</h2>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                        {{ $category->products_count }} barang
                    </span>
                </div>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    {{ $category->description ?: 'Belum ada deskripsi kategori.' }}
                </p>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-slate-200/80 bg-white p-12 text-center text-sm text-slate-400">
                Belum ada kategori terdaftar.
            </div>
        @endforelse
    </div>
@endsection
