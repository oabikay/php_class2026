
<?php
$firstname= $_POST['firstname'];
$lastname=$_POST['lastname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$state=$_POST['state'];
$gender=$_POST['gender'];
$dob=$_POST['dob'];
$us=$_POST['username'];
$pw=$_POST['password'];
$pwc=$_POST['confirm_password'];



// echo '<strong>Firstname:</strong> ' . $firstname . '<br>';
// echo' <strong>Lastname: </strong>'.$lastname. '<br>';
// echo '<strong>Email:</strong> ' . $email . '<br>';
// echo ' <strong>State: </strong>'.$state.'<br>' ;
// echo '<strong>Phone:</strong> ' . $phone . '<br>';
// echo '<strong>Your Gender:</strong>'.$gender.'<br>';
// echo '<strong> Age Of Birth:</strong>'.$dob. '<br>';
// echo'<strong> Username:</strong>' .$us.'<br>';
// echo '<strong> Password:</strong>'.$pw.'<br>';
// echo '<strong>confirm_Password:</strong>'.$pw.'<br>';


if(!$firstname || !$email || !$phone)
    {
        $error = 'Name, email, and phone are required fields.';
        include('register.php');
        exit;
}
if($email && !filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $error = 'Please enter a valid email address.';
        include('index.php');
        exit;
}
$conn=mysqli_connect('localhost','classwork','we are going1','classwork');

  $query = "insert into contact set fullname='$firstname',
   lastname='$lastname', 
  email='$email', phone='$phone',state='$state', gender='$gender', dob='$dob', username='$us', password='$pw' ";
    $result = mysqli_query($conn, $query);


$to = 'ajiboduwisdom@gmail.com';
$subject = 'Registration  Form Submission';

$message = "Full Name: $firstname $lastname\nEmail: $email\nPhone: $phone\n State: $state\nGender: $gender \n Username:$us";

$from = "From: noreply@aledoyportfolio.top";
mail($to, $subject, $message, $from);
include('thankyou.php');
?>
