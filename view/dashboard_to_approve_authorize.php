<?php include("../model/Model.php");  ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">

var seconds = 5;
var divid = "timediv";
var url = "statusdashboard.php";
 
function refreshdiv(){

// The XMLHttpRequest object
var xmlHttp;
try{
xmlHttp=new XMLHttpRequest(); // Firefox, Opera 8.0+, Safari
}
catch (e){
try{
xmlHttp=new ActiveXObject("Msxml2.XMLHTTP"); // Internet Explorer
}
catch (e){
try{

xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
}
catch (e){

alert("Your browser does not support AJAX.");
return false;
}
}
}

 

// Timestamp for preventing IE caching the GET request

fetch_unix_timestamp = function()
{
return parseInt(new Date().getTime().toString().substring(0, 10))
}
var timestamp = fetch_unix_timestamp();
var nocacheurl = url+"?t="+timestamp;
// The code...
xmlHttp.onreadystatechange=function(){
if(xmlHttp.readyState==4){
document.getElementById(divid).innerHTML=xmlHttp.responseText;
setTimeout('refreshdiv()',seconds*1000);
}
}
xmlHttp.open("GET",nocacheurl,true);
xmlHttp.send(null);
}
// Start the refreshing process
var seconds;
window.onload = function startrefresh(){

setTimeout('refreshdiv()',seconds*1000);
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

div.table {
	float:left;
	position:relative;
	width:940px;
	height:300px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>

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

    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>DashBoard</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

    <!--<script type="text/javascript" src="../jquery.js"></script>
    <script type="text/javascript" src="../script.js"></script> -->
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:940px;
	height:300px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>


<!--<script type="text/javascript" src="../js/jquery.min.js"></script>
  <script type="text/javascript" src="../js/jquery.timepicker.js"></script>
   -->
  
 <!-- <script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" /> -->
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Dashboard</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

<!--  <script type="text/javascript" src="../jquery.js"></script>  -->
  <!--  <script type="text/javascript" src="../script.js"></script> -->
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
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


function deptdatestatusdashboard(id)
{
str1 = document.getElementById("cmb_status").value
str2 = document.getElementById("cmb_dept").value
str3 = document.getElementById("cmb_client").value
str4 = document.getElementById("txt_type_ct").value
str5 = document.getElementById("cmb_attended_by").value
var FromDt = document.getElementById("cmb_from_date").value;
var ToDt = document.getElementById("cmb_to_date").value;
var FromTime = document.getElementById("txt_fromtime").value;
var ToTime = document.getElementById("txt_totime").value;

if (Date.parse(FromDt.trim()) > Date.parse(ToDt.trim()))
{
	alert("Please check date range!\nFrom Date cannot be greater than To Date!")
	return false;
}
	
if (str1=="")
{
document.getElementById("txtHint").innerHTML="";
return;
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
var myTable = document.getElementById('tblDisplay');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
//xmlhttp.open("GET","statusdashboard.php?id1="+str1+"&id="+str+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5,true);

xmlhttp.open("GET","client_token_details_dashboard.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+FromDt+"&id6="+ToDt+"&id7="+str5+"&id8="+FromTime+"&id9="+ToTime,true);

xmlhttp.send();


}


</script>

<script type="text/javascript">
function showTokenDetails(anchor)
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
var myTable = document.getElementById('tblDisplay_details');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;

}
}
xmlhttp.open("GET","show_client_token_details.php?id="+str,true);
xmlhttp.send();
}

</script>



<link rel="stylesheet" href="../css_slide/style.css" type="text/css" media="screen" />
<link rel="stylesheet" href="../css_slide/slide.css" type="text/css" media="screen" />


<!--<script src="../js_slide/jquery-1.3.2.min.js" type="text/javascript"></script>
<script src="../js_slide/slide.js" type="text/javascript"></script>
 -->

</head>
<body>
<div id="toppanel">
	<div id="panel">
		<div class="content clearfix">
			<div class="left" wi>
				<center>
<table width="100%">
<tr>
<?php
$q1=mysql_query("select * from dept order by dept_no");
while ($r1=mysql_fetch_assoc($q1))
{
echo '<td valign="top"><table align="center">';
echo '<tr><th colspan="2">'.$r1['dept_name'].'</th></tr>';
//$q2=mysql_query("select * from login,emp where login.emp_no = emp.emp_no and dept_no='$r1[dept_no]' ORDER BY login.status");
$q2=mysql_query("SELECT * FROM login, emp WHERE login.emp_no = emp.emp_no AND emp.status!='disabled' AND dept_no =  '$r1[dept_no]' ORDER BY login_status");
while ($r2=mysql_fetch_assoc($q2))
{
echo '<tr><td>';
if ($r2['login_status']=='Active')
	echo '<img src="../images/greendot.jpg" width="8" height="8" />';
else
	echo '<img src="../images/reddot.jpg" width="8" height="8" />';	
echo "</td><td>".$r2['emp_name']."</td></tr>";
}
echo '</table></td>';
}
?>
</tr></table>

			</center>	
			</div>
			

							<div id="error_17" align="right"></div>
		</div>
</div> <!-- /login -->	

	<!-- The tab on top -->	
	<?php
if ($_SESSION['user_role']=='Admin' || $_SESSION['user_role']=='Manager')
{
?>
	<div class="tab">
		<ul class="login">
			<li class="left">&nbsp;</li>
			<li>Welcome <?php $sqemp = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
			                   $rowemp = mysql_fetch_assoc($sqemp);
							   echo $rowemp['emp_name'];
			  ?></li>
			<li class="sep">|</li>
			<li id="toggle">
				<a id="open" class="open" href="#">List of Users</a>
				<a id="close" style="display: none;" class="close" href="#">Close Panel</a>			</li>
			<li class="right">&nbsp;</li>
		</ul> 
	</div> <!-- top -->
<?php
}
?>
</div>
<br /><br /><br />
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
                                 <form name="frm_logout" id="frm_logout" method="post" action="../index.php">
								<table><tr><td width="950" valign="top">
                                <h1 class="art-logo-name"><a href="./index.html">Dahotre &amp; Dahotre</a></h1>
                                <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
												
						        </td>
							<td width="200" style="text-align:left" valign="bottom">
							<font face="Times New Roman, Times, serif" size="+1" color="#E87640">
							<?php
						  
						   echo $_SESSION['txt_login_name'];
						  ?></font> <input type="submit" name="btn_logout" id="btn_logout" value="Logout"  style="background-color:#FF9966"/><br /><?php if($_SESSION['user_role']!='Employee'){?><a href="change_password.php">Change Password</a><?php } ?>
						 </td></tr></table>
						 </form>
						 </div>
                
            </div>
            <div class="cleared reset-box"></div>
<div class="art-bar art-nav">
<div class="art-nav-outer">
</div>
</div>
<div class="cleared reset-box"></div>
<div class="art-layout-wrapper">
                <div class="art-content-layout">
                    <div class="art-content-layout-row">
                        <!--div class="art-layout-cell art-sidebar1">
<!--div class="art-box art-vmenublock">
    <!--div class="art-box-body art-vmenublock-body">
                <!--div class="art-bar art-vmenublockheader">
                    <!--h3 class="t">MENU</h3-->
                <!--/div-->
               <!--div class="art-box art-vmenublockcontent">
                    <!--<div class="art-box-body art-vmenublockcontent-body">
               
	 <!--?php
				 include('read_xml_roles.php');
				 $link = new roles_xml();
				 $link->displaylinks();
                 ?-->
                
                                		<div class="cleared"></div>
                    <!--/div--> 
                <!--/div-->
		<div class="cleared"></div>
    <!--/div-->
<!--/div-->

                          <div class="cleared"></div>
                        </div>
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">

 <div class="art-postmetadataheader">
							<table border="0" width="940">
										<tr>
										<td colspan="8"><h2 class="art-postheader">
							<center>Client Token Dashboard </center>											
                                        </h2></td></tr></table>
										
									
											
                                        
                                                                            </div>
                                <div class="art-postmetadataheader">
                                        <h2 class="art-postheader">
										
										<table border="0" width="940">
										
										<tr>
										<td height="8" width="15" bgcolor="#66FF99"></td><td><b>0 - 9 Minutes</b></td>
										<td height="8" width="15" bgcolor="#FFFF77"></td><td><b>10 - 29 Minutes</b></td>
										<td height="8" width="15" bgcolor="#FF9900" ></td><td><b>30 - 39 Minutes</b></td>
										<td height="8" width="15" bgcolor="#FF8888" ></td><td><b>Above 40 Minutes</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="createclient.php"><input type="button" name="btn_back" id="btn_back" value="Back" /></a></td>
										</tr>
									
										</table>	
										
									

											
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
								
							<br />
<table border="1" width="940"><tr>
<td>
<b><font color="#000000">Status: </font></b></td><td>
<select style="width:120px" name="cmb_status" id="cmb_status" onchange="deptdatestatusdashboard(this.id)">
<option value='All' selected="selected">--All--</option>
<option value='Complete'>Complete</option>
<option value='Pending'>Pending</option>
<option value='Workin Progress'>Workin Progress</option>
<option>Approved By HOD</option><option>Approved By Manager</option><option>Approved By GM</option><option>Authorized By Admin</option></select>
</td>
<td>
<b><font color="#000000">From Date</font> </b></td><td>
<select style="width:120px" name="cmb_from_date" id="cmb_from_date" onchange="deptdatestatusdashboard(this.id)">
<!--<option value='all' selected="selected">--All--</option> -->
<?php
$today_date = date('Y-m-d');
echo "<option value='$today_date' selected='selected'>$today_date</option>";

$sq= "select distinct date from client_info order by date desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
echo "<option value='$r[date]'>$r[date]</option>";
}

