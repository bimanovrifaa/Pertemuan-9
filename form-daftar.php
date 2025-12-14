<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran Siswa Baru</title>
</head>
<body>
    <h3>Formulir Pendaftaran Siswa Baru</h3>
    <form action="proses-pendaftaran.php" method="post">
        <p>
            <label for="nama">Nama: </label>
            <input type="text" name="nama" id="nama" required>
        </p>
        <p>
            <label for="alamat">Alamat: </label>
            <textarea name="alamat" id="alamat" required></textarea>
        </p>
        <p>
            <label for="jenis_kelamin">Jenis Kelamin: </label>
            <label><input type="radio" name="jenis_kelamin" value="laki-laki" required> Laki-laki</label>
            <label><input type="radio" name="jenis_kelamin" value="perempuan" required> Perempuan</label>
        </p>
        <p>
            <label for="agama">Agama: </label>
            <select name="agama" id="agama" required>
                <option value="">--Pilih--</option>
                <option value="islam">Islam</option>
                <option value="kristen">Kristen</option>
                <option value="katolik">Katolik</option>
                <option value="hindu">Hindu</option>
                <option value="buddha">Buddha</option>
                <option value="konghucu">Konghucu</option>
            </select>
        </p>
        <p>
            <label for="sekolah_asal">Sekolah Asal: </label>
            <input type="text" name="sekolah_asal" id="sekolah_asal" required>
        </p>
        <p>
            <button type="submit" name="daftar">Daftar</button>
        </p>
    </form>
</body>
</html>
