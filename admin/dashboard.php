<?php include 'header.php'; ?>

<?php
$jml_guru = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM gurus"));
$jml_siswa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM siswas"));
$jml_absen_hari_ini = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM absensis WHERE DATE(waktu_absen) = CURDATE()"));
?>

<div class="card shadow-sm mb-4 border-0 bg-primary text-white" style="border-radius: 15px; background: linear-gradient(45deg, #0d6efd, #0dcaf0);">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            
            <div>
                <h6 class="text-white-50 text-uppercase mb-1">
                    <i class="bi bi-speedometer2 me-1"></i> Admin Panel
                </h6>
                <h2 class="fw-bold mb-0">Selamat Datang, <?= $_SESSION['nama']; ?></h2>
                <p class="mb-0 text-white-50 small">Kelola data sekolah dengan mudah dan cepat.</p>
            </div>

            <div class="text-end mt-3 mt-md-0">
                <div class="fs-5" id="tanggal-digital" style="font-weight: 300;">Loading...</div>
                <div class="display-4 fw-bold" id="jam-digital" style="font-family: 'Consolas', monospace; letter-spacing: 2px;">00:00:00</div>
            </div>

        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 py-2" style="border-left: 5px solid #0d6efd;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Guru</div>
                        <div class="h3 mb-0 fw-bold text-gray-800"><?= $jml_guru ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-person-workspace fs-1 text-gray-300 text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 py-2" style="border-left: 5px solid #198754;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Siswa</div>
                        <div class="h3 mb-0 fw-bold text-gray-800"><?= $jml_siswa ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-people-fill fs-1 text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 py-2" style="border-left: 5px solid #ffc107;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">Hadir Hari Ini</div>
                        <div class="h3 mb-0 fw-bold text-gray-800"><?= $jml_absen_hari_ini ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-qr-code-scan fs-1 text-warning opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <img src="https://img.freepik.com/free-vector/setup-analytics-concept-illustration_114360-1438.jpg" alt="Admin Illustration" style="width: 100%; max-width: 300px;" class="mb-3">
                <h5 class="text-muted">Sistem Siap Digunakan</h5>
                <p class="text-muted small">Pantau terus kehadiran siswa untuk kedisiplinan yang lebih baik.</p>
            </div>
        </div>
    </div>
</div>

<script>
    function updateWaktu() {
        const now = new Date();
        
        // Format Tanggal: Minggu, 1 Februari 2026
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('tanggal-digital').innerText = now.toLocaleDateString('id-ID', options);

        // Format Jam: 14:05:33
        document.getElementById('jam-digital').innerText = now.toLocaleTimeString('id-ID');
    }

    setInterval(updateWaktu, 1000);
    updateWaktu(); // Jalankan langsung
</script>

<?php include 'footer.php'; ?>