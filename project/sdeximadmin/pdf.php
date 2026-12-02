<?php

function numToWordsRec($number) {
    $words = array(
        0 => 'zero', 1 => 'one', 2 => 'two',
        3 => 'three', 4 => 'four', 5 => 'five',
        6 => 'six', 7 => 'seven', 8 => 'eight',
        9 => 'nine', 10 => 'ten', 11 => 'eleven',
        12 => 'twelve', 13 => 'thirteen', 
        14 => 'fourteen', 15 => 'fifteen',
        16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
        19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
        40 => 'forty', 50 => 'fifty', 60 => 'sixty',
        70 => 'seventy', 80 => 'eighty',
        90 => 'ninety'
    );

    if ($number < 20) {
        return $words[$number];
    }

    if ($number < 100) {
        return $words[10 * floor($number / 10)] .
               ' ' . $words[$number % 10];
    }

    if ($number < 1000) {
        return $words[floor($number / 100)] . ' hundred ' 
               . numToWordsRec($number % 100);
    }

    if ($number < 1000000) {
        return numToWordsRec(floor($number / 1000)) .
               ' thousand ' . numToWordsRec($number % 1000);
    }

    return numToWordsRec(floor($number / 1000000)) .
           ' million ' . numToWordsRec($number % 1000000);
}
?>
<?php
// Include the database connection file
include 'include/config.php';

