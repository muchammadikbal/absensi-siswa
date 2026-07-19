<?php
include '../config.php'; // Memuat koneksi dan timezone
header('Content-Type: application/json');

// 1. Tangkap dan Amankan Data
$nisn       = isset($_POST['nisn']) ? mysqli_real_escape_string($conn, $_POST['nisn']) : '';
$mapel      = isset($_POST['mapel']) ? mysqli_real_escape_string($conn, $_POST['mapel']) : '';
$guru_id    = isset($_POST['guru_id']) ? mysqli_real_escape_string($conn, $_POST['guru_id']) : '';
// Tangkap parameter tanggal dari input scanner/browser
$tgl_absen  = isset($_POST['tgl_absen']) ? mysqli_real_escape_string($conn, $_POST['tgl_absen']) : date('Y-m-d');

if (empty($nisn) || empty($mapel) || empty($guru_id)) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap!']);
    exit;
}

// 2. Cari Siswa berdasarkan NISN
$query_siswa = mysqli_query($conn, "SELECT id, nama_siswa FROM siswas WHERE nisn = '$nisn'");
$siswa = mysqli_fetch_assoc($query_siswa);

if (!$siswa) {
    echo json_encode(['status' => 'error', 'message' => 'NISN Tidak Ditemukan!']);
    exit;
}

$id_siswa = $siswa['id'];
$nama_siswa = $siswa['nama_siswa'];

// 3. Cek Apakah Sudah Absen di Mapel ini pada Tanggal yang Dipilih
// Kita menggunakan $tgl_absen, bukan date('Y-m-d') statis, agar sinkron dengan pilihan guru
$cek_absen = mysqli_query($conn, "SELECT id FROM absensis 
    WHERE siswa_id = '$id_siswa' 
    AND mapel = '$mapel' 
    AND DATE(waktu_absen) = '$tgl_absen'");

if (mysqli_num_rows($cek_absen) > 0) {
    $tgl_format = date('d/m/Y', strtotime($tgl_absen));
    echo json_encode(['status' => 'error', 'message' => "Siswa $nama_siswa sudah absen pada $tgl_format!"]);
    exit;
}

// 4. Siapkan Waktu Simpan
// Menggabungkan tanggal pilihan guru dengan Jam-Menit-Detik saat ini
$jam_sekarang = date('H:i:s');
$waktu_final = $tgl_absen . ' ' . $jam_sekarang;

// 5. Simpan Kehadiran
$simpan = mysqli_query($conn, "INSERT INTO absensis (guru_id, siswa_id, mapel, status, waktu_absen) 
    VALUES ('$guru_id', '$id_siswa', '$mapel', 'Hadir', '$waktu_final')");

if ($simpan) {
    echo json_encode([
        'status' => 'success', 
        'nama' => $nama_siswa,
        'message' => 'Berhasil absen untuk tanggal ' . date('d M Y', strtotime($tgl_absen))
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal simpan ke Database: ' . mysqli_error($conn)]);
}
?>