<?php 
include 'header.php'; 

// --- 0. LOGIKA HAPUS / RESET ABSENSI ---
if (isset($_GET['op']) && $_GET['op'] == 'hapus') {
    $id_absen = $_GET['id'];
    $mapel_kembali = addslashes($_GET['mapel']);
    $tgl_kembali = $_GET['tgl'];
    
    $hapus = mysqli_query($conn, "DELETE FROM absensis WHERE id = '$id_absen'");
    
    if($hapus) {
        echo "<script>alert('Data absensi berhasil di-reset.'); window.location='absensi.php?mapel=".urlencode($mapel_kembali)."&tgl=".$tgl_kembali."';</script>";
    }
}

// Ambil tanggal dari URL, jika tidak ada gunakan tanggal hari ini
$tgl_pilih = isset($_GET['tgl']) ? $_GET['tgl'] : date('Y-m-d');
?>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<div class="row justify-content-center">
    <div class="col-md-6">

        <?php if (!isset($_GET['mapel'])): 
            $mapel_guru = explode(',', $data_guru['mapel']);
        ?>
            <div class="card border-0 shadow-sm mt-3" style="border-radius: 20px;">
                <div class="card-body p-5 text-center">
                    <div class="mb-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="bi bi-journals fs-1 text-success"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold text-dark mb-2">Pilih Mata Pelajaran</h4>
                    <p class="text-muted mb-4 small">Silahkan pilih mata pelajaran untuk memulai absensi.</p>
                    
                    <div class="d-grid gap-3">
                        <?php foreach ($mapel_guru as $m): $m = trim($m); ?>
                            <a href="absensi.php?mapel=<?= urlencode($m) ?>&tgl=<?= $tgl_pilih ?>" class="btn btn-outline-success btn-lg fw-bold py-3 rounded-pill shadow-sm" style="border-width: 2px;">
                                <?= $m ?> <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        
        <?php else: 
            $mapel_aktif = $_GET['mapel'];
            $id_guru = $data_guru['id'];
        ?>
            <div class="card border-0 shadow-sm mb-3 text-white" style="border-radius: 15px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <small class="text-white-50 text-uppercase fw-bold" style="font-size: 0.7rem;">Mata Pelajaran Aktif</small>
                            <h5 class="mb-0 fw-bold"><i class="bi bi-journal-text me-2"></i><?= htmlspecialchars($mapel_aktif) ?></h5>
                        </div>
                        <a href="absensi.php" class="btn btn-sm btn-light text-success fw-bold rounded-pill px-3 shadow-sm">
                            <i class="bi bi-arrow-repeat me-1"></i> Ganti
                        </a>
                    </div>
                    
                    <div class="bg-white bg-opacity-20 p-2 rounded-3">
                        <label class="small fw-bold mb-1 d-block"><i class="bi bi-calendar-event me-1"></i> Tanggal Absensi:</label>
                        <input type="date" id="tgl_pilih" class="form-control form-control-sm border-0 shadow-none" 
                               value="<?= $tgl_pilih ?>" 
                               onchange="window.location.href='absensi.php?mapel=<?= urlencode($mapel_aktif) ?>&tgl='+this.value">
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
                <div class="card-body p-3">
                    <label class="form-label small fw-bold text-muted"><i class="bi bi-camera-video me-1"></i> Pilih Kamera</label>
                    <select id="camera-selection" class="form-select form-select-sm mb-3 rounded-pill"></select>
                    
                    <div class="row g-2">
                        <div class="col-6">
                            <button id="start-btn" class="btn btn-success w-100 fw-bold rounded-pill">
                                <i class="bi bi-play-circle me-1"></i> Buka Kamera
                            </button>
                        </div>
                        <div class="col-6">
                            <button id="stop-btn" class="btn btn-danger w-100 fw-bold rounded-pill" disabled>
                                <i class="bi bi-stop-circle me-1"></i> Stop Kamera
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3 overflow-hidden" style="border-radius: 15px; background: #000;">
                <div class="card-body p-0 position-relative">
                    <div id="reader" style="width: 100%;"></div>
                    <div id="scan-feedback" class="position-absolute top-50 start-50 translate-middle text-center w-75" style="display:none; z-index: 10;">
                        <div class="bg-white p-3 rounded-3 shadow-lg border-bottom border-4 border-success">
                             <div id="feedback-icon" class="mb-2"></div>
                             <div id="feedback-text" class="fw-bold small"></div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white text-center py-2">
                    <h6 id="hasil-scan" class="small fw-bold text-muted mb-0">
                        Status: <span id="camera-status" class="text-danger">Kamera Off</span>
                    </h6>
                </div>
            </div>

            <button class="btn btn-warning w-100 py-3 fw-bold rounded-pill shadow-sm mb-4 text-white" 
                    data-bs-toggle="modal" data-bs-target="#modalManual" 
                    style="background: linear-gradient(45deg, #ff9966, #ff5e62); border:none;">
                <i class="bi bi-pencil-square me-2"></i> Input Manual (Izin/Sakit/Alpha)
            </button>

            <div class="card border-0 shadow-sm mb-5" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-success"><i class="bi bi-clock-history me-2"></i>Absen: <?= date('d M Y', strtotime($tgl_pilih)) ?></h6>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill" id="total-count">0</span>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush" id="history-list">
                        <li class='list-group-item text-center text-muted py-4'>Memuat data...</li>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (isset($mapel_aktif)): ?>
