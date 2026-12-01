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
xmlhttp.open("GET","show_petty_cash_dashboard_details.php?id="+str,true);
xmlhttp.send();
}

function petty_cash_dashboard_search(id)
{
	str1 = document.getElementById("cmb_client_name").value;
	str2 = document.getElementById("cmb_created_by").value;
	str3 = document.getElementById("cmb_status").value;
	/*str4 = document.getElementById("cmb_closing_balance").value;
	str5 = document.getElementById("cmb_travelling_amount").value;
	str6 = document.getElementById("cmb_total_food_allowances").value;*/
	
	str7 = document.getElementById("cmb_sub_other_expences").value;
	
    str8 = document.getElementById("cmb_from_date").value;
	str9 = document.getElementById("cmb_to_date").value;
	   
   var FromDt = document.getElementById("cmb_from_date").value;
   var ToDt = document.getElementById("cmb_to_date").value;
   
   var allowances_amounts = document.getElementById("cmb_allowances_amounts").value;
   var type_of_expences = document.getElementById("cmb_type_of_expences").value;
   
   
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
	xmlhttp.open("GET","petty_cash_dashboard_search.php?id1="+str1+"&id2="+str2+"&id3="+str3/*+"&id4="+str4+"&id5="+str5+"&id6="+str6*/+"&id7="+str7+"&id8="+str8+"&id9="+str9+"&id10="+allowances_amounts+"&id11="+type_of_expences,true);
	xmlhttp.send();
}

//////////////////////to enable cmb////////////////////////////
function to_enable_sub_other_expences(id)
{
		   
   var sub_other_expences = document.getElementById('cmb_type_of_expences').value;
   
   
   if(sub_other_expences == 03)
   {
   	  document.getElementById('cmb_sub_other_expences').disabled = false;  
   }
   else
   {
      document.getElementById('cmb_sub_other_expences').disabled = true;  
   }
   
}

/////////////////////////////////////////////////////////////////////////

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
    <title>PETTY CASH CUM DAILY RECOVERY REGISTER</title>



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
<tr><td colspan="3"><h2><center>PETTY CASH CUM DAILY RECOVERY REGISTER</center></h2><center><a href="createclient.php"><p align="center" style="color:#A23C0B"><b>Home</b></p></a></center></td></tr>
</table>
								
<form action="../report/daily_recovery_dashboard_print.php" name="frm_daily_recovery_register_dashboard" method="post" target="_blank">	
<input type="text" name="txt_emp_no_for_report" id="txt_emp_no_for_report" value="<?php echo $_SESSION['emp_number'] ; ?>" style="display:none"/>
<input type="text" name="txt_emp_role_for_report" id="txt_emp_role_for_report" value="<?php echo $_SESSION['user_role'] ; ?>" style="display:none"/>


<table width="950"><tr>
<td><b>Client Name</td><td colspan=""><select name="cmb_client_name" id="cmb_client_name" style="width:115px" onchange="petty_cash_dashboard_search(this.value)">
<option value='all'>All</option>
<?php
if($_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' ||  $_SESSION['user_role'] == 'General Manager' || $_SESSION['user_role'] == 'Cashier')
{
	$sq_name = mysql_query("select distinct(client_supplier_vendor_name) from petty_cash_daily_recovery_register_client_name");
	while($row_cust_code = mysql_fetch_assoc($sq_name))
	{
	  $sq_client_name = mysql_query("select cust_name,cust_code from customer_master where cust_code = '$row_cust_code[client_supplier_vendor_name]'");
	  $row_name = mysql_fetch_assoc($sq_client_name);
	  echo "<option value='$row_name[cust_code]'>$row_name[cust_name]</option>";
	}
}
else
{
   $sq_client_name_login = mysql_query("select distinct client_supplier_vendor_name from petty_cash_daily_recovery_register_client_name, petty_cash_cum_daily_recovery_register where petty_cash_cum_daily_recovery_register.created_by = '$_SESSION[emp_number]' and petty_cash_daily_recovery_register_client_name.pccdrr_no=petty_cash_cum_daily_recovery_register.pccdrr_no");

		while($row_cust_code = mysql_fetch_assoc($sq_client_name_login))
		{
		  $sq_client_name = mysql_query("select cust_code,cust_name from customer_master where cust_code = '$row_cust_code[client_supplier_vendor_name]'");
		  $row_name = mysql_fetch_assoc($sq_client_name);
		  echo "<option value='$row_name[cust_code]'>$row_name[cust_name]</option>";
		}
}


?>
</select></td> 


<td><b>Created By</b></td><td>

<?php
if($_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'General Manager' || $_SESSION['user_role'] == 'Cashier')
{
?>
<select name="cmb_created_by" id="cmb_created_by" style="width:115px" onchange="petty_cash_dashboard_search(this.value)">
<option  value='all'>All</option>
<?php
	$sq_created = mysql_query("select distinct(created_by) from petty_cash_cum_daily_recovery_register");
	while($row_created_by = mysql_fetch_assoc($sq_created))
	{
	  $sq_emp_name = mysql_query("select emp_name,emp_no from emp where emp_no = '$row_created_by[created_by]' and status != 'disabled'");
	  $row_emp_name = mysql_fetch_assoc($sq_emp_name);
	  if ($row_emp_name[emp_name])
	  echo "<option value='$row_emp_name[emp_no]'>$row_emp_name[emp_name]</option>";
	}
}
else
{
?>
<select name="cmb_created_by" id="cmb_created_by" style="width:115px" onchange="petty_cash_dashboard_search(this.value)" disabled="disabled">
<!--for report -->
<?php
    $sq_created = mysql_query("select distinct(created_by) from petty_cash_cum_daily_recovery_register where created_by = '$_SESSION[emp_number]'");
	while($row_created_by = mysql_fetch_assoc($sq_created))
	{
	  $sq_emp_name = mysql_query("select emp_name,emp_no from emp where emp_no = '$row_created_by[created_by]' and status != 'disabled'");
	  $row_emp_name = mysql_fetch_assoc($sq_emp_name);
	  if ($row_emp_name[emp_name])
	  echo "<option selected='selected' value='$row_emp_name[emp_no]'>$row_emp_name[emp_name]</option>";
	}
}


?>
</select>
</td></tr>


<!--tr><td><b>Closing Balance</b></td><td>
<select name="cmb_closing_balance" id="cmb_closing_balance" style="width:115px" onchange="petty_cash_dashboard_search(this.value)">
<option value='all'>All</option>
<option value='0'>0</option>
<option value='1'>1 TO 100</option>
<option value='2'>100 TO 250</option>
<option value='3'>250 TO 500</option>
<option value='4'>500 AND ABOVE</option>
</select>
</td>


<td><b> Total Travelling Amount</b></td><td>
<select name="cmb_travelling_amount" id="cmb_travelling_amount" style="width:115px" onchange="petty_cash_dashboard_search(this.value)">
<option value='all'>All</option>
<option value='0'>0</option>
<option value='1'>1 TO 100</option>
<option value='2'>100 TO 250</option>
<option value='3'>250 TO 500</option>
<option value='4'>500 AND ABOVE</option>
</select>
</td></tr>


<tr><td><b>Total Food Allowances</b></td><td>
<select name="cmb_total_food_allowances" id="cmb_total_food_allowances" style="width:115px" onchange="petty_cash_dashboard_search(this.value)">
<option value='all'>All</option>
<option value='0'>0</option>
<option value='1'>1 TO 100</option>
<option value='2'>100 TO 250</option>
<option value='3'>250 TO 500</option>
<option value='4'>500 AND ABOVE</option>
</select></td>


<td><b>Total Other Expences</b></td><td>
<select name="cmb_total_other_expences" id="cmb_total_other_expences" style="width:115px" onchange="petty_cash_dashboard_search(this.value)">
<option value='all'>All</option>
<option value='0'>0</option>
<option value='1'>1 TO 100</option>
<option value='2'>100 TO 250</option>
<option value='3'>250 TO 500</option>
<option value='4'>500 AND ABOVE</option>
</select>
</td>
</tr-->


<tr>
<td><b>From Date Of Event</b></td><td>
<select style="width:115px" name="cmb_from_date" id="cmb_from_date" onchange="petty_cash_dashboard_search(this.value)">
<option value='all'>All</option>
<?php
//$today_date = date('Y-m-d');
//echo "<option value='$today_date' selected='selected'>".date('d-m-Y')."</option>";

$sq= "select distinct date_of_event from petty_cash_cum_daily_recovery_register order by date_of_event desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
	echo "<option value='$r[date_of_event]'>".dateconvert($r['date_of_event'])."</option>";
}

?>
</select>
</td><td>
<b>To Date Of Event</b></td><td>
<select style="width:115px" name="cmb_to_date" id="cmb_to_date" onchange="petty_cash_dashboard_search(this.value)">
<option  value='all'>All</option>
<?php 
//$today_date = date('Y-m-d');
//echo "<option value='$today_date' selected='selected'>".date('d-m-Y')."</option>";
$sq= "select distinct date_of_event from petty_cash_cum_daily_recovery_register order by date_of_event desc";
$result = mysql_query($sq);
while($r = mysql_fetch_array($result)) 
{
	echo "<option value='$r[date_of_event]'>".dateconvert($r['date_of_event'])."</option>";
}

?>

</select>
</td></tr>

<tr><td><b>Type Of Expenses</b></td><td>
<select name="cmb_type_of_expences" id="cmb_type_of_expences" style="width:115px" onchange="petty_cash_dashboard_search(this.value);to_enable_sub_other_expences(this.value);">
<option value='all'>All</option>
<option value='01'>SANCTIONED TRAVELLING AMOUNT</option>
<option value='02'>SANCTIONED FOOD ALLOWANCE</option>
<option value='03'>SANCTIONED OTHER EXPENSE</option>
</select></td>

<td><b>Sub Expenses</b></td><td>
<select name="cmb_sub_other_expences" id="cmb_sub_other_expences" style="width:115px" onchange="petty_cash_dashboard_search(this.value)" disabled="disabled">
<option value='all'>All</option>
<option value="POOJA EXPENSES">POOJA EXPENSES</option>
<option value="PRINTING AND STATIONERY">PRINTING AND STATIONERY</option>
<option value="REPAIRS AND MAINTAINENCE">REPAIRS AND MAINTAINENCE</option>
<option value="STAFF WELFARE">STAFF WELFARE</option>
<option value="POSTAGE AND TELEPHONE">POSTAGE AND TELEPHONE</option>
<option value="VEHICAL REPAIRS AND MAITAINENCE">VEHICAL REPAIRS AND MAITAINENCE</option>
<option value="OFFICE EXPENSES">OFFICE EXPENSES</option>
</select>
</td>
</tr>

<tr>

<td><b>Amounts<font size="-6"> (Allowances <br />Trav. Amount/Food Allow.<br />/General Exp.)</font></b></td><td>
<select name="cmb_allowances_amounts" id="cmb_allowances_amounts" style="width:115px" onchange="petty_cash_dashboard_search(this.value)">
<option value='all'>All</option>
<option value='0'>0</option>
<option value='1'>1 TO 100</option>
<option value='2'>100 TO 250</option>
<option value='3'>250 TO 500</option>
<option value='4'>500 AND ABOVE</option>
</select>
</td>
<td><b>Status</b></td><td>
<?php
if($_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'General Manager' || $_SESSION['user_role'] == 'Cashier')
{
?>
<select name="cmb_status" id="cmb_status" style="width:115px" onchange="petty_cash_dashboard_search(this.value)">
<option  value='all'>All</option>
<?php
	$sq_status = mysql_query("select distinct(status) from petty_cash_cum_daily_recovery_register");
	while($row_status = mysql_fetch_assoc($sq_status))
	{
	  echo "<option value='$row_status[status]'>$row_status[status]</option>";
	  //echo "<option value='$row_status[generic_status]'>$row_status[generic_status]</option>";
	}	
}
else
{
?>

<select name="cmb_status" id="cmb_status" style="width:115px" onchange="petty_cash_dashboard_search(this.value)">
<option  value='all'>All</option>
<?php
    $sq_status = mysql_query("select distinct(status) from petty_cash_cum_daily_recovery_register where created_by = '$_SESSION[emp_number]'");
	while($row_status = mysql_fetch_assoc($sq_status))
	{
	  echo "<option value='$row_status[status]'>$row_status[status]</option>";	  
	}
}


?>
</select></td>
</tr>
</table>
</form>

<table width="950">

<?php
//echo '<tr>'.'<th width="29">'."".'</th>'.'<th width="40">'."Form No.".'</th>'.'<th width="170">'."Client Name".'</th>'.'<th width="40">'."Diff. in KMS".'</th>'.'<th width="40">'."Rate Appl-<br>icable".'</th>'.'<th width="60">'."Date <br>Of Event".'</th>'.'<th width="54">'."Total <br>Travell. Amount".'</th>'.'<th width="63">'."Total Petty <br>Cash Expenses".'</th>'.'<th width="40">'."Total <br>Disall.".'</th>'.'<th width="53">'."Total <br>Amount Sanction".'</th>'.'<th width="69">'."Created By".'</th>'.'<th width="40">'."Total Other Rece.".'</th>'.'<th width="">'."Status".'</th>'.'</tr>';

echo '<tr>'.'<th width="29">'."".'</th>'.'<th width="40">'."Form No.".'</th>'.'<th width="170">'."Client Name".'</th>'.'<th width="60">'."Date Of Event".'</th>'.'<th width="100">'."Allow. Travell. Amount".'</th>'.'<th width="50">'."Food Allowance".'</th>'.'<th width="100">'."Allow. In General Expen.".'</th>'.'<th width="50">'."Total Receipts".'</th>'.'<th width="100">'."Created By".'</th>'.'<th width="79">'."Status".'</th>'.'</tr>';

?></table>
		
<div style="overflow:auto" class="table">																
<table id="tblDisplay" width="950">																
<tbody>
<?php
$total_form =0;
$total_number_of_client = 0 ;
$total_amount_recovered = 0 ;
$total_incentative = 0 ;
$total_amount_outstanding = 0 ;
$total_net_amount = 0 ;
$current_date = date('Y-m-d');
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

// for today record first
if($_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'General Manager' || $_SESSION['user_role'] == 'Cashier')
{
$total_form = 0;
$if_total_sanctioned_amount = 0;
$if_total_other_receipts = 0;
$if_net_amount = 0;

$total_allowances_travelling_amount = 0;
$total_allowances_food = 0;
$total_allowances_general_expen = 0;
$total_number_of_client = 0;
//$total_other_recipts = 0;

$sq_total_form = mysql_query("select total_disallowance,total_other_receipts,disallowance_in_travellomg_amount,disallowance_in_food_allowance,disallowance_in_general_expenses from petty_cash_cum_daily_recovery_register");
while($res_form = mysql_fetch_assoc($sq_total_form))
{
    $total_form++;
    $if_total_other_receipts +=$res_form['total_other_receipts'];
	$if_total_sanctioned_amount +=$res_form['total_disallowance'];
	
	$total_allowances_travelling_amount +=$res_form['disallowance_in_travellomg_amount'];
	$total_allowances_food +=$res_form['disallowance_in_food_allowance'];
	$total_allowances_general_expen +=$res_form['disallowance_in_general_expenses'];
		
}


////////////////////////////////////////////for loop for total client//////////////////

$sq_for_find_total_clients = mysql_query("select distinct(client_supplier_vendor_name) from petty_cash_daily_recovery_register_client_name");
for($count = 0 ;$row_cust_code = mysql_fetch_assoc($sq_for_find_total_clients);$count++)
{
	$total_number_of_client++;		
}

///////////////////////////////////////////////////////////////////////////////////////

if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; }; 
$start_from = ($page-1) * 100; 


