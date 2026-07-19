<?php
// Panggil library FPDF
require('../assets/fpdf/fpdf.php');
include '../config.php';

// Ambil Data Filter dari URL
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$id_guru = isset($_GET['guru_id']) ? $_GET['guru_id'] : '';
$mapel_filter = isset($_GET['mapel']) ? $_GET['mapel'] : '';

// Keamanan: Escape string untuk query SQL (Penting untuk nama mapel bertanda petik)
$safe_mapel = mysqli_real_escape_string($conn, $mapel_filter);

// Hitung jumlah hari dalam bulan tersebut
$jumlah_hari = cal_days_in_month(CAL_GREGORIAN, (int)$bulan, (int)$tahun);

// Array Nama Bulan Indonesia
$nama_bulan = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

// 1. Ambil semua siswa yang pernah absen dengan guru & mapel tersebut
$query_siswa = "SELECT DISTINCT siswas.id, siswas.nama_siswa, siswas.kelas 
                FROM absensis 
                JOIN siswas ON absensis.siswa_id = siswas.id 
                WHERE absensis.guru_id = '$id_guru' 
                AND absensis.mapel = '$safe_mapel'
                AND MONTH(absensis.waktu_absen) = '$bulan' 
                AND YEAR(absensis.waktu_absen) = '$tahun'
                ORDER BY siswas.kelas ASC, siswas.nama_siswa ASC";
$sql_siswa = mysqli_query($conn, $query_siswa);

// 2. Mapping data absensi ke array [siswa_id][tanggal]
$data_absen = [];
$query_all_absen = "SELECT siswa_id, DAY(waktu_absen) as tgl, status 
                    FROM absensis 
                    WHERE guru_id = '$id_guru' 
                    AND mapel = '$safe_mapel'
                    AND MONTH(waktu_absen) = '$bulan' 
                    AND YEAR(waktu_absen) = '$tahun'";
$sql_all_absen = mysqli_query($conn, $query_all_absen);
while($row = mysqli_fetch_assoc($sql_all_absen)) {
    $data_absen[$row['siswa_id']][$row['tgl']] = substr($row['status'], 0, 1);
}

// Ambil Data Guru
$q_guru = mysqli_query($conn, "SELECT nama_guru, nip FROM gurus WHERE id = '$id_guru'");
$d_guru = mysqli_fetch_assoc($q_guru);

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,7,'LAPORAN REKAPITULASI ABSENSI SISWA',0,1,'C');
        $this->SetFont('Arial','',10);
        $this->Cell(0,5,'SISTEM ABSENSI BARCODE SEKOLAH',0,1,'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',7);
        $this->Cell(0,10,'Halaman '.$this->PageNo().'/{nb} - Keterangan: H=Hadir, S=Sakit, I=Izin, A=Alpha',0,0,'L');
    }
}

