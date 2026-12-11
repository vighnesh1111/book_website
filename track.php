<?php
require __DIR__ . '/includes/db.php';

$raw = trim((string) ($_GET['phone'] ?? ''));
$searched = $raw !== '';
$phone = $searched ? normalize_phone($raw) : null;
$error = $searched && $phone === null ? 'Enter the 10-digit mobile number you used when ordering.' : '';
$orders = [];

if ($phone) {
    $stmt = db()->prepare(
        'SELECT o.*, b.img FROM ordered o LEFT JOIN obsw b ON b.num = o.code WHERE o.phone = ? ORDER BY o.created_at DESC, o.id DESC'
    );
    $stmt->bind_param('s', $phone);
    $stmt->execute();
    $orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

$pageTitle = 'Track your order';
$active = 'track';
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="container narrow">
    <div class="page-head">
        <h1>Track your order</h1>
        <p>Your phone number is your tracking ID. Enter it to see all your orders.</p>
    </div>

    <form class="card" method="get" action="track.php" novalidate>
        <div class="track-form">
            <div class="field<?= $error ? ' has-error' : '' ?>">
                <label for="phone">Mobile number</label>
                <div class="input-prefix">
                    <span>+91</span>
                    <input id="phone" name="phone" type="tel" inputmode="numeric" autocomplete="tel-national" maxlength="14" required
                           placeholder="98765 43210" value="<?= h($raw) ?>"
                           <?= $error ? 'aria-invalid="true" aria-describedby="phone-error"' : '' ?> <?= $searched ? '' : 'autofocus' ?>>
                </div>
                <?php if ($error): ?><span class="field-error" id="phone-error"><?= h($error) ?></span><?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary"><?= icon('search') ?> Find orders</button>
        </div>
    </form>

    <?php if ($phone): ?>
        <?php if ($orders): ?>
            <h2 class="sr-only">Your orders</h2>
            <p class="muted" style="margin-top:2rem" aria-live="polite">
                <?= count($orders) ?> <?= count($orders) === 1 ? 'order' : 'orders' ?> for +91 <?= h($phone) ?>
            </p>
            <div class="orders" style="margin-top:1rem">
                <?php foreach ($orders as $o): ?>
                    <article class="order">
                        <?php if ($o['img']): ?><img src="<?= h($o['img']) ?>" alt=""><?php else: ?><span></span><?php endif; ?>
                        <div>
                            <h3><a href="books.php?id=<?= (int) $o['code'] ?>"><?= h($o['bname']) ?></a></h3>
                            <div class="order-meta">
                                <span><?= order_number((int) $o['id']) ?></span>
                                <span>Qty <?= (int) $o['qty'] ?></span>
                                <span><?= h(date('j M Y, g:i a', strtotime($o['created_at']))) ?></span>
                            </div>
                            <div class="order-meta"><span>To <?= h($o['fname'] . ' ' . $o['lname']) ?></span></div>
                        </div>
                        <div class="order-side">
                            <span class="badge"><?= h($o['status']) ?></span>
                            <div class="order-total"><?= money($o['price']) ?></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state" style="margin:2rem 0 4rem">
                <div class="icon-badge neutral"><?= icon('box') ?></div>
                <h2>No orders found for +91 <?= h($phone) ?></h2>
                <p>Check the number is the one you used at checkout, or place a new order.</p>
                <a class="btn btn-primary" href="index.php#shop">Browse books</a>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div style="height:3rem"></div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
