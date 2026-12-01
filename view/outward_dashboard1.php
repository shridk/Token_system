<?php
include('../model/Model.php');
include('generic_approve_authorize.php');
$id = $_GET['id'];


echo '<table>';

echo '<tr>'.'<th width="400">'."File Name".'</th>'.'<th width="100">'."Qty".'</th>'.'</tr>';

$sq5 = mysql_query("select * from outward_record where outward_no='$id'");

while($row=mysql_fetch_assoc($sq5))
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





echo '<tr bgcolor="#fecccc">'.'<td width="100">'."Sales Book".'</th>'.'<td width="100">'.$row['sales_book_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100">'."Sales Flat File".'</th>'.'<td width="100">'.$row['sales_flat_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100">'."Sales Box File".'</th>'.'<td width="100">'.$row['sales_box_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100">'."Purchase Flat File".'</th>'.'<td width="100">'.$row['purchase_flat_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100">'."Purchase Box File".'</th>'.'<td width="100">'.$row['purchase_box_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100">'."Bank Statment folder".'</th>'.'<td width="100">'.$row['bank_statment_folder_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100">'."Bank Statment Pass Book".'</th>'.'<td width="100">'.$row['bank_statment_pass_book_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100">'."Bank Statment Flat File".'</th>'.'<td width="100">'.$row['bank_statment_flat_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100">'."Loan Statment Folder".'</th>'.'<td width="100">'.$row['loan_statment_folder_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100">'."Loan Statment Flat File".'</th>'.'<td width="100">'.$row['loan_statment_flat_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100">'."Expenses Flat File".'</th>'.'<td width="100">'.$row['expenses_flat_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100">'."Expenses Box File".'</th>'.'<td width="100">'.$row['expenses_box_file_qty'].'</td>'.'</tr>';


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
 echo '<tr bgcolor="#fecccc">'.'<td width="100">'.$file_names[$i].'</th>'.'<td width="100">'.$file_qty[$i].'</td>'.'</tr>';
}

echo '<tr bgcolor="#fecccc">'.'<td width="100">'.'<b>'."Total Outward Files".'</b>'.'</th>'.'<td width="100">'.$row['total_qty'].'</td>'.'</tr>'.'<br /><br />';

/*if($row['status']=='Posted')
{
	echo '<tr><td colspan="2"><center>'.generic_approve_authorize('outward_record','outward_no',$id).'</center></td></tr>';
}*/

}

echo '</table>'

?>