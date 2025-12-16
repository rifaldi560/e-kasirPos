<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Coffe SMKN 21')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></style>
    <style>
        body {
            background: #F3F4F6;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #111827;
        }
        .navbar {
            background: #FFFFFF !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            background: #FFFFFF;
        }
        .btn-primary {
            background: #2563EB;
            border: none;
            border-radius: 25px;
            box-shadow: 0 4px 15px rgba(37,99,235,0.3);
            transition: all 0.3s ease;
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37,99,235,0.4);
            background: #1d4ed8;
        }
        .btn-secondary {
            background: #374151;
            border: none;
            border-radius: 25px;
            box-shadow: 0 4px 15px rgba(55,65,81,0.3);
            transition: all 0.3s ease;
            color: white;
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(55,65,81,0.4);
            background: #1f2937;
        }
        .btn-success {
            background: #059669;
            border: none;
            border-radius: 25px;
            box-shadow: 0 4px 15px rgba(5,150,105,0.3);
            transition: all 0.3s ease;
            color: white;
        }
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(5,150,105,0.4);
            background: #047857;
        }
        .btn-danger {
            background: #DC2626;
            border: none;
            border-radius: 25px;
            box-shadow: 0 4px 15px rgba(220,38,38,0.3);
            transition: all 0.3s ease;
            color: white;
        }
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220,38,38,0.4);
            background: #b91c1c;
        }
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            border-bottom: none;
            border-radius: 15px 15px 0 0 !important;
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #ddd;
            transition: border-color 0.3s ease;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
        }
        h1, h5 {
            color: #333;
            font-weight: 600;
        }
        .text-primary {
            color: #007bff !important;
        }
        .btn-circle {
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm" style="border-bottom: none;">
        <div class="container">
            <a class="navbar-brand" href="#" style="font-weight: bold; font-size: 1.5rem; background: linear-gradient(45deg, #A8B5A0, #7A8F6F); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
              ☕ Caffe SMKN 21
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    @if(auth()->check())
                        <span class="navbar-text me-3">Selamat datang, {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-dark btn-sm">Keluar</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    @yield('scripts')

    <script>
        function confirmDelete(event, message, form) {
            event.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
</body>
</html>
