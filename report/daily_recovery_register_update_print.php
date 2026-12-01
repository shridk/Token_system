<?php

define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=1;


  $pdf->SetFont('Arial','B',12);
  $pdf->Cell(190,6,'Daily Working Register',0,1,'C');
  
  $pdf->Ln(4);
  $pdf->SetFont('Arial','',10);
  $pdf->SetFont('Arial','B',9);
  
$drr_no = $_POST['txt_daily_recovery_register_post_key'];

       $pdf->SetWidths(array(15,40,40,25,30));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',11);
	   
	   //$pdf->Row1(array('Form No.','Assigned','Created By', 'Date','Status'));
	   
$sql=mysql_query("select *  from daily_recovery_register where drr_no='$_POST[txt_daily_recovery_register_post_key]'");
while($row = mysql_fetch_assoc($sql))
{
	   $sql_assigned_to = mysql_query("select emp_no,emp_name from emp where emp_no='$row[assigned_to]'");
	   $res_assigned_to = mysql_fetch_assoc($sql_assigned_to);
		
	   $sql_created_by = mysql_query("select emp_no,emp_name from emp where emp_no='$row[created_by]'");
	   $res_created_by = mysql_fetch_assoc($sql_created_by);

	   $pdf->SetWidths(array(195));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','',9);
	   $pdf->SetWidths(array(30,50,50,30,35));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	   if($row['generic_status']!='')
	   {
	   $pdf->Row(array('Form No. : '.$row['drr_no'],'Assigned :'.$res_assigned_to['emp_name'],'Created By :'.$res_created_by['emp_name'],'Date :'.$row['date'],'Status :'.$row['generic_status'])); 
	   }
	   else
	   {
	    $pdf->Row(array('Form No. : '.$row['drr_no'],'Assigned :'.$res_assigned_to['emp_name'],'Created By :'.$res_created_by['emp_name'],'Date :'.$row['date'],'Status :'.$row['status'])); 
	   }
	   $pdf->Ln(4);
	   $pdf->SetWidths(array(8,50,12,12,10,20,10,10,15,20,18,10));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	  $pdf->Row(array('Sr. No','Client', 'A . O', 'N . A','A . R','Commi. Date','Ince.','Ince. %','Purpose','Remark','KMS Work','KMS'));
	   
	   $sq_commitment_of_daily = mysql_query("select * from commitment_of_daily_recovery_register_details where drr_no='$row[drr_no]'");
	  
	   while($row_commitment_of_daily = mysql_fetch_assoc($sq_commitment_of_daily))
	   {
	   
	   	$sq_client_name = mysql_query("select cust_name,address_1,address_2,address_3,address_4,city,pin_code,state,country,phone_no from customer_master where cust_code='$row_commitment_of_daily[client_supplier_vendor_name]'");
	$client_name = mysql_fetch_assoc($sq_client_name);
	   
	   $pdf->SetWidths(array(195));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','',9);
	   $pdf->SetWidths(array(8,50,12,12,10,20,10,10,15,20,18,10));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	   
	 $pdf->Row(array($i,$client_name['cust_name']."\n"."Address : ".$client_name['address_1'].$client_name['address_2'].$client_name['address_3'].$client_name['address_4'].",".$client_name['city'].",".$client_name['pin_code'].",".$client_name['state'].",".$client_name['country']."\nPhone Number : ".$client_name['phone_no'],$row_commitment_of_daily['amount_outstanding'],$row_commitment_of_daily['net_amount'],$row_commitment_of_daily['amount_recovered'],$row_commitment_of_daily['commetment_date'],$row_commitment_of_daily['incentative'],$row_commitment_of_daily['incentative_percent'],$row_commitment_of_daily['purpose'],$row_commitment_of_daily['remark'],$row_commitment_of_daily['kms_working'],$row_commitment_of_daily['kms'])); 
	
		$i++;
	      
	   }   
	   
}
	   
	   
	   
//$sq_commitment_of_daily = mysql_query("select * from commitment_of_daily_recovery_register_details where drr_no='$drr_no'");
//echo $query;

/*$total_number_of_client = 0 ;
$total_form = 0 ;
$total_amount_recovered = 0 ;
$total_incentative = 0 ;
$total_amount_outstanding = 0 ;

       $pdf->SetWidths(array(10,50,22,25,30,25,30,30));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',11);
	   
	   $pdf->Row1(array('Sr. No','Client','Amount Recovered', 'Amount Outstanding','Commitment Date','Incentative','Status'));
while($row = mysql_fetch_assoc($sq1))
{
	$sq_client_name = mysql_query("select cust_name,address_1,address_2,address_3,address_4,city,pin_code,state,country,phone_no from customer_master where cust_code='$row[client_supplier_vendor_name]'");
	$client_name = mysql_fetch_assoc($sq_client_name);
	
	$sq_total_form = mysql_query("select drr_no,status from daily_recovery_register where drr_no='$row[drr_no]'");
	while($row_total_form = mysql_fetch_assoc($sq_total_form))
	{
	 $total_form++;
	  $pdf->SetWidths(array(195));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','',9);
	   //$pdf->Row1(array("$task_name"));
	   $pdf->SetWidths(array(10,50,22,25,30,25,30,30));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	   
	 $pdf->Row(array($i,$client_name['cust_name']."\n"."Address : ".$client_name['address_1'].$client_name['address_2'].$client_name['address_3'].$client_name['address_4'].",".$client_name['city'].",".$client_name['pin_code'].",".$client_name['state'].",".$client_name['country']."\nPhone Number : ".$client_name['phone_no'],$row['amount_recovered'],$row['amount_outstanding'],$row['commetment_date'],$row['incentative'],$row_total_form['status'])); 
	
		$i++;
	}
		$total_number_of_client++;
		$total_amount_recovered += $row['amount_recovered'];
		$total_amount_outstanding += $row['amount_outstanding'];
		$total_incentative += $row['incentative'];
}*/
		
 $pdf->Output();
?>
