<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <h2 class="text-center mb-5 fw-bold" style="color: #302D77;">Booking Confirmation</h2>

    <?php if(!empty($error)): ?>
        <div class="alert alert-warning text-center"><?= esc($error) ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <?php if (!empty($bookings)) : ?>
            <?php foreach ($bookings as $booking) : ?>
                <div class="col-md-6 mb-4">
                    <div class="card shadow-lg rounded-4 p-4 text-center">

                        <!-- Booking Info -->
                        <div class="mb-3">
                            <h3 class="fw-bold" style="color: #302D77;"><?= esc($booking['name']) ?></h3>
                            <p class="text-muted mb-1"><strong>Email:</strong> <?= esc($booking['email']) ?></p>
                            <p class="text-muted mb-1"><strong>Tournament:</strong> <?= esc($booking['tournament_title']) ?></p>
                            <p class="text-muted mb-1"><strong>Slot:</strong> <?= esc($booking['slot_name']) ?> (<?= esc($booking['start_time']) ?> - <?= esc($booking['end_time']) ?>)</p>
                            <p class="text-muted mb-1"><strong>Date:</strong> <?= esc($booking['pass_date']) ?></p>
                            <p class="text-muted mb-1"><strong>Pass Type:</strong> <?= esc($booking['pass_type']) ?></p>
                            <p class="text-muted mb-3"><strong>Members:</strong> <?= esc($booking['members_count']) ?></p>
                        </div>

                        <!-- QR Code -->
                        <div class="mb-4">
                            <h5 class="fw-bold">Your QR Code</h5>
                            <img 
                                id="qrImage<?= $booking['id'] ?>" 
                                src="<?= esc($booking['qr_code']) ?>" 
                                alt="Booking QR" 
                                class="img-fluid rounded-3 shadow mt-2" 
                                style="max-width: 250px;"
                            >
                        </div>

                        <!-- Action Buttons -->
                        <div class="mb-3">
                            <h6 class="fw-bold">Actions</h6>
                            <div class="d-flex justify-content-center gap-2 mt-2 flex-wrap">
                                <button 
                                    class="btn btn-success btn-sm rounded-pill px-4 shareBtn" 
                                    data-booking='<?= json_encode([
                                        "event_name" => $booking['tournament_title'],
                                        "slot_name" => $booking['slot_name'],
                                        "pass_type" => $booking['pass_type'],
                                        "start_time" => $booking['start_time'],
                                        "end_time" => $booking['end_time'],
                                        "pass_date" => $booking['pass_date'],
                                        "app_link" => "https://play.google.com/store/apps/details?id=com.nahata_sports_app&pcampaignid=web_share",
                                        "passcode" => $booking['passcode'],
                                        "qr_code" => $booking['qr_code'],
                                        "tournament_image" => $booking['tournament_image'] ?? ''
                                    ]) ?>'
                                >
                                    <i class="fas fa-share-alt me-1"></i> Share
                                </button>
                                <button 
                                    class="btn btn-outline-secondary btn-sm rounded-pill px-4 copyLinkBtn" 
                                    data-booking='<?= json_encode([
                                        "event_name" => $booking['tournament_title'],
                                        "slot_name" => $booking['slot_name'],
                                        "pass_type" => $booking['pass_type'],
                                        "start_time" => $booking['start_time'],
                                        "end_time" => $booking['end_time'],
                                        "pass_date" => $booking['pass_date'],
                                        "app_link" => "https://play.google.com/store/apps/details?id=com.nahata_sports_app&pcampaignid=web_share",
                                        "passcode" => $booking['passcode'],
                                        "qr_code" => $booking['qr_code'],
                                        "tournament_image" => $booking['tournament_image'] ?? ''
                                    ]) ?>'
                                >
                                    <i class="fas fa-link me-1"></i> Copy Text
                                </button>
                                <a 
                                    href="<?= esc($booking['qr_code']) ?>" 
                                    download="booking_qr_<?= $booking['id'] ?>.png" 
                                    class="btn btn-primary btn-sm rounded-pill px-4"
                                >
                                    <i class="fas fa-download me-1"></i> Download QR
                                </a>
                            </div>
                        </div>

                        <div class="mt-3 text-muted small">
                            <p>Scan this QR code at the tournament entrance.</p>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-muted">No bookings found.</p>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    // Copy booking details to clipboard
    document.querySelectorAll('.copyLinkBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const booking = JSON.parse(btn.getAttribute('data-booking'));
            const text = `📌 Your Event Pass for ${booking.event_name}

🗓 Date: ${booking.pass_date}
🎟 Pass Type: ${booking.pass_type}
⏰ Timing: ${booking.start_time} - ${booking.end_time}

Download the app to view your pass securely:
${booking.app_link}

Your referral code: ${booking.passcode}`;
            navigator.clipboard.writeText(text).then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Booking Info Copied!',
                    text: 'Booking details copied to clipboard.',
                    timer: 1500,
                    showConfirmButton: false
                });
            });
        });
    });

    // Share booking as single image (text + QR + tournament image)
    document.querySelectorAll('.shareBtn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const booking = JSON.parse(btn.getAttribute('data-booking'));

            const textLines = [
                `📌 Your Event Pass for ${booking.event_name}`,
                ``,
                `🗓 Date: ${booking.pass_date}`,
                `🎟 Pass Type: ${booking.pass_type}`,
                `⏰ Timing: ${booking.start_time} - ${booking.end_time}`,
                ``,
                `Download the app to view your pass securely:`,
                `${booking.app_link}`,
                ``,
                `Your referral code: ${booking.passcode}`
            ];

            try {
                const qrImg = await loadImage(booking.qr_code);
                const tourImg = booking.tournament_image ? await loadImage(booking.tournament_image) : null;

                // Canvas dimensions
                const width = 800;
                const height = 1200;
                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');

                // White background
                ctx.fillStyle = "#fff";
                ctx.fillRect(0,0,width,height);

                // Tournament image
                let yOffset = 50;
                if(tourImg){
                    const imgWidth = width - 100;
                    const imgHeight = imgWidth * (tourImg.height / tourImg.width);
                    ctx.drawImage(tourImg, 50, yOffset, imgWidth, imgHeight);
                    yOffset += imgHeight + 30;
                }

                // QR code
                ctx.drawImage(qrImg, width/2 - 125, yOffset, 250, 250);
                yOffset += 270;

                // Text
                ctx.fillStyle = "#000";
                ctx.font = "bold 24px sans-serif";
                ctx.textAlign = "center";
                textLines.forEach(line => {
                    ctx.fillText(line, width/2, yOffset);
                    yOffset += 35;
                });

                canvas.toBlob(async (blob) => {
                    const file = new File([blob], "booking_pass.png", { type: blob.type });
                    if(navigator.canShare && navigator.canShare({ files: [file] })){
                        await navigator.share({
                            title: "Your Event Pass",
                            text: "",
                            files: [file]
                        });
                    } else {
                        const url = URL.createObjectURL(blob);
                        const w = window.open('', '_blank', 'width=500,height=700');
                        w.document.write(`<img src="${url}" style="width:100%"/>`);
                    }
                }, "image/png");

            } catch(err){
                console.error(err);
                alert("Unable to share booking pass.");
            }
        });
    });

    function loadImage(src){
        return new Promise((resolve,reject)=>{
            const img = new Image();
            img.crossOrigin = "anonymous";
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = src;
        });
    }

});
</script>

<?= $this->endSection() ?>