<div class="modal fade" id="modalManual" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold">Input Manual (<?= date('d/m/Y', strtotime($tgl_pilih)) ?>)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses_manual.php" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="mapel" value="<?= htmlspecialchars($mapel_aktif) ?>">
                    <input type="hidden" name="tgl_absen" value="<?= $tgl_pilih ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Pilih Siswa</label>
                        <select name="siswa_id" class="form-select shadow-sm" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php
                            $safe_mapel = mysqli_real_escape_string($conn, $mapel_aktif);
                            $array_jenjang = explode(',', $data_guru['jenjang']);
                            $string_jenjang = "'" . implode("','", $array_jenjang) . "'";
                            
                            // Query siswa yang BELUM absen pada tanggal yang dipilih
                            $query_siswa = "SELECT id, nama_siswa, kelas FROM siswas 
                                            WHERE jenjang IN ($string_jenjang) 
                                            AND id NOT IN (SELECT siswa_id FROM absensis WHERE mapel = '$safe_mapel' AND DATE(waktu_absen) = '$tgl_pilih')
                                            ORDER BY kelas ASC, nama_siswa ASC";
                            $qs = mysqli_query($conn, $query_siswa);
                            while($s = mysqli_fetch_assoc($qs)){
                                echo "<option value='{$s['id']}'>{$s['kelas']} - {$s['nama_siswa']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Status Kehadiran</label>
                        <div class="btn-group w-100">
                            <input type="radio" class="btn-check" name="status" id="sakit" value="Sakit" required>
                            <label class="btn btn-outline-warning" for="sakit">Sakit</label>
                            <input type="radio" class="btn-check" name="status" id="izin" value="Izin">
                            <label class="btn btn-outline-info" for="izin">Izin</label>
                            <input type="radio" class="btn-check" name="status" id="alpha" value="Alpha">
                            <label class="btn btn-outline-danger" for="alpha">Alpha</label>
                            <input type="radio" class="btn-check" name="status" id="hadir" value="Hadir">
                            <label class="btn btn-outline-success" for="hadir">Hadir</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="submit" name="simpan_manual" class="btn btn-warning px-4 fw-bold w-100 rounded-pill">Simpan Absen</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const beepSound = new Audio('../assets/audio/beep.mp3');
    const html5QrCode = new Html5Qrcode("reader");
    const camSelection = document.getElementById('camera-selection');
    const startBtn = document.getElementById('start-btn');
    const stopBtn = document.getElementById('stop-btn');
    const camStatus = document.getElementById('camera-status');
    const feedback = document.getElementById('scan-feedback');
    const fbText = document.getElementById('feedback-text');
    const fbIcon = document.getElementById('feedback-icon');
    
    // Variabel Tanggal Aktif
    const currentTanggal = "<?= $tgl_pilih ?>";

    let isScanning = false;

    // 1. Get List Kamera
    Html5Qrcode.getCameras().then(devices => {
        if (devices && devices.length) {
            devices.forEach(device => {
                const option = document.createElement('option');
                option.value = device.id;
                option.text = device.label;
                camSelection.appendChild(option);
            });
        }
    }).catch(err => console.error("Gagal deteksi kamera"));

    // 2. Fungsi Load Riwayat (AJAX) - Menggunakan Parameter Tanggal
    function loadHistory() {
        fetch(`get_history.php?mapel=<?= urlencode($mapel_aktif) ?>&tgl=${currentTanggal}`)
        .then(res => res.text())
        .then(data => {
            document.getElementById('history-list').innerHTML = data;
            // Update counter badge
            const items = document.querySelectorAll('#history-list .list-group-item:not(.text-center)');
            document.getElementById('total-count').innerText = items.length;
        });
    }

    // 3. Fungsi Sukses Scan
    function onScanSuccess(decodedText, decodedResult) {
        if (isScanning) return;
        isScanning = true;
        
        beepSound.play();

        feedback.style.display = 'block';
        fbIcon.innerHTML = '<div class="spinner-border text-primary spinner-border-sm"></div>';
        fbText.innerText = 'Mencatat...';

        let formData = new FormData();
        formData.append('nisn', decodedText);
        formData.append('mapel', `<?= addslashes($mapel_aktif) ?>`);
        formData.append('guru_id', '<?= $id_guru ?>');
        formData.append('tgl_absen', currentTanggal); // Kirim tanggal terpilih ke API

        fetch('api_absen.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if(data.status == 'success') {
                fbIcon.innerHTML = '<i class="bi bi-check-circle-fill text-success fs-1"></i>';
                fbText.innerHTML = `<span class="text-success">${data.nama}</span><br>Berhasil Absen`;
                loadHistory(); 
            } else {
                fbIcon.innerHTML = '<i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>';
                fbText.innerHTML = `<span class="text-danger">${data.message}</span>`;
            }

            setTimeout(() => {
                feedback.style.display = 'none';
                isScanning = false;
            }, 2000);
        })
        .catch(err => {
            alert("Terjadi kesalahan koneksi!");
            isScanning = false;
        });
    }

    // 4. Tombol Start Kamera
    startBtn.addEventListener('click', () => {
        const cameraId = camSelection.value;
        const config = { fps: 15, qrbox: { width: 250, height: 250 } };

        html5QrCode.start(cameraId, config, onScanSuccess)
        .then(() => {
            startBtn.disabled = true;
            stopBtn.disabled = false;
            camStatus.innerText = "Kamera Aktif (Scanning...)";
            camStatus.className = "text-success";
        })
        .catch(err => alert("Gagal akses kamera: " + err));
    });

    // 5. Tombol Stop Kamera
    stopBtn.addEventListener('click', () => {
        html5QrCode.stop().then(() => {
            startBtn.disabled = false;
            stopBtn.disabled = true;
            camStatus.innerText = "Kamera Off";
            camStatus.className = "text-danger";
        });
    });

    loadHistory();
</script>
<?php endif; ?>

<?php include 'footer.php'; ?>