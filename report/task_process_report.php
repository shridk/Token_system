<?php
define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=1;
//Table with 20 rows and 4 columns


  $pdf->SetFont('Arial','B',12);
  $pdf->Cell(190,6,'Task',0,1,'C');

       $pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);   
	
	   $pdf->SetWidths(array(35, 60, 35, 60));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',10);
	   
	      
$task_id = $_POST['txt_task_id_for_print'];
$sq = mysql_query("select * from task_master where task_id='$task_id'");
while($row = mysql_fetch_assoc($sq))
{
$cust_name=mysql_query("select cust_name from customer_master where cust_code='$row[cust_code]'");
$row_cust_name=mysql_fetch_assoc($cust_name);

$tsk_name =mysql_query("select task_name from tasks where task_id='$row[task_id_from_tasks]'");
if($row_task_name=mysql_fetch_assoc($tsk_name));	
 { 
$pdf->Row(array('Client Name:', $row_cust_name['cust_name'], 'Task Name:', $row_task_name['task_name']));	  

$pdf->Row(array('Year:', $row['year'], 'Start Date:', $row['start_date']));

if( $row['actual_end_date']==0000-00-00)
{

$row['actual_end_date']='';
}
$pdf->Row(array('Target End Date:', $row['target_end_date'], 'Actual End Date:', $row['actual_end_date']));
	  
 
  }    
} 
       $pdf->Ln(4);
       $pdf->SetWidths(array(20, 75, 35, 60));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',10);	   
       $pdf->Row1(array('Sr.No', 'Process Name', 'Status', 'Remark'));      
	   $sq_task_details = mysql_query("select * from task_details where task_id='$task_id'");
	   while($res_task_details = mysql_fetch_assoc($sq_task_details))
	   {
	   $sq_process_name = mysql_query("select process_name from process where process_id='$res_task_details[process_id]'");
	   $row_process_name = mysql_fetch_assoc($sq_process_name);	
	   $process_name = $row_process_name['process_name'];
	   
	   $pdf->Row(array($i, $process_name, $res_task_details['process_status'], $res_task_details['remark']));
       $i = $i + 1;
        }	    
	 $pdf->Output();
?>