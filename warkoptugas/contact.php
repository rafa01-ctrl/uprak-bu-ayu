<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Warkop Kita</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Mengubah warna header menjadi hijau */
        header {
            background-color: #4CAF50; /* Warna hijau yang konsisten */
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
            transition: color 0.3s ease;
        }
        
        header nav ul li a:hover,
        header nav ul li a.active {
            color: #e8f5e9; /* Warna hijau muda untuk hover dan active */
        }

        /* Styling tambahan untuk halaman kontak */
        main.container {
            margin-top: 2rem;
        }

        h2, h3 {
            color: #333;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .contact-info {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 5px solid #4CAF50;
        }

        .contact-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Agar padding tidak mempengaruhi lebar total */
            font-family: inherit;
        }

        .cta-button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .cta-button:hover {
            background-color: #45a049; /* Warna hijau lebih tua saat hover */
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">Warkop Kita</a></h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="menu.php">Menu</a></li>
                    <li><a href="contact.php" class="active">Kontak</a></li>
                    <li><a href="admin/index.php">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Hubungi Kami</h2>
        <div class="contact-info">
            <p><strong>Alamat:</strong> Jl. Ngopi Asik, Kota Kode, Indonesia</p>
            <p><strong>Telepon:</strong> +62 896-6564-0297(ADMIN)</p>
            <p><strong>Email:</strong> info@warkopkita.com</p>
            <p><strong>Jam Buka:</strong> Senin - Minggu, 08:00 - 23:00</p>
        </div>
        
        <div class="contact-form">
            <h3>Kirim Pesan</h3>
            <form id="contactForm" onsubmit="sendToWhatsApp(event)">
                <label for="name">Nama:</label>
                <input type="text" id="name" name="name" required>
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                
                <label for="message">Pesan:</label>
                <textarea id="message" name="message" rows="5" required></textarea>
                
                <button type="submit" class="cta-button">Kirim via WhatsApp</button>
            </form>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Warkop Kita. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <script>
        function sendToWhatsApp(event) {
            event.preventDefault(); 

            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const message = document.getElementById('message').value;

            // --- GANTI DENGAN NOMOR WHATSAPP ANDA ---
            const adminPhoneNumber = '6289665640297'; 
            // -----------------------------------------

            const textMessage = `Halo Admin Warkop Kita, saya *${name}* (Email: ${email}).%0A%0APesan:%0A${message}`;

            const whatsappURL = `https://wa.me/${adminPhoneNumber}?text=${textMessage}`;

            window.open(whatsappURL, '_blank');
        }
    </script>
</body>
</html>