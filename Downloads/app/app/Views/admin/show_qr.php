<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="card shadow-lg border-0 p-5 text-center">
        <h2 class="fw-bold mb-4" style="color:#302D77;">🎉 QR Generated Successfully</h2>
        
        <div class="mb-4">
            <img src="<?= esc($qr) ?>" alt="QR Code" class="img-fluid border rounded shadow-sm" style="max-width:220px;">
        </div>

        <p class="text-muted mb-4">Scan this QR code or share it directly.</p>

        <div class="d-flex justify-content-center gap-3">
            <a href="<?= esc($link) ?>" target="_blank" class="btn btn-outline-primary">
                <i class="fa fa-eye"></i> Preview QR Page
            </a>
            <button class="btn btn-success" onclick="shareQRImage('<?= esc($qr) ?>','<?= esc($link) ?>')">
                <i class="fa fa-share-alt"></i> Share QR
            </button>
        </div>
    </div>
</div>

<script>
async function shareQRImage(imageUrl, pageUrl) {
    try {
        const response = await fetch(imageUrl);
        const blob = await response.blob();
        const file = new File([blob], "qr_code.png", { type: "image/png" });

        if (navigator.share) {
            if (navigator.canShare && navigator.canShare({ files: [file] })) {
                await navigator.share({
                    title: "QR Code",
                    text: "Scan this QR or open the page below:\n" + pageUrl,
                    files: [file]
                });
            } else {
                await navigator.share({
                    title: "QR Code",
                    text: "Scan this QR or open the page below:\n" + pageUrl,
                    url: pageUrl
                });
            }
        } else {
            // Fallback: Copy link to clipboard
            await navigator.clipboard.writeText(pageUrl);
            alert("Sharing not supported. Link copied: " + pageUrl);
        }
    } catch (error) {
        console.error("Error sharing QR image:", error);
        alert("Failed to share QR image.");
    }
}
</script>

<?= $this->endSection() ?>
