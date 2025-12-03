<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<?php
// Normalize image path
$tournamentImage = str_replace("tournaments/pass/", "", $booking['image']);
$tournamentImageUrl = base_url($tournamentImage);

// Share message
$shareMessage = <<<EOT
🎟️ Event Pass

Event: {$booking['tournament_date']} | {$booking['tournament_title']}
Slot: {$booking['slot_name']} ({$booking['start_time']} - {$booking['end_time']})
Name: {$booking['name']}
Email: {$booking['email']}
Number of Passes: {$booking['members_count']}

QR Pass: {$booking['qr_code']}

Download App: {$booking['app_url']}
Referral Code: {$booking['referral_code']}
EOT;
?>

<div class="container py-5">
    <h2 class="text-center mb-5 fw-bold" style="color: #302D77;">Booking Confirmation</h2>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg rounded-4 p-4 text-center">

                <!-- User & Booking Info -->
                <div class="mb-3">
                    <h3 class="fw-bold" style="color: #302D77;"><?= esc($booking['name']) ?></h3>
                    <p class="text-muted mb-1"><strong>Email:</strong> <?= esc($booking['email']) ?></p>
                    <p class="text-muted mb-1"><strong>Slot:</strong> <?= esc($booking['slot_name']) ?> (<?= esc($booking['start_time']) ?> - <?= esc($booking['end_time']) ?>)</p>
                    <p class="text-muted mb-1"><strong>Number of Passes:</strong> <?= esc($booking['members_count']) ?></p>
                    <p class="text-muted mb-1"><strong>Date:</strong> <?= esc($booking['tournament_date']) ?></p>
                </div>

                <!-- QR Code -->
                <div class="mb-4">
                    <h5 class="fw-bold">Your QR Code</h5>
                    <img id="qrImage" src="<?= esc($booking['qr_code']) ?>" alt="Booking QR" class="img-fluid rounded-3 shadow mt-2" style="max-width: 250px;">
                </div>

                <!-- Actions -->
                <div class="mb-3">
                    <h6 class="fw-bold">Actions</h6>
                    <div class="d-flex justify-content-center gap-2 mt-2 flex-wrap">
                        <button id="shareBtn" class="btn btn-success btn-sm rounded-pill px-4">
                            <i class="fas fa-share-alt me-1"></i> Share
                        </button>
                        <button id="downloadBtn" class="btn btn-primary btn-sm rounded-pill px-4">
                            <i class="fas fa-download me-1"></i> Download
                        </button>
                    </div>
                </div>

                <!-- Desktop fallback share buttons -->
                <div id="desktopShare" style="display: none; margin-top: 15px;">
                    <a href="https://wa.me/?text=<?= urlencode($shareMessage) ?>" target="_blank" class="btn btn-success">WhatsApp</a>
                    <a href="https://t.me/share/url?url=<?= urlencode($booking['qr_code']) ?>&text=<?= urlencode($shareMessage) ?>" target="_blank" class="btn btn-info">Telegram</a>
                    <a href="mailto:?subject=Your Event Pass&body=<?= urlencode($shareMessage) ?>" class="btn btn-secondary">Email</a>
                </div>

                <div class="mt-3 text-muted small">
                    <p>Scan this QR code at the tournament entrance.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS for sharing and downloading -->
<script>
const shareText = `<?= addslashes($shareMessage) ?>`;

// ✅ Web Share API (Mobile support)
if (navigator.share) {
    document.getElementById("shareBtn").addEventListener("click", async () => {
        try {
            await navigator.share({
                title: "Event Pass - <?= esc($booking['tournament_title']) ?>",
                text: shareText
                // no 'url' to avoid message override
            });
        } catch (err) {
            console.error("Share failed:", err);
        }
    });
} else {
    // Fallback for desktop
    document.getElementById("shareBtn").style.display = "none";
    document.getElementById("desktopShare").style.display = "block";
}

// ✅ Download QR Code Image
document.getElementById("downloadBtn").addEventListener("click", () => {
    const qrImg = document.getElementById("qrImage");
    const link = document.createElement("a");
    link.href = qrImg.src;
    link.download = "booking_qr_<?= $booking['id'] ?>.png";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
});
</script>

<?= $this->endSection() ?>
