<?php
// title
$title = 'Tambah Aspek';

// include header
include 'layout/header.php';

// Cek apakah tombol tambah ditekan berhasil atau tidak
if (isset($_POST['submit'])) {
  $hasil = tambah_aspek($_POST);

  if ($hasil > 0) {
      echo "<script>
          alert('Aspek berhasil ditambahkan!');
          document.location.href = 'aspek.php';
      </script>";
  } elseif ($hasil == -1) {
      echo "<script>
          alert('Bobot Core dan Secondary harus total 100%!');
          document.location.href = 'tambahaspek.php';
      </script>";
  } elseif ($hasil == -2) {
      echo "<script>
          alert('Total presentase aspek tidak boleh lebih dari 100%!');
          document.location.href = 'tambahaspek.php';
      </script>";
  } else {
      echo "<script>
          alert('Aspek gagal ditambahkan! Periksa kembali input Anda.');
          document.location.href = 'tambahaspek.php';
      </script>";
  }
}


?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>FORM TAMBAH ASPEK</h1>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Form Tambah</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form action="" method="post">
              <div class="card-body">
                <!-- Nama Aspek -->
                <div class="form-group">
                  <label for="aspek">Nama Aspek</label>
                  <input type="text" name="aspek" class="form-control" id="aspek" placeholder="Masukkan Nama Aspek" required>
                </div>
                <!-- Presentase -->
                <div class="form-group">
                  <label for="presentase">Presentase (%)</label>
                  <input type="number" name="presentase" class="form-control" id="presentase" placeholder="Masukkan Presentase" required min="0" max="100">
                </div>
                <!-- Core Factor -->
                <div class="form-group">
                  <label for="bobot_core">Core Factor (%)</label>
                  <input type="number" name="bobot_core" class="form-control" id="bobot_core" placeholder="Masukkan Core Factor" required min="0" max="100">
                </div>
                <!-- Secondary Factor -->
                <div class="form-group">
                  <label for="bobot_secondary">Secondary Factor (%)</label>
                  <input type="number" name="bobot_secondary" class="form-control" id="bobot_secondary" placeholder="Masukkan Secondary Factor" required min="0" max="100">
                </div>
              </div>
              <!-- /.card-body -->
              <!-- submit -->
              <div class="card-footer">
                <button type="submit" name="submit" class="btn btn-primary">Simpan</button> |
                <a href="aspek.php" name="reset" class="btn btn-warning mr-1">Batal</a>
              </div>
            </form>
            <!-- /.form -->
          </div>
          <!-- /.card -->

        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php
// include footer
include 'layout/footer.php';
?>