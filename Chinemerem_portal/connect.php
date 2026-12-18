<?php

    $conn = mysqli_connect('localhost', 'chinemerem', 'Ogbonna&Chinemerem', 'chinemerem');

    if(!$conn)
        {
            echo 'Cannot connect to database';
            exit;
        }

?>