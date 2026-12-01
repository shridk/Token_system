
<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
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
 <script type="text/javascript">
  function calctotal()
			{
			
			var table = document.getElementById('dataTable');
		    var tot = 0;
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox = row.cells[5].childNodes[0].value;

				var tot = parseFloat(tot) + parseFloat(txtBox);					
		       
            }
			
			total = tot.toFixed(2);
			
			document.getElementById('txt_total_value').value = total;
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
	
   
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>VAT & CST REGISTRATION</title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
   
    <script type="text/javascript" src="../../script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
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
	
	//function for check box
	function display_other_text(id)
{

 if(id=='other_owned_b')
 {
   if(document.frm_vat_cst_registration.other_owned_b.checked == true)
 {
     document.getElementById("txt_other_owned_b").disabled = false;
 }
   else  
     document.getElementById("txt_other_owned_b").disabled = true;
	 document.getElementById("txt_other_owned_b").value = '';
 }
 
 
 else if(id=='other_rented_b')
{
 if(document.frm_vat_cst_registration.other_rented_b.checked == true)
 {
     document.getElementById("txt_other_rented_b").disabled = false;
 }
   else
    document.getElementById("txt_other_rented_b").disabled = true;
	document.getElementById("txt_other_rented_b").value = '';
}

 else if(id=='other_owned_r')
 {
  if(document.frm_vat_cst_registration.other_owned_r.checked == true)
 {
     document.getElementById("txt_other_owned_r").disabled = false;
 }
 else
 document.getElementById("txt_other_owned_r").disabled = true;
 document.getElementById("txt_other_owned_r").value = '';
 }
 
 else if(id=='other_rented_r')
 {
  if(document.frm_vat_cst_registration.other_rented_r.checked == true)
 {
     document.getElementById("txt_other_rented_r").disabled = false;
 }
 else
 document.getElementById("txt_other_rented_r").disabled = true; 
 document.getElementById("txt_other_rented_r").value = ''; 
 }
 
  
}
	

//display text for radio button

