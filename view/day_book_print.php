<?php

include('../model/Model.php');
include('get_generic_status_counts.php');
include('get_string_of_array_id_daybook.php');
//include('get_tasks_of_work_in_progress_day_book.php');

$to_date_temp=$_POST['cmb_to_date'];

////////////////////////////for date convert//////////////////
function dateconvert($regis_date) 
{
	if($regis_date=='')
	{
	return $regis_date;
	}
	else
	{
	list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
	$regis_date = "$year/$month/$day";
	return $regis_date;
	}
}

////////////////////////////end for date convert//////////////////

$to_date=dateconvert($to_date_temp);


?>

<center><table border="1" width="750">
<tr><td colspan="12"><center><h3>Daybook For Date <?php echo $to_date_temp; ?> </h3></center></td></tr>
<tr>
<th width="107"></th>
<?php
$dept_sq = mysql_query("select dept_name from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
		echo '<th width="">';
		for ($i=0;$i<strlen($dept_res['dept_name']);$i++)
		{
			echo $dept_res['dept_name'][$i];
			if($i%5==0 && $i!=0)
				echo "<br>";
		}
		echo '</th>';
}
?>
<th width="50">Totals</th>
</tr>
<!-------------------------------Client Token---------------------------------------- -->
<!--'<td width="30">'.'<a href="#bottom" onmouseover="" value='.$row_cust_code['pccdrr_no'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>' -->

<tr style="background-color:#FFCCCC">
<th width="107"><a href="#buttom" onclick="show_main_types('Client Token')" title="Client Token">Client Token</a></th>
<?php
	
	$total_client_token_created=0;	
	$total_client_token_completed=0;	
	$total_client_token_hod=0;	
	$total_client_token_manager=0;	
	$total_client_token_gm=0;	
	$total_client_token_admin=0;		

	$count_of_generic_function_status_client_token = array();
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{	
	    $id_array = array();				   		 
		$table_name = 'client_info'; //////////save table name in variable
		
		///////////////////////////////////////////////////////////created token////////////////////////////////////////////////////
		$id_created_array = array();
		$token_count_pending= 0 ;
		$token_count_pending_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$to_date' and status='Pending'");	
		while($token_count_pending_res = mysql_fetch_assoc($token_count_pending_sq))
		{			
		   array_push($id_created_array ,$token_count_pending_res['token_no']);		
    	   $token_count_pending++;		  
		}	
		$id_created = get_string_of_array_id_daybook($id_created_array);
		///////////////////////////////////////////////////////complete//////////////////////////////////////////////////////////////
		$id_complete_array = array();
		$token_count_complete = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$to_date' and status='Complete'");
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{		
		  array_push($id_complete_array ,$token_count_complete_res['token_no']);
		  $token_count_complete++;
		}
		$id_complete = get_string_of_array_id_daybook($id_complete_array);
		
		//////////////////////////////////////////////////////////display count////////////////////////////////////////////////////////////////
		//'.'Created: '.' '.'Complete: '.'
		echo '<td align="center" width="70"><center><a href="#bottom" title="Client Token Created" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$to_date.'\',\''.'Pending'.'\',\''.'Client Token'.'\',\''.$id_created.'\')">'.$token_count_pending.'</a><br><a href="#bottom" onmouseover="" title="Client Token Completed" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$to_date.'\',\''.'Complete'.'\',\''.'Client Token'.'\',\''.$id_complete.'\')">'.$token_count_complete.'</a>';
		
       ////////////////////////////////////////////////for approve/authorized  status///////////////////////////////////////////////////////////////////
		$count_array = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$to_date' and status='Complete'");		
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{
		$id_array[$count_array] = $token_count_complete_res['token_no'];
		$count_array++;			
		}
	    ////////////////////////////////////////////////////////function call for find count from generic approve///////////////////////////////
		$count_of_generic_function_status_client_token = get_generic_status_counts($table_name,$to_date,$id_array);
	
		
		////////////////////////////////////////////////////////function call for create string from array////////////////////////////////////////
		$id_hod = get_string_of_array_id_daybook($count_of_generic_function_status_client_token[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_function_status_client_token[1]);
		//$id_gm = get_string_of_array_id_daybook($count_of_generic_function_status_client_token[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_function_status_client_token[3]);
		
		//.'HOD: '.'  '.'GM: '.' '.'Admin: '.'  '.'Manager: '.'
		////////////////////////////////////////////////////////to show counts//////////////////////////////////////////////////////////////////
	//	echo '<br><a href="#bottom" onmouseover="" title="Client Token Approved By HOD" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By HOD'.'\',\''.'Client Token'.'\',\''.$id_hod.'\')">'.sizeof($count_of_generic_function_status_client_token[0]).'</a><br><a href="#bottom" onmouseover="" title="Client Token Approved By Manager" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By Manager'.'\',\''.'Client Token'.'\',\''.$id_manager.'\')">'.sizeof($count_of_generic_function_status_client_token[1]).'</a><br><a href="#bottom" onmouseover="" title="Client Token Approved By GM" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By GM'.'\',\''.'Client Token'.'\',\''.$id_gm.'\')">'.sizeof($count_of_generic_function_status_client_token[2]).'</a><br><a href="#bottom" onmouseover="" title="Client Token Authorized By Admin" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$to_date.'\',\''.'Authorized By Admin'.'\',\''.'Client Token'.'\',\''.$id_admin.'\')">'.sizeof($count_of_generic_function_status_client_token[3]).'</a></center></td>'; 
	
		echo '<br><a href="#bottom" onmouseover="" title="Client Token Approved By HOD" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By HOD'.'\',\''.'Client Token'.'\',\''.$id_hod.'\')">'.sizeof($count_of_generic_function_status_client_token[0]).'</a><br><a href="#bottom" onmouseover="" title="Client Token Approved By Manager" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By Manager'.'\',\''.'Client Token'.'\',\''.$id_manager.'\')">'.sizeof($count_of_generic_function_status_client_token[1]).'</a></center></td>'; 
	///////////////////////////////////////////give total of dept wise/////////////////////////////////////////////		
		$total_client_token_created += $token_count_pending;
		$total_client_token_completed += $token_count_complete;
		$total_client_token_hod += sizeof($count_of_generic_function_status_client_token[0]);
		$total_client_token_manager += sizeof($count_of_generic_function_status_client_token[1]);
		//$total_client_token_gm += sizeof($count_of_generic_function_status_client_token[2]);
		//$total_client_token_admin += sizeof($count_of_generic_function_status_client_token[3]);
			
	}
	/////////////////////////////////////////show all row wise total//////////////////////////////////////////////////
   echo '<td>Created: '.$total_client_token_created.'<br>Completed.:'.$total_client_token_completed.'<br>HOD:'.$total_client_token_hod.'<br>Manager.:'.$total_client_token_manager.'</td>';	
?>
</tr>
<!-------------------------------Memo---------------------------------------- -->
<tr>
<!--<th>Memo</th> -->
<th><a href="#buttom" onclick="show_main_types('Memo')" title="Memo">Memo</a></th>
<?php

$total_memo_count=0;
$total_memo_completed=0;
$total_memo_approve=0;
$total_memo_authorized=0;

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{ 
        $table_name = 'memo_details';
		$memo_count = 0 ;
		$id_memo_array = array();       
        $id_memo_completed_array = array();
        $id_memo_approve_array = array();
        $id_memo_authorized_array = array();
        $memo_completed= 0 ;
        //$memo_approve=0;
        //$memo_authorized= 0 ;
        
		$memo_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and issued_date='$to_date' and status='Created'");
		
		while($memo_res = mysql_fetch_assoc($memo_sq))
		{		
		  array_push($id_memo_array ,$memo_res['memo_code']);
		  $memo_count++;
		}

        $id_memo = get_string_of_array_id_daybook($id_memo_array);
       /////////////////////////////////code for Memo Completed//////////////////////////////////////////////
        $memo_completed_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and completed_date='$to_date' and status='Completed'");
		while($memo_completed_res = mysql_fetch_assoc($memo_completed_sq))
		{
     		
		    array_push($id_memo_completed_array ,$memo_completed_res['memo_code']);
			$memo_completed++;
		}
		$id_memo_completed = get_string_of_array_id_daybook($id_memo_completed_array);	
	     
         ///////////////////////////////////Code For Approve /////////////////////////
        /*$memo_approve_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and approved_date='$to_date' and status='Approved'");
			while($memo_approve_res = mysql_fetch_assoc($memo_approve_sq ))
			{		
              
			  array_push($id_memo_approve_array ,$memo_approve_res['memo_code']);
			  $memo_approve++;
			}
			$id_memo_approve = get_string_of_array_id_daybook($id_memo_approve_array);
           
              //////////////////////////////Code For Memo Authorized/////////////////////////
         $memo_authorized_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and authorized_date='$to_date' and status='Authorized'");
			while($memo_authorized_res = mysql_fetch_assoc($memo_authorized_sq ))
			{
              		
			  array_push($id_memo_authorized_array ,$memo_authorized_res['memo_code']);
			  $memo_authorized++;
			}
			$id_memo_authorized = get_string_of_array_id_daybook($id_memo_authorized_array);*/
		echo '<td align="center" width="70"><center><a href="#bottom" title="Memo Created" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$to_date.'\',\''.'Created'.'\',\''.'Memo'.'\',\''.$id_memo.'\')">'.$memo_count.'</a></center>
              '.'<a href="#bottom" onmouseover="" title="Memo Completed" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$to_date.'\',\''.'Completed'.'\',\''.'Memo'.'\',\''.$id_memo_completed.'\')">'.'<center>'.$memo_completed.'</center>'.'</a></td>';	
		
        $total_memo_count += $memo_count;
        $total_memo_completed += $memo_completed;
        //$total_memo_approve += $memo_approve;
        //$total_memo_authorized += $memo_authorized;
}       

		echo '<td>'.'Created '.$total_memo_count.'.'.'<br>Completed:'.$total_memo_completed.'</td>';
	
?>
</tr>
<!-------------------------------Courier Inward---------------------------------------- -->
<tr style="background-color:#FFCCCC">
<!--<th>Courier Inward</th> -->
<th><a href="#buttom" onclick="show_main_types('Courier Inward')"  title="Courier Inward">Courier Inward</a></th>
<?php

//$total_coutier_inward_count=0;
$total_coutier_inward_received_dept=0;
$total_coutier_inward_acknowledge_dept=0;
//$total_coutier_inward_approve_dept=0;
//$total_coutier_inward_authorized_dept=0;	

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        
        
        /////////////////////////////////////////////////Code For//////////////////////////////////////  
            $total_coutier_inward_received=0;
			$total_coutier_inward_acknowledge=0;
			$total_coutier_inward_approve=0;
			$total_coutier_inward_authorized=0;	
            $id_coutier_inward_received_array = array();
            $id_coutier_inward_acknowledge_array = array();
            $id_coutier_inward_approve_array = array();
            $id_coutier_inward_authorized_array = array();

	        $table_name = "courier_inword";
			$courier_inward_received_count=0;
            $courier_inward_acknowledge_count=0;
            //$courier_inward_approve_count=0;
            //$courier_inward_authorized_count=0;

	        $emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
			while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
			{
			$courier_inward_received_sq = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and recieved_date='$to_date' and status='Recieved'");
			while($courier_inward_received = mysql_fetch_assoc($courier_inward_received_sq))
			{
            array_push($id_coutier_inward_received_array ,$courier_inward_received['courier_code']);
           	$courier_inward_received_count++;
            }
             
            $id_courier_inward_received = get_string_of_array_id_daybook($id_coutier_inward_received_array);
            
			$courier_inward_acknowledge_sq = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and acknowledge_date='$to_date' and status='Acknowledged'");
			while($courier_inward_acknowledge = mysql_fetch_assoc($courier_inward_acknowledge_sq))
			{
             array_push($id_coutier_inward_acknowledge_array ,$courier_inward_acknowledge['courier_code']);
             $courier_inward_acknowledge_count++;
            }

            $id_courier_inward_acknowledge = get_string_of_array_id_daybook($id_coutier_inward_acknowledge_array);	

			/*$courier_inward_approve_sq = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and approved_date='$to_date' and status='Approved'");
			while($courier_inward_approve = mysql_fetch_assoc($courier_inward_approve_sq))
			{
            array_push($id_coutier_inward_approve_array ,$courier_inward_approve['courier_code']);
            $courier_inward_approve_count++;
            }
            $id_courier_inward_approve = get_string_of_array_id_daybook($id_coutier_inward_approve_array);

			$courier_inward_authorized_sq = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and authorized_date='$to_date' and status='Authorize'");
			while($courier_inward_authorized = mysql_fetch_assoc($courier_inward_authorized_sq))
			{
            array_push($id_coutier_inward_authorized_array ,$courier_inward_authorized['courier_code']);
             $courier_inward_authorized_count++; 
            }
            $id_courier_inward_authorized = get_string_of_array_id_daybook($id_coutier_inward_authorized_array);*/	

			$total_coutier_inward_received += $courier_inward_received_count;
			$total_coutier_inward_acknowledge += $courier_inward_acknowledge_count;
			//$total_coutier_inward_approve += $courier_inward_approve_count;
			//$total_coutier_inward_authorized += $courier_inward_authorized_count;
			
			}
             
            
             
		 echo '<td>'.'<a href="#bottom" onmouseover="" title="Courier Inward: Received " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Inward\',\''.$table_name.'\',\''.$to_date.'\',\''.'Recieved'.'\',\''.'Courier Inward'.'\',\''.$id_courier_inward_received.'\')">'.'<center>'.$courier_inward_received_count.'</center>'.'</a>
		
		'.'<a href="#bottom" onmouseover="" title="Courier Inward: Acknowledged " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Inward\',\''.$table_name.'\',\''.$to_date.'\',\''.'Acknowledged'.'\',\''.'Courier Inward'.'\',\''.$id_courier_inward_acknowledge.'\')">'.'<center>'.$courier_inward_acknowledge_count.'</center>'.'</a></a></td>';		
		
		/*$total_coutier_inward_received_dept += $total_coutier_inward_received;
		$total_coutier_inward_acknowledge_dept += $total_coutier_inward_acknowledge;
		$total_coutier_inward_approve_dept += $total_coutier_inward_approve;
		$total_coutier_inward_authorized_dept += $total_coutier_inward_authorized;*/
		
		$total_coutier_inward_received_dept += $courier_inward_received_count;
		$total_coutier_inward_acknowledge_dept += $courier_inward_acknowledge_count;
		//$total_coutier_inward_approve_dept += $courier_inward_approve_count;
		//$total_coutier_inward_authorized_dept += $courier_inward_authorized_count;
		

        //////////////////////////////////////////////////////////////////////////////////////////////
		
}
		echo '<td>'.'Received: '.$total_coutier_inward_received_dept.'<br>'.
              'Acked: '.$total_coutier_inward_acknowledge_dept.'<br>'.'</td>';
			  		
?>
</tr>
<!-------------------------------Courier Outward---------------------------------------- -->
<tr>
<!--<th>Courier Outward</th> -->
<th><a href="#buttom" onclick="show_main_types('Courier Outward')" title="Courier Outward">Courier Outward</a></th>
<?php

$total_coutier_inward_count=0;
$total_coutier_outward_created_dept=0;
//$total_coutier_outward_approved_dept=0;
//$total_coutier_outward_authorized_dept=0;
$total_coutier_outward_dispatched_dept=0;	
$total_coutier_outward_delivered_dept=0;

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        
            $total_coutier_outward_created=0;
			//$total_coutier_outward_approved=0;
			//$total_coutier_outward_authorized=0;
			$total_coutier_outward_dispatched=0;
	        $total_coutier_outward_delivered=0;

            $id_coutier_outward_created_array = array();
            //$id_coutier_outward_approved_array = array();
           // $id_coutier_outward_authorized_array = array();
            $id_coutier_outward_dispatched_array = array(); 
            $id_coutier_outward_delivered_array = array();

	        $table_name = "courier_details";
			$courier_outward_created_count=0;
            //$courier_outward_approved_count=0;
            //$courier_outward_authorized_count=0;
            $courier_outward_dispatched_count=0;
            $courier_outward_delivered_count=0;

	        
			//$courier_outward_created_count = mysql_fetch_assoc(mysql_query("select count(*) from courier_details where created_by_department='$dept_res[dept_no]' and created_date='$to_date' and status='Created'"));
            $courier_outward_created_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and created_date='$to_date' and status='Created'");
			while($courier_outward_created = mysql_fetch_assoc($courier_outward_created_sq))
			{
            array_push($id_coutier_outward_created_array ,$courier_outward_created['courier_code']);
           	$courier_outward_created_count++;
            }
             
            $id_courier_outward_created = get_string_of_array_id_daybook($id_coutier_outward_created_array);
            
            //$courier_outward_approved_count = mysql_fetch_assoc(mysql_query("select count(*) from courier_details where created_by_department='$dept_res[dept_no]' and created_date='$to_date' and status='Approved'"));
			/*$courier_outward_approved_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and approved_date='$to_date' and status='Approved'");
			while($courier_outward_approved = mysql_fetch_assoc($courier_outward_approved_sq))
			{
             array_push($id_coutier_outward_approved_array ,$courier_outward_approved['courier_code']);
             $courier_outward_approved_count++;
            }

            $id_courier_outward_approved = get_string_of_array_id_daybook($id_coutier_outward_approved_array);	

            //$courier_outward_authorized_count = mysql_fetch_assoc(mysql_query("select count(*) from courier_details where created_by_department='$dept_res[dept_no]' and created_date='$to_date' and status='Authorized'"));
			$courier_outward_authorized_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and authorized_date='$to_date' and status='Authorized'");
			while($courier_outward_authorized = mysql_fetch_assoc($courier_outward_authorized_sq))
			{
            array_push($id_coutier_outward_authorized_array ,$courier_outward_authorized['courier_code']);
            $courier_outward_authorized_count++;
            }
            $id_courier_outward_authorized = get_string_of_array_id_daybook($id_coutier_outward_authorized_array);*/

            //$courier_outward_dispatched_count = mysql_fetch_assoc(mysql_query("select count(*) from courier_details where created_by_department='$dept_res[dept_no]' and created_date='$to_date' and status='Dispatched'"));
			$courier_outward_dispatched_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and dispatched_on='$to_date' and status='Dispatched'");
			while($courier_outward_dispatched = mysql_fetch_assoc($courier_outward_dispatched_sq))
			{
            array_push($id_coutier_outward_dispatched_array ,$courier_outward_dispatched['courier_code']);
             $courier_outward_dispatched_count++; 
            }
            $id_courier_outward_dispatched = get_string_of_array_id_daybook($id_coutier_outward_dispatched_array);	
            
            //$courier_outward_delivered_count = mysql_fetch_assoc(mysql_query("select count(*) from courier_details where created_by_department='$dept_res[dept_no]' and created_date='$to_date' and status='Delivered'"));
            $courier_outward_delivered_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and delivered_date='$to_date' and status='Delivered'");
			while($courier_outward_delivered = mysql_fetch_assoc($courier_outward_delivered_sq))
			{
            array_push($id_coutier_outward_delivered_array ,$courier_outward_delivered['courier_code']);
             $courier_outward_delivered_count++; 
            }
            $id_courier_outward_delivered = get_string_of_array_id_daybook($id_coutier_outward_delivered_array);	

			$total_coutier_outward_created += $courier_outward_created_count;
			//$total_coutier_outward_approved += $courier_outward_approved_count;
			//$total_coutier_outward_authorized += $courier_outward_authorized_count;
			$total_coutier_outward_dispatched += $courier_outward_dispatched_count;
			$total_coutier_outward_delivered +=  $courier_outward_delivered_count;         
            
             
		 echo '<td>'.'<a href="#bottom" onmouseover="" title="Courier Outward: Created " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Outward\',\''.$table_name.'\',\''.$to_date.'\',\''.'Created'.'\',\''.'Courier Outward'.'\',\''.$id_courier_outward_created.'\')">'.'<center>'.$courier_outward_created_count.'</center>'.'</a>
		
		'.'<a href="#bottom" onmouseover="" title="Courier Outward: Dispatched " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Outward\',\''.$table_name.'\',\''.$to_date.'\',\''.'Dispatched'.'\',\''.'Courier Outward'.'\',\''.$id_courier_outward_dispatched.'\')">'.'<center>'.$courier_outward_dispatched_count.'</center>'.'</a>

        '.'<a href="#bottom" onmouseover="" title="Courier Outward: Delivered " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Outward\',\''.$table_name.'\',\''.$to_date.'\',\''.'Delivered'.'\',\''.'Courier Outward'.'\',\''.$id_courier_outward_delivered.'\')">'.'<center>'. $courier_outward_delivered_count.'</center>'.'</a></td>';		
		
		$total_coutier_outward_created_dept += $total_coutier_outward_created;
      
		//$total_coutier_outward_approved_dept += $total_coutier_outward_approved;
		//$total_coutier_outward_authorized_dept += $total_coutier_outward_authorized;
		$total_coutier_outward_dispatched_dept += $total_coutier_outward_dispatched;
        $total_coutier_outward_delivered_dept += $total_coutier_outward_delivered;

        //////////////////////////////////////////////////////////////////////////////////////////////
		
}
		echo '<td>'.'Created: '.$total_coutier_outward_created_dept.'<br>'.              
              'Dispatched: '.$total_coutier_outward_dispatched_dept.'<br>'.
              'Delivered: '.$total_coutier_outward_delivered_dept.'<br>'.'</td>';	

	
