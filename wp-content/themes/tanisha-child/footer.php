<footer id="footer" class="site-footer">
    <div class="footer-logo">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/logo.png" alt="Tanisha Enterprise">
        <p>Tanisha Enterprise | তানিশা এন্টারপ্রাইজ</p>
    </div>
    <div class="footer-info">
        <p>Address: Mohammadia Machinery Market, Shop #14, Nawabpur Road, Dhaka-1100, Bangladesh</p>
        <p>Phone: +8801707-073769 | WhatsApp: +8801707073769</p>
        <p>Business Hours: Saturday – Thursday: 9:00 AM – 8:00 PM | Friday: Closed</p>
    </div>
    <div class="footer-links">
        <h3>Quick Links</h3>
        <?php
        wp_nav_menu(array(
            'theme_location' => 'footer-menu',
            'menu_class' => 'footer-nav',
        ));
        ?>
    </div>
    <div class="footer-social">
        <a href="https://facebook.com/tanishaenterprise" target="_blank">Facebook</a>
        <a href="https://instagram.com/tanishaenterprise" target="_blank">Instagram</a>
        <a href="https://linkedin.com/company/tanishaenterprise" target="_blank">LinkedIn</a>
    </div>
    <div class="footer-map">
        <h3>Find Us</h3>
        <div id="google-map"></div> <!-- Embed Google Map -->
    </div>
</footer>