// Inisialisasi PDF Landscape
$pdf = new PDF('L','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();

// Info Laporan
$pdf->SetFont('Arial','B',9);
$pdf->Cell(30,5,'Bulan/Tahun',0,0);
$pdf->Cell(5,5,':',0,0);
$pdf->SetFont('Arial','',9);
$pdf->Cell(100,5, $nama_bulan[$bulan] . ' ' . $tahun, 0,1);

$pdf->SetFont('Arial','B',9);
$pdf->Cell(30,5,'Guru Pengajar',0,0);
$pdf->Cell(5,5,':',0,0);
$pdf->SetFont('Arial','',9);
$pdf->Cell(100,5, $d_guru['nama_guru'], 0,1);

$pdf->SetFont('Arial','B',9);
$pdf->Cell(30,5,'Mata Pelajaran',0,0);
$pdf->Cell(5,5,':',0,0);
$pdf->SetFont('Arial','',9);
// Decode nama mapel agar tanda petik tampil benar di PDF
$pdf->Cell(100,5, iconv('UTF-8', 'windows-1252', $mapel_filter), 0,1);
$pdf->Ln(3);

// --- HEADER TABEL ---
$pdf->SetFont('Arial','B',7);
$pdf->SetFillColor(230, 230, 230);

$pdf->Cell(8,10,'NO',1,0,'C',true);
$pdf->Cell(45,10,'NAMA SISWA',1,0,'C',true);
$pdf->Cell(12,10,'KELAS',1,0,'C',true);

$w_tgl = 5.5; 
for($i=1; $i<=31; $i++) {
    $pdf->Cell($w_tgl, 10, $i, 1, 0, 'C', true);
}

$pdf->Cell(7, 10, 'H', 1, 0, 'C', true);
$pdf->Cell(7, 10, 'S', 1, 0, 'C', true);
$pdf->Cell(7, 10, 'I', 1, 0, 'C', true);
$pdf->Cell(7, 10, 'A', 1, 1, 'C', true);

// --- ISI TABEL ---
$pdf->SetFont('Arial','',7);
$no = 1;

if(mysqli_num_rows($sql_siswa) > 0) {
    while($s = mysqli_fetch_assoc($sql_siswa)) {
        $pdf->Cell(8, 7, $no++, 1, 0, 'C');
        // Handle karakter nama siswa
        $nama_tampil = iconv('UTF-8', 'windows-1252', substr($s['nama_siswa'], 0, 25));
        $pdf->Cell(45, 7, $nama_tampil, 1, 0, 'L');
        $pdf->Cell(12, 7, $s['kelas'], 1, 0, 'C');

        $h=0; $s_ket=0; $i_ket=0; $a=0; 

        for($d=1; $d<=31; $d++) {
            $status = isset($data_absen[$s['id']][$d]) ? $data_absen[$s['id']][$d] : '';
            
            if($status == 'H') $h++;
            if($status == 'S') $s_ket++;
            if($status == 'I') $i_ket++;
            if($status == 'A') $a++;

            if($d > $jumlah_hari) {
                $pdf->SetFillColor(220,220,220);
                $pdf->Cell($w_tgl, 7, '', 1, 0, 'C', true);
            } else {
                $pdf->Cell($w_tgl, 7, $status, 1, 0, 'C');
            }
        }

        $pdf->Cell(7, 7, $h, 1, 0, 'C');
        $pdf->Cell(7, 7, $s_ket, 1, 0, 'C');
        $pdf->Cell(7, 7, $i_ket, 1, 0, 'C');
        $pdf->Cell(7, 7, $a, 1, 1, 'C');
    }
} else {
    $pdf->Cell(274, 10, 'Tidak ada data pada periode ini', 1, 1, 'C');
}

// --- TANDA TANGAN ---
$pdf->Ln(10);
$pdf->SetFont('Arial','',9);
$pdf->SetX(210); 
$pdf->Cell(60,5,'Dicetak pada: ' . date('d') . ' ' . $nama_bulan[date('m')] . ' ' . date('Y'),0,1,'C');
$pdf->SetX(210);
$pdf->Cell(60,5,'Guru Pengajar,',0,1,'C');
$pdf->Ln(15);
$pdf->SetX(210);
$pdf->SetFont('Arial','B',9);
$pdf->Cell(60,5, iconv('UTF-8', 'windows-1252', $d_guru['nama_guru']), 0,1,'C');
$pdf->SetX(210);
$pdf->SetFont('Arial','',9);
$pdf->Cell(60,5,'NIP. ' . ($d_guru['nip'] ? $d_guru['nip'] : '-'),0,1,'C');

// Output
// Bersihkan nama file dari karakter yang tidak didukung sistem file
$file_mapel = str_replace(["'", '"'], "", $mapel_filter);
$nama_file = 'Rekap_Absen_'.$file_mapel.'_'.$bulan.'_'.$tahun.'.pdf';

// 'I' untuk preview di browser, 'D' untuk paksa download
$pdf->Output('I', $nama_file);
?>