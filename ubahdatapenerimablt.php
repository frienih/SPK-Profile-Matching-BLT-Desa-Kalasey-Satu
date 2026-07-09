<?php
// Input title halaman
$title = 'Ubah Data Penerima BLT';

// Include header
include 'layout/header.php';

// Ambil ID penerima dari parameter URL
$id_alternatif = isset($_GET['id_alternatif']) ? (int) $_GET['id_alternatif'] : null;

// Ambil data penerima
$query_penerima = "SELECT * FROM pm_alternatif WHERE id_alternatif = $id_alternatif";
$result_penerima = mysqli_query($konek, $query_penerima);
$penerima = mysqli_fetch_assoc($result_penerima);

// Jika tidak ditemukan data
if (!$penerima) {
  echo "<script>alert('Data tidak ditemukan!'); window.location.href = 'datapenerimablt.php';</script>";
  exit;
}

// Ambil data faktor
$kriteria = select("SELECT * FROM pm_faktor");

// Ambil nilai faktor dari pm_nilai
$query_nilai = "SELECT * FROM pm_nilai WHERE id_alternatif = $id_alternatif";
$result_nilai = mysqli_query($konek, $query_nilai);

// Simpan nilai faktor ke dalam array
$nilai_faktor = [];
$id_faktor_nilai_terpilih = [];
while ($row = mysqli_fetch_assoc($result_nilai)) {
  $nilai_faktor[$row['id_faktor']] = $row['nilai'];
  $id_faktor_nilai_terpilih[$row['id_faktor']] = $row['id_faktor_nilai'];
}
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Ubah Data Alternatif</h1>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Form Ubah Data</h3>
            </div>

            <!-- Form Start -->
            <form action="ubah_datapenerimablt_action.php" method="POST">
              <div class="card-body">
                <input type="hidden" name="id_alternatif" value="<?= $id_alternatif ?>">

                <div class="form-group">
                  <label for="nama">Nama</label>
                  <input type="text" name="nama" class="form-control"
                    value="<?= htmlspecialchars($penerima['nama']); ?>" required>
                </div>

                <!-- Input Dinamis Berdasarkan Faktor -->
                <?php foreach ($kriteria as $krit): ?>
                  <div class="form-group">
                    <label><?= htmlspecialchars($krit['faktor']); ?></label>

                    <?php if ((int) $krit['id_faktor'] === 10): ?>
                      <!-- Dropdown untuk Status Penerima Bantuan Lain -->
                      <select name="nilai_<?= $krit['id_faktor']; ?>" class="form-control" required>
                        <option value="">Pilih Status</option>
                        <option value="2" <?= ($nilai_faktor[$krit['id_faktor']] ?? '') == '2' ? 'selected' : ''; ?>>Tidak
                        </option>
                        <option value="1" <?= ($nilai_faktor[$krit['id_faktor']] ?? '') == '1' ? 'selected' : ''; ?>>Ya
                        </option>
                      </select>

                    <?php elseif ((int) $krit['id_faktor'] === 8): ?>
                      <!-- Input manual untuk Usia, ambil dari pm_alternatif -->
                      <input type="number" name="nilai_<?= $krit['id_faktor']; ?>" class="form-control"
                        placeholder="Masukkan usia" min="0" required
                        value="<?= htmlspecialchars($penerima['usia'] ?? ''); ?>">

                    <?php elseif ((int) $krit['id_faktor'] === 12): ?>
                      <!-- Dropdown untuk Status Pendidikan -->
                      <select name="nilai_<?= $krit['id_faktor']; ?>" class="form-control" required>
                        <option value="">Pilih Status Pendidikan</option>
                        <?php
                        $pendidikan = select("SELECT * FROM pm_faktor_nilai WHERE id_faktor = 12 ORDER BY nilai DESC");
                        foreach ($pendidikan as $row): ?>
                          <option value="<?= htmlspecialchars($row['id_faktor_nilai']); ?>"
                            <?= ($id_faktor_nilai_terpilih[$krit['id_faktor']] ?? '') == $row['id_faktor_nilai'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($row['nama']); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>

                    <?php else: ?>
                      <!-- Dropdown menampilkan deskripsi nilai -->
                      <select name="nilai_<?= $krit['id_faktor']; ?>" class="form-control" required>
                        <option value="">Pilih <?= htmlspecialchars($krit['faktor']); ?></option>
                        <?php
                        $faktor_nilai = select("SELECT * FROM pm_faktor_nilai WHERE id_faktor = '" . $krit['id_faktor'] . "'");
                        foreach ($faktor_nilai as $nilai):
                          ?>
                          <option value="<?= htmlspecialchars($nilai['nilai']); ?>" <?= ($nilai_faktor[$krit['id_faktor']] ?? '') == $nilai['nilai'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($nilai['nama']); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    <?php endif; ?>

                  </div>
                <?php endforeach; ?>
              </div>

              <div class="card-footer">
                <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button> |
                <a href="datapenerimablt.php" class="btn btn-warning">Batal</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php
include 'layout/footer.php';
?>