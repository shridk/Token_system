<?php include("../model/Model_forms.php"); ?>
<html>
<body>
<?php
$id = $_GET['id'];
$id1 = $_GET['id1'];
if($id == 'select')
{
?>
<tr>
<td width="400"><label><b>Name<font color="#FF0000">*</font> </b></label></td><td><input type="text" name="txt_name" id="txt_name" size="50" onKeyUp="validatetxtbox(this.id);" disabled="disabled"  maxlength ="50"></td></tr> 
<tr><td><label><b>Name of Partner/Director/Proprietor</b></label></td><td><input type="text" name="txt_name_of_partner_director_proprietor" id="txt_name_of_partner_director_proprietor" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" disabled="disabled" ></td></tr>

<tr><td rowspan="4"><b>Address</b></td><td><input type="text" name="txt_address1" id="txt_address1" disabled="disabled" /></td>
<tr><td><input type="text" name="txt_address2" id="txt_address2" disabled="disabled" /></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3" disabled="disabled" /></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" disabled="disabled" /></td></tr>

<tr><td><b>city</b></td><td><input type="text" name="txt_city" id="txt_city" disabled="disabled" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" disabled="disabled" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" disabled="disabled" /></td></tr>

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
  while($r1 = mysql_fetch_assoc($sq1))
  {
  ?>
  <tr>
<td width="400"><label><b>Name<font color="#FF0000">*</font> </b></label></td><td><input type="text" name="txt_name" id="txt_name" size="50" onKeyUp="validatetxtbox(this.id);" value="<?php echo $r1['cust_name'] ?>"  maxlength ="50"></td></tr> 
<tr><td><label><b>Name of Partner/Director/Proprietor</b></label></td><td><input type="text" name="txt_name_of_partner_director_proprietor" id="txt_name_of_partner_director_proprietor" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $r1['category'] ?>"></td></tr>

<tr><td rowspan="4"><b>Address</b></td><td><input type="text" name="txt_address1" id="txt_address1" value="<?php echo $r1['address_1']?>"/></td>
<tr><td><input type="text" name="txt_address2" id="txt_address2" value="<?php echo $r1['address_2']?>"/></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3" value="<?php echo $r1['address_3']?>"/></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" value="<?php echo $r1['address_4']?>"/></td></tr>

<tr><td><b>city</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php $r1['city'] ?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php $r1['state'] ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php $r1['pin_code'] ?>"/></td></tr>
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
  while($r1 = mysql_fetch_assoc($sq1))
  {
  ?>
  <tr>
<td width="400"><label><b>Name<font color="#FF0000">*</font> </b></label></td><td><input type="text" name="txt_name" id="txt_name" size="50" onKeyUp="validatetxtbox(this.id);" value="<?php echo $r1['cust_name'] ?>"  maxlength ="50"></td></tr> 
<tr><td><label><b>Name of Partner/Director/Proprietor</b></label></td><td><input type="text" name="txt_name_of_partner_director_proprietor" id="txt_name_of_partner_director_proprietor" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $r1['category'] ?>"></td></tr>

<tr><td rowspan="4"><b>Address</b></td><td><input type="text" name="txt_address1" id="txt_address1" value="<?php echo $r1['res_address_1']?>"/></td>
<tr><td><input type="text" name="txt_address2" id="txt_address2" value="<?php echo $r1['res_address_2']?>"/></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3" value="<?php echo $r1['res_address_3']?>"/></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" value="<?php echo $r1['res_address_4']?>"/></td></tr>

<tr><td><b>city</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php $r1['res_city'] ?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php $r1['res_state'] ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php $r1['res_pin_code'] ?>"/></td></tr>
<?php
  }
}
}
}
?>
</body>
</html>