<?php
// title
$title = 'Tambah Profil';

// include header
include 'layout/header.php';

// Cek apakah form disubmit
if (isset($_POST['submit'])) {
  $id_alternatif = $_POST['nama'] ?? ''; // Pastikan tidak undefined
  $id_aspek = $_POST['aspek'] ?? '';

  // Validasi: Alternatif dan Aspek harus dipilih
  if (empty($id_alternatif) || empty($id_aspek)) {
      echo "<script>
          alert('Harap pilih alternatif dan aspek!');
          document.location.href = 'tambahprofile.php';
          </script>";
      exit;
  }

  // Cek apakah data sudah ada untuk alternatif & aspek ini
  $cekData = select("SELECT * FROM pm_sample WHERE id_alternatif = '$id_alternatif' AND id_aspek = '$id_aspek'");
  
  if (!empty($cekData)) {
      echo "<script>
          alert('Data untuk alternatif ini pada aspek yang dipilih sudah ada! Silakan edit data yang sudah ada.');
          document.location.href = 'profile.php';
          </script>";
      exit;
  }

  // Tambahkan data ke database
  if (tambah_profile($_POST) > 0) {
      echo "<script>
          alert('Data penilaian berhasil ditambahkan!');
          document.location.href = 'profile.php';
          </script>";
  } else {
      echo "<script>
          alert('Data penilaian gagal ditambahkan! Periksa kembali input Anda.');
          document.location.href = 'tambahprofile.php';
          </script>";
  }
}
?>

<section>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>FORM TAMBAH PENILAIAN</h1>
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
                <h3 class="card-title">Form Tambah</h3>
              </div>
              <form action="" method="post">
                <div class="card-body">
                  <!-- Pilih Nama -->
                  <div class="form-group">
                    <label for="nama">Nama</label>
                    <select name="nama" id="nama" class="form-control select2bs4" required>
                      <option selected="selected" disabled>Pilih Nama</option>
                      <?php
                      $data_blt = select("SELECT * FROM pm_alternatif");
                      foreach ($data_blt as $dblt): ?>
                        <option value="<?= $dblt['id_alternatif']; ?>"><?= $dblt['nama']; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <!-- Pilih Aspek -->
                  <div class="form-group">
                    <label for="aspek">Aspek</label>
                    <select name="aspek" id="aspek" class="form-control select2bs4" required
                      onchange="tampilkanKriteria()">
                      <option selected="selected" disabled>Pilih Aspek</option>
                      <?php
                      $data_aspek = select("SELECT * FROM pm_aspek");
                      foreach ($data_aspek as $da): ?>
                        <option value="<?= $da['id_aspek']; ?>"><?= $da['aspek']; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <!-- Tabel Kriteria & Nilai -->
                  <div class="form-group">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>Kriteria</th>
                          <th>Nilai</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $data_kriteria = select("SELECT * FROM pm_faktor");
                        foreach ($data_kriteria as $dk): ?>
                          <tr class="kriteria aspek-<?= $dk['id_aspek']; ?>" style="display: none;">
                            <td><?= $dk['faktor']; ?></td>
                            <td>
                              <!-- Input hidden default 0 -->
                              <input type="hidden" name="nilai[<?= $dk['id_faktor']; ?>]" value="">
                              <select name="nilai[<?= $dk['id_faktor']; ?>]"
                                class="form-control nilai-kriteria aspek-<?= $dk['id_aspek']; ?>">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                              </select>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>

                <div class="card-footer">
                  <button type="submit" name="submit" class="btn btn-primary">Simpan</button> |
                  <a href="profile.php" name="reset" class="btn btn-warning mr-1">Batal</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <script>
function tampilkanKriteria() {
    var aspekID = document.getElementById("aspek").value;

    // Ambil semua select nilai-kriteria
    var semuaSelect = document.querySelectorAll(".nilai-kriteria");

    // Simpan nilai ke localStorage sebelum ganti aspek
    semuaSelect.forEach(function(select) {
        localStorage.setItem(select.name, select.value);
    });

    // Sembunyikan semua kriteria
    var semuaKriteria = document.querySelectorAll(".kriteria");
    semuaKriteria.forEach(function(row) {
        row.style.display = "none";  
    });

    if (aspekID) {
        // Tampilkan kriteria sesuai aspek yang dipilih
        var kriteriaTampil = document.querySelectorAll(".aspek-" + aspekID);
        kriteriaTampil.forEach(function(row) {
            row.style.display = "table-row";

            var selectInput = row.querySelector("select");
            if (selectInput) {
                // Ambil nilai dari localStorage jika ada
                var savedValue = localStorage.getItem(selectInput.name);
                selectInput.value = savedValue ? savedValue : "1"; 
            }
        });
    }
}

</script>


  <?php include 'layout/footer.php'; ?>