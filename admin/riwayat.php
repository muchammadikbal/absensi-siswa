<?php
include 'header.php';

// --- LOGIKA FILTER ---
$search_pilih = isset($_GET['search']) ? $_GET['search'] : '';
$bulan_pilih  = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_pilih  = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$guru_pilih   = isset($_GET['guru']) ? $_GET['guru'] : '';

// --- MENYUSUN QUERY DASAR (UNTUK DATA & HITUNG TOTAL) ---
$base_query = "SELECT absensis.*, siswas.nama_siswa, siswas.kelas, gurus.nama_guru 
               FROM absensis 
               JOIN siswas ON absensis.siswa_id = siswas.id
               JOIN gurus ON absensis.guru_id = gurus.id
               WHERE MONTH(absensis.waktu_absen) = '$bulan_pilih' 
               AND YEAR(absensis.waktu_absen) = '$tahun_pilih'";

// Filter Guru
if ($guru_pilih != '') {
    $base_query .= " AND absensis.guru_id = '$guru_pilih'";
}

// Filter Pencarian Nama Siswa (Baru)
if ($search_pilih != '') {
    $base_query .= " AND siswas.nama_siswa LIKE '%$search_pilih%'";
}

// --- LOGIKA PAGINATION (BATAS 15 DATA) ---
$batas = 15;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

// 1. Hitung Total Data (Untuk menentukan jumlah halaman)
$query_count = str_replace("SELECT absensis.*, siswas.nama_siswa, siswas.kelas, gurus.nama_guru", "SELECT COUNT(*) as total", $base_query);
$result_count = mysqli_query($conn, $query_count);
$total_data = mysqli_fetch_assoc($result_count)['total'];
$total_halaman = ceil($total_data / $batas);

// 2. Query Data Ditampilkan (Dengan LIMIT)
$query_show = $base_query . " ORDER BY absensis.waktu_absen DESC LIMIT $halaman_awal, $batas";
$sql = mysqli_query($conn, $query_show);

