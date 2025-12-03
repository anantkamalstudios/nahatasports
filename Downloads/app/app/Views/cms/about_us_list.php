<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<a href="<?= base_url('about-us/form') ?>" class="btn btn-success mb-3">Add New Center</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Center Name</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($centers as $center): ?>
            <tr>
                <td><?= $center['id'] ?></td>
                <td><?= esc($center['center_name']) ?></td>
                <td>
                    <?php if(!empty($center['image'])): ?>
                        <img src="<?= base_url($center['image']) ?>" style="max-width:100px;">
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?= base_url('about-us/form/'.$center['id']) ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="<?= base_url('about-us/delete/'.$center['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>