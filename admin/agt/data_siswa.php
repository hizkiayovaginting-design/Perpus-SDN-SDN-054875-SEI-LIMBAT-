<?php
include __DIR__ . "/../../inc/koneksi.php";

$sql = $koneksi->query("SELECT * FROM tb_anggota WHERE jenis_anggota='Siswa'");
$siswa = $sql->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <!-- Link CSS jika perlu -->
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-3">
        <h1>Data Siswa</h1>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID Anggota</th>
                    <th>Nama</th>
                    <th>Jenis Anggota</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($siswa as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['id_anggota']); ?></td>
                        <td><?= htmlspecialchars($s['nama']); ?></td>
                        <td><?= htmlspecialchars($s['jenis_anggota']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="?page=admin" class="btn btn-primary">Kembali ke Dashboard</a>
    </div>
</body>
</html>
