<!DOCTYPE html>
<html lang="en"></html>
<head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; padding: 0 20px;">
    @include('layouts.header')
    <div class="container" style="max-width: 600px; margin: 0 auto; padding: 20px; background-color: white; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
        <h2 style="text-align: center; margin-bottom: 20px;">Detail Aktivitas</h2>
        <div style="margin-bottom: 15px;">
            <strong>Nama Aktivitas:</strong>
            <p>{{ $aktivitas->nama_aktivitas }}</p>
        </div>
        <div style="margin-bottom: 15px;">
            <strong>Deskripsi:</strong>
            <p>{{ $aktivitas->deskripsi }}</p>
        </div>
        <div style="margin-bottom: 15px;">
            <strong>Tanggal:</strong>
            <p>{{ $aktivitas->tanggal->format('d-m-Y') }}</p>
        </div>
        <div style="margin-bottom: 15px;">
            <strong>Status:</strong>
            <p>
                @if($aktivitas->status)
                    Selesai
                @else
                    Belum Selesai
                @endif
            </p>
        </div>
        <a href="{{ url('/aktivitas') }}" style="display: inline-block; margin-top: 10px; background-color: #4385ca; color: white; padding: 10px 15px; border: none; border-radius: 4px; text-decoration: none;">Kembali ke Daftar Aktivitas</a>
    </div>
    @include('layouts.footer')
</body>
