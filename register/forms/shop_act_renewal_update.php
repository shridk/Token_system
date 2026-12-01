<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
	
	
	function validatetxtbox(id)
	{
	  var str = document.getElementById(id).value;
	  var iChars = "!#$%^*[]\\\'/{}|\"<>`~";
	  for (var i = 0; i < document.getElementById(id).value.length; i++) {
	  
      if (iChars.indexOf(document.getElementById(id).value.charAt(i)) != -1) {
    		alert ("The box has special characters. \nThese are not allowed.\n");
			document.getElementById(id).value = '';
    		return false;
        }
    }
	  
	}
	
	
	function display_text(id)
{
if(id=='rd_change_in_number_of_employees')
{
for (var i=0; i < document.frm_update_shop_act_renewal.rd_change_in_number_of_employees.length; i++)
{
 if(document.frm_update_shop_act_renewal.rd_change_in_number_of_employees[i].checked)
 {
    str1 = document.frm_update_shop_act_renewal.rd_change_in_number_of_employees[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_change_in_number_of_employees").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_change_in_number_of_employees").disabled = true;
	 document.getElementById("txt_change_in_number_of_employees").value = '';
	 }
 }
}
}


if(id=='rd_change_of_address')
{
for (var i=0; i < document.frm_update_shop_act_renewal.rd_change_of_address.length; i++)
{
 if(document.frm_update_shop_act_renewal.rd_change_of_address[i].checked)
 {
    str1 = document.frm_update_shop_act_renewal.rd_change_of_address[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_change_of_address").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_change_of_address").disabled = true;
	 document.getElementById("txt_change_of_address").value = '';
	 }
 }
}
}


