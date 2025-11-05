<?php
// Mencegah error jika skrip diakses tanpa melalui form POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Membaca data input dari formulir
    // Menggunakan (float) untuk memastikan data adalah angka desimal
    // str_replace(',', '.', ...) digunakan untuk mengantisipasi jika pengguna menggunakan koma sebagai desimal
    $saldoAwal = (float)str_replace(',', '.', $_POST['saldo']);
    $bungaPersen = (float)str_replace(',', '.', $_POST['bunga_persen']);
    $bulan = (int)$_POST['bulan'];

    // 2. Mengkonversi persentase menjadi desimal (misal 0.25% menjadi 0.0025)
    $bunga = $bungaPersen / 100;

    // 3. Menghitung total bunga dan saldo akhir (Bunga dihitung dari saldo awal)
    $totalBunga = $saldoAwal * $bunga * $bulan;
    $saldoAkhir = $saldoAwal + $totalBunga;
} else {
    // Memberikan nilai default jika diakses langsung (opsional)
    $saldoAwal = "Belum ada";
    $bungaPersen = "Belum ada";
    $bulan = "Belum ada";
    $saldoAkhir = "Silakan isi formulir terlebih dahulu.";
    $totalBunga = 0; // Set ke 0 agar tidak error saat perhitungan
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Hasil Perhitungan Saldo Akhir</title>
</head>

<body>
    <h1>Hasil Perhitungan Saldo Akhir</h1>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <p><strong>Saldo Awal:</strong> Rp. <?php echo number_format($saldoAwal, 0, ',', '.'); ?></p>
        <p><strong>Bunga Perbulan:</strong> <?php echo $bungaPersen; ?>%</p>
        <p><strong>Lama Menabung:</strong> <?php echo $bulan; ?> bulan</p>
        <hr>
        <p>Total Bunga yang didapat: Rp. <?php echo number_format($totalBunga, 2, ',', '.'); ?></p>
        <h2>Saldo Akhir setelah <?php echo $bulan; ?> bulan adalah:</h2>
        <p style="font-size: 1.5em; color: green;">
            <strong>Rp. <?php echo number_format($saldoAkhir, 2, ',', '.'); ?></strong>
        </p>
    <?php else: ?>
        <p><?php echo $saldoAkhir; ?></p>
        <p><a href="input_bunga.php">Kembali ke Formulir Input</a></p>
    <?php endif; ?>

</body>

</html>