<?php
include("conn.php");

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$education = $_POST['education'];
$profile = $_POST['profile'];
$graduation = $_POST['graduation'];

$sql="INSERT INTO `syllabus_career_form`(`name`, `mobile_no`, `email`, `education`, `profile`, `graduation`) VALUES ('$name','$phone','$email','$education','$profile','$graduation')";

if($conn->query($sql)){
    echo "success";
}else{
    echo "error";
}

?>