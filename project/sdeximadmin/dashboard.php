<?php
    session_start();
    if (empty($_SESSION['username'])) {
        header('Location: index.php');
        exit();
    }
    if(isset($_SESSION['role']) && $_SESSION['role'] == 2){
        header('Location: ../index.php');
        exit();
    }
    include 'include/config.php';

    $order_count = 0;
    $user_count = 0;
    $customer_count = 0;
    $total_sales_revenue = 0;
    $rajkot_customer_count = 0;
    $rajkot_order_count = 0;
    $today_order_count = 0;

    $monthly_sales = array_fill(1, 12, 0);
    $monthly_orders = array_fill(1, 12, 0);
    $calendar_orders = [];
    $recent_sales = [];

    if (isset($conn) && $conn) {
        $res_order = @mysqli_query($conn, "SELECT COUNT(*) as total FROM `order`");
        if ($res_order && $row = mysqli_fetch_assoc($res_order)) {
            $order_count = (int)$row['total'];
        }

        // Today's orders count
        $today_formats = [date('d/m/Y'), date('d-m-Y'), date('Y-m-d'), date('j/n/Y'), date('j-n-Y')];
        $today_escaped = "'" . implode("','", $today_formats) . "'";
        $res_today = @mysqli_query($conn, "SELECT COUNT(*) as total FROM `order` WHERE `date` IN ($today_escaped)");
        if ($res_today && $row = mysqli_fetch_assoc($res_today)) {
            $today_order_count = (int)$row['total'];
        }

        $res_user = @mysqli_query($conn, "SELECT COUNT(*) as total FROM `user`");
        if ($res_user && $row = mysqli_fetch_assoc($res_user)) {
            $user_count = (int)$row['total'];
        }

        $res_cust = @mysqli_query($conn, "SELECT COUNT(*) as total FROM `customer`");
        if ($res_cust && $row = mysqli_fetch_assoc($res_cust)) {
            $customer_count = (int)$row['total'];
        }

        $res_rajkot_cust = @mysqli_query($conn, "SELECT COUNT(*) as total FROM `customer` WHERE LOWER(TRIM(Customer_City)) LIKE '%rajkot%'");
        if ($res_rajkot_cust && $row = mysqli_fetch_assoc($res_rajkot_cust)) {
            $rajkot_customer_count = (int)$row['total'];
        }

        // Real-Time Total Revenue: calculate sum of active orders from order_meta
        $res_rev = @mysqli_query($conn, "SELECT COALESCE(SUM(om.total), 0) as total FROM `order_meta` om INNER JOIN `order` o ON om.order_id = o.Order_Id");
        if ($res_rev && $row = mysqli_fetch_assoc($res_rev)) {
            $total_sales_revenue = (float)$row['total'];
        }

        // Fetch all orders with item total for calendar click integration and real-time sales graph
        $q_orders = "SELECT o.Order_Id, o.invoice_no, o.date, c.Customer_Name, c.Customer_Mobile_Number, c.Customer_City, COALESCE(SUM(om.total), 0) as total_amount
                     FROM `order` o 
                     LEFT JOIN customer c ON o.customer_id = c.Customer_Id 
                     LEFT JOIN `order_meta` om ON o.Order_Id = om.order_id
                     GROUP BY o.Order_Id
                     ORDER BY o.Order_Id DESC";
        $res_cal_orders = @mysqli_query($conn, $q_orders);
        if ($res_cal_orders) {
            while ($cal_row = mysqli_fetch_assoc($res_cal_orders)) {
                $raw_date = trim($cal_row['date']);
                $formatted_date = '';
                $order_month = 0;

                if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $raw_date, $matches)) {
                    $formatted_date = sprintf('%04d-%02d-%02d', $matches[3], $matches[2], $matches[1]);
                    $order_month = (int)$matches[2];
                } elseif (preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/', $raw_date, $matches)) {
                    $formatted_date = sprintf('%04d-%02d-%02d', $matches[1], $matches[2], $matches[3]);
                    $order_month = (int)$matches[2];
                } else {
                    $ts = strtotime($raw_date);
                    if ($ts) {
                        $formatted_date = date('Y-m-d', $ts);
                        $order_month = (int)date('n', $ts);
                    }
                }

                $ord_amount = (float)$cal_row['total_amount'];

                if ($order_month >= 1 && $order_month <= 12) {
                    $monthly_sales[$order_month] += $ord_amount;
                    $monthly_orders[$order_month] += 1;
                }

                if (!empty($cal_row['Customer_City']) && stripos($cal_row['Customer_City'], 'rajkot') !== false) {
                    $rajkot_order_count++;
                }

                // Populate Recent Sales list (up to 10 recent orders)
                if (count($recent_sales) < 10) {
                    $cname = !empty($cal_row['Customer_Name']) ? trim($cal_row['Customer_Name']) : 'Walk-in Customer';

                    $raw_d = trim($cal_row['date'] ?? '');
                    $disp_d = $raw_d;
                    if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $raw_d, $dm)) {
                        $disp_d = (int)$dm[1] . '/' . (int)$dm[2] . '/' . $dm[3];
                    } elseif (preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/', $raw_d, $dm)) {
                        $disp_d = (int)$dm[3] . '/' . (int)$dm[2] . '/' . $dm[1];
                    } elseif (!empty($raw_d) && ($ts = strtotime($raw_d))) {
                        $disp_d = date('j/n/Y', $ts);
                    }

                    $inv_no = !empty($cal_row['invoice_no']) ? $cal_row['invoice_no'] : ('INV-' . str_pad($cal_row['Order_Id'], 6, '0', STR_PAD_LEFT));

                    $recent_sales[] = [
                        'order_id' => $cal_row['Order_Id'],
                        'invoice_no' => $inv_no,
                        'customer_name' => $cname,
                        'total_amount' => $ord_amount,
                        'date' => $disp_d
                    ];
                }

                if ($formatted_date) {
                    if (!isset($calendar_orders[$formatted_date])) {
                        $calendar_orders[$formatted_date] = [];
                    }
                    $calendar_orders[$formatted_date][] = [
                        'order_id' => $cal_row['Order_Id'],
                        'invoice_no' => $cal_row['invoice_no'],
                        'customer_name' => !empty($cal_row['Customer_Name']) ? $cal_row['Customer_Name'] : 'Customer',
                        'mobile' => !empty($cal_row['Customer_Mobile_Number']) ? $cal_row['Customer_Mobile_Number'] : '',
                        'city' => !empty($cal_row['Customer_City']) ? $cal_row['Customer_City'] : '',
                        'total_amount' => $ord_amount,
                        'date' => $cal_row['date']
                    ];
                }
            }
            // Sort Recent Sales in ascending order: SD-1, SD-2, SD-3, SD-4... to match Invoice list
            if (!empty($recent_sales)) {
                usort($recent_sales, function ($a, $b) {
                    preg_match('/\d+/', $a['invoice_no'], $ma);
                    preg_match('/\d+/', $b['invoice_no'], $mb);
                    $na = !empty($ma[0]) ? (int)$ma[0] : (int)$a['order_id'];
                    $nb = !empty($mb[0]) ? (int)$mb[0] : (int)$b['order_id'];
                    return $na <=> $nb;
                });
            }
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
        <!-- Ionicons -->
        <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" />
        <!-- Tempusdominus Bootstrap 4 -->
        <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css" />
        <!-- iCheck -->
        <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css" />
        <!-- JQVMap -->
        <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css" />
        <!-- Theme style -->
        <link rel="stylesheet" href="dist/css/adminlte.min.css" />
        <!-- overlayScrollbars -->
        <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css" />
        <!-- Daterange picker -->
        <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css" />
        <!-- summernote -->
        <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css" />
    </head>
    <body class="hold-transition sidebar-mini layout-fixed">
        <div class="wrapper">
            <!-- Preloader -->
            <div class="preloader flex-column justify-content-center align-items-center">
                <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60" />
            </div>

            <!-- header -->
            <?php include 'include/header.php'; ?>
            <!-- /.header -->

            <!-- Sidebar  -->
            <?php include 'include/sidebar.php'; ?>
            <!-- Sidebar  -->

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- Content Header (Page header) -->
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1 class="m-0">Dashboard</h1>
                            </div>
                            <!-- /.col -->
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active">Dashboard v1</li>
                                </ol>
                            </div>
                            <!-- /.col -->
                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /.container-fluid -->
                </div>
                <!-- /.content-header -->

                <!-- Main content -->
                <section class="content">
                    <div class="container-fluid">
                        <!-- Small boxes (Stat box) -->
                        <div class="row">
                            <div class="col-lg-3 col-6">
                                <!-- small box -->
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3><?php echo $order_count; ?></h3>

                                        <p>New Orders</p>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ion-bag"></i>
                                    </div>
                                    <a href="display_order.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                            <!-- ./col -->
                            <div class="col-lg-3 col-6">
                                <!-- small box -->
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h3>Rs <?php echo number_format($total_sales_revenue); ?></h3>

                                        <p>Total Revenue</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-rupee-sign"></i>
                                    </div>
                                    <a href="display_order.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                            <!-- ./col -->
                            <div class="col-lg-3 col-6">
                                <!-- small box -->
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <h3><?php echo $user_count; ?></h3>

                                        <p>User Registrations</p>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ion-person-add"></i>
                                    </div>
                                    <a href="display_user.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                            <!-- ./col -->
                            <div class="col-lg-3 col-6">
                                <!-- small box -->
                                <div class="small-box bg-danger">
                                    <div class="inner">
                                        <h3><?php echo $customer_count; ?></h3>

                                        <p>Total Customers</p>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ion-person-stalker"></i>
                                    </div>
                                    <a href="display_customer.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                            <!-- ./col -->
                        </div>
                        <!-- /.row -->
                        <!-- Main row -->
                        <div class="row">
                            <!-- Left col -->
                            <section class="col-lg-7 connectedSortable">
                                <!-- Custom tabs (Charts with tabs)-->
                                <div class="card" id="sales-card-widget">
                                    <div class="card-header border-0 d-flex justify-content-between align-items-center">
                                        <h3 class="card-title mb-0">
                                            <i class="far fa-square mr-2"></i>
                                            Sales
                                        </h3>
                                        <div class="card-tools ml-auto">
                                            <ul class="nav nav-pills ml-auto">
                                                <li class="nav-item">
                                                    <a class="nav-link active btn-sm" href="#revenue-chart" data-toggle="tab" style="padding: 4px 16px; border-radius: 6px; font-weight: 500;">Area</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body pt-2 pb-3">
                                        <!-- Custom Legend above Chart -->
                                        <div class="sales-custom-legend d-flex justify-content-center align-items-center mb-3">
                                            <div class="legend-item d-flex align-items-center mr-4">
                                                <span class="legend-swatch legend-swatch-revenue mr-2"></span>
                                                <span class="legend-text">Order Revenue (Rs)</span>
                                            </div>
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-swatch legend-swatch-orders mr-2"></span>
                                                <span class="legend-text">Orders Count</span>
                                            </div>
                                        </div>
                                        <div class="tab-content p-0">
                                            <!-- Chart - Sales -->
                                            <div class="chart tab-pane active" id="revenue-chart" style="position: relative; height: 320px;">
                                                <canvas id="revenue-chart-canvas" height="320" style="height: 320px; width: 100%;"></canvas>
                                            </div>
                                        </div>
                                        <p class="text-muted small mt-2 mb-0" id="sales-chart-note" style="color: #6c757d; font-size: 0.82rem;">Jan 2027 amount is a sample test order.</p>
                                    </div>
                                    <!-- /.card-body -->
                                </div>
                                <style>
                                    .sales-custom-legend {
                                        font-size: 0.875rem;
                                        font-weight: 500;
                                    }
                                    .sales-custom-legend .legend-swatch {
                                        display: inline-block;
                                        width: 34px;
                                        height: 12px;
                                        border-radius: 2px;
                                        flex-shrink: 0;
                                    }
                                    .sales-custom-legend .legend-swatch-revenue {
                                        background-color: rgba(40, 167, 69, 0.35);
                                        border: 2px solid #28a745;
                                    }
                                    .sales-custom-legend .legend-swatch-orders {
                                        background-color: rgba(54, 162, 235, 0.7);
                                        border: 2px solid #3a8fc7;
                                    }
                                    .dark-mode .sales-custom-legend .legend-text {
                                        color: #c2c7d0;
                                    }
                                    body:not(.dark-mode) .sales-custom-legend .legend-text {
                                        color: #495057;
                                    }
                                </style>
                                <!-- Calendar -->
                                <div class="card bg-gradient-success">
                                    <div class="card-header border-0">
                                        <h3 class="card-title">
                                            <i class="far fa-calendar-alt"></i>
                                            Calendar
                                        </h3>
                                        <!-- tools card -->
                                        <div class="card-tools">
                                            <!-- button with a dropdown -->
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown" data-offset="-52">
                                                    <i class="fas fa-bars"></i>
                                                </button>
                                                <div class="dropdown-menu" role="menu">
                                                    <a href="#" class="dropdown-item" data-toggle="modal" data-target="#modal-add-event">Add new event</a>
                                                    <a href="javascript:void(0)" class="dropdown-item" id="btn-clear-events">Clear events</a>
                                                    <div class="dropdown-divider"></div>
                                                    <a href="javascript:void(0)" class="dropdown-item" id="btn-view-today">View today</a>
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-success btn-sm" data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <button type="button" class="btn btn-success btn-sm" data-card-widget="remove">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                        <!-- /. tools -->
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body pt-0">
                                        <!--The calendar -->
                                        <div id="calendar" style="width: 100%;"></div>
                                    </div>
                                    <!-- /.card-body -->
                                </div>
                                <!-- /.card -->
                            </section>
                            <!-- /.Left col -->
                            <!-- right col (We are only adding the ID to make the widgets sortable)-->
                            <section class="col-lg-5 connectedSortable">
                                <!-- Recent Sales Card -->
                                <div class="card shadow-sm border-0" style="border-radius: 12px; background: #ffffff; margin-bottom: 20px;">
                                    <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center pt-3 px-3 pb-2">
                                        <h3 class="card-title font-weight-bold text-dark mb-0" style="font-size: 1.15rem; letter-spacing: -0.2px;">
                                            Recent Sales
                                        </h3>
                                        <a href="display_order.php" class="btn btn-sm btn-outline-secondary px-3 py-1" style="border-radius: 8px; font-weight: 500; font-size: 0.85rem; color: #475569; border: 1px solid #e2e8f0; background: #ffffff;">
                                            View All
                                        </a>
                                    </div>
                                    <div class="card-body p-0">
                                        <?php if (!empty($recent_sales)): ?>
                                            <div class="list-group list-group-flush" style="border-radius: 0 0 12px 12px;">
                                                <?php foreach ($recent_sales as $sale): ?>
                                                    <a href="download_order.php?Order_Id=<?php echo urlencode($sale['order_id']); ?>" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-3 py-3" style="border: none; border-bottom: 1px solid #f1f5f9; text-decoration: none; transition: background-color 0.15s ease;">
                                                        <div class="pr-2" style="min-width: 0;">
                                                            <div class="font-weight-bold text-dark" style="font-size: 0.98rem; line-height: 1.25;"><?php echo htmlspecialchars($sale['invoice_no']); ?></div>
                                                            <div class="text-muted" style="font-size: 0.85rem; margin-top: 4px;"><?php echo htmlspecialchars($sale['customer_name']); ?></div>
                                                        </div>
                                                        <div class="text-right pl-2" style="flex-shrink: 0;">
                                                            <div class="font-weight-bold" style="color: #15803d; font-size: 1.05rem; line-height: 1.25;">₹<?php echo number_format($sale['total_amount'], 0); ?></div>
                                                            <div class="text-muted" style="font-size: 0.85rem; margin-top: 4px;"><?php echo htmlspecialchars($sale['date']); ?></div>
                                                        </div>
                                                    </a>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="p-4 text-center text-muted">
                                                <i class="fas fa-receipt fa-2x mb-2 text-secondary" style="opacity: 0.4;"></i>
                                                <p class="mb-0">No recent sales found</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <!-- /.card -->

                                <!-- Sales Graph (Real-Time) - Invoices by Area -->
                                <div class="card shadow-sm border-0" id="card-invoice-area" style="background: #ffffff; border-radius: 12px; box-shadow: 0 2px 14px rgba(0, 0, 0, 0.04); margin-bottom: 20px;">
                                    <div class="card-header border-0 d-flex justify-content-between align-items-center bg-transparent pt-3 px-4 pb-2">
                                        <h3 class="card-title font-weight-bold mb-0 text-dark" style="font-size: 1.05rem; letter-spacing: -0.2px; color: #1e293b;">
                                            <i class="fas fa-chart-pie mr-2 text-dark" style="font-size: 1.15rem; vertical-align: -1px;"></i>
                                            Sales Graph (Real-Time)
                                        </h3>

                                        <div class="card-tools ml-auto">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse" style="color: #94a3b8; font-size: 0.95rem; padding: 2px 6px;">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove" style="color: #94a3b8; font-size: 0.95rem; padding: 2px 6px;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body pt-2 pb-4 px-3">
                                        <!-- Donut Chart Container (height ~260px) with Center Overlay -->
                                        <div class="position-relative d-flex justify-content-center align-items-center" style="height: 260px; width: 100%;">
                                            <canvas class="chart" id="line-chart" height="260" style="height: 260px; max-height: 260px; width: 100%;"></canvas>
                                            
                                            <!-- Center Total (28px, weight 500 + 'invoices' label) -->
                                            <div class="invoice-donut-center" id="invoice-donut-center" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; pointer-events: none; line-height: 1;">
                                                <div id="invoice-donut-total" style="font-size: 28px; font-weight: 500; color: #1e293b; letter-spacing: -0.5px;">4</div>
                                                <div class="invoice-donut-sublabel" style="font-size: 13px; font-weight: 400; color: #64748b; margin-top: 5px;">invoices</div>
                                            </div>
                                        </div>

                                        <!-- Custom Legend Below Chart -->
                                        <div class="invoice-area-legend d-flex justify-content-center align-items-center flex-wrap mt-3" id="invoice-area-legend" style="gap: 18px;">
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-square mr-2" style="background-color: #007bff; width: 14px; height: 14px; border-radius: 3px; display: inline-block;"></span>
                                                <span class="legend-label" id="legend-label-rajkot" style="font-size: 13.5px; font-weight: 500; color: #475569;">Rajkot (1)</span>
                                            </div>
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-square mr-2" style="background-color: #28a745; width: 14px; height: 14px; border-radius: 3px; display: inline-block;"></span>
                                                <span class="legend-label" id="legend-label-other" style="font-size: 13.5px; font-weight: 500; color: #475569;">Other India (3)</span>
                                            </div>
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-square mr-2" style="background-color: #ffc107; width: 14px; height: 14px; border-radius: 3px; display: inline-block;"></span>
                                                <span class="legend-label" id="legend-label-export" style="font-size: 13.5px; font-weight: 500; color: #475569;">Export (0)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <style>
                                    body.dark-mode #card-invoice-area {
                                        background: #343a40 !important;
                                    }
                                    body.dark-mode #card-invoice-area .card-title,
                                    body.dark-mode #invoice-donut-total {
                                        color: #ffffff !important;
                                    }
                                    body.dark-mode .invoice-donut-sublabel {
                                        color: #adb5bd !important;
                                    }
                                    body.dark-mode .invoice-area-legend .legend-label {
                                        color: #cbd5e1 !important;
                                    }
                                </style>
                                <!-- /.card -->
                            </section>
                            <!-- right col -->
                        </div>
                        <!-- /.row (main row) -->
                    </div>
                    <!-- /.container-fluid -->
                </section>
                <!-- /.content -->
            </div>
            <!-- /.content-wrapper -->
            <!-- footer -->
            <?php include 'include/footer.php'; ?>
            <!-- /.footer -->

            <!-- Bounce Rate Modal -->
            <div class="modal fade" id="modal-bounce-rate">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h4 class="modal-title"><i class="fas fa-chart-line mr-2"></i>Bounce Rate & Traffic Analytics</h4>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4 text-center border-right">
                                    <h2 class="text-success font-weight-bold">53%</h2>
                                    <p class="text-muted">Average Bounce Rate</p>
                                    <span class="badge badge-success"><i class="fas fa-arrow-down mr-1"></i>2.4% improved</span>
                                </div>
                                <div class="col-md-4 text-center border-right">
                                    <h2 class="text-info font-weight-bold">3m 42s</h2>
                                    <p class="text-muted">Avg. Session Duration</p>
                                    <span class="badge badge-info"><i class="fas fa-arrow-up mr-1"></i>12% increase</span>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h2 class="text-warning font-weight-bold">4.2</h2>
                                    <p class="text-muted">Pages per Session</p>
                                    <span class="badge badge-warning text-white">Optimal</span>
                                </div>
                            </div>
                            <hr />
                            <h5 class="mb-3 font-weight-bold"><i class="fas fa-globe mr-2"></i>Traffic Sources Breakdown</h5>
                            <div class="progress-group mb-2">
                                Organic Search
                                <span class="float-right"><b>42%</b> / 100%</span>
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-primary" style="width: 42%"></div>
                                </div>
                            </div>
                            <div class="progress-group mb-2">
                                Direct Traffic
                                <span class="float-right"><b>28%</b> / 100%</span>
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-success" style="width: 28%"></div>
                                </div>
                            </div>
                            <div class="progress-group mb-2">
                                Referral / B2B Portals
                                <span class="float-right"><b>18%</b> / 100%</span>
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-warning" style="width: 18%"></div>
                                </div>
                            </div>
                            <div class="progress-group mb-2">
                                Social & Email Campaigns
                                <span class="float-right"><b>12%</b> / 100%</span>
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-danger" style="width: 12%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <a href="display_products.php" class="btn btn-outline-primary"><i class="fas fa-boxes mr-1"></i>View Products</a>
                            <a href="display_contact.php" class="btn btn-outline-success"><i class="fas fa-envelope mr-1"></i>View Customer Inquiries</a>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Control Sidebar -->
            <aside class="control-sidebar control-sidebar-dark">
                <!-- Control sidebar content goes here -->
            </aside>
            <!-- /.control-sidebar -->
        </div>
        <!-- ./wrapper -->

        <!-- Add Event Modal -->
        <div class="modal fade" id="modal-add-event" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h4 class="modal-title"><i class="far fa-calendar-plus mr-2"></i>Add Calendar Event</h4>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="event-title">Event Title</label>
                            <input type="text" id="event-title" class="form-control" placeholder="e.g. Export Shipment Dispatch, Client Meeting" />
                        </div>
                        <div class="form-group">
                            <label for="event-date">Date</label>
                            <input type="date" id="event-date" class="form-control" value="<?php echo date('Y-m-d'); ?>" />
                        </div>
                        <div class="form-group">
                            <label for="event-notes">Notes / Details</label>
                            <textarea id="event-notes" class="form-control" rows="3" placeholder="Optional notes..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" id="btn-save-event"><i class="fas fa-check mr-1"></i>Save Event</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders for Selected Date Modal -->
        <div class="modal fade" id="modal-date-orders" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h4 class="modal-title"><i class="fas fa-calendar-check mr-2"></i>Orders for <span id="modal-order-date-display"></span></h4>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="modal-date-orders-body">
                        <!-- Populated dynamically via JS -->
                    </div>
                    <div class="modal-footer justify-content-between">
                        <a href="add_order.php" class="btn btn-outline-success"><i class="fas fa-plus mr-1"></i>Create New Order</a>
                        <a href="display_order.php" class="btn btn-primary"><i class="fas fa-list mr-1"></i>View All Orders</a>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- jQuery -->
        <script src="plugins/jquery/jquery.min.js"></script>
        <!-- jQuery UI 1.11.4 -->
        <script src="plugins/jquery-ui/jquery-ui.min.js"></script>
        <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
        <script>
            $.widget.bridge("uibutton", $.ui.button);
        </script>
        <!-- Bootstrap 4 -->
        <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- ChartJS -->
        <script src="plugins/chart.js/Chart.min.js"></script>
        <!-- Sparkline -->
        <script src="plugins/sparklines/sparkline.js"></script>
        <!-- JQVMap -->
        <script src="plugins/jqvmap/jquery.vmap.min.js"></script>
        <script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
        <script src="plugins/jqvmap/maps/jquery.vmap.world.js"></script>
        <!-- jQuery Knob Chart -->
        <script src="plugins/jquery-knob/jquery.knob.min.js"></script>
        <!-- daterangepicker -->
        <script src="plugins/moment/moment.min.js"></script>
        <script src="plugins/daterangepicker/daterangepicker.js"></script>
        <!-- Tempusdominus Bootstrap 4 -->
        <script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <!-- Summernote -->
        <script src="plugins/summernote/summernote-bs4.min.js"></script>
        <!-- overlayScrollbars -->
        <script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
        <!-- AdminLTE App -->
        <script src="dist/js/adminlte.js"></script>
        <!-- AdminLTE for demo purposes -->
        <script src="dist/js/demo.js"></script>
        <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
        <script>
            window.DB_CALENDAR_ORDERS = <?php echo json_encode($calendar_orders ?? []); ?>;
            window.DB_SALES_DATA = {
                monthlySales: <?php echo json_encode(array_values($monthly_sales)); ?>,
                monthlyOrders: <?php echo json_encode(array_values($monthly_orders)); ?>,
                totalRevenue: <?php echo (float)$total_sales_revenue; ?>,
                totalOrders: <?php echo (int)$order_count; ?>,
                todayOrders: <?php echo (int)$today_order_count; ?>,
                rajkotCustomers: <?php echo (int)$rajkot_customer_count; ?>,
                rajkotOrders: <?php echo (int)$rajkot_order_count; ?>
            };
        </script>
        <script src="dist/js/pages/dashboard.js"></script>
    </body>
</html>
