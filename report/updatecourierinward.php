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
	 
	function dateconvert($regis_date) 
	{
		list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
		$regis_date = "$year-$month-$day";
		return $regis_date;
	}
?>
<?php
	//$courier_code = $_POST['cmb_courier'];
	$courier_code = $_POST['txt_courier_code'];
	$qry=mysql_query("select * from courier_inword where courier_code='$courier_code'");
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
	$sq1=mysql_query("Select * from emp where emp_no='$row[assigned_to]'");
	$row3=mysql_fetch_assoc($sq1);
	$emp_name=$row3['emp_name'];
?>


<?php date_default_timezone_set('Asia/Calcutta');
$in_time = date('h:i a', $row['in_time']);?>

<?php date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>

                        <?php 
						$pdf->SetWidths(array(95,95));

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Inward Courier Details',0,1,'C');

$pdf->Row(array('Courier Code', $courier_code.''));	
$pdf->Row(array('Type', $row['type']));	
$pdf->Row(array('Customer', $cust_name));	
$pdf->Row(array('Content 1 :', $row['content_1']));	
$pdf->Row(array('Content 2 :', $row['content_2']));
$pdf->Row(array('Content 3 :', $row['content_3']));
$pdf->Row(array('Content 4 :', $row['content_4']));
$pdf->Row(array('Content 5 :', $row['content_5']));
$pdf->Row(array('Remark	', $row['remarks']));
$pdf->Row(array('Courier Company ', $row['courier_company_code']));
$pdf->Row(array('Assigned To :', $emp_name));
$pdf->Row(array('Status	', $row['status']));
$pdf->Row(array('In Time	', $in_time));
$pdf->Row(array('Out Time', $time));

$sq3 = mysql_query("select * from dept where dept_no='$row[created_by_department]'");
$ro3 = mysql_fetch_assoc($sq3);
$dept_name = $ro3['dept_name'];
	
$sq4 = mysql_query("select * from emp where emp_no='$row[created_by]'");
$ro4 = mysql_fetch_assoc($sq4);	
$created_by = $ro4['emp_name'];

$sq1=mysql_query("Select * from emp where emp_no='$row[recieved_by]'");
$row3=mysql_fetch_assoc($sq1);
$emp_name=$row3['emp_name'];

$pdf->Row(array('Received By', $emp_name));
$pdf->Row(array('Received Date',dateconvert($row['recieved_date'])));
$pdf->Row(array('Received Remarks',$row['recieved_remarks']));


$pdf->SetFont('Arial','B',12);

 $pdf->Cell(190,6,'',0,1,'C');
 $pdf->Cell(190,6,'----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------',0,1,'C');
 $pdf->Cell(190,6,'',0,1,'C');

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Inward Courier Details',0,1,'C');

$pdf->Row(array('Courier Code', $courier_code.''));	
$pdf->Row(array('Type', $row['type']));	
$pdf->Row(array('Customer', $cust_name));	
$pdf->Row(array('Content 1 :', $row['content_1']));	
$pdf->Row(array('Content 2 :', $row['content_2']));
$pdf->Row(array('Content 3 :', $row['content_3']));
$pdf->Row(array('Content 4 :', $row['content_4']));
$pdf->Row(array('Content 5 :', $row['content_5']));
$pdf->Row(array('Remark	', $row['remarks']));
$pdf->Row(array('Courier Company ', $row['courier_company_code']));
$pdf->Row(array('Assigned To :', $emp_name));
$pdf->Row(array('Status	', $row['status']));
$pdf->Row(array('In Time	', $in_time));
$pdf->Row(array('Out Time', $time));

$pdf->Row(array('Received By', $emp_name));
$pdf->Row(array('Received Date',dateconvert($row['recieved_date'])));
$pdf->Row(array('Received Remarks',$row['recieved_remarks']));

ob_end_clean();
$pdf->Output();


?>
	
<?php
$sq1 = mysql_query("select * from login where username='$_SESSION[txt_login_name]'");
while($ro1 = mysql_fetch_assoc($sq1))
{
    $sq2 = mysql_query("select * from emp where emp_no='$ro1[emp_no]'");
	$ro2 = mysql_fetch_assoc($sq2);
	$login_name = $ro2['emp_name'];
	
	
	$sq3 = mysql_query("select * from dept where dept_no='$ro2[dept_no]'");
	$ro3 = mysql_fetch_assoc($sq3);
	$dept_name = $ro3['dept_name'];
	
	$sq4 = mysql_query("select * from emp where emp_no='$row[recieved_by]'");
	$ro4 = mysql_fetch_assoc($sq4);	
	$created_by = $ro4['emp_name'];
}
?>	   

<?php
include("create_token.php"); 
create_token('courier_inword','courier_code','Courier Inward',$row['courier_code']);
?></center></td></tr>
</table>


