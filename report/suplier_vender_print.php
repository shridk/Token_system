<?php
define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=1;
//Table with 20 rows and 4 columns

$company_code =   $_POST['cmb_company_code'];
$status = $_POST['cmb_status'];
$vender_category = $_POST['cmb_vender_category'];
//$grade = $_POST['cmb_grade'];
//$type_of_employee= $_POST['cmb_type_of_employee'];
//$company = $_POST['cmb_company'];

  $pdf->SetFont('Arial','B',12);
  $pdf->Cell(195,6,'Supplier Vendor List',0,1,'C');

       $pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);   
	
	   $pdf->SetWidths(array(15, 40, 80, 20, 20, 20, 20, 40));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	   
	   $pdf->Row1(array('Sr.No', 'Company Name', 'Address', 'Contact Number', 'Email', 'Person Name'));
      
	  $query = "select * from courier_company_master where";

	if($company_code!='all')
	{
		$query=$query." courier_company_code='".$company_code."'";	
	}
	else
	{
		$query=$query." 1 ";
	}
	
	
	if($status!='all')
	{
		$query=$query." and status='".$status."'";	
	}
	else
	{
		$query=$query." and 1 ";
	}
	
	
	if($vender_category!='all')
	{
		$query=$query." and vendor_caterory='".$vender_category."'";	
	}
	else
	{
		$query=$query." and 1 ";
	}

	
	$total = 0;
	$sq1 = mysql_query("$query");
	
	while($row = mysql_fetch_assoc($sq1))
	{
  		//$sq_dept = mysql_query("select * from dept where dept_no='$r_emp[dept_no]'");
  		//while($r_dept = mysql_fetch_assoc($sq_dept))
  		//{   
 	 		//$sq_role = mysql_query("select * from login where $role_str and emp_no='$r_emp[emp_no]'");
 	 		//while($r_role = mysql_fetch_assoc($sq_role))
 	 		//{
			    $total = $total + 1;
       			$pdf->SetWidths(array(15, 40, 80, 20, 20, 20, 20, 40));
       			srand(microtime()*1000000);	
       			$pdf->SetFont('Arial','',9);	   
	   			$pdf->Row(array($total, $row['courier_company_name'], $row['address_1'].$row['address_2'].$row['address_3'].$row['address_4'].$row['city'].$row['pin_code'].$row['state'], $row['phone_no']."\n".$row['landline_no'], $row['email_id']."\n".$row['alternate_email'], $row['person_name']));
			//}
		//}
	}
       
	  	 
	 $pdf->Output();
?>