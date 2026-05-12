<?php
$page_title = 'Customers';
require_once '_header.php';

$db = getDB();
$message = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->query("DELETE FROM customers WHERE id=$id");
    $db->query("DELETE FROM users WHERE id=(SELECT user_id FROM customers WHERE id=$id)");
    header("Location: customers.php?success=" . urlencode("Customer deleted successfully."));
    exit();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $nid = trim($_POST['nid'] ?? '');
    $package_id = (int)($_POST['package_id'] ?? 0);
    $status = $_POST['status'] ?? 'active';

    // Get package price
    $pkg = $db->prepare("SELECT price FROM packages WHERE id=?");
    $pkg->bind_param("i", $package_id);
    $pkg->execute();
    $monthly_bill = $pkg->get_result()->fetch_assoc()['price'] ?? 0;

    if ($id > 0) {
        // UPDATE
        $stmt = $db->prepare("UPDATE customers SET name=?, phone=?, email=?, address=?, nid=?, package_id=?, monthly_bill=?, status=? WHERE id=?");
        $stmt->bind_param("ssssssdsi", $name, $phone, $email, $address, $nid, $package_id, $monthly_bill, $status, $id);
        $stmt->execute();
        header("Location: customers.php?success=" . urlencode("Customer updated successfully."));
    } else {
        // INSERT - need to create user too
        $hashed = password_hash('password123', PASSWORD_DEFAULT);
        $u = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?,?,'$hashed','customer')");
        $u->bind_param("ss", $name, $email);
        $u->execute();
        $user_id = $db->insert_id;
        $code = 'ISP-' . (1000 + $user_id);
        $c = $db->prepare("INSERT INTO customers (user_id, customer_code, name, phone, email, address, nid, package_id, monthly_bill, connection_date, status) VALUES (?,?,?,?,?,?,?,?,?,CURDATE(),?)");
        $c->bind_param("isssssssds", $user_id, $code, $name, $phone, $email, $address, $nid, $package_id, $monthly_bill, $status);
        $c->execute();
        header("Location: customers.php?success=" . urlencode("Customer added successfully. Default password: password123"));
    }
    exit();
}

// Filters
$search = trim($_GET['search'] ?? '');
$filter_status = $_GET['filter_status'] ?? '';
$where = "WHERE 1=1";
$params = [];
if ($search) { $s = "%$search%"; $where .= " AND (c.name LIKE '$s' OR c.email LIKE '$s' OR c.phone LIKE '$s' OR c.customer_code LIKE '$s')"; }
if ($filter_status) { $where .= " AND c.status='$filter_status'"; }

$customers = $db->query("SELECT c.*, p.name as pkg_name, p.speed FROM customers c LEFT JOIN packages p ON c.package_id=p.id $where ORDER BY c.id DESC");
$packages = $db->query("SELECT id, name, speed FROM packages WHERE status='active'");
$pkg_list = [];
while($p = $packages->fetch_assoc()) $pkg_list[] = $p;
?>

<!-- TOOLBAR -->
<div class="d-flex flex-wrap gap-3 align-items-center justify-content-between mb-4">
    <div class="d-flex gap-3 flex-wrap align-items-center">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control" placeholder="Search customers..." value="<?= htmlspecialchars($search) ?>" style="width:220px">
            </div>
            <select name="filter_status" class="form-select" style="width:140px">
                <option value="">All Status</option>
                <option value="active" <?= $filter_status==='active'?'selected':'' ?>>Active</option>
                <option value="inactive" <?= $filter_status==='inactive'?'selected':'' ?>>Inactive</option>
                <option value="suspended" <?= $filter_status==='suspended'?'selected':'' ?>>Suspended</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <?php if($search || $filter_status): ?>
                <a href="customers.php" class="btn btn-outline-light">Clear</a>
            <?php endif; ?>
        </form>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus me-2"></i>Add Customer
    </button>
</div>

