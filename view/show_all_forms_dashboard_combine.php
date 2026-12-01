<?php
	include('../model/Model.php');
	
function dateconvert($regis_date) 
{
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
	$form_status=$_GET['id7'];	
	$approve_authorize_status=$_GET['id8'];
	$dept=$_GET['id9'];
	$total=0;
	
	
	
	
	
	
	
	if($dept!='Select')
	{
		//$sq_table_name_from_task = mysql_query("select task_name, table_name from tasks where type='form' and");
		$qry_table_name_from_task="select task_name, table_name from tasks where type='form' and dept_no = '".$dept."'";
		
		if($form_name!='All')
	    {		 
				$qry_table_name_from_task = $qry_table_name_from_task." and task_name = '".$form_name."'";
		}
		else
		{		 
				$qry_table_name_from_task = $qry_table_name_from_task." and 1 ";
		}
								
		$sq_table_name_from_task = mysql_query($qry_table_name_from_task);
		//echo " - ".$qry_table_name_from_task;
		while($row = mysql_fetch_array($sq_table_name_from_task))
		{
			$table_name = $row['table_name'];
			
			//$qry="select * from ".$table_name." where ";
			
			if($dept == 'D10')
			{
				//$table_name = ;
				if($table_name == 'private_cmpy_various_form_used')
				{
					if($row['task_name'] == 'DIN 1')
						$qry="select * from ".$table_name." where roc_category='DIN 1' and ";//
					elseif($row['task_name'] == 'FORM 1A')
						$qry="select * from ".$table_name." where roc_category='FORM 1A' and ";//
					elseif($row['task_name'] == 'FORM 8')
						$qry="select * from ".$table_name." where roc_category='FORM 8' and ";//
					elseif($row['task_name'] == 'FORM 32')
						$qry="select * from ".$table_name." where roc_category='FORM 32' and ";//
					elseif($row['task_name'] == 'FORM 1B')
						$qry="select * from ".$table_name." where roc_category='FORM 1B' and ";//
					elseif($row['task_name'] == 'FORM 18')
						$qry="select * from ".$table_name." where roc_category='FORM 18' and ";//
					elseif($row['task_name'] == 'FORM 5')
						$qry="select * from ".$table_name." where roc_category='FORM 5' and ";//
					elseif($row['task_name'] == 'FORM 2')
						$qry="select * from ".$table_name." where roc_category='FORM 2' and ";//
					elseif($row['task_name'] == 'DIN 4')
						$qry="select * from ".$table_name." where roc_category='DIN 4' and ";//
					elseif($row['task_name'] == 'COMPANY CLOSER')
						$qry="select * from ".$table_name." where roc_category='COMPANY CLOSER' and ";//
					//elseif($row['task_name'] == 'FORM 2')
						//$qry="select * from ".$table_name." where roc_category='FORM 2' and ";//
						
				}
				else
				{
					$qry="select * from ".$table_name." where ";
				}
			}
			else
			{
				
				$qry="select * from ".$table_name." where ";
			}
		
			if($cust_code!='All')
			{		 
				$qry=$qry." cust_code ='".$cust_code."'";
			}
			else
			{		 
				$qry=$qry." 1 ";
			}
			
			if($year!='All')
			{		 
				$qry=$qry." and year ='".$year."'";
			}
			else
			{		 
				$qry=$qry." and 1 ";
			}
			
			if($form_status!='All')
			{	
				if($form_status == 'Created')
				{
					$form_status='';
					$qry=$qry." and form_status ='".$form_status."'";
				}	 
				else
				{				
					$qry=$qry." and form_status ='".$form_status."'";
				}
			}
			else
			{		 
				$qry=$qry." and 1 ";
			}
			
			if($approve_authorize_status!='All')
			{	
				$qry=$qry."and generic_status='".$approve_authorize_status."'";				
			}
			else
			{		 
				$qry=$qry." and 1 ";
			}
						
			$qry=$qry." and date between '".$from_date."' and '".$to_date."'";	
			
			$sq_qry = mysql_query($qry);
			while($res_qry = mysql_fetch_array($sq_qry)) 
		   {
				$cust_name=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_qry[cust_code]'"));
				
				if($table_name=='service_tax_registration'|| $table_name=='import_export_code_registration')
				{					
					echo '<tr>'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$res_qry[4]."@".$table_name."@".$res_qry[0].' onclick="showUser(this)">'.'Details'.'</a></td>';
				}			
				else
				{
					
					echo '<tr>'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$res_qry[2]."@".$table_name."@".$res_qry[0].' onclick="showUser(this)">'.'Details'.'</a></td>';
				}
			   
				
				echo '<td width="80">'.$res_qry[0].'</td>'.'<td width="150">'.$row['task_name'].'</td><td width="200">'.$cust_name['cust_name'].'</td>'.'<td width="70">'.dateconvert($res_qry[1]).'</td><td width="63">'.$res_qry['year'].'</td>';
				
				if ($res_qry['generic_status']=='')
				{
					if($res_qry['form_status'] == '')
						echo '<td width="58">'."Created".'</td>';
					else
						echo '<td width="58">'.$res_qry['form_status'].'</td>';
				}
				else
				{
					echo '<td width="58">'.$res_qry['generic_status'].'</td>';
				
				}				
				echo '<td width="">'.$res_qry['token_no'].'</td>';
				$total++;
		   }
			
		 }
		
	}
	else
	{
	
		$sq_table_name_from_task = mysql_query("select task_name, table_name from tasks where type='form'");
		while($row = mysql_fetch_array($sq_table_name_from_task))
		{
			$table_name = $row['table_name'];
			
			$qry="select * from ".$table_name." where ";
		
			if($cust_code!='All')
			{		 
				$qry=$qry." cust_code ='".$cust_code."'";
			}
			else
			{		 
				$qry=$qry." 1 ";
			}
			
			if($year!='All')
			{		 
				$qry=$qry." and year ='".$year."'";
			}
			else
			{		 
				$qry=$qry." and 1 ";
			}

			
			if($form_status!='All')
			{	
				if($form_status == 'Created')
				{
					$form_status='';
					$qry=$qry." and form_status ='".$form_status."'";
				}	 
				else
				{				
					$qry=$qry." and form_status ='".$form_status."'";
				}
			}
			else
			{		 
				$qry=$qry." and 1 ";
			}
			
			if($approve_authorize_status!='All')
			{	
				$qry=$qry."and generic_status='".$approve_authorize_status."'";				
			}
			else
			{		 
				$qry=$qry." and 1 ";
			}
						
			$qry=$qry." and date between '".$from_date."' and '".$to_date."'";		
			
			
			
			//echo " ".$qry;
			$sq_qry = mysql_query($qry);
			while($res_qry = mysql_fetch_array($sq_qry)) 
		   {
				$cust_name=mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_qry[cust_code]'"));
				
				if($table_name=='service_tax_registration'|| $table_name=='import_export_code_registration')
				{					
					echo '<tr>'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$res_qry[4]."@".$table_name."@".$res_qry[0].' onclick="showUser(this)">'.'Details'.'</a></td>';
				}			
				else
				{
					
					echo '<tr>'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$res_qry[2]."@".$table_name."@".$res_qry[0].' onclick="showUser(this)">'.'Details'.'</a></td>';
				}
			   
				
				echo '<td width="80">'.$res_qry[0].'</td>'.'<td width="150">'.$row['task_name'].'</td><td width="200">'.$cust_name['cust_name'].'</td>'.'<td width="70">'.dateconvert($res_qry[1]).'</td><td width="63">'.$res_qry['year'].'</td>';
				
				if ($res_qry['generic_status']=='' && $res_qry['form_status']!='Complete')
				{
					if($res_qry['form_status'] == '')
						echo '<td width="58">'."Created".'</td>';
					else
						echo '<td width="58">'.$res_qry['form_status'].'</td>';
				}
				elseif($res_qry['form_status']=='Complete' && $res_qry['generic_status']=='')
				{
					echo '<td width="58">'.$res_qry['form_status'].'</td>';
				}
				elseif($res_qry['generic_status']!='' && $res_qry['form_status']=='Complete')
				{
					echo '<td width="58">'.$res_qry['generic_status'].'</td>';
				
				}				
				echo '<td width="">'.$res_qry['token_no'].'</td>';
				$total++;
		   }
			
		 }
	 }
	
		
	echo '<tr><td colspan="8"><b>Total No. Of Records : '.$total.'</b></td></tr>';
	
	
	 
?>
