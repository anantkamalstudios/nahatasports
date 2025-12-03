<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="py-5">
  <div class="container mt-4">
    <h2>Manage Categories</h2>
    <a href="<?= base_url('admin/categories/create') ?>" class="btn btn-primary mb-3">+ Add Category</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th width="60">#</th>
                <th>Name</th>
                <th width="180">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= $cat['id'] ?></td>
                    <td><?= esc($cat['name']) ?></td>
                    <td>
                        <a href="<?= base_url('admin/categories/edit/'.$cat['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?= base_url('admin/categories/delete/'.$cat['id']) ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3" class="text-center">No categories found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</section>

<?= $this->endSection() ?>