?>

</select>
</td>

<td><b><font color="#000000">To Date</font></b></td>
<td><select style="width:120px" name="cmb_to_date" id="cmb_to_date" onchange="deptdatestatusdashboard(this.id)">
<?php $today_date = date('Y-m-d');

echo "<option value='$today_date' selected='selected'>$today_date</option>";
$sq= "select distinct date from client_info order by date desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
if($r['date'] != $today_date)
{
echo "<option value='$r[date]'>$r[date]</option>";
}
}

?>

</select>
</td>

</font>
</tr>

<font color="#000000"><tr>
<td><b><font color="#000000">
Department </font></b></td>
<td><select style="width:120px" name="cmb_dept" id="cmb_dept" onchange="deptdatestatusdashboard(this.id)">
<option value='All' selected="selected">--All--</option> 
<?php
$sq= "select * from dept";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
echo "<option value='$r[dept_no]'>$r[dept_name]</option>";
}

?>
</select>
</td>

<?php
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<td><b><font color="#000000">From Time</font></b></td>
<td><input type="text" name="txt_fromtime" id="txt_fromtime" size="30" onchange="deptdatestatusdashboard(this.id)"/>
        <script>
		  $(function() {
			$('#txt_fromtime').timepicker();
		  });
		</script></td>
		<td><b><font color="#000000">To Time</font></b></td>
