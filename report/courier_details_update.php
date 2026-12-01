<?php include("../model/Model.php"); 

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

//$pdf->SetFont('Arial','B',12);
//$pdf->Cell(190,6,'Courier Details',0,1,'C');

?>
                              <?php
//$courier_code = $_POST['cmb_courier'];
$courier_code = $_POST['txt_courier_code'];
//$courier_code = document.getElementById("txt_courier_code");
$qry=mysql_query("select * from courier_details where courier_code='$courier_code'");
$row=mysql_fetch_assoc($qry);
?>
                         
                        <?php 
$sq1=mysql_query("Select * from customer_master where cust_code='$row[cust_code]'");
while ($row3=mysql_fetch_assoc($sq1))
{
$cust_name=$row3['cust_name'];
}
?>
                              <?php
$qry2=mysql_query("select * from courier_company_master where courier_company_code='$row[courier_company_code]'");
while ($row2=mysql_fetch_assoc($qry2))
{
$courier_company_name = $row2['courier_company_name'];
 //echo "<option value='$row[courier_company_code]'> $row[courier_company_code] -$row2[courier_company_name]</option>";
 }
?>
                              <?php
$qry1=mysql_query("select * from courier_company_master");
while ($row1=mysql_fetch_assoc($qry1))
{
	//echo "<option value='$row1[courier_company_code]'> $row1[courier_company_code]-$row1[courier_company_name]</option>";
}


?>
                        
                        <?php date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
                      
                        <?php 
						$pdf->SetWidths(array(95,95));
$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Outward Courier Details',0,1,'C');

$pdf->SetFont('Arial','',10);

$pdf->Row(array('Courier Code', $courier_code.''));	
$pdf->Row(array('Type', $row['type']));	
$pdf->Row(array('Customer', $cust_name));	
$pdf->Row(array('Content 1 :', $row['content_1']));	
$pdf->Row(array('Content 2 :', $row['content_2']));
$pdf->Row(array('Content 3 :', $row['content_3']));
$pdf->Row(array('Content 4 :', $row['content_4']));
$pdf->Row(array('Content 5 :', $row['content_5']));
$pdf->Row(array('Remark	', $row['remarks']));
$pdf->Row(array('Courier Company Code  	', $row['courier_company_code'].'-'.$courier_company_name));
$pdf->Row(array('Status	', $row['status']));
$pdf->Row(array('In Time	', $row['in_time']));
$pdf->Row(array('Out Time', $time));

$sq3 = mysql_query("select * from dept where dept_no='$row[created_by_department]'");
$ro3 = mysql_fetch_assoc($sq3);
$dept_name = $ro3['dept_name'];
	
$sq4 = mysql_query("select * from emp where emp_no='$row[created_by]'");
$ro4 = mysql_fetch_assoc($sq4);	
$created_by = $ro4['emp_name'];

$pdf->Row(array('Created By', $created_by));
$pdf->Row(array('Created Date',date('d-m-Y', strtotime($row['created_date'])))); 
$pdf->Row(array('Created By Deaprtment',$dept_name));
$pdf->Row(array('Created Remarks',$row['created_remarks']));


$pdf->SetFont('Arial','B',12);
 $pdf->Cell(190,6,'',0,1,'C');
 $pdf->Cell(190,6,'----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------',0,1,'C');
 $pdf->Cell(190,6,'',0,1,'C');

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Outward Courier Details',0,1,'C');

$pdf->SetFont('Arial','',10);
$pdf->Row(array('Courier Code', $courier_code.''));	
$pdf->Row(array('Type', $row['type']));	
$pdf->Row(array('Customer', $cust_name));	
$pdf->Row(array('Content 1 :', $row['content_1']));	
$pdf->Row(array('Content 2 :', $row['content_2']));
$pdf->Row(array('Content 3 :', $row['content_3']));
$pdf->Row(array('Content 4 :', $row['content_4']));
$pdf->Row(array('Content 5 :', $row['content_5']));
$pdf->Row(array('Remark	', $row['remarks']));
$pdf->Row(array('Courier Company Code  	', $row[courier_company_code].'-'.$courier_company_name));
$pdf->Row(array('Status	', $row['status']));
$pdf->Row(array('In Time	', $row['in_time']));
$pdf->Row(array('Out Time', $time));

$pdf->Row(array('Created By', $created_by));
$pdf->Row(array('Created Date',date('d-m-Y', strtotime($row['created_date'])))); 
$pdf->Row(array('Created By Deaprtment',$dept_name));
$pdf->Row(array('Created Remarks',$row['created_remarks']));

ob_end_clean();
$pdf->Output();


?>
						
                 