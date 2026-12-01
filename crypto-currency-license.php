<?php 
require_once __DIR__ . '/config.php';
include ROOT_PATH . '/elements/header.php';

$imgDir = '/assets/images/crypto-currency-license';
$img    = BASE_URL . BASE_FOLDER . $imgDir;
$obj    = BASE_URL . BASE_FOLDER . '/assets/images/objects';
$faqArt = BASE_URL . BASE_FOLDER . '/assets/images/faq-art.webp';

// Hero / CTA backgrounds: drop your own hero-bg.webp / cta-bg.webp into the folder above and they are used automatically.
$heroFile = file_exists(ROOT_PATH . $imgDir . '/hero-bg.webp?v=' . FILE_VERSISON)
    ? 'hero-bg.webp?v=' . FILE_VERSISON
    : 'hero-bg.svg';

$ctaFile = file_exists(ROOT_PATH . $imgDir . '/cta-bg.webp?v=' . FILE_VERSISON)
    ? 'cta-bg.webp?v=' . FILE_VERSISON
    : 'cta-bg.svg';

?>

<style>
  :root {
    --hero-bg: #f7f8f8;
    --text-dark: #0b0d10;
    --text-body: #666c75;
  }

  /* Standalone Hero Section matching reference layout */
  .crypto-forex-hero {
    background-color: var(--hero-bg);
    min-height: 80vh;
    position: relative;
    display: flex;
    align-items: center;
    padding: 3.5rem 0;
    overflow: hidden;
  }

  .hero-content-col {
    position: relative;
    z-index: 2;
  }

  .hero-heading {
    font-size: clamp(2.1rem, 4vw, 3.35rem);
    font-weight: 500;
    line-height: 1.16;
    letter-spacing: -0.025em;
    color: var(--text-dark);
    margin-bottom: 1rem;
  }

  .hero-heading .hero-accent {
    display: block;
    color: var(--gold-primary);
    font-weight: 500;
  }

  .hero-description {
    font-size: 0.98rem;
    line-height: 1.62;
    color: var(--text-body);
    max-width: 455px;
    margin-bottom: 1.5rem;
    font-weight: 400;
  }

  .btn-consultation {
    background-color: var(--gold-primary);
    color: #ffffff;
    border: none;
    border-radius: 2px;
    padding: 0.65rem 1.35rem;
    font-size: 0.9rem;
    font-weight: 400;
    letter-spacing: 0.01em;
    transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 2px 6px rgba(159, 125, 58, 0.18);
  }

  .btn-consultation:hover,
  .btn-consultation:focus {
    background-color: var(--gold-hover);
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(159, 125, 58, 0.25);
  }

  /* Full-width/right-aligned Banner Image Layer */
  .hero-banner-visual {
    width: 100%;
    height: auto;
    max-height: 520px;
    object-fit: contain;
    object-position: right center;
    display: block;
  }

  /* Desktop overlay alignment so the banner artwork spans cleanly across the canvas like the reference */
  @media (min-width: 992px) {
    .crypto-forex-hero {
      min-height: 80vh;
      padding: 3.5rem 0;
    }

    .hero-banner-desktop-wrap {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      display: flex;
      align-items: center;
      justify-content: flex-end;
    }

    .hero-banner-desktop-wrap .hero-banner-visual {
      width: 100%;
      height: 100%;
      max-height: none;
      object-fit: cover;
      object-position: right center;
    }
  }

  @media (max-width: 991.98px) {
    .crypto-forex-hero {
      padding: 2.5rem 0 2rem;
      min-height: auto;
    }

    .hero-description {
      max-width: 100%;
    }

    .hero-banner-mobile-wrap {
      margin-top: 1.75rem;
    }

    .hero-banner-mobile-wrap .hero-banner-visual {
      object-position: center;
      border-radius: 6px;
    }
  }
</style>

