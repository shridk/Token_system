<?php
include('../model/Model.php');
$id = $_GET['id'];
function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
return $regis_date;
}

echo "<table>";
$sq5 = mysql_query("select * from schedule_master where schedule_id='$id'");
$row=mysql_fetch_assoc($sq5);
echo  "<tr><th colspan='2'><strong> Schedule Details </strong></th><tr>";
echo ($row['name']!='') ? "<tr><td width='30%' align='center'><strong>Name</strong></td><td>".$row['name']."</td></tr>": "" ;
echo ($row['date_and_time_to_execute']!='0000-00-00') ? "<tr><td width='30%' align='center'><strong>Date And Time To Execute</strong></td><td>".dateconvert($row['date_and_time_to_execute'])."</td></tr>": "" ;
echo ($row['year']!='') ? "<tr><td width='30%' align='center'><strong>Financial Year</strong></td><td>".$row['year']."</td></tr>": "" ;
echo ($row['from_due_date']!='0000-00-00') ? "<tr><td><strong>From Due Date</strong></td><td>".dateconvert($row['from_due_date'])."</td></tr>": "" ;
echo ($row['to_due_date']!='0000-00-00') ? "<tr><td><strong>To Due Date</strong></td><td>".dateconvert($row['to_due_date'])."</td></tr>": "" ;
echo ($row['description']!='') ? "<tr><td width='30%' align='center'><strong>Description</strong></td><td>".$row['description']."</td></tr>": "" ;
echo ($row['remarks']!='') ? "<tr><td width='30%' align='center'><strong>Remarks</strong></td><td>".$row['remarks']."</td></tr>": "" ;
echo ($row['status']!='') ? "<tr><td width='30%' align='center'><strong>Status</strong></td><td>".$row['status']."</td></tr>": "" ;
echo ($row['type']!='') ? "<tr><td width='30%' align='center'><strong>Type</strong></td><td>".$row['type']."</td></tr>": "" ;

echo ($row['created_by']!='') ? "<tr><td width='30%' align='center'><strong>Created By</strong></td><td>".$row['created_by']."</td></tr>": "" ;
echo ($row['created_date']!='0000-00-00') ? "<tr><td><strong>Created Date</strong></td><td>".dateconvert($row['created_date'])."</td></tr>": "" ;
echo ($row['created_remarks']!='') ? "<tr><td width='30%' align='center'><strong>Created Remark</strong></td><td>".$row['created_remarks']."</td></tr>": "" ;

echo ($row['approved_by']!='') ? "<tr><td width='30%' align='center'><strong>Approved By</strong></td><td>".$row['approved_by']."</td></tr>": "" ;
echo ($row['approved_date']!='0000-00-00') ? "<tr><td><strong>Approved Date</strong></td><td>".dateconvert($row['approved_date'])."</td></tr>": "" ;
echo ($row['approved_remarks']!='') ? "<tr><td width='30%' align='center'><strong>Approved Remark</strong></td><td>".$row['approved_remarks']."</td></tr>": "" ;

echo ($row['authorized_by']!='') ? "<tr><td width='30%' align='center'><strong>Authorized By</strong></td><td>".$row['authorized_by']."</td></tr>": "" ;
echo ($row['authorized_date']!='0000-00-00') ? "<tr><td><strong>Authorized Date</strong></td><td>".dateconvert($row['authorized_date'])."</td></tr>": "" ;
echo ($row['authorized_remarks']!='') ? "<tr><td width='30%' align='center'><strong>Authorized Remark</strong></td><td>".$row['authorized_remarks']."</td></tr>": "" ;

echo ($row['work']!='') ? "<tr><td width='30%' align='center'><strong>Work</strong></td><td>".$row['work']."</td></tr>": "" ;
echo ($row['last_run_on']!='0000-00-00') ? "<tr><td><strong>Last Run On</strong></td><td>".dateconvert($row['last_run_on'])."</td></tr>": "" ;

echo "</table>";

?>