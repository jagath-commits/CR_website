<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeRead Academy - Cook The Code</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-KR3CRFPJ');</script>
<!-- End Google Tag Manager -->


    <style>

        /* --- 1. GLOBAL VARIABLES & RESET --- */

        :root {

            --primary: #272262;

            /* Navy Blue */

            --primary-light: #3b358a;

            --secondary: #4ba557;

            /* Green */

            --secondary-dark: #3a8e45;

            --accent: #FFD700;

            /* Gold */

            --bg-light: #f4f7f6;

            --text-dark: #333;

            --white: #ffffff;

        }



        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }



        body {

            font-family: 'Poppins', sans-serif;

            color: var(--text-dark);

            line-height: 1.6;

            background-color: var(--bg-light);

            overflow-x: hidden;

            /* padding-bottom: 80px; */

            /* Space for sticky bar */

        }



        /* --- 2. GLOBAL PADDING FIXES (UPDATED) --- */



        .section {

            padding: 60px 8%;

            /* Desktop Standard */

            position: relative;

        }



        @media (max-width: 992px) {

            .section {

                padding: 50px 5%;

            }

        }



        @media (max-width: 768px) {

            .section {

                padding: 40px 5%;

            }



            /* Mobile Compact */

            .hero-section {

                padding-top: 40px;

            }

        }



        /* --- 3. HEADER --- */

        header {

            background: var(--white);

            padding: 12px 5%;

            display: flex;

            align-items: center;

            justify-content: space-between;

            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);

            position: sticky;

            top: 0;

            z-index: 1000;

        }



        .logo-container img {

            height: 50px;

        }



        .nav-btn {

            background: var(--secondary);

            color: white;

            padding: 10px 25px;

            border-radius: 30px;

            text-decoration: none;

            font-weight: 600;

            font-size: 0.9rem;

            transition: 0.3s;

        }







        .nav-btn:hover {



            background: var(--secondary-dark);



            transform: translateY(-2px);



        }







        /* --- 4. HERO SECTION --- */



        .hero-section {



            position: relative;



            min-height: 85vh;



            /* Adjusted Height */



            display: flex;



            align-items: center;



            justify-content: center;



            padding: 50px 8%;



            background: #fff;



            overflow: hidden;



        }



/* --- NEW SECTION: WHY ATTEND / BENEFITS --- */

.why-attend-section {

    background: #f8f9fa; /* Light gray background to separate sections */

}



.benefits-grid {

    display: grid;

    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));

    gap: 30px;

    margin-top: 30px;

}



.benefit-card {

    background: white;

    padding: 35px 20px;

    border-radius: 15px;

    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);

    transition: transform 0.3s ease;

    border-top: 5px solid #ddd;

    height: 100%;

}



.benefit-card:hover {

    transform: translateY(-7px);

}



.benefit-card h3 {

    color: var(--primary);

    font-size: 1.25rem;

    font-weight: 700;

    margin-bottom: 20px;

    display: flex;

    align-items: center;

    gap: 10px;

    text-transform: uppercase;

}



.benefit-card ul {

    list-style: none;

    padding: 0;

}



.benefit-card li {

    position: relative;

    padding-left: 30px;

    margin-bottom: 12px;

    color: #555;

    font-size: 0.95rem;

    line-height: 1.5;

}



.benefit-card li i {

    position: absolute;

    left: 0;

    top: 4px;

    font-size: 1.1rem;

}



/* Specific Card Styles */



/* 1. Problems (Why Attend) */

.card-problems {

    border-top-color: #ff6b6b;

}

.card-problems h3 { color: #d32f2f; }

.card-problems li i { color: #ff6b6b; }



/* 2. Solutions (What You Will Learn) - Highlighted */

.card-solutions {

    border-top-color: var(--secondary);

    background: #fdfdfd;

    box-shadow: 0 15px 40px rgba(75, 165, 87, 0.15);

    border: 1px solid #e8f5e9;

    border-top: 5px solid var(--secondary);

}

.card-solutions h3 { color: var(--secondary-dark); }

.card-solutions li i { color: var(--secondary); }



/* 3. Bonus */

.card-bonus {

    border-top-color: var(--accent); /* Gold */

}

.card-bonus h3 { color: #b8860b; }

.card-bonus li i { color: var(--accent); }



/* Mobile Adjustments */

@media (max-width: 768px) {

    .benefits-grid {

        grid-template-columns: 1fr;

    }

}





/* --- FAQ SECTION STYLES --- */

.faq-section {

    background: #ffffff;

    /* Clean white background */

}



.faq-grid {

    display: grid;

    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));

    gap: 30px;

    margin-top: 20px;

}



.faq-box {

    background: var(--bg-light);

    padding: 30px 20px;

    border-radius: 15px;

    text-align: center;

    border: 1px solid #eee;

    transition: 0.3s;

    position: relative;

    overflow: hidden;

}



.faq-box:hover {

    transform: translateY(-5px);

    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);

    background: #fff;

    border-color: var(--secondary);

}



