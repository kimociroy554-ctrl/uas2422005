<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Guard Arena | Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #FF6B00; --dark: #121212; --card: #1e1e1e; }
        body { background: var(--dark); color: white; font-family: 'Poppins'; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; }
        .top-nav { float: right; display: flex; gap: 20px; align-items: center; margin-bottom: 20px; }
        .nav-link { color: var(--primary); text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .logout { color: #ff4444; text-decoration: none; font-weight: bold; font-size: 0.9rem; }
        header { text-align: center; clear: both; margin-bottom: 30px; }
        h1 { font-family: 'Bebas Neue'; font-size: 4.5rem; color: var(--primary); margin: 0; }
        .card { background: var(--card); padding: 25px; border-radius: 15px; margin-bottom: 20px; border-left: 5px solid var(--primary); }
        .booking-form { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        input, select, button { padding: 12px; border-radius: 8px; border: 1px solid #444; background: #2d2d2d; color: white; }
        button { grid-column: span 2; background: var(--primary); font-family: 'Bebas Neue'; font-size: 1.5rem; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: var(--primary); padding: 12px; border-bottom: 2px solid var(--primary); }
        td { padding: 12px; border-bottom: 1px solid #333; font-size: 0.9rem; }
        .status-badge { background: #28a745; padding: 4px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-nav">
            <a href="https://wa.me/6281234567890" target="_blank" class="nav-link"><i class="fab fa-whatsapp"></i> CONTACT ADMIN</a>
            <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> LOGOUT</a>
        </div>
        <header>
            <h1>GUARD ARENA</h1>
            <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
        </header>

        <div class="card">
            <h3><i class="fas fa-basketball-ball"></i> Booking Court</h3>
            <form action="proses_sewa.php" method="POST" class="booking-form">
                <input type="text" name="nama" placeholder="Nama Penyewa" required>
                <input type="text" name="no_telp" placeholder="Nomor Telepon/WA" required>
                <select name="id_lapangan">
                    <?php
                    $lps = mysqli_query($conn, "SELECT * FROM lapangan");
                    while($l = mysqli_fetch_assoc($lps)) echo "<option value='{$l['id_lapangan']}'>{$l['nama_lapangan']} - Rp".number_format($l['harga_per_jam'])."</option>";
                    ?>
                </select>
                <input type="date" name="tanggal" required>
                <input type="time" name="jam" required>
                <input type="number" name="durasi" placeholder="Durasi (Jam)" min="1" required>
                <button type="submit" name="submit">BOOK NOW</button>
            </form>
        </div>

        <div class="card">
            <h3><i class="fas fa-list"></i> Schedule</h3>
            <table>
                <thead><tr><th>Pemain</th><th>Lapangan</th><th>Waktu</th><th>Durasi</th><th>Status</th></tr></thead>
                <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT penyewaan.*, lapangan.nama_lapangan FROM penyewaan JOIN lapangan ON penyewaan.id_lapangan = lapangan.id_lapangan ORDER BY id_sewa DESC");
                while($d = mysqli_fetch_assoc($res)) {
                    echo "<tr>
                        <td><strong>".htmlspecialchars($d['nama_penyewa'])."</strong><br><small style='color:var(--primary)'>".$d['no_telp']."</small></td>
                        <td>".$d['nama_lapangan']."</td>
                        <td>".$d['tanggal_main']." | ".$d['jam_mulai']."</td>
                        <td>".$d['durasi']." Jam</td>
                        <td><span class='status-badge'>CONFIRMED</span></td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>