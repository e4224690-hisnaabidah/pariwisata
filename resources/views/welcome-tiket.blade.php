<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Tiket Wisata</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fbd3e9 0%, #bb377d 100%);
            color: #fff;
            text-align: center;
            height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            justify-content: center; /* posisi di tengah */
            align-items: center;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 15px;
            animation: fadeInDown 1.5s ease;
        }

        p {
            animation: fadeIn 2s ease;
            font-size: 16px;
            margin-bottom: 30px;
        }

        a {
            display: block;
            background: #fff;
            color: #bb377d;
            text-decoration: none;
            margin: 12px auto;
            width: 260px;
            padding: 12px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(255,255,255,0.3);
            animation: ticketPop 1s ease-in-out infinite alternate;
        }

        a:hover {
            background: #ffe0f0;
            transform: scale(1.05);
        }

        footer {
            position: absolute;
            bottom: 15px;
            font-size: 14px;
            color: #ffe6f3;
            animation: fadeInUp 2s ease;
        }

        /* --- ANIMASI --- */
        @keyframes ticketPop {
            from { transform: translateY(0); }
            to { transform: translateY(-5px); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div>
        <h1>🌸 Selamat Datang di Sistem Tiket Wisata 🌸</h1>
        <p>Silakan pilih destinasi wisata untuk melihat detail dan harga tiket:</p>

        <a href="/tiket/Papuma/20000">🏖️ Pesan Tiket Papuma</a>
        <a href="/tiket/WatuUlo/15000">🌊 Pesan Tiket Watu Ulo</a>
        <a href="/tiket/PancerPuger/10000">🏝️ Pesan Tiket Pancer Puger</a>
    </div>

    <footer>💗 Project by Hisna Abidah 💗</footer>
</body>
</html>
