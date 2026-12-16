<?php


$conn = mysqli_connect('localhost', 'classwork','we are going', 'classwork');

if(!$conn)
    {
        echo 'Cannot connect to DB';
        exit;
        
    }
    

    echo '<h2>My registration List</h2>';

    $query = "select * from register order by id desc";
    $result = mysqli_query($conn, $query);
    $num_rows = mysqli_num_rows($result);

    echo '<h4>Total Records found: ' . $num_rows . '</h4>';
    for($i=0; $i<$num_rows; $i++)
        {
            $row = mysqli_fetch_array($result);
           
            echo 'Firstname: ' . $row['firstname'];
            echo '<br>';
            echo 'lastname: ' . $row['lastname'];
            echo '<br>';
            echo 'Email: ' . $row['email'];
            echo '<br>';
            echo 'Phone: ' . $row['phone'];
            echo '<br>';
            echo 'gender: ' . $row['gender'];
            echo '<br>';
            echo 'username: ' . $row['username'];
            echo '<br>';
 echo 'password: ' . $row['password'];
            echo '<br>';
            echo '<hr>';
        }


?>