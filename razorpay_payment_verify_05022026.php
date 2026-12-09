<?php
require 'razorpay_config.php';

use Razorpay\Api\Errors\SignatureVerificationError;

$success = true;

$razorpay_payment_id = $_POST['razorpay_payment_id'] ?? null;
$razorpay_order_id   = $_POST['razorpay_order_id'] ?? null;
$razorpay_signature  = $_POST['razorpay_signature'] ?? null;

try {
    $attributes = [
        'razorpay_order_id'   => $razorpay_order_id,
        'razorpay_payment_id' => $razorpay_payment_id,
        'razorpay_signature'  => $razorpay_signature
    ];

    $api->utility->verifyPaymentSignature($attributes);

} catch (SignatureVerificationError $e) {
    $success = false;
}

if ($success) {

    // Fetch payment details
    $payment = $api->payment->fetch($razorpay_payment_id);

    $amount   = $payment['amount'];
    $currency = $payment['currency'];
    $status   = $payment['status']; // captured / failed
    $name    = $payment['name'];
    $email    = $payment['email'];
    $contact  = $payment['contact'];

    $created_dttm = date("Y-m-d h:i:s A");

    $sql_ins = "INSERT INTO `register_form_payment`(`name`, `mobile_no`, `email_id`, `amount`, `status`, `created_date_time`, `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature`) VALUES ('".formatText($name)."','".formatText($contact)."','".formatText($email)."','$amount','$status','$created_dttm','$razorpay_order_id', '$razorpay_payment_id', '$razorpay_signature')";

    $conn->query($sql_ins);

    echo "✅ Payment Successful";
    echo"<script>alert('✅ Payment Successful..!'); window.location.href='traing.php'; </script>";

} else {
    echo"<script>alert('❌ Payment Failed. Try Again.!'); window.location.href='traing.php'; </script>";
}


?>