<?php
	include('../model/Model.php');
	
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
	$form_name=$_GET['id1'];
	$token_no=$_GET['id2'];
	$from_date=$_GET['id3'];
	$to_date=$_GET['id4'];
	$year=$_GET['id5'];	
	$cust_code=$_GET['id6'];
	$net_amount=$_GET['id7'];	
	$form_status=$_GET['id8'];	
	$approve_authorize_status=$_GET['id9'];
	$payment_type=$_GET['id10'];
	
	if ($form_name=='All')
	{	echo "Please Select a Form Name";	}
	else
	{
		$qry="select * from ".$form_name." where";
		
		if($token_no!='All')
		{ $qry=$qry." token_no='".$token_no."'";}
		else
		{ $qry=$qry." 1 ";}
		
		if($year!='All')
		{	$qry=$qry."and year='".$year."'";	}
		else
		{ $qry=$qry."and 1 ";}
		
		if($cust_code!='All')
		{	$qry=$qry."and cust_code='".$cust_code."'";	}
		else
		{ $qry=$qry."and 1 ";}
		
		if($net_amount=='All')
		{	
			$qry=$qry."and 1 ";
		}
		else if($net_amount=='0')
		{ 
		$qry=$qry."and net_amount='".$net_amount."'";		
		}
		else if($net_amount=='1')
		{
		$qry=$qry."and net_amount>='".$net_amount."'";	
		}

		if($form_status!='All')
		{	$qry=$qry."and form_status='".$form_status."'";	}
		else
		{ $qry=$qry."and 1 ";}
		
		if($payment_type!='All')
		{	$qry=$qry."and cin_no='".$payment_type."'";	}
		else
		{ $qry=$qry."and 1 ";}
		
		if($approve_authorize_status!='All')
		{	$qry=$qry."and generic_status='".$approve_authorize_status."'";	}
		else
		{ $qry=$qry."and 1 ";}
		
		if($form_name=='rectification')
		{	$qry=$qry." and rg_date between '".$from_date."' and '".$to_date."'";	}
		else if($form_name=='import_export_code_registration' || $form_name=='partnership_reg')
		{	}
		else
		{	$qry=$qry." and date between '".$from_date."' and '".$to_date."'";	}
		$sq = mysql_query("$qry");
		$sq1 = mysql_query("$qry");
		$total =0;
		$total_net_amt = 0;
//		echo $qry;
		while($row = mysql_fetch_row($sq))
		{
			$row_temp=mysql_fetch_assoc($sq1);
			$cust_name=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$row_temp[cust_code]'"));
			$total=$total+1;
			if($form_name=='service_tax_registration'|| $form_name=='import_export_code_registration')
			{
				echo '<tr>'.'<td width="60">'.'<a href="#bottom" onmouseover="" value='.$row[4]."@".$form_name."@".$row[0].' onclick="showUser(this)">'.'Details'.'</a></td>';			
			}			
			else
			{
				echo '<tr>'.'<td width="60">'.'<a href="#bottom" onmouseover="" value='.$row[2]."@".$form_name."@".$row[0].' onclick="showUser(this)">'.'Details'.'</a></td>';
			}
					echo '<td width="60">'.$row[0].'</td><td width="70">'.dateconvert($row[1]).'</td><td width="70">'.$row_temp['token_no'].'</td><td width="70">'.$row_temp['year'].'</td>';
					if ($row_temp['generic_status']!='')
					{	echo '<td width="60">'.$row_temp['generic_status'].'</td>';		}
					else
					{	echo '<td width="60">'.$row_temp['form_status'].'</td>';		}
					echo '<td width="250">'.$cust_name['cust_name'].'</td>'.'<td>'.$row_temp['net_amount'].'</td></tr>';
					$total_net_amt = $total_net_amt + $row_temp['net_amount'];
						
		}
		echo '<tr><td colspan="8"><b>Total No. Of Records : '.$total.'</b></td></tr>';
		echo '<tr><td colspan="8"><b>Total Amount : '.$total_net_amt.'</b></td></tr>';
		

	}
?>
