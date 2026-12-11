<?php
require __DIR__ . '/includes/db.php';

$orderId = (int) ($_SESSION['last_order'] ?? 0);
$order = null;
if ($orderId) {
    $stmt = db()->prepare('SELECT o.*, b.img, b.author FROM ordered o LEFT JOIN obsw b ON b.num = o.code WHERE o.id = ?');
    $stmt->bind_param('i', $orderId);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
}
if (!$order) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Order placed';
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="container narrow">
    <section class="confirm">
        <div class="icon-badge"><?= icon('check') ?></div>
        <h1>Thank you, <?= h($order['fname']) ?>!</h1>
        <p>Your order has been placed. We&rsquo;ll deliver it to the address below.</p>
        <span class="order-no">Order <?= order_number((int) $order['id']) ?></span>
    </section>

    <section class="card">
        <div class="summary-item" style="border:0;padding:0">
            <?php if ($order['img']): ?><img src="<?= h($order['img']) ?>" alt=""><?php endif; ?>
            <div>
                <h3><?= h($order['bname']) ?></h3>
                <p><?= $order['author'] ? h($order['author']) . ' · ' : '' ?>Qty <?= (int) $order['qty'] ?></p>
                <p style="color:var(--ink);font-weight:600;margin-top:.4rem"><?= money($order['price']) ?> · Cash on delivery</p>
            </div>
        </div>
        <dl class="details">
            <div><dt>Deliver to</dt><dd><?= h($order['fname'] . ' ' . $order['lname']) ?><br><?= nl2br(h($order['address'])) ?></dd></div>
            <div><dt>Contact</dt><dd>+91 <?= h($order['phone']) ?><br><?= h($order['email']) ?></dd></div>
        </dl>
    </section>

    <section class="card">
        <h2 class="card-title">What happens next</h2>
        <ol class="steps">
            <li><div><strong>We pack your order</strong><span>Your book is prepared for dispatch.</span></div></li>
            <li><div><strong>It&rsquo;s on the way</strong><span>Check progress any time on the tracking page using <b>+91 <?= h($order['phone']) ?></b>.</span></div></li>
            <li><div><strong>Pay on delivery</strong><span>Keep <?= money($order['price']) ?> ready in cash when it arrives.</span></div></li>
        </ol>
    </section>

    <div class="actions">
        <a class="btn btn-primary" href="track.php?phone=<?= urlencode($order['phone']) ?>"><?= icon('truck') ?> Track this order</a>
        <a class="btn btn-outline" href="index.php#shop">Continue shopping</a>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
