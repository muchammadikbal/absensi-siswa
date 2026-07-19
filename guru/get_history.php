<?php
include '../config.php';
session_start();

$id_guru = $_SESSION['user_id'];
$mapel = mysqli_real_escape_string($conn, $_GET['mapel']);

// Ambil tanggal dari parameter GET, jika tidak ada gunakan tanggal hari ini
$tgl = isset($_GET['tgl']) ? mysqli_real_escape_string($conn, $_GET['tgl']) : date('Y-m-d');

// Query disesuaikan untuk memfilter berdasarkan tanggal yang dipilih ($tgl)
$sql = mysqli_query($conn, "SELECT siswas.nama_siswa, siswas.kelas, absensis.id AS id_absen, absensis.waktu_absen, absensis.status 
    FROM absensis JOIN siswas ON absensis.siswa_id = siswas.id 
    WHERE absensis.guru_id = '$id_guru' 
    AND absensis.mapel = '$mapel' 
    AND DATE(absensis.waktu_absen) = '$tgl' 
    ORDER BY absensis.id DESC");

if (mysqli_num_rows($sql) > 0) {
    while($row = mysqli_fetch_assoc($sql)){
        $jam = date('H:i', strtotime($row['waktu_absen']));
        $status = $row['status'];
        
        // Penentuan warna badge berdasarkan status
        $color = 'danger';
        if ($status == 'Hadir') $color = 'success';
        elseif ($status == 'Sakit') $color = 'warning text-dark';
        elseif ($status == 'Izin') $color = 'info text-dark';
        ?>
        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <div>
                <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_siswa']) ?></div>
                <small class="text-muted"><?= htmlspecialchars($row['kelas']) ?> • <?= $jam ?> WIB</small>
            </div>
            <div class="text-end">
                <span class="badge bg-<?= $color ?> rounded-pill mb-1"><?= $status ?></span><br>
                <a href="absensi.php?op=hapus&id=<?= $row['id_absen'] ?>&mapel=<?= urlencode($_GET['mapel']) ?>&tgl=<?= $tgl ?>" 
                   class="text-danger small text-decoration-none" onclick="return confirm('Hapus data absen ini?')">
                    <i class="bi bi-trash me-1"></i>Hapus
                </a>
            </div>
        </li>
        <?php
    }
} else {
    // Tampilan jika data kosong pada tanggal tersebut
    echo "<li class='list-group-item text-center text-muted py-5'>
            <i class='bi bi-clipboard-x fs-1 d-block mb-2'></i>
            Belum ada aktivitas absensi<br>pada tanggal " . date('d/m/Y', strtotime($tgl)) . "
          </li>";
}
?>