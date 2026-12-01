<?php include("../model/Model.php"); 

require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=1;
$tot = 0;
 $str = '';
 $totamt = 0;
//Table with 20 rows and 4 columns

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Timesheet Dashboard',0,1,'C');

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<!--<script type="text/javascript" src="../script.js"></script> -->

	
	<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:941px;
	height:400px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>
<script type="text/javascript">
var prevRow = null;
var prevColor = null;
function toggle(it) {
  if (prevRow != null)
    {prevRow.style.backgroundColor = prevColor;}
  prevRow = it;
  prevColor = it.style.backgroundColor;
  if ((it.style.backgroundColor == "none") || (it.style.backgroundColor == ""))
    {it.style.backgroundColor = "#fecccc";}
  else
    {it.style.backgroundColor = "";}
}
</script>

<script type="text/javascript"> 
function showUser(anchor)
{
var str = anchor.getAttribute('value');

if (str=="")
{
document.getElementById("txtHint").innerHTML="";
return;
}
if (window.XMLHttpRequest)
{// code for IE7+, Firefox, Chrome, Opera, Safari
xmlhttp=new XMLHttpRequest();
}
else
{// code for IE6, IE5
xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
}
xmlhttp.onreadystatechange=function()
{
if (xmlhttp.readyState==4 && xmlhttp.status==200)
{
var myTable = document.getElementById('tblDisplay');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;

}
}
xmlhttp.open("GET","show_timesheet_details.php?id="+str,true);
xmlhttp.send();
}



