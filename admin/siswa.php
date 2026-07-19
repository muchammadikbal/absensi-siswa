<?php
include 'header.php';

// --- 1. LOGIKA DOWNLOAD TEMPLATE (OTOMATIS) ---
if (isset($_GET['op']) && $_GET['op'] == 'download_template') {
    ob_end_clean();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="template_siswa.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, array('No', 'NISN', 'Nama Siswa', 'TTL', 'Jenjang', 'Kelas'));
    fputcsv($output, array('1', '12345678', 'Contoh Nama Siswa', 'Jakarta 1 Jan 2010', 'MA', '10'));
    fputcsv($output, array('2', '87654321', 'Siswa Kedua', 'Cirebon 2 Feb 2010', 'MTS', '7'));
    fclose($output);
    exit;
}

// --- 2. LOGIKA IMPORT EXCEL (CSV) ---
if (isset($_POST['import'])) {
    $fileName = $_FILES["file_csv"]["tmp_name"];
    if ($_FILES["file_csv"]["size"] > 0) {
        $file = fopen($fileName, "r");
        fgetcsv($file, 10000, ","); // Skip Header
        $sukses = 0; $gagal = 0;
        while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
            $nisn    = mysqli_real_escape_string($conn, $column[1]);
            $nama    = mysqli_real_escape_string($conn, $column[2]);
            $ttl     = mysqli_real_escape_string($conn, $column[3]);
            $jenjang = mysqli_real_escape_string($conn, $column[4]);
            $kelas   = mysqli_real_escape_string($conn, $column[5]);

            if (!empty($nisn)) {
                $cek = mysqli_query($conn, "SELECT nisn FROM siswas WHERE nisn = '$nisn'");
                if (mysqli_num_rows($cek) == 0) {
                    $query = "INSERT INTO siswas (nisn, nama_siswa, ttl, jenjang, kelas) VALUES ('$nisn', '$nama', '$ttl', '$jenjang', '$kelas')";
                    if (mysqli_query($conn, $query)) $sukses++; else $gagal++;
                } else { $gagal++; }
            }
        }
        echo "<script>alert('Import Selesai!\\nBerhasil: $sukses Data\\nGagal/Duplikat: $gagal Data'); window.location='siswa.php';</script>";
    }
}

// --- LOGIKA SIMPAN DATA MANUAL (PERBAIKAN) ---
if (isset($_POST['simpan'])) {
    // Gunakan real_escape_string agar karakter spesial tidak bikin eror
    $nisn    = mysqli_real_escape_string($conn, $_POST['nisn']);
    $nama    = mysqli_real_escape_string($conn, $_POST['nama_siswa']);
    $ttl     = mysqli_real_escape_string($conn, $_POST['ttl']);
    $jenjang = mysqli_real_escape_string($conn, $_POST['jenjang']);
    $kelas   = mysqli_real_escape_string($conn, $_POST['kelas']);

    $cek = mysqli_query($conn, "SELECT nisn FROM siswas WHERE nisn = '$nisn'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('NISN sudah terdaftar!');</script>";
    } else {
        // Pastikan nama kolom (nisn, nama_siswa, dsb) sudah persis sesuai di database
        $query_insert = "INSERT INTO siswas (nisn, nama_siswa, ttl, jenjang, kelas) 
                         VALUES ('$nisn', '$nama', '$ttl', '$jenjang', '$kelas')";
        
        if (mysqli_query($conn, $query_insert)) {
            echo "<script>alert('Berhasil menambah siswa'); window.location='siswa.php';</script>";
        } else {
            // Tampilkan eror spesifik jika gagal
            die("Gagal Simpan: " . mysqli_error($conn));
        }
    }
}

// --- LOGIKA UPDATE DATA (SUDAH DIPERBAIKI) ---
if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_siswa']);
    $ttl = mysqli_real_escape_string($conn, $_POST['ttl']);
    $jenjang = mysqli_real_escape_string($conn, $_POST['jenjang']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);

    // Pastikan nama kolom 'nama_siswa' sudah benar sesuai di database. 
    // Jika di database nama kolomnya adalah 'nama', ganti 'nama_siswa' di bawah menjadi 'nama'
    $query_update = "UPDATE siswas SET 
                    nisn='$nisn', 
                    nama_siswa='$nama', 
                    ttl='$ttl', 
                    jenjang='$jenjang', 
                    kelas='$kelas' 
                    WHERE id='$id'";

    if(mysqli_query($conn, $query_update)) {
        echo "<script>alert('Berhasil update data'); window.location='siswa.php';</script>";
    } else {
        // Jika masih eror, kode ini akan menampilkan pesan eror SQL yang lebih jelas
        die("Eror SQL: " . mysqli_error($conn));
    }
}

// --- LOGIKA HAPUS DATA ---
if (isset($_GET['op']) && $_GET['op'] == 'hapus') {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM absensis WHERE siswa_id = '$id'"); // Hapus absen dulu
    $hapus_siswa = mysqli_query($conn, "DELETE FROM siswas WHERE id = '$id'");
    if($hapus_siswa) {
        echo "<script>alert('Data siswa berhasil dihapus!'); window.location='siswa.php';</script>";
    }
}

