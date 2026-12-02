<?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "db_sdexim";

    $conn = new mysqli("$servername", "$username", "$password", "$dbname");

    if($conn->connect_error){
        div("Connection faile". $conn->connect_error);
    }

?>