<!-- Hero Section Only (No Header or Footer) -->
<section id="crypto-forex-hero" class="crypto-forex-hero" aria-label="Crypto & Forex Licensing Solution">
  <!-- Desktop Banner Visual (`crypto-forex-solution.jpg`) -->
  <div class="hero-banner-desktop-wrap d-none d-lg-flex" data-aos="fade-left" data-aos-duration="800">
    <img
      src="<?= $img; ?>/crypto-forex-solution.png"
      alt="Crypto and Forex Licensing Solution — VASP License shield, Bitcoin and Ethereum coins, candlestick chart, FOREX badge, LICENSE document, and BANK building"
      class="hero-banner-visual"
      onerror="this.onerror=null;this.src='https://placehold.co/1200x500/f7f8f8/9f7d3a?text=crypto-forex-solution.png';"
    />
  </div>

  <div class="container position-relative">
    <div class="row align-items-center">
      <div class="col-lg-6 col-xl-5 hero-content-col" data-aos="fade-up" data-aos-duration="700">
        <h1 class="hero-heading">
          Crypto &amp; Forex
          <span class="hero-accent">Licensing Solution</span>
        </h1>
        <p class="hero-description">
          Devotion Global Customer Service Provider offers regulatory registration, VASP approvals, offshore crypto licensing, Forex broker setups, and corporate banking solutions worldwide.
        </p>
        <a href="#consultation-request" id="requestConsultationBtn" class="btn btn-consultation" role="button">
          Request Consultation
        </a>
      </div>
    </div>

    <!-- Mobile / Tablet Banner Visual (`crypto-forex-solution.jpg`) -->
    <div class="hero-banner-mobile-wrap d-lg-none" data-aos="fade-up" data-aos-duration="750" data-aos-delay="100">
      <img
        src="<?= $img; ?>/crypto-forex-solution.png"
        alt="Crypto and Forex Licensing Solution — VASP License shield, Bitcoin and Ethereum coins, candlestick chart, FOREX badge, LICENSE document, and BANK building"
        class="hero-banner-visual"
        onerror="this.onerror=null;this.src='https://placehold.co/900x420/f7f8f8/9f7d3a?text=crypto-forex-solution.png';"
      />
    </div>
  </div>
</section>

<!-- Crypto Currency License Section -->
<section class="py-5 bg-white">
  <div class="container py-4 py-lg-5">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-lg-6" data-aos="fade-right" data-aos-duration="700">
        <img src="<?= $img; ?>/crypto-currency-license.png" alt="Crypto Currency License Services" class="img-fluid w-100">
      </div>
      <div class="col-lg-6" data-aos="fade-left" data-aos-duration="700">
        <h2 class="fw-bold fs-1 text-dark mb-4">What is a Crypto Currency License by Devotion Global?</h2>
        <p class="text-secondary fs-6 lh-lg mb-0">
          A Cryptocurrency License (or Virtual Asset Service Provider - VASP registration) is a regulatory authorization that permits companies to legally offer crypto exchange services, digital wallet custody, payment processing, and token launch solutions. Devotion Global manages end-to-end licensing in leading crypto jurisdictions—including Dubai (VARA), Lithuania, El Salvador, Labuan, and offshore regions—providing corporate setup, AML compliance policies, and banking integrations.
        </p>
      </div>
    </div>
  </div>
</section>

<style>
  .dg-stats-belt {
    background-color: #a47e32;
    color: #ffffff;
    padding: 36px 0;
    overflow-x: hidden;
  }

  .dg-stats-grid {
    display: flex;
    flex-wrap: wrap;
    align-items: stretch;
    justify-content: center;
  }

  .dg-stat-block {
    flex: 1 1 220px;
    padding: 8px 36px;
    text-align: left;
    border-right: 1px solid rgba(255, 255, 255, 0.55);
  }

  .dg-stat-block:last-child {
    border-right: none;
  }

  .dg-stat-heading {
    font-size: 2rem;
    font-weight: 700;
    line-height: 1.15;
    margin: 0 0 8px 0;
    color: #ffffff;
  }

  .dg-stat-caption {
    font-size: 0.92rem;
    font-weight: 400;
    line-height: 1.35;
    margin: 0;
    color: rgba(255, 255, 255, 0.94);
  }

  @media (max-width: 991.98px) {
    .dg-stat-block {
      flex: 1 1 45%;
      padding: 14px 24px;
      border-right: none;
    }

    .dg-stat-block:nth-child(odd) {
      border-right: 1px solid rgba(255, 255, 255, 0.45);
    }
  }

  @media (max-width: 575.98px) {
    .dg-stats-belt {
      padding: 28px 0;
    }

    .dg-stat-block {
      flex: 1 1 100%;
      padding: 12px 16px;
      border-right: none !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.35);
    }

    .dg-stat-block:last-child {
      border-bottom: none;
    }

    .dg-stat-heading {
      font-size: 1.65rem;
    }
  }
