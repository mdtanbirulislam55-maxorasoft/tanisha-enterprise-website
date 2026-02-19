<?php
/**
 * The main template file
 */
get_header(); ?>

<!-- Hero Section -->
<div id="hero-section" class="hero-slider">
    <!-- Slider content remains unchanged -->
</div>

<!-- Why Choose Us Section -->
<div id="why-choose-us" class="why-choose-us-section">
    <h2>কেন Tanisha Enterprise বেছে নেবেন?</h2>
    <div class="feature-cards">
        <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
            <div class="icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/ship-icon.svg" alt="Direct Importer"></div>
            <p>আমরা সরাসরি আমদানিকারক</p>
        </div>
        <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
            <div class="icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/seal-icon.svg" alt="Original Guarantee"></div>
            <p>১০০% অরিজিনাল পণ্যের নিশ্চয়তা</p>
        </div>
        <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
            <div class="icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/truck-icon.svg" alt="Nationwide Delivery"></div>
            <p>৬৪ জেলায় দ্রুত ডেলিভারি</p>
        </div>
        <div class="feature-card" data-aos="fade-up" data-aos-delay="400">
            <div class="icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/wrench-icon.svg" alt="Service & Parts"></div>
            <p>সেবা ও যন্ত্রাংশ সহজলভ্য</p>
        </div>
        <div class="feature-card counter" data-aos="fade-up" data-aos-delay="500">
            <div class="icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/group-icon.svg" alt="5000+ Customers"></div>
            <p><span class="counter-value" data-target="5000">0</span>+ সন্তুষ্ট গ্রাহক</p>
        </div>
        <div class="feature-card" data-aos="fade-up" data-aos-delay="600">
            <div class="icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/headset-icon.svg" alt="24/7 Support"></div>
            <p>২৪/৭ কাস্টমার সাপোর্ট</p>
        </div>
    </div>
</div>

<!-- Brands Section -->
<div id="brands" class="brands-section">
    <h2>Our Brands</h2>
    <div class="brands-grid">
        <div class="brand-logo">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/brands/honda.png" alt="Honda">
        </div>
        <div class="brand-logo">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/brands/koshin.png" alt="Koshin">
        </div>
        <div class="brand-logo">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/brands/robin.png" alt="Robin">
        </div>
        <div class="brand-logo">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/brands/loncin.png" alt="Loncin">
        </div>
        <div class="brand-logo">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/brands/grace.png" alt="Grace">
        </div>
        <div class="brand-logo">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/brands/tanisha.png" alt="Tanisha">
        </div>
    </div>
</div>

<!-- Payment Methods Section -->
<div id="payment-methods" class="payment-methods-section">
    <h2>Payment Methods</h2>
    <div class="payment-methods">
        <div class="payment-method">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/money-bag-icon.svg" alt="Cash on Delivery">
            <p>Cash on Delivery</p>
        </div>
        <div class="payment-method">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/bkash-icon.png" alt="bKash">
            <p>bKash: +8801707073769</p>
            <button class="copy-btn" data-clipboard-text="+8801707073769">Copy</button>
        </div>
        <div class="payment-method">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/nagad-icon.png" alt="Nagad">
            <p>Nagad: +8801915660080</p>
            <button class="copy-btn" data-clipboard-text="+8801915660080">Copy</button>
        </div>
        <div class="payment-method">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/credit-card-icon.png" alt="Credit Cards">
            <p>Credit / Debit Cards</p>
        </div>
        <div class="payment-method">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/ssl-secure-badge.png" alt="SSL Secure">
            <p>Secured Payment</p>
        </div>
    </div>
</div>

<!-- Offer Banner -->
<div id="offer-banner" class="offer-banner">
    <p>বর্ষা অফার: সব পণ্যে ১৫% ছাড়</p>
    <button class="close-banner">&times;</button>
</div>

<!-- Testimonials Section -->
<div id="testimonials" class="testimonials-section">
    <h2>Customer Testimonials</h2>
    <div class="testimonials-slider">
        <div class="testimonial">
            <div class="testimonial-photo">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/testimonial1.jpg" alt="Customer 1">
            </div>
            <div class="testimonial-content">
                <p>"Amazing service! Highly recommend Tanisha Enterprise."</p>
                <p class="customer-name">John Doe</p>
            </div>
        </div>
        <div class="testimonial">
            <div class="testimonial-photo">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/testimonial2.jpg" alt="Customer 2">
            </div>
            <div class="testimonial-content">
                <p>"Quality products and excellent support."</p>
                <p class="customer-name">Jane Smith</p>
            </div>
        </div>
    </div>
</div>

<!-- Live Chat Button -->
<div id="live-chat-btn" class="live-chat-btn">
    <a href="https://wa.me/8801707073769" target="_blank">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/whatsapp-icon.png" alt="Live Chat">
    </a>
</div>

<!-- Newsletter Section -->
<div id="newsletter" class="newsletter-section">
    <h2>Subscribe and Get 5% Discount</h2>
    <form action="#" method="post">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button type="submit" class="subscribe-btn">Subscribe</button>
    </form>
</div>

<!-- Back to Top Button -->
<div id="back-to-top-btn" class="back-to-top-btn">
    <button>&uarr; Back to Top</button>
</div>

<?php get_footer(); ?>
