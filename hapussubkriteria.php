<?php
include 'config/db.php';
include 'config/controller.php';

$id_faktor_nilai = (int)$_GET['id_faktor_nilai'];
if (hapus_subkriteria($id_faktor_nilai) > 0) {
  echo "<script>
        alert('Data sub kriteria berhasil dihapus!');
        document.location.href = 'subkriteria.php';
        </script>";
} else {
  echo "<script>
        alert('Data sub kriteria gagal dihapus!');
        document.location.href = 'subkriteria.php';
        </script>";
}
