<?php include("../model/Model_forms.php"); ?>
<html>
<body>
<?php
$id = $_GET['id'];
$id1 = $_GET['id1'];
if($id == 'select')
{
?>

<tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary"/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>


<tr><td align="center" colspan="2"><b>Old Address Of Business Place</b></td></tr>
<tr><td rowspan="4"><label><b>Address<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_address_of_business_place1" id="txt_old_address_of_business_place1" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" disabled="disabled"></td></tr>

<tr><td><input type="text" name="txt_old_address_of_business_place2" id="txt_old_address_of_business_place2" size="50" maxlength ="30" disabled="disabled"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place3" id="txt_old_address_of_business_place3" size="50" maxlength ="30" disabled="disabled"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place4" id="txt_old_address_of_business_place4" size="50" maxlength ="30" disabled="disabled"></td></tr>
<tr><td><label><b>City<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_city" id="txt_old_city" size="30" onKeyUp="validatetxtbox(this.id);" maxlength ="50" disabled="disabled"></td></tr>
<tr><td><label><b>State<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_state" id="txt_old_state" size="30" onKeyUp="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled"></td></tr>
<tr><td><label><b>Pincode<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_pincode" id="txt_old_pincode" size="30" onKeyUp="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled"></td></tr>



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
<tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" value="<?php echo $row['company']; ?>" onKeyUp="validatetxtbox(this.id);" disabled="disabled"></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietor"
value="Proprietor" <?php if($row['category']=='Proprietor')  
{ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" value="Partnership" <?php if($row['category']=='Partnership')  
{ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"  <?php if($row['category']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>


<tr><td align="center" colspan="2"><b>Old Address Of Business Place</b></td></tr>
<tr><td rowspan="4"><label><b>Address<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_address_of_business_place1" id="txt_old_address_of_business_place1" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" disabled="disabled" value="<?php echo $row['address_1']; ?>"></td></tr>

<tr><td><input type="text" name="txt_old_address_of_business_place2" id="txt_old_address_of_business_place2" size="50" maxlength ="30" disabled="disabled" value="<?php echo $row['address_2']; ?>"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place3" id="txt_old_address_of_business_place3" size="50" maxlength ="30" disabled="disabled" value="<?php echo $row['address_3']; ?>"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place4" id="txt_old_address_of_business_place4" size="50" maxlength ="30" disabled="disabled" value="<?php echo $row['address_4']; ?>"></td></tr>
<tr><td><label><b>City<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_city" id="txt_old_city" size="30" onKeyUp="validatetxtbox(this.id);" maxlength ="50" disabled="disabled" value="<?php echo $row['city']; ?>"></td></tr>
<tr><td><label><b>State<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_state" id="txt_old_state" size="30" onKeyUp="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled" value="<?php echo $row['state']; ?>"></td></tr>
<tr><td><label><b>Pincode<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_pincode" id="txt_old_pincode" size="30" onKeyUp="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled" value="<?php echo $row['pin_code']; ?>"></td></tr>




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

<tr><td width="380"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['company']; ?>"></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietor" <?php if($row['category']=='Proprietor')  
{ ?> checked="checked" <?php } ?>/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['category']=='Partnership')  
{ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if($row['category']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>


<tr><td align="center" colspan="2"><b>Old Address Of Business Place</b></td></tr>
<tr><td rowspan="4"><label><b>Address<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_address_of_business_place1" id="txt_old_address_of_business_place1" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" disabled="disabled" value="<?php echo $row['res_address_1']; ?>"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place2" id="txt_old_address_of_business_place2" size="50" maxlength ="30" disabled="disabled" value="<?php echo $row['res_address_2']; ?>"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place3" id="txt_old_address_of_business_place3" size="50" maxlength ="30" disabled="disabled" value="<?php echo $row['res_address_3']; ?>"></td></tr>
<tr><td><input type="text" name="txt_old_address_of_business_place4" id="txt_old_address_of_business_place4" size="50" maxlength ="30" disabled="disabled" value="<?php echo $row['res_address_4']; ?>"></td></tr>
<tr><td><label><b>City<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_city" id="txt_old_city" size="30" onKeyUp="validatetxtbox(this.id);" maxlength ="50" disabled="disabled" value="<?php echo $row['res_city']; ?>"></td></tr>
<tr><td><label><b>State<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_state" id="txt_old_state" size="30" onKeyUp="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled" value="<?php echo $row['res_state']; ?>"></td></tr>
<tr><td><label><b>Pincode<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_old_pincode" id="txt_old_pincode" size="30" onKeyUp="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled" value="<?php echo $row['res_pin_code']; ?>"></td></tr>


<?php
  }
}
}
}
?>
</body>
</html>