<?php require_once __DIR__.'/news-lib.php'; ?>
<!doctype html>
<html lang="en-GB">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>BE MORE AMY — The Challenge</title>

  <link rel="stylesheet" href="../style.css?v=14" />
<style>.menu-dropdown{max-height:65vh;overflow:auto}</style>
</head>

<body>
  <!-- Sticky Header -->
  <header class="site-header">
    <div class="header-inner">

      <div class="menu-wrap">
        <button
          class="menu-button"
          type="button"
          aria-haspopup="true"
          aria-expanded="false"
          aria-controls="site-menu"
          id="menuBtn"
          title="Menu"
        >
          <img src="../menu.svg" alt="" width="22" height="22" aria-hidden="true" />
          <span class="sr-only">Open menu</span>
        </button>

        <nav class="menu-dropdown" id="site-menu" aria-label="Site menu">
          <a href="index.html">Latest stories</a>
          <a href="share-story.php">Share your story</a>
          <a href="amy.php">About Amy</a>
          <a href="charities.php">Our charities</a>
          <a href="challenge.php">2026 relay — overview</a>
          <a href="route.php">Relay route &amp; legs</a>
          <a href="signup-status.php">Teams and participants</a>
          <a href="tracker.php">Baton journey</a>
          <a href="gallery.php">Relay gallery</a>
          <a href="faqs.php">Event FAQs</a>
          <a href="../wildcat/">Wildcat Hop game</a>
          <a href="contact.php">Contact</a>
        </nav>
      </div>

      <div class="brand" aria-label="Be More Amy header">
        <a class="logo-link" href="index.html" aria-label="Home">
          <img
            class="brand-logo"
            src="../BMAlogo.svg"
            alt="Be More Amy logo"
            width="100"
            height="100"
          />
        </a>

        <div class="brand-text">
          <div class="brand-line brand-title">BE MORE AMY</div>
          <div class="brand-line brand-subtitle">South West Coastal</div>
          <div class="brand-line brand-subtitle">Path Relay Challenge</div>
          <div class="brand-line brand-date">16th to 23rd May 2026</div>
        </div>
      </div>
    </div>
  </header>

  <main class="page">
    <section class="intro" aria-label="The 2026 relay">
<h1>The 2026 South West Coast Path Relay</h1>
<p><strong>16–23 May 2026 · Event archive</strong></p>
<p>The relay brought people together in memory of Cdr Amy Gilmore MBE. The challenge was conceived as a continuous 630-mile journey around the South West Coast Path, split into 68 legs, travelling day and night.</p>
<p>Amy had planned a sabbatical to walk the South West Coast Path herself and raise money for charity after the loss of her father, shortly before she was diagnosed with cancer. During treatment, she found comfort and strength in walking sections of the path with friends and family. The relay carried forward that intention.</p>
<p>The route was planned in reverse of the traditional direction, starting at Studland on 16 May. Amy’s walking sticks formed the baton, handed between teams along the route. The route page preserves planned timings; the baton journey records the updates received during the event.</p>
<p>Registrations have closed. Explore the event archive below, or share a story inspired by Amy’s legacy.</p>
<div class="quick-links"><a class="card-link" href="route.php">Route &amp; legs</a><a class="card-link" href="signup-status.php">Teams</a><a class="card-link" href="tracker.php">Baton journey</a><a class="card-link" href="gallery.php">Photos</a><a class="card-link" href="share-story.php">Share a story</a></div>
</section>

    <section class="quick-links" aria-label="Quick links">
      <a class="card-link" href="index.html">Home</a>
    </section>
    
  </main>

  <script>
    (function () {
      const btn = document.getElementById("menuBtn");
      const menu = document.getElementById("site-menu");

      function closeMenu() {
        menu.classList.remove("open");
        btn.setAttribute("aria-expanded", "false");
      }

      function toggleMenu() {
        const isOpen = menu.classList.toggle("open");
        btn.setAttribute("aria-expanded", String(isOpen));
      }

      btn.addEventListener("click", (e) => {
        e.stopPropagation();
        toggleMenu();
      });

      document.addEventListener("click", () => closeMenu());

      document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeMenu();
      });

      menu.addEventListener("click", (e) => e.stopPropagation());
    })();
  </script>

<div class="bma-social-footer">
  <a href="https://www.justgiving.com/team/bemoreamy" target="_blank" rel="noopener">
    <img src="../bma_gfm_logo.svg" alt="Fundraising" class="gfm-logo">
  </a>
  <a href="https://www.instagram.com/bemoreamy?igsh=MWo2cHZueXE3emttdg%3D%3D&utm_source=qr" target="_blank" rel="noopener">
    <img src="../bma_insta_logo.svg" alt="Instagram">
  </a>
  <a href="https://www.facebook.com/share/1C7sddeFte/?mibextid=wwXIfr" target="_blank" rel="noopener">
    <img src="../bma_fb_logo.svg" alt="Facebook">
  </a>
  <a href="https://www.linkedin.com/company/bemoreamy?_l=en_US" target="_blank" rel="noopener">
    <img src="../bma_linkedin_logo.svg" alt="LinkedIn">
  </a>
</div>
  
</body>
</html>
