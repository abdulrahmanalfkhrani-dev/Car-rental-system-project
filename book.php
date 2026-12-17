<?php require 'config.php';
require_login();
$id = (int) ($_GET['car'] ?? $_POST['car_id'] ?? 0);
$s = $pdo->prepare("SELECT c.*,o.name office_name FROM cars c JOIN offices o ON o.id=c.office_id WHERE c.id=? AND c.status='Active'");
$s->execute([$id]);
$car = $s->fetch();
if (!$car) {
    flash('This car is not currently available.', 'error');
    redirect('cars.php');
}
$offices = $pdo->query('SELECT * FROM offices WHERE active=1 ORDER BY city')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start = $_POST['start_date'] ?? '';
    $end = $_POST['end_date'] ?? '';
    $pick = (int) ($_POST['pickup_office'] ?? 0);
    $ret = (int) ($_POST['return_office'] ?? 0);
    $today = date('Y-m-d');
    if (!$start || !$end || $start < $today || $end < $start || !$pick || !$ret) {
        $error = 'Please select valid rental dates and both offices.';
    } else {
        $days = (new DateTime($start))->diff(new DateTime($end))->days + 1;
        $pdo->beginTransaction();
        try {
            $lock = $pdo->prepare("SELECT id FROM cars WHERE id=? AND status='Active' FOR UPDATE");
            $lock->execute([$id]);
            if (!$lock->fetch())
                throw new Exception('This car is no longer available.');
            $chk = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE car_id=? AND status IN ('Pending','Confirmed','Picked Up') AND NOT(end_date<? OR start_date>?)");
            $chk->execute([$id, $start, $end]);
            if ($chk->fetchColumn())
                throw new Exception('This car already has a reservation during those dates.');
            $code = 'DE-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
            $ins = $pdo->prepare("INSERT INTO reservations(booking_code,user_id,car_id,pickup_office_id,return_office_id,start_date,end_date,days,total_amount,status) VALUES(?,?,?,?,?,?,?,?,?,'Pending')");
            $ins->execute([$code, current_user()['id'], $id, $pick, $ret, $start, $end, $days, $days * $car['price_per_day']]);
            $pdo->commit();
            flash('Reservation ' . $code . ' created. The office will confirm your booking.');
            redirect('my-bookings.php');
        } catch (Throwable $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
}
$pageTitle = 'Reserve ' . $car['brand'] . ' ' . $car['model'];
require 'includes/header.php'; ?>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">RESERVE YOUR RIDE</div>
        <h2><?= e($car['brand'] . ' ' . $car['model']) ?></h2>
        <p class="muted"><?= e($car['year'] . ' · ' . $car['category'] . ' · ' . $car['plate_id']) ?></p>
    </div>
    <div class="price"><?= money($car['price_per_day']) ?> <small>/ day</small></div>
</div>
<div class="form-grid">
    <div class="panel">
        <h3>Rental details</h3><?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post"><input type="hidden" name="car_id" value="<?= $id ?>">
            <div class="field"><label>Pickup date</label><input type="date" id="start_date" name="start_date" required
                    data-min-date value="<?= e($_POST['start_date'] ?? $_GET['start_date'] ?? '') ?>"></div>
            <div class="field" style="margin-top:14px"><label>Return date</label><input type="date" id="end_date"
                    name="end_date" required data-min-date
                    value="<?= e($_POST['end_date'] ?? $_GET['end_date'] ?? '') ?>">
            </div>
            <div class="field" style="margin-top:14px"><label>Pickup office</label><select name="pickup_office"
                    required><?php foreach ($offices as $o): ?>
                        <option value="<?= $o['id'] ?>" <?= $o['id'] == $car['office_id'] ? 'selected' : '' ?>>
                            <?= e($o['name'] . ' · ' . $o['city']) ?>
                        </option><?php endforeach; ?>
                </select></div>
            <div class="field" style="margin-top:14px"><label>Return office</label><select name="return_office"
                    required><?php foreach ($offices as $o): ?>
                        <option value="<?= $o['id'] ?>" <?= $o['id'] == $car['office_id'] ? 'selected' : '' ?>>
                            <?= e($o['name'] . ' · ' . $o['city']) ?>
                        </option><?php endforeach; ?>
                </select></div>
            <div class="notice" style="margin-top:16px">Your reservation will be submitted as <b>Pending</b>. The rental
                office can confirm it and record payment.</div>
            <div class="form-actions"><button class="btn">Submit reservation</button><a class="btn secondary"
                    href="cars.php">Cancel</a></div>
        </form>
    </div>
    <div class="panel">
        <div class="car-photo" style="border-radius:12px;height:180px"><?= e($car['image_emoji']) ?></div>
        <h3 style="margin-top:18px">Booking summary</h3>
        <p class="muted">Daily rate</p>
        <div class="price"><?= money($car['price_per_day']) ?> <small>/ day</small></div>
        <hr style="border:0;border-top:1px solid #e7eaf0;margin:20px 0">
        <p class="muted">Vehicle details</p>
        <p><b>Plate:</b> <?= e($car['plate_id']) ?></p>
        <p><b>Transmission:</b> <?= e($car['transmission']) ?></p>
        <p><b>Fuel:</b> <?= e($car['fuel']) ?></p>
        <p><b>Seats:</b> <?= e($car['seats']) ?></p>
        <p><b>Home office:</b> <?= e($car['office_name']) ?></p>
    </div>
</div><?php require 'includes/footer.php'; ?>