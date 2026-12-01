<?php  include('../model/Model.php'); ?>
<html>
<body>
<?php
$id = $_GET['id'];
$_SESSION['cust_code'] = $id;
$sq = mysql_query("select * from customer_master where cust_code='$id'");
if($row = mysql_fetch_assoc($sq))
{
?>

<tr><td width="125"><label><b>Client Name</b></label></td><td colspan="3"><input type="text" name="txt_client_name" id="txt_client_name" size="30" value="<?php echo $row['cust_name']; ?>" disabled="disabled" />
<input type="text" name="txt_client_name_1" id="txt_client_name_1" size="30" value="<?php echo $row['cust_name']; ?>" style="display:none" />

</td></tr>

<tr><td><label><b>Company</b></label></td><td colspan="3"><input type="text" name="txt_company" id="txt_company" size="30" value="<?php echo $row['company']; ?>" disabled="disabled" />
<input type="text" name="txt_company_1" id="txt_company_1" size="30" value="<?php echo $row['company']; ?>" style="display:none" />
</td></tr>

<tr><td><label><b>Contact NO</b></label></td><td colspan="3"><input type="text"  name="txt_contact_no" id="txt_contact_no" size="30" value="<?php echo $row['contact_no']; ?>" disabled="disabled" /></td>
</tr>

<tr><td><label><b>Email</b></label></td><td colspan="3"><input type="text" name="txt_email" id="txt_email" size="30" value="<?php echo $row['email']; ?>" disabled="disabled" /></td></tr>


<?php
}
else
{
?>
<tr><td width="125"><label><b>Client Name</b></label></td><td colspan="3"><input type="text" name="txt_client_name" id="txt_client_name" size="30" disabled="disabled"  /></td></tr>

<tr><td><label><b>Company</b></label></td><td colspan="3"><input type="text" name="txt_company" id="txt_company" size="30" disabled="disabled" /></td></tr>

<tr><td><label><b>Contact NO</b></label></td><td  colspan="3"><input type="text"  name="txt_contact_no" id="txt_contact_no" size="30" disabled="disabled" /></td>
</tr>

<tr><td><label><b>Email</b></label></td><td colspan="3"><input type="text" name="txt_email" id="txt_email" size="30" disabled="disabled" /></td></tr>
<?php 
}
?>
</body>
</html>