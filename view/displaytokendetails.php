<html>
<body>
<?php
include("../model/Model.php");
$id = $_GET['id'];

$sql= "select * from client_info where token_no='$id'";
$result = mysql_query($sql);
while($row = mysql_fetch_assoc($result)) 
{

$sq2= "select * from customer_master where cust_name='$row[client_name]'";
$result2 = mysql_query($sq2);
while($row2 = mysql_fetch_assoc($result2)) 
{
?>
<tr><td width="121"><b>Client Name</b></td><td width="214"> 
<input type="text" name="txt_client_name" id="txt_client_name" value="<?php echo $row['client_name'] ?>" title="<?php echo $row['client_name'] ?>"  />
 
<input type="text" name="txt_cust_code" id="txt_cust_code" value="<?php echo $row2['cust_code'] ?>" title="<?php echo $row2['cust_code'] ?>" style="display:none;"   />

<?php } ?>

</td>
<td><b>Company Name</b></td><td><input type="text" name="txt_company_name" id="txt_company_name" value="<?php echo $row['company'] ?>" title="<?php echo $row['company'] ?>" title="" /></td></tr>

<tr><td><b>Visitor Name</b></td><td colspan="3"><input type="text" name="txt_visitor_name" id="txt_visitor_name"  value="<?php echo $row['visitors_name'] ?>" title="<?php  echo $row['visitors_name'] ?>" /></td>
</tr>
<?php
}
?>
</body>
</html>