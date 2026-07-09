<?php
include 'config/db.php'; // koneksi ke $konek

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Pastikan data ID alternatif dan nama diisi
    if (!isset($_POST['id_alternatif'], $_POST['nama'])) {
        echo "<script>alert('Data tidak lengkap.'); window.location.href = 'datapenerimablt.php';</script>";
        exit;
    }

    $id_alternatif = (int) $_POST['id_alternatif'];
    $nama = mysqli_real_escape_string($konek, $_POST['nama']);
    $usia = (int) ($_POST['nilai_8'] ?? 0);

    // ❌ Cek jika penerima sudah menerima bantuan lain (nilai_10 == 1)
    if (isset($_POST['nilai_10']) && $_POST['nilai_10'] == '1') {
        echo "<script>
                alert('Penerima sudah menerima bantuan lain. Data tidak dapat disimpan!');
                window.location.href = 'ubahdatapenerimablt.php?id_alternatif=$id_alternatif';
              </script>";
        exit;
    }

    // ❌ Cek jika nama digunakan oleh ID lain
    $cek_nama = mysqli_query($konek, "SELECT * FROM pm_alternatif WHERE nama = '$nama' AND id_alternatif != $id_alternatif");
    if (mysqli_num_rows($cek_nama) > 0) {
        echo "<script>
                alert('Nama penerima sudah digunakan oleh orang lain. Silakan gunakan nama berbeda!');
                window.location.href = 'ubahdatapenerimablt.php?id_alternatif=$id_alternatif';
              </script>";
        exit;
    }

    // ✅ Update nama & usia
    mysqli_query($konek, "UPDATE pm_alternatif SET nama = '$nama', usia = $usia WHERE id_alternatif = $id_alternatif");

    // Ambil semua faktor
    $kriteria = mysqli_query($konek, "SELECT * FROM pm_faktor");

    while ($krit = mysqli_fetch_assoc($kriteria)) {
        $id_faktor = (int) $krit['id_faktor'];
        $nilai_input = $_POST['nilai_' . $id_faktor] ?? '';

        // Skip jika input kosong
        if ($nilai_input === '') continue;

        $nilai_input = mysqli_real_escape_string($konek, $nilai_input);

        // Hitung nilai & id_faktor_nilai berdasarkan id_faktor
        if ($id_faktor === 8) {
            $usia = (int)$nilai_input;
            $nilai = ($usia < 60) ? 1 : (($usia < 65) ? 2 : (($usia < 70) ? 3 : 5));

            $q = mysqli_query($konek, "SELECT id_faktor_nilai FROM pm_faktor_nilai WHERE id_faktor = 8 AND nilai = '$nilai' LIMIT 1");
            $r = mysqli_fetch_assoc($q);
            $id_faktor_nilai = $r['id_faktor_nilai'] ?? 'NULL';

        } elseif ($id_faktor === 10) {
            $nilai = $nilai_input;
            $id_faktor_nilai = ($nilai == '1') ? 36 : (($nilai == '2') ? 37 : 'NULL');

        } elseif ($id_faktor === 12) {
            $id_faktor_nilai = (int)$nilai_input;
            $q = mysqli_query($konek, "SELECT nilai FROM pm_faktor_nilai WHERE id_faktor_nilai = $id_faktor_nilai LIMIT 1");
            $r = mysqli_fetch_assoc($q);
            $nilai = $r['nilai'] ?? 0;

        } else {
            $nilai = $nilai_input;
            $q = mysqli_query($konek, "SELECT id_faktor_nilai FROM pm_faktor_nilai WHERE id_faktor = $id_faktor AND nilai = '$nilai' LIMIT 1");
            $r = mysqli_fetch_assoc($q);
            $id_faktor_nilai = $r['id_faktor_nilai'] ?? 'NULL';
        }

        $id_faktor_nilai_sql = is_numeric($id_faktor_nilai) ? $id_faktor_nilai : 'NULL';

        // Insert atau update ke pm_nilai
        $cek_nilai = mysqli_query($konek, "SELECT * FROM pm_nilai WHERE id_alternatif = $id_alternatif AND id_faktor = $id_faktor");
        if (mysqli_num_rows($cek_nilai) > 0) {
            mysqli_query($konek, "UPDATE pm_nilai SET nilai = '$nilai', id_faktor_nilai = $id_faktor_nilai_sql
                                  WHERE id_alternatif = $id_alternatif AND id_faktor = $id_faktor");
        } else {
            mysqli_query($konek, "INSERT INTO pm_nilai (id_alternatif, id_faktor, nilai, id_faktor_nilai)
                                  VALUES ($id_alternatif, $id_faktor, '$nilai', $id_faktor_nilai_sql)");
        }
    }

    echo "<script>
            alert('Data berhasil diubah.');
            window.location.href = 'datapenerimablt.php';
          </script>";
    exit;

} else {
    echo "<script>window.location.href = 'datapenerimablt.php';</script>";
    exit;
}
