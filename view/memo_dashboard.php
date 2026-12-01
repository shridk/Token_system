<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head><style type="text/css">

div.table {
	float:left;
	position:relative;
	width:940px;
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
function reject_chk()
{
//alert("here");
document.getElementById('btn_memo_reject').disabled = true;
}
function reject_remark_chk()
{
//alert("here");
document.getElementById('btn_memo_reject').disabled = false;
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
xmlhttp.open("GET","show_memo_on_detail.php?id="+str,true);
xmlhttp.send();
}



function showcustdashboard(id)
{

/*
if (id=='cmb_issued_to')
{
document.getElementById("cmb_status").value='all';
document.getElementById("cmb_priority").value='all';
document.getElementById("cmb_department").value='all';
document.getElementById("cmb_client").value='all';
}
else if (id=='cmb_status')
{
document.getElementById("cmb_issued_to").value='all';
document.getElementById("cmb_priority").value='all';
document.getElementById("cmb_department").value='all';
document.getElementById("cmb_client").value='all';
}
else if (id=='cmb_priority')
{
document.getElementById("cmb_issued_to").value='all';
document.getElementById("cmb_status").value='all';
document.getElementById("cmb_department").value='all';
document.getElementById("cmb_client").value='all';
}
else if (id=='cmb_department')
{
document.getElementById("cmb_issued_to").value='all';
document.getElementById("cmb_status").value='all';
document.getElementById("cmb_priority").value='all';
document.getElementById("cmb_client").value='all';
}
else if (id=='cmb_client')
{
document.getElementById("cmb_issued_to").value='all';
document.getElementById("cmb_status").value='all';
document.getElementById("cmb_priority").value='all';
document.getElementById("cmb_department").value='all';
}

*/


str1 = document.getElementById("cmb_issued_to").value;
str2 = document.getElementById("cmb_status").value;
str3 = document.getElementById("cmb_priority").value;
str4 = document.getElementById("cmb_department").value;
str5 = document.getElementById("cmb_created_by").value;
str6 = document.getElementById("cmb_client").value;
str7 = document.getElementById("cmb_subject").value;
var FromDt = document.getElementById("cmb_from_date").value;
var ToDt = document.getElementById("cmb_to_date").value;
str8 = document.getElementById("cmb_cc_to").value;

if (Date.parse(FromDt.trim()) > Date.parse(ToDt.trim()))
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
/*if (id=='cmb_created_issued_to_me')
{xmlhttp.open("GET","showmemodashboard1.php?id1="+str5,true);}
else if (id=='cmb_from_date' || id=='cmb_to_date')
{xmlhttp.open("GET","showmemodashboard2.php?id1="+FromDt+"&id2="+ToDt,true);}
else
{xmlhttp.open("GET","showmemodashboard.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id6="+str6,true);}
xmlhttp.send();
}
*/
xmlhttp.open("GET","show_memodashboard_combine.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+FromDt+"&id8="+ToDt+"&id9="+str7+"&id10="+str8,true);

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
    <title>Memo Dashboard</title>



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
   
   <script type="text/javascript">
   function downloadfile(id)
   {
   	var filename = document.getElementById("txt_filename"+id).value;
	document.getElementById("txt_filename").value = filename;

   document.frm_attachments.action = "../controller/generic_download_file.php";
    document.frm_attachments.submit(); 
	}
	
	function removefile(id)
   {
       	var filename = document.getElementById("txt_filename"+id).value;
	document.getElementById("txt_filename").value = filename;

    document.frm_attachments.action = "../controller/generic_delete_file_for_employee.php";
    document.frm_attachments.submit(); 
	}
	
	</script>  
    
    <script type="text/javascript">
function delete_file()

{
var file_path =document.getElementById("txt_filepath").value;
var file_name =document.getElementById("txt_filename").value;
//alert(file_name);
var cnfrm = confirm("Do you want to Remove File//"+file_path+file_name+"");
			   if (cnfrm==false)
			   {	return false;
			   }
}
</script>
  <script type="text/javascript">
	
function btn_printenable(form)
{

var objB1 = document.getElementById('btn_print');

var a = document.getElementById('cmb_customer_code').value;
var b = document.getElementById('txt_content_1').value;
var c = document.getElementById('cmb_courier_company_code').value;
var Obj_print = document.getElementById('btn_print').value;

 if(a!='Select' && b!='' && c!='Select' )
{
  objB1.disabled = false;
  //objA1.disabled = true;
  
}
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
                      <!--  <div class="art-layout-cell art-sidebar1">
<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
               <?php
				 /*include('read_xml_roles.php');
				 $link = new roles_xml();
				 $link->displaylinks();
				 */
                 ?>
                 -->
                                		<div class="cleared"></div>
            <!--        </div>
                </div> -->
		<div class="cleared"></div>
<!--    </div>
</div>
 -->
                          <div class="cleared"></div>
                        </div>
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
                                <div class="art-postmetadataheader">
                                        <h2 class="art-postheader"><center>Memo Dashboard</center>
                                        </h2>
                                                                            </div>
										<table border="0" width="940">
										<tr>
										<td height="8" width="15" bgcolor="#66FF99"></td><td><b>0 - 9 Minutes</b></td>
										<td height="8" width="15" bgcolor="#FFFF77"></td><td><b>10 - 29 Minutes</b></td>
										<td height="8" width="15" bgcolor="#FF9900" ></td><td><b>30 - 39 Minutes</b></td>
										<td height="8" width="15" bgcolor="#FF8888" ></td><td><b>Above 40 Minutes</b></td>
										<td height="8" width="15" bgcolor="#FFFFFF" title="Older Records Without Seen Time"></td><td><b title="Older Records Without Seen Time">Others</b></td>
										<td height="8" width="15" bgcolor="#CCCCFF" title="Rejection Color Will Return to Normal After Memo is Authorized"></td><td><b title="Rejection Color Will Return to Normal After Memo is Authorized">Rejected</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="createclient.php"><input type="button" name="btn_back" id="btn_back" value="Home" /></a></td>
										</tr>									
										</table>	
                                <div class="art-postcontent">
<table width="940"><tr>
<?php 
//if to show combo boxes to managers and admins only
//if ($_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='Admin')
//{
?>
<?php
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
<td><b>Issued To</b></td>
<td><select style="width:120px" name="cmb_issued_to" id="cmb_issued_to" onchange="showcustdashboard(this.id)" >
<option value='All' selected="selected">--All--</option>
<?php
$sq4= "select distinct issued_to,emp_no,emp_name from emp,memo_details where memo_details.issued_to=emp.emp_no and emp.status!='disabled'";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[emp_no]'>$rw3[emp_name]</option>";
}

?>
</select>

</td>

<td><b>Created By</b></td>
<td><select style="width:120px" name="cmb_created_by" id="cmb_created_by" onchange="showcustdashboard(this.id)" >
<option value='All' selected="selected">--All--</option>
<?php
$sq4= "select distinct created_by,emp_no,emp_name from emp,memo_details where memo_details.created_by=emp.emp_no and emp.status!='disabled'";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[emp_no]'>$rw3[emp_name]</option>";
}

?>
</select>

</td>

<?php //}//end of if to show combo boxes to managers and admins only ?>
<td><b>Status:</b></td>
<td>
<select style="width:120px" name="cmb_status" id="cmb_status" onchange="showcustdashboard(this.id)">
<option value='All' selected="selected">--All--</option>
<option value="Created">Created</option>
<option value="Seen">Seen</option>
<option value="Memo Task Done">Memo Task Done</option>
<option value="Completed">Completed</option>
<option value="Approved">Approved</option>
<option value="Authorized">Authorized</option>
<option value="Rejected">Rejected</option>
</select>
</td>
<td><b>Priority</b></td>
<td>
<select style="width:120px" name="cmb_priority" id="cmb_priority" onchange="showcustdashboard(this.id)">
<option value='All' selected="selected">--All--</option>
<option value="Low">Low</option>
<option value="Medium">Medium</option>
<option value="High">High</option>
</select>

</td>
<tr>
<td><b>Department</b></td>
<td>
<select style="width:120px" name="cmb_department" id="cmb_department" onchange="showcustdashboard(this.id)">
<option value='All' selected="selected">--All--</option>
<option value="D1">MANAGEMENT</option>
<option value="D2">OTHER</option>
<option value="D3">AUDIT</option>
<option value="D4">TAXATION</option>
<option value="D5">ACCOUNTS</option>
<option value="D6">ADMINISTRATION</option>
</select>

</td>

<td><b>Client</b></td>
<td>
<select style="width:120px" name="cmb_client" id="cmb_client" onchange="showcustdashboard(this.id)">
<option value='All' selected="selected">--All--</option>
<?php
$sq= "select distinct client_code,cust_name from memo_details,customer_master where memo_details.client_code=customer_master.cust_code order by cust_name";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
echo "<option value='$r[client_code]'>$r[cust_name]</option>";
}
?>
</select>
</td>
<td><b>From Date</b></td><td>
<select style="width:120px" name="cmb_from_date" id="cmb_from_date" onchange="showcustdashboard(this.id)">
<!--<option value='all' selected="selected">--All--</option> -->
<?php
$today_date = date('Y-m-d');
echo "<option value='$today_date' selected='selected'>".date('d-m-Y')."</option>";

$sq= "select distinct issued_date from memo_details order by issued_date desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
echo "<option value='$r[issued_date]'>".dateconvert($r['issued_date'])."</option>";
}

