<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head><style type="text/css">

div.table {
	float:left;
	position:relative;
	width:770px;
	height:600px;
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
xmlhttp.open("GET","inward_dashboard1.php?id="+str,true);
xmlhttp.send();
}



function showcustdashboard(id)
{


    var iDropdowns = 4;
 
    var sValue;
    var sValue2;
   
    for(var i = 1; i <= iDropdowns; ++i)
    {
        // Get selected value
        sValue = document.getElementById('cmb_task' + i).value;
       
        
        for(var j = 1; j <= iDropdowns; ++j)
        {
            
            sValue2 = document.getElementById('cmb_task' + j).value;
           
           
            if ( i != j && sValue == sValue2 && sValue!='Select' && sValue2!='Select')
            {
                
                alert('Task Name Same');
               
               // return false;
            }
        }
    }
   
    // No duplicates
   // return true;



str = document.getElementById("cmb_task1").value
str2 = document.getElementById("cmb_type").value
str3 = document.getElementById("cmb_group").value
str4 = document.getElementById("cmb_status").value
str5 = document.getElementById("cmb_client_name").value

str6 = document.getElementById("cmb_task2").value
str7 = document.getElementById("cmb_task3").value
str8 = document.getElementById("cmb_task4").value

str9 = document.getElementById("cmb_task_status").value

<!--if(str=str6)
//{
//alert("Canot Selct Same Task")
//} -->

var myTable = document.getElementById("tblDisplay");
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
xmlhttp.open("GET","show_task_client_dashboard.php?id="+str+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+str7+"&id8="+str8+"&id9="+str9,true);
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
    <title>Task Client Dashboard</title>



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
                                        <h2 class="art-postheader"><center>Task Client Dashboard</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
	<form action="../report/task_wise_client_report.php" name="frm_client_wise_report" method="post" target="_blank">							
 <table width="750">
 <tr>
<td><b>Task</b></td>

<td>
<select style="width:120px" name="cmb_task1" id="cmb_task1" onchange="showcustdashboard(this.id)">
<option  selected="selected" style="width:200px;">Select</option>

<?php
$sq4= "select * from tasks order by task_name";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[task_id]'>$rw3[task_name]</option>";
}
?>
</select>


</td>
<td><b>Task</b></td>
<td>
<select style="width:120px" name="cmb_task2" id="cmb_task2" onchange="showcustdashboard(this.id)">
<option  selected="selected" style="width:200px;">Select</option>

<?php
$sq4= "select * from tasks order by task_name";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[task_id]'>$rw3[task_name]</option>";
}
?>
</select>


</td>
<td><b>Task</b></td>
<td>
<select style="width:120px" name="cmb_task3" id="cmb_task3" onchange="showcustdashboard(this.id)">
<option  selected="selected" style="width:200px;">Select</option>

<?php
$sq4= "select * from tasks order by task_name";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[task_id]'>$rw3[task_name]</option>";
}
?>
</select>


</td>
<td><b>Task</b></td>
<td>
<select style="width:120px" name="cmb_task4" id="cmb_task4" onchange="showcustdashboard(this.id)">
<option  selected="selected" style="width:200px;">Select</option>

<?php
$sq4= "select * from tasks order by task_name";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[task_id]'>$rw3[task_name]</option>";
}
?>
</select>


</td>
</tr>
<tr>
<td><b>Type</b></td><td><select name="cmb_type" id="cmb_type" onchange="showcustdashboard(this.id)"><option>Select</option>
         <option>Yearly</option>
		<option>Half Yearly</option>
		<option>Quarterly</option>
		<option>Monthly</option></select>
</select>
 </td>
<td><b>Group</b></td><td>
<select style="width:120px" name="cmb_group" id="cmb_group" onchange="showcustdashboard(this.id)">
<option selected="selected" style="width:200px;">Select</option>

<?php
$sq5= "select  distinct cust_group from customer_master where cust_group<>'' order by cust_group;";
$result5 = mysql_query($sq5);
while($rw5 = mysql_fetch_array($result5)) {
echo "<option value='$rw5[cust_group]'>$rw5[cust_group]</option>";
}
?>
</select>


</td>
<td><b>Status</b></td><td colspan="2"><select name="cmb_status" id="cmb_status" onchange="showcustdashboard(this.id)"><option>Select</option>
<option value="Active">Active</option><option>Inactive</option><option>Blacklist</option>
</select>
</td>



 
<td><input type="submit" name="btn_report" id="btn_report" value="Print" /></td>
</tr>

<tr><td><b>Client Name</b></td>
<td>
<select style="width:200px" name="cmb_client_name" id="cmb_client_name" onchange="showcustdashboard(this.id)">
<option  selected="selected">Select</option>

<?php
$sq_cust= "select  distinct cust_name, cust_code from customer_master where status!='Inactive' order by cust_name";
$result_cust = mysql_query($sq_cust);
while($rw_cust = mysql_fetch_array($result_cust)) {
echo "<option value='$rw_cust[cust_code]'>$rw_cust[cust_name]</option>";
}
?>
</select>
</td>
<td><b>Task Status</b></td><td colspan="6"><select name="cmb_task_status" id="cmb_task_status" onchange="showcustdashboard(this.id)">
<option value="all" selected="selected">All</option>
<option value="completed">Complete</option>
<option>Pending</option>
<?php
//$sq6= "select distinct task_status from task_master";
//$result6 = mysql_query($sq6);
//while($rw6 = mysql_fetch_array($result6)) {
//echo "<option value='$rw6[task_status]'>$rw6[task_status]</option>";
//}
//?>

</select>
</td>
</tr>
</table> 
</form>
<table width="750">
<?php
echo '<tr>'.'<th width="230">'."Client Name".'</th>'.'<th width="180">'."Address".'</th>'.'<th width="70">'."Contact No".'</th>'.'<th width="">'."Email".'</th>'.'<th width="">'."Company".'</th>'.'</tr>';
?></table>
												<div style="overflow:auto" class="table">
		
		
		
										<table id="tblDisplay2" width="750">
<tbody>
											<?php

//?>

</tbody>
</table>
</div>	
<br /><br /><br />
<table border='0' id="tblDisplay" width="700" align="center">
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