</style>

<!-- Stats Belt Section -->
<section class="dg-stats-belt">
  <div class="container">
    <div class="dg-stats-grid">
      <div class="dg-stat-block" data-aos="fade-up" data-aos-delay="0" data-aos-duration="600">
        <div class="dg-stat-heading">50+</div>
        <div class="dg-stat-caption">Global Legal<br>Options</div>
      </div>
      <div class="dg-stat-block" data-aos="fade-up" data-aos-delay="100" data-aos-duration="600">
        <div class="dg-stat-heading">VASP &amp; CASP</div>
        <div class="dg-stat-caption">Regulatory<br>Expertise</div>
      </div>
      <div class="dg-stat-block" data-aos="fade-up" data-aos-delay="200" data-aos-duration="600">
        <div class="dg-stat-heading">Crypto Banking</div>
        <div class="dg-stat-caption">Fiat &amp; Off-Ramp<br>Setup</div>
      </div>
      <div class="dg-stat-block" data-aos="fade-up" data-aos-delay="300" data-aos-duration="600">
        <div class="dg-stat-heading">AML/KYC</div>
        <div class="dg-stat-caption">Complete<br>Compliance</div>
      </div>
    </div>
  </div>
</section>

<style>
  .dg-vasp-section {
    background-color: #eceef1;
    padding: 64px 0 76px;
    overflow: clip;
  }

  .dg-vasp-heading {
    font-size: 2.3rem;
    font-weight: 700;
    color: #111315;
    letter-spacing: -0.02em;
    margin-bottom: 10px;
  }

  .dg-vasp-subtitle {
    font-size: 0.98rem;
    font-weight: 400;
    line-height: 1.5;
    color: #7c8086;
    max-width: 560px;
    margin: 0 auto 54px;
  }

  .dg-vasp-card-wrap {
    position: relative;
    padding-top: 52px;
    height: 100%;
    display: flex;
    flex-direction: column;
  }

  .dg-vasp-icon-box {
    position: absolute;
    top: 0;
    left: 24px;
    z-index: 2;
    width: 112px;
    height: 92px;
    display: flex;
    align-items: flex-end;
    justify-content: flex-start;
    pointer-events: none;
  }

  .dg-vasp-icon-box img {
    max-height: 92px;
    width: auto;
    max-width: 100%;
    object-fit: contain;
    display: block;
  }

  .dg-vasp-card {
    background-color: #fbfcfd;
    border: 1px solid #e2e5ea;
    border-radius: 16px;
    padding: 54px 24px 28px;
    flex: 1 1 auto;
    text-align: left;
    box-shadow: 0 2px 10px rgba(17, 19, 21, 0.02);
  }

  .dg-vasp-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    line-height: 1.25;
    color: #141619;
    margin-bottom: 12px;
  }

  .dg-vasp-divider {
    width: 64px;
    height: 1.5px;
    background-color: #a47e32;
    margin-bottom: 14px;
  }

  .dg-vasp-card-text {
    font-size: 0.9rem;
    font-weight: 400;
    line-height: 1.55;
    color: #5b5f66;
    margin: 0;
  }

  @media (max-width: 1199.98px) {
    .dg-vasp-card {
      padding: 54px 20px 26px;
    }
  }

  @media (max-width: 991.98px) {
    .dg-vasp-section {
      padding: 52px 0 60px;
    }

    .dg-vasp-heading {
      font-size: 1.9rem;
    }

    .dg-vasp-subtitle {
      margin-bottom: 44px;
    }
  }

  @media (max-width: 575.98px) {
    .dg-vasp-section {
      padding: 44px 0 52px;
    }

    .dg-vasp-heading {
      font-size: 1.65rem;
    }

    .dg-vasp-icon-box {
      left: 20px;
    }

    .dg-vasp-card {
      padding: 52px 20px 24px;
    }
  }
