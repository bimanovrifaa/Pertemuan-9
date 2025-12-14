<?php
include("config.php");

// cek apakah ada id di query string
if(isset($_GET['id'])){

    $id = $_GET['id'];

    // query hapus
    $sql   = "DELETE FROM calon_siswa WHERE id=$id";
    $query = mysqli_query($db, $sql);

    // cek hasil
    if( $query ){
        header('Location: list-siswa.php');
    } else {
        die("Gagal menghapus data...");
    }

} else {
    die("Akses dilarang...");
}
?>
