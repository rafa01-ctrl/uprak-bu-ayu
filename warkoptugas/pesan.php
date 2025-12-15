<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pemesanan - Warkop Kita</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        input[type="submit"] { background-color: #28a745; color: white; border: none; cursor: pointer; }
        input[type="submit"]:hover { background-color: #218838; }
    </style>
</head>
<body>

<div class="container">
    <h1>Form Pemesanan</h1>
    <p>Silakan isi form berikut untuk melakukan pemesanan.</p>
    
    <form action="proses_pesan.php" method="POST">
        <label for="nama">Nama Lengkap:</label>
        <input type="text" name="nama_pemesan" id="nama" required>

        <label for="meja">Nomor Meja:</label>
        <input type="text" name="no_meja" id="meja" required>

        <label for="pesanan">Pesanan Anda:</label>
        <textarea name="pesanan_detail" id="pesanan" rows="5" placeholder="Contoh: Nasi Goreng x1, Teh Manis x2, Pisang Goreng x1" required></textarea>

        <label for="total">Total Harga (perkiraan):</label>
        <input type="number" name="total_harga" id="total" placeholder="Contoh: 28000" required>

        <input type="submit" value="Pesan Sekarang">
    </form>
</div>

</body>
</html>