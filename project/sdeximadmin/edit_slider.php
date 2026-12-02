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

if(isset($_POST['submit']) && isset($_POST['Slider_Id'])) {

    $Slider_Id = mysqli_real_escape_string($conn, $_POST['Slider_Id']);
    
    $sql = "SELECT * FROM `slider` WHERE Slider_Id = $Slider_Id";
    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()){
            $unique_filename1 = $row['Slider_Imges'];
        }
    }

    // Retrieve form data
    $Slider_Tagline = mysqli_real_escape_string($conn, $_POST['Slider_Tagline']);

    // Generate random values for file names
    $rand1 = rand(1000, 999999999);

    // Handle Slider_Imges
    if(!empty($_FILES['Slider_Imges']['name'])) {
        $Slider_Imges = $_FILES['Slider_Imges']['name'];
        $tempname = $_FILES['Slider_Imges']['tmp_name'];
        $unique_filename1 = $rand1 . "-" . $Slider_Imges;
        move_uploaded_file($tempname, 'image/slider/' . $unique_filename1);
    }

    // Update query to update products data in the 'products' table
    $update = "UPDATE `slider` SET `Slider_Tagline`='$Slider_Tagline',`Slider_Imges`='$unique_filename1' WHERE `Slider_Id`='$Slider_Id'";

    // Check if the update query was executed successfully
    if ($conn->query($update) === true) {
        echo "<script>
                alert('Update Successfully');
                document.location.href = 'display_slider.php';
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
                                <h1>Update Slider</h1>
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
                                        $Slider_Id = $_GET['uid'];
                                        $sql = "SELECT * FROM `slider` WHERE `Slider_Id` = '$Slider_Id'";
                                        $result = $conn->query($sql);
                                        $row = $result->fetch_assoc()
                                    ?>
                                    <!-- form start -->
                                    <form method="POST" action="#" enctype="multipart/form-data" >
                                        <input type="hidden" name="Slider_Id" value="<?php echo $row['Slider_Id'] ?>">
                                        <div class="card-body">

                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Tagline</label>
                                                        <input type="text" class="form-control" name="Slider_Tagline" id="exampleInputEmail1" placeholder="Enter Products Name" value="<?php echo $row['Slider_Tagline'] ?>" />
                                                    </div>
                                                </div>

                                                
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputFile">Image (153X470)</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input type="file" name="Slider_Imges" class="custom-file-input" id="exampleInputFile" value="<?php echo $row['Slider_Imges'] ?>" />
                                                                <label class="custom-file-label" for="exampleInputFile">Choose file (153X470)</label>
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
