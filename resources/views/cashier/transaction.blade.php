@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Transaksi Berhasil Diselesaikan!</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <h6>Ringkasan Transaksi</h6>
                        <p><strong>Nomor Transaksi:</strong> {{ $transaction->transaction_number }}</p>
                        <p><strong>Tanggal/Waktu:</strong> {{ $transaction->created_at->format('Y-m-d H:i:s') }}</p>
                        <p><strong>Kasir:</strong> {{ $transaction->user->name }}</p>
                        <p><strong>Metode Pembayaran:</strong>
                            @if($transaction->payment_method === 'cash')
                                <span class="badge bg-success">Tunai</span>
                            @elseif($transaction->payment_method === 'qris')
                                <span class="badge bg-primary">QRIS</span>
                            @elseif($transaction->payment_method === 'dana')
                                <span class="badge bg-info">Dana</span>
                            @elseif($transaction->payment_method === 'gopay')
                                <span class="badge bg-success">GoPay</span>
                            @elseif($transaction->payment_method === 'debit')
                                <span class="badge bg-warning text-dark">Kartu Debit</span>
                            @endif
                        </p>
                    </div>

                    <h6>Barang yang Dibeli:</h6>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th>Harga Satuan</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaction->transactionItems as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <th colspan="3" class="text-end">Total Jumlah:</th>
                                    <th>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</th>
                                </tr>
                                @if($transaction->payment_method === 'cash')
                                <tr>
                                    <th colspan="3" class="text-end">Uang Diterima:</th>
                                    <th>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</th>
                                </tr>
                                <tr class="table-success">
                                    <th colspan="3" class="text-end">Kembalian:</th>
                                    <th>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</th>
                                </tr>
                                @else
                                <tr class="table-info">
                                    <th colspan="3" class="text-end">Status Pembayaran:</th>
                                    <th><span class="badge bg-success">Dibayar via {{ ucfirst($transaction->payment_method) }}</span></th>
                                </tr>
                                @endif
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('cashier.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke POS
                        </a>
                        <a href="{{ route('cashier.transaction.print', $transaction) }}" class="btn btn-primary" target="_blank">
                            <i class="fas fa-print"></i> Cetak Invoice
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
