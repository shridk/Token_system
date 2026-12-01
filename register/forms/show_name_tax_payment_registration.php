<?php include("../model/Model_forms.php"); ?>
<html>
<body>
<?php
$id = $_GET['id'];
if($id == 'select')
{
?>

<tr><td width="380"><label><b>Name Of Client<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_client" id="txt_name_client" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Company<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_company" id="txt_company" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50"></td></tr>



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
  ?>
  
<tr><td width="380"><label><b>Name Of Client<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_client" id="txt_name_client" size="50" value="<?php echo $row['cust_name']; ?>" onKeyUp="validatetxtbox(this.id);" disabled="disabled" maxlength ="50"><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php  echo $row['cust_code']; ;?>" style="display:none"/></td></tr>

<tr><td><label><b>Company<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_company" id="txt_company" size="50" onkeyup="validatetxtbox(this.id);" value="<?php echo $row['company']; ?>" onKeyUp="validatetxtbox(this.id);" disabled="disabled" maxlength ="50"/></td></tr>

<tr><td><b>PAN Number<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value="<?php echo $row['pan_no']; ?>" disabled="disabled" /></td></tr>

<tr><td width="380"><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $r['year']; ?>" disabled="disabled"/> e.g 2013-2014</td></tr>
  

<?php
  }
}
}

?>
</body>
</html>