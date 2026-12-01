<?php include("../model/Model.php"); ?>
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



function showcustdashboard(str)
{
/*if(str!='all')
{
 document.getElementById("cmb_cust_code").value="all"; 
}*/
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
xmlhttp.open("GET","showstockdashboard.php?id="+str,true);
xmlhttp.send();
}



function showcbwisecustdashboard()
{
var str = document.getElementById("cmb_cust_code").value;
var str1 = document.getElementById("cmb_cupboard_no").value;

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
xmlhttp.open("GET","showcbwisestockdashboard.php?id="+str+"&id1="+str1,true);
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
    <title>Inward Dashboard</title>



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
                                        <h2 class="art-postheader"><center>File Stock Dashboard</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
		<br /><br />	
<form target="_blank" name="frm_file_stock" id="frm_file_stock" action="../report/file_stock_dashboard_report.php" method="post">				
 <table><tr>
<td><b>Client:</b></td>
<td colspan="5">
<select style="width:120px" name="cmb_cust_code" id="cmb_cust_code" onchange="showcbwisecustdashboard()">
<option value='all'>--All--</option>

<?php
$sq4= "select cust_code,cust_name from customer_master order by cust_name;";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[cust_code]'>$rw3[cust_name]</option>";
}

?>
</select>
</td> 

<td><b>Cup Board No.:</b></td>
<td colspan="5">
<select style="width:120px" name="cmb_cupboard_no" id="cmb_cupboard_no" onchange="showcbwisecustdashboard()">
<option value='all'>--All--</option>

<?php
$sq6= "select distinct cupboard_no from ward_stock;";
$result2 = mysql_query($sq6);
while($rw6 = mysql_fetch_array($result2)) {
echo "<option value='$rw6[cupboard_no]'>$rw6[cupboard_no]</option>";
}

?>
</select>
</td> 

<td width="353"><input type="submit" id="btn_print" name="btn_print" value="Print"  /></td>

</tr>
</table>
</form>
<br /><br /><br />
<table width="750">
<tr><td colspan="9"><b><center>File Stock Dashboard</center></b></td></tr>
<?php
echo '<tr>'.'<th width="200">'."File Name.".'</th>'.'<th width="75">'."File Qty".'</th>'.'<th width="75">'."Last Receipt Date".'</th>'.'<th width="80">'."Last Issue Date".'</th>'.'<th width="90">'."C/B/No".'</th>'.'<th width="90">'."C/B/No".'</th>'.'</tr>';
?></table>
												<div style="overflow:auto" class="table">
		
		
		
										<table id="tblDisplay2" width="750">
<tbody>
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

$total_files = 0;
$buf = '';

$sq = mysql_query("select * from ward_stock order by cust_code");
while($row = mysql_fetch_assoc($sq))
{
if($buf != $row['cust_code'])
{
$sq2 = mysql_query("select cust_code,cust_name from customer_master where cust_code='$row[cust_code]'");
while($row2 = mysql_fetch_assoc($sq2))
{
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="180" colspan="6">'.'<center>'.'<b>'.$row2['cust_name'].'</b>'.'</center>'.'</td>'.'</tr>';
}
}
if($row['file_qty'] < 0)
{
echo '<tr bgcolor="#FE847F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.dateconvert($row['last_receipt_date']).'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['last_issue_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
$total_files = $total_files + $row['file_qty'];
$buf = $row['cust_code'];
}

else
{
echo '<tr bgcolor="#52F07F" onclick="toggle(this)">'.'<td width="180">'.$row['file_name'].'</td>'.'<td width="70">'.$row['file_qty'].'</td>'.'<td width="80">'.dateconvert($row['last_receipt_date']).'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['last_issue_date']).'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no'].'</td>'.'<td width="80" style="text-align:right">'.$row['cupboard_no2'].'</td>'.'</tr>';
$total_files = $total_files + $row['file_qty'];
$buf = $row['cust_code'];
}
}


?>
<tr><td colspan="6">
<b>Total : <?php echo $total_files; ?></b></td></tr>
</tbody>
</table>
</div>	
<br /><br /><br />
<table border='0' id="tblDisplay">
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
