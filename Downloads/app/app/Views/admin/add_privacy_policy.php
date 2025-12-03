<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">

<section id="form-section" class="section-card">
    <div class="card">
        <div class="card-header">
            <h3>Add Privacy Policy</h3>
        </div>

        <div class="card-body">
            <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form action="<?= base_url('/save_privacy_policy') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group mb-3">
                    <label for="title">Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="<?= old('title') ?>"
                        required>
                </div>

                <div class="form-group mb-3">
                    <label for="content">Content</label>
                    <textarea name="content" id="content" class="form-control summernote"
                        rows="6"><?= old('content') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Save Policy</button>
            </form>
        </div>
    </div>
</section>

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