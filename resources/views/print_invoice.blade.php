<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $trx->invoice_number }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 20px;
            width: 80mm;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 16px;
            margin: 0 0 5px 0;
        }
        .header p {
            margin: 0;
            font-size: 12px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .info {
            margin-bottom: 15px;
        }
        .info p {
            margin: 2px 0;
            display: flex;
            justify-content: space-between;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            vertical-align: top;
            padding: 3px 0;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .item-name {
            display: block;
            margin-bottom: 2px;
        }
        .totals {
            margin-top: 10px;
        }
        .totals p {
            margin: 3px 0;
            display: flex;
            justify-content: space-between;
        }
        .totals .bold {
            font-weight: bold;
            font-size: 13px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
        }
        @media print {
            body {
                width: 100%;
                padding: 0;
                margin: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h1>STOKKITA</h1>
        <p>Sistem Manajemen Toko & Bengkel</p>
    </div>

    <div class="divider"></div>

    <div class="info">
        <p><span>No:</span> <span>{{ $trx->invoice_number }}</span></p>
        <p><span>Tgl:</span> <span>{{ $trx->created_at->format('d/m/Y H:i') }}</span></p>
        <p><span>Kasir:</span> <span>{{ $trx->cashier ?? '-' }}</span></p>
    </div>

    <div class="divider"></div>

    <table>
        @foreach($trx->items as $item)
        <tr>
            <td colspan="3">
                <span class="item-name">{{ $item->item_name }}</span>
            </td>
        </tr>
        <tr>
            <td>{{ $item->qty }} x</td>
            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="divider"></div>

    <div class="totals">
        <p><span>Subtotal:</span> <span>Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</span></p>
        @if($trx->discount > 0)
        <p><span>Diskon:</span> <span>- Rp {{ number_format($trx->discount, 0, ',', '.') }}</span></p>
        @endif
        <p class="bold"><span>Total:</span> <span>Rp {{ number_format($trx->total, 0, ',', '.') }}</span></p>
        <p><span>Tunai/Bayar ({{ ucfirst($trx->payment_method) }}):</span> <span>Rp {{ number_format($trx->paid_amount, 0, ',', '.') }}</span></p>
        <p><span>Kembali:</span> <span>Rp {{ number_format($trx->change_amount, 0, ',', '.') }}</span></p>
    </div>

    <div class="divider"></div>

    <div class="footer">
        <p>Terima Kasih</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
    </div>

</body>
</html>
