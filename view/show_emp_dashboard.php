<?php
include('../model/Model.php');

$dept=$_GET['id'];
$status=$_GET['id1'];
$role=$_GET['id2'];
$grade=$_GET['id3'];
$type_of_employee=$_GET['id4'];
$company=$_GET['id5'];


$query = "select * from emp where";

if($dept == 'all')
{
  $query = $query." 1";
}
else
{
  $query = $query." dept_no='$dept'";
}

if($status == 'all')
{
  $query = $query." and 1";
}
else
{
  $query = $query." and status='$status'";
}

if($grade == 'all')
{
  $query = $query." and 1";
}
else
{
  $query = $query." and grade='$grade'";
}

if($type_of_employee == 'all')
{
  $query = $query." and 1";
}
else
{

  $query = $query." and type_of_employee='$type_of_employee'";
}

if($company == 'all')
{
  $query = $query." and 1";
}
else
{

  $query = $query." and company='$company'";
}

if($role == 'all')
{
  $role_str = "1";
}
else
{
  $role_str = " role='$role'";
}

$sq_emp = mysql_query("$query");
$total = 0;
//$sq_emp = mysql_query("select * from emp order by emp_name");
while($r_emp = mysql_fetch_assoc($sq_emp))
{
  $sq_dept = mysql_query("select * from dept where dept_no='$r_emp[dept_no]'");
  while($r_dept = mysql_fetch_assoc($sq_dept))
  {
     
 	 $sq_role = mysql_query("select * from login where $role_str and emp_no='$r_emp[emp_no]'");
 	 while($r_role = mysql_fetch_assoc($sq_role))
 	 {
	    $total = $total + 1;
   	 	?>	
	 <tr><td width="100"><?php echo $r_emp['emp_no']; ?></td><td width="280"><?php echo $r_emp['emp_name']; ?></td><td width="150"><?php echo $r_dept['dept_name']; ?></td><td width="150"><?php echo $r_emp['status']; ?></td><td width="150"><?php echo $r_role['role']; ?></td><td width="150"><?php echo $r_emp['salary']; ?></td><td width="150"><?php echo $r_emp['mobile_number']; ?></td></tr>
		<?php
  	 }
  }
}

?>

<tr><td colspan="7"><b> Total no. of Employees: <?php echo $total; ?></b> </td></tr>
