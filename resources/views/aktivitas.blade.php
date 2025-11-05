@extends('layouts.app')
@section('content')
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; padding: 0 20px;">
    @include('layouts.header')
    <div class="container mt-5" style="max-width: 960px; margin: 0 auto; padding: 20px;">
        <h1 class="mb-4" style="font-size: 36px; font-weight: bold; color: #333; text-align: center;">AKTIVITAS SAYA</h1>

        <div style="background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
            <ul style="list-style-type: disc; padding-left: 20px; font-size: 18px; line-height: 1.6;">
                <li>Mempelajari berbagai bahasa pemrograman seperti Python, JavaScript, dan PHP.</li>
                <li>Mengembangkan proyek-proyek web menggunakan framework seperti Laravel dan React.</li>
                <li>Berpartisipasi dalam komunitas coding dan hackathon untuk meningkatkan keterampilan teknis.</li>
                <li>Membaca buku dan artikel tentang teknologi terbaru dan tren di industri IT.</li>
                <li>Mengikuti kursus online untuk memperdalam pengetahuan di bidang pengembangan perangkat lunak.</li>
            </ul>
        </div>
    </div>
    @include('layouts.footer')
</body>
@endsection
