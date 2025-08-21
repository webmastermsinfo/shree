<?php include('includes/header.php'); ?>
<main class="animated-page">
  <section class="fleet-hero anim-fadein" style="background:linear-gradient(120deg,#003366 60%,#FFD700 100%); color:#fff;">
    <div class="container fleet-hero-grid">
      <div class="fleet-hero-text">
        <h1 class="anim-slideup">Our Fleet</h1>
        <p class="anim-slideup" style="animation-delay:0.2s;">
          Choose from our diverse fleet: luxury sedans, executive SUVs, green vehicles, and multi-seater vans. Every vehicle is maintained to global standards and equipped with modern amenities, GPS, and safety features.
        </p>
      </div>
      <div class="fleet-hero-img anim-slideup" style="animation-delay:0.3s;">
        <img src="assets/fleet-illustration.png" alt="Fleet Vehicles" class="fleet-img-main">
      </div>
    </div>
  </section>
  <section class="fleet-grid anim-fadein" style="background:linear-gradient(90deg,#fff 60%,#e8f0ff 100%); animation-delay:0.4s;">
    <div class="container fleet-cards-grid">
      <?php include('includes/fleet-cards.php'); ?>
    </div>
  </section>
  <section class="fleet-highlights anim-fadein" style="background:#f6f8fa; animation-delay:0.6s;">
    <div class="container highlights-row">
      <?php include('includes/fleet-highlights-cards.php'); ?>
    </div>
  </section>
</main>
<?php include('includes/footer.php'); ?>