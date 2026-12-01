<?php include('model/Model.php'); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Dashboard</title>
<script type="text/javascript">

var seconds = 5;
var divid = "timediv";
var url = "view/statusdashboard.php";
 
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
<script type="text/javascript" src="stmenu.js"></script>

    <link rel="stylesheet" href="style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

    <script type="text/javascript" src="jquery.js"></script>
    <script type="text/javascript" src="script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
   <style type="text/css">

div.table {
	float:left;
	position:relative;
	width:800px;
	height:300px;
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
xmlhttp.open("GET","Showdashboard.php?id="+str,true);
xmlhttp.send();
}

function sostatusdashboard(str)
{

if (str=="")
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
var myTable = document.getElementById('tblDisplay2');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","view/statusdashboard.php?id="+str,true);
xmlhttp.send();
}


</script>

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
                                                 <h1 class="art-logo-name"><a href="./index.html">Dahotre &amp; Dahotre</a></h1>
                                                                         <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
                                                </div>
                
            </div>
            <div class="cleared reset-box"></div>
<div class="art-bar art-nav">
<div class="art-nav-outer">
	<ul class="art-hmenu"><script type="text/javascript" src="main_menu.js"></script>
		<!--<li>
			<a href="view/dashboard.php" class="active">Client Token</a>
			<ul>
				<li>
                    <a href="view/createclient.php">Create Client Token</a>

                </li>
				<li>
                    <a href="view/updateclient_no.php">Update Client Token</a>

                </li>
				
			</ul>
		</li>	
		<li>
			<a href="#">Customer</a>
			<ul>
			<li>
			<a href="view/addcustomer.php">Add Customer</a>
			</li>
			<li>
			<a href="view/updatecustomer.php">Update Customer</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">New Work Register</a>
			<ul>
			<li>
			<a href="view/new_work_reg.php">Create New Work Register</a>
			</li>
			<li>
			<a href="view/update_new_work_reg.php">Update New Work Register</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Complete Work Register</a>
			<ul>
			<li>
			<a href="view/complete_work_reg.php">Create Complete Work Register</a>
			</li>
			<li>
			<a href="view/update_complete_work_reg.php">Update Complete Work Register</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Department</a>
			<ul>
			<li>
			<a href="view/add_dept.php">Add Department</a>
			</li>
			<li>
			<a href="view/update_dept_no.php">Update Department</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Employee</a>
			<ul>
			<li>
			<a href="view/add_emp.php">Add Employee</a>
			</li>
			<li>
			<a href="view/update_emp_no.php">Update Employee</a>
			</li>
			</ul>
		</li> -->
	</ul>
</div>
</div>
<div class="cleared reset-box"></div>
<div class="art-layout-wrapper">
                <div class="art-content-layout">
                    <div class="art-content-layout-row">
                        <div class="art-layout-cell art-sidebar1">
<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
                <ul class="art-vmenu">
	<li>
			<a href="view/dashboard.php" class="active">Client Token</a>
			<ul>
				<li>
                    <a href="view/createclient.php">Create Client Token</a>

                </li>
				<li>
                    <a href="view/updateclient_no.php">Update Client Token</a>

                </li>
				
			</ul>
		</li>	
		<li>
			<a href="#">Customer</a>
			<ul>
			<li>
			<a href="view/addcustomer.php">Add Customer</a>
			</li>
			<li>
			<a href="view/updatecustomer.php">Update Customer</a>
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
			<a href="#">Update Gruop</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">New Work Register</a>
			<ul>
			<li>
			<a href="view/new_work_reg.php">Create New Work Register</a>
			</li>
			<li>
			<a href="view/update_new_work_reg.php">Update New Work Register</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Complete Work Register</a>
			<ul>
			<li>
			<a href="view/complete_work_reg.php">Create Complete Work Register</a>
			</li>
			<li>
			<a href="view/update_complete_work_reg.php">Update Complete Work Register</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Department</a>
			<ul>
			<li>
			<a href="view/add_dept.php">Add Department</a>
			</li>
			<li>
			<a href="view/update_dept_no.php">Update Department</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Employee</a>
			<ul>
			<li>
			<a href="view/add_emp.php">Add Employee</a>
			</li>
			<li>
			<a href="view/update_emp_no.php">Update Employee</a>
			</li>
			</ul>
		</li> 
		<li>
			<a href="#">Register</a>
			<ul>
			<li>
			<a href="view/service_tax_reg.php">Service Tax Registration</a>
			</li>
			<li>
			<a href="#">Update Service Tax Registration</a>
			</li>
			</ul>
		</li> 
