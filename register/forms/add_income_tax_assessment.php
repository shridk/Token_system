<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>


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

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>INCOME TAX ASSESSMENT</title>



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
<?php include('generic_logout.php'); ?>                                                </div>
                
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
								
<script type="text/javascript">						

function show_address()
{

document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;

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
//alert(str+str1);
xmlhttp.open("GET","show_permanent_address.php?id="+str,true);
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

 var a = document.getElementById('txt_name_of_the_firm').value;
var b = document.getElementById('rd_constitution').value;
var c = document.getElementById('txt_name_of_authorized_signatory').value;
var d = document.getElementById('txt_address_of_business_place1').value;
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	if(a!='' && b!='' && c!='')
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


// TO upload File
function loadFile() {

	// Retrieve the FileList object from the referenced element ID
	var myFileList = document.getElementById('upload_file').files;
 
	// Grab the first File Object from the FileList
	var myFile = myFileList[0];
 
	// Set some variables containing the three attributes of the file
	var myFileName = myFile.name;
	var myFileSize = myFile.size;
	var myFileType = myFile.type;
 
	// Alert the information we just gathered
	alert("FileName: " + myFileName + "- FileSize: " + myFileSize + " - FileType: " + myFileType);
 
	// Let's upload the complete file object
	uploadFile(myFile);
}

function uploadFile(myFileObject) {

	// Open Our formData Object
	var formData = new FormData();
 
	// Append our file to the formData object
	// Notice the first argument "file" and keep it in mind
	formData.append('my_uploaded_file', myFileObject);

	// Create our XMLHttpRequest Object
	var xhr = new XMLHttpRequest();
 
	// Open our connection using the POST method
	xhr.open("POST", '../controller/upload_rectification_doc.php');

	// Send the file
	xhr.send(formData);
}

//for display text on click radio button

function display_text(id)
{
	if(id=='rd_get_details_invesment')
	{
	  for (var i=0; i < document.frm_add_income_tax_assessment.rd_get_details_invesment.length; i++)
	  {
		 if(document.frm_add_income_tax_assessment.rd_get_details_invesment[i].checked)
		 {
				str1 = document.frm_add_income_tax_assessment.rd_get_details_invesment[i].value;
				
				if(str1 == 'yes')
				{
				 document.getElementById("txt_get_details_invesment_text").disabled = false;
				}
				else
				{
				 document.getElementById("txt_get_details_invesment_text").disabled = true;
				 document.getElementById("txt_get_details_invesment_text").value = '';
				}
		 }
	  }
	}
	
	
	if(id=='rd_get_details_assets')
	{
	  for (var i=0; i < document.frm_add_income_tax_assessment.rd_get_details_assets.length; i++)
	  {
		 if(document.frm_add_income_tax_assessment.rd_get_details_assets[i].checked)
		 {
				str1 = document.frm_add_income_tax_assessment.rd_get_details_assets[i].value;
				
				if(str1 == 'yes')
				{
				 document.getElementById("txt_get_details_assets_text").disabled = false;
				}
				else
				{
				 document.getElementById("txt_get_details_assets_text").disabled = true;
				 document.getElementById("txt_get_details_assets_text").value = '';
				}
		 }
	  }
	}
	
	
	/*if(id=='rd_arrange_supporting_bill')
	{
	  for (var i=0; i < document.frm_add_income_tax_assessment.rd_arrange_supporting_bill.length; i++)
	  {
		 if(document.frm_add_income_tax_assessment.rd_arrange_supporting_bill[i].checked)
		 {
				str1 = document.frm_add_income_tax_assessment.rd_arrange_supporting_bill[i].value;
				
				if(str1 == 'yes')
				{
				 document.getElementById("txt_arrange_supporting_bill_text").disabled = false;
				}
				else
				{
				 document.getElementById("txt_arrange_supporting_bill_text").disabled = true;
				 document.getElementById("txt_arrange_supporting_bill_text").value = '';
				}
		 }
	  }
	}*/
	
	
	
	if(id=='rd_check_26_statement')
	{
	  for (var i=0; i < document.frm_add_income_tax_assessment.rd_check_26_statement.length; i++)
	  {
		 if(document.frm_add_income_tax_assessment.rd_check_26_statement[i].checked)
		 {
				str1 = document.frm_add_income_tax_assessment.rd_check_26_statement[i].value;
				
				if(str1 == 'yes')
				{
				 document.getElementById("txt_check_26_statement_text").disabled = false;
				}
				else
				{
				 document.getElementById("txt_check_26_statement_text").disabled = true;
				 document.getElementById("txt_check_26_statement_text").value = '';
				}
		 }
	  }
	}
	
	if(id=='rd_details_cash_details')
	{
	  for (var i=0; i < document.frm_add_income_tax_assessment.rd_details_cash_details.length; i++)
	  {
		 if(document.frm_add_income_tax_assessment.rd_details_cash_details[i].checked)
		 {
				str1 = document.frm_add_income_tax_assessment.rd_details_cash_details[i].value;
				
				if(str1 == 'recived')
				{
				 document.getElementById("txt_arrange_supporting_bill_text").disabled = false;
				}
				else
				{
				 document.getElementById("txt_arrange_supporting_bill_text").disabled = true;
				 document.getElementById("txt_arrange_supporting_bill_text").value = '';
				}
		 }
	  }
	}
	/*if(id=='rd_check_advance_tax')
	{
	  for (var i=0; i < document.frm_add_income_tax_assessment.rd_check_advance_tax.length; i++)
	  {
		 if(document.frm_add_income_tax_assessment.rd_check_advance_tax[i].checked)
		 {
				str1 = document.frm_add_income_tax_assessment.rd_check_advance_tax[i].value;
				
				if(str1 == 'yes')
				{
				 document.getElementById("txt_check_advance_tax_text").disabled = false;
				}
				else
				{
				 document.getElementById("txt_check_advance_tax_text").disabled = true;
				 document.getElementById("txt_check_advance_tax_text").value = '';
				}
		 }
	  }
	}*/
	
	
}

//disable save button
/*function button_enable(form)
{

var a = document.getElementById('txt_name_of_the_firm').value;
var b = document.getElementById('rd_constitution').value;
var c = document.getElementById('txt_name_of_authorized_signatory').value;
var d = document.getElementById('txt_address_of_business_place1').value;
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	}

}*/


</script>					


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
$sql1=mysql_query("SELECT ita from income_tax_assessment order by ita");
while($row1 = mysql_fetch_assoc($sql1))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'ITA'.$var;
$date =date('d/m/Y');


	
?> 

<form name="frm_add_income_tax_assessment" action="#" method="post" id="frm_add_income_tax_assessment">

<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>INCOME TAX ASSESSMENT</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>I.T.A No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_ita_no" id="txt_ita_no" size="10"  value="<?php echo $code; ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" onchange="show_address()" disabled="disabled">
   
	<?php
	
		/*$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
		while($r4 = mysql_fetch_assoc($sql4))
		{
		  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
		}
		
*/	?>
	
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


<!--<tr style="display:none"><td width="380"><b>Upload Document</b></td><td><input type="file" id="upload_file" name="upload_file"/><input type="button" name="btn_upload" id="btn_uplaod" onclick="loadFile()" value="Upload" /></td></tr>
 -->
<?php
/*include("year_pan_upload_file.php"); 
year_pan_upload_file('income_tax_assessment','ita',$code);
*/
?>

<!--<tr><td ><b>Address Type</b></td><td><input type="radio" name="rdb_addr" id="rdb_addr" value="Permanent" onclick="show_address()" /><b>Permanent</b>
<input type="radio" name="rdb_addr" id="rdb_addr" value="Residential" onclick="show_address()" /><b>Residential</b>
</td></tr> -->
<table id="tblresaddr" border="1" width="750" align="center"><tbody></tbody></table>

<table id="tblhideresaddr" border="1" width="750" align="center"><tbody> 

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
<?php 
/*if(isset($_POST['token_no']))
{
$sql = mysql_query("select * from client_info where token_no='$_POST[token_no]'");

$row = mysql_fetch_assoc($sql);

	$sq_code = mysql_query("select * from customer_master where cust_name='$row[client_name]'");
	$row_code = mysql_fetch_assoc($sq_code);	
	$client_code = $row_code['cust_code'];

}*/
?>

<tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"  /></td><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>" style="display:none"/></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled"/></td></tr>

<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled"/></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietory"<?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Proprietory')  
{ ?> checked="checked" <?php } } ?> checked="checked" /><b>Proprietor</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Partnership')  
{ ?> checked="checked" <?php } } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/><b>Private Limited</b></td></tr>


