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
 $pdf->Cell(190,6,'Client Details',0,1,'C');


$sq1 =mysql_query("select * from customer_master where cust_code ='$_POST[txt_customer_code_for_report]'");


$pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);
while($m = mysql_fetch_assoc($sq1))
{  
 $pdf->SetWidths(array(190));
      srand(microtime()*1000000);	
      $pdf->SetFont('Arial','',9);
	  $pdf->SetWidths(array(50,40,30,70));
      srand(microtime()*1000000);	
    
	  $pdf->Row(array('Client NO:.', $m['cust_code'], 'Client Name', $m['cust_name']));
	  
	  $pdf->SetWidths(array(50,40,30,70));
      srand(microtime()*1000000);	
   
	  
      
	  $pdf->Row(array('Client Group:', $m['cust_group'],'Company:', $m['company']));
	  
	   $pdf->SetFont('Arial','B',9);
	  $pdf->SetWidths(array(90,100));
      srand(microtime()*1000000);	
    
	  $pdf->Row(array("\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t".'Address',"\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t".'Residential Address'));
	  $pdf->SetFont('Arial','',9);
	  $pdf->Row(array($m['address_1']."\n".$m['address_2']."\n".$m['address_3']."\n".$m['address_4'],$m['res_address_1']."\n".$m['res_address_2']."\n".$m['res_address_3']."\n".$m[       'res_address_4']));
    
	  $pdf->SetWidths(array(50,40,30,70));
       $pdf->Row(array('City:', $m['city'],'City:', $m['res_city']));
	   
	   $pdf->Row(array('Pin Code:', $m['pin_code'],'pin Code:', $m['res_pin_code']));
	   
	   $pdf->Row(array('State:', $m['state'],'State:', $m['res_state']));
	   
	   $pdf->Row(array('Country:', $m['country'],'Country:', $m['res_country']));
	   
	   $pdf->Row(array('Phone:', $m['phone_no'],'Register Date:', $m['regis_date']));
	   
	   $pdf->Row(array('Person Name:', $m['person_name'],'Birth Date:', $m['b_date']));
	   
	   $pdf->Row(array('Email:', $m['email'],'Alternate Email:', $m['alt_email']));
	   
	   $pdf->Row(array('Contact Number:', $m['contact_no'],'Phone:', $m['alt_contact_no']));
	   
	   $pdf->Row(array('Category:', $m['category'],'Work Category:', $m['work_category']));
	   
	   $pdf->Row(array('PAN:', $m['pan_no'],'TAN:', $m['tan_no']));
	   
	   $pdf->Row(array('Service Tax NO:', $m['service_tax_no'],'DIN:', $m['din']));
	   
	   $pdf->Row(array('Digital Number:', $m['digital_no'],'Status:', $m['status']));
	 }
	 
	 $pdf->SetFont('Arial','B',12);
     $pdf->Cell(190,6,'Work',0,1,'C');
	
	 $pdf->SetFont('Arial','B',9);
	  $pdf->SetWidths(array(65,65,60));
      srand(microtime()*1000000);	
    
	  $pdf->Row(array("\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t".'Department', "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t".'Task',"\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t".'Work Type'));
	  
	  $sq2 =mysql_query("select * from cust_tasks where cust_code='$_POST[txt_customer_code_for_report]'");
      while($n = mysql_fetch_assoc($sq2))
      { 
	  $sq3 =mysql_query("select * from dept where dept_no='$n[dept_no]'");
      while($r_dept = mysql_fetch_assoc($sq3))
      {
	 $sq4 =mysql_query("select * from tasks where task_id='$n[task_id]'");
      while($r_task = mysql_fetch_assoc($sq4))
     { 
	 $pdf->SetFont('Arial','',9);
	  $pdf->SetWidths(array(65,65,60));
      srand(microtime()*1000000);	
	  $pdf->Row(array($r_dept['dept_name'],$r_task['task_name'],$n['work_type']));
	 	  }
	  }
	  
	}

$sq2 = mysql_query("select * from cust_partners where client_id='$_POST[txt_customer_code_for_report]'");
if($n = mysql_fetch_assoc($sq2))
{ 	  
	  $pdf->SetFont('Arial','B',12);
      $pdf->Cell(190,6,'Partners/Directors',0,1,'C');
	
	  $pdf->SetFont('Arial','B',9);
	  $pdf->SetWidths(array(65,65,60));
      srand(microtime()*1000000);	
	  
      $sr = 1 ;	
	  $sq2 = mysql_query("select * from cust_partners where client_id='$_POST[txt_customer_code_for_report]'");
      while($n = mysql_fetch_assoc($sq2))
      { 	     
      $pdf->SetFont('Arial','',9);
	  $pdf->SetWidths(array(65,65,60));
      srand(microtime()*1000000);	
	  $pdf->Row(array($sr,$n['partner_name'],''));
	  $sr = $sr +1 ;
	   }
}


	   $pdf->Output();
	   
?>