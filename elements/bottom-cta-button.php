<?php
$img = BASE_URL . BASE_FOLDER . '/assets/images/global-entity-management';
?>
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
            max-width: 540px;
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
            <h2 id="bottom-banner-heading">Our global entity management services</h2>
            <p>Partner with Devotion Global CSP for seamless compliance across all operational territories.</p>
            <a href="#contact" class="btn-pill">Speak with a CSP Advisor</a>
        </div>
    </div>
</section>