<?php
$pageTitle = 'Contact Us | Savanna Feast Catering';
require 'includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Contact us</span>
        <h1>Let’s talk about your event</h1>
        <p>Send us a message or request a detailed catering quotation.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="contact-panel">
            <h2>Contact details</h2>
            <p><strong>Phone:</strong><br><a href="tel:+254700000000">+254 700 000 000</a></p>
            <p><strong>Email:</strong><br><a href="mailto:hello@savannafeast.co.ke">hello@savannafeast.co.ke</a></p>
            <p><strong>Location:</strong><br>Nairobi, Kenya</p>
            <p><strong>Hours:</strong><br>Monday–Saturday, 8:00 AM–6:00 PM</p>
            <a class="btn btn-dark" href="https://wa.me/254700000000" target="_blank" rel="noopener">Chat on WhatsApp</a>
        </div>

        <form class="form-card" action="actions/submit_contact.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <h2>Send a message</h2>
            <div class="form-grid two">
                <label>Full name<input type="text" name="full_name" required maxlength="100"></label>
                <label>Phone number<input type="tel" name="phone" required maxlength="30"></label>
            </div>
            <label>Email address<input type="email" name="email" required maxlength="150"></label>
            <label>Subject<input type="text" name="subject" required maxlength="150"></label>
            <label>Message<textarea name="message" rows="6" required maxlength="2000"></textarea></label>
            <button class="btn" type="submit">Send Message</button>
        </form>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
