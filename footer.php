<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- FOOTER -->
<footer>
  <div class="footer-top">
    <div class="footer-brand">
      <span class="fb-name">RACK CITY</span>
      <span class="fb-sub">Kitchen</span>
      <p>Serving Blackburn, Accrington, Darwen, Rishton, Great Harwood and surrounding Lancashire areas. Written by the Rack City Kitchen team in Blackburn.</p>
      <address class="footer-nap">
        Rack City Kitchen<br>
        36 Copy Nook<br>
        Blackburn<br>
        BB1 3AN<br>
        <a href="tel:01254483472">01254 483472</a><br>
        <a href="mailto:Info@rackcitykitchen.com">Info@rackcitykitchen.com</a>
      </address>
    </div>
    <div class="footer-col">
      <h4>The Menu</h4>
      <ul class="footer-links">
        <li><a href="<?php echo esc_url( rackcity_url( 'menu' ) ); ?>">Full Menu</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'smash-burgers-blackburn' ) ); ?>">Smash Burgers</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'chicken-burgers-blackburn' ) ); ?>">Chicken Burgers</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'halal-food-blackburn' ) ); ?>">Halal Food</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'loaded-fries-blackburn' ) ); ?>">Loaded Fries</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'parmasans-blackburn' ) ); ?>">Parmasans</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'pizza-blackburn' ) ); ?>">Pizzas</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'stir-fry-donner-blackburn' ) ); ?>">Stir Fry Donner</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Ordering</h4>
      <ul class="footer-links">
        <li><a href="<?php echo esc_url( rackcity_url( 'order' ) ); ?>">Order Online</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'burger-delivery-blackburn' ) ); ?>">Burger Delivery</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'delivery-areas' ) ); ?>">Delivery Areas</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'late-night-takeaway-blackburn' ) ); ?>">Late Night Takeaway</a></li>
        <li><a href="tel:01254483472">Call: 01254 483472</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Learn More</h4>
      <ul class="footer-links">
        <li><a href="<?php echo esc_url( rackcity_url( 'what-is-a-smash-burger' ) ); ?>">What Is A Smash Burger?</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'what-is-a-parmo' ) ); ?>">What Is A Parmo?</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'faq' ) ); ?>">FAQ</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'about' ) ); ?>">About Us</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'franchise' ) ); ?>">Franchise</a></li>
        <li><a href="<?php echo esc_url( rackcity_url( 'contact' ) ); ?>">Contact</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Follow Us</h4>
      <ul class="footer-links">
        <li><a href="#">Instagram</a></li>
        <li><a href="#">TikTok</a></li>
        <li><a href="#">Facebook</a></li>
      </ul>
      <h4 class="u-style-5">Hours</h4>
      <ul class="footer-links u-style-6">
        <li class="u-style-7">Mon: 11:00 to 23:40</li>
        <li class="u-style-7">Tue: Closed</li>
        <li class="u-style-7">Wed: 11:00 to 23:40</li>
        <li class="u-style-7">Thu: 11:00 to 23:40</li>
        <li class="u-style-7">Fri: 15:45 to 23:40</li>
        <li class="u-style-7">Sat: 15:45 to 23:40</li>
        <li class="u-style-7">Sun: 15:45 to 23:40</li>
      </ul>
    </div>
  </div>
  <div class="footer-entity">
    Serving Blackburn, Accrington, Darwen, Rishton, Great Harwood and surrounding Lancashire areas. Written by the Rack City Kitchen team in Blackburn.
  </div>
  <div class="footer-bottom">
    <span>&copy; 2026 Rack City Kitchen. All rights reserved. 36 Copy Nook, Blackburn, BB1 3AN.</span>
    <div class="footer-bottom-right">
      <a href="<?php echo esc_url( rackcity_url( 'about' ) ); ?>">About</a>
      <a href="<?php echo esc_url( rackcity_url( 'contact' ) ); ?>">Contact</a>
      <a href="<?php echo esc_url( rackcity_url( 'franchise' ) ); ?>">Franchise</a>
    </div>
  </div>
</footer>

<!-- MOBILE STICKY CTA -->
<div class="mobile-cta-bar" aria-label="Quick order">
  <a href="<?php echo esc_url( rackcity_url( 'order' ) ); ?>" class="mcta-order">Order Now &rarr;</a>
  <a href="tel:01254483472" class="mcta-call">&#128222; Call</a>
</div>
<?php wp_footer(); ?>
</body>
</html>