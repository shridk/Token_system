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
	
   
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Excise Registration</title>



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
<title>EXCISE REGISTRATION</title>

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
	
	
	function show_address()
{

document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;
var str1 = '';
		for (var i=0; i < document.frm_excise_registration.rdb_addr.length; i++)
  		 {
   			if (document.frm_excise_registration.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_excise_registration.rdb_addr[i].value;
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
xmlhttp.open("GET","show_address_tantative_project_balance_sheet.php?id="+str+"&id1="+str1,true);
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

  var a = document.getElementById("txt_er_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_address_of_business_place1").value;
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	  var btn = document.getElementById("btn_excise_registration");
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='')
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



	
	function display_other_text(id)
{

 if(id=='other_owned_b')
 {
   if(document.frm_excise_registration.other_owned_b.checked == true)
 {
     document.getElementById("txt_other_owned_b").disabled = false;
 }
   else  
     document.getElementById("txt_other_owned_b").disabled = true;
 }
 
 
 else if(id=='other_rented_b')
{
 if(document.frm_excise_registration.other_rented_b.checked == true)
 {
     document.getElementById("txt_other_rented_b").disabled = false;
 }
   else
    document.getElementById("txt_other_rented_b").disabled = true;
}

 else if(id=='other_owned_r')
 {
  if(document.frm_excise_registration.other_owned_r.checked == true)
 {
     document.getElementById("txt_other_owned_r").disabled = false;
 }
 else
 document.getElementById("txt_other_owned_r").disabled = true;
 }
 
 else if(id=='other_rented_r')
 {
  if(document.frm_excise_registration.other_rented_r.checked == true)
 {
     document.getElementById("txt_other_rented_r").disabled = false;
 }
 else
 document.getElementById("txt_other_rented_r").disabled = true; 
 }
 
  
}

function display_text(id)
{
if(id=='rd_profession_tax_no')
{
for (var i=0; i < document.frm_excise_registration.rd_profession_tax_no.length; i++)
{
 if(document.frm_excise_registration.rd_profession_tax_no[i].checked)
 {
    str1 = document.frm_excise_registration.rd_profession_tax_no[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_profession_tax_no_text").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_profession_tax_no_text").disabled = true;
	 document.getElementById("txt_profession_tax_no_text").value = '';
	 }
 }
}
}


if(id=='rd_vat_registration')
{
for (var i=0; i < document.frm_excise_registration.rd_vat_registration.length; i++)
{

 if(document.frm_excise_registration.rd_vat_registration[i].checked)
 {
    str1 = document.frm_excise_registration.rd_vat_registration[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_vat_registration").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_vat_registration").disabled = true;
	 document.getElementById("txt_vat_registration").value = '';
	 }
 }
}
}


if(id=='rd_iec_registration')
{
for (var i=0; i < document.frm_excise_registration.rd_iec_registration.length; i++)
{
 if(document.frm_excise_registration.rd_iec_registration[i].checked)
 {
    str1 = document.frm_excise_registration.rd_iec_registration[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_iec_registration").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_iec_registration").disabled = true;
	 document.getElementById("txt_iec_registration").value = '';
	 }
 }
}
}

}

	
	</script>

</head>

<?php
$count = 0;
$sql=mysql_query("SELECT er_no  from excise_registration");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'ER'.$var;

?>

<form name="frm_excise_registration" action="#" method="post" id="frm_excise_registration">
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>EXCISE REGISTRATION</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>ER No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_er_no" id="txt_er_no" size="10" disabled="disabled" value="<?php echo $code; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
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

<tr style="display:none"><td width="380" ><b>Address Type</b></td><td><input type="radio" name="rdb_addr" id="rdb_addr" value="Permanent" onclick="show_address()" /><b>Permanent</b>
<input type="radio" name="rdb_addr" id="rdb_addr" value="Residential" onclick="show_address()" /><b>Residential</b>
</td></tr></table>
<table id="tblresaddr" border="1"  align="center" width="750"><tbody></tbody></table>
<table id="tblhideresaddr" border="1"  align="center" width="750"><tbody>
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

<tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php  echo $client_code ;?>"  style="display:none"/></td></tr>

<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled"/> </td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Proprietory')  
{ ?> checked="checked" <?php } } ?> checked="checked"/><b>Proprietary</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" onclick="display_wheter_for()" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Partnership')  
{ ?> checked="checked" <?php } } ?> /><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/><b>Private Limited</b></td></tr>

