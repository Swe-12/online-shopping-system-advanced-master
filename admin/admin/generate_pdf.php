<?php
session_start();
include("./includes/db.php");
require("../fpdf/fpdf.php");

class PDF extends FPDF
{
    // Page header
    function Header()
    {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'Order List', 0, 1, 'C');
        $this->Ln(10);
    }

    // Page footer
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page '. $this->PageNo(), 0, 0, 'C');
    }
}

$pdf = new PDF();

$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

$query = "SELECT * FROM orders_info";
$run = mysqli_query($con, $query);

if(mysqli_num_rows($run) > 0){
    while($row = mysqli_fetch_array($run)){
        $order_id = $row['order_id'];
        $email = $row['email'];
        $address = $row['address'];
        $total_amount = $row['total_amt'];
        $qty = $row['prod_count'];
        $order_date = $row['order_date'];

        $products = '';
        $query1 = "SELECT * FROM order_products WHERE order_id = $order_id";
        $run1 = mysqli_query($con, $query1); 
        while($row1 = mysqli_fetch_array($run1)){
            $product_id = $row1['product_id'];
            $query2 = "SELECT * FROM products WHERE product_id = $product_id";
            $run2 = mysqli_query($con, $query2);
            while($row2 = mysqli_fetch_array($run2)){
                $product_title = $row2['product_title'];
                $products .= $product_title . ", ";
            }
        }
        // Remove the trailing comma and space
        $products = rtrim($products, ', ');

        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, "Order ID: $order_id", 0, 1);
        
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, "Products: $products", 0, 1);
        $pdf->Cell(0, 10, "Contact | Email: $email", 0, 1);
        $pdf->Cell(0, 10, "Address: $address", 0, 1);
        $pdf->Cell(0, 10, "Amount: $total_amount", 0, 1);
        $pdf->Cell(0, 10, "Quantity: $qty", 0, 1);
        $pdf->Cell(0, 10, "Order Date: $order_date", 0, 1);
        $pdf->Ln(10);
    }
}

$pdf->Output();
?>
