<?php
$page_title = 'Reports';
require_once '_header.php';

$db = getDB();

// ── CSV export ──────────────────────────────────────────────
if (isset($_GET['export'])) {
    $type = $_GET['export'];
    header('Content-Type: text/csv');
    header("Content-Disposition: attachment; filename={$type}_report_".date('Y-m-d').".csv");
    $out = fopen('php://output','w');

    if ($type === 'customers') {
        fputcsv($out, ['Customer ID','Name','Phone','Email','Package','Monthly Bill','Status','Connection Date']);
        $rows = $db->query("SELECT c.customer_code,c.name,c.phone,c.email,p.name,c.monthly_bill,c.status,c.connection_date FROM customers c LEFT JOIN packages p ON c.package_id=p.id");
        while ($r = $rows->fetch_row()) fputcsv($out, $r);
    } elseif ($type === 'payments') {
        fputcsv($out, ['Customer','Customer ID','Month','Amount','Due Date','Paid Date','Status']);
        $rows = $db->query("SELECT c.name,c.customer_code,b.bill_month,b.amount,b.due_date,b.paid_date,b.status FROM bills b JOIN customers c ON b.customer_id=c.id ORDER BY b.id DESC");
        while ($r = $rows->fetch_row()) fputcsv($out, $r);
    } elseif ($type === 'income') {
        fputcsv($out, ['Month','Total Income (৳)']);
        $rows = $db->query("SELECT bill_month, SUM(amount) FROM bills WHERE status='paid' GROUP BY bill_month ORDER BY MIN(id)");
        while ($r = $rows->fetch_row()) fputcsv($out, $r);
    }

    fclose($out);
    $db->close();
    exit();
}

// ── Stats ────────────────────────────────────────────────────
$total_customers  = $db->query("SELECT COUNT(*) c FROM customers")->fetch_assoc()['c'];
$active_customers = $db->query("SELECT COUNT(*) c FROM customers WHERE status='active'")->fetch_assoc()['c'];
$total_income     = $db->query("SELECT SUM(amount) s FROM bills WHERE status='paid'")->fetch_assoc()['s'] ?? 0;
$pending_amount   = $db->query("SELECT SUM(amount) s FROM bills WHERE status!='paid'")->fetch_assoc()['s'] ?? 0;

// Monthly income for chart
$months=[]; $income_data=[];
for ($i=5;$i>=0;$i--) {
    $lbl = date('M Y',strtotime("-$i months"));
    $m   = date('m',strtotime("-$i months"));
    $y   = date('Y',strtotime("-$i months"));
    $v   = $db->query("SELECT SUM(amount) s FROM bills WHERE status='paid' AND MONTH(paid_date)=$m AND YEAR(paid_date)=$y")->fetch_assoc()['s'] ?? 0;
    $months[] = $lbl; $income_data[] = (float)$v;
}

// Package stats
$pkg_rows = $db->query("SELECT p.name, COUNT(c.id) cnt, SUM(c.monthly_bill) rev FROM packages p LEFT JOIN customers c ON c.package_id=p.id AND c.status='active' GROUP BY p.id ORDER BY cnt DESC");

// Bill status summary
$paid_cnt    = $db->query("SELECT COUNT(*) c FROM bills WHERE status='paid'")->fetch_assoc()['c'];
$unpaid_cnt  = $db->query("SELECT COUNT(*) c FROM bills WHERE status='unpaid'")->fetch_assoc()['c'];
$overdue_cnt = $db->query("SELECT COUNT(*) c FROM bills WHERE status='overdue'")->fetch_assoc()['c'];
?>

