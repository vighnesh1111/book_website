<?php
require __DIR__ . '/includes/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$book = $id ? get_book($id) : null;
if (!$book) not_found();

$related = related_books($book);

$pageTitle = $book['book'];
$active = 'shop';
require __DIR__ . '/includes/header.php';
?>
<main id="content" class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="index.php#shop">Shop</a>
        <span aria-hidden="true">/</span>
        <a href="index.php?cat=<?= urlencode($book['category']) ?>#shop"><?= h($book['category']) ?></a>
        <span aria-hidden="true">/</span>
        <span aria-current="page"><?= h($book['book']) ?></span>
    </nav>

    <section class="product">
        <div class="product-cover">
            <img src="<?= h($book['img']) ?>" alt="Cover of <?= h($book['book']) ?>">
        </div>

        <div class="product-info">
            <a class="pill" href="index.php?cat=<?= urlencode($book['category']) ?>#shop"><?= h($book['category']) ?></a>
            <h1><?= h($book['book']) ?></h1>
            <p class="product-author">by <?= h($book['author']) ?></p>
            <p class="product-price"><?= money($book['price']) ?></p>
            <p class="product-desc"><?= h($book['descript']) ?></p>

            <form class="buy-box" action="order.php" method="get">
                <input type="hidden" name="id" value="<?= (int) $book['num'] ?>">
                <div class="qty" data-qty>
                    <button type="button" data-step="-1" aria-label="Decrease quantity"><?= icon('minus') ?></button>
                    <label class="sr-only" for="qty">Quantity</label>
                    <input id="qty" type="number" name="qty" value="1" min="1" max="10" inputmode="numeric">
                    <button type="button" data-step="1" aria-label="Increase quantity"><?= icon('plus') ?></button>
                </div>
                <button type="submit" class="btn btn-primary btn-lg">Buy now <?= icon('arrow') ?></button>
            </form>

            <ul class="assurance">
                <li><?= icon('cash') ?> Cash on delivery: pay when it arrives</li>
                <li><?= icon('truck') ?> Track your order any time with your phone number</li>
                <li><?= icon('check') ?> No account needed to order</li>
            </ul>
        </div>
    </section>

    <?php if ($related): ?>
        <section class="section">
            <div class="section-head">
                <h2>More in <?= h($book['category']) ?></h2>
                <a class="btn btn-outline" href="index.php?cat=<?= urlencode($book['category']) ?>#shop">See all</a>
            </div>
            <div class="book-grid">
                <?php foreach ($related as $b): ?>
                    <article class="book-card">
                        <div class="book-cover"><img src="<?= h($b['img']) ?>" alt="Cover of <?= h($b['book']) ?>" loading="lazy"></div>
                        <div class="book-meta">
                            <h3 class="book-title"><a href="books.php?id=<?= (int) $b['num'] ?>"><?= h($b['book']) ?></a></h3>
                            <span class="book-author"><?= h($b['author']) ?></span>
                            <span class="book-price"><?= money($b['price']) ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>
<script src="assets/qty.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
