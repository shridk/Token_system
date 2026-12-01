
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
   
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>S S I REGISTRATION</title>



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

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>S S I REGISTRATION</title>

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
	
	
	//text box enable for check box 
function display_other_owned_b()
{

 if(document.frm_ssi_registration.other_owned_b.checked == true)
 {

	 document.getElementById("txt_other_owned_b").disabled = false;
 }
 if(document.frm_ssi_registration.other_owned_b.checked == false)
 {
	 document.getElementById("txt_other_owned_b").disabled = true;
	 document.getElementById("txt_other_owned_b").value = '';
 }
}

function display_other_rented_b()
{

 if(document.frm_ssi_registration.other_rented_b.checked == true)
 {

	 document.getElementById("txt_other_rented_b").disabled = false;
 }
 if(document.frm_ssi_registration.other_rented_b.checked == false)
 {
	 document.getElementById("txt_other_rented_b").disabled = true;
	 document.getElementById("txt_other_rented_b").value = '';
 }
}
function display_other_owned_r()
{

 if(document.frm_ssi_registration.other_owned_r.checked == true)
 {

	 document.getElementById("txt_other_owned_r").disabled = false;
 }
 if(document.frm_ssi_registration.other_owned_r.checked == false)
 {
	 document.getElementById("txt_other_owned_r").disabled = true;
	 document.getElementById("txt_other_owned_r").value = '';
 }
}
function display_other_rented_r()
{

 if(document.frm_ssi_registration.other_rented_r.checked == true)
 {

	 document.getElementById("txt_other_rented_r").disabled = false;
 }
 if(document.frm_ssi_registration.other_rented_r.checked == false)
 {
	 document.getElementById("txt_other_rented_r").disabled = true;
	 document.getElementById("txt_other_rented_r").value = '';
 }
}

//text box enable for yes radio button
function displayothertext(id)
{
if(id=='rd_pan')
{
for (var i=0; i < document.frm_ssi_registration.rd_pan.length; i++)
{
 if(document.frm_ssi_registration.rd_pan[i].checked)
 {
    str1 = document.frm_ssi_registration.rd_pan[i].value;
	
	if(str1 == 'recived')
	{
	 document.getElementById("txt_pan_text").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_pan_text").disabled = true;
	 document.getElementById("txt_pan_text").value = '';
	 }
 }
}
}

if(id=='rd_place_of_business')
{
for (var i=0; i < document.frm_ssi_registration.rd_place_of_business.length; i++)
{
 if(document.frm_ssi_registration.rd_place_of_business[i].checked)
 {
    str1 = document.frm_ssi_registration.rd_place_of_business[i].value;
	
	if(str1 == 'Yes')
	{
	 document.getElementById("txt_place_of_business_text").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_place_of_business_text").disabled = true;
	 document.getElementById("txt_place_of_business_text").value = '';
	 }
 }
}
}


}
	
	</script>

