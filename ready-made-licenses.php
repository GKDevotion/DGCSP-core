<?php 
require_once __DIR__ . '/config.php';
include ROOT_PATH . '/elements/header.php';

$imgDir = '/assets/images/ready-made-licenses';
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

<!-- Home Page Hero Banner (Matches Uploaded Sample Layout) -->
<section class="rml-home-hero position-relative overflow-hidden">
    <style>
        /* Home Hero Section with Soft Off-White to Pure White Gradient (Matches Reference) */
        .rml-home-hero {
            background-color: #f4f4f5;
            min-height: 480px;
            display: flex;
            align-items: center;
        }

        /* Bold Two-Tone Heading */
        .rml-home-title {
            font-size: clamp(2.45rem, 4.2vw, 3.5rem);
            line-height: 1.12;
            letter-spacing: -0.02em;
        }

        /* Subtitle Copy */
        .rml-home-desc {
            font-size: 1.02rem;
            line-height: 1.65;
            color: #525f7f;
            max-width: 440px;
        }

        /* Rectangular Gold Button (Matches Reference) */
        .py-2\.5 {
            padding-top: 0.72rem;
            padding-bottom: 0.72rem;
        }

        .rml-home-btn {
            background-color: #b1862d;
            color: #ffffff;
            border: none;
            border-radius: 3px;
            font-size: 0.94rem;
            letter-spacing: 0.01em;
            box-shadow: 0 4px 12px rgba(163, 120, 27, 0.2);
            transition: all 0.3s ease;
        }

        .rml-home-art-wrap{
            background-color: #f4f4f5;
        }

        .rml-home-btn:hover,
        .rml-home-btn:focus {
            background-color: #936d1f;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(163, 120, 27, 0.28);
        }

        .rml-home-art {
            width: 100%;
            height: auto;
            mix-blend-mode: multiply;
            /* transition: transform 0.5s ease; */
            background-color: transparent;
        }

        /* Responsive Mobile & Tablet Alignment */
        @media (max-width: 991.98px) {
            .rml-home-hero {
                /* background: linear-gradient(180deg, #f3f4f6 0%, #ffffff 60%); */
                text-align: center;
            }
            .rml-home-desc {
                margin-left: auto;
                margin-right: auto;
            }
        }
    </style>
    <div class="container py-lg-5">
        <div class="row align-items-center gy-4">
            
            <!-- Left Content Column -->
            <div class="col-lg-5" data-aos="fade-right" data-aos-duration="800">
                <h1 class="rml-home-title fw-bold mb-3">
                    <span class="d-block text-navy">Ready-Made</span>
                    <span class="d-block text-gold">Licenses</span>
                </h1>

                <p class="rml-home-desc mb-4 pe-lg-2">
                    Launch your regulated operations immediately with our pre-approved financial, crypto, and gaming licenses ready for seamless ownership transfer.
                </p>

                <a href="#request-consultation" class="btn rml-home-btn px-4 py-2.5 fw-semibold">
                    Request Consultation
                </a>
            </div>

            <!-- Right 3D Illustration Column -->
            <div class="col-lg-7 text-center text-lg-end" data-aos="fade-left" data-aos-duration="900" data-aos-delay="120">
                <div class="rml-home-art-wrap mx-auto ms-lg-auto me-lg-0">
                    <img src="<?= $img ?>/ready-made-license-header-hero-banner.png" 
                         alt="Ready-Made License Pre-Approved Entity" 
                         class="img-fluid rml-home-art">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Ready-Made License Benefits Section (Hybrid Layout) -->
