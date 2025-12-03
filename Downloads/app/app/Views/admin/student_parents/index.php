<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-4">

    <!-- Header / Status -->
    <div class="alert alert-warning shadow-sm d-flex justify-content-between align-items-center">
        <div>
            <h6 class="mb-1">
                <i class="fas fa-hourglass-half"></i>
                <?= $isApproved ? 'Payment Confirmed' : 'Awaiting Confirmation' ?>
            </h6>
            <small>
                Marked by <strong><?= $coachName ?? 'Coach' ?></strong> on 
                <b><?= date('M d, Y', strtotime($fee['paid_date'] ?? date('Y-m-d'))) ?></b> • 
                <?= $isApproved ? 'Confirmed' : 'Pending Office Confirmation' ?>
            </small>
        </div>
        <span class="badge bg-<?= $isApproved ? 'success' : 'warning text-dark' ?>">
            <?= $isApproved ? 'Paid' : 'Pending' ?>
        </span>
    </div>

    <!-- Student Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex align-items-center">
            <!-- Student Photo -->
            <div class="me-3">
                <img src="<?= isset($student['student_photo']) ? base_url('public/uploads/students/' . $student['student_photo']) : base_url('assets/images/default-avatar.png') ?>" 
                     alt="Student Photo" 
                     class="rounded-circle border border-dark" 
                     width="100" height="100">
            </div>

            <div class="flex-grow-1">
                <h5 class="mb-1"><?= esc($student['name']) ?></h5>
                <p class="mb-0 text-muted">
                    <i class="fas fa-id-card"></i> ID: <strong><?= esc($student['id_card']) ?></strong>
                </p>
                <p class="mb-0 text-muted">
                    <i class="fas fa-birthday-cake"></i> DOB: <strong><?= isset($student['dob']) && $student['dob'] ? date('d M, Y', strtotime($student['dob'])) : '-' ?></strong>
                </p>
                <p class="mb-0 text-muted">
                    <i class="fas fa-tint"></i> Blood Group: <strong><?= esc($student['blood_group'] ?? '-') ?></strong>
                </p>
                <p class="mb-0 text-muted">
                    <i class="fas fa-phone"></i> Parent: <strong><?= esc($student['phone']) ?></strong>
                </p>
            </div>
        </div>
        <div class="card-footer bg-light d-flex justify-content-around">
            <a href="tel:<?= esc($student['phone']) ?>" class="btn btn-sm btn-outline-warning">
                <i class="fas fa-phone"></i> Call Parent
            </a>
            <a href="https://wa.me/<?= esc($student['parent_contact']) ?>" target="_blank" class="btn btn-sm btn-outline-success">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
        </div>
    </div>

    <!-- Fee Details -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-file-invoice-dollar"></i> Fee Details
        </div>
        <div class="card-body row text-center">
            <div class="col-md-4">
                <h6>Monthly Fee</h6>
                <p class="fw-bold text-success"> ₹<?= esc($fee['amount'] ?? '0') ?></p>
            </div>
            <div class="col-md-4">
                <h6>Last Payment</h6>
                <p class="text-danger fw-bold"><?= isset($fee['paid_date']) && $fee['paid_date'] ? date('d/m/Y', strtotime($fee['paid_date'])) : '-' ?></p>
            </div>
            <div class="col-md-4">
                <h6>Next Due</h6>
                <p class="text-danger fw-bold">
                    <?= isset($fee['end_date']) && $fee['end_date'] ? date('d/m/Y', strtotime($fee['end_date'])) : '-' ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Gate Pass -->
    <div class="card shadow-sm mb-4 text-center">
        <div class="card-header bg-dark text-white">
            <i class="fas fa-qrcode"></i> Gate Pass
        </div>
        <div class="card-body">
            <?php if (
                ($fee['status'] ?? '') === 'paid' && ($fee['admin_status'] ?? '') === 'approved'
                && !empty($pass) && ($pass['status'] ?? '') === 'active'
            ): ?>
                <img src="<?= esc($pass['qr_code']) ?>" 
                     alt="QR Code" 
                     class="img-fluid mb-3" 
                     width="150">
                <p class="text-success">
                    Gate pass is active until <?= date('d M Y', strtotime($pass['valid_until'])) ?>
                </p>

                <!-- Print ID Card Button -->
                <button class="btn btn-primary" onclick="printIdCard()">
                    <i class="fas fa-print"></i> Print ID Card
                </button>

            <?php else: ?>
                <i class="fas fa-qrcode fa-4x text-muted mb-3"></i>
                <p class="text-muted">
                    <?php if (($fee['status'] ?? '') !== 'paid'): ?>
                        Please clear pending fees to activate your gate pass.
                    <?php else: ?>
                        Gate pass not issued yet.
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-bolt"></i> Quick Actions
        </div>
        <div class="list-group list-group-flush">
            <a href="<?= base_url('payments') ?>" class="list-group-item list-group-item-action">
                <i class="fas fa-receipt text-primary me-2"></i> View Payment History
            </a>
            <a href="<?= base_url('book_court') ?>" class="list-group-item list-group-item-action">
                <i class="fas fa-calendar-check text-success me-2"></i> Book Court & Share Pass
            </a>
        </div>
    </div>

