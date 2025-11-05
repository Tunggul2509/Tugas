<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Saya</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet"> <!-- Import Font Poppins -->
    <style>
        /* Reset style untuk margin dan padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Style umum body */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fafafa;
            color: #333;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 100vh;
        }

        /* Styling header */
        header {
            background: linear-gradient(135deg, #4CAF50, #66BB6A);
            padding: 40px 0;
            color: white;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            border-bottom: 3px solid #2c6e49;
        }

        /* Style untuk heading utama */
        h1 {
            font-size: 48px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        /* Styling navigasi */
        nav {
            background-color: #fff;
            padding: 10px 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            margin: 0;
            padding: 0;
        }

        nav ul li {
            margin: 0 20px;
        }

        /* Link menu navigasi */
        nav ul li a {
            text-decoration: none;
            font-size: 18px;
            color: #333;
            font-weight: 600;
            text-transform: uppercase;
            transition: color 0.3s ease, transform 0.3s ease, letter-spacing 0.3s ease;
        }

        /* Hover effect untuk link */
        nav ul li a:hover {
            color: #4385ca;
            transform: scale(1.1);
            letter-spacing: 1px;
        }

        /* Styling untuk item yang aktif */
        nav ul li.active a {
            color: #fff;
            background-color: #4CAF50;
            border-radius: 25px;
            padding: 10px 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Responsif untuk layar kecil */
        @media screen and (max-width: 768px) {
            nav ul {
                flex-direction: column;
            }

            nav ul li {
                margin: 15px 0;
            }

            h1 {
                font-size: 32px;
            }
        }

        /* Styling untuk footer */
        footer {
            background-color: #333;
            color: rgb(255, 255, 255);
            text-align: center;
            padding: 20px;
            margin-top: auto;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to My Portofolio</h1>
    </header>

    <nav>
        <ul>
            <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                <a href="{{ route('beranda') }}">Beranda</a>
            </li>
            <li class="{{ request()->routeIs('datadiri') ? 'active' : '' }}">
                <a href="{{ route('datadiri') }}">Data Diri</a>
            </li>
            <li class="{{ request()->routeIs('aktivitas') ? 'active' : '' }}">
                <a href="{{ route('aktivitas') }}">Aktivitas</a>
            </li>
            <li class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
                <a href="{{ route('kontak') }}">Kontak</a>
            </li>
        </ul>
    </nav>
    <!-- Konten Utama -->
    <main>
        <div class="container">
            <!-- Isi konten bisa ditambahkan di sini -->
        </div>
    </main>
</body>
</html>
