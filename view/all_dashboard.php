<?php include("../model/Model.php"); 
function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";

return $regis_date;

}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<style type="text/css">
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
function showUser_inward(anchor)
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
var myTable = document.getElementById('tblDisplay_inward');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;

}
}
xmlhttp.open("GET","inward_dashboard1.php?id="+str,true);
xmlhttp.send();
}



function showcustdashboard(str)
{
/*if(str!='all')
{
 document.getElementById("cmb_cust_code").value="all"; 
}*/
var myTable = document.getElementById("tblDisplay_inward");
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML="";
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
var myTable = document.getElementById('tblDisplay2');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","showcustdashboard.php?id="+str,true);
xmlhttp.send();
}

</script>





<style type="text/css">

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
var myTable = document.getElementById('tblDisplay_outward');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;

}
}
xmlhttp.open("GET","outward_dashboard1.php?id="+str,true);
xmlhttp.send();
}



function showcustdashboard_outward(str)
{
/*if(str!='all')
{
 document.getElementById("cmb_cust_code").value="all"; 
}*/
var myTable = document.getElementById("tblDisplay_outward");
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML="";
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
var myTable = document.getElementById('tblDisplay3');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","showcustoutwarddashboard.php?id="+str,true);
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
    <title>Report</title>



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

<link rel="stylesheet" href="../tabs.css" type="text/css" media="screen, projection"/>

	<script type="text/javascript" src="../tab_js/jquery-1.3.2.min.js"></script>
	<script type="text/javascript" src="../tab_js/jquery-ui-1.7.custom.min.js"></script>
    <script type="text/javascript">
		$(function() {

			var $tabs = $('#tabs').tabs();
	
			$(".ui-tabs-panel").each(function(i){
	
			  var totalSize = $(".ui-tabs-panel").size() - 1;
	
			  if (i != totalSize) {
			      next = i + 2;
		   		  $(this).append("<a href='#' class='next-tab mover' rel='" + next + "'>Next  &#187;</a>");
			  }
	  
			  if (i != 0) {
			      prev = i;
		   		  $(this).append("<a href='#' class='prev-tab mover' rel='" + prev + "'>&#171; Prev </a>");
			  }
   		
			});
	
			$('.next-tab, .prev-tab').click(function() { 
		           $tabs.tabs('select', $(this).attr("rel"));
		           return false;
		       });
       

		});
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
                                                <?php include('generic_logout.php'); ?>
                                                </div>
                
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
                                        <h2 class="art-postheader"><center>Dashboard</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
<div id="container">
		<div id="content" style="padding-top:-1px;">
	<div id="page-wrap">
		
		<div id="tabs">
		
    		<ul>
        		<li><a href="#fragment-1">File Stock DashBoard</a></li>
        		<li><a href="#fragment-2">Inward Dashboard</a></li>
        		<li><a href="#fragment-3">Outward Dashboard</a></li>
        		<!--<li><a href="#fragment-4">Experience</a></li>
        		<li><a href="#fragment-5">Family Info</a></li>  -->
        	  
        		
    	   </ul>
	
        	<div id="fragment-1" class="ui-tabs-panel">
                                       <table><tr>
<td style=" display:none;"><b>Client:</b></td>
<td colspan="5" style=" display:none;">
<select style="width:120px" name="cmb_cust_code" id="cmb_cust_code" onchange="showcustdashboard(this.value)">
<option value='all'>--All--</option>

<?php
$sq4= "select * from customer_master;";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[cust_code]'>$rw3[cust_code]-$rw3[cust_name]</option>";
}

?>
</select>

</td>
<!--<td>
<b>PO Status: </b>
<select style="width:120px" name="cmb_status" id="cmb_status" onchange="postatusdashboard(this.value)">

<option value='all' selected="selected">--All--</option>
<option value='Open'>Open</option>
<option value='Closed'>Closed</option>
<option value='Pending'>Pending</option>
<!--<option value='Cancelled'>Cancelled</option> -->
</select>

