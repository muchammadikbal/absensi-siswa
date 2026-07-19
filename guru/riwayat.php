<?php
include 'header.php';

// --- LOGIKA FILTER ---
$search_pilih  = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$mapel_pilih   = isset($_GET['mapel']) ? $_GET['mapel'] : ''; // Akan di-escape saat masuk query
$tanggal_pilih = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
$bulan_pilih   = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_pilih   = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$status_pilih  = isset($_GET['status']) ? $_GET['status'] : '';

$id_guru_login = $_SESSION['user_id'];

// --- MENYUSUN QUERY DASAR ---
$base_query = "SELECT absensis.*, siswas.nama_siswa, siswas.kelas 
               FROM absensis 
               JOIN siswas ON absensis.siswa_id = siswas.id
               WHERE absensis.guru_id = '$id_guru_login' 
               AND MONTH(absensis.waktu_absen) = '$bulan_pilih' 
               AND YEAR(absensis.waktu_absen) = '$tahun_pilih'";

// Filter Pencarian Nama
if ($search_pilih != '') {
    $base_query .= " AND siswas.nama_siswa LIKE '%$search_pilih%'";
}

// Filter Mapel (Gunakan mysqli_real_escape_string untuk menangani tanda petik)
if ($mapel_pilih != '') {
    $safe_mapel = mysqli_real_escape_string($conn, $mapel_pilih);
    $base_query .= " AND absensis.mapel = '$safe_mapel'";
}

// Filter Tanggal
if ($tanggal_pilih != '') {
    $base_query .= " AND DAY(absensis.waktu_absen) = '$tanggal_pilih'";
}

// Filter Status
if ($status_pilih != '') {
    $base_query .= " AND absensis.status = '$status_pilih'";
}

// --- LOGIKA PAGINATION ---
$batas = 15;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

// 1. Hitung Total Data
$query_count = str_replace("SELECT absensis.*, siswas.nama_siswa, siswas.kelas", "SELECT COUNT(*) as total", $base_query);
$result_count = mysqli_query($conn, $query_count);
$total_data = mysqli_fetch_assoc($result_count)['total'];
$total_halaman = ceil($total_data / $batas);

// 2. Query Data Tampil
$query_show = $base_query . " ORDER BY absensis.waktu_absen DESC LIMIT $halaman_awal, $batas";
$sql = mysqli_query($conn, $query_show);

