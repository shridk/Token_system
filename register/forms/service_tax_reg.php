<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
	
function btn_printenable(form)
{
var objA1 = document.getElementById('btn_add_service_tax_reg');
var objA2 = document.getElementById('add_new');

var a = document.getElementById('txt_str_no').value;
var b = document.getElementById('cmb_token_no').value;
var c = document.getElementById('txt_name_of_firm').value;
var d = document.getElementById('txt_name_of_signatory').value;
var e = document.getElementById('txt_add_of_place').value;

if(a!='' && b!='select' && c!='' && d!='' && e!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
  bt_create_task.style.display ='block' ;
  bt_save.style.display ='none';
}
}

function showpartnershipbox()
{
  for (var i=0; i < document.service_tax_reg.rdb_constitution.length; i++)
  		 {
   			if (document.service_tax_reg.rdb_constitution[i].checked)
     		 {
       			 var constitution = document.service_tax_reg.rdb_constitution[i].value;
     		 }
   		}
		
		if(constitution == 'partnership')
		{
		  document.getElementById("txt_partnership_firm").disabled= false;
		  document.getElementById("pan_of_proprietor").disabled= true;
		  document.getElementById("chk_partnership").disabled= false;
		  document.getElementById("chk_private_limited").disabled= true;
		  document.getElementById("chk_directors").disabled= true;
		}
		else
		{
		  document.getElementById("txt_partnership_firm").disabled= true;
		}
		
		if(constitution == 'proprietory')
		{
		  document.getElementById("pan_of_proprietor").disabled= false;
		  document.getElementById("chk_partnership").disabled= true;
		  document.getElementById("chk_private_limited").disabled= true;
		  document.getElementById("chk_directors").disabled= true;
		}
		
		
		if(constitution == 'pvt_ltd')
		{
		  document.getElementById("txt_private_limited").disabled= false;
		  document.getElementById("pan_of_proprietor").disabled= true;
		  document.getElementById("chk_partnership").disabled= true;
		  document.getElementById("chk_private_limited").disabled= false;
		  document.getElementById("chk_directors").disabled= false;
		}
		else
		{
		 document.getElementById("txt_private_limited").disabled= true;
		}
}

function showamount()
{
 for(var i=0;i<document.service_tax_reg.rdb_amount_received.length;i++)
 {
   if(document.service_tax_reg.rdb_amount_received[i].checked)
   {
     var amount_received=document.service_tax_reg.rdb_amount_received[i].value;
   }
 }
  
  if(amount_received=='yes')
  {
  document.getElementById("txt_amount").disabled=false;
  }
  else
  {
      document.getElementById("txt_amount").disabled=true;
  }
}