<!--<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietory"/><b>Proprietor</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"/><b>Private Limited</b></td></tr> -->

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"/></td></tr>

<tr><td rowspan="4"><b>Address Of Business Place</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"/></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>"/></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"/></td></tr>
</tbody></table>

<table align="center" border="1" width="750">

<tr><td width="380"><label><b>Get Questionaire From Income Tax Officer</b></label></td><td><input type="radio" name="rd_get_qutioniare_income_tax" id ="rd_get_qutioniare_income_tax" value="recived"/><b>Received</b><input type="radio" name="rd_get_qutioniare_income_tax" id ="rd_get_qutioniare_income_tax" value="not recived"/><b>Not Received</b></td></tr>


<tr><td><label><b>Copy Of Balance Sheet,Profit And Loss Account,Income Tax Acknowledgement And Computation</b></label></td><td><input type="radio" name="rd_copy_balace_sheet_profit_loss" id ="rd_copy_balace_sheet_profit_loss" value="recived"/><b>Received</b><input type="radio" name="rd_copy_balace_sheet_profit_loss" id ="rd_copy_balace_sheet_profit_loss" value="not recived"/><b>Not Received</b></td></tr>



<tr><td><label><b>Get Details Of Invesments Made During The Year</b></label></td><td><input type="radio" name="rd_get_details_invesment" id ="rd_get_details_invesment" value="yes" onclick="display_text(this.id)"/><b>Yes</b><input type="radio" name="rd_get_details_invesment" id ="rd_get_details_invesment" value="no" onclick="display_text(this.id)"/><b>No</b> <input type="text" name="txt_get_details_invesment_text" id="txt_get_details_invesment_text" size="20" disabled="disabled" /></td></tr>

