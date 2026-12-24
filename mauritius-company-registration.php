<?php 
require_once __DIR__ . '/config.php';
include ROOT_PATH . '/elements/header.php';
?>

<section class="sec-corp-banner" aria-labelledby="corp-banner-title">
    <style>
        .sec-corp-banner {
            --corp-primary: #ab8139;
            --corp-primary-dark: #8c6628;
            --corp-bg: #e1e1e1;
            --corp-surface: #f7f6f3;
            --corp-card: #ffffff;
            --corp-ink: #1a1a1a;
            --corp-muted: #555555;
            --corp-border: rgba(26, 26, 26, 0.12);

            position: relative;
            background-color: var(--corp-bg);
            color: var(--corp-ink);
            padding: clamp(32px, 5vw, 64px) clamp(16px, 3vw, 28px);
            overflow: hidden;
        }

        .sec-corp-banner .banner-wrap {
            position: relative;
            max-width: 1160px;
            margin: 0 auto;
        }

        .sec-corp-banner .banner-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.85fr);
            gap: clamp(24px, 4vw, 44px);
            align-items: start;
        }

        .sec-corp-banner .banner-title {
            margin: 0 0 14px;
            font-size: clamp(2rem, 4.2vw, 3.1rem);
            line-height: 1.1;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--corp-ink);
        }

        .sec-corp-banner .banner-title span {
            color: var(--corp-primary);
        }

        .sec-corp-banner .banner-copy {
            margin: 0 0 22px;
            font-size: clamp(0.95rem, 1.25vw, 1.05rem);
            line-height: 1.65;
            color: var(--corp-muted);
            max-width: 64ch;
        }

        .sec-corp-banner .banner-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 28px;
        }

        .sec-corp-banner .banner-pill {
            padding: 8px 14px;
            border-radius: 8px;
            background: var(--corp-surface);
            border: 1px solid var(--corp-border);
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--corp-ink);
        }

        .sec-corp-banner .gateway-card {
            background: var(--corp-card);
            border: 1px solid var(--corp-border);
            border-top: 4px solid var(--corp-primary);
            border-radius: 16px;
            padding: clamp(22px, 3vw, 30px);
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.06);
        }

        .sec-corp-banner .gateway-badge {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: rgba(171, 129, 57, 0.14);
            color: var(--corp-primary-dark);
            font-weight: 700;
            margin-bottom: 14px;
        }

        .sec-corp-banner .gateway-title {
            margin: 0 0 8px;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--corp-ink);
        }

        .sec-corp-banner .gateway-text {
            margin: 0 0 20px;
            font-size: 0.92rem;
            line-height: 1.6;
            color: var(--corp-muted);
        }

        .sec-corp-banner .gateway-btn {
            width: 100%;
            border: 0;
            border-radius: 10px;
            padding: 13px 18px;
            background: var(--corp-primary);
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .sec-corp-banner .gateway-btn:hover {
            background: var(--corp-primary-dark);
            transform: translateY(-1px);
        }

        .sec-corp-banner .gateway-note {
            margin: 12px 0 0;
            text-align: center;
            font-size: 0.8rem;
            color: var(--corp-muted);
        }

        .sec-corp-banner .guide-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: clamp(24px, 3.5vw, 36px);
        }

        .sec-corp-banner .guide-item {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            text-align: left;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid var(--corp-border);
            background: var(--corp-card);
            cursor: pointer;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .sec-corp-banner .guide-item:hover,
        .sec-corp-banner .guide-item[aria-pressed="true"] {
            border-color: var(--corp-primary);
            transform: translateY(-2px);
        }

        .sec-corp-banner .guide-num {
            flex: 0 0 auto;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            background: var(--corp-primary);
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .sec-corp-banner .guide-label {
            display: block;
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--corp-ink);
        }

        .sec-corp-banner .guide-sub {
            display: block;
            font-size: 0.8rem;
            color: var(--corp-muted);
        }

        .sec-corp-banner .guide-drawer {
            margin-top: 14px;
            padding: 16px 20px;
            border-radius: 12px;
            background: var(--corp-surface);
            border-left: 4px solid var(--corp-primary);
            font-size: 0.92rem;
            line-height: 1.55;
            color: var(--corp-ink);
        }

        @media (max-width: 960px) {
            .sec-corp-banner .banner-grid {
                grid-template-columns: 1fr;
            }

            .sec-corp-banner .guide-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .sec-corp-banner .guide-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sec-corp-banner .gateway-btn,
            .sec-corp-banner .guide-item {
                transition: none;
            }
        }
    </style>

    <div class="banner-wrap">
        <div class="banner-grid">
            <div>
                <h1 id="corp-banner-title" class="banner-title">
                    Register a Company in <span>Mauritius</span>
                </h1>
                <p class="banner-copy">
                    Structured incorporation, banking coordination, licensing guidance, talent relocation,
                    and registered office support tailored for cross-border enterprises.
                </p>

                <div class="banner-pills">
                    <span class="banner-pill">Phased Billing</span>
                    <span class="banner-pill">Remote Onboarding</span>
                    <span class="banner-pill">Dedicated Advisory</span>
                </div>
            </div>

            <aside class="gateway-card" aria-label="Consultation gateway">
                <div class="gateway-badge" aria-hidden="true">GG</div>
                <h2 class="gateway-title">Global Gateway</h2>
                <p class="gateway-text">
                    Establish your entity with jurisdiction-aligned structuring, compliance review,
                    and banking readiness.
                </p>
                <button type="button" class="gateway-btn" data-action="consult">
                    Request Consultation
                </button>
                <p class="gateway-note">Confidential corporate intake</p>
            </aside>
        </div>

        <div class="guide-grid" role="group" aria-label="Setup guide sections">
            <button type="button" class="guide-item" aria-pressed="true" data-topic="Company Structure: Compare GBC, Authorized Company, and Domestic entities based on ownership and tax residency.">
                <span class="guide-num">01</span>
                <span>
                    <span class="guide-label">Company Structure</span>
                    <span class="guide-sub">Ideal entity for your model</span>
                </span>
            </button>

            <button type="button" class="guide-item" aria-pressed="false" data-topic="Key Facts & Pros/Cons: Review substance requirements, treaty access, reporting duties, and setup timelines.">
                <span class="guide-num">02</span>
                <span>
                    <span class="guide-label">Key Facts &amp; Pros/Cons</span>
                    <span class="guide-sub">Pre-incorporation checklist</span>
                </span>
            </button>

            <button type="button" class="guide-item" aria-pressed="false" data-topic="Setup Process: KYC verification, name reservation, constitutional filings, and certificate issuance.">
                <span class="guide-num">03</span>
                <span>
                    <span class="guide-label">Setup Process</span>
                    <span class="guide-sub">End-to-end filing flow</span>
                </span>
            </button>

            <button type="button" class="guide-item" aria-pressed="false" data-topic="Additional Services: Multi-currency accounts, FSC licensing, occupation permits, tax filings, and audits.">
                <span class="guide-num">04</span>
                <span>
                    <span class="guide-label">Additional Services</span>
                    <span class="guide-sub">Banking, tax, visas &amp; audits</span>
                </span>
            </button>

            <button type="button" class="guide-item" aria-pressed="false" data-topic="More Questions: Clarify director residency, beneficial ownership disclosures, and ongoing compliance costs.">
                <span class="guide-num">05</span>
                <span>
                    <span class="guide-label">More Questions</span>
                    <span class="guide-sub">Common regulatory answers</span>
                </span>
            </button>

            <button type="button" class="guide-item" aria-pressed="false" data-topic="Register Now: Lock in your entity checklist and initiate document collection with an advisor.">
                <span class="guide-num">06</span>
                <span>
                    <span class="guide-label">Register Now</span>
                    <span class="guide-sub">Start incorporation intake</span>
                </span>
            </button>
        </div>

        <div class="guide-drawer" id="corp-guide-drawer" role="status" aria-live="polite">
            Company Structure: Compare GBC, Authorized Company, and Domestic entities based on ownership and tax residency.
        </div>
    </div>

    <script>
        (function () {
            const section = document.currentScript ? document.currentScript.closest(".sec-corp-banner") : document.querySelector(".sec-corp-banner");
            if (!section) return;

            const drawer = section.querySelector("#corp-guide-drawer");
            const items = Array.from(section.querySelectorAll(".guide-item"));
            const consultBtn = section.querySelector('[data-action="consult"]');

            items.forEach((btn) => {
                btn.addEventListener("click", () => {
                    items.forEach((el) => el.setAttribute("aria-pressed", "false"));
                    btn.setAttribute("aria-pressed", "true");
                    if (drawer) drawer.textContent = btn.dataset.topic || "";
                });
            });

            if (consultBtn) {
                consultBtn.addEventListener("click", () => {
                    section.dispatchEvent(new CustomEvent("corp:consultation", { bubbles: true }));
                    if (drawer) {
                        drawer.textContent = "Consultation request triggered — connect your modal or CRM handler to the 'corp:consultation' event.";
                    }
                });
            }
        })();
    </script>
</section>

<section class="mu-entities" id="mu-entities-sec" aria-labelledby="mu-entities-h2">
    <style>
        .mu-entities {
            --gold: #ab8139;
            --gold-deep: #7f5d22;
            --gold-soft: rgba(171, 129, 57, .14);
            --glass: rgba(255, 255, 255, .74);
            --glass-strong: rgba(255, 255, 255, .9);
            --glass-warm: rgba(248, 245, 238, .78);
            --ink: #1b1917;
            --ink-soft: #57524b;
            --rule: rgba(27, 25, 23, .12);
            --glass-edge: rgba(255, 255, 255, .85);
            --danger: #9b2c2c;
            --danger-bg: rgba(155, 44, 44, .1);
            position: relative;
            color: var(--ink);
            padding: 68px 20px;
            overflow-x: clip;
        }
        .mu-entities, .mu-entities * { box-sizing: border-box; }
        .mu-entities .mu-inner {
            position: relative;
            max-width: 1220px;
            margin: 0 auto;
        }
        .mu-entities .mu-top {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 24px;
            align-items: end;
            padding: 22px 24px;
            margin-bottom: 30px;
            /* background: var(--glass); */
            /* backdrop-filter: blur(14px) saturate(135%);
            -webkit-backdrop-filter: blur(14px) saturate(135%); */
            border-bottom: 1px solid var(--rule);
            /* box-shadow: inset 0 1px 0 var(--glass-edge), 0 10px 28px rgba(27, 25, 23, .04); */
        }
        .mu-entities h2 {
            margin: 0;
            font-size: clamp(26px, 3.6vw, 40px);
            font-weight: 400;
            line-height: 1.12;
            letter-spacing: -.01em;
        }
        .mu-entities .mu-lead {
            margin: 10px 0 0;
            max-width: 90ch;
            
            font-size: 15px;
            line-height: 1.55;
            color: var(--ink-soft);
        }
        .mu-entities .mu-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            
        }
        .mu-entities .mu-tabs button {
            appearance: none;
            background: rgba(255, 255, 255, .65);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid var(--rule);
            color: var(--ink);
            padding: 8px 13px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 6px;
            transition: background-color .18s ease, border-color .18s ease, color .18s ease, transform .18s ease;
        }
        .mu-entities .mu-tabs button:hover {
            border-color: var(--gold);
            background: var(--glass-strong);
            transform: translateY(-1px);
        }
        .mu-entities .mu-tabs button[aria-pressed="true"] {
            background: linear-gradient(135deg, var(--gold), var(--gold-deep));
            border-color: var(--gold-deep);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(127, 93, 34, .22);
        }
        .mu-entities .mu-tabs button:focus-visible,
        .mu-entities .mu-more:focus-visible {
            outline: 2px solid var(--gold);
            outline-offset: 2px;
        }

        /* Editorial glass mosaic */
        .mu-entities .mu-mosaic {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 18px 16px;
            align-items: start;
        }
        .mu-entities .mu-cell {
            background: var(--glass);
            backdrop-filter: blur(16px) saturate(140%);
            -webkit-backdrop-filter: blur(16px) saturate(140%);
            border: 1px solid var(--rule);
            border-radius: 14px;
            padding: 20px 20px 18px;
            position: relative;
            overflow: hidden;
            box-shadow: inset 0 1px 0 var(--glass-edge), 0 12px 30px rgba(27, 25, 23, .05);
            opacity: 0;
            transform: translateY(22px);
            transition:
                opacity .55s cubic-bezier(.22, .61, .36, 1) var(--aos-delay, 0ms),
                transform .55s cubic-bezier(.22, .61, .36, 1) var(--aos-delay, 0ms),
                border-color .24s ease,
                box-shadow .24s ease,
                background-color .24s ease;
        }
        .mu-entities .mu-cell::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(125deg, rgba(255, 255, 255, .52) 0%, rgba(255, 255, 255, .08) 42%, transparent 72%);
            pointer-events: none;
        }
        .mu-entities .mu-cell > * {
            position: relative;
            z-index: 1;
        }
        .mu-entities .mu-cell[data-aos="fade-up-left"] {
            transform: translate3d(18px, 18px, 0);
        }
        .mu-entities .mu-cell[data-aos="fade-up-right"] {
            transform: translate3d(-18px, 18px, 0);
        }
        .mu-entities .mu-cell.is-inview {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
        .mu-entities .mu-cell.is-inview:hover {
            transform: translate3d(0, -5px, 0);
            background: var(--glass-strong);
            border-color: rgba(171, 129, 57, .65);
            box-shadow: inset 0 1px 0 #ffffff, 0 20px 40px rgba(27, 25, 23, .1);
            transition-delay: 0ms;
        }
        .mu-entities .mu-cell.is-inview:hover .mu-num,
        .mu-entities .mu-cell.is-inview:hover .mu-more {
            color: var(--ink);
        }
        .mu-entities .mu-cell--tint {
            background: var(--glass-warm);
        }
        .mu-entities .mu-cell--flagship {
            border-top: 2.5px solid var(--gold);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .95), 0 16px 36px rgba(171, 129, 57, .1);
        }
        .mu-entities .c-7 { grid-column: span 7; }
        .mu-entities .c-5 { grid-column: span 5; }
        .mu-entities .c-4 { grid-column: span 4; }
        .mu-entities .c-6 { grid-column: span 6; }
        .mu-entities .c-3 { grid-column: span 3; }
        .mu-entities .c-8 { grid-column: span 8; }
        .mu-entities .c-12 { grid-column: span 12; }

        .mu-entities .mu-cell-head {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 12px;
            margin-bottom: 10px;
        }
        .mu-entities .mu-num {
            
            font-size: 12px;
            font-weight: 700;
            color: var(--gold-deep);
            letter-spacing: .08em;
            transition: color .2s ease;
        }
        .mu-entities .mu-flag {
            
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 999px;
            background: var(--gold-soft);
            border: 1px solid rgba(171, 129, 57, .28);
            color: var(--gold-deep);
        }
        .mu-entities .mu-flag--risk {
            background: var(--danger-bg);
            border-color: rgba(155, 44, 44, .24);
            color: var(--danger);
        }
        .mu-entities h3 {
            margin: 0 0 4px;
            font-size: 20px;
            font-weight: 400;
            line-height: 1.25;
        }
        .mu-entities .mu-sub {
            margin: 0 0 14px;
            
            font-size: 13px;
            line-height: 1.45;
            color: var(--ink-soft);
        }
        .mu-entities .mu-rows {
            margin: 0;
            padding: 0;
            list-style: none;
            border-top: 1px solid var(--rule);
            
            font-size: 13px;
        }
        .mu-entities .mu-rows li {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 7px 0;
            border-bottom: 1px solid rgba(27, 25, 23, .07);
        }
        .mu-entities .mu-rows li:last-child {
            border-bottom: 0;
        }
        .mu-entities .mu-rows span:first-child {
            color: var(--ink-soft);
        }
        .mu-entities .mu-rows span:last-child {
            font-weight: 600;
            text-align: right;
        }
        .mu-entities .mu-risk {
            color: var(--danger);
        }
        .mu-entities .mu-cell--wide .mu-rows {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 28px;
        }
        .mu-entities .mu-foot {
            margin-top: 14px;
            padding-top: 10px;
            border-top: 1px solid var(--rule);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            color: var(--ink-soft);
        }
        .mu-entities .mu-more {
            appearance: none;
            background: none;
            border: 0;
            padding: 0;
            font-size: 12px;
            font-weight: 700;
            color: var(--gold-deep);
            cursor: pointer;
            text-decoration: underline;
            text-underline-offset: 3px;
            transition: color .2s ease, transform .2s ease;
        }
        .mu-entities .mu-more:hover {
            transform: translateX(2px);
        }
        .mu-entities .mu-note {
            margin-top: 22px;
            padding: 16px 20px;
            border-radius: 12px;
            background: var(--glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--rule);
            border-left: 3px solid var(--gold);
            box-shadow: inset 0 1px 0 var(--glass-edge);
            font-size: 14px;
            line-height: 1.55;
            opacity: 0;
            transform: translateY(14px);
            transition: opacity .5s ease, transform .5s ease;
        }
        .mu-entities .mu-note.is-inview {
            opacity: 1;
            transform: translateY(0);
        }
        .mu-entities .mu-cell[hidden] {
            display: none;
        }

        @media (max-width: 980px) {
            .mu-entities .mu-top {
                grid-template-columns: 1fr;
            }
            .mu-entities .c-7,
            .mu-entities .c-5,
            .mu-entities .c-8,
            .mu-entities .c-4,
            .mu-entities .c-3 {
                grid-column: span 6;
            }
        }
        @media (max-width: 640px) {
            .mu-entities {
                padding: 44px 16px;
            }
            .mu-entities .mu-top {
                padding: 18px 16px;
                border-radius: 12px;
            }
            .mu-entities .mu-mosaic {
                grid-template-columns: 1fr;
            }
            .mu-entities .c-7,
            .mu-entities .c-5,
            .mu-entities .c-4,
            .mu-entities .c-6,
            .mu-entities .c-3,
            .mu-entities .c-8,
            .mu-entities .c-12 {
                grid-column: 1 / -1;
            }
            .mu-entities .mu-cell--wide .mu-rows {
                grid-template-columns: 1fr;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .mu-entities, .mu-entities * {
                transition: none !important;
                animation: none !important;
                transform: none !important;
                opacity: 1 !important;
            }
        }
    </style>

    <div class="mu-inner">
        <header class="mu-top">
            <div>
                <h2 id="mu-entities-h2">Popular Business Entities in Mauritius</h2>
                <p class="mu-lead">
                    Side-by-side legal, tax, licensing, and banking notes across all thirteen structures commonly used in Mauritius—from treaty-facing vehicles to local sole operations.
                </p>
            </div>
            <div class="mu-tabs" role="group" aria-label="Filter entity types">
                <button type="button" aria-pressed="true" data-filter="all">All 13</button>
                <button type="button" aria-pressed="false" data-filter="limited">Limited</button>
                <button type="button" aria-pressed="false" data-filter="fsc">FSC &amp; Funds</button>
                <button type="button" aria-pressed="false" data-filter="local">Local Trade</button>
            </div>
        </header>

        <div class="mu-mosaic">
            <article class="mu-cell mu-cell--flagship mu-cell--wide c-7" data-aos="fade-up-right" data-cat="limited fsc" data-detail="Global Business Company (GBC): Tax-resident in Mauritius with DTAA access across 45+ jurisdictions; requires substance, two resident directors, and statutory audit.">
                <div class="mu-cell-head"><span class="mu-num">01</span><span class="mu-flag">DTAA 45+</span></div>
                <h3>Global Business Co (GBC)</h3>
                <p class="mu-sub">Setup 2–3 wks · Banking 4–6 wks · No founder travel required</p>
                <ul class="mu-rows">
                    <li><span>Liability</span><span>Limited</span></li>
                    <li><span>Foreign ownership</span><span>100%</span></li>
                    <li><span>Min. capital</span><span>US$ 1</span></li>
                    <li><span>Tax rate</span><span>15% (partial exemption possible)</span></li>
                    <li><span>Resident directors</span><span>2 required</span></li>
                    <li><span>FSC licence</span><span>Yes (GBC)</span></li>
                    <li><span>Banks</span><span>MCB, AfrAsia, SBM</span></li>
                    <li><span>Local trading</span><span>Restricted</span></li>
                </ul>
                <div class="mu-foot"><span>Audit &amp; annual return required</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>

            <article class="mu-cell mu-cell--tint c-5" data-aos="fade-up-left" data-cat="limited fsc" data-detail="Authorised Company (AC): Managed from abroad with non-resident tax posture; cannot trade domestically or invoke Mauritius tax treaties.">
                <div class="mu-cell-head"><span class="mu-num">02</span><span class="mu-flag">Non-resident</span></div>
                <h3>Authorised Co (AC)</h3>
                <p class="mu-sub">Setup 2 wks · Banking 4–6 wks · No local directors</p>
                <ul class="mu-rows">
                    <li><span>Liability</span><span>Limited</span></li>
                    <li><span>Min. capital</span><span>US$ 1</span></li>
                    <li><span>FSC licence</span><span>Yes (AC)</span></li>
                    <li><span>Banks</span><span>AfrAsia, Bank One</span></li>
                    <li><span>Local trading</span><span class="mu-risk">No (offshore only)</span></li>
                    <li><span>Filing</span><span>Financial summary</span></li>
                </ul>
                <div class="mu-foot"><span>No treaty access</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>

            <article class="mu-cell c-4" data-aos="fade-up" data-cat="limited local" data-detail="Domestic Company: Standard onshore incorporation for operating in Mauritius, hiring locally, and bidding on domestic contracts.">
                <div class="mu-cell-head"><span class="mu-num">03</span><span class="mu-flag">Onshore</span></div>
                <h3>Domestic Company</h3>
                <p class="mu-sub">Setup 1–2 wks · Banking 3–4 wks</p>
                <ul class="mu-rows">
                    <li><span>Liability</span><span>Limited</span></li>
                    <li><span>Min. capital</span><span>MUR 1</span></li>
                    <li><span>Tax rate</span><span>15%</span></li>
                    <li><span>Directors</span><span>1 resident</span></li>
                    <li><span>Banks</span><span>MCB, SBM</span></li>
                    <li><span>Local trading</span><span>Yes</span></li>
                </ul>
                <div class="mu-foot"><span>Audit required</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>

            <article class="mu-cell mu-cell--tint c-4" data-aos="fade-up" data-cat="limited fsc" data-detail="Freeport Company: Built for warehousing, re-export, logistics, and light assembly inside designated Freeport zones.">
                <div class="mu-cell-head"><span class="mu-num">04</span><span class="mu-flag">Zone</span></div>
                <h3>Freeport Company</h3>
                <p class="mu-sub">Setup 3–4 wks · Banking 4 wks</p>
                <ul class="mu-rows">
                    <li><span>Liability</span><span>Limited</span></li>
                    <li><span>Min. capital</span><span>MUR 100,000</span></li>
                    <li><span>Approval</span><span>EDB / Freeport</span></li>
                    <li><span>Banks</span><span>SBM, Absa</span></li>
                    <li><span>Local trading</span><span>Zone scope</span></li>
                </ul>
                <div class="mu-foot"><span>Audit required</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>

            <article class="mu-cell c-4" data-aos="fade-up" data-cat="local" data-detail="Branch Office: Registers a foreign parent's presence locally; parent retains full legal exposure for branch obligations.">
                <div class="mu-cell-head"><span class="mu-num">05</span><span class="mu-flag mu-flag--risk">Unlimited</span></div>
                <h3>Branch Office</h3>
                <p class="mu-sub">Setup 2–3 wks · Banking 4–6 wks</p>
                <ul class="mu-rows">
                    <li><span>Liability</span><span class="mu-risk">Unlimited (parent)</span></li>
                    <li><span>Min. capital</span><span>None</span></li>
                    <li><span>Tax rate</span><span>15%</span></li>
                    <li><span>Agent</span><span>1 resident rep</span></li>
                    <li><span>Banks</span><span>MCB, HSBC</span></li>
                </ul>
                <div class="mu-foot"><span>Audit required</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>

            <article class="mu-cell c-3" data-aos="fade-up" data-cat="local" data-detail="Partnership: Straightforward joint venture vehicle where profits and obligations flow directly to partners.">
                <div class="mu-cell-head"><span class="mu-num">06</span><span class="mu-flag mu-flag--risk">Unlimited</span></div>
                <h3>Partnership</h3>
                <p class="mu-sub">Setup 2 wks · Banking 4 wks</p>
                <ul class="mu-rows">
                    <li><span>Taxation</span><span>Pass-through</span></li>
                    <li><span>Treaties</span><span>No</span></li>
                    <li><span>Local trading</span><span>Yes</span></li>
                </ul>
                <div class="mu-foot"><span>No statutory audit</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>

            <article class="mu-cell mu-cell--tint c-3" data-aos="fade-up" data-cat="fsc" data-detail="Mauritius Trust: Fiduciary holding arrangement for family wealth, governed by a resident trustee and trust deed.">
                <div class="mu-cell-head"><span class="mu-num">07</span><span class="mu-flag">Fiduciary</span></div>
                <h3>Mauritius Trust</h3>
                <p class="mu-sub">Setup 2 wks · Banking 4–6 wks</p>
                <ul class="mu-rows">
                    <li><span>Trustee</span><span>1 resident</span></li>
                    <li><span>Treaties</span><span>Conditional</span></li>
                    <li><span>Bank</span><span>AfrAsia</span></li>
                </ul>
                <div class="mu-foot"><span>Private wealth</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>

            <article class="mu-cell c-3" data-aos="fade-up" data-cat="limited fsc" data-detail="Limited Liability Partnership (LLP): Separate legal personality protecting partners while keeping partnership tax mechanics.">
                <div class="mu-cell-head"><span class="mu-num">08</span><span class="mu-flag">Hybrid</span></div>
                <h3>LLP</h3>
                <p class="mu-sub">Setup 2–3 wks · Banking 4–6 wks</p>
                <ul class="mu-rows">
                    <li><span>Liability</span><span>Limited</span></li>
                    <li><span>Partners</span><span>2 minimum</span></li>
                    <li><span>Taxation</span><span>Pass-through</span></li>
                </ul>
                <div class="mu-foot"><span>Audit conditional</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>

            <article class="mu-cell c-3" data-aos="fade-up" data-cat="local" data-detail="Limited Partnership (LP): Combines an active general partner with passive limited partners; common in co-investments.">
                <div class="mu-cell-head"><span class="mu-num">09</span><span class="mu-flag">Co-invest</span></div>
                <h3>Limited Partnership</h3>
                <p class="mu-sub">Setup 2–3 wks · Banking 4–6 wks</p>
                <ul class="mu-rows">
                    <li><span>GP exposure</span><span class="mu-risk">Unlimited</span></li>
                    <li><span>LP exposure</span><span>Capped</span></li>
                    <li><span>Taxation</span><span>Pass-through</span></li>
                </ul>
                <div class="mu-foot"><span>Annual return</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>

            <article class="mu-cell mu-cell--tint c-5" data-aos="fade-up-right" data-cat="limited fsc" data-detail="Foundation: Statutory body corporate suited for succession, endowments, or ring-fenced holding without shareholders.">
                <div class="mu-cell-head"><span class="mu-num">10</span><span class="mu-flag">Succession</span></div>
                <h3>Foundation</h3>
                <p class="mu-sub">Setup 2–4 wks · Banking 4–6 wks</p>
                <ul class="mu-rows">
                    <li><span>Personality</span><span>Separate legal</span></li>
                    <li><span>Council</span><span>1+ resident</span></li>
                    <li><span>Audit</span><span>Conditional</span></li>
                </ul>
                <div class="mu-foot"><span>No founder travel</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>

            <article class="mu-cell mu-cell--flagship c-7" data-aos="fade-up-left" data-cat="limited fsc" data-detail="Variable Capital Company (VCC): Umbrella fund structure allowing segregated sub-funds and special purpose vehicles under one roof.">
                <div class="mu-cell-head"><span class="mu-num">11</span><span class="mu-flag">Funds</span></div>
                <h3>Variable Capital Co (VCC)</h3>
                <p class="mu-sub">Setup 3–5 wks · FSC authorisation required</p>
                <ul class="mu-rows">
                    <li><span>Sub-funds</span><span>Ring-fenced cells</span></li>
                    <li><span>Regulator</span><span>FSC Mauritius</span></li>
                    <li><span>Banks</span><span>MCB, SBM</span></li>
                    <li><span>Audit</span><span>Required</span></li>
                </ul>
                <div class="mu-foot"><span>Multi-strategy ready</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>

            <article class="mu-cell c-6" data-aos="fade-up-right" data-cat="limited local" data-detail="One Person Company (OPC): Single-member limited company giving solo operators liability separation without a co-founder.">
                <div class="mu-cell-head"><span class="mu-num">12</span><span class="mu-flag">Solo</span></div>
                <h3>One Person Company</h3>
                <p class="mu-sub">Setup 1–2 wks · Banking 3–4 wks</p>
                <ul class="mu-rows">
                    <li><span>Liability</span><span>Limited</span></li>
                    <li><span>Member</span><span>1 sole owner</span></li>
                    <li><span>Tax rate</span><span>15%</span></li>
                    <li><span>Local trading</span><span>Yes</span></li>
                </ul>
                <div class="mu-foot"><span>Domestic focus</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>

            <article class="mu-cell mu-cell--tint c-6" data-aos="fade-up-left" data-cat="local" data-detail="Sole Proprietorship: Fastest way to register a local trade name; owner is personally liable for debts and claims.">
                <div class="mu-cell-head"><span class="mu-num">13</span><span class="mu-flag mu-flag--risk">Unlimited</span></div>
                <h3>Sole Proprietorship</h3>
                <p class="mu-sub">Setup ~1 wk · Banking 2–3 wks</p>
                <ul class="mu-rows">
                    <li><span>Liability</span><span class="mu-risk">Unlimited</span></li>
                    <li><span>Min. capital</span><span>None</span></li>
                    <li><span>FSC licence</span><span>No</span></li>
                    <li><span>Local trading</span><span>Yes</span></li>
                </ul>
                <div class="mu-foot"><span>Light compliance</span><button type="button" class="mu-more">Advisory note</button></div>
            </article>
        </div>

        <p class="mu-note" id="mu-entities-note" data-aos="fade-up" role="status" aria-live="polite">
            Global Business Company (GBC): Tax-resident in Mauritius with DTAA access across 45+ jurisdictions; requires substance, two resident directors, and statutory audit.
        </p>
    </div>

    <script>
        (function () {
            const root = document.getElementById("mu-entities-sec");
            if (!root) return;

            const buttons = Array.from(root.querySelectorAll(".mu-tabs button"));
            const cells = Array.from(root.querySelectorAll(".mu-cell"));
            const note = document.getElementById("mu-entities-note");
            const aosTargets = Array.from(root.querySelectorAll("[data-aos]"));

            const prefersReduced = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

            aosTargets.forEach((el, idx) => {
                if (el.classList.contains("mu-cell")) {
                    el.style.setProperty("--aos-delay", `${(idx % 3) * 70}ms`);
                }
            });

            function reveal(el) {
                el.classList.add("is-inview");
            }

            if (prefersReduced || !("IntersectionObserver" in window)) {
                aosTargets.forEach(reveal);
            } else {
                const observer = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                reveal(entry.target);
                                observer.unobserve(entry.target);
                            }
                        });
                    },
                    { rootMargin: "0px 0px -8% 0px", threshold: 0.08 }
                );
                aosTargets.forEach((el) => observer.observe(el));
            }

            buttons.forEach((btn) => {
                btn.addEventListener("click", () => {
                    const filter = btn.dataset.filter;
                    buttons.forEach((b) => b.setAttribute("aria-pressed", String(b === btn)));

                    let visibleIdx = 0;
                    cells.forEach((cell) => {
                        const cats = (cell.dataset.cat || "").split(/\s+/);
                        const match = filter === "all" || cats.includes(filter);
                        cell.hidden = !match;
                        if (match) {
                            cell.classList.remove("is-inview");
                            cell.style.setProperty("--aos-delay", `${(visibleIdx % 3) * 55}ms`);
                            visibleIdx += 1;
                            requestAnimationFrame(() => requestAnimationFrame(() => reveal(cell)));
                        }
                    });
                });
            });

            root.querySelectorAll(".mu-more").forEach((trigger) => {
                trigger.addEventListener("click", () => {
                    const card = trigger.closest(".mu-cell");
                    if (card && card.dataset.detail && note) {
                        note.textContent = card.dataset.detail;
                        note.classList.add("is-inview");
                    }
                });
            });
        })();
    </script>