?>
</tr>
<!-------------------------------Forms---------------------------------------- -->
<tr style="background-color:#FFCCCC">
<th><a href="#buttom" onclick="show_main_types('Forms')" title="Forms">Forms</a></th>
<?php
$total_form_count = 0;	
$total_form=0;
$count =0;
$for_dept_no = array();
$for_forms_tables = array();
//$total_form_count_dept_wise = array();

$get_form_table = mysql_query("select distinct(tasks.table_name),dept.dept_no from tasks,dept where tasks.type='form' and tasks.dept_no=dept.dept_no order by dept.dept_no");

while($res_table_name = mysql_fetch_assoc($get_form_table))
{
//echo $res_table_name['table_name'];
$dept_no_tasks = $res_table_name['dept_no'];
$table_name = $res_table_name['table_name'];
		$sq_forms_table = mysql_fetch_assoc(mysql_query("select count(*) from $table_name where date='$to_date'"));// form_status='Complete' and 
		//echo $table_name."-".$sq_forms_table['count(*)'];
		$total_form_count +=$sq_forms_table['count(*)'];
		//echo $dept_no_tasks;		
		$for_dept_no[$count] = $dept_no_tasks ;
		$for_forms_tables[$count] = $table_name ;	
		$count++;		
}
//echo "total form count".$total_form_count;
$size_of_array = sizeof($for_dept_no);
//echo "size".$size_of_array;

  $total_form_count_roc = 0;
  $total_form_count_exce =0 ;
  $total_form_count_ow =0 ;
  $total_form_count_vat =0 ;
  $total_form_count_admin =0 ;
  $total_form_count_acc =0 ;
  $total_form_count_tax =0 ;
  $total_form_count_dept_aud =0 ;
  $total_form_count_allie =0 ;
  $total_form_count_tax =0 ;
  $total_form_count_dept_aud =0 ;
  $total_form_count_allie =0 ;
  $total_form_count_mang =0 ;
  
