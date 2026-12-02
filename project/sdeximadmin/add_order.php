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

if (isset($_POST['save_multiple_data'])) {

    // Retrieve values for each family head from the form using POST method
    $customer_name   = isset($_POST['customer_name']) ? trim(mysqli_real_escape_string($conn, $_POST['customer_name'])) : '';
    $company_name    = !empty($_POST['company_name']) ? trim(mysqli_real_escape_string($conn, $_POST['company_name'])) : 'SD Exim Export';
    $customer_mobile = isset($_POST['customer_mobile']) ? trim(mysqli_real_escape_string($conn, $_POST['customer_mobile'])) : '';
    $customer_city   = isset($_POST['customer_city']) ? trim(mysqli_real_escape_string($conn, $_POST['customer_city'])) : '';
    $customer_gst    = !empty($_POST['customer_gst']) ? trim(mysqli_real_escape_string($conn, $_POST['customer_gst'])) : '24ABCDE1234F1Z5';
    $date            = mysqli_real_escape_string($conn, $_POST['date']);
    $invoice_no      = isset($_POST['invoice_no']) ? trim(mysqli_real_escape_string($conn, $_POST['invoice_no'])) : '';

    // Enforce sequential SD-X invoice number format if empty or invalid
    if (empty($invoice_no) || !preg_match('/^SD-\d+$/i', $invoice_no)) {
        $max_num = 0;
        $check_inv = $conn->query("SELECT invoice_no FROM `order`");
        if ($check_inv && $check_inv->num_rows > 0) {
            while ($i_row = $check_inv->fetch_assoc()) {
                if (preg_match('/(?:SD|INV)?[^0-9]*([0-9]+)/i', trim($i_row['invoice_no']), $m)) {
                    $val = (int)$m[1];
                    if ($val > $max_num) $max_num = $val;
                }
            }
        }
        $invoice_no = "SD-" . ($max_num + 1);
    }

    $termscondition  = mysqli_real_escape_string($conn, $_POST['termscondition']);
    $tagline         = mysqli_real_escape_string($conn, $_POST['tagline']);

    // Validation for Customer Mobile Number and City
    if (empty($customer_mobile) || !preg_match('/^[0-9]{10}$/', $customer_mobile)) {
        echo "<script>alert('Error: Customer Mobile Number must be exactly 10 digits.'); history.back();</script>";
        exit();
    }
    if (empty($customer_city)) {
        echo "<script>alert('Error: Customer City is required.'); history.back();</script>";
        exit();
    }

    // Customer
    $customer_id = 0;
    if (isset($_POST['customer_id']) && !empty($_POST['customer_id'])) {
        $customer_id = mysqli_real_escape_string($conn, $_POST['customer_id']);
    } elseif (!empty($customer_name)) {
        $check_cust = $conn->query("SELECT Customer_Id FROM `customer` WHERE `Customer_Name` = '$customer_name' LIMIT 1");
        if ($check_cust && $check_cust->num_rows > 0) {
            $c_row = $check_cust->fetch_assoc();
            $customer_id = $c_row['Customer_Id'];
            $conn->query("UPDATE `customer` SET `Customer_Mobile_Number` = '$customer_mobile', `Customer_City` = '$customer_city', `Customer_GST_Number` = '$customer_gst', `Customer_Company_Name` = '$company_name' WHERE `Customer_Id` = '$customer_id'");
        } else {
            $conn->query("INSERT INTO `customer`(`Customer_Name`, `Customer_Mobile_Number`, `Customer_Email`, `Customer_Company_Name`, `Customer_GST_Number`, `Customer_City`, `Customer_Address`) 
                          VALUES ('$customer_name', '$customer_mobile', '', '$company_name', '$customer_gst', '$customer_city', '')");
            $customer_id = $conn->insert_id;
        }
    }

    // Company
    $company_id = 0;
    if (isset($_POST['company_id']) && !empty($_POST['company_id'])) {
        $company_id = mysqli_real_escape_string($conn, $_POST['company_id']);
    } elseif (!empty($company_name)) {
        $check_comp = $conn->query("SELECT Company_Id FROM `company` WHERE LOWER(Company_Name) LIKE '%sd exim%' LIMIT 1");
        if ($check_comp && $check_comp->num_rows > 0) {
            $comp_row = $check_comp->fetch_assoc();
            $company_id = $comp_row['Company_Id'];
        } else {
            $conn->query("INSERT INTO `company`(`Company_Name`, `Company_Person_Name`, `Company_Contact_Number`, `Company_Phone`, `Company_WhatsApp`, `Company_Email`, `Company_Website`, `Company_Address`, `Company_GST_Number`, `Company_IFC_Code`, `Company_City`, `Company_State`, `Company_Country`, `Company_Pincode`, `Company_Beneficiary_Name`, `Company_Beneficiary_Address`, `Company_Beneficiary_Bank`, `Company_Beneficiary_Bank_Address`, `Company_Beneficiary_AC_No`, `Company_Swift_Code`, `Company_IFSC_Code`, `Company_About`, `Company_Logo`) 
                          VALUES ('$company_name', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '')");
            $company_id = $conn->insert_id;
        }
    }
    if (empty($company_id)) {
        $company_id = 3;
    }

    // SQL1 query to insert data into the order table (including customer_mobile, customer_city, customer_gst, company_name)
    $sql1 = "INSERT INTO `order`(`customer_id`, `company_id`, `invoice_no`, `date`, `termscondition`, `tagline`, `customer_mobile`, `customer_city`, `customer_gst`, `company_name`) 
                        VALUES ('$customer_id','$company_id','$invoice_no','$date','$termscondition','$tagline','$customer_mobile','$customer_city','$customer_gst','$company_name')";


    // Execute the SQL1 query using the mysqli connection
    $conn->query($sql1);

    // Get the last inserted ID after performing an INSERT operation in the database
    $last_inserted_id = $conn->insert_id;

    // Loop through the submitted data (assuming multiple forms are submitted)
    for ($i = 0; $i < count($_POST['product_id']); $i++) {
        $product_id = isset($_POST['product_id'][$i]) ? intval($_POST['product_id'][$i]) : 0;
        if ($product_id <= 0) {
            continue;
        }

        $details = mysqli_real_escape_string($conn, $_POST['details'][$i] ?? '');

        // 8. Validate quantity as positive float
        $raw_quantity = isset($_POST['quantity'][$i]) ? floatval($_POST['quantity'][$i]) : 0;
        if ($raw_quantity <= 0) {
            echo "<script>alert('Error: Quantity must be a valid number greater than 0.'); history.back();</script>";
            exit();
        }
        $quantity = number_format($raw_quantity, 2, '.', '');

        // Unit (optional)
        $unit = isset($_POST['unit'][$i]) ? trim(mysqli_real_escape_string($conn, $_POST['unit'][$i])) : '';

        // Validate unit price as non-negative float
        $raw_price = isset($_POST['unit_price'][$i]) ? floatval($_POST['unit_price'][$i]) : 0;
        if ($raw_price < 0) {
            echo "<script>alert('Error: Price cannot be negative.'); history.back();</script>";
            exit();
        }
        $unit_price = number_format($raw_price, 2, '.', '');

        // Calculate total to 2 decimals
        $total = number_format($raw_quantity * $raw_price, 2, '.', '');

        // SQL query to insert data into the order_meta table
        $sql2 = "INSERT INTO `order_meta`(`order_id`, `product_id`, `details`, `quantity`, `unit`, `unit_price`, `total`) 
                 VALUES ('$last_inserted_id', '$product_id', '$details', '$quantity', '$unit', '$unit_price', '$total')";
        $conn->query($sql2);
    }

    // Display a JavaScript alert and redirect the user after a successful registration
    echo "<script>
        alert('Order Successfully');
        document.location.href = 'add_order.php';
    </script>";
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
                                <h1>Add Invoice</h1>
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
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label>Customer Name</label>
                                                        <input type="text" class="form-control" name="customer_name" id="customer_name" placeholder="Enter Customer Name" list="customer_list" required autocomplete="off">
                                                        <datalist id="customer_list">
                                                            <?php
                                                                $sql_customer = "SELECT DISTINCT Customer_Name FROM `customer` WHERE Customer_Name != '' ORDER BY Customer_Name ASC";
                                                                $result_customer = $conn->query($sql_customer);
                                                                if($result_customer && $result_customer->num_rows > 0) {
                                                                    while($row_customer = $result_customer->fetch_assoc()) {
                                                            ?>
                                                            <option value="<?php echo htmlspecialchars($row_customer['Customer_Name']); ?>"></option>
                                                            <?php } } ?>
                                                        </datalist>
                                                    </div>
                                                </div>

                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label>Company Name</label>
                                                        <input type="text" class="form-control" name="company_name" id="company_name" value="SD Exim Export" readonly required autocomplete="off">
                                                    </div>
                                                </div>

                                                <!-- 1. Customer Mobile Number -->
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label>Customer Mobile Number</label>
                                                        <input type="tel" class="form-control" name="customer_mobile" id="customer_mobile" placeholder="Enter Customer Mobile Number" maxlength="10" pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" required autocomplete="off">
                                                    </div>
                                                </div>

                                                <!-- 2. Customer City -->
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label>Customer City</label>
                                                        <input type="text" class="form-control" name="customer_city" id="customer_city" placeholder="Enter Customer City" required autocomplete="off">
                                                    </div>
                                                </div>

                                                <!-- 3. GST Number -->
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label>GST Number</label>
                                                        <input type="text" class="form-control text-uppercase" name="customer_gst" id="customer_gst" value="24ABCDE1234F1Z5" readonly required autocomplete="off">
                                                    </div>
                                                </div>

                                                <?php 
                                                    $maxInvoiceNum = 0;
                                                    $sql_order = "SELECT invoice_no FROM `order`";
                                                    $order_result = $conn->query($sql_order);

                                                    if ($order_result && $order_result->num_rows > 0) {
                                                        while ($project_row = $order_result->fetch_assoc()) {
                                                            $Number = trim($project_row['invoice_no']);
                                                            if (strcasecmp($Number, 'SD-I') === 0) {
                                                                $numOnly = 1;
                                                            } elseif (preg_match('/(?:SD|INV)?[^0-9]*([0-9]+)/i', $Number, $matches)) {
                                                                $numOnly = (int)$matches[1];
                                                            } else {
                                                                $numOnly = 0;
                                                            }
                                                            if ($numOnly > $maxInvoiceNum) {
                                                                $maxInvoiceNum = $numOnly;
                                                            }
                                                        }
                                                    }
                                                    $nextInvoiceNo = "SD-" . ($maxInvoiceNum + 1);
                                                ?>
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label>Invoice No</label>
                                                        <input type="text" class="form-control" name="invoice_no" id="invoice_no" value="<?php echo htmlspecialchars($nextInvoiceNo); ?>" readonly required autocomplete="off" style="background-color: #e9ecef; cursor: not-allowed; font-weight: bold;">
                                                    </div>
                                                </div>

                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label>Purchase Date</label>
                                                        <input type="text" class="form-control" name="date" id="date" value="<?php echo date('d-m-Y'); ?>" placeholder="DD-MM-YYYY" maxlength="10" required autocomplete="off" />
                                                    </div>
                                                </div>
                                                
                                            </div>
                                                <?php
                                                    // Fetch products once and pass them to JavaScript
                                                    $sql_product = "SELECT * FROM `products`";
                                                    $result_product = $conn->query($sql_product);
                                                    $products = [];
                                                    if ($result_product->num_rows > 0) {
                                                        while ($row_product = $result_product->fetch_assoc()) {
                                                            $products[] = $row_product;
                                                        }
                                                    }
                                                ?>
                                             <div id="productRows">
                                                <div class="row productRow">
                                                    <div class="col-2">
                                                        <div class="form-group">
                                                            <label>Product</label>
                                                            <select class="select form-control" name="product_id[]" required>
                                                                <option value="">Select Product</option>
                                                                <!-- Options populated by JavaScript -->
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-2">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1">Code</label>
                                                            <input type="text" class="form-control" name="details[]" placeholder="Enter Details" />
                                                        </div>
                                                    </div>
                                                    <div class="col-1">
                                                        <div class="form-group">
                                                            <label>Quantity</label>
                                                            <select class="select form-control" name="quantity[]" onchange="updateTotal(this)" required>
                                                                <option value="">Quantity</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                                <option value="6">6</option>
                                                                <option value="7">7</option>
                                                                <option value="8">8</option>
                                                                <option value="9">9</option>
                                                                <option value="10">10</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-2">
                                                        <div class="form-group">
                                                            <label>Price</label>
                                                            <input type="text" name="unit_price[]" class="form-control" placeholder="Unit Price" oninput="updateTotal(this)" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-2">
                                                        <div class="form-group">
                                                            <label>Total</label>
                                                            <input type="text" name="total[]" class="form-control" placeholder="Grand Total" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0)" class="add-more-form float-end btn btn-primary">ADD MORE</a>

                                            <div class="row mt-5">
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label>Terms & Condition</label>
                                                        <textarea  class="form-control" name="termscondition" cols="30" rows="4" required>
1. Goods once sold will not be taken back.<br>
2. Interest @18% p.a. will be charged if payment is not made within due date.<br>
3. Our risk and responsibility ceases as soon as the goods leave our premises.<br>
4. "Subject to "Rajkot Jurisdiction only. E.&.OE"<br>
                                                        </textarea>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Tag Line</label>
                                                        <input type="text" class="form-control" name="tagline" id="exampleInputEmail1" placeholder="Enter Code"  value="If You Query Fill Free Contact Us" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.card-body -->

                                        <div class="card-footer">
                                            <button type="submit" name="save_multiple_data" class="btn btn-primary">Submit</button>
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

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            // Get product list from PHP
            let products = <?php echo json_encode($products); ?>;

            // Function to populate product dropdowns
            function populateProducts(selectElement) {
                products.forEach(product => {
                    let option = new Option(product.Products_Name, product.Products_Id);
                    selectElement.add(option);
                });
            }

            // Function to initialize select2 and populate product dropdown
            function initializeSelect2() {
                $('select[name="product_id[]"]').each(function () {
                    populateProducts(this);
                });
            }

            // Add new rows dynamically
            $(document).ready(function () {
                // Initialize select2 and populate product dropdown on page load
                initializeSelect2();

                // Add more rows on button click
                $(document).on('click', '.add-more-form', function () {
                    let qtyOptions = '<option value="">Quantity</option>';
                    for (let i = 1; i <= 10; i++) {
                        qtyOptions += `<option value="${i}">${i}</option>`;
                    }

                    let newRow = `
                        <div class="row productRow mt-2">
                            <div class="col-2">
                                <div class="form-group">
                                    <label>Product</label>
                                    <select class="select form-control" name="product_id[]" required>
                                        <option value="">Select Product</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Code</label>
                                    <input type="text" class="form-control" name="details[]" placeholder="Enter Details" />
                                </div>
                            </div>
                            <div class="col-1">
                                <div class="form-group">
                                    <label>Quantity</label>
                                    <select class="select form-control" name="quantity[]" onchange="updateTotal(this)" required>
                                        ${qtyOptions}
                                    </select>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <label>Price</label>
                                    <input type="text" name="unit_price[]" class="form-control" placeholder="Unit Price" oninput="updateTotal(this)" required>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <label>Total</label>
                                    <input type="text" name="total[]" class="form-control" placeholder="Grand Total" readonly>
                                </div>
                            </div>
                            <div class="col-2 mb-3 d-flex align-items-end">
                                <button type="button" class="remove-btn btn btn-danger">Remove</button>
                            </div>
                        </div>
                    `;

                    $('#productRows').append(newRow);

                    // Re-initialize product dropdowns for the new row
                    initializeSelect2();
                });

                // Remove row on button click (delegated)
                $(document).on('click', '.remove-btn', function () {
                    $(this).closest('.productRow').remove();
                });
            });

            // Function to update the total based on quantity and unit price
            function updateTotal(element) {
                let row = $(element).closest('.productRow');
                let qtyInput = row.find('select[name="quantity[]"]');
                let priceInput = row.find('input[name="unit_price[]"]');
                let totalField = row.find('input[name="total[]"]');

                let qtyVal = parseFloat(qtyInput.val());
                let priceVal = parseFloat(priceInput.val());

                if (!isNaN(qtyVal) && qtyVal > 0 && !isNaN(priceVal) && priceVal >= 0) {
                    let total = qtyVal * priceVal;
                    totalField.val(total.toFixed(2));  // Set total with 2 decimal places
                } else {
                    totalField.val('');  // Clear total if inputs are missing or invalid
                }
            }

            // Real-time input listener for quantity and price across all rows
            $(document).on('input change keyup', 'select[name="quantity[]"], input[name="unit_price[]"]', function () {
                updateTotal(this);
            });

            // Format date as DD-MM-YYYY automatically as user types
            $('#date').on('input', function(e) {
                if (e.originalEvent && e.originalEvent.inputType === 'deleteContentBackward') {
                    return;
                }
                let val = this.value.replace(/\D/g, '').slice(0, 8);
                let formatted = '';
                if (val.length > 4) {
                    formatted = val.slice(0, 2) + '-' + val.slice(2, 4) + '-' + val.slice(4);
                } else if (val.length > 2) {
                    formatted = val.slice(0, 2) + '-' + val.slice(2);
                } else {
                    formatted = val;
                }
                this.value = formatted;
            });
        </script>

    </body>
</html>
