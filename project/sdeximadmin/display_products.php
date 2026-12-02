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
    $delete=mysqli_query($conn,"delete from products where Products_Id='$del'");
    echo ("<script language='javascript'>window.alert('Products Delete Successfully');window.location.href='display_products.php';</script>"); 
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
        <style>
            .product-detail__content {
                max-height: 6em;
                overflow: hidden;
                line-height: 1.5;
            }

            .product-detail__content.is-expanded {
                max-height: none;
            }
        </style>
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
                                <h1>Products List</h1>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active">Products</li>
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
                                                    <th>Products Name</th>
                                                    <th>Code</th>
                                                    <th>Short Detail</th>
                                                    <th>Detail</th>
                                                    <th>Image1</th>
                                                    <th>Image2</th>
                                                    <th>Image3</th>
                                                    <th>Image4</th>
                                                    <th>Edit</th>
                                                    <th>Delete</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $sql =  "SELECT * FROM `products` ORDER BY Products_Id  DESC";
                                                    $result = $conn->query($sql);
                                                    if($result->num_rows>0)
                                                    while($row = $result->fetch_assoc()){
                                                ?>
                                                <tr>
                                                    <td><?php echo $row['Products_Name'] ?></td>
                                                    <td><?php echo $row['Products_Code'] ?></td>
                                                    <td>
                                                        <div class="product-detail">
                                                            <div class="product-detail__content"><?php echo $row['Products_Short_Detail'] ?></div>
                                                            <button type="button" class="btn btn-link btn-sm p-0 product-detail__toggle" aria-expanded="false" hidden>Read More</button>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="product-detail">
                                                            <div class="product-detail__content"><?php echo $row['Products_Detail'] ?></div>
                                                            <button type="button" class="btn btn-link btn-sm p-0 product-detail__toggle" aria-expanded="false" hidden>Read More</button>
                                                        </div>
                                                    </td>
                                                    <td><img style="height: 30px; width: 40px;" src="image/products/153X470/<?php echo $row['Products_Image1']; ?>" /></td>
                                                    <td><img style="height: 30px; width: 40px;" src="image/products/262X305/<?php echo $row['Products_Image2'] ?>" ></td>
                                                    <td><img style="height: 30px; width: 40px;" src="image/products/570X570/<?php echo $row['Products_Image3'] ?>"></td>
                                                    <td><img style="height: 30px; width: 40px;" src="image/products/1170X607/<?php echo $row['Products_Image4'] ?>"></td>
                                                    <td>
                                                        <a href="edit_products.php?uid=<?php echo $row['Products_Id'];?>">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <a href="display_products.php?del=<?php echo $row['Products_Id']; ?>"onclick="return confirm('Are you sure?')" > 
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
            function refreshProductDetailToggles() {
                $("#example1 .product-detail").each(function () {
                    const content = this.querySelector(".product-detail__content");
                    const toggle = this.querySelector(".product-detail__toggle");

                    if (!content.classList.contains("is-expanded")) {
                        toggle.hidden = content.scrollHeight <= content.clientHeight + 1;
                    }
                });
            }

            $(function () {
                $("#example1")
                    .DataTable({
                        responsive: true,
                        lengthChange: false,
                        autoWidth: false,
                        drawCallback: refreshProductDetailToggles,
                        // buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"],
                    })
                    .buttons()
                    .container()
                    .appendTo("#example1_wrapper .col-md-6:eq(0)");

                $("#example1").on("click", ".product-detail__toggle", function () {
                    const content = this.parentElement.querySelector(".product-detail__content");
                    const expanded = content.classList.toggle("is-expanded");
                    this.textContent = expanded ? "Read Less" : "Read More";
                    this.setAttribute("aria-expanded", expanded);
                });

                $(window).on("resize", refreshProductDetailToggles);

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
