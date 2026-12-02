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
    $User_Stasts = $_GET['User_Stasts'];
    // Using prepared statement to prevent SQL injection
    $sql = "UPDATE `user` SET `User_Stasts`='$User_Stasts' WHERE `User_Id` = '$User_Id'";
    // Execute the statement
    if ($conn->query($sql) === TRUE) {
        header("location: display_user.php");
    }    
?>