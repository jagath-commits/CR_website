<!DOCTYPE html>

<html lang="en">



<head>
<?php include __DIR__ . '/includes/gtm-head.php'; ?>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Coderead Academy | Modern Tech Career Programs</title>



    <!-- Google Fonts -->

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">



    <!-- Owl Carousel CSS -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">



    <style>
        /* =========================================

           ATTRACTIVE NEW THEME (GREEN & SLATE)

           ========================================= */

        :root {

            --primary: #45a83f;

            /* Green */

            --secondary: #27353e;

            /* Slate */

            --primary-gradient: linear-gradient(135deg, #45a83f, #27353e);

            --primary-light: #e6f4e5;

            /* Light Green */

            --secondary-light: #e9ecef;

            /* Light Slate */



            --bg-main: #ffffff;

            --bg-soft: #f8fafc;

            --bg-mesh: radial-gradient(at 0% 0%, #e6f4e5 0px, transparent 60%),

                radial-gradient(at 100% 0%, #e9ecef 0px, transparent 60%);



            --text-heading: #0f172a;

            --text-main: #0f172a;

            --text-muted: #0f172a;



            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);

            --shadow-soft: 0 8px 30px -5px rgba(0, 0, 0, 0.08);

            --shadow-hover: 0 15px 35px -5px rgba(69, 168, 63, 0.2);

            --radius-md: 12px;

            --radius-lg: 20px;

        }



        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }



        body {

            font-family: 'Plus Jakarta Sans', sans-serif;

            color: var(--text-main);

            background-color: var(--bg-main);

            scroll-behavior: smooth;

            line-height: 1.6;

            -webkit-font-smoothing: antialiased;

        }



        h1,

        h2,

        h3,

        h4 {

            color: var(--text-heading);

            font-weight: 800;

            letter-spacing: -0.02em;

        }



        .section-title {

            text-align: center;

            margin-bottom: 40px;

            font-size: clamp(28px, 4vw, 40px);

            color: var(--text-heading);

        }



        .section-title span,

        .gradient-text {

            background: var(--primary-gradient);

            -webkit-background-clip: text;

            -webkit-text-fill-color: transparent;

            position: relative;

        }



        .section-padding {

            padding: 65px 5%;

        }



        /* =========================================

           MODERN NAVIGATION

           ========================================= */

        nav {

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 12px 5%;

            background: rgba(255, 255, 255, 0.95);

            backdrop-filter: blur(12px);

            position: sticky;

            top: 0;

            z-index: 1000;

            border-bottom: 1px solid rgba(0, 0, 0, 0.05);

            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);

        }



        nav ul {

            display: flex;

            list-style: none;

            gap: 30px;

            align-items: center;

        }



        .d-flex {

            display: flex;

        }



        .g5 {

            gap: 20px;

        }



        nav ul li a {

            text-decoration: none;

            color: var(--text-main);

            font-weight: 600;

            font-size: 15px;

            transition: var(--transition);

        }



        nav ul li a:hover {

            color: var(--primary);

        }



        .nav-btn,

        .hero-btn,

        .apply-submit-btn,

        .download-btn {

            background: var(--primary-gradient);

            color: white;

            padding: 12px 28px;

            text-decoration: none;

            border-radius: 50px;

            font-weight: 700;

            font-size: 15px;

            box-shadow: 0 8px 20px -5px rgba(69, 168, 63, 0.4);

            transition: var(--transition);

            border: none;

            cursor: pointer;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

        }



        .nav-btn:hover,

        .hero-btn:hover,

        .apply-submit-btn:hover,

        .download-btn:hover {

            transform: translateY(-2px);

            box-shadow: 0 12px 25px -5px rgba(39, 53, 62, 0.5);

        }



        /* =========================================

           HERO SECTION (COMBINED LAYOUT)

           ========================================= */

        .hero-light {

            background-color: #40953f;

            background-image: var(--bg-mesh);

            padding: 50px 5%;

            min-height: 80vh;

            display: flex;

            align-items: center;

            position: relative;

            overflow: hidden;

        }



        .hero-container {

            display: grid;

            grid-template-columns: 1.2fr 0.9fr;

            gap: 40px;

            align-items: center;

            width: 100%;

            max-width: 1400px;

            margin: 0 auto;

        }



        .offer-badge {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            background: white;

            color: var(--primary);

            padding: 8px 18px;

            border-radius: 50px;

            font-weight: 700;

            font-size: 13px;

            margin-bottom: 20px;

            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);

            border: 1px solid var(--primary-light);

        }



        .hero-content-side h1 {

            font-size: clamp(32px, 4vw, 50px);

            line-height: 1.2;

            margin-bottom: 15px;

        }



        .hero-description {

            font-size: 16px;

            color: var(--text-muted);

            margin-bottom: 25px;

            line-height: 1.6;

        }



        /* Hero: Quick Features Grid (From Image 2) */

        .quick-features-container {

            margin-top: 25px;

        }



        .google-rating-badge {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            background: #ffffff;

            border: 1px solid rgba(0, 0, 0, 0.08);

            padding: 8px 18px;

            border-radius: 50px;

            font-weight: 700;

            font-size: 15px;

            color: var(--text-heading);

            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04);

            margin-bottom: 20px;

        }



        .google-rating-badge .star {

            color: #fbbc05;

            font-size: 15px;

        }



        .google-rating-badge .g-icon {

            width: 18px;

            height: 18px;

            object-fit: contain;

        }



        .qf-grid {

            display: grid;

            grid-template-columns: repeat(4, 1fr);

            /* 4 Cards in a row */

            gap: 12px;

        }



        .qf-card {

            background: #ffffff;

            border: 1px solid rgba(0, 0, 0, 0.06);

            border-radius: 14px;

            padding: 18px 10px;

            text-align: center;

            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);

            transition: var(--transition);

            display: flex;

            flex-direction: column;

            justify-content: center;

            align-items: center;

        }



        .qf-card:hover {

            transform: translateY(-4px);

            border-color: var(--primary);

            box-shadow: 0 8px 20px rgba(69, 168, 63, 0.15);

        }



        .qf-card h4 {

            color: var(--secondary);

            font-size: 17px;

            margin-bottom: 5px;

            display: flex;

            align-items: center;

            gap: 6px;

        }



        .qf-card p {

            color: var(--text-main);

            font-size: 12px;

            font-weight: 600;

            line-height: 1.3;

        }



        .live-dot {

            color: #ef4444;

            font-size: 10px;

            animation: pulse 1.5s infinite;

        }



        @keyframes pulse {

            0% {

                transform: scale(1);

                opacity: 1;

            }



            50% {

                transform: scale(1.3);

                opacity: 0.7;

            }



            100% {

                transform: scale(1);

                opacity: 1;

            }

        }



        /* Hero: Right Side Form */

        .hero-form-card {

            background: #ffffff;

            padding: 35px 30px;

            border-radius: var(--radius-lg);

            box-shadow: 0 20px 40px -10px rgba(39, 53, 62, 0.15);

            border: 1px solid rgba(0, 0, 0, 0.04);

        }



        .hero-form-card h3 {

            text-align: center;

            margin-bottom: 25px;

            font-size: 22px;

        }



        .form-group {

            margin-bottom: 16px;

        }



        .form-group label {

            display: block;

            font-size: 13px;

            font-weight: 700;

            color: var(--secondary);

            margin-bottom: 6px;

        }



        .form-group input,

        .form-group select {

            width: 100%;

            padding: 13px 16px;

            border: 2px solid #f1f5f9;

            border-radius: 10px;

            font-size: 14px;

            background: #f8fafc;

            color: var(--text-heading);

            transition: var(--transition);

        }



        .form-group input:focus,

        .form-group select:focus {

            outline: none;

            border-color: var(--primary);

            background: #fff;

            box-shadow: 0 0 0 4px var(--primary-light);

        }



        /* Flag styling as in Image 1 */

        .phone-wrapper {

            display: flex;

            gap: 10px;

        }



        .flag-code {

            background: #f8fafc;

            border: 2px solid #f1f5f9;

            padding: 0 14px;

            border-radius: 10px;

            display: flex;

            align-items: center;

            font-weight: 700;

            color: var(--text-heading);

            font-size: 13px;

        }



        .apply-submit-btn {

            width: 100%;

            padding: 16px;

            font-size: 16px;

            margin-top: 15px;

        }



        /* =========================================

           REVIEWS SECTION

           ========================================= */

        .review-section {

            background: #3d8c3e;

            padding: 65px 5%;

        }



        .review-carousel .owl-item-card {

            background: #ffffff;

            padding: 30px 25px;

            border-radius: var(--radius-lg);

            margin: 15px 10px;

            border: 1px solid rgba(0, 0, 0, 0.04);

            box-shadow: var(--shadow-soft);

            transition: var(--transition);

        }



        .review-carousel .owl-item-card:hover {

            transform: translateY(-5px);

            box-shadow: var(--shadow-hover);

            border-color: var(--primary-light);

        }



        .review-user {

            display: flex;

            align-items: center;

            gap: 15px;

            margin-bottom: 15px;

        }



        .user-info h4 {

            font-size: 16px;

            margin-bottom: 2px;

        }



        .stars {

            color: #f59e0b;

            font-size: 13px;

        }



        .user-avatar {

            width: 50px;

            height: 50px;

            background: var(--primary-light);

            color: var(--primary);

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            font-weight: 800;

            font-size: 16px;

        }



        .review-carousel p {

            color: var(--text-muted);

            font-size: 15px;

            line-height: 1.7;

            font-style: italic;

        }



        /* =========================================

           WALL OF ACHIEVERS 

           ========================================= */

        .bento-achievers {

            padding: 65px 5%;

            background: var(--bg-mesh);

            background-color: #f8fafc;

        }



        .bento-card {

            position: relative;

            border-radius: var(--radius-lg);

            overflow: hidden;

            /*height: 400px;*/

            background: #ffffff;

            border: 1px solid rgba(0, 0, 0, 0.05);

            box-shadow: var(--shadow-soft);

            transition: var(--transition);

            margin: 10px;

        }



        .bento-card:hover {

            transform: translateY(-8px);

            box-shadow: var(--shadow-hover);

        }



        .bento-img {

            width: 100%;

            height: 100%;

            object-fit: cover;

            transition: var(--transition);

        }



        .bento-card:hover .bento-img {

            transform: scale(1.05);

        }



        .bento-overlay {

            /*position: absolute;*/

            bottom: 0;

            left: 0;

            right: 0;

            background: rgba(255, 255, 255, 0.9);

            backdrop-filter: blur(8px);

            padding: 20px 15px;

            border-top: 1px solid rgba(255, 255, 255, 1);

        }



        .bento-overlay h4 {

            font-size: 18px;

            color: var(--text-heading);

            margin-bottom: 2px;

        }



        .bento-overlay .role {

            color: var(--secondary);

            font-weight: 700;

            font-size: 13px;

            display: block;

        }



        .company-box {

            display: flex;

            justify-content: space-between;

            align-items: center;

            border-top: 1px solid rgba(0, 0, 0, 0.05);

            padding-top: 10px;

            margin-top: 10px;

        }



        .brand-logo {

            height: 30px;

            object-fit: contain;

        }



        .verify-icon {

            color: var(--primary);

            font-size: 18px;

        }



        /* =========================================

           COURSES SECTION

           ========================================= */

        .course-grid {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));

            gap: 25px;

        }



        .course-card {

            background: white;

            padding: 35px 25px;

            border-radius: var(--radius-lg);

            border: 1px solid rgba(0, 0, 0, 0.05);

            transition: var(--transition);

            box-shadow: var(--shadow-soft);

            text-align: center;

        }



        .course-card:hover {

            transform: translateY(-8px);

            box-shadow: var(--shadow-hover);

            border-color: var(--primary-light);

        }



        .course-card h3 {

            font-size: 24px;

            margin-bottom: 5px;

        }



        .course-card .price {

            font-size: 38px;

            font-weight: 800;

            background: var(--primary-gradient);

            -webkit-background-clip: text;

            -webkit-text-fill-color: transparent;

            margin: 15px 0;

        }



        .course-card .nav-btn {

            width: 100%;

            margin-top: 10px;

        }



        .syllabus-btn {

            display: inline-flex;

            margin-top: 15px;

            color: var(--text-muted);

            text-decoration: none;

            font-weight: 700;

            font-size: 14px;

            transition: var(--transition);

            align-items: center;

            gap: 6px;

        }



        .syllabus-btn i {

            color: var(--secondary);

        }



        .syllabus-btn:hover {

            color: var(--primary);

            transform: scale(1.03);

        }



        /* =========================================

           WORKSHOP SECTION

           ========================================= */

        .workshop-section {

            background: #ffffff;

            padding: 65px 5%;

        }



        .workshop-img-container {

            position: relative;

            border-radius: var(--radius-lg);

            overflow: hidden;

            height: 250px;

            box-shadow: var(--shadow-soft);

        }



        .workshop-img-container img {

            width: 100%;

            height: 100%;

            object-fit: cover;

            transition: transform 0.5s ease;

        }



        .workshop-img-container:hover img {

            transform: scale(1.05);

        }



        /* =========================================

           CONTENT SECTIONS (Python / MERN)

           ========================================= */

        .main-title {

            font-size: clamp(24px, 4vw, 36px);

            margin-bottom: 15px;

            line-height: 1.3;

        }



        .intro-text {

            font-size: 16px;

            color: var(--text-muted);

            margin-bottom: 35px;

            max-width: 900px;

        }



        .content-grid {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));

            gap: 20px;

            margin-bottom: 35px;

        }



        .feature-card {

            background: white;

            border-radius: var(--radius-lg);

            padding: 25px 20px;

            box-shadow: var(--shadow-soft);

            border: 1px solid rgba(0, 0, 0, 0.04);

            transition: var(--transition);

        }



        .feature-card:hover {

            transform: translateY(-5px);

            box-shadow: var(--shadow-hover);

            border-color: var(--primary-light);

        }



        .feature-card h3 {

            font-size: 18px;

            margin-bottom: 20px;

            display: flex;

            align-items: center;

            gap: 10px;

        }



        .feature-card h3 i {

            color: var(--primary);

            background: var(--primary-light);

            padding: 10px;

            border-radius: 10px;

        }



        .icon-list li {

            display: flex;

            align-items: flex-start;

            gap: 10px;

            margin-bottom: 12px;

            font-weight: 600;

            font-size: 14px;

            color: var(--text-main);

        }



        .icon-list li i {

            color: var(--secondary);

            margin-top: 3px;

        }



        .definition-box {

            background: linear-gradient(135deg, #e6f4e5, #e9ecef);

            color: var(--text-heading);

            padding: 35px;

            border-radius: var(--radius-lg);

            position: relative;

            overflow: hidden;

            border: 1px solid rgba(255, 255, 255, 0.8);

            box-shadow: var(--shadow-soft);

        }



        .definition-box h3 {

            margin-bottom: 20px;

            font-size: 22px;

        }



        .definition-box p {

            margin-bottom: 12px;

            position: relative;

            z-index: 1;

            font-size: 15px;

            line-height: 1.7;

            font-weight: 500;

        }



        .definition-box i.bg-icon {

            position: absolute;

            right: -10px;

            bottom: -20px;

            font-size: 160px;

            color: rgba(69, 168, 63, 0.05);

            transform: rotate(-15deg);

        }



        .bg-light {

            background: var(--bg-soft);

        }



        /* =========================================

           FOOTER

           ========================================= */

        footer {

            background: #ffffff;

            color: var(--text-main);

            padding: 60px 5% 30px;

            text-align: center;

            border-top: 1px solid rgba(0, 0, 0, 0.05);

        }



        footer h2 {

            color: var(--text-heading);

            margin-bottom: 10px;

            font-size: 24px;

        }



        footer p {

            font-size: 15px;

        }



        .social-links {

            margin: 25px 0;

            display: flex;

            justify-content: center;

            gap: 15px;

        }



        .social-links a {

            width: 45px;

            height: 45px;

            background: var(--bg-soft);

            border: 1px solid rgba(0, 0, 0, 0.05);

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            color: var(--primary);

            font-size: 18px;

            transition: var(--transition);

        }



        .social-links a:hover {

            background: var(--primary-gradient);

            color: white;

            transform: translateY(-4px);

            box-shadow: 0 8px 15px rgba(39, 53, 62, 0.3);

        }



        /* =========================================

           OWL CAROUSEL DOTS

           ========================================= */

        .owl-theme .owl-dots {

            margin-top: 20px !important;

        }



        .owl-theme .owl-dots .owl-dot span {

            background: #cbd5e1 !important;

            width: 8px !important;

            height: 8px !important;

            transition: var(--transition);

        }



        .owl-theme .owl-dots .owl-dot.active span {

            background: var(--primary) !important;

            width: 24px !important;

            border-radius: 10px !important;

        }



        /* =========================================

           RESPONSIVE

           ========================================= */

        @media (max-width: 992px) {

            nav ul {

                display: none;

            }



            .hero-container {

                grid-template-columns: 1fr;

                gap: 40px;

                text-align: center;

            }



            .hero-content-side .feature-item {

                text-align: left;

            }



            .offer-badge {

                margin: 0 auto 20px;

            }



            .section-padding,

            .review-section,

            .workshop-section {

                padding: 50px 5%;

            }



            .quick-features-section {

                padding: 40px 5%;

            }

        }







        /* =========================================

           NEW MERN SECTION DESIGN (LIKE IMAGE)

           ========================================= */

        .booming-header {

            text-align: center;

            margin-bottom: 40px;

        }



        .booming-header h2 {

            font-size: clamp(26px, 4vw, 36px);

            color: var(--text-heading);

            margin-bottom: 15px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 10px;

        }



        .booming-header h2 i {

            color: #facc15;

            font-size: 22px;

        }



        .booming-header p {

            color: var(--text-muted);

            font-size: 15px;

            max-width: 800px;

            margin: 0 auto;

            line-height: 1.6;

        }



        .booming-grid {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 25px;

            margin-bottom: 35px;

        }



        .b-card {

            background: #ffffff;

            border: 1px solid rgba(69, 168, 63, 0.15);

            /* Greenish Border */

            border-radius: 20px;

            padding: 30px;

            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);

            transition: var(--transition);

        }



        .b-card:hover {

            box-shadow: 0 15px 40px rgba(69, 168, 63, 0.1);

            transform: translateY(-5px);

        }



        .b-card h3 {

            font-size: 15px;

            color: var(--text-heading);

            margin-bottom: 8px;

            font-weight: 700;

        }



        .b-card .big-value {

            font-size: 34px;

            font-weight: 800;

            color: var(--text-heading);

            margin-bottom: 5px;

        }



        .b-card p.source {

            font-size: 12px;

            color: var(--text-muted);

            margin-bottom: 20px;

        }



        .b-card p.desc {

            font-size: 13px;

            color: var(--text-muted);

            line-height: 1.6;

        }



        /* Left Card Chart Container */

        .chart-container {

            width: 100%;

            height: 220px;

            margin-top: 20px;

            position: relative;

        }



        /* Right Column Layout */

        .b-right-col {

            display: flex;

            flex-direction: column;

            gap: 25px;

        }



        .b-split-card {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            height: 100%;

        }



        .b-split-card .text-content {

            flex: 1;

        }



        /* Graphics in right cards */

        .mini-chart {

            width: 120px;

            height: 100px;

        }



        .icon-circular {

            width: 75px;

            height: 75px;

            border-radius: 50%;

            background: var(--primary-light);

            color: var(--primary);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 28px;

            flex-shrink: 0;

            position: relative;

        }



        .icon-circular::after {

            content: '';

            position: absolute;

            inset: 5px;

            border-radius: 50%;

            border: 1px dashed rgba(69, 168, 63, 0.4);

        }



        /* Definition Box */

        .definition-box {

            background: linear-gradient(135deg, #009d00, #40943f);

            color: #ffffff;

            padding: 35px;

            border-radius: var(--radius-lg);

            position: relative;

            overflow: hidden;

            border: 1px solid rgba(255, 255, 255, 0.8);

            box-shadow: var(--shadow-soft);

        }



        .definition-box h3 {

            margin-bottom: 20px;

            font-size: 22px;

        }



        .definition-box p {

            margin-bottom: 12px;

            position: relative;

            z-index: 1;

            font-size: 15px;

            line-height: 1.7;

            font-weight: 500;

        }



        .definition-box i.bg-icon {

            position: absolute;

            right: -10px;

            bottom: -20px;

            font-size: 160px;

            color: rgba(69, 168, 63, 0.05);

            transform: rotate(-15deg);

        }



        /* =========================================

           RESPONSIVE

           ========================================= */

        @media (max-width: 1200px) {

            .qf-grid {

                grid-template-columns: repeat(3, 1fr);

            }

        }



        @media (max-width: 992px) {

            nav ul {

                display: none;

            }



            .hero-container {

                grid-template-columns: 1fr;

                gap: 40px;

                text-align: center;

            }



            .qf-grid {

                grid-template-columns: repeat(4, 1fr);

            }



            .booming-grid {

                grid-template-columns: 1fr;

            }



            .section-padding {

                padding: 50px 5%;

            }

        }



        @media (max-width: 650px) {

            .qf-grid {

                grid-template-columns: repeat(2, 1fr);

            }



            .google-rating-badge {

                justify-content: center;

                margin: 0 auto 20px;

                display: flex;

                max-width: 250px;

            }



            .b-split-card {

                flex-direction: column;

                text-align: center;

            }

        }



        /* =========================================

       PLACEMENT CAROUSEL (ALUMNI WORK)

       ========================================= */

        .placement-carousel-sec {

            background: #ffffff;

            padding: 65px 5%;

        }



        .placement-card {

            background: #ffffff;

            padding: 20px;

            border-radius: var(--radius-md);

            border: 1px solid rgba(0, 0, 0, 0.05);

            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);

            display: flex;

            align-items: center;

            justify-content: center;

            height: 110px;

            /* அனைத்து லோகோக்களும் ஒரே உயரத்தில் இருக்க */

            transition: var(--transition);

            margin: 10px;

        }



        .placement-card:hover {

            transform: translateY(-5px);

            box-shadow: var(--shadow-hover);

            border-color: var(--primary-light);

        }



        .placement-card img {

            max-height: 60px;

            max-width: 100%;

            width: auto !important;

            /* Owl carousel default width-ஐ தடுக்க */

            object-fit: contain;

            /* filter: grayscale(100%); Professional லுக்கிற்காக Grayscale */

            /* opacity: 0.6; */

            transition: var(--transition);

        }



        .placement-card:hover img {

            /* filter: grayscale(0%); Hover செய்யும் போது ஒரிஜினல் கலர்

        opacity: 1; */

        }



        /* =========================================

       INDUSTRY PROJECTS SECTION (LIKE MENTOR IMAGE)

       ========================================= */

        .projects-mentor-section {

            padding: 75px 5%;

            /*background: linear-gradient(135deg, #f8fafc 0%, #eaf4eb 100%);*/

            background-color: #0f172a;

            border-top: 1px solid rgba(69, 168, 63, 0.08);

            border-bottom: 1px solid rgba(69, 168, 63, 0.08);

            /* background-color: var(--bg-main); */

            text-align: center;

        }



        .projects-mentor-section .subtitle {

            color: #ffffff;

            font-size: 15px;

            margin-bottom: 50px;

            max-width: 750px;

            margin-left: auto;

            margin-right: auto;

            line-height: 1.6;

        }



        /* Card Styling */

        .pm-card {

            position: relative;

            height: 330px;

            border-radius: 20px;

            overflow: hidden;

            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);

            transition: transform 0.4s ease;

            text-align: left;

            margin: 15px 5px;

        }



        .pm-card:hover {

            transform: translateY(-8px);

            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);

        }



        /* Gradients */

        .bg-purple-mesh {

            background: linear-gradient(180deg, #ebdfff 0%, #c9b4ff 100%);

        }



        .bg-green-mesh {

            background: linear-gradient(180deg, #d8f5e5 0%, #a7dfc4 100%);

        }



        /* Grid Pattern Overlay */

        .mesh-overlay {

            position: absolute;

            inset: 0;

            z-index: 1;

            background-size: 25px 25px;

            background-image:

                linear-gradient(to right, rgba(255, 255, 255, 0.4) 1px, transparent 1px),

                linear-gradient(to bottom, rgba(255, 255, 255, 0.4) 1px, transparent 1px);

        }



        /* Top Elements */

        .pm-top {

            position: absolute;

            top: 18px;

            left: 0;

            right: 0;

            z-index: 3;

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 8px;

        }



        .pm-name {

            font-size: 14px;

            font-weight: 800;

            color: #0f172a;

        }



        .github-icon {

            color: #fff;

            background: #0f172a;

            font-size: 13px;

            width: 22px;

            height: 22px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 5px;

        }



        /* Image Styling */

        .pm-img {

            /* width: auto !important; */

            max-height: 300px;

            /* Adds space so image doesn't touch borders perfectly */

        }



        /* Bottom Dark Overlay */

        .pm-bottom {

            position: absolute;

            bottom: 0;

            left: 0;

            right: 0;

            background: linear-gradient(to top, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0.8) 55%, transparent 100%);

            padding: 40px 15px 15px;

            z-index: 3;

            text-align: center;

            color: white;

        }



        .pm-role {

            display: block;

            font-size: 13px;

            font-weight: 500;

            color: #cbd5e1;

            margin-bottom: 5px;

        }



        .pm-company {

            font-size: 14px;

            font-weight: 700;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 6px;

        }



        /* Custom Navigation (Like Image) */

        .pm-nav-wrapper {

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 20px;

            margin-top: 35px;

        }



        .pm-nav-btn {

            width: 36px;

            height: 36px;

            border-radius: 50%;

            border: 1px solid #cbd5e1;

            background: #ffffff;

            color: #334155;

            display: flex;

            align-items: center;

            justify-content: center;

            cursor: pointer;

            transition: 0.3s;

            font-size: 12px;

        }



        .pm-nav-btn:hover {

            background: var(--primary);

            color: white;

            border-color: var(--primary);

            box-shadow: 0 4px 10px rgba(69, 168, 63, 0.3);

        }



        /* Custom Dashed Dots */

        .pm-dots-container {

            display: flex;

            align-items: center;

            gap: 6px;

        }



        .pm-dots-container .owl-dot span {

            display: block;

            width: 12px;

            height: 4px;

            background: #cbd5e1;

            border-radius: 4px;

            transition: 0.3s;

            margin: 0;

        }



        .pm-dots-container .owl-dot.active span {

            width: 25px;

            background: #0f172a;

        }



        /* =========================================

       PLACEMENT SUPPORT SECTION DESIGN

       ========================================= */

        .placement-grid {

            display: flex;

            flex-wrap: wrap;

            justify-content: center;

            gap: 20px;

            max-width: 1000px;

            margin: 0 auto;

        }



        .p-box {

            background: #ffffff;

            border: 1px solid rgba(69, 168, 63, 0.15);

            /* Light border */

            padding: 25px 20px;

            border-radius: 16px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            width: 320px;

            /* பாக்ஸ் அளவு */

            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);

            transition: var(--transition);

        }



        .p-box:hover {

            transform: translateY(-5px);

            box-shadow: 0 10px 25px rgba(69, 168, 63, 0.1);

            border-color: var(--primary);

        }



        .p-text {

            font-weight: 700;

            color: var(--text-heading);

            font-size: 15px;

            line-height: 1.3;

        }



        .p-icon {

            width: 50px;

            height: 50px;

            background: var(--primary-light);

            color: var(--primary);

            border-radius: 12px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 20px;

            flex-shrink: 0;

        }



        /* Responsive adjustment */

        @media (max-width: 768px) {

            .p-box {

                width: 100%;

            }

        }



        /* =========================================

   PREMIUM COMPARISON CARD

   ========================================= */

        .comparison-card {

            max-width: 900px;

            margin: 0 auto;

            background: #ffffff;

            border-radius: 30px;

            overflow: hidden;

            border: 1px solid #e2e8f0;

            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);

        }



        .comp-row {

            display: grid;

            grid-template-columns: 2fr 1.5fr 1fr;

            padding: 25px 40px;

            align-items: center;

            border-bottom: 1px solid #f1f5f9;

            transition: 0.3s;

        }



        .comp-row.head {

            background: #f8fafc;

            font-weight: 800;

            color: var(--secondary);

            font-size: 16px;

        }



        .comp-row:hover {

            background: #fbfdff;

        }



        .comp-row.highlight {

            background: var(--primary-light, #f0fdf4);

            /* Added fallback color */

            border-left: 5px solid var(--primary, #16a34a);

        }



        .c-col {

            font-size: 15px;

            color: var(--text-main);

        }



        .c-col.label {

            font-weight: 700;

            color: var(--text-heading);

        }



        /* Brand Styling */

        .c-col.brand {

            color: var(--primary, #16a34a);

            font-size: 24px;

            font-weight: 900;

        }



        .c-col.brand-text {

            color: var(--primary, #16a34a);

            font-weight: 800;

        }



        /* Check & Times Icons Styling */

        .c-col i.fa-check-circle {

            color: var(--primary, #16a34a);

            font-size: 24px;

        }



        .c-col i.fa-times-circle {

            color: #f87171;

            font-size: 24px;

        }



        .c-col.other-text {

            color: var(--text-muted, #64748b);

            font-weight: 500;

        }



        /* =========================================

   MOBILE RESPONSIVE (UPDATED)

   ========================================= */

        @media (max-width: 768px) {



            /* Hide the normal table header on mobile */

            .comp-row.head {

                display: none;

            }



            /* Change to 2 columns for mobile */

            .comp-row {

                grid-template-columns: 1fr 1fr;

                padding: 20px 15px;

                gap: 15px;

                text-align: center;

                border-left: none;

                /* Reset highlight border */

                border-top: 4px solid transparent;

            }



            .comp-row.highlight {

                border-left: none;

                border-top: 4px solid var(--primary, #16a34a);

                /* Move border to top for mobile */

            }



            /* Make Feature Label take full width at the top */

            .c-col.label {

                grid-column: span 2;

                background: #f8fafc;

                padding: 10px;

                border-radius: 8px;

                font-size: 16px;

            }



            /* Add "Coderead Academy" & "Others" title above mobile content dynamically */

            .c-col:nth-child(2)::before {

                content: "Coderead Academy";

                display: block;

                font-size: 11px;

                color: #64748b;

                text-transform: uppercase;

                font-weight: 700;

                margin-bottom: 8px;

                letter-spacing: 0.5px;

            }



            .c-col:nth-child(3)::before {

                content: "Others";

                display: block;

                font-size: 11px;

                color: #64748b;

                text-transform: uppercase;

                font-weight: 700;

                margin-bottom: 8px;

                letter-spacing: 0.5px;

            }



            .c-col.brand-text,

            .c-col.other-text {

                font-size: 14px;

            }

        }



        /* =========================================

       PRICING SECTION DESIGN

       ========================================= */

        .pricing-container {

            display: flex;

            justify-content: center;

            gap: 17px;

            flex-wrap: wrap;

            margin-bottom: 40px;

            align-items: stretch;

            /* Rendu card-um ore height la irukka */

        }



        .price-card {

            background: #ffffff;

            border: 1px solid #e2e8f0;

            border-radius: 24px;

            padding: 30px;

            width: 290px;

            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);

            transition: 0.3s;

            display: flex;

            flex-direction: column;

            /* Content-a mela irunthu kela adukka */

            position: relative;

            /* Offer tag position panna */

        }



        /* Transform scale-a remove panniyachu, so ore size la irukkum */

        .price-card.featured {

            border: 2px solid var(--primary, #16a34a);

        }



        /* Missing aana Offer Tag kaana CSS */

        .offer-tag {

            position: absolute;

            top: -15px;

            left: 50%;

            transform: translateX(-50%);

            background: var(--primary, #16a34a);

            color: white;

            padding: 5px 20px;

            border-radius: 20px;

            font-size: 13px;

            font-weight: 700;

            letter-spacing: 0.5px;

            text-transform: uppercase;

            box-shadow: 0 4px 10px rgba(22, 163, 74, 0.3);

        }



        .price-header h3 {

            font-size: 32px;

            color: var(--text-heading);

        }



        .old-price {

            font-size: 18px;

            color: #94a3b8;

            text-decoration: line-through;

            margin-left: 10px;

        }



        .price-header p {

            font-size: 13px;

            color: var(--text-muted);

            margin-top: 5px;

        }



        .features-list {

            list-style: none;

            margin: 25px 0;

            flex-grow: 1;

            /* Button-a bottom ku thalla ithu help pannum */

        }



        .features-list li {

            margin-bottom: 15px;

            color: var(--text-main);

            font-weight: 600;

            display: flex;

            align-items: center;

            gap: 10px;

        }



        .features-list li i {

            color: var(--primary, #16a34a);

        }



        .apply-btn {

            display: block;

            text-align: center;

            background: var(--primary, #16a34a);

            color: white;

            padding: 15px;

            border-radius: 12px;

            font-weight: 700;

            text-decoration: none;

            margin-top: auto;

            /* Rendu button um ore nerkotla irukka */

            transition: 0.3s;

        }



        .apply-btn:hover {

            opacity: 0.9;

            transform: translateY(-2px);

        }



        /* Exclusive Banner */

        .exclusive-offer {

            max-width: 800px;

            margin: 0 auto;

            background: var(--primary-light, #f0fdf4);

            padding: 30px;

            border-radius: 20px;

            text-align: center;

        }



        .discount-badge {

            display: inline-block;

            background: white;

            color: var(--primary, #16a34a);

            padding: 10px 25px;

            border-radius: 50px;

            font-weight: 800;

            font-size: 20px;

            margin: 10px 0;

            border: 2px solid var(--primary, #16a34a);

        }



        .timer-text {

            color: var(--secondary);

            font-weight: 700;

            font-size: 14px;

        }



        .cta-box {

            margin-top: 20px;

        }



        .cta-btns {

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 15px;

            margin-top: 15px;

        }



        .syllabus-link {

            text-decoration: underline;

            color: var(--text-muted);

            font-weight: 600;

        }


        /* =========================================
   MENTOR SECTION DESIGN (UPDATED)
   ========================================= */

        :root {
            --primary-green: #a8d5ba;
            --dark-slate: #0f172a;
            --text-muted: #0f172a;
        }

        .mentor-card {
            position: relative;
            height: 400px;
            /* லோகோ சேர்த்திருப்பதால் உயரத்தை சிறிது அதிகரித்துள்ளேன் */
            border-radius: 24px;
            overflow: hidden;
            margin: 10px;
            background: linear-gradient(180deg, #e6f4e5 0%, #a8d5ba 100%);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: 0.4s ease-in-out;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .mentor-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        /* Grid Background Effect */
        .mentor-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, 0.2) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.2) 1px, transparent 1px);
            background-size: 20px 20px;
            z-index: 1;
        }

        .mentor-top {
            position: absolute;
            bottom: 90px;
            left: 0;
            right: 0;
            z-index: 3;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(5px);
            width: fit-content;
            margin: 0 auto;
            padding: 5px 15px;
            border-radius: 50px;
        }

        .m-name {
            font-weight: 800;
            color: var(--dark-slate);
            font-size: 14px;
            text-transform: capitalize;
        }

        .linkedin-icon {
            color: #0a66c2;
            font-size: 16px;
            transition: 0.3s;
        }

        .mentor-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            z-index: 2;
        }

        .mentor-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 4;
            background: rgba(15, 23, 42, 0.9);
            /* Dark semi-transparent */
            backdrop-filter: blur(10px);
            color: white;
            padding: 15px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .m-role {
            display: block;
            font-weight: 600;
            font-size: 12px;
            margin-bottom: 8px;
            color: #f8fafc;
        }

        /* Company Logo and Name Wrapper */
        .m-company {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            padding: 5px 10px;
            border-radius: 8px;
        }

        .c-logo {
            width: 20px !important;
            height: 20px !important;
            object-fit: contain;
            background: white;
            border-radius: 3px;
            padding: 2px;
        }

        .c-name {
            font-size: 12px;
            color: #cbd5e1;
            font-weight: 500;
        }

        .row {

            display: flex;

            align-items: center;

        }



        .col-sm-6 {

            width: 50%;

            /* border: 2px solid green; */

            /* border-radius:10px; */

            margin: 10px;

            padding: 10px;

        }



        .pm-98 {

            margin: 10px;

            /* border: 1px solid green; */

        }
    </style>

</head>



<body>
<?php include __DIR__ . '/includes/gtm-body.php'; ?>



    <nav>

        <div class="logo">

            <a href="index.php">

                <img src="new/ll.png" style="width:120px; display: block;" alt="Coderead Logo">

            </a>

        </div>

        <div class="d-flex g5">

            <ul>

                <li><a href="#home">Home</a></li>

                <li><a href="#about">About</a></li>

                <li><a href="#courses">Courses</a></li>

                <li><a href="#register">Contact</a></li>

            </ul>

            <div class="nav-right">

                <a href="#register" class="nav-btn">Apply Now</a>

            </div>

        </div>

    </nav>



    <!-- Hero Section -->

    <section class="hero-light" id="home">

        <div class="hero-container">



            <!-- Left Side: Content & Features Grid -->

            <div class="hero-content-side">

                <div class="offer-badge">

                    <i class="fas fa-bolt"></i> Apply now to unlock offer!

                </div>



                <h1>Become a <span class="gradient-text">MERN Stack

                        Developer</span> with Certificates</h1>

                <p class="hero-description">

                    Learn from the best, build real-world projects, and get

                    placement-ready for a successful fullstack

                    career!

                </p>



                <div class="quick-features-container">



                    <!-- Google Review Badge (Exact Match) -->

                    <div class="google-rating-badge">

                        <span>4.9</span>

                        <i class="fas fa-star star"></i>

                        <!--<span>3k+</span>-->

                        <img src="new/re.webp" alt="Google" class="g-icon">

                        <span>Reviews</span>

                    </div>



                    <!-- Cards Grid (4 Columns) -->

                    <div class="qf-grid">

                        <div class="qf-card">

                            <h4><i class="fas fa-circle live-dot"></i>

                                Live</h4>

                            <p>Online Classes</p>

                        </div>

                        <div class="qf-card">

                            <h4>Developer</h4>

                            <p>Trainers</p>

                        </div>

                        <div class="qf-card">

                            <h4>5-Months</h4>

                            <p>Expert course</p>

                        </div>

                        <div class="qf-card">

                            <h4>100%</h4>

                            <p>Placement Support</p>

                        </div>

                        <div class="qf-card">

                            <h4>1:1</h4>

                            <p>Mentorship</p>

                        </div>

                        <div class="qf-card">

                            <h4>1:3</h4>

                            <p>Batch Limit</p>

                        </div>

                        <div class="qf-card">

                            <h4>24/7</h4>

                            <p>Doubt Clearance</p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Right Side: Contact Form -->
            <div class="hero-form-side">
                <div class="hero-form-card" id="register">
                    <h3>Start Your Career</h3>

                    <form class="syllabusForm" method="post">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Name" required>
                        </div>

                        <div class="form-group">
                            <input type="email" name="email" placeholder="E-mail Address" required>
                        </div>

                        <div class="form-group">
                            <div class="phone-wrapper">
                                <div class="flag-code">IN +91</div>
                                <input type="tel" name="phone" placeholder="Mobile Number" style="flex:1" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Education Qualification</label>
                            <select name="education" required>
                                <option value>Select Qualification</option>
                                <option>Engineering degree (CS / IT)</option>
                                <option>Non-IT Engineering (ECE / Mech / Civil / etc.)</option>
                                <option>Non-Engineering (B.sc / B.com / BCA / etc.)</option>
                                <option>ITI Diploma</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Current Profile</label>
                            <select name="profile" required>
                                <option value>Select Profile</option>
                                <option>Student</option>
                                <option>IT Professional</option>
                                <option>Non-IT Professional</option>
                                <option>Fresher / Job-seeker</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Year of Graduation</label>
                            <select name="graduation" required>
                                <option value="">Select Year</option>
                                <?php for ($year = 2026; $year >= 2000; $year--) { ?>
                                    <option value="<?= $year ?>"><?= $year ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <button type="submit" class="apply-submit-btn">Book a Demo <i class="fas fa-arrow-right"
                                style="margin-left:6px"></i></button>

                        <p id="formMessage"></p>

                    </form>
                </div>
            </div>

        </div>
    </section>



    <!-- Wall Of Achievers -->

    <section class="bento-achievers">

        <h2 class="section-title">Our Placed <span>Students</span></h2>

        <div class="owl-carousel bento-slider owl-theme">

            <div class="item">

                <div class="bento-card">

                    <img src="Sasikumar.webp" alt="Sasikumar" class="bento-img">

                    <div class="bento-overlay">

                        <h4>Sasikumar.E</h4>

                        <span class="role">Senior software Engineer</span>

                        <div class="company-box">

                            <div class="company-brand"><img src="new/Orion_Innovation.jpg" alt="Company Logo"
                                    class="brand-logo"></div>

                            <i class="fas fa-check-circle verify-icon"></i>

                        </div>

                    </div>

                </div>

            </div>

            <div class="item">

                <div class="bento-card">

                    <img src="Annamalai.webp" alt="Annamalai" class="bento-img">

                    <div class="bento-overlay">

                        <h4>Anna malai</h4>

                        <span class="role">Senior software Engineer</span>

                        <div class="company-box">

                            <div class="company-brand"><img src="new/2.webp" alt="Company Logo" class="brand-logo">

                            </div>

                            <i class="fas fa-check-circle verify-icon"></i>

                        </div>

                    </div>

                </div>

            </div>

            <div class="item">

                <div class="bento-card">

                    <img src="Harikrishnan_J.webp" alt="Harikrishnan" class="bento-img">

                    <div class="bento-overlay">

                        <h4>Harikrishnan.J</h4>

                        <span class="role">Technical lead</span>

                        <div class="company-box">

                            <div class="company-brand"><img src="new/3.avif" alt="Company Logo" class="brand-logo">

                            </div>

                            <i class="fas fa-check-circle verify-icon"></i>

                        </div>

                    </div>

                </div>

            </div>

            <div class="item">

                <div class="bento-card">

                    <img src="Magesh_sekar.webp" alt="Magesh" class="bento-img">

                    <div class="bento-overlay">

                        <h4>Magesh</h4>

                        <span class="role">Senior software Developer</span>

                        <div class="company-box">

                            <div class="company-brand"><img src="new/4.png" alt="Company Logo" class="brand-logo"></div>

                            <i class="fas fa-check-circle verify-icon"></i>

                        </div>

                    </div>

                </div>

            </div>

            <div class="item">
                <div class="bento-card">
                    <img src="Priyanka J.webp" alt="Priyanka" class="bento-img">

                    <div class="bento-overlay">
                        <h4>Priyanka.S</h4>
                        <span class="role">Professional 1 product developer</span>

                        <div class="company-box">
                            <div class="company-brand"><img src="new/5.png" alt="Company Logo" class="brand-logo"></div>
                            <i class="fas fa-check-circle verify-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="item">
                <div class="bento-card">
                    <img src="Harini_KPR.webp" alt="Harini" class="bento-img">

                    <div class="bento-overlay">
                        <h4>Harini KPR</h4>
                        <span class="role">Senior technical lead</span>

                        <div class="company-box">
                            <div class="company-brand"><img src="new/6.webp" alt="Company Logo" class="brand-logo">
                            </div>
                            <i class="fas fa-check-circle verify-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================NEW REDESIGNED MERN SECTION (LIKE IMAGE)================================= -->
    <section class="section-padding bg-light">
        <div class="container">
            <!-- Header matching the image format -->
            <div class="booming-header">
                <h2>MERN Stack (MongoDB, Express, React, Node): <span class="gradient-text">Why is it Booming?</span> <i
                        class="fas fa-sparkles"></i>
                </h2>

                <p>Product-based companies, startups, and SaaS platforms prefer MERN for fast,
                    scalable, and modern web applications.
                </p>

                <p> A single language (JavaScript) is used across frontend and backend, speeding
                    up development.</p>

                <p> MERN is widely used for real-time apps, dashboards, e-commerce
                    platforms, and cloud-native products.
                </p>
                <p>
                    Businesses keep upgrading and expanding their digital products, driving
                    demand for full-stack MERN developers.
                </p>
            </div>

            <!-- Bento Layout Grid -->
            <div class="booming-grid">

                <!-- Left Tall Card (Salary Chart) -->
                <div class="b-card left-tall-card">
                    <h3>Average Annual Salary (India)</h3>
                    <h2 class="big-value">₹3.5 - 30+ LPA</h2>
                    <p class="source">Source: GLASSDOOR & AMBITIONBOX</p>

                    <!-- SVG Chart replicating the image -->
                    <div class="chart-container">
                        <svg width="100%" height="100%" viewBox="0 0 400 220" preserveAspectRatio="none">
                            <defs>
                                <lineargradient id="barGrad" x1="0" y1="1" x2="0" y2="0">
                                    <stop offset="0%" stop-color="var(--primary-light)" stop-opacity="0" />
                                    <stop offset="100%" stop-color="var(--primary)" stop-opacity="0.4" />
                                </lineargradient>

                                <filter id="glow">
                                    <fegaussianblur stdDeviation="3" result="coloredBlur" />
                                    <femerge>
                                        <femergenode in="coloredBlur" />
                                        <femergenode in="SourceGraphic" />
                                    </femerge>
                                </filter>
                            </defs>

                            <!-- Vertical Gradient Bar -->
                            <rect x="250" y="50" width="30" height="150" fill="url(#barGrad)" rx="10" />

                            <!-- Glowing Dot -->
                            <circle cx="265" cy="55" r="7" fill="#fff" stroke="var(--primary)" stroke-width="4"
                                filter="url(#glow)" />

                            <!-- Upward Arrows inside Vertical Bar -->
                            <polygon points="265,180 260,185 270,185" fill="#fff" opacity="0.6" />
                            <polygon points="265,160 260,165 270,165" fill="#fff" opacity="0.6" />
                            <polygon points="265,140 260,145 270,145" fill="#fff" opacity="0.6" />
                            <polygon points="265,120 260,125 270,125" fill="#fff" opacity="0.6" />
                            <polygon points="265,100 260,105 270,105" fill="#fff" opacity="0.6" />
                            <polygon points="265,80 260,85 270,85" fill="#fff" opacity="0.6" />

                            <!-- The Curved Wave Line -->
                            <path d="M 10 190 
                     C 40 180, 70 180, 90 150 
                     C 110 120, 140 150, 170 140 
                     C 200 130, 220 90, 265 55 
                     C 300 20, 320 60, 350 40 
                     C 370 20, 390 10, 400 10" fill="none" stroke="var(--primary)" stroke-width="4"
                                stroke-linecap="round" />

                            <!-- Updated X Axis Labels -->
                            <text x="30" y="215" font-size="11" fill="var(--text-muted)" font-weight="600">3.5L</text>
                            <text x="110" y="215" font-size="11" fill="var(--text-muted)" font-weight="600">7L</text>
                            <text x="190" y="215" font-size="11" fill="var(--text-muted)" font-weight="600">15L</text>
                            <text x="265" y="215" font-size="12" fill="var(--text-heading)" font-weight="800"
                                text-anchor="middle">18L</text>
                            <text x="350" y="215" font-size="11" fill="var(--text-muted)" font-weight="600">30L+</text>
                        </svg>
                    </div>

                    <!-- Added Salary Breakdown Details -->
                    <div class="salary-breakdown" style="margin-top: 15px; text-align: left;">
                        <p style="margin: 5px 0; font-size: 14px; color: var(--text-muted);">
                            <strong style="color: var(--text-heading);">● Entry-level:</strong> ~₹3.5 – 7 LPA
                        </p>
                        <p style="margin: 5px 0; font-size: 14px; color: var(--text-muted);">
                            <strong style="color: var(--text-heading);">● Mid-level (3–6 yrs):</strong> ~₹8 – 18 LPA
                        </p>
                        <p style="margin: 5px 0; font-size: 14px; color: var(--text-muted);">
                            <strong style="color: var(--text-heading);">● Senior (6+ yrs):</strong> ~₹15 – 30+ LPA <br>
                            <span style="font-size: 12px; opacity: 0.8; padding-left: 12px;">(Higher in product
                                companies)</span>
                        </p>
                    </div>
                </div>

                <!-- Right Column (Two Stacked Cards) -->
                <div class="b-right-col">

                    <!-- Top Right Card (Growth) -->
                    <div class="b-card">
                        <div class="b-split-card">
                            <div class="text-content">
                                <h3>MERN Stack – Explosive Growth in India</h3>
                                <!--<h2 class="big-value">300%</h2>-->
                                <p class="desc"> India’s tech ecosystem is rapidly adopting JavaScript-based full-stack
                                    development</p>

                                <p class="desc"> Strong IT job market growth driven by web, cloud, and real-time
                                    applications</p>

                                <p class="desc">High demand across startup hubs, SaaS companies, and product-based
                                    tech centers </p>
                            </div>

                            <!-- Mini Line Chart -->
                            <!--<div class="mini-chart">-->
                            <!--    <svg viewBox="0 0 100 100">-->
                            <!--        <path-->
                            <!--            d="M 0 80 C 20 70, 40 80, 50 60 C 60 40, 70 40, 85 15"-->
                            <!--            fill="none"-->
                            <!--            stroke="var(--primary)"-->
                            <!--            stroke-width="4"-->
                            <!--            stroke-linecap="round" />-->
                            <!--        <circle cx="85" cy="15" r="5"-->
                            <!--            fill="#fff" stroke="var(--primary)"-->
                            <!--            stroke-width="3"-->
                            <!--            filter="url(#glow)" />-->
                            <!--    </svg>-->
                            <!--</div>-->
                        </div>
                    </div>

                    <!-- Bottom Right Card (Opportunities) -->
                    <div class="b-card">
                        <div class="b-split-card">
                            <div class="text-content">
                                <h3>Diverse Opportunities (MERN Stack)</h3>
                                <!--<h2 class="big-value">90%</h2>-->
                                <p class="desc"> Product companies & SaaS platforms: ~30–35% </p>
                                <p class="desc"> IT services & consulting: ~25–30%</p>
                                <p class="desc"> Startups & digital agencies: ~20–25%</p>
                                <p class="desc"> E-commerce, ed-tech, fintech, gov-tech, others: ~15–20% </p>
                            </div>

                            <!-- Circular Icon -->
                            <!--<div class="icon-circular">-->
                            <!--    <i class="fas fa-sitemap"></i>-->
                            <!--</div>-->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Definition Box (Unchanged but matches perfectly) -->
            <div class="definition-box">
                <i class="fab fa-react bg-icon"></i>
                <h3 style="color:white;"><i class="fas fa-layer-group" style=" margin-right:8px;"></i>
                    Introduction to MERN Stack</h3>

                <p><i class="fas fa-chevron-right" style="color:var(--secondary); margin-right:8px"></i>
                    MERN Stack Development refers to building complete web
                    applications using MongoDB, Express.js, React, and Node.js,
                    covering both frontend and backend development with a single
                    programming language—JavaScript </p>

                <p><i class="fas fa-chevron-right" style="color:var(--secondary); margin-right:8px"></i>
                    A MERN full-stack developer handles client-side React
                    applications and server-side Node/Express services, ensuring
                    efficient communication between the UI, business logic, and
                    database layer.</p>
            </div>

            <!-- <div style="text-align: center; margin-top: 35px;">
                <a href="new/MERN_FSD_5_Month_syllabus - Sheet1.pdf" class="download-btn"><i class="fas fa-file-pdf"></i> Download Python Full Stack Syllabus</a>
            </div> -->

            <div style="text-align: center; margin-top: 35px;">
                <a href="javascript:void(0)" onclick="syllabesmodel('normal');" class="download-btn">
                    <i class="fas fa-file-pdf"></i> Download MERN Stack Syllabus
                </a>
            </div>
        </div>
    </section>

    <style>
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: none;

            /* CENTERING */
            display: flex;
            align-items: center;
            justify-content: center;

            z-index: 9999;
        }

        .modal-box {
            background: #fff;
            padding: 30px;
            width: 420px;
            max-width: 90%;
            border-radius: 12px;
            position: relative;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .modal-box {
            animation: modalZoom .3s ease;
        }

        @keyframes modalZoom {
            from {
                transform: scale(.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .close-modal {
            position: absolute;
            right: 15px;
            top: 10px;
            font-size: 22px;
            cursor: pointer;
        }
    </style>

    <!-- Modal -->
    <div id="syllabusModal" class="modal-overlay">
        <div class="modal-box">
            <span class="close-modal">&times;</span>
            <h3>Start Your Career</h3>

            <form class="syllabusForm" method="post">
                <input type="hidden" value="one" name="pdf_type" id="pdf_type">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Name" required>
                </div>

                <div class="form-group">
                    <input type="email" name="email" placeholder="E-mail Address" required>
                </div>

                <div class="form-group">
                    <div class="phone-wrapper">
                        <div class="flag-code">IN +91</div>
                        <input type="tel" name="phone" placeholder="Mobile Number" style="flex:1" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Education Qualification</label>
                    <select name="education" required>
                        <option value>Select Qualification</option>
                        <option>Engineering degree (CS / IT)</option>
                        <option>Non-IT Engineering (ECE / Mech / Civil / etc.)</option>
                        <option>Non-Engineering (B.sc / B.com / BCA / etc.)</option>
                        <option>ITI Diploma</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Current Profile</label>
                    <select name="profile" required>
                        <option value>Select Profile</option>
                        <option>Student</option>
                        <option>IT Professional</option>
                        <option>Non-IT Professional</option>
                        <option>Fresher / Job-seeker</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Year of Graduation</label>
                    <select name="graduation" required>
                        <option value="">Select Year</option>
                        <?php for ($year = 2026; $year >= 2000; $year--) { ?>
                            <option value="<?= $year ?>"><?= $year ?></option>
                        <?php } ?>
                    </select>
                </div>

                <button type="submit" class="apply-submit-btn">Submit & Download <i class="fas fa-arrow-right"
                        style="margin-left:6px"></i></button>

                <p id="formMessage"></p>

            </form>
        </div>
    </div>


    <!-- Placement Carousel -->
    <section class="placement-carousel-sec" style="padding: 80px 8%; background: white;">
        <h2 class="section-title">Hired by the Best: <span>Where Our Alumni Work</span></h2>

        <div class="owl-carousel owl-theme placement-carousel">
            <div class="placement-card"><img src="new/c (1).jpg" alt="Company 1"></div>
            <div class="placement-card"><img src="new/c (2).png" alt="Company 4"></div>
            <div class="placement-card"><img src="new/c (4).jpg" alt="Company 5"></div>
            <div class="placement-card"><img src="new/c (6).jpg" alt="Company 6"></div>
            <div class="placement-card"><img src="new/c (7).jpg" alt="Company 6"></div>
            <div class="placement-card"><img src="new/c (8).jpg" alt="Company 6"></div>
            <div class="placement-card"><img src="new/c (9).jpg" alt="Company 6"></div>
            <div class="placement-card"><img src="new/c (10).jpg" alt="Company 6"></div>
            <div class="placement-card"><img src="new/c (11).jpg" alt="Company 6"></div>
            <div class="placement-card"><img src="new/c (12).jpg" alt="Company 6"></div>
            <div class="placement-card"><img src="new/c (13).jpg" alt="Company 6"></div>
            <div class="placement-card"><img src="new/c (14).jpg" alt="Company 6"></div>
            <div class="placement-card"><img src="new/c (15).jpg" alt="Company 6"></div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <h2 class="section-title">Upskill With Guidance From
                <span>Expert Mentors</span> <i class="fas fa-sparkles" style="color: #45a83f;"></i>
            </h2>

            <p class="section-subtitle" style="text-align:center;">Go beyond theory with hands-on
                guidance and personalized mentorship from our
                experienced professionals.</p>
            <br>

            <div class="owl-carousel mentor-carousel owl-theme">

                <!-- Mentor Card 1: Arjun -->
                <div class="item">
                    <div class="mentor-card">
                        <div class="mentor-top">
                            <span class="m-name">Arjun Gunaseelan</span>
                            <!-- <a href="#" target="_blank"><i class="fab fa-linkedin linkedin-icon"></i></a> -->
                        </div>

                        <img src="new/Arjun.jpeg" alt="Arjun Gunaseelan" class="mentor-img">

                        <div class="mentor-bottom">
                            <span class="m-role">software Engineer</span>
                            <div class="m-company">
                                <!-- <img src="logos/coderead-logo.png" alt="Coderead Logo" class="c-logo">  -->
                                <span class="c-name">Boeing india</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mentor Card 2: Sridhar -->
                <div class="item">
                    <div class="mentor-card">
                        <div class="mentor-top">
                            <span class="m-name">Sridhar</span>
                            <!-- <a href="#" target="_blank"><i class="fab fa-linkedin linkedin-icon"></i></a> -->
                        </div>

                        <img src="new/Sridhar.jpeg" alt="Sridhar" class="mentor-img">

                        <div class="mentor-bottom">
                            <span class="m-role">Designation Development engineer</span>
                            <div class="m-company">
                                <!-- <img src="logos/tech-solutions-logo.png" alt="Tech Solutions Logo" class="c-logo"> -->
                                <span class="c-name">Comcast</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mentor Card 3: Umarani -->
                <div class="item">
                    <div class="mentor-card">
                        <div class="mentor-top">
                            <span class="m-name">Umarani</span>
                            <!-- <a href="#" target="_blank"><i class="fab fa-linkedin linkedin-icon"></i></a> -->
                        </div>

                        <img src="new/Umarani.jpeg" alt="Umarani" class="mentor-img">

                        <div class="mentor-bottom">
                            <span class="m-role">Software Engineer</span>
                            <div class="m-company">
                                <!-- <img src="logos/software-corp-logo.png" alt="Software Corp Logo" class="c-logo"> -->
                                <span class="c-name">Software Corp</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mentor Card 4: Prasanth Manoharan -->
                <div class="item">
                    <div class="mentor-card">
                        <div class="mentor-top">
                            <span class="m-name">Prasanth Manoharan</span>
                            <!-- <a href="#" target="_blank"><i class="fab fa-linkedin linkedin-icon"></i></a> -->
                        </div>

                        <img src="new/Prasanth Manoharan.jpeg" alt="Prasanth Manoharan" class="mentor-img">

                        <div class="mentor-bottom">
                            <span class="m-role">Senior product software Engineer</span>
                            <div class="m-company">
                                <!-- <img src="logos/software-corp-logo.png" alt="Software Corp Logo" class="c-logo"> -->
                                <span class="c-name">Wolters kluwer,Chennai</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mentor Card 5: Ragav -->
                <div class="item">
                    <div class="mentor-card">
                        <div class="mentor-top">
                            <span class="m-name">R Ragavendiran </span>
                            <!-- <a href="#" target="_blank"><i class="fab fa-linkedin linkedin-icon"></i></a> -->
                        </div>

                        <img src="new/Ragav.jpeg" alt="Ragav" class="mentor-img">

                        <div class="mentor-bottom">
                            <span class="m-role">Lead Technical consultant
                            </span>
                            <div class="m-company">
                                <!-- <img src="logos/software-corp-logo.png" alt="Software Corp Logo" class="c-logo"> -->
                                <span class="c-name">HSO India Pvt Ltd,
                                    Bengaluru
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mentor Card 6: Saravanan -->
                <div class="item">
                    <div class="mentor-card">
                        <div class="mentor-top">
                            <span class="m-name">Saravanan Pari
                            </span>
                            <!-- <a href="#" target="_blank"><i class="fab fa-linkedin linkedin-icon"></i></a> -->
                        </div>

                        <img src="new/saravanan.jpeg" alt="Saravanan" class="mentor-img">

                        <div class="mentor-bottom">
                            <span class="m-role">Manager, Production Support
                            </span>
                            <div class="m-company">
                                <!-- <img src="logos/software-corp-logo.png" alt="Software Corp Logo" class="c-logo"> -->
                                <span class="c-name">IQVIA</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>



        </div>
    </section>



    <!-- ==========================================

         INDUSTRY PROJECTS SECTION (LIKE IMAGE DESIGN)

         ========================================== -->

    <section class="projects-mentor-section">
        <div class="container">
            <h2 class="section-title" style="color:white;">Industry Projects for
                our students <i class="fas fa-sparkles" style="color: #a855f7;"></i>
            </h2>

            <p class="subtitle">Go beyond theory with hands-on practice.

                Build real-world applications to master your

                tech stack and impress top recruiters.</p>



            <div class="row">

                <div class="col-sm-6">

                    <div class="owl-carousel owl-theme projects-carousel">

                        <!-- Project Card 5 (Purple) -->

                        <div class="item">
                            <div class="pm-98">
                                <img src="new/projects/Speto.jpeg" style="width:auto;" alt="Task Manager" class="pm-img">

                            </div>
                        </div>
                        <!-- Project Card 2 (Green) -->

                        <div class="item">
                            <div class="pm-98">
                                <img src="new/ryitu.jpeg" style="width:auto;" alt="Netflix Clone" class="pm-img">
                            </div>
                        </div>

                        <div class="item">
                            <div class="pm-98">
                                <img src="new/projects/getmye.jpeg" style="width:auto;" alt="Chat App" class="pm-img">
                            </div>
                        </div>
                        <!-- Project Card 4 (Green) -->
                        <div class="item">
                            <div class="pm-98">
                                <img src="new/projects/bigiluh.jpeg" style="width:auto;" alt="E-Commerce App" class="pm-img">
                            </div>
                        </div>
                        <!-- Project Card 5 (Purple) -->
                        <div class="item">
                            <div class="pm-98">
                                <img src="new/projects/Finnance.jpeg" style="width:auto;" alt="Task Manager" class="pm-img">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-sm-6">

                    <div class="owl-carousel owl-theme projects-carousel">
                        <!-- Project Card 5 (Purple) -->
                        <div class="item">
                            <div class="pm-98">
                                <img src="new/sm-project/Menswear.jpeg" alt="Task Manager" class="pm-img">
                            </div>
                        </div>
                        <!-- Project Card 1 (Purple) -->
                        <div class="item">
                            <div class="pm-98">
                                <!-- Project Mockup Image -->
                                <img src="new/sm-project/cookdcode.jpeg" alt="Zomato Clone" class="pm-img">
                            </div>
                        </div>
                        <!-- Project Card 5 (Purple) -->
                        <div class="item">
                            <div class="pm-98">
                                <img src="new/sm-project/Turfy.jpeg" alt="Task Manager" class="pm-img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </section>



    <!-- Placement Support Section -->

    <section class="section-padding">

        <div class="container">

            <h2 class="section-title">Get Hired with Our <span>End-to-End

                    Placement Support</span> <i class="fas fa-sparkles" style="color: #45a83f;"></i></h2>



            <div class="placement-grid">

                <!-- LinkedIn Support -->

                <div class="p-box">

                    <div class="p-text">LinkedIn Support</div>

                    <div class="p-icon"><i class="fab fa-linkedin"></i></div>

                    <!-- Note: fab class is for brands like LinkedIn -->

                </div>



                <!-- ATS Resume Building -->

                <div class="p-box">

                    <div class="p-text">ATS Resume Building</div>

                    <div class="p-icon"><i class="fas fa-file-invoice"></i></div>

                </div>



                <!-- Mock Interview -->

                <div class="p-box">

                    <div class="p-text">Mock Interviews</div>

                    <div class="p-icon"><i class="fas fa-user-tie"></i></div>

                </div>



                <!-- Job Opportunities -->

                <div class="p-box">

                    <div class="p-text">Job Opportunities</div>

                    <div class="p-icon"><i class="fas fa-handshake"></i></div>

                </div>

            </div>

        </div>

    </section>

    <!-- Reviews Section -->

    <section class="review-section" id="about">

        <div class="container">

            <h2 class="section-title" style="color:white">Success Stories</h2>

            <div class="owl-carousel owl-theme review-carousel">

                <div class="owl-item-card">

                    <div class="review-user">

                        <div class="user-avatar">AD</div>

                        <div class="user-info">

                            <h4>Aravindh Dhanush</h4>

                            <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>

                        </div>

                    </div>

                    <p>"I'm gaining valuable practical skills that will help

                        me build a strong career in tech. The

                        trainers are very supportive and knowledgeable."</p>

                </div>

                <div class="owl-item-card">

                    <div class="review-user">

                        <div class="user-avatar">AF</div>

                        <div class="user-info">

                            <h4>Asim Farhath</h4>

                            <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>

                        </div>

                    </div>

                    <p>"My mentor, Sakthi bro, explains concepts clearly and

                        supports me whenever I have doubts. Really

                        happy to be part of this institute!"</p>

                </div>

                <div class="owl-item-card">

                    <div class="review-user">

                        <div class="user-avatar">G</div>

                        <div class="user-info">

                            <h4>Godwin</h4>

                            <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>

                        </div>

                    </div>

                    <p>"The CTC (Cook The Code) technique helps in breaking

                        down complex logic into simpler steps. It's

                        a great booster to my GitHub profile."</p>

                </div>

                <div class="owl-item-card">

                    <div class="review-user">

                        <div class="user-avatar">KR</div>

                        <div class="user-info">

                            <h4>Kalidoss Ramamoorthi</h4>

                            <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>

                        </div>

                    </div>

                    <p>"Impressed with the CWC technique. Many institutes

                        ignore logic building, but here my ability is

                        improving day by day."</p>

                </div>

                <div class="owl-item-card">

                    <div class="review-user">

                        <div class="user-avatar">KY</div>

                        <div class="user-info">

                            <h4>Kayal Yazh</h4>

                            <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>

                        </div>

                    </div>

                    <p>"Simple, well-structured, and student-friendly.

                        Regular practice sessions help improve coding

                        skills and confidence."</p>

                </div>

            </div>

        </div>

    </section>



    <section class="section-padding">

        <div class="container">

            <h2 class="section-title">Why Choose <span>Coderead

                    Academy</span> Over the Rest</h2>



            <div class="comparison-card">

                <!-- Header Row -->

                <div class="comp-row head">

                    <div class="c-col">Features</div>

                    <div class="c-col brand">Coderead Academy</div>

                    <div class="c-col">Others</div>

                </div>



                <!-- Body Rows -->



                <div class="comp-row highlight">

                    <div class="c-col label">After Class Support</div>

                    <div class="c-col brand-text">Mail, Chat & Call -

                        24/7</div>

                    <div class="c-col other-text">Chat Only</div>

                </div>






                <div class="comp-row">

                    <div class="c-col label">ATS resume building</div>

                    <div class="c-col brand"><i class="fas fa-check-circle"></i></div>

                    <div class="c-col"><i class="fas fa-times-circle"></i></div>

                </div>
                <div class="comp-row">

                    <div class="c-col label">Linked in support</div>

                    <div class="c-col brand"><i class="fas fa-check-circle"></i></div>

                    <div class="c-col"><i class="fas fa-times-circle"></i></div>

                </div>
                <div class="comp-row">

                    <div class="c-col label">1:1 session ,on the shoes training</div>

                    <div class="c-col brand"><i class="fas fa-check-circle"></i></div>

                    <div class="c-col"><i class="fas fa-times-circle"></i></div>

                </div>

            </div>

        </div>

    </section>



    <footer>

        <div class="container">

            <h2>Start Your Success Story Today</h2>

            <p>From Learning Material to Creating Material.</p>

            <div class="social-links">



                <a href="https://www.facebook.com/61576813349606/"><i class="fab fa-facebook"></i></a>

                <a href="https://m.youtube.com/@codereadacademy"><i class="fab fa-youtube"></i></a>

                <a href="https://www.instagram.com/coderead.academy/?igsh=MXQ4c2xhNmVnaGI1ZQ%3D%3D"><i
                        class="fab fa-instagram"></i></a>

            </div>

            <ul style="list-style: none; padding: 0; margin: 18px 0 12px; display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
                <li><a href="terms-conditions.php" style="color: #0f172a; text-decoration: none; font-weight: 600; font-size: 14px;">Terms &amp; Conditions</a></li>
                <li><a href="privacy-policy.php" style="color: #0f172a; text-decoration: none; font-weight: 600; font-size: 14px;">Privacy Policy</a></li>
            </ul>
            <p style="margin-top: 12px; font-size: 13px; color: #0f172a; line-height: 1.7;">
                <strong>CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED</strong><br>
                T.S.NO: 1313 /A2, 9C/6-1 BARATHI NAGAR, Kumbakonam, Kumbakonam, Thanjavur- 612001, Tamil Nadu<br>
                Email: <a href="mailto:mohamedyaseen@coderead.in" style="color: #16a34a; font-weight: 600; text-decoration: none;">mohamedyaseen@coderead.in</a> |
                Phone: <a href="tel:+918220177221" style="color: #16a34a; font-weight: 600; text-decoration: none;">+91 8220177221</a>
            </p>
            <p style="margin-top: 14px; font-size: 13px; color: #0f172a;">&copy; 2026 CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED. All Rights Reserved.</p>

        </div>

    </footer>



    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>


    <script>
        // Function to handle which button is clicked and open modal
        function syllabesmodel(types) {
            // Hidden input-il value-ai set seiyum (normal or popular)
            document.getElementById('pdf_type').value = types;
            // Modal-ai open seiyum
            $("#syllabusModal").css("display", "flex").hide().fadeIn();
        }

        $(document).ready(function() {
            // Modal-ai close seiya
            $(".close-modal").click(function() {
                $("#syllabusModal").fadeOut();
            });

            // Form Submit logic
            $(".syllabusForm").submit(function(e) {
                e.preventDefault();

                var form = $(this);
                var messageBox = $("#formMessage"); // Form message display
                var selectedType = $("#pdf_type").val(); // 'normal' or 'popular'

                messageBox.html("Submitting...").css("color", "green");

                $.ajax({
                    url: "syllabus_career_form_insert.php",
                    type: "POST",
                    data: form.serialize(),
                    success: function(response) {
                        if (response.trim() == "success") {
                            if (window.trackLeadConversion) {
                                window.trackLeadConversion('lead_submit', { course: 'mern_fullstack', pdf_type: selectedType });
                                window.trackLeadConversion('syllabus_download', { course: 'mern_fullstack', pdf_type: selectedType });
                            }
                            form[0].reset();
                            messageBox.html("Success! Your download is starting...");


                            var pdfPath = "";
                          if (selectedType === 'one') {
    // 3 month AI powered mern stack.pdf
    pdfPath = "pdf/mern/3%20month%20AI%20powered%20mern%20stack.pdf";
} 
else if (selectedType === 'two') {
    // 21-Day-AI-Powered-MERN-Stack-Roadmap (1).pdf
    pdfPath = "pdf/mern/21-Day-AI-Powered-MERN-Stack-Roadmap%20(1).pdf";
} 
else if (selectedType === 'three') {
    // 45 - Days AI-Powered-MERN-Stack.pptx.pdf (1).pdf
    pdfPath = "pdf/mern/45%20-%20Days%20AI-Powered-MERN-Stack.pptx.pdf%20(1).pdf";
} 
else if (selectedType === 'five') {
    // 100-Days-AI Powered Mern Stack.pdf
    pdfPath = "pdf/mern/100-Days-AI%20Powered%20Mern%20Stack.pdf";
}
// ஒருவேளை மேலேயுள்ள எதுவும் இல்லை என்றால் (Fallback)
else {
    pdfPath = "pdf/mern/21-Day-AI-Powered-MERN-Stack-Roadmap%20(1).pdf";
}


                            window.location.href = pdfPath;


                            setTimeout(function() {
                                $("#syllabusModal").fadeOut();
                            }, 3000);
                        } else {
                            messageBox.html("Something went wrong. Please try again.").css(
                                "color", "red");
                        }
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {

            $(".workshop-carousel").owlCarousel({

                loop: true,

                margin: 20,

                nav: false,

                dots: true,

                autoplay: true,

                autoplayTimeout: 3000,

                autoplayHoverPause: true,

                responsive: {

                    0: {

                        items: 1

                    },

                    768: {

                        items: 2

                    },

                    1000: {

                        items: 3

                    }

                }

            });



            $(".review-carousel").owlCarousel({

                loop: true,

                margin: 20,

                nav: false,

                dots: true,

                autoplay: true,

                responsive: {

                    0: {

                        items: 1

                    },

                    768: {

                        items: 2

                    },

                    1000: {

                        items: 3

                    }

                }

            });



            $(".bento-slider").owlCarousel({
                loop: true,
                margin: 15,
                nav: false,
                dots: false,
                autoplay: true,
                slideTransition: 'linear',
                autoplayTimeout: 2000,
                autoplaySpeed: 2000,
                autoplayHoverPause: true,

                responsive: {
                    0: {
                        items: 1
                    },
                    768: {
                        items: 2
                    },
                    1100: {
                        items: 5
                    }
                }
            });

        });

        // Placement / Alumni Work Carousel
        $(".placement-carousel").owlCarousel({
            loop: true,
            margin: 15,
            nav: false,
            dots: false, // லோகோக்களுக்கு Dots தேவையில்லை என்பதால் false
            autoplay: true,
            slideTransition: 'linear',
            autoplayTimeout: 2000,
            autoplaySpeed: 2000,
            autoplayHoverPause: true,

            responsive: {
                0: {
                    items: 2 // மொபைலில் 2 லோகோ
                },
                576: {
                    items: 3 // டேப்லெட்டில் 3 லோகோ
                },
                768: {
                    items: 4 // சிறிய லேப்டாப்பில் 4 லோகோ
                },
                1000: {
                    items: 6 // பெரிய ஸ்கிரீனில் 6 லோகோ
                }
            }
        });





        // Projects Section (Custom Owl Carousel matching Image Design)

        var projectOwl = $(".projects-carousel").owlCarousel({

            loop: true,

            margin: 15,

            nav: false,

            dots: false,

            autoplay: true,

            slideTransition: 'linear',

            autoplayTimeout: 2000,

            autoplaySpeed: 2000,

            autoplayHoverPause: true,

            responsive: {

                0: {

                    items: 1

                },

                576: {

                    items: 2

                },

                992: {

                    items: 2

                },

                1200: {

                    items: 2

                } // Showing 5 cards in large screens like the image

            }

        });



        // Triggering Custom Buttons

        $('.pm-prev').click(function() {

            projectOwl.trigger('prev.owl.carousel');

        });

        $('.pm-next').click(function() {

            projectOwl.trigger('next.owl.carousel');

        });

        $(".mentor-carousel").owlCarousel({

            loop: true,

            margin: 15,

            nav: false,

            dots: false,

            autoplay: true,

            slideTransition: 'linear',

            autoplayTimeout: 2000,

            autoplaySpeed: 2000,

            autoplayHoverPause: true,

            responsive: {

                0: {

                    items: 1

                },

                600: {

                    items: 2

                },

                1000: {

                    items: 4

                }

            }
        });
    </script>



</body>



</html>