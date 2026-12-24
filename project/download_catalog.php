<?php
require_once __DIR__ . '/include/config.php';

$catalogId = filter_input(INPUT_GET, 'uid', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($catalogId === false || $catalogId === null) {
    http_response_code(400);
    exit('Invalid catalog.');
}

$statement = $conn->prepare('SELECT Catalog_Name, Catalog_PDF FROM `catalog` WHERE Catalog_Id = ?');
$statement->bind_param('i', $catalogId);
$statement->execute();
$catalog = $statement->get_result()->fetch_assoc();
$statement->close();

if ($catalog === null) {
    http_response_code(404);
    exit('Catalog not found.');
}

$storedFilename = (string) $catalog['Catalog_PDF'];
$filename = basename($storedFilename);
$pdfDirectory = realpath(__DIR__ . '/sdeximadmin/image/catalog/catalogPDF');
$pdfPath = $pdfDirectory === false ? false : realpath($pdfDirectory . DIRECTORY_SEPARATOR . $filename);

if (
    $filename === '' ||
    $filename !== $storedFilename ||
    strtolower(pathinfo($filename, PATHINFO_EXTENSION)) !== 'pdf' ||
    $pdfPath === false ||
    !is_file($pdfPath) ||
    strpos($pdfPath, $pdfDirectory . DIRECTORY_SEPARATOR) !== 0
) {
    http_response_code(404);
    exit('Catalog PDF not found.');
}

$downloadName = preg_replace('/[^A-Za-z0-9._-]/', '_', $filename);
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $downloadName . '"; filename*=UTF-8\'\'' . rawurlencode($filename));
header('Content-Length: ' . filesize($pdfPath));
header('X-Content-Type-Options: nosniff');
readfile($pdfPath);
exit();
