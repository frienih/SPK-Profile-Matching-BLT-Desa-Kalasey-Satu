<?php
// title
$title = 'Tambah Data Sub Kriteria';

// include header
include 'layout/header.php';

// Cek apakah tombol tambah ditekan berhasil atau tidak
if (isset($_POST['submit'])) {
  $hasil = tambah_subkriteria($_POST);

  if ($hasil > 0) {
      echo "<script>
          alert('Sub Kriteria berhasil ditambahkan!');
          document.location.href = 'subkriteria.php';
          </script>";
  } elseif ($hasil == -1) {
      echo "<script>
          alert('Harap pilih kriteria terlebih dahulu!');
          document.location.href = 'tambahsubkriteria.php';
          </script>";
  } else {
      echo "<script>
          alert('Sub Kriteria gagal ditambahkan! Periksa kembali input Anda.');
          document.location.href = 'tambahsubkriteria.php';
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
          <h1>FORM TAMBAH DATA SUB KRITERIA</h1>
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
                <!-- aspek -->
                <div class="form-group">
                  <label for="Kriteria">Kriteria</label>
                  <select name="faktor" id="faktor" class="form-control select2bs4" required>
                    <Option selected="selected">Pilih Kriteria</Option>
                    <?php
                    $data_kriteria = select("SELECT * FROM pm_faktor");
                    ?>
                    <?php foreach ($data_kriteria as $dk) : ?>
                      <option value="<?= $dk['id_faktor']; ?>"><?= $dk['faktor']; ?></option>
                    <?php endforeach; ?>

                  </select>
                </div>

                <!-- Sub Kriteria -->
                <div class="form-group">
                  <label for="faktor_nilai">Sub Kriteria</label>
                  <input type="text" name="faktor_nilai" id="faktor_nilai" class="form-control" placeholder="Masukan Sub Kriteria" required>
                </div>

                <!-- Nilai -->
                <div class="form-group">
                  <label for="nilai">Nilai</label>
                  <input type="number" name="nilai" id="nilai" class="form-control" placeholder="Masukan Nilai" min="1" max="5" required>
                </div>
              </div>
              <!-- /.card-body -->
              <!-- submit -->
              <div class="card-footer">
                <button type="submit" name="submit" class="btn btn-primary">Simpan</button> |
                <a href="subkriteria.php" name="reset" class="btn btn-warning mr-1">Batal</a>
              </div>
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