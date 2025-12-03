<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="mb-0">Edit Cancellation Policy</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('update_cancelation_policy/' . $cancelation_policy['id']) ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control"
                        value="<?= esc($cancelation_policy['title']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                    <textarea name="description" id="description" class="form-control summernote"
                        required><?= esc($cancelation_policy['description']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= base_url('cancelation_policy') ?>" class="btn btn-secondary">Back</a>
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