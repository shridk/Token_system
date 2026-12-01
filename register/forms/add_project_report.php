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
    <title>PROJECT REPORT</title>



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
<title>PROJECT REPORT</title>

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
		for (var i=0; i < document.frm_add_project_report.rdb_addr.length; i++)
  		 {
   			if (document.frm_add_project_report.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_add_project_report.rdb_addr[i].value;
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

   var c = document.getElementById("txt_name_of_authorized_signatory").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	
	  var btn = document.getElementById("btn_add_project_report");
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  if(/*a!='' && b!='' && */ c!='' && d!='')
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



	//for display text box
	
	function display_requirement(id)
{
 if(id=='requirement_term_loan')
 {
   if(document.frm_add_project_report.requirement_term_loan.checked == true)
 {
     document.getElementById("cmb_name_of_the_bank_term_loan").disabled = false;
	 document.getElementById("cmb_branch_term_loan").disabled = false;
	 document.getElementById("txt_amount_term_loan").disabled = false;
 }
 if(document.frm_add_project_report.requirement_term_loan.checked == false)
 {
    
     document.getElementById("cmb_name_of_the_bank_term_loan").disabled = true;
	 document.getElementById("cmb_branch_term_loan").disabled = true;
	 document.getElementById("txt_amount_term_loan").disabled = true;
	 
 } 
 }
 
 else if(id=='requirement_cash_credit')
{
 if(document.frm_add_project_report.requirement_cash_credit.checked == true)
 {
     document.getElementById("cmb_name_of_the_bank_cash_credit").disabled = false;
	 document.getElementById("cmb_branch_cash_credit").disabled = false;
	 document.getElementById("txt_amount_cash_credit").disabled = false;
 }
 if(document.frm_add_project_report.requirement_cash_credit.checked == false)
 {
     document.getElementById("cmb_name_of_the_bank_cash_credit").disabled = true;
	 document.getElementById("cmb_branch_cash_credit").disabled = true;
	 document.getElementById("txt_amount_cash_credit").disabled = true;
 }
 }
 else if(id=='requirement_bank_guarantee')
 {
  if(document.frm_add_project_report.requirement_bank_guarantee.checked == true)
 {
     document.getElementById("cmb_name_of_the_bank_guarantee").disabled = false;
	 document.getElementById("cmb_branch_guarantee").disabled = false;
	 document.getElementById("txt_amount_guarantee").disabled = false;
 }
 if(document.frm_add_project_report.requirement_bank_guarantee.checked == false)
 {
     document.getElementById("cmb_name_of_the_bank_guarantee").disabled = true;
	 document.getElementById("cmb_branch_guarantee").disabled = true;
	 document.getElementById("txt_amount_guarantee").disabled = true;
 } 
 }
  
}
	</script>

</head>

<?php
$count = 0;
$sql=mysql_query("SELECT pcr_no  from project_report");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'PCR'.$var;
$date =date('d-m-Y');
?>


<form name="frm_add_project_report" action="#" method="post" id="frm_add_project_report">
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>PROJECT REPORT</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>PCR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_pcr_no" id="txt_pcr_no" size="10" disabled="disabled" value="<?php echo $code; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" value="<?php echo $date; ?>" size="10" disabled="disabled" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
    <option value="select">Select</option>
	<?php
	/*$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}*/
	
	?>
	<select name="cmb_token_no" id="cmb_token_no" disabled="disabled" style="width:100px">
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
<tr style="display:none"><td width="300" ><b>Address Type</b></td><td><input type="radio" name="rdb_addr" id="rdb_addr" value="Permanent" onclick="show_address()" checked="checked"  /><b>Permanent</b>
<input type="radio" name="rdb_addr" id="rdb_addr" value="Residential" onclick="show_address()" /><b>Residential</b>
</td></tr><!--</table>-->

<!--<table id="tblresaddr" border="1"  align="center" width="700"><tbody></tbody></table>
<table id="tblhideresaddr" border="1"  align="center" width="700"><tbody>-->


<tr><td width="250"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" value="<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>" style="display:none"/></td></tr>
<tr><td width="300"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled"/></td></tr>
<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" checked="checked"/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

<tr><td rowspan="4"><label><b>Address Of Business Place <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"  maxlength ="30"></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place2" id = "txt_address_of_business_place2" size = "50" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"  maxlength ="30"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place3" id = "txt_address_of_business_place3" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>" size = "50"  maxlength ="30"/></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place4" id = "txt_address_of_business_place4" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>" size = "50"  maxlength ="30"/></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);" value="<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>" maxlength ="30"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);" value="<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"  maxlength ="30"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>" /></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" value="<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled"  /></td></tr>

<!--</tbody></table>-->
<!--<table align="center" border="1" width="700">-->


<tr><td rowspan="10"><label><b><br /><br /><br /><br /><br /><br /><br /><br /><br />Requirement</b></label></td>
<td><input type="checkbox" name="requirement_term_loan" id="requirement_term_loan" value="term loan" onchange="display_requirement(this.id)" /><label><b>Term Loan</b></label>
<table width="450">
<tr><td>Name Of The Bank</td><td><input type="text" name="cmb_name_of_the_bank_term_loan" id="cmb_name_of_the_bank_term_loan" style="width:150px" disabled="disabled" /></td></tr> 
</td></tr>

<tr><td>Branch</td><td><input type="text" name="cmb_branch_term_loan" id="cmb_branch_term_loan" style="width:150px" disabled="disabled" /></td></tr> 

<tr><td>Amount</td><td><input type="text" name="txt_amount_term_loan" id="txt_amount_term_loan" size="20" style="width:150px" disabled="disabled" /></td></tr>


</table>
</td></tr>
<tr><td><input type="checkbox" name = "requirement_cash_credit" id = "requirement_cash_credit" value="cash credit" onchange="display_requirement(this.id)"/><label><b>Cash Credit</b></label>
<table  width="450">
<tr><td>Name Of The Bank</td><td><input type="text" name="cmb_name_of_the_bank_cash_credit" id="cmb_name_of_the_bank_cash_credit" style="width:150px" disabled="disabled" /> 
</td></tr>
<tr><td>Branch</td><td><input type="text" name="cmb_branch_cash_credit" id="cmb_branch_cash_credit" style="width:150px" disabled="disabled" /></td></tr> 
<tr><td>Amount</td><td><input type="text" name="txt_amount_cash_credit" id="txt_amount_cash_credit" size="20" disabled="disabled" style="width:150px"  /></td></tr>
</table>
</td></tr>

<tr><td rowspan="3"><input type="checkbox" name = "requirement_bank_guarantee" id = "requirement_bank_guarantee" value="bank guarantee" onchange="display_requirement(this.id)"/><label><b>Bank Guarantee</b></label>
<table  width="450">
<tr><td>Name Of The Bank</td><td><input type="text" name="cmb_name_of_the_bank_guarantee" id="cmb_name_of_the_bank_guarantee" style="width:150px" disabled="disabled" /> </td></tr>
<tr><td>Branch</td><td><input type="text" name="cmb_branch_guarantee" id="cmb_branch_guarantee" style="width:150px" disabled="disabled"> </td></tr>
<tr><td>Amount</td><td><input type="text" name="txt_amount_guarantee" id="txt_amount_guarantee" size="20" disabled="disabled" style="width:150px"  /></td></tr></table>
</td></tr>
</table></td></tr>

</table>
<table width="750">

<tr><td><label><b>Asset Purchase Quotation</b></label></td><td width="450"><input type="radio" name="rd_asset_purchase_quotation" id ="rd_asset_purchase_quotation" value="yes"/>Yes<input type="radio" name="rd_asset_purchase_quotation" id ="rd_asset_purchase_quotation" value="no"/>No</td></tr>

<tr><td><label><b>Margin</b></label></td><td><input type="text" name="txt_margin" id="txt_margin" size="50" onkeyup="validatetxtbox(this.id);" /></td></tr>

<tr><td><label><b>Rate Of Interest</b></label></td><td><input type="text" name="txt_rate_of_interest" id="txt_rate_of_interest" size="50" onkeyup="validatetxtbox(this.id);"  ></td></tr>

<tr><td><label><b>Moratorium Period</b></label></td><td><input type="text" name="txt_moratorium_period" id="txt_moratorium_period" size="30" onkeyup="validatetxtbox(this.id);"  ></td></tr>

<tr><td><label><b>Number Of Employee</b></label></td><td><input type="text" name="txt_number_employee" id="txt_number_employee" size="50" onkeyup="validatetxtbox(this.id);" ></td></tr>

<tr><td><label><b>Whether Registered Under SSI</b></label></td><td><input type="radio" name="rd_registered_under_ssi" id ="rd_registered_under_ssi" value="yes"/>Yes<input type="radio" name="rd_registered_under_ssi" id ="rd_registered_under_ssi" value="no"/>No</td></tr>

<tr><td><label><b>Estimated Charges</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50" onkeyup="validatetxtbox(this.id);"></td></tr>

<tr><td><label><b>P A N of Proprietor/Firm<br />/Company/Partners/Directors</b></label></td><td><input type="text" name="txt_pan_proprietor" id ="txt_pan_proprietor" size="50" onkeyup="validatetxtbox(this.id);"></td></tr>

<tr><td><label><b>Biodata Of Proprietor/Firm<br />/Company/Partners/Directors</b></label></td><td><input type="radio" name="rd_biodata_proprietor" id ="rd_biodata_proprietor" value="yes"/>Yes<input type="radio" name="rd_biodata_proprietor" id ="rd_biodata_proprietor" value="No"/>No</td></tr>

<tr><td><label><b>If Partnership Firm:Partnership Deed</b></label></td><td><input type="radio" name="rd_if_partnership_firm_deed" id ="rd_if_partnership_firm_deed" value="yes"/>Yes<input type="radio" name="rd_if_partnership_firm_deed" id ="rd_if_partnership_firm_deed" value="no"/>No</td></tr>

<tr><td><label><b>If Private Limitated Company:<br />Memorandum And Artical of Association </b></label></td><td><input type="radio" name="rd_if_private_lmt_comp_memo_artical" id ="rd_if_private_lmt_comp_memo_artical" value="yes"/>Yes<input type="radio" name="rd_if_private_lmt_comp_memo_artical" id ="rd_if_private_lmt_comp_memo_artical" value="no"/>No</td></tr>

<tr><td><label><b>Profession Tax Number of Proprietor/Partners <br />/Directors And Company</b></label></td><td><input type="text" name="txt_profession_tax_number" id="txt_profession_tax_number" size="50" onkeyup="validatetxtbox(this.id);"></td></tr>

<tr><td><label><b>Installed Capacity</b></label></td><td><input type="text" name="txt_installed_capacity" id ="txt_installed_capacity" size ="20"/></td></tr>
<tr><td><label><b>Proposed Capacity </b></label></td><td><input type="text" name="txt_proposed_capacity" id ="txt_proposed_capacity" size = "20"/></td></tr>

<tr><td><label><b>Electricity Load</b></label></td><td><input type="text" name="txt_electricity_load" id="txt_electricity_load" size="50" onkeyup="validatetxtbox(this.id);"></td></tr>

<tr style="display:none;"><td><label><b>Prepared By</b></label></td>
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


<tr style="display:none;"><td><label><b>Work Done By</b></label></td>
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
<center><input type="button" name="btn_add_project_report" id="btn_add_project_report" value="Save" onclick="add_project_report();show_generic_code();"   /></center>
</td></tr>


<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="project_report" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="pcr_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="PROJECT REPORT" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_project_report.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_pcr_no" />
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
generic_remarks('project_report','pcr_no',$code,'Add','PCR');
?>
</tr></table>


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
        inputField : "txt_moratorium_period",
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
