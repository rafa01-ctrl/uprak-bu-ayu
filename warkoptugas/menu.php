<?php require_once 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Warkop Kita</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Header hijau (sudah benar) */
        header {
            background-color: #4CAF50;
            padding: 15px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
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
            padding: 5px 10px;
            border-radius: 4px;
        }
        
        header nav ul li a:hover,
        header nav ul li a.active {
            background-color: #4CAF50;;
        }
        
        /* --- PERBAIKAN UNTUK GAMBAR DAN GRID DI SINI --- */
        .menu-category {
            color: #4CAF50;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 5px;
            margin-top: 30px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); /* Lebar minimum sedikit lebih besar */
            gap: 25px;
            margin-top: 20px;
        }
        
        .menu-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(5, 5, 5, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #fff;
            display: flex;
            flex-direction: column; /* Menata konten secara vertikal */
        }
        
        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        
        .menu-item img {
            width: 100%;
            height: auto;
            aspect-ratio: 16 / 9; /* Rasio yang lebih lebar untuk detail menu */
            object-fit: cover;
            display: block;
        }
        
        .menu-details {
            padding: 15px;
            flex-grow: 1; /* Memastikan detail memenuhi sisa ruang */
            display: flex;
            flex-direction: column;
        }

        .menu-details h4 {
            margin: 0 0 10px 0;
            font-size: 18px;
            color: #0f0e0eff;
        }
        
        .menu-details p {
            margin: 0 0 15px 0;
            font-size: 14px;
            color: #080303ff;
            flex-grow: 1; /* Mendorong harga ke bawah */
        }
        
        .harga {
            font-weight: bold;
            color: #4CAF50;
            font-size: 18px;
            margin-top: auto; /* Menempatkan harga di bagian paling bawah */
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
                    <li><a href="index.php">Home</a></li>
                    <li><a href="menu.php" class="active">Menu</a></li>
                    <li><a href="contact.php">Kontak</a></li>
                    <li><a href="admin/index.php">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Daftar Menu Lengkap</h2>
        <div class="menu-list">
            <?php
            $sql = "SELECT * FROM menu ORDER BY kategori, nama_menu";
            $result = $conn->query($sql);
            $current_kategori = '';

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    if ($row['kategori'] != $current_kategori) {
                        if ($current_kategori != '') {
                            echo '</div>'; // Tutup div kategori sebelumnya
                        }
                        $current_kategori = $row['kategori'];
                        echo '<h3 class="menu-category">' . htmlspecialchars($current_kategori) . '</h3>';
                        echo '<div class="menu-grid">';
                    }
                    echo '<div class="menu-item">';
                    echo '<img src="assets/images/' . htmlspecialchars($row["gambar"]) . '" alt="' . htmlspecialchars($row["nama_menu"]) . '">';
                    echo '<div class="menu-details">';
                    echo '<h4>' . htmlspecialchars($row["nama_menu"]) . '</h4>';
                    echo '<p>' . htmlspecialchars($row["deskripsi"]) . '</p>';
                    echo '<span class="harga">Rp ' . number_format($row["harga"], 0, ',', '.') . '</span>';
                    echo '</div>';
                    echo '</div>';
                }
                echo '</div>'; // Tutup div kategori terakhir
            } else {
                echo "Menu belum tersedia.";
            }
            ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Warkop Kita. Hak Cipta Dilindungi.</p>
        </div>
    </footer>
</body>
</html>