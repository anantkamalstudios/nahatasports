<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
.pagination {
    display: flex;
    justify-content: center;
    list-style: none;
    gap: 6px;
    padding-left: 0;
}

.pagination li a,
.pagination li span {
    display: inline-block;
    padding: 8px 14px;
    color: #0d6efd;
    text-decoration: none;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    transition: all 0.2s ease;
}

.pagination li a:hover {
    background-color: #0d6efd;
    color: white;
}

.pagination li.active span,
.pagination li.active a {
    background-color: #0d6efd;
    color: white;
    border-color: #0d6efd;
}

.pagination li.disabled span {
    color: #999;
    background-color: #f8f9fa;
    border-color: #dee2e6;
    cursor: not-allowed;
}

.pagination li a,
.pagination li span {
    font-size: 14px;
}
</style>

<section id="table-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Students Data</h3>
            <a class="nav-link btn bg-primary text-white px-2" href="#" data-bs-toggle="modal" data-bs-target="#registerModal">
                <i class="fas fa-user-plus me-1"></i> Register
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($students)) : ?>
                            <?php $count = 1 + (10 * (service('pager')->getCurrentPage() - 1)); ?>
                            <?php foreach ($students as $student) : ?>
                                <tr>
                                    <td><?= $count++ ?></td>
                                    <td><?= esc($student['name']) ?></td>
                                    <td><?= esc($student['email']) ?></td>
                                    <td>
                                        <a href="<?= base_url('feedback/' . $student['id']) ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Feedback
                                        </a>
                                        <a href="<?= base_url('details/' . $student['id']) ?>" class="btn btn-sm btn-secondary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="4" class="text-center">No students found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="d-flex justify-content-center mt-3">
                <?= $pager->links('default', 'default_full') ?>

            </div>
        </div>
    </div>
</section>

<!-- ==============================
     Student Registration Modal
================================= -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="registerModalLabel">
                    <i class="fas fa-user-plus me-2"></i> Student Registration
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="registerForm" method="post" action="<?= base_url('save_registration') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <!-- Hidden coach_id -->
                    <input type="hidden" name="coach_id" value="<?= session()->get('user_id') ?>">

                    <!-- Personal Info -->
                    <fieldset class="border p-3 mb-3 rounded">
                        <legend class="float-none w-auto px-2">Personal Information</legend>

                        <div class="mb-3">
                            <label for="studentPhoto" class="form-label">Student Photo</label>
                            <input type="file" class="form-control" id="studentPhoto" name="student_photo" accept="image/*">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter full name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="dob" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="dob" name="dob" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="bloodGroup" class="form-label">Blood Group</label>
                                <select class="form-select" id="bloodGroup" name="blood_group">
                                    <option value="">Select Blood Group</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="gender" class="form-label">Gender</label>
                                <select class="form-select" id="gender" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Contact Info -->
                    <fieldset class="border p-3 mb-3 rounded">
                        <legend class="float-none w-auto px-2">Contact Information</legend>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Mobile Number</label>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter mobile number" required pattern="[0-9]{10,15}" title="Enter a valid phone number">
                        </div>

                        <div class="mb-3">
                            <label for="parentContact" class="form-label">Parent / Guardian Contact Number(s)</label>
                            <input type="text" class="form-control" id="parentContact" name="parent_contact" placeholder="Enter parent contact numbers" pattern="[0-9, ]{10,30}" title="Enter valid phone numbers">
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required>
                        </div>
                    </fieldset>

                    <!-- Login Info -->
                    <fieldset class="border p-3 mb-3 rounded">
                        <legend class="float-none w-auto px-2">Login Credentials</legend>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required minlength="6">
                        </div>

                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirm password" required minlength="6">
                        </div>
                    </fieldset>

                    <!-- Optional Pass Code -->
                    <fieldset class="border p-3 mb-3 rounded">
                        <legend class="float-none w-auto px-2">Have a Pass Code (optional)</legend>
                        <div class="mb-3">
                            <label for="passcode" class="form-label">Pass Code</label>
                            <input type="text" class="form-control" id="passcode" name="passcode" placeholder="Enter Pass Code">
                        </div>
                    </fieldset>

                    <!-- Form Buttons -->
                    <div class="modal-footer px-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-user-plus me-1"></i> Register
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