for($i=0;$i<$size_of_array;$i++)
{    
	$dept_sq = mysql_query("select dept_no from dept where dept_no='$for_dept_no[$i]'");	
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{  	  
	 
		 if($dept_res['dept_no']=='D10')
		 {	
		  	  
		  $sq_forms_table = mysql_fetch_assoc(mysql_query("select count(*) from $for_forms_tables[$i] where date='$to_date'"));
		 // echo " ".$for_forms_tables[$i].'-'.$dept_res['dept_no'].'-'.$sq_forms_table['count(*)'];
		  $total_form_count_roc +=$sq_forms_table['count(*)'];
		 // echo '<th><center>'.'roc'.$total_form_count_roc.'&nbsp;&nbsp;</center></th>';
		 }
		 elseif($dept_res['dept_no']=='D9')
		 {
		  
		 $sq_forms_table = mysql_fetch_assoc(mysql_query("select count(*) from $for_forms_tables[$i] where date='$to_date'"));
		 //echo " ".$for_forms_tables[$i].'-'.$dept_res['dept_no'].'-'.$sq_forms_table['count(*)'];
		 $total_form_count_exce +=$sq_forms_table['count(*)'];		 
		 }
		 /*elseif($dept_res['dept_no']=='D8')
		 {
		  $total_form_count_ow =0 ;
		  $total_form_count_ow +=$sq_forms_table['count(*)'];
		  //echo '<th><center>'.'other work'.$total_form_count_ow.'&nbsp;&nbsp;</center></th>';
		 }*/
		 elseif($dept_res['dept_no']=='D7')
		 {		 
		  $sq_forms_table = mysql_fetch_assoc(mysql_query("select count(*) from $for_forms_tables[$i] where date='$to_date'"));
		  
		  //echo " ".$for_forms_tables[$i].'-'.$dept_res['dept_no'].'-'.$sq_forms_table['count(*)'];		  
		  $total_form_count_vat +=$sq_forms_table['count(*)'];		  
		 }
		 /*elseif($dept_res['dept_no']=='D6')
		 {
		  $total_form_count_admin =0 ;
		  $total_form_count_admin +=$sq_forms_table['count(*)'];
		  //echo '<th><center>'.'admin'.$total_form_count_admin.'&nbsp;&nbsp;</center></th>';
		 }*/
		 elseif($dept_res['dept_no']=='D5')
		 {		  
		 $sq_forms_table = mysql_fetch_assoc(mysql_query("select count(*) from $for_forms_tables[$i] where date='$to_date'"));
	//	  echo " ".$for_forms_tables[$i].'-'.$dept_res['dept_no'].'-'.$sq_forms_table['count(*)'];
		  $total_form_count_acc +=$sq_forms_table['count(*)'];
		 }
		 elseif($dept_res['dept_no']=='D4')
		 {		 
		 $sq_forms_table = mysql_fetch_assoc(mysql_query("select count(*) from $for_forms_tables[$i] where date='$to_date'"));
		  //echo " ".$for_forms_tables[$i].'-'.$dept_res['dept_no'].'-'.$sq_forms_table['count(*)'];
		 $total_form_count_tax +=$sq_forms_table['count(*)'];
		  
		 }
		 /*elseif($dept_res['dept_no']=='D3')
		 {		
		 $sq_forms_table = mysql_fetch_assoc(mysql_query("select count(*) from $for_forms_tables[$i] where date='$to_date'"));
		 $total_form_count_dept_aud +=$sq_forms_table['count(*)'];
		 //  echo " ".$for_forms_tables[$i].'-'.$dept_res['dept_no'].'-'.$sq_forms_table['count(*)'];		 
		 }*/
		 elseif($dept_res['dept_no']=='D2')
		 {	
		 $sq_forms_table = mysql_fetch_assoc(mysql_query("select count(*) from $for_forms_tables[$i] where date='$to_date'"));
		 $total_form_count_allie +=$sq_forms_table['count(*)'];
		 //echo "select count(*) from $for_forms_tables[$i] where date='$to_date'";
		// echo " ".$for_forms_tables[$i].'-'.$dept_res['dept_no'].'-'.$sq_forms_table['count(*)'];		  
		 }
		 /*elseif($dept_res['dept_no']=='D1')
		 {
		  $total_form_count_mang =0 ;
		  $total_form_count_mang +=$sq_forms_table['count(*)'];
		  //echo '<th><center>'.'mang'.$total_form_count_mang.'&nbsp;&nbsp;</center></th>';
		 }*/	
			
    }	
}
echo '<td><center>'.''.'-'.'</center></td>'; 
echo '<td><center>'.$total_form_count_roc.'</center></td>';
echo '<td><center>'.$total_form_count_allie.'</center></td>';
echo '<td><center>'.''.'-'.'</center></td>';
echo '<td><center>'.$total_form_count_tax.'</center></td>';
echo '<td><center>'.$total_form_count_acc.'</center></td>';
echo '<td><center>'.''.'-'.'</center></td>';
echo '<td><center>'.$total_form_count_vat.'</center></td>';		 
echo '<td><center>'.''.'-'.'</center></td>';
echo '<td><center>'.$total_form_count_exce.'</center></td>';	
echo '<td>Total: '.$total_form_count.'</td>';
		
