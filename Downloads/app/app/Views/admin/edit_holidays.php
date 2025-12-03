<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="mb-0">Edit Holiday</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('update_holidays/' . $holiday['id']) ?>" method="post">
                <?= csrf_field() ?>



                <div class="mb-3">
                    <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date" id="date" class="form-control" value="<?= esc($holiday['date']) ?>"
                        required>
                </div>
                <div class="mb-3">
                    <label for="purpose" class="form-label">Purpose <span class="text-danger">*</span></label>
                    <input type="text" name="purpose" id="purpose" class="form-control"
                        value="<?= esc($holiday['purpose']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="coverup" class="form-label">Coverup / Notes</label>
                    <textarea name="coverup" id="coverup"
                        class="form-control summernote"><?= $holiday['coverup'] ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= base_url('admin/holidays') ?>" class="btn btn-secondary">Back</a>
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