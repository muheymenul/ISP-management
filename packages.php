<?php
$page_title = 'Packages';
require_once '_header.php';

$db = getDB();

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->query("UPDATE packages SET status='inactive' WHERE id=$id");
    header("Location: packages.php?success=" . urlencode("Package deactivated."));
    exit();
}

// Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $speed = trim($_POST['speed'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'active';

    if ($id > 0) {
        $stmt = $db->prepare("UPDATE packages SET name=?, speed=?, price=?, description=?, status=? WHERE id=?");
        $stmt->bind_param("ssdssi", $name, $speed, $price, $description, $status, $id);
        $stmt->execute();
        header("Location: packages.php?success=" . urlencode("Package updated."));
    } else {
        $stmt = $db->prepare("INSERT INTO packages (name, speed, price, description, status) VALUES (?,?,?,?,?)");
        $stmt->bind_param("ssdss", $name, $speed, $price, $description, $status);
        $stmt->execute();
        header("Location: packages.php?success=" . urlencode("Package added."));
    }
    exit();
}

$packages = $db->query("SELECT p.*, (SELECT COUNT(*) FROM customers c WHERE c.package_id=p.id) as subscriber_count FROM packages p ORDER BY p.price ASC");
?>

<div class="d-flex justify-content-end mb-4">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus me-2"></i>Add Package
    </button>
</div>

<!-- Package Cards -->
<div class="row g-4 mb-4">
<?php 
$pkgs = [];
$packages->data_seek(0);
while($p = $packages->fetch_assoc()): $pkgs[] = $p;
?>
<div class="col-md-4 col-lg-3">
    <div class="data-card p-4" style="border-color:<?= $p['status']==='active' ? 'var(--border)' : 'rgba(255,77,109,.2)' ?>">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <span class="badge-status badge-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span>
            <div style="background:rgba(0,212,255,.1);color:var(--accent);border:1px solid rgba(0,212,255,.2);border-radius:6px;padding:3px 10px;font-size:.8rem;font-weight:600"><?= htmlspecialchars($p['speed']) ?></div>
        </div>
        <div style="font-family:'Syne',sans-serif;font-size:1.15rem;font-weight:700;margin-bottom:5px"><?= htmlspecialchars($p['name']) ?></div>
        <div style="font-size:1.7rem;font-weight:800;color:white">৳<?= number_format($p['price'],0) ?><span style="font-size:.85rem;font-weight:400;color:var(--text-dim)">/mo</span></div>
        <p style="color:var(--text-dim);font-size:.85rem;margin:10px 0"><?= htmlspecialchars($p['description']) ?></p>
        <div style="color:var(--accent);font-size:.85rem;margin-bottom:15px"><i class="fas fa-users me-1"></i><?= $p['subscriber_count'] ?> subscribers</div>
        <div class="d-flex gap-2">
            <button class="btn btn-sm flex-fill" style="background:rgba(15,98,254,.1);color:var(--primary);border:1px solid rgba(15,98,254,.2)"
                onclick="editPackage(<?= htmlspecialchars(json_encode($p)) ?>)"><i class="fas fa-edit me-1"></i>Edit</button>
            <a href="packages.php?delete=<?= $p['id'] ?>" class="btn btn-sm" style="background:rgba(255,77,109,.1);color:var(--danger);border:1px solid rgba(255,77,109,.2)"
                onclick="return confirm('Deactivate this package?')"><i class="fas fa-ban"></i></a>
        </div>
    </div>
</div>
<?php endwhile; ?>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-cube me-2"></i>Add New Package</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="id" value="0">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6"><label>Package Name *</label><input type="text" name="name" class="form-control" placeholder="e.g. Premium" required></div>
                        <div class="col-6"><label>Speed *</label><input type="text" name="speed" class="form-control" placeholder="e.g. 100 Mbps" required></div>
                        <div class="col-6"><label>Price (৳/month) *</label><input type="number" name="price" class="form-control" step="0.01" required></div>
                        <div class="col-6"><label>Status</label>
                            <select name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-12"><label>Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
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
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Package</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="id" id="ep_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6"><label>Package Name</label><input type="text" name="name" id="ep_name" class="form-control" required></div>
                        <div class="col-6"><label>Speed</label><input type="text" name="speed" id="ep_speed" class="form-control" required></div>
                        <div class="col-6"><label>Price (৳/month)</label><input type="number" name="price" id="ep_price" class="form-control" step="0.01" required></div>
                        <div class="col-6"><label>Status</label>
                            <select name="status" id="ep_status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-12"><label>Description</label><textarea name="description" id="ep_desc" class="form-control" rows="3"></textarea></div>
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
function editPackage(p) {
    document.getElementById('ep_id').value = p.id;
    document.getElementById('ep_name').value = p.name;
    document.getElementById('ep_speed').value = p.speed;
    document.getElementById('ep_price').value = p.price;
    document.getElementById('ep_status').value = p.status;
    document.getElementById('ep_desc').value = p.description;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php $db->close(); require_once '_footer.php'; ?>
