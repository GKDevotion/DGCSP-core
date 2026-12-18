<?php 
require_once __DIR__ . '/config.php';
include ROOT_PATH . '/elements/header.php';

$img = BASE_URL . BASE_FOLDER . '/assets/images/about-us';
$obj = BASE_URL . BASE_FOLDER . '/assets/images/objects';
?>

<section id="aboutHeroBanner" class="devotion-banner-section">
    <style>
        /* ================= MAIN BANNER SECTION (UPGRADED THEME) ================= */
        .devotion-banner-section {
            position: relative;
            /* background: var(--golden-gradient-background); */
            padding: 4.5rem 0 0 0;
            overflow: hidden;
            /* font-family: var(--font-family), 'Poppins', sans-serif; */
        }
    
        /* Subtle Ambient Gold Glow */
        .devotion-banner-section::before {
            content: "";
            position: absolute;
            top: -120px;
            right: -120px;
            width: 440px;
            height: 440px;
            border-radius: 50%;
            /* background: radial-gradient(circle, var(--overlay-gold) 0%, transparent 70%); */
            pointer-events: none;
            z-index: 0;
        }
    
        /* Vertical Rotated "ABOUT US" Watermark on Left Edge */
        .devotion-side-label {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%) rotate(-90deg);
            transform-origin: center;
            font-size: 3.15rem;
            font-weight: 800;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: transparent;
            -webkit-text-stroke: 1.25px var(--gold-border);
            user-select: none;
            pointer-events: none;
            z-index: 1;
            line-height: 1;
        }
    
        .devotion-banner-section .container {
            position: relative;
            z-index: 2;
        }
    
        /* Left Column Typography & CTAs */
        .devotion-kicker-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: var(--white);
            border: 1px solid var(--gold-border);
            color: var(--dark-gold);
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            padding: 0.38rem 0.85rem;
            border-radius: 999px;
            margin-bottom: 1.15rem;
            box-shadow: var(--shadow-sm);
        }
    
        .devotion-kicker-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: var(--gold-primary);
        }
    
        .devotion-hero-title {
            font-size: clamp(36px, 3.95vw, 49px);
            font-weight: 500;
            line-height: 1.15;
            letter-spacing: -0.8px;
            color: var(--brand-dark);
            margin-bottom: 1.45rem;
        }
    
        .devotion-hero-title .devotion-hero-gold {
            display: block;
            color: var(--gold-primary);
        }
    
        .devotion-hero-copy {
            font-size: 0.99rem;
            line-height: 1.68;
            color: var(--text-dark);
            max-width: 480px;
            margin-bottom: 1.1rem;
        }
    
        .devotion-hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-top: 1.8rem;
        }
    
        .devotion-btn-navy {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: var(--navy);
            color: var(--white);
            font-weight: 600;
            font-size: 0.92rem;
            padding: 0.76rem 1.45rem;
            border-radius: 8px;
            text-decoration: none;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }
    
        .devotion-btn-navy:hover {
            background-color: var(--brand-dark);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
    
        .devotion-link-underline {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-weight: 700;
            font-size: 0.92rem;
            color: var(--navy);
            text-decoration: none;
            padding-bottom: 0.25rem;
            border-bottom: 1.5px solid var(--gold-primary);
            transition: var(--transition);
        }
    
        .devotion-link-underline:hover {
            color: var(--dark-gold);
            border-bottom-color: var(--dark-gold);
        }
    
        /* Right Column Framed Map Panel */
        .devotion-map-panel {
            position: relative;
            padding: 1.4rem 1.55rem 1.55rem;
            transition: var(--transition);
        }
    
        /* Corner Gold Brackets */
        .devotion-map-panel::before,
        .devotion-map-panel::after {
            content: "";
            position: absolute;
            width: 48px;
            height: 48px;
            pointer-events: none;
            z-index: 3;
            transition: var(--transition);
        }
    
        .devotion-map-panel::before {
            top: -10px;
            left: -10px;
            border-top: 2.5px solid var(--gold-primary);
            border-left: 2.5px solid var(--gold-primary);
            border-top-left-radius: 14px;
        }
    
        .devotion-map-panel::after {
            bottom: -10px;
            right: -10px;
            border-bottom: 2.5px solid var(--gold-primary);
            border-right: 2.5px solid var(--gold-primary);
            border-bottom-right-radius: 14px;
        }
    
        .devotion-map-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            padding-bottom: 0.7rem;
            margin-bottom: 0.55rem;
            border-bottom: 1px solid var(--gold-border);
        }
    
        .devotion-map-eyebrow-wrap {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
    
        .devotion-map-eyebrow {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold-primary);
        }
    
        .devotion-focus-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            background-color: var(--gold-light);
            border: 1px solid var(--gold-border);
            color: var(--dark-gold);
            font-size: 0.74rem;
            font-weight: 600;
            padding: 0.16rem 0.6rem;
            border-radius: 999px;
        }
    
        .devotion-map-clock {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--brand-dark);
            font-variant-numeric: tabular-nums;
        }
    
        /* World Map SVG Container */
        .devotion-map-canvas {
            position: relative;
            width: 100%;
            height: 252px;
            border-radius: 12px;
            background-color: var(--white);
            border: 1px solid rgba(163, 130, 64, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.9rem;
            overflow: hidden;
        }
    
        .devotion-world-svg {
            width: 100%;
            height: 100%;
            display: block;
        }
    
        .devotion-reset-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 4;
            background-color: rgba(255, 255, 255, 0.92);
            border: 1px solid var(--gold-border);
            color: var(--navy);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            cursor: pointer;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }
    
        .devotion-reset-btn:hover {
            background-color: var(--gold-light);
            border-color: var(--gold-primary);
            color: var(--dark-gold);
        }
    
        /* Route Arcs */
        .devotion-route-arc {
            fill: none;
            stroke: var(--gold-primary);
            stroke-width: 1.45;
            stroke-dasharray: 3.5 3.5;
            opacity: 0.72;
            transition: var(--transition);
        }
    
        .devotion-route-arc.is-active-route {
            stroke: var(--dark-gold);
            stroke-width: 2.1;
            stroke-dasharray: none;
            opacity: 1;
        }
    
        /* Waypoint Dots */
        .devotion-waypoint-dot {
            fill: var(--gold-primary);
        }
    
        /* Country Markers */
        .devotion-pin-group {
            cursor: pointer;
            transition: var(--transition);
        }
    
        .devotion-pin-outer {
            fill: var(--white);
            stroke: var(--navy);
            stroke-width: 2.2;
            transition: var(--transition);
        }
    
        .devotion-pin-inner {
            fill: var(--navy);
            transition: var(--transition);
        }
    
        .devotion-pin-halo {
            fill: var(--gold-primary);
            opacity: 0;
            transform-box: fill-box;
            transform-origin: center;
            transition: var(--transition);
        }
    
        .devotion-pin-label {
            font-family: var(--font-family), 'Poppins', sans-serif;
            font-size: 11px;
            font-weight: 700;
            fill: var(--navy);
            opacity: 0;
            pointer-events: none;
            transition: var(--transition);
        }
    
        /* Active Focused Country Tag on Map */
        .devotion-pin-group.is-focused .devotion-pin-halo {
            opacity: 0.28;
            animation: devotionPulseRing 1.9s infinite ease-out;
        }
    
        .devotion-pin-group.is-focused .devotion-pin-outer {
            fill: var(--white);
            stroke: var(--gold-primary);
            stroke-width: 2.8;
        }
    
        .devotion-pin-group.is-focused .devotion-pin-inner {
            fill: var(--gold-primary);
        }
    
        .devotion-pin-group.is-focused .devotion-pin-label,
        .devotion-pin-group:hover .devotion-pin-label {
            opacity: 1;
            fill: var(--dark-gold);
        }
    
        @keyframes devotionPulseRing {
            0% {
                transform: scale(0.95);
                opacity: 0.38;
            }
            70% {
                transform: scale(1.7);
                opacity: 0.08;
            }
            100% {
                transform: scale(1.8);
                opacity: 0;
            }
        }
    
        /* Country Selector Pills */
        .devotion-country-pills {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.65rem 0.75rem;
        }
    
        .devotion-country-btn {
            background-color: var(--white);
            color: var(--brand-dark);
            border: 1px solid var(--brand-grey);
            border-radius: 999px;
            padding: 0.5rem 0.9rem;
            font-size: 0.84rem;
            font-weight: 500;
            line-height: 1.25;
            cursor: pointer;
            transition: var(--transition);
            white-space: nowrap;
        }
    
        .devotion-country-btn:hover {
            border-color: var(--gold-primary);
            color: var(--dark-gold);
            background-color: var(--gold-light);
            transform: translateY(-1px);
        }
    
        .devotion-country-btn.active {
            background-color: var(--navy);
            border-color: var(--navy);
            color: var(--white);
            font-weight: 600;
            box-shadow: var(--shadow-sm);
        }
    
        /* Responsive Breakpoints */
        @media (max-width: 1199.98px) {
            .devotion-side-label {
                display: none;
            }
        }
    
        @media (max-width: 991.98px) {
            .devotion-banner-section {
                padding: 3rem 0 3.5rem;
            }
            .devotion-hero-copy {
                max-width: 100%;
            }
        }
    
        @media (max-width: 575.98px) {
            .devotion-map-panel {
                padding: 1.1rem 1rem 1.25rem;
            }
            .devotion-map-canvas {
                height: 215px;
            }
            .devotion-country-pills {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.55rem;
            }
            .devotion-country-btn {
                font-size: 0.8rem;
                padding: 0.45rem 0.65rem;
            }
        }
    </style>

    <div class="devotion-side-label" aria-hidden="true">ABOUT US</div>

    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">

            <!-- Left Column -->
            <div class="col-lg-5" data-aos="fade-right" data-aos-duration="800">
                <div class="devotion-kicker-badge">
                    <span class="devotion-kicker-dot"></span>
                    Global Corporate Advisory
                </div>

                <h1 class="devotion-hero-title">
                    Devotion
                    <span class="devotion-hero-gold">Global CSP</span>
                </h1>

                <p class="devotion-hero-copy">
                    We help founders, investors and established companies set up and run businesses across borders.
                </p>

                <p class="devotion-hero-copy">
                    Our team brings company formation, banking support and compliance together. From choosing a market to filing your first annual return, you know who to contact and what comes next.
                </p>

                <div class="devotion-hero-actions">
                    <a href="#ourStorySection" class="devotion-btn-navy">
                        Our Story <span aria-hidden="true">&#8599;</span>
                    </a>
                    <a href="#servicesSection" class="devotion-link-underline">
                        Explore Our Services <span aria-hidden="true">&#8599;</span>
                    </a>
                </div>
            </div>

            <!-- Right Column: Interactive Map & Country Switcher -->
            <div class="col-lg-7" data-aos="fade-left" data-aos-duration="800" data-aos-delay="120">
                <div class="devotion-map-panel">

                    <div class="devotion-map-topbar">
                        <div class="devotion-map-eyebrow-wrap">
                            <span class="devotion-map-eyebrow">OUR MARKETS</span>
                            <span id="devotionFocusChip" class="devotion-focus-chip">Focused: Dubai · UAE</span>
                        </div>
                        <span id="devotionCityClock" class="devotion-map-clock">Dubai &middot; 13:29</span>
                    </div>

                    <div class="devotion-map-canvas">
                        <button type="button" id="devotionResetZoom" class="devotion-reset-btn" title="Reset World View">
                            Reset View
                        </button>

                        <svg id="devotionWorldMap" class="devotion-world-svg" viewBox="0 0 820 400" role="img" aria-label="Interactive Global Markets Map">
                            <defs>
                                <pattern id="devotionDotPattern" width="6" height="6" patternUnits="userSpaceOnUse">
                                    <circle cx="2.2" cy="2.2" r="1.45" fill="#9aa5b4" />
                                </pattern>
                                <clipPath id="devotionContinentsClip">
                                    <path d="M55,48 L195,42 L238,76 L210,126 L166,158 L142,196 L116,184 L96,136 L52,92 Z" />
                                    <path d="M242,24 L315,20 L294,68 L252,66 Z" />
                                    <path d="M178,208 L234,218 L278,256 L256,328 L212,384 L192,374 L196,294 L164,244 Z" />
                                    <path d="M358,64 L448,54 L468,96 L444,136 L382,142 L352,118 Z" />
                                    <path d="M352,154 L438,154 L476,198 L462,286 L418,336 L388,326 L376,256 L336,214 Z" />
                                    <path d="M482,276 L496,278 L490,318 L476,314 Z" />
                                    <path d="M454,56 L685,52 L732,104 L705,176 L646,214 L596,212 L568,258 L544,216 L498,194 L456,158 Z" />
                                    <path d="M604,226 L644,234 L662,274 L632,282 L608,254 Z" />
                                    <path d="M634,296 L718,292 L734,344 L682,368 L632,346 Z" />
                                </clipPath>
                            </defs>

                            <rect x="0" y="0" width="820" height="400" fill="url(#devotionDotPattern)" clip-path="url(#devotionContinentsClip)" />

                            <g id="devotionRoutesLayer">
                                <path id="route-uk" class="devotion-route-arc" d="M 382 106 Q 438 66 498 158" />
                                <path id="route-india" class="devotion-route-arc" d="M 498 158 Q 528 142 554 186" />
                                <path id="route-sg" class="devotion-route-arc" d="M 498 158 Q 565 144 618 242" />
                                <path id="route-hk" class="devotion-route-arc" d="M 498 158 Q 576 112 652 152" />
                                <path id="route-mu" class="devotion-route-arc" d="M 498 158 Q 504 228 504 294" />
                            </g>

                            <g id="devotionWaypointsLayer">
                                <circle class="devotion-waypoint-dot" cx="442" cy="84" r="3.6" />
                                <circle class="devotion-waypoint-dot" cx="524" cy="146" r="3.2" />
                                <circle class="devotion-waypoint-dot" cx="578" cy="176" r="3.2" />
                                <circle class="devotion-waypoint-dot" cx="626" cy="134" r="3.2" />
                                <circle class="devotion-waypoint-dot" cx="502" cy="236" r="3.6" />
                            </g>

                            <g id="devotionPinsLayer">
                                <g class="devotion-pin-group is-focused" data-country="uae" tabindex="0" role="button" aria-label="Focus UAE on map">
                                    <circle class="devotion-pin-halo" cx="498" cy="158" r="14" />
                                    <circle class="devotion-pin-outer" cx="498" cy="158" r="8.5" />
                                    <circle class="devotion-pin-inner" cx="498" cy="158" r="4.5" />
                                    <text class="devotion-pin-label" x="512" y="162">UAE</text>
                                </g>

                                <g class="devotion-pin-group" data-country="uk" tabindex="0" role="button" aria-label="Focus United Kingdom on map">
                                    <circle class="devotion-pin-halo" cx="382" cy="106" r="14" />
                                    <circle class="devotion-pin-outer" cx="382" cy="106" r="8.5" />
                                    <circle class="devotion-pin-inner" cx="382" cy="106" r="4.5" />
                                    <text class="devotion-pin-label" x="396" y="110">UK</text>
                                </g>

                                <g class="devotion-pin-group" data-country="india" tabindex="0" role="button" aria-label="Focus India on map">
                                    <circle class="devotion-pin-halo" cx="554" cy="186" r="14" />
                                    <circle class="devotion-pin-outer" cx="554" cy="186" r="8.5" />
                                    <circle class="devotion-pin-inner" cx="554" cy="186" r="4.5" />
                                    <text class="devotion-pin-label" x="568" y="190">India</text>
                                </g>

                                <g class="devotion-pin-group" data-country="singapore" tabindex="0" role="button" aria-label="Focus Singapore on map">
                                    <circle class="devotion-pin-halo" cx="618" cy="242" r="14" />
                                    <circle class="devotion-pin-outer" cx="618" cy="242" r="8.5" />
                                    <circle class="devotion-pin-inner" cx="618" cy="242" r="4.5" />
                                    <text class="devotion-pin-label" x="632" y="246">Singapore</text>
                                </g>

                                <g class="devotion-pin-group" data-country="mauritius" tabindex="0" role="button" aria-label="Focus Mauritius on map">
                                    <circle class="devotion-pin-halo" cx="504" cy="294" r="14" />
                                    <circle class="devotion-pin-outer" cx="504" cy="294" r="8.5" />
                                    <circle class="devotion-pin-inner" cx="504" cy="294" r="4.5" />
                                    <text class="devotion-pin-label" x="518" y="298">Mauritius</text>
                                </g>

                                <g class="devotion-pin-group" data-country="hongkong" tabindex="0" role="button" aria-label="Focus Hong Kong on map">
                                    <circle class="devotion-pin-halo" cx="652" cy="152" r="14" />
                                    <circle class="devotion-pin-outer" cx="652" cy="152" r="8.5" />
                                    <circle class="devotion-pin-inner" cx="652" cy="152" r="4.5" />
                                    <text class="devotion-pin-label" x="666" y="156">Hong Kong</text>
                                </g>
                            </g>
                        </svg>
                    </div>

                    <div class="devotion-country-pills" role="group" aria-label="Select Global Market">
                        <button type="button" class="devotion-country-btn active" data-country="uae">UAE</button>
                        <button type="button" class="devotion-country-btn" data-country="uk">United Kingdom</button>
                        <button type="button" class="devotion-country-btn" data-country="india">India</button>
                        <button type="button" class="devotion-country-btn" data-country="singapore">Singapore</button>
                        <button type="button" class="devotion-country-btn" data-country="mauritius">Mauritius</button>
                        <button type="button" class="devotion-country-btn" data-country="hongkong">Hong Kong</button>
                    </div>

                </div>
            </div>

        </div>
    </div>
    
    <script>
        (function () {
            const defaultViewBox = { x: 250, y: 35, w: 510, h: 330 };
            const marketConfig = {
                uae: {
                    city: 'Dubai',
                    label: 'UAE',
                    timeZone: 'Asia/Dubai',
                    fallbackTime: '13:29',
                    focusBox: { x: 315, y: 60, w: 410, h: 265 }
                },
                uk: {
                    city: 'London',
                    label: 'United Kingdom',
                    timeZone: 'Europe/London',
                    fallbackTime: '09:32',
                    focusBox: { x: 275, y: 42, w: 355, h: 230 }
                },
                india: {
                    city: 'Mumbai',
                    label: 'India',
                    timeZone: 'Asia/Kolkata',
                    fallbackTime: '14:59',
                    focusBox: { x: 385, y: 82, w: 365, h: 236 }
                },
                singapore: {
                    city: 'Singapore',
                    label: 'Singapore',
                    timeZone: 'Asia/Singapore',
                    fallbackTime: '17:29',
                    focusBox: { x: 420, y: 105, w: 350, h: 226 }
                },
                mauritius: {
                    city: 'Port Louis',
                    label: 'Mauritius',
                    timeZone: 'Indian/Mauritius',
                    fallbackTime: '13:29',
                    focusBox: { x: 345, y: 112, w: 360, h: 232 }
                },
                hongkong: {
                    city: 'Hong Kong',
                    label: 'Hong Kong',
                    timeZone: 'Asia/Hong_Kong',
                    fallbackTime: '17:29',
                    focusBox: { x: 435, y: 78, w: 355, h: 230 }
                }
            };
    
            const svgEl = document.getElementById('devotionWorldMap');
            const buttons = document.querySelectorAll('.devotion-country-btn');
            const pins = document.querySelectorAll('.devotion-pin-group');
            const routes = document.querySelectorAll('.devotion-route-arc');
            const clockEl = document.getElementById('devotionCityClock');
            const chipEl = document.getElementById('devotionFocusChip');
            const resetBtn = document.getElementById('devotionResetZoom');
    
            let currentCountry = 'uae';
            let animFrameId = null;
    
            function animateViewBox(targetBox) {
                if (!svgEl) return;
                const parts = svgEl.getAttribute('viewBox').split(/\s+/).map(Number);
                const start = { x: parts[0], y: parts[1], w: parts[2], h: parts[3] };
                const duration = 420;
                const startTime = performance.now();
    
                if (animFrameId) cancelAnimationFrame(animFrameId);
    
                function step(now) {
                    const elapsed = now - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const ease = 1 - Math.pow(1 - progress, 3);
    
                    const x = start.x + (targetBox.x - start.x) * ease;
                    const y = start.y + (targetBox.y - start.y) * ease;
                    const w = start.w + (targetBox.w - start.w) * ease;
                    const h = start.h + (targetBox.h - start.h) * ease;
    
                    svgEl.setAttribute('viewBox', `${x.toFixed(1)} ${y.toFixed(1)} ${w.toFixed(1)} ${h.toFixed(1)}`);
    
                    if (progress < 1) {
                        animFrameId = requestAnimationFrame(step);
                    }
                }
    
                animFrameId = requestAnimationFrame(step);
            }
    
            function getFormattedCityTime(countryKey) {
                const info = marketConfig[countryKey] || marketConfig.uae;
                try {
                    const now = new Date();
                    const formatted = new Intl.DateTimeFormat('en-GB', {
                        timeZone: info.timeZone,
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    }).format(now);
                    return `${info.city} \u00B7 ${formatted}`;
                } catch (err) {
                    return `${info.city} \u00B7 ${info.fallbackTime}`;
                }
            }
    
            function updateActiveRoutes(countryKey) {
                routes.forEach((arc) => arc.classList.remove('is-active-route'));
                if (countryKey === 'uk') {
                    document.getElementById('route-uk')?.classList.add('is-active-route');
                } else if (countryKey === 'india') {
                    document.getElementById('route-india')?.classList.add('is-active-route');
                } else if (countryKey === 'singapore') {
                    document.getElementById('route-sg')?.classList.add('is-active-route');
                } else if (countryKey === 'hongkong') {
                    document.getElementById('route-hk')?.classList.add('is-active-route');
                } else if (countryKey === 'mauritius') {
                    document.getElementById('route-mu')?.classList.add('is-active-route');
                }
            }
    
            function focusCountry(countryKey, zoomToRegion = true) {
                const info = marketConfig[countryKey];
                if (!info) return;
                currentCountry = countryKey;
    
                buttons.forEach((btn) => {
                    btn.classList.toggle('active', btn.dataset.country === countryKey);
                });
    
                pins.forEach((pin) => {
                    pin.classList.toggle('is-focused', pin.dataset.country === countryKey);
                });
    
                updateActiveRoutes(countryKey);
    
                if (chipEl) {
                    chipEl.textContent = `Focused: ${info.city} · ${info.label}`;
                }
    
                if (clockEl) {
                    clockEl.textContent = getFormattedCityTime(countryKey);
                }
    
                if (zoomToRegion) {
                    animateViewBox(info.focusBox);
                }
            }
    
            buttons.forEach((btn) => {
                btn.addEventListener('click', function () {
                    focusCountry(this.dataset.country, true);
                });
            });
    
            pins.forEach((pin) => {
                pin.addEventListener('click', function () {
                    focusCountry(this.dataset.country, true);
                });
                pin.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        focusCountry(this.dataset.country, true);
                    }
                });
            });
    
            resetBtn?.addEventListener('click', function () {
                animateViewBox(defaultViewBox);
            });
    
            focusCountry(currentCountry, false);
            if (svgEl) {
                svgEl.setAttribute('viewBox', `${defaultViewBox.x} ${defaultViewBox.y} ${defaultViewBox.w} ${defaultViewBox.h}`);
            }
    
            setInterval(() => {
                if (clockEl) {
                    clockEl.textContent = getFormattedCityTime(currentCountry);
                }
            }, 30000);
        })();
    </script>

    <div id="aboutStatsBelt" class="devotion-stats-belt">
        <style>
            /* ================= STATS BELT SECTION ================= */
            .devotion-stats-belt {
                position: relative;
                padding: 2rem 0;
                overflow: hidden;
                background-color: #ab8139;
                margin-top: 2.5rem;
            }

            .devotion-stat-card {
                position: relative;
                background-color: var(--white);
                border: 1px solid var(--gold-border);
                border-radius: 14px;
                padding: 1.45rem 1.15rem 1.35rem;
                text-align: center;
                height: 100%;
                box-shadow: var(--shadow-sm);
                transition: var(--transition);
                overflow: hidden;
            }

            .devotion-stat-card:hover {
                transform: translateY(-4px);
                border-color: var(--gold-primary);
                box-shadow: var(--shadow-md);
            }

            /* Subtle Top Gold Accent Tab */
            .devotion-stat-card::before {
                content: "";
                position: absolute;
                top: 0;
                left: 50%;
                transform: translateX(-50%);
                width: 34px;
                height: 3px;
                background-color: var(--navy);
                border-bottom-left-radius: 4px;
                border-bottom-right-radius: 4px;
            }

            .devotion-stat-number {
                position: relative;
                z-index: 1;
                font-size: clamp(1.75rem, 2.5vw, 2.25rem);
                font-weight: 800;
                line-height: 1.15;
                letter-spacing: -0.02em;
                color: var(--brand-dark);
                margin-bottom: 0.4rem;
                font-variant-numeric: tabular-nums;
            }

            .devotion-stat-suffix {
                color: var(--gold-primary);
                font-weight: 800;
            }

            .devotion-stat-label {
                position: relative;
                z-index: 1;
                font-size: 0.86rem;
                font-weight: 500;
                line-height: 1.4;
                color: var(--text-muted);
                margin: 0;
            }

            @media (max-width: 575.98px) {
                .devotion-stat-card {
                    padding: 1.2rem 0.85rem 1.1rem;
                }
                .devotion-stat-label {
                    font-size: 0.78rem;
                }
            }
        </style>

        <div class="container">
            <div class="row g-3 g-lg-4">

                <!-- Stat 1 -->
                <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-duration="700" data-aos-delay="50">
                    <div class="devotion-stat-card">
                        <div class="devotion-stat-number">
                            <span class="devotion-count-val" data-target="15" data-decimals="0" data-comma="false">0</span><span class="devotion-stat-suffix">+</span>
                        </div>
                        <p class="devotion-stat-label">Years of experience</p>
                    </div>
                </div>

                <!-- Stat 2 -->
                <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-duration="700" data-aos-delay="150">
                    <div class="devotion-stat-card">
                        <div class="devotion-stat-number">
                            <span class="devotion-count-val" data-target="120000" data-decimals="0" data-comma="true">0</span><span class="devotion-stat-suffix">+</span>
                        </div>
                        <p class="devotion-stat-label">Clients worldwide</p>
                    </div>
                </div>

                <!-- Stat 3 -->
                <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-duration="700" data-aos-delay="250">
                    <div class="devotion-stat-card">
                        <div class="devotion-stat-number">
                            <span class="devotion-count-val" data-target="99.8" data-decimals="1" data-comma="false">0.0</span><span class="devotion-stat-suffix">%</span>
                        </div>
                        <p class="devotion-stat-label">Client satisfaction</p>
                    </div>
                </div>

                <!-- Stat 4 -->
                <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-duration="700" data-aos-delay="350">
                    <div class="devotion-stat-card">
                        <div class="devotion-stat-number">
                            <span class="devotion-count-val" data-target="40" data-decimals="0" data-comma="false">0</span><span class="devotion-stat-suffix">+</span>
                        </div>
                        <p class="devotion-stat-label">Strategic locations</p>
                    </div>
                </div>

            </div>
        </div>

        <script>
            (function () {
                const beltEl = document.getElementById('aboutStatsBelt');
                if (!beltEl) return;

                const counterEls = beltEl.querySelectorAll('.devotion-count-val');
                let hasAnimated = false;

                function formatStatValue(num, decimals, useComma) {
                    const fixed = decimals > 0 ? num.toFixed(decimals) : Math.round(num).toString();
                    if (!useComma) return fixed;
                    const parts = fixed.split('.');
                    parts[0] = Number(parts[0]).toLocaleString('en-US');
                    return parts.join('.');
                }

                function animateCounter(el, duration) {
                    const target = parseFloat(el.dataset.target || '0');
                    const decimals = parseInt(el.dataset.decimals || '0', 10);
                    const useComma = el.dataset.comma === 'true';
                    const startTime = performance.now();

                    function tick(now) {
                        const elapsed = now - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        const current = target * eased;

                        el.textContent = formatStatValue(current, decimals, useComma);

                        if (progress < 1) {
                            requestAnimationFrame(tick);
                        } else {
                            el.textContent = formatStatValue(target, decimals, useComma);
                        }
                    }

                    requestAnimationFrame(tick);
                }

                function runAllCounters() {
                    if (hasAnimated) return;
                    hasAnimated = true;
                    counterEls.forEach((el, idx) => {
                        setTimeout(() => animateCounter(el, 1500), idx * 90);
                    });
                }

                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                runAllCounters();
                                observer.disconnect();
                            }
                        });
                    }, { threshold: 0.2 });

                    observer.observe(beltEl);
                } else {
                    runAllCounters();
                }
            })();
        </script>
    </div>
