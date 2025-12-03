<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Privacy & Policy</h3>
            <a href="<?= base_url('add_privacy_policy') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Privacy & Policy
            </a>
        </div>
        <div class="card-body">

            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($privacy_policies)): ?>
                        <?php foreach ($privacy_policies as $policy): ?>
                        <tr>
                            <td><?= esc($policy['title']) ?></td>
                            <td><?= strip_tags(substr($policy['content'], 0, 100)) ?>...</td>
                            <td>
                                <a href="<?= base_url('edit_privacy_policy/' . $policy['id']) ?>"
                                    class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('delete_privacy_policy/' . $policy['id']) ?>"
                                    class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">No privacy policies found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>