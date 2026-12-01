
<?php include('../model/Model.php'); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<body>
<table border="0" align="center" width="950" cellspacing="50">
<font size="-1">

<?php 
$i=1;
$count=0;
$str = '';
$str1 = '';

$radio=$_POST['type1'];

//echo $radio;

if($radio == 'office')
{
$custnames = $_POST['right'];
$arrlen = sizeof($custnames);
for($i=0;$i<$arrlen;$i=$i+2)
{
$sq1 =mysql_query("select * from customer_master where cust_code='$custnames[$i]'");
	   
while($m = mysql_fetch_assoc($sq1))
{  

	  if($m['address_1']!='')
	  {
	    //$str = $str."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m['address_1']."<br>";
		$str = $str.$m['address_1'].",";
	  }
	  if($m['address_2']!='')
	  {
	    //$str = $str."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m['address_2']."<br>";
		$str = $str.$m['address_2'].",";
	  }
	  if($m['address_3']!='')
	  {
	    //$str = $str."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m['address_3']."<br>";
		$str = $str.$m['address_3'].",";
	  }if($m['address_4']!='')
	  {
	    //$str = $str."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m['address_4']."<br>";
		$str = $str.$m['address_4'].".<br>";
	  }
	  

 echo '<tr>'.'<td height="130" width="375">'."<b>".$m['cust_name']."</b>"."<br>";
 if ($m['cust_group']==""){} else {echo $m['cust_group']."<br>";}
 if ($m['company']==""){} else {echo $m['company']."<br>";}
  echo $str.$m['city']."\t"."-".$m['pin_code']."<br>";
  if ($m['contact_no']==""){} else {echo "Phone No.:".$m['contact_no'];}
  echo '</td>';
 $str = '';

	   $p=$i+1;

	  if($p<$arrlen)
	  {
	 
	  $sq2 =mysql_query("select * from customer_master where cust_code='$custnames[$p]'");

	  
while($m1 = mysql_fetch_assoc($sq2))
{  

 	  if($m1['address_1']!='')
	  {
	    //$str1 = $str1."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m1['address_1']."<br>";
		$str1 = $str1.$m1['address_1'].",";
	  }
	  if($m1['address_2']!='')
	  {
	    //$str1 = $str1."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m1['address_2']."<br>";
		$str1 = $str1.$m1['address_2'].",";
	  }
	  if($m1['address_3']!='')
	  {
	    //$str1 = $str1."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m1['address_3']."<br>";
		$str1 = $str1.$m1['address_3'].",";
	  }
	  if($m1['address_4']!='')
	  {
	    //$str1 = $str1."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m1['address_4']."<br>";
		$str1 = $str1.$m1['address_4'].".<br>";
	  }

 //echo '<tr style="height:245px;" >'.'<td style="width:200px;">'."<br>"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".""."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."\t".""."<br>"."<br>"."<br>".'</td>'

 //.'<td style="width:200px;">'."<br>"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."\t"."<br>"."<br>"."<br>".'</td>'.'</tr>'; 

 $count=$count+2;

 echo '<td height="130" width="375">'.""."<b>".$m1['cust_name']."</b>"."<br>";
 if ($m1['cust_group']==""){} else {echo $m1['cust_group']."<br>";}
 if ($m1['company']==""){} else {echo $m1['company']."<br>";}
  echo $str1.$m1['city']."\t"."-".$m1['pin_code']."<br>";
  if ($m1['contact_no']==""){} else {echo "Phone No.:".$m1['contact_no'];}
  echo '</td></tr>';
 $str1 = '';  
if ($count%12==0)
{
	echo "<tr><td colspan='2' height='2'></td></tr>";

}
     }
	}
        else
	{  echo '<td height="250" width="375"> </td></tr>';
		$str1='';
	}
   }
  }
}

else if($radio == 'residential')
{
$custnames = $_POST['right'];
$arrlen = sizeof($custnames);
for($i=0;$i<$arrlen;$i=$i+2)
{
$sq1 =mysql_query("select * from customer_master where cust_code='$custnames[$i]'");
	   
while($m = mysql_fetch_assoc($sq1))
{  

	  if($m['res_address_1']!='')
	  {
	    //$str = $str."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m['address_1']."<br>";
		$str = $str.$m['res_address_1'].",";
	  }
	  if($m['res_address_2']!='')
	  {
	    //$str = $str."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m['address_2']."<br>";
		$str = $str.$m['res_address_2'].",";
	  }
	  if($m['res_address_3']!='')
	  {
	    //$str = $str."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m['address_3']."<br>";
		$str = $str.$m['address_3'].",";
	  }if($m['res_address_4']!='')
	  {
	    //$str = $str."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m['address_4']."<br>";
		$str = $str.$m['res_address_4'].".<br>";
	  }
	  

 echo '<tr>'.'<td height="130" width="375">'."<b>".$m['cust_name']."</b>"."<br>";
  echo $str.$m['city']."\t"."-".$m['pin_code']."<br>";
  if ($m['contact_no']==""){} else {echo "Phone No.:".$m['contact_no'];}
  echo '</td>';
 $str = '';

	   $p=$i+1;

	  if($p<$arrlen)
	  {
	 
	  $sq2 =mysql_query("select * from customer_master where cust_code='$custnames[$p]'");

	  
while($m1 = mysql_fetch_assoc($sq2))
{  

 	  if($m1['res_address_1']!='')
	  {
	    //$str1 = $str1."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m1['address_1']."<br>";
		$str1 = $str1.$m1['res_address_1'].",";
	  }
	  if($m1['res_address_2']!='')
	  {
	    //$str1 = $str1."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m1['address_2']."<br>";
		$str1 = $str1.$m1['res_address_2'].",";
	  }
	  if($m1['res_address_3']!='')
	  {
	    //$str1 = $str1."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m1['address_3']."<br>";
		$str1 = $str1.$m1['res_address_3'].",";
	  }
	  if($m1['res_address_4']!='')
	  {
	    //$str1 = $str1."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$m1['address_4']."<br>";
		$str1 = $str1.$m1['res_address_4'].".<br>";
	  }

 //echo '<tr style="height:245px;" >'.'<td style="width:200px;">'."<br>"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".""."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."\t".""."<br>"."<br>"."<br>".'</td>'

 //.'<td style="width:200px;">'."<br>"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."<br>"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."\t"."<br>"."<br>"."<br>".'</td>'.'</tr>'; 

 $count=$count+2;

 echo '<td height="130" width="375">'.""."<b>".$m1['cust_name']."</b>"."<br>";
  echo $str1.$m1['city']."\t"."-".$m1['pin_code']."<br>";
  if ($m1['contact_no']==""){} else {echo "Phone No.:".$m1['contact_no'];}
  echo '</td></tr>';
 $str1 = '';  
if ($count%12==0)
{
	echo "<tr><td colspan='2' height='2'></td></tr>";

}
     }
	}
        else
	{  echo '<td height="250" width="375"> </td></tr>';
		$str1='';
	}
   }
  }
}


?>
</font>
</table>
</body>
</html>
