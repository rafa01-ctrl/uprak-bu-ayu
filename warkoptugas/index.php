<?php require_once 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warkop Kita - Ngopi Asik</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Header hijau (sudah benar) */
        header {
            background-color: #4CAF50;
            padding: 15px 0;
        }
        
        header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        header h1 a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 24px;
        }
        
        header nav ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        header nav ul li {
            margin-left: 20px;
        }
        
        header nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        header nav ul li a:hover,
        header nav ul li a.active {
            color: #e8f5e9;
        }

        /* --- PERBAIKAN UNTUK GAMBAR DAN GRID DI SINI --- */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); /* Grid responsif */
            gap: 25px; /* Jarak antar kartu */
        }

        .product-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: white;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }

        .product-card img {
            width: 100%;
            height: auto;
            /* Gunakan aspect-ratio untuk gambar yang konsisten */
            aspect-ratio: 4 / 3; /* Rasio 4:3 yang umum untuk gambar makanan */
            object-fit: cover; /* Memotong gambar agar pas tanpa distorsi */
            display: block;
        }

        .product-card h3 {
            padding: 15px 15px 5px 15px;
            margin: 0;
            font-size: 18px;
            color: #050505ff;
        }

        .product-card p {
            padding: 0 15px 15px 15px;
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            color: #0c0c0cff; /* Warna hijau untuk harga */
        }
    </style>
</head>
<body>
    <!-- Header, Main, dan Footer tetap sama seperti sebelumnya -->
    <header>
        <div class="container">
            <h1><a href="index.php">Warkop Kita</a></h1>
            <nav>
                <ul>
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="menu.php">Menu</a></li>
                    <li><a href="contact.php">Kontak</a></li>
                    <li><a href="admin/index.php">Admin</a></li>
                    <li><a href="pesan.php">Pesanan</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <h2>Selamat Datang di Warkop Kita</h2>
                <p>Tempat ngopi paling asik di kota. Nikmati berbagai pilihan kopi dan makanan lezat dengan suasana yang nyaman.</p>
                <a href="menu.php" class="cta-button">Lihat Menu</a>
            </div>
        </section>

        <section class="featured-products">
            <div class="container">
                <h2>Menu Favorit</h2>
                <div class="product-grid">
                    <?php
                    // Query untuk mengambil 4 menu secara acak
                    $sql = "SELECT * FROM menu ORDER BY RAND() LIMIT 4";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo '<div class="product-card">';
                            echo '<img src="assets/images/' . htmlspecialchars($row["gambar"]) . '" alt="' . htmlspecialchars($row["nama_menu"]) . '">';
                            echo '<h3>' . htmlspecialchars($row["nama_menu"]) . '</h3>';
                            echo '<p>Rp ' . number_format($row["harga"], 0, ',', '.') . '</p>';
                            echo '</div>';
                        }
                    } else {
                        echo "Belum ada menu.";
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Warkop Kita. Hak Cipta Dilindungi.</p>
        </div>
    </footer>
</body>
</html>