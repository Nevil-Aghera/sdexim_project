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
    $Products_Name = mysqli_real_escape_string($conn, $_POST['Products_Name']);
    $Products_Code = mysqli_real_escape_string($conn, $_POST['Products_Code']);
    $Products_Short_Detail = mysqli_real_escape_string($conn, $_POST['Products_Short_Detail']);
    $Products_Detail = mysqli_real_escape_string($conn, $_POST['Products_Detail']);

    // Products_Image1 insert in database
    $rand1 = rand(1000, 999999999);
    $Products_Image1 = $_FILES['Products_Image1']['name'];
    $tempname1 = $_FILES['Products_Image1']['tmp_name'];
    $unique_filename1 = $rand1 . "-" . $Products_Image1;
    move_uploaded_file($tempname1, 'image/products/153X470/' . $unique_filename1);

    // Products_Image2 insert in database
    $rand2 = rand(1000, 999999999);
    $Products_Image2 = $_FILES['Products_Image2']['name'];
    $tempname2 = $_FILES['Products_Image2']['tmp_name'];
    $unique_filename2 = $rand2 . "-" . $Products_Image2;
    move_uploaded_file($tempname2, 'image/products/262X305/' . $unique_filename2);

    // Products_Image3 insert in database
    $rand3 = rand(1000, 999999999);
    $Products_Image3 = $_FILES['Products_Image3']['name'];
    $tempname3 = $_FILES['Products_Image3']['tmp_name'];
    $unique_filename3 = $rand3 . "-" . $Products_Image3;
    move_uploaded_file($tempname3, 'image/products/570X570/' . $unique_filename3);

    // Products_Image4 insert in database
    $rand4 = rand(1000, 999999999);
    $Products_Image4 = $_FILES['Products_Image4']['name'];
    $tempname4 = $_FILES['Products_Image4']['tmp_name'];
    $unique_filename4 = $rand4 . "-" . $Products_Image4;
    move_uploaded_file($tempname4, 'image/products/1170X607/' . $unique_filename4);

    // SQL query to insert products data into the 'products' table
    $sql = "INSERT INTO `products` (`Products_Name`, `Products_Code`, `name`, `code`, `Products_Short_Detail`, `Products_Detail`, `Products_Image1`, `Products_Image2`, `Products_Image3`, `Products_Image4`) 
            VALUES ('$Products_Name', '$Products_Code', '$Products_Name', '$Products_Code', '$Products_Short_Detail', '$Products_Detail', '$unique_filename1', '$unique_filename2', '$unique_filename3', '$unique_filename4')";

    try {
        if ($conn->query($sql) === true) {
            $new_id = $conn->insert_id;
            $conn->query("UPDATE `products` SET `id` = '$new_id' WHERE `Products_Id` = '$new_id'");
            echo "<script>
                    alert('Added Successfully');
                    document.location.href = 'add_products.php';
                </script>";
        } else {
            echo "<script>
                    alert('Error: " . addslashes($conn->error) . "');
                    window.history.back();
                </script>";
        }
    } catch (Exception $e) {
        echo "<script>
                alert('Error: " . addslashes($e->getMessage()) . "');
                window.history.back();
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
                                <h1>Add Products</h1>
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
                                                        <label for="exampleInputEmail1">Products Name</label>
                                                        <input type="text" class="form-control" name="Products_Name" id="exampleInputEmail1" placeholder="Enter Products Name" />
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Products code</label>
                                                        <input type="text" class="form-control" name="Products_Code" id="exampleInputEmail1" placeholder="Enter Products code" />
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Products Short Detail</label>
                                                        <input type="text" class="form-control" name="Products_Short_Detail" id="exampleInputEmail1" placeholder="Enter Products Short Detail" />
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Products Detail</label>
                                                        <textarea id="summernote" name="Products_Detail"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputFile">Image (153X470)</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input type="file" name="Products_Image1" class="custom-file-input" id="exampleInputFile" />
                                                                <label class="custom-file-label" for="exampleInputFile">Choose file home-T (153X470)</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputFile">Image (262X305)</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input type="file" name="Products_Image2" class="custom-file-input" id="exampleInputFile" />
                                                                <label class="custom-file-label" for="exampleInputFile">Choose file homm-B (262X305)</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputFile">Product card image (any dimensions)</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input type="file" name="Products_Image3" class="custom-file-input" id="exampleInputFile" />
                                                                <label class="custom-file-label" for="exampleInputFile">Choose product image (any dimensions)</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputFile">Product details image (any dimensions)</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input type="file" name="Products_Image4" class="custom-file-input" id="exampleInputFile" />
                                                                <label class="custom-file-label" for="exampleInputFile">Choose product details image (any dimensions)</label>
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
