<?php include("../model/Model_forms.php"); ?>
<html>
<body>
<?php
$id = $_GET['id'];
if($id == 'select')
{
?>

<tr><td width="337"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onKeyUp="validatetxtbox(this.id);" disabled="disabled"  maxlength ="50"></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary"/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" disabled="disabled" onKeyUp="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

</tbody></table>
<table align="center" border="1">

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
 <tr><td width="337"><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" value="<?php echo $row['company']; ?>" onKeyUp="validatetxtbox(this.id);" disabled="disabled" maxlength ="50"></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietor" <?php if($row['category']=='Proprietor')  
{ ?> checked="checked" <?php } ?>/>Proprietor<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" <?php if($row['category']=='Partnership')  
{ ?> checked="checked" <?php } ?>/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if($row['category']=='Private Limited')  
{ ?> checked="checked" <?php } ?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onKeyUp="validatetxtbox(this.id);"  maxlength ="50"/></td></tr>
<?php
  }
}
}

?>
</body>
</html>