</td> 

</tr>
</table>
<table width="700">
<tr><td colspan="9"><b><center>File Stock Dashboard</center></b></td></tr>
<?php
echo '<tr>'.'<th width="200">'."File Name.".'</th>'.'<th width="75">'."File Qty".'</th>'.'<th width="75">'."Last Receipt Date".'</th>'.'<th width="80">'."Last Issue Date".'</th>'.'<th width="90">'."C/B/No".'</th>'.'<th width="90">'."C/B/No".'</th>'.'</tr>';
?></table>
												<div style="overflow:auto" class="table">
		
		
		
										<table id="tblDisplay2" width="700">
<tbody>
											<?php
											



$sq = mysql_query("select * from ward_stock where cust_code='$_POST[txt_client_name]'");
while($row = mysql_fetch_assoc($sq))
{
if($row['file_qty'] < 0)
{
echo '<tr bgcolor="#FE847F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.dateconvert($row['last_receipt_date']).'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['last_issue_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
}

else

echo '<tr bgcolor="#52F07F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.dateconvert($row['last_receipt_date']).'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['last_issue_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
}


?>
</tbody>
</table>

</div>	

<br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><Br />
<br /><br /><br /><br />

</div>



<div id="fragment-2" class="ui-tabs-panel ui-tabs-hide">
                                      <table><tr>
<td style=" display:none;"><b>Client:</b></td>
<td colspan="5" style=" display:none;">
<select style="width:120px" name="cmb_cust_code" id="cmb_cust_code" onchange="showcustdashboard(this.value)">
<option value='all' selected="selected">--All--</option>

<?php
$sq4= "select * from customer_master;";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[cust_code]'>$rw3[cust_code]-$rw3[cust_name]</option>";
}

?>
</select>

</td>
<!--<td>
<b>PO Status: </b>
<select style="width:120px" name="cmb_status" id="cmb_status" onchange="postatusdashboard(this.value)">

<option value='all' selected="selected">--All--</option>
<option value='Open'>Open</option>
<option value='Closed'>Closed</option>
<option value='Pending'>Pending</option>
<!--<option value='Cancelled'>Cancelled</option> -->
</select>

</td> 

</tr>
</table>
<table width="700">
<tr><td colspan="9"><b><center>Inward Record</center></b></td></tr>
<?php
echo '<tr>'.'<th width="50">'."".'</th>'.'<th width="50">'."Inward No.".'</th>'.'<th width="50">'."Token No.".'</th>'.'<th width="190">'."Client Name".'</th>'.'<th width="70">'."Date".'</th>'.'<th width="80">'."Receiver".'</th>'.'<th width="90">'."C/B/No".'</th>'.'<th width="90">'."C/B/No".'</th>'.'<th width="90">'."Status".'</th>'.'</tr>';
?></table>
												<div style="overflow:auto" class="table">
		
		
		
										<table id="tblDisplay2" width="700">
<tbody>
											<?php
											


$sq = mysql_query("select * from inward_record where cust_code='$_POST[txt_client_name]'");
while($row = mysql_fetch_assoc($sq))
{
$sq1 = mysql_query("select * from customer_master where cust_code='$row[cust_code]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from emp where emp_no='$row[reciver]'");
while($row2 = mysql_fetch_assoc($sq2))
{
if($row['status'] == '')
{
  $row['status'] = "Prapared";
}
 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="60">'.'<a href="#bottom" value='.$row['inward_no'].' onclick="showUser_inward(this)" onmouseover="">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['inward_no'].'</td>'.'<td width="60">'.$row['token_no'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['date']).'</td>'.'<td width="80" style="text-align:right">'.$row2['emp_name'].'</td>'.'<td width="90">'.$row['c_b_no'].'</td>'.'<td width="90">'.$row['cupboard_location'].'</td>'.'<td width="90">'.$row['status'].'</td>'.'</tr>';
}
}
}


