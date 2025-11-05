<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #333;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #e0e0e0;
            padding-top: 20px;
            position: fixed;
            width: 240px;
        }

        .sidebar h2 {
            text-align: center;
            color: #0d6efd;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #333;
            padding: 12px 20px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
            border-radius: 8px;
            margin: 4px 12px;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: #0d6efd;
            color: white;
        }

        /* Main content */
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .card h5 {
            color: #0d6efd;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 15px 0;
            color: #777;
            margin-top: 40px;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="{{ url('/admin/dashboard') }}" class="active">Dashboard</a>
        <a href="{{ url('/admin/users') }}">Kelola User</a>
        <a href="{{ url('/admin/data') }}">Kelola Data</a>
        <a href="{{ url('/admin/settings') }}">Pengaturan</a>
        <a href="{{ url('/logout') }}">Logout</a>
        <a href="#" class="text-danger fw-bold"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
   <i class="bi bi-box-arrow-right"></i> Logout
</a>

<form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
    @csrf
</form>

    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1 class="mb-4 fw-bold text-primary">Dashboard Admin</h1>
        <p class="text-secondary">Selamat datang di halaman utama admin. Gunakan panel ini untuk mengatur pengguna dan mengelola data aplikasi.</p>

        <div class="row mt-4">
            <!-- Card 1 -->
            <div class="col-md-4 mb-4">
                <div class="card p-4 text-center">
                    <h5>Jumlah User</h5>
                    <p class="fs-2 fw-bold text-dark">124</p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-4 mb-4">
                <div class="card p-4 text-center">
                    <h5>Data Tersimpan</h5>
                    <p class="fs-2 fw-bold text-dark">56</p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-4 mb-4">
                <div class="card p-4 text-center">
                    <h5>Admin Aktif</h5>
                    <p class="fs-2 fw-bold text-dark">1</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
