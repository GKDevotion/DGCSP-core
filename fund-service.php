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
            background-image: url('<?= $img; ?>/global-presence-our-expertise-header-banner.png?v=.FILE_VERSISON; ?>');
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
                    Protect operating capital, client settlementsand multi-jurisdictional reserves with segregated accounts, multi-signature governanceand continuous compliance monitoring across international markets.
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
            color: #000000;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .sec-why-csp .csp-item:hover .csp-icon,
        .sec-why-csp .csp-item:focus-within .csp-icon {
            color: #ab8139;
            transform: scale(1.05);
        }

        .sec-why-csp .csp-icon svg {
            width: 46px;
            height: 46px;
            display: block;
            color: inherit;
            stroke-width: 1;
        }

        /* Filled SVGs in this section: override hardcoded #000 / black fills */
        .sec-why-csp .csp-icon svg path {
            fill: currentColor;
            /* stroke: currentColor; */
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
                    <svg width="62" height="60" viewBox="0 0 62 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M61.1675 24.5805C60.9251 22.3541 59.0049 20.925 56.823 20.9314L43.1069 20.9952L43.0942 4.21053C43.0942 1.99043 41.1548 0 38.8964 0L4.40836 0.012759C1.76721 0.012759 -0.012691 2.437 6.81515e-05 4.91228L0.076623 23.2153L0.102142 25.7161C0.121281 27.866 1.93946 29.7608 4.07662 29.7289L6.70501 29.6906L6.71777 36.2233C6.71777 36.7464 7.04313 37.2057 7.44504 37.3908C7.88524 37.5949 8.54871 37.5949 8.89321 37.2185L11.0176 34.8772L15.764 29.5247L17.9076 29.4928L17.9203 47.7831C17.9203 49.7927 19.6875 51.6236 21.7034 51.6236H38.6476L43.4514 51.6172L46.1883 54.5455L50.6221 59.2217C51.1707 59.7959 51.9873 59.9809 52.6444 59.4705C52.957 59.2345 53.1612 58.8517 53.1612 58.4306V51.6172L57.5439 51.5789C59.5535 51.4386 61.0718 49.697 61.1931 47.7065L61.1803 24.5614L61.1675 24.5805ZM17.9395 24.7975L17.9267 27.1069L15.1197 27.1388C14.7433 27.1388 14.3988 27.3748 14.1564 27.6491L9.18667 33.3014L9.16753 28.3955C9.16753 27.7321 8.59975 27.2408 7.96179 27.2217L4.40198 27.311C3.23452 27.3429 2.53914 26.4817 2.53914 25.3844L2.50725 4.79745C2.50725 3.6555 3.18348 2.48166 4.46578 2.47528H38.6986C39.5982 2.47528 40.5232 3.13876 40.5296 4.11483L40.5487 20.9888L22.201 21.0016C19.9299 20.8549 18.0671 22.5391 17.9395 24.7911V24.7975ZM57.0846 49.1675H51.9809C51.3494 49.1675 50.6667 49.5885 50.6604 50.3222L50.6285 55.6491L44.9953 49.6332C44.7018 49.3206 44.3765 49.1994 43.9299 49.1994H21.9395C21.1356 49.1994 20.3382 48.4785 20.3382 47.6619V24.8995C20.3382 24.0319 21.1739 23.3365 22.0096 23.3365H56.9443C57.7927 23.3684 58.4116 23.9107 58.6157 24.74L58.654 47.5152C58.654 48.3764 57.9395 49.1675 57.0846 49.1675Z" />
                        <path d="M31.3493 32.925C29.4227 32.925 27.8661 34.488 27.8661 36.4082C27.8661 38.3285 29.4291 39.8915 31.3493 39.8915C33.2696 39.8915 34.8326 38.3285 34.8326 36.4082C34.8326 34.488 33.2696 32.925 31.3493 32.925ZM31.3493 37.933C30.5072 37.933 29.8246 37.2503 29.8246 36.4082C29.8246 35.5661 30.5072 34.8835 31.3493 34.8835C32.1914 34.8835 32.8741 35.5661 32.8741 36.4082C32.8741 37.2503 32.1914 37.933 31.3493 37.933Z" />
                        <path d="M47.5982 32.925C45.6715 32.925 44.1085 34.488 44.1085 36.4146C44.1085 38.3413 45.6715 39.9043 47.5982 39.9043C49.5248 39.9043 51.0878 38.3413 51.0878 36.4146C51.0878 34.488 49.5248 32.925 47.5982 32.925ZM47.5982 37.9457C46.756 37.9457 46.0671 37.2631 46.0671 36.4146C46.0671 35.5661 46.7497 34.8835 47.5982 34.8835C48.4466 34.8835 49.1293 35.5661 49.1293 36.4146C49.1293 37.2631 48.4466 37.9457 47.5982 37.9457Z" />
                        <path d="M39.4769 32.925C37.5566 32.925 35.9937 34.4816 35.9937 36.4082C35.9937 38.3349 37.5503 39.8915 39.4769 39.8915C41.4035 39.8915 42.9602 38.3349 42.9602 36.4082C42.9602 34.4816 41.4035 32.925 39.4769 32.925ZM39.4769 37.9393C38.6348 37.9393 37.9522 37.2567 37.9522 36.4146C37.9522 35.5725 38.6348 34.8899 39.4769 34.8899C40.319 34.8899 41.0016 35.5725 41.0016 36.4146C41.0016 37.2567 40.319 37.9393 39.4769 37.9393Z" />
                        <path d="M21.5439 16.3763C22.6185 16.3763 23.4897 15.5052 23.4897 14.4306C23.4897 13.356 22.6185 12.4848 21.5439 12.4848C20.4693 12.4848 19.5981 13.356 19.5981 14.4306C19.5981 15.5052 20.4693 16.3763 21.5439 16.3763Z" />
                        <path d="M13.3079 16.37C14.379 16.37 15.2473 15.5017 15.2473 14.4306C15.2473 13.3595 14.379 12.4912 13.3079 12.4912C12.2368 12.4912 11.3685 13.3595 11.3685 14.4306C11.3685 15.5017 12.2368 16.37 13.3079 16.37Z" />
                        <path d="M29.7736 16.37C30.8447 16.37 31.713 15.5017 31.713 14.4306C31.713 13.3595 30.8447 12.4912 29.7736 12.4912C28.7025 12.4912 27.8342 13.3595 27.8342 14.4306C27.8342 15.5017 28.7025 16.37 29.7736 16.37Z" />
                    </svg>
                </div>
                <h3 class="csp-item-title">Global asset-specific specialised expertise</h3>
                <p class="csp-item-desc">Supporting asset managers with tailored solutions across asset classes, investment vehiclesand jurisdictions, including PE, VC, real estate, infrastructure and fund of funds.</p>
            </div>

            <!-- 2. Full service solutions provider for asset managers -->
            <div class="csp-item">
                <div class="csp-icon" aria-hidden="true">
                    <svg width="57" height="58" viewBox="0 0 57 58" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M50.6214 41.872L50.5919 35.3807L50.5329 20.4037L50.5211 15.1163C53.0409 14.6088 55.065 12.9034 56.0386 10.5783C57.2071 7.79892 56.6583 4.58281 54.5811 2.40529C52.9819 0.69397 50.7453 -0.202999 48.379 0.0389464C45.0213 0.381211 42.2772 2.9659 41.6281 6.24692L32.7646 6.27052L15.0672 6.35904C14.6305 3.65633 12.7953 1.41981 10.2578 0.457925C8.44614 -0.232505 6.45747 -0.120384 4.69303 0.664464C1.70707 2.02762 -0.128179 5.12571 0.196382 8.39493C0.520943 11.6818 2.9168 14.3846 6.1152 15.0809L6.16831 30.6126L6.20372 41.8779C2.53913 42.6214 -0.0750694 45.9024 0.00164506 49.626C0.048854 51.8035 1.03434 53.8512 2.59814 55.3029C5.21233 57.6515 9.00085 57.9053 11.8806 55.8871C13.6922 54.6184 14.8843 52.6238 15.1675 50.3696L28.3093 50.405L41.457 50.4345C41.7225 52.6297 42.8556 54.5771 44.5846 55.8812C46.7975 57.5453 49.689 57.8404 52.2088 56.6897C54.4335 55.6688 56.015 53.6447 56.5697 51.2311C57.5493 46.9764 54.8525 42.7748 50.6037 41.8838L50.6214 41.872ZM49.0576 1.8919C52.2088 1.8919 54.764 4.44708 54.764 7.59828C54.764 10.7495 52.2088 13.3047 49.0576 13.3047C45.9064 13.3047 43.3512 10.7495 43.3512 7.59828C43.3512 4.44708 45.9064 1.8919 49.0576 1.8919ZM41.5101 8.20609C41.6694 10.2361 42.5959 12.0772 44.1125 13.3991C45.3399 14.4672 46.8329 15.1281 48.4911 15.2343L48.5265 26.1042L48.5383 27.2667L35.8214 27.3965C35.6149 25.8799 34.9363 24.4991 33.8918 23.3838C32.7056 22.1386 31.1772 21.3243 29.4482 21.0823L29.3951 8.22379L41.5101 8.20609ZM15.138 8.2415L27.4831 8.2297L27.4949 21.0882C24.2139 21.5485 21.5997 24.086 21.0627 27.3611L8.18059 27.485L8.13338 15.2166C9.89782 15.1104 11.4734 14.3846 12.7481 13.1984C14.123 11.9061 14.961 10.1653 15.1321 8.2533L15.138 8.2415ZM1.97852 7.58647C1.97852 4.44708 4.5219 1.9037 7.66129 1.9037C10.8007 1.9037 13.3441 4.44708 13.3441 7.58647C13.3441 10.7259 10.8007 13.2692 7.66129 13.2692C4.5219 13.2692 1.97852 10.7259 1.97852 7.58647ZM7.62589 55.2262C4.43929 55.2262 1.84869 52.6415 1.84869 49.449C1.84869 46.2565 4.43338 43.6718 7.62589 43.6718C10.8184 43.6718 13.4031 46.2565 13.4031 49.449C13.4031 52.6415 10.8184 55.2262 7.62589 55.2262ZM21.0391 48.4399L15.1911 48.4517C14.7662 44.9051 11.8629 42.0195 8.2514 41.7421L8.2396 40.2078L8.19829 29.3085L20.9801 29.22C21.287 32.6721 23.9956 35.5814 27.4772 36.0004V48.4281L21.0332 48.4399H21.0391ZM22.715 28.5413C22.715 25.3842 25.2702 22.8291 28.4273 22.8291C31.5844 22.8291 34.1396 25.3842 34.1396 28.5413C34.1396 31.6984 31.5844 34.2536 28.4273 34.2536C25.2702 34.2536 22.715 31.6984 22.715 28.5413ZM29.5544 48.4281L29.5131 35.9945C32.9122 35.4811 35.55 32.7134 35.8745 29.2377L48.5383 29.1374L48.5678 41.748C47.0571 41.8602 45.6881 42.4031 44.4961 43.3C42.8674 44.5511 41.7874 46.3686 41.4747 48.4222H29.5485L29.5544 48.4281ZM49.093 55.3501C45.8651 55.3501 43.2509 52.7359 43.2509 49.508C43.2509 46.2801 45.8651 43.6659 49.093 43.6659C52.3209 43.6659 54.9351 46.2801 54.9351 49.508C54.9351 52.7359 52.3209 55.3501 49.093 55.3501Z" />
                    </svg>
                </div>
                <h3 class="csp-item-title">Full service solutions provider for asset managers</h3>
                <p class="csp-item-desc">Simplify fund operations and modernise processes with our comprehensive fund services and integrated platform for incentive compensation.</p>
            </div>

            <!-- 3. Technology solutions -->
            <div class="csp-item">
                <div class="csp-icon" aria-hidden="true">
                    <svg width="53" height="53" viewBox="0 0 53 53" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2.19584 21.8656C1.11252 22.0413 0.274494 22.9099 0.137672 23.9989C-0.0442336 25.6482 -0.0460648 27.3125 0.132353 28.9623C0.256705 30.0681 1.09987 30.9571 2.19759 31.1397L5.00832 31.5999C5.54793 33.8983 6.45886 36.0934 7.70508 38.0985L6.05066 40.4093C5.3914 41.3031 5.40736 42.5264 6.08955 43.4029C6.61608 44.0471 7.17637 44.6631 7.76786 45.2482C8.31027 45.7915 8.90996 46.3374 9.62991 46.9424C10.4994 47.6111 11.706 47.625 12.5908 46.9768L14.913 45.3109C16.9162 46.557 19.1091 47.4681 21.4055 48.0085L21.8666 50.8237C22.0419 51.9074 22.9106 52.7459 23.9999 52.8828C24.5034 52.9393 25.0148 52.979 25.5298 53.0002H25.6048C26.0652 52.9999 26.5079 52.8228 26.8415 52.5055C27.1883 52.1742 27.384 51.715 27.3829 51.2353V44.1563C27.3777 43.2104 26.631 42.435 25.686 42.3941C17.2314 41.9527 10.6026 34.9688 10.6026 26.5027C10.6026 18.0365 17.2314 11.0526 25.686 10.6112C26.6325 10.5697 27.3796 9.792 27.3829 8.84454V1.76914C27.3843 1.28891 27.1882 0.829349 26.8405 0.498064C26.4934 0.157536 26.0197 -0.02219 25.534 0.00248847C25.02 0.0228068 24.5103 0.0598682 23.9873 0.112888C22.8987 0.253198 22.0342 1.0968 21.8673 2.18161L21.4071 4.99409C19.1107 5.53492 16.9178 6.44637 14.9147 7.69268L12.5925 6.03023C11.6994 5.37717 10.4812 5.39662 9.60951 6.07793C8.96909 6.6022 8.35614 7.15908 7.7731 7.74657C7.17218 8.33397 6.60649 8.95634 6.07891 9.61036C5.40492 10.481 5.38765 11.6923 6.03653 12.5819L7.70159 14.9068C6.45642 16.9118 5.54671 19.1066 5.00832 21.4046L2.19584 21.8656ZM6.60632 22.3585C7.11986 19.8636 8.10508 17.4898 9.50896 15.3644C9.71014 15.0587 9.70203 14.6607 9.48864 14.3635L7.47381 11.5502C7.28755 11.3044 7.28214 10.9662 7.46056 10.7145C7.94471 10.1145 8.46418 9.54374 9.01609 9.00526C9.55222 8.46373 10.1153 7.94949 10.7032 7.46473C10.9563 7.27183 11.307 7.27183 11.5601 7.46473L14.3691 9.48052C14.6666 9.69338 15.0646 9.7007 15.3699 9.49909C17.4935 8.09468 19.866 7.10911 22.3597 6.59557C22.7182 6.52171 22.994 6.23429 23.0531 5.87301L23.6087 2.4713C23.6486 2.16617 23.8829 1.92288 24.1864 1.87151C24.6536 1.82294 25.1271 1.7885 25.6165 1.76905L25.5971 8.84533C16.1928 9.32564 8.8157 17.0934 8.82093 26.51C8.82607 35.9265 16.2117 43.6862 25.6165 44.1562L25.6041 51.2351C25.1298 51.2157 24.6599 51.1786 24.1962 51.1265C23.8913 51.0819 23.6524 50.8416 23.6096 50.5364L23.0531 47.1329C22.994 46.7716 22.7182 46.4843 22.3597 46.4104C19.866 45.8964 17.4935 44.9106 15.3699 43.506C15.0644 43.3045 14.6665 43.3123 14.3691 43.5254L11.5575 45.543C11.3176 45.7294 10.9845 45.7384 10.735 45.565C10.0858 45.0183 9.52309 44.5051 9.01609 43.9988C8.47447 43.4637 7.96058 42.9012 7.47643 42.3135C7.28589 42.059 7.28589 41.7094 7.47643 41.4549L9.48952 38.6441C9.70264 38.3468 9.7104 37.9488 9.50896 37.6433C8.10499 35.5183 7.11977 33.1447 6.60632 30.65C6.53254 30.2918 6.24556 30.0161 5.88462 29.9566L2.48379 29.3992C2.16724 29.3469 1.9242 29.0902 1.88932 28.7712C1.7239 27.2518 1.72564 25.7189 1.89464 24.2C1.93859 23.8949 2.17858 23.6552 2.48379 23.6117L5.88367 23.0552C6.24599 22.9959 6.53368 22.7185 6.60632 22.3585Z" />
                        <path d="M50.3496 23.852C49.2306 23.8566 48.2352 24.5637 47.8621 25.6186H27.3831V22.9686H41.5163C42.9799 22.9686 44.1663 21.7822 44.1663 20.3187V15.7396C45.3831 15.3094 46.113 14.0651 45.8947 12.7931C45.6765 11.521 44.5735 10.5912 43.2829 10.5912C41.9923 10.5912 40.8893 11.521 40.6711 12.7931C40.4528 14.0651 41.1827 15.3094 42.3995 15.7396V20.3187C42.3995 20.8065 42.0041 21.2021 41.5162 21.2021H27.3831V18.552H37.0997C37.5875 18.552 37.9829 18.1566 37.9829 17.6687C37.9829 17.1808 37.5875 16.7853 37.0997 16.7853H27.3831V15.0187H32.6831C34.1466 15.0187 35.3331 13.8323 35.3331 12.3686V6.90632C36.5499 6.47615 37.2798 5.23185 37.0616 3.95982C36.8433 2.68778 35.7403 1.75793 34.4497 1.75793C33.1591 1.75793 32.0562 2.68778 31.8379 3.95982C31.6196 5.23185 32.3495 6.47615 33.5664 6.90632V12.3688C33.5664 12.8566 33.1709 13.2522 32.683 13.2522H27.1499C26.846 12.6874 26.2395 12.3529 25.5997 12.3972C18.1559 12.8687 12.3599 19.0434 12.3599 26.5021C12.3599 33.9608 18.1559 40.1355 25.5997 40.607H25.703C26.3064 40.6121 26.8632 40.283 27.1499 39.752H32.683C33.1708 39.752 33.5664 40.1475 33.5664 40.6354V46.0979C32.3495 46.528 31.6196 47.7724 31.8379 49.0444C32.0562 50.3164 33.1591 51.2463 34.4497 51.2463C35.7403 51.2463 36.8433 50.3164 37.0616 49.0444C37.2798 47.7724 36.5499 46.528 35.3331 46.0979V40.6354C35.3331 39.1718 34.1467 37.9854 32.6831 37.9854H27.3831V36.2187H37.0997C37.5875 36.2187 37.9829 35.8232 37.9829 35.3354C37.9829 34.8476 37.5875 34.4521 37.0997 34.4521H27.3831V31.8021H41.5163C42.0042 31.8021 42.3997 32.1976 42.3997 32.6854V37.2645C41.1829 37.6947 40.453 38.939 40.6712 40.211C40.8895 41.4831 41.9925 42.4129 43.2831 42.4129C44.5737 42.4129 45.6766 41.4831 45.8949 40.211C46.1132 38.939 45.3833 37.6947 44.1664 37.2645V32.6854C44.1664 31.2219 42.98 30.0355 41.5165 30.0355H27.3831V27.3853H47.8621C48.3135 28.6525 49.6439 29.3792 50.9542 29.0742C52.2643 28.7691 53.137 27.5295 52.9823 26.1932C52.8275 24.8571 51.6947 23.8496 50.3496 23.852ZM43.283 12.3688C43.7708 12.3688 44.1663 12.7643 44.1663 13.2522C44.1663 13.7401 43.7708 14.1356 43.283 14.1356C42.7952 14.1356 42.3997 13.7401 42.3997 13.2522C42.3997 12.7643 42.7951 12.3688 43.283 12.3688ZM34.4497 3.53557C34.9376 3.53557 35.3331 3.93104 35.3331 4.41894C35.3331 4.90684 34.9376 5.30222 34.4497 5.30222C33.9618 5.30222 33.5665 4.90675 33.5665 4.41894C33.5665 3.93112 33.9618 3.53557 34.4497 3.53557ZM34.4497 49.4685C33.9619 49.4685 33.5665 49.073 33.5665 48.5851C33.5665 48.0972 33.9619 47.7017 34.4497 47.7017C34.9376 47.7017 35.3331 48.0972 35.3331 48.5851C35.3331 49.073 34.9376 49.4685 34.4497 49.4685ZM43.283 40.6352C42.7952 40.6352 42.3997 40.2397 42.3997 39.7518C42.3997 39.2639 42.7952 38.8686 43.283 38.8686C43.7708 38.8686 44.1663 39.264 44.1663 39.7518C44.1663 40.2397 43.7708 40.6352 43.283 40.6352ZM14.1332 26.502C14.1406 20.0178 19.1494 14.6378 25.6165 14.1673V38.8368C19.1494 38.3663 14.1406 32.9861 14.1332 26.502ZM50.3496 27.3853C49.8618 27.3853 49.4662 26.9898 49.4662 26.5019C49.4662 26.014 49.8617 25.6186 50.3496 25.6186C50.8375 25.6186 51.233 26.0141 51.233 26.5019C51.233 26.9897 50.8374 27.3853 50.3496 27.3853Z" />
                    </svg>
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
                        src="<?= $img ?>/why-leading-fund-manager.png?v=<?= FILE_VERSISON ?>"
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
                                Luxembourg, Singaporeand Europe.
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
                data-desc="Accurate daily or monthly valuation checks, fee trackingand clear Net Asset Value reporting.">
                <span class="fs-pillar-icon"><i class="fa-solid fa-calculator"></i></span>
                <span class="fs-pillar-text">Fund Accounting &amp; NAV</span>
            </button>

            <button type="button" class="fs-pillar-btn fs-pos-br" data-aos="fade-left" data-aos-delay="200"
                data-title="Investor Services"
                data-desc="Smooth onboarding, capital calls, distributionsand responsive support for limited partners.">
                <span class="fs-pillar-icon"><i class="fa-solid fa-users"></i></span>
                <span class="fs-pillar-text">Investor Services</span>
            </button>

            <button type="button" class="fs-pillar-btn fs-pos-bottom" data-aos="fade-up" data-aos-delay="250"
                data-title="Compliance & Regulatory Support"
                data-desc="Ongoing KYC/AML screening, filingsand regulatory tracking so funds stay ready for inspections.">
                <span class="fs-pillar-icon"><i class="fa-solid fa-shield-halved"></i></span>
                <span class="fs-pillar-text">Compliance &amp; Regulatory Support</span>
            </button>

            <button type="button" class="fs-pillar-btn fs-pos-bl" data-aos="fade-right" data-aos-delay="200"
                data-title="Financial Reporting"
                data-desc="Clean financial statements, investor updatesand audit-ready records across reporting periods.">
                <span class="fs-pillar-icon"><i class="fa-solid fa-chart-column"></i></span>
                <span class="fs-pillar-text">Financial Reporting</span>
            </button>

            <button type="button" class="fs-pillar-btn fs-pos-tl" data-aos="fade-right" data-aos-delay="150"
                data-title="Fund Governance & Administration"
                data-desc="Board coordination, corporate recordsand day-to-day administrative oversight across jurisdictions.">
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
                <strong>Fund Services</strong> provide comprehensive operational, administrativeand regulatory support to investment funds throughout their lifecycle. From fund establishment and structuring to accounting, investor administrationand regulatory compliance, we help fund managers maintain efficient operations and meet their ongoing obligations across international jurisdictions.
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
                        Anti-Money Laundering screeningand continuous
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
                        wire confirmation follow-upsand dividend payout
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
                        authenticationand statement retrieval.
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
                        subscription trackingand escrow confirmation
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
        background-image: url('<?= $img; ?>/Currency-Coin-Plant-with-Stacked-Savings.png?v=<?= FILE_VERSISON;?>');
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
                Partner with Devotion Global Customer Service Provider for institutional-grade fund administration, secure capital safeguardsand 24/7 LP desk support.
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
