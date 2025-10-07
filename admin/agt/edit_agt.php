<?php

    if(isset($_GET['kode'])){
        $sql_cek = "SELECT * FROM tb_anggota WHERE id_anggota='".$_GET['kode']."'";
        $query_cek = mysqli_query($koneksi, $sql_cek);
        $data_cek = mysqli_fetch_array($query_cek,MYSQLI_BOTH);
    }
?>

<section class="content-header">
	<h1>
		Master Data
		<small>Data Anggota</small>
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
			<!-- general form elements -->
			<div class="box box-success">
				<div class="box-header with-border">
					<h3 class="box-title">Ubah Anggota</h3>
					<div class="box-tools pull-right">
						<button type="button" class="btn btn-box-tool" data-widget="collapse">
							<i class="fa fa-minus"></i>
						</button>
						<button type="button" class="btn btn-box-tool" data-widget="remove">
							<i class="fa fa-remove"></i>
						</button>
					</div>
				</div>
				<!-- /.box-header -->
				<!-- form start -->
				<form action="" method="post" enctype="multipart/form-data">
					<div class="box-body">

						<div class="form-group">
							<label>Id anggota</label>
							<input type='text' class="form-control" name="id_anggota" value="<?php echo $data_cek['id_anggota']; ?>"
							 readonly/>
						</div>

						<div class="form-group">
							<label>Nama</label>
							<input type='text' class="form-control" name="nama" value="<?php echo $data_cek['nama']; ?>"
							/>
						</div>

						<div class="form-group">
    						<label>Password Baru (kosongkan jika tidak ingin mengubah)</label>
    						<input type='password' class="form-control" name="password" id="password" placeholder="Password Baru">
						</div>

						<div class="form-group">
    						<label>Konfirmasi Password</label>
    						<input type='password' class="form-control" name="konfirmasi_password" id="konfirmasi_password" placeholder="Ulangi Password">
						</div>

					

						<div class="form-group">
							<label>Jenis Anggota</label>
							<select name="jenis_anggota" id="jenis_anggota" class="form-control" required>
								<option value="">-- Pilih --</option>
								<?php
                                //cek data yg dipilih sebelumnya
                                if ($data_cek['jenis_anggota'] == "Siswa") echo "<option value='Siswa' selected>Siswa</option>";
                                else echo "<option value='Siswa'>Siswa</option>";
                                
                                if ($data_cek['jenis_anggota'] == "Guru") echo "<option value='Guru' selected>Guru</option>";
                                else echo "<option value='Guru'>Guru</option>";
                            ?>
							</select>
						</div>

					<div class="form-group" id="form-kelas">
    <label>Kelas</label>
    <select name="kelas" class="form-control">
        <option value="">-- Pilih Kelas --</option>
        <option value="Kelas 1" <?= $data_cek['kelas'] == 'Kelas 1' ? 'selected' : '' ?>>Kelas 1</option>
        <option value="Kelas 2" <?= $data_cek['kelas'] == 'Kelas 2' ? 'selected' : '' ?>>Kelas 2</option>
		<option value="Kelas 3" <?= $data_cek['kelas'] == 'Kelas 3' ? 'selected' : '' ?>>Kelas 3</option>
		<option value="Kelas 4" <?= $data_cek['kelas'] == 'Kelas 4' ? 'selected' : '' ?>>Kelas 4</option>
		<option value="Kelas 5" <?= $data_cek['kelas'] == 'Kelas 5' ? 'selected' : '' ?>>Kelas 5</option>
		<option value="Kelas 6" <?= $data_cek['kelas'] == 'Kelas 6' ? 'selected' : '' ?>>Kelas 6</option>
        
    </select>
</div>


					</div>
					<!-- /.box-body -->

					<div class="box-footer">
						<input type="submit" name="Ubah" value="Ubah" class="btn btn-success">
						<a href="?page=MyApp/data_agt" class="btn btn-warning">Batal</a>
					</div>
				</form>
			</div>
			<!-- /.box -->
</section>


<script>
document.addEventListener("DOMContentLoaded", function () {
    var jenisAnggota = document.getElementById("jenis_anggota");
    var formKelas = document.getElementById("form-kelas");

    function toggleKelasField() {
        if (jenisAnggota.value === "Siswa") {
            formKelas.style.display = "block";
        } else {
            formKelas.style.display = "none";
        }
    }

    jenisAnggota.addEventListener("change", toggleKelasField);
    toggleKelasField(); // jalankan sekali saat halaman dimuat
});
</script>




<?php

if (isset($_POST['Ubah'])) {
    $id = $_POST['id_anggota'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_anggota']);
	$kelas = isset($_POST['kelas']) ? mysqli_real_escape_string($koneksi, $_POST['kelas']) : '';
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    // Validasi password jika diisi
    if (!empty($password)) {
        if ($password !== $konfirmasi) {
            echo "<script>
            Swal.fire({title: 'Gagal!', text: 'Password dan Konfirmasi tidak cocok.', icon: 'error'});
            </script>";
            return;
        }
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql_ubah = "UPDATE tb_anggota SET 
            nama='$nama',
            jenis_anggota='$jenis',
			kelas='$kelas',
            password='$hashed_password'
            WHERE id_anggota='$id'";
    } else {
        // Tidak mengubah password
        $sql_ubah = "UPDATE tb_anggota SET 
            nama='$nama',
            jenis_anggota='$jenis',
			kelas='$kelas'
            WHERE id_anggota='$id'";
    }

    $query_ubah = mysqli_query($koneksi, $sql_ubah);

    if ($query_ubah) {
        echo "<script>
        Swal.fire({title: 'Ubah Data Berhasil', icon: 'success'}).then((result) => {
            if (result.value) {
                window.location = 'index.php?page=MyApp/data_agt';
            }
        });
        </script>";
    } else {
        echo "<script>
        Swal.fire({title: 'Ubah Data Gagal', icon: 'error'});
        </script>";
    }
}

