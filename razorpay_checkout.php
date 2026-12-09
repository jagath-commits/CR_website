<?php
require 'razorpay_config.php';

$allowed_pages = [
    'index.php',
    'python.php',
    'mern.php',
    'java.php',
    'ai-engineering.php',
    'forward-deployed-engineering.php',
    'Masterclass.php',
];

$raw_return = basename(trim($_REQUEST['return_url'] ?? 'index.php'));
$return_url = in_array($raw_return, $allowed_pages, true) ? $raw_return : 'index.php';

$reg_name = trim($_REQUEST['reg_name'] ?? '');
$reg_mno = trim($_REQUEST['reg_mno'] ?? '');
$reg_email = trim($_REQUEST['reg_email'] ?? '');
$pay_amt = floatval($_REQUEST['pay_amt'] ?? 0);
$course_name = trim($_REQUEST['course_name'] ?? '');
if ($course_name === '') {
    $course_name = ($pay_amt == 49) ? 'Live Masterclass Registration' : 'Course Enrollment';
}

if ($reg_name === '' || $reg_mno === '' || $reg_email === '' || $pay_amt <= 0) {
    echo "<script>alert('Please fill in all required enrollment details.'); window.location.href=" . json_encode($return_url) . ";</script>";
    exit;
}

$raz_pay_amt = (int) round($pay_amt * 100); // Amount in paise

$current_dt = date("dmY_his");
$random_no = rand(1, 99);
$receipt_id = $current_dt . $random_no;

$orderData = [
    'receipt'         => 'order_' . $receipt_id,
    'amount'          => $raz_pay_amt,
    'currency'        => 'INR',
    'notes' => [
        'name'       => $reg_name,
        'email'      => $reg_email,
        'mobile'     => $reg_mno,
        'course'     => $course_name,
        'return_url' => $return_url,
    ],
    'payment_capture' => 1
];

$order = $api->order->create($orderData);
$orderId = $order['id'];

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'coderead.in';
$dir = rtrim(str_replace('\\', '/', dirname($_SERVER['PHP_SELF'])), '/');
$callback_url = $scheme . '://' . $host . $dir . '/razorpay_payment_verify.php?return_url=' . urlencode($return_url);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .checkout-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 32px;
            max-width: 440px;
            width: 100%;
            text-align: center;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
        }
        .checkout-box h2 {
            margin: 0 0 8px;
            font-size: 20px;
        }
        .checkout-box p {
            color: #475569;
            font-size: 14px;
            margin: 6px 0;
        }
        .amount-badge {
            font-size: 28px;
            font-weight: 800;
            color: #45a83f;
            margin: 16px 0;
        }
        .pay-btn {
            background: #45a83f;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 13px 28px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            margin-top: 12px;
        }
        .back-link {
            display: inline-block;
            margin-top: 14px;
            color: #64748b;
            font-size: 13px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="checkout-box">
    <h2>CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED</h2>
    <p><?php echo htmlspecialchars($course_name, ENT_QUOTES, 'UTF-8'); ?></p>
    <div class="amount-badge">&#8377;<?php echo number_format($pay_amt); ?></div>
    <p>Opening secure Razorpay checkout...</p>
    <button id="payBtn" class="pay-btn" type="button">Proceed to Pay</button>
    <a href="<?php echo htmlspecialchars($return_url, ENT_QUOTES, 'UTF-8'); ?>" class="back-link">Cancel &amp; Go Back</a>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    "key": <?php echo json_encode($keyId); ?>,
    "amount": <?php echo json_encode((string)$raz_pay_amt); ?>,
    "currency": "INR",
    "name": "CODEREAD SOFTWARE TRAINING ACADEMY PRIVATE LIMITED",
    "description": <?php echo json_encode($course_name); ?>,
    "order_id": <?php echo json_encode($orderId); ?>,
    "prefill": {
        "name": <?php echo json_encode($reg_name); ?>,
        "email": <?php echo json_encode($reg_email); ?>,
        "contact": <?php echo json_encode($reg_mno); ?>
    },
    "callback_url": <?php echo json_encode($callback_url); ?>,
    "redirect": true,
    "modal": {
        "ondismiss": function () {
            window.location.href = <?php echo json_encode($return_url); ?>;
        }
    },
    "theme": {
        "color": "#45a83f"
    }
};

var rzp1 = new Razorpay(options);

document.getElementById('payBtn').onclick = function (e) {
    e.preventDefault();
    rzp1.open();
};

window.onload = function () {
    rzp1.open();
};
</script>

</body>
</html>
