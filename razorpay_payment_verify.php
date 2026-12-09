<?php
require 'razorpay_config.php'; // $api, $conn

$allowed_pages = [
    'index.php',
    'python.php',
    'mern.php',
    'java.php',
    'ai-engineering.php',
    'forward-deployed-engineering.php',
    'Masterclass.php',
];

$raw_return = basename(trim($_GET['return_url'] ?? 'index.php'));
$return_url = in_array($raw_return, $allowed_pages, true) ? $raw_return : 'index.php';

file_put_contents(
    'razorpay_redirect_log.txt',
    print_r($_POST, true),
    FILE_APPEND
);

$razorpay_order_id = $_POST['razorpay_order_id'] ?? $_GET['order_id'] ?? null;

if (!$razorpay_order_id) {
    echo "<script>alert('Payment Failed: Order ID missing'); window.location.href=" . json_encode($return_url) . ";</script>";
    exit;
}

// 1. Fetch payments using ORDER ID
$payments = $api->order->fetch($razorpay_order_id)->payments();

$successPayment = null;

foreach ($payments['items'] as $payment) {
    if ($payment['status'] === 'captured') {
        $successPayment = $payment;
        break;
    }
}

if (!$successPayment) {
    echo "<script>alert('Payment Failed or Pending'); window.location.href=" . json_encode($return_url) . ";</script>";
    exit;
}

$course_name = $successPayment['notes']['course'] ?? 'Course Enrollment';
$note_return = basename(trim($successPayment['notes']['return_url'] ?? ''));
if (in_array($note_return, $allowed_pages, true)) {
    $return_url = $note_return;
}

// 2. Avoid duplicate entry
$razorpay_payment_id = $successPayment['id'];
$pay_amount = $successPayment['amount'] / 100;

$check = $conn->query("SELECT id FROM register_form_payment WHERE razorpay_payment_id = '" . $conn->real_escape_string($razorpay_payment_id) . "'");
if ($check && $check->num_rows > 0) {
    $success_url = 'payment_success.php?payment_id=' . urlencode($razorpay_payment_id) . '&amount=' . urlencode($pay_amount) . '&course=' . urlencode($course_name);
    echo "<script>window.location.href=" . json_encode($success_url) . ";</script>";
    exit;
}

// 3. Extract payment data
$name    = $successPayment['notes']['name'] ?? '';
$email   = $successPayment['email'] ?? ($successPayment['notes']['email'] ?? '');
$contact = $successPayment['contact'] ?? ($successPayment['notes']['mobile'] ?? '');
$status  = $successPayment['status'];
$signature = $_POST['razorpay_signature'] ?? '';
$created_dttm = date("Y-m-d H:i:s");

// 4. Save to DB
$sql_ins = "INSERT INTO register_form_payment (name, mobile_no, email_id, amount, status, created_date_time, razorpay_order_id, razorpay_payment_id, razorpay_signature) VALUES ('" . formatText($name) . "', '" . formatText($contact) . "', '" . formatText($email) . "', '$pay_amount', '$status', '$created_dttm', '" . formatText($razorpay_order_id) . "', '" . formatText($razorpay_payment_id) . "', '" . formatText($signature) . "')";
$conn->query($sql_ins);

// 5. Success redirect
$success_url = 'payment_success.php?payment_id=' . urlencode($razorpay_payment_id) . '&amount=' . urlencode($pay_amount) . '&course=' . urlencode($course_name);
echo "<script>window.location.href=" . json_encode($success_url) . ";</script>";
?>
