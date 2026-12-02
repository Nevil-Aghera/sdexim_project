<?php
// Include the database connection file
include 'include/config.php';

// session start for user
session_start();
if (empty($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Check user role
if (isset($_SESSION['role']) && $_SESSION['role'] == 2) {
    header('location:index.php');
    exit();
}


// Assuming form is submitted using POST method
if(isset($_POST['submit'])) {

    // Retrieve form data

    $User_Name = $_POST['User_Name'];
    $User_Email = $_POST['User_Email'];
    $User_Mobile_Number = $_POST['User_Mobile_Number'];
    $User_Password = $_POST['User_Password'];
    $User_Role = $_POST['User_Role'];
    $User_Stasts = $_POST['User_Stasts'];


    // Encrypt the password using md5 (not recommended, consider using more secure methods)
    $encpassword = md5($User_Password);

    // Check if the email already exists in the 'user' table
    $sql_email = "SELECT * FROM `user` WHERE User_Email = '$User_Email'";
    $result_email = mysqli_query($conn, $sql_email);
    $row_email = mysqli_num_rows($result_email);

    // Check if the mobile already exists in the 'user' table
    $sql_mobile = "SELECT * FROM `user` WHERE User_Mobile_Number = '$User_Mobile_Number'";
    $result_mobile = mysqli_query($conn, $sql_mobile);
    $row_mobile = mysqli_num_rows($result_mobile);

   
    // Validate User_Name: Only allow letters, spaces, and apostrophes
    if (!preg_match('/^[A-Za-z\s\']+$/u', $User_Name)) {
        echo '<script>alert("Only Can enter name Can`t enter Number!");</script>';
        // header("Location: display_user.php?name=success");

    //Email is already registered! waring in pop
    }elseif ($row_email > 0) {
        echo '<script>alert("Email is already registered!");</script>';
        // header("Location: display_user.php?email=success");

    //Email is already registered! waring in pop
    }elseif ($row_mobile > 0) {
        echo '<script>alert("Mobile Number is already registered!");</script>';
        // header("Location: display_user.php?number=success");

    }else{
        // SQL query to insert user data into the 'user' table
        $sql = "INSERT INTO `user`(`User_Name`, `User_Email`, `User_Mobile_Number`, `User_Password`, `User_Role`, `User_Stasts`) 
                            VALUES ('$User_Name','$User_Email','$User_Mobile_Number','$encpassword','$User_Role','$User_Stasts')";


        // Check if the SQL query was executed successfully
        if ($conn->query($sql) === true) {

            // If the query was successful, redirect the user to the this page
            echo"<script>
                    alert('Registered Successfully');
                    document.location.href = 'add_user.php';
                </script>";


        }
    }
    
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>

        <!-- title -->
        <?php include 'include/title.php'; ?>
        <!-- /.title -->

        <!-- Google Font: Source Sans Pro -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" />
        <!-- Font Awesome -->
        <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css" />
        <!-- Theme style -->
        <link rel="stylesheet" href="dist/css/adminlte.min.css" />

        <!-- summernote -->
        <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css" />
    </head>
    <body class="hold-transition sidebar-mini">
        <div class="wrapper">
            
            <!-- header -->
            <?php include 'include/header.php'; ?>
            <!-- /.header -->

            <!-- Sidebar  -->
            <?php include 'include/sidebar.php'; ?>
            <!-- Sidebar  -->
            

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- Content Header (Page header) -->
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1>Add User</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /.container-fluid -->
                </section>

                <!-- Main content -->
                <section class="content">
                    <div class="container-fluid">
                        <div class="row">
                            <!-- left column -->
                            <div class="col-md-12">
                                <!-- general form elements -->
                                <div class="card card-primary">
                                    
                                    <!-- /.card-header -->
                                    <!-- form start -->
                                    <form method="POST" action="#" enctype="multipart/form-data" >
                                        <div class="card-body">

                                            <div class="row">

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Name</label>
                                                        <input type="text" class="form-control" name="User_Name" id="exampleInputEmail1" placeholder="Enter Name" />
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Email</label>
                                                        <input type="email" class="form-control" name="User_Email" id="exampleInputEmail1" placeholder="Enter Email" />
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Mobile Number</label>
                                                        <input type="number" class="form-control" name="User_Mobile_Number" id="exampleInputEmail1" placeholder="Enter Mobile Number" />
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Password</label>
                                                        <input type="password" class="form-control" name="User_Password" id="exampleInputEmail1" placeholder="Enter Password" />
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Stasts</label>
                                                        <select class="form-control" name="User_Stasts">
                                                            <option value="0">Inactive</option>
                                                            <option value="1">Active</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Role</label>
                                                        <select class="form-control" name="User_Role">
                                                            <option value="1">Admin</option>
                                                            <option value="2">User</option>
                                                        </select>
                                                    </div>
                                                </div>

                                            </div>
                                            
                                        </div>
                                        <!-- /.card-body -->

                                        <div class="card-footer">
                                            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                </div>
                                <!-- /.card -->

                                
                                <!-- /.card -->
                            </div>
                            <!--/.col (left) -->
                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /.container-fluid -->
                </section>
                <!-- /.content -->
            </div>
            <!-- /.content-wrapper -->
            
            <!-- footer -->
            <?php include 'include/footer.php'; ?>
            <!-- /.footer -->

            <!-- Control Sidebar -->
            <aside class="control-sidebar control-sidebar-dark">
                <!-- Control sidebar content goes here -->
            </aside>
            <!-- /.control-sidebar -->
        </div>
        <!-- ./wrapper -->

        <!-- jQuery -->
        <script src="plugins/jquery/jquery.min.js"></script>
        <!-- Bootstrap 4 -->
        <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- bs-custom-file-input -->
        <script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
        <!-- AdminLTE App -->
        <script src="dist/js/adminlte.min.js"></script>
        <!-- AdminLTE for demo purposes -->
        <script src="dist/js/demo.js"></script>

        <!-- Summernote -->
        <script src="plugins/summernote/summernote-bs4.min.js"></script>
        <!-- Page specific script -->
        <script>
            $(function () {
                bsCustomFileInput.init();
            });
        </script>

        <script>
            $(function () {
                // Summernote
                $("#summernote").summernote();

                // CodeMirror
                CodeMirror.fromTextArea(document.getElementById("codeMirrorDemo"), {
                    mode: "htmlmixed",
                    theme: "monokai",
                });
            });
        </script>
    </body>
</html>
