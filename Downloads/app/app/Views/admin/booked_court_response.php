<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section id="table-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Court Response</h3>
            <a class="btn btn-primary" href="<?= base_url('court') ?>">Reserve Court</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Transaction ID</th>
                            <th>Date</th>
                            <th>Court</th>
                            <th>Slots</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($bookings) && is_array($bookings)) : ?>
                            <?php $i = 1; foreach ($bookings as $booking) : ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= esc($booking['transaction_id']) ?></td>
                                    <td><?= esc($booking['selected_date']) ?></td>
                                    <td><?= esc($booking['court_name']) ?></td>
                                    <td>
                                        <?php
                                            $slots = json_decode($booking['slots']);
                                            echo implode(', ', $slots);
                                        ?>
                                    </td>
                                    <td><?= esc($booking['amount']) ?></td>
                                    <td><?= esc($booking['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7" class="text-center">No bookings found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