<tr><td><label><b>Get Details Of Assets Addtion During The Year</b></label></td><td><input type="radio" name="rd_get_details_assets" id ="rd_get_details_assets" value="yes" onclick="display_text(this.id)"/><b>Yes</b><input type="radio" name="rd_get_details_assets" id ="rd_get_details_assets" value="no" onclick="display_text(this.id)"/><b>No</b> <input type="text" name="txt_get_details_assets_text" id="txt_get_details_assets_text" size="20" disabled="disabled" /></td></tr>




<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50"></td></tr>

<tr><td><label><b>Details Of All Bank Accounts with Xerox Copies </b></label></td><td><input type="radio" name="rd_details_bank_accounts" id ="rd_details_bank_accounts" value="recived"/><b>Received</b><input type="radio" name="rd_details_bank_accounts" id ="rd_details_bank_accounts" value="not recived"/><b>Not Received</b></td></tr>

<tr><td><label><b>Details of Cash Deposit During The Year (Uppend Text With) Ledger Account</b></label></td><td><input type="radio" name="rd_details_cash_details" id ="rd_details_cash_details" value="recived" onclick="display_text(this.id)"/><b>Received</b><input type="radio" name="rd_details_cash_details" id ="rd_details_cash_details" value="not recived" onclick="display_text(this.id)"/><b>Not Received</b>&nbsp;&nbsp;<input type="text" name="txt_arrange_supporting_bill_text" id="txt_arrange_supporting_bill_text" size="20" disabled="disabled"/></td></tr>

<tr><td><label><b>Check 26 As Statement On Income Tax Website</b></label></td><td><input type="radio" name="rd_check_26_statement" id ="rd_check_26_statement" value="yes" onclick="display_text(this.id)"/><b>Yes</b><input type="radio" name="rd_check_26_statement" id ="rd_check_26_statement" value="no" onclick="display_text(this.id)"/><b>No</b> <input type="text" name="txt_check_26_statement_text" id="txt_check_26_statement_text" size="20" disabled="disabled" /></td></tr>




<tr><td><label><b>Any Other Information</b></label></td><td><input type="text" name="txt_any_other_information" id="txt_any_other_information" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Bill Number </b></label><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="11"></td><td><b>Date</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="25" disabled="disabled"/><button id="f_btn4">...</button></td></tr>

<tr><td><label><b>Amount</b></label></td><td><input type="text" name="txt_amount" id="txt_amount" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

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

<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_income_tax_assessment" id="btn_income_tax_assessment" value="Save" onclick="add_income_tax_assessment();show_generic_code();" /></center>
</td></tr>

<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="income_tax_assessment" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="ita" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="INCOME TAX ASSESSMENT" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_income_tax_assessment.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_ita_no" />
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
generic_remarks('income_tax_assessment','ita',$code,'Add','ITA');
?>
</tr></table>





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
        inputField : "txt_period1",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_period2",
        trigger    : "f_btn3",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	  
	  	  
<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_bill_date",
        trigger    : "f_btn4",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	


<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../../js/jquery-1.4.js"></script>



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
