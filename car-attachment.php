<?php include('includes/header.php'); ?>
<main class="animated-page">
  <section class="car-attach-hero anim-fadein" style="background:linear-gradient(120deg,#003366 60%,#FFD700 100%); color:#fff;">
    <div class="container car-attach-hero-grid">
      <div class="car-attach-hero-text">
        <h1 class="anim-slideup">Car Attachment Program</h1>
        <p class="anim-slideup" style="animation-delay:0.2s;">
          Grow your earnings and join the Shreeji Link Corporate fleet. Our car attachment program offers vehicle owners an easy way to earn steady income, with professional management, insurance, and hassle-free operations.
        </p>
      </div>
      <div class="car-attach-hero-img anim-slideup" style="animation-delay:0.3s;">
        <img src="assets/car-attach-illustration.png" alt="Car Attachment" class="car-attach-img-main">
      </div>
    </div>
  </section>
  <section class="car-attach-steps anim-fadein" style="background:linear-gradient(90deg,#fff 60%,#e8f0ff 100%); animation-delay:0.4s;">
    <div class="container steps-row">
      <?php include('includes/car-attach-steps-cards.php'); ?>
    </div>
  </section>
  <section class="car-attach-form-section anim-fadein" style="animation-delay:0.6s;">
    <div class="container">
      <h2 class="anim-slideup">Become a Partner</h2>
      <form id="car-attach-form" action="includes/attach.php" method="POST" class="anim-slideup" style="animation-delay:0.8s;">
        <input type="text" name="owner_name" placeholder="Your Name" required>
        <input type="text" name="car_model" placeholder="Car Model" required>
        <input type="text" name="car_number" placeholder="Car Number" required>
        <input type="email" name="owner_email" placeholder="Email" required>
        <input type="tel" name="owner_phone" placeholder="Phone" required>
        <button type="submit" class="cta-btn">Submit</button>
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
</main>
<?php include('includes/footer.php'); ?>