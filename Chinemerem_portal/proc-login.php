<?php

$username_email = $_POST['username'];
$password = $_POST['password'];


echo '<h1>Login Form Submission</h1>';
echo '<strong>Username or Email:</strong> ' . $username_email . '<br>';
echo '<strong>Password:</strong> ' . $password . '<br>';

?>