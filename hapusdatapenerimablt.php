<?php
include 'config/db.php'; // Koneksi ke database
include 'config/controller.php'; // Import fungsi dari controller

if (isset($_GET['id_alternatif'])) {
    $id_alternatif = $_GET['id_alternatif'];

    if (hapus_penerimablt($id_alternatif) > 0) {
        echo "<script>
            alert('Data berhasil dihapus!');
            window.location.href = 'datapenerimablt.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data!');
            window.location.href = 'datapenerimablt.php';
        </script>";
    }
} else {
    echo "<script>
        alert('ID tidak ditemukan!');
        window.location.href = 'datapenerimablt.php';
    </script>";
}
?>
