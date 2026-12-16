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


$conn = mysqli_connect('localhost', 'classwork','Aledoy101!', 'classwork');

if(!$conn)
    {
        echo 'Cannot connect to DB';
        exit;
        
    }

    $query = "insert into contact set fullname='$fullname', email='$email', phone='$phone', subject='$subject', message='$message'";
    
    $result = mysqli_query($conn, $query);

    if($result)
        {

        $to = 'luabikoye@yahoo.com';
        $subject = 'Contact Form Submission';

        $message = "Full Name: $fullname\nEmail: $email\nPhone: $phone\nSubject: $subject\nMessage: $message";

        $from = "From: noreply@aledoyportfolio.top";

        mail($to, $subject, $message, $from);

        include('thankyou.php');

        }
        else
            {
                echo 'Something went wrong';
                exit;
            }



?>