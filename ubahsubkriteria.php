<?php
// title
$title = 'Ubah Sub Kriteria';

// include header
include 'layout/header.php';

// mengambil alternatif dari database
$id_faktor_nilai = $_GET['id_faktor_nilai'];

$data_subkriteria = mysqli_query($konek, "SELECT * FROM pm_faktor_nilai WHERE id_faktor_nilai = '$id_faktor_nilai'");
foreach ($data_subkriteria as $dsk) {
    $id_faktor_nilai = $dsk['id_faktor_nilai'];
    $id_faktor = $dsk['id_faktor'];
    $nama = $dsk['nama'];
    $nilai = $dsk['nilai'];
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>FORM UBAH SUB KRITERIA</h1>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Form Ubah</h3>
                        </div>
                        <!-- /.card-header -->

                        <!-- form start -->
                        <form action="ubah_subkriteria_action.php" method="post">

                            <div class="card-body">
                                <input type="hidden" name="id_faktor_nilai" value="<?= $id_faktor_nilai; ?>">
                                <!-- Kriteria -->
                                <div class="form-group">
                                    <label for="faktor">Kriteria</label>
                                    <select name="faktor" id="faktor" class="form-control select2bs4" required>
                                        <option selected disabled>Pilih Kriteria</option>
                                        <?php
                                        $data_kriteria = select("SELECT * FROM pm_faktor");
                                        foreach ($data_kriteria as $dk): ?>
                                            <option value="<?= $dk['id_faktor']; ?>" <?= ($dk['id_faktor'] == $id_faktor) ? 'selected' : ''; ?>>
                                                <?= $dk['faktor']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <!-- Sub Kriteria -->
                                <div class="form-group">
                                    <label for="nama">Sub Kriteria</label>
                                    <input type="text" name="nama" value="<?= $nama; ?>" class="form-control" id="namq"
                                        placeholder="Masukkan Sub Kriteria" required>
                                </div>
                                <!-- Nilai -->
                                <div class="form-group">
                                    <label for="nilai">Nilai</label>
                                    <input type="number" name="nilai" value="<?= $nilai; ?>" class="form-control"
                                        id="nilai" placeholder="Masukkan Nilai " required>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <!-- submit -->
                            <div class="card-footer">
                                <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button> |
                                <a href="subkriteria.php" name="reset" class="btn btn-warning mr-1">Batal</a>
                            </div>
                        </form>
                        <!-- /.form -->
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
// include footer
include 'layout/footer.php';
?>