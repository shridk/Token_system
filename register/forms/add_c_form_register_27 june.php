<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<script type="text/javascript">
	function foo() {

    if( typeof foo.counter == 'undefined' ) {
        foo.counter = 1;
    }
    foo.counter++;
	var table = document.getElementById('dataTable');
 
            var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo.counter;
}
        function addRow(tableID) {
 
            var table = document.getElementById(tableID);
 
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);
 
            var colCount = table.rows[0].cells.length;
 
            for(var i=0; i<colCount; i++) {
 
                var newcell = row.insertCell(i);
 
                newcell.innerHTML = table.rows[0].cells[i].innerHTML;
                //alert(newcell.childNodes);
                switch(newcell.childNodes[0].type) {
                    case "text":
                            newcell.childNodes[0].value = "";
                            break;
                    case "checkbox":
                            newcell.childNodes[0].checked = false;
                            break;
                    case "select-one":
                            newcell.childNodes[0].selectedIndex = 0;
                            break;
                }
            }foo();
        }
 
        function deleteRow(tableID) {
            try {
            var table = document.getElementById(tableID);
            var rowCount = table.rows.length;
 
            for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
                var chkbox = row.cells[0].childNodes[0];
                if(null != chkbox && true == chkbox.checked) {
                    if(rowCount <= 1) {
                        alert("Cannot delete all the rows.");
                        break;
                    }
                    table.deleteRow(i);
                    rowCount--;
                    i--;
                }
 
            }
            }catch(e) {
                alert(e);
            }
        }
	</script>
	

<script type="text/javascript">
var prevRow = null;
var prevColor = null;
function toggle(it) {
  if (prevRow != null)
    {prevRow.style.backgroundColor = prevColor;}
  prevRow = it;
  prevColor = it.style.backgroundColor;
  if ((it.style.backgroundColor == "none") || (it.style.backgroundColor == ""))
    {it.style.backgroundColor = "#fecccc";}
  else
    {it.style.backgroundColor = "";}
}
</script>

