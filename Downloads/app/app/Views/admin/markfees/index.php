<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-4" style="background: #f8f9fa; min-height: 100vh;">
    <h3 class="text-center mb-4 fw-bold text-dark">
        <i class="fas fa-bell text-primary"></i> Manage Student Fees
    </h3>

    <!-- Summary Cards -->
    <div class="row mb-4 text-center">
        <div class="col-md-4 mb-2">
            <div class="card shadow-sm border-0 p-3">
                <h5 class="mb-1"><?= count($fees) ?></h5>
                <p class="text-muted mb-0">Total Records</p>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card shadow-sm border-0 p-3 text-success">
                <h5 class="mb-1"><?= count(array_filter($fees, fn($f)=>$f['status']=='paid')) ?></h5>
                <p class="mb-0">Paid</p>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card shadow-sm border-0 p-3 text-danger">
                <h5 class="mb-1"><?= count(array_filter($fees, fn($f)=>$f['status']=='unpaid')) ?></h5>
                <p class="mb-0">Unpaid</p>
            </div>
        </div>
    </div>

    <!-- Add Fee Record -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom">
            <strong><i class="fas fa-plus-circle text-primary"></i> Add Fee Record</strong>
        </div>
        <div class="card-body">
            <form id="feeForm" class="row g-3">
                <?= csrf_field() ?>
                <div class="col-md-3">
                    <label for="student_id" class="form-label fw-semibold">Select Student</label>
                    <select name="student_id" id="student_id" class="form-select" required>
                        <option value="">Select Student</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= $student['id'] ?>"><?= esc($student['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="start_date" class="form-label fw-semibold">Start Date</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label for="end_date" class="form-label fw-semibold">End Date</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label for="amount" class="form-label fw-semibold">Amount</label>
                    <input type="number" name="amount" id="amount" step="0.01" class="form-control" placeholder="Enter Amount" required>
                </div>
                <div class="col-md-2 d-grid align-self-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Add Fee
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="d-flex mb-3 align-items-center">
        <input type="text" id="searchInput" class="form-control me-2" placeholder="🔎 Search by student name">
        <div class="btn-group">
            <button class="btn btn-outline-secondary filter-btn active" data-filter="all">All</button>
            <button class="btn btn-outline-success filter-btn" data-filter="paid">Paid</button>
            <button class="btn btn-outline-danger filter-btn" data-filter="unpaid">Unpaid</button>
        </div>
    </div>

    <!-- Fee Cards -->
    <div id="feeList">
        <?php foreach ($fees as $fee): ?>
            <div class="card mb-3 fee-card shadow-sm border-0 rounded-3" 
                 data-name="<?= strtolower($fee['student_name']) ?>" 
                 data-status="<?= $fee['status'] ?>"
                 data-id="<?= $fee['id'] ?>">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1 text-dark fw-semibold"><?= esc($fee['student_name']) ?></h5>
                        <p class="mb-1 text-muted">💰 Amount: <strong>₹<?= esc($fee['amount']) ?></strong></p>
                        <p class="mb-1 text-muted">📅 Period: <?= esc($fee['start_date'] ?? '-') ?> to <?= esc($fee['end_date'] ?? '-') ?></p>
                        <p class="mb-1 text-muted">📅 Paid Date: <?= $fee['paid_date'] ? esc($fee['paid_date']) : '-' ?></p>
                        <span class="badge <?= $fee['status']=='paid' ? 'bg-success' : 'bg-danger' ?>">
                            <?= ucfirst($fee['status']) ?>
                        </span>
                    </div>
                    <div>
                        <?php if ($fee['status'] === 'unpaid'): ?>
                            <button class="btn btn-success btn-sm mark-paid">
                                <i class="fas fa-check"></i> Mark Paid
                            </button>
                        <?php else: ?>
                            <button class="btn btn-warning btn-sm mark-unpaid">
                                <i class="fas fa-times"></i> Mark Unpaid
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($fees)): ?>
            <p class="text-center text-muted">No fee records found.</p>
        <?php endif; ?>
    </div>
