<?php
$title = 'Perhitungan';
include 'layout/header.php';

$data_aspek = select("SELECT id_aspek, aspek, bobot_core, bobot_secondary, presentase FROM pm_aspek");
$data_faktor = select("SELECT id_faktor, id_aspek, faktor, target, type FROM pm_faktor");

$aspek_faktor = [];
$profil_ideal = [];
$type_faktor = [];
$nama_faktor = [];

foreach ($data_faktor as $faktor) {
  $aspek_faktor[$faktor['id_aspek']][] = $faktor['id_faktor'];
  $profil_ideal[$faktor['id_faktor']] = $faktor['target'];
  $type_faktor[$faktor['id_faktor']] = $faktor['type'];
  $nama_faktor[$faktor['id_faktor']] = $faktor['faktor'];
}

$query = "SELECT alt.id_alternatif, alt.nama";
foreach ($data_faktor as $faktor) {
  $query .= ", SUM(IF(n.id_faktor={$faktor['id_faktor']}, n.nilai, 0)) AS `{$faktor['faktor']}`";
}
$query .= " FROM pm_alternatif alt 
            LEFT JOIN pm_nilai n ON alt.id_alternatif = n.id_alternatif 
            GROUP BY alt.id_alternatif";
$perhitungan = select($query);

$filter = $_GET['filter_aspek'] ?? '';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-6">
          <h1>Perhitungan</h1>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">

      <!-- Filter -->
      <form method="GET" class="mb-3">
        <div class="form-group row">
          <label for="filter_aspek" class="col-sm-2 col-form-label">Filter</label>
          <div class="col-sm-4">
            <select name="filter_aspek" id="filter_aspek" class="form-control">
              <option value="">-- Tampilkan Semua --</option>
              <?php foreach ($data_aspek as $aspek): ?>
                <option value="<?= $aspek['id_aspek']; ?>" <?= ($filter == $aspek['id_aspek']) ? 'selected' : ''; ?>>
                  <?= $aspek['aspek']; ?>
                </option>
              <?php endforeach; ?>
              <option value="total" <?= ($filter == 'total') ? 'selected' : ''; ?>>Nilai Akhir Total</option>
            </select>
          </div>
          <div class="col-sm-2">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
          </div>
        </div>
      </form>

      <?php if ($filter !== 'total'): ?>
        <?php foreach ($data_aspek as $aspek): ?>
          <?php
          if (!empty($filter) && $filter != $aspek['id_aspek'])
            continue;

          $aspek_id = $aspek['id_aspek'];
          $core_bobot = $aspek['bobot_core'];
          $secondary_bobot = $aspek['bobot_secondary'];
          $presentase = $aspek['presentase'];
          ?>

          <!-- Tabel Aspek -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title"><b><?= $aspek['aspek']; ?></b></h3>
            </div>
            <div class="card-body">
              <table id="hitung1" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <?php foreach ($aspek_faktor[$aspek_id] as $fid): ?>
                      <th><?= $nama_faktor[$fid]; ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1;
                  foreach ($perhitungan as $row): ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><?= $row['nama']; ?></td>
                      <?php foreach ($aspek_faktor[$aspek_id] as $fid): ?>
                        <td><?= $row[$nama_faktor[$fid]]; ?></td>
                      <?php endforeach; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th colspan="2">Profil Ideal</th>
                    <?php foreach ($aspek_faktor[$aspek_id] as $fid): ?>
                      <td class="text-primary"><?= $profil_ideal[$fid]; ?></td>
                    <?php endforeach; ?>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>

          <!-- GAP -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title"><b>Hasil GAP <?= $aspek['aspek']; ?></b></h3>
            </div>
            <div class="card-body">
              <table id="hitung2" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <?php foreach ($aspek_faktor[$aspek_id] as $faktor_id): ?>
                      <th>GAP <?= $nama_faktor[$faktor_id]; ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1;
                  foreach ($perhitungan as $row): ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><?= $row['nama']; ?></td>
                      <?php foreach ($aspek_faktor[$aspek_id] as $faktor_id): ?>
                        <td><?= $row[$nama_faktor[$faktor_id]] - $profil_ideal[$faktor_id]; ?></td>
                      <?php endforeach; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Bobot GAP -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title"><b>Pembobotan GAP <?= $aspek['aspek']; ?></b></h3>
            </div>
            <div class="card-body">
              <table id="hitung3" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <?php foreach ($aspek_faktor[$aspek_id] as $faktor_id): ?>
                      <th>Bobot <?= $nama_faktor[$faktor_id]; ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1;
                  foreach ($perhitungan as $row): ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><?= $row['nama']; ?></td>
                      <?php foreach ($aspek_faktor[$aspek_id] as $faktor_id): ?>
                        <?php
                        $gap = $row[$nama_faktor[$faktor_id]] - $profil_ideal[$faktor_id];
                        $bobot_result = select("SELECT bobot FROM pm_bobot WHERE selisih = {$gap}");
                        $bobot = !empty($bobot_result) ? $bobot_result[0]['bobot'] : 0;
                        ?>
                        <td><?= $bobot; ?></td>
                      <?php endforeach; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Nilai Akhir -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title"><b>Nilai Akhir <?= $aspek['aspek']; ?></b></h3>
            </div>
            <div class="card-body">
              <table id="hitung4" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NCF</th>
                    <th>NSF</th>
                    <th>Total</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1;
                  foreach ($perhitungan as $row): ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><?= $row['nama']; ?></td>

                      <?php
                      $total_cf = 0;
                      $total_sf = 0;
                      $jumlah_cf = 0;
                      $jumlah_sf = 0;

                      foreach ($aspek_faktor[$aspek_id] as $faktor_id):
                        $gap = $row[$nama_faktor[$faktor_id]] - $profil_ideal[$faktor_id];

                        // Ambil nilai bobot dari database
                        $bobot_result = select("SELECT bobot FROM pm_bobot WHERE selisih = {$gap}");
                        $bobot = !empty($bobot_result) ? $bobot_result[0]['bobot'] : 0;

                        // Pisahkan perhitungan Core Factor dan Secondary Factor
                        if ($type_faktor[$faktor_id] == "core") {
                          $total_cf += $bobot;
                          $jumlah_cf++;
                        } else {
                          $total_sf += $bobot;
                          $jumlah_sf++;
                        }
                      endforeach;

                      // Hitung NCF & NSF (hindari pembagian dengan 0)
                      $ncf = ($jumlah_cf > 0) ? $total_cf / $jumlah_cf : 0;
                      $nsf = ($jumlah_sf > 0) ? $total_sf / $jumlah_sf : 0;

                      // Hitung Total Akhir
                      $core_bobot = $aspek['bobot_core'] / 100;
                      $secondary_bobot = $aspek['bobot_secondary'] / 100;

                      $total_nilai = (($ncf * $core_bobot) + ($nsf * $secondary_bobot));
                      ?>

                      <td><?= substr($ncf, 0, strpos($ncf, '.') + 8); ?></td>
                      <td><?= substr($nsf, 0, strpos($nsf, '.') + 8); ?></td>
                      <td><?= substr($total_nilai, 0, strpos($total_nilai, '.') + 8); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>

              </table>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

      <?php if ($filter == '' || $filter == 'total'): ?>
        <!-- Nilai Akhir Total -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title"><b>Nilai Akhir Total</b></h3>
          </div>
          <div class="card-body">
            <table id="hitung5" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Alternatif</th>
                  <th>Nilai Akhir</th>
                </tr>
              </thead>
              <tbody>
                <?php
                foreach ($perhitungan as $key => $row) {
                  $total_nilai_akhir = 0;
                  foreach ($data_aspek as $aspek) {
                    $aspek_id = $aspek['id_aspek'];
                    $core_bobot = $aspek['bobot_core'] / 100;
                    $secondary_bobot = $aspek['bobot_secondary'] / 100;
                    $presentase = $aspek['presentase'] / 100;

                    $cf = $sf = $jcf = $jsf = 0;
                    foreach ($aspek_faktor[$aspek_id] as $fid) {
                      $gap = $row[$nama_faktor[$fid]] - $profil_ideal[$fid];
                      $bobot = select("SELECT bobot FROM pm_bobot WHERE selisih = {$gap}");
                      $nilai = !empty($bobot) ? $bobot[0]['bobot'] : 0;
                      if ($type_faktor[$fid] == 'core') {
                        $cf += $nilai;
                        $jcf++;
                      } else {
                        $sf += $nilai;
                        $jsf++;
                      }
                    }

                    $ncf = $jcf > 0 ? $cf / $jcf : 0;
                    $nsf = $jsf > 0 ? $sf / $jsf : 0;
                    $total_nilai_akhir += (($ncf * $core_bobot) + ($nsf * $secondary_bobot)) * $presentase;
                  }

                  $perhitungan[$key]['nilai_akhir'] = $total_nilai_akhir;

                  $cek = mysqli_query($konek, "SELECT COUNT(*) AS total FROM pm_ranking WHERE id_alternatif = {$row['id_alternatif']}");
                  $cek_result = mysqli_fetch_assoc($cek);
                  $query = ($cek_result['total'] > 0)
                    ? "UPDATE pm_ranking SET nilai_akhir = {$total_nilai_akhir} WHERE id_alternatif = {$row['id_alternatif']}"
                    : "INSERT INTO pm_ranking (id_alternatif, nilai_akhir) VALUES ({$row['id_alternatif']}, {$total_nilai_akhir})";
                  mysqli_query($konek, $query);
                }

                mysqli_close($konek);

                $ranking = 1;
                foreach ($perhitungan as $row): ?>
                  <tr>
                    <td><?= $ranking++; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= substr($row['nilai_akhir'], 0, strpos($row['nilai_akhir'], '.') + 8); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <a href="hasil.php" class="btn btn-secondary mt-2"><i class="nav-icon far fa-paper"></i> Hasil</a>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </section>
</div>

<?php include 'layout/footer.php'; ?>