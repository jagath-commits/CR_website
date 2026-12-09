<!DOCTYPE html>
<html lang="en">

<head>
<?php include __DIR__ . '/includes/gtm-head.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coderead Academy | Modern Tech Career Programs</title>
    <link rel="icon" href="logo.jpeg" type="image/x-icon" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <style>
        :root {
            --primary-green: #00c853;
            --primary-hover: #00a445;
            --dark-bg: #0f172a;
            --light-bg: #f8fafc;
            --white: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            background-color: var(--white);
            scroll-behavior: smooth;
            line-height: 1.6;
        }

        /* Typography */
        h1,
        h2,
        h3 {
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
            font-size: clamp(28px, 5vw, 42px);
            color: var(--dark-bg);
        }

        .section-title span {
            color: var(--primary-green);
            position: relative;
        }

        /* Modern Navigation Styling */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 8%;
            background: #eaeaeafc;
            /* Glassmorphism effect */
            backdrop-filter: blur(15px);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        /* Nav Menu Links */
        nav ul {
            display: flex;
            list-style: none;
            gap: 35px;
            align-items: center;
        }

        .d-flex {
            display: flex;
        }

        .g5 {
            gap: 30px;
        }

        nav ul li a {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 600;
            font-size: 15px;
            transition: 0.3s;
            position: relative;
            padding: 5px 0;
        }

        /* Hover Effect: Underline Animation */
        nav ul li a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--primary-green);
            transition: 0.3s ease;
        }

        nav ul li a:hover {
            color: var(--primary-green);
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        /* Mobile Menu Button (Optional - for future) */
        .menu-toggle {
            display: none;
            font-size: 24px;
            cursor: pointer;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            nav {
                padding: 15px 5%;
            }

            nav ul {
                display: none;
                /* Mobile view-la links hidden-ah irukkum (Optional: Toggle menu add pannalam) */
            }

            .logo img {
                width: 110px;
            }
        }

        .logo {
            font-size: 22px;
            color: var(--dark-bg);
            font-weight: 800;
            letter-spacing: 1px;
        }

        .logo span {
            color: var(--primary-green);
        }

        .nav-btn,
        .hero-btn {
            background: var(--primary-green);
            color: white;
            padding: 12px 28px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(0, 200, 83, 0.25);
            transition: var(--transition);
            border: none;
            cursor: pointer;
            display: inline-block;
        }

        .nav-btn:hover,
        .hero-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0, 200, 83, 0.4);
            background: var(--primary-hover);
        }

        /* Hero Section */
        .hero {
            background: radial-gradient(circle at top right, #1e293b, #0f172a);
            color: white;
            padding: 89px 8% 74px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            /*content: '';*/
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://www.transparenttextures.com/patterns/cubes.png');
            opacity: 0.1;
        }

        .hero h1 {
            font-size: clamp(36px, 6vw, 52px);
            margin-bottom: 24px;
            line-height: 1.1;
            position: relative;
        }

        .hero p {
            font-size: 20px;
            color: #ffffff;
            margin-bottom: 40px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
        }

        .hero ul {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-direction: column;
            align-items: center;
            list-style: none;
            margin-bottom: 45px;
            flex-wrap: wrap;
            position: relative;
        }

        .hero ul li {
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            /*min-width: 320px;*/
            /* background: rgba(255, 255, 255, 0.08); */
            padding: 0px 22px;
            border-radius: 50px;
            /* border: 1px solid rgba(255, 255, 255, 0.1); */
        }

        .hero ul li i {
            color: var(--primary-green);
        }

        /* R&D Section Background Animation */
        .rd-section {
            padding: 100px 8%;
            background: linear-gradient(-45deg, #f8fafc, #e2e8f0, #f0fdf4, #ffffff);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            position: relative;
            overflow: hidden;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }


        .rd-section::before,
        .rd-section::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: var(--primary-green);
            border-radius: 50%;
            opacity: 0.05;
            z-index: 0;
            animation: floatShape 20s infinite linear;
        }

        .rd-section::before {
            top: -100px;
            left: -100px;
        }

        .rd-section::after {
            bottom: -150px;
            right: -100px;
            width: 400px;
            height: 400px;
            animation-duration: 25s;
            animation-direction: reverse;
        }

        @keyframes floatShape {
            0% {
                transform: translate(0, 0) rotate(0deg);
            }

            50% {
                transform: translate(100px, 50px) rotate(180deg);
            }

            100% {
                transform: translate(0, 0) rotate(360deg);
            }
        }


        .rd-container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 50px;
            border-radius: 30px;
            box-shadow: var(--shadow-lg);
            position: relative;
            z-index: 2;
            border: 1px solid rgba(0, 200, 83, 0.1);
        }

        /* Workshop Section */
        .workshop-section {
            background: #0a0f1c;
            padding: 100px 8%;
        }

        .workshop-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .workshop-img-container {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            height: 280px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        }

        .workshop-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .workshop-img-container:hover img {
            transform: scale(1.1);
            filter: brightness(0.6);
        }

        .workshop-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: flex-end;
            padding: 30px;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.9), transparent);
            opacity: 0;
            transition: var(--transition);
            color: white;
            font-weight: 700;
            font-size: 18px;
        }

        .workshop-img-container:hover .workshop-overlay {
            opacity: 1;
        }

        /* Course Cards */
        .section-padding {
            padding: 60px 8%;
        }

        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 35px;
        }

        .course-card {
            background: white;
            padding: 30px 28px 26px;
            border-radius: 26px;
            border: 1px solid #e2e8f0;
            position: relative;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .course-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.08);
            border-color: var(--primary-green);
        }

        .course-card h3 {
            font-size: 20px;
            margin-bottom: 0px;
            color: var(--dark-bg);
        }

        .track-header-row {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 12px;
        }

        .track-icon-badge {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 12px;
            background: rgba(0, 200, 83, 0.12);
            color: var(--primary-hover);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .track-desc {
            font-size: 14px;
            color: #0f172a;
            line-height: 1.55;
            margin-bottom: 16px;
        }

        .track-tech-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 22px;
        }

        .track-tech-pills span {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #0f172a;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 999px;
        }

        .course-card.trending-card .track-tech-pills span {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .course-card .price {
            font-size: 36px;
            font-weight: 800;
            color: var(--primary-green);
            margin: 25px 0;
        }

        .course-card .old-price {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: line-through;
            margin-left: 8px;
            white-space: nowrap;
        }

        .course-card ul li {
            margin-bottom: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .course-card .nav-btn {
            width: 100%;
            margin-top: 20px;
        }

        /* Template 2: Career Track Programs Showcase Carousel */
        .courses-showcase-wrap {
            background: #f4f7f9;
            border: 1px solid #e2e8f0;
            border-radius: 28px;
            padding: 48px 34px 42px;
            max-width: 1320px;
            margin: 0 auto;
            position: relative;
        }

        .courses-eyebrow {
            display: inline-block;
            background: rgba(0, 200, 83, 0.14);
            color: #008a38;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 6px 16px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .courses-header-box {
            text-align: center;
            margin-bottom: 34px;
        }

        #courses .section-title {
            margin-bottom: 0;
        }

        .courses-carousel-shell {
            position: relative;
            padding: 0 26px;
        }

        .courses-nav-btn {
            position: absolute;
            top: 46%;
            transform: translateY(-50%);
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
            z-index: 10;
            transition: all 0.25s ease;
        }

        .courses-nav-btn:hover {
            background: var(--primary-green);
            color: #ffffff;
            border-color: var(--primary-green);
        }

        .courses-nav-btn.prev-btn {
            left: -8px;
        }

        .courses-nav-btn.next-btn {
            right: -8px;
        }

        .courses-carousel .owl-stage {
            display: flex;
        }

        .courses-carousel .owl-item {
            display: flex;
            padding: 8px 0 14px;
        }

        .pro-course-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            padding: 12px 12px 20px;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            transition: all 0.3s ease;
        }

        .pro-course-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.1);
        }

        .pro-course-card.trending-pro-card {
            border: 2px solid var(--primary-green);
            box-shadow: 0 12px 28px rgba(0, 200, 83, 0.13);
        }

        .pro-thumb {
            width: 100%;
            height: 215px;
            border-radius: 14px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #0b132b;
        }

        .pro-thumb.thumb-ai {
            background: linear-gradient(90deg, #105c4b 0%, #0b3c35 55%, #072223 100%);
        }

        .pro-thumb.thumb-fde {
            background: linear-gradient(90deg, #09375a 0%, #092c4b 55%, #071b34 100%);
        }

        .pro-thumb.thumb-python {
            background: linear-gradient(90deg, #0a2a54 0%, #0c2249 55%, #181845 100%);
        }

        .pro-thumb.thumb-mern {
            background: linear-gradient(90deg, #072837 0%, #07222e 55%, #0b3032 100%);
        }

        .pro-thumb.thumb-java {
            background: linear-gradient(90deg, #271007 0%, #301509 55%, #461f0c 100%);
        }

        .pro-thumb img {
            width: 100%;
            height: auto;
            max-height: 100%;
            object-fit: contain;
            display: block;
            -webkit-mask-image: linear-gradient(to bottom, transparent 0%, #000 14%, #000 86%, transparent 100%);
            mask-image: linear-gradient(to bottom, transparent 0%, #000 14%, #000 86%, transparent 100%);
            transition: transform 0.35s ease;
        }

        .pro-course-card:hover .pro-thumb img {
            transform: scale(1.03);
        }

        .pro-rating-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
        }

        .card-trending-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #0f172a;
            border: 1px solid rgba(0, 200, 83, 0.45);
            color: #4ade80;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.04em;
            padding: 3px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .pro-card-body {
            padding: 16px 8px 4px;
            text-align: left;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .pro-rating {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
        }

        .pro-rating-stars {
            color: #f59e0b;
            letter-spacing: 1px;
        }

        .pro-card-title {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .pro-card-desc {
            font-size: 13.5px;
            color: #0f172a;
            line-height: 1.5;
            margin-bottom: 18px;
            flex: 1;
        }

        .pro-enroll-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: var(--primary-green);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 999px;
            text-decoration: none;
            align-self: flex-start;
            box-shadow: 0 6px 16px rgba(0, 200, 83, 0.25);
            transition: all 0.25s ease;
        }

        .pro-enroll-btn:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        .courses-carousel .owl-dots {
            margin-top: 14px !important;
            text-align: center;
        }

        .courses-carousel .owl-dot span {
            width: 8px !important;
            height: 8px !important;
            background: #cbd5e1 !important;
            transition: all 0.3s ease !important;
        }

        .courses-carousel .owl-dot.active span {
            width: 24px !important;
            background: var(--primary-green) !important;
        }

        .courses-all-wrap {
            text-align: center;
            margin-top: 18px;
        }

        .courses-all-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            color: #008a38;
            border: 1.5px solid var(--primary-green);
            padding: 10px 24px;
            border-radius: 999px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .courses-all-btn:hover {
            background: var(--primary-green);
            color: #ffffff;
        }

        .courses-all-grid {
            display: none;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 20px;
            margin-top: 26px;
        }

        .courses-all-grid.is-open {
            display: grid;
        }

        @media (max-width: 768px) {
            .pro-thumb {
                height: 185px;
            }

            .courses-showcase-wrap {
                padding: 34px 16px 30px;
                border-radius: 22px;
            }

            .courses-carousel-shell {
                padding: 0 6px;
            }

            .courses-nav-btn {
                display: none;
            }
        }

        /* Learning Videos */
        .video-card {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            margin: 15px;
            border: 1px solid #f1f5f9;
        }

        .video-card iframe {
            width: 100%;
            height: 220px;
            border: none;
        }

        .video-info {
            padding: 25px;
        }

        .video-info h4 {
            margin-bottom: 10px;
            color: var(--dark-bg);
            font-size: 20px;
        }

        .video-info p {
            color: var(--text-muted);
            font-size: 15px;
        }



        /* Student Reviews */
        /* Enhanced Student Reviews Styling */
        .review-section {
            background-color: #f0fdf4;
            /* Light green tint background */
            padding: 100px 8%;
        }

        .review-carousel .owl-item-card {
            background: #ffffff;
            padding: 35px;
            border-radius: 20px;
            margin: 20px 10px;
            border: none;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }

        .review-carousel .owl-item-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 200, 83, 0.1);
        }

        /* User Profile & Stars */
        .review-user {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .user-info h4 {
            color: var(--dark-bg);
            margin: 0;
            font-size: 17px;
            font-weight: 700;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            background: var(--primary-green);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 800;
            font-size: 18px;
            text-transform: uppercase;
        }

        .stars {
            color: #ffc107;
            /* Gold color for stars */
            font-size: 13px;
            margin-bottom: 15px;
        }

        .review-carousel p {
            font-style: normal;
            /* Modern clean look */
            color: #0f172a;
            line-height: 1.7;
            font-size: 15px;
        }

        /* Big Quote Icon in Background */
        .review-carousel .owl-item-card::after {
            content: '\f10e';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            bottom: 20px;
            right: 25px;
            font-size: 30px;
            color: rgba(0, 200, 83, 0.08);
        }



        /* Standout Points */
        .standout-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .standout-card {
            background: white;
            padding: 40px;
            border-radius: 25px;
            box-shadow: var(--shadow-sm);
            border-bottom: 4px solid var(--primary-green);
        }

        .standout-card h4 {
            font-size: 22px;
            margin-bottom: 20px;
            color: var(--dark-bg);
        }

        .standout-card ul {
            list-style: none;
        }

        .standout-card ul li {
            position: relative;
            padding-left: 25px;
            margin-bottom: 12px;
            color: #0f172a;
        }

        .standout-card ul li::before {
            content: '\f058';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: var(--primary-green);
        }

        /* Form Styling */
        #register form input,
        #register form select {
            width: 100%;
            padding: 18px;
            margin-bottom: 20px;
            border-radius: 12px;
            border: 2px solid #2d3748;
            background: #1e293b;
            color: white;
            font-family: inherit;
            font-size: 16px;
            transition: var(--transition);
        }

        #register form input:focus,
        #register form select:focus {
            outline: none;
            border-color: var(--primary-green);
            background: #2d3748;
        }

        /* Placement Carousel */
        .placement-card {
            padding: 20px;
            background: #fff;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100px;
            border: 1px solid #f1f5f9;
            margin: 10px;
        }

        .placement-card img {
            max-width: 100%;
            max-height: 100px;
            object-fit: contain;

            transition: 0.3s;
        }

        .placement-card:hover img {
            opacity: 1;
            transform: scale(1.05);
        }

        /* Footer */
        footer {
            background: #0a0f1c;
            color: #ffffff;
            padding: 80px 8% 40px;
            text-align: center;
        }

        footer p {
            color: #ffffff;
        }

        footer h2 {
            color: white;
            margin-bottom: 15px;
            font-size: 32px;
        }

        .social-links {
            margin: 35px 0;
            display: flex;
            justify-content: center;
            gap: 25px;
        }

        .social-links a {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: white;
            font-size: 20px;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--primary-green);
            transform: translateY(-5px);
            color: white;
        }

        /* Mobile Adjustments */
        @media (max-width: 768px) {
            .hero {
                padding: 100px 5% 70px;
            }

            .section-padding {
                padding: 60px 5%;
            }

            .rd-container {
                padding: 30px;
            }

            .logo {
                font-size: 18px;
            }

            .nav-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
        }



        /* About Section Enhanced */
        .about-section {
            padding: 100px 8%;
            background: #ffffff;
            display: flex;
            align-items: center;
            gap: 60px;
            flex-wrap: wrap;
        }

        .about-content {
            flex: 1;
            min-width: 320px;
        }

        .about-content .sub-title {
            color: var(--primary-green);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            display: block;
            margin-bottom: 10px;
        }

        .about-content .section-title {
            text-align: left;
            margin-bottom: 25px;
        }

        .about-content p {
            font-size: 17px;
            color: #0f172a;
            margin-bottom: 25px;
            line-height: 1.8;
        }

        .rd-container p {
            color: #0f172a;
            margin-bottom: 16px;
            line-height: 1.75;
        }

        .about-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .feature-item i {
            width: 45px;
            height: 45px;
            background: #f0fdf4;
            color: var(--primary-green);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 18px;
        }

        .feature-item span {
            font-weight: 700;
            color: var(--dark-bg);
        }

        .about-image-side {
            flex: 1;
            min-width: 320px;
            position: relative;
        }

        .main-img-wrapper {
            position: relative;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .main-img-wrapper img {
            width: 100%;
            display: block;
            transition: transform 0.5s;
        }

        .main-img-wrapper:hover img {
            transform: scale(1.05);
        }

        /* Floating Stats Card */
        .stats-card {
            position: absolute;
            bottom: -30px;
            left: -30px;
            background: var(--primary-green);
            color: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 200, 83, 0.3);
            text-align: center;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .stats-card h3 {
            font-size: 28px;
            margin: 0;
        }

        .stats-card p {
            color: white;
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }

        @media (max-width: 992px) {
            .about-section {
                gap: 40px;
                text-align: center;
            }

            .about-content .section-title {
                text-align: center;
            }

            .feature-item {
                justify-content: center;
            }

            .about-image-side {
                margin-top: 40px;
            }

            .stats-card {
                left: 20px;
            }
        }

        /* View Syllabus Button Styling */
        .syllabus-btn {
            display: inline-block;
            margin-top: 15px;
            color: var(--text-main);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
            padding: 8px 0;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .syllabus-btn i {
            font-size: 16px;
            color: var(--primary-green);
            /* Icon green color */
        }

        .syllabus-btn:hover {
            color: var(--primary-green);
            transform: translateX(5px);
            /* Hover pannumpothu light-ah move aagum */
        }

        /* Enroll Now button-ai full width aakkinal innum nalla irukkum */
        .course-card .nav-btn {
            width: 100%;
            text-align: center;
            margin-bottom: 5px;
        }

        /* Design 3: Modern Bento Cards */
        /* Variable defined for colors */


        .bento-achievers {
            padding: 80px 5%;
            background-color: #0f172a;
            color: white;
        }

        /* Remove Grid and add padding for carousel */
        .bento-slider {
            padding: 20px 0;
        }

        .bento-card {
            position: relative;
            border-radius: 30px;
            overflow: hidden;
            height: 450px;
            background: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.5s ease;
            margin: 10px;
            /* Space between cards */
        }

        .bento-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-green);
            box-shadow: 0 20px 40px rgba(0, 200, 83, 0.2);
        }

        .bento-img {
            width: 100%;
            /* height: 100%; */
            object-fit: cover;
            filter: grayscale(30%);
            transition: 0.5s;
        }

        .bento-card:hover .bento-img {
            filter: grayscale(0%);
            transform: scale(1.05);
        }

        .bento-overlay {
            position: absolute;
            bottom: 0px;
            left: 0px;
            right: 0px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            padding: 20px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .bento-overlay h4 {
            font-size: 20px;
            margin-bottom: 5px;
            color: #fff;
            font-weight: 800;
        }

        .bento-overlay .role {
            color: var(--primary-green);
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 10px;
            display: block;
        }

        .company-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 10px;
        }

        /* Owl Dots styling */
        .owl-theme .owl-dots .owl-dot span {
            background: #334155;
        }

        .owl-theme .owl-dots .owl-dot.active span {
            background: var(--primary-green);
        }


        .company-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-logo {
            height: 33px;
            width: auto;
            max-width: 150px;
            object-fit: contain;

            transition: 0.3s ease;
        }

        .bento-card:hover .brand-logo {
            filter: none;
            transform: scale(1.05);
        }

        .company-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 15px;
            margin-top: 10px;
        }

        .verify-icon {
            color: #38bdf8;
            font-size: 18px;
        }



        /* Workshop Carousel Style Adjustments */
        .workshop-carousel .item {
            padding: 15px;
        }

        .workshop-img-container {
            /* height: 350px; */
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .workshop-section .owl-dots {
            margin-top: 30px !important;
        }

        .workshop-section .owl-dot span {
            background: rgba(255, 255, 255, 0.3) !important;
        }

        .workshop-section .owl-dot.active span {
            background: var(--primary-green) !important;
        }


        @media (max-width:992px) {
            .hero ul {
                align-items: start;
            }

            .hero ul li {
                text-align: start;
            }
        }

        /* Hero Template 2: Split 2-Column Auto-Scroll Carousel */
        .hero.hero-carousel-section {
            padding: 70px 8% 58px;
            text-align: left;
        }

        .hero-slide-grid {
            display: grid;
            grid-template-columns: 1.25fr 0.95fr;
            gap: 42px;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .hero-track-badge {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: var(--primary-green);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .hero .hero-title {
            font-size: clamp(32px, 4.8vw, 48px);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 16px;
            color: #ffffff;
        }

        .hero .hero-title span {
            color: var(--primary-green);
        }

        .hero .hero-subtitle {
            font-size: 16px;
            line-height: 1.65;
            color: #ffffff;
            margin: 0 0 26px 0;
            max-width: 580px;
        }

        .hero-highlight-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 200, 83, 0.4);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.25);
        }

        .hero-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            padding-bottom: 14px;
            margin-bottom: 16px;
        }

        .hero-card-label {
            font-size: 13px;
            color: #ffffff;
            font-weight: 600;
        }

        .hero-card-salary {
            font-size: 20px;
            font-weight: 800;
            color: var(--primary-green);
        }

        .hero .hero-card-bullets {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            margin: 0 0 18px 0;
            padding: 0;
            list-style: none;
        }

        .hero .hero-card-bullets li {
            font-size: 14px;
            font-weight: 600;
            color: #f8fafc;
            padding: 0;
            gap: 10px;
        }

        .hero .hero-card-bullets li i {
            color: var(--primary-green);
        }

        .hero-stack-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .hero-stack-pills span {
            background: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .hero-carousel .owl-dots {
            margin-top: 28px !important;
            text-align: center;
        }

        .hero-carousel .owl-dot span {
            width: 9px !important;
            height: 9px !important;
            background: rgba(255, 255, 255, 0.28) !important;
            transition: all 0.35s ease !important;
        }

        .hero-carousel .owl-dot.active span {
            width: 28px !important;
            background: var(--primary-green) !important;
        }

        @media (max-width: 992px) {
            .hero.hero-carousel-section {
                padding: 54px 6% 44px;
            }

            .hero-slide-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }
        }
    </style>
</head>

<body>
<?php include __DIR__ . '/includes/gtm-body.php'; ?>

    <nav class="nav-container">
        <!-- Logo Section -->
        <div class="logo">
            <a href="index.php">
                <img src="logo.jpeg" style="width:130px; display: block;" alt="Coderead Logo">
            </a>
        </div>

        <!-- Desktop Navigation Links -->
        <div class="d-flex g5">
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#register">Contact</a></li>
            </ul>

            <!-- Right Side Action Button -->
            <div class="nav-right">
                <a href="#register" class="nav-btn">Apply Now</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero hero-carousel-section" id="home">
        <div class="owl-carousel owl-theme hero-carousel">
            <!-- Slide 1: Full Stack Development -->
            <div class="item">
                <div class="hero-slide-grid">
                    <div>
                        <span class="hero-track-badge">Track 01 of 03 &bull; Full Stack Development</span>
                        <h1 class="hero-title">Full Stack <span>Development</span></h1>
                        <p class="hero-subtitle">Master Python, MERN, or Java end-to-end with Developer Trainers, 1:3
                            batch limit, and R&amp;D product building.</p>
                        <a href="#register" class="hero-btn">Start Program &rarr;</a>
                    </div>
                    <div class="hero-highlight-card">
                        <div class="hero-card-top">
                            <span class="hero-card-label">Average Salary</span>
                            <span class="hero-card-salary">&#8377;5 - 24 LPA</span>
                        </div>
                        <ul class="hero-card-bullets">
                            <li><i class="fas fa-check-circle"></i> On the Shoes Training</li>
                            <li><i class="fas fa-check-circle"></i> Live Interactive Classes</li>
                            <li><i class="fas fa-check-circle"></i> Build Your Own R&amp;D Projects</li>
                        </ul>
                        <div class="hero-stack-pills">
                            <span>Python</span>
                            <span>MERN Stack</span>
                            <span>Java Spring Boot</span>
                            <span>R&amp;D Projects</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2: AI Engineer -->
            <div class="item">
                <div class="hero-slide-grid">
                    <div>
                        <span class="hero-track-badge">Track 02 of 03 &bull; AI Engineer</span>
                        <h2 class="hero-title">AI <span>Engineer</span></h2>
                        <p class="hero-subtitle">Turn new ideas into live AI systems. Master Python, Machine Learning,
                            LLMs, RAG, and AI Agents.</p>
                        <a href="ai-engineering.php" class="hero-btn">Explore AI Engineering &rarr;</a>
                    </div>
                    <div class="hero-highlight-card">
                        <div class="hero-card-top">
                            <span class="hero-card-label">Average Salary</span>
                            <span class="hero-card-salary">&#8377;8 - 40 LPA</span>
                        </div>
                        <ul class="hero-card-bullets">
                            <li><i class="fas fa-check-circle"></i> 0-to-1 Original AI Products</li>
                            <li><i class="fas fa-check-circle"></i> LLMs, RAG &amp; AI Agents</li>
                            <li><i class="fas fa-check-circle"></i> 1:3 Batch &bull; Developer Trainers</li>
                        </ul>
                        <div class="hero-stack-pills">
                            <span>Python</span>
                            <span>LLMs &amp; RAG</span>
                            <span>AI Agents</span>
                            <span>MLOps</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3: Forward Deployed Engineer -->
            <div class="item">
                <div class="hero-slide-grid">
                    <div>
                        <span class="hero-track-badge">Track 03 of 03 &bull; Forward Deployed Engineer</span>
                        <h2 class="hero-title">Forward Deployed <span>Engineer</span></h2>
                        <p class="hero-subtitle">Learn full-stack engineering, AI-powered development, and client
                            collaboration from initial discussions to live production deployment.</p>
                        <a href="forward-deployed-engineering.php" class="hero-btn">Explore FDE Program &rarr;</a>
                    </div>
                    <div class="hero-highlight-card">
                        <div class="hero-card-top">
                            <span class="hero-card-label">Average Salary</span>
                            <span class="hero-card-salary">&#8377;12 - 60 LPA</span>
                        </div>
                        <ul class="hero-card-bullets">
                            <li><i class="fas fa-check-circle"></i> Real Client Engagement</li>
                            <li><i class="fas fa-check-circle"></i> End-to-End Prod Deployment</li>
                            <li><i class="fas fa-check-circle"></i> 1:3 Batch &bull; Developer Trainers</li>
                        </ul>
                        <div class="hero-stack-pills">
                            <span>Full-Stack</span>
                            <span>AI Integration</span>
                            <span>Client Immersion</span>
                            <span>Cloud Prod</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="about-section" id="about">

        <!-- Left Side: Content -->
        <div class="about-content">
            <span class="sub-title">Welcome to Coderead</span>
            <h2 class="section-title">About <span>coderead</span></h2>

            <p>
                We are a tech training institute focused on empowering learners with real-world engineering skills. Our
                team of industry practitioners is dedicated to guiding students from foundational coding to career
                readiness.
            </p>

            <p>
                We offer industry-aligned programs across <strong>Full Stack Development</strong>,
                <strong>AI Engineering</strong>, and <strong>Forward Deployed Engineering</strong>
                with real client engagement. Through hands-on coding, R&amp;D projects, and 1:3 developer-trainer
                mentorship,
                we prepare students to build and ship production software from Day 1.
            </p>

            <!-- <div class="about-features">
            <div class="feature-item">
                <i class="fas fa-user-tie"></i>
                <span>Expert Mentors</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-laptop-code"></i>
                <span>Live Projects</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-certificate"></i>
                <span>Certifications</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-briefcase"></i>
                <span>Job Readiness</span>
            </div>
        </div> -->
        </div>

        <!-- Right Side: Attractive Image & Stats -->
        <div class="about-image-side">
            <div class="main-img-wrapper">
                <!-- Intha image-ai unga training class photo-vaga maathikkollavum -->
                <img src="new/class (1).jpg" alt="Coderead Training">
            </div>

            <!-- Floating Badge -->
            <div class="stats-card">
                <h3>100%</h3>
                <p>Practical Based</p>
            </div>
        </div>
    </section>


    <!-- Courses -->
    <section class="section-padding" id="courses">
        <div class="courses-showcase-wrap">
            <div class="courses-header-box">
                <span class="courses-eyebrow">Career Tracks</span>
                <h2 class="section-title">Career <span>Track Programs</span></h2>
            </div>

            <div class="courses-carousel-shell" id="coursesCarouselShell">
                <button type="button" class="courses-nav-btn prev-btn" id="coursesPrevBtn"
                    aria-label="Previous program">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button type="button" class="courses-nav-btn next-btn" id="coursesNextBtn" aria-label="Next program">
                    <i class="fas fa-chevron-right"></i>
                </button>

                <div class="owl-carousel owl-theme courses-carousel">
                    <!-- Card 1: AI Engineering -->
                    <div class="item">
                        <div class="pro-course-card trending-pro-card">
                            <div class="pro-thumb thumb-ai">
                                <img src="assets/media/courses/track-ai-engineering.webp" alt="AI Engineering"
                                    loading="lazy">
                            </div>
                            <div class="pro-card-body">
                                <div class="pro-rating-row">
                                    <div class="pro-rating"><span
                                            class="pro-rating-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                        <span>4.9/5</span>
                                    </div>
                                    <span class="card-trending-badge">&#128293; TRENDING</span>
                                </div>
                                <h3 class="pro-card-title">AI Engineering</h3>
                                <p class="pro-card-desc">Turn new ideas into live 0-to-1 AI &amp; LLM agent systems.</p>
                                <a href="ai-engineering.php" class="pro-enroll-btn">Enroll Now &rarr;</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Forward Deployed Engineering -->
                    <div class="item">
                        <div class="pro-course-card trending-pro-card">
                            <div class="pro-thumb thumb-fde">
                                <img src="assets/media/courses/track-fde.webp" alt="Forward Deployed Engineer"
                                    loading="lazy">
                            </div>
                            <div class="pro-card-body">
                                <div class="pro-rating-row">
                                    <div class="pro-rating"><span
                                            class="pro-rating-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                        <span>4.9/5</span>
                                    </div>
                                    <span class="card-trending-badge">&#128293; TRENDING</span>
                                </div>
                                <h3 class="pro-card-title">Forward Deployed Engineer</h3>
                                <p class="pro-card-desc">Build &amp; deploy custom AI solutions with real clients.</p>
                                <a href="forward-deployed-engineering.php" class="pro-enroll-btn">Enroll Now &rarr;</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Python Fullstack -->
                    <div class="item">
                        <div class="pro-course-card">
                            <div class="pro-thumb thumb-python">
                                <img src="assets/media/courses/track-python-fullstack.webp" alt="Python Fullstack"
                                    loading="lazy">
                            </div>
                            <div class="pro-card-body">
                                <div class="pro-rating-row">
                                    <div class="pro-rating"><span
                                            class="pro-rating-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                        <span>4.9/5</span>
                                    </div>
                                </div>
                                <h3 class="pro-card-title">Python Fullstack</h3>
                                <p class="pro-card-desc">Master scalable web backends, REST APIs &amp; React UI.</p>
                                <a href="python.php" class="pro-enroll-btn">Enroll Now &rarr;</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: MERN Fullstack -->
                    <div class="item">
                        <div class="pro-course-card">
                            <div class="pro-thumb thumb-mern">
                                <img src="assets/media/courses/track-mern-fullstack.webp" alt="MERN Fullstack"
                                    loading="lazy">
                            </div>
                            <div class="pro-card-body">
                                <div class="pro-rating-row">
                                    <div class="pro-rating"><span
                                            class="pro-rating-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                        <span>4.9/5</span>
                                    </div>
                                </div>
                                <h3 class="pro-card-title">MERN Fullstack</h3>
                                <p class="pro-card-desc">End-to-end modern JavaScript web engineering.</p>
                                <a href="mern.php" class="pro-enroll-btn">Enroll Now &rarr;</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 5: Java FullStack -->
                    <div class="item">
                        <div class="pro-course-card">
                            <div class="pro-thumb thumb-java">
                                <img src="assets/media/courses/track-java-fullstack.webp" alt="Java FullStack"
                                    loading="lazy">
                            </div>
                            <div class="pro-card-body">
                                <div class="pro-rating-row">
                                    <div class="pro-rating"><span
                                            class="pro-rating-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                        <span>4.9/5</span>
                                    </div>
                                </div>
                                <h3 class="pro-card-title">Java FullStack</h3>
                                <p class="pro-card-desc">Architect enterprise Spring Boot APIs &amp; microservices.</p>
                                <a href="java.php" class="pro-enroll-btn">Enroll Now &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="courses-all-grid" id="coursesAllGrid"></div>

            <div class="courses-all-wrap">
                <button type="button" class="courses-all-btn" id="toggleAllCoursesBtn">
                    View All 5 Programs &rarr;
                </button>
            </div>
        </div>
    </section>


    <!-- Why R&D Section -->
    <section class="rd-section">
        <div class="rd-container">
            <h2>Why R&D Project Is Better Than Real Project</h2>
            <p>An R&D (Research & Development) Project focuses on learning, thinking, and innovation rather than just
                completing tasks. R&D projects help students understand concepts deeply, improve problem-solving skills,
                and explore new ideas and technologies.</p>
            <p>Instead of following fixed client requirements, students learn how and why a solution works. These
                projects are better for interviews, higher studies, and long-term career growth because they show strong
                technical knowledge and analytical thinking. Real projects teach execution, but R&D projects build
                strong fundamentals and innovative minds.</p>
        </div>
    </section>

    <!-- Workshop Section -->
    <section class="workshop-section">
        <h2 class="section-title" style="color: white;">Workshop <span>Highlights</span></h2>

        <!-- Owl Carousel Container -->
        <div class="owl-carousel owl-theme workshop-carousel">
            <div class="item">
                <div class="workshop-img-container">
                    <img src="new/class (1).jpg" alt="Workshop 1">
                    <!-- <div class="workshop-overlay">Practical Coding Sessions</div> -->
                </div>
            </div>
            <div class="item">
                <div class="workshop-img-container">
                    <img src="new/cen-5.jpeg" alt="Workshop 2">
                    <!-- <div class="workshop-overlay">Logic Building Workshops</div> -->
                </div>
            </div>
            <div class="item">
                <div class="workshop-img-container">
                    <img src="new/class (2).jpg" alt="Workshop 3">
                    <!-- <div class="workshop-overlay">Student Collaboration</div> -->
                </div>
            </div>

            <div class="item">
                <div class="workshop-img-container">
                    <img src="new/class (3).jpg" alt="Workshop 4">
                    <!-- <div class="workshop-overlay">Expert Mentorship</div> -->
                </div>
            </div>
            <div class="item">
                <div class="workshop-img-container">
                    <img src="new/m6 (1).jpeg" alt="Workshop 4">
                    <!-- <div class="workshop-overlay">Expert Mentorship</div> -->
                </div>
            </div>
            <div class="item">
                <div class="workshop-img-container">
                    <img src="new/m6 (2).jpeg" alt="Workshop 4">
                    <!-- <div class="workshop-overlay">Expert Mentorship</div> -->
                </div>
            </div>
            <div class="item">
                <div class="workshop-img-container">
                    <img src="new/m6 (3).jpeg" alt="Workshop 4">
                    <!-- <div class="workshop-overlay">Expert Mentorship</div> -->
                </div>
            </div>
            <div class="item">
                <div class="workshop-img-container">
                    <img src="new/m6 (4).jpeg" alt="Workshop 4">
                    <!-- <div class="workshop-overlay">Expert Mentorship</div> -->
                </div>
            </div>

        </div>
    </section>

    <!-- Learning Videos -->
    <section class="section-padding" style="background: var(--light-bg);">
        <h2 class="section-title">Featured <span>Learning</span></h2>
        <div class="owl-carousel owl-theme video-carousel">

            <!-- Video 1 -->
            <div class="video-card">
                <iframe class="yt-video" src="https://www.youtube.com/embed/fa2plARWSLE?enablejsapi=1" frameborder="0"
                    allowfullscreen></iframe>
                <div class="video-info">
                    <h4>OOPs Made Easy</h4>
                    <p>Class, Method, and Objects explained simply.</p>
                </div>
            </div>

            <!-- Video 2 -->
            <div class="video-card">
                <iframe class="yt-video" src="https://www.youtube.com/embed/DZjYX81DqzY?enablejsapi=1" frameborder="0"
                    allowfullscreen></iframe>
                <div class="video-info">
                    <h4>CTC Technique</h4>
                    <p>Solving complex logic with Cook The Code.</p>
                </div>
            </div>

            <!-- Video 3 -->
            <div class="video-card">
                <iframe class="yt-video" src="https://www.youtube.com/embed/q__kLMuhlqQ?enablejsapi=1" frameborder="0"
                    allowfullscreen></iframe>
                <div class="video-info">
                    <h4>Leetcode Strategy</h4>
                    <p>Crack interviews with efficient coding.</p>
                </div>
            </div>

        </div>
    </section>

    <section class="review-section">
        <div class="container">
            <h2 class="section-title">Success <span>Stories</span></h2>

            <div class="owl-carousel owl-theme review-carousel">

                <!-- Review 1 -->
                <div class="owl-item-card">
                    <div class="review-user">
                        <div class="user-avatar">AD</div>
                        <div class="user-info">
                            <h4>Aravindh Dhanush</h4>
                            <div class="stars">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p>"I'm gaining valuable practical skills that will help me build a strong career in tech. The
                        trainers are very supportive and knowledgeable."</p>
                </div>

                <!-- Review 2 -->
                <div class="owl-item-card">
                    <div class="review-user">
                        <div class="user-avatar">AF</div>
                        <div class="user-info">
                            <h4>Asim Farhath</h4>
                            <div class="stars">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p>"My mentor, Sakthi bro, explains concepts clearly and supports me whenever I have doubts. Really
                        happy to be part of this institute!"</p>
                </div>

                <!-- Review 3 -->
                <div class="owl-item-card">
                    <div class="review-user">
                        <div class="user-avatar">G</div>
                        <div class="user-info">
                            <h4>Godwin</h4>
                            <div class="stars">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p>"The CTC (Cook The Code) technique helps in breaking down complex logic into simpler steps. It's
                        a great booster to my GitHub profile."</p>
                </div>

                <!-- Review 4 -->
                <div class="owl-item-card">
                    <div class="review-user">
                        <div class="user-avatar">KR</div>
                        <div class="user-info">
                            <h4>Kalidoss Ramamoorthi</h4>
                            <div class="stars">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p>"Impressed with the CWC technique. Many institutes ignore logic building, but here my ability is
                        improving day by day."</p>
                </div>

                <!-- Review 5 -->
                <div class="owl-item-card">
                    <div class="review-user">
                        <div class="user-avatar">KY</div>
                        <div class="user-info">
                            <h4>Kayal Yazh</h4>
                            <div class="stars">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p>"Simple, well-structured, and student-friendly. Regular practice sessions help improve coding
                        skills and confidence."</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Standout Points -->
    <section class="section-padding" style="background: #f1f5f9;">
        <div class="container">
            <h2 class="section-title">Why We <span>Stand Out</span></h2>
            <div class="standout-grid">
                <div class="standout-card">
                    <h4>Creating Material</h4>
                    <ul>
                        <li>Train students to create their own learning materials</li>
                        <li>Builds deep understanding and confidence</li>
                    </ul>
                </div>
                <div class="standout-card">
                    <h4>R&D Projects</h4>
                    <ul>
                        <li>Problem identification & Innovation</li>
                        <li>Innovative solution building</li>
                    </ul>
                </div>
                <div class="standout-card">
                    <h4>Hands-on Training</h4>
                    <ul>
                        <li>100% practical training</li>
                        <li>Job-ready from day one</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="bento-achievers">
        <h2 class="section-title " style="text-align: center; margin-bottom: 50px; color:white; ">Our Placed
            <span>Students</span>
        </h2>

        <!-- Owl Carousel Container -->
        <div class="owl-carousel bento-slider owl-theme">


            <div class="item">
                <div class="bento-card">
                    <img src="Sasikumar.webp" alt="Jagath" class="bento-img">
                    <div class="bento-overlay">
                        <h4>Sasikumar.E </h4>
                        <span class="role">Senior software Engineer</span>

                        <div class="company-box">
                            <!-- Company Logo Added Here -->
                            <div class="company-brand">
                                <img src="new/Orion_Innovation.jpg" alt="Google" class="brand-logo">
                            </div>
                            <i class="fas fa-check-circle verify-icon"></i>
                        </div>
                    </div>
                </div>
            </div>




            <div class="item">
                <div class="bento-card">
                    <img src="Annamalai.webp" alt="Jagath" class="bento-img">
                    <div class="bento-overlay">
                        <h4>Anna malai </h4>
                        <span class="role">Senior software Engineer</span>

                        <div class="company-box">
                            <!-- Company Logo Added Here -->
                            <div class="company-brand">
                                <img src="new/2.webp" alt="Google" class="brand-logo">
                            </div>
                            <i class="fas fa-check-circle verify-icon"></i>
                        </div>
                    </div>
                </div>
            </div>


            <div class="item">
                <div class="bento-card">
                    <img src="Harikrishnan_J.webp" alt="Jagath" class="bento-img">
                    <div class="bento-overlay">
                        <h4>Harikrishnan.J </h4>
                        <span class="role">Technical lead</span>

                        <div class="company-box">
                            <!-- Company Logo Added Here -->
                            <div class="company-brand">
                                <img src="new/3.avif" alt="Google" class="brand-logo">
                            </div>
                            <i class="fas fa-check-circle verify-icon"></i>
                        </div>
                    </div>
                </div>
            </div>


            <div class="item">
                <div class="bento-card">
                    <img src="Magesh_sekar.webp" alt="Jagath" class="bento-img">
                    <div class="bento-overlay">
                        <h4>Magesh </h4>
                        <span class="role">Senior software Developer</span>

                        <div class="company-box">
                            <!-- Company Logo Added Here -->
                            <div class="company-brand">
                                <img src="new/4.png" alt="Google" class="brand-logo">
                            </div>
                            <i class="fas fa-check-circle verify-icon"></i>
                        </div>
                    </div>
                </div>
            </div>


            <div class="item">
                <div class="bento-card">
                    <img src="Priyanka J.webp" alt="Jagath" class="bento-img">
                    <div class="bento-overlay">
                        <h4>Priyanka.S </h4>
                        <span class="role">Professional 1 product
                            developer.</span>

                        <div class="company-box">
                            <!-- Company Logo Added Here -->
                            <div class="company-brand">
                                <img src="new/5.png" alt="Google" class="brand-logo">
                            </div>
                            <i class="fas fa-check-circle verify-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="item">
                <div class="bento-card">
                    <img src="Harini_KPR.webp" alt="Jagath" class="bento-img">
                    <div class="bento-overlay">
                        <h4>Harini KPR </h4>
                        <span class="role">Senior technical lead</span>

                        <div class="company-box">
                            <!-- Company Logo Added Here -->
                            <div class="company-brand">
                                <img src="new/6.webp" alt="Google" class="brand-logo">
                            </div>
                            <i class="fas fa-check-circle verify-icon"></i>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </section>

    <!-- Form -->
    <section class="section-padding" id="register">
        <div style="display: flex; justify-content: center;">
            <div
                style="background: var(--dark-bg); padding: 60px 40px; border-radius: 40px; width: 100%; max-width: 600px; color: white; box-shadow: 0 30px 60px rgba(0,0,0,0.2);">
                <h3 style="margin-bottom: 30px; text-align: center; font-size: 32px;">Talk to our Experts</h3>
                <form>
                    <input type="text" placeholder="Your Name">
                    <input type="email" placeholder="Email Address">
                    <input type="tel" placeholder="Contact Number">
                    <select>
                        <option>Choose Course</option>
                        <option>Python</option>
                        <option>MERN Stack</option>
                        <option>Java</option>
                    </select>
                    <button class="nav-btn" style="width: 100%; border: none; padding: 20px; font-size: 18px;">Book Free
                        Demo</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Placement Carousel -->
    <section class="placement-carousel-sec" style="padding: 80px 8%; background: white;">
        <h2 class="section-title">Our Students <span>Placed In</span></h2>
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

    <footer>
        <div class="container">
            <h2>Start Your Success Story Today</h2>
            <p>From Learning Material to Creating Material.</p>
            <div class="social-links">
                <a
                    href="https://www.linkedin.com/authwall?trk=bf&trkInfo=AQFdt36tZKEsVAAAAZ3ZVmS4Qya7hGfPEA8t9dHChSqDoyx49xI1cscS7z7wZ1FYOazCzhA4FPKtUJXVAz9pAfo3N8sh11NFZmDIpwPh2wAormj4JgAylbQnqgO5j3wCvyDoLsY=&original_referer=&sessionRedirect=https%3A%2F%2Fwww.linkedin.com%2Fcompany%2Fcoderead-software-training-development-r-d"><i
                        class="fab fa-linkedin-in"></i></a>
                <a href="https://www.youtube.com/@codereadacademy"><i class="fab fa-youtube"></i></a>
                <a href="https://www.facebook.com/share/1FFE6enYLD/?mibextid=qi2Omg"><i class="fab fa-facebook"></i></a>
                <a href="https://www.instagram.com/coderead.academy/?igsh=MXQ4c2xhNmVnaGI1ZQ%3D%3D#"><i
                        class="fab fa-instagram"></i></a>
            </div>

            <ul class="unstyled footer_links" style="list-style: none; padding: 0; margin-top: 20px;">
                <li style="display: inline-block; margin: 0 15px;">
                    <a href="terms-conditions.php" style="color: white; text-decoration: none; opacity: 0.8;">
                        Terms &amp; Conditions
                    </a>
                </li> |
                <li style="display: inline-block; margin: 0 15px;">
                    <a href="privacy-policy.php" style="color: white; text-decoration: none; opacity: 0.8;">
                        Privacy Policy
                    </a>
                </li>
            </ul>
            <p style="margin-top: 22px; font-size: 13px; color: #ffffff; line-height: 1.7;">
                <strong>CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED</strong><br>
                T.S.NO: 1313 /A2, 9C/6-1 BARATHI NAGAR, Kumbakonam, Kumbakonam, Thanjavur- 612001, Tamil Nadu<br>
                Email: <a href="mailto:jagath@coderead.in"
                    style="color: #00c853; text-decoration: none;">jagath@coderead.in</a> |
                Phone: <a href="tel:+919344701545" style="color: #00c853; text-decoration: none;">+91 9344701545</a>
            </p>
            <p style="margin-top: 18px; font-size: 14px; color: #ffffff;">&copy; 2026 CODEREAD SOFTWARE TRAINING ACADEMY
                PRIVATE LIMITED. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://www.youtube.com/iframe_api"></script>
    <script>
        var players = [];


        function onYouTubeIframeAPIReady() {
            var iframes = document.querySelectorAll('.yt-video');
            iframes.forEach(function (iframe, index) {
                players[index] = new YT.Player(iframe, {
                    events: {
                        'onStateChange': onPlayerStateChange
                    }
                });
            });
        }


        function onPlayerStateChange(event) {

            if (event.data == YT.PlayerState.PLAYING) {
                players.forEach(function (player) {

                    if (player !== event.target && player.getPlayerState() === YT.PlayerState.PLAYING) {
                        player.pauseVideo();
                    }
                });
            }
        }

        $(document).ready(function () {
            $(".workshop-carousel").owlCarousel({
                loop: true,
                margin: 10,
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
        });
        $(document).ready(function () {
            $(".video-carousel").owlCarousel({
                loop: true, margin: 20, nav: false, dots: true, autoplay: true,
                responsive: { 0: { items: 1 }, 768: { items: 2 }, 1000: { items: 3 } }
            });

            $(".review-carousel").owlCarousel({
                loop: true, margin: 20, nav: false, dots: true, autoplay: true,
                responsive: { 0: { items: 1 }, 768: { items: 2 }, 1000: { items: 3 } }
            });

            $(".placement-carousel").owlCarousel({
                loop: true, margin: 15, nav: false, dots: false, autoplay: true,
                autoplayTimeout: 2000,
                responsive: { 0: { items: 2 }, 600: { items: 3 }, 1000: { items: 5 } }
            });

            $(".hero-carousel").owlCarousel({
                items: 1,
                loop: true,
                margin: 20,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 3500,
                autoplayHoverPause: true,
                smartSpeed: 700
            });

            var $coursesCarousel = $(".courses-carousel").owlCarousel({
                loop: true,
                startPosition: 0,
                margin: 22,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                smartSpeed: 650,
                responsive: {
                    0: { items: 1 },
                    600: { items: 2 },
                    992: { items: 3 },
                    1200: { items: 3 }
                }
            });

            $("#coursesPrevBtn").click(function () {
                $coursesCarousel.trigger("prev.owl.carousel");
            });

            $("#coursesNextBtn").click(function () {
                $coursesCarousel.trigger("next.owl.carousel");
            });

            var gridBuilt = false;
            $("#toggleAllCoursesBtn").click(function () {
                var $grid = $("#coursesAllGrid");
                var $shell = $("#coursesCarouselShell");
                if (!gridBuilt) {
                    $(".courses-carousel .owl-item:not(.cloned) .pro-course-card").each(function () {
                        $grid.append($(this).clone());
                    });
                    gridBuilt = true;
                }
                if ($grid.hasClass("is-open")) {
                    $grid.removeClass("is-open");
                    $shell.show();
                    $coursesCarousel.trigger("to.owl.carousel", [0, 300, true]);
                    $(this).html("View All 5 Programs &rarr;");
                } else {
                    $shell.hide();
                    $grid.addClass("is-open");
                    $(this).html("Back to Carousel &uarr;");
                }
            });
        });
    </script>

    <!-- JQuery first, then Owl JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script>
        $(document).ready(function () {
            $(".bento-slider").owlCarousel({
                loop: true,
                margin: 20,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                responsive: {
                    0: {
                        items: 1 // Mobile
                    },
                    768: {
                        items: 3 // Tablet
                    },
                    1100: {
                        items: 4 // Desktop
                    }
                }
            });
        });
    </script>
</body>

</html>