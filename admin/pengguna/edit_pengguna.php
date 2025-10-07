<?php

    if(isset($_GET['kode'])){
        $sql_cek = "SELECT * FROM tb_pengguna WHERE id_pengguna='".$_GET['kode']."'";
        $query_cek = mysqli_query($koneksi, $sql_cek);
        $data_cek = mysqli_fetch_array($query_cek,MYSQLI_BOTH);
    }
?>

<section class="content-header">
	<h1>
		Pengguna Sistem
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
					<h3 class="box-title">Ubah Pengguna</h3>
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
							<input type='hidden' class="form-control" name="id_pengguna" value="<?php echo $data_cek['id_pengguna']; ?>"
							 readonly/>
						</div>

						<div class="form-group">
							<label>Nama Pengguna</label>
							<input class="form-control" name="nama_pengguna" value="<?php echo $data_cek['nama_pengguna']; ?>"
							/>
						</div>

						<div class="form-group">
							<label>Username</label>
							<input class="form-control" name="username" value="<?php echo $data_cek['username']; ?>"
							/>
						</div>

						<div class="form-group">
  							<label for="pass">Password</label>
  							<input type="password" name="password" id="pass" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password" />
						</div>

						<div class="form-group">
    						<label for="confirm_pass">Konfirmasi Password</label>
    						<input type="password" name="confirm_password" id="confirm_pass" class="form-control" placeholder="Ulangi password jika ingin diubah">
						</div>

						

						<!-- /.box-body -->

						<div class="box-footer">
							<input type="submit" name="Ubah" value="Ubah" class="btn btn-success">
							<a href="?page=MyApp/data_pengguna" title="Kembali" class="btn btn-warning">Batal</a>
						</div>
				</form>
				</div>
				<!-- /.box -->
</section>



<?php

if (isset($_POST['Ubah'])) {
    $id_pengguna = $_POST['id_pengguna'];
    $nama_pengguna = trim($_POST['nama_pengguna']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi sederhana
    if (empty($nama_pengguna) || empty($username)) {
        echo "<script>
        Swal.fire({ title: 'Gagal!', text: 'Nama dan Username tidak boleh kosong.', icon: 'warning' });
        </script>";
        return;
    }

    // Jika password tidak kosong, validasi konfirmasi
    if (!empty($password)) {
        if ($password !== $confirm_password) {
            echo "<script>
            Swal.fire({ title: 'Gagal!', text: 'Password dan Konfirmasi Password tidak cocok.', icon: 'error' });
            </script>";
            return;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare("UPDATE tb_pengguna SET nama_pengguna=?, username=?, password=? WHERE id_pengguna=?");
        $stmt->bind_param("sssi", $nama_pengguna, $username, $hashed_password, $id_pengguna);
    } else {
        // Password tidak diubah
        $stmt = $koneksi->prepare("UPDATE tb_pengguna SET nama_pengguna=?, username=? WHERE id_pengguna=?");
        $stmt->bind_param("ssi", $nama_pengguna, $username, $id_pengguna);
    }

    if ($stmt->execute()) {
        echo "<script>
        Swal.fire({ title: 'Berhasil!', text: 'Data berhasil diubah.', icon: 'success' })
        .then(() => { window.location = 'index.php?page=MyApp/data_pengguna'; });
        </script>";
    } else {
        echo "<script>
        Swal.fire({ title: 'Gagal!', text: 'Terjadi kesalahan saat menyimpan.', icon: 'error' });
        </script>";
    }

    $stmt->close();
}


?>


