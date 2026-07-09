<?php
// input title halaman
$title = 'Tambah Data Penerima BLT';

// include header
include 'layout/header.php';

// Ambil data faktor dari database
$kriteria = select("SELECT * FROM pm_faktor");

// Jika tombol submit ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['nilai_10']) && $_POST['nilai_10'] == '1') {
    echo "<script>
            alert('Penerima sudah menerima bantuan lain. Data tidak dapat disimpan!');
          </script>";
  } else {
    $result = tambah_penerimablt($_POST);
    if ($result === -1) {
      echo "<script>
              alert('Nama Penerima sudah terdaftar! Silakan periksa kembali.');
              window.location.href = 'tambahdatapenerimablt.php';
            </script>";
    } elseif ($result > 0) {
      echo "<script>
              alert('Data alternatif berhasil ditambahkan!');
              window.location.href = 'datapenerimablt.php';
            </script>";
    } else {
      echo "<script>
              alert('Data alternatif gagal ditambahkan!');
              window.location.href = 'tambahdatapenerimablt.php';
            </script>";
    }
  }
}
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Tambah Data Alternatif</h1>
        </div>
      </div>
    </div>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Form Tambah Data</h3>
            </div>
            <!-- Form Start -->
            <form method="POST">
              <div class="card-body">
                <div class="form-group">
                  <label for="nama">Nama</label>
                  <input type="text" name="nama" class="form-control" required>
                </div>

                <!-- Input Dinamis Berdasarkan Faktor -->
                <?php foreach ($kriteria as $krit): ?>
                  <div class="form-group">
                    <label><?= htmlspecialchars($krit['faktor']); ?></label>

                    <?php if ((int) $krit['id_faktor'] === 10): ?>
                      <!-- Dropdown untuk Status Penerima Bantuan Lain -->
                      <select name="nilai_<?= $krit['id_faktor']; ?>" class="form-control" required>
                        <option value="">Pilih S1-Status Penerima Bantuan Lain</option>
                        <option value="2">Tidak</option>
                        <option value="1">Ya</option>
                      </select>

                    <?php elseif ((int) $krit['id_faktor'] === 8): ?>
                      <!-- Input manual untuk Usia -->
                      <input type="number" name="nilai_<?= $krit['id_faktor']; ?>" class="form-control"
                        placeholder="Masukkan usia" min="0" required>

                    <?php elseif ((int) $krit['id_faktor'] === 12): ?>
                      <!-- Dropdown untuk Status Pendidikan -->
                      <select name="nilai_12" class="form-control" required>
                        <option value="">Pilih S3- Status Pendidikan</option>
                        <?php
                        $pendidikan = mysqli_query($konek, "SELECT * FROM pm_faktor_nilai WHERE id_faktor = 12 ORDER BY nilai DESC");
                        while ($row = mysqli_fetch_assoc($pendidikan)) {
                          echo '<option value="' . $row['id_faktor_nilai'] . '">' . $row['nama'] . '</option>';
                        }
                        ?>
                      </select>
                      </select>

                    <?php else: ?>
                      <!-- Dropdown menampilkan deskripsi, simpan kode singkat -->
                      <select name="nilai_<?= $krit['id_faktor']; ?>" class="form-control" required>
                        <option value="">Pilih <?= htmlspecialchars($krit['faktor']); ?></option>
                        <?php
                        // Ambil nilai-nilai faktor dari tabel pm_faktor_nilai
                        $faktor_nilai = select("SELECT * FROM pm_faktor_nilai WHERE id_faktor = '" . $krit['id_faktor'] . "'");
                        foreach ($faktor_nilai as $nilai):
                          ?>
                          <option value="<?= htmlspecialchars($nilai['nilai']); ?>">
                            <?= htmlspecialchars($nilai['nama']); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    <?php endif; ?>

                  </div>
                <?php endforeach; ?>
              </div>
              <!-- Submit Button -->
              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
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
// include footer
include 'layout/footer.php';
?>