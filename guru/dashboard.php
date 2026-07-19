<?php include 'header.php'; ?>

<div class="card shadow-sm mb-4 border-0 text-white" style="border-radius: 15px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h6 class="text-white-50 text-uppercase mb-1">
                    <i class="bi bi-mortarboard-fill me-1"></i> Panel Guru 
                    <?php 
                        // Tampilkan badge jenjang di header
                        $j_list = explode(',', $data_guru['jenjang']);
                        foreach($j_list as $jl) echo "<span class='badge bg-white text-success ms-1' style='font-size:10px'>$jl</span>";
                    ?>
                </h6>
                <h2 class="fw-bold mb-0">Halo, <?= explode(' ', $data_guru['nama_guru'])[0] ?>!</h2>
                <p class="mb-0 text-white-50 small">Selamat datang kembali di panel absensi.</p>
            </div>

            <div class="text-end mt-3 mt-md-0">
                <div class="fs-6" id="tanggal-hari-ini" style="font-weight: 300;">Loading...</div>
                <div class="display-5 fw-bold" id="jam-digital" style="font-family: 'Consolas', monospace; letter-spacing: 1px;">00:00</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100 bg-white text-center p-4">
            <div class="mb-3">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="bi bi-qr-code-scan fs-1 text-success"></i>
                </div>
            </div>
            <h5 class="fw-bold text-dark">Mulai Absensi</h5>
            <p class="text-muted small mb-4">Scan barcode kartu pelajar siswa untuk mencatat kehadiran.</p>
            <a href="absensi.php" class="btn btn-lg btn-success w-100 rounded-pill shadow-sm" style="background: linear-gradient(45deg, #11998e, #38ef7d); border: none;">
                <i class="bi bi-camera-fill me-2"></i> BUKA SCANNER
            </a>
        </div>
    </div>

    <div class="col-md-7">
        <div class="row g-3">
            <div class="col-6">
                <div class="card border-0 shadow-sm h-100" style="background-color: #e8f5e9; border-left: 5px solid #28a745;">
                    <div class="card-body">
                        <h6 class="text-success text-uppercase small fw-bold mb-2">Hadir Hari Ini</h6>
                        <?php
                        $tgl = date('Y-m-d');
                        $id_guru = $data_guru['id'];
                        $hitung = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM absensis WHERE guru_id='$id_guru' AND DATE(waktu_absen)='$tgl'"));
                        ?>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="display-4 fw-bold text-dark"><?= $hitung ?></span>
                            <i class="bi bi-person-check-fill fs-1 text-success opacity-25"></i>
                        </div>
                        <div class="small text-muted mt-2">Siswa Terabsen</div>
                    </div>
                </div>
            </div>

            <div class="col-6">
                <div class="card border-0 shadow-sm h-100" style="background-color: #e0f7fa; border-left: 5px solid #00bcd4;">
                    <div class="card-body">
                        <h6 class="text-info text-uppercase small fw-bold mb-2">Total Siswa (<?= $data_guru['jenjang'] ?>)</h6>
                        <?php
                        // Logika: Ambil semua jenjang guru, ubah jadi format ('MA','MTS') untuk query IN
                        $array_jenjang = explode(',', $data_guru['jenjang']);
                        $string_jenjang = "'" . implode("','", $array_jenjang) . "'";
                        
                        $total_siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as total FROM siswas WHERE jenjang IN ($string_jenjang)"));
                        ?>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="display-4 fw-bold text-dark"><?= $total_siswa['total'] ?></span>
                            <i class="bi bi-people-fill fs-1 text-info opacity-25"></i>
                        </div>
                        <div class="small text-muted mt-2">Total Cakupan</div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card border-0 shadow-sm bg-white">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-3">
                            <span class="badge bg-warning text-dark p-3 rounded-circle"><i class="bi bi-book-half fs-4"></i></span>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Mata Pelajaran Anda</h6>
                            <p class="text-muted small mb-0"><?= $data_guru['mapel'] ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-success"><i class="bi bi-bar-chart-steps me-2"></i>Sebaran Siswa Per Kelas</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Kelas</th>
                        <th>Jenjang</th>
                        <th class="text-end pe-4">Jumlah Siswa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query menggunakan IN agar kelas dari MA dan MTS muncul semua jika guru mengajar keduanya
                    $q_kelas = mysqli_query($conn, "SELECT kelas, jenjang, COUNT(*) as total 
                                                  FROM siswas 
                                                  WHERE jenjang IN ($string_jenjang) 
                                                  GROUP BY kelas, jenjang 
                                                  ORDER BY jenjang DESC, kelas ASC");
                    
                    if(mysqli_num_rows($q_kelas) > 0){
                        while($k = mysqli_fetch_assoc($q_kelas)){
                    ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark"><?= $k['kelas'] ?></td>
                            <td>
                                <span class="badge <?= $k['jenjang'] == 'MA' ? 'bg-success' : 'bg-info' ?> rounded-pill">
                                    <?= $k['jenjang'] ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <span class="fw-bold"><?= $k['total'] ?></span> <small class="text-muted">Siswa</small>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='3' class='text-center py-4 text-muted'>Tidak ada data siswa untuk jenjang Anda.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function updateWaktu() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('tanggal-hari-ini').innerText = now.toLocaleDateString('id-ID', options);
        document.getElementById('jam-digital').innerText = now.toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'});
    }
    setInterval(updateWaktu, 1000);
    updateWaktu();
</script>

<?php include 'footer.php'; ?>