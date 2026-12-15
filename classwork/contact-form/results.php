<?php


$conn = mysqli_connect('localhost', 'classwork','Aledoy101!', 'classwork');

if(!$conn)
    {
        echo 'Cannot connect to DB';
        exit;
        
    }
    

    echo '<h2>My Contact List</h2>';

    $query = "select * from contact order by id desc";
    $result = mysqli_query($conn, $query);
    $num_rows = mysqli_num_rows($result);

    echo '<h4>Total Records found: ' . $num_rows . '</h4>';
    for($i=0; $i<$num_rows; $i++)
        {
            $row = mysqli_fetch_array($result);
           
            echo 'Firstname: ' . $row['fullname'];
            echo '<br>';
            echo 'Email: ' . $row['email'];
            echo '<br>';
            echo 'Phone: ' . $row['phone'];
            echo '<br>';
            echo 'Subject: ' . $row['subject'];
            echo '<br>';
            echo 'Message: ' . $row['message'];
            echo '<br>';

            echo '<hr>';
        }


?>