</section>

<!-- ================= OUR STORY & WAVE TIMELINE SECTION ================= -->
<section id="ourStorySection" class="devotion-story-wave-sec">
    <style>
        /* ================= OUR STORY & WAVE TIMELINE SECTION ================= */
        .devotion-story-wave-sec {
            position: relative;
            background-color: #f1f2f6;
            padding: 4.75rem 0 5.25rem;
            font-family: var(--font-family), 'Poppins', sans-serif;
            overflow: hidden;
        }
    
        .devotion-story-wave-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold-primary);
            margin-bottom: 0.85rem;
        }
    
        .devotion-story-wave-eyebrow::before {
            content: "";
            width: 34px;
            height: 1.5px;
            background-color: var(--gold-primary);
        }
    
        .devotion-story-wave-title {
            font-size: clamp(36px, 3.95vw, 49px);
            font-weight: 500;
            line-height: 1.15;
            letter-spacing: -0.8px;
            color: var(--brand-dark);
            margin-bottom: 1.45rem;
        }
    
        .devotion-story-wave-title .devotion-story-wave-gold {
            color: var(--gold-primary);
        }
    
        .devotion-story-wave-copy-box {
            border-left: 2.5px solid var(--gold-primary);
            padding-left: 1.35rem;
        }
    
        .devotion-story-wave-para {
            font-size: 0.96rem;
            line-height: 1.72;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }
    
        .devotion-story-wave-para:last-child {
            margin-bottom: 0;
        }
    
        /* Desktop Alternating Sine-Wave Timeline (4 Milestones: 2011, 2015, 2020, Today) */
        .devotion-wave-stage {
            position: relative;
            min-height: 410px;
        }
    
        .devotion-wave-svg {
            position: absolute;
            top: 108px;
            left: 0;
            width: 100%;
            height: 195px;
            z-index: 1;
            pointer-events: none;
        }
    
        .devotion-wave-line-base {
            fill: none;
            stroke: var(--brand-grey);
            stroke-width: 2.5;
            stroke-linecap: round;
        }
    
        .devotion-wave-line-active {
            fill: none;
            stroke: var(--gold-primary);
            stroke-width: 2.75;
            stroke-linecap: round;
            transition: stroke-dashoffset 0.45s cubic-bezier(0.4, 0, 0.2, 1);
        }
    
        .devotion-wave-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            align-items: stretch;
            min-height: 410px;
        }
    
        /* Each Column Holds Top Content, Ring + Stem, Bottom Content */
        .devotion-wave-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
            cursor: pointer;
            padding: 0.25rem 0.4rem;
        }
    
        .devotion-wave-slot {
            min-height: 112px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 100%;
            transition: var(--transition);
        }
    
        .devotion-wave-info-box {
            background-color: var(--white);
            border: 1px solid var(--gold-border);
            border-radius: 12px;
            padding: 0.75rem 0.9rem;
            box-shadow: var(--shadow-sm);
            width: 100%;
            transition: var(--transition);
        }
    
        .devotion-wave-col:hover .devotion-wave-info-box,
        .devotion-wave-col.is-active .devotion-wave-info-box {
            border-color: var(--gold-primary);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }
    
        .devotion-wave-heading {
            font-size: 0.96rem;
            font-weight: 700;
            color: var(--brand-dark);
            margin-bottom: 0.28rem;
        }
    
        .devotion-wave-desc {
            font-size: 0.8rem;
            line-height: 1.48;
            color: var(--text-muted);
            margin-bottom: 0;
        }
    
        /* Center Axis containing Ring & Stem */
        .devotion-wave-axis {
            position: relative;
            height: 176px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    
        .devotion-year-ring {
            position: relative;
            z-index: 3;
            width: 92px;
            height: 92px;
            border-radius: 50%;
            background-color: var(--white);
            border: 8px solid var(--gold-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.08rem;
            font-weight: 800;
            color: var(--brand-dark);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }
    
        .devotion-wave-col:hover .devotion-year-ring,
        .devotion-wave-col.is-active .devotion-year-ring {
            transform: scale(1.06);
            border-color: var(--dark-gold);
            background-color: var(--gold-light);
            color: var(--navy);
            box-shadow: var(--shadow-md);
        }
    
        /* Stem Line + Tip Circle */
        .devotion-wave-stem {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            background-color: var(--gold-primary);
            z-index: 2;
            transition: var(--transition);
        }
    
        .devotion-wave-stem::after {
            content: "";
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: var(--white);
            border: 2px solid var(--gold-primary);
        }
    
        /* Odd Columns (2011, 2020): Ring sits ABOVE wave crest, stem drops DOWN to bottom text */
        .devotion-wave-col--up .devotion-year-ring {
            transform: translateY(-24px);
        }
    
        .devotion-wave-col--up:hover .devotion-year-ring,
        .devotion-wave-col--up.is-active .devotion-year-ring {
            transform: translateY(-24px) scale(1.06);
        }
    
        .devotion-wave-col--up .devotion-wave-stem {
            top: 112px;
            height: 54px;
        }
    
        .devotion-wave-col--up .devotion-wave-stem::after {
            bottom: -5px;
        }
    
        /* Even Columns (2015, Today): Ring sits BELOW wave trough, stem rises UP to top text */
        .devotion-wave-col--down .devotion-year-ring {
            transform: translateY(24px);
        }
    
        .devotion-wave-col--down:hover .devotion-year-ring,
        .devotion-wave-col--down.is-active .devotion-year-ring {
            transform: translateY(24px) scale(1.06);
        }
    
        .devotion-wave-col--down .devotion-wave-stem {
            top: 10px;
            height: 54px;
        }
    
        .devotion-wave-col--down .devotion-wave-stem::after {
            top: -5px;
        }
    
        /* Tablet & Mobile Responsive Layout */
        @media (max-width: 991.98px) {
            .devotion-story-wave-sec {
                padding: 3.5rem 0 4rem;
            }
            .devotion-story-wave-copy-box {
                border-left: none;
                border-top: 2px solid var(--gold-border);
                padding-left: 0;
                padding-top: 1.25rem;
            }
            .devotion-wave-stage {
                margin-top: 2.25rem;
                min-height: auto;
            }
            .devotion-wave-svg {
                display: none;
            }
            .devotion-wave-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.25rem;
                min-height: auto;
            }
            .devotion-wave-col {
                background-color: var(--white);
                border: 1px solid var(--gold-border);
                border-radius: var(--card-radius);
                padding: 1.25rem 1rem;
                box-shadow: var(--shadow-sm);
                justify-content: flex-start;
                gap: 0.85rem;
            }
            .devotion-wave-axis {
                height: auto;
                order: -1;
            }
            .devotion-wave-stem {
                display: none;
            }
            .devotion-wave-col--up .devotion-year-ring,
            .devotion-wave-col--down .devotion-year-ring {
                transform: none;
                width: 78px;
                height: 78px;
                border-width: 6px;
                font-size: 1rem;
            }
            .devotion-wave-col--up:hover .devotion-year-ring,
            .devotion-wave-col--down:hover .devotion-year-ring,
            .devotion-wave-col--up.is-active .devotion-year-ring,
            .devotion-wave-col--down.is-active .devotion-year-ring {
                transform: scale(1.05);
            }
            .devotion-wave-slot {
                min-height: auto;
            }
            .devotion-wave-slot--empty {
                display: none;
            }
            .devotion-wave-info-box {
                box-shadow: none;
                border: none;
                background-color: transparent;
                padding: 0;
            }
        }
    
        @media (max-width: 575.98px) {
            .devotion-wave-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }
    </style>
    <div class="container">

        <!-- Top Split: Eyebrow + Headline & Narrative -->
        <div class="row align-items-start g-4 g-lg-5">
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="800">
                <div class="devotion-story-wave-eyebrow">OUR STORY</div>
                <h2 class="devotion-story-wave-title">
                    From the first<br>
                    registration to <span class="devotion-story-wave-gold">the next<br>market</span>
                </h2>
            </div>

            <div class="col-lg-6" data-aos="fade-left" data-aos-duration="800" data-aos-delay="120">
                <div class="devotion-story-wave-copy-box">
                    <p class="devotion-story-wave-para">
                        Devotion began with a practical question. How can an entrepreneur start a company overseas when the registry, bank and local advisers each need different information?
                    </p>
                    <p class="devotion-story-wave-para">
                        We started by helping clients organise their company setup. As they expanded, we built relationships with local partners to coordinate banking, reporting and changes in ownership across markets.
                    </p>
                </div>
            </div>
        </div>

        <!-- Bottom Alternating Wave Timeline -->
        <div id="devotionStoryWaveStage" class="devotion-wave-stage" data-aos="fade-up" data-aos-duration="850" data-aos-delay="180">
            <!-- Smooth Sine Wave Connector -->
            <svg class="devotion-wave-svg" viewBox="0 0 1200 190" preserveAspectRatio="none" aria-hidden="true">
                <path id="devotionWaveBasePath" class="devotion-wave-line-base"
                      d="M 20 95 C 95 165, 195 25, 300 95 C 405 165, 505 25, 600 95 C 695 165, 795 25, 900 95 C 1005 165, 1105 25, 1180 95" />
                <path id="devotionWaveActivePath" class="devotion-wave-line-active"
                      d="M 20 95 C 95 165, 195 25, 300 95 C 405 165, 505 25, 600 95 C 695 165, 795 25, 900 95 C 1005 165, 1105 25, 1180 95" />
            </svg>

            <div class="devotion-wave-grid">

                <!-- 2011 (Ring Up -> Text Below) -->
                <div class="devotion-wave-col devotion-wave-col--up is-active" data-wave-index="0" tabindex="0" role="button" aria-label="2011 Early work">
                    <div class="devotion-wave-slot devotion-wave-slot--empty" aria-hidden="true"></div>
                    <div class="devotion-wave-axis">
                        <div class="devotion-year-ring">2011</div>
                        <span class="devotion-wave-stem" aria-hidden="true"></span>
                    </div>
                    <div class="devotion-wave-slot">
                        <div class="devotion-wave-info-box">
                            <h3 class="devotion-wave-heading">Early work</h3>
                            <p class="devotion-wave-desc">We focused on helping entrepreneurs establish their businesses.</p>
                        </div>
                    </div>
                </div>

                <!-- 2015 (Text Above -> Ring Down) -->
                <div class="devotion-wave-col devotion-wave-col--down" data-wave-index="1" tabindex="0" role="button" aria-label="2015 New markets">
                    <div class="devotion-wave-slot">
                        <div class="devotion-wave-info-box">
                            <h3 class="devotion-wave-heading">New markets</h3>
                            <p class="devotion-wave-desc">We expanded our corporate services into more international markets.</p>
                        </div>
                    </div>
                    <div class="devotion-wave-axis">
                        <span class="devotion-wave-stem" aria-hidden="true"></span>
                        <div class="devotion-year-ring">2015</div>
                    </div>
                    <div class="devotion-wave-slot devotion-wave-slot--empty" aria-hidden="true"></div>
                </div>

                <!-- 2020 (Ring Up -> Text Below) -->
                <div class="devotion-wave-col devotion-wave-col--up" data-wave-index="2" tabindex="0" role="button" aria-label="2020 Local partnerships">
                    <div class="devotion-wave-slot devotion-wave-slot--empty" aria-hidden="true"></div>
                    <div class="devotion-wave-axis">
                        <div class="devotion-year-ring">2020</div>
                        <span class="devotion-wave-stem" aria-hidden="true"></span>
                    </div>
                    <div class="devotion-wave-slot">
                        <div class="devotion-wave-info-box">
                            <h3 class="devotion-wave-heading">Local partnerships</h3>
                            <p class="devotion-wave-desc">We strengthened our network of partners across jurisdictions.</p>
                        </div>
                    </div>
                </div>

                <!-- Today (Text Above -> Ring Down) -->
                <div class="devotion-wave-col devotion-wave-col--down" data-wave-index="3" tabindex="0" role="button" aria-label="Today Ongoing support">
                    <div class="devotion-wave-slot">
                        <div class="devotion-wave-info-box">
                            <h3 class="devotion-wave-heading">Ongoing support</h3>
                            <p class="devotion-wave-desc">We help clients manage existing companies and plan their next expansion.</p>
                        </div>
                    </div>
                    <div class="devotion-wave-axis">
                        <span class="devotion-wave-stem" aria-hidden="true"></span>
                        <div class="devotion-year-ring">Today</div>
                    </div>
                    <div class="devotion-wave-slot devotion-wave-slot--empty" aria-hidden="true"></div>
                </div>

            </div>
        </div>

    </div>
    <script>
        (function () {
            const cols = document.querySelectorAll('.devotion-wave-col');
            const activePath = document.getElementById('devotionWaveActivePath');
            const progressRatios = [0.16, 0.42, 0.68, 1];
    
            let totalLength = 0;
            if (activePath && typeof activePath.getTotalLength === 'function') {
                totalLength = activePath.getTotalLength();
                activePath.style.strokeDasharray = totalLength;
                activePath.style.strokeDashoffset = totalLength * (1 - progressRatios[0]);
            }
    
            function selectWaveStep(index) {
                const idx = Math.max(0, Math.min(index, cols.length - 1));
                cols.forEach((col, i) => {
                    col.classList.toggle('is-active', i === idx);
                });
                if (activePath && totalLength > 0) {
                    const ratio = progressRatios[idx] || 0.25;
                    activePath.style.strokeDashoffset = totalLength * (1 - ratio);
                }
            }
    
            cols.forEach((col, idx) => {
                col.addEventListener('click', () => selectWaveStep(idx));
                col.addEventListener('mouseenter', () => selectWaveStep(idx));
                col.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        selectWaveStep(idx);
                    }
                });
            });
        })();
    </script>
