<?php include('includes/header.php'); ?>
<main class="animated-page">
  <section class="contact-hero anim-fadein">
    <div class="container">
      <h1 class="anim-slideup">Contact Us</h1>
      <p class="anim-slideup" style="animation-delay:0.2s;">
        Our team is available round-the-clock to assist with bookings, partnerships, and inquiries. Reach out to us for a prompt, personalized response.
      </p>
    </div>
  </section>
  <section class="contact-details anim-fadein" style="animation-delay:0.4s;">
    <div class="container">
      <div class="contact-info anim-slideup" style="animation-delay:0.6s;">
        <h2>Corporate Office</h2>
        <p>
          Shreeji Link Corporate<br>
          306, Aashirwad Building, Sakinaka, Andheri East, Mumbai - 400072<br>
          <strong>Email:</strong> info@shreejilinkcorporate.com<br>
          <strong>Phone:</strong> +91 98200 12345<br>
          <strong>Support:</strong> +91 99303 48115
        </p>
      </div>
      <div class="contact-form anim-slideup" style="animation-delay:0.8s;">
        <h2>Send Us a Message</h2>
        <form method="POST" action="includes/sendmail.php" id="contact-form">
          <input type="text" name="name" placeholder="Your Name" required>
          <input type="email" name="email" placeholder="Your Email" required>
          <input type="tel" name="phone" placeholder="Your Phone">
          <textarea name="message" placeholder="Your Message" required></textarea>
          <button type="submit" class="cta-btn">Send Message</button>
          <div class="form-loader" id="form-loader" style="display:none;">
            <svg width="40" height="40" viewBox="0 0 40 40">
              <circle cx="20" cy="20" r="14" stroke="#FFD700" stroke-width="4" fill="none" stroke-dasharray="44" stroke-dashoffset="0">
                <animateTransform attributeName="transform" type="rotate" from="0 20 20" to="360 20 20" dur="1.1s" repeatCount="indefinite"/>
              </circle>
            </svg>
          </div>
          <div id="form-feedback"></div>
        </form>
      </div>
    </div>
  </section>
</main>
<?php include('includes/footer.php'); ?>