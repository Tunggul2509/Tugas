<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; padding: 0 20px;">
    @include('layouts.header')
    <div class="container" style="max-width: 600px; margin: 0 auto; padding: 20px; background-color: white; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
        <h2 style="text-align: center; margin-bottom: 20px;">Edit Aktivitas</h2>
        <form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 15px;">
                <label for="nama_aktivitas" style="display: block; margin-bottom: 5px;">Nama Aktivitas:</label>
                <input type="text" id="nama_aktivitas" name="nama_aktivitas" value="{{ $aktivitas->nama_aktivitas }}" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label for="deskripsi" style="display: block; margin-bottom: 5px;">Deskripsi:</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">{{ $aktivitas->deskripsi }}</textarea>
            </div>
            <div style="margin-bottom: 15px;">
                <label for="tanggal" style="display: block; margin-bottom: 5px;">Tanggal:</label>
                <input type="date" id="tanggal" name="tanggal" value="{{ $aktivitas->tanggal}}" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label for="status" style="display: block; margin-bottom: 5px;">Status:</label>
                <select id="status" name="status" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="0" {{ $aktivitas->status == 0 ? 'selected' : '' }}>Belum Selesai</option>
                    <option value="1" {{ $aktivitas->status == 1 ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <button type="submit" style="background-color: #4385ca; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer;">Update</button>
            