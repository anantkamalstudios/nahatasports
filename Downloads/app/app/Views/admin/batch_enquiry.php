<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="equipment-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h3>Enquiry List</h3>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Coach Name</th>
                        <th>Student Name</th>
                        <th>Enquiry Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($enquiries)): ?>
                    <?php $count = 1; foreach ($enquiries as $enquiry): ?>
                    <tr>
                        <td><?= $count++ ?></td>
                        <td><?= esc($enquiry['coach_name']) ?></td>
                        <td><?= esc($enquiry['student_name']) ?></td>
                        <td><?= esc($enquiry['created_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">No enquiries found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</section>


<?= $this->endSection() ?>