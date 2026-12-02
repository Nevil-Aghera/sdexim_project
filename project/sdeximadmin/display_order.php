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
    $del = mysqli_real_escape_string($conn, $_REQUEST['del']);
    mysqli_query($conn, "DELETE FROM `order_meta` WHERE order_id='$del'");
    $delete = mysqli_query($conn, "DELETE FROM `order` WHERE Order_Id='$del'");
    echo ("<script language='javascript'>window.alert('Order Delete Successfully');window.location.href='display_order.php';</script>"); 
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
                                <h1>Invoice List</h1>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active">Invoice</li>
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
                                                    <th>Invoice No</th>
                                                    <th>Customer Name</th>
                                                    <th>Customer Mobile Number</th>
                                                    <th>Customer City</th>
                                                    <th>Date</th>
                                                    <th>Edit</th>
                                                    <th>Delete</th>
                                                    <th>Downloads</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                   $sql_order =  "SELECT * FROM `order` ORDER BY Order_Id  DESC";
                                                   $result_order = $conn->query($sql_order);
                                                   if($result_order->num_rows>0)
                                                   while($row_order = $result_order->fetch_assoc()){
                                                       $customer = $row_order['customer_id'];
                                                       $Order_Id = $row_order['Order_Id'];
                                                ?>
                                                <tr>
                                                <td data-order="<?php echo (int)preg_replace('/[^0-9]/', '', $row_order['invoice_no']); ?>"><?php echo htmlspecialchars($row_order['invoice_no']); ?></td>
                                                 <td>
                                                    <?php 
                                                        $cust_name = '';
                                                        if (!empty($row_order['customer_name'])) {
                                                            $cust_name = $row_order['customer_name'];
                                                        } elseif (!empty($customer)) {
                                                            $sql_customer = "SELECT * FROM customer WHERE Customer_Id = '$customer'";
                                                            $result_customer = $conn->query($sql_customer);
                                                            if($result_customer && $result_customer->num_rows > 0) {
                                                                while ($row_customer = $result_customer->fetch_assoc()) {
                                                                    $cust_name = $row_customer['Customer_Name'];
                                                                }
                                                            }
                                                        }
                                                        echo !empty($cust_name) ? htmlspecialchars($cust_name) : '-';
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $cust_mobile = '';
                                                        if (!empty($row_order['customer_mobile']) && $row_order['customer_mobile'] !== '0') {
                                                            $cust_mobile = $row_order['customer_mobile'];
                                                        } elseif (!empty($customer)) {
                                                            $sql_customer_mobile = "SELECT * FROM customer WHERE Customer_Id = '$customer'";
                                                            $result_customer_mobile = $conn->query($sql_customer_mobile);
                                                            if($result_customer_mobile && $result_customer_mobile->num_rows > 0) {
                                                                while ($row_customer_mobile = $result_customer_mobile->fetch_assoc()) {
                                                                    $cust_mobile = $row_customer_mobile['Customer_Mobile_Number'];
                                                                }
                                                            }
                                                        }
                                                        echo (!empty($cust_mobile) && $cust_mobile !== '0') ? htmlspecialchars($cust_mobile) : '-';
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $cust_city = '';
                                                        if (!empty($row_order['customer_city'])) {
                                                            $cust_city = $row_order['customer_city'];
                                                        } elseif (!empty($customer)) {
                                                            $sql_customer_city = "SELECT * FROM customer WHERE Customer_Id = '$customer'";
                                                            $result_customer_city = $conn->query($sql_customer_city);
                                                            if($result_customer_city && $result_customer_city->num_rows > 0) {
                                                                while ($row_customer_city = $result_customer_city->fetch_assoc()) {
                                                                    $cust_city = $row_customer_city['Customer_City'];
                                                                }
                                                            }
                                                        }
                                                        echo !empty($cust_city) ? htmlspecialchars($cust_city) : '-';
                                                    ?>
                                                </td>
                                                <td><?php echo $row_order['date']; ?></td>
                                                <td>
                                                    <a href="edit_order.php?Order_Id=<?php echo $row_order['Order_Id']; ?>">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                </td>
                                                    <td>
                                                        <a href="display_order.php?del=<?php echo $row_order['Order_Id']; ?>"onclick="return confirm('Are you sure?')" > 
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                    <a class="btn btn-sm btn-warning text-white" href="download_order.php?Order_Id=<?php echo $Order_Id; ?>" target="_blank">Invoice Download</a>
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
