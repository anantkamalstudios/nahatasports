<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-4" style="min-height: 100vh; text-align: center;">
    <h3 class="mb-3"><i class="fas fa-camera"></i> Attendance Scanner</h3>

    <div id="qr-reader" style="width: 300px; margin: 20px auto;"></div>

    <button id="start-scan" class="btn btn-primary mb-3">
        <i class="fas fa-camera"></i> Start Scanning
    </button>

    <div id="scan-results" class="mt-4" style="max-width: 600px; margin: auto;"></div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>

<script>
document.getElementById('start-scan').addEventListener('click', function() {

    const qrScanner = new Html5Qrcode("qr-reader");
    const resultsContainer = document.getElementById('scan-results');
    const config = { fps: 10, qrbox: { width: 250, height: 250 } };

    qrScanner.start(
        { facingMode: "environment" },
        config,
        decodedText => {

            qrScanner.stop().catch(() => {});

            try {
                const qrData = JSON.parse(decodedText);

                fetch("<?= base_url('coach/attendance/scan') ?>", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        <?php if(config('Security')->csrfProtection): ?>
                        "X-CSRF-TOKEN": "<?= csrf_hash() ?>",
                        <?php endif; ?>
                    },
                    body: JSON.stringify(qrData)
                })
                .then(res => res.json())
                .then(data => {

                    let borderClass = "border-success";
                    let statusBadge = "success";

                    if (data.status === "red") {
                        borderClass = "border-danger";
                        statusBadge = "danger";
                    } else if (data.status === "orange") {
                        borderClass = "border-warning";
                        statusBadge = "warning";
                    }

                    // Extract data
                    const student    = data.student || {};
                    const gatePass   = data.gate_pass || {};
                    const attendance = data.attendance || {};

                    let html = `
                        <div class="card shadow mb-3 ${borderClass}" style="border-width: 2px;">
                            <div class="card-header bg-${statusBadge} text-white text-center">
                                <h5 class="mb-0">${data.message}</h5>
                            </div>

                            <div class="card-body text-start">

                                <h5 class="text-primary mb-3">Student Info</h5>
                                
                                <div class="row mb-2">
                                    <div class="col-4 fw-bold">Name:</div>
                                    <div class="col-8">${student.name || '-'}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-4 fw-bold">Student ID:</div>
                                    <div class="col-8">${student.id || '-'}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-4 fw-bold">Mobile:</div>
                                    <div class="col-8">${student.phone || '-'}</div>
                                </div>

                                <hr>

                                <h5 class="text-success mb-3">Gate Pass Info</h5>

                                <div class="row mb-2">
                                    <div class="col-4 fw-bold">Valid Until:</div>
                                    <div class="col-8">${gatePass.valid_until || '-'}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-4 fw-bold">Pass Status:</div>
                                    <div class="col-8">${gatePass.status || '-'}</div>
                                </div>

                                <hr>

                                <h5 class="text-primary mb-3">Attendance Info</h5>

                                <div class="row mb-2">
                                    <div class="col-4 fw-bold">Time:</div>
                                    <div class="col-8">${attendance.attendance_time || '-'}</div>
                                </div>

                            </div>

                            <div class="card-footer text-center text-muted">
                                Scanned at: ${new Date().toLocaleString()}
                            </div>
                        </div>
                    `;

                    resultsContainer.innerHTML = html + resultsContainer.innerHTML;

                    // Restart scan after 1.5 seconds
                    setTimeout(() => qrScanner.start({ facingMode: "environment" }, config), 1500);

                })
                .catch(err => {
                    resultsContainer.innerHTML = '<span class="text-danger">API Error</span>';
                    setTimeout(() => qrScanner.start({ facingMode: "environment" }, config), 1500);
                });

            } catch (e) {
                resultsContainer.innerHTML = '<span class="text-danger">Invalid QR Code Format</span>';
                setTimeout(() => qrScanner.start({ facingMode: "environment" }, config), 1500);
            }
        },
        errorMessage => console.warn("QR scan error:", errorMessage)
    )
    .catch(err => {
        alert("Unable to access camera: " + err);
    });

});
</script>

<style>
#qr-reader {
    margin: 0 auto;
    border: 2px solid #ddd;
    border-radius: 10px;
    padding: 10px;
}
#scan-results .card {
    transition: all 0.3s ease;
}
</style>

<?= $this->endSection() ?>
