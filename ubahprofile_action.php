<?php
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alternatif = $_POST['id_alternatif'] ?? '';
    $id_aspek = $_POST['aspek'] ?? '';
    $nilai_kriteria = $_POST['nilai'] ?? [];

    if (!empty($id_alternatif) && !empty($id_aspek)) {
        // Hapus data lama
        mysqli_query($konek, "DELETE FROM pm_sample WHERE id_alternatif = '$id_alternatif'");

        // Masukkan data baru
        foreach ($nilai_kriteria as $id_faktor => $nilai) {
            mysqli_query($konek, "INSERT INTO pm_sample (id_alternatif, id_aspek, id_faktor, nilai) 
                                  VALUES ('$id_alternatif', '$id_aspek', '$id_faktor', '$nilai')");
        }

        echo "<script>alert('Penilaian berhasil diubah!'); window.location.href='profile.php';</script>";
    } else {
        echo "<script>alert('Penilaian tidak lengkap!'); window.location.href='ubahprofile.php?id_alternatif=$id_alternatif';</script>";
    }
} else {
    echo "<script>alert('Penilaian gagal diubah!'); window.location.href='profile.php';</script>";
}
?>
