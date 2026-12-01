

<?php include("../model/Model_forms.php"); ?>
<form name="frm_update_private_cmpy_various_form_used" action="../reports/update_private_cmpy_various_form_used.php" target="_blank" method="post" id="frm_update_private_cmpy_various_form_used">

<input type="text" id="cmb_fcroc_no_for_print" name="cmb_fcroc_no_for_print" value="<?php echo $_POST['cmb_fcroc_no']; ?>" style="display:none" />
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
	

$sql = mysql_query("select * from private_cmpy_various_form_used where fcroc_no='$_POST[txt_fcroc_no_for_print]' and roc_category='$_POST[txt_roc_category]'");
while($row = mysql_fetch_assoc($sql))
{
$code = $row['fcroc_no'];
$client_code = $row['cust_code'];
$financial_year  = $row['year'];
?>
<?php
/*$sql = mysql_query("select * from private_cmpy_various_form_used where fcroc_no='$_POST[cmb_fcroc_no]'");
while($row = mysql_fetch_assoc($sql))
{*/
?>

<table align="center" border="1" width="750">
<tr><td colspan="2"><center><h2><center>PRIVATE LIMITED COMPANY VARIOUS FORMS TO BE USED</center></h2></center></td></tr>
<?php

if(isset($_POST['token_no']))
	{
	$roc_category = $_POST['form_name'];
	?>
	
<tr><td colspan="2">
<input type="text" id="txt_roc_category" name="txt_roc_category" value="<?php echo $roc_category; ?>" style="display:none"/>

<h2><center>

<?php


	   echo $roc_category;

?>

</center></h2>

</td></tr>

<?php
	}

?>

<tr><td colspan="2" align="center"><label><b>FCROC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_fcroc_no" id="txt_fcroc_no" disabled="disabled" value="<?php echo $row['fcroc_no']; ?>"size="10"  onkeyup="validatetxtbox(this.id);"  maxlength ="20"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>DATE <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo date('d-m-Y'); ?>"  disabled="disabled"/>
&nbsp;&nbsp;
<b>TOKEN NO.<font color="#FF0000">*</font></b>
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

<tr style="display:none;"><td> <b>PREVIOUS TOKEN AND DATE</b></td><td colspan="6">

<table width="100%"><tr><th>Token Number</th><th>Date</th></tr>
<?php
$sq_form_token = mysql_query("select * from forms_token where form_id='$row[fcroc_no]'");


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

<tr><td><label><b>NAME OF THE COMPANY<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_company" id = "txt_name_of_the_company" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['name_of_the_company']; ?>"></td></tr>

<tr><td width="300"><b>FINANCIAL YEAR</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php echo $row['year'];?>" disabled="disabled"/></td></tr>

<tr><td><b>PAN NUMBER</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php echo $row['pan_number'];?>" disabled="disabled"/></td></tr>

<tr><td rowspan="4"><label><b>ADDRESS <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_change_address_form18_1" id="txt_change_address_form18_1" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['change_address_form18_1']; ?>"></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_2" id = "txt_change_address_form18_2" size = "50" value="<?php echo $row['change_address_form18_2']; ?>"/></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_3" id = "txt_change_address_form18_3" size = "50" value="<?php echo $row['change_address_form18_3']; ?>"/></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_4" id = "txt_change_address_form18_4" size = "50" value="<?php echo $row['change_address_form18_4']; ?>"/></td></tr>

<tr><td><label><b>CITY</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['city']; ?>"></td></tr>

<tr><td><label><b>PIN CODE</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['pin_code']; ?>"></td></tr>

<tr><td><label><b>STATE</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $row['state']; ?>"></td></tr>


<tr><td colspan="2"><center><label><b>WHAT TYPE OF CHANGES IS REQUIRED TO BE MADE</b></label></center></td></tr>
<?php 
///////////////////////////////////////////////////////////////////////DIN 1////////////////////////////////////////////////////////////////////////////
if ($_POST['txt_roc_category']== 'DIN 1')
{

?>
<tr><td colspan="2"><center><label><b>DIN1</b></label><input type="radio" id="rd_din1" name="rd_din1" value="Yes" <?php if($row['rd_din1']=='Yes'){ ?> checked="checked" <?php } ?> onclick="display_table_din1();" /><b>Yes</b><input type="radio" id="rd_din1" name="rd_din1" value="No" <?php if($row['rd_din1']=='No'){ ?> checked="checked" <?php } ?> onclick="display_table_din1();" /><b>No</b></td></tr><!-- onclick="display_table_din1();"  -->


<table width="750" id="table_din1" align="center" border="1">
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow_din1('dataTable_din1')"/>
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_din1('dataTable_din1')" /></td></tr>
<tr><td width="122"><b><center><font size="-2">SR.NO</font></center></b></td><!--<td width="109"><b><center>DIN</center></b></td><td width="80"><b><center>WHETHER FORM IS APPLICABLE</center></b></td><td width="100"><b><center>WHETHER FURTHER DETAILS ARE APPLICABLE</b></center></td> --><td width=""><b><center><font size="-2">NAME OF DIRECTOR</font></center></b></td></tr>
</table>

<table width="750" id="dataTable_din1" align="center" border="1">
<?php 
$i=1;
$sql_din1 = mysql_query("select * from private_cmpy_various_din1 where fcroc_no='$code' and roc_category='$_POST[txt_roc_category]' order by sir_no_din1");
while($row_din1 = mysql_fetch_assoc($sql_din1))
{

?>

<tr>
<TD width="5"><INPUT type="checkbox" name="chk[]" /></TD>
<td width="5"><input type="text" name="txt_sir_no_din1" id="txt_sir_no_din1" size="1" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td>
<td width="100"><input type="text" name="txt_name_of_directors_din1" id="txt_name_of_directors_din1" size="50" value="<?php echo $row_din1['name_of_directors_din1']; ?>" disabled="disabled"/></td>
</tr>
<?php
$i = $i + 1;
 } ?>
</table>


<?php 
} 
//////////////////////////////////////////////////////////////////////////////DIN 4////////////////////////////////////////////////////////////////////
elseif($_POST['txt_roc_category']== 'DIN 4')
{
?>
<table width="750" align="center" border="1">
<tr><td colspan="2"><center><label><b>DIN4</b></label><input type="radio" id="rd_din4" name="rd_din4" value="Yes" <?php if($row['rd_din4']=='Yes'){ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" id="rd_din4" name="rd_din4" value="No" <?php if($row['rd_din4']=='No'){ ?> checked="checked" <?php } ?> /><b>No</b></center></td></tr>  <!--onclick="display_table_din4()" -->
</table>

<table width="750" id="table_din4" align="center" border="1">
<tr><td colspan="5">
 <INPUT type="button" value="Add Row" onClick="addRow_din4('dataTable_din4')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_din4('dataTable_din4')" /></td></tr>

<tr><td width="70"><b><font size="-2">SR. NO</font></b></td><td width="98"><b><center><font size="-2">NAME OF DIRECTOR</font></center></b></td><td colspan="3"><b><center><font size="-2">WHAT TYPE OF CHANGES</font></center></b></td></tr>
<tr><td colspan="2"></td><td width="185"><font size="-2"><center>INCOME TAX PAN</center></font></td><td width="187"><font size="-2"><center>PERMANENT RESIDENTIAL ADDRESS</center></font></td><td width=""><font size="-2"><center>PRESENT RESIDENTIAL ADDRESS</center></font></td></tr>
</table>

<?php 
$i=1;
$sql_din4 = mysql_query("select * from private_cmpy_various_din4 where fcroc_no='$code' and roc_category='$_POST[txt_roc_category]' order by sir_no_din4");
while($row_din4 = mysql_fetch_assoc($sql_din4))
{
?>
<table width="750" id="dataTable_din4" align="center" border="1">
<tr><TD><INPUT type="checkbox" name="chk[]" /></TD>
<td><input type="text" name="txt_sir_no_din4" id="txt_sir_no_din4" size="1" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td>

<td><input type="text" name="txt_name_of_directors_din4" id="txt_name_of_directors_din4" size="10" value="<?php echo $row_din4['name_of_directors_din4']; ?>" /></td>

<td><input type="radio" name="rdb_income_tax_pan<?php echo $i; ?>" id="rdb_income_tax_pan<?php echo $i; ?>" value="Yes" <?php if($row_din4['rdb_income_tax_pan']=='Yes'){ ?> checked="checked" <?php } ?> /><font size="-2">Yes</font></td>
<td><input type="radio" name="rdb_income_tax_pan<?php echo $i; ?>" id="rdb_income_tax_pan<?php echo $i; ?>" value="No" <?php if($row_din4['rdb_income_tax_pan']=='No'){ ?> checked="checked" <?php } ?> /><font size="-2">No</font></center></td>
<td><input type="text" name="txt_income_tax_pan" id="txt_income_tax_pan"  size="10" value="<?php echo $row_din4['income_tax_pan_text']; ?>" /></td>

<td><input type="radio" name="rdb_permanent_residential_address<?php echo $i; ?>" id="rdb_permanent_residential_address<?php echo $i; ?>" value="Yes" <?php if($row_din4['rdb_permanent_residential_address']=='Yes'){ ?> checked="checked" <?php } ?> /><font size="-2">Yes</font></td>

<td><input type="radio" name="rdb_permanent_residential_address<?php echo $i; ?>" id="rdb_permanent_residential_address<?php echo $i; ?>" value="No" <?php if($row_din4['rdb_permanent_residential_address']=='No'){ ?> checked="checked" <?php } ?> /><font size="-2">No</font></center></td>
<td><input type="text" name="txt_permanent_residential_address" id="txt_permanent_residential_address" size="10" value="<?php echo $row_din4['permanent_residential_address_text']; ?>"  /></td>


<td><input type="radio" name="rdb_present_residential_address<?php echo $i; ?>" id="rdb_present_residential_address<?php echo $i; ?>"  value="Yes" <?php if($row_din4['rdb_present_residential_address']=='Yes'){ ?> checked="checked" <?php } ?>/><font size="-2">Yes</font></td>
<td><input type="radio" name="rdb_present_residential_address<?php echo $i; ?>" id="rdb_present_residential_address<?php echo $i; ?>" value="No" <?php if($row_din4['rdb_present_residential_address']=='No'){ ?> checked="checked" <?php } ?> /><font size="-2">No</font></center></td>
<td><input type="text" name="txt_present_residential_address" id="txt_present_residential_address" size="10"  value="<?php echo $row_din4['present_residential_address_text']; ?>" />

</td></tr>
</table>
<?php
$i = $i + 1;
} 

?>
</table>
<?php
//////////////////////////////////////////////////////////FORM 1A ////////////////////////////////////////////////////////////////////////////////
}
elseif($_POST['txt_roc_category']== 'FORM 1A')
{
?>
<table width="750" align="center" border="1">
<tr><td><center><label><b>CHANGING THE NAME OF AN EXISTING COMPANY (FORM 1A) </b></label><input type="radio" id="rd_change_name_of_existing_company" name="rd_change_name_of_existing_company" value="Yes" onclick="display_table_change_name_of_existing_company()" <?php if($row['rd_change_name_of_existing_company']=='Yes'){ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" id="rd_change_name_of_existing_company" name="rd_change_name_of_existing_company"  value="No"  <?php if($row['rd_change_name_of_existing_company']=='No'){ ?> checked="checked" <?php } ?> onclick="display_table_change_name_of_existing_company()"/><b>No</b></center></td></tr>

<!--<tr><td colspan="5"><b><center></b></center></td></tr>
--></table>

<table width="750" id="table_change_name_of_existing_company" align="center" border="1">
<tr><td colspan="3">
 <INPUT type="button" value="Add Row" onClick="addRow_change_name_of_existing_company('dataTable_change_name_of_existing_company')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_change_name_of_existing_company('dataTable_change_name_of_existing_company')" /></td></tr>
<tr><td width="108"><b><center><font size="-2">SR.NO</font></center></b></td><td width="313"><b><center><font size="-2">PROPOSED NAME OF THE COMPANY</font></center></b></td>
<td><b><center><font size="-2">STATE THE SIGNIFICANCE</font></b></center></td></tr>
</table>

<table width="750" id="dataTable_change_name_of_existing_company" align="center" border="1">


<?php 
$i=1;
$sql_change_name_of_existing_company = mysql_query("select * from private_cmpy_various_change_name_company  where fcroc_no='$code' and roc_category='$_POST[txt_roc_category]' order by sir_no_change_name_of_existing_company");
while($row_change_name_of_existing_company = mysql_fetch_assoc($sql_change_name_of_existing_company))
{

?>

<tr><TD width="15"><INPUT type="checkbox" name="chk[]" /></TD>

<td width="5"><input type="text" name="txt_sir_no_change_name_of_existing_company" id="txt_sir_no_change_name_of_existing_company" size="6" onkeyup="checkforduplicate()" disabled="disabled" value="<?php echo $i; ?>" /></td>

<td width="150"><input type="text" name="txt_proposed_name_of_the_company" id="txt_proposed_name_of_the_company" disabled="disabled" size="40" value="<?php echo $row_change_name_of_existing_company['proposed_name_of_the_company']; ?>"></td>
<td width="150"><input type="text" name="txt_state_the_significance" id="txt_state_the_significance" size="40" disabled="disabled" value="<?php echo $row_change_name_of_existing_company['state_the_significance']; ?>"/></td>
</tr>

<?php
$i = $i + 1;
} ?>
 

</table> 

<table width="750" border="1" align="center">
<tr><td width="426"><b><font size="-2">REASONS FOR CHANGE IN NAME</font></b></td><td><input type="text" name="txt_reasons_for_the_change_the_name" id="txt_reasons_for_the_change_the_name" size="30" value="<?php echo $row['reasons_for_the_change_the_name']; ?>" disabled="disabled"/></td></tr>

<tr><td><b><font size="-2">MAIN OBJECTS OF THE PROPOSED COMPANY<br /> TO BE INCLUDED IN ITS MOA</font></b></td><td><input type="text" name="txt_main_objects_of_the_proposed_company_to_be_included_in_its_moa" id="txt_main_objects_of_the_proposed_company_to_be_included_in_its_moa" disabled="disabled" size="30" value="<?php echo $row['company_to_be_included_in_its_moa']; ?>"/></td></tr>
<?php
}

//////////////////////////////////////////////////////////////Form 1B /////////////////////////////////////////////////////////////
elseif($_POST['txt_roc_category']== 'FORM 1B')
{
?>

<tr><td colspan="2"><center><label><b>FORM 1B </b></label><input type="radio" id="rd_form_1_b" name="rd_form_1_b" value="Yes" <?php if($row['rd_form_1_b']=='Yes'){ ?> checked="checked" <?php } ?> onclick="display_table_form_1_b()"/><b>Yes</b><input type="radio" id="rd_form_1_b" name="rd_form_1_b" value="No" <?php if($row['rd_form_1_b']=='No'){ ?> checked="checked" <?php } ?> onclick="display_table_form_1_b()"/><b>No</b></center></td></tr>

<tr><td><b><font size="-2">RECEIVED NAME APPROVAL LETTER</font></b></td><td><b><font size="-2">Received</font></b><input type="radio" name="rd_recived_name_approval_letter" id="rd_recived_name_approval_letter" disabled="disabled" value="Yes" <?php if($row['rd_recived_name_approval_letter']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">Not Received</font></b><input type="radio" name="rd_recived_name_approval_letter" id="rd_recived_name_approval_letter" disabled="disabled" value="No" <?php if($row['rd_recived_name_approval_letter']=='No'){ ?> checked="checked" <?php } ?> /></td></tr>

<tr><td><b><font size="-2">FORM 23 SRN NUMBER</font></b></td><td><input type="text" name="txt_form_23_srn_number" id="txt_form_23_srn_number" value="<?php echo $row['form_23_srn_number']; ?>" disabled="disabled"/></td></tr>
<?php
}
/////////////////////////////////////////////////Form 18 //////////////////////////////////////////////////////////////////////////
elseif($_POST['txt_roc_category']== 'FORM 18')
{
?>

<tr><td colspan="2"><center><label><b>FORM 18 </b></label><input type="radio" id="rd_form_18" name="rd_form_18" value="Yes" <?php if($row['rd_form_18']=='Yes'){ ?> checked="checked" <?php } ?> onclick="display_table_form_18()"/><b>Yes</b><input type="radio" id="rd_form_18" name="rd_form_18" value="No" <?php if($row['rd_form_18']=='No'){ ?> checked="checked" <?php } ?> onclick="display_table_form_18()"/><b>No</b></center></td></tr>

<tr><td><b><font size="-2">NEW ADDRESS</font></b></td><td>
<textarea name="txt_new_address" id="txt_new_address" rows="3" disabled="disabled" cols="45">
<?php echo $row['new_address']; ?>
</textarea>
</td></tr>

<tr><td colspan="6"><b><font size="-2">REGISTERED OFFICE IS</font></b></td></tr>
<tr><td><font size="-2">OWNED BY COMPANY</font></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_owned_by_company" id="rdb_owned_by_company" value="Yes" <?php if($row['rdb_owned_by_company']=='Yes'){ ?> checked="checked" <?php } ?> disabled="disabled" /><b><font size="-2">No</font></b><input type="radio" name="rdb_owned_by_company" id="rdb_owned_by_company" value="No" disabled="disabled" <?php if($row['rdb_owned_by_company']=='No'){ ?> checked="checked" <?php } ?>/></td></tr>

<tr><td><font size="-2">OWNED BY DIRECTOR (NOT TAKEN ON LEASE BY COMPANY)</font></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_owned_by_director" id="rdb_owned_by_director" value="Yes" disabled="disabled" <?php if($row['rdb_owned_by_director']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rdb_owned_by_director" id="rdb_owned_by_director" disabled="disabled" value="No" <?php if($row['rdb_owned_by_director']=='No'){ ?> checked="checked" <?php } ?>/></td></tr>

<tr><td><font size="-2">TAKEN ON LEASE BY COMPANY</font></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_taken_on_lease_by_company" id="rdb_taken_on_lease_by_company" value="Yes" disabled="disabled" <?php if($row['rdb_taken_on_lease_by_company']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rdb_taken_on_lease_by_company" id="rdb_taken_on_lease_by_company" disabled="disabled" value="No" <?php if($row['rdb_taken_on_lease_by_company']=='No'){ ?> checked="checked" <?php } ?>/></td></tr>

<tr><td><font size="-2">OWNED BY ANY OTHER ENTITY/ PERSON (NOT TAKEN ON LEASE BY COMPANY)</font></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_owned_by_any_other_entity" id="rdb_owned_by_any_other_entity" disabled="disabled" value="Yes" <?php if($row['rdb_owned_by_any_other_entity']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rdb_owned_by_any_other_entity" id="rdb_owned_by_any_other_entity" disabled="disabled" value="No" <?php if($row['rdb_owned_by_any_other_entity']=='No'){ ?> checked="checked" <?php } ?>/></td></tr>
</table>
<?php
}
///////////////////////////////////////////////////////////////////Form 32///////////////////////////////////////////
elseif($_POST['txt_roc_category']== 'FORM 32')
{
?>

<table width="750" border="1" align="center">
<tr><td colspan="4"><center><b>DIRECTOR APPOINTMENT</b>&nbsp;&nbsp;&nbsp;&nbsp;
<b>Yes</b><input type="radio" name="rdb_director_appointment" id="rdb_director_appointment" value="Yes" onclick="display_director_appointment()" <?php if($row['rdb_director_appointment']=='Yes'){ ?> checked="checked" <?php } ?> /><b>No</b><input type="radio" name="rdb_director_appointment" id="rdb_director_appointment" value="No"  <?php if($row['rdb_director_appointment']=='No'){ ?> checked="checked" <?php } ?> onclick="display_director_appointment()"/></center>
</tr>

<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow_director_appointment('dataTable_director_appointment')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_director_appointment('dataTable_director_appointment')" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
<tr><td width="108"><b><center><font size="-2">SR.NO</font></center></b></td><td width="313"><b><center><font size="-2">NAME OF DIRECTOR</font></b></center></td><td width=""><b><center><font size="-2">DIN NUMBER</font></b></center></td></tr>

</table>

<table width="750" id="dataTable_director_appointment" border="1" align="center">

<?php 
$i=1;
$sql_dir_appointment = mysql_query("select * from private_cmpy_various_dir_appointment where fcroc_no='$code' and roc_category='$_POST[txt_roc_category]' order by sir_no_director_appointment");
while($row_dir_appointment = mysql_fetch_assoc($sql_dir_appointment))
{

?>


<tr><TD width="15"><INPUT type="checkbox" name="chk[]" /></TD><td width="5"><input type="text" name="txt_sir_no_director_appointment" id="txt_sir_no_director_appointment" size="6" onkeyup="checkforduplicate()" value="<?php echo $i ; ?>" disabled="disabled" /></td>
<td width="150"><input type="text" name="txt_name_of_director_appointment" id="txt_name_of_director_appointment" size="40" disabled="disabled" value="<?php echo $row_dir_appointment['name_of_director_appointment']?>" /></td>
<td width="150"><input type="text" name="txt_din_number_appointment" id="txt_din_number_appointment" size="40" disabled="disabled" value="<?php echo $row_dir_appointment['din_number_appointment']?>" /></td>

</tr>
<?php
$i = $i + 1;
} ?>

</table> 


<table width="750" border="1" align="center">

<tr><td colspan="4"><center><b>DIRECTOR CESSATION</b>&nbsp;&nbsp;&nbsp;&nbsp;
<b>Yes</b><input type="radio" name="rdb_director_cessation" id="rdb_director_cessation" value="Yes" onclick="display_director_cessation()" <?php if($row['rdb_director_cessation']=='Yes'){ ?> checked="checked" <?php } ?>/><b>No</b><input type="radio" name="rdb_director_cessation" id="rdb_director_cessation" value="No" <?php if($row['rdb_director_cessation']=='No'){ ?> checked="checked" <?php } ?> onclick="display_director_cessation()"/></center>
</tr>

<tr><td colspan="3">
 <INPUT type="button" value="Add Row" onClick="addRow_director_cessation('dataTable_director_cessation')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_director_cessation('dataTable_director_cessation')" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b></b></td></tr>
<tr><td width="108"><b><center><font size="-2">SR.NO</font></center></b></td><td width="313"><b><center><font size="-2">NAME OF DIRECTOR</font></b></center></td><td width=""><b><center><font size="-2">DIN NUMBER</font></b></center></td></tr>

</table>

<table width="750" id="dataTable_director_cessation" border="1" align="center">

<?php 
$i=1;
$sql_dir_cessation = mysql_query("select * from private_cmpy_various_dir_cessation where fcroc_no='$code' and roc_category='$_POST[txt_roc_category]' order by sir_no_cessation");
while($row_dir_cessation = mysql_fetch_assoc($sql_dir_cessation))
{

?>

<tr><TD width="15"><INPUT type="checkbox" name="chk[]" /></TD>
<td width="5"><input type="text" name="txt_sir_no_cessation" id="txt_sir_no_cessation" size="6" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td>
<td width="120"><input type="text" name="txt_director_cessation" id="txt_director_cessation" size="40" disabled="disabled" value="<?php echo $row_dir_cessation['director_cessation']; ?>"></td>
<td width="150"><input type="text" name="txt_din_number_cessation" id="txt_din_number_cessation" size="40" disabled="disabled" value="<?php echo $row_dir_cessation['din_number_cessation']; ?>"/></td>
</tr>

<?php 

$i= $i+1;
}

?>
</table> 

<table width="750" border="1" align="center">
<?php 
}

//////////////////////////////////////////////////////Form 23 /////////////////////////////////////////////////////////////////////////////////
if($_POST['txt_roc_category']== 'FORM 23')
{
?>
<tr><td colspan="4"><center><b>FORM 23</b>&nbsp;&nbsp;&nbsp;&nbsp;
<b>Yes</b><input type="radio" name="rd_form_23" id="rd_form_23" onclick="display_form_23()" value="Yes" <?php if($row['rd_form_23']=='Yes'){ ?> checked="checked" <?php } ?>/><b>No</b><input type="radio" name="rd_form_23" id="rd_form_23" onclick="display_form_23()" value="No" <?php if($row['rd_form_23']=='No'){ ?> checked="checked" <?php } ?> /></center>
</tr>

<tr><td colspan="2"><b><font size="-2">WHAT TYPE OF USE</font></b></td></tr>
<tr><td width="423"><b><font size="-2">ALTERATION IN OBJECT CLAUSE</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_alterration_in_object_clause" id="rdb_alterration_in_object_clause" value="Yes" <?php if($row['rdb_alterration_in_object_clause']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rdb_alterration_in_object_clause" id="rdb_alterration_in_object_clause" value="No" <?php if($row['rdb_alterration_in_object_clause']=='No'){ ?> checked="checked" <?php } ?>/></td></tr>

<tr><td><b><font size="-2">CHANGE OF NAME</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_change_of_name" id="rdb_change_of_name" value="Yes" <?php if($row['rdb_change_of_name']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rdb_change_of_name" id="rdb_change_of_name" value="No" <?php if($row['rdb_change_of_name']=='No'){ ?> checked="checked" <?php } ?>/></td></tr>

<tr><td><b><font size="-2">INCREASE IN AUTHORISED CAPITAL OR NUMBER OF MEMBERS</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_increase_in_authorised_capital_or_no_of_members" id="rdb_increase_in_authorised_capital_or_no_of_members" value="Yes" <?php if($row['rdb_increase_in_authorised_capital_or_no_of_members']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rdb_increase_in_authorised_capital_or_no_of_members" id="rdb_increase_in_authorised_capital_or_no_of_members" value="No" <?php if($row['rdb_increase_in_authorised_capital_or_no_of_members']=='No'){ ?> checked="checked" <?php } ?>/></td></tr>

<tr><td><b><font size="-2">OTHER</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_other" id="rdb_other" value="Yes" <?php if($row['rdb_other']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rdb_other" id="rdb_other" value="No" <?php if($row['rdb_other']=='No'){ ?> checked="checked" <?php } ?>/><input type="text" name="txt_other_form23" id="txt_other_form23" value="<?php echo $row['other_form_23_text']; ?>"/></td></tr>


</table>
<?php
}
/////////////////////////////////////////////////////////////////////////////Form 2 ///////////////////////////////////////////////////////

elseif($_POST['txt_roc_category']== 'FORM 2')
{
?>
<table width="750" border="1" align="center">
<tr><td colspan="4"><center><b>FORM 2 (RETURN OF ALLOTMENT)</b>&nbsp;&nbsp;&nbsp;&nbsp;
<input type="radio" name="rd_form_2_return_allotment" id="rd_form_2_return_allotment" value="Yes" onclick="display_form_2_return_allotment()" <?php if($row['rd_form_2_return_allotment']=='Yes'){ ?> checked="checked" <?php } ?>/><b>Yes</b><input type="radio" name="rd_form_2_return_allotment" id="rd_form_2_return_allotment" value="No" <?php if($row['rd_form_2_return_allotment']=='No'){ ?> checked="checked" <?php } ?> onclick="display_form_2_return_allotment()"/><b>No</b></center>
</tr>


<tr><td colspan="4">
 <INPUT type="button" value="Add Row" onClick="addRow_form2_return_allotment('dataTable_form2_return_allotment')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_form2_return_allotment('dataTable_form2_return_allotment')" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
<tr><td width="98"><b><center><font size="-2">SR.NO</font></center></b></td><td width="159"><b><center><font size="-2">NAME DIRECTOR</font></b></center></td><td width="190"><b><center><font size="-2">NUMBER OF SHARES ALLOTTED</font></center></b></td><td width=""><b><center><font size="-2">NOMINAL AMOUNT PER SHARE</font></center></b></td></tr>

</table>

<table width="750" id="dataTable_form2_return_allotment" border="1" align="center">

<?php 
$i=1;
$sql_dir_form2_re_allot = mysql_query("select * from private_cmpy_various_dir_form2_re_allot where fcroc_no='$code' and roc_category='$_POST[txt_roc_category]' order by sir_no_form2_return_allotment");
while($row_dir_form2_re_allot = mysql_fetch_assoc($sql_dir_form2_re_allot))
{
?>

<tr><TD width="15"><INPUT type="checkbox" name="chk[]" /></TD>

<td width="5"><input type="text" name="txt_sir_no_form2_return_allotment" id="txt_sir_no_form2_return_allotment" size="6" onkeyup="checkforduplicate()" disabled="disabled" value="<?php echo $i;  ?>" /></td>
<td width="100"><input type="text" name="txt_name_of_director_form2_return_allotment" id="txt_name_of_director_form2_return_allotment" value="<?php echo $row_dir_form2_re_allot['name_of_director_form2_return_allotment']; ?>" disabled="disabled"/></td>
<td width="120"><input type="text" name="txt_number_of_shares_allotted" id="txt_number_of_shares_allotted" size="25" value="<?php echo $row_dir_form2_re_allot['number_of_shares_allotted']; ?>" disabled="disabled"></td>
<td width="150"><input type="text" name="txt_nominal_amount_per_share" id="txt_nominal_amount_per_share" size="40" value="<?php echo $row_dir_form2_re_allot['nominal_amount_per_share']; ?>" disabled="disabled"/></td>
</tr>



<?php 

$i= $i+1;
}

?>



</table> 

<?php
}
//////////////////////////////////////////////Form 5 /////////////////////////////////////////////////////////
elseif($_POST['txt_roc_category']== 'FORM 5')
{
?>

<table width="750" align="center" border="1">

<!--stop here today -->

<tr><td colspan="4"><center><b>AUTHORIZED CAPITAL FORM5</b>&nbsp;&nbsp;&nbsp;&nbsp;
<b>Yes</b><input type="radio" name="rd_authorized_capital_form5" id="rd_authorized_capital_form5" onclick="display_authorized_capital_form5()" value="Yes"  <?php if($row['rd_authorized_capital_form5']=='Yes'){ ?> checked="checked" <?php } ?>/><b>No</b><input type="radio" name="rd_authorized_capital_form5" id="rd_authorized_capital_form5" value="No"  <?php if($row['rd_authorized_capital_form5']=='No'){ ?> checked="checked" <?php } ?> onclick="display_authorized_capital_form5()"/></center>
</tr>

<tr><td width="423"><b><font size="-2">EXISTING AUTHORIZED CAPITAL</font></b></td><td><input type="text" name="txt_existing_authorized_capital" id="txt_existing_authorized_capital" value="<?php echo $row['existing_authorized_capital'];?>" disabled="disabled"/></td></tr>

<tr><td width="350"><b><font size="-2">INCREASE AUTHORISED CAPITAL</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_increase_authorised_capital" id="rdb_increase_authorised_capital" value="Yes"  disabled="disabled" <?php if($row['rdb_increase_authorised_capital']=='Yes'){ ?> checked="checked" <?php } ?> /><b><font size="-2">No</font></b><input type="radio" name="rdb_increase_authorised_capital" id="rdb_increase_authorised_capital" value="No"  disabled="disabled" <?php if($row['rdb_increase_authorised_capital']=='No'){ ?> checked="checked" <?php } ?>/><input type="text" name="txt_increase_authorised_capital" id="txt_increase_authorised_capital" value="<?php echo $row['increase_authorised_capital'];?>" disabled="disabled" /></td></tr>

<tr><td width="350"><b><font size="-2">REDUCE AUTHORISED CAPITAL</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_reduce_authorised_capital" id="rdb_reduce_authorised_capital" value="Yes"  disabled="disabled" <?php if($row['rdb_reduce_authorised_capital']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rdb_reduce_authorised_capital" id="rdb_reduce_authorised_capital" disabled="disabled" value="No"  <?php if($row['rdb_reduce_authorised_capital']=='No'){ ?> checked="checked" <?php } ?>/><input type="text" name="txt_reduce_authorised_capital" id="txt_reduce_authorised_capital" value="<?php echo $row['reduce_authorised_capital'];?>" disabled="disabled"/></td></tr>

<?php
}
/////////////////////////////////////////////////////////Form 8 ///////////////////////////////////////////////////////////
elseif($_POST['txt_roc_category']== 'FORM 8')
{
?>

<tr><td colspan="3"><center><b>FORM 8</b>&nbsp;&nbsp;<b>Yes</b><input type="radio" name="rdb_form8" id="rdb_form8" value="Yes" onclick="display_form8()" <?php if($row['rdb_form8']=='Yes'){ ?> checked="checked" <?php } ?>/><b>No</b><input type="radio" name="rdb_form8" id="rdb_form8" value="No"  <?php if($row['rdb_form8']=='No'){ ?> checked="checked" <?php } ?> onclick="display_form8()"/></center></td></tr>

<tr><td><b><font size="-2">CREATION OF CHARGE</font></b><td><b><font size="-2">Yes</font></b><input type="radio" name="rd_creation_of_charge" id="rd_creation_of_charge" value="Yes" disabled="disabled"  <?php if($row['rd_creation_of_charge']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rd_creation_of_charge" id="rd_creation_of_charge" value="No"  disabled="disabled" <?php if($row['rd_creation_of_charge']=='No'){ ?> checked="checked" <?php } ?>/></center></td></tr>

<tr><td width="350"><b><font size="-2">MODIFICATION OF CHARGE</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_modification_charge" id="rdb_modification_charge" value="Yes" disabled="disabled" <?php if($row['rdb_modification_charge']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rdb_modification_charge" id="rdb_modification_charge" value="No"  <?php if($row['rdb_modification_charge']=='No'){ ?> checked="checked" <?php } ?>/></td>

<tr><td width="350"><b><font size="-2">TYPE OF CHARGE A CHARGE ON</font></b></td><td><select name="txt_type_of_charge_on" id="txt_type_of_charge_on" disabled="disabled">

<?php	
echo "<option value = '$row[type_of_charge_on]' selected = 'selected'>$row[type_of_charge_on]</option>";
?>

<option value="">Select</option><option>UNCALLED SHARE CAPITAL</option><option>IMMOVABLE PROPERTY</option><option>ANY INTEREST IN IMMOVABLE PROPERTY</option><option>BOOK DEBTS</option><option>MOVABLE PROPERTY (NOT BEING PLEDGE)</option><option>FLOATING CHARGE</option><option>CALLS MADE BUT NOT PAID</option><option>SHIP</option><option>GOODWILL</option><option>PATENT, LICENSE UNDER A PATENT</option><option>TRADEMARK</option><option>COPYRIGHT OR LICENSE UNDER A COPYRIGHT</option><option>OTHERS</option></select></td></tr>


<tr><td width="350"><b><font size="-2">PARTICULARS OF THE CHARGE HOLDER (BANK NAME)</font></b></td><td><input type="text" name="txt_particulars_of_the_charge_holder" id="txt_particulars_of_the_charge_holder" size="30" disabled="disabled" value="<?php echo $row['particulars_of_the_charge_holder'];?>"/></td></tr>

<tr><td width="350"><b><font size="-2">AMOUNT SECURED BY THE CHARGE</font></b></td><td><input type="text" name="txt_amount_secured_by_the_charge" id="txt_amount_secured_by_the_charge" size="30" value="<?php echo $row['amount_secured_by_the_charge'];?>"  disabled="disabled"/></td></tr>

<tr><td width="350"><b><font size="-2">RATE OF INTEREST</font></b></td><td><input type="text" name="txt_rate_of_interest" id="txt_rate_of_interest" size="30" value="<?php echo $row['rate_of_interest'];?>"  disabled="disabled"/></td></tr>

<tr><td width="350"><b><font size="-2">TERMS OF REPAYMENT</font></b></td><td><input type="text" name="txt_terms_of_payment" id="txt_terms_of_payment" size="30" value="<?php echo $row['terms_of_payment'];?>" disabled="disabled"/></td></tr>
<?php
}
/////////////////////////////////////////////Form 17 ///////////////////////////////////////////////////////////////
elseif($_POST['txt_roc_category']== 'FROM 17')
{
?>

<tr><td colspan="2"><center><b>FROM 17 (PARTICULARS FOR SATISFACTION OF CHARGES)</b>&nbsp;&nbsp;<b>Yes</b><input type="radio" name="rdb_form_17_for_satisfaction" id="rdb_form_17_for_satisfaction" value="Yes" onclick="display_form_17_for_satisfaction()"  <?php if($row['rdb_form_17_for_satisfaction']=='Yes'){ ?> checked="checked" <?php } ?>/><b>No</b><input type="radio" name="rdb_form_17_for_satisfaction" id="rdb_form_17_for_satisfaction" value="No"  <?php if($row['rdb_form_17_for_satisfaction']=='No'){ ?> checked="checked" <?php } ?> onclick="display_form_17_for_satisfaction()"/></center></td></tr>

<tr><td width="350"><b><font size="-2">CHARGE CREATION IDENTIFICATION (ID) NUMBER</font></b></td><td><input type="text" name="txt_charge_creation_identification_no" id="txt_charge_creation_identification_no" size="30" value="<?php echo $row['charge_creation_identification_no'];?>" disabled="disabled"/></td></tr>

<tr><td width="350"><b><font size="-2">DATE OF SATISFACTION OF CHARGE IN FULL</font></b></td><td><input type="text" name="txt_date_of_satisfaction_charge_in_full" id="txt_date_of_satisfaction_charge_in_full" size="15" disabled="disabled" value="<?php echo dateconvert($row['date_of_satisfaction_charge_in_full']);?>"/><button id="f_btn_satisfaction" disabled="disabled">...</button></td></tr>

<tr><td width="350"><b><font size="-2">FINAL AMOUNT SECURED</font></b></td><td><input type="text" name="txt_final_amount_secured" id="txt_final_amount_secured" size="30" value="<?php echo $row['final_amount_secured'];?>" disabled="disabled"/></td></tr>
<?php
}
////////////////////////////////////////////////////Form 23B////////////////////////////////////////////////////
elseif($_POST['txt_roc_category']== 'FORM 23B')
{
?>

<tr><td colspan="2"><center><b>APPOINTMENT OF AUDITORS FORM 23B</b>&nbsp;&nbsp;<b>Yes</b><input type="radio" name="rdb_appointment_of_auditors_form_23_b" id="rdb_appointment_of_auditors_form_23_b" value="Yes" onclick="display_appointment_of_auditors_form_23_b()" <?php if($row['rdb_appointment_of_auditors_form_23_b']=='Yes'){ ?> checked="checked" <?php } ?>/><b>No</b><input type="radio" name="rdb_appointment_of_auditors_form_23_b" id="rdb_appointment_of_auditors_form_23_b" onclick="display_appointment_of_auditors_form_23_b()" value="No" <?php if($row['rdb_appointment_of_auditors_form_23_b']=='No'){ ?> checked="checked" <?php } ?> /></center></td></tr>


<tr><td width="350"><b><font size="-2">APPOINTMENT LETTER RECEIVED</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_appointment_letter_recived" id="rdb_appointment_letter_recived" value="Yes"  disabled="disabled" <?php if($row['rdb_appointment_letter_recived']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rdb_appointment_letter_recived" id="rdb_appointment_letter_recived"  disabled="disabled" value="No"  <?php if($row['rdb_appointment_letter_recived']=='No'){ ?> checked="checked" <?php } ?>/></td></tr>

<tr><td width="350"><b><font size="-2">AUDITOR NAME</font></b></td><td><input type="text" name="txt_auditor_name" id="txt_auditor_name" disabled="disabled" size="30" value="<?php echo $row['auditor_name'];?>"/></td></tr>
<?php
}
else if($_POST['txt_roc_category']== 'COMPANY CLOSER')
{
?>

<tr><td colspan="2"><center><b>COMPANY CLOSER</b>&nbsp;&nbsp;<b>Yes</b><input type="radio" name="rdb_company_closer" id="rdb_company_closer" value="Yes"  onclick="display_company_closer()" <?php if($row['rdb_company_closer']=='Yes'){ ?> checked="checked" <?php } ?>/><b>No</b><input type="radio" name="rdb_company_closer" id="rdb_company_closer" value="No" onclick="display_company_closer()" <?php if($row['rdb_company_closer']=='No'){ ?> checked="checked" <?php } ?>/></center></td></tr>

<tr><td width="350"><b><font size="-2">TWO YEAR NIL BALANCE SHEET RECEIVED</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_two_year_balance_sheet_recived" id="rdb_two_year_balance_sheet_recived" value="Yes"  disabled="disabled" <?php if($row['rdb_two_year_balance_sheet_recived']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rdb_two_year_balance_sheet_recived" id="rdb_two_year_balance_sheet_recived" value="No" <?php if($row['rdb_two_year_balance_sheet_recived']=='No'){ ?> checked="checked" <?php } ?>  disabled="disabled"/></td></tr>

<tr><td width="350"><b><font size="-2">RECEIVED ANNEXURE-A, ANNEXURE-B AND ANNEXURE-C BY CLIENT AFTER SIGNATURE AND NOTARY</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_recived_annexure_a_b_c" id="rdb_recived_annexure_a_b_c" value="Yes"  disabled="disabled" <?php if($row['rdb_recived_annexure_a_b_c']=='Yes'){ ?> checked="checked" <?php } ?>/><b><font size="-2">No</font></b><input type="radio" name="rdb_recived_annexure_a_b_c" id="rdb_recived_annexure_a_b_c" value="No"  disabled="disabled" <?php if($row['rdb_recived_annexure_a_b_c']=='No'){ ?> checked="checked" <?php } ?>/></td></tr>

<tr><td><label><b><font size="-2">Estimated Charges</font></b><br /><font size="-2">(Including Out Of Pocket Expense And Govt. Fees)</font></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" disabled="disabled" size="20" value="<?php echo $row['estimated_charges'];?>"></td></tr>
<?php 
}
}
?>

