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
$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Inward Record - Customer copy',0,1,'C');
?>
 
<?php
$sq = mysql_query("select * from inward_record where inward_no='$_POST[txt_inward_no]'");
while($row = mysql_fetch_assoc($sq))
{
if($row['sales_book_file_qty']==0 )
{
$row['sales_book_file_qty']='';
}
if($row['sales_flat_file_qty']==0 )
{
$row['sales_flat_file_qty']='';
}
if($row['sales_box_file_qty']==0 )
{
$row['sales_box_file_qty']='';
}
if($row['purchase_flat_file_qty']==0 )
{
$row['purchase_flat_file_qty']='';
}
if($row['purchase_box_file_qty']==0 )
{
$row['purchase_box_file_qty']='';
}
if($row['bank_statment_folder_qty']==0 )
{
$row['bank_statment_folder_qty']='';
}
if($row['bank_statment_pass_book_qty']==0 )
{
$row['bank_statment_pass_book_qty']='';
}
if($row['bank_statment_flat_file_qty']==0 )
{
$row['bank_statment_flat_file_qty']='';
}
if($row['loan_statment_folder_qty']==0 )
{
$row['loan_statment_folder_qty']='';
}
if($row['loan_statment_flat_file_qty']==0 )
{
$row['loan_statment_flat_file_qty']='';
}
if($row['expenses_flat_file_qty']==0 )
{
$row['expenses_flat_file_qty']='';
}
if($row['expenses_box_file_qty']==0 )
{
$row['expenses_box_file_qty']='';
}
if($row['other_file_qty1']==0 )
{
$row['other_file_qty1']='';
}
if($row['other_file_qty2']==0 )
{
$row['other_file_qty2']='';
}

if($row['other_file_qty3']==0 )
{
$row['other_file_qty3']='';
}
if($row['other_file_qty4']==0 )
{
$row['other_file_qty4']='';
}
if($row['other_file_qty5']==0 )
{
$row['other_file_qty5']='';
}
if($row['other_file_qty6']==0 )
{
$row['other_file_qty6']='';
}

 $pdf->SetWidths(array(190));
      srand(microtime()*1000000);	
    $pdf->SetFont('Arial','',9);
	  //$pdf->Row1(array('Particulars'));
	  
?>
<?php //echo $row['inward_no'] ?>
<?php //echo $row['date'] ?>
<?php //echo $row['token_no']; ?>
<?php //echo $row['c_b_no'] ?>"  />
<?php //echo $row['cupboard_location'] ?>
<?php
$sq4= "select * from client_info where token_no='$row[token_no]'";
$result = mysql_query($sq4);
while($row4 = mysql_fetch_array($result)) 
{
$client_name = $row4['client_name'];
$company_name = $row4['company'];
 ?>
<?php //echo $row4['client_name']; ?><?php //echo $row4['client_name']; ?>
<?php //echo $row['cust_code']; ?><?php // echo $row4['company']  ?>" title="<?php // echo $row4['company']  ?>
<?php 
}


$sq5= "select * from emp where emp_no='$row[reciver]' and  status<>'disabled'";
$result = mysql_query($sq5);
while($row5 = mysql_fetch_array($result)) 
{
 ?>

<?php $row5['emp_no']  ?>"><?php // echo $row5['emp_name'] ?></option>
<?php



// echo "<option selected='selected' value='$row5[emp_no]'>$row5[emp_name]</option>";
$sq3= "select * from emp where  status<>'disabled'";
$result = mysql_query($sq3);
while($row3 = mysql_fetch_array($result)) 
{
// echo "<option value='$row3[emp_no]'>$row3[emp_name]</option>";
}

?>
</select>
<?php }?>
<?php
$sq6= "select * from client_info where token_no='$row[token_no]'";
$result = mysql_query($sq6);
while($row6 = mysql_fetch_array($result)) 
{
?>

<?php // echo $row6['visitors_name'] ?>
<?php // echo $row6['visitors_name'] ?>

<?php 
$visitors_name = $row6['visitors_name'];
}

?>




<?php // echo $row['sales_book_file_qty'] ?>
<?php // echo $row['sales_book_file_period'] ?>
<?php // echo $row['sales_book_file_remark'] ?>


<?php // echo $row['sales_flat_file_qty'] ?>
<?php // echo $row['sales_flat_file_period'] ?>
<?php // echo $row['sales_flat_file_remark'] ?>



<?php // echo $row['sales_box_file_qty'] ?>
<?php // echo $row['sales_box_file_period'] ?>
<?php // echo $row['sales_box_file_remark'] ?>


<?php // echo $row['purchase_flat_file_qty'] ?>
<?php // echo $row['purchase_flat_file_period'] ?>
<?php // echo $row['purchase_flat_file_remark'] ?>

<?php // echo $row['purchase_box_file_qty'] ?>
<?php // echo $row['purchase_box_file_period'] ?>" />
<?php // echo $row['purchase_box_file_remark'] ?>

<?php // echo $row['bank_statment_folder_qty'] ?>
<?php // echo $row['bank_statement_folder_period'] ?>
<?php // echo $row['bank_statement_folder_remark'] ?>


<?php // echo $row['bank_statment_pass_book_qty'] ?>
<?php // echo $row['bank_statement_pass_book_period'] ?>
<?php // echo $row['bank_statement_pass_book_remark'] ?>



<?php // echo $row['bank_statment_flat_file_qty'] ?>
<?php // echo $row['bank_statement_flat_file_period'] ?>
<?php // echo $row['bank_statement_flat_file_remark'] ?>




<?php // echo $row['loan_statment_folder_qty'] ?>
<?php // echo $row['loan_statement_folder_period'] ?>
<?php // echo $row['loan_statement_folder_remark'] ?>



<?php // echo $row['loan_statment_flat_file_qty'] ?>
<?php // echo $row['loan_statement_flat_file_period'] ?>
<?php // echo $row['loan_statement_flat_file_remark'] ?>



<?php // echo $row['expenses_flat_file_qty'] ?>
<?php // echo $row['expenses_flat_file_period'] ?>
<?php // echo $row['expenses_flat_file_remark'] ?>
<?php // echo $row['expenses_box_file_qty'] ?>
<?php // echo $row['expenses_box_file_period'] ?>
<?php // echo $row['expenses_box_file_remark'] ?>




<?php // echo $row['other_file_name1'] ?>
<?php // echo $row['other_file_qty1'] ?>
<?php // echo $row['other_file_period1'] ?>
<?php // echo $row['other_file_remark1'] ?>



<?php // echo $row['other_file_name2'] ?>
<?php // echo $row['other_file_qty2'] ?>
<?php // echo $row['other_file_period2'] ?>
<?php // echo $row['other_file_remark2'] ?>



<?php // echo $row['other_file_name3'] ?>
<?php // echo $row['other_file_qty3'] ?>
<?php // echo $row['other_file_period3'] ?>
<?php // echo $row['other_file_remark3'] ?>


<?php // echo $row['other_file_name4'] ?>
<?php // echo $row['other_file_qty4'] ?>
<?php // echo $row['other_file_period4'] ?>
<?php // echo $row['other_file_remark4'] ?>



<?php // echo $row['other_file_name5'] ?>
<?php // echo $row['other_file_qty5'] ?>
<?php // echo $row['other_file_period5'] ?>
<?php // echo $row['other_file_remark5'] ?>


<?php // echo $row['other_file_name6'] ?>
<?php // echo $row['other_file_qty6'] ?>
<?php // echo $row['other_file_period6'] ?>
<?php // echo $row['other_file_remark6'] ?>
<?php // echo $row['total_qty'] ?>

<?php 
	 $pdf->SetWidths(array(20,20,20,30,20,20,30,30));
      srand(microtime()*1000000);	
$pdf->Row(array('Inward No.', $row['inward_no'], 'Date',  date('d-m-Y', strtotime($row['date'])),'Token No.',$row['token_no'],'Visitor Name', $visitors_name));
	  $pdf->SetWidths(array(20,70,30,70));

	  $pdf->Row(array('C/B/No.', $row['c_b_no'], 'C/B/No.', $row['cupboard_location']));
	  $pdf->Row(array('Client Name ', $client_name, 'Company Name', $company_name));


$pdf->SetWidths(array(30,40,10,20,90));

$pdf->SetFont('Arial','B',9);

$pdf->Row(array('', 'Particulars', 'Qty','Period','Remark'));
    $pdf->SetFont('Arial','',9);

	$pdf->Row(array('Sales:', 'Book', $row['sales_book_file_qty'],$row['sales_book_file_period'],$row['sales_book_file_remark']));
$pdf->Row(array('', 'Flat File', $row['sales_flat_file_qty'],$row['sales_flat_file_period'],$row['sales_flat_file_remark']));
$pdf->Row(array('', 'Box File', $row['sales_box_file_qty'],$row['sales_box_file_period'],$row['sales_box_file_remark']));

$pdf->Row(array('Purchase:', 'Flat File', $row['purchase_flat_file_qty'],$row['purchase_flat_file_period'],$row['purchase_flat_file_remark']));
$pdf->Row(array('', 'Box File', $row['purchase_box_file_qty'],$row['purchase_box_file_period'],$row['purchase_box_file_remark']));

$pdf->Row(array('Bank Statment:', 'Folder', $row['bank_statment_folder_qty'],$row['bank_statement_folder_period'],$row['bank_statement_folder_remark']));
$pdf->Row(array('', 'Pass Book', $row['bank_statment_pass_book_qty'],$row['bank_statement_pass_book_period'],$row['bank_statement_pass_book_remark']));
$pdf->Row(array('', 'Flat File', $row['bank_statment_flat_file_qty'],$row['bank_statement_flat_file_period'],$row['bank_statement_flat_file_remark']));

$pdf->Row(array('Loan Statement:', 'Folder', $row['loan_statment_folder_qty'],$row['loan_statement_folder_period'],$row['loan_statement_folder_remark']));
$pdf->Row(array('', 'Flat File', $row['loan_statment_flat_file_qty'],$row['loan_statement_flat_file_period'],$row['loan_statement_flat_file_remark']));

$pdf->Row(array('Expenses:', 'Flat File', $row['expenses_flat_file_qty'],$row['expenses_flat_file_period'],$row['expenses_flat_file_remark']));
$pdf->Row(array('', 'Box File', $row['expenses_box_file_qty'],$row['expenses_box_file_period'],$row['expenses_box_file_remark']));

if($row['other_file_name1']){
	$pdf->Row(array('Other:',$row['other_file_name1'] , $row['other_file_qty1'],$row['other_file_period1'],$row['other_file_remark1']));
}
else{
	$pdf->Row(array('Other:','','','',''));
}

if($row['other_file_name2']){
	$pdf->Row(array('',$row['other_file_name2'] , $row['other_file_qty2'],$row['other_file_period2'],$row['other_file_remark2']));
	if($row['other_file_name3']){
		$pdf->Row(array('',$row['other_file_name3'] , $row['other_file_qty3'],$row['other_file_period3'],$row['other_file_remark3']));
		if($row['other_file_name4']){
			$pdf->Row(array('',$row['other_file_name4'] , $row['other_file_qty4'],$row['other_file_period4'],$row['other_file_remark4']));
			if($row['other_file_name5']){
				$pdf->Row(array('',$row['other_file_name5'] , $row['other_file_qty5'],$row['other_file_period5'],$row['other_file_remark5']));
				if($row['other_file_name6']){
					$pdf->Row(array('',$row['other_file_name6'] , $row['other_file_qty6'],$row['other_file_period6'],$row['other_file_remark6']));
				}
			}
		}
	}
}
else{
//	$pdf->Row(array('','','','',''));
}

$pdf->SetWidths(array(30,40,120));
$pdf->Row(array('','Total',$row['total_qty']));

$pdf->SetFont('Arial','B',12);
// $pdf->Cell(190,6,'',0,1,'C');
 $pdf->Cell(190,6,'----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------',0,1,'C');
 //$pdf->Cell(190,6,'',0,1,'C');

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Inward Record - Customer copy',0,1,'C');
 $pdf->SetWidths(array(190));
      srand(microtime()*1000000);	
    $pdf->SetFont('Arial','',9);
	  //$pdf->Row1(array('Particulars'));
	 
	 $pdf->SetWidths(array(20,20,20,30,20,20,30,30));
      srand(microtime()*1000000);	
$pdf->Row(array('Inward No.', $row['inward_no'], 'Date',  date('d-m-Y', strtotime($row['date'])),'Token No.',$row['token_no'],'Visitor Name', $visitors_name));

	  $pdf->SetWidths(array(20,70,30,70));

	  $pdf->Row(array('C/B/No.', $row['c_b_no'], 'C/B/No.', $row['cupboard_location']));
$pdf->Row(array('Client Name ', $client_name, 'Company Name', $company_name));

$pdf->SetWidths(array(30,40,10,20,90));

$pdf->SetFont('Arial','B',9);

$pdf->Row(array('', 'Particulars', 'Qty','Period','Remark'));
    $pdf->SetFont('Arial','',9);

	$pdf->Row(array('Sales:', 'Book', $row['sales_book_file_qty'],$row['sales_book_file_period'],$row['sales_book_file_remark']));
$pdf->Row(array('', 'Flat File', $row['sales_flat_file_qty'],$row['sales_flat_file_period'],$row['sales_flat_file_remark']));
$pdf->Row(array('', 'Box File', $row['sales_box_file_qty'],$row['sales_box_file_period'],$row['sales_box_file_remark']));

$pdf->Row(array('Purchase:', 'Flat File', $row['purchase_flat_file_qty'],$row['purchase_flat_file_period'],$row['purchase_flat_file_remark']));
$pdf->Row(array('', 'Box File', $row['purchase_box_file_qty'],$row['purchase_box_file_period'],$row['purchase_box_file_remark']));

$pdf->Row(array('Bank Statment:', 'Folder', $row['bank_statment_folder_qty'],$row['bank_statement_folder_period'],$row['bank_statement_folder_remark']));
$pdf->Row(array('', 'Pass Book', $row['bank_statment_pass_book_qty'],$row['bank_statement_pass_book_period'],$row['bank_statement_pass_book_remark']));
$pdf->Row(array('', 'Flat File', $row['bank_statment_flat_file_qty'],$row['bank_statement_flat_file_period'],$row['bank_statement_flat_file_remark']));

$pdf->Row(array('Loan Statement:', 'Folder', $row['loan_statment_folder_qty'],$row['loan_statement_folder_period'],$row['loan_statement_folder_remark']));
$pdf->Row(array('', 'Flat File', $row['loan_statment_flat_file_qty'],$row['loan_statement_flat_file_period'],$row['loan_statement_flat_file_remark']));

$pdf->Row(array('Expenses:', 'Flat File', $row['expenses_flat_file_qty'],$row['expenses_flat_file_period'],$row['expenses_flat_file_remark']));
$pdf->Row(array('', 'Box File', $row['expenses_box_file_qty'],$row['expenses_box_file_period'],$row['expenses_box_file_remark']));

if($row['other_file_name1']){
	$pdf->Row(array('Other:',$row['other_file_name1'] , $row['other_file_qty1'],$row['other_file_period1'],$row['other_file_remark1']));
}
else{
	$pdf->Row(array('Other:','','','',''));
}

if($row['other_file_name2']){
	$pdf->Row(array('',$row['other_file_name2'] , $row['other_file_qty2'],$row['other_file_period2'],$row['other_file_remark2']));
	if($row['other_file_name3']){
		$pdf->Row(array('',$row['other_file_name3'] , $row['other_file_qty3'],$row['other_file_period3'],$row['other_file_remark3']));
		if($row['other_file_name4']){
			$pdf->Row(array('',$row['other_file_name4'] , $row['other_file_qty4'],$row['other_file_period4'],$row['other_file_remark4']));
			if($row['other_file_name5']){
				$pdf->Row(array('',$row['other_file_name5'] , $row['other_file_qty5'],$row['other_file_period5'],$row['other_file_remark5']));
				if($row['other_file_name6']){
					$pdf->Row(array('',$row['other_file_name6'] , $row['other_file_qty6'],$row['other_file_period6'],$row['other_file_remark6']));
				}
			}
		}
	}
}
else{
//	$pdf->Row(array('','','','',''));
}

$pdf->SetWidths(array(30,40,120));
$pdf->Row(array('','Total',$row['total_qty']));

}?>

<?php

ob_end_clean();
$pdf->Output();
?>
