<?php 
include 'db_connect.php'; 
include 'includes/header.php'; 

// Fetch basic stats
$total_patients = $conn->query("SELECT COUNT(*) as count FROM patients")->fetch_assoc()['count'];
?>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-muted mb-0">Total Patients</h6>
                <h2 class="fw-bold mb-0"><?php echo $total_patients; ?></h2>
            </div>
            <div class="display-4 text-primary opacity-50"><i class="fa-solid fa-users"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-muted mb-0">Active Cases</h6>
                <h2 class="fw-bold mb-0 text-success">Active</h2>
            </div>
            <div class="display-4 text-success opacity-50"><i class="fa-solid fa-notes-medical"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-muted mb-0">System Status</h6>
                <h2 class="fw-bold mb-0 text-info">Online</h2>
            </div>
            <div class="display-4 text-info opacity-50"><i class="fa-solid fa-server"></i></div>
        </div>
    </div>
</div>

<div class="glass-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold"><i class="fa-solid fa-list-ul me-2"></i>Patient Directory</h4>
        <a href="create.php" class="btn btn-medical"><i class="fa-solid fa-plus me-2"></i>Add New Patient</a>
    </div>

    <div class="mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="Search patients by name or email..." onkeyup="searchTable()">
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-medical align-middle" id="patientTable">
            <thead>
                <tr>
                    <th class="ps-3">ID</th>
                    <th>Patient Name</th>
                    <th>Contact Email</th>
                    <th>Age</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM patients ORDER BY id DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td class='ps-3 fw-bold text-secondary'>#" . str_pad($row['id'], 3, '0', STR_PAD_LEFT) . "</td>
                            <td>
                                <div class='d-flex align-items-center'>
                                    <div class='bg-light rounded-circle p-2 me-2 text-primary'><i class='fa-solid fa-user'></i></div>
                                    <span class='fw-bold'>" . $row['name'] . "</span>
                                </div>
                            </td>
                            <td>" . $row['email'] . "</td>
                            <td><span class='badge bg-info text-dark'>" . $row['age'] . " yrs</span></td>
                            <td class='text-center'>
                                <a href='edit.php?id=" . $row['id'] . "' class='btn btn-sm btn-outline-primary rounded-pill px-3 me-1'>
                                    <i class='fa-solid fa-pen'></i> Edit
                                </a>
                                <a href='delete.php?id=" . $row['id'] . "' class='btn btn-sm btn-outline-danger rounded-pill px-3' onclick='return confirm(\"Are you sure you want to remove this record?\")'>
                                    <i class='fa-solid fa-trash'></i> Delete
                                </a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center py-5 text-muted'>No patient records found. Start by adding one.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>