
<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">

function displayothertext()
{

 if(document.frm_add_tan_register.chk_other.checked == true)
 {

	 document.getElementById("txt_other").disabled = false;
 }
 if(document.frm_add_tan_register.chk_other.checked == false)
 {
	 document.getElementById("txt_other").disabled = true;
 }
}

function showresaddr()
{

document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;
var str1 = '';
		for (var i=0; i < document.frm_add_tan_register.rdb_addr.length; i++)
  		 {
   			if (document.frm_add_tan_register.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_add_tan_register.rdb_addr[i].value;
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
xmlhttp.open("GET","showaddr.php?id="+str+"&id1="+str1,true);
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

  var a = document.getElementById("txt_tr_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name").value;
	  var e = document.getElementById("txt_date_of_incorporation").value;
	  var f = document.getElementById("txt_address1").value;
	
	  var btn = document.getElementById("btn_add_tan_register");
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  if(/*a!='' && b!='' && c!='select' &&*/ d!='' && e!='' && f!='')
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
    <title>TAN REGISTER</title>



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
$sql=mysql_query("SELECT tr_no from tan_register");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'TR'.$var;
$date =date('d-m-Y');
?>


<form name="frm_add_tan_register" action="#" method="post" id="frm_add_tan_register">
<table align="center" border="1" width="750">
<tr><td colspan="4"><h2><center>TAN Register</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>TR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_tr_no" id="txt_tr_no" size="10" disabled="disabled" value="<?php echo $code; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font> </b></label><input type="text" name="txt_date" id="txt_date" size="10" onkeyup="validatetxtbox(this.id);"  maxlength ="20"  value="<?php echo $date; ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" onchange="showresaddr()" disabled="disabled">
<!--    <option value="select">Select</option>
-->	<?php
	/*$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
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
<tr>
<td width="400"><label><b>Name<font color="#FF0000">*</font> </b></label></td><td><input type="text" name="txt_name" id="txt_name" size="50" onkeyup="validatetxtbox(this.id);" value="<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"  maxlength ="50"></td></tr> 
<tr><td><label><b>Name of Partner/Director/Proprietor</b></label></td><td><input type="text" name="txt_name_of_partner_director_proprietor" id="txt_name_of_partner_director_proprietor" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" ></td></tr>

<tr><td rowspan="4"><b>Address</b></td><td><input type="text" name="txt_address1" id="txt_address1" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>" /></td>
<tr><td><input type="text" name="txt_address2" id="txt_address2" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>" /></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>" /></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>" /></td></tr>

<tr><td><b>city</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>" /></td></tr>

<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled" /></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled" /></td></tr>
<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>"/></td></tr>


</tbody></table>


<table align="center" border="1" width="750">
<tr><td><b>Address Of Communication</b></td><td><input type="text" name="txt_address_of_communication" id="txt_address_of_communication" size="50" /></td></tr>


<tr><td width="400"><label><b>Date of Incorporation / Birth<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_date_of_incorporation" id="txt_date_of_incorporation" size="20"  disabled="disabled"><button id="f_btn2">...</button> </td></tr>

<tr><td><label><b>Proof Of Address</b></label></td><td><input type="checkbox" name="ration_card" id="ration_card" value="yes"/>Ration Card <br /><input type="checkbox" name="election_card" id="election_card" value="yes"/>Election Card <br /><input type="checkbox" name="passport" id="passport" value="yes"/>Passport<br /><input type="checkbox" name="bank_account_passbook" id="bank_account_passbook" value="yes"/>Bank Account Passbook<br /><input type="checkbox" name="main_page_transaction_page" id="main_page_transaction_page" value="yes"/>Main Page And Transaction Page <br /><input type="checkbox" name="chk_other" id="chk_other" onchange="displayothertext()" value="yes" />Other
<input type="text" name="txt_other" id="txt_other" disabled="disabled" /></td></tr>
<tr><td><label><b>PAN card xerox</b></label></td><td><input type="radio" name="rd_pan_card_xerox" id="rd_pan_card_xerox" value="recieved" /> Received&nbsp;&nbsp;<input type="radio" name="rd_pan_card_xerox" id="rd_pan_card_xerox" value="not recieved" />Not Received</td></td>

<tr><td><label><b>In case of Partnership Firm :- Deed of Partnership</b></label></td><td><input type="radio" name="rd_deed_of_partnership" id="rd_deed_of_partnership" value="yes">Yes <input type="radio" name="rd_deed_of_partnership" id="rd_deed_of_partnership" value="no">No</td></tr>
<tr><td><label><b>In case of Private Limited Company :- Certificate Of Incorporation</b></label></td><td><input type="radio" name="rd_certificate_of_incorporation" id="rd_certificate_of_incorporation" value="yes">Yes <input type="radio" name="rd_certificate_of_incorporation" id="rd_certificate_of_incorporation" value="no">No</td></tr>

<tr style="display:none"><td><label><b>In case of Trust  </b></label></td><td><input type="radio" name="rd_trust" id="rd_trust" value="yes">Yes <input type="radio" name="rd_trust" id="rd_trust" value="no">No</td></tr>

<tr><td><label><b>In case of Trust:-Trust Deed And Registration Certificate</b></label></td><td><input type="radio" name="rd_trust_deed_and_registration_certificate" id="rd_trust_deed_and_registration_certificate" value="yes">Yes <input type="radio" name="rd_trust_deed_and_registration_certificate" id="rd_trust_deed_and_registration_certificate" value="no">No</td></tr>
<tr><td><label><b>In case of Society :- Society Registration Certificate</b></label></td><td><input type="radio" name="rd_society_registration_certificate" id="rd_society_registration_certificate" value="yes">Yes <input type="radio" name="rd_society_registration_certificate" id="rd_society_registration_certificate" value="no">No</td></tr>
<tr><td><label><b>In case of AOP :- Deed Of Association Of Persons</b></label></td><td><input type="radio" name="rd_deed_of_association_of_persons" id="rd_deed_of_association_of_persons" value="yes">Yes <input type="radio" name="rd_deed_of_association_of_persons" id="rd_deed_of_association_of_persons" value="no">No</td></tr>
<tr><td><label><b>Estimated Charges</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="20" onkeyup="validatetxtbox(this.id);" ></td></tr>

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

<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_add_tan_register" id="btn_add_tan_register" value="Save" onclick="add_tan_register();show_generic_code();"  /></center>
</td></tr>


<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="tan_register" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="tr_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="TAN REGISTRATION" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_tan_register.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_tr_no" />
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
generic_remarks('tan_register','tr_no',$code,'Add','TR');
?>
</tr></table>


<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->

</form>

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
        inputField : "txt_date_of_incorporation",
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