// Nomor urut tabel (sesuai halaman)
$no = $halaman_awal + 1;
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h2 fw-bold text-primary"><i class="bi bi-clock-history me-2"></i>Riwayat Kehadiran</h1>
        <p class="text-muted small mb-0">Laporan lengkap aktivitas absensi siswa (Total: <?= $total_data ?> Data).</p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-muted"><i class="bi bi-funnel me-1"></i> Filter & Pencarian</h6>
    </div>
    <div class="card-body bg-light">
        <form method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="halaman" value="1">

            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Cari Nama Siswa</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Ketik nama..." value="<?= $search_pilih ?>" onchange="this.form.submit()">
                </div>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted">Bulan</label>
                <select name="bulan" class="form-select" onchange="this.form.submit()">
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

            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted">Tahun</label>
                <select name="tahun" class="form-select" onchange="this.form.submit()">
                    <?php
                    $thn_skrg = date('Y');
                    for ($i = $thn_skrg; $i >= $thn_skrg - 3; $i--) {
                        $sel = ($i == $tahun_pilih) ? 'selected' : '';
                        echo "<option value='$i' $sel>$i</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Guru Pengajar</label>
                <select name="guru" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Semua Guru --</option>
                    <?php
                    $qg = mysqli_query($conn, "SELECT * FROM gurus ORDER BY nama_guru ASC");
                    while ($g = mysqli_fetch_assoc($qg)) {
                        $sel = ($g['id'] == $guru_pilih) ? 'selected' : '';
                        echo "<option value='{$g['id']}' $sel>{$g['nama_guru']} - {$g['mapel']}</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="col-md-2">
                <a href="riwayat.php" class="btn btn-secondary w-100">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th class="py-3 ps-4" width="5%">No</th>
                        <th class="py-3">Waktu & Tanggal</th>
                        <th class="py-3">Siswa</th>
                        <th class="py-3">Mata Pelajaran</th>
                        <th class="py-3">Guru</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($sql) > 0) {
                        while ($row = mysqli_fetch_assoc($sql)) {
                            
                            // FORMAT TANGGAL INDONESIA
                            $timestamp = strtotime($row['waktu_absen']);
                            $hari_arr = ['Sunday'=>'Minggu', 'Monday'=>'Senin', 'Tuesday'=>'Selasa', 'Wednesday'=>'Rabu', 'Thursday'=>'Kamis', 'Friday'=>'Jumat', 'Saturday'=>'Sabtu'];
                            $bulan_arr = [1=>'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                            
                            $hari = $hari_arr[date('l', $timestamp)];
                            $tgl_num = date('d', $timestamp);
                            $bln = $bulan_arr[(int)date('m', $timestamp)];
                            $thn = date('Y', $timestamp);
                            $jam = date('H:i', $timestamp);

                            $tgl_indo = "$hari, $tgl_num $bln $thn";

                            // LOGIKA WARNA BADGE
                            $badge = 'bg-secondary';
                            if($row['status'] == 'Hadir') $badge = 'bg-success';
                            if($row['status'] == 'Sakit') $badge = 'bg-warning text-dark';
                            if($row['status'] == 'Izin') $badge = 'bg-info text-dark';
                            if($row['status'] == 'Alpha') $badge = 'bg-danger';
                    ?>
                        <tr>
                            <td class="ps-4 text-muted fw-bold"><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= $jam ?></div>
                                <div class="small text-muted"><?= $tgl_indo ?></div>
                            </td>
                            <td>
                                <span class="fw-bold text-dark"><?= $row['nama_siswa'] ?></span>
                                <br>
                                <span class="badge bg-light text-secondary border"><?= $row['kelas'] ?></span>
                            </td>
                            <td><?= $row['mapel'] ?></td>
                            <td>
                                <div class="small text-muted">Oleh:</div>
                                <?= $row['nama_guru'] ?>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill <?= $badge ?> px-3 py-2"><?= $row['status'] ?></span>
                            </td>
                            <td>
                                <?php if(empty($row['keterangan'])): ?>
                                    <span class="text-muted small">-</span>
                                <?php else: ?>
                                    <span class="fst-italic text-muted small"><?= $row['keterangan'] ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center py-5 text-muted'>
                                <i class='bi bi-search display-1 d-block mb-3 opacity-25'></i>
                                Tidak ada data yang cocok dengan filter pencarian.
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
            <a class="page-link border-0 shadow-sm rounded-start" href="?halaman=<?= $halaman - 1 ?>&bulan=<?= $bulan_pilih ?>&tahun=<?= $tahun_pilih ?>&guru=<?= $guru_pilih ?>&search=<?= $search_pilih ?>">
                <i class="bi bi-chevron-left"></i>
            </a>
        </li>

        <?php for($x = 1; $x <= $total_halaman; $x++): ?>
            <li class="page-item <?= ($halaman == $x) ? 'active' : '' ?>">
                <a class="page-link border-0 shadow-sm mx-1 rounded-circle" href="?halaman=<?= $x ?>&bulan=<?= $bulan_pilih ?>&tahun=<?= $tahun_pilih ?>&guru=<?= $guru_pilih ?>&search=<?= $search_pilih ?>">
                    <?= $x ?>
                </a>
            </li>
        <?php endfor; ?>

        <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : '' ?>">
            <a class="page-link border-0 shadow-sm rounded-end" href="?halaman=<?= $halaman + 1 ?>&bulan=<?= $bulan_pilih ?>&tahun=<?= $tahun_pilih ?>&guru=<?= $guru_pilih ?>&search=<?= $search_pilih ?>">
                <i class="bi bi-chevron-right"></i>
            </a>
        </li>
    </ul>
</nav>
<?php endif; ?>

<?php include 'footer.php'; ?>