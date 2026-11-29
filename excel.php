<?php
include 'db.php';

$message = '';
$alertType = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id   = (int) $_POST['employee_id'];
    $employee_name = trim($_POST['employee_name']);
    $department    = trim($_POST['department']);
    $designation   = trim($_POST['designation']);
    $salary        = (float) $_POST['salary'];
    $joining_date  = trim($_POST['joining_date']);
    $email         = trim($_POST['email']);

    $sql = $conn->prepare(
        "INSERT INTO emp (employee_id, employee_name, department, designation, salary, joining_date, email) VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $sql->bind_param(
        "isssdss",
        $employee_id,
        $employee_name,
        $department,
        $designation,
        $salary,
        $joining_date,
        $email
    );

    if ($sql->execute()) {
        $message = 'Employee record inserted successfully.';
        $alertType = 'success';
    } else {
        $message = 'Error inserting record: ' . htmlspecialchars($sql->error);
        $alertType = 'danger';
    }
    $sql->close();
}

$employees = [];
$result = $conn->query(
    "SELECT employee_id, employee_name, department, designation, salary, joining_date, email FROM emp ORDER BY employee_id ASC"
);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <title>Employee Excel Manager</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous"
    />
</head>
<body class="bg-light">
    <header class="bg-dark text-white py-3 mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Employee Details</h3>
            <a href="export.php" class="btn btn-success">Export to Excel (CSV)</a>
        </div>
    </header>

    <main class="container pb-5">
        <?php if ($message !== ''): ?>
            <div class="alert alert-<?= $alertType ?> alert-dismissible fade show" role="alert">
                <?= $message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Add Employee Record</div>
            <div class="card-body">
                <form action="" method="POST" class="row g-3">
                    <div class="col-md-4">
                        <label for="employee_id" class="form-label">Employee ID</label>
                        <input type="number" class="form-control" name="employee_id" id="employee_id" required />
                    </div>

                    <div class="col-md-8">
                        <label for="employee_name" class="form-label">Employee Name</label>
                        <input type="text" class="form-control" name="employee_name" id="employee_name" required />
                    </div>

                    <div class="col-md-6">
                        <label for="department" class="form-label">Department</label>
                        <input type="text" class="form-control" name="department" id="department" required />
                    </div>

                    <div class="col-md-6">
                        <label for="designation" class="form-label">Designation</label>
                        <input type="text" class="form-control" name="designation" id="designation" required />
                    </div>

                    <div class="col-md-4">
                        <label for="salary" class="form-label">Salary</label>
                        <input type="number" step="0.01" class="form-control" name="salary" id="salary" required />
                    </div>

                    <div class="col-md-4">
                        <label for="joining_date" class="form-label">Joining Date</label>
                        <input type="date" class="form-control" name="joining_date" id="joining_date" required />
                    </div>

                    <div class="col-md-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email" required />
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Save Employee</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Saved Records (Excel Preview)</span>
                <a href="export.php" class="btn btn-sm btn-outline-success">Export to Excel</a>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Employee ID</th>
                            <th>Employee Name</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Salary</th>
                            <th>Joining Date</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($employees)): ?>
                            <?php foreach ($employees as $emp): ?>
                                <tr>
                                    <td><?= htmlspecialchars($emp['employee_id']) ?></td>
                                    <td><?= htmlspecialchars($emp['employee_name']) ?></td>
                                    <td><?= htmlspecialchars($emp['department']) ?></td>
                                    <td><?= htmlspecialchars($emp['designation']) ?></td>
                                    <td><?= number_format((float) $emp['salary'], 2) ?></td>
                                    <td><?= htmlspecialchars($emp['joining_date']) ?></td>
                                    <td><?= htmlspecialchars($emp['email']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">No employee records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"
    ></script>
</body>
</html>