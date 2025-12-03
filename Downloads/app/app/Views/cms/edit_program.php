<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card">
        <div class="card-header">
            <h3>Edit Coaching Program</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('update_program/' . $program['id']) ?>" method="post"
                enctype="multipart/form-data" id="updateProgramForm">
                <?= csrf_field() ?>

                <div class="row">
                    <!-- Title -->
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label fw-semibold">Title</label>
                        <input type="text" name="title" id="title" class="form-control"
                            value="<?= esc($program['title']) ?>" required>
                    </div>

                    <!-- Current Image -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Current Image</label><br>
                        <img src="<?= base_url($program['image']) ?>" alt="Program Image"
                            style="width: 150px; height: auto; border: 1px solid #ddd; border-radius: 4px;">
                    </div>
                </div>

                <div class="row">
                    <!-- Change Image -->
                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label fw-semibold">Change Image (optional)</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="row">
                    <!-- Location -->
                    <div class="col-md-6 mb-3">
                        <label for="location" class="form-label fw-semibold">Location</label>
                        <input type="text" name="location" id="location" class="form-control"
                            value="<?= esc($program['location']) ?>" required>
                    </div>

                    <!-- Age Group -->
                    <div class="col-md-6 mb-3">
                        <label for="age_group" class="form-label fw-semibold">Age Group</label>
                        <input type="text" name="age_group" id="age_group" class="form-control"
                            value="<?= esc($program['age_group']) ?>" required>
                    </div>
                </div>

                <div class="row">
                    <!-- Timings -->
                    <div class="col-md-6 mb-3">
                        <label for="timings" class="form-label fw-semibold">Timings</label>
                        <input type="text" name="timings" id="timings" class="form-control"
                            value="<?= esc($program['timings']) ?>" required>
                    </div>

                    <!-- Booking URL -->
                    <div class="col-md-6 mb-3">
                        <label for="booking_url" class="form-label fw-semibold">Booking URL</label>
                        <input type="url" name="booking_url" id="booking_url" class="form-control"
                            value="<?= esc($program['booking_url']) ?>" required>
                    </div>
                </div>
                 <div class="col-12 mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                          <textarea name="description" id="description" class="form-control summernote"><?= esc($program['description']) ?></textarea>
                    </div>

                <!-- Form Buttons -->
                <div class="form-buttons d-flex gap-2 flex-wrap mt-3">
                    <button type="submit" class="btn btn-success">Update Program</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                    <button type="button" class="btn btn-outline-dark" onclick="history.back();">Back</button>
                </div>

                <!-- Flash Success -->
                <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success mt-3"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>


<!-- Summernote initialization -->
<!-- Summernote JS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
<script>
$(document).ready(function() {
    $('.summernote').summernote({
        height: 300,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['codeview', 'help']]
        ]
    });
});
</script>
<?= $this->endSection() ?>