<?php
$title = 'Detail Nilai Penerima BLT';

include 'layout/header.php';
include 'config/db.php';

$id_alternatif = (int) $_GET['id_alternatif'];
$id_aspek = (int) $_GET['id_aspek'];

// Ambil data alternatif
$alternatif = mysqli_fetch_assoc(mysqli_query($konek, "SELECT * FROM pm_alternatif WHERE id_alternatif = $id_alternatif"));

// Ambil nama aspek
$aspek = mysqli_fetch_assoc(mysqli_query($konek, "SELECT * FROM pm_aspek WHERE id_aspek = $id_aspek"));

// Ambil semua nilai berdasarkan aspek dan alternatif
$nilai_result = select("
    SELECT f.faktor, pn.nilai, fn.nama AS keterangan
    FROM pm_nilai pn
    LEFT JOIN pm_faktor f ON pn.id_faktor = f.id_faktor
    LEFT JOIN pm_faktor_nilai fn ON pn.id_faktor_nilai = fn.id_faktor_nilai
    WHERE pn.id_alternatif = $id_alternatif AND f.id_aspek = $id_aspek
");
?>

<div class="content-wrapper">

  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Detail Penilaian</h1><br>
          <p><strong>Nama:</strong> <?= htmlspecialchars($alternatif['nama']); ?></p>
          <p><strong>Usia:</strong> <?= htmlspecialchars($alternatif['usia']); ?> tahun</p>
          <p><strong>Aspek:</strong> <?= htmlspecialchars($aspek['aspek']); ?></p>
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
              <table class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>Kriteria</th>
                    <th>Nilai</th>
                    <th>Keterangan</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($nilai_result as $n): ?>
                    <tr>
                      <td><?= htmlspecialchars($n['faktor']); ?></td>
                      <td><?= $n['nilai']; ?></td>
                      <td><?= $n['keterangan'] ?? '-'; ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
              <a href="profile.php" class="btn btn-secondary mt-3">Kembali</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<?php include 'layout/footer.php'; ?>
