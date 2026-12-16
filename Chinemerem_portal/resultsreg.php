<?php

$conn = mysqli_connect('localhost', 'chinemerem', 'Ogbonna&Chinemerem', 'chinemerem');

if(!$conn)
    {
        echo 'Cannot connect to database';
        exit;
    }

    echo '<h2>My Registration List</h2>'

    $query = "select * from chinemerem order by id desc"
    $result = mysqli_query($conn, $query);
    $num_rows = mysqli_num_rows($result);

     echo '<h4>Total Records found: ' . $num_rows . '</h4>';
        for($i=0, $i<$num_rows; $i++)
            {
                $row = mysqli_fetch_array($result);

                echo 'Firstname: ' . $row['firstname'];
                echo '<br>';
                echo 'Lastname: ' . $row['lastname'];
                echo '<br>';
                echo 'Email: ' . $row['email'];
                echo '<br>';
                echo 'Phone: ' . $row['phone'];
                echo '<br>';
                echo 'State: ' . $row['state'];
                echo '<br>';
                echo 'Gender: ' . $row['gender'];
                echo '<br>';
                echo 'Date OF Birth: ' . $row['dob'];
                echo '<br>';
                echo 'Username: ' . $row['username'];
                echo '<br>';
                echo 'Password: ' . $row['password'];
                echo '<br>';
                echo 'Confirm Password: ' . $row['confirm password'];
                echo '<br>';

                echo '<hr>';
            }
?>