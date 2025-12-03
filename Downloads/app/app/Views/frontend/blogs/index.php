<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>
<style>
    .pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    list-style: none;
    padding-left: 0;
    margin: 30px 0;
    gap: 5px;
}

.pagination li {
    display: inline-block;
}

.pagination li a {
    display: block;
    padding: 8px 15px;
    color: #302D77; /* theme color */
    border: 1px solid #ddd;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease-in-out;
}

.pagination li.active a,
.pagination li a:hover {
    background-color: #302D77; /* theme color */
    color: #fff;
    border-color: #302D77;
}

.pagination li a[aria-label="Next"],
.pagination li a[aria-label="Last"] {
    font-weight: bold;
}

</style>
<section class="py-5 bg-gray-100">
    <div class="container py-5">
        <div class="row">
            <!-- Blog List -->
            <div class="col-lg-8 col-md-7 mb-4">
                <h2 class="mb-4 text-3xl font-bold text-gray-800"><?= esc($title) ?></h2>
                <div class="row">
                    <?php if ($blogs): ?>
                        <?php foreach ($blogs as $blog): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 shadow-lg border-0 rounded-3 overflow-hidden hover:scale-105 transition-transform">
                                    <div class="relative w-full h-48 overflow-hidden">
                                        <img src="<?= $blog['image'] ? base_url('uploads/blogs/'.$blog['image']) : base_url('uploads/no-image.png') ?>" 
                                             class="w-full h-full object-cover rounded-t-3xl" 
                                             alt="<?= esc($blog['title']) ?>">
                                    </div>
                                    <div class="card-body p-4 d-flex flex-column bg-white">
                                        <h5 class="card-title text-xl font-semibold text-gray-900 mb-2"><?= esc($blog['title']) ?></h5>
                                        <p class="card-text text-gray-500 text-sm mb-2">
                                            <i class="fas fa-calendar-alt mr-2"></i>
                                            <?= date('d M Y', strtotime($blog['created_at'])) ?>
                                        </p>
                                        <p class="card-text text-gray-600 flex-grow-1">
                                            <?= word_limiter(strip_tags($blog['content']), 20) ?>
                                        </p>
                                        <a href="<?= base_url('blogs/'.$blog['slug']) ?>" 
                                           class="btn btn-primary btn-sm mt-3 rounded-full px-4 py-2 transition-colors hover:bg-blue-600">
                                            Read More
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info rounded-lg p-4">No blogs found.</div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <div class="mt-5">
                    <?= $pager->links() ?>
                </div>
            </div>

            <!-- Sidebar: Categories -->
            <aside class="col-lg-4 col-md-5">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-t-3xl p-4">
                        <h3 class="text-lg font-bold text-dark"><i class="fas fa-list mr-2"></i>Categories</h3>
                    </div>
                    <ul class="list-group list-group-flush bg-white rounded-b-3xl">
                        <li class="list-group-item border-0 px-4 py-3">
                            <a href="<?= base_url('blogs') ?>" class="text-decoration-none text-gray-700 hover:text-blue-600 font-medium transition-colors">
                                All Categories
                            </a>
                        </li>
                        <?php foreach ($categories as $cat): ?>
                            <li class="list-group-item border-0 px-4 py-3">
                                <a href="<?= base_url('blogs/category/'.$cat['slug']) ?>" 
                                   class="text-decoration-none text-gray-700 hover:text-blue-600 font-medium transition-colors d-flex align-items-center">
                                    <i class="fas fa-chevron-right mr-2 text-blue-500"></i>
                                    <?= esc($cat['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- Include Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
/* Card image adjustments */
.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 0;
}

/* Card hover effect */
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
    transform: translateY(-5px);
}

/* Buttons */
.btn-primary {
    background-color: #2563eb;
    border-color: #2563eb;
}
.btn-primary:hover {
    background-color: #1d4ed8;
    border-color: #1d4ed8;
}

/* Sidebar hover */
.list-group-item:hover {
    background-color: #f1f5f9;
}

/* Rounded corners */
.rounded-t-3xl {
    border-top-left-radius: 1.5rem;
    border-top-right-radius: 1.5rem;
}
.rounded-b-3xl {
    border-bottom-left-radius: 1.5rem;
    border-bottom-right-radius: 1.5rem;
}
</style>

<?= $this->endSection() ?>
