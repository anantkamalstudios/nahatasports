<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3><i class="fas fa-receipt text-primary"></i> Payment History</h3>

    <div class="card mt-3 shadow-sm">
        <div class="card-body">
            <?php if (!empty($payments)): ?>
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $pay): ?>
                            <tr>
                                <td><?= $pay['paid_date'] ? date('d M, Y', strtotime($pay['paid_date'])) : '-' ?></td>
                                <td> ₹<?= number_format($pay['amount'], 2) ?></td>
                                <td>
                                    <?php
                                        if (($pay['status'] ?? '') === 'paid' && ($pay['admin_status'] ?? '') === 'approved') {
                                            $badgeClass = 'bg-success';
                                            $statusText = 'Paid';
                                        } elseif (($pay['status'] ?? '') === 'paid' || ($pay['admin_status'] ?? '') === 'approved') {
                                            // Paid but not approved OR status empty but admin approved
                                            $badgeClass = 'bg-warning text-dark';
                                            $statusText = ($pay['admin_status'] ?? '') === 'approved' ? 'Paid & Approved' : 'Paid - Awaiting Admin Approval';
                                        } else {
                                            $badgeClass = 'bg-warning text-dark';
                                            $statusText = 'Pending';
                                        }
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted">No payments found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
