<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; padding: 0 20px;">
    @include('layouts.header')

    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 20px; background-color: white; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
        <h2 style="text-align: center; margin-bottom: 20px;">Aktivitas Saya</h2>
        <a href="{{route('aktivitas.create')}}"class="btn btn-primary mb-3"> Tambah aktivitas </a>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #4385ca; color: white;">
                    <th style="padding: 10px; border: 1px solid #ddd;">Nama Aktivitas</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Deskripsi</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Tanggal</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Status</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;">{{ $item->nama_aktivitas }}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">{{ $item->deskripsi }}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">{{ date('d-m-Y', strtotime($item->tanggal))}}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">
                        @if($item->status)
                            Selesai
                        @else
                            Belum Selesai
                        @endif
                    </td>
                    <td style="padding: 10px; border: 1px solid #ddd;">
                        <a href="{{ route('aktivitas.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus aktivitas ini?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @include('layouts.footer')
</body>