<!--<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary"/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"/>Private Limited</td></tr> -->

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

<!--<tr><td rowspan="4"><label><b>Address Of Business Place <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="200"></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place2" id = "txt_address_of_business_place2" size = "50" /></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place3" id = "txt_address_of_business_place3" size = "50" /></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place4" id = "txt_address_of_business_place4" size = "50" /></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr> -->

<tr><td rowspan="4"><label><b>Address Of Business Place<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"  maxlength ="30"></td></tr>

<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"  maxlength ="30"></td></tr>

<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>"></td></tr>

<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>"></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"></td></tr>

<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"></td></tr>

<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" /></td></tr>

</tbody></table>
<table align="center" border="1" width="750">




<tr><td align="center" colspan="2"><b>Proof Of Business Place</b></td></tr>
<tr><td width="380"><b>If Owned</b></td><td><input type="checkbox" name="electricity_bill_owned_b" id="electricity_bill_owned_b" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_b" id="muncipal_tax_reciept_owned_b" value="yes"/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_b" id="passport_owned_b" value="yes"/>Passport 
<br /><input type="checkbox" name="driving_license_owned_b" id="driving_license_owned_b" value="yes"/>Driving License<br /><input type="checkbox" name="election_card_owned_b" id="election_card_owned_b" value="yes"/>Election Card<br /><input type="checkbox" name="other_owned_b" id="other_owned_b" value="yes"  onchange="display_other_text(this.id)" />Other <input type="text" name="txt_other_owned_b" id="txt_other_owned_b" size="20" disabled="disabled" /></td></tr>

<tr><td><b>If Rented</b></td><td><input type="checkbox" name="electricity_bill_rented_b" id="electricity_bill_rented_b" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_b" id="muncipal_tax_reciept_rented_b" value="yes"/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_b" id="certificate_rented_b" value="yes"/>Leave and License Agreement Owners No<br /> Objection Certification(Registered Or Notarized)<br /><input type="checkbox" name="other_rented_b" id="other_rented_b" value="yes"  onchange="display_other_text(this.id)"/>Other <input type="text" name="txt_other_rented_b" id="txt_other_rented_b" size="20" disabled="disabled"/></td></tr>




<tr><td align="center" colspan="2"><b>Proof Of Residential Address Of Proprietor/All Partners/All Directors</b></td></tr>
<tr><td><b>If Owned</b></td><td><input type="checkbox" name="electricity_bill_owned_r" id="electricity_bill_owned_r" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_r" id="muncipal_tax_reciept_owned_r" value="yes"/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_r" id="passport_owned_r" value="yes"/>Passport 
<br /><input type="checkbox" name="driving_license_owned_r" id="driving_license_owned_r" value="yes"/>Driving License<br /><input type="checkbox" name="election_card_owned_r" id="election_card_owned_r" value="yes"/>Election Card<br /><input type="checkbox" name="other_owned_r" id="other_owned_r" value="yes"  onchange="display_other_text(this.id)"/>Other <input type="text" name="txt_other_owned_r" id="txt_other_owned_r" size="20" disabled="disabled"  /></td></tr>

<tr><td><b>If Rented</b></td><td><input type="checkbox" name="electricity_bill_rented_r" id="electricity_bill_rented_r" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_r" id="muncipal_tax_reciept_rented_r" value="yes"/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_r" id="certificate_rented_r" value="yes"/>Leave and License Agreement Owners No<br /> Objection Certification(Registered Or Notarized)<br /><input type="checkbox" name="other_rented_r" id="other_rented_r" value="yes"  onchange="display_other_text(this.id)"/>Other <input type="text" name="txt_other_rented_r" id="txt_other_rented_r" size="20" disabled="disabled" /></td></tr>



<tr><td><label><b>Date Of Commencement of Business</b></label></td><td><input type="text" name="txt_date_of_commencement" id="txt_date_of_commencement" size="20" disabled="disabled"/><button id="f_btn2">...</button></td></tr>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50"></td></tr>

<tr><td><label><b>Shop Act License</b></label></td><td><input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Received"/><b>Received</b><input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Not Received"/><b>Not Received</b></td></tr>
<tr><td><label><b>Grampanchayat No Objection Certificate</b></label></td><td><input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="Received"/><b>Received</b><input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="Not Received"/><b>Not Received</b></td></tr>

<tr><td><label><b>P A N of (Proprietor/Partnership <br />/Private Limited Company & Partners/Directors)</b></label></td><td><input type="text" name="txt_pan" id ="txt_pan" size="50" /></td></tr>


