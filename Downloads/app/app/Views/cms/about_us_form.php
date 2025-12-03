<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- jQuery + Summernote -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>

<form action="<?= base_url('about-us/save') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $center['id'] ?? '' ?>">

    <!-- Center Name Dropdown -->
    <div class="mb-3">
        <label>Center Name</label>
        <select name="center_name" class="form-control" required>
            <option value="">-- Select Center --</option>
            <option value="Sinhagad Road" <?= (isset($center['center_name']) && $center['center_name'] == 'Sinhagad Road') ? 'selected' : '' ?>>Sinhagad Road</option>
            <option value="Gangadham Chowk" <?= (isset($center['center_name']) && $center['center_name'] == 'Gangadham Chowk') ? 'selected' : '' ?>>Gangadham Chowk</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Sub Heading</label>
        <input type="text" name="sub_heading" class="form-control" value="<?= $center['sub_heading'] ?? '' ?>">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="summernote"><?= $center['description'] ?? '' ?></textarea>
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
        <?php if(!empty($center['image'])): ?>
            <img src="<?= base_url($center['image']) ?>" style="max-width:150px;" class="mt-2">
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label>Button Text</label>
        <input type="text" name="button_text" class="form-control" value="<?= $center['button_text'] ?? 'Contact Us' ?>">
    </div>

    <div class="mb-3">
        <label>Button Link</label>
        <input type="text" name="button_link" class="form-control" value="<?= $center['button_link'] ?? 'contact' ?>">
    </div>

    <button type="submit" class="btn btn-primary"><?= isset($center) ? 'Update' : 'Add' ?></button>
</form>

<script>
$(document).ready(function() {
    $('.summernote').summernote({
        height: 150,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link', 'picture']],
            ['view', ['fullscreen', 'codeview']]
        ]
    });
});
</script>

<?= $this->endSection() ?>
