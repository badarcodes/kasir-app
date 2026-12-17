<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota {{ $transaction->invoice_number }} ({{ $paperSize }})</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo.ico') }}">
    <link rel="shortcut icon" href="{{ asset('logo.ico') }}">
    <style>
        @page {
            size: {{ $paperSize }} auto;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 16px 0 32px;
            background: #f1f5f9;
            color: #0f172a;
            font-family: 'Courier New', Courier, monospace;
            font-size: {{ $paperSize === '58mm' ? '11px' : '12px' }};
            line-height: 1.4;
        }

        .toolbar {
            max-width: 420px;
            margin: 0 auto 16px;
            padding: 10px 14px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 12px;
        }

        .toolbar-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            font-size: 12px;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .btn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .btn-active {
            background: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        .btn-active:hover {
            background: #1e293b;
            border-color: #1e293b;
            color: #ffffff;
        }

        .btn-primary {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
        }

        .btn-primary:hover {
            background: #047857;
            border-color: #047857;
            color: #ffffff;
        }

        .receipt {
            width: {{ $paperSize }};
            margin: 0 auto;
            background: #ffffff;
            padding: {{ $paperSize === '58mm' ? '4mm 3mm' : '5mm 4mm' }};
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: 700;
        }

        .store-name {
            font-size: {{ $paperSize === '58mm' ? '14px' : '16px' }};
            font-weight: 700;
            letter-spacing: 0.4px;
            margin: 0 0 2px;
        }

        .store-meta {
            margin: 0;
            font-size: {{ $paperSize === '58mm' ? '10px' : '11px' }};
            word-wrap: break-word;
        }

        .divider {
            border-top: 1px dashed #0f172a;
            margin: 6px 0;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 6px;
        }

        .item-block {
            margin-bottom: 5px;
        }

        .item-name {
            font-weight: 600;
            word-wrap: break-word;
        }

        .item-calc {
            display: flex;
            justify-content: space-between;
            font-size: {{ $paperSize === '58mm' ? '10px' : '11px' }};
        }

        .total-row {
            font-size: {{ $paperSize === '58mm' ? '12px' : '13px' }};
            font-weight: 700;
            margin: 3px 0;
        }

        .footer {
            margin-top: 8px;
            text-align: center;
            font-size: {{ $paperSize === '58mm' ? '10px' : '11px' }};
            word-wrap: break-word;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .toolbar {
                display: none !important;
            }

            .receipt {
                width: {{ $paperSize }};
                margin: 0;
                box-shadow: none;
                padding: {{ $paperSize === '58mm' ? '2mm 2.5mm' : '3mm 3.5mm' }};
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div class="toolbar-group">
            <a href="{{ route('transactions.receipt', ['transaction' => $transaction, 'size' => '58mm']) }}"
                class="btn {{ $paperSize === '58mm' ? 'btn-active' : '' }}">58 mm</a>
            <a href="{{ route('transactions.receipt', ['transaction' => $transaction, 'size' => '80mm']) }}"
                class="btn {{ $paperSize === '80mm' ? 'btn-active' : '' }}">80 mm</a>
        </div>
        <div class="toolbar-group">
            <button type="button" onclick="window.print()" class="btn btn-primary">Cetak Nota</button>
            <a href="{{ route('transactions.index') }}" class="btn">Kembali</a>
        </div>
    </div>

    <div class="receipt">
        <div class="center">
            <p class="store-name">{{ $setting->store_name }}</p>
            @if ($setting->store_address)
                <p class="store-meta">{{ $setting->store_address }}</p>
            @endif
            @if ($setting->store_phone)
                <p class="store-meta">Telp: {{ $setting->store_phone }}</p>
            @endif
        </div>

        <div class="divider"></div>

        <div class="row">
            <span>No. Nota</span>
            <span class="bold">{{ $transaction->invoice_number }}</span>
        </div>
        <div class="row">
            <span>Tanggal</span>
            <span>{{ $transaction->transacted_at?->format('d/m/Y H:i') }}</span>
        </div>
        <div class="row">
            <span>Kasir</span>
            <span>{{ $transaction->user?->name ?? 'Admin' }}</span>
        </div>
        <div class="row">
            <span>Pelanggan</span>
            <span>{{ $transaction->customer_name ?: 'Pelanggan Umum' }}</span>
        </div>

        <div class="divider"></div>

        @foreach ($transaction->items as $item)
            <div class="item-block">
                <div class="item-name">{{ $item->product_name }}</div>
                <div class="item-calc">
                    <span>{{ \App\Models\Product::formatQty($item->quantity) }} {{ $item->unit }} x {{ number_format((float) $item->unit_price, 0, ',', '.') }}</span>
                    <span class="bold">{{ number_format((float) $item->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
        @endforeach

        <div class="divider"></div>

        <div class="row total-row">
            <span>TOTAL</span>
            <span>Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="row">
            <span>Bayar ({{ strtoupper($transaction->payment_method) }})</span>
            <span>Rp {{ number_format((float) $transaction->paid_amount, 0, ',', '.') }}</span>
        </div>
        <div class="row bold">
            <span>Kembalian</span>
            <span>Rp {{ number_format((float) $transaction->change_amount, 0, ',', '.') }}</span>
        </div>

        <div class="divider"></div>

        <div class="footer">
            {{ $setting->receipt_footer ?: 'Terima kasih telah berbelanja!' }}
        </div>
    </div>

    @if ($autoPrint)
        <script>
            window.addEventListener('load', () => {
                window.print();
            });
        </script>
    @endif
</body>
</html>
