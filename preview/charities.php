<?php require_once __DIR__.'/news-lib.php'; ?>
<!doctype html>
<html lang="en-GB">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>BE MORE AMY — Fundraising</title>
<link rel="stylesheet" href="../style.css?v=12">

<style>
.charity-section {
  margin-top: 30px;
  padding: 20px;
  border: 2px solid #000;
  border-radius: 18px;
  background: #fff;
}

.charity-logo {
  display: block;
  margin: 0 auto 16px auto;
  max-height: 90px;
  width: auto;
}

.charity-section h2 {
  margin-top: 0;
}

.charity-section p {
  line-height: 1.6;
}

.justgiving-logo {
  display: block;
  margin: 0 auto 20px auto;
  max-width: 320px;
  width: 100%;
  height: auto;
}

.justgiving-block {
  margin-top: 20px;
  text-align: left;
}

.justgiving-block p {
  text-align: left;
}

.justgiving-link {
  word-break: break-word;
}

.justgiving-qr {
  display: block;
  margin: 0 auto;
  max-width: 220px;
  width: 100%;
  height: auto;
}
</style>
<style>.menu-dropdown{max-height:65vh;overflow:auto}</style>
</head>

<body>

<header class="site-header">
  <div class="header-inner">
    <div class="menu-wrap">
      <button class="menu-button" id="menuBtn">
        <img src="../menu.svg" width="22" height="22" alt="Menu">
      </button>
      <nav class="menu-dropdown" id="site-menu">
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

    <div class="brand">
      <a href="index.html">
        <img class="brand-logo" src="../BMAlogo.svg" width="100" alt="Be More Amy">
      </a>
      <div class="brand-text">
        <div class="brand-line brand-title">BE MORE AMY</div>
        <div class="brand-line brand-subtitle">In memory of Amy</div>
      </div>
    </div>
  </div>
</header>

<main class="page">

<h1>Fundraising</h1>

<p>
We would greatly appreciate any fundraising efforts going towards the charities and organisations that helped Amy and those closest to her throughout her battle with cancer.
</p>

<div class="justgiving-block">
  <a href="https://www.justgiving.com/team/bemoreamy" target="_blank" rel="noopener">
    <img src="../jg_logo_primary_new.png" alt="JustGiving" class="justgiving-logo">
  </a>

  <p>
    The original relay fundraising page is available here –
    <a class="justgiving-link" href="https://www.justgiving.com/team/bemoreamy" target="_blank" rel="noopener">www.justgiving.com/team/bemoreamy</a>
    If the campaign has closed, please visit the charities directly using the links below. You can also share your own fundraising story on Be More Amy.
  </p>

  <a href="https://www.justgiving.com/team/bemoreamy" target="_blank" rel="noopener">
    <img src="../justgiving-qr-code 3.png" alt="JustGiving QR code" class="justgiving-qr">
  </a>
</div>

<!-- Breast Cancer Now -->
<section class="charity-section">

  <a href="https://breastcancernow.org/" target="_blank" rel="noopener">
    <img src="../breast-cancer-now.png" alt="Breast Cancer Now Logo" class="charity-logo">
  </a>

  <h2>Breast Cancer Now</h2>

  <p>
  When Amy was first diagnosed, Breast Cancer Now helped us navigate the immense and life-changing shift that such a diagnosis brings. Their support, resources and guidance provided clarity and reassurance at a time when everything felt uncertain.
  </p>

</section>

<!-- Make 2nds Count -->
<section class="charity-section">

  <a href="https://make2ndscount.co.uk/" target="_blank" rel="noopener">
    <img src="../make-2nds-count.PNG" alt="Make 2nds Count Logo" class="charity-logo">
  </a>

  <h2>Make 2nds Count</h2>

  <p>
  After a two-year period of remission, filled with Ironman training, earning an MBE and running the Fleet Flagship, Amy’s cancer returned as a stage 4 diagnosis. This meant seeking new and innovative treatments. Make 2nds Count played a vital role during this stage, and Amy was passionate about championing their work so that others could benefit as we did.
  </p>

</section>

<!-- Weldmar Hospice -->
<section class="charity-section">

  <a href="https://www.weldmarhospicecare.org/" target="_blank" rel="noopener">
    <img src="../weldmar-hospice.png" alt="Weldmar Hospice Logo" class="charity-logo">
  </a>

  <h2>Weldmar Hospice</h2>

  <p>
  As Amy entered the palliative care stage, Weldmar Hospice provided immeasurable relief and compassionate care in a beautifully calm, peaceful and dignified setting. They made an incredibly difficult period much more bearable for all of us.
  </p>

</section>

<!-- Military vs Cancer -->
<section class="charity-section">

  <a href="https://www.militaryvscancer.com/" target="_blank" rel="noopener">
    <img src="../military-vs-cancer.PNG" alt="Military vs Cancer Logo" class="charity-logo">
  </a>

  <h2>Military vs Cancer</h2>

  <p>
  Supporting serving personnel and their families at every stage of this disease is the small yet powerful charity Military vs Cancer. Their work in advocating for and looking after the military community deserves recognition and support.
  </p>

</section>

  <section class="quick-links" aria-label="Quick links">
      <a class="card-link" href="index.html">Home</a>
  
    </section>

</main>

<script>
document.getElementById("menuBtn").addEventListener("click", function(){
  document.getElementById("site-menu").classList.toggle("open");
});
</script>

  <!-- Fundraising & Social Links -->
<div class="bma-social-footer">
  <a href="https://www.gofundme.com/en-gb" target="_blank" rel="noopener">
    <img src="../bma_gfm_logo.svg" alt="Go Fund Me" class="gfm-logo">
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
