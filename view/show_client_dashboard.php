<?php
include('../model/Model.php');



$status=$_GET['id'];

$query = "select cust_code,cust_name,cust_group,status from customer_master where";

if($status == 'all')
{

  $query = $query." status='Active' or status='Inactive' or status='Blacklist'";
  
}
else
{
  $query = $query." status='$status'";
  
}

///echo $query;
$sq_client = mysql_query("$query");
$total = 0;
$i=1;
while($r_client = mysql_fetch_array($sq_client))
{
  
	    $total = $total + 1;
   	 	?>	
	 <tr><td><?php echo $i; ?></td><td width="100"><?php echo $r_client['cust_code']; ?></td><td width="280"><?php echo $r_client['cust_name']; ?></td><td width="150"><?php echo $r_client['cust_group']; ?></td><td width="150"><?php echo $r_client['status']; ?></td></tr>
		<?php
 $i=$i+1;
}

?>

<tr><td colspan="5"><b> Total no. of Client: <?php echo $total; ?></b> </td></tr>
