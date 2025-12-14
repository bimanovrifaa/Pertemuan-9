<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Siswa Baru</title>
</head>
<body>

    <h1>Pendaftaran Siswa Baru</h1>
    <nav>
        <a href="form-daftar.php">Daftar Baru</a> |
        <a href="list-siswa.php">Pendaftar</a>
    </nav>

    <?php if(isset($_GET['status'])): ?>
        <p>
        <?php
        if($_GET['status'] == 'sukses'){
            echo "Pendaftaran siswa baru berhasil!";
        } else {
            echo "Pendaftaran gagal!";
        }
        ?>
        </p>
    <?php endif; ?>

</body>
</html>
