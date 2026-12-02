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
?>
<?php
if(isset($_REQUEST['del']))
{
    $del=$_REQUEST['del'];
    $delete=mysqli_query($conn,"delete from company where Company_Id='$del'");
    echo ("<script language='javascript'>window.alert('Company Delete Successfully');window.location.href='display_company.php';</script>"); 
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
        <!-- DataTables -->
        <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
        <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
        <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />
        <!-- Theme style -->
        <link rel="stylesheet" href="dist/css/adminlte.min.css" />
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
                                <h1>Company List</h1>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active">Company</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /.container-fluid -->
                </section>

                <!-- Main content -->
                <section class="content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <!-- /.card-header -->
                                    <div class="card-body">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Person Name</th>
                                                    <th>Contact Number</th>
                                                    <th>Email</th>
                                                    <th>Website</th>
                                                    <th>Address</th>
                                                    <th>GST Number</th>
                                                    <th>IFC Code</th>
                                                    <th>City</th>
                                                    <th>State</th>
                                                    <th>Country</th>
                                                    <th>Pincode</th>
                                                    <th>Beneficiary Name</th>
                                                    <th>Beneficiary Address</th>
                                                    <th>_Beneficiary Bank</th>
                                                    <th>Beneficiary Bank Address</th>
                                                    <th>Beneficiary AC No</th>
                                                    <th>Swift Code</th>
                                                    <th>IFSC Code</th>
                                                    <th>Edit</th>
                                                    <th>Delete</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $sql =  "SELECT * FROM `company` ORDER BY Company_Id  DESC";
                                                    $result = $conn->query($sql);
                                                    if($result->num_rows>0)
                                                    while($row = $result->fetch_assoc()){
                                                ?>
                                                <tr>
                                                <td><?php echo $row['Company_Name'] ?></td>
                                                <td><?php echo $row['Company_Person_Name'] ?></td>
                                                <td><?php echo $row['Company_Contact_Number'] ?></td>
                                                <td><?php echo $row['Company_Email'] ?></td>
                                                <td><?php echo $row['Company_Website'] ?></td>
                                                <td><?php echo $row['Company_Address'] ?></td>
                                                <td><?php echo $row['Company_GST_Number'] ?></td>
                                                <td><?php echo $row['Company_IFC_Code'] ?></td>
                                                <td><?php echo $row['Company_City'] ?></td>
                                                <td><?php echo $row['Company_State'] ?></td>
                                                <td><?php echo $row['Company_Country'] ?></td>
                                                <td><?php echo $row['Company_Pincode'] ?></td>
                                                <td><?php echo $row['Company_Beneficiary_Name'] ?></td>
                                                <td><?php echo $row['Company_Beneficiary_Address'] ?></td>
                                                <td><?php echo $row['Company_Beneficiary_Bank'] ?></td>
                                                <td><?php echo $row['Company_Beneficiary_Bank_Address'] ?></td>
                                                <td><?php echo $row['Company_Beneficiary_AC_No'] ?></td>
                                                <td><?php echo $row['Company_Swift_Code'] ?></td>
                                                <td><?php echo $row['Company_IFSC_Code'] ?></td>
                                                    <td>
                                                        <a href="edit_company.php?uid=<?php echo $row['Company_Id'];?>">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <a href="display_company.php?del=<?php echo $row['Company_Id']; ?>"onclick="return confirm('Are you sure?')" > 
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr><?php } ?>
                                                
                                            </tbody>
                                            
                                        </table>
                                    </div>
                                    <!-- /.card-body -->
                                </div>
                                <!-- /.card -->
                            </div>
                            <!-- /.col -->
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
        <!-- DataTables  & Plugins -->
        <script src="plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
        <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
        <script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
        <script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
        <script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
        <script src="plugins/jszip/jszip.min.js"></script>
        <script src="plugins/pdfmake/pdfmake.min.js"></script>
        <script src="plugins/pdfmake/vfs_fonts.js"></script>
        <script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
        <script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
        <script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
        <!-- AdminLTE App -->
        <script src="dist/js/adminlte.min.js"></script>
        <!-- AdminLTE for demo purposes -->
        <script src="dist/js/demo.js"></script>
        <!-- Page specific script -->
        <script>
            $(function () {
                $("#example1")
                    .DataTable({
                        responsive: true,
                        lengthChange: false,
                        autoWidth: false,
                        // buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"],
                    })
                    .buttons()
                    .container()
                    .appendTo("#example1_wrapper .col-md-6:eq(0)");
                $("#example2").DataTable({
                    paging: true,
                    lengthChange: false,
                    searching: false,
                    ordering: true,
                    info: true,
                    autoWidth: false,
                    responsive: true,
                });
            });
        </script>
    </body>
</html>
