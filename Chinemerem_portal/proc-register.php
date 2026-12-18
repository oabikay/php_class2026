<?php

include('connect.php');

$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$state = $_POST['state'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$username = $_POST['username'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];


// echo '<h1>Registration Page Information</h1>';
// echo '<strong>Firstname:</strong>' . $firstname . '<br>';
// echo '<strong>Lastname:</strong>' . $lastname . '<br>';
// echo '<strong>Email:</strong>' . $email . '<br>';
// echo '<strong>Phone:</strong>' . $phone . '<br>';
// echo '<strong>State:</strong>' . $state . '<br>';
// echo '<strong>Gender:</strong>' . $gender . '<br>';
// echo '<strong>Date of Birth:</strong>' . $dob . '<br>';
// echo '<strong>Username:</strong>' . $username . '<br>';
// echo '<strong>Password:</strong>' . $password . '<br>';
// echo '<strong>Confirm password:</strong>' . $confirm_password . '<br>';

if(!$firstname || !$lastname || !$email || !$phone || !$state || !$gender || !$dob || !$username || !$password || !$confirm_password)
    {
        $error = 'Please complete all required fields.';
        include('register.php');
        exit;
}

if($email && !filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $error = 'Please enter a valid email address.';
        include('register.php');
        exit;
}

if(strlen($password < 8))
    {
        $error = 'Password must have at least 8 characters.';
        include('register.php');
        exit;
    }

if($password !== $confirm_password)
    {
        $error = 'Password does not match.';
        include('register.php');
        exit;
    }

if(!preg_match('/^0[0-9]{10}$/', $phone))
    {
        $error = 'Number must be 11 characters';
        include('register.php');
        exit;
    }

$query = "select id from chinemerem where email = ? limit 1";
$result = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($result, "s", $email);
mysqli_stmt_execute($result);
$check_result = mysqli_stmt_get_result($result);

if(mysqli_num_rows($check_result) > 0)
    {
        $error = 'Email already exists. Input another';
        include('register.php');
        exit;
    }

$query2 = "select id from chinemerem where phone = ? limit 1";
$result2 = mysqli_prepare($conn, $query2);
mysqli_stmt_bind_param($result2, "s", $phone);
mysqli_stmt_execute($result2);
$check_result2 = mysqli_stmt_get_result($result2);

if(mysqli_num_rows($check_result2) > 0)
    {
        $error = 'Phone number already exists. Input another';
        include('register.php');
        exit;
    }

$query3 = "select id from chinemerem where username = ? limit 1";
$result3 = mysqli_prepare($conn, $query3);
mysqli_stmt_bind_param($result3, "s", $username);
mysqli_stmt_execute($result3);
$check_result3 = mysqli_stmt_get_result($result3);

if(mysqli_num_rows($check_result3) > 0)
    {
        $error = 'Username already exists. Input another';
        include('register.php');
        exit;
    }

$dob_timestamp = strtotime($dob);

$eighteen_years_ago = strtotime('-18 years');

if($dob_timestamp > $eighteen_years_ago)
    {
        $error = 'You must be at least 18 years old to register.';
        include('register.php');
        exit;
    }

$insert_query = "insert into chinemerem set firstname='$firstname', lastname='$lastname', email = '$email', phone = '$phone', state = '$state', gender = '$gender', dob = '$dob', username = '$username', password = '$password'";
$result = mysqli_query($conn, $insert_query);

if($result)
    {
        $to = 'schinemerem173@gmail.com';

        $subject = 'Account registration details';

        $message = "First Name: $firstname\nLast Name: $lastname\nEmail: $email\nPhone: $phone\nState: $state\nGender: $gender\nDate Of Birth: $dob\nUsername: $username\nPassword: $password\nConfirm Password: $confirm_password";

        $from = "From: noreply@aledoyportfolio.top";

        mail($to, $subject, $message, $from);

        include('thankyoumsg.php');
    }

    else
        {
            echo 'Something went wrong';
            exit;
        }



?>