if(id=='rd_business_branch')
{
for (var i=0; i < document.frm_update_shop_act_renewal.rd_business_branch.length; i++)
{
 if(document.frm_update_shop_act_renewal.rd_business_branch[i].checked)
 {
    str1 = document.frm_update_shop_act_renewal.rd_business_branch[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_business_branch").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_business_branch").disabled = true;
	 document.getElementById("txt_business_branch").value = '';
	 }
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
    <title>SHOP ACT RENEWAL/ CHANGES </title>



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



<form name="frm_update_shop_act_renewal" action="../reports/shop_act_renewal_update.php" target="_blank" method="post" id="frm_update_shop_act_renewal">

<?php

$sql = mysql_query("select * from shop_act_renewal where pr_no='$_POST[cmb_pr_no]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['pr_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];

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
<input type="text" id="txt_pr_no_for_print" name="txt_pr_no_for_print" value="<?php echo $_POST['cmb_pr_no']; ?>" style="display:none" />

<table align="center" border="1" width="750">
<tr><td colspan="4"><h2><center>SHOP ACT RENEWAL/ CHANGES</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>SR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_pr_no" id="txt_pr_no" size="10" value="<?php echo $row['pr_no']; ?>" disabled="disabled" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y') ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
    <option value="select">Select</option>
	<?php
	
	if ($_POST['txt_origin'] == 'client_token')
    { echo "<option value='$_POST[token_no]' selected='selected'>$_POST[token_no]</option>";}
	else if ($_POST['txt_origin'] == 'direct_update_forms')
	{
	echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	/*while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}*/
	}
	else
	{echo "<option value = '$row[token_no]' selected = 'selected'>$row[token_no]</option>";}
	?>
	</select>
	
</td>
</tr>

<tr><td> <b>Previous Token And Date</b></td><td>

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[pr_no]'");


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
</table></td></tr>

<tr><td><label><b>Name Of The Firm </b></label></td><td><input type="text" name="txt_name_of_firm" id="txt_name_of_firm" size="50" value="<?php echo $row['name_of_firm']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" value="<?php echo $row['year']; ?>" disabled="disabled"/></td></tr>
<tr style="display:none;"><td>Cust_code</td><td><input type="text" name="txt_cust_code" id="txt_cust_code" ></td></tr>

<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rdb_constitution" id = "rdb_constitution"value="Proprietary" <?php if($row['rdb_constitution']=='Proprietary')  
{ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rdb_constitution" id="rdb_constitution" value="Partnership" <?php if($row['rdb_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rdb_constitution" id="rdb_constitution" value="Private Limited" <?php if($row['rdb_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/>Private Limited</td>
</tr>

<tr><td rowspan="4"><b>Address Of Business Place</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50"  value="<?php echo $row['address_of_business_place1']?>"/></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50"  value="<?php echo $row['address_of_business_place2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50"  value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50"  value="<?php echo $row['address_of_business_place4']; ?>"/></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city"  value="<?php echo $row['city']?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state"  value="<?php echo $row['state']?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pin_code" id="txt_pin_code"  value="<?php echo $row['pin_code']?>"/></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" value="<?php echo $row['pan_number']?>" disabled="disabled"></td></tr>


<tr><td><b>WHETHER</b></td><td>RENEWAL<input type="radio" id="rdb_whether_renewal_or_change" name="rdb_whether_renewal_or_change" value="RENEWAL" <?php if($row['whether_renewal_or_change']=='RENEWAL')  
{ ?> checked="checked" <?php } ?> />CHANGE<input type="radio" id="rdb_whether_renewal_or_change" name="rdb_whether_renewal_or_change" value="CHANGE" <?php if($row['whether_renewal_or_change']=='CHANGE')  
{ ?> checked="checked" <?php } ?>  /></td></tr>


<tr><td><b>CHANGE IN OWNERSHIP(IF ANY)</b></td><td>Yes<input type="radio" id="rdb_change_in_ownership" name="rdb_change_in_ownership" value="Yes" <?php if($row['change_in_ownership']=='Yes')  
{ ?> checked="checked" <?php } ?>  />No<input type="radio" id="rdb_change_in_ownership" name="rdb_change_in_ownership" value="No" <?php if($row['change_in_ownership']=='No')  
{ ?> checked="checked" <?php } ?> /><input type="text" name="txt_change_in_ownership" id="txt_change_in_ownership" value="<?php echo $row['change_in_ownership_info'] ?>" /></td></tr>

<tr><td><b>CHANGE IN BUSINESS OBJECT(IF ANY)</b></td><td>Yes<input type="radio" id="rdb_change_in_business" name="rdb_change_in_business" value="Yes" <?php if($row['change_in_business']=='Yes')  
{ ?> checked="checked" <?php } ?> />No<input type="radio" id="rdb_change_in_business" name="rdb_change_in_business" value="No" <?php if($row['change_in_business']=='No')  
{ ?> checked="checked" <?php } ?> /><input type="text" name="txt_change_in_business" id="txt_change_in_business" value="<?php echo $row['change_in_business_info']; ?>" /></td></tr>


<tr><td><b>IF ADDRESS CHANGE -WHETHER DOCUMENTS RECEIVED</b></td><td>
<input type="checkbox" id="chk_new_address_of_electricity_bill" name="chk_new_address_of_electricity_bill" value="new_address_of_electricity_bill" <?php if($row['new_address_of_electricity_bill']=='new_address_of_electricity_bill')  
{ ?> checked="checked" <?php } ?>/>NEW ADDRESS ELECTRICITY BILL <br />
<input type="checkbox" id="rdb_new_address_index_2" name="rdb_new_address_index_2" value="new_address_index_2" <?php if($row['new_address_index_2']=='new_address_index_2')  
{ ?> checked="checked" <?php } ?> />NEW ADDRESS INDEX 2 <br />
<input type="checkbox" id="rdb_new_address_rent_agreement" name="rdb_new_address_rent_agreement" value="new_address_rent_agreement" <?php if($row['new_address_rent_agreement']=='new_address_rent_agreement')  
{ ?> checked="checked" <?php } ?> />NEW ADDRESS RENT AGREEMENT <br />
<input type="checkbox" id="rdb_new_address_noc" name="rdb_new_address_noc" value="new_address_noc" <?php if($row['new_address_noc']=='new_address_noc')  
{ ?> checked="checked" <?php } ?> />NEW ADDRESS NOC <br />
</td></tr>

<tr><td><b>IF CHANGE IN OWNERSHIP  -WHETHER DOCUMENTS RECEIVED</b></td><td>
<input type="checkbox" id="chk_pan_of_copy" name="chk_pan_of_copy" value="pan_of_copy" <?php if($row['new_pan_of_copy']=='pan_of_copy')  
{ ?> checked="checked" <?php } ?>/>PAN CARD COPY <br />
<input type="checkbox" id="rdb_address_of_proff_change_person" name="rdb_address_of_proff_change_person" value="address_of_proff_change_person" <?php if($row['address_of_proff_change_person']=='address_of_proff_change_person')  
{ ?> checked="checked" <?php } ?> />ADDRESS  PROOF OF ADDITIONAL/ CHANGED PERSON<br />
</td></tr>




<tr style="display:none"><td><label><b>If Registration Of Partnership Is Late<br /> Then Penalty Of </b></label></td><td>Rs.<input type="text" name="txt_late_fee" id="txt_late_fee" size="20" value="<?php echo $row['late_fee']; ?>"> /-</td></tr>


<tr><td><label><b>Original Shop Act License</b></label></td><td><input type="radio" name="rd_original_shop_act_license" id ="rd_original_shop_act_license" value="yes" <?php if($row['original_shop_act_license']=='yes')  
{ ?> checked="checked" <?php } ?>/>RECIVED<input type="radio" name="rd_original_shop_act_license" id ="rd_original_shop_act_license" value="no" <?php if($row['original_shop_act_license']=='no')  
{ ?> checked="checked" <?php } ?>/>NOT RECIVED</td></tr>

<tr><td ><b>Period For Which Renewal Is To Be Done</b></td><td>F.Y <input type="text" name="txt_period_of_renewal1" id="txt_period_of_renewal1" size="10" value="<?php echo dateconvert($row['period_of_renewa1']); ?>"  disabled="disabled"/><button id="f_btn2">...</button> To <input type="text" name="txt_period_of_renewa2" id="txt_period_of_renewal2" size="10" value="<?php echo dateconvert($row['period_of_renewa2']); ?>" disabled="disabled"/><button id="f_btn3">...</button> </td></tr>

<tr><td><label><b>Shop Act Registration No</b></label></td><td><input type="text" name="txt_shop_act_registration_no" id="txt_shop_act_registration_no" size="20" maxlength="20" value="<?php echo $row['shop_act_registration_no']; ?>"/></td></tr>


<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="20" value="<?php echo $row['estimated_charges']; ?>"></td></tr>

<tr><td><label><b>P A N of Proprietor/Partnership/<br />Private Limited Company</b></label></td><td><input type="text" name="txt_pan_of_company" id="txt_pan_of_company" size="50" value="<?php echo $row['pan_of_company']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr>

<tr><td><label><b>P A N of Owner Of Premises</b></label></td><td><input type="text" name="txt_pan_of_owner_of_premisis" id="txt_pan_of_owner_of_premisis" size="50" value="<?php echo $row['pan_of_owner_of_premisis']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="20"></td></tr><tr>

<tr><td><label><b>Number Of Employees</b></label></td><td><input type="text" name="txt_number_of_employees" id="txt_number_of_employees" size="50" value="<?php echo $row['number_of_employees']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td></tr>

<tr><td><label><b>Change in Number Of Employees (If Any)</b></label></td><td><input type="radio" name="rd_change_in_number_of_employees" id ="rd_change_in_number_of_employees" value="yes" onclick="display_text(this.id)" <?php if($row['rd_change_in_number_of_employees']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_change_in_number_of_employees" id ="rd_change_in_number_of_employees" value="no" onclick="display_text(this.id)" <?php if($row['rd_change_in_number_of_employees']=='no')  
{ ?> checked="checked" <?php } ?>/>No <input type="text" name="txt_change_in_number_of_employees" id="txt_change_in_number_of_employees" size="30" onkeyup="validatetxtbox(this.id);" disabled="disabled" value="<?php echo $row['change_in_number_of_employees']; ?>"></td></tr>

<tr><td><label><b>Change in Address (If Any)</b></label></td><td><input type="radio" name="rd_change_of_address" id ="rd_change_of_address" value="yes" onclick="display_text(this.id)" <?php if($row['rd_change_of_address']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_change_of_address" id ="rd_change_of_address" value="no" onclick="display_text(this.id)" <?php if($row['rd_change_of_address']=='no')  
{ ?> checked="checked" <?php } ?>/>No <input type="text" name="txt_change_of_address" id="txt_change_of_address" size="30" onkeyup="validatetxtbox(this.id);" disabled="disabled" value="<?php echo $row['change_of_address']; ?>"></td></tr>

<tr><td><label><b>Is there any Additional Place of Business or Branch</b></label></td><td><input type="radio" name="rd_business_branch" id ="rd_business_branch" value="yes" onclick="display_text(this.id)" <?php if($row['rd_business_branch']=='yes')  
{ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_business_branch" id ="rd_business_branch" value="no" onclick="display_text(this.id)" <?php if($row['rd_business_branch']=='no')  
{ ?> checked="checked" <?php } ?>/>No <input type="text" name="txt_business_branch" id="txt_business_branch" size="30" onkeyup="validatetxtbox(this.id);" disabled="disabled" value="<?php echo $row['business_branch']; ?>"></td></tr>


<tr><td><label><b>Amount Received Rs:</b></label><input type="text" name="txt_amount_recieved" id="txt_amount_recieved" size="20" value="<?php echo $row['amount_recieved']; ?>"></td><td><b>Date </b><input type="text" name="txt_amount_recieved_date" id="txt_amount_recieved_date" size="10" value="<?php echo dateconvert($row['amount_recieved_date']); ?>" disabled="disabled"/> <button id="f_btn5">...</button></td></tr>

<tr><td><label><b>Certificate Received On </b></label></td><td><input type="text" name="txt_certificate_recieved_on" id="txt_certificate_recieved_on" size="10" value="<?php echo dateconvert($row['certificate_recieved_on']); ?>" disabled="disabled"/><button id="f_btn6">...</button></td></tr>

<tr><td><label><b>Other</label></b></td><td><input type="text" name="txt_other" id="txt_other" size="50" value="<?php echo $row['other']; ?>" onkeyup="validatetxtbox(this.id);"  maxlength ="100"></td></tr>

<tr style="display:none"><td><label><b>Prepared By</b></label></td>
<td><select name="txt_prepared_by" id="txt_prepared_by">
<option value=''>Select</option>
<?php
$sq42 ="select emp_name from emp where emp_no='$row[prepared_by]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[prepared_by]' selected = 'selected'>$row42[emp_name]</option>";
$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row1 = mysql_fetch_array($result1)) 
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}
?>
</select></td></tr>


<tr style="display:none"><td><label><b>Work Done By</b></label></td>
<td><select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php
$sq42 ="select emp_name from emp where emp_no='$row[work_done_by]'";
$result2=mysql_query($sq42);
$row42=mysql_fetch_array($result2);
echo "<option value = '$row[work_done_by]' selected = 'selected'>$row42[emp_name]</option>";

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row_work = mysql_fetch_array($result)) 
{
echo "<option value='$row_work[emp_no]'>$row_work[emp_name]</option>";
}

?>
</select></td></tr>
<!--<tr><td colspan="2">
<center><input type="button" name="btn_update_shop_act_renewal" id="btn_update_shop_act_renewal" value="Update" onclick="upd_shop_act_renewal();button_enable();" /></center>
</td></tr>

</table> -->

<tr><td id="bt_save" colspan="6">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_update_shop_act_renewal" id="btn_update_shop_act_renewal" value="Update" onclick="upd_shop_act_renewal()" /><!--<input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /> -->
<?php
complete_forms('shop_act_renewal','pr_no',$_POST['cmb_pr_no'], 'Update');
}
else
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>
</table>

<table width="750">
<tr><td id="bt_create_task" style="display:none"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
</form>
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms('shop_act_renewal','pr_no',$_POST['cmb_pr_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_update_shop_act_renewal_print" id="btn_update_shop_act_renewal_print" value="Print" /></center></td></tr>
</form>
<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('shop_act_renewal','pr_no','Form',$_POST['cmb_pr_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('shop_act_renewal','pr_no',$_POST['cmb_pr_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('shop_act_renewal','pr_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'Shop Act Renewal','shop_act_renewal_update.php',$_POST,'cmb_pr_no',$code, 'Update');
?>
</center></td></tr>

</table>


<?php
}
?>

<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->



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
        inputField : "txt_period_of_renewal1",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_period_of_renewal2",
        trigger    : "f_btn3",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	  	  
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_amount_recieved_date",
        trigger    : "f_btn5",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>

    <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_certificate_recieved_on",
        trigger    : "f_btn6",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>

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