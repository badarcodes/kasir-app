@php
    $isEdit = isset($product);
@endphp

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div>
        <label for="sku" class="mb-1.5 block text-xs font-semibold text-slate-700">
            Kode Barang <span class="text-rose-500">*</span>
        </label>
        <input id="sku" name="sku" type="text" required
            value="{{ old('sku', $isEdit ? $product->sku : '') }}"
            placeholder="Contoh: BRG-007"
            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm uppercase text-slate-900 placeholder:normal-case placeholder:text-slate-400 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
        @error('sku')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category_id" class="mb-1.5 block text-xs font-semibold text-slate-700">
            Kategori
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
            Nama Barang <span class="text-rose-500">*</span>
        </label>
        <input id="name" name="name" type="text" required
            value="{{ old('name', $isEdit ? $product->name : '') }}"
            placeholder="Contoh: Kopi Susu Botol 250ml"
            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
        @error('name')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="unit" class="mb-1.5 block text-xs font-semibold text-slate-700">
            Satuan <span class="text-rose-500">*</span>
        </label>
        <input id="unit" name="unit" type="text" required
            value="{{ old('unit', $isEdit ? $product->unit : 'pcs') }}"
            placeholder="pcs, botol, pack, kg"
            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
        @error('unit')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="stock" class="mb-1.5 block text-xs font-semibold text-slate-700">
            Stok <span class="text-rose-500">*</span>
        </label>
        <input id="stock" name="stock" type="number" min="0" step="1" required
            value="{{ old('stock', $isEdit ? $product->stock : 0) }}"
            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
        @error('stock')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="purchase_price" class="mb-1.5 block text-xs font-semibold text-slate-700">
            Harga Beli (Rp) <span class="text-rose-500">*</span>
        </label>
        <input id="purchase_price" name="purchase_price" type="number" min="0" step="1" required
            value="{{ old('purchase_price', $isEdit ? (int) $product->purchase_price : 0) }}"
            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
        @error('purchase_price')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="selling_price" class="mb-1.5 block text-xs font-semibold text-slate-700">
            Harga Jual (Rp) <span class="text-rose-500">*</span>
        </label>
        <input id="selling_price" name="selling_price" type="number" min="0" step="1" required
            value="{{ old('selling_price', $isEdit ? (int) $product->selling_price : 0) }}"
            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
        @error('selling_price')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="min_stock" class="mb-1.5 block text-xs font-semibold text-slate-700">
            Batas Stok Menipis
        </label>
        <input id="min_stock" name="min_stock" type="number" min="0" step="1"
            value="{{ old('min_stock', $isEdit ? $product->min_stock : 5) }}"
            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
        @error('min_stock')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>
