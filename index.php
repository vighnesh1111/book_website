<?php
require __DIR__ . '/includes/db.php';

$books = all_books();
$byId = array_column($books, null, 'num');

$counts = array_count_values(array_column($books, 'category'));
$categories = array_values(array_filter(CATEGORY_ORDER, fn($c) => isset($counts[$c])));
foreach (array_keys($counts) as $c) {          // any category not in the preferred order
    if (!in_array($c, $categories, true)) $categories[] = $c;
}

$initialCat = $_GET['cat'] ?? 'all';
if ($initialCat !== 'all' && !in_array($initialCat, $categories, true)) $initialCat = 'all';
$initialQ = trim($_GET['q'] ?? '');

$heroIds = [5, 4, 13];                           // The Martian, Dune, The Silent Patient
$heroBooks = array_filter(array_map(fn($id) => $byId[$id] ?? null, $heroIds));

$pageTitle = 'Books for every reader';
$active = 'shop';
require __DIR__ . '/includes/header.php';
?>
<main id="content">
    <section class="hero">
        <div class="container">
            <div class="hero-grid">
                <div>
                    <span class="eyebrow">Hand-picked · <?= count($books) ?> titles · <?= count($categories) ?> genres</span>
                    <h1>Find the book you <em>can&rsquo;t put down.</em></h1>
                    <p class="hero-lead">From true stories to far-off planets, browse a short shelf of books worth reading. Order in a minute and pay when it reaches your door.</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary btn-lg" href="#shop">Browse books <?= icon('arrow') ?></a>
                        <a class="btn btn-outline btn-lg" href="track.php"><?= icon('truck') ?> Track an order</a>
                    </div>
                </div>
                <div class="hero-covers" aria-hidden="true">
                    <div class="hero-blob"></div>
                    <?php foreach ($heroBooks as $b): ?>
                        <a href="books.php?id=<?= (int) $b['num'] ?>" tabindex="-1">
                            <img src="<?= h($b['img']) ?>" alt="">
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="perks">
                <div class="perk">
                    <span class="perk-icon"><?= icon('cash') ?></span>
                    <div><strong>Cash on delivery</strong><span>Pay only when your book arrives</span></div>
                </div>
                <div class="perk">
                    <span class="perk-icon"><?= icon('phone') ?></span>
                    <div><strong>Track with your phone</strong><span>No account or password needed</span></div>
                </div>
                <div class="perk">
                    <span class="perk-icon"><?= icon('box') ?></span>
                    <div><strong>Quick checkout</strong><span>Just your name, address and phone</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="shop">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2>Browse the shelf</h2>
                    <p>Filter by genre or search for a title or author.</p>
                </div>
            </div>

            <div class="toolbar">
                <div class="chips" role="group" aria-label="Filter by genre">
                    <button type="button" class="chip" data-cat="all" aria-pressed="<?= $initialCat === 'all' ? 'true' : 'false' ?>">
                        All<span class="count"><?= count($books) ?></span>
                    </button>
                    <?php foreach ($categories as $cat): ?>
                        <button type="button" class="chip" data-cat="<?= h($cat) ?>" aria-pressed="<?= $initialCat === $cat ? 'true' : 'false' ?>">
                            <?= h($cat) ?><span class="count"><?= $counts[$cat] ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="shop-search">
                    <?= icon('search') ?>
                    <label class="sr-only" for="shop-q">Search books</label>
                    <input id="shop-q" type="search" placeholder="Search title or author" value="<?= h($initialQ) ?>" autocomplete="off">
                </div>
                <span class="result-count" id="result-count" aria-live="polite"></span>
            </div>

            <div class="book-grid" id="book-grid">
                <?php foreach ($books as $b): ?>
                    <article class="book-card" data-cat="<?= h($b['category']) ?>"
                             data-search="<?= h(mb_strtolower($b['book'] . ' ' . $b['author'] . ' ' . $b['category'])) ?>">
                        <div class="book-cover">
                            <img src="<?= h($b['img']) ?>" alt="Cover of <?= h($b['book']) ?>" loading="lazy">
                        </div>
                        <div class="book-meta">
                            <span class="book-cat"><?= h($b['category']) ?></span>
                            <h3 class="book-title"><a href="books.php?id=<?= (int) $b['num'] ?>"><?= h($b['book']) ?></a></h3>
                            <span class="book-author"><?= h($b['author']) ?></span>
                            <span class="book-price"><?= money($b['price']) ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="empty-state" id="empty" hidden>
                <h2>No books match your search</h2>
                <p>Try a different title or author, or clear the filters.</p>
                <button type="button" class="btn btn-outline" id="clear-filters">Clear filters</button>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container about">
            <div class="panel" id="about">
                <span class="eyebrow">About us</span>
                <h2>A small shop for big stories</h2>
                <p>We keep a short, carefully chosen shelf instead of an endless catalogue: memoirs that inspire, science fiction that makes you think, adventures, horror and page-turning mysteries.</p>
                <p>No sign-up, no card details. Choose a book, tell us where to send it, and pay in cash when it arrives.</p>
            </div>
            <div class="panel panel-dark" id="contact">
                <span class="eyebrow">Contact</span>
                <h2>Questions about an order?</h2>
                <p>Enter the phone number you ordered with to see every order and its current status. Your phone number is your tracking ID.</p>
                <a class="btn btn-outline" href="track.php"><?= icon('truck') ?> Track your order</a>
            </div>
        </div>
    </section>
</main>

<script>
(function () {
    const cards = Array.from(document.querySelectorAll('.book-card'));
    const chips = Array.from(document.querySelectorAll('.chip'));
    const search = document.getElementById('shop-q');
    const headerSearch = document.getElementById('header-q');
    const countEl = document.getElementById('result-count');
    const empty = document.getElementById('empty');
    let cat = <?= json_encode($initialCat) ?>;

    function apply() {
        const term = search.value.trim().toLowerCase();
        let shown = 0;
        cards.forEach(card => {
            const ok = (cat === 'all' || card.dataset.cat === cat) && (!term || card.dataset.search.includes(term));
            card.hidden = !ok;
            if (ok) shown++;
        });
        empty.hidden = shown > 0;
        countEl.textContent = shown + (shown === 1 ? ' book' : ' books');
        chips.forEach(c => c.setAttribute('aria-pressed', String(c.dataset.cat === cat)));

        const url = new URL(location.href);
        term ? url.searchParams.set('q', term) : url.searchParams.delete('q');
        cat !== 'all' ? url.searchParams.set('cat', cat) : url.searchParams.delete('cat');
        history.replaceState(null, '', url);
    }

    chips.forEach(chip => chip.addEventListener('click', () => { cat = chip.dataset.cat; apply(); }));
    search.addEventListener('input', () => { if (headerSearch) headerSearch.value = search.value; apply(); });
    document.getElementById('clear-filters').addEventListener('click', () => {
        cat = 'all'; search.value = ''; if (headerSearch) headerSearch.value = ''; apply(); search.focus();
    });

    // On the home page, typing in the header search filters the shelf directly.
    if (headerSearch) {
        headerSearch.form.addEventListener('submit', e => {
            e.preventDefault();
            search.value = headerSearch.value;
            apply();
            document.getElementById('shop').scrollIntoView();
        });
        headerSearch.addEventListener('input', () => { search.value = headerSearch.value; apply(); });
    }

    apply();
    if (<?= json_encode($initialQ !== '' || $initialCat !== 'all') ?> && !location.hash) {
        document.getElementById('shop').scrollIntoView();
    }
})();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
