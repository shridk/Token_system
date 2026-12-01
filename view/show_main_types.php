<?php
include('../model/Model.php');
include('get_generic_status_counts.php');
include('get_string_of_array_id_daybook.php');
include('get_form_generic_status.php');
include('get_tasks_of_work_in_progress_day_book.php');

$types=$_GET['id1'];
$selected_date=$_GET['id2'];



if($types!='Forms')
{

	?>
	<tr>
	<th width="107"></th>
	<?php
	$dept_sq = mysql_query("select dept_name,dept_no from dept order by dept_no");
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
	<th width="50">Totals</th></tr>
	<?php
}
///////////////////////////////////////////////////////////////////////CLIENT TOKEN///////////////////////////////////////////////////////////////
if($types == 'Client Token')
{
	?>
	<tr><th colspan="13"><center>Client Token</center></th></tr>
	<tr style="background-color:#FFFF99"><th>By Incoming Email</th>
	<?php
	$total_incoming_email_total=0;	
	$total_incoming_email_created=0;	
	$total_incoming_email_completed=0;	
	$total_incoming_email_hod=0;	
	$total_incoming_email_manager=0;	
	//$total_incoming_email_gm=0;	
	//$total_incoming_email_admin=0;		

	$count_of_generic_function_status_in_email = array();
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{	
	    $id_array = array();				   		 
		$table_name = 'client_info'; //////////save table name in variable
		
		///////////////////////////////////////////////////////////created token////////////////////////////////////////////////////
		$id_created_array = array();
		$token_count_pending= 0 ;
		$token_count_pending_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Pending' and client_type='By Incoming Email'");	
		while($token_count_pending_res = mysql_fetch_assoc($token_count_pending_sq))
		{			
		   array_push($id_created_array ,$token_count_pending_res['token_no']);		
    	   $token_count_pending++;		  
		}	
		$id_created = get_string_of_array_id_daybook($id_created_array);
		///////////////////////////////////////////////////////complete//////////////////////////////////////////////////////////////
		$id_complete_array = array();
		$token_count_complete = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Complete' and client_type='By Incoming Email'");
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{		
		  array_push($id_complete_array ,$token_count_complete_res['token_no']);
		  $token_count_complete++;
		}
		$id_complete = get_string_of_array_id_daybook($id_complete_array);
		
		//////////////////////////////////////////////////////////display count////////////////////////////////////////////////////////////////
		echo '<td align="center" width="70">'.'<center><a href="#bottom" title="Created: By Incoming Email" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Pending'.'\',\''.'By Incoming Email'.'\',\''.$id_created.'\')">'.$token_count_pending.'</a><br>'.'<a href="#bottom" title="Completed: By Incoming Email" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Complete'.'\',\''.'By Incoming Email'.'\',\''.$id_complete.'\')">'.$token_count_complete.'</a></center>';
		
       ////////////////////////////////////////////////for approve/authorized  status///////////////////////////////////////////////////////////////////
		$count_array = 0;
		$sq_token_count_approval = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and status='Complete' and client_type='By Incoming Email'");		
		while($res_token_count_approval = mysql_fetch_assoc($sq_token_count_approval))
		{
		$id_array[$count_array] = $res_token_count_approval['token_no'];
		$count_array++;			
		}
	    ////////////////////////////////////////////////////////function call for find count from generic approve///////////////////////////////
		$count_of_generic_function_status_in_email = get_generic_status_counts($table_name,$selected_date,$id_array);
	
		
		////////////////////////////////////////////////////////function call for create string from array////////////////////////////////////////
		$id_hod = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[1]);
		//$id_gm = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[3]);
		
		////////////////////////////////////////////////////////to show counts//////////////////////////////////////////////////////////////////
		echo '<center><a href="#bottom" title="HOD: By Incoming Email" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.'By Incoming Email'.'\',\''.$id_hod.'\')">'.sizeof($count_of_generic_function_status_in_email[0]).'</a><br>'.'<a href="#bottom" title="Manager: By Incoming Email" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.'By Incoming Email'.'\',\''.$id_manager.'\')">'.sizeof($count_of_generic_function_status_in_email[1]).'</a></center></td>'; 
		
		///////////////////////////////////////////give total of dept wise/////////////////////////////////////////////		
		$total_incoming_email_created += $token_count_pending;
		$total_incoming_email_completed += $token_count_complete;
		$total_incoming_email_hod += sizeof($count_of_generic_function_status_in_email[0]);
		$total_incoming_email_manager += sizeof($count_of_generic_function_status_in_email[1]);
		//$total_incoming_email_gm += sizeof($count_of_generic_function_status_in_email[2]);
		//$total_incoming_email_admin += sizeof($count_of_generic_function_status_in_email[3]);
			
	}
	/////////////////////////////////////////show all row wise total//////////////////////////////////////////////////
   echo '<td>Created: '.$total_incoming_email_created.'<br>Completed:'.$total_incoming_email_completed.'<br>HOD:'.$total_incoming_email_hod.'<br>Manager:'.$total_incoming_email_manager.'</td>';		
	?>
	</tr>
	
	<tr><th>By Outgoing Email</th>
	<?php
			
			
	$total_outgoing_email_total=0;	
	$total_outgoing_email_created=0;	
	$total_outgoing_email_completed=0;	
	$total_outgoing_email_hod=0;	
	$total_outgoing_email_manager=0;	
	//$total_outgoing_email_gm=0;	
	//$total_outgoing_email_admin=0;		

	$count_of_generic_function_status_in_email = array();
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{	
	    $id_array = array();				   		 
		$table_name = 'client_info'; //////////save table name in variable
		
		/////////////////////////////////////////////////////////////////////created token////////////////////////////////////////////////////
		$id_created_array = array();
		$token_count_pending= 0 ;
		$token_count_pending_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Pending' and client_type='By Outgoing Email'");	
		while($token_count_pending_res = mysql_fetch_assoc($token_count_pending_sq))
		{			
		   array_push($id_created_array ,$token_count_pending_res['token_no']);		
    	   $token_count_pending++;		  
		}	
		$id_created = get_string_of_array_id_daybook($id_created_array);
		///////////////////////////////////////////////////////complete//////////////////////////////////////////////////////////////////////
		$id_complete_array = array();
		$token_count_complete = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Complete' and client_type='By Outgoing Email'");
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{		
		  array_push($id_complete_array ,$token_count_complete_res['token_no']);
		  $token_count_complete++;
		}
		$id_complete = get_string_of_array_id_daybook($id_complete_array);
		
		//////////////////////////////////////////////////////////display count////////////////////////////////////////////////////////////////
		echo '<td align="center" width="70">'.'<center><a href="#bottom" title="Created: By Outgoing Email" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Pending'.'\',\''.'By Outgoing Email'.'\',\''.$id_created.'\')">'.$token_count_pending.'</a>'.'<br><a href="#bottom" title="Completed: By Outgoing Email" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Complete'.'\',\''.'By Outgoing Email'.'\',\''.$id_complete.'\')">'.$token_count_complete.'</a></center>';
		
       ////////////////////////////////////////////////for approve/authorized  status///////////////////////////////////////////////////////////////////
		$count_array = 0;
		$sq_client_token_approval_out_mail = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and status='Complete' and client_type='By Outgoing Email'");		
		while($res_client_token_approval_out_mail = mysql_fetch_assoc($sq_client_token_approval_out_mail))
		{
		$id_array[$count_array] = $res_client_token_approval_out_mail['token_no'];
		$count_array++;			
		}
	    ////////////////////////////////////////////////////////function call for find count from generic approve///////////////////////////////
		$count_of_generic_function_status_in_email = get_generic_status_counts($table_name,$selected_date,$id_array);
	
		
		////////////////////////////////////////////////////////function call for create string from array////////////////////////////////////////
		$id_hod = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[1]);
		//$id_gm = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[3]);
		
		////////////////////////////////////////////////////////to show counts//////////////////////////////////////////////////////////////////
		echo '<center><a href="#bottom" onmouseover="" title="Approved By HOD: By Outgoing Email" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.'By Outgoing Email'.'\',\''.$id_hod.'\')">'.sizeof($count_of_generic_function_status_in_email[0]).'</a>'.'<br>'.'<a href="#bottom" onmouseover="" title="Approved By Manager: By Outgoing Email" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.'By Outgoing Email'.'\',\''.$id_manager.'\')">'.sizeof($count_of_generic_function_status_in_email[1]).'</a></center></td>'; 
		///////////////////////////////////////////give total of dept wise/////////////////////////////////////////////		
		$total_outgoing_email_created += $token_count_pending;
		$total_outgoing_email_completed += $token_count_complete;
		$total_outgoing_email_hod += sizeof($count_of_generic_function_status_in_email[0]);
		$total_outgoing_email_manager += sizeof($count_of_generic_function_status_in_email[1]);
		//$total_outgoing_email_gm += sizeof($count_of_generic_function_status_in_email[2]);
		//$total_outgoing_email_admin += sizeof($count_of_generic_function_status_in_email[3]);
			
	}
	/////////////////////////////////////////show all row wise total//////////////////////////////////////////////////
   echo '<td>Created: '.$total_outgoing_email_created.'<br>Completed:'.$total_outgoing_email_completed.'<br>HOD:'.$total_outgoing_email_hod.'<br>Manager:'.$total_outgoing_email_manager.'</td>';	
			
	?>
	</tr>
	
	<tr style="background-color:#FFFF99"><th>By Incoming Phone</th>
	<?php
	
				
	$total_incoming_phone_total=0;	
	$total_incoming_phone_created=0;	
	$total_incoming_phone_completed=0;	
	$total_incoming_phone_hod=0;	
	$total_incoming_phone_manager=0;	
	//$total_incoming_phone_gm=0;	
	//$total_incoming_phone_admin=0;		

	$count_of_generic_function_status_in_email = array();
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{	
	    $id_array = array();				   		 
		$table_name = 'client_info'; //////////save table name in variable
		
		///////////////////////////////////////////////////////////created token////////////////////////////////////////////////////
		$id_created_array = array();
		$token_count_pending= 0 ;
		$token_count_pending_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Pending' and client_type='By Incoming Phone'");	
		while($token_count_pending_res = mysql_fetch_assoc($token_count_pending_sq))
		{			
		   array_push($id_created_array ,$token_count_pending_res['token_no']);		
    	   $token_count_pending++;		  
		}	
		$id_created = get_string_of_array_id_daybook($id_created_array);
		///////////////////////////////////////////////////////complete//////////////////////////////////////////////////////////////
		$id_complete_array = array();
		$token_count_complete = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Complete' and client_type='By Incoming Phone'");
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{		
		  array_push($id_complete_array ,$token_count_complete_res['token_no']);
		  $token_count_complete++;
		}
		$id_complete = get_string_of_array_id_daybook($id_complete_array);
		
		//////////////////////////////////////////////////////////display count/////////////////////////////////////////////////////////////////////////
		echo '<td align="center" width="70">'.'<center><a href="#bottom" title="Created: By Incoming Phone" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Pending'.'\',\''.'By Incoming Phone'.'\',\''.$id_created.'\')">'.$token_count_pending.'</a><br>'.'<a href="#bottom" onmouseover="" title="Completed: By Incoming Phone" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Complete'.'\',\''.'By Incoming Phone'.'\',\''.$id_complete.'\')">'.$token_count_complete.'</a></center>';
		
       ////////////////////////////////////////////////for approve/authorized  status///////////////////////////////////////////////////////////////////
		$count_array = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and status='Complete' and client_type='By Incoming Phone'");		
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{
		$id_array[$count_array] = $token_count_complete_res['token_no'];
		$count_array++;			
		}
	    ////////////////////////////////////////////////////////function call for find count from generic approve///////////////////////////////
		$count_of_generic_function_status_in_email = get_generic_status_counts($table_name,$selected_date,$id_array);
	
		
		////////////////////////////////////////////////////////function call for create string from array////////////////////////////////////////
		$id_hod = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[1]);
		//$id_gm = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[3]);
		
		////////////////////////////////////////////////////////to show counts//////////////////////////////////////////////////////////////////
		echo '<center>'.'<a href="#bottom" title="Approved By HOD: By Incoming Phone" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.'By Incoming Phone'.'\',\''.$id_hod.'\')">'.sizeof($count_of_generic_function_status_in_email[0]).'</a><br>'.'<a href="#bottom" title="Approved By Manager: By Incoming Phone" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.'By Incoming Phone'.'\',\''.$id_manager.'\')">'.sizeof($count_of_generic_function_status_in_email[1]).'</a></td></center>'; 
		
		///////////////////////////////////////////give total of dept wise/////////////////////////////////////////////		
		$total_incoming_phone_created += $token_count_pending;
		$total_incoming_phone_completed += $token_count_complete;
		$total_incoming_phone_hod += sizeof($count_of_generic_function_status_in_email[0]);
		$total_incoming_phone_manager += sizeof($count_of_generic_function_status_in_email[1]);
		//$total_incoming_phone_gm += sizeof($count_of_generic_function_status_in_email[2]);
		//$total_incoming_phone_admin += sizeof($count_of_generic_function_status_in_email[3]);
			
	}
	/////////////////////////////////////////show all row wise total//////////////////////////////////////////////////
   echo '<td>Created: '.$total_incoming_phone_created.'<br>Completed:'.$total_incoming_phone_completed.'<br>HOD:'.$total_incoming_phone_hod.'<br>Manager:'.$total_incoming_phone_manager.'</td>';	
	?>
	</tr>
	
	<tr><th>By Outgoing Phone</th>
	<?php
	
	$total_outgoing_phone_total=0;	
	$total_outgoing_phone_created=0;	
	$total_outgoing_phone_completed=0;	
	$total_outgoing_phone_hod=0;	
	$total_outgoing_phone_manager=0;	
	//$total_outgoing_phone_gm=0;	
	//$total_outgoing_phone_admin=0;		

	$count_of_generic_function_status_in_email = array();
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{	
	    $id_array = array();				   		 
		$table_name = 'client_info'; //////////save table name in variable
		
		///////////////////////////////////////////////////////////created token////////////////////////////////////////////////////
		$id_created_array = array();
		$token_count_pending= 0 ;
		$token_count_pending_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Pending' and client_type='By Outgoing Phone'");	
		while($token_count_pending_res = mysql_fetch_assoc($token_count_pending_sq))
		{			
		   array_push($id_created_array ,$token_count_pending_res['token_no']);		
    	   $token_count_pending++;		  
		}	
		$id_created = get_string_of_array_id_daybook($id_created_array);
		///////////////////////////////////////////////////////complete//////////////////////////////////////////////////////////////
		$id_complete_array = array();
		$token_count_complete = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Complete' and client_type='By Outgoing Phone'");
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{		
		  array_push($id_complete_array ,$token_count_complete_res['token_no']);
		  $token_count_complete++;
		}
		$id_complete = get_string_of_array_id_daybook($id_complete_array);
		
		//////////////////////////////////////////////////////////display count////////////////////////////////////////////////////////////////
		echo '<td align="center" width="70"><center>'.'<a href="#bottom" title="Created: By Outgoing Phone" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Pending'.'\',\''.'By Outgoing Phone'.'\',\''.$id_created.'\')">'.$token_count_pending.'</a><br>'.'<a href="#bottom" title="Completed: By Outgoing Phone" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Complete'.'\',\''.'By Outgoing Phone'.'\',\''.$id_complete.'\')">'.$token_count_complete.'</a><br>';
		
       ////////////////////////////////////////////////for approve/authorized  status///////////////////////////////////////////////////////////////////
		$count_array = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Complete' and client_type='By Outgoing Phone'");		
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{
		$id_array[$count_array] = $token_count_complete_res['token_no'];
		$count_array++;			
		}
	    ////////////////////////////////////////////////////////function call for find count from generic approve///////////////////////////////
		$count_of_generic_function_status_in_email = get_generic_status_counts($table_name,$selected_date,$id_array);
	
		
		////////////////////////////////////////////////////////function call for create string from array////////////////////////////////////////
		$id_hod = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[1]);
		//$id_gm = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[3]);
		
		////////////////////////////////////////////////////////to show counts//////////////////////////////////////////////////////////////////
		echo '<a href="#bottom" onmouseover="" title="Approved By HOD: By Outgoing Phone" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.'By Outgoing Phone'.'\',\''.$id_hod.'\')">'.sizeof($count_of_generic_function_status_in_email[0]).'</a><br>
		
		'.'<a href="#bottom" title="Approved By HOD: By Outgoing Phone" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.'By Outgoing Phone'.'\',\''.$id_manager.'\')">'.sizeof($count_of_generic_function_status_in_email[1]).'</a></td>'; 
		///////////////////////////////////////////give total of dept wise/////////////////////////////////////////////		
		$total_outgoing_phone_created += $token_count_pending;
		$total_outgoing_phone_completed += $token_count_complete;
		$total_outgoing_phone_hod += sizeof($count_of_generic_function_status_in_email[0]);
		$total_outgoing_phone_manager += sizeof($count_of_generic_function_status_in_email[1]);
		//$total_outgoing_phone_gm += sizeof($count_of_generic_function_status_in_email[2]);
		//$total_outgoing_phone_admin += sizeof($count_of_generic_function_status_in_email[3]);
			
	}
	/////////////////////////////////////////show all row wise total//////////////////////////////////////////////////
   echo '<td>Created: '.$total_outgoing_phone_created.'<br>Completed:'.$total_outgoing_phone_completed.'<br>HOD:'.$total_outgoing_phone_hod.'<br>Manager:'.$total_outgoing_phone_manager.'</td>';	
			
	
	?>
	</tr>
	
	<tr style="background-color:#FFFF99"><th>Outside Visit</th>
	<?php
			
	
	$total_outside_visit_total=0;	
	$total_outside_visit_created=0;	
	$total_outside_visit_completed=0;	
	$total_outside_visit_hod=0;	
	$total_outside_visit_manager=0;	
	//$total_outside_visit_gm=0;	
	//$total_outside_visit_admin=0;		

	$count_of_generic_function_status_in_email = array();
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{	
	    $id_array = array();				   		 
		$table_name = 'client_info'; //////////save table name in variable
		
		///////////////////////////////////////////////////////////created token////////////////////////////////////////////////////
		$id_created_array = array();
		$token_count_pending= 0 ;
		$token_count_pending_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Pending' and client_type='Outside Visit'");	
		while($token_count_pending_res = mysql_fetch_assoc($token_count_pending_sq))
		{			
		   array_push($id_created_array ,$token_count_pending_res['token_no']);		
    	   $token_count_pending++;		  
		}	
		$id_created = get_string_of_array_id_daybook($id_created_array);
		///////////////////////////////////////////////////////complete//////////////////////////////////////////////////////////////
		$id_complete_array = array();
		$token_count_complete = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Complete' and client_type='Outside Visit'");
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{		
		  array_push($id_complete_array ,$token_count_complete_res['token_no']);
		  $token_count_complete++;
		}
		$id_complete = get_string_of_array_id_daybook($id_complete_array);
		
		//////////////////////////////////////////////////////////display count////////////////////////////////////////////////////////////////
		echo '<td align="center" width="70">'.'<a href="#bottom" title="Created: Outside Visit" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Pending'.'\',\''.'Outside Visit'.'\',\''.$id_created.'\')">'.'<center>'.$token_count_pending.'</center>'.'</a>
				
		'.'<a href="#bottom" onmouseover="" title="Completed: Outside Visit" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Complete'.'\',\''.'Outside Visit'.'\',\''.$id_complete.'\')">'.'<center>'.$token_count_complete.'</center>'.'</a>';
		
       ////////////////////////////////////////////////for approve/authorized  status///////////////////////////////////////////////////////////////////
		$count_array = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Complete' and client_type='Outside Visit'");		
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{
		$id_array[$count_array] = $token_count_complete_res['token_no'];
		$count_array++;			
		}
	    ////////////////////////////////////////////////////////function call for find count from generic approve///////////////////////////////
		$count_of_generic_function_status_in_email = get_generic_status_counts($table_name,$selected_date,$id_array);
	
		
		////////////////////////////////////////////////////////function call for create string from array////////////////////////////////////////
		$id_hod = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[1]);
		//$id_gm = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[3]);
		
		////////////////////////////////////////////////////////to show counts//////////////////////////////////////////////////////////////////
		echo '<a href="#bottom" onmouseover="" title="Approved By HOD: Outside Visit" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.'Outside Visit'.'\',\''.$id_hod.'\')">'.'<center>'.sizeof($count_of_generic_function_status_in_email[0]).'</center>'.'</a>
		
		'.'<a href="#bottom" onmouseover="" title="Approved By Manager: Outside Visit" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.'Outside Visit'.'\',\''.$id_manager.'\')">'.'<center>'.sizeof($count_of_generic_function_status_in_email[1]).'</center>'.'</a></td>'; 
		///////////////////////////////////////////give total of dept wise/////////////////////////////////////////////		
		$total_outside_visit_created += $token_count_pending;
		$total_outside_visit_completed += $token_count_complete;
		$total_outside_visit_hod += sizeof($count_of_generic_function_status_in_email[0]);
		$total_outside_visit_manager += sizeof($count_of_generic_function_status_in_email[1]);
		//$total_outside_visit_gm += sizeof($count_of_generic_function_status_in_email[2]);
		//$total_outside_visit_admin += sizeof($count_of_generic_function_status_in_email[3]);
			
	}
	/////////////////////////////////////////show all row wise total//////////////////////////////////////////////////
   echo '<td>Created: '.$total_outside_visit_created.'<br>Completed:'.$total_outside_visit_completed.'<br>HOD:'.$total_outside_visit_hod.'<br>Manager:'.$total_outside_visit_manager.'</td>';	
			
			
	
	?>
	</tr>
	
	<tr><th>Client Visit</th>
	<?php

			
	$total_client_visit_total=0;	
	$total_client_visit_created=0;	
	$total_client_visit_completed=0;	
	$total_client_visit_hod=0;	
	$total_client_visit_manager=0;	
	//$total_client_visit_gm=0;	
	//$total_client_visit_admin=0;		

	$count_of_generic_function_status_in_email = array();
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{	
	    $id_array = array();				   		 
		$table_name = 'client_info'; //////////save table name in variable
		
		///////////////////////////////////////////////////////////created token////////////////////////////////////////////////////
		$id_created_array = array();
		$token_count_pending= 0 ;
		$token_count_pending_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Pending' and client_type='Client Visit'");	
		while($token_count_pending_res = mysql_fetch_assoc($token_count_pending_sq))
		{			
		   array_push($id_created_array ,$token_count_pending_res['token_no']);		
    	   $token_count_pending++;		  
		}	
		$id_created = get_string_of_array_id_daybook($id_created_array);
		///////////////////////////////////////////////////////complete//////////////////////////////////////////////////////////////
		$id_complete_array = array();
		$token_count_complete = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Complete' and client_type='Client Visit'");
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{		
		  array_push($id_complete_array ,$token_count_complete_res['token_no']);
		  $token_count_complete++;
		}
		$id_complete = get_string_of_array_id_daybook($id_complete_array);
		
		//////////////////////////////////////////////////////////display count////////////////////////////////////////////////////////////////
		echo '<td align="center" width="70">'.'<a href="#bottom" title="Created: Client Visit"  onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Pending'.'\',\''.'Client Visit'.'\',\''.$id_created.'\')">'.'<center>'.$token_count_pending.'</center>'.'</a>
				
		'.'<a href="#bottom" onmouseover="" title="Completed: Client Visit"  onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Complete'.'\',\''.'Client Visit'.'\',\''.$id_complete.'\')">'.'<center>'.$token_count_complete.'</center>'.'</a>';
		
       ////////////////////////////////////////////////for approve/authorized  status///////////////////////////////////////////////////////////////////
		$count_array = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Complete' and client_type='Client Visit'");		
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{
		$id_array[$count_array] = $token_count_complete_res['token_no'];
		$count_array++;			
		}
	    ////////////////////////////////////////////////////////function call for find count from generic approve///////////////////////////////
		$count_of_generic_function_status_in_email = get_generic_status_counts($table_name,$selected_date,$id_array);
	
		
		////////////////////////////////////////////////////////function call for create string from array////////////////////////////////////////
		$id_hod = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[1]);
		//$id_gm = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[3]);
		
		////////////////////////////////////////////////////////to show counts//////////////////////////////////////////////////////////////////
		echo '<a href="#bottom" onmouseover="" title="Approved By HOD: Client Visit" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.'Client Visit'.'\',\''.$id_hod.'\')">'.'<center>'.sizeof($count_of_generic_function_status_in_email[0]).'</center>'.'</a>
		
		'.'<a href="#bottom" onmouseover="" title="Approved By Manager: Client Visit" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.'Client Visit'.'\',\''.$id_manager.'\')">'.'<center>'.sizeof($count_of_generic_function_status_in_email[1]).'</center>'.'</a></td>'; 
		///////////////////////////////////////////give total of dept wise/////////////////////////////////////////////		
		$total_client_visit_created += $token_count_pending;
		$total_client_visit_completed += $token_count_complete;
		$total_client_visit_hod += sizeof($count_of_generic_function_status_in_email[0]);
		$total_client_visit_manager += sizeof($count_of_generic_function_status_in_email[1]);
		//$total_client_visit_gm += sizeof($count_of_generic_function_status_in_email[2]);
		//$total_client_visit_admin += sizeof($count_of_generic_function_status_in_email[3]);
			
	}
	/////////////////////////////////////////show all row wise total//////////////////////////////////////////////////
   echo '<td>Created: '.$total_client_visit_created.'<br>Completed:'.$total_client_visit_completed.'<br>HOD:'.$total_client_visit_hod.'<br>Manager:'.$total_client_visit_manager.'</td>';	
			
	
	?>
	</tr>
	
	<tr style="background-color:#FFFF99"><th>Courier Inward</th>
	<?php
			
	$total_courier_inward_total=0;	
	$total_courier_inward_created=0;	
	$total_courier_inward_completed=0;	
	$total_courier_inward_hod=0;	
	$total_courier_inward_manager=0;	
	//$total_courier_inward_gm=0;	
	//$total_courier_inward_admin=0;		

	$count_of_generic_function_status_in_email = array();
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{	
	    $id_array = array();				   		 
		$table_name = 'client_info'; //////////save table name in variable
		
		///////////////////////////////////////////////////////////created token////////////////////////////////////////////////////
		$id_created_array = array();
		$token_count_pending= 0 ;
		$token_count_pending_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Pending' and client_type='Courier Inward'");	
		while($token_count_pending_res = mysql_fetch_assoc($token_count_pending_sq))
		{			
		   array_push($id_created_array ,$token_count_pending_res['token_no']);		
    	   $token_count_pending++;		  
		}	
		$id_created = get_string_of_array_id_daybook($id_created_array);
		///////////////////////////////////////////////////////complete//////////////////////////////////////////////////////////////
		$id_complete_array = array();
		$token_count_complete = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Complete' and client_type='Courier Inward'");
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{		
		  array_push($id_complete_array ,$token_count_complete_res['token_no']);
		  $token_count_complete++;
		}
		$id_complete = get_string_of_array_id_daybook($id_complete_array);
		
		//////////////////////////////////////////////////////////display count////////////////////////////////////////////////////////////////
		echo '<td align="center" width="70">'.'<a href="#bottom" title="Created: Courier Inward" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Pending'.'\',\''.'Courier Inward'.'\',\''.$id_created.'\')">'.'<center>'.$token_count_pending.'</center>'.'</a>
				
		'.'<a href="#bottom" onmouseover="" title="Completed: Courier Inward" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Complete'.'\',\''.'Courier Inward'.'\',\''.$id_complete.'\')">'.'<center>'.$token_count_complete.'</center>'.'</a>';
		
       ////////////////////////////////////////////////for approve/authorized  status///////////////////////////////////////////////////////////////////
		$count_array = 0;
		$token_count_complete_sq = mysql_query("select token_no from client_info where department='$dept_res[dept_no]' and date='$selected_date' and status='Complete' and client_type='Courier Inward'");		
		while($token_count_complete_res = mysql_fetch_assoc($token_count_complete_sq))
		{
		$id_array[$count_array] = $token_count_complete_res['token_no'];
		$count_array++;			
		}
	    ////////////////////////////////////////////////////////function call for find count from generic approve///////////////////////////////
		$count_of_generic_function_status_in_email = get_generic_status_counts($table_name,$selected_date,$id_array);
	
		
		////////////////////////////////////////////////////////function call for create string from array////////////////////////////////////////
		$id_hod = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[1]);
		//$id_gm = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_function_status_in_email[3]);
		
		////////////////////////////////////////////////////////to show counts//////////////////////////////////////////////////////////////////
		echo '<a href="#bottom" onmouseover="" title="Approved By HOD: Courier Inward" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.'Courier Inward'.'\',\''.$id_hod.'\')">'.'<center>'.sizeof($count_of_generic_function_status_in_email[0]).'</center>'.'</a>
		
		'.'<a href="#bottom" onmouseover="" title="Approved By Manager: Courier Inward" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Client Token\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.'Courier Inward'.'\',\''.$id_manager.'\')">'.'<center>'.sizeof($count_of_generic_function_status_in_email[1]).'</center>'.'</a></td>'; 
		///////////////////////////////////////////give total of dept wise/////////////////////////////////////////////		
		$total_courier_inward_created += $token_count_pending;
		$total_courier_inward_completed += $token_count_complete;
		$total_courier_inward_hod += sizeof($count_of_generic_function_status_in_email[0]);
		$total_courier_inward_manager += sizeof($count_of_generic_function_status_in_email[1]);
		//$total_courier_inward_gm += sizeof($count_of_generic_function_status_in_email[2]);
		//$total_courier_inward_admin += sizeof($count_of_generic_function_status_in_email[3]);
			
	}
	/////////////////////////////////////////show all row wise total//////////////////////////////////////////////////
   echo '<td>Created: '.$total_courier_inward_created.'<br>Completed:'.$total_courier_inward_completed.'<br>HOD:'.$total_courier_inward_hod.'<br>Manager:'.$total_courier_inward_manager.'</td>';
			
	
	?>
	</tr>
	
	<?php
}
elseif($types == 'Memo')
{
?>
<tr><th colspan="14"><center>Memo</center></th></tr>
<tr style="background-color:#FFFF99"><th>Low</th>
	<?php
	$total_memo_created_low=0;
	//$total_memo_seen_low=0;
	//$total_memo_memo_task_done_low=0;
	$total_memo_completed_low=0;
	//$total_memo_approve_low=0;
	//$total_memo_authorized_low=0;
	
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{       
	        $table_name = "memo_details";
			$id_memo_low_created_array = array();
			//$id_memo_low_seen_array = array();
			//$id_memo_low_memo_task_done_array = array();
			$id_memo_low_completed_array = array();
			$id_memo_low_approve_array = array();
			$id_memo_low_authorized_array = array();
			
			$memo_low_created= 0 ;
			//$memo_low_seen= 0 ;
			//$memo_low_memo_task_done= 0 ;
			$memo_low_completed= 0 ;
			$memo_low_approve=0;
			$memo_low_authorized= 0 ;
			
			///////////////////////////////////////for created memo////////////////////////////////////////////////////////////			
			$memo_low_created_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and issued_date='$selected_date' and priority='Low' and status='Created'");
			
			while($memo_low_created_res = mysql_fetch_assoc($memo_low_created_sq))
			{		
			  array_push($id_memo_low_created_array ,$memo_low_created_res['memo_code']);
			  $memo_low_created++;
			}
			$id_memo_low_created = get_string_of_array_id_daybook($id_memo_low_created_array);
			
			///////////////////////////////////////for seen memo////////////////////////////////////////////////////////////
			/*$memo_low_seen_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and issued_date='$selected_date' and priority='Low' and status='Seen'");
			while($memo_low_seen_res = mysql_fetch_assoc($memo_low_seen_sq))
			{		
			  array_push($id_memo_low_seen_array ,$memo_low_seen_res['memo_code']);
			  $memo_low_seen++;
			}
			$id_memo_low_seen = get_string_of_array_id_daybook($id_memo_low_seen_array);
			
			///////////////////////////////////////for Memo Task Done memo////////////////////////////////////////////////////////////
			$memo_low_memo_task_done_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and issued_date='$selected_date' and priority='Low' and status='Memo Task Done'");
			while($memo_low_memo_task_done_res = mysql_fetch_assoc($memo_low_memo_task_done_sq))
			{		
			  array_push($id_memo_low_memo_task_done_array ,$memo_low_memo_task_done_res['memo_code']);			
			  $memo_low_memo_task_done++;
			}
			$id_memo_low_memo_task_done = get_string_of_array_id_daybook($id_memo_low_memo_task_done_array);*/
			
			/////////////////////////////////////for completed memo//////////////////////////////////////////////////////////////////////
			$memo_low_completed_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and completed_date='$selected_date' and priority='Low' and status='Completed'");
			while($memo_low_completed_res = mysql_fetch_assoc($memo_low_completed_sq))
			{		
			  array_push($id_memo_low_completed_array ,$memo_low_completed_res['memo_code']);
			  $memo_low_completed++;
			}
			$id_memo_low_completed = get_string_of_array_id_daybook($id_memo_low_completed_array);
			
			/////////////////////////////////////for completed approve//////////////////////////////////////////////////////////////////////
			/*$memo_low_approve_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and approved_date='$selected_date' and priority='Low' and status='Approved'");
			while($memo_low_approve_res = mysql_fetch_assoc($memo_low_approve_sq ))
			{		
			  array_push($id_memo_low_approve_array ,$memo_low_approve_res['memo_code']);
			  $memo_low_approve++;
			}
			$id_memo_low_approve = get_string_of_array_id_daybook($id_memo_low_approve_array);*/
			
			/////////////////////////////////////for completed authoried//////////////////////////////////////////////////////////////////////
			/*$memo_low_authorized_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and authorized_date='$selected_date' and priority='Low' and status='Authorized'");
			while($memo_low_authorized_res = mysql_fetch_assoc($memo_low_authorized_sq ))
			{		
			  array_push($id_memo_low_authorized_array ,$memo_low_authorized_res['memo_code']);
			  $memo_low_authorized++;
			}
			$id_memo_low_authorized = get_string_of_array_id_daybook($id_memo_low_authorized_array);*/
		
		
			//////////////////////////////////to display counts///////////////////////////////////////////////////////////////////////////////
			echo '<td>'.'<a href="#bottom" onmouseover="" title="Low: Created" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.'Low'.'\',\''.$id_memo_low_created.'\')">'.'<center>'.$memo_low_created.'</center>'.'</a>		
		
		'.'<a href="#bottom" title="Low: Completed" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\''.'Low'.'\',\''.$id_memo_low_completed.'\')">'.'<center>'.$memo_low_completed.'</center>'.'</a></td>';
		
		/*<br>'.'Seen: '.'<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Seen'.'\',\''.'Low'.'\',\''.$id_memo_low_seen.'\')">'.$memo_low_seen.'</a>
		
		<br>'.'M.T.D: '.'<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Memo Task Done'.'\',\''.'Low'.'\',\''.$id_memo_low_memo_task_done.'\')">'.$memo_low_memo_task_done.'</a>*/
			
			$total_memo_created_low += $memo_low_created;
			//$total_memo_seen_low += $memo_low_seen;
			//$total_memo_memo_task_done_low += $memo_low_memo_task_done;
			$total_memo_completed_low += $memo_low_completed;
			//$total_memo_approve_low += $memo_low_approve;
			//$total_memo_authorized_low += $memo_low_authorized;
	}
			//echo '<td>Creat.: '.$total_memo_created_low.'<br>Seen: '.$total_memo_seen_low.'<br>M.T.D: '.$total_memo_memo_task_done_low.'<br>Comp.: '.$total_memo_completed_low.'<br>Auth.: '.$total_memo_authorized_low.'</td>';		
			echo '<td>Created: '.$total_memo_created_low.'<br>Completed:'.$total_memo_completed_low.'</td>';		
			
			
	
	?>
	</tr>
	
	<tr><th>Medium</th>
	<?php
			
			
	$total_memo_created_medium=0;
	//$total_memo_seen_medium=0;
	//$total_memo_memo_task_done_medium=0;
	$total_memo_completed_medium=0;
	//$total_memo_approve_medium=0;
	//$total_memo_authorized_medium=0;
	
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{       
	        $table_name = "memo_details";
			$id_memo_medium_created_array = array();
			//$id_memo_medium_seen_array = array();
			//$id_memo_medium_memo_task_done_array = array();
			$id_memo_medium_completed_array = array();
			$id_memo_medium_approve_array = array();
			$id_memo_medium_authorized_array = array();
			
			$memo_medium_created= 0 ;
			//$memo_medium_seen= 0 ;
			//$memo_medium_memo_task_done= 0 ;
			$memo_medium_completed= 0 ;
			$memo_medium_approve= 0 ;
			$memo_medium_authorized= 0 ;
			
			///////////////////////////////////////for created memo////////////////////////////////////////////////////////////			
			$memo_medium_created_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and issued_date='$selected_date' and priority='Medium' and status='Created'");
			
			while($memo_medium_created_res = mysql_fetch_assoc($memo_medium_created_sq))
			{		
			  array_push($id_memo_medium_created_array ,$memo_medium_created_res['memo_code']);
			  $memo_medium_created++;
			}
			$id_memo_medium_created = get_string_of_array_id_daybook($id_memo_medium_created_array);
			
			///////////////////////////////////////for seen memo////////////////////////////////////////////////////////////
			/*$memo_medium_seen_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and issued_date='$selected_date' and priority='Medium' and status='Seen'");
			while($memo_medium_seen_res = mysql_fetch_assoc($memo_medium_seen_sq))
			{		
			  array_push($id_memo_medium_seen_array ,$memo_medium_seen_res['memo_code']);
			  $memo_medium_seen++;
			}
			$id_memo_medium_seen = get_string_of_array_id_daybook($id_memo_medium_seen_array);
			
			///////////////////////////////////////for Memo Task Done memo////////////////////////////////////////////////////////////
			$memo_medium_memo_task_done_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and issued_date='$selected_date' and priority='Medium' and status='Memo Task Done'");
			while($memo_medium_memo_task_done_res = mysql_fetch_assoc($memo_medium_memo_task_done_sq))
			{		
			  array_push($id_memo_medium_memo_task_done_array ,$memo_medium_memo_task_done_res['memo_code']);
			  $memo_medium_memo_task_done++;
			}
			$id_memo_medium_memo_task_done = get_string_of_array_id_daybook($id_memo_medium_memo_task_done_array);*/
			
			
			
			/////////////////////////////////////for completed memo//////////////////////////////////////////////////////////////////////
			$memo_medium_completed_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and completed_date='$selected_date' and priority='Medium' and status='Completed'");
			while($memo_medium_completed_res = mysql_fetch_assoc($memo_medium_completed_sq))
			{		
			  array_push($id_memo_medium_completed_array ,$memo_medium_completed_res['memo_code']);
			  $memo_medium_completed++;
			}
			$id_memo_medium_completed = get_string_of_array_id_daybook($id_memo_medium_completed_array);
			
			
			/////////////////////////////////////for approve//////////////////////////////////////////////////////////////////////
			/*$memo_medium_approve_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and approved_date='$selected_date' and priority='Medium' and status='Approved'");
			while($memo_medium_approve_res = mysql_fetch_assoc($memo_medium_approve_sq ))
			{		
			  array_push($id_memo_medium_approve_array ,$memo_medium_approve_res['memo_code']);
			  $memo_medium_approve++;
			}
			$id_memo_medium_approve = get_string_of_array_id_daybook($id_memo_medium_approve_array);
			
			/////////////////////////////////////for  authoried//////////////////////////////////////////////////////////////////////
			$memo_medium_authorized_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and authorized_date='$selected_date' and priority='Medium' and status='Authorized'");
			while($memo_medium_authorized_res = mysql_fetch_assoc($memo_medium_authorized_sq ))
			{		
			  array_push($id_memo_medium_authorized_array ,$memo_medium_authorized_res['memo_code']);
			  $memo_medium_authorized++;
			}
			$id_memo_medium_authorized = get_string_of_array_id_daybook($id_memo_medium_authorized_array);
		*/
			//////////////////////////////////to display counts///////////////////////////////////////////////////////////////////////////////
			echo '<td>'.'<a href="#bottom" onmouseover="" title="Medium: Created" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.'Medium'.'\',\''.$id_memo_medium_created.'\')">'.'<center>'.$memo_medium_created.'</center>'.'</a>	
		
		'.'<a href="#bottom" onmouseover="" title="Medium: Completed" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\''.'Medium'.'\',\''.$id_memo_medium_completed.'\')">'.'<center>'.$memo_medium_completed.'</center>'.'</a></td>';
		
		
			/*<br>'.'Seen: '.'<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Seen'.'\',\''.'Medium'.'\',\''.$id_memo_medium_seen.'\')">'.$memo_medium_seen.'</a>
		
		<br>'.'M.T.D: '.'<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Memo Task Done'.'\',\''.'Medium'.'\',\''.$id_memo_medium_memo_task_done.'\')">'.$memo_medium_memo_task_done.'</a>*/
			
			$total_memo_created_medium += $memo_medium_created;
			//$total_memo_seen_medium += $memo_medium_seen;
			//$total_memo_memo_task_done_medium += $memo_medium_memo_task_done;
			$total_memo_completed_medium += $memo_medium_completed;
		//	$total_memo_approve_medium += $memo_medium_approve;
		//	$total_memo_authorized_medium += $memo_medium_authorized;
	}
			//echo '<td>Creat.: '.$total_memo_created_medium.'<br>Seen: '.$total_memo_seen_medium.'<br>M.T.D: '.$total_memo_memo_task_done_medium.'<br>Comp.: '.$total_memo_completed_medium.'<br>Auth.: '.$total_memo_authorized_medium.'</td>';		
			
			echo '<td>Created: '.$total_memo_created_medium.'<br>Completed:'.$total_memo_completed_medium.'</td>';		
	
	?>
	</tr>
	
	<tr style="background-color:#FFFF99"><th>High</th>
	<?php
	$total_memo_created_high=0;
	//$total_memo_seen_high=0;
	//$total_memo_memo_task_done_high=0;
	$total_memo_completed_high=0;
	//$total_memo_approve_high=0;
	//$total_memo_authorized_high=0;
	
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{       
	        $table_name = "memo_details";
			$id_memo_high_created_array = array();
			//$id_memo_high_seen_array = array();
			//$id_memo_high_memo_task_done_array = array();
			$id_memo_high_completed_array = array();
			$id_memo_high_approve_array = array();
			$id_memo_high_authorized_array = array();
			
			$memo_high_created= 0 ;
			//$memo_high_seen= 0 ;
			//$memo_high_memo_task_done= 0 ;
			$memo_high_completed= 0 ;
			$memo_high_approve= 0 ;
			$memo_high_authorized= 0 ;
			
			///////////////////////////////////////for created memo////////////////////////////////////////////////////////////			
			$memo_high_created_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and issued_date='$selected_date' and priority='High' and status='Created'");
			
			while($memo_high_created_res = mysql_fetch_assoc($memo_high_created_sq))
			{		
			  array_push($id_memo_high_created_array ,$memo_high_created_res['memo_code']);
			  $memo_high_created++;
			}
			$id_memo_high_created = get_string_of_array_id_daybook($id_memo_high_created_array);
			
			///////////////////////////////////////for seen memo////////////////////////////////////////////////////////////
			/*$memo_high_seen_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and issued_date='$selected_date' and priority='High' and status='Seen'");
			while($memo_high_seen_res = mysql_fetch_assoc($memo_high_seen_sq))
			{		
			  array_push($id_memo_high_seen_array ,$memo_high_seen_res['memo_code']);
			  $memo_high_seen++;
			}
			$id_memo_high_seen = get_string_of_array_id_daybook($id_memo_high_seen_array);
			
			///////////////////////////////////////for Memo Task Done memo////////////////////////////////////////////////////////////
			$memo_high_memo_task_done_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and issued_date='$selected_date' and priority='High' and status='Memo Task Done'");
			while($memo_high_memo_task_done_res = mysql_fetch_assoc($memo_high_memo_task_done_sq))
			{		
			  array_push($id_memo_high_memo_task_done_array ,$memo_high_memo_task_done_res['memo_code']);
			  $memo_high_memo_task_done++;
			}
			$id_memo_high_memo_task_done = get_string_of_array_id_daybook($id_memo_high_memo_task_done_array);*/
			
			/////////////////////////////////////for completed memo//////////////////////////////////////////////////////////////////////
			$memo_high_completed_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and completed_date='$selected_date' and priority='High' and status='Completed'");
			while($memo_high_completed_res = mysql_fetch_assoc($memo_high_completed_sq))
			{		
			  array_push($id_memo_high_completed_array ,$memo_high_completed_res['memo_code']);
			  $memo_high_completed++;
			}
			$id_memo_high_completed = get_string_of_array_id_daybook($id_memo_high_completed_array);
			
			
			/////////////////////////////////////for approve//////////////////////////////////////////////////////////////////////
			/*$memo_high_approve_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and approved_date='$selected_date' and priority='High' and status='Approved'");
			while($memo_high_approve_res = mysql_fetch_assoc($memo_high_approve_sq ))
			{		
			  array_push($id_memo_high_approve_array ,$memo_high_approve_res['memo_code']);
			  $memo_high_approve++;
			}
			$id_memo_high_approve = get_string_of_array_id_daybook($id_memo_high_approve_array);
			
			/////////////////////////////////////for completed authoried//////////////////////////////////////////////////////////////////////
			$memo_high_authorized_sq = mysql_query("select memo_code from memo_details where created_by_department='$dept_res[dept_no]' and authorized_date='$selected_date' and priority='High' and status='Authorized'");
			while($memo_high_authorized_res = mysql_fetch_assoc($memo_high_authorized_sq ))
			{		
			  array_push($id_memo_high_authorized_array ,$memo_high_authorized_res['memo_code']);
			  $memo_high_authorized++;
			}
			$id_memo_high_authorized = get_string_of_array_id_daybook($id_memo_high_authorized_array);*/
		
			//////////////////////////////////to display counts///////////////////////////////////////////////////////////////////////////////
			echo '<td>'.'<a href="#bottom" title="High: Created " onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.'High'.'\',\''.$id_memo_high_created.'\')">'.'<center>'.$memo_high_created.'</center>'.'</a>
				
		'.'<a href="#bottom" title="High: Completed " onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\''.'High'.'\',\''.$id_memo_high_completed.'\')">'.'<center>'.$memo_high_completed.'</center>'.'</a></td>';
			
			
			/*<br>'.'Seen: '.'<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Seen'.'\',\''.'High'.'\',\''.$id_memo_high_seen.'\')">'.$memo_high_seen.'</a>
		
		<br>'.'M.T.D: '.'<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Memo\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Memo Task Done'.'\',\''.'High'.'\',\''.$id_memo_high_memo_task_done.'\')">'.$memo_high_memo_task_done.'</a>*/
			$total_memo_created_high += $memo_high_created;
			//$total_memo_seen_high += $memo_high_seen;
			//$total_memo_memo_task_done_high += $memo_high_memo_task_done;
			$total_memo_completed_high += $memo_high_completed;
			//$total_memo_approve_high += $memo_high_approve;
			//$total_memo_authorized_high += $memo_high_authorized;
	}
			//echo '<td>Creat.: '.$total_memo_created_high.'<br>Seen: '.$total_memo_seen_high.'<br>M.T.D: '.$total_memo_memo_task_done_high.'<br>Comp.: '.$total_memo_completed_high.'<br>Auth.: '.$total_memo_authorized_high.'</td>';		
			
			echo '<td>Created: '.$total_memo_created_high.'<br>Completed:'.$total_memo_completed_high.'</td>';		
	
	?>
	</tr>
<?php
}
elseif($types == 'Courier Inward')
{
?>
<tr><th colspan="13"><center>Courier Inward</center></th></tr>
<tr style="background-color:#FFFF99"><th>Small Envelop</th>
<?php
	
	$total_coutier_inward_smoll_envelop_received_dept=0;
	$total_coutier_inward_smoll_envelop_acknowledge_dept=0;
	//$total_coutier_inward_smoll_envelop_approve_dept=0;
	//$total_coutier_inward_smoll_envelop_authorized_dept=0;	
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{       
	        $total_coutier_inward_smoll_envelop_received=0;
			$total_coutier_inward_smoll_envelop_acknowledge=0;
			//$total_coutier_inward_smoll_envelop_approve=0;
			//$total_coutier_inward_smoll_envelop_authorized=0;

            $id_coutier_inward_smoll_envelop_received_array = array();
            $id_coutier_inward_smoll_envelop_acknowledge_array = array();
           // $id_coutier_inward_smoll_envelop_approve_array = array();
           // $id_coutier_inward_smoll_envelop_authorized_array = array();
	        $table_name = "courier_inword";
			$courier_smoll_envelop_received_count=0;
            $courier_smoll_envelop_acknowledge_count=0;
            //$courier_smoll_envelop_approve_count=0;
           // $courier_smoll_envelop_authorized_count=0;
	        $emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
			while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
			{
			$sq_courier_inward_smoll_envelop_received = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and recieved_date='$selected_date' and type='small envelop' and status='Recieved'");
			while($courier_inward_smoll_envelop_received = mysql_fetch_assoc($sq_courier_inward_smoll_envelop_received))
			{
            array_push($id_coutier_inward_smoll_envelop_received_array ,$courier_inward_smoll_envelop_received['courier_code']);
           	$courier_smoll_envelop_received_count++;
            }
            $id_courier_inward_smoll_envelop_received = get_string_of_array_id_daybook($id_coutier_inward_smoll_envelop_received_array);

			$courier_inward_smoll_envelop_acknowledge = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and acknowledge_date='$selected_date' and type='small envelop' and status='Acknowledged'");
			while($courier_inward_smoll_envelop_acknowledge = mysql_fetch_assoc($courier_inward_smoll_envelop_acknowledge))
			{
             array_push($id_coutier_inward_smoll_envelop_received_array ,$courier_inward_smoll_envelop_acknowledge['courier_code']);
           	 $courier_smoll_envelop_acknowledge_count++;
            }
            $id_courier_inward_smoll_envelop_acknowledge = get_string_of_array_id_daybook($id_coutier_inward_smoll_envelop_acknowledge_array);
            
			/*$courier_inward_smoll_envelop_approve = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and approved_date='$selected_date' and type='small envelop' and status='Approved'");
			while($courier_inward_smoll_envelop_approve = mysql_fetch_assoc($courier_inward_smoll_envelop_approve))
			{
             array_push($id_coutier_inward_smoll_envelop_approve_array ,$courier_inward_smoll_envelop_approve['courier_code']);
           	 $courier_smoll_envelop_approve_count++;
            }
            $id_courier_inward_smoll_envelop_approve = get_string_of_array_id_daybook($id_coutier_inward_smoll_envelop_approve_array);

			$courier_inward_smoll_envelop_authorized = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and authorized_date='$selected_date' and type='small envelop' and status='Authorize'");
			while($courier_inward_smoll_envelop_authorized = mysql_fetch_assoc($courier_inward_smoll_envelop_authorized))
			{
             array_push($id_coutier_inward_smoll_envelop_authorized_array ,$courier_inward_smoll_envelop_authorized['courier_code']);
           	 $courier_smoll_envelop_authorized_count++;
            }*/
            //$id_courier_inward_smoll_envelop_authorized = get_string_of_array_id_daybook($id_coutier_inward_smoll_envelop_authorized_array);	

			$total_coutier_inward_smoll_envelop_received += $courier_smoll_envelop_received_count;
			$total_coutier_inward_smoll_envelop_acknowledge += $courier_smoll_envelop_acknowledge_count;
			//$total_coutier_inward_smoll_envelop_approve += $courier_smoll_envelop_approve_count;
			//$total_coutier_inward_smoll_envelop_authorized += $courier_smoll_envelop_authorized_count;
			
			}		
			echo '<td>'.'<a href="#bottom" onmouseover="" title="Small Envelop: Received " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Inward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Recieved'.'\',\''.'Small Envelop'.'\',\''.$id_courier_inward_smoll_envelop_received.'\')">'.'<center>'.$courier_smoll_envelop_received_count.'</center>'.'</a>
		
		'.'<a href="#bottom" onmouseover="" title="Small Envelop: Acknowledged " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Inward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Seen'.'\',\''.'Small Envelop'.'\',\''.$id_courier_inward_smoll_envelop_acknowledge.'\')">'.'<center>'.$courier_smoll_envelop_acknowledge_count.'</center>'.'</a></a></td>';		
		
		/*$total_coutier_inward_smoll_envelop_received_dept += $total_coutier_inward_smoll_envelop_received;
		$total_coutier_inward_smoll_envelop_acknowledge_dept += $total_coutier_inward_smoll_envelop_acknowledge;
		$total_coutier_inward_smoll_envelop_approve_dept += $total_coutier_inward_smoll_envelop_approve;
		$total_coutier_inward_smoll_envelop_authorized_dept += $total_coutier_inward_smoll_envelop_authorized;*/
		$total_coutier_inward_smoll_envelop_received_dept += $courier_smoll_envelop_received_count;
		$total_coutier_inward_smoll_envelop_acknowledge_dept += $courier_smoll_envelop_acknowledge_count;
		//$total_coutier_inward_smoll_envelop_approve_dept += $courier_smoll_envelop_approve_count;
		//$total_coutier_inward_smoll_envelop_authorized_dept += $courier_smoll_envelop_authorized_count;
			
	}	
			
	echo '<td>Received:'.$total_coutier_inward_smoll_envelop_received_dept.'<br>Acked.: '.$total_coutier_inward_smoll_envelop_acknowledge_dept.'</td>';		

?>
	</tr>	
	<tr><th>Medium Envelop</th>
<?php
	
	$total_coutier_inward_medium_envelop_received_dept=0;
	$total_coutier_inward_medium_envelop_acknowledge_dept=0;
	//$total_coutier_inward_medium_envelop_approve_dept=0;
	//$total_coutier_inward_medium_envelop_authorized_dept=0;	
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{       
	        $total_coutier_inward_medium_envelop_received=0;
			$total_coutier_inward_medium_envelop_acknowledge=0;
			//$total_coutier_inward_medium_envelop_approve=0;
			//$total_coutier_inward_medium_envelop_authorized=0;	
	        $table_name = "courier_inword";
			
            $id_coutier_inward_medium_envelop_received_array = array();
            $id_coutier_inward_medium_envelop_acknowledge_array = array();
            //$id_coutier_inward_medium_envelop_approve_array = array();
           // $id_coutier_inward_medium_envelop_authorized_array = array();
           
            $courier_medium_envelop_received_count=0;
            $courier_medium_envelop_acknowledge_count=0;
           // $courier_medium_envelop_approve_count=0;
           // $courier_medium_envelop_authorized_count=0;

	        $emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
			while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
			{
			$courier_inward_medium_envelop_received_sq = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and recieved_date='$selected_date' and type='medium envelop' and status='Recieved'");
			while($courier_inward_medium_envelop_received = mysql_fetch_assoc($courier_inward_medium_envelop_received_sq))
			{
            array_push($id_coutier_inward_medium_envelop_received_array ,$courier_inward_medium_envelop_received['courier_code']);
           	$courier_medium_envelop_received_count++;
            }
            $id_courier_inward_medium_envelop_received = get_string_of_array_id_daybook($id_coutier_inward_medium_envelop_received_array);

			$courier_inward_medium_envelop_acknowledge = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and acknowledge_date='$selected_date' and type='medium envelop' and status='Acknowledged'");
			while($courier_inward_medium_envelop_acknowledge = mysql_fetch_assoc($courier_inward_medium_envelop_acknowledge))
			{
            array_push($id_coutier_inward_medium_envelop_acknowledge_array ,$courier_inward_medium_envelop_acknowledge['courier_code']);
           	$courier_medium_envelop_acknowledge_count++;
            }
            $id_courier_inward_medium_envelop_acknowledge = get_string_of_array_id_daybook($id_coutier_inward_medium_envelop_acknowledge_array);

			/*$courier_inward_medium_envelop_approve = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and approved_date='$selected_date' and type='medium envelop' and status='Approved'");
			while($courier_inward_medium_envelop_approve = mysql_fetch_assoc($courier_inward_medium_envelop_approve))
			{
            array_push($id_coutier_inward_medium_envelop_approve_array ,$courier_inward_medium_envelop_approve['courier_code']);
           	$courier_medium_envelop_approve_count++;
            }
            $id_courier_inward_medium_envelop_approve = get_string_of_array_id_daybook($id_coutier_inward_medium_envelop_approve_array);
			

            $courier_inward_medium_envelop_authorized = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and authorized_date='$selected_date' and type='medium envelop' and status='Authorize'");
			while($courier_inward_medium_envelop_authorized = mysql_fetch_assoc($courier_inward_medium_envelop_authorized))
			{
            array_push($id_coutier_inward_medium_envelop_authorized_array ,$courier_inward_medium_envelop_authorized['courier_code']);
           	$courier_medium_envelop_authorized_count++;
            }
            $id_courier_inward_medium_envelop_authorized = get_string_of_array_id_daybook($id_coutier_inward_medium_envelop_authorized_array);*/

			$total_coutier_inward_medium_envelop_received += $courier_medium_envelop_received_count;
			$total_coutier_inward_medium_envelop_acknowledge += $courier_medium_envelop_acknowledge_count;
			//$total_coutier_inward_medium_envelop_approve += $courier_medium_envelop_approve_count;
			//$total_coutier_inward_medium_envelop_authorized += $courier_medium_envelop_authorized_count;
			
			}		
			echo '<td>'.'<a href="#bottom" onmouseover="" title="Medium Envelop: Received " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Inward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Recieved'.'\',\''.'Medium Envelop'.'\',\''.$id_courier_inward_medium_envelop_received.'\')">'.'<center>'.$courier_medium_envelop_received_count.'</center>'.'</a>
		
		'.'<a href="#bottom" onmouseover="" title="Medium Envelop: Acknowledged " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Inward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Acknowledged'.'\',\''.'Medium Envelop'.'\',\''.$id_courier_inward_medium_envelop_acknowledge.'\')">'.'<center>'.$courier_medium_envelop_acknowledge_count.'</center>'.'</a></a></td>';		
		
		/*$total_coutier_inward_medium_envelop_received_dept += $total_coutier_inward_medium_envelop_received;
		$total_coutier_inward_medium_envelop_acknowledge_dept += $total_coutier_inward_medium_envelop_acknowledge;
		$total_coutier_inward_medium_envelop_approve_dept += $total_coutier_inward_medium_envelop_approve;
		$total_coutier_inward_medium_envelop_authorized_dept += $total_coutier_inward_medium_envelop_authorized;*/
		$total_coutier_inward_medium_envelop_received_dept += $courier_medium_envelop_received_count;
		$total_coutier_inward_medium_envelop_acknowledge_dept += $courier_medium_envelop_acknowledge_count;
		//$total_coutier_inward_medium_envelop_approve_dept += $courier_medium_envelop_approve_count;
		//$total_coutier_inward_medium_envelop_authorized_dept += $courier_medium_envelop_authorized_count;
			
	}	
			
	echo '<td>Received:'.$total_coutier_inward_medium_envelop_received_dept.'<br>Acked.: '.$total_coutier_inward_medium_envelop_acknowledge_dept.'</td>';		

?>
	</tr>
	
	<tr style="background-color:#FFFF99"><th>Large Envelop</th>
<?php

	$total_coutier_inward_large_envelop_received_dept=0;
	$total_coutier_inward_large_envelop_acknowledge_dept=0;
	//$total_coutier_inward_large_envelop_approve_dept=0;
	//$total_coutier_inward_large_envelop_authorized_dept=0;	
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{       
	        $total_coutier_inward_large_envelop_received=0;
			$total_coutier_inward_large_envelop_acknowledge=0;
			//$total_coutier_inward_large_envelop_approve=0;
			//$total_coutier_inward_large_envelop_authorized=0;	
	        $table_name = "courier_inword";
			
            $id_coutier_inward_large_envelop_received_array = array();
            $id_coutier_inward_large_envelop_acknowledge_array = array();
           // $id_coutier_inward_large_envelop_approve_array = array();
            //$id_coutier_inward_large_envelop_authorized_array = array();
           
            $courier_large_envelop_received_count=0;
            $courier_large_envelop_acknowledge_count=0;
           // $courier_large_envelop_approve_count=0;
           // $courier_large_envelop_authorized_count=0;
            
	        $emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
			while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
			{
			$courier_inward_large_envelop_received_sq = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and recieved_date='$selected_date' and type='large envelop' and status='Recieved'");
			while($courier_inward_large_envelop_received = mysql_fetch_assoc($courier_inward_large_envelop_received_sq))
			{
            array_push($id_coutier_inward_large_envelop_received_array ,$courier_inward_large_envelop_received['courier_code']);
           	$courier_large_envelop_received_count++;
            }
            $id_courier_inward_large_envelop_received = get_string_of_array_id_daybook($id_coutier_inward_large_envelop_received_array);


			$courier_inward_large_envelop_acknowledge_sq = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and acknowledge_date='$selected_date' and type='large envelop' and status='Acknowledged'");
			while($courier_inward_large_envelop_acknowledge = mysql_fetch_assoc($courier_inward_large_envelop_acknowledge_sq))
			{
            array_push($id_coutier_inward_large_envelop_acknowledge_array ,$courier_inward_large_envelop_acknowledge['courier_code']);
           	$courier_large_envelop_acknowledge_count++;
            }
            $id_courier_inward_large_envelop_acknowledge = get_string_of_array_id_daybook($id_coutier_inward_large_envelop_acknowledge_array);

			/*$courier_inward_large_envelop_approve_sq = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and approved_date='$selected_date' and type='large envelop' and status='Approved'");
			while($courier_inward_large_envelop_approve = mysql_fetch_assoc($courier_inward_large_envelop_approve_sq))
			{
            array_push($id_coutier_inward_large_envelop_approve_array ,$courier_inward_large_envelop_approve['courier_code']);
           	$courier_large_envelop_approve_count++;
            }
            $id_courier_inward_large_envelop_approve = get_string_of_array_id_daybook($id_coutier_inward_large_envelop_approve_array);


			$courier_inward_large_envelop_authorized_sq = mysql_query("select courier_code from courier_inword where assigned_to='$emp_dept_list_res[emp_no]' and authorized_date='$selected_date' and type='large envelop' and status='Authorize'");
			while($courier_inward_large_envelop_authorized = mysql_fetch_assoc($courier_inward_large_envelop_authorized_sq))
			{
            array_push($id_coutier_inward_large_envelop_authorized_array ,$courier_inward_large_envelop_authorized['courier_code']);
           	$courier_large_envelop_authorized_count++;
            }
            $id_courier_inward_large_envelop_authorized = get_string_of_array_id_daybook($id_coutier_inward_large_envelop_authorized_array);*/

			$total_coutier_inward_large_envelop_received += $courier_large_envelop_received_count;
			$total_coutier_inward_large_envelop_acknowledge += $courier_large_envelop_acknowledge_count;
			//$total_coutier_inward_large_envelop_approve += $courier_large_envelop_approve_count;
			//$total_coutier_inward_large_envelop_authorized += $courier_large_envelop_authorized_count;
			
			}		
		echo '<td>'.'<a href="#bottom" onmouseover="" title="Large Envelop: Received " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Inward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Recieved'.'\',\''.'Large Envelop'.'\',\''.$id_courier_inward_large_envelop_received.'\')">'.'<center>'.$courier_large_envelop_received_count.'</center>'.'</a>
		
		'.'<a href="#bottom" onmouseover="" title="Large Envelop: Acknowledged " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Inward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Acknowledged'.'\',\''.'Large Envelop'.'\',\''.$id_courier_inward_large_envelop_acknowledge.'\')">'.'<center>'.$courier_large_envelop_acknowledge_count.'</center>'.'</a></a></td>';		
		
		/*$total_coutier_inward_large_envelop_received_dept += $total_coutier_inward_large_envelop_received;
		$total_coutier_inward_large_envelop_acknowledge_dept += $total_coutier_inward_large_envelop_acknowledge;
		$total_coutier_inward_large_envelop_approve_dept += $total_coutier_inward_large_envelop_approve;
		$total_coutier_inward_large_envelop_authorized_dept += $total_coutier_inward_large_envelop_authorized;
			*/
		$total_coutier_inward_large_envelop_received_dept += $courier_large_envelop_received_count;
		$total_coutier_inward_large_envelop_acknowledge_dept += $courier_large_envelop_acknowledge_count;
		//$total_coutier_inward_large_envelop_approve_dept += $courier_large_envelop_approve_count;
		//$total_coutier_inward_large_envelop_authorized_dept += $courier_large_envelop_authorized_count;
	}			
	echo '<td>Received:'.$total_coutier_inward_large_envelop_received_dept.'<br>Acked.: '.$total_coutier_inward_large_envelop_acknowledge_dept.'</td>';	


?>
	</tr>
<?php
}	
elseif($types == 'Courier Outward')
{
?>
<tr><th colspan="13"><center>Courier Outward</center></th></tr>
<tr style="background-color:#FFFF99"><th>Small Envelop</th>
	<?php
$total_coutier_inward_count=0;
$total_coutier_outward_smoll_envelop_created_dept=0;
//$total_coutier_outward_smoll_envelop_approved_dept=0;
//$total_coutier_outward_smoll_envelop_authorized_dept=0;
$total_coutier_outward_smoll_envelop_dispatched_dept=0;	
$total_coutier_outward_smoll_envelop_delivered_dept=0;

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        
            $total_coutier_outward_smoll_envelop_created=0;
			//$total_coutier_outward_smoll_envelop_approved=0;
			//$total_coutier_outward_smoll_envelop_authorized=0;
			$total_coutier_outward_smoll_envelop_dispatched=0;
	        $total_coutier_outward_smoll_envelop_delivered=0;

            $id_coutier_outward_smoll_envelop_created_array = array();
           // $id_coutier_outward_smoll_envelop_approved_array = array();
            //$id_coutier_outward_smoll_envelop_authorized_array = array();
            $id_coutier_outward_smoll_envelop_dispatched_array = array(); 
            $id_coutier_outward_smoll_envelop_delivered_array = array();

	        $table_name = "courier_details";
			$courier_outward_smoll_envelop_created_count=0;
            //$courier_outward_smoll_envelop_approved_count=0;
           // $courier_outward_smoll_envelop_authorized_count=0;
            $courier_outward_smoll_envelop_dispatched_count=0;
            $courier_outward_smoll_envelop_delivered_count=0;

	        
            $courier_outward__smoll_envelop_created_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and created_date='$selected_date' and status='Created' and type='small envelop'");
			while($courier_outward_smoll_envelop_created = mysql_fetch_assoc($courier_outward__smoll_envelop_created_sq))
			{
            array_push($id_coutier_outward_smoll_envelop_created_array ,$courier_outward_smoll_envelop_created['courier_code']);
           	$courier_outward_smoll_envelop_created_count++;
            }
             
            $id_courier_outward_smoll_envelop_created = get_string_of_array_id_daybook($id_coutier_outward_smoll_envelop_created_array);
            
			/*$courier_outward_smoll_envelop_approved_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and approved_date='$selected_date' and status='Approved' and  type='small envelop'");
			while($courier_outward_smoll_envelop_approved = mysql_fetch_assoc($courier_outward_smoll_envelop_approved_sq))
			{
             array_push($id_coutier_outward_smoll_envelop_approved_array ,$courier_outward_smoll_envelop_approved['courier_code']);
             $courier_outward_smoll_envelop_approved_count++;
            }

            $id_courier_outward_smoll_envelop_approved = get_string_of_array_id_daybook($id_coutier_outward_smoll_envelop_approved_array);	

			$courier_outward_smoll_envelop_authorized_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and authorized_date='$selected_date' and status='Authorized' and type='small envelop'");
			while($courier_outward_smoll_envelop_authorized = mysql_fetch_assoc($courier_outward_smoll_envelop_authorized_sq))
			{
            array_push($id_coutier_outward_smoll_envelop_authorized_array ,$courier_outward_smoll_envelop_authorized['courier_code']);
            $courier_outward_smoll_envelop_authorized_count++;
            }
            $id_courier_outward_smoll_envelop_authorized = get_string_of_array_id_daybook($id_coutier_outward_smoll_envelop_authorized_array);*/

			$courier_outward_smoll_envelop_dispatched_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and dispatched_on='$selected_date' and status='Dispatched' and type='small envelop'");
			while($courier_outward_smoll_envelop_dispatched = mysql_fetch_assoc($courier_outward_smoll_envelop_dispatched_sq))
			{
            array_push($id_coutier_outward_smoll_envelop_dispatched_array ,$courier_outward_smoll_envelop_dispatched['courier_code']);
             $courier_outward_smoll_envelop_dispatched_count++; 
            }
            $id_courier_outward_smoll_envelop_dispatched = get_string_of_array_id_daybook($id_coutier_outward_smoll_envelop_dispatched_array);	
            
            $courier_outward_smoll_envelop_delivered_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and delivered_date='$selected_date' and status='Delivered' and type='small envelop'");
			while($courier_outward_smoll_envelop_delivered = mysql_fetch_assoc($courier_outward_smoll_envelop_delivered_sq))
			{
            array_push($id_coutier_outward_smoll_envelop_delivered_array ,$courier_outward_smoll_envelop_delivered['courier_code']);
             $courier_outward_smoll_envelop_delivered_count++; 
            }
            $id_courier_outward_smoll_envelop_delivered = get_string_of_array_id_daybook($id_coutier_outward_smoll_envelop_delivered_array);	

			$total_coutier_outward_smoll_envelop_created += $courier_outward_smoll_envelop_created_count;
			//$total_coutier_outward_smoll_envelop_approved += $courier_outward_smoll_envelop_approved_count;
			//$total_coutier_outward_smoll_envelop_authorized += $courier_outward_smoll_envelop_authorized_count;
			$total_coutier_outward_smoll_envelop_dispatched += $courier_outward_smoll_envelop_dispatched_count;
			$total_coutier_outward_smoll_envelop_delivered +=  $courier_outward_smoll_envelop_delivered_count;

		 echo '<td>'.'<a href="#bottom" onmouseover="" title="Small Envelop: Created " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Outward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.'Small Envelop'.'\',\''.$id_courier_outward_smoll_envelop_created.'\')">'.'<center>'.$courier_outward_smoll_envelop_created_count.'</center>'.'</a>
		
		'.'<a href="#bottom" onmouseover="" title="Small Envelop: Dispatched " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Outward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Dispatched'.'\',\''.'Small Envelop'.'\',\''.$id_courier_outward_smoll_envelop_dispatched.'\')">'.'<center>'.$courier_outward_smoll_envelop_dispatched_count.'</center>'.'</a>

        '.'<a href="#bottom" onmouseover="" title="Small Envelop: Delivered " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Outward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Delivered'.'\',\''.'Small Envelop'.'\',\''.$id_courier_outward_smoll_envelop_delivered.'\')">'.'<center>'. $courier_outward_smoll_envelop_delivered_count.'</center>'.'</a></td>';		
		
		$total_coutier_outward_smoll_envelop_created_dept += $total_coutier_outward_smoll_envelop_created;
		//$total_coutier_outward_smoll_envelop_approved_dept += $total_coutier_outward_smoll_envelop_approved;
		//$total_coutier_outward_smoll_envelop_authorized_dept += $total_coutier_outward_smoll_envelop_authorized;
		$total_coutier_outward_smoll_envelop_dispatched_dept += $total_coutier_outward_smoll_envelop_dispatched;
        $total_coutier_outward_smoll_envelop_delivered_dept += $total_coutier_outward_smoll_envelop_delivered;

        //////////////////////////////////////////////////////////////////////////////////////////////
		
}
		echo '<td>'.'Created:'.$total_coutier_outward_smoll_envelop_created_dept.'<br>'.             
              'Dispatched:'.$total_coutier_outward_smoll_envelop_dispatched_dept.'<br>'.
              'Delivered:'.$total_coutier_outward_smoll_envelop_delivered_dept.'<br>'.'</td>';		
