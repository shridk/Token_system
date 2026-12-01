<?php include("../model/Model.php"); 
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
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:750px;
	height:300px;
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
function show_details(anchor)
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
var myTable = document.getElementById('tblDisplay1');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;

}
}
xmlhttp.open("GET","show_schedule_dashboard_details.php?id="+str,true);
xmlhttp.send();
}

function show_schedule_dashboard_combined(id)
{
	str1 = document.getElementById("cmb_status").value;
	str2 = document.getElementById("cmb_from_date").value;
	str3 = document.getElementById("cmb_to_date").value;
	str4 = document.getElementById("cmb_column_date").value;
	str5 = document.getElementById("cmb_year").value;	
	
	var dt=new Array();
dt=str2.split('-');
var n=dt.length;
var FromDt=dt[n-1]+"-"+dt[n-2]+"-"+dt[n-3];

dt=str3.split('-');
n=dt.length;
var ToDt=dt[n-1]+"-"+dt[n-2]+"-"+dt[n-3];

if (Date.parse(FromDt.trim()) > Date.parse(ToDt.trim()))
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
	xmlhttp.open("GET","show_schedule_dashboard_combined.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5,true);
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
    <title>Schedule Dashboard</title>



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
                                        <h2 class="art-postheader"><center>Schedule Dashboard</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								


<table width="750">
<tr>
<td><b>From Date</b></td><td><input type="text" name="cmb_from_date" id="cmb_from_date" size="10" value="<?php echo date('d-m-Y'); ?>"/>&nbsp;<button id="f_btn1">...</button>
</td><td>
<b>To Date</b></td><td><input type="text" name="cmb_to_date" id="cmb_to_date" size="10" value="<?php echo date('d-m-Y'); ?>"/>&nbsp;<button id="f_btn2">...</button>
</td>
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "cmb_from_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide(); show_schedule_dashboard_combined(this.id) },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "cmb_to_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide(); show_schedule_dashboard_combined(this.id); },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	


<td><b>Compare Dates To?</b></td><td>
<select style="width:120px" name="cmb_column_date" id="cmb_column_date" onchange="show_schedule_dashboard_combined(this.value)">
<option value='all'>--All--</option> 
<option value='date_and_time_to_execute'>Schedule Date</option>";
<option value='from_due_date'>From Due Date</option>";
<option value='to_due_date'>To Due Date</option>";
<option value='last_run_on'>Last Run On</option>";
</select>
</td>
</tr>
<tr>
<td><b>Status</b></td><td>
<select style="width:120px" name="cmb_status" id="cmb_status" onchange="show_schedule_dashboard_combined(this.value)">
<option value='all'>--All--</option> 
<option value='Created'>Created</option>";
<option value='Approved'>Approved</option>";
<option value='Authorized'>Authorized</option>";
</select>
</td>
<td><b>Financial Year</b></td><td>
<select style="width:120px" name="cmb_year" id="cmb_year" onchange="show_schedule_dashboard_combined(this.value)">
<option value='all'>--All--</option> 
<?php
	$qry_financial_year=mysql_query("select distinct(year) from schedule_master");
	while ($res_financial_year=mysql_fetch_assoc($qry_financial_year))
	{
			echo "<option value='$res_financial_year[year]'>$res_financial_year[year]</option>";
	}
?>
</select>
</td>

</tr>
</table>

<table width="750">
<tr><td colspan="10"><b><center>Schedule Dashboard</center></b></td></tr>

<?php
echo '<tr>'.'<th width="30">'."".'</th>'.'<th width="70">'."Schedule Id.".'</th>'.'<th width="90">'."Name".'</th>'.'<th width="40">'."Schedule Date".'</th>'.'<th width="25">'."Fina-ncial Year".'</th>'.'<th width="55">'."From Due Date".'</th>'.'<th width="55">'."To Due Date".'</th>'.'<th width="55">'."Status".'</th>'.'<th width="60">'."Last Run On".'</th>'.'<th>'."Work".'</th>'.'</tr>';
?></table>
		
<div style="overflow:auto" class="table">																
<table id="tblDisplay" width="750">																
<tbody>
<?php
$diff =0;
$sq = mysql_query("select * from schedule_master");
$total =0;
while($row = mysql_fetch_assoc($sq))
{
$total=$total+1;
$sq3 = mysql_query("select task_name from tasks where task_id='$row[work]'");
$ro3 = mysql_fetch_assoc($sq3);	
$work = $ro3['task_name'];

echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['schedule_id'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="80">'.$row['schedule_id'].'</td>'.'<td width="100">'.$row['name'].'</td>'.'<td width="70">'.dateconvert($row['date_and_time_to_execute']).'</td>'.'<td width="42">'.$row['year'].'</td>'.'<td width="65">'.dateconvert($row['from_due_date']).'</td>'.'<td width="65">'.dateconvert($row['to_due_date']).'</td>'.'<td width="65">'.$row['status'].'</td>'.'<td width="70">'.dateconvert($row['last_run_on']).'</td>'.'<td>'.$work.'</td>'.'</tr>';
}
echo '<tr><td colspan="10"><b>Total No. Of Records : '.$total.'</b></td></tr>';
?>
</tbody>
</table>
</div>


<!--table for display details  -->    
<table border='0' id="tblDisplay1" width="750" align="center">
<tbody>
</tbody>

</table>
															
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