$no = $halaman_awal + 1;
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h2 fw-bold text-success"><i class="bi bi-clock-history me-2"></i>Riwayat Absensi</h1>
        <p class="text-muted small mb-0">Laporan kehadiran siswa (Total: <?= $total_data ?> Data).</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="cetak_laporan.php?guru_id=<?= $id_guru_login ?>&bulan=<?= $bulan_pilih ?>&tahun=<?= $tahun_pilih ?>&mapel=<?= urlencode($mapel_pilih) ?>" 
           target="_blank" 
           class="btn btn-danger shadow-sm">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Cetak Laporan PDF
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body bg-light rounded">
        <form method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="halaman" value="1">

            <div class="col-12 mb-2">
                <label class="form-label small fw-bold text-muted">Cari Nama Siswa</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Ketik nama siswa..." value="<?= htmlspecialchars($search_pilih) ?>" onchange="this.form.submit()">
                </div>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small fw-bold text-muted">Tanggal</label>
                <select name="tanggal" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Tgl</option>
                    <?php
                    for ($d = 1; $d <= 31; $d++) {
                        $sel = ($d == $tanggal_pilih) ? 'selected' : '';
                        echo "<option value='$d' $sel>$d</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label small fw-bold text-muted">Bulan</label>
                <select name="bulan" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php
                    $bulan_array = [
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                    ];
                    foreach ($bulan_array as $k => $v) {
                        $sel = ($k == $bulan_pilih) ? 'selected' : '';
                        echo "<option value='$k' $sel>$v</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small fw-bold text-muted">Tahun</label>
                <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php
                    $thn_skrg = date('Y');
                    for ($t = $thn_skrg; $t >= $thn_skrg - 2; $t--) {
                        $sel = ($t == $tahun_pilih) ? 'selected' : '';
                        echo "<option value='$t' $sel>$t</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label small fw-bold text-muted">Status</label>
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Hadir" <?= $status_pilih=='Hadir'?'selected':'' ?>>Hadir</option>
                    <option value="Sakit" <?= $status_pilih=='Sakit'?'selected':'' ?>>Sakit</option>
                    <option value="Izin" <?= $status_pilih=='Izin'?'selected':'' ?>>Izin</option>
                    <option value="Alpha" <?= $status_pilih=='Alpha'?'selected':'' ?>>Alpha</option>
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted">Mata Pelajaran</label>
                <select name="mapel" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Mapel</option>
                    <?php
                    $q_mapel_list = mysqli_query($conn, "SELECT DISTINCT mapel FROM absensis WHERE guru_id = '$id_guru_login'");
                    while($m = mysqli_fetch_assoc($q_mapel_list)) {
                        $sel = ($m['mapel'] == $mapel_pilih) ? 'selected' : '';
                        echo "<option value='".htmlspecialchars($m['mapel'])."' $sel>".$m['mapel']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-12 col-md-2">
                <a href="riwayat.php" class="btn btn-sm btn-secondary w-100 fw-bold">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th class="ps-4 py-3" width="5%">No</th>
                        <th class="py-3">Waktu</th>
                        <th class="py-3">Hari, Tanggal</th>
                        <th class="py-3">Info Siswa</th>
                        <th class="py-3">Mapel</th>
                        <th class="text-center py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($sql) > 0) {
                        while ($row = mysqli_fetch_assoc($sql)) {
                            $timestamp = strtotime($row['waktu_absen']);
                            $hari_arr = ['Sunday'=>'Minggu', 'Monday'=>'Senin', 'Tuesday'=>'Selasa', 'Wednesday'=>'Rabu', 'Thursday'=>'Kamis', 'Friday'=>'Jumat', 'Saturday'=>'Sabtu'];
                            $bulan_arr = [1=>'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                            
                            $hari = $hari_arr[date('l', $timestamp)];
                            $tgl_angka = date('d', $timestamp);
                            $bln = $bulan_arr[(int)date('m', $timestamp)];
                            $thn = date('Y', $timestamp);
                            $jam = date('H:i', $timestamp);
                            $format_tanggal = "$hari, $tgl_angka $bln $thn";

                            $badge = 'bg-secondary';
                            if($row['status'] == 'Hadir') $badge = 'bg-success';
                            if($row['status'] == 'Sakit') $badge = 'bg-warning text-dark';
                            if($row['status'] == 'Izin') $badge = 'bg-info text-dark';
                            if($row['status'] == 'Alpha') $badge = 'bg-danger';
                    ?>
                        <tr>
                            <td class="text-center text-muted fw-bold"><?= $no++ ?></td>
                            <td class="fw-bold text-dark"><?= $jam ?></td>
                            <td class="text-muted small"><?= $format_tanggal ?></td>
                            <td>
                                <span class="fw-bold text-dark"><?= htmlspecialchars($row['nama_siswa']) ?></span>
                                <br><small class="text-muted text-uppercase" style="font-size: 0.75rem;">Kelas <?= $row['kelas'] ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['mapel']) ?></td>
                            <td class="text-center">
                                <span class="badge rounded-pill <?= $badge ?> px-3"><?= $row['status'] ?></span>
                                <?php if($row['keterangan']) echo "<div class='small fst-italic mt-1 text-muted'>".htmlspecialchars($row['keterangan'])."</div>"; ?>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center py-5 text-muted'>
                                <i class='bi bi-inbox fs-1 d-block mb-2 opacity-25'></i>
                                Tidak ada data absensi ditemukan.
                              </td></tr>";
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
            <a class="page-link border-0 shadow-sm rounded-start" href="?halaman=<?= $halaman - 1 ?>&bulan=<?= $bulan_pilih ?>&tahun=<?= $tahun_pilih ?>&status=<?= $status_pilih ?>&tanggal=<?= $tanggal_pilih ?>&search=<?= urlencode($search_pilih) ?>&mapel=<?= urlencode($mapel_pilih) ?>">
                <i class="bi bi-chevron-left"></i>
            </a>
        </li>

        <?php for($x = 1; $x <= $total_halaman; $x++): ?>
            <li class="page-item <?= ($halaman == $x) ? 'active' : '' ?>">
                <a class="page-link border-0 shadow-sm mx-1 rounded-circle" href="?halaman=<?= $x ?>&bulan=<?= $bulan_pilih ?>&tahun=<?= $tahun_pilih ?>&status=<?= $status_pilih ?>&tanggal=<?= $tanggal_pilih ?>&search=<?= urlencode($search_pilih) ?>&mapel=<?= urlencode($mapel_pilih) ?>">
                    <?= $x ?>
                </a>
            </li>
        <?php endfor; ?>

        <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : '' ?>">
            <a class="page-link border-0 shadow-sm rounded-end" href="?halaman=<?= $halaman + 1 ?>&bulan=<?= $bulan_pilih ?>&tahun=<?= $tahun_pilih ?>&status=<?= $status_pilih ?>&tanggal=<?= $tanggal_pilih ?>&search=<?= urlencode($search_pilih) ?>&mapel=<?= urlencode($mapel_pilih) ?>">
                <i class="bi bi-chevron-right"></i>
            </a>
        </li>
    </ul>
</nav>
<?php endif; ?>

<?php include 'footer.php'; ?>