<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">

function displayothertext()
{
for (var i=0; i < document.frm_update_tantative_project_balance_sheet.rd_requirment.length; i++)
{
 if(document.frm_update_tantative_project_balance_sheet.rd_requirment[i].checked)
 {
    str1 = document.frm_update_tantative_project_balance_sheet.rd_requirment[i].value;
	
	if(str1 == 'Other')
	{
	 document.getElementById("txt_requirment_other").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_requirment_other").disabled = true;
	 document.getElementById("txt_requirment_other").value = '';
	 }
 }
}

}

function show_address()
{

document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;
var str1 = '';
		for (var i=0; i < document.frm_add_tantative_project_balance_sheet.rdb_addr.length; i++)
  		 {
   			if (document.frm_add_tantative_project_balance_sheet.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_add_tantative_project_balance_sheet.rdb_addr[i].value;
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
    <title>Update Tentative/Projected Balance Sheet</title>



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



<form name="frm_update_tantative_project_balance_sheet" action="../reports/update_tantative_project_balance_sheet.php" method="post" id="frm_update_tantative_project_balance_sheet" target="_blank">

<?php
/*$sql = mysql_query("select * from tantative_project_balance_sheet where tpbs_no='$_POST[cmb_tpbs_no]'");
while($row = mysql_fetch_assoc($sql))
{*/
?>
<?php
$sql = mysql_query("select * from tantative_project_balance_sheet where tpbs_no='$_POST[cmb_tpbs_no]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['tpbs_no'];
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

<input type="text" name="cmb_tpbs_no" id="cmb_tpbs_no" value="<?php echo $_POST['cmb_tpbs_no']; ?>" style="display:none" />
<table align="center" border="1" width="750">
<tr><td colspan="4"><h2><center>TENTATIVE /PROJECTED BALANCE SHEET</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>T./P.B.S. No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_tpbs_no" id="txt_tpbs_no" size="10"  onkeyup="validatetxtbox(this.id);"  maxlength ="20" disabled="disabled" value="<?php echo $row['tpbs_no']; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font> </b></label><input type="text" name="txt_date" id="txt_date" size="10" onkeyup="validatetxtbox(this.id);"  maxlength ="20" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">    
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
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[tpbs_no]'");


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
<tr><td width="260"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['name_of_the_firm']; ?>"  maxlength ="50"></td></tr>
<tr><td width="300"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year']; ?>"  disabled="disabled"/></td></tr>
<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if($row['rd_constitution']=='Proprietary')  
{ ?> checked="checked" <?php } ?>/><b>Proprietary</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['rd_constitution']=='Partnership')  
{ ?> checked="checked" <?php } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if($row['rd_constitution']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/><b>Private Limited</b></td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['name_of_authorized_signatory']; ?>" maxlength ="50" /></td></tr>


<tr><td rowspan="4"><b>Address Business Place</b></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" value="<?php echo $row['address_of_business_place1']; ?>" /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['address_of_business_place2']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['address_of_business_place3']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['address_of_business_place4']; ?>" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pincode']; ?>" /></td></tr>
<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" value="<?php echo $row['pan_number']; ?>" disabled="disabled" /></td></tr>
<tr style="display:none;"><td><b>cust code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" disabled="disabled" value="<?php echo $row['cust_code']; ?>"  /></td></tr>


<tr><td><b>Completion Date Stated</b></td><td><input type="text" name="txt_completion_date_stated" id="txt_completion_date_stated" size="20" value="<?php echo dateconvert($row['completion_date_stated']); ?>" disabled="disabled" /><button id="f_btn5">...</button></td></tr>
<tr><td><b>Latest Balance Sheet Date</b></td><td><input type="text" name="txt_latest_balance_sheet_date" id="txt_latest_balance_sheet_date" value="<?php echo dateconvert($row['latest_balance_sheet_date']); ?>" disabled="disabled"/><button id="f_btn6">...</button></td></tr>
<tr><td><b>Tentative Balance Sheet To Be Submitted</b></td><td><input type="text" name="txt_tentative_balance_sheet_to_be_submitted" id="txt_tentative_balance_sheet_to_be_submitted" value="<?php echo $row['tentative_balance_sheet_to_be_submitted']; ?>"/>eg.NAME OF BANK</td></tr>
<tr><td><b>Period</b></td><td><input type="text" name="txt_period1" id="txt_period1" value="<?php echo dateconvert($row['period1']); ?>" disabled="disabled"/><button id="f_btn2">...</button><b> To</b> <input type="text" name="txt_period2" id="txt_period2" value="<?php echo dateconvert($row['period2']); ?>" disabled="disabled"/><button id="f_btn3">...</button> </td></tr>
<tr><td><label><b>Requirement</b></label></td><td>
<input type="radio" name="rd_requirment" id ="rd_requirment" value="Term Loan"  onclick="displayothertext()" <?php if($row['rd_requirment']=='Term Loan')  
{ ?> checked="checked" <?php } ?>/><b>Term Loan</b><br />
<input type="radio" name="rd_requirment" id ="rd_requirment" value="Cash Credit" onclick="displayothertext()" <?php if($row['rd_requirment']=='Cash Credit')  
{ ?> checked="checked" <?php } ?>/><b>Cash Credit</b><br />
<input type="radio" name="rd_requirment" id ="rd_requirment" value="Bank Guarantee" onclick="displayothertext()" <?php if($row['rd_requirment']=='Bank Guarantee')  
{ ?> checked="checked" <?php } ?>/><b>Bank Guarantee</b><br />
<input type="radio" name="rd_requirment" id ="rd_requirment" value="Other" onclick="displayothertext()" <?php if($row['rd_requirment']=='Other')  
{ ?> checked="checked" <?php } ?>/><b>Other</b> <input type="text" name="txt_requirment_other" id ="txt_requirment_other"  value="<?php echo $row['requirment_other']; ?>"/></td></tr>

<tr style="display:none"><td><label><b>Asset Purchase Quotation(If Any)</b></label></td><td><input type="radio" name="rd_asset_purchase_quotation" id ="rd_asset_purchase_quotation" value="Received" <?php if($row['rd_asset_purchase_quotation']=='Received')  
{ ?> checked="checked" <?php } ?>/>Received<input type="radio" name="rd_asset_purchase_quotation" id ="rd_asset_purchase_quotation" value="Not Received" <?php if($row['rd_asset_purchase_quotation']=='Not Received')  
{ ?> checked="checked" <?php } ?>/>Not Received</td></tr>

<tr><td><label><b>Margin</b></label></td><td><input type="text" name="txt_margin" id="txt_margin" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['margin']; ?>"></td></tr>

<tr style="display:none"><td><label><b>Rate Of interest</b></label></td><td><input type="text" name="txt_rate_of_interest" id="txt_rate_of_interest" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['rate_of_interest']; ?>"></td></tr>

<tr style="display:none"><td><label><b>Stock In Hand</b></label></td><td><input type="text" name="txt_stock_in_hand" id="txt_stock_in_hand" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['stock_in_hand']; ?>"></td></tr>

<tr style="display:none"><td><label><b>Sundry Debtors</b></label></td><td><input type="text" name="txt_sundry_debtors" id="txt_sundry_debtors" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['sundry_debtors']; ?>"></td></tr>

<tr style="display:none"><td><label><b>Sundry Creditors</b></label></td><td><input type="text" name="txt_sundry_creditors" id="txt_sundry_creditors" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['sundry_creditors']; ?>"></td></tr>

<tr><td><label><b>Existing Turnover</b></label></td><td><input type="text" name="txt_existing_turnover" id="txt_existing_turnover" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['existing_turnover']; ?>" ></td></tr>

<tr><td><label><b>Proposed Turnover</b></label></td><td><input type="text" name="txt_proposed_turnover" id="txt_proposed_turnover" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['proposed_turnover']; ?>"></td></tr>

<tr><td><label><b>Bill Number</b></label></td><td><input type="text" name="txt_bill_number" id="txt_bill_number" size="20" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['bill_number']; ?>"></td></tr>

<tr><td><label><b>Bill Date</b></label></td><td><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" onkeyup="validatetxtbox(this.id);" value="<?php echo dateconvert($row['bill_date']); ?>" disabled="disabled" > <button id="f_btn4">...</button></td></tr>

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
<input type="button" name="btn_update_tantative_project_balance_sheet" id="btn_update_tantative_project_balance_sheet" value="Update" onclick="update_tantative_project_balance_sheet()"/>
<?php
complete_forms('tantative_project_balance_sheet','tpbs_no',$_POST['cmb_tpbs_no'], 'Update');
}
else
//if($row['form_status']=='Complete')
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
complete_forms('tantative_project_balance_sheet','tpbs_no',$_POST['cmb_tpbs_no'], 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_update_tantative_project_balance_sheet_print" id="btn_update_partnership_amendment_print" value="Print" /></center></td></tr>

<tr><td>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks('tantative_project_balance_sheet','tpbs_no','Form',$_POST['cmb_tpbs_no'],$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize('tantative_project_balance_sheet','tpbs_no',$_POST['cmb_tpbs_no']);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks('tantative_project_balance_sheet','tpbs_no',$code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");
generic_file_upload($client_code,$financial_year,'TENTATIVE BALANCE SHEET','update_tantative_project_balance_sheet.php',$_POST,'cmb_tpbs_no',$code, 'Update');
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
	  <script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_completion_date_stated",
        trigger    : "f_btn5",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	  <script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_latest_balance_sheet_date",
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