<tr><td><label><b>PAN Of Premises To Be Registered</b></label></td><td><input type="radio" name="rd_pan_of_premisis" id ="rd_pan_of_premisis" value="Yes"/><b>Yes</b><input type="radio" name="rd_pan_of_premisis" id ="rd_pan_of_premisis" value="No"/><b>No</b></td></tr>

<tr><td><label><b>Vat Registration</b></label></td><td><input type="radio" name="rd_vat_registration" id ="rd_vat_registration" value="yes" onclick="display_text(this.id)"/><b>Yes</b><input type="radio" name="rd_vat_registration" id ="rd_vat_registration" value="no" onclick="display_text(this.id)"/><b>No</b> <input type="text" name="txt_vat_registration" id="txt_vat_registration" size="20" disabled="disabled"  /></td></tr>

<tr><td><label><b>IEC Registration</b></label></td><td><input type="radio" name="rd_iec_registration" id ="rd_iec_registration" value="yes" onclick="display_text(this.id)"/><b>Yes</b><input type="radio" name="rd_iec_registration" id ="rd_iec_registration" value="no" onclick="display_text(this.id)"/><b>No</b> <input type="text" name="txt_iec_registration" id="txt_iec_registration" size="20" disabled="disabled"  /></td></tr>


<tr><td colspan="2" align="center"><b>Cancelled Cheque of Current Account</b></td></tr>
<tr><td><label><b>Name Of Bank</b></label></td><td><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>Branch</b></label></td><td><input type="text" name="txt_branch" id="txt_branch" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>Account Number</b></label></td><td><input type="text" name="txt_account_number" id="txt_account_number" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>MICR code</b></label></td><td><input type="text" name="txt_micr_code" id="txt_micr_code" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Type Of Registration</b></label></td><td><input type="radio" name="rd_type_of_registration" id ="rd_type_of_registration" value="Voluntary"/><b>Voluntary</b><input type="radio" name="rd_type_of_registration" id ="rd_type_of_registration" value="Exceeding Turnover Limit"/><b>Exceeding Turnover Limit</b> </td></tr>
<tr><td><label><b>Request Letter On Letterhead</b></label></td><td><input type="radio" name="rd_request_letter" id ="rd_request_letter" value="Received"/><b>Received</b><input type="radio" name="rd_request_letter" id ="rd_request_letter" value="Not Received"/><b>Not Received</b></td></tr>


<tr><td><label><b>Two Passport Size Color Photos</b></label></td><td><input type="radio" name="rd_photo" id ="rd_photo" value="Received"/><b>Received</b><input type="radio" name="rd_photo" id ="rd_photo" value="Not Received"/><b>Not Received</b></td></tr>

<tr><td><label><b>If Partnership Firm : Partnership Deed</b></label></td><td><input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="Received"/><b>Received</b><input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="Not Received"/><b>Not Received</b></td></tr>
<tr><td><label><b>If Private Limited Company :<br /> Memorandum and Articles of Association</b></label></td><td><input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="Received"/><b>Received</b><input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="Not Received"/><b>Not Received</b></td></tr>

<tr><td><label><b>Profession Tax Number of (Proprietor/Partnership <br />/Private Limited Company & Partners/Directors)</b></label></td><td><input type="radio" name="rd_profession_tax_no" id ="rd_profession_tax_no" value="yes" onclick="display_text(this.id)"/><b><b>Yes</b></b><input type="radio" name="rd_profession_tax_no" id ="rd_profession_tax_no" value="no" onclick="display_text(this.id)"/><b>No</b> <input type="text" name="txt_profession_tax_no_text" id="txt_profession_tax_no_text" size="20" disabled="disabled" /></td></tr>


<tr style="display:none"><td><label><b>Prepared By</b></label></td>
<td><select name="txt_prepared_by" id="txt_prepared_by">
<option value=''>Select</option>
<?php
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

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>
</select></td></tr>

<!--<tr><td colspan="2">
<center><input type="button" name="btn_excise_registration" id="btn_excise_registration" value="Save" onclick="add_excise_registration()" /></center>
</td></tr> -->
<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_excise_registration" id="btn_excise_registration" value="Save" onclick="add_excise_registration();show_generic_code();"/></center>
</td></tr>

<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="excise_registration" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="er_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="EXCISE REGISTRATION" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_excise_registration.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_er_no" />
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
generic_remarks('excise_registration','er_no',$code,'Add','ER');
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