<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<script type="text/javascript">
/*function button_enable()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_etds_filing');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}*/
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
	
	function dispaly_cash()
{
for (var i=0; i < document.frm_e_tds_filing.rdb_details_of_tds_payment_made.length; i++)
{
 if(document.frm_e_tds_filing.rdb_details_of_tds_payment_made[i].checked)
 {
    str1 = document.frm_e_tds_filing.rdb_details_of_tds_payment_made[i].value;
	if(str1 == 'CASH')
	{
	 document.getElementById("txt_bank_name").disabled = true;	 
 	 document.getElementById("txt_branch_of_bank").disabled = true;
	 document.getElementById("txt_account_no").disabled = true;
	 document.getElementById("txt_bank_name").value = '';	 
 	 document.getElementById("txt_branch_of_bank").value = '';
	 document.getElementById("txt_account_no").value = '';
	 }
	 else
	 {
	 document.getElementById("txt_bank_name").disabled = false;	 
 	 document.getElementById("txt_branch_of_bank").disabled = false;
	 document.getElementById("txt_account_no").disabled = false;
	 }
 }
}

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
	<ul class="art-hmenu" style="display:none">
	
		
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
								
								<form action="../reports/update_e_tds_filing.php" name="frm_e_tds_filing"  method="post" target="_blank">
<table class="table" width="750" align="center">
<input type="text" name="cmb_etf_no" id="cmb_etf_no" value="<?php echo $_POST['cmb_etf_no']; ?>" style="display:none" />
<tr><td colspan="6"><h2 class="art-postheader"><center>E-TDS FILING</center></h2></td></tr>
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
	
$sq = mysql_query("select * from e_tds_filing where etf_no='$_POST[cmb_etf_no]'");
while($row = mysql_fetch_assoc($sq))
{

if($row['amount']=='0')
{
$row['amount']='';
}
$code = $row['etf_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
?>


<tr><td colspan="6" width="250"><label><b>ETF No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_etf_no" id="txt_etf_no" size="10" value="<?php echo $row['etf_no'] ?>" disabled="disabled" /><input type="text" name="txt_etf_no" id="txt_etf_no" size="10" value="<?php echo $row['etf_no'] ?>" style="display:none" /><!--<b>NWR No.</b>--><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10" style="display:none"/> <!--<b>VN No.</b>--><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" style="display:none"/>
<b>DATE</b><input type="text" name="txt_date" id="txt_date" value="<?php echo date('d-m-Y'); ?>" size="8" disabled="disabled" />
<b>TOKEN No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:80px" disabled="disabled">
	<?php
	/*echo "<option value='$row[token_no]' selected='selected'> $row[token_no] </option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='12'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}*/
	
	?>
	<?php
	
	if ($_POST['txt_origin'] == 'client_token')
    { echo "<option value='$_POST[token_no]' selected='selected'>$_POST[token_no]</option>";}
	else if ($_POST['txt_origin'] == 'direct_update_forms')
	{
	echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");	
	}
	else
	{echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";}
	?>
	</select>
</td>
</tr>
<tr><td width="250"> <b>Previous Token And Date</b></td><td>
<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[etf_no]'");


	while($r_form_token = mysql_fetch_assoc($sq_form_token))
	{
	  $sq_date = mysql_query("select date from client_info where token_no='$r_form_token[token_no]'");
	  while($r_form_token_date = mysql_fetch_assoc($sq_date))
	  {
	  echo "<tr><td>".$r_form_token['token_no'];
	  echo "</td><td>".dateconvert($r_form_token_date['date']);
	  echo "</td></tr>";
	  }
	}
?>
</table>
<tr><td width="250"><label><b>NAME OF THE FIRM<font color="#FF0000">*</font></b></label></td><td width="450"><input type="text" name="txt_name_of_frim" id="txt_name_of_frim" size="50" value="<?php echo $row['name_of_the_firm'] ?>" />
</td>
</tr>

<tr><td><b>TAN NUMBER</b></td><td colspan="5"><input type="text" name="txt_tan_number" id="txt_tan_number" size="30" value="<?php echo $row['tan_no'] ?>" /></td></tr>

<!--<tr><td colspan="6"><b><center>DETAILS OF DEDUCTEES</b></center></td></tr>
 -->
<!--<tr><td><b>NAME</b></td><td colspan="5"><input type="text" name="txt_name" id="txt_name" size="40" value="<?php echo $row['name_of_deductees'] ?>" /></td></tr>
 -->
<tr><td rowspan="4"><b>Address</b></td><td><input type="text" name="txt_address1" id="txt_address1" value="<?php echo $row['address1'] ?>"/></td>
<tr><td><input type="text" name="txt_address2" id="txt_address2" value="<?php echo $row['address2'] ?>" /></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3"  value="<?php echo $row['address3'] ?>"/></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" value="<?php echo $row['address4'] ?>"/></td></tr>

<tr><td><b>city</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city'] ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state'] ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode'] ?>" /></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" value="<?php echo $row['pan_no'] ?>" /></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value="<?php echo $row['year'] ?>" disabled="disabled"/></td></tr>
<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" value="<?php echo $row['cust_code'] ?>"  /></td></tr>



<tr><td width="400"><b>RETURN TYPE</b></td><td><input type="radio" name="rdb_type_of_return" id="rdb_type_Of_return" value="ORIGINAL" <?php if($row['type_of_return']=='ORIGINAL')  
{ ?> checked="checked" <?php } ?> /><b>ORIGINAL</b><input type="radio" name="rdb_type_of_return" id="rdb_type_Of_return" value="REVISED" <?php if($row['type_of_return']=='REVISED')  
{ ?> checked="checked" <?php } ?> /><b>REVISED</b></td></tr>

<tr><td width="400"><b>INFORMATION ABOUT RETURN</b></td><td><input type="radio" name="rdb_information_about_return" id="rdb_information_about_return" value="SALARY(24Q)" <?php if($row['information_about_return']=='SALARY(24Q)')  
{ ?> checked="checked" <?php } ?> /><b>SALARY (24Q) </b><input type="radio" name="rdb_information_about_return" id="rdb_information_about_return" value="OTHER(26Q)" <?php if($row['information_about_return']=='OTHER(26Q)')  
{ ?> checked="checked" <?php } ?> /><b>OTHER(26Q)</b></td></tr>

</table>

<table width="750">

<tr><td><b><b><center>NATURE OF PAYMENT</center></b></b></td><td><b><center>RATE OF TDS</center></b></td><td><b><center>AMOUNT PAID</center></b></td><td><b><center>AMOUNT DEDUCTED AS TDS</center></b></td></tr>

<tr><td><b>CONTRACTORS</b></td><td><input type="text" name="txt_rate_of_tds_contractors" id="txt_rate_of_tds_contractors" value="<?php echo $row['rate_of_tds_contractors'] ?>" onkeyup="calculate_total_rate_of_tds();" /></td>
<td><input type="text" name="txt_amount_paid_contractors" id="txt_amount_paid_contractors" value="<?php echo $row['amount_paid_contractors'] ?>" onkeyup="calculate_total_amount_paid()"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_contractors" id="txt_amount_deducted_as_tds_contractors" value="<?php echo $row['amount_deducted_as_tds_contractors'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>


<tr><td><b>INTEREST</b></td><td><input type="text" name="txt_rate_of_tds_interest" id="txt_rate_of_tds_interest" value="<?php echo $row['rate_of_tds_interest'] ?>" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_interest" id="txt_amount_paid_interest" value="<?php echo $row['amount_paid_interest'] ?>" onkeyup="calculate_total_amount_paid()"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_interest" id="txt_amount_deducted_as_tds_interest" value="<?php echo $row['amount_deducted_as_tds_interest'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>

<tr><td><b>COMMISSION/ BROKERAGE</b></td><td><input type="text" name="txt_rate_of_tds_commission_brokerage" id="txt_rate_of_tds_commission_brokerage" value="<?php echo $row['rate_of_tds_commission_brokerage'] ?>" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_commission_brokerage" id="txt_amount_paid_commission_brokerage" value="<?php echo $row['amount_paid_commission_brokerage'] ?>" onkeyup="calculate_total_amount_paid()"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_commission_brokerage" id="txt_amount_deducted_as_tds_commission_brokerage" value="<?php echo $row['amount_deducted_as_tds_commission_brokerage'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>


<tr><td><b>PROFESSIONAL FEES</b></td><td><input type="text" name="txt_rate_of_tds_professional_fess" id="txt_rate_of_tds_professional_fess" value="<?php echo $row['rate_of_tds_professional_fess'] ?>" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_professional_fess" id="txt_amount_paid_professional_fess" value="<?php echo $row['amount_paid_professional_fess'] ?>" onkeyup="calculate_total_amount_paid()"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_professional_fess" id="txt_amount_deducted_as_tds_professional_fess" value="<?php echo $row['amount_deducted_as_tds_professional_fess'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>


<tr><td><b>RENT</b></td><td><input type="text" name="txt_rate_of_tds_rent" id="txt_rate_of_tds_rent" value="<?php echo $row['rate_of_tds_rent'] ?>" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_rent" id="txt_amount_paid_rent" value="<?php echo $row['amount_paid_rent'] ?>" onkeyup="calculate_total_amount_paid()"/></td>
<td><input type="text" name="txt_amount_deducted_as_tds_rent" id="txt_amount_deducted_as_tds_rent"  value="<?php echo $row['amount_deducted_as_tds_rent'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>


<tr><td><b>SALARY</b></td><td><input type="text" name="txt_rate_of_tds_salary" id="txt_rate_of_tds_salary" value="<?php echo $row['rate_of_tds_salary'] ?>" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_salary" id="txt_amount_paid_salary" value="<?php echo $row['amount_paid_salary'] ?>" onkeyup="calculate_total_amount_paid()" /></td>
<td><input type="text" name="txt_amount_deducted_as_tds_salary" id="txt_amount_deducted_as_tds_salary" value="<?php echo $row['amount_deducted_as_tds_salary'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>

<tr><td><b>OTHER</b></td><td><input type="text" name="txt_rate_of_tds_other" id="txt_rate_of_tds_other" value="<?php echo $row['rate_of_tds_other'] ?>" onkeyup="calculate_total_rate_of_tds();"/></td>
<td><input type="text" name="txt_amount_paid_other" id="txt_amount_paid_other" value="<?php echo $row['amount_paid_other'] ?>" onkeyup="calculate_total_amount_paid()" /></td>
<td><input type="text" name="txt_amount_deducted_as_tds_other" id="txt_amount_deducted_as_tds_other" value="<?php echo $row['amount_deducted_as_tds_other'] ?>" onkeyup="calculate_total_amount_deducted_as()"/></td>
</tr>


<tr><td><b>TOTAL</b></td><td><input type="text" name="txt_total_rate_of_tds" disabled="disabled" id="txt_total_rate_of_tds" onkeyup="calculate_total_rate_of_tds();" value="<?php echo $row['total_rate_of_tds'] ?>"/></td>
<td><input type="text" name="txt_total_amount_paid"  disabled="disabled" id="txt_total_amount_paid" value="<?php echo $row['total_amount_paid'] ?>"/></td>
<td><input type="text" name="txt_total_amount_deducted_as_tds"  disabled="disabled" id="txt_total_amount_deducted_as_tds" value="<?php echo $row['total_amount_deducted_as_tds'] ?>" /></td>
</tr>


<tr><td><b>DETAILS OF TDS PAYMENT MADE</b></td><td colspan="5"><input type="radio" name="rdb_details_of_tds_payment_made" id="rdb_details_of_tds_payment_made" value="CASH" onchange="dispaly_cash()" <?php if($row['details_of_tds_payment_made']=='CASH')  
{ ?> checked="checked" <?php } ?> /><b>CASH</b><input type="radio" name="rdb_details_of_tds_payment_made" id="rdb_details_of_tds_payment_made" value="CHEQUE" onchange="dispaly_cash()" <?php if($row['details_of_tds_payment_made']=='CHEQUE')  
{ ?> checked="checked" <?php } ?>  /><b>CHEQUE</b></td></tr>




<tr><td width="400"><b>BANK </b></td><td colspan="4"><input type="text" name="txt_bank_name" id="txt_bank_name" value="<?php echo $row['bank_name'] ?>" size="50" disabled="disabled"/></td></tr>

<!--new field -->
<tr><td width="400"><b>BRANCH</b></td><td colspan="4"><input type="text" name="txt_branch_of_bank" id="txt_branch_of_bank" size="50" value="<?php echo $row['branch_of_bank'] ?>" disabled="disabled"/></td></tr>

<tr><td width="395"><b>CHEQUE NUMBER</b></td><td colspan="4"><input type="text" name="txt_account_no" id="txt_account_no" size="50" value="<?php echo $row['account_no'] ?>" disabled="disabled"/></td></tr>




<!-- new field-->
<tr><td width="400"><b>AMOUNT</b></td><td colspan="4"><input type="text" name="txt_amount_of_cheque" id="txt_amount_of_cheque" size="50" value="<?php echo $row['amount_of_cheque'] ?>" /></td></tr>

<!--
<tr><td width="400"><b>BANK NAME:</b></td><td  colspan="4"><input type="text" name="txt_bank_name" id="txt_bank_name" value="<?php/*echo $row['bank_name'] */?>" /></td></tr>


<tr><td width="395"><b>ACCOUNT NO:</b></td><td colspan="4"><input type="text" name="txt_account_no" id="txt_account_no" value="<?php/* echo $row['account_no']*/ ?>" /></td></tr> -->



<tr><td><b>ESTIMATED CHARGES</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" value="<?php echo $row['estimated_charges'] ?>" /></td></tr>


<tr><td colspan="7"><center><b>BILL NO.</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" value="<?php echo $row['bill_no'] ?>" /><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" disabled="disabled" value="<?php echo dateconvert($row['bill_date']); ?>" /><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" value="<?php echo $row['amount'] ?>" /></center></tr>


<tr style="display:none"><td><label><b>PREPARED BY</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<?php
$sq51 = mysql_query("select * from emp where emp_no='$row[prepared_by]'");
while($r1 = mysql_fetch_assoc($sq51))
{
  echo "<option value='$r1[emp_no]'>$r1[emp_name]</option>";
}
$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row11 = mysql_fetch_array($result1)) 
{
if($row11['emp_no'] != $row['prepared_by'])
{
echo "<option value='$row11[emp_no]'>$row11[emp_name]</option>";
}
}

?>
</select>
</td></tr>


<tr style="display:none"><td><label><b>WORK DONE BY</b></label></td><td colspan="5">
<select name="txt_work_done_by" id="txt_work_done_by">
<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[work_done_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]'>$r[emp_name]</option>";
}
$sq4= "select * from emp";
$result = mysql_query($sq4);
while($row1 = mysql_fetch_array($result)) 
{
if($row1['emp_no'] != $row['work_done_by'])
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}
}

?>
</select>
</td></tr><tr style="display:none"><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">

<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]'>$r[emp_name]</option>";
}

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row_for_emp = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_emp[emp_no]'>$row_for_emp[emp_name]</option>";
}

