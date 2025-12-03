<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
/* Table styling */
.table-striped tbody tr:nth-of-type(odd) {
    background-color: #f9f9f9;
}
.table-hover tbody tr:hover {
    background-color: #e9ecef;
}
.table th, .table td {
    vertical-align: middle;
}

/* Pagination Styling */
.pagination {
    display: flex;
    justify-content: center;
    list-style: none;
    padding: 0;
    margin: 20px 0 0 0;
}

.pagination li {
    margin: 0 5px;
}

.pagination li a,
.pagination li span {
    display: block;
    padding: 8px 12px;
    color: #007bff;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    text-decoration: none;
    transition: all 0.3s;
}

.pagination li a:hover {
    background-color: #007bff;
    color: #fff;
    border-color: #007bff;
}

.pagination li.active span {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

.pagination li.disabled span {
    color: #6c757d;
    cursor: not-allowed;
    background-color: #f8f9fa;
    border-color: #dee2e6;
}
</style>

<section class="py-5">
    <div class="container">
        <h3 class="mb-4"><i class="fas fa-bell"></i> Send Notification</h3>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('notification/send') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Body</label>
                <textarea name="body" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Notification Image (optional)</label>
                <input type="file" name="image" accept="image/*" class="form-control">
                <small class="text-muted">Recommended size: 600x400 px</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Device Token (optional)</label>
                <input type="text" name="token" class="form-control" placeholder="Leave empty to send to topic 'all'">
            </div>

            <button class="btn btn-primary" type="submit"><i class="fas fa-paper-plane"></i> Send Notification</button>
        </form>

        <!-- ----------------------- -->
        <!-- Notifications Table -->
        <!-- ----------------------- -->
        <h4 class="mb-3">Sent Notifications</h4>

        <?php if(count($notifications) > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Body</th>
                            <th>Image</th>
                            <th>Sent To</th>
                            <th>Status</th>
                            <th>Action</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $currentPage = $pager->getCurrentPage();
                        $perPage = $pager->getPerPage();
                        foreach($notifications as $key => $n): 
                            $srNo = ($currentPage - 1) * $perPage + $key + 1;
                        ?>
                        <tr>
                            <td><?= $srNo ?></td>
                            <td><?= esc($n['title']) ?></td>
                            <td><?= esc($n['body']) ?></td>
                            <td>
                                <?php if($n['image']): ?>
                                    <img src="<?= esc($n['image']) ?>" width="80" class="img-thumbnail" alt="Notification Image">
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($n['sent_to']) ?></td>
                            <td>
                                <span class="badge <?= $n['status'] == 'active' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= esc($n['status']) ?>
                                </span>
                            </td>
                           <td style="display: flex">
                                <?php if($n['status'] != 'active'): ?>
                                    <a href="<?= base_url('notification/activate/' . $n['id']) ?>" 
                                       class="btn btn-sm btn-outline-success">
                                       <i class="fas fa-check-circle"></i> 
                                    </a>
                                <?php else: ?>
                                    <a href="<?= base_url('notification/deactivate/' . $n['id']) ?>" 
                                       class="btn btn-sm btn-outline-secondary">
                                       <i class="fas fa-ban"></i> 
                                    </a>
                                <?php endif; ?>
                                
                                <!-- Edit Button with Icon -->
                                <a href="<?= base_url('notification/edit/' . $n['id']) ?>" 
                                   class="btn btn-sm btn-outline-primary ms-1">
                                   <i class="fas fa-edit"></i> 
                                </a>
                                 <!-- Delete Button with Icon -->
                                <a href="<?= base_url('notification/delete/' . $n['id']) ?>" 
                                   class="btn btn-sm btn-outline-danger ms-1" 
                                   onclick="return confirm('Are you sure you want to delete this notification?')">
                                   <i class="fas fa-trash-alt"></i> 
                                </a>
                            </td>
                            <td><?= date('d M, Y H:i', strtotime($n['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                <?= $pager->links() ?>
            </div>

        <?php else: ?>
            <p class="mt-3">No notifications found.</p>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
