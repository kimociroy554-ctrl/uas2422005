<?php
include 'koneksi.php';
if (isset($_POST['submit'])) {
    $n = mysqli_real_escape_string($conn, $_POST['nama']);
    $telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $id = $_POST['id_lapangan'];
    $t = $_POST['tanggal'];
    $j = $_POST['jam'];
    $d = $_POST['durasi'];

    $query = "INSERT INTO penyewaan (nama_penyewa, no_telp, id_lapangan, tanggal_main, jam_mulai, durasi) 
              VALUES ('$n', '$telp', '$id', '$t', '$j', '$d')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>