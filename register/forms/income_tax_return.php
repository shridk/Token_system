<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
	
/*function btn_printenable(form)
{
//var objA1 = document.getElementById('btn_add_income_tax_return');
//var objA2 = document.getElementById('add_new');
var a = document.getElementById('cmb_token_no').value;
var b = document.getElementById('txt_name_of_frim').value;
var c = document.getElementById('chk_contitution').value;
var d = document.getElementById('txt_name_of_authorised_signatory').value;
var e = document.getElementById('txt_address_of_business_place1').value;
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');

 if(a!='' && b!='' && c!='' && d!='' && e!='')
{
  //objA1.disabled = true;
  //objA2.disabled = false;
  btn_creat_task.style.display ='block' ;
  bt_save.style.display ='none';
}
else
{return false ;}

}*/

function create_code()
{
	
	var str = document.getElementById("cmb_itr_category").value;
	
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
	var myTable = document.getElementById('table_form');
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML = xmlhttp.responseText;	
	}
	}
xmlhttp.open("GET","create_code.php?id="+str,true);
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

  var a = document.getElementById('cmb_token_no').value;
var b = document.getElementById('txt_name_of_frim').value;
var c = document.getElementById('chk_contitution').value;
var d = document.getElementById('txt_name_of_authorised_signatory').value;
var e = document.getElementById('txt_address_of_business_place1').value;
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');

 if(a!='' && b!='' && c!='' && d!='')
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
 if(id=='chk_lic_ppf')
 {
   if(document.frm_income_tax_return.chk_lic_ppf.checked == true)
 {
     document.getElementById("txt_chk_lic_ppf").disabled = false;
 }
   else  
     document.getElementById("txt_other_owned_b").disabled = true;
 }
 
 
 else if(id=='chk_ulip_mutul_funds')
{
 if(document.frm_income_tax_return.chk_ulip_mutul_funds.checked == true)
 {
     document.getElementById("txt_chk_ulip_mutul_funds").disabled = false;
 }
   else
    document.getElementById("txt_chk_ulip_mutul_funds").disabled = true;
}

else if(id=='chk_education_fees')
{
 if(document.frm_income_tax_return.chk_education_fees.checked == true)
 {
     document.getElementById("txt_chk_education_fees").disabled = false;
 }
   else
    document.getElementById("txt_chk_education_fees").disabled = true;
}


else if(id=='chk_housing_loan')
{
 if(document.frm_income_tax_return.chk_housing_loan.checked == true)
 {
     document.getElementById("txt_chk_housing_loan").disabled = false;
 }
   else
    document.getElementById("txt_chk_housing_loan").disabled = true;
}



else if(id=='chk_mediclaim')
{
 if(document.frm_income_tax_return.chk_mediclaim.checked == true)
 {
     document.getElementById("txt_chk_mediclaim").disabled = false;
 }
   else
    document.getElementById("txt_chk_mediclaim").disabled = true;
}


else if(id=='chk_rent_paid')
{
 if(document.frm_income_tax_return.chk_rent_paid.checked == true)
 {
     document.getElementById("txt_chk_rent_paid").disabled = false;
 }
   else
    document.getElementById("txt_chk_rent_paid").disabled = true;
}