$sq_name = mysql_query("select pccdrr_no,client_supplier_vendor_name,contact_number from petty_cash_daily_recovery_register_client_name order by pccdrr_no LIMIT $start_from, 100");

	while($row_cust_code = mysql_fetch_assoc($sq_name))
	{		
	    $sq_register = mysql_query("select created_by,date_of_event,disallowance_in_travellomg_amount,disallowance_in_food_allowance,disallowance_in_general_expenses,total_other_receipts,status  from petty_cash_cum_daily_recovery_register where pccdrr_no='$row_cust_code[pccdrr_no]'");
		while($row_register = mysql_fetch_assoc($sq_register))
		{				
	  	$sq_client_name = mysql_query("select cust_name,cust_code from customer_master where cust_code = '$row_cust_code[client_supplier_vendor_name]'");
	 	$row_name = mysql_fetch_assoc($sq_client_name);
		
		$sq_created_by = mysql_query("select emp_no,emp_name from emp where emp_no = '$row_register[created_by]'");
	 	$row_created_by = mysql_fetch_assoc($sq_created_by);

       echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row_cust_code['pccdrr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="50">'.$row_cust_code['pccdrr_no'].'</td>'.'<td width="180">'.$row_name['cust_name'].'</td>'.'<td width="72"><center>'.dateconvert($row_register['date_of_event']).'</center></td>'.'</center></td><td width="110"><center>'.$row_register['disallowance_in_travellomg_amount'].'</center></td>'.'<td width="75"><center>'.$row_register['disallowance_in_food_allowance'].'</center></td>'.'<td width="110"><center>'.$row_register['disallowance_in_general_expenses'].'</center></td>'.'<td width="65"><center>'.$row_register['total_other_receipts'].'<td width="112">'.$row_created_by['emp_name'].'</td>'.'<td width="">'.$row_register['status'].'</td>'.'</tr>';    			               
	   	}
		
	}
	//echo "<tr><td colspan='13'><center><b>Total Form: ".$total_form."</td></tr>";	
	$if_net_amount = $if_total_other_receipts - $if_total_sanctioned_amount ;
	//echo "<tr><td colspan='13'><center>Total Form: <b>".$total_form."</b>  Total of sanctioned amount: <b>".$if_total_sanctioned_amount."</b>  Total of other receipts amount: <b>".$if_total_other_receipts."</b>  Net amount: <b>".$if_net_amount."</b></td></tr>";	
	echo '<tr><td><center><b>Total</td><td><center><b>'.$total_form.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.'-'.'</center></b></td><td><center><b>'.$total_allowances_travelling_amount.'</center></b></td><td><center><b>'.$total_allowances_food.'</center></b></td><td><center><b>'.$total_allowances_general_expen.'</b></center></td><td><center><b>'.$if_total_other_receipts.'</center></b></td><td><center>-</center></td><td><center>-</center></td></tr>';	
	echo "<tr><td colspan='13'><center>Total of sanctioned amount: <b>".$if_total_sanctioned_amount."</b>  Total of other receipts amount: <b>".$if_total_other_receipts."</b>  Net amount: <b>".$if_net_amount."</b></center></td></tr>";		
		
}

