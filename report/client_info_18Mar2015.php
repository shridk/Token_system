<?php
define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=1;
$tot = 0;
 $str = '';
 $totamt = 0;
//Table with 20 rows and 4 columns

$pdf->SetFont('Arial','B',12);
 $pdf->Cell(190,6,'Client Token',0,1,'C');


$sq1 =mysql_query("select * from client_info where token_no ='$_POST[txt_token_no]'");


$pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);
while($m = mysql_fetch_assoc($sq1))
{  
 $pdf->SetWidths(array(190));
      srand(microtime()*1000000);	
    $pdf->SetFont('Arial','',9);
	  $pdf->Row1(array('Particulars'));
	  $pdf->SetWidths(array(50,40,30,70));
      srand(microtime()*1000000);	
    
	  $pdf->Row(array('Token NO:.', $m['token_no'], 'Date', $m['date']));
	  
	  $pdf->SetWidths(array(50,140));
      srand(microtime()*1000000);	
   
	  
    
	  $pdf->Row(array('Visitors Name:', $m['visitors_name']));
	  
	   $pdf->Row(array('Company:', $m['company']));
	  
    
	  $pdf->Row(array('Contact Number:', $m['contact_no']));
	  
	  date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $m['in_time']);

if($m['out_time']!='')
{
$outtime = date('h:i a', $m['out_time']);
}
else
{
$outtime = '';
}
	  
	   $pdf->Row(array('In Time:', $intime));
	   
	    $pdf->Row(array('Out Time:', $outtime));
		
		$pdf->Row(array('Email-ID:', $m['email']));
		
		
		
		$pdf->Row(array('Visit purpose:', $m['client_replay']));
		
		$pdf->SetWidths(array(50,20,20,20,20,20,20,20));
       srand(microtime()*1000000);
	   
		$pdf->Row(array('Category:', $m['tan_reg'],$m['pan_reg'],$m['shopact_reg'],$m['shopact_renewal'],$m['shopact_cancellation'],$m['income_tax_return'],$m['vat_reg']));
		$pdf->SetWidths(array(50,140));
      srand(microtime()*1000000);		
		$pdf->Row(array('Status:', $m['status']));
		
		$pdf->Row(array('Visitor Remark:', $m['visitor_remark']));
		
		$pdf->Row(array('Office Remark:', $m['office_remark']));
		
		
	   
	   $pdf->SetWidths(array(95,95));
       srand(microtime()*1000000);	
	  $pdf->Row1(array("\n\nClient Sign",$m['attended_by']."\n\nAttended By"));
	 }
	 $pdf->Output();
?>