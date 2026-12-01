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


<script type="text/javascript">
	
	/*function button_enable()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_income_tax_return');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
*/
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
                                        <h2 class="art-postheader"><center></center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
								<form action="../reports/update_income_tax_return.php" name="frm_income_tax_return"   method="post" target="_blank">
<table class="table" width="750" align="center">

<tr><td colspan="7"><center><h2>INCOME TAX RETURN</h2></center></td></tr>
<?php
//print_r($_POST);
//echo "table name".$_POST['txt_itr_table_name'];
//echo "form id".$_POST['txt_id'];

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

if ($_POST['txt_origin'] == 'client_token')
{

	$itr_table_name = $_POST['txt_itr_table_name'];
	$itr_form_code = $_POST['txt_id'];
	$itr_category = $_POST['cmb_itr_category'];	
	?>
	<input type="text" name="txt_origin" id="txt_origin" value="client_token" style="display:none" />
	<input type="text" name="txt_itr_table_name" id="txt_itr_table_name" value="<?php echo $itr_table_name ; ?>" style="display:none" />
	<input type="text" name="txt_id" id="txt_id" value="<?php echo $itr_form_code ; ?>" style="display:none"/>
	<input type="text" name="cmb_itr_category_for_print" id="cmb_itr_category_for_print" value="<?php echo $itr_table_name ; ?>" style="display:none" />
	<?php	
	$sq = mysql_query("select * from $_POST[txt_itr_table_name] where itr_no='$_POST[txt_id]'");
}
else if($_POST['txt_origin'] == 'from_find_client')
{
	$itr_category = $_POST['cmb_itr_category'];
	$itr_form_code = $_POST['txt_itr_no'];
	$sq_table_name = mysql_query("select table_name from tasks where task_name='$itr_category'");
	$row_table_name = mysql_fetch_assoc($sq_table_name);	
	$itr_table_name = $row_table_name['table_name'];
	//echo "******************************".$itr_category;
	?>
	<input type="text" name="txt_origin" id="txt_origin" value="from_find_client" style="display:none" />
	<input type="text" name="cmb_itr_category" id="cmb_itr_category" value="<?php echo $itr_category ; ?>" style="display:none" />
	<input type="text" name="cmb_itr_category_for_print" id="cmb_itr_category_for_print" value="<?php echo $itr_table_name ; ?>" style="display:none" />
	<input type="text" name="txt_itr_no" id="txt_itr_no" value="<?php echo $itr_form_code ; ?>"  style="display:none"/>
	<?php
	
	/*$sq_table_name = mysql_query("select task_name from tasks where table_name='$itr_table_name'");
	$row_task_name = mysql_fetch_assoc($sq_table_name);	
	$itr_category = $row_task_name['task_name'];*/
	$sq = mysql_query("select * from $itr_table_name where itr_no='$itr_form_code'");
	//echo "**".$sq;

}
else if($_POST['txt_origin'] == 'direct_update_forms')
{
    $itr_table_name = $_POST['cmb_itr_category'];
	//echo $itr_table_name; 
	$itr_form_code = $_POST['txt_itr_no'];
	//$itr_table_name = $_POST['cmb_itr_category'];
	//$itr_category = $_POST['txt_form_name'];
	?>
	<input type="text" name="txt_origin" id="txt_origin" value="direct_update_forms" style="display:none" />
	<input type="text" name="cmb_itr_category" id="cmb_itr_category" value="<?php echo $itr_table_name; ?>" style="display:none;" />
	<input type="text" name="txt_itr_no" id="txt_itr_no" value="<?php echo $itr_form_code ; ?>"  style="display:none"/>
	<?php
		$sq_table_name = mysql_query("select task_name from tasks where table_name='$itr_table_name'");
		$row_task_name = mysql_fetch_assoc($sq_table_name);	
		$itr_category = $row_task_name['task_name'];
    $sq = mysql_query("select * from $itr_table_name where itr_no='$itr_form_code'");
}
while($row = mysql_fetch_assoc($sq))
{
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
?>

<tr><td><b>ITR CATEGORY</b></td><td colspan="6"><input type="text" name="cmb_itr_category" id="cmb_itr_category" size="25" value="<?php echo $itr_category; ?>"  /><input type="text" name="txt_table_name" id="txt_table_name" value="<?php echo $itr_table_name ?>" style="display:none"  /></td></tr><tr><td><label><b>ITR No.<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_itr_no" id="txt_itr_no" size="10" value="<?php echo $row['itr_no']; ?>" disabled="disabled" /><input type="text" name="txt_itr_no" id="txt_itr_no" size="10" value="<?php echo $row['itr_no']; ?>" style="display:none;" /></td><td style="display:none"><b>NWR No.</b><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10"/> <b>VN No.</b><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" /></td>
<td><b>TOKEN No.<font color="#FF0000">*</font></b></td>
<td><select name="cmb_token_no" id="cmb_token_no" style="width:90px" disabled="disabled">
	<?php
	
	if ($_POST['txt_origin'] == 'client_token' || $_POST['txt_origin'] == 'from_find_client')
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
</td><td><b>DATE</b></td><td><input type="text" name="txt_date" id="txt_date" value="<?php echo date('d-m-Y') ?>" size="8" disabled="disabled" />
</tr>


<tr><td> <b>Previous Token And Date</b></td><td colspan="6">

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[itr_no]' and tablename='$itr_table_name'");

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
</table></td></tr>

<tr><td width="320"><label><b>NAME OF THE FIRM<font color="#FF0000">*</font></b></label></td><td colspan="7"><input type="text" name="txt_name_of_frim" id="txt_name_of_frim" size="50" value="<?php echo $row['name_of_the_firm'] ?>" />
</td>
</tr>

<tr><td><b>Financial Year</b></td><td colspan="7"><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $row['year']; ?>" disabled="disabled"/></td></tr>

<tr><td><b>PAN Number</b></td><td colspan="7"><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number']; ?>" disabled="disabled"/></td></tr>


<tr><td><label><b>CONSTITUTION<font color="#FF0000">*</font></b></label></td><td colspan="6"><input type="radio" name="chk_contitution" id ="chk_contitution" value="Proprietory"<?php 
{ if($row['constitution']=='Proprietory')  
{ ?> checked="checked" <?php } } ?> /><b>Proprietor</b><input type="radio" name="chk_contitution" id ="chk_contitution" value="Partnership" <?php 
{ if($row['constitution']=='Partnership')  
{ ?> checked="checked" <?php } } ?>/><b>Partnership</b><input type="radio" name="chk_contitution" id ="chk_contitution" value="Private Limited" <?php { if($row['constitution']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/><b>Private Limited</b><br />

<input type="radio" name="chk_contitution" id ="chk_contitution" value="Salary" <?php { if($row['constitution']=='Salary')  
{ ?> checked="checked" <?php } }?> /><b>Salary</b>
<input type="radio" name="chk_contitution" id ="chk_contitution" value="Other Income" <?php { if($row['constitution']=='Other Income')  
{ ?> checked="checked" <?php } }?> /><b>Other Income</b>
<input type="radio" name="chk_contitution" id ="chk_contitution" value="Partner" <?php { if($row['constitution']=='Partner')  
{ ?> checked="checked" <?php } }?> /><b>Partner</b>
</td></tr>

<tr><td><b>NAME OF AUTHORISED SIGNATORY</b></td><td colspan="6"><input type="text" name="txt_name_of_authorised_signatory" id="txt_name_of_authorised_signatory" size="40" 
value="<?php echo $row['name_of_authorised_signatory'] ?>" /></td></tr>

<tr><td rowspan="4"><b>ADDRESS OF BUSINESS PLACE</b><font color="#FF0000">*</font></td><td colspan="6"><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" disabled="disabled" value = "<?php {echo $row['address_of_business_place1']; }?>"/></td>
<tr><td colspan="6"><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" disabled="disabled" value = "<?php {echo $row['address_of_business_place2']; }?>"/></td></tr>
<tr><td colspan="6" ><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" disabled="disabled" value = "<?php {echo $row['address_of_business_place3']; }?>"/></td></tr>
<tr><td colspan="6"><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" disabled="disabled" value = "<?php {echo $row['address_of_business_place4']; }?>"/></td></tr>

<tr><td><b>CITY</b></td><td colspan="6"><input type="text" name="txt_city" id="txt_city" disabled="disabled" value = "<?php {echo $row['city']; }?>"/></td></tr>
<tr><td><b>STATE</b></td><td colspan="6"><input type="text" name="txt_state" id="txt_state" disabled="disabled" value = "<?php {echo $row['state']; }?>"/></td></tr>
<tr><td><b>PIN CODE</b></td><td colspan="6"><input type="text" name="txt_pincode" id="txt_pincode" disabled="disabled" value = "<?php {echo $row['pincode']; }?>"/></td></tr>

<tr><td><b>NATURE OF BUSINESS</b></td><td colspan="6"><input type="text" name="txt_nature_of_business" id="txt_nature_of_business" size="40" value="<?php echo $row['nature_of_business'] ?>" /></td></tr>

<tr><td width="400"><b>WHETHER ACCOUNTS MAINTAINED BY US OR BY CLIENT</b></td><td colspan="5"><b>Yes</b><input type="radio" name="rdb_account_maintained" id="rdb_account_maintained" value="Yes" <?php { if($row['account_maintained_by']=='Yes')  
{ ?> checked="checked" <?php } }?>  /><b>No</b><input type="radio" name="rdb_account_maintained" id="rdb_account_maintained" value="No" <?php { if($row['account_maintained_by']=='No')  
{ ?> checked="checked" <?php } }?> /></td></tr>



<tr><td rowspan="5"><b>GET DETAILS OF INVESTMENTS MADE FOR THE PURPOSE OF SECTION 80 C</b></td></tr>

<!--NEW CHAGES -->
<tr><td colspan="5"><input type="checkbox" name="chk_lic_ppf" id="chk_lic_ppf" value="Lic Ppf" onchange="display_other_text(this.id)" <?php if($row['lic_ppf']!='')
{ ?> checked="checked" <?php }?> /><b>LIC PPF</b>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input type="text" name="txt_chk_lic_ppf" id="txt_chk_lic_ppf" size="20" disabled="disabled" value="<?php echo $row['txt_chk_lic_ppf'] ?>"/>
</td></tr>


<tr><td colspan="5"><input type="checkbox" name="chk_ulip_mutul_funds" id="chk_ulip_mutul_funds" onchange="display_other_text(this.id)" value="Ulip Mutul Funds" <?php if($row['ulip_mutual_funds']!='')
{ ?> checked="checked" <?php }?> /><b>ULIP MUTUL FUNDS</b>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br />
<input type="text" name="txt_chk_ulip_mutul_funds" id="txt_chk_ulip_mutul_funds" size="20" disabled="disabled" value="<?php echo $row['txt_chk_ulip_mutul_funds'] ?>"/>
</td></tr>


<tr><td colspan="5"><input type="checkbox" name="chk_education_fees" id="chk_education_fees" onchange="display_other_text(this.id)" value="Education Fees" <?php if($row['educational_fees']!='')
{ ?> checked="checked" <?php }?> /><b>EDUCATIONAL FEES</b>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br />
<input type="text" name="txt_chk_education_fees" id="txt_chk_education_fees" size="20" disabled="disabled" value="<?php echo $row['txt_chk_education_fees'] ?>"/>

</td></tr>


<tr><td colspan="6"><input type="checkbox" name="chk_housing_loan" id="chk_housing_loan" onchange="display_other_text(this.id)" value="Housing Loan" <?php if($row['housing_loan']!='')
{ ?> checked="checked" <?php }?> /><b>HOUSING LOAN</b>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br />
<input type="text" name="txt_chk_housing_loan" id="txt_chk_housing_loan" size="20" disabled="disabled" value="<?php echo $row['txt_chk_housing_loan'] ?>"/>

</td></tr>



<tr><td rowspan="4"><b>GET DETAILS OF INVESTMENTS AND PAYMENTS FOR THE PURPOSE OF CHAPTER VI A</b></td></tr>

<tr><td colspan="6"><input type="checkbox" name="chk_mediclaim" id="chk_mediclaim" onchange="display_other_text(this.id)" value="Mediclaim" <?php if($row['mediclaim']!='')
{ ?> checked="checked" <?php }?> /><b>MEDICLAIM</b>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input type="text" name="txt_chk_mediclaim" id="txt_chk_mediclaim" size="20" disabled="disabled" value="<?php echo $row['txt_chk_mediclaim'] ?>"/>

</td></tr>


<tr style="display:none"><td colspan="6"><input type="checkbox" name="chk_donations" id="chk_donations"  value="Donations" <?php if($row['donations']!='')
{ ?> checked="checked" <?php }?> /><b>DONATIONS</b></td></tr>



<tr><td colspan="6"><input type="checkbox" name="chk_rent_paid" id="chk_rent_paid" value="Rent Paid" onchange="display_other_text(this.id)" <?php if($row['rent_paid']!='')
{ ?> checked="checked" <?php }?> /><b>RENT PAID</b>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="txt_chk_rent_paid" id="txt_chk_rent_paid" size="20" disabled="disabled" value="<?php echo $row['txt_chk_rent_paid'] ?>"/>

</td></tr>

<tr><td colspan="6"><input type="checkbox" name="chk_physically_handicapped" id="chk_physically_handicapped"  onchange="display_other_text(this.id)" value="Physically Handicapped"  <?php if($row['physically_handicapped']!=''){ ?> checked="checked" <?php }?> /><b>PHYSICALLY HANDICAPPED</b><br />
<input type="text" align="left" name="txt_chk_physically_handicapped" id="txt_chk_physically_handicapped" size="20" disabled="disabled" 
value="<?php echo $row['txt_chk_physically_handicapped'] ?>" />


</td></tr>



<tr><td colspan="6"><b><center>DONATION</center></b></td></tr>

<tr><td><b>DONATION RECIEPT DETAILS</b></td><td colspan="6"><input type="text" name="txt_donation_recipt_details" id="txt_donation_recipt_details" size="20" value="<?php echo $row['details_of_investment_during_year_one'] ?>" /></td></tr>

<tr><td><b>PAN NUMBER OF THE PERSON TO WHOM DONATION IS GIVEN </b></td><td colspan="6"><input type="text" name="txt_pan_no_for_donation" id="txt_pan_no_for_donation" size="20" value="<?php echo $row['pan_no_for_donation'] ?>" /></td></tr>

<tr><td><b>NAME OF FOUNDATION</b></td><td colspan="6"><input type="text" name="txt_name_of_foundation" id="txt_name_of_foundation" size="20" value="<?php echo $row['name_of_foundation'] ?>" /></td></tr>

<tr><td><b>AMOUNT</b></td><td colspan="6"><input type="text" name="txt_donation_amount" id="txt_donation_amount" size="20" value="<?php echo $row['donation_amount'] ?>" /></td></tr>



<tr><td><b>GET DETAILS OF INVESTMENT MADE(OTHER THAN IN CLAUSE 7 & 8)DURING THE YEAR</b></td><td colspan="5"><input type="text" name="txt_details_of_investment_during_year" id="txt_details_of_investment_during_year" size="40" value="<?php echo $row['details_of_investment_during_year'] ?>" /></td></tr>

<tr><td><b>GET DETAILS OF ASSETS ADDITION DURING THE YEAR</b></td><td colspan="5"><input type="text" name="txt_details_of_assets_addition_during_year" id="txt_details_of_assets_addition_during_year" size="40" value="<?php echo $row['details_of_assets_addition_during_year'] ?>" /></td></tr>

<tr><td><b>GET EXPLANATION OF BANK ACCOUNTS ENTRIES BOTH DEBIT AND CREDIT</b></td><td colspan="5"><input type="text" name="txt_explanation_of_bank_accounts" id="txt_explanation_of_bank_accounts" size="40" value="<?php echo $row['explanation_of_bank_accounts'] ?>" /></td></tr>

<tr><td><b>ESTIMATED CHARGES<br />(INCLUDING OUT OF POCKET EXPENSES AND GOVT.FEES)</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" value="<?php echo $row['estimated_charges'] ?>"  /></td></tr>

<tr><td><b>DETAILS OF ALL BANK ACCOUNTS WITH XEROX COPIES</b></td><td colspan="5"><b>RECEIVED</b><input type="radio" name="rdb_details_of_bank_accounts" id="rdb_details_of_bank_accounts" value="RECEIVED" <?php if($row['details_of_bank_accounts']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT RECEIVED</b><input type="radio" name="rdb_details_of_bank_accounts" id="rdb_details_of_bank_accounts" value="NOT RECEIVED" <?php if($row['details_of_bank_accounts']=='NOT RECEIVED'){ ?> checked="checked" <?php }?> /></td></tr>



<tr><td><b>DETAILS OF CASH DEPSITED DURING THE YEAR</b></td><td colspan="5"><input type="text" name="txt_details_of_cash_deposited" id="txt_details_of_cash_deposited" size="40" value="<?php echo $row['details_of_cash_deposited'] ?>" /></td></tr>

<tr style="display:none;"><td><b>CHECK 26 AS STATMENT ON INCOME TAX DETAILS</b></td><td colspan="5"><input type="text" name="txt_check_26_statment" id="txt_check_26_statment" size="40"  
value="<?php echo $row['check26'] ?>" /></td></tr>

<tr style="display:none;"><td><b>CHECK ADVANCE TAX AND TDS DETAILS</b></td><td colspan="5"><input type="text" name="txt_check_advance_tax_and_tds_details" id="txt_check_advance_tax_and_tds_details" size="40"  value="<?php echo $row['chk_advance_tax_and_tds_details'] ?>" /></td></tr>

<tr style="display:none;"><td><b>RECEIPTS & PAYMENTS ABOVE Rs.20,000/- IN CASH -GET DETAILS</b></td><td colspan="5"><input type="text" name="txt_details_of_receipts_and_payments" id="txt_details_of_receipts_and_payments" size="40"  value="<?php echo $row['details_of_receipts_and_payments'] ?>" /></td></tr>

<tr><td><b>GET INFORMATION ABOUT ABNORMAL TRASACTION MADE DURING THE YEAR</b></td><td colspan="5"><input type="text" name="txt_details_of_abnormal_transactions" id="txt_details_of_abnormal_transactions" size="40"  value="<?php echo $row['details_of_abnormal_transactions'] ?>" /></td></tr>

<tr><td><b>DETAILS OF PAYMENTS OF STATUTORY DUES LIKE VAT ,SERVICE TAX, EXCISE ,PROFWSSION TAX ETC. </b></td><td colspan="5"><input type="text" name="txt_details_of_payment_of_statutory_dues" id="txt_details_of_payment_of_statutory_dues" size="40"  value="<?php echo $row['details_of_payment_of_statutory_dues'] ?>" /></td></tr>

<!-----------------------------------------------------------------New Chnages---------------------->
<tr style="display:none"><td><b>GET HOUSING LOAN AND OTHER LOAN STATEMENTS</b></td><td colspan="5"><input type="text" name="txt_housing_loan_other_loan_statements" id="txt_housing_loan_other_loan_statements" size="40" /></td></tr>


<tr><td colspan="6"><b><center>HOUSING LOAN</center></b></td></tr>

<tr><td><b>LOAN STATEMENT</b></td><td colspan="5"><b>RECEIVED</b><input type="radio" name="rdb_housing_loan_statements" id="rdb_housing_loan_statements" value="RECEIVED" <?php if($row['housing_loan_statements']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT RECEIVED</b><input type="radio" name="rdb_housing_loan_statements" id="rdb_housing_loan_statements" value="NOT RECEIVED" <?php if($row['housing_loan_statements']=='NOT RECEIVED'){ ?> checked="checked" <?php }?>   /></td></tr>

<tr><td><b>INTEREST AMOUNT</b></td><td colspan="5"><input type="text" name="txt_housing_loan_interest_amount" id="txt_housing_loan_interest_amount" size="20" value="<?php echo $row['housing_loan_interest_amount'] ?>" /></td></tr>

<tr><td><b>PRINCIPAL AMOUNT</b></td><td colspan="5"><input type="text" name="txt_housing_loan_principal_amount" id="txt_housing_loan_principal_amount" size="20" value="<?php echo $row['housing_loan_principal_amount'] ?>" /></td></tr>

<tr><td><b>OTHER LOAN STATEMENT</b></td><td colspan="5"><b>RECEIVED</b><input type="radio" name="rdb_housing_other_loan_statements" id="rdb_housing_other_loan_statements" value="RECEIVED" <?php if($row['housing_other_loan_statements_other']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT RECEIVED</b><input type="radio" name="rdb_housing_other_loan_statements" id="rdb_housing_other_loan_statements" value="NOT RECEIVED" <?php if($row['housing_other_loan_statements_other']=='NOT RECEIVED'){ ?> checked="checked" <?php }?> /></td></tr>

<tr><td><b>DRAWINGS AMOUNT </b></td><td colspan="5"><input type="text" name="txt_drawings_amount" id="txt_drawings_amount" size="20" value="<?php echo $row['drawings_amount'] ?>" /></td></tr>

<tr><td colspan="6"><center><b>CAPITAL ACCOUNT</b></center></td></tr>
<tr><td><b>SHARES SALE/ PURCHASE LEDGER</b></td><td colspan="6"><b>RECEIVED</b><input type="radio"  name="rdb_shares_sale_purchase_ledger" id="rdb_shares_sale_purchase_ledger" value="RECEIVED"  <?php if($row['shares_sale_purchase_ledger']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT RECEIVED</b><input type="radio"  name="rdb_shares_sale_purchase_ledger" id="rdb_shares_sale_purchase_ledger" value="NOT RECEIVED"  <?php if($row['shares_sale_purchase_ledger']=='NOT RECEIVED'){ ?> checked="checked" <?php }?> /></td></tr>

<tr><td><b>IF SALE PURCHASE OF PROPERTY INDEX 2</b></td><td colspan="6"><b>RECEIVED</b><input type="radio"  name="rdb_sale_purchase_property_index2" id="rdb_sale_purchase_property_index2" value="RECEIVED" <?php if($row['sale_purchase_property_index2']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT RECEIVED</b><input type="radio"  name="rdb_sale_purchase_property_index2" id="rdb_sale_purchase_property_index2" value="NOT RECEIVED" <?php if($row['sale_purchase_property_index2']=='NOT RECEIVED'){ ?> checked="checked" <?php }?> /></td></tr>

<tr><td colspan="6"><b><center>INCOME FORM OTHER SOURCES</center></b></td></tr>

<tr><td><b>INTEREST</b></td><td colspan="5"><input type="text" name="txt_income_from_other_interest" id="txt_income_from_other_interest" size="20" value="<?php echo $row['income_from_other_interest'] ?>" /></td></tr>

<tr><td><b>DIVIDEND</b></td><td colspan="5"><input type="text" name="txt_dividend" id="txt_dividend" size="20" value="<?php echo $row['dividend'] ?>" /></td></tr>


<tr><td><b>OTHER INCOME </b></td><td colspan="5"><input type="text" name="txt_other_income" id="txt_other_income" size="20" value="<?php echo $row['other_income'] ?>" /></td></tr>

<tr style="display:none"><td><b>LOAN STATEMENT</b></td><td colspan="5"><b>RECEIVED</b><input type="radio" name="rdb_housing_loan_statements_other_source" id="rdb_housing_loan_statements_other_source" value="RECEIVED" <?php if($row['housing_loan_statements_other']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT   RECEIVED</b><input type="radio" name="rdb_housing_loan_statements_other_source" id="rdb_housing_loan_statements_other_source" value="NOT RECEIVED" <?php if($row['housing_loan_statements_other']=='NOT RECEIVED'){ ?> checked="checked" <?php }?> /></td></tr>

<tr><td colspan="6"><b><center>HOUSE PROPERTY</center></b></td></tr>

<tr><td><b>HOUSE PROPERTY</b></td><td colspan="5"><b>RENTED</b><input type="radio" name="rdb_housing_property" id="rdb_housing_property" value="RENTED" <?php if($row['housing_property']=='RENTED'){ ?> checked="checked" <?php }?> /><b>SELF OCCUPIED</b><input type="radio" name="rdb_housing_property" id="rdb_housing_property" value="SELF OCCUPIED" <?php if($row['housing_property']=='SELF OCCUPIED'){ ?> checked="checked" <?php }?> /></td></tr>

<tr><td><b>AMOUNT</b></td><td colspan="5"><input type="text" name="txt_housing_property_amount" id="txt_housing_property_amount" size="20" value="<?php echo $row['housing_property_amount'] ?>" /></td></tr>

<tr><td><b>INTEREST ON HOUSING LOAN AMOUNT</b></td><td colspan="5"><input type="text" name="txt_interest_on_housing_loan_amount" id="txt_interest_on_housing_loan_amount" size="20" value="<?php echo $row['interest_on_housing_loan_amount'] ?>"  /></td></tr>

<tr><td><b>MUNICIPAL TAX PAID AMOUNT</b></td><td colspan="5"><input type="text" name="txt_municipal_tax_paid_amount" id="txt_municipal_tax_paid_amount" size="20" value="<?php echo $row['municipal_tax_paid_amount'] ?>" /></td></tr>

<tr><td><b>OTHER EXPENSES AMOUNT</b></td><td colspan="5"><input type="text" name="txt_other_expeness_amount" id="txt_other_expeness_amount" size="20" value="<?php echo $row['other_expeness_amount'] ?>" /></td></tr>

<!---------------------------------------------------------------------------------------------------------------------->

<tr><td colspan="6"><center><b>OTHER</b></center></td></tr>

<tr><td><b>GET FORM NO 16 IN CASE OF SALARIED PERSONS</b></td><td colspan="5"><input type="text" name="txt_form_no_16" id="txt_form_no_16" size="40"  value="<?php echo $row['form_no_16'] ?>" /></td></tr>

<tr><td><b>IF ANY CAPITAL ASSET IS SOLD, GET PURCHASE AND SALE AGREEMENTS AND EXPENSES INCURRED COPIES</b></td><td colspan="5">
<b>RECEIVED</b><input type="radio" name="txt_if_capital_asset_sold_purchase_details" id="txt_if_capital_asset_sold_purchase_details" value="RECEIVED" <?php if($row['if_capital_asset_sold_purchase_details']=='RECEIVED'){ ?> checked="checked" <?php }?> /><b>NOT RECEIVED</b><input type="radio" name="txt_if_capital_asset_sold_purchase_details" id="txt_if_capital_asset_sold_purchase_details" value="NOT RECEIVED" <?php if($row['if_capital_asset_sold_purchase_details']=='NOT RECEIVED'){ ?> checked="checked" <?php }?> /></td>
</td></tr>

<!-----------------------------------New chnages------------------------------------------------------------------------>
<tr><td><b>AGRICULTURAL INCOME</b></td><td colspan="5"><input type="text" name="txt_agricultural_income" id="txt_agricultural_income" size="20" value="<?php echo $row['agricultural_income'] ?>" /></td></tr>

<tr><td><b>EXEMPT INCOME</b></td><td colspan="5"><input type="text" name="txt_exempt_income" id="txt_exempt_income" size="20" value="<?php echo $row['exempt_income'] ?>" /></td></tr>



<tr><td><b>IF NRI ASK IF STAY WAS FOR 182 DAYS OR NOT?</b></td><td colspan="5"><b>Yes</b><input type="radio" name="rdb_if_nri_stay_182_days" id="rdb_if_nri_stay_182_days" value="Yes"  <?php if($row['if_nri_stay_182_days']=='Yes'){ ?> checked="checked" <?php }?> /><b>No</b><input type="radio" name="rdb_if_nri_stay_182_days" id="rdb_if_nri_stay_182_days" value="No"  <?php if($row['if_nri_stay_182_days']=='No'){ ?> checked="checked" <?php }?> /></td></tr>

<tr><td><b>WHETHER PASSPORT OF NRI RECEIVED OR NOT?</b></td><td colspan="5"><b>Yes</b><input type="radio" name="rdb_if_nri_get_passport_copy" id="rdb_if_nri_get_passport_copy" value="Yes"  <?php if($row['if_nri_get_passport_copy']=='Yes'){ ?> checked="checked" <?php }?> /><b>No</b><input type="radio" name="rdb_if_nri_get_passport_copy" id="rdb_if_nri_get_passport_copy" value="No"  <?php if($row['if_nri_get_passport_copy']=='No'){ ?> checked="checked" <?php }?> /></td></tr>
<!------------------------------------------------------------------------------------------------------------------------>


<tr><td colspan="7"><center><b>BILL NO</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" value="<?php echo $row['bill_no'] ?>" /><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" disabled="disabled" value="<?php echo dateconvert($row['bill_date']); ?>" /><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" value="<?php echo $row['amount'] ?>" /></center></tr>


<tr style="display:none"><td><label><b>PREPARED BY</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<?php
$sq51 = mysql_query("select * from emp where emp_no='$row[prepared_by]'");
while($r1 = mysql_fetch_assoc($sq51))
{
  echo "<option value='$r1[emp_no]'>$r1[emp_name]</option>";
}
$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row11 = mysql_fetch_array($result1)) 
{
if($row11['emp_no'] != $row['prepared_by'])
{
echo "<option value='$row11[emp_no]'>$row11[emp_name]</option>";
}
}

?>
</select>
</td></tr>


<tr style="display:none"><td><label><b>WORK DONE BY</b></label></td><td colspan="5">
<select name="txt_work_done_by" id="txt_work_done_by">
<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[work_done_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]'>$r[emp_name]</option>";
}
$sq4= "select * from emp";
$result = mysql_query($sq4);
while($row1 = mysql_fetch_array($result)) 
{
if($row1['emp_no'] != $row['work_done_by'])
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}
}

?>
</select>
</td></tr>
<tr style="display:none"><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">

<?php
$sq5 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]'>$r[emp_name]</option>";
}

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row333 = mysql_fetch_array($result)) 
{
echo "<option value='$row333[emp_no]'>$row333[emp_name]</option>";
}

?>

</select>
</td></tr>

</table>
<!--<tr><td colspan="6"><center><input type="button" name="btn_update_income_tax_return" id="btn_update_income_tax_return" value="Update" /><input type="reset" name="btn_reset" value="Cancel" /><input type="submit" name="btn_print" id="btn_print" value="Print"  /></center></td></tr> -->


<table width="750">
<tr><td id="bt_save" colspan="7">
<center>

<?php
include("complete_forms.php");
if($row['form_status']!='Complete')
{
?>
<input type="button" name="btn_update_income_tax_return" id="btn_update_income_tax_return" value="Update" onclick="update_income_tax_return()"/><!--<input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /> -->
<?php
complete_forms($itr_table_name,'itr_no',$itr_form_code, 'Update');
}
else
{echo "<b>Form has already completed</b>";}
?>
</center>
</td></tr>
</table>



<table width="750" >
<tr><td id="bt_create_task" style="display:none"><center><input type="button" disabled="disabled" value="Update" />
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" />
<?php
/*include("generic_create_task.php"); 
generic_create_task('partnership_amendment','pa_no','Form',$_POST['cmb_pa_no']);*/
complete_forms($itr_table_name,'itr_no',$itr_form_code, 'Update');
?>
</center>

</td></tr>
<tr><td><center><div id="error"></div></center></td></tr>
<tr><td><center><input type="submit" name="btn_update_partnership_amendment_print" id="btn_update_partnership_amendment_print" value="Print" /></center></td></tr>

<tr><td>
</form>
<?php
include("generic_existing_tasks.php");
generic_existing_tasks($itr_table_name,'itr_no','Form',$itr_form_code,$client_code,$financial_year,'', 'Update');
?>
</td></tr>
<tr><td>
<?php
if(	$row['form_status'] == 'Complete' )
{
//echo '<table width="750"><tr><td>';
include("../../view/generic_approve_authorize.php");
generic_approve_authorize($itr_table_name,'itr_no',$itr_form_code);
//echo '</td></tr></table>';
}
?>
</td></tr>
</table>
<table width="740">
<tr><td>
<?php
include("generic_remarks.php"); 
generic_remarks($itr_table_name,'itr_no',$itr_form_code,'','');
?>
</td></tr>
<tr><td>
<?php 
include("generic_file_upload.php");

//echo "--".$client_code."--".$financial_year."--".$itr_category."--"."update_income_tax_return.php"."--".$_POST."--"."txt_itr_no"."--".$itr_form_code;

generic_file_upload($client_code,$financial_year,$itr_category,'update_income_tax_return.php',$_POST,'txt_itr_no',$itr_form_code, 'Update');
?>
</center></td></tr>

</table>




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
<?php } ?>
<div id="error"></div>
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
