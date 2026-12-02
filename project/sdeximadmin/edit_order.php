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

$Order_Id = isset($_GET['Order_Id']) ? (int)$_GET['Order_Id'] : 0;
if (!$Order_Id) {
    header("Location: display_order.php");
    exit();
}

// Fetch existing order details
$sql_order = "SELECT * FROM `order` WHERE Order_Id = '$Order_Id' LIMIT 1";
$res_order = $conn->query($sql_order);
if (!$res_order || $res_order->num_rows == 0) {
    echo "<script>alert('Invoice not found'); window.location.href='display_order.php';</script>";
    exit();
}
$order = $res_order->fetch_assoc();

$customer_id = (int)$order['customer_id'];
$customer_name = $order['customer_name'] ?? '';
$customer_mobile = $order['customer_mobile'] ?? '';
$customer_city = $order['customer_city'] ?? '';
$customer_gst = $order['customer_gst'] ?? ($order['gst_no'] ?? '');

// Fallback to customer table if order columns were empty
if (!empty($customer_id)) {
    $res_c = $conn->query("SELECT * FROM customer WHERE Customer_Id = '$customer_id' LIMIT 1");
    if ($res_c && $c_row = $res_c->fetch_assoc()) {
        if (empty($customer_name)) $customer_name = $c_row['Customer_Name'];
        if (empty($customer_mobile) || $customer_mobile == '0') $customer_mobile = $c_row['Customer_Mobile_Number'];
        if (empty($customer_city)) $customer_city = $c_row['Customer_City'];
        if (empty($customer_gst)) $customer_gst = $c_row['Customer_GST_Number'];
    }
}

