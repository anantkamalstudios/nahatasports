<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Edit Blog</h2>
    <form action="<?= base_url('admin/blogs/update/'.$blog['id']) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= esc($blog['title']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-control" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $blog['category_id'] ? 'selected' : '' ?>>
                        <?= esc($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea id="summernote" name="content" class="form-control" rows="6"><?= esc($blog['content']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Feature Image</label>
            <input type="file" name="image" class="form-control">
            <?php if ($blog['image']): ?>
                <p><img src="<?= base_url('uploads/blogs/'.$blog['image']) ?>" height="80"></p>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="<?= base_url('admin/blogs') ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<!-- Summernote CSS/JS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>

<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            height: 350,
            toolbar: [
                ['style', ['style']],                    // H1-H6
                ['font', ['bold', 'italic', 'underline', 'clear', 'fontsize', 'fontname', 'color']], // fonts + sizes + color
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview']]
            ],
            styleTags: ['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
            fontNames: ['Arial', 'Helvetica', 'Times New Roman', 'Courier New', 'Verdana', 'Georgia', 'Tahoma'],
            fontSizes: ['8', '10', '12', '14', '16', '18', '24', '36', '48']
        });
    });
</script>

<?= $this->endSection() ?>
