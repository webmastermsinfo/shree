<?php include('includes/header.php'); ?>
<main class="animated-page">
  <section class="services-hero anim-fadein" style="background:linear-gradient(120deg,#003366 60%,#FFD700 100%); color:#fff;">
    <div class="container services-hero-grid">
      <div class="services-hero-text">
        <h1 class="anim-slideup">Our Services</h1>
        <p class="anim-slideup" style="animation-delay:0.2s;">
          We offer a comprehensive suite of mobility services designed for organizations of every size. Each solution is tailored for efficiency, safety, and comfort. From daily commutes to on-demand executive rides, our platform supports every aspect of corporate travel.
        </p>
      </div>
      <div class="services-hero-img anim-slideup" style="animation-delay:0.3s;">
        <img src="assets/services-illustration.png" alt="Corporate Services" class="services-img-main">
      </div>
    </div>
  </section>
  <section class="services-list anim-fadein" style="background:linear-gradient(90deg,#fff 60%,#e8f0ff 100%); animation-delay:0.4s;">
    <div class="container services-grid">
      <?php include('includes/services-cards.php'); ?>
    </div>
  </section>
  <section class="services-features anim-fadein" style="background:#f6f8fa; animation-delay:0.6s;">
    <div class="container features-row">
      <?php include('includes/services-features-cards.php'); ?>
    </div>
  </section>
</main>
<?php include('includes/footer.php'); ?>