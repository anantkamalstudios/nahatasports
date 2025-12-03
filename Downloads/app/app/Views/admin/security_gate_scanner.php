<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-4" style="min-height: 100vh; text-align: center;">
    <h3 class="mb-3"><i class="fas fa-camera"></i> Security Gate Scanner</h3>

    <div id="qr-reader" style="width: 300px; margin: 20px auto;"></div>
    <button id="start-scan" class="btn btn-primary mb-3">
        <i class="fas fa-camera"></i> Start Scanning
    </button>

    <div id="scan-result" class="mt-4" style="max-width: 600px; margin: auto;"></div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>

<script>
document.getElementById('start-scan').addEventListener('click', function() {
    const qrScanner = new Html5Qrcode("qr-reader");

    qrScanner.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: { width: 250, height: 250 } },
        decodedText => {
            // Stop scanning once a code is decoded
            qrScanner.stop();

            document.getElementById('scan-result').innerHTML = 'Scanned: ' + decodedText;

            const formData = new URLSearchParams();
            formData.append('qr_code_data', decodedText);
            <?php if(config('Security')->csrfProtection): ?>
                formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
            <?php endif; ?>

            fetch("<?= base_url('security-gate/scan') ?>", {
                method: "POST",
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(res => res.json())
            .then(data => {
                let borderClass = 'border-success';
                let statusBadge = 'success';
                if (data.status === 'red') {
                    borderClass = 'border-danger';
                    statusBadge = 'danger';
                } else if (data.status === 'orange') {
                    borderClass = 'border-warning';
                    statusBadge = 'warning';
                }

                let html = `
                    <div class="card shadow mb-3 ${borderClass}" style="border-width: 2px;">
                        <div class="card-header bg-${statusBadge} text-white text-center">
                            <h5 class="mb-0">${data.message}</h5>
                        </div>
                        <div class="card-body">
                `;
                if (data.details && Array.isArray(data.details)) {
                    data.details.forEach(item => {
                        html += `
                            <div class="row mb-2">
                                <div class="col-4 text-start fw-bold text-secondary">${item.field} :</div>
                                <div class="col-8 text-start text-dark">${item.value || '-'}</div>
                            </div>
                        `;
                    });
                }
                html += `
                        </div>
                        <div class="card-footer text-center text-muted">
                            Scanned at: ${new Date().toLocaleString()}
                        </div>
                    </div>
                `;
                document.getElementById('scan-result').innerHTML = html;
            })
            .catch(err => {
                console.error('Scan error:', err);
                document.getElementById('scan-result').innerHTML = '<span class="text-danger">Error marking attendance</span>';
            });
        },
        errorMessage => {
            // you can optionally show scanning errors here
            console.warn('QR scan error:', errorMessage);
        }
    ).catch(err => {
        console.error('Unable to start scan:', err);
        alert('Unable to access camera: ' + err);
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
</style>

<?= $this->endSection() ?>
