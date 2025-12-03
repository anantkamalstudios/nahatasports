<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
@media print {
  body * {
    visibility: hidden;
  }
  .print-area, .print-area * {
    visibility: visible;
  }
  .print-area {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
  }
}
</style>

<div class="container mt-5 text-center">
    <h3>Visitor Pass</h3>

    <!-- Print Area -->
    <div class="card p-4 shadow print-area" style="max-width:400px; margin:0 auto;">
        <h4><?= esc($pass['visitor_name']) ?></h4>
        <p><strong>Phone:</strong> <?= esc($pass['phone']) ?></p>
        <p><strong>Purpose:</strong> <?= esc($pass['purpose']) ?></p>
        <p><strong>Date:</strong> <?= esc($pass['created_at']) ?></p>

        <hr>
        <h5>Scan QR Code</h5>
        <?php if($pass['qr_code']): ?>
            <img src="<?= base_url($pass['qr_code']) ?>" alt="QR Code" class="img-fluid">
        <?php endif; ?>
    </div>

    <br>

    <?php 
    $qrUrl = base_url($pass['qr_code']); 
    $shareText = "Visitor Pass\n"
        . "Name: {$pass['visitor_name']}\n"
        . "Phone: {$pass['phone']}\n"
        . "Purpose: {$pass['purpose']}\n"
        . "Date: {$pass['created_at']}\n"
        // . "Pass Link: " . base_url('visitor_pass/show/'.$pass['id']) . "\n"
        . "QR Code: " . $qrUrl;
    ?>

    <!-- Share Buttons -->
    <a href="https://wa.me/?text=<?= urlencode($shareText) ?>" target="_blank" class="btn btn-success mt-3">
        Share on WhatsApp
    </a>
    <a href="mailto:?subject=Visitor Pass&body=<?= urlencode($shareText) ?>" class="btn btn-primary mt-3">
        Share via Email
    </a>

    <!-- Print -->
    <button onclick="window.print()" class="btn btn-secondary mt-3">Print Pass</button>

    <!-- Back -->
    <a href="<?= base_url('visitor_pass') ?>" class="btn btn-dark mt-3">Back to List</a>
</div>

<?= $this->endSection() ?>
