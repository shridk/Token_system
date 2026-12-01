<?php
define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf->image("../images/bill_bg.jpg",10,7, 190, 280);

$pdf->SetLeftMargin(18.0);
$company_service_tax = $_POST['cmb_company'];
$company_service_tax = explode(" - ", $company_service_tax);
$company = $company_service_tax[0];
$service_tax_no = $company_service_tax[1];

//
$pdf->Ln(2);
if($company == 'A.B. DAHOTRE AND CO.')
{
$company = 'A. B. Dahotre & Co.';
$pdf->image("../images/bill_bg_a_b_dahotre.jpg",10,7, 190, 280);
$pdf->image("../images/ca_logo_a_b_dahotre.jpg",170,8, 18, 14);

$pdf->SetFont('Arial','B',20);
$pdf->SetTextColor(237,28,36);
$pdf->Cell(190,4,$company,0,1,'C');
$pdf->Ln(2);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(190,3,"CHARTERED ACCOUNTANTS",0,1,'C');
$pdf->Ln(2);
}
else if($company == 'DIWAKAR B. DAHOTRE AND CO.')
{
$company = 'Diwakar B. Dahotre & Co.';
$pdf->image("../images/bill_bg_diwakar.jpg",10,7, 190, 280);
$pdf->image("../images/ca_logo_diwakar.jpg",170,8, 18, 14);

$pdf->SetFont('Arial','B',20);
$pdf->SetTextColor(0,128,255);
$pdf->Cell(190,4,$company,0,1,'C');
$pdf->Ln(2);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(190,3,"CHARTERED ACCOUNTANTS",0,1,'C');
$pdf->Ln(2);
}
else if($company == 'DAHOTRE AND DAHOTRE')
{
$company = 'Dahotre & Dahotre';
$pdf->image("../images/bill_bg_dahotre_and_dahotre.jpg",10,7, 190, 280);
$pdf->image("../images/ca_logo_dahotre_and_dahotre.jpg",170,8, 18, 14);

$pdf->SetFont('Arial','B',20);
$pdf->SetTextColor(0,128,0);
$pdf->Cell(190,4,$company,0,1,'C');
$pdf->Ln(2);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(190,3,"CHARTERED ACCOUNTANTS",0,1,'C');
$pdf->Ln(2);
}
//

//$pdf->SetFont('Arial','B',14);
//$pdf->SetTextColor(105,152,172);
//$pdf->Cell(190,4,$company,0,1,'C');
//$pdf->Ln(2);
//$pdf->SetFont('Arial','B',11);
//$pdf->Cell(190,3,"CHARTERED ACCOUNTANTS",0,1,'C');
//$pdf->Ln(2);
$pdf->SetFont('Arial','B',9);
$pdf->SetTextColor(26,13,4);

$pdf->SetFont('Arial','',9);

$pdf->Cell(190,4, "3 Gaurav Appartments,", 0,1,'C');
 $pdf->Cell(190,4, "Behind Walchand House, Kothrud", 0,1,'C');
 $pdf->Cell(190,4, "Pune - 411 038 Ph.No.: 65217707 / 9823053026", 0,1,'C');
 $pdf->Cell(190,4, "Website:dahotreanddahotre.com  email : info@dahotreanddahotre.com", 0,1,'C');		
 
 $pdf->Ln(3);
 
$sq_get_bill = mysql_query("select * from bill_xls_data");
while($r_bill = mysql_fetch_assoc($sq_get_bill))
{


        $pdf->SetFont('Arial','B',10);
//          
//$pdf->SetTextColor(105,152,172);
//
        $pdf->SetWidths(array(90,40,40));
        srand(microtime()*1000000);
 		$pdf->Row(array("Client : ".$r_bill['cust_name']."\n\n", "Bill No : ".$r_bill['bill_no'], "Date : ".$r_bill['date']));
		
		   $pdf->SetFont('Arial','',9);
		$pdf->SetWidths(array(170));
        srand(microtime()*1000000);
 		//$pdf->Row5(array($r_bill['address1']."\n".$r_bill['address2']."\n".$r_bill['address3'].$pdf->image("../images/ca_logo.jpg",160,50.5, 18,14)));
		$pdf->Row5(array("Client Address : ".$r_bill['address1']."\n".$r_bill['address2']."\n".$r_bill['address3']));

		
		
		
		 $pdf->SetFont('Arial','B',10);
		//$pdf->SetWidths(array(85, 85));
                $pdf->SetWidths(array(130, 40));
        srand(microtime()*1000000);
		
		
 		$pdf->Row1(array("Particulars\n\n", "Amount"));
		
		$particular = '';
		$amount = '';
		
		$sq_particulars = mysql_query("select * from bill_particular_details");
		while($r_particular = mysql_fetch_assoc($sq_particulars))
		{
		   $particular = $particular."\n".$r_particular['particular'];
		   $amount = $amount."\n".$r_particular['amount'];
		   
		}
		$particular = $particular."\n\n\nNarration: ".$r_bill['narration']."\n\n";
		$pdf->SetFont('Arial','',10);
		$pdf->Row3(array($particular, $amount));
		
		$pdf->SetFont('Arial','B',10);
		$pdf->Row2(array("Total\n\n", $r_bill['amount']));
		 $pdf->Ln(3);
//added
		 $pdf->SetFont('Arial','B',10);
		$pdf->SetWidths(array(85, 85));          
        srand(microtime()*1000000);
//
		$pdf->SetFont('Arial','',10);

//
//
if($company == 'A. B. Dahotre & Co.')
{
$pdf->Row4(array("Amount(in words) \n".$r_bill['amount_in_words']."\n\n\nService Tax No.:".$service_tax_no, "                       For ".$company."\n\n\n\n\n                          Authorised Signatory"));
}
else if($company == 'Diwakar B. Dahotre & Co.')
{
$pdf->Row4(array("Amount(in words) \n".$r_bill['amount_in_words']."\n\n\nService Tax No.:".$service_tax_no, "                 For ".$company."\n\n\n\n\n                          Authorised Signatory"));
}
else if($company == 'Dahotre & Dahotre')
{
$pdf->Row4(array("Amount(in words) \n".$r_bill['amount_in_words']."\n\n\nService Tax No.:".$service_tax_no, "                       For ".$company."\n\n\n\n\n                          Authorised Signatory"));
}
//
//

		//$pdf->Row4(array("Amount(in words) \n".$r_bill['amount_in_words']."\n\n\nService Tax No.:".$service_tax_no, "         For ".$company."\n\n\n\n\n                          Authorised Signatory"));
}

 		$pdf->Ln(5);
		$pdf->Cell(190,5, "\n\n\nNote:-", 0,1,'');
		$pdf->Cell(190,5, "\n\n\n\n\n\n1) This is computer generated bill, hence, no signature is required.", 0,1,'');
		$pdf->Cell(190,5, "\n\n\n\n\n\n2) Interest @ 12% p.a. will be charged in case of payment after 10 days.", 0,1,'');
		$pdf->Ln(3);
		$pdf->Cell(170,5, "Subject to Pune Jurisdiction only.", 0,1,'C');

$sq_delete = mysql_query("delete from bill_xls_data");
$sq_delete_details = mysql_query("delete from bill_particular_details");
	
$pdf ->Output();
	 
?>
