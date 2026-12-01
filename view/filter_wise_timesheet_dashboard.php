<?php
include('../model/Model.php');

$id  = $_GET['id'];
$id1 = $_GET['id1'];
$id2 = $_GET['id2'];
$id3 = $_GET['id3'];
$id4 = $_GET['id4'];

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
<tr><th width="10"></th><th style="background-color:#FFC993;">Employee Name</th><th style="background-color:#FFC993;" width="">Timesheet Entry Date</th><th width="" style="background-color:#FFC993;">Total Time Required (Hrs)</th></tr>
<?php
$query = "select * from daily_timesheet_entry where status='$id3'";


if($id4 == 'all')
{
   $query = $query." and 1";
}
else
{
   $query = $query." and dept_no='".$id4."'";
}

if($id2 == 'all')
{
  $query = $query." and 1";
}
else
{
  $query = $query." and emp_id='".$id2."'";
}


$query = $query."  and date between '".$id."' and '".$id1."' order by date desc";



$sq_timesheet = mysql_query("$query");

while($r_timesheet = mysql_fetch_assoc($sq_timesheet))
{
if($_SESSION['user_role'] == 'Admin' && $id3 == 'completed')
{
    $sq_login = mysql_query("select emp.emp_no, emp.emp_name, login.role, login.emp_no from login, emp where (login.role='Manager' or login.role='Cashier') and login.emp_no='$r_timesheet[emp_id]' and emp.emp_no='$r_timesheet[emp_id]'");
}
else if($_SESSION['user_role'] == 'Admin' && $id3 == 'approved')
{
    $sq_login = mysql_query("select emp.emp_no, emp.emp_name, login.role, login.emp_no from login, emp where (login.role='Department head' or login.role='Manager') and login.emp_no='$r_timesheet[emp_id]' and emp.emp_no='$r_timesheet[emp_id]'");
}
else if($_SESSION['user_role'] == 'Admin' && $id3 == 'authorized')
{
    $sq_login = mysql_query("select emp.emp_no, emp.emp_name, login.role, login.emp_no from login, emp where (login.role='Department head' or login.role='Manager') and login.emp_no='$r_timesheet[emp_id]' and emp.emp_no='$r_timesheet[emp_id]'");
}
else if($_SESSION['user_role'] == 'Manager' && $id3 == 'completed')
{
   
   $sq_login = mysql_query("select emp.emp_no, emp.emp_name, login.role, login.emp_no from login, emp where login.role='Department head' and login.emp_no='$r_timesheet[emp_id]' and emp.emp_no='$r_timesheet[emp_id]'");
}
else if($_SESSION['user_role'] == 'Manager' && $id3 == 'approved')
{
   $sq_login = mysql_query("select emp.emp_no, emp.emp_name, login.role, login.emp_no from login, emp where (login.role='Employee' or login.role='Receptionist' or login.role='Cashier') and login.emp_no='$r_timesheet[emp_id]' and emp.emp_no='$r_timesheet[emp_id]'");
}
else if($_SESSION['user_role'] == 'Manager' && $id3 == 'authorized')
{
   $sq_login = mysql_query("select emp.emp_no, emp.emp_name, login.role, login.emp_no from login, emp where login.role='Employee' and login.emp_no='$r_timesheet[emp_id]' and emp.emp_no='$r_timesheet[emp_id]'");
}
else if($_SESSION['user_role'] == 'Department head' && $id3 == 'completed')
{
   
   $sq_emp = mysql_query("select dept_no, emp_no, emp_name from emp where emp_no='$_SESSION[emp_number]'");
   $r_emp = mysql_fetch_assoc($sq_emp);
   
   $sq_login = mysql_query("select emp.emp_no, emp.emp_name, login.role, login.emp_no, emp.dept_no from login, emp where (login.role='Employee' or login.role='Receptionist') and login.emp_no='$r_timesheet[emp_id]' and emp.emp_no='$r_timesheet[emp_id]' and emp.dept_no='$r_emp[dept_no]'");
   
}

while($r_login = mysql_fetch_assoc($sq_login))
	{	

		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r_timesheet['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r_login['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.dateconvert($r_timesheet['date']).$r_timesheet['timesheet_id'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r_timesheet['total_time_reqd'].'</td>'.'</tr>';

            $count = $count + 1;
     }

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

