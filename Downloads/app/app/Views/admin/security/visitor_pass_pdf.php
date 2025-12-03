<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Visitor Pass</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; }
        .card { border: 1px solid #ccc; padding: 20px; margin: 20px auto; width: 400px; }
        img { margin-top: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Visitor Pass</h2>
        <p><strong>Name:</strong> <?= esc($pass['visitor_name']) ?></p>
        <p><strong>Phone:</strong> <?= esc($pass['phone']) ?></p>
        <p><strong>Purpose:</strong> <?= esc($pass['purpose']) ?></p>
        <p><strong>Date:</strong> <?= esc($pass['created_at']) ?></p>
        <?php if($pass['qr_code']): ?>
            <img src="<?= base_url($pass['qr_code']) ?>" width="200">
        <?php endif; ?>
    </div>
</body>
</html>