function showbankdetails()
{
  for (var i=0; i < document.service_tax_reg.rdb_estimated_charges_by.length; i++)
  		 {
   			if (document.service_tax_reg.rdb_estimated_charges_by[i].checked)
     		 {
       			 var charges_by = document.service_tax_reg.rdb_estimated_charges_by[i].value;
     		 }		 
			 
   		}
		
		if(charges_by == 'cheque')
		{
		  document.getElementById("txt_bank_name").disabled=false;
		  document.getElementById("txt_bank_branch").disabled=false;
		  document.getElementById("txt_cheque_no").disabled=false;
		  document.getElementById("txt_cheque_date").disabled=false;
		  document.getElementById("f_btn").disabled=false;		  
		}
		else
		{
		   document.getElementById("txt_bank_name").disabled=true;
		  document.getElementById("txt_bank_branch").disabled=true;
		  document.getElementById("txt_cheque_no").disabled=true;
		  document.getElementById("txt_cheque_date").disabled=true;	
		   document.getElementById("f_btn").disabled=true;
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

<script type="text/javascript">

function displayothertext()
{
 if(document.service_tax_reg.chk_other.checked == true)
 {
	 document.getElementById("txt_other").disabled = false;
 }
 if(document.service_tax_reg.chk_other.checked == false)
 {
	 document.getElementById("txt_other").disabled = true;
 }
}


function displayothertext1()
{
 if(document.service_tax_reg.chk_other_or_not.checked == true)
 {
	 document.getElementById("txt_other1").disabled = false;
 }
 if(document.service_tax_reg.chk_other_or_not.checked == false)
 {
	 document.getElementById("txt_other1").disabled = true;
 }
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

 var a = document.getElementById('txt_str_no').value;
    var b = document.getElementById('cmb_token_no').value;
    var c = document.getElementById('txt_name_of_firm').value;
    var d = document.getElementById('txt_name_of_signatory').value;
    var e = document.getElementById('txt_add_of_place').value;
    var f=document.getElementById('txt_date').value;
	 var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
		
    if(a!='' && b!='select' && c!='' && d!='' && e!='' && f!='')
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

    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Service Tax Registration</title>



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
								
								<form action="#" name="service_tax_reg" id="service_tax_reg" method="post">
<table class="table" width="750" align="center">
<?php
$count = 0;
$sql=mysql_query("SELECT str_no from service_tax_registration");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'STR'.$var;

?>
<tr><td colspan="6"><center><h2 class="art-postheader">SERVICE TAX REGISTRATION</h2></center></td></tr>
<tr><td colspan="6">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label><b>STR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_str_no" id="txt_str_no" size="10" value="<?php echo $code; ?>" disabled="disabled" /><!--<b>NWR No.</b>--><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10" style="display:none"/><!-- <b>VN No.</b>--><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" style="display:none" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>

<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
    <option value="select">Select</option>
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
<tr><td width="325"><label><b>Name of the Firm<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_firm" id="txt_name_of_firm" size="50"  value="<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"/><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>" style="display:none"/>
</td>
</tr>
<tr><td><b>Financial Year</b></td><td colspan="5"><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"  disabled="disabled"/> </td></tr>
<tr><td><b>If Registration is late then Penalty of Rs.</b></td><td colspan="5"><input type="text" name="txt_penalty" id="txt_penalty" size="50"  /></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td colspan="5"><b><input type="radio" name="rdb_constitution" id ="rdb_constitution" value="Proprietary" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Proprietory')  
{ ?> checked="checked" <?php } } ?> checked="checked"/>Proprietary<input type="radio" name="rdb_constitution" id ="rdb_constitution" value="Partnership" onclick="display_wheter_for()" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Partnership')  
{ ?> checked="checked" <?php } } ?> />Partnership<input type="radio" name="rdb_constitution" id ="rdb_constitution" value="Private Limited" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/>Private Limited</b></td></tr>

<tr><td><b>PAN Number</b></td><td colspan="5"><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" /></td></tr>
<tr><td><label><b>Name of the Authorized Signatory<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_signatory" id="txt_name_of_signatory" size="50" /></td>
</tr>

<tr><td><label><b>Address of Business Place<font color="#FF0000">*</font></b></label></td><td  colspan="5"><input type="text"  name="txt_add_of_place" id="txt_add_of_place" size="50"/></td>
</tr>

<tr><td colspan="6" height="30"><label><b><center><font face="Times New Roman, Times, serif" size="3">Proof of Business Address</font></center></b></label></td></tr>

<tr><td><label><b>IF Owned</b></label></td><td colspan="6"><input type="checkbox" name="electricity_bill_owned" id="electricity_bill_owned" value="yes" />Electricity Bill<br /><input type="checkbox" name="municipal_tax_receipt_owned" id="municipal_tax_receipt_owned" value="yes" />Municipal Tax Receipt<br /><input type="checkbox" name="passport_owned" id="passport_owned" value="yes" />Passport<br /><input type="checkbox" name="drive_license_owned" id="drive_license_owned" value="yes" />Drive License </td></tr>

<tr><td><label><b>IF Rented</b></label></td><td colspan="6"> <input type="checkbox" name="electricity_bill_rented" id="electricity_bill_rented" value="yes" />Electricity Bill<br />
<input type="checkbox" name="municipal_tax_receipt_rented" id="municipal_tax_receipt_rented" value="yes"/>Municipal Tax Receipt<br />
<input type="checkbox" name="chk_rent_agreement" id="chk_rent_agreement" value="yes" />Rent Agreement<br />  
<input type="checkbox" name="certificate_rented" id="certificate_rented" value="yes" />Notarized Owners No Objection Certificate<br />
<input type="checkbox" name="chk_other" id="chk_other" onchange="displayothertext()" value="yes" />Other
<input type="text" name="txt_other" id="txt_other" disabled="disabled" />

</td></tr>


<tr><td colspan="6" height="30"><label><b><center><font face="Times New Roman, Times, serif" size="3">Proof of Residential Address of Proprietor/All Partner/All Directors:</font></center></b></label></td></tr>

<tr><td><label><b>IF Owned</b></label></td><td colspan="6"><input type="checkbox" name="electricity_bill_address_owned" id="electricity_bill_address_owned" value="yes" />Electricity Bill<br />
<input type="checkbox" name="municipal_tax_receipt_address_owned" id="municipal_tax_receipt_address_owned" value="yes" />Municipal Tax Receipt<br />
<input type="checkbox" name="passport_address_owned" id="passport_address_owned" value="yes" />Passport<br />
<input type="checkbox" name="drive_license_address_owned" id="drive_license_address_owned" value="yes" />Drive License<br />
<input type="checkbox" name="election_card_address_owned" id="election_card_address_owned" value="yes" />Election Card</td></tr>

<tr><td><label><b>IF Rented</b></label></td><td colspan="6"><input type="checkbox" name="electricity_bill_address_rented" id="electricity_bill_address_rented" value="yes" />Electricity Bill<br />
<input type="checkbox" name="municipal_tax_receipt_address_rented" id="municipal_tax_receipt_address_rented" value="yes" />Municipal Tax Receipt<br />
<input type="checkbox" name="chk_rent_agreement1" id="chk_rent_agreement1" value="yes" /> Rent Agreement <br />
<input type="checkbox" name="objection_certificate_address_rented" id="objection_certificate_address_rented" value="yes" />Notarized Owners No Objection Certificate<br />
<input type="checkbox" name="chk_other_or_not" id="chk_other_or_not" onchange="displayothertext1()" value="yes" />Other
<input type="text" name="txt_other1" id="txt_other1" disabled="disabled" />
</td></tr>


<tr><td><label><b>Date of Commencement of Business</b></label></td><td colspan="5"><input type="text" name="txt_date_of_business" id="txt_date_of_business" size="20" disabled="disabled" /><button id="f_btn1">...</button></td>
</tr>
<tr><td><label><b>Estimated Charges(Including Out Of pocket Express And Govt. Fees)</b></label></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="30" />
<table width="100%">
<br /><tr><td><b>Amount Received</b></td>
<td><input type="radio" name="rdb_amount_received" id="rdb_amount_received" value="yes" onchange="showamount()" />YES
<input type="radio" name="rdb_amount_received" id="rdb_amount_received" value="no" onchange="showamount()"/>NO</td>
</tr>
<tr><td>Amount</td><td> <input type="text" name="txt_amount" id="txt_amount"   disabled="disabled" />
</td></tr>
<tr><td colspan="2"><b><input type="radio" name="rdb_estimated_charges_by" id="rdb_estimated_charges_by" value="cash" onchange="showbankdetails()" />By Cash
<input type="radio" name="rdb_estimated_charges_by" id="rdb_estimated_charges_by" value="cheque" onchange="showbankdetails()" />By Cheque</b></td></tr>
<tr>
<td>Name of Bank</td><td><input type="text" name="txt_bank_name" id="txt_bank_name"  disabled="disabled" /></td>
</tr>
<tr><td>Branch</td><td><input type="text" name="txt_bank_branch" id="txt_bank_branch" disabled="disabled" /></td>
</tr>
<tr><td>Cheque Number</td><td><input type="text" name="txt_cheque_no" id="txt_cheque_no" disabled="disabled" /></td>
</tr>
<tr><td>Cheque Date</td><td><input type="text" name="txt_cheque_date" id="txt_cheque_date"  disabled="disabled" size="20" /><button id="f_btn" disabled="disabled">...</button></td>
</tr>
</table>
</td>
</tr>
<tr><td><b>Detail Documents</b></td><td colspan="5"><input type="checkbox" name="shop_act_license" id="shop_act_license" value="yes" />Shop Act License<br />
<input type="checkbox" name="grampanchayat_objection_certificate" id="grampanchayat_objection_certificate" value="yes" />Grampanchayat No Objection Certificate<br />
<input type="checkbox" name="pan_of_proprietor" id="pan_of_proprietor" value="yes" />Pan Of Proprietor<br />
<input type="checkbox" name="chk_partnership" id="chk_partnership" value="yes" />Partnership<br />
<input type="checkbox" name="chk_private_limited" id="chk_private_limited" value="yes" />Private Limited Company & Partners
<br />
<input type="checkbox" name="chk_directors" id="chk_directors" value="yes" />Directors
</td>
</tr>

<tr><td><label><b>Nature of Service Provided</b></label></td><td colspan="5"><input type="text" name="txt_nature_provided" id="txt_nature_provided" size="30" /></td>
</tr>
<tr><td><label><b>Is There any additional place of Business or Branch</b></label></td><td colspan="5">
<textarea name="txt_business_branch" id="txt_business_branch" cols="50" rows="2"></textarea>

<!--<input type="text" name="txt_business_branch" id="txt_business_branch" size="30"/> --></td></tr>

<tr><td colspan="8" height="30"><label><b><center><font face="Times New Roman, Times, serif" size="3">Cancelled Cheque of Current Account</font></center></b></label></td></tr>
<tr><td><label><b>Name of Bank</b></label></td><td colspan="5"><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="30"/></td></tr>
<tr><td><label><b>Branch</b></label></td><td colspan="5"><input type="text" name="txt_branch" id="txt_branch" size="30"/></td></tr>
<tr><td><label><b>Account Number</b></label></td><td colspan="5"><input type="text" name="txt_acc_no" id="txt_acc_no" size="30"/></td></tr>
<tr><td><label><b>Micr Code</b></label></td><td colspan="5"><input type="text" name="txt_micr_code" id="txt_micr_code" size="30"/></td></tr>

<tr><td><label><b>If Partnership Firm: Partnership Deed</b></label></td><td colspan="5"><input type="text" name="txt_partnership_firm" id="txt_partnership_firm" size="50" disabled="disabled"/></td></tr>

<tr><td><label><b>If private limited company: Memorandum and articles of association</b></label></td><td colspan="5"><input type="text" name="txt_private_limited" id="txt_private_limited" size="50" disabled="disabled" /></td></tr>

<tr><td><label><b>Profession Tax Number of Proprietor/Partners/Directors and Company</b></label></td><td colspan="5"><input type="text" name="txt_profession_tax_no" id="txt_profession_tax_no" size="50" /></td></tr>

<tr style="display:none"><td><label><b>Prepared By</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<?php
$s1 = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]' and status<>'disabled'");
while($rr1 = mysql_fetch_assoc($s1))
{
  echo "<option value='$rr1[emp_no]' selected='selected'>$rr1[emp_name]</option>";
}
?>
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

