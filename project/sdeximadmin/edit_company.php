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

if(isset($_POST['submit']) && isset($_POST['Company_Id'])) {



    // Retrieve form data
    $Company_Id = $_POST['Company_Id'];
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

    // SQL query to update user data into the 'company' table
    $update = "UPDATE `company` SET `Company_Name`='$Company_Name',
                                    `Company_Person_Name`='$Company_Person_Name',
                                    `Company_Contact_Number`='$Company_Contact_Number',
                                    `Company_Email`='$Company_Email',
                                    `Company_Website`='$Company_Website',
                                    `Company_Address`='$Company_Address',
                                    `Company_GST_Number`='$Company_GST_Number',
                                    `Company_IFC_Code`='$Company_IFC_Code',
                                    `Company_City`='$Company_City',
                                    `Company_State`='$Company_State',
                                    `Company_Country`='$Company_Country',
                                    `Company_Pincode`='$Company_Pincode',
                                    `Company_Beneficiary_Name`='$Company_Beneficiary_Name',
                                    `Company_Beneficiary_Address`='$Company_Beneficiary_Address',
                                    `Company_Beneficiary_Bank`='$Company_Beneficiary_Bank',
                                    `Company_Beneficiary_Bank_Address`='$Company_Beneficiary_Bank_Address',
                                    `Company_Beneficiary_AC_No`='$Company_Beneficiary_AC_No',
                                    `Company_Swift_Code`='$Company_Swift_Code',
                                    `Company_IFSC_Code`='$Company_IFSC_Code' WHERE `Company_Id`='$Company_Id'";

    // Check if the update query was executed successfully
    if ($conn->query($update) === true) {
        echo "<script>
                alert('Update Successfully');
                document.location.href = 'display_company.php';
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
                                <h1>Update Company</h1>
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
                                        $Company_Id = $_GET['uid'];
                                        $sql = "SELECT * FROM `company` WHERE `Company_Id` = '$Company_Id'";
                                        $result = $conn->query($sql);
                                        $row = $result->fetch_assoc()
                                    ?>
                                    <!-- form start -->
                                    <form method="POST" action="#" enctype="multipart/form-data" >
                                        <input type="hidden" name="Company_Id" value="<?php echo $row['Company_Id'] ?>">
                                        <div class="card-body">

                                            <div class="row">
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Name</label>
                                                        <input type="text" class="form-control" name="Company_Name" id="exampleInputEmail1" placeholder="Enter Company Name" value="<?php echo $row['Company_Name'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Person Name</label>
                                                        <input type="text" class="form-control" name="Company_Person_Name" id="exampleInputEmail1" placeholder="Enter Company Person Name" value="<?php echo $row['Company_Person_Name'] ?>" />
                                                    </div>
                                                </div>
                                                
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Contact Number</label>
                                                        <input type="text" class="form-control" name="Company_Contact_Number" id="exampleInputEmail1" placeholder="Enter Company Contact Number" value="<?php echo $row['Company_Contact_Number'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Email</label>
                                                        <input type="text" class="form-control" name="Company_Email" id="exampleInputEmail1" placeholder="Enter Company Email" value="<?php echo $row['Company_Email'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Website</label>
                                                        <input type="text" class="form-control" name="Company_Website" id="exampleInputEmail1" placeholder="Enter Company Website" value="<?php echo $row['Company_Website'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Address</label>
                                                        <input type="text" class="form-control" name="Company_Address" id="exampleInputEmail1" placeholder="Enter Company Address" value="<?php echo $row['Company_Address'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company GST Number</label>
                                                        <input type="text" class="form-control" name="Company_GST_Number" id="exampleInputEmail1" placeholder="Enter Company GST Number" value="<?php echo $row['Company_GST_Number'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company IFC Code</label>
                                                        <input type="text" class="form-control" name="Company_IFC_Code" id="exampleInputEmail1" placeholder="Enter Company IFC Code" value="<?php echo $row['Company_IFC_Code'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company City</label>
                                                        <input type="text" class="form-control" name="Company_City" id="exampleInputEmail1" placeholder="Enter Company City" value="<?php echo $row['Company_City'] ?>" />
                                                    </div>
                                                </div>
                                                
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company State</label>
                                                        <input type="text" class="form-control" name="Company_State" id="exampleInputEmail1" placeholder="Enter Company State" value="<?php echo $row['Company_State'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Country</label>
                                                        <input type="text" class="form-control" name="Company_Country" id="exampleInputEmail1" placeholder="Enter Company Country" value="<?php echo $row['Company_Country'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Pincode</label>
                                                        <input type="text" class="form-control" name="Company_Pincode" id="exampleInputEmail1" placeholder="Enter Company Pincode" value="<?php echo $row['Company_Pincode'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Beneficiary Name</label>
                                                        <input type="text" class="form-control" name="Company_Beneficiary_Name" id="exampleInputEmail1" placeholder="Enter Company Beneficiary Name" value="<?php echo $row['Company_Beneficiary_Name'] ?>" />
                                                    </div>
                                                </div>
                                                
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Beneficiary Address</label>
                                                        <input type="text" class="form-control" name="Company_Beneficiary_Address" id="exampleInputEmail1" placeholder="Enter Company Beneficiary Address" value="<?php echo $row['Company_Beneficiary_Address'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Beneficiary Bank</label>
                                                        <input type="text" class="form-control" name="Company_Beneficiary_Bank" id="exampleInputEmail1" placeholder="Enter Company Beneficiary Bank" value="<?php echo $row['Company_Beneficiary_Bank'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Beneficiary Bank Address</label>
                                                        <input type="text" class="form-control" name="Company_Beneficiary_Bank_Address" id="exampleInputEmail1" placeholder="Enter Company Beneficiary Bank Address" value="<?php echo $row['Company_Beneficiary_Bank_Address'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Beneficiary AC No</label>
                                                        <input type="text" class="form-control" name="Company_Beneficiary_AC_No" id="exampleInputEmail1" placeholder="Enter Company Beneficiary AC No" value="<?php echo $row['Company_Beneficiary_AC_No'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company Swift Code</label>
                                                        <input type="text" class="form-control" name="Company_Swift_Code" id="exampleInputEmail1" placeholder="Enter Company Swift Code" value="<?php echo $row['Company_Swift_Code'] ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Company IFSC Code</label>
                                                        <input type="text" class="form-control" name="Company_IFSC_Code" id="exampleInputEmail1" placeholder="Enter Company IFSC Code" value="<?php echo $row['Company_IFSC_Code'] ?>" />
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