?>
</tr>
<!-------------------------------------Timesheet------------------------------------------->
<tr>
<th><a href="#buttom" onclick="show_main_types('Timesheet')" title="Timesheet">Timesheet</a></th>
<?php

$total_created_timesheet = 0;
$total_completed_timesheet = 0;
$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{  	
	$created_timesheet=0;
	$completed_timesheet=0;
	$id_timesheet_created_array = array();
	$id_timesheet_completed_array = array();		
	
	$sq_created_timesheet = mysql_query("select timesheet_id from daily_timesheet_entry where dept_no='$dept_res[dept_no]' and date='$to_date' and status='Created'");
	while($res_created_timesheet = mysql_fetch_assoc($sq_created_timesheet))
	{
	array_push($id_timesheet_created_array ,$res_created_timesheet['timesheet_id']);
	$created_timesheet++;
	}
	$id_timesheet_created_string = get_string_of_array_id_daybook($id_timesheet_created_array);	
	
	/////////////////////////////////////////////////////////code for completed timesheet///////////////////////////////////////////
	
	$sq_completed_timesheet = mysql_query("select timesheet_id from daily_timesheet_entry where dept_no='$dept_res[dept_no]' and date='$to_date' and status!='Created'");
	while($res_completed_timesheet = mysql_fetch_assoc($sq_completed_timesheet))
	{
	array_push($id_timesheet_completed_array ,$res_completed_timesheet['timesheet_id']);
	$completed_timesheet++;
	}
	
	$id_timesheet_completed_string = get_string_of_array_id_daybook($id_timesheet_completed_array);	 
	
	/////////////////////////////////////////////////////////code for show counts///////////////////////////////////////////
	echo '<td align="center" width="70"><center><a href="#bottom" title="Timesheet: Created" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Timesheet\',\''.$table_name.'\',\''.$to_date.'\',\''.'Created'.'\',\''.'Timesheet'.'\',\''.$id_timesheet_created_string.'\')">'.$created_timesheet.'</a><br><a href="#bottom" onmouseover="" title="Timesheet: Completed" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Timesheet\',\''.$table_name.'\',\''.$to_date.'\',\''.'Completed'.'\',\''.'Timesheet'.'\',\''.$id_timesheet_completed_string.'\')">'.$completed_timesheet.'</a></center></td>';
	$total_created_timesheet +=$created_timesheet;
	$total_completed_timesheet +=$completed_timesheet;
}
		echo '<td>Created: '.$total_created_timesheet.'<br>Completed: '.$total_completed_timesheet.'</td>';
?>
</tr>


<!-------------------------------Tasks------------------------------------------>
<!--tr style="background-color:#FFCCCC">
<th><a href="#buttom" onclick="show_main_types('Tasks')" title="Tasks">Tasks</a></th-->


<?php
/*$total_tasks_created=0;
$total_tasks_work_in_progress=0;
$total_tasks_completed=0;
$total_tasks_hod=0;
$total_tasks_manager=0;
$total_tasks_gm=0;
$total_tasks_admin=0;
$dept_sq = mysql_query("select dept_no from dept order by dept_no");// where dept_no='D4'
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        $table_name='task_master';
		$total_created_deptwise_tasks=0;
		$total_work_in_progress_deptwise_tasks=0;
		$total_completed_deptwise_tasks=0;
		
		$total_hod_deptwise_tasks=0;
		$total_manager_deptwise_tasks=0;
		$total_gm_deptwise_tasks=0;
		$total_admin_deptwise_tasks=0;	
			
		$id_tasks_created_array = array();
		$id_tasks_work_in_progress_array = array();
		$work_in_progress_array = array();
		$id_tasks_completed_array = array();
		$id_tasks_generic_status_array = array();
		
		$sq_task_dept_no = mysql_query("select task_id from tasks where dept_no='$dept_res[dept_no]'");
		while($res_task_dept_no = mysql_fetch_assoc($sq_task_dept_no))
		{
			//////////////////////////////////////////////////////////////task created///////////////////////////////////////////////
			$sq_created_tasks = mysql_query("select task_id from task_master where task_status='Created' and task_id_from_tasks='$res_task_dept_no[task_id]' and created_date='$to_date'");
			//echo "select task_id from task_master where task_status='Created' and task_id_from_tasks='$res_task_dept_no[task_id]' and created_date='$to_date'";
			while($res_created_tasks = mysql_fetch_assoc($sq_created_tasks))
			{
				array_push($id_tasks_created_array ,$res_created_tasks['task_id']);		
				$total_created_deptwise_tasks++;	
			}
			
			$id_tasks_created_string = get_string_of_array_id_daybook($id_tasks_created_array);
			
			//////////////////////////////////////////////////////////////task of work in progress///////////////////////////////////////////////
			//$sq_work_in_progress_tasks = mysql_query("select task_id from task_master where task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted' and task_status!='All Processes Complete' and task_id_from_tasks='$res_task_dept_no[task_id]'");
			//while($res_work_in_progress_tasks = mysql_fetch_assoc($sq_work_in_progress_tasks))
			//{
			//	array_push($id_tasks_work_in_progress_array ,$res_work_in_progress_tasks['task_id']);		
				//$total_work_in_progress_deptwise_tasks++;
			//}
			
			//$work_in_progress_array = get_tasks_of_work_in_progress_day_book($table_name,$to_date,$id_tasks_work_in_progress_array);	
			//print_r($id_tasks_work_in_progress_array);
			//$total_work_in_progress_deptwise_tasks = sizeof($work_in_progress_array);
			//$total_work_in_progress_deptwise_tasks = 2;
			
			//$id_tasks_work_in_progress_string = get_string_of_array_id_daybook($work_in_progress_array);			
			$id_tasks_work_in_progress_string = '';
			
			//////////////////////////////////////////////////////////////task of completed///////////////////////////////////////////////
			$sq_completed_tasks = mysql_query("select task_id from task_master where task_status='Completed' and task_id_from_tasks='$res_task_dept_no[task_id]' and actual_end_date='$to_date'");
			while($res_completed_tasks = mysql_fetch_assoc($sq_completed_tasks))
			{
				array_push($id_tasks_completed_array ,$res_completed_tasks['task_id']);		
				$total_completed_deptwise_tasks++;	
			}
			
			$id_tasks_completed_string = get_string_of_array_id_daybook($id_tasks_completed_array);
			////////////////////////////////////////////////////////tasks of generic status///////////////////////////////////////////////
			
			$sq_generic_status_tasks = mysql_query("select task_id from task_master where task_status='Completed' and task_id_from_tasks='$res_task_dept_no[task_id]'");
			while($res_generic_status_tasks = mysql_fetch_assoc($sq_generic_status_tasks))
			{
				array_push($id_tasks_generic_status_array ,$res_generic_status_tasks['task_id']);						
			}
			
			$count_of_generic_function_status_tasks = get_generic_status_counts($table_name,$to_date,$id_tasks_generic_status_array);
			
			//print_r($count_of_generic_function_status_tasks[0]);
			$total_hod_deptwise_tasks = sizeof($count_of_generic_function_status_tasks[0]);
			$total_manager_deptwise_tasks = sizeof($count_of_generic_function_status_tasks[1]);
			$total_gm_deptwise_tasks = sizeof($count_of_generic_function_status_tasks[2]);
			$total_admin_deptwise_tasks = sizeof($count_of_generic_function_status_tasks[3]);
		
			$id_tasks_hod_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks[0]);
			$id_tasks_manager_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks[1]);
			$id_tasks_gm_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks[2]);
			$id_tasks_admin_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks[3]);	
			
			//if($total_work_in_progress_deptwise_tasks!=0)
			//{
			//	echo "size.".$total_work_in_progress_deptwise_tasks;
			//}		
		
		}
		$total_tasks_created += $total_created_deptwise_tasks;
		$total_tasks_work_in_progress += $total_work_in_progress_deptwise_tasks;
		$total_tasks_completed += $total_completed_deptwise_tasks;
		$total_tasks_hod += $total_hod_deptwise_tasks;
		$total_tasks_manager += $total_manager_deptwise_tasks;
		$total_tasks_gm += $total_gm_deptwise_tasks;
		$total_tasks_admin += $total_admin_deptwise_tasks;
		
		echo '<td><center>'.'<a href="#bottom" title="Created: Tasks" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Created'.'\',\'Tasks\',\''.$id_tasks_created_string.'\')">'.$total_created_deptwise_tasks.'</a>';		 
		 
		 echo '<br>'.'<a href="#bottom" title="Work In Progress: Tasks" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Work in progress'.'\',\'Tasks\',\''.$id_tasks_work_in_progress_string.'\')">'.$total_work_in_progress_deptwise_tasks.'</a>';		 
		 	
		 echo '<br>'.'<a href="#bottom" title="Completed: Tasks" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Completed'.'\',\'Tasks\',\''.$id_tasks_completed_string.'\')">'.$total_completed_deptwise_tasks.'</a>';
		 
		echo '<br>'.'<a href="#bottom" title="Approved By HOD: Tasks" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By HOD'.'\',\'Tasks\',\''.$id_tasks_hod_string.'\')">'.$total_hod_deptwise_tasks.'</a>';	
		 
		echo '<br>'.'<a href="#bottom" title="Approved By Manager: Tasks" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By Manager'.'\',\'Tasks\',\''.$id_tasks_manager_string.'\')">'.$total_manager_deptwise_tasks.'</a>';	
		 
		  echo '<br>'.'<a href="#bottom" title="Approved By GM: Tasks" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By GM'.'\',\'Tasks\',\''.$id_tasks_gm_string.'\')">'.$total_gm_deptwise_tasks.'</a>';	
		 
		 echo '<br>'.'<a href="#bottom" title="Authorized By Admin: Tasks" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$to_date.'\',\''.'Authorized By Admin'.'\',\'Tasks\',\''.$id_tasks_admin_string.'\')">'.$total_admin_deptwise_tasks.'</a></center></td>';
		 
}
		//echo '<th><center>'.$total_tasks.'&nbsp;&nbsp;</center></th>';	
		echo '<td>Created: '.$total_tasks_created.'<br>WIP: '.$total_tasks_work_in_progress.'<br>Completed.: '.$total_tasks_completed.'<br>HOD: '.$total_tasks_hod.'<br>Manager.: '.$total_tasks_manager.'<br>GM: '.$total_tasks_gm.'<br>Admin: '.$total_tasks_admin.'</td>';	*/
		
