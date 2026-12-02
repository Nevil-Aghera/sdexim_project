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

if (isset($_POST['submit'])) {
    
    // Ensure database connection is established
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Retrieve and escape form data
    $Customer_Name = isset($_POST['Customer_Name']) ? mysqli_real_escape_string($conn, $_POST['Customer_Name']) : '';
    $Customer_Mobile_Number = isset($_POST['Customer_Mobile_Number']) ? mysqli_real_escape_string($conn, $_POST['Customer_Mobile_Number']) : '';
    $Customer_Email = '';
    $Customer_Company_Name = isset($_POST['Customer_Company_Name']) ? mysqli_real_escape_string($conn, $_POST['Customer_Company_Name']) : '';
    $Customer_GST_Number = isset($_POST['Customer_GST_Number']) ? mysqli_real_escape_string($conn, $_POST['Customer_GST_Number']) : '';
    $Customer_City = isset($_POST['Customer_City']) ? mysqli_real_escape_string($conn, $_POST['Customer_City']) : '';
    $Customer_Address = '';


    // SQL query to insert customer data into the 'customer' table
    $sql = "INSERT INTO `customer`(`Customer_Name`, `Customer_Mobile_Number`, `Customer_Email`, `Customer_Company_Name`, `Customer_GST_Number`, `Customer_City`, `Customer_Address`) 
                            VALUES ('$Customer_Name','$Customer_Mobile_Number','$Customer_Email','$Customer_Company_Name','$Customer_GST_Number','$Customer_City','$Customer_Address')";

    // Check if the SQL query was executed successfully
    if ($conn->query($sql) === true) {
        echo "<script>
                alert('Added Successfully');
                document.location.href = 'add_customer.php';
            </script>";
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
                                <h1>Add Customer</h1>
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
                                                        <input type="text" class="form-control" name="Customer_Name" id="exampleInputEmail1" placeholder="Enter Customer Name" />
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Mobile Number</label>
                                                        <input type="number" class="form-control" name="Customer_Mobile_Number" id="exampleInputEmail1" placeholder="Enter Customer Mobile Number" />
                                                    </div>
                                                </div>



                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Customer Company Name</label>
                                                        <input type="text" class="form-control" name="Customer_Company_Name" id="exampleInputEmail1" placeholder="Enter Customer Company Name" />
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Customer GST Number</label>
                                                        <input type="text" class="form-control" name="Customer_GST_Number" id="exampleInputEmail1" placeholder="Enter Customer GST Number" />
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">City</label>
                                                        <input type="text" class="form-control" name="Customer_City" id="exampleInputEmail1" placeholder="Enter Customer City" />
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
