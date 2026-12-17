<?php require '../config.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare('INSERT INTO maintenance(car_id,description,start_date,end_date,status) VALUES(?,?,?,?,?)')->execute([(int) $_POST['car_id'], trim($_POST['description']), $_POST['start_date'], $_POST['end_date'] ?: null, $_POST['status']]);
    if ($_POST['status'] !== 'Completed')
        $pdo->prepare("UPDATE cars SET status='Maintenance' WHERE id=?")->execute([(int) $_POST['car_id']]);
    flash('Maintenance record added.');
    redirect('maintenance.php');
}
$cars = $pdo->query('SELECT id,brand,model,plate_id FROM cars ORDER BY brand')->fetchAll();
$rows = $pdo->query('SELECT m.*,c.brand,c.model,c.plate_id FROM maintenance m JOIN cars c ON c.id=m.car_id ORDER BY m.start_date DESC')->fetchAll();
$pageTitle = 'Maintenance';
$assetPrefix = '../';
require '../includes/header.php'; ?>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">FLEET CARE</div>
        <h2>Maintenance log</h2>
    </div>
</div>
<div class="form-grid">
    <div class="panel">
        <h3>Log maintenance</h3>
        <form method="post">
            <div class="field"><label>Vehicle</label><select name="car_id"><?php foreach ($cars as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= e($c['brand'] . ' ' . $c['model'] . ' · ' . $c['plate_id']) ?></option>
                    <?php endforeach; ?>
                </select></div>
            <div class="field"><label>Description</label><input name="description" required></div>
            <div class="field"><label>Start date</label><input type="date" name="start_date" required
                    value="<?= date('Y-m-d') ?>"></div>
            <div class="field"><label>Expected end date</label><input type="date" name="end_date"></div>
            <div class="field"><label>Status</label><select name="status">
                    <option>Scheduled</option>
                    <option selected>In Progress</option>
                    <option>Completed</option>
                </select></div>
            <div class="form-actions"><button class="btn">Save maintenance</button></div>
        </form>
    </div>
    <div class="panel">
        <h3>Maintenance history</h3>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Vehicle</th>
                        <th>Work</th>
                        <th>Dates</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= e($r['brand'] . ' ' . $r['model']) ?><br><small><?= e($r['plate_id']) ?></small></td>
                            <td><?= e($r['description']) ?></td>
                            <td><?= e($r['start_date']) ?> – <?= e($r['end_date'] ?? 'TBD') ?></td>
                            <td><?= e($r['status']) ?></td>
                        </tr><?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div><?php require '../includes/footer.php'; ?>