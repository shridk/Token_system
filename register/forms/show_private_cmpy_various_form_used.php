<?php include("../model/Model_forms.php"); ?>
<html>
<body>
<?php
$id = $_GET['id'];
$id1 = $_GET['id1'];
if($id == 'select')
{
?>
<tr><td width="448"><label><b>Name Of The Company<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_company" id = "txt_name_of_the_company" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td colspan="2" align="center"><label><b>What Type Of Changes Is Required To Be Made</b></label></td></tr>

<tr><td rowspan="4"><label><b>Change Of Address Form18<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_change_address_form18_1" id="txt_change_address_form18_1" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_2" id = "txt_change_address_form18_2" size = "50" /></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_3" id = "txt_change_address_form18_3" size = "50" /></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_4" id = "txt_change_address_form18_4" size = "50" /></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onKeyUp="validatetxtbox(this.id);"  maxlength ="30"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onKeyUp="validatetxtbox(this.id);" maxlength ="30"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onKeyUp="validatetxtbox(this.id);"  maxlength ="30"></td></tr>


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
<tr><td width="448"><label><b>Name Of The Company<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_company" id = "txt_name_of_the_company" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $r1['company']; ?>"></td></tr>

<tr><td colspan="2" align="center"><label><b>What Type Of Changes Is Required To Be Made</b></label></td></tr>

<tr><td rowspan="4"><label><b>Change Of Address Form18<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_change_address_form18_1" id="txt_change_address_form18_1" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $r1['address_1']?>"></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_2" id = "txt_change_address_form18_2" size = "50" value="<?php echo $r1['address_2']?>" /></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_3" id = "txt_change_address_form18_3" size = "50" value="<?php echo $r1['address_3']?>" /></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_4" id = "txt_change_address_form18_4" size = "50" value="<?php echo $r1['address_4']?>"/></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onKeyUp="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $r1['city'] ?>"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onKeyUp="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $r1['pin_code'] ?>"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onKeyUp="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $r1['state'] ?>"></td></tr>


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

<tr><td width="448"><label><b>Name Of The Company<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_company" id = "txt_name_of_the_company" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $r1['company']; ?>"></td></tr>

<tr><td colspan="2" align="center"><label><b>What Type Of Changes Is Required To Be Made</b></label></td></tr>

<tr><td rowspan="4"><label><b>Change Of Address Form18<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_change_address_form18_1" id="txt_change_address_form18_1" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $r1['res_address_1']?>"></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_2" id = "txt_change_address_form18_2" size = "50" value="<?php echo $r1['res_address_2']?>"/></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_3" id = "txt_change_address_form18_3" size = "50" value="<?php echo $r1['res_address_3']?>"/></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_4" id = "txt_change_address_form18_4" size = "50" value="<?php echo $r1['res_address_4']?>" /></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onKeyUp="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $r1['res_city'] ?>"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onKeyUp="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $r1['res_pin_code'] ?>"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onKeyUp="validatetxtbox(this.id);"  maxlength ="30" value="<?php echo $r1['res_state'] ?>"></td></tr>


<?php
  }
}
}
}
?>

</body>
</html>