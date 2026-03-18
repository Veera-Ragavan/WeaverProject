<?php
include('config.php');
require 'dompdf/autoload.inc.php';

// reference the Dompdf namespace
use Dompdf\Dompdf;
$user_id = $_SESSION['user_id'];
$sql = mysqli_query($conn,"SELECT * FROM salary_details WHERE user_id='$user_id'");
if ($select && mysqli_num_rows($sql) > 0) {
    // Loop through each distinct order ID
    while ($row = mysqli_fetch_assoc($sql)) {
 
// instantiate and use the dompdf class
$dompdf = new Dompdf();
ob.start();
require('details_pdf.php');
$html =ob_get_contents();
ob_get_clean();
$dompdf->loadHtml($html);
// (Optional) Setup the paper size and orientation
$dompdf->setPaper('A4', 'portrait');

// Render the HTML as PDF
$dompdf->render();

// Output the generated PDF to Browser
$dompdf->stream('print-details.pdf',['Attachment' => false]);
    }}
?>