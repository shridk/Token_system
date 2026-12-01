<?php

include('../model/Model.php');
$commitment_date=$_GET['id1'];
$client_name=$_GET['id2'];
$incentive_percentage=$_GET['id3'];
$amount_outstanding=$_GET['id4'];
$assigned_to=$_GET['id5'];
$drr_form_status=$_GET['id6'];
$date_from=$_GET['id7'];
$date_to=$_GET['id8'];

///////////////////////////////for date convert////////////////
function dateconvert($regis_date) 
{
	list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
	$regis_date = "$year-$month-$day";
	$date='';
	if($regis_date=='00-00-0000')
	{
	 $date;
	}
	else
	{
	 return $regis_date;
	}
}
/////////////////////////////////////////////////////////////////////////code for mangement ////////////////////////////////////////////////
if($_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' ||  $_SESSION['user_role'] == 'General Manager')
	{  	
	    	
	    
	    if($drr_form_status!='all' || $assigned_to!='all' || $date_from!='all')
		{
			$main_table_total_form = 0;   
			$query_for_main_table = "select drr_no from daily_recovery_register where ";		
			
			
			
			// for status search 
			
			
			if($drr_form_status!='all')
			{		
				if ($drr_form_status=='Approved By HOD' || $drr_form_status=='Approved By Manager' || $drr_form_status=='Approved By GM' || $drr_form_status=='Authorized By Admin')
				{	
					$query_for_main_table=$query_for_main_table." generic_status='".$drr_form_status."'";	
					   // echo "generic status".$drr_form_status;
				}
			  else
				{
					$query_for_main_table=$query_for_main_table." status='".$drr_form_status."'";	
					//echo "status".$drr_form_status;		
				}
			}
			else
			{
			$query_for_main_table=$query_for_main_table." 1 ";
			}
			
			
			
			
			if($assigned_to!='all')
			{
				$query_for_main_table=$query_for_main_table."  and assigned_to='".$assigned_to."'";	
						
			}
			else
			{
				$query_for_main_table=$query_for_main_table." and 1 ";		
			}		
			////////////////////////Code for created date///////////
			if($date_from!='all' && $date_to!='all' )
			{
			
			$query_for_main_table=$query_for_main_table." and date >='".$date_from."' and date <='".$date_to."'";
            }//`date` <= '2013-09-28'
			else
			{
			
				$query_for_main_table=$query_for_main_table." and 1 ";		
			}

			
			////////////////////////////////////////////////////////
			
								
			$sq_for_main_table = mysql_query("$query_for_main_table");
			//echo $query_for_main_table;
			while($row_for_main_table = mysql_fetch_assoc($sq_for_main_table))
			{			 
			  $temp_main_table_form_id[$main_table_total_form] = $row_for_main_table['drr_no'];
			  $main_table_total_form++;	
			}
			
			$num_of_client = 0 ;
			$main_tot_form = 0 ;
			$tot_amount_recovered = 0 ;
			$tot_incentative = 0 ;
			$tot_amount_outstanding = 0 ;
			$tot_net_amount = 0 ;
			for($for_count = 0 ;$for_count<$main_table_total_form ; $for_count++)
			{				
				$query = "select * from commitment_of_daily_recovery_register_details where drr_no='$temp_main_table_form_id[$for_count]'";			
				if($commitment_date!='all')
				{ $query=$query." and commetment_date ='".$commitment_date."'";}
				else
				{ $query=$query." and 1 ";}
				
				if($client_name!='all')
				{  $query=$query." and client_supplier_vendor_name='".$client_name."'";}
				else
				{ $query=$query." and 1 ";}
				
				if($incentive_percentage!='all')
				{ $query=$query." and incentative_percent='".$incentive_percentage."'";}
				else
				{ $query=$query." and 1 ";}
			
				
				if($amount_outstanding!='all')
				{ 
					   if($amount_outstanding == 0)
					   {
						   $query = $query." and (amount_outstanding>0 and amount_outstanding<100)";
					   }
					   elseif($amount_outstanding == 1)
					   {
						 $query = $query." and amount_outstanding>100 AND amount_outstanding<10000";
					   }
					   elseif($amount_outstanding == 2)
					   {
						 $query = $query." and amount_outstanding>10000 AND amount_outstanding<25000";
					   }
					   elseif($amount_outstanding == 3)
					   {
						 $query = $query." and amount_outstanding>25000 AND amount_outstanding<50000";
					   }
					   elseif($amount_outstanding == 4)
					   {
						 $query = $query." and amount_outstanding>50000 AND amount_outstanding<100000";
					   }
						elseif($amount_outstanding == 5)
					   {
						 $query = $query." and amount_outstanding>100000 AND amount_outstanding<200000";
					   }
						elseif($amount_outstanding == 6)
					   {
						 $query = $query." and amount_outstanding>20000";
					   }  
				  
				}
				else
				{ $query=$query." and 1 ";}
			$sq1=mysql_query("$query");
			//echo $query;			
				
			while($row = mysql_fetch_assoc($sq1))
			{
					$sq_client_name = mysql_query("select cust_name from customer_master where cust_code='$row[client_supplier_vendor_name]'");
					while($client_name_mangment = mysql_fetch_assoc($sq_client_name))
					{			
						$sq_total_form = mysql_query("select drr_no,status,generic_status,assigned_to,date from daily_recovery_register where drr_no='$row[drr_no]'");
						
						while($row_total_form = mysql_fetch_assoc($sq_total_form))
						{	//echo $row['drr_no']." ".$row_total_form['status']." ".$row['incentative'];
							$sq_assigned_to = mysql_query("select emp_no,emp_name from emp where emp_no = '$row_total_form[assigned_to]'");
	 						$row_assigned_to = mysql_fetch_assoc($sq_assigned_to);				 
							if($drr_form_status=='Approved By HOD' || $drr_form_status=='Approved By Manager' || $drr_form_status=='Approved By GM' || $drr_form_status=='Authorized By Admin')
							{
							//echo "********";
							echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row['drr_no'].'</td>'.'<td width="167">'.$client_name_mangment['cust_name'].'</td>'.'<td width="66"><center>'.$row['amount_outstanding'].'</center></td><td width="66"><center>'.$row['net_amount'].'</center></td>'.'<td width="66"><center>'.$row['amount_recovered'].'</center></td>'.'<td width="76">'.dateconvert($row['commetment_date']).'</td>'.'<td width="50"><center>'.$row['incentative'].'</center></td>'.'<td width="83">'.$row_total_form['generic_status'].'</td>'.'</center></td>'.'<td width="75"><center>'.$row['remark'].'</center></td>'.'<td width="73">'.dateconvert($row_total_form['date']).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';
							$tot_amount_recovered += $row['amount_recovered'];                     					 
							 $tot_amount_outstanding += $row['amount_outstanding'];					 
							 $tot_incentative += $row['incentative'];
							 $tot_net_amount += $row['net_amount'];
														
							}
							elseif(($drr_form_status=='Complete') && ($row_total_form['generic_status']==''))
							{
							//echo "@@@@@@";	
							echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row['drr_no'].'</td>'.'<td width="167">'.$client_name_mangment['cust_name'].'</td>'.'<td width="66"><center>'.$row['amount_outstanding'].'</center></td><td width="66"><center>'.$row['net_amount'].'</center></td>'.'<td width="66"><center>'.$row['amount_recovered'].'</center></td>'.'<td width="76">'.dateconvert($row['commetment_date']).'</td>'.'<td width="50"><center>'.$row['incentative'].'</center></td>'.'<td width="83">'.$row_total_form['status'].'</td>'.'</center></td>'.'<td width="75"><center>'.$row['remark'].'</center></td>'.'<td width="73">'.dateconvert($row_total_form['date']).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';
							$tot_amount_recovered += $row['amount_recovered'];                     					 
							 $tot_amount_outstanding += $row['amount_outstanding'];					 
							 $tot_incentative += $row['incentative'];
							 $tot_net_amount += $row['net_amount'];
							}
							else
							{	
							//echo "%%%%%%";
								if($drr_form_status=='all')
								{
									if($row_total_form['generic_status']=='')
									{
							echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row['drr_no'].'</td>'.'<td width="167">'.$client_name_mangment['cust_name'].'</td>'.'<td width="66"><center>'.$row['amount_outstanding'].'</center></td><td width="66"><center>'.$row['net_amount'].'</center></td>'.'<td width="66"><center>'.$row['amount_recovered'].'</center></td>'.'<td width="76">'.dateconvert($row['commetment_date']).'</td>'.'<td width="50"><center>'.$row['incentative'].'</center></td>'.'<td width="83">'.$row_total_form['status'].'</td>'.'</center></td>'.'<td width="75"><center>'.$row['remark'].'</center></td>'.'<td width="73">'.dateconvert($row_total_form['date']).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';
							 $tot_amount_recovered += $row['amount_recovered'];                     					 
							 $tot_amount_outstanding += $row['amount_outstanding'];					 
							 $tot_incentative += $row['incentative'];
							 $tot_net_amount += $row['net_amount'];
							 		}
									else
									{
										echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row['drr_no'].'</td>'.'<td width="167">'.$client_name_mangment['cust_name'].'</td>'.'<td width="66"><center>'.$row['amount_outstanding'].'</center></td><td width="66"><center>'.$row['net_amount'].'</center></td>'.'<td width="66"><center>'.$row['amount_recovered'].'</center></td>'.'<td width="76">'.dateconvert($row['commetment_date']).'</td>'.'<td width="50"><center>'.$row['incentative'].'</center></td>'.'<td width="83">'.$row_total_form['generic_status'].'</td>'.'</center></td>'.'<td width="75"><center>'.$row['remark'].'</center></td>'.'<td width="73">'.dateconvert($row_total_form['date']).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';
							 $tot_amount_recovered += $row['amount_recovered'];                     					 
							 $tot_amount_outstanding += $row['amount_outstanding'];					 
							 $tot_incentative += $row['incentative'];
							 $tot_net_amount += $row['net_amount'];
									
									}
							 	}															
								else
								{
									if($row_total_form['status']!='Complete')
									{
							echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row['drr_no'].'</td>'.'<td width="167">'.$client_name_mangment['cust_name'].'</td>'.'<td width="66"><center>'.$row['amount_outstanding'].'</center></td><td width="66"><center>'.$row['net_amount'].'</center></td>'.'<td width="66"><center>'.$row['amount_recovered'].'</center></td>'.'<td width="76">'.dateconvert($row['commetment_date']).'</td>'.'<td width="50"><center>'.$row['incentative'].'</center></td>'.'<td width="83">'.$row_total_form['status'].'</td>'.'</center></td>'.'<td width="75"><center>'.$row['remark'].'</center></td>'.'<td width="73">'.dateconvert($row_total_form['date']).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';
							 $tot_amount_recovered += $row['amount_recovered'];                     					 
							 $tot_amount_outstanding += $row['amount_outstanding'];					 
							 $tot_incentative += $row['incentative'];
							 $tot_net_amount += $row['net_amount'];
							 		}
							 	}
								
								
								
								
							}
							$main_tot_form++;		
															 
					 	 }						 
					 }
					 $num_of_client++;
					 
				  }	 		
					
					
				}				
				echo '<tr><td><center><b>Total</td><td><center><b>'.$main_table_total_form.'</center></b></td><td><center><b>'.$num_of_client.'</center></b></td><td><center><b>'.$tot_amount_outstanding.'</center></b></td><td><center><b>'.$tot_net_amount.'</center></b></td><td><center><b>'.$tot_amount_recovered.'</center></b></td><td><center>-</center></td><td><center><b>'.$tot_incentative.'</center></b></td><td><center>-</center></td><td><center>-</center></td><td><center>-</center></td><td><center>-</center></td></tr>';
	  }//end of if assigned to or status
		else ///loop for the without assigned/status to search
	 {
	 
	 
		$query = "select * from commitment_of_daily_recovery_register_details where";
	
		if($commitment_date!='all')
		{ $query=$query." commetment_date ='".$commitment_date."'";}
		else
		{ $query=$query." 1 ";}
		
		if($client_name!='all')
		{  $query=$query." and client_supplier_vendor_name='".$client_name."'";}
		else
		{ $query=$query." and 1 ";}
		
		if($incentive_percentage!='all')
		{ $query=$query." and incentative_percent='".$incentive_percentage."'";}
		else
		{ $query=$query." and 1 ";}
	
	
		if($amount_outstanding!='all')
		{ 
			   if($amount_outstanding == 0)
			   {
				   $query = $query." and (amount_outstanding>0 and amount_outstanding<100)";
			   }
			   elseif($amount_outstanding == 1)
			   {
				 $query = $query." and amount_outstanding>100 AND amount_outstanding<10000";
			   }
			   elseif($amount_outstanding == 2)
			   {
				 $query = $query." and amount_outstanding>10000 AND amount_outstanding<25000";
			   }
			   elseif($amount_outstanding == 3)
			   {
				 $query = $query." and amount_outstanding>25000 AND amount_outstanding<50000";
			   }
			   elseif($amount_outstanding == 4)
			   {
				 $query = $query." and amount_outstanding>50000 AND amount_outstanding<100000";
			   }
				elseif($amount_outstanding == 5)
			   {
				 $query = $query." and amount_outstanding>100000 AND amount_outstanding<200000";
			   }
				elseif($amount_outstanding == 6)
			   {
				 $query = $query." and amount_outstanding>20000";
			   }  
		  
		}
		else
		{ $query=$query." and 1 ";}
	
	$sq1=mysql_query("$query");
	//echo $query;
	
	$total_number_of_client = 0 ;
	$total_drr_form = 0 ;
	$total_amount_recovered = 0 ;
	$total_incentative = 0 ;
	$total_amount_outstanding = 0 ;
	$total_net_amount = 0 ;
	$total_form = 0 ;
	$total_form1 = '';
		
	
	
		while($row = mysql_fetch_assoc($sq1))
		{	
			if($total_form1 != $row['drr_no'])
			{	
				$sq_total_form = mysql_query("select distinct drr_no from daily_recovery_register where drr_no = '$row[drr_no]'");
				while($res_form = mysql_fetch_assoc($sq_total_form))
				{
					$total_form1 = $res_form['drr_no'];	
					$total_form++;
				}
			}
	
			
			$sq_client_name = mysql_query("select cust_name from customer_master where cust_code='$row[client_supplier_vendor_name]'");
			$client_name = mysql_fetch_assoc($sq_client_name);
			
			$sq_total_form = mysql_query("select drr_no,status,generic_status,date,assigned_to from daily_recovery_register where drr_no='$row[drr_no]'");
			
			while($row_total_form = mysql_fetch_assoc($sq_total_form))
			{
			    $sq_assigned_to = mysql_query("select emp_no,emp_name from emp where emp_no = '$row_total_form[assigned_to]'");
	 			$row_assigned_to = mysql_fetch_assoc($sq_assigned_to);
				if($drr_form_status=='Approved By HOD' || $drr_form_status=='Approved By Manager' || $drr_form_status=='Approved By GM' || $drr_form_status=='Authorized By Admin')
				{				
				echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row['drr_no'].'</td>'.'<td width="167">'.$client_name['cust_name'].'</td>'.'<td width="66"><center>'.$row['amount_outstanding'].'</center></td><td width="66"><center>'.$row['net_amount'].'</center></td>'.'<td width="66"><center>'.$row['amount_recovered'].'</center></td>'.'<td width="76">'.dateconvert($row['commetment_date']).'</td>'.'<td width="50"><center>'.$row['incentative'].'</center></td>'.'<td width="83">'.$row_total_form['generic_status'].'</td>'.'</center></td>'.'<td width="75"><center>'.$row['remark'].'</center></td>'.'<td width="73">'.dateconvert($row_total_form['date']).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';
					$total_amount_recovered += $row['amount_recovered'];
					$total_amount_outstanding += $row['amount_outstanding'];
					$total_incentative += $row['incentative'];
					$total_net_amount += $row['net_amount'];
				
				}
				elseif(($drr_form_status=='Complete') && ($row_total_form['generic_status']==''))
				{
				echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row['drr_no'].'</td>'.'<td width="167">'.$client_name['cust_name'].'</td>'.'<td width="66"><center>'.$row['amount_outstanding'].'</center></td><td width="66"><center>'.$row['net_amount'].'</center></td>'.'<td width="66"><center>'.$row['amount_recovered'].'</center></td>'.'<td width="76">'.dateconvert($row['commetment_date']).'</td>'.'<td width="50"><center>'.$row['incentative'].'</center></td>'.'<td width="83">'.$row_total_form['status'].'</td>'.'</center></td>'.'<td width="75"><center>'.$row['remark'].'</center></td>'.'<td width="73">'.dateconvert($row_total_form['date']).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';
					$total_amount_recovered += $row['amount_recovered'];
					$total_amount_outstanding += $row['amount_outstanding'];
					$total_incentative += $row['incentative'];
					$total_net_amount += $row['net_amount'];
				}
				 else
				{	
					if($row_total_form['status']!='Complete')
					{
				echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row['drr_no'].'</td>'.'<td width="167">'.$client_name['cust_name'].'</td>'.'<td width="66"><center>'.$row['amount_outstanding'].'</center></td><td width="66"><center>'.$row['net_amount'].'</center></td>'.'<td width="66"><center>'.$row['amount_recovered'].'</center></td>'.'<td width="76">'.dateconvert($row['commetment_date']).'</td>'.'<td width="50"><center>'.$row['incentative'].'</center></td>'.'<td width="83">'.$row_total_form['status'].'</td>'.'</center></td>'.'<td width="75"><center>'.$row['remark'].'</center></td>'.'<td width="73">'.dateconvert($row_total_form['date']).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';
					$total_amount_recovered += $row['amount_recovered'];
					$total_amount_outstanding += $row['amount_outstanding'];
					$total_incentative += $row['incentative'];
					$total_net_amount += $row['net_amount'];
					}
				}		 
			}
				$total_number_of_client++;
				
		}
				
		echo '<tr><td><center><b>Total</td><td><center><b>'.$total_form.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.$total_amount_outstanding.'</center></b></td><td><center><b>'.$total_net_amount.'</center></b></td><td><center><b>'.$total_amount_recovered.'</center></b></td><td><center>-</center></td><td><center><b>'.$total_incentative.'</center></b></td><td><center>-</center></td><td><center>-</center></td><td><center>-</center></td><td><center>-</center></td></tr>';
} //end of without assigned to/status search
	    
	   	   
	   
	   
}// end of management
else   ///////////////////////////////////////////////////////// for employee  //////////////////////////////////////////////////////
{    
	$total_number_of_client = 0 ;
	$emp_total_form = 0 ;
	$total_amount_recovered = 0 ;
	$total_incentative = 0 ;
	$total_amount_outstanding = 0 ;
	$total_net_amount = 0 ;
	$find_total_form = 0;
	$q = 0;
	$k = 0;
	$s = 0;
	
	
	$query_login_form = "select drr_no,status,generic_status,date,assigned_to from daily_recovery_register where assigned_to='$_SESSION[emp_number]'";
	
	// for status search 
	if($drr_form_status!='all')
	{
		if ($drr_form_status=='Approved By HOD' || $drr_form_status=='Approved By Manager' || $drr_form_status=='Approved By GM' || $drr_form_status=='Authorized By Admin')
		{	
		    $query_login_form=$query_login_form." and generic_status='".$drr_form_status."'";	
			   // echo "generic status".$drr_form_status;
		}
	  else
		{
			$query_login_form=$query_login_form." and status='".$drr_form_status."'";	
			//echo "status".$drr_form_status;		
		}
	}
	else
	{
	$query_login_form=$query_login_form." and 1 ";
	}
	
	
	
	
	////////////////////////Code for created date///////////
			if($date_from!='all' && $date_to!='all')
			{
			
			$query_login_form=$query_login_form." and date between '".$date_from."' and '".$date_to."'";
            }
			else
			{
			
				$query_login_form=$query_login_form." and 1 ";		
			}

			
			////////////////////////////////////////////////////////
			
	$sq_login_form = mysql_query("$query_login_form");
	
	
	while($row_login_form = mysql_fetch_assoc($sq_login_form))
	{
	 $temp_form_id[$find_total_form] = $row_login_form['drr_no'];
	 $temp_generic_status[$find_total_form] = $row_login_form['generic_status'];
	 $temp_form_status[$find_total_form] = $row_login_form['status'];
	 $temp_form_assigned_to_code[$find_total_form] = $row_login_form['assigned_to'];
	 $temp_form_creation_date[$find_total_form] = $row_login_form['date'];
	//   echo "<br>".$temp_generic_status[$find_total_form]."id ".$find_total_form;	    	
		$find_total_form++;	
	}
	
	
		////////////////////////////////////////////////////////////////sub table search//////////////////////////////////////////////////////////////////

	for($s=0 ; $s<$find_total_form ; $s++)
	{ 
	  $query = "select * from commitment_of_daily_recovery_register_details where drr_no = '$temp_form_id[$s]' and ";
		
		if($commitment_date!='all')
		{ $query=$query." commetment_date ='".$commitment_date."'";}
		else
		{ $query=$query." 1 ";}
		
		if($client_name!='all')
		{  $query=$query." and client_supplier_vendor_name='".$client_name."'";}
		else
		{ $query=$query." and 1 ";}
		
		if($incentive_percentage!='all')
		{ $query=$query." and incentative_percent='".$incentive_percentage."'";}
		else
		{ $query=$query." and 1 ";}
		
		
		if($amount_outstanding!='all')
		{ 
			   if($amount_outstanding == 0)
			   {
				   $query = $query." and (amount_outstanding>0 and amount_outstanding<100)";
			   }
			   elseif($amount_outstanding == 1)
			   {
				 $query = $query." and amount_outstanding>100 AND amount_outstanding<10000";
			   }
			   elseif($amount_outstanding == 2)
			   {
				 $query = $query." and amount_outstanding>10000 AND amount_outstanding<25000";
			   }
			   elseif($amount_outstanding == 3)
			   {
				 $query = $query." and amount_outstanding>25000 AND amount_outstanding<50000";
			   }
			   elseif($amount_outstanding == 4)
			   {
				 $query = $query." and amount_outstanding>50000 AND amount_outstanding<100000";
			   }
				elseif($amount_outstanding == 5)
			   {
				 $query = $query." and amount_outstanding>100000 AND amount_outstanding<200000";
			   }
				elseif($amount_outstanding == 6)
			   {
				 $query = $query." and amount_outstanding>20000";
			   }  
		  
		}
		else
		{ $query=$query." and 1 ";}
		
		$sq1=mysql_query("$query");
		 
		 //echo $query;
		 while($row = mysql_fetch_assoc($sq1))
		{
		    //echo "clien name".$row['client_supplier_vendor_name'];
			
			$sq_client_name = mysql_query("select cust_name from customer_master where cust_code='$row[client_supplier_vendor_name]'");
			while($client_name1 = mysql_fetch_assoc($sq_client_name))
			{
			   // echo $q ;
			    $sq_assigned_to = mysql_query("select emp_no,emp_name from emp where emp_no = '$temp_form_assigned_to_code[$s]'");
	 			$row_assigned_to = mysql_fetch_assoc($sq_assigned_to);
				//$temp_generic_status[$s]!=''
				if(($temp_generic_status[$s]=='') && ($temp_form_status[$s]!='Complete'))
				{			
				//echo "@@@@@@";
						echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row['drr_no'].'</td>'.'<td width="167">'.$client_name1['cust_name'].'</td>'.'<td width="66"><center>'.$row['amount_outstanding'].'</center></td><td width="66"><center>'.$row['net_amount'].'</center></td>'.'<td width="66"><center>'.$row['amount_recovered'].'</center></td>'.'<td width="77">'.dateconvert($row['commetment_date']).'</td>'.'<td width="48"><center>'.$row['incentative'].'</center></td>'.'<td width="82">'.$temp_form_status[$s].'</td>'.'<td width="79"><center>'.$row['remark'].'</center></td>'.'<td width="70">'.dateconvert($temp_form_creation_date[$s]).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';
						
		    	}
				elseif(($drr_form_status=='Approved By HOD' || $drr_form_status=='Approved By Manager' || $drr_form_status=='Approved By GM' || $drr_form_status=='Authorized By Admin') && ($temp_form_status[$s]=='Complete'))
				{
				//echo "$$$$$";
				echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row['drr_no'].'</td>'.'<td width="167">'.$client_name1['cust_name'].'</td>'.'<td width="66"><center>'.$row['amount_outstanding'].'</center></td><td width="66"><center>'.$row['net_amount'].'</center></td>'.'<td width="66"><center>'.$row['amount_recovered'].'</center></td>'.'<td width="77">'.dateconvert($row['commetment_date']).'</td>'.'<td width="48"><center>'.$row['incentative'].'</center></td>'.'<td width="82">'.$temp_generic_status[$s].'</td>'.'<td width="79"><center>'.$row['remark'].'</center></td>'.'<td width="70">'.dateconvert($temp_form_creation_date[$s]).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';	
						
				}
				else
				{		
			//echo "********";
				if(($temp_generic_status[$s]=='') && ($temp_form_status[$s]=='Complete'))
					echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row['drr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="56">'.$row['drr_no'].'</td>'.'<td width="167">'.$client_name1['cust_name'].'</td>'.'<td width="66"><center>'.$row['amount_outstanding'].'</center></td><td width="66"><center>'.$row['net_amount'].'</center></td>'.'<td width="66"><center>'.$row['amount_recovered'].'</center></td>'.'<td width="77">'.dateconvert($row['commetment_date']).'</td>'.'<td width="48"><center>'.$row['incentative'].'</center></td>'.'<td width="82">'.$temp_form_status[$s].'</td>'.'<td width="79"><center>'.$row['remark'].'</center></td>'.'<td width="70">'.dateconvert($temp_form_creation_date[$s]).'</td>'.'<td width="">'.$row_assigned_to['emp_name'].'</td>'.'</tr>';
				}
			}
				$total_number_of_client++;
				$total_amount_recovered += $row['amount_recovered'];
				$total_amount_outstanding += $row['amount_outstanding'];
				$total_incentative += $row['incentative'];
				$total_net_amount += $row['net_amount'];
	      }
	}
	
	
		echo '<tr><td><center><b>Total</td><td><center><b>'.$find_total_form.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.$total_amount_outstanding.'</center></b></td><td><center><b>'.$total_net_amount.'</center></b></td><td><center><b>'.$total_amount_recovered.'</center></b></td><td>-</td><td><center><b>'.$total_incentative.'</center></b></td><td>-</td><td>-</td></td><td>-</td><td>-</td></tr>';
}
		
?>