?>

	</tr>
	
	<tr><th>Medium Envelop</th>
	<?php
$total_coutier_outward_medium_envelop_created_dept=0;
//$total_coutier_outward_medium_envelop_approved_dept=0;
//$total_coutier_outward_medium_envelop_authorized_dept=0;
$total_coutier_outward_medium_envelop_dispatched_dept=0;	
$total_coutier_outward_medium_envelop_delivered_dept=0;

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        
            $total_coutier_outward_medium_envelop_created=0;
			//$total_coutier_outward_medium_envelop_approved=0;
			//$total_coutier_outward_medium_envelop_authorized=0;
			$total_coutier_outward_medium_envelop_dispatched=0;
	        $total_coutier_outward_medium_envelop_delivered=0;

            $id_coutier_outward_medium_envelop_created_array = array();
            //$id_coutier_outward_medium_envelop_approved_array = array();
            //$id_coutier_outward_medium_envelop_authorized_array = array();
            $id_coutier_outward_medium_envelop_dispatched_array = array(); 
            $id_coutier_outward_medium_envelop_delivered_array = array();

	        $table_name = "courier_details";
			$courier_outward_medium_envelop_created_count=0;
            //$courier_outward_medium_envelop_approved_count=0;
            //$courier_outward_medium_envelop_authorized_count=0;
            $courier_outward_medium_envelop_dispatched_count=0;
            $courier_outward_medium_envelop_delivered_count=0;

	        
            $courier_outward_medium_envelop_created_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and created_date='$selected_date' and status='Created' and type='medium envelop'");
			while($courier_outward_medium_envelop_created = mysql_fetch_assoc($courier_outward_medium_envelop_created_sq))
			{
            array_push($id_coutier_outward_medium_envelop_created_array ,$courier_outward_medium_envelop_created['courier_code']);
           	$courier_outward_medium_envelop_created_count++;
            }
             
            $id_courier_outward_medium_envelop_created = get_string_of_array_id_daybook($id_coutier_outward_medium_envelop_created_array);
            
			/*$courier_outward_medium_envelop_approved_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and approved_date='$selected_date' and status='Approved' and  type='medium envelop'");
			while($courier_outward_medium_envelop_approved = mysql_fetch_assoc($courier_outward_medium_envelop_approved_sq))
			{
             array_push($id_coutier_outward_medium_envelop_approved_array ,$courier_outward_medium_envelop_approved['courier_code']);
             $courier_outward_medium_envelop_approved_count++;
            }

            $id_courier_outward_medium_envelop_approved = get_string_of_array_id_daybook($id_coutier_outward_medium_envelop_approved_array);	

			$courier_outward_medium_envelop_authorized_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and authorized_date='$selected_date' and status='Authorized' and type='medium envelop'");
			while($courier_outward_medium_envelop_authorized = mysql_fetch_assoc($courier_outward_medium_envelop_authorized_sq))
			{
            array_push($id_coutier_outward_medium_envelop_authorized_array ,$courier_outward_medium_envelop_authorized['courier_code']);
            $courier_outward_medium_envelop_authorized_count++;
            }
            $id_courier_outward_medium_envelop_authorized = get_string_of_array_id_daybook($id_coutier_outward_medium_envelop_authorized_array);*/

			$courier_outward_medium_envelop_dispatched_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and dispatched_on='$selected_date' and status='Dispatched' and type='medium envelop'");
			while($courier_outward_medium_envelop_dispatched = mysql_fetch_assoc($courier_outward_medium_envelop_dispatched_sq))
			{
            array_push($id_coutier_outward_medium_envelop_dispatched_array ,$courier_outward_medium_envelop_dispatched['courier_code']);
             $courier_outward_medium_envelop_dispatched_count++; 
            }
            $id_courier_outward_medium_envelop_dispatched = get_string_of_array_id_daybook($id_coutier_outward_medium_envelop_dispatched_array);	
            
            $courier_outward_medium_envelop_delivered_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and delivered_date='$selected_date' and status='Delivered' and type='medium envelop'");
			while($courier_outward_medium_envelop_delivered = mysql_fetch_assoc($courier_outward_medium_envelop_delivered_sq))
			{
            array_push($id_coutier_outward_medium_envelop_delivered_array ,$courier_outward_medium_envelop_delivered['courier_code']);
             $courier_outward_medium_envelop_delivered_count++; 
            }
            $id_courier_outward_medium_envelop_delivered = get_string_of_array_id_daybook($id_coutier_outward_medium_envelop_delivered_array);	

			$total_coutier_outward_medium_envelop_created += $courier_outward_medium_envelop_created_count;
			//$total_coutier_outward_medium_envelop_approved += $courier_outward_medium_envelop_approved_count;
			//$total_coutier_outward_medium_envelop_authorized += $courier_outward_medium_envelop_authorized_count;
			$total_coutier_outward_medium_envelop_dispatched += $courier_outward_medium_envelop_dispatched_count;
			$total_coutier_outward_medium_envelop_delivered +=  $courier_outward_medium_envelop_delivered_count;
			
             
            
             
		 echo '<td>'.'<a href="#bottom" onmouseover="" title="Medium Envelop: Created " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Outward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.'Medium Envelop'.'\',\''.$id_courier_outward_medium_envelop_created.'\')">'.'<center>'.$courier_outward_medium_envelop_created_count.'</center>'.'</a>
		
		'.'<a href="#bottom" onmouseover="" title="Medium Envelop: Dispatched " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Outward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Dispatched'.'\',\''.'Medium Envelop'.'\',\''.$id_courier_outward_medium_envelop_dispatched.'\')">'.'<center>'.$courier_outward_medium_envelop_dispatched_count.'</center>'.'</a>

        '.'<a href="#bottom" onmouseover="" title="Medium Envelop: Delivered " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Outward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Delivered'.'\',\''.'Medium Envelop'.'\',\''.$id_courier_outward_medium_envelop_delivered.'\')">'.'<center>'. $courier_outward_medium_envelop_delivered_count.'</center>'.'</a></td>';		
		
		$total_coutier_outward_medium_envelop_created_dept += $total_coutier_outward_medium_envelop_created;
		//$total_coutier_outward_medium_envelop_approved_dept += $total_coutier_outward_medium_envelop_approved;
		//$total_coutier_outward_medium_envelop_authorized_dept += $total_coutier_outward_medium_envelop_authorized;
		$total_coutier_outward_medium_envelop_dispatched_dept += $total_coutier_outward_medium_envelop_dispatched;
        $total_coutier_outward_medium_envelop_delivered_dept += $total_coutier_outward_medium_envelop_delivered;

        //////////////////////////////////////////////////////////////////////////////////////////////
		
}
		echo '<td>'.'Created: '.$total_coutier_outward_medium_envelop_created_dept.'<br>'.
              'Dispatched:'.$total_coutier_outward_medium_envelop_dispatched_dept.'<br>'.
              'Delivered:'.$total_coutier_outward_medium_envelop_delivered_dept.'<br>'.'</td>';		