else if(id=='chk_physically_handicapped')
{
 if(document.frm_income_tax_return.chk_physically_handicapped.checked == true)
 {
     document.getElementById("txt_chk_physically_handicapped").disabled = false;
 }
   else
    document.getElementById("txt_chk_physically_handicapped").disabled = true;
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


    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>INCOME TAX RETURN</title>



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
<div class="art-nav-outer">
	<ul class="art-hmenu">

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
								
								<form action="#" name="frm_income_tax_return"  method="post">




<?php 


	
$date =date('d-m-Y');
//print_r($_POST);
if(isset($_POST['token_no']))
{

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


$sql = mysql_query("select * from client_info where token_no='$_POST[token_no]'");

$row = mysql_fetch_assoc($sql);

	$sq_code = mysql_query("select * from customer_master where cust_name='$row[client_name]'");
	$row_code = mysql_fetch_assoc($sq_code);	
	$client_code = $row_code['cust_code'];
	$financial_year = $row['year'];
	$itr_category =$_POST['cmb_itr_category'];
    $sq_table_name = mysql_query("select table_name from tasks where task_name='$itr_category'");
    $row_table_name = mysql_fetch_assoc($sq_table_name);	
    $table_name = $row_table_name['table_name'];
	$count = 0;
	$sql=mysql_query("SELECT itr_no from $table_name");
	while($row_form_code = mysql_fetch_assoc($sql))
	{
	$count = $count + 1;
	}
	$var = $count + 1;
	$code = 'ITR'.$var;
	
}

?>

<table class="table" width="750" align="center">
 <tr><td colspan="7"><h2><center>INCOME TAX RETURN</center></h2></td></tr>
<?php
    if(isset($_POST['token_no']))
	{
	?>
<tr><td><b>ITR CATEGORY</b><select name="cmb_itr_category" id="cmb_itr_category" style="width:200px" onchange="create_code();" disabled="disabled">
<option value="itr_salary">ITR SALARY</option>
<option value="itr_business">ITR BUSINESS</option>
<option value="itr_co_operative">ITR CO-OPERATIVE</option>
<option value="itr_company">ITR COMPANY</option>
<option value="itr_trust">ITR TRUST</option>
<option value="itr_notices">ITR NOTICES</option>
<option value="itr_tax_audit">ITR TAX AUDIT</option>
<option value="income_tax_return">INCOME TAX RETURNS</option>
<?php
  
	    echo "<option value='$itr_category' selected='selected'>$itr_category</option>";
		echo '</select>';
	}
	else
	{
	?>

	<tr><td><b>ITR CATEGORY</b><select name="cmb_itr_category" id="cmb_itr_category" style="width:200px" onchange="create_code();" >
<option value="itr_salary">ITR SALARY</option>
<option value="itr_business">ITR BUSINESS</option>
<option value="itr_co_operative">ITR CO-OPERATIVE</option>
<option value="itr_company">ITR COMPANY</option>
<option value="itr_trust">ITR TRUST</option>
<option value="itr_notices">ITR NOTICES</option>
<option value="itr_tax_audit">ITR TAX AUDIT</option>
<option value="income_tax_return">INCOME TAX RETURNS</option>
</select>

<?php
}
?>


&nbsp;&nbsp
</td>
	<?php
	if(isset($_POST['token_no']))
	{
	?>
<td><b>ITR No.</b><input type="text" name="txt_itr_no" id="txt_itr_no" size="5" value ="<?php echo $code ;?>" disabled="disabled"/></td>
	 <?php
	}
	else{
	?>
	<td><table id="table_form">
	<tbody>
	</tbody>
	</table></td>
	<?php
	}
	?>
<td>

<?php
//}
?>
<td>

&nbsp;&nbsp;
<b>TOKEN NO.<font color="#FF0000">*</font></b>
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
	</select>&nbsp;&nbsp;&nbsp;
	</td>
	<td><b>DATE</b><input type="text" name="txt_date" id="txt_date" value="<?php echo $date; ?>" size="8" disabled="disabled" /></td>
</tr>



<tr><td width="320"><label><b>NAME OF THE FIRM<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_frim" id="txt_name_of_frim" size="50" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>" style="display:none"/>
</td>
<tr><td><b>FINANCIAL YEAR</b></td><td colspan="4"><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled"/> </td></tr>

<tr><td><b>PAN NUMBER</b></td><td colspan="4"><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled"/></td></tr>
</tr>


<tr><td><label><b>CONSTITUTION<font color="#FF0000">*</font></b></label></td><td colspan="4"><input type="radio" name="chk_contitution" id ="chk_contitution" value="Proprietory"<?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Proprietory')  
{ ?> checked="checked" <?php } } ?> /><b>Proprietor</b><input type="radio" name="chk_contitution" id ="chk_contitution" value="Partnership" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Partnership')  
{ ?> checked="checked" <?php } } ?>/><b>Partnership</b><input type="radio" name="chk_contitution" id ="chk_contitution" value="Private Limited" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/><b>Private Limited</b><br />

