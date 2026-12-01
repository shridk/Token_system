<?php include("../model/Model_forms.php"); ?>
<html>
<body>
<?php
$id = $_GET['id'];
$id1 = $_GET['id1'];
if($id == 'select')
{
?>

<tr><td width="380"><label><b>Proposed Name Of The Company<font color="#FF0000">*</font><br />(Name Should Be Related To The Nature Of Business)</b></label></td><td><input type="text" name="txt_proposed_name_of_company" id = "txt_proposed_name_of_company" size="50" onKeyUp="validatetxtbox(this.id);" maxlength ="50"></td></tr>


<tr><td rowspan="4"><b>Address Business Place<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" /></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50"  /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50"  /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city"  /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state"  /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pin_code" id="txt_pin_code"  /></td></tr>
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
<tr><td width="380"><label><b>Proposed Name Of The Company<font color="#FF0000">*</font><br />(Name Should Be Related To The Nature Of Business)</b></label></td><td><input type="text" name="txt_proposed_name_of_company" id = "txt_proposed_name_of_company" size="50" onKeyUp="validatetxtbox(this.id);" maxlength ="50" value="<?php echo $row['company']; ?>" ></td></tr>


<tr><td rowspan="4"><b>Address Business Place<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50"  value="<?php echo $row['address_1']; ?>"/></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50"  value="<?php echo $row['address_2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50"  value="<?php echo $row['address_3']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50"  value="<?php echo $row['address_4']; ?>"/></td></tr>


<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city"  value="<?php echo $row['city']; ?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state"  value="<?php echo $row['state']; ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pin_code" id="txt_pin_code"  value="<?php echo $row['pin_code']; ?>"/></td></tr>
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
  
<tr><td width="380"><label><b>Proposed Name Of The Company<font color="#FF0000">*</font><br />(Name Should Be Related To The Nature Of Business)</b></label></td><td><input type="text" name="txt_proposed_name_of_company" id = "txt_proposed_name_of_company" size="50" onKeyUp="validatetxtbox(this.id);" maxlength ="50" value="<?php echo $row['company']; ?>" ></td></tr>

<tr><td rowspan="4"><b>Address Business Place<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" value="<?php echo $row['res_address_1']; ?>"/></td>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" value="<?php echo $row['res_address_2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" value="<?php echo $row['res_address_3']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" value="<?php echo $row['res_address_4']; ?>"/></td></tr>


<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city"  value="<?php echo $row['res_city']; ?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state"  value="<?php echo $row['res_state']; ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pin_code" id="txt_pin_code"  value="<?php echo $row['res_pin_code']; ?>"/></td></tr>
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