?>
	
			
	

	</tr>
	
	<tr style="background-color:#FFFF99"><th>Large Envelop</th>

<?php 
 $total_coutier_outward_large_envelop_created_dept=0;
//$total_coutier_outward_large_envelop_approved_dept=0;
//$total_coutier_outward_large_envelop_authorized_dept=0;
$total_coutier_outward_large_envelop_dispatched_dept=0;	
$total_coutier_outward_large_envelop_delivered_dept=0;

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        
            $total_coutier_outward_large_envelop_created=0;
			//$total_coutier_outward_large_envelop_approved=0;
			//$total_coutier_outward_large_envelop_authorized=0;
			$total_coutier_outward_large_envelop_dispatched=0;
	        $total_coutier_outward_large_envelop_delivered=0;

            $id_coutier_outward_large_envelop_created_array = array();
           // $id_coutier_outward_large_envelop_approved_array = array();
           // $id_coutier_outward_large_envelop_authorized_array = array();
            $id_coutier_outward_large_envelop_dispatched_array = array(); 
            $id_coutier_outward_large_envelop_delivered_array = array();

	        $table_name = "courier_details";
			$courier_outward_large_envelop_created_count=0;
            //$courier_outward_large_envelop_approved_count=0;
           // $courier_outward_large_envelop_authorized_count=0;
            $courier_outward_large_envelop_dispatched_count=0;
            $courier_outward_large_envelop_delivered_count=0;

	        
            $courier_outward_large_envelop_created_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and created_date='$selected_date' and status='Created' and type='large envelop'");
			while($courier_outward_large_envelop_created = mysql_fetch_assoc($courier_outward_large_envelop_created_sq))
			{
            array_push($id_coutier_outward_large_envelop_created_array ,$courier_outward_large_envelop_created['courier_code']);
           	$courier_outward_large_envelop_created_count++;
            }
             
            $id_courier_outward_large_envelop_created = get_string_of_array_id_daybook($id_coutier_outward_large_envelop_created_array);
            
			/*$courier_outward_large_envelop_approved_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and approved_date='$selected_date' and status='Approved' and  type='large envelop'");
			while($courier_outward_large_envelop_approved = mysql_fetch_assoc($courier_outward_large_envelop_approved_sq))
			{
             array_push($id_coutier_outward_large_envelop_approved_array ,$courier_outward_large_envelop_approved['courier_code']);
             $courier_outward_large_envelop_approved_count++;
            }

            $id_courier_outward_large_envelop_approved = get_string_of_array_id_daybook($id_coutier_outward_large_envelop_approved_array);	

			$courier_outward_large_envelop_authorized_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and authorized_date='$selected_date' and status='Authorized' and type='large envelop'");
			while($courier_outward_large_envelop_authorized = mysql_fetch_assoc($courier_outward_large_envelop_authorized_sq))
			{
            array_push($id_coutier_outward_large_envelop_authorized_array ,$courier_outward_large_envelop_authorized['courier_code']);
            $courier_outward_large_envelop_authorized_count++;
            }
            $id_courier_outward_large_envelop_authorized = get_string_of_array_id_daybook($id_coutier_outward_large_envelop_authorized_array);*/

			$courier_outward_large_envelop_dispatched_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and dispatched_on='$selected_date' and status='Dispatched' and type='large envelop'");
			while($courier_outward_large_envelop_dispatched = mysql_fetch_assoc($courier_outward_large_envelop_dispatched_sq))
			{
            array_push($id_coutier_outward_large_envelop_dispatched_array ,$courier_outward_large_envelop_dispatched['courier_code']);
             $courier_outward_large_envelop_dispatched_count++; 
            }
            $id_courier_outward_large_envelop_dispatched = get_string_of_array_id_daybook($id_coutier_outward_large_envelop_dispatched_array);	
            
            $courier_outward_large_envelop_delivered_sq = mysql_query("select courier_code from courier_details where created_by_department='$dept_res[dept_no]' and delivered_date='$selected_date' and status='Delivered' and type='large envelop'");
			while($courier_outward_large_envelop_delivered = mysql_fetch_assoc($courier_outward_large_envelop_delivered_sq))
			{
            array_push($id_coutier_outward_large_envelop_delivered_array ,$courier_outward_large_envelop_delivered['courier_code']);
             $courier_outward_large_envelop_delivered_count++; 
            }
            $id_courier_outward_large_envelop_delivered = get_string_of_array_id_daybook($id_coutier_outward_large_envelop_delivered_array);	

			$total_coutier_outward_large_envelop_created += $courier_outward_large_envelop_created_count;
			//$total_coutier_outward_large_envelop_approved += $courier_outward_large_envelop_approved_count;
			//$total_coutier_outward_large_envelop_authorized += $courier_outward_large_envelop_authorized_count;
			$total_coutier_outward_large_envelop_dispatched += $courier_outward_large_envelop_dispatched_count;
			$total_coutier_outward_large_envelop_delivered +=  $courier_outward_large_envelop_delivered_count;
			
             
            
             
		 echo '<td>'.'<a href="#bottom" onmouseover="" title="Large Envelop: Created " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Outward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.'Large Envelop'.'\',\''.$id_courier_outward_large_envelop_created.'\')">'.'<center>'.$courier_outward_large_envelop_created_count.'</center>'.'</a>
		
		'.'<a href="#bottom" onmouseover="" title="Large Envelop: Dispatched " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Outward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Dispatched'.'\',\''.'Large Envelop'.'\',\''.$id_courier_outward_large_envelop_dispatched.'\')">'.'<center>'.$courier_outward_large_envelop_dispatched_count.'</center>'.'</a>

        '.'<a href="#bottom" onmouseover="" title="Large Envelop: Delivered " onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Courier Outward\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Delivered'.'\',\''.'Large Envelop'.'\',\''.$id_courier_outward_large_envelop_delivered.'\')">'.'<center>'. $courier_outward_large_envelop_delivered_count.'</center>'.'</a></td>';		
		
		$total_coutier_outward_large_envelop_created_dept += $total_coutier_outward_large_envelop_created;
		//$total_coutier_outward_large_envelop_approved_dept += $total_coutier_outward_large_envelop_approved;
		//$total_coutier_outward_large_envelop_authorized_dept += $total_coutier_outward_large_envelop_authorized;
		$total_coutier_outward_large_envelop_dispatched_dept += $total_coutier_outward_large_envelop_dispatched;
        $total_coutier_outward_large_envelop_delivered_dept += $total_coutier_outward_large_envelop_delivered;

        //////////////////////////////////////////////////////////////////////////////////////////////
		
}
		echo '<td>'.'Created: '.$total_coutier_outward_large_envelop_created_dept.'<br>'.
              'Dispatched:'.$total_coutier_outward_large_envelop_dispatched_dept.'<br>'.
              'Delivered:'.$total_coutier_outward_large_envelop_delivered_dept.'<br>'.'</td>';		
  ?>
	</tr>
