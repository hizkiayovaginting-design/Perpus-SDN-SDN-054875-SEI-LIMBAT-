<?php

    if(isset($_GET['kode'])){
        $sql_cek = "SELECT * FROM tb_buku WHERE id_buku='".$_GET['kode']."'";

        $query_cek = mysqli_query($koneksi, $sql_cek);
		$data_cek = mysqli_fetch_array($query_cek,MYSQLI_BOTH);

        // Get user role
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $id_anggota = $_SESSION["ses_id"] ?? null;
        $user_role = null;
        if ($id_anggota) {
            $sql_user = "SELECT jenis_anggota FROM tb_anggota WHERE id_anggota='$id_anggota'";
            $query_user = mysqli_query($koneksi, $sql_user);
            if ($query_user && mysqli_num_rows($query_user) > 0) {
                $row_user = mysqli_fetch_assoc($query_user);
                $user_role = $row_user['jenis_anggota'];
            }
        }

        // Check access permission
        $akses_buku = $data_cek['akses'] ?? 'semua';
        $allowed = false;
        if ($user_role === 'guru') {
            $allowed = true; // Guru boleh akses semua buku
        } elseif ($akses_buku === 'semua') {
            $allowed = true;
        } elseif ($akses_buku === 'siswa' && $user_role === 'siswa') {
            $allowed = true;
        }


        if (!$allowed) {
            echo "<script>
                Swal.fire({
                    title: 'Akses Ditolak',
                    text: 'Anda tidak memiliki izin untuk membaca buku ini.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location = 'index.php?page=MyApp/data_buku';
                    }
                });
            </script>";
            exit;
        }
    }

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
        if (isset($_SESSION["ses_id"])) {
            $id_buku = $_GET['kode'];
            $id_anggota = $_SESSION["ses_id"]; // ID anggota yang membuka buku
            $tanggal = date('Y-m-d H:i:s'); // Waktu saat buku dibuka

            // Insert riwayat pembacaan buku
            $sql_insert_riwayat = "INSERT INTO tb_riwayat_buku (id_buku, id_anggota, tanggal)
                                   VALUES ('$id_buku', '$id_anggota', '$tanggal')";
            mysqli_query($koneksi, $sql_insert_riwayat);
        }
    
    




?>

<section class="content-header">
	<h1>
		Ayo Membaca !!!
	</h1>
	<ol class="breadcrumb">
		<li>
			<a href="index.php">
				<i class="fa fa-home"></i>
				<b>Perpustakaan Digital SD NEGERI 054875 SEI LIMBAT</b>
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
					<h3 class="box-title">
						Buku :
						<?php echo $data_cek['judul_buku'];?>
					</h3>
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

				<div class="box-body">

					<object type="application/pdf" data="pdf/<?php echo $data_cek['file_buku'];?>#toolbar=0&navpanes=0&scrollbar=0"
					 width="100%" height="500px">
					</object>

				</div>
				<!-- /.box-body -->

				<div class="box-footer">
					<b>Perpustakaan Digital SD NEGERI 054875 SEI LIMBAT</b>
				</div>
			</div>
			<!-- /.box -->
</section>