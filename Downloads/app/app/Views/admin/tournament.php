<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="tournament-section" class="section-card my-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Event List</h3>
            <a href="<?= base_url('add_tournament') ?>" class="btn btn-dark">Add New</a>
        </div>
        <div class="card-body">
            
            <!-- Flash messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <!-- Tournament table -->
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th style="width: 120px;">Image</th>
                        <th>Title</th>
                        <th style="width: 200px;">Content</th>
                        <th style="width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tournaments)): ?>
                        <?php foreach ($tournaments as $index => $item): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <?php if (!empty($item['image'])): ?>
                                        <img src="<?= base_url(esc($item['image'])) ?>" 
                                             alt="<?= esc($item['title']) ?>" 
                                             width="80" class="img-thumbnail">
                                    <?php else: ?>
                                        <span class="text-muted">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($item['title']) ?></td>
                                <td>
                                    <?php 
                                        $content = strip_tags($item['content']); 
                                        echo (strlen($content) > 50) 
                                            ? esc(substr($content, 0, 50)) . '...' 
                                            : esc($content);
                                    ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('edit_tournament/' . $item['id']) ?>" 
                                       class="btn btn-sm btn-primary">Edit</a>
                                    <a href="<?= base_url('delete_tournament/' . $item['id']) ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this tournament?')">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">No tournaments found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
