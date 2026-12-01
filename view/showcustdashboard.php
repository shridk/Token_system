<?php include("../model/Model.php");?>
<html>
<body>


<?php
function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
$date='';
if($regis_date=='00-00-0000')
{
 $date;
}
else{
return $regis_date;
}
}

$id1 = $_GET['id1'];
$id2 = $_GET['id2'];
$id3 = $_GET['id3'];
$id4 = $_GET['id4'];
$id5 = $_GET['id5'];
$id6 = $_GET['id6'];	

if($id2 == 'Prepared')
{
  $id2 = '';
}


$qry = "select * from inward_record where";



if($id1=='all')
{
  $qry = $qry." 1 ";
}
else
{
 $qry = $qry." cust_code='$id1' ";
}


if($id2=='all')
{
  $qry = $qry." and 1 ";
}
else
{
  if($id2=='Approved By HOD' || $id2=='Approved By Manager' || $id2=='Authorized By Admin' || $id2=='Approved By GM')
  {
  	$qry = $qry." and generic_status='$id2'"; 
  }
  else
  {
  	$qry = $qry." and status='$id2'"; 
  }

  
}


if($id5=='all')
{
	
	  $qry = $qry." and 1 ";
}
else
{
  $qry = $qry." and reciver='$id5'"; 
}


if($id6=='all')
{
  $qry = $qry." and 1 ";
}
else
{
  $qry = $qry." and c_b_no='$id6'"; 
}

$qry = $qry. " and date between '".$id3."' and '".$id4."' ";

$sq = mysql_query("$qry");
while($row = mysql_fetch_assoc($sq))
{
$sq1 = mysql_query("select * from customer_master where cust_code='$row[cust_code]' and status<>'Inactive'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from emp where emp_no='$row[reciver]' and  status<>'disabled'");
while($row2 = mysql_fetch_assoc($sq2))
{
	/*if($row['status'] == '')
	{
	  $row['status'] = "Prapared";
	}*/
	if($row['status']!= "Posted" && $row['generic_status']=='' && $row['status'] == '')
	{
	$row['status'] = "Prepared";
 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="60">'.'<a href="#bottom" onmouseover="" value='.$row['inward_no'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['inward_no'].'</td>'.'<td width="60">'.$row['token_no'].'</td>'.'<td width="190">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['date']).'</td>'.'<td width="80" style="text-align:right">'.$row2['emp_name'].'</td>'.'<td width="90">'.$row['c_b_no'].'</td>'.'<td width="90">'.$row['cupboard_location'].'</td>'.'<td width="90">'.$row['status'].'</td>'.'</tr>';
 	}
	elseif($row['status']== "Posted" && $row['generic_status']=='')
	{
	 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="60">'.'<a href="#bottom" onmouseover="" value='.$row['inward_no'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['inward_no'].'</td>'.'<td width="60">'.$row['token_no'].'</td>'.'<td width="190">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['date']).'</td>'.'<td width="80" style="text-align:right">'.$row2['emp_name'].'</td>'.'<td width="90">'.$row['c_b_no'].'</td>'.'<td width="90">'.$row['cupboard_location'].'</td>'.'<td width="90">'.$row['status'].'</td>'.'</tr>';	
	}
	elseif($row['status']== "Posted" && $row['generic_status']!='')
	{
	 if($id2!='Posted')
	 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="60">'.'<a href="#bottom" onmouseover="" value='.$row['inward_no'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['inward_no'].'</td>'.'<td width="60">'.$row['token_no'].'</td>'.'<td width="190">'.$row1['cust_name'].'</td>'.'<td width="80" style="text-align:right">'.dateconvert($row['date']).'</td>'.'<td width="80" style="text-align:right">'.$row2['emp_name'].'</td>'.'<td width="90">'.$row['c_b_no'].'</td>'.'<td width="90">'.$row['cupboard_location'].'</td>'.'<td width="90">'.$row['generic_status'].'</td>'.'</tr>';	
	}
}
}
}


///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
?>
 
</body>
</html>