function timesheetdashboardfilter()
{

str1 = document.getElementById("cmb_status").value;
str2 = document.getElementById("cmb_from_date").value;
str3 = document.getElementById("cmb_to_date").value;
str4 = document.getElementById("cmb_dept").value;
str5 = document.getElementById("cmb_emp").value;
str6 = document.getElementById("txt_fromtime").value;
str7 = document.getElementById("txt_totime").value;
str8 = document.getElementById("cmb_client").value;



if (Date.parse(str2.trim()) > Date.parse(str3.trim()))
{
	alert("Please check date range!\nFrom Date cannot be greater than To Date!")
	return false;
}


var myTable = document.getElementById("tblDisplay");
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML="";

if (window.XMLHttpRequest)
{// code for IE7+, Firefox, Chrome, Opera, Safari
xmlhttp=new XMLHttpRequest();
}
else
{// code for IE6, IE5
xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
}
xmlhttp.onreadystatechange=function()
{
if (xmlhttp.readyState==4 && xmlhttp.status==200)
{
var myTable = document.getElementById('tblDisplay2');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","timesheet_dashboard_filter.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+str7+"&id8="+str8, true);

xmlhttp.send();
}
</script>


<script type="text/javascript" src="../js/jquery.min.js"></script> 
  <script type="text/javascript" src="../js/jquery.timepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../css/jquery.timepicker.css" />
  <meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  <script type="text/javascript" src="../js/rainbow.js"></script>
  <link rel="stylesheet" type="text/css" href="../css/rainbow.css" />

  <script type="text/javascript" src="../js/jquery-ui.min.js"></script> 
  <link rel="stylesheet" type="text/css" href="../css/jquery-ui.css" />

<style type="text/css">
	body { background: #fff; color: #333; font-family: helvetica, arial, sans-serif; margin: 30px; font-size: 15px;  }
	h1, h2, h3 { color: #000; }
	h2, h3 { margin: 30px 0 10px 0; }
	h2:first-child, h3:first-child { margin-top: 0; }
	p, .p { margin: 10px 0 20px 0; }
	input.time, input.date { font-size: 13px; }
	input.time { width: 80px; }
	input.date { width: 90px; }
	a { color: #00f; }
	h1 a { color: #000; }
	image { border: 0; }

	.example { border: 1px solid #ddd; background: #f4f4f4; padding: 10px; margin: 10px 0 30px 0; }
	.example h3 { margin: 0 0 10px 0; }
	.example p { margin: 20px 0 0 0; }

	.code { font-family: Consolas, Monaco, "Courier New", Courier; margin: 20px 0 0 0; background: #333; }

	#container { margin: 0 auto; width: 700px; }
	h1 { font-size: 3.8em; color: #000; margin: 0 0 35px 0; }
	h1 .small { font-size: 0.4em; }*/
	h1 a { text-decoration: none }*/
	h2 { font-size: 1.5em; color: #000; }
	.byline { font-size: 1.5em; font-weight: bold; margin: 20px 0 0 0; }
	.byline a { text-decoration: none; }
	.description { font-size: 1.2em; margin: 20px 0 40px 0; font-style: italic;}
	#download { float: right; padding-top: 35px; }
	pre { background: #000; color: #fff; padding: 15px;}
	hr { border: 0; width: 80%; border-bottom: 1px solid #aaa}
	.footer { text-align:center; padding-top:30px; font-style: italic; }

	div.ui-datepicker { font-size: 11px; }
  </style>
  
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Daily Timesheet Entry</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <!--  <script type="text/javascript" src="../jquery.js"></script> -->
    <script type="text/javascript" src="../script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>

</head>
<body>
<div id="art-page-background-middle-texture"> 
<div id="art-page-background-glare-wrapper">
    <div id="art-page-background-glare"></div>
</div>
<div id="art-main"> 
    <div class="cleared reset-box"></div>
    <div class="art-box art-sheet">
        <div class="art-box-body art-sheet-body">
            <div class="art-header">
                <div class="art-logo">
<?php //include('../view/generic_logout.php'); ?>                                                </div>
                
            </div>
            <div class="cleared reset-box"></div>
<div class="art-bar art-nav">
<div class="art-nav-outer">
<!--	<ul class="art-hmenu">
	<li>
			<a href="dashboard.php" class="active">Client Token</a>
			<ul>
				<li>
                    <a href="createclient.php">Create Client Token</a>

                </li>
				<li>
                    <a href="updateclient_no.php">Update Client Token</a>

                </li>
				
			</ul>
		</li>	
		<li>
			<a href="#">Client</a>
			<ul>
			<li>
			<a href="search_for_update.php">Search Client</a>
			</li>
			<li>
			<a href="addcustomer.php">Add Client</a>
			</li>
			<li>
			<a href="updatecustomer.php">Update Client</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Group</a>
			<ul>
			<li>
			<a href="add_group.php">Add Group</a>
			</li>
			<li>
			<a href="update_group_select.php">Update Group</a>
			</li>
			</ul>
		</li>
		
		<li>
			<a href="#">Complete Work Register</a>
			<ul>
			<li>
			<a href="complete_work_reg.php">Create Complete Work Register</a>
			</li>
			<li>
			<a href="update_complete_work_reg.php">Update Complete Work Register</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Department</a>
			<ul>
			<li>
			<a href="add_dept.php">Add Department</a>
			</li>
			<li>
			<a href="update_dept_no.php">Update Department</a>
			</li>
			<li>
			<a href="tasks_add.php">Add Department Tasks</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Employee</a>
			<ul>
			<li>
			<a href="add_emp.php">Add Employee</a>
			</li>
			<li>
			<a href="update_emp_no.php">Update Employee</a>
			</li>
			</ul>
		</li> 
		<li>
			<a href="#">Register</a>
			<ul>
			<li>
			<a href="service_tax_reg.php">Service Tax Registration</a>
			</li>
			<li>
			<a href="update_service_tax_reg_select.php">Update Service Tax Registration</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="report.php">Report</a>
		</li> 
	</ul> -->
</div>
</div>
<div class="cleared reset-box"></div>
<div class="art-layout-wrapper">
                <div class="art-content-layout">
                    <div class="art-content-layout-row">
                      <!--  <div class="art-layout-cell art-sidebar1"> -->
<!--<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
               <?php
				 /*include('read_xml_roles.php');
				 $link = new roles_xml();
				 $link->displaylinks();*/
                 ?>
                
                                		<div class="cleared"></div>
                    </div>
                </div>
		<div class="cleared"></div>
    </div>
</div> -->

                          <div class="cleared"></div>
                        </div>
                        <div class="art-layout-cell art-content">  
<div class="art-box art-post">   
    <div class="art-box-body art-post-body">   
<div class="art-post-inner art-article">  
                                <!--div class="art-postmetadataheader">
                                        <h2 class="art-postheader"><center>Timesheet Dashboard</center>
                                        </h2>
                                                                            </div-->
                                <div class="art-postcontent">    
								 <form action="../report/timesheet_dashboard_report.php" name="daily_timesheet_entry" method="post" target="_blank">    
										  
<?php
$date = date("Y-m-d");
$date1 = date('d-M-y', strtotime($date)); 

?>
<a href="daily_timesheet_entry.php"><input type="button" name="btn_back" id="btn_back" value="Back" /></a>
<input type="submit" name="btn_print" id="btn_print" value="Print" />
<table border="1" width="940"><tr>
<td>
<b><font color="#000000">Status: </font></b></td><td>
<select style="width:120px" name="cmb_status" id="cmb_status" onchange="timesheetdashboardfilter()">
<option value='All' selected="selected">All</option>
<option value='created'>Created</option>
<option value='completed'>Completed</option>
<option value='approved'>Approved</option>
<option value='authorized'>Authorized</option>
</select>
</td>
<td>
<b><font color="#000000">From Date: </font> </b></td><td>
<select style="width:120px" name="cmb_from_date" id="cmb_from_date" onchange="timesheetdashboardfilter()">
<!--<option value='all' selected="selected">--All--</option> -->
<?php
$today_date = date('Y-m-d');
//echo "<option value='$today_date' selected='selected'>$today_date</option>";

$sq= "select distinct date from daily_timesheet_entry order by date desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
//echo "<option value='$r[date]'>$r[date]</option>";
}

?>

</select>
</td>

<td><b><font color="#000000">To Date: </font></b></td>
<td><select style="width:120px" name="cmb_to_date" id="cmb_to_date" onchange="timesheetdashboardfilter()">
<?php $today_date = date('Y-m-d');

//echo "<option value='$today_date' selected='selected'>$today_date</option>";
$sq= "select distinct date from daily_timesheet_entry order by date desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
if($r['date'] != $today_date)
{
//echo "<option value='$r[date]'>$r[date]</option>";
}
}

?>

</select>
</td>

</font>

<td><b><font color="#000000">
Department: </font></b></td>
<td><select style="width:120px" name="cmb_dept" id="cmb_dept" onchange="timesheetdashboardfilter()">
<option value='All' selected="selected">All</option> 
<?php
$sq= "select * from dept";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
//echo "<option value='$r[dept_no]'>$r[dept_name]</option>";
}

?>
</select>
</td>
</tr>

<tr>
<td><b><font color="#000000">Employee: </font></b></td>
<td>
<select name="cmb_emp" id="cmb_emp" onchange="timesheetdashboardfilter()" style="width:120px">

<?php
if($_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Admin')
{
$sq4= "select * from emp where status<>'disabled'";
$result1 = mysql_query($sq4);
//echo "<option selected='selected'>All</option>";
while($rw3 = mysql_fetch_array($result1)) {
//echo "<option value='$rw3[emp_no]'>$rw3[emp_name]</option>";
}
}
else if($_SESSION['user_role'] == 'Employee')
{
 $sq4= "select * from emp where status<>'disabled' and emp_no='$_SESSION[emp_number]'";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
//echo "<option value='$rw3[emp_no]' selected='selected'>$rw3[emp_name]</option>";
}
}


?>

</select></td>

<td><b><font color="#000000">Client: </font></b></td>
<td>
<select name="cmb_client" id="cmb_client" onchange="timesheetdashboardfilter()" style="width:120px">
<option value="all" selected="selected">All</option>
<?php
$sq4= "select * from customer_master where status<>'Inactive' order by cust_name";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
//echo "<option value='$rw3[cust_code]'>$rw3[cust_name]</option>";
}
?>

</select></td>

<?php
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<td><b><font color="#000000">From Time</font></b></td>
<td><input type="text" name="txt_fromtime" id="txt_fromtime" size="20" onchange="timesheetdashboardfilter()"/>
        <script>
		  $(function() {
			$('#txt_fromtime').timepicker();
		  });
		</script></td>
		<td><b><font color="#000000">To Time</font></b></td>
<td colspan="3"><input type="text" name="txt_totime" id="txt_totime" size="20" onchange="timesheetdashboardfilter()"/>
        <script>
		  $(function() {
			$('#txt_totime').timepicker();
		  });
		</script></td>
		</tr>
<tr>

</tr>

</font>
</table>

<?php
$status = $_POST['cmb_status'];
$frm_date = $_POST['cmb_from_date'];
$to_date = $_POST['cmb_to_date'];
$dept = $_POST['cmb_dept'];
$emp = $_POST['cmb_emp'];
$client = $_POST['cmb_client'];
$from_time = $_POST['txt_fromtime'];
$to_time = $_POST['txt_totime'];



$pdf->SetFont('Arial','',9);
  $pdf->Cell(190,6,'',0,1,'C');

  $pdf->SetWidths(array(22,23,22,23,25,25,25,25));
$pdf->Row(array('Status:',$status ,'From Date:',$frm_date ,'To Date:', $to_date,'Department:',$dept));
$pdf->Row(array('Employee:',$emp ,'Client:',$client ,'From Time:', $from_time,'To Time:',$to_time));

$pdf->SetFont('Arial','b',9);
  $pdf->Cell(190,6,'',0,1,'C');

  $pdf->SetWidths(array(20,15,25,20,20,10,10,10,10,15,20,15));
$pdf->Row(array('Employee Name','Date','Client Name','Department','Task','Start Time','End Time','Elapsed Time','Year','Period','Completed Remark','Status'));
$pdf->SetFont('Arial','',9);

  ?>

<br /><br /><br />

<table width="940">

<?php
//echo '<tr>'.'<th width="95">'."Employee Name".'</th>'.'<th width="55">'."Date".'</th>'.'<th width="150">'."Client Name".'</th>'.'<th width="90">'."Department".'</th>'.'<th width="100">'."Task".'</th>'.'<th width="7">'."Start Time ".'</th>'.'<th width="5">'."End Time".'</th>'.'<th>'."Elapsed Time".'</th>'.'<th>'."Year".'</th>'.'<th>'."Period".'</th>'.'<th>'."Completed Remark".'</th>'.'<th>'."Status".'</th>'.'</tr>';
?></table>

<div id="mydiv">
												<div style="overflow:auto" class="table">
		
		
		
										<table id="tblDisplay2" width="940">
<tbody>
<?php
	function get_time_ago($time_stamp, $time_stamp1)
  {
    $time_difference = $time_stamp1 - $time_stamp;
	
	
	
    if ($time_difference >= 60 * 60 * 24 * 365.242199)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	
        //return get_time_ago_string($time_stamp, 60 * 60 * 24 * 365.242199, 'year');
    }
    elseif ($time_difference >= 60 * 60 * 24 * 30.4368499)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24 * 30.4368499, 'month');
    }
    elseif ($time_difference >= 60 * 60 * 24 * 7)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24 * 7, 'week');
    }
    elseif ($time_difference >= 60 * 60 * 24)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24, 'day');
    }
    elseif ($time_difference >= 60 * 60)
    {
	 	$time_difference = $time_difference / 60;
		return $time_difference;
	

	  // return get_time_ago_string($time_stamp, 60, 'minute');
    }
    else
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60, 'minute');
    }
}		
								
