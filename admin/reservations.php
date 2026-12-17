<?php require '../config.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $status = $_POST['status'] ?? '';
    $allowed = ['Pending', 'Confirmed', 'Picked Up', 'Completed', 'Cancelled'];
    if (in_array($status, $allowed, true)) {
        $pdo->beginTransaction();
        try {
            $s = $pdo->prepare('SELECT car_id,status FROM reservations WHERE id=? FOR UPDATE');
            $s->execute([$id]);
            $r = $s->fetch();
            if ($r) {
                $pdo->prepare('UPDATE reservations SET status=? WHERE id=?')->execute([$status, $id]);
                if ($status === 'Picked Up')
                    $pdo->prepare("UPDATE cars SET status='Rented' WHERE id=?")->execute([$r['car_id']]);
                elseif (in_array($status, ['Completed', 'Cancelled'], true))
                    $pdo->prepare("UPDATE cars SET status='Active' WHERE id=? AND status='Rented'")->execute([$r['car_id']]);
            }
            if (isset($_POST['payment_amount']) && (float) $_POST['payment_amount'] > 0) {
                $pdo->prepare('INSERT INTO payments(reservation_id,amount,payment_method,reference_no) VALUES(?,?,?,?)')->execute([$id, (float) $_POST['payment_amount'], $_POST['payment_method'], 'ADMIN-' . strtoupper(bin2hex(random_bytes(3)))]);
            }
            $pdo->commit();
            flash('Reservation updated.');
        } catch (Throwable $e) {
            $pdo->rollBack();
            flash('Could not update reservation.', 'error');
        }
    }
    redirect('reservations.php');
}
$rows = $pdo->query("SELECT r.*,u.name customer,u.email,c.brand,c.model,c.plate_id,po.name pickup,ro.name ret,COALESCE((SELECT SUM(amount) FROM payments p WHERE p.reservation_id=r.id AND p.status='Paid'),0) paid FROM reservations r JOIN users u ON u.id=r.user_id JOIN cars c ON c.id=r.car_id JOIN offices po ON po.id=r.pickup_office_id JOIN offices ro ON ro.id=r.return_office_id ORDER BY r.created_at DESC")->fetchAll();
$pageTitle = 'Reservations';
$assetPrefix = '../';
require '../includes/header.php'; ?>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">BOOKING OPERATIONS</div>
        <h2>Reservations</h2>
    </div>
</div>
<div class="panel table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>Booking / Customer</th>
                <th>Vehicle</th>
                <th>Rental period</th>
                <th>Offices</th>
                <th>Total / Paid</th>
                <th>Update booking</th>
            </tr>
        </thead>
        <tbody><?php foreach ($rows as $r): ?>
                <tr>
                    <td><b><?= e($r['booking_code']) ?></b><br><?= e($r['customer']) ?><br><small
                            class="muted"><?= e($r['email']) ?></small></td>
                    <td><?= e($r['brand'] . ' ' . $r['model']) ?><br><small class="muted"><?= e($r['plate_id']) ?></small></td>
                    <td><?= e($r['start_date']) ?> – <?= e($r['end_date']) ?><br><?= $r['days'] ?> days</td>
                    <td><?= e($r['pickup']) ?><br><small class="muted">Return: <?= e($r['ret']) ?></small></td>
                    <td><?= money($r['total_amount']) ?><br><small class="muted">Paid <?= money($r['paid']) ?></small></td>
                    <td>
                        <form method="post" style="min-width:220px"><input type="hidden" name="id"
                                value="<?= $r['id'] ?>"><select name="status"
                                style="margin-bottom:6px"><?php foreach (['Pending', 'Confirmed', 'Picked Up', 'Completed', 'Cancelled'] as $x): ?>
                                    <option <?= $r['status'] === $x ? 'selected' : '' ?>><?= $x ?></option><?php endforeach; ?>
                            </select><input type="number" step="0.01" min="0" max="<?= $r['total_amount'] - $r['paid'] ?>"
                                name="payment_amount" placeholder="Payment amount" style="margin-bottom:6px"><select
                                name="payment_method" style="margin-bottom:6px">
                                <option>Cash</option>
                                <option>Card</option>
                                <option>Bank Transfer</option>
                                <option>Online</option>
                            </select><button class="btn small">Save update</button></form>
                    </td>
                </tr><?php endforeach; ?>
        </tbody>
    </table>
</div><?php require '../includes/footer.php'; ?>