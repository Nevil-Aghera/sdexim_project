<?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "db_sdexim";

    try {
        $conn = new mysqli($servername, $username, $password, $dbname);
    } catch (mysqli_sql_exception $exception) {
        http_response_code(500);
        exit('Database connection failed. Please check the database configuration.');
    }

?>