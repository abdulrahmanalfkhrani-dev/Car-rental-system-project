<?php require 'config.php';
$pageTitle = 'Find your next ride';
$offices = $pdo->query('SELECT * FROM offices WHERE active=1 ORDER BY city,name')->fetchAll();
$cars = $pdo->query("SELECT c.*,o.name office_name FROM cars c JOIN offices o ON o.id=c.office_id WHERE c.status='Active' ORDER BY c.id DESC LIMIT 3")->fetchAll();
require 'includes/header.php'; ?>
<section class="hero">
    <div class="eyebrow">THE ROAD IS YOURS</div>
    <h1>Find the right car.<br>Make every trip count.</h1>
    <p>Simple, flexible car rentals across multiple locations. Choose your dates, find your ride, and get moving.</p><a
        class="btn" href="cars.php">Explore our fleet →</a>
</section>
<form class="search-panel" action="cars.php" method="get">
    <div class="grid">
        <div class="field"><label>Pickup location</label><select name="office">
                <option value="">All locations</option><?php foreach ($offices as $o): ?>
                    <option value="<?= $o['id'] ?>"><?= e($o['name']) ?> · <?= e($o['city']) ?></option><?php endforeach; ?>
            </select></div>
        <div class="field"><label>Pickup date</label><input type="date" name="start_date" data-min-date></div>
        <div class="field"><label>Return date</label><input type="date" name="end_date" data-min-date></div>
        <div class="field"><label>&nbsp;</label><button class="btn" type="submit">Search available cars</button></div>
    </div>
</form>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">OUR FLEET</div>
        <h2>Popular choices</h2>
    </div><a class="muted" href="cars.php">View all cars →</a>
</div>
<div class="cards"><?php foreach ($cars as $c): ?>
        <article class="car-card">
            <div class="car-photo"><?= e($c['image_emoji']) ?></div>
            <div class="car-body">
                <h3><?= e($c['brand'] . ' ' . $c['model']) ?></h3>
                <div class="muted"><?= e($c['year']) ?> · <?= e($c['category']) ?></div>
                <div class="meta"><span>◉ <?= e($c['seats']) ?> seats</span><span>⚙ <?= e($c['transmission']) ?></span><span>⛽
                        <?= e($c['fuel']) ?></span></div>
                <div class="car-bottom">
                    <div class="price"><?= money($c['price_per_day']) ?> <small>/ day</small></div><a class="btn small"
                        href="book.php?car=<?= $c['id'] ?>">Book now</a>
                </div>
            </div>
        </article><?php endforeach; ?>
</div>
<div class="section-head">
    <div>
        <div class="eyebrow" style="color:#315efb">WHY DRIVE WITH US</div>
        <h2>Rental made refreshingly simple</h2>
    </div>
</div>
<div class="grid">
    <div class="panel">
        <h3>⌖ Convenient locations</h3>
        <p class="muted">Pick up and return across our growing office network.</p>
    </div>
    <div class="panel">
        <h3>✓ Clear pricing</h3>
        <p class="muted">Know your daily rate and rental total before you confirm.</p>
    </div>
    <div class="panel">
        <h3>↗ Flexible journeys</h3>
        <p class="muted">Search by vehicle type, budget, fuel, seats, and more.</p>
    </div>
    <div class="panel">
        <h3>♡ Support when needed</h3>
        <p class="muted">A dedicated team helps manage every rental stage.</p>
    </div>
</div>
<?php require 'includes/footer.php'; ?>