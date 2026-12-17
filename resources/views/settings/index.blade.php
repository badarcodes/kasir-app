@extends('layouts.app')

@section('title', 'Pengaturan')
@section('page_title', 'Pengaturan')
@section('page_subtitle', 'Informasi profil toko dan akun kasir')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <h2 class="text-sm font-semibold text-slate-900">Profil Toko</h2>
            <p class="mt-0.5 text-xs text-slate-400">Data identitas toko yang tersimpan di database</p>

            <dl class="mt-5 space-y-4 text-sm">
                <div>
                    <dt class="text-xs font-medium text-slate-400">Nama Toko</dt>
                    <dd class="mt-0.5 font-semibold text-slate-800">{{ $setting->store_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-400">Nomor Telepon</dt>
                    <dd class="mt-0.5 text-slate-700">{{ $setting->store_phone ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-400">Alamat</dt>
                    <dd class="mt-0.5 text-slate-700">{{ $setting->store_address ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-400">Catatan Struk</dt>
                    <dd class="mt-0.5 text-slate-700">{{ $setting->receipt_footer ?: '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <h2 class="text-sm font-semibold text-slate-900">Akun Admin / Kasir</h2>
            <p class="mt-0.5 text-xs text-slate-400">Mode single-user aktif (tanpa registrasi publik)</p>

            <dl class="mt-5 space-y-4 text-sm">
                <div>
                    <dt class="text-xs font-medium text-slate-400">Nama</dt>
                    <dd class="mt-0.5 font-semibold text-slate-800">{{ auth()->user()->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-400">Username</dt>
                    <dd class="mt-0.5 text-slate-700">{{ auth()->user()->username }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-400">Email</dt>
                    <dd class="mt-0.5 text-slate-700">{{ auth()->user()->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-400">Peran</dt>
                    <dd class="mt-1">
                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold uppercase text-emerald-700">
                            {{ auth()->user()->role }}
                        </span>
                    </dd>
                </div>
            </dl>
        </div>
    </div>
@endsection
