<?php
// Title
$title = 'Ubah Profile';

// Include Header
include 'layout/header.php';

$id_alternatif = $_GET['id_alternatif'] ?? '';
$id_aspek = $_GET['id_aspek'] ?? '';

// Ambil data alternatif
$data_alternatif = select("SELECT * FROM pm_alternatif WHERE id_alternatif = '$id_alternatif'");
$nama = $data_alternatif[0]['nama'] ?? 'Nama Tidak Ditemukan';

// Ambil aspek yang sudah dipilih sebelumnya
$data_aspek_sebelumnya = select("SELECT id_aspek FROM pm_sample WHERE id_alternatif = '$id_alternatif'");
$id_aspek_terpilih = $id_aspek ?? ($data_aspek_sebelumnya[0]['id_aspek'] ?? '');
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>FORM UBAH PENILAIAN</h1>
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
                            <h3 class="card-title">Form Ubah</h3>
                        </div>
                        <form action="ubahprofile_action.php" method="post">
                            <input type="hidden" name="id_alternatif" value="<?= $id_alternatif; ?>">

                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nama">Nama</label>
                                    <input type="text" class="form-control" value="<?= $nama; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="aspek">Aspek</label>
                                    <select name="aspek" id="aspek" class="form-control select2bs4" required
                                        onchange="tampilkanKriteria()">
                                        <option value="" disabled>Pilih Aspek</option>
                                        <?php
                                        $data_aspek = select("SELECT * FROM pm_aspek");
                                        foreach ($data_aspek as $da):
                                            $selected = ($da['id_aspek'] == $id_aspek_terpilih) ? 'selected' : '';
                                            ?>
                                            <option value="<?= $da['id_aspek']; ?>" <?= $selected; ?>><?= $da['aspek']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Kriteria</th>
                                                <th>Nilai</th>
                                            </tr>
                                        </thead>
                                        <tbody id="kriteria-container">
                                            <?php
                                            $data_kriteria = select("SELECT * FROM pm_faktor");
                                            foreach ($data_kriteria as $dk):
                                                $id_faktor = $dk['id_faktor'];
                                                $nilai_sebelumnya = select("SELECT nilai FROM pm_sample WHERE id_alternatif = '$id_alternatif' AND id_faktor = '$id_faktor'");
                                                $nilai = $nilai_sebelumnya ? $nilai_sebelumnya[0]['nilai'] : 1;

                                                // Pastikan hanya aspek yang dipilih sebelumnya yang ditampilkan
                                                $display = ($dk['id_aspek'] == $id_aspek_terpilih) ? 'table-row' : 'none';
                                                ?>
                                                <tr class="kriteria aspek-<?= $dk['id_aspek']; ?>"
                                                    style="display: <?= $display; ?>;">
                                                    <td><?= $dk['faktor']; ?></td>
                                                    <td>
                                                        <select name="nilai[<?= $id_faktor; ?>]"
                                                            class="form-control nilai-kriteria" data-saved="<?= $nilai; ?>">
                                                            <option value="0" <?= ($nilai == 0) ? 'selected' : ''; ?>>---Pilih
                                                                Nilai---</option>
                                                            <option value="1" <?= ($nilai == 1) ? 'selected' : ''; ?>>1</option>
                                                            <option value="2" <?= ($nilai == 2) ? 'selected' : ''; ?>>2
                                                            </option>
                                                            <option value="3" <?= ($nilai == 3) ? 'selected' : ''; ?>>3
                                                            </option>
                                                            <option value="4" <?= ($nilai == 4) ? 'selected' : ''; ?>>4
                                                            </option>
                                                            <option value="5" <?= ($nilai == 5) ? 'selected' : ''; ?>>5
                                                            </option>
                                                        </select>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button> |
                                <a href="profile.php" class="btn btn-success">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
</div>



<script>
document.addEventListener("DOMContentLoaded", function () {
    tampilkanKriteria(); // Panggil fungsi saat halaman dimuat
});

function tampilkanKriteria() {
    var aspekID = document.getElementById("aspek").value;

    // Sembunyikan semua baris kriteria
    document.querySelectorAll(".kriteria").forEach(function (row) {
        row.style.display = "none";
    });

    // Tampilkan hanya kriteria yang sesuai dengan aspek yang dipilih
    if (aspekID) {
        document.querySelectorAll(".aspek-" + aspekID).forEach(function (row) {
            row.style.display = "table-row";
        });
    }
}
</script>




<?php include 'layout/footer.php'; ?>