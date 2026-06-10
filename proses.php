<?php

$conn = mysqli_connect("localhost", "root", "root", "ekskul");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if(isset($_POST['aksi'])){

    $nama_ekskul = $_POST['nama_ekskul'];
    $pembina = $_POST['pembina'];
    $hari_latihan = $_POST['hari_latihan'];
    $tempat = $_POST['tempat'];

    mysqli_query($conn,"
        INSERT INTO ekskul
        (nama_ekskul,pembina,hari_latihan,tempat)
        VALUES
        ('$nama_ekskul','$pembina','$hari_latihan','$tempat')
    ");

    header("Location:index.php");
}

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"DELETE FROM ekskul WHERE id='$id'");

    header("Location:index.php");
}
?>