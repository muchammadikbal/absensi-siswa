<?php
include 'header.php';

/* ===============================
   LOGIKA SIMPAN DATA (TAMBAH)
================================ */
if (isset($_POST['simpan'])) {
    $nip      = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_guru']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $mapel    = mysqli_real_escape_string($conn, $_POST['mapel']);
    // Menggabungkan pilihan checkbox menjadi string (MA,MTS)
    $jenjang  = isset($_POST['jenjang']) ? implode(',', $_POST['jenjang']) : '';

    $cek = mysqli_query($conn, "SELECT nip FROM gurus WHERE nip = '$nip'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('NIP sudah terdaftar!');</script>";
    } else {
        $query = "INSERT INTO gurus (nip, nama_guru, password, mapel, jenjang) 
                  VALUES ('$nip', '$nama', '$password', '$mapel', '$jenjang')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Berhasil menambah guru'); window.location='guru.php';</script>";
        } else {
            echo "<script>alert('Gagal: " . mysqli_error($conn) . "');</script>";
        }
    }
}

/* ===============================
   LOGIKA UPDATE DATA (EDIT)
================================ */
if (isset($_POST['update'])) {
    $id       = $_POST['id'];
    $nip      = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_guru']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $mapel    = mysqli_real_escape_string($conn, $_POST['mapel']);
    $jenjang  = isset($_POST['jenjang']) ? implode(',', $_POST['jenjang']) : '';

    $query = "UPDATE gurus SET nip='$nip', nama_guru='$nama', password='$password', mapel='$mapel', jenjang='$jenjang' WHERE id='$id'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Berhasil mengupdate data guru'); window.location='guru.php';</script>";
    } else {
        echo "<script>alert('Gagal update: " . mysqli_error($conn) . "');</script>";
    }
}

/* ===============================
   LOGIKA HAPUS DATA
================================ */
if (isset($_GET['op']) && $_GET['op'] == 'hapus') {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    // Hapus absensi terkait dulu karena ada Foreign Key
    mysqli_query($conn, "DELETE FROM absensis WHERE guru_id = '$id'");
    mysqli_query($conn, "DELETE FROM gurus WHERE id = '$id'");
    echo "<script>window.location='guru.php';</script>";
}

/* ===============================
   FILTER JENJANG
================================ */
$jenjang_pilih = isset($_GET['jenjang']) ? $_GET['jenjang'] : '';
$where_clause = "";
if ($jenjang_pilih == 'MA') {
    $where_clause = " WHERE jenjang LIKE '%MA%'";
} elseif ($jenjang_pilih == 'MTS') {
    $where_clause = " WHERE jenjang LIKE '%MTS%'";
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h2 fw-bold text-primary"><i class="bi bi-person-workspace me-2"></i>Data Guru Pengajar</h1>
        <p class="text-muted small mb-0">Kelola informasi guru, mata pelajaran, dan akun login MA/MTs.</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i> Tambah Guru Baru
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-2">
        <ul class="nav nav-pills nav-fill">
            <li class="nav-item">
                <a class="nav-link fw-bold <?= ($jenjang_pilih == '') ? 'active bg-primary' : 'text-muted' ?>" href="guru.php">Semua Guru</a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold <?= ($jenjang_pilih == 'MA') ? 'active bg-success' : 'text-muted' ?>" href="guru.php?jenjang=MA">Guru MA</a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold <?= ($jenjang_pilih == 'MTS') ? 'active bg-info' : 'text-muted' ?>" href="guru.php?jenjang=MTS">Guru MTS</a>
            </li>
        </ul>
    </div>
</div>

<div class="card border-0 shadow-sm mb-5">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th class="py-3 ps-4" width="5%">No</th>
                        <th class="py-3">Info Guru</th>
                        <th class="py-3">Mata Pelajaran</th>
                        <th class="py-3">Jenjang</th>
                        <th class="py-3">Password</th>
                        <th class="py-3 text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = mysqli_query($conn, "SELECT * FROM gurus $where_clause ORDER BY id DESC");
                    
                    if(mysqli_num_rows($sql) > 0) {
                        while ($row = mysqli_fetch_assoc($sql)) {
                            $jenjang_list = explode(',', $row['jenjang']);
                    ?>
                        <tr>
                            <td class="ps-4 fw-bold text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-light text-primary rounded-circle me-3 d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-person-fill fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark"><?= $row['nama_guru'] ?></div>
                                        <div class="small text-muted">NIP: <?= $row['nip'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="text-muted small"><?= $row['mapel'] ?></span></td>
                            <td>
                                <?php foreach($jenjang_list as $j): ?>
                                    <span class="badge rounded-pill <?= ($j == 'MA') ? 'bg-success' : 'bg-info' ?>"><?= $j ?></span>
                                <?php endforeach; ?>
                            </td>
                            <td><code class="text-dark bg-light px-2 py-1 rounded"><?= $row['password'] ?></code></td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-warning btn-edit"
                                        data-bs-toggle="modal" data-bs-target="#modalEdit"
                                        data-id="<?= $row['id'] ?>"
                                        data-nip="<?= $row['nip'] ?>"
                                        data-nama="<?= $row['nama_guru'] ?>"
                                        data-pass="<?= $row['password'] ?>"
                                        data-mapel="<?= $row['mapel'] ?>"
                                        data-jenjang="<?= $row['jenjang'] ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <a href="guru.php?op=hapus&id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus guru ini?')" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center py-5 text-muted'>Belum ada data guru.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Tambah Guru Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">NIP</label>
                        <input type="number" name="nip" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Lengkap</label>
                        <input type="text" name="nama_guru" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Password Login</label>
                        <input type="text" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Mata Pelajaran</label>
                        <input type="text" name="mapel" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Jenjang Mengajar</label>
                        <div class="d-flex gap-3 mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="jenjang[]" value="MA" id="add_ma">
                                <label class="form-check-label" for="add_ma">MA</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="jenjang[]" value="MTS" id="add_mts">
                                <label class="form-check-label" for="add_mts">MTS</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-primary px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Data Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">NIP</label>
                        <input type="number" name="nip" id="edit_nip" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Lengkap</label>
                        <input type="text" name="nama_guru" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Password Login</label>
                        <input type="text" name="password" id="edit_pass" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Mata Pelajaran</label>
                        <input type="text" name="mapel" id="edit_mapel" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Jenjang Mengajar</label>
                        <div class="d-flex gap-3 mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="jenjang[]" value="MA" id="edit_ma">
                                <label class="form-check-label" for="edit_ma">MA</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="jenjang[]" value="MTS" id="edit_mts">
                                <label class="form-check-label" for="edit_mts">MTS</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="update" class="btn btn-warning px-4">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var editBtns = document.querySelectorAll('.btn-edit');
    editBtns.forEach(function(btn) {
        btn.onclick = function() {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_nip').value = this.dataset.nip;
            document.getElementById('edit_nama').value = this.dataset.nama;
            document.getElementById('edit_pass').value = this.dataset.pass;
            document.getElementById('edit_mapel').value = this.dataset.mapel;

            // Logika Checkbox Jenjang
            let jenjangValue = this.dataset.jenjang;
            document.getElementById('edit_ma').checked = jenjangValue.includes('MA');
            document.getElementById('edit_mts').checked = jenjangValue.includes('MTS');
        };
    });
});
</script>

<?php include 'footer.php'; ?>