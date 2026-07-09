<?php
// input title halaman
$title = 'Sub Kriteria';

// include dengan header
include 'layout/header.php';

// Mengambil data sub kriteria
$data_sub_kriteria = select("SELECT pm_faktor.faktor, pm_faktor_nilai.id_faktor_nilai, pm_faktor_nilai.nama, pm_faktor_nilai.nilai
FROM pm_faktor_nilai
LEFT JOIN pm_faktor ON pm_faktor_nilai.id_faktor = pm_faktor.id_faktor");
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Sub Kriteria</h1>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
        <a href="tambahsubkriteria.php" class="btn btn-primary mb-3"><i class="nav-icon far fa-plus-square"></i> Tambah</a>
          <div class="card">
            <div class="card-body">
              <table id="example4" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Kriteria</th>
                    <th>Sub Kriteria</th>
                    <th>Nilai</th>
                    <th class="text-center">Aksi</th>                 
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1; ?>
                  <?php foreach ($data_sub_kriteria as $dsk) : ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><?= $dsk['faktor']; ?></td>
                      <td><?= $dsk['nama']; ?></td>
                      <td><?= $dsk['nilai']; ?></td>
                      <td class="text-center">
                        <!-- ubah -->
                        <a href="ubahsubkriteria.php?id_faktor_nilai=<?= $dsk['id_faktor_nilai']; ?>" class="btn btn-secondary btn-sm"><i class="nav-icon fas fa-pen"></i></a> |
                        <!-- hapus -->
                        <a href="hapussubkriteria.php?id_faktor_nilai=<?= $dsk['id_faktor_nilai']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin dihapus?')"><i class="nav-icon fas fa-trash"></i></a>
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

<?php
// include dengan footer
include 'layout/footer.php';
?>
