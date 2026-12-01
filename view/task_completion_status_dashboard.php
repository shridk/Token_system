<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:750px;
	height:400px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>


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
  
  <script type="text/javascript">


function show_task_dashboard_on_search(id)
{

    var myTable1 = document.getElementById('tblDisplay121');
	var tBody1 = myTable1.getElementsByTagName('tbody')[0];
	tBody1.innerHTML = '';
	
	
	var myTable2 = document.getElementById('tblDisplayPerFilter');
	var tBody2 = myTable2.getElementsByTagName('tbody')[0];
	tBody2.innerHTML = '';

	str1 = document.getElementById("cmb_task_from_task").value;
	str2 = document.getElementById("cmb_financial_year").value;
	str3 = document.getElementById("cmb_period_from").value;
	str4 = document.getElementById("cmb_period_to").value;
	str5 = document.getElementById("cmb_status").value;
    if (Date.parse(str3.trim()) > Date.parse(str4.trim()))
{
	alert("Please check date range!\nFrom Date cannot be greater than To Date!")
	return false;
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
		
	xmlhttp.open("GET","show_task_completion_status_on_search.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5,true);
	xmlhttp.send();
}

function showUser(a,b,c,d,e,f,g)
{
var str = a;
var str1 = b;
var str2 = c;
var str3 = d;
var str4 = e;
var str5 = f;
var str6 = g;

var per = new Array();
per_count = document.getElementById("txt_per_count").value;

for(i=0;i<parseInt(per_count);i++)
{
  str7 = document.getElementById("txt_per_arr"+i).value;
  per.push(str7);
}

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
var myTable = document.getElementById('tblDisplay121');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;

}
}
xmlhttp.open("GET","process_wise_list_of_clients.php?id="+str+"&id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+per,true);
xmlhttp.send();
}




function showUser1(a,b,c,d,e,f,g)
{
var str = a;
var str1 = b;
var str2 = c;
var str3 = d;
var str4 = e;
var str5 = f;
var str6 = g;


var per = document.getElementById("cmb_per").value;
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
var myTable = document.getElementById('tblDisplayPerFilter');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;

}
}
xmlhttp.open("GET","process_wise_list_of_clients_filter.php?id="+str+"&id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+per,true);
xmlhttp.send();
}





</script>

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
    <title>Task Completion Status </title>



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
                                                <form name="frm_logout" id="frm_logout" method="post" action="../index.php">
								<table><tr><td width="950" valign="top">
                                <h1 class="art-logo-name"><a href="./index.html">Dahotre &amp; Dahotre</a></h1>
                                <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
												
						        </td>
							<td width="200" style="text-align:left" valign="bottom">
							<font face="Times New Roman, Times, serif" size="+1" color="#E87640">
							<?php
						  
						  
						   echo $_SESSION['txt_login_name'];
						  ?></font> <input type="submit" name="btn_logout" id="btn_logout" value="Logout"  style="background-color:#FF9966"/><!--<a href="change_password.php">Change Password</a> -->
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
                                        <h2 class="art-postheader"><center>Task Wise Process Dashboard</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								

<?php


/////////////////////////////dateconvert function//////////////////////
function dateconvert($regis_date) 
{
	list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
	$regis_date = "$year-$month-$day";
	$date='';
	if($regis_date=='00-00-0000')
	{
	 $date;
	}
	else
	{
	 return $regis_date;
	}
}
///////////////////////end of dateconvert///////////////////////////

?>
<table width="750">
<tr><td><b>Task</b></td>
<td>
<select name="txt_task_from_task" id="cmb_task_from_task" onchange="show_task_dashboard_on_search(this.value)">
<option value='Select'>--Select--</option>
<?php set_time_limit(0);
$qry=mysql_query("select distinct(task_id_from_tasks),task_name from tasks,task_master where task_master.task_id_from_tasks=tasks.task_id order by task_name");
//$qry=mysql_query("select * from tasks where template_id!=''");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[task_id_from_tasks]'>$row[task_name]</option>";
}
?>
</select></td>
<td><b>Financial Year</b></td>
<td colspan="3">
<select name="txt_financial_year" id="cmb_financial_year" onchange="show_task_dashboard_on_search(this.value)">
<option value='Select'>All</option>
<?php set_time_limit(0);
$qry=mysql_query("select distinct(year) from task_master");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[year]'>$row[year]</option>";
}
?>
</select></td>

</tr>
<tr><td><b>Period From: </b></td>
<td>
<select name="cmb_period_from" id="cmb_period_from" style="width:115px" onchange="show_task_dashboard_on_search(this.value)">
<option selected="selected" value="select">--Select--</option>
<?php
$sq_task = mysql_query("select distinct target_end_date from task_master order by target_end_date desc");
while($r_task = mysql_fetch_assoc($sq_task))
{
   echo "<option value='$r_task[target_end_date]'>".dateconvert($r_task['target_end_date'])."</option>";
}
?>
</select> 
</td>
<td><b>Period To: </b></td> 
<td> 
<select name="cmb_period_to" id="cmb_period_to" style="width:115px" onchange="show_task_dashboard_on_search(this.value)"> 
<?php
$sq_task = mysql_query("select distinct target_end_date from task_master order by target_end_date");
while($r_task = mysql_fetch_assoc($sq_task))
{
   echo "<option value='$r_task[target_end_date]' selected='selected'>".dateconvert($r_task['target_end_date'])."</option>";
}
?>
</select>
</td> 

<td><b>Status</b></td> 
<td> 
<select name="cmb_status" id="cmb_status" style="width:115px" onchange="show_task_dashboard_on_search(this.value)"> 
<option value="all">All</option><option>Created</option><option>Work in progress</option><option>Completed</option><option>Cancelled</option><option>All Processes Complete</option>
</select>
</td> 

</tr>
</table>

<br />		
<div style="overflow:auto" class="table">																
<table id="tblDisplay" width="745">																
<tbody>
</tbody>
</table>
</div>



<table border='0' id="tblDisplayPerFilter" width="745" align="center">
<tbody>
</tbody>
</table>



<br /><br />


<table border='0' id="tblDisplay121" width="745" align="center">
<tbody>
</tbody>
</table>






<br /><br />




<!--table for display details  -->
<!--<table border='0' id="tblDisplay1" width="750" align="center">
<tbody>
</tbody>

</table> -->
															
<b><center><div id="error"></div></center></b>
<script src="../js/jquery-1.4.js" type="text/javascript"></script>
<script src="../js/ajax.js" type="text/javascript"></script>

      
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
