<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <h2>Blog</h2>
<div class="row">
    <div class="col-md-3">
        <h5>Categories</h5>
        <ul class="list-group">
            <?php foreach($categories as $cat): ?>
                <li class="list-group-item">
                    <a href="/blogs/category/<?= $cat['slug'] ?>"><?= esc($cat['name']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="col-md-9">
        <div class="row">
            <?php foreach($blogs as $blog): ?>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <?php if($blog['image']): ?>
                    <img src="/uploads/blogs/<?= $blog['image'] ?>" class="card-img-top">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5><?= esc($blog['title']) ?></h5>
                        <span class="badge bg-info"><?= esc($blog['category_name']) ?></span>
                        <p><?= character_limiter(strip_tags($blog['content']),100) ?></p>
                        <a href="/blogs/<?= $blog['slug'] ?>" class="btn btn-primary btn-sm">Read More</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</section>

<?= $this->endSection() ?>