// FILTER JENJANG & PAGINATION SETUP
$jenjang_pilih = isset($_GET['jenjang']) ? $_GET['jenjang'] : '';
$where_clause = "";
if ($jenjang_pilih == 'MA') { $where_clause = " WHERE jenjang = 'MA'"; }
elseif ($jenjang_pilih == 'MTS') { $where_clause = " WHERE jenjang = 'MTS'"; }

// --- LOGIKA PAGINATION ---
$batas = 15; // Jumlah data per halaman
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

// 1. Hitung Total Data (Sesuai Filter)
$query_count = "SELECT COUNT(*) as total FROM siswas $where_clause";
$result_count = mysqli_query($conn, $query_count);
$total_data = mysqli_fetch_assoc($result_count)['total'];
$total_halaman = ceil($total_data / $batas);

// 2. Query Data Ditampilkan (Dengan LIMIT)
$query_show = "SELECT * FROM siswas $where_clause ORDER BY kelas ASC, nama_siswa ASC LIMIT $halaman_awal, $batas";
$sql = mysqli_query($conn, $query_show);

// Nomor urut tabel (sesuai halaman)
$no = $halaman_awal + 1;
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h2 fw-bold text-primary"><i class="bi bi-people-fill me-2"></i>Data Siswa & Barcode</h1>
        <p class="text-muted small mb-0">Total Siswa: <?= $total_data ?> | Manajemen data siswa, cetak barcode kartu pelajar.</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group shadow-sm">
            <a href="siswa.php?op=download_template" class="btn btn-outline-secondary btn-sm" title="Download Template Excel">
                <i class="bi bi-download"></i> Template
            </a>
            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalImport">
                <i class="bi bi-upload"></i> Import CSV
            </button>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i> Tambah Manual
            </button>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-2">
        <ul class="nav nav-pills nav-fill">
            <li class="nav-item">
                <a class="nav-link fw-bold <?= ($jenjang_pilih == '') ? 'active bg-primary' : 'text-muted' ?>" href="siswa.php">Semua Siswa</a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold <?= ($jenjang_pilih == 'MA') ? 'active bg-success' : 'text-muted' ?>" href="siswa.php?jenjang=MA">Siswa MA</a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold <?= ($jenjang_pilih == 'MTS') ? 'active bg-info' : 'text-muted' ?>" href="siswa.php?jenjang=MTS">Siswa MTS</a>
            </li>
        </ul>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th class="py-3 ps-4" width="5%">No</th>
                        <th class="py-3">Info Siswa</th>
                        <th class="py-3">Kelas / Jenjang</th>
                        <th class="py-3">TTL</th>
                        <th class="py-3 text-center">Barcode</th>
                        <th class="py-3 text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($sql) > 0) {
                        while ($row = mysqli_fetch_assoc($sql)) {
                            $url_barcode = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . $row['nisn'];
                            $nama_file = "QR_" . $row['nama_siswa'] . ".png";
                            $badge_color = ($row['jenjang'] == 'MA') ? 'bg-success' : 'bg-info';
                    ?>
                        <tr>
                            <td class="ps-4 fw-bold text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= $row['nama_siswa'] ?></div>
                                <div class="small text-primary"><i class="bi bi-upc-scan me-1"></i><?= $row['nisn'] ?></div>
                            </td>
                            <td>
                                <span class="fw-bold">Kelas <?= $row['kelas'] ?></span>
                                <span class="badge rounded-pill <?= $badge_color ?> ms-2"><?= $row['jenjang'] ?></span>
                            </td>
                            <td><?= $row['ttl'] ?></td>
                            <td class="text-center">
                                <div class="d-inline-block bg-white p-1 border rounded">
                                    <img src="<?= $url_barcode ?>" alt="QR" width="50">
                                </div>
                                <br>
                                <button onclick="downloadBarcode('<?= $url_barcode ?>', '<?= $nama_file ?>')" class="btn btn-link btn-sm text-decoration-none p-0 mt-1" style="font-size: 0.8rem;">
                                    <i class="bi bi-download"></i> Unduh
                                </button>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-outline-warning btn-edit" data-bs-toggle="modal" data-bs-target="#modalEdit"
                                        data-id="<?= $row['id'] ?>" data-nisn="<?= $row['nisn'] ?>" data-nama="<?= $row['nama_siswa'] ?>"
                                        data-ttl="<?= $row['ttl'] ?>" data-jenjang="<?= $row['jenjang'] ?>" data-kelas="<?= $row['kelas'] ?>" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <a href="siswa.php?op=hapus&id=<?= $row['id'] ?>" onclick="return confirm('Yakin mau hapus? Data absensi siswa ini juga akan terhapus!')" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center py-5 text-muted'>Belum ada data siswa.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if($total_halaman > 1): ?>
<nav aria-label="Page navigation" class="mb-5">
    <ul class="pagination justify-content-center">
        
        <li class="page-item <?= ($halaman <= 1) ? 'disabled' : '' ?>">
            <a class="page-link border-0 shadow-sm rounded-start" href="?halaman=<?= $halaman - 1 ?>&jenjang=<?= $jenjang_pilih ?>">
                <i class="bi bi-chevron-left"></i>
            </a>
        </li>

        <?php for($x = 1; $x <= $total_halaman; $x++): ?>
            <li class="page-item <?= ($halaman == $x) ? 'active' : '' ?>">
                <a class="page-link border-0 shadow-sm mx-1 rounded-circle" href="?halaman=<?= $x ?>&jenjang=<?= $jenjang_pilih ?>">
                    <?= $x ?>
                </a>
            </li>
        <?php endfor; ?>

        <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : '' ?>">
            <a class="page-link border-0 shadow-sm rounded-end" href="?halaman=<?= $halaman + 1 ?>&jenjang=<?= $jenjang_pilih ?>">
                <i class="bi bi-chevron-right"></i>
            </a>
        </li>
    </ul>
</nav>
<?php endif; ?>

<div class="modal fade" id="modalImport" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Import Data Siswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="alert alert-info small mb-3">
                        <i class="bi bi-info-circle-fill me-1"></i> <strong>Panduan:</strong> Unduh template terlebih dahulu, isi data tanpa mengubah header kolom, simpan sebagai <b>.CSV</b>, lalu upload.
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Upload File CSV</label>
                        <input type="file" name="file_csv" class="form-control" required accept=".csv, .txt">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="import" class="btn btn-primary px-4">Proses Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Tambah Siswa Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">NISN</label>
                        <input type="number" name="nisn" class="form-control" required placeholder="0012345678">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Lengkap</label>
                        <input type="text" name="nama_siswa" class="form-control" required placeholder="Nama Siswa">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Tempat, Tanggal Lahir</label>
                        <input type="text" name="ttl" class="form-control" required placeholder="Kota, 01 Januari 2010">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Jenjang</label>
                            <select name="jenjang" id="jenjang_tambah" class="form-select" onchange="updateKelas('jenjang_tambah', 'kelas_tambah')">
                                <option value="MTS">MTS</option><option value="MA">MA</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Kelas</label>
                            <select name="kelas" id="kelas_tambah" class="form-select"><option value="7">7</option></select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-success px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">NISN</label>
                        <input type="number" name="nisn" id="edit_nisn" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Lengkap</label>
                        <input type="text" name="nama_siswa" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Tempat, Tanggal Lahir</label>
                        <input type="text" name="ttl" id="edit_ttl" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Jenjang</label>
                            <select name="jenjang" id="edit_jenjang" class="form-select" onchange="updateKelas('edit_jenjang', 'edit_kelas')">
                                <option value="MTS">MTS</option><option value="MA">MA</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Kelas</label>
                            <select name="kelas" id="edit_kelas" class="form-select"></select>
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
    function updateKelas(idJenjang, idKelas) {
        var jenjang = document.getElementById(idJenjang).value;
        var kelasSelect = document.getElementById(idKelas);
        kelasSelect.innerHTML = "";
        var options = (jenjang === "MTS") ? ["7", "8", "9"] : ["10", "11", "12"];
        options.forEach(function(k) {
            var option = document.createElement("option");
            option.value = k; option.text = k; kelasSelect.appendChild(option);
        });
    }

    async function downloadBarcode(imageSrc, fileName) {
        try {
            const image = await fetch(imageSrc);
            const imageBlog = await image.blob();
            const imageURL = URL.createObjectURL(imageBlog);
            const link = document.createElement('a');
            link.href = imageURL; link.download = fileName;
            document.body.appendChild(link); link.click(); document.body.removeChild(link);
        } catch (e) { alert("Gagal mengunduh gambar."); }
    }

    document.addEventListener("DOMContentLoaded", function(){
        updateKelas('jenjang_tambah', 'kelas_tambah');
        var editBtns = document.querySelectorAll('.btn-edit');
        editBtns.forEach(function(btn){
            btn.addEventListener('click', function(){
                document.getElementById('edit_id').value = this.getAttribute('data-id');
                document.getElementById('edit_nisn').value = this.getAttribute('data-nisn');
                document.getElementById('edit_nama').value = this.getAttribute('data-nama');
                document.getElementById('edit_ttl').value = this.getAttribute('data-ttl');
                document.getElementById('edit_jenjang').value = this.getAttribute('data-jenjang');
                
                // Trigger updateKelas dulu, baru set value kelas
                updateKelas('edit_jenjang', 'edit_kelas');
                
                // Kasih delay dikit biar option ke-render dulu
                setTimeout(() => {
                    document.getElementById('edit_kelas').value = this.getAttribute('data-kelas');
                }, 100);
            });
        });
    });
</script>

<?php include 'footer.php'; ?>