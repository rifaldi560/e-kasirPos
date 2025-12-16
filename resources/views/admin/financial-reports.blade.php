@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
    </a>
</div>

<h1>Laporan Keuangan</h1>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.financial-reports') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="date_from" class="form-label">Date From</label>
                        <input type="date" class="form-control" id="date_from" name="date_from" value="{{ $dateFrom }}">
                    </div>
                    <div class="col-md-4">
                        <label for="date_to" class="form-label">Date To</label>
                        <input type="date" class="form-control" id="date_to" name="date_to" value="{{ $dateTo }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary d-block">Generate Report</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Revenue Summary ({{ $dateFrom }} to {{ $dateTo }})</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h3 class="text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                        <p class="text-muted">Total Revenue</p>
                    </div>
                    <div class="col-md-6">
                        <h4>Payment Method Breakdown</h4>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Payment Method</th>
                                        <th>Transactions</th>
                                        <th>Revenue</th>
                                        <th>Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(['cash', 'qris', 'dana', 'gopay', 'debit'] as $method)
                                        <tr>
                                            <td>
                                                @if($method === 'cash')
                                                    <span class="badge bg-success">{{ ucfirst($method) }}</span>
                                                @elseif($method === 'qris')
                                                    <span class="badge bg-primary">{{ ucfirst($method) }}</span>
                                                @elseif($method === 'dana')
                                                    <span class="badge bg-info">{{ ucfirst($method) }}</span>
                                                @elseif($method === 'gopay')
                                                    <span class="badge bg-success">{{ ucfirst($method) }}</span>
                                                @elseif($method === 'debit')
                                                    <span class="badge bg-warning text-dark">{{ ucfirst($method) }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $revenueByPaymentMethod[$method]->count ?? 0 }}</td>
                                            <td>Rp {{ number_format($revenueByPaymentMethod[$method]->total ?? 0, 0, ',', '.') }}</td>
                                            <td>{{ $totalRevenue > 0 ? round((($revenueByPaymentMethod[$method]->total ?? 0) / $totalRevenue) * 100, 1) : 0 }}%</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Top Selling Products</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity Sold</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->total_quantity }}</td>
                                    <td>Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No sales data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Cashier Performance</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Cashier</th>
                                <th>Transactions</th>
                                <th>Total Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cashierPerformance as $performance)
                                <tr>
                                    <td>{{ $performance['cashier'] }}</td>
                                    <td>{{ $performance['transaction_count'] }}</td>
                                    <td>Rp {{ number_format($performance['total_revenue'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No cashier data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