else
{

$total_form = 0;
$if_total_sanctioned_amount = 0;
$if_total_other_receipts = 0;
$if_net_amount = 0;

$total_allowances_travelling_amount = 0;
$total_allowances_food = 0;
$total_allowances_general_expen = 0;
$total_number_of_client = 0;
//$total_other_recipts = 0;

$sq_total_form = mysql_query("select total_disallowance,total_other_receipts,disallowance_in_travellomg_amount,disallowance_in_food_allowance,disallowance_in_general_expenses from petty_cash_cum_daily_recovery_register where created_by = '$_SESSION[emp_number]'");
while($res_form = mysql_fetch_assoc($sq_total_form))
{
    $total_form++;
    $if_total_other_receipts +=$res_form['total_other_receipts'];
	$if_total_sanctioned_amount +=$res_form['total_disallowance'];
	
	$total_allowances_travelling_amount +=$res_form['disallowance_in_travellomg_amount'];
	$total_allowances_food +=$res_form['disallowance_in_food_allowance'];
	$total_allowances_general_expen +=$res_form['disallowance_in_general_expenses'];
		
}







/*$else_total_sanctioned_amount = 0;
$else_total_other_receipts = 0;
$else_net_amount = 0;
$total_form = 0;

$sq_total_form = mysql_query("select pccdrr_no,total_sanctioned,total_other_receipts from petty_cash_cum_daily_recovery_register where created_by = '$_SESSION[emp_number]'");
while($res_form = mysql_fetch_assoc($sq_total_form))
{
$total_form++;
$else_total_sanctioned_amount = $res_form['total_sanctioned'];
$else_total_other_receipts = $res_form['total_other_receipts'];
}*/


$sq_name = mysql_query("select pccdrr_no,client_supplier_vendor_name,contact_number from petty_cash_daily_recovery_register_client_name order by sir_no");
	while($row_cust_code = mysql_fetch_assoc($sq_name))
	{		
	    $sq_register = mysql_query("select created_by,date_of_event,disallowance_in_travellomg_amount,disallowance_in_food_allowance,disallowance_in_general_expenses,total_other_receipts,status from petty_cash_cum_daily_recovery_register where pccdrr_no='$row_cust_code[pccdrr_no]' and created_by='$_SESSION[emp_number]'");
		while($row_register = mysql_fetch_assoc($sq_register))
		{				
	  	$sq_client_name = mysql_query("select cust_name,cust_code from customer_master where cust_code = '$row_cust_code[client_supplier_vendor_name]'");
	 	$row_name = mysql_fetch_assoc($sq_client_name);
		$sq_created_by = mysql_query("select emp_no,emp_name from emp where emp_no = '$row_register[created_by]'");
	 	$row_created_by = mysql_fetch_assoc($sq_created_by);
        $date_of_event1 = dateconvert($row_register['date_of_event']);
      	  
	  //echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row_cust_code['pccdrr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="50">'.$row_cust_code['pccdrr_no'].'</td>'.'<td width="180">'.$row_name['cust_name'].'</td>'.'<td width="50"><center>'.$row_register['difference_in_kms'].'</center></td><td width="50"><center>'.$row_register['rate_applicable'].'</center></td>'.'<td width="70"><center>'.dateconvert($row_register['date_of_event']).'</center></td>'.'<td width="65"><center>'.$row_register['total_travelling_amount'].'</center></td>'.'<td width="72"><center>'.$row_register['total_petty_cash_expenses'].'</center></td>'.'<td width="50"><center>'.$row_register['total_disallowance'].'</center></td>'.'<td width="65"><center>'.$row_register['total_sanctioned'].'</center></td>'.'<td width="80">'.$row_created_by['emp_name'].'<td width="50"><center>'.$row_register['total_other_receipts'].'</center></td>'.'<td width="">'.$row_register['status'].'</td>'.'</tr>';
	  
	  echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row_cust_code['pccdrr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="50">'.$row_cust_code['pccdrr_no'].'</td>'.'<td width="180">'.$row_name['cust_name'].'</td>'.'<td width="72"><center>'.dateconvert($row_register['date_of_event']).'</center></td>'.'</center></td><td width="110"><center>'.$row_register['disallowance_in_travellomg_amount'].'</center></td>'.'<td width="75"><center>'.$row_register['disallowance_in_food_allowance'].'</center></td>'.'<td width="110"><center>'.$row_register['disallowance_in_general_expenses'].'</center></td>'.'<td width="65"><center>'.$row_register['total_other_receipts'].'<td width="112">'.$row_created_by['emp_name'].'</td>'.'<td width="">'.$row_register['status'].'</td>'.'</tr>';   
	  
	     //$else_total_other_receipts +=$row_register['total_other_receipts'];
		 //$else_total_sanctioned_amount +=$row_register['total_sanctioned'];
	  
	   	}
	   
	}	
	//echo "<tr><td colspan='13'><center><b>Total Form: ".$total_form."</td></tr>";
	
	$if_net_amount = $if_total_other_receipts - $if_total_sanctioned_amount ;
		//echo "<tr><td colspan='13'><center><b>Total Form: ".$total_form."<br>Total of sanctioned amount: ".$else_total_sanctioned_amount."<br>Total of other receipts amount: ".$else_total_other_receipts."<br>Net amount: ".$else_net_amount."</td></tr>";	
		//echo "<tr><td colspan='13'><center>Total Form: <b>".$total_form."</b>  Total of sanctioned amount: <b>".$else_total_sanctioned_amount."</b>  Total of other receipts amount: <b>".$else_total_other_receipts."</b>  Net amount: <b>".$else_net_amount."</b></td></tr>";	
		
		echo '<tr><td><center><b>Total</td><td><center><b>'.$total_form.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.'-'.'</center></b></td><td><center><b>'.$total_allowances_travelling_amount.'</center></b></td><td><center><b>'.$total_allowances_food.'</center></b></td><td><center><b>'.$total_allowances_general_expen.'</b></center></td><td><center><b>'.$if_total_other_receipts.'</center></b></td><td><center>-</center></td><td><center>-</center></td></tr>';
	echo "<tr><td colspan='13'><center>Total of sanctioned amount: <b>".$if_total_sanctioned_amount."</b>  Total of other receipts amount: <b>".$if_total_other_receipts."</b>  Net amount: <b>".$if_net_amount."</b></center></td></tr>";	
			


}

?>

</tbody>
</table>

<?php
$sql = "SELECT COUNT(pccdrr_no) FROM petty_cash_daily_recovery_register_client_name"; 
$rs_result = mysql_query($sql); 
$row = mysql_fetch_row($rs_result); 
$total_records = $row[0]; 
$total_pages = ceil($total_records / 100); 
  
for ($i=1; $i<=$total_pages; $i++) { 
            echo "<a href='petty_cash_daily_dashoboard.php?page=".$i."'>".$i."</a> "; 
}; 
?>


</div>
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
