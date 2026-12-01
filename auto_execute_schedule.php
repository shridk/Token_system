<?php 
include("model/Model.php"); 
$dbconnect = new Model();
?>
<html>
<head>
<meta http-equiv="refresh" content="50">
</head>
<body>

<?php
$lasttime = time();
$varc = 0;
$v = 0;
$timesheet_entry = 0;
$lastdate = '2013-02-27';
$changedate = date('Y-m-d');

    $s = mysql_query("select schedule_id from schedule_master where date_and_time_to_execute='$changedate'");
	while($m = mysql_fetch_assoc($s))
	{
	    $dbconnect->execute_schedule($m['schedule_id']);
		echo "<br>";
	}
	if(mysql_num_rows($s) == 0)
	{
	 echo "Can not execute";
	}


?>

</body>
</html>