</style>

<!-- Cryptocurrency & VASP Licensing Section -->
<section class="dg-vasp-section">
  <div class="container">
    <div class="text-center" data-aos="fade-up" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
      <h2 class="dg-vasp-heading">Cryptocurrency &amp; VASP Licensing</h2>
      <p class="dg-vasp-subtitle">
        Comprehensive corporate structures designed for Web3, crypto exchanges, and digital asset firms.
      </p>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 align-items-stretch">
      <div class="col" data-aos="fade-up" data-aos-delay="0" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
        <div class="dg-vasp-card-wrap">
          <div class="dg-vasp-icon-box">
            <img src="<?= $img; ?>/vasp-excange-license.png" alt="VASP Exchange License">
          </div>
          <div class="dg-vasp-card">
            <h3 class="dg-vasp-card-title">VASP Exchange<br>License</h3>
            <div class="dg-vasp-divider"></div>
            <p class="dg-vasp-card-text">
              Operate centralized or decentralized crypto spot and derivatives exchanges with compliant order matching, AML monitoring, and fiat processing.
            </p>
          </div>
        </div>
      </div>

      <div class="col" data-aos="fade-up" data-aos-delay="80" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
        <div class="dg-vasp-card-wrap">
          <div class="dg-vasp-icon-box">
            <img src="<?= $img; ?>/degital-wallet-custody.png" alt="Digital Wallet Custody">
          </div>
          <div class="dg-vasp-card">
            <h3 class="dg-vasp-card-title">Digital Wallet<br>Custody</h3>
            <div class="dg-vasp-divider"></div>
            <p class="dg-vasp-card-text">
              Secure regulatory permission to store, manage, and safeguard digital asset private keys on behalf of retail and institutional clients.
            </p>
          </div>
        </div>
      </div>

      <div class="col" data-aos="fade-up" data-aos-delay="160" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
        <div class="dg-vasp-card-wrap">
          <div class="dg-vasp-icon-box">
            <img src="<?= $img; ?>/crypto-mercant-ramp.png" alt="Crypto Merchant & Off-Ramp">
          </div>
          <div class="dg-vasp-card">
            <h3 class="dg-vasp-card-title">Crypto Merchant<br>&amp; Off-Ramp</h3>
            <div class="dg-vasp-divider"></div>
            <p class="dg-vasp-card-text">
              Obtain processing authorizations to convert digital currencies to fiat cash payments using multi-currency merchant processing integrations.
            </p>
          </div>
        </div>
      </div>

      <div class="col" data-aos="fade-up" data-aos-delay="240" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
        <div class="dg-vasp-card-wrap">
          <div class="dg-vasp-icon-box">
            <img src="<?= $img; ?>/token-issuance-setup.png" alt="Token Issuance & ICO/STO Setup">
          </div>
          <div class="dg-vasp-card">
            <h3 class="dg-vasp-card-title">Token Issuance &amp;<br>ICO/STO Setup</h3>
            <div class="dg-vasp-divider"></div>
            <p class="dg-vasp-card-text">
              Launch compliant token offerings with legal opinions, whitepaper compliance reviews, and legal token issuer corporate structures.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  .dg-forex-bg-section {
    position: relative;
    background-color: #ffffff;
    background-image: url('<?= $img; ?>/Forex-Broker-Licensing-Solutions.png');
    background-repeat: no-repeat;
    background-position: right center;
    background-size: 62% auto;
    padding: 150px 0 150px;
    overflow: clip;
  }

  .dg-forex-bg-section::before {
    content: "";
    position: absolute;
    inset: 0;
    /* background: linear-gradient(
      110deg,
      #ffffff 0%,
      #ffffff 8%,
      rgba(255, 255, 255, 0.88) 50%,
      rgba(255, 255, 255, 0.25) 60%,
      rgba(255, 255, 255, 0.05) 100%
    ); */
    z-index: 0;
    pointer-events: none;
  }

  .dg-forex-bg-inner {
    position: relative;
    z-index: 1;
  }

  .dg-forex-bg-heading {
    font-size: 2.35rem;
    font-weight: 700;
    line-height: 1.2;
    color: #111315;
    letter-spacing: -0.02em;
    margin-bottom: 12px;
  }

  .dg-forex-bg-subtitle {
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: #7c8086;
    margin-bottom: 44px;
  }

  .dg-forex-bg-col-title {
    font-size: 1.02rem;
    font-weight: 700;
    line-height: 1.35;
    color: #141619;
    margin-bottom: 10px;
  }

  .dg-forex-bg-col-text {
    font-size: 0.92rem;
    font-weight: 400;
    line-height: 1.55;
    color: #5b5f66;
    margin: 0;
  }

  @media (max-width: 1199.98px) {
    .dg-forex-bg-section {
      background-size: 62% auto;
    }

    .dg-forex-bg-section::before {
      background: linear-gradient(
        90deg,
        #ffffff 0%,
        #ffffff 54%,
        rgba(255, 255, 255, 0.92) 68%,
        rgba(255, 255, 255, 0.45) 100%
      );
    }
  }

  @media (max-width: 991.98px) {
    .dg-forex-bg-section {
      background-position: center bottom;
      background-size: cover;
      padding: 60px 0 64px;
    }

    .dg-forex-bg-section::before {
      background: rgba(255, 255, 255, 0.92);
    }

    .dg-forex-bg-heading {
      font-size: 1.95rem;
    }

    .dg-forex-bg-subtitle {
      margin-bottom: 32px;
    }
  }

  @media (max-width: 575.98px) {
    .dg-forex-bg-section {
      padding: 48px 0 56px;
    }

    .dg-forex-bg-heading {
      font-size: 1.65rem;
    }
  }
