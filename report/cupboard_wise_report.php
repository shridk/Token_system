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
 $cust_buf = '';
//Table with 20 rows and 4 columns

$pdf->SetFont('Arial','B',12);
 $pdf->Cell(190,6,'Cupboard wise Client File Stock',0,1,'C');

$count = 0;

 $pdf->SetWidths(array(180));
      srand(microtime()*1000000);	
      $pdf->SetFont('Arial','B',9);
	  $pdf->Row1(array('Cupboard No: '.$_POST['txt_cupboard_no']));
	  
$sq1 =mysql_query("select * from ward_stock where cupboard_no='$_POST[txt_cupboard_no]' order by cust_code");
while($m = mysql_fetch_assoc($sq1))
 {
	   
if($cust_buf != $m['cust_code'])
{
  $pdf->SetWidths(array(70,50,30,30));
      srand(microtime()*1000000);	
     $pdf->SetFont('Arial','B',9);
if($cust_buf != '')
         $pdf->Row(array('Total Qty', $total_qty, '', ''));
		$total_qty=0;
		
       $pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);
	   
	    $sq4 =mysql_query("select * from customer_master where cust_code ='$m[cust_code]'");
      while($row4 = mysql_fetch_assoc($sq4))
	  {
	  
	  	$pdf->SetWidths(array(180));
      	srand(microtime()*1000000);	
      	$pdf->SetFont('Arial','B',9);
	  	$pdf->Row1(array($row4['cust_name']));
		$pdf->SetWidths(array(70,50,30,30));
      srand(microtime()*1000000);	
     $pdf->SetFont('Arial','B',9);
		 $pdf->Row(array('File Name', 'Qty', 'Last Receipt Date', 'Last Issue Date'));
	  
		
	  }
	      /*  $pdf->SetWidths(array(90,90));
      srand(microtime()*1000000);	
      $pdf->SetFont('Arial','B',9);
	  $pdf->Row1(array('Cupboard No:',$m['cupboard_no']));*/
	}   
      

	  $pdf->SetWidths(array(70,50,30,30));
      srand(microtime()*1000000);	
     $pdf->SetFont('Arial','B',9);
	 
	 
	 // $sq3 =mysql_query("select * from ward_stock where cupboard_no ='$_POST[txt_cupboard_no]'");
    //  while($row3 = mysql_fetch_assoc($sq3))
	 // {
	  
     
	  if($m['last_issue_date']=='0000-00-00')
	  {
	  $m['last_issue_date']='';
	  }
	  else
	  {
	   $d=$m['last_issue_date'];
	   $m['last_issue_date']=dateconvert($d);
	  }
	  if($m['last_receipt_date']=='0000-00-00')
	  {
	  $m['last_receipt_date']='';
	  }
	   else
	  {
	   $d=$m['last_receipt_date'];
	   $m['last_receipt_date']=dateconvert($d);
	  }
	  $pdf->SetFont('Arial','',9);
	  //echo $m['last_issue_date'];
	  $pdf->Row(array($m['file_name'], $m['file_qty'], $m['last_receipt_date'],$m['last_issue_date']));
        $total_qty=$m['file_qty']+$total_qty;
	  
	// }
		  $cust_buf = $m['cust_code'];
	  	

	 }
	$pdf->SetWidths(array(70,50,30,30));
      srand(microtime()*1000000);	
     $pdf->SetFont('Arial','B',9);
if($cust_buf != '')
         $pdf->Row(array('Total Qty', $total_qty, '', ''));
		 
	 $pdf->Output();
?>