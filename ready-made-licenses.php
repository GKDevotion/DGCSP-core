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
                    Launch your regulated operations immediately with our pre-approved financial, cryptoand gaming licenses ready for seamless ownership transfer.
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
            stroke-width: 1;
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
        <h2 id="why-csp-heading" class="csp-heading">Why Work With Devotion Global CSP?</h2>

        <div class="csp-grid">
            <!-- 1. Jurisdiction and license coordination -->
            <div class="csp-item">
                <div class="csp-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M3 12h18"></path>
                        <path d="M12 3a15 15 0 0 1 0 18"></path>
                        <path d="M12 3a15 15 0 0 0 0 18"></path>
                    </svg>
                </div>
                <h3 class="csp-item-title">Jurisdiction and license coordination</h3>
                <p class="csp-item-desc">
                    Compare available options against your planned activities and target markets.
                </p>
            </div>

            <!-- 2. Structured information gathering -->
            <div class="csp-item">
                <div class="csp-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"></path>
                        <rect x="9" y="3" width="6" height="4" rx="1"></rect>
                        <path d="M9 12h6"></path>
                        <path d="M9 16h4"></path>
                    </svg>
                </div>
                <h3 class="csp-item-title">Structured information gathering</h3>
                <p class="csp-item-desc">
                    Organize entity, licenseand transfer details for review by your advisers.
                </p>
            </div>

            <!-- 3. Coordinated local support -->
            <div class="csp-item">
                <div class="csp-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <h3 class="csp-item-title">Coordinated local support</h3>
                <p class="csp-item-desc">
                    Connect with relevant local professionals and service providers during the process.
                </p>
            </div>

            <!-- 4. Clear transfer planning -->
            <div class="csp-item">
                <div class="csp-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12h6l3-7 3 14 3-7h3"></path>
                    </svg>
                </div>
                <h3 class="csp-item-title">Clear transfer planning</h3>
                <p class="csp-item-desc">
                    Track information requests, responsibilitiesand approval steps through the proposed handover.
                </p>
            </div>

            <!-- 5. Post-acquisition administration -->
            <div class="csp-item">
                <div class="csp-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                        <path d="M7 8h10"></path>
                        <path d="M7 12h6"></path>
                        <path d="M7 16h8"></path>
                    </svg>
                </div>
                <h3 class="csp-item-title">Post-acquisition administration</h3>
                <p class="csp-item-desc">
                    Coordinate agreed corporate records and ongoing entity administration after completion.
                </p>
            </div>

            <!-- 6. One point of contact -->
            <div class="csp-item">
                <div class="csp-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        <path d="M8 10h8"></path>
                        <path d="M8 14h5"></path>
                    </svg>
                </div>
                <h3 class="csp-item-title">One point of contact</h3>
                <p class="csp-item-desc">
                    Keep communication between your business, advisers, providersand transaction participants organized.
                </p>
            </div>
        </div>
    </div>
</section>