<input type="radio" name="chk_contitution" id ="chk_contitution" value="Salary" /><b>Salary</b>
<input type="radio" name="chk_contitution" id ="chk_contitution" value="Other Income" /><b>Other Income</b>
<input type="radio" name="chk_contitution" id ="chk_contitution" value="Partner" /><b>Partner</b>

</td></tr>


<tr><td><b>NAME OF AUTHORISED SIGNATORY</b><font color="#FF0000">*</font></td><td colspan="5"><input type="text" name="txt_name_of_authorised_signatory" id="txt_name_of_authorised_signatory" size="40" /></td></tr>

<!--<tr><td><b>ADDRESS OF BUSINESS PLACE</b></td><td colspan="5"><textarea name="txt_address_of_business_place" id="txt_address_of_business_place" cols="50"></textarea></td></tr> -->

<tr><td rowspan="4"><b>ADDRESS OF BUSINESS PLACE</b><font color="#FF0000">*</font></td><td colspan="4"><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"/></td>
<tr><td colspan="4"><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"/></td></tr>
<tr><td colspan="4"><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>"/></td></tr>
<tr><td colspan="4"><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>"/></td></tr>

<tr><td><b>CITY</b></td><td colspan="4"><input type="text" name="txt_city" id="txt_city" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"/></td></tr>
<tr><td><b>STATE</b></td><td colspan="4"><input type="text" name="txt_state" id="txt_state" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"/></td></tr>
<tr><td><b>PIN CODE</b></td><td colspan="4"><input type="text" name="txt_pincode" id="txt_pincode" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"/></td></tr>

<tr><td><b>NATURE OF BUSINESS</b></td><td colspan="5"><input type="text" name="txt_nature_of_business" id="txt_nature_of_business" size="40" /></td></tr>

<!--------------------------------------------------------------------New Chnages ------------------------------------------------------------------>


<tr><td width="400"><b>WHETHER ACCOUNTS MAINTAINED BY US OR BY CLIENT</b></td><td colspan="5"><b>Yes</b><input type="radio" name="rdb_account_maintained" id="rdb_account_maintained" value="Yes" /><b>No</b><input type="radio" name="rdb_account_maintained" id="rdb_account_maintained" value="No" /></td></tr>

<tr><td rowspan="5"><b>GET DETAILS OF INVESTMENTS MADE FOR THE PURPOSE OF SECTION 80 C</b></td></tr>





<!--add text boxes for each one checkbox -->
<tr><td colspan="5"><input type="checkbox" name="chk_lic_ppf" id="chk_lic_ppf" value="Lic Ppf" onchange="display_other_text(this.id)"/><b>LIC PPF</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;


<input type="text" name="txt_chk_lic_ppf" id="txt_chk_lic_ppf" size="20" disabled="disabled" />
</td></tr>

<tr><td colspan="5"><input type="checkbox" name="chk_ulip_mutul_funds" id="chk_ulip_mutul_funds" value="Ulip Mutul Funds" onchange="display_other_text(this.id)" /><b>ULIP MUTUL FUNDS</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

<input type="text" name="txt_chk_ulip_mutul_funds" id="txt_chk_ulip_mutul_funds" size="20" disabled="disabled" />
</td></tr>

<tr><td colspan="5"><input type="checkbox" name="chk_education_fees" id="chk_education_fees" value="Education Fees" onchange="display_other_text(this.id)"/><b>EDUCATIONAL FEES</b><br />


