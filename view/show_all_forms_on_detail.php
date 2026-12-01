<?php
include('../model/Model.php');
include('table_field_array_file.php');
$id = $_GET['id'];
//echo $id;
$no = strtok($id, '@');
$form_name = strtok('@');
$Form_ID = strtok('@');

//echo $no;
//echo $form_name;
//echo $Form_ID;
$query_1 = "DESCRIBE ".$form_name;
//echo $query_1;
$sq_1 = mysql_fetch_assoc(mysql_query("$query_1"));
//echo $sq_1;

//echo "no=".$no."frm=".$form_name." Form_ID=".$Form_ID."**** sq_1[0]".$sq_1["Field"];

//$qry="select * from ".$form_name." where token_no='".$no."'";
$qry="select * from ".$form_name." where token_no='".$no."' and ".$sq_1['Field']."='".$Form_ID."'";
//$qry="select * from ".$form_name." where token_no='".$no."' and ".$sq_1['Field']."='TPR1059'";

//echo $qry;

$sq = mysql_query("$qry");
$row = mysql_fetch_assoc($sq);

$row1=array_keys($row);
$sq = mysql_query("$qry");
$row2 = mysql_fetch_array($sq);

$counter=count($row1);

function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
$date='';
if($regis_date=='00-00-0000')
{
 $date;
}
else{
return $regis_date;
}
}

echo "<tr><td colspan='2'><h3><center>".$table_field_array[$form_name]['form_name']."<center></h3></td></tr>";	//new code