<script type="text/javascript">
function showcms(str)
{

if (str=="")
{
alert(str);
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
var myTable = document.getElementById('tblDisplay');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","cms_purchase_bill.php?id="+str,true);


xmlhttp.send();
}
 </SCRIPT>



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
		for (var i=0; i < document.frm_add_c_form_register.rdb_addr.length; i++)
  		 {
   			if (document.frm_add_c_form_register.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_add_c_form_register.rdb_addr[i].value;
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
    <title>C Form Register</title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <!--  <script type="text/javascript" src="../jquery.js"></script> -->
    <script type="text/javascript" src="../../script.js"></script>
   <style type="text/css">
      .art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
      .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
      .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
   <script type="text/javascript">
      function btn_enable()
	  {
	    var objA1 = document.getElementById("btn_addemp");
		var a = document.getElementById("txt_emp_no").value;
		var b = document.getElementById("txt_name_of_emp").value;
		var c = document.getElementById("txt_dept").value;
		
		if(a!='' && b!='' && c!='select')
		{
		  objA1.disabled = true;
		}
		else
		{
		   objA1.disabled = false;
		   return false;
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

  var a = document.getElementById("txt_cfr_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_address_of_business_place1").value;
	  
	  
	  
	  alert(str1);
	  alert(str2);
	  alert(str3);
	  alert(str4);
	  alert(str5);
	  alert(str6);
	  alert(str7);
	  alert(str8);
	  
	  
	  var btn = document.getElementById("btn_c_form_register");
     
	  var h = document.getElementById("txt_name_of_issuing_dealer").value;
	  var i = document.getElementById("txt_email_id").value;
	  
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
 
var table = document.getElementById('dataTable');
var rowCount = table.rows.length;
	
 var rd_constitution= '';
        for (var i=0; i < document.frm_add_c_form_register.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_c_form_register.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_add_c_form_register.rd_constitution[i].value;
     		 }
   		}
			
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='' && h!='' && i!=''/* && j!='' && k!=''*/ && rd_constitution!='')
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
<form name="frm_logout" id="frm_logout" method="post" action="../../index.php">
								<table><tr><td width="950" valign="top">
                                <h1 class="art-logo-name"><a href="../index.html">Dahotre &amp; Dahotre</a></h1>
                                <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
												
						        </td>
							<td width="200" style="text-align:left" valign="bottom">
							<font face="Times New Roman, Times, serif" size="+1" color="#E87640">
							<?php
						  
						  
						   echo $_SESSION['txt_login_name'];
						  ?></font> <input type="submit" name="btn_logout" id="btn_logout" value="Logout"  style="background-color:#FF9966"/><!--<a href="change_password.php">Change Password</a> -->
						 </td></tr></table>
						 </form>                                                </div>
                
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
$count = 0;
$sql=mysql_query("SELECT cfr_no from c_form_register");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'CFR'.$var;
$date =date('d-m-Y');

?>
								<form name="frm_add_c_form_register" id="frm_add_c_form_register" method="post" action="#">
								
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>C FORM REGISTER</center></h2></td></tr>

<tr><td colspan="2" align="center"><label><b>C.F.R No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_cfr_no" id="txt_cfr_no" size="10"  value="<?php echo $code; ?>" disabled="disabled"/><input type="text" name="txt_cfr_no_for_cms" id="txt_cfr_no_for_cms" size="10"  value="<?php echo $code; ?>" style="display:none;"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" value="<?php echo $date; ?>" size="10"  disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" onchange="show_address()" disabled="disabled">
<!--    <option value="select">Select</option>
-->	<?php
	/*$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}
	*/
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
<tr style="display:none"><td width="342"><b>Address Type</b></td><td><input type="radio" name="rdb_addr" id="rdb_addr" value="Permanent" onclick="show_address()" checked="checked"  /><b>Permanent</b>
<input type="radio" name="rdb_addr" id="rdb_addr" value="Residential" onclick="show_address()" /><b>Residential</b>
</td></tr></table>

<table id="tblresaddr" border="1" width="750" align="center"><tbody></tbody></table>
<table id="tblhideresaddr" border="1" width="750" align="center"><tbody>

<tr><td width="350"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" value="<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" disabled="disabled"></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" checked="checked"/><b>Proprietary</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"/><b>Private Limited</b></td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

<tr><td rowspan="4"><label><b>Address Of Business Place<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onKeyUp="validatetxtbox(this.id);" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"   maxlength ="30"></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"  /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>"  /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>"  /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"  /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"  /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"  /></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled" /></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled" /></td></tr>
<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>"/></td></tr>

</tbody></table>
<table align="center" border="0" width="750">

<tr style="display:none;"><td><label><b>CMS Purchases Bills</b></label></td><td><input type="text" name="txt_cms_purchases_bill" id="txt_cms_purchases_bill" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="20" style="display:none;"></td></tr>
<tr style="display:none;"><td colspan="4"><input type="button" name="btn_cms_purchase_bill_form" id="btn_cms_purchase_bill_form" value="OMS Purchases Bills" /></td></tr>
</table>

								
<table width="750">
<tr><td colspan="7"><center><b>Statement of Requirement of Statutory Forms</b></center></td></tr>
<tr style="display:none"><td><b>C.F.R No.</b></td><td><input type="text" name="txt_cfr_no_for_cms" id="txt_cfr_no_for_cms"value="<?php echo $code; ?>" style="display:none" /></td></tr>
<tr><td><b>Name of Form Issuing Dealer<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_name_of_issuing_dealer" id="txt_name_of_issuing_dealer" size="30" /></td>
<td><b>Email id<font color="#FF0000">*</font></b></td><td colspan="4"><input type="text" name="txt_email_id" id="txt_email_id"/></td></tr>

<tr><td><b>CST TIN</b></td><td><input type="text" name="txt_cst_tin" id="txt_cst_tin" size="20" /></td>
<td><b>Location Of Main POB</b></td><td colspan="4"><input type="text" name="txt_location_of_main_pob" id="txt_location_of_main_pob"/></td></tr>

<tr><td><b>Date of Application</b></td><td><input type="text" name="txt_date_of_application" id="txt_date_of_application" size="20" disabled="disabled" /><button id="f_btn2">...</button></td>
<td><b>Mobile No</b></td><td colspan="4"><input type="text" name="txt_mob_no" id="txt_mob_no"/></td></tr>
</table>

<center><table width="750" border="1">
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="55"><b><center><font size="-2">Sr.No.</font></center></b></td><td width="50"><b><center><font size="-2">Form Type.</font></center></b></td><td width="75"><b><center><font size="-2">Name of the form Accepting Dealer*</font></center></b></td><td width="55"><b><center><font size="-2">CST RC/CST TIN of the form Accepting Dealer*</font></center></b></td><td width="85"><b><center><font size="-2">Period of Transaction<br /><b>(From)</b>&nbsp;<b>(To)</b></font></center></b></td><td width="30"><b><center><font size="-2">Total No. Of<br /> Transaction </font></center></b></td><td width="50"><b><font size="-2">Total Value of Transaction including Tax</font></b></b></td><td width="40"><b><font size="-2">Description<br /> of the Major Goods</font></b></b></td><td width="60"><b><font size="-2">Email Id</font></b></td><td width="60"><b><font size="-2">Mobile No</font></b></td></tr>
</table>
</font>
<table width="750" id="dataTable" border="1"><tr><TD width="2"><INPUT type="checkbox" name="chk[]" /></TD><td width="3"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td><td><select name="cmb_form_type" id="cmb_form_type" style="width:60px;"><option value="">Select</option><option>F-FORM</option><option>C-FORM</option><option>H-FORM</option><option>E-I FORM</option><option>E-II FORM</option></select></td><td width="160"><input type="text" name="txt_name_of_the_accepting_dealer" size="8" maxlength="50"/></td>
<td width="100"><input type="text" name="txt_cst_rc" id="txt_cst_rc" size="6" maxlength="50" /></td>
<td width="60"><input type="text" name="txt_period_of_transaction_from" id="txt_period_of_transaction_from" size="2" maxlength="50" /></td>
<td width="60"><input type="text" name="txt_period_of_transaction_to" id="txt_period_of_transaction_to" size="2" maxlength="50" /></td>
<td width="200"><input type="text" name="txt_total_no_of_transaction" id="txt_total_no_of_transaction" size="3" maxlength="130" /></td>
<td width="200"><input type="text" name="txt_total_value_of_transaction_including_tax" id="txt_total_value_of_transaction_including_tax" size="4" maxlength="200" /></td>
<td width="200"><input type="text" name="txt_desc_of_major_goods" id="txt_desc_of_major_goods" size="6"  maxlength="50"/></td>
<td width="200"><input type="text" name="txt_email_id" id="txt_email_id" size="6" maxlength="50" /></td>
<td width="200"><input type="text" name="txt_mobile_no" id="txt_mobile_no" size="6" maxlength="50" /></td>
</tr>
</table> 
<!--<table width="750">
<tr><td><center><input type="button" name="add_cms_purchase_bill" id="add_cms_purchase_bill" value="Save"   /></center></td></tr>
</table>-->

</td>
</tr>


<table align="center" border="1" width="750">
<tr><td width="350"><label><b>Shown In Vat Return</b></label></td><td><input type="radio" name="rd_shown_vat_return_Not_revised_return" id="rd_shown_vat_return_Not_revised_return" value="yes" /><b>Yes</b><input type="radio" name="rd_shown_vat_return_Not_revised_return" id ="rd_shown_vat_return_Not_revised_return" value="no"/><b>No</b></td></tr>

<tr><td><label><b>VAT Challan Paid</b></label></td><td><input type="radio" name="rd_vat_challan_paid" id ="rd_vat_challan_paid" value="yes"/><b>Yes</b><input type="radio" name="rd_vat_challan_paid" id ="rd_vat_challan_paid" value="no"/><b>No</b></td></tr>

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

<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_c_form_register" id="btn_c_form_register" value="Save" onclick="add_c_form_register();show_generic_code();"/></center>
</td></tr>

<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="c_form_register" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="cfr_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="C FORM" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_c_form_register.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_cfr_no" />
</td>
</tr>

</table>
</form>



<table width="750">
<tr>
<center><td width="750" id="bt_create_task" style="display:none" colspan="2"><center><input type="button" disabled="disabled" value="Save" />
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
generic_remarks('c_form_register','cfr_no',$code,'Add','CFR');
?>



<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../../js/jquery-1.4"></script>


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
        inputField : "txt_date_of_application",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>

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
        inputField : "txt_date_of_application",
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
