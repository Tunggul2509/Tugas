<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User: {{ $user->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #333;
        }
        /* Sidebar Styles (dikutip dari kode Anda sebelumnya) */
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
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <p class="text-muted small fw-bold mt-2 mb-1 px-3">Menu Admin</p>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.user.index') }}" class="active">Manajemen User</a>
        <a href="{{ url('/admin/activities') }}">Aktivitas</a>
        <a href="{{ url('/admin/data') }}">Kelola Data</a>
        <a href="{{ url('/admin/settings') }}">Pengaturan</a>

        <hr class="mx-3 my-2">
        <a href="{{ route('admin.logout') }}" class="text-danger fw-bold"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           <i class="bi bi-box-arrow-right"></i> Logout
        </a>

        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>

    <div class="main-content">
        <h1 class="mb-4 fw-bold text-primary">Edit User: {{ $user->name }}</h1>
        <p class="text-secondary">Ubah detail pengguna. Kosongkan kolom password jika tidak ingin diubah.</p>

        <div class="card shadow-sm mt-4">
            <div class="card-body p-4">

                <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT') <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Alamat Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Password (Kosongkan jika tidak diubah)</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-bold">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Status Akun</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_admin" id="is_admin_user" value="0" {{ old('is_admin', $user->is_admin) == 0 ? 'checked' : '' }} required>
                            <label class="form-check-label" for="is_admin_user">
                                User Biasa
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_admin" id="is_admin_admin" value="1" {{ old('is_admin', $user->is_admin) == 1 ? 'checked' : '' }} required>
                            <label class="form-check-label" for="is_admin_admin">
                                Administrator (Akses Penuh)
                            </label>
                        </div>
                        @error('is_admin')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Batal & Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload"></i> Update User
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
