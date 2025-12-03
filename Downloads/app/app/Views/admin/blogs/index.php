<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="aboutus-section" class="section-card">
 <div class="container mt-4">
    <h2>Manage Blogs</h2>
    <a href="<?= base_url('admin/blogs/create') ?>" class="btn btn-primary mb-3">+ Add Blog</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th width="60">#</th>
                <th>Title</th>
                <th>Category</th>
                <th>Date</th>
                <th width="180">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($blogs)): ?>
                <?php foreach ($blogs as $blog): ?>
                <tr>
                    <td><?= $blog['id'] ?></td>
                    <td><?= esc($blog['title']) ?></td>
                    <td><?= esc($blog['category_name']) ?></td>
                    <td><?= date('d M Y', strtotime($blog['created_at'])) ?></td>
                    <td>
                        <a href="<?= base_url('admin/blogs/edit/'.$blog['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?= base_url('admin/blogs/delete/'.$blog['id']) ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No blogs found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</section>

<?= $this->endSection() ?>