<?php require '../config.php';
require_admin();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$car = null;
if ($id) {
    $s = $pdo->prepare('SELECT * FROM cars WHERE id=?');
    $s->execute([$id]);
    $car = $s->fetch();
    if (!$car)
        redirect('cars.php');
}
$offices = $pdo->query('SELECT * FROM offices ORDER BY city')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [(int) $_POST['office_id'], trim($_POST['brand']), trim($_POST['model']), (int) $_POST['year'], trim($_POST['plate_id']), $_POST['category'], $_POST['transmission'], $_POST['fuel'], (int) $_POST['seats'], (float) $_POST['price_per_day'], trim($_POST['image_emoji'] ?: '🚘'), $_POST['status'], trim($_POST['description'])];
    try {
        if ($id) {
            $data[] = $id;
            $pdo->prepare('UPDATE cars SET office_id=?,brand=?,model=?,year=?,plate_id=?,category=?,transmission=?,fuel=?,seats=?,price_per_day=?,image_emoji=?,status=?,description=? WHERE id=?')->execute($data);
        } else {
            $pdo->prepare('INSERT INTO cars(office_id,brand,model,year,plate_id,category,transmission,fuel,seats,price_per_day,image_emoji,status,description) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute($data);
        }
        flash('Vehicle saved successfully.');
        redirect('cars.php');
    } catch (Throwable $e) {
        $error = 'Could not save vehicle. Check that the plate ID is unique and all fields are valid.';
    }
}
$v = function ($k, $d = '') use ($car) {
    return e($_POST[$k] ?? ($car[$k] ?? $d));
};
$pageTitle = $id ? 'Edit vehicle' : 'Add vehicle';
$assetPrefix = '../';
require '../includes/header.php'; ?>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">FLEET SETUP</div>
        <h2><?= $id ? 'Edit vehicle' : 'Register a vehicle' ?></h2>
    </div><a class="btn secondary" href="cars.php">Back to fleet</a>
</div>
<div class="panel">
    <form method="post"><input type="hidden" name="id" value="<?= $id ?>"><?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <div class="form-grid">
            <div class="field"><label>Brand</label><input name="brand" required value="<?= $v('brand') ?>"></div>
            <div class="field"><label>Model</label><input name="model" required value="<?= $v('model') ?>"></div>
            <div class="field"><label>Model year</label><input type="number" name="year" min="1990"
                    max="<?= date('Y') + 1 ?>" required value="<?= $v('year', date('Y')) ?>"></div>
            <div class="field"><label>Plate ID</label><input name="plate_id" required value="<?= $v('plate_id') ?>">
            </div>
            <div class="field"><label>Office</label><select name="office_id"><?php foreach ($offices as $o): ?>
                        <option value="<?= $o['id'] ?>" <?= $v('office_id', 1) == $o['id'] ? 'selected' : '' ?>>
                            <?= e($o['name']) ?> ·
                            <?= e($o['city']) ?>
                        </option><?php endforeach; ?>
                </select></div>
            <div class="field"><label>Category</label><select
                    name="category"><?php foreach (['Economy', 'Sedan', 'SUV', 'Luxury', 'Van'] as $x): ?>
                        <option <?= $v('category', 'Sedan') === $x ? 'selected' : '' ?>><?= $x ?></option><?php endforeach; ?>
                </select></div>
            <div class="field"><label>Transmission</label><select name="transmission">
                    <option <?= $v('transmission', 'Automatic') === 'Automatic' ? 'selected' : '' ?>>Automatic</option>
                    <option <?= $v('transmission') === 'Manual' ? 'selected' : '' ?>>Manual</option>
                </select></div>
            <div class="field"><label>Fuel</label><select
                    name="fuel"><?php foreach (['Petrol', 'Diesel', 'Hybrid', 'Electric'] as $x): ?>
                        <option <?= $v('fuel', 'Petrol') === $x ? 'selected' : '' ?>><?= $x ?></option><?php endforeach; ?>
                </select></div>
            <div class="field"><label>Seats</label><input type="number" name="seats" min="1" max="20" required
                    value="<?= $v('seats', 5) ?>"></div>
            <div class="field"><label>Price per day ($)</label><input type="number" step="0.01" min="0"
                    name="price_per_day" required value="<?= $v('price_per_day') ?>"></div>
            <div class="field"><label>Card emoji</label><input name="image_emoji" value="<?= $v('image_emoji', '🚘') ?>"
                    maxlength="10"></div>
            <div class="field"><label>Status</label><select
                    name="status"><?php foreach (['Active', 'Rented', 'Maintenance', 'Out of Service'] as $x): ?>
                        <option <?= $v('status', 'Active') === $x ? 'selected' : '' ?>><?= $x ?></option><?php endforeach; ?>
                </select></div>
            <div class="field" style="grid-column:1/-1"><label>Description</label><textarea name="description"
                    rows="3"><?= $v('description') ?></textarea></div>
        </div>
        <div class="form-actions"><button class="btn">Save vehicle</button><a class="btn secondary"
                href="cars.php">Cancel</a></div>
    </form>
</div><?php require '../includes/footer.php'; ?>