</head>
<?php
//$cmb_sar_no = $_POST['cmb_sar_no'];
$sq = mysql_query("select * from ssi_registration where ssir_no='$_POST[cmb_sar_no]'");
while($row = mysql_fetch_assoc($sq))
{
$code = $row['ssir_no'];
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

<form name="frm_ssi_registration" action="../reports/update_ssi_registration.php" target="_blank" method="post" id="frm_ssi_registration">
<input type="text" name="txt_ssir_no_for_report" id="txt_ssir_no_for_report" size="10" value="<?php echo $row['ssir_no']; ?>" style="display:none"/>

<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>S S I REGISTRATION</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>SSIR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_ssir_no" id="txt_ssir_no" size="10"  onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo $row['ssir_no'] ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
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
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[ssir_no]'");


	while($r_form_token = mysql_fetch_assoc($sq_form_token))
	{
	  $sq_date = mysql_query("select date from client_info where token_no='$r_form_token[token_no]'");
	  while($r_form_token_date = mysql_fetch_assoc($sq_date))
	  {
	  echo "<tr><td>".$r_form_token['token_no'];
	  echo "</td><td>".$r_form_token_date['date'];
	  echo "</td></tr>";
	  }
	}
?>
</table></td></tr>

<tr><td width="380"><label><b>Name Of The Firm</b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_the_firm'] ?>"></td></tr>
<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietor"  <?php if($row['constitution']=='Proprietor'){ ?> checked="checked" <?php } ?>/>Proprietary
<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"  <?php if($row['constitution']=='Partnership'){ ?> checked="checked" <?php } ?>/>Partnership
<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"  <?php if($row['constitution']=='Private Limited'){ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td width="380"><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" disabled="disabled"/></td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"  value="<?php echo $row['name_of_authorized_signatory'] ?>" /></td></tr>

<tr><td rowspan="4"><label><b>Address Of Business Place</b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['address_of_business_place1'] ?>"  maxlength ="30"></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['address_of_business_place2'] ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['address_of_business_place3'] ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['address_of_business_place4'] ?>" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city'] ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state'] ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" value="<?php echo $row['pin_code'] ?>" /></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" value="<?php echo $row['pan_number'] ?>"  /></td></tr>


