<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card">
        <div class="card-header">
            <h3>Add New Coaching Program</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('save_program') ?>" method="post" enctype="multipart/form-data"
                id="addProgramForm">
                <?= csrf_field() ?>
                <div class="row">
                    <!-- Title -->
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label fw-semibold">Title</label>
                        <input type="text" name="title" id="title" class="form-control" required>
                    </div>

                    <!-- Image -->
                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label fw-semibold">Image</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
                    </div>
                </div>

                <div class="row">
                    <!-- Location -->
                    <div class="col-md-6 mb-3">
                        <label for="location" class="form-label fw-semibold">Location</label>
                        <input type="text" name="location" id="location" class="form-control" required>
                    </div>

                    <!-- Age Group -->
                    <div class="col-md-6 mb-3">
                        <label for="age_group" class="form-label fw-semibold">Age Group</label>
                        <input type="text" name="age_group" id="age_group" class="form-control"
                            placeholder="e.g. 6-18 yrs" required>
                    </div>
                </div>

                <div class="row">
                    <!-- Timings -->
                    <div class="col-md-6 mb-3">
                        <label for="timings" class="form-label fw-semibold">Timings</label>
                        <input type="text" name="timings" id="timings" class="form-control"
                            placeholder="e.g. 6:00 AM – 9:00 PM" required>
                    </div>

                    <!-- Booking URL -->
                    <div class="col-md-6 mb-3">
                        <label for="booking_url" class="form-label fw-semibold">Booking URL</label>
                        <input type="url" name="booking_url" id="booking_url" class="form-control"
                            placeholder="https://..." required>
                    </div>
                </div>
                <!-- Booking URL -->
                    <div class="col-12 mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                          <textarea name="description" id="description" class="form-control summernote"></textarea>
                    </div>

                <!-- Form Buttons -->
                <div class="form-buttons d-flex gap-2 flex-wrap mt-3">
                    <button type="submit" class="btn btn-success">Add Program</button>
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