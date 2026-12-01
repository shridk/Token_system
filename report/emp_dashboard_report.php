<?php
define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=1;
//Table with 20 rows and 4 columns

$dept =   $_POST['cmb_dept_name'];
$status = $_POST['cmb_status'];
$role = $_POST['cmb_role'];
$grade = $_POST['cmb_grade'];
$type_of_employee= $_POST['cmb_type_of_employee'];
$company = $_POST['cmb_company'];

  $pdf->SetFont('Arial','B',12);
  $pdf->Cell(195,6,'Employee List',0,1,'C');

       $pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);   
	
	   $pdf->SetWidths(array(15, 40, 20, 20, 20, 20, 20, 40));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	   
	   $pdf->Row1(array('Sr.No', 'Employee Name', 'Department', 'Status', 'Role', 'Grade', 'Type of Employee', 'Company'));
      
	  $query = "select * from emp where";

	if($dept == 'all')
	{
  		$query = $query." 1";
	}
	else
	{
  		$query = $query." dept_no='$dept'";
	}

	if($status == 'all')
	{
  		$query = $query." and 1";
	}
	else
	{
  		$query = $query." and status='$status'";
	}
    
	if($grade == 'all')
{
  $query = $query." and 1";
}
else
{
  $query = $query." and grade='$grade'";
}

if($type_of_employee == 'all')
{
  $query = $query." and 1";
}
else
{

  $query = $query." and type_of_employee='$type_of_employee'";
}

if($company == 'all')
{
  $query = $query." and 1";
}
else
{

  $query = $query." and company='$company'";
} 
	 
	if($role == 'all')
	{
  		$role_str = "1";
	}
	else
	{
  		$role_str = " role='$role'";
	}

	$sq_emp = mysql_query("$query order by emp_name"); 
	$total = 0;
	while($r_emp = mysql_fetch_assoc($sq_emp))
	{
  		$sq_dept = mysql_query("select * from dept where dept_no='$r_emp[dept_no]'");
  		while($r_dept = mysql_fetch_assoc($sq_dept))
  		{   
 	 		$sq_role = mysql_query("select * from login where $role_str and emp_no='$r_emp[emp_no]'");
 	 		while($r_role = mysql_fetch_assoc($sq_role))
 	 		{
			    $total = $total + 1;
       			$pdf->SetWidths(array(15, 40, 20, 20, 20, 20, 20, 40));
       			srand(microtime()*1000000);	
       			$pdf->SetFont('Arial','',9);	   
	   			$pdf->Row(array($total, $r_emp['emp_name'], $r_dept['dept_name'], $r_emp['status'], $r_role['role'], $r_emp['grade'], $r_emp['type_of_employee'], $r_emp['company']));
			}
		}
	}
       
	  	 
	 $pdf->Output();
?>