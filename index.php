<?php
// Memanggil/menghubungkan database
include 'config/db.php';

// Input title halaman
$title = 'SPK Penentuan Penerima BLT';

// Memanggil/menggabungkan dengan header
include 'layout/header.php';
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-12">
          <h1 class="m-0" style="color: #1b4965; font-weight: bold;">
            Selamat Datang di BLT Desa Kalasey Satu, <?= isset($_SESSION['nama_admin']) ? $_SESSION['nama_admin'] : 'Admin'; ?>!
          </h1>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content-header -->

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Row 1 -->
      <div class="row">
        <!-- Aspek -->
        <div class="col-lg-4 col-md-6 col-12">
          <div class="small-box">
            <div class="inner" style="color: #1b4965;">
              <h3>
                <i class="nav-icon fas fa-chart-pie"></i>
                <?php
                $data_aspek = mysqli_query($konek, "SELECT * FROM pm_aspek");
                echo mysqli_num_rows($data_aspek);
                ?>
              </h3>
              <p>Aspek</p>
            </div>
            <a href="aspek.php" class="small-box-footer">Selengkapnya <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Kriteria -->
        <div class="col-lg-4 col-md-6 col-12">
          <div class="small-box">
            <div class="inner" style="color: #1b4965;">
              <h3>
                <i class="nav-icon fas fa-list"></i>
                <?php
                $data_kriteria = mysqli_query($konek, "SELECT * FROM pm_faktor");
                echo mysqli_num_rows($data_kriteria);
                ?>
              </h3>
              <p>Kriteria</p>
            </div>
            <a href="kriteria.php" class="small-box-footer">Selengkapnya <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Sub Kriteria -->
        <div class="col-lg-4 col-md-6 col-12">
          <div class="small-box">
          <div class="inner" style="color: #1b4965;">
          <h3>
                <i class="nav-icon fas fa-indent"></i>
                <?php
                $data_sub_kriteria = mysqli_query($konek, "SELECT * FROM pm_faktor_nilai");
                echo mysqli_num_rows($data_sub_kriteria);
                ?>
              </h3>
              <p>Sub Kriteria</p>
            </div>
            <a href="subkriteria.php" class="small-box-footer">Selengkapnya <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>
      <!-- /.row -->

      <!-- Row 2 -->
      <div class="row mt-3">
        <!-- Data Penerima BLT -->
        <div class="col-lg-4 col-md-6 col-12">
          <div class="small-box">
          <div class="inner" style="color: #1b4965;">
          <h3>
                <i class="nav-icon fas fa-address-book"></i>
                <?php
                $data_blt = mysqli_query($konek, "SELECT * FROM pm_alternatif");
                echo mysqli_num_rows($data_blt);
                ?>
              </h3>
              <p>Data Alternatif</p>
            </div>
            <a href="datapenerimablt.php" class="small-box-footer">Selengkapnya <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Hasil Laporan -->
        <div class="col-lg-4 col-md-6 col-12">
          <div class="small-box">
            <div class="inner" style="color: #1b4965;">
              <h3><i class="nav-icon fas fa-print"></i></h3>
              <p>Ranking</p>
            </div>
            <a href="hasil.php" class="small-box-footer">Selengkapnya <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>
      <!-- /.row -->
    </div>
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- Menggabungkan dengan footer -->
<?php include 'layout/footer.php'; ?>
