<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Feedback List</h3>
        </div>
        <div class="card-body">

            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
            <?php endif; ?>

            <table class="table table-striped table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>

                        <th>Coach Name</th>
                        <th>Feedback</th>
                        <th>Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($feedbacks)): ?>
                    <?php foreach ($feedbacks as $index => $feedback): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= esc($feedback['user_name']) ?></td>
                        <td><?= esc($feedback['feedback']) ?></td>
                        <td><?= esc($feedback['created_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No feedback found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</section>

<?= $this->endSection() ?>