</div>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const feeForm = document.getElementById("feeForm");
    const feeList = document.getElementById("feeList");
    const searchInput = document.getElementById("searchInput");
    const filterBtns = document.querySelectorAll(".filter-btn");

    // 🔹 Add Fee via AJAX
    feeForm.addEventListener("submit", function(e) {
        e.preventDefault();
        let formData = new FormData(feeForm);

        fetch("<?= base_url('markfees/add') ?>", {
            method: "POST",
            body: formData,
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(res => res.json())
        .then(data => {
            showAlert(data.message, data.status ? "success" : "error");
            if (data.status) {
                let newCard = `
                <div class="card mb-2 fee-card shadow border-0" 
                     data-name="${data.data.student_name.toLowerCase()}" 
                     data-status="unpaid"
                     data-id="${data.data.id}">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">${data.data.student_name}</h5>
                            <p class="mb-1 text-muted">Amount: ₹${data.data.amount}</p>
                            <p class="mb-1 text-muted">Period: ${data.data.start_date} to ${data.data.end_date}</p>
                            <p class="mb-1">Paid Date: -</p>
                            <span class="badge bg-danger">Unpaid</span>
                        </div>
                        <div>
                            <button class="btn btn-success btn-sm mark-paid">
                                <i class="fas fa-check"></i> Mark Paid
                            </button>
                        </div>
                    </div>
                </div>`;
                feeList.insertAdjacentHTML("afterbegin", newCard);
                feeForm.reset();
            }
        })
        .catch(err => console.error(err));
    });

    // 🔹 Mark Paid / Unpaid via AJAX
    feeList.addEventListener("click", function(e) {
        if (e.target.closest(".mark-paid") || e.target.closest(".mark-unpaid")) {
            let card = e.target.closest(".fee-card");
            let feeId = card.getAttribute("data-id");
            let action = e.target.closest(".mark-paid") ? "paid" : "unpaid";

            fetch(`<?= base_url('markfees') ?>/${action}/${feeId}`, {
                headers: { "X-Requested-With": "XMLHttpRequest" }
            })
            .then(res => res.json())
            .then(data => {
                showAlert(data.message, data.status ? "success" : "error");
                if (data.status) {
                    if (action === "paid") {
                        card.querySelector(".badge").className = "badge bg-success";
                        card.querySelector(".badge").textContent = "Paid";
                        card.querySelector("p:nth-of-type(3)").textContent = "Paid Date: " + data.paid_date;
                        card.querySelector("div:last-child").innerHTML = `
                            <button class="btn btn-warning btn-sm mark-unpaid">
                                <i class="fas fa-times"></i> Mark Unpaid
                            </button>`;
                        card.dataset.status = "paid";
                    } else {
                        card.querySelector(".badge").className = "badge bg-danger";
                        card.querySelector(".badge").textContent = "Unpaid";
                        card.querySelector("p:nth-of-type(3)").textContent = "Paid Date: -";
                        card.querySelector("div:last-child").innerHTML = `
                            <button class="btn btn-success btn-sm mark-paid">
                                <i class="fas fa-check"></i> Mark Paid
                            </button>`;
                        card.dataset.status = "unpaid";
                    }
                }
            })
            .catch(err => console.error(err));
        }
    });

    // 🔎 Search
    searchInput.addEventListener("input", function() {
        let term = this.value.toLowerCase();
        document.querySelectorAll(".fee-card").forEach(card => {
            card.style.display = card.dataset.name.includes(term) ? "" : "none";
        });
    });

    // 🔹 Filter
    filterBtns.forEach(btn => {
        btn.addEventListener("click", function() {
            filterBtns.forEach(b => b.classList.remove("active", "btn-primary"));
            filterBtns.forEach(b => b.classList.add("btn-outline-" + (b.dataset.filter === "paid" ? "success" : b.dataset.filter === "unpaid" ? "danger" : "secondary")));
            
            this.classList.add("active", "btn-primary");
            this.classList.remove("btn-outline-success", "btn-outline-danger");

            let filter = this.dataset.filter;
            document.querySelectorAll(".fee-card").forEach(card => {
                if (filter === "all" || card.dataset.status === filter) {
                    card.style.display = "";
                } else {
                    card.style.display = "none";
                }
            });
        });
    });

    // 🔹 SweetAlert Alert
    function showAlert(message, type = "success") {
        Swal.fire({
            icon: type,
            title: type === "success" ? "Success" : "Error",
            text: message,
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            location.reload(); 
        });
    }

});
</script>

<?= $this->endSection() ?>
