<?php
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $id_anggota = $_SESSION["ses_id"] ?? null;
	$user_role = null;
	$buku = 0;

	if ($id_anggota) {
    	$sql_user = "SELECT jenis_anggota, kelas FROM tb_anggota WHERE id_anggota='$id_anggota'";
    	$query_user = mysqli_query($koneksi, $sql_user);
    		if ($query_user && mysqli_num_rows($query_user) > 0) {
        		$row_user = mysqli_fetch_assoc($query_user);
        		$user_role = trim(strtolower($row_user['jenis_anggota']));
        		$kelas = trim($row_user['kelas'] ?? '');

        	if ($user_role === 'guru') {
            	$sql = $koneksi->query("SELECT COUNT(id_buku) as buku FROM tb_buku");
        		} elseif ($user_role === 'siswa') {
            // Filter akses + kelas
            	$sql = $koneksi->query("
                	SELECT COUNT(id_buku) as buku 
                	FROM tb_buku 
                	WHERE akses IN ('siswa', 'semua') 
                  	AND (kelas = '$kelas' OR kelas = '' OR kelas IS NULL)
            		");
       		 } else {
            		$sql = $koneksi->query("SELECT COUNT(id_buku) as buku FROM tb_buku WHERE akses = 'semua'");
        			}

        		if ($sql) {
            		$data = $sql->fetch_assoc();
            		$buku = $data['buku'] ?? 0;
        }
    }
}

?>

<?php
	// Fetch count of active members who are either Guru or Siswa
	$sql = $koneksi->query("SELECT count(id_anggota) as agt FROM tb_anggota WHERE jenis_anggota IN ('Guru', 'Siswa')");
	while ($data= $sql->fetch_assoc()) {
	
		$agt=$data['agt'];
	}

	// Fetch active members data (Guru and Siswa) for display
	$sql_members = $koneksi->query("SELECT id_anggota, nama, jenis_anggota FROM tb_anggota WHERE jenis_anggota IN ('Guru', 'Siswa')");
	$members = [];
	while ($row = $sql_members->fetch_assoc()) {
		$members[] = $row;
	}

	// Fetch 5 favorite books based on weekly read count
	$ranking = [];
	$sql_ranking = $koneksi->query("
		SELECT b.judul_buku, COUNT(r.id_buku) as total_baca
		FROM tb_riwayat_buku r
		JOIN tb_buku b ON r.id_buku = b.id_buku
		WHERE YEARWEEK(r.tanggal, 1) = YEARWEEK(CURDATE(), 1)
		GROUP BY r.id_buku
		ORDER BY total_baca DESC
		LIMIT 5
	");
	while ($data = $sql_ranking->fetch_assoc()) {
		$ranking[] = $data;
	}
?>


<!-- Content Header (Page header) -->
<section class="content-header">
	<h1>
		Dashboard
		<small>Anggota</small>
	</h1>
</section>

<!-- Main content -->
<section class="content">
	<!-- Small boxes (Stat box) -->
	<div class="row">

		<div class="col-lg-6 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-green">
				<div class="inner">
					<h2>
						<b>
							<?= $buku; ?>
						</b>
					</h2>

					<p>Koleksi Buku</p>
				</div>
				<div class="icon">
					<i class="ion-ios-book"></i>
				</div>
				<a href="?page=koleksi_buku" class="small-box-footer">Info
					<i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

		<div class="col-lg-6 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-yellow">
				<div class="inner">
					<h2>
						<b>
							<?= $agt; ?>
						</b>
					</h2>
					<p>Daftar Anggota</p>
				</div>
				<div class="icon">
					<i class="ion-person-stalker"></i>
				</div>
				<a href="page.php?page=daftar_pengguna" class="small-box-footer">Info
					<i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>
	</div>

	<!-- Add 5 favorite books display -->
	<div class="box box-info">
		<div class="box-header with-border">
			<h3 class="box-title"><i class="fa fa-trophy"></i> 5 Buku Terfavorit</h3>
		</div>
		<div class="box-body">
			<table class="table table-striped">
				<thead>
					<tr>
						<th>Ranking</th>
						<th>Judul Buku</th>
						<th>Jumlah Dibaca</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					$no = 1;
					foreach ($ranking as $buku) {
						echo "<tr>
								<td>{$no}</td>
								<td>{$buku['judul_buku']}</td>
								<td>{$buku['total_baca']}</td>
							</tr>";
						$no++;
					}
					if (count($ranking) == 0) {
						echo "<tr><td colspan='3'><i>Belum ada data bacaan</i></td></tr>";
					}
					?>
				</tbody>
			</table>
		</div>
	</div>
</section>
