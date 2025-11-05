<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['jumlah_uang'])) {


    $jumlahUang = (int)$_POST['jumlah_uang'];
    $sisa = $jumlahUang;

    echo "<html><head><title>Hasil Pecahan Uang</title></head><body>";
    echo "<h1>Hasil Pemecahan Uang</h1>";
    echo "<p>Total Uang yang Diambil: **Rp. " . number_format($jumlahUang, 0, ',', '.') . "**</p>";
    echo "<hr>";


    $sa = floor($sisa / 100000);
    $sisa = $sisa % 100000;


    $sb = floor($sisa / 50000);
    $sisa = $sisa % 50000;


    $sc = floor($sisa / 20000);
    $sisa = $sisa % 20000;


    $sd = floor($sisa / 5000);
    $sisa = $sisa % 5000;


    $se = floor($sisa / 100);
    $sisa = $sisa % 100;

    $sf = floor($sisa / 50);
    $sisa = $sisa % 50;



    echo "<h3>Rincian Pecahan yang Diperoleh:</h3>";
    echo "<p>Jumlah Rp. 100.000 : **" . $sa . "** lembar</p>";
    echo "<p>Jumlah Rp. 50.000 : **" . $sb . "** lembar</p>";
    echo "<p>Jumlah Rp. 20.000 : **" . $sc . "** lembar</p>";
    echo "<p>Jumlah Rp. 5.000 : **" . $sd . "** lembar</p>";
    echo "<p>Jumlah Rp. 100 : **" . $se . "** lembar</p>";
    echo "<p>Jumlah Rp. 50 : **" . $sf . "** lembar</p>";

    if ($sisa > 0) {
        echo "<p style='color: red;'>**Catatan: Sisa uang yang tidak dapat dipecah (kurang dari Rp 50) adalah Rp. " . $sisa . "**</p>";
    }

    echo "<p><a href='input_pecahan.html'>Hitung Ulang</a></p>";
    echo "</body></html>";
} else {

    header('Location: input_pecahan.html');
    exit;
}
