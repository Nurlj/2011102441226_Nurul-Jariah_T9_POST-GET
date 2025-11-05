<html>

<head>
    <title>Baca Input Dari Form</title>
</head>

<body>
    <h1>baca input dari form</h1>

    <form action="script6-1proses.php" method="post">
        <table>
            <tr>
                <td>Nama anda</td>
                <td>:</td>
                <td><input type="text" name="nama" size="30"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><textarea name="alamat" rows="10" cols="20"></textarea></td>
            </tr>
            <tr>
                <td>jenis kelamin</td>
                <td>:</td>
                <td>
                    <input type="radio" name="sex" value="L">laki - laki
                    <input type="radio" name="sex" value="P">perempuan
                </td>
            </tr>
            <tr>
                <td>pilih kerjaan</td>
                <td>:</td>
                <td>
                    <select name="job">
                        <option value="petani">Pekerjaan adalah petani</option>
                        <option value="Guru">Pekerjaan adalah Guru</option>
                        <option value="Dokter">pekerjaan adlaah dokter</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Status menikah</td>
                <td>:</td>
                <td><input type="checkbox" name="status" value="menikah">
                    ya</td>
            </tr>
        </table>
        <input type="submit" name="submit" value="submit"><input type="reset" name="reset" value="Hapus">
    </form>
</body>

</html>