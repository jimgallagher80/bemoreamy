<?php require_once __DIR__.'/news-lib.php'; ?>
<!doctype html>
<html lang="en-GB">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>BE MORE AMY — FAQs</title>

  <link rel="stylesheet" href="../style.css?=v12" />
<style>.menu-dropdown{max-height:65vh;overflow:auto}</style>
</head>

<body>
  <!-- Sticky Header -->
  <header class="site-header">
    <div class="header-inner">

      <!-- Menu pinned to the far left -->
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

      <!-- Brand block -->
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

  <!-- Page Content -->
  <main class="page">
    <section class="intro" aria-label="FAQs">
      <p><strong>Frequently Asked Questions</strong></p>
      <p><strong>Can I still register?</strong><br>No. The 2026 relay has concluded. Its route, teams, photographs and recorded baton journey are preserved in the archive.</p><p><strong>How can I get involved now?</strong><br><a href="share-story.php">Share a story</a> about a challenge, fundraiser or memory inspired by Amy.</p><p><strong>Can I still donate?</strong><br>See <a href="charities.php">Our charities</a> for fundraising information and links.</p>
    </section>

   
  </main>

  <!-- Menu behaviour -->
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


  <section class="quick-links" aria-label="Quick links">
      <a class="card-link" href="index.html">Home</a>
  
    </section>

  
</body>
</html>