$current_date = date('Y-m-d'); 
$total_minutes = 0;
$total_hours = 0;

if($_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Admin')
{
$sq1 = mysql_query("select * from daily_timesheet_entry where date='$date'");
while($row1 = mysql_fetch_assoc($sq1))
{

$sq_emp = mysql_query("select * from emp where emp_no='$row1[emp_id]'");
while($r_emp = mysql_fetch_assoc($sq_emp))
{
  $emp_name = $r_emp['emp_name'];
}



$sq2 = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$row1[timesheet_id]'");
while($row2 = mysql_fetch_assoc($sq2))
{

if($row2['end_time'] == '')
{
  $endtime = time();
}
else
{
  $endtime = $row2['end_time'];
}


$sq3 = mysql_query("select * from customer_master where cust_code='$row2[client_id]'");
while($row3 = mysql_fetch_assoc($sq3))
{
$sq4 = mysql_query("select * from dept where dept_no='$row2[dept_id]'");
while($row4 = mysql_fetch_assoc($sq4))
{
$sq5 = mysql_query("select * from tasks where task_id='$row2[task_id]'");
while($row5 = mysql_fetch_assoc($sq5))
{


$timediff = get_time_ago($row2['start_time'], $endtime);

if($timediff < 60)
{
 $total_minutes = $total_minutes + intval($timediff);
 $timediff = intval($timediff)." Minutes";
}
else
{
//$timediff = $timediff / 60;
//$timediff = intval($timediff)." Hours";
  $timediffhr = $timediff / 60;
  $timediff = intval($timediffhr)." Hrs"; 
  $timediffmin = intval($timediffhr);
  $t = $timediffhr - $timediffmin;
  $t = $t * 60;
  $t = intval($t);
  $total_hours = $total_hours + $timediff;
  if($t != 0)
  {
    $total_minutes = $total_minutes + $t;
    $timediff = $timediff." ".$t." Min";
  }
}

//$timediffseconds = $outtime - $row2['start_time'];

$start_time = date('h:i a', $row2['start_time']);
$end_time = date('h:i a', $endtime);
//'<a href="#bottom" onmouseover="" value='.$row1['timesheet_id']."@".$row2['timesheet_line_no'].' onclick="showUser(this)">'.'Details'.'</a>'
 //echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="105">'.$emp_name.'</td>'.'<td>'.$row1['date'].'</td>'.'<td width="160">'.$row3['cust_name'].'</td>'.'<td width="100">'.$row4['dept_name'].'</td>'.'<td width="110">'.$row5['task_name'].'</td>'.'<td style="text-align:right">'.$start_time.'</td>'.'<td style="text-align:right">'.$end_time.'</td>'.'<td>'.$timediff.'</td>'.'<td width="40">'.$row2['year'].'</td>'.'<td width="40">'.$row2['period'].'</td>'.'<td width="40">'.$row2['remark'].'</td>'.'<td>'.$row2['status'].'</td>'.'</tr>';


 $pdf->SetWidths(array(20,15,25,20,20,10,10,10,10,15,20,15));
$pdf->Row(array($emp_name,$row1['date'],$row3['cust_name'],$row4['dept_name'],$row5['task_name'],$start_time,$end_time,$timediff,$row2['year'],$row2['period'],$row2['remark'],$row2['status']));

 }

}
}
}
}
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else if($_SESSION['user_role'] == 'Employee')
{
  $sq1 = mysql_query("select * from daily_timesheet_entry where emp_id='$_SESSION[emp_number]' and  date='$date'");
while($row1 = mysql_fetch_assoc($sq1))
{

$sq_emp = mysql_query("select * from emp where emp_no='$row1[emp_id]'");
while($r_emp = mysql_fetch_assoc($sq_emp))
{
  $emp_name = $r_emp['emp_name'];
}



$sq2 = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$row1[timesheet_id]'");
while($row2 = mysql_fetch_assoc($sq2))
{

if($row2['end_time'] == '')
{
  $endtime = time();
}
else
{
  $endtime = $row2['end_time'];
}


$sq3 = mysql_query("select * from customer_master where cust_code='$row2[client_id]'");
while($row3 = mysql_fetch_assoc($sq3))
{
$sq4 = mysql_query("select * from dept where dept_no='$row2[dept_id]'");
while($row4 = mysql_fetch_assoc($sq4))
{
$sq5 = mysql_query("select * from tasks where task_id='$row2[task_id]'");
while($row5 = mysql_fetch_assoc($sq5))
{


$timediff = get_time_ago($row2['start_time'], $endtime);

if($timediff < 60)
{
 $total_minutes = $total_minutes + intval($timediff);
 $timediff = intval($timediff)." Minutes";
}
else
{
//$timediff = $timediff / 60;
//$timediff = intval($timediff)." Hours";
  $timediffhr = $timediff / 60;
  $timediff = intval($timediffhr)." Hrs"; 
  $timediffmin = intval($timediffhr);
  $t = $timediffhr - $timediffmin;
  $t = $t * 60;
  $t = intval($t);
  $total_hours = $total_hours + $timediff;
  if($t != 0)
  {
    $total_minutes = $total_minutes + $t;
    $timediff = $timediff." ".$t." Min";
  }
}

//$timediffseconds = $outtime - $row2['start_time'];

$start_time = date('h:i a', $row2['start_time']);
$end_time = date('h:i a', $endtime);
//'<a href="#bottom" onmouseover="" value='.$row1['timesheet_id']."@".$row2['timesheet_line_no'].' onclick="showUser(this)">'.'Details'.'</a>'
 //echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="105">'.$emp_name.'</td>'.'<td>'.$row1['date'].'</td>'.'<td width="160">'.$row3['cust_name'].'</td>'.'<td width="100">'.$row4['dept_name'].'</td>'.'<td width="110">'.$row5['task_name'].'</td>'.'<td style="text-align:right">'.$start_time.'</td>'.'<td style="text-align:right">'.$end_time.'</td>'.'<td>'.$timediff.'</td>'.'<td width="40">'.$row2['year'].'</td>'.'<td width="40">'.$row2['period'].'</td>'.'<td width="40">'.$row2['remark'].'</td>'.'<td>'.$row2['status'].'</td>'.'</tr>';


   $pdf->SetWidths(array(20,10,30,20,20,10,10,10,10,15,20,15));
$pdf->Row(array($emp_name,$row1['date'],$row3['cust_name'],$row4['dept_name'],$row5['task_name'],$start_time,$end_time,$timediff,$row2['year'],$row2['period'],$row2['remark'],$row2['status']));

 }

}
}
}
}

}
if($total_minutes > 60)
{
  $hr = $total_minutes/60;
  $total_hours = $total_hours + intval($hr);
  $total_minutes = $total_minutes - (intval($hr)*60);
}

$total_minutes = substr($total_minutes, 0, 2);

if(strlen($total_minutes) == 1)
{
  $total_minutes = '0'.$total_minutes;
}
?>
</tbody>
</table>
</div>	
</div>
<br /><br /><br />
<table border='0' id="tblDisplay" width="750" align="center">
<tbody>

</tbody>
</table>
<!--<div id="error1"></div> -->
<!--<script type="text/javascript" src="../js/ajax.js"></script> -->
<!--<script type="text/javascript" src="../js/jquery.js"></script>  -->

<div class="art-content-layout">
    <div class="art-content-layout-row">
    <div class="art-layout-cell layout-item-0" style="width: 100%;">
       
       
    </div>
    </div>
</div>
<div class="art-content-layout">
    <div class="art-content-layout-row">
    <div class="art-layout-cell layout-item-0" style="width: 50%;">
        
    </div>
    </div>
</div>

                </div>
                <div class="cleared"></div>
                </div>

		<div class="cleared"></div>
    </div>
</div>

                          <div class="cleared"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cleared"></div>
            <div class="art-footer">
                <div class="art-footer-body">
                    <a href="#" class="art-rss-tag-icon" title="RSS"></a>
                            <div class="art-footer-text">
                               

<p>Copyright © 2011-12. Dahotre & Dahotre</p>
                                                            </div>
                    <div class="cleared"></div>
                </div>
            </div>
    		<div class="cleared"></div>
        </div>
    </div>
    <div class="cleared"></div>
   <p class="art-page-footer">Copyright © 2011-12. All Rights Reserved. Designed & Maintained By<a href="http://www.adikul.com/" target="_blank"> Aaditya Software Solutions</a></p>
    <div class="cleared"></div>
</div>
</div>

</body>
</html>
<?php


ob_end_clean();
$pdf->Output();
?>