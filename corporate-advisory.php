<?php 
require_once __DIR__ . '/config.php';
include ROOT_PATH . '/elements/header.php';

$imgDir = '/assets/images/corporate-advisory';
$img    = BASE_URL . BASE_FOLDER . $imgDir;
$obj    = BASE_URL . BASE_FOLDER . '/assets/images/objects';
$faqArt = BASE_URL . BASE_FOLDER . '/assets/images/faq-art.webp';

// Hero / CTA backgrounds: drop your own hero-bg.webp / cta-bg.webp into the folder above and they are used automatically.

$ctaFile = file_exists(ROOT_PATH . $imgDir . '/cta-bg.webp?v=' . FILE_VERSISON)
    ? 'cta-bg.webp?v=' . FILE_VERSISON
    : 'cta-bg.svg';
?>

<style>
    .gem-page {
        --gem-gold: #b38f51;
        --gem-gold-dark: #98733b;
        --gem-ink: #171717;
        --gem-body: #666970;
        --gem-muted: #858891;
        --gem-line: #e3e4e8;
        --gem-white: #ffffff;
        --gem-soft: #f1f2f6;
        --gem-radius: 12px;
        --gem-shadow: 0 10px 30px rgba(24, 28, 38, .055);
        color: var(--gem-ink);
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        line-height: 1.7;
        overflow: clip;
    }
    .gem-page *,
    .gem-page *::before,
    .gem-page *::after { box-sizing: border-box; }
    .gem-page img,
    .gem-page svg { max-width: 100%; }
    .gem-page section { position: relative; scroll-margin-top: 100px; }
    .gem-page .container { position: relative; z-index: 1; }
    .gem-page p { font-size: 15px; line-height: 1.85; margin: 0 0 1rem; }
    .gem-page h1,
    /* .gem-page h2, */
    .gem-page h3,
    .gem-page h4 
    { color: var(--gem-ink); font-family: 'Poppins', sans-serif; }
    .gem-page .ip-title {
        font-size: 2.6rem;
        font-weight: 500;
        color: var(--navy-dark);
        line-height: 1.2;
        letter-spacing: -0.5px;
    }
    .gem-page .ip-line {
        display: block;
        width: 48px;
        height: 2px;
        background: var(--gem-gold);
        margin: 20px 0 20px auto;
    }
    .gem-page .ip-line--grow { width: 48px; }
    .gem-page .ip-pill {
        display: inline-flex;
        align-items: center;
        border: 1px solid rgba(179,143,81,.28);
        border-radius: 30px;
        background: rgba(179,143,81,.08);
        color: var(--gem-gold-dark);
        padding: 7px 13px;
        font-size: 10px;
        font-weight: 600;
        line-height: 1.4;
        letter-spacing: 1.15px;
        text-transform: uppercase;
    }
    .gem-page .ip-sub {
        max-width: 700px;
        margin: 13px auto 0;
        color: var(--gem-body);
        font-size: 14px;
        line-height: 1.85;
    }
    .gem-page .gem-div-anim {
        height: 100%;
        border-radius: inherit;
        transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
    }
    .gem-page .ip-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 46px;
        padding: 12px 22px;
        border: 1px solid var(--gem-gold);
        border-radius: 4px;
        background: var(--gem-gold);
        color: #fff !important;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
        text-decoration: none;
        transition: background .25s ease, border-color .25s ease, transform .25s ease, box-shadow .25s ease;
    }
    .gem-page .ip-btn:hover,
    .gem-page .ip-btn:focus-visible {
        background: var(--gem-gold-dark);
        border-color: var(--gem-gold-dark);
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(125, 91, 39, .18);
    }
    .gem-page a:focus-visible,
    .gem-page button:focus-visible { outline: 2px solid var(--gem-gold); outline-offset: 3px; }

    /* ---------------------------------------------------------
    SECTION 01 — HERO
    Reference: restrained Poppins typography on soft grey.
    --------------------------------------------------------- */
    .gem-page .ip-hero {
        position: relative;
        display: flex;
        align-items: center;
        height: clamp(430px, 75vw, 590px);
        padding: clamp(58px, 5vw, 78px) 0;
        overflow: hidden;
        isolation: isolate;
        background: #fff;
    }
    .gem-page .ip-hero::before,
    .gem-page .ip-hero::after { content: none; }
    .gem-page .gem-hero-background {
        position: absolute;
        inset: 0;
        z-index: -1;
        overflow: hidden;
        pointer-events: none;
    }
    .gem-page .gem-hero-background img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center center;
    }
    .gem-page .ip-hero__content { width: 100%; padding-top: 0; padding-bottom: 0; position: relative; z-index: 2; }
    .gem-page .ip-hero .row { align-items: center; }
    .gem-page .ip-hero .col-lg-6 { width: 58.333333%; }
    .gem-page .ip-hero .ip-eyebrow {
        margin: 0;
        color: #6e7078;
        font-size: 13px;
        font-weight: 500;
        letter-spacing: 5px;
        line-height: 1.6;
        text-transform: uppercase;
    }
    .gem-page .ip-hero .ip-line { margin: 24px 0 25px !important; }
    .gem-page .ip-hero h1 {
        max-width: 690px;
        margin: 0 0 18px;
        color: #171717;
        font-size: clamp(36px, 4vw, 49px);
        font-weight: 500;
        line-height: 1.16;
        letter-spacing: -.9px;
    }
    .gem-page .ip-hero h1 .ip-gold { color: var(--gem-gold); font-weight: 600; }
    .gem-page .ip-hero p {
        max-width: 590px;
        margin: 0 0 24px;
        color: #777b84;
        font-size: 15px;
        font-weight: 400;
        line-height: 1.8;
    }

    /* ---------------------------------------------------------
    SECTION 02 — INTRODUCTION
    --------------------------------------------------------- */
    .gem-page .ip-about {
        padding: 76px 0;
        background: #fff;
    }
    .gem-page .ip-about .row { align-items: center; }
    /* .gem-page .ip-about .ip-title { max-width: 570px; } */
    .gem-page .ip-about p {
        /* max-width: 590px; */
        margin: 0;
        color: #666970;
        font-size: 15px;
        line-height: 1.95;
    }
    .gem-page .gem-illustration {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 330px;
        padding: 8px;
    }
    .gem-page .gem-illustration--overview {
        min-height: 0;
        padding: 0;
    }
    .gem-page .gem-overview-motion {
        position: relative;
        display: block;
        width: 100%;
        max-width: 720px;
        aspect-ratio: 1579 / 1011;
        min-height: 0;
        margin-inline: auto;
        overflow: visible;
        isolation: isolate;
    }
    .gem-page .gem-overview-image,
    .gem-page .gem-overview-reveal,
    .gem-page .gem-overview-reveal img {
        position: absolute;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
        max-width: none;
        object-fit: contain;
        object-position: center;
    }
    .gem-page .gem-overview-image--base {
        z-index: 0;
        opacity: 0.1;
        transition: opacity .30s ease;
    }
    /* If AOS is unavailable or disabled, keep the complete infographic visible. */
    .gem-page .gem-div-anim:not(.aos-animate) .gem-overview-image--base { opacity: 1; }
    .gem-page .gem-overview-reveal {
        z-index: 1;
        overflow: hidden;
        pointer-events: none;
        clip-path: circle(0 at var(--reveal-x) var(--reveal-y));
        -webkit-clip-path: circle(0 at var(--reveal-x) var(--reveal-y));
    }
    .gem-page .gem-overview-reveal img { opacity: 1; }
    .gem-page .gem-div-anim.aos-animate .gem-overview-reveal {
        animation: gemOverviewNodeReveal 900ms cubic-bezier(.2,.75,.25,1) var(--reveal-delay) both;
    }
    .gem-page .gem-overview-reveal--company { --reveal-x: 29%; --reveal-y: 21%; --reveal-radius: 32%; --reveal-delay: 300ms; }
    .gem-page .gem-overview-reveal--fund { --reveal-x: 60%; --reveal-y: 21%; --reveal-radius: 18%; --reveal-delay: 500ms; }
    .gem-page .gem-overview-reveal--private { --reveal-x: 29%; --reveal-y: 65%; --reveal-radius: 28%; --reveal-delay: 700ms; }
    .gem-page .gem-overview-reveal--hub { --reveal-x: 49%; --reveal-y: 48%; --reveal-radius: 25%; --reveal-delay: 900ms; }
    .gem-page .gem-overview-reveal--advisory { --reveal-x: 81%; --reveal-y: 46%; --reveal-radius: 34%; --reveal-delay: 1100ms; }
    .gem-page .gem-overview-reveal--compliance { --reveal-x: 66%; --reveal-y: 71%; --reveal-radius: 24%; --reveal-delay: 1300ms; }
    .gem-page .gem-overview-reveal--left-icon { --reveal-x: 11%; --reveal-y: 53%; --reveal-radius: 13%; --reveal-delay: 1500ms; }
    .gem-page .gem-overview-reveal--right-icon { --reveal-x: 90%; --reveal-y: 64%; --reveal-radius: 12%; --reveal-delay: 1700ms; }
    .gem-page .gem-overview-reveal--gavel { --reveal-x: 50%; --reveal-y: 80%; --reveal-radius: 14%; --reveal-delay: 1900ms; }
    @keyframes gemOverviewNodeReveal {
        from { clip-path: circle(0 at var(--reveal-x) var(--reveal-y)); -webkit-clip-path: circle(0 at var(--reveal-x) var(--reveal-y)); }
        to { clip-path: circle(var(--reveal-radius) at var(--reveal-x) var(--reveal-y)); -webkit-clip-path: circle(var(--reveal-radius) at var(--reveal-x) var(--reveal-y)); }
    }
    .gem-page .ip-about__img { display: block; width: 100%; height: auto; object-fit: contain; }

    /* ---------------------------------------------------------
    SECTION 03 — CORE SERVICES
    --------------------------------------------------------- */
    .gem-page .ip-suite {
        padding: 78px 0 82px;
        background: #f1f2f6;
    }
    .gem-page .ip-suite__head { max-width: 760px; margin: 0 auto 42px; text-align: center; }
    .gem-page .ip-suite__head .ip-title { margin-top: 15px; }
    .gem-page .ip-suite .row.g-4 {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 20px;
        margin: 0;
    }
    .gem-page .ip-suite .row.g-4 > [class*="col-"] {
        width: auto;
        max-width: none;
        min-width: 0;
        padding: 0;
        grid-column: span 4;
    }
    .gem-page .ip-suite .row.g-4 > [class*="col-"]:nth-child(1) { grid-column: span 6; }
    .gem-page .ip-suite .row.g-4 > [class*="col-"]:nth-child(2),
    .gem-page .ip-suite .row.g-4 > [class*="col-"]:nth-child(3) { grid-column: span 3; }
    .gem-page .ip-card {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 265px;
        padding: 25px 23px;
        overflow: hidden;
        border: 1px solid #e4e5e9;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(24,28,38,.025);
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    }
    .gem-page .ip-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--gem-gold);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .3s ease;
    }
    .gem-page .ip-card:hover { transform: translateY(-5px); border-color: rgba(179,143,81,.55); box-shadow: 0 14px 30px rgba(24,28,38,.075); }
    .gem-page .ip-card:hover::before { transform: scaleX(1); }
    .gem-page .ip-card__head { display: flex; align-items: flex-start; justify-content: space-between; gap: 15px; }
    .gem-page .ip-card__title { margin: 0; color: #202126; font-size: 17px; font-weight: 600; line-height: 1.45; letter-spacing: -.25px; }
    .gem-page .ip-card__icon { flex: 0 0 46px; width: 46px; height: 46px; object-fit: contain; }
    /* .gem-page .ip-card__divider { display: block; width: 38px; height: 2px; margin: 20px 0 15px; background: var(--gem-gold); } */
    .gem-page .ip-card__desc { margin: 0 0 15px; color: #747780; font-size: 13px; line-height: 1.8; }
    .gem-page .ip-card__list { color: #5f626a; font-size: 12px; line-height: 1.8; }
    /* list-style: none; margin: auto 0 0; padding: 13px 0 0; border-top: 1px solid #ececf0; */
    .gem-page .ip-card__list li { position: relative; padding-left: 17px; margin: 4px 0; }
    .gem-page .ip-card__list li::before { content: "✓"; position: absolute; left: 0; color: var(--gem-gold); font-weight: 600; }

    /* ---------------------------------------------------------
    SECTION 04 — CAPABILITIES
    --------------------------------------------------------- */
    .gem-page .gem-solutions-section { padding: 78px 0; background: #fff; }
    .gem-page .section-header { margin: 0 auto 40px; text-align: center; }
    .gem-page .section-header .ip-title { margin-top: 14px; }
    .gem-page .solutions-grid { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 20px; }
    .gem-page .solution-card {
        height: 100%;
        padding: 27px 25px;
        border: 1px solid #e5e5e9;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(24,28,38,.035);
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    }
    .gem-page .solution-card:hover { transform: translateY(-5px); border-color: rgba(179,143,81,.55); box-shadow: 0 14px 30px rgba(24,28,38,.075); }
    .gem-page .icon-wrapper { display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; margin-bottom: 20px; border: 1px solid rgba(179,143,81,.3); border-radius: 8px; background: #f8f5ef; color: var(--gem-gold-dark); }
    .gem-page .solution-card h3 { margin: 0 0 11px; font-size: 17px; font-weight: 600; line-height: 1.45; }
    .gem-page .solution-card p { margin: 0 0 18px; color: #747780; font-size: 13px; line-height: 1.8; }
    .gem-page .feature-list { list-style: none; margin: 0; padding: 14px 0 0; border-top: 1px solid #ececf0; }
    .gem-page .feature-list li { position: relative; margin: 5px 0; padding-left: 17px; color: #5f626a; font-size: 12px; line-height: 1.75; }
    .gem-page .feature-list li::before { content: "✓"; position: absolute; left: 0; color: var(--gem-gold); font-weight: 600; }

    /* ---------------------------------------------------------
    SECTION 05 — FOUR-STEP PROCESS
    --------------------------------------------------------- */
    .gem-page .gem-process-section { padding: 78px 0; background: #f1f2f6; }
    .gem-page .process-steps { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 16px; }
    .gem-page .step-item {
        position: relative;
        height: 100%;
        min-height: 220px;
        padding: 25px 22px;
        border: 1px solid #e1e2e7;
        border-radius: 9px;
        background: #fff;
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    }
    .gem-page .step-item:hover { transform: translateY(-4px); border-color: rgba(179,143,81,.55); box-shadow: 0 12px 26px rgba(24,28,38,.06); }
    .gem-page .step-number { margin-bottom: 17px; color: var(--gem-gold); font-size: 32px; font-weight: 500; line-height: 1; letter-spacing: -1px; }
    .gem-page .step-item h3 { margin: 0 0 10px; font-size: 16px; font-weight: 600; line-height: 1.45; }
    .gem-page .step-item p { margin: 0; color: #747780; font-size: 13px; line-height: 1.8; }

    /* ---------------------------------------------------------
    SECTION 06 — GLOBAL REACH
    --------------------------------------------------------- */
    .gem-page .gem-reach-section { padding: 78px 0; background: #fff; }
    .gem-page .reach-grid { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 20px; }
    .gem-page .reach-card {
        height: 100%;
        padding: 28px 25px;
        border: 1px solid #e5e5e9;
        border-radius: 9px;
        background: #fff;
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    }
    .gem-page .reach-card:hover { transform: translateY(-5px); border-color: rgba(179,143,81,.55); box-shadow: 0 14px 30px rgba(24,28,38,.07); }
    .gem-page .reach-region { display: inline-flex; margin-bottom: 13px; padding: 6px 11px; border: 1px solid rgba(179,143,81,.25); border-radius: 30px; background: #f8f5ef; color: var(--gem-gold-dark); font-size: 10px; font-weight: 600; letter-spacing: 1px; }
    .gem-page .reach-card h3 { margin: 0 0 12px; font-size: 18px; font-weight: 600; line-height: 1.45; }
    .gem-page .reach-card p { margin: 0 0 18px; color: #747780; font-size: 13px; line-height: 1.8; }
    .gem-page .reach-list { list-style: none; margin: 0; padding: 14px 0 0; border-top: 1px solid #ececf0; }
    .gem-page .reach-list li { position: relative; margin: 6px 0; padding-left: 17px; color: #5f626a; font-size: 12px; line-height: 1.75; }
    .gem-page .reach-list li::before { content: "•"; position: absolute; left: 3px; color: var(--gem-gold); font-size: 17px; line-height: 1.2; }

    /* ---------------------------------------------------------
    SECTION 07 — FAQ
    --------------------------------------------------------- */
    .gem-page .ip-faq { display: block !important; padding: 78px 0; background: #f1f2f6; }
    .gem-page .ip-faq__art { display: block; width: 100%; max-width: 420px; height: auto; margin: 0 auto 22px; }
    .gem-page .ip-faq__tag { display: flex; align-items: center; gap: 10px; margin: 0 0 17px; }
    .gem-page .ip-faq h2 { margin: 0 0 12px; font-size: clamp(28px, 3vw, 36px); font-weight: 600; line-height: 1.25; letter-spacing: -.7px; }
    .gem-page .ip-faq__lead { max-width: 430px; margin: 0; color: #747780; font-size: 14px; line-height: 1.85; }
    .gem-page .ip-acc { display: grid; gap: 11px; }
    .gem-page .ip-acc-item { overflow: hidden; border: 1px solid #e1e2e7; border-radius: 8px; background: #fff; transition: border-color .25s ease, box-shadow .25s ease; }
    .gem-page .ip-acc-item.is-open { border-color: rgba(179,143,81,.55); box-shadow: 0 7px 18px rgba(24,28,38,.045); }
    .gem-page .ip-acc-btn { display: flex; align-items: center; justify-content: space-between; gap: 18px; width: 100%; padding: 17px 19px; border: 0; background: transparent; color: #25262b; text-align: left; font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 600; line-height: 1.6; cursor: pointer; }
    .gem-page .ip-acc-icon { position: relative; flex: 0 0 23px; width: 23px; height: 23px; border: 1px solid #e3d8c3; border-radius: 50%; }
    .gem-page .ip-acc-icon::before,
    .gem-page .ip-acc-icon::after { content: ""; position: absolute; top: 10px; left: 6px; width: 9px; height: 1.5px; background: var(--gem-gold-dark); transition: transform .2s ease; }
    .gem-page .ip-acc-icon::after { transform: rotate(90deg); }
    .gem-page .ip-acc-item.is-open .ip-acc-icon::after { transform: rotate(0); }
    .gem-page .ip-acc-panel { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .3s ease; }
    .gem-page .ip-acc-item.is-open .ip-acc-panel { grid-template-rows: 1fr; }
    .gem-page .ip-acc-panel > div { overflow: hidden; }
    .gem-page .ip-acc-panel p { margin: 0; padding: 0 19px 18px; color: #747780; font-size: 12px; line-height: 1.85; }

    /* ---------------------------------------------------------
    SECTION 08 — FINAL CONTACT CTA
    --------------------------------------------------------- */
    .gem-page #contact.ip-about { padding: 76px 0; background: #fff; }
    .gem-page #contact .ip-title { max-width: 570px; }
    .gem-page #contact p { max-width: 560px; }
    .gem-page #contact .mt-4.w-100.text-center { text-align: left !important; }
    .gem-page #contact .ip-btn { margin-top: 7px !important; }

    /* ---------------------------------------------------------
    RESPONSIVE — LARGE TABLET / SMALL LAPTOP
    --------------------------------------------------------- */
    @media (max-width: 1199.98px) {
        .gem-page .ip-hero { min-height: 470px; }
        .gem-page .gem-hero-background img { object-position: center center; }
        .gem-page .ip-suite .row.g-4 > [class*="col-"]:nth-child(1) { grid-column: span 6; }
        .gem-page .ip-suite .row.g-4 > [class*="col-"]:nth-child(2),
        .gem-page .ip-suite .row.g-4 > [class*="col-"]:nth-child(3) { grid-column: span 6; }
    }
    @media (max-width: 991.98px) {
        .gem-page .ip-hero { min-height: 440px; padding: 58px 0; }
        .gem-page .ip-hero .col-lg-6 { width: 66.666667%; }
        .gem-page .gem-hero-background img { object-position: 58% center; }
        .gem-page .solutions-grid,
        .gem-page .reach-grid { grid-template-columns: repeat(2, minmax(0,1fr)); }
        .gem-page .process-steps { grid-template-columns: repeat(2, minmax(0,1fr)); }
        .gem-page .ip-suite .row.g-4 > [class*="col-"] { grid-column: span 6 !important; }
        .gem-page .ip-about,
        .gem-page .ip-suite,
        .gem-page .gem-solutions-section,
        .gem-page .gem-process-section,
        .gem-page .gem-reach-section,
        .gem-page .ip-faq { padding-top: 62px; padding-bottom: 62px; }
    }
    @media (max-width: 767.98px) {
        .gem-page { font-size: 14px; }
        .gem-page .ip-hero { min-height: 0; padding: 62px 0 58px; }
        .gem-page .ip-hero .col-lg-6 { width: 100%; }
        .gem-page .ip-hero .ip-eyebrow { font-size: 10px; letter-spacing: 3.5px; }
        .gem-page .ip-hero .ip-line { margin: 18px 0 20px !important; }
        .gem-page .ip-hero h1 { max-width: 560px; font-size: clamp(32px, 8vw, 42px); line-height: 1.18; letter-spacing: -.65px; }
        .gem-page .ip-hero p { max-width: 540px; font-size: 14px; line-height: 1.8; }
        .gem-page .gem-hero-background {
            inset: auto 0 0 auto;
            width: 100%;
            height: 48%;
            opacity: .42;
            -webkit-mask-image: linear-gradient(to bottom, transparent 0%, #000 35%);
            mask-image: linear-gradient(to bottom, transparent 0%, #000 35%);
        }
        .gem-page .gem-hero-background img {
            object-fit: cover;
            object-position: 72% center;
        }
        .gem-page .ip-about,
        .gem-page .ip-suite,
        .gem-page .gem-solutions-section,
        .gem-page .gem-process-section,
        .gem-page .gem-reach-section,
        .gem-page .ip-faq,
        .gem-page #contact.ip-about { padding: 54px 0; }
        .gem-page .ip-title { 
            font-size: 2.6rem;
            font-weight: 500;
            color: var(--navy-dark);
            line-height: 1.2;
            letter-spacing: -0.5px;
        }
        /* .gem-page .ip-line { margin: 20px 0 20px auto; } */
        .gem-page .ip-about .row { row-gap: 28px; }
        .gem-page .gem-illustration { min-height: 0; padding: 0; }
        .gem-page .gem-overview-motion { width: 100%; max-width: 620px; }
        .gem-page .ip-suite__head { margin-bottom: 28px; }
        .gem-page .ip-suite .row.g-4 { grid-template-columns: repeat(2, minmax(0,1fr)); gap: 13px; }
        .gem-page .ip-suite .row.g-4 > [class*="col-"] { grid-column: auto !important; }
        .gem-page .ip-card { min-height: 0; padding: 18px 16px; }
        .gem-page .ip-card__title { font-size: 14px; }
        .gem-page .ip-card__icon { flex-basis: 36px; width: 36px; height: 36px; }
        .gem-page .ip-card__desc { font-size: 12px; }
        .gem-page .ip-card__list { font-size: 11px; }
        .gem-page .solutions-grid,
        .gem-page .reach-grid { grid-template-columns: repeat(2, minmax(0,1fr)); gap: 13px; }
        .gem-page .solution-card,
        .gem-page .reach-card { padding: 20px 17px; }
        .gem-page .solution-card h3,
        .gem-page .reach-card h3 { font-size: 15px; }
        .gem-page .solution-card p,
        .gem-page .reach-card p { font-size: 12px; }
        .gem-page .process-steps { grid-template-columns: repeat(2, minmax(0,1fr)); gap: 13px; }
        .gem-page .step-item { min-height: 0; padding: 20px 17px; }
        .gem-page .step-number { font-size: 27px; }
        .gem-page .step-item h3 { font-size: 14px; }
        .gem-page .step-item p { font-size: 12px; }
        .gem-page .ip-faq .row { row-gap: 28px; }
        .gem-page .ip-faq h2 { font-size: 29px; }
        .gem-page .ip-acc-btn { padding: 14px; font-size: 12px; }
        .gem-page .ip-acc-panel p { padding: 0 14px 15px; font-size: 11px; }
    }
    @media (max-width: 479.98px) {
        .gem-page .ip-hero { padding: 50px 0 48px; }
        .gem-page .gem-hero-background { height: 42%; opacity: .32; }
        .gem-page .gem-hero-background img { object-position: 75% center; }
        .gem-page .ip-hero h1 { font-size: 32px; }
        .gem-page .ip-hero p { font-size: 13px; }
        .gem-page .ip-suite .row.g-4,
        .gem-page .solutions-grid,
        .gem-page .reach-grid,
        .gem-page .process-steps { grid-template-columns: 1fr; }
        .gem-page .ip-card { padding: 20px; }
        .gem-page .ip-card__title { font-size: 16px; }
        .gem-page .solution-card,
        .gem-page .reach-card { padding: 22px 20px; }
        .gem-page .step-item { padding: 22px 20px; }
        .gem-page .ip-faq h2 { font-size: 26px; }
    }
    @media (max-width: 575.98px) {
        .gem-page .gem-illustration--overview { width: 100%; margin-inline: auto; }
        .gem-page .gem-overview-motion { max-width: 100%; }
    }
    /* Respect accessibility settings and avoid forced motion. */
    @media (prefers-reduced-motion: reduce) {
        .gem-page *,
        .gem-page *::before,
        .gem-page *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; }
        .gem-page .gem-overview-image--base { opacity: 1; }
        .gem-page .gem-overview-reveal { display: none; }
    }

    /* ---------------------------------------------------------
    FINAL HERO REFINEMENT — MATCH THE APPROVED REFERENCE
    All rules are scoped to this page's hero only.
    --------------------------------------------------------- */
    .gem-page .ip-hero {
        min-height: clamp(360px, 34.5vw, 560px);
        padding: clamp(42px, 4.8vw, 76px) 0;
        background: #f1f2f6;
    }
    .gem-page .ip-hero .gem-hero-background {
        inset: 0;
        background: #f1f2f6;
    }
    .gem-page .ip-hero .gem-hero-background img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center center;
        mix-blend-mode: multiply;
    }
    .gem-page .ip-hero__content.container {
        width: 100%;
        max-width: none;
        padding-left: clamp(28px, 10.8vw, 170px);
        padding-right: clamp(24px, 5vw, 80px);
    }
    .gem-page .ip-hero .row {
        width: 100%;
        margin-left: 0;
        margin-right: 0;
    }
    .gem-page .ip-hero .col-lg-6 {
        width: 58.333333%;
        padding-left: 0;
    }
    .gem-page .ip-hero .gem-div-anim {
        max-width: 620px;
    }
    .gem-page .ip-hero h1 {
        max-width: 620px;
        margin: 0 0 16px;
        font-size: clamp(36px, 3.95vw, 49px);
        line-height: 1.16;
        letter-spacing: -0.8px;
        font-weight: 500;
    }
    .gem-page .ip-hero h1 .ip-gold {
        font-weight: 600;
    }
    .gem-page .ip-hero p {
        max-width: 540px;
        margin: 0 0 25px;
        font-size: clamp(14px, 1.18vw, 15px);
        line-height: 1.72;
    }
    .gem-page .ip-hero .ip-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 11px 17px;
        white-space: normal;
    }

    /* Laptop and tablet: retain the text/globe balance without clipping. */
    @media (max-width: 1199.98px) {
        .gem-page .ip-hero {
            min-height: clamp(390px, 42vw, 500px);
        }
        .gem-page .ip-hero__content.container {
            padding-left: clamp(36px, 7vw, 90px);
            padding-right: 32px;
        }
        .gem-page .ip-hero .col-lg-6 {
            width: 62%;
        }
        .gem-page .ip-hero .gem-hero-background img {
            object-position: 56% center;
        }
    }
    @media (max-width: 767.98px) {
        .gem-page .ip-hero {
            min-height: 0;
            padding: 68px 0 76px;
            align-items: center;
        }
        .gem-page .ip-hero .gem-hero-background img {
            object-position: 69% center;
            opacity: .52;
        }
        .gem-page .ip-hero .gem-hero-background::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(241,242,246,.98) 0%,
                rgba(241,242,246,.93) 48%,
                rgba(241,242,246,.62) 100%
            );
        }
        .gem-page .ip-hero__content.container {
            padding-left: 26px;
            padding-right: 26px;
        }
        .gem-page .ip-hero .col-lg-6 {
            width: 100%;
            max-width: 590px;
        }
        .gem-page .ip-hero h1 {
            max-width: 520px;
            margin-bottom: 16px;
            font-size: clamp(34px, 8.2vw, 43px);
            line-height: 1.14;
            letter-spacing: -.65px;
        }
        .gem-page .ip-hero p {
            max-width: 490px;
            margin-bottom: 22px;
            font-size: 14px;
            line-height: 1.75;
        }
    }
    @media (max-width: 420px) {
        .gem-page .ip-hero {
            padding-top: 58px;
            padding-bottom: 64px;
        }
        .gem-page .ip-hero__content.container {
            padding-left: 21px;
            padding-right: 21px;
        }
        .gem-page .ip-hero h1 {
            font-size: 32px;
            line-height: 1.17;
        }
        .gem-page .ip-hero p {
            font-size: 13.5px;
        }
    }

</style>

<main class="gem-page">

    <!-- 1. HERO (Section AOS: fade-down) -->
    <header class="ip-hero" data-aos="fade-down" data-aos-duration="700">
        <div class="gem-hero-background" aria-hidden="true">
            <img
                src="<?= $img ?>/Your-Global-Presence-Our-Expertise.png"
                alt=""
                fetchpriority="high"
                decoding="async"
            >
        </div>
        <div class="container ip-hero__content">
            <div class="row">
                <div class="col-lg-6 col-md-8">
                    <div class="gem-div-anim" data-aos="fade-right" data-aos-delay="0">
                        <h1>Your Global Presence,<br><span class="ip-gold">Our Expertise.</span></h1>
                        <p>Centralize governance, accelerate cross-border expansionand maintain strict jurisdictional compliance across your international corporate structures.</p>
                        <a href="#contact" class="ip-btn">Consult an Entity Expert</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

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
                font-size: 1.15rem;
                font-weight: 400;
                line-height: 1.5;
                letter-spacing: 0.4px;
                color: #ffffff;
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
                Sound corporate decisions rely on clear structures, informed governanceand well-coordinated professional support. Devotion Global CSP helps businesses navigate corporate administration across jurisdictions, keeping key records, responsibilitiesand requirements organized.
            </p>
        </div>
    </section>

    <!-- 2. WHAT IS GLOBAL ENTITY MANAGEMENT (Section AOS: zoom-in) -->
    <section class="ip-about position-relative" data-aos="fade-up" data-aos-duration="700">
        <canvas class="constellation-right-top"></canvas>
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="gem-div-anim" data-aos="zoom-in" data-aos-delay="80">
                        <div class="gem-illustration gem-illustration--overview gem-overview-motion" role="img" aria-label="Global entity management infographic connecting company formation, fund services, private wealth, corporate advisory and regulatory compliance across a world map">
                            <!-- Faint base keeps the world map visible while each infographic node reveals. -->
                            <img
                                src="<?= $img ?>/entity-overview.webp"
                                alt=""
                                class="gem-overview-image gem-overview-image--base"
                                width="1579"
                                height="1011"
                                loading="lazy"
                                decoding="async"
                                aria-hidden="true"
                            >
                            <span class="gem-overview-reveal gem-overview-reveal--company" aria-hidden="true">
                                <img src="<?= $img ?>/entity-overview.webp" alt="" width="1579" height="1011" loading="lazy" decoding="async">
                            </span>
                            <span class="gem-overview-reveal gem-overview-reveal--fund" aria-hidden="true">
                                <img src="<?= $img ?>/entity-overview.webp" alt="" width="1579" height="1011" loading="lazy" decoding="async">
                            </span>
                            <span class="gem-overview-reveal gem-overview-reveal--private" aria-hidden="true">
                                <img src="<?= $img ?>/entity-overview.webp" alt="" width="1579" height="1011" loading="lazy" decoding="async">
                            </span>
                            <span class="gem-overview-reveal gem-overview-reveal--hub" aria-hidden="true">
                                <img src="<?= $img ?>/entity-overview.webp" alt="" width="1579" height="1011" loading="lazy" decoding="async">
                            </span>
                            <span class="gem-overview-reveal gem-overview-reveal--advisory" aria-hidden="true">
                                <img src="<?= $img ?>/entity-overview.webp" alt="" width="1579" height="1011" loading="lazy" decoding="async">
                            </span>
                            <span class="gem-overview-reveal gem-overview-reveal--compliance" aria-hidden="true">
                                <img src="<?= $img ?>/entity-overview.webp" alt="" width="1579" height="1011" loading="lazy" decoding="async">
                            </span>
                            <span class="gem-overview-reveal gem-overview-reveal--left-icon" aria-hidden="true">
                                <img src="<?= $img ?>/entity-overview.webp" alt="" width="1579" height="1011" loading="lazy" decoding="async">
                            </span>
                            <span class="gem-overview-reveal gem-overview-reveal--right-icon" aria-hidden="true">
                                <img src="<?= $img ?>/entity-overview.webp" alt="" width="1579" height="1011" loading="lazy" decoding="async">
                            </span>
                            <span class="gem-overview-reveal gem-overview-reveal--gavel" aria-hidden="true">
                                <img src="<?= $img ?>/entity-overview.webp" alt="" width="1579" height="1011" loading="lazy" decoding="async">
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 text-end">
                    <div class="gem-div-anim" data-aos="fade-left" data-aos-delay="160">
                        <h2 class="ip-title">What Are Corporate Advisory Services?</h2>
                        <span class="ip-line"></span>
                        <p>
                          Corporate advisory services help businesses manage the structures, governance processesand administrative requirements that support effective operations and growth. Devotion Global CSP provides corporate administration and coordination, working alongside your appointed legal, taxand financial advisers to help keep your entities organized and informed.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. CORE SERVICES -->
    <section class="ip-suite position-relative" id="services" data-aos="fade-up" data-aos-duration="700">
      <style>
          #services.ip-suite {
              --gem-gold: #b38f51;
              --gem-ink: #202124;
              --gem-muted: #686b72;
              --gem-line: #e4e5e9;
              position: relative;
              isolation: isolate;
              overflow: hidden;
              padding: clamp(64px, 7vw, 104px) 0;
              background: #f1f2f6;
          }

          #services.ip-suite .ip-constellation {
              position: absolute;
              inset: 0;
              z-index: -1;
              width: 100%;
              height: 100%;
              pointer-events: none;
              opacity: .16;
          }

          #services.ip-suite .ip-suite__head {
              max-width: 760px;
              margin: 0 auto clamp(34px, 4vw, 54px);
          }

          #services.ip-suite .ip-pill {
              display: inline-flex;
              align-items: center;
              justify-content: center;
              margin-bottom: 15px;
              padding: 7px 14px;
              border: 1px solid rgba(179, 143, 81, .35);
              border-radius: 30px;
              background: rgba(255, 255, 255, .72);
              color: var(--gem-gold);
              font-size: 11px;
              font-weight: 600;
              letter-spacing: 1.5px;
              line-height: 1.4;
              text-transform: uppercase;
          }

          #services.ip-suite .ip-suite__head .ip-title {
              margin: 0 0 14px;
              color: var(--gem-ink);
              font-family: inherit;
              font-size: clamp(28px, 3vw, 40px);
              font-weight: 600;
              letter-spacing: -.7px;
              line-height: 1.2;
          }

          #services.ip-suite .ip-suite__head .ip-sub {
              max-width: 680px;
              margin: 0 auto;
              color: var(--gem-muted);
              font-size: 15px;
              font-weight: 400;
              line-height: 1.8;
          }

          /* Deliberate editorial grid: boxed cards, one tall centre card. */
          #services.ip-suite .ip-services-grid {
              display: grid;
              grid-template-columns: minmax(0, 1fr) minmax(0, 1.08fr) minmax(0, 1fr);
              grid-template-areas:
                  "company registered secretary"
                  "annual expansion governance"
                  "records expansion licensing";
              grid-template-rows: repeat(3, minmax(205px, auto));
              gap: 20px;
              align-items: stretch;
          }

          #services.ip-suite .ip-service-item { min-width: 0; min-height: 0; }
          #services.ip-suite .ip-service-item--company { grid-area: company; }
          #services.ip-suite .ip-service-item--expansion { grid-area: expansion; }
          #services.ip-suite .ip-service-item--registered { grid-area: registered; }
          #services.ip-suite .ip-service-item--secretary { grid-area: secretary; }
          #services.ip-suite .ip-service-item--annual { grid-area: annual; }
          #services.ip-suite .ip-service-item--governance { grid-area: governance; }
          #services.ip-suite .ip-service-item--records { grid-area: records; }
          #services.ip-suite .ip-service-item--licensing { grid-area: licensing; }

          #services.ip-suite .ip-card {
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

          #services.ip-suite .ip-card::before {
              position: absolute;
              top: 0;
              left: 0;
              width: 0;
              height: 3px;
              background: var(--gem-gold);
              content: "";
              transition: width .3s ease;
          }

          #services.ip-suite .ip-card:hover {
              transform: translateY(-6px);
              border-color: rgba(179, 143, 81, .42);
              box-shadow: 0 17px 38px rgba(28, 31, 38, .10);
          }
          #services.ip-suite .ip-card:hover::before { width: 100%; }

          #services.ip-suite .ip-card__head {
              display: flex;
              min-height: 57px;
              align-items: flex-start;
              justify-content: space-between;
              gap: 12px;
          }

          #services.ip-suite .ip-card__title {
              margin: 0;
              color: var(--gem-ink);
              font-family: inherit;
              font-size: clamp(16px, 1.25vw, 19px);
              font-weight: 600;
              letter-spacing: -.2px;
              line-height: 1.4;
          }

          #services.ip-suite .ip-card__icon {
              display: block;
              width: 45px;
              height: 45px;
              flex: 0 0 45px;
              object-fit: contain;
              object-position: center;
              opacity: .9;
              transition: transform .3s ease;
          }
          #services.ip-suite .ip-card:hover .ip-card__icon { transform: translateY(-3px) scale(1.06); }

          #services.ip-suite .ip-card__desc {
              margin: 0 0 15px;
              color: var(--gem-muted);
              font-size: 15px;
              font-weight: 400;
              line-height: 1.7;
          }

          #services.ip-suite .ip-card__list {
              display: grid;
              gap: 7px;
              margin: auto 0 0;
              padding: 0;
              list-style: none;
          }

          #services.ip-suite .ip-card__list li {
              position: relative;
              padding-left: 15px;
              color: #555961;
              font-size: 13px;
              font-weight: 400;
              line-height: 1.5;
          }
          #services.ip-suite .ip-card__list li::before {
              position: absolute;
              top: .58em;
              left: 0;
              width: 5px;
              height: 5px;
              border-radius: 50%;
              background: var(--gem-gold);
              content: "";
          }

          /* Tall centre feature card — still a box, not a circular/AI-style tile. */
          #services.ip-suite .ip-service-item--expansion .ip-card {
              justify-content: center;
              min-height: 100%;
              padding: clamp(28px, 3vw, 42px);
              border-color: rgba(179, 143, 81, .34);
              background: #fff;
              text-align: center;
          }
          #services.ip-suite .ip-service-item--expansion .ip-card__head {
              min-height: 0;
              flex-direction: column-reverse;
              align-items: center;
              gap: 18px;
          }
          #services.ip-suite .ip-service-item--expansion .ip-card__icon {
              width: 76px;
              height: 76px;
              flex-basis: 76px;
          }
          #services.ip-suite .ip-service-item--expansion .ip-card__title {
              max-width: 270px;
              font-size: clamp(21px, 1.8vw, 27px);
              line-height: 1.3;
          }
          #services.ip-suite .ip-service-item--expansion .ip-card__divider { margin: 20px auto 16px; }
          #services.ip-suite .ip-service-item--expansion .ip-card__desc {
              /* max-width: 340px; */
              margin: 0 auto 20px;
              font-size: 15px;
              line-height: 1.8;
              text-align: start;
          }
          #services.ip-suite .ip-service-item--expansion .ip-card__list {
              width: 100%;
              /* max-width: 290px; */
              margin: 0 auto;
              text-align: left;
          }

          /* Last service is intentionally a horizontal belt-style panel. */
          #services.ip-suite .ip-service-belt {
              display: grid;
              grid-template-columns: minmax(210px, .9fr) minmax(250px, 1.2fr) minmax(260px, 1.2fr);
              align-items: center;
              gap: 26px;
              margin-top: 22px;
              padding: 25px clamp(22px, 3vw, 38px);
              border: 1px solid rgba(179, 143, 81, .3);
              border-radius: 5px;
              background: #fff;
              box-shadow: 0 8px 24px rgba(28, 31, 38, .045);
              transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease;
          }
          #services.ip-suite .ip-service-belt:hover {
              transform: translateY(-6px);
              border-color: rgba(179, 143, 81, .6);
              box-shadow: 0 14px 30px rgba(28, 31, 38, .08);
          }
          #services.ip-suite .ip-service-belt__identity {
              display: flex;
              align-items: center;
              gap: 16px;
          }
          #services.ip-suite .ip-service-belt__identity .ip-card__icon {
              width: 52px;
              height: 52px;
              flex-basis: 52px;
          }
          #services.ip-suite .ip-service-belt__identity .ip-card__title {
              margin: 0;
              color: var(--gem-ink);
              font-size: 18px;
              font-weight: 600;
              line-height: 1.4;
          }
          #services.ip-suite .ip-service-belt .ip-card__desc {
              margin: 0;
              padding-left: 24px;
              border-left: 1px solid var(--gem-line);
              font-size: 13px;
              line-height: 1.75;
          }
          #services.ip-suite .ip-service-belt .ip-card__list {
              display: grid;
              /* grid-template-columns: repeat(2, minmax(0, 1fr)); */
              gap: 8px 18px;
              margin: 0;
          }

          @media (max-width: 1199.98px) {
              #services.ip-suite .ip-services-grid { gap: 16px; grid-template-rows: repeat(3, minmax(220px, auto)); }
              #services.ip-suite .ip-card { padding: 21px; }
              #services.ip-suite .ip-card__icon { width: 39px; height: 39px; flex-basis: 39px; }
              #services.ip-suite .ip-service-belt { gap: 20px; }
          }

          @media (max-width: 991.98px) {
              #services.ip-suite .ip-services-grid {
                  grid-template-columns: repeat(2, minmax(0, 1fr));
                  grid-template-areas:
                      "company registered"
                      "secretary annual"
                      "expansion expansion"
                      "governance records"
                      "licensing licensing";
                  grid-template-rows: auto;
              }
              #services.ip-suite .ip-card { min-height: 220px; }
              #services.ip-suite .ip-service-item--expansion .ip-card {
                  min-height: 280px;
                  text-align: left;
              }
              #services.ip-suite .ip-service-item--expansion .ip-card__head {
                  flex-direction: row;
                  align-items: center;
              }
              #services.ip-suite .ip-service-item--expansion .ip-card__divider { margin-left: 0; }
              #services.ip-suite .ip-service-item--expansion .ip-card__desc,
              #services.ip-suite .ip-service-item--expansion .ip-card__list { margin-left: 0; }
              #services.ip-suite .ip-service-belt {
                  grid-template-columns: 1fr 1.2fr;
              }
              #services.ip-suite .ip-service-belt .ip-card__list {
                  grid-column: 1 / -1;
                  grid-template-columns: repeat(3, minmax(0, 1fr));
              }
          }

          @media (max-width: 575.98px) {
              #services.ip-suite { padding: 58px 0; }
              #services.ip-suite .ip-suite__head { margin-bottom: 28px; }
              #services.ip-suite .ip-suite__head .ip-title { font-size: 27px; letter-spacing: -.4px; }
              #services.ip-suite .ip-suite__head .ip-sub { font-size: 13px; line-height: 1.75; }
              #services.ip-suite .ip-services-grid {
                  grid-template-columns: minmax(0, 1fr);
                  grid-template-areas:
                      "company"
                      "registered"
                      "secretary"
                      "annual"
                      "expansion"
                      "governance"
                      "records"
                      "licensing";
                  gap: 13px;
              }
              #services.ip-suite .ip-card { min-height: 0; padding: 22px; }
              #services.ip-suite .ip-card__head { min-height: 0; }
              #services.ip-suite .ip-service-item--expansion .ip-card { min-height: 0; padding: 25px 22px; }
              #services.ip-suite .ip-service-item--expansion .ip-card__head { flex-direction: row; }
              #services.ip-suite .ip-service-item--expansion .ip-card__icon { width: 55px; height: 55px; flex-basis: 55px; }
              #services.ip-suite .ip-service-item--expansion .ip-card__title { font-size: 20px; }
              #services.ip-suite .ip-service-belt {
                  grid-template-columns: minmax(0, 1fr);
                  gap: 15px;
                  margin-top: 14px;
                  padding: 22px;
              }
              #services.ip-suite .ip-service-belt .ip-card__desc {
                  padding: 13px 0 0;
                  border-top: 1px solid var(--gem-line);
                  border-left: 0;
              }
              #services.ip-suite .ip-service-belt .ip-card__list {
                  grid-column: auto;
                  grid-template-columns: minmax(0, 1fr);
              }
          }

          @media (prefers-reduced-motion: reduce) {
              #services.ip-suite .ip-card,
              #services.ip-suite .ip-card::before,
              #services.ip-suite .ip-card__icon,
              #services.ip-suite .ip-service-belt { transition: none !important; }
          }
      </style>
        <canvas class="constellation-left-top"></canvas>

        <div class="container position-relative" style="z-index:2;">
            <div class="ip-suite__head text-center" data-aos="fade-down" data-aos-delay="80">
                <h2 class="ip-title">Core Corporate Advisory Services</h2>
                <p class="ip-sub">Practical corporate advisory support for governance, compliance, expansion, transactions and the ongoing development of your business.</p>
            </div>

            <div class="ip-services-grid">
                <div class="ip-service-item ip-service-item--company" data-aos="fade-up" data-aos-delay="0">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Corporate Structuring Coordination</h3>
                            <img src="<?= $img ?>/corporate-structuring.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Coordinate entity and ownership information with your appointed professional advisers.
                        </p>
                        <ul class="ip-card__list">
                            <li>Entity structure mapping</li>
                            <li>Ownership information coordination</li>
                            <li>Jurisdictional setup liaison</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--expansion" data-aos="fade-up" data-aos-delay="100">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Corporate Governance Support</h3>
                            <img src="<?= $img ?>/corporate-governance.svg" alt="" class="ip-card__icon" width="76" height="76" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Support consistent governance processes and clear corporate records.
                        </p>
                        <ul class="ip-card__list">
                            <li>Board and shareholder meeting coordination</li>
                            <li>Resolution and minute book administration</li>
                            <li>Governance calendar support</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--registered" data-aos="fade-up" data-aos-delay="150">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Company Secretarial Services</h3>
                            <img src="<?= $img ?>/company-secretarial.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Coordinate routine company secretarial administration across relevant entities.
                        </p>
                        <ul class="ip-card__list">
                            <li>Director and officer change coordination</li>
                            <li>Statutory register maintenance</li>
                            <li>Corporate record updates</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--secretary" data-aos="fade-up" data-aos-delay="80">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Regulatory & Filing Coordination</h3>
                            <img src="<?= $img ?>/regulatory-filing-coordination.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Help keep filing obligations and key corporate dates visible and organized.
                        </p>
                        <ul class="ip-card__list">
                            <li>Filing calendar tracking</li>
                            <li>Local submission coordination</li>
                            <li>Document and status follow-up</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--annual" data-aos="fade-up" data-aos-delay="120">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Business Expansion Advisory Support</h3>
                            <img src="<?= $img ?>/business-expansion-advisory.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Coordinate corporate administration as your business enters new markets or changes its operating structure.
                        </p>
                        <ul class="ip-card__list">
                            <li>Market entry entity coordination</li>
                            <li>Local provider liaison</li>
                            <li>Corporate setup administration</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--governance" data-aos="fade-up" data-aos-delay="100">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Corporate Transaction Support</h3>
                            <img src="<?= $img ?>/corporate-transaction-support.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Coordinate entity-level administration for corporate changes and transactions.
                        </p>
                        <ul class="ip-card__list">
                            <li>Corporate action coordination</li>
                            <li>Due diligence document collation</li>
                            <li>Post-transaction record updates</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--records" data-aos="fade-up" data-aos-delay="150">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Corporate Restructuring Coordination</h3>
                            <img src="<?= $img ?>/corporate-restructuring.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Coordinate the corporate administration involved in reorganizing a company’s structure.
                        </p>
                        <ul class="ip-card__list">
                            <li>Entity and ownership structure updates</li>
                            <li>Corporate approvals and record coordination</li>
                            <li>Liaison with appointed advisers and local providers</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--licensing" data-aos="fade-up" data-aos-delay="100">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Board & Shareholder Advisory Support</h3>
                            <img src="<?= $img ?>/board-shareholder-advisory.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Help organize the information and administration that support effective board and shareholder decisions.
                        </p>
                        <ul class="ip-card__list">
                            <li>Meeting and decision-making coordination</li>
                            <li>Resolution and minutes administration</li>
                            <li>Governance calendar support</li>
                        </ul>
                    </article>
                </div>
            </div>

            <!-- Final service intentionally displayed as a wide horizontal belt. -->
            <article class="ip-service-belt" itemscope itemtype="https://schema.org/Service" data-aos="fade-up" data-aos-delay="100">
                <div class="ip-service-belt__identity">
                    <img src="<?= $img ?>/corporate-health-check.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                    <h3 class="ip-card__title" itemprop="name">Corporate Health Checks</h3>
                </div>
                <p class="ip-card__desc" itemprop="description">
                  Review corporate records and administrative processes to help identify gaps and priorities for follow-up.
                </p>
                <ul class="ip-card__list">
                    <li>Entity record and register review</li>
                    <li>Filing status and key date checks</li>
                    <li>Action tracking with relevant advisers</li>
                </ul>
            </article>
        </div>
    </section>


    <!-- =========================================
      WHY CHOOSE GLOBAL CSP SECTION (Isolated CSS)
      ========================================= -->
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
            <h2 id="why-csp-heading" class="csp-heading">Why Choose Devotion Global CSP?</h2>

            <div class="csp-grid">
                <!-- 1. A coordinated point of contact -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="5"/><circle cx="24" cy="8" r="3"/><circle cx="38" cy="16" r="3"/><circle cx="38" cy="32" r="3"/><circle cx="24" cy="40" r="3"/><circle cx="10" cy="32" r="3"/><circle cx="10" cy="16" r="3"/><path d="M24 11v8m11.4-1-7 4m7 10-7-4m-4.4 9v-8m-11.4 3 7-4m-7-10 7 4"/></svg>
                    </div>
                    <h3 class="csp-item-title">A coordinated point of contact</h3>
                    <p class="csp-item-desc">
                      Connect corporate administration across entities and jurisdictions through one dedicated partner.
                    </p>
                </div>

                <!-- 2. Local expertise, global reach -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="17"/><path d="M7 24h34M24 7c5 5 7 11 7 17s-2 12-7 17m0-34c-5 5-7 11-7 17s2 12 7 17"/><path d="M32 22s-5-6-5-9a5 5 0 1 1 10 0c0 3-5 9-5 9Z"/><circle cx="32" cy="13" r="1.5"/></svg>
                    </div>
                    <h3 class="csp-item-title">Local expertise, global reach</h3>
                    <p class="csp-item-desc">
                      Coordinate with local providers and professional advisers in key international markets.
                    </p>
                </div>

                <!-- 3. Clear governance and records -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48"><path d="M24 5 40 12v11c0 10-6 16-16 21C14 39 8 33 8 23V12l16-7Z"/><path d="m16 24 5 5 11-12"/></svg>
                    </div>
                    <h3 class="csp-item-title">Clear governance and records</h3>
                    <p class="csp-item-desc">
                      Maintain organized corporate information to support visibility and informed oversight.
                    </p>
                </div>

                <!-- 4. Practical, tailored support -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48"><path d="M8 13h32M8 24h32M8 35h32"/><circle cx="19" cy="13" r="4" fill="#fff"/><circle cx="31" cy="24" r="4" fill="#fff"/><circle cx="16" cy="35" r="4" fill="#fff"/><path d="M23 9v8m4 3v8m-7 3v8"/></svg>
                    </div>
                    <h3 class="csp-item-title">Practical, tailored support</h3>
                    <p class="csp-item-desc">
                      Shape administrative support around your company structure, prioritiesand growth plans.
                    </p>
                </div>

                <!-- 5. Support as your business evolves -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48"><path d="M8 40h33M12 34V23h8v11m5 0V16h8v18m5 0V9h6v25"/><path d="m11 18 10-7 8 2 12-9m-7 0h7v7"/></svg>
                    </div>
                    <h3 class="csp-item-title">Support as your business evolves</h3>
                    <p class="csp-item-desc">
                      Coordinate corporate administration through expansion, restructuringand ongoing operations.
                    </p>
                </div>

                <!-- 6. One connected service experience -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48"><rect x="6" y="11" width="25" height="23" rx="4"/><path d="M12 19h13m-13 6h8m5-5h5m-3-4 4 4-4 4"/><rect x="19" y="25" width="23" height="17" rx="4"/><path d="M25 32h11m-11 5h7"/></svg>
                    </div>
                    <h3 class="csp-item-title">One connected service experience</h3>
                    <p class="csp-item-desc">
                      Bring entity records, filing coordinationand governance administration into a consistent process.
                    </p>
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
                    <p class="stat-desc">Corporate entities supported</p>
                </div>

                <div class="stat-item">
                    <span class="stat-number" data-target="5" data-suffix="+">5+</span>
                    <p class="stat-desc">Jurisdictions covered</p>
                </div>

                <div class="stat-item">
                    <span class="stat-number" data-target="12" data-suffix=" +Yr">12 +Yr</span>
                    <p class="stat-desc">Years of transaction support experience</p>
                </div>

                <div class="stat-item">
                    <span class="stat-number" data-target="80" data-suffix=" %">80 %</span>
                    <p class="stat-desc">Corporate entities administered</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. CORE CAPABILITIES (Section AOS: flip-up) -->
    <section class="gem-solutions-section position-relative" id="core-solutions" data-aos="fade-right" data-aos-duration="700">
        <canvas class="constellation-left-top"></canvas>
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up" data-aos-delay="80">
                <h2 class="ip-title">Our Corporate Advisory Capabilities</h2>
                <p class="ip-sub">
                  Coordinate the corporate administration that supports clear governance and informed business operations.
                </p>
            </div>

            <div class="solutions-grid">
                <div class="gem-div-anim" data-aos="fade-up" data-aos-delay="0">
                    <article class="solution-card h-100">
                        <div class="icon-wrapper">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M3 7v14M21 7v14M6 10h4M6 14h4M6 18h4M14 10h4M14 14h4M14 18h4M9 3l3-2 3 2"/></svg>
                        </div>
                        <h3>Corporate Structure & Governance</h3>
                        <p>Organize entity information and governance processes across your business.</p>
                        <ul class="feature-list">
                            <li>Entity and ownership information coordination</li>
                            <li>Board and shareholder administration</li>
                            <li>Governance records and calendars</li>
                        </ul>
                    </article>
                </div>

                <div class="gem-div-anim" data-aos="fade-up" data-aos-delay="120">
                    <article class="solution-card h-100">
                        <div class="icon-wrapper">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
                        </div>
                        <h3>Compliance & Company Secretarial</h3>
                        <p>Coordinate routine corporate obligations with local providers and your appointed advisers.</p>
                        <ul class="feature-list">
                            <li>Statutory record maintenance</li>
                            <li>Filing and key date tracking</li>
                            <li>Director and officer change coordination</li>
                        </ul>
                    </article>
                </div>

                <div class="gem-div-anim" data-aos="fade-up" data-aos-delay="240">
                    <article class="solution-card h-100">
                        <div class="icon-wrapper">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
                        </div>
                        <h3>Growth & Corporate Change</h3>
                        <p>Support corporate administration as your business expands or changes.</p>
                        <ul class="feature-list">
                            <li>New market setup coordination</li>
                            <li>Restructuring and transaction administration</li>
                            <li>Post-change entity record updates</li>
                        </ul>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. PROCESS WORKFLOW (Section AOS: fade-right) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
