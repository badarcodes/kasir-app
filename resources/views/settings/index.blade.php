@extends('layouts.app')

@section('title', 'Pengaturan')
@section('page_title', 'Pengaturan')
@section('page_subtitle', 'Ubah profil toko, footer nota, ukuran kertas thermal, dan backup database')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Form Pengaturan Toko -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs lg:col-span-2">
            <div class="mb-5 border-b border-slate-100 pb-4">
                <h2 class="text-sm font-semibold text-slate-900">Profil Toko &amp; Nota Thermal</h2>
                <p class="text-xs text-slate-400">Informasi ini akan tampil otomatis pada setiap nota yang dicetak</p>
            </div>

            <form method="POST" action="{{ route('settings.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="store_name" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Nama Toko <span class="text-rose-500">*</span>
                        </label>
                        <input id="store_name" name="store_name" type="text" required
                            value="{{ old('store_name', $setting->store_name) }}"
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                        @error('store_name')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="store_phone" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Nomor Telepon
                        </label>
                        <input id="store_phone" name="store_phone" type="text"
                            value="{{ old('store_phone', $setting->store_phone) }}"
                            placeholder="0812-xxxx-xxxx"
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                        @error('store_phone')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="store_address" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Alamat Toko
                    </label>
                    <textarea id="store_address" name="store_address" rows="2"
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">{{ old('store_address', $setting->store_address) }}</textarea>
                    @error('store_address')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="receipt_paper_size" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Ukuran Kertas Thermal Default
                        </label>
                        <select id="receipt_paper_size" name="receipt_paper_size"
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                            <option value="58mm" {{ old('receipt_paper_size', $setting->receipt_paper_size ?: '58mm') === '58mm' ? 'selected' : '' }}>
                                58 mm (Printer Thermal Kecil)
                            </option>
                            <option value="80mm" {{ old('receipt_paper_size', $setting->receipt_paper_size) === '80mm' ? 'selected' : '' }}>
                                80 mm (Printer Thermal Lebar)
                            </option>
                        </select>
                        @error('receipt_paper_size')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="receipt_footer" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Informasi Footer Nota
                        </label>
                        <input id="receipt_footer" name="receipt_footer" type="text"
                            value="{{ old('receipt_footer', $setting->receipt_footer) }}"
                            placeholder="Terima kasih telah berbelanja!"
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                        @error('receipt_footer')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end border-t border-slate-100 pt-4">
                    <button type="submit"
                        class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>

        <!-- Backup Database & Info Akun -->
        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                <h2 class="text-sm font-semibold text-slate-900">Backup Database MySQL</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">
                    Unduh salinan lengkap database <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-700">{{ $databaseName }}</code>
                    dalam format <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-700">.sql</code> untuk cadangan data.
                </p>

                <a href="{{ route('settings.backup') }}"
                    class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-slate-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Download Backup (.sql)</span>
                </a>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                <h2 class="text-sm font-semibold text-slate-900">Akun Admin / Kasir</h2>
                <p class="mt-0.5 text-xs text-slate-400">Mode single-user aktif</p>

                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-xs text-slate-400">Nama</dt>
                        <dd class="font-semibold text-slate-800">{{ auth()->user()->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400">Username / Email</dt>
                        <dd class="text-xs text-slate-600">{{ auth()->user()->username }} &middot; {{ auth()->user()->email }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection
