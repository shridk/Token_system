<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:950px;
	height:250px;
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
xmlhttp.open("GET","show_daily_recovery_register_dashoboard.php?id="+str,true);
xmlhttp.send();
}

function daily_recovery_register_dashboard_search(id)
{
	str1 = document.getElementById("txt_commitment_date").value;
	str2 = document.getElementById("cmb_client_name").value;
	str3 = document.getElementById("cmb_incentive_percentage").value;
	str4 = document.getElementById("cmb_amount_outstanding").value;
	str5 = document.getElementById("cmb_assinged_to").value;
	str6 = document.getElementById("cmb_status").value;
	str7 = document.getElementById("cmb_from_date").value;
	str8 = document.getElementById("cmb_to_date").value;
   var FromDt = document.getElementById("cmb_from_date").value;
   var ToDt = document.getElementById("cmb_to_date").value;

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
		
	xmlhttp.open("GET","daily_recovery_register_dashboard_search.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+str7+"&id8="+str8,true);
	xmlhttp.send();
}

</script>

<script type="text/javascript" src="../js/jquery.min.js"></script> 
<script type="text/javascript">
  
          $(function(){
                $('#txt_input_type').change(function(){
				    $.get( "task_dashboard_inpute_id_load.php" , { option : $(this).val() } , function ( data ) {
                        $ ( '#cmb_inpute_id' ) . html ( data ) ;
						} ) ;
                });
            });
</script>

<script type="text/javascript">
  
          $(function(){
                $('#cmb_dept').change(function(){
				    $.get( "task_dashboard_tasks_load.php" , { option : $(this).val() } , function ( data ) {
                        $ ( '#cmb_task_from_tasks' ) . html ( data ) ;
						} ) ;
                });
            });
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
    <title>Daily Recovery Register</title>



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
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
<!--<form name="frm_daily_recovery_register_dashboard" id="frm_daily_recovery_register_dashboard" action="../report/daily_recovery_dashboard_print.php" method="post" target="_blank"> -->
						
                                <div class="art-postmetadataheader">
                                       <!-- <h2 class="art-postheader"><center>Daily Working Register</center>
                                        </h2> -->
										<center></center>
                                                                            </div>
                                <div class="art-postcontent">
								
								<table width="950">
<tr><td colspan="3"><h2><center>DAILY WORKING REGISTER</center></h2><center><a href="createclient.php"><p align="center" style="color:#A23C0B"><b>Home</b></p></a></center></td></tr>
</table>
								
<form action="../report/daily_recovery_dashboard_print.php" name="frm_daily_recovery_register_dashboard" method="post" target="_blank">	

<input type="text" name="txt_emp_no_for_report" id="txt_emp_no_for_report" value="<?php echo $_SESSION['emp_number'] ; ?>" style="display:none"/>
<input type="text" name="txt_emp_role_for_report" id="txt_emp_role_for_report" value="<?php echo $_SESSION['user_role'] ; ?>" style="display:none"/>

<table width="950"><tr>
<td colspan=""><b>Commitment Date</b></td>
<td>
<select name="txt_commitment_date" id="txt_commitment_date" style="width:110px" onchange="daily_recovery_register_dashboard_search(this.value)">
<option value='all'>All</option>
<?php

if($_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' ||  $_SESSION['user_role'] == 'General Manager')
{
	
	$sq_commitment_date = mysql_query("select distinct commetment_date from commitment_of_daily_recovery_register_details where commetment_date!='0000-00-00'");
	while($row_commitment_date = mysql_fetch_assoc($sq_commitment_date))
	{  
	  $commitment_date = dateconvert($row_commitment_date['commetment_date']);
	  echo "<option value='$row_commitment_date[commetment_date]'>$commitment_date</option>";
	}
}
else
{
	$sq_commitment_date_login = mysql_query("select drr_no from daily_recovery_register where assigned_to = '$_SESSION[emp_number]'");
	while($row_commitment_date_login = mysql_fetch_assoc($sq_commitment_date_login))
	{
		$sq_commitment_date = mysql_query("select distinct commetment_date from commitment_of_daily_recovery_register_details where drr_no ='$row_commitment_date_login[drr_no]' and commetment_date != '0000-00-00'");
		while($row_commitment_date = mysql_fetch_assoc($sq_commitment_date))
		{  
		  $commitment_date = dateconvert($row_commitment_date['commetment_date']);
		  echo "<option value='$row_commitment_date[commetment_date]'>$commitment_date</option>";
		}
	}

}
?>
</select>




</td>

<td><b>Client Name</td><td colspan=""><select name="cmb_client_name" id="cmb_client_name" style="width:115px" onchange="daily_recovery_register_dashboard_search(this.value)">
<option value='all'>All</option>
<?php
if($_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' ||  $_SESSION['user_role'] == 'General Manager')
{
	$sq_name = mysql_query("select distinct(client_supplier_vendor_name) from commitment_of_daily_recovery_register_details");
	while($row_cust_code = mysql_fetch_assoc($sq_name))
	{
	  $sq_client_name = mysql_query("select cust_name,cust_code from customer_master where cust_code = '$row_cust_code[client_supplier_vendor_name]'");
	  $row_name = mysql_fetch_assoc($sq_client_name);
	  echo "<option value='$row_name[cust_code]'>$row_name[cust_name]</option>";
	}
}
else
{
   $sq_client_name_login = mysql_query("select distinct client_supplier_vendor_name from daily_recovery_register, commitment_of_daily_recovery_register_details where daily_recovery_register.assigned_to = '$_SESSION[emp_number]' and commitment_of_daily_recovery_register_details.drr_no=daily_recovery_register.drr_no");
   /* $sq_client_name_login = mysql_query("select drr_no from daily_recovery_register where assigned_to = '$_SESSION[emp_number]'");
	while($row_client_name_login = mysql_fetch_assoc($sq_client_name_login))
	{
	$sq_name = mysql_query("select distinct(client_supplier_vendor_name) from commitment_of_daily_recovery_register_details where drr_no ='$row_client_name_login[drr_no]'");*/
		while($row_cust_code = mysql_fetch_assoc($sq_client_name_login))
		{
		  $sq_client_name = mysql_query("select cust_code,cust_name from customer_master where cust_code = '$row_cust_code[client_supplier_vendor_name]'");
		  $row_name = mysql_fetch_assoc($sq_client_name);
		  echo "<option value='$row_name[cust_code]'>$row_name[cust_name]</option>";
		}
//	}
}


?>
</select></td> 

<td><input type="submit" name="btn_daily_recovery_dashboard_print" id="btn_daily_recovery_dashboard_print" value="Print" /></td>
</tr>

<tr>
<td><b>Incentive Percentage</b></td>
<td colspan="">
<select name="cmb_incentive_percentage" id="cmb_incentive_percentage" style="width:50px" onchange="daily_recovery_register_dashboard_search(this.value)">
<option value='all'>All</option>
<option value='01'>01</option>
<option value='0.5'>0.5</option>
<option value='0'>0</option>
</select>
</td>


<td><b>Amount Outstanding</b></td>
<td colspan="2">
<select name="cmb_amount_outstanding" id="cmb_amount_outstanding" style="width:115px" onchange="daily_recovery_register_dashboard_search(this.value)">
<option value='all'>All</option>
<option value='0'>0 TO 100</option>
<option value='1'>101 TO 10000</option>
<option value='2'>10001 TO 25000</option>
<option value='3'>25001 TO 50000</option>
<option value='4'>50001 TO 100000</option>
<option value='5'>100001 TO 200000</option>
<option value='6'>200001 AND ABOVE</option>
</select>
</td>
</tr>
<tr><td><b>Assigned To</b></td><td>

<?php
if($_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' ||  $_SESSION['user_role'] == 'General Manager')
{
?>
<select name="cmb_assinged_to" id="cmb_assinged_to" style="width:115px" onchange="daily_recovery_register_dashboard_search(this.value)">
<option  value='all'>All</option>
<?php
	$sq_assigned_to = mysql_query("select distinct(assigned_to) from daily_recovery_register");
	while($row_assigned_to = mysql_fetch_assoc($sq_assigned_to))
	{
	  $sq_emp_name = mysql_query("select emp_name,emp_no from emp where emp_no = '$row_assigned_to[assigned_to]'");
	  $row_emp_name = mysql_fetch_assoc($sq_emp_name);
	  echo "<option value='$row_emp_name[emp_no]'>$row_emp_name[emp_name]</option>";
	}
}
else
{
?>
<input type="text" name="cmb_assinged_to_report" id="cmb_assinged_to_report" value="<?php echo $_SESSION['emp_number']; ?>" style="display:none"/>
<select name="cmb_assinged_to" id="cmb_assinged_to" style="width:115px" onchange="daily_recovery_register_dashboard_search(this.value)" disabled="disabled">
<!--for report -->
<?php
    $sq_assigned_to = mysql_query("select distinct(assigned_to) from daily_recovery_register where assigned_to = '$_SESSION[emp_number]'");
	while($row_assigned_to = mysql_fetch_assoc($sq_assigned_to))
	{
	  $sq_emp_name = mysql_query("select emp_name,emp_no from emp where emp_no = '$row_assigned_to[assigned_to]'");
	  $row_emp_name = mysql_fetch_assoc($sq_emp_name);
	  echo "<option selected='selected' value='$row_emp_name[emp_no]'>$row_emp_name[emp_name]</option>";
	}
}


?>
</select>


</td>


<td><b>Status</b></td><td colspan="2">

<?php
if($_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' ||  $_SESSION['user_role'] == 'General Manager')
{
?>
<select name="cmb_status" id="cmb_status" style="width:115px" onchange="daily_recovery_register_dashboard_search(this.value)">
<option  value='all'>All</option>
<?php
	$sq_status = mysql_query("select distinct(status) from daily_recovery_register where status!=''");
	while($row_status = mysql_fetch_assoc($sq_status))
	{
	  echo "<option value='$row_status[status]'>$row_status[status]</option>";
	  //echo "<option value='$row_status[generic_status]'>$row_status[generic_status]</option>";
	}
	
	$sq_generic_status = mysql_query("select distinct(generic_status) from daily_recovery_register where generic_status!=''");
	while($row_generic_status = mysql_fetch_assoc($sq_generic_status))
	{
	  //echo "<option value='$row_status[status]'>$row_status[status]</option>";
	  echo "<option value='$row_generic_status[generic_status]'>$row_generic_status[generic_status]</option>";
	}
}
else
{
?>
<select name="cmb_status" id="cmb_status" style="width:115px" onchange="daily_recovery_register_dashboard_search(this.value)">
<option  value='all'>All</option>
<?php
    $sq_status = mysql_query("select distinct(status) from daily_recovery_register where assigned_to = '$_SESSION[emp_number]' and status!=''");
	while($row_status = mysql_fetch_assoc($sq_status))
	{
	  echo "<option value='$row_status[status]'>$row_status[status]</option>";
	  //echo "<option value='$row_status[generic_status]'>$row_status[generic_status]</option>";
	}
	
	$sq_generic_status = mysql_query("select distinct(generic_status) from daily_recovery_register where assigned_to = '$_SESSION[emp_number]' and generic_status!=''");
	while($row_generic_status = mysql_fetch_assoc($sq_generic_status))
	{
	  //echo "<option value='$row_status[status]'>$row_status[status]</option>";
	  echo "<option value='$row_generic_status[generic_status]'>$row_generic_status[generic_status]</option>";
	}
}


?>
</select></td>
</tr>

<tr>
<td><b>Creation From Date</b></td><td>
<select style="width:120px" name="cmb_from_date" id="cmb_from_date" onchange="daily_recovery_register_dashboard_search(this.value)">
<option value='all'>--All--</option>
<?php
$today_date = date('Y-m-d');
echo "<option value='$today_date' selected='selected'>".date('d-m-Y')."</option>";

$sq= "select distinct date from daily_recovery_register order by date desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
echo "<option value='$r[date]'>".dateconvert($r['date'])."</option>";
}

?>
</select>
</td><td>
<b> Creation To Date</b></td><td colspan="2">
<select style="width:120px" name="cmb_to_date" id="cmb_to_date" onchange="daily_recovery_register_dashboard_search(this.value)">
<option  value='all'>All</option>
<?php $today_date = date('Y-m-d');

echo "<option value='$today_date' selected='selected'>".date('d-m-Y')."</option>";
$sq= "select distinct date from daily_recovery_register order by date desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
if($r['date'] != $today_date)
{
echo "<option value='$r[date]'>".dateconvert($r['date'])."</option>";
}
}

?>

</select>
</td></tr>

</table>
</form>


<table width="950">
<tr><td colspan="12"><b><center>Daily Working Register</center></b></td></tr>

<?php
echo '<tr>'.'<th width="29">'."".'</th>'.'<th width="46">'."Form No.".'</th>'.'<th width="157">'."Client Name".'</th>'.'<th width="56">'."Amount Out-<br>standing".'</th>'.'<th width="56">'."Net Amount".'</th>'.'<th width="55">'."Amount Recov.".'</th>'.'<th width="67">'."Commit. Date".'</th>'.'<th width="27">'."Incen.".'</th>'.'<th width="72">'."Status".'</th>'.'<th width="69">'."Remark".'</th>'.'<th width="60">'."Created Date".'</th>'.'<th width="">'."Assigned To".'</th>'.'</tr>';
?></table>
		
<div style="overflow:auto" class="table">																
<table id="tblDisplay" width="950">																
<tbody>
<?php

//////////////////////dateconvert////////////////////////////////////////////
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

////////////////////////////////////////////////////////////////////////////////
$total_form =0;
$total_number_of_client = 0 ;
$total_amount_recovered = 0 ;
$total_incentative = 0 ;
$total_amount_outstanding = 0 ;
$total_net_amount = 0 ;
$current_date = date('Y-m-d');
///////////////////////////////////

// for today record first
if($_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' ||  $_SESSION['user_role'] == 'General Manager')
{

$sq_total_form = mysql_query("select count(*) from daily_recovery_register where date='$current_date'");
$res_form = mysql_fetch_assoc($sq_total_form);
$total_form = $res_form['count(*)'];

$sq_name = mysql_query("select client_supplier_vendor_name,amount_recovered,amount_outstanding,drr_no,commetment_date,incentative,net_amount,remark from commitment_of_daily_recovery_register_details order by commetment_date");


	while($row_cust_code = mysql_fetch_assoc($sq_name))
	{		
	    $sq_register = mysql_query("select status,generic_status,date,assigned_to from daily_recovery_register where drr_no='$row_cust_code[drr_no]' and date='$current_date'");
		while($row_register = mysql_fetch_assoc($sq_register))
		{				
	  	$sq_client_name = mysql_query("select cust_name,cust_code from customer_master where cust_code = '$row_cust_code[client_supplier_vendor_name]'");
	 	$row_name = mysql_fetch_assoc($sq_client_name);
		
		$sq_assigned_to = mysql_query("select emp_no,emp_name from emp where emp_no = '$row_register[assigned_to]'");
	 	$row_assigned_to = mysql_fetch_assoc($sq_assigned_to);

			if($row_register['generic_status']!='')
			{	
		echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row_cust_code['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row_cust_code['drr_no'].'</td>'.'<td width="185">'.$row_name['cust_name'].'</td>'.'<td width="70"><center>'.$row_cust_code['amount_outstanding'].'</center></td>'.'<td width="70"><center>'.$row_cust_code['net_amount'].'</center></td><td width="70"><center>'.$row_cust_code['amount_recovered'].'</center></td>'.'<td width="89">'.dateconvert($row_cust_code['commetment_date']).'</td>'.'<td width="50"><center>'.$row_cust_code['incentative'].'</center></td>'.'<td width="90">'.$row_register['generic_status'].'</td>'.'<td width="60"><center>'.$row_cust_code['remark'].'</center></td>'.'<td width="80">'.dateconvert($row_register['date']).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';
			 }
			 else
			 {		
		echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row_cust_code['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row_cust_code['drr_no'].'</td>'.'<td width="185">'.$row_name['cust_name'].'</td>'.'<td width="70"><center>'.$row_cust_code['amount_outstanding'].'</center></td><td width="70"><center>'.$row_cust_code['net_amount'].'</center></td>'.'<td width="70"><center>'.$row_cust_code['amount_recovered'].'</center></td>'.'<td width="89">'.dateconvert($row_cust_code['commetment_date']).'</td>'.'<td width="50"><center>'.$row_cust_code['incentative'].'</center></td>'.'<td width="90">'.$row_register['status'].'</td>'.'<td width="60"><center>'.$row_cust_code['remark'].'</center></td>'.'<td width="80">'.dateconvert($row_register['date']).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';
			}
		$total_number_of_client++;	
		$total_amount_recovered += $row_cust_code['amount_recovered'];
		$total_amount_outstanding += $row_cust_code['amount_outstanding'];
		$total_incentative += $row_cust_code['incentative'];
		$total_net_amount += $row_cust_code['net_amount'];
	   	}
	   
	}
	echo '<tr><td><center><b>Total</td><td><center><b>'.$total_form.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.$total_amount_outstanding.'</center></b></td><td><center><b>'.$total_net_amount.'</center></b></td><td><center><b>'.$total_amount_recovered.'</center></b></td><td><center>-</center></td><td><center><b>'.$total_incentative.'</center></b></td><td><center>-</center></td><td><center>-</center></td><td><center>-</center></td><td><center>-</center></td><td><center>-</center></td></tr>';
}
else
{
$sq_total_form = mysql_query("select count(*) from daily_recovery_register where assigned_to = '$_SESSION[emp_number]' and date='$current_date'");
$res_form = mysql_fetch_assoc($sq_total_form);
$total_form = $res_form['count(*)'];

$sq_name = mysql_query("select client_supplier_vendor_name,amount_recovered,amount_outstanding,drr_no,commetment_date,incentative,net_amount,remark from commitment_of_daily_recovery_register_details order by commetment_date");


	while($row_cust_code = mysql_fetch_assoc($sq_name))
	{		
	    $sq_register = mysql_query("select status,generic_status,date,assigned_to from daily_recovery_register where drr_no='$row_cust_code[drr_no]' and assigned_to = '$_SESSION[emp_number]'");
		while($row_register = mysql_fetch_assoc($sq_register))
		{				
	  	$sq_client_name = mysql_query("select cust_name,cust_code from customer_master where cust_code = '$row_cust_code[client_supplier_vendor_name]'");
	 	$row_name = mysql_fetch_assoc($sq_client_name);
		
		$sq_assigned_to = mysql_query("select emp_no,emp_name from emp where emp_no = '$row_register[assigned_to]'");
	 	$row_assigned_to = mysql_fetch_assoc($sq_assigned_to);
		
		if($row_register['generic_status']!='')
		{			
	echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row_cust_code['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row_cust_code['drr_no'].'</td>'.'<td width="167">'.$row_name['cust_name'].'</td>'.'<td width="66"><center>'.$row_cust_code['amount_outstanding'].'</center></td><td width="66"><center>'.$row_cust_code['net_amount'].'</center></td>'.'<td width="66"><center>'.$row_cust_code['amount_recovered'].'</center></td>'.'<td width="77">'.dateconvert($row_cust_code['commetment_date']).'</td>'.'<td width="48"><center>'.$row_cust_code['incentative'].'</center></td>'.'<td width="82">'.$row_register['generic_status'].'</td>'.'<td width="79"><center>'.$row_cust_code['remark'].'</center></td>'.'<td width="70">'.dateconvert($row_register['date']).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';	
				
	    }
		 else
		 {	
		echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row_cust_code['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row_cust_code['drr_no'].'</td>'.'<td width="167">'.$row_name['cust_name'].'</td>'.'<td width="66"><center>'.$row_cust_code['amount_outstanding'].'</center></td><td width="66"><center>'.$row_cust_code['net_amount'].'</center></td>'.'<td width="66"><center>'.$row_cust_code['amount_recovered'].'</center></td>'.'<td width="77">'.dateconvert($row_cust_code['commetment_date']).'</td>'.'<td width="48"><center>'.$row_cust_code['incentative'].'</center></td>'.'<td width="82">'.$row_register['status'].'</td>'.'<td width="79"><center>'.$row_cust_code['remark'].'</center></td>'.'<td width="70">'.dateconvert($row_register['date']).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';	
	    }
	
		$total_number_of_client++;	
		$total_amount_recovered += $row_cust_code['amount_recovered'];
		$total_amount_outstanding += $row_cust_code['amount_outstanding'];
		$total_incentative += $row_cust_code['incentative'];
		$total_net_amount += $row_cust_code['net_amount'];
	   	}
	   
	}
	
echo '<tr><td><center><b>Total</td><td><center><b>'.$total_form.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.$total_amount_outstanding.'</center></b></td><td><center><b>'.$total_net_amount.'</center></b></td><td><center><b>'.$total_amount_recovered.'</center></b></td><td><center>-</center></td><td><center><b>'.$total_incentative.'</center></b></td><td><center>-</center></td><td><center>-</center></td><td><center>-</center><td><center>-</center></td></td></tr>';
}

?>

</tbody>
</table>

</div>

<br /><br />

<!--table for display details  -->
<table border='0' id="tblDisplay1" width="950" align="center">
<tbody>
</tbody>

</table>
															
<b><center><div id="error"></div></center></b>
<script src="../js/jquery-1.4.js" type="text/javascript"></script>
<script src="../js/ajax.js" type="text/javascript"></script>
<script type="text/javascript">//<![AVI[
      Calendar.setup({
        inputField : "txt_commitment_date",
        trigger    : "commitment_date",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
      });
	  </script>
      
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
