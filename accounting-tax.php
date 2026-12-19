<?php 
require_once __DIR__ . '/config.php';
include ROOT_PATH . '/elements/header.php';

$img = BASE_URL . BASE_FOLDER . '/assets/images/accounting-tax';
$obj = BASE_URL . BASE_FOLDER . '/assets/images/objects';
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
        padding: 76px 0 0;
        background: #f1f2f6;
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
    .gem-page .gem-solutions-section { padding: 78px 0; background: #f1f2f6; }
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
                src="<?= $img ?>/Accounting-Tax-Advisory.png"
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
                        <p>Centralize governance, accelerate cross-border expansion, and maintain strict jurisdictional compliance across your international corporate structures.</p>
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
                Clear financial records and well-coordinated tax administration help businesses make informed decisions and meet their responsibilities. Devotion Global CSP supports the organization of accounting information and coordinates with your appointed accountants and tax advisers across relevant jurisdictions.
            </p>
        </div>
    </section>

    <!-- WHY CHOOSE GLOBAL CSP SECTION (Isolated CSS) -->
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
                <!-- 1. Organized financial information -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-open-text preview-icon"><path d="M12 5v16"/><path d="M16 13h2"/><path d="M16 9h2"/><path d="M20.001 19A2 2 0 0 0 22 17V5a2 2 0 0 0-1.999-2L16 3.002A5 5 0 0 0 12 5a5 5 0 0 0-4-2H4a2 2 0 0 0-2 2v12a2 2 0 0 0 1.999 2H8a5 5 0 0 1 4 2 5 5 0 0 1 4-2z"/><path d="M6 13h2"/><path d="M6 9h2"/></svg>
                    </div>
                    <h3 class="csp-item-title">Organized financial information</h3>
                    <p class="csp-item-desc">
                      Keep accounting documents, supporting records, and requests easier to locate and review.
                    </p>
                </div>

                <!-- 2. Clear coordination with advisers -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-vector-polygon preview-icon"><path d="m12.828 4.813 5.344 2.375"/><path d="m15.769 18.153 3.461-8.306"/><path d="m5.687 14.074 7.625 4.852"/><path d="M9.772 5.579 5.228 11.42"/><circle cx="11" cy="4" r="2"/><circle cx="15" cy="20" r="2"/><circle cx="20" cy="8" r="2"/><circle cx="4" cy="13" r="2"/></svg>
                    </div>
                    <h3 class="csp-item-title">Clear coordination with advisers</h3>
                    <p class="csp-item-desc">
                      Connect your business with appointed accountants, auditors, and tax professionals.
                    </p>
                </div>

                <!-- 3. Cross-border administrative support -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-headset preview-icon"><path d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2z"/><path d="M21 16v2a4 4 0 0 1-4 4h-5"/></svg>
                    </div>
                    <h3 class="csp-item-title">Cross-border administrative support</h3>
                    <p class="csp-item-desc">
                      Coordinate information across entities and jurisdictions through a consistent process.
                    </p>
                </div>

                <!-- 4. Visibility of key dates -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-keyhole preview-icon"><path d="M12 13v3"/><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><circle cx="12" cy="11" r="2"/></svg>
                    </div>
                    <h3 class="csp-item-title">Visibility of key dates</h3>
                    <p class="csp-item-desc">
                      Track reporting timelines and information requests with clear responsibilities.
                    </p>
                </div>

                <!-- 5. Support shaped around your business -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-handshake preview-icon"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg>
                    </div>
                    <h3 class="csp-item-title">Support shaped around your business</h3>
                    <p class="csp-item-desc">
                      Coordinate workflows around your entities, finance teams, and professional providers.
                    </p>
                </div>

                <!-- 6. Ongoing administrative continuity -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-round-star preview-icon"><path d="M16.051 12.616a1 1 0 0 1 1.909.024l.737 1.452a1 1 0 0 0 .737.535l1.634.256a1 1 0 0 1 .588 1.806l-1.172 1.168a1 1 0 0 0-.282.866l.259 1.613a1 1 0 0 1-1.541 1.134l-1.465-.75a1 1 0 0 0-.912 0l-1.465.75a1 1 0 0 1-1.539-1.133l.258-1.613a1 1 0 0 0-.282-.867l-1.156-1.152a1 1 0 0 1 .572-1.822l1.633-.256a1 1 0 0 0 .737-.535z"/><path d="M2 21a8 8 0 0 1 6.778-7.905"/><path d="M8.927 12.885a5 5 0 1 1 6.061-4.535"/></svg>
                    </div>
                    <h3 class="csp-item-title">Ongoing administrative continuity</h3>
                    <p class="csp-item-desc">
                      Know which documents, actions, and follow-ups are outstanding at each stage.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="ip-about">
        <style>
            .accounting-svg g[data-aos] {
                transform-box: fill-box;
                transform-origin: center bottom;
            }

            .svg-float-slow {
                animation: svgFloatSlow 5.5s ease-in-out infinite;
            }

            .svg-float-mid {
                animation: svgFloatMid 4.2s ease-in-out infinite;
            }

            @keyframes svgFloatSlow {
                0%, 100% {
                transform: translateY(0px);
                }
                50% {
                transform: translateY(-7px);
                }
            }

            @keyframes svgFloatMid {
                0%, 100% {
                transform: translateY(0px);
                }
                50% {
                transform: translateY(-5px);
                }
            }
        </style>
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <svg
                        viewBox="0 0 820 500"
                        class="accounting-svg w-100 h-auto d-block"
                        role="img"
                        aria-label="Global Accounting and Corporate Tax Services infographic"
                        >
                        <!-- 1. Small Gold Dot Stem -->
                        <g data-aos="fade-up" data-aos-duration="650" data-aos-delay="50">
                            <line x1="145" y1="500" x2="145" y2="256" stroke="#a67c2e" stroke-width="2.5" />
                            <circle cx="145" cy="256" r="9.5" fill="#a67c2e" />
                        </g>

                        <!-- 2. Blue Notes / Percent Circle -->
                        <g data-aos="zoom-in" data-aos-duration="700" data-aos-delay="120">
                            <g class="svg-float-slow">
                            <line x1="188" y1="500" x2="188" y2="138" stroke="#2357a8" stroke-width="3" />
                            <circle cx="188" cy="138" r="29" fill="#2357a8" />
                            <g transform="translate(188, 138)" fill="#ffffff">
                                <rect x="-15" y="-11" width="18" height="14" rx="2" fill="none" stroke="#ffffff" stroke-width="2" />
                                <rect x="-11" y="-15" width="18" height="14" rx="2" fill="#2357a8" stroke="#ffffff" stroke-width="2" />
                                <circle cx="-2" cy="-8" r="3" fill="none" stroke="#ffffff" stroke-width="1.5" />
                                <circle cx="9" cy="6" r="8" fill="#ffffff" />
                                <text x="9" y="9.5" text-anchor="middle" font-size="9.5" font-weight="700" fill="#2357a8">%</text>
                            </g>
                            </g>
                        </g>

                        <!-- 3. Small Grey Network Dollar Circle -->
                        <g data-aos="fade-up" data-aos-duration="700" data-aos-delay="180">
                            <g class="svg-float-mid">
                            <line x1="236" y1="500" x2="236" y2="402" stroke="#85827c" stroke-width="2.2" />
                            <circle cx="236" cy="402" r="32" fill="#85827c" />
                            <g transform="translate(236, 402)" stroke="#ffffff" stroke-width="1.7" fill="none">
                                <circle cx="0" cy="0" r="9.5" />
                                <text x="0" y="3.5" text-anchor="middle" stroke="none" fill="#ffffff" font-size="11" font-weight="700">$</text>
                                <path d="M-21 -9 H-13 L-9 -4 M-21 0 H-10 M-21 9 H-13 L-9 4" />
                                <path d="M21 -9 H13 L9 -4 M21 0 H10 M21 9 H13 L9 4" />
                                <circle cx="-22" cy="-9" r="1.8" fill="#ffffff" />
                                <circle cx="-22" cy="0" r="1.8" fill="#ffffff" />
                                <circle cx="-22" cy="9" r="1.8" fill="#ffffff" />
                                <circle cx="22" cy="-9" r="1.8" fill="#ffffff" />
                                <circle cx="22" cy="0" r="1.8" fill="#ffffff" />
                                <circle cx="22" cy="9" r="1.8" fill="#ffffff" />
                            </g>
                            </g>
                        </g>

                        <!-- 4. Gold Calculator & Document Circle -->
                        <g data-aos="zoom-in" data-aos-duration="750" data-aos-delay="220">
                            <g class="svg-float-slow">
                            <line x1="278" y1="500" x2="278" y2="236" stroke="#a67c2e" stroke-width="3" />
                            <circle cx="278" cy="236" r="55" fill="#a67c2e" />
                            <g transform="translate(278, 236)" stroke="#ffffff" stroke-width="2.6" fill="none">
                                <rect x="-24" y="-6" width="21" height="29" rx="2" fill="#a67c2e" />
                                <path d="M-19 1 H-8 M-19 8 H-15 M-12 8 H-8 M-19 15 H-15 M-12 15 H-8" stroke-width="2.2" />
                                <path d="M-3 -27 H15 L23 -19 V14 H-3 Z" fill="#a67c2e" />
                                <path d="M15 -27 V-19 H23" stroke-width="2" />
                                <path d="M3 -12 H17 M3 -5 H17 M3 2 H14" stroke-width="2.2" />
                            </g>
                            </g>
                        </g>

                        <!-- 5. Top Grey Growth Chart Circle -->
                        <g data-aos="fade-down" data-aos-duration="750" data-aos-delay="280">
                            <g class="svg-float-mid">
                            <line x1="347" y1="500" x2="347" y2="92" stroke="#85827c" stroke-width="2.6" />
                            <circle cx="347" cy="92" r="39" fill="#85827c" />
                            <g transform="translate(347, 92)" fill="#ffffff">
                                <rect x="-17" y="9" width="6" height="9" />
                                <rect x="-7" y="2" width="6" height="16" />
                                <rect x="3" y="-6" width="6" height="24" />
                                <rect x="13" y="-12" width="6" height="30" />
                                <path d="M-17 0 L4 -17 L15 -17" fill="none" stroke="#ffffff" stroke-width="2.4" />
                                <path d="M11 -22 L18 -17 L11 -12" fill="none" stroke="#ffffff" stroke-width="2.4" />
                                <text x="0" y="-14" text-anchor="middle" font-size="15" font-weight="700">$</text>
                            </g>
                            </g>
                        </g>

                        <!-- 6. Blue Circular Currency Exchange -->
                        <g data-aos="zoom-in" data-aos-duration="700" data-aos-delay="320">
                            <g class="svg-float-slow">
                            <line x1="414" y1="500" x2="414" y2="332" stroke="#2357a8" stroke-width="2.8" />
                            <circle cx="414" cy="332" r="35" fill="#2357a8" />
                            <g transform="translate(414, 332)" fill="none" stroke="#ffffff" stroke-width="2.4">
                                <path d="M-14 -8 A16 16 0 0 1 13 -9" />
                                <polyline points="9,-13 14,-8 8,-4" />
                                <path d="M14 8 A16 16 0 0 1 -13 9" />
                                <polyline points="-9,13 -14,8 -8,4" />
                                <text x="0" y="5" text-anchor="middle" stroke="none" fill="#ffffff" font-size="17" font-weight="700">$</text>
                            </g>
                            </g>
                        </g>

                        <!-- 7. Small Blue Dot Stem -->
                        <g data-aos="fade-up" data-aos-duration="650" data-aos-delay="360">
                            <line x1="466" y1="500" x2="466" y2="404" stroke="#2357a8" stroke-width="2.2" />
                            <circle cx="466" cy="404" r="9.5" fill="#2357a8" />
                        </g>

                        <!-- 8. Hero Gold Ledger Book Circle -->
                        <g data-aos="zoom-in" data-aos-duration="850" data-aos-delay="200">
                            <g class="svg-float-slow">
                            <line x1="513" y1="500" x2="513" y2="185" stroke="#a67c2e" stroke-width="3.6" />
                            <circle cx="513" cy="185" r="74" fill="#a67c2e" />
                            <g transform="translate(513, 185)" fill="#ffffff">
                                <path d="M-24 -32 H22 V-24 H-20 A6 6 0 0 0 -26 -18 V20 A6 6 0 0 0 -20 26 H-14 V-16 H26 V34 H-20 A12 12 0 0 1 -32 22 V-20 A12 12 0 0 1 -20 -32 Z" />
                                <rect x="-5" y="-2" width="5" height="12" />
                                <rect x="3" y="-8" width="5" height="18" />
                                <rect x="11" y="-4" width="5" height="14" />
                                <rect x="-5" y="15" width="21" height="6" />
                            </g>
                            </g>
                        </g>

                        <!-- 9. Grey Advisor / CFO Circle -->
                        <g data-aos="fade-up" data-aos-duration="700" data-aos-delay="390">
                            <g class="svg-float-mid">
                            <line x1="569" y1="500" x2="569" y2="356" stroke="#85827c" stroke-width="2.4" />
                            <circle cx="569" cy="356" r="31" fill="#85827c" />
                            <g transform="translate(569, 356)" fill="#ffffff">
                                <circle cx="0" cy="-7" r="7.5" />
                                <path d="M-16 15 C-15 5, -7 2, 0 2 C7 2, 15 5, 16 15 Z" />
                                <rect x="-5.5" y="7" width="11" height="13" rx="1" fill="#85827c" stroke="#ffffff" stroke-width="1.5" />
                            </g>
                            </g>
                        </g>

                        <!-- 10. Gold Handshake & Cash Circle -->
                        <g data-aos="zoom-in" data-aos-duration="750" data-aos-delay="430">
                            <g class="svg-float-slow">
                            <line x1="636" y1="500" x2="636" y2="420" stroke="#a67c2e" stroke-width="3" />
                            <circle cx="636" cy="420" r="52" fill="#a67c2e" />
                            <g transform="translate(636, 420)" fill="#ffffff">
                                <rect x="-20" y="-22" width="40" height="18" rx="2" fill="none" stroke="#ffffff" stroke-width="2.8" />
                                <circle cx="0" cy="-13" r="5.5" />
                                <path d="M-30 5 H-18 L-6 15 L4 8 L15 16 L30 16 V32 H14 L3 25 L-7 32 L-30 28 Z" />
                            </g>
                            </g>
                        </g>
                    </svg>
                </div>

                <div class="col-lg-6 text-end mb-4" data-aos="fade-left" data-aos-delay="150">
                    <h2 class="ip-title">What are Global Accounting &amp; Corporate Tax Services?</h2>
                    <span class="ip-line"></span>
                    <p><strong>Global Accounting &amp; Tax Advisory</strong> encompasses multi-currency bookkeeping, statutory financial reporting, international payroll processing, corporate tax compliance, transfer pricing, and fractional CFO advisory, ensuring international entities remain legally compliant across every operational jurisdiction.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- <style>
    .accounting-services-section {
        background-color: #eceef2;
    }

    

    .accounting-heading {
        color: #0b0d10;
        font-size: clamp(1.85rem, 3.2vw, 2.75rem);
        line-height: 1.18;
        letter-spacing: -0.02em;
    }

    .accounting-divider {
        width: 78px;
        height: 2px;
        background-color: #a67c2e;
        transform-origin: right center;
    }

    .accounting-desc {
        color: #4f545c;
        font-size: 1rem;
        line-height: 1.65;
        max-width: 440px;
        margin-left: auto;
    }

    @media (max-width: 991.98px) {
        .accounting-desc {
        margin-left: 0;
        max-width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .svg-float-slow,
        .svg-float-mid {
        animation: none;
        }
    }
    </style> -->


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
                background: #fff;
                /* f1f2f6; */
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
                <h2 class="ip-title">Core Accounting & Tax Services</h2>
                <p class="ip-sub">An integrated suite of legal entity management solutions designed for international businesses and holding operations.</p>
            </div>

            <div class="ip-services-grid">
                <div class="ip-service-item ip-service-item--company" data-aos="fade-up" data-aos-delay="0">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Bookkeeping Coordination</h3>
                            <img src="<?= $img ?>/bookkeeping-service.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Help organize financial transactions and supporting records for review by your accountant.
                        </p>
                        <ul class="ip-card__list">
                            <li>Transaction record collation</li>
                            <li>Supporting document organization</li>
                            <li>Information coordination with finance teams</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--expansion" data-aos="fade-up" data-aos-delay="100">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Management Reporting Support</h3>
                            <img src="<?= $img ?>/financial-report.svg" alt="" class="ip-card__icon" width="76" height="76" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Coordinate the preparation and circulation of management information with your appointed finance professionals.
                        </p>
                        <ul class="ip-card__list">
                            <li>Reporting schedule coordination</li>
                            <li>Data and document collation</li>
                            <li>Report distribution support</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--registered" data-aos="fade-up" data-aos-delay="150">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Tax Compliance Coordination</h3>
                            <img src="<?= $img ?>/payroll-procesing.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Help track tax-related information requests and filing dates with your appointed tax advisers.
                        </p>
                        <ul class="ip-card__list">
                            <li>Tax calendar tracking</li>
                            <li>Supporting information collation</li>
                            <li>Adviser and local provider liaison</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--secretary" data-aos="fade-up" data-aos-delay="80">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Indirect Tax Administration</h3>
                            <img src="<?= $img ?>/vat-gst.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Coordinate records and requests related to applicable indirect tax obligations.
                        </p>
                        <ul class="ip-card__list">
                            <li>Transaction documentation organization</li>
                            <li>Registration information coordination</li>
                            <li>Return preparation support with appointed advisers</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--annual" data-aos="fade-up" data-aos-delay="120">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Payroll & Employer Reporting Coordination</h3>
                            <img src="<?= $img ?>/international-tax.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Help organize payroll information and coordinate relevant reporting processes with local providers.
                        </p>
                        <ul class="ip-card__list">
                            <li>Payroll data collation</li>
                            <li>Employee record coordination</li>
                            <li>Reporting date tracking</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--governance" data-aos="fade-up" data-aos-delay="100">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Financial Statements Coordination</h3>
                            <img src="<?= $img ?>/financial-report.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Support the collection and organization of information needed for annual financial statements.
                        </p>
                        <ul class="ip-card__list">
                            <li>Year-end document checklist</li>
                            <li>Account reconciliation information coordination</li>
                            <li>Auditor and accountant liaison</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--records" data-aos="fade-up" data-aos-delay="150">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Audit Preparation Support</h3>
                            <img src="<?= $img ?>/audit-support.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Help assemble requested records and coordinate communications during an audit or financial review.
                        </p>
                        <ul class="ip-card__list">
                            <li>Audit request tracking</li>
                            <li>Supporting document collation</li>
                            <li>Information follow-up coordination</li>
                        </ul>
                    </article>
                </div>

                <div class="ip-service-item ip-service-item--licensing" data-aos="fade-up" data-aos-delay="100">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Tax Record Organization</h3>
                            <img src="<?= $img ?>/tax-advisory.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                        </div>
                        <span class="ip-card__divider"></span>
                        <p class="ip-card__desc" itemprop="description">
                          Maintain an orderly set of records relevant to tax reviews and adviser requests.
                        </p>
                        <ul class="ip-card__list">
                            <li>Tax document filing</li>
                            <li>Prior-period record organization</li>
                            <li>Supporting schedule coordination</li>
                        </ul>
                    </article>
                </div>
            </div>

            <!-- Final service intentionally displayed as a wide horizontal belt. -->
            <article class="ip-service-belt" itemscope itemtype="https://schema.org/Service" data-aos="fade-up" data-aos-delay="100">
                <div class="ip-service-belt__identity">
                    <img src="<?= $img ?>/transfer-pricing.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
                    <h3 class="ip-card__title" itemprop="name">Multi-Jurisdiction Finance Coordination</h3>
                </div>
                <p class="ip-card__desc" itemprop="description">
                  Coordinate accounting and tax information across entities operating in different jurisdictions.
                </p>
                <ul class="ip-card__list">
                    <li>Entity and jurisdiction mapping</li>
                    <li>Local adviser coordination</li>
                    <li>Consolidated information request tracking</li>
                </ul>
            </article>
        </div>
    </section>

    
    <?php 
    if( false ){ ?>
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
                        <p class="stat-desc">Annual reporting cycles coordinated</p>
                    </div>
                </div>
            </div>
        </section>
    <?php }?>

    <!-- Vistra Results Section (Bootstrap 5 + AOS) -->
    <section class="vistra-results-section position-relative overflow-hidden text-white py-5" aria-labelledby="vistra-results-heading">
        <!-- Decorative Pie Chart (Top Left) -->
        <svg
            class="vistra-bg-pie position-absolute d-none d-md-block"
            viewBox="0 0 220 220"
            aria-hidden="true"
            data-aos="fade-in"
            data-aos-duration="900"
        >
            <path
            d="M110,110 L110,12 A98,98 0 1,0 142,202 Z"
            fill="rgba(255, 255, 255, 0.08)"
            stroke="rgba(255, 255, 255, 0.24)"
            stroke-width="1.25"
            />
            <path
            d="M110,110 L142,202 A98,98 0 0,0 198,156 Z"
            fill="rgba(243, 184, 52, 0.26)"
            stroke="rgba(255, 255, 255, 0.24)"
            stroke-width="1.25"
            />
        </svg>

        <!-- Decorative Area/Line Chart (Bottom Right) -->
        <svg
            class="vistra-bg-chart position-absolute"
            viewBox="0 0 900 300"
            preserveAspectRatio="none"
            aria-hidden="true"
            data-aos="fade-up"
            data-aos-duration="1000"
        >
            <polygon
            points="0,300 95,195 140,215 245,65 340,240 410,160 480,250 560,115 655,265 775,155 835,210 900,85 900,300"
            fill="rgba(255, 255, 255, 0.07)"
            />
            <polyline
            points="0,300 95,195 140,215 245,65 340,240 410,160 480,250 560,115 655,265 775,155 835,210 900,85"
            fill="none"
            stroke="rgba(255, 255, 255, 0.28)"
            stroke-width="1.5"
            />
        </svg>

        <div class="container position-relative z-1 py-4 py-lg-5">
            <!-- Heading & Subtitle -->
            <div class="row justify-content-center text-center mb-5">
            <div class="col-12 col-lg-9 col-xl-8">
                <h2
                id="vistra-results-heading"
                class="vistra-heading fw-medium mb-3"
                data-aos="fade-up"
                data-aos-delay="50"
                >
                Get better results with Vistra
                </h2>
                <p
                class="vistra-subtitle mx-auto mb-0"
                data-aos="fade-up"
                data-aos-delay="150"
                >
                Results vary based on entity volume, operational complexity and risk profile. Contact us for
                a customised assessment of potential savings for your specific situation.
                </p>
            </div>
            </div>

            <!-- Stats Row -->
            <div class="row g-4 g-lg-5 pt-2 pt-lg-3">
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="vistra-stat">
                <div class="vistra-stat-number fw-semibold mb-2">3000+</div>
                <p class="vistra-stat-label mb-0">Mid-market clients trust Vistra globally</p>
                </div>
            </div>

            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="vistra-stat">
                <div class="vistra-stat-number fw-semibold mb-2">2500+</div>
                <p class="vistra-stat-label mb-0">Professionals working as your extended team</p>
                </div>
            </div>

            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="vistra-stat">
                <div class="vistra-stat-number fw-semibold mb-2">100+</div>
                <p class="vistra-stat-label mb-0">Countries with zero compliance failures</p>
                </div>
            </div>

            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                <div class="vistra-stat">
                <div class="vistra-stat-number fw-semibold mb-2">100 %</div>
                <p class="vistra-stat-label mb-0">Compliance in entity rationalisation projects</p>
                </div>
            </div>
            </div>
        </div>
        
        <style>
            .vistra-results-section {
                background-color: #a87b28;
                min-height: 360px;
            }

            .vistra-heading {
                font-size: clamp(1.85rem, 3.2vw, 2.75rem);
                letter-spacing: -0.015em;
                line-height: 1.2;
            }

            .vistra-subtitle {
                max-width: 670px;
                font-size: clamp(0.95rem, 1.25vw, 1.05rem);
                line-height: 1.65;
                color: rgba(255, 255, 255, 0.92);
            }

            .vistra-stat-number {
                font-size: clamp(2rem, 3.5vw, 2.9rem);
                line-height: 1.1;
                letter-spacing: -0.02em;
            }

            .vistra-stat-label {
                max-width: 230px;
                font-size: clamp(0.92rem, 1.15vw, 1rem);
                line-height: 1.5;
                color: rgba(255, 255, 255, 0.92);
            }

            .vistra-bg-pie {
                top: 26px;
                left: 14%;
                width: clamp(150px, 15vw, 220px);
                height: auto;
                pointer-events: none;
            }

            .vistra-bg-chart {
                right: 0;
                bottom: 0;
                width: min(72vw, 920px);
                height: 72%;
                pointer-events: none;
            }
        </style>
    </section>


    <!-- 4. CORE CAPABILITIES (Section AOS: flip-up) -->
    <section class="gem-solutions-section position-relative" id="core-solutions" data-aos="fade-right" data-aos-duration="700">
        <canvas class="constellation-left-top"></canvas>
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up" data-aos-delay="80">
                <h2 class="ip-title">Our Accounting & Tax Capabilities</h2>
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
                        <h3>Accounting Records Coordination</h3>
                        <p>
                          Organize financial information and supporting documents for review by your appointed finance professionals.
                        </p>
                        <ul class="feature-list">
                            <li>Bookkeeping document collation</li>
                            <li>Reporting schedule coordination</li>
                            <li>Year-end information organization</li>
                        </ul>
                    </article>
                </div>

                <div class="gem-div-anim" data-aos="fade-up" data-aos-delay="120">
                    <article class="solution-card h-100">
                        <div class="icon-wrapper">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
                        </div>
                        <h3>Tax Administration Support</h3>
                        <p>
                          Coordinate tax-related information and timelines with your appointed local advisers.
                        </p>
                        <ul class="feature-list">
                            <li>Tax calendar tracking</li>
                            <li>Filing status follow-up</li>
                            <li>Information request coordination</li>
                        </ul>
                    </article>
                </div>

                <div class="gem-div-anim" data-aos="fade-up" data-aos-delay="240">
                    <article class="solution-card h-100">
                        <div class="icon-wrapper">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
                        </div>
                        <h3>Audit & Reporting Coordination</h3>
                        <p>
                          Help organize communication and documentation for annual reporting and review processes.
                        </p>
                        <ul class="feature-list">
                            <li>Audit request tracking</li>
                            <li>Financial statement document collation</li>
                            <li>Accountant and auditor liaison</li>
                        </ul>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <?php 
    if( false ){ ?>
        <!-- 5. PROCESS WORKFLOW (Section AOS: fade-right) -->
        <section class="gem-process-section position-relative" id="how-it-works" data-aos="fade-left" data-aos-duration="700">
            <canvas class="constellation-right-top"></canvas>
            <div class="container">
                <div class="section-header text-center" data-aos="fade-down" data-aos-delay="80">
                    <h2 class="ip-title">How We Streamline Your Accounting & Tax Support</h2>
                    <p class="ip-sub">A simple 4-step framework to consolidate multi-country entity operations and eliminate administrative friction.</p>
                </div>

                <div class="process-steps">
                    <div class="gem-div-anim" data-aos="fade-up" data-aos-delay="0">
                        <div class="step-item">
                            <div class="step-number">01</div>
                            <h3>Understand Your Finance Setup</h3>
                            <p>
                            We learn about your entities, reporting cycles, jurisdictions, finance team, and appointed advisers.
                            </p>
                        </div>
                    </div>

                    <div class="gem-div-anim" data-aos="fade-up" data-aos-delay="100">
                        <div class="step-item">
                            <div class="step-number">02</div>
                            <h3>Organize Records & Timelines</h3>
                            <p>
                            We coordinate document lists, reporting dates, and information responsibilities across the relevant entities.
                            </p>
                        </div>
                    </div>

                    <div class="gem-div-anim" data-aos="fade-up" data-aos-delay="200">
                        <div class="step-item">
                            <div class="step-number">03</div>
                            <h3>Coordinate with Professionals</h3>
                            <p>
                            We help route records and follow-up requests between your business and appointed accounting, audit, and tax professionals.
                            </p>
                        </div>
                    </div>

                    <div class="gem-div-anim" data-aos="fade-up" data-aos-delay="300">
                        <div class="step-item">
                            <div class="step-number">04</div>
                            <h3>Maintain Ongoing Administration</h3>
                            <p>
                            We support orderly records and continued coordination as reporting periods and requirements progress.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php } ?>

    <!-- Governance CTA Section (Bootstrap 5 + AOS) -->
    <section class="governance-cta-section bg-white overflow-hidden pt-4 pt-lg-5" aria-labelledby="governance-cta-heading">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <!-- Left Content -->
                <div class="col-12 col-lg-6 pb-4 pb-lg-5" data-aos="fade-right" data-aos-duration="750">
                    <h2 id="governance-cta-heading" class="governance-heading fw-semibold mb-3">
                    Our Accounting & Tax Services
                    </h2>
                    <p class="governance-copy mb-2">
                        Bring financial record coordination, reporting administration, and adviser communication into a clear process.
                    </p>
                    <p class="governance-copy mb-2">
                        Partner with Devotion Global CSP to organize accounting information and coordinate tax administration across your operational territories.
                    </p>
                    <a href="#contact" class="btn governance-btn rounded-pill px-4 py-2 text-white">
                        Speak with a CSP Advisor
                    </a>
                </div>

                <!-- Right Illustration -->
                <div class="col-12 col-lg-6 align-self-end" data-aos="fade-left" data-aos-duration="750" data-aos-delay="120">
                    <div class="governance-media-wrap text-center text-lg-end">
                    <img
                        src="<?= $img; ?>/optimize-your-global-entity-today.png"
                        alt="3D calculator, tax and accounting blocks, and folders on a pedestal"
                        class="img-fluid governance-img d-block ms-lg-auto"
                    />
                    </div>
                </div>
            </div>
        </div>

        <style>
            .governance-cta-section {
                border-top: 1px solid rgba(168, 123, 40, 0.25);
            }

            .governance-heading {
                font-size: clamp(1.75rem, 3.1vw, 2.65rem);
                line-height: 1.2;
                letter-spacing: -0.015em;
                color: #16181a;
            }

            .governance-copy {
                font-size: clamp(1rem, 1.35vw, 1.22rem);
                line-height: 1.55;
                color: #8c9196;
                font-weight: 400;
            }

            .governance-btn {
                background-color: #a87c29;
                border-color: #a87c29;
                font-size: 0.95rem;
                font-weight: 500;
                transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
            }

            .governance-btn:hover,
            .governance-btn:focus-visible {
                background-color: #8f671e;
                border-color: #8f671e;
                color: #ffffff;
                transform: translateY(-1px);
            }

            .governance-img {
                max-height: 410px;
                width: auto;
                object-fit: contain;
            }
        </style>
    </section>

    <!-- Banner Section Only (Bootstrap 5 + AOS) -->
    <section class="standing-banner-section position-relative overflow-hidden text-white" aria-labelledby="standing-banner-heading">
        <div class="container position-relative z-1 py-4 py-md-5">
            <div class="row align-items-center g-4">
            <div class="col-12 col-lg-5" data-aos="fade-right" data-aos-duration="700">
                <h2 id="standing-banner-heading" class="standing-banner-title fw-semibold mb-0">
                Maintain good standing<br />with these simple steps
                </h2>
            </div>

            <div class="col-12 col-lg-7" data-aos="fade-left" data-aos-duration="700" data-aos-delay="120">
                <div class="standing-banner-pill px-4 py-3 px-md-5 py-md-4">
                <p class="standing-banner-copy mb-0">
                    With inclusive accounting &amp; tax works, our Certified tax accountants will make sure your
                    company's financials are properly prepared &amp; strategized to your best interests. Have a
                    peace of mind that your company's legal obligations will be duly fulfilled.
                </p>
                </div>
            </div>
            </div>
        </div>
        <style>
            .standing-banner-section {
                background-color: #2f3538;
                background-image:
                linear-gradient(90deg, rgba(25, 29, 32, 0.72) 0%, rgba(33, 38, 41, 0.8) 55%, rgba(25, 29, 32, 0.8) 100%),
                url("<?= $img; ?>/maintain-good-standing-simple-steps.png");
                background-size: cover;
                background-position: center;
                min-height: 210px;
                display: flex;
                align-items: center;
            }

            .standing-banner-title {
                font-size: clamp(1.75rem, 2.9vw, 2.5rem);
                line-height: 1.18;
                letter-spacing: -0.015em;
                text-shadow: 0 1px 10px rgba(0, 0, 0, 0.25);
            }

            .standing-banner-pill {
                background-color: rgba(215, 217, 218, 0.52);
                backdrop-filter: blur(4px);
                -webkit-backdrop-filter: blur(4px);
                border-radius: 25px;
            }

            .standing-banner-copy {
                font-size: clamp(0.9rem, 1.1vw, 1rem);
                line-height: 1.5;
                color: #252729;
                font-weight: 400;
            }

            @media (max-width: 991.98px) {
                .standing-banner-pill {
                    border-radius: 25px;
                }
            }
        </style>
    </section>

    <!-- Steps Section Only (Bootstrap 5 + AOS) -->
    <section class="standing-steps-only position-relative overflow-hidden py-5" aria-label="Onboarding steps">
        <!-- Decorative Constellation / Network SVG (Top Right) -->
        <svg
            class="standing-network-svg position-absolute d-none d-md-block"
            viewBox="0 0 560 280"
            aria-hidden="true"
            data-aos="fade-in"
            data-aos-duration="900"
        >
            <g stroke="rgba(120, 126, 132, 0.34)" stroke-width="1" fill="none">
            <line x1="12" y1="10" x2="55" y2="115" />
            <line x1="145" y1="0" x2="175" y2="120" />
            <line x1="175" y1="120" x2="265" y2="35" />
            <line x1="175" y1="120" x2="230" y2="210" />
            <line x1="265" y1="35" x2="365" y2="18" />
            <line x1="265" y1="35" x2="325" y2="145" />
            <line x1="265" y1="35" x2="385" y2="165" />
            <line x1="365" y1="18" x2="475" y2="95" />
            <line x1="365" y1="18" x2="385" y2="165" />
            <line x1="475" y1="95" x2="545" y2="45" />
            <line x1="475" y1="95" x2="515" y2="210" />
            <line x1="385" y1="165" x2="515" y2="210" />
            <line x1="385" y1="165" x2="445" y2="265" />
            <line x1="325" y1="145" x2="385" y2="165" />
            </g>
            <g fill="rgba(90, 96, 102, 0.65)">
            <circle cx="12" cy="10" r="2.5" />
            <circle cx="55" cy="115" r="3" />
            <circle cx="175" cy="120" r="3.5" />
            <circle cx="265" cy="35" r="3" />
            <circle cx="365" cy="18" r="2.5" />
            <circle cx="325" cy="145" r="2.5" />
            <circle cx="385" cy="165" r="3.5" />
            <circle cx="475" cy="95" r="3.5" />
            <circle cx="545" cy="45" r="2.5" />
            <circle cx="515" cy="210" r="3" />
            </g>
        </svg>

        <div class="container position-relative z-1 py-2 py-md-3">
            <div class="row g-4 g-xl-5">
                <!-- Step 01 -->
                <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="50">
                    <div class="step-card">
                    <div class="step-meta text-uppercase mb-2">
                        <span class="step-star" aria-hidden="true">&#9733;</span> START &rarr;
                    </div>
                    <h3 class="step-heading fw-medium mb-3">Step 01</h3>
                    <div class="step-progress step-progress-1 mb-3" aria-hidden="true"></div>
                    <p class="step-text mb-0">
                        You provide us with basic information about your business and its financial
                        health to help us create tailored solutions.
                    </p>
                    </div>
                </div>

                <!-- Step 02 -->
                <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="150">
                    <div class="step-card">
                    <div class="step-meta text-uppercase mb-2">PAYMENT &rarr;</div>
                    <h3 class="step-heading fw-medium mb-3">Step 02</h3>
                    <div class="step-progress step-progress-2 mb-3" aria-hidden="true"></div>
                    <p class="step-text mb-0">
                        We issue an invoice and collect payment through your preferred payment method.
                    </p>
                    </div>
                </div>

                <!-- Step 03 -->
                <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="250">
                    <div class="step-card">
                    <div class="step-meta text-uppercase mb-2">SUBMISSION &rarr;</div>
                    <h3 class="step-heading fw-medium mb-3">Step 03</h3>
                    <div class="step-progress step-progress-3 mb-3" aria-hidden="true"></div>
                    <p class="step-text mb-0">
                        You submit the required documents as per our instructions. Our team reviews
                        them and identifies any missing information.
                    </p>
                    </div>
                </div>

                <!-- Step 04 -->
                <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="350">
                    <div class="step-card">
                        <div class="step-meta text-uppercase mb-2">
                            <span class="step-star" aria-hidden="true">&#9733;</span> FILING DUTIES &rarr;
                        </div>
                        <h3 class="step-heading fw-medium mb-3">Step 04</h3>
                        <div class="step-progress step-progress-4 mb-3" aria-hidden="true"></div>
                        <p class="step-text mb-0">
                            We prepare reports, provide financial advice, finalize accounts, and submit the
                            necessary documents to the relevant authorities.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <style>
            .standing-steps-only{
                background-color: #f1f2f6;
            }

            .standing-network-svg {
                top: -12px;
                right: -18px;
                width: clamp(280px, 42vw, 560px);
                height: auto;
                pointer-events: none;
            }

            .step-meta {
                font-size: 0.78rem;
                font-weight: 500;
                letter-spacing: 0.06em;
                color: #7c8288;
            }

            .step-star {
                color: #f4d000;
                margin-right: 3px;
            }

            .step-heading {
                font-size: 1.35rem;
                line-height: 1.25;
                color: #14171a;
            }

            .step-progress {
                height: 11px;
                width: 100%;
                border-radius: 999px;
            }

            .step-progress-1 {
                background-color: #a97f2c;
            }

            .step-progress-2 {
                background-color: #d7a64c;
            }

            .step-progress-3 {
                background-color: #e4c425;
            }

            .step-progress-4 {
                background-color: #b13d27;
            }

            .step-text {
                font-size: 0.8rem !important;
                line-height: 1.5;
                color: #7a8086;
            }
        </style>
    </section>


    <!-- 6. GLOBAL REACH (Section AOS: fade-left) -->
    <section class="gem-reach-section position-relative" id="global-reach" data-aos="fade-right" data-aos-duration="700">
        <canvas class="constellation-left-top"></canvas>
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up" data-aos-delay="80">
                <h2 class="ip-title">Global Reach Across Major Financial Hubs</h2>
                <p class="ip-sub">
                  Coordinate accounting and tax administration across key markets with appropriately qualified local professionals.
                </p>
            </div>

            <div class="reach-grid">
                <div class="gem-div-anim" data-aos="zoom-in" data-aos-delay="0">
                    <div class="reach-card">
                        <h3>Asia-Pacific</h3>
                        <p>
                          Coordinate financial information and adviser communication for entities connected to Singapore and Hong Kong.
                        </p>
                    </div>
                </div>

                <div class="gem-div-anim" data-aos="zoom-in" data-aos-delay="120">
                    <div class="reach-card">
                        <h3>Europe & Indian Ocean</h3>
                        <p>
                          Support accounting and tax administration coordination involving the United Kingdom and Mauritius.
                        </p>
                    </div>
                </div>

                <div class="gem-div-anim" data-aos="zoom-in" data-aos-delay="240">
                    <div class="reach-card">
                        <h3>Middle East & South Asia</h3>
                        <p>
                          Coordinate records and professional liaison for business activities connected to the UAE and India.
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
                        Clear records.
                        <span>Better visibility.</span>
                    </h2>

                    <p class="gem-governance-panel__lead"
                      data-aos="fade-up" data-aos-duration="600" data-aos-delay="180">
                        Accounting and tax administration across jurisdictions depends on accurate information, organized supporting documents, and timely coordination with qualified professionals.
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
                            <h3>Financial records</h3>
                            <p>
                              Keep accounting documents and supporting information organized for review.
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
                            <h3>Reporting timelines</h3>
                            <p>
                              Track information requests, reporting dates, and responsibilities across entities.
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
                            <h3>Professional coordination</h3>
                            <p>
                              Coordinate with appointed accountants, auditors, and tax advisers in each relevant jurisdiction.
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
</main>


<?php include ROOT_PATH . '/elements/footer.php'; ?>
