<?php
include 'config/db.php';

if (isset($_POST['submit']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_aspek = $_POST['id_aspek'];
    $aspek = $_POST['aspek'];
    $presentase = (int)$_POST['presentase'];
    $bobot_core = (int)$_POST['bobot_core'];
    $bobot_secondary = (int)$_POST['bobot_secondary'];

    // Validasi total bobot core + secondary harus 100
    if (($bobot_core + $bobot_secondary) != 100) {
        echo "<script>
            alert('Total Bobot Core dan Secondary harus 100!');
            document.location.href = 'ubahaspek.php?id_aspek=$id_aspek';
            </script>";
        exit;
    }

    // Ambil total presentase aspek yang sudah ada, kecuali aspek yang sedang diubah
    $query_total = mysqli_query($konek, "SELECT SUM(presentase) as total_presentase FROM pm_aspek WHERE id_aspek != '$id_aspek'");
    $row = mysqli_fetch_assoc($query_total);
    $total_presentase = $row['total_presentase'] ?? 0;

    // Periksa apakah total presentase setelah diubah akan melebihi 100
    if ($total_presentase + $presentase > 100) {
        echo "<script>
            alert('Total presentase aspek tidak boleh lebih dari 100%!');
            document.location.href = 'ubahaspek.php?id_aspek=$id_aspek';
            </script>";
        exit;
    }

    // Lakukan update jika validasi lolos
    $query = mysqli_query($konek, "UPDATE pm_aspek 
                                   SET aspek = '$aspek', presentase = '$presentase', bobot_core = '$bobot_core', bobot_secondary = '$bobot_secondary' 
                                   WHERE id_aspek= '$id_aspek'");

    if ($query) {
        echo "<script>
            alert('Data aspek berhasil diubah!');
            document.location.href = 'aspek.php';
            </script>";
    } else {
        echo "<script>
            alert('Data aspek gagal diubah!');
            document.location.href = 'ubahaspek.php?id_aspek=$id_aspek';
            </script>";
    }
}
?>
