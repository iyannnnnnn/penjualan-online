<?php
 include "../koneksi.php";

 if(isset($_POST['submit'])){
     $kode = $_POST['kode_brg'];
     $nama= $_POST['nama_brg'];
     $merk = $_POST['merk'];
     $harga = $_POST['harga'];
     $jumlah = $_POST['jumlah'];
 }

     $sql ="INSERT INTO barang (kode_brg, nama_brg, 
     merk, harga, jumlah) 
     VALUE  ('$kode', '$nama', '$merk', 
     '$harga', '$jumlah');";

      $query = mysqli_query($db, $sql);
     
    if($query) {
        echo "<script>alert('Data berhasil disimpann');</script>";
        header("Location: data-barang.php");
    } else {
      echo "<script>alert('Data gagal disimpan');</script>";
      header("Location: tambah-barang.php");
    }
 ?>