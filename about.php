<?php
$pageTitle = "About Us - Monkey Punch Films";
$metaDescription = "Learn more about Monkey Punch Films, a premier video production company and a division of Art+Commerce with global standards in commercial filmmaking.";
$metaKeywords = "About Monkey Punch Films, production company, Art+Commerce, film directors, commercial filmmakers";
$bodyClass = "about-page";
require_once 'includes/header.php';
?>

<main>
  <section class="about-hero">
    <video autoplay="" muted="" loop="" playsinline="" src="assets/videos/smart-water/smart_water.MP4"></video>
    <div class="about-hero-content">
      <div>
        <h1>Welcome to Monkey Punch Films - where ideas meet production value.
          We create commercial ad films, print campaigns and case studies with cinematic execution, sharp storytelling
          and premium visuals.
        </h1>
      </div>
    </div>
  </section>

  <section class="about-content">
    <h2>About Us</h2>
    <div class="about-grid">
      <div class="about-card">
        <p>At Monkey Punch Films, we produce powerful visual storytelling for global brands and creative agencies. Our
          team specializes in commercials, music videos, branded content, and cinematic experiences that captivate
          audiences.</p>
        <p>From concept to final delivery, we handle every aspect of production with meticulous attention to creative
          detail, ensuring each project surpasses expectations.</p>
        <div>
          <h3>Contact</h3>
          <p>Phone: +91 99997 93160</p>
          <p>Email: <a href="mailto:hello@monkeypunchfilms.com">hello@monkeypunchfilms.com</a></p>
        </div>
      </div>

      <div class="about-card">
        <h3>Locations</h3>
        <address>
          <strong>Mumbai</strong><br>
          Kalpataru Vivant South Ridge B,
          <br>
          Apartment 23, South wing B,
          <br>
          opp JVLR, Jogeshwari (East)
          <br>
          Mumbai - 400060
          <!-- <a href="mailto:hello@monkeypunchfilms.com">hello@monkeypunchfilms.com</a> -->
        </address>
      </div>
    </div>
  </section>

  <footer class="about-footer">
    <div class="about-footer-copyright">
      <p>&copy; <?= date("Y") ?> Monkey Punch Films. All rights reserved. | Developed by <a href="https://crescitasoftware.com/" target="_blank" style="color: inherit; font-weight: bold; text-decoration: none;">Crescita Software</a></p>
    </div>
  </footer>
</main>
<?php require_once 'includes/footer.php'; ?>