?>
<!--/tr-->

<tr style="background-color:#FFCCCC">
<!-------------------------------Inward Record---------------------------------------- -->

<th><a href="#buttom" onclick="show_main_types('Inward Record')" title="Inward Record">Inward Record</a></th>
<?php

$total_inward_record_prepared=0;
$total_inward_record_posted=0;
//$total_inward_record_approved_hod=0;
//$total_inward_record_approved_manager=0;
//$total_inward_record_approved_gm=0;
//$total_inward_record_authorized=0;

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        $table_name='inward_record';
		$total_inward_record_prepared_count=0;
		$total_inward_record_posted_count=0;
		/*$total_inward_record_approved_hod_count=0;
		$total_inward_record_approved_manager_count=0;
		$total_inward_record_approved_gm_count=0;
		$total_inward_record_authorized_count=0;*/
		$id_inward_prepared_array=array();
		$id_inward_posted_array=array();
		/*$id_inward_approved_hod_array=array();
		$id_inward_approved_manager_array=array();
		$id_inward_approved_gm_array=array();
		$id_inward_authorized_array=array();*/
		
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
			{
			
			//////////////////////////////////////Prepared///////////////////////////////////////////		
			$inward_prepared_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$to_date' and status=''");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_prepared_record_res= mysql_fetch_assoc($inward_prepared_record))
					{
					array_push($id_inward_prepared_array ,$inward_prepared_record_res['inward_no']);		
    	            $total_inward_record_prepared_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_prepared = get_string_of_array_id_daybook($id_inward_prepared_array);
					
			////////////////////////////////////////Posted////////////////////////////////////////////////
			$inward_posted_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$to_date' and status='Posted' and generic_status=''");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_posted_record_res= mysql_fetch_assoc($inward_posted_record))
					{
					array_push($id_inward_posted_array ,$inward_posted_record_res['inward_no']);		
    	            $total_inward_record_posted_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_posted = get_string_of_array_id_daybook($id_inward_posted_array);
					
		  ///////////////////////////////////////////////Approved by Hod//////////////////////////////////////////
		  
		  
		 /*$inward_approved_hod_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$to_date' and generic_status='Approved By HOD'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_approved_hod_record_res= mysql_fetch_assoc($inward_approved_hod_record))
					{
					array_push($id_inward_approved_hod_array ,$inward_approved_hod_record_res['inward_no']);		
    	            $total_inward_record_approved_hod_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_approved_hod = get_string_of_array_id_daybook($id_inward_approved_hod_array);
		
			 ///////////////////////////////////////////////Approved by Manager//////////////////////////////////////////
		  $inward_approved_manager_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$to_date' and generic_status='Approved By Manager'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_approved_manager_record_res= mysql_fetch_assoc($inward_approved_manager_record))
					{
					array_push($id_inward_approved_manager_array ,$inward_approved_manager_record_res['inward_no']);		
    	            $total_inward_record_approved_manager_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_approved_manager = get_string_of_array_id_daybook($id_inward_approved_manager_array);
					
				 ///////////////////////////////////////////////Approved by GM//////////////////////////////////////////
		  $inward_approved_gm_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$to_date' and generic_status='Approved By GM'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_approved_gm_record_res= mysql_fetch_assoc($inward_approved_gm_record))
					{
					array_push($id_inward_approved_gm_array ,$inward_approved_gm_record_res['inward_no']);		
    	            $total_inward_record_approved_gm_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_approved_gm = get_string_of_array_id_daybook($id_inward_approved_gm_array);
				
			////////////////////////////////////////////Authorized////////////////////////////////////////////
			
			$inward_authorized_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$to_date' and generic_status='Authorized By Admin'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_authorized_record_res= mysql_fetch_assoc($inward_authorized_record))
					{
					array_push($id_inward_authorized_array ,$inward_authorized_record_res['inward_no']);		
    	            $total_inward_record_authorized_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_authorized = get_string_of_array_id_daybook($id_inward_authorized_array);*/
		  			
			}		
			
			$total_inward_record_prepared += $total_inward_record_prepared_count;
			$total_inward_record_posted += $total_inward_record_posted_count;
			/*$total_inward_record_approved_hod += $total_inward_record_approved_hod_count;
			$total_inward_record_approved_manager += $total_inward_record_approved_manager_count;
			$total_inward_record_approved_gm += $total_inward_record_approved_gm_count;
			$total_inward_record_authorized += $total_inward_record_authorized_count;*/
			
		echo '<td align="center"><center><a href="#bottom" title="Prepared: Inward Record" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$to_date.'\',\''.''.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_prepared.'\')">'.$total_inward_record_prepared_count;
		
		echo '<br><a href="#bottom" title="Posted: Inward Record" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$to_date.'\',\''.'Posted'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_posted.'\')">'.$total_inward_record_posted_count;
		
		/*echo '<br><a href="#bottom" title="Approved By HOD: Inward Record" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By HOD'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_approved_hod.'\')">'.$total_inward_record_approved_hod_count;
		
		echo '<br><a href="#bottom" title="Approved By Manager: Inward Record" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By Manager'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_approved_manager.'\')">'.$total_inward_record_approved_manager_count;
		
		echo '<br><a href="#bottom" title="Approved By GM: Inward Record" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By GM'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_approved_gm.'\')">'.$total_inward_record_approved_gm_count;
		
		echo '<br><a href="#bottom" title="Authorized By Admin: Inward Record" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$to_date.'\',\''.'Authorized By Admin'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_authorized.'\')">'.$total_inward_record_authorized_count.'</center></td>';
		*/
}
		echo '<td>Prepared:'.$total_inward_record_prepared.'<br>Posted:'.$total_inward_record_posted.'</td>';	

?>
</tr>

<tr>
<!-------------------------------Outward Record---------------------------------------->
<th><a href="#buttom" onclick="show_main_types('Outward Record')" title="Outward Record">Outward Record</a></th>
<?php

$total_outward_record_prepared=0;
$total_outward_record_posted=0;
/*$total_outward_record_approved_hod=0;
$total_outward_record_approved_manager=0;
$total_outward_record_approved_gm=0;
$total_outward_record_authorized=0;	*/
$total_outward_record_descripancy=0;

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
			$table_name='outward_record';
			$total_outward_record_prepared_count=0;
			$total_outward_record_posted_count=0;
			/*$total_outward_record_approved_hod_count=0;
			$total_outward_record_approved_manager_count=0;
			$total_outward_record_approved_gm_count=0;
			$total_outward_record_authorized_count=0;*/
			$total_outward_record_descripancy_count=0;
			$id_outward_prepared_array=array();
			$id_outward_posted_array=array();
			/*$id_outward_approved_hod_array=array();
			$id_outward_approved_manager_array=array();
			$id_outward_approved_gm_array=array();
			$id_outward_authorized_array=array();*/
			$id_outward_descripancy_array=array();
			
			$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
			while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
				{
				
				//////////////////////////////////////Prepared///////////////////////////////////////////		
				$outward_prepared_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$to_date' and status=''");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
					while($outward_prepared_record_res= mysql_fetch_assoc($outward_prepared_record))
						{
						array_push($id_outward_prepared_array ,$outward_prepared_record_res['outward_no']);		
						$total_outward_record_prepared_count++;
						}
						$id_stock_outward_prepared = get_string_of_array_id_daybook($id_outward_prepared_array);
						
				////////////////////////////////////////Posted////////////////////////////////////////////////
			$outward_posted_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$to_date' and status='Posted' and generic_status=''");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_posted_record_res= mysql_fetch_assoc($outward_posted_record))
					{
					array_push($id_outward_posted_array ,$outward_posted_record_res['outward_no']);		
    	            $total_outward_record_posted_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_outward_posted = get_string_of_array_id_daybook($id_outward_posted_array);	
					
				 ///////////////////////////////////////////////Approved by Hod//////////////////////////////////////////
					
					/*$outward_approved_hod_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$to_date' and generic_status='Approved By HOD'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_approved_hod_record_res= mysql_fetch_assoc($outward_approved_hod_record))
					{
					array_push($id_outward_approved_hod_array ,$outward_approved_hod_record_res['outward_no']);		
    	            $total_outward_record_approved_hod_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_outward_approved_hod = get_string_of_array_id_daybook($id_outward_approved_hod_array);
			 ///////////////////////////////////////////////Approved by Manager//////////////////////////////////////////
		  $outward_approved_manager_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$to_date' and generic_status='Approved By Manager'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_approved_manager_record_res= mysql_fetch_assoc($outward_approved_manager_record))
					{
					array_push($id_outward_approved_manager_array ,$outward_approved_manager_record_res['outward_no']);		
    	            $total_outward_record_approved_manager_count++;					
					}
					$id_stock_outward_approved_manager = get_string_of_array_id_daybook($id_outward_approved_manager_array);
					
				 ///////////////////////////////////////////////Approved by GM//////////////////////////////////////////
		  $outward_approved_gm_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$to_date' and generic_status='Approved By GM'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_approved_gm_record_res= mysql_fetch_assoc($outward_approved_gm_record))
					{
					array_push($id_outward_approved_gm_array ,$outward_approved_gm_record_res['outward_no']);		
    	            $total_outward_record_approved_gm_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_outward_approved_gm = get_string_of_array_id_daybook($id_outward_approved_gm_array);
					
				////////////////////////////////////////////Authorized////////////////////////////////////////////
			
			$outward_authorized_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$to_date' and generic_status='Authorized By Admin'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_authorized_record_res= mysql_fetch_assoc($outward_authorized_record))
					{
					array_push($id_outward_authorized_array ,$outward_authorized_record_res['outward_no']);		
    	            $total_outward_record_authorized_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_outward_authorized = get_string_of_array_id_daybook($id_outward_authorized_array);*/
		  				
						
						
				
				
			//////////////////////////////////////////Discrepancy Report/////////////////////////////////////
			//$outward_descripancy_client_res;
			$outward_descripancy_client=mysql_query("select distinct(cust_code) from outward_record where giver='$emp_dept_list_res[emp_no]' and status='Posted'");			
			while($outward_descripancy_client_res= mysql_fetch_assoc($outward_descripancy_client))
			{
				$outward_descripancy_report=mysql_query("select distinct(cust_code) from ward_stock where cust_code='$outward_descripancy_client_res[cust_code]' and file_qty<0 and last_issue_date='$to_date'");
					while($outward_descripancy_report_res= mysql_fetch_assoc($outward_descripancy_report))
					{
					 //echo " ".$outward_descripancy_client_res['cust_code'];
					  array_push($id_outward_descripancy_array ,$outward_descripancy_report_res['cust_code']);		
					  $total_outward_record_descripancy_count++;
					}
											
			}
					$id_stock_outward_descripancy = get_string_of_array_id_daybook($id_outward_descripancy_array);						
				 
		}//close while	
				
			$total_outward_record_prepared += $total_outward_record_prepared_count;
			$total_outward_record_posted += $total_outward_record_posted_count;
			/*$total_outward_record_approved_hod += $total_outward_record_approved_hod_count;
			$total_outward_record_approved_manager += $total_outward_record_approved_manager_count;
			$total_outward_record_approved_gm += $total_outward_record_approved_gm_count;
			$total_outward_record_authorized += $total_outward_record_authorized_count;*/
			$total_outward_record_descripancy+= $total_outward_record_descripancy_count;
			
			echo '<td align="center"><center><a href="#bottom" title="Prepared: Outward Record" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$to_date.'\',\''.''.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_prepared.'\')">'.$total_outward_record_prepared_count.'</a>';
			
			echo '<br><a href="#bottom" title="Posted: Outward Record" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$to_date.'\',\''.'Posted'.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_posted.'\')">'.$total_outward_record_posted_count;		
			
			echo '<br><a href="#bottom" onmouseover="" title="Discrepancy Report" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$to_date.'\',\''.'Discrepancy'.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_descripancy.'\')">'.$total_outward_record_descripancy_count.'</a></td>';
	}//close while
		
	echo '<td>Prepared:'.$total_outward_record_prepared.'<br>Posted:'.$total_outward_record_posted.'</td>';	

?>
</tr>

<!-------------------------------Notice------------------------------------------>
<tr style="background-color:#FFCCCC">
<!--<th>Notice</th> -->
<th><a href="#buttom" onclick="show_main_types('Notice')"  title="Notice">Notice</a></th>
<?php
		
	$total_notice_created=0;
	$total_notice_approve=0;	
	$total_notice_authorized=0;			
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$table_name='notice_master';
		$id_notice_created_array = array();
		$id_notice_approve_status_array = array();
		$id_notice_authorized_status_array = array();
		$notice_created_count = 0 ;
		$notice_approve_count = 0 ;
		//$notice_authorized_count = 0 ;
		
		$sq_notice_created = mysql_query("select notice_id from notice_master where created_date='$to_date' and status = 'Created' and department_id ='$dept_res[dept_no]'");	
		while($res_notice_created = mysql_fetch_assoc($sq_notice_created))
		{			
		   array_push($id_notice_created_array ,$res_notice_created['notice_id']);		
    	   $notice_created_count++;		  
		}	
		$id_notice_created_string = get_string_of_array_id_daybook($id_notice_created_array);
				
		//////////////////////////////////////////////for approve status count////////////////////////////////////////////////////////
		$sq_notice_approve_status = mysql_query("select notice_id from notice_master where approved_date='$to_date'  and status = 'Approved' and department_id ='$dept_res[dept_no]'");
		while($res_notice_approve_status = mysql_fetch_assoc($sq_notice_approve_status))
		{		
		  array_push($id_notice_approve_status_array ,$res_notice_approve_status['notice_id']);
		  $notice_approve_count++;
		}		
		$id_notice_approve_string = get_string_of_array_id_daybook($id_notice_approve_status_array);
		
		
		//////////////////////////////////////////////for authorized status count////////////////////////////////////////////////////////
		/*$sq_notice_authorized_status = mysql_query("select notice_id from notice_master where authorized_date='$to_date'  and status = 'Approved' and department_id ='$dept_res[dept_no]'");
		while($res_notice_authorized_status = mysql_fetch_assoc($sq_notice_authorized_status))
		{		
		  array_push($id_notice_authorized_status_array ,$res_notice_authorized_status['notice_id']);
		  $notice_authorized_count++;
		}		
		$id_notice_authorized_string = get_string_of_array_id_daybook($id_notice_authorized_status_array);*/	
		
		$total_notice_created += $notice_created_count;
		$total_notice_approve += $notice_approve_count;	
		//$total_notice_authorized +=$notice_authorized_count;			
		
		echo '<td align="center" width="70"><center><a href="#bottom" title="Notice: Created" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Notice\',\''.$table_name.'\',\''.$to_date.'\',\''.'Created'.'\',\''.'Notice'.'\',\''.$id_notice_created_string.'\')">'.$notice_created_count.'</a><br><a href="#bottom" onmouseover="" title="Notice: Approved By Manager" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Notice\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By Manager'.'\',\''.'Notice'.'\',\''.$id_notice_approve_string.'\')">'.$total_notice_approve.'</a></center></td>';

	}
	//////////////////////////////////////////////for general notice authorized////////////////////////////////////////////////////////
	
	    $id_general_notice_authorized_status_array = array();
		$general_notice_authorized_count = 0;
		$sq_general_notice_authorized_status = mysql_query("select notice_id from notice_master where authorized_date='$to_date' and status = 'Authorized' and department_id ='General Notice'");
		while($res_general_notice_authorized_status = mysql_fetch_assoc($sq_general_notice_authorized_status))
		{		
		  array_push($id_general_notice_authorized_status_array ,$res_general_notice_authorized_status['notice_id']);
		  $general_notice_authorized_count++;
		}		
		$id_general_notice_authorized_string = get_string_of_array_id_daybook($id_general_notice_authorized_status_array);	
		
	/////////////////////////////////////////////////////for general notice approved/////////////////////////////////////////////////////////////////////////
	
		$id_general_notice_approve_status_array = array();
		$general_notice_approve_count = 0;
		$sq_general_notice_approve_status = mysql_query("select notice_id from notice_master where approved_date='$to_date' and status = 'Approved' and department_id ='General Notice'");
		while($res_general_notice_approve_status = mysql_fetch_assoc($sq_general_notice_approve_status))
		{		
		  array_push($id_general_notice_approve_status_array ,$res_general_notice_approve_status['notice_id']);
		  $general_notice_approve_count++;
		}		
		$id_general_notice_approve_string = get_string_of_array_id_daybook($id_general_notice_approve_status_array);	
		
		/////////////////////////////////////////////////////for general notice Created/////////////////////////////////////////////////////////////////////////
		$id_general_notice_created_status_array = array();
		$general_notice_created_count = 0;
		$sq_general_notice_created_status = mysql_query("select notice_id from notice_master where created_date='$to_date' and status = 'Created' and department_id ='General Notice'");
		while($res_general_notice_created_status = mysql_fetch_assoc($sq_general_notice_created_status))
		{		
		  array_push($id_general_notice_created_status_array ,$res_general_notice_created_status['notice_id']);
		  $general_notice_created_count++;
		}		
		$id_general_notice_created_string = get_string_of_array_id_daybook($id_general_notice_created_status_array);			
		
	
