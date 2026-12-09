<?php

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];
$message = $_POST['message'];


echo '<h1>Contact Form Submission</h1>';
echo '<strong>Full Name:</strong> ' . $fullname . '<br>';
echo '<strong>Email:</strong> ' . $email . '<br>';
echo '<strong>Phone:</strong> ' . $phone . '<br>';
echo '<strong>Subject:</strong> ' . $subject . '<br>';
echo '<strong>Message:</strong> ' . $message . '<br>';


?>