?>
</select>
</td><td>
<b>To Date</b></td><td>
<select style="width:120px" name="cmb_to_date" id="cmb_to_date" onchange="showcustdashboard(this.id)">
<?php $today_date = date('Y-m-d');

echo "<option value='$today_date' selected='selected'>".date('d-m-Y')."</option>";
$sq= "select distinct issued_date from memo_details order by issued_date desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
if($r['issued_date'] != $today_date)
{
echo "<option value='$r[issued_date]'>".dateconvert($r['issued_date'])."</option>";
}
}

?>

</select>
</td></tr>
<tr><td style="display:none"><b>Show Memos</b></td><td style="display:none"><select style="width:120px" name="cmb_created_issued_to_me" id="cmb_created_issued_to_me" onchange="showcustdashboard(this.id)">
<option value='all'>--All--</option>
<option value='created_by_me'>Created By Me</option>
<option value='issued_to_me'>Issued To Me</option>
</select></td></tr>
<tr>
<td><b>CC to</b></td>
<td><select style="width:120px" name="cmb_cc_to" id="cmb_cc_to" onchange="showcustdashboard(this.id)" >
<option value='All' selected="selected">--All--</option>
<?php
$sq4= "select distinct emp_no,emp_name from emp,memo_details where (memo_details.cc_1=emp.emp_no or memo_details.cc_2=emp.emp_no or memo_details.cc_3=emp.emp_no) and emp.status!='disabled'";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[emp_no]'>$rw3[emp_name]</option>";
}

