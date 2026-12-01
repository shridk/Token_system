<?php
define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=0;
//Table with 20 rows and 4 columns


$id=$_POST['cmb_cust_code'];
$id1=$_POST['cmb_cupboard_no'];
$buf = '';
$total = 0;


  		$pdf->SetFont('Arial','B',12);
  		$pdf->Cell(195,6,'File Stock',0,1,'C');

       $pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);   
	
	   

	
$qry = "select distinct(cust_code),cupboard_no,file_name,file_qty,last_receipt_date,last_issue_date,cupboard_no2 from ward_stock where ";
	
if($id!='all')
{ 
	$qry=$qry." cust_code ='".$id."'";
}
else
{ 
	$qry=$qry." 1 ";
}

if($id1!='all')
{ 
	$qry=$qry." and cupboard_no ='".$id1."'";	
}
else
{ 
	$qry=$qry." and 1 ";
}
			   
	   
	   $pdf->SetWidths(array(30,50,20,30,30,15,15));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);	   
	   $pdf->Row(array('Client Name','File Name','File Qty', 'Last Receipt Date', 'Last Issue Date', 'C/B/No','C/B/No'));
$sq1 = mysql_query($qry);
while($row1 = mysql_fetch_assoc($sq1))
{
	
	   
	   			$row2 = mysql_fetch_assoc(mysql_query("select cust_code,cust_name from customer_master where cust_code='$row1[cust_code]'"));
				

	   $pdf->SetWidths(array(30,50,20,30,30,15,15));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	   
	   $pdf->Row(array($row2['cust_name'],$row1['file_name'],$row1['file_qty'], $row1['last_receipt_date'], $row1['last_issue_date'], $row1['cupboard_no'],$row1['cupboard_no2']));
	   
		//$total_files = $total_files + $row1['file_qty'];
		$total++;
}
				$pdf->SetWidths(array(190));
       			srand(microtime()*1000000);	
       			$pdf->SetFont('Arial','B',9);	
	   			$pdf->Row(array('Total File : '.$total));


       
 $pdf->Output();
?>