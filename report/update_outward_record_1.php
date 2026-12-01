<?php include("../model/Model.php"); ?>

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
$pdf->Cell(190,6,'Outward Record - Customer copy',0,1,'C');
 
$sq1 = mysql_query("select * from outward_record where outward_no='$_POST[txt_outward_no]'");
//$sq1 = mysql_query("select * from outward_record where outward_no='1517'");
while($row = mysql_fetch_assoc($sq1))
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




/////////////////////////////dateconvert function//////////////////////
function dateconvert($regis_date) 
{
	list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
	$regis_date = "$year-$month-$day";
	$date='';
	if($regis_date=='00-00-0000')
	{
	 $date;
	}
	else
	{
	 return $regis_date;
	}
}
///////////////////////end of dateconvert///////////////////////////
 $pdf->SetWidths(array(190));
      srand(microtime()*1000000);	
    $pdf->SetFont('Arial','',9);
	  //$pdf->Row1(array('Particulars'));
	  $pdf->SetWidths(array(50,40,30,70));
      srand(microtime()*1000000);	

$pdf->Row(array('Outward No.', $row['outward_no'], 'Date', dateconvert($row['date'])));
$pdf->Row(array('C/B/No', $row['c_b_no'], 'C/B/No', $row['cupboard_location']));


//ob_end_clean();

// $pdf->Output();
?>
<?php echo $row['outward_no'] ?>
<?php echo dateconvert($row['date']); ?>
<?php echo $row['c_b_no'] ?>
<?php echo $row['cupboard_location'] ?>
<?php
$sq4= "select cust_code,cust_name from customer_master where cust_code='$row[cust_code]'";
$result = mysql_query($sq4);
while($row4 = mysql_fetch_array($result)) 
{
 ?>

<?php 
echo "<option selected='selected' value='$row4[cust_code]'> $row4[cust_name]</option>";
$pdf->SetWidths(array(50,140));
$pdf->Row(array('Client Name', $row4['cust_name']));
$pdf->SetWidths(array(50,40,30,70));
?>

<?php echo $row4['company']  ?>

<?php }?>
<?php
$sq5= "select emp_no,emp_name from emp where emp_no='$row[giver]' and  status<>'disabled'";
$result = mysql_query($sq5);
while($row5 = mysql_fetch_array($result)) 
{
$pdf->Row(array('Receiver Name', $row5['emp_name'],'Visitor Name',$row['visitor_name']));
$pdf->SetWidths(array(190));
$pdf->Row(array(''));
$pdf->SetWidths(array(50,70,70));

 ?>
<?php $row5['emp_no']  ?>
<?php echo $row5['emp_name'] ?>

<?php }?>


<?php echo $row['visitor_name'] ?>
<?php echo $row['sales_book_file_qty'] ?>
<?php echo $row['sales_flat_file_qty'] ?>
<?php echo $row['sales_box_file_qty'] ?>


<?php echo $row['purchase_flat_file_qty'] ?>
<?php echo $row['purchase_box_file_qty'] ?>



<?php echo $row['bank_statment_folder_qty'] ?>
<?php echo $row['bank_statment_pass_book_qty'] ?>
<?php echo $row['bank_statment_flat_file_qty'] ?>




<?php echo $row['loan_statment_folder_qty'] ?>
<?php echo $row['loan_statment_flat_file_qty'] ?>




<?php echo $row['expenses_flat_file_qty'] ?>
<?php echo $row['expenses_box_file_qty'] ?>
<?php
$file_names = array();
$str = strtok($row['other_file_name'], "||");
while ($str != false)
{
 array_push($file_names, $str);
 $str = strtok("||");
}


$file_qty = array();
$str1 = strtok($row['other_file_qty'], "||");
while (strlen($str1) != 0)
{
 array_push($file_qty, $str1);
 $str1 = strtok("||");
}

$filecount = sizeof($file_names);

for($i=0;$i<$filecount;$i++)
{
if($file_qty[$i] == 0)
{
  $file_qty[$i] = '';
}
echo '<tr>'.'<td>'.'<b>Other:</b>'.'</td>'.'<td>'.'<input type="text" name="txt_other_file_name'.$i.'" id="txt_other_file_name'.$i.'" value="'.$file_names[$i].'" />'.'</td>'.'<td colspan="3">'.'<center>'.'<input type="text" name="txt_other_file_qty'.$i.'" id="txt_other_file_qty'.$i.'" size="10" value="'.$file_qty[$i].'" onkeyup="total();"  />'.'</center>'.'</td>'.'</tr>';
}
if($filecount == 0)
{
 echo '<tr style="display:none">'.'<td>'.'<b>Other:</b>'.'</td>'.'<td>'.'<input type="text" name="txt_other_file_name0" id="txt_other_file_name0" value="" />'.'</td>'.'<td colspan="3">'.'<center>'.'<input type="text" name="txt_other_file_qty0" id="txt_other_file_qty0" size="10" value="0"  />'.'</center>'.'</td>'.'</tr>';
}


