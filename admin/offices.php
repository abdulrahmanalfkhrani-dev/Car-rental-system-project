<?php require '../config.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $d = [trim($_POST['name']), trim($_POST['address']), trim($_POST['city']), trim($_POST['phone']), isset($_POST['active']) ? 1 : 0];
    if ($id) {
        $d[] = $id;
        $pdo->prepare('UPDATE offices SET name=?,address=?,city=?,phone=?,active=? WHERE id=?')->execute($d);
    } else
        $pdo->prepare('INSERT INTO offices(name,address,city,phone,active) VALUES(?,?,?,?,?)')->execute($d);
    flash('Office saved.');
    redirect('offices.php');
}
$rows = $pdo->query('SELECT * FROM offices ORDER BY city,name')->fetchAll();
$pageTitle = 'Offices';
$assetPrefix = '../';
require '../includes/header.php'; ?>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">LOCATIONS</div>
        <h2>Rental offices</h2>
    </div>
</div>
<div class="form-grid">
    <div class="panel">
        <h3>Add a rental office</h3>
        <form method="post">
            <div class="field"><label>Office name</label><input name="name" required></div>
            <div class="field"><label>Address</label><input name="address" required></div>
            <div class="field"><label>City</label><input name="city" required></div>
            <div class="field"><label>Phone</label><input name="phone"></div>
            <div class="form-actions"><button class="btn">Add office</button></div>
        </form>
    </div>
    <div class="panel">
        <h3>Office network</h3><?php foreach ($rows as $o): ?>
            <div style="padding:12px 0;border-bottom:1px solid #e7eaf0"><b><?= e($o['name']) ?></b> <span
                    class="status <?= $o['active'] ? 'Active' : 'Cancelled' ?>"><?= $o['active'] ? 'Active' : 'Inactive' ?></span>
                <div class="muted"><?= e($o['address'] . ', ' . $o['city']) ?></div><small
                    class="muted"><?= e($o['phone']) ?></small>
                <form method="post" style="margin-top:7px"><input type="hidden" name="id" value="<?= $o['id'] ?>"><input
                        type="hidden" name="name" value="<?= e($o['name']) ?>"><input type="hidden" name="address"
                        value="<?= e($o['address']) ?>"><input type="hidden" name="city" value="<?= e($o['city']) ?>"><input
                        type="hidden" name="phone" value="<?= e($o['phone']) ?>"><input type="hidden" name="active"
                        value="<?= $o['active'] ? 0 : 1 ?>"><button class="btn small secondary">Toggle active</button></form>
            </div><?php endforeach; ?>
    </div>
</div><?php require '../includes/footer.php'; ?>