<?php
}
elseif($types == 'Tasks')
{
?>
<tr><th colspan="13"><center>Tasks</center></th></tr>
<tr style="background-color:#FFFF99"><th>Form</th>
<?php
			
$total_tasks_forms_created=0;
$total_tasks_forms_work_in_progress=0;
$total_tasks_forms_completed=0;
$total_tasks_forms_hod=0;
$total_tasks_forms_manager=0;
$total_tasks_forms_gm=0;
//$total_tasks_forms_admin=0;

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        $table_name='task_master';
		$total_created_deptwise_tasks_forms=0;
		$total_work_in_progress_deptwise_tasks_forms=0;
		$total_completed_deptwise_tasks_forms=0;
		
		$total_hod_deptwise_tasks_forms=0;
		$total_manager_deptwise_tasks_forms=0;
		$total_gm_deptwise_tasks_forms=0;
		//$total_admin_deptwise_tasks_forms=0;	
			
		$id_tasks_forms_created_array = array();
		$id_tasks_forms_work_in_progress_array = array();
		$id_tasks_forms_completed_array = array();
		$id_tasks_forms_generic_status_array = array();
		$work_in_progress_array_forms = array();
		
		$sq_task_dept_no = mysql_query("select task_id from tasks where dept_no='$dept_res[dept_no]'");		
		while($res_task_dept_no = mysql_fetch_assoc($sq_task_dept_no))
		{
			//////////////////////////////////////////////////////////////task created///////////////////////////////////////////////
			$sq_created_tasks_forms = mysql_query("select task_id from task_master where task_status='Created' and task_id_from_tasks='$res_task_dept_no[task_id]' and created_date='$selected_date' and input_type='Form'");			
			while($res_created_tasks_forms = mysql_fetch_assoc($sq_created_tasks_forms))
			{
				array_push($id_tasks_forms_created_array ,$res_created_tasks_forms['task_id']);		
				$total_created_deptwise_tasks_forms++;	
			}
			
			$id_tasks_forms_created_string = get_string_of_array_id_daybook($id_tasks_forms_created_array);
			
			//////////////////////////////////////////////////////////////task of work in progress///////////////////////////////////////////////
			
			$sq_work_in_progress_tasks_forms = mysql_query("select task_id from task_master where task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted' and task_id_from_tasks='$res_task_dept_no[task_id]' and input_type='Form'");
			while($res_work_in_progress_tasks_forms = mysql_fetch_assoc($sq_work_in_progress_tasks_forms))
			{
				array_push($id_tasks_forms_work_in_progress_array ,$res_work_in_progress_tasks_forms['task_id']);						
			}
			
			$work_in_progress_array_forms = get_tasks_of_work_in_progress_day_book($table_name,$selected_date,$id_tasks_forms_work_in_progress_array);	
			//print_r($id_tasks_work_in_progress_array);
			$total_work_in_progress_deptwise_tasks_forms = sizeof($work_in_progress_array_forms);
			//$total_work_in_progress_deptwise_tasks = 2;
			
			$id_tasks_forms_work_in_progress_string = get_string_of_array_id_daybook($work_in_progress_array_forms);
			
			//////////////////////////////////////////////////////////////task of completed///////////////////////////////////////////////
			$sq_completed_tasks_forms = mysql_query("select task_id from task_master where task_status='Completed' and task_id_from_tasks='$res_task_dept_no[task_id]' and created_date='$selected_date' and input_type='Form'");
			while($res_completed_tasks_forms = mysql_fetch_assoc($sq_completed_tasks_forms))
			{
				array_push($id_tasks_forms_completed_array ,$res_completed_tasks_forms['task_id']);		
				$total_completed_deptwise_tasks_forms++;	
			}
			
			$id_tasks_forms_completed_string = get_string_of_array_id_daybook($id_tasks_forms_completed_array);
			////////////////////////////////////////////////////////tasks_forms of generic status///////////////////////////////////////////////
			
			
			$sq_generic_status_tasks_forms = mysql_query("select task_id from task_master where task_status='Completed' and task_id_from_tasks='$res_task_dept_no[task_id]' and input_type='Form'");
			while($res_generic_status_tasks_forms = mysql_fetch_assoc($sq_generic_status_tasks_forms))
			{
				array_push($id_tasks_forms_generic_status_array ,$res_generic_status_tasks_forms['task_id']);						
			}
			
			$count_of_generic_function_status_tasks_forms = get_generic_status_counts($table_name,$selected_date,$id_tasks_forms_generic_status_array);
		
			$total_hod_deptwise_tasks_forms = sizeof($count_of_generic_function_status_tasks_forms[0]);
			$total_manager_deptwise_tasks_forms = sizeof($count_of_generic_function_status_tasks_forms[1]);
			$total_gm_deptwise_tasks_forms = sizeof($count_of_generic_function_status_tasks_forms[2]);
			//$total_admin_deptwise_tasks_forms = sizeof($count_of_generic_function_status_tasks_forms[3]);
		
			$id_tasks_forms_hod_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks_forms[0]);
			$id_tasks_forms_manager_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks_forms[1]);
			$id_tasks_forms_gm_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks_forms[2]);
			//$id_tasks_forms_admin_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks_forms[3]);			
		
		}
		$total_tasks_forms_created += $total_created_deptwise_tasks_forms;
		$total_tasks_forms_work_in_progress += $total_work_in_progress_deptwise_tasks_forms;
		$total_tasks_forms_completed += $total_completed_deptwise_tasks_forms;
		$total_tasks_forms_hod += $total_hod_deptwise_tasks_forms;
		$total_tasks_forms_manager += $total_manager_deptwise_tasks_forms;
		$total_tasks_forms_gm += $total_gm_deptwise_tasks_forms;
		//$total_tasks_forms_admin += $total_admin_deptwise_tasks_forms;
		
		
		echo '<td><center>'.'<a href="#bottom" title="Created: Tasks Of Form" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\'Form\',\''.$id_tasks_forms_created_string.'\')">'.$total_created_deptwise_tasks_forms.'</a>';		 
		 
		echo '<br>'.'<a href="#bottom" title="Work In Progress: Tasks Of Form" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Work in progress'.'\',\'Form\',\''.$id_tasks_forms_work_in_progress_string.'\')">'.$total_work_in_progress_deptwise_tasks_forms.'</a>';		
		 	
		echo '<br>'.'<a href="#bottom" title="Completed: Tasks Of Form" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\'Form\',\''.$id_tasks_forms_completed_string.'\')">'.$total_completed_deptwise_tasks_forms.'</a>';
		 
		echo '<br>'.'<a href="#bottom" title="Approved By HOD: Tasks Of Form" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\'Form\',\''.$id_tasks_forms_hod_string.'\')">'.$total_hod_deptwise_tasks_forms.'</a>';	
		 
		echo '<br>'.'<a href="#bottom" title="Approved By Manager: Tasks Of Form" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\'Form\',\''.$id_tasks_forms_manager_string.'\')">'.$total_manager_deptwise_tasks_forms.'</a>';	
		 
		  echo '<br>'.'<a href="#bottom" title="Approved By GM: Tasks Of Form" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\'Form\',\''.$id_tasks_forms_gm_string.'\')">'.$total_gm_deptwise_tasks_forms.'</a>';	
		 
		//echo '<br>'.'<a href="#bottom" title="Authorized By Admin: Tasks Of Form" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\'Form\',\''.$id_tasks_forms_admin_string.'\')">'.$total_admin_deptwise_tasks_forms.'</a></center></td>';
		 
}
		echo '<td>Crea.: '.$total_tasks_forms_created.'<br>WIP: '.$total_tasks_forms_work_in_progress.'<br>Comp.: '.$total_tasks_forms_completed.'<br>HOD: '.$total_tasks_forms_hod.'<br>Mgr.: '.$total_tasks_forms_manager.'<br>GM: '.$total_tasks_forms_gm.'</td>';	
		
			
	?>
	</tr>
	
