<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">

<body>
<h2 class="art-postheader"><center>Update Outward Record</center>
                                        </h2>
                                <!--div class="art-postmetadataheader">
                                        <h2 class="art-postheader"><center>Update Outward Record</center>
                                        </h2>
                                                                            </div-->
                                <div class="art-postcontent">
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

<form name="frm_inward_record"  method="post" target="_blank">
<table width="700">
<tr><td>Outward No.</td><td><input type="text" name="txt_outward_no" id="txt_outward_no" value="<?php echo $row['outward_no'] ?>" disabled="disabled" />
</td><td>Date</td><td><input type="text" name="txt_date" id="txt_date" value="<?php echo dateconvert($row['date']); ?>" disabled="disabled"/><!--<button id="f_btn1" disabled="disabled">...</button> --></td></tr>

<tr style="display:none;"><td>Token No</td><td colspan="4"><select name="txt_token_no" id="txt_token_no" style="width:150px;" >
<option>Select</option><option selected="selected"></option>
</select>
</td></tr>
<tr><td>C/B/No</td><td><input type="text" name="txt_c_b_no" id="txt_c_b_no" value="<?php echo $row['c_b_no'] ?>"  /></td><td>C/B/No.</td><td colspan="3"><input type="text" name="txt_cupboard_location" id="txt_cupboard_location" size="20" value="<?php echo $row['cupboard_location'] ?>"  /></td></tr>
<?php
$sq4= "select cust_code,cust_name from customer_master where cust_code='$row[cust_code]'";
$result = mysql_query($sq4);
while($row4 = mysql_fetch_array($result)) 
{
 ?>
<tr><td>Client Name</td><td colspan="3"><select name="txt_client_name" id="txt_client_name" style="width:150px;" >
<?php 
echo "<option selected='selected' value='$row4[cust_code]'> $row4[cust_name]</option>";
$pdf->SetWidths(array(50,140));
$pdf->Row(array('Client Name', $row4[cust_name]));
$pdf->SetWidths(array(50,40,30,70));
?>
</select>

</td><td style="display:none;">Company Name</td><td style="display:none;"><input type="text" name="txt_company_name" id="txt_company_name" value="<?php echo $row4['company']  ?>" /></td></tr>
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

<tr><td>Receiver Name</td><td colspan=""><select name="txt_giver_name" id="txt_giver_name" style="width:150px;" >
<option selected="selected" value="<?php $row5['emp_no']  ?>"><?php echo $row5['emp_name'] ?></option>
<!--?php
echo "<option selected='selected' value='$row5[emp_no]'>$row5[emp_name]</option>";
$sq3= "select emp_no,emp_name from emp where  status<>'disabled'";
$result = mysql_query($sq3);
while($row3 = mysql_fetch_array($result)) 
{
echo "<option value='$row3[emp_no]'>$row3[emp_name]</option>";
}

?-->
</select>
<?php }?>

</td>
<td>Visitor Name</td><td><input type="text" name="txt_visitor_name" id="txt_visitor_name" value="<?php echo $row['visitor_name'] ?>" /></td>

</tr>

