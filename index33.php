<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coderead Academy | Modern Tech Career Programs</title>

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

        /* Navigation */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 8%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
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
            padding: 140px 8% 120px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://www.transparenttextures.com/patterns/cubes.png');
            opacity: 0.1;
        }

        .hero h1 {
            font-size: clamp(36px, 6vw, 64px);
            margin-bottom: 24px;
            line-height: 1.1;
            position: relative;
        }

        .hero p {
            font-size: 20px;
            color: #94a3b8;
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
            background: rgba(255, 255, 255, 0.08);
            padding: 10px 22px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero ul li i {
            color: var(--primary-green);
        }

        /* Why R&D Section */
        .rd-section {
            padding: 100px 8%;
            background: var(--light-bg);
        }

        .rd-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 50px;
            border-radius: 30px;
            box-shadow: var(--shadow-lg);
        }

        .rd-container h2 {
            margin-bottom: 25px;
            color: var(--dark-bg);
            font-size: 32px;
        }

        .rd-container p {
            margin-bottom: 20px;
            color: var(--text-muted);
            font-size: 17px;
            line-height: 1.8;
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
            padding: 50px 40px;
            border-radius: 30px;
            border: 1px solid #eef2f6;
            position: relative;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
            text-align: center;
        }

        .course-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.08);
            border-color: var(--primary-green);
        }

        .course-card h3 {
            font-size: 28px;
            margin-bottom: 12px;
            color: var(--dark-bg);
        }

        .course-card .price {
            font-size: 36px;
            font-weight: 800;
            color: var(--primary-green);
            margin: 25px 0;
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
        .review-carousel .owl-item-card {
            background: #f8fafc;
            padding: 40px;
            border-radius: 25px;
            margin: 15px;
            border: 1px solid #e2e8f0;
            position: relative;
        }

        .review-carousel .owl-item-card::before {
            content: '\f10d';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 40px;
            color: rgba(0, 200, 83, 0.1);
        }

        .review-carousel h4 {
            color: var(--dark-bg);
            margin-bottom: 15px;
            font-size: 18px;
        }

        .review-carousel p {
            font-style: italic;
            color: var(--text-main);
            line-height: 1.7;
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
            color: var(--text-muted);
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
            max-height: 50px;
            object-fit: contain;
            opacity: 0.6;
            transition: 0.3s;
        }

        .placement-card:hover img {
            opacity: 1;
            transform: scale(1.05);
        }

        /* Footer */
        footer {
            background: #0a0f1c;
            color: #94a3b8;
            padding: 80px 8% 40px;
            text-align: center;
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
    </style>
</head>

<body>

    <nav>
        <div class="logo"><img src="new/logo.png" style="width:130px;" alt=""></div>
        <a href="#register" class="nav-btn">Apply Now</a>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Tech Career Programs</h1>
            <ul>
                <li><i class="fas fa-project-diagram"></i> Real time project vs normal project</li>
                <li><i class="fas fa-certificate"></i> Global certifications</li>
                <li><i class="fas fa-chart-line"></i> Benefits of career program</li>
            </ul>
            <br>
            <button class="hero-btn">Start Program</button>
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
        <div class="workshop-grid">
            <div class="workshop-img-container">
                <img src="new/class (1).jpg" alt="Workshop 1">
                <!-- <div class="workshop-overlay">Coding Bootcamps</div> -->
            </div>
            <div class="workshop-img-container">
                <img src="new/class (1).png" alt="Workshop 2">
                <div class="workshop-overlay">Logic Building Sessions</div>
            </div>
            <div class="workshop-img-container">
                <img src="new/class-5.jpg" alt="Workshop 3">
                <div class="workshop-overlay">Student Collaboration</div>
            </div>
            <!-- <div class="workshop-img-container">
                <img src="new/jagath.jpg" alt="Workshop 4">
                <div class="workshop-overlay">Expert Talks</div>
            </div> -->
        </div>
    </section>

    <!-- Courses -->
    <section class="section-padding">
        <h2 class="section-title">Career <span>Track Programs</span></h2>
        <div class="course-grid">
            <div class="course-card">
                <h3>Python Fullstack</h3>
                <p style="color: var(--text-muted)">5 Months Live Classes</p>
                <div class="price">₹45,000</div>
                <ul style="list-style: none; margin-bottom: 30px; text-align: left; font-size: 14px;">
                    <li><i class="fas fa-check text-success"></i> Django & Flask</li>
                    <li><i class="fas fa-check text-success"></i> Database Management</li>
                </ul>
                <a href="python.php" class="nav-btn">Enroll Now</a>
            </div>
            <div class="course-card">
                <h3>MERN Fullstack</h3>
                <p style="color: var(--text-muted)">5 Months Live Classes</p>
                <div class="price">₹45,000</div>
                <ul style="list-style: none; margin-bottom: 30px; text-align: left; font-size: 14px;">
                    <li><i class="fas fa-check text-success"></i> React & Node.js</li>
                    <li><i class="fas fa-check text-success"></i> Real-world Apps</li>
                </ul>
                <a href="mern.php" class="nav-btn">Enroll Now</a>
            </div>
            <div class="course-card">
                <h3>Java Fullstack</h3>
                <p style="color: var(--text-muted)">5 Months Live Classes</p>
                <div class="price">₹45,000</div>
                <ul style="list-style: none; margin-bottom: 30px; text-align: left; font-size: 14px;">
                    <li><i class="fas fa-check text-success"></i> Spring Boot & Microservices</li>
                    <li><i class="fas fa-check text-success"></i> Enterprise Architecture</li>
                </ul>
                <a href="java.php" class="nav-btn">Enroll Now</a>
            </div>
        </div>
    </section>

    <!-- Learning Videos -->
    <section class="section-padding" style="background: var(--light-bg);">
        <h2 class="section-title">Featured <span>Learning</span></h2>
        <div class="owl-carousel owl-theme video-carousel">
            <div class="video-card">
                <iframe src="https://www.youtube.com/embed/fa2plARWSLE"
                    title="🚀 OOPs Made Easy! Class, Object &amp; Method Explained Simply 💡 #OOPs #Programming #Learning | TAMIL"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

                <div class="video-info">
                    <h4>OOPs Made Easy</h4>
                    <p>Class, Method, and Objects explained simply.</p>
                </div>
            </div>
            <div class="video-card">
                <iframe src="https://www.youtube.com/embed/DZjYX81DqzY"
                    title="💡 How to Solve Programming Problems Using the CTC Technique in Tamil🚀 | Step-by-Step Guide"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                <div class="video-info">
                    <h4>CTC Technique</h4>
                    <p>Solving complex logic with Cook The Code.</p>
                </div>
            </div>
            <div class="video-card">
                <iframe src="https://www.youtube.com/embed/q__kLMuhlqQ"
                    title="LeetCode #344 Reverse String Explained Tamil | #leetcode344 #reverseString #codingTamil"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                <div class="video-info">
                    <h4>Leetcode Strategy</h4>
                    <p>Crack interviews with efficient coding.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Reviews Carousel -->
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title">Our <span>Reviews</span></h2>
            <div class="owl-carousel owl-theme review-carousel">
                <div class="owl-item-card">
                    <h4>Aravindh Dhanush</h4>
                    <p>I’m gaining valuable practical skills that will help me build a strong career in tech. The
                        trainers are very supportive.</p>
                </div>
                <div class="owl-item-card">
                    <h4>Asim Farhath</h4>
                    <p>My mentor, Sakthi bro, explains concepts clearly and supports me whenever I have doubts. Really
                        happy to be part of this institute!</p>
                </div>
                <div class="owl-item-card">
                    <h4>Godwin</h4>
                    <p>The CTC (Cook The Code) technique helps in breaking down complex logic into simpler steps. It's a
                        great booster to my GitHub profile.</p>
                </div>
                <div class="owl-item-card">
                    <h4>Kalidoss Ramamoorthi</h4>
                    <p>Impressed with the CWC technique. Many institutes ignore logic building, but here my ability is
                        improving day by day.</p>
                </div>
                <div class="owl-item-card">
                    <h4>Kayal Yazh</h4>
                    <p>Simple, well-structured, and student-friendly. Regular practice sessions help improve coding
                        skills and confidence.</p>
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

    <!-- Form -->
    <section class="section-padding" id="register">
        <div style="display: flex; justify-content: center;">
            <div
                style="background: var(--dark-bg); padding: 60px 40px; border-radius: 40px; width: 100%; max-width: 600px; color: white; box-shadow: 0 30px 60px rgba(0,0,0,0.2);">
                <h3 style="margin-bottom: 30px; text-align: center; font-size: 32px;">Talk to our Experts</h3>
                <form>
                    <input type="text" placeholder="Your Name">
                    <input type="email" placeholder="Email Address">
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
            <div class="placement-card"><img src="new/c (1).png" alt="Company 2"></div>
            <div class="placement-card"><img src="new/c (2).jpg" alt="Company 3"></div>
            <div class="placement-card"><img src="new/c (2).png" alt="Company 4"></div>
            <div class="placement-card"><img src="new/c (4).jpg" alt="Company 5"></div>
            <div class="placement-card"><img src="new/c (5).jpg" alt="Company 6"></div>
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
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
            <p style="margin-top: 40px; font-size: 14px; opacity: 0.6;">&copy; 2025 Coderead Academy. Made with ❤️ in
                IBSS</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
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
        });
    </script>
</body>

</html>