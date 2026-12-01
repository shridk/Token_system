<?php include("../model/Model_forms.php"); ?>
<html>
<body>
<?php
$id = $_GET['id'];
$id1 = $_GET['id1'];
if($id == 'select')
{
?>

<tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onKeyUp="validatetxtbox(this.id);" disabled="disabled"  maxlength ="50"><input type="text" name="txt_client_code" id="txt_client_code"  style="display:none"/></td></tr>

<tr><td width="380"><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20"  /> e.g 2013-2014</td></tr>


<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary"/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" disabled="disabled" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>


<tr><td rowspan="4"><b>Address Business Place</b></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" disabled="disabled" /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" disabled="disabled" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" disabled="disabled" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" disabled="disabled" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" disabled="disabled" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" disabled="disabled" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" disabled="disabled" /></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" /></td></tr>
</tbody></table>
<table align="center" border="1" width="800">



<?php
}
else
{
if($id1 == 'Permanent')

{
$sq = mysql_query("select * from client_info where token_no='$id'");
while($r = mysql_fetch_assoc($sq))
{
  $sq1 = mysql_query("select * from customer_master where cust_name='$r[client_name]'");
  while($row = mysql_fetch_assoc($sq1))
  {
  ?>
 <tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" value="<?php echo $row['company']; ?>" onKeyUp="validatetxtbox(this.id);" disabled="disabled" maxlength ="50"><input type="text" name="txt_client_code" id="txt_client_code" value="<?php echo $row['cust_code']; ?>"  style="display:none"/></td></tr>

<tr><td width="380"><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20"  value="<?php echo $r['year']; ?>"/> e.g 2013-2014</td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietor" <?php if($row['category']=='Proprietor')  
{ ?> checked="checked" <?php } ?>/><b>Proprietor</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['category']=='Partnership')  
{ ?> checked="checked" <?php } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if($row['category']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/><b>Private Limited</b></td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50"/></td></tr>


<tr><td rowspan="4"><b>Address Business Place</b></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" disabled="disabled" value="<?php echo $row['address_1']; ?>"/></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" disabled="disabled" value="<?php echo $row['address_2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" disabled="disabled" value="<?php echo $row['address_3']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" disabled="disabled" value="<?php echo $row['address_4']; ?>"/></td></tr>


<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" disabled="disabled" value="<?php echo $row['city']; ?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" disabled="disabled" value="<?php echo $row['state']; ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" disabled="disabled" value="<?php echo $row['pin_code']; ?>"/></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" value="<?php echo $row['pan_no']; ?>" /></td></tr>
</tbody></table>
<table align="center" border="1" width="800">
<?php
  }
}
}

else
{

$sq = mysql_query("select * from client_info where token_no='$id'");
while($r = mysql_fetch_assoc($sq))
{
  $sq1 = mysql_query("select * from customer_master where cust_name='$r[client_name]'");
  while($row = mysql_fetch_assoc($sq1))
  {
  ?>
  <tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onKeyUp="validatetxtbox(this.id);" disabled="disabled" maxlength ="50" value="<?php echo $row['company']; ?>"></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietor" <?php if($row['category']=='Proprietor')  
{ ?> checked="checked" <?php } ?>/><b>Proprietor</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['category']=='Partnership')  
{ ?> checked="checked" <?php } ?>/><b>Partnership</b><input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" onClick="display_wheter_for()" <?php if($row['category']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/><b>Private Limited</b></td></tr>


<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" disabled="disabled" onKeyUp="validatetxtbox(this.id);"  maxlength ="50"/></td></tr>


<tr><td rowspan="4"><b>Address Business Place</b></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" disabled="disabled" value="<?php echo $row['res_address_1']; ?>"/></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" disabled="disabled" value="<?php echo $row['res_address_2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" disabled="disabled" value="<?php echo $row['res_address_3']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" disabled="disabled" value="<?php echo $row['res_address_4']; ?>"/></td></tr>


<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" disabled="disabled" value="<?php echo $row['res_city']; ?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" disabled="disabled" value="<?php echo $row['res_state']; ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" disabled="disabled" value="<?php echo $row['res_pin_code']; ?>"/></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" value="<?php echo $row['pan_no']; ?>" /></td></tr>

</tbody></table>
<table align="center" border="1" width="800">
<?php
  }
}
}
}
?>
</body>
</html>