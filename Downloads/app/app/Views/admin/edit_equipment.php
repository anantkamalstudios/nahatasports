<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="mb-0">Edit Equipment</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('update_equipment/' . $equipment['id']) ?>" method="post"
                enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="image" class="form-label">Current Image</label><br>
                    <?php if (!empty($equipment['image'])): ?>
                    <img src="<?= base_url(esc($equipment['image'])) ?>" alt="Current Image" width="120" class="mb-3">
                    <?php else: ?>
                    <p>No image uploaded.</p>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Change Image (optional)</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control" value="<?= esc($equipment['name']) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="price" id="price" class="form-control"
                        value="<?= esc($equipment['price']) ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">Update Equipment</button>
                <a href="<?= base_url('equipment') ?>" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>