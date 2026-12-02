<?php
// Include the database connection file
include 'include/config.php';

$Order_Id = $_GET['Order_Id'];

// Include autoloader
require_once 'dompdf/autoload.inc.php';

// Reference the Dompdf namespace
use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('isHtml5ParserEnabled', true);
$options->set('chroot', array(realpath(__DIR__), realpath(__DIR__ . '/..')));

// Instantiate and use the dompdf class
$dompdf = new Dompdf($options);

// Start output buffering
ob_start();

// Set the Order_Id parameter for pdf_packing_list.php
$_GET['Order_Id'] = $Order_Id;
include 'pdf.php';

// Get the HTML content
$html = ob_get_clean();

// Check if HTML content is generated
if (empty($html)) {
    die("Error: Failed to generate HTML content.");
}

// Load HTML content
$dompdf->loadHtml($html);

// (Optional) Setup the paper size and orientation
// $dompdf->setPaper('A4', 'landscape');
$customPaper = array(0,0,360,360);
$dompdf->setPaper('A4');

// Render the HTML as PDF
$dompdf->render();

// Output the generated PDF to Browser without download (0 = preview, 1 = download)
$dompdf->stream("ONL_$Order_Id.pdf", array("Attachment" => 0));
?>