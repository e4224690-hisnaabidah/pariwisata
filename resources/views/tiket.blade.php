<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Tiket Wisata</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8cdda 0%, #1d2b64 100%);
            color: #333;
            text-align: center;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            padding-top: 120px; /* posisi konten agak ke bawah */
        }

        .card {
            background: #fff;
            display: inline-block;
            padding: 40px 60px;
            border-radius: 25px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            animation: fadeIn 1.5s ease;
            position: relative;
            overflow: hidden;
            margin-top: 40px; /* tambahan jarak atas */
        }

        .card::before {
            content: "";
            position: absolute;
            width: 100px;
            height: 100px;
            top: -40px;
            right: -40px;
            background: radial-gradient(circle, #e91e63 20%, transparent 70%);
            opacity: 0.4;
        }

        h2 {
            color: #e91e63;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        img {
            width: 360px;
            height: 240px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 18px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.4);
            transition: transform 0.4s ease;
        }

        img:hover {
            transform: scale(1.05);
        }

        p {
            font-size: 18px;
            margin: 8px 0;
        }

        .harga {
            color: #009688;
            font-weight: bold;
            font-size: 22px;
        }

        a {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 25px;
            background: #e91e63;
            color: #fff;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        a:hover {
            transform: scale(1.05);
            background: #ad1457;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>💖 Informasi Tiket Wisata 💖</h2>

        @php
            $gambar = match(strtolower($tempat)) {
                'papuma' => asset('images/Papuma.jpg'),
                'watuulo' => asset('images/watu-ulo.jpeg'),
                'pancerpuger' => asset('images/pantai-pancer.jpg'),
                default => 'https://cdn-icons-png.flaticon.com/512/201/201623.png'
            };
        @endphp

        <img src="{{ $gambar }}" alt="Gambar {{ ucfirst($tempat) }}">

        <p><b>Tempat Wisata:</b> {{ ucfirst($tempat) }}</p>
        <p><b>Harga Tiket:</b> <span class="harga">Rp {{ number_format($harga, 0, ',', '.') }}</span></p>

        <a href="/">⬅️ Kembali ke Halaman Utama</a>
    </div>
</body>
</html>
g