<input type="text" name="txt_chk_education_fees" id="txt_chk_education_fees" size="20" disabled="disabled" />
</td></tr>

<tr><td colspan="6"><input type="checkbox" name="chk_housing_loan" id="chk_housing_loan" value="Housing Loan" onchange="display_other_text(this.id)"/><b>HOUSING LOAN</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

<input type="text" name="txt_chk_housing_loan" id="txt_chk_housing_loan" size="20" disabled="disabled" />

</td></tr>

<tr><td rowspan="4"><b>GET DETAILS OF INVESTMENTS AND PAYMENTS FOR THE PURPOSE OF CHAPTER VI A</b></td></tr>

<tr><td colspan="6"><input type="checkbox" name="chk_mediclaim" id="chk_mediclaim" value="Mediclaim" onchange="display_other_text(this.id)"/><b>MEDICLAIM</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

<input type="text" name="txt_chk_mediclaim" id="txt_chk_mediclaim" size="20" disabled="disabled" />

</td></tr>

<tr style="display:none"><td colspan="6"><input type="checkbox" name="chk_donations" id="chk_donations" value="Donations" /><b>DONATIONS</b></td></tr>

<tr><td colspan="6"><input type="checkbox" name="chk_rent_paid" id="chk_rent_paid" value="Rent Paid" onchange="display_other_text(this.id)"/><b>RENT PAID</b>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="txt_chk_rent_paid" id="txt_chk_rent_paid" size="20" disabled="disabled" />

</td></tr>

<tr><td colspan="6"><input type="checkbox" name="chk_physically_handicapped" id="chk_physically_handicapped" value="Physically Handicapped" onchange="display_other_text(this.id)"/><b>PHYSICALLY HANDICAPPED</b><br />
<input type="text" align="left" name="txt_chk_physically_handicapped" id="txt_chk_physically_handicapped" size="19" disabled="disabled" />
</td></tr>




<!--end of new fileds -->



<tr><td colspan="6"><b><center>DONATION</center></b></td></tr>

<tr><td><b>DONATION RECIEPT DETAILS</b></td><td colspan="6"><input type="text" name="txt_donation_recipt_details" id="txt_donation_recipt_details" size="20" /></td></tr>

<tr><td><b>PAN NUMBER OF THE PERSON TO WHOM DONATION IS GIVEN </b></td><td colspan="6"><input type="text" name="txt_pan_no_for_donation" id="txt_pan_no_for_donation" size="20" /></td></tr>

<tr><td><b>NAME OF FOUNDATION</b></td><td colspan="6"><input type="text" name="txt_name_of_foundation" id="txt_name_of_foundation" size="20" /></td></tr>

<tr><td><b>AMOUNT</b></td><td colspan="6"><input type="text" name="txt_donation_amount" id="txt_donation_amount" size="20" /></td></tr>

<!------------------------------------------------------------------------------------------------------------------------------------------------------------->
<tr><td><b>GET DETAILS OF INVESTMENT MADE(OTHER THAN IN CLAUSE 7 & 8)DURING THE YEAR</b></td><td colspan="5"><input type="text" name="txt_details_of_investment_during_year" id="txt_details_of_investment_during_year" size="40" /></td></tr>

<tr><td><b>GET DETAILS OF ASSETS ADDITION DURING THE YEAR</b></td><td colspan="5"><input type="text" name="txt_details_of_assets_addition_during_year" id="txt_details_of_assets_addition_during_year" size="40" /></td></tr>

<tr><td><b>GET EXPLANATION OF BANK ACCOUNTS ENTRIES BOTH DEBIT AND CREDIT</b></td><td colspan="5"><input type="text" name="txt_explanation_of_bank_accounts" id="txt_explanation_of_bank_accounts" size="40" /></td></tr>

<tr><td><b>ESTIMATED CHARGES<br />(INCLUDING OUT OF POCKET EXPENSES AND GOVT.FEES)</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" /></td></tr>

