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
    $Catalog_Name = $_POST['Catalog_Name'];
    $Catalog_Code = $_POST['Catalog_Code'];

    // Catalog_Imges insert in database
    $rand1 = rand(1000, 999999999);
    $Catalog_Imges = $_FILES['Catalog_Imges']['name'];
    $tempname1 = $_FILES['Catalog_Imges']['tmp_name'];
    $unique_filename1 = $rand1 . "-" . $Catalog_Imges;
    move_uploaded_file($tempname1, 'image/catalog/' . $unique_filename1);

    // Catalog_PDF insert in database
    $rand2 = rand(1000, 999999999);
    $Catalog_PDF = $_FILES['Catalog_PDF']['name'];
    $tempname2 = $_FILES['Catalog_PDF']['tmp_name'];
    $unique_filename2 = $rand2 . "-" . $Catalog_PDF;
    move_uploaded_file($tempname2, 'image/catalog/catalogPDF/' . $unique_filename2);

    // SQL query to insert products data into the 'slider' table
    $sql = "INSERT INTO `catalog`(`Catalog_Name`, `Catalog_Code`, `Catalog_Imges`, `Catalog_PDF`) 
                            VALUES ('$Catalog_Name','$Catalog_Code','$unique_filename1','$unique_filename2')";

    // Check if the SQL query was executed successfully
    if ($conn->query($sql) === true) {
        echo "<script>
                alert('Added Successfully');
                document.location.href = 'add_catalog.php';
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
                                <h1>Add Catalog</h1>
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
                                                        <input type="text" class="form-control" name="Catalog_Name" id="exampleInputEmail1" placeholder="Enter Name" />
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Code</label>
                                                        <input type="text" class="form-control" name="Catalog_Code" id="exampleInputEmail1" placeholder="Enter Code" />
                                                    </div>
                                                </div>

                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputFile">Image (153X470)</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input type="file" name="Catalog_Imges" class="custom-file-input" id="exampleInputFile" />
                                                                <label class="custom-file-label" for="exampleInputFile">Choose file (153X470)</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputFile">PDF</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input type="file" name="Catalog_PDF" class="custom-file-input" id="exampleInputFile" />
                                                                <label class="custom-file-label" for="exampleInputFile">Choose file </label>
                                                            </div>
                                                        </div>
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