/////////////////////////////////////////show all row wise total//////////////////////////////////////////////////
   
  	echo '<td>Created.: '.$total_notice_created.' <a href="#bottom" title="General Notice: Created" onclick="show_all_clients(\''.'General Notice'.'\',\'Notice\',\''.'notice_master'.'\',\''.$to_date.'\',\''.'Created'.'\',\''.'General Notice'.'\',\''.$id_general_notice_created_string.'\')">+'.$general_notice_created_count.'</a>'.'<br>Apvd.:'.$total_notice_approve.' <a href="#bottom" title="General Notice: Approved" onclick="show_all_clients(\''.'General Notice'.'\',\'Notice\',\''.'notice_master'.'\',\''.$to_date.'\',\''.'Approved'.'\',\''.'General Notice'.'\',\''.$id_general_notice_approve_string.'\')">+'.$general_notice_approve_count.'</a>'.'</td>'; 


?>
</tr>
<!-------------------------------Scheduler---------------------------------------- -->
<tr>
<th><a href="#buttom" onclick="show_main_types('Scheduler')"  title="Scheduler">Scheduler</a></th>
<?php
	$total_scheduler_created=0;
	$total_scheduler_approve=0;	
	//$total_scheduler_authorized=0;
	$total_scheduler_executed=0;			
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$table_name='schedule_master';
		$id_scheduler_created_array = array();
		$id_scheduler_approve_status_array = array();
		//$id_scheduler_authorized_status_array = array();
		$id_scheduler_executed_status_array = array();
		$scheduler_created_count = 0 ;
		$scheduler_approve_count = 0 ;
		//$scheduler_authorized_count = 0 ;
		$scheduler_executed_count = 0;
		$sq_work_wise_dept = mysql_query("select task_id from tasks where dept_no='$dept_res[dept_no]'");
		while($res_work_wise_dept = mysql_fetch_assoc($sq_work_wise_dept))
		{
		$sq_scheduler_created = mysql_query("select schedule_id from schedule_master where created_date='$to_date' and status='Created' and work='$res_work_wise_dept[task_id]'");		
		while($res_scheduler_created = mysql_fetch_assoc($sq_scheduler_created))
		{			
		   array_push($id_scheduler_created_array ,$res_scheduler_created['schedule_id']);		
    	   $scheduler_created_count++;		  
		}	
		$id_scheduler_created_string = get_string_of_array_id_daybook($id_scheduler_created_array);
				
		//////////////////////////////////////////////for approve status count////////////////////////////////////////////////////////
		$sq_scheduler_approve_status = mysql_query("select schedule_id from schedule_master where approved_date='$to_date' and status = 'Approved' and work='$res_work_wise_dept[task_id]'");
		while($res_scheduler_approve_status = mysql_fetch_assoc($sq_scheduler_approve_status))
		{		
		  array_push($id_scheduler_approve_status_array ,$res_scheduler_approve_status['schedule_id']);
		  $scheduler_approve_count++;
		}		
		$id_scheduler_approve_string = get_string_of_array_id_daybook($id_scheduler_approve_status_array);
		
		
		//////////////////////////////////////////////for authorized status count////////////////////////////////////////////////////////
		/*$sq_scheduler_authorized_status = mysql_query("select schedule_id from schedule_master where authorized_date='$to_date' and status='Authorized' and flag='' and work='$res_work_wise_dept[task_id]'");
		while($res_scheduler_authorized_status = mysql_fetch_assoc($sq_scheduler_authorized_status))
		{		
		  array_push($id_scheduler_authorized_status_array ,$res_scheduler_authorized_status['schedule_id']);
		  $scheduler_authorized_count++;
		}		
		$id_scheduler_authorized_string = get_string_of_array_id_daybook($id_scheduler_authorized_status_array);	*/
		
		//////////////////////////////////////////////for Executed status count////////////////////////////////////////////////////////		
		$sq_scheduler_executed_status = mysql_query("select schedule_id from schedule_master where date_and_time_to_execute='$to_date' and status='Authorized' and flag='Executed' and work='$res_work_wise_dept[task_id]'");
		
		while($res_scheduler_executed_status = mysql_fetch_assoc($sq_scheduler_executed_status))
		{		
		  array_push($id_scheduler_executed_status_array ,$res_scheduler_executed_status['schedule_id']);
		  $scheduler_executed_count++;
		}		
		$id_scheduler_executed_string = get_string_of_array_id_daybook($id_scheduler_executed_status_array);		
		///////////////////////////////////////////////for total/////////////////////////////////////////////////////////
			
		}
		$total_scheduler_created += $scheduler_created_count;
		$total_scheduler_approve += $scheduler_approve_count;	
		//$total_scheduler_authorized +=$scheduler_authorized_count;		
		$total_scheduler_executed +=$scheduler_executed_count;	
		
		echo '<td align="center" width="70"><center><a href="#bottom" title="Scheduler: Created" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Scheduler\',\''.$table_name.'\',\''.$to_date.'\',\''.'Created'.'\',\''.'Scheduler'.'\',\''.$id_scheduler_created_string.'\')">'.$scheduler_created_count.'</a><br><a href="#bottom" onmouseover="" title="Scheduler: Approved By Manager" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Scheduler\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By Manager'.'\',\''.'Scheduler'.'\',\''.$id_scheduler_approve_string.'\')">'.$scheduler_approve_count.'</a><br><a href="#bottom" onmouseover="" title="Scheduler: Executed" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Scheduler\',\''.$table_name.'\',\''.$to_date.'\',\''.'Executed'.'\',\''.'Scheduler'.'\',\''.$id_scheduler_executed_string.'\')">'.$scheduler_executed_count.'</a></center></td>';
	}
	echo '<td>Created: '.$total_scheduler_created.'<br>Approved.:'.$total_scheduler_approve.'<br>Executed.:'.$total_scheduler_executed.'</td>';
