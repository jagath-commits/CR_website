<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <meta http-equiv="refresh" content="7;url=https://coderead.in/training.php" /> -->
    <title>Registration Confirmed - Roadmap For your 1st IT Job</title>

    <!-- Icons Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }



        /* Card Container */

        .card {

            background: white;

            width: 100%;

            max-width: 500px;

            padding: 40px;

            border-radius: 15px;

            box-shadow: 0 10px 25px rgba(39, 34, 98, 0.15);

            text-align: center;

            border-top: 8px solid #272262; /* Primary Color */

        }



        /* Success Icon */

        .success-icon {

            font-size: 60px;

            color: #3a8e45; /* Green Color */

            margin-bottom: 20px;

        }



        /* Headings */

        h1 {

            color: #272262; /* Primary Color */

            font-size: 26px;

            margin-bottom: 10px;

            font-weight: 700;

        }



        .subtitle {

            color: #555;

            font-size: 16px;

            margin-bottom: 30px;

            line-height: 1.5;

        }



        /* Event Details Box */

        .details-box {

            background-color: #f0f4f8;

            border-radius: 10px;

            padding: 20px;

            margin-bottom: 25px;

            text-align: left;

            border-left: 5px solid #3a8e45; /* Green Accent */

        }



        .detail-item {

            display: flex;

            align-items: center;

            margin-bottom: 12px;

            font-size: 15px;

            color: #333;

        }



        .detail-item:last-child {

            margin-bottom: 0;

        }



        .detail-item i {

            color: #272262; /* Icon Color */

            width: 30px;

            font-size: 18px;

        }



        .detail-item strong {

            margin-right: 5px;

            color: #272262;

        }



        /* Info Text */

        .info-text {

            font-size: 14px;

            color: #666;

            margin-bottom: 25px;

            font-style: italic;

        }



        /* WhatsApp Button */
        .whatsapp-btn {
            display: block;
            background-color: #3a8e45; /* Green Color */
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(58, 142, 69, 0.3);
        }

        .whatsapp-btn:hover {
            background-color: #2e7036;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(58, 142, 69, 0.4);
        }

        .whatsapp-btn small {
            display: block;
            font-weight: normal;
            font-size: 12px;
            margin-top: 5px;
            opacity: 0.9;
        }

        /* WhatsApp Button */
        .home-btn {
            display: block;
            width: 50%;
            background-color: #eaeaea; /* Green Color */
            color: #272262;
            text-decoration: none;
            padding: 15px 20px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgb(150 150 150 / 30%);
        }

        .home-btn:hover {
            background-color: #272262;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgb(39 34 98);
            color: white;
        }

        .homediv{
            margin-bottom: 5%;
            display: flex;
            justify-content: center;
        }

        /* Responsive Design */

        @media (max-width: 480px) {

            .card {

                padding: 25px;

            }

            h1 {

                font-size: 22px;

            }

        }

    </style>
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-KR3CRFPJ');</script>
<!-- End Google Tag Manager -->

</head>

<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KR3CRFPJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->


    <div class="card">

        <!-- Success Icon -->

        <div class="success-icon">

            <i class="fa-regular fa-circle-check"></i>

        </div>



        <?php
        $paid_amount = isset($_GET['amount']) ? floatval($_GET['amount']) : 49;
        $course_name = isset($_GET['course']) ? trim($_GET['course']) : '';
        $payment_id = isset($_GET['payment_id']) ? trim($_GET['payment_id']) : '';
        $is_masterclass = ($paid_amount <= 49 && ($course_name === '' || stripos($course_name, 'Masterclass') !== false));
        ?>

        <!-- Main Content -->

        <h1>Thank You for Registering!</h1>

        <?php if ($is_masterclass): ?>
        <p class="subtitle">Your seat for the <strong>“Roadmap For your 1st IT Job – Live Masterclass”</strong> is successfully confirmed.</p>
        <?php else: ?>
        <p class="subtitle">Your enrollment for <strong><?php echo htmlspecialchars($course_name ?: 'Career Track Program', ENT_QUOTES, 'UTF-8'); ?></strong> is successfully confirmed.</p>
        <?php endif; ?>



        <!-- Details Section -->

        <div class="details-box">

            <?php if ($is_masterclass): ?>
            <div class="detail-item">

                <i class="fa-regular fa-calendar-days"></i>

                <span><strong>Date:</strong> 22nd Feb Sunday</span>

            </div>

            <div class="detail-item">

                <i class="fa-regular fa-clock"></i>

                <span><strong>Time:</strong> 11:30 AM (90 Mins)</span>

            </div>
            <?php else: ?>
            <div class="detail-item">

                <i class="fa-solid fa-graduation-cap"></i>

                <span><strong>Program:</strong> <?php echo htmlspecialchars($course_name ?: 'Career Track Program', ENT_QUOTES, 'UTF-8'); ?></span>

            </div>
            <?php if ($payment_id !== ''): ?>
            <div class="detail-item">

                <i class="fa-solid fa-receipt"></i>

                <span><strong>Payment ID:</strong> <?php echo htmlspecialchars($payment_id, ENT_QUOTES, 'UTF-8'); ?></span>

            </div>
            <?php endif; ?>
            <?php endif; ?>

            <div class="detail-item">

                <i class="fa-solid fa-video"></i>

                <span><strong>Mode:</strong> Live Online - Zoom</span>

            </div>

            <div class="detail-item">

                <i class="fa-solid fa-indian-rupee-sign"></i>

                <span><strong>Amount Paid:</strong> ₹<?php echo number_format($paid_amount); ?></span>

            </div>

        </div>



        <!-- Joining Info -->

        <p class="info-text" style="color:red;">

            <b>

            🔗 Onboarding details and class schedule will be sent to your registered WhatsApp number &amp; email.</b>

        </p>


        <!-- HOME BUTTOM -->
        <div class="homediv">
            <a href="index.php" class="home-btn">
                <i class="fa fa-home"></i> Home
            </a>
        </div>

        <p style="font-size: 12px; color: #64748b; margin-top: 14px;">
            CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED &bull; mohamedyaseen@coderead.in &bull; +91 8220177221
        </p>

        <!-- CTA Button -->
        <a href="https://chat.whatsapp.com/GAB7KO13I0bEBlYIG3QwYX?mode=gi_t" class="whatsapp-btn" target="_blank">

            <i class="fa-brands fa-whatsapp"></i> Join Our WhatsApp Group

            <small>(Important updates + class reminders)</small>

        </a>

    </div>



</body>

</html>