</section>

<section class="mu-proscons" id="mu-proscons-sec" aria-labelledby="mu-proscons-h2">
    <style>
        .mu-proscons {
            --gold: #ab8139;
            --gold-deep: #7f5d22;
            --gold-soft: rgba(171, 129, 57, .14);
            --bg: #e1e1e1;
            --glass: rgba(255, 255, 255, .78);
            --glass-strong: rgba(255, 255, 255, .94);
            --ink: #1b1917;
            --ink-soft: #56514a;
            --rule: rgba(27, 25, 23, .12);
            --edge: rgba(255, 255, 255, .85);
            --pro: #16794c;
            --pro-bg: rgba(22, 121, 76, .11);
            --con: #9f2a2a;
            --con-bg: rgba(159, 42, 42, .11);
            position: relative;
            background:var(--bg);
            color: var(--ink);
            padding: 68px 20px;
            overflow-x: clip;
        }
        .mu-proscons, .mu-proscons * { box-sizing: border-box; }
        .mu-proscons .pc-wrap {
            position: relative;
            max-width: 1220px;
            margin: 0 auto;
        }

        /* Header */
        .mu-proscons .pc-head {
            display: flex;
            /* flex-wrap: wrap; */
            justify-content: space-between;
            align-items: flex-end;
            gap: 18px;
            padding: 20px 24px;
            margin-bottom: 28px;
            border-radius: 14px;
            border-bottom: 1px solid var(--rule);
        }
        .mu-proscons .pc-title-row {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .mu-proscons h2 {
            margin: 0;
            font-size: clamp(22px, 3.1vw, 34px);
            font-weight: 400;
            line-height: 1.15;
            letter-spacing: -.01em;
        }
        .mu-proscons .pc-sub {
            margin: 4px 0 0;
            
            font-size: 14px;
            color: var(--ink-soft);
        }
        .mu-proscons .pc-mode {
            display: inline-flex;
            gap: 6px;
            
        }
        .mu-proscons .pc-mode button {
            appearance: none;
            border: 1px solid var(--rule);
            background: rgba(255, 255, 255, .65);
            color: var(--ink);
            padding: 7px 12px;
            border-radius: 7px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .18s ease, border-color .18s ease, color .18s ease, transform .18s ease;
        }
        .mu-proscons .pc-mode button:hover {
            border-color: var(--gold);
            transform: translateY(-1px);
        }
        .mu-proscons .pc-mode button[aria-pressed="true"] {
            background: var(--gold);
            border-color: var(--gold-deep);
            color: #ffffff;
        }
        .mu-proscons .pc-mode button:focus-visible {
            outline: 2px solid var(--gold);
            outline-offset: 2px;
        }

        /* Two-column glass matrix */
        .mu-proscons .pc-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            align-items: start;
        }
        .mu-proscons .pc-panel {
            position: relative;
            border-radius: 18px;
            padding: 24px 22px;
            background: var(--glass);
            backdrop-filter: blur(16px) saturate(140%);
            -webkit-backdrop-filter: blur(16px) saturate(140%);
            border: 1px solid var(--rule);
            box-shadow: inset 0 1px 0 var(--edge), 0 14px 32px rgba(27, 25, 23, .06);
            opacity: 0;
            transform: translateY(22px);
            transition:
                opacity .55s cubic-bezier(.22, .61, .36, 1) var(--aos-delay, 0ms),
                transform .55s cubic-bezier(.22, .61, .36, 1) var(--aos-delay, 0ms),
                border-color .22s ease,
                box-shadow .22s ease;
        }
        .mu-proscons .pc-panel[data-aos="fade-right"] {
            transform: translate3d(-20px, 14px, 0);
        }
        .mu-proscons .pc-panel[data-aos="fade-left"] {
            transform: translate3d(20px, 14px, 0);
        }
        .mu-proscons .pc-panel.is-inview {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
        .mu-proscons .pc-panel--pros {
            border-top: 3px solid var(--pro);
        }
        .mu-proscons .pc-panel--cons {
            border-top: 3px solid var(--con);
        }
        .mu-proscons .pc-panel-head {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            
            font-size: 17px;
            font-weight: 700;
        }
        .mu-proscons .pc-panel--pros .pc-panel-head { color: var(--pro); }
        .mu-proscons .pc-panel--cons .pc-panel-head { color: var(--con); }
        .mu-proscons .pc-icon {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 13px;
            font-weight: 800;
            flex: 0 0 auto;
        }
        .mu-proscons .pc-panel--pros .pc-icon {
            background: var(--pro-bg);
            color: var(--pro);
        }
        .mu-proscons .pc-panel--cons .pc-icon {
            background: var(--con-bg);
            color: var(--con);
        }

        /* Item cards */
        .mu-proscons .pc-list {
            display: grid;
            gap: 14px;
        }
        .mu-proscons .pc-item {
            position: relative;
            border-radius: 12px;
            padding: 16px 18px 16px 48px;
            background: rgba(255, 255, 255, .72);
            border: 1px solid rgba(27, 25, 23, .09);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .85);
            opacity: 0;
            transform: translateY(16px);
            transition:
                opacity .48s cubic-bezier(.22, .61, .36, 1) var(--aos-delay, 0ms),
                transform .48s cubic-bezier(.22, .61, .36, 1) var(--aos-delay, 0ms),
                background-color .2s ease,
                border-color .2s ease,
                box-shadow .2s ease;
        }
        .mu-proscons .pc-item.is-inview {
            opacity: 1;
            transform: translateY(0);
        }
        .mu-proscons .pc-item.is-inview:hover {
            transform: translateY(-3px);
            background: var(--glass-strong);
            box-shadow: inset 0 1px 0 #ffffff, 0 12px 24px rgba(27, 25, 23, .08);
            transition-delay: 0ms;
        }
        .mu-proscons .pc-panel--pros .pc-item.is-inview:hover {
            border-color: rgba(22, 121, 76, .42);
        }
        .mu-proscons .pc-panel--cons .pc-item.is-inview:hover {
            border-color: rgba(159, 42, 42, .42);
        }
        .mu-proscons .pc-mark {
            position: absolute;
            left: 16px;
            top: 18px;
            
            font-size: 14px;
            font-weight: 800;
            line-height: 1;
        }
        .mu-proscons .pc-panel--pros .pc-mark { color: var(--pro); }
        .mu-proscons .pc-panel--cons .pc-mark { color: var(--con); }
        .mu-proscons .pc-item h3 {
            margin: 0 0 6px;
            
            font-size: 15px;
            font-weight: 700;
            color: var(--ink);
        }
        .mu-proscons .pc-item p {
            margin: 0;
            
            font-size: 13.5px;
            line-height: 1.58;
            color: var(--ink-soft);
        }

        .mu-proscons .pc-panel[hidden] {
            display: none;
        }
        .mu-proscons.is-single .pc-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        @media (max-width: 900px) {
            .mu-proscons .pc-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 600px) {
            .mu-proscons {
                padding: 46px 14px;
            }
            .mu-proscons .pc-head {
                padding: 16px;
            }
            .mu-proscons .pc-panel {
                padding: 18px 15px;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .mu-proscons, .mu-proscons * {
                transition: none !important;
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>

    <div class="pc-wrap">
        <header class="pc-head" data-aos="fade-up">
            <div class="pc-title-row">
                <div class="w-100 text-center">
                    <h2 id="mu-proscons-h2">Advantages and Disadvantages of Doing Business in Mauritius</h2>
                    <p class="pc-sub">Strategic evaluation for international expansion and tax structuring.</p>
                </div>
            </div>
            <div class="pc-mode" role="group" aria-label="View comparison columns">
                <button type="button" aria-pressed="true" data-view="both">Both</button>
                <button type="button" aria-pressed="false" data-view="pros">Advantages</button>
                <button type="button" aria-pressed="false" data-view="cons">Challenges</button>
            </div>
        </header>

        <div class="pc-grid">
            <section class="pc-panel pc-panel--pros" data-panel="pros" data-aos="fade-right" aria-label="Strategic Advantages">
                <div class="pc-panel-head">
                    <span class="pc-icon" aria-hidden="true">&#10003;</span>
                    <span>Strategic Advantages</span>
                </div>

                <div class="pc-list">
                    <article class="pc-item" data-aos="fade-up">
                        <span class="pc-mark" aria-hidden="true">&#10003;</span>
                        <h3>Tax treatment depends on income and eligibility</h3>
                        <p>
                            The general corporate income tax rate is 15%. Certain types of income may qualify for partial exemption or a reduced rate if statutory conditions are met. Tax outcomes depend on the activity and facts.
                        </p>
                    </article>

                    <article class="pc-item" data-aos="fade-up">
                        <span class="pc-mark" aria-hidden="true">&#10003;</span>
                        <h3>Extensive DTAA &amp; IPPA Network</h3>
                        <p>
                            Double Tax Avoidance Agreements with 45+ countries (including India, China, and African nations) combined with Investment Promotion Agreements make Mauritius a practical gateway to Africa and Asia.
                        </p>
                    </article>

                    <article class="pc-item" data-aos="fade-up">
                        <span class="pc-mark" aria-hidden="true">&#10003;</span>
                        <h3>#1 Business Environment in Africa</h3>
                        <p>
                            Widely benchmarked for ease of doing business, legal protection, political stability, and a bilingual (English/French) professional workforce.
                        </p>
                    </article>
                </div>
            </section>

            <section class="pc-panel pc-panel--cons" data-panel="cons" data-aos="fade-left" aria-label="Challenges and Compliance Points">
                <div class="pc-panel-head">
                    <span class="pc-icon" aria-hidden="true">!</span>
                    <span>Challenges &amp; Compliance Points</span>
                </div>

                <div class="pc-list">
                    <article class="pc-item" data-aos="fade-up">
                        <span class="pc-mark" aria-hidden="true">&#10005;</span>
                        <h3>Economic Substance Requirements for GBC</h3>
                        <p>
                            A GBC must meet applicable licensing, management, substance, and ongoing filing requirements. Exact conditions depend on its activities and current rules.
                        </p>
                    </article>

                    <article class="pc-item" data-aos="fade-up">
                        <span class="pc-mark" aria-hidden="true">&#10005;</span>
                        <h3>Rigorous Banking KYC &amp; AML Vetting</h3>
                        <p>
                            Mauritius financial institutions adhere closely to OECD, FATF, and EU AML frameworks, requiring clear source-of-wealth documentation from foreign ultimate beneficial owners (UBOs).
                        </p>
                    </article>

                    <article class="pc-item" data-aos="fade-up">
                        <span class="pc-mark" aria-hidden="true">&#10005;</span>
                        <h3>Authorised Companies Cannot Trade Domestically</h3>
                        <p>
                            Authorised Companies (AC) must derive revenue outside Mauritius and cannot enter into local Mauritian commercial contracts.
                        </p>
                    </article>
                </div>
            </section>
        </div>
    </div>

    <script>
        (function () {
            const root = document.getElementById("mu-proscons-sec");
            if (!root) return;

            const aosEls = Array.from(root.querySelectorAll("[data-aos]"));
            const viewBtns = Array.from(root.querySelectorAll(".pc-mode button"));
            const panels = Array.from(root.querySelectorAll(".pc-panel"));
            const prefersReduced = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

            root.querySelectorAll(".pc-list").forEach((list) => {
                Array.from(list.querySelectorAll(".pc-item")).forEach((item, i) => {
                    item.style.setProperty("--aos-delay", `${i * 95}ms`);
                });
            });

            function show(el) {
                el.classList.add("is-inview");
            }

            if (prefersReduced || !("IntersectionObserver" in window)) {
                aosEls.forEach(show);
            } else {
                const observer = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                show(entry.target);
                                observer.unobserve(entry.target);
                            }
                        });
                    },
                    { rootMargin: "0px 0px -8% 0px", threshold: 0.08 }
                );
                aosEls.forEach((el) => observer.observe(el));
            }

            viewBtns.forEach((btn) => {
                btn.addEventListener("click", () => {
                    const view = btn.dataset.view;
                    viewBtns.forEach((b) => b.setAttribute("aria-pressed", String(b === btn)));
                    root.classList.toggle("is-single", view !== "both");

                    panels.forEach((panel) => {
                        const match = view === "both" || panel.dataset.panel === view;
                        panel.hidden = !match;
                        if (match) {
                            panel.classList.remove("is-inview");
                            const items = panel.querySelectorAll(".pc-item");
                            items.forEach((it) => it.classList.remove("is-inview"));
                            requestAnimationFrame(() => requestAnimationFrame(() => {
                                show(panel);
                                items.forEach(show);
                            }));
                        }
                    });
                });
            });
        })();
    </script>
