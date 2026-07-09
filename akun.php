<?php
include 'config/db.php';

// Input title halaman
$title = 'Akun';
// Memanggil/menggabungkan dengan header
include 'layout/header.php';

// Ambil data pengguna yang login berdasarkan session
$username = $_SESSION['username'];
$query = "SELECT * FROM pm_users WHERE username='$username'";
$result = mysqli_query($konek, $query);
$user = mysqli_fetch_assoc($result);

// Proses update akun
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $old_password = $_POST['old_password'];  // Password lama
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi password lama
    if ($old_password != $user['password']) {
        echo "<script>alert('Password lama tidak benar!');</script>";
    } else {
        if (!empty($new_password)) { // Jika ada password baru
           {
               // Update nama_admin dan password
                $query = "UPDATE pm_users SET nama_admin='$nama', password='$new_password' WHERE username='$username'";
            }
        } else {
            // Update hanya nama_admin
            $query = "UPDATE pm_users SET nama_admin='$nama' WHERE username='$username'";
        }

        if (mysqli_query($konek, $query)) {
            $_SESSION['nama_admin'] = $nama;
            echo "<script>alert('Profil berhasil diubah!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Profil gagal diubah!');</script>";
        }
    }
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Akun</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST">
                                <div class="form-group">
                                    <label><i class="fas fa-user"></i> Nama Admin:</label>
                                    <input type="text" name="nama" class="form-control" value="<?= $user['nama_admin']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label><i class="fas fa-user"></i> Username (Tidak bisa diubah):</label>
                                    <input type="text" class="form-control" value="<?= $user['username']; ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label><i class="fas fa-lock"></i> Password Lama:</label>
                                    <div class="input-group">
                                        <input type="password" name="old_password" class="form-control" id="oldPassword" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text" onclick="togglePassword('oldPassword', 'eyeOld')">
                                                <i class="fas fa-eye" id="eyeOld"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label><i class="fas fa-key"></i> Password Baru:</label>
                                    <div class="input-group">
                                        <input type="password" name="new_password" class="form-control" id="newPassword">
                                        <div class="input-group-append">
                                            <span class="input-group-text" onclick="togglePassword('newPassword', 'eyeNew')">
                                                <i class="fas fa-eye" id="eyeNew"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label><i class="fas fa-check-circle"></i> Konfirmasi Password:</label>
                                    <div class="input-group">
                                        <input type="password" name="confirm_password" class="form-control" id="confirmPassword">
                                        <div class="input-group-append">
                                            <span class="input-group-text" onclick="togglePassword('confirmPassword', 'eyeConfirm')">
                                                <i class="fas fa-eye" id="eyeConfirm"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block mt-3">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
function togglePassword(inputId, eyeId) {
    let inputField = document.getElementById(inputId);
    let eyeIcon = document.getElementById(eyeId);

    if (inputField.type === "password") {
        inputField.type = "text";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
    } else {
        inputField.type = "password";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
    }
}

document.querySelector("form").addEventListener("submit", function (e) {
    let newPassword = document.getElementById("newPassword").value;
    let confirmPassword = document.getElementById("confirmPassword").value;

    if (newPassword !== confirmPassword) {
        e.preventDefault(); // Mencegah form dikirim
        alert("Password Baru dan Konfirmasi Password tidak sama!");
    }
});
</script>

<?php
include 'layout/footer.php';
?>
