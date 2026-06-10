<?php
$conn = mysqli_connect("localhost", "root", "root", "ekskul");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$data = mysqli_query($conn, "SELECT * FROM ekskul");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Ekstrakurikuler</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Data Ekstrakurikuler</h1>

<form action="proses.php" method="POST">

    <input type="hidden" name="aksi" value="tambah">

    <label>Nama Ekskul</label>
    <input type="text" name="nama_ekskul" required>

    <label>Pembina</label>
    <input type="text" name="pembina" required>

    <label>Hari Latihan</label>
    <input type="text" name="hari_latihan" required>

    <label>Tempat</label>
    <input type="text" name="tempat" required>

    <button type="submit">Tambah Data</button>

</form>

<hr>

<table>
    <tr>
        <th>ID</th>
        <th>Nama Ekskul</th>
        <th>Pembina</th>
        <th>Hari Latihan</th>
        <th>Tempat</th>
        <th>Aksi</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>

<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['nama_ekskul']; ?></td>
    <td><?= $row['pembina']; ?></td>
    <td><?= $row['hari_latihan']; ?></td>
    <td><?= $row['tempat']; ?></td>

    <td>
        <a href="proses.php?hapus=<?= $row['id']; ?>"
           onclick="return confirm('Hapus data?')">
           Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>