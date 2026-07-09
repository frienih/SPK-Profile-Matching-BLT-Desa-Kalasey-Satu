<?php
// Input title halaman
$title = 'Penilaian Penerima BLT';

// Include header
include 'layout/header.php';

// Ambil daftar aspek & faktor dari database
$aspek_list = select("SELECT * FROM pm_aspek");
$faktor_list = select("SELECT * FROM pm_faktor ORDER BY id_aspek, faktor ASC");

// Fungsi untuk ambil data nilai dari pm_nilai, berdasarkan aspek
function getAspekData($id_aspek, $faktor_list)
{
  $query = "SELECT alt.id_alternatif, alt.nama";

  // Tambahkan kolom untuk tiap faktor dalam aspek yang sesuai
  foreach ($faktor_list as $f) {
    if ($f['id_aspek'] == $id_aspek) {
      $query .= ", MAX(IF(pn.id_faktor = {$f['id_faktor']}, pn.nilai, NULL)) AS faktor_{$f['id_faktor']}";
    }
  }

  $query .= " FROM pm_alternatif alt
                LEFT JOIN pm_nilai pn ON alt.id_alternatif = pn.id_alternatif
                GROUP BY alt.id_alternatif, alt.nama";

  return select($query);
}
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Penilaian</h1>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">

          <!-- Loop setiap aspek -->
          <?php foreach ($aspek_list as $aspek): ?>
            <?php $aspek_data = getAspekData($aspek['id_aspek'], $faktor_list); ?>

            <div class="card">
              <div class="card-header">
                <h3 class="card-title"><b>Aspek <?= htmlspecialchars($aspek['aspek']); ?></b></h3>
              </div>
              <div class="card-body">
                <table id="aspek_<?= $aspek['id_aspek']; ?>" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Nama</th>
                      <?php foreach ($faktor_list as $f): ?>
                        <?php if ($f['id_aspek'] == $aspek['id_aspek']): ?>
                          <th><?= htmlspecialchars($f['faktor']); ?></th>
                        <?php endif; ?>
                      <?php endforeach; ?>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($aspek_data as $data): ?>
                      <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($data['nama']); ?></td>

                        <!-- Tampilkan nilai untuk setiap faktor -->
                        <?php foreach ($faktor_list as $f): ?>
                          <?php if ($f['id_aspek'] == $aspek['id_aspek']): ?>
                            <?php $key = 'faktor_' . $f['id_faktor']; ?>
                            <td>
                              <?= isset($data[$key]) && $data[$key] !== null ? $data[$key] : '<span class="text-muted">Belum Dinilai</span>'; ?>
                            </td>
                          <?php endif; ?>
                        <?php endforeach; ?>

                        <td class="text-center">
                          <a href="detail_nilai.php?id_alternatif=<?= $data['id_alternatif']; ?>&id_aspek=<?= $aspek['id_aspek']; ?>"
                            class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
</div>

<?php
// Include footer
include 'layout/footer.php';
?>