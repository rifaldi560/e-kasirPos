@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-center min-vh-100">
    <div class="col-md-4">
        <div class="text-center mb-4">
            <h2 class="text-primary fw-bold">Caffe SMKN 21</h2>

        </div>
        <div class="card shadow-lg border-0">
            <div class="card-body p-5">
                <h4 class="card-title text-center mb-4">Welcome Back</h4>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required placeholder="Enter your email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required placeholder="Enter your password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Sign In</button>
                    </div>
                </form>
                <div class="text-center mt-3">
                    <a href="{{ route('register') }}" class="text-decoration-none">Don't have an account? Register</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
