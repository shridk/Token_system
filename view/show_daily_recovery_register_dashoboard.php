<?php
include('../model/Model.php');
$id = $_GET['id'];

///////////////////////////////for date convert////////////////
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
////////////////////////////////////////////////////////////////

$sq_daily_recovery = mysql_query("select * from daily_recovery_register where drr_no='$id'");
$sq_commitment_daily_recovery_details=mysql_query("select * from commitment_of_daily_recovery_register_details where drr_no='$id'");
?>
<center><table width="750" border="1" align="center">
<?php
while($row_daily_recovery=mysql_fetch_assoc($sq_daily_recovery))
{
$sq_emp_name_assigned=mysql_query("select emp_name,emp_no from emp where emp_no='$row_daily_recovery[assigned_to]'");
$row_emp_name_assigned=mysql_fetch_array($sq_emp_name_assigned);

$sq_emp_name_created=mysql_query("select emp_name,emp_no from emp where emp_no='$row_daily_recovery[created_by]'");
$row_emp_name_created=mysql_fetch_array($sq_emp_name_created);
echo '<tr><td  width="200"> <b>DRR No: </b> </td><td>'.$row_daily_recovery['drr_no'].'</td><td><b>DATE : </b></td><td colspan="5">'.dateconvert($row_daily_recovery['date']).'</td></tr>';
echo '<tr><td><b>CREATED BY : </b></td><td>'.$row_emp_name_created['emp_name'].'</td><td><b>ASSIGNED TO : </b></td><td colspan="5">'.$row_emp_name_assigned['emp_name'].'</td></tr>';

	if($row_daily_recovery['status']=='Complete' and $row_daily_recovery['generic_status']!='')
	{	
		echo '<tr><td><b>STATUS :- </b></td><td colspan="5">'.$row_daily_recovery['generic_status'].'</font></td></tr>';
	}
	else
	{	
		echo '<tr><td><b>STATUS :- </b></td><td colspan="5">'.$row_daily_recovery['status'].'</font></td></tr>';
	}
	
}
?>

<!--</table></center>
<br />
<table width="700" border="1"> -->
<tr><td width="300"> <b><center>CLIENT/SUPPLIER VENDOR NAME</center></b></font></td><td width=""> <b><center>PURPOSE</center></b></font></td><td width=""> <b><center>REMARKS</center></b></font></td><td width=""> <b><center>KMS WORKING</center></b></font></td><td width=""> <b><center>INCENTIVE PERCENT</center></b></font></td><td width=""> <b><center>INCENTIVE</center></b></font></td></tr>
</table>
<?php
while($row_commitment_daily_recovery_details = mysql_fetch_assoc($sq_commitment_daily_recovery_details))
{

		$sq_client_name = mysql_query("select cust_name,cust_code from customer_master where cust_code = '$row_commitment_daily_recovery_details[client_supplier_vendor_name]'");
	 	$row_name = mysql_fetch_assoc($sq_client_name);

echo '<tr><td width="300"><center>'.$row_name['cust_name'].'</center></td><td width=""><center>'.$row_commitment_daily_recovery_details['purpose'].'</center></td>'.'<td width=""><center>'.$row_commitment_daily_recovery_details['remark'].'</center></td>'.'<td width=""><center>'.$row_commitment_daily_recovery_details['kms_working'].'</center></td>'.'<td width=""><center>'.$row_commitment_daily_recovery_details['incentative_percent'].'</center></td>'.'<td width=""><center>'.$row_commitment_daily_recovery_details['incentative'].'</center></td></tr>';

}
?>

<tr><td colspan="9">
<form action="update_daily_recovery_register.php" method="post" name="frm_daily_recovery_register" id="frm_daily_recovery_register">
<input type="text" name="cmb_drr_no" id="cmb_drr_no" value="<?php echo $id; ?>" style="display:none"/>
<center><input type="submit" name="btn_goto_daily_recovery_register" id="btn_goto_daily_recovery_register" value="Goto Update" /></center>
</form>
</td></tr>