<tr><th>Scheduler</th>
<?php
	
	
$total_tasks_scheduler_created=0;
$total_tasks_scheduler_work_in_progress=0;
$total_tasks_scheduler_completed=0;
$total_tasks_scheduler_hod=0;
$total_tasks_scheduler_manager=0;
$total_tasks_scheduler_gm=0;
//$total_tasks_scheduler_admin=0;

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        $table_name='task_master';
		$total_created_deptwise_tasks_scheduler=0;
		$total_work_in_progress_deptwise_tasks_scheduler=0;
		$total_completed_deptwise_tasks_scheduler=0;
		
		$total_hod_deptwise_tasks_scheduler=0;
		$total_manager_deptwise_tasks_scheduler=0;
		$total_gm_deptwise_tasks_scheduler=0;
		$total_admin_deptwise_tasks_scheduler=0;	
			
		$id_tasks_scheduler_created_array = array();
		$id_tasks_scheduler_work_in_progress_array = array();
		$id_tasks_scheduler_completed_array = array();
		$id_tasks_scheduler_generic_status_array = array();
		$work_in_progress_array_scheduler = array();
		
		$sq_task_dept_no = mysql_query("select task_id from tasks where dept_no='$dept_res[dept_no]'");		
		while($res_task_dept_no = mysql_fetch_assoc($sq_task_dept_no))
		{
			//////////////////////////////////////////////////////////////task created///////////////////////////////////////////////
			$sq_created_tasks_scheduler = mysql_query("select task_id from task_master where task_status='Created' and task_id_from_tasks='$res_task_dept_no[task_id]' and created_date='$selected_date' and input_type='Scheduler'");			
			while($res_created_tasks_scheduler = mysql_fetch_assoc($sq_created_tasks_scheduler))
			{
				array_push($id_tasks_scheduler_created_array ,$res_created_tasks_scheduler['task_id']);		
				$total_created_deptwise_tasks_scheduler++;	
			}
			
			$id_tasks_scheduler_created_string = get_string_of_array_id_daybook($id_tasks_scheduler_created_array);
			
			//////////////////////////////////////////////////////////////task of work in progress///////////////////////////////////////////////
			
			
			$sq_work_in_progress_tasks_scheduler = mysql_query("select task_id from task_master where task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted' and task_id_from_tasks='$res_task_dept_no[task_id]' and input_type='Scheduler'");
			while($res_work_in_progress_tasks_scheduler = mysql_fetch_assoc($sq_work_in_progress_tasks_scheduler))
			{
				array_push($id_tasks_scheduler_work_in_progress_array ,$res_work_in_progress_tasks_scheduler['task_id']);		
			}
			
			$work_in_progress_array_scheduler = get_tasks_of_work_in_progress_day_book($table_name,$selected_date,$id_tasks_scheduler_work_in_progress_array);	
			//print_r($id_tasks_work_in_progress_array);
			$total_work_in_progress_deptwise_tasks_scheduler = sizeof($work_in_progress_array_scheduler);
			
			$id_tasks_scheduler_work_in_progress_string = get_string_of_array_id_daybook($work_in_progress_array_scheduler);
			
			//////////////////////////////////////////////////////////////task of completed///////////////////////////////////////////////
			$sq_completed_tasks_scheduler = mysql_query("select task_id from task_master where task_status='Completed' and task_id_from_tasks='$res_task_dept_no[task_id]' and created_date='$selected_date' and input_type='Scheduler'");
			while($res_completed_tasks_scheduler = mysql_fetch_assoc($sq_completed_tasks_scheduler))
			{
				array_push($id_tasks_scheduler_completed_array ,$res_completed_tasks_scheduler['task_id']);						
			}
			
			$id_tasks_scheduler_completed_string = get_string_of_array_id_daybook($id_tasks_scheduler_completed_array);
			////////////////////////////////////////////////////////tasks_forms of generic status///////////////////////////////////////////////
			
			$sq_generic_status_tasks_scheduler = mysql_query("select task_id from task_master where task_status='Completed' and task_id_from_tasks='$res_task_dept_no[task_id]' and input_type='Scheduler'");
			while($res_generic_status_tasks_scheduler = mysql_fetch_assoc($sq_generic_status_tasks_scheduler))
			{
				array_push($id_tasks_scheduler_generic_status_array ,$res_generic_status_tasks_scheduler['task_id']);						
			}
			
			$count_of_generic_function_status_tasks_scheduler = get_generic_status_counts($table_name,$selected_date,$id_tasks_scheduler_generic_status_array);
		
			$total_hod_deptwise_tasks_scheduler = sizeof($count_of_generic_function_status_tasks_scheduler[0]);
			$total_manager_deptwise_tasks_scheduler = sizeof($count_of_generic_function_status_tasks_scheduler[1]);
			$total_gm_deptwise_tasks_scheduler = sizeof($count_of_generic_function_status_tasks_scheduler[2]);
			//$total_admin_deptwise_tasks_scheduler = sizeof($count_of_generic_function_status_tasks_scheduler[3]);
		
			$id_tasks_scheduler_hod_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks_scheduler[0]);
			$id_tasks_scheduler_manager_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks_scheduler[1]);
			$id_tasks_scheduler_gm_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks_scheduler[2]);
			//$id_tasks_scheduler_admin_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks_scheduler[3]);			
		
		}
		$total_tasks_scheduler_created += $total_created_deptwise_tasks_scheduler;
		$total_tasks_scheduler_work_in_progress += $total_work_in_progress_deptwise_tasks_scheduler;
		$total_tasks_scheduler_completed += $total_completed_deptwise_tasks_scheduler;
		$total_tasks_scheduler_hod += $total_hod_deptwise_tasks_scheduler;
		$total_tasks_scheduler_manager += $total_manager_deptwise_tasks_scheduler;
		$total_tasks_scheduler_gm += $total_gm_deptwise_tasks_scheduler;
		//$total_tasks_scheduler_admin += $total_admin_deptwise_tasks_scheduler;
		
		
		echo '<td><center>'.'<a href="#bottom" title="Created: Tasks Of Scheduler" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\'Scheduler Tasks\',\''.$id_tasks_scheduler_created_string.'\')">'.$total_created_deptwise_tasks_scheduler.'</a>';		 
		 
		echo '<br>'.'<a href="#bottom" title="Work In Progress: Tasks Of Scheduler" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Work in progress'.'\',\'Scheduler Tasks\',\''.$id_tasks_scheduler_work_in_progress_string.'\')">'.$total_work_in_progress_deptwise_tasks_scheduler.'</a>';		
		 	
		echo '<br>'.'<a href="#bottom" title="Completed: Tasks Of Scheduler" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\'Scheduler Tasks\',\''.$id_tasks_scheduler_completed_string.'\')">'.$total_completed_deptwise_tasks_scheduler.'</a>';
		 
		echo '<br>'.'<a href="#bottom" title="Approved By HOD: Tasks Of Scheduler" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\'Scheduler Tasks\',\''.$id_tasks_scheduler_hod_string.'\')">'.$total_hod_deptwise_tasks_scheduler.'</a>';	
		 
		echo '<br>'.'<a href="#bottom" title="Approved By Manager: Tasks Of Scheduler" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\'Scheduler Tasks\',\''.$id_tasks_scheduler_manager_string.'\')">'.$total_manager_deptwise_tasks_scheduler.'</a>';	
		 
		  echo '<br>'.'<a href="#bottom" title="Approved By GM: Tasks Of Scheduler" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\'Scheduler Tasks\',\''.$id_tasks_scheduler_gm_string.'\')">'.$total_gm_deptwise_tasks_scheduler.'</a>';	
		 
		//echo '<br>'.'<a href="#bottom" title="Authorized By Admin: Tasks Of Scheduler" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\'Scheduler Tasks\',\''.$id_tasks_scheduler_admin_string.'\')">'.$total_admin_deptwise_tasks_scheduler.'</a></center></td>';
		 
}
		echo '<td>Crea.: '.$total_tasks_scheduler_created.'<br>WIP: '.$total_tasks_scheduler_work_in_progress.'<br>Comp.: '.$total_tasks_scheduler_completed.'<br>HOD: '.$total_tasks_scheduler_hod.'<br>Mgr.: '.$total_tasks_scheduler_manager.'<br>GM: '.$total_tasks_scheduler_gm.'</td>';		
		
			
			
	
	?>
	</tr>	
	<tr style="background-color:#FFFF99"><th>Client Token</th>
	<?php
	
$total_tasks_client_token_created=0;
$total_tasks_client_token_work_in_progress=0;
$total_tasks_client_token_completed=0;
$total_tasks_client_token_hod=0;
$total_tasks_client_token_manager=0;
$total_tasks_client_token_gm=0;
//$total_tasks_client_token_admin=0;

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        $table_name='task_master';
		$total_created_deptwise_tasks_client_token=0;
		$total_work_in_progress_deptwise_tasks_client_token=0;
		$total_completed_deptwise_tasks_client_token=0;
		
		$total_hod_deptwise_tasks_client_token=0;
		$total_manager_deptwise_tasks_client_token=0;
		$total_gm_deptwise_tasks_client_token=0;
		//$total_admin_deptwise_tasks_client_token=0;	
			
		$id_tasks_client_token_created_array = array();
		$id_tasks_client_token_work_in_progress_array = array();
		$id_tasks_client_token_completed_array = array();
		$id_tasks_client_token_generic_status_array = array();
		$work_in_progress_array_client_token = array();
		$sq_task_dept_no = mysql_query("select task_id from tasks where dept_no='$dept_res[dept_no]'");		
		while($res_task_dept_no = mysql_fetch_assoc($sq_task_dept_no))
		{
			//////////////////////////////////////////////////////////////task created///////////////////////////////////////////////
			$sq_created_tasks_client_token = mysql_query("select task_id from task_master where task_status='Created' and task_id_from_tasks='$res_task_dept_no[task_id]' and created_date='$selected_date' and input_type='Client Token'");			
			while($res_created_tasks_client_token = mysql_fetch_assoc($sq_created_tasks_client_token))
			{
				array_push($id_tasks_client_token_created_array ,$res_created_tasks_client_token['task_id']);		
				$total_created_deptwise_tasks_client_token++;	
			}
			
			$id_tasks_client_token_created_string = get_string_of_array_id_daybook($id_tasks_client_token_created_array);
			
			//////////////////////////////////////////////////////////////task of work in progress///////////////////////////////////////////////
			
			
			$sq_work_in_progress_tasks_client_token = mysql_query("select task_id from task_master where task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted' and task_id_from_tasks='$res_task_dept_no[task_id]' and input_type='Client Token'");
			while($res_work_in_progress_tasks_client_token = mysql_fetch_assoc($sq_work_in_progress_tasks_client_token))
			{
				array_push($id_tasks_client_token_work_in_progress_array ,$res_work_in_progress_tasks_client_token['task_id']);		
			}
			
			$work_in_progress_array_client_token = get_tasks_of_work_in_progress_day_book($table_name,$selected_date,$id_tasks_client_token_work_in_progress_array);	
			//print_r($id_tasks_work_in_progress_array);
			$total_work_in_progress_deptwise_tasks_client_token = sizeof($work_in_progress_array_client_token);
			
			$id_tasks_client_token_work_in_progress_string = get_string_of_array_id_daybook($work_in_progress_array_client_token);
			
			//////////////////////////////////////////////////////////////task of completed///////////////////////////////////////////////
			$sq_completed_tasks_client_token = mysql_query("select task_id from task_master where task_status='Completed' and task_id_from_tasks='$res_task_dept_no[task_id]' and created_date='$selected_date' and input_type='Client Token'");
			while($res_completed_tasks_client_token = mysql_fetch_assoc($sq_completed_tasks_client_token))
			{
				array_push($id_tasks_client_token_completed_array ,$res_completed_tasks_client_token['task_id']);		
				$total_completed_deptwise_tasks_client_token++;	
			}
			
			$id_tasks_client_token_completed_string = get_string_of_array_id_daybook($id_tasks_client_token_completed_array);
			////////////////////////////////////////////////////////tasks_forms of generic status///////////////////////////////////////////////
			
			$sq_generic_status_tasks_client_token = mysql_query("select task_id from task_master where task_status='Completed' and task_id_from_tasks='$res_task_dept_no[task_id]' and input_type='Client Token'");
			while($res_generic_status_tasks_client_token = mysql_fetch_assoc($sq_generic_status_tasks_client_token))
			{
				array_push($id_tasks_client_token_generic_status_array ,$res_generic_status_tasks_client_token['task_id']);						
			}
			
			$count_of_generic_function_status_tasks_client_token = get_generic_status_counts($table_name,$selected_date,$id_tasks_client_token_generic_status_array);
		
			$total_hod_deptwise_tasks_client_token = sizeof($count_of_generic_function_status_tasks_client_token[0]);
			$total_manager_deptwise_tasks_client_token = sizeof($count_of_generic_function_status_tasks_client_token[1]);
			$total_gm_deptwise_tasks_client_token = sizeof($count_of_generic_function_status_tasks_client_token[2]);
			//$total_admin_deptwise_tasks_client_token = sizeof($count_of_generic_function_status_tasks_client_token[3]);
		
			$id_tasks_client_token_hod_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks_client_token[0]);
			$id_tasks_client_token_manager_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks_client_token[1]);
			$id_tasks_client_token_gm_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks_client_token[2]);
			//$id_tasks_client_token_admin_string = get_string_of_array_id_daybook($count_of_generic_function_status_tasks_client_token[3]);			
		
		}
		$total_tasks_client_token_created += $total_created_deptwise_tasks_client_token;
		$total_tasks_client_token_work_in_progress += $total_work_in_progress_deptwise_tasks_client_token;
		$total_tasks_client_token_completed += $total_completed_deptwise_tasks_client_token;
		$total_tasks_client_token_hod += $total_hod_deptwise_tasks_client_token;
		$total_tasks_client_token_manager += $total_manager_deptwise_tasks_client_token;
		$total_tasks_client_token_gm += $total_gm_deptwise_tasks_client_token;
		//$total_tasks_client_token_admin += $total_admin_deptwise_tasks_client_token;
		
		
		echo '<td><center>'.'<a href="#bottom" title="Created: Tasks Of Client Token Tasks" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\'Client Token Tasks\',\''.$id_tasks_client_token_created_string.'\')">'.$total_created_deptwise_tasks_client_token.'</a>';		 
		 
		echo '<br>'.'<a href="#bottom" title="Work In Progress: Tasks Of Client Token Tasks" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Work in progress'.'\',\'Client Token Tasks\',\''.$id_tasks_client_token_work_in_progress_string.'\')">'.$total_work_in_progress_deptwise_tasks_client_token.'</a>';		
		 	
		echo '<br>'.'<a href="#bottom" title="Completed: Tasks Of Client Token Tasks" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\'Forms\',\''.$id_tasks_client_token_completed_string.'\')">'.$total_completed_deptwise_tasks_client_token.'</a>';
		 
		echo '<br>'.'<a href="#bottom" title="Approved By HOD: Tasks Of Client Token Tasks" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\'Client Token Tasks\',\''.$id_tasks_client_token_hod_string.'\')">'.$total_hod_deptwise_tasks_client_token.'</a>';	
		 
		echo '<br>'.'<a href="#bottom" title="Approved By Manager: Tasks Of Client Token Tasks" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\'Client Token Tasks\',\''.$id_tasks_client_token_manager_string.'\')">'.$total_manager_deptwise_tasks_client_token.'</a>';	
		 
		  echo '<br>'.'<a href="#bottom" title="Approved By GM: Tasks Of Client Token Tasks" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\'Client Token Tasks\',\''.$id_tasks_client_token_gm_string.'\')">'.$total_gm_deptwise_tasks_client_token.'</a>';	
		 
		//echo '<br>'.'<a href="#bottom" title="Authorized By Admin: Tasks Of Client Token Tasks" onclick="show_all_clients(\''.$res_task_dept_no['dept_no'].'\',\'Tasks\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\'Client Token Tasks\',\''.$id_tasks_client_token_admin_string.'\')">'.$total_admin_deptwise_tasks_client_token.'</a></center></td>';
		 
}
		echo '<td>Crea.: '.$total_tasks_client_token_created.'<br>WIP: '.$total_tasks_client_token_work_in_progress.'<br>Comp.: '.$total_tasks_client_token_completed.'<br>HOD: '.$total_tasks_client_token_hod.'<br>Mgr.: '.$total_tasks_client_token_manager.'<br>GM: '.$total_tasks_client_token_gm.'</center></td>';	
	
	?>
	</tr>
		
