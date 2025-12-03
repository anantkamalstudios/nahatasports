<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="mb-0">Add Equipment</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('save_equipment') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="image" class="form-label">Image <span class="text-danger">*</span></label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="price" id="price" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">Save</button>
                <a href="<?= base_url('admin/equipment') ?>" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>