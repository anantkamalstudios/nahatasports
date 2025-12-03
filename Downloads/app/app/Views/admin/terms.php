<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="terms-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h3>Terms & Conditions</h3>
            <a href="<?= base_url('add_terms') ?>" class="btn btn-black">Add New</a>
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
                    <?php if (!empty($terms)): ?>
                    <?php foreach ($terms as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= esc($item['title']) ?></td>
                        <td><?= $item['description'] ?></td>
                        <td>
                            <a href="<?= base_url('edit_terms/' . $item['id']) ?>"
                                class="btn btn-sm btn-primary">Edit</a>
                            <a href="<?= base_url('delete_terms/' . $item['id']) ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="4">No termss found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection() ?>