<?php include("../model/Model.php");?>
<html><title>Courier Dashboard</title>
<body>


<?php

$id = $_GET['id'];	
$status = $_GET['id_status'];	
$vender_category = $_GET['id_ven_cate'];	


$query = "select * from courier_company_master where ";		

if($id!='all')
{
	$query=$query." courier_company_code='".$id."'";	
}
else
{
	$query=$query." 1 ";
}


if($status!='all')
{
	$query=$query." and status='".$status."'";	
}
else
{
	$query=$query." and 1 ";
}


if($vender_category!='all')
{
	$query=$query." and vendor_caterory='".$vender_category."'";	
}
else
{
	$query=$query." and 1 ";
}

$sq1 = mysql_query("$query");
//echo " ".$query;
while($row = mysql_fetch_assoc($sq1))
{

echo '<tr  onclick="toggle(this)">'.'<td width="60">'.$row['courier_company_name'].'</td>'.'<td width="180">'.$row['address_1']."\n".$row['address_2']."\n".$row['address_3']."\n".$row['address_4'].'</td>'.'<td width="60">'.$row['phone_no']."\n".$row['landline_no'].'</td>'.'<td width="60">'.$row['email_id']."\n".$row['alternate_email'].'</td>'.'<td width="80">'.$row['person_name'].'</td>'.'</tr>';
 //}

}

/*if($id=='all')
{

$sq1 = mysql_query("select * from  courier_company_master where status<>'Inactive'");
while($row = mysql_fetch_assoc($sq1))
{

echo '<tr  onclick="toggle(this)">'.'<td width="60">'.$row['courier_company_name'].'</td>'.'<td width="180">'.$row['address_1']."\n".$row['address_2']."\n".$row['address_3']."\n".$row['address_4'].'</td>'.'<td width="60">'.$row['phone_no']."\n".$row['landline_no'].'</td>'.'<td width="60">'.$row['email_id']."\n".$row['alternate_email'].'</td>'.'<td width="80">'.$row['person_name'].'</td>'.'</tr>';
 }

}
else 
{
/////////////////////////////////////////////////////////////////////

$sq = mysql_query("select * from courier_company_master where courier_company_code='$id' and status<>'Inactive'");
while($row = mysql_fetch_assoc($sq))
{

echo '<tr  onclick="toggle(this)">'.'<td width="60">'.$row['courier_company_name'].'</td>'.'<td width="180">'.$row['address_1']."\n".$row['address_2']."\n".$row['address_3']."\n".$row['address_4'].'</td>'.'<td width="60">'.$row['phone_no']."\n".$row['landline_no'].'</td>'.'<td width="60">'.$row['email_id']."\n".$row['alternate_email'].'</td>'.'<td width="80">'.$row['person_name'].'</td>'.'</tr>';
}

}*/

?>
 
</body>
</html>