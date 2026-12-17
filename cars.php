<?php require 'config.php';
$pageTitle = 'Explore cars';
$where = ["c.status='Active'"];
$params = [];
$office = (int) ($_GET['office'] ?? 0);
$category = $_GET['category'] ?? '';
$trans = $_GET['transmission'] ?? '';
$fuel = $_GET['fuel'] ?? '';
$seats = (int) ($_GET['seats'] ?? 0);
$max = (float) ($_GET['max_price'] ?? 0);
$q = trim($_GET['q'] ?? '');
$start = $_GET['start_date'] ?? '';
$end = $_GET['end_date'] ?? '';
if ($office) {
    $where[] = 'c.office_id=?';
    $params[] = $office;
}
if ($category) {
    $where[] = 'c.category=?';
    $params[] = $category;
}
if ($trans) {
    $where[] = 'c.transmission=?';
    $params[] = $trans;
}
if ($fuel) {
    $where[] = 'c.fuel=?';
    $params[] = $fuel;
}
if ($seats) {
    $where[] = 'c.seats>=?';
    $params[] = $seats;
}
if ($max > 0) {
    $where[] = 'c.price_per_day<=?';
    $params[] = $max;
}
if ($q) {
    $where[] = '(c.brand LIKE ? OR c.model LIKE ? OR c.plate_id LIKE ?)';
    array_push($params, "%$q%", "%$q%", "%$q%");
}
if ($start && $end) {
    $where[] = "NOT EXISTS(SELECT 1 FROM reservations r WHERE r.car_id=c.id AND r.status IN ('Pending','Confirmed','Picked Up') AND NOT(r.end_date<? OR r.start_date>?))";
    array_push($params, $start, $end);
}
$sql = 'SELECT c.*,o.name office_name,o.city FROM cars c JOIN offices o ON o.id=c.office_id WHERE ' . implode(' AND ', $where) . ' ORDER BY c.price_per_day';
$s = $pdo->prepare($sql);
$s->execute($params);
$cars = $s->fetchAll();
$offices = $pdo->query('SELECT * FROM offices WHERE active=1')->fetchAll();
require 'includes/header.php'; ?>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">THE DRIVE STARTS HERE</div>
        <h2>Explore our cars</h2>
        <p class="muted">Find the right vehicle for your next journey.</p>
    </div><span class="muted"><?= count($cars) ?> vehicles found</span>
</div>
<form class="panel" method="get">
    <div class="grid">
        <div class="field"><label>Search model or plate</label><input name="q" value="<?= e($q) ?>"
                placeholder="e.g. Toyota Corolla"></div>
        <div class="field"><label>Office</label><select name="office">
                <option value="">All offices</option><?php foreach ($offices as $o): ?>
                    <option value="<?= $o['id'] ?>" <?= $office === $o['id'] ? 'selected' : '' ?>><?= e($o['name']) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="field"><label>Category</label><select name="category">
                <option value="">All categories</option><?php foreach (['Economy', 'Sedan', 'SUV', 'Luxury'] as $v): ?>
                    <option <?= $category === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?>
            </select></div>
        <div class="field"><label>Maximum daily price ($)</label><input type="number" min="1" name="max_price"
                value="<?= e($_GET['max_price'] ?? '') ?>" placeholder="Any"></div>
        <div class="field"><label>Transmission</label><select name="transmission">
                <option value="">Any</option>
                <option <?= $trans === 'Automatic' ? 'selected' : '' ?>>Automatic</option>
                <option <?= $trans === 'Manual' ? 'selected' : '' ?>>Manual</option>
            </select></div>
        <div class="field"><label>Fuel</label><select name="fuel">
                <option value="">Any</option><?php foreach (['Petrol', 'Diesel', 'Hybrid', 'Electric'] as $v): ?>
                    <option <?= $fuel === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?>
            </select></div>
        <div class="field"><label>Minimum seats</label><input type="number" min="1" max="9" name="seats"
                value="<?= e($_GET['seats'] ?? '') ?>"></div>
        <div class="field"><label>Pickup / return dates</label>
            <div style="display:flex;gap:5px"><input type="date" name="start_date" value="<?= e($start) ?>"
                    data-min-date><input type="date" name="end_date" value="<?= e($end) ?>" data-min-date></div>
        </div>
    </div>
    <div class="form-actions"><button class="btn">Apply filters</button><a class="btn secondary"
            href="cars.php">Clear</a></div>
</form>
<div class="cards"><?php foreach ($cars as $c): ?>
        <article class="car-card">
            <div class="car-photo"><?= e($c['image_emoji']) ?></div>
            <div class="car-body">
                <h3><?= e($c['brand'] . ' ' . $c['model']) ?></h3>
                <div class="muted"><?= e($c['year']) ?> · <?= e($c['category']) ?> · <?= e($c['city']) ?></div>
                <div class="meta"><span><?= e($c['seats']) ?>
                        seats</span><span><?= e($c['transmission']) ?></span><span><?= e($c['fuel']) ?></span></div>
                <div class="muted" style="font-size:12px">Pickup office: <?= e($c['office_name']) ?></div>
                <div class="car-bottom">
                    <div class="price"><?= money($c['price_per_day']) ?> <small>/ day</small></div><a class="btn small"
                        href="book.php?car=<?= $c['id'] ?><?= ($start && $end ? '&start_date=' . urlencode($start) . '&end_date=' . urlencode($end) : '') ?>">Reserve</a>
                </div>
            </div>
        </article><?php endforeach; ?>
</div><?php if (!$cars): ?>
    <div class="panel empty">No cars match these filters. Try changing your search.</div>
<?php endif; ?><?php require 'includes/footer.php'; ?>