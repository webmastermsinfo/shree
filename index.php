<?php include('includes/header.php'); ?>
<main class="animated-page">

  <!-- Modern Hero Section -->
  <section class="hero anim-fadein" style="background:linear-gradient(120deg,#003366 60%,#FFD700 100%); color:#fff;">
    <div class="container hero-grid">
      <div class="hero-text">
        <h1 class="hero-title anim-slideup">Corporate Mobility, Redefined</h1>
        <p class="hero-subtitle anim-slideup" style="animation-delay:0.2s;">
          Shreeji Link Corporate is the preferred mobility partner for India's top enterprises. We deliver luxury, safety, and efficiency in every ride—trusted by Fortune 500s, startups, and institutions alike. Discover travel that inspires productivity and peace of mind.
        </p>
        <a href="#booking" class="cta-btn anim-slideup" style="animation-delay:0.4s;">Book Now</a>
      </div>
      <div class="hero-img anim-slideup" style="animation-delay:0.3s;">
        <img src="assets/hero-illustration.png" alt="Mobility" style="max-width:320px;">
      </div>
    </div>
    <!-- Live Chat Widget (simulated) -->
    <div id="live-chat-widget" class="chat-widget anim-fadein">
      <div class="chat-header"><span>💬</span> Live Chat Support</div>
      <div class="chat-body">
        <div class="chat-message bot">Hello! Need help with booking or services? Type your question below.</div>
      </div>
      <input type="text" placeholder="Type your message..." class="chat-input" />
    </div>
  </section>

  <!-- Scrolling Client Logos -->
  <section class="clients anim-fadein" style="background:linear-gradient(90deg,#f6f8fa 80%,#FFD700 100%);">
    <div class="container">
      <h2 class="anim-slideup">Trusted By Leading Corporates</h2>
      <div class="client-scroller">
        <ul id="client-list"></ul>
      </div>
    </div>
  </section>

  <!-- Fleet Showcase -->
  <section class="fleet-showcase anim-fadein" style="background:linear-gradient(90deg,#fff 60%,#e8f0ff 100%);">
    <div class="container fleet-cards-grid">
      <h2 class="anim-slideup">Our Fleet</h2>
      <?php include('includes/fleet-cards.php'); ?>
      <a href="fleet.php" class="view-all-btn anim-slideup">View Full Fleet</a>
    </div>
  </section>

  <!-- Why Choose Us Section -->
  <section class="why-shreeji anim-fadein" style="background:linear-gradient(120deg,#e8f0ff 80%,#FFD700 100%);">
    <div class="container why-grid">
      <h2 class="anim-slideup">Why Choose Shreeji Link Corporate?</h2>
      <div class="why-cards">
        <?php include('includes/why-cards.php'); ?>
      </div>
    </div>
  </section>

  <!-- Book Your Ride: form with BG image -->
  <section id="booking" class="booking-form anim-fadein" style="background:url('assets/booking-bg.jpg') center/cover,linear-gradient(90deg,#003366cc 80%,#d32f2fcc 100%);">
    <div class="container booking-grid">
      <div class="booking-text anim-slideup">
        <h2>Book Your Ride</h2>
        <p>
          Experience seamless booking for any business need. Fill in pickup/drop, choose date and time, and enjoy punctual, safe travel with real-time updates and instant support.
        </p>
      </div>
      <form id="pickdrop-form" action="includes/book.php" method="POST" class="booking-form-fields anim-slideup" style="animation-delay:0.2s;">
        <input type="text" name="pickup" id="pickup" placeholder="Pickup Location" autocomplete="off" required>
        <input type="text" name="drop" id="drop" placeholder="Drop Location" autocomplete="off" required>
        <input type="date" name="date" required>
        <input type="time" name="time" required>
        <button type="submit" class="cta-btn">Book Now</button>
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
  </section>

  <!-- FAQ Section (Accordion) -->
  <section class="faq-section anim-fadein" style="background:#fff;">
    <div class="container faq-grid">
      <h2 class="anim-slideup">Frequently Asked Questions</h2>
      <div class="faq-accordion">
        <?php include('includes/faq-cards.php'); ?>
      </div>
    </div>
  </section>

  <!-- Blog Preview -->
  <section class="blog-preview anim-fadein" style="background:linear-gradient(90deg,#fff 60%,#FFD700 100%);">
    <div class="container blog-grid">
      <h2 class="anim-slideup">Latest Insights & News</h2>
      <?php include('includes/blog-cards.php'); ?>
      <a href="blog.php" class="view-all-btn anim-slideup">Read More Blog Posts</a>
    </div>
  </section>

  <!-- Gallery/Partners -->
  <section class="gallery-partners anim-fadein" style="background:#f6f8fa;">
    <div class="container gallery-grid">
      <h2 class="anim-slideup">Our Partners & Gallery</h2>
      <?php include('includes/gallery-cards.php'); ?>
    </div>
  </section>

</main>
<?php include('includes/footer.php'); ?>