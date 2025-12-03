<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section id="table-section" class="section-card">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="mb-0">Enrolled Courses & Feedbacks</h3>
        </div>
        <div class="card-body">

            <!-- Enrolled Courses Section -->
            <section class="mb-5">
                <h4>Enrolled Courses</h4>
                <?php if (!empty($enrollments)) : ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Coach Name</th>
                                <th>Sport Name</th>
                                <th>Price</th>
                                <th>Enrollment Date</th>
                                <th>Status</th>
                                <th>Action</th> <!-- New column for button -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enrollments as $index => $enroll) : ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($enroll['coach_name']) ?></td>
                                <td><?= esc($enroll['sport_name']) ?></td>
                                <td><?= esc($enroll['price']) ?></td>
                                <td><?= esc($enroll['created_at']) ?></td>
                                <td><?= ucfirst(esc($enroll['status'])) ?></td>
                                <td>
                                    <!-- Example toggle button -->
                                    <form method="post"
                                        action="<?= base_url('enrollments/toggle_status/' . $enroll['id']) ?>">
                                        <?= csrf_field() ?>
                                        <?php if ($enroll['status'] === 'approved'): ?>
                                        <button type="submit" name="status" value="completed"
                                            class="btn btn-success btn-sm">Complete</button>
                                        <?php elseif ($enroll['status'] === 'pending'): ?>
                                        <button type="submit" name="status" value="approved"
                                            class="btn btn-primary btn-sm">Approve</button>
                                        <button type="submit" name="status" value="disapproved"
                                            class="btn btn-danger btn-sm">Disapprove</button>
                                        <?php else: ?>
                                        <button type="submit" name="status" value="pending"
                                            class="btn btn-warning btn-sm">Reset</button>
                                        <?php endif; ?>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else : ?>
                <p class="text-muted"><em>No courses enrolled yet.</em></p>
                <?php endif; ?>
                <!-- </section> -->

                <!-- <hr> -->

                <!-- Feedbacks Section -->
                <!-- <section> -->
                <!-- <h4>Feedbacks</h4> -->

                <!-- < ?php if (!empty($feedbacks)) : ?>
                <ul class="list-group">
                    < ?php foreach ($feedbacks as $feedback) : ?>
                    <li class="list-group-item">
                        <strong>< ?= esc($feedback['title']) ?></strong><br>
                        <p class="mb-1">< ?= nl2br(esc($feedback['comment'])) ?></p>
                        <small class="text-muted"><em>Posted on
                                < ?= date('d M Y, H:i', strtotime($feedback['created_at'])) ?></em></small>
                    </li>
                    < ?php endforeach; ?>
                </ul>
                < ?php else : ?>
                <p class="text-muted"><em>No feedbacks available.</em></p>
                < ?php endif; ?> -->
            </section>

        </div>
    </div>
</section>

<?= $this->endSection() ?>