?>
<?php echo $filecount; ?>
<?php echo $row['total_qty'] ?>
<?php echo $row['outward_no'] ?>
<?php echo dateconvert($row['date']); ?>

<?php echo $row['c_b_no'] ?>"  /><?php echo $row['cupboard_location'] ?>
<?php
$sq4= "select cust_code,cust_name from customer_master where cust_code='$row[cust_code]'";
$result = mysql_query($sq4);
while($row4 = mysql_fetch_array($result)) 
{
 ?>

<?php 
echo "<option selected='selected' value='$row4[cust_code]'> $row4[cust_name]</option>";
?>
<?php echo $row4['company']  ?>
<?php }?>
<?php
$sq5= "select emp_no,emp_name from emp where emp_no='$row[giver]' and  status<>'disabled'";
$result = mysql_query($sq5);
while($row5 = mysql_fetch_array($result)) 
{
 ?>
<?php $row5['emp_no']  ?>">
<?php echo $row5['emp_name'] ?>

<?php }?>

<?php echo $row['visitor_name'] ?>


<?php echo $row['sales_book_file_qty'] ?>
<?php echo $row['sales_flat_file_qty'] ?>
<?php echo $row['sales_box_file_qty'] ?>



<?php echo $row['purchase_flat_file_qty'] ?>
<?php echo $row['purchase_box_file_qty'] ?>



<?php echo $row['bank_statment_folder_qty'] ?>
<?php echo $row['bank_statment_pass_book_qty'] ?>
<?php echo $row['bank_statment_flat_file_qty'] ?>
<?php echo $row['loan_statment_folder_qty'] ?>

<?php echo $row['loan_statment_flat_file_qty'] ?>


<?php echo $row['expenses_flat_file_qty'] ?>" onkeyup="total();" />
<?php echo $row['expenses_box_file_qty'] ?>

<?php
$file_names = array();
$str = strtok($row['other_file_name'], "||");
while ($str != false)
{
 array_push($file_names, $str);
 $str = strtok("||");
}


$file_qty = array();
$str1 = strtok($row['other_file_qty'], "||");
while (strlen($str1) != 0)
{
 array_push($file_qty, $str1);
 $str1 = strtok("||");
}


$pdf->Row(array('', 'Particulars', 'Qty'));
$pdf->Row(array('Sales:', 'Book', $row['sales_book_file_qty']));
$pdf->Row(array('', 'Flat File', $row['sales_flat_file_qty']));
$pdf->Row(array('', 'Box File', $row['sales_box_file_qty']));

$pdf->Row(array('Purchase:', 'Flat File', $row['purchase_flat_file_qty']));
$pdf->Row(array('', 'Box File', $row['purchase_box_file_qty']));

$pdf->Row(array('Bank Statment:', 'Folder', $row['bank_statment_folder_qty']));
$pdf->Row(array('', 'Pass Book', $row['bank_statment_pass_book_qty']));
$pdf->Row(array('', 'Flat File', $row['bank_statment_flat_file_qty']));

$pdf->Row(array('Loan Statment:', 'Folder', $row['loan_statment_folder_qty']));
$pdf->Row(array('', 'Flat File', $row['loan_statment_flat_file_qty']));

$pdf->Row(array('Expenses:', 'Flat File', $row['expenses_flat_file_qty']));
$pdf->Row(array('', 'Box File', $row['expenses_box_file_qty']));

$filecount = sizeof($file_names);

