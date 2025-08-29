<?php
require('fpdf/fpdf.php');
include "db.php";

// Website name
$website_name = "Onlineshop";

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];

    // Fetch order details from database, including first name and total amount
    $sql = "SELECT c.order_id, c.order_date, c.f_name, c.total_amt, a.product_id, a.product_title, a.product_price, b.qty, b.amt 
            FROM products a, order_products b, orders_info c 
            WHERE a.product_id=b.product_id AND b.order_id=c.order_id AND c.order_id='$order_id'";
    $query = mysqli_query($con, $sql);

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_array($query);
        
        // Initialize FPDF and generate receipt
        $pdf = new FPDF();
        $pdf->AddPage();

        // Set colors
        $pdf->SetFillColor(230, 230, 250); // Light Lavender
        $pdf->SetTextColor(0, 0, 128); // Navy
        $pdf->SetDrawColor(72, 61, 139); // Dark Slate Blue

        // Title with website name and "Order Receipt"
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(190, 10, $website_name, 0, 1, 'C');
        $pdf->Cell(190, 10, 'Order Receipt', 0, 1, 'C');
        $pdf->Ln(5);

        // Customer Information Section
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetFillColor(200, 220, 255); // Light Blue
        $pdf->Cell(95, 10, 'Customer Information', 1, 0, 'C', true);
        $pdf->Cell(95, 10, 'Order Information', 1, 1, 'C', true);

        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(95, 10, 'Name:', 1, 0, 'L');
        $pdf->Cell(95, 10, $row['f_name'], 1, 1, 'L', true);

        // Total Amount
        $pdf->Cell(95, 10, 'Total Amount:', 1, 0, 'L');
        $pdf->Cell(95, 10,  number_format($row['total_amt'], 2), 1, 1, 'L', true);

        // Order Date
        $pdf->Cell(95, 10, 'Order Date:', 1, 0, 'L');
        $pdf->Cell(95, 10, $row['order_date'], 1, 1, 'L', true);

        $pdf->Ln(5);

        // Product Details Section
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetFillColor(200, 220, 255); // Light Blue
        $pdf->Cell(190, 10, 'Product Details', 1, 1, 'C', true);

        $pdf->SetFont('Arial', '', 12);
        // Header Row
        $pdf->Cell(30, 10, 'Product ID', 1, 0, 'C', true);
        $pdf->Cell(80, 10, 'Product Title', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'Quantity', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'Price', 1, 0, 'C', true);
        $pdf->Cell(20, 10, 'Amount', 1, 1, 'C', true);

        // Product Rows
        do {
            $pdf->Cell(30, 10, $row['product_id'], 1, 0, 'C');
            $pdf->Cell(80, 10, $row['product_title'], 1, 0, 'L');
            $pdf->Cell(30, 10, $row['qty'], 1, 0, 'C');
            $pdf->Cell(30, 10,  number_format($row['product_price'], 2), 1, 0, 'C');
            $pdf->Cell(20, 10,  number_format($row['amt'], 2), 1, 1, 'C');
        } while ($row = mysqli_fetch_array($query));

        // Output the PDF
        $pdf->Output();
        
    } else {
        echo "No order found.";
    }
} else {
    echo "No order ID provided.";
}
?>