.gp-flow{display:grid;grid-template-columns:repeat(4,1fr);padding:0 5%}
.gp-step{position:relative;display:flex;flex-direction:column;padding:70px 0 65px}
.gp-bar{position:relative;z-index:3;height:54px;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.15rem;color:#fff;background:var(--c);
  clip-path:polygon(0 0,calc(100% - 16px) 0,100% 50%,calc(100% - 16px) 100%,0 100%,16px 50%);margin-right:-8px}
.gp-step:nth-child(1){--c:#e36c0a;--d:0s}
.gp-step:nth-child(2){--c:#2f93b0;--d:1.4s}
.gp-step:nth-child(3){--c:#8a6fa8;--d:2.8s}
.gp-step:nth-child(4){--c:#4f8c33;--d:4.2s}
.gp-step:first-child .gp-bar{margin-left:-22.22%}
.gp-step:last-child .gp-bar{margin-right:-22.22%}
.gp-body{padding:28px 18px 0;text-align:center}
.gp-body h3{font-size:1.05rem;font-weight:700;color:var(--c)}
.gp-body p{font-size:.9rem;line-height:1.6;color:#5d6574;margin:0}

/* Connector line, behind the arrow belt */
.gp-line{position:absolute;inset:0;width:100%;height:100%;overflow:visible;pointer-events:none;z-index:1}
.gp-line path{fill:none;stroke:var(--c);stroke-width:3;stroke-linecap:round}
.gp-line polygon{fill:var(--c)}

.gp-hex{position:absolute;left:-36px;bottom:0;width:72px;height:82px;z-index:3;display:flex;align-items:center;justify-content:center;
  color:#fff;font-size:1.9rem;background:var(--c);
  clip-path:polygon(50% 0,100% 25%,100% 75%,50% 100%,0 75%,0 25%)}
.gp-step:hover .gp-hex i{transform:scale(1.2)}
.gp-hex i{transition:transform .3s}

/* Animation */
.gp-flow.js .gp-bar{opacity:0;translate:-24px 0;transition:.5s ease var(--d)}
.gp-flow.js .gp-hex{opacity:0;scale:.3;transition:.5s cubic-bezier(.3,1.6,.5,1) var(--d)}
.gp-flow.js .gp-body{opacity:0;translate:0 16px;transition:.5s ease calc(var(--d) + .3s)}
.gp-flow.js .gp-line path{stroke-dasharray:1 2;stroke-dashoffset:1.01;transition:stroke-dashoffset 1.4s linear var(--d)}
.gp-flow.js .gp-line polygon{opacity:0;transition:opacity .3s ease 5.6s}
.gp-flow.js.in :is(.gp-bar,.gp-body){opacity:1;translate:0 0}
.gp-flow.js.in .gp-hex{opacity:1;scale:1}
.gp-flow.js.in .gp-line path{stroke-dashoffset:0}
.gp-flow.js.in .gp-line polygon{opacity:1}

@media (max-width:991.98px){
  .gp-flow{grid-template-columns:1fr;gap:32px;padding:0}
  .gp-step{padding:0;align-items:center}
  .gp-step .gp-bar{align-self:stretch;margin:0}
  .gp-line{display:none}
  .gp-body{padding:18px 8px}
  .gp-hex{position:static}
}
@media (prefers-reduced-motion:reduce){.gp-flow *{transition:none!important}}
</style>

<section class="gem-process-section position-relative overflow-hidden py-5" id="how-it-works">
    <canvas class="constellation-right-top"></canvas>
    <div class="container">
        <div class="section-header text-center mb-4">
            <h2 class="ip-title">How We Streamline Your Corporate Advisory</h2>
            <p class="ip-sub">A simple 4-step framework to consolidate multi-country entity operations and eliminate administrative friction.</p>
        </div>

        <div class="gp-flow">
            <div class="gp-step">
                <svg class="gp-line" aria-hidden="true"></svg>
                <div class="gp-bar">Step 01</div>
                <div class="gp-body">
                    <h3>Understand Your Business</h3>
                    <p>We learn about your entities, jurisdictions, governance needsand current administrative processes.</p>
                </div>
                <div class="gp-hex" aria-hidden="true"><i class="bi bi-people"></i></div>
            </div>
            <div class="gp-step">
                <svg class="gp-line" aria-hidden="true"></svg>
                <div class="gp-bar">Step 02</div>
                <div class="gp-body">
                    <h3>Organize the Corporate Framework</h3>
                    <p>We map records, responsibilities, filing datesand points of contact across your structure.</p>
                </div>
                <div class="gp-hex" aria-hidden="true"><i class="bi bi-person-gear"></i></div>
            </div>
            <div class="gp-step">
                <svg class="gp-line" aria-hidden="true"></svg>
                <div class="gp-bar">Step 03</div>
                <div class="gp-body">
                    <h3>Coordinate Local Requirements</h3>
                    <p>We work with your appointed advisers and local providers to coordinate agreed corporate actions and filings.</p>
                </div>
                <div class="gp-hex" aria-hidden="true"><i class="bi bi-arrow-left-right"></i></div>
            </div>
            <div class="gp-step">
                <svg class="gp-line" aria-hidden="true"></svg>
                <div class="gp-bar">Step 04</div>
                <div class="gp-body">
                    <h3>Maintain Ongoing Oversight</h3>
                    <p>We help keep corporate information current and provide continued administrative coordination as your business evolves.</p>
                </div>
                <div class="gp-hex" aria-hidden="true"><i class="bi bi-bullseye"></i></div>
            </div>
        </div>
    </div>
</section>

<script>
(() => {
    const flow = document.querySelector('.gp-flow');
    if (!flow) return;

    // Build each connector segment to fit its column
    const draw = () => flow.querySelectorAll('.gp-step').forEach((step, i) => {
        const w = step.clientWidth, top = 21, mid = step.clientHeight - 41, r = 18;
        let d = `M1 ${mid} H${w + 1}`, arrow = '';
        if (i % 2 === 0) d = `M1 ${mid} V${top + r} Q1 ${top} ${1 + r} ${top} H${w + 1 - r} Q${w + 1} ${top} ${w + 1} ${top + r} V${mid}`;
        if (i === 3) {
            d = `M1 ${mid} H${w - r} Q${w} ${mid} ${w} ${mid - r} V${top + r} Q${w} ${top} ${w + r} ${top} H${w + 30}`;
            arrow = `<polygon points="${w + 28},${top - 7} ${w + 40},${top} ${w + 28},${top + 7}"/>`;
        }
        step.querySelector('.gp-line').innerHTML = `<path pathLength="1" d="${d}"/>${arrow}`;
    });
    new ResizeObserver(draw).observe(flow);
    draw();

    if (!('IntersectionObserver' in window)) return;
    flow.classList.add('js');
    new IntersectionObserver(([e], o) => {
        if (e.isIntersecting) { flow.classList.add('in'); o.disconnect(); }
    }, { threshold: .2 }).observe(flow);
})();
</script>


    <!-- 6. GLOBAL REACH (Section AOS: fade-left) -->
    <section class="gem-reach-section position-relative" id="global-reach" data-aos="fade-right" data-aos-duration="700">
        <canvas class="constellation-left-top"></canvas>
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up" data-aos-delay="80">
                <h2 class="ip-title">Global Reach Across Major Financial Hubs</h2>
                <p class="ip-sub">
                  Coordinate corporate administration across key markets with support informed by local requirements and professional networks.
                </p>
            </div>

            <div class="reach-grid">
                <div class="gem-div-anim" data-aos="zoom-in" data-aos-delay="0">
                    <div class="reach-card">
                        <h3>Asia-Pacific</h3>
                        <p>
                          Support corporate activity involving Singapore and Hong Kong, including entity administration and local provider coordination.
                        </p>
                    </div>
                </div>

                <div class="gem-div-anim" data-aos="zoom-in" data-aos-delay="120">
                    <div class="reach-card">
                        <h3>Europe & Indian Ocean</h3>
                        <p>
                          Coordinate company administration involving the United Kingdom and Mauritius alongside your appointed advisers.
                        </p>
                    </div>
                </div>

                <div class="gem-div-anim" data-aos="zoom-in" data-aos-delay="240">
                    <div class="reach-card">
                        <h3>Middle East & South Asia</h3>
                        <p>
                          Support corporate administration connected to the UAE and India.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

      <!-- Governance, made manageable CTA — ALTERNATE EDITORIAL LAYOUT -->
    <section class="gem-governance-panel" id="contact" aria-labelledby="gem-governance-panel-title">
        <div class="container">
            <div class="gem-governance-panel__wrap">

                <div class="gem-governance-panel__intro">
                    <div class="gem-governance-panel__kicker"
                        data-aos="fade-up" data-aos-duration="550">
                        <span class="gem-governance-panel__kicker-line"></span>
                        <span>Governance, made manageable</span>
                    </div>

                    <h2 id="gem-governance-panel-title"
                        data-aos="fade-up" data-aos-duration="650" data-aos-delay="90">
                        Clear structures.
                        <span>Confident decisions.</span>
                    </h2>

                    <p class="gem-governance-panel__lead"
                      data-aos="fade-up" data-aos-duration="600" data-aos-delay="180">
                        Corporate governance across jurisdictions requires accurate records, accountable oversightand attention to local obligations. We help keep the administrative framework clear and coordinated.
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
                        <span>Governance, made manageable</span>
                        <!-- <span class="gem-governance-panel__details-mark" aria-hidden="true">GEM / 01</span> -->
                    </div>

                    <article class="gem-governance-panel__item"
                            data-aos="fade-left" data-aos-duration="600" data-aos-delay="180">
                        <span class="gem-governance-panel__number">01</span>
                        <div class="gem-governance-panel__item-copy">
                            <h3>Corporate records</h3>
                            <p>
                              Maintain organized company information and key documents across relevant entities.
                            </p>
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
                            <h3>Governance obligations</h3>
                            <p>
                              Track meetings, resolutions, filing datesand agreed corporate responsibilities.
                            </p>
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
                            <h3>Local coordination</h3>
                            <p>
                              Coordinate oversight with local providers and your appointed advisers in each operating territory.
                            </p>
                        </div>
                        <svg class="gem-governance-panel__icon" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M24 7l14 6v10c0 9-5.8 14.5-14 18-8.2-3.5-14-9-14-18V13z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                            <path d="M17.5 24l4.5 4.5 9-10" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </article>

                </div>
            </div>
        </div>
        <style>
            /* =========================================================
            GEM GOVERNANCE PANEL — SECTION-SCOPED STYLES
            Uses the Poppins font already loaded by the site header.
            ========================================================= */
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
    </section>

    <!-- =========================================
        BOTTOM CTA BANNER SECTION (Isolated CSS)
        ========================================= -->
    <section class="sec-bottom-banner" aria-labelledby="bottom-banner-heading">
        <style>
            .sec-bottom-banner {
                display: block;
                width: 100%;
                position: relative;
                clear: both;
                isolation: isolate;
                margin: 0;
                padding: 110px 0;
                background-color: #05080f;
                /* Replace path with your hosted location for our-global-entity-mgt-service-bottom-belt.jpg */
                background-image: 
                    linear-gradient(90deg, #05080f 0%, rgba(5, 8, 15, 0.94) 42%, rgba(5, 8, 15, 0.25) 75%, rgba(5, 8, 15, 0.05) 100%),
                    url('<?= $img; ?>/our-global-entity-mgt-service-bottom-belt.png');
                background-size: contain;
                background-position: right center;
                background-repeat: no-repeat;
                font-family: var(--font-family, 'Poppins', sans-serif);
                color: #ffffff;
                overflow: hidden;
            }

            .sec-bottom-banner .banner-container {
                max-width: 1240px;
                margin: 0 auto;
                padding: 0 24px;
                width: 100%;
            }

            .sec-bottom-banner .banner-content {
                max-width: 900px;
                position: relative;
                z-index: 2;
            }

            .sec-bottom-banner h2 {
                font-size: 2.5rem;
                font-weight: 500;
                line-height: 1.25;
                color: #ffffff;
                margin-bottom: 18px;
                letter-spacing: -0.3px;
            }

            .sec-bottom-banner p {
                font-size: 1.05rem;
                font-weight: 300;
                line-height: 1.65;
                color: #d1d5db;
                margin-bottom: 34px;
            }

            .sec-bottom-banner .btn-pill {
                display: inline-block;
                padding: 14px 34px;
                background-color: var(--gold-banner-bg, #b58d3d);
                color: #ffffff;
                text-decoration: none;
                border-radius: 50px;
                font-size: 0.95rem;
                font-weight: 500;
                letter-spacing: 0.2px;
                transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
                box-shadow: 0 4px 18px rgba(181, 141, 61, 0.3);
                border: none;
                cursor: pointer;
            }

            .sec-bottom-banner .btn-pill:hover {
                background-color: var(--gold-hover, #96783d);
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(181, 141, 61, 0.45);
            }

            /* Tablet & Mobile Responsive */
            @media (max-width: 992px) {
                .sec-bottom-banner {
                    padding: 85px 0;
                    background-image: 
                        linear-gradient(90deg, rgba(5, 8, 15, 0.95) 0%, rgba(5, 8, 15, 0.85) 60%, rgba(5, 8, 15, 0.4) 100%),
                        url('our-global-entity-mgt-service-bottom-belt.jpg');
                }
                .sec-bottom-banner h2 {
                    font-size: 2.1rem;
                }
            }

            @media (max-width: 576px) {
                .sec-bottom-banner {
                    padding: 65px 0;
                    background-position: 70% center;
                    background-image: 
                        linear-gradient(180deg, rgba(5, 8, 15, 0.92) 0%, rgba(5, 8, 15, 0.82) 100%),
                        url('our-global-entity-mgt-service-bottom-belt.jpg');
                    text-align: center;
                }
                .sec-bottom-banner .banner-content {
                    margin: 0 auto;
                }
                .sec-bottom-banner h2 {
                    font-size: 1.75rem;
                }
                .sec-bottom-banner p {
                    font-size: 0.98rem;
                }
            }
        </style>
        <div class="banner-container">
            <div class="banner-content">
                <h2 id="bottom-banner-heading">Our Corporate Advisory Services</h2>
                <p class="mb-2">
                  Bring corporate records, governance administrationand local coordination together through one connected service.
                </p>
                <p>
                  Partner with Devotion Global CSP to support clear corporate structures and coordinated administration across your operational territories.
                </p>
                <a href="#contact" class="btn-pill">Speak with a CSP Advisor</a>
            </div>
        </div>
    </section>

</main>

<?php include ROOT_PATH . '/elements/footer.php'; ?>
