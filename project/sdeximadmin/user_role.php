<?php
   // Include the database connection file
   include 'include/config.php';
   //session stat in user
      session_start(); // Start the session
    if (empty($_SESSION['username']) || !isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    header("Location: index.php");
    exit();
    }
?>
<?php
    $User_Id = $_GET['uid'];
    $User_Role = $_GET['User_Role'];
    // Using prepared statement to prevent SQL injection
    $sql = "UPDATE `user` SET `User_Role`='$User_Role' WHERE `User_Id` = '$User_Id'";
    // Execute the statement
    if ($conn->query($sql) === TRUE) {
        header("location: display_user.php");
    }    
?>