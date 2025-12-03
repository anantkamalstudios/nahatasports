<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="mb-0">Edit About Us</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('update_aboutus/' . $aboutus['id']) ?>" method="post"
                enctype="multipart/form-data">
                <?= csrf_field() ?>

                <!-- Common Title -->
                <div class="mb-3">
                    <label for="title" class="form-label">Main Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control"
                        value="<?= esc($aboutus['title']) ?>" required>
                </div>

                <hr>
                <h5>Sinhagad Road Center</h5>

                <!-- Current Image -->
                <?php if (!empty($aboutus['sinhagad_image'])): ?>
                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    <img src="<?= base_url('uploads/aboutus/' . $aboutus['sinhagad_image']) ?>" alt="Sinhagad Image"
                        style="max-width: 200px; height: auto;">
                </div>
                <?php endif; ?>

                <!-- Upload New Image -->
                <div class="mb-3">
                    <label for="sinhagad_image" class="form-label">Change Image (optional)</label>
                    <input type="file" name="sinhagad_image" id="sinhagad_image" class="form-control" accept="image/*">
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label for="sinhagad_description" class="form-label">Description <span
                            class="text-danger">*</span></label>
                    <textarea name="sinhagad_description" id="sinhagad_description" class="form-control summernote"
                        required><?= esc($aboutus['sinhagad_description']) ?></textarea>
                </div>

                <hr>
                <h5>Gangadham Chouk Center</h5>

                <!-- Current Image -->
                <?php if (!empty($aboutus['gangadham_image'])): ?>
                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    <img src="<?= base_url('uploads/aboutus/' . $aboutus['gangadham_image']) ?>" alt="Gangadham Image"
                        style="max-width: 200px; height: auto;">
                </div>
                <?php endif; ?>

                <!-- Upload New Image -->
                <div class="mb-3">
                    <label for="gangadham_image" class="form-label">Change Image (optional)</label>
                    <input type="file" name="gangadham_image" id="gangadham_image" class="form-control"
                        accept="image/*">
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label for="gangadham_description" class="form-label">Description <span
                            class="text-danger">*</span></label>
                    <textarea name="gangadham_description" id="gangadham_description" class="form-control summernote"
                        required><?= esc($aboutus['gangadham_description']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= base_url('aboutus') ?>" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</section>

<!-- Summernote initialization -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
<script>
$(document).ready(function() {
    $('.summernote').summernote({
        height: 200,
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