<td><input type="text" name="txt_totime" id="txt_totime" size="30" onchange="deptdatestatusdashboard(this.id)"/>
        <script>
		  $(function() {
			$('#txt_totime').timepicker();
		  });
		</script></td>
		</tr>
<tr>

<td><b><font color="#000000">Client</font></b></td>
<td><select name="cmb_client" id="cmb_client" style="width:200px" onchange="deptdatestatusdashboard(this.id)">
<option value="All" selected="selected">All</option>
<?php
$sq1 = mysql_query("select * from customer_master order by cust_name");
while($ro1 = mysql_fetch_assoc($sq1))
{
  echo "<option value='$ro1[cust_name]'>$ro1[cust_name] - $ro1[cust_code]</option>";
}
?>
</select>
</td>

<td><b><font color="#000000">Type of Client </font></b></td><td>
<?php
$tokentype_array = array("By Incoming Email","By Outgoing Email","By Incoming Phone","By Outgoing Phone","Outside Visit","Client Visit");

$len = sizeof($tokentype_array);
?>
<select name="txt_type_ct" id="txt_type_ct" onchange="deptdatestatusdashboard(this.id)">
<option value="All" selected="selected">All</option>
<?php

for($i=0;$i<$len;$i++)
{
    if($tokentype_array[$i] != $row['client_type'])
	{
	  echo "<option value='$tokentype_array[$i]'>$tokentype_array[$i]</option>";
    }
}
?>

</select></td>


<td><b><font color="#000000">Attended By</font></b></td>
<td>
<select name="cmb_attended_by" id="cmb_attended_by" onchange="deptdatestatusdashboard(this.id)">
<option selected="selected">All</option>
<?php
$sq4= "select distinct attended_by,emp_no,emp_name from emp, client_info where client_info.attended_by=emp.emp_no and emp.status!='disabled' order by emp_name";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[emp_no]'>$rw3[emp_name]</option>";
}

?>

</select></td>

</tr>

</font>
</table>
</table>

<br />
<font color="#000000"><table width="940"><!--<tr><td colspan="12"><b><center>Dashboard</center></b></td></tr> -->
										<?php
									echo '<tr>'.'<th width="50">'.'</th>'.'<th width="40">'."Token No".'<th width="134">'."Client Name".'</th>'.'<th width="65">'."Visitors Name".'</th>'.'<th width="75">'."Date".'</th>'.'<th width="40">'."Company Name".'</th>'.'<th width="40">'."Visit Purpose".'</th>'.'<th width="85">'."Assigned To".'</th>'.'<th width="">'."In Time/ Out Time".'</th>'.'<th width="">'."Elapsed Time".'</th>'.'<th width="">'."Status".'</th>'.'<th width="">'."Client Type".'</th>'.'<th>'."Office Remarks".'</th>'.'<th width="">'."Visitor Remarks".'</th>'.'</tr>';	
	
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

$_SESSION['statusval'] = 'all';
$_SESSION['deptval'] = 'all';
$_SESSION['fromdateval'] = date('Y-m-d');
$_SESSION['todateval'] = date('Y-m-d');
$_SESSION['file'] = '';
$_SESSION['client'] = 'all';
$_SESSION['client_type'] = 'all';
									