?>
</select>
</td>

<td><b>Subject</b></td>
<td colspan="5"><select name="cmb_subject" id="cmb_subject" onchange="showcustdashboard(this.id)" style="width:300px" >
<option value='All' selected="selected">--All--</option>
<?php
$result1 = mysql_query("select distinct subject from memo_details");
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[subject]'>$rw3[subject]</option>";
}

?>
</select>
</td></tr></table>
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
}?>

<table width="940">
<tr><td colspan="9"><b><center>Memo Record</center></b></td></tr>
<?php
//@@@
echo '<tr><td width="50"></td><td width="70" align="center"><center><b>Memo Code</b></td><td width="50" align="center"><center><b>Priority</b></td><td width="150" align="center"><center><b>Issued To</b></td><td width="70" align="center"><center><b>Issued Date</b></td><td width="150" align="center"><center><b>Created By</b></td><td width="110" align="center"><center><b>Department</b></td><td align="center" width="65"><center><b>Status</b></td><td><center><b>Subject</b></td></tr>';
?></table>


<div style="overflow:auto" class="table">


<table id="tblDisplay2" width="940">
<tbody>

<?php
/*
if($_SESSION['user_role'] == 'Manager')
{	$sq = mysql_query("select * from memo_details where status='Completed'");	}
else if($_SESSION['user_role'] == 'Admin')
{	$sq = mysql_query("select * from memo_details where status='Approved'");	}
else
{	$sq = mysql_query("select * from memo_details where (issued_to='$_SESSION[emp_number]' or created_by='$_SESSION[emp_number]') and status='Created'");	}
if (!$sq)	{}
else
{while($row = mysql_fetch_assoc($sq))
{
$sq1 = mysql_query("select * from emp where emp_no='$row[issued_to]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from emp where emp_no='$row[created_by]'");
while($row2 = mysql_fetch_assoc($sq2))
{
$sq3 = mysql_query("select * from dept where dept_no='$row[created_by_department]'");
while($row3 = mysql_fetch_assoc($sq3))
{

//print_r($row);
//echo "<br>";
echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="7%">'.'<a value='.$row['memo_code'].' onclick="showUser(this)">'.'Details'.'</a>';
echo '<td width="10%">'.$row['memo_code'].'</td><td width="10%">'.$row['priority'].'</td><td width="20%">'.$row1['emp_name'].'</td><td width="10%">'.$row['issued_date'].'</td><td width="20%">'.$row2['emp_name'].'</td><td width="13%">'.$row3['dept_name'].'</td><td>'.$row['status'].'</td></tr>';
}
}
}
}

}//end of if
*/

