?>
</tr>

<!-------------------------------Petty Cash---------------------------------------- -->
<tr style="background-color:#FFCCCC">
<th><a href="#buttom" onclick="show_main_types('Petty Cash')"  title="Petty Cash">Petty Cash</a></th>
<?php

	$total_petty_cash_created=0;
	$total_petty_cash_manager=0;	
	//$total_petty_cash_admin=0;			
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$table_name='petty_cash_cum_daily_recovery_register';
		$id_petty_cash_created_array = array();
		$id_petty_cash_generic_status_array = array();
		$petty_cash_created_count = 0 ;
		$petty_cash_manager_count = 0 ;
		//$petty_cash_admin_count = 0 ;
		
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{	
		
		$sq_petty_cash_created = mysql_query("select pccdrr_no from petty_cash_cum_daily_recovery_register where date='$to_date' and created_by 	='$emp_dept_list_res[emp_no]'");	
		while($res_petty_cash_created = mysql_fetch_assoc($sq_petty_cash_created))
		{			
		   array_push($id_petty_cash_created_array ,$res_petty_cash_created['pccdrr_no']);		
    	   $petty_cash_created_count++;		  
		}	
		$id_petty_cash_created_string = get_string_of_array_id_daybook($id_petty_cash_created_array);
				
		//////////////////////////////////////////////for generic status count////////////////////////////////////////////////////////
		$sq_petty_cash_generic_status = mysql_query("select pccdrr_no from petty_cash_cum_daily_recovery_register where date='$to_date' and created_by 	='$emp_dept_list_res[emp_no]'");
		while($res_petty_cash_generic_status = mysql_fetch_assoc($sq_petty_cash_generic_status))
		{		
		  array_push($id_petty_cash_generic_status_array ,$res_petty_cash_generic_status['pccdrr_no']);
		}
		
		$count_of_generic_function_status_petty_cash = get_generic_status_counts($table_name,$to_date,$id_petty_cash_generic_status_array);
		
		$petty_cash_manager_count = sizeof($count_of_generic_function_status_petty_cash[1]);
		//$petty_cash_admin_count = sizeof($count_of_generic_function_status_petty_cash[3]);
		
		$id_petty_cash_manager_string = get_string_of_array_id_daybook($count_of_generic_function_status_petty_cash[1]);
		//$id_petty_cash_admin_string = get_string_of_array_id_daybook($count_of_generic_function_status_petty_cash[3]);	
		
		}
		
		$total_petty_cash_created += $petty_cash_created_count;
		$total_petty_cash_manager += $petty_cash_manager_count;	
	//	$total_petty_cash_admin +=$petty_cash_admin_count;
		
		
		
		echo '<td align="center" width="70"><center><a href="#bottom" title="Petty Cash: Created" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Petty Cash\',\''.$table_name.'\',\''.$to_date.'\',\''.'Created'.'\',\''.'Petty Cash'.'\',\''.$id_petty_cash_created_string.'\')">'.$petty_cash_created_count.'</a><br><a href="#bottom" onmouseover="" title="Petty Cash: Approved By Manager" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Petty Cash\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By Manager'.'\',\''.'Petty Cash'.'\',\''.$id_petty_cash_manager_string.'\')">'.$petty_cash_manager_count.'</a></center></td>';

	}
	/////////////////////////////////////////show all row wise total//////////////////////////////////////////////////
   echo '<td>Created: '.$total_petty_cash_created.'<br>Manager.:'.$total_petty_cash_manager.'</td>';
