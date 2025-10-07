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
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Tambah Pengguna</h3>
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
							<label for="nama_pengguna">Nama Pengguna</label>
							<input type="text" name="nama_pengguna" id="nama_pengguna" class="form-control" placeholder="Nama pengguna" required>
						</div>

						<div class="form-group">
							<label for="username">Username</label>
							<input type="text" name="username" id="username" class="form-control" placeholder="Username" required>
						</div>

						<div class="form-group">
							<label for="password">Password</label>
							<input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
						</div>

						<div class="form-group">
  							<label for="confirm_password">Konfirmasi Password</label>
  							<input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Ulangi Password" required>
							
						</div>
					

					</div>
					<!-- /.box-body -->

					<div class="box-footer">
						<input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
						<a href="?page=MyApp/data_pengguna" title="Kembali" class="btn btn-warning">Batal</a>
					</div>
				</form>
			</div>
			<!-- /.box -->
</section>



<?php

  if (isset($_POST['Simpan'])) {
    $nama_pengguna = trim($_POST['nama_pengguna']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($nama_pengguna) || empty($username) || empty($password) || empty($confirm_password)) {
        echo "<script>
        Swal.fire({title: 'Gagal!', text: 'Semua field wajib diisi.', icon: 'warning'});
        </script>";
        return;
    }

    if ($password !== $confirm_password) {
        echo "<script>
        Swal.fire({title: 'Gagal!', text: 'Password dan konfirmasi tidak sama.', icon: 'error'});
        </script>";
        return;
    }

    // Validasi username unik
    $stmt_cek = $koneksi->prepare("SELECT id_pengguna FROM tb_pengguna WHERE username = ?");
    $stmt_cek->bind_param("s", $username);
    $stmt_cek->execute();
    $stmt_cek->store_result();

    if ($stmt_cek->num_rows > 0) {
        echo "<script>
        Swal.fire({title: 'Gagal!', text: 'Username sudah digunakan.', icon: 'error'});
        </script>";
        $stmt_cek->close();
        return;
    }
    $stmt_cek->close();

    // Simpan data
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $koneksi->prepare("INSERT INTO tb_pengguna (nama_pengguna, username, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama_pengguna, $username, $hashed_password);

    if ($stmt->execute()) {
        echo "<script>
        Swal.fire({title: 'Berhasil!', text: 'Data berhasil ditambahkan.', icon: 'success'}).then(() => {
            window.location = 'index.php?page=MyApp/data_pengguna';
        });
        </script>";
    } else {
        echo "<script>
        Swal.fire({title: 'Gagal!', text: 'Terjadi kesalahan saat menyimpan.', icon: 'error'});
        </script>";
    }

    $stmt->close();
}


    
