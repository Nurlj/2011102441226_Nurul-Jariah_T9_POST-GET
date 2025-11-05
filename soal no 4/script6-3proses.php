<html>

<head>
    <title>Menghitung Selisih Dua Waktu</title>
</head>

<body>
    <h1>Menghitung Selisih Dua Waktu</h1>
    <?php
    $jam1 = $_GET['jam1'];
    $menit1 = $_GET['menit1'];
    $detik1 = $_GET['detik1'];

    $jam2 = $_GET['jam2'];
    $menit2 = $_GET['menit2'];
    $detik2 = $_GET['detik2'];

    $totalDetik1 = $jam1 * 3600 + $menit1 * 60 + $detik1;
    $totalDetik2 = $jam2 * 3600 + $menit2 * 60 + $detik2;

    $selisih = $totalDetik1 - $totalDetik2;

    echo "<p>Selisih dari kedua waktu adalah " . $selisih . " detik</p>";
    ?>
</body>

</html>