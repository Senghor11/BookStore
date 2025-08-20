<?php
    $servename = "localhost";
    $username = "root";
    $password = "";
    $dbname = "online_bookstoredb";

    $connection = mysqli_connect($servename, $username, $password, $dbname);    
    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }
    else{
        echo "Connected successfully";
    }
?>