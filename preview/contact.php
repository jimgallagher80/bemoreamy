<?php require_once __DIR__.'/news-lib.php'; ?>
<!doctype html>
<html lang="en-GB">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>BE MORE AMY — Contact</title>

  <link rel="stylesheet" href="../style.css?=v12" />

  <style>
    /* Light page-specific styling to keep form usable while matching the site */
    .contact-wrap {
      margin-top: 10px;
      border: 2px solid #000;
      border-radius: 18px;
      background: #fff;
      padding: 16px;
    }

    .contact-wrap p {
      margin: 0 0 14px 0;
      font-size: 17px;
    }

    .form-grid {
      display: grid;
      gap: 12px;
    }

    .field label {
      display: block;
      font-weight: 700;
      margin: 0 0 6px 0;
      font-size: 14px;
    }

    .field input,
    .field textarea {
      width: 100%;
      padding: 12px 12px;
      border: 2px solid #000;
      border-radius: 14px;
      background: #fff;
      color: #111;
      font-size: 16px;
      line-height: 1.2;
    }

    .field textarea {
      resize: vertical;
      min-height: 140px;
    }

    .help-list {
      margin: 8px 0 0 18px;
    }

    .help-list li {
      margin: 6px 0;
    }

    .check-row {
      display: flex;
      gap: 10px;
      align-items: flex-start;
    }

    .check-row input {
      width: 18px;
      height: 18px;
      margin-top: 2px;
      accent-color: #111;
    }

    .btn {
      width: 100%;
      padding: 14px 14px;
      border-radius: 16px;
      border: 2px solid #000;
      background: #FAEBC8;
      color: #111;
      font-weight: 800;
      font-size: 16px;
      cursor: pointer;
      box-sizing: border-box;
    }

    .btn:disabled {
      opacity: 0.45;
      cursor: not-allowed;
    }

    .small-note {
      font-size: 14px;
      color: rgba(0,0,0,0.70);
      margin: 0 0 12px 0;
    }

    .status {
      display: none;
      margin-top: 10px;
      padding: 12px;
      border-radius: 14px;
      border: 2px solid rgba(0,0,0,0.15);
      background: rgba(0,0,0,0.03);
      font-size: 15px;
    }

    .status strong { font-weight: 800; }

    @media (max-width: 420px) {
      .contact-wrap { padding: 14px; }
    }

    .modal-backdrop {
      position:fixed;
      inset:0;
      background:rgba(0,0,0,.6);
      display:none;
      align-items:center;
      justify-content:center;
      padding:20px;
      z-index: 9999;
    }
    .modal {
      background:#fff;
      border:2px solid #000;
      border-radius:18px;
      padding:16px;
      max-width:600px;
      width:100%;
      box-sizing: border-box;
    }
    .modal button {
      margin-top:10px;
      padding:10px 14px;
      border-radius:14px;
      border:2px solid #000;
      background:#FAEBC8;
      font-weight:800;
      width:100%;
      max-width:100%;
      box-sizing: border-box;
      cursor:pointer;
    }
  </style>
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
          id="menuBtn"
        >
          <img src="../menu.svg" width="22" height="22" alt="Menu" />
        </button>

        <nav class="menu-dropdown" id="site-menu" role="menu">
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

      <!-- Brand -->
      <div class="brand">
        <a href="index.html">
          <img class="brand-logo" src="../BMAlogo.svg" width="100" alt="Be More Amy" />
        </a>
        <div class="brand-text">
          <div class="brand-line brand-title">BE MORE AMY</div>
          <div class="brand-line brand-subtitle">In memory of Amy</div>
        </div>
      </div>

    </div>
  </header>

  <main class="page">
    <h1>Contact</h1>

    <div class="contact-wrap">
      <p>
        Use the form below to contact the team, or email us at <a href="mailto:hello@bemoreamy.com">hello@bemoreamy.com</a>.
      </p>

      <p><strong>The contact form is disabled in this preview. No real messages are sent.</strong></p>
    </div>
  </main>

  <!-- Success modal -->
  <div class="modal-backdrop" id="contactSuccessModal">
    <div class="modal">
      <h2>Message received</h2>
      <p>Thanks for getting in touch. We&#39;ll come back to you as soon as we can.</p>
      <button type="button" id="closeContactSuccess">Close</button>
    </div>
  </div>

  <script>
    (function () {
      // Header menu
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

<!-- Fundraising & Social Links -->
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