<?php
}
elseif($types == 'Inward Record')
{	
?>
<tr><th colspan="13"><center>Inward Record</center></th></tr>
<tr style="background-color:#FFFF99"><th>Prepare</th>
	<?php			
    /*$total_prepare_inward_record=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$total_deptwise_prepare_inward_record=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$inward_record = mysql_fetch_assoc(mysql_query("select count(*) from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status=''"));// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$selected_date'
		$total_deptwise_prepare_inward_record += $inward_record['count(*)'];
		}
		$total_prepare_inward_record += $total_deptwise_prepare_inward_record;
		echo '<td align="center"><center><a href="#bottom" onmouseover="" onclick="">'.$total_deptwise_prepare_inward_record.'&nbsp;&nbsp;</a></center></td>';
	}
		echo '<th><center>'.$total_prepare_inward_record.'&nbsp;&nbsp;</center></th>';		*/	
		
		
$total_inward_record_prepared=0;
$total_inward_record_posted=0;
$total_inward_record_approved_hod=0;
$total_inward_record_approved_manager=0;
$total_inward_record_approved_gm=0;
$total_inward_record_authorized=0;

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        $table_name='inward_record';
		$total_inward_record_prepared_count=0;
		$total_inward_record_posted_count=0;
		$total_inward_record_approved_hod_count=0;
		$total_inward_record_approved_manager_count=0;
		$total_inward_record_approved_gm_count=0;
		$total_inward_record_authorized_count=0;
		$id_inward_prepared_array=array();
		$id_inward_posted_array=array();
		$id_inward_approved_hod_array=array();
		$id_inward_approved_manager_array=array();
		$id_inward_approved_gm_array=array();
		$id_inward_authorized_array=array();
		
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
			{
			
			//////////////////////////////////////Prepared///////////////////////////////////////////		
			$inward_prepared_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status=''");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_prepared_record_res= mysql_fetch_assoc($inward_prepared_record))
					{
					array_push($id_inward_prepared_array ,$inward_prepared_record_res['inward_no']);		
    	            $total_inward_record_prepared_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_prepared = get_string_of_array_id_daybook($id_inward_prepared_array);
					
			////////////////////////////////////////Posted////////////////////////////////////////////////
			$inward_posted_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status='Posted' and generic_status=''");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_posted_record_res= mysql_fetch_assoc($inward_posted_record))
					{
					array_push($id_inward_posted_array ,$inward_posted_record_res['inward_no']);		
    	            $total_inward_record_posted_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_posted = get_string_of_array_id_daybook($id_inward_posted_array);
					
		  ///////////////////////////////////////////////Approved by Hod//////////////////////////////////////////
		  $inward_approved_hod_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Approved By HOD'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_approved_hod_record_res= mysql_fetch_assoc($inward_approved_hod_record))
					{
					array_push($id_inward_approved_hod_array ,$inward_approved_hod_record_res['inward_no']);		
    	            $total_inward_record_approved_hod_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_approved_hod = get_string_of_array_id_daybook($id_inward_approved_hod_array);
					
			 ///////////////////////////////////////////////Approved by Manager//////////////////////////////////////////
		  $inward_approved_manager_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Approved By Manager'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_approved_manager_record_res= mysql_fetch_assoc($inward_approved_manager_record))
					{
					array_push($id_inward_approved_manager_array ,$inward_approved_manager_record_res['inward_no']);		
    	            $total_inward_record_approved_manager_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_approved_manager = get_string_of_array_id_daybook($id_inward_approved_manager_array);
					
				 ///////////////////////////////////////////////Approved by GM//////////////////////////////////////////
		  $inward_approved_gm_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Approved By GM'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_approved_gm_record_res= mysql_fetch_assoc($inward_approved_gm_record))
					{
					array_push($id_inward_approved_gm_array ,$inward_approved_gm_record_res['inward_no']);		
    	            $total_inward_record_approved_gm_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_approved_gm = get_string_of_array_id_daybook($id_inward_approved_gm_array);
				
			////////////////////////////////////////////Authorized////////////////////////////////////////////
			
			$inward_authorized_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Authorized By Admin'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_authorized_record_res= mysql_fetch_assoc($inward_authorized_record))
					{
					array_push($id_inward_authorized_array ,$inward_authorized_record_res['inward_no']);		
    	            $total_inward_record_authorized_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_authorized = get_string_of_array_id_daybook($id_inward_authorized_array);
		  			
			}		
			
			$total_inward_record_prepared += $total_inward_record_prepared_count;
			$total_inward_record_posted += $total_inward_record_posted_count;
			$total_inward_record_approved_hod += $total_inward_record_approved_hod_count;
			$total_inward_record_approved_manager += $total_inward_record_approved_manager_count;
			$total_inward_record_approved_gm += $total_inward_record_approved_gm_count;
			$total_inward_record_authorized += $total_inward_record_authorized_count;
			
		echo '<td align="center"><center><a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.''.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_prepared.'\')">'.$total_inward_record_prepared_count.'</a><br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Posted'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_posted.'\')">'.$total_inward_record_posted_count.'</a><br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_approved_hod.'\')">'.$total_inward_record_approved_hod_count.'</a><br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_approved_manager.'\')">'.$total_inward_record_approved_manager_count.'</a><br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_approved_gm.'\')">'.$total_inward_record_approved_gm_count.'</a><br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_authorized.'\')">'.$total_inward_record_authorized_count.'</a></center></td>';
}
		echo '<td>Prepared:'.$total_inward_record_prepared.'<br>Posted:'.$total_inward_record_posted.'<br>HOD:'.$total_inward_record_approved_hod.'<br>Manager:'.$total_inward_record_approved_manager.'<br>GM:'.$total_inward_record_approved_gm.'<br>Authoriz:'.$total_inward_record_authorized.'</td>';		

	
	?>
	</tr>
	
	<tr><th>Posted</th>
	<?php	
	/*$total_posted_inward_record=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$total_deptwise_posted_inward_record=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$inward_record = mysql_fetch_assoc(mysql_query("select count(*) from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status='Posted'"));// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$selected_date'
		$total_deptwise_posted_inward_record += $inward_record['count(*)'];
		}
		$total_posted_inward_record += $total_deptwise_posted_inward_record;
		echo '<td align="center"><center>'.$total_deptwise_posted_inward_record.'&nbsp;&nbsp;</center></td>';
	}
		echo '<th><center>'.$total_posted_inward_record.'&nbsp;&nbsp;</center></th>';	
	*/
	
$total_inward_record_prepared=0;
$total_inward_record_posted=0;
$total_inward_record_approved_hod=0;
$total_inward_record_approved_manager=0;
$total_inward_record_approved_gm=0;
$total_inward_record_authorized=0;

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
        $table_name='inward_record';
		$total_inward_record_prepared_count=0;
		$total_inward_record_posted_count=0;
		$total_inward_record_approved_hod_count=0;
		$total_inward_record_approved_manager_count=0;
		$total_inward_record_approved_gm_count=0;
		$total_inward_record_authorized_count=0;
		$id_inward_prepared_array=array();
		$id_inward_posted_array=array();
		$id_inward_approved_hod_array=array();
		$id_inward_approved_manager_array=array();
		$id_inward_approved_gm_array=array();
		$id_inward_authorized_array=array();
		
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
			{
			
			//////////////////////////////////////Prepared///////////////////////////////////////////		
			$inward_prepared_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status=''");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_prepared_record_res= mysql_fetch_assoc($inward_prepared_record))
					{
					array_push($id_inward_prepared_array ,$inward_prepared_record_res['inward_no']);		
    	            $total_inward_record_prepared_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_prepared = get_string_of_array_id_daybook($id_inward_prepared_array);
					
			////////////////////////////////////////Posted////////////////////////////////////////////////
			$inward_posted_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status='Posted' and generic_status=''");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_posted_record_res= mysql_fetch_assoc($inward_posted_record))
					{
					array_push($id_inward_posted_array ,$inward_posted_record_res['inward_no']);		
    	            $total_inward_record_posted_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_posted = get_string_of_array_id_daybook($id_inward_posted_array);
					
		  ///////////////////////////////////////////////Approved by Hod//////////////////////////////////////////
		  $inward_approved_hod_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Approved By HOD'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_approved_hod_record_res= mysql_fetch_assoc($inward_approved_hod_record))
					{
					array_push($id_inward_approved_hod_array ,$inward_approved_hod_record_res['inward_no']);		
    	            $total_inward_record_approved_hod_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_approved_hod = get_string_of_array_id_daybook($id_inward_approved_hod_array);
					
			 ///////////////////////////////////////////////Approved by Manager//////////////////////////////////////////
		  $inward_approved_manager_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Approved By Manager'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_approved_manager_record_res= mysql_fetch_assoc($inward_approved_manager_record))
					{
					array_push($id_inward_approved_manager_array ,$inward_approved_manager_record_res['inward_no']);		
    	            $total_inward_record_approved_manager_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_approved_manager = get_string_of_array_id_daybook($id_inward_approved_manager_array);
					
				 ///////////////////////////////////////////////Approved by GM//////////////////////////////////////////
		  $inward_approved_gm_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Approved By GM'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_approved_gm_record_res= mysql_fetch_assoc($inward_approved_gm_record))
					{
					array_push($id_inward_approved_gm_array ,$inward_approved_gm_record_res['inward_no']);		
    	            $total_inward_record_approved_gm_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_approved_gm = get_string_of_array_id_daybook($id_inward_approved_gm_array);
				
			////////////////////////////////////////////Authorized////////////////////////////////////////////
			
			$inward_authorized_record =mysql_query("select inward_no from inward_record where reciver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Authorized By Admin'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($inward_authorized_record_res= mysql_fetch_assoc($inward_authorized_record))
					{
					array_push($id_inward_authorized_array ,$inward_authorized_record_res['inward_no']);		
    	            $total_inward_record_authorized_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_inward_authorized = get_string_of_array_id_daybook($id_inward_authorized_array);
		  			
			}		
			
			$total_inward_record_prepared += $total_inward_record_prepared_count;
			$total_inward_record_posted += $total_inward_record_posted_count;
			$total_inward_record_approved_hod += $total_inward_record_approved_hod_count;
			$total_inward_record_approved_manager += $total_inward_record_approved_manager_count;
			$total_inward_record_approved_gm += $total_inward_record_approved_gm_count;
			$total_inward_record_authorized += $total_inward_record_authorized_count;
			
		echo '<td align="center"><center><a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.''.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_prepared.'\')">'.$total_inward_record_prepared_count.'</a><br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Posted'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_posted.'\')">'.$total_inward_record_posted_count.'</a><br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_approved_hod.'\')">'.$total_inward_record_approved_hod_count.'</a><br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_approved_manager.'\')">'.$total_inward_record_approved_manager_count.'</a><br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_approved_gm.'\')">'.$total_inward_record_approved_gm_count.'</a><br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Inward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\''.'Inward Record'.'\',\''.$id_stock_inward_authorized.'\')">'.$total_inward_record_authorized_count.'</a></center></td>';
}
		echo '<td>Prepared:'.$total_inward_record_prepared.'<br>Posted:'.$total_inward_record_posted.'<br>HOD:'.$total_inward_record_approved_hod.'<br>Manager:'.$total_inward_record_approved_manager.'<br>GM:'.$total_inward_record_approved_gm.'<br>Authoriz:'.$total_inward_record_authorized.'</td>';		

	

	?>
	</tr>			
<?php
}
elseif($types == 'Outward Record')
{
?>
<tr><th colspan="13"><center>Outward Record</center></th></tr>
<tr style="background-color:#FFFF99"><th>Prepare</th>
<?php			
		
$total_outward_record_prepared=0;
$total_outward_record_posted=0;
$total_outward_record_approved_hod=0;
$total_outward_record_approved_manager=0;
$total_outward_record_approved_gm=0;
$total_outward_record_authorized=0;	

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
			$table_name='outward_record';
			$total_outward_record_prepared_count=0;
			$total_outward_record_posted_count=0;
			$total_outward_record_approved_hod_count=0;
			$total_outward_record_approved_manager_count=0;
			$total_outward_record_approved_gm_count=0;
			$total_outward_record_authorized_count=0;
			$id_outward_prepared_array=array();
			$id_outward_posted_array=array();
			$id_outward_approved_hod_array=array();
			$id_outward_approved_manager_array=array();
			$id_outward_approved_gm_array=array();
			$id_outward_authorized_array=array();
			
			$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
			while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
				{
				
				//////////////////////////////////////Prepared///////////////////////////////////////////		
				$outward_prepared_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status=''");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
					while($outward_prepared_record_res= mysql_fetch_assoc($outward_prepared_record))
						{
						array_push($id_outward_prepared_array ,$outward_prepared_record_res['outward_no']);		
						$total_outward_record_prepared_count++;
						}
						$id_stock_outward_prepared = get_string_of_array_id_daybook($id_outward_prepared_array);
						
				////////////////////////////////////////Posted////////////////////////////////////////////////
			$outward_posted_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status='Posted' and generic_status=''");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_posted_record_res= mysql_fetch_assoc($outward_posted_record))
					{
					array_push($id_outward_posted_array ,$outward_posted_record_res['outward_no']);		
    	            $total_outward_record_posted_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_outward_posted = get_string_of_array_id_daybook($id_outward_posted_array);	
					
				 ///////////////////////////////////////////////Approved by Hod//////////////////////////////////////////
		  $outward_approved_hod_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Approved By HOD'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_approved_hod_record_res= mysql_fetch_assoc($outward_approved_hod_record))
					{
					array_push($id_outward_approved_hod_array ,$outward_approved_hod_record_res['outward_no']);		
    	            $total_outward_record_approved_hod_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_outward_approved_hod = get_string_of_array_id_daybook($id_outward_approved_hod_array);
					
			 ///////////////////////////////////////////////Approved by Manager//////////////////////////////////////////
		  $outward_approved_manager_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Approved By Manager'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_approved_manager_record_res= mysql_fetch_assoc($outward_approved_manager_record))
					{
					array_push($id_outward_approved_manager_array ,$outward_approved_manager_record_res['outward_no']);		
    	            $total_outward_record_approved_manager_count++;					
					}
					$id_stock_outward_approved_manager = get_string_of_array_id_daybook($id_outward_approved_manager_array);
					
				 ///////////////////////////////////////////////Approved by GM//////////////////////////////////////////
		  $outward_approved_gm_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Approved By GM'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_approved_gm_record_res= mysql_fetch_assoc($outward_approved_gm_record))
					{
					array_push($id_outward_approved_gm_array ,$outward_approved_gm_record_res['outward_no']);		
    	            $total_outward_record_approved_gm_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_outward_approved_gm = get_string_of_array_id_daybook($id_outward_approved_gm_array);
					
				////////////////////////////////////////////Authorized////////////////////////////////////////////
			
			$outward_authorized_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Authorized By Admin'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_authorized_record_res= mysql_fetch_assoc($outward_authorized_record))
					{
					array_push($id_outward_authorized_array ,$outward_authorized_record_res['outward_no']);		
    	            $total_outward_record_authorized_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_outward_authorized = get_string_of_array_id_daybook($id_outward_authorized_array);
		  				
						
						
				}//close while	
				
			$total_outward_record_prepared += $total_outward_record_prepared_count;
			$total_outward_record_posted += $total_outward_record_posted_count;
			$total_outward_record_approved_hod += $total_outward_record_approved_hod_count;
			$total_outward_record_approved_manager += $total_outward_record_approved_manager_count;
			$total_outward_record_approved_gm += $total_outward_record_approved_gm_count;
			$total_outward_record_authorized += $total_outward_record_authorized_count;
			
			echo '<td align="center"><center><a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.''.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_prepared.'\')">'.$total_outward_record_prepared_count.'<br>';
			echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Posted'.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_posted.'\')">'.$total_outward_record_posted_count.'<br>';
			echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_approved_hod.'\')">'.$total_outward_record_approved_hod_count.'<br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_approved_manager.'\')">'.$total_outward_record_approved_manager_count.'<br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_approved_gm.'\')">'.$total_outward_record_approved_gm_count.'<br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_authorized.'\')">'.$total_outward_record_authorized_count.'<br>';			
	}//close while
		
	echo '<td>Prepared:'.$total_outward_record_prepared.'<br>Posted:'.$total_outward_record_posted.'<br>HOD:'.$total_outward_record_approved_hod.'<br>Manager:'.$total_outward_record_approved_manager.'<br>GM:'.$total_outward_record_approved_gm.'<br>Admin:'.$total_outward_record_authorized.'</td>';	
			
	?>
	</tr>	
	<tr><th>Posted</th>
	<?php	

$total_outward_record_prepared=0;
$total_outward_record_posted=0;
$total_outward_record_approved_hod=0;
$total_outward_record_approved_manager=0;
$total_outward_record_approved_gm=0;
$total_outward_record_authorized=0;	

$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
			$table_name='outward_record';
			$total_outward_record_prepared_count=0;
			$total_outward_record_posted_count=0;
			$total_outward_record_approved_hod_count=0;
			$total_outward_record_approved_manager_count=0;
			$total_outward_record_approved_gm_count=0;
			$total_outward_record_authorized_count=0;
			$id_outward_prepared_array=array();
			$id_outward_posted_array=array();
			$id_outward_approved_hod_array=array();
			$id_outward_approved_manager_array=array();
			$id_outward_approved_gm_array=array();
			$id_outward_authorized_array=array();
			
			$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
			while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
				{
				
				//////////////////////////////////////Prepared///////////////////////////////////////////		
				$outward_prepared_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status=''");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
					while($outward_prepared_record_res= mysql_fetch_assoc($outward_prepared_record))
						{
						array_push($id_outward_prepared_array ,$outward_prepared_record_res['outward_no']);		
						$total_outward_record_prepared_count++;
						}
						$id_stock_outward_prepared = get_string_of_array_id_daybook($id_outward_prepared_array);
						
				////////////////////////////////////////Posted////////////////////////////////////////////////
			$outward_posted_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and status='Posted' and generic_status=''");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_posted_record_res= mysql_fetch_assoc($outward_posted_record))
					{
					array_push($id_outward_posted_array ,$outward_posted_record_res['outward_no']);		
    	            $total_outward_record_posted_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_outward_posted = get_string_of_array_id_daybook($id_outward_posted_array);	
					
				 ///////////////////////////////////////////////Approved by Hod//////////////////////////////////////////
		  $outward_approved_hod_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Approved By HOD'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_approved_hod_record_res= mysql_fetch_assoc($outward_approved_hod_record))
					{
					array_push($id_outward_approved_hod_array ,$outward_approved_hod_record_res['outward_no']);		
    	            $total_outward_record_approved_hod_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_outward_approved_hod = get_string_of_array_id_daybook($id_outward_approved_hod_array);
					
			 ///////////////////////////////////////////////Approved by Manager//////////////////////////////////////////
		  $outward_approved_manager_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Approved By Manager'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_approved_manager_record_res= mysql_fetch_assoc($outward_approved_manager_record))
					{
					array_push($id_outward_approved_manager_array ,$outward_approved_manager_record_res['outward_no']);		
    	            $total_outward_record_approved_manager_count++;					
					}
					$id_stock_outward_approved_manager = get_string_of_array_id_daybook($id_outward_approved_manager_array);
					
				 ///////////////////////////////////////////////Approved by GM//////////////////////////////////////////
		  $outward_approved_gm_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Approved By GM'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_approved_gm_record_res= mysql_fetch_assoc($outward_approved_gm_record))
					{
					array_push($id_outward_approved_gm_array ,$outward_approved_gm_record_res['outward_no']);		
    	            $total_outward_record_approved_gm_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_outward_approved_gm = get_string_of_array_id_daybook($id_outward_approved_gm_array);
					
				////////////////////////////////////////////Authorized////////////////////////////////////////////
			
			$outward_authorized_record =mysql_query("select outward_no from outward_record where giver='$emp_dept_list_res[emp_no]' and date='$selected_date' and generic_status='Authorized By Admin'");// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$to_date'
				while($outward_authorized_record_res= mysql_fetch_assoc($outward_authorized_record))
					{
					array_push($id_outward_authorized_array ,$outward_authorized_record_res['outward_no']);		
    	            $total_outward_record_authorized_count++;
					//$total_inward_record_prepared_count += $inward_record['count(*)'];
					}
					$id_stock_outward_authorized = get_string_of_array_id_daybook($id_outward_authorized_array);
		  				
						
						
				}//close while	
				
			$total_outward_record_prepared += $total_outward_record_prepared_count;
			$total_outward_record_posted += $total_outward_record_posted_count;
			$total_outward_record_approved_hod += $total_outward_record_approved_hod_count;
			$total_outward_record_approved_manager += $total_outward_record_approved_manager_count;
			$total_outward_record_approved_gm += $total_outward_record_approved_gm_count;
			$total_outward_record_authorized += $total_outward_record_authorized_count;
			
			echo '<td align="center"><center><a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.''.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_prepared.'\')">'.$total_outward_record_prepared_count.'<br>';
			echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Posted'.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_posted.'\')">'.$total_outward_record_posted_count.'<br>';
			echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.'Inward Record'.'\',\''.$id_stock_outward_approved_hod.'\')">'.$total_outward_record_approved_hod_count.'<br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_approved_manager.'\')">'.$total_outward_record_approved_manager_count.'<br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_approved_gm.'\')">'.$total_outward_record_approved_gm_count.'<br>';
		echo '<a href="#bottom" onmouseover="" onclick="show_all_clients(\''.$dept_res['dept_no'].'\',\'Outward Record\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\''.'Outward Record'.'\',\''.$id_stock_outward_authorized.'\')">'.$total_outward_record_authorized_count.'<br>';			
	}//close while
		
	echo '<td>Prepared:'.$total_outward_record_prepared.'<br>Posted:'.$total_outward_record_posted.'<br>HOD:'.$total_outward_record_approved_hod.'<br>Manager:'.$total_outward_record_approved_manager.'<br>GM:'.$total_outward_record_approved_gm.'<br>Admin:'.$total_outward_record_authorized.'</td>';	
			
	?>
	</tr>	
			
<?php
}
elseif($types == 'Timesheet')
{
?>


<tr><th>Created</th>
	<?php			
    $total_timesheet_created=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$total_deptwise_timesheet_created=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$timesheet_created = mysql_fetch_assoc(mysql_query("select count(*) from daily_timesheet_entry where status='Created' and emp_id='$emp_dept_list_res[emp_no]' and date='$selected_date'"));// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$selected_date'
		$total_deptwise_timesheet_created += $timesheet_created['count(*)'];
		}
		$total_timesheet_created += $total_deptwise_timesheet_created;
		echo '<td align="center"><center>'.$total_deptwise_timesheet_created.'&nbsp;&nbsp;</center></td>';
	}
		echo '<th><center>'.$total_timesheet_created.'&nbsp;&nbsp;</center></th>';		
		
			
	?>
	</tr>	
	<tr><th>Completed</th>
	<?php	
	$total_timesheet_completed=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$total_deptwise_timesheet_completed=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$timesheet_completed = mysql_fetch_assoc(mysql_query("select count(*) from daily_timesheet_entry where status='completed' and emp_id='$emp_dept_list_res[emp_no]' and date='$selected_date'"));// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$selected_date'
		$total_deptwise_timesheet_completed += $timesheet_completed['count(*)'];
		}
		$total_timesheet_completed += $total_deptwise_timesheet_completed;
		echo '<td align="center"><center>'.$total_deptwise_timesheet_completed.'&nbsp;&nbsp;</center></td>';
	}
		echo '<th><center>'.$total_timesheet_completed.'&nbsp;&nbsp;</center></th>';		
		

	?>
	</tr>		
	<tr><th>Approved</th>
	<?php	
	$total_timesheet_approved=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$total_deptwise_timesheet_approved=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$timesheet_approved = mysql_fetch_assoc(mysql_query("select count(*) from daily_timesheet_entry where status='approved' and emp_id='$emp_dept_list_res[emp_no]' and date='$selected_date'"));// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$selected_date'
		$total_deptwise_timesheet_approved += $timesheet_approved['count(*)'];
		}
		$total_timesheet_approved += $total_deptwise_timesheet_approved;
		echo '<td align="center"><center>'.$total_deptwise_timesheet_approved.'&nbsp;&nbsp;</center></td>';
	}
		echo '<th><center>'.$total_timesheet_approved.'&nbsp;&nbsp;</center></th>';			
	?>
	</tr>	
	<tr><th>Authorized</th>
	<?php	
	$total_timesheet_authorized=0;
	$dept_sq = mysql_query("select dept_no from dept order by dept_no");
	while ($dept_res = mysql_fetch_assoc($dept_sq))
	{
		$total_deptwise_timesheet_authorized=0;
		$emp_dept_list = mysql_query("select emp_no from emp where dept_no='$dept_res[dept_no]'");
		while($emp_dept_list_res = mysql_fetch_assoc($emp_dept_list))
		{
		$timesheet_authorized = mysql_fetch_assoc(mysql_query("select count(*) from daily_timesheet_entry where status='authorized' and emp_id='$emp_dept_list_res[emp_no]' and date='$selected_date'"));// where assigned_to='$emp_dept_list_res[emp_no]' and created_date='$selected_date'
		$total_deptwise_timesheet_authorized += $timesheet_authorized['count(*)'];
		}
		$total_timesheet_authorized += $total_deptwise_timesheet_authorized;
		echo '<td align="center"><center>'.$total_deptwise_timesheet_authorized.'&nbsp;&nbsp;</center></td>';
	}
		echo '<th><center>'.$total_timesheet_authorized.'&nbsp;&nbsp;</center></th>';		

	?>
	</tr>	
			
<?php
}
elseif($types == 'Forms')
{        
?>
<table width="900px" border="0" align="center" cellpadding="4" cellspacing="0">
<tr bgcolor="#FFCCCC" height="15">
<td colspan="4" class="lnk" id="lnk1" onclick="toggle_visibility('tbl1','lnk1');" ><a href="#buttom" title="ROC" style="color:#000033"><strong>ROC</strong></a></td>
<!--<td bgcolor="#C0C0C0" align="right"><input class="lnk" id="lnk1" type="button" value="[+] Expand" onclick="toggle_visibility('tbl1','lnk1');"></td>-->
</tr>
<tr>
<td colspan="4">
<table width="100%" border="1" cellpadding="4" cellspacing="0" id="tbl1" class="tbl">
<?php 
$total = 0 ;	
$get_form_table = mysql_query("select distinct(tasks.table_name),dept.dept_no,tasks.task_name from tasks,dept where tasks.type='form' and tasks.dept_no=dept.dept_no order by dept.dept_no");
$i = 1 ;
while($res_table_name = mysql_fetch_assoc($get_form_table))
{	
    $table_name = $res_table_name['table_name'];
	$form_name = $res_table_name['task_name'];
	
	//echo '<tr><th>'.$res_table_name['task_name'].'</th></tr>';
	if($i%2!=0)	
		echo '<tr style="background-color:#FFFF99">';
	else
	   echo '<tr>';
	if($res_table_name['dept_no']=='D10')
    {	 
         ?>
           
          <?php 	
	     if($table_name == 'private_cmpy_various_form_used')  
		 {		 
		 $total_private = 0;
		 $created_roc_count = 0;
		 $work_roc_count = 0;
		 $complete_roc_count = 0;
		 $roc_array = array();
		 $created_roc_array = array();
		 $work_roc_array = array();
		 $complete_roc_array = array();
		 
		 
		 $sq_roc_created_work = mysql_query("select fcroc_no from private_cmpy_various_form_used where date='$selected_date' and form_status!='Complete' and roc_category='$form_name'");
		 while($res_roc_created_work = mysql_fetch_array($sq_roc_created_work))
		 {	
		    
		 	$form_status_count  = get_form_generic_status($table_name,$res_roc_created_work['fcroc_no']);			
			if($form_status_count == 1)
			{
			   $created_roc_count++ ;
			   array_push($created_roc_array,$res_roc_created_work['fcroc_no']);			 	
			}
			elseif($form_status_count>=2)
			{
			   $work_roc_count++ ;
			   array_push($work_roc_array,$res_roc_created_work['fcroc_no']);
			}		 	
			$total_private++;
		 }
		 
		 $created_roc_string = get_string_of_array_id_daybook($created_roc_array);
		 $work_roc_string = get_string_of_array_id_daybook($work_roc_array);
		 // echo "created".$created_form_count;
		 
 		 ////////////////////////////////////code for completed///////////////////////////////////////
		 
		 $sq_roc_complete = mysql_query("select fcroc_no from private_cmpy_various_form_used where date='$selected_date' and form_status='Complete' and roc_category='$form_name'");
		 while($res_roc_complete = mysql_fetch_array($sq_roc_complete))
		 {
		 	array_push($complete_roc_array,$res_roc_complete['fcroc_no']);				
			$complete_roc_count++;			
		 }
		 $complete_roc_string = get_string_of_array_id_daybook($complete_roc_array);
		 
		 ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
		 		 
		$sq_roc = mysql_query("select fcroc_no from private_cmpy_various_form_used where form_status='Complete' and roc_category='$form_name'");		
		while($res_roc = mysql_fetch_assoc($sq_roc))
		{
		//$roc_array[$count_array] = $res_roc['plcr_no'];
		array_push($roc_array,$res_roc['fcroc_no']);
		$total_private++;			
		}
	    ////////////////////////////////////////////////////////function call for find count from generic approve///////////////////////////////
		$count_roc_array = get_generic_status_counts($table_name,$selected_date,$roc_array);
	
		
		////////////////////////////////////////////////////////function call for create string from array////////////////////////////////////////
		$roc_id_hod = get_string_of_array_id_daybook($count_roc_array[0]);
		$roc_id_manager = get_string_of_array_id_daybook($count_roc_array[1]);
		$roc_id_gm = get_string_of_array_id_daybook($count_roc_array[2]);
		//$roc_id_admin = get_string_of_array_id_daybook($count_roc_array[3]);
		 
		 //echo '<tr>';
         ?>
         
         <?php 
		 echo '<th width="100">'.$res_table_name['task_name'].'</th>';		 
		 //echo '<td><center>'.'-'.'</center></td>';	
		 
		 //echo '<td><center>'.$total_private.'</center></td>';	
		 //echo '<td><center>'.'<a href="#bottom" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Pending'.'\',\''.$form_name.'\',\''.$form_id_string.'\')">'.$total_private.'</a></center></td>';	
		 
		 echo '<td><center>'.'<a href="#bottom" title="Created:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.$form_name.'\',\''.$created_roc_string.'\')">'.$created_roc_count.'</a></td>';		 
		 
		 echo '<td><center>'.'<a href="#bottom" title="Work In Progress:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Work In Progress'.'\',\''.$form_name.'\',\''.$work_roc_string.'\')">'.$work_roc_count.'</a></td>';		 	
		 
		 echo '<td><center>'.'<a href="#bottom" title="Completed:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\''.$form_name.'\',\''.$complete_roc_string.'\')">'.$complete_roc_count.'</a></td>';
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By HOD:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.$form_name.'\',\''.$roc_id_hod.'\')">'.sizeof($count_roc_array[0]).'</a></td>';	
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By Manager:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.$form_name.'\',\''.$roc_id_manager.'\')">'.sizeof($count_roc_array[1]).'</a></center></td>';	
		 
		  echo '<td><center>'.'<a href="#bottom" title="Approved By GM:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\''.$form_name.'\',\''.$roc_id_gm.'\')">'.sizeof($count_roc_array[2]).'</a></center></td>';	
		 
		 //echo '<td><center>'.'<a href="#bottom" title="Authorized By Admin:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\''.$form_name.'\',\''.$roc_id_admin.'\')">'.sizeof($count_roc_array[3]).'</a></center></td>';
		 
		 //echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
 		// echo '<td><center>'.'-'.'</center></td>';			
		 //echo '<td><center>'.'-'.'</center></td>';	
 		// echo '<td><center>'.'-'.'</center></td>';	 
		// echo '<td><center>'.'-'.'</center></td>';
		// echo '<td><center>'.$total_private.'</center></td>';
		
		//echo '<td><center>'.$created_roc_count.'<br>'.$work_roc_count.'<br>'.$complete_roc_count.'<br>'.sizeof($count_roc_array[0]).'<br>'.sizeof($count_roc_array[1]).'<br>'.sizeof($count_roc_array[2]).'<br>'.sizeof($count_roc_array[3]).'</center></td>';
		
		 echo '</tr>';	      
        
         }	 
		 elseif($table_name == 'private_limited_company_regi')
		 {
		 $total_private = 0;
		 $created_private_comp_regi_count = 0;
		 $work_private_comp_regi_count = 0;
		 $complete_private_comp_regi_count = 0;
		 $private_comp_regi_array = array();
		 $created_private_comp_regi_array = array();
		 $work_private_comp_regi_array = array();
		 $complete_private_comp_regi_array = array();
		 
		 
		 $sq_private_comp_regi_created_work = mysql_query("select plcr_no from private_limited_company_regi where date='$selected_date' and form_status!='Complete'");
		 while($res_private_comp_regi_created_work = mysql_fetch_array($sq_private_comp_regi_created_work))
		 {	
		    
		 	$form_status_count  = get_form_generic_status($table_name,$res_private_comp_regi_created_work['plcr_no']);			
			if($form_status_count == 1)
			{
			   $created_private_comp_regi_count++ ;
			   array_push($created_private_comp_regi_array,$res_private_comp_regi_created_work['plcr_no']);			 	
			}
			elseif($form_status_count>=2)
			{
			   $work_private_comp_regi_count++ ;
			   array_push($work_private_comp_regi_array,$res_private_comp_regi_created_work['plcr_no']);
			}		 	
			$total_private++;
		 }
		 
		 $created_private_comp_regi_string = get_string_of_array_id_daybook($created_private_comp_regi_array);
		 $work_private_comp_regi_string = get_string_of_array_id_daybook($work_private_comp_regi_array);
		 // echo "created".$created_form_count;
		 
 		 ////////////////////////////////////code for completed///////////////////////////////////////
		 
		 $sq_private_comp_regi_complete = mysql_query("select plcr_no from private_limited_company_regi where date='$selected_date' and form_status='Complete'");
		 while($res_private_comp_regi_complete = mysql_fetch_array($sq_private_comp_regi_complete))
		 {
		 	array_push($complete_private_comp_regi_array,$res_private_comp_regi_complete['plcr_no']);				
			$complete_private_comp_regi_count++;			
		 }
		 $complete_private_comp_regi_string = get_string_of_array_id_daybook($complete_private_comp_regi_array);
		 
		 ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
		 		 
		$sq_private_comp_regi = mysql_query("select plcr_no from private_limited_company_regi where form_status='Complete'");		
		while($res_private_comp_regi = mysql_fetch_assoc($sq_private_comp_regi))
		{
		//$private_comp_regi_array[$count_array] = $res_private_comp_regi['plcr_no'];
		array_push($private_comp_regi_array,$res_private_comp_regi['plcr_no']);
		$total_private++;			
		}
	    ////////////////////////////////////////////////////////function call for find count from generic approve///////////////////////////////
		$count_private_comp_regi_array = get_generic_status_counts($table_name,$selected_date,$private_comp_regi_array);
	
		
		////////////////////////////////////////////////////////function call for create string from array////////////////////////////////////////
		$private_comp_regi_id_hod = get_string_of_array_id_daybook($count_private_comp_regi_array[0]);
		$private_comp_regi_id_manager = get_string_of_array_id_daybook($count_private_comp_regi_array[1]);
		$private_comp_regi_id_gm = get_string_of_array_id_daybook($count_private_comp_regi_array[2]);
		//$private_comp_regi_id_admin = get_string_of_array_id_daybook($count_private_comp_regi_array[3]);
		 ?>
         
      
         <?php 
		// echo '<tr>';
		 echo '<th>'.$res_table_name['task_name'].'</th>';		 
		// echo '<td><center>'.'-'.'</center></td>';	
		 
		 //echo '<td><center>'.$total_private.'</center></td>';	
		 //echo '<td><center>'.'<a href="#bottom" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Pending'.'\',\''.$form_name.'\',\''.$form_id_string.'\')">'.$total_private.'</a></center></td>';	
		 
		 echo '<td><center>'.'<a href="#bottom" title="Created:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.$form_name.'\',\''.$created_private_comp_regi_string.'\')">'.$created_private_comp_regi_count.'</a></td>';		 
		 
		 echo '<td><center>'.'<a href="#bottom" title="Work In Progress:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Work In Progress'.'\',\''.$form_name.'\',\''.$work_private_comp_regi_string.'\')">'.$work_private_comp_regi_count.'</a></td>';		 	
		 echo '<td><center>'.'<a href="#bottom" title="Completed:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\''.$form_name.'\',\''.$complete_private_comp_regi_string.'\')">'.$complete_private_comp_regi_count.'</a>';
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By HOD:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.$form_name.'\',\''.$private_comp_regi_id_hod.'\')">'.sizeof($count_private_comp_regi_array[0]).'</a></td>';	
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By Manager:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.$form_name.'\',\''.$private_comp_regi_id_manager.'\')">'.sizeof($count_private_comp_regi_array[1]).'</a></td>';	
		 
		  echo '<td><center>'.'<a href="#bottom" title="Approved By GM:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\''.$form_name.'\',\''.$private_comp_regi_id_gm.'\')">'.sizeof($count_private_comp_regi_array[2]).'</a></td>';	
		 
		// echo '<td><center>'.'<a href="#bottom" title="Authorized By Admin:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\''.$form_name.'\',\''.$private_comp_regi_id_admin.'\')">'.sizeof($count_private_comp_regi_array[3]).'</a></center></td>';
		 
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
 		// echo '<td><center>'.'-'.'</center></td>';			
		// echo '<td><center>'.'-'.'</center></td>';	
 		// echo '<td><center>'.'-'.'</center></td>';	 
		 //echo '<td><center>'.'-'.'</center></td>';
		//echo '<td><center>'.$created_private_comp_regi_count.'<br>'.$work_private_comp_regi_count.'<br>'.$complete_private_comp_regi_count.'<br>'.sizeof($count_private_comp_regi_array[0]).'<br>'.sizeof($count_private_comp_regi_array[1]).'<br>'.sizeof($count_private_comp_regi_array[2]).'<br>'.sizeof($count_private_comp_regi_array[3]).'</center></td>';
		 echo '</tr>';	 
		  }	 
		 	
    }
$i++;
}
?>
</table></td></tr></table>
<table width="800px" border="0" align="center" cellpadding="4" cellspacing="0">
<tr  height="15">
<td colspan="4" class="lnk" id="lnk2" onClick="toggle_visibility('tbl2','lnk2');">

<a href="#buttom" title="ALLIED SERVICES" style="color:#000033"><strong>ALLIED SERVICES</strong></a>
</td>
<!--<td bgcolor="#C0C0C0" align="right"><input class="lnk" id="lnk2" type="button" value="[+] Expand" onClick="toggle_visibility('tbl2','lnk2');"></td>-->
</tr>
<tr>
<td colspan="4">
<table width="100%" border="0" cellpadding="4" cellspacing="0" id="tbl2" name="tbl2" class="tbl">
<?php
$total = 0 ;	
$get_form_table_allied_services = mysql_query("select distinct(tasks.table_name),dept.dept_no,tasks.task_name from tasks,dept where tasks.type='form' and tasks.dept_no=dept.dept_no order by dept.dept_no");
$i = 1 ;
while($res_table_name = mysql_fetch_assoc($get_form_table_allied_services))
{	
    $table_name = $res_table_name['table_name'];
	$form_name = $res_table_name['task_name'];
	
	if($i%2!=0)	
		echo '<tr style="background-color:#FFFF99">';
	else
	   echo '<tr>';
	if($res_table_name['dept_no']=='D2')
	{	 		 
		 $created_form_id_array = array();		 		
		 $work_in_progress_form_id_array = array();
		 $complete_form_id_array = array();		
		 $generic_status_form_id_array = array();
		 $generic_status_table_name_array = array(); 		
		 $created_form_count = 0;
		 $work_in_progress_form_count = 0;
		 $complete_form_count = 0;
		 $generic_status_form_count = 0;
		 ////////////////////////////////////code for created and work in progress forms///////////////////////////////////////
	     $sq_forms_table_d2 = mysql_query("select * from $table_name where date='$selected_date' and form_status!='Complete'");
		 while($res_forms_table_d2 = mysql_fetch_array($sq_forms_table_d2))
		 {	
		    
		 	$form_status_count  = get_form_generic_status($table_name,$res_forms_table_d2[0]);			
			if($form_status_count == 1)
			{
			   $created_form_count++ ;
			  // echo  $created_form_count. "*".$res_forms_table_d2[0]."#";
			   array_push($created_form_id_array,$res_forms_table_d2[0]);			 	
			}
			elseif($form_status_count>=2)
			{
			   $work_in_progress_form_count++ ;
			   array_push($work_in_progress_form_id_array,$res_forms_table_d2[0]);
			}		 	
			$total++;
		 }
		 
		 $created_form_id_string = get_string_of_array_id_daybook($created_form_id_array);
		 
		 //echo "created ".$created_form_id_string;
		 $work_in_progress_form_id_string = get_string_of_array_id_daybook($work_in_progress_form_id_array);
		 // echo "created".$created_form_count;
		 
 		 ////////////////////////////////////code for completed///////////////////////////////////////
		 
		 $sq_forms_table_complete_d2 = mysql_query("select * from $table_name where date='$selected_date' and form_status='Complete'");
		 while($res_forms_table_complete_d2 = mysql_fetch_array($sq_forms_table_complete_d2))
		 {
		 	array_push($complete_form_id_array,$res_forms_table_complete_d2[0]);				
			$complete_form_count++;			
		 }
		 $complete_form_id_string = get_string_of_array_id_daybook($complete_form_id_array);
		 
		
	
	//////////////////////////////////////////code for approval/////////////////////////////////////////////////////////////////////
	
	 	 $sq_forms_table_generic_status_d2 = mysql_query("select * from $table_name where form_status='Complete'");
		 while($res_forms_table_generic_status_d2 = mysql_fetch_array($sq_forms_table_generic_status_d2))
		 {
		 	array_push($generic_status_form_id_array,$res_forms_table_generic_status_d2[0]);				
			$generic_status_form_count++;			
		 }
		 //print_r($generic_status_form_id_array);
		 $generic_status_form_id_string = get_string_of_array_id_daybook($generic_status_form_id_array);
		 //echo "string ".$generic_status_form_id_string;
         $count_of_generic_status_form = get_generic_status_counts($table_name,$selected_date,$generic_status_form_id_array);
	
	    // print_r($count_of_generic_status_form[0]);
		 
		$id_hod = get_string_of_array_id_daybook($count_of_generic_status_form[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_status_form[1]);
		$id_gm = get_string_of_array_id_daybook($count_of_generic_status_form[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_status_form[3]);
			 
		
		 //echo '<tr>';
		 echo '<th width="100">'.$res_table_name['task_name'].'</th>';		 
		// echo '<td><center>'.'-'.'</center></td>';	
		 //echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.$total.'</center></td>';
		 echo '<td><center>'.'<a href="#bottom" title="Created:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.$form_name.'\',\''.$created_form_id_string.'\')">'.$created_form_count.'</a></center></td>';		 
		 
		 echo '<td><center>'.'<a href="#bottom" title="Work In Progress:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Work In Progress'.'\',\''.$form_name.'\',\''.$work_in_progress_form_id_string.'\')">'.$work_in_progress_form_count.'</a></center></td>';		 	
		 echo '<td><center>'.'<a href="#bottom" title="Completed:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\''.$form_name.'\',\''.$complete_form_id_string.'\')">'.$complete_form_count.'</a></center></td>';
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By HOD:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.$form_name.'\',\''.$id_hod.'\')">'.sizeof($count_of_generic_status_form[0]).'</a></center></td>';	
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By Manager:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.$form_name.'\',\''.$id_manager.'\')">'.sizeof($count_of_generic_status_form[1]).'</a></center></td>';	
		 
		  echo '<td><center>'.'<a href="#bottom" title="Approved By GM:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\''.$form_name.'\',\''.$id_gm.'\')">'.sizeof($count_of_generic_status_form[2]).'</a></center></td>';	
		 
		 //echo '<td><center>'.'<a href="#bottom" title="Authorized By Admin:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\''.$form_name.'\',\''.$id_admin.'\')">'.sizeof($count_of_generic_status_form[3]).'</a></center></td>';	
		 
	
		 echo '</tr>';	
		 $total = 0;
	}
$i++;
}
?>
</table></td></tr></table>
<table width="800px" border="0" align="center" cellpadding="4" cellspacing="0">
<tr bgcolor="#FFCCCC" height="15">
<td colspan="4" class="lnk" id="lnk3" onClick="toggle_visibility('tbl3','lnk3');">
<a href="#buttom" title="TAXATION" style="color:#000033"><strong>TAXATION</strong></a>

</td>
<!--<td bgcolor="#C0C0C0" align="right"><input class="lnk" id="lnk3" type="button" value="[+] Expand" onClick="toggle_visibility('tbl3','lnk3');"></td>-->
</tr>
<tr>
<td colspan="4">
<table width="100%" border="0" cellpadding="4" cellspacing="0" id="tbl3" name="tbl3" class="tbl">
<?php 
	/*elseif($res_table_name['dept_no']=='D3')
	{    	
		// from not exist
			
	}*/
$total = 0 ;	
$get_form_table = mysql_query("select distinct(tasks.table_name),dept.dept_no,tasks.task_name from tasks,dept where tasks.type='form' and tasks.dept_no=dept.dept_no order by dept.dept_no");
$i = 1 ;
while($res_table_name = mysql_fetch_assoc($get_form_table))
{	
$table_name = $res_table_name['table_name'];
$form_name = $res_table_name['task_name'];

	if($i%2!=0)	
		echo '<tr style="background-color:#FFFF99">';
	else
	   echo '<tr>';
	   
	if($res_table_name['dept_no']=='D4')
	{
		 $created_form_id_array = array();		 		
		 $work_in_progress_form_id_array = array();
		 $complete_form_id_array = array();		
		 $generic_status_form_id_array = array();
		 $generic_status_table_name_array = array(); 		
		 $created_form_count = 0;
		 $work_in_progress_form_count = 0;
		 $complete_form_count = 0;
		 $generic_status_form_count = 0;
		 ////////////////////////////////////code for created and work in progress forms///////////////////////////////////////
	     $sq_forms_table_d4 = mysql_query("select * from $table_name where date='$selected_date' and form_status!='Complete'");
		 while($res_forms_table_d4 = mysql_fetch_array($sq_forms_table_d4))
		 {	
		    
		 	$form_status_count  = get_form_generic_status($table_name,$res_forms_table_d4[0]);			
			if($form_status_count == 1)
			{
			   $created_form_count++ ;
			   array_push($created_form_id_array,$res_forms_table_d4[0]);			 	
			}
			elseif($form_status_count>=2)
			{
			   $work_in_progress_form_count++ ;
			   array_push($work_in_progress_form_id_array,$res_forms_table_d4[0]);
			}		 	
			$total++;
		 }
		 
		 $created_form_id_string = get_string_of_array_id_daybook($created_form_id_array);
		 $work_in_progress_form_id_string = get_string_of_array_id_daybook($work_in_progress_form_id_array);
		 // echo "created".$created_form_count;
		 
 		 ////////////////////////////////////code for completed///////////////////////////////////////
		 
		 $sq_forms_table_complete_d4 = mysql_query("select * from $table_name where date='$selected_date' and form_status='Complete'");
		 while($res_forms_table_complete_d4 = mysql_fetch_array($sq_forms_table_complete_d4))
		 {
		 	array_push($complete_form_id_array,$res_forms_table_complete_d4[0]);				
			$complete_form_count++;			
		 }
		 $complete_form_id_string = get_string_of_array_id_daybook($complete_form_id_array);
		 
		

	
	//////////////////////////////////////////code for approval/////////////////////////////////////////////////////////////////////
	
	 	 $sq_forms_table_generic_status_d4 = mysql_query("select * from $table_name where form_status='Complete'");
		 while($res_forms_table_generic_status_d4 = mysql_fetch_array($sq_forms_table_generic_status_d4))
		 {
		 	array_push($generic_status_form_id_array,$res_forms_table_generic_status_d4[0]);				
			$generic_status_form_count++;			
		 }
		 //print_r($generic_status_form_id_array);
		 $generic_status_form_id_string = get_string_of_array_id_daybook($generic_status_form_id_array);
		 //echo "string ".$generic_status_form_id_string;
         $count_of_generic_status_form = get_generic_status_counts($table_name,$selected_date,$generic_status_form_id_array);
	
	    // print_r($count_of_generic_status_form[0]);
		 
		$id_hod = get_string_of_array_id_daybook($count_of_generic_status_form[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_status_form[1]);
		$id_gm = get_string_of_array_id_daybook($count_of_generic_status_form[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_status_form[3]);
			 
		
		
		 
		 //echo '<tr>';
		 echo '<th width="100">'.$res_table_name['task_name'].'</th>';		 
		 //echo '<td><center>'.'-'.'</center></td>';	
		 //echo '<td><center>'.'-'.'</center></td>';	
		 //echo '<td><center>'.'-'.'</center></td>';	
		 //echo '<td><center>'.'-'.'</center></td>';	
			 
		 
		 echo '<td><center>'.'<a href="#bottom" title="Created:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.$form_name.'\',\''.$created_form_id_string.'\')">'.$created_form_count.'</a></center></td>';		 
		 
		 echo '<td><center>'.'<a href="#bottom" title="Work In Progress:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Work In Progress'.'\',\''.$form_name.'\',\''.$work_in_progress_form_id_string.'\')">'.$work_in_progress_form_count.'</a></center></td>';		 	
		 echo '<td><center>'.'<a href="#bottom" title="Completed:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\''.$form_name.'\',\''.$complete_form_id_string.'\')">'.$complete_form_count.'</a></center></td>';
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By HOD:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.$form_name.'\',\''.$id_hod.'\')">'.sizeof($count_of_generic_status_form[0]).'</a></center></td>';	
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By Manager:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.$form_name.'\',\''.$id_manager.'\')">'.sizeof($count_of_generic_status_form[1]).'</a></center></td>';	
		 
		  echo '<td><center>'.'<a href="#bottom" title="Approved By GM:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\''.$form_name.'\',\''.$id_gm.'\')">'.sizeof($count_of_generic_status_form[2]).'</a></center></td>';	
		 
		// echo '<td><center>'.'<a href="#bottom" title="Authorized By Admin:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\''.$form_name.'\',\''.$id_admin.'\')">'.sizeof($count_of_generic_status_form[3]).'</a></center></td>';
		 
		// echo '<td><center>'.'-'.'</center></td>';	
		 //echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		 //echo '<td><center>'.'-'.'</center></td>';	
 		 //echo '<td><center>'.'-'.'</center></td>';	
		 //echo '<td><center>'.$total.'</center></td>'; 
		 //echo '<td><center>'.$created_form_count.'<br>'.$work_in_progress_form_count.'<br>'.$complete_form_count.'<br>'.sizeof($count_of_generic_status_form[0]).'<br>'.sizeof($count_of_generic_status_form[1]).'<br>'.sizeof($count_of_generic_status_form[2]).'<br>'.sizeof($count_of_generic_status_form[3]).'</center></td>';
		 echo '</tr>';	
		 
		 
		 $total = 0;
	
	
	}
$i++;
}

?>
</table></td></tr></table>
<table width="900px" border="0" align="center" cellpadding="4" cellspacing="0">
<tr  height="15">
<td colspan="4" class="lnk" id="lnk4" onClick="toggle_visibility('tbl4','lnk4');">

<a href="#buttom" title="ACCOUNTS" style="color:#000033"><strong>ACCOUNTS</strong></a>
</td>
<!--<td bgcolor="#C0C0C0" align="right"><input class="lnk" id="lnk4" type="button" value="[+] Expand" onClick="toggle_visibility('tbl4','lnk4');"></td>-->
</tr>
<tr>
<td colspan="4">
<table width="100%" border="0" cellpadding="4" cellspacing="0" id="tbl4" name="tbl4" class="tbl">
<?php    
$total = 0 ;	
$get_form_table = mysql_query("select distinct(tasks.table_name),dept.dept_no,tasks.task_name from tasks,dept where tasks.type='form' and tasks.dept_no=dept.dept_no order by dept.dept_no");
$i = 1 ;
while($res_table_name = mysql_fetch_assoc($get_form_table))
{	
$table_name = $res_table_name['table_name'];
$form_name = $res_table_name['task_name']; 
	if($res_table_name['dept_no']=='D5')
	{	
		
		 
		 
		 	 		 
		 $created_form_id_array = array();		 		
		 $work_in_progress_form_id_array = array();
		 $complete_form_id_array = array();		
		 $generic_status_form_id_array = array();
		 $generic_status_table_name_array = array(); 		
		 $created_form_count = 0;
		 $work_in_progress_form_count = 0;
		 $complete_form_count = 0;
		 $generic_status_form_count = 0;
		 ////////////////////////////////////code for created and work in progress forms///////////////////////////////////////
	     $sq_forms_table_d5 = mysql_query("select * from $table_name where date='$selected_date' and form_status!='Complete'");
		 while($res_forms_table_d5 = mysql_fetch_array($sq_forms_table_d5))
		 {	
		    
		 	$form_status_count  = get_form_generic_status($table_name,$res_forms_table_d5[0]);			
			if($form_status_count == 1)
			{
			   $created_form_count++ ;
			   array_push($created_form_id_array,$res_forms_table_d5[0]);			 	
			}
			elseif($form_status_count>=2)
			{
			   $work_in_progress_form_count++ ;
			   array_push($work_in_progress_form_id_array,$res_forms_table_d5[0]);
			}		 	
			$total++;
		 }
		 
		 $created_form_id_string = get_string_of_array_id_daybook($created_form_id_array);
		 $work_in_progress_form_id_string = get_string_of_array_id_daybook($work_in_progress_form_id_array);
		 // echo "created".$created_form_count;
		 
 		 ////////////////////////////////////code for completed///////////////////////////////////////
		 
		 $sq_forms_table_complete_d5 = mysql_query("select * from $table_name where date='$selected_date' and form_status='Complete'");
		 while($res_forms_table_complete_d5 = mysql_fetch_array($sq_forms_table_complete_d5))
		 {
		 	array_push($complete_form_id_array,$res_forms_table_complete_d5[0]);				
			$complete_form_count++;			
		 }
		 $complete_form_id_string = get_string_of_array_id_daybook($complete_form_id_array);
		 
		
	
	//////////////////////////////////////////code for approval/////////////////////////////////////////////////////////////////////
	
	 	 $sq_forms_table_generic_status_d5 = mysql_query("select * from $table_name where form_status='Complete'");
		 while($res_forms_table_generic_status_d5 = mysql_fetch_array($sq_forms_table_generic_status_d5))
		 {
		 	array_push($generic_status_form_id_array,$res_forms_table_generic_status_d5[0]);				
			$generic_status_form_count++;			
		 }
		 //print_r($generic_status_form_id_array);
		 $generic_status_form_id_string = get_string_of_array_id_daybook($generic_status_form_id_array);
		 //echo "string ".$generic_status_form_id_string;
         $count_of_generic_status_form = get_generic_status_counts($table_name,$selected_date,$generic_status_form_id_array);
	
	    // print_r($count_of_generic_status_form[0]);
		 
		$id_hod = get_string_of_array_id_daybook($count_of_generic_status_form[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_status_form[1]);
		$id_gm = get_string_of_array_id_daybook($count_of_generic_status_form[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_status_form[3]);
			 
		?>

<?php
		
		 
		 // echo '<tr>';
		 echo '<th width="100">'.$res_table_name['task_name'].'</th>';		 
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>'; 
		 //echo '<td><center>'.$total.'</center></td>'; 
		 
		// echo '<td><center>'.'<a href="#bottom" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Pending'.'\',\''.$form_name.'\',\''.$form_id_string.'\')">'.$total.'</a></center></td>';		 
		
		echo '<td><center>'.'<a href="#bottom" title="Created:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.$form_name.'\',\''.$created_form_id_string.'\')">'.$created_form_count.'</a></center></td>';		 
		 
		 echo '<td><center>'.'<a href="#bottom" title="Work In Progress:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Work In Progress'.'\',\''.$form_name.'\',\''.$work_in_progress_form_id_string.'\')">'.$work_in_progress_form_count.'</a></center></td>';		 	
		 echo '<td><center>'.'<a href="#bottom" title="Completed:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\''.$form_name.'\',\''.$complete_form_id_string.'\')">'.$complete_form_count.'</a></center></td>';
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By HOD:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.$form_name.'\',\''.$id_hod.'\')">'.sizeof($count_of_generic_status_form[0]).'</a></center></td>';	
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By Manager:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.$form_name.'\',\''.$id_manager.'\')">'.sizeof($count_of_generic_status_form[1]).'</a></center></td>';	
		 
		  echo '<td><center>'.'<a href="#bottom" title="Approved By GM:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\''.$form_name.'\',\''.$id_gm.'\')">'.sizeof($count_of_generic_status_form[2]).'</a></center></td>';	
		 
		// echo '<td><center>'.'<a href="#bottom" title="Authorized By Admin:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\''.$form_name.'\',\''.$id_admin.'\')">'.sizeof($count_of_generic_status_form[3]).'</a></center></td>';	
		 
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>'; 
		// echo '<td><center>'.$total.'</center></td>'; 
		//echo '<td><center>'.$created_form_count.'<br>'.$work_in_progress_form_count.'<br>'.$complete_form_count.'<br>'.sizeof($count_of_generic_status_form[0]).'<br>'.sizeof($count_of_generic_status_form[1]).'<br>'.sizeof($count_of_generic_status_form[2]).'<br>'.sizeof($count_of_generic_status_form[3]).'</center></td>';
		 echo '</tr>';			 
		 $total = 0;
	
	}
$i++;
}//
?>
</table></td></tr></table>
<table width="900px" border="0" align="center" cellpadding="4" cellspacing="0">
<tr  bgcolor="#FFCCCC" height="15"> 
<td colspan="4" class="lnk" id="lnk5" onClick="toggle_visibility('tbl5','lnk5');">

<a href="#buttom" title="VAT" style="color:#000033"><strong>VAT</strong></a>
</td>
<!--<td bgcolor="#C0C0C0" align="right"><input class="lnk" id="lnk5" type="button" value="[+] Expand" onClick="toggle_visibility('tbl5','lnk5');"></td>-->
</tr>
<tr>
<td colspan="4">
<table width="100%" border="0" cellpadding="4" cellspacing="0" id="tbl5" name="tbl5" class="tbl">
<?php 

	/*elseif($res_table_name['dept_no']=='D6')
	{
	  	 // from not exist
	
	}*/
$total = 0 ;	
$get_form_table = mysql_query("select distinct(tasks.table_name),dept.dept_no,tasks.task_name from tasks,dept where tasks.type='form' and tasks.dept_no=dept.dept_no order by dept.dept_no");
$i = 1 ;
while($res_table_name = mysql_fetch_assoc($get_form_table))
{	
$table_name = $res_table_name['table_name'];
$form_name = $res_table_name['task_name']; 

	if($res_table_name['dept_no']=='D7')
	{	
		
		 
		 
		 	 		 
		 $created_form_id_array = array();		 		
		 $work_in_progress_form_id_array = array();
		 $complete_form_id_array = array();		
		 $generic_status_form_id_array = array();
		 $generic_status_table_name_array = array(); 		
		 $created_form_count = 0;
		 $work_in_progress_form_count = 0;
		 $complete_form_count = 0;
		 $generic_status_form_count = 0;
		 ////////////////////////////////////code for created and work in progress forms///////////////////////////////////////
	     $sq_forms_table_d7 = mysql_query("select * from $table_name where date='$selected_date' and form_status!='Complete'");
		 while($res_forms_table_d7 = mysql_fetch_array($sq_forms_table_d7))
		 {	
		    
		 	$form_status_count  = get_form_generic_status($table_name,$res_forms_table_d7[0]);			
			if($form_status_count == 1)
			{
			   $created_form_count++ ;
			   array_push($created_form_id_array,$res_forms_table_d7[0]);			 	
			}
			elseif($form_status_count>=2)
			{
			   $work_in_progress_form_count++ ;
			   array_push($work_in_progress_form_id_array,$res_forms_table_d7[0]);
			}		 	
			$total++;
		 }
		 
		 $created_form_id_string = get_string_of_array_id_daybook($created_form_id_array);
		 $work_in_progress_form_id_string = get_string_of_array_id_daybook($work_in_progress_form_id_array);
		 // echo "created".$created_form_count;
		 
 		 ////////////////////////////////////code for completed///////////////////////////////////////
		 
		 $sq_forms_table_complete_d7 = mysql_query("select * from $table_name where date='$selected_date' and form_status='Complete'");
		 while($res_forms_table_complete_d7 = mysql_fetch_array($sq_forms_table_complete_d7))
		 {
		 	array_push($complete_form_id_array,$res_forms_table_complete_d7[0]);				
			$complete_form_count++;			
		 }
		 $complete_form_id_string = get_string_of_array_id_daybook($complete_form_id_array);
		 
		
	
	//////////////////////////////////////////code for approval/////////////////////////////////////////////////////////////////////
	
	 	 $sq_forms_table_generic_status_d7 = mysql_query("select * from $table_name where form_status='Complete'");
		 while($res_forms_table_generic_status_d7 = mysql_fetch_array($sq_forms_table_generic_status_d7))
		 {
		 	array_push($generic_status_form_id_array,$res_forms_table_generic_status_d7[0]);				
			$generic_status_form_count++;			
		 }
		 //print_r($generic_status_form_id_array);
		 $generic_status_form_id_string = get_string_of_array_id_daybook($generic_status_form_id_array);
		 //echo "string ".$generic_status_form_id_string;
         $count_of_generic_status_form = get_generic_status_counts($table_name,$selected_date,$generic_status_form_id_array);
	
	    // print_r($count_of_generic_status_form[0]);
		 
		$id_hod = get_string_of_array_id_daybook($count_of_generic_status_form[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_status_form[1]);
		$id_gm = get_string_of_array_id_daybook($count_of_generic_status_form[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_status_form[3]);
			 
		
		
		 
		 
		  //echo '<tr>';
		 echo '<th width="100">'.$res_table_name['task_name'].'</th>';		 
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		/// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>'; 
		// echo '<td><center>'.'-'.'</center></td>'; 
		// echo '<td><center>'.'-'.'</center></td>';
		 //echo '<td><center>'.$total.'</center></td>'; 
		 
		   echo '<td><center>'.'<a href="#bottom" title="Created:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.$form_name.'\',\''.$created_form_id_string.'\')">'.$created_form_count.'</a></center></td>';		 
		 
		 echo '<td><center>'.'<a href="#bottom" title="Work In Progress:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Work In Progress'.'\',\''.$form_name.'\',\''.$work_in_progress_form_id_string.'\')">'.$work_in_progress_form_count.'</a></center></td>';		 	
		 echo '<td><center>'.'<a href="#bottom" title="Completed:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\''.$form_name.'\',\''.$complete_form_id_string.'\')">'.$complete_form_count.'</a></center></td>';
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By HOD:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.$form_name.'\',\''.$id_hod.'\')">'.sizeof($count_of_generic_status_form[0]).'</a></center></td>';	
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By Manager:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.$form_name.'\',\''.$id_manager.'\')">'.sizeof($count_of_generic_status_form[1]).'</a></center></td>';	
		 
		  echo '<td><center>'.'<a href="#bottom" title="Approved By GM:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\''.$form_name.'\',\''.$id_gm.'\')">'.sizeof($count_of_generic_status_form[2]).'</a></center></td>';	
		 
		// echo '<td><center>'.'<a href="#bottom" title="Authorized By Admin:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\''.$form_name.'\',\''.$id_admin.'\')">'.sizeof($count_of_generic_status_form[3]).'</a></center></td>';		 
		  
		// echo '<td><center>'.'-'.'</center></td>'; 
		// echo '<td><center>'.'-'.'</center></td>';
		//echo '<td><center>'.$created_form_count.'<br>'.$work_in_progress_form_count.'<br>'.$complete_form_count.'<br>'.sizeof($count_of_generic_status_form[0]).'<br>'.sizeof($count_of_generic_status_form[1]).'<br>'.sizeof($count_of_generic_status_form[2]).'<br>'.sizeof($count_of_generic_status_form[3]).'</center></td>';
		 echo '</tr>';	
		 $total = 0;
	
	
	}
$i++;
}
?>
</table></td></tr></table>
<table width="900px" border="0" align="center" cellpadding="4" cellspacing="0">
<tr height="15">
<td colspan="4" class="lnk" id="lnk6" onClick="toggle_visibility('tbl6','lnk6');">

<a href="#buttom" title="EXCISE" style="color:#000033"><strong>EXCISE</strong></a>

</td>
<!--<td bgcolor="#C0C0C0" align="right"><input class="lnk" id="lnk6" type="button" value="[+] Expand" onClick="toggle_visibility('tbl6','lnk6');"></td>-->
</tr>
<tr>
<td colspan="4">
<table width="100%" border="0" cellpadding="4" cellspacing="0" id="tbl6" name="tbl6" class="tbl">
<?php 
	/*elseif($res_table_name['dept_no']=='D8')
	{
	// from not exist
	}*/
	
$total = 0 ;	
$get_form_table = mysql_query("select distinct(tasks.table_name),dept.dept_no,tasks.task_name from tasks,dept where tasks.type='form' and tasks.dept_no=dept.dept_no order by dept.dept_no");
$i = 1 ;
while($res_table_name = mysql_fetch_assoc($get_form_table))
{	
$table_name = $res_table_name['table_name'];
$form_name = $res_table_name['task_name']; 
 if($res_table_name['dept_no']=='D9')
	{	 
	    
		 
		 	 		 
		 $created_form_id_array = array();		 		
		 $work_in_progress_form_id_array = array();
		 $complete_form_id_array = array();		
		 $generic_status_form_id_array = array();
		 $generic_status_table_name_array = array(); 		
		 $created_form_count = 0;
		 $work_in_progress_form_count = 0;
		 $complete_form_count = 0;
		 $generic_status_form_count = 0;
		 ////////////////////////////////////code for created and work in progress forms///////////////////////////////////////
	     $sq_forms_table_d9 = mysql_query("select * from $table_name where date='$selected_date' and form_status!='Complete'");
		 while($res_forms_table_d9 = mysql_fetch_array($sq_forms_table_d9))
		 {	
		    
		 	$form_status_count  = get_form_generic_status($table_name,$res_forms_table_d9[0]);			
			if($form_status_count == 1)
			{
			   $created_form_count++ ;
			   array_push($created_form_id_array,$res_forms_table_d9[0]);			 	
			}
			elseif($form_status_count>=2)
			{
			   $work_in_progress_form_count++ ;
			   array_push($work_in_progress_form_id_array,$res_forms_table_d9[0]);
			}		 	
			$total++;
		 }
		 
		 $created_form_id_string = get_string_of_array_id_daybook($created_form_id_array);
		 $work_in_progress_form_id_string = get_string_of_array_id_daybook($work_in_progress_form_id_array);
		 // echo "created".$created_form_count;
		 
 		 ////////////////////////////////////code for completed///////////////////////////////////////
		 
		 $sq_forms_table_complete_d9 = mysql_query("select * from $table_name where date='$selected_date' and form_status='Complete'");
		 while($res_forms_table_complete_d9 = mysql_fetch_array($sq_forms_table_complete_d9))
		 {
		 	array_push($complete_form_id_array,$res_forms_table_complete_d9[0]);				
			$complete_form_count++;			
		 }
		 $complete_form_id_string = get_string_of_array_id_daybook($complete_form_id_array);
		 
		
	
	//////////////////////////////////////////code for approval/////////////////////////////////////////////////////////////////////
	
	 	 $sq_forms_table_generic_status_d9 = mysql_query("select * from $table_name where form_status='Complete'");
		 while($res_forms_table_generic_status_d9 = mysql_fetch_array($sq_forms_table_generic_status_d9))
		 {
		 	array_push($generic_status_form_id_array,$res_forms_table_generic_status_d9[0]);				
			$generic_status_form_count++;			
		 }
		 //print_r($generic_status_form_id_array);
		 $generic_status_form_id_string = get_string_of_array_id_daybook($generic_status_form_id_array);
		 //echo "string ".$generic_status_form_id_string;
         $count_of_generic_status_form = get_generic_status_counts($table_name,$selected_date,$generic_status_form_id_array);
	
	    // print_r($count_of_generic_status_form[0]);
		 
		$id_hod = get_string_of_array_id_daybook($count_of_generic_status_form[0]);
		$id_manager = get_string_of_array_id_daybook($count_of_generic_status_form[1]);
		$id_gm = get_string_of_array_id_daybook($count_of_generic_status_form[2]);
		//$id_admin = get_string_of_array_id_daybook($count_of_generic_status_form[3]);
			 
		
		
		 
		 //echo '<tr>';
		 echo '<th width="100">'.$res_table_name['task_name'].'</th>';		 
		 //echo '<td><center>'.'-'.'</center></td>';	
		 //echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		// echo '<td><center>'.'-'.'</center></td>';	
		// /echo '<td><center>'.'-'.'</center></td>'; 
		// echo '<td><center>'.'-'.'</center></td>'; 
		// echo '<td><center>'.'-'.'</center></td>'; 
		// echo '<td><center>'.'-'.'</center></td>'; 
		// echo '<td><center>'.'-'.'</center></td>'; 
		 	
		 
		  echo '<td><center>'.'<a href="#bottom" title="Created:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Created'.'\',\''.$form_name.'\',\''.$created_form_id_string.'\')">'.$created_form_count.'</a></center></td>';		 
		 
		 echo '<td><center>'.'<a href="#bottom" title="Work In Progress:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Work In Progress'.'\',\''.$form_name.'\',\''.$work_in_progress_form_id_string.'\')">'.$work_in_progress_form_count.'</a></center></td>';		 	
		 echo '<td><center>'.'<a href="#bottom" title="Completed:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Completed'.'\',\''.$form_name.'\',\''.$complete_form_id_string.'\')">'.$complete_form_count.'</a></center></td>';
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By HOD:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By HOD'.'\',\''.$form_name.'\',\''.$id_hod.'\')">'.sizeof($count_of_generic_status_form[0]).'</a></center></td>';	
		 
		echo '<td><center>'.'<a href="#bottom" title="Approved By Manager:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By Manager'.'\',\''.$form_name.'\',\''.$id_manager.'\')">'.sizeof($count_of_generic_status_form[1]).'</a></center></td>';	
		 
		  echo '<td><center>'.'<a href="#bottom" title="Approved By GM:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Approved By GM'.'\',\''.$form_name.'\',\''.$id_gm.'\')">'.sizeof($count_of_generic_status_form[2]).'</a></center></td>';	
		 
		// echo '<td><center>'.'<a href="#bottom" title="Authorized By Admin:'.$form_name.'" onclick="show_all_clients(\''.$res_table_name['dept_no'].'\',\'Forms\',\''.$table_name.'\',\''.$selected_date.'\',\''.'Authorized By Admin'.'\',\''.$form_name.'\',\''.$id_admin.'\')">'.sizeof($count_of_generic_status_form[3]).'</a></center></td>';	 
		  
		 // echo '<td><center>'.$created_form_count.'<br>'.$work_in_progress_form_count.'<br>'.$complete_form_count.'<br>'.sizeof($count_of_generic_status_form[0]).'<br>'.sizeof($count_of_generic_status_form[1]).'<br>'.sizeof($count_of_generic_status_form[2]).'<br>'.sizeof($count_of_generic_status_form[3]).'</center></td>';
		 echo '</tr>';	
		 $total = 0;
		
	}
	$i++;
} 
?>
</table></td></tr></table>
<?php 
}

?>