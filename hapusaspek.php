<?php
include 'config/db.php';
include 'config/controller.php';

$id_aspek = (int)$_GET['id_aspek'];
if (hapus_aspek( $id_aspek) > 0) {
  echo "<script>
        alert('Aspek berhasil dihapus!');
        document.location.href = 'aspek.php';
        </script>";
} else {
  echo "<script>
        alert('Aspek gagal dihapus!');
        document.location.href = 'aspek.php';
        </script>";
}
