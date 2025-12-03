<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">

    <div class="card-body">
        <form action="<?= base_url('update_hero/' . $slide['id']) ?>" method="post" enctype="multipart/form-data"
            id="updateHeroForm">
            <?= csrf_field() ?>
            <div class="card">
                <div class="card-header">
                    <h4 class="fw-bold mb-0">Hero Slide Details</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Title -->
                        <div class="col-md-6 mb-3">
                            <label for="slide_title" class="form-label fw-semibold">Title</label>
                            <input type="text" name="slide_title" id="slide_title" class="form-control"
                                value="<?= esc($slide['title']) ?>" required>
                        </div>

                        <!-- Description -->
                        <div class="col-md-6 mb-3">
                            <label for="slide_description" class="form-label fw-semibold">Description</label>
                            <textarea name="slide_description" id="slide_description" class="form-control" rows="3"
                                required><?= esc($slide['description']) ?></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Button 1 Text -->
                        <div class="col-md-6 mb-3">
                            <label for="button1_text" class="form-label fw-semibold">Button 1 Text</label>
                            <input type="text" name="button1_text" id="button1_text" class="form-control"
                                value="<?= esc($slide['button1_text']) ?>">
                        </div>

                        <!-- Button 1 URL -->
                        <div class="col-md-6 mb-3">
                            <label for="button1_url" class="form-label fw-semibold">Button 1 URL</label>
                            <input type="text" name="button1_url" id="button1_url" class="form-control"
                                value="<?= esc($slide['button1_url']) ?>">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Button 2 Text -->
                        <div class="col-md-6 mb-3">
                            <label for="button2_text" class="form-label fw-semibold">Button 2 Text</label>
                            <input type="text" name="button2_text" id="button2_text" class="form-control"
                                value="<?= esc($slide['button2_text']) ?>">
                        </div>

                        <!-- Button 2 URL -->
                        <div class="col-md-6 mb-3">
                            <label for="button2_url" class="form-label fw-semibold">Button 2 URL</label>
                            <input type="text" name="button2_url" id="button2_url" class="form-control"
                                value="<?= esc($slide['button2_url']) ?>">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Replace Image -->
                        <div class="col-md-6 mb-3">
                            <label for="slide_image" class="form-label fw-semibold">Replace Image (optional)</label>
                            <input type="file" name="slide_image" id="slide_image" class="form-control"
                                accept="image/*">
                            <div class="mt-2">
                                <img src="<?= base_url($slide['image']) ?>" alt="Current Slide Image"
                                    style="width: 200px; border-radius: 8px;">
                            </div>
                        </div>
                    </div>

                    <!-- Form Buttons -->
                    <div class="form-buttons d-flex gap-2 flex-wrap mt-3">
                        <button type="submit" class="btn btn-success">Update</button>
                        <button type="reset" class="btn btn-secondary">Clear</button>
                        <button type="button" class="btn btn-outline-dark" onclick="history.back();">Back</button>
                    </div>

                </div>
            </div>
        </form>
    </div>

</section>

<?= $this->endSection() ?>