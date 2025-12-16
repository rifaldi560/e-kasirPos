<!DOCTYPE html>
<html>
<head>
    <title>Invoice - {{ $transaction->transaction_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .details { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Invoice - Caffe SMKN 21</h1>
        <p>Nama Toko: Caffe SMKN 21</p>
    </div>

    <div class="details">
        <p><strong>Nomor Transaksi:</strong> {{ $transaction->transaction_number }}</p>
        <p><strong>Tanggal/Waktu:</strong> {{ $transaction->created_at->format('Y-m-d H:i:s') }}</p>
        <p><strong>Kasir:</strong> {{ $transaction->user->name }}</p>
        <p><strong>Metode Pembayaran:</strong> {{ ucfirst($transaction->payment_method) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Kode Produk</th>
                <th>Jml</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->transactionItems as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->product->sku }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format(round($item->unit_price), 0, ',', '.') }}</td>
                <td>Rp {{ number_format(round($item->subtotal), 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <p><strong>Total Jumlah:</strong> Rp {{ number_format(round($transaction->total_amount), 0, ',', '.') }}</p>
        @if($transaction->payment_method === 'cash')
        <p><strong>Jumlah Dibayar:</strong> Rp {{ number_format(round($transaction->paid_amount), 0, ',', '.') }}</p>
        <p><strong>Kembalian:</strong> Rp {{ number_format(round($transaction->change_amount), 0, ',', '.') }}</p>
        @else
        <p><strong>Status Pembayaran:</strong> Dibayar via {{ ucfirst($transaction->payment_method) }}</p>
        @endif
    </div>

    <div style="text-align: center; margin-top: 40px;">
        <p>Terima kasih atas pembelian Anda!</p>
    </div>
</body>
</html>
