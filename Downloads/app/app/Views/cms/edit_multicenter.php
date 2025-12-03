<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card">
        <div class="card-header">
            <h3>Edit Multi-Center</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('update_multicenter/' . $center['id']) ?>" method="post"
                enctype="multipart/form-data" id="updateMultiCenterForm">
                <?= csrf_field() ?>

                <!-- Center Name -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Center Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?= esc($center['name']) ?>"
                        required>
                </div>

                <!-- Address -->
                <div class="mb-3">
                    <label for="address" class="form-label fw-semibold">Address</label>
                    <textarea name="address" id="address" class="form-control" rows="3"
                        required><?= esc($center['address']) ?></textarea>
                </div>

                <!-- Google Map Embed URL -->
                <div class="mb-3">
                    <label for="map_url" class="form-label fw-semibold">Google Map Embed URL</label>
                    <input type="url" name="map_url" id="map_url" class="form-control"
                        value="<?= esc($center['map_url']) ?>" required>
                </div>

                <!-- Sports Offered -->
                <div class="mb-3">
                    <label for="sports" class="form-label fw-semibold">Sports Offered</label>
                    <input type="text" name="sports" id="sports" class="form-control"
                        value="<?= esc($center['sports']) ?>" required>
                </div>

                <!-- Existing Images -->
                <?php if (!empty($center['images'])): ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Existing Images</label>
                    <div class="d-flex gap-2 flex-wrap">
                        <?php
                        $images = json_decode($center['images'], true);
                        if (is_array($images)):
                            foreach ($images as $img): ?>
                        <img src="<?= base_url($img) ?>" alt="Image" style="max-height: 80px; border-radius: 5px;">
                        <?php endforeach; endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Upload New Images -->
                <div class="mb-3">
                    <label for="images" class="form-label fw-semibold">Upload New Images (Optional)</label>
                    <input type="file" name="images[]" id="images" class="form-control" accept="image/*" multiple>
                    <small class="text-muted">Upload to add more images. Leave empty to keep existing images.</small>
                </div>

                <div class="d-flex gap-2 flex-wrap mt-3">
                    <button type="submit" class="btn btn-success">Update Multi-Center</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                    <button type="button" class="btn btn-outline-dark" onclick="history.back();">Back</button>
                </div>

                <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success mt-3"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>