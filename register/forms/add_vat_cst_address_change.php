
<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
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
 }
 
 
 else if(id=='other_rented_b')
{
 if(document.frm_vat_cst_address_change.other_rented_b.checked == true)
 {
     document.getElementById("txt_other_rented_b").disabled = false;
 }
   else
    document.getElementById("txt_other_rented_b").disabled = true;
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

function show_address()
{

document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;
var str1 = '';
		for (var i=0; i < document.frm_vat_cst_address_change.rdb_addr.length; i++)
  		 {
   			if (document.frm_vat_cst_address_change.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_vat_cst_address_change.rdb_addr[i].value;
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
xmlhttp.open("GET","show_address_vat_cst_address_change.php?id="+str+"&id1="+str1,true);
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

   var a = document.getElementById("txt_vcac_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_old_address_of_business_place1").value;
  	  var h = document.getElementById("txt_old_city").value;
	  var i = document.getElementById("txt_old_pincode").value;
	  var j = document.getElementById("txt_old_state").value;
	  var k = document.getElementById("txt_new_address_of_business_place1").value;
	  var l = document.getElementById("txt_new_city").value;
	  var m = document.getElementById("txt_new_pincode").value;
	  var n = document.getElementById("txt_new_state").value;	  
      
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	  
	  var btn = document.getElementById("btn_vat_cst_address_change");
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!=''&& h!=''&& i!=''&& j!=''&& k!=''&& l!=''&& m!=''&& n!='')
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
    <title>VAT CST ADDRESS CHANGE</title>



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
	
	
$count = 0;
$sql1=mysql_query("SELECT vcac_no from vat_cst_address_change order by vcac_no");
while($row1 = mysql_fetch_assoc($sql1))
{
$count = $count + 1;
}
$var = $count + 1;
$code = 'VCAC'.$var;
$date =date('d-m-Y');
?> 


<form name="frm_vat_cst_address_change" action="#" method="post" id="frm_vat_cst_address_change">
<table align="center" border="1" width="750">
<tr><td colspan="4"><h2><center>VAT CST ADDRESS CHANGE</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>VCAC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_vcac_no" id="txt_vcac_no" size="10"  disabled="disabled" value="<?php echo $code; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10"  value="<?php echo $date; ?>" disabled="disabled" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" onchange="show_address()" disabled="disabled">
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

<tr style="display:none;"><td width="380" ><b>Address Type</b></td><td><input type="radio" name="rdb_addr" id="rdb_addr" value="Permanent" onclick="show_address()" checked="checked" /><b>Permanent</b>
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

<tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"><input type="text" name="txt_cust_code" id="txt_cust_code" value ="<?php  echo $client_code ;?>"  style="display:none"/></td></tr>

<!--<tr style="display:none;"><td><label><b>Cust code<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" size="30"    maxlength ="30" disabled="disabled" ></td></tr> -->

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Proprietory')  
{ ?> checked="checked" <?php } } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Partnership')  
{ ?> checked="checked" <?php } } ?>/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>


<tr><td align="center" colspan="2"><b>Old Address Of Business Place</b></td></tr>
<tr><td rowspan="4"><label><b>Address<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_address_of_business_place1" id="txt_old_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>" ></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place2" id="txt_old_address_of_business_place2" size="50" maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>" disabled="disabled"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place3" id="txt_old_address_of_business_place3" size="50" maxlength ="30" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>" ></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place4" id="txt_old_address_of_business_place4" size="50" maxlength ="30" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>" ></td></tr>
<tr><td><label><b>City<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_city" id="txt_old_city" size="30"  maxlength ="50" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"></td></tr>
<tr><td><label><b>State<font color="#FF0000"></font></b></label></td><td><input type="text" name="txt_old_state" id="txt_old_state" size="30"   maxlength ="30" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"></td></tr>
<tr><td><label><b>Pincode<font color="#FF0000"></font></b></label></td><td><input type="text" name="txt_old_pincode" id="txt_old_pincode" size="30"   maxlength ="30" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"></td></tr>
<tr><td><label><b>PAN No<font color="#FF0000"></font></b></label></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" size="30"   maxlength ="30"  disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>"></td></tr>

<tr><td><label><b>Financial Year<font color="#FF0000"></font></b></label></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" size="30"   maxlength ="30" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>"  /></td></tr>
<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>" /></td></tr>
</tbody></table>
<table align="center" border="1" width="750">


<tr><td><b>CHANGED SHOP ACT LICENSE</b></td><td><input type="radio" name="rdb_shop_act_lic" id="rdb_shop_act_lic" value="Recived"  />Recived<input type="radio" name="rdb_shop_act_lic" id="rdb_shop_act_lic" value="Not Recived"  />Not Recived</td></tr>


<tr><td><b>VAT TIN NO</b></td><td><input type="text" name="txt_vat_tin" id="txt_vat_tin"  /></td></tr>

<tr><td><b>AMOUNT RECEIVED</b></td><td><input type="text" name="txt_amount_recived" id="txt_amount_recived"  /></td></tr>
<tr><td><b>BALANCE AMOUNT</b></td><td><input type="text" name="txt_balance_amount" id="txt_balance_amount"  /></td></tr>
<tr><td><b>REMAINING AMOUNT</b></td><td><input type="text" name="txt_remaining_amount" id="txt_remaining_amount"  /></td></tr>


<tr><td align="center" colspan="2"><b>New Address Of Business Place</b></td></tr>
<tr><td rowspan="4"><label><b>Address<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_new_address_of_business_place1" id="txt_new_address_of_business_place1" size="50"  maxlength ="50"></td></tr>
<tr><td><input type="text" name="txt_new_address_of_business_place2" id="txt_new_address_of_business_place2" size="50" maxlength ="30"></td></tr>
<tr><td><input type="text" name="txt_new_address_of_business_place3" id="txt_new_address_of_business_place3" size="50" maxlength ="30"></td></tr>
<tr><td><input type="text" name="txt_new_address_of_business_place4" id="txt_new_address_of_business_place4" size="50" maxlength ="30"></td></tr>
<tr><td><label><b>City<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_new_city" id="txt_new_city" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr>
<tr><td><label><b>State<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_new_state" id="txt_new_state" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr>
<tr><td><label><b>Pincode<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_new_pincode" id="txt_new_pincode" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr>


<tr><td align="center" colspan="2"><b>Proof Of Business Place</b></td></tr>
<tr><td width="380">If Owned</td><td><input type="checkbox" name="electricity_bill_owned_b" id="electricity_bill_owned_b" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_b" id="muncipal_tax_reciept_owned_b" value="yes"/> Municipal Tax Receipt<br />
<input type="checkbox" name="chk_noc" id="chk_noc" value="Noc"   />NOC <br>
<input type="checkbox" name="other_owned_b" id="other_owned_b" value="yes"  onchange="display_other_text(this.id)" />Other <input type="text" name="txt_other_owned_b" id="txt_other_owned_b" size="20" disabled="disabled" />
<tr><td>

If Rented</td><td><input type="checkbox" name="electricity_bill_rented_b" id="electricity_bill_rented_b" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_b" id="muncipal_tax_reciept_rented_b" value="yes"/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_b" id="certificate_rented_b" value="yes"/>Leave and License Agreement <br />Owners No Objection CertificationOn Rs.100 /- Stamp Paper<br /><input type="checkbox" name="other_rented_b" id="other_rented_b" value="yes"  onchange="display_other_text(this.id)"/>Other <input type="text" name="txt_other_rented_b" id="txt_other_rented_b" size="20" disabled="disabled"/></td></tr>

<tr><td><label><b>&nbsp;P A N of <br />(Proprietor/Partnership/Private Limited Company)</b></label></td><td><input type="radio" name="rd_pan" id ="rd_pan" value="Received" onclick="display_text(this.id)"/>Received<input type="radio" name="rd_pan" id ="rd_pan" value="Not Received" onclick="display_text(this.id)"/>Not Received  <br /><label><b>P A N Number</b></label> <input type="text" name="txt_pan_number" id="txt_pan_number" size="30" disabled="disabled"/></td></tr>

<tr><td><label><b>Shop Act License</b></label></td><td><input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Received"/>Received<input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Not Received"/>Not Received</td></tr>

<tr><td><label><b>Letterhead with Stamp and Sign</b></label></td><td><input type="radio" name="rd_letter" id ="rd_letter" value="Received"/>Received<input type="radio" name="rd_letter" id ="rd_letter" value="Not Received"/>Not Received</td></tr>

<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50"></td></tr>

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
while($row_for_emp = mysql_fetch_array($result)) 
{
echo "<option value='$row_for_emp[emp_no]'>$row_for_emp[emp_name]</option>";
}

?>
</select></td></tr>

<tr ><td id="bt_save" colspan="2">
<center><input type="button" name="btn_vat_cst_address_change" id="btn_vat_cst_address_change" value="Save" onclick="add_vat_cst_address_change();show_generic_code();"   /></center>
</td></tr>

<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="vat_cst_address_change" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="vcac_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="VAT AND CST ADDRESS CHANGE" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_vat_cst_address_change.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_vcac_no" />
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
generic_remarks('vat_cst_address_change','vcac_no',$code,'Add','VCAC');
?>
</tr></table>



<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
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