</style>

<!-- Forex Broker Licensing Solutions Section -->
<section class="dg-forex-bg-section">
  <div class="container dg-forex-bg-inner">
    <div class="row">
      <div class="col-lg-8">
        <div data-aos="fade-up" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
          <h2 class="dg-forex-bg-heading">Forex Broker Licensing Solutions</h2>
          <p class="dg-forex-bg-subtitle">
            Establish legal credibility across global FX markets with established licenses.
          </p>
        </div>

        <div class="row row-cols-1 row-cols-sm-3 g-4">
          <div class="col" data-aos="fade-up" data-aos-delay="0" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
            <h3 class="dg-forex-bg-col-title">Offshore Forex Setup</h3>
            <p class="dg-forex-bg-col-text">
              Fast-track licensing in cost-effective regions like Vanuatu (VFSC), Mauritius (FSC), or Seychelles (FSA) with lower starting capital.
            </p>
          </div>

          <div class="col" data-aos="fade-up" data-aos-delay="80" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
            <h3 class="dg-forex-bg-col-title">Tier-1 European Licenses</h3>
            <p class="dg-forex-bg-col-text">
              Secure premium regulatory status with Cyprus (CySEC) or the UK (FCA) for passporting rights across European markets.
            </p>
          </div>

          <div class="col" data-aos="fade-up" data-aos-delay="160" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
            <h3 class="dg-forex-bg-col-title">Hybrid Crypto/FX Setup</h3>
            <p class="dg-forex-bg-col-text">
              Integrate MetaTrader/cTrader engines alongside crypto wallet infrastructures to service multi-asset traders.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  .dg-process-section {
    background-color: #eceef2;
    padding: 72px 0 76px;
    overflow: clip;
  }

  .dg-process-visual-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
  }

  .dg-process-visual-wrap img {
    max-width: 100%;
    max-height: 520px;
    width: auto;
    height: auto;
    object-fit: contain;
    display: block;
  }

  .dg-process-heading {
    font-size: 2.35rem;
    font-weight: 700;
    line-height: 1.2;
    color: #111315;
    letter-spacing: -0.02em;
    margin-bottom: 10px;
  }

  .dg-process-subtitle {
    font-size: 0.98rem;
    font-weight: 400;
    line-height: 1.5;
    color: #7c8086;
    margin-bottom: 18px;
  }

  .dg-process-divider {
    width: 72px;
    height: 1.5px;
    background-color: #a47e32;
    margin-bottom: 30px;
  }

  .dg-process-step-num {
    font-size: 1.35rem;
    font-weight: 700;
    line-height: 1.2;
    color: #a47e32;
    margin-bottom: 6px;
  }

  .dg-process-step-title {
    font-size: 1.05rem;
    font-weight: 700;
    line-height: 1.35;
    color: #141619;
    margin-bottom: 8px;
  }

  .dg-process-step-desc {
    font-size: 0.9rem;
    font-weight: 400;
    line-height: 1.55;
    color: #5b5f66;
    margin: 0;
  }

  @media (max-width: 991.98px) {
    .dg-process-section {
      padding: 56px 0 64px;
    }

    .dg-process-heading {
      font-size: 1.95rem;
    }

    .dg-process-visual-wrap img {
      max-height: 430px;
    }
  }

  @media (max-width: 575.98px) {
    .dg-process-section {
      padding: 48px 0 56px;
    }

    .dg-process-heading {
      font-size: 1.65rem;
    }

    .dg-process-visual-wrap img {
      max-height: 360px;
    }
  }
