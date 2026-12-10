<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $qualification = htmlspecialchars($_POST['qualification']);
    $language = htmlspecialchars($_POST['language']);
    $interest = htmlspecialchars($_POST['interest']);

    // Email setup
    $to = "mohamedyaseen@coderead.in";
    $subject = "New Form Submission from $name";
    $message = "
    <h3>New Signup Form Submission</h3>
    <p><strong>Name:</strong> $name</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Phone:</strong> $phone</p>
    <p><strong>Qualification:</strong> $qualification</p>
    <p><strong>Language:</strong> $language</p>
    <p><strong>Interest:</strong> $interest</p>
    ";
    $headers = "From: Coderead Academy <info@coderead.in>\r\n";
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $headers .= "Reply-To: $email\r\n";
    }
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    // Send mail and show message
    if (mail($to, $subject, $message, $headers, "-finfo@coderead.in")) {
        echo "<div style='text-align:center; padding:50px; font-size:18px; color:green;'>
                ✅ Your message has been sent successfully!
                <br><a href='Ads.php' style='color:#007bff;'>Go Back</a>
              </div>";
    } else {
        echo "<div style='text-align:center; padding:50px; font-size:18px; color:red;'>
                ❌ Oops! Something went wrong. Please try again.
                <br><a href='Ads.php' style='color:#007bff;'>Go Back</a>
              </div>";
    }
} else {
    echo "<div style='text-align:center; padding:50px; font-size:18px; color:red;'>
            Invalid Request!
          </div>";
}
?>
