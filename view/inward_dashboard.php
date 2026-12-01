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



function showcustdashboard()
{

str1 = document.getElementById("cmb_cust_code").value;
str2 = document.getElementById("cmb_status").value;
str3 = document.getElementById("cmb_from_date").value;
str4 = document.getElementById("cmb_to_date").value;

str5 = document.getElementById("cmb_receiver").value;
str6 = document.getElementById("cmb_cupboard_no").value;

if (Date.parse(str3.trim()) > Date.parse(str4.trim()))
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

xmlhttp.open("GET","showcustdashboard.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6,true);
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
	<!--<ul class="art-hmenu">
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
                                        <h2 class="art-postheader"><center>Inward Record Dashboard</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
	<br />							
 <table width="750"><tr>
<td><b>Client:</b></td>
<td colspan="5">
<select style="width:120px" name="cmb_cust_code" id="cmb_cust_code" onchange="showcustdashboard()">
<option value='all' selected="selected">--All--</option>

<?php
$sq4= "select * from customer_master order by cust_name";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[cust_code]'>$rw3[cust_name]</option>";
}

?>
</select>

</td>

<td ><b>Status:</b></td>
<td colspan="5">
<select style="width:120px" name="cmb_status" id="cmb_status" onchange="showcustdashboard()">
<option value='all' selected="selected">--All--</option>

<?php
$sq5= "select distinct(status) from inward_record";
$result2 = mysql_query($sq5);
while($rw4 = mysql_fetch_array($result2)) {
if($rw4['status'] == ''){ $rw4['status'] = 'Prepared'; }
echo "<option value='$rw4[status]'>$rw4[status]</option>";
}


$sq_generic_status = mysql_query("select distinct(generic_status) from inward_record");
while($res_generic_status = mysql_fetch_array($sq_generic_status)) {
if($res_generic_status['generic_status']!='')
echo "<option value='$res_generic_status[generic_status]'>$res_generic_status[generic_status]</option>";
}
?>
</select>

</td>

<td><b>From Date: </b></td>
<td colspan="5">
<select style="width:120px" name="cmb_from_date" id="cmb_from_date" onchange="showcustdashboard()">
<?php
$current_date = date("Y-m-d");
$sq5= "select distinct date from inward_record order by date desc";
echo "<option value='$current_date' selected='selected'>".date('d-m-Y')."</option>";
$result2 = mysql_query($sq5);
while($rw4 = mysql_fetch_array($result2)) {
echo "<option value='$rw4[date]'>".dateconvert($rw4['date'])."</option>";
}

?>
</select>

</td>

<td><b>To Date: </b></td>
<td colspan="5">
<select style="width:120px" name="cmb_to_date" id="cmb_to_date" onchange="showcustdashboard()">
<?php
$current_date = date("Y-m-d");
$sq5= "select distinct date from inward_record order by date desc";
echo "<option value='$current_date' selected='selected'>".date('d-m-Y')."</option>";
$result2 = mysql_query($sq5);
while($rw4 = mysql_fetch_array($result2)) {
echo "<option value='$rw4[date]'>".dateconvert($rw4['date'])."</option>";
}

?>
</select>

</td>
</tr>




<tr>
<td><b>Receiver:</b></td>
<td colspan="5">
<select style="width:120px" name="cmb_receiver" id="cmb_receiver" onchange="showcustdashboard()">
<option value='all' selected="selected">--All--</option>

<?php
$sq_receiver= "select distinct reciver from inward_record";
$r_receiver = mysql_query($sq_receiver);
while($rw_receiver = mysql_fetch_array($r_receiver)) {

  $sq_emp = mysql_query("select * from emp where emp_no='$rw_receiver[reciver]'");
  $r_emp = mysql_fetch_assoc($sq_emp);
  echo "<option value='$rw_receiver[reciver]'>$r_emp[emp_name]</option>";
}

?>
</select>

</td>

<td colspan="5"><b>Cup Board No.:</b></td>
<td colspan="10">
<select style="width:120px" name="cmb_cupboard_no" id="cmb_cupboard_no" onchange="showcustdashboard()">
<option value='all' selected="selected">--All--</option>

<?php
$sq_cbno= mysql_query("select distinct c_b_no from inward_record");
while($r_cbno = mysql_fetch_array($sq_cbno)) {
echo "<option value='$r_cbno[c_b_no]'>$r_cbno[c_b_no]</option>";
}

?>
</select>

</td>


</tr>
</table>
<br /><br />
<table width="750">
<tr><td colspan="9"><b><center>Inward Record</center></b></td></tr>
<?php
echo '<tr>'.'<th width="50">'."".'</th>'.'<th width="50">'."Inward No.".'</th>'.'<th width="50">'."Token No.".'</th>'.'<th width="190">'."Client Name".'</th>'.'<th width="70">'."Date".'</th>'.'<th width="80">'."Receiver".'</th>'.'<th width="90">'."C/B/No".'</th>'.'<th width="90">'."C/B/No".'</th>'.'<th width="90">'."Status".'</th>'.'</tr>';
?></table>
												<div style="overflow:auto" class="table">
		
		
		
										<table id="tblDisplay2" width="750">
<tbody>
											<?php
											


$sq = mysql_query("select * from inward_record");
while($row = mysql_fetch_assoc($sq))
{
$sq1 = mysql_query("select * from customer_master where cust_code='$row[cust_code]' and status<>'Inactive'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from emp where emp_no='$row[reciver]' and  status<>'disabled'");
while($row2 = mysql_fetch_assoc($sq2))
{
if($row['status'] == '')
{
  $row['status'] = "Prepared";
}
 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['inward_no'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['inward_no'].'</td>'.'<td width="60">'.$row['token_no'].'</td>'.'<td width="180">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['date']).'</td>'.'<td width="80" style="text-align:right">'.$row2['emp_name'].'</td>'.'<td width="90">'.$row['c_b_no'].'</td>'.'<td width="90">'.$row['cupboard_location'].'</td>'.'<td width="90">'.$row['status'].'</td>'.'</tr>';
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

<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery.js"></script> 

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
                               <a name="bottom"></a>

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