<tr style="display:none"><td><label><b>Work Done By</b></label></td><td colspan="5">

<select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp where status<>'disabled'";
$result = mysql_query($sq4);
while($row11 = mysql_fetch_array($result)) 
{
echo "<option value='$row11[emp_no]'>$row11[emp_name]</option>";
}

?>

</select>

</td></tr>

<tr style="display:none" ><td colspan="7"><br /><input type="checkbox" name="chk_approved_by_client" id="chk_approved_by_client" value="yes" /><b>Approved By Client<br /></b></td></tr>

<tr style="display:none"><td><b>Sanctioned By: </b></td>
<td colspan="5"><select name="cmb_sanctioned_by" id="cmb_sanctioned_by">
<option selected="selected" value=""></option>
<?php
/*$s1 = mysql_query("select * from login where role='Manager'");
while($rs1 = mysql_fetch_assoc($s1))
{
  $s2 = mysql_query("select * from emp where emp_no='$rs1[emp_no]'");
  while($rs2 = mysql_fetch_assoc($s2))
  {
    echo "<option value='$rs2[emp_no]'>$rs2[emp_name]</option>";
  }
}*/
?>
<?php

$s1 = "select * from emp where status<>'disabled'";
$rs1 = mysql_query($s1);
while($rs2 = mysql_fetch_array($rs1)) 
{
echo "<option value='$rs2[emp_no]'>$rs2[emp_name]</option>";
}

?>
</select></td></tr>

<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date_of_business",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>

</table>
</form>
<table width="750">
<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_add_service_tax_reg" id="btn_add_service_tax_reg" value="Save" onclick="servicetaxregister();show_generic_code();" /></center>

</td></tr>

<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="service_tax_registration" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="str_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="SERVICE TAX REGISTRATION" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_service_tax_reg.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_str_no" />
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
generic_remarks('service_tax_registration','str_no',$code,'Add','STR');
?>
</tr></table>






<div id="error"></div>
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_cheque_date",
        trigger    : "f_btn",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>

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
