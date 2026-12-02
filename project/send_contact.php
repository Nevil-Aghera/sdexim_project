<?php
// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// Include database connection
require_once __DIR__ . '/include/config.php';

// Detect AJAX request
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || isset($_POST['ajax']);

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($isAjax) {
        http_response_code(405);
        echo '<div class="alert alert-danger" style="margin-top:15px; color:#721c24; background-color:#f8d7da; border:1px solid #f5c6cb; padding:12px 16px; border-radius:4px;">Invalid request method.</div>';
    } else {
        header("Location: index.php");
    }
    exit;
}

// Retrieve and sanitize form data (support both name and Contact_Name conventions)
$name       = trim($_POST['name'] ?? $_POST['Contact_Name'] ?? '');
$email      = trim($_POST['email'] ?? $_POST['Contact_Email'] ?? '');
$productId  = intval($_POST['product'] ?? $_POST['Products'] ?? 0);
$message    = trim($_POST['message'] ?? $_POST['Contact_Message'] ?? '');

// Validation
$errors = [];
if (empty($name)) {
    $errors[] = 'Please enter your name.';
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if ($productId <= 0) {
    $errors[] = 'Please select a product from the list.';
}
if (empty($message)) {
    $errors[] = 'Please write a message.';
}

if (!empty($errors)) {
    $errorHtml = '<div class="alert alert-danger" style="margin-top:15px; color:#721c24; background-color:#f8d7da; border:1px solid #f5c6cb; padding:12px 16px; border-radius:4px;"><ul style="margin:0; padding-left:20px;">';
    foreach ($errors as $err) {
        $errorHtml .= '<li>' . htmlspecialchars($err) . '</li>';
    }
    $errorHtml .= '</ul></div>';

    if ($isAjax) {
        echo $errorHtml;
    } else {
        echo "<script>alert('" . addslashes(implode("\\n", $errors)) . "'); window.history.back();</script>";
    }
    exit;
}

// Ensure database connection is active
if (!$conn || $conn->connect_error) {
    $failMsg = '<div class="alert alert-danger" style="margin-top:15px; color:#721c24; background-color:#f8d7da; border:1px solid #f5c6cb; padding:12px 16px; border-radius:4px;">Database connection failed. Please try again later.</div>';
    if ($isAjax) {
        echo $failMsg;
    } else {
        echo "<script>alert('Database connection failed. Please try again later.'); window.history.back();</script>";
    }
    exit;
}

// Fetch the product name from products table
$productName = 'Selected Product';
$stmtProd = $conn->prepare("SELECT `Products_Name` FROM `products` WHERE `Products_Id` = ?");
if ($stmtProd) {
    $stmtProd->bind_param("i", $productId);
    $stmtProd->execute();
    $resProd = $stmtProd->get_result();
    if ($rowProd = $resProd->fetch_assoc()) {
        $productName = $rowProd['Products_Name'];
    }
    $stmtProd->close();
}

// Insert inquiry into contact table
$stmtInsert = $conn->prepare("INSERT INTO `contact` (`Contact_Name`, `Contact_Email`, `Products`, `Contact_Message`) VALUES (?, ?, ?, ?)");
if (!$stmtInsert) {
    $failMsg = '<div class="alert alert-danger" style="margin-top:15px; color:#721c24; background-color:#f8d7da; border:1px solid #f5c6cb; padding:12px 16px; border-radius:4px;">Failed to save inquiry. Please try again.</div>';
    if ($isAjax) {
        echo $failMsg;
    } else {
        echo "<script>alert('Failed to save inquiry. Please try again.'); window.history.back();</script>";
    }
    exit;
}

$stmtInsert->bind_param("ssis", $name, $email, $productId, $message);
$inserted = $stmtInsert->execute();
$stmtInsert->close();

if (!$inserted) {
    $failMsg = '<div class="alert alert-danger" style="margin-top:15px; color:#721c24; background-color:#f8d7da; border:1px solid #f5c6cb; padding:12px 16px; border-radius:4px;">Error processing your request. Please try again.</div>';
    if ($isAjax) {
        echo $failMsg;
    } else {
        echo "<script>alert('Error processing your request. Please try again.'); window.history.back();</script>";
    }
    exit;
}

// Fetch company contact email
$companyEmail = 'Sdimportexport111@gmail.com';
$resCompany = $conn->query("SELECT `Company_Email` FROM `company` ORDER BY `Company_Id` ASC LIMIT 1");
if ($resCompany && $resCompany->num_rows > 0) {
    $rowCompany = $resCompany->fetch_assoc();
    if (!empty(trim($rowCompany['Company_Email']))) {
        $companyEmail = trim($rowCompany['Company_Email']);
    }
}

// Send email notification to company
$serverHost = $_SERVER['SERVER_NAME'] ?? 'sdexim.com';
$subjectCompany = "New Inquiry for " . $productName . " - SD Exim Export";
$bodyCompany = "
<html>
<head>
    <title>New Inquiry</title>
</head>
<body style='font-family: Arial, sans-serif; color: #333; line-height: 1.6;'>
    <div style='max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 6px; padding: 20px; background-color: #fdfdfd;'>
        <h2 style='color: #C7844F; border-bottom: 2px solid #C7844F; padding-bottom: 8px;'>New Inquiry Received</h2>
        <p>A visitor has submitted an inquiry through the website contact form:</p>
        <table style='width: 100%; border-collapse: collapse; margin-top: 15px;'>
            <tr>
                <td style='padding: 8px; font-weight: bold; width: 140px; border-bottom: 1px solid #eee;'>Name:</td>
                <td style='padding: 8px; border-bottom: 1px solid #eee;'>" . htmlspecialchars($name) . "</td>
            </tr>
            <tr>
                <td style='padding: 8px; font-weight: bold; border-bottom: 1px solid #eee;'>Email:</td>
                <td style='padding: 8px; border-bottom: 1px solid #eee;'><a href='mailto:" . htmlspecialchars($email) . "'>" . htmlspecialchars($email) . "</a></td>
            </tr>
            <tr>
                <td style='padding: 8px; font-weight: bold; border-bottom: 1px solid #eee;'>Product:</td>
                <td style='padding: 8px; border-bottom: 1px solid #eee;'><strong>" . htmlspecialchars($productName) . "</strong> (ID: " . $productId . ")</td>
            </tr>
            <tr>
                <td style='padding: 8px; font-weight: bold; border-bottom: 1px solid #eee; vertical-align: top;'>Message:</td>
                <td style='padding: 8px; border-bottom: 1px solid #eee; white-space: pre-wrap;'>" . nl2br(htmlspecialchars($message)) . "</td>
            </tr>
            <tr>
                <td style='padding: 8px; font-weight: bold; border-bottom: 1px solid #eee;'>Date & Time:</td>
                <td style='padding: 8px; border-bottom: 1px solid #eee;'>" . date('Y-m-d H:i:s') . "</td>
            </tr>
        </table>
        <p style='margin-top: 25px; font-size: 12px; color: #888;'>This email was sent automatically from the SD Exim Export website contact form.</p>
    </div>
</body>
</html>
";

$headersCompany  = "MIME-Version: 1.0\r\n";
$headersCompany .= "Content-Type: text/html; charset=UTF-8\r\n";
$headersCompany .= "From: SD Exim Export <no-reply@" . $serverHost . ">\r\n";
$headersCompany .= "Reply-To: " . $name . " <" . $email . ">\r\n";
$headersCompany .= "X-Mailer: PHP/" . phpversion();

// Attempt to send email to company
@mail($companyEmail, $subjectCompany, $bodyCompany, $headersCompany);

// Send confirmation email to customer
$subjectCustomer = "Thank you for contacting SD Exim Export";
$bodyCustomer = "
<html>
<head>
    <title>Inquiry Confirmation</title>
</head>
<body style='font-family: Arial, sans-serif; color: #333; line-height: 1.6;'>
    <div style='max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 6px; padding: 20px; background-color: #fdfdfd;'>
        <h2 style='color: #C7844F; border-bottom: 2px solid #C7844F; padding-bottom: 8px;'>Thank You, " . htmlspecialchars($name) . "!</h2>
        <p>We have received your inquiry regarding <strong>" . htmlspecialchars($productName) . "</strong>.</p>
        <p>Our export specialists will review your requirements and get back to you shortly.</p>
        <div style='background-color: #f7f5f2; padding: 15px; border-radius: 4px; margin: 15px 0;'>
            <strong>Summary of your inquiry:</strong><br>
            Product: " . htmlspecialchars($productName) . "<br>
            Message: " . nl2br(htmlspecialchars($message)) . "
        </div>
        <p>If you have urgent questions, feel free to call us at <a href='tel:+919726579997'>+91 97265 79997</a> or reply to this email.</p>
        <br>
        <p>Best Regards,<br><strong>SD Exim Export Team</strong><br>12, Export House, Gondal Road, Rajkot, Gujarat, India</p>
    </div>
</body>
</html>
";

$headersCustomer  = "MIME-Version: 1.0\r\n";
$headersCustomer .= "Content-Type: text/html; charset=UTF-8\r\n";
$headersCustomer .= "From: SD Exim Export <no-reply@" . $serverHost . ">\r\n";
$headersCustomer .= "Reply-To: " . $companyEmail . "\r\n";
$headersCustomer .= "X-Mailer: PHP/" . phpversion();

// Attempt to send confirmation email to customer
@mail($email, $subjectCustomer, $bodyCustomer, $headersCustomer);

// Response
$successHtml = '<div class="alert alert-success" style="margin-top:15px; color:#155724; background-color:#d4edda; border:1px solid #c3e6cb; padding:14px 18px; border-radius:4px;"><i class="fa fa-check-circle" style="margin-right:8px;"></i> <strong>Thank you!</strong> Your message has been sent successfully. We will get in touch with you soon.</div>';

if ($isAjax) {
    echo $successHtml;
} else {
    $redirectUrl = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    echo "<script>alert('Thank you! Your message has been sent successfully.'); window.location.href = '" . addslashes($redirectUrl) . "';</script>";
}
exit;