</ul>
                
                                		<div class="cleared"></div>
                    </div>
                </div>
		<div class="cleared"></div>
    </div>
</div>

                          <div class="cleared"></div>
                        </div>
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
                                <div class="art-postmetadataheader">
                                        <h2 class="art-postheader">Welcome
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								<td>
<b>Status: </b>
<select style="width:120px" name="cmb_status" id="cmb_status" onchange="sostatusdashboard(this.value)">

<option value='all' selected="selected">--All--</option>
<option value='Complete'>Complete</option>
<option value='Pending'>Pending</option>
<option value='Workin Progress'>Workin Progress</option>
<!--<option value='Cancelled'>Cancelled</option> -->
</select>

</td>

</tr>
												<table width="750"><tr><td colspan="8"><b><center>Dashboard</center></b></td></tr>
										<?php
										
echo '<tr>'.'<th width="230">'."Client Name.".'</th>'.'<th width="280">'."Company Name".'</th>'.'<th width="150">'."Visit Purpose".'</th>'.'<th width=100">'."In Time/Out Time".'</th>'.'<th width=100">'."Elapsed Time".'</th>'.'<th width="100">'."Status".'</th>'.'</tr>';	
	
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
$_SESSION['file'] = '';
?>

</table>
												<div style="overflow:auto" id="timediv" class="table">
										

<table id="tblDisplay2" width="750">
											<?php
											
$sq = mysql_query("select * from client_info");
while($row = mysql_fetch_assoc($sq))
{
$outtime = $row['out_time'];
		
        if($row['out_time'] == '')
		{
		   $outtime = strtotime('now');
		}
		
		$timediff = get_time_ago($row['in_time'], $outtime);	
	
	date_default_timezone_set('Asia/Calcutta');
$intime = date('h:i a', $row['in_time']);
$outtim = date('h:i a', $outtime);



if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
}
else
{
$timediff = $timediff / 60;
$timediff = intval($timediff)." Hours";
}

		if($timediff >= 30 && $timediff < 60)	
		{	
 echo '<tr bgcolor="#DE646A" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';
        }
		//else if($timediff >= 60)
		else if($timediff >= 1 && $timediff<2)
		{
 echo '<tr bgcolor="#f7fa1c" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';
		}
		//else if($timediff < 30)
		else if($timediff <= 1)
		{
 echo '<tr bgcolor="#6afb5e" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';
		}
		else if($timediff >= 2)
		{
 echo '<tr bgcolor="#fb3b3b" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';
		}
		
		else
		{
 echo '<tr bgcolor="#A5D1AD" onclick="toggle(this)">'.'<td width="200">'.$row['visitor_name'].'</td>'.'<td width="250">'.$row['company'].'</td>'.'<td width="150">'.$row['client_replay'].'</td>'.'<td width="100">'.$intime."/".$outtim.'</td>'.'<td width="100">'.$timediff.'</td>'.'<td width="100" style="text-align:center">'.$row['status'].'</td>'.'</tr>';

		}}







?>
</table>
</div>	
<br /><br /><br />
<table border='0' id="tblDisplay" width="780">
<tbody>
</tbody>
</table>




<div class="art-content-layout">
    <div class="art-content-layout-row">
    <div class="art-layout-cell layout-item-0" style="width: 100%;">
      
    </div>
    </div>
</div>
<div class="art-content-layout">
    <div class="art-content-layout-row">
    <div class="art-layout-cell layout-item-0" style="width: 50%;">
       
    </div><div class="art-layout-cell layout-item-0" style="width: 50%;">
        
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
                                

<p>Copyright © 2011-12. Dahotre & Dahotre</p>                                                            </div>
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
