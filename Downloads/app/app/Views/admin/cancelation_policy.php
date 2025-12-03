<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="policy-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h3>Cancellation Policies</h3>
            <a href="<?= base_url('add_cancelation_policy') ?>" class="btn btn-black">Add New</a>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($cancelation_policy)): ?>
                    <?php foreach ($cancelation_policy as $index => $policy): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= esc($policy['title']) ?></td>
                        <td><?= $policy['description'] ?></td>
                        <td>
                            <a href="<?= base_url('edit_cancelation_policy/' . $policy['id']) ?>"
                                class="btn btn-sm btn-primary">Edit</a>
                            <a href="<?= base_url('delete_cancelation_policy/' . $policy['id']) ?>"
                                class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="4">No cancellation policies found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection() ?>