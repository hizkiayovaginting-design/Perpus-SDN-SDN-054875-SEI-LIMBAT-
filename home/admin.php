<?php
	$sql = $koneksi->query("SELECT count(id_buku) as buku from tb_buku");
	while ($data= $sql->fetch_assoc()) {
	
		$buku=$data['buku'];
	}
?>

<?php
	$sql = $koneksi->query("SELECT count(id_anggota) as agt from tb_anggota");
	while ($data= $sql->fetch_assoc()) {
	
		$agt=$data['agt'];
	}
?>

<?php
	$sql = $koneksi->query("SELECT count(id_anggota) as siswa from tb_anggota where jenis_anggota='Siswa'");
	while ($data= $sql->fetch_assoc()) {
	
		$siswa=$data['siswa'];
	}
?>

<?php
	$sql = $koneksi->query("SELECT count(id_anggota) as mhs from tb_anggota where jenis_anggota='Guru'");
	while ($data= $sql->fetch_assoc()) {
	
		$mhs=$data['mhs'];
	}
?>

<?php
	$ranking = [];
	$sql = $koneksi->query("
		SELECT b.judul_buku, COUNT(r.id_buku) as total_baca
		FROM tb_riwayat_buku r
		JOIN tb_buku b ON r.id_buku = b.id_buku
		WHERE YEARWEEK(r.tanggal, 1) = YEARWEEK(CURDATE(), 1)
		GROUP BY r.id_buku
		ORDER BY total_baca DESC
		LIMIT 5
	");

	while ($data = $sql->fetch_assoc()) {
		$ranking[] = $data;
	}
?>



<!-- Content Header (Page header) -->
<section class="content-header">
	<h1>
		Dashboard
		<small>Administrator</small>
	</h1>
</section>

<!-- Main content -->
<section class="content">
	<!-- Small boxes (Stat box) -->
	<div class="row">

		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-primary">
				<div class="inner">
					<h2>
						<b>
							<?= $buku; ?>
						</b>
					</h2>

					<p>Buku</p>
				</div>
				<div class="icon">
					<i class="ion-ios-book"></i>
				</div>
				<a href="?page=MyApp/data_buku" class="small-box-footer">More info
					<i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-green">
				<div class="inner">
					<h2>
						<b>
							<?= $agt; ?>
						</b>
					</h2>

					<p>Anggota</p>
				</div>
				<div class="icon">
					<i class="ion-person-stalker"></i>
				</div>
				<a href="?page=MyApp/data_agt" class="small-box-footer">More info
					<i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-yellow">
				<div class="inner">
					<h2>
						<b>
							<?= $siswa; ?>
						</b>
					</h2>

					<p>Siswa</p>
				</div>
				<div class="icon">	
					<i class="ion ion-ribbon-b"></i>
				</div>
				<a href="?page=MyApp/data_siswa" class="small-box-footer">Info</a>


				
			</div>
		</div>

		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-red">
				<div class="inner">
					<h2>
						<b>
							<?= $mhs; ?>
						</b>
					</h2>

					<p>Guru</p>
				</div>
				<div class="icon">
					<i class="ion ion-university"></i>
				</div>
				<a href="?page=MyApp/data_guru" class="small-box-footer">Info</a>

				</a>
			</div>
		</div>
	</div>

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





		


		