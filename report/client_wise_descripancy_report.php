<?php
define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

function dateconvert($regis_date) {
list($year, $month, $day) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$day-$month-$year";
return $regis_date;
}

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
 $pdf->Cell(190,6,'Descripancy Report',0,1,'C');


$sq1 =mysql_query("select distinct cust_code from ward_stock where cust_code ='$_POST[txt_cust_no]'");


       $pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);
	   while($m = mysql_fetch_assoc($sq1))
       {
       $sq2 =mysql_query("select * from customer_master where cust_code ='$_POST[txt_cust_no]'");
       while($row = mysql_fetch_assoc($sq2))
	   {

      $pdf->SetWidths(array(190));
      srand(microtime()*1000000);	
      $pdf->SetFont('Arial','B',9);
	  $pdf->Row1(array($row['cust_name']));
	  $pdf->SetWidths(array(50,40,30,30,40));
      srand(microtime()*1000000);	
     $pdf->SetFont('Arial','B',9);
	 
	  $pdf->Row(array('File Name', 'Qty', 'Last Receipt Date', 'Last Issue Date','Cupboard Location'));
	  $total_qty=0;
	  $sq3 =mysql_query("select * from ward_stock where cust_code ='$_POST[txt_cust_no]' and file_qty <0 ");
      while($row3 = mysql_fetch_assoc($sq3))
      {
	  if($row3['last_issue_date']=='0000-00-00')
	  {
	  $row3['last_issue_date']='';
	  }
	   else
	  {
	   $d=$row3['last_issue_date'];
	   $row3['last_issue_date']=dateconvert($d);
	  }
	  if($row3['last_receipt_date']=='0000-00-00')
	  {
	  $row3['last_receipt_date']='';
	  }
	   else
	  {
	   $d=$row3['last_receipt_date'];
	   $row3['last_receipt_date']=dateconvert($d);
	  }
	  $pdf->SetFont('Arial','',9);
	  $pdf->Row(array($row3['file_name'], $row3['file_qty'], $row3['last_receipt_date'], $row3['last_issue_date'],$row3['cupboard_no']));
        $total_qty=$row3['file_qty']+$total_qty;
	  
	 }
	 }
	  
	  	  $pdf->Row(array('Total Qty', $total_qty, $row3['last_receipt_date'], $row3['last_issue_date'],$row3['cupboard_no']));

	 }
	 $pdf->Output();
?>