<!-- TABLE -->
<div class="data-card">
    <div class="data-card-header">
        <h6><i class="fas fa-users me-2 text-accent"></i>Customer List</h6>
        <span class="text-dim" style="font-size:.85rem"><?= $customers->num_rows ?> customers found</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Package</th>
                    <th>Monthly Bill</th>
                    <th>Connection Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($c = $customers->fetch_assoc()): ?>
                <tr>
                    <td><span style="color:var(--accent);font-weight:600"><?= $c['customer_code'] ?></span></td>
                    <td>
                        <div style="font-weight:600"><?= htmlspecialchars($c['name']) ?></div>
                        <div style="font-size:.78rem;color:var(--text-dim)"><?= htmlspecialchars($c['email']) ?></div>
                    </td>
                    <td><?= htmlspecialchars($c['phone']) ?></td>
                    <td>
                        <div><?= htmlspecialchars($c['pkg_name'] ?? 'N/A') ?></div>
                        <div style="font-size:.78rem;color:var(--accent)"><?= $c['speed'] ?? '' ?></div>
                    </td>
                    <td style="color:var(--success);font-weight:600">৳<?= number_format($c['monthly_bill'], 0) ?></td>
                    <td><?= $c['connection_date'] ?></td>
                    <td>
                        <span class="badge-status badge-<?= $c['status'] ?>">
                            <?= ucfirst($c['status']) ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="customer_view.php?id=<?= $c['id'] ?>" class="btn btn-sm" style="background:rgba(0,212,255,.1);color:var(--accent);border:1px solid rgba(0,212,255,.2)" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn btn-sm" style="background:rgba(15,98,254,.1);color:var(--primary);border:1px solid rgba(15,98,254,.2)" 
                                onclick="editCustomer(<?= htmlspecialchars(json_encode($c)) ?>)" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="customers.php?delete=<?= $c['id'] ?>" class="btn btn-sm" style="background:rgba(255,77,109,.1);color:var(--danger);border:1px solid rgba(255,77,109,.2)"
                                onclick="return confirm('Delete this customer?')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Add New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="id" value="0">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label>Full Name *</label><input type="text" name="name" class="form-control" required></div>
                        <div class="col-md-6"><label>Phone *</label><input type="text" name="phone" class="form-control" required></div>
                        <div class="col-md-6"><label>Email *</label><input type="email" name="email" class="form-control" required></div>
                        <div class="col-md-6"><label>NID Number *</label><input type="text" name="nid" class="form-control" required></div>
                        <div class="col-12"><label>Address *</label><textarea name="address" class="form-control" rows="2" required></textarea></div>
                        <div class="col-md-6">
                            <label>Package *</label>
                            <select name="package_id" class="form-select" required>
                                <option value="">Select Package</option>
                                <?php foreach($pkg_list as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (<?= $p['speed'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <div style="background:rgba(0,212,255,.05);border:1px solid rgba(0,212,255,.2);border-radius:10px;padding:12px;font-size:.85rem;color:#7a90b0">
                                <i class="fas fa-info-circle me-2" style="color:var(--accent)"></i>
                                Default password will be set to <strong style="color:var(--accent)">password123</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label>Full Name</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
                        <div class="col-md-6"><label>Phone</label><input type="text" name="phone" id="edit_phone" class="form-control" required></div>
                        <div class="col-md-6"><label>Email</label><input type="email" name="email" id="edit_email" class="form-control" required></div>
                        <div class="col-md-6"><label>NID Number</label><input type="text" name="nid" id="edit_nid" class="form-control" required></div>
                        <div class="col-12"><label>Address</label><textarea name="address" id="edit_address" class="form-control" rows="2" required></textarea></div>
                        <div class="col-md-6">
                            <label>Package</label>
                            <select name="package_id" id="edit_package_id" class="form-select" required>
                                <?php foreach($pkg_list as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (<?= $p['speed'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Status</label>
                            <select name="status" id="edit_status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCustomer(c) {
    document.getElementById('edit_id').value = c.id;
    document.getElementById('edit_name').value = c.name;
    document.getElementById('edit_phone').value = c.phone;
    document.getElementById('edit_email').value = c.email;
    document.getElementById('edit_nid').value = c.nid;
    document.getElementById('edit_address').value = c.address;
    document.getElementById('edit_package_id').value = c.package_id;
    document.getElementById('edit_status').value = c.status;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php $db->close(); require_once '_footer.php'; ?>