</style>

<!-- Our Licensing Process Section -->
<section class="dg-process-section">
  <div class="container">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-lg-5" data-aos="fade-right" data-aos-duration="600" data-aos-anchor-placement="top-bottom">
        <div class="dg-process-visual-wrap">
          <img src="<?= $img; ?>/our-licence-process.png" alt="Our Licensing Process Timeline">
        </div>
      </div>

      <div class="col-lg-7">
        <div data-aos="fade-up" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
          <h2 class="dg-process-heading">Our Licensing Process</h2>
          <p class="dg-process-subtitle">
            A streamlined methodology from initial consultation to final operational launch.
          </p>
          <div class="dg-process-divider"></div>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 g-4">
          <div class="col" data-aos="fade-up" data-aos-delay="0" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
            <div class="dg-process-step-num">01</div>
            <h3 class="dg-process-step-title">Jurisdiction Selection</h3>
            <p class="dg-process-step-desc">
              We assess your business goals, target countries, and available capital to select the ideal VASP or FX framework.
            </p>
          </div>

          <div class="col" data-aos="fade-up" data-aos-delay="80" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
            <div class="dg-process-step-num">02</div>
            <h3 class="dg-process-step-title">Corporate Structuring</h3>
            <p class="dg-process-step-desc">
              We draft corporate articles, incorporate local operating entities, and assign local compliance officers or directors.
            </p>
          </div>

          <div class="col" data-aos="fade-up" data-aos-delay="160" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
            <div class="dg-process-step-num">03</div>
            <h3 class="dg-process-step-title">Filing &amp; Compliance</h3>
            <p class="dg-process-step-desc">
              Our regulatory legal team prepares AML/KYC policies, cyber audit documentation, and formal regulatory applications.
            </p>
          </div>

          <div class="col" data-aos="fade-up" data-aos-delay="240" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
            <div class="dg-process-step-num">04</div>
            <h3 class="dg-process-step-title">Banking &amp; Integration</h3>
            <p class="dg-process-step-desc">
              Following approval, we setup dedicated corporate accounts, crypto payment rails, and platform technology bridges.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  .dg-matrix-section {
    background-color: #ffffff;
    padding: 76px 0 84px;
    overflow: clip;
  }

  .dg-matrix-heading {
    font-size: 2.35rem;
    font-weight: 700;
    line-height: 1.2;
    color: #111315;
    letter-spacing: -0.02em;
    margin-bottom: 10px;
  }

  .dg-matrix-subtitle {
    font-size: 0.96rem;
    font-weight: 400;
    line-height: 1.5;
    color: #7c8086;
    margin: 0 auto 42px;
  }

  .dg-matrix-table-wrap {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .dg-matrix-table {
    width: 100%;
    min-width: 720px;
    border-collapse: collapse;
    text-align: left;
  }

  .dg-matrix-table thead th {
    background-color: #d8d9db;
    color: #181a1d;
    font-size: 0.95rem;
    font-weight: 700;
    padding: 15px 20px;
    border: none;
    white-space: nowrap;
  }

  .dg-matrix-table thead th:last-child,
  .dg-matrix-table tbody td:last-child {
    text-align: right;
  }

  .dg-matrix-table tbody td {
    font-size: 0.94rem;
    font-weight: 400;
    line-height: 1.45;
    color: #26292e;
    padding: 17px 20px;
    border-bottom: 1px solid #d5d7da;
    vertical-align: middle;
  }

  .dg-matrix-table tbody tr {
    transition: background-color 0.2s ease;
  }

  .dg-matrix-table tbody tr:hover {
    background-color: #faf9f6;
  }

  .dg-capital-badge {
    color: #a47e32;
    font-weight: 700;
    white-space: nowrap;
  }

  @media (max-width: 991.98px) {
    .dg-matrix-section {
      padding: 56px 0 64px;
    }

    .dg-matrix-heading {
      font-size: 1.95rem;
    }

    .dg-matrix-subtitle {
      margin-bottom: 32px;
    }
  }

  @media (max-width: 575.98px) {
    .dg-matrix-section {
      padding: 48px 0 56px;
    }

    .dg-matrix-heading {
      font-size: 1.65rem;
    }

    .dg-matrix-table thead th,
    .dg-matrix-table tbody td {
      padding: 13px 14px;
      font-size: 0.88rem;
    }
  }
</style>

<!-- Jurisdiction Comparison Matrix Section -->
<section class="dg-matrix-section">
  <div class="container">
    <div class="text-center" data-aos="fade-up" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
      <h2 class="dg-matrix-heading">Jurisdiction Comparison Matrix</h2>
      <p class="dg-matrix-subtitle">
        Select the jurisdiction that aligns with your capital requirements and operating timeline.
      </p>
    </div>

    <div class="dg-matrix-table-wrap" data-aos="fade-up" data-aos-delay="100" data-aos-duration="600" data-aos-anchor-placement="top-bottom">
      <table class="dg-matrix-table">
        <thead>
          <tr>
            <th>Jurisdiction</th>
            <th>Sector</th>
            <th>License / Status</th>
            <th>Est. Timeline</th>
            <th>Min. Capital</th>
          </tr>
        </thead>
        <tbody>
          <tr data-aos="fade-up" data-aos-delay="120" data-aos-duration="450" data-aos-anchor-placement="top-bottom">
            <td>Lithuania</td>
            <td>Crypto</td>
            <td>VASP / CASP Framework</td>
            <td>2 – 3 Months</td>
            <td><span class="dg-capital-badge">Moderate</span></td>
          </tr>
          <tr data-aos="fade-up" data-aos-delay="160" data-aos-duration="450" data-aos-anchor-placement="top-bottom">
            <td>Dubai (VARA)</td>
            <td>Crypto</td>
            <td>Virtual Asset Service Provider</td>
            <td>3 – 5 Months</td>
            <td><span class="dg-capital-badge">High</span></td>
          </tr>
          <tr data-aos="fade-up" data-aos-delay="200" data-aos-duration="450" data-aos-anchor-placement="top-bottom">
            <td>El Salvador</td>
            <td>Crypto / Bitcoin</td>
            <td>Digital Asset Service Provider (DASP)</td>
            <td>2 – 4 Months.</td>
            <td><span class="dg-capital-badge">Low</span></td>
          </tr>
          <tr data-aos="fade-up" data-aos-delay="240" data-aos-duration="450" data-aos-anchor-placement="top-bottom">
            <td>Vanuatu (VFSC)</td>
            <td>Forex / Crypto Class B</td>
            <td>Financial Dealers License</td>
            <td>2 – 3 Months</td>
            <td><span class="dg-capital-badge">Low</span></td>
          </tr>
          <tr data-aos="fade-up" data-aos-delay="280" data-aos-duration="450" data-aos-anchor-placement="top-bottom">
            <td>Labuan (LFSA)</td>
            <td>Forex / Digital Asset</td>
            <td>Money Broking License</td>
            <td>4 – 6 Months</td>
            <td><span class="dg-capital-badge">Moderate</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<style>
  .dg-cta-section {
    background-color: #eceef1;
    padding: 100px 0 100px;
    overflow: clip;
  }

  .dg-cta-heading {
    font-size: 2.35rem;
    font-weight: 700;
    line-height: 1.2;
    color: #111315;
    letter-spacing: -0.02em;
    margin-bottom: 18px;
  }

  .dg-cta-text {
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.6;
    color: #5b5f66;
    max-width: 470px;
    margin-bottom: 30px;
  }

  .dg-cta-btn {
    display: inline-block;
    background-color: #a47e32;
    color: #ffffff;
    font-size: 0.92rem;
    font-weight: 500;
    text-decoration: underline;
    text-underline-offset: 4px;
    padding: 13px 38px;
    border-radius: 999px;
    border: none;
    transition: background-color 0.25s ease, transform 0.25s ease;
  }

  .dg-cta-btn:hover,
  .dg-cta-btn:focus {
    background-color: #8c6a27;
    color: #ffffff;
    transform: translateY(-1px);
  }

  .dg-cta-visual-wrap {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    height: 100%;
    background-color: #eceef1 !important;
    background: transparent;
  }

  .dg-cta-visual-wrap img {
    width: 100%;
    max-width: 600px;
    height: auto;
    object-fit: contain;
    display: block;
    mix-blend-mode: multiply;
    background: transparent;
  }

  @media (max-width: 991.98px) {
    .dg-cta-section {
      padding: 56px 0 64px;
    }

    .dg-cta-heading {
      font-size: 1.95rem;
    }

    .dg-cta-text {
      max-width: 100%;
    }

    .dg-cta-visual-wrap {
      justify-content: center;
      margin-top: 12px;
    }
  }

  @media (max-width: 575.98px) {
    .dg-cta-section {
      padding: 48px 0 56px;
    }

    .dg-cta-heading {
      font-size: 1.65rem;
    }

    .dg-cta-btn {
      padding: 12px 30px;
      font-size: 0.88rem;
    }
  }
</style>

<!-- Call To Action Section -->
<section class="dg-cta-section">
  <div class="container">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-lg-6" data-aos="fade-right" data-aos-duration="550" data-aos-anchor-placement="top-bottom">
        <h2 class="dg-cta-heading">Ready to Launch Your<br>Crypto or Forex Business?</h2>
        <p class="dg-cta-text">
          Contact Devotion Global's compliance and licensing experts to structure your exchange, brokerage, or wallet company today.
        </p>
        <a href="#consultation" class="dg-cta-btn">Consult an Expert Today</a>
      </div>

      <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100" data-aos-duration="600" data-aos-anchor-placement="top-bottom">
        <div class="dg-cta-visual-wrap">
          <img src="<?= $img; ?>/Launch-Your-Crypto-or-Forex-Business.png" alt="Ready to Launch Your Crypto or Forex Business">
        </div>
      </div>
    </div>
  </div>
</section>

<?php include ROOT_PATH . '/elements/footer.php'; ?>
