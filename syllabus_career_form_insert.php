<?php
include("conn.php");

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$education = trim($_POST['education'] ?? '');
$profile = trim($_POST['profile'] ?? '');
$graduation = trim($_POST['graduation'] ?? '');

$stmt = $conn->prepare("INSERT INTO `syllabus_career_form`(`name`, `mobile_no`, `email`, `education`, `profile`, `graduation`) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $name, $phone, $email, $education, $profile, $graduation);

if ($stmt->execute()) {
    $to = "mohamedyaseen@coderead.in";
    $subject = "New Career Lead: " . $name;
    $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $safePhone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
    $safeEdu = htmlspecialchars($education, ENT_QUOTES, 'UTF-8');
    $safeProf = htmlspecialchars($profile, ENT_QUOTES, 'UTF-8');
    $safeGrad = htmlspecialchars($graduation, ENT_QUOTES, 'UTF-8');

    $body = "<h3>New Career / Syllabus Form Submission</h3>"
          . "<p><strong>Name:</strong> {$safeName}</p>"
          . "<p><strong>Email:</strong> {$safeEmail}</p>"
          . "<p><strong>Phone:</strong> {$safePhone}</p>"
          . "<p><strong>Education:</strong> {$safeEdu}</p>"
          . "<p><strong>Profile:</strong> {$safeProf}</p>"
          . "<p><strong>Graduation Year:</strong> {$safeGrad}</p>";

    $headers = "From: Coderead Academy <info@coderead.in>\r\n";
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $headers .= "Reply-To: {$email}\r\n";
    }
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    if (!@mail($to, $subject, $body, $headers, "-finfo@coderead.in")) {
        error_log("Career form email failed to send to {$to}");
    }
    echo "success";
} else {
    echo "error";
}

$stmt->close();
?>
