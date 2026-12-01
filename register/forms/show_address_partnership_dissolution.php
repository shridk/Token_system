<?php include("../model/Model_forms.php"); ?>
<html>
<body>
<?php
$id = $_GET['id'];
if($id == 'select')
{
	?>

<tr><td width="380"><label><b>Name Of The Partnership Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_partnership_firm" id="txt_name_partnership_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td width="380"><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" /> e.g 2013-2014</td></tr>

<tr><td><b>PAN Number<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" /></td></tr>

<tr><td rowspan="4"><label><b>Address Of Firm</b></label></td><td><input type="text" name="txt_address_firm1" id="txt_address_firm1" size="50" onkeyup="validatetxtbox(this.id);" maxlength ="30"></td></tr>
<tr><td><input type="text" name="txt_address_firm2" id="txt_address_firm2" size="50" /></td></tr>
<tr><td><input type="text" name="txt_address_firm3" id="txt_address_firm3" size="50" /></td></tr>
<tr><td><input type="text" name="txt_address_firm4" id="txt_address_firm4" size="50" /></td></tr>
<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode"/></td></tr>
</tbody></table>
<table align="center" border="1" width="800">

<?php
	}
else
	{
$sq = mysql_query("select * from client_info where token_no='$id'");
while($r = mysql_fetch_assoc($sq))
{
  $sq1 = mysql_query("select * from customer_master where cust_name='$r[client_name]'");
  while($row = mysql_fetch_assoc($sq1))
  {
  	$sq_code = mysql_query("select cust_code from customer_master where cust_name='$r[client_name]'");
	$row_code = mysql_fetch_assoc($sq_code);	
	$client_code = $row_code['cust_code'];
	
	  ?>
<tr><td width="380"><label><b>Name Of The Partnership Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_partnership_firm" id="txt_name_partnership_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $row['company']; ?>" onKeyUp="validatetxtbox(this.id);" disabled="disabled" maxlength ="50"><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php  echo $client_code ;?>" style="display:none"/></td></tr>

<tr><td width="380"><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $r['year']; ?>" disabled="disabled"/> e.g 2013-2014</td></tr>

<tr><td><b>PAN Number<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value="<?php echo $row['pan_no']; ?>" disabled="disabled" /></td></tr>

<tr><td rowspan="4"><label><b>Address Of Firm</b></label></td><td><input type="text" name="txt_address_firm1" id="txt_address_firm1" size="50" onkeyup="validatetxtbox(this.id);" maxlength ="30" value="<?php echo $row['address_1']; ?>"></td></tr>
<tr><td><input type="text" name="txt_address_firm2" id="txt_address_firm2" size="50" value="<?php echo $row['address_2']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_firm3" id="txt_address_firm3" size="50" value="<?php echo $row['address_3']; ?>"/></td></tr>
<tr><td><input type="text" name="txt_address_firm4" id="txt_address_firm4" size="50" value="<?php echo $row['address_4']; ?>"/></td></tr>
<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $row['pin_code']; ?>"/></td></tr>

<?php
  		}
	}
}

?>

</body>
</html>