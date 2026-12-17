<?php require 'config.php';
require_login();
if (isset($_POST['pay_id'])) {
    $rid = (int) $_POST['pay_id'];
    $s = $pdo->prepare("SELECT * FROM reservations WHERE id=? AND user_id=? AND status IN ('Pending','Confirmed')");
    $s->execute([$rid, current_user()['id']]);
    $r = $s->fetch();
    if ($r) {
        $paid = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM payments WHERE reservation_id=? AND status='Paid'");
        $paid->execute([$rid]);
        $balance = max(0, $r['total_amount'] - $paid->fetchColumn());
        if ($balance > 0) {
            $p = $pdo->prepare("INSERT INTO payments(reservation_id,amount,payment_method,reference_no) VALUES(?,?,'Online',?)");
            $p->execute([$rid, $balance, 'DEMO-' . strtoupper(bin2hex(random_bytes(3)))]);
            flash('Demo payment recorded successfully. No real money was charged.');
        } else
            flash('This booking is already paid.', 'warning');
    }
    redirect('my-bookings.php');
}
$s = $pdo->prepare("SELECT r.*,c.brand,c.model,c.plate_id,c.image_emoji,p.name pickup_name,ret.name return_name,COALESCE((SELECT SUM(amount) FROM payments WHERE reservation_id=r.id AND status='Paid'),0) paid FROM reservations r JOIN cars c ON c.id=r.car_id JOIN offices p ON p.id=r.pickup_office_id JOIN offices ret ON ret.id=r.return_office_id WHERE r.user_id=? ORDER BY r.created_at DESC");
$s->execute([current_user()['id']]);
$rows = $s->fetchAll();
$pageTitle = 'My bookings';
require 'includes/header.php'; ?>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">YOUR DRIVE</div>
        <h2>My bookings</h2>
        <p class="muted">Track reservations, payments, pickup, and returns.</p>
    </div><a class="btn" href="cars.php">+ Book a car</a>
</div><?php if (!$rows): ?>
    <div class="panel empty">You haven't made a reservation yet. <a href="cars.php" style="color:#315efb">Explore cars</a>.
    </div><?php else: ?>
    <div class="panel table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Booking</th>
                    <th>Vehicle</th>
                    <th>Dates</th>
                    <th>Locations</th>
                    <th>Total / Paid</th>
                    <th>Status</th>
                    <th>Payment</th>
                </tr>
            </thead>
            <tbody><?php foreach ($rows as $r): ?>
                    <tr>
                        <td><b><?= e($r['booking_code']) ?></b><br><small
                                class="muted"><?= date('M j, Y', strtotime($r['created_at'])) ?></small></td>
                        <td><?= e($r['brand'] . ' ' . $r['model']) ?><br><small class="muted"><?= e($r['plate_id']) ?></small></td>
                        <td><?= e($r['start_date']) ?><br><?= e($r['end_date']) ?> · <?= $r['days'] ?> days</td>
                        <td><?= e($r['pickup_name']) ?><br><small class="muted">Return: <?= e($r['return_name']) ?></small></td>
                        <td><?= money($r['total_amount']) ?><br><small class="muted">Paid <?= money($r['paid']) ?></small></td>
                        <td><span class="status <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                        <td><?php if ($r['status'] !== 'Cancelled' && $r['status'] !== 'Completed' && $r['paid'] < $r['total_amount']): ?>
                                <form method="post"><input type="hidden" name="pay_id" value="<?= $r['id'] ?>"><button
                                        class="btn small">Pay balance</button></form><?php else: ?><span
                                    class="muted">—</span><?php endif; ?>
                        </td>
                    </tr><?php endforeach; ?>
            </tbody>
        </table>
    </div><?php endif; ?>
<?php require 'includes/footer.php'; ?>