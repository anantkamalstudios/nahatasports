<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="mb-0">Add About Us</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('save_aboutus') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <!-- Common Title -->
                <div class="mb-3">
                    <label for="title" class="form-label">Main Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control" required>
                </div>

                <hr>
                <h5>Sinhagad Road Center</h5>

                <div class="mb-3">
                    <label for="sinhagad_image" class="form-label">Image <span class="text-danger">*</span></label>
                    <input type="file" name="sinhagad_image" id="sinhagad_image" class="form-control" accept="image/*"
                        required>
                </div>

                <div class="mb-3">
                    <label for="sinhagad_description" class="form-label">Description <span
                            class="text-danger">*</span></label>
                    <textarea name="sinhagad_description" id="sinhagad_description" class="form-control summernote"
                        required></textarea>
                </div>

                <hr>
                <h5>Gangadham Chouk Center</h5>

                <div class="mb-3">
                    <label for="gangadham_image" class="form-label">Image <span class="text-danger">*</span></label>
                    <input type="file" name="gangadham_image" id="gangadham_image" class="form-control" accept="image/*"
                        required>
                </div>

                <div class="mb-3">
                    <label for="gangadham_description" class="form-label">Description <span
                            class="text-danger">*</span></label>
                    <textarea name="gangadham_description" id="gangadham_description" class="form-control summernote"
                        required></textarea>
                </div>

                <button type="submit" class="btn btn-success">Save</button>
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