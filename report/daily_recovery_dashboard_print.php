<?php

define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=1;


  $pdf->SetFont('Arial','B',12);
  $pdf->Cell(190,6,'Daily Working Register',0,1,'C');
  
  $pdf->Ln(4);
  $pdf->SetFont('Arial','',10);
  $pdf->SetFont('Arial','B',9);
  
$commitment_date=$_POST['txt_commitment_date'];
$client_name=$_POST['cmb_client_name'];
$incentive_percentage=$_POST['cmb_incentive_percentage'];
$amount_outstanding=$_POST['cmb_amount_outstanding'];


$drr_form_status=$_POST['cmb_status'];

$emp_number=$_POST['txt_emp_no_for_report'];
$emp_role=$_POST['txt_emp_role_for_report'];
$date_from=$_POST['cmb_from_date'];
$date_to=$_POST['cmb_to_date'];
//for emp login








/////////////////////////////////////////////////////////////////code for mangement ////////////////////////////////////////////////
if($emp_role == 'Department head' || $emp_role == 'Manager' || $emp_role == 'Admin' ||  $emp_role == 'General Manager')
	{  	
	    $assigned_to=$_POST['cmb_assinged_to'];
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
				$query_for_main_table=$query_for_main_table." and assigned_to='".$assigned_to."'";	
						
			}
			else
			{
				$query_for_main_table=$query_for_main_table." and 1 ";		
			}
			
			////////////////////////Code for created date///////////
			if($date_from!='all' && $date_to!='all')
			{
			
			$query_for_main_table=$query_for_main_table." and date between '".$date_from."' and '".$date_to."'";
            }
			else
			{
			
				$query_for_main_table=$query_for_main_table." and 1 ";		
			}

								
			$sq_for_main_table = mysql_query("$query_for_main_table");
				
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
			
			$pdf->SetWidths(array(60,45,47,40));
		    srand(microtime()*1000000);	
		    $pdf->SetFont('Arial','B',11);
			$pdf->Row1(array('Creation From Date',$date_from,'Creation To Date',$date_to));
			
			$pdf->SetWidths(array(10,50,20,25,25,22,15,25));
		    srand(microtime()*1000000);	
		    $pdf->SetFont('Arial','B',11);
		    $pdf->Row1(array('Sr. No','Client','Amount Outst.','Net Amount','Amount Recov.','Commit. Date','Incen.','Status'));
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
					$sq_client_name = mysql_query("select cust_name,address_1,address_2,address_3,address_4,city,pin_code,state,country,phone_no from customer_master where cust_code='$row[client_supplier_vendor_name]'");
					while($client_name_mangment = mysql_fetch_assoc($sq_client_name))
					{			
						$sq_total_form = mysql_query("select drr_no,status,generic_status,assigned_to,date from daily_recovery_register where drr_no='$row[drr_no]'");
						
						while($row_total_form = mysql_fetch_assoc($sq_total_form))
						{	
						   $sq_assigned_to = mysql_query("select emp_no,emp_name from emp where emp_no = '$row_total_form[assigned_to]'");
	 					   $row_assigned_to = mysql_fetch_assoc($sq_assigned_to);		
						   $pdf->SetWidths(array(195));
						   srand(microtime()*1000000);	
						   $pdf->SetFont('Arial','',9);
						   //$pdf->Row1(array("$task_name"));
						   $pdf->SetWidths(array(10,50,20,25,25,22,15,25));
						   srand(microtime()*1000000);	
						   $pdf->SetFont('Arial','B',9);		 
							if($row_total_form['generic_status']!='')
							{
							$pdf->Row(array($i,$client_name_mangment['cust_name']."\n"."Address : ".$client_name_mangment['address_1'].$client_name_mangment['address_2'].$client_name_mangment['address_3'].$client_name_mangment['address_4'].",".$client_name_mangment['city'].",".$client_name_mangment['pin_code'].",".$client_name_mangment['state'].",".$client_name_mangment['country']."\nPhone Number : ".$client_name_mangment['phone_no'],$row['amount_outstanding'],$row['net_amount'],$row['amount_recovered'],$row['commetment_date'],$row['incentative'],$row_total_form['generic_status']));
														
							}
						 	else
							{
							$pdf->Row(array($i,$client_name_mangment['cust_name']."\n"."Address : ".$client_name_mangment['address_1'].$client_name_mangment['address_2'].$client_name_mangment['address_3'].$client_name_mangment['address_4'].",".$client_name_mangment['city'].",".$client_name_mangment['pin_code'].",".$client_name_mangment['state'].",".$client_name_mangment['country']."\nPhone Number : ".$client_name_mangment['phone_no'],$row['amount_outstanding'],$row['net_amount'],$row['amount_recovered'],$row['commetment_date'],$row['incentative'],$row_total_form['status']));
							}
							$main_tot_form++;	
							$i++;														 
					 	 }						 
					 }
					 $num_of_client++;
					 $tot_amount_recovered += $row['amount_recovered'];                     					 
					 $tot_amount_outstanding += $row['amount_outstanding'];					 
					 $tot_incentative += $row['incentative'];
					 $tot_net_amount += $row['net_amount'];
				  }	 		
					
					
				}				
			//	echo '<tr><td><center><b>Total</td><td><center><b>'.$main_table_total_form.'</center></b></td><td><center><b>'.$num_of_client.'</center></b></td><td><center><b>'.$tot_amount_outstanding.'</center></b></td><td><center><b>'.$tot_net_amount.'</center></b></td><td><center><b>'.$tot_amount_recovered.'</center></b></td><td><center>-</center></td><td><center><b>'.$tot_incentative.'</center></b></td><td><center>-</center></td><td><center>-</center></td><td><center>-</center></td><td><center>-</center></td></tr>';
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
		
			$pdf->SetWidths(array(10,50,20,25,25,22,15,25));
		    srand(microtime()*1000000);	
		    $pdf->SetFont('Arial','B',11);
		    $pdf->Row1(array('Sr. No','Client','Amount Outst.','Net Amount','Amount Recov.','Commit. Date','Incen.','Status'));
	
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
			
			$sq_client_name = mysql_query("select cust_name,address_1,address_2,address_3,address_4,city,pin_code,state,country,phone_no from customer_master where cust_code='$row[client_supplier_vendor_name]'");
			$client_name = mysql_fetch_assoc($sq_client_name);
			
			$sq_total_form = mysql_query("select drr_no,status,generic_status,date,assigned_to from daily_recovery_register where drr_no='$row[drr_no]'");
			
			while($row_total_form = mysql_fetch_assoc($sq_total_form))
			{
			    $sq_assigned_to = mysql_query("select emp_no,emp_name from emp where emp_no = '$row_total_form[assigned_to]'");
	 			$row_assigned_to = mysql_fetch_assoc($sq_assigned_to);
				$pdf->SetWidths(array(195));
			    srand(microtime()*1000000);	
			    $pdf->SetFont('Arial','',9);
			    //$pdf->Row1(array("$task_name"));
			    $pdf->SetWidths(array(10,50,20,25,25,22,15,25));
			    srand(microtime()*1000000);	
			    $pdf->SetFont('Arial','B',9);	
				if($row_total_form['generic_status']!='')
				{
					$pdf->Row(array($i,$client_name['cust_name']."\n"."Address : ".$client_name['address_1'].$client_name['address_2'].$client_name['address_3'].$client_name['address_4'].",".$client_name['city'].",".$client_name['pin_code'].",".$client_name['state'].",".$client_name['country']."\nPhone Number : ".$client_name['phone_no'],$row['amount_outstanding'],$row['net_amount'],$row['amount_recovered'],$row['commetment_date'],$row['incentative'],$row_total_form['generic_status']));
							
				
				}
				 else
				{
				$pdf->Row(array($i,$client_name['cust_name']."\n"."Address : ".$client_name['address_1'].$client_name['address_2'].$client_name['address_3'].$client_name['address_4'].",".$client_name['city'].",".$client_name['pin_code'].",".$client_name['state'].",".$client_name['country']."\nPhone Number : ".$client_name['phone_no'],$row['amount_outstanding'],$row['net_amount'],$row['amount_recovered'],$row['commetment_date'],$row['incentative'],$row_total_form['status']));
				}		 
			}
			    $i++;
				$total_number_of_client++;
				$total_amount_recovered += $row['amount_recovered'];
				$total_amount_outstanding += $row['amount_outstanding'];
				$total_incentative += $row['incentative'];
				$total_net_amount += $row['net_amount'];
		}
				
	//	echo '<tr><td><center><b>Total</td><td><center><b>'.$total_form.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.$total_amount_outstanding.'</center></b></td><td><center><b>'.$total_net_amount.'</center></b></td><td><center><b>'.$total_amount_recovered.'</center></b></td><td><center>-</center></td><td><center><b>'.$total_incentative.'</center></b></td><td><center>-</center></td><td><center>-</center></td><td><center>-</center></td><td><center>-</center></td></tr>';
} //end of without assigned to/status search
	    
	   	   
	   
	   
}// end of management
else   ///////////////////////////////////////////////////////// for employee  //////////////////////////////////////////////////////
{    $assinged_emp_number=$_POST['cmb_assinged_to_report'];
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
	
	//$emp_number=$_POST['txt_emp_no_for_report'];
//$emp_role=$_POST['txt_emp_role_for_report'];
	$query_login_form = "select drr_no,status,generic_status,date,assigned_to from daily_recovery_register where assigned_to='$assinged_emp_number'";
	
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
     
	 $pdf->SetWidths(array(10,50,20,25,25,22,15,25));
	 srand(microtime()*1000000);	
	 $pdf->SetFont('Arial','B',11);
	 $pdf->Row1(array('Sr. No','Client','Amount Outst.','Net Amount','Amount Recov.','Commit. Date','Incen.','Status'));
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
			
			$sq_client_name = mysql_query("select cust_name,address_1,address_2,address_3,address_4,city,pin_code,state,country,phone_no from customer_master where cust_code='$row[client_supplier_vendor_name]'");
			while($client_name1 = mysql_fetch_assoc($sq_client_name))
			{
			   // echo $q ;
			    $sq_assigned_to = mysql_query("select emp_no,emp_name from emp where emp_no = '$temp_form_assigned_to_code[$s]'");
				$pdf->SetWidths(array(195));
		   srand(microtime()*1000000);	
		   $pdf->SetFont('Arial','',9);
		   //$pdf->Row1(array("$task_name"));
		   $pdf->SetWidths(array(10,50,20,25,25,22,15,25));
		   srand(microtime()*1000000);	
		   $pdf->SetFont('Arial','B',9);
		   
	 			$row_assigned_to = mysql_fetch_assoc($sq_assigned_to);
				if($temp_generic_status[$s]!='')
				{							
						$pdf->Row(array($i,$client_name1['cust_name']."\n"."Address : ".$client_name1['address_1'].$client_name1['address_2'].$client_name1['address_3'].$client_name1['address_4'].",".$client_name1['city'].",".$client_name1['pin_code'].",".$client_name1['state'].",".$client_name1['country']."\nPhone Number : ".$client_name1['phone_no'],$row['amount_outstanding'],$row['net_amount'],$row['amount_recovered'],$row['commetment_date'],$row['incentative'],$temp_generic_status[$s]));			
						   
						
		    	}
				else
				{
					$pdf->Row(array($i,$client_name1['cust_name']."\n"."Address : ".$client_name1['address_1'].$client_name1['address_2'].$client_name1['address_3'].$client_name1['address_4'].",".$client_name1['city'].",".$client_name1['pin_code'].",".$client_name1['state'].",".$client_name1['country']."\nPhone Number : ".$client_name1['phone_no'],$row['amount_outstanding'],$row['net_amount'],$row['amount_recovered'],$row['commetment_date'],$row['incentative'],$temp_form_status[$s]));
				}
			}    
			    $i++;
				$total_number_of_client++;
				$total_amount_recovered += $row['amount_recovered'];
				$total_amount_outstanding += $row['amount_outstanding'];
				$total_incentative += $row['incentative'];
				$total_net_amount += $row['net_amount'];
	      }
	}
	
	//$pdf->Row(array($i,$total_number_of_client,"-",$total_amount_outstanding,$total_net_amount,$total_amount_recovered,"-",$total_incentative,"-"));
		//echo '<tr><td><center><b>Total</td><td><center><b>'.$find_total_form.'</center></b></td><td><center><b>'.$total_number_of_client.'</center></b></td><td><center><b>'.$total_amount_outstanding.'</center></b></td><td><center><b>'.$total_net_amount.'</center></b></td><td><center><b>'.$total_amount_recovered.'</center></b></td><td>-</td><td><center><b>'.$total_incentative.'</center></b></td><td>-</td><td>-</td></td><td>-</td><td>-</td></tr>';
}
		
 $pdf->Output();
?>
