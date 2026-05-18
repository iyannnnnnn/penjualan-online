<?php
include("../koneksi.php");

$query = "SELECT kode_brg, nama_brg, harga FROM barang";
$result = mysqli_query($db, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah Transaksi</h1>
    <form action="proses-tambah-transaksi.php" method="POST">
        <fieldset>
        <br>
        Kode transaksi : <input type="text" name="kode_transaksi" /><br />
        <br>
        Kode Barang : 
        <select name="kode-brg" id="kode-brg">
            <option value="" disabled selected>---pilih kode barang---</option>
            <?php
            while($barang = mysqli_fetch_array($result)){
                echo"<option value =".$barang['kode_brg']
                ." data-nama=".$barang['nama_brg']
                ." data-hrg=".$barang['harga'].">"
                .$barang['kode_brg']."-".$barang['nama_brg']."</option>";
            }
                ?>
        </select>
        </br>
        <br>
        Nama Barang : <input type="text" name="nama_brg" id="nama_brg" readonly/><br />
        <br>
        Harga Barang : <input type="number" name="harga" id="harga" readonly/><br />
        <br>
        Jumlah : <input type="number" name="jml-brg" /><br />
        <br>
        Total Harga : <input type="number" name="tot-hrg" readonly/><br />
         <br>
        Tanggal : <input type="date" name="tanggal" /><br />
        <br>

        <button type="submit" name="submit">Simpan</button>

   </fieldset>
   </form>
</body>
</html>

<script>
    document.querySelector('select').addEventListener('change', function(){
        const selectedOpt = this.options[this.selectedIndex];
        document.getElementById('nama_brg').value = selectedOpt.dataset.nama;
        document.getElementById('harga').value = selectedOpt.dataset.hrg;
    })

    document.querySelector('input[name="jml-brg"]').addEventListener('change', function(){
        const harga = document.getElementById('harga').value;
        const jumlah = this.value;
        const total_harga = harga * jumlah;
        document.querySelector('input[name="tot-hrg"]').value = total_harga;

    })
</script>