<tr><td><b>DETAILS OF ALL BANK ACCOUNTS WITH XEROX COPIES</b></td><td colspan="5"><b>RECEIVED</b><input type="radio" name="rdb_details_of_bank_accounts" id="rdb_details_of_bank_accounts" value="RECEIVED" /><b>NOT RECEIVED</b><input type="radio" name="rdb_details_of_bank_accounts" id="rdb_details_of_bank_accounts" value="NOT RECEIVED" /></td></tr>

<tr><td><b>DETAILS OF CASH DEPSITED DURING THE YEAR</b></td><td colspan="5"><input type="text" name="txt_details_of_cash_deposited" id="txt_details_of_cash_deposited" size="40" /></td></tr>

<!----------------------------------------------New Chnages -------------------------------------------------->

<tr style="display:none;"><td><b>CHECK 26 AS STATMENT ON INCOME TAX DETAILS</b></td><td colspan="5"><input type="text" name="txt_check_26_statment" id="txt_check_26_statment" size="40" /></td></tr>

<tr style="display:none;"><td><b>CHECK ADVANCE TAX AND TDS DETAILS</b></td><td colspan="5"><input type="text" name="txt_check_advance_tax_and_tds_details" id="txt_check_advance_tax_and_tds_details" size="40" /></td></tr>

<tr style="display:none;"><td><b>RECEIPTS & PAYMENTS ABOVE Rs.20,000/- IN CASH -GET DETAILS</b></td><td colspan="5"><input type="text" name="txt_details_of_receipts_and_payments" id="txt_details_of_receipts_and_payments" size="40" /></td></tr>
<!-------------------------------------------------------------------------------------------------------------->
<tr><td><b>GET INFORMATION ABOUT ABNOTMAL TRASACTION MADE DURING THE YEAR</b></td><td colspan="5"><input type="text" name="txt_details_of_abnormal_transactions" id="txt_details_of_abnormal_transactions" size="40" /></td></tr>

<tr><td><b>DETAILS OF PAYMENTS OF STATUTORY DUES LIKE VAT ,SERVICE TAX, EXCISE ,PROFWSSION TAX ETC. </b></td><td colspan="5"><input type="text" name="txt_details_of_payment_of_statutory_dues" id="txt_details_of_payment_of_statutory_dues" size="40" /></td></tr>
<!-----------------------------------------------------------------New Chnages---------------------->
<tr style="display:none"><td><b>GET HOUSING LOAN AND OTHER LOAN STATEMENTS</b></td><td colspan="5"><input type="text" name="txt_housing_loan_other_loan_statements" id="txt_housing_loan_other_loan_statements" size="40" /></td></tr>


<tr><td colspan="6"><b><center>HOUSING LOAN</center></b></td></tr>

<tr><td><b>LOAN STATEMENT</b></td><td colspan="5"><b>RECEIVED</b><input type="radio" name="rdb_housing_loan_statements" id="rdb_housing_loan_statements" value="RECEIVED" /><b>NOT RECEIVED</b><input type="radio" name="rdb_housing_loan_statements" id="rdb_housing_loan_statements" value="NOT RECEIVED" /></td></tr>

<tr><td><b>INTEREST AMOUNT</b></td><td colspan="5"><input type="text" name="txt_housing_loan_interest_amount" id="txt_housing_loan_interest_amount" size="20" /></td></tr>

<tr><td><b>PRINCIPAL AMOUNT</b></td><td colspan="5"><input type="text" name="txt_housing_loan_principal_amount" id="txt_housing_loan_principal_amount" size="20" /></td></tr>

<tr><td><b>OTHER LOAN STATEMENT</b></td><td colspan="5"><b>RECEIVED</b><input type="radio" name="rdb_housing_other_loan_statements" id="rdb_housing_other_loan_statements" value="RECEIVED" /><b>NOT RECEIVED</b><input type="radio" name="rdb_housing_other_loan_statements" id="rdb_housing_other_loan_statements" value="NOT RECEIVED" /></td></tr>

