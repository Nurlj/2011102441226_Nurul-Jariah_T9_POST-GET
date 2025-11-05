<html>

<head>
    <title>Baca Input dari form</title>
</head>

<body>
    <h1>Baca input dari form</h1>

    <p> berikut ini data yang telah anda masukkan dalam form</p>

    <?php
    $namaAnda = $_POST['nama'];
    $alamatAnda = $_POST['alamat'];
    $sexAnda = $_POST['sex'];
    $jobAnda = $_POST['job'];
    $statusMenikah = $_POST['status'];

    echo "<table>";
    echo "<tr><td>namaAnda</td><td>:</td><td>" . $namaAnda . "</td></tr>";
    echo "<tr><td>Alamat Anda</td><td>:</td><td>" . $alamatAnda . "</td></tr>";
    echo "<tr><td>jenis kelamin</td><td>:</td><td>" . $sexAnda . "</td></tr>";
    echo "<tr><td>pekerjaan Anda</td><td>:</td><td>" . $jobAnda . "</td></tr>";
    echo "<tr><td>status menikah</td><td>:</td><td>" . $statusMenikah . "</td></tr>";
    echo "</table>"
    ?>

</body>

</html>