?>
</tbody>
</table>
</div>	
<br /><br /><br />
<table border='0' id="tblDisplay_inward" align="center" width="700">
<tbody>
</tbody>
</table>
<a name="bottom"></a>
<br /><br />
</div>


<div id="fragment-3" class="ui-tabs-panel ui-tabs-hide">
                                  <table><tr>
<td style=" display:none;"><b>Client:</b></td>
<td colspan="5" style=" display:none;">
<select style="width:120px" name="cmb_cust_code" id="cmb_cust_code" onchange="showcustdashboard_outward(this.value)">
<option value='all' selected="selected">--All--</option>

<?php
$sq4= "select * from customer_master;";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[cust_code]'>$rw3[cust_code]-$rw3[cust_name]</option>";
}

?>
</select>

</td>
<!--<td>
<b>PO Status: </b>
<select style="width:120px" name="cmb_status" id="cmb_status" onchange="postatusdashboard(this.value)">

<option value='all' selected="selected">--All--</option>
<option value='Open'>Open</option>
<option value='Closed'>Closed</option>
<option value='Pending'>Pending</option>
<!--<option value='Cancelled'>Cancelled</option> -->
</select>

</td> 

</tr>
</table>
<table width="700">
<tr><td colspan="9"><b><center>Outward Record</center></b></td></tr>
<?php
echo '<tr>'.'<th width="50">'."".'</th>'.'<th width="50">'."Outward No.".'</th>'.'<th width="190">'."Client Name".'</th>'.'<th width="70">'."Date".'</th>'.'<th width="80">'."Giver".'</th>'.'<th width="90">'."C/B/No".'</th>'.'<th width="90">'."C/B/No".'</th>'.'<th width="90">'."Status".'</th>'.'</tr>';
?></table>
												<div style="overflow:auto" class="table">
		
		
		
										<table id="tblDisplay3" width="700">
<tbody>
											<?php
											


$sq = mysql_query("select * from outward_record where cust_code='$_POST[txt_client_name]'");
while($row = mysql_fetch_assoc($sq))
{
$sq1 = mysql_query("select * from customer_master where cust_code='$row[cust_code]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from emp where emp_no='$row[giver]'");
while($row2 = mysql_fetch_assoc($sq2))
{
if($row['status'] == '')
{
  $row['status'] = "Prapared";
}
if($row['discrepancy'] == 'Yes')
{
 echo '<tr bgcolor="#FE847F" onclick="toggle(this)">'.'<td width="50">'.'<a href="#bottom" value='.$row['outward_no'].' onclick="showUser(this)" onmouseover="">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['outward_no'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="70" style="text-align:right">'.dateconvert($row['date']).'</td>'.'<td width="80" style="text-align:right">'.$row2['emp_name'].'</td>'.'<td width="90">'.$row['c_b_no'].'</td>'.'<td width="90">'.$row['cupboard_location'].'</td>'.'<td width="90">'.$row['status'].'</td>'.'</tr>';

}
else
{
 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="50">'.'<a  href="#" value='.$row['outward_no'].' onclick="showUser(this)" onmouseover="">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['outward_no'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="70" style="text-align:right">'.dateconvert($row['date']).'</td>'.'<td width="80" style="text-align:right">'.$row2['emp_name'].'</td>'.'<td width="90">'.$row['c_b_no'].'</td>'.'<td width="90">'.$row['cupboard_location'].'</td>'.'<td width="90">'.$row['status'].'</td>'.'</tr>';
 }
}
}
}


?>
</tbody>
</table>
</div>	
<br /><br /><br />
<table border='0' id="tblDisplay_outward" align="center" width="700">
<tbody>
</tbody>

</table>
<a name="bottom"></a>
<br /><br />
</div>




</div></div> 
   
 </div>                                 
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
