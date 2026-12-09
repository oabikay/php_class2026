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


echo '<h1>Registration Page Information</h1>';
echo '<strong>Firstname:</strong>' . $firstname . '<br>';
echo '<strong>Lastname:</strong>' . $lastname . '<br>';
echo '<strong>Email:</strong>' . $email . '<br>';
echo '<strong>Phone:</strong>' . $phone . '<br>';
echo '<strong>State:</strong>' . $state . '<br>';
echo '<strong>Gender:</strong>' . $gender . '<br>';
echo '<strong>Date of Birth:</strong>' . $dob . '<br>';
echo '<strong>Username:</strong>' . $username . '<br>';
echo '<strong>Password:</strong>' . $password . '<br>';
echo '<strong>Confirm password:</strong>' . $confirm_password . '<br>';

?>