<?php require '../config.php';
require_admin();
if (isset($_POST['status_id'])) {
    $s = $pdo->prepare('UPDATE cars SET status=? WHERE id=?');
    $s->execute([$_POST['status'], (int) $_POST['status_id']]);
    flash('Vehicle status updated.');
    redirect('cars.php');
}
if (isset($_POST['delete_id'])) {
    $s = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE car_id=? AND status IN ('Pending','Confirmed','Picked Up')");
    $s->execute([(int) $_POST['delete_id']]);
    if ($s->fetchColumn())
        flash('Cannot delete a vehicle with open reservations.', 'error');
    else {
        try {
            $pdo->prepare('DELETE FROM cars WHERE id=?')->execute([(int) $_POST['delete_id']]);
            flash('Vehicle deleted.');
        } catch (Throwable $e) {
            flash('Vehicle has history and cannot be deleted. Change its status instead.', 'error');
        }
    }
    redirect('cars.php');
}
$rows = $pdo->query('SELECT c.*,o.name office_name FROM cars c JOIN offices o ON o.id=c.office_id ORDER BY c.id DESC')->fetchAll();
$pageTitle = 'Fleet management';
$assetPrefix = '../';
require '../includes/header.php'; ?>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">FLEET</div>
        <h2>Vehicle management</h2>
    </div><a class="btn" href="car-edit.php">+ Add vehicle</a>
</div>
<div class="panel table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>Vehicle</th>
                <th>Plate</th>
                <th>Office</th>
                <th>Specs</th>
                <th>Rate</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody><?php foreach ($rows as $c): ?>
                <tr>
                    <td><b><?= e($c['brand'] . ' ' . $c['model']) ?></b><br><small
                            class="muted"><?= e($c['year'] . ' · ' . $c['category']) ?></small></td>
                    <td><?= e($c['plate_id']) ?></td>
                    <td><?= e($c['office_name']) ?></td>
                    <td><?= e($c['transmission'] . ' · ' . $c['fuel'] . ' · ' . $c['seats'] . ' seats') ?></td>
                    <td><?= money($c['price_per_day']) ?></td>
                    <td>
                        <form method="post" class="toolbar"><input type="hidden" name="status_id"
                                value="<?= $c['id'] ?>"><select
                                name="status"><?php foreach (['Active', 'Rented', 'Maintenance', 'Out of Service'] as $v): ?>
                                    <option <?= $c['status'] === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?>
                            </select><button class="btn small secondary">Save</button></form>
                    </td>
                    <td><a class="btn small" href="car-edit.php?id=<?= $c['id'] ?>">Edit</a></td>
                </tr><?php endforeach; ?>
        </tbody>
    </table>
</div><?php require '../includes/footer.php'; ?>