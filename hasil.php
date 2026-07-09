<?php
$title = 'Hasil Perhitungan';
include 'layout/header.php';

// Ambil data peringkat dari database
$hasil_ranking = select("SELECT r.id_alternatif, a.nama, r.nilai_akhir 
                        FROM pm_ranking r 
                        JOIN pm_alternatif a ON r.id_alternatif = a.id_alternatif 
                        ORDER BY r.nilai_akhir DESC");

?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Ranking</h1>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <table id="example1" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>Ranking</th>
                    <th>Nama Alternatif</th>
                    <th>Keterangan</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $ranking = 1;
                  foreach ($hasil_ranking as $row):
                    $keterangan = ($ranking <= 56) ? "Layak" : "-";
                    ?>
                    <tr>
                      <td><?= $ranking; ?></td>
                      <td><?= $row['nama']; ?></td>
                      <td><?= $keterangan; ?></td>
                    </tr>
                    <?php $ranking++; ?>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include 'layout/footer.php'; ?>