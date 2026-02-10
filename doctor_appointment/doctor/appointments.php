<?php
include '../includes/config.php';


/* =========================
   1. Doctor Login Check
========================= */
if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

/* =========================
   2. Filters
========================= */
$filter_date   = isset($_GET['date']) ? $_GET['date'] : 'all';
$filter_status = isset($_GET['status']) ? $_GET['status'] : 'all';

/* =========================
   3. Appointments Query
========================= */
$sql = "SELECT 
            a.*,
            p.full_name AS patient_name,
            p.phone AS patient_phone
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        WHERE a.doctor_id = '$doctor_id'";

if ($filter_date != 'all') {
    $sql .= " AND a.appointment_date = '$filter_date'";
}

if ($filter_status != 'all') {
    $sql .= " AND a.status = '$filter_status'";
}

$sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointments</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Sidebar -->
<?php include 'sidebar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-10 p-4">

            <h2 class="mb-4">Appointments Management</h2>

            <!-- =========================
                 4. Filter Form
            ========================= -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control"
                                   value="<?php echo ($filter_date != 'all') ? $filter_date : ''; ?>">
                        </div>

                        <div class="col-md-4">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option value="all">All</option>
                                <option value="pending"   <?php if($filter_status=='pending') echo 'selected'; ?>>Pending</option>
                                <option value="confirmed" <?php if($filter_status=='confirmed') echo 'selected'; ?>>Confirmed</option>
                                <option value="cancelled" <?php if($filter_status=='cancelled') echo 'selected'; ?>>Cancelled</option>
                                <option value="completed" <?php if($filter_status=='completed') echo 'selected'; ?>>Completed</option>
                            </select>
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">Filter</button>
                            <a href="appointments.php" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- =========================
                 5. Appointments Table
            ========================= -->
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Patient</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($row['appointment_date'])); ?></td>
                                    <td><?php echo $row['appointment_time']; ?></td>
                                    <td><?php echo $row['patient_name']; ?></td>
                                    <td><?php echo $row['patient_phone']; ?></td>
                                    <td>
                                        <?php
                                        $color = 'secondary';
                                        if ($row['status'] == 'pending') $color = 'warning';
                                        if ($row['status'] == 'confirmed') $color = 'success';
                                        if ($row['status'] == 'cancelled') $color = 'danger';
                                        if ($row['status'] == 'completed') $color = 'info';
                                        ?>
                                        <span class="badge bg-<?php echo $color; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($row['status'] == 'pending'): ?>
                                            <button class="btn btn-sm btn-success confirm-appointment"
                                                    data-id="<?php echo $row['id']; ?>">
                                                Confirm
                                            </button>
                                        <?php endif; ?>

                                        <?php if($row['status'] != 'cancelled' && $row['status'] != 'completed'): ?>
                                            <button class="btn btn-sm btn-danger cancel-appointment"
                                                    data-id="<?php echo $row['id']; ?>"
                                                    data-patient="<?php echo $row['patient_name']; ?>">
                                                Cancel
                                            </button>
                                        <?php endif; ?>

                                        <?php if($row['status'] == 'confirmed'): ?>
                                            <button class="btn btn-sm btn-primary complete-appointment"
                                                    data-id="<?php echo $row['id']; ?>">
                                                Complete
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No appointments found</td>
                            </tr>
                        <?php endif; ?>

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- =========================
     6. JavaScript Actions
========================= -->
<script>
function sendAction(id, action, reason = '') {
    const formData = new FormData();
    formData.append('appointment_id', id);
    formData.append('action', action);
    formData.append('reason', reason);

    fetch('update_status.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.success) location.reload();
    });
}

document.querySelectorAll('.confirm-appointment').forEach(btn => {
    btn.onclick = () => sendAction(btn.dataset.id, 'confirm');
});

document.querySelectorAll('.complete-appointment').forEach(btn => {
    btn.onclick = () => sendAction(btn.dataset.id, 'complete');
});

document.querySelectorAll('.cancel-appointment').forEach(btn => {
    btn.onclick = () => {
        const reason = prompt("Cancel reason:");
        if (reason) sendAction(btn.dataset.id, 'cancel', reason);
    };
});
</script>

</body>
</html>