if (isset($_GET['Order_Id'])) {
    $Order_Id = $_GET['Order_Id'];
    
    $sql_order = "SELECT * FROM `order` WHERE `Order_Id` = '$Order_Id'";
    $order_result = $conn->query($sql_order);
    if (!$order_result) {
        die("Error: " . $conn->error);
    }

    $order = $order_result->fetch_assoc();
    $customer_id = $order['customer_id'];
    $company_id = $order['company_id'];
    $invoice_no = $order['invoice_no'];     
    $date = $order['date'];
    $termscondition	= $order['termscondition'];
    $tagline = $order['tagline'];

    $Customer = "";
    $Customer_Mobile_Number = "";
    $Customer_Company_Name = "";
    $Customer_GST_Number = "";
    $Customer_Address = "";

    // Check customer_mobile directly saved with order
    if (!empty($order['customer_mobile']) && $order['customer_mobile'] !== '0') {
        $Customer_Mobile_Number = $order['customer_mobile'];
    }

    // Check customer_gst directly saved with order
    if (!empty($order['customer_gst'])) {
        $Customer_GST_Number = $order['customer_gst'];
    } elseif (!empty($order['gst_no'])) {
        $Customer_GST_Number = $order['gst_no'];
    }

    if (!empty($customer_id)) {
        $sql_customer = "SELECT * FROM customer WHERE Customer_Id = '$customer_id'";
        $result_customer = $conn->query($sql_customer);
        if($result_customer && $result_customer->num_rows > 0) {
            while ($row_customer = $result_customer->fetch_assoc()) {
                $Customer = $row_customer['Customer_Name'];
                if (empty($Customer_Mobile_Number) || $Customer_Mobile_Number === '0') {
                    $Customer_Mobile_Number = $row_customer['Customer_Mobile_Number'];
                }
                $Customer_Company_Name = $row_customer['Customer_Company_Name'];
                if (empty($Customer_GST_Number)) {
                    $Customer_GST_Number = $row_customer['Customer_GST_Number'];
                }
                $Customer_Address = $row_customer['Customer_Address'];
            }
        }
    }

    // Default GST Number to 24ABCDE1234F1Z5
    if (empty($Customer_GST_Number) || $Customer_GST_Number === '0') {
        $Customer_GST_Number = "24ABCDE1234F1Z5";
    }

    // Ensure Company Name shows SD Exim Export
    if (empty($Customer_Company_Name) && !empty($order['company_name'])) {
        $Customer_Company_Name = $order['company_name'];
    }
    if (empty($Customer_Company_Name)) {
        $Customer_Company_Name = "SD Exim Export";
    }

    // Default company_id to 3 (SD Exim Export) if not set
    if (empty($company_id)) {
        $company_id = 3;
    }

    $Company_Name = "";
    $Company_Contact_Number = "";
    $Company_Email = "";
    $Company_Address = "";
    $Company_GST_Number = "";
    $Company_City = "";
    $Company_State = "";
    $Company_Country = "";
    $Company_Pincode = "";
    $Company_Beneficiary_Bank = "";
    $Company_Beneficiary_AC_No = "";
    $Company_IFSC_Code = "";
    if (!empty($company_id)) {
        $sql_company = "SELECT * FROM company WHERE Company_Id = '$company_id'";
        $result_company = $conn->query($sql_company);
        if($result_company && $result_company->num_rows > 0) {
            while ($row_company = $result_company->fetch_assoc()) {
                $Company_Name = $row_company['Company_Name'];
                $Company_Contact_Number = $row_company['Company_Contact_Number'];
                $Company_Email = $row_company['Company_Email'];
                $Company_Address = $row_company['Company_Address'];
                $Company_GST_Number = $row_company['Company_GST_Number'];
                $Company_City = $row_company['Company_City'];
                $Company_State = $row_company['Company_State'];
                $Company_Country = $row_company['Company_Country'];
                $Company_Pincode = $row_company['Company_Pincode'];
                $Company_Beneficiary_Bank = $row_company['Company_Beneficiary_Bank'];
                $Company_Beneficiary_AC_No = $row_company['Company_Beneficiary_AC_No'];
                $Company_IFSC_Code = $row_company['Company_IFSC_Code'];
            }
        }
    }

    if (empty($Company_Name)) {
        $Company_Name = "SD Exim Export";
    }
    if (empty($Company_GST_Number)) {
        $Company_GST_Number = "24ABCDE1234F1Z5";
    }

    $total_sql = "SELECT SUM(`total`) as `ordertotal` FROM `order_meta` WHERE `Order_Id` = '$Order_Id'";
    $total_result = $conn->query($total_sql);
    if (!$total_result) {
        die("Error: " . $conn->error);
    }
    $total_row = $total_result->fetch_assoc();

    // Prepare transparent signature image
    $signature_img_tag = '';
    $sig_file = __DIR__ . '/image/signature_transparent.png';
    if (!file_exists($sig_file)) {
        $sig_file = __DIR__ . '/image/signature.png';
    }
    if (file_exists($sig_file)) {
        $sig_base64 = 'data:image/png;base64,' . base64_encode(file_get_contents($sig_file));
        $signature_img_tag = '<img src="' . $sig_base64 . '" style="height: 50px; width: auto; max-width: 140px; display: block; margin: 0 auto;" alt="Signature">';
    }

?>
<style>
    table{
        text-align: center;
        font-size: 10px;
    }
</style>
<table width="100%" border="1" cellpadding="5" cellspacing="0" >
    <tr>
        <td>
            <table border="1" width="100%" cellpadding="5" cellspacing="0">
                <!-- row 1 start  -->
                <tr style="background-color: #D6EEEE;">
                    <td colspan="3"><b><?php echo $Company_Name ?></b></td>
                </tr>

                <tr>
                    <td colspan="3">
                        <?php echo $Company_Address ?>, <?php echo $Company_City ?> - <?php echo $Company_Pincode ?>, <?php echo $Company_State ?>, <?php echo $Company_Country ?> <br>
                        Mobile No. :- <b><?php echo $Company_Contact_Number ?></b> , E-mail:- <b><?php echo $Company_Email ?></b>
                    </td>
                </tr>
                <!-- row 1 end  -->

                <tr style="background-color: #D6EEEE;">
                    <td colspan="3">Cash Memo &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  
                        <b>TAX INVOICE</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Original </td>
                </tr>

                <tr>
                    <td align="left">M/S: <b><?php echo !empty($Customer) ? $Customer : '-'; ?></b></td>
                    <td align="left">Mobile Number: <b><?php echo (!empty($Customer_Mobile_Number) && $Customer_Mobile_Number !== '0') ? $Customer_Mobile_Number : '-'; ?></b></td>
                    <td>Invoice No. :- <b><?php echo $invoice_no ?></b></td>
                </tr>

                <tr>
                    <td align="left">Company Name: <b><?php echo !empty($Customer_Company_Name) ? $Customer_Company_Name : 'SD Exim Export'; ?></b></td>
                    <td align="left">GST Number: <b><?php echo (!empty($Customer_GST_Number) && $Customer_GST_Number !== '0') ? $Customer_GST_Number : '-'; ?></b></td>
                    <td colspan="1">Date:- <?php echo $date ?></td>
                </tr>
            </table>

            <table width="100%" border="1" cellpadding="5" cellspacing="0">
                <tr class="card-header alert alert-primary" style="background-color: #D6EEEE;">
                    <td width="40%"><b>Name of Product</b></td>
                    <td width="20%"><b>Product Code</b></td>
                    <td width="10%"><b>Qty</b></td>
                    <td width="10%"><b>Rate</b></td>
                    <td width="10%"><b>Total</b></td>
                </tr>
                <?php
                    $sql_order_meta =  "SELECT * FROM `order_meta` WHERE `Order_id` = '$Order_Id'";
                    $result_order_meta = $conn->query($sql_order_meta);
                    if($result_order_meta->num_rows>0)
                    while($row_order_meta = $result_order_meta->fetch_assoc()){
                        $product = $row_order_meta['product_id'];
                        $quantity = $row_order_meta['quantity'];
                        $total = $row_order_meta['total'];

                        $sql_product =  "SELECT * FROM `products` WHERE Products_Id = $product";
                        $result_product = $conn->query($sql_product);
                        if($result_product->num_rows>0)
                        while($row_product = $result_product->fetch_assoc()){
                            $Product_Name = $row_product['Products_Name'];
                            $Products_Code = $row_product['Products_Code'];
                        }

                ?>
                <tr>
                    <td><b><?php echo $Product_Name ?></b><br><?php echo $row_order_meta['details'] ?></td>
                    <td><?php echo $Products_Code ?></td>
                    <td><?php echo (float)$row_order_meta['quantity']; ?></td>
                    <td><?php echo number_format((float)$row_order_meta['unit_price'], 2); ?></td>
                    <td><?php echo $total ?></td>
                </tr><?php } ?>
                <tr>
                    <td align="left" colspan="2">GST NO. :- <b><?php echo $Company_GST_Number ?></b></td>
                    <td style="background-color: #D6EEEE;" colspan="2"><b>Total >>></b></td>
                    <td><b><?php echo $total_row['ordertotal'] ?></b> /-</td>
                </tr>
            </table>

            <?php
                $Grand_Total = (round($total_row['ordertotal']));

                $Roundoff = $total_row['ordertotal'] - $Grand_Total;
            ?>

            <table width="100%" border="1" cellpadding="5" cellspacing="0">
                <tr>
                    <td rowspan="2" width="60%">Note: Please deposit Cash/Cheque&Net Transfer Our Bank Details <br>
                    Bank Name: <b><?php echo $Company_Beneficiary_Bank ?></b>, A/C No.: <b><?php echo $Company_Beneficiary_AC_No ?></b>, IFSC Code: <b><?php echo $Company_IFSC_Code ?></b> 
                    <!-- <b>Axis Bank A/C No.916020003839733,RTGS/NEFT CODE:UTIB0004031</b> -->
                </td>
                    <td>Round off</td>
                    <td><?php echo number_format($Roundoff, 2) ?></td>
                </tr>
                <tr width="40%">
                    <td>Grand Total</td>
                    <td><b><?php echo $Grand_Total ?></b> /-</td>
                </tr>
                <tr>
                    <td  align="right" colspan="1" style="background-color: #D6EEEE;"><b>Amount in Words >>></b></td>
                    <td colspan="2"><?php echo  numToWordsRec($Grand_Total); ?> Only</td>
                </tr>
            </table>
            <table width="100%" border="1" cellpadding="5" cellspacing="0">
                <tr style="background-color: #D6EEEE;">
                    <td align="left">Terms &amp; Conditions :</td>
                    <td align="center">For, <b><?php echo $Company_Name ?></b></td>
                </tr>
                <tr>
                    <td align="left" style="width: 65%; font-size: 10px; line-height: 1.5; vertical-align: top;">
                        <?php 
                            $clean_tc = str_replace(
                                array('within due date', '"Subject to "Rajkot', 'E.&.OE', 'E.& OE'),
                                array('within the due date', '"Subject to Rajkot', 'E.&O.E.', 'E.&O.E.'),
                                $termscondition
                            );
                            echo $clean_tc;
                        ?>
                    </td>
                    <td align="center" valign="middle" style="width: 35%; text-align: center; vertical-align: middle; padding: 4px;">
                        <table style="width: 100%; border: none;">
                            <tr>
                                <td style="border: none; text-align: center; height: 50px; vertical-align: middle; padding: 0;">
                                    <?php echo $signature_img_tag; ?>
                                </td>
                            </tr>
                            <tr>
                                <td style="border: none; text-align: center; font-size: 10px; padding: 2px 0 0 0;">
                                    (Authorised Signature)
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center" style="font-size: 10.5px;">
                        <?php 
                            $clean_tagline = str_replace(
                                array('Fill Free', 'If You Query'),
                                array('Feel Free', 'If You Have Any Query,'),
                                $tagline
                            );
                            echo $clean_tagline;
                        ?>
                    </td>
                </tr>

            </table>
            
        </td>
    </tr>
    
</table>
 
<?php
} else {
    echo "No Order ID Provided.";
}
?>
