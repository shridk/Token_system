<?php include("../model/Model_forms.php"); ?>
<html>
<body>
<?php
$id = $_GET['id'];
if($id == 'select')
{
	?>
<tr><td width="380"><label><b>Name <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name" id="txt_name" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"  /></td><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>"style="display:none"/></tr>

<tr><td><b>PAN Number<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" /></td></tr>

<tr><td><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" /> e.g 2013-2014</td></tr>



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
	  
	  
 <tr><td width="380"><label><b>Name <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name" id="txt_name" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php echo $r['client_name']; ?>"  /></td><input type="text" name="txt_client_code" id="txt_client_code" 
 value ="<?php  echo $client_code ; ?>" style="display:none"/></tr>

<tr><td><b>PAN Number<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value="<?php echo $row['pan_no']; ?>" disabled="disabled"/></td></tr>

<tr><td><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value="<?php echo $r['year']; ?>" disabled="disabled"/>e.g 2013-2014</td></tr>


<?php
  		}
	}
}

?>

</body>
</html>