</section>


<!-- ================= 4-PILLAR INFOGRAPHIC SECTION ================= -->
<section id="ourPillarsSection" class="devotion-pillars-sec">
    <style>
        /* ================= 4-PILLAR INFOGRAPHIC SECTION ================= */
        .devotion-pillars-sec {
            position: relative;
            padding: 4.75rem 0 5.25rem;
            overflow: hidden;
        }
    
        .devotion-pillars-header {
            text-align: center;
            margin: 0 auto 3.5rem;
        }
    
        .devotion-pillars-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold-primary);
            margin-bottom: 0.7rem;
        }
    
        .devotion-pillars-eyebrow::before,
        .devotion-pillars-eyebrow::after {
            content: "";
            width: 28px;
            height: 1.5px;
            background-color: var(--gold-primary);
        }
    
        .devotion-pillars-title {
            font-size: clamp(36px, 3.95vw, 49px);
            font-weight: 500;
            line-height: 1.15;
            letter-spacing: -0.8px;
            color: var(--brand-dark);
            margin-bottom: 1.45rem;
        }
    
        .devotion-pillars-title span {
            color: var(--gold-primary);
        }
    
        .devotion-pillars-subtitle {
            font-size: 0.96rem;
            line-height: 1.65;
            color: var(--text-muted);
            margin-bottom: 0;
        }
    
        /* Outer Wrapper for Top Overlapping Badge & Bottom Chevron Tail */
        .devotion-pillar-wrap {
            position: relative;
            height: 100%;
            padding-top: 44px;
            padding-bottom: 18px;
        }
    
        /* Bottom Chevron Ribbon Behind Card */
        .devotion-pillar-wrap::after {
            content: "";
            position: absolute;
            left: 8%;
            right: 8%;
            bottom: 0;
            height: 36px;
            border-radius: 14px;
            clip-path: polygon(0 0, 100% 0, 100% 62%, 50% 100%, 0 62%);
            z-index: 1;
            transition: var(--transition);
        }
    
        .devotion-pillar-wrap--gold::after {
            background: linear-gradient(135deg, var(--gold-primary), var(--dark-gold));
        }
    
        .devotion-pillar-wrap--navy::after {
            background: linear-gradient(135deg, var(--navy), #1d3149);
        }
    
        .devotion-pillar-wrap--dark::after {
            background: linear-gradient(135deg, var(--brand-dark), #161616);
        }
    
        .devotion-pillar-wrap:hover::after {
            transform: translateY(3px);
        }
    
        /* Main White Card Body */
        .devotion-pillar-card {
            position: relative;
            z-index: 2;
            background-color: var(--white);
            border: 1px solid var(--gold-border);
            border-radius: 22px;
            padding: 3.4rem 1.45rem 1.55rem;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            /* box-shadow: var(--shadow-card); */
            transition: var(--transition);
        }
    
        .devotion-pillar-wrap:hover .devotion-pillar-card {
            transform: translateY(-5px);
            border-color: var(--gold-primary);
            /* box-shadow: var(--shadow-hover); */
        }
    
        /* Top Circular Badge + Extending Pointer Arrow */
        .devotion-pillar-badge-row {
            position: absolute;
            top: -42px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            z-index: 4;
        }
    
        .devotion-pillar-ring {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-md);
            flex-shrink: 0;
            transition: var(--transition);
        }
    
        .devotion-pillar-wrap:hover .devotion-pillar-ring {
            transform: scale(1.04);
        }
    
        .devotion-pillar-wrap--gold .devotion-pillar-ring {
            background: linear-gradient(135deg, var(--gold-hover), var(--gold-primary));
        }
    
        .devotion-pillar-wrap--navy .devotion-pillar-ring {
            background: linear-gradient(135deg, #3b5d87, var(--navy));
        }
    
        .devotion-pillar-wrap--dark .devotion-pillar-ring {
            background: linear-gradient(135deg, #474747, var(--brand-dark));
        }
    
        .devotion-pillar-icon-core {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background-color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.08);
        }
    
        .devotion-pillar-wrap--gold .devotion-pillar-icon-core {
            color: var(--dark-gold);
        }
    
        .devotion-pillar-wrap--navy .devotion-pillar-icon-core {
            color: var(--navy);
        }
    
        .devotion-pillar-wrap--dark .devotion-pillar-icon-core {
            color: var(--brand-dark);
        }
    
        /* Horizontal Arrow Stem & Chevron Head Extending Right */
        .devotion-pillar-arrow {
            display: inline-flex;
            align-items: center;
            margin-left: -4px;
            transition: var(--transition);
        }
    
        .devotion-pillar-wrap:hover .devotion-pillar-arrow {
            transform: translateX(4px);
        }
    
        .devotion-pillar-arrow-bar {
            width: 24px;
            height: 9px;
            border-top-right-radius: 6px;
            border-bottom-right-radius: 6px;
        }
    
        .devotion-pillar-arrow-tip {
            width: 15px;
            height: 15px;
            margin-left: -10px;
            transform: rotate(45deg);
            border-top-right-radius: 3px;
        }
    
        .devotion-pillar-wrap--gold .devotion-pillar-arrow-bar,
        .devotion-pillar-wrap--gold .devotion-pillar-arrow-tip {
            background-color: var(--gold-primary);
        }
    
        .devotion-pillar-wrap--navy .devotion-pillar-arrow-bar,
        .devotion-pillar-wrap--navy .devotion-pillar-arrow-tip {
            background-color: var(--navy);
        }
    
        .devotion-pillar-wrap--dark .devotion-pillar-arrow-bar,
        .devotion-pillar-wrap--dark .devotion-pillar-arrow-tip {
            background-color: var(--brand-dark);
        }
    
        .devotion-pillar-kicker {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 0.25rem;
        }
    
        .devotion-pillar-heading {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--brand-dark);
            margin-bottom: 0.75rem;
            line-height: 1.2;
        }
    
        .devotion-pillar-desc {
            font-size: 0.86rem;
            line-height: 1.62;
            color: var(--text-muted);
            margin-bottom: 1.25rem;
            flex-grow: 1;
        }
    
        .devotion-pillar-rule {
            width: 44px;
            height: 1.5px;
            background-color: var(--brand-grey);
            margin: 0 auto 0.75rem;
        }
    
        .devotion-pillar-index {
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            color: var(--brand-dark);
        }
    
        @media (max-width: 1199.98px) {
            .devotion-pillar-arrow-bar {
                width: 14px;
            }
        }
    
        @media (max-width: 991.98px) {
            .devotion-pillar-arrow-bar {
                width: 22px;
            }
        }
    
        @media (max-width: 575.98px) {
            .devotion-pillars-sec {
                padding: 3.75rem 0 4.25rem;
            }
            .devotion-pillar-arrow {
                display: none;
            }
        }
    </style>

    <div class="container">

        <div class="devotion-pillars-header" data-aos="fade-up" data-aos-duration="750">
            <div class="devotion-pillars-eyebrow">CORE PILLARS</div>
            <h2 class="devotion-pillars-title">What Drives <span>Devotion Group</span></h2>
            <p class="devotion-pillars-subtitle">
                Every jurisdiction we open and every structure we advise on is anchored by clear purpose, measurable standards and long-term partnership.
            </p>
        </div>

        <div class="row g-4 g-xl-4">

            <!-- 01: Mission -->
            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-duration="750" data-aos-delay="50">
                <div class="devotion-pillar-wrap devotion-pillar-wrap--gold">
                    <div class="devotion-pillar-card">
                        <div class="devotion-pillar-badge-row" aria-hidden="true">
                            <div class="devotion-pillar-ring">
                                <div class="devotion-pillar-icon-core">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 21V5"></path>
                                        <path d="M4 5l9 4-9 4"></path>
                                        <path d="M13 9l7 3-7 3"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="devotion-pillar-arrow">
                                <span class="devotion-pillar-arrow-bar"></span>
                                <span class="devotion-pillar-arrow-tip"></span>
                            </div>
                        </div>

                        <div class="devotion-pillar-kicker">OUR DIRECTION</div>
                        <h3 class="devotion-pillar-heading">Mission</h3>
                        <p class="devotion-pillar-desc">
                            Simplify cross-border company setup, banking coordination and compliance so founders move forward with clarity.
                        </p>
                        <div class="devotion-pillar-rule"></div>
                        <div class="devotion-pillar-index">01</div>
                    </div>
                </div>
            </div>

            <!-- 02: Vision -->
            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-duration="750" data-aos-delay="150">
                <div class="devotion-pillar-wrap devotion-pillar-wrap--navy">
                    <div class="devotion-pillar-card">
                        <div class="devotion-pillar-badge-row" aria-hidden="true">
                            <div class="devotion-pillar-ring">
                                <div class="devotion-pillar-icon-core">
                                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3.8-6.5 10-6.5S22 12 22 12s-3.8 6.5-10 6.5S2 12 2 12z"></path>
                                        <circle cx="12" cy="12" r="2.75"></circle>
                                    </svg>
                                </div>
                            </div>
                            <div class="devotion-pillar-arrow">
                                <span class="devotion-pillar-arrow-bar"></span>
                                <span class="devotion-pillar-arrow-tip"></span>
                            </div>
                        </div>

                        <div class="devotion-pillar-kicker">LONG-TERM HORIZON</div>
                        <h3 class="devotion-pillar-heading">Vision</h3>
                        <p class="devotion-pillar-desc">
                            Be the trusted corporate advisory team clients turn to for their first entity and every market expansion after.
                        </p>
                        <div class="devotion-pillar-rule"></div>
                        <div class="devotion-pillar-index">02</div>
                    </div>
                </div>
            </div>

            <!-- 03: Value -->
            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-duration="750" data-aos-delay="250">
                <div class="devotion-pillar-wrap devotion-pillar-wrap--gold">
                    <div class="devotion-pillar-card">
                        <div class="devotion-pillar-badge-row" aria-hidden="true">
                            <div class="devotion-pillar-ring">
                                <div class="devotion-pillar-icon-core">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 3h12l4 6-10 12L2 9l4-6z"></path>
                                        <path d="M2 9h20"></path>
                                        <path d="M12 21L8 9l4-6 4 6-4 12z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="devotion-pillar-arrow">
                                <span class="devotion-pillar-arrow-bar"></span>
                                <span class="devotion-pillar-arrow-tip"></span>
                            </div>
                        </div>

                        <div class="devotion-pillar-kicker">CLIENT PROMISE</div>
                        <h3 class="devotion-pillar-heading">Value</h3>
                        <p class="devotion-pillar-desc">
                            Deliver transparent guidance, coordinated local execution and practical governance without hidden surprises.
                        </p>
                        <div class="devotion-pillar-rule"></div>
                        <div class="devotion-pillar-index">03</div>
                    </div>
                </div>
            </div>

            <!-- 04: Goals -->
            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-duration="750" data-aos-delay="350">
                <div class="devotion-pillar-wrap devotion-pillar-wrap--dark">
                    <div class="devotion-pillar-card">
                        <div class="devotion-pillar-badge-row" aria-hidden="true">
                            <div class="devotion-pillar-ring">
                                <div class="devotion-pillar-icon-core">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="8"></circle>
                                        <circle cx="12" cy="12" r="4"></circle>
                                        <path d="M19 5l-5.5 5.5"></path>
                                        <path d="M16 5h3v3"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="devotion-pillar-arrow">
                                <span class="devotion-pillar-arrow-bar"></span>
                                <span class="devotion-pillar-arrow-tip"></span>
                            </div>
                        </div>

                        <div class="devotion-pillar-kicker">KEY OUTCOMES</div>
                        <h3 class="devotion-pillar-heading">Goals</h3>
                        <p class="devotion-pillar-desc">
                            Accelerate compliant market entry, strengthen banking readiness and keep multi-jurisdiction filings on track.
                        </p>
                        <div class="devotion-pillar-rule"></div>
                        <div class="devotion-pillar-index">04</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ================= CORPORATE SERVICES SECTION ================= -->
<section id="devotionServicesHub" class="devotion-services-hub">
    <style>
        /* ================= CORPORATE SERVICES SECTION (EXECUTIVE MATRIX THEME) ================= */
        .devotion-services-hub {
            position: relative;
            background-color: #f1f2f6;
            padding: 5rem 0 5.5rem;
            font-family: var(--font-family), 'Poppins', sans-serif;
            overflow: hidden;
        }
    
        /* Subtle Top Grid Accent */
        .devotion-services-hub::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 220px;
            background: linear-gradient(180deg, rgba(45, 72, 105, 0.04) 0%, rgba(241, 242, 246, 0) 100%);
            pointer-events: none;
            z-index: 0;
        }
    
        .devotion-services-hub .container {
            position: relative;
            z-index: 2;
        }
    
        /* Header & Filter Bar */
        .devotion-corp-header-row {
            margin-bottom: 2.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(45, 72, 105, 0.12);
        }
    
        .devotion-services-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--gold-primary);
            margin-bottom: 0.65rem;
        }
    
        .devotion-services-eyebrow::before {
            content: "";
            width: 28px;
            height: 1.5px;
            background-color: var(--gold-primary);
        }
    
        .devotion-services-title {
            font-size: clamp(36px, 3.95vw, 49px);
            font-weight: 500;
            line-height: 1.15;
            letter-spacing: -0.8px;
            color: var(--brand-dark);
            margin-bottom: 1.45rem;
        }
    
        .devotion-services-title span {
            color: var(--gold-primary);
        }
    
    
        .devotion-services-lead {
            font-size: 0.92rem;
            line-height: 1.65;
            color: var(--text-muted);
            margin-bottom: 1rem;
        }
    
        /* Corporate Service Card */
        .devotion-corp-card {
            position: relative;
            background-color: var(--white);
            border: 1px solid rgba(45, 72, 105, 0.12);
            border-radius: 12px;
            padding: 1.75rem 1.65rem 1.6rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            overflow: hidden;
        }
    
        /* Top-Left Corner Bracket Accent (Corporate Framing) */
        .devotion-corp-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 46px;
            height: 2px;
            background: linear-gradient(90deg, var(--navy), var(--gold-primary));
            transition: var(--transition);
        }
    
        /* Bottom Gold Progress Rule on Hover */
        .devotion-corp-card::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background-color: var(--gold-primary);
            transition: width 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }
    
        .devotion-corp-card:hover {
            transform: translateY(-5px);
            border-color: var(--gold-primary);
            box-shadow: var(--shadow-md);
        }
    
        .devotion-corp-card:hover::before {
            width: 100%;
        }
    
        .devotion-corp-card:hover::after {
            width: 100%;
        }
    
        .devotion-corp-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }
    
        .devotion-corp-icon-box {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background-color: var(--gold-light);
            border: 1px solid var(--gold-border);
            color: var(--navy);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: var(--transition);
        }
    
        .devotion-corp-card:hover .devotion-corp-icon-box {
            background-color: var(--navy);
            border-color: var(--navy);
            color: var(--white);
        }
    
        .devotion-corp-code {
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            color: var(--gold-primary);
            background-color: var(--bg-light);
            border: 1px solid var(--gold-border);
            padding: 0.24rem 0.6rem;
            border-radius: 5px;
        }
    
        .devotion-corp-card-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--brand-dark);
            margin-bottom: 0.55rem;
            line-height: 1.3;
        }
    
        .devotion-corp-card-desc {
            font-size: 0.87rem;
            line-height: 1.62;
            color: var(--text-muted);
            margin-bottom: 1.25rem;
            flex-grow: 1;
        }
    
        .devotion-corp-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 0.85rem;
            border-top: 1px solid rgba(45, 72, 105, 0.08);
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--navy);
        }
    
        .devotion-corp-card-foot span:last-child {
            color: var(--gold-primary);
            font-weight: 700;
            transition: var(--transition);
        }
    
        .devotion-corp-card:hover .devotion-corp-card-foot span:last-child {
            transform: translateX(3px);
        }
    
        /* Filter Hidden State */
        .devotion-svc-col.is-hidden {
            display: none;
        }
    
        @media (max-width: 767.98px) {
            .devotion-services-hub {
                padding: 3.75rem 0 4.25rem;
            }
            .devotion-corp-card {
                padding: 1.45rem 1.3rem 1.35rem;
            }
        }
    </style>

    <div class="container">

        <!-- Header & Filter Controls -->
        <div class="devotion-corp-header-row" data-aos="fade-up" data-aos-duration="750">
            <div>
                <div class="devotion-services-eyebrow">OUR SERVICES</div>
                <h2 class="devotion-services-title">How we work <span>with you</span></h2>
                <p class="devotion-services-lead">
                    Structured corporate support across entity setup, banking readiness, statutory filings, governance and multi-market expansion.
                </p>
            </div>
        </div>

        <!-- 6 Corporate Services Matrix -->
        <div class="row g-4">

            <!-- CSP-01: Company formation -->
            <div class="col-md-6 col-xl-4 devotion-svc-col" data-category="setup" data-aos="fade-up" data-aos-duration="750" data-aos-delay="50">
                <div class="devotion-corp-card">
                    <div class="devotion-corp-card-top">
                        <div class="devotion-corp-icon-box" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18"></path>
                                <path d="M5 21V7l7-4 7 4v14"></path>
                                <path d="M9 10h2M13 10h2M9 14h2M13 14h2"></path>
                            </svg>
                        </div>
                        <span class="devotion-corp-code">CSP-01</span>
                    </div>
                    <h3 class="devotion-corp-card-title">Company formation</h3>
                    <p class="devotion-corp-card-desc">
                        We start with your customers, team and ownership plans. We then compare registration options and coordinate the paperwork for your chosen jurisdiction.
                    </p>
                    <div class="devotion-corp-card-foot">
                        <span>Incorporation &amp; Registry</span>
                        <span aria-hidden="true">&#8599;</span>
                    </div>
                </div>
            </div>

            <!-- CSP-02: Banking & payments -->
            <div class="col-md-6 col-xl-4 devotion-svc-col" data-category="operations" data-aos="fade-up" data-aos-duration="750" data-aos-delay="120">
                <div class="devotion-corp-card">
                    <div class="devotion-corp-card-top">
                        <div class="devotion-corp-icon-box" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 10h18"></path>
                                <path d="M5 10v9M9 10v9M15 10v9M19 10v9"></path>
                                <path d="M2 21h20"></path>
                                <path d="M12 3l10 5H2l10-5z"></path>
                            </svg>
                        </div>
                        <span class="devotion-corp-code">CSP-02</span>
                    </div>
                    <h3 class="devotion-corp-card-title">Banking &amp; payments</h3>
                    <p class="devotion-corp-card-desc">
                        We help you explain how money moves through your business, from supplier payments to customer receipts, and prepare supporting documents for the bank.
                    </p>
                    <div class="devotion-corp-card-foot">
                        <span>Treasury &amp; Onboarding</span>
                        <span aria-hidden="true">&#8599;</span>
                    </div>
                </div>
            </div>

            <!-- CSP-03: Compliance & reporting -->
            <div class="col-md-6 col-xl-4 devotion-svc-col" data-category="operations" data-aos="fade-up" data-aos-duration="750" data-aos-delay="190">
                <div class="devotion-corp-card">
                    <div class="devotion-corp-card-top">
                        <div class="devotion-corp-icon-box" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                                <path d="M16 2v4M8 2v4M3 10h18"></path>
                                <path d="M9 15l2 2 4-4"></path>
                            </svg>
                        </div>
                        <span class="devotion-corp-code">CSP-03</span>
                    </div>
                    <h3 class="devotion-corp-card-title">Compliance &amp; reporting</h3>
                    <p class="devotion-corp-card-desc">
                        We organise renewal dates, identify records that need updating and coordinate filings with your local advisers.
                    </p>
                    <div class="devotion-corp-card-foot">
                        <span>Renewals &amp; Statutory Filings</span>
                        <span aria-hidden="true">&#8599;</span>
                    </div>
                </div>
            </div>

            <!-- CSP-04: Strategic advisory -->
            <div class="col-md-6 col-xl-4 devotion-svc-col" data-category="setup" data-aos="fade-up" data-aos-duration="750" data-aos-delay="260">
                <div class="devotion-corp-card">
                    <div class="devotion-corp-card-top">
                        <div class="devotion-corp-icon-box" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="9" y="2" width="6" height="5" rx="1"></rect>
                                <rect x="2" y="17" width="6" height="5" rx="1"></rect>
                                <rect x="16" y="17" width="6" height="5" rx="1"></rect>
                                <path d="M12 7v5M5 17v-5h14v5"></path>
                            </svg>
                        </div>
                        <span class="devotion-corp-code">CSP-04</span>
                    </div>
                    <h3 class="devotion-corp-card-title">Strategic advisory</h3>
                    <p class="devotion-corp-card-desc">
                        Before you add a subsidiary or bring in an investor, we help you review how the change affects ownership, decision-making and administration.
                    </p>
                    <div class="devotion-corp-card-foot">
                        <span>Structuring &amp; Governance</span>
                        <span aria-hidden="true">&#8599;</span>
                    </div>
                </div>
            </div>

            <!-- CSP-05: Licensing, visas & PRO -->
            <div class="col-md-6 col-xl-4 devotion-svc-col" data-category="operations" data-aos="fade-up" data-aos-duration="750" data-aos-delay="330">
                <div class="devotion-corp-card">
                    <div class="devotion-corp-card-top">
                        <div class="devotion-corp-icon-box" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <circle cx="8.5" cy="12" r="2.2"></circle>
                                <path d="M5.5 16c0-1.5 1.3-2.5 3-2.5s3 1 3 2.5"></path>
                                <path d="M14 10h5M14 14h3.5"></path>
                            </svg>
                        </div>
                        <span class="devotion-corp-code">CSP-05</span>
                    </div>
                    <h3 class="devotion-corp-card-title">Licensing, visas &amp; PRO</h3>
                    <p class="devotion-corp-card-desc">
                        We coordinate activity approvals, residency processing and government liaison so teams onboard and operate without administrative delays.
                    </p>
                    <div class="devotion-corp-card-foot">
                        <span>Permits &amp; Authority Liaison</span>
                        <span aria-hidden="true">&#8599;</span>
                    </div>
                </div>
            </div>

            <!-- CSP-06: Cross-border expansion -->
            <div class="col-md-6 col-xl-4 devotion-svc-col" data-category="setup" data-aos="fade-up" data-aos-duration="750" data-aos-delay="400">
                <div class="devotion-corp-card">
                    <div class="devotion-corp-card-top">
                        <div class="devotion-corp-icon-box" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M3.6 9h16.8M3.6 15h16.8"></path>
                                <path d="M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"></path>
                            </svg>
                        </div>
                        <span class="devotion-corp-code">CSP-06</span>
                    </div>
                    <h3 class="devotion-corp-card-title">Cross-border expansion</h3>
                    <p class="devotion-corp-card-desc">
                        When you enter your next market, we align local partners, banking and ongoing compliance for seamless multi-jurisdiction management.
                    </p>
                    <div class="devotion-corp-card-foot">
                        <span>Multi-Market Expansion</span>
                        <span aria-hidden="true">&#8599;</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CALL TO ACTION (Section AOS: zoom-in-up) -->
<?php 
include ROOT_PATH . '/elements/bottom-cta-button.php'; 
?>
<?php include ROOT_PATH . '/elements/footer.php'; ?>