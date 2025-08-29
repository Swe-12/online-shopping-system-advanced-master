<?php
session_start();
include("../../db.php");
require('../fpdf/fpdf.php');

class PDF extends FPDF
{
    function Header()
    {
        // Select Arial bold 15
        $this->SetFont('Arial', 'B', 15);
        // Move to the right
        $this->Cell(80);
        // Title
        $this->Cell(30, 10, 'Products List', 0, 1, 'C');
        // Line break
        $this->Ln(10);
    }

    function Footer()
    {
        // Go to 1.5 cm from bottom
        $this->SetY(-15);
        // Select Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }

    function LoadData($con)
    {
        $result = mysqli_query($con, "SELECT product_id, product_image, product_title, product_price FROM products WHERE product_cat=1 OR product_cat=2 OR product_cat=3") or die("Query incorrect...");
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    function AddTableHeader()
    {
        // Add table headings
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(20, 10, 'S.No', 0, 0);
        $this->Cell(20, 10, 'ID', 0, 0);
        $this->Cell(20, 10, 'Image', 0, 0);
        $this->Cell(100, 10, 'Name', 0, 0,'C');
        $this->Cell(30, 10, 'Price', 0, 1,'C');
        $this->Ln(5);
    }

    function ProductList($data)
    {
        $this->SetFont('Arial', '', 12);
        $sno = 1; // Initialize serial number
        foreach ($data as $row) {
            // Check if a new page is needed
            if ($this->GetY() > 260) {
                $this->AddPage();
                $this->AddTableHeader(); // Add header on each new page
            }
            // Serial Number
            $this->Cell(20, 10, $sno++, 0, 0);
            // Product ID
            $this->Cell(20, 10, $row['product_id'], 0, 0);
            // Image
            $this->Image('../../product_images/' . $row['product_image'], $this->GetX(), $this->GetY(), 20);
            $this->SetX($this->GetX() + 25);
            // Product Name
            $this->Cell(100, 10, $row['product_title'], 0, 0,'C');
            // Product Price
            $this->Cell(30, 10, 'RS ' . $row['product_price'], 0, 1,'C');
            $this->Ln(10); // Increase space between products
        }
    }
}

$pdf = new PDF();
$data = $pdf->LoadData($con);
$pdf->AddPage();
$pdf->AddTableHeader(); // Add header at the start of the list
$pdf->ProductList($data);
$pdf->Output();
?>
