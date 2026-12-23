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
    --dg-hero-bg: #f7f8f8;
    --dg-surface-light: #ffffff;
    --dg-surface-muted: #eceef1;
    --dg-surface-process: #eceef2;
    --dg-card-bg: #fbfcfd;
    --dg-card-border: #e2e5ea;
    --dg-table-head: #d8d9db;
    --dg-table-line: #d5d7da;
    --dg-ink-dark: #0b0d10;
    --dg-ink-heading: #111315;
    --dg-ink-title: #141619;
    --dg-ink-body: #5b5f66;
    --dg-ink-muted: #7c8086;
    --dg-accent: #a47e32;
    --dg-accent-deep: #8c6a27;
  }

  .dg-page-shell {
    overflow-x: clip;
  }

  /* ================= 1. HERO SECTION ================= */
  .crypto-forex-hero {
    background-color: var(--dg-hero-bg);
    min-height: 75vh;
    position: relative;
    display: flex;
    align-items: center;
    padding: 3.5rem 0;
    overflow: clip;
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
    color: var(--dg-ink-dark);
    margin-bottom: 1rem;
  }

  .hero-heading .hero-accent {
    display: block;
    color: var(--dg-accent);
    font-weight: 500;
  }

  .hero-description {
    font-size: 0.98rem;
    line-height: 1.62;
    color: #666c75;
    max-width: 455px;
    margin-bottom: 1.5rem;
    font-weight: 400;
  }

  .btn-consultation {
    background-color: var(--dg-accent);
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
    background-color: var(--dg-accent-deep);
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(159, 125, 58, 0.25);
  }

  .hero-banner-visual {
    width: 100%;
    height: auto;
    max-height: 520px;
    object-fit: contain;
    object-position: right center;
    display: block;
  }

  @media (min-width: 992px) {
    .crypto-forex-hero {
      min-height: 75vh;
      padding: 3rem 0;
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

  /* ================= 2. CRYPTO LICENSE COMPOSITE SECTION ================= */
  .dg-ccl-section {
    background-color: var(--dg-surface-light);
    overflow: clip;
  }

  .dg-ccl-canvas {
    position: relative;
    width: 100%;
    max-width: 520px;
    height: 360px;
    margin: 0 auto;
  }

  .dg-ccl-box {
    position: absolute;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 5px;
  }

  .dg-ccl-box-row {
    position: absolute;
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 10px;
  }

  .dg-ccl-box img,
  .dg-ccl-box-row img {
    display: block;
    object-fit: contain;
    mix-blend-mode: multiply;
  }

  .dg-ccl-txt {
    font-size: 0.92rem;
    font-weight: 400;
    line-height: 1.25;
    letter-spacing: -0.01em;
    white-space: nowrap;
  }

  .dg-ccl-gold {
    color: var(--dg-accent);
  }

  .dg-ccl-grey {
    color: var(--dg-ink-muted);
  }

  .dg-ccl-exchange {
    top: 28px;
    left: 24px;
  }
  .dg-ccl-exchange img {
    width: 78px;
    height: auto;
  }

  .dg-ccl-wallet {
    top: 4px;
    left: 174px;
  }
  .dg-ccl-wallet img {
    width: 86px;
    height: auto;
  }

  .dg-ccl-banking {
    top: 120px;
    left: 184px;
  }
  .dg-ccl-banking-icons {
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .dg-ccl-bank-img {
    width: 72px;
    height: auto;
  }
  .dg-ccl-card-img {
    width: 74px;
    height: auto;
  }

  .dg-ccl-compliance {
    top: 170px;
    left: 24px;
  }
  .dg-ccl-compliance img {
    width: 68px;
    height: auto;
  }

  .dg-ccl-jurisdictions {
    top: 218px;
    left: 184px;
  }
  .dg-ccl-jurisdictions img {
    width: 76px;
    height: auto;
  }

  .dg-ccl-corporate {
    top: 322px;
    left: 184px;
  }

  .dg-ccl-heading {
    font-size: clamp(1.65rem, 3vw, 2.35rem);
    font-weight: 700;
    line-height: 1.18;
    letter-spacing: -0.02em;
    color: var(--dg-ink-heading);
    margin-bottom: 18px;
  }

  .dg-ccl-copy {
    font-size: 0.98rem;
    font-weight: 400;
    line-height: 1.75;
    color: var(--dg-ink-muted);
    margin: 0;
  }

  @media (max-width: 575.98px) {
    .dg-ccl-canvas {
      height: 315px;
      transform: scale(0.82);
      transform-origin: top center;
      margin-bottom: -52px;
    }

    .dg-ccl-txt {
      font-size: 0.84rem;
    }

    .dg-ccl-copy {
      font-size: 0.94rem;
      line-height: 1.65;
    }
  }

  /* ================= 3. STATS BELT SECTION ================= */
  .dg-stats-belt {
    background-color: var(--dg-accent);
    color: #ffffff;
    padding: 36px 0;
    overflow: clip;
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
    font-size: clamp(1.65rem, 2.4vw, 2rem);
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
  }

  /* ================= 4. VASP LICENSING CARDS SECTION ================= */
  .dg-vasp-section {
    background-color: var(--dg-surface-muted);
    padding: 64px 0 76px;
    overflow: clip;
  }

  .dg-vasp-heading {
    font-size: clamp(1.65rem, 3vw, 2.3rem);
    font-weight: 700;
    color: var(--dg-ink-heading);
    letter-spacing: -0.02em;
    margin-bottom: 10px;
  }

  .dg-vasp-subtitle {
    font-size: 0.98rem;
    font-weight: 400;
    line-height: 1.5;
    color: var(--dg-ink-muted);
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
    background-color: var(--dg-card-bg);
    border: 1px solid var(--dg-card-border);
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
    color: var(--dg-ink-title);
    margin-bottom: 12px;
  }

  .dg-vasp-divider {
    width: 64px;
    height: 1.5px;
    background-color: var(--dg-accent);
    margin-bottom: 14px;
  }

  .dg-vasp-card-text {
    font-size: 0.9rem;
    font-weight: 400;
    line-height: 1.55;
    color: var(--dg-ink-body);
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

    .dg-vasp-subtitle {
      margin-bottom: 44px;
    }
  }

  @media (max-width: 575.98px) {
    .dg-vasp-section {
      padding: 44px 0 52px;
    }

    .dg-vasp-icon-box {
      left: 20px;
    }

    .dg-vasp-card {
      padding: 52px 20px 24px;
    }
  }

  /* ================= 5. FOREX BROKER SECTION ================= */
  .dg-forex-bg-section {
    position: relative;
    background-color: var(--dg-surface-light);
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
    z-index: 0;
    pointer-events: none;
  }

  .dg-forex-bg-inner {
    position: relative;
    z-index: 1;
  }

  .dg-forex-bg-heading {
    font-size: clamp(1.65rem, 3vw, 2.35rem);
    font-weight: 700;
    line-height: 1.2;
    color: var(--dg-ink-heading);
    letter-spacing: -0.02em;
    margin-bottom: 12px;
  }

  .dg-forex-bg-subtitle {
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: var(--dg-ink-muted);
    margin-bottom: 44px;
  }

  .dg-forex-bg-col-title {
    font-size: 1.02rem;
    font-weight: 700;
    line-height: 1.35;
    color: var(--dg-ink-title);
    margin-bottom: 10px;
  }

  .dg-forex-bg-col-text {
    font-size: 0.92rem;
    font-weight: 400;
    line-height: 1.55;
    color: var(--dg-ink-body);
    margin: 0;
  }

  @media (max-width: 1199.98px) {
    .dg-forex-bg-section {
      background-size: 62% auto;
      padding: 100px 0;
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

    .dg-forex-bg-subtitle {
      margin-bottom: 32px;
    }
  }

  @media (max-width: 575.98px) {
    .dg-forex-bg-section {
      padding: 48px 0 56px;
    }
  }

  /* ================= 6. LICENSING PROCESS SECTION ================= */
  .dg-process-section {
    background-color: var(--dg-surface-process);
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
    font-size: clamp(1.65rem, 3vw, 2.35rem);
    font-weight: 700;
    line-height: 1.2;
    color: var(--dg-ink-heading);
    letter-spacing: -0.02em;
    margin-bottom: 10px;
  }

  .dg-process-subtitle {
    font-size: 0.98rem;
    font-weight: 400;
    line-height: 1.5;
    color: var(--dg-ink-muted);
    margin-bottom: 18px;
  }

  .dg-process-divider {
    width: 72px;
    height: 1.5px;
    background-color: var(--dg-accent);
    margin-bottom: 30px;
  }

  .dg-process-step-num {
    font-size: 1.35rem;
    font-weight: 700;
    line-height: 1.2;
    color: var(--dg-accent);
    margin-bottom: 6px;
  }

  .dg-process-step-title {
    font-size: 1.05rem;
    font-weight: 700;
    line-height: 1.35;
    color: var(--dg-ink-title);
    margin-bottom: 8px;
  }

  .dg-process-step-desc {
    font-size: 0.9rem;
    font-weight: 400;
    line-height: 1.55;
    color: var(--dg-ink-body);
    margin: 0;
  }

  @media (max-width: 991.98px) {
    .dg-process-section {
      padding: 56px 0 64px;
    }

    .dg-process-visual-wrap img {
      max-height: 430px;
    }
  }

  @media (max-width: 575.98px) {
    .dg-process-section {
      padding: 48px 0 56px;
    }

    .dg-process-visual-wrap img {
      max-height: 360px;
    }
  }

  /* ================= 7. JURISDICTION MATRIX SECTION ================= */
  .dg-matrix-section {
    background-color: var(--dg-surface-light);
    padding: 76px 0 84px;
    overflow: clip;
  }

  .dg-matrix-heading {
    font-size: clamp(1.65rem, 3vw, 2.35rem);
    font-weight: 700;
    line-height: 1.2;
    color: var(--dg-ink-heading);
    letter-spacing: -0.02em;
    margin-bottom: 10px;
  }

  .dg-matrix-subtitle {
    font-size: 0.96rem;
    font-weight: 400;
    line-height: 1.5;
    color: var(--dg-ink-muted);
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
    background-color: var(--dg-table-head);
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
    border-bottom: 1px solid var(--dg-table-line);
    vertical-align: middle;
  }

  .dg-matrix-table tbody tr {
    transition: background-color 0.2s ease;
  }

  .dg-matrix-table tbody tr:hover {
    background-color: #faf9f6;
  }

  .dg-capital-badge {
    color: var(--dg-accent);
    font-weight: 700;
    white-space: nowrap;
  }

  @media (max-width: 991.98px) {
    .dg-matrix-section {
      padding: 56px 0 64px;
    }

    .dg-matrix-subtitle {
      margin-bottom: 32px;
    }
  }

  @media (max-width: 575.98px) {
    .dg-matrix-section {
      padding: 48px 0 56px;
    }

    .dg-matrix-table thead th,
    .dg-matrix-table tbody td {
      padding: 13px 14px;
      font-size: 0.88rem;
    }
  }

  /* ================= 8. CTA SECTION ================= */
  .dg-cta-section {
    background-color: var(--dg-surface-muted);
    padding: 100px 0 100px;
    overflow: clip;
  }

  .dg-cta-heading {
    font-size: clamp(1.65rem, 3vw, 2.35rem);
    font-weight: 700;
    line-height: 1.2;
    color: var(--dg-ink-heading);
    letter-spacing: -0.02em;
    margin-bottom: 18px;
  }

  .dg-cta-text {
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.6;
    color: var(--dg-ink-body);
    max-width: 470px;
    margin-bottom: 30px;
  }

  .dg-cta-btn {
    display: inline-block;
    background-color: var(--dg-accent);
    color: #ffffff;
    font-size: 0.92rem;
    font-weight: 500;
    text-decoration: none;
    text-underline-offset: 4px;
    padding: 13px 38px;
    border-radius: 999px;
    border: none;
    transition: background-color 0.25s ease, transform 0.25s ease;
  }

  .dg-cta-btn:hover,
  .dg-cta-btn:focus {
    background-color: var(--dg-accent-deep);
    color: #ffffff;
    transform: translateY(-1px);
  }

  .dg-cta-visual-wrap {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    height: 100%;
    background: transparent;
    background-color: var(--dg-surface-muted);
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

    .dg-cta-btn {
      padding: 12px 30px;
      font-size: 0.88rem;
    }
  }
</style>

<div class="dg-page-shell">
  <!-- Hero Section -->
  <section id="crypto-forex-hero" class="crypto-forex-hero" aria-label="Crypto & Forex Licensing Solution">
    <div class="hero-banner-desktop-wrap d-none d-lg-flex" data-aos="fade-left" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
      <img
        src="<?= $img; ?>/crypto-forex-solution.png"
        alt="Crypto and Forex Licensing Solution — VASP License shield, Bitcoin and Ethereum coins, candlestick chart, FOREX badge, LICENSE documentand BANK building"
        class="hero-banner-visual"
        onerror="this.onerror=null;this.src='https://placehold.co/1200x500/f7f8f8/9f7d3a?text=crypto-forex-solution.png';"
      />
    </div>

    <div class="container position-relative">
      <div class="row align-items-center">
        <div class="col-lg-6 col-xl-5 hero-content-col" data-aos="fade-up" data-aos-duration="700" data-aos-anchor-placement="top-bottom">
          <h1 class="hero-heading">
            Crypto &amp; Forex
            <span class="hero-accent">Licensing Solution</span>
          </h1>
          <p class="hero-description">
            Devotion Global Customer Service Provider offers regulatory registration, VASP approvals, offshore crypto licensing, Forex broker setupsand corporate banking solutions worldwide.
          </p>
          <a href="#consultation" id="requestConsultationBtn" class="btn btn-consultation" role="button">
            Request Consultation
          </a>
        </div>
      </div>

      <div class="hero-banner-mobile-wrap d-lg-none" data-aos="fade-up" data-aos-duration="750" data-aos-delay="100" data-aos-anchor-placement="top-bottom">
        <img
          src="<?= $img; ?>/crypto-forex-solution.png"
          alt="Crypto and Forex Licensing Solution — VASP License shield, Bitcoin and Ethereum coins, candlestick chart, FOREX badge, LICENSE documentand BANK building"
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
            A Cryptocurrency License (or Virtual Asset Service Provider - VASP registration) is a regulatory authorization that permits companies to legally offer crypto exchange services, digital wallet custody, payment processingand token launch solutions. Devotion Global manages end-to-end licensing in leading crypto jurisdictions—including Dubai (VARA), Lithuania, El Salvador, Labuanand offshore regions—providing corporate setup, AML compliance policiesand banking integrations.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Belt Section -->
  <section class="dg-stats-belt">
  <style>
    .dg-stats-belt {
      --belt-bg: #ab8139;
      --belt-surface: rgba(255, 255, 255, 0.11);
      --belt-surface-hover: rgba(255, 255, 255, 0.18);
      --belt-border: rgba(255, 255, 255, 0.24);
      --belt-border-hover: rgba(255, 255, 255, 0.52);
      --belt-accent: #fff3d6;
      position: relative;
      background:
        radial-gradient(circle at 50% 0%, rgba(255, 243, 214, 0.22), transparent 65%),
        linear-gradient(180deg, #b58a40 0%, var(--belt-bg) 100%);
      padding: 34px 0;
      border-top: 1px solid rgba(255, 255, 255, 0.28);
      border-bottom: 1px solid rgba(72, 50, 14, 0.26);
      overflow: hidden;
    }

    .dg-stats-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 16px;
    }

    .dg-stat-block {
      position: relative;
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 16px 18px;
      border-radius: 12px;
      background: var(--belt-surface);
      border: 1px solid var(--belt-border);
      backdrop-filter: blur(4px);
      transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                  border-color 0.32s ease,
                  background-color 0.32s ease,
                  box-shadow 0.32s ease;
    }

    .dg-stat-block:hover {
      transform: translateY(-4px);
      background: var(--belt-surface-hover);
      border-color: var(--belt-border-hover);
      box-shadow: 0 12px 24px rgba(66, 46, 12, 0.2);
    }

    .dg-stat-accent {
      width: 4px;
      align-self: stretch;
      border-radius: 999px;
      background: linear-gradient(180deg, #ffffff, var(--belt-accent));
      flex: 0 0 auto;
    }

    .dg-stat-content {
      min-width: 0;
    }

    .dg-stat-heading {
      font-size: clamp(1.2rem, 1.75vw, 1.55rem);
      font-weight: 800;
      line-height: 1.15;
      letter-spacing: -0.02em;
      color: #ffffff;
      margin-bottom: 4px;
    }

    .dg-stat-caption {
      font-size: 0.82rem;
      line-height: 1.38;
      color: rgba(255, 255, 255, 0.88);
      font-weight: 500;
    }

    @media (max-width: 1199.98px) {
      .dg-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 575.98px) {
      .dg-stats-belt {
        padding: 26px 0;
      }

      .dg-stats-grid {
        grid-template-columns: 1fr;
        gap: 12px;
      }

      .dg-stat-block {
        padding: 14px 16px;
      }
    }
  </style>

  <div class="container">
    <div class="dg-stats-grid">
      <div class="dg-stat-block" data-aos="fade-up" data-aos-delay="0" data-aos-duration="600" data-aos-anchor-placement="top-bottom">
        <span class="dg-stat-accent" aria-hidden="true"></span>
        <div class="dg-stat-content">
          <div class="dg-stat-heading">50+</div>
          <div class="dg-stat-caption">Global Legal Options</div>
        </div>
      </div>

      <div class="dg-stat-block" data-aos="fade-up" data-aos-delay="100" data-aos-duration="600" data-aos-anchor-placement="top-bottom">
        <span class="dg-stat-accent" aria-hidden="true"></span>
        <div class="dg-stat-content">
          <div class="dg-stat-heading">VASP &amp; CASP</div>
          <div class="dg-stat-caption">Regulatory Expertise</div>
        </div>
      </div>

      <div class="dg-stat-block" data-aos="fade-up" data-aos-delay="200" data-aos-duration="600" data-aos-anchor-placement="top-bottom">
        <span class="dg-stat-accent" aria-hidden="true"></span>
        <div class="dg-stat-content">
          <div class="dg-stat-heading">Crypto Banking</div>
          <div class="dg-stat-caption">Fiat &amp; Off-Ramp Setup</div>
        </div>
      </div>

      <div class="dg-stat-block" data-aos="fade-up" data-aos-delay="300" data-aos-duration="600" data-aos-anchor-placement="top-bottom">
        <span class="dg-stat-accent" aria-hidden="true"></span>
        <div class="dg-stat-content">
          <div class="dg-stat-heading">AML/KYC</div>
          <div class="dg-stat-caption">Complete Compliance</div>
        </div>
      </div>
    </div>
  </div>
</section>

  <!-- Cryptocurrency & VASP Licensing Section -->
  <section class="dg-vasp-section">
    <div class="container">
      <div class="text-center" data-aos="fade-up" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
        <h2 class="dg-vasp-heading">Cryptocurrency &amp; VASP Licensing</h2>
        <p class="dg-vasp-subtitle">
          Comprehensive corporate structures designed for Web3, crypto exchangesand digital asset firms.
        </p>
      </div>

      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 align-items-stretch">
        <div class="col" data-aos="fade-up" data-aos-delay="0" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
          <div class="dg-vasp-card-wrap">
            <div class="dg-vasp-icon-box">
              <img src="<?= $img; ?>/VASP-Exchange-License.svg" alt="VASP Exchange License">
            </div>
            <div class="dg-vasp-card">
              <h3 class="dg-vasp-card-title">VASP Exchange<br>License</h3>
              <div class="dg-vasp-divider"></div>
              <p class="dg-vasp-card-text">
                Operate centralized or decentralized crypto spot and derivatives exchanges with compliant order matching, AML monitoringand fiat processing.
              </p>
            </div>
          </div>
        </div>

        <div class="col" data-aos="fade-up" data-aos-delay="80" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
          <div class="dg-vasp-card-wrap">
            <div class="dg-vasp-icon-box">
              <img src="<?= $img; ?>/Digital-Wallet-Custody.svg" alt="Digital Wallet Custody">
            </div>
            <div class="dg-vasp-card">
              <h3 class="dg-vasp-card-title">Digital Wallet<br>Custody</h3>
              <div class="dg-vasp-divider"></div>
              <p class="dg-vasp-card-text">
                Secure regulatory permission to store, manageand safeguard digital asset private keys on behalf of retail and institutional clients.
              </p>
            </div>
          </div>
        </div>

        <div class="col" data-aos="fade-up" data-aos-delay="160" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
          <div class="dg-vasp-card-wrap">
            <div class="dg-vasp-icon-box">
              <img src="<?= $img; ?>/Crypto-Merchant-Off-Ramp.svg" alt="Crypto Merchant & Off-Ramp">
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
              <img src="<?= $img; ?>/Token-Issuance-ICO-STO-Setup.svg" alt="Token Issuance & ICO/STO Setup">
            </div>
            <div class="dg-vasp-card">
              <h3 class="dg-vasp-card-title">Token Issuance &amp;<br>ICO/STO Setup</h3>
              <div class="dg-vasp-divider"></div>
              <p class="dg-vasp-card-text">
                Launch compliant token offerings with legal opinions, whitepaper compliance reviewsand legal token issuer corporate structures.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Forex Broker Licensing Solutions Section -->
  <section class="dg-forex-bg-section">
  <style>
    .dg-forex-bg-section {
      --gold: var(--gold-primary, #c49a45);
      --gold-deep: var(--gold-hover, #a67d2e);
      background-color: #ffffff;
      color: #0b0d10;
      padding: 96px 0 104px;
    }

    /* Left Sticky Summary Column */
    .dg-forex-intro {
      position: sticky;
      top: 96px;
    }

    .dg-forex-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--gold-deep);
      background-color: rgba(196, 154, 69, 0.12);
      border: 1px solid rgba(196, 154, 69, 0.3);
      padding: 6px 12px;
      border-radius: 999px;
      margin-bottom: 16px;
    }

    .dg-forex-bg-heading {
      font-size: clamp(1.8rem, 3vw, 2.4rem);
      font-weight: 700;
      color: #0b0d10;
      letter-spacing: -0.35px;
      line-height: 1.2;
      margin-bottom: 14px;
    }

    .dg-forex-bg-subtitle {
      font-size: 0.98rem;
      line-height: 1.7;
      color: #4b5563;
      margin-bottom: 28px;
    }

    .dg-forex-summary-box {
      background-color: #f8f8fa;
      border: 1px solid #e5e7eb;
      border-left: 3px solid var(--gold);
      border-radius: 14px;
      padding: 20px 22px;
    }

    .dg-forex-summary-label {
      font-size: 0.73rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #6b7280;
      margin-bottom: 6px;
    }

    .dg-forex-summary-copy {
      font-size: 0.88rem;
      line-height: 1.65;
      color: #374151;
      margin: 0 0 16px;
    }

    .dg-forex-pills {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }

    .dg-forex-pills span {
      font-size: 0.76rem;
      font-weight: 600;
      color: #111827;
      background-color: #ffffff;
      border: 1px solid #e2e4ea;
      border-radius: 999px;
      padding: 5px 11px;
    }

    /* Right Track List */
    .dg-forex-tracks {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    .dg-forex-track-card {
      position: relative;
      display: grid;
      grid-template-columns: 72px 1fr;
      align-items: start;
      gap: 20px;
      background-color: #f9f9fb;
      border: 1px solid #e5e7eb;
      border-radius: 16px;
      padding: 26px 26px 30px;
      overflow: hidden;
      transition: transform 0.36s cubic-bezier(0.22, 1, 0.36, 1),
                  box-shadow 0.36s ease,
                  border-color 0.36s ease,
                  background-color 0.36s ease;
    }

    .dg-forex-track-card:hover {
      background-color: #ffffff;
      transform: translateY(-6px);
      border-color: #d4b475;
      box-shadow: 0 16px 34px rgba(15, 23, 42, 0.07);
    }

    .dg-forex-num-badge {
      width: 64px;
      height: 64px;
      border-radius: 14px;
      background-color: #ffffff;
      border: 1px solid rgba(196, 154, 69, 0.35);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--gold-deep);
      transition: background-color 0.35s ease, color 0.35s ease, transform 0.35s ease;
    }

    .dg-forex-track-card:hover .dg-forex-num-badge {
      background-color: var(--gold);
      color: #ffffff;
      transform: scale(1.04);
    }

    .dg-forex-bg-col-title {
      font-size: 1.18rem;
      font-weight: 700;
      color: #0b0d10;
      line-height: 1.3;
      margin: 0 0 8px;
    }

    .dg-forex-bg-col-text {
      font-size: 0.9rem;
      line-height: 1.72;
      color: #4b5563;
      margin: 0;
    }

    /* Centered Bottom Line -> Full Width on Hover */
    .dg-forex-track-bar {
      position: absolute;
      left: 50%;
      bottom: 0;
      transform: translateX(-50%);
      width: 72px;
      height: 3px;
      border-radius: 999px 999px 0 0;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
      transition: width 0.42s cubic-bezier(0.22, 1, 0.36, 1),
                  background 0.35s ease;
    }

    .dg-forex-track-card:hover .dg-forex-track-bar {
      width: 100%;
      border-radius: 0;
      background: var(--gold);
    }

    @media (max-width: 991.98px) {
      .dg-forex-intro {
        position: static;
        margin-bottom: 12px;
      }
    }

    @media (max-width: 575.98px) {
      .dg-forex-bg-section {
        padding: 68px 0 78px;
      }
      .dg-forex-track-card {
        grid-template-columns: 1fr;
        gap: 14px;
        padding: 22px 20px 26px;
      }
      .dg-forex-num-badge {
        width: 48px;
        height: 48px;
        font-size: 0.92rem;
      }
    }
  </style>

  <div class="container dg-forex-bg-inner">
    <div class="row g-5 align-items-start">
      <div class="col-lg-5">
        <div class="dg-forex-intro" data-aos="fade-up" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
          <span class="dg-forex-eyebrow">Global FX Structuring</span>
          <h2 class="dg-forex-bg-heading">Forex Broker Licensing Solutions</h2>
          <p class="dg-forex-bg-subtitle">
            Establish legal credibility across global FX markets with established licenses.
          </p>

          <div class="dg-forex-summary-box">
            <div class="dg-forex-summary-label">Coverage Highlights</div>
            <p class="dg-forex-summary-copy">
              Structured entity setup paired with regulatory readiness, banking pathwaysand trading infrastructure.
            </p>
            <div class="dg-forex-pills">
              <span>VFSC / FSC / FSA</span>
              <span>CySEC / FCA</span>
              <span>MT4 / MT5 / cTrader</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="dg-forex-tracks">
          <div class="dg-forex-track-card" data-aos="fade-up" data-aos-delay="0" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
            <div class="dg-forex-num-badge">01</div>
            <div>
              <h3 class="dg-forex-bg-col-title">Offshore Forex Setup</h3>
              <p class="dg-forex-bg-col-text">
                Fast-track licensing in cost-effective regions like Vanuatu (VFSC), Mauritius (FSC), or Seychelles (FSA) with lower starting capital.
              </p>
            </div>
            <div class="dg-forex-track-bar" aria-hidden="true"></div>
          </div>

          <div class="dg-forex-track-card" data-aos="fade-up" data-aos-delay="80" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
            <div class="dg-forex-num-badge">02</div>
            <div>
              <h3 class="dg-forex-bg-col-title">Tier-1 European Licenses</h3>
              <p class="dg-forex-bg-col-text">
                Secure premium regulatory status with Cyprus (CySEC) or the UK (FCA) for passporting rights across European markets.
              </p>
            </div>
            <div class="dg-forex-track-bar" aria-hidden="true"></div>
          </div>

          <div class="dg-forex-track-card" data-aos="fade-up" data-aos-delay="160" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
            <div class="dg-forex-num-badge">03</div>
            <div>
              <h3 class="dg-forex-bg-col-title">Hybrid Crypto/FX Setup</h3>
              <p class="dg-forex-bg-col-text">
                Integrate MetaTrader/cTrader engines alongside crypto wallet infrastructures to service multi-asset traders.
              </p>
            </div>
            <div class="dg-forex-track-bar" aria-hidden="true"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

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
                We assess your business goals, target countriesand available capital to select the ideal VASP or FX framework.
              </p>
            </div>

            <div class="col" data-aos="fade-up" data-aos-delay="80" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
              <div class="dg-process-step-num">02</div>
              <h3 class="dg-process-step-title">Corporate Structuring</h3>
              <p class="dg-process-step-desc">
                We draft corporate articles, incorporate local operating entitiesand assign local compliance officers or directors.
              </p>
            </div>

            <div class="col" data-aos="fade-up" data-aos-delay="160" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
              <div class="dg-process-step-num">03</div>
              <h3 class="dg-process-step-title">Filing &amp; Compliance</h3>
              <p class="dg-process-step-desc">
                Our regulatory legal team prepares AML/KYC policies, cyber audit documentationand formal regulatory applications.
              </p>
            </div>

            <div class="col" data-aos="fade-up" data-aos-delay="240" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
              <div class="dg-process-step-num">04</div>
              <h3 class="dg-process-step-title">Banking &amp; Integration</h3>
              <p class="dg-process-step-desc">
                Following approval, we setup dedicated corporate accounts, crypto payment railsand platform technology bridges.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Jurisdiction Comparison Matrix Section -->
  <section class="dg-matrix-section">
  <style>
    .dg-matrix-section {
      --gold: var(--gold-primary, #ab8139);
      --gold-deep: var(--gold-hover, #8f6928);
      background-color: #ffffff;
      padding: 90px 0 100px;
    }

    .dg-matrix-heading {
      font-size: clamp(1.75rem, 3vw, 2.35rem);
      font-weight: 700;
      color: #0b0d10;
      margin-bottom: 12px;
      letter-spacing: -0.3px;
    }

    .dg-matrix-subtitle {
      max-width: 600px;
      margin: 0 auto 52px;
      font-size: 0.96rem;
      line-height: 1.65;
      color: #6b7280;
    }

    /* 5-Card Balanced Grid */
    .dg-matrix-grid {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 18px;
    }

    .dg-matrix-card {
      position: relative;
      display: flex;
      flex-direction: column;
      height: 100%;
      background-color: #f9f9fb;
      border: 1px solid #e5e7eb;
      border-radius: 16px;
      padding: 24px 20px 28px;
      overflow: hidden;
      transition: transform 0.36s cubic-bezier(0.22, 1, 0.36, 1),
                  box-shadow 0.36s ease,
                  border-color 0.36s ease,
                  background-color 0.36s ease;
    }

    .dg-matrix-card:hover {
      background-color: #ffffff;
      transform: translateY(-8px);
      border-color: #d4b475;
      box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
    }

    .dg-matrix-card-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 14px;
      flex-wrap: wrap;
    }

    .dg-sector-tag {
      font-size: 0.7rem;
      font-weight: 600;
      color: #374151;
      background-color: #eceae4;
      padding: 4px 9px;
      border-radius: 999px;
      line-height: 1.2;
    }

    .dg-capital-badge {
      font-size: 0.72rem;
      font-weight: 700;
      color: var(--gold-deep);
      background-color: rgba(171, 129, 57, 0.14);
      border: 1px solid rgba(171, 129, 57, 0.32);
      padding: 4px 10px;
      border-radius: 999px;
      white-space: nowrap;
      line-height: 1.2;
    }

    .dg-jur-title {
      font-size: 1.12rem;
      font-weight: 700;
      color: #0b0d10;
      margin: 0 0 16px;
      line-height: 1.3;
    }

    .dg-matrix-specs {
      display: grid;
      gap: 11px;
      padding: 14px 0;
      border-top: 1px solid #e5e7eb;
      border-bottom: 1px solid #e5e7eb;
      margin-bottom: 16px;
    }

    .dg-spec-item {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }

    .dg-spec-label {
      font-size: 0.69rem;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #6b7280;
      font-weight: 600;
    }

    .dg-spec-value {
      font-size: 0.85rem;
      font-weight: 600;
      color: #111827;
      line-height: 1.35;
    }

    /* Visual Capital Meter */
    .dg-meter-wrap {
      margin-top: auto;
    }

    .dg-meter-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 0.75rem;
      color: #6b7280;
      margin-bottom: 6px;
    }

    .dg-meter-head strong {
      color: var(--gold-deep);
      font-weight: 700;
    }

    .dg-meter-track {
      width: 100%;
      height: 6px;
      background-color: #e5e7eb;
      border-radius: 999px;
      overflow: hidden;
    }

    .dg-meter-fill {
      height: 100%;
      border-radius: 999px;
      background: linear-gradient(90deg, #d4b475, var(--gold));
    }

    .dg-meter-low { width: 28%; }
    .dg-meter-moderate { width: 62%; }
    .dg-meter-high { width: 94%; }

    /* Centered Bottom Line -> Full Card Width on Hover */
    .dg-matrix-bar {
      position: absolute;
      left: 50%;
      bottom: 0;
      transform: translateX(-50%);
      width: 72px;
      height: 3px;
      border-radius: 999px 999px 0 0;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
      transition: width 0.42s cubic-bezier(0.22, 1, 0.36, 1),
                  background 0.35s ease;
    }

    .dg-matrix-card:hover .dg-matrix-bar {
      width: 100%;
      border-radius: 0;
      background: var(--gold);
    }

    @media (max-width: 1399.98px) {
      .dg-matrix-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
      }
    }

    @media (max-width: 991.98px) {
      .dg-matrix-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 575.98px) {
      .dg-matrix-section {
        padding: 65px 0 75px;
      }
      .dg-matrix-subtitle {
        margin-bottom: 36px;
      }
      .dg-matrix-grid {
        grid-template-columns: 1fr;
        gap: 14px;
      }
      .dg-matrix-card {
        padding: 22px 20px 26px;
      }
    }
  </style>

  <div class="container">
    <div class="text-center" data-aos="fade-up" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
      <h2 class="dg-matrix-heading">Jurisdiction Comparison Matrix</h2>
      <p class="dg-matrix-subtitle">
        Select the jurisdiction that aligns with your capital requirements and operating timeline.
      </p>
    </div>

    <div class="dg-matrix-grid">
      <div class="dg-matrix-card" data-aos="fade-up" data-aos-delay="120" data-aos-duration="450" data-aos-anchor-placement="top-bottom">
        <div class="dg-matrix-card-top">
          <span class="dg-sector-tag">Crypto</span>
          <span class="dg-capital-badge">Moderate</span>
        </div>
        <h3 class="dg-jur-title">Lithuania</h3>
        <div class="dg-matrix-specs">
          <div class="dg-spec-item">
            <span class="dg-spec-label">License / Status</span>
            <span class="dg-spec-value">VASP / CASP Framework</span>
          </div>
          <div class="dg-spec-item">
            <span class="dg-spec-label">Est. Timeline</span>
            <span class="dg-spec-value">2 – 3 Months</span>
          </div>
        </div>
        <div class="dg-meter-wrap">
          <div class="dg-meter-head">
            <span>Min. Capital</span>
            <strong>Moderate</strong>
          </div>
          <div class="dg-meter-track">
            <div class="dg-meter-fill dg-meter-moderate"></div>
          </div>
        </div>
        <div class="dg-matrix-bar" aria-hidden="true"></div>
      </div>

      <div class="dg-matrix-card" data-aos="fade-up" data-aos-delay="160" data-aos-duration="450" data-aos-anchor-placement="top-bottom">
        <div class="dg-matrix-card-top">
          <span class="dg-sector-tag">Crypto</span>
          <span class="dg-capital-badge">High</span>
        </div>
        <h3 class="dg-jur-title">Dubai (VARA)</h3>
        <div class="dg-matrix-specs">
          <div class="dg-spec-item">
            <span class="dg-spec-label">License / Status</span>
            <span class="dg-spec-value">Virtual Asset Service Provider</span>
          </div>
          <div class="dg-spec-item">
            <span class="dg-spec-label">Est. Timeline</span>
            <span class="dg-spec-value">3 – 5 Months</span>
          </div>
        </div>
        <div class="dg-meter-wrap">
          <div class="dg-meter-head">
            <span>Min. Capital</span>
            <strong>High</strong>
          </div>
          <div class="dg-meter-track">
            <div class="dg-meter-fill dg-meter-high"></div>
          </div>
        </div>
        <div class="dg-matrix-bar" aria-hidden="true"></div>
      </div>

      <div class="dg-matrix-card" data-aos="fade-up" data-aos-delay="200" data-aos-duration="450" data-aos-anchor-placement="top-bottom">
        <div class="dg-matrix-card-top">
          <span class="dg-sector-tag">Crypto / Bitcoin</span>
          <span class="dg-capital-badge">Low</span>
        </div>
        <h3 class="dg-jur-title">El Salvador</h3>
        <div class="dg-matrix-specs">
          <div class="dg-spec-item">
            <span class="dg-spec-label">License / Status</span>
            <span class="dg-spec-value">Digital Asset Service Provider (DASP)</span>
          </div>
          <div class="dg-spec-item">
            <span class="dg-spec-label">Est. Timeline</span>
            <span class="dg-spec-value">2 – 4 Months</span>
          </div>
        </div>
        <div class="dg-meter-wrap">
          <div class="dg-meter-head">
            <span>Min. Capital</span>
            <strong>Low</strong>
          </div>
          <div class="dg-meter-track">
            <div class="dg-meter-fill dg-meter-low"></div>
          </div>
        </div>
        <div class="dg-matrix-bar" aria-hidden="true"></div>
      </div>

      <div class="dg-matrix-card" data-aos="fade-up" data-aos-delay="240" data-aos-duration="450" data-aos-anchor-placement="top-bottom">
        <div class="dg-matrix-card-top">
          <span class="dg-sector-tag">Forex / Crypto Class B</span>
          <span class="dg-capital-badge">Low</span>
        </div>
        <h3 class="dg-jur-title">Vanuatu (VFSC)</h3>
        <div class="dg-matrix-specs">
          <div class="dg-spec-item">
            <span class="dg-spec-label">License / Status</span>
            <span class="dg-spec-value">Financial Dealers License</span>
          </div>
          <div class="dg-spec-item">
            <span class="dg-spec-label">Est. Timeline</span>
            <span class="dg-spec-value">2 – 3 Months</span>
          </div>
        </div>
        <div class="dg-meter-wrap">
          <div class="dg-meter-head">
            <span>Min. Capital</span>
            <strong>Low</strong>
          </div>
          <div class="dg-meter-track">
            <div class="dg-meter-fill dg-meter-low"></div>
          </div>
        </div>
        <div class="dg-matrix-bar" aria-hidden="true"></div>
      </div>

      <div class="dg-matrix-card" data-aos="fade-up" data-aos-delay="280" data-aos-duration="450" data-aos-anchor-placement="top-bottom">
        <div class="dg-matrix-card-top">
          <span class="dg-sector-tag">Forex / Digital Asset</span>
          <span class="dg-capital-badge">Moderate</span>
        </div>
        <h3 class="dg-jur-title">Labuan (LFSA)</h3>
        <div class="dg-matrix-specs">
          <div class="dg-spec-item">
            <span class="dg-spec-label">License / Status</span>
            <span class="dg-spec-value">Money Broking License</span>
          </div>
          <div class="dg-spec-item">
            <span class="dg-spec-label">Est. Timeline</span>
            <span class="dg-spec-value">4 – 6 Months</span>
          </div>
        </div>
        <div class="dg-meter-wrap">
          <div class="dg-meter-head">
            <span>Min. Capital</span>
            <strong>Moderate</strong>
          </div>
          <div class="dg-meter-track">
            <div class="dg-meter-fill dg-meter-moderate"></div>
          </div>
        </div>
        <div class="dg-matrix-bar" aria-hidden="true"></div>
      </div>
    </div>
  </div>
</section>

  <!-- Call To Action Section -->
  <section id="consultation" class="dg-cta-section">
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
</div>

<?php include ROOT_PATH . '/elements/footer.php'; ?>