.faq-icon {

    font-size: 2rem;

    color: var(--secondary);

    margin-bottom: 15px;

    background: rgba(75, 165, 87, 0.1);

    width: 60px;

    height: 60px;

    line-height: 60px;

    border-radius: 50%;

    display: inline-block;

}



.faq-box h4 {

    color: var(--primary);

    font-size: 1.1rem;

    font-weight: 700;

    margin-bottom: 10px;

}



.faq-box p {

    color: #555;

    font-size: 0.95rem;

    margin: 0;

}



/* Mobile responsive */

@media (max-width: 768px) {

    .faq-grid {

        grid-template-columns: 1fr;

        /* Stack vertically on mobile */

    }

}









        /* Blobs */



        .blob {



            position: absolute;



            border-radius: 50%;



            filter: blur(70px);



            opacity: 0.3;



            z-index: 0;



            animation: floatBlob 8s infinite alternate;



        }







        .blob-1 {



            width: 400px;



            height: 400px;



            background: var(--secondary);



            top: -100px;



            left: -100px;



        }







        .blob-2 {



            width: 300px;



            height: 300px;



            background: var(--primary);



            bottom: -50px;



            right: -50px;



            animation-delay: 2s;



        }







        @keyframes floatBlob {



            0% {



                transform: translate(0, 0);



            }







            100% {



                transform: translate(30px, 40px);



            }



        }







        .hero-container {



            position: relative;



            z-index: 2;



            width: 100%;



            max-width: 1200px;



            display: grid;



            grid-template-columns: 1fr 1fr;



            gap: 40px;



            align-items: center;



        }







        .text-content .badge-pill {



            background: rgba(39, 34, 98, 0.08);



            color: var(--primary);



            padding: 6px 15px;



            border-radius: 20px;



            font-weight: 600;



            font-size: 0.85rem;



            display: inline-block;



            margin-bottom: 20px;



        }







        .text-content h1 {



            font-size: 3.2rem;



            font-weight: 800;



            color: var(--primary);



            line-height: 1.2;



            margin-bottom: 20px;



        }







        .text-content h1 span {



            background: linear-gradient(120deg, var(--primary), var(--secondary));



            -webkit-background-clip: text;



            -webkit-text-fill-color: transparent;



        }







        .text-content p {



            font-size: 1.1rem;



            color: #555;



            margin-bottom: 30px;



        }







        .hero-btn {



            background: linear-gradient(135deg, var(--primary), #3b358a);



            color: white;



            padding: 15px 40px;



            border-radius: 50px;



            text-decoration: none;



            font-weight: 700;



            display: inline-flex;



            align-items: center;



            gap: 10px;



            box-shadow: 0 8px 20px rgba(39, 34, 98, 0.3);



            transition: 0.3s;



        }







        .hero-btn:hover {



            transform: translateY(-3px);



            background: var(--secondary);



        }







        .visual-wrapper {



            position: relative;



            height: 450px;



            display: flex;



            align-items: center;



            justify-content: center;



        }







        .morph-img {



            position: absolute;



            width: 90%;



            height: 90%;



            background: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80') center/cover;



            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;



            animation: morphing 8s ease-in-out infinite;



            box-shadow: 10px 10px 40px rgba(0, 0, 0, 0.1);



        }







        @keyframes morphing {







            0%,



            100% {



                border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;



            }







            50% {



                border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%;



            }



        }







        .glass-card {



            position: absolute;



            bottom: 20px;



            left: -20px;



            width: 80%;



            background: rgba(255, 255, 255, 0.85);



            backdrop-filter: blur(15px);



            padding: 25px;



            border-radius: 15px;



            border-left: 5px solid var(--secondary);



            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);



            animation: floatCard 6s infinite;



        }







        @keyframes floatCard {







            0%,



            100% {



                transform: translateY(0);



            }







            50% {



                transform: translateY(-10px);



            }



        }







        .slide-item h3 {



            font-size: 1.4rem;



            color: var(--primary);



            margin-bottom: 5px;



        }







        .slide-item p {



            font-size: 0.9rem;



            color: #444;



        }







        .icon-box {



            font-size: 1.5rem;



            color: var(--secondary);



            margin-bottom: 10px;



        }







        /* --- 5. MENTOR SECTION (COMPLETELY REDESIGNED) --- */



        .about-section {



            background: #fff;



            display: grid;



            grid-template-columns: 1fr 1fr;



            gap: 60px;



            align-items: center;



            /* Padding already handled by .section class above */



        }







        /* Image Side Styling */



        .about-img-wrapper {



            position: relative;



            z-index: 1;



            text-align: center;



        }







        /* Decorative background behind image */



        .about-img-wrapper::before {



            content: '';



            position: absolute;



            top: -20px;



            left: -20px;



            width: 100%;



            height: 100%;



            border: 2px solid var(--secondary);



            border-radius: 20px;



            z-index: -1;



            transition: 0.3s;



        }







        /* Solid accent block */



        .about-img-wrapper::after {



            content: '';



            position: absolute;



            bottom: -20px;



            right: -20px;



            width: 70%;



            height: 70%;



            background: rgba(39, 34, 98, 0.05);



            border-radius: 20px;



            z-index: -2;



        }







        .about-img-wrapper:hover::before {



            top: -10px;



            left: -10px;



        }







        .about-img img {



            width: 100%;



            /* max-width: 450px; */



            border-radius: 20px;



            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);



            /* Clean look, removed heavy borders */



            display: block;



            margin: 0 auto;



        }







        /* Text Side Styling */



        .about-text h2 {



            font-size: 2.5rem;



            color: var(--primary);



            font-weight: 800;



            margin-bottom: 5px;



            line-height: 1.2;



        }







        .designation {



            display: inline-block;



            color: var(--secondary);



            font-weight: 700;



            text-transform: uppercase;



            font-size: 0.9rem;



            letter-spacing: 1px;



            margin-bottom: 25px;



            background: #e8f5e9;



            padding: 5px 12px;



            border-radius: 4px;



        }







        /* New Grid Layout for Points */



        .mentor-highlights {



            display: grid;



            grid-template-columns: 1fr 1fr;



            /* 2 Columns */



            gap: 20px;



            margin-top: 20px;



        }







        .highlight-card {



            background: #f9f9f9;



            padding: 20px;



            border-radius: 12px;



            transition: 0.3s;



            border-left: 4px solid transparent;



        }







        .highlight-card:hover {



            background: white;



            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);



            transform: translateY(-5px);



            border-left: 4px solid var(--secondary);



        }







        .highlight-card i {



            font-size: 1.5rem;



            color: var(--primary);



            margin-bottom: 10px;



            display: block;



        }







        .highlight-card h4 {



            font-size: 1.1rem;



            font-weight: 700;



            color: var(--text-dark);



            margin-bottom: 5px;



        }







        .highlight-card p {



            font-size: 0.9rem;



            color: #666;



            line-height: 1.4;



            margin: 0;



        }







        /* --- 6. STATS STRIP --- */



        .stats {



            background: var(--secondary);



            background-image: linear-gradient(to right, #4ba557, #3a8e45);



            padding: 40px 10%;



            display: flex;



            justify-content: space-around;



            flex-wrap: wrap;



            gap: 30px;



            color: white;



            text-align: center;



        }







        .stat-num {



            font-size: 2.5rem;



            font-weight: 800;



            display: block;



        }







        .stat-label {



            font-size: 1rem;



            opacity: 0.9;



        }







        /* --- 7. REVIEWS & GENERAL SECTIONS --- */



        .section-title {



            text-align: center;



            margin-bottom: 40px;



        }







        .section-title h2 {



            font-size: 2.2rem;



            color: var(--primary);



            font-weight: 700;



            position: relative;



            display: inline-block;



        }







        .section-title h2::after {



            content: '';



            width: 50px;



            height: 4px;



            background: var(--secondary);



            display: block;



            margin: 8px auto 0;



            border-radius: 2px;



        }







        .review-card {



            background: white;



            padding: 30px;



            border-radius: 15px;



            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);



            margin: 15px 5px;



            border-bottom: 4px solid var(--primary);



            height: 100%;



            transition: 0.3s;



        }







        .review-card:hover {



            transform: translateY(-5px);



            border-bottom-color: var(--secondary);



        }







        .stars {



            color: #ffc107;



            margin-bottom: 10px;



            font-size: 0.9rem;



        }







        .review-text {



            font-size: 0.95rem;



            color: #555;



            font-style: italic;



            min-height: 100px;



        }







        .user-info {



            display: flex;



            align-items: center;



            margin-top: 15px;



            gap: 12px;



        }







        .user-avatar {



            width: 40px;



            height: 40px;



            background: #eee;



            border-radius: 50%;



            display: flex;



            align-items: center;



            justify-content: center;



            font-weight: bold;



            color: var(--primary);



        }







        /* --- 8. GALLERY & PLACEMENTS --- */



        .gallery-grid {



            display: grid;



            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));



            gap: 15px;



            margin-bottom: 50px;



        }







        .gallery-item img {



            width: 100%;



            height: 200px;



            object-fit: cover;



            border-radius: 10px;



            transition: transform 0.3s;



        }







        .gallery-item:hover img {



            transform: scale(1.05);



        }







        .placement-wrapper {



            background: white;



            padding: 20px;



            border-radius: 15px;



            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);



        }







        .logo-item {



            padding: 10px;



            /*opacity: 0.7;*/



            transition: 0.3s;



        }







        .logo-item:hover {



            opacity: 1;



            transform: scale(1.1);



        }







        .logo-item img {



            margin: 0 auto;



        }







        /* --- 9. FORM SECTION --- */



        .form-section {



            background: linear-gradient(135deg, #1e1b4b 0%, #272262 100%);



            padding: 60px 5%;



            display: flex;



            justify-content: center;



        }







        .form-container {



            background: white;



            padding: 40px 30px;



            border-radius: 20px;



            max-width: 450px;



            width: 100%;



            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);



            position: relative;



            overflow: hidden;



        }







        .form-container::before {



            content: '';



            position: absolute;



            top: 0;



            left: 0;



            width: 100%;



            height: 5px;



            background: linear-gradient(to right, var(--primary), var(--secondary));



        }







        .modern-input-group {



            position: relative;



            margin-bottom: 20px;



        }







        .modern-input-group i {



            position: absolute;



            left: 15px;



            top: 50%;



            transform: translateY(-50%);



            color: var(--secondary);



        }







        .modern-input-group input {



            width: 100%;



            padding: 12px 15px 12px 40px;



            border: 1px solid #ddd;



            border-radius: 8px;



            font-size: 0.95rem;



            outline: none;



            transition: 0.3s;



        }







        .modern-input-group input:focus {



            border-color: var(--secondary);



            background: #f9fff9;



        }







        .submit-btn {



            width: 100%;



            padding: 14px;



            background: var(--secondary);



            color: white;



            border: none;



            border-radius: 8px;



            font-weight: 700;



            font-size: 1rem;



            cursor: pointer;



            text-transform: uppercase;



            transition: 0.3s;



        }







        .submit-btn:hover {



            background: #3d8b45;



            letter-spacing: 1px;



        }







        /* --- 10. STICKY BOTTOM BAR --- */



        .sticky-bottom-bar {



            position: fixed;



            bottom: 0;



            left: 0;



            width: 100%;



            background: #fff9c4;



            border-top: 2px solid #fbc02d;



            padding: 10px 5%;



            display: flex;



            justify-content: space-between;



            align-items: center;



            z-index: 9999;



            box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.1);



        }







        .price-info {



            display: flex;



            align-items: center;



            gap: 10px;



        }







        .main-price {



            font-size: 1.3rem;



            font-weight: 800;



            color: #000;



        }







        .strike-price {



            text-decoration: line-through;



            color: #777;



            font-size: 1rem;



        }







        .event-info {



            display: flex;



            gap: 20px;



            font-weight: 600;



            font-size: 0.9rem;



            color: #333;



        }







        .event-info i {



            color: #000;



            margin-right: 5px;



        }







        .register-btn {



            background: black;



            color: white;



            padding: 10px 25px;



            border-radius: 6px;



            text-decoration: none;



            font-weight: 700;



            text-transform: uppercase;



            font-size: 0.85rem;



            transition: 0.3s;



        }







        .register-btn:hover {



            background: #333;



            transform: scale(1.05);



        }







        /* --- RESPONSIVE ADJUSTMENTS --- */



        @media (max-width: 992px) {



            .hero-container {



                grid-template-columns: 1fr;



                text-align: center;



            }







            .hero-btn {



                width: 100%;



                justify-content: center;



            }







            .glass-card {



                width: 90%;



                left: 50%;



                transform: translateX(-50%);



                bottom: 0;



                animation: none;



            }







            /* Mentor Section Mobile */



            .about-section {



                grid-template-columns: 1fr;



                text-align: center;



                gap: 40px;



            }







            .mentor-highlights {



                text-align: left;



            }







            /* Keep cards left aligned content */



            .designation {



                margin: 0 auto 20px;



            }



        }







        @media (max-width: 768px) {



            .mentor-highlights {



                grid-template-columns: 1fr;



            }













            /* Stack cards */



            .sticky-bottom-bar {



                flex-direction: column;



                gap:4px;



                padding:5px;



            }







            .event-info {



                /*display: none;*/



            }







            /* Hide time on mobile to save space */



            .register-btn {



                width: 100%;



                text-align: center;



            }



        }

        

        /* --- 10. STICKY BOTTOM BAR (Updated) --- */

    

    .sticky-bottom-bar {

        position: fixed;

        bottom: 0;

        left: 0;

        width: 100%;

        background: #fff9c4; /* Retain the base yellow color */

        border-top: 2px solid var(--accent); /* Gold line */

        padding: 10px 5%;

        display: flex;

        justify-content: space-between;

        align-items: center;

        z-index: 9999;

        box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.1);

    }

    

    .cta-container {

        /* This container is now relative for the badge positioning */

        position: relative; 

        display: flex;

        align-items: center;

        gap: 15px;

    }

    

    .seats-left {

        /* Badge style: Black text, White background, Gold border */

        color: var(--text-dark); 

        background: var(--white); 

        font-weight: 700;

        font-size: 0.9rem;

        padding: 5px 12px;

        border-radius: 50px; 

        /* Thick gold border for the look you requested */

        border: 2px solid var(--accent); /* var(--accent) is #FFD700 (Gold) */

        box-shadow: 0 0 8px rgba(255, 215, 0, 0.6); /* Subtle gold glow */

        white-space: nowrap; /* Prevents text wrap */

        order: 1; /* Keep it first in flex order */

        

        /* Optional: Repositioning the badge to float slightly above the button on desktop */

        position: absolute;

        top: -30px; /* Moves up */

        right: 0px; /* Aligns to the right of the button */

        z-index: 10;

        /* Animation: subtle shake to attract more attention (optional) */

        animation: subtle-shake 4s infinite ease-in-out;

    }



    @keyframes subtle-shake {

        0%, 100% { transform: translate(0, 0) rotate(0deg); }

        25% { transform: translate(1px, -1px) rotate(0.5deg); }

        50% { transform: translate(-1px, 1px) rotate(-0.5deg); }

        75% { transform: translate(1px, 1px) rotate(0.5deg); }

    }

    

    /* Button style update (to ensure the button is prominent when the badge is above it) */

    .register-btn {

        background: black;

        color: white;

        padding: 12px 30px; /* Slightly bigger padding */

        border-radius: 6px;

        text-decoration: none;

        font-weight: 700;

        text-transform: uppercase;

        font-size: 0.95rem;

        transition: 0.3s;

        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);

    }

    

    .register-btn:hover {

        background: #333;

        transform: scale(1.05) translateY(-1px);

    }





    /* --- RESPONSIVE ADJUSTMENTS (Update the mobile style for .cta-container) --- */



    @media (max-width: 992px) {

        /* ... existing styles ... */

        /* Change desktop badge positioning for smaller screens to prevent overlap issues */

        .cta-container {

             /* Reset positioning for the badge on tablets/smaller desktop */

            position: static;

            justify-content: flex-end; /* Align right */

        }

        .seats-left {

            position: static;

            margin-right: 15px; /* Add some space */

            animation: none;

        }

    }

    

    @media (max-width: 768px) {

        

        /* Stack price, info (hidden), and CTA for best mobile experience */

        .sticky-bottom-bar {

            flex-direction: column;

            gap:5px;

            padding:7px;

        }



        .event-info {

            /*display: none;*/

        }

        

        .price-info {

            width: 100%;

            justify-content: center;

        }

        

        .cta-container {

            width: 100%;

            justify-content: center;

            align-items: center;

            flex-direction: column; /* Stack badge and button */

            gap: 10px;

            margin-top: 5px;

        }

        

        .seats-left {

             /* When stacked, adjust position */

             position: static;

             margin-bottom: 0px; 

             margin-right: 0px; 

             animation: pulse 1.5s infinite; /* Add a pulse for mobile visibility */

        }

        

        /* New Pulse Animation (for mobile urgency) */

        @keyframes pulse {

            0% { box-shadow: 0 0 8px rgba(255, 215, 0, 0.6); }

            50% { box-shadow: 0 0 15px rgba(255, 215, 0, 1); }

            100% { box-shadow: 0 0 8px rgba(255, 215, 0, 0.6); }

        }



        .register-btn {

            width: 100%;

            text-align: center;

            padding: 7px; /* Bigger tap area */

        }

    }



    </style>