</div>

<script>
function printIdCard() {
    const studentName   = "<?= esc($student['name'] ?? '-') ?>";
    const studentId     = "<?= esc($student['id_card'] ?? '-') ?>";
    const dob           = "<?= isset($student['dob']) && $student['dob'] ? date('d M, Y', strtotime($student['dob'])) : '-' ?>";
    const parentContact = "<?= esc($student['parent_contact'] ?? '-') ?>";
    const bloodGroup    = "<?= esc($student['blood_group'] ?? '-') ?>";
    const studentPhoto  = "<?= isset($student['student_photo']) ? base_url('public/uploads/students/' . $student['student_photo']) : base_url('assets/images/default-avatar.png') ?>";
    const validUntil    = "<?= isset($pass['valid_until']) && $pass['valid_until'] ? date('d M Y', strtotime($pass['valid_until'])) : '-' ?>";
    const qrCode        = "<?= isset($pass['qr_code']) ? esc($pass['qr_code']) : '' ?>";

    const printWindow = window.open('', '_blank', 'width=400,height=600');

    printWindow.document.write(`
        <html>
        <head>
            <title>ID Card</title>
            <style>
                @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

                body { 
                    font-family: 'Roboto', sans-serif; 
                    margin: 0; 
                    padding: 0; 
                    background: #f4f4f4;
                    display: flex; 
                    justify-content: center; 
                    align-items: center; 
                    height: 100vh; 
                }

                .id-card {
                    width: 250px;
                    border-radius: 15px;
                    padding: 20px;
                    // background: linear-gradient(135deg, #6a11cb, #2575fc);
                    color: black;
                    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
                    position: relative;
                    overflow: hidden;
                }

                .id-card::before {
                    content: "";
                    position: absolute;
                    top: -50%;
                    right: -50%;
                    width: 200%;
                    height: 200%;
                    background: rgba(255,255,255,0.05);
                    transform: rotate(45deg);
                }

                .id-photo {
                    width: 120px;
                    height: 120px;
                    border-radius: 50%;
                    border: 3px solid #fff;
                    margin-bottom: 15px;
                    object-fit: cover;
                }

                .id-card h2 {
                    margin: 5px 0;
                    font-size: 20px;
                    font-weight: 700;
                }

                .id-card p {
                    margin: 2px 0;
                    font-size: 13px;
                }

                .id-badge {
                    display: inline-block;
                    background: rgba(255,255,255,0.2);
                    padding: 2px 8px;
                    border-radius: 12px;
                    font-size: 12px;
                    margin: 2px 2px 5px 0;
                }

                .qr-code {
                    margin-top: 15px;
                    text-align: center;
                }

                .qr-code img {
                    width: 120px;
                    height: 120px;
                    border-radius: 10px;
                    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
                }

            </style>
        </head>
        <body>
            <div class="id-card">
                <div style="text-align:center;">
                    <img src="${studentPhoto}" alt="Student Photo" class="id-photo">
                    <h2>${studentName}</h2>
                    <p><strong>ID:</strong> ${studentId}</p>
                </div>
                <div style="margin-top:10px;text-align:center;">
                    <span class="id-badge">DOB: ${dob}</span><br>
                    <span class="id-badge">Parent: ${parentContact}</span><br>
                    <span class="id-badge">Blood: ${bloodGroup}</span>
                </div>
                <div class="qr-code">
                    ${qrCode ? `<img src="${qrCode}" alt="QR Code">` : ''}
                    <p style="font-size:12px; margin-top:5px;">Valid Until: ${validUntil}</p>
                </div>
            </div>
        </body>
        </html>
    `);

    printWindow.document.close();
    printWindow.focus();
    printWindow.onload = function() {
        printWindow.print();
    };
}
</script>


<?= $this->endSection() ?>
