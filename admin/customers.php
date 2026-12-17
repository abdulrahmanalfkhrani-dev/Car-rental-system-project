<?php require '../config.php';
require_admin();
$rows = $pdo->query("SELECT u.*,COUNT(r.id) bookings,COALESCE(SUM(r.total_amount),0) value FROM users u LEFT JOIN reservations r ON r.user_id=u.id WHERE u.role='customer' GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();
$pageTitle = 'Customers';
$assetPrefix = '../';
require '../includes/header.php'; ?>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">CUSTOMER DIRECTORY</div>
        <h2>Customers</h2>
    </div>
</div>
<div class="panel table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Contact</th>
                <th>License</th>
                <th>Joined</th>
                <th>Bookings</th>
                <th>Reservation value</th>
            </tr>
        </thead>
        <tbody><?php foreach ($rows as $r): ?>
                <tr>
                    <td><b><?= e($r['name']) ?></b></td>
                    <td><?= e($r['email']) ?><br><?= e($r['phone']) ?></td>
                    <td><?= e($r['license_no']) ?></td>
                    <td><?= e(date('M j, Y', strtotime($r['created_at']))) ?></td>
                    <td><?= $r['bookings'] ?></td>
                    <td><?= money($r['value']) ?></td>
                </tr><?php endforeach; ?>
        </tbody>
    </table>
</div><?php require '../includes/footer.php'; ?>