</head>



<body>
    
    
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KR3CRFPJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->



    <!-- Header -->

    <header>

        <div class="logo-container">

            <img src="new/logo.png" onerror="this.src='https://via.placeholder.com/150x50?text=CodeRead'" alt="CodeRead">

        </div>



        <a href="#enroll" class="nav-btn">Enroll Now</a>

    </header>



    <!-- HERO SECTION -->

    <section class="hero-section">

        <div class="blob blob-1"></div>

        <div class="blob blob-2"></div>



        <div class="hero-container">

            <!-- Left Text -->

            <div class="text-content animate__animated animate__fadeInLeft">

                <div class="badge-pill"><i class="fas fa-code"></i> Masterclass</div>

                <h1>Roadmap for your <br> <span>1st IT job.</span></h1>



                <p>Learn the exact roadmap and skills required to land your first IT job, guided by industry experts.Get practical exposure through live coding and real-world career guidance</p>



                <a href="#enroll" class="hero-btn">Register Now <i class="fas fa-arrow-right"></i></a>

            </div>



            <!-- Right Visuals -->

            <div class="visual-wrapper animate__animated animate__fadeInRight">

                <div class="morph-img"></div>



                <div class="glass-card">

                    <div class="owl-carousel hero-slider">

                        <div class="slide-item">

                            <div class="icon-box"><i class="fas fa-search"></i></div>

                            <h3>Job Seekers</h3>

                            <p>Struggling with placements? We bridge the skill gap and help you stand out.</p>

                        </div>



                        <div class="slide-item">

                            <div class="icon-box"><i class="fas fa-exchange-alt"></i></div>

                            <h3>Non-IT to IT</h3>

                            <p>Switching careers? We teach technical skills from scratch. No prior coding knowledge required.</p>

                        </div>



                        <!--<div class="slide-item">-->

                        <!--    <div class="icon-box"><i class="fas fa-history"></i></div>-->

                        <!--    <h3>Career Gap</h3>-->

                        <!--    <p>Returning after a break? Refresh your skills and regain confidence.</p>-->

                        <!--</div>-->



                        <div class="slide-item">

                            <div class="icon-box"><i class="fas fa-user-graduate"></i></div>

                            <h3>Students</h3>

                            <p>Get job-ready early. Strengthen your logic before graduation.</p>

                        </div>



                        <!--<div class="slide-item">-->

                        <!--    <div class="icon-box"><i class="fas fa-chart-line"></i></div>-->

                        <!--    <h3>Professionals</h3>-->

                        <!--    <p>Upgrade your skills to adapt to new technologies and move to development roles.</p>-->

                        <!--</div>-->

                    </div>

                </div>

            </div>

        </div>

    </section>

    

    

    

    <!-- WEBINAR DETAILS SECTION -->

    <section class="section why-attend-section">

        <div class="section-title">

            <h2>Webinar Highlights & Benefits</h2>

        </div>



        <div class="benefits-grid">

            

            <!-- Card 1: Problems (Why Attend) -->

            <div class="benefit-card card-problems">

                <h3><i class="fas fa-exclamation-circle"></i> WHY ATTEND THIS WEBINAR</h3>

                <ul>

                    <li><i class="fas fa-times"></i> You feel confused about what to learn first</li>

                    <li><i class="fas fa-times"></i> You’ve tried courses but still lack confidence</li>

                    <li><i class="fas fa-times"></i> You don’t know how to prepare for interviews</li>

                    <li><i class="fas fa-times"></i> You want a clear, practical roadmap</li>

                </ul>

            </div>



            <!-- Card 2: Solutions (What You Will Learn) -->

            <div class="benefit-card card-solutions">

                <h3><i class="fas fa-check-circle"></i> What You Will Learn</h3>

                <ul>

                    <li><i class="fas fa-check"></i> Industry-relevant skills and tools</li>

                    <li><i class="fas fa-check"></i> Step-by-step learning roadmap</li>

                    <li><i class="fas fa-check"></i> How to build a strong resume</li>

                    <li><i class="fas fa-check"></i> Interview preparation framework</li>

                    <li><i class="fas fa-check"></i> Real project guidance</li>

                    <li><i class="fas fa-check"></i> How to apply for jobs correctly</li>

                </ul>

            </div>



            <!-- Card 3: Bonus -->

            <div class="benefit-card card-bonus">

                <h3><i class="fas fa-gift"></i> Bonus For Attendees</h3>

                <ul>

                    <li><i class="fas fa-star"></i> Free roadmap PDF</li>

                    <li><i class="fas fa-star"></i> Resume template</li>

                    <li><i class="fas fa-star"></i> Interview checklist</li>

                </ul>

            </div>



        </div>

    </section>



    <!-- NEW MENTOR SECTION DESIGN -->

    <section class="section about-section">

        <!-- Left: Image with new decoration -->

        <div class="about-img about-img-wrapper animate__animated animate__fadeIn">

            <img src="new/anandan-02.png"

                alt="Mr. Anandan Rajamanickam">

        </div>



        <!-- Right: Text with Grid Cards -->

        <div class="about-text animate__animated animate__fadeIn">

            <span style="color: #666; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Expert Guidance</span>

            <h2>Mr. Anandan Rajamanickam</h2>

            <span class="designation">Founder & CEO - CodeRead Academy</span>



            <p style="color: #555; margin-bottom: 20px;">With a passion for teaching and a legacy of success, Mr. Anandan has transformed the careers of thousands.</p>



            <!-- New Grid Style List -->

            <div class="mentor-highlights">

                <div class="highlight-card">

                    <i class="fas fa-briefcase"></i>

                    <h4>15+ Years</h4>

                    <p>Industry Experience in Top Tech</p>

                </div>



                <div class="highlight-card">

                    <i class="fas fa-users"></i>

                    <h4>2,000+ Students</h4>

                    <p>Successfully Trained & Mentored</p>

                </div>



                <div class="highlight-card">

                    <i class="fas fa-building"></i>

                    <h4>Top Placements</h4>

                    <p>In MNCs & High-growth Startups</p>

                </div>



                <div class="highlight-card">

                    <i class="fas fa-laptop-code"></i>

                    <h4>Project Based</h4>

                    <p>Real-world practical teaching</p>

                </div>

            </div>

        </div>

    </section>



    <!-- Stats Strip -->

    <!--<div class="stats">-->

    <!--    <div class="stat-box"><span class="stat-num">2000+</span><span class="stat-label">Students Trained</span></div>-->

    <!--    <div class="stat-box"><span class="stat-num">500+</span><span class="stat-label">Projects Guided</span></div>-->

    <!--    <div class="stat-box"><span class="stat-num">15+</span><span class="stat-label">Years Experience</span></div>-->

    <!--</div>-->



    <!-- Reviews Section -->

    <div class="section" style="background: #fdfdfd;">

        <div class="section-title">

            <h2>Google Reviews</h2>

        </div>



        <div class="owl-carousel owl-theme reviews-carousel">

            <!-- Review 1 -->

            <div class="review-card">

                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i

                        class="fas fa-star"></i><i class="fas fa-star"></i></div>



                <div class="review-text">

                    "I have completed my learning in Java programming. Initially, I didn’t have any prior knowledge...

                    the academy introduced me to <strong>Cook The Code (CTC)</strong>. This unique technique helps in

                    breaking down complex logic."

                </div>



                <div class="user-info">

                    <div class="user-avatar">G</div>

                    <div><strong>God win</strong></div>

                </div>

            </div>



            <!-- Review 2 -->

            <div class="review-card">

                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i

                        class="fas fa-star"></i><i class="fas fa-star"></i></div>



                <div class="review-text">

                    "I'm really impressed with their <strong>CWC (Cook With Code)</strong> technique. It's all about

                    building logic. Many coding training institutes focus only on teaching coding concepts."

                </div>



                <div class="user-info">

                    <div class="user-avatar" style="background: var(--primary); color: white;">K</div>

                    <div><strong>Kalidoss Ramamoorthi</strong></div>

                </div>

            </div>



            <!-- Review 3 -->

            <div class="review-card">

                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i

                        class="fas fa-star"></i><i class="fas fa-star"></i></div>



                <div class="review-text">

                    "Joined in June 2025. It has been a great experience! The environment is positive.

                    My mentor, <strong>Sakthi bro</strong>, has been especially helpful."

                </div>



                <div class="user-info">

                    <div class="user-avatar">A</div>

                    <div><strong>Asim Farhath</strong></div>

                </div>

            </div>



            <!-- Review 4 -->

            <div class="review-card">

                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i

                        class="fas fa-star"></i><i class="fas fa-star"></i></div>



                <div class="review-text">

                    "I’m currently pursuing the Software Developer course. Great learning experience.

                    The trainers are very supportive and make complex topics easy."

                </div>



                <div class="user-info">

                    <div class="user-avatar" style="background: var(--primary); color: white;">AD</div>

                    <div><strong>Aravindh Dhanush</strong></div>

                </div>

            </div>

        </div>

    </div>



    <!-- College Training & Placements -->

    <div class="section">

        <div class="section-title">

            <h2>Our College Training</h2>

        </div>



        <div class="gallery-grid">

            <div class="gallery-item"><img src="new/class (1).jpg" alt="Training"></div>

            <div class="gallery-item"><img src="new/class-5.jpg" alt="Training"></div>

            <div class="gallery-item"><img src="new/class (2).jpg" alt="Training"></div>

            <div class="gallery-item"><img src="new/class (3).jpg" alt="Training"></div>

        </div>



        <div class="section-title" style="margin-top: 60px;">

            <h2>Our Students Placed In</h2>

        </div>



        <div class="placement-wrapper">

            <div class="owl-carousel owl-theme logos-carousel">

                

                

       

        <div class="logo-item">

            <img src="new/Place/1.jpg" alt="">

        </div>

      

        <div class="logo-item">

            <img src="new/Place/2.jpg" alt="">

        </div>

      

        <div class="logo-item">

            <img src="new/Place/3.jpg" alt="">

        </div>

    

        <div class="logo-item">

            <img src="new/Place/4.jpg" alt="">

        </div>

        

        <div class="logo-item">

            <img src="new/Place/5.jpg" alt="">

        </div>

                

        <div class="logo-item">

            <img src="new/Place/6.jpg" alt="">

        </div>

             

        <div class="logo-item">

            <img src="new/Place/7.jpg" alt="">

        </div>   

             

        <div class="logo-item">

            <img src="new/Place/8.jpg" alt="">

        </div>

        

        <div class="logo-item">

            <img src="new/Place/9.jpg" alt="">

        </div>

        

        <div class="logo-item">

            <img src="new/Place/10.jpg" alt="">

        </div>

        

        <div class="logo-item">

            <img src="new/Place/11.jpg" alt="">

        </div>

        

        <div class="logo-item">

            <img src="new/Place/12.jpg" alt="">

        </div>

        

        <div class="logo-item">

            <img src="new/Place/13.jpg" alt="">

        </div>

             <div class="logo-item">

            <img src="new/Place/14.jpg" alt="">

        </div>

             <div class="logo-item">

            <img src="new/Place/15.jpg" alt="">

        </div>

             <div class="logo-item">

            <img src="new/Place/16.jpg" alt="">

        </div>

             <div class="logo-item">

            <img src="new/Place/17.jpg" alt="">

        </div>

             <div class="logo-item">

            <img src="new/Place/18.jpg" alt="">

        </div>

        

        

        

        

            </div>

        </div>

    </div>



    <style>

        .error{

            color: red;

            font-size: 14px;

        }

    </style>





