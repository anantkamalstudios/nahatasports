<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Coaching Enquiries</h2>

    <?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (!empty($enquiries)) : ?>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Coach</th>
                    <th>Sport</th>
                    <th>Student Name</th>
                    <th>Student Email</th>
                    <th>Student Contact</th>
                    <th>Enquiry Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($enquiries as $index => $enquiry) : ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= esc($enquiry['coach_name']) ?></td>
                    <td><?= esc($enquiry['sport_name']) ?></td>
                    <td><?= esc($enquiry['user_name']) ?></td>
                    <td><?= esc($enquiry['user_email']) ?></td>
                    <td><?= esc($enquiry['user_contact']) ?></td>
                    <td><?= date('Y-m-d H:i', strtotime($enquiry['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else : ?>
    <p>No enquiries found.</p>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>