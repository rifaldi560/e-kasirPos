@extends('layouts.app')

@section('content')
<div class="text-center mb-4">
    <h1>Detail Transaksi</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Transaction Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th>Transaction Number:</th>
                        <td>{{ $transaction->transaction_number }}</td>
                    </tr>
                    <tr>
                        <th>Date/Time:</th>
                        <td>{{ $transaction->created_at->format('Y-m-d H:i:s') }}</td>
                    </tr>
                    <tr>
                        <th>Cashier:</th>
                        <td>{{ $transaction->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge bg-{{ $transaction->status === 'completed' ? 'success' : 'warning' }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Payment Summary</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th>Total Amount:</th>
                        <td>Rp {{ number_format(round($transaction->total_amount), 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Paid Amount:</th>
                        <td>Rp {{ number_format(round($transaction->paid_amount), 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Change:</th>
                        <td>Rp {{ number_format(round($transaction->change_amount), 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h5>Items Purchased</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Kode Produk</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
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
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total:</th>
                        <th>Rp {{ number_format(round($transaction->total_amount), 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        {{-- <div class="text-start mb-3">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
            </a>
        </div> --}}
        <div class="text-start mb-3">
            <a href="{{ route('admin.transactions') }}" class="btn btn-secondary">Kembali ke Transaksi</a>
        </div>
    </div>
</div>
@endsection
