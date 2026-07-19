<?php 
include 'header.php'; 

// --- LOGIKA UPDATE PROFIL ---
if (isset($_POST['update_profil'])) {
    $id = $_SESSION['user_id'];
    $nip = $_POST['nip'];
    $nama = $_POST['nama_guru'];
    $password = $_POST['password'];

    // Cek apakah NIP diganti? Jika iya, cek apakah NIP baru sudah dipakai orang lain?
    $cek_nip = mysqli_query($conn, "SELECT id FROM gurus WHERE nip = '$nip' AND id != '$id'");
    if (mysqli_num_rows($cek_nip) > 0) {
        echo "<script>alert('Gagal! NIP sudah digunakan guru lain.');</script>";
    } else {
        // Lakukan Update
        $update = mysqli_query($conn, "UPDATE gurus SET nip='$nip', nama_guru='$nama', password='$password' WHERE id='$id'");
        
        if ($update) {
            // Update Session agar data di layar langsung berubah
            $_SESSION['nip'] = $nip;
            $_SESSION['nama'] = $nama;
            
            echo "<script>alert('Profil berhasil diperbarui!'); window.location='profil.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan update.');</script>";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 fw-bold text-success"><i class="bi bi-person-lines-fill me-2"></i>Profil & Akun Saya</h5>
            </div>
            <div class="card-body p-4">
                
                <div class="text-center mb-4">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                        <i class="bi bi-person-fill text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="mt-3 mb-0 fw-bold"><?= $data_guru['nama_guru'] ?></h5>
                    <span class="badge bg-success mt-1"><?= $data_guru['jenjang'] ?> - <?= $data_guru['mapel'] ?></span>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">NIP (Username Login)</label>
                        <input type="number" name="nip" class="form-control bg-light" value="<?= $data_guru['nip'] ?>" required>
                        <div class="form-text">Digunakan untuk login aplikasi.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama_guru" class="form-control" value="<?= $data_guru['nama_guru'] ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Password</label>
                        <div class="input-group">
                            <input type="text" name="password" class="form-control" value="<?= $data_guru['password'] ?>" required>
                            <span class="input-group-text bg-white"><i class="bi bi-key"></i></span>
                        </div>
                        <div class="form-text text-danger">Jaga kerahasiaan password Anda.</div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="update_profil" class="btn btn-success fw-bold py-2">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                        </button>
                        <a href="dashboard.php" class="btn btn-light text-muted">Kembali ke Dashboard</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>