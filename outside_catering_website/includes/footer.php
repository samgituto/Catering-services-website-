</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div><a class="brand brand-light" href="<?= e(url()) ?>"><span class="brand-mark">SF</span><span>Savanna Feast</span></a><p>Delicious food, warm hospitality and reliable service for every occasion.</p></div>
        <div><h4>Quick Links</h4><a href="<?= e(url('services.php')) ?>">Services</a><a href="<?= e(url('menus.php')) ?>">Menus</a><a href="<?= e(url('packages.php')) ?>">Packages</a><a href="<?= e(url('quote.php')) ?>">Request a Quote</a></div>
        <div><h4>Contact</h4><p><?= e(COMPANY_LOCATION) ?></p><p><a href="tel:<?= e(COMPANY_PHONE) ?>"><?= e(COMPANY_PHONE) ?></a></p><p><a href="mailto:<?= e(COMPANY_EMAIL) ?>"><?= e(COMPANY_EMAIL) ?></a></p></div>
        <div><h4>Accounts</h4><?php if (is_customer()): ?><a href="<?= e(url('customer/dashboard.php')) ?>">Customer dashboard</a><a href="<?= e(url('customer/logout.php')) ?>">Sign out</a><?php else: ?><a href="<?= e(url('customer/register.php')) ?>">Create account</a><a href="<?= e(url('customer/login.php')) ?>">Customer login</a><?php endif; ?><a href="<?= e(url('admin/login.php')) ?>">Admin login</a></div>
    </div>
    <div class="container footer-bottom"><span>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>.</span><span>Outside catering in Kenya</span></div>
</footer>
<a class="whatsapp-float" href="https://wa.me/<?= e(ltrim(str_replace('+', '', COMPANY_PHONE), '0')) ?>?text=Hello%20Savanna%20Feast%2C%20I%20would%20like%20a%20catering%20quotation." target="_blank" rel="noopener" aria-label="Chat on WhatsApp">WA</a>
<script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