<section class="rml-benefits-section py-5">
    <style>
        /* Section Base */
        .rml-benefits-section {
            background-color: #ffffff;
        }

        /* Left Column Typography & Bottom Image */
        .rml-sec-title {
            font-size: clamp(2.1rem, 3.3vw, 2.75rem);
            line-height: 1.15;
            letter-spacing: -0.02em;
        }

        .rml-building-wrap {
            max-width: 340px;
        }

        .rml-building-img {
            width: 100%;
            height: auto;
            mix-blend-mode: multiply;
            transition: transform 0.4s ease;
        }

        .rml-building-wrap:hover .rml-building-img {
            transform: translateY(-4px);
        }

        @media (min-width: 992px) {
            .rml-benefits-intro {
                border-right: 1px solid rgba(163, 120, 27, 0.35);
            }
        }

        /* Slanted Gold "Benefits" Tab & Line */
        .rml-tab-label {
            background-color: var(--rml-gold, #a3781b);
            font-size: 1.05rem;
            letter-spacing: 0.02em;
            position: relative;
            padding-right: 2.2rem !important;
            clip-path: polygon(0 0, 100% 0, 86% 100%, 0% 100%);
        }

        .rml-tab-line {
            height: 1.5px;
            background-color: rgba(163, 120, 27, 0.55);
            margin-left: -10px;
        }

        /* Benefit Card Styling */
        .rml-benefit-card {
            position: relative;
            background-color: #ffffff;
            border: 1px solid rgba(15, 28, 46, 0.07);
            border-radius: 12px;
            padding: 1.5rem 0.9rem 1.65rem;
            box-shadow: 0 6px 20px rgba(15, 28, 46, 0.04);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        /* Bottom-Right Gold Triangle Corner Accent */
        .rml-benefit-card::after {
            content: "";
            position: absolute;
            bottom: 0;
            right: 0;
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, transparent 50%, rgba(163, 120, 27, 0.42) 50%);
            transition: all 0.3s ease;
        }

        .rml-benefit-card:hover {
            transform: translateY(-6px);
            border-color: rgba(163, 120, 27, 0.45);
            box-shadow: 0 14px 28px rgba(15, 28, 46, 0.09);
        }

        .rml-benefit-card:hover::after {
            width: 30px;
            height: 30px;
            background: linear-gradient(135deg, transparent 50%, var(--rml-gold, #a3781b) 50%);
        }

        /* Bootstrap Icon Styling */
        .rml-b-icon {
            font-size: 2.15rem;
            line-height: 1;
            color: var(--rml-gold, #a3781b);
            transition: transform 0.3s ease;
        }

        .rml-benefit-card:hover .rml-b-icon {
            transform: scale(1.12);
        }

        /* Card Title */
        .rml-b-title {
            font-size: 0.88rem;
            font-weight: 600;
            line-height: 1.4;
            color: var(--rml-navy, #0f1c2e);
        }

        /* Bottom Centered Description Strip */
        .rml-bottom-desc-box {
            border-top: 1px solid rgba(163, 120, 27, 0.22);
            max-width: 960px;
        }

        .rml-sec-text {
            font-size: 0.98rem;
            line-height: 1.72;
            color: var(--rml-slate, #4a5568);
        }
    </style>

    <div class="container py-lg-4">
        
        <!-- Top Split Row: Left Title + Image | Right 5x2 Benefits Grid -->
        <div class="row gy-5 align-items-center">
            
            <div class="col-12 text-center mb-3" data-aos="fade-down" data-aos-duration="700">
                <h2 class="rml-sec-title fw-bold mb-4">
                    <span class="text-navy">Immediate</span>
                    <span class="text-gold">Regulatory</span>
                    <span class="text-gold">Presence</span>
                </h2>

                <p class="rml-sec-text mb-3 w-75 m-auto">
                    Launch your regulated operations immediately with our ready-made licenses. These pre-approved financial, crypto, and gaming entities are legally established and ready for ownership transfer, allowing you to operate without waiting months for new regulatory authorization.
                </p>
            </div>
            <!-- Left Column: Title Top + Building Image Bottom -->
            <div class="col-lg-4 rml-benefits-intro d-flex flex-column justify-content-between pe-lg-4 text-center text-lg-start mt-0" data-aos="fade-right" data-aos-duration="800">
                <p class="rml-sec-text fw-medium text-navy mb-0">
                    Whether you are expanding cross-border, connecting payment rails, or entering regulated markets, our turnkey licensed entities provide a fast, compliant, and cost-effective solution.
                </p>
                <div class="rml-building-wrap mx-auto ms-lg-0 mt-2">
                    <img src="<?= $img; ?>/immediate-corporate-presence.png" 
                         alt="Immediate Regulatory Presence Headquarters" 
                         class="img-fluid rml-building-img">
                </div>
            </div>

            <!-- Right Column: Unchanged 5x2 Benefits Grid -->
            <div class="col-lg-8 ps-lg-5 mt-0" data-aos="fade-left" data-aos-duration="900">
                
                <!-- Slanted Gold "Benefits" Header + Horizontal Line -->
                <div class="rml-benefits-header d-flex align-items-center mb-4" data-aos="fade-left" data-aos-duration="750">
                    <div class="rml-tab-label fw-bold text-white px-4 py-2">
                        Benefits
                    </div>
                    <div class="rml-tab-line flex-grow-1"></div>
                </div>

                <!-- 5x2 Responsive Card Grid -->
                <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3">
                    
                    <!-- Card 1 -->
                    <div class="col" data-aos="fade-up" data-aos-delay="50">
                        <div class="rml-benefit-card h-100 text-center">
                            <div class="rml-b-icon mb-3">
                                <i class="bi bi-rocket-takeoff"></i>
                            </div>
                            <h6 class="rml-b-title mb-0">Immediate license availability</h6>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col" data-aos="fade-up" data-aos-delay="100">
                        <div class="rml-benefit-card h-100 text-center">
                            <div class="rml-b-icon mb-3">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <h6 class="rml-b-title mb-0">Faster market entry</h6>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col" data-aos="fade-up" data-aos-delay="150">
                        <div class="rml-benefit-card h-100 text-center">
                            <div class="rml-b-icon mb-3">
                                <i class="bi bi-layers"></i>
                            </div>
                            <h6 class="rml-b-title mb-0">Pre-approved entities</h6>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="col" data-aos="fade-up" data-aos-delay="200">
                        <div class="rml-benefit-card h-100 text-center">
                            <div class="rml-b-icon mb-3">
                                <i class="bi bi-people"></i>
                            </div>
                            <h6 class="rml-b-title mb-0">Suitable for global founders</h6>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="col" data-aos="fade-up" data-aos-delay="250">
                        <div class="rml-benefit-card h-100 text-center">
                            <div class="rml-b-icon mb-3">
                                <i class="bi bi-arrow-repeat"></i>
                            </div>
                            <h6 class="rml-b-title mb-0">Simplified ownership transfer</h6>
                        </div>
                    </div>

                    <!-- Card 6 -->
                    <div class="col" data-aos="fade-up" data-aos-delay="300">
                        <div class="rml-benefit-card h-100 text-center">
                            <div class="rml-b-icon mb-3">
                                <i class="bi bi-bank"></i>
                            </div>
                            <h6 class="rml-b-title mb-0">Active bank & PSP accounts</h6>
                        </div>
                    </div>

                    <!-- Card 7 -->
                    <div class="col" data-aos="fade-up" data-aos-delay="350">
                        <div class="rml-benefit-card h-100 text-center">
                            <div class="rml-b-icon mb-3">
                                <i class="bi bi-file-earmark-check"></i>
                            </div>
                            <h6 class="rml-b-title mb-0">Zero-debt audited history</h6>
                        </div>
                    </div>

                    <!-- Card 8 -->
                    <div class="col" data-aos="fade-up" data-aos-delay="400">
                        <div class="rml-benefit-card h-100 text-center">
                            <div class="rml-b-icon mb-3">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <h6 class="rml-b-title mb-0">Regulatory compliance support</h6>
                        </div>
                    </div>

                    <!-- Card 9 -->
                    <div class="col" data-aos="fade-up" data-aos-delay="450">
                        <div class="rml-benefit-card h-100 text-center">
                            <div class="rml-b-icon mb-3">
                                <i class="bi bi-headset"></i>
                            </div>
                            <h6 class="rml-b-title mb-0">Experienced legal advisory</h6>
                        </div>
                    </div>

                    <!-- Card 10 -->
                    <div class="col" data-aos="fade-up" data-aos-delay="500">
                        <div class="rml-benefit-card h-100 text-center">
                            <div class="rml-b-icon mb-3">
                                <i class="bi bi-globe2"></i>
                            </div>
                            <h6 class="rml-b-title mb-0">Multiple jurisdictions available</h6>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- Bottom Centered Two-Column Description Strip -->
        <div class="rml-bottom-desc-box mx-auto mt-5 pt-4 text-center" data-aos="fade-up" data-aos-delay="200">
            
        </div>

    </div>
</section>

<!-- Optional Flag Icons CDN (if not already included in your <head>) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">

<!-- Global Jurisdictions Available Section -->
<section class="rml-jur-clean-section py-5">
    <style>
        /* Soft Light Grey Section Background (Matches Reference) */
        .rml-jur-clean-section {
            background-color: #f1f2f6;
        }

        /* Section Header */
        .rml-jur-clean-title {
            font-size: clamp(1.9rem, 3.2vw, 2.5rem);
            color: #0b0f19;
            letter-spacing: -0.02em;
        }

        .rml-jur-clean-subtitle {
            font-size: 0.98rem;
            line-height: 1.6;
            color: #6b7280;
            max-width: 560px;
        }

        /* White Rounded Card */
        .rml-clean-card {
            background-color: #ffffff;
            border-radius: 18px;
            border: 1px solid rgba(15, 28, 46, 0.05);
            box-shadow: 0 4px 20px rgba(15, 28, 46, 0.035);
            padding: 2rem 1.85rem;
            transition: transform 0.32s ease, box-shadow 0.32s ease, border-color 0.32s ease;
            margin: 1rem!important;
        }

        .rml-clean-card:hover {
            transform: translateY(-6px);
            border-color: rgba(163, 120, 27, 0.35);
            box-shadow: 0 16px 32px rgba(15, 28, 46, 0.08);
        }

        /* Title & Short Gold Underline */
        .rml-clean-card-title {
            font-size: 1.38rem;
            color: #0b0f19;
            letter-spacing: -0.01em;
        }

        .rml-clean-gold-line {
            width: 54px;
            height: 2px;
            background-color: var(--rml-gold, #a3781b);
            margin-top: 0.65rem;
        }

        /* Circular Flag on Top-Right */
        .rml-clean-flag {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
            background-size: cover;
            flex-shrink: 0;
        }

        /* Description Text */
        .rml-clean-desc {
            font-size: 0.88rem;
            line-height: 1.65;
            color: #6b7280;
        }

        /* "Ideal For:" Label & Two-Column Bullet List */
        .rml-clean-ideal-heading {
            font-size: 0.85rem;
            font-weight: 700;
            color: #0b0f19;
        }

        .rml-clean-list {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }

        .rml-clean-list li {
            position: relative;
            padding-left: 0.95rem;
            font-size: 0.81rem;
            line-height: 1.45;
            color: #1f2937;
            font-weight: 500;
            margin-bottom: 0.55rem;
        }

        .rml-clean-list li:last-child {
            margin-bottom: 0;
        }

        .rml-clean-list li::before {
            content: "•";
            position: absolute;
            left: 0;
            top: -1px;
            color: #0b0f19;
            font-weight: 700;
        }

        .rml-clean-card .fi.fis {
            width: 2em;
        }
    </style>

    <div class="container py-lg-4">
        
        <!-- Centered Header -->
        <div class="text-center mx-auto mb-5" data-aos="fade-up" data-aos-duration="750">
            <h2 class="rml-jur-clean-title fw-bold mb-3">
                Global Jurisdictions <span class="text-gold">Available</span>
            </h2>
            <p class="rml-jur-clean-subtitle mx-auto mb-0">
                Explore our wide selection of pre-approved regulatory licenses tailored across premier international trade and financial hubs.
            </p>
        </div>

        <!-- 3-Column x 2-Row Card Grid -->
        <div class="row g-4">
            
            <!-- Card 1: UK -->
            <div class="col-md-6 col-lg-4 mb-5" data-aos="fade-up" data-aos-delay="50">
                <div class="rml-clean-card h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h3 class="rml-clean-card-title fw-bold mb-0">UK</h3>
                            <div class="rml-clean-gold-line"></div>
                        </div>
                        <span class="rml-clean-flag fi fi-gb fis" title="United Kingdom"></span>
                    </div>

                    <p class="rml-clean-desc mb-4">
                        Acquire an FCA-authorized Small EMI or Payment Institution license without waiting for regulatory approval. UK licensed entities offer tier-1 international credibility and active safeguarding bank accounts.
                    </p>

                    <div class="mt-auto pt-2">
                        <div class="rml-clean-ideal-heading mb-3">Ideal For:</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <ul class="rml-clean-list">
                                    <li>EMI &amp; E-Money</li>
                                    <li>Payment Institutions</li>
                                    <li>FX &amp; Remittance</li>
                                    <li>Open Banking</li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="rml-clean-list">
                                    <li>FinTech Platforms</li>
                                    <li>Cross-Border Trade</li>
                                    <li>Wealth Advisory</li>
                                    <li>Digital Wallets</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Singapore -->
            <div class="col-md-6 col-lg-4 mb-5" data-aos="fade-up" data-aos-delay="120">
                <div class="rml-clean-card h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h3 class="rml-clean-card-title fw-bold mb-0">Singapore</h3>
                            <div class="rml-clean-gold-line"></div>
                        </div>
                        <span class="rml-clean-flag fi fi-sg fis" title="Singapore"></span>
                    </div>

                    <p class="rml-clean-desc mb-4">
                        Enter one of Asia's leading financial hubs with a MAS-regulated payment or fund management entity. Ready-made Singapore licenses enable instant APAC expansion with institutional banking access.
                    </p>

                    <div class="mt-auto pt-2">
                        <div class="rml-clean-ideal-heading mb-3">Ideal For:</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <ul class="rml-clean-list">
                                    <li>FinTech &amp; Payments</li>
                                    <li>Fund Management</li>
                                    <li>Digital Token (DPT)</li>
                                    <li>Wealth Structuring</li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="rml-clean-list">
                                    <li>APAC Expansion</li>
                                    <li>Asset Management</li>
                                    <li>Family Offices</li>
                                    <li>Remittance Rails</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Hong Kong -->
            <div class="col-md-6 col-lg-4 mb-5" data-aos="fade-up" data-aos-delay="190">
                <div class="rml-clean-card h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h3 class="rml-clean-card-title fw-bold mb-0">Hong Kong</h3>
                            <div class="rml-clean-gold-line"></div>
                        </div>
                        <span class="rml-clean-flag fi fi-hk fis" title="Hong Kong"></span>
                    </div>

                    <p class="rml-clean-desc mb-4">
                        Expand into Asia with a Hong Kong ready-made Money Service Operator (MSO) or SFC-licensed entity. Ideal for currency exchange, cross-border settlement, and regulated financial operations.
                    </p>

                    <div class="mt-auto pt-2">
                        <div class="rml-clean-ideal-heading mb-3">Ideal For:</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <ul class="rml-clean-list">
                                    <li>MSO Remittance</li>
                                    <li>Currency Exchange</li>
                                    <li>Cross-Border Trade</li>
                                    <li>Securities Advisory</li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="rml-clean-list">
                                    <li>Asset Management</li>
                                    <li>Payment Gateways</li>
                                    <li>Treasury Hubs</li>
                                    <li>Global Settlement</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: UAE -->
            <div class="col-md-6 col-lg-4 mb-5" data-aos="fade-up" data-aos-delay="260">
                <div class="rml-clean-card h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h3 class="rml-clean-card-title fw-bold mb-0">UAE</h3>
                            <div class="rml-clean-gold-line"></div>
                        </div>
                        <span class="rml-clean-flag fi fi-ae fis" title="UAE"></span>
                    </div>

                    <p class="rml-clean-desc mb-4">
                        Start regulated operations immediately in the UAE with a ready-made DIFC, ADGM, or VARA licensed entity. Benefit from 100% foreign ownership, tax efficiency, and rapid regulatory handover.
                    </p>

                    <div class="mt-auto pt-2">
                        <div class="rml-clean-ideal-heading mb-3">Ideal For:</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <ul class="rml-clean-list">
                                    <li>VARA Crypto &amp; Web3</li>
                                    <li>Brokerage &amp; FX</li>
                                    <li>FinTech Innovation</li>
                                    <li>Wealth Advisory</li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="rml-clean-list">
                                    <li>Financial Services</li>
                                    <li>Fund Management</li>
                                    <li>MENA Expansion</li>
                                    <li>Payment Processing</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 5: Lithuania (EU) -->
            <div class="col-md-6 col-lg-4 mb-5" data-aos="fade-up" data-aos-delay="330">
                <div class="rml-clean-card h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h3 class="rml-clean-card-title fw-bold mb-0">Lithuania (EU)</h3>
                            <div class="rml-clean-gold-line"></div>
                        </div>
                        <span class="rml-clean-flag fi fi-in fis" title="Lithuania"></span>
                    </div>

                    <p class="rml-clean-desc mb-4">
                        Acquire a pre-incorporated Indian company and start business operations immediately. Our shelf companies are fully compliant and ideal for domestic and international investors looking for a quick business setup. 
                    </p>

                    <div class="mt-auto pt-2">
                        <div class="rml-clean-ideal-heading mb-3">Ideal For:</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <ul class="rml-clean-list">
                                    <li>IT Companies</li>
                                    <li>Consulting Firms</li>
                                    <li>Trading Businesses</li>
                                    <li>Import & Export</li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="rml-clean-list">
                                    <li>E-commerce</li>
                                    <li>Manufacturing</li>
                                    <li>Professional Service</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 6: Mauritius -->
            <div class="col-md-6 col-lg-4 mb-5" data-aos="fade-up" data-aos-delay="400">
                <div class="rml-clean-card h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h3 class="rml-clean-card-title fw-bold mb-0">Mauritius</h3>
                            <div class="rml-clean-gold-line"></div>
                        </div>
                        <span class="rml-clean-flag fi fi-mu fis" title="Mauritius"></span>
                    </div>

                    <p class="rml-clean-desc mb-4">
                        Mauritius is a preferred whitelisted jurisdiction for FSC Investment Dealer (Forex/CFD) licenses and global funds. Our ready-made entities provide tax-efficient, globally recognized regulatory structures.
                    </p>

                    <div class="mt-auto pt-2">
                        <div class="rml-clean-ideal-heading mb-3">Ideal For:</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <ul class="rml-clean-list">
                                    <li>Forex &amp; CFD Brokers</li>
                                    <li>Investment Dealers</li>
                                    <li>Global Funds (CIS)</li>
                                    <li>Wealth Structuring</li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="rml-clean-list">
                                    <li>Payment Intermediary</li>
                                    <li>Asset Management</li>
                                    <li>Family Offices</li>
                                    <li>Global Investments</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include ROOT_PATH . '/elements/footer.php'; ?>
