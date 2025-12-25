<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="glass-card p-5 mt-3">
            <div class="text-center mb-4">
                <div class="logo-icon mx-auto mb-3" style="width: 50px; height: 50px; font-size: 1.5rem;">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <h3 class="fw-bold">Admit New Patient</h3>
                <p class="text-muted">Enter patient details below to create a secure medical record.</p>
            </div>

            <form action="insert.php" method="POST" onsubmit="return validateForm()">
                <div class="mb-4">
                    <label class="form-label text-secondary fw-bold small">FULL NAME</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-user text-muted"></i></span>
                        <input type="text" name="name" id="name" class="form-control bg-light border-0" placeholder="e.g. John Doe" required>
                    </div>
                    <small class="text-danger fw-bold" id="nameError"></small>
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary fw-bold small">EMAIL ADDRESS</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control bg-light border-0" placeholder="e.g. john@example.com" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary fw-bold small">PATIENT AGE</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-cake-candles text-muted"></i></span>
                        <input type="number" name="age" id="age" class="form-control bg-light border-0" placeholder="Age (1-120)" required>
                    </div>
                    <small class="text-danger fw-bold" id="ageError"></small>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-medical py-3">
                        <i class="fa-solid fa-save me-2"></i> Save Patient Record
                    </button>
                    <a href="index.php" class="btn btn-light text-muted py-2">Cancel Operation</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>