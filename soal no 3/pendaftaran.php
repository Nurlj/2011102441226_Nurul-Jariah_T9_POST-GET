<!DOCTYPE html>
<html>

<head>
    <title>Formulir Pendaftaran Mahasiswa Baru Universitas X</title>
</head>

<body>
    <h1>Pendaftaran Mahasiswa Baru Universitas X</h1>
    <form method="post" action="proses_pendaftaran.php">
        <table>
            <tr>
                <td>Nama Lengkap</td>
                <td>:</td>
                <td><input type="text" name="nama_lengkap" size="40" required></td>
            </tr>

            <tr>
                <td>Tempat Lahir</td>
                <td>:</td>
                <td><input type="text" name="tempat_lahir" size="40" required></td>
            </tr>

            <tr>
                <td>Tanggal Lahir</td>
                <td>:</td>
                <td>
                    <select name="tgl_lahir" required>
                        <option value="">Tanggal</option>
                        <?php for ($i = 1; $i <= 31; $i++) { echo "<option value='$i'>$i</option>"; } ?>
                    </select>

                    <select name="bln_lahir" required>
                        <option value="">Bulan</option>
                        <?php for ($i = 1; $i <= 12; $i++) { echo "<option value='$i'>$i</option>"; } ?>
                    </select>

                    <select name="thn_lahir" required>
                        <option value="">Tahun</option>
                        <?php for ($i = 2005; $i >= 1980; $i--) { echo "<option value='$i'>$i</option>"; } ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td style="vertical-align: top;">Alamat Rumah</td>
                <td style="vertical-align: top;">:</td>
                <td><textarea name="alamat_rumah" rows="4" cols="38" required></textarea></td>
            </tr>

            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>
                    <input type="radio" name="jenis_kelamin" value="Pria" id="pria" required> <label
                        for="pria">Pria</label>
                    <input type="radio" name="jenis_kelamin" value="Wanita" id="wanita"> <label
                        for="wanita">Wanita</label>
                </td>
            </tr>

            <tr>
                <td>Asal Sekolah</td>
                <td>:</td>
                <td><input type="text" name="asal_sekolah" size="40" required></td>
            </tr>

            <tr>
                <td>Nilai UAN</td>
                <td>:</td>
                <td><input type="text" name="nilai_uan" size="10" required></td>
            </tr>

            <tr>
                <td colspan="3" style="text-align: center; padding-top: 20px;">
                    <input type="submit" name="submit" value="Submit Pendaftaran">
                    <input type="reset" name="reset" value="Reset">
                </td>
            </tr>
        </table>
    </form>
</body>

</html>