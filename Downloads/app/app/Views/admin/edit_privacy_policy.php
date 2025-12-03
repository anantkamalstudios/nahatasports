<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card">
        <div class="card-header">
            <h3>Edit Privacy Policy</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('update_privacy_policy/' . $policy['id']) ?>" method="post">
                 <?= csrf_field() ?>
                <div class="form-group mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="<?= esc($policy['title']) ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label>Content</label>
                    <textarea name="content" class="form-control summernote"
                        rows="6"><?= esc($policy['content']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update Policy</button>
            </form>
        </div>
    </div>
</section>

<!-- Summernote -->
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