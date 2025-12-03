<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Edit Category</h2>
    <form action="<?= base_url('admin/categories/update/'.$category['id']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="name" class="form-control" value="<?= esc($category['name']) ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="<?= base_url('admin/categories') ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</section>

<?= $this->endSection() ?>
