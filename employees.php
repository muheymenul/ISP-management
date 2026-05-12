<?php
$page_title = 'Employees';
require_once '_header.php';

$db = getDB();

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->query("DELETE FROM employees WHERE id=$id");
    header("Location: employees.php?success=" . urlencode("Employee removed."));
    exit();
}

// Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = (int)($_POST['id'] ?? 0);
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $role     = trim($_POST['role'] ?? '');
    $salary   = (float)($_POST['salary'] ?? 0);
    $join     = $_POST['join_date'] ?? date('Y-m-d');
    $status   = $_POST['status'] ?? 'active';

    if ($id > 0) {
        $s = $db->prepare("UPDATE employees SET name=?,email=?,phone=?,role=?,salary=?,join_date=?,status=? WHERE id=?");
        $s->bind_param("ssssdssi", $name,$email,$phone,$role,$salary,$join,$status,$id);
        $s->execute();
        header("Location: employees.php?success=" . urlencode("Employee updated."));
    } else {
        $s = $db->prepare("INSERT INTO employees (name,email,phone,role,salary,join_date,status) VALUES (?,?,?,?,?,?,?)");
        $s->bind_param("ssssdss", $name,$email,$phone,$role,$salary,$join,$status);
        $s->execute();
        header("Location: employees.php?success=" . urlencode("Employee added."));
    }
    exit();
}

$employees  = $db->query("SELECT * FROM employees ORDER BY id DESC");
$total_sal  = $db->query("SELECT SUM(salary) s FROM employees WHERE status='active'")->fetch_assoc()['s'] ?? 0;
$total_emp  = $db->query("SELECT COUNT(*) c FROM employees WHERE status='active'")->fetch_assoc()['c'];
?>

<!-- TOP STATS -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(15,98,254,.15);color:var(--primary)"><i class="fas fa-users"></i></div>
            <div class="stat-value"><?= $total_emp ?></div>
            <div class="stat-label">Active Employees</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(0,196,138,.15);color:var(--success)"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stat-value">৳<?= number_format($total_sal,0) ?></div>
            <div class="stat-label">Monthly Salary Bill</div>
        </div>
    </div>
    <div class="col-md-6 d-flex align-items-center">
        <button class="btn btn-primary ms-auto" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-user-plus me-2"></i>Add Employee
        </button>
    </div>
</div>

<!-- TABLE -->
<div class="data-card">
    <div class="data-card-header">
        <h6><i class="fas fa-user-tie me-2 text-accent"></i>Employee List</h6>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>#</th><th>Name</th><th>Role</th><th>Phone</th><th>Salary</th><th>Join Date</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php $i=1; while ($e = $employees->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td>
                        <div style="font-weight:600"><?= htmlspecialchars($e['name']) ?></div>
                        <div style="font-size:.78rem;color:var(--text-dim)"><?= htmlspecialchars($e['email']) ?></div>
                    </td>
                    <td>
                        <span style="background:rgba(15,98,254,.1);color:var(--primary);border:1px solid rgba(15,98,254,.2);border-radius:6px;padding:3px 10px;font-size:.78rem;font-weight:600">
                            <?= htmlspecialchars($e['role']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($e['phone']) ?></td>
                    <td style="color:var(--success);font-weight:600">৳<?= number_format($e['salary'],0) ?></td>
                    <td><?= $e['join_date'] ?></td>
                    <td><span class="badge-status badge-<?= $e['status'] ?>"><?= ucfirst($e['status']) ?></span></td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm" style="background:rgba(15,98,254,.1);color:var(--primary);border:1px solid rgba(15,98,254,.2)"
                                onclick="editEmp(<?= htmlspecialchars(json_encode($e)) ?>)"><i class="fas fa-edit"></i></button>
                            <a href="employees.php?delete=<?= $e['id'] ?>" class="btn btn-sm" style="background:rgba(255,77,109,.1);color:var(--danger);border:1px solid rgba(255,77,109,.2)"
                                onclick="return confirm('Remove employee?')"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Add Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="id" value="0">
                <div class="modal-body row g-3">
                    <div class="col-6"><label>Full Name *</label><input type="text" name="name" class="form-control" required></div>
                    <div class="col-6"><label>Email *</label><input type="email" name="email" class="form-control" required></div>
                    <div class="col-6"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
                    <div class="col-6">
                        <label>Role *</label>
                        <select name="role" class="form-select" required>
                            <option value="Senior Technician">Senior Technician</option>
                            <option value="Field Technician">Field Technician</option>
                            <option value="Network Engineer">Network Engineer</option>
                            <option value="Customer Support">Customer Support</option>
                            <option value="Billing Manager">Billing Manager</option>
                            <option value="IT Support">IT Support</option>
                            <option value="Manager">Manager</option>
                        </select>
                    </div>
                    <div class="col-6"><label>Salary (৳)</label><input type="number" name="salary" class="form-control" step="0.01"></div>
                    <div class="col-6"><label>Join Date</label><input type="date" name="join_date" class="form-control" value="<?= date('Y-m-d') ?>"></div>
                    <div class="col-6">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="id" id="ee_id">
                <div class="modal-body row g-3">
                    <div class="col-6"><label>Full Name</label><input type="text" name="name" id="ee_name" class="form-control" required></div>
                    <div class="col-6"><label>Email</label><input type="email" name="email" id="ee_email" class="form-control" required></div>
                    <div class="col-6"><label>Phone</label><input type="text" name="phone" id="ee_phone" class="form-control"></div>
                    <div class="col-6">
                        <label>Role</label>
                        <select name="role" id="ee_role" class="form-select">
                            <option value="Senior Technician">Senior Technician</option>
                            <option value="Field Technician">Field Technician</option>
                            <option value="Network Engineer">Network Engineer</option>
                            <option value="Customer Support">Customer Support</option>
                            <option value="Billing Manager">Billing Manager</option>
                            <option value="IT Support">IT Support</option>
                            <option value="Manager">Manager</option>
                        </select>
                    </div>
                    <div class="col-6"><label>Salary (৳)</label><input type="number" name="salary" id="ee_salary" class="form-control" step="0.01"></div>
                    <div class="col-6"><label>Join Date</label><input type="date" name="join_date" id="ee_join" class="form-control"></div>
                    <div class="col-6">
                        <label>Status</label>
                        <select name="status" id="ee_status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editEmp(e) {
    document.getElementById('ee_id').value     = e.id;
    document.getElementById('ee_name').value   = e.name;
    document.getElementById('ee_email').value  = e.email;
    document.getElementById('ee_phone').value  = e.phone;
    document.getElementById('ee_role').value   = e.role;
    document.getElementById('ee_salary').value = e.salary;
    document.getElementById('ee_join').value   = e.join_date;
    document.getElementById('ee_status').value = e.status;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php $db->close(); require_once '_footer.php'; ?>
