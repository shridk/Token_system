<?php include("../model/Model.php"); ?>
<html>
<body>
<?php
$id = $_GET['id'];
$sq = mysql_query("select * from client_info where token_no='$id'");
while($r = mysql_fetch_assoc($sq))
{
  $sq1 = mysql_query("select * from customer_master where cust_name='$r[client_name]'");
  while($r1 = mysql_fetch_assoc($sq1))
  {
  ?>
  <textarea cols="70" rows="2" name="txt_residential_address" id="txt_residential_address"><?php echo $r1['address_1']."\n".$r1['address_2']."\n".$r1['address_3']."\n".$r1['address_4']; ?></textarea>
  <?php
  }
}

?>
</body>
</html>