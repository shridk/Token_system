<?php include("../model/Model.php");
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
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head><style type="text/css">

div.table {
	float:left;
	position:relative;
	width:770px;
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
function deptstatusdashboard(str1)
{
str = document.getElementById("cmb_status").value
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
xmlhttp.open("GET","statusdashboard.php?id1="+str1+"&id="+str,true);
xmlhttp.send();
}


function deptdatestatusdashboard()
{
alert();
str = document.getElementById("cmb_status").value
str1 = document.getElementById("cmb_dept").value
str2 = document.getElementById("cmb_from_date").value
str3 = document.getElementById("cmb_to_date").value


var FromDt = document.getElementById("cmb_from_date").value;
var ToDt = document.getElementById("cmb_to_date").value;

if (Date.parse(FromDt.trim()) > Date.parse(ToDt.trim()))
{
	alert("Please check date range!\nFrom Date cannot be greater than To Date!")
	return false;
}
	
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
xmlhttp.open("GET","courierstatusdashboard.php?id1="+str1+"&id="+str+"&id2="+str2+"&id3="+str3,true);
xmlhttp.send();
}


</script>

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
xmlhttp.open("GET","courier_inward_dashboard_details.php?id="+str,true);
xmlhttp.send();
}

function show_courier_dashboard(id)
{
str1 = document.getElementById("cmb_cust_code").value;
str2 = document.getElementById("cmb_status").value;
str3 = document.getElementById("cmb_assigned_to").value;
str4 = document.getElementById("cmb_recieved_by").value;

var str5 = document.getElementById("cmb_dept").value;
var str6 = document.getElementById("cmb_courier_company").value;
var from_date = document.getElementById("cmb_from_date").value;
var to_date = document.getElementById("cmb_to_date").value;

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

xmlhttp.open("GET","show_courier_inward_dashboard.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+from_date+"&id8="+to_date,true);

xmlhttp.send();

}

</script>



<script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" />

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
	
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Courier Dashboard</title>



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
                                                <?php include('generic_logout.php'); ?>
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
                        <div class="art-layout-cell art-sidebar1">
<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
               <?php
				 include('read_xml_roles.php');
				 $link = new roles_xml();
				 $link->displaylinks();
                 ?>
                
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
                                        <h2 class="art-postheader"><center>Courier Inward Dashboard</center>
										<!--<table border="0" width="750"><tr>
										<td height="8" width="15" bgcolor="#AFFF8A"></td><td><b>Created</b></td>
										<td height="8" width="15" bgcolor="#6afb5e"></td><td><b>Dispatched</b></td>
										
										<td height="8" width="15"  bgcolor="#FF8282" ></td><td><b>Not Dispatched</b></td>
										<td height="8" width="15"  bgcolor="#fff" ></td><td><b>Other</b></td>
										</tr>
									
										</table> -->
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
 <table width="750"><tr>
<td><b>Client: </b></td>
<td>
<select style="width:120px" name="cmb_cust_code" id="cmb_cust_code" onchange="show_courier_dashboard(this.value)">
<option value='All' selected="selected">--All--</option>

<?php
$sq4= "select * from customer_master where status<>'Inactive' order by cust_name";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[cust_code]'>$rw3[cust_name]</option>";
}

?>
</select>

</td>
<td>
<b>Status: </b></td><td>
<select style="width:120px" name="cmb_status" id="cmb_status" onchange="show_courier_dashboard(this.value)">

<option value='All' selected="selected">--All--</option>
<option value='Created'>Created</option>
<option value='Recieved'>Recieved</option>
<option value='Acknowledged'>Acknowledged</option>
<option value='Approve'>Approve</option>
<option value='Authorize'>Authorize</option>

</select>

</select>

</td> 
</tr>
<tr>




<td><b>Assigned To: </td><td><select name="cmb_assigned_to" id="cmb_assigned_to" style="width:130px" onchange="show_courier_dashboard(this.value)">
<option value='All' selected="selected">--All--</option>

<?php
$qry=mysql_query("select emp_no,emp_name from emp where status!='disabled' order by emp_name");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
?>
</select></td>



<td><b>Recieved By: </b></td><td>
<select style="width:120px" name="cmb_recieved_by" id="cmb_recieved_by" onchange="show_courier_dashboard(this.value)">
<option value='All' selected="selected">--All--</option> 
<?php
$qry=mysql_query("select emp_no,emp_name from emp where status!='disabled' order by emp_name");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
?>

</select>
</td>

</tr>


<tr>
<td><b>From Creation Date</b></td><td>
<select style="width:120px" name="cmb_from_date" id="cmb_from_date" onchange="show_courier_dashboard(this.value)">
<option value='all'>--All--</option>
<?php
$today_date = date('Y-m-d');
echo "<option value='$today_date' selected='selected'>".date('d-m-Y')."</option>";

$sq= "select distinct(recieved_date) from courier_inword order by recieved_date desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
echo "<option value='$r[recieved_date]'>".dateconvert($r['recieved_date'])."</option>";
}

?>
</select>
</td><td>
<b>To Creation Date</b></td><td>
<select style="width:120px" name="cmb_to_date" id="cmb_to_date" onchange="show_courier_dashboard(this.value)">
<option  value='all'>All</option>
<?php $today_date = date('Y-m-d');

echo "<option value='$today_date' selected='selected'>".date('d-m-Y')."</option>";
$sq= "select distinct(recieved_date) from courier_inword order by recieved_date desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
if($r['recieved_date'] != $today_date)
{
echo "<option value='$r[recieved_date]'>".dateconvert($r['recieved_date'])."</option>";
}
}

?>

</select>
</td></tr>
</table>
<table width="750">
<tr><td colspan="9"><b><center>Courier Record</center></b></td></tr>
<?php
echo '<tr>'.'<th width="40">'."".'</th>'.'<th width="50">'."Courier Code.".'</th>'.'<th width="50">'."Assigned To.".'</th>'.'<th width="190">'."Customer Name".'</th>'.'<th width="70">'."Courier Company".'</th>'.'<th width="70">'."Recieved By".'</th>'.'<th width="80">'."Date".'</th>'.'<th width="80">'."Status".'</th>'.'</tr>';
?></table>
												<div style="overflow:auto" class="table">
		
		
		
										<table id="tblDisplay2" width="750">
<tbody>
<?php

					

$diff =0;
$sq = mysql_query("select * from courier_inword order by in_time desc");
while($row = mysql_fetch_assoc($sq))
{

$date1 = $row['recieved_date'];



$sq1 = mysql_query("select * from customer_master where cust_code='$row[cust_code]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from  courier_company_master where courier_company_code='$row[courier_company_code]'");
while($row2 = mysql_fetch_assoc($sq2))
{

$sq3 = mysql_query("select * from emp where emp_no='$row[recieved_by]'");
$ro3 = mysql_fetch_assoc($sq3);	
$recieved_by = $ro3['emp_name'];
$sq3 = mysql_query("select * from emp where emp_no='$row[assigned_to]'");
$ro3 = mysql_fetch_assoc($sq3);	
$assigned_to = $ro3['emp_name'];

echo '<tr  onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['courier_code'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['courier_code'].'</td>'.'<td width="60">'.$assigned_to.'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.$row2['courier_company_name'].'</td>'.'<td width="80" style="text-align:right">'.$recieved_by.'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['recieved_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['status'].'</td>'.'</tr>';

}
}
}
?>
</tbody>
</table>
</div>	
<br /><br /><br />
<table border='0' id="tblDisplay" width="700" align="center">
<tbody>
</tbody>

</table>
<a name="bottom"></a>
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
