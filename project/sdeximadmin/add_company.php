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
    $Company_Name = $_POST['Company_Name'];
    $Company_Person_Name = $_POST['Company_Person_Name'];
    $Company_Contact_Number = $_POST['Company_Contact_Number'];
    $Company_Email = $_POST['Company_Email'];
    $Company_Website = $_POST['Company_Website'];
    $Company_Address = $_POST['Company_Address'];
    $Company_GST_Number = $_POST['Company_GST_Number'];
    $Company_IFC_Code = $_POST['Company_IFC_Code'];
    $Company_City = $_POST['Company_City'];
    $Company_State = $_POST['Company_State'];
    $Company_Country = $_POST['Company_Country'];
    $Company_Pincode = $_POST['Company_Pincode'];
    $Company_Beneficiary_Name = $_POST['Company_Beneficiary_Name'];
    $Company_Beneficiary_Address = $_POST['Company_Beneficiary_Address'];
    $Company_Beneficiary_Bank = $_POST['Company_Beneficiary_Bank'];
    $Company_Beneficiary_Bank_Address = $_POST['Company_Beneficiary_Bank_Address'];
    $Company_Beneficiary_AC_No = $_POST['Company_Beneficiary_AC_No'];
    $Company_Swift_Code = $_POST['Company_Swift_Code'];
    $Company_IFSC_Code = $_POST['Company_IFSC_Code'];



    // SQL query to insert products data into the 'customer' table
    $sql = "INSERT INTO `company`(`Company_Name`, `Company_Person_Name`, `Company_Contact_Number`, `Company_Email`, `Company_Website`, `Company_Address`, `Company_GST_Number`, `Company_IFC_Code`, `Company_City`, `Company_State`, `Company_Country`, `Company_Pincode`, `Company_Beneficiary_Name`, `Company_Beneficiary_Address`, `Company_Beneficiary_Bank`, `Company_Beneficiary_Bank_Address`, `Company_Beneficiary_AC_No`, `Company_Swift_Code`, `Company_IFSC_Code`) 
                            VALUES ('$Company_Name','$Company_Person_Name','$Company_Contact_Number','$Company_Email','$Company_Website','$Company_Address','$Company_GST_Number','$Company_IFC_Code','$Company_City','$Company_State','$Company_Country','$Company_Pincode','$Company_Beneficiary_Name','$Company_Beneficiary_Address','$Company_Beneficiary_Bank','$Company_Beneficiary_Bank_Address','$Company_Beneficiary_AC_No','$Company_Swift_Code','$Company_IFSC_Code')";

    // Check if the SQL query was executed successfully
    if ($conn->query($sql) === true) {
        echo "<script>
                alert('Added Successfully');
                document.location.href = 'add_company.php';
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
                                <h1>Add Company</h1>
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
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Name</label>
                                                        <input type="text" class="form-control" name="Company_Name" id="exampleInputEmail1" placeholder="Enter Company Name" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Person Name</label>
                                                        <input type="text" class="form-control" name="Company_Person_Name" id="exampleInputEmail1" placeholder="Enter Company Person Name" />
                                                    </div>
                                                </div>
                                                
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Contact Number</label>
                                                        <input type="text" class="form-control" name="Company_Contact_Number" id="exampleInputEmail1" placeholder="Enter Company Contact Number" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Email</label>
                                                        <input type="text" class="form-control" name="Company_Email" id="exampleInputEmail1" placeholder="Enter Company Email" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Website</label>
                                                        <input type="text" class="form-control" name="Company_Website" id="exampleInputEmail1" placeholder="Enter Company Website" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Address</label>
                                                        <input type="text" class="form-control" name="Company_Address" id="exampleInputEmail1" placeholder="Enter Company Address" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company GST Number</label>
                                                        <input type="text" class="form-control" name="Company_GST_Number" id="exampleInputEmail1" placeholder="Enter Company GST Number" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company IFC Code</label>
                                                        <input type="text" class="form-control" name="Company_IFC_Code" id="exampleInputEmail1" placeholder="Enter Company IFC Code" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company City</label>
                                                        <input type="text" class="form-control" name="Company_City" id="exampleInputEmail1" placeholder="Enter Company City" />
                                                    </div>
                                                </div>
                                                
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company State</label>
                                                        <input type="text" class="form-control" name="Company_State" id="exampleInputEmail1" placeholder="Enter Company State" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Country</label>
                                                        <input type="text" class="form-control" name="Company_Country" id="exampleInputEmail1" placeholder="Enter Company Country" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Pincode</label>
                                                        <input type="text" class="form-control" name="Company_Pincode" id="exampleInputEmail1" placeholder="Enter Company Pincode" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Beneficiary Name</label>
                                                        <input type="text" class="form-control" name="Company_Beneficiary_Name" id="exampleInputEmail1" placeholder="Enter Company Beneficiary Name" />
                                                    </div>
                                                </div>
                                                
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Beneficiary Address</label>
                                                        <input type="text" class="form-control" name="Company_Beneficiary_Address" id="exampleInputEmail1" placeholder="Enter Company Beneficiary Address" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Beneficiary Bank</label>
                                                        <input type="text" class="form-control" name="Company_Beneficiary_Bank" id="exampleInputEmail1" placeholder="Enter Company Beneficiary Bank" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Beneficiary Bank Address</label>
                                                        <input type="text" class="form-control" name="Company_Beneficiary_Bank_Address" id="exampleInputEmail1" placeholder="Enter Company Beneficiary Bank Address" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Beneficiary AC No</label>
                                                        <input type="text" class="form-control" name="Company_Beneficiary_AC_No" id="exampleInputEmail1" placeholder="Enter Company Beneficiary AC No" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Swift Code</label>
                                                        <input type="text" class="form-control" name="Company_Swift_Code" id="exampleInputEmail1" placeholder="Enter Company Swift Code" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company IFSC Code</label>
                                                        <input type="text" class="form-control" name="Company_IFSC_Code" id="exampleInputEmail1" placeholder="Enter Company IFSC Code" />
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