</section>

<section class="mu-roadmap-sec py-5" id="mu-roadmap-sec" aria-labelledby="mu-roadmap-title">
    <style>
        .mu-roadmap-sec {
            --gold: #ab8139;
            --gold-deep: #7f5d22;
            --gold-soft: rgba(171, 129, 57, .12);
            --paper: #ffffff;
            --mist: #f6f5f2;
            --ink: #1b1917;
            --muted: #5a554e;
            --rule: #e2ddd3;

            background: var(--paper);
            color: var(--ink);
            font-family: "Poppins", system-ui, -apple-system, sans-serif;
            overflow-x: clip;
        }

        .mu-roadmap-sec .rm-title {
            font-size: clamp(1.5rem, 2.8vw, 2.15rem);
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        /* =========================================================
           STYLE 1: Key Sequential Incorporation Steps
           Architectural Blueprint Chevron Ribbon + Graphic Cards
           ========================================================= */
        
        .mu-roadmap-sec .seq-track {
            position: relative;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.15rem;
        }

        .mu-roadmap-sec .seq-node {
            position: relative;
            background: var(--paper);
            border: 1px solid var(--rule);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 24px rgba(27, 25, 23, .05);
            transition: transform .24s ease, box-shadow .24s ease, border-color .24s ease;
        }

        .mu-roadmap-sec .seq-node:hover {
            transform: translateY(-5px);
            border-color: rgba(171, 129, 57, .65);
            box-shadow: 0 18px 34px rgba(27, 25, 23, .1);
        }

        .mu-roadmap-sec .seq-banner {
            position: relative;
            height: 92px;
            padding: 0.9rem 1rem;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            background:var(--brand-grey);
            border-bottom: 1px solid var(--rule);
        }

        .mu-roadmap-sec .seq-step-tag {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--gold-deep);
            background: var(--paper);
            border: 1px solid rgba(171, 129, 57, .35);
            padding: 0.22rem 0.6rem;
            border-radius: 999px;
        }

        .mu-roadmap-sec .seq-graphic {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            background: var(--paper);
            border: 1px solid rgba(171, 129, 57, .28);
            display: grid;
            place-items: center;
            color: var(--node-accent, var(--gold));
            box-shadow: 0 8px 16px rgba(27, 25, 23, .07);
        }

        .mu-roadmap-sec .seq-body {
            padding: 1.1rem 1.15rem 1.25rem;
        }

        .mu-roadmap-sec .seq-body h4 {
            font-size: 0.98rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
            color: var(--ink);
        }

        .mu-roadmap-sec .seq-body p {
            font-size: 0.82rem;
            line-height: 1.58;
            color: var(--muted);
            margin: 0;
        }

        .mu-roadmap-sec .seq-node--1 { --node-accent: #ab8139; }
        .mu-roadmap-sec .seq-node--2 { --node-accent: #4c779e; }
        .mu-roadmap-sec .seq-node--3 { --node-accent: #3d876e; }
        .mu-roadmap-sec .seq-node--4 { --node-accent: #7a6696; }

        /* =========================================================
           STYLE 2: Typical Engagement Steps
           Isometric / Pill-Ribbon Milestone Rail (Light Theme)
           ========================================================= */
        .mu-roadmap-sec .eng-rail {
            position: relative;
            padding-top: 0.5rem;
        }

        .mu-roadmap-sec .eng-rail::before {
            content: "";
            position: absolute;
            left: 6%;
            right: 6%;
            top: 64px;
            height: 3px;
            background: linear-gradient(90deg, rgba(171, 129, 57, .25), var(--gold), rgba(171, 129, 57, .25));
            z-index: 0;
        }

        .mu-roadmap-sec .eng-card {
            position: relative;
            z-index: 1;
            height: 100%;
            background: var(--paper);
            border: 1px solid var(--rule);
            border-radius: 18px;
            padding: 1.1rem 0.95rem 1.2rem;
            text-align: center;
            box-shadow: 0 10px 24px rgba(27, 25, 23, .05);
            transition: transform .24s ease, box-shadow .24s ease, border-color .24s ease;
        }

        .mu-roadmap-sec .eng-card:hover {
            transform: translateY(-5px);
            border-color: var(--phase-color, var(--gold));
            box-shadow: 0 18px 32px rgba(27, 25, 23, .1);
        }

        .mu-roadmap-sec .eng-badge-art {
            position: relative;
            width: 84px;
            height: 84px;
            margin: 0 auto 0.9rem;
            border-radius: 26px 8px 26px 8px;
            background:
                linear-gradient(145deg, rgba(255, 255, 255, .95), var(--phase-tint, var(--gold-soft)));
            border: 2px solid var(--phase-color, var(--gold));
            display: grid;
            place-items: center;
            transform: rotate(-3deg);
            /* box-shadow: 0 10px 20px rgba(27, 25, 23, .08); */
        }

        .mu-roadmap-sec .eng-card:hover .eng-badge-art {
            transform: rotate(0deg) scale(1.04);
        }

        .mu-roadmap-sec .eng-badge-art > svg {
            width: 34px;
            height: 34px;
            color: var(--phase-color, var(--gold-deep));
            transform: rotate(3deg);
        }

        .mu-roadmap-sec .eng-step-index {
            position: absolute;
            top: -8px;
            right: -8px;
            min-width: 28px;
            height: 28px;
            padding: 0 6px;
            border-radius: 999px;
            background: var(--phase-color, var(--gold));
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            display: grid;
            place-items: center;
            border: 2px solid var(--paper);
            transform: rotate(3deg);
        }

        .mu-roadmap-sec .eng-duration {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--phase-color, var(--gold-deep));
            background: var(--phase-tint, var(--gold-soft));
            padding: 0.24rem 0.65rem;
            border-radius: 999px;
            margin-bottom: 0.55rem;
        }

        .mu-roadmap-sec .eng-card h4 {
            font-size: 0.94rem;
            font-weight: 700;
            margin-bottom: 0.35rem;
            color: var(--ink);
        }

        .mu-roadmap-sec .eng-card p {
            font-size: 0.79rem;
            line-height: 1.5;
            color: var(--muted);
            margin: 0;
        }

        .mu-roadmap-sec .eng-1 { --phase-color: #ab8139; --phase-tint: rgba(171, 129, 57, .14); }
        .mu-roadmap-sec .eng-2 { --phase-color: #4c779e; --phase-tint: rgba(76, 119, 158, .14); }
        .mu-roadmap-sec .eng-3 { --phase-color: #3d876e; --phase-tint: rgba(61, 135, 110, .14); }
        .mu-roadmap-sec .eng-4 { --phase-color: #7a6696; --phase-tint: rgba(122, 102, 150, .14); }
        .mu-roadmap-sec .eng-5 { --phase-color: #966b2b; --phase-tint: rgba(150, 107, 43, .15); }

        @media (max-width: 991.98px) {
            .mu-roadmap-sec .seq-track {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .mu-roadmap-sec .eng-rail::before {
                display: none;
            }
        }

        @media (max-width: 575.98px) {
            .mu-roadmap-sec .seq-track {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .mu-roadmap-sec .seq-node,
            .mu-roadmap-sec .eng-card,
            .mu-roadmap-sec .eng-badge-art {
                transition: none !important;
            }
        }
    </style>

    <div class="container">
        <!-- Section Header -->
        <div class="d-flex align-items-start gap-3 mb-4" data-aos="fade-up">
            <div class="w-100 text-center">
                <h2 class="rm-title mb-1" id="mu-roadmap-title">Typical Mauritius Engagement Steps & Timeline</h2>
                <p class="text-secondary mb-0 small">
                    10-week structured roadmap from filing CBRIS application to corporate account setup.
                </p>
            </div>
        </div>

        <!-- 1. Key Sequential Incorporation Steps (Graphic Blueprint Cards) -->
        <div class="seq-panel mb-5" data-aos="fade-up" data-aos-delay="60">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h3 class="h6 fw-bold text-dark mb-0">Key Sequential Incorporation Steps</h3>
                <span class="badge rounded-pill text-bg-light border">Filing Sequence</span>
            </div>

            <div class="seq-track">
                <article class="seq-node seq-node--1" data-aos="fade-up" data-aos-delay="100">
                    <div class="seq-banner">
                        <span class="seq-step-tag">Step 1</span>
                        <div class="seq-graphic" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                <path d="M7 9h10M7 13h6"></path>
                                <circle cx="17" cy="15" r="2.5"></circle>
                            </svg>
                        </div>
                    </div>
                    <div class="seq-body">
                        <h4>CBRIS Name Clearance</h4>
                        <p>Reserve company name via Corporate and Business Registration Department (CBRIS).</p>
                    </div>
                </article>

                <article class="seq-node seq-node--2" data-aos="fade-up" data-aos-delay="170">
                    <div class="seq-banner">
                        <span class="seq-step-tag">Step 2</span>
                        <div class="seq-graphic" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <path d="M12 3l7 3v6c0 4.8-3 8.2-7 9-4-.8-7-4.2-7-9V6l7-3z"></path>
                                <path d="m9.5 12 1.8 1.8 3.4-3.6"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="seq-body">
                        <h4>FSC Application</h4>
                        <p>File license application with Financial Services Commission (FSC Mauritius).</p>
                    </div>
                </article>

                <article class="seq-node seq-node--3" data-aos="fade-up" data-aos-delay="240">
                    <div class="seq-banner">
                        <span class="seq-step-tag">Step 3</span>
                        <div class="seq-graphic" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                <circle cx="8.5" cy="12" r="2"></circle>
                                <path d="M13 10h5M13 14h3.5"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="seq-body">
                        <h4>Tax Residency Card</h4>
                        <p>Obtain Tax Residence Certificate (TRC) from Mauritius Revenue Authority (MRA).</p>
                    </div>
                </article>

                <article class="seq-node seq-node--4" data-aos="fade-up" data-aos-delay="310">
                    <div class="seq-banner">
                        <span class="seq-step-tag">Step 4</span>
                        <div class="seq-graphic" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <path d="M3 10h18M5 10v8M9.3 10v8M14.7 10v8M19 10v8M2 18h20M12 3l10 5H2l10-5z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="seq-body">
                        <h4>Banking Onboarding</h4>
                        <p>Complete multi-currency corporate banking application with a leading Mauritian bank.</p>
                    </div>
                </article>
            </div>
        </div>

        <!-- 2. Typical Engagement Steps (Tilted Squircle Milestone Rail) -->
        <div class="mb-3" data-aos="fade-up">
            <h3 class="h6 fw-bold text-dark mb-1">Typical Engagement Steps (timing varies)</h3>
            <p class="small text-secondary mb-4">
                The stages below are indicative only. Actual timing depends on complete documents, licensing, and independent bank due diligence.
            </p>
        </div>

        <div class="row g-3 g-lg-4 justify-content-center eng-rail">
            <div class="col-12 col-sm-6 col-lg" data-aos="fade-up" data-aos-delay="80">
                <article class="eng-card eng-1">
                    <div class="eng-badge-art" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                            <circle cx="11" cy="11" r="6"></circle>
                            <path d="m20 20-4.2-4.2"></path>
                        </svg>
                        <span class="eng-step-index">01</span>
                    </div>
                    <span class="eng-duration">1 Week</span>
                    <h4>Planning &amp; Due Diligence</h4>
                    <p>KYC checks, entity fit, and document review.</p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-lg" data-aos="fade-up" data-aos-delay="140">
                <article class="eng-card eng-2">
                    <div class="eng-badge-art" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <path d="M14 2v6h6M8 13h8M8 17h5"></path>
                        </svg>
                        <span class="eng-step-index">02</span>
                    </div>
                    <span class="eng-duration">2 Weeks</span>
                    <h4>CBRIS &amp; FSC Licensing</h4>
                    <p>Name clearance, filings, and FSC review.</p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-lg" data-aos="fade-up" data-aos-delay="200">
                <article class="eng-card eng-3">
                    <div class="eng-badge-art" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                            <path d="M3 10h18M6 10v8M12 10v8M18 10v8M2 18h20M12 3l10 5H2l10-5z"></path>
                        </svg>
                        <span class="eng-step-index">03</span>
                    </div>
                    <span class="eng-duration">4 Weeks</span>
                    <h4>Bank Account Approval</h4>
                    <p>Compliance vetting and account opening.</p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-lg" data-aos="fade-up" data-aos-delay="260">
                <article class="eng-card eng-4">
                    <div class="eng-badge-art" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M8.5 13.5 7 21l5-2.5L17 21l-1.5-7.5"></path>
                        </svg>
                        <span class="eng-step-index">04</span>
                    </div>
                    <span class="eng-duration">2 Weeks</span>
                    <h4>Tax Residency &amp; TRC</h4>
                    <p>MRA residency confirmation and dossier.</p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-lg" data-aos="fade-up" data-aos-delay="320">
                <article class="eng-card eng-5">
                    <div class="eng-badge-art" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="m8.5 12.5 2.5 2.5 4.5-5"></path>
                        </svg>
                        <span class="eng-step-index">05</span>
                    </div>
                    <span class="eng-duration">1 Week</span>
                    <h4>Engagement Completion</h4>
                    <p>Handover, calendar setup, and launch.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="mu-banking-sec py-5" id="mu-banking-sec" aria-labelledby="mu-banking-title">
    <style>
        .mu-banking-sec {
            --gold: #ab8139;
            --gold-deep: #7f5d22;
            --gold-soft: rgba(171, 129, 57, .12);
            --bg: #e1e1e1;
            --glass: rgba(255, 255, 255, .82);
            --glass-strong: rgba(255, 255, 255, .96);
            --ink: #1b1917;
            --muted: #57524b;
            --rule: rgba(27, 25, 23, .12);
            --edge: rgba(255, 255, 255, .88);

            position: relative;
            background:var(--bg);
            color: var(--ink);
            font-family: "Poppins", system-ui, -apple-system, sans-serif;
            overflow-x: clip;
        }

        .mu-banking-sec .bk-title {
            font-size: clamp(1.45rem, 2.7vw, 2.05rem);
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--ink);
        }

        /* Bank Selector Pills */
        .mu-banking-sec .bk-pills {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 0.75rem;
        }

        .mu-banking-sec .bk-pill {
            appearance: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            min-height: 54px;
            padding: 0.75rem 0.9rem;
            border-radius: 12px;
            border: 1px solid var(--rule);
            background: var(--glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: var(--ink);
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: inset 0 1px 0 var(--edge), 0 6px 16px rgba(27, 25, 23, .04);
            transition: transform .2s ease, border-color .2s ease, background-color .2s ease, box-shadow .2s ease;
        }

        .mu-banking-sec .bk-pill svg {
            width: 18px;
            height: 18px;
            color: var(--gold);
            flex: 0 0 auto;
        }

        .mu-banking-sec .bk-pill:hover {
            transform: translateY(-2px);
            background: var(--glass-strong);
            border-color: rgba(171, 129, 57, .55);
        }

        .mu-banking-sec .bk-pill[aria-pressed="true"] {
            background: var(--glass-strong);
            border-color: var(--gold);
            box-shadow: 0 0 0 2px rgba(171, 129, 57, .22), 0 10px 22px rgba(27, 25, 23, .08);
        }

        .mu-banking-sec .bk-pill:focus-visible {
            outline: 2px solid var(--gold);
            outline-offset: 2px;
        }

        /* Bank Note Strip */
        .mu-banking-sec .bk-note {
            border-radius: 12px;
            padding: 0.85rem 1.15rem;
            background: rgba(255, 255, 255, .68);
            border: 1px solid var(--rule);
            border-left: 3.5px solid var(--gold);
            font-size: 0.84rem;
            color: var(--muted);
        }

        .mu-banking-sec .bk-note strong {
            color: var(--ink);
        }

        /* Tax Metric Glass Cards */
        .mu-banking-sec .tax-card {
            position: relative;
            height: 100%;
            text-align: center;
            border-radius: 18px;
            padding: 1.65rem 1.25rem;
            background: var(--glass);
            backdrop-filter: blur(14px) saturate(135%);
            -webkit-backdrop-filter: blur(14px) saturate(135%);
            border: 1px solid var(--rule);
            box-shadow: inset 0 1px 0 var(--edge), 0 12px 28px rgba(27, 25, 23, .05);
            transition: transform .22s ease, border-color .22s ease, box-shadow .22s ease, background-color .22s ease;
        }

        .mu-banking-sec .tax-card:hover {
            transform: translateY(-4px);
            background: var(--glass-strong);
            border-color: rgba(171, 129, 57, .55);
            box-shadow: inset 0 1px 0 #ffffff, 0 18px 34px rgba(27, 25, 23, .09);
        }

        .mu-banking-sec .tax-val {
            font-size: clamp(2rem, 3.2vw, 2.55rem);
            font-weight: 700;
            line-height: 1.05;
            color: var(--ink);
            letter-spacing: -0.02em;
            margin-bottom: 0.55rem;
        }

        .mu-banking-sec .tax-val span {
            color: var(--gold-deep);
        }

        .mu-banking-sec .tax-label {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 0.55rem;
        }

        .mu-banking-sec .tax-copy {
            font-size: 0.8rem;
            line-height: 1.58;
            color: var(--muted);
            margin: 0;
        }

        @media (max-width: 1199.98px) {
            .mu-banking-sec .bk-pills {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .mu-banking-sec .bk-pills {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .mu-banking-sec .bk-pill,
            .mu-banking-sec .tax-card {
                transition: none !important;
            }
        }
    </style>

    <div class="container">
        <!-- Header -->
        <div class="d-flex align-items-start gap-3 mb-4" data-aos="fade-up">
            <div class="w-100 text-center">
                <h2 class="bk-title mb-1" id="mu-banking-title">Corporate Banking & Tax Considerations</h2>
                <p class="text-secondary small mb-0">
                    Multi-currency banking solutions and Mauritius tax framework details.
                </p>
            </div>
        </div>

        <!-- Recommended Banks -->
        <div class="mb-4" data-aos="fade-up" data-aos-delay="70">
            <div class="d-flex align-items-center gap-2 mb-2">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ab8139" stroke-width="2" aria-hidden="true">
                    <path d="M3 10h18M5 10v8M9.3 10v8M14.7 10v8M19 10v8M2 18h20M12 3l10 5H2l10-5z"></path>
                </svg>
                <h3 class="h6 fw-bold text-dark mb-0">Recommended Mauritius Corporate Banks</h3>
            </div>
            <p class="small text-secondary mb-3">
                Mauritius financial institutions offer multi-currency accounts (USD, EUR, GBP, MUR, ZAR) with global online banking capabilities:
            </p>

            <div class="bk-pills" role="group" aria-label="Select a Mauritius corporate bank">
                <button type="button" class="bk-pill" aria-pressed="false" data-bank="MCB Bank" data-note="Broadest domestic and cross-border footprint; strong fit for GBCs and multi-currency treasury.">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M3 10h18M6 10v8M12 10v8M18 10v8M2 18h20M12 3l10 5H2l10-5z"></path></svg>
                    <span>MCB Bank</span>
                </button>

                <button type="button" class="bk-pill" aria-pressed="false" data-bank="SBM Bank" data-note="Established corporate and commercial lender supporting domestic entities, funds, and trade finance.">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M3 10h18M6 10v8M12 10v8M18 10v8M2 18h20M12 3l10 5H2l10-5z"></path></svg>
                    <span>SBM Bank</span>
                </button>

                <button type="button" class="bk-pill" aria-pressed="true" data-bank="Absa Mauritius" data-note="Regional corporate banking connectivity across Southern and East Africa with structured KYC onboarding.">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><rect x="3" y="6" width="18" height="12" rx="2"></rect><circle cx="12" cy="12" r="2.5"></circle></svg>
                    <span>Absa Mauritius</span>
                </button>

                <button type="button" class="bk-pill" aria-pressed="false" data-bank="AfrAsia Bank" data-note="Private and international banking desk widely used for GBC, Authorised Company, and trust accounts.">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><ellipse cx="12" cy="6" rx="7" ry="3"></ellipse><path d="M5 6v6c0 1.66 3.13 3 7 3s7-1.34 7-3V6M5 12v6c0 1.66 3.13 3 7 3s7-1.34 7-3v-6"></path></svg>
                    <span>AfrAsia Bank</span>
                </button>

                <button type="button" class="bk-pill" aria-pressed="false" data-bank="Standard Bank" data-note="Cross-border institutional desk suited for Africa-linked holdings and structured lending.">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"></path></svg>
                    <span>Standard Bank</span>
                </button>

                <button type="button" class="bk-pill" aria-pressed="false" data-bank="HSBC Mauritius" data-note="Global trade corridors and treasury rails; typically favors well-documented institutional profiles.">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><rect x="3" y="6" width="18" height="12" rx="2"></rect><path d="M8 12h8M13 9l3 3-3 3"></path></svg>
                    <span>HSBC Mauritius</span>
                </button>
            </div>

            <div class="bk-note mt-3" id="mu-bank-note" role="status" aria-live="polite">
                <strong>Absa Mauritius:</strong> Regional corporate banking connectivity across Southern and East Africa with structured KYC onboarding.
            </div>
        </div>

        <!-- Tax Framework Grid -->
        <div class="row g-3 g-lg-4">
            <div class="col-12 col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="100">
                <article class="tax-card">
                    <div class="tax-val">15%<span>*</span></div>
                    <h3 class="tax-label">Corporate Tax Rate</h3>
                    <p class="tax-copy">
                        General rate is 15%; eligible income may qualify for partial exemption or another rate.
                    </p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="160">
                <article class="tax-card">
                    <div class="tax-val">0%</div>
                    <h3 class="tax-label">Withholding Tax</h3>
                    <p class="tax-copy">
                        Withholding treatment depends on payment type, recipient, and applicable rules or treaty.
                    </p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="220">
                <article class="tax-card">
                    <div class="tax-val">0%</div>
                    <h3 class="tax-label">Capital Gains Tax</h3>
                    <p class="tax-copy">
                        Mauritius generally does not impose capital gains tax; confirm treatment for your facts.
                    </p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="280">
                <article class="tax-card">
                    <div class="tax-val">15%</div>
                    <h3 class="tax-label">Value Added Tax (VAT)</h3>
                    <p class="tax-copy">
                        VAT registration and charging depend on supplies and statutory thresholds.
                    </p>
                </article>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const sec = document.getElementById("mu-banking-sec");
            if (!sec) return;

            const pills = Array.from(sec.querySelectorAll(".bk-pill"));
            const note = document.getElementById("mu-bank-note");

            pills.forEach((pill) => {
                pill.addEventListener("click", () => {
                    pills.forEach((p) => p.setAttribute("aria-pressed", String(p === pill)));
                    if (note) {
                        const bank = pill.dataset.bank || "";
                        const text = pill.dataset.note || "";
                        note.innerHTML = `<strong>${bank}:</strong> ${text}`;
                    }
                });
            });
        })();
    </script>
</section>

<!-- Required on page <head> if not already loaded:
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
-->
<section class="mu-permits-sec py-5" id="mu-permits-sec" aria-labelledby="mu-permits-title">
    <style>
        .mu-permits-sec {
            --gold: #ab8139;
            --gold-deep: #7f5d22;
            --gold-soft: rgba(171, 129, 57, .12);
            --surface: #ffffff;
            --glass: rgba(255, 255, 255, .84);
            --glass-strong: rgba(255, 255, 255, .98);
            --ink: #1b1917;
            --muted: #58534c;
            --rule: rgba(27, 25, 23, .12);
            --edge: rgba(255, 255, 255, .9);
            position: relative;
            color: var(--ink);
            font-family: "Poppins", system-ui, -apple-system, sans-serif;
            overflow-x: clip;
        }

        .mu-permits-sec .pm-title {
            font-size: clamp(1.45rem, 2.7vw, 2.08rem);
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--ink);
        }

        .mu-permits-sec .pm-card {
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
            border-radius: 18px;
            padding: 1.5rem 1.4rem;
            background: var(--glass);
            backdrop-filter: blur(14px) saturate(135%);
            -webkit-backdrop-filter: blur(14px) saturate(135%);
            border: 1px solid var(--rule);
            border-top: 3px solid var(--gold);
            transition: transform .24s ease, border-color .24s ease, box-shadow .24s ease, background-color .24s ease;
        }

        .mu-permits-sec .pm-card:hover {
            transform: translateY(-5px);
            background: var(--glass-strong);
            border-color: rgba(171, 129, 57, .6);
            box-shadow: inset 0 1px 0 #ffffff, 0 20px 38px rgba(27, 25, 23, .09);
        }

        .mu-permits-sec .pm-head {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.9rem;
        }

        .mu-permits-sec .pm-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--gold-soft);
            border: 1px solid rgba(171, 129, 57, .28);
            color: var(--gold-deep);
            flex: 0 0 auto;
            transition: transform .22s ease, background-color .22s ease;
        }

        .mu-permits-sec .pm-card:hover .pm-icon {
            transform: scale(1.06);
            background: rgba(171, 129, 57, .2);
        }

        .mu-permits-sec .pm-name {
            font-size: 1.04rem;
            font-weight: 700;
            color: var(--ink);
            margin: 0;
        }

        .mu-permits-sec .pm-copy {
            font-size: 0.86rem;
            line-height: 1.65;
            color: var(--muted);
            margin: 0;
        }

        .mu-permits-sec .pm-meta {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px dashed var(--rule);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            font-size: 0.74rem;
            font-weight: 600;
            color: var(--gold-deep);
        }

        @media (prefers-reduced-motion: reduce) {
            .mu-permits-sec .pm-card,
            .mu-permits-sec .pm-icon {
                transition: none !important;
            }
        }
    </style>

    <div class="container">
        <div class="d-flex align-items-start gap-3 mb-4" data-aos="fade-up">
            <div class="w-100 text-center">
                <h2 class="pm-title mb-1" id="mu-permits-title">Mauritius Visas & Occupation Permits</h2>
                <p class="text-secondary small mb-0">
                    Relocation and residency programs for foreign investors and professionals.
                </p>
            </div>
        </div>

        <div class="row g-3 g-lg-4">
            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="80">
                <article class="pm-card">
                    <div class="pm-head">
                        <div class="pm-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="7" width="20" height="14" rx="2"></rect>
                                <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                                <path d="M2 13h20"></path>
                            </svg>
                        </div>
                        <h3 class="pm-name">Investor Permit</h3>
                    </div>
                    <p class="pm-copy">
                        Eligibility, investment, business plan and renewal criteria apply. Current requirements should be checked against the EDB guidelines.
                    </p>
                    <div class="pm-meta">
                        <span>EDB Program</span>
                        <span>Residency Route</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="160">
                <article class="pm-card">
                    <div class="pm-head">
                        <div class="pm-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"></path>
                                <circle cx="18.5" cy="11.5" r="2"></circle>
                                <path d="M18.5 8.5v1M18.5 14v1M16 11.5h1M20 11.5h1"></path>
                            </svg>
                        </div>
                        <h3 class="pm-name">Self-Employed Permit</h3>
                    </div>
                    <p class="pm-copy">
                        Eligibility, investment, income and renewal criteria apply. Current requirements should be checked against the EDB guidelines.
                    </p>
                    <div class="pm-meta">
                        <span>EDB Program</span>
                        <span>Independent Practice</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="240">
                <article class="pm-card">
                    <div class="pm-head">
                        <div class="pm-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <circle cx="8" cy="12" r="2"></circle>
                                <path d="M13 10h6M13 14h4"></path>
                            </svg>
                        </div>
                        <h3 class="pm-name">Professional Permit</h3>
                    </div>
                    <p class="pm-copy">
                        Work permit for expatriate employees hired by Mauritius entities earning a basic monthly salary threshold.
                    </p>
                    <div class="pm-meta">
                        <span>Employer Sponsored</span>
                        <span>Salary Threshold</span>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<?php include ROOT_PATH . '/elements/footer.php'; ?>