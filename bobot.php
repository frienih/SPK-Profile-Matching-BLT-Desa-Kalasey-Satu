<?php
// input title halaman
$title = 'Bobot';

// include dengan header
include 'layout/header.php';
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Bobot</h1>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Bobot Nilai Gap</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="bobot" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>selisih</th>
                    <th>Bobot</th>
                    <th>Keterangan Bobot</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td>
                    <td>-4</td>
                    <td>1</td>
                    <td>Kurang Empat Tingkat</td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td>-3</td>
                    <td>2</td>
                    <td>Kurang Tiga Tingkat</td>
                  </tr>
                  <tr>
                    <td>3</td>
                    <td>-2</td>
                    <td>3</td>
                    <td>Kurang Dua Tingkat</td>
                  </tr>
                  <tr>
                    <td>4</td>
                    <td>-1</td>
                    <td>4</td>
                    <td>Kurang Satu Tingkat</td>
                  </tr>
                  <tr>
                    <td>5</td>
                    <td>0</td>
                    <td>5</td>
                    <td>Tidak Ada Selisih</td>
                  </tr>
                  <tr>
                    <td>6</td>
                    <td>1</td>
                    <td>4.5</td>
                    <td>Lebih Satu Tingkat</td>
                  </tr>
                  <tr>
                    <td>7</td>
                    <td>2</td>
                    <td>3.5</td>
                    <td>Lebih Dua Tingkat</td>
                  </tr>
                  <tr>
                    <td>8</td>
                    <td>3</td>
                    <td>2.5</td>
                    <td>Lebih Tiga Tingkat</td>
                  </tr>
                  <tr>
                    <td>9</td>
                    <td>4</td>
                    <td>1.5</td>
                    <td>Lebih Empat Tingkat</td>
                  </tr>
                </tbody>

              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Skala Penilaian</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="bobot2" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>Nilai</th>
                    <th>Keterangan</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td>
                    <td>Sangat Kurang</td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td>Kurang</td>
                  </tr>
                  <tr>
                    <td>3</td>
                    <td>Cukup</td>
                  </tr>
                  <tr>
                    <td>4</td>
                    <td>Baik</td>
                  </tr>
                  <tr>
                    <td>5</td>
                    <td>Sangat Baik</td>
                  </tr>
                </tbody>
              </table>
              <a href="index.php" class="btn btn-secondary mt-2"><i class="nav-icon far fa-paper"></i>Kembali</a>
            </div>
            <!-- /.card-body -->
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
// include dengan footer
include 'layout/footer.php';
?>