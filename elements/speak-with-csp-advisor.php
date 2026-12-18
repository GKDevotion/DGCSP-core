<!-- GLOBAL ENTITY GOVERNANCE CTA — ALTERNATE EDITORIAL LAYOUT -->
<section class="gem-governance-panel" id="contact" aria-labelledby="gem-governance-panel-title">
    <div class="container">
        <div class="gem-governance-panel__wrap">

            <div class="gem-governance-panel__intro">
                <div class="gem-governance-panel__kicker"
                     data-aos="fade-up" data-aos-duration="550">
                    <span class="gem-governance-panel__kicker-line"></span>
                    <span>Global entity governance</span>
                </div>

                <h2 id="gem-governance-panel-title"
                    data-aos="fade-up" data-aos-duration="650" data-aos-delay="90">
                    Clarity across borders.
                    <span>Confidence in every entity.</span>
                </h2>

                <p class="gem-governance-panel__lead"
                   data-aos="fade-up" data-aos-duration="600" data-aos-delay="180">
                    Managing entities across jurisdictions takes more than keeping a calendar.
                    It takes clear records, accountable oversight and consistent attention to
                    local obligations.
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
                        <h3>Entity records</h3>
                        <p>Maintain accurate corporate information and keep key documents organised.</p>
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
                        <h3>Statutory obligations</h3>
                        <p>Stay attentive to filing dates, annual returns and jurisdictional requirements.</p>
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
                        <h3>Local governance</h3>
                        <p>Coordinate oversight with the rules and practices of each operating territory.</p>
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