/////////////////////////code for update button///////////////////////////////////////
$update_link= $table_field_array [$form_name]['update_link'];
$cmb_box= $table_field_array [$form_name]['cmb_box'];
$no= $row2[0];
if ($form_name=='income_tax_return' || $form_name=='itr_business' || $form_name=='itr_co_operative' || $form_name=='itr_company' || $form_name=='itr_trust' || $form_name=='itr_notices' || $form_name=='itr_tax_audit' || $form_name=='itr_salary')
{

		echo '<tr><td colspan="2"><center><form action="'.$update_link.'" method="post"><input type="text" name="'.$cmb_box.'" id="'.$cmb_box.'"  value="'.$no.'" style="display:none"/><input type="text" name="txt_origin" id="txt_origin" value="direct_update_forms" style="display:none" /><input type="text" name="cmb_itr_category" id="cmb_itr_category" value="'.$form_name.'" style="display:none" /><input type="text" name="txt_itr_no" id="txt_itr_no" value="'.$no.'" style="display:none"/><input type="submit" value="Update" /></form></center></td></tr>';
}
elseif($form_name=='private_cmpy_various_form_used')
{
$res_forms_roc = mysql_fetch_assoc(mysql_query("select fcroc_no,roc_category from private_cmpy_various_form_used where fcroc_no='$no'"));
//	echo "roc category".$res_forms_roc['roc_category'];	
	echo '<tr><td colspan="2"><center><form name="frm_update" id="frm_update" action="'.$update_link.'" method="post">'.'<input type="text" id="cmb_fcroc_no" name="cmb_fcroc_no" value="'.$res_forms_roc['fcroc_no'].'" style="display:none" /><input type="text" name="txt_origin" id="txt_origin" value="direct_update_forms" style="display:none" />'.'<input type="text" id="form_name" name="form_name" value="'.$res_forms_roc['roc_category'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="Update"/></form></center></td></tr>';
}
else
{
		echo '<tr><td colspan="2"><center><form action="'.$update_link.'" method="post"><input type="text" name="'.$cmb_box.'" id="'.$cmb_box.'"  value="'.$no.'" style="display:none"/><input type="text" name="txt_origin" id="txt_origin" value="direct_update_forms" style="display:none" /><input type="submit" value="Update" /></form></center></td></tr>';
}
/////////////////////////end code for update button///////////////////////////////////////

for($i=0;$i<$counter;$i++)
{
	/*if($row1[$i]=='prepared_by' || $row1[$i]=='work_done_by' || $row1[$i]=='sanctioned_by')
	{
		$res_emp_name=mysql_fetch_assoc(mysql_query("select emp_name from emp where emp_no='$row2[$i]'"));
		if ($table_field_array[$temp_form_name][$temp_field_name]['display']=='Yes')
		{		echo "<tr><td width='40%'><b>".$table_field_array[$temp_form_name][$temp_field_name]['name']."</b></td><td>".$res_emp_name['emp_name']."</td></tr>";	}	//new code
	}
	else
	
	{*/
		$temp_form_name = $form_name;			//new code
		$temp_field_name = $row1[$i];			//new code
		
		if ($table_field_array[$temp_form_name][$temp_field_name]['display']=='Yes')
		{	
		if($table_field_array[$temp_form_name][$temp_field_name]['name']=='Date')
		{ 
		
		  echo "<tr><td width='40%'><b>".$table_field_array[$temp_form_name][$temp_field_name]['name']."</b></td><td>".dateconvert($row2[$i])."</td></tr>";
		}
		else
		if($table_field_array[$temp_form_name][$temp_field_name]['name']=='Bill Date' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Period To' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Period From'|| $table_field_array[$temp_form_name][$temp_field_name]['name']=='Date of Birth' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Date Of Commencement' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Date of Commencement of Business' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Certificate Recieved On' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Date of Commencement')
		{ 
		  echo "<tr><td width='40%'><b>".$table_field_array[$temp_form_name][$temp_field_name]['name']."</b></td><td>".dateconvert($row2[$i])."</td></tr>";
		}
		else
		if($table_field_array[$temp_form_name][$temp_field_name]['name']=='Date Order' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Date of Receipt of Notice' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Due date for Replying to Notice' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Date of Effect' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Period of Clearance Certificate Start'|| $table_field_array[$temp_form_name][$temp_field_name]['name']=='Period of Clearance Certificate End' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Cheque Date' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Period of Service Tax Return From' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Period of Service Tax Return To' || $table_field_array[$temp_form_name][$temp_field_name]['name']== 'Date of Ammendment' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Period Of Renewal From' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Period Of Renewal To' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Amount Recieved Date' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Renewal Validity From' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Renewal Validity To' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Since When Cancellation To Be Done' || $table_field_array[$temp_form_name][$temp_field_name]['name']== 'Date of Incorporation' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Date Of Intallation Machinery'|| $table_field_array[$temp_form_name][$temp_field_name]['name']=='Completion Date Stated' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Latest Balance Sheet Date' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Date Of Commencement Of Business' || $table_field_array[$temp_form_name][$temp_field_name]['name']=='Date Of Satisfaction Charge In Full'|| $table_field_array[$temp_form_name][$temp_field_name]['name']=='Date of Dissolution')
		{ 
		  echo "<tr><td width='40%'><b>".$table_field_array[$temp_form_name][$temp_field_name]['name']."</b></td><td>".dateconvert($row2[$i])."</td></tr>";
		}
		else
		{
		if($row2[$i]!='')
		{
		echo "<tr><td width='40%'><b>".$table_field_array[$temp_form_name][$temp_field_name]['name']."</b></td><td>".$row2[$i]."</td></tr>";
		}
		}				
		}	//new code
	//}
	
}
/*$update_link= $table_field_array [$temp_form_name]['update_link'];
$cmb_box= $table_field_array [$temp_form_name]['cmb_box'];
$no= $row2[0];
if ($form_name=='income_tax_return' || $form_name=='itr_business' || $form_name=='itr_co_operative' || $form_name=='itr_company' || $form_name=='itr_trust' || $form_name=='itr_notices' || $form_name=='itr_tax_audit' || $form_name=='itr_salary')
{

		echo '<tr><td colspan="2"><center><form action="'.$update_link.'" method="post"><input type="text" name="'.$cmb_box.'" id="'.$cmb_box.'"  value="'.$no.'" style="display:none"/><input type="text" name="txt_origin" id="txt_origin" value="direct_update_forms" style="display:none" /><input type="text" name="cmb_itr_category" id="cmb_itr_category" value="'.$form_name.'" style="display:none" /><input type="text" name="txt_itr_no" id="txt_itr_no" value="'.$no.'" style="display:none"/><input type="submit" value="Update" /></form></center></td></tr>';
}
elseif($form_name=='private_cmpy_various_form_used')
{
$res_forms_roc = mysql_fetch_assoc(mysql_query("select fcroc_no,roc_category from private_cmpy_various_form_used where fcroc_no='$no'"));
//	echo "roc category".$res_forms_roc['roc_category'];	
	echo '<tr><td colspan="2"><center><form name="frm_update" id="frm_update" action="'.$update_link.'" method="post">'.'<input type="text" id="cmb_fcroc_no" name="cmb_fcroc_no" value="'.$res_forms_roc['fcroc_no'].'" style="display:none" />'.'<input type="text" id="form_name" name="form_name" value="'.$res_forms_roc['roc_category'].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="Update"/></form></center></td></tr>';
}
else
{
		echo '<tr><td colspan="2"><center><form action="'.$update_link.'" method="post"><input type="text" name="'.$cmb_box.'" id="'.$cmb_box.'"  value="'.$no.'" style="display:none"/><input type="submit" value="Update" /></form></center></td></tr>';
}
*/
?>