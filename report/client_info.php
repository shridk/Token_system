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

//$attended=$_POST['attended_by'];
//$sql1=mysql_query("select emp_name from emp where emp_no ='$attended'");

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Client Token',0,1,'C');
 

$token_no = $_POST['txt_token_no'];
$sq1 =mysql_query("select * from client_info where token_no ='$token_no'");


$pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);
while($m = mysql_fetch_assoc($sq1))
{  
 $pdf->SetWidths(array(190));
      srand(microtime()*1000000);	
    $pdf->SetFont('Arial','',9);
	  //$pdf->Row1(array('Particulars'));
	  $pdf->SetWidths(array(50,85,30,25));
      srand(microtime()*1000000);	
    
	  $pdf->Row(array('Token NO:', $m['token_no'], 'Date:', $m['date']));
	  
	  $pdf->SetWidths(array(50,140));
      srand(microtime()*1000000);	
   
	  $pdf->Row(array('Type of Client Token:', $m['client_type']));
	  
	   $pdf->Row(array('Client Name:', $m['client_name']));
	 
	$pdf->Row(array('Company:', $m['company']));
	
	  $pdf->Row(array('Contact Number:', $m['contact_no']));
	  
	  date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $m['in_time']);

if($m['out_time']!='')
{
$outtime = date('h:i a', $m['out_time']);
}
else
{
$outtime = '';
}
	  
	   $pdf->Row(array('In Time:', $intime));
	   
	    $pdf->Row(array('Out Time:', $outtime));
		
		$pdf->Row(array('Email-ID:', $m['email']));
		
			  $pdf->Row(array('Visitors Name:', $m['visitors_name']));

		
		$pdf->SetWidths(array(50,20,20,20,20,20,20,20));
       srand(microtime()*1000000);
	   
	   
	    $pdf->SetWidths(array(50,85,30,25));
      srand(microtime()*1000000);	
    
	  $pdf->Row(array('Visit purpose:', $m['client_replay'], 'Mobile No:', $m['mob_no']));
	
		$pdf->SetWidths(array(50,140));
      srand(microtime()*1000000);		
		$pdf->Row(array('Status:', $m['status']));
		
		$dept = $m['department'];
	   $m_dept = mysql_fetch_assoc(mysql_query("select dept_name from dept where dept_no ='$dept'"));
		
		$pdf->Row(array('Department:', $m_dept['dept_name']));
	
		
		 $pdf->SetWidths(array(50,85,30,25));
      srand(microtime()*1000000);	
    
	  $pdf->Row(array('Selected Form/Tasks:', $m['form_name'], 'Financial Year:', $m['year']));
	  
	  		$pdf->SetWidths(array(50,140));
      srand(microtime()*1000000);
		
		$pdf->Row(array('Visitor Remark:', $m['visitor_remark']));
		
		$pdf->Row(array('Office Remark:', $m['office_remark']));
		
		$assigned = $m['assigned_to'];
	   $m_assign = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no ='$assigned'"));

		
		$pdf->Row(array('Assigned To:', $m_assign['emp_name']));
		
		$attended = $m['attended_by'];
	   $m_name = mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no ='$attended'"));
	   
	   $pdf->SetWidths(array(95,95));
       srand(microtime()*1000000);	
	  $pdf->Row1(array("\n\nClient Sign",$m_name['emp_name']."\n\nAttended By"));
	 }
	 $pdf->Output();
?>