<tr><td><b>DRAWINGS AMOUNT </b></td><td colspan="5"><input type="text" name="txt_drawings_amount" id="txt_drawings_amount" size="20" /></td></tr>

<tr><td colspan="6"><center><b>CAPITAL ACCOUNT</b></center></td></tr>
<tr><td><b>SHARES SALE/ PURCHASE LEDGER</b></td><td colspan="6"><b>RECEIVED</b><input type="radio"  name="rdb_shares_sale_purchase_ledger" id="rdb_shares_sale_purchase_ledger" value="RECEIVED" /><b>NOT RECEIVED</b><input type="radio"  name="rdb_shares_sale_purchase_ledger" id="rdb_shares_sale_purchase_ledger" value="NOT RECEIVED" /></td></tr>

<tr><td><b>IF SALE PURCHASE OF PROPERTY INDEX 2</b></td><td colspan="6"><b>RECEIVED</b><input type="radio"  name="rdb_sale_purchase_property_index2" id="rdb_sale_purchase_property_index2" value="RECEIVED" /><b>NOT RECEIVED</b><input type="radio"  name="rdb_sale_purchase_property_index2" id="rdb_sale_purchase_property_index2" value="NOT RECEIVED" /></td></tr>

<tr><td colspan="6"><b><center>INCOME FORM OTHER SOURCES</center></b></td></tr>

<tr><td><b>INTEREST</b></td><td colspan="5"><input type="text" name="txt_income_from_other_interest" id="txt_income_from_other_interest" size="20" /></td></tr>

<tr><td><b>DIVIDEND</b></td><td colspan="5"><input type="text" name="txt_dividend" id="txt_dividend" size="20" /></td></tr>


<tr><td><b>OTHER INCOME </b></td><td colspan="5"><input type="text" name="txt_other_income" id="txt_other_income" size="20" /></td></tr>

<tr style="display:none"><td><b>LOAN STATEMENT</b></td><td colspan="5"><b>RECEIVED</b><input type="radio" name="rdb_housing_loan_statements_other_source" id="rdb_housing_loan_statements_other_source" value="NOT RECEIVED" /><b>NOT RECEIVED</b><input type="radio" name="rdb_housing_loan_statements_other_source" id="rdb_housing_loan_statements_other_source" value="NOT RECEIVED"  /></td></tr>

<tr><td colspan="6"><b><center>HOUSE PROPERTY</center></b></td></tr>

<tr><td><b>HOUSE PROPERTY</b></td><td colspan="5"><b>RENTED</b><input type="radio" name="rdb_housing_property" id="rdb_housing_property" value="RENTED" /><b>SELF OCCUPIED</b><input type="radio" name="rdb_housing_property" id="rdb_housing_property" value="SELF OCCUPIED" /></td></tr>

<tr><td><b>AMOUNT</b></td><td colspan="5"><input type="text" name="txt_housing_property_amount" id="txt_housing_property_amount" size="20" /></td></tr>

<tr><td><b>INTEREST ON HOUSING LOAN AMOUNT</b></td><td colspan="5"><input type="text" name="txt_interest_on_housing_loan_amount" id="txt_interest_on_housing_loan_amount" size="20" /></td></tr>

<tr><td><b>MUNICIPAL TAX PAID AMOUNT</b></td><td colspan="5"><input type="text" name="txt_municipal_tax_paid_amount" id="txt_municipal_tax_paid_amount" size="20" /></td></tr>

<tr><td><b>OTHER EXPENSES AMOUNT</b></td><td colspan="5"><input type="text" name="txt_other_expeness_amount" id="txt_other_expeness_amount" size="20" /></td></tr>

<!---------------------------------------------------------------------------------------------------------------------->

