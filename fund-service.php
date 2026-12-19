<?php 
require_once __DIR__ . '/config.php';
include ROOT_PATH . '/elements/header.php';

$imgDir = '/assets/images/fund-service';
$img    = BASE_URL . BASE_FOLDER . $imgDir;
$obj    = BASE_URL . BASE_FOLDER . '/assets/images/objects';
$faqArt = BASE_URL . BASE_FOLDER . '/assets/images/faq-art.webp';

// Hero / CTA backgrounds: drop your own hero-bg.webp / cta-bg.webp into the folder above and they are used automatically.
$ctaFile = file_exists(ROOT_PATH . $imgDir . '/cta-bg.webp?v=' . FILE_VERSISON)
    ? 'cta-bg.webp?v=' . FILE_VERSISON
    : 'cta-bg.svg';
    
?>

<section class="fs-hero">
    <style>
        .fs-hero {
            position: relative;
            font-family: var(--font-family), sans-serif;
            background-color: var(--gray-color);
            background-image: url('<?= $img; ?>/global-presence-our-expertise-header-banner.png');
            background-size: cover;
            background-position: center right;
            background-repeat: no-repeat;
            border-bottom: 1px solid var(--gold-border);
            padding: 100px 0;
            overflow: hidden;
            min-height: 65vh;
        }
    
        .fs-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            /* background: linear-gradient(90deg, rgba(255, 255, 255, 0.96) 0%, rgba(255, 255, 255, 0.88) 54%, rgba(255, 255, 255, 0.22) 100%); */
            pointer-events: none;
        }
    
        .fs-hero .container {
            position: relative;
            z-index: 2;
        }
    
        .fs-eyebrow {
            display: inline-block;
            font-size: 0.8125rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--navy);
            background: var(--gold-light);
            border: 1px solid var(--gold-border);
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 16px;
        }
    
        .fs-hero-title {
            margin: 0 0 16px;
            font-size: clamp(36px, 3.95vw, 49px);
            line-height: 1.16;
            letter-spacing: -0.8px;
            font-weight: 500;
        }
    
        .fs-hero-title span {
            color: var(--gold-primary);
        }
    
        .fs-hero-lead {
            font-size: 1.025rem;
            line-height: 1.7;
            color: var(--brand-text-sub);
            max-width: 620px;
            margin-bottom: 28px;
        }
    
        .fs-btn-primary {
            background-color: var(--gold-primary);
            color: var(--white);
            border: 1px solid var(--gold-primary);
            padding: 12px 26px;
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: 8px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
    
        .fs-btn-primary:hover,
        .fs-btn-primary:focus {
            background-color: var(--gold-hover);
            border-color: var(--gold-hover);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
    
        .fs-btn-outline {
            background-color: var(--white);
            color: var(--navy);
            border: 1px solid var(--gold-border);
            padding: 12px 24px;
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: 8px;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
    
        .fs-btn-outline:hover,
        .fs-btn-outline:focus {
            background-color: var(--gold-light);
            border-color: var(--gold-primary);
            color: var(--dark-gold);
        }
    
        @media (max-width: 767.98px) {
            .fs-hero {
                background-position: center;
                padding: 56px 0;
            }
        }
    </style>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7" data-aos="fade-up" data-aos-duration="700">
                <span class="fs-eyebrow">Institutional Grade Support</span>
                <h1 class="fs-hero-title">Your Global Presense, <br><span>Our Fund Serices.</span></h1>
                <p class="fs-hero-lead">
                    Protect operating capital, client settlements, and multi-jurisdictional reserves with segregated accounts, multi-signature governance, and continuous compliance monitoring across international markets.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#security-architecture" class="fs-btn-primary">Explore Safeguards</a>
                    <a href="#consultation" class="fs-btn-outline">Speak With an Expert</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- GOLD STATEMENT BELT SECTION -->
<section class="statement-belt" aria-label="Core Value Statement">
    <style>
        .statement-belt {
            background-color: var(--gold-banner-bg, #b58d3d);
            color: #ffffff;
            padding: 25px;
            text-align: center;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        
        @keyframes beltShimmer {
            0% { left: -100%; }
            50%, 100% { left: 200%; }
        }

        .statement-belt-inner {
            max-width: 980px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .statement-belt p {
            font-size: 15px;
            line-height: 1.85;
            margin: 0;
        }

        @media (max-width: 768px) {
            .statement-belt {
                padding: 36px 20px;
            }
            .statement-belt p {
                font-size: 1rem;
                line-height: 1.65;
            }
        }
    </style>
    <div class="statement-belt-inner">
        <p>
            Devotion Global delivers comprehensive, market-leading fund services tailored to the unique needs of private asset managers. With over $700 billion in assets serviced, 5000+ entities supported and 500+ fund manager clients
        </p>
    </div>
</section>

<section class="sec-why-csp position-relative" aria-labelledby="why-csp-heading">
    <style>
        .sec-why-csp {
            display: block;
            width: 100%;
            position: relative;
            clear: both;
            isolation: isolate;
            margin: 0;
            padding: 90px 0;
            background-color: #ffffff;
            font-family: var(--font-family, 'Poppins', sans-serif);
            color: var(--text-dark, #333333);
        }
    
        .sec-why-csp .csp-container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 24px;
            width: 100%;
        }
    
        .sec-why-csp .csp-heading {
            text-align: center;
            font-size: 2.35rem;
            font-weight: 500;
            color: var(--text-dark, #333333);
            margin-bottom: 64px;
            letter-spacing: -0.3px;
        }
    
        .sec-why-csp .csp-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            column-gap: 48px;
            row-gap: 56px;
        }
    
        .sec-why-csp .csp-item {
            text-align: left;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
    
        .sec-why-csp .csp-item:hover {
            transform: translateY(-4px);
        }
    
        .sec-why-csp .csp-icon {
            width: 48px;
            height: 48px;
            margin-bottom: 18px;
            color: #111111;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            transition: color 0.3s ease, transform 0.3s ease;
        }
    
        .sec-why-csp .csp-item:hover .csp-icon {
            color: var(--gold-primary, #b89655);
            transform: scale(1.05);
        }
    
        .sec-why-csp .csp-icon svg {
            width: 46px;
            height: 46px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.75;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
    
        .sec-why-csp .csp-item-title {
            font-size: 1.15rem;
            font-weight: 500;
            color: var(--text-dark, #333333);
            margin-bottom: 12px;
            line-height: 1.4;
        }
    
        .sec-why-csp .csp-item-desc {
            font-size: 0.92rem;
            font-weight: 400;
            color: #777777;
            line-height: 1.65;
            margin: 0;
        }
    
        /* Tablet Responsive */
        @media (max-width: 992px) {
            .sec-why-csp {
                padding: 75px 0;
            }
            .sec-why-csp .csp-grid {
                grid-template-columns: repeat(2, 1fr);
                column-gap: 36px;
                row-gap: 44px;
            }
        }
    
        /* Mobile Responsive */
        @media (max-width: 576px) {
            .sec-why-csp {
                padding: 60px 0;
            }
            .sec-why-csp .csp-heading {
                font-size: 1.85rem;
                margin-bottom: 44px;
            }
            .sec-why-csp .csp-grid {
                grid-template-columns: 1fr;
                row-gap: 36px;
            }
            .sec-why-csp .csp-item {
                text-align: center;
            }
            .sec-why-csp .csp-icon {
                justify-content: center;
                margin-left: auto;
                margin-right: auto;
            }
        }
    </style>
    <canvas class="constellation-right-top"></canvas>
    <div class="csp-container">
        <h2 id="why-csp-heading" class="csp-heading">Why choose Devotion Global CSP ?</h2>

        <div class="csp-grid">
            <!-- 1. Global asset-specific specialised expertise -->
            <div class="csp-item">
                <div class="csp-icon" aria-hidden="true">
                    <img src=" <?= $img; ?>/asset-specification.svg ">
                </div>
                <h3 class="csp-item-title">Global asset-specific specialised expertise</h3>
                <p class="csp-item-desc">Supporting asset managers with tailored solutions across asset classes, investment vehicles, and jurisdictions, including PE, VC, real estate, infrastructure and fund of funds.</p>
            </div>

            <!-- 2. Full service solutions provider for asset managers -->
            <div class="csp-item">
                <div class="csp-icon" aria-hidden="true">
                    <img src=" <?= $img; ?>/full-service-solution.svg ">
                </div>
                <h3 class="csp-item-title">Full service solutions provider for asset managers</h3>
                <p class="csp-item-desc">Simplify fund operations and modernise processes with our comprehensive fund services and integrated platform for incentive compensation.</p>
            </div>

            <!-- 3. Technology solutions -->
            <div class="csp-item">
                <div class="csp-icon" aria-hidden="true">
                    <img src=" <?= $img; ?>/tech-solution.svg ">
                </div>
                <h3 class="csp-item-title">Technology solutions</h3>
                <p class="csp-item-desc">We bring together proprietary and industry-leading software solutions to deliver the full scope of fund administration services, increasing service quality and efficiency.</p>
            </div>

        </div>
    </div>
    <canvas class="constellation-left-bottom"></canvas>
</section>

<section class="fund-section">
    <!-- 3. WHY US -->
    <style>
        .fund-section {
            padding: 75px 0;
            overflow: hidden;
            background-color: #f1f2f6;
        }
    
        /* Left Image */
    
        .visual-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
        }
    
        .visual-wrapper img {
            width: 100%;
            max-width: 550px;
            height: auto;
            display: block;
            object-fit: contain;
        }
    
        /* Right Content */
    
        .content-wrapper {
            padding: 20px 10px 20px 30px;
        }
    
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            column-gap: 45px;
            row-gap: 28px;
            align-items: start;
        }
    
        .main-heading {
            grid-column: 1;
            grid-row: 1;
            padding-right: 5px;
        }
    
        .main-heading h2 {
            font-size: 34px;
            font-weight: 600;
            line-height: 1.55;
            letter-spacing: -1px;
            color: #080808;
            margin-bottom: 34px;
        }
    
        .heading-line {
            width: 90px;
            height: 2px;
            background: var(--gold-dark);
        }
    
        /* Information Items */
    
        .feature-item {
            position: relative;
        }
    
        .feature-01 {
            grid-column: 2;
            grid-row: 1;
        }
    
        .feature-02 {
            grid-column: 1;
            grid-row: 2;
        }
    
        .feature-03 {
            grid-column: 2;
            grid-row: 2;
        }
    
        .feature-number {
            display: block;
            font-size: 30px;
            font-weight: 600;
            color: var(--gold);
            line-height: 1.2;
            margin-bottom: 5px;
        }
    
        .feature-item h3 {
            font-size: 19px;
            font-weight: 600;
            color: #080808;
            line-height: 1.5;
            margin-bottom: 3px;
        }
    
        .feature-item p {
            font-size: 15.5px;
            font-weight: 400;
            color: var(--text);
            line-height: 1.85;
            margin-bottom: 0;
        }
    
        /* Tablet */
    
        @media (max-width: 1199px) {
            .content-wrapper {
                padding-left: 15px;
            }
    
            .content-grid {
                column-gap: 25px;
                row-gap: 25px;
            }
    
            .main-heading h2 {
                font-size: 29px;
            }
    
            .feature-item h3 {
                font-size: 17px;
            }
    
            .feature-item p {
                font-size: 14px;
            }
        }
    
        /* Mobile */
    
        @media (max-width: 991px) {
            .fund-section {
                padding: 55px 0;
            }
    
            .visual-wrapper {
                margin-bottom: 35px;
            }
    
            .visual-wrapper img {
                max-width: 450px;
            }
    
            .content-wrapper {
                padding: 0 15px;
            }
    
            .content-grid {
                column-gap: 30px;
            }
    
            .main-heading h2 {
                font-size: 32px;
            }
        }
    
        @media (max-width: 575px) {
            .fund-section {
                padding: 35px 0 50px;
            }
    
            .visual-wrapper {
                margin-bottom: 25px;
            }
    
            .visual-wrapper img {
                max-width: 100%;
            }
    
            .content-wrapper {
                padding: 0 20px;
            }
    
            .content-grid {
                display: flex;
                flex-direction: column;
                gap: 27px;
            }
    
            .main-heading {
                width: 100%;
                margin-bottom: 5px;
            }
    
            .main-heading h2 {
                font-size: 27px;
                line-height: 1.4;
                margin-bottom: 20px;
            }
    
            .heading-line {
                width: 70px;
            }
    
            .feature-number {
                font-size: 26px;
            }
    
            .feature-item h3 {
                font-size: 17px;
            }
    
            .feature-item p {
                font-size: 14px;
                line-height: 1.8;
            }
        }
    
        @media (prefers-reduced-motion: reduce) {
            [data-aos] {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
    <canvas class="constellation-left-top"></canvas>
    <div class="container">
        <div class="row align-items-center">

            <!-- LEFT IMAGE -->
            <div class="col-lg-5 col-md-12">
                <div class="visual-wrapper"
                    data-aos="zoom-in"
                    data-aos-duration="1100">

                    <img
                        src="<?= $img ?>/why-leading-fund-manager.jpg?v=<?= FILE_VERSISON ?>"
                        alt="Why leading fund managers partner with us"
                        class="img-fluid"
                    >

                </div>
            </div>

            <!-- RIGHT CONTENT -->
            <div class="col-lg-7 col-md-12">
                <div class="content-wrapper">

                    <div class="content-grid">

                        <!-- MAIN HEADING -->
                        <div class="main-heading"
                            data-aos="fade-up"
                            data-aos-delay="100">

                            <h2>
                                Why Leading<br>
                                Fund Managers<br>
                                Partner With Us
                            </h2>

                            <div class="heading-line"></div>
                        </div>

                        <!-- FEATURE 01 -->
                        <div class="feature-item feature-01"
                            data-aos="fade-left"
                            data-aos-delay="200">

                            <span class="feature-number">01</span>

                            <h3>99.9% SLA Commitment</h3>

                            <p>
                                We operate strictly under contractually
                                backed service level agreements to ensure
                                fast query turnarounds and operational
                                continuity.
                            </p>
                        </div>

                        <!-- FEATURE 02 -->
                        <div class="feature-item feature-02"
                            data-aos="fade-up"
                            data-aos-delay="300">

                            <span class="feature-number">02</span>

                            <h3>Bank-Grade Security</h3>

                            <p>
                                ISO 27001 certified and SOC 2 Type II
                                compliant processes engineered to protect
                                sensitive investor financial records.
                            </p>
                        </div>

                        <!-- FEATURE 03 -->
                        <div class="feature-item feature-03"
                            data-aos="fade-up"
                            data-aos-delay="400">

                            <span class="feature-number">03</span>

                            <h3>Multi-Jurisdictional Reach</h3>

                            <p>
                                Full operational readiness tailored for
                                funds domiciled in the US, Cayman Islands,
                                Luxembourg, Singapore, and Europe.
                            </p>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
    <canvas class="constellation-right-bottom"></canvas>
</section>

<section class="fund-section d-none">
    <style>
      .fund-section {
        position: relative;
        isolation: isolate;
        /* background: var(--white); */
        padding: clamp(58px, 7vw, 100px) 0;
        overflow: hidden;
      }
    
      .fund-section .visual-wrapper {
            position: relative;
            isolation: isolate; /* keeps blend mode contained */
            background-color: #f1f2f6;
            border-radius: 12px; /* optional, softens corners */
            overflow: hidden;
        }

        .fund-section .visual-wrapper img {
            display: block;
            width: 100%;
            max-width: 550px;
            height: auto;
            object-fit: contain;
            mix-blend-mode: multiply; /* turns white background into #f1f2f6 */
        }

      .fund-container {
        max-width: 1360px;
      }
    
      /* Left Interactive Cycle Layout */
      .fs-cycle-wrap {
        position: relative;
        width: min(100%, 620px);
        min-height: 550px;
        margin: 0 auto;
        display: grid;
        place-items: center;
      }
    
      .fs-cycle-ring {
        position: absolute;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        border: 1.5px dashed rgba(171, 129, 57, 0.34);
        pointer-events: none;
      }
    
      .fs-cycle-ring::before {
        content: "";
        position: absolute;
        inset: -14px;
        border-radius: 50%;
        border: 1px solid rgba(171, 129, 57, 0.14);
      }
    
      /* Center Hub */
      .fs-hub-circle {
        position: relative;
        z-index: 3;
        width: 216px;
        height: 216px;
        border-radius: 50%;
        background: var(--white);
        border: 6px solid var(--gold-light);
        outline: 1.5px solid rgba(171, 129, 57, 0.35);
        box-shadow: var(--shadow-md);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 20px;
      }
    
      .fs-hub-circle h2 {
        margin: 0;
        font-size: 25px;
        line-height: 1.15;
        font-weight: 700;
        color: var(--brand-dark);
      }
    
      .fs-hub-circle h2 span {
        color: var(--gold-primary);
      }
        
      /* Interactive Pillar Pills */
      .fs-pillar-btn {
        position: absolute;
        z-index: 4;
        width: 200px;
        padding: 11px 13px;
        border-radius: 12px;
        background: var(--white);
        border: 1px solid rgba(171, 129, 57, 0.25);
        box-shadow: var(--shadow-card);
        display: flex;
        align-items: center;
        gap: 10px;
        text-align: left;
        cursor: pointer;
        transition: var(--transition);
      }
        
      .fs-pillar-icon {
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        color: var(--dark-gold);
        display: grid;
        place-items: center;
        font-size: 20px;
        transition: var(--transition);
        border-radius: 5px;
      }
    
      .fs-pillar-btn:hover .fs-pillar-icon{
        background: var(--gold-primary);
        color: var(--white);
      }
    
      .fs-pillar-text {
        font-size: 11.5px;
        font-weight: 600;
        line-height: 1.28;
        color: var(--brand-dark);
      }
    
      /* Positions around ring */
      .fs-pos-top { top: 42px; left: calc(50% - 90px); }
      .fs-pos-bottom { bottom: 42px; left: calc(50% - 90px); }
      .fs-pos-tr { top: 155px; right: 0; }
      .fs-pos-br { bottom: 155px; right: 0; }
      .fs-pos-bl { bottom: 155px; left: 0; }
      .fs-pos-tl { top: 155px; left: 0; }
    
      /* Right Editorial & Active Detail Card */
      .fund-copy {
        position: relative;
        padding: 12px 0 12px 24px;
        text-align: end;
      }
    
      .fund-copy h1 {
        margin: 0;
        color: var(--brand-dark);
        font-size: clamp(32px, 3.2vw, 46px);
        line-height: 1.16;
        font-weight: 600;
        letter-spacing: -1px;
      }
    
      .fund-copy h1 span {
        color: var(--gold-primary);
        font-weight: 700;
      }
    
      .heading-accent {
        width: 64px;
        height: 3px;
        margin: 25px 0 25px auto;
        border-radius: 4px;
        background: var(--gold-primary);
      }
    
      .fund-intro {
        margin: 0 0 22px;
        color: var(--brand-text-sub);
        font-size: 15px;
        line-height: 1.85;
      }
    
      .fund-intro strong {
        color: var(--text-dark);
        font-weight: 600;
      }
    
      @media (max-width: 991.98px) {
        .fund-copy {
          padding-left: 0;
          margin-top: 24px;
        }
      }
    
      @media (max-width: 575.98px) {
        .fund-section {
          padding: 46px 0;
        }
    
        .fs-cycle-wrap {
          min-height: auto;
          display: grid;
          grid-template-columns: repeat(2, minmax(0, 1fr));
          gap: 10px;
        }
    
        .fs-cycle-ring {
          display: none;
        }
    
        .fs-hub-circle {
          grid-column: 1 / -1;
          width: 100%;
          height: auto;
          border-radius: 14px;
          flex-direction: row;
          justify-content: space-between;
          text-align: left;
          padding: 14px 16px;
        }
    
        .fs-pillar-btn,
        .fs-pos-top,
        .fs-pos-tr,
        .fs-pos-br,
        .fs-pos-bottom,
        .fs-pos-bl,
        .fs-pos-tl {
          position: static;
          width: 100%;
          padding: 10px;
          gap: 8px;
        }
    
        .fs-pillar-text {
          font-size: 11px;
        }
      }
    </style>

    <canvas class="constellation-left-top"></canvas>
    <div class="container">
        <div class="row align-items-center gy-4 gy-lg-0">
        <!-- Left: Interactive Service Ring -->
        <div class="col-lg-7" data-aos="fade-right" data-aos-duration="800">
            <div class="fs-cycle-wrap">
            <div class="fs-cycle-ring" aria-hidden="true"></div>

            <div class="fs-hub-circle" data-aos="zoom-in" data-aos-delay="120">
                <h2>Fund <span>Services</span></h2>
            </div>

            <button type="button" class="fs-pillar-btn fs-pos-top is-active" data-aos="fade-down" data-aos-delay="100"
                data-title="Fund Formation & Structuring"
                data-desc="Helping managers set up practical fund vehicles and cross-border structures that fit investor and tax needs.">
                <span class="fs-pillar-icon"><i class="fa-solid fa-layer-group"></i></span>
                <span class="fs-pillar-text">Fund Formation &amp; Structuring</span>
            </button>

            <button type="button" class="fs-pillar-btn fs-pos-tr" data-aos="fade-left" data-aos-delay="150"
                data-title="Fund Accounting & NAV"
                data-desc="Accurate daily or monthly valuation checks, fee tracking, and clear Net Asset Value reporting.">
                <span class="fs-pillar-icon"><i class="fa-solid fa-calculator"></i></span>
                <span class="fs-pillar-text">Fund Accounting &amp; NAV</span>
            </button>

            <button type="button" class="fs-pillar-btn fs-pos-br" data-aos="fade-left" data-aos-delay="200"
                data-title="Investor Services"
                data-desc="Smooth onboarding, capital calls, distributions, and responsive support for limited partners.">
                <span class="fs-pillar-icon"><i class="fa-solid fa-users"></i></span>
                <span class="fs-pillar-text">Investor Services</span>
            </button>

            <button type="button" class="fs-pillar-btn fs-pos-bottom" data-aos="fade-up" data-aos-delay="250"
                data-title="Compliance & Regulatory Support"
                data-desc="Ongoing KYC/AML screening, filings, and regulatory tracking so funds stay ready for inspections.">
                <span class="fs-pillar-icon"><i class="fa-solid fa-shield-halved"></i></span>
                <span class="fs-pillar-text">Compliance &amp; Regulatory Support</span>
            </button>

            <button type="button" class="fs-pillar-btn fs-pos-bl" data-aos="fade-right" data-aos-delay="200"
                data-title="Financial Reporting"
                data-desc="Clean financial statements, investor updates, and audit-ready records across reporting periods.">
                <span class="fs-pillar-icon"><i class="fa-solid fa-chart-column"></i></span>
                <span class="fs-pillar-text">Financial Reporting</span>
            </button>

            <button type="button" class="fs-pillar-btn fs-pos-tl" data-aos="fade-right" data-aos-delay="150"
                data-title="Fund Governance & Administration"
                data-desc="Board coordination, corporate records, and day-to-day administrative oversight across jurisdictions.">
                <span class="fs-pillar-icon"><i class="fa-solid fa-scale-balanced"></i></span>
                <span class="fs-pillar-text">Fund Governance &amp; Administration</span>
            </button>
            </div>
        </div>

        <!-- Right: Editorial Copy & Live Pillar Note -->
        <div class="col-lg-5" data-aos="fade-left" data-aos-duration="800">
            <div class="fund-copy">
            <h1>What are <span>Fund Services?</span></h1>
            <div class="heading-accent"></div>
            <p class="fund-intro">
                <strong>Fund Services</strong> provide comprehensive operational, administrative, and regulatory support to investment funds throughout their lifecycle. From fund establishment and structuring to accounting, investor administration, and regulatory compliance, we help fund managers maintain efficient operations and meet their ongoing obligations across international jurisdictions.
            </p>
            </div>
        </div>
        </div>
    </div>
    <canvas class="constellation-right-bottom"></canvas>

</section>

<!-- 2. CORE SERVICES -->
<section class="ip-suite" id="services">
    <style>
    
        .ip-suite {
            --suite-gold: #b38a36;
            --suite-bg: #eff0f5;
            --suite-text: #111111;
            --suite-muted: #484848;
            position: relative;
            padding: 75px 0 85px;
            /* background: var(--suite-bg); */
            overflow: hidden;
        }
    
        /* Section Heading */
    
        .ip-suite__head {
            text-align: center;
            margin-bottom: 55px;
        }
    
        .ip-title {
            font-family: 'Poppins', sans-serif;
            font-size: 35px;
            font-weight: 600;
            line-height: 1.35;
            letter-spacing: -0.7px;
            color: var(--suite-text);
            margin-bottom: 15px;
        }
    
        .ip-subtitle {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 400;
            line-height: 1.75;
            color: #858585;
            margin: 0;
        }
    
        /* Service Cards */
    
        .ip-card {
                position: relative;
                display: flex;
                width: 100%;
                height: 100%;
                min-height: 205px;
                flex-direction: column;
                padding: clamp(21px, 2.1vw, 29px);
                overflow: hidden;
                border: 1px solid rgba(32, 33, 36, .09);
                border-radius: 5px;
                background: #fff;
                box-shadow: 0 8px 24px rgba(28, 31, 38, .045);
                transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease;
            }
    
        /* Card Header */
    
        .ip-card__head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 19px;
        }
    
        .ip-card__title {
            margin: 0;
            color: var(--gem-ink);
            font-family: inherit;
            font-size: clamp(16px, 1.25vw, 19px);
            font-weight: 600;
            letter-spacing: -.2px;
            line-height: 1.4;
        }
    
        /* SVG Icons */
    
        .ip-card__icon {
            flex: 0 0 65px;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 3px;
        }
    
        .ip-card__icon img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.35s ease;
        }
    
        /* Gold Divider */
    
        .ip-card__divider {
            display: block;
            width: 90px;
            height: 2px;
            background: var(--suite-gold);
            margin-bottom: 18px;
        }
    
        /* Card Description */
    
        .ip-card__desc {
            font-family: 'Poppins', sans-serif;
            font-size: 14.5px;
            font-weight: 400;
            line-height: 1.68;
            color: var(--suite-muted);
            margin: 0;
        }
    
        /* Hover Effect */
    
        .ip-card:hover {
            transform: translateY(-7px);
            border-color: var(--suite-gold);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.07);
        }
    
        .ip-card:hover .ip-card__icon img {
            transform: scale(1.08);
        }
    
        /* =========================================
        RESPONSIVE DESIGN
        ========================================= */
    
        /* Laptop */
    
        @media (max-width: 1199px) {
    
            .ip-card {
                padding: 27px 24px;
                min-height: 320px;
            }
    
            .ip-card__title {
                font-size: 21px;
            }
    
            .ip-card__icon {
                flex-basis: 55px;
                width: 55px;
                height: 55px;
            }
    
            .ip-card__desc {
                font-size: 14px;
            }
    
        }
    
        /* Tablet */
    
        @media (max-width: 991px) {
    
            .ip-suite {
                padding: 65px 0;
            }
    
            .ip-suite__head {
                margin-bottom: 40px;
            }
    
            .ip-title {
                font-size: 31px;
            }
    
            .ip-card {
                min-height: 300px;
                padding: 28px 25px;
            }
    
            .ip-card__title {
                font-size: 22px;
            }
    
        }
    
        /* Mobile */
    
        @media (max-width: 575px) {
    
            .ip-suite {
                padding: 50px 0 55px;
            }
    
            .ip-suite__head {
                margin-bottom: 32px;
                padding: 0 10px;
            }
    
            .ip-title {
                font-size: 25px;
                line-height: 1.4;
                letter-spacing: -0.4px;
            }
    
            .ip-subtitle {
                font-size: 13px;
                line-height: 1.8;
            }
    
            .ip-card {
                min-height: auto;
                padding: 25px 23px;
                border-radius: 15px;
            }
    
            .ip-card__head {
                gap: 12px;
                margin-bottom: 16px;
            }
    
            .ip-card__title {
                font-size: 20px;
                line-height: 1.55;
            }
    
            .ip-card__icon {
                flex-basis: 55px;
                width: 55px;
                height: 55px;
            }
    
            .ip-card__divider {
                width: 75px;
                margin-bottom: 15px;
            }
    
            .ip-card__desc {
                font-size: 14px;
                line-height: 1.75;
            }
    
            .ip-card:hover {
                transform: translateY(-3px);
            }
    
        }
    
    </style>

    <div class="container">

        <!-- SECTION HEADING -->
        <div class="ip-suite__head" data-aos="fade-up">

            <h2 class="ip-title">
                Our Comprehensive Fund Solutions
            </h2>

            <p class="ip-subtitle">
                Tailored corporate finance and regulatory tax advisory modules
                <br class="d-none d-md-block">
                designed for multinational holdings and cross-border expansion.
            </p>

        </div>

        <!-- SERVICES GRID -->
        <div class="row g-4">

            <!-- SERVICE 01 -->
            <div class="col-lg-4 col-md-6"
                data-aos="fade-up" data-aos-delay="0">

                <article class="ip-card"
                        itemscope itemtype="https://schema.org/Service">

                    <div class="ip-card__head">

                        <h3 class="ip-card__title" itemprop="name">
                            24/7 Investor<br class="d-none d-sm-block">
                            Desk Support
                        </h3>

                        <div class="ip-card__icon">
                            <img src="<?= $img ?>/24x7-investor.svg"
                                alt=""
                                loading="lazy">
                        </div>

                    </div>

                    <span class="ip-card__divider"></span>

                    <p class="ip-card__desc" itemprop="description">
                        Multilingual, round-the-clock helpdesk providing
                        rapid inquiry resolution for institutional and
                        retail limited partners (LPs).
                    </p>

                </article>
            </div>


            <!-- SERVICE 02 -->
            <div class="col-lg-4 col-md-6"
                data-aos="fade-up" data-aos-delay="120">

                <article class="ip-card"
                        itemscope itemtype="https://schema.org/Service">

                    <div class="ip-card__head">

                        <h3 class="ip-card__title" itemprop="name">
                            Fund Accounting<br class="d-none d-sm-block">
                            &amp; NAV Assistance
                        </h3>

                        <div class="ip-card__icon">
                            <img src="<?= $img ?>/fund-accounting.svg"
                                alt=""
                                loading="lazy">
                        </div>

                    </div>

                    <span class="ip-card__divider"></span>

                    <p class="ip-card__desc" itemprop="description">
                        Operational support for daily/monthly Net Asset
                        Value (NAV) reconciliations, fee calculations,
                        and reporting verification.
                    </p>

                </article>
            </div>


            <!-- SERVICE 03 -->
            <div class="col-lg-4 col-md-6"
                data-aos="fade-up" data-aos-delay="240">

                <article class="ip-card"
                        itemscope itemtype="https://schema.org/Service">

                    <div class="ip-card__head">

                        <h3 class="ip-card__title" itemprop="name">
                            KYC / AML<br class="d-none d-sm-block">
                            Onboarding
                        </h3>

                        <div class="ip-card__icon">
                            <img src="<?= $img ?>/kyc-aml.svg"
                                alt=""
                                loading="lazy">
                        </div>

                    </div>

                    <span class="ip-card__divider"></span>

                    <p class="ip-card__desc" itemprop="description">
                        Automated and manual Identity Verification (IDV),
                        Anti-Money Laundering screening, and continuous
                        investor compliance checkups.
                    </p>

                </article>
            </div>


            <!-- SERVICE 04 -->
            <div class="col-lg-4 col-md-6"
                data-aos="fade-up" data-aos-delay="0">

                <article class="ip-card"
                        itemscope itemtype="https://schema.org/Service">

                    <div class="ip-card__head">

                        <h3 class="ip-card__title" itemprop="name">
                            Capital Call &amp;<br class="d-none d-sm-block">
                            Distribution Desk
                        </h3>

                        <div class="ip-card__icon">
                            <img src="<?= $img ?>/capital-call.svg"
                                alt=""
                                loading="lazy">
                        </div>

                    </div>

                    <span class="ip-card__divider"></span>

                    <p class="ip-card__desc" itemprop="description">
                        Precision management of capital call notifications,
                        wire confirmation follow-ups, and dividend payout
                        communication.
                    </p>

                </article>
            </div>


            <!-- SERVICE 05 -->
            <div class="col-lg-4 col-md-6"
                data-aos="fade-up" data-aos-delay="120">

                <article class="ip-card"
                        itemscope itemtype="https://schema.org/Service">

                    <div class="ip-card__head">

                        <h3 class="ip-card__title" itemprop="name">
                            Digital LP Portal<br class="d-none d-sm-block">
                            Management
                        </h3>

                        <div class="ip-card__icon">
                            <img src="<?= $img ?>/digital-lp-product.svg"
                                alt=""
                                loading="lazy">
                        </div>

                    </div>

                    <span class="ip-card__divider"></span>

                    <p class="ip-card__desc" itemprop="description">
                        Dedicated technical assistance guiding fund clients
                        through reporting portal access, multi-factor
                        authentication, and statement retrieval.
                    </p>

                </article>
            </div>


            <!-- SERVICE 06 -->
            <div class="col-lg-4 col-md-6"
                data-aos="fade-up" data-aos-delay="240">

                <article class="ip-card"
                        itemscope itemtype="https://schema.org/Service">

                    <div class="ip-card__head">

                        <h3 class="ip-card__title" itemprop="name">
                            Escrow &amp;<br class="d-none d-sm-block">
                            Settlement Operations
                        </h3>

                        <div class="ip-card__icon">
                            <img src="<?= $img ?>/escrow-settlement.svg"
                                alt=""
                                loading="lazy">
                        </div>

                    </div>

                    <span class="ip-card__divider"></span>

                    <p class="ip-card__desc" itemprop="description">
                        Direct assistance with transaction reconciliation,
                        subscription tracking, and escrow confirmation
                        workflows.
                    </p>

                </article>
            </div>

        </div>
    </div>

</section>

<section id="global-scale-expertise" class="fs-scale-section">
    <style>
      .fs-scale-section {
        position: relative;
        font-family: var(--font-family), sans-serif;
        /* background-color: var(--gray-color); */
        background-image: radial-gradient(circle at 12% 25%, rgba(171, 129, 57, 0.06) 0%, transparent 45%),
                          radial-gradient(circle at 88% 75%, rgba(171, 129, 57, 0.07) 0%, transparent 50%);
        padding: 86px 0;
        overflow: hidden;
      }
    
      .fs-scale-title {
        margin: 0 0 18px;
        font-size: clamp(2rem, 3.3vw, 2.75rem);
        font-weight: 600;
        line-height: 1.18;
        letter-spacing: -0.02em;
        color: var(--brand-dark);
      }
    
      .fs-scale-title span {
        color: var(--gold-primary);
      }
    
      .fs-scale-desc {
        margin: 0 0 28px;
        font-size: 1rem;
        line-height: 1.72;
        color: var(--brand-text-sub);
        max-width: 440px;
      }
    
      .fs-expert-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 22px;
        font-size: 0.9375rem;
        font-weight: 500;
        color: var(--gold-primary);
        background-color: var(--white);
        border: 1.5px solid rgba(171, 129, 57, 0.55);
        border-radius: 6px;
        text-decoration: none;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
      }
    
      .fs-expert-btn:hover,
      .fs-expert-btn:focus {
        background-color: var(--gold-primary);
        border-color: var(--gold-primary);
        color: var(--white);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
      }
    
      .fs-stat-card {
        position: relative;
        background: linear-gradient(145deg, var(--gold-primary) 0%, var(--dark-gold) 100%);
        border-radius: 26px;
        padding: 34px 30px;
        min-height: 186px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: var(--shadow-card);
        border: 1px solid rgba(255, 255, 255, 0.16);
        transition: var(--transition);
        overflow: hidden;
      }
    
      .fs-stat-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, transparent 20%, var(--overlay-gold) 50%, transparent 80%);
        transform: translateX(-100%);
        transition: transform 0.65s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none;
      }
    
      .fs-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
      }
    
      .fs-stat-card:hover::before {
        transform: translateX(100%);
      }
    
      .fs-stat-number {
        position: relative;
        z-index: 1;
        margin: 0 0 10px;
        font-size: clamp(2.1rem, 3.1vw, 2.75rem);
        font-weight: 600;
        line-height: 1.1;
        letter-spacing: -0.02em;
        color: #e4c17a;
      }
    
      .fs-stat-caption {
        position: relative;
        z-index: 1;
        margin: 0;
        font-size: 0.9625rem;
        line-height: 1.5;
        font-weight: 400;
        color: rgba(255, 255, 255, 0.94);
        max-width: 240px;
      }
    
      @media (max-width: 991.98px) {
        .fs-scale-section {
          padding: 68px 0;
        }
    
        .fs-scale-copy {
          margin-bottom: 14px;
        }
    
        .fs-scale-desc {
          max-width: 100%;
        }
      }
    
      @media (max-width: 575.98px) {
        .fs-scale-section {
          padding: 54px 0;
        }
    
        .fs-stat-card {
          padding: 26px 22px;
          min-height: 156px;
          border-radius: 20px;
        }
      }
    </style>
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
        <!-- Left Column -->
        <div class="col-lg-5" data-aos="fade-right" data-aos-duration="750">
            <div class="fs-scale-copy">
            <h2 class="fs-scale-title">
                Global scale. Proven<br>
                <span>fund expertise.</span>
            </h2>
            <p class="fs-scale-desc">
                We support fund managers worldwide with the scale, experience and infrastructure required to operate efficiently across markets and asset classes.
            </p>
            <a href="#consultation" class="fs-expert-btn" data-aos="zoom-in" data-aos-delay="180" data-aos-duration="550">
                Speak with an expert
            </a>
            </div>
        </div>

        <!-- Right Column: 2x2 Metric Cards -->
        <div class="col-lg-7">
            <div class="row g-4">
            <div class="col-sm-6" data-aos="fade-up" data-aos-delay="80" data-aos-duration="650">
                <div class="fs-stat-card">
                <div class="fs-stat-number">$ 1.3 tn</div>
                <p class="fs-stat-caption">Assets under administration globally</p>
                </div>
            </div>

            <div class="col-sm-6" data-aos="fade-up" data-aos-delay="160" data-aos-duration="650">
                <div class="fs-stat-card">
                <div class="fs-stat-number">12,000 +</div>
                <p class="fs-stat-caption">12,000 + Fund structures under management</p>
                </div>
            </div>

            <div class="col-sm-6" data-aos="fade-up" data-aos-delay="240" data-aos-duration="650">
                <div class="fs-stat-card">
                <div class="fs-stat-number">50 +</div>
                <p class="fs-stat-caption">Operating in 50+ jurisdictions</p>
                </div>
            </div>

            <div class="col-sm-6" data-aos="fade-up" data-aos-delay="320" data-aos-duration="650">
                <div class="fs-stat-card">
                <div class="fs-stat-number">9 /10</div>
                <p class="fs-stat-caption">Largest private equity fund managers supported</p>
                </div>
            </div>
            </div>
        </div>
        </div>
    </div>
</section>



<!-- Global Fund Safeguards CTA — ALTERNATE EDITORIAL LAYOUT -->
<section class="gem-governance-panel" id="contact" aria-labelledby="gem-governance-panel-title">
    <style>
        .gem-governance-panel {
            --gem-panel-gold: var(--gold-primary, #b38f51);
            --gem-panel-ink: #202124;
            --gem-panel-muted: #686b70;
            position: relative;
            padding: clamp(64px, 8vw, 60px) 0;
            overflow: hidden;
            background: #f1f2f6;
            color: var(--gem-panel-ink);
        }

        .gem-governance-panel *,
        .gem-governance-panel *::before,
        .gem-governance-panel *::after {
            box-sizing: border-box;
        }

        .gem-governance-panel__wrap {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, .92fr);
            align-items: center;
            gap: clamp(44px, 7vw, 104px);
            max-width: 1210px;
            margin: 0 auto;
        }

        .gem-governance-panel__intro {
            max-width: 570px;
        }

        .gem-governance-panel__kicker {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 25px;
            color: #777a7e;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .22em;
            line-height: 1.5;
            text-transform: uppercase;
        }

        .gem-governance-panel__kicker-line {
            display: inline-block;
            width: 35px;
            height: 2px;
            background: var(--gem-panel-gold);
        }

        .gem-governance-panel__intro h2 {
            max-width: 570px;
            margin: 0 0 20px 0;
            font-size: clamp(34px, 4vw, 40px);
            font-weight: 500;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .gem-governance-panel__intro h2 span {
            display: block;
            color: var(--gem-panel-gold);
        }

        .gem-governance-panel__lead {
            max-width: 500px;
            margin: 27px 0 0;
            color: var(--gem-panel-muted);
            font-size: 15px;
            font-weight: 400;
            line-height: 1.9;
        }

        .gem-governance-panel__action {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px 22px;
            margin-top: 34px;
        }

        .gem-governance-panel__button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 25px;
            min-height: 49px;
            padding: 0 20px;
            border: 1px solid var(--gem-panel-gold);
            border-radius: 2px;
            background: var(--gem-panel-gold);
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: background-color .2s ease, color .2s ease, border-color .2s ease;
        }

        .gem-governance-panel__button span {
            font-size: 17px;
            transition: transform .2s ease;
        }

        .gem-governance-panel__button:hover,
        .gem-governance-panel__button:focus-visible {
            border-color: var(--gem-panel-ink);
            background: transparent;
            color: var(--gem-panel-ink);
        }

        .gem-governance-panel__button:hover span {
            transform: translate(2px, -2px);
        }

        .gem-governance-panel__details {
            position: relative;
            padding: 0 0 0 28px;
            border-left: 1px solid #d8d9dd;
        }

        .gem-governance-panel__details-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 0 0 18px;
            border-bottom: 1px solid #d8d9dd;
            color: #55585d;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .11em;
            line-height: 1.5;
            text-transform: uppercase;
        }

        .gem-governance-panel__details-mark {
            color: #9b9da1;
            font-size: 9px;
            font-weight: 500;
            letter-spacing: .12em;
            white-space: nowrap;
        }

        .gem-governance-panel__item {
            display: grid;
            grid-template-columns: 34px minmax(0, 1fr) 42px;
            align-items: center;
            gap: 16px;
            min-height: 120px;
            padding: 10px;
            border-bottom: 1px solid #d8d9dd;
            transition: padding .22s ease, background-color .22s ease;
        }

        .gem-governance-panel__item:hover {
            padding-right: 12px;
            padding-left: 12px;
            background: rgba(255,255,255,.58);
        }

        .gem-governance-panel__number {
            align-self: start;
            padding-top: 3px;
            color: var(--gem-panel-gold);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .08em;
        }

        .gem-governance-panel__item-copy h3 {
            margin: 0 0 7px;
            color: var(--gem-panel-ink);
            font-size: 16px;
            font-weight: 600;
            letter-spacing: -.025em;
            line-height: 1.4;
        }

        .gem-governance-panel__item-copy p {
            max-width: 350px;
            margin: 0 !important;
            color: var(--gem-panel-muted);
            font-size: 12px;
            font-weight: 400;
            line-height: 1.75;
        }

        .gem-governance-panel__icon {
            display: block;
            width: 39px;
            height: 39px;
            color: var(--gem-panel-gold);
            opacity: .9;
        }

        @media (max-width: 991.98px) {
            .gem-governance-panel__wrap {
                grid-template-columns: minmax(0, 1fr);
                gap: 48px;
                max-width: 720px;
            }

            .gem-governance-panel__intro {
                max-width: 680px;
            }

            .gem-governance-panel__details {
                max-width: 680px;
                width: 100%;
                margin: 0 auto;
            }
        }

        @media (max-width: 575.98px) {
            .gem-governance-panel {
                padding: 52px 0 58px;
            }

            .gem-governance-panel__wrap {
                gap: 38px;
            }

            .gem-governance-panel__kicker {
                margin-bottom: 18px;
                font-size: 10px;
                letter-spacing: .17em;
            }

            .gem-governance-panel__intro h2 {
                font-size: clamp(31px, 8.5vw, 39px);
                font-weight: 500;
                line-height: 1.2;
                letter-spacing: -0.5px;
            }

            .gem-governance-panel__lead {
                margin-top: 19px;
                font-size: 14px;
                line-height: 1.8;
            }

            .gem-governance-panel__action {
                align-items: flex-start;
                flex-direction: column;
                gap: 11px;
                margin-top: 25px;
            }

            .gem-governance-panel__button {
                width: 100%;
                max-width: 310px;
            }

            .gem-governance-panel__details {
                padding-left: 16px;
            }

            .gem-governance-panel__details-head {
                align-items: flex-start;
                font-size: 9px;
                letter-spacing: .08em;
            }

            .gem-governance-panel__item {
                grid-template-columns: 25px minmax(0, 1fr) 32px;
                gap: 10px;
                min-height: 116px;
                padding: 19px 0;
            }

            .gem-governance-panel__item:hover {
                padding-right: 5px;
                padding-left: 5px;
            }

            .gem-governance-panel__item-copy h3 {
                font-size: 14px;
            }

            .gem-governance-panel__item-copy p {
                font-size: 11px;
                line-height: 1.65;
            }

            .gem-governance-panel__icon {
                width: 30px;
                height: 30px;
            }

        }

        @media (prefers-reduced-motion: reduce) {
            .gem-governance-panel__button,
            .gem-governance-panel__button span,
            .gem-governance-panel__item {
                transition: none;
            }
        }
    </style>
    <div class="container">
        <div class="gem-governance-panel__wrap">

            <div class="gem-governance-panel__intro">
                <div class="gem-governance-panel__kicker"
                     data-aos="fade-up" data-aos-duration="550">
                    <span class="gem-governance-panel__kicker-line"></span>
                    <span>Global Fund Safeguards</span>
                </div>

                <h2 id="gem-governance-panel-title"
                    data-aos="fade-up" data-aos-duration="650" data-aos-delay="90">
                    Clarity across borders.
                    <span>Confidence in every entity.</span>
                </h2>

                <p class="gem-governance-panel__lead"
                   data-aos="fade-up" data-aos-duration="600" data-aos-delay="180">
                    Safeguarding capital across jurisdictions takes more than tracking balances. It requires strict account segregation, disciplined payout controls and consistent attention to local custody rules.
                </p>

                <div class="gem-governance-panel__action d-none"
                     data-aos="fade-up" data-aos-duration="600" data-aos-delay="260">
                    <a href="mailto:contact@devotioncsp.com" class="gem-governance-panel__button">
                        Speak with a CSP Advisor
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>

            <div class="gem-governance-panel__details"
                 aria-label="Key areas of global entity governance">

                <div class="gem-governance-panel__details-head"
                     data-aos="fade-left" data-aos-duration="550" data-aos-delay="100">
                    <span>Fund Protection, Made Manageable</span>
                </div>

                <article class="gem-governance-panel__item"
                         data-aos="fade-left" data-aos-duration="600" data-aos-delay="180">
                    <span class="gem-governance-panel__number">01</span>
                    <div class="gem-governance-panel__item-copy">
                        <h3>Segregated fund records</h3>
                        <p>Keep investor capital, escrow accounts and audit trails accurately recorded and clearly separated.</p>
                    </div>
                    <svg class="gem-governance-panel__icon" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M13 7.5h16l7 7V40H13z" fill="none" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M29 7.5v8h7M19 23h11M19 29h11M19 35h7" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </article>

                <article class="gem-governance-panel__item"
                         data-aos="fade-left" data-aos-duration="600" data-aos-delay="270">
                    <span class="gem-governance-panel__number">02</span>
                    <div class="gem-governance-panel__item-copy">
                        <h3>Transfer & payout controls</h3>
                        <p>Stay attentive to approval thresholds, settlement windows and jurisdictional authorization rules.</p>
                    </div>
                    <svg class="gem-governance-panel__icon" viewBox="0 0 48 48" aria-hidden="true">
                        <rect x="9" y="12" width="30" height="27" rx="2" fill="none" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M16 8v8M32 8v8M9 20h30M16 26h6M27 26h5M16 32h6" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </article>

                <article class="gem-governance-panel__item"
                         data-aos="fade-left" data-aos-duration="600" data-aos-delay="360">
                    <span class="gem-governance-panel__number">03</span>
                    <div class="gem-governance-panel__item-copy">
                        <h3>Custodial oversight</h3>
                        <p>Coordinate fund safeguards with the banking standards and regulatory practices of each operating territory.</p>
                    </div>
                    <svg class="gem-governance-panel__icon" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M24 7l14 6v10c0 9-5.8 14.5-14 18-8.2-3.5-14-9-14-18V13z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M17.5 24l4.5 4.5 9-10" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </article>

            </div>
        </div>
    </div>
</section>

<section id="consultation" class="fs-cta-section">
    <style>
    
      .fs-cta-section {
        position: relative;
        font-family: var(--font-family), sans-serif;
        background-color: var(--white);
        background-image: url('<?= $img; ?>/Currency-Coin-Plant-with-Stacked-Savings.png');
        background-size: contain;
        background-position: center;
        background-repeat: no-repeat;
        border-top: 1px solid var(--gold-border);
        padding: 150px 0;
        overflow: hidden;
      }
    
      .fs-cta-section::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;
      }
    
      .fs-cta-section .container {
        position: relative;
        z-index: 2;
      }
    
      .fs-cta-heading {
        margin: 0 0 16px;
        font-size: clamp(1.9rem, 3.2vw, 2.65rem);
        font-weight: 600;
        line-height: 1.18;
        letter-spacing: -0.02em;
        color: var(--brand-dark);
      }
    
      .fs-cta-heading span {
        color: var(--gold-primary);
      }
    
      .fs-cta-copy {
        margin: 0 0 28px;
        font-size: 1rem;
        line-height: 1.72;
        color: var(--brand-text-sub);
      }
    
      .fs-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 26px;
        font-size: 0.9375rem;
        font-weight: 500;
        color: var(--white);
        background-color: var(--gold-primary);
        border: 1px solid var(--gold-primary);
        border-radius: 999px;
        text-decoration: none;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
      }
    
      .fs-cta-btn:hover,
      .fs-cta-btn:focus {
        background-color: var(--dark-gold);
        border-color: var(--dark-gold);
        color: var(--white);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
      }
    
      @media (max-width: 991.98px) {
        .fs-cta-section {
          background-position: center right;
          padding: 76px 0;
        }
    
        .fs-cta-section::before {
          background: linear-gradient(
            180deg,
            rgba(255, 255, 255, 0.95) 0%,
            rgba(255, 255, 255, 0.88) 65%,
            rgba(255, 255, 255, 0.75) 100%
          );
        }
    
        .fs-cta-content {
          max-width: 100%;
        }
      }
    
      @media (max-width: 575.98px) {
        .fs-cta-section {
          padding: 60px 0;
          background-position: bottom center;
        }
    
        .fs-cta-content {
          text-align: center;
        }
    
        .fs-cta-btn {
          width: 100%;
        }
      }
    </style>
    <div class="container">
        <div class="row align-items-center">
        <div class="col-lg-8" data-aos="fade-right" data-aos-duration="750">
            <div class="fs-cta-content">
            <h2 class="fs-cta-heading">
                Optimize Your Fund <span>Operations Today</span>
            </h2>
            <p class="fs-cta-copy">
                Partner with Devotion Global Customer Service Provider for institutional-grade fund administration, secure capital safeguards, and 24/7 LP desk support.
            </p>
            <a href="#contact-form" class="fs-cta-btn" data-aos="zoom-in" data-aos-delay="180" data-aos-duration="550">
                Request a Consultation
            </a>
            </div>
        </div>
        </div>
    </div>
    <canvas class="constellation-right-bottom"></canvas>
</section>

<?php include ROOT_PATH . '/elements/footer.php'; ?>
