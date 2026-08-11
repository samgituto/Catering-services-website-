<?php
require_once 'config/database.php';
$pageTitle = 'Savanna Feast Catering | Outside Catering in Kenya';

$services = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY id DESC LIMIT 6")->fetchAll();
$packages = $pdo->query("SELECT * FROM packages WHERE is_active = 1 ORDER BY starting_price ASC LIMIT 3")->fetchAll();
$testimonials = $pdo->query("SELECT * FROM testimonials WHERE is_approved = 1 ORDER BY id DESC LIMIT 3")->fetchAll();

require 'includes/header.php';
?>
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <span class="eyebrow">Professional outside catering</span>
        <h1>Delicious food. Exceptional service. Memorable events.</h1>
        <p>We cater weddings, corporate events, birthdays, graduations and private celebrations across Kenya.</p>
        <div class="hero-actions">
            <a class="btn" href="quote.php">Request a Free Quote</a>
            <a class="btn btn-outline-light" href="menus.php">Explore Our Menus</a>
        </div>
        <div class="hero-stats">
            <div><strong>500+</strong><span>Events served</span></div>
            <div><strong>4.9/5</strong><span>Customer rating</span></div>
            <div><strong>10+</strong><span>Years experience</span></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">What we do</span>
            <h2>Catering designed around your occasion</h2>
            <p>From intimate gatherings to large celebrations, we handle the food, setup and service.</p>
        </div>
        <div class="card-grid three">
            <?php foreach ($services as $service): ?>
                <article class="image-card">
                    <img src="<?= e($service['image_url']) ?>" alt="<?= e($service['name']) ?>">
                    <div class="image-card-body">
                        <h3><?= e($service['name']) ?></h3>
                        <p><?= e($service['description']) ?></p>
                        <a class="text-link" href="quote.php?service=<?= urlencode($service['name']) ?>">Request this service →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container split">
        <div>
            <span class="eyebrow">Why choose us</span>
            <h2>Great events begin with dependable partners</h2>
            <p>Our team combines quality ingredients, experienced chefs, polished service and careful event coordination.</p>
            <div class="check-list">
                <div>✓ Flexible menus for different budgets</div>
                <div>✓ Vegetarian, halal and allergy-aware options</div>
                <div>✓ Trained service staff and event supervisors</div>
                <div>✓ Transparent quotations with no hidden charges</div>
            </div>
            <a class="btn btn-dark" href="about.php">Learn More About Us</a>
        </div>
        <img class="rounded-image" src="https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1200&q=80" alt="Catering buffet setup">
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Popular packages</span>
            <h2>Simple options for easier planning</h2>
        </div>
        <div class="card-grid three">
            <?php foreach ($packages as $package): ?>
                <article class="price-card">
                    <span class="tag"><?= e($package['recommended_for']) ?></span>
                    <h3><?= e($package['name']) ?></h3>
                    <div class="price">From KSh <?= number_format((float)$package['starting_price']) ?></div>
                    <p><?= e($package['description']) ?></p>
                    <div class="package-includes"><?= nl2br(e($package['includes_text'])) ?></div>
                    <a class="btn btn-block" href="quote.php?package=<?= urlencode($package['name']) ?>">Choose Package</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section testimonial-section">
    <div class="container">
        <div class="section-heading light">
            <span class="eyebrow">Client stories</span>
            <h2>Trusted for important moments</h2>
        </div>
        <div class="card-grid three">
            <?php foreach ($testimonials as $testimonial): ?>
                <blockquote class="testimonial-card">
                    <div class="stars"><?= str_repeat('★', (int)$testimonial['rating']) ?></div>
                    <p>“<?= e($testimonial['review']) ?>”</p>
                    <footer><?= e($testimonial['customer_name']) ?> · <?= e($testimonial['event_type']) ?></footer>
                </blockquote>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cta">
    <div class="container cta-inner">
        <div>
            <span class="eyebrow">Planning an event?</span>
            <h2>Tell us your date, guest count and budget.</h2>
        </div>
        <a class="btn btn-light" href="quote.php">Get My Quotation</a>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
