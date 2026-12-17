@extends('layouts.app')

@section('title', 'Transaksi Kasir')
@section('page_title', 'Transaksi Kasir')
@section('page_subtitle', 'Pilih kue (per pcs atau per kg), atur jumlah di keranjang, dan selesaikan pembayaran')

@section('content')
    <div class="space-y-5">
        @if ($errors->any())
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    if (window.Swal) {
                        window.Swal.fire({
                            icon: 'error',
                            title: 'Transaksi Gagal',
                            text: @json($errors->first()),
                            confirmButtonColor: '#059669',
                            confirmButtonText: 'Mengerti',
                        });
                    }
                });
            </script>
        @endif

        @if (session('last_transaction'))
            @php($lastTx = session('last_transaction'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Struk Ringkas Terakhir</p>
                        <p class="mt-0.5 text-sm font-bold text-slate-900">
                            {{ $lastTx['invoice_number'] }} &middot; {{ $lastTx['customer_name'] }}
                            <span class="ml-1.5 rounded-full bg-white px-2 py-0.5 text-[11px] font-semibold text-emerald-700">
                                {{ $lastTx['payment_method'] }}
                            </span>
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-5 text-xs">
                        <div>
                            <span class="block text-slate-500">Total</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($lastTx['total_amount'], 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="block text-slate-500">Dibayar</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($lastTx['paid_amount'], 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="block text-slate-500">Kembalian</span>
                            <span class="font-bold text-emerald-700">Rp {{ number_format($lastTx['change_amount'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ $lastTx['receipt_url_58'] }}" target="_blank"
                                class="rounded-lg bg-emerald-600 px-3 py-1.5 font-semibold text-white transition duration-150 hover:bg-emerald-700">
                                Cetak 58mm
                            </a>
                            <a href="{{ $lastTx['receipt_url_80'] }}" target="_blank"
                                class="rounded-lg border border-emerald-300 bg-white px-3 py-1.5 font-semibold text-emerald-700 transition duration-150 hover:bg-emerald-100">
                                Cetak 80mm
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    const printUrl = @json($lastTx['auto_print_url']);
                    if (printUrl) {
                        window.open(printUrl, '_blank', 'width=420,height=680');
                    }
                });
            </script>
        @endif

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <!-- Katalog Kue -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs xl:col-span-2">
                <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input id="pos-search" type="text"
                            placeholder="Cari nama atau ketik kode kue..."
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-3.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                    </div>

                    <select id="pos-category-filter"
                        class="rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-700 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3 flex items-center justify-between text-xs text-slate-400">
                    <span id="pos-catalog-count">{{ $products->count() }} kue tersedia</span>
                    <span>Pilih tombol <strong class="text-slate-600">+ Pcs</strong> atau <strong class="text-amber-700">+ Kg</strong> pada kue</span>
                </div>

                <div id="pos-product-grid" class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Rendered dynamically via JS -->
                </div>

                <div id="pos-empty-catalog" class="hidden rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-12 text-center text-sm text-slate-400">
                    Kue tidak ditemukan. Coba kata kunci atau kode lain.
                </div>
            </div>

            <!-- Keranjang & Pembayaran -->
            <div class="flex flex-col rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs h-fit xl:sticky xl:top-24">
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3.5">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Keranjang Belanja</h2>
                        <p id="cart-item-count" class="text-xs text-slate-400">0 item dipilih</p>
                    </div>
                    <button type="button" id="btn-clear-cart"
                        class="hidden rounded-lg px-2 py-1 text-xs font-medium text-rose-600 transition duration-150 hover:bg-rose-50 hover:text-rose-700">
                        Kosongkan
                    </button>
                </div>

                <!-- Cart List -->
                <div id="cart-empty" class="my-4 rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-4 py-10 text-center">
                    <p class="text-sm font-medium text-slate-500">Keranjang masih kosong</p>
                    <p class="mt-1 text-xs text-slate-400">Pilih kue (per pcs atau per kg) di sebelah kiri.</p>
                </div>

                <div id="cart-items-container" class="hidden max-h-80 space-y-2.5 overflow-y-auto pr-1">
                    <!-- Cart item rows -->
                </div>

                <!-- Checkout Form -->
                <form id="checkout-form" method="POST" action="{{ route('cashier.checkout') }}" class="mt-5 space-y-4 border-t border-slate-100 pt-4">
                    @csrf
                    <div id="cart-hidden-inputs"></div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label for="customer_name" class="mb-1 block text-xs font-semibold text-slate-600">
                                Pelanggan
                            </label>
                            <input id="customer_name" name="customer_name" type="text"
                                value="{{ old('customer_name') }}"
                                placeholder="Pelanggan Umum"
                                class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                        </div>

                        <div>
                            <label for="payment_method" class="mb-1 block text-xs font-semibold text-slate-600">
                                Metode Bayar
                            </label>
                            <select id="payment_method" name="payment_method"
                                class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2 text-xs text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/15">
                                <option value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'selected' : '' }}>Tunai</option>
                                <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                                <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                            </select>
                        </div>
                    </div>

                    <!-- Totals -->
                    <div class="space-y-2 rounded-xl bg-slate-50 p-3.5 text-sm">
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <span>Subtotal</span>
                            <span id="summary-subtotal" class="font-medium text-slate-700">Rp 0</span>
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-200/70 pt-2">
                            <span class="text-sm font-semibold text-slate-800">Total Pembayaran</span>
                            <span id="summary-total" class="text-lg font-bold text-emerald-700">Rp 0</span>
                        </div>
                    </div>

                    <!-- Paid Amount -->
                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <label for="paid_amount" class="text-xs font-semibold text-slate-700">
                                Uang Pembayaran (Rp)
                            </label>
                            <div class="flex items-center gap-1.5">
                                <button type="button" onclick="setExactPayment()"
                                    class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700 transition duration-150 hover:bg-emerald-600 hover:text-white">
                                    Uang Pas
                                </button>
                                <button type="button" onclick="addPaymentAmount(50000)"
                                    class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600 transition duration-150 hover:bg-slate-800 hover:text-white">
                                    +50rb
                                </button>
                                <button type="button" onclick="addPaymentAmount(100000)"
                                    class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600 transition duration-150 hover:bg-slate-800 hover:text-white">
                                    +100rb
                                </button>
                            </div>
                        </div>
                        <input id="paid_amount" name="paid_amount" type="number" min="0" step="1" required
                            value="{{ old('paid_amount', 0) }}"
                            placeholder="0"
                            class="block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-base font-bold text-slate-900 transition focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                    </div>

                    <!-- Change Display -->
                    <div id="change-box" class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5">
                        <span id="change-label" class="text-xs font-semibold text-slate-600">Kembalian</span>
                        <span id="summary-change" class="text-base font-bold text-slate-900">Rp 0</span>
                    </div>

                    <button id="btn-submit-checkout" type="submit" disabled
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-emerald-600/20 transition duration-150 hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:shadow-none">
                        <span>Proses Transaksi</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const PRODUCTS = @json($productCatalog);
        const cart = new Map(); // key: `${productId}_${unit}`

        const searchInput = document.getElementById('pos-search');
        const categoryFilter = document.getElementById('pos-category-filter');
        const productGrid = document.getElementById('pos-product-grid');
        const emptyCatalog = document.getElementById('pos-empty-catalog');
        const catalogCount = document.getElementById('pos-catalog-count');

        const cartEmpty = document.getElementById('cart-empty');
        const cartItemsContainer = document.getElementById('cart-items-container');
        const cartItemCount = document.getElementById('cart-item-count');
        const clearCartBtn = document.getElementById('btn-clear-cart');
        const hiddenInputsContainer = document.getElementById('cart-hidden-inputs');

        const summarySubtotal = document.getElementById('summary-subtotal');
        const summaryTotal = document.getElementById('summary-total');
        const paidAmountInput = document.getElementById('paid_amount');
        const summaryChange = document.getElementById('summary-change');
        const changeBox = document.getElementById('change-box');
        const changeLabel = document.getElementById('change-label');
        const submitBtn = document.getElementById('btn-submit-checkout');

        function formatRupiah(amount) {
            return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
        }

        function formatQty(val) {
            const num = Math.round(Number(val) * 100) / 100;
            return num.toLocaleString('id-ID', { maximumFractionDigits: 2 });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function getFilteredProducts() {
            const keyword = searchInput.value.trim().toLowerCase();
            const categoryId = categoryFilter.value;

            return PRODUCTS.filter(product => {
                const matchesCategory = !categoryId || String(product.category_id) === String(categoryId);
                const matchesKeyword = !keyword ||
                    product.name.toLowerCase().includes(keyword) ||
                    product.sku.toLowerCase().includes(keyword);
                return matchesCategory && matchesKeyword;
            });
        }

        function renderCatalog() {
            const filtered = getFilteredProducts();
            catalogCount.textContent = `${filtered.length} kue ditampilkan`;

            if (filtered.length === 0) {
                productGrid.innerHTML = '';
                emptyCatalog.classList.remove('hidden');
                return;
            }

            emptyCatalog.classList.add('hidden');
            productGrid.innerHTML = filtered.map(product => {
                const hasPcs = product.selling_price > 0;
                const hasKg = product.selling_price_kg > 0;

                const inCartPcs = cart.get(`${product.id}_pcs`)?.quantity || 0;
                const inCartKg = cart.get(`${product.id}_kg`)?.quantity || 0;
                const remPcs = Math.max(0, Math.round((product.stock - inCartPcs) * 100) / 100);
                const remKg = Math.max(0, Math.round((product.stock_kg - inCartKg) * 100) / 100);

                return `
                    <div class="flex flex-col justify-between rounded-xl border border-slate-200/80 bg-white p-3.5 transition hover:border-emerald-300 hover:shadow-xs">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[11px] font-semibold text-slate-400">${escapeHtml(product.sku)}</span>
                                <span class="text-[11px] text-slate-400">${escapeHtml(product.category_name)}</span>
                            </div>
                            <p class="mt-1 line-clamp-2 text-sm font-semibold text-slate-900">
                                ${escapeHtml(product.name)}
                            </p>
                        </div>

                        <div class="mt-3 space-y-2 border-t border-slate-100 pt-2.5">
                            ${hasPcs ? `
                                <div class="flex items-center justify-between gap-2">
                                    <div>
                                        <span class="block text-xs font-bold text-slate-900">${formatRupiah(product.selling_price)}<span class="font-normal text-slate-400"> /pcs</span></span>
                                        <span class="text-[11px] ${remPcs <= 0 ? 'text-rose-500' : 'text-slate-400'}">Stok: ${formatQty(remPcs)} pcs</span>
                                    </div>
                                    <button type="button"
                                        onclick="addToCart(${product.id}, 'pcs')"
                                        ${remPcs <= 0 ? 'disabled' : ''}
                                        class="rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 transition duration-150 hover:bg-emerald-600 hover:text-white disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                                        + Pcs
                                    </button>
                                </div>
                            ` : ''}

                            ${hasKg ? `
                                <div class="flex items-center justify-between gap-2">
                                    <div>
                                        <span class="block text-xs font-bold text-amber-800">${formatRupiah(product.selling_price_kg)}<span class="font-normal text-amber-700/70"> /kg</span></span>
                                        <span class="text-[11px] ${remKg <= 0 ? 'text-rose-500' : 'text-slate-400'}">Stok: ${formatQty(remKg)} kg</span>
                                    </div>
                                    <button type="button"
                                        onclick="addToCart(${product.id}, 'kg')"
                                        ${remKg <= 0 ? 'disabled' : ''}
                                        class="rounded-lg bg-amber-50 px-2.5 py-1.5 text-xs font-semibold text-amber-800 transition duration-150 hover:bg-amber-600 hover:text-white disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                                        + Kg
                                    </button>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                `;
            }).join('');
        }

        function addToCart(productId, unit) {
            const product = PRODUCTS.find(p => p.id === productId);
            if (!product) return;

            const maxStock = unit === 'kg' ? product.stock_kg : product.stock;
            const unitPrice = unit === 'kg' ? product.selling_price_kg : product.selling_price;
            const step = unit === 'kg' ? 0.5 : 1;

            if (unitPrice <= 0 || maxStock <= 0) return;

            const key = `${productId}_${unit}`;
            const existing = cart.get(key);

            if (existing) {
                const nextQty = Math.round((existing.quantity + step) * 100) / 100;
                if (existing.quantity >= maxStock) return;
                existing.quantity = Math.min(nextQty, maxStock);
            } else {
                const initialQty = unit === 'kg' ? Math.min(0.5, maxStock) : 1;
                cart.set(key, {
                    key,
                    product,
                    unit,
                    unitPrice,
                    maxStock,
                    quantity: initialQty,
                });
            }

            renderAll();
        }

        function updateQuantity(key, newQty) {
            const entry = cart.get(key);
            if (!entry) return;

            let parsed = parseFloat(newQty);
            if (isNaN(parsed) || parsed <= 0) {
                cart.delete(key);
            } else {
                if (entry.unit === 'pcs') {
                    parsed = Math.round(parsed);
                } else {
                    parsed = Math.round(parsed * 100) / 100;
                }
                entry.quantity = Math.min(parsed, entry.maxStock);
            }

            renderAll();
        }

        function removeFromCart(key) {
            cart.delete(key);
            renderAll();
        }

        function getCartTotal() {
            let total = 0;
            cart.forEach((entry) => {
                total += Math.round(entry.unitPrice * entry.quantity);
            });
            return total;
        }

        function renderCart() {
            const entries = Array.from(cart.values());
            cartItemCount.textContent = `${entries.length} baris item dipilih`;

            if (entries.length === 0) {
                cartEmpty.classList.remove('hidden');
                cartItemsContainer.classList.add('hidden');
                clearCartBtn.classList.add('hidden');
                cartItemsContainer.innerHTML = '';
                hiddenInputsContainer.innerHTML = '';
            } else {
                cartEmpty.classList.add('hidden');
                cartItemsContainer.classList.remove('hidden');
                clearCartBtn.classList.remove('hidden');

                cartItemsContainer.innerHTML = entries.map((entry) => {
                    const lineSubtotal = Math.round(entry.unitPrice * entry.quantity);
                    const step = entry.unit === 'kg' ? 0.25 : 1;
                    const badgeClass = entry.unit === 'kg'
                        ? 'bg-amber-100 text-amber-800'
                        : 'bg-emerald-100 text-emerald-700';

                    return `
                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/40 p-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <p class="truncate text-xs font-semibold text-slate-800">${escapeHtml(entry.product.name)}</p>
                                        <span class="shrink-0 rounded px-1.5 py-0.5 text-[10px] font-bold uppercase ${badgeClass}">${entry.unit}</span>
                                    </div>
                                    <p class="text-[11px] text-slate-400">${formatRupiah(entry.unitPrice)} / ${entry.unit}</p>
                                </div>
                                <button type="button" onclick="removeFromCart('${entry.key}')"
                                    class="rounded-md p-1 text-slate-400 transition duration-150 hover:bg-rose-50 hover:text-rose-600"
                                    title="Hapus dari keranjang">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            ${entry.unit === 'kg' ? `
                                <div class="mt-2 flex items-center gap-1">
                                    ${[0.25, 0.5, 1].map(preset => `
                                        <button type="button" onclick="updateQuantity('${entry.key}', ${preset})"
                                            ${preset > entry.maxStock ? 'disabled' : ''}
                                            class="rounded-md border border-amber-200 bg-white px-2 py-0.5 text-[10px] font-semibold text-amber-800 transition duration-150 hover:bg-amber-600 hover:text-white disabled:opacity-40">
                                            ${preset} kg
                                        </button>
                                    `).join('')}
                                </div>
                            ` : ''}

                            <div class="mt-2.5 flex items-center justify-between gap-2">
                                <div class="inline-flex items-center rounded-lg border border-slate-200 bg-white">
                                    <button type="button" onclick="updateQuantity('${entry.key}', ${Math.round((entry.quantity - step) * 100) / 100})"
                                        class="px-2.5 py-1 text-xs font-bold text-slate-600 transition hover:bg-slate-100">&minus;</button>
                                    <input type="number" min="${step}" max="${entry.maxStock}" step="${step}" value="${entry.quantity}"
                                        onchange="updateQuantity('${entry.key}', this.value)"
                                        class="w-14 border-x border-slate-200 py-1 text-center text-xs font-semibold text-slate-800 focus:outline-none">
                                    <button type="button" onclick="updateQuantity('${entry.key}', ${Math.round((entry.quantity + step) * 100) / 100})"
                                        ${entry.quantity >= entry.maxStock ? 'disabled' : ''}
                                        class="px-2.5 py-1 text-xs font-bold text-slate-600 transition hover:bg-slate-100 disabled:opacity-40">+</button>
                                </div>
                                <span class="text-xs font-bold text-slate-900">${formatRupiah(lineSubtotal)}</span>
                            </div>
                        </div>
                    `;
                }).join('');

                hiddenInputsContainer.innerHTML = entries.map((entry, idx) => `
                    <input type="hidden" name="items[${idx}][product_id]" value="${entry.product.id}">
                    <input type="hidden" name="items[${idx}][unit]" value="${entry.unit}">
                    <input type="hidden" name="items[${idx}][quantity]" value="${entry.quantity}">
                `).join('');
            }

            updateTotals();
        }

        function updateTotals() {
            const total = getCartTotal();
            const paid = parseFloat(paidAmountInput.value) || 0;
            const diff = paid - total;

            summarySubtotal.textContent = formatRupiah(total);
            summaryTotal.textContent = formatRupiah(total);

            if (cart.size === 0) {
                changeBox.className = 'flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5';
                changeLabel.textContent = 'Kembalian';
                changeLabel.className = 'text-xs font-semibold text-slate-600';
                summaryChange.textContent = 'Rp 0';
                summaryChange.className = 'text-base font-bold text-slate-900';
                submitBtn.disabled = true;
                return;
            }

            if (diff < 0) {
                changeBox.className = 'flex items-center justify-between rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5';
                changeLabel.textContent = 'Kurang Bayar';
                changeLabel.className = 'text-xs font-semibold text-rose-700';
                summaryChange.textContent = formatRupiah(Math.abs(diff));
                summaryChange.className = 'text-base font-bold text-rose-700';
                submitBtn.disabled = true;
            } else {
                changeBox.className = 'flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5';
                changeLabel.textContent = 'Kembalian';
                changeLabel.className = 'text-xs font-semibold text-emerald-700';
                summaryChange.textContent = formatRupiah(diff);
                summaryChange.className = 'text-base font-bold text-emerald-700';
                submitBtn.disabled = false;
            }
        }

        function setExactPayment() {
            paidAmountInput.value = Math.round(getCartTotal());
            updateTotals();
        }

        function addPaymentAmount(amount) {
            const current = parseFloat(paidAmountInput.value) || 0;
            paidAmountInput.value = Math.round(current + amount);
            updateTotals();
        }

        function renderAll() {
            renderCatalog();
            renderCart();
        }

        searchInput.addEventListener('input', renderCatalog);
        categoryFilter.addEventListener('change', renderCatalog);
        paidAmountInput.addEventListener('input', updateTotals);
        clearCartBtn.addEventListener('click', () => {
            if (cart.size === 0) return;

            if (window.Swal) {
                window.Swal.fire({
                    title: 'Kosongkan Keranjang?',
                    text: 'Semua kue di keranjang belanja akan dihapus.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Kosongkan',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        cart.clear();
                        paidAmountInput.value = 0;
                        renderAll();
                    }
                });
            } else {
                cart.clear();
                paidAmountInput.value = 0;
                renderAll();
            }
        });

        renderAll();
    </script>
@endsection
