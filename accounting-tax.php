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

    <!-- 2. WHAT IS GLOBAL ENTITY MANAGEMENT (Section AOS: zoom-in) -->
    <section class="ip-about">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <style>
                        /* Accounting illustration: reveal diagram items and their connectors in sequence */
                        .accounting-animation {
                            position: relative;
                            width: 100%;
                            max-width: 650px;
                            aspect-ratio: 2048 / 1366;
                            margin: 0 auto;
                            isolation: isolate;
                        }

                        .accounting-step {
                            position: absolute;
                            inset: 0;
                            display: block;
                            width: 100%;
                            height: 100%;
                            object-fit: fill;
                            opacity: 0;
                            pointer-events: none;
                            will-change: opacity;
                        }

                        /* Main diagram labels / icons */
                        .step-report      { clip-path: inset(21% 65% 62% 1%); }
                        .step-audit       { clip-path: inset(2% 39% 82% 28%); }
                        .step-calculation { clip-path: inset(21% 0% 62% 56%); }
                        .step-accounting  { clip-path: inset(44% 25% 40% 27%); }
                        .step-balance     { clip-path: inset(62% 66% 17% 0%); }
                        .step-analyze     { clip-path: inset(63% 0% 17% 63%); }
                        .step-consult     { clip-path: inset(78% 34% 1% 30%); }

                        /* Connector segments are separate layers, so they appear between their related items. */
                        .line-report      { clip-path: inset(28% 57% 44% 34%); }
                        .line-audit       { clip-path: inset(14% 48% 43% 48%); }
                        .line-calculation { clip-path: inset(33% 13% 43% 84%); }
                        .line-balance     { clip-path: inset(51% 72% 29% 17%); }
                        .line-analyze     { clip-path: inset(51% 8% 29% 73%); }
                        .line-consult     { clip-path: inset(60% 48% 13% 50%); }

                        .accounting-animation.is-visible .accounting-step {
                            animation: accountingReveal .65s ease-out forwards;
                        }

                        /* Nodes and connectors alternate to follow the hand-drawn workflow. */
                        .accounting-animation.is-visible .step-report      { animation-delay: .15s; }
                        .accounting-animation.is-visible .line-report      { animation-delay: .30s; }
                        .accounting-animation.is-visible .step-audit       { animation-delay: .45s; }
                        .accounting-animation.is-visible .line-audit       { animation-delay: .60s; }
                        .accounting-animation.is-visible .step-calculation { animation-delay: .75s; }
                        .accounting-animation.is-visible .line-calculation { animation-delay: .90s; }
                        .accounting-animation.is-visible .step-accounting  { animation-delay: 1.05s; }
                        .accounting-animation.is-visible .line-balance     { animation-delay: 1.20s; }
                        .accounting-animation.is-visible .step-balance     { animation-delay: 1.35s; }
                        .accounting-animation.is-visible .line-analyze     { animation-delay: 1.50s; }
                        .accounting-animation.is-visible .step-analyze     { animation-delay: 1.65s; }
                        .accounting-animation.is-visible .line-consult     { animation-delay: 1.80s; }
                        .accounting-animation.is-visible .step-consult     { animation-delay: 1.95s; }

                        @keyframes accountingReveal {
                            from { opacity: 0; }
                            to   { opacity: 1; }
                        }

                        @media (max-width: 767px) {
                            .accounting-animation { max-width: 100%; }
                        }

                        @media (prefers-reduced-motion: reduce) {
                            .accounting-step {
                                animation: none !important;
                                opacity: 1;
                            }
                        }
                    </style>

                    <div class="accounting-animation" data-accounting-animation>
                        <!-- 1. Report -->
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step step-report" alt="" aria-hidden="true">
                        <!-- 2. Report connector -->
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step line-report" alt="" aria-hidden="true">
                        <!-- 3. Audit -->
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step step-audit" alt="" aria-hidden="true">
                        <!-- 4. Audit connector -->
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step line-audit" alt="" aria-hidden="true">
                        <!-- 5. Calculation -->
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step step-calculation" alt="" aria-hidden="true">
                        <!-- 6. Calculation connector -->
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step line-calculation" alt="" aria-hidden="true">
                        <!-- 7. Main accounting node -->
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step step-accounting" alt="" aria-hidden="true">
                        <!-- 8-13. Branch connectors and their nodes -->
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step line-balance" alt="" aria-hidden="true">
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step step-balance" alt="" aria-hidden="true">
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step line-analyze" alt="" aria-hidden="true">
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step step-analyze" alt="" aria-hidden="true">
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step line-consult" alt="" aria-hidden="true">
                        <img src="<?= $img ?>/accounting-sketch.webp" class="accounting-step step-consult" alt="" aria-hidden="true">
                    </div>

                    <script>
                        (function () {
                            const diagrams = document.querySelectorAll('[data-accounting-animation]');
                            if (!diagrams.length) return;

                            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                                diagrams.forEach((diagram) => diagram.classList.add('is-visible'));
                                return;
                            }

                            if (!('IntersectionObserver' in window)) {
                                diagrams.forEach((diagram) => diagram.classList.add('is-visible'));
                                return;
                            }

                            const observer = new IntersectionObserver((entries) => {
                                entries.forEach((entry) => {
                                    if (entry.isIntersecting) {
                                        entry.target.classList.add('is-visible');
                                    } else {
                                        entry.target.classList.remove('is-visible');
                                    }
                                });
                            }, { threshold: 0.25 });

                            diagrams.forEach((diagram) => observer.observe(diagram));
                        })();
                    </script>
                </div>

                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="150">
                    <h2 class="ip-title">What are Global Accounting &amp; Corporate Tax Services?</h2>
                    <span class="ip-line"></span>
                    <p>
                        Accounting and tax services help businesses organize financial information, maintain accounting records, and coordinate tax-related requirements. Devotion Global CSP can support administrative coordination and connect your business with qualified local professionals. Accounting judgments, tax advice, tax calculations, and filings should be handled or approved by appropriately qualified professionals in each jurisdiction.
                    </p>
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
                <h2 class="ip-title">Core Accounting & Tax Services</h2>
                <p class="ip-sub">An integrated suite of legal entity management solutions designed for international businesses and holding operations.</p>
            </div>

            <div class="ip-services-grid">
                <div class="ip-service-item ip-service-item--company" data-aos="fade-up" data-aos-delay="0">
                    <article class="ip-card" itemscope itemtype="https://schema.org/Service">
                        <div class="ip-card__head">
                            <h3 class="ip-card__title" itemprop="name">Bookkeeping Coordination</h3>
                            <img src="<?= $img ?>/company-corporation.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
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
                            <img src="<?= $img ?>/global-business.svg" alt="" class="ip-card__icon" width="76" height="76" loading="lazy" decoding="async">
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
                            <img src="<?= $img ?>/registered.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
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
                            <img src="<?= $img ?>/corporate-sacratrail.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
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
                            <img src="<?= $img ?>/annual-compliance.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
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
                            <img src="<?= $img ?>/entity-governance.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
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
                            <img src="<?= $img ?>/record-management.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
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
                            <img src="<?= $img ?>/contract_1.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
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
                    <img src="<?= $img ?>/compliance-monitoring.svg" alt="" class="ip-card__icon" width="56" height="56" loading="lazy" decoding="async">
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
            <h2 id="why-csp-heading" class="csp-heading">Why choose Devotion Global CSP ?</h2>

            <div class="csp-grid">
                <!-- 1. Organized financial information -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48">
                            <circle cx="24" cy="24" r="6"></circle>
                            <circle cx="24" cy="8" r="3"></circle>
                            <circle cx="38" cy="16" r="3"></circle>
                            <circle cx="38" cy="32" r="3"></circle>
                            <circle cx="24" cy="40" r="3"></circle>
                            <circle cx="10" cy="32" r="3"></circle>
                            <circle cx="10" cy="16" r="3"></circle>
                            <line x1="24" y1="11" x2="24" y2="18"></line>
                            <line x1="35.4" y1="17.5" x2="29.2" y2="21"></line>
                            <line x1="35.4" y1="30.5" x2="29.2" y2="27"></line>
                            <line x1="24" y1="37" x2="24" y2="30"></line>
                            <line x1="12.6" y1="30.5" x2="18.8" y2="27"></line>
                            <line x1="12.6" y1="17.5" x2="18.8" y2="21"></line>
                        </svg>
                    </div>
                    <h3 class="csp-item-title">Organized financial information</h3>
                    <p class="csp-item-desc">
                      Keep accounting documents, supporting records, and requests easier to locate and review.
                    </p>
                </div>

                <!-- 2. Clear coordination with advisers -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48">
                            <rect x="11" y="11" width="26" height="26" rx="2"></rect>
                            <circle cx="11" cy="11" r="3.5" fill="#ffffff"></circle>
                            <circle cx="37" cy="11" r="3.5" fill="#ffffff"></circle>
                            <circle cx="37" cy="37" r="3.5" fill="#ffffff"></circle>
                            <circle cx="11" cy="37" r="3.5" fill="#ffffff"></circle>
                            <circle cx="24" cy="24" r="3.5" fill="#ffffff"></circle>
                            <line x1="24" y1="11" x2="24" y2="20.5"></line>
                            <line x1="24" y1="27.5" x2="24" y2="37"></line>
                            <line x1="11" y1="24" x2="20.5" y2="24"></line>
                            <line x1="27.5" y1="24" x2="37" y2="24"></line>
                        </svg>
                    </div>
                    <h3 class="csp-item-title">Clear coordination with advisers</h3>
                    <p class="csp-item-desc">
                      Connect your business with appointed accountants, auditors, and tax professionals.
                    </p>
                </div>

                <!-- 3. Cross-border administrative support -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48">
                            <path d="M8 14L18 10L30 15L40 11V35L30 39L18 34L8 38V14Z"></path>
                            <line x1="18" y1="10" x2="18" y2="34"></line>
                            <line x1="30" y1="15" x2="30" y2="39"></line>
                            <path d="M24 27C24 27 19.5 21.5 19.5 18C19.5 15.5 21.5 13.5 24 13.5C26.5 13.5 28.5 15.5 28.5 18C28.5 21.5 24 27 24 27Z" fill="#ffffff"></path>
                            <circle cx="24" cy="18" r="1.5"></circle>
                        </svg>
                    </div>
                    <h3 class="csp-item-title">Cross-border administrative support</h3>
                    <p class="csp-item-desc">
                      Coordinate information across entities and jurisdictions through a consistent process.
                    </p>
                </div>

                <!-- 4. Visibility of key dates -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48">
                            <rect x="8" y="10" width="32" height="28" rx="3"></rect>
                            <line x1="8" y1="16" x2="40" y2="16"></line>
                            <circle cx="13" cy="13" r="1" fill="currentColor"></circle>
                            <circle cx="17" cy="13" r="1" fill="currentColor"></circle>
                            <circle cx="21" cy="13" r="1" fill="currentColor"></circle>
                            <circle cx="24" cy="23" r="3"></circle>
                            <path d="M18.5 31C18.5 28.2 21 26.5 24 26.5C27 26.5 29.5 28.2 29.5 31"></path>
                        </svg>
                    </div>
                    <h3 class="csp-item-title">Visibility of key dates</h3>
                    <p class="csp-item-desc">
                      Track reporting timelines and information requests with clear responsibilities.
                    </p>
                </div>

                <!-- 5. Support shaped around your business -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48">
                            <ellipse cx="24" cy="24" rx="15" ry="6.5" transform="rotate(-35 24 24)"></ellipse>
                            <ellipse cx="24" cy="24" rx="15" ry="6.5" transform="rotate(35 24 24)"></ellipse>
                            <circle cx="24" cy="21.5" r="2.8"></circle>
                            <path d="M19.5 28.5C19.5 26.3 21.5 24.8 24 24.8C26.5 24.8 28.5 26.3 28.5 28.5"></path>
                        </svg>
                    </div>
                    <h3 class="csp-item-title">Support shaped around your business</h3>
                    <p class="csp-item-desc">
                      Coordinate workflows around your entities, finance teams, and professional providers.
                    </p>
                </div>

                <!-- 6. Ongoing administrative continuity -->
                <div class="csp-item">
                    <div class="csp-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48">
                            <path d="M9 12H31C32.7 12 34 13.3 34 15V25C34 26.7 32.7 28 31 28H17L11 33V28H9C7.3 28 6 26.7 6 25V15C6 13.3 7.3 12 9 12Z"></path>
                            <path d="M17 20H39C40.7 20 42 21.3 42 23V33C42 34.7 40.7 36 39 36H37V41L31 36H17"></path>
                            <circle cx="15" cy="20" r="1.2" fill="currentColor"></circle>
                            <circle cx="20" cy="20" r="1.2" fill="currentColor"></circle>
                            <circle cx="25" cy="20" r="1.2" fill="currentColor"></circle>
                        </svg>
                    </div>
                    <h3 class="csp-item-title">Ongoing administrative continuity</h3>
                    <p class="csp-item-desc">
                      Know which documents, actions, and follow-ups are outstanding at each stage.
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
                    <p class="stat-desc">Annual reporting cycles coordinated</p>
                </div>
            </div>
        </div>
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
                <h2 id="bottom-banner-heading">Our Accounting & Tax Services</h2>
                <p class="mb-2">
                  Bring financial record coordination, reporting administration, and adviser communication into a clear process.
                </p>
                <p>
                  Partner with Devotion Global CSP to organize accounting information and coordinate tax administration across your operational territories.
                </p>
                <a href="#contact" class="btn-pill">Speak with a CSP Advisor</a>
            </div>
        </div>
    </section>

</main>


<?php include ROOT_PATH . '/elements/footer.php'; ?>
