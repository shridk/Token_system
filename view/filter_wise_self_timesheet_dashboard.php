<?php
include('../model/Model.php');

$id  = $_GET['id'];
$id1 = $_GET['id1'];
$count = 0;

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
?>
<table id="tblDisplay" width="750">
<tr><th width="10"></th><th style="background-color:#FFC993;">Employee Name</th><th style="background-color:#FFC993;" width="">Timesheet Entry Date</th><th width="" style="background-color:#FFC993;">Status</th></tr>
<?php

$sq_emp = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
  $r_emp = mysql_fetch_assoc($sq_emp);
  
$query = "select * from daily_timesheet_entry where emp_id='$_SESSION[emp_number]' and date between '".$id."' and '".$id1."' order by date desc";



$sq_timesheet = mysql_query("$query");
while($r_timesheet = mysql_fetch_assoc($sq_timesheet))
{

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r_timesheet['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r_emp['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.dateconvert($r_timesheet['date']).'</td>'.'<td width="200" style="background-color:#FADED1">'.$r_timesheet['status'].'</td>'.'</tr>';

            $count = $count + 1;
}


if($count == 1)
    {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
    }
	
	
$displaystyle = '';
if($count == 0)
{
  echo '<tr>'.'<td colspan="5">'.'<br />'.'<br />'.'<b>'.'<center>'.'No such Records Found'.'</center>'.'</b>'.'</td>'.'</tr>';
  $displaystyle = 'style="display:none"';
}
?>

<br><br>


<tr><td colspan="5"><center><input type="submit" name="btn_submit" id="btn_submit" value="Show Details" <?php echo $displaystyle; ?> /></center></td></tr>
</table>

