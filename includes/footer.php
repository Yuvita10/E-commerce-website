</main>

<footer class="site-footer">
    <div class="footer-top container">

        <div class="footer-brand">
            <div class="logo" style="margin-bottom: 1rem;">
                <span class="logo-icon"><i class="fas fa-bag-shopping"></i></span>
                <span class="logo-text">StyleHub</em></span>
            </div>

            <p>Your one-stop destination for trendy sarees, kurtis, and modern fashion. Shop smart, shop StyleHub.</p>

            <div class="social-links">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-pinterest"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>

        <div class="footer-links">
            <h4>Shop</h4>
            <ul>
                <li><a href="<?= BASE_URL ?>shop.php?category=dresses">Dresses</a></li>
                <li><a href="<?= BASE_URL ?>shop.php?category=tops">Tops</a></li>
                <li><a href="<?= BASE_URL ?>shop.php?category=bottoms">Bottoms</a></li>
                <li><a href="<?= BASE_URL ?>shop.php?category=outerwear">Kurti</a></li>
                <li><a href="<?= BASE_URL ?>shop.php?category=accessories">Saree</a></li>
                <li><a href="<?= BASE_URL ?>shop.php?featured=1">New Arrivals</a></li>
            </ul>
        </div>

        <div class="footer-links">
            <h4>Help</h4>
            <ul>
                <li><a href="#">Size Guide</a></li>
                <li><a href="#">Shipping Info</a></li>
                <li><a href="#">Returns</a></li>
                <li><a href="#">FAQs</a></li>
                <li><a href="<?= BASE_URL ?>contact.php">Contact</a></li>
            </ul>
        </div>

        <div class="footer-newsletter">
            <h4>Stay in the Loop</h4>
            <p>Subscribe for offers & updates.</p>

            <form class="newsletter-form" onsubmit="subscribeNewsletter(event)">
                <input type="email" placeholder="Your email" required>
                <button type="submit">Subscribe</button>
            </form>
        </div>

    </div>

    <div class="footer-bottom container">
        <p>&copy; <?= date('Y') ?> StyleHub. All rights reserved.</p>

        <div class="payment-icons">
            <i class="fab fa-cc-visa"></i>
            <i class="fab fa-cc-mastercard"></i>
            <i class="fab fa-cc-amex"></i>
            <i class="fab fa-cc-paypal"></i>
        </div>
    </div>
</footer>

<div id="toast" class="toast"></div>

<script src="<?= BASE_URL ?>js/main.js"></script>

</body>
</html>