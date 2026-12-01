<?php
include('../model/Model.php');
$emp_no=$_GET['id1'];
$query = mysql_query("select password from login where emp_no='$emp_no'");
$r = mysql_fetch_assoc($query);
$mypass=$r['password'];
echo "<td><center><input type='text' id='password' style='width:160px;' name='password' value=".$mypass."></center></td>";


?>