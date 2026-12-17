@php
    $isEdit = isset($product);
@endphp

<div class="space-y-6">
    <!-- Informasi Dasar Kue -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="sku" class="mb-1.5 block text-xs font-semibold text-slate-700">
                Kode Kue <span class="text-rose-500">*</span>
            </label>
            <input id="sku" name="sku" type="text" required
                value="{{ old('sku', $isEdit ? $product->sku : '') }}"
                placeholder="Contoh: KUE-008"
                class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm uppercase text-slate-900 placeholder:normal-case placeholder:text-slate-400 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
            @error('sku')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="category_id" class="mb-1.5 block text-xs font-semibold text-slate-700">
                Kategori Kue
            </label>
            <select id="category_id" name="category_id"
                class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ (string) old('category_id', $isEdit ? $product->category_id : '') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="name" class="mb-1.5 block text-xs font-semibold text-slate-700">
                Nama Kue <span class="text-rose-500">*</span>
            </label>
            <input id="name" name="name" type="text" required
                value="{{ old('name', $isEdit ? $product->name : '') }}"
                placeholder="Contoh: Nastar Wijsman Premium"
                class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
            @error('name')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Harga & Stok Per Pcs (Picis) -->
    <div class="rounded-2xl border border-slate-200/80 bg-slate-50/50 p-4">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Penjualan Per Pcs (Picis)</h3>
                <p class="text-[11px] text-slate-400">Isi 0 jika kue ini tidak dijual satuan (per pcs)</p>
            </div>
            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">Satuan: Pcs</span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label for="purchase_price" class="mb-1 block text-xs font-semibold text-slate-700">
                    Harga Beli / Pcs (Rp)
                </label>
                <input id="purchase_price" name="purchase_price" type="number" min="0" step="1"
                    value="{{ old('purchase_price', $isEdit ? (int) $product->purchase_price : 0) }}"
                    class="block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
            </div>

            <div>
                <label for="selling_price" class="mb-1 block text-xs font-semibold text-slate-700">
                    Harga Jual / Pcs (Rp)
                </label>
                <input id="selling_price" name="selling_price" type="number" min="0" step="1"
                    value="{{ old('selling_price', $isEdit ? (int) $product->selling_price : 0) }}"
                    class="block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                @error('selling_price')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="stock" class="mb-1 block text-xs font-semibold text-slate-700">
                    Stok (Pcs)
                </label>
                <input id="stock" name="stock" type="number" min="0" step="1"
                    value="{{ old('stock', $isEdit ? (float) $product->stock : 0) }}"
                    class="block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
            </div>
        </div>
    </div>

    <!-- Harga & Stok Per Kilo (Kg) -->
    <div class="rounded-2xl border border-amber-200/80 bg-amber-50/40 p-4">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-amber-800">Penjualan Per Kilo (Kg)</h3>
                <p class="text-[11px] text-amber-700/70">Isi 0 jika kue ini tidak dijual kiloan (mendukung stok &amp; beli 0.25 / 0.5 kg)</p>
            </div>
            <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">Satuan: Kg</span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label for="purchase_price_kg" class="mb-1 block text-xs font-semibold text-slate-700">
                    Harga Beli / Kg (Rp)
                </label>
                <input id="purchase_price_kg" name="purchase_price_kg" type="number" min="0" step="1"
                    value="{{ old('purchase_price_kg', $isEdit ? (int) $product->purchase_price_kg : 0) }}"
                    class="block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
            </div>

            <div>
                <label for="selling_price_kg" class="mb-1 block text-xs font-semibold text-slate-700">
                    Harga Jual / Kg (Rp)
                </label>
                <input id="selling_price_kg" name="selling_price_kg" type="number" min="0" step="1"
                    value="{{ old('selling_price_kg', $isEdit ? (int) $product->selling_price_kg : 0) }}"
                    class="block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
            </div>

            <div>
                <label for="stock_kg" class="mb-1 block text-xs font-semibold text-slate-700">
                    Stok (Kg)
                </label>
                <input id="stock_kg" name="stock_kg" type="number" min="0" step="0.05"
                    value="{{ old('stock_kg', $isEdit ? (float) $product->stock_kg : 0) }}"
                    class="block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="unit" class="mb-1.5 block text-xs font-semibold text-slate-700">
                Satuan Utama
            </label>
            <select id="unit" name="unit"
                class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                <option value="pcs" {{ old('unit', $isEdit ? $product->unit : 'pcs') === 'pcs' ? 'selected' : '' }}>Pcs (Picis)</option>
                <option value="kg" {{ old('unit', $isEdit ? $product->unit : 'pcs') === 'kg' ? 'selected' : '' }}>Kg (Kilogram)</option>
            </select>
        </div>

        <div>
            <label for="min_stock" class="mb-1.5 block text-xs font-semibold text-slate-700">
                Batas Stok Menipis
            </label>
            <input id="min_stock" name="min_stock" type="number" min="0" step="0.5"
                value="{{ old('min_stock', $isEdit ? (float) $product->min_stock : 5) }}"
                class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
        </div>
    </div>
</div>
