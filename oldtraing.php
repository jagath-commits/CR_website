<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeRead Academy - Cook The Code</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Owl Carousel CSS (Sliding Effect) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <style>
        :root {
            --primary: #272262;
            /* Deep Navy */
            --secondary: #4ba557;
            /* Green */
            --light: #f4f7f6;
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
            line-height: 1.7;
            background-color: var(--light);
            overflow-x: hidden;
        }

        /* --- Header --- */
        header {
            background-color:#ffffff;
            color: white;
            padding: 15px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-container img {
            height: 50px;
            background: white;
            border-radius: 5px;
            padding: 3px;
        }

        .logo-container h1 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* --- Hero Section --- */
        .hero {
            display: flex;
            flex-wrap: wrap;
            padding: 80px 10%;
            align-items: center;
            background: linear-gradient(135deg, #ffffff 0%, #eef2f3 100%);
        }

        .hero-text {
            flex: 1;
            min-width: 300px;
            padding-right: 40px;
            animation: slideInLeft 1s ease;
        }

        .hero-text h1 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 20px;
            line-height: 1.2;
            font-weight: 700;
        }

        .hero-text p {
            font-size: 1.05rem;
            margin-bottom: 25px;
            color: #555;
            text-align: justify;
        }

        .hero-img {
            flex: 1;
            text-align: center;
            min-width: 300px;
            animation: slideInRight 1s ease;
            position: relative;
        }

        .hero-img img {
            width: 100%;
            max-width: 380px;
            border-radius: 20px;
            box-shadow: 20px 20px 0px var(--secondary);
            border: 5px solid white;
        }

        /* --- Stats --- */
        .stats {
            display: flex;
            justify-content: space-around;
            background: var(--secondary);
            color: white;
            padding: 50px 10%;
            flex-wrap: wrap;
            gap: 30px;
            background-image: linear-gradient(to right, #4ba557, #3a8e45);
        }

        .stat-box {
            text-align: center;
            flex: 1;
            min-width: 150px;
        }

        .stat-num {
            font-size: 2.8em;
            font-weight: 700;
            display: block;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 1.2em;
            opacity: 0.9;
        }

        /* --- Sections General --- */
        .section {
            padding: 80px 10%;
            position: relative;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: var(--primary);
            display: inline-block;
            position: relative;
        }

        .section-title h2::after {
            content: '';
            width: 60px;
            height: 4px;
            background: var(--secondary);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        /* --- Owl Carousel Styling (Reviews) --- */
        .review-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            margin: 15px;
            position: relative;
            border-bottom: 5px solid var(--primary);
            transition: transform 0.3s ease;
            height: 100%;
        }

        .review-card:hover {
            transform: translateY(-5px);
            border-bottom-color: var(--secondary);
        }

        .quote-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 60px;
            color: rgba(39, 34, 98, 0.1);
        }

        .user-info {
            display: flex;
            align-items: center;
            margin-top: 20px;
            gap: 15px;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--secondary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .stars {
            color: #ffc107;
            margin-bottom: 15px;
        }

        .review-text {
            font-size: 0.95rem;
            color: #444;
            min-height: 150px;
        }

        /* --- Gallery & Logos --- */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 60px;
        }

        .gallery-item {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .gallery-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.4s;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .placement-wrapper {
            background: white;
            padding:10px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .logo-item {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px;
            opacity: 0.7;
            transition: 0.3s;
        }

        .logo-item:hover {
            filter: grayscale(0%);
            opacity: 1;
            transform: scale(1.1);
        }

        .logo-item img {
            width: 100% !important;
        }

        /* ========================================= */
        /* === UPDATED FORM SECTION STYLING === */
        /* ========================================= */
        .form-section {
            background: linear-gradient(135deg, #1e1b4b 0%, #272262 100%);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 80px 5%;
        }

        .form-container {
            background: #ffffff;
            color: var(--text-dark);
            padding: 50px 40px;
            border-radius: 25px;
            max-width: 450px;
            width: 100%;
            margin: 0 auto;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        /* Top Color Bar on Form */
        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
        }

        .form-title {
            text-align: center;
            font-size: 2rem;
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        .modern-input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .modern-input-group i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary);
            font-size: 1.1rem;
        }

        .modern-input-group input {
            width: 100%;
            padding: 15px 15px 15px 50px; /* Padding left for icon */
            border: 2px solid #e1e1e1;
            border-radius: 50px;
            outline: none;
            transition: all 0.3s ease;
            font-size: 1rem;
            background: #f9f9f9;
        }

        .modern-input-group input:focus {
            border-color: var(--secondary);
            background: white;
            box-shadow: 0 5px 15px rgba(75, 165, 87, 0.15);
        }

        .modern-input-group label {
            /* Hiding text label for modern look, using placeholders instead */
            display: none; 
        }

        .submit-btn {
            background: linear-gradient(to right, var(--secondary), #34803d);
            color: white;
            padding: 16px;
            width: 100%;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(75, 165, 87, 0.3);
            margin-top: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(75, 165, 87, 0.4);
            background: linear-gradient(to right, #34803d, var(--secondary));
        }
        /* ========================================= */

        /* Animations */
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Mobile */
        @media (max-width: 768px) {
            .hero-text { padding-right: 0; text-align: center; }
            .hero-text h1 { font-size: 2rem; }
            .hero-img { margin-top: 40px; }
            .stats { gap: 20px; }
            .form-container { padding: 30px 20px; }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header>
        <div class="logo-container">
            <img src="new/logo.png" onerror="this.src='https://via.placeholder.com/150x50?text=CodeRead'"
                alt="CodeRead">

        </div>
        <a href="#enroll"
            style="background: var(--secondary); color: white; text-decoration: none; font-weight: 600; padding: 10px 25px; border-radius: 30px; transition: 0.3s;">Join
            Now</a>
    </header>

    <!-- Hero Section -->
    <div class="hero">
        <div class="hero-text">
            <span
                style="color: var(--secondary); font-weight: 700; letter-spacing: 1px; text-transform: uppercase;">About
                The Mentor</span>
            <h1>Mr. Anandan Rajamanickam</h1>
            <p>
                Mr. Anandan Rajamanickam has over <strong>15 years of experience</strong> as a trainer and mentor.
                He has trained more than <strong>1000 students</strong>, and over half of them have successfully secured
                placements in top companies.
                He has worked with reputed organizations such as <strong>CTS (Cognizant), GUVI, and HCL</strong>.
                Currently, he has started his own initiative called <strong>CodeRead</strong>.
            </p>
            <button class="btn" style="background-color: var(--secondary); color: white; padding: 12px 35px; border:none; border-radius:8px; cursor:pointer;"
                onclick="document.getElementById('enroll').scrollIntoView();">Start Your Journey</button>
        </div>
        <div class="hero-img">
            <!-- Mentor Image -->
            <img src="new/anandan .png"
                onerror="this.src='https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'"
                alt="Mr. Anandan Rajamanickam">
        </div>
    </div>

    <!-- Achievements / Stats -->
    <div class="stats">
        <div class="stat-box">
            <span class="stat-num">2000</span>
            <span class="stat-label">students studied</span>
        </div>
        <div class="stat-box">
            <span class="stat-num">500</span>
            <span class="stat-label">Projects completed</span>
        </div>
        <div class="stat-box">
            <span class="stat-num">15+</span>
            <span class="stat-label">Years Experience</span>
        </div>
    </div>

    <!-- GOOGLE REVIEWS (OWL CAROUSEL) -->
    <div class="section" style="background: #f9f9f9;">
        <div class="section-title">
            <h2>Google Reviews</h2>
        </div>

        <div class="owl-carousel owl-theme reviews-carousel">
            <!-- Review 1 -->
            <div class="review-card">
                <i class="fas fa-quote-right quote-icon"></i>
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                        class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <div class="review-text">
                    "I have completed my learning in Java programming. Initially, I didn’t have any prior knowledge of
                    coding or logical breakdown, but the academy introduced me to an excellent method called
                    <strong>Cook The Code (CTC)</strong>. This unique technique helps in breaking down complex logic
                    into simpler steps, making it easier to understand and implement."
                </div>
                <div class="user-info">
                    <div class="user-avatar">G</div>
                    <div><strong>God win</strong></div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="review-card">
                <i class="fas fa-quote-right quote-icon"></i>
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                        class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <div class="review-text">
                    "I'm really impressed with their <strong>CWC (Cook With Code)</strong> technique. It's all about
                    building logic. Many coding training institutes focus only on teaching coding concepts, but they are
                    too lenient when it comes to teaching logic building."
                </div>
                <div class="user-info">
                    <div class="user-avatar" style="background: var(--primary);">K</div>
                    <div><strong>kalidoss ramamoorthi</strong></div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="review-card">
                <i class="fas fa-quote-right quote-icon"></i>
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                        class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <div class="review-text">
                    "I joined this institute in June 2025 for a 5-month course, and it has been a great experience so
                    far! The environment is really positive, and all the mentors are friendly and polite. My mentor,
                    <strong>Sakthi bro</strong>, has been especially helpful."
                </div>
                <div class="user-info">
                    <div class="user-avatar">A</div>
                    <div><strong>Asim _Farhath_</strong></div>
                </div>
            </div>

            <!-- Review 4 -->
            <div class="review-card">
                <i class="fas fa-quote-right quote-icon"></i>
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                        class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <div class="review-text">
                    "I’m currently pursuing the Software Developer course at Coderead Academy, and it has been a great
                    learning experience. The trainers are very supportive and make complex topics easy to understand."
                </div>
                <div class="user-info">
                    <div class="user-avatar" style="background: var(--primary);">AD</div>
                    <div><strong>aravindh dhanush003</strong></div>
                </div>
            </div>
        </div>
    </div>

    <!-- College Training & Placements -->
    <div class="section">
        <div class="section-title">
            <h2>Our College Training</h2>
        </div>
        <!-- Static Images Grid -->
        <div class="gallery-grid">
            <div class="gallery-item"><img
                    src="new/class (1).jpg"
                    alt="Training"></div>
            <div class="gallery-item"><img
                    src="new/class-5.jpg"
                    alt="Training"></div>
            <div class="gallery-item"><img
                    src="new/class (2).jpg"
                    alt="Training"></div>
            <div class="gallery-item"><img
                    src="new/class (3).jpg"
                    alt="Training"></div>
        </div>

        <!-- PLACEMENTS (OWL CAROUSEL) -->
        <div class="section-title">
            <h2>Our Students Placed In</h2>
        </div>
        <div class="placement-wrapper">
            <div class="owl-carousel owl-theme logos-carousel">
                <div class="logo-item"><img src="new/c (1).jpg" alt="CTS"></div>
                <div class="logo-item"><img src="new/c (1).png" alt="CTS"></div>
                <div class="logo-item"><img src="new/c (2).png" alt="CTS"></div>
                <div class="logo-item"><img src="new/c (2).jpg" alt="CTS"></div>
                <div class="logo-item"><img src="new/c (4).jpg" alt="CTS"></div>
                <div class="logo-item"><img src="new/c (5).jpg" alt="CTS"></div>
                <div class="logo-item"><img src="new/c (6).jpg" alt="CTS"></div>
            </div>
        </div>
    </div>

    <!-- ==================================== -->
    <!-- IMPROVED ATTRACTIVE FORM SECTION     -->
    <!-- ==================================== -->
    <div class="section form-section" id="enroll">
        <div class="form-container">
            <h2 class="form-title">Register Now</h2>
            <p class="form-subtitle">Start your coding journey with us today!</p>
            <form>
                <div class="modern-input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" placeholder="Full Name" required>
                </div>
                <div class="modern-input-group">
                    <i class="fas fa-phone"></i>
                    <input type="tel" placeholder="Phone Number" required>
                </div>
                <div class="modern-input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" placeholder="Email Address" required>
                </div>
                <button class="submit-btn">Proceed to Pay <i class="fas fa-arrow-right" style="margin-left:8px;"></i></button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background: #1e1b4b; color: white; padding: 30px; text-align: center;">
        <p>&copy; 2026 CodeRead Academy. All Rights Reserved.</p>
    </footer>

    <!-- SCRIPTS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script>
        $(document).ready(function () {
            $(".reviews-carousel").owlCarousel({
                loop: true, margin: 20, nav: false, dots: true, autoplay: true, autoplayTimeout: 6000,
                responsive: { 0: { items: 1 }, 768: { items: 2 }, 1000: { items: 2 } }
            });

            $(".logos-carousel").owlCarousel({
                loop: true, margin: 10, nav: false, dots: false, autoplay: true, autoplayTimeout: 2000,
                autoplayHoverPause: true,
                responsive: { 0: { items: 2 }, 600: { items: 3 }, 1000: { items: 5 } }
            });
        });
    </script>

</body>
</html>