?>

</table></font>

</div>	
<div style="overflow:auto"  class="table">
<font color="#000000">
<table border='0' id="tblDisplay" width="940" align="left">
<tbody>
<?php
$total=0;
$assigned_to = '';	
$today_date = date('Y-m-d');										
$sq = mysql_query("select * from client_info where date='$today_date' order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{
	
	$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
	while($r = mysql_fetch_assoc($sq10))
	{
	  $assigned_to = $r['emp_name'];
	}
	 $outtime = $row['out_time'];
		
    /*if($row['out_time'] == '')
	{
		  $outtime = strtotime('now');
	}*/
	   if($row['status'] != 'Complete' && $row['client_type'] != 'Outside Visit')
		{
		   $outtime = strtotime('now');
		}
		else if($row['client_type'] == 'Outside Visit' && $row['out_time'] == '')
		{
		   $outtime = strtotime('now');
		}
		 date_default_timezone_set('Asia/Calcutta');

	    if($row['client_type'] != 'Outside Visit')
		{
   			date_default_timezone_set('Asia/Calcutta');
			$intime = date('h:i a', $row['in_time']);
			$outtim = date('h:i a', $outtime);
		}
		else if($row['client_type'] == 'Outside Visit' && $row['out_time'] == '')
		{
                        // date_default_timezone_set('Europe/Dublin');
				date_default_timezone_set('Asia/Calcutta');
		         $intime = date('h:i a', $row['in_time']);
			
			
			 //$row['in_time'] = $row['in_time'] - 19800;	
				         
			 $outtim = date('h:i a', $outtime);
			// $outtime = $outtime - 19080;
		}
		else if($row['client_type'] == 'Outside Visit' && $row['out_time'] != '')
		{
		     date_default_timezone_set('Asia/Calcutta');
		     $intime = date('h:i a', $row['in_time']);
		     $outtim = date('h:i a', $outtime);
		}
		
		
	//19080
//1081800
$timediff = get_time_ago($row['in_time'], $outtime);

if($timediff < 60)
{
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
  if($t != 0)
  {
    $timediff = $timediff." ".$t." Min";
  }
}

	    $timediffseconds = $outtime - $row['in_time'];
		
		if($timediffseconds >= 600 && $timediffseconds < 1800)
		{	$bgcolor='#FF7777';	}
		else if($timediffseconds >= 1800 && $timediffseconds < 2400)
		{	$bgcolor='#FF9900';	}
		else if($timediffseconds < 600)
		{	$bgcolor='#66FF99';	}
		else if($timediffseconds >= 2400)
		{	$bgcolor='#FF8888';	}
//@@@
 echo '<tr bgcolor="#FFFF77" onclick="toggle(this)">'.'<td width="">'.'<a href="#bottom" value="'.$row['token_no'].'" onclick="showTokenDetails(this)">'.'Details'.'</a>'.'</td>';
 echo '<td width="40">'.$row['token_no'].'<td width="145">'.$row['client_name'].'</td>'.'<td width="75">'.$row['visitors_name'].'</td>'.'<td width="85">'.$row['date'].'</td>'.'<td width="70">'.$row['company'].'</td>'.'<td width="62">'.$row['client_replay'].'</td>'.'<td width="95">'.$assigned_to.'</td>'.'<td width="60">'.$intime."/".$outtim.'</td>'.'<td width="">'.$timediff.'</td>'.'<td width="" style="text-align:center">'.$row['status'].'</td>'.'<td width="" style="text-align:center">'.$row['client_type'].'</td>'.'<td width="80" style="text-align:center">'.$row['office_remark'].'</td>'.'<td width="80" style="text-align:center">'.$row['visitor_remark'].'</td>'.'</tr>'.'</font>';
		$total++;
		$assigned_to = '';
		$outtime = '';
}
echo '<tr><td colspan="14"><b>Total No. Of Records : '.$total.'</b></td></tr>';
?>
</tbody>
</table>
</font>

</div>

<br /><br /><br />
<font color="#000000">
<table border='0' id="tblDisplay_details" width="940" align="left">
<tbody>

</tbody>
</table>
</font>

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
	<a name="bottom"></a>
    <p class="art-page-footer">Copyright © 2011-12. All Rights Reserved. Designed & Maintained By<a href="http://www.adikul.com/" target="_blank"> Aaditya Software Solutions</a></p>
    <div class="cleared"></div>
</div>
</div>
<script type="text/javascript" src="../js/ajax.js"></script>
<!--<script type="text/javascript" src="../js/jquery-1.4.js"></script> -->
<!--<script type="text/javascript" src="../jquery.js"></script> -->
</body>
</html>

