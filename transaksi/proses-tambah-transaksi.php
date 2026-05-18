<?php
include("../koneksi.php");

if(isset($_POST['submit'])) {
    $kodetransaksi = $_POST['kode_transaksi'];
    $kode = $_POST['kode-brg'];
    $nama_brg = $_POST['nama_brg'];
    $harga = $_POST['harga'];
    $jumlah= $_POST['jml-brg'];
    $total = $_POST['tot-hrg'];
    $tanggal = $_POST['tanggal'];

    $sql = "INSERT INTO transaksi (kode_transaksi, kode_brg, nama_brg, harga, jumlah,total_bayar, tanggal) VALUES
     ('$kodetransaksi', '$kode', '$nama_brg', '$harga', '$jumlah', '$total', '$tanggal')";
    $query = mysqli_query($db, $sql);

    if($query) {
        echo "<script>alert('Data berhasil disimpann');</script>";
        header("Location: data-transaksi.php");
    } else {
      echo "<script>alert('Data gagal disimpan');</script>";
      header("Location: tambah-transaksi.php");
    }
}
?>