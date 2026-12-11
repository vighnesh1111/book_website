<?php
require __DIR__ . '/includes/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$book = $id ? get_book($id) : null;
if (!$book) not_found();

$qtyIn = $_POST['qty'] ?? $_GET['qty'] ?? 1;
$qty = max(1, min(10, (int) $qtyIn));

$values = ['fname' => '', 'lname' => '', 'phone' => '', 'email' => '', 'address' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $_) {
        $values[$key] = trim((string) ($_POST[$key] ?? ''));
    }

    if ($values['fname'] === '') $errors['fname'] = 'Please enter your first name.';
    if ($values['lname'] === '') $errors['lname'] = 'Please enter your last name.';

    $phone = normalize_phone($values['phone']);
    if ($phone === null) $errors['phone'] = 'Enter a 10-digit mobile number.';

    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address, like name@example.com.';
    if (mb_strlen($values['address']) < 10) $errors['address'] = 'Please enter your full delivery address, including city and PIN code.';

    if (!$errors) {
        $total = $book['price'] * $qty;
        $stmt = db()->prepare(
            'INSERT INTO ordered (fname, lname, code, bname, qty, price, phone, address, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('ssisiisss',
            $values['fname'], $values['lname'], $book['num'], $book['book'], $qty, $total,
            $phone, $values['address'], $values['email']);
        $stmt->execute();

        $_SESSION['last_order'] = $stmt->insert_id;
        header('Location: booked.php');
        exit;
    }
}

function field_class(array $errors, string $name, string $extra = ''): string
{
    return trim('field ' . $extra . (isset($errors[$name]) ? ' has-error' : ''));
}

function field_error(array $errors, string $name): string
{
    return isset($errors[$name])
        ? '<span class="field-error" id="' . $name . '-error">' . h($errors[$name]) . '</span>'
        : '';
}

function described_by(array $errors, string $name, string $hint = ''): string
{
    $ids = trim($hint . ' ' . (isset($errors[$name]) ? $name . '-error' : ''));
    return ($ids ? ' aria-describedby="' . $ids . '"' : '') . (isset($errors[$name]) ? ' aria-invalid="true"' : '');
}

$pageTitle = 'Checkout';
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="container">
    <div class="page-head">
        <a class="back-link" href="books.php?id=<?= (int) $book['num'] ?>"><?= icon('back') ?> Back to <?= h($book['book']) ?></a>
        <h1>Checkout</h1>
        <p>Just a few details and your book is on its way.</p>
    </div>

    <form class="checkout" method="post" action="order.php?id=<?= (int) $book['num'] ?>" novalidate>
        <input type="hidden" name="id" value="<?= (int) $book['num'] ?>">

        <div>
            <?php if ($errors): ?>
                <div class="alert alert-error" role="alert">
                    <strong>Please fix the <?= count($errors) === 1 ? 'field' : count($errors) . ' fields' ?> marked below.</strong>
                </div>
            <?php endif; ?>

            <section class="card">
                <h2 class="card-title"><span class="step-num">1</span> Your details</h2>
                <div class="form-grid">
                    <div class="<?= field_class($errors, 'fname') ?>">
                        <label for="fname">First name</label>
                        <input id="fname" name="fname" autocomplete="given-name" required value="<?= h($values['fname']) ?>"<?= described_by($errors, 'fname') ?>>
                        <?= field_error($errors, 'fname') ?>
                    </div>
                    <div class="<?= field_class($errors, 'lname') ?>">
                        <label for="lname">Last name</label>
                        <input id="lname" name="lname" autocomplete="family-name" required value="<?= h($values['lname']) ?>"<?= described_by($errors, 'lname') ?>>
                        <?= field_error($errors, 'lname') ?>
                    </div>
                    <div class="<?= field_class($errors, 'phone') ?>">
                        <label for="phone">Mobile number</label>
                        <div class="input-prefix">
                            <span>+91</span>
                            <input id="phone" name="phone" type="tel" inputmode="numeric" autocomplete="tel-national" maxlength="14" required
                                   placeholder="98765 43210" value="<?= h($values['phone']) ?>"<?= described_by($errors, 'phone', 'phone-hint') ?>>
                        </div>
                        <span class="hint" id="phone-hint">You&rsquo;ll use this to track your order.</span>
                        <?= field_error($errors, 'phone') ?>
                    </div>
                    <div class="<?= field_class($errors, 'email') ?>">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" required placeholder="name@example.com"
                               value="<?= h($values['email']) ?>"<?= described_by($errors, 'email') ?>>
                        <?= field_error($errors, 'email') ?>
                    </div>
                </div>
            </section>

            <section class="card">
                <h2 class="card-title"><span class="step-num">2</span> Delivery address</h2>
                <div class="<?= field_class($errors, 'address', 'field-full') ?>">
                    <label for="address">Full address</label>
                    <textarea id="address" name="address" rows="3" autocomplete="street-address" required
                              placeholder="House no., street, area, city, PIN code"<?= described_by($errors, 'address') ?>><?= h($values['address']) ?></textarea>
                    <?= field_error($errors, 'address') ?>
                </div>
            </section>

            <section class="card">
                <h2 class="card-title"><span class="step-num">3</span> Payment</h2>
                <div class="pay-option">
                    <span class="perk-icon"><?= icon('cash') ?></span>
                    <div>
                        <strong>Cash on delivery</strong>
                        <span>Pay in cash when your order arrives. No card details needed.</span>
                    </div>
                    <span class="radio-dot" aria-hidden="true"></span>
                </div>
            </section>
        </div>

        <aside class="card summary" aria-label="Order summary">
            <h2 class="card-title">Order summary</h2>
            <div class="summary-item">
                <img src="<?= h($book['img']) ?>" alt="">
                <div>
                    <h3><?= h($book['book']) ?></h3>
                    <p><?= h($book['author']) ?> · <?= money($book['price']) ?> each</p>
                    <div class="qty" data-qty>
                        <button type="button" data-step="-1" aria-label="Decrease quantity"><?= icon('minus') ?></button>
                        <label class="sr-only" for="qty">Quantity</label>
                        <input id="qty" type="number" name="qty" value="<?= $qty ?>" min="1" max="10" inputmode="numeric">
                        <button type="button" data-step="1" aria-label="Increase quantity"><?= icon('plus') ?></button>
                    </div>
                </div>
            </div>
            <div class="summary-rows">
                <div class="summary-row"><span>Subtotal</span><span data-subtotal><?= money($book['price'] * $qty) ?></span></div>
                <div class="summary-row"><span>Delivery</span><span class="free">Free</span></div>
                <div class="summary-row"><span>Payment</span><span>Cash on delivery</span></div>
            </div>
            <div class="summary-total">
                <span>Total to pay</span>
                <span data-total><?= money($book['price'] * $qty) ?></span>
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block">Place order</button>
            <p class="secure-note">You won&rsquo;t be charged now. Pay when it&rsquo;s delivered.</p>
        </aside>
    </form>
</main>
<script src="assets/qty.js"></script>
<script>
(function () {
    const price = <?= (int) $book['price'] ?>;
    const fmt = n => '₹' + n.toLocaleString('en-IN');
    document.addEventListener('qtychange', e => {
        document.querySelector('[data-subtotal]').textContent = fmt(price * e.detail);
        document.querySelector('[data-total]').textContent = fmt(price * e.detail);
    });
    const firstError = document.querySelector('.has-error input, .has-error textarea');
    if (firstError) firstError.focus();
})();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
