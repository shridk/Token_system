<?php
include('../model/Model.php');

function dateconvert_for_notice($regis_date) 
{
if($regis_date=='')
{
return $regis_date;
}
else
{
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
return $regis_date;
}
}	

$id = $_GET['id'];
$seen_count = 0;
$i = 1;

echo "<table>";
$sq_notice_master = mysql_query("select notice_id, subject, contents from notice_master where notice_id='$id'");
$r_notice_master = mysql_fetch_assoc($sq_notice_master);

echo '<tr>'.'<td colspan="3">'.'<b>'."Notice Id : ".'</b>'.$id.'</td>'.'</tr>';
echo '<tr>'.'<td colspan="3">'.'<b>'."Subject : ".$r_notice_master['subject'].'</b>'.'</td>'.'</tr>';

echo '<tr>'.'<td colspan="3">'.'<b>'."Contents : ".'</b>'.$r_notice_master['contents'].'</td>'.'</tr><br />';

echo "<tr><th width='50'>Sr No.</th><th>Employee Name</th><th>Seen On Date</th></tr>";
		$sq=mysql_query("select emp_no,seen_date from seen_notice where notice_id='$id'");
	while ($row = mysql_fetch_assoc($sq))
	{
		$emp_name = mysql_query("select emp_name from emp where emp_no='$row[emp_no]' and status!='disabled'");
		while($emp = mysql_fetch_assoc($emp_name))
		{
		echo "<tr><td>".$i."</td><td>".$emp['emp_name']."</td><td>".dateconvert_for_notice($row['seen_date'])."</td></tr>";
		$seen_count = $seen_count + 1;
		$i = $i + 1;
		}
		
	}
	
	$sq_emp = mysql_query("select emp_no from emp where status!='disabled'");
	$r_emp = mysql_num_rows($sq_emp);
	
	
	$seen_per = $seen_count/$r_emp * 100;
	$seen_per = round($seen_per, 2);


echo '<tr>'.'<td colspan="3">'.'<b>'."Seen Percentage : ".$seen_per.'</b>'.'</td>'.'</tr>';

echo "</table>";
?>
