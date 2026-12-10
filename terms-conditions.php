<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions | Coderead Academy</title>
    <link rel="icon" href="logo.jpeg" type="image/x-icon" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-green: #00c853;
            --primary-hover: #00a445;
            --dark-bg: #0f172a;
            --light-bg: #f8fafc;
            --white: #ffffff;
            --text-main: #0f172a;
            --text-muted: #0f172a;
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
            line-height: 1.6;
        }

        /* Modern Navigation Styling */
        nav {
            background: #eaeaeafc;
            backdrop-filter: blur(15px);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 15px 0;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            /* max-width: 900px; */
            margin: 0 auto;
            padding: 0 20px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
            align-items: center;
        }

        nav ul li {
            padding-left: 0; /* Remove padding for nav items */
            margin-bottom: 0;
        }

        nav ul li::before {
            content: '\f058'; /* Add check icon to nav items too */
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-right: 8px;
            color: var(--primary-green);
            position: static; /* Override absolute positioning */
        }

        .d-flex { display: flex; }
        .g5 { gap: 30px; }

        nav ul li a {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 600;
            font-size: 15px;
            transition: 0.3s;
        }

        nav ul li a:hover {
            color: var(--primary-green);
        }

        .nav-btn {
            background: var(--primary-green);
            color: white;
            padding: 12px 28px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            transition: var(--transition);
        }

        .nav-btn:hover {
            background: var(--primary-hover);
            transform: translateY(-3px);
        }

        /* Content Section */
        .content-section {
            padding: 80px 8%;
            background-color: #f8fafc;
            min-height: 60vh;
        }

        .content-container {
            max-width: 900px;
            margin: 0 auto;
            background: var(--white);
            padding: 50px;
            border-radius: 30px;
            box-shadow: var(--shadow-lg);
        }

        h1 { color: var(--dark-bg); margin-bottom: 30px; font-size: 36px; font-weight: 800; }
        h2 { color: var(--primary-green); margin-top: 30px; margin-bottom: 15px; font-size: 22px; font-weight: 700; }
        p { margin-bottom: 20px; color: var(--text-muted); }
        ul { margin-bottom: 0px; list-style: none; }
        li { margin-bottom: 12px; position: relative; padding-left: 25px; color: var(--text-muted); }
        li::before {
            content: '\f058';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: var(--primary-green);
        }

        /* Footer */
        footer {
            background: #0a0f1c;
            color: #ffffff;
            padding: 20px 8% 30px;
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

        .footer_links {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }

        .footer_links li {
            display: inline-block;
            margin: 0 15px;
            padding-left: 0;
        }

        .footer_links li::before { content: none; }

        .footer_links a {
            color: white;
            text-decoration: none;
            opacity: 0.8;
            transition: 0.3s;
        }

        .footer_links a:hover { opacity: 1; color: var(--primary-green); }

        @media (max-width: 768px) {
            nav ul { display: none; }
            .content-container { padding: 30px; }
            .content-section { padding: 40px 5%; }
        }
    </style>
</head>

<body>

    <nav>
        <div class="nav-container">
            <div class="logo">
                <a href="index.php">
                    <img src="logo.jpeg" style="width:130px; display: block;" alt="Coderead Logo">
                </a>
            </div>

            <div class="d-flex ulist g5">
                <ul>
                    <li><a href="index.php#home">Home</a></li>
                    <li><a href="index.php#about">About</a></li>
                    <li><a href="index.php#courses">Courses</a></li>
                    <li><a href="index.php#register">Contact</a></li>
                </ul>

                <div class="nav-right">
                    <a href="index.php#register" class="nav-btn">Apply Now</a>
                </div>
            </div>
        </div>
    </nav>

    <section class="content-section">
        <div class="content-container">
            <h1>Terms &amp; Conditions</h1>
            <p>These Terms &amp; Conditions govern your enrollment, access, and use of training programs and payment services offered by <strong>CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED</strong> ("Coderead Academy", "we", "our", or "the Academy").</p>
            
            <h2>1. Admission:</h2>
            <ul>
                <li>Students must provide accurate and complete information during enrollment.</li>
                <li>Admission may be cancelled if any false information is found.</li>
            </ul>

            <h2>2. Fees Payment:</h2>
            <ul>
                <li>Course fees must be paid on or before the specified due date.</li>
                <li>If fees are not paid on time, classes will be temporarily suspended until payment is completed.</li>
            </ul>

            <h2>3. Refund Policy:</h2>
            <ul>
                <li>Refund is applicable only if requested within 3 days of course enrollment.</li>
                <li>No refund will be provided after 3 days under any circumstances.</li>
                <li>Refunds will be processed after deducting GST and payment gateway (Razorpay) charges.</li>
            </ul>

            <h2>4. Attendance & Leave:</h2>
            <ul>
                <li>Students are expected to attend classes regularly.</li>
                <li>Topics covered during leave/absence will be missed.</li>
                <li>The academy is not obligated to reteach missed classes individually.</li>
                <li>Course duration will not be extended due to absences.</li>
            </ul>

            <h2>5. Class Timings:</h2>
            <ul>
                <li>Students must be punctual for all classes.</li>
                <li>Late entry may not be permitted.</li>
            </ul>

            <h2>6. Discipline:</h2>
            <ul>
                <li>Students must maintain proper discipline within the academy premises.</li>
                <li>The academy reserves the right to take action against any misconduct.</li>
            </ul>

            <h2>7. Certification:</h2>
            <ul>
                <li>Certificates will be issued only after successful completion of the course and meeting all requirements.</li>
            </ul>

            <h2>8. Liability:</h2>
            <ul>
                <li>The academy is not responsible for any loss or damage to personal belongings.</li>
            </ul>

            <h2>9. Changes to Terms:</h2>
            <ul>
                <li>The academy reserves the right to modify these terms and conditions at any time without prior notice.</li>
            </ul>

            <h2>10. Governing Law &amp; Jurisdiction:</h2>
            <ul>
                <li>These Terms &amp; Conditions and any separate agreements whereby we provide educational services or accept payments shall be governed by and construed in accordance with the laws of India.</li>
                <li>Any disputes, claims, or legal proceedings arising out of or in connection with these Terms &amp; Conditions, course enrollments, or payment transactions shall be subject to the exclusive jurisdiction of the competent courts in Kumbakonam, Thanjavur District, Tamil Nadu, India.</li>
            </ul>

            <h2>11. Legal Entity &amp; Contact Information:</h2>
            <ul>
                <li><strong>Legal Name:</strong> CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED</li>
                <li><strong>Registered Address:</strong> T.S.NO: 1313 /A2, 9C/6-1 BARATHI NAGAR, Kumbakonam, Kumbakonam, Thanjavur- 612001, Tamil Nadu</li>
                <li><strong>Email:</strong> <a href="mailto:mohamedyaseen@coderead.in">mohamedyaseen@coderead.in</a></li>
                <li><strong>Contact Number:</strong> <a href="tel:+918220177221">+91 8220177221</a></li>
            </ul>
        </div>
    </section>

    <footer>
        <div class="container">
            <h2>Start Your Success Story Today</h2>
            <p>From Learning Material to Creating Material.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="https://www.youtube.com/@codereadacademy"><i class="fab fa-youtube"></i></a>
                <a href="https://www.facebook.com/share/1FFE6enYLD/?mibextid=qi2Omg"><i class="fab fa-facebook"></i></a>
                <a href="https://www.instagram.com/coderead.academy/?igsh=MXQ4c2xhNmVnaGI1ZQ%3D%3D#"><i class="fab fa-instagram"></i></a>
            </div>
            
            <ul class="footer_links">
                <li><a href="terms-conditions.php">Terms &amp; Conditions</a></li>
                <li><a href="privacy-policy.php">Privacy Policy</a></li>
            </ul>
            <p style="margin-top: 20px; font-size: 13px; color: #cbd5e1;">
                <strong>CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED</strong><br>
                T.S.NO: 1313 /A2, 9C/6-1 BARATHI NAGAR, Kumbakonam, Kumbakonam, Thanjavur- 612001, Tamil Nadu<br>
                Email: <a href="mailto:mohamedyaseen@coderead.in" style="color: #00c853; text-decoration: none;">mohamedyaseen@coderead.in</a> |
                Phone: <a href="tel:+918220177221" style="color: #00c853; text-decoration: none;">+91 8220177221</a>
            </p>
            <p style="margin-top: 20px; font-size: 14px; opacity: 0.6;">&copy; 2026 CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>