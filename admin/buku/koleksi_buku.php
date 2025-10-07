<section class="content-header">
	<h1>
		Koleksi Buku
	</h1>
	<ol class="breadcrumb">
		<li>
			<a href="page.php">
				<i class="fa fa-home"></i>
				<b>Perpustakaan SD NEGERI 054875 SEI LIMBAT</b>
			</a>
		</li>
	</ol>
</section>
<!-- Main content -->
<section class="content">
	<div class="box box-primary">
		<div class="box-header with-border">
			<a href="page.php" class="btn btn-primary">
				<i class="fa fa-home"></i>
			</a>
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
		<div class="box-body">
			<div class="table-responsive">
				<table id="example1" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>No</th>
							<th>Id Buku</th>
							<th>Judul Buku</th>
							<th>Deskripsi</th>
							<th>Penerbit</th>
							<th>Penulis</th>
							<th>ISBN</th>
							<th>Tanggal Terbit</th>
							<th>Mapel</th>
							<th>Read</th>
						</tr>
					</thead>
					<tbody>

						<?php
                  $no = 1;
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
                          $user_role = trim(strtolower($row_user['jenis_anggota']));
                          // Uncomment for debugging:
                          // echo "<!-- User role: $user_role -->";
                      }
                  }

                  if ($user_role === 'guru') {
    				// Guru bisa melihat semua buku
    					$sql = $koneksi->query("SELECT * FROM tb_buku");
					} elseif ($user_role === 'siswa') {
    				// Ambil kelas siswa dari session
    					$kelas_siswa = $_SESSION['kelas'] ?? '';

    				// Siswa hanya bisa melihat buku sesuai kelas
    					$sql = $koneksi->query("SELECT * FROM tb_buku 
        				WHERE akses IN ('siswa', 'semua') 
        				AND (kelas = '$kelas_siswa' OR kelas IS NULL OR kelas = '')");
					} else {
    					$sql = $koneksi->query("SELECT * FROM tb_buku WHERE akses = 'semua'");
					}


                  while ($data= $sql->fetch_assoc()) {
                ?>

						<tr>
							<td>
								<?php echo $no++; ?>
							</td>
							<td>
								<?php echo $data['id_buku']; ?>
							</td>
							<td>
								<?php echo $data['judul_buku']; ?>
							</td>
							<td>
								<?php echo $data['deskripsi']; ?>
							<td>
								<?php echo $data['penerbit']; ?>
							</td>
							<td>
								<?php echo $data['penulis']; ?>
							<td>
								<?php echo $data['isbn']; ?>
							</td>
							<td>
								<?php echo $data['tanggal_terbit']; ?>
							</td>
							<td>
								<?php echo $data['mapel']; ?>
							</td>

							<td>
								<a href="?page=reading&kode=<?php echo $data['id_buku']; ?>" title="File PDF"
								 class="btn btn-danger">
									<i class="fa fa-file"></i> Pdf
								</a>

							</td>
						</tr>
						<?php
                  }
                ?>
					</tbody>

				</table>
			</div>
		</div>
	</div>
</section>