?>

</select>
</td></tr>




<tr><td id="bt_save" colspan="6"><center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_update_etds_filing" id="btn_update_etds_filing" value="Update" onclick="update_etds_filing()" /><input type="reset" name="btn_reset" value="Cancel" style="display:none" />
<?php
complete_forms('e_tds_filing','etf_no',$_POST['cmb_etf_no'], 'Update');
}
else
//if($row['form_status']=='Complete')
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>
</table>
<table width="750" >
<tr><td id="bt_create_task" style="display:none"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms('e_tds_filing','etf_no',$_POST['cmb_etf_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><input type="submit" name="btn_update_etds_filing_print" id="btn_update_etds_filing_print" value="Print" /></center></td></tr>

<tr><td>
</form>

<?php
include("generic_existing_tasks.php");
generic_existing_tasks('e_tds_filing','etf_no','Form',$_POST['cmb_etf_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('e_tds_filing','etf_no',$_POST['cmb_etf_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>

</table>
<table width="740">
<tr><center><div id="error"></div></center></tr>

<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('e_tds_filing','pr_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'E-TDS REURNS Filling','update_e_tds_filing.php',$_POST,'cmb_etf_no',$code, 'Update');
?>
</center></td></tr>

</table>

<?php }?>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../../js/jquery-1.4.js"></script>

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