<tr><td align="center" colspan="2"><b>Proof Of Business Place</b></td></tr>
<tr><td>If Owned</td><td><input type="checkbox" name="electricity_bill_owned_b" id="electricity_bill_owned_b" value="yes"  <?php if($row['electricity_bill_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_b" id="muncipal_tax_reciept_owned_b" value="yes"  <?php if($row['muncipal_tax_reciept_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_b" id="passport_owned_b" value="yes"  <?php if($row['passport_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Passport 
<br /><input type="checkbox" name="driving_license_owned_b" id="driving_license_owned_b" value="yes"  <?php if($row['driving_license_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Driving License<br /><input type="checkbox" name="election_card_owned_b" id="election_card_owned_b" value="yes"  <?php if($row['election_card_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Election Card<br /><input type="checkbox" name="other_owned_b" id="other_owned_b" value="yes" onchange="display_other_owned_b()" <?php if($row['other_owned_b']=='yes')  
{ ?> checked="checked" <?php } ?> />Other <input type="text" name="txt_other_owned_b" id="txt_other_owned_b" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled" value="<?php echo $row['txt_other_owned_b'] ?>"/></td></tr>


<tr><td>If Rented</td><td><input type="checkbox" name="electricity_bill_rented_b" id="electricity_bill_rented_b" value="yes"  <?php if($row['electricity_bill_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_b" id="muncipal_tax_reciept_rented_b" value="yes"  <?php if($row['muncipal_tax_reciept_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_b" id="certificate_rented_b" value="yes"  <?php if($row['certificate_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?>/>Leave and License Agreement <br />
<input type="checkbox" name="chk_owner_no_objection_certificate_if_rented_business_place" id="chk_owner_no_objection_certificate_if_rented_business_place" value="yes"  <?php if($row['owner_no_objection_certificate_if_rented_business_place']=='yes')  
{ ?> checked="checked" <?php } ?>  />Owners No Objection Certification(Registered Or Notarized)<br />
<input type="checkbox" name="other_rented_b" id="other_rented_b" value="yes" onchange="display_other_rented_b()" <?php if($row['other_rented_b']=='yes')  
{ ?> checked="checked" <?php } ?> />Other <input type="text" name="txt_other_rented_b" id="txt_other_rented_b" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled" value="<?php echo $row['txt_other_rented_b'] ?>"/></td></tr>


<tr><td align="center" colspan="2"><b>Proof Of Residential Address Of Proprietor/All Partners/All Directors</b></td></tr>
<tr><td>If Owned</td><td><input type="checkbox" name="electricity_bill_owned_r" id="electricity_bill_owned_r" value="yes"  <?php if($row['electricity_bill_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_r" id="muncipal_tax_reciept_owned_r" value="yes"  <?php if($row['muncipal_tax_reciept_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_r" id="passport_owned_r" value="yes"  <?php if($row['passport_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Passport 
<br /><input type="checkbox" name="driving_license_owned_r" id="driving_license_owned_r" value="yes"  <?php if($row['driving_license_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Driving License<br /><input type="checkbox" name="election_card_owned_r" id="election_card_owned_r" value="yes"  <?php if($row['election_card_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Election Card<br /><input type="checkbox" name="other_owned_r" id="other_owned_r" value="yes" onchange="display_other_owned_r()" <?php if($row['other_owned_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Other <input type="text" name="txt_other_owned_r" id="txt_other_owned_r" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled" value="<?php echo $row['txt_other_owned_r'] ?>"/></td></tr>


<tr><td>If Rented</td><td>
<input type="checkbox" name="electricity_bill_rented_r" id="electricity_bill_rented_r" value="yes"  <?php if($row['electricity_bill_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Electricity Bill <br />
<input type="checkbox" name="muncipal_tax_reciept_rented_r" id="muncipal_tax_reciept_rented_r" value="yes"  <?php if($row['muncipal_tax_reciept_rented_r']=='yes')  { ?> checked="checked" <?php } ?>/> 
Municipal Tax Receipt<br />
<input type="checkbox" name="certificate_rented_r" id="certificate_rented_r" value="yes"  <?php if($row['certificate_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>Leave and License Agreement<br />


<input type="checkbox" name="chk_owner_no_objection_certificate_if_rented" id="chk_owner_no_objection_certificate_if_rented" value="yes"  <?php if($row['owner_no_objection_certificate_if_rented']=='yes')  
{ ?> checked="checked" <?php } ?>  />Owners No Objection Certification(Registered Or Notarized)<br />
<input type="checkbox" name="other_rented_r" id="other_rented_r" value="yes" onchange="display_other_rented_r()" <?php if($row['other_rented_r']=='yes')  
{ ?> checked="checked" <?php } ?>/>


Other <input type="text" name="txt_other_rented_r" id="txt_other_rented_r" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled" value="<?php echo $row['txt_other_rented_r'] ?>"/></td></tr>

<!--------------------------------------------------New Chnages -------------------------------------------------------------->
<tr><td><label><b>Area of Location:</b></label></td><td><select name="cmb_area_of_location" id="cmb_area_of_location" >
<?php echo "<option value = '$row[area_of_location]' >$row[area_of_location]</option>"; ?>
<option value="">Select</option><option>Rural</option><option>Urban</option><option>Metropolitan</option></select></td></tr>

<!------------------------- 6 may new changes -------------------------------->
<tr><td><label><b>Nature of Operation:</b></label></td><td><select name="cmb_nature_of_operation" id="cmb_nature_of_operation" >
<?php echo "<option value = '$row[nature_of_operation]' >$row[nature_of_operation]</option>"; ?>
<option>PERENNIAL </option><option>SEASONAL</option><option>CASUAL</option></select></td></tr>


<tr><td><label><b>Nature of Activity:</b></label></td><td><select name="cmb_nature_of_activity" id="cmb_nature_of_activity" >
<?php echo "<option value = '$row[nature_of_activity]' >$row[nature_of_activity]</option>"; ?>
<option>Manufacturing/Assembling</option><option>Processing</option><option>Job Work</option><option>Repairing/Servicing</option></select></td></tr>

<tr><td><label><b>Commodity Dealt In:</b></label></td><td><input type="text" name="txt_commodity_dealt_in" id="txt_commodity_dealt_in" value="<?php echo $row['commodity_dealt_in'] ?>" /></td></tr>

<tr><td><label><b>Category of Business:</b></label></td><td><select name="cmb_category_of_business" id="cmb_category_of_business">
<?php echo "<option value = '$row[category_of_business]' >$row[category_of_business]</option>"; ?>
<option>MICRO</option><option>SMALL </option><option>LARGE</option></select></td></tr>

<tr><td><b>Annual Turn Over</b></td><td><input type="text" name="txt_annual_turn_over" id="txt_annual_turn_over" value="<?php echo $row['annual_turn_over'] ?>" /></td></tr>

<tr><td><b>Annual Production</b></td><td><input type="text" name="txt_annual_production" id="txt_annual_production" value="<?php echo $row['annual_production'] ?>" /></td></tr>

<tr><td><b>Annual Production In Units</b></td><td><input type="text" name="txt_annual_production_in_units" id="txt_annual_production_in_units" value="<?php echo $row['annual_production_in_units'] ?>" /></td></tr>
<!------------------------------------------------------------------------------------------------------->

<tr><td colspan="4"><label><b><center>Investment In Fixed Assets(In Rs)</center></b></label></td></tr>
<tr><td><b>land</b></td><td><input type="text" name="txt_land" id="txt_land"  value="<?php echo $row['land'] ?>" /></td></tr>
<tr><td><b>Building</b></td><td><input type="text" name="txt_building" id="txt_building"  value="<?php echo $row['building'] ?>" /></td></tr>
<tr><td><b>Plant and Machinery</b></td><td><input type="text" name="txt_plant_and_machinery" id="txt_plant_and_machinery"  value="<?php echo $row['plant_and_machinery'] ?>" /></td></tr>
<tr><td><b>Plant and Machinery</b></td><td><input type="text" name="txt_other_fixed_asset" id="txt_other_fixed_asset"  value="<?php echo $row['other_fixed_asset'] ?>" /></td></tr>
<tr><td><b>Total</b></td><td><input type="text" name="txt_total" id="txt_total"  value="<?php echo $row['total'] ?>" /></td></tr>
<tr><td><b>Investment in Plant & Machinery(Original value Rs.)<br />(Details to be Furnished at Appendix B)</b></td><td><input type="text" name="txt_investment_in_plant_and_machinery" id="txt_investment_in_plant_and_machinery"  value="<?php echo $row['investment_in_plant_and_machinery'] ?>" /></td></tr>
</table>

<table width="750" border="1">
<tr><td colspan="8"><b><center>Raw Material Requirement</b></center></td></tr>
<tr style="display:none;"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="35"><b><center>Sr.No</center></b></td><td width="180"><b><center>Name</center></b></td><td width="100"><b><center>Item Code</center></b></td><td width="150"><b><center>Imported/Indigenous</b></center></td><td width="100"><b><center>Annual Consumption Value In Rs.</center></b></td></tr>
</table>
<table width="750" id="dataTable" border="1">
<?php 
$i=1;
$sql_rm = mysql_query("select * from ssi_reg_raw_material_requirement where ssi_no='$_POST[cmb_sar_no]' order by sr_no");
while($row_rm = mysql_fetch_assoc($sql_rm))
{

?>

<tr><TD width="5" style="display:none;"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td><td width="100"><input type="text" name="txt_name" id="txt_name" value="<?php echo $row_rm['name']; ?>" size="30"/>
</td>
<td width="40"><input type="text" name="txt_item_code" id="txt_item_code" size="15" value="<?php echo $row_rm['item_code']; ?>" /></td>
<td width="170"><input type="text" name="txt_imported_indigenous" id="txt_imported_indigenous" size="15" value="<?php echo $row_rm['imported_indigenous']; ?>" /></td>
<td width="100"><input type="text" name="txt_annual_consumption_value" id="txt_annual_consumption_value" size="10" value="<?php echo $row_rm['annual_consumption_value']; ?>" onfocus="calctotal()"  onblur="calctotal()" /></td>
<?php
$i = $i + 1;
 } ?>
</tr>
</table> 

<table width="750">
<tr><td width="625"><b>Total</b></td><td><input type="text" name="txt_total_value" id="txt_total_value" size="10" value="<?php echo $row['total_value'] ?>" /></td></tr>
</table>
<table width="750">

<!---------------------6 may new change-------------------------------------->
<tr><td><b>Date of Installation of Machinery</b></td><td><input type="text" name="txt_date_of_intallation_machinery" id="txt_date_of_intallation_machinery" value="<?php echo dateconvert($row['date_of_intallation_machinery'])?>"   disabled="disabled" /><button id="f_btn3">...</button></td></tr>
<!-------------------------------------------------------->

<tr><td><b>Power load(1 H.P.=0.795 K.W.) HP/K.W.</b></td><td><input type="text" name="txt_hp" id="txt_hp" value="<?php echo $row['hp'] ?>" /><b>/</b><input type="text" name="txt_kw" id="txt_kw" value="<?php echo $row['kw'] ?>" /></td></tr>

<tr><td colspan="4"><center><b>Employment</b></center></td></tr>
<tr><td><b>Managerial & Officer Staff</b></td><td><input type="text" name="txt_managerial_and_officer_staff" id="txt_managerial_and_officer_staff" value="<?php echo $row['managerial_and_officer_staff'] ?>" /></td></tr>

<tr><td><b>Supervisory and Workers</b></td><td><input type="text" name="txt_supervisory_and_workers" id="txt_supervisory_and_workers" value="<?php echo $row['supervisory_and_workers'] ?>" /></td></tr>

<tr><td><b>Whether Registered under Factories Act</b></td><td><b>Yes</b><input type="radio" name="rdb_whether_reg_under_factories_act" id="rdb_whether_reg_under_factories_act" value="Yes" <?php if($row['whether_reg_under_factories_act']=='Yes')  
{ ?> checked="checked" <?php } ?> /><b>No</b><input type="radio" name="rdb_whether_reg_under_factories_act" id="rdb_whether_reg_under_factories_act" value="No" <?php if($row['whether_reg_under_factories_act']=='No')  
{ ?> checked="checked" <?php } ?> /></td></tr>
<!---------------------------------------------------------------------------------------------->
<tr><td><label><b>Date Of Commencement of Business</b></label></td><td><input type="text" name="txt_date_of_commencement" id="txt_date_of_commencement" size="10" value="<?php echo dateconvert($row['date_of_commencement'])?>"  disabled="disabled" /><button id="f_btn2">...</button></td></tr>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" value="<?php echo $row['estimated_charges'] ?>"></td></tr>

<tr><td><label><b>Shop Act License</b></label></td><td><input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="recived" <?php if($row['shop_act_license']=='recived'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="not recived" <?php if($row['shop_act_license']=='not recived')  { ?> checked="checked" <?php } ?>/>Not Received</td></tr>


<tr><td><label><b>Grampanchayat No Objection Certificate</b></label></td><td><input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="recived" <?php if($row['grampanchayat_noc']=='recived'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="not recived" <?php if($row['grampanchayat_noc']=='not recived'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>


<tr><td><label><b>P A N of (Proprietor/Partnership <br />/Private Limited Company & Partners/Directors)</b></label></td><td><input type="radio" name="rd_pan" id ="rd_pan" value="recived" onclick="displayothertext(this.id)" <?php if($row['pan']=='recived'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_pan" id ="rd_pan" value="not recived" onclick="displayothertext(this.id)" <?php if($row['pan']=='not recived'){ ?> checked="checked" <?php } ?>/>Not Received<br /><input type="text" name="txt_pan_text" id="txt_pan_text" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled" value="<?php echo $row['pan_text'] ?>"/></td></tr>


<tr><td><label><b>Details of Plant and Machinary Owned</b></label></td><td><input type="text" name="txt_details_of_plant_and_machinary_owned" id="txt_details_of_plant_and_machinary_owned" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="200" value="<?php echo $row['details_of_plant_and_machinary_owned'] ?>"></td></tr>

<tr><td><label><b>Is there any additional Place of Business</b></label></td><td><input type="radio" name="rd_place_of_business" id ="rd_place_of_business" value="Yes" onclick="displayothertext(this.id)" <?php if($row['place_of_business']=='Yes'){ ?> checked="checked" <?php } ?>/>Yes<input type="radio" name="rd_place_of_business" id ="rd_place_of_business" value="No" onclick="displayothertext(this.id)" <?php if($row['place_of_business']=='No'){ ?> checked="checked" <?php } ?>/>No &nbsp; <input type="text" name="txt_place_of_business_text" id="txt_place_of_business_text" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled" value="<?php echo $row['place_of_business_text'] ?>"/></td></tr>


<tr><td colspan="2" align="center"><b>Cancelled Cheque of Current Account</b></td></tr>
<tr><td><label><b>Name Of Bank</b></label></td><td><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_bank'] ?>"></td></tr>
<tr><td><label><b>Branch</b></label></td><td><input type="text" name="txt_branch" id="txt_branch" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['branch'] ?>"></td></tr>
<tr><td><label><b>Account Number</b></label></td><td><input type="text" name="txt_account_number" id="txt_account_number" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_bank'] ?>"></td></tr>
<tr><td><label><b>MICR code</b></label></td><td><input type="text" name="txt_micr_code" id="txt_micr_code" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['micr_code'] ?>"></td></tr>


<tr><td><label><b>Request Letter On Letterhead Of the Company</b></label></td><td><input type="radio" name="rd_request_letter" id ="rd_request_letter" value="recived"  <?php if($row['request_letter']=='recived'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_request_letter" id ="rd_request_letter" value="not recived"   <?php if($row['request_letter']=='not recived'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>


<!----------------------new 6 may chnages-------------------------------------->
<tr><td><label><b>Stamp and Signature On Form</b></label></td><td><input type="radio" name="rd_stamp_and_signature_on_form" id ="rd_stamp_and_signature_on_form" value="recived" <?php if($row['stamp_and_signature_on_form']=='recived'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_stamp_and_signature_on_form" id ="rd_stamp_and_signature_on_form" value="not recived" <?php if($row['stamp_and_signature_on_form']=='not recived'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<!-------------------------------------------------->


<tr><td><label><b>Electricity Load in the Factory</b></label></td><td><input type="text" name="txt_electricity_load_in_factory" id="txt_electricity_load_in_factory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['electricity_load_in_factory'] ?>"></td></tr>

<tr><td><label><b>If Partnership Firm : Partnership Deed</b></label></td><td><input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="recived"   <?php if($row['partnership_deed']=='recived'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="not recived" <?php if($row['partnership_deed']=='not recived'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>If Private Limited Company :<br /> Memorandum and Articles of Association</b></label></td><td><input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="recived" <?php if($row['memorandum_and_articles_of_association']=='recived'){ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="not recived" <?php if($row['memorandum_and_articles_of_association']=='not recived'){ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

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
<center><input type="button" name="btn_ssi_registration" id="btn_ssi_registration" value="Save" onclick="update_ssi_registration()"   /></center>
</td></tr> -->


<tr><td id="bt_save" colspan="2">
<center>
<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_ssi_registration" id="btn_ssi_registration" value="Update" onclick="update_ssi_registration();button_enable();"   /><!--<input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /> -->
<?php
complete_forms('ssi_registration','ssir_no',$_POST['cmb_sar_no'], 'Update');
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
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms('ssi_registration','ssir_no',$_POST['cmb_sar_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_ssi_registration_print" id="btn_ssi_registration_print" value="Print" /></center></td></tr>
</form>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('ssi_registration','ssir_no','Form',$_POST['cmb_sar_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('ssi_registration','ssir_no',$_POST['cmb_sar_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('ssi_registration','ssir_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'SSI REGISTRATION','update_ssi_registration.php',$_POST,'cmb_sar_no',$code, 'Update');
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
        inputField : "txt_date_of_intallation_machinery",
        trigger    : "f_btn3",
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