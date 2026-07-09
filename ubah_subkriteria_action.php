<?php
include 'config/db.php';
if (isset($_POST['submit']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $id_faktor_nilai = $_POST['id_faktor_nilai'];
  $faktor = $_POST['faktor'];
  $nama = $_POST['nama'];
  $nilai = $_POST['nilai'];
  $query = mysqli_query($konek, "UPDATE pm_faktor_nilai SET id_faktor = '$faktor', nama = '$nama', nilai = '$nilai' WHERE id_faktor_nilai = '$id_faktor_nilai'");
  if ($query) {
    echo "<script>
        alert('Data sub kriteria berhasil diubah!');
        document.location.href = 'subkriteria.php';
        </script>";
  } else {
    echo "<script>
        alert('Data sub kriteria gagal diubah!');
        document.location.href = 'ubahsubkriteria.php';
        </script>";
  }
}