</table>
<table width="700">
<tr><td colspan="2"><center><b>Particulars</b></center></td><td colspan="2"><center><b>Qty</b></center></td></tr>
<tr><td rowspan="3"><br /><br /><label><b>Sales:</b></label></td><td>Book</td><td colspan="3"><center><input type="text" name="txt_sales_book_file_qty" id="txt_sales_book_file_qty" size="10" value="<?php echo $row['sales_book_file_qty'] ?>" onkeyup="total();" /></center></td></tr>
<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_sales_flat_file_qty" id="txt_sales_flat_file_qty" size="10"  value="<?php echo $row['sales_flat_file_qty'] ?>" onkeyup="total();" /></center></td></tr>
<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_sales_box_file_qty" id="txt_sales_box_file_qty" size="10" value="<?php echo $row['sales_box_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>


<tr><td rowspan="2"><br /><label><b>Purchase:</b></label></td><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_purchase_flat_file_qty" id="txt_purchase_flat_file_qty" size="10" value="<?php echo $row['purchase_flat_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>
<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_purchase_box_file_qty" id="txt_purchase_box_file_qty" size="10" value="<?php echo $row['purchase_box_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>


<tr><td rowspan="3"><br /><br /><label><b>Bank Statment:</b></label></td><td>Folder</td><td colspan="3"><center><input type="text" name="txt_bank_statment_folder_qty" id="txt_bank_statment_folder_qty" size="10"  value="<?php echo $row['bank_statment_folder_qty'] ?>" onkeyup="total();"  /></center></td></tr>
<tr><td>Pass Book</td><td colspan="3"><center><input type="text" name="txt_bank_statment_pass_book_qty" id="txt_bank_statment_pass_book_qty" size="10" value="<?php echo $row['bank_statment_pass_book_qty'] ?>" onkeyup="total();"  /></center></td></tr>
<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_bank_statment_flat_file_qty" id="txt_bank_statment_flat_file_qty" size="10" value="<?php echo $row['bank_statment_flat_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>


<tr><td rowspan="2"><br /><label><b>Loan Statment:</b></label></td><td>Folder</td><td colspan="3"><center><input type="text" name="txt_loan_statment_folder_qty" id="txt_loan_statment_folder_qty" size="10"  value="<?php echo $row['loan_statment_folder_qty'] ?>" onkeyup="total();"  /></center></td></tr>
<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_loan_statment_flat_file_qty" id="txt_loan_statment_flat_file_qty" size="10"  value="<?php echo $row['loan_statment_flat_file_qty'] ?>" onkeyup="total();"   /></center></td></tr>


<tr><td rowspan="2"><br /><label><b>Expenses:</b></label></td><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_expenses_flat_file_qty" id="txt_expenses_flat_file_qty" size="10" value="<?php echo $row['expenses_flat_file_qty'] ?>" onkeyup="total();" /></center></td></tr>
<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_expenses_box_file_qty" id="txt_expenses_box_file_qty" size="10" value="<?php echo $row['expenses_box_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>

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
<input type="text" name="txt_k" id="txt_k" value="<?php echo $filecount; ?>" style="display:none" />

<tr><td></td><td><b>Total</b><input type="button" name="btn_total" value="Total" onclick="total()" /></td><td colspan="3"><center><input type="text" name="txt_total_qty" id="txt_total_qty" size="10"  value="<?php echo $row['total_qty'] ?>" /></center></td></tr>

<tr><td colspan="4"><center><input type="button" name="btn_update_outward_record" id="btn_update_outward_record" value="Update" onclick="btn_printenable(this.form)" /><input type="button" name="btn_post_to_stock_outward" id="btn_post_to_stock_outward" value="Post to File Stock" disabled="disabled" onclick="btn_enableshowdetails(this.form)" /><input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>

</table>

</form>

<!---------->
<form name="frm_inward_record"  method="post" target="_blank">
<table width="700">
<tr><td>Outward No.</td><td><input type="text" name="txt_outward_no" id="txt_outward_no" value="<?php echo $row['outward_no'] ?>" disabled="disabled" />
</td><td>Date</td><td><input type="text" name="txt_date" id="txt_date" value="<?php echo dateconvert($row['date']); ?>" disabled="disabled"/><!--<button id="f_btn1" disabled="disabled">...</button> --></td></tr>

<tr style="display:none;"><td>Token No</td><td colspan="4"><select name="txt_token_no" id="txt_token_no" style="width:150px;" >
<option>Select</option><option selected="selected"></option>
</select>
</td></tr>
<tr><td>C/B/No</td><td><input type="text" name="txt_c_b_no" id="txt_c_b_no" value="<?php echo $row['c_b_no'] ?>"  /></td><td>C/B/No.</td><td colspan="3"><input type="text" name="txt_cupboard_location" id="txt_cupboard_location" size="20" value="<?php echo $row['cupboard_location'] ?>"  /></td></tr>
<?php
$sq4= "select cust_code,cust_name from customer_master where cust_code='$row[cust_code]'";
$result = mysql_query($sq4);
while($row4 = mysql_fetch_array($result)) 
{
 ?>
<tr><td>Client Name</td><td colspan="3"><select name="txt_client_name" id="txt_client_name" style="width:150px;" >
<?php 
echo "<option selected='selected' value='$row4[cust_code]'> $row4[cust_name]</option>";
?>
</select>

</td><td style="display:none;">Company Name</td><td style="display:none;"><input type="text" name="txt_company_name" id="txt_company_name" value="<?php echo $row4['company']  ?>" /></td></tr>
<?php }?>
<?php
$sq5= "select emp_no,emp_name from emp where emp_no='$row[giver]' and  status<>'disabled'";
$result = mysql_query($sq5);
while($row5 = mysql_fetch_array($result)) 
{
 ?>

<tr><td>Receiver Name</td><td colspan=""><select name="txt_giver_name" id="txt_giver_name" style="width:150px;" >
<option selected="selected" value="<?php $row5['emp_no']  ?>"><?php echo $row5['emp_name'] ?></option>
<!--?php
echo "<option selected='selected' value='$row5[emp_no]'>$row5[emp_name]</option>";
$sq3= "select emp_no,emp_name from emp where  status<>'disabled'";
$result = mysql_query($sq3);
while($row3 = mysql_fetch_array($result)) 
{
echo "<option value='$row3[emp_no]'>$row3[emp_name]</option>";
}

?-->
</select>
<?php }?>

</td>
<td>Visitor Name</td><td><input type="text" name="txt_visitor_name" id="txt_visitor_name" value="<?php echo $row['visitor_name'] ?>" /></td>

</tr>

</table>
<table width="700">
<tr><td colspan="2"><center><b>Particulars</b></center></td><td colspan="2"><center><b>Qty</b></center></td></tr>
<tr><td rowspan="3"><br /><br /><label><b>Sales:</b></label></td><td>Book</td><td colspan="3"><center><input type="text" name="txt_sales_book_file_qty" id="txt_sales_book_file_qty" size="10" value="<?php echo $row['sales_book_file_qty'] ?>" onkeyup="total();" /></center></td></tr>
<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_sales_flat_file_qty" id="txt_sales_flat_file_qty" size="10"  value="<?php echo $row['sales_flat_file_qty'] ?>" onkeyup="total();" /></center></td></tr>
<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_sales_box_file_qty" id="txt_sales_box_file_qty" size="10" value="<?php echo $row['sales_box_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>


<tr><td rowspan="2"><br /><label><b>Purchase:</b></label></td><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_purchase_flat_file_qty" id="txt_purchase_flat_file_qty" size="10" value="<?php echo $row['purchase_flat_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>
<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_purchase_box_file_qty" id="txt_purchase_box_file_qty" size="10" value="<?php echo $row['purchase_box_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>


<tr><td rowspan="3"><br /><br /><label><b>Bank Statment:</b></label></td><td>Folder</td><td colspan="3"><center><input type="text" name="txt_bank_statment_folder_qty" id="txt_bank_statment_folder_qty" size="10"  value="<?php echo $row['bank_statment_folder_qty'] ?>" onkeyup="total();"  /></center></td></tr>
<tr><td>Pass Book</td><td colspan="3"><center><input type="text" name="txt_bank_statment_pass_book_qty" id="txt_bank_statment_pass_book_qty" size="10" value="<?php echo $row['bank_statment_pass_book_qty'] ?>" onkeyup="total();"  /></center></td></tr>
<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_bank_statment_flat_file_qty" id="txt_bank_statment_flat_file_qty" size="10" value="<?php echo $row['bank_statment_flat_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>


<tr><td rowspan="2"><br /><label><b>Loan Statment:</b></label></td><td>Folder</td><td colspan="3"><center><input type="text" name="txt_loan_statment_folder_qty" id="txt_loan_statment_folder_qty" size="10"  value="<?php echo $row['loan_statment_folder_qty'] ?>" onkeyup="total();"  /></center></td></tr>
<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_loan_statment_flat_file_qty" id="txt_loan_statment_flat_file_qty" size="10"  value="<?php echo $row['loan_statment_flat_file_qty'] ?>" onkeyup="total();"   /></center></td></tr>


<tr><td rowspan="2"><br /><label><b>Expenses:</b></label></td><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_expenses_flat_file_qty" id="txt_expenses_flat_file_qty" size="10" value="<?php echo $row['expenses_flat_file_qty'] ?>" onkeyup="total();" /></center></td></tr>
<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_expenses_box_file_qty" id="txt_expenses_box_file_qty" size="10" value="<?php echo $row['expenses_box_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>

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
<input type="text" name="txt_k" id="txt_k" value="<?php echo $filecount; ?>" style="display:none" />

<tr><td></td><td><b>Total</b><input type="button" name="btn_total" value="Total" onclick="total()" /></td><td colspan="3"><center><input type="text" name="txt_total_qty" id="txt_total_qty" size="10"  value="<?php echo $row['total_qty'] ?>" /></center></td></tr>

<tr><td colspan="4"><center><input type="button" name="btn_update_outward_record" id="btn_update_outward_record" value="Update" onclick="btn_printenable(this.form)" /><input type="button" name="btn_post_to_stock_outward" id="btn_post_to_stock_outward" value="Post to File Stock" disabled="disabled" onclick="btn_enableshowdetails(this.form)" /><input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>

</table>

</form>

<!----------->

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

</body>
</html>
