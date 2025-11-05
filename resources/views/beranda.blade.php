<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; padding: 0 20px;">
    @include('layouts.header')

    <div class="container mt-5 text-center" style="max-width: 960px; margin: 0 auto;">
        <h1 class="mb-4" style="font-size: 36px; font-weight: bold; color: #333;">BERANDA</h1>
        <p style="font-size: 18px; color: #666;">MY PORTOFOLIO</p>

        <!-- Profil dengan Gambar dan Caption -->
        <figure style="display: block; margin: 40px auto 20px; text-align: center;">
            <img src="{{ asset('images/profile.png') }}" alt="Profile Photo" width="200" height="200"
                style="border: 5px solid white; box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                border-radius: 50%; width: 200px; height: 200px; object-fit: cover; transition: transform 0.3s ease;">
            <figcaption style="font-size: 18px; font-weight: bold; margin-top: 10px; color: #333;">Foto Profil</figcaption>
        </figure>

        <!-- Penjelasan Singkat / Deskripsi -->
        <div style="margin-top: 20px;">
            <p style="font-size: 16px; color: #555; line-height: 1.6;">
                Selamat datang di portofolio saya! Di sini Anda bisa melihat lebih banyak tentang saya,
                proyek yang telah saya kerjakan, serta berbagai aktivitas yang saya lakukan. Terima kasih telah berkunjung!
            </p>
        </div>
    </div>

    @include('layouts.footer')
</body>
