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
<tr><td rowspan="4"><b>Address</b></td><td><input type="text" name="txt_address1" id="txt_address1" disabled="disabled" /></td>
<tr><td><input type="text" name="txt_address2" id="txt_address2" disabled="disabled" /></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3" disabled="disabled" /></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" disabled="disabled" /></td></tr>

<tr><td><b>city</b></td><td><input type="text" name="txt_city" id="txt_city" disabled="disabled" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" disabled="disabled" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" disabled="disabled" /></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no" disabled="disabled" /></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year"  /></td></tr>
<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code"  /></td></tr>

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
 
<tr><td width="400"><label><b>NAME OF THE FIRM<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_frim" id="txt_name_of_frim" size="50" value="<?php echo $r1['company']?>" />
</td>
</tr>

<tr><td><b>TAN NUMBER</b></td><td colspan="5"><input type="text" name="txt_tan_number" id="txt_tan_number" size="30" value="<?php echo $r1['tan_no']?>"  /></td></tr>

<tr><td colspan="6"><b><center>DETAILS OF DEDUCTEES</b></center></td></tr>

<tr><td><b>NAME</b></td><td colspan="5"><input type="text" name="txt_name" id="txt_name" size="40" value="<?php echo $r1['cust_name']?>" /></td></tr>

<tr><td rowspan="4"><b>Address</b></td><td><input type="text" name="txt_address1" id="txt_address1" value="<?php echo $r1['address_1']?>"/></td>
<tr><td><input type="text" name="txt_address2" id="txt_address2" value="<?php echo $r1['address_2']?>"/></td></tr>
<tr><td><input type="text" name="txt_address3" id="txt_address3" value="<?php echo $r1['address_3']?>"/></td></tr>
<tr><td><input type="text" name="txt_address4" id="txt_address4" value="<?php echo $r1['address_4']?>"/></td></tr>

<tr><td><b>city</b></td><td><input type="text" name="txt_city" id="txt_city" value="<?php $r1['city'] ?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value="<?php $r1['state'] ?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value="<?php $r1['pin_code'] ?>"/></td></tr>
<tr><td><b>PAN No.</b></td><td><input type="text" name="txt_pan_no" id="txt_pan_no"  value="<?php $r1['pan_no'] ?>"/></td></tr>
<tr><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value="<?php $r['year'] ?>" /></td></tr>
<tr style="display:none;"><td><b>Cust Code</b></td><td><input type="text" name="txt_cust_code" id="txt_cust_code" value="<?php echo $r1['cust_code'] ?>" /></td></tr>


<?php
  }
}
}
}
?>
</body>
</html>