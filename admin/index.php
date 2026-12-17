<?php require '../config.php';
require_admin();
$pageTitle = 'Admin dashboard';
$counts = [];
foreach (["SELECT COUNT(*) FROM cars", "SELECT COUNT(*) FROM users WHERE role='customer'", "SELECT COUNT(*) FROM reservations WHERE status IN ('Pending','Confirmed','Picked Up')", "SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='Paid' AND DATE(payment_date)=CURDATE()"] as $i => $sql)
    $counts[] = $pdo->query($sql)->fetchColumn();
$recent = $pdo->query("SELECT r.*,u.name customer,c.brand,c.model,c.plate_id FROM reservations r JOIN users u ON u.id=r.user_id JOIN cars c ON c.id=r.car_id ORDER BY r.created_at DESC LIMIT 7")->fetchAll();
$pageTitle = 'Admin dashboard';
$assetPrefix = '../';
require '../includes/header.php'; ?>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">OPERATIONS CENTER</div>
        <h2>Admin dashboard</h2>
        <p class="muted">Manage fleet, bookings, customers, offices, and revenue.</p>
    </div><a class="btn" href="car-edit.php">+ Add vehicle</a>
</div>
<div class="stats">
    <div class="stat"><span>Total fleet</span><strong><?= $counts[0] ?></strong></div>
    <div class="stat"><span>Customers</span><strong><?= $counts[1] ?></strong></div>
    <div class="stat"><span>Open reservations</span><strong><?= $counts[2] ?></strong></div>
    <div class="stat"><span>Payments today</span><strong><?= money($counts[3]) ?></strong></div>
</div>
<div class="grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px"><a class="panel" href="cars.php">
        <h3>🚘 Fleet management</h3>
        <p class="muted">Add, edit, update status, and maintain cars.</p>
    </a><a class="panel" href="reservations.php">
        <h3>▣ Reservations</h3>
        <p class="muted">Confirm, pickup, return, cancel, and collect payment.</p>
    </a><a class="panel" href="reports.php">
        <h3>▤ Reports</h3>
        <p class="muted">Reservations, daily fleet status, customers, payments.</p>
    </a><a class="panel" href="offices.php">
        <h3>⌖ Rental offices</h3>
        <p class="muted">Manage locations and contact details.</p>
    </a><a class="panel" href="customers.php">
        <h3>♙ Customers</h3>
        <p class="muted">Review customer accounts and booking activity.</p>
    </a><a class="panel" href="maintenance.php">
        <h3>⚒ Maintenance</h3>
        <p class="muted">Track scheduled and ongoing vehicle maintenance.</p>
    </a></div>
<div class="panel">
    <h3>Recent reservations</h3>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Booking</th>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Dates</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody><?php foreach ($recent as $r): ?>
                    <tr>
                        <td><?= e($r['booking_code']) ?></td>
                        <td><?= e($r['customer']) ?></td>
                        <td><?= e($r['brand'] . ' ' . $r['model']) ?> <small class="muted"><?= e($r['plate_id']) ?></small></td>
                        <td><?= e($r['start_date']) ?> – <?= e($r['end_date']) ?></td>
                        <td><?= money($r['total_amount']) ?></td>
                        <td><span class="status <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                    </tr><?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div><?php require '../includes/footer.php'; ?>