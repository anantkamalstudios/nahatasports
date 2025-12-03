<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="card shadow-lg border-0 p-5">
        <h2 class="text-center fw-bold mb-4" style="color:#302D77;">📄 QR Code Details</h2>

        <?php if (!empty($details)): ?>
            <div class="mb-4">
                <h4 class="fw-semibold">Details</h4>
                <p class="text-muted"><?= esc($details) ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($links)): ?>
            <div class="mb-4">
                <h4 class="fw-semibold">Links</h4>
                <ul class="list-group list-group-flush shadow-sm rounded">
                    <?php foreach ($links as $link): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><?= esc($link['detail']) ?></span>
                            <a href="<?= esc($link['url']) ?>" target="_blank" class="btn btn-sm btn-primary">
                                <i class="fa fa-external-link-alt"></i> Open
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!empty($qr)): ?>
            <div class="text-center my-4">
                <img src="<?= $qr ?>" alt="QR Code" class="img-fluid border rounded shadow-sm" style="max-width:200px;">
            </div>
        <?php endif; ?>

        <div class="text-center mt-4 d-flex justify-content-center gap-3 flex-wrap">
            <button class="btn btn-success" onclick="shareQRImage('<?= $qr ?>')">
                <i class="fa fa-share-alt"></i> Share QR
            </button>
            <a href="<?= $qr ?>" download="qr_code.png" class="btn btn-outline-secondary">
                <i class="fa fa-download"></i> Download QR
            </a>
        </div>
    </div>
</div>

<script>
async function shareQRImage(imageUrl) {
    try {
        const response = await fetch(imageUrl);
        const blob = await response.blob();
        const file = new File([blob], "qr_code.png", { type: "image/png" });

        if (navigator.canShare && navigator.canShare({ files: [file] })) {
            await navigator.share({
                title: "QR Code",
                text: "Here is your QR Code",
                files: [file]
            });
        } else {
            alert("Your browser does not support image sharing.");
        }
    } catch (error) {
        console.error("Error sharing QR image:", error);
        alert("Failed to share QR image.");
    }
}
</script>

<?= $this->endSection() ?>
