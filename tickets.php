<?php
$page_title = 'My Tickets';
require_once '_header.php';

$db  = getDB();
$cid = (int)($customer['id'] ?? 0);

// Submit new ticket
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($subject && $message) {
        $stmt = $db->prepare("INSERT INTO tickets (customer_id, subject, message) VALUES (?,?,?)");
        $stmt->bind_param("iss", $cid, $subject, $message);
        $stmt->execute();
        header("Location: tickets.php?success=" . urlencode("Ticket submitted! Admin will reply soon."));
        exit();
    }
}

$tickets = $db->query("SELECT * FROM tickets WHERE customer_id=$cid ORDER BY id DESC");
?>

<!-- Submit Ticket Box -->
<div class="data-card p-4 mb-4" id="new">
    <h6 class="mb-4"><i class="fas fa-plus-circle me-2 text-accent"></i>Submit New Ticket</h6>
    <form method="POST">
        <div class="row g-3">
            <div class="col-12">
                <label>Subject *</label>
                <input type="text" name="subject" class="form-control" placeholder="Brief description of the issue" required>
            </div>
            <div class="col-12">
                <label>Message *</label>
                <textarea name="message" class="form-control" rows="4" placeholder="Describe your problem in detail..." required></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-2"></i>Submit Ticket</button>
            </div>
        </div>
    </form>
</div>

<!-- Ticket List -->
<h6 class="mb-3" style="font-family:'Syne',sans-serif"><i class="fas fa-list me-2 text-accent"></i>My Previous Tickets</h6>
<div class="row g-3">
<?php while ($t = $tickets->fetch_assoc()): ?>
<div class="col-12">
    <div class="data-card p-0" style="border-left:3px solid <?= $t['status']==='pending'?'var(--warning)':($t['status']==='in_progress'?'var(--accent)':'var(--success)') ?>">
        <div style="padding:18px 22px">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <span style="color:var(--accent);font-size:.78rem;font-weight:600">#TKT-<?= str_pad($t['id'],4,'0',STR_PAD_LEFT) ?></span>
                    <h6 class="mb-1 mt-1"><?= htmlspecialchars($t['subject']) ?></h6>
                    <span style="font-size:.8rem;color:var(--text-dim)"><i class="fas fa-calendar me-1"></i><?= date('d M Y', strtotime($t['created_at'])) ?></span>
                </div>
                <span class="badge-status badge-<?= $t['status'] ?>"><?= ucwords(str_replace('_',' ',$t['status'])) ?></span>
            </div>

            <div style="background:rgba(255,255,255,.03);border-radius:8px;padding:11px;margin-top:12px;font-size:.87rem;color:var(--text-dim)">
                <i class="fas fa-comment me-2" style="color:var(--primary)"></i><?= nl2br(htmlspecialchars($t['message'])) ?>
            </div>

            <?php if ($t['admin_reply']): ?>
            <div style="background:rgba(0,196,138,.06);border:1px solid rgba(0,196,138,.2);border-radius:8px;padding:11px;margin-top:10px;font-size:.87rem">
                <span style="color:var(--success);font-weight:600"><i class="fas fa-headset me-2"></i>Support Reply:</span>
                <div style="color:var(--text-dim);margin-top:5px"><?= nl2br(htmlspecialchars($t['admin_reply'])) ?></div>
            </div>
            <?php else: ?>
            <div style="font-size:.78rem;color:var(--text-dim);margin-top:10px;padding:8px;background:rgba(255,255,255,.02);border-radius:6px">
                <i class="fas fa-clock me-1"></i>Waiting for admin response...
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endwhile; ?>
</div>

<?php $db->close(); require_once '_footer.php'; ?>
