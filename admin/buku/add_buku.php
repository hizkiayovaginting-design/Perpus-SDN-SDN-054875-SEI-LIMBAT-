<?php
$tanggal = date("Y-m-d");
//kode
  
$carikode = mysqli_query($koneksi,"SELECT id_buku FROM tb_buku order by id_buku desc");
$datakode = mysqli_fetch_array($carikode);
$kode = $datakode['id_buku'];
$urut = substr($kode, 1, 3);
$tambah = (int) $urut + 1;

if (strlen($tambah) == 1){
    $format = "B"."00".$tambah;
} else if (strlen($tambah) == 2){
    $format = "B"."0".$tambah;
} else if (strlen($tambah) == 3){ // Perbaikan: menggunakan 'else if' jika ada kondisi spesifik
    $format = "B".$tambah;
} else { // Tambahan: untuk kasus panjang string selain 1, 2, atau 3
    $format = "B".$tambah; // Atau logika lain sesuai kebutuhan Anda
}
?>

<section class="content-header">
	<h1>
		Master Data
		<small>Data Buku</small>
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
					<h3 class="box-title">Tambah Buku</h3>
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
							<label>ID Buku</label>
							<input type="text" name="id_buku" id="id_buku" class="form-control" value="<?php echo $format; ?>"
							 readonly/>
						</div>

						<div class="form-group">
							<label>Judul Buku</label>
							<input type="text" name="judul_buku" id="judul_buku" class="form-control" placeholder="Judul Buku">
						</div>

						<div class="form-group">
							<label>Deskripsi</label>
							<textarea name="deskripsi" id="deskripsi" class="form-control" placeholder="Deskripsi Buku"></textarea>

						<div class="form-group">
							<label>Penerbit</label>
							<input type="text" name="penerbit" id="penerbiit" class="form-control" placeholder="Penerbit">
						</div>

						<div class="form-group">
							<label>Penulis</label>
							<input type="text" name="penulis" id="penulis" class="form-control" placeholder="Penulis">

						<div class="form-group">
							<label>ISBN</label>
							<input type="text" name="isbn" id="isbn" class="form-control" placeholder="ISBN">
						</div>

						<div class="form-group">
							<label>Tanggal Terbit</label>
							<input type="date" name="tanggal_terbit" id="tanggal_terbit" class="form-control" placeholder="Tanggal Terbit">
						</div>

						<div class="form-group">
							<label>Mapel</label>
							<input type="text" name="mapel" id="mapel" class="form-control" placeholder="Mapel">
						</div>

						<div class="form-group">
    						<label>Akses Buku</label>
    						<select name="akses" class="form-control">
        						<option value="semua" selected>Semua</option>
        						<option value="guru">Guru</option>
        						<option value="siswa">Siswa</option>
    						</select>
						</div>

						<div class="form-group" id="form_kelas" style="display: none;">
							<label>Kelas (khusus akses siswa)</label>
							<select name="kelas" class="form-control">
								<option value="">-- Pilih Kelas --</option>
								<option value="Kelas 1">Kelas 1</option>
								<option value="Kelas 2">Kelas 2</option>
								<option value="Kelas 3">Kelas 3</option>
								<option value="Kelas 4">Kelas 4</option>
								<option value="Kelas 5">Kelas 5</option>
								<option value="Kelas 6">Kelas 6</option>
							</select>
						</div>





						<div class="form-group">
							<label for="exampleInputFile">Upload Buku</label>
							<input type="file" name="file_buku" id="file_buku">
							<p class="help-block">
								<font color="red">Format file .Pdf"</p>
						</div>

					</div>
					<!-- /.box-body -->

					<div class="box-footer">
						<input type="submit" name="Simpan" value="Simpan" class="btn btn-info">
						<a href="?page=MyApp/data_buku" class="btn btn-warning">Batal</a>
					</div>
				</form>
			</div>
			<!-- /.box -->
</section>




<script>
document.querySelector('[name="akses"]').addEventListener('change', function () {
	const kelasForm = document.getElementById('form_kelas');
	if (this.value === 'siswa') {
		kelasForm.style.display = 'block';
	} else {
		kelasForm.style.display = 'none';
	}
});
</script>

<?php
	$sumber = @$_FILES['file_buku']['tmp_name'];
	$target = 'pdf/';
	$nama_file = @$_FILES['file_buku']['name'];
	$pindah = move_uploaded_file($sumber, $target.$nama_file);

    if (isset ($_POST['Simpan'])){
		
		if(!empty($sumber)){
        $sql_simpan = "INSERT INTO tb_buku (id_buku,judul_buku,deskripsi,penerbit,penulis,isbn,tanggal_terbit,mapel,tgl,file_buku,akses,kelas) VALUES (
   			'".$_POST['id_buku']."',
  			'".$_POST['judul_buku']."',
  			'".$_POST['deskripsi']."',
  			'".$_POST['penerbit']."',
  			'".$_POST['penulis']."',
  			'".$_POST['isbn']."',
  			'".$_POST['tanggal_terbit']."',
 			'".$_POST['mapel']."',
  			'".$tanggal."',
  			'".$nama_file."',
  			'".$_POST['akses']."',
  			'".($_POST['kelas'] ?? 0)."')";

        $query_simpan = mysqli_query($koneksi, $sql_simpan);
        mysqli_close($koneksi);

    if ($query_simpan){

      echo "<script>
      Swal.fire({title: 'Tambah Data Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
      }).then((result) => {
          if (result.value) {
              window.location = 'index.php?page=MyApp/data_buku';
          }
      })</script>";
      }else{
      echo "<script>
      Swal.fire({title: 'Tambah Data Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
      }).then((result) => {
          if (result.value) {
              window.location = 'index.php?page=MyApp/add_buku';
          }
	  })</script>";
		}
		}elseif(empty($sumber)){
		echo "<script>
		Swal.fire({title: 'Gagal, File Buku Kosong',text: '',icon: 'error',confirmButtonText: 'OK'
		}).then((result) => {
			if (result.value) {
				window.location = 'index.php?page=MyApp/add_buku';
			}
		})</script>";}}

