<?php
$title = 'Data Penerima BLT';
include 'layout/header.php';

$kriteria = select("SELECT * FROM pm_faktor");
$data_blt = select("SELECT * FROM pm_alternatif");
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Data Alternatif</h1>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <a href="tambahdatapenerimablt.php" class="btn btn-primary mb-3">
            <i class="nav-icon far fa-plus-square"></i> Tambah
          </a>

          <div class="card">
            <div class="card-body">
              <table id="example3" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <?php foreach ($kriteria as $krit): ?>
                      <th><?= htmlspecialchars($krit['faktor']); ?></th>
                    <?php endforeach; ?>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  <?php $no = 1; ?>
                  <?php foreach ($data_blt as $dblt): ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><?= htmlspecialchars($dblt['nama']); ?></td>

                      <?php foreach ($kriteria as $krit): ?>
                        <td class="text-center">
                          <?php
                          $alt_id = $dblt['id_alternatif'];
                          $krit_id = $krit['id_faktor'];

                          if ((int) $krit_id === 8) {
                            // Usia: ambil langsung dari tabel pm_alternatif
                            echo htmlspecialchars($dblt['usia']) . ' Tahun';
                          } else {
                            // Ambil deskripsi dari pm_faktor_nilai
                            $query = "SELECT pfv.nama 
                                      FROM pm_nilai pn
                                      JOIN pm_faktor_nilai pfv 
                                      ON pn.id_faktor_nilai = pfv.id_faktor_nilai
                                      WHERE pn.id_alternatif = $alt_id AND pn.id_faktor = $krit_id
                                      LIMIT 1";

                            $nilai_kriteria = select($query);
                            echo !empty($nilai_kriteria) ? htmlspecialchars($nilai_kriteria[0]['nama']) : '-';
                          }
                          ?>
                        </td>
                      <?php endforeach; ?>

                      <td class="text-center">
                        <a href="ubahdatapenerimablt.php?id_alternatif=<?= $dblt['id_alternatif']; ?>"
                          class="btn btn-secondary btn-sm">
                          <i class="nav-icon fas fa-pen"></i>
                        </a>
                        <a href="hapusdatapenerimablt.php?id_alternatif=<?= $dblt['id_alternatif']; ?>"
                          class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin dihapus??')">
                          <i class="nav-icon fas fa-trash"></i>
                        </a>
                      </td>
                    </tr>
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