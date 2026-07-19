<?php
include '../config.php';
session_start();

if (isset($_POST['simpan_manual'])) {
    $guru_id = $_SESSION['user_id'];
    $siswa_id = $_POST['siswa_id'];
    
    // Ambil tanggal dari form, jika kosong gunakan hari ini (fallback)
    $tgl_absen = isset($_POST['tgl_absen']) ? mysqli_real_escape_string($conn, $_POST['tgl_absen']) : date('Y-m-d');
    
    // Gunakan mysqli_real_escape_string untuk keamanan data
    $mapel = mysqli_real_escape_string($conn, $_POST['mapel']);
    $status = mysqli_real_escape_string($conn, $_POST['status']); // Sakit / Izin / Alpha / Hadir
    $keterangan = isset($_POST['keterangan']) ? mysqli_real_escape_string($conn, $_POST['keterangan']) : '';

    // 1. Cek apakah siswa sudah absen di mapel tersebut pada TANGGAL yang dipilih
    $cek = mysqli_query($conn, "SELECT id FROM absensis WHERE siswa_id='$siswa_id' AND mapel='$mapel' AND DATE(waktu_absen)='$tgl_absen'");
    
    // Persiapan variable untuk redirect (agar posisi tanggal dan mapel tidak hilang)
    $mapel_url = urlencode($_POST['mapel']);

    if (mysqli_num_rows($cek) > 0) {
        $tgl_indo = date('d/m/Y', strtotime($tgl_absen));
        echo "<script>alert('Siswa ini sudah diabsen pada tanggal $tgl_indo!'); window.location='absensi.php?mapel=$mapel_url&tgl=$tgl_absen';</script>";
    } else {
        // 2. Siapkan waktu absen: Tanggal pilihan + Jam sekarang agar log waktu tetap ada
        $waktu_final = $tgl_absen . ' ' . date('H:i:s');

        // 3. Query Insert
        $query = "INSERT INTO absensis (guru_id, siswa_id, mapel, status, keterangan, waktu_absen) 
                  VALUES ('$guru_id', '$siswa_id', '$mapel', '$status', '$keterangan', '$waktu_final')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Data berhasil disimpan untuk tanggal ".date('d-m-Y', strtotime($tgl_absen))."'); window.location='absensi.php?mapel=$mapel_url&tgl=$tgl_absen';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
} else {
    // Jika diakses tanpa submit form
    header("Location: absensi.php");
}
?>