if($_SESSION['user_role'] == 'Manager')
{
$qry=mysql_query("select * from memo_details where status='Completed' or (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')) or (issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')) or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00') order by in_time desc");

}
else if($_SESSION['user_role'] == 'Admin')
{
$qry=mysql_query("select * from memo_details where status='Approved' or (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')) or (issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')) or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00') order by in_time desc");
}
else
{
$qry=mysql_query("select * from memo_details where (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')) or (issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')) or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00') order by in_time desc");
}
$total=0;
while($row = mysql_fetch_assoc($qry))
{
$total=$total+1;
$sq3 = mysql_query("select * from emp where emp_no='$row[created_by]'");
$ro3 = mysql_fetch_assoc($sq3);	
$created_by = $ro3['emp_name'];
$sq3 = mysql_query("select * from emp where emp_no='$row[issued_to]'");
$ro3 = mysql_fetch_assoc($sq3);	
$issued_to = $ro3['emp_name'];
$sq3 = mysql_query("select * from dept where dept_no='$row[created_by_department]'");
$ro3 = mysql_fetch_assoc($sq3);	
$dept_name = $ro3['dept_name'];
$timediff = ($row['seen_time']-$row['in_time'])/60;
if ($row['rejection_flag']=='Rejected')		//for rejected memoes
{
	$bgcolor='#CCCCFF';
}
else						//for not rejected memoes
{
	if($timediff > 40)
		$bgcolor='#FF8888';
	else if($timediff>30)
		$bgcolor='#FF9900';
	else if($timediff>10)
		$bgcolor='#FFFF77';
	else if($timediff>0)
		$bgcolor='#66FF99';
	else
		$bgcolor='#FFFFFF';	
}
//@@@

//////////// display attachment icon /////////////////////////////////////////
$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\INTERNAL WORK\\MEMO\\'.$row['memo_code'];
//$base_path = '../../AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].'/INTERNAL WORK/MEMO/'.$row['memo_code'];

if (count(glob($base_path."/*")) === 0 ) {
//////////////////////////////////////////////////////////////////////
echo '<tr bgcolor="'.$bgcolor.'" onclick="toggle(this)">'.'<td width="50">'.'<a href="#bottom" onmouseover="" value='.$row['memo_code'].' onclick="showUser(this)">'.'Details'.'</a>';
echo '<td width="70">'.$row['memo_code'].'</td><td width="50">'.$row['priority'].'</td><td width="150">'.$issued_to.'</td><td width="70">'.dateconvert($row['issued_date']).'</td><td width="150">'.$created_by.'</td><td width="110">'.$dept_name.'</td><td width="65">'.$row['status'].'</td><td>'.$row['subject'].'</td></tr>';

}
else
{
   echo '<tr bgcolor="'.$bgcolor.'" onclick="toggle(this)">'.'<td width="50">'.'<a href="#bottom" onmouseover="" value='.$row['memo_code'].' onclick="showUser(this)">'.'<img src="../images/attachment-icon.png" width="20" height="15">Details'.'</a>';
echo '<td width="70">'.$row['memo_code'].'</td><td width="50">'.$row['priority'].'</td><td width="150">'.$issued_to.'</td><td width="70">'.dateconvert($row['issued_date']).'</td><td width="150">'.$created_by.'</td><td width="110">'.$dept_name.'</td><td width="65">'.$row['status'].'</td><td>'.$row['subject'].'</td></tr>';

}
}
echo '<tr><td colspan="9"><b>Total No. Of Records : '.$total.'</b></td></tr>';
?>

</tbody>
</table>
</div>	
<br /><br /><br />

<form id="frm_attachments"  name="frm_attachments" method="post"> 
<table border='0' id="tblDisplay" width="900" align="center">
<tbody>

</tbody>
</table>
</form>



<div id="error"></div>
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
