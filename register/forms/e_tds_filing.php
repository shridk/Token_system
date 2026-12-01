<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">

function dispaly_bank_details()
{

for (var i=0; i < document.frm_e_tds_filing.rdb_details_of_tds_payment_made.length; i++)
{
 if(document.frm_e_tds_filing.rdb_details_of_tds_payment_made[i].checked)
 {
    str1 = document.frm_e_tds_filing.rdb_details_of_tds_payment_made[i].value;
	
	if(str1 == 'CHEQUE')
	{

	 document.getElementById("bank_details").style.display = 'block';
	 }
	 else
	 {
	  document.getElementById("bank_details").style.display = 'none';
	
	 }
 }
}

}



	
function btn_printenable(form)
{

var objA1 = document.getElementById('btn_add_etds_filing');

var objA2 = document.getElementById('add_new');

var a = document.getElementById('txt_etf_no').value;
var b = document.getElementById('cmb_token_no').value;
var c = document.getElementById('txt_name_of_frim').value;


 if(a!='' && b!='select' && c!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
 
}
}
</script>
<script type="text/javascript">
function showresaddr()
{

document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;
var str1 = '';
		for (var i=0; i < document.frm_e_tds_filing.rdb_addr.length; i++)
  		 {
   			if (document.frm_e_tds_filing.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_e_tds_filing.rdb_addr[i].value;
     		 }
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
var myTable = document.getElementById('tblresaddr');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","show_address_e-tds.php?id="+str+"&id1="+str1,true);
xmlhttp.send();
}


function show_generic_code()
{
var remarks = $("#txt_generic_remarks").val();
	var bt_update_remark = document.getElementById('btn_generic_remarks');

	if(remarks=='' || bt_update_remark.disabled == false)
	{
		return false ;
	}
	
var str1 = document.getElementById("txt_table_name").value;
var str2 = document.getElementById("txt_primary_field").value;
var str3 = document.getElementById("txt_form").value;
var str4 = document.getElementById("txt_client").value;
var str5 = document.getElementById("txt_f_year").value;
var str6 = document.getElementById("txt_form_name").value;
var str7 = document.getElementById("txt_update_file_name").value;
var str8 = document.getElementById("txt_cmb").value;

 var objA1 = document.getElementById('btn_add_etds_filing');

var objA2 = document.getElementById('add_new');

var a = document.getElementById('txt_etf_no').value;
var b = document.getElementById('cmb_token_no').value;
var c = document.getElementById('txt_name_of_frim').value;
var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');

 if(a!='' && b!='select' && c!='')
{
 		btn_creat_task.style.display ='block';
 		bt_save.style.display ='none';
 	  }
 	else
 	{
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
var myTable = document.getElementById('generic_code');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","show_generic_code.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+str7+"&id8="+str8,true);
xmlhttp.send();
}


</script>

<script type = "text/javascript">
	function calculate_total_rate_of_tds()
	{
	
	var a= document.getElementById("txt_rate_of_tds_contractors").value;
	var b= document.getElementById("txt_rate_of_tds_interest").value;
	var c= document.getElementById("txt_rate_of_tds_commission_brokerage").value;
	var d= document.getElementById("txt_rate_of_tds_professional_fess").value;
	var e= document.getElementById("txt_rate_of_tds_rent").value;
	var f= document.getElementById("txt_rate_of_tds_salary").value;
	var g= document.getElementById("txt_rate_of_tds_other").value;
	var total = parseFloat(a) + parseFloat(b)+ parseFloat(c)+ parseFloat(d)+ parseFloat(e)+ parseFloat(f)+ parseFloat(g); 
	document.getElementById("txt_total_rate_of_tds").value = total ;
	}
	
	function calculate_total_amount_paid()
	{
	
	var a= document.getElementById("txt_amount_paid_contractors").value;
	var b= document.getElementById("txt_amount_paid_interest").value;
	var c= document.getElementById("txt_amount_paid_commission_brokerage").value;
	var d= document.getElementById("txt_amount_paid_professional_fess").value;
	var e= document.getElementById("txt_amount_paid_rent").value;
	var f= document.getElementById("txt_amount_paid_salary").value;
	var g= document.getElementById("txt_amount_paid_other").value;
	var total = parseFloat(a) + parseFloat(b)+ parseFloat(c)+ parseFloat(d)+ parseFloat(e)+ parseFloat(f)+ parseFloat(g); 
	document.getElementById("txt_total_amount_paid").value = total ;
	}
	
	function calculate_total_amount_deducted_as()
	{
	
	var a= document.getElementById("txt_amount_deducted_as_tds_contractors").value;
	var b= document.getElementById("txt_amount_deducted_as_tds_interest").value;
	var c= document.getElementById("txt_amount_deducted_as_tds_commission_brokerage").value;
	var d= document.getElementById("txt_amount_deducted_as_tds_professional_fess").value;
	var e= document.getElementById("txt_amount_deducted_as_tds_rent").value;
	var f= document.getElementById("txt_amount_deducted_as_tds_salary").value;
	var g= document.getElementById("txt_amount_deducted_as_tds_other").value;
	var total = parseFloat(a) + parseFloat(b)+ parseFloat(c)+ parseFloat(d)+ parseFloat(e)+ parseFloat(f)+ parseFloat(g); 
	document.getElementById("txt_total_amount_deducted_as_tds").value = total ;
	}
		
	</script>
<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />


	<script type="text/javascript" src="../../js/jquery.min.js"></script>
  <script type="text/javascript" src="../../js/jquery.timepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../../css/jquery.timepicker.css" />
<meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  <script type="text/javascript" src="../../js/rainbow.js"></script>
  <link rel="stylesheet" type="text/css" href="../../css/rainbow.css" />

  <script type="text/javascript" src="../../js/jquery-ui.min.js"></script> 
  <link rel="stylesheet" type="text/css" href="../../css/jquery-ui.css" />


    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>E-TDS Filing</title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <!--  <script type="text/javascript" src="../../jquery.js"></script> -->
    <script type="text/javascript" src="../../script.js"></script>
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
<?php include('generic_logout.php'); ?>                                                </div>
                
            </div>
            <div class="cleared reset-box"></div>
<div class="art-bar art-nav">
<div class="art-nav-outer">
	<ul class="art-hmenu">
	
		
	</ul>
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
				 include('read_xml_roles_forms.php');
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
                                       
                                            </div>
                                <div class="art-postcontent">
								
								<form action="#" name="frm_e_tds_filing"  method="post">
<table class="table" width="750" align="center">
<tr><td colspan="6"> <h2 class="art-postheader"><center>E-TDS FILING</center></h2></td></tr>
<?php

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
	

$count = 0;
$sql=mysql_query("SELECT etf_no from e_tds_filing");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'ETF'.$var;
$date =date('d-m-Y');
?>

<tr><td><label><b>ETF No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_etf_no" id="txt_etf_no" size="10" value="<?php echo $code; ?>" disabled="disabled" /><!--<b>NWR No.</b>--><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10" style="display:none"/> <!--<b>VN No.</b>--><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" style="display:none" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>DATE</b><input type="text" name="txt_date" id="txt_date" value="<?php echo $date; ?>" size="10" disabled="disabled" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>TOKEN No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" onchange="showresaddr()" disabled="disabled">
<!--    <option value="select">Select</option>-->	
<?php
	/*$sql4 = mysql_query("select * from client_token_tasks where task_id='12'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}*/
	  
	?>
	<?php
	if(isset($_POST['token_no']))
	{
	    echo "<option value='$_POST[token_no]' selected='selected'>$_POST[token_no]</option>";
	}
	else
	{
	    echo " <option value='select' selected='selected'>Select</option>";
		$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
		while($r4 = mysql_fetch_assoc($sql4))
		{
	  		echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
		}
	}
	?>
	</select>
	
</td>
</tr>
<?php 
if(isset($_POST['token_no']))
{
$sql = mysql_query("select * from client_info where token_no='$_POST[token_no]'");

$row = mysql_fetch_assoc($sql);

	$sq_code = mysql_query("select * from customer_master where cust_name='$row[client_name]'");
	$row_code = mysql_fetch_assoc($sq_code);	
	$client_code = $row_code['cust_code'];
	$financial_year = $row['year'];

}

?>

<tr style="display:none;"><td width="400"><b>Address Type</b></td><td><input type="radio" name="rdb_addr" id="rdb_addr" value="Permanent" onclick="showresaddr()" checked="checked"  /><b>Permanent</b>
<input type="radio" name="rdb_addr" id="rdb_addr" value="Residential" onclick="showresaddr()" /><b>Residential</b>
</td></tr></table>
<table id="tblresaddr" border="1" width="750" align="center"><tbody></tbody></table>

<table id="tblhideresaddr" border="1" width="750" align="center"><tbody> 

<tr><td width="400"><label><b>NAME OF THE FIRM<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_frim" id="txt_name_of_frim" value="<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>" size="50" />
</td>
</tr>

<tr><td><b>TAN NUMBER</b></td><td colspan="5"><input type="text" name="txt_tan_number" id="txt_tan_number" value="<?php if(isset($_POST['token_no'])) {echo $row_code['tan_no']; }?>" size="30"  /></td></tr>

<!--<tr><td colspan="6"><b><center>DETAILS OF DEDUCTEES</b></center></td></tr>
 -->
<!--<tr style="display:none"><td><b>NAME</b></td><td colspan="5"><input type="text" name="txt_name" id="txt_name" size="40" /></td></tr>
 -->
<tr><td rowspan="4"><b>Address</b></td><td><input type="text" name="txt_address1" id="txt_address1" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>" size="30" /></td>
<tr><td><input type="text" name="txt_address2" id="txt_address2" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>" size="30"  /></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>" size="30" /></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>" size="30" /></td></tr>

<tr><td><b>city</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>" /></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" value="<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled" /></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled"/></td></tr>
<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>"/></td></tr>

</table>

<table width="750">
<tr><td width="400"><b>RETURN TYPE</b></td><td><input type="radio" name="rdb_type_of_return" id="rdb_type_Of_return" value="ORIGINAL" /><b>ORIGINAL</b><input type="radio" name="rdb_type_of_return" id="rdb_type_Of_return" value="REVISED" /><b>REVISED</b></td></tr>

<tr><td width="400"><b>INFORMATION ABOUT RETURN</b></td><td><input type="radio" name="rdb_information_about_return" id="rdb_information_about_return" value="SALARY(24Q)" /><b>SALARY (24Q) </b><input type="radio" name="rdb_information_about_return" id="rdb_information_about_return" value="OTHER(26Q)" /><b>OTHER(26Q)</b></td></tr>

</table>

<table width="750">
<tr><td colspan="5"><center><b>SUMMERY OF TDS DEDUCTED</b></center></td></tr>
<tr><td><b><b><center>NATURE OF PAYMENT</center></b></b></td><td><b><center>RATE OF TDS</center></b></td><td><b><center>AMOUNT PAID</center></b></td><td><b><center>AMOUNT DEDUCTED AS TDS</center></b></td></tr>

<tr><td><b>CONTRACTORS</b></td><td><input type="text" name="txt_rate_of_tds_contractors" id="txt_rate_of_tds_contractors" value="0" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_contractors" id="txt_amount_paid_contractors" value="0" onkeyup="calculate_total_amount_paid();"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_contractors" id="txt_amount_deducted_as_tds_contractors" value="0" onkeyup="calculate_total_amount_deducted_as();"/></td>
</tr>


<tr><td><b>INTEREST</b></td><td><input type="text" name="txt_rate_of_tds_interest" id="txt_rate_of_tds_interest" value="0" onkeyup="calculate_total_rate_of_tds();" /></td>
<td><input type="text" name="txt_amount_paid_interest" id="txt_amount_paid_interest" value="0" onkeyup="calculate_total_amount_paid();"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_interest" id="txt_amount_deducted_as_tds_interest" value="0" onkeyup="calculate_total_amount_deducted_as();"/></td>
</tr>

<tr><td><b>COMMISSION/ BROKERAGE</b></td><td><input type="text" name="txt_rate_of_tds_commission_brokerage" value="0" id="txt_rate_of_tds_commission_brokerage" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_commission_brokerage" id="txt_amount_paid_commission_brokerage" value="0" onkeyup="calculate_total_amount_paid();"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_commission_brokerage" id="txt_amount_deducted_as_tds_commission_brokerage" value="0" onkeyup="calculate_total_amount_deducted_as();"/></td>
</tr>


<tr><td><b>PROFESSIONAL FEES</b></td><td><input type="text" name="txt_rate_of_tds_professional_fess" value="0" id="txt_rate_of_tds_professional_fess" onkeyup="calculate_total_rate_of_tds();" /></td>
<td><input type="text" name="txt_amount_paid_professional_fess" id="txt_amount_paid_professional_fess" value="0" onkeyup="calculate_total_amount_paid();"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_professional_fess" id="txt_amount_deducted_as_tds_professional_fess" value="0" onkeyup="calculate_total_amount_deducted_as();"/></td>
</tr>


<tr><td><b>RENT</b></td><td><input type="text" name="txt_rate_of_tds_rent" id="txt_rate_of_tds_rent" value="0" onkeyup="calculate_total_rate_of_tds();" /></td>
<td><input type="text" name="txt_amount_paid_rent" id="txt_amount_paid_rent" value="0" onkeyup="calculate_total_amount_paid();"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_rent" id="txt_amount_deducted_as_tds_rent" value="0" onkeyup="calculate_total_amount_deducted_as();"/></td>
</tr>


<tr><td><b>SALARY</b></td><td><input type="text" name="txt_rate_of_tds_salary" id="txt_rate_of_tds_salary" value="0" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_salary" id="txt_amount_paid_salary" value="0" onkeyup="calculate_total_amount_paid();"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_salary" id="txt_amount_deducted_as_tds_salary" value="0" onkeyup="calculate_total_amount_deducted_as();"/></td>
</tr>

<tr><td><b>OTHER</b></td><td><input type="text" name="txt_rate_of_tds_other" id="txt_rate_of_tds_other" value="0" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_other" id="txt_amount_paid_other" value="0" onkeyup="calculate_total_amount_paid();"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_other" id="txt_amount_deducted_as_tds_other" value="0" onkeyup="calculate_total_amount_deducted_as();"/></td>
</tr>

<tr><td><b>TOTAL</b></td><td><input type="text" name="txt_total_rate_of_tds"  value="0" disabled="disabled" id="txt_total_rate_of_tds" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_total_amount_paid" value="0" disabled="disabled" id="txt_total_amount_paid" /></td>
<td><input type="text" name="txt_total_amount_deducted_as_tds" value="0" disabled="disabled" id="txt_total_amount_deducted_as_tds" /></td>
</tr>

<tr><td><b>DETAILS OF TDS PAYMENT MADE</b></td><td colspan="5"><input type="radio" name="rdb_details_of_tds_payment_made" id="rdb_details_of_tds_payment_made" value="CASH" onclick="dispaly_bank_details(this.id)" /><b>CASH</b><input type="radio" name="rdb_details_of_tds_payment_made" id="rdb_details_of_tds_payment_made" value="CHEQUE" onclick="dispaly_bank_details(this.id)"  /><b>CHEQUE</b></td></tr>

</table>


<table width="750" id="bank_details" style="display:none;">

<tr><td width="400"><b>BANK </b></td><td width="350"><input type="text" name="txt_bank_name" id="txt_bank_name" size="50"/></td></tr>
<!--new field -->
<tr><td width="400"><b>BRANCH</b></td><td width="350"><input type="text" name="txt_branch_of_bank" id="txt_branch_of_bank" size="50" /></td></tr>

<tr><td width="395"><b>CHEQUE NUMBER</b></td><td><input type="text" name="txt_account_no" id="txt_account_no" size="50" /></td></tr>
<!-- new field-->


</table>


<table width="750">
<tr><td width="400"><b>AMOUNT</b></td><td width="350"><input type="text" name="txt_amount_of_cheque" id="txt_amount_of_cheque" size="50" /></td></tr>

<!-- comment this-->

<!--<tr style="display:none"><td><b>COMPILE ALL DATA</b></td><td colspan="5"><input type="text" name="txt_compile_all_data" id="txt_compile_all_data" size="40" /></td></tr>

<tr style="display:none"><td><b>VALIDATE THE E-TDS RETURN ON tin-nsdi.com</b></td><td colspan="5"><input type="text" name="txt_validate_the_e_tds" id="txt_validate_the_e_tds" size="40" /></td></tr> -->

<!--<tr style="display:none"><td><b>PREPARE CD AND SUBMIT</b></td><td colspan="5"><input type="text" name="txt_prepare_cd_and_submit" id="txt_prepare_cd_and_submit" size="40" /></td></tr> -->


<tr><td><b>ESTIMATED CHARGES</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" /></td></tr>


<tr><td colspan="7"><center><b>BILL NO.</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" /><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" disabled="disabled"/><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" /></center></tr>


<tr style="display:none"><td><label><b>PREPARED BY</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<option value=''>Select</option>
<?php

$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row1 = mysql_fetch_array($result1)) 
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}