for($i=0;$i<$filecount;$i++)
{
if($file_qty[$i] == 0)
{
  $file_qty[$i] = '';
}
echo '<tr>'.'<td>'.'<b>Other:</b>'.'</td>'.'<td>'.'<input type="text" name="txt_other_file_name'.$i.'" id="txt_other_file_name'.$i.'" value="'.$file_names[$i].'" />'.'</td>'.'<td colspan="3">'.'<center>'.'<input type="text" name="txt_other_file_qty'.$i.'" id="txt_other_file_qty'.$i.'" size="10" value="'.$file_qty[$i].'" onkeyup="total();"  />'.'</center>'.'</td>'.'</tr>';
 $pdf->Row(array('Other:', $file_names[$i], $file_qty[$i]));
}
if($filecount == 0)
{
 echo '<tr style="display:none">'.'<td>'.'<b>Other:</b>'.'</td>'.'<td>'.'<input type="text" name="txt_other_file_name0" id="txt_other_file_name0" value="" />'.'</td>'.'<td colspan="3">'.'<center>'.'<input type="text" name="txt_other_file_qty0" id="txt_other_file_qty0" size="10" value="0"  />'.'</center>'.'</td>'.'</tr>';
 $pdf->Row(array('Other:', $file_names[$i], ''));

}




?>
<?php echo $filecount; ?>
<?php echo $row['total_qty'] ?>
<?php 
 $pdf->Row(array('Total:', '', $row['total_qty']));

 $pdf->SetWidths(array(190));
//$pdf->Row(array(''));
 //$pdf->Row(array('--------------------------------------------------------------------------------------------------'));

 $pdf->Cell(190,6,'',0,1,'C');
 //$pdf->Row(array(''));
 $pdf->Cell(190,6,'----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------',0,1,'C');
  $pdf->Cell(190,6,'',0,1,'C');
  $pdf->SetFont('Arial','B',12);
 $pdf->Cell(190,6,'Outward Record - Office Copy',0,1,'C');

 $pdf->SetWidths(array(190));
 $pdf->SetFont('Arial','',9);
 //$pdf->Row1(array('Particulars'));
 $pdf->SetWidths(array(50,40,30,70));
 srand(microtime()*1000000);	

$pdf->Row(array('Outward No.', $row['outward_no'], 'Date', dateconvert($row['date'])));
$pdf->Row(array('C/B/No', $row['c_b_no'], 'C/B/No', $row['cupboard_location']));

$sq4= "select cust_code,cust_name from customer_master where cust_code='$row[cust_code]'";
$result = mysql_query($sq4);
while($row4 = mysql_fetch_array($result)) 
{
$pdf->SetWidths(array(50,140));
$pdf->Row(array('Client Name', $row4[cust_name]));
$pdf->SetWidths(array(50,40,30,70));
}

$sq5= "select emp_no,emp_name from emp where emp_no='$row[giver]' and  status<>'disabled'";
$result = mysql_query($sq5);
while($row5 = mysql_fetch_array($result)) 
{
$pdf->Row(array('Receiver Name', $row5['emp_name'],'Visitor Name',$row['visitor_name']));
$pdf->SetWidths(array(190));
$pdf->Row(array(''));
}
 
 $pdf->SetWidths(array(50,70,70));
 
$pdf->Row(array('', 'Particulars', 'Qty'));
$pdf->Row(array('Sales:', 'Book', $row['sales_book_file_qty']));
$pdf->Row(array('', 'Flat File', $row['sales_flat_file_qty']));
$pdf->Row(array('', 'Box File', $row['sales_box_file_qty']));

$pdf->Row(array('Purchase:', 'Flat File', $row['purchase_flat_file_qty']));
$pdf->Row(array('', 'Box File', $row['purchase_box_file_qty']));

$pdf->Row(array('Bank Statment:', 'Folder', $row['bank_statment_folder_qty']));
$pdf->Row(array('', 'Pass Book', $row['bank_statment_pass_book_qty']));
$pdf->Row(array('', 'Flat File', $row['bank_statment_flat_file_qty']));

$pdf->Row(array('Loan Statment:', 'Folder', $row['loan_statment_folder_qty']));
$pdf->Row(array('', 'Flat File', $row['loan_statment_flat_file_qty']));

$pdf->Row(array('Expenses:', 'Flat File', $row['expenses_flat_file_qty']));
$pdf->Row(array('', 'Box File', $row['expenses_box_file_qty']));
 
$filecount = sizeof($file_names);

for($i=0;$i<$filecount;$i++)
{
if($file_qty[$i] == 0)
{
  $file_qty[$i] = '';
}
 $pdf->Row(array('Other:', $file_names[$i], $file_qty[$i]));
}
if($filecount == 0)
{
 $pdf->Row(array('Other:', $file_names[$i], ''));

}
 $pdf->Row(array('Total:', '', $row['total_qty']));
 
ob_end_clean();
$pdf->Output();

}?>


