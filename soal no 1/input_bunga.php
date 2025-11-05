<!DOCTYPE html>
<html>

<head>
    <title>Input Perhitungan Bunga Tabungan</title>
</head>

<body>
    <h1>Hitung Saldo Akhir Tabungan</h1>
    <form method="post" action="proses_bunga.php">
        <table>
            <tr>
                <td><label for="saldo">Saldo Awal (Rp.)</label></td>
                <td>:</td>
                <td><input type="text" name="saldo" id="saldo" required></td>
            </tr>
            <tr>
                <td><label for="bunga_persen">Bunga Perbulan (%)</label></td>
                <td>:</td>
                <td><input type="text" name="bunga_persen" id="bunga_persen" required></td>
            </tr>
            <tr>
                <td><label for="bulan">Lama Menabung (Bulan)</label></td>
                <td>:</td>
                <td><input type="text" name="bulan" id="bulan" required></td>
            </tr>
        </table>
        <br>
        <input type="submit" name="submit" value="Hitung Saldo Akhir">
        <input type="reset" name="reset" value="Reset Input">
    </form>
</body>

</html>