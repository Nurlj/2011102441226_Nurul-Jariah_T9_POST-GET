<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $namaLengkap = $_POST['nama_lengkap'];
    $tempatLahir = $_POST['tempat_lahir'];
    $tglLahir = $_POST['tgl_lahir'];
    $blnLahir = $_POST['bln_lahir'];
    $thnLahir = $_POST['thn_lahir'];
    $alamatRumah = $_POST['alamat_rumah'];
    $jenisKelamin = $_POST['jenis_kelamin'];
    $asalSekolah = $_POST['asal_sekolah'];
    $nilaiUAN = $_POST['nilai_uan'];


    $tanggalLengkap = $tglLahir . "-" . $blnLahir . "-" . $thnLahir;

    echo "<html><head><title>Hasil Pendaftaran</title></head><body>";
    echo "<h1>Terimakasih " . htmlspecialchars($namaLengkap) . " sudah mengisi form pendaftaran.</h1>";

    echo "<h2>Field Isi</h2>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><td>Nama Lengkap</td><td>:</td><td>" . htmlspecialchars($namaLengkap) . "</td></tr>";
    echo "<tr><td>Tempat Lahir</td><td>:</td><td>" . htmlspecialchars($tempatLahir) . "</td></tr>";
    echo "<tr><td>Tanggal Lahir</td><td>:</td><td>" . htmlspecialchars($tanggalLengkap) . "</td></tr>";
    echo "<tr><td>Alamat Rumah</td><td>:</td><td>" . nl2br(htmlspecialchars($alamatRumah)) . "</td></tr>";
    echo "<tr><td>Jenis Kelamin</td><td>:</td><td>" . htmlspecialchars($jenisKelamin) . "</td></tr>";
    echo "<tr><td>Asal Sekolah</td><td>:</td><td>" . htmlspecialchars($asalSekolah) . "</td></tr>";
    echo "<tr><td>Nilai UAN</td><td>:</td><td>" . htmlspecialchars($nilaiUAN) . "</td></tr>";
    echo "</table>";
    echo "</body></html>";
} else {

    echo "Silakan isi form pendaftaran terlebih dahulu.";
}
