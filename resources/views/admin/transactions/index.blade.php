@extends('layouts.app')

@section('content')
<div class="text-start mb-3">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
    </a>
</div>

{{-- <div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Riwayat Transaksi</h1>
    <a href="{{ route('admin.transactions.export', request()->query()) }}" class="btn btn-success">Export CSV</a>
</div> --}}

{{-- <div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.transactions') }}" class="row g-3">
            <div class="col-md-3">
                <label for="date_from" class="form-label">Date From</label>
                <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-3">
                <label for="date_to" class="form-label">Date To</label>
                <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3">
                <label for="user_id" class="form-label">Cashier</label>
                <select class="form-control" id="user_id" name="user_id">
                    <option value="">All Cashiers</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="min_amount" class="form-label">Min Amount</label>
                <input type="number" step="0.01" class="form-control" id="min_amount" name="min_amount" value="{{ request('min_amount') }}">
            </div>
            <div class="col-md-3">
                <label for="max_amount" class="form-label">Max Amount</label>
                <input type="number" step="0.01" class="form-control" id="max_amount" name="max_amount" value="{{ request('max_amount') }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Filter</button>
                <a href="{{ route('admin.transactions') }}" class="btn btn-secondary">Clear</a>
            </div>
        </form>
    </div>
</div> --}}

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Transaction #</th>
                        <th>Date/Time</th>
                        <th>User </th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->transaction_number }}</td>
                        <td>{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $transaction->user->name }}</td>
                        <td>Rp {{ number_format(round($transaction->total_amount), 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $transaction->status === 'completed' ? 'success' : 'warning' }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.transactions.show', $transaction) }}" class="btn btn-sm btn-info">View Details</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No transactions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- <div class="d-flex justify-content-center">
            {{ $transactions->appends(request()->query())->links() }}
        </div> --}}
    </div>
</div>
@endsection
