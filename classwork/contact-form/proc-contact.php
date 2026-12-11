<?php

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];
$message = $_POST['message'];

if(!$fullname || !$email || !$phone)
    {
        $error = 'Name, email, and phone are required fields.';
        include('index.php');
        exit;
}

if($email && !filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $error = 'Please enter a valid email address.';
        include('index.php');
        exit;
}


$to = 'luabikoye@yahoo.com';
$subject = 'Contact Form Submission';

$message = "Full Name: $fullname\nEmail: $email\nPhone: $phone\nSubject: $subject\nMessage: $message";

$from = "From: noreply@aledoyportfolio.top";

mail($to, $subject, $message, $from);

include('thankyou.php');

?>