// Update submission handler
if (isset($_POST['update_order'])) {

    $customer_name   = isset($_POST['customer_name']) ? trim(mysqli_real_escape_string($conn, $_POST['customer_name'])) : '';
    $company_name    = !empty($_POST['company_name']) ? trim(mysqli_real_escape_string($conn, $_POST['company_name'])) : 'SD Exim Export';
    $customer_mobile = isset($_POST['customer_mobile']) ? trim(mysqli_real_escape_string($conn, $_POST['customer_mobile'])) : '';
    $customer_city   = isset($_POST['customer_city']) ? trim(mysqli_real_escape_string($conn, $_POST['customer_city'])) : '';
    $customer_gst    = !empty($_POST['customer_gst']) ? trim(mysqli_real_escape_string($conn, $_POST['customer_gst'])) : '24ABCDE1234F1Z5';
    $date            = mysqli_real_escape_string($conn, $_POST['date']);
    $invoice_no      = mysqli_real_escape_string($conn, $_POST['invoice_no']);
    $termscondition  = mysqli_real_escape_string($conn, $_POST['termscondition']);
    $tagline         = mysqli_real_escape_string($conn, $_POST['tagline']);

    // Validation
    if (empty($customer_mobile) || !preg_match('/^[0-9]{10}$/', $customer_mobile)) {
        echo "<script>alert('Error: Customer Mobile Number must be exactly 10 digits.'); history.back();</script>";
        exit();
    }
    if (empty($customer_city)) {
        echo "<script>alert('Error: Customer City is required.'); history.back();</script>";
        exit();
    }

    // Update customer record
    if (!empty($customer_id)) {
        $conn->query("UPDATE `customer` SET 
            `Customer_Name` = '$customer_name',
            `Customer_Mobile_Number` = '$customer_mobile',
            `Customer_City` = '$customer_city',
            `Customer_GST_Number` = '$customer_gst',
            `Customer_Company_Name` = '$company_name'
            WHERE `Customer_Id` = '$customer_id'");
    }

    // Update order record
    $sql_up_order = "UPDATE `order` SET 
        `customer_name`   = '$customer_name',
        `company_name`    = '$company_name',
        `customer_mobile` = '$customer_mobile',
        `customer_city`   = '$customer_city',
        `customer_gst`    = '$customer_gst',
        `invoice_no`      = '$invoice_no',
        `date`            = '$date',
        `termscondition`  = '$termscondition',
        `tagline`         = '$tagline'
        WHERE `Order_Id`  = '$Order_Id'";

    $conn->query($sql_up_order);

    // Delete existing order items and re-insert updated ones
    $conn->query("DELETE FROM `order_meta` WHERE `order_id` = '$Order_Id'");

    if (isset($_POST['product_id']) && is_array($_POST['product_id'])) {
        for ($i = 0; $i < count($_POST['product_id']); $i++) {
            $product_id = (int)$_POST['product_id'][$i];
            if ($product_id <= 0) continue;

            $details    = mysqli_real_escape_string($conn, $_POST['details'][$i] ?? '');

            $raw_qty    = isset($_POST['quantity'][$i]) ? floatval($_POST['quantity'][$i]) : 0;
            if ($raw_qty <= 0) {
                echo "<script>alert('Error: Quantity must be greater than 0.'); history.back();</script>";
                exit();
            }
            $quantity   = number_format($raw_qty, 2, '.', '');
            // Unit (optional)
            $unit       = isset($_POST['unit'][$i]) ? trim(mysqli_real_escape_string($conn, $_POST['unit'][$i])) : '';

            $raw_price  = isset($_POST['unit_price'][$i]) ? floatval($_POST['unit_price'][$i]) : 0;
            if ($raw_price < 0) {
                echo "<script>alert('Error: Price cannot be negative.'); history.back();</script>";
                exit();
            }
            $unit_price = number_format($raw_price, 2, '.', '');
            $total      = number_format($raw_qty * $raw_price, 2, '.', '');

            $sql_item = "INSERT INTO `order_meta`(`order_id`, `product_id`, `details`, `quantity`, `unit`, `unit_price`, `total`) 
                         VALUES ('$Order_Id', '$product_id', '$details', '$quantity', '$unit', '$unit_price', '$total')";
            $conn->query($sql_item);
        }
    }

    echo "<script>
        alert('Invoice Updated Successfully');
        document.location.href = 'display_order.php';
    </script>";
    exit();
}

// Fetch existing order items
$sql_items = "SELECT * FROM `order_meta` WHERE `order_id` = '$Order_Id'";
$res_items = $conn->query($sql_items);
$existing_items = [];
if ($res_items && $res_items->num_rows > 0) {
    while ($it = $res_items->fetch_assoc()) {
        $existing_items[] = $it;
    }
}

// Fetch products for dropdowns
$sql_product = "SELECT * FROM `products`";
$result_product = $conn->query($sql_product);
$products = [];
if ($result_product && $result_product->num_rows > 0) {
    while ($row_product = $result_product->fetch_assoc()) {
        $products[] = $row_product;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <?php include 'include/title.php'; ?>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" />
        <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css" />
        <link rel="stylesheet" href="dist/css/adminlte.min.css" />
        <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css" />
    </head>
    <body class="hold-transition sidebar-mini">
        <div class="wrapper">
            <?php include 'include/header.php'; ?>
            <?php include 'include/sidebar.php'; ?>

            <div class="content-wrapper">
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1>Edit Invoice</h1>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                                    <li class="breadcrumb-item"><a href="display_order.php">Invoices</a></li>
                                    <li class="breadcrumb-item active">Edit Invoice</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card card-primary">
                                    <div class="card-header">
                                        <h3 class="card-title">Edit Invoice #<?php echo htmlspecialchars($order['invoice_no']); ?></h3>
                                    </div>
                                    <form method="POST" action="">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label>Customer Name</label>
                                                        <input type="text" class="form-control" name="customer_name" id="customer_name" value="<?php echo htmlspecialchars($customer_name); ?>" placeholder="Enter Customer Name" required autocomplete="off">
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
                                                        <input type="tel" class="form-control" name="customer_mobile" id="customer_mobile" value="<?php echo htmlspecialchars($customer_mobile); ?>" placeholder="Enter Customer Mobile Number" maxlength="10" pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" required autocomplete="off">
                                                    </div>
                                                </div>

                                                <!-- 2. Customer City -->
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label>Customer City</label>
                                                        <input type="text" class="form-control" name="customer_city" id="customer_city" value="<?php echo htmlspecialchars($customer_city); ?>" placeholder="Enter Customer City" required autocomplete="off">
                                                    </div>
                                                </div>

                                                <!-- 3. GST Number -->
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label>GST Number</label>
                                                        <input type="text" class="form-control text-uppercase" name="customer_gst" id="customer_gst" value="24ABCDE1234F1Z5" readonly required autocomplete="off">
                                                    </div>
                                                </div>

                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label>Invoice No</label>
                                                        <input type="text" class="form-control" name="invoice_no" id="invoice_no" value="<?php echo htmlspecialchars($order['invoice_no']); ?>" readonly required autocomplete="off" style="background-color: #e9ecef; cursor: not-allowed; font-weight: bold;">
                                                    </div>
                                                </div>

                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label>Purchase Date</label>
                                                        <input type="text" class="form-control" name="date" id="date" value="<?php echo htmlspecialchars($order['date']); ?>" placeholder="DD-MM-YYYY" maxlength="10" required autocomplete="off" />
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Product Rows Section -->
                                            <div id="productRows">
                                                <?php if (count($existing_items) > 0): ?>
                                                    <?php foreach ($existing_items as $index => $item): ?>
                                                        <div class="row productRow <?php echo ($index > 0) ? 'mt-2' : ''; ?>">
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <label>Product</label>
                                                                    <select class="select form-control" name="product_id[]" required>
                                                                        <option value="">Select Product</option>
                                                                        <?php foreach ($products as $p): ?>
                                                                            <option value="<?php echo $p['Products_Id']; ?>" <?php echo ($p['Products_Id'] == $item['product_id']) ? 'selected' : ''; ?>>
                                                                                <?php echo htmlspecialchars($p['Products_Name']); ?>
                                                                            </option>
                                                                        <?php endforeach; ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <label>Code</label>
                                                                    <input type="text" class="form-control" name="details[]" value="<?php echo htmlspecialchars($item['details']); ?>" placeholder="Enter Details" />
                                                                </div>
                                                            </div>
                                                            <div class="col-1">
                                                                <div class="form-group">
                                                                    <label>Quantity</label>
                                                                    <select class="select form-control" name="quantity[]" onchange="updateTotal(this)" required>
                                                                        <option value="">Quantity</option>
                                                                        <?php for ($q = 1; $q <= 10; $q++): ?>
                                                                            <option value="<?php echo $q; ?>" <?php echo ((int)$item['quantity'] == $q) ? 'selected' : ''; ?>><?php echo $q; ?></option>
                                                                        <?php endfor; ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <label>Price</label>
                                                                    <input type="text" name="unit_price[]" class="form-control" value="<?php echo htmlspecialchars($item['unit_price']); ?>" placeholder="Unit Price" oninput="updateTotal(this)" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <label>Total</label>
                                                                    <input type="text" name="total[]" class="form-control" value="<?php echo htmlspecialchars($item['total']); ?>" placeholder="Grand Total" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-2 mb-3 d-flex align-items-end">
                                                                <?php if ($index > 0): ?>
                                                                    <button type="button" class="remove-btn btn btn-danger">Remove</button>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <div class="row productRow">
                                                        <div class="col-2">
                                                            <div class="form-group">
                                                                <label>Product</label>
                                                                <select class="select form-control" name="product_id[]" required>
                                                                    <option value="">Select Product</option>
                                                                    <?php foreach ($products as $p): ?>
                                                                        <option value="<?php echo $p['Products_Id']; ?>"><?php echo htmlspecialchars($p['Products_Name']); ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-2">
                                                            <div class="form-group">
                                                                <label>Code</label>
                                                                <input type="text" class="form-control" name="details[]" placeholder="Enter Details" />
                                                            </div>
                                                        </div>
                                                        <div class="col-1">
                                                            <div class="form-group">
                                                                <label>Quantity</label>
                                                                <select class="select form-control" name="quantity[]" onchange="updateTotal(this)" required>
                                                                    <option value="">Quantity</option>
                                                                    <?php for ($q = 1; $q <= 10; $q++): ?>
                                                                        <option value="<?php echo $q; ?>"><?php echo $q; ?></option>
                                                                    <?php endfor; ?>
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
                                                <?php endif; ?>
                                            </div>
                                            <a href="javascript:void(0)" class="add-more-form float-end btn btn-primary">ADD MORE</a>

                                            <div class="row mt-5">
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label>Terms & Condition</label>
                                                        <textarea class="form-control" name="termscondition" cols="30" rows="4" required><?php echo htmlspecialchars($order['termscondition']); ?></textarea>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label>Tag Line</label>
                                                        <input type="text" class="form-control" name="tagline" value="<?php echo htmlspecialchars($order['tagline']); ?>" placeholder="Enter Tagline" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card-footer">
                                            <button type="submit" name="update_order" class="btn btn-primary">Update</button>
                                            <a href="display_order.php" class="btn btn-secondary ml-2">Cancel</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <?php include 'include/footer.php'; ?>
        </div>

        <script src="plugins/jquery/jquery.min.js"></script>
        <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="dist/js/adminlte.min.js"></script>
        <script>
            let products = <?php echo json_encode($products); ?>;

            function populateProducts(selectElement) {
                products.forEach(product => {
                    let option = new Option(product.Products_Name, product.Products_Id);
                    selectElement.add(option);
                });
            }

            $(document).ready(function () {
                $(document).on('click', '.add-more-form', function () {
                    let optionsHtml = '<option value="">Select Product</option>';
                    products.forEach(product => {
                        optionsHtml += `<option value="${product.Products_Id}">${product.Products_Name}</option>`;
                    });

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
                                        ${optionsHtml}
                                    </select>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <label>Code</label>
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
                });

                $(document).on('click', '.remove-btn', function () {
                    $(this).closest('.productRow').remove();
                });
            });

            function updateTotal(element) {
                let row = $(element).closest('.productRow');
                let qtyInput = row.find('select[name="quantity[]"]');
                let priceInput = row.find('input[name="unit_price[]"]');
                let totalField = row.find('input[name="total[]"]');

                let qtyVal = parseFloat(qtyInput.val());
                let priceVal = parseFloat(priceInput.val());

                if (!isNaN(qtyVal) && qtyVal > 0 && !isNaN(priceVal) && priceVal >= 0) {
                    let total = qtyVal * priceVal;
                    totalField.val(total.toFixed(2));
                } else {
                    totalField.val('');
                }
            }

            $(document).on('input change keyup', 'select[name="quantity[]"], input[name="unit_price[]"]', function () {
                updateTotal(this);
            });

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
