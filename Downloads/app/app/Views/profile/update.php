<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>Update Profile</h5>
        </div>

        <div class="card-body">
            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <!-- Validation Errors -->
            <?php if (session()->get('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->get('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif; ?>

               <form action="<?= base_url('profile/update') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
            
                <div class="row">
                    <!-- Profile Image -->
                    <div class="col-md-4 text-center mb-3">
                        <img src="<?= base_url('public/uploads/students/' . ($user['student_photo'] ?? 'default.png')) ?>"
                             alt="Profile Image"
                             class="rounded-circle border"
                             style="width: 150px; height: 150px; object-fit: cover;">
                        <div class="mt-3">
                            <input type="file" name="student_photo" class="form-control">
                            <small class="text-muted">Upload new profile photo (max 2MB)</small>
                        </div>
                    </div>
            
                    <!-- User Info -->
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" value="<?= esc($user['name']) ?>" class="form-control" required>
                        </div>
            
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="<?= esc($user['email']) ?>" class="form-control" required>
                        </div>
            
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="<?= esc($user['phone']) ?>" class="form-control" required>
                        </div>
            
                        <div class="mb-3">
                            <label class="form-label">Parent Contact</label>
                            <input type="text" name="parent_contact" value="<?= esc($user['parent_contact']) ?>" class="form-control">
                        </div>
            
                        <div class="mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" value="<?= esc($user['dob']) ?>" class="form-control">
                        </div>
            
                        <div class="mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-control">
                                <option value="">Select</option>
                                <option value="Male" <?= $user['gender']=='Male'?'selected':'' ?>>Male</option>
                                <option value="Female" <?= $user['gender']=='Female'?'selected':'' ?>>Female</option>
                            </select>
                        </div>
            
                        <div class="mb-3">
                            <label class="form-label">Blood Group</label>
                            <input type="text" name="blood_group" value="<?= esc($user['blood_group']) ?>" class="form-control">
                        </div>
            
                        <!--<div class="mb-3">-->
                        <!--    <label class="form-label">Google Photo URL</label>-->
                        <!--    <input type="text" name="google_photo" value="<= esc($user['google_photo']) ?>" class="form-control">-->
                        <!--</div>-->
            
                        <div class="mb-3">
                            <label class="form-label">ID Card Upload</label>
                            <input type="file" name="id_card" class="form-control">
                        </div>
            
                    </div>
                </div>
            
                <hr class="my-4">
            
                <!-- Password Section -->
                <h5 class="text-dark mb-3"><i class="fas fa-lock me-2"></i>Change Password</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control">
                    </div>
            
                    <div class="col-md-4 mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control">
                    </div>
            
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control">
                    </div>
                </div>
            
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
