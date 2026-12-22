<?php require_once __DIR__.'/news-lib.php'; ?>
<!doctype html>
<html lang="en-GB">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>BE MORE AMY — Gallery</title>

  <link rel="stylesheet" href="../style.css?v=12" />

  <style>
    /* Gallery layout (page-local only) */
    .gallery-section { margin-top: 16px; }
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
    }
    @media (min-width: 820px) {
      .gallery-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
      }
    }

    .gallery-card {
      background: #fff;
      border: 1px solid rgba(0,0,0,0.10);
      border-radius: 12px;
      overflow: hidden;
    }

    .gallery-thumb-btn {
      display: block;
      width: 100%;
      padding: 0;
      border: 0;
      background: transparent;
      cursor: pointer;
    }

    /* Make all thumbs the same displayed size */
    .gallery-thumb {
      display: block;
      width: 100%;
      aspect-ratio: 1 / 1;
      height: auto;
      object-fit: cover;
    }

    .gallery-caption {
      padding: 8px 10px 10px 10px;
      font-size: 14px;
      color: rgba(0,0,0,0.85);
      line-height: 1.3;
    }

    .gallery-upload-wrap { margin-top: 18px; }

    .gallery-upload-toggle {
      display: inline-block;
      padding: 10px 14px;
      border-radius: 999px;
      border: 1px solid rgba(0,0,0,0.18);
      background: #fff;
      cursor: pointer;
      font-weight: 700;
      color: #000;
    }

    .gallery-upload {
      margin-top: 12px;
      background: #fff;
      border: 1px solid rgba(0,0,0,0.10);
      border-radius: 16px;
      padding: 14px;
      display: none;
    }
    .gallery-upload.open { display: block; }

    .gallery-upload h3 { margin: 0 0 10px 0; }

    .gallery-form-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 10px;
    }

    .gallery-upload label { display:block; font-weight: 600; margin: 0 0 6px 0; }
    .gallery-upload input[type="text"],
    .gallery-upload input[type="email"],
    .gallery-upload textarea,
    .gallery-upload input[type="file"] {
      width: 100%;
      max-width: 100%;
      display: block;
      box-sizing: border-box;
      padding: 10px;
      border-radius: 10px;
      border: 1px solid rgba(0,0,0,0.18);
      font: inherit;
    }
    .gallery-upload textarea { min-height: 90px; resize: vertical; }
    .gallery-help { font-size: 12px; color: rgba(0,0,0,0.70); margin-top: 6px; }
    .gallery-actions { margin-top: 10px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .gallery-actions button {
      padding: 10px 14px;
      border-radius: 999px;
      border: 1px solid rgba(0,0,0,0.18);
      background: #fff;
      cursor: pointer;
      font-weight: 700;
      color: #000; /* ensure black text */
    }
    .gallery-actions button:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    /* Lightbox */
    .lightbox {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.75);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      padding: 16px;
      box-sizing: border-box;
    }
    .lightbox.open { display: flex; }
    .lightbox-inner {
      position: relative;
      max-width: min(1100px, 96vw);
      max-height: 92vh;
    }
    .lightbox-img {
      display: block;
      max-width: 100%;
      max-height: 92vh;
      border-radius: 12px;
      background: #111;
    }
    .lightbox-close {
      position: absolute;
      top: -10px;
      right: -10px;
      width: 40px;
      height: 40px;
      border-radius: 999px;
      border: 1px solid rgba(255,255,255,0.25);
      background: rgba(0,0,0,0.70);
      color: #fff;
      font-size: 18px;
      cursor: pointer;
      line-height: 40px;
      text-align: centre;
    }
    .lightbox-close span { display:inline-block; transform: translateY(-1px); }
    .lightbox-caption {
      margin-top: 10px;
      color: rgba(255,255,255,0.92);
      font-size: 14px;
      line-height: 1.35;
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

    <section class="intro" aria-label="Gallery">
      <p><strong>Gallery</strong></p>

      <p>
        Photographs from the 2026 relay, preserved as part of the event archive. To share a new memory or photograph, <a href="share-story.php">submit a story</a>.
      </p>
    </section>

    <section class="gallery-section" aria-label="Photo gallery">
      <div id="galleryMsg" class="gallery-help" style="margin-bottom:10px;"></div>
      <div class="gallery-grid" id="galleryGrid" aria-live="polite"></div>
    </section>

    

    <section class="quick-links" aria-label="Quick links">
      <a class="card-link" href="index.html">Home</a>
    </section>
  </main>

  <!-- Lightbox -->
  <div class="lightbox" id="lightbox" aria-hidden="true">
    <div class="lightbox-inner">
      <button class="lightbox-close" id="lightboxClose" type="button" aria-label="Close">
        <span>X</span>
      </button>
      <img class="lightbox-img" id="lightboxImg" alt="">
      <div class="lightbox-caption" id="lightboxCaption"></div>
    </div>
  </div>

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

  <script>
    (function () {
      const grid = document.getElementById('galleryGrid');
      const msg = document.getElementById('galleryMsg');

      const lightbox = document.getElementById('lightbox');
      const lightboxImg = document.getElementById('lightboxImg');
      const lightboxCaption = document.getElementById('lightboxCaption');
      const lightboxClose = document.getElementById('lightboxClose');

      function openLightbox(imageUrl, captionText) {
        lightboxImg.src = imageUrl;
        lightboxImg.alt = captionText ? captionText : 'Gallery photo';
        lightboxCaption.textContent = captionText ? captionText : '';
        lightbox.classList.add('open');
        lightbox.setAttribute('aria-hidden', 'false');
      }

      function closeLightbox() {
        lightbox.classList.remove('open');
        lightbox.setAttribute('aria-hidden', 'true');
        lightboxImg.src = '';
        lightboxCaption.textContent = '';
      }

      lightboxClose.addEventListener('click', closeLightbox);
      lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) closeLightbox();
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeLightbox();
      });

      async function loadGallery() {
        msg.textContent = '';
        grid.innerHTML = '';

        try {
          const res = await fetch('../get_gallery_photos.php');
          const data = await res.json();

          if (!data || !data.success) {
            msg.textContent = 'Gallery is unavailable at the moment.';
            return;
          }

          const photos = Array.isArray(data.photos) ? data.photos : [];
          if (photos.length === 0) {
            msg.textContent = 'No approved photos yet.';
            return;
          }

          photos.forEach(p => {
            const card = document.createElement('div');
            card.className = 'gallery-card';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'gallery-thumb-btn';

            const img = document.createElement('img');
            img.className = 'gallery-thumb';
            img.src = new URL(p.thumb_url, location.origin + '/').href;
            img.alt = p.caption ? p.caption : 'Gallery photo';
            img.loading = 'lazy';

            btn.appendChild(img);

            btn.addEventListener('click', function () {
              openLightbox(new URL(p.image_url, location.origin + '/').href, p.caption || '');
            });

            card.appendChild(btn);

            if (p.caption && String(p.caption).trim() !== '') {
              const cap = document.createElement('div');
              cap.className = 'gallery-caption';
              cap.textContent = p.caption;
              card.appendChild(cap);
            }

            grid.appendChild(card);
          });
        } catch (e) {
          msg.textContent = 'Gallery is unavailable at the moment.';
        }
      }

      loadGallery();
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
