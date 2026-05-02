<?php

$nama_toko = "Warung Digital Utilia";

function hitungTotal($harga_barang){
    global $nama_toko;
    static $jumlah_transaksi = 0;

    $jumlah_transaksi++;

    echo "<b>Selamat Datang di $nama_toko</b> <br><br>";
    echo "Transaksi ke-$jumlah_transaksi <br>";
    echo "Harga Barang: Rp $harga_barang <br>";
    echo "<hr>";
}

hitungTotal(15000);
hitungTotal(25000);
hitungTotal(50000);

?>
