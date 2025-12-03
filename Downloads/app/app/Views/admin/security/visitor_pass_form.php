<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-5">
    <div class="card shadow-sm p-4 mx-auto">
        <h3 class="text-center mb-4">Generate Visitor Pass</h3>
        
        <form method="post" action="<?= base_url('visitor_pass/store') ?>">
            <?= csrf_field() ?>
            
            <!-- Visitor Name -->
            <div class="form-floating mb-3">
                <input type="text" name="visitor_name" class="form-control" id="visitorName" placeholder="Visitor Name" required>
                <label for="visitorName"><i class="fas fa-user me-2"></i>Visitor Name</label>
            </div>
            
            <!-- Phone -->
            <div class="form-floating mb-3">
                <input type="text" name="phone" class="form-control" id="phone" placeholder="Phone">
                <label for="phone"><i class="fas fa-phone me-2"></i>Phone</label>
            </div>
            
            <!-- Purpose -->
            <div class="mb-3">
                <label for="purpose" class="form-label"><i class="fas fa-briefcase me-2"></i>Purpose</label>
                <select name="purpose" id="purpose" class="form-select" required>
                    <option value="">-- Select Purpose --</option>
                    <option value="Nahata Sports">Nahata Sports</option>
                    <option value="Nahata Lawns">Nahata Lawns</option>
                    <option value="Dreams to Fly">Dreams to Fly</option>
                    <option value="Happywedz">Happywedz</option>
                    <option value="Multipurpose Studio">Multipurpose Studio</option>
                    <option value="Lalit Nahata Infrastructure">Lalit Nahata Infrastructure</option>
                    <option value="Labour">Labour</option>
                </select>
            </div>
            
            <!-- Submit Button -->
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-ticket-alt me-2"></i>Generate Pass
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
