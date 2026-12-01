<?php
define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=1;
//Table with 20 rows and 4 columns


$status = $_POST['cmb_status'];


  $pdf->SetFont('Arial','B',12);
  $pdf->Cell(195,6,'Client List',0,1,'C');

       $pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);   
	
	   $pdf->SetWidths(array(15,15, 100, 40,20));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	   
	   $pdf->Row1(array('Sr.No','Client Code', 'Client Name', 'Group', 'Status'));
      
	  $query = "select cust_code,cust_name,cust_group,status from customer_master where";

	if($status == 'all')
{

  $query = $query." status='Active' or status='Inactive' or status='Blacklist'";
  
}
else
{
  $query = $query." status='$status'";
  
}

    
$sq_client = mysql_query("$query"); 
	$i = 0;
	while($r_client = mysql_fetch_assoc($sq_client))
	{
  		
			    
				$i=$i+1;
       			$pdf->SetWidths(array(15,15, 100, 40,20));
       			srand(microtime()*1000000);	
       			$pdf->SetFont('Arial','',9);	   
	   			$pdf->Row(array($i, $r_client['cust_code'], $r_client['cust_name'], $r_client['cust_group'], $r_client['status']));
			
	}
       
	  	 
	 $pdf->Output();
?>