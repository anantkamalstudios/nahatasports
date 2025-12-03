<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<style>
/* Card image adjustments */
.card img {
    width: 100%; 
    height: auto !important;
    object-fit: cover; 
    margin-top: 1rem;
    border-radius: 0; 
}

/* Summernote content styling */
.content {
    line-height: 1.8;
    font-size: 1.05rem;
    text-align: justify;
}

.content h1, .content h2, .content h3, .content h4, .content h5, .content h6 {
    margin-top: 1.5rem;
    margin-bottom: 1rem;
    font-weight: 600;
}

.content p {
    margin-bottom: 1rem;
}

.content ul, .content ol {
    margin-bottom: 1rem;
    padding-left: 1.5rem;
}

.content img {
    max-width: 100%;
    height: auto;
    display: block;
    margin: 1rem auto;
}

/* Share button styling */
#shareBtn {
    min-width: 150px;
}
</style>

<div class="container py-5">
    <div class="row">
        
        <!-- Blog Content -->
        <div class="col-lg-8 col-md-7 mb-4">
            <div class="card shadow-sm border-0 mb-4">
                <?php if ($blog['image']): ?>
                    <img src="<?= base_url('uploads/blogs/'.$blog['image']) ?>" 
                         class="card-img-top rounded-top" 
                         alt="<?= esc($blog['title']) ?>">
                <?php endif; ?>
                <div class="card-body">
                    <h2 class="fw-bold mb-3"><?= esc($blog['title']) ?></h2>
                    
                    <p class="text-muted small mb-4">
                        <i class="fa-regular fa-calendar"></i> <?= date('d M Y', strtotime($blog['created_at'])) ?> 
                        &nbsp; | &nbsp;
                        <i class="fa-solid fa-folder"></i> 
                        <a href="<?= base_url('blogs/category/'.$blog['category_slug']) ?>" class="text-decoration-none text-muted">
                            <?= esc($blog['category_name']) ?>
                        </a>
                    </p>

                    <!-- Summernote content -->
                    <div class="content">
                        <?= $blog['content'] ?>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <a href="<?= base_url('blogs') ?>" class="btn btn-outline-primary">
                    <i class="fa-solid fa-arrow-left"></i> Back to Blogs
                </a>

                <button id="shareBtn" class="btn btn-outline-success">
                    <i class="fas fa-share-alt"></i> Share
                </button>
            </div>
        </div>

        <!-- Sidebar: Categories -->
        <aside class="col-lg-4 col-md-5">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white p-4 rounded-top">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-list me-2"></i>Categories
                    </h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item border-0 px-4 py-2">
                        <a href="<?= base_url('blogs') ?>" class="text-decoration-none text-dark">All Categories</a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                        <li class="list-group-item border-0 px-4 py-2">
                            <a href="<?= base_url('blogs/category/'.$cat['slug']) ?>" class="text-decoration-none text-dark d-flex align-items-center">
                                <i class="fas fa-chevron-right me-2 text-primary"></i>
                                <?= esc($cat['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>

    </div>
</div>

<script>
document.getElementById('shareBtn').addEventListener('click', async () => {
    const shareData = {
        title: "<?= esc($blog['title']) ?>",
        text: "Check out this blog!",
        url: "<?= current_url() ?>"
    };

    if (navigator.share) {
        try {
            await navigator.share(shareData);
            console.log('Blog shared successfully');
        } catch (err) {
            console.error('Error sharing:', err);
        }
    } else {
        const url = encodeURIComponent(shareData.url);
        const title = encodeURIComponent(shareData.title);
        const shareLinks = `
            <div style="padding:15px; font-family: sans-serif;">
                <p>Share on:</p>
                <a href="https://www.facebook.com/sharer/sharer.php?u=${url}" target="_blank">Facebook</a><br>
                <a href="https://twitter.com/intent/tweet?url=${url}&text=${title}" target="_blank">Twitter</a><br>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url=${url}&title=${title}" target="_blank">LinkedIn</a><br>
                <a href="https://wa.me/?text=${title}%20${url}" target="_blank">WhatsApp</a>
            </div>
        `;
        const w = window.open('', '_blank', 'width=400,height=400');
        w.document.write(shareLinks);
    }
});
</script>

<?= $this->endSection() ?>