function display_text(id)
{
if(id=='rd_pan')
{
for (var i=0; i < document.frm_vat_cst_registration.rd_pan.length; i++)
{
 if(document.frm_vat_cst_registration.rd_pan[i].checked)
 {
    str1 = document.frm_vat_cst_registration.rd_pan[i].value;
	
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

if(id=='rd_pan_of_premisis')
{
for (var i=0; i < document.frm_vat_cst_registration.rd_pan_of_premisis.length; i++)
{
 if(document.frm_vat_cst_registration.rd_pan_of_premisis[i].checked)
 {
    str1 = document.frm_vat_cst_registration.rd_pan_of_premisis[i].value;
	
	if(str1 == 'Received')
	{
	 document.getElementById("txt_premisis_pan_number").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_premisis_pan_number").disabled = true;
	 document.getElementById("txt_premisis_pan_number").value = '';
	 }
 }
}
}


if(id=='rd_additional_place_of_business')
{
for (var i=0; i < document.frm_vat_cst_registration.rd_additional_place_of_business.length; i++)
{
 if(document.frm_vat_cst_registration.rd_additional_place_of_business[i].checked)
 {
    str1 = document.frm_vat_cst_registration.rd_additional_place_of_business[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_place_name").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_place_name").disabled = true;
	 document.getElementById("txt_place_name").value = '';
	 }
 }
}
}

if(id=='rd_type_of_registration')
{
for (var i=0; i < document.frm_vat_cst_registration.rd_type_of_registration.length; i++)
{
 if(document.frm_vat_cst_registration.rd_type_of_registration[i].checked)
 {
    str1 = document.frm_vat_cst_registration.rd_type_of_registration[i].value;
	
	if(str1 == 'Exceeding Turnover Limit')
	{
	 document.getElementById("txt_exceeding_turnover").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_exceeding_turnover").disabled = true;
	 document.getElementById("txt_exceeding_turnover").value = '';
	 }
 }
}
}

if(id=='txt_exceeding_turnover')
{
  var limit = document.getElementById("txt_exceeding_turnover").value;
  for (var i=0; i < document.frm_vat_cst_registration.rd_sale_purchase_bill.length; i++)
  {  
  if(limit>500000)
     { 	 
	 document.frm_vat_cst_registration.rd_sale_purchase_bill[i].disabled = false;
     }
	 else
	 {
	 document.frm_vat_cst_registration.rd_sale_purchase_bill[i].disabled = true;
	 }
   }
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
$cmb_vct_no = $_POST['cmb_vct_no'];
$sq = mysql_query("select * from vat_cst_registration where vct_no='$cmb_vct_no'");
while($row = mysql_fetch_assoc($sq))
{
$code = $row['vct_no'];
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
<form name="frm_vat_cst_registration" action="../reports/update_vat_cst_registration.php"  target="_blank" method="post" id="frm_vat_cst_registration">
<table align="center" border="1" width="750">
<input type="text" name="txt_vct_no_for_print" id = "txt_vct_no_for_print" size="50" value="<?php echo $row['vct_no']; ?>" style="display:none">

<tr><td colspan="4"><h2><center>VAT & CST REGISTRATION</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>VCT No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_vct_no" id="txt_vct_no" size="10"  onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo $row['vct_no'] ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10"  value="<?php echo date('d-m-Y') ?>" disabled="disabled"/><button id="f_btn1" style="display:none">...</button>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px">
  <option value="<?php echo $row['token_no']; ?>" selected="selected"><?php echo $row['token_no']; ?></option>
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

<tr><td width="300"> <b>Previous Token And Date</b></td><td>

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[vct_no]'");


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
<tr><td><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_the_firm'] ?>"></td></tr>

<tr><td width="340"><b>Financial Year </b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" disabled="disabled"/></td></tr>

<tr><td><label><b>If Registration Is Late Then Penalty Of Rs.</label></td><td><input type="text" name="txt_penalty" id = "txt_penalty" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['penalty'] ?>"></td></tr>

<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietory"  <?php if($row['constitution']=='Proprietory'){ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"  <?php if($row['constitution']=='Partnership'){ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"  <?php if($row['constitution']=='Private Limited'){ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"  value="<?php echo $row['name_of_authorized_signatory'] ?>" /></td></tr>

<tr><td rowspan="4"><label><b>Address Of Business Place <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['address_of_business_place1'] ?>"></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place2" id = "txt_address_of_business_place2" size = "50" value="<?php echo $row['address_of_business_place2'] ?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place3" id = "txt_address_of_business_place3" size = "50" value="<?php echo $row['address_of_business_place3'] ?>"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place4" id = "txt_address_of_business_place4" size = "50" value="<?php echo $row['address_of_business_place4'] ?>"/></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['city'] ?>"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['state'] ?>"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30"value="<?php echo $row['pin_code'] ?>"></td></tr>
</table>

<table align="center" border="1" width="750">

<tr><td width="340" rowspan="15"><b><br /><br /><br /><br /><br /><br />Type of Registration</b></td></tr>
<tr><td colspan="4"><input type="checkbox" name="chk_chnage_in_constitution" id="chk_chnage_in_constitution" value="chnage in constitution"  onchange="chk_enable_combo(this.id)"  <?php if($row['chnage_in_constitution']=='chnage in constitution')  
{ ?> checked="checked" <?php } ?>  />Change In Constitution</td></tr>
<tr><td >Change in Constitution From To</td><td><input type="text" name="txt_chnage_in_constitution" id="txt_chnage_in_constitution"  value="<?php echo $row['cmb_chnage_in_constitution']?>"/></td></tr>
<tr><td>With Effect From</td><td><input type="text" name="txt_chnage_in_constitution_with_effect_from" id="txt_chnage_in_constitution_with_effect_from"  value="<?php echo  $row['chnage_in_constitution_with_effect_from']?>"/></td></tr>
<tr><td>R.C. No.(Previous)</td><td><input type="text" name="txt_chnage_in_constitution_rc_no" id="txt_chnage_in_constitution_rc_no"  value="<?php echo $row['chnage_in_constitution_with_effect_from']?>"/></td></tr>

<tr><td colspan="4"><input type="checkbox" name="chk_part_transfer_of_business" id="chk_part_transfer_of_business" value="Part Transfer Of Business"  onchange="chk_enable_combo(this.id)" <?php if($row['part_transfer_of_business']=='Part Transfer Of Business')  
{ ?> checked="checked" <?php } ?>  />Part Transfer Of Business</td></tr>
<tr><td>Business Transferred From</td><td><input type="text" name="txt_part_transfer_of_business" id="txt_part_transfer_of_business"   value="<?php echo $row['cmb_part_transfer_of_business']?>"/></td></tr>
<tr><td>TIN</td><td><input type="text" name="txt_part_transfer_of_business_tin" id="txt_part_transfer_of_business_tin"  value="<?php echo $row['part_transfer_of_business_tin']?>"/></td></tr>
<tr><td>With Effect From</td><td><input type="text" name="txt_part_transfer_of_business_with_effect_from" id="txt_part_transfer_of_business_with_effect_from"   value="<?php echo $row['part_transfer_of_business_with_effect_from']?>"/></td></tr>

<tr><td colspan="4"><input type="checkbox" name="chk_full_transfer_of_business" id="chk_full_transfer_of_business" value="Full Transfer of Business" onchange="chk_enable_combo(this.id)" <?php if($row['full_transfer_of_business']=='Full Transfer of Business')  
{ ?> checked="checked" <?php } ?>  />Full Transfer Of Business</td></tr>
<tr><td>Business Transferred From</td><td><input type="text" name="txt_full_transfer_of_business" id="txt_full_transfer_of_business"   value="<?php echo $row['cmb_full_transfer_of_business'] ?>"></td></tr>
<tr><td>With Effect</td><td><input type="text" name="txt_full_transfer_of_business_with_effect" id="txt_full_transfer_of_business_with_effect"   value="<?php echo $row['full_transfer_of_business_with_effect'] ?>"></td></tr>
<tr><td>TIN</td><td><input type="text" name="txt_full_transfer_of_business_tin" id="txt_full_transfer_of_business_tin"  value="<?php echo $row['full_transfer_of_business_tin'] ?>"></td></tr>
<tr><td colspan="4">Voluntary Registration<input type="checkbox" name="chk_voluntary_registration" id="chk_voluntary_registration" value="Voluntary Registration" onchange="chk_enable_combo(this.id)"  /></td></tr>
</table>

<table align="center" border="1" width="750">

<tr><td><b>NAME OF THE INTRODUCING DEALER </b></td><td><input type="text" name="txt_name_of_introducing_dealer" id="txt_name_of_introducing_dealer" value="<?php echo  $row['name_of_introducing_dealer']; ?>" /></td></tr>

<tr><td><b>TIN OF INTRODUCING DEALER UNDER MVAT ACT 2002</b></td><td><input type="text" name="txt_tin_of_introducing_dealer_under_act" id="txt_tin_of_introducing_dealer_under_act" value="<?php echo  $row['tin_of_introducing_dealer_under_act']; ?>" /></td></tr>

<tr><td><b>DATE ON WHICH TURNOVER EXCEEDS THE LIMIT</b></td><td><input type="text" name="txt_date_of_effect_which" id="txt_date_of_effect_which" value="<?php echo  dateconvert($row['date_of_effect_which']); ?>" disabled="disabled" /><button id="f_btn3">...</button></td></tr>

<tr><td><b>EXCEEDING TURNOVER LIMIT</b></td><td><input type="text" name="txt_exceeding_turnover_limit" id="txt_exceeding_turnover_limit" value="<?php echo  $row['exceeding_turnover_limit']; ?>" /></td></tr>

<tr><td width="340"><b>Type of Constitution</b></td><td><select name="txt_type_of_constitution" id="txt_type_of_constitution">

 <?php echo "<option value='$row[type_of_constitution]'> $row[type_of_constitution] </option>"; ?>
 
<option>PUBLIC  LTD</option><option>HUF</option><option>CO-OP</option><option>TRUST</option><option>JOINT VENTURE</option><option>Pvt Ltd.</option><option>Partnership</option><option>Proprietorship</option></select></td></tr>
<tr><td><b>Status Of Signatory</b></td><td><select name="txt_status_of_signatory" id="txt_status_of_signatory">

<?php echo "<option value='$row[status_of_signatory]'> $row[status_of_signatory] </option>"; ?><option>PROPRIETOR</option><option>PARTNER</option><option>KARTA</option><option>DIRECTOR</option><option>MANAGER</option><option>PRINCIPAL OFFICER</option><option>AUTHORISED PERSON</option></select></td></tr>

</table>

<table width="750" border="1">
<tr><td colspan="8"><b><center>Sales</b></center></td></tr>
<tr style="display:none;"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="70"><b><center>Sr.No</center></b></td><td width="130"><b><center>DATE OF SALE</center></b></td><td width="100"><b><center>BILL NO</center></b></td><td width="200"><b><center>NAME AND ADDRESS OF THE VENDOR</b></center></td><td width="100"><b><center>COMMODITY</center></b></td><td><b>AMOUNT (RS)</b></b></td></tr>
</table>
<table width="750" id="dataTable" border="1">
<?php 
$i=1;
$sql_sales = mysql_query("select * from vat_cst_sales where vct_no='$cmb_vct_no' order by sr_no");
while($row_sales = mysql_fetch_assoc($sql_sales))
{

?>

<tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td><td width="115"><input type="text" name="txt_date_of_sale" id="txt_date_of_sale" value="<?php echo $row_sales['date_of_sale']; ?>" size="12"/>
</td>
<td width="40"><input type="text" name="txt_bill_no" id="txt_bill_no" size="10" value="<?php echo $row_sales['bill_no']; ?>" /></td>
<td width="170"><input type="text" name="txt_name_and_address_of_vender" id="txt_name_and_address_of_vender" size="30" value="<?php echo $row_sales['name_and_address_of_the_vender']; ?>" /></td>
<td width="90"><input type="text" name="txt_commodity" id="txt_commodity" size="10" value="<?php echo $row_sales['commodity']; ?>" /></td>
<td width="100"><input type="text" name="txt_amount" id="txt_amount" size="10" value="<?php echo $row_sales['amount']; ?>" /></td>
</tr>
<?php
$i = $i + 1;
 } ?>

</table> 


<table width="750" border="1">
<tr><td colspan="8"><b><center> Purchases</b></center></td></tr>
<tr style="display:none;"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow1('dataTable1')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow1('dataTable1')" /></td></tr>
<tr><td width="70"><b><center>Sr.No</center></b></td><td width="110"><b><center>DATE OF PURCHASE</center></b></td><td width="100"><b><center>BILL NO</center></b></td><td width="180"><b><center>NAME AND ADDRESS OF THE VENDOR</b></center></td><td width="100"><b><center>R.C.No</center></b></td><td width="100"><b><center>COMMODITY</center></b></td><td width="90"><b>AMOUNT (RS)</b></b></td></tr>
</table>
<?php 
$i=1;
$sql_purchase = mysql_query("select * from vat_cst_purchase where vct_no='$cmb_vct_no' order by sr_no");
while($row_purchase = mysql_fetch_assoc($sql_purchase))
{

?>
<table width="750" id="dataTable1" border="1"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td><td width="120"><input type="text" name="txt_date_of_sale" id="txt_date_of_sale" value="<?php echo $row_purchase['date_of_purchase']; ?>" size="12"/>
</td>
<td width="20"><input type="text" name="txt_bill_no" id="txt_bill_no" size="13" value="<?php echo $row_purchase['bill_no']; ?>" /></td>
<td width="200"><input type="text" name="txt_name_and_address_of_vender" id="txt_name_and_address_of_vender" size="23" value="<?php echo $row_purchase['name_and_address_of_vender']; ?>" /></td>
<td width="100"><input type="text" name="txt_rc_no" id="txt_rc_no" size="12" value="<?php echo $row_purchase['rc_no']; ?>"  /></td>
<td width="100"><input type="text" name="txt_commodity" id="txt_commodity" size="10" value="<?php echo $row_purchase['commodity']; ?>" /></td>
<td width="100"><input type="text" name="txt_amount" id="txt_amount" size="10" value="<?php echo $row_purchase['amount']; ?>" /></td>

</tr>
<?php
$i = $i + 1;
 } ?>

</table> 

<table align="center" border="1" width="750">

<tr><td colspan="5"><b><center>Nature Of Business</center></b></td></tr>
<tr><td width="325"><b>Main Nature</b></td><td><select name="txt_main_nature" id="txt_main_nature">
 <?php echo "<option value='$row[main_nature]'> $row[main_nature] </option>"; ?>

<option>RESELLER</option><option>MANUFACTURER</option><option>RETAILER</option><option>IMPORTER</option><option>EXPORTER</option><option>WORK CONTRACTOR</option><option>LEASING</option><option>REASTURANT</option><option>COMMISSION AGENT</option></select></td></tr>


<tr><td><b>Part Nature</b></td><td><select name="txt_part_nature" id="txt_part_nature"><?php echo "<option value='$row[part_nature]'> $row[part_nature] </option>"; ?><option>RESELLER</option><option>MANUFACTURER</option><option>RETAILER</option><option>IMPORTER</option><option>EXPORTER</option></select></td></tr>

<tr><td><b>Do You Want To Opt For Composition Scheme In Lieu Of Sales Tax Payable?</b></td><td><b>Yes</b><input type="radio" name="rdb_comosition" id="rdb_comosition" value="Yes" <?php if($row['comosition']=='Yes')  
{ ?> checked="checked" <?php } ?> onclick="chkenable(this.id)" /><b>No</b><input type="radio" name="rdb_comosition" id="rdb_comosition" value="No" <?php if($row['comosition']=='No')  
{ ?> checked="checked" <?php } ?> onclick="chkenable(this.id)" /><select name="txt_comosition_payble" id="txt_comosition_payble" >
<?php echo "<option value='$row[comosition_payble]'> $row[comosition_payble] </option>"; ?>
<option>RETAILER</option><option>RESTAURANT/CATERER</option><option>BAKERY</option><option>SECOND HAND PASSENGER MOTOR VEHICAL DEALER</option><option>MANDADP DECORATOR</option></select></td></tr>

<table align="center" border="1" width="750">
<tr><td align="center" colspan="2"><b>Proof Of Business Place</b></td></tr>
<tr><td>If Owned</td><td><input type="checkbox" name="electricity_bill_owned_b" id="electricity_bill_owned_b" value="yes"  <?php if($row['electricity_bill_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_b" id="muncipal_tax_reciept_owned_b" value="yes"  <?php if($row['muncipal_tax_reciept_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_b" id="passport_owned_b" value="yes"  <?php if($row['passport_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Passport 
<br /><input type="checkbox" name="driving_license_owned_b" id="driving_license_owned_b" value="yes"  <?php if($row['driving_license_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Driving License<br /><input type="checkbox" name="other_owned_b" id="other_owned_b" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_owned_b" id="txt_other_owned_b" size="20" disabled="disabled" value="<?php echo $row['txt_other_owned_b'] ?>"/></td></tr>

<tr><td>If Rented</td><td><input type="checkbox" name="electricity_bill_rented_b" id="electricity_bill_rented_b" value="yes"  <?php if($row['electricity_bill_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_b" id="muncipal_tax_reciept_rented_b" value="yes"  <?php if($row['muncipal_tax_reciept_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_b" id="certificate_rented_b" value="yes"  <?php if($row['certificate_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Leave and License Agreement <br />

<input type="checkbox" name="chk_owner_no_objection_certificate_business_place" id="chk_owner_no_objection_certificate_business_place" value="yes" <?php if($row['owner_no_objection_certificate_business_place']=='yes')  
{ ?> checked="checked" <?php } ?>  />Owners No Objection Certification(Registered Or Notarized)<br />

<input type="checkbox" name="other_rented_b" id="other_rented_b" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_rented_b" id="txt_other_rented_b" size="20" disabled="disabled" value="<?php echo $row['txt_other_rented_b'] ?>"/></td></tr>


<tr><td align="center" colspan="2"><b>Proof Of Residential Address Of Proprietor/All Partners/All Directors</b></td></tr>
<tr><td>If Owned</td><td><input type="checkbox" name="electricity_bill_owned_r" id="electricity_bill_owned_r" value="yes"  <?php if($row['electricity_bill_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_r" id="muncipal_tax_reciept_owned_r" value="yes"  <?php if($row['muncipal_tax_reciept_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_r" id="passport_owned_r" value="yes"  <?php if($row['passport_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Passport 
<br /><input type="checkbox" name="driving_license_owned_r" id="driving_license_owned_r" value="yes"  <?php if($row['driving_license_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Driving License<br /><input type="checkbox" name="election_card_owned_r" id="election_card_owned_r" value="yes"  <?php if($row['election_card_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Election Card<br /><input type="checkbox" name="other_owned_r" id="other_owned_r" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_owned_r" id="txt_other_owned_r" size="20" disabled="disabled" value="<?php echo $row['txt_other_owned_r'] ?>" /></td></tr>

<tr><td>If Rented</td><td><input type="checkbox" name="electricity_bill_rented_r" id="electricity_bill_rented_r" value="yes"  <?php if($row['electricity_bill_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_r" id="muncipal_tax_reciept_rented_r" value="yes"  <?php if($row['muncipal_tax_reciept_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_r" id="certificate_rented_r" value="yes"  <?php if($row['certificate_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Leave and License Agreement <br />

<input type="checkbox" name="chk_owner_no_objection_certificate_address_place" id="chk_owner_no_objection_certificate_address_place" value="yes" <?php if($row['owner_no_objection_certificate_address_place']=='yes')  
{ ?> checked="checked" <?php } ?>  />Owners No Objection Certification(Registered Or Notarized)<br />

<input type="checkbox" name="other_rented_r" id="other_rented_r" value="yes"  onchange="display_other_text(this.id)" <?php if($row['other_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_rented_r" id="txt_other_rented_r" size="20" disabled="disabled" value="<?php echo $row['txt_other_rented_r'] ?>"/></td></tr>

<tr><td><label><b>Date Of Commencement of Business</b></label></td><td><input type="text" name="txt_date_of_commencement" id="txt_date_of_commencement" size="10" value="<?php echo dateconvert($row['date_of_commencement']) ?>" disabled="disabled" /><button id="f_btn2">...</button></td></tr>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges'] ?>"></td></tr>

<tr><td><label><b>Shop Act License</b></label></td><td><input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Received" <?php if($row['shop_act_license']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Not Received" <?php if($row['shop_act_license']=='Not Received')  { ?> checked="checked" <?php } ?>/>Not Received</td></tr>
<tr><td><label><b>Grampanchayat No Objection Certificate</b></label></td><td><input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="Received" <?php if($row['grampanchayat_noc']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="Not Received" <?php if($row['grampanchayat_noc']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>P A N of (Proprietor/Partnership <br />/Private Limited Company & Partners/Directors)</b></label></td><td><input type="radio" name="rd_pan" id ="rd_pan" value="Received" <?php if($row['pan']=='Received'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Received<input type="radio" name="rd_pan" id ="rd_pan" value="Not Received" <?php if($row['pan']=='Not Received'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Not Received <br /><label><b>P A N Number</b></label> <input type="text" name="txt_pan_number" id="txt_pan_number" size="30" disabled="disabled" value="<?php echo $row['pan_number'] ?>"/></td></tr>


<tr><td><label><b>PAN Of Premisis To Be Registered</b></label></td><td><input type="radio" name="rd_pan_of_premisis" id ="rd_pan_of_premisis" value="Received"  <?php if($row['pan_of_premisis']=='Received'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Received<input type="radio" name="rd_pan_of_premisis" id ="rd_pan_of_premisis" value="Not Received"  <?php if($row['pan_of_premisis']=='Not Received'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Not Received<br /><label><b>P A N Number</b></label> <input type="text" name="txt_premisis_pan_number" id="txt_premisis_pan_number" size="30" disabled="disabled" value="<?php echo $row['premisis_pan_number'] ?>"/></td></tr>

<tr><td><label><b>Is There Any Additional Place Of Business</b></label></td><td><input type="radio" name="rd_additional_place_of_business" id ="rd_additional_place_of_business" value="yes" <?php if($row['additional_place_of_business']=='yes'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Yes<input type="radio" name="rd_additional_place_of_business" id ="rd_additional_place_of_business" value="no" <?php if($row['additional_place_of_business']=='no'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>No<br /><label><b>Place Name</b></label> <input type="text" name="txt_place_name" id="txt_place_name" size="30" disabled="disabled" value="<?php echo $row['place_name'] ?>"/></td></tr>


<tr><td colspan="2" align="center"><b>Cancelled Cheque of Current Account</b></td></tr>
<tr><td><label><b>Name Of Bank</b></label></td><td><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_bank'] ?>"></td></tr>
<tr><td><label><b>Branch</b></label></td><td><input type="text" name="txt_branch" id="txt_branch" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['branch'] ?>"></td></tr>
<tr><td><label><b>Account Number</b></label></td><td><input type="text" name="txt_account_number" id="txt_account_number" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_bank'] ?>"></td></tr>
<tr><td><label><b>MICR code</b></label></td><td><input type="text" name="txt_micr_code" id="txt_micr_code" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['micr_code'] ?>"></td></tr>

<tr style="display:none;"><td><label><b>Type Of Registration</b></label></td><td><input type="radio" name="rd_type_of_registration" id ="rd_type_of_registration" value="Voluntary"   <?php if($row['type_of_registration']=='Voluntary'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Voluntary<input type="radio" name="rd_type_of_registration" id ="rd_type_of_registration" value="Exceeding Turnover Limit"  <?php if($row['type_of_registration']=='Exceeding Turnover Limit'){ ?> checked="checked" <?php } ?> onclick="display_text(this.id)"/>Exceeding Turnover Limit<br /><label><b>Exceeding Turnover</b></label> <input type="text" name="txt_exceeding_turnover" id="txt_exceeding_turnover" size="30" disabled="disabled" onkeypress="display_text(this.id);" value="<?php echo $row['exceeding_turnover'] ?>"/> </td></tr>

<tr><td><label><b>Sales and Purchase Bill</b></label></td><td><input type="radio" name="rd_sale_purchase_bill" id ="rd_sale_purchase_bill" value="Received"  <?php if($row['sale_purchase_bill']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_sale_purchase_bill" id ="rd_sale_purchase_bill" value="Not Received"  <?php if($row['sale_purchase_bill']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>


<tr><td><label><b>Two Pasport Size Color Photos</b></label></td><td><input type="radio" name="rd_photo" id ="rd_photo" value="Received" <?php if($row['photo']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_photo" id ="rd_photo" value="Not Received" <?php if($row['photo']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>If Partnership Firm : Partnership Deed</b></label></td><td><input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="Received"   <?php if($row['partnership_deed']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="Not Received" <?php if($row['partnership_deed']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>
<tr><td><label><b>If Private Limited Company :<br /> Memorandum and Articles of Association</b></label></td><td><input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="Received" <?php if($row['memorandum_and_articles_of_association']=='Received'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="Not Received" <?php if($row['memorandum_and_articles_of_association']=='Not Received'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>
<tr><td><label><b>Profession Tax Numbers of Company/Directors</b></label></td><td><input type="text" name="txt_profession_tax_no" id="txt_profession_tax_no" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['profession_tax_no'] ?>"></td></tr>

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
while($row_emp_work_done_by = mysql_fetch_array($result)) 
{
echo "<option value='$row_emp_work_done_by[emp_no]'>$row_emp_work_done_by[emp_name]</option>";
}

?>
</select></td></tr>


<!--<tr><td colspan="2">
<center><input type="button" name="btn_vat_cst_registration" id="btn_vat_cst_registration" value="Update" onclick="update_vat_cst_registration();button_enable();" /></center>
</td></tr>
</table> -->

<tr><td id="bt_save" colspan="2">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_vat_cst_registration" id="btn_vat_cst_registration" value="Update" onclick="update_vat_cst_registration();" /><!--<input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /> -->
<?php
complete_forms('vat_cst_registration','vct_no',$_POST['cmb_vct_no'], 'Update');
}
else
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>
</table>


<table width="750" border="1">
<tr><td id="bt_create_task" style="display:none"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms('vat_cst_registration','vct_no',$_POST['cmb_vct_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_update_profession_tax_registration_print" id="btn_update_profession_tax_registration_print" value="Print" /></center></td></tr>
</form>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('vat_cst_registration','vct_no','Form',$_POST['cmb_vct_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('vat_cst_registration','vct_no',$_POST['cmb_vct_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('vat_cst_registration','vct_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'VAT AND CST REGISTRATION','update_vat_cst_registration.php',$_POST,'cmb_vct_no',$code, 'Update');
?>
</center></td></tr>

</table>



<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->



<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_date_of_commencement",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	  
	   <script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_date_of_effect_which",
        trigger    : "f_btn3",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	 
	  </form>
<?php } ?>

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