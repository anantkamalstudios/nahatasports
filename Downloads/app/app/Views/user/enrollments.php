<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>My Enrollments</h2>

<?php if (!empty($enrollments)) : ?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Coach</th>
            <th>Sport</th>
            <th>Price</th>
            <th>Status</th>
            <th>Enrolled At</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($enrollments as $index => $enroll) : ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= esc($enroll['coach_name']) ?></td>
            <td><?= esc($enroll['sport_name']) ?></td>
            <td><?= esc($enroll['price']) ?></td>
            <td><?= esc($enroll['status']) ?></td>
            <td><?= esc($enroll['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else : ?>
<p>You have not enrolled in any course yet.</p>
<?php endif; ?>

<?= $this->endSection() ?>