?>
</tr>


<!-------------------------------Daily Working Register---------------------------------------- -->
<tr>
<th><a href="#buttom" onclick="show_main_types('Daily Working Register')"  title="Daily Working Register">Daily Working Register</a></th>
<?php

	$total_daily_recovery_created=0;	
	$total_daily_recovery_completed=0;	
	$total_daily_recovery_hod=0;	
	//$total_daily_recovery_manager=0;	
	$total_daily_recovery_gm=0;	
	//$total_daily_recovery_admin=0;			
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$table_name='daily_recovery_register';
		$id_daily_recovery_created_array = array();
		$id_daily_recovery_completed_array = array();
		$id_daily_recovery_generic_status_array = array();
		$daily_recovery_created_count = 0 ;
		$daily_recovery_completed_count = 0 ;
		$daily_recovery_hod_count = 0 ;
		//$daily_recovery_manager_count = 0 ;
		$daily_recovery_gm_count = 0 ;
		//$daily_recovery_admin_count = 0 ;
		
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{	
		
		$sq_daily_recovery_created = mysql_query("select drr_no from daily_recovery_register where date='$to_date' and status='Created' and assigned_to='$emp_dept_list_res[emp_no]'");	
		while($res_daily_recovery_created = mysql_fetch_assoc($sq_daily_recovery_created))
		{			
		   array_push($id_daily_recovery_created_array ,$res_daily_recovery_created['drr_no']);		
    	   $daily_recovery_created_count++;		  
		}	
		$id_daily_recovery_created_string = get_string_of_array_id_daybook($id_daily_recovery_created_array);
		///////////////////////////////////////////////////////complete//////////////////////////////////////////////////////////////		
		$sq_daily_recovery_completed = mysql_query("select drr_no from daily_recovery_register where date='$to_date' and status='Complete' and assigned_to='$emp_dept_list_res[emp_no]' and generic_status=''");
		while($res_daily_recovery_completed = mysql_fetch_assoc($sq_daily_recovery_completed))
		{			
		
		  array_push($id_daily_recovery_completed_array ,$res_daily_recovery_completed['drr_no']);
		  $daily_recovery_completed_count++;
		}
		$id_daily_recovery_completed_string = get_string_of_array_id_daybook($id_daily_recovery_completed_array);
		
		//////////////////////////////////////////////for generic status count////////////////////////////////////////////////////////
		$sq_daily_recovery_generic_status = mysql_query("select drr_no from daily_recovery_register where status='Complete' and assigned_to='$emp_dept_list_res[emp_no]' and generic_status!=''");
		while($res_daily_recovery_generic_status = mysql_fetch_assoc($sq_daily_recovery_generic_status))
		{		
		  array_push($id_daily_recovery_generic_status_array ,$res_daily_recovery_generic_status['drr_no']);
		}
		
		$count_of_generic_function_status_daily_recovery = get_generic_status_counts($table_name,$to_date,$id_daily_recovery_generic_status_array);
		
		$daily_recovery_hod_count = sizeof($count_of_generic_function_status_daily_recovery[0]);
		//$daily_recovery_manager_count = sizeof($count_of_generic_function_status_daily_recovery[1]);
		$daily_recovery_gm_count = sizeof($count_of_generic_function_status_daily_recovery[2]);
		//$daily_recovery_admin_count = sizeof($count_of_generic_function_status_daily_recovery[3]);
		
		$id_daily_recovery_hod_string = get_string_of_array_id_daybook($count_of_generic_function_status_daily_recovery[0]);
		//$id_daily_recovery_manager_string = get_string_of_array_id_daybook($count_of_generic_function_status_daily_recovery[1]);
		$id_daily_recovery_gm_string = get_string_of_array_id_daybook($count_of_generic_function_status_daily_recovery[2]);
		//$id_daily_recovery_admin_string = get_string_of_array_id_daybook($count_of_generic_function_status_daily_recovery[3]);	
		
		}
		
		$total_daily_recovery_created += $daily_recovery_created_count;
		$total_daily_recovery_completed += $daily_recovery_completed_count;
		$total_daily_recovery_hod += $daily_recovery_hod_count;
		//$total_daily_recovery_manager += $daily_recovery_manager_count;	
		$total_daily_recovery_gm += $daily_recovery_gm_count;
		//$total_daily_recovery_admin +=$daily_recovery_admin_count;
		
		
		
		echo '<td align="center" width="70"><center><a href="#bottom" title="Daily Working Register: Created" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Daily Working Register\',\''.$table_name.'\',\''.$to_date.'\',\''.'Created'.'\',\''.'Daily Working Register'.'\',\''.$id_daily_recovery_created_string.'\')">'.$daily_recovery_created_count.'</a><br><a href="#bottom" onmouseover="" title="Daily Working Register: Completed" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Daily Working Register\',\''.$table_name.'\',\''.$to_date.'\',\''.'Complete'.'\',\''.'Daily Working Register'.'\',\''.$id_daily_recovery_completed_string.'\')">'.$daily_recovery_completed_count.'</a><br><a href="#bottom" onmouseover="" title="Daily Working Register: Approved By HOD" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Daily Working Register\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By HOD'.'\',\''.'Daily Working Register'.'\',\''.$id_daily_recovery_hod_string.'\')">'.$daily_recovery_hod_count.'</a><br><a href="#bottom" onmouseover="" title="Daily Working Register: Approved By GM" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Daily Working Register\',\''.$table_name.'\',\''.$to_date.'\',\''.'Approved By GM'.'\',\''.'Daily Working Register'.'\',\''.$id_daily_recovery_gm_string.'\')">'.$daily_recovery_gm_count.'</a></center></td>';

	}
	/////////////////////////////////////////show all row wise total//////////////////////////////////////////////////
   echo '<td>Created: '.$total_daily_recovery_created.'<br>Completed.:'.$total_daily_recovery_completed.'<br>HOD:'.$total_daily_recovery_hod.'<br>GM:'.$total_daily_recovery_gm.'</td>';	

?>
</tr>



<!--<tr>
<th>Totals</th> -->
<?php
/*$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
  echo '<td align="center">-&nbsp;&nbsp;</td>';
}*/
//echo '<th><center>'.$courier_outward_count['count(*)'].'&nbsp;&nbsp;</center></th>';
?>
<!--</tr> -->
</table></center>

