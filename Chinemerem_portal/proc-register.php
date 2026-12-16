<?php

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

if(!$firstname || !$lastname || !$email || !$phone)
    {
        $error = 'Name, email, and phone are required fields.';
        include('register.php');
        exit;
}

if($email && !filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $error = 'Please enter a valid email address.';
        include('register.php');
        exit;
}

$conn = mysqli_connect('localhost', 'chinemerem', 'Ogbonna&Chinemerem', 'chinemerem');

if(!$conn)
    {
        echo 'Cannot connect to database';
        exit;
    }

$query = "insert into chinemerem set firstname='$firstname', lastname='$lastname', email = '$email', phone = '$phone', state = '$state', gender = '$gender', dob = '$dob', username = '$username', password = '$password'";

$result = mysqli_query($conn, $query);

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