?>

</select>

</td></tr>

<tr style="display:none"><td><label><b>WORK DONE BY</b></label></td><td colspan="5">

<select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>

</select>
</td></tr>
<tr style="display:none"><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>

</select>
</td></tr>

<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_bill_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>

<tr><td id="bt_save" colspan="6"><center><input type="button" name="btn_add_etds_filing" id="btn_add_etds_filing" value="Save" onclick="add_etds_filing();show_generic_code();" /><input type="reset" name="btn_reset" value="Cancel" style="display:none" /><a href="e_tds_filing.php"><input type="button" value="Add New" name="add_new" id="add_new" disabled="disabled" style="display:none"/></a></center></td></tr>


<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="e_tds_filing" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="etf_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="E-TDS REURNS Filling" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_e_tds_filing.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_etf_no" />
</td>
</tr>
</table>
</form>

<table width="750">
<tr>
<td width="750" id="bt_create_task" style="display:none" colspan="2"><center><input type="button" disabled="disabled" value="Save" />
</center>
</td>
</tr>
</table>
<table width="750" id="generic_code">
<tbody>


</tbody>
</table>
<center><div id="error"></div></center>
<?php	
include("generic_remarks.php"); 
generic_remarks('e_tds_filing','etf_no',$code,'Add','ETF');
?>


<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4.js"></script>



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
