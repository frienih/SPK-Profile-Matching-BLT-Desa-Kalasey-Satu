<!-- fuungsi action untuk menampilkan, mengubah, mengedit dan menghapus data dari database -->
<?php
// fungsi untuk menampilkan data
function select($query)
{
    // memanggil koneksi database
    global $konek;
    // memasukkan query dan database yang akan digunakan
    $result = mysqli_query($konek, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function tambah_penerimablt($post)
{
    global $konek;

    $nama = mysqli_real_escape_string($konek, $post['nama']);
    $usia = (int)$post['nilai_8'];

    // ✅ Cek apakah nama sudah ada di tabel pm_alternatif
    $cek_nama = mysqli_query($konek, "SELECT id_alternatif FROM pm_alternatif WHERE nama = '$nama'");
    if (mysqli_num_rows($cek_nama) > 0) {
        return -1; // Kode error: nama sudah ada
    }

    // Simpan data ke tabel alternatif
    mysqli_query($konek, "INSERT INTO pm_alternatif (nama, usia) VALUES ('$nama', '$usia')");
    $id_alternatif = mysqli_insert_id($konek);

    // Ambil semua faktor
    $kriteria = mysqli_query($konek, "SELECT * FROM pm_faktor");

    while ($krit = mysqli_fetch_assoc($kriteria)) {
        $id_faktor = (int)$krit['id_faktor'];
        $nilai_input = mysqli_real_escape_string($konek, $post['nilai_' . $id_faktor]);

        if ($id_faktor === 8) {
            $usia = (int)$nilai_input;
            if ($usia < 60) {
                $nilai = 1;
            } elseif ($usia >= 60 && $usia < 65) {
                $nilai = 2;
            } elseif ($usia >= 65 && $usia < 70) {
                $nilai = 3;
            } else {
                $nilai = 5;
            }

            $query = "SELECT id_faktor_nilai FROM pm_faktor_nilai 
                      WHERE id_faktor = 8 AND nilai = '$nilai' LIMIT 1";
            $result = mysqli_query($konek, $query);
            $row = mysqli_fetch_assoc($result);
            $id_faktor_nilai = $row ? $row['id_faktor_nilai'] : 'NULL';

        } elseif ($id_faktor === 10) {
            $nilai = $nilai_input;
            if ($nilai == '1') {
                $id_faktor_nilai = 36;
            } elseif ($nilai == '2') {
                $id_faktor_nilai = 37;
            } else {
                $id_faktor_nilai = 'NULL';
            }

        } elseif ($id_faktor === 12) {
            // Nilai input adalah ID faktor nilai
            $id_faktor_nilai = (int)$nilai_input;

            $query = "SELECT nilai FROM pm_faktor_nilai 
                      WHERE id_faktor_nilai = '$id_faktor_nilai' LIMIT 1";
            $result = mysqli_query($konek, $query);
            $row = mysqli_fetch_assoc($result);
            $nilai = $row ? $row['nilai'] : 0;

        } else {
            $nilai = $nilai_input;

            $query = "SELECT id_faktor_nilai FROM pm_faktor_nilai 
                      WHERE id_faktor = '$id_faktor' AND nilai = '$nilai' LIMIT 1";
            $result = mysqli_query($konek, $query);
            $row = mysqli_fetch_assoc($result);
            $id_faktor_nilai = $row ? $row['id_faktor_nilai'] : 'NULL';
        }

        $id_faktor_nilai_sql = is_numeric($id_faktor_nilai) ? $id_faktor_nilai : 'NULL';
        $query_nilai = "INSERT INTO pm_nilai (id_alternatif, id_faktor, nilai, id_faktor_nilai)
                        VALUES ('$id_alternatif', '$id_faktor', '$nilai', $id_faktor_nilai_sql)";
        mysqli_query($konek, $query_nilai);
    }

    return mysqli_affected_rows($konek);
}

// fuction hapus untuk penerima BLT
function hapus_penerimablt($id_alternatif)
{
    global $konek;

    // Hapus data dari tabel pm_nilai terlebih dahulu (karena memiliki foreign key)
    $query_hapus_nilai = "DELETE FROM pm_nilai WHERE id_alternatif = $id_alternatif";
    mysqli_query($konek, $query_hapus_nilai);

    // Hapus data dari tabel pm_alternatif
    $query_hapus = "DELETE FROM pm_alternatif WHERE id_alternatif = $id_alternatif";
    $result = mysqli_query($konek, $query_hapus);

    return mysqli_affected_rows($konek);
}


// fuction tambah untuk Aspek
function tambah_aspek($post) {
    global $konek;

    $aspek = htmlspecialchars($post["aspek"]);
    $presentase = (int)$post["presentase"];
    $bobot_core = (int)$post["bobot_core"];
    $bobot_secondary = (int)$post["bobot_secondary"];

    // Ambil total presentase aspek yang sudah ada
    $query = "SELECT SUM(presentase) as total_presentase FROM pm_aspek";
    $result = mysqli_query($konek, $query);
    $row = mysqli_fetch_assoc($result);
    $total_presentase = $row['total_presentase'] ?? 0;

    // Periksa apakah total presentase akan melebihi 100
    if ($total_presentase + $presentase > 100) {
        return -2; // Kode error untuk total presentase melebihi 100%
    }

    // Periksa apakah bobot core dan secondary totalnya harus 100%
    if ($bobot_core + $bobot_secondary !== 100) {
        return -1;
    }

    // Query untuk menambahkan aspek baru
    $query = "INSERT INTO pm_aspek (aspek, presentase, bobot_core, bobot_secondary) 
              VALUES ('$aspek', '$presentase', '$bobot_core', '$bobot_secondary')";

    mysqli_query($konek, $query);

    return mysqli_affected_rows($konek);
}

// fuction hapus untuk Aspek
function hapus_aspek($id_aspek)
{
    global $konek;

    // Ambil semua id_faktor yang terkait aspek ini
    $query_faktor = mysqli_query($konek, "SELECT id_faktor FROM pm_faktor WHERE id_aspek = $id_aspek");

    while ($row = mysqli_fetch_assoc($query_faktor)) {
        $id_faktor = $row['id_faktor'];

        // Hapus nilai terkait faktor
        mysqli_query($konek, "DELETE FROM pm_faktor_nilai WHERE id_faktor = $id_faktor");
    }

    // Hapus faktor setelah nilai dihapus
    mysqli_query($konek, "DELETE FROM pm_faktor WHERE id_aspek = $id_aspek");

    // Hapus aspek
    mysqli_query($konek, "DELETE FROM pm_aspek WHERE id_aspek = $id_aspek");

    return mysqli_affected_rows($konek);
}

// fuction tambah untuk Kriteria
function tambah_kriteria($post)
{
    global $konek;

    $aspek = $post['aspek'];
    $faktor = $post['faktor'];
    $target = $post['target'];
    $type = $post['type'];


    // Cek apakah id_aspek ada di pm_aspek
    $cek_aspek = mysqli_query($konek, "SELECT id_aspek FROM pm_aspek WHERE id_aspek = '$aspek'");
    if (mysqli_num_rows($cek_aspek) == 0) {
        return -1; // Kode error jika aspek tidak ditemukan di database
    }

    $query = "INSERT INTO pm_faktor VALUES (NULL, '$aspek', '$faktor', '$target', '$type')";
    mysqli_query($konek, $query);
    return mysqli_affected_rows($konek);
}

// fuction hapus untuk kriteria
function hapus_kriteria($id_faktor)
{
    global $konek;

    $query = "DELETE FROM pm_faktor WHERE id_faktor = $id_faktor";
    mysqli_query($konek, $query);
    return mysqli_affected_rows($konek);
}

// fuction tambah untuk Sub Kriteria
function tambah_subkriteria($post)
{
    global $konek;

    $faktor = $post['faktor'];
    $faktor_nilai = $post['faktor_nilai'];
    $nilai = $post['nilai'];

    // Cek apakah id_faktor ada di pm_faktor
    $cek_faktor = mysqli_query($konek, "SELECT id_faktor FROM pm_faktor WHERE id_faktor = '$faktor'");
    if (mysqli_num_rows($cek_faktor) == 0) {
        return -1; // Kode error jika faktor tidak ditemukan di database
    }
    
    $query = "INSERT INTO pm_faktor_nilai VALUES (NULL, '$faktor', '$faktor_nilai', '$nilai')";
    mysqli_query($konek, $query);
    return mysqli_affected_rows($konek);
}

// fuction hapus untuk Sub Kriteria
function hapus_subkriteria($id_faktor_nilai)
{
    global $konek;

    $query = "DELETE FROM pm_faktor_nilai WHERE id_faktor_nilai = $id_faktor_nilai";
    mysqli_query($konek, $query);
    return mysqli_affected_rows($konek);
}

// fuction tambah untuk Profile
function tambah_profile($post)
{
    global $konek;

    $id_alternatif = $post['nama'] ?? ''; // ID Alternatif yang dipilih
    $id_aspek = $post['aspek'] ?? ''; // ID Aspek yang dipilih
    $nilai_kriteria = $post['nilai'] ?? []; // Array nilai berdasarkan faktor

    // Cek apakah id_alternatif dan id_aspek valid
    $cek_alternatif = mysqli_query($konek, "SELECT id_alternatif FROM pm_alternatif WHERE id_alternatif = '$id_alternatif'");
    $cek_aspek = mysqli_query($konek, "SELECT id_aspek FROM pm_aspek WHERE id_aspek = '$id_aspek'");

    if (mysqli_num_rows($cek_alternatif) == 0 || mysqli_num_rows($cek_aspek) == 0) {
        return 0; // Data tidak valid, jangan insert
    }

    // Insert ke pm_sample
    foreach ($nilai_kriteria as $id_faktor => $nilai) {
        if (!empty($id_faktor) && !empty($nilai)) {
            $query = "INSERT INTO pm_sample (id_alternatif, id_aspek, id_faktor, nilai) 
                      VALUES ('$id_alternatif', '$id_aspek', '$id_faktor', '$nilai')";
            mysqli_query($konek, $query);
        }
    }

    return mysqli_affected_rows($konek);
}