<!-- FAQ SECTION -->

    <section class="section faq-section">

        <div class="section-title">

            <h2>Frequently Asked Questions</h2>

        </div>



        <div class="faq-grid">

            

            <!-- Question 1 -->

            <div class="faq-box">

                <div class="faq-icon"><i class="fas fa-user-check"></i></div>

                <h4>Is this beginner friendly?</h4>

                <p>Yes, absolutely! Anyone can attend. We teach concepts from scratch.</p>

            </div>



            <!-- Question 2 -->

            <div class="faq-box">

                <div class="faq-icon"><i class="fas fa-video"></i></div>

                <h4>Will recording be provided?</h4>

                <p>Yes! You will get access to the session recording for future reference.</p>

            </div>



            <!-- Question 3 -->

            <div class="faq-box">

                <div class="faq-icon"><i class="fas fa-broadcast-tower"></i></div>

                <h4>Is this session Live?</h4>

                <p>Yes, this is a 100% Live & Interactive session with the mentor.</p>

            </div>



        </div>

    </section>

    <!-- Form Section -->

    <div class="form-section" id="enroll">

        <div class="form-container">

            <h2 style="text-align: center; color: var(--primary); margin-bottom: 25px;">Register Now</h2>



            <form name="myform" method="POST" id="myform">



                <div class="modern-input-group">

                    <i class="fas fa-user"></i>

                    <input type="text" placeholder="Full Name" name="reg_name" id="reg_name" />

                  

                </div>

                  <small class="error" id="nameError"></small>



                <div class="modern-input-group">

                    <i class="fas fa-phone"></i>

                    <input type="tel" placeholder="Phone Number" name="reg_mno" id="reg_mno" />

                   

                </div>

                 <small class="error" id="phoneError"></small>



                <div class="modern-input-group">

                    <i class="fas fa-envelope"></i>

                    <input type="email" placeholder="Email Address" name="reg_email" id="reg_email" />

                   

                </div>

                 <small class="error" id="emailError"></small>



                <button type="submit" class="submit-btn">REGISTER NOW</button>
                <p id="masterclassSuccess" style="display:none; color:#16a34a; font-weight:700; text-align:center; margin-top:12px;"></p>

            </form>



        </div>

    </div>



    <!-- FLOATING BOTTOM BAR -->

    <div class="sticky-bottom-bar">

        <div class="price-info">

            <span class="main-price">Live Masterclass</span>

        </div>



        <div class="event-info">

          

            <span><i class="far fa-calendar-alt"></i> 22nd Feb</span>

            <span><i class="far fa-clock"></i> 11:30 AM</span>

            <span><i class="fas fa-hourglass-half"></i> 1.30 Hours</span>

        </div>



     <div class="cta-container">

        <span class="seats-left"> 10 Seats Left</span>

        <a href="#enroll" class="register-btn">Register Now</a>

    </div>

    </div>





    <footer style="background: #1e1b4b; color: white; padding: 40px; text-align: center; margin-bottom: 30px;">

        <p style="margin-bottom: 10px;">
            <a href="terms-conditions.php" style="color: #cbd5e1; text-decoration: none; margin: 0 10px;">Terms &amp; Conditions</a> |
            <a href="privacy-policy.php" style="color: #cbd5e1; text-decoration: none; margin: 0 10px;">Privacy Policy</a>
        </p>
        <p style="font-size: 13px; color: #cbd5e1; line-height: 1.7; margin-bottom: 10px;">
            <strong>CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED</strong><br>
            T.S.NO: 1313 /A2, 9C/6-1 BARATHI NAGAR, Kumbakonam, Kumbakonam, Thanjavur- 612001, Tamil Nadu<br>
            Email: <a href="mailto:mohamedyaseen@coderead.in" style="color: #4ade80; text-decoration: none;">mohamedyaseen@coderead.in</a> |
            Phone: <a href="tel:+918220177221" style="color: #4ade80; text-decoration: none;">+91 8220177221</a>
        </p>
        <p>&copy; 2026 CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED. All Rights Reserved.</p>

    </footer>



    <!-- SCRIPTS -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>



    <script>

        $(document).ready(function () {

            $(".hero-slider").owlCarousel({

                items: 1, loop: true, autoplay: true, autoplayTimeout: 4000, smartSpeed: 800,

                animateOut: 'fadeOut', animateIn: 'fadeInUp', nav: false, dots: true

            });



            $(".reviews-carousel").owlCarousel({

                loop: true, margin: 20, autoplay: true,

                responsive: { 0: { items: 1 }, 768: { items: 2 }, 1024: { items: 3 } }

            });



            $(".logos-carousel").owlCarousel({

                loop: true, margin: 30, autoplay: true, dots: false,

                responsive: { 0: { items: 3 }, 600: { items: 4 }, 1000: { items: 6 } }

            });

        });

    </script>



    <script>

        document.getElementById("myform").addEventListener("submit", function (e) {

            let isValid = true;



            const name = document.getElementById("reg_name");

            const phone = document.getElementById("reg_mno");

            const email = document.getElementById("reg_email");



            // Error elements

            const nameError = document.getElementById("nameError");

            const phoneError = document.getElementById("phoneError");

            const emailError = document.getElementById("emailError");



            // Clear previous errors

            nameError.textContent = "";

            phoneError.textContent = "";

            emailError.textContent = "";



            // Name validation

            if (name.value.trim().length < 3) {

                nameError.textContent = "Please enter your full name (min 3 characters).";

                isValid = false;

            }



            // Phone validation

            if (!/^[0-9]{10}$/.test(phone.value.trim())) {

                phoneError.textContent = "Please enter a valid 10-digit phone number.";

                isValid = false;

            }



            // Email validation

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {

                emailError.textContent = "Please enter a valid email address.";

                isValid = false;

            }



            if (!isValid) {

                e.preventDefault();

            } else {
                e.preventDefault();
                var msg = document.getElementById("masterclassSuccess");
                msg.textContent = "Thank you! Your registration request has been received. Our team will contact you shortly.";
                msg.style.display = "block";
                document.getElementById("myform").reset();
            }

        });

    </script>



</body>

</html>