<section id="ready-made-entity" class="dg-entity-section">
  <style>
    .dg-entity-section {
      --gold: var(--brand-gold, var(--gold-primary, #ab8139));
      --gold-deep: var(--gold-hover, #8d6828);
      background-color: #f1f2f6;
      padding: 96px 0 104px;
      overflow: hidden;
    }

    .dg-entity-title {
      font-size: clamp(1.85rem, 3vw, 2.45rem);
      font-weight: 800;
      color: #0b0d10;
      letter-spacing: -0.025em;
      line-height: 1.18;
      margin-bottom: 14px;
    }

    .dg-entity-divider {
      width: 50px;
      height: 2px;
      border-radius: 999px;
      background-color: var(--gold);
      margin: 24px 0 24px auto;
      transition: width 0.35s ease;
    }

    .dg-entity-section:hover .dg-entity-divider {
      width: 112px;
    }

    .dg-entity-copy {
      font-size: 1rem;
      line-height: 1.8;
      color: #4b5563;
      margin-bottom: 26px;
    }

    .dg-entity-notes {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 12px;
    }

    .dg-entity-note {
      background-color: #f9f9fb;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 14px 14px;
      transition: transform 0.3s ease, border-color 0.3s ease, background-color 0.3s ease;
    }

    .dg-entity-note:hover {
      transform: translateY(-3px);
      background-color: #ffffff;
      border-color: #d4b475;
    }

    .dg-entity-note strong {
      display: block;
      font-size: 0.84rem;
      font-weight: 700;
      color: #0b0d10;
      margin-bottom: 3px;
    }

    .dg-entity-note span {
      font-size: 0.78rem;
      color: #6b7280;
      line-height: 1.4;
      display: block;
    }

    @media (max-width: 575.98px) {
      .dg-entity-section {
        padding: 68px 0 76px;
      }
      .dg-entity-notes {
        grid-template-columns: 1fr;
      }
    }
  </style>

  <div class="container">
    <div class="row align-items-center g-4 g-lg-5">
      <!-- Left Hub-and-Spoke Vector Diagram -->
      <div class="col-lg-6" data-aos="fade-right" data-aos-duration="750">
        
      </div>

      <!-- Right Content Column -->
      <div class="col-lg-6" data-aos="fade-left" data-aos-duration="750">
        <h2 class="dg-entity-title text-end">What Is a Ready-Made Licensed Entity?</h2>
        <div class="dg-entity-divider" aria-hidden="true"></div>
        <p class="dg-entity-copy text-end">
          A ready-made licensed entity is an already established company that holds a specific regulatory authorization. Subject to regulator requirements and approval, an eligible buyer may acquire the entity and apply to take ownership or control. The license, permitted activitiesand transfer process depend on the jurisdiction and regulator.
        </p>

        <div class="dg-entity-notes">
          <div class="dg-entity-note">
            <strong>Scope</strong>
            <span>Pre-authorized corporate vehicle</span>
          </div>
          <div class="dg-entity-note">
            <strong>Governance</strong>
            <span>Subject to regulator vetting</span>
          </div>
          <div class="dg-entity-note">
            <strong>Transfer</strong>
            <span>Jurisdiction-specific rules</span>
          </div>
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

            </div>
            <!-- Left Column: Title Top + Building Image Bottom -->
            <div class="col-lg-4 rml-benefits-intro d-flex flex-column justify-content-between pe-lg-4 text-center text-lg-start mt-0" data-aos="fade-right" data-aos-duration="800">
                <p class="rml-sec-text mb-3 m-auto">
                    Launch your regulated operations immediately with our ready-made licenses. These pre-approved financial, cryptoand gaming entities are legally established and ready for ownership transfer, allowing you to operate without waiting months for new regulatory authorization.
                </p>

                <p class="rml-sec-text fw-medium text-navy mb-0">
                    Whether you are expanding cross-border, connecting payment rails, or entering regulated markets, our turnkey licensed entities provide a fast, compliantand cost-effective solution.
                </p>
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
                        Expand into Asia with a Hong Kong ready-made Money Service Operator (MSO) or SFC-licensed entity. Ideal for currency exchange, cross-border settlementand regulated financial operations.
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
                        Start regulated operations immediately in the UAE with a ready-made DIFC, ADGM, or VARA licensed entity. Benefit from 100% foreign ownership, tax efficiencyand rapid regulatory handover.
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

<section id="license-categories" class="dg-license-cats">
  <style>
    .dg-license-cats {
      --gold: var(--brand-gold, var(--gold-primary, #ab8139));
      --gold-deep: var(--gold-hover, #8d6828);
      background-color: #ffffff;
      padding: 96px 0 104px;
      overflow: hidden;
    }

    /* Sticky Left Column */
    .dg-cats-sticky {
      position: sticky;
      top: 96px;
    }

    .dg-cats-title {
      font-size: clamp(1.9rem, 3.1vw, 2.5rem);
      font-weight: 800;
      color: #0b0d10;
      letter-spacing: -0.025em;
      line-height: 1.18;
      margin-bottom: 14px;
    }

    .dg-cats-lead {
      font-size: 0.96rem;
      line-height: 1.72;
      color: #5b616e;
      margin-bottom: 24px;
    }

    /* Right Index Rows */
    .dg-cats-list {
      display: flex;
      flex-direction: column;
      border-top: 1px solid #e5e7eb;
    }

    .dg-cat-row {
      position: relative;
      display: grid;
      grid-template-columns: 64px 1fr 28px;
      align-items: center;
      gap: 18px;
      padding: 24px 20px 24px 12px;
      border-bottom: 1px solid #e5e7eb;
      background-color: #ffffff;
      transition: background-color 0.32s ease, padding-left 0.32s ease;
    }

    .dg-cat-row::before {
      content: "";
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 3px;
      background-color: var(--gold);
      transform: scaleY(0);
      transform-origin: center;
      transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .dg-cat-row:hover {
      background-color: #faf9f6;
      padding-left: 20px;
    }

    .dg-cat-row:hover::before {
      transform: scaleY(1);
    }

    .dg-cat-index {
      font-size: 0.9rem;
      font-weight: 800;
      letter-spacing: 0.06em;
      color: var(--gold-deep);
      background-color: rgba(171, 129, 57, 0.11);
      border: 1px solid rgba(171, 129, 57, 0.25);
      width: 52px;
      height: 52px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .dg-cat-row:hover .dg-cat-index {
      background-color: var(--gold);
      color: #ffffff;
    }

    .dg-cat-name {
      font-size: 1.14rem;
      font-weight: 700;
      color: #0b0d10;
      line-height: 1.3;
      margin: 0 0 5px;
      transition: color 0.3s ease;
    }

    .dg-cat-row:hover .dg-cat-name {
      color: var(--gold-deep);
    }

    .dg-cat-desc {
      font-size: 0.9rem;
      line-height: 1.6;
      color: #5b616e;
      margin: 0;
    }

    .dg-cat-arrow {
      font-size: 1.1rem;
      color: #9ca3af;
      text-align: right;
      transition: transform 0.3s ease, color 0.3s ease;
    }

    .dg-cat-row:hover .dg-cat-arrow {
      color: var(--gold-deep);
      transform: translateX(4px);
    }

    /* Disclaimer Footnote */
    .dg-cats-disclaimer {
      margin-top: 32px;
      padding: 18px 22px;
      border-radius: 14px;
      background-color: #f8f8fa;
      border: 1px solid #e5e7eb;
      border-left: 3px solid var(--gold);
      font-size: 0.88rem;
      font-style: italic;
      line-height: 1.68;
      color: #4b5563;
    }

    @media (max-width: 991.98px) {
      .dg-cats-sticky {
        position: static;
        margin-bottom: 12px;
      }
    }

    @media (max-width: 575.98px) {
      .dg-license-cats {
        padding: 68px 0 76px;
      }
      .dg-cat-row {
        grid-template-columns: 48px 1fr;
        gap: 14px;
        padding: 20px 12px;
      }
      .dg-cat-index {
        width: 46px;
        height: 46px;
        font-size: 0.82rem;
      }
      .dg-cat-arrow {
        display: none;
      }
    }
  </style>

  <div class="container">
    <div class="row g-5 align-items-start">
      <!-- Left Sticky Header -->
      <div class="col-lg-4" data-aos="fade-right" data-aos-duration="700">
        <div class="dg-cats-sticky">
          <h2 class="dg-cats-title">License Categories Available</h2>
          <p class="dg-cats-lead">
            Explore core authorization verticals commonly aligned with ready-made entities and cross-border structuring.
          </p>
          <p class="dg-cats-disclaimer">
            The activity permitted under a license is defined by its exact regulatory scope. The category descriptions above are general and should be matched to each entity’s authorization.
        </p>
        </div>
      </div>

      <!-- Right Editorial Index -->
      <div class="col-lg-8" data-aos="fade-left" data-aos-duration="700">
        <div class="dg-cats-list">
          <div class="dg-cat-row" data-aos="fade-up" data-aos-delay="40" data-aos-duration="500">
            <div class="dg-cat-index">01</div>
            <div>
              <h3 class="dg-cat-name">Payments &amp; E-Money</h3>
              <p class="dg-cat-desc">For businesses planning payment services, e-money products, or regulated payment accounts.</p>
            </div>
            <div class="dg-cat-arrow" aria-hidden="true">&#8594;</div>
          </div>

          <div class="dg-cat-row" data-aos="fade-up" data-aos-delay="90" data-aos-duration="500">
            <div class="dg-cat-index">02</div>
            <div>
              <h3 class="dg-cat-name">Money Services &amp; Remittance</h3>
              <p class="dg-cat-desc">For businesses handling currency exchange, money transfer, or remittance services.</p>
            </div>
            <div class="dg-cat-arrow" aria-hidden="true">&#8594;</div>
          </div>

          <div class="dg-cat-row" data-aos="fade-up" data-aos-delay="140" data-aos-duration="500">
            <div class="dg-cat-index">03</div>
            <div>
              <h3 class="dg-cat-name">Investment &amp; Fund Services</h3>
              <p class="dg-cat-desc">For firms providing investment dealing, fund management, or related financial services.</p>
            </div>
            <div class="dg-cat-arrow" aria-hidden="true">&#8594;</div>
          </div>

          <div class="dg-cat-row" data-aos="fade-up" data-aos-delay="190" data-aos-duration="500">
            <div class="dg-cat-index">04</div>
            <div>
              <h3 class="dg-cat-name">Digital Assets &amp; Virtual Assets</h3>
              <p class="dg-cat-desc">For eligible businesses working in digital asset, crypto, or virtual asset markets.</p>
            </div>
            <div class="dg-cat-arrow" aria-hidden="true">&#8594;</div>
          </div>

          <div class="dg-cat-row" data-aos="fade-up" data-aos-delay="240" data-aos-duration="500">
            <div class="dg-cat-index">05</div>
            <div>
              <h3 class="dg-cat-name">Brokerage &amp; Foreign Exchange</h3>
              <p class="dg-cat-desc">For businesses offering brokerage, foreign exchange, or related trading services.</p>
            </div>
            <div class="dg-cat-arrow" aria-hidden="true">&#8594;</div>
          </div>

          <div class="dg-cat-row" data-aos="fade-up" data-aos-delay="290" data-aos-duration="500">
            <div class="dg-cat-index">06</div>
            <div>
              <h3 class="dg-cat-name">Gaming &amp; Specialized Activities</h3>
              <p class="dg-cat-desc">For operators seeking an entity authorized for specific regulated gaming or specialist activities.</p>
            </div>
            <div class="dg-cat-arrow" aria-hidden="true">&#8594;</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="acquisition-arc-timeline" class="dg-arc-timeline-section">
  <style>
    .dg-arc-timeline-section { background:#f1f2f6; padding:96px 0; overflow:hidden; }
    .dg-arc-header { text-align:center; margin:0 auto 56px; }
    .dg-arc-title { font-size:clamp(1.85rem,3vw,2.45rem); font-weight:800; color:#0b0d10; letter-spacing:-.025em; line-height:1.2; margin:0 0 12px; }
    .dg-arc-subtitle { font-size:.96rem; line-height:1.65; color:#5b616e; margin:0; }
    .dg-arc-stage { max-width:1220px; margin:0 auto; }

    .dg-arc-timeline-section [data-step="1"] { --step-color:#5b7696; }
    .dg-arc-timeline-section [data-step="2"] { --step-color:#c67b44; }
    .dg-arc-timeline-section [data-step="3"] { --step-color:#8b9467; }
    .dg-arc-timeline-section [data-step="4"] { --step-color:#ab8139; }
    .dg-arc-timeline-section [data-step="5"] { --step-color:#5b8779; }

    /* gap 0 + slot padding: column centres stay exactly at 10/30/50/70/90% */
    .dg-arc-cards { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); position:relative; z-index:2; }
    .dg-arc-slot { display:flex; padding:28px 9px 0; }
    .dg-arc-card { position:relative; width:100%; display:flex; flex-direction:column; align-items:center; text-align:center;
      background:#fff; border:2px solid var(--step-color); border-radius:26px 26px 18px 18px; padding:44px 16px 22px;
      box-shadow:0 10px 24px rgba(15,23,42,.05); transition:transform .3s, box-shadow .3s, opacity .3s; }
    .dg-arc-icon { position:absolute; top:-28px; left:50%; transform:translateX(-50%); width:56px; height:56px; border-radius:50%;
      background:#fff; border:4px solid var(--step-color); color:var(--step-color); display:flex; align-items:center; justify-content:center;
      transition:background-color .3s, color .3s; }
    .dg-arc-icon svg { width:22px; height:22px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
    .dg-arc-card-title { font-size:1rem; font-weight:700; color:#0b0d10; line-height:1.3; margin:0 0 8px; }
    .dg-arc-card-desc { font-size:.82rem; line-height:1.55; color:#5b616e; margin:0 0 16px; }
    .dg-arc-pill { margin-top:auto; min-width:98px; padding:6px 14px; border-radius:999px; background:var(--step-color); color:#fff;
      font-size:.75rem; font-weight:800; letter-spacing:.08em; }

    .dg-arc-hub-svg { display:block; width:100%; height:auto; overflow:visible; }
    .dg-arc-line { fill:none; stroke:#c5cbd4; stroke-width:2; transition:stroke .3s, stroke-width .3s; }
    .dg-arc-dot { fill:var(--step-color); stroke:#fff; stroke-width:2; }
    .dg-arc-seg { fill:none; stroke:var(--step-color); stroke-width:85; transition:stroke-width .3s; }
    .dg-arc-num { fill:#fff; font-size:22px; font-weight:800; text-anchor:middle; }
    .dg-arc-hub-svg g[data-step] { cursor:pointer; transition:opacity .3s; }

    /* Highlight */
    .has-active .dg-arc-card, .has-active .dg-arc-hub-svg g[data-step] { opacity:.45; }
    .has-active .is-active .dg-arc-card, .has-active .dg-arc-hub-svg g.is-active { opacity:1; }
    .is-active .dg-arc-card { transform:translateY(-6px); box-shadow:0 0 0 4px color-mix(in srgb,var(--step-color) 22%,transparent), 0 18px 34px rgba(15,23,42,.12); }
    .is-active .dg-arc-icon { background:var(--step-color); color:#fff; }
    .is-active .dg-arc-line { stroke:var(--step-color); stroke-width:4; }
    .is-active .dg-arc-seg { stroke-width:101; }

    @media (max-width:1199.98px) {
      .dg-arc-cards { grid-template-columns:repeat(3,minmax(0,1fr)); row-gap:24px; }
      .dg-arc-hub-wrap { display:none; }
    }
    @media (max-width:767.98px) { .dg-arc-cards { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media (max-width:575.98px) {
      .dg-arc-timeline-section { padding:68px 0 76px; }
      .dg-arc-cards { grid-template-columns:1fr; }
    }
  </style>

  <div class="container">
    <div class="dg-arc-header" data-aos="fade-up">
      <h2 class="dg-arc-title">How the Acquisition Process Works</h2>
      <p class="dg-arc-subtitle">Five structured stages from initial scoping to regulator approval and operational handover.</p>
    </div>

    <div class="dg-arc-stage">
      <div class="dg-arc-cards">
        <div class="dg-arc-slot" data-step="1" data-aos="fade-up" data-aos-delay="60">
          <div class="dg-arc-card" tabindex="0">
            <div class="dg-arc-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><circle cx="12" cy="12" r="7"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/></svg></div>
            <h3 class="dg-arc-card-title">Define Your Requirements</h3>
            <p class="dg-arc-card-desc">Identify your target market, planned activities, jurisdictionand needs.</p>
            <span class="dg-arc-pill">STEP 01</span>
          </div>
        </div>
        <div class="dg-arc-slot" data-step="2" data-aos="fade-up" data-aos-delay="120">
          <div class="dg-arc-card" tabindex="0">
            <div class="dg-arc-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 10.5L12 3l9 7.5M5 9.5V20h14V9.5"/></svg></div>
            <h3 class="dg-arc-card-title">Review Suitable Entities</h3>
            <p class="dg-arc-card-desc">Compare license scope, status, ownership structureand transfer terms.</p>
            <span class="dg-arc-pill">STEP 02</span>
          </div>
        </div>
        <div class="dg-arc-slot" data-step="3" data-aos="fade-up" data-aos-delay="180">
          <div class="dg-arc-card" tabindex="0">
            <div class="dg-arc-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/></svg></div>
            <h3 class="dg-arc-card-title">Complete Due Diligence</h3>
            <p class="dg-arc-card-desc">Legal, complianceand financial advisers verify records and suitability.</p>
            <span class="dg-arc-pill">STEP 03</span>
          </div>
        </div>
        <div class="dg-arc-slot" data-step="4" data-aos="fade-up" data-aos-delay="240">
          <div class="dg-arc-card" tabindex="0">
            <div class="dg-arc-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M21.21 15.89A10 10 0 1 1 8 2.83M22 12A10 10 0 0 0 12 2v10z"/></svg></div>
            <h3 class="dg-arc-card-title">Apply for Approvals</h3>
            <p class="dg-arc-card-desc">Submit ownership and control filings to regulators and institutions.</p>
            <span class="dg-arc-pill">STEP 04</span>
          </div>
        </div>
        <div class="dg-arc-slot" data-step="5" data-aos="fade-up" data-aos-delay="300">
          <div class="dg-arc-card" tabindex="0">
            <div class="dg-arc-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
            <h3 class="dg-arc-card-title">Handover &amp; Transition</h3>
            <p class="dg-arc-card-desc">Coordinate records, appointments, bankingand operational handover.</p>
            <span class="dg-arc-pill">STEP 05</span>
          </div>
        </div>
      </div>

      <!-- Round arc: centre (500,310), 5 equal segments -->
      <div class="dg-arc-hub-wrap" data-aos="fade-up" data-aos-delay="180">
        <svg class="dg-arc-hub-svg" viewBox="0 0 1000 315" role="img" aria-label="Five steps connected to a semicircle numbered 01 to 05">
          <g data-step="1">
            <path class="dg-arc-line" d="M100 -8 V215.8 Q100 235.8 120 235.8 H272"/>
            <path class="dg-arc-seg" d="M302.5 306.6 A197.5 197.5 0 0 1 338.2 196.7"/>
            <circle class="dg-arc-dot" cx="272" cy="235.8" r="6"/>
            <text class="dg-arc-num" x="312" y="257">01</text>
          </g>
          <g data-step="2">
            <path class="dg-arc-line" d="M300 -8 V95.8 Q300 115.8 320 115.8 H359"/>
            <path class="dg-arc-seg" d="M342.3 191.1 A197.5 197.5 0 0 1 435.7 123.3"/>
            <circle class="dg-arc-dot" cx="359" cy="115.8" r="6"/>
            <text class="dg-arc-num" x="384" y="158">02</text>
          </g>
          <g data-step="3">
            <path class="dg-arc-line" d="M500 -8 V70"/>
            <path class="dg-arc-seg" d="M442.3 121.1 A197.5 197.5 0 0 1 557.7 121.1"/>
            <circle class="dg-arc-dot" cx="500" cy="70" r="6"/>
            <text class="dg-arc-num" x="500" y="120">03</text>
          </g>
          <g data-step="4">
            <path class="dg-arc-line" d="M700 -8 V95.8 Q700 115.8 680 115.8 H641"/>
            <path class="dg-arc-seg" d="M564.3 123.3 A197.5 197.5 0 0 1 657.7 191.1"/>
            <circle class="dg-arc-dot" cx="641" cy="115.8" r="6"/>
            <text class="dg-arc-num" x="616" y="158">04</text>
          </g>
          <g data-step="5">
            <path class="dg-arc-line" d="M900 -8 V215.8 Q900 235.8 880 235.8 H728"/>
            <path class="dg-arc-seg" d="M661.8 196.7 A197.5 197.5 0 0 1 697.5 306.6"/>
            <circle class="dg-arc-dot" cx="728" cy="235.8" r="6"/>
            <text class="dg-arc-num" x="688" y="257">05</text>
          </g>
        </svg>
      </div>
    </div>
  </div>

  <script>
    (function () {
      var root = document.getElementById('acquisition-arc-timeline');
      var items = root.querySelectorAll('[data-step]');
      function setStep(step) {
        root.classList.toggle('has-active', !!step);
        items.forEach(function (el) { el.classList.toggle('is-active', el.dataset.step === step); });
      }
      items.forEach(function (el) {
        el.addEventListener('mouseenter', function () { setStep(el.dataset.step); });
        el.addEventListener('mouseleave', function () { setStep(null); });
        el.addEventListener('focusin', function () { setStep(el.dataset.step); });
        el.addEventListener('focusout', function () { setStep(null); });
      });
    })();
  </script>
</section>

<section id="due-diligence-before-acquisition" class="dg-dd-section">
  <style>
    .dg-dd-section {
      --gold: var(--brand-gold, var(--gold-primary, #ab8139));
      --gold-deep: var(--gold-hover, #8d6828);
      background-color: #ffffff;
      padding: 96px 0 104px;
      overflow: hidden;
    }

    /* Sticky Left Header */
    .dg-dd-sticky {
      position: sticky;
      top: 96px;
    }

    .dg-dd-title {
      font-size: clamp(1.85rem, 3vw, 2.45rem);
      font-weight: 800;
      color: #0b0d10;
      letter-spacing: -0.025em;
      line-height: 1.18;
      margin: 0 0 14px;
    }

    .dg-dd-divider {
      width: 72px;
      height: 3px;
      border-radius: 999px;
      background-color: var(--gold);
      margin-bottom: 20px;
      transition: width 0.35s ease;
    }

    .dg-dd-section:hover .dg-dd-divider {
      width: 112px;
    }

    .dg-dd-lead {
      font-size: 0.98rem;
      line-height: 1.78;
      color: #4b5563;
      margin: 0 0 24px;
    }

    .dg-dd-callout {
      padding: 16px 18px;
      border-radius: 14px;
      background-color: #f9f9fb;
      border: 1px solid #e5e7eb;
      border-left: 3px solid var(--gold);
      font-size: 0.85rem;
      line-height: 1.6;
      color: #374151;
    }

    .dg-dd-callout strong {
      display: block;
      color: #0b0d10;
      font-weight: 700;
      margin-bottom: 3px;
    }

    /* Checklist Cards */
    .dg-dd-card {
      position: relative;
      display: flex;
      align-items: flex-start;
      gap: 16px;
      height: 100%;
      background-color: #f9f9fb;
      border: 1px solid #e5e7eb;
      border-radius: 16px;
      padding: 22px 22px 26px;
      overflow: hidden;
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                  box-shadow 0.35s ease,
                  border-color 0.35s ease,
                  background-color 0.35s ease;
    }

    .dg-dd-card:hover {
      background-color: #ffffff;
      transform: translateY(-6px);
      border-color: #d4b475;
      box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08);
    }

    .dg-dd-num {
      flex: 0 0 42px;
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background-color: #ffffff;
      border: 1px solid rgba(171, 129, 57, 0.32);
      color: var(--gold-deep);
      font-size: 0.84rem;
      font-weight: 800;
      letter-spacing: 0.04em;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }

    .dg-dd-card:hover .dg-dd-num {
      background-color: var(--gold);
      border-color: var(--gold);
      color: #ffffff;
    }

    .dg-dd-card-body {
      min-width: 0;
    }

    .dg-dd-card-title {
      font-size: 1rem;
      font-weight: 700;
      color: #0b0d10;
      line-height: 1.38;
      margin: 0;
      transition: color 0.3s ease;
    }

    .dg-dd-card:hover .dg-dd-card-title {
      color: var(--gold-deep);
    }

    /* Centered Bottom Line -> Full Width on Hover */
    .dg-dd-bar {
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

    .dg-dd-card:hover .dg-dd-bar {
      width: 100%;
      border-radius: 0;
      background: var(--gold);
    }

    @media (max-width: 991.98px) {
      .dg-dd-sticky {
        position: static;
        margin-bottom: 8px;
      }
    }

    @media (max-width: 575.98px) {
      .dg-dd-section {
        padding: 68px 0 76px;
      }
      .dg-dd-card {
        padding: 20px 18px 24px;
        gap: 14px;
      }
    }
  </style>

  <div class="container">
    <div class="row g-4 g-lg-5 align-items-start">
      <!-- Left Sticky Summary -->
      <div class="col-lg-7">
        <div class="row row-cols-1 row-cols-md-2 g-4 align-items-stretch">
          <div class="col" data-aos="fade-up" data-aos-delay="40" data-aos-duration="550" data-aos-anchor-placement="top-bottom">
            <div class="dg-dd-card">
              <div class="dg-dd-num">01</div>
              <div class="dg-dd-card-body">
                <h3 class="dg-dd-card-title">The license type, permitted activitiesand limitations</h3>
              </div>
              <div class="dg-dd-bar" aria-hidden="true"></div>
            </div>
          </div>

          <div class="col" data-aos="fade-up" data-aos-delay="90" data-aos-duration="550" data-aos-anchor-placement="top-bottom">
            <div class="dg-dd-card">
              <div class="dg-dd-num">02</div>
              <div class="dg-dd-card-body">
                <h3 class="dg-dd-card-title">Current regulatory status and any conditions or restrictions</h3>
              </div>
              <div class="dg-dd-bar" aria-hidden="true"></div>
            </div>
          </div>

          <div class="col" data-aos="fade-up" data-aos-delay="140" data-aos-duration="550" data-aos-anchor-placement="top-bottom">
            <div class="dg-dd-card">
              <div class="dg-dd-num">03</div>
              <div class="dg-dd-card-body">
                <h3 class="dg-dd-card-title">Ownership, directors, controllersand key personnel requirements</h3>
              </div>
              <div class="dg-dd-bar" aria-hidden="true"></div>
            </div>
          </div>

          <div class="col" data-aos="fade-up" data-aos-delay="190" data-aos-duration="550" data-aos-anchor-placement="top-bottom">
            <div class="dg-dd-card">
              <div class="dg-dd-num">04</div>
              <div class="dg-dd-card-body">
                <h3 class="dg-dd-card-title">Historical filings, financial records, contractsand liabilities</h3>
              </div>
              <div class="dg-dd-bar" aria-hidden="true"></div>
            </div>
          </div>

          <div class="col" data-aos="fade-up" data-aos-delay="240" data-aos-duration="550" data-aos-anchor-placement="top-bottom">
            <div class="dg-dd-card">
              <div class="dg-dd-num">05</div>
              <div class="dg-dd-card-body">
                <h3 class="dg-dd-card-title">Open regulatory, legal, tax, or compliance matters</h3>
              </div>
              <div class="dg-dd-bar" aria-hidden="true"></div>
            </div>
          </div>

          <div class="col" data-aos="fade-up" data-aos-delay="290" data-aos-duration="550" data-aos-anchor-placement="top-bottom">
            <div class="dg-dd-card">
              <div class="dg-dd-num">06</div>
              <div class="dg-dd-card-body">
                <h3 class="dg-dd-card-title">Banking arrangements and whether they can continue after transfer</h3>
              </div>
              <div class="dg-dd-bar" aria-hidden="true"></div>
            </div>
          </div>

          <div class="col" data-aos="fade-up" data-aos-delay="340" data-aos-duration="550" data-aos-anchor-placement="top-bottom">
            <div class="dg-dd-card">
              <div class="dg-dd-num">07</div>
              <div class="dg-dd-card-body">
                <h3 class="dg-dd-card-title">Required regulator approvals and expected process steps</h3>
              </div>
              <div class="dg-dd-bar" aria-hidden="true"></div>
            </div>
          </div>

          <div class="col" data-aos="fade-up" data-aos-delay="390" data-aos-duration="550" data-aos-anchor-placement="top-bottom">
            <div class="dg-dd-card">
              <div class="dg-dd-num">08</div>
              <div class="dg-dd-card-body">
                <h3 class="dg-dd-card-title">Ongoing capital, staffing, office, reportingand substance requirements</h3>
              </div>
              <div class="dg-dd-bar" aria-hidden="true"></div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Right 8-Item Checklist Grid -->
      <div class="col-lg-5" data-aos="fade-right" data-aos-duration="700" data-aos-anchor-placement="top-bottom">
        <div class="dg-dd-sticky">
          <h2 class="dg-dd-title">Due Diligence Before Acquisition</h2>
          <div class="dg-dd-divider" aria-hidden="true"></div>
          <p class="dg-dd-lead">
            A ready-made license can shorten the time needed to establish a regulated presence, but it does not remove the need for careful review. Before proceeding, the buyer and their advisers should consider:
          </p>
          <div class="dg-dd-callout">
            <strong>Adviser-Led Verification</strong>
            Scope, standingand post-transfer obligations should be independently reviewed against jurisdictional rules.
          </div>
        </div>
      </div>
      
    </div>
  </div>
</section>

<section id="ownership-transfer-approval" class="dg-transfer-section">
  <style>
    .dg-transfer-section {
      --gold: var(--brand-gold, var(--gold-primary, #ab8139));
      --gold-deep: var(--gold-hover, #8d6828);
      background-color: #f6f6f9;
      padding: 96px 0 104px;
      overflow: hidden;
    }

    .dg-transfer-header {
      margin: 0 auto 50px;
      text-align: center;
    }


    .dg-transfer-title {
      font-size: clamp(1.85rem, 3vw, 2.45rem);
      font-weight: 800;
      color: #0b0d10;
      letter-spacing: -0.025em;
      line-height: 1.18;
      margin: 0 0 14px;
    }

    .dg-transfer-lead {
      font-size: 1rem;
      line-height: 1.75;
      color: #4b5563;
      margin: 0;
    }

    /* 3 Review Pillars */
    .dg-transfer-card {
      position: relative;
      display: flex;
      flex-direction: column;
      height: 100%;
      background-color: #ffffff;
      border: 1px solid #e3e5ec;
      border-radius: 16px;
      padding: 28px 24px 32px;
      overflow: hidden;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.035);
      transition: transform 0.36s cubic-bezier(0.22, 1, 0.36, 1),
                  box-shadow 0.36s ease,
                  border-color 0.36s ease;
    }

    .dg-transfer-card:hover {
      transform: translateY(-7px);
      border-color: #d4b475;
      box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
    }

    .dg-transfer-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background-color: #faf7f0;
      border: 1px solid rgba(171, 129, 57, 0.3);
      color: var(--gold-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 18px;
      transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease;
    }

    .dg-transfer-card:hover .dg-transfer-icon {
      background-color: var(--gold);
      color: #ffffff;
      transform: translateY(-2px);
    }

    .dg-transfer-icon svg {
      width: 24px;
      height: 24px;
      display: block;
    }

    .dg-transfer-card-title {
      font-size: 1.12rem;
      font-weight: 700;
      color: #0b0d10;
      line-height: 1.35;
      margin: 0 0 10px;
    }

    .dg-transfer-card-text {
      font-size: 0.9rem;
      line-height: 1.7;
      color: #5b616e;
      margin: 0;
    }

    .dg-transfer-bar {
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

    .dg-transfer-card:hover .dg-transfer-bar {
      width: 100%;
      border-radius: 0;
      background: var(--gold);
    }

    /* Advisory & Role Boundary Banner */
    .dg-transfer-notice {
      margin-top: 32px;
      background-color: #ffffff;
      border: 1px solid #e3e5ec;
      border-left: 4px solid var(--gold);
      border-radius: 16px;
      padding: 24px 28px;
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 20px;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.03);
    }

    .dg-transfer-notice-item strong {
      display: block;
      font-size: 0.82rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.07em;
      color: var(--gold-deep);
      margin-bottom: 6px;
    }

    .dg-transfer-notice-item p {
      font-size: 0.91rem;
      line-height: 1.68;
      color: #374151;
      margin: 0;
    }

    @media (max-width: 767.98px) {
      .dg-transfer-notice {
        grid-template-columns: 1fr;
        padding: 20px;
      }
    }

    @media (max-width: 575.98px) {
      .dg-transfer-section {
        padding: 68px 0 76px;
      }
      .dg-transfer-header {
        margin-bottom: 38px;
      }
      .dg-transfer-card {
        padding: 24px 20px 28px;
      }
    }
  </style>

  <div class="container">
    <div class="dg-transfer-header" data-aos="fade-up" data-aos-duration="650" data-aos-anchor-placement="top-bottom">
      <h2 class="dg-transfer-title">Ownership Transfer &amp; Regulatory Approval</h2>
      <p class="dg-transfer-lead">
        Buying a licensed company does not automatically guarantee approval to operate or retain the license.
      </p>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4 align-items-stretch">
      <!-- Pillar 1 -->
      <div class="col" data-aos="fade-up" data-aos-delay="60" data-aos-duration="600" data-aos-anchor-placement="top-bottom">
        <div class="dg-transfer-card">
          <div class="dg-transfer-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 3l7 4v5c0 4.5-3 8.2-7 9.5-4-1.3-7-5-7-9.5V7l7-4z"></path>
              <path d="M9.5 12l1.8 1.8 3.4-3.6"></path>
            </svg>
          </div>
          <h3 class="dg-transfer-card-title">Regulator Change-in-Control</h3>
          <p class="dg-transfer-card-text">
            Regulators may review proposed owners, directors, controllersand business plans before allowing a change in control.
          </p>
          <div class="dg-transfer-bar" aria-hidden="true"></div>
        </div>
      </div>

      <!-- Pillar 2 -->
      <div class="col" data-aos="fade-up" data-aos-delay="140" data-aos-duration="600" data-aos-anchor-placement="top-bottom">
        <div class="dg-transfer-card">
          <div class="dg-transfer-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 10l9-6 9 6"></path>
              <path d="M5 10v9"></path>
              <path d="M10 10v9"></path>
              <path d="M14 10v9"></path>
              <path d="M19 10v9"></path>
              <path d="M2 19h20"></path>
            </svg>
          </div>
          <h3 class="dg-transfer-card-title">Banking &amp; Institutional Reviews</h3>
          <p class="dg-transfer-card-text">
            Banking partners and other institutions may conduct separate reviews.
          </p>
          <div class="dg-transfer-bar" aria-hidden="true"></div>
        </div>
      </div>

      <!-- Pillar 3 -->
      <div class="col" data-aos="fade-up" data-aos-delay="220" data-aos-duration="600" data-aos-anchor-placement="top-bottom">
        <div class="dg-transfer-card">
          <div class="dg-transfer-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
          </div>
          <h3 class="dg-transfer-card-title">Administrative Coordination</h3>
          <p class="dg-transfer-card-text">
            Devotion Global CSP can coordinate administrative steps and local provider communication.
          </p>
          <div class="dg-transfer-bar" aria-hidden="true"></div>
        </div>
      </div>
    </div>

    <div class="dg-transfer-notice" data-aos="fade-up" data-aos-delay="260" data-aos-duration="650" data-aos-anchor-placement="top-bottom">
      <div class="dg-transfer-notice-item">
        <strong>Approval Scope</strong>
        <p>
          Completion of a share transfer does not replace statutory vetting for incoming controllers, key officers, or revised operating models.
        </p>
      </div>
      <div class="dg-transfer-notice-item">
        <strong>Qualified Counsel</strong>
        <p>
          Legal, regulatoryand compliance advice should come from qualified advisers in the relevant jurisdiction.
        </p>
      </div>
    </div>
  </div>
</section>

<section id="csp-advisor-cta" class="dg-advisor-belt">
  <style>
    .dg-advisor-belt {
      --gold: var(--brand-gold, var(--gold-primary, #ab8139));
      --gold-deep: var(--gold-hover, #8d6828);
      position: relative;
      width: 100%;
      background:
        radial-gradient(circle at 82% 28%, rgba(171, 129, 57, 0.16), transparent 46%),
        linear-gradient(135deg, #090b0f 0%, #121620 60%, #0b0d13 100%);
      color: #ffffff;
      padding: 84px 0;
      border-top: 1px solid rgba(171, 129, 57, 0.35);
      border-bottom: 1px solid rgba(171, 129, 57, 0.35);
      overflow: hidden;
    }

    /* Concentric Rings on Left (Matching Reference Visual) */
    .dg-advisor-rings {
      position: absolute;
      left: -130px;
      top: 50%;
      transform: translateY(-50%);
      width: 540px;
      max-width: 75vw;
      height: auto;
      pointer-events: none;
      z-index: 1;
    }

    .dg-advisor-content {
      position: relative;
      z-index: 2;
      max-width: 680px;
    }

    .dg-advisor-title {
      font-size: clamp(2.1rem, 4.2vw, 3.35rem);
      font-weight: 800;
      line-height: 1.08;
      letter-spacing: -0.03em;
      color: #ffffff;
      margin: 0 0 18px;
    }

    .dg-advisor-copy {
      font-size: 1.02rem;
      line-height: 1.72;
      color: rgba(255, 255, 255, 0.84);
      margin: 0 0 28px;
    }

    .dg-advisor-btn {
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 18px;
      padding: 10px 12px 10px 26px;
      border-radius: 999px;
      background: linear-gradient(90deg, var(--gold-deep) 0%, var(--gold) 100%);
      color: #ffffff;
      font-size: 0.96rem;
      font-weight: 700;
      text-decoration: none;
      box-shadow: 0 14px 30px rgba(0, 0, 0, 0.32);
      transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                  box-shadow 0.3s ease,
                  filter 0.3s ease;
    }

    .dg-advisor-btn:hover {
      color: #ffffff;
      transform: translateY(-3px);
      filter: brightness(1.06);
      box-shadow: 0 18px 36px rgba(171, 129, 57, 0.32);
    }

    .dg-advisor-btn-orb {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: radial-gradient(circle at 35% 30%, #ffffff 0%, #f3dfb3 68%, var(--gold) 100%);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #0b0d10;
      font-size: 0.95rem;
      font-weight: 800;
      transition: transform 0.3s ease;
    }

    .dg-advisor-btn:hover .dg-advisor-btn-orb {
      transform: translateX(3px);
    }

    .dg-advisor-disclaimer {
      margin: 26px 0 0;
      padding-top: 18px;
      border-top: 1px solid rgba(255, 255, 255, 0.14);
      font-size: 0.82rem;
      line-height: 1.65;
      color: rgba(255, 255, 255, 0.62);
    }

    @media (max-width: 767.98px) {
      .dg-advisor-belt {
        padding: 64px 0;
      }
      .dg-advisor-rings {
        left: -210px;
        opacity: 0.55;
      }
      .dg-advisor-btn {
        width: 100%;
        justify-content: space-between;
      }
    }
  </style>

  <!-- Concentric Left Graphic -->
  <svg class="dg-advisor-rings" viewBox="0 0 540 540" aria-hidden="true">
    <circle cx="210" cy="270" r="255" fill="rgba(255,255,255,0.05)" />
    <circle cx="210" cy="270" r="205" fill="rgba(255,255,255,0.08)" />
    <circle cx="210" cy="270" r="155" fill="rgba(255,255,255,0.12)" />
    <circle cx="210" cy="270" r="105" fill="rgba(171,129,57,0.18)" />
    <circle cx="210" cy="270" r="58" fill="rgba(255,255,255,0.22)" />
  </svg>

  <div class="container">
    <div class="row justify-content-end">
      <div class="col-lg-8 col-xl-7" data-aos="fade-left" data-aos-duration="750" data-aos-anchor-placement="top-bottom">
        <div class="dg-advisor-content">
          <h2 class="dg-advisor-title">Speak With a CSP Advisor</h2>
          <p class="dg-advisor-copy">
            Tell us your target jurisdiction, intended regulated activityand preferred timeline. We can help identify relevant available options and coordinate an initial discussion with the appropriate local professionals.
          </p>

          <a href="#contact" class="dg-advisor-btn">
            <span>Discuss Available Licensed Entities</span>
            <span class="dg-advisor-btn-orb" aria-hidden="true">&#8594;</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include ROOT_PATH . '/elements/footer.php'; ?>
