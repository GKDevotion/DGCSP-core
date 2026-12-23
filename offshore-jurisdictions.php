<?php 
require_once __DIR__ . '/config.php';
include ROOT_PATH . '/elements/header.php';

$imgDir = '/assets/images/offshore-jurisdictions';
$img    = BASE_URL . BASE_FOLDER . $imgDir;
$obj    = BASE_URL . BASE_FOLDER . '/assets/images/objects';

$heroFile = file_exists(ROOT_PATH . $imgDir . '/hero-bg.webp?v=' . FILE_VERSISON)
    ? 'hero-bg.webp?v=' . FILE_VERSISON
    : 'hero-bg.svg';

$ctaFile = file_exists(ROOT_PATH . $imgDir . '/cta-bg.webp?v=' . FILE_VERSISON)
    ? 'cta-bg.webp?v=' . FILE_VERSISON
    : 'cta-bg.svg';
?>
  <style>
  

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: var(--font-family);
      color: var(--text-dark);
      background-color: var(--white);
      line-height: 1.7;
      overflow-x: hidden;
    }

    /* Hero / Banner Belt (solid navy, no gradient) */
    .hero-banner {
      background-color: #f1f2f6;
      padding: 5.5rem 0 4.5rem;
      /* border-bottom: 1px solid var(--brand-grey); */
    }

    .badge-gold {
      background-color: var(--gold-light);
      color: var(--dark-gold);
      border: 1px solid var(--gold-border);
      font-weight: 600;
      padding: 0.45rem 0.95rem;
      border-radius: 999px;
      font-size: 0.82rem;
      letter-spacing: 0.4px;
    }

    /* Buttons */
    .btn-gold {
      background-color: var(--gold-primary);
      border-color: var(--gold-primary);
      color: var(--white);
      font-weight: 500;
      padding: 0.75rem 1.6rem;
      border-radius: 10px;
      transition: var(--transition);
      box-shadow: none;
    }

    .btn-gold:hover,
    .btn-gold:focus {
      background-color: var(--gold-hover);
      border-color: var(--gold-hover);
      color: var(--white);
      box-shadow: none;
    }

    /* Alternating Section Backgrounds: White / Gray / White / Gray */
    .section-padding {
      padding: 4.5rem 0;
    }

    .bg-surface-white {
      background-color: var(--white);
    }

    .bg-surface-gold {
      background-color: var(--gold-primary);
    }

    .bg-surface-gray {
      background-color: var(--gray-color);
    }


    .section-title {
      font-weight: 700;
      color: var(--brand-dark);
      margin-bottom: 0.9rem;
    }

    .section-subtitle {
      color: var(--text-muted);
      max-width: 740px;
    }

    /* Cards (flat, no shadows) */
    .gold-card {
      background-color: var(--white);
      border: 1px solid var(--gold-border);
      border-radius: var(--card-radius);
      box-shadow: none;
      transition: var(--transition);
      height: 100%;
    }

    .bg-surface-white .gold-card {
      background-color: var(--gray-color);
    }

    .gold-card:hover {
      border-color: var(--gold-primary);
      box-shadow: none;
    }

    .icon-box {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background-color: var(--gold-light);
      border: 1px solid var(--gold-border);
      color: var(--gold-primary);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
      margin-bottom: 1rem;
    }

    .service-list {
      list-style: none;
      padding-left: 0;
      margin-bottom: 0;
    }

    .service-list li {
      position: relative;
      padding-left: 1.35rem;
      margin-bottom: 0.45rem;
      color: var(--brand-text-sub);
      font-size: 0.93rem;
    }

    .service-list li::before {
      content: "•";
      color: var(--gold-primary);
      font-weight: 700;
      position: absolute;
      left: 0;
      top: -1px;
    }

    /* Metrics Strip */
    .metrics-card {
      background-color: var(--white);
      border: 1px solid var(--gold-border);
      border-radius: var(--card-radius);
      box-shadow: none;
      padding: 1.75rem 1.25rem;
      text-align: center;
      height: 100%;
    }

    .metrics-placeholder {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--navy);
      line-height: 1.2;
      margin-bottom: 0.35rem;
    }

    .metrics-label {
      color: var(--brand-text-sub);
      font-size: 0.9rem;
      font-weight: 500;
    }

    .step-number {
      font-size: 2rem;
      font-weight: 700;
      color: var(--gold-primary);
      line-height: 1;
      margin-bottom: 0.75rem;
    }

    .jurisdiction-tag {
      display: inline-block;
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--navy);
      background-color: var(--white);
      border: 1px solid var(--brand-grey);
      border-radius: 6px;
      padding: 0.25rem 0.6rem;
      margin-bottom: 0.75rem;
    }

    /* Table */
    .table-wrapper {
      background-color: var(--white);
      border: 1px solid var(--gold-border);
      border-radius: var(--card-radius);
      box-shadow: none;
      overflow: hidden;
    }

    .table thead th {
      background-color: var(--navy);
      color: var(--white);
      font-weight: 600;
      border: none;
      padding: 1rem 1.25rem;
    }

    .table tbody td {
      padding: 1rem 1.25rem;
      border-color: var(--brand-grey);
      vertical-align: top;
      color: var(--text-dark);
    }

    .table tbody tr:nth-child(even) {
      background-color: var(--gray-color);
    }

    /* CTA Banner */
    .cta-banner {
      background-color: var(--gold-banner-bg);
      color: var(--white);
      border-radius: var(--card-radius);
      box-shadow: none;
    }

    /* Disclaimer Box */
    .disclaimer-box {
      background-color: var(--gold-light);
      border-left: 4px solid var(--dark-gold);
      border-radius: 10px;
      padding: 1.15rem 1.35rem;
      font-size: 0.9rem;
      color: var(--text-dark);
    }

    /* Modal */
    .modal-content {
      border: 1px solid var(--gold-border);
      border-radius: var(--card-radius);
      box-shadow: none;
    }

  </style>

  <!-- Hero / Banner Belt -->
  <header class="hero-banner">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-8" data-aos="fade-up">
          <h1 class="display-5 fw-bold mb-3">Cross-Border Corporate Administration, Clearly Coordinated</h1>
          <p class="lead mb-4" style="color: var(--brand-dark)">
            Operating across borders brings different company rules, filing calendarsand local processes into one business. Devotion Global CSP helps coordinate entity administration across India, Mauritius, Hong Kong, the United Kingdom, Singaporeand the UAE, so you have a clearer view of requirements and responsibilities in each location.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#scopeModal">
              Speak with a CSP Advisor
            </button>
            <a href="#jurisdictions" class="btn btn-outline-light px-4 py-2 rounded-3">Explore 6 Jurisdictions</a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- 1. WHITE: What Are Multi-Jurisdiction Services? -->
  <section id="overview" class="py-4 bg-surface-gold">
    <div class="container">
      <div class="row justify-content-center text-center">
        <div class="col-lg-10" data-aos="fade-up">
          <p class="text-white mx-auto mb-0">
            Devotion Global CSP coordinates entity administration and local provider support across six jurisdictions, alongside your legal, taxand financial advisers.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. WHITE: Why Choose Devotion Global CSP + Verified Metrics -->
  <section id="why-us" class="section-padding bg-surface-white">
    <div class="container">
      <div class="mb-5" data-aos="fade-up">
        <h2 class="section-title text-center">Why Choose Devotion Global CSP?</h2>
      </div>

      <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
          <div class="gold-card p-4">
            <h3 class="h6 fw-semibold mb-2" style="color: var(--navy);">One coordinated view across six jurisdictions</h3>
            <p class="text-muted small mb-0">Bring entity administration across India, Mauritius, Hong Kong, the UK, Singaporeand the UAE into a clearer process.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="gold-card p-4">
            <h3 class="h6 fw-semibold mb-2" style="color: var(--navy);">Local support with central coordination</h3>
            <p class="text-muted small mb-0">Work with local providers while keeping communication and responsibilities connected.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
          <div class="gold-card p-4">
            <h3 class="h6 fw-semibold mb-2" style="color: var(--navy);">Clearer obligations and timelines</h3>
            <p class="text-muted small mb-0">Track jurisdiction-specific filing dates, document requestsand action owners.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
          <div class="gold-card p-4">
            <h3 class="h6 fw-semibold mb-2" style="color: var(--navy);">Consistent records across entities</h3>
            <p class="text-muted small mb-0">Organize corporate information so relevant details are easier to find and maintain.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="gold-card p-4">
            <h3 class="h6 fw-semibold mb-2" style="color: var(--navy);">Support through the entity lifecycle</h3>
            <p class="text-muted small mb-0">Coordinate administration from formation through ongoing compliance and changes.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
          <div class="gold-card p-4">
            <h3 class="h6 fw-semibold mb-2" style="color: var(--navy);">A single point of contact</h3>
            <p class="text-muted small mb-0">Simplify coordination across your business, local providersand appointed advisers.</p>
          </div>
        </div>
      </div>

      <div class="mb-3" data-aos="fade-up">
        <h3 class="h5 fw-bold mb-1">You're in Good Hands</h3>
        <p class="text-muted small mb-4">Use verified company figures only before publishing live numbers.</p>
      </div>
      <div class="row g-4">
        <div class="col-sm-6 col-lg-3" data-aos="zoom-in" data-aos-delay="50">
          <div class="metrics-card">
            <div class="metrics-placeholder">6</div>
            <div class="metrics-label">Jurisdictions supported</div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
          <div class="metrics-card">
            <div class="metrics-placeholder">—</div>
            <div class="metrics-label">Corporate entities administered</div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3" data-aos="zoom-in" data-aos-delay="150">
          <div class="metrics-card">
            <div class="metrics-placeholder">—</div>
            <div class="metrics-label">Local providers coordinated</div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
          <div class="metrics-card">
            <div class="metrics-placeholder">—</div>
            <div class="metrics-label">Years of cross-border administration experience</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. GRAY: Core Multi-Jurisdiction Services -->
  <section id="services" class="section-padding bg-surface-gray">
    <div class="container">
      <div class="mb-5 text-center" data-aos="fade-up">
        <h2 class="section-title">Core Multi-Jurisdiction Services</h2>
        <p class="">
          Coordinate entity setup, governance administrationand ongoing compliance support across six important business markets.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
          <div class="gold-card p-4">
            <div class="icon-box"><i class="bi bi-building-add"></i></div>
            <h3 class="h5 fw-semibold mb-2">Company Formation &amp; Market Entry</h3>
            <p class="text-muted small mb-3">Coordinate the administrative steps involved in establishing a business presence in a new jurisdiction.</p>
            <ul class="service-list">
              <li>Entity setup coordination</li>
              <li>Local provider liaison</li>
              <li>Incorporation document organization</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="gold-card p-4">
            <div class="icon-box"><i class="bi bi-geo-alt"></i></div>
            <h3 class="h5 fw-semibold mb-2">Registered Office &amp; Local Administration</h3>
            <p class="text-muted small mb-3">Arrange administrative support for local address and correspondence requirements, where available.</p>
            <ul class="service-list">
              <li>Registered office coordination</li>
              <li>Official correspondence handling</li>
              <li>Local service provider liaison</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
          <div class="gold-card p-4">
            <div class="icon-box"><i class="bi bi-journal-check"></i></div>
            <h3 class="h5 fw-semibold mb-2">Corporate Secretarial &amp; Governance</h3>
            <p class="text-muted small mb-3">Support ongoing company administration and governance record keeping.</p>
            <ul class="service-list">
              <li>Meeting and resolution coordination</li>
              <li>Statutory record maintenance</li>
              <li>Director and officer change coordination</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
          <div class="gold-card p-4">
            <div class="icon-box"><i class="bi bi-calendar2-check"></i></div>
            <h3 class="h5 fw-semibold mb-2">Annual Filings &amp; Compliance Tracking</h3>
            <p class="text-muted small mb-3">Keep visibility of recurring corporate obligations and key dates.</p>
            <ul class="service-list">
              <li>Filing calendar coordination</li>
              <li>Annual return tracking</li>
              <li>Local submission follow-up</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="gold-card p-4">
            <div class="icon-box"><i class="bi bi-diagram-3"></i></div>
            <h3 class="h5 fw-semibold mb-2">Cross-Border Entity Coordination</h3>
            <p class="text-muted small mb-3">Connect administration across entities operating in multiple locations.</p>
            <ul class="service-list">
              <li>Entity structure and contact mapping</li>
              <li>Shared records organization</li>
              <li>Inter-jurisdiction action tracking</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
          <div class="gold-card p-4">
            <div class="icon-box"><i class="bi bi-folder2-open"></i></div>
            <h3 class="h5 fw-semibold mb-2">Document &amp; Record Management</h3>
            <p class="text-muted small mb-3">Keep corporate information organized and accessible for authorized stakeholders.</p>
            <ul class="service-list">
              <li>Incorporation and constitutional documents</li>
              <li>Ownership and officer information</li>
              <li>Secure record organization</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
          <div class="gold-card p-4">
            <div class="icon-box"><i class="bi bi-patch-check"></i></div>
            <h3 class="h5 fw-semibold mb-2">Business License Coordination</h3>
            <p class="text-muted small mb-3">Coordinate administrative information related to business licenses and renewals, where applicable.</p>
            <ul class="service-list">
              <li>License requirement checklist</li>
              <li>Renewal date tracking</li>
              <li>Local authority and provider liaison</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="gold-card p-4">
            <div class="icon-box"><i class="bi bi-bank"></i></div>
            <h3 class="h5 fw-semibold mb-2">Banking Documentation Coordination</h3>
            <p class="text-muted small mb-3">Organize corporate information commonly requested by financial institutions.</p>
            <ul class="service-list">
              <li>Entity and ownership records</li>
              <li>Signatory information coordination</li>
              <li>Document request tracking</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
          <div class="gold-card p-4">
            <div class="icon-box"><i class="bi bi-arrow-repeat"></i></div>
            <h3 class="h5 fw-semibold mb-2">Restructuring &amp; Entity Changes</h3>
            <p class="text-muted small mb-3">Coordinate administrative updates when a business structure or entity details change.</p>
            <ul class="service-list">
              <li>Corporate action coordination</li>
              <li>Record and register updates</li>
              <li>Local filing follow-up</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. GRAY: Capabilities Pillars -->
  <section class="section-padding bg-surface-gray">
    <div class="container">
      <div class="mb-4" data-aos="fade-up">
        <h2 class="section-title text-center">Our Multi-Jurisdiction Capabilities</h2>
      </div>
      <div class="row g-4">
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="50">
          <div class="gold-card p-4">
            <h3 class="h5 fw-semibold mb-2">Entity Setup &amp; Local Coordination</h3>
            <p class="text-muted small mb-3">Coordinate company formation administration and local provider support across the six markets.</p>
            <ul class="service-list">
              <li>Incorporation process coordination</li>
              <li>Registered office and local contact coordination</li>
              <li>Setup records organization</li>
            </ul>
          </div>
        </div>
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="gold-card p-4">
            <h3 class="h5 fw-semibold mb-2">Governance &amp; Compliance Administration</h3>
            <p class="text-muted small mb-3">Support ongoing entity administration with visibility of local requirements and key dates.</p>
            <ul class="service-list">
              <li>Corporate record maintenance</li>
              <li>Annual filing calendar coordination</li>
              <li>Governance action follow-up</li>
            </ul>
          </div>
        </div>
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="150">
          <div class="gold-card p-4">
            <h3 class="h5 fw-semibold mb-2">Cross-Border Oversight</h3>
            <p class="text-muted small mb-3">Connect entity information and administrative activity across your international structure.</p>
            <ul class="service-list">
              <li>Entity and ownership mapping</li>
              <li>Shared document organization</li>
              <li>Consolidated status and action tracking</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. WHITE: 4-Step Process -->
  <section id="process" class="section-padding bg-surface-white">
    <div class="container">
      <div class="mb-5" data-aos="fade-up">
        <h2 class="section-title text-center">How We Streamline Your Multi-Jurisdiction Administration</h2>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="50">
          <div class="gold-card p-4">
            <div class="step-number">01</div>
            <h3 class="h6 fw-semibold mb-2">Map Your Entities and Markets</h3>
            <p class="text-muted small mb-0">We identify your entities, operating locations, local contactsand administrative needs across the six jurisdictions.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
          <div class="gold-card p-4">
            <div class="step-number">02</div>
            <h3 class="h6 fw-semibold mb-2">Organize Requirements and Records</h3>
            <p class="text-muted small mb-0">We coordinate relevant document lists, recurring dates, responsibilitiesand local provider details.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="150">
          <div class="gold-card p-4">
            <div class="step-number">03</div>
            <h3 class="h6 fw-semibold mb-2">Coordinate Local Actions</h3>
            <p class="text-muted small mb-0">We work with local providers and your appointed advisers to progress agreed corporate administration.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
          <div class="gold-card p-4">
            <div class="step-number">04</div>
            <h3 class="h6 fw-semibold mb-2">Maintain Ongoing Visibility</h3>
            <p class="text-muted small mb-0">We help keep records current and track upcoming requirements across your jurisdictions.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. GRAY: Support Across Six Jurisdictions -->
  <section id="jurisdictions" class="section-padding bg-surface-gray">
    <div class="container">
      <div class="mb-5" data-aos="fade-up">
        <h2 class="section-title text-center">Support Across Six Jurisdictions</h2>
      </div>

      <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
          <div class="gold-card p-4">
            <span class="jurisdiction-tag">South Asia</span>
            <h3 class="h5 fw-semibold mb-2">India</h3>
            <p class="text-muted small mb-3">Coordinate company administration in one of the world's largest and most diverse business markets.</p>
            <ul class="service-list">
              <li>Company formation and corporate record coordination</li>
              <li>Filing calendar and annual compliance tracking</li>
              <li>Local provider and adviser liaison</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="gold-card p-4">
            <span class="jurisdiction-tag">Africa &amp; Asia Gateway</span>
            <h3 class="h5 fw-semibold mb-2">Mauritius</h3>
            <p class="text-muted small mb-3">Support entity administration in an international financial centre connecting Africa, Asiaand global markets.</p>
            <ul class="service-list">
              <li>Incorporation and registered office coordination</li>
              <li>Corporate governance record support</li>
              <li>Annual filing and renewal tracking</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
          <div class="gold-card p-4">
            <span class="jurisdiction-tag">Asia-Pacific Hub</span>
            <h3 class="h5 fw-semibold mb-2">Hong Kong</h3>
            <p class="text-muted small mb-3">Coordinate company administration in a major international business and finance hub in Asia.</p>
            <ul class="service-list">
              <li>Entity setup and local administration</li>
              <li>Company secretarial and record coordination</li>
              <li>Key date and filing follow-up</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
          <div class="gold-card p-4">
            <span class="jurisdiction-tag">Europe</span>
            <h3 class="h5 fw-semibold mb-2">United Kingdom</h3>
            <p class="text-muted small mb-3">Support corporate administration in a leading global market with established company reporting requirements.</p>
            <ul class="service-list">
              <li>Company formation and registered office coordination</li>
              <li>Statutory record and governance administration</li>
              <li>Annual filing timeline tracking</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="gold-card p-4">
            <span class="jurisdiction-tag">Asia-Pacific</span>
            <h3 class="h5 fw-semibold mb-2">Singapore</h3>
            <p class="text-muted small mb-3">Coordinate entity administration in a major Asia-Pacific business and financial centre.</p>
            <ul class="service-list">
              <li>Incorporation and local provider coordination</li>
              <li>Corporate secretarial administration</li>
              <li>Ongoing filing and records support</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
          <div class="gold-card p-4">
            <span class="jurisdiction-tag">Middle East</span>
            <h3 class="h5 fw-semibold mb-2">United Arab Emirates (UAE)</h3>
            <p class="text-muted small mb-3">Support company administration across the UAE, coordinating local requirements according to the relevant emirate and licensing authority.</p>
            <ul class="service-list">
              <li>Mainland and free zone setup coordination</li>
              <li>License and renewal date tracking</li>
              <li>Local provider and corporate records liaison</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. TRUST & KEY METRICS BELT SECTION (Gold Banner) -->
    <section class="sec-stats-belt" aria-labelledby="stats-title">
        <style>
            .sec-stats-belt {
                background-color: var(--gold-banner-bg);
                color: var(--white);
                padding: 50px 20px;
                overflow: hidden;
            }

            .sec-stats-belt::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 50%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
                animation: statsShimmer 7s infinite ease-in-out;
                pointer-events: none;
            }

            @keyframes statsShimmer {
                0% { left: -100%; }
                50%, 100% { left: 200%; }
            }

            .sec-stats-belt .stats-container {
                max-width: 1140px;
                margin: 0 auto;
            }

            .sec-stats-belt .stats-heading {
                text-align: center;
                font-size: 2rem;
                font-weight: 500;
                color: var(--white);
                margin-bottom: 20px;
                letter-spacing: 0.5px;
            }

            .sec-stats-belt .stats-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 35px;
            }

            .sec-stats-belt .stat-item {
                text-align: left;
                padding: 15px;
                border-left: 1px solid rgba(255, 255, 255, 0.25);
                transition: transform 0.3s ease;
            }

            .sec-stats-belt .stat-item:hover {
                transform: translateY(-4px);
            }

            .sec-stats-belt .stat-number {
                font-size: 2.5rem;
                font-weight: 700;
                line-height: 1.15;
                color: var(--white);
                margin-bottom: 10px;
                display: block;
            }

            .sec-stats-belt .stat-desc {
                font-size: 0.95rem;
                font-weight: 300;
                line-height: 1.55;
                color: rgba(255, 255, 255, 0.92);
                margin: 0;
            }
        </style>
        <div class="stats-container">
            <h2 id="stats-title" class="stats-heading">You're in good hands</h2>
            
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number" data-target="1500" data-suffix="+">1500+</span>
                    <p class="stat-desc">Legal and entity management experts</p>
                </div>

                <div class="stat-item">
                    <span class="stat-number" data-target="100" data-suffix="+">100+</span>
                    <p class="stat-desc">Present in more than 100 countries worldwide</p>
                </div>

                <div class="stat-item">
                    <span class="stat-number" data-target="200" data-suffix=" k+">200 k+</span>
                    <p class="stat-desc">Legal entities managed</p>
                </div>

                <div class="stat-item">
                    <span class="stat-number" data-target="30" data-suffix=" %">30 %</span>
                    <p class="stat-desc">of Fortune 500 companies rely on our services</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-surface-gray">
      <div class="container">
      <div class="mb-3" data-aos="fade-up">
        <h2 class="h2 fw-bold text-center">Jurisdiction Overview</h3>
      </div>
      <div class="table-wrapper" data-aos="fade-up">
        <div class="table-responsive">
          <table class="table mb-0">
            <thead>
              <tr>
                <th style="width: 22%;">Jurisdiction</th>
                <th style="width: 34%;">Common business interest</th>
                <th style="width: 44%;">Administrative support</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="fw-semibold">India</td>
                <td>Establishing or administering a presence in South Asia</td>
                <td>Company setup coordination, corporate records, filing calendar tracking</td>
              </tr>
              <tr>
                <td class="fw-semibold">Mauritius</td>
                <td>Coordinating entities with international business activities</td>
                <td>Incorporation administration, governance records, ongoing filing coordination</td>
              </tr>
              <tr>
                <td class="fw-semibold">Hong Kong</td>
                <td>Supporting business activities in a major Asia-Pacific hub</td>
                <td>Company administration, secretarial coordination, records and key date tracking</td>
              </tr>
              <tr>
                <td class="fw-semibold">United Kingdom</td>
                <td>Establishing or maintaining a UK company presence</td>
                <td>Formation coordination, statutory records, annual filing reminders</td>
              </tr>
              <tr>
                <td class="fw-semibold">Singapore</td>
                <td>Supporting regional operations from an Asia-Pacific business centre</td>
                <td>Incorporation coordination, company secretarial administration, compliance tracking</td>
              </tr>
              <tr>
                <td class="fw-semibold">United Arab Emirates (UAE)</td>
                <td>Setting up or administering entities across the UAE's business environments</td>
                <td>Setup and license coordination, renewal tracking, local provider liaison</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <p class="text-muted small mt-3 mb-0">
        Available services depend on the entity type, business activityand local requirements. Confirm the scope for the relevant jurisdiction before proceeding.
      </p>
    </div>
  </section>

  <!-- 7. WHITE: Governance, Audience & Adviser Coordination -->
  <section class="section-padding bg-surface-white">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-6" data-aos="fade-up">
          <div class="gold-card p-4 p-md-5">
            <h2 class="h4 fw-bold mb-3 text-center">One clear view across six jurisdictions.</h2>
            <p class="text-muted small mb-4">
              Different local processes can make international entity administration difficult to track. We help organize records, clarify responsibilitiesand coordinate follow-up across India, Mauritius, Hong Kong, the UK, Singaporeand the UAE.
            </p>
            <div class="d-flex flex-column gap-3">
              <div>
                <strong style="color: var(--gold-primary);">01 — Entity records:</strong>
                <span class="text-muted small">Keep key company documents, ownership informationand local contacts organized for each jurisdiction.</span>
              </div>
              <div>
                <strong style="color: var(--gold-primary);">02 — Local obligations:</strong>
                <span class="text-muted small">Track filing dates, renewalsand administrative requirements with the relevant local providers.</span>
              </div>
              <div>
                <strong style="color: var(--gold-primary);">03 — Connected oversight:</strong>
                <span class="text-muted small">Coordinate updates and actions across jurisdictions through a central point of contact.</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
          <div class="gold-card p-4 p-md-5">
            <h2 class="h4 fw-bold mb-3">Built for Multi-Country Teams</h2>
            <ul class="service-list mb-4">
              <li>Businesses establishing entities in more than one country</li>
              <li>International groups coordinating subsidiary administration</li>
              <li>Companies entering a new market</li>
              <li>Business owners who need clearer oversight of entity records and filing dates</li>
              <li>Teams coordinating local providers across several countries</li>
            </ul>
            <hr class="my-4" style="border-color: var(--gold-border);" />
            <h3 class="h6 fw-bold mb-2">How We Work With Local Advisers</h3>
            <p class="text-muted small mb-0">
              Devotion Global CSP coordinates corporate administration with local service providers and your appointed legal, taxand financial advisers. We help organize company information, track agreed actionsand keep communication moving. Specialist advice and decisions on legal, tax, licensingand regulatory matters remain with appropriately qualified professionals in the relevant jurisdiction.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 8. GRAY: CTA Banner & Scope Notice -->
  <section id="contact-cta" class="section-padding bg-surface-gray">
    <div class="container">
      <div class="cta-banner p-4 p-md-5 mb-4" data-aos="zoom-in">
        <div class="row align-items-center g-4">
          <div class="col-lg-8">
            <h2 class="h3 fw-bold mb-2">Planning a Multi-Country Setup?</h2>
            <p class="mb-0" style="color: rgba(255,255,255,0.94);">
              Tell us which countries you are considering, what entities you already haveand what support you need. We can help map the administrative requirements and discuss the available coordination support for each jurisdiction.
            </p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <div class="d-flex flex-column flex-sm-row flex-lg-column gap-2 justify-content-lg-end">
              <button type="button" class="btn btn-light fw-semibold px-4 py-2" style="color: var(--brand-dark);" data-bs-toggle="modal" data-bs-target="#scopeModal">
                Discuss Your Jurisdictions
              </button>
              <button type="button" class="btn btn-outline-light px-4 py-2" data-bs-toggle="modal" data-bs-target="#scopeModal">
                Speak with a CSP Advisor
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="disclaimer-box" data-aos="fade-up">
        <strong>Scope Notice:</strong> Services and requirements vary by jurisdiction, entity typeand business activity. Legal, tax, licensingand regulatory advice should be provided by appropriately qualified local professionals.
      </div>
    </div>
  </section>

  <!-- Popup Modal: Request a Jurisdiction Scope Discussion -->
  <div class="modal fade" id="scopeModal" tabindex="-1" aria-labelledby="scopeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header border-bottom" style="border-color: var(--gold-border) !important;">
          <h3 class="modal-title h5 fw-bold mb-0" id="scopeModalLabel">Request a Jurisdiction Scope Discussion</h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <form onsubmit="event.preventDefault(); alert('Thank you. Your multi-jurisdiction inquiry has been noted.'); bootstrap.Modal.getInstance(document.getElementById('scopeModal')).hide();">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-medium">Full Name</label>
                <input type="text" class="form-control" placeholder="Your name" required />
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-medium">Work Email</label>
                <input type="email" class="form-control" placeholder="name@company.com" required />
              </div>
              <div class="col-12">
                <label class="form-label small fw-medium">Target Jurisdictions</label>
                <input type="text" class="form-control" placeholder="e.g., India, Singapore, UAE" />
              </div>
              <div class="col-12">
                <label class="form-label small fw-medium">Existing Entities &amp; Coordination Needs</label>
                <textarea class="form-control" rows="3" placeholder="Share your current structure, timelines, or filing questions..."></textarea>
              </div>
              <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-gold">Discuss Your Jurisdictions</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>


<?php include ROOT_PATH . '/elements/footer.php'; ?>
