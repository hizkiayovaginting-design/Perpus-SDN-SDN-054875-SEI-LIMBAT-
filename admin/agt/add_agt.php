<?php
$pass_acak = mt_rand(1000, 9999);

//kode 9 digit
$carikode = mysqli_query($koneksi, "SELECT id_anggota FROM tb_anggota ORDER BY id_anggota DESC");
$datakode = mysqli_fetch_array($carikode);
$kode = $datakode['id_anggota'];
$urut = substr($kode, 1, 3);
$tambah = (int) $urut + 1;

if (strlen($tambah) == 1) {
    $format = "A" . "00" . $tambah;
} else if (strlen($tambah) == 2) {
    $format = "A" . "0" . $tambah;
} else { // Corrected this line
    $format = "A" . $tambah; // Added missing semicolon
}
?>

<section class="content-header">
    <h1>
        Master Data
        <small>Data anggota</small>
    </h1>
    <ol class="breadcrumb">
        <li>
            <a href="index.php">
                <i class="fa fa-home"></i>
                <b>Perpustakaan SD NEGERI 054875 SEI LIMBAT</b>
            </a>
        </li>
    </ol>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Tambah anggota</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse">
                            <i class="fa fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove">
                            <i class="fa fa-remove"></i>
                        </button>
                    </div>
                </div>
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label>ID anggota</label>
                            <input type="text" name="id_anggota" id="id_anggota" class="form-control" value="<?php echo $format; ?>" readonly />
                        </div>

                        <div class="form-group">
                            <label>Nama Anggota</label>
                            <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama Anggota" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="konfirmasi_password" id="konfirmasi_password" class="form-control" placeholder="Ulangi Password" required>
                        </div>



                        <div class="form-group">
                            <label>Jenis Anggota</label>
                            <select name="jenis_anggota" id="jenis_anggota" class="form-control" required>
                                <option>-- Pilih --</option>
                                <option>Siswa</option>
                                <option>Guru</option>
                            </select>
                        </div>




                        <div class="form-group" id = "kelas_group">
                         <label>Kelas</label>
                        <select name="kelas" id="kelas" class="form-control" required>
                            <option value="">-- Pilih Kelas --</option>
                            <option value="Kelas 1">Kelas 1</option>
                            <option value="Kelas 2">Kelas 2</option>
                            <option value="Kelas 3">Kelas 3</option>
                            <option value="Kelas 4">Kelas 4</option>
                            <option value="Kelas 5">Kelas 5</option>
                            <option value="Kelas 6">Kelas 6</option>
                        </select>
                    </div>

                    </div>
            
                    <div class="box-footer">
                        <input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
                        <a href="?page=MyApp/data_agt" class="btn btn-warning">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>


<script>
document.addEventListener("DOMContentLoaded", function () {
    var jenisAnggota = document.getElementById("jenis_anggota");
    var kelasGroup = document.getElementById("kelas_group");
    var kelasSelect = document.getElementById("kelas");

    function toggleKelas() {
        if (jenisAnggota.value === "Siswa") {
            kelasGroup.style.display = "block";
            kelasSelect.required = true;
        } else {
            kelasGroup.style.display = "none";
            kelasSelect.required = false;
            kelasSelect.value = ""; // reset isi kelas
        }
    }

    // Jalankan saat halaman dimuat
    toggleKelas();

    // Jalankan saat jenis anggota berubah
    jenisAnggota.addEventListener("change", toggleKelas);
});
</script>



<?php
if (isset($_POST['Simpan'])) {
    $id_anggota = $format;
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jenis_anggota = mysqli_real_escape_string($koneksi, $_POST['jenis_anggota']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);

    // Validasi
    if ($password !== $konfirmasi) {
        echo "<script>
        Swal.fire({title: 'Gagal!', text: 'Password dan Konfirmasi tidak sama.', icon: 'error'});
        </script>";
        return;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql_simpan = "INSERT INTO tb_anggota (id_anggota, nama, jenis_anggota, kelas, password) VALUES (
        '$id_anggota', 
        '$nama', 
        '$jenis_anggota', 
        '$kelas', 
        '$hashed_password')";

    $query_simpan = mysqli_query($koneksi, $sql_simpan);

    if ($query_simpan) {
        echo "<script>
        Swal.fire({title: 'Tambah Data Berhasil', icon: 'success', confirmButtonText: 'OK'})
        .then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_agt';
            }
        });
        </script>";
    } else {
        echo "<script>
        Swal.fire({title: 'Tambah Data Gagal', text: '', icon: 'error'});
        </script>";
    }

    mysqli_close($koneksi);
}
?>
