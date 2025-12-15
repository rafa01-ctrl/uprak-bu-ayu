<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Warkop Kita</title>
    <link rel="stylesheet" href="assets/css/contact.css">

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