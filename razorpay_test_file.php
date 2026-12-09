<?php
require 'razorpay_config.php'; // $api, $conn

    $razorpay_order_id = "order_SDw79VIHOoFWM6";

    // 2️⃣ Fetch payments from Razorpay
    $payments = $api->order->fetch($razorpay_order_id)->payments();

    foreach ($payments['items'] as $payment) {

        // ✅ SUCCESS
        if ($payment['status'] === 'captured') {

            $razorpay_payment_id = $payment['id'];
            $name    = $payment['notes']['name'] ?? '';
            $email   = $payment['email'] ?? '';
            $contact = $payment['contact'] ?? '';
            $amount  = $payment['amount'];
            $status  = $payment['status'];
            $signature = $payment['razorpay_signature'] ?? '';
            $created_dttm = date("Y-m-d H:i:s");

            $pay_amount = $amount / 100;

            $check = $conn->query("SELECT id FROM register_form_payment WHERE razorpay_payment_id = '$razorpay_payment_id'");
            if ($check->num_rows > 0) {
                // Already stored
                echo "<script>alert('✅ Payment Already Recorded'); window.location.href='training.php';</script>";
                exit;
            }

            // 4️⃣ Save to DB
            $sql_ins = "INSERT INTO register_form_payment (name, mobile_no, email_id, amount, status, created_date_time, razorpay_order_id,  razorpay_payment_id, razorpay_signature) VALUES ('".formatText($name)."', '".formatText($contact)."', '".formatText($email)."','$pay_amount',
            '$status', '$created_dttm','$razorpay_order_id','$razorpay_payment_id','$signature')";
            $conn->query($sql_ins);

            break;
        }

        
    }

echo "CRON completed";
