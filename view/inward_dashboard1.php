<?php
include('../model/Model.php');
include('generic_approve_authorize.php');
$id = $_GET['id'];


echo '<table >';


echo '<tr>'.'<th width="400" colspan="5">'."File Name".'</th>'.'<th width="100">'."Qty".'</th>'.'</tr>';


$sq5 = mysql_query("select * from inward_record where inward_no='$id'");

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

echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'."Sales Book".'</th>'.'<td width="100">'.$row['sales_book_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'."Sales Flat File".'</th>'.'<td width="100">'.$row['sales_flat_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'."Sales Box File".'</th>'.'<td width="100">'.$row['sales_box_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'."Purchase Flat File".'</th>'.'<td width="100">'.$row['purchase_flat_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'."Purchase Box File".'</th>'.'<td width="100">'.$row['purchase_box_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'."Bank Statment folder".'</th>'.'<td width="100">'.$row['bank_statment_folder_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'."Bank Statment Pass Book".'</th>'.'<td width="100">'.$row['bank_statment_pass_book_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'."Bank Statment Flat File".'</th>'.'<td width="100">'.$row['bank_statment_flat_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'."Loan Statment Folder".'</th>'.'<td width="100">'.$row['loan_statment_folder_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'."Loan Statment Flat File".'</th>'.'<td width="100">'.$row['loan_statment_flat_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'."Expenses Flat File".'</th>'.'<td width="100">'.$row['expenses_flat_file_qty'].'</td>'.'</tr>';

echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'."Expenses Box File".'</th>'.'<td width="100">'.$row['expenses_box_file_qty'].'</td>'.'</tr>';

if($row['other_file_name1'] != '')
{
echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'.$row['other_file_name1'].'</th>'.'<td width="100">'.$row['other_file_qty1'].'</td>'.'</tr>';
}
if($row['other_file_name2'] != '')
{
echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'.$row['other_file_name2'].'</th>'.'<td width="100">'.$row['other_file_qty2'].'</td>'.'</tr>';
}
if($row['other_file_name3'] != '')
{
echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'.$row['other_file_name3'].'</th>'.'<td width="100">'.$row['other_file_qty3'].'</td>'.'</tr>';
}
echo '<tr bgcolor="#fecccc">'.'<td width="100" colspan="5">'.'<b>'."Total Inward Files".'</b>'.'</th>'.'<td width="100">'.$row['total_qty'].'</td>'.'</tr><br /><br />';
echo '</table>';
/*if($row['status']=='Posted')
{
	generic_approve_authorize('inward_record','inward_no',$id);
}*/

}



?>