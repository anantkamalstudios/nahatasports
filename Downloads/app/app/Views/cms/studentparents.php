<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Student/Parent Features</h3>
            <a href="<?= base_url('add_studentparents') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Feature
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
                            <th scope="col">ID</th>
                            <th scope="col">Feature Text</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($studentparents)) : ?>
                        <?php foreach ($studentparents as $feature) : ?>
                        <tr>
                            <td><?= esc($feature['id']) ?></td>
                            <td><?= esc($feature['feature_text']) ?></td>
                            <td>
                                <a href="<?= base_url('edit_studentparent/' . $feature['id']) ?>" title="Edit"
                                    class="text-primary me-2">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('delete_studentparent/' . $feature['id']) ?>"
                                    onclick="return confirm('Are you sure you want to delete this feature?');"
                                    title="Delete" class="text-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else : ?>
                        <tr>
                            <td colspan="3" class="text-center">No student/parent features found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>