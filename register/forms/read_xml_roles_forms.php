<?php //mysql_connect('localhost', 'root', 'xampp123') or DIE ("Unable to connect to Database Server");
mysql_connect('localhost', 'root', '') or DIE ("Unable to connect to Database Server");
if(!isset($_SESSION))
session_start();

mysql_select_db($_SESSION['dbname']) or DIE ("Could not select database");
 ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>

</head>

<body>
<?php

class roles_xml 
{

//////
function displaylinks()
{
	$features = array();
	$links = array();
	$loc = array();
	$parent = array();
	$priority = array();
	$buf_parent = '';
	
	$sq1 = mysql_query("select * from roles where role='$_SESSION[user_role]' order by parent_feature");
	while($r1 = mysql_fetch_assoc($sq1))
	{	
	 if($buf_parent != $r1['parent_feature'])
	 {
	  $sq = mysql_query("select * from roles where role='$_SESSION[user_role]' and parent_feature='$r1[parent_feature]' order by priority");
	  while($r = mysql_fetch_assoc($sq))
	   {
   			array_push($features, $r['feature']);
			array_push($links, $r['link']);
			array_push($loc, $r['location']);
			array_push($parent, $r['parent_feature']);
			array_push($priority, $r['priority']);
		}
		$buf_parent = $r1['parent_feature'];
	  }
	}
?>
 <ul class="art-vmenu">
<?php
$feature_len = sizeof($features);
$parent_len = sizeof($parent);
$count = 0;

$buf = '';
for($i=0;$i<$feature_len;$i++)
{
if($parent[$i]!=$buf)
{
//$loc[$i] = str_replace(">", "\\", $loc[$i]);

?>
	<li>
	<?php
if ($features[$i]=='Timesheet')
		{            
		           if($_SESSION['user_role'] == 'Manager')
					{
					   
					    $count_for_hod_approve = 0;
						
					    $emp_app = mysql_query("select emp_id,timesheet_id from daily_timesheet_entry,login where daily_timesheet_entry.emp_id=login.emp_no and role='Department head' and status='completed'");
                        while($emp = mysql_fetch_assoc($emp_app))
                        {
						  $count_for_hod_approve = $count_for_hod_approve + 1;
						  
                        }
						
						$count_for_emp_authorise = 0;
					    $emp_app = mysql_query("select emp_id,timesheet_id from daily_timesheet_entry,login where daily_timesheet_entry.emp_id=login.emp_no and (role='Employee' or role='Receptionist' or role='Cashier') and status='approved'");
                        while($emp = mysql_fetch_assoc($emp_app))
                        {
						  $count_for_emp_authorise = $count_for_emp_authorise + 1;
                        }
						
					}
					
					if($_SESSION['user_role'] == 'Admin')
					{
					    $total_approve_authorise_count =0;
						$count_for_approve = 0;
					    $emp_id = mysql_query("select emp_id,timesheet_id from daily_timesheet_entry,login where daily_timesheet_entry.emp_id=login.emp_no and  role='Manager' and status='completed'");
                        while($emp = mysql_fetch_assoc($emp_id))
                        {
						  $count_for_approve = $count_for_approve + 1;
                        }
						
						$count_for_cashier_approve = 0;
						
					    $emp_app = mysql_query("select emp_id,timesheet_id from daily_timesheet_entry,login where daily_timesheet_entry.emp_id=login.emp_no and role='Cashier' and status='completed'");
                        while($emp = mysql_fetch_assoc($emp_app))
                        {
						  $count_for_cashier_approve = $count_for_cashier_approve + 1;
                        }
						
						$total_approve_authorise_count = $count_for_approve + $count_for_cashier_approve;
						
						$count_for_authorise = 0;
					    $emp_id = mysql_query("select emp_id,timesheet_id from daily_timesheet_entry,login where daily_timesheet_entry.emp_id=login.emp_no and  (role='Manager' or role='Department head') and status='approved'");
                        while($emp = mysql_fetch_assoc($emp_id))
                        {
						  $count_for_authorise = $count_for_authorise + 1;
                        }
					}
					
					?>
					<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php if($_SESSION['user_role'] == 'Manager'){  echo "Approve:".$count_for_hod_approve." Authorize:".$count_for_emp_authorise; } if($_SESSION['user_role'] == 'Admin'){  echo "Approve:".$total_approve_authorise_count. " Authorize:".$count_for_authorise; }  ?>" ><?php echo $features[$i]; ?>
					<?php
					if($_SESSION['user_role'] == 'Manager')
					{
						$count_for_menu_approve = 0;
					    $emp_id = mysql_query("select emp_id,timesheet_id from daily_timesheet_entry,login where daily_timesheet_entry.emp_id=login.emp_no and role='Department head' and status='completed'");
                        while($emp = mysql_fetch_assoc($emp_id))
                        {
						  $count_for_menu_approve = $count_for_menu_approve + 1;
                        }
						
						$count_for_menu_authorise = 0;
					    $emp_id = mysql_query("select emp_id,timesheet_id from daily_timesheet_entry,login where daily_timesheet_entry.emp_id=login.emp_no and (role='Employee' or role='Receptionist' or role='Cashier') and status='approved'");
                        while($emp = mysql_fetch_assoc($emp_id))
                        {
						  $count_for_menu_authorise = $count_for_menu_authorise + 1;
                        }
						
						$total_count=$count_for_menu_approve + $count_for_menu_authorise;
						
						echo "(<blink><b><font color='red'>".$total_count."</font></b></blink>)";
					}
					/////////////////////////////Code For Admin//////////////////////////////////////
					else if($_SESSION['user_role'] == 'Admin')
					{   
					
					   $total_approve_authorise_count=0;
						$count_for_approve = 0;
					    $emp_id = mysql_query("select emp_id,timesheet_id from daily_timesheet_entry,login where daily_timesheet_entry.emp_id=login.emp_no and  role='Manager' and status='completed'");
                        while($emp = mysql_fetch_assoc($emp_id))
                        {
						  $count_for_approve = $count_for_approve + 1;
                        }
						
					
						$count_for_cashier_approve = 0;
						
					    $emp_app = mysql_query("select emp_id,timesheet_id from daily_timesheet_entry,login where daily_timesheet_entry.emp_id=login.emp_no and role='Cashier' and status='completed'");
                        while($emp = mysql_fetch_assoc($emp_app))
                        {
						  $count_for_cashier_approve = $count_for_cashier_approve + 1;
                        }
						
						
						$count_for_authorise = 0;
						
					    $emp_id = mysql_query("select emp_id,timesheet_id from daily_timesheet_entry,login where daily_timesheet_entry.emp_id=login.emp_no and  (role='Manager' or role='Department head') and status='approved'");
                        
						while($emp = mysql_fetch_assoc($emp_id))
                        {
						  $count_for_authorise = $count_for_authorise + 1;
                        }
						$total_approve_authorise_count = $count_for_approve + $count_for_authorise + $count_for_cashier_approve;
						
						if($total_approve_authorise_count!='0')
						{ 
						echo "(<blink><b><font color='red'>".$total_approve_authorise_count."</font></b></blink>)";
						}
					}
					///////////////////////////////////////////////////////////////////////////////
					else if($_SESSION['user_role'] == 'Department head')
					{  
					    $count_for_menu = 0;
					    $emp_id = mysql_query("select emp_id,timesheet_id from daily_timesheet_entry,login where daily_timesheet_entry.emp_id=login.emp_no and (role='Employee' or role='Receptionist') and status='completed'");
                        while($emp = mysql_fetch_assoc($emp_id))
                        {
						  $count_for_menu = $count_for_menu + 1;
                        }
					     
						 echo "(<blink><b><font color='red'>".$count_for_menu."</font></b></blink>)";
					
					}
					else
					{
					}
					
										
		}
	else if ($features[$i]=='Forms Dashboard')
		{           
		          
					
					?>
					 
					<?php
					if($_SESSION['user_role'] == 'Department head')
					{
					?>
					<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="Count Of Completed Forms"><?php echo $features[$i]; ?>
					<?php
						 $count_for_menu_approve_by_hod = 0;
						
						 $table_name_from_task = mysql_query("select task_name, table_name from tasks where type='form'");
	   
                         while($row = mysql_fetch_array($table_name_from_task))
                         {
						 $table_name=$row['table_name'];
						  
						 $table = mysql_query("select generic_status from $table_name where form_status='Complete'");
		                 while($count_form_table = mysql_fetch_array($table)) 
	                     {
						 $count_for_menu_approve_by_hod = $count_for_menu_approve_by_hod + 1;
						 }
						}
					   
						echo "(<blink><b><font color='red'>".$count_for_menu_approve_by_hod."</font></b></blink>)";
					}
					/*else if($_SESSION['user_role'] == 'Manager')
					{
						 $count_for_menu_approve_by_manager = 0;
						
						 $table_name_from_task = mysql_query("select task_name, table_name from tasks where type='form'");
	   
                         while($row = mysql_fetch_array($table_name_from_task))
                         {
						 $table_name=$row['table_name'];
						  
						 $table = mysql_query("select generic_status from $table_name where generic_status='Approved By HOD'");
		                 while($count_form_table = mysql_fetch_array($table)) 
	                     {
						 $count_for_menu_approve_by_manager = $count_for_menu_approve_by_manager + 1;
						 }
						}
						echo "(<blink><b><font color='red'>".$count_for_menu_approve_by_manager."</font></b></blink>)";
					}*/
					else if($_SESSION['user_role'] == 'General Manager')
					{  
					?>
					<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="Count Of Apporved By HOD Forms"><?php echo $features[$i]; ?>
					<?php
					    $count_for_menu_approve_by_gm = 0;
						
						 $table_name_from_task = mysql_query("select task_name, table_name from tasks where type='form'");
	   
                         while($row = mysql_fetch_array($table_name_from_task))
                         {
						 $table_name=$row['table_name'];
						  
						 $table = mysql_query("select generic_status from $table_name where generic_status='Approved By HOD'");
		                 while($count_form_table = mysql_fetch_array($table)) 
	                     {
						 $count_for_menu_approve_by_gm = $count_for_menu_approve_by_gm + 1;
						 }
						}
					     
						 echo "(<blink><b><font color='red'>".$count_for_menu_approve_by_gm."</font></b></blink>)";
					
					}
					/*elseif($_SESSION['user_role'] == 'Admin')
					{
					      $count_for_menu_approve_by_admin = 0;
						
						 $table_name_from_task = mysql_query("select task_name, table_name from tasks where type='form'");
	   
                         while($row = mysql_fetch_array($table_name_from_task))
                         {
						 $table_name=$row['table_name'];
						  
						 $table = mysql_query("select generic_status from $table_name where generic_status='Approved By GM'");
		                 while($count_form_table = mysql_fetch_array($table)) 
	                     {
						 $count_for_menu_approve_by_admin = $count_for_menu_approve_by_admin + 1;
						 }
						}
					     
						 echo "(<blink><b><font color='red'>".$count_for_menu_approve_by_admin."</font></b></blink>)";
					}*/
					/*elseif($_SESSION['user_role'] == 'Employee')
					{					
						 $count_for_emp = 0;						
						 $table_name_from_task = mysql_query("select task_name, table_name from tasks where type='form'");
	   
                         while($row = mysql_fetch_array($table_name_from_task))
                         {
						 $table_name=$row['table_name'];
						  
						 $table = mysql_query("select * from $table_name where form_status=''");
		                 while($count_form_table = mysql_fetch_array($table)) 
	                     {
						 	// $table = mysql_query("select generic_status from generic_remarks where id='$count_form_table[0]' and tablename='$table_name' and by_emp=''");
							 $count_for_emp = $count_for_emp + 1;
						 }
						}
					     
						
						 ?>
						 <a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title=""><?php echo $features[$i]; ?>
						 <?php		
						  echo "(<blink><b><font color='red'>".$count_for_emp."</font></b></blink>)";				 
					}*/
					else
					{
					?>
					<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title=""><?php echo $features[$i]; ?>
					<?php
					}
										
		}  
else if ($features[$i]=='Courier')
		{           
		            if($_SESSION['user_role'] == 'Receptionist')
					{
					
					$qry=mysql_query("select count(*) from courier_details where accepted_by=''");					
					$res_created_count=(mysql_fetch_assoc(mysql_query("select count(courier_code) from courier_details where status='Created'")));
					$res_accept_count=(mysql_fetch_assoc(mysql_query("select count(courier_code) from courier_details where status='Accepted'")));					
					$res_checked_count=(mysql_fetch_assoc(mysql_query("select count(courier_code) from courier_details where status='Checked'")));					
					$res_dispached_count=(mysql_fetch_assoc(mysql_query("select count(courier_code) from courier_details where status='Dispatched'")));					
					$res_delivered_count=(mysql_fetch_assoc(mysql_query("select count(courier_code) from courier_details where status='Delivered'")));				
					$created=$res_created_count['count(courier_code)'];
					$accept=$res_accept_count['count(courier_code)'];
					$checked=$res_checked_count['count(courier_code)'];
					$dispached=$res_dispached_count['count(courier_code)'];
					$delivered=$res_delivered_count['count(courier_code)'];
			        }
					
					?>
					<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" <?php if($_SESSION['user_role'] == 'Receptionist') { ?> title="<?php  echo "Created:".$created." Accepted:".$accept." Checked:".$checked." Dispatched:".$dispached." Delivered:".$delivered;}?>"><?php echo $features[$i]; ?>
					
					<?php
					
				    if($_SESSION['user_role'] == 'Manager')
					{
						$qry=mysql_query("select count(*) from courier_details where status='Accepted'");
						$res=(mysql_fetch_assoc($qry));
						echo $res['count(*)']>0 ? "(<blink><b><font color='red'>".$res['count(*)']."</font></b></blink>)" : "";	
					}
					/*else if($_SESSION['user_role']=='General Manager')
					{
					$qry=mysql_query("select count(*) from courier_details where status='Delivered'");
					$res=(mysql_fetch_assoc($qry));
					echo $res['count(*)']>0 ? "(<blink><b><font color='red'>".$res['count(*)']."</font></b></blink>)" : "";	
					}
					else if($_SESSION['user_role'] == 'Admin')
					{
						$qry=mysql_query("select count(*) from courier_details where status='Approved'");
						$res=(mysql_fetch_assoc($qry));
						echo $res['count(*)']>0 ? "(<blink><b><font color='red'>".$res['count(*)']."</font></b></blink>)" : "";	
					}
					else if($_SESSION['user_role'] == 'Receptionist')
					{
					$qry=mysql_query("select count(*) from courier_details where status='Created' or status='Checked' or status='Dispatched' or status='Authorized'");
					$res=(mysql_fetch_assoc($qry));
					echo $res['count(*)']>0 ? "(<blink><b><font color='red'>".$res['count(*)']."</font></b></blink>)" : "";	
					}*/
					else
					{
					
					}
					
									
		}
/////////////////////////////////////////////////////////////////////////////////////////////
	
		else if ($features[$i]=='Memo')
		{
					//$res_created_by_me_count=(mysql_fetch_assoc(mysql_query("select count(*) from memo_details where created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')")));
					//$res_issued_to_me_count=(mysql_fetch_assoc(mysql_query("select count(*) from memo_details where issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')")));
					$res_created_by_me_count=(mysql_fetch_assoc(mysql_query("select count(memo_code) from memo_details where created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')")));
					$res_issued_to_me_count=(mysql_fetch_assoc(mysql_query("select count(memo_code) from memo_details where issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')")));
					$issued_to_me=$res_issued_to_me_count['count(memo_code)'];
					$created_by_me=$res_created_by_me_count['count(memo_code)'];
			
					?>
					<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php  echo "Issued:".$issued_to_me." Created:".$created_by_me; ?>"><?php echo $features[$i]; ?>
					<?php
					/*if($_SESSION['user_role'] == 'Manager')
					{
						//$qry=mysql_query("select count(*) from memo_details where status='Completed' or (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')) or (issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')) or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00')");
						$qry=mysql_query("select count(*) from memo_details where (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')) or (issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')) or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00')");
					}
					else if($_SESSION['user_role'] == 'Admin')
					{
						//$qry=mysql_query("select count(*) from memo_details where status='Approved' or (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')) or (issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')) or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00')");
						$qry=mysql_query("select count(*) from memo_details where (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')) or (issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')) or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00')");
					}
					else*/
					//{
						//$qry=mysql_query("select count(*) from memo_details where (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')) or (issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')) or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00')");
					//}
					//$res=(mysql_fetch_assoc($qry));
					$total_count_memo = $issued_to_me + $created_by_me;
					echo $total_count_memo>0 ? "(<blink><b><font color='red'>".$total_count_memo."</font></b></blink>)" : "";					
		}
		else if ($features[$i]=='Task')
		{
				/*if($_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' ||  $_SESSION['user_role'] == 'Cashier')
				{    
				    
				    $qry=mysql_query("select count(*) from task_master where generic_status='Approved By HOD'");
					$res=(mysql_fetch_assoc($qry));
					$approve_for_manager=$res['count(*)'];
					
					$qry=mysql_query("select count(*) from task_master where generic_status='Approved By Manager'");
					$res=(mysql_fetch_assoc($qry));
					$approve_for_gm=$res['count(*)'];
					
					$qry=mysql_query("select count(*) from task_master where generic_status='Approved By GM'");
					$res=(mysql_fetch_assoc($qry));
					$authorize_for_admin=$res['count(*)'];
					?>
					
                    <!--<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php if($_SESSION['user_role'] == 'Manager'){ echo "Approve:".$approve_for_manager;} elseif($_SESSION['user_role'] == 'General Manager'){  echo "Approve:".$approve_for_gm;} else { echo "Authorize:".$authorize_for_admin;}?>"> -->
					<?php echo $features[$i]; ?>
					
                    <?php
					$qry=mysql_query("select count(*) from task_master where task_status='Created'");
					$res=(mysql_fetch_assoc($qry));
					echo $res['count(*)']>0 ? "(<blink><b><font color='red'>".$res['count(*)']."</font></b></blink>)" : "";
				}*/
				if($_SESSION['user_role'] == 'General Manager')
				{					
					$res_created_by_me_count=(mysql_fetch_assoc(mysql_query("select count(task_id) from task_master where created_by='$_SESSION[emp_number]' and task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted'")));
					$res_issued_to_me_count=(mysql_fetch_assoc(mysql_query("select count(task_id) from task_master where assigned_to='$_SESSION[emp_number]' and task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted'")));
					
					$res_apporve_by_hod=(mysql_fetch_assoc(mysql_query("select count(task_id) from task_master where generic_status='Approved By HOD'")));
					$issued_to_me=$res_issued_to_me_count['count(task_id)'];
					$created_by_me=$res_created_by_me_count['count(task_id)'];
					$apporve_by_hod=$res_apporve_by_hod['count(task_id)'];			
					
					?>
					<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php  echo "Assigned: ".$issued_to_me." Created:".$created_by_me." Apporved By HOD: ".$apporve_by_hod; ?>">
					<?php echo $features[$i]; ?>
					<?php
						//$qry=mysql_query("select count(task_id) from task_master where (created_by='$_SESSION[emp_number]' or assigned_to='$_SESSION[emp_number]') and (task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted')");
					//$res=(mysql_fetch_assoc($qry));
					$created_or_assigned  = $issued_to_me + $created_by_me;
					echo $created_or_assigned>0 ? "(<blink><b><font color='red'>".$created_or_assigned."</font></b></blink>)" : "";
				
				
				}
				elseif($_SESSION['user_role'] == 'Department head')
				{
					
					$res_created_by_me_count=(mysql_fetch_assoc(mysql_query("select count(task_id) from task_master where created_by='$_SESSION[emp_number]' and task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted'")));
					$res_issued_to_me_count=(mysql_fetch_assoc(mysql_query("select count(task_id) from task_master where assigned_to='$_SESSION[emp_number]' and task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted'")));
					
					$res_completed=(mysql_fetch_assoc(mysql_query("select count(task_id) from task_master where task_status='Completed'")));
					$issued_to_me=$res_issued_to_me_count['count(task_id)'];
					$created_by_me=$res_created_by_me_count['count(task_id)'];
					$completed_tasks=$res_completed['count(task_id)'];			
					
					?>
					<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php  echo "Assigned: ".$issued_to_me." Created:".$created_by_me." Completed: ".$completed_tasks; ?>">
					<?php echo $features[$i]; ?>
					<?php
						//$qry=mysql_query("select count(task_id) from task_master where (created_by='$_SESSION[emp_number]' or assigned_to='$_SESSION[emp_number]') and (task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted')");
					//$res=(mysql_fetch_assoc($qry));
					$created_or_assigned  = $issued_to_me + $created_by_me;
					echo $created_or_assigned>0 ? "(<blink><b><font color='red'>".$created_or_assigned."</font></b></blink>)" : "";
				}
				else
				{
					$res_created_by_me_count=(mysql_fetch_assoc(mysql_query("select count(task_id) from task_master where created_by='$_SESSION[emp_number]' and task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted'")));
					$res_issued_to_me_count=(mysql_fetch_assoc(mysql_query("select count(task_id) from task_master where assigned_to='$_SESSION[emp_number]' and task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted'")));
					$issued_to_me=$res_issued_to_me_count['count(task_id)'];
					$created_by_me=$res_created_by_me_count['count(task_id)'];
					
					//$qry=mysql_query("select count(*) from task_master where generic_status=''");
					//$res=(mysql_fetch_assoc($qry));
					//$approve_for_hod=$res['count(*)'];
					
					?>
					<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php  echo "Assigned: ".$issued_to_me." Created:".$created_by_me; ?>">
					<?php echo $features[$i]; ?>
					<?php

						//$qry=mysql_query("select count(task_id) from task_master where (created_by='$_SESSION[emp_number]' or assigned_to='$_SESSION[emp_number]') and (task_status!='Completed' and task_status!='Cancelled' and task_status!='Deleted')");
					//$res=(mysql_fetch_assoc($qry));
					$created_or_assigned = $issued_to_me + $created_by_me;
					echo $created_or_assigned>0 ? "(<blink><b><font color='red'>".$created_or_assigned."</font></b></blink>)" : "";
				}
					
		}
		else if ($features[$i]=='Schedular')
		{
				if($_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'Department head' || $_SESSION['user_role'] == 'General Manager')
				{
						$count_assign=mysql_fetch_assoc(mysql_query("select count(task_id) from temp_task_master_for_schedular"));
				}
				else
				{		$count_assign['count(task_id)']=0;		}
				?>
				<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>"><?php echo $features[$i]; ?>
				<?php
				echo $count_assign['count(task_id)']>0 ? "(<blink><b><font color='red'>".$count_assign['count(task_id)']."</font></b></blink>)" : "";
		}
		else if ($features[$i]=='Notice')
		{
				$count_notice = 0;
				$qry = mysql_query("select notice_id from notice_master where (curdate() between start_date and end_date) and view_status='Enabled'");
				while ($res = mysql_fetch_assoc($qry))
				{
						$qry1 = mysql_query("select notice_id from seen_notice where notice_id='$res[notice_id]' and emp_no = '$_SESSION[emp_number]'");
						if(mysql_num_rows($qry1)==0)
						{	$count_notice++;	}
						else
						{}

				}
				?>
				<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>"><?php echo $features[$i]; ?>
				<?php
				echo $count_notice>0 ? "(<blink><b><font color='red'>".$count_notice."</font></b></blink>)" : "";
		}
		else if ($features[$i]=='Daily Working Register')
		{
				if($_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin' ||  $_SESSION['user_role'] == 'General Manager')
				{
					?>
                    <a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="Count of Created/Updated forms,Today Commitment Date Count">
					<?php echo $features[$i]; ?>
                    <?php
					$qry=mysql_query("select count(drr_no) from daily_recovery_register where status='Created' or status='Updated'");
					$current_date = date('Y-m-d');
					$qry_commentment_date=mysql_query("select count(drr_no) from commitment_of_daily_recovery_register_details where commetment_date='$current_date'");
					$res=(mysql_fetch_assoc($qry));
					$res_commentment_date=(mysql_fetch_assoc($qry_commentment_date));
					echo $res['count(drr_no)']>0 ? "(<blink><b><font color='red'>".$res['count(drr_no)'].",".$res_commentment_date['count(drr_no)']."</font></b></blink>)" : "";
				}
				else
				{
					//$res_created_by_me_count=(mysql_fetch_assoc(mysql_query("select count(*) from daily_recovery_register where created_by='$_SESSION[emp_number]' and status!='Completed'")));
					/*$res_assigned_to_me_count=(mysql_fetch_assoc(mysql_query("select count(*) from daily_recovery_register where assigned_to='$_SESSION[emp_number]' and status!='Completed'")));
					$assigned_to_me=$res_assigned_to_me_count['count(*)'];*/
					
					$assigned_to_me_total_form = 0 ;
					$sql_assigned_to_me_total_form = mysql_query("select drr_no from daily_recovery_register where assigned_to='$_SESSION[emp_number]' and status!='Complete'");
					for($j=0;$res_total = mysql_fetch_assoc($sql_assigned_to_me_total_form);$j++)
					{
						$assigned_to_me_total_form_id[$j] = $res_total['drr_no'] ;
						$assigned_to_me_total_form++;
					//	echo "<br>assigned_to_me".$assigned_to_me_total_form_id[$j];
					}
					//$created_by_me=$res_created_by_me_count['count(*)'];
					$current_date = date('Y-m-d');
					$total_res_commentment_date = 0;
					for($j=0;$j<$assigned_to_me_total_form;$j++)
					{
					$qry_commentment_date=mysql_query("select count(*) from commitment_of_daily_recovery_register_details where commetment_date='$current_date' and drr_no='$assigned_to_me_total_form_id[$j]'");
					$res_commentment_date=(mysql_fetch_assoc($qry_commentment_date));
					$total_res_commentment_date = $total_res_commentment_date + $res_commentment_date['count(*)'];
					}
					
					?>
					<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php  echo "Assigned:".$assigned_to_me_total_form.",Today Commitment Date Count: ".$total_res_commentment_date; ?>">
					<?php echo $features[$i]; ?>
					<?php				
					echo $assigned_to_me_total_form>0 ? "(<blink><b><font color='red'>".$assigned_to_me_total_form.",".$total_res_commentment_date."</font></b></blink>)" : "";
				}
					
		}
		else if ($features[$i]=='Petty Cash')
		{
				if($_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'Employee' || $_SESSION['user_role'] == 'General Manager' || $_SESSION['user_role'] == 'Department head')
				{
					$sq_total_form=mysql_query("select count(pccdrr_no) from petty_cash_cum_daily_recovery_register");
					$res_total_form=(mysql_fetch_assoc($sq_total_form));
					$total_form = $res_total_form['count(pccdrr_no)'];
					?>  
					 <a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php echo "Total Form: ".$total_form; ?>">
					<?php echo $features[$i]; ?>					
					<!--<a href="<?php //echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php  //echo "Total".$total_form; ?>"><?php //echo $features[$i]; ?>  -->                 
                    <?php
					//$qry=mysql_query("select count(*) from petty_cash_cum_daily_recovery_register where status='Approved By Manager'");
					//$res=(mysql_fetch_assoc($qry));
					echo $total_form>0 ? "(<blink><b><font color='red'>".$total_form."</font></b></blink>)" : "";				
			
					?>
					
					<?php
				}
				elseif($_SESSION['user_role'] == 'Manager')
				{    
				    $sq_total_form=mysql_query("select count(pccdrr_no) from petty_cash_cum_daily_recovery_register");
					$res_total_form=(mysql_fetch_assoc($sq_total_form));
					$total_form = $res_total_form['count(pccdrr_no)'];
					$qry=mysql_query("select count(pccdrr_no) from petty_cash_cum_daily_recovery_register where status='Checked By Cashier'");
					$res=(mysql_fetch_assoc($qry));
					$checked = $res['count(pccdrr_no)'];
					?>
                    <a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php echo "Total Form: ".$total_form." Checked:".$checked; ?>">
					<?php echo $features[$i]; ?>
                    <?php
					
					echo $total_form>0 ? "(<blink><b><font color='red'>".$total_form."</font></b></blink>)" : "";
				}
				elseif($_SESSION['user_role'] == 'Cashier')
				{
					$sq_total_form=mysql_query("select count(pccdrr_no) from petty_cash_cum_daily_recovery_register");
					$res_total_form=(mysql_fetch_assoc($sq_total_form));
					$total_form = $res_total_form['count(pccdrr_no)'];
					$qry=mysql_query("select count(pccdrr_no) from petty_cash_cum_daily_recovery_register where status='Completed'");
					$res=(mysql_fetch_assoc($qry));
					$completed_form = $res['count(pccdrr_no)'];
					?>  
					 <a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php echo "Total Form: ".$total_form." Completed: ".$completed_form; ?>">
					<?php echo $features[$i]; ?>
                    <?php
					
					echo $total_form>0 ? "(<blink><b><font color='red'>".$total_form."</font></b></blink>)" : "";
				}
				/*elseif($_SESSION['user_role'] == 'Employee' || $_SESSION['user_role'] == 'General Manager' || $_SESSION['user_role'] == 'Department head')
				{
					//$sq_total_form=mysql_query("select count(*) from petty_cash_cum_daily_recovery_register where created_by='$_SESSION[emp_number]'");
					//$res_total_form=(mysql_fetch_assoc($sq_total_form));					
					$qry=mysql_query("select count(pccdrr_no) from petty_cash_cum_daily_recovery_register where created_by='$_SESSION[emp_number]'");
					$res=(mysql_fetch_assoc($qry));
					$total_form = $res['count(pccdrr_no)'];
					?>  
					<!-- <a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php echo "Total Form: ".$total_form; ?>"> -->
					<?php echo $features[$i]; ?>
                    <?php
					
					echo $total_form>0 ? "(<blink><b><font color='red'>".$total_form."</font></b></blink>)" : "";
				}*/
				/*elseif($_SESSION['user_role'] == 'General Manager')
				{
					$sq_total_form=mysql_query("select count(*) from petty_cash_cum_daily_recovery_register");
					$res_total_form=(mysql_fetch_assoc($sq_total_form));
					$total_form = $res_total_form['count(*)'];
					?>  
					 <!--<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php echo "Total Form: ".$total_form; ?>"> -->
					<?php echo $features[$i]; ?>
                    <?php
					$qry=mysql_query("select count(*) from petty_cash_cum_daily_recovery_register");
					echo $res['count(*)']>0 ? "(<blink><b><font color='red'>".$res['count(*)']."</font></b></blink>)" : "";
				}		
				elseif($_SESSION['user_role'] == 'Department head')
				{
					$sq_total_form=mysql_query("select count(*) from petty_cash_cum_daily_recovery_register");
					$res_total_form=(mysql_fetch_assoc($sq_total_form));
					$total_form = $res_total_form['count(*)'];
					?>  
					 <!--<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>" title="<?php echo "Total Form: ".$total_form; ?>"> -->
					 
					<?php echo $features[$i]; ?>
                    <?php
					$qry=mysql_query("select count(*) from petty_cash_cum_daily_recovery_register");
					echo $res['count(*)']>0 ? "(<blink><b><font color='red'>".$res['count(*)']."</font></b></blink>)" : "";
				}	*/	
					
		}		
		else
		{ ?>
		<a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>"><?php echo $features[$i]; ?>
		<?php
		}
	?></a>

	<ul>
	  <?php
	  
for($s=0;$s<$parent_len;$s++)
{
	if($parent[$i] == $parent[$s])
	{
		if($priority[$i] != $priority[$s])
		{
			$count = $count + 1;
		}
	}
}
for($k=0;$k<$count;$k++)
{	
	//$loc[$i] = str_replace(">", "\\", $loc[$i]);	
	$i = $i + 1;
	?>
	<li><a href="<?php echo '../../view/'.$loc[$i].$links[$i]; ?>"><?php echo $features[$i]; ?></a></li>
	<?php
	//$i = $i + 1;
}
		$i = $i - $count;
		$count = 0;

		?>	
	</ul>
	</li>
<?php
$buf = $parent[$i];
}
}
?>
</ul>
<?php
}
//////

}


//$link = new roles_xml();
//$link->displaylinks();



?>
</body>
</html>


