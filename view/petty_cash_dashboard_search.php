<?php

include('../model/Model.php');


$client_name=$_GET['id1'];
$created_by=$_GET['id2'];
$status=$_GET['id3'];
/*$closing_balance=$_GET['id4'];
$travelling_amount=$_GET['id5'];
$total_food_allowances=$_GET['id6'];
$total_other_expences=$_GET['id7'];*/
$sub_other_expenses=$_GET['id7'];
$date_from=$_GET['id8'];
$date_to=$_GET['id9'];
$allowances_amounts=$_GET['id10'];
$type_of_expences=$_GET['id11'];

//////////////////////for dateconvert////////////////////////////////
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

//////////////////////end for dateconvert////////////////////////////////

/////////////////////////////////////////////////////////////////code for mangement ////////////////////////////////////////////////
if($_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'General Manager' || $_SESSION['user_role'] == 'Cashier')
{

///////////////////////////////FOR FINDING TOTAL RECIPTS AMOUNT/////////////////////////////
$if_total_other_receipts = 0;
//$sq_total_form = mysql_query("select total_other_receipts from petty_cash_cum_daily_recovery_register");
//while($res_form = mysql_fetch_assoc($sq_total_form))/
//{    
  //  $if_total_other_receipts +=$res_form['total_other_receipts'];
		
//}
///////////////////////////////END FOR FINDING TOTAL RECIPTS AMOUNT/////////////////////////////

    $queary = "select distinct(pccdrr_no),date_of_event,total_disallowance,disallowance_in_food_allowance,disallowance_in_general_expenses,total_other_receipts,status,disallowance_in_travellomg_amount,created_by from petty_cash_cum_daily_recovery_register where 1 ";
	
	$for_clients = array();
	$for_other_expencses = array();
	$final_array = array();
	
    if($client_name!='all')///////////////////////for client name
	{	
		$qry_for_clients = "select distinct(pccdrr_no),client_supplier_vendor_name from petty_cash_daily_recovery_register_client_name where ";	
					
		if($client_name!='all')
		{  $qry_for_clients=$qry_for_clients." client_supplier_vendor_name='".$client_name."'";}
		else
		{ $qry_for_clients=$qry_for_clients." 1 ";}			
						
		$sq_qry_for_clients = mysql_query("$qry_for_clients");
		for($a=0;$row_for_clients = mysql_fetch_assoc($sq_qry_for_clients);$a++)
		{				
			$for_clients[$a] = $row_for_clients['pccdrr_no'];					
		}	
	}
	else
	{ 
	  $queary=$queary." and 1 ";
	}	
					
	if($created_by!='all')
	{
	  $queary=$queary." and created_by='".$created_by."'";
	}
	else
	{ 
	  $queary=$queary." and 1 ";
	}	
	
	if($date_from!='all' && $date_to!='all')
	{
	  $queary=$queary." and date_of_event between '".$date_from."' and '".$date_to."'";
    }
	else
	{		
	  $queary=$queary." and 1 ";		
	}
	
	if($status!='all')
	{
	  $queary=$queary." and status='".$status."'";
	}
	else
	{ 
	  $queary=$queary." and 1 ";
	}
	if($type_of_expences!='all')
	{
	    if($type_of_expences == '01')////////////////code for tarvelling amount
		{		  
		  if($allowances_amounts !='all')	
			{
			  if($allowances_amounts == '0')
				{
					$queary = $queary." and (disallowance_in_travellomg_amount=0)";					
				}
				elseif($allowances_amounts == 1)
				{
					$queary = $queary." and disallowance_in_travellomg_amount>1 AND disallowance_in_travellomg_amount<100";
				}
				elseif($allowances_amounts == 2)
				{
					$queary = $queary." and disallowance_in_travellomg_amount>100 AND disallowance_in_travellomg_amount<250";
				}
				elseif($allowances_amounts == 3)
				{
					$queary = $queary." and disallowance_in_travellomg_amount>250 AND disallowance_in_travellomg_amount<500";
				}
				elseif($allowances_amounts == 4)
				{
					$queary = $queary." and disallowance_in_travellomg_amount>500";
				}	 
			//	echo "ta if".$queary;
			 }   
			else
			{
			  $queary=$queary." and disallowance_in_travellomg_amount>0";			 
			}
		}
		else
		{
		  $queary=$queary." and 1";
		}
		if($type_of_expences == '02')////////////////code for food allowances
		{ 
		  
		  if($allowances_amounts !='all')	
			{
			    if($allowances_amounts == 0)
				{
					$queary = $queary." and (disallowance_in_food_allowance=0)";
					//echo "0 qu ".$queary;
				}
				elseif($allowances_amounts == 1)
				{
					$queary = $queary." and disallowance_in_food_allowance>1 AND disallowance_in_food_allowance<100";
				}
				elseif($allowances_amounts == 2)
				{
					$queary = $queary." and disallowance_in_food_allowance>100 AND disallowance_in_food_allowance<250";
				}
				elseif($allowances_amounts == 3)
				{
					$queary = $queary." and disallowance_in_food_allowance>250 AND disallowance_in_food_allowance<500";
				}
				elseif($allowances_amounts == 4)
				{
					$queary = $queary." and disallowance_in_food_allowance>500";
				}	 
			 }   
			else
			{
			  $queary=$queary." and disallowance_in_food_allowance>0";
			 // echo "else ".$queary;
			}
		 
		}
		else
		{
		  $queary=$queary." and 1";//////////////
		}
		
		
		if($type_of_expences == '03')/////////////////code for other expenses
		{			   
		   if($sub_other_expenses!='all')//////////////////////for table petty_cash_other_expenses////////////////////////////////
		   {	//echo "sub_other_expenses if".$sub_other_expenses;	
				$qry_for_other_expencses = "select distinct(pccdrr_no) from petty_cash_other_expenses where ";	
					
				if($sub_other_expenses!='all')
				{  $qry_for_other_expencses=$qry_for_other_expencses." other_expenses='".$sub_other_expenses."'";
				   //echo " ".$qry_for_other_expencses;
				}
				else
				{ $qry_for_other_expencses=$qry_for_other_expencses." 1 ";}			
				if($allowances_amounts !='all')/////////////take amount form petty_cash_other_expenses
				{
					if($allowances_amounts == 0)
					{
						$qry_for_other_expencses = $qry_for_other_expencses." and (other_expenses_amount=0)";						
					}
					elseif($allowances_amounts == 1)
					{
						$qry_for_other_expencses = $qry_for_other_expencses." and other_expenses_amount>1 AND other_expenses_amount<100";
					}
					elseif($allowances_amounts == 2)
					{
						$qry_for_other_expencses = $qry_for_other_expencses." and other_expenses_amount>100 AND other_expenses_amount<250";
					}
					elseif($allowances_amounts == 3)
					{
						$qry_for_other_expencses = $qry_for_other_expencses." and other_expenses_amount>250 AND other_expenses_amount<500";
					}
					elseif($allowances_amounts == 4)
					{
						$qry_for_other_expencses = $qry_for_other_expencses." and other_expenses_amount>500";
					}						
					
				 }
				 else
				 {
				    $qry_for_other_expencses=$qry_for_other_expencses." and other_expenses_amount>0 ";
				 }
				 
						//echo "other_expencses ".$qry_for_other_expencses;
					$sq_for_other_expencses = mysql_query("$qry_for_other_expencses");
					for($b=0;$row_for_other_expencses = mysql_fetch_assoc($sq_for_other_expencses);$b++)
					{				
						$for_other_expencses[$b] = $row_for_other_expencses['pccdrr_no'];	
						//echo " ".$for_other_expencses[$b];
											  
					}							
			}									
		    
		}	 
		else/////////////take amount form main table 
		{
		    $queary=$queary." and 1";
		}
	    //echo " allowanes".$queary;
	}
	else
	{
	   $queary=$queary." and 1";
	}
	
	//echo " q".$queary;
	
	//print_r($for_other_expencses);
	if($type_of_expences == '03' || $allowances_amounts !='all')
	{
		$size_for_other_expencses = sizeof($for_other_expencses);///////////for merg in main query
		
		//$total_form = 0;
		$if_total_sanctioned_amount = 0;
		//$if_total_other_receipts = 0;
		$if_net_amount = 0;

		$total_allowances_travelling_amount = 0;
		$total_allowances_food = 0;
		$total_allowances_general_expen = 0;
		$total_number_of_client = 0;
		
		for($c= 0;$c<$size_for_other_expencses ;$c++)
		{
		  	$queary_temp=$queary." and pccdrr_no='".$for_other_expencses[$c]."'";	
			//echo "  ".$queary_temp;
			$sq_main_table_search=mysql_query("$queary_temp");	  
			//$res_main_table_search = mysql_fetch_assoc($sq_main_table_search);
			//echo " q1".$queary_temp;
			while($res_main_table_search = mysql_fetch_assoc($sq_main_table_search))
	  		{	  			 
		    $sq_petty_cash_clients = mysql_query("select client_supplier_vendor_name from petty_cash_daily_recovery_register_client_name where pccdrr_no='$res_main_table_search[pccdrr_no]'");
			while($row_petty_cash_client = mysql_fetch_assoc($sq_petty_cash_clients))
			{
			$sq_client_name = mysql_query("select cust_name from customer_master where cust_code='$row_petty_cash_client[client_supplier_vendor_name]'");
			$row_client_name = mysql_fetch_assoc($sq_client_name);
		    $sq_created_by = mysql_query("select emp_no,emp_name from emp where emp_no = '$res_main_table_search[created_by]'");
	 		$row_created_by = mysql_fetch_assoc($sq_created_by);	
			//echo "**********";
	         echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$res_main_table_search['pccdrr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="50">'.$res_main_table_search['pccdrr_no'].'</td>'.'<td width="180">'.$row_client_name['cust_name'].'</td>'.'<td width="72"><center>'.dateconvert($res_main_table_search['date_of_event']).'</center></td>'.'</center></td><td width="110"><center>'.$res_main_table_search['disallowance_in_travellomg_amount'].'</center></td>'.'<td width="75"><center>'.$res_main_table_search['disallowance_in_food_allowance'].'</center></td>'.'<td width="110"><center>'.$res_main_table_search['disallowance_in_general_expenses'].'</center></td>'.'<td width="65"><center>'.$res_main_table_search['total_other_receipts'].'<td width="112">'.$row_created_by['emp_name'].'</td>'.'<td width="">'.$res_main_table_search['status'].'</td>'.'</tr>';  
			 $if_total_sanctioned_amount +=$res_main_table_search['total_disallowance'];
			 $total_allowances_travelling_amount +=$res_main_table_search['disallowance_in_travellomg_amount'];
			 $total_allowances_food +=$res_main_table_search['disallowance_in_food_allowance'];
			 $total_allowances_general_expen +=$res_main_table_search['disallowance_in_general_expenses'];
			 $total_number_of_client++;
			 }
	    
			}				
				
		}	  
		$if_net_amount = $if_total_other_receipts - $if_total_sanctioned_amount ;
	
	echo '<tr><td><center><b>Total</td><td><center><b>'.$size_for_other_expencses.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.'-'.'</center></b></td><td><center><b>'.$total_allowances_travelling_amount.'</center></b></td><td><center><b>'.$total_allowances_food.'</center></b></td><td><center><b>'.$total_allowances_general_expen.'</b></center></td><td><center><b>'.$if_total_other_receipts.'</center></b></td><td><center>-</center></td><td><center>-</center></td></tr>';	
	echo "<tr><td colspan='13'><center>Total of sanctioned amount: <b>".$if_total_sanctioned_amount."</b>  Total of other receipts amount: <b>".$if_total_other_receipts."</b>  Net amount: <b>".$if_net_amount."</b></center></td></tr>";	
	
	}
	elseif($client_name!='all')
	{
		$size_for_clients = sizeof($for_clients);///////////for merg in main query
		
		$if_total_sanctioned_amount = 0;		
		$if_net_amount = 0;

		$total_allowances_travelling_amount = 0;
		$total_allowances_food = 0;
		$total_allowances_general_expen = 0;
		$total_number_of_client = 1;
		$count = 0;
		for($d= 0;$d<$size_for_clients ;$d++)
		{
		  	$queary_client=$queary." and pccdrr_no='".$for_clients[$d]."'";	
			//echo "  ".$queary_temp;
			$sq_main_table_clients=mysql_query("$queary_client");	  
			//$res_main_table_search = mysql_fetch_assoc($sq_main_table_search);
			//echo " q1".$queary_temp;
			while($res_main_table_search = mysql_fetch_assoc($sq_main_table_clients))
	  		{
			$sq_client_name = mysql_query("select cust_name from customer_master where cust_code='$client_name'");
			$row_client_name = mysql_fetch_assoc($sq_client_name);
		    $sq_created_by = mysql_query("select emp_no,emp_name from emp where emp_no = '$res_main_table_search[created_by]'");
	 		$row_created_by = mysql_fetch_assoc($sq_created_by);	
			//echo "%%%%%%";
	         echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$res_main_table_search['pccdrr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="50">'.$res_main_table_search['pccdrr_no'].'</td>'.'<td width="180">'.$row_client_name['cust_name'].'</td>'.'<td width="72"><center>'.dateconvert($res_main_table_search['date_of_event']).'</center></td>'.'</center></td><td width="110"><center>'.$res_main_table_search['disallowance_in_travellomg_amount'].'</center></td>'.'<td width="75"><center>'.$res_main_table_search['disallowance_in_food_allowance'].'</center></td>'.'<td width="110"><center>'.$res_main_table_search['disallowance_in_general_expenses'].'</center></td>'.'<td width="65"><center>'.$res_main_table_search['total_other_receipts'].'<td width="112">'.$row_created_by['emp_name'].'</td>'.'<td width="">'.$res_main_table_search['status'].'</td>'.'</tr>'; 
			 $if_total_other_receipts +=$res_main_table_search['total_other_receipts'];
			 $if_total_sanctioned_amount +=$res_main_table_search['total_disallowance'];
			 $total_allowances_travelling_amount +=$res_main_table_search['disallowance_in_travellomg_amount'];
			 $total_allowances_food +=$res_main_table_search['disallowance_in_food_allowance'];
			 $total_allowances_general_expen +=$res_main_table_search['disallowance_in_general_expenses'];
			 //$total_number_of_client++;
                         $count++;
			 }		
				
				
		}
		 $if_net_amount = $if_total_other_receipts - $if_total_sanctioned_amount ;
	echo '<tr><td><center><b>Total</td><td><center><b>'.$count.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.'-'.'</center></b></td><td><center><b>'.$total_allowances_travelling_amount.'</center></b></td><td><center><b>'.$total_allowances_food.'</center></b></td><td><center><b>'.$total_allowances_general_expen.'</b></center></td><td><center><b>'.$if_total_other_receipts.'</center></b></td><td><center>-</center></td><td><center>-</center></td></tr>';	
	echo "<tr><td colspan='13'><center>Total of sanctioned amount: <b>".$if_total_sanctioned_amount."</b>  Total of other receipts amount: <b>".$if_total_other_receipts."</b>  Net amount: <b>".$if_net_amount."</b></center></td></tr>";	  
	
	}
	else
	{    
	    $total_form = 0;
		$if_total_sanctioned_amount = 0;		
		$if_net_amount = 0;

		$total_allowances_travelling_amount = 0;
		$total_allowances_food = 0;
		$total_allowances_general_expen = 0;
		$total_number_of_client = 0;
		
		$sq_main_table_search=mysql_query("$queary");	
		while($res_main_table_search = mysql_fetch_assoc($sq_main_table_search))
	  	{			    
			$sq_petty_cash_clients = mysql_query("select client_supplier_vendor_name from petty_cash_daily_recovery_register_client_name where pccdrr_no='$res_main_table_search[pccdrr_no]'");
			while($row_petty_cash_client = mysql_fetch_assoc($sq_petty_cash_clients))
			{
			$sq_client_name = mysql_query("select cust_name from customer_master where cust_code='$row_petty_cash_client[client_supplier_vendor_name]'");
			$row_client_name = mysql_fetch_assoc($sq_client_name);
		    $sq_created_by = mysql_query("select emp_no,emp_name from emp where emp_no = '$res_main_table_search[created_by]'");
	 		$row_created_by = mysql_fetch_assoc($sq_created_by);				
				//echo "@@@@";
			
	         echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$res_main_table_search['pccdrr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="50">'.$res_main_table_search['pccdrr_no'].'</td>'.'<td width="180">'.$row_client_name['cust_name'].'</td>'.'<td width="72"><center>'.dateconvert($res_main_table_search['date_of_event']).'</center></td>'.'</center></td><td width="110"><center>'.$res_main_table_search['disallowance_in_travellomg_amount'].'</center></td>'.'<td width="75"><center>'.$res_main_table_search['disallowance_in_food_allowance'].'</center></td>'.'<td width="110"><center>'.$res_main_table_search['disallowance_in_general_expenses'].'</center></td>'.'<td width="65"><center>'.$res_main_table_search['total_other_receipts'].'<td width="112">'.$row_created_by['emp_name'].'</td>'.'<td width="">'.$res_main_table_search['status'].'</td>'.'</tr>';  			 
			 //$if_total_sanctioned_amount +=$res_main_table_search['total_disallowance'];	
			 //$total_allowances_travelling_amount +=$res_main_table_search['disallowance_in_travellomg_amount'];
			 //$total_allowances_food +=$res_main_table_search['disallowance_in_food_allowance'];
			 //$total_allowances_general_expen +=$res_main_table_search['disallowance_in_general_expenses'];
	 	    }
			 $total_form++;
			 $if_total_other_receipts +=$res_main_table_search['total_other_receipts'];
			 $if_total_sanctioned_amount +=$res_main_table_search['total_disallowance'];	
			 $total_allowances_travelling_amount +=$res_main_table_search['disallowance_in_travellomg_amount'];
			 $total_allowances_food +=$res_main_table_search['disallowance_in_food_allowance'];
			 $total_allowances_general_expen +=$res_main_table_search['disallowance_in_general_expenses'];
	    }
		$if_net_amount = $if_total_other_receipts - $if_total_sanctioned_amount ;
	echo '<tr><td><center><b>Total</td><td><center><b>'.$total_form.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.'-'.'</center></b></td><td><center><b>'.$total_allowances_travelling_amount.'</center></b></td><td><center><b>'.$total_allowances_food.'</center></b></td><td><center><b>'.$total_allowances_general_expen.'</b></center></td><td><center><b>'.$if_total_other_receipts.'</center></b></td><td><center>-</center></td><td><center>-</center></td></tr>';	
	echo "<tr><td colspan='13'><center>Total of sanctioned amount: <b>".$if_total_sanctioned_amount."</b>  Total of other receipts amount: <b>".$if_total_other_receipts."</b>  Net amount: <b>".$if_net_amount."</b></center></td></tr>";	
	 }	
		
}
else   ///////////////////////////////////////////////////////// for employee  //////////////////////////////////////////////////////
{
    $queary = "select distinct(pccdrr_no),date_of_event,total_disallowance,disallowance_in_food_allowance,disallowance_in_general_expenses,total_other_receipts,status,disallowance_in_travellomg_amount,created_by from petty_cash_cum_daily_recovery_register where created_by='$_SESSION[emp_number]' ";

/////////////////////FOR FINDING THE TOTAL OF OTHER RECIPTS//////////////////////////	
$if_total_other_receipts = 0;
$sq_main_table_clients=mysql_query("$queary");	
while($res_form = mysql_fetch_assoc($sq_main_table_clients))
{    
    $if_total_other_receipts +=$res_form['total_other_receipts'];
		
}
/////////////////////END FOR FINDING THE TOTAL OF OTHER RECIPTS//////////////////////////
	
	$else_for_clients = array();
	$else_for_other_expencses = array();
	$else_final_array = array();
	
    if($client_name!='all')///////////////////////for client name
	{
	
		$qry_for_clients = "select distinct(pccdrr_no),client_supplier_vendor_name from petty_cash_daily_recovery_register_client_name where ";	
					
		if($client_name!='all')
		{  $qry_for_clients=$qry_for_clients." client_supplier_vendor_name='".$client_name."'";}
		else
		{ $qry_for_clients=$qry_for_clients." 1 ";}			
						
		$sq_qry_for_clients = mysql_query("$qry_for_clients");
		for($a=0;$row_for_clients = mysql_fetch_assoc($sq_qry_for_clients);$a++)
		{				
			$else_for_clients[$a] = $row_for_clients['pccdrr_no'];					
		}		
		
		
	}
	else
	{ 
	  $queary=$queary." and 1 ";
	}
	
	if($date_from!='all' && $date_to!='all')
	{
	  $queary=$queary." and date_of_event between '".$date_from."' and '".$date_to."'";
    }
	else
	{		
	  $queary=$queary." and 1 ";		
	}
	
	if($status!='all')
	{
	  $queary=$queary." and status='".$status."'";
	}
	else
	{ 
	  $queary=$queary." and 1 ";
	}
	if($type_of_expences!='all')
	{
	    if($type_of_expences == '01')////////////////code for tarvelling amount
		{		  
		  if($allowances_amounts !='all')	
			{
			  if($allowances_amounts == '0')
				{
					$queary = $queary." and (disallowance_in_travellomg_amount=0)";					
				}
				elseif($allowances_amounts == 1)
				{
					$queary = $queary." and disallowance_in_travellomg_amount>1 AND disallowance_in_travellomg_amount<100";
				}
				elseif($allowances_amounts == 2)
				{
					$queary = $queary." and disallowance_in_travellomg_amount>100 AND disallowance_in_travellomg_amount<250";
				}
				elseif($allowances_amounts == 3)
				{
					$queary = $queary." and disallowance_in_travellomg_amount>250 AND disallowance_in_travellomg_amount<500";
				}
				elseif($allowances_amounts == 4)
				{
					$queary = $queary." and disallowance_in_travellomg_amount>500";
				}	 
			//	echo "ta if".$queary;
			 }   
			else
			{
			  $queary=$queary." and disallowance_in_travellomg_amount>0";			 
			}
		}
		else
		{
		  $queary=$queary." and 1";
		}
		if($type_of_expences == '02')////////////////code for food allowances
		{ 
		  
		  if($allowances_amounts !='all')	
			{
			    if($allowances_amounts == 0)
				{
					$queary = $queary." and (disallowance_in_food_allowance=0)";
					//echo "0 qu ".$queary;
				}
				elseif($allowances_amounts == 1)
				{
					$queary = $queary." and disallowance_in_food_allowance>1 AND disallowance_in_food_allowance<100";
				}
				elseif($allowances_amounts == 2)
				{
					$queary = $queary." and disallowance_in_food_allowance>100 AND disallowance_in_food_allowance<250";
				}
				elseif($allowances_amounts == 3)
				{
					$queary = $queary." and disallowance_in_food_allowance>250 AND disallowance_in_food_allowance<500";
				}
				elseif($allowances_amounts == 4)
				{
					$queary = $queary." and disallowance_in_food_allowance>500";
				}	 
			 }   
			else
			{
			  $queary=$queary." and disallowance_in_food_allowance>0";
			 // echo "else ".$queary;
			}
		 
		}
		else
		{
		  $queary=$queary." and 1";//////////////
		}
		
		
		if($type_of_expences == '03')/////////////////code for other expenses
		{			   
		   if($sub_other_expenses!='all')//////////////////////for table petty_cash_other_expenses////////////////////////////////
		   {	//echo "sub_other_expenses if".$sub_other_expenses;	
				$qry_for_other_expencses = "select distinct(pccdrr_no) from petty_cash_other_expenses where ";	
					
				if($sub_other_expenses!='all')
				{  $qry_for_other_expencses=$qry_for_other_expencses." other_expenses='".$sub_other_expenses."'";}
				else
				{ $qry_for_other_expencses=$qry_for_other_expencses." 1 ";}			
				if($allowances_amounts !='all')/////////////take amount form petty_cash_other_expenses
				{
					if($allowances_amounts == 0)
					{
						$qry_for_other_expencses = $qry_for_other_expencses." and (other_expenses_amount=0)";						
					}
					elseif($allowances_amounts == 1)
					{
						$qry_for_other_expencses = $qry_for_other_expencses." and other_expenses_amount>1 AND other_expenses_amount<100";
					}
					elseif($allowances_amounts == 2)
					{
						$qry_for_other_expencses = $qry_for_other_expencses." and other_expenses_amount>100 AND other_expenses_amount<250";
					}
					elseif($allowances_amounts == 3)
					{
						$qry_for_other_expencses = $qry_for_other_expencses." and other_expenses_amount>250 AND other_expenses_amount<500";
					}
					elseif($allowances_amounts == 4)
					{
						$qry_for_other_expencses = $qry_for_other_expencses." and other_expenses_amount>500";
					}						
					
				 }
				 else
				 {
				    $qry_for_other_expencses=$qry_for_other_expencses." and other_expenses_amount>0 ";
				 }
				 
						//echo "other_expencses ".$qry_for_other_expencses;
					$sq_for_other_expencses = mysql_query("$qry_for_other_expencses");
					for($b=0;$row_for_other_expencses = mysql_fetch_assoc($sq_for_other_expencses);$b++)
					{				
						$else_for_other_expencses[$b] = $row_for_other_expencses['pccdrr_no'];				
											  
					}							
			}									
		    
		}	 
		else/////////////take amount form main table 
		{
		    $queary=$queary." and 1";
		}
	    //echo " allowanes".$queary;
	}
	else
	{
	   $queary=$queary." and 1";
	}
	
	//echo " q".$queary;
	
	//print_r($for_other_expencses);
	if($type_of_expences == '03' || $allowances_amounts !='all')
	{
	    //$total_form = 0;
		$if_total_sanctioned_amount = 0;
		$if_total_other_receipts = 0;
		$if_net_amount = 0;

		$total_allowances_travelling_amount = 0;
		$total_allowances_food = 0;
		$total_allowances_general_expen = 0;
		$total_number_of_client = 0;
		
		$size_for_other_expencses = sizeof($else_for_other_expencses);///////////for merg in main query
		for($c= 0;$c<$size_for_other_expencses ;$c++)
		{
		  	$queary_temp=$queary." and pccdrr_no='".$else_for_other_expencses[$c]."' and created_by='".$_SESSION['emp_number']."'";	
			//echo "  ".$queary_temp;
			$sq_main_table_search=mysql_query("$queary_temp");	  
			//$res_main_table_search = mysql_fetch_assoc($sq_main_table_search);
			//echo " q1".$queary_temp;
			while($res_main_table_search = mysql_fetch_assoc($sq_main_table_search))
	  		{	  			 
		    $sq_petty_cash_clients = mysql_query("select client_supplier_vendor_name,pccdrr_no from petty_cash_daily_recovery_register_client_name where pccdrr_no='$res_main_table_search[pccdrr_no]'");
			while($row_petty_cash_client = mysql_fetch_assoc($sq_petty_cash_clients))
			{			
			$sq_client_name = mysql_query("select cust_name from customer_master where cust_code='$row_petty_cash_client[client_supplier_vendor_name]'");
			while($row_client_name = mysql_fetch_assoc($sq_client_name))
			{
		    $sq_created_by = mysql_query("select emp_no,emp_name from emp where emp_no = '$res_main_table_search[created_by]'");
	 		$row_created_by = mysql_fetch_assoc($sq_created_by);	
	         echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$res_main_table_search['pccdrr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="50">'.$res_main_table_search['pccdrr_no'].'</td>'.'<td width="180">'.$row_client_name['cust_name'].'</td>'.'<td width="72"><center>'.dateconvert($res_main_table_search['date_of_event']).'</center></td>'.'</center></td><td width="110"><center>'.$res_main_table_search['disallowance_in_travellomg_amount'].'</center></td>'.'<td width="75"><center>'.$res_main_table_search['disallowance_in_food_allowance'].'</center></td>'.'<td width="110"><center>'.$res_main_table_search['disallowance_in_general_expenses'].'</center></td>'.'<td width="65"><center>'.$res_main_table_search['total_other_receipts'].'<td width="112">'.$row_created_by['emp_name'].'</td>'.'<td width="">'.$res_main_table_search['status'].'</td>'.'</tr>';  			 
			 
	
			 }
			 }
			 $if_total_other_receipts +=$res_main_table_search['total_other_receipts'];
			 $if_total_sanctioned_amount +=$res_main_table_search['total_disallowance'];
	
			 $total_allowances_travelling_amount +=$res_main_table_search['disallowance_in_travellomg_amount'];
			 $total_allowances_food +=$res_main_table_search['disallowance_in_food_allowance'];
	         $total_allowances_general_expen +=$res_main_table_search['disallowance_in_general_expenses'];
	    
			}
			
		}	  
		$if_net_amount = $if_total_other_receipts - $if_total_sanctioned_amount ;
	
	echo '<tr><td><center><b>Total</td><td><center><b>'.$size_for_other_expencses.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.'-'.'</center></b></td><td><center><b>'.$total_allowances_travelling_amount.'</center></b></td><td><center><b>'.$total_allowances_food.'</center></b></td><td><center><b>'.$total_allowances_general_expen.'</b></center></td><td><center><b>'.$if_total_other_receipts.'</center></b></td><td><center>-</center></td><td><center>-</center></td></tr>';	
	
	echo "<tr><td colspan='13'><center>Total of sanctioned amount: <b>".$if_total_sanctioned_amount."</b>  Total of other receipts amount: <b>".$if_total_other_receipts."</b>  Net amount: <b>".$if_net_amount."</b></center></td></tr>";			
				

	}
	elseif($client_name!='all')
	{
		$size_for_clients = sizeof($else_for_clients);///////////for merg in main query
		$if_total_sanctioned_amount = 0;
		$if_total_other_receipts = 0;
		$if_net_amount = 0;

		$total_allowances_travelling_amount = 0;
		$total_allowances_food = 0;
		$total_allowances_general_expen = 0;
		$total_number_of_client = 0;
		
		for($e= 0;$e<$size_for_clients ;$e++)
		{
		  	$queary_client=$queary." and pccdrr_no='".$else_for_clients[$e]."'";	
			//echo "  ".$queary_temp;
			$sq_main_table_clients=mysql_query("$queary_client");	  
			//$res_main_table_search = mysql_fetch_assoc($sq_main_table_search);
			//echo " q1".$queary_temp;
			while($res_main_table_search = mysql_fetch_assoc($sq_main_table_clients))
			{
				$sq_client_name = mysql_query("select cust_name from customer_master where cust_code='$client_name'");
				while($row_client_name = mysql_fetch_assoc($sq_client_name))
				{
					$sq_created_by = mysql_query("select emp_no,emp_name from emp where emp_no = '$res_main_table_search[created_by]'");
					$row_created_by = mysql_fetch_assoc($sq_created_by);	
					 echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$res_main_table_search['pccdrr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="50">'.$res_main_table_search['pccdrr_no'].'</td>'.'<td width="180">'.$row_client_name['cust_name'].'</td>'.'<td width="72"><center>'.dateconvert($res_main_table_search['date_of_event']).'</center></td>'.'</center></td><td width="110"><center>'.$res_main_table_search['disallowance_in_travellomg_amount'].'</center></td>'.'<td width="75"><center>'.$res_main_table_search['disallowance_in_food_allowance'].'</center></td>'.'<td width="110"><center>'.$res_main_table_search['disallowance_in_general_expenses'].'</center></td>'.'<td width="65"><center>'.$res_main_table_search['total_other_receipts'].'<td width="112">'.$row_created_by['emp_name'].'</td>'.'<td width="">'.$res_main_table_search['status'].'</td>'.'</tr>'; 
			 $if_total_other_receipts +=$res_main_table_search['total_other_receipts'];
			 $if_total_sanctioned_amount +=$res_main_table_search['total_disallowance'];	
			 $total_allowances_travelling_amount +=$res_main_table_search['disallowance_in_travellomg_amount'];
			 $total_allowances_food +=$res_main_table_search['disallowance_in_food_allowance'];
	         $total_allowances_general_expen +=$res_main_table_search['disallowance_in_general_expenses'];
				}
			}		
				
		}	  
		$if_net_amount = $if_total_other_receipts - $if_total_sanctioned_amount ;
	
	echo '<tr><td><center><b>Total</td><td><center><b>'.$size_for_clients.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.'-'.'</center></b></td><td><center><b>'.$total_allowances_travelling_amount.'</center></b></td><td><center><b>'.$total_allowances_food.'</center></b></td><td><center><b>'.$total_allowances_general_expen.'</b></center></td><td><center><b>'.$if_total_other_receipts.'</center></b></td><td><center>-</center></td><td><center>-</center></td></tr>';	
	
	echo "<tr><td colspan='13'><center>Total of sanctioned amount: <b>".$if_total_sanctioned_amount."</b>  Total of other receipts amount: <b>".$if_total_other_receipts."</b>  Net amount: <b>".$if_net_amount."</b></center></td></tr>";
	
	}
	else
	{   
	   	$if_total_sanctioned_amount = 0;
		$if_total_other_receipts = 0;
		$if_net_amount = 0;

		$total_allowances_travelling_amount = 0;
		$total_allowances_food = 0;
		$total_allowances_general_expen = 0;
		$total_number_of_client = 0;
		$total_form = 0;
	
		$sq_main_table_search=mysql_query("$queary");	
		while($res_main_table_search = mysql_fetch_assoc($sq_main_table_search))
	  	{	 
		    
			$sq_petty_cash_clients = mysql_query("select client_supplier_vendor_name from petty_cash_daily_recovery_register_client_name where pccdrr_no='$res_main_table_search[pccdrr_no]'");
			while($row_petty_cash_client = mysql_fetch_assoc($sq_petty_cash_clients))
			{
			$sq_client_name = mysql_query("select cust_name from customer_master where cust_code='$row_petty_cash_client[client_supplier_vendor_name]'");
			$row_client_name = mysql_fetch_assoc($sq_client_name);
		    $sq_created_by = mysql_query("select emp_no,emp_name from emp where emp_no = '$res_main_table_search[created_by]'");
	 		$row_created_by = mysql_fetch_assoc($sq_created_by);	
	         echo '<tr  onclick="toggle(this)">'.'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$res_main_table_search['pccdrr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="50">'.$res_main_table_search['pccdrr_no'].'</td>'.'<td width="180">'.$row_client_name['cust_name'].'</td>'.'<td width="72"><center>'.dateconvert($res_main_table_search['date_of_event']).'</center></td>'.'</center></td><td width="110"><center>'.$res_main_table_search['disallowance_in_travellomg_amount'].'</center></td>'.'<td width="75"><center>'.$res_main_table_search['disallowance_in_food_allowance'].'</center></td>'.'<td width="110"><center>'.$res_main_table_search['disallowance_in_general_expenses'].'</center></td>'.'<td width="65"><center>'.$res_main_table_search['total_other_receipts'].'<td width="112">'.$row_created_by['emp_name'].'</td>'.'<td width="">'.$res_main_table_search['status'].'</td>'.'</tr>';  			 
			 $total_number_of_client++;
			 
	 	    }
			 $if_total_other_receipts +=$res_main_table_search['total_other_receipts'];
			 $if_total_sanctioned_amount +=$res_main_table_search['total_disallowance'];	
			 $total_allowances_travelling_amount +=$res_main_table_search['disallowance_in_travellomg_amount'];
			 $total_allowances_food +=$res_main_table_search['disallowance_in_food_allowance'];
	         $total_allowances_general_expen +=$res_main_table_search['disallowance_in_general_expenses'];
			 
			$total_form++;
	    }
		$if_net_amount = $if_total_other_receipts - $if_total_sanctioned_amount ;
	echo '<tr><td><center><b>Total</td><td><center><b>'.$total_form.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.'-'.'</center></b></td><td><center><b>'.$total_allowances_travelling_amount.'</center></b></td><td><center><b>'.$total_allowances_food.'</center></b></td><td><center><b>'.$total_allowances_general_expen.'</b></center></td><td><center><b>'.$if_total_other_receipts.'</center></b></td><td><center>-</center></td><td><center>-</center></td></tr>';	
	echo "<tr><td colspan='13'><center>Total of sanctioned amount: <b>".$if_total_sanctioned_amount."</b>  Total of other receipts amount: <b>".$if_total_other_receipts."</b>  Net amount: <b>".$if_net_amount."</b></center></td></tr>";	
	 }
	
	
	//$queary=$queary." and pccdrr_no=".$for_other_expencses."and pccdrr_no=".$for_clients.;
	//print_r($final_array);
		
		




}
		
?>
