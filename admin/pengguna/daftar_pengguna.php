<?php
include 'inc/koneksi.php';
// Fetch active members who are Guru or Siswa
$sql_members = $koneksi->query("SELECT id_anggota, nama, jenis_anggota FROM tb_anggota WHERE jenis_anggota IN ('Guru', 'Siswa')");
$members = [];
while ($row = $sql_members->fetch_assoc()) {
	$members[] = $row;
}
?>

<section class="content-header">
	<h1>
		Daftar Anggota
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
		<div class="box-body">
			<div class="table-responsive">
				<table id="example1" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>No</th>
							<th>ID Anggota</th>
							<th>Nama</th>
							<th>Jenis Anggota</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($members as $member):
						?>
						<tr>
							<td><?= $no++; ?></td>
							<td><?= htmlspecialchars($member['id_anggota']); ?></td>
							<td><?= htmlspecialchars($member['nama']); ?></td>
							<td><?= htmlspecialchars($member['jenis_anggota']); ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</section>
<script>
	$(function () {
		$("#example1").DataTable();
	});
</script>
