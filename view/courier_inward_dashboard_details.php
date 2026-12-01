<?php
include('../model/Model.php');
$id = $_GET['id'];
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
echo "<table>";

$sq5 = mysql_query("select * from courier_inword where courier_code='$id'");
$row=mysql_fetch_assoc($sq5);

$sq3 = mysql_query("select * from emp where emp_no='$row[acknowledge_by]'");
$ro3 = mysql_fetch_assoc($sq3);	
$acknowledge_by = $ro3['emp_name'];

$sq3 = mysql_query("select * from emp where emp_no='$row[authorized_by]'");
$ro3 = mysql_fetch_assoc($sq3);	
$authorized_by = $ro3['emp_name'];

$sq3 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
$ro3 = mysql_fetch_assoc($sq3);	
$approved_by = $ro3['emp_name'];

if($row['in_time']!='')
{
date_default_timezone_set('Asia/Calcutta');
$in_time = date('h:i a', $row['in_time']);
}
else
{
$in_time ='';
}
if($row['out_time']!='')
{
date_default_timezone_set('Asia/Calcutta');
$out_time = date('h:i a', $row['out_time']);
}
else
{
$out_time ='';
}

echo "<tr><th> Content No. </th><th>Content</th><tr>";
echo "<tr><td width='30%' align='center'>1</td><td>".$row['content_1']."</td></tr>";
echo ($row['content_2']!='') ? "<tr><td>2</td><td>".$row['content_2']."</td></tr>" : "";
echo ($row['content_3']!='') ?"<tr><td>3</td><td>".$row['content_3']."</td></tr>" : "";
echo ($row['content_4']!='') ?"<tr><td>4</td><td>".$row['content_4']."</td></tr>" : "";
echo ($row['content_5']!='') ?"<tr><td>5</td><td>".$row['content_5']."</td></tr>" : "";
echo ($row['type']!='') ?"<tr><td>Type</td><td>".$row['type']."</td></tr>" : "";
echo ($row['remarks']!='') ?"<tr><td>Remarks</td><td>".$row['remarks']."</td></tr>" : "";
echo "<tr><td>In Time</td><td>".$in_time."</td></tr>";
echo ($acknowledge_by!='') ?"<tr><td>Acknowledge By</td><td>".$acknowledge_by."</td></tr>" : "";
echo ($row['acknowledge_remark']!='') ?"<tr><td>Acknowledge Remark</td><td>".$row['acknowledge_remark']."</td></tr>" : "";
echo ($row['acknowledge_date']!='0000-00-00') ?"<tr><td>Acknowledge Date</td><td>".dateconvert($row['acknowledge_date'])."</td></tr>" : "";
echo ($approved_by!='') ?"<tr><td>Approved By</td><td>".$approved_by."</td></tr>" : "";
echo ($row['approved_remarks']!='') ?"<tr><td>Approved Remark</td><td>".$row['approved_remarks']."</td></tr>" : "";
echo ($row['approved_date']!='0000-00-00') ?"<tr><td>Approved Date</td><td>".dateconvert($row['approved_date'])."</td></tr>" : "";
echo ($authorized_by!='') ?"<tr><td>Authorized By</td><td>".$authorized_by."</td></tr>" : "";
echo ($row['authorized_remarks']!='') ?"<tr><td>Authorized Remark</td><td>".$row['authorized_remarks']."</td></tr>" : "";
echo ($row['authorized_date']!='0000-00-00') ?"<tr><td>Authorized Date</td><td>".dateconvert($row['authorized_date'])."</td></tr>" : "";
echo ($row['recieved_remarks']!='') ?"<tr><td>Recieved Remarks</td><td>".$row['recieved_remarks']."</td></tr>" : "";
echo ($out_time!='') ?"<tr><td>Out Time</td><td>".$out_time."</td></tr>" : "";
echo "<tr><td colspan='2'>"?>
<form action="updatecourierinward.php" method="post" id="frm_select_update_courier_inward" name="frm_select_update_courier_inward">
<input type="text" name="cmb_courier" id="cmb_courier" value="<?php echo $id; ?>" style="display:none" />
 <center><input type="submit" name="btn_goto_update_courier_inward" id="btn_goto_update_courier_inward" value="Goto Update" /></center>
</form>
<?php
echo "</td></tr></table>";

?>