<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="brand brand-footer" href="index.php">
                <span class="brand-mark"><?= icon('book') ?></span>
                <span class="brand-name">Online Book Store</span>
            </a>
            <p class="muted">Hand-picked books across five genres, delivered to your door. Pay in cash when your order arrives.</p>
        </div>
        <div>
            <h2 class="footer-title">Shop</h2>
            <ul class="footer-links">
                <?php foreach (CATEGORY_ORDER as $cat): ?>
                    <li><a href="index.php?cat=<?= urlencode($cat) ?>#shop"><?= h($cat) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h2 class="footer-title">Help</h2>
            <ul class="footer-links">
                <li><a href="track.php">Track an order</a></li>
                <li><a href="index.php#about">About us</a></li>
                <li><a href="index.php#contact">Contact</a></li>
            </ul>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© <?= date('Y') ?> Online Book Store</span>
        <span>Cash on delivery · Track with your phone number</span>
    </div>
</footer>
</body>
</html>
