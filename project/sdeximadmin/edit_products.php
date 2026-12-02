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

if(isset($_POST['submit']) && isset($_POST['Products_Id'])) {

    $Products_Id = mysqli_real_escape_string($conn, $_POST['Products_Id']);
    
    $sql = "SELECT * FROM `products` WHERE Products_Id = $Products_Id";
    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()){
            $unique_filename1 = $row['Products_Image1'];
            $unique_filename2 = $row['Products_Image2'];
            $unique_filename3 = $row['Products_Image3'];
            $unique_filename4 = $row['Products_Image4'];
        }
    }

    // Retrieve form data
    $Products_Name = mysqli_real_escape_string($conn, $_POST['Products_Name']);
    $Products_Code = mysqli_real_escape_string($conn, $_POST['Products_Code']);
    $Products_Short_Detail = mysqli_real_escape_string($conn, $_POST['Products_Short_Detail']);
    $Products_Detail = mysqli_real_escape_string($conn, $_POST['Products_Detail']);

    // Generate random values for file names
    $rand1 = rand(1000, 999999999);
    $rand2 = rand(1000, 999999999);
    $rand3 = rand(1000, 999999999);
    $rand4 = rand(1000, 999999999);

    // Handle Products_Image1
    if(!empty($_FILES['Products_Image1']['name'])) {
        $Products_Image1 = $_FILES['Products_Image1']['name'];
        $tempname = $_FILES['Products_Image1']['tmp_name'];
        $unique_filename1 = $rand1 . "-" . $Products_Image1;
        move_uploaded_file($tempname, 'image/products/153X470/' . $unique_filename1);
    }

    // Handle Products_Image2
    if(!empty($_FILES['Products_Image2']['name'])) {
        $Products_Image2 = $_FILES['Products_Image2']['name'];
        $tempname = $_FILES['Products_Image2']['tmp_name'];
        $unique_filename2 = $rand2 . "-" . $Products_Image2;
        move_uploaded_file($tempname, 'image/products/262X305/' . $unique_filename2);
    }

    // Handle Products_Image3
    if(!empty($_FILES['Products_Image3']['name'])) {
        $Products_Image3 = $_FILES['Products_Image3']['name'];
        $tempname = $_FILES['Products_Image3']['tmp_name'];
        $unique_filename3 = $rand3 . "-" . $Products_Image3;
        move_uploaded_file($tempname, 'image/products/570X570/' . $unique_filename3);
    }

    // Handle Products_Image4
    if(!empty($_FILES['Products_Image4']['name'])) {
        $Products_Image4 = $_FILES['Products_Image4']['name'];
        $tempname = $_FILES['Products_Image4']['tmp_name'];
        $unique_filename4 = $rand4 . "-" . $Products_Image4;
        move_uploaded_file($tempname, 'image/products/1170X607/' . $unique_filename4);
    }

    // Update query to update products data in the 'products' table
    $update = "UPDATE `products` SET `Products_Name`='$Products_Name',
                                     `Products_Code`='$Products_Code',
                                     `name`='$Products_Name',
                                     `code`='$Products_Code',
                                     `Products_Short_Detail`='$Products_Short_Detail',
                                     `Products_Detail`='$Products_Detail',
                                     `Products_Image1`='$unique_filename1',
                                     `Products_Image2`='$unique_filename2',
                                     `Products_Image3`='$unique_filename3',
                                     `Products_Image4`='$unique_filename4'  WHERE `Products_Id`='$Products_Id'";

    // Check if the update query was executed successfully
    if ($conn->query($update) === true) {
        echo "<script>
                alert('Update Successfully');
                document.location.href = 'display_products.php';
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
                                <h1>Update Products</h1>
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
                                    <?php 
                                        $Products_Id = $_GET['uid'];
                                        $sql = "SELECT * FROM `products` WHERE `Products_Id` = '$Products_Id'";
                                        $result = $conn->query($sql);
                                        $row = $result->fetch_assoc()
                                    ?>
                                    <!-- form start -->
                                    <form method="POST" action="#" enctype="multipart/form-data" >
                                        <input type="hidden" name="Products_Id" value="<?php echo $row['Products_Id'] ?>">
                                        <div class="card-body">

                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Products Name</label>
                                                        <input type="text" class="form-control" name="Products_Name" id="exampleInputEmail1" placeholder="Enter Products Name" value="<?php echo $row['Products_Name'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Products code</label>
                                                        <input type="text" class="form-control" name="Products_Code" id="exampleInputEmail1" placeholder="Enter Products code" value="<?php echo $row['Products_Code'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Products Short Detail</label>
                                                        <input type="text" class="form-control" name="Products_Short_Detail" id="exampleInputEmail1" placeholder="Enter Products Short Detail" value="<?php echo $row['Products_Short_Detail'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Products Detail</label>
                                                        <textarea id="summernote" name="Products_Detail"><?php echo $row['Products_Detail'] ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputFile">Image (153X470)</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input type="file" name="Products_Image1" class="custom-file-input" id="exampleInputFile" value="<?php echo $row['Products_Image1'] ?>" />
                                                                <label class="custom-file-label" for="exampleInputFile">Choose file (153X470)</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputFile">Image (262X305)</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input type="file" name="Products_Image2" class="custom-file-input" id="exampleInputFile" value="<?php echo $row['Products_Image2'] ?>" />
                                                                <label class="custom-file-label" for="exampleInputFile">Choose file (262X305)</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputFile">Product card image (any dimensions)</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input type="file" name="Products_Image3" class="custom-file-input" id="exampleInputFile" value="<?php echo $row['Products_Image3'] ?>" />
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
                                                                <input type="file" name="Products_Image4" class="custom-file-input" id="exampleInputFile" value="<?php echo $row['Products_Image4'] ?>" />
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
