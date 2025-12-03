<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Visitor Pass List</h3>
        <a href="<?= base_url('visitor_pass/create') ?>" class="btn btn-success">
            <i class="fas fa-plus"></i> New Visitor Pass
        </a>
    </div>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Visitor Name</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Purpose</th>
                    <th scope="col">Date</th>
                    <th scope="col">QR</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($passes)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">No visitor passes found.</td>
                    </tr>
                <?php else: ?>
                    <?php $i=1; foreach($passes as $row): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= esc($row['visitor_name']) ?></td>
                        <td><?= esc($row['phone']) ?></td>
                        <td>
                            <span class="badge bg-primary"><?= esc($row['purpose']) ?></span>
                        </td>
                        <td><?= date('d M, Y H:i', strtotime($row['created_at'])) ?></td>
                        <td class="text-center">
                            <?php if($row['qr_code']): ?>
                                <img src="<?= base_url($row['qr_code']) ?>" alt="QR Code" class="img-thumbnail" width="70">
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('visitor_pass/show/'.$row['id']) ?>" class="btn btn-info btn-sm me-1">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
