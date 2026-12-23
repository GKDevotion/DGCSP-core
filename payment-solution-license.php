<?php 
require_once __DIR__ . '/config.php';
include ROOT_PATH . '/elements/header.php';

$imgDir = '/assets/images/payment-solution-license';
$img    = BASE_URL . BASE_FOLDER . $imgDir;
$obj    = BASE_URL . BASE_FOLDER . '/assets/images/objects';
$faqArt = BASE_URL . BASE_FOLDER . '/assets/images/faq-art.webp';
?>


<section class="payment-hero-v2 py-5">
    <style>
        /* =========================================
        New Design Template - Hero Banner Section
        ========================================= */
        .payment-hero-v2 {
            background: #ebedf0;
            min-height: 490px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
    
        .hero-v2-title {
            font-size: clamp(2.1rem, 3.8vw, 3.15rem);
            font-weight: 800;
            line-height: 1.15;
            color: var(--brand-dark, #1d1d1f);
            letter-spacing: -0.02em;
        }
    
        .hero-v2-title span {
            color: var(--brand-gold, #b58932);
            display: block;
        }
    
        .hero-v2-desc {
            font-size: 1.02rem;
            line-height: 1.65;
            color: var(--brand-muted, #5c5f66);
            max-width: 490px;
        }
    
        .btn-consultation {
            background-color: var(--brand-gold, #b58932);
            border: 1px solid var(--brand-gold, #b58932);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.72rem 1.75rem;
            border-radius: 3px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }
    
        .btn-consultation:hover,
        .btn-consultation:focus {
            background-color: #9a7224;
            border-color: #9a7224;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(181, 137, 50, 0.25);
        }
    
        /* Right 3D Illustration Blend & Float */
        .payment-solution-license{
            background-color: #ebedf0;
        }
    
        .hero-v2-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            background: transparent;
        }
    
        .hero-v2-visual img {
            max-width: 100%;
            height: auto;
            mix-blend-mode: multiply;
            /* animation: heroFloat 5.5s ease-in-out infinite; */
            background: transparent;
            mix-blend-mode: multiply;
        }
    
        @keyframes heroFloat {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }
    
        @media (max-width: 991.98px) {
            .payment-hero-v2 {
                min-height: auto;
                padding-top: 3.5rem;
                padding-bottom: 3.5rem;
            }
    
            .hero-v2-desc {
                max-width: 100%;
            }
    
            .hero-v2-visual img {
                max-width: 460px;
            }
        }
    </style>
    <div class="container py-lg-3">
        <div class="row align-items-center g-4 g-lg-5">
            <!-- Left Text Content -->
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="850">
                <h1 class="hero-v2-title mb-3">
                    Payment Solution &amp;
                    <span>Financial Licensing</span>
                </h1>

                <p class="hero-v2-desc mb-4">
                    Devotion Global Customer Service Provider authorizes fintech companies, PSPs, Electronic Money Institutions (EMIs), Crypto exchangesand Forex brokerages with global regulatory licenses.
                </p>

                <a href="#contact" class="btn-consultation">
                    Request Consultation
                </a>
            </div>

            <!-- Right 3D Shield & Fintech Illustration -->
            <div class="col-lg-6 text-center payment-solution-license" data-aos="fade-left" data-aos-duration="850">
                <div class="hero-v2-visual">
                    <img src="<?= $img; ?>/payment-solution-license-hero-banner.png" 
                         alt="Payment Solution and Financial Licensing" 
                         class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="about-licensing-v2 py-5">
    <style>
        /* =========================================
        About Licensing V2 - Scattered 3D Ecosystem
        ========================================= */
        .about-licensing-v2 {
            background-color: #ffffff;
            position: relative;
            overflow: hidden;
        }
    
        .about-v2-title {
            font-size: clamp(1.9rem, 3.2vw, 2.6rem);
            font-weight: 800;
            line-height: 1.22;
            color: var(--brand-dark, #1d1d1f);
            letter-spacing: -0.02em;
        }
    
        .about-v2-desc {
            font-size: 1rem;
            line-height: 1.75;
            color: var(--brand-muted, #5c5f66);
        }
    
        /* Left Interactive 3D Icon Canvas */
        .ecosystem-canvas {
            position: relative;
            width: 100%;
            max-width: 560px;
            height: 440px;
            margin: 0 auto;
        }
    
        .eco-item {
            position: absolute;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: transform 0.35s ease;
        }
    
        .eco-item img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            mix-blend-mode: multiply;
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
    
        .eco-item:hover img {
            transform: scale(1.12) translateY(-5px);
        }
    
        .eco-label {
            font-size: 0.92rem;
            font-weight: 500;
            color: var(--brand-muted, #5c5f66);
            line-height: 1.35;
            white-space: nowrap;
        }
    
        .eco-label.gold {
            color: var(--brand-gold, #b58932);
            font-weight: 600;
        }
    
        /* 1. Top-Left Gold Tag */
        .eco-tag-top-left {
            top: 38px;
            left: 24px;
            animation: ecoFloatA 5.5s ease-in-out infinite;
        }
    
        /* 2. Regulatory Filing (Top Center) */
        .eco-filing {
            top: 6px;
            left: 195px;
            animation: ecoFloatB 6s ease-in-out infinite;
        }
    
        .eco-filing .eco-label {
            position: absolute;
            top: -25px;
            left: 125px;
            font-size: 1.2rem;
        }
    
        /* 3. Corporate Structuring (Mid Left) */
        .eco-corporate {
            top: 108px;
            left: 12px;
            animation: ecoFloatB 5.8s ease-in-out infinite;
        }
    
        .eco-corporate .eco-label {
            margin-top: 0.65rem;
            font-size: 1.08rem;
        }
    
        /* 4. PCI-DSS Compliance Guidance (Center) */
        .eco-pci {
            top: 155px;
            left: 265px;
            animation: ecoFloatA 6.2s ease-in-out infinite;
        }
    
        .eco-pci .eco-label {
            position: absolute;
            top: 16px;
            left: 94px;
        }
    
        /* 5. Hierarchy / Org Node (Mid Right - Bootstrap Icon) */
        .eco-hierarchy {
            top: 50px;
            right: 80px;
            animation: ecoFloatA 5.4s ease-in-out infinite;
        }
    
        .eco-hierarchy-box {
            width: 76px;
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.9rem;
            color: #162b44;
            filter: drop-shadow(0 6px 12px rgba(181, 137, 50, 0.25));
            transition: transform 0.35s ease;
        }
    
        .eco-hierarchy:hover .eco-hierarchy-box {
            transform: scale(1.1);
            color: var(--brand-gold, #b58932);
        }
    
        /* 6. Correspondent Bank (Bottom Left) */
        .eco-bank {
            bottom: 22px;
            left: 95px;
            animation: ecoFloatA 6.4s ease-in-out infinite;
        }
    
        .eco-bank .eco-label {
            margin-top: 0.55rem;
            font-size: 1.05rem;
        }
    
        /* 7. Physical Substance (Bottom Center-Right) */
        .eco-substance {
            bottom: 75px;
            left: 320px;
            animation: ecoFloatB 5.6s ease-in-out infinite;
        }
    
        .eco-substance .eco-label {
            position: absolute;
            top: 14px;
            left: 92px;
        }
    
        @keyframes ecoFloatA {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-7px); }
        }
    
        @keyframes ecoFloatB {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(7px); }
        }
    
        /* Responsive Grid Fallback for Tablet & Mobile */
        @media (max-width: 1199.98px) {
            .ecosystem-canvas {
                transform: scale(0.9);
                transform-origin: center center;
            }
        }
    
        @media (max-width: 767.98px) {
            .ecosystem-canvas {
                height: auto;
                transform: none;
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 1.25rem;
            }
    
            .eco-tag-top-left {
                grid-column: 1 / -1;
                position: relative;
                top: auto;
                left: auto;
                animation: none;
            }
    
            .eco-item {
                position: relative;
                top: auto !important;
                bottom: auto !important;
                left: auto !important;
                right: auto !important;
                background: #fcfaf7;
                border: 1px solid #f0e8d8;
                border-radius: 14px;
                padding: 1rem 0.75rem;
                animation: none;
            }
    
            .eco-item img {
                width: 66px;
                height: 66px;
            }
    
            .eco-item .eco-label {
                position: static !important;
                margin-top: 0.6rem !important;
                font-size: 0.88rem !important;
                white-space: normal;
            }
        }
    </style>
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <!-- Left Side: Child Images Ecosystem with AOS -->
            <div class="col-lg-6">
                <div class="ecosystem-canvas">
                    <!-- Top Left Subtitle -->
                    <div class="eco-tag-top-left" data-aos="fade-down" data-aos-delay="100">
                        <span class="eco-label gold">Payment Solution License</span>
                    </div>

                    <!-- Regulatory Filing -->
                    <div class="eco-item eco-filing" data-aos="zoom-in" data-aos-delay="150">
                        <img src="<?= $img; ?>/regular-filing.png" alt="Regulatory filing">
                        <span class="eco-label">Regulatory filing</span>
                    </div>

                    <!-- Corporate Structuring -->
                    <div class="eco-item eco-corporate" data-aos="fade-right" data-aos-delay="220">
                        <img src="<?= $img; ?>/corporate-structuring.png" alt="Corporate structuring">
                        <span class="eco-label">Corporate structuring</span>
                    </div>

                    <!-- Governance Structure Node -->
                    <div class="eco-item eco-hierarchy" data-aos="fade-left" data-aos-delay="280">
                        <!-- <div class="eco-hierarchy-box">
                            <i class="bi bi-diagram-3-fill"></i>
                        </div> -->
                        <img src="<?= $img; ?>/multi-level-group.png" alt="Regulatory filing">
                    </div>

                    <!-- PCI-DSS Compliance Guidance -->
                    <div class="eco-item eco-pci" data-aos="zoom-in" data-aos-delay="340">
                        <img src="<?= $img; ?>/pci-dss-guidelince.png" alt="PCI-DSS compliance guidance">
                        <span class="eco-label gold">PCI-DSS compliance <br>guidance</span>
                    </div>

                    <!-- Physical Substance -->
                    <div class="eco-item eco-substance" data-aos="fade-left" data-aos-delay="400">
                        <img src="<?= $img; ?>/physical-substane.png" alt="Physical substance">
                        <span class="eco-label">Physical substance</span>
                    </div>

                    <!-- Correspondent Bank -->
                    <div class="eco-item eco-bank" data-aos="fade-up" data-aos-delay="460">
                        <img src="<?= $img; ?>/swift-access.png" alt="Correspondent bank">
                        <span class="eco-label gold">Correspondent bank</span>
                    </div>
                </div>
            </div>

            <!-- Right Side: Content Column -->
            <div class="col-lg-6" data-aos="fade-left" data-aos-duration="850">
                <h2 class="about-v2-title mb-4">
                    What is a Payment Solution<br>
                    License by Devotion Global?
                </h2>

                <p class="about-v2-desc mb-0">
                    A Payment Solution License (such as a PSP, EMI, PI, or Money Transmitter License) allows companies to process online merchant transactions, issue electronic money/IBANs, provide e-walletsand facilitate international cross-border fund transfers legally. Devotion Global delivers complete turnkey setups including corporate structuring, regulatory filing, physical substance, PCI-DSS compliance guidanceand correspondent bank integrations globally.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="licensing-stats-banner">
  <style>
    /* =========================================
       Key Highlights / Stats Banner Section
       ========================================= */
    .licensing-stats-banner {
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
      color: #ffffff;
      padding: 34px 0;
      border-top: 1px solid rgba(255, 255, 255, 0.28);
      border-bottom: 1px solid rgba(72, 50, 14, 0.26);
      overflow: hidden;
    }

    .licensing-stats-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 16px;
    }

    .stat-highlight-item {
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

    .stat-highlight-item:hover {
      transform: translateY(-4px);
      background: var(--belt-surface-hover);
      border-color: var(--belt-border-hover);
      box-shadow: 0 12px 24px rgba(66, 46, 12, 0.2);
    }

    .stat-highlight-accent {
      width: 4px;
      align-self: stretch;
      border-radius: 999px;
      background: linear-gradient(180deg, #ffffff, var(--belt-accent));
      flex: 0 0 auto;
    }

    .stat-highlight-content {
      min-width: 0;
    }

    .stat-highlight-title {
      font-size: clamp(1.2rem, 1.75vw, 1.55rem);
      font-weight: 800;
      line-height: 1.15;
      letter-spacing: -0.02em;
      color: #ffffff;
      margin-bottom: 4px;
    }

    .stat-highlight-desc {
      font-size: 0.84rem;
      line-height: 1.38;
      color: rgba(255, 255, 255, 0.9);
      font-weight: 500;
      margin-bottom: 0;
    }

    @media (max-width: 1199.98px) {
      .licensing-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 575.98px) {
      .licensing-stats-banner {
        padding: 26px 0;
      }

      .licensing-stats-grid {
        grid-template-columns: 1fr;
        gap: 12px;
      }

      .stat-highlight-item {
        padding: 14px 16px;
      }
    }
  </style>

  <div class="container">
    <div class="licensing-stats-grid">
      <!-- Item 1 -->
      <div class="stat-highlight-item" data-aos="fade-up" data-aos-delay="100" data-aos-duration="700">
        <span class="stat-highlight-accent" aria-hidden="true"></span>
        <div class="stat-highlight-content">
          <h3 class="stat-highlight-title">PSP &amp; EMI</h3>
          <p class="stat-highlight-desc">Fintech Approvals</p>
        </div>
      </div>

      <!-- Item 2 -->
      <div class="stat-highlight-item" data-aos="fade-up" data-aos-delay="200" data-aos-duration="700">
        <span class="stat-highlight-accent" aria-hidden="true"></span>
        <div class="stat-highlight-content">
          <h3 class="stat-highlight-title">60+</h3>
          <p class="stat-highlight-desc">Global Regulators</p>
        </div>
      </div>

      <!-- Item 3 -->
      <div class="stat-highlight-item" data-aos="fade-up" data-aos-delay="300" data-aos-duration="700">
        <span class="stat-highlight-accent" aria-hidden="true"></span>
        <div class="stat-highlight-content">
          <h3 class="stat-highlight-title">IBAN &amp; Clearing</h3>
          <p class="stat-highlight-desc">Banking Integrations</p>
        </div>
      </div>

      <!-- Item 4 -->
      <div class="stat-highlight-item" data-aos="fade-up" data-aos-delay="400" data-aos-duration="700">
        <span class="stat-highlight-accent" aria-hidden="true"></span>
        <div class="stat-highlight-content">
          <h3 class="stat-highlight-title">PCI &amp; AML</h3>
          <p class="stat-highlight-desc">Turnkey Compliance</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="fintech-licensing-v2">
  <style>
    .fintech-licensing-v2 {
      --gold: var(--brand-gold, var(--gold-primary, #b58932));
      background-color: #eaecf1;
      padding: 90px 0 100px;
      position: relative;
      overflow: hidden;
    }

    .fl-v2-header {
      text-align: center;
      /* max-width: 560px; */
      margin: 0 auto 50px;
    }

    .fl-v2-title {
      font-size: clamp(1.85rem, 3.1vw, 2.45rem);
      font-weight: 800;
      color: #0b0c10;
      letter-spacing: -0.02em;
      margin-bottom: 12px;
    }

    .fl-v2-subtitle {
      font-size: 0.96rem;
      line-height: 1.65;
      color: #6b707b;
      margin: 0 auto;
    }

    .fl-v2-card {
      position: relative;
      display: flex;
      flex-direction: column;
      height: 100%;
      background-color: #ffffff;
      border: 1px solid #e1e4ea;
      border-radius: 16px;
      padding: 28px 24px 34px;
      overflow: hidden;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.035);
      transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1),
                  box-shadow 0.38s ease,
                  border-color 0.38s ease;
    }

    .fl-v2-card:hover {
      transform: translateY(-8px);
      border-color: #d4b475;
      box-shadow: 0 20px 40px rgba(15, 23, 42, 0.09);
    }

    /* Top Row: Title Left, SVG Icon Right */
    .fl-v2-top {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 14px;
      margin-bottom: 18px;
    }

    .fl-v2-card h4 {
      flex: 1 1 auto;
      font-size: 1.16rem;
      font-weight: 700;
      line-height: 1.32;
      color: #111318;
      margin: 0;
      transition: color 0.3s ease;
    }

    .fl-v2-card:hover h4 {
      color: var(--gold);
    }

    .fl-v2-icon-wrap {
      flex: 0 0 58px;
      width: 58px;
      height: 58px;
      border-radius: 14px;
      /* background-color: #f7f4ec; */
      border: 1px solid rgba(181, 137, 50, 0.24);
      display: flex;
      align-items: center;
      justify-content: center;
      /* padding: 10px; */
      pointer-events: none;
      transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1),
                  background-color 0.35s ease,
                  border-color 0.35s ease;
    }

    .fl-v2-icon-wrap img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      filter: drop-shadow(0 4px 8px rgba(15, 30, 54, 0.08));
    }

    .fl-v2-card:hover .fl-v2-icon-wrap {
      transform: translateY(-3px) scale(1.06);
      background-color: #efe7d4;
      border-color: rgba(181, 137, 50, 0.52);
    }

    .fl-v2-card p {
      flex: 1 1 auto;
      font-size: 1rem;
      line-height: 1.7;
      color: #4f545e;
      margin: 0;
    }

    /* Bottom Line: Centered Default -> Full Card Width on Hover */
    .fl-v2-divider {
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

    .fl-v2-card:hover .fl-v2-divider {
      width: 100%;
      border-radius: 0;
      background: var(--gold);
    }

    @media (max-width: 575.98px) {
      .fintech-licensing-v2 {
        padding: 65px 0 75px;
      }
      .fl-v2-header {
        margin-bottom: 40px;
      }
      .fl-v2-card {
        padding: 24px 20px 30px;
      }
      .fl-v2-icon-wrap {
        flex-basis: 50px;
        width: 50px;
        height: 50px;
        padding: 8px;
      }
    }
  </style>

  <div class="container">
    <!-- Section Header -->
    <div class="fl-v2-header" data-aos="fade-down" data-aos-duration="750">
      <h2 class="fl-v2-title">Payment Solution &amp; Fintech Licensing</h2>
      <p class="fl-v2-subtitle">
        Legal infrastructure tailored for payment gateways, money remittersand digital banks.
      </p>
    </div>

    <!-- 4-Column Cards Grid -->
    <div class="row g-4 align-items-stretch">
      <!-- Card 1: PSP -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
        <div class="fl-v2-card">
          <div class="fl-v2-top">
            <h4>Payment Service<br>Provider (PSP)</h4>
            <div class="fl-v2-icon-wrap">
              <img src="<?= $img; ?>/Payment-Service-Provider-PSP.svg" alt="Payment Service Provider (PSP)">
            </div>
          </div>
          <p>
            Process credit card transactions and alternative payment methods (APMs) for high-risk and low-risk merchant accounts globally.
          </p>
          <div class="fl-v2-divider" aria-hidden="true"></div>
        </div>
      </div>

      <!-- Card 2: EMI -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="220" data-aos-duration="800">
        <div class="fl-v2-card">
          <div class="fl-v2-top">
            <h4>Electronic Money<br>Institution (EMI)</h4>
            <div class="fl-v2-icon-wrap">
              <img src="<?= $img; ?>/Electronic-Money-Institution-EMI.svg" alt="Electronic Money Institution (EMI)">
            </div>
          </div>
          <p>
            Issue e-money, create multi-currency virtual IBANs, offer prepaid cardsand operate digital wallet accounts for retail and business clients.
          </p>
          <div class="fl-v2-divider" aria-hidden="true"></div>
        </div>
      </div>

      <!-- Card 3: PI -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="340" data-aos-duration="800">
        <div class="fl-v2-card">
          <div class="fl-v2-top">
            <h4>Payment<br>Institution (PI)</h4>
            <div class="fl-v2-icon-wrap">
              <img src="<?= $img; ?>/Payment-Institution-PI.svg" alt="Payment Institution (PI)">
            </div>
          </div>
          <p>
            Authorize money remittance, direct debits, credit transfersand account information services (Open Banking / PSD2 standard).
          </p>
          <div class="fl-v2-divider" aria-hidden="true"></div>
        </div>
      </div>

      <!-- Card 4: MTL -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="460" data-aos-duration="800">
        <div class="fl-v2-card">
          <div class="fl-v2-top">
            <h4>Money Transmitter<br>License (MTL)</h4>
            <div class="fl-v2-icon-wrap">
              <img src="<?= $img; ?>/Money-Transmitter-License-MTL.svg" alt="Money Transmitter License (MTL)">
            </div>
          </div>
          <p>
            Secure regulatory permission for cross-border money transfers, peer-to-peer payout solutionsand currency conversion operations.
          </p>
          <div class="fl-v2-divider" aria-hidden="true"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="crypto-vasp-v2 py-5">
  <style>
    /* =========================================
       Cryptocurrency & VASP Licensing V2 Section
       ========================================= */
    .crypto-vasp-v2 {
      --gold: var(--brand-gold, var(--gold-primary, #b58932));
      --gold-deep: var(--gold-hover, #936b22);
      position: relative;
      background-color: #ffffff;
      padding: 92px 0 100px;
      overflow: hidden;
    }

    .vasp-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--gold-deep);
      background-color: rgba(181, 137, 50, 0.12);
      border: 1px solid rgba(181, 137, 50, 0.28);
      padding: 6px 12px;
      border-radius: 999px;
      margin-bottom: 14px;
    }

    .vasp-v2-title {
      font-size: clamp(1.9rem, 3.1vw, 2.5rem);
      font-weight: 800;
      color: #0b0c10;
      letter-spacing: -0.02em;
      line-height: 1.18;
    }

    .vasp-v2-subtitle {
      font-size: 1rem;
      line-height: 1.65;
      color: #6b707b;
      max-width: 560px;
    }

    /* 3 Feature Sub-Cards */
    .vasp-feature-block {
      position: relative;
      display: flex;
      flex-direction: column;
      height: 100%;
      padding: 22px 20px 26px;
      border-radius: 14px;
      background-color: #f9f9fb;
      border: 1px solid #e5e7eb;
      overflow: hidden;
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                  box-shadow 0.35s ease,
                  border-color 0.35s ease,
                  background-color 0.35s ease;
    }

    .vasp-feature-block:hover {
      transform: translateY(-6px);
      background-color: #ffffff;
      border-color: #d4b475;
      box-shadow: 0 16px 32px rgba(15, 23, 42, 0.07);
    }

    .vasp-feature-num {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 34px;
      height: 34px;
      border-radius: 10px;
      font-size: 0.8rem;
      font-weight: 700;
      color: var(--gold-deep);
      background-color: rgba(181, 137, 50, 0.14);
      border: 1px solid rgba(181, 137, 50, 0.28);
      margin-bottom: 14px;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .vasp-feature-block:hover .vasp-feature-num {
      background-color: var(--gold);
      color: #ffffff;
    }

    .vasp-feature-block h5 {
      font-size: 1rem;
      font-weight: 700;
      line-height: 1.35;
      color: #111318;
      margin-bottom: 8px;
      transition: color 0.3s ease;
    }

    .vasp-feature-block:hover h5 {
      color: var(--gold-deep);
    }

    .vasp-feature-block p {
      font-size: 0.85rem;
      line-height: 1.65;
      color: #5b616e;
      margin-bottom: 0;
    }

    .vasp-feature-bar {
      position: absolute;
      left: 50%;
      bottom: 0;
      transform: translateX(-50%);
      width: 56px;
      height: 3px;
      border-radius: 999px 999px 0 0;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
      transition: width 0.4s cubic-bezier(0.22, 1, 0.36, 1), background 0.3s ease;
    }

    .vasp-feature-block:hover .vasp-feature-bar {
      width: 100%;
      border-radius: 0;
      background: var(--gold);
    }

    /* Right Side Vector Div */
    .vasp-visual-col {
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .vasp-vector-box {
      width: 100%;
      border-radius: 20px;
      /* background:
        radial-gradient(circle at 75% 20%, rgba(181, 137, 50, 0.14), transparent 55%),
        #f7f7f9;
      border: 1px solid #e4e6ec;
      padding: 24px; */
      display: flex;
      align-items: center;
      justify-content: center;
      transition: border-color 0.35s ease, box-shadow 0.35s ease, transform 0.35s ease;
    }

    .vasp-vector-box:hover {
      border-color: #d4b475;
      /* box-shadow: 0 18px 36px rgba(15, 23, 42, 0.07); */
      transform: translateY(-4px);
    }

    .vasp-vector-box svg {
      width: 100%;
      max-width: 440px;
      height: auto;
      display: block;
    }

    @media (max-width: 575.98px) {
      .crypto-vasp-v2 {
        padding: 68px 0 76px;
      }
      .vasp-feature-block {
        padding: 20px 18px 24px;
      }
      .vasp-vector-box {
        padding: 16px;
      }
    }
  </style>

  <div class="container py-lg-3">
    <div class="row align-items-center g-4 g-lg-5">
      <!-- Left Content Column -->
      <div class="col-lg-7" data-aos="fade-right" data-aos-duration="850">
        <span class="vasp-eyebrow">Digital Asset Governance</span>
        <h2 class="vasp-v2-title mb-2">Cryptocurrency &amp; VASP Licensing</h2>

        <p class="vasp-v2-subtitle mb-4 pb-lg-2">
          Regulatory frameworks for digital asset exchanges, Web3 companiesand custodians.
        </p>

        <!-- 3-Column Feature Breakdown -->
        <div class="row g-3 g-md-4 align-items-stretch">
          <div class="col-sm-4" data-aos="fade-up" data-aos-delay="100" data-aos-duration="750">
            <div class="vasp-feature-block">
              <span class="vasp-feature-num">01</span>
              <h5>VASP Exchange<br>Registration</h5>
              <p>
                Legal setups in Lithuania, Dubai (VARA), El Salvador, or Czech Republic for crypto-to-fiat trading platforms.
              </p>
              <div class="vasp-feature-bar" aria-hidden="true"></div>
            </div>
          </div>

          <div class="col-sm-4" data-aos="fade-up" data-aos-delay="220" data-aos-duration="750">
            <div class="vasp-feature-block">
              <span class="vasp-feature-num">02</span>
              <h5>Crypto Merchant &amp; Off-Ramp</h5>
              <p>
                Integrate crypto payment gateways with card-to-crypto buying infrastructure and auto-fiat settlements.
              </p>
              <div class="vasp-feature-bar" aria-hidden="true"></div>
            </div>
          </div>

          <div class="col-sm-4" data-aos="fade-up" data-aos-delay="340" data-aos-duration="750">
            <div class="vasp-feature-block">
              <span class="vasp-feature-num">03</span>
              <h5>Custodial Wallet<br>Licensing</h5>
              <p>
                Authorizations to securely store client digital assets with cold-storage compliance and insurance protocols.
              </p>
              <div class="vasp-feature-bar" aria-hidden="true"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Vector Illustration Div -->
      <div class="col-lg-5 vasp-visual-col" data-aos="fade-left" data-aos-duration="850">
        <div class="vasp-vector-box">
          <svg viewBox="0 0 440 340" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Cryptocurrency and VASP compliance vector illustration">
            <defs>
              <linearGradient id="vaspGoldGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#e3c278" />
                <stop offset="100%" stop-color="#b58932" />
              </linearGradient>
              <linearGradient id="vaspDarkGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#1d2433" />
                <stop offset="100%" stop-color="#0f141e" />
              </linearGradient>
            </defs>

            <!-- Background Orbit Rings -->
            <circle cx="220" cy="170" r="138" stroke="#d4b475" stroke-opacity="0.24" stroke-dasharray="6 6" />
            <circle cx="220" cy="170" r="102" stroke="#b58932" stroke-opacity="0.18" />

            <!-- Laptop Base / Platform -->
            <rect x="86" y="88" width="268" height="162" rx="14" fill="url(#vaspDarkGrad)" stroke="#2d3648" stroke-width="2" />
            <rect x="102" y="104" width="236" height="128" rx="8" fill="#151b26" />
            <rect x="56" y="250" width="328" height="14" rx="7" fill="#d9dde5" />
            <rect x="184" y="250" width="72" height="5" rx="2.5" fill="#9aa3b2" />

            <!-- Screen Chart & Nodes -->
            <path d="M124 198L166 172L202 186L246 144L286 156L316 130" stroke="url(#vaspGoldGrad)" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="166" cy="172" r="4.5" fill="#e3c278" />
            <circle cx="246" cy="144" r="4.5" fill="#e3c278" />
            <circle cx="316" cy="130" r="5" fill="#ffffff" stroke="#b58932" stroke-width="2.5" />

            <!-- Subtle Grid Lines Inside Screen -->
            <line x1="120" y1="214" x2="320" y2="214" stroke="#283142" stroke-width="1" />
            <line x1="120" y1="168" x2="320" y2="168" stroke="#283142" stroke-width="1" stroke-dasharray="3 3" />

            <!-- Floating Compliance Shield -->
            <path d="M322 58L364 74V112C364 139 345 160 322 169C299 160 280 139 280 112V74L322 58Z" fill="url(#vaspGoldGrad)" stroke="#ffffff" stroke-width="3" />
            <path d="M306 113L317 124L340 100" stroke="#0f141e" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />

            <!-- Floating Token Badge -->
            <circle cx="104" cy="84" r="32" fill="#ffffff" stroke="#d4b475" stroke-width="2.5" />
            <circle cx="104" cy="84" r="24" fill="rgba(181, 137, 50, 0.12)" />
            <path d="M104 66V102M95 74H111.5C115.6 74 118 76.4 118 79.8C118 83.2 115.6 85.4 111.5 85.4H96M96 85.4H113C117.2 85.4 119.5 87.8 119.5 91.2C119.5 94.8 117 97 112.8 97H95" stroke="#936b22" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" />

            <!-- Floating Vault Key Node -->
            <rect x="292" y="206" width="88" height="44" rx="12" fill="#ffffff" stroke="#d4b475" stroke-width="2" />
            <circle cx="316" cy="228" r="8" stroke="#936b22" stroke-width="2.4" />
            <path d="M324 228H356M348 228V235M356 228V234" stroke="#936b22" stroke-width="2.4" stroke-linecap="round" />
          </svg>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
    /* =========================================
    Our Licensing Framework V2 - Tree Graph Section
    ========================================= */
    .licensing-tree-section {
        background-color: #eceeef;
        position: relative;
        overflow: hidden;
    }

    .tree-v2-title {
        font-size: clamp(1.9rem, 3.2vw, 2.55rem);
        font-weight: 800;
        color: #0b0c10;
        letter-spacing: -0.02em;
    }

    .tree-v2-subtitle {
        font-size: 0.98rem;
        line-height: 1.6;
        color: #6b707b;
        max-width: 390px;
    }

    .tree-gold-rule {
        width: 72px;
        height: 1.5px;
        background-color: var(--brand-gold, #b58932);
        margin-bottom: 1.75rem;
    }

    /* =========================================
    Left Side Organic Tree Graph (Exact Match)
    ========================================= */
    .framework-tree-canvas {
        position: relative;
        width: 100%;
        max-width: 530px;
        height: 510px;
        margin: 0 auto;
    }

    /* Branch & Trunk Swaying (Slow Breeze / Gust) */
    .tree-branches-svg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        pointer-events: none;
        transform-origin: 238px 468px;
        animation: branchGust 7.5s ease-in-out infinite;
    }

    @keyframes branchGust {
        0%, 100% {
            transform: rotate(0deg) skewX(0deg);
        }
        22% {
            transform: rotate(-1.2deg) skewX(-0.5deg);
        }
        48% {
            transform: rotate(1.6deg) skewX(0.8deg);
        }
        72% {
            transform: rotate(-0.7deg) skewX(-0.3deg);
        }
        88% {
            transform: rotate(1deg) skewX(0.4deg);
        }
    }

    .tree-trunk-shape {
        fill: #13222b;
    }

    .tree-sub-branch {
        fill: none;
        stroke: #13222b;
        stroke-width: 5.5;
        stroke-linecap: round;
        transform-box: fill-box;
        transform-origin: left center;
    }

    .sub-branch-01 {
        animation: twigSwayA 6.2s ease-in-out infinite;
    }

    .sub-branch-02 {
        animation: twigSwayB 6.8s ease-in-out infinite;
    }

    .sub-branch-04 {
        transform-origin: right center;
        animation: twigSwayA 6.5s ease-in-out infinite;
    }

    @keyframes twigSwayA {
        0%, 100% { transform: rotate(0deg); }
        35% { transform: rotate(-2.2deg); }
        68% { transform: rotate(2.5deg); }
    }

    @keyframes twigSwayB {
        0%, 100% { transform: rotate(0deg); }
        30% { transform: rotate(2.3deg); }
        65% { transform: rotate(-2deg); }
    }

    /* Decorative Floating Orbs */
    .tree-orb {
        position: absolute;
        border-radius: 50%;
        z-index: 2;
        transform-origin: center bottom;
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .tree-orb:hover {
        transform: scale(1.22);
    }

    .orb-gray-left {
        width: 28px;
        height: 28px;
        background-color: #b7b8ba;
        top: 184px;
        left: 56px;
        animation: leafFlutterA 5.8s ease-in-out infinite;
    }

    .orb-blue-mid {
        width: 32px;
        height: 32px;
        background-color: #0b6d9e;
        top: 154px;
        left: 262px;
        animation: leafFlutterB 6.6s ease-in-out infinite;
    }

    .orb-gold-mid {
        width: 30px;
        height: 30px;
        background-color: #e2b254;
        top: 214px;
        left: 314px;
        animation: leafFlutterA 5.2s ease-in-out infinite;
    }

    .orb-gold-right {
        width: 44px;
        height: 44px;
        background-color: #b58932;
        bottom: 92px;
        right: 98px;
        animation: leafFlutterB 6.2s ease-in-out infinite;
    }

    /* Node Bubbles (Exact Relative Sizes & Positions) */
    .tree-node-bubble {
        position: absolute;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 600;
        z-index: 4;
        cursor: pointer;
        transform-origin: 50% 85%;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.1);
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.35s ease;
    }

    .tree-node-bubble:hover,
    .tree-node-bubble.is-active {
        transform: scale(1.08) !important;
        box-shadow: 0 16px 32px rgba(181, 137, 50, 0.25);
    }

    .bubble-01 {
        width: 118px;
        height: 118px;
        font-size: 2.45rem;
        background-color: #0b6d9e;
        top: 228px;
        left: 24px;
        animation: leafFlutterA 6.4s ease-in-out infinite;
    }

    .bubble-02 {
        width: 122px;
        height: 122px;
        font-size: 2.55rem;
        background-color: #eab958;
        top: 98px;
        left: 112px;
        animation: leafFlutterB 7.1s ease-in-out infinite;
    }

    .bubble-03 {
        width: 146px;
        height: 146px;
        font-size: 3rem;
        background-color: #b2852e;
        top: 34px;
        right: 66px;
        animation: leafFlutterA 5.9s ease-in-out infinite;
    }

    .bubble-04 {
        width: 118px;
        height: 118px;
        font-size: 2.45rem;
        background-color: #babbbd;
        top: 254px;
        right: 114px;
        animation: leafFlutterB 6.8s ease-in-out infinite;
    }

    /* Slow Wind + Occasional Storm Gust Keyframes */
    @keyframes leafFlutterA {
        0%, 100% {
            transform: translate(0px, 0px) rotate(0deg);
        }
        20% {
            transform: translate(-3px, -2px) rotate(-2.5deg);
        }
        45% {
            transform: translate(5px, -4px) rotate(3.8deg);
        }
        70% {
            transform: translate(-2px, 2px) rotate(-1.8deg);
        }
        88% {
            transform: translate(3px, -2px) rotate(2.2deg);
        }
    }

    @keyframes leafFlutterB {
        0%, 100% {
            transform: translate(0px, 0px) rotate(0deg);
        }
        25% {
            transform: translate(4px, 2px) rotate(2.8deg);
        }
        52% {
            transform: translate(-5px, -3px) rotate(-4deg);
        }
        76% {
            transform: translate(3px, 1px) rotate(1.6deg);
        }
        90% {
            transform: translate(-2px, -2px) rotate(-2deg);
        }
    }

    /* Node Icon & Label Callouts */
    .tree-callout {
        position: absolute;
        z-index: 5;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease;
    }

    .tree-callout:hover {
        transform: translateY(-3px);
    }

    .tree-callout-icon {
        width: 42px;
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2.25rem;
        line-height: 1;
        color: #9da1a8;
        margin-bottom: 0.35rem;
        transition: color 0.3s ease, transform 0.3s ease;
    }

    .tree-callout:hover .tree-callout-icon {
        color: var(--brand-gold, #b58932);
        transform: scale(1.08);
    }

    .tree-callout-label {
        font-size: 0.92rem;
        font-weight: 700;
        line-height: 1.22;
        color: #1c1f24;
    }

    .callout-01 {
        top: 356px;
        left: 2px;
        align-items: flex-start;
        text-align: left;
    }

    .callout-01 .tree-callout-icon {
        margin-left: 14px;
    }

    .callout-02 {
        top: 0px;
        left: 148px;
        align-items: flex-start;
        text-align: left;
    }

    .callout-03 {
        top: 162px;
        right: 2px;
        align-items: flex-start;
        text-align: left;
    }

    .callout-03 .tree-callout-icon {
        margin-left: 4px;
    }

    .callout-04 {
        top: 382px;
        right: 118px;
        align-items: flex-start;
        text-align: left;
    }

    .callout-04 .tree-callout-icon {
        margin-left: 8px;
    }

    /* =========================================
    Right Side 2x2 Framework Grid
    ========================================= */
    .framework-step-item {
        padding: 0.5rem 0.5rem 0.5rem 0;
        border-radius: 10px;
        transition: transform 0.3s ease;
    }

    .framework-step-item:hover {
        transform: translateY(-4px);
    }

    .step-gold-num {
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--brand-gold, #b58932);
        line-height: 1.2;
        margin-bottom: 0.35rem;
        display: inline-block;
        transition: transform 0.3s ease;
    }

    .framework-step-item:hover .step-gold-num {
        transform: translateX(4px);
    }

    .framework-step-item h5 {
        font-size: 1.12rem;
        font-weight: 700;
        color: #0b0c10;
        margin-bottom: 0.5rem;
        transition: color 0.3s ease;
    }

    .framework-step-item:hover h5 {
        color: var(--brand-gold, #b58932);
    }

    .framework-step-item p {
        font-size: 0.86rem;
        line-height: 1.62;
        color: #555962;
        margin-bottom: 0;
    }

    /* Respect Reduced Motion Preference */
    @media (prefers-reduced-motion: reduce) {
        .tree-branches-svg,
        .tree-sub-branch,
        .tree-orb,
        .tree-node-bubble {
            animation: none !important;
        }
    }

    /* Responsive Adjustments */
    @media (max-width: 1199.98px) {
        .framework-tree-canvas {
            transform: scale(0.9);
            transform-origin: center center;
        }
    }

    @media (max-width: 767.98px) {
        .framework-tree-canvas {
            height: auto;
            transform: none;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .tree-branches-svg,
        .tree-orb {
            display: none;
        }

        .tree-mobile-card {
            background: #ffffff;
            border: 1px solid #dfe2e7;
            border-radius: 14px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 0.5rem;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
        }

        .tree-node-bubble {
            position: relative !important;
            top: auto !important;
            bottom: auto !important;
            left: auto !important;
            right: auto !important;
            width: 68px !important;
            height: 68px !important;
            font-size: 1.35rem !important;
        }

        .tree-callout {
            position: relative !important;
            top: auto !important;
            bottom: auto !important;
            left: auto !important;
            right: auto !important;
            align-items: center !important;
            text-align: center !important;
        }

        .tree-callout-icon {
            margin-left: 0 !important;
        }
    }
</style>

<section class="licensing-tree-section py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <!-- Left Column: Interactive Tree Graph with AOS -->
            <div class="col-lg-6">
                <div class="framework-tree-canvas">

                    <!-- Organic Tree Trunk & Branches SVG (Matched to Reference) -->
                    <svg class="tree-branches-svg" viewBox="0 0 530 510" fill="none" data-aos="fade-up" data-aos-duration="900">
                        <!-- Tapering Organic Trunk Rising from Base to Node 03 -->
                        <path class="tree-trunk-shape"
                              d="M 218 470 C 222 425, 226 378, 232 325 C 238 270, 248 218, 276 172 C 296 140, 324 118, 358 106 L 361 114 C 328 126, 303 147, 285 178 C 261 220, 253 272, 249 326 C 245 378, 244 425, 248 470 Z" />

                        <!-- Ground Root Curve -->
                        <path class="tree-trunk-shape"
                              d="M 164 472 C 188 469, 212 467, 234 467 C 258 467, 282 470, 306 474 C 282 474, 258 472, 234 472 C 212 472, 188 473, 164 472 Z" />

                        <!-- Branch to Node 01 (Bottom Left) -->
                        <path class="tree-sub-branch sub-branch-01"
                              d="M 236 356 C 202 342, 168 326, 136 312" />

                        <!-- Branch to Node 02 (Top Left) -->
                        <path class="tree-sub-branch sub-branch-02"
                              d="M 244 292 C 220 264, 200 238, 184 214" />

                        <!-- Branch to Node 04 (Bottom Right) -->
                        <path class="tree-sub-branch sub-branch-04"
                              d="M 248 362 C 280 344, 310 332, 342 324" />
                    </svg>

                    <!-- Floating Decorative Orbs -->
                    <span class="tree-orb orb-gray-left" data-aos="zoom-in" data-aos-delay="200"></span>
                    <span class="tree-orb orb-blue-mid" data-aos="zoom-in" data-aos-delay="250"></span>
                    <span class="tree-orb orb-gold-mid" data-aos="zoom-in" data-aos-delay="300"></span>
                    <span class="tree-orb orb-gold-right" data-aos="zoom-in" data-aos-delay="350"></span>

                    <!-- Step 01 Group -->
                    <div class="tree-mobile-card">
                        <div class="tree-node-bubble bubble-01" data-step-target="step-01" data-aos="zoom-in" data-aos-delay="150">01</div>
                        <div class="tree-callout callout-01" data-aos="fade-up" data-aos-delay="200">
                            <span class="tree-callout-icon"><i class="bi bi-person-vcard"></i></span>
                            <span class="tree-callout-label">Fintech<br>Strategy</span>
                        </div>
                    </div>

                    <!-- Step 02 Group -->
                    <div class="tree-mobile-card">
                        <div class="tree-node-bubble bubble-02" data-step-target="step-02" data-aos="zoom-in" data-aos-delay="250">02</div>
                        <div class="tree-callout callout-02" data-aos="fade-down" data-aos-delay="300">
                            <span class="tree-callout-icon"><i class="bi bi-people"></i></span>
                            <span class="tree-callout-label">Corporate<br>Substation</span>
                        </div>
                    </div>

                    <!-- Step 03 Group -->
                    <div class="tree-mobile-card">
                        <div class="tree-node-bubble bubble-03" data-step-target="step-03" data-aos="zoom-in" data-aos-delay="350">03</div>
                        <div class="tree-callout callout-03" data-aos="fade-left" data-aos-delay="400">
                            <span class="tree-callout-icon"><i class="bi bi-folder2-open"></i></span>
                            <span class="tree-callout-label">Filing &amp;<br>Policy Build</span>
                        </div>
                    </div>

                    <!-- Step 04 Group -->
                    <div class="tree-mobile-card">
                        <div class="tree-node-bubble bubble-04" data-step-target="step-04" data-aos="zoom-in" data-aos-delay="450">04</div>
                        <div class="tree-callout callout-04" data-aos="fade-up" data-aos-delay="500">
                            <span class="tree-callout-icon"><i class="bi bi-bank"></i></span>
                            <span class="tree-callout-label">Banking &amp;<br>Activation</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Right Column: Heading & 2x2 Steps -->
            <div class="col-lg-6">
                <div data-aos="fade-left" data-aos-duration="800">
                    <h2 class="tree-v2-title mb-2">Our Licensing Framework</h2>
                    <p class="tree-v2-subtitle mb-3">
                        A structured step-by-step roadmap to achieving operational compliance.
                    </p>
                    <div class="tree-gold-rule"></div>
                </div>

                <div class="row g-4">
                    <!-- 01 -->
                    <div class="col-sm-6" id="step-01" data-aos="fade-up" data-aos-delay="150">
                        <div class="framework-step-item">
                            <span class="step-gold-num">01</span>
                            <h5>Fintech Strategy</h5>
                            <p>
                                We review your software architecture, payment flows, business modeland target corridors to choose the proper license type.
                            </p>
                        </div>
                    </div>

                    <!-- 02 -->
                    <div class="col-sm-6" id="step-02" data-aos="fade-up" data-aos-delay="250">
                        <div class="framework-step-item">
                            <span class="step-gold-num">02</span>
                            <h5>Corporate Substation</h5>
                            <p>
                                Establishment of legal entities, local office space, resident compliance officersand required share capital structures.
                            </p>
                        </div>
                    </div>

                    <!-- 03 -->
                    <div class="col-sm-6" id="step-03" data-aos="fade-up" data-aos-delay="350">
                        <div class="framework-step-item">
                            <span class="step-gold-num">03</span>
                            <h5>Filing &amp; Policy Build</h5>
                            <p>
                                Preparing AML/CTF frameworks, business plans, security proceduresand submitting formal applications to regulators.
                            </p>
                        </div>
                    </div>

                    <!-- 04 -->
                    <div class="col-sm-6" id="step-04" data-aos="fade-up" data-aos-delay="450">
                        <div class="framework-step-item">
                            <span class="step-gold-num">04</span>
                            <h5>Banking &amp; Activation</h5>
                            <p>
                                Opening central bank safeguarding accounts, acquiring network sponsorshipsand integrating payment processing rails.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    (function () {
        const bubbles = document.querySelectorAll('.tree-node-bubble[data-step-target]');
        bubbles.forEach((bubble) => {
            const targetId = bubble.getAttribute('data-step-target');
            const targetEl = document.getElementById(targetId);

            bubble.addEventListener('mouseenter', () => {
                if (targetEl) {
                    targetEl.style.transform = 'translateY(-4px)';
                    targetEl.style.transition = 'transform 0.3s ease';
                }
            });

            bubble.addEventListener('mouseleave', () => {
                if (targetEl) {
                    targetEl.style.transform = '';
                }
            });

            bubble.addEventListener('click', () => {
                if (targetEl) {
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        });
    })();
</script>

<section class="comparison-matrix-section py-5">
    <style>
        /* =========================================
        Fintech License Comparison Matrix Section
        ========================================= */
        .comparison-matrix-section {
            position: relative;
            overflow: hidden;
        }
    
        /* Header Badge & Lines */
        .matrix-badge-wrap {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
        }
    
        .matrix-badge-line {
            width: 55px;
            height: 1.5px;
            background: linear-gradient(90deg, transparent, var(--brand-gold, #b58932));
        }
    
        .matrix-badge-line.right {
            background: linear-gradient(90deg, var(--brand-gold, #b58932), transparent);
        }
    
        .matrix-badge {
            background-color: var(--brand-gold, #b58932);
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.35rem 1.25rem;
            border-radius: 50px;
            letter-spacing: 0.04em;
        }
    
        .matrix-title {
            font-size: clamp(1.85rem, 3.2vw, 2.6rem);
            font-weight: 800;
            color: var(--brand-dark, #1d1d1f);
            letter-spacing: -0.02em;
        }
    
        .matrix-title span {
            color: var(--brand-gold, #b58932);
        }
    
        .matrix-subtitle {
            font-size: 0.96rem;
            line-height: 1.65;
            color: var(--brand-muted, #5c5f66);
            max-width: 560px;
            margin: 0 auto;
        }
    
        /* Table Wrapper */
        .table-responsive{
            overflow-x: clip;
            -webkit-overflow-scrolling: touch;
        }
    
        .matrix-table-wrapper {
            border: 1.5px solid #dec692;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.05);
            background-color: #ffffff;
        }
    
        .matrix-table {
            margin-bottom: 0;
            vertical-align: middle;
            border-collapse: collapse;
        }
    
        /* Table Head */
        .matrix-table thead th {
            background: linear-gradient(180deg, #b88b32 0%, #9f7523 100%);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.92rem;
            padding: 1.15rem 1.35rem;
            border-bottom: none;
            border-right: 1px solid rgba(255, 255, 255, 0.16);
            white-space: nowrap;
        }
    
        .matrix-table thead th:last-child {
            border-right: none;
            text-align: center;
        }
    
        .matrix-table thead th i {
            font-size: 1.05rem;
            margin-right: 0.45rem;
            opacity: 0.95;
        }
    
        /* Table Body Rows */
        .matrix-table tbody tr {
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            border-bottom: 1px solid #ede2cc;
        }
    
        .matrix-table tbody tr:last-child {
            border-bottom: none;
        }
    
        .matrix-table tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }
    
        .matrix-table tbody tr:nth-child(even) {
            background-color: #fbf7ef;
        }
    
        .matrix-table tbody tr:hover {
            background-color: #f6eedc;
            transform: scale(1.004);
            box-shadow: 0 6px 20px rgba(181, 137, 50, 0.12);
            position: relative;
            z-index: 2;
        }
    
        .matrix-table tbody td {
            padding: 1.1rem 1.35rem;
            font-size: 0.9rem;
            color: var(--brand-dark, #1d1d1f);
            border-right: 1px solid #f0e8d8;
        }
    
        .matrix-table tbody td:last-child {
            border-right: none;
            text-align: center;
        }
    
        /* Jurisdiction Flag & Text */
        .jurisdiction-cell {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            min-width: 195px;
        }
    
        .flag-badge {
            width: 34px;
            height: 23px;
            border-radius: 4px;
            overflow: hidden;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
            border: 1px solid rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }
    
        .matrix-table tbody tr:hover .flag-badge {
            transform: scale(1.12);
        }
    
        .jurisdiction-info strong {
            display: block;
            font-weight: 700;
            font-size: 0.92rem;
            line-height: 1.25;
            color: var(--brand-dark, #1d1d1f);
        }
    
        .jurisdiction-info span {
            font-size: 0.8rem;
            color: var(--brand-muted, #5c5f66);
            font-weight: 500;
        }
    
        .license-type-text {
            font-weight: 600;
            color: var(--brand-dark, #1d1d1f);
            min-width: 170px;
        }
    
        .use-cases-text {
            color: #3f4248;
            font-size: 0.88rem;
            line-height: 1.45;
            min-width: 210px;
        }
    
        .timeline-text {
            font-weight: 600;
            color: var(--brand-dark, #1d1d1f);
            white-space: nowrap;
        }
    
        /* Cost Pills */
        .cost-pill {
            display: inline-block;
            padding: 0.42rem 1.15rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.84rem;
            line-height: 1.3;
            min-width: 128px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
    
        .matrix-table tbody tr:hover .cost-pill {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
    
        .cost-pill.pill-gray {
            background-color: #e6e8ec;
            color: #1f2328;
        }
    
        .cost-pill.pill-gold {
            background-color: #f6e7c6;
            color: #8c6314;
        }
    
        .cost-pill.pill-green {
            background-color: #dcf3e2;
            color: #176b34;
        }
    
        @media (max-width: 575.98px) {
            .matrix-badge-line {
                width: 30px;
            }
        }
    </style>
    <div class="container py-lg-4">
        <!-- Section Header -->
        <div class="text-center mb-5" data-aos="fade-down" data-aos-duration="750">
            <div class="matrix-badge-wrap mb-3">
                <span class="matrix-badge-line"></span>
                <span class="matrix-badge">Comparison</span>
                <span class="matrix-badge-line right"></span>
            </div>

            <h2 class="matrix-title mb-3">
                Fintech License <span>Comparison Matrix</span>
            </h2>

            <p class="matrix-subtitle">
                A side-by-side view of key jurisdictions, use cases, timelinesand estimated costs for leading fintech licensing options.
            </p>
        </div>

        <!-- Comparison Table -->
        <div class="matrix-table-wrapper" data-aos="fade-up" data-aos-duration="850">
            <div class="table-responsive">
                <table class="table matrix-table">
                    <thead>
                        <tr>
                            <th><i class="bi bi-geo-alt"></i> Jurisdiction</th>
                            <th><i class="bi bi-layers"></i> License Type</th>
                            <th><i class="bi bi-gear"></i> Key Use Cases</th>
                            <th><i class="bi bi-calendar3"></i> Timeline</th>
                            <th><i class="bi bi-coin"></i> Estimated Cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Row 1: Lithuania -->
                        <tr data-aos="fade-up" data-aos-delay="100">
                            <td>
                                <div class="jurisdiction-cell">
                                    <svg class="flag-badge" viewBox="0 0 30 20">
                                        <rect width="30" height="6.67" y="0" fill="#FDB913"/>
                                        <rect width="30" height="6.67" y="6.67" fill="#006A44"/>
                                        <rect width="30" height="6.67" y="13.33" fill="#C1272D"/>
                                    </svg>
                                    <div class="jurisdiction-info">
                                        <strong>Lithuania</strong>
                                        <span>(EU)</span>
                                    </div>
                                </div>
                            </td>
                            <td class="license-type-text">E-Money (EMI)</td>
                            <td class="use-cases-text">Payments, IBAN issuance,<br>card programs</td>
                            <td class="timeline-text">3 – 6<br>Weeks</td>
                            <td>
                                <span class="cost-pill pill-gray">€35,000 –<br>€50,000</span>
                            </td>
                        </tr>

                        <!-- Row 2: UAE -->
                        <tr data-aos="fade-up" data-aos-delay="180">
                            <td>
                                <div class="jurisdiction-cell">
                                    <svg class="flag-badge" viewBox="0 0 30 20">
                                        <rect width="22" height="6.67" x="8" y="0" fill="#00732F"/>
                                        <rect width="22" height="6.67" x="8" y="6.67" fill="#FFFFFF"/>
                                        <rect width="22" height="6.67" x="8" y="13.33" fill="#000000"/>
                                        <rect width="8" height="20" x="0" y="0" fill="#FF0000"/>
                                    </svg>
                                    <div class="jurisdiction-info">
                                        <strong>United Arab Emirates</strong>
                                        <span>(UAE)</span>
                                    </div>
                                </div>
                            </td>
                            <td class="license-type-text">Payment Service Provider<br>(PSP)</td>
                            <td class="use-cases-text">Merchant acquiring, remittance,<br>e-wallets</td>
                            <td class="timeline-text">6 – 12<br>Weeks</td>
                            <td>
                                <span class="cost-pill pill-gold">On Request</span>
                            </td>
                        </tr>

                        <!-- Row 3: Estonia -->
                        <tr data-aos="fade-up" data-aos-delay="260">
                            <td>
                                <div class="jurisdiction-cell">
                                    <svg class="flag-badge" viewBox="0 0 30 20">
                                        <rect width="30" height="6.67" y="0" fill="#0072CE"/>
                                        <rect width="30" height="6.67" y="6.67" fill="#000000"/>
                                        <rect width="30" height="6.67" y="13.33" fill="#FFFFFF"/>
                                    </svg>
                                    <div class="jurisdiction-info">
                                        <strong>Estonia</strong>
                                        <span>(EU)</span>
                                    </div>
                                </div>
                            </td>
                            <td class="license-type-text">E-Money / Crypto<br>(VASP)</td>
                            <td class="use-cases-text">Crypto exchange, custody,<br>fiat on/off ramp</td>
                            <td class="timeline-text">4 – 8<br>Weeks</td>
                            <td>
                                <span class="cost-pill pill-green">€25,000+</span>
                            </td>
                        </tr>

                        <!-- Row 4: Czech Republic -->
                        <tr data-aos="fade-up" data-aos-delay="340">
                            <td>
                                <div class="jurisdiction-cell">
                                    <svg class="flag-badge" viewBox="0 0 30 20">
                                        <rect width="30" height="10" y="0" fill="#FFFFFF"/>
                                        <rect width="30" height="10" y="10" fill="#D7141A"/>
                                        <polygon points="0,0 15,10 0,20" fill="#11457E"/>
                                    </svg>
                                    <div class="jurisdiction-info">
                                        <strong>Czech Republic</strong>
                                        <span>(EU)</span>
                                    </div>
                                </div>
                            </td>
                            <td class="license-type-text">Crypto Service Provider<br>(VASP)</td>
                            <td class="use-cases-text">Exchange, custody, DeFi and<br>Web3 services</td>
                            <td class="timeline-text">6 – 10<br>Weeks</td>
                            <td>
                                <span class="cost-pill pill-green">€20,000+</span>
                            </td>
                        </tr>

                        <!-- Row 5: Luxembourg -->
                        <tr data-aos="fade-up" data-aos-delay="420">
                            <td>
                                <div class="jurisdiction-cell">
                                    <svg class="flag-badge" viewBox="0 0 30 20">
                                        <rect width="30" height="6.67" y="0" fill="#EA141D"/>
                                        <rect width="30" height="6.67" y="6.67" fill="#FFFFFF"/>
                                        <rect width="30" height="6.67" y="13.33" fill="#51ADDA"/>
                                    </svg>
                                    <div class="jurisdiction-info">
                                        <strong>Luxembourg</strong>
                                        <span>(EU)</span>
                                    </div>
                                </div>
                            </td>
                            <td class="license-type-text">Electronic Money (EMI)</td>
                            <td class="use-cases-text">Payments, digital banking,<br>embedded finance</td>
                            <td class="timeline-text">8 – 12<br>Weeks</td>
                            <td>
                                <span class="cost-pill pill-green">€50,000+</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section class="ready-launch-cta py-5">
    <style>
        /* =========================================
        Ready to Launch CTA Banner Section
        ========================================= */
        .ready-launch-cta {
            background: #ebedf0;
            position: relative;
            overflow: hidden;
        }
    
        .cta-launch-title {
            font-size: clamp(1.9rem, 3.1vw, 2.55rem);
            font-weight: 800;
            line-height: 1.22;
            color: #111318;
            letter-spacing: -0.02em;
        }
    
        .cta-launch-desc {
            font-size: 1rem;
            line-height: 1.65;
            color: #6b707b;
            max-width: 470px;
        }
    
        .btn-expert-pill {
            background-color: var(--brand-gold, #b58932);
            border: 1px solid var(--brand-gold, #b58932);
            color: #ffffff;
            font-weight: 500;
            font-size: 0.94rem;
            padding: 0.65rem 2rem;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: underline;
            text-underline-offset: 3px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(181, 137, 50, 0.22);
        }
    
        .btn-expert-pill:hover,
        .btn-expert-pill:focus {
            background-color: #9a7224;
            border-color: #9a7224;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(181, 137, 50, 0.32);
        }
    
        /* Right 3D Fintech & Crypto Illustration */
        .ready-to-launch {
            background: #ebedf0;
        }
        .cta-launch-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
        }
    
        .cta-launch-visual img {
            max-width: 100%;
            height: auto;
            mix-blend-mode: multiply;
            /* animation: ctaFloat 5.8s ease-in-out infinite; */
            background: transparent;
        }
    
        @keyframes ctaFloat {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-9px);
            }
        }
    
        @media (max-width: 991.98px) {
            .cta-launch-desc {
                max-width: 100%;
            }
    
            .cta-launch-visual img {
                max-width: 460px;
            }
        }
    </style>
    <div class="container py-lg-4">
        <div class="row align-items-center g-4 g-lg-5">
            <!-- Left Text & CTA Column -->
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="850">
                <h2 class="cta-launch-title mb-3">
                    Ready to Launch Your<br>
                    Crypto or Forex Business?
                </h2>

                <p class="cta-launch-desc mb-4">
                    Contact Devotion Global's compliance and licensing experts to structure your exchange, brokerage, or wallet company today.
                </p>

                <a href="#contact" class="btn-expert-pill">
                    Consult an Expert Today
                </a>
            </div>

            <!-- Right 3D Illustration Column -->
            <div class="col-lg-6 text-center ready-to-launch" data-aos="fade-left" data-aos-duration="850">
                <div class="cta-launch-visual">
                    <img src="<?= $img; ?>/ready-to-launch-your-crypto-business.png" 
                         alt="Ready to Launch Your Crypto or Forex Business" 
                         class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<?php include ROOT_PATH . '/elements/footer.php'; ?>
