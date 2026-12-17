<?php require '../config.php';
require_admin();
$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');
$day = $_GET['day'] ?? date('Y-m-d');
$customer = (int) ($_GET['customer'] ?? 0);
$params = [$from, $to];
$s = $pdo->prepare("SELECT r.*,u.name customer,u.email,u.phone,c.brand,c.model,c.plate_id,po.name pickup,ro.name ret FROM reservations r JOIN users u ON u.id=r.user_id JOIN cars c ON c.id=r.car_id JOIN offices po ON po.id=r.pickup_office_id JOIN offices ro ON ro.id=r.return_office_id WHERE r.created_at>=? AND r.created_at<DATE_ADD(?,INTERVAL 1 DAY) ORDER BY r.created_at DESC");
$s->execute($params);
$reservations = $s->fetchAll();
$cs = $pdo->query("SELECT id,name,email FROM users WHERE role='customer' ORDER BY name")->fetchAll();
$custRows = [];
if ($customer) {
    $s = $pdo->prepare('SELECT r.*,c.brand,c.model,c.plate_id FROM reservations r JOIN cars c ON c.id=r.car_id JOIN users u ON u.id=r.user_id WHERE r.user_id=? ORDER BY r.created_at DESC');
    $s->execute([$customer]);
    $custRows = $s->fetchAll();
}
$s = $pdo->prepare("SELECT c.*,o.name office_name,CASE WHEN c.status='Maintenance' OR c.status='Out of Service' THEN c.status WHEN EXISTS(SELECT 1 FROM reservations r WHERE r.car_id=c.id AND r.status='Picked Up' AND ? BETWEEN r.start_date AND r.end_date) THEN 'Rented' WHEN EXISTS(SELECT 1 FROM reservations r WHERE r.car_id=c.id AND r.status IN ('Pending','Confirmed') AND ? BETWEEN r.start_date AND r.end_date) THEN 'Reserved' ELSE 'Available' END day_status FROM cars c JOIN offices o ON o.id=c.office_id ORDER BY o.city,c.brand");
$s->execute([$day, $day]);
$fleet = $s->fetchAll();
$s = $pdo->prepare("SELECT DATE(payment_date) day,SUM(amount) total,COUNT(*) count FROM payments WHERE status='Paid' AND DATE(payment_date) BETWEEN ? AND ? GROUP BY DATE(payment_date) ORDER BY day DESC");
$s->execute([$from, $to]);
$payments = $s->fetchAll();
$pageTitle = 'Reports';
$assetPrefix = '../';
require '../includes/header.php'; ?>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">BUSINESS INTELLIGENCE</div>
        <h2>Reports</h2>
        <p class="muted">Operational and financial reports for your rental business.</p>
    </div>
</div>
<div class="panel">
    <h3>1. Reservations within a period</h3>
    <form class="toolbar" method="get"><label>From <input type="date" name="from"
                value="<?= e($from) ?>"></label><label>To <input type="date" name="to" value="<?= e($to) ?>"></label><button
            class="btn small">Run report</button><button type="button" class="btn small secondary"
            onclick="window.print()">Print / PDF</button></form>
    <div class="table-wrap" style="margin-top:15px">
        <table class="table">
            <thead>
                <tr>
                    <th>Booking</th>
                    <th>Customer</th>
                    <th>Car / Plate</th>
                    <th>Dates</th>
                    <th>Offices</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody><?php foreach ($reservations as $r): ?>
                    <tr>
                        <td><?= e($r['booking_code']) ?></td>
                        <td><?= e($r['customer']) ?><br><small><?= e($r['email'] . ' · ' . $r['phone']) ?></small></td>
                        <td><?= e($r['brand'] . ' ' . $r['model']) ?><br><?= e($r['plate_id']) ?></td>
                        <td><?= e($r['start_date']) ?> – <?= e($r['end_date']) ?></td>
                        <td><?= e($r['pickup']) ?> → <?= e($r['ret']) ?></td>
                        <td><?= money($r['total_amount']) ?></td>
                        <td><?= e($r['status']) ?></td>
                    </tr><?php endforeach; ?>
            </tbody>
        </table><?php if (!$reservations): ?>
            <p class="muted">No reservations in this period.</p><?php endif; ?>
    </div>
</div>
<div class="panel">
    <h3>2. Fleet status on a specific day</h3>
    <form class="toolbar" method="get"><input type="hidden" name="from" value="<?= e($from) ?>"><input type="hidden"
            name="to" value="<?= e($to) ?>"><label>Date <input type="date" name="day" value="<?= e($day) ?>"></label><button
            class="btn small">View status</button></form>
    <div class="table-wrap" style="margin-top:15px">
        <table class="table">
            <thead>
                <tr>
                    <th>Vehicle</th>
                    <th>Plate</th>
                    <th>Office</th>
                    <th>System status</th>
                    <th>Status on selected day</th>
                </tr>
            </thead>
            <tbody><?php foreach ($fleet as $c): ?>
                    <tr>
                        <td><?= e($c['brand'] . ' ' . $c['model']) ?></td>
                        <td><?= e($c['plate_id']) ?></td>
                        <td><?= e($c['office_name']) ?></td>
                        <td><?= e($c['status']) ?></td>
                        <td><span class="status <?= e($c['day_status']) ?>"><?= e($c['day_status']) ?></span></td>
                    </tr><?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="panel">
    <h3>3. Reservations by customer</h3>
    <form class="toolbar" method="get"><input type="hidden" name="from" value="<?= e($from) ?>"><input type="hidden"
            name="to" value="<?= e($to) ?>"><select name="customer">
            <option value="">Choose customer</option><?php foreach ($cs as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $customer === $c['id'] ? 'selected' : '' ?>><?= e($c['name'] . ' · ' . $c['email']) ?>
                </option><?php endforeach; ?>
        </select><button class="btn small">View customer history</button></form><?php if ($customer): ?>
        <div class="table-wrap" style="margin-top:15px">
            <table class="table">
                <thead>
                    <tr>
                        <th>Booking</th>
                        <th>Car model</th>
                        <th>Plate ID</th>
                        <th>Dates</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($custRows as $r): ?>
                        <tr>
                            <td><?= e($r['booking_code']) ?></td>
                            <td><?= e($r['brand'] . ' ' . $r['model']) ?></td>
                            <td><?= e($r['plate_id']) ?></td>
                            <td><?= e($r['start_date']) ?> – <?= e($r['end_date']) ?></td>
                            <td><?= money($r['total_amount']) ?></td>
                            <td><?= e($r['status']) ?></td>
                        </tr><?php endforeach; ?>
                </tbody>
            </table>
        </div><?php endif; ?>
</div>
<div class="panel">
    <h3>4. Daily payments within a period</h3>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Payment date</th>
                    <th>Transactions</th>
                    <th>Total collected</th>
                </tr>
            </thead>
            <tbody><?php foreach ($payments as $p): ?>
                    <tr>
                        <td><?= e($p['day']) ?></td>
                        <td><?= $p['count'] ?></td>
                        <td><b><?= money($p['total']) ?></b></td>
                    </tr><?php endforeach; ?>
            </tbody>
        </table><?php if (!$payments): ?>
            <p class="muted">No payments in this period.</p><?php endif; ?>
    </div>
</div><?php require '../includes/footer.php'; ?>