<tr><td colspan="6"><center><b>OTHER</b></center></td></tr>
<tr><td><b>GET FORM NO 16 IN CASE OF SALARIED PERSONS</b></td><td colspan="5"><input type="text" name="txt_form_no_16" id="txt_form_no_16" size="40" /></td></tr>

<tr><td><b>IF ANY CAPITAL ASSET IS SOLD, GET PURCHASE AND SALE AGREEMENTS AND EXPENSES INCURRED COPIES</b></td>
<td colspan="6"><b>RECEIVED</b><input type="radio"  name="txt_if_capital_asset_sold_purchase_details" id="txt_if_capital_asset_sold_purchase_details" value="RECEIVED" /><b>NOT RECEIVED</b><input type="radio"  name="txt_if_capital_asset_sold_purchase_details" id="txt_if_capital_asset_sold_purchase_details" value="NOT RECEIVED" /></td>


</tr>
<!-----------------------------------New chnages------------------------------------------------------------------------>
<tr><td><b>AGRICULTURAL INCOME</b></td><td colspan="5"><input type="text" name="txt_agricultural_income" id="txt_agricultural_income" size="20" /></td></tr>

<tr><td><b>EXEMPT INCOME</b></td><td colspan="5"><input type="text" name="txt_exempt_income" id="txt_exempt_income" size="20" /></td></tr>



<tr><td><b>IF NRI ASK IF STAY WAS FOR 182 DAYS OR NOT?</b></td><td colspan="5"><b>Yes</b><input type="radio" name="rdb_if_nri_stay_182_days" id="rdb_if_nri_stay_182_days" value="Yes" /><b>No</b><input type="radio" name="rdb_if_nri_stay_182_days" id="rdb_if_nri_stay_182_days" value="No" /></td></tr>

<tr><td><b>WHETHER PASSPORT OF NRI RECEIVED OR NOT?</b></td><td colspan="5"><b>Yes</b><input type="radio" name="rdb_if_nri_get_passport_copy" id="rdb_if_nri_get_passport_copy" value="Yes" /><b>No</b><input type="radio" name="rdb_if_nri_get_passport_copy" id="rdb_if_nri_get_passport_copy" value="No" /></td></tr>
<!------------------------------------------------------------------------------------------------------------------------>
<tr><td colspan="7"><center><b>BILL NO</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" /><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" disabled="disabled"/><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" /></center></tr>

<tr style="display:none"><td><label><b>PREPARED BY</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<option value=''>Select</option>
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

<tr style="display:none"><td><label><b>WORK DONE BY</b></label></td><td colspan="5">

<select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>

</select>
</td></tr>
<tr style="display:none"><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row11 = mysql_fetch_array($result)) 
{
echo "<option value='$row11[emp_no]'>$row11[emp_name]</option>";
}

?>

</select>
</td></tr>

<tr><td id="bt_save" colspan="5">
<center><input type="button" name="btn_add_income_tax_return" id="btn_add_income_tax_return" value="Save" onclick="add_income_tax_return();show_generic_code();" />

</center>
</td></tr>

<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="<?php echo $table_name; ?>" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="itr_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="<?php echo $itr_category; ?>" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_income_tax_return.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="txt_itr_no" />
</td>
</tr>
</table>
</form>

<table width="750">
<tr>
<td width="750" id="bt_create_task" style="display:none" colspan="2"><center><input type="button" disabled="disabled" value="Save" />
<input type="text" name="txt_origin" id="txt_origin" style="display:none" value="from_upload_back"/>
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
generic_remarks($table_name,'itr_no',$code,'Add','ITR');
?>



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
        inputField : "txt_bill_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>

<!--<tr><td colspan="6"><center><input type="button" name="btn_add_income_tax_return" id="btn_add_income_tax_return" value="Save" onclick="btn_printenable(this.form)" /><input type="reset" name="btn_reset" value="Cancel" /><a href="income_tax_return.php"><input type="button" value="Add New" name="add_new" id="add_new" disabled="disabled"/></a></center></td></tr> -->

<div id="error"></div>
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
