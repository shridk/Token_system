
<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />
<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />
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
	
	function display_other_text(id)
{

 if(id=='other_owned_b')
 {
   if(document.frm_vat_cst_address_change.other_owned_b.checked == true)
 {
     document.getElementById("txt_other_owned_b").disabled = false;
 }
   else  
     document.getElementById("txt_other_owned_b").disabled = true;
	 document.getElementById("txt_other_owned_b").value = '';
 }
 
 
 else if(id=='other_rented_b')
{
 if(document.frm_vat_cst_address_change.other_rented_b.checked == true)
 {
     document.getElementById("txt_other_rented_b").disabled = false;
 }
   else
    document.getElementById("txt_other_rented_b").disabled = true;
	document.getElementById("txt_other_rented_b").value = '';
}

}

function display_text(id)
{
if(id=='rd_pan')
{
for (var i=0; i < document.frm_vat_cst_address_change.rd_pan.length; i++)
{
 if(document.frm_vat_cst_address_change.rd_pan[i].checked)
 {
    str1 = document.frm_vat_cst_address_change.rd_pan[i].value;
	
	if(str1 == 'Received')
	{
	 document.getElementById("txt_pan_number").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_pan_number").disabled = true;
	 document.getElementById("txt_pan_number").value = '';
	 }
 }
}
}
}
/*function button_enable()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_vat_cst_address_change');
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
	
   
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>VAT CST ADDRESS CHANGE </title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
   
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
	
$vcac_no = $_POST['cmb_vcac_no'];
$sq = mysql_query("select * from vat_cst_address_change where vcac_no='$vcac_no'");
$row = mysql_fetch_assoc($sq);
{
$code = $row['vcac_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
?>

<form name="frm_vat_cst_address_change" action="../reports/update_vat_cst_address_change.php" target="_blank" method="post" id="frm_vat_cst_address_change">
<table align="center" border="1" width="750">
<input type="text" name="cmb_vcac_no" id="cmb_vcac_no" value="<?php echo $_POST['cmb_vcac_no']; ?>" style="display:none"/>
<tr><td colspan="4"><h2><center>VAT CST ADDRESS CHANGE</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>VCAC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_vcac_no" id="txt_vcac_no" size="10"  onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo $row['vcac_no'] ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
 <option value="<?php echo $row['token_no']; ?>" selected="selected"><?php echo $row['token_no']; ?></option>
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
<tr><td> <b>Previous Token And Date</b></td><td>
<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$code'");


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
</td>
</tr>
<tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_the_firm'] ?>"></td></tr>
<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary"  <?php if($row['constitution']=='Proprietary'){ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"  <?php if($row['constitution']=='Partnership'){ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"  <?php if($row['constitution']=='Private Limited'){ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"  value="<?php echo $row['name_of_authorized_signatory'] ?>" /></td></tr>


<tr><td align="center" colspan="2"><b>Old Address Of Business Place</b></td></tr>
<tr><td rowspan="4"><label><b>Address<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_address_of_business_place1" id="txt_old_address_of_business_place1" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['old_address_of_business_place1'] ?>"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place2" id="txt_old_address_of_business_place2" size="30" maxlength ="30" value="<?php echo $row['old_address_of_business_place2'] ?>"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place3" id="txt_old_address_of_business_place3" size="30" maxlength ="30" value="<?php echo $row['old_address_of_business_place3'] ?>"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place4" id="txt_old_address_of_business_place4" size="30" maxlength ="30" value="<?php echo $row['old_address_of_business_place4'] ?>"></td></tr>
<tr><td><label><b>City<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_city" id="txt_old_city" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['old_city'] ?>"></td></tr>
<tr><td><label><b>Pincode<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_pincode" id="txt_old_pincode" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['old_pincode'] ?>"></td></tr>
<tr><td><label><b>State<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_state" id="txt_old_state" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['old_state'] ?>"></td></tr>

<tr><td><label><b>PAN No<font color="#FF0000"></font></b></label></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" size="30" value="<?php echo $row['pan_no'] ?>"  maxlength ="30"  ></td></tr>

<tr><td><label><b>Financial Year<font color="#FF0000"></font></b></label></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" size="30" value="<?php echo $row['year'] ?>"  maxlength ="30"   /></td></tr>

<tr style="display:none;"><td><label><b>Cust code<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" size="30"    maxlength ="30" value="<?php echo $row['cust_code'] ?>"  disabled="disabled"></td></tr>


<tr><td><b>CHANGED SHOP ACT LICENSE</b></td><td><input type="radio" name="rdb_shop_act_lic" id="rdb_shop_act_lic" value="Recived" <?php if($row['shop_act_lic']=='Recived')  
{ ?> checked="checked" <?php } ?>  />Recived<input type="radio" name="rdb_shop_act_lic" id="rdb_shop_act_lic" value="Not Recived" <?php if($row['shop_act_lic']=='Not Recived')  
{ ?> checked="checked" <?php } ?>  />Not Recived</td></tr>


<tr><td><b>VAT TIN NO</b></td><td><input type="text" name="txt_vat_tin" id="txt_vat_tin"  value="<?php echo $row['vat_tin'] ?>" /></td></tr>

<tr><td><b>AMOUNT RECEIVED</b></td><td><input type="text" name="txt_amount_recived" id="txt_amount_recived" value="<?php echo $row['amount_recived'] ?>"  /></td></tr>
<tr><td><b>BALANCE AMOUNT</b></td><td><input type="text" name="txt_balance_amount" id="txt_balance_amount"  value="<?php echo $row['balance_amount'] ?>" /></td></tr>
<tr><td><b>REMAINING AMOUNT</b></td><td><input type="text" name="txt_remaining_amount" id="txt_remaining_amount"  value="<?php echo $row['remaining_amount'] ?>" /></td></tr>

<tr><td align="center" colspan="2"><b>New Address Of Business Place</b></td></tr>
<tr><td rowspan="4"><label><b>Address<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_new_address_of_business_place1" id="txt_new_address_of_business_place1" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['new_address_of_business_place1'] ?>"></td></tr>
<tr><td><input type="text" name="txt_new_address_of_business_place2" id="txt_new_address_of_business_place2" size="30" maxlength ="30" value="<?php echo $row['new_address_of_business_place2'] ?>"></td></tr>
<tr><td><input type="text" name="txt_new_address_of_business_place3" id="txt_new_address_of_business_place3" size="30" maxlength ="30" value="<?php echo $row['new_address_of_business_place3'] ?>"></td></tr>
<tr><td><input type="text" name="txt_new_address_of_business_place4" id="txt_new_address_of_business_place4" size="30" maxlength ="30" value="<?php echo $row['new_address_of_business_place4'] ?>"></td></tr>
<tr><td><label><b>City<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_new_city" id="txt_new_city" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['new_city'] ?>"></td></tr>
<tr><td><label><b>Pincode<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_new_pincode" id="txt_new_pincode" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['new_pincode'] ?>"></td></tr>
<tr><td><label><b>State<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_new_state" id="txt_new_state" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['new_state'] ?>"></td></tr>



<tr><td align="center" colspan="2"><b>Proof Of Business Place</b></td></tr>
<tr><td>If Owned</td><td><input type="checkbox" name="electricity_bill_owned_b" id="electricity_bill_owned_b" value="yes"  <?php if($row['electricity_bill_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_b" id="muncipal_tax_reciept_owned_b" value="yes"  <?php if($row['muncipal_tax_reciept_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/> Municipal Tax Receipt <br />
<input type="checkbox" name="chk_noc" id="chk_noc" value="Noc" <?php if($row['noc']=='Noc')  
{ ?> checked="checked" <?php } ?>  />NOC <br>
<input type="checkbox" name="other_owned_b" id="other_owned_b" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_owned_b" id="txt_other_owned_b" size="20" disabled="disabled" value="<?php echo $row['txt_other_owned_b'] ?>"/><tr><td>

If Rented</td><td><input type="checkbox" name="electricity_bill_rented_b" id="electricity_bill_rented_b" value="yes"  <?php if($row['electricity_bill_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_b" id="muncipal_tax_reciept_rented_b" value="yes"  <?php if($row['muncipal_tax_reciept_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_b" id="certificate_rented_b" value="yes"  <?php if($row['certificate_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Leave and License Agreement <br />Owners No Objection CertificationOn Rs.100 /- Stamp Paper<br /><input type="checkbox" name="other_rented_b" id="other_rented_b" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_rented_b" id="txt_other_rented_b" size="20" disabled="disabled" value="<?php echo $row['txt_other_rented_b'] ?>"/></td></tr>

<tr><td><label><b>&nbsp;P A N of <br />(Proprietor/Partnership/Private Limited Company)</b></label></td><td><input type="radio" name="rd_pan" id ="rd_pan" value="Received" <?php if($row['pan']=='Received'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Received<input type="radio" name="rd_pan" id ="rd_pan" value="Not Received" <?php if($row['pan']=='Not Received'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Not Received <br /><label><b>P A N Number</b></label> <input type="text" name="txt_pan_number" id="txt_pan_number" size="30" disabled="disabled" value="<?php echo $row['pan_number'] ?>"/></td></tr>

<tr><td><label><b>Shop Act License</b></label></td><td><input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Received" <?php if($row['shop_act_license']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Not Received" <?php if($row['shop_act_license']=='Not Received')  { ?> checked="checked" <?php } ?>/>Not Received</td></tr>
<tr><td><label><b>Letterhead with Stamp and Sign</b></label></td><td><input type="radio" name="rd_letter" id ="rd_letter" value="Received" <?php if($row['letter']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_letter" id ="rd_letter" value="Not Received" <?php if($row['letter']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges'] ?>"></td></tr>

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
while($row_for_emp = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_emp[emp_no]'>$row_for_emp[emp_name]</option>";
}

?>
</select></td></tr>

<tr><td id="bt_save" colspan="2">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_vat_cst_address_change" id="btn_vat_cst_address_change" value="Update" onclick="update_vat_cst_address_change();"   />
<?php
complete_forms('vat_cst_address_change','vcac_no',$_POST['cmb_vcac_no'], 'Update');
}
else
//if($row['form_status']=='Complete')
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>

</table>
</form>
<table width="750">
<tr><td id="bt_create_task" style="display:none"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms('vat_cst_address_change','vcac_no',$_POST['cmb_vcac_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_vat_cst_address_change_print" id="btn_vat_cst_address_change_print" value="Print" /></center></td></tr>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('vat_cst_address_change','vcac_no','Form',$_POST['cmb_vcac_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('vat_cst_address_change','vcac_no',$_POST['cmb_vcac_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('vat_cst_address_change','vcac_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'VAT AND CST ADDRESS CHANGE','update_vat_cst_address_change.php',$_POST,'cmb_vcac_no',$code, 'Update');
?>
</center></td></tr>

</table>
<?php
}
?>
<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->

</form>

<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
      });
	  </script>
	  
<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_date_of_commencement",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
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