<!-- STAT CARDS -->
<div class="row g-4 mb-4">
    <div class="col-6 col-md-3"><div class="stat-card">
        <div class="stat-icon" style="background:rgba(15,98,254,.15);color:var(--primary)"><i class="fas fa-users"></i></div>
        <div class="stat-value"><?= $total_customers ?></div>
        <div class="stat-label">Total Customers</div>
        <div class="stat-change up"><?= $active_customers ?> active</div>
    </div></div>
    <div class="col-6 col-md-3"><div class="stat-card">
        <div class="stat-icon" style="background:rgba(0,196,138,.15);color:var(--success)"><i class="fas fa-taka-sign"></i></div>
        <div class="stat-value">৳<?= number_format($total_income,0) ?></div>
        <div class="stat-label">Total Revenue</div>
    </div></div>
    <div class="col-6 col-md-3"><div class="stat-card">
        <div class="stat-icon" style="background:rgba(255,170,0,.15);color:var(--warning)"><i class="fas fa-clock"></i></div>
        <div class="stat-value">৳<?= number_format($pending_amount,0) ?></div>
        <div class="stat-label">Pending Amount</div>
    </div></div>
    <div class="col-6 col-md-3"><div class="stat-card">
        <div class="stat-icon" style="background:rgba(0,212,255,.15);color:var(--accent)"><i class="fas fa-file-invoice"></i></div>
        <div class="stat-value"><?= $paid_cnt + $unpaid_cnt + $overdue_cnt ?></div>
        <div class="stat-label">Total Bills</div>
    </div></div>
</div>

<!-- EXPORT BUTTONS -->
<div class="data-card p-4 mb-4">
    <h6 class="mb-3"><i class="fas fa-download me-2 text-accent"></i>Export Reports (CSV)</h6>
    <div class="d-flex gap-3 flex-wrap">
        <a href="reports.php?export=customers" class="btn btn-outline-light"><i class="fas fa-users me-2"></i>Customer Report</a>
        <a href="reports.php?export=payments"  class="btn btn-outline-light"><i class="fas fa-file-invoice-dollar me-2"></i>Payment Report</a>
        <a href="reports.php?export=income"    class="btn btn-outline-light"><i class="fas fa-chart-bar me-2"></i>Income Report</a>
    </div>
    <p style="font-size:.8rem;color:var(--text-dim);margin-top:10px"><i class="fas fa-info-circle me-1"></i>Files download as CSV — open in Excel or Google Sheets.</p>
</div>

<!-- CHARTS -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="data-card">
            <div class="data-card-header"><h6><i class="fas fa-chart-area me-2 text-accent"></i>Monthly Revenue (Last 6 Months)</h6></div>
            <div style="padding:20px"><div style="position:relative;height:260px"><canvas id="incomeChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="data-card">
            <div class="data-card-header"><h6><i class="fas fa-chart-pie me-2 text-accent"></i>Bill Status</h6></div>
            <div style="padding:20px"><div style="position:relative;height:260px"><canvas id="billChart"></canvas></div></div>
        </div>
    </div>
</div>

<!-- PACKAGE TABLE -->
<div class="data-card">
    <div class="data-card-header"><h6><i class="fas fa-cube me-2 text-accent"></i>Package Revenue Breakdown</h6></div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Package</th><th>Subscribers</th><th>Monthly Revenue</th></tr></thead>
            <tbody>
            <?php while ($p = $pkg_rows->fetch_assoc()): ?>
                <tr>
                    <td style="font-weight:600"><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= $p['cnt'] ?></td>
                    <td style="color:var(--success);font-weight:600">৳<?= number_format($p['rev'] ?? 0, 0) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Income Chart
new Chart(document.getElementById('incomeChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Revenue ৳',
            data: <?= json_encode($income_data) ?>,
            backgroundColor: 'rgba(15,98,254,0.7)',
            borderRadius: 8, borderSkipped: false
        }]
    },
    options: {
        responsive:true, maintainAspectRatio:false,
        plugins:{ legend:{ display:false } },
        scales: {
            y:{ grid:{ color:'rgba(255,255,255,0.05)' }, ticks:{ color:'#6a80a0', callback:v=>'৳'+v.toLocaleString() } },
            x:{ grid:{ display:false }, ticks:{ color:'#6a80a0' } }
        }
    }
});

// Bill Status Donut
new Chart(document.getElementById('billChart').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Paid','Unpaid','Overdue'],
        datasets: [{
            data: [<?= $paid_cnt ?>, <?= $unpaid_cnt ?>, <?= $overdue_cnt ?>],
            backgroundColor: ['#00c48a','#ffaa00','#ff4d6d'],
            borderWidth: 0, hoverOffset: 6
        }]
    },
    options: {
        responsive:true, maintainAspectRatio:false,
        plugins:{ legend:{ position:'bottom', labels:{ color:'#6a80a0', boxWidth:12, font:{size:11} } } }
    }
});
</script>

<?php $db->close(); require_once '_footer.php'; ?>
