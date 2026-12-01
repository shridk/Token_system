<?php

$todays_date = date('dMY');
//$log_file_for_error = 'E:\wamp\www\latest copy\log\error_log_file_'.$todays_date.'.log';
//$log_file_for_split = 'E:\wamp\www\latest copy\log\split_db_log_file_'.$todays_date.'.log';

mysql_connect("localhost", "root", "");

if(!isset($_SESSION))
 session_start();
 
$to_db = $_SESSION['to_database'];
$from_db = $_SESSION['from_database'];

//////////////////////////////////////////////////////////////////////Scripts to move pending data //////////////
mysql_select_db($from_db) or die("Error in selecting database");

/////// Tasks Pending data Split
$sq_task_master = mysql_query("select * from task_master where generic_status!='Approved By GM' and task_status!='Deleted' and task_status!='Cancelled' and generic_status!='Authorized By Admin'");
while($r_task_master = mysql_fetch_assoc($sq_task_master))
{
     ////////// insert in task master
	 echo $r_task_master['task_id'].'<br />';
	 ////file_put_contents($log_file_for_split, "Task selected: ".$r_task_master['task_id']."\r\n", FILE_APPEND | LOCK_EX);
	 echo "Total Tasks to forward=".mysql_num_rows($sq_task_master);
	
	 
     mysql_select_db($to_db);
	 $sq_task_master1 = mysql_query("select task_id from task_master");
	 $task_id = mysql_num_rows($sq_task_master1) + 1;
	 $task_id = "TASK-".$task_id;

	 mysql_select_db($from_db);
	 /////////// Insert in task details
	 $sq_task_details = mysql_query("select * from task_details where task_id='$r_task_master[task_id]'");
	 while($r_task_details = mysql_fetch_assoc($sq_task_details))
	 {
	     mysql_select_db($to_db);
		 mysql_query("insert into task_details values('$task_id',	'$r_task_details[process_id]',	'$r_task_details[sr_no]',	'$r_task_details[process_status]',	'$r_task_details[updated_by]',	'$r_task_details[updated_date]',	'$r_task_details[remark]')");
		 
	 }
	 
	 
	 mysql_select_db($from_db);
	 /////////// Insert in task details
	 $sq_generic_approvals = mysql_query("select * from generic_approvals where id='$r_task_master[task_id]'");
	 while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals))
	 {
	     mysql_select_db($to_db);
		 mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$task_id',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		 
	 }
	 
/////////////////////////task_master entery If form
   mysql_select_db($from_db);
   if($r_task_master['input_type'] == "Form")
   {
       echo $r_task_master['input_type_id'].'<br />';
	   //file_put_contents($log_file_for_split, "Form selected: ".$r_task_master['input_type_id']."\r\n", FILE_APPEND | LOCK_EX);
	   
      $sq_search_form = mysql_query("select task_id, task_name, table_name, template_id from tasks where task_id='$r_task_master[task_id_from_tasks]'");
	  while($r_search_form = mysql_fetch_assoc($sq_search_form))
	  {
	    ///////For Luxury Tax Registration
	     if($r_search_form['task_name'] == 'LUXURY TAX REGISTRATION')
		 {
		   $ltr_new_id = '';
		   mysql_select_db($from_db);
		   $sq_luxury_reg1 = mysql_query("select ltr_no from luxury_tax_registration where ltr_no='$r_task_master[input_type_id]'");
		   while($r_luxury_reg1 = mysql_fetch_assoc($sq_luxury_reg1))
		   {		   
		   		mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_luxury_reg1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_luxury_reg1 = mysql_query("select ltr_no from luxury_tax_registration");
				$ltr_new_id = mysql_num_rows($sq_luxury_reg1) + 1;
				$ltr_new_id = 'LTR'.$ltr_new_id;
				
		        mysql_query("insert into luxury_tax_registration values('$ltr_new_id',	'$r_luxury_reg1[date]',	'$token_no',	'$r_luxury_reg1[name_of_the_firm]',	'$r_luxury_reg1[rd_constitution]',	'$r_luxury_reg1[name_of_authorized_signatory]',	'$r_luxury_reg1[address_of_business_place1]',	'$r_luxury_reg1[address_of_business_place2]',	'$r_luxury_reg1[address_of_business_place3]',	'$r_luxury_reg1[address_of_business_place4]',	'$r_luxury_reg1[city]',	'$r_luxury_reg1[state]',	'$r_luxury_reg1[pin_code]',	'$r_luxury_reg1[electricity_bill_owned_b]',	'$r_luxury_reg1[muncipal_tax_reciept_owned_b]',	'$r_luxury_reg1[passport_owned_b]',	'$r_luxury_reg1[driving_license_owned_b]',	'$r_luxury_reg1[election_card_owned_b]',	'$r_luxury_reg1[other_owned_b]',	'$r_luxury_reg1[txt_other_owned_b]',	'$r_luxury_reg1[electricity_bill_rented_b]',	'$r_luxury_reg1[muncipal_tax_reciept_rented_b]',	'$r_luxury_reg1[certificate_rented_b]',	'$r_luxury_reg1[other_rented_b]',	'$r_luxury_reg1[txt_other_rented_b]',	'$r_luxury_reg1[electricity_bill_owned_a]',	'$r_luxury_reg1[muncipal_tax_reciept_owned_a]',	'$r_luxury_reg1[passport_owned_a]',	'$r_luxury_reg1[driving_license_owned_a]',	'$r_luxury_reg1[election_card_owned_a]',	'$r_luxury_reg1[other_owned_a]',	'$r_luxury_reg1[txt_other_owned_a]',	'$r_luxury_reg1[electricity_bill_rented_a]',	'$r_luxury_reg1[muncipal_tax_reciept_rented_a]',	'$r_luxury_reg1[certificate_rented_a]',	'$r_luxury_reg1[other_rented_a]',	'$r_luxury_reg1[txt_other_rented_a]',	'$r_luxury_reg1[date_of_commencement]',	'$r_luxury_reg1[estimated_charges]',	'$r_luxury_reg1[rd_shop_act_license]',	'$r_luxury_reg1[rd_grampanchayat_noc]',	'$r_luxury_reg1[rd_pan_proprietor]',	'$r_luxury_reg1[rd_pan_premises]',	'$r_luxury_reg1[nature_busi_lodge]',	'$r_luxury_reg1[nature_busi_num_room]',	'$r_luxury_reg1[nature_busi_rent_per_day]',	'$r_luxury_reg1[name_of_bank]',	'$r_luxury_reg1[branch]',	'$r_luxury_reg1[account_number]',	'$r_luxury_reg1[micr_code]',	'$r_luxury_reg1[rd_photo_signatory]',	'$r_luxury_reg1[rd_partnership_deed]',	'$r_luxury_reg1[rd_memorandum_and_articles_of_association]',	'$r_luxury_reg1[prof_tax_num]',	'$r_luxury_reg1[prepared_by]',	'$r_luxury_reg1[work_done_by]',	'$r_luxury_reg1[cust_code]',	'$r_luxury_reg1[year]',	'$r_luxury_reg1[pan_number]',	'$r_luxury_reg1[generic_status]',	'$r_luxury_reg1[form_status]')");
				
				mysql_query("insert into forms_token values('luxury_tax_registration',	'ltr_no',	'$ltr_new_id',	'$token_no','')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$ltr_new_id', 'LUXURY TAX REGISTRATION', '$r_luxury_reg1[year]', '$r_luxury_reg1[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_luxury_reg1[token_no]'");
		   $sq_delete = mysql_query("delete from luxury_tax_registration where ltr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$ltr_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$ltr_new_id',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$ltr_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		   //// if form already exists i.e. if second task created from same form
		   if($ltr_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		    
		 }// End Luxury tax registration
		   ////////////////////End Luxury tax registration
		   /////Service Tax Registration
		 if($r_search_form['task_name'] == 'SERVICE TAX REGISTRATION')
		 {
		  $str_new_id='';
		  mysql_select_db($from_db);
		   $sq_str_reg = mysql_query("select * from service_tax_registration where str_no='$r_task_master[input_type_id]'");
		   while($r_str_reg = mysql_fetch_assoc($sq_str_reg))
		   {
		   		mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_str_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_str_reg1 = mysql_query("select str_no from service_tax_registration");
				$str_new_id = mysql_num_rows($sq_str_reg1) + 1;
				$str_new_id = 'STR'.$str_new_id;
				
				
		        mysql_query("insert into service_tax_registration values('$str_new_id',	'$r_str_reg[date]',	'$r_str_reg[nwr_no]',	'$r_str_reg[vn_no]',	'$token_no',	'$r_str_reg[name_of_firm]',	'$r_str_reg[penalty_rs]',	'$r_str_reg[constitution]',	'$r_str_reg[name_of_authorised_signatory]',	'$r_str_reg[address_of_business_place]',	'$r_str_reg[business_proof_if_owned_electricity_bill]',	'$r_str_reg[business_proof_if_owned_muncipal_tax_receipt]',	'$r_str_reg[business_proof_if_owned_passport]',	'$r_str_reg[business_proof_if_owned_drive_licence]',	'$r_str_reg[business_proof_if_rented_electricity_bill]',	'$r_str_reg[business_proof_if_rented_muncipal_tax_receipt]',	'$r_str_reg[business_proof_if_rented_rent_agreement]',	'$r_str_reg[business_proof_if_rented_no_objection_certificate]',	'$r_str_reg[business_proof_if_rented_other]',	'$r_str_reg[business_proof_if_rented_other_desc]',	'$r_str_reg[address_proof_if_owned_electricity_bill]',	'$r_str_reg[address_proof_if_owned_muncipal_tax_receipt]',	'$r_str_reg[address_proof_if_owned_passport]',	'$r_str_reg[address_proof_if_owned_drive_licence]',	'$r_str_reg[address_proof_if_owned_election_card]',	'$r_str_reg[address_rented_if_owned_electricity_bill]',	'$r_str_reg[address_rented_if_owned_muncipal_tax_receipt]',	 '$r_str_reg[address_rented_if_owned_rent_agreement]',	'$r_str_reg[address_rented_if_owned_no_objection_certificate]',	'$r_str_reg[address_rented_if_owned_other]',	'$r_str_reg[address_rented_if_owned_other_desc]',	'$r_str_reg[date_of_commencement_of_business]',	'$r_str_reg[estimated_charges]',	'$r_str_reg[amount_received]',	'$r_str_reg[amount]',	'$r_str_reg[amount_by]',	'$r_str_reg[bank]',	'$r_str_reg[bank_branch]',	'$r_str_reg[cheque_no]',	'$r_str_reg[cheque_date]',	'$r_str_reg[shop_act_licence]',	'$r_str_reg[grampanchayat_no_objection_certificate]',	'$r_str_reg[pan_of_proprietor]',	'$r_str_reg[partnership]',	'$r_str_reg[pvt_ltd_company]',	'$r_str_reg[director]',	'$r_str_reg[nature_of_service]',	'$r_str_reg[branch_of_business]',	'$r_str_reg[name_of_bank]',	'$r_str_reg[branch_of_bank]',	'$r_str_reg[account_no]',	'$r_str_reg[micr_code]',	'$r_str_reg[partnership_deed]',	'$r_str_reg[memorandum_of_association]',	'$r_str_reg[profession_tax_no]',	'$r_str_reg[prepared_by]',	'$r_str_reg[work_done_by]',	'$r_str_reg[approved_by_client]',	'$r_str_reg[sanctioned_by]',	'$r_str_reg[cust_code]',	'$r_str_reg[year]', '$r_str_reg[generic_status]',	'$r_str_reg[form_status]',	'$r_str_reg[pan_no]')");
				
				mysql_query("insert into forms_token values('service_tax_registration',	'str_no',	'$str_new_id',	'$token_no','')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$str_new_id', 'SERVICE TAX REGISTRATION', '$r_str_reg[year]', '$r_str_reg[cust_code]', 'form')");
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_str_reg[token_no]'");
		   $sq_delete = mysql_query("delete from service_tax_registration where str_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$str_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$str_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$str_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
				
		   }
		   //// if form already exists i.e. if second task created from same form
		   if($str_new_id == '')
		   {		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End Service tax registration
		  ////////End service tax registration
		  
		  /////Service Tax Cancelletion
		 if($r_search_form['task_name'] == 'SERVICE TAX CANCELLATION')
		 {
		 $stc_new_id='';
		 mysql_select_db($from_db);
		   $sq_stc_reg = mysql_query("select * from service_tax_cancellation where stc_no='$r_task_master[input_type_id]'");
		   while($r_stc_reg = mysql_fetch_assoc($sq_stc_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_stc_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_stc_reg1 = mysql_query("select stc_no from service_tax_cancellation");
				$stc_new_id = mysql_num_rows($sq_stc_reg1) + 1;
				$stc_new_id = 'STC'.$stc_new_id;
				
				
		        mysql_query("insert into service_tax_cancellation values('$stc_new_id','$r_stc_reg[date]','$token_no','$r_stc_reg[name_of_the_firm]','$r_stc_reg[penalty_rs]','$r_stc_reg[constitution]','$r_stc_reg[name_of_authorised_signatory]', '$r_stc_reg[address_of_business_place]', '$r_stc_reg[address_of_business_place2]', '$r_stc_reg[address_of_business_place3]','$r_stc_reg[address_of_business_place4]', '$r_stc_reg[city]','$r_stc_reg[state]','$r_stc_reg[pin_code]','$r_stc_reg[reason_for_cancellation]', '$r_stc_reg[any_other_reason_details]','$r_stc_reg[original_certificate_of_registration]','$r_stc_reg[estimated_charges]','$r_stc_reg[proof_of_reason_for_cancellation]','$r_stc_reg[prepared_by]','$r_stc_reg[work_done_by]',	'$r_stc_reg[approved_by]','$r_stc_reg[pan_number]','$r_stc_reg[cust_code]','$r_stc_reg[year]','$r_stc_reg[generic_status]','$r_stc_reg[form_status]')");
				
				mysql_query("insert into forms_token values('service_tax_cancellation',	'stc_no',	'$stc_new_id',	'$token_no','')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$stc_new_id', 'SERVICE TAX CANCELLATION', '$r_stc_reg[year]', '$r_stc_reg[cust_code]', 'form')");

				   ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_stc_reg[token_no]'");
		   $sq_delete = mysql_query("delete from service_tax_cancellation where stc_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		        mysql_select_db($to_db);
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$stc_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$stc_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$stc_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    //// if form already exists i.e. if second task created from same form
		   if($stc_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		 
		 }// End Service tax cancellation
		  ////////End service tax cancellation 
		  
		   /////Service Tax Return
		 if($r_search_form['task_name'] == 'SERVICE TAX RETURNS')
		 {
		 $str_new_id='';
		 mysql_select_db($from_db);
		   $sq_str_reg = mysql_query("select * from service_tax_return where str_no='$r_task_master[input_type_id]'");
		   while($r_str_reg = mysql_fetch_assoc($sq_str_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_str_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_str_reg1 = mysql_query("select str_no from service_tax_return");
				$str_new_id = mysql_num_rows($sq_str_reg1) + 1;
				$str_new_id = 'STR'.$str_new_id;
				
				
		        mysql_query("insert into service_tax_return values('$str_new_id','$r_str_reg[date]','$token_no','$r_str_reg[name_of_the_firm]','$r_str_reg[rd_constitution]','$r_str_reg[name_of_authorized_signatory]','$r_str_reg[address_of_business_place1]','$r_str_reg[address_of_business_place2]','$r_str_reg[address_of_business_place3]','$r_str_reg[address_of_business_place4]','$r_str_reg[city]','$r_str_reg[pin_code]','$r_str_reg[state]','$r_str_reg[return_type]','$r_str_reg[nature_of_service]','$r_str_reg[service_tax_number]','$r_str_reg[period_service_tax_return]','$r_str_reg[period_service_tax_return_to]','$r_str_reg[period_quarter_q3_q1]','$r_str_reg[billing_done]','$r_str_reg[billing_done_remark]','$r_str_reg[bill_no]','$r_str_reg[amount]','$r_str_reg[amount_received]',	'$r_str_reg[amount_received_remark]','$r_str_reg[service_tax_paid]','r_str_reg[service_tax_paid_remark]','$r_str_reg[set_off]', '$r_str_reg[set_off_remark]','$r_str_reg[rd_advance_service_tax_paid]','$r_str_reg[advance_service_tax_paid_yes]','$r_str_reg[rd_previous_set_off_balance]','$r_str_reg[previous_set_off_balance_yes]','$r_str_reg[any_other_information]','$r_str_reg[prepared_by]','$r_str_reg[work_done_by]','$r_str_reg[cust_code]','$r_str_reg[year]','$r_str_reg[upload_file]','$r_str_reg[pan_number]','$r_str_reg[generic_status]','$r_str_reg[form_status]')");
				
				mysql_query("insert into forms_token values('service_tax_return',	'str_no',	'$str_new_id',	'$token_no','')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$str_new_id', 'SERVICE TAX RETURNS', '$r_str_reg[year]', '$r_str_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_str_reg[token_no]'");
		   $sq_delete = mysql_query("delete from service_tax_return where str_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$str_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$str_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$str_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		   //// if form already exists i.e. if second task created from same form
		   if($str_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		    
		 }// End Service tax return
		  ////////End service tax return
		  
		  /////Profession Tax Registration
		 if($r_search_form['task_name'] == 'PROFESSION TAX REGISTRATION')
		 {
		 $ptr_new_id='';
		 mysql_select_db($from_db);
		   $sq_ptr_reg = mysql_query("select * from profession_tax_registration where ptr_no='$r_task_master[input_type_id]'");
		   while($r_ptr_reg = mysql_fetch_assoc($sq_ptr_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_ptr_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_ptr_reg1 = mysql_query("select ptr_no from profession_tax_registration");
				$ptr_new_id = mysql_num_rows($sq_ptr_reg1) + 1;
				$ptr_new_id = 'PTR'.$ptr_new_id;
				
				
		        mysql_query("insert into profession_tax_registration values('$ptr_new_id', '$r_ptr_reg[date]', '$token_no', '$r_ptr_reg[name_of_the_firm]', '$r_ptr_reg[late_fee]', '$r_ptr_reg[constitution]', '$r_ptr_reg[name_of_authorized_signatory]', '$r_ptr_reg[address_of_business_place1]', '$r_ptr_reg[address_of_business_place2]', '$r_ptr_reg[address_of_business_place3]', '$r_ptr_reg[address_of_business_place4]', '$r_ptr_reg[city]','$r_ptr_reg[state]', '$r_ptr_reg[pincode]', '$r_ptr_reg[pan_no]', '$r_ptr_reg[pan_card_no]', '$r_ptr_reg[nature_of_business]', '$r_ptr_reg[no_of_employee]', '$r_ptr_reg[company_then]', '$r_ptr_reg[electricity_bill_owned_b]', '$r_ptr_reg[muncipal_tax_reciept_owned_b]', '$r_ptr_reg[passport_owned_b]', '$r_ptr_reg[driving_license_owned_b]', '$r_ptr_reg[election_card_owned_b]', '$r_ptr_reg[other_owned_b]', '$r_ptr_reg[txt_other_owned_b]', '$r_ptr_reg[electricity_bill_rented_b]', '$r_ptr_reg[muncipal_tax_reciept_rented_b]', '$r_ptr_reg[certificate_rented_b]','$r_ptr_reg[other_rented_b]', '$r_ptr_reg[txt_other_rented_b]', '$r_ptr_reg[electricity_bill_owned_r]', '$r_ptr_reg[muncipal_tax_reciept_owned_r]', '$r_ptr_reg[passport_owned_r]', '$r_ptr_reg[driving_license_owned_r]', '$r_ptr_reg[election_card_owned_r]', '$r_ptr_reg[other_owned_r]', '$r_ptr_reg[txt_other_owned_r]', '$r_ptr_reg[electricity_bill_rented_r]', '$r_ptr_reg[muncipal_tax_reciept_rented_r]', '$r_ptr_reg[certificate_rented_r]', '$r_ptr_reg[other_rented_r]', '$r_ptr_reg[txt_other_rented_r]', '$r_ptr_reg[date_of_commencement]', '$r_ptr_reg[estimated_charges]', '$r_ptr_reg[shop_act_license]', '$r_ptr_reg[grampanchayat_noc]', '$r_ptr_reg[pan]', '$r_ptr_reg[place_of_business]', '$r_ptr_reg[place_of_business_branch_addrs]', '$r_ptr_reg[name_of_bank]', '$r_ptr_reg[branch]', '$r_ptr_reg[account_number]', '$r_ptr_reg[micr_code]', '$r_ptr_reg[type_of_registration]', '$r_ptr_reg[partnership_deed]', '$r_ptr_reg[memorandum_and_articles_of_association]', '$r_ptr_reg[prepared_by]', '$r_ptr_reg[work_done_by]', '$r_ptr_reg[cust_code]', '$r_ptr_reg[year]', '$r_ptr_reg[upload_file]', '$r_ptr_reg[generic_status]', '$r_ptr_reg[form_status]', '$r_ptr_reg[cancelled_cheque_account]')");
				
				mysql_query("insert into forms_token values('profession_tax_registration',	'ptr_no',	'$ptr_new_id',	'$token_no','')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$ptr_new_id', 'PROFESSION TAX REGISTRATION', '$r_ptr_reg[year]', '$r_ptr_reg[cust_code]', 'form')");
				
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_ptr_reg[token_no]'");
		   $sq_delete = mysql_query("delete from profession_tax_registration where ptr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$ptr_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$ptr_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$ptr_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    //// if form already exists i.e. if second task created from same form
		   if($ptr_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End Profession Tax Registration
		  ////////End Profession Tax Registration
		 
		  /////Profession Tax Assessment
		 if($r_search_form['task_name'] == 'PROFESSION TAX ASSESSMENT')
		 {
		 $pta_new_id='';
		 mysql_select_db($from_db);
		   $sq_pta_reg = mysql_query("select * from profession_tax_assessment where pta_no='$r_task_master[input_type_id]'");
		   while($r_pta_reg = mysql_fetch_assoc($sq_pta_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pta_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_pta_reg1 = mysql_query("select pta_no from profession_tax_assessment");
				$pta_new_id = mysql_num_rows($sq_pta_reg1) + 1;
				$pta_new_id = 'PTA'.$pta_new_id;
				
				
				
		        mysql_query("insert into profession_tax_assessment values('$pta_new_id','$r_pta_reg[date]','$r_pta_reg[token_no]','$r_pta_reg[name_of_the_firm]','$r_pta_reg[rd_constitution]','$r_pta_reg[name_of_authorized_signatory]','$r_pta_reg[address_of_business_place1]','$r_pta_reg[address_of_business_place2]','$r_pta_reg[address_of_business_place3]','$r_pta_reg[address_of_business_place4]','$r_pta_reg[city]','$r_pta_reg[state]','$r_pta_reg[pincode]','$r_pta_reg[pan_no]','$r_pta_reg[professional_tax_paid_total_amount]','$r_pta_reg[difference_in_amount]','$r_pta_reg[year_of_latest_assessment]','$r_pta_reg[period1]','$r_pta_reg[period2]','$r_pta_reg[rd_stat_salaries_paid_monthwise]','$r_pta_reg[rd_stat_salaries_employee]','$r_pta_reg[number_of_employee]','$r_pta_reg[rd_statement_prof_tax_paid_monthwise]','$r_pta_reg[rd_arrange_challan_prof_tax_paid_monthwise]','$r_pta_reg[rd_copy_balance_sheet_profit_loss_account]','$r_pta_reg[rd_copy_prof_tax_regi_certificate]','$r_pta_reg[rd_copy_challan_prof_tax_paid]','$r_pta_reg[estimated_charges]','$r_pta_reg[rd_letter_authority_form709]','$r_pta_reg[any_other_information]','$r_pta_reg[bill_no]','$r_pta_reg[bill_date]','$r_pta_reg[amount]','$r_pta_reg[prepared_by]','$r_pta_reg[work_done_by]','$r_pta_reg[cust_code]','$r_pta_reg[year]','$r_pta_reg[upload_file]','$r_pta_reg[generic_status]','$r_pta_reg[form_status]')");
				
				mysql_query("insert into forms_token values('profession_tax_assessment',	'pta_no',	'$pta_new_id',	'$token_no','')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$pta_new_id', 'PROFESSION TAX ASSESSMENT', '$r_pta_reg[year]', '$r_pta_reg[cust_code]', 'form')");
				
			///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_pta_reg[token_no]'");
		   $sq_delete = mysql_query("delete from profession_tax_assessment where pta_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$pta_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$pta_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$pta_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		 	
		   }
		   
		   //// if form already exists i.e. if second task created from same form
		   if($pta_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		   }// End Profession Tax Assessment
		  ////////End Profession Tax Assessment
		  
		  //Profession Tax Cancellation
		if($r_search_form['task_name'] == 'PRFOESSION TAX CANCELLATION')
		 {
		 $ptc_new_id='';
		 mysql_select_db($from_db);
		   $sq_ptc_reg = mysql_query("select * from  profession_tax_cancellation where ptc_no='$r_task_master[input_type_id]'");
		   while($r_ptc_reg = mysql_fetch_assoc($sq_ptc_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_ptc_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_ptc_reg1 = mysql_query("select ptc_no from  profession_tax_cancellation");
				$ptc_new_id = mysql_num_rows($sq_ptc_reg1) + 1;
				$ptc_new_id = 'PTC'.$ptc_new_id;
				
				
		        mysql_query("insert into  profession_tax_cancellation values('$ptc_new_id','$r_ptc_reg[date]','$token_no','$r_ptc_reg[name_firm]','$r_ptc_reg[late_cancellation_interst]','$r_ptc_reg[radio_constitution]','$r_ptc_reg[name_authorised_signatory]','$r_ptc_reg[address_of_business_place1]','$r_ptc_reg[address_of_business_place2]','$r_ptc_reg[address_of_business_place3]','$r_ptc_reg[address_of_business_place4]','$r_ptc_reg[city]','$r_ptc_reg[state]','$r_ptc_reg[pincode]','$r_ptc_reg[pan_no]','$r_ptc_reg[prof_tax_reg_no]','$r_ptc_reg[closure_of_shop_act]','$r_ptc_reg[cross_65_year_age]','$r_ptc_reg[close_bussiness_activity]','$r_ptc_reg[any_other_reasion]','$r_ptc_reg[other_reson_details]','$r_ptc_reg[original_registration]','$r_ptc_reg[estimated_charges]','$r_ptc_reg[reasion_cancellation_of_registration]','$r_ptc_reg[radio_type_registration]','$r_ptc_reg[prepared_by]','$r_ptc_reg[work_done_by]','$r_ptc_reg[cust_code]','$r_ptc_reg[year]','$r_ptc_reg[upload_file]','$r_ptc_reg[generic_status]','$r_ptc_reg[form_status]')");
				
				mysql_query("insert into forms_token values('profession_tax_cancellation',	'ptc_no',	'$ptc_new_id',	'$token_no','')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$ptc_new_id', 'PRFOESSION TAX CANCELLATION', '$r_ptc_reg[year]', '$r_ptc_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_ptc_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  profession_tax_cancellation where ptc_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$ptc_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$ptc_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$ptc_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		   //// if form already exists i.e. if second task created from same form
		   if($ptc_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		    
		 }// End Profession Tax Cancellation
		  ////////End Profession Tax Cancellation
		   
		  
		   //Partnership Registration
		if($r_search_form['task_name'] == 'PARTNERSHIP REGISTRATION')
		 { 
		 $pr_new_id='';
		 mysql_select_db($from_db);
		   $sq_pr_reg = mysql_query("select * from  partnership_reg where pr_no='$r_task_master[input_type_id]'");
		   while($r_pr_reg = mysql_fetch_assoc($sq_pr_reg))
		   {
		  mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pr_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_pr_reg1 = mysql_query("select pr_no from partnership_reg");
				$pr_new_id = mysql_num_rows($sq_pr_reg1) + 1;
				$pr_new_id = 'PR'.$pr_new_id;
				
				
		        mysql_query("insert into partnership_reg values('$pr_new_id','$r_pr_reg[date]','$token_no','$r_pr_reg[name_part_firm]','$r_pr_reg[regi_part_firm]','$r_pr_reg[part1_name]','$r_pr_reg[part1_address]','$r_pr_reg[part1_age]','$r_pr_reg[part1_occu]','$r_pr_reg[part2_name]','$r_pr_reg[part2_address]','$r_pr_reg[part2_age]','$r_pr_reg[part2_occu]','$r_pr_reg[part3_name]','$r_pr_reg[part3_address]','$r_pr_reg[part3_age]','$r_pr_reg[part3_occu]','$r_pr_reg[part4_name]','$r_pr_reg[part4_address]','$r_pr_reg[part4_age]','$r_pr_reg[part4_occu]','$r_pr_reg[nature_business]','$r_pr_reg[amount_capital]','$r_pr_reg[stamp_reg_rs]','$r_pr_reg[address_firm]','$r_pr_reg[remuneration_part]','$r_pr_reg[intrest_capital]','$r_pr_reg[profit_sharing]','$r_pr_reg[rdb_bank_account_oper]','$r_pr_reg[rdb_duration_of_partnership]','$r_pr_reg[estimat_charges]','$r_pr_reg[prepared_by]','$r_pr_reg[work_done_by]','$r_pr_reg[bank_account_operation]','$r_pr_reg[duration_of_partnership]','$r_pr_reg[pan_number]','$r_pr_reg[cust_code]','$r_pr_reg[year]','$r_pr_reg[generic_status]','$r_pr_reg[form_status]')");
				
				mysql_query("insert into forms_token values('partnership_reg',	'pr_no',	'$pr_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$pr_new_id', 'PARTNERSHIP REGISTRATION', '$r_pr_reg[year]', '$r_pr_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_pr_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  partnership_reg where pr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$pr_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$pr_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$pr_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    //// if form already exists i.e. if second task created from same form
		   if($pr_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End Partnership Registration
		  ////////End Partnership Registration
		  
		  //Partnership Ammendments
		if($r_search_form['task_name'] == 'PARTNERSHIP AMMENDMENTS')
		 {
		 $pa_new_id='';
		 mysql_select_db($from_db);
		   $sq_pa_reg = mysql_query("select * from  partnership_amendment where pa_no='$r_task_master[input_type_id]'");
		   while($r_pa_reg = mysql_fetch_assoc($sq_pa_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pa_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_pa_reg1 = mysql_query("select pa_no from  partnership_amendment");
				$pa_new_id = mysql_num_rows($sq_pa_reg1) + 1;
				$pa_new_id = 'PA'.$pa_new_id;
				
				
		        mysql_query("insert into  partnership_amendment values('$pa_new_id','$r_pa_reg[date]','$token_no','$r_pa_reg[name_partnership_firm]','$r_pa_reg[req_name]','$r_pa_reg[address_of_business_place1]','$r_pa_reg[address_of_business_place2]','$r_pa_reg[address_of_business_place3]','$r_pa_reg[address_of_business_place4]','$r_pa_reg[city]','$r_pa_reg[state]','$r_pa_reg[pin_code]','$r_pa_reg[req_partners]','$r_pa_reg[req_profit_sharing_ration]','$r_pa_reg[req_loss_sharing_ration]','$r_pa_reg[req_captal]','$r_pa_reg[req_intrest_caf]','$r_pa_reg[req_other]','$r_pa_reg[date_amendment]','$r_pa_reg[details_amendment_partnership_deed]','$r_pa_reg[stamp_paper_regi]','$r_pa_reg[original_partnership_deed]','$r_pa_reg[sharing_ratio_partner]','$r_pa_reg[rdb_bank_account_oper]','$r_pa_reg[rdb_duration_of_partnership]','$r_pa_reg[estimated_charges]','$r_pa_reg[prepared_by]','$r_pa_reg[work_done_by]','$r_pa_reg[cust_code]','$r_pa_reg[year]','$r_pa_reg[upload_file]','$r_pa_reg[pan_number]','$r_pa_reg[generic_status]','$r_pa_reg[form_status]','$r_pa_reg[after_ammendment_req_name]','$r_pa_reg[after_ammendment_req_partners]','$r_pa_reg[name_of_partners]','$r_pa_reg[req_profit_sharing_ration_after_ammendment]','$r_pa_reg[req_loss_sharing_ration_after_ammendment]','$r_pa_reg[req_captal_after_ammendment]','$r_pa_reg[req_intrest_caf_after_ammendment]','$r_pa_reg[chnages_in_object]','$r_pa_reg[chnages_in_object_after_ammendment]','$r_pa_reg[additional_place_of_business]','$r_pa_reg[joint_account]')");
				
				mysql_query("insert into forms_token values('partnership_amendment',	'pa_no',	'$pa_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$pa_new_id', 'PARTNERSHIP AMMENDMENTS', '$r_pa_reg[year]', '$r_pa_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_pa_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  partnership_amendment where pa_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$pa_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$pa_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$pa_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    //// if form already exists i.e. if second task created from same form
		   if($pa_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
			
		 }// End Partnership Ammendments
		  ////////End Partnership Ammendments
		  
		  //Pvt Ltd Company Reg
		if($r_search_form['task_name'] == 'PVT LTD COMPANY REG')
		 {
		 $plcr_new_id='';
		 mysql_select_db($from_db);
		   $sq_plcr_reg = mysql_query("select * from  private_limited_company_regi where plcr_no='$r_task_master[input_type_id]'");
		   while($r_plcr_reg = mysql_fetch_assoc($sq_plcr_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_plcr_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_plcr_reg1 = mysql_query("select plcr_no from  private_limited_company_regi");
				$plcr_new_id = mysql_num_rows($sq_plcr_reg1) + 1;
				$plcr_new_id = 'PLCR'.$plcr_new_id;
				
				
		        mysql_query("insert into  private_limited_company_regi values('$plcr_new_id','$r_plcr_reg[date]','$token_no','$r_plcr_reg[proposed_name_of_company]','$r_plcr_reg[alternative_name_company1]','$r_plcr_reg[alternative_name_company2]','$r_plcr_reg[alternative_name_company3]','$r_plcr_reg[alternative_name_company4]','$r_plcr_reg[alternative_name_company5]','$r_plcr_reg[number_of_directors]','$r_plcr_reg[address_of_business_place1]','$r_plcr_reg[address_of_business_place2]','$r_plcr_reg[address_of_business_place3]','$r_plcr_reg[address_of_business_place4]','$r_plcr_reg[city]','$r_plcr_reg[state]','$r_plcr_reg[pin_code]','$r_plcr_reg[pan_number]','$r_plcr_reg[near_police_station_address1]','$r_plcr_reg[near_police_station_address2]','$r_plcr_reg[near_police_station_address3]','$r_plcr_reg[near_police_station_address4]','$r_plcr_reg[near_police_station_city]','$r_plcr_reg[near_police_station_state]','$r_plcr_reg[near_police_station_pin_code]','$r_plcr_reg[main_obj_pro_company]','$r_plcr_reg[electricity_bill_owned]','$r_plcr_reg[muncipal_tax_reciept_owned]','$r_plcr_reg[passport_owned]','$r_plcr_reg[driving_license_owned]','$r_plcr_reg[election_card_owned]','$r_plcr_reg[other_owned]','$r_plcr_reg[txt_other_owned]','$r_plcr_reg[electricity_bill_rented]','$r_plcr_reg[muncipal_tax_reciept_rented]','$r_plcr_reg[certificate_rented]','$r_plcr_reg[other_rented]','$r_plcr_reg[txt_other_rented]','$r_plcr_reg[nature_of_bussiness]','$r_plcr_reg[estimated_charges]','$r_plcr_reg[pro_autho_capital]','$r_plcr_reg[pan_of_all_directors]','$r_plcr_reg[radio_photographs_directors]','$r_plcr_reg[director_share]','$r_plcr_reg[director_share_text]','$r_plcr_reg[prepared_by]','$r_plcr_reg[work_done_by]','$r_plcr_reg[cust_code]','$r_plcr_reg[year]','$r_plcr_reg[generic_status]','$r_plcr_reg[form_status]','$r_plcr_reg[type_of_company]','$r_plcr_reg[public_private]','$r_plcr_reg[category_of_company]','$r_plcr_reg[sub_category_of_company]','$r_plcr_reg[other_objects_of_the_businiess]','$r_plcr_reg[paid_up_capital_of_company]','$r_plcr_reg[face_value_per_share]','$r_plcr_reg[noc_by_directors]','$r_plcr_reg[owner_no_objection_certificate]','$r_plcr_reg[alternative_name_company1_reason]','$r_plcr_reg[alternative_name_company2_reason]','$r_plcr_reg[alternative_name_company3_reason]','$r_plcr_reg[alternative_name_company4_reason]','$r_plcr_reg[alternative_name_company5_reason]')");
				
				mysql_query("insert into forms_token values('private_limited_company_regi',	'plcr_no',	'$plcr_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$plcr_new_id', 'PVT LTD COMPANY REG', '$r_plcr_reg[year]', '$r_plcr_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_plcr_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  private_limited_company_regi where plcr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$plcr_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$plcr_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$plcr_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		  //// if form already exists i.e. if second task created from same form
		   if($plcr_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists 
		    
		 }// End Pvt Ltd Company Reg
		  ////////End Pvt Ltd Company Reg
		   
		   //Digital Signature
		if($r_search_form['task_name'] == 'DIGITAL SIGNATURE')
		 {
		 $ds_new_id='';
		 mysql_select_db($from_db);
		   $sq_ds_reg = mysql_query("select * from  digital_signature where ds_no='$r_task_master[input_type_id]'");
		   while($r_ds_reg = mysql_fetch_assoc($sq_ds_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_ds_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_ds_reg1 = mysql_query("select ds_no from  digital_signature");
				$ds_new_id = mysql_num_rows($sq_ds_reg1) + 1;
				$ds_new_id = 'DS'.$ds_new_id;
				
				
		        mysql_query("insert into  digital_signature values('$ds_new_id','$r_ds_reg[date]','$token_no','$r_ds_reg[name]','$r_ds_reg[name_father]','$r_ds_reg[date_birth]','$r_ds_reg[address_1]','$r_ds_reg[address_2]','$r_ds_reg[address_3]','$r_ds_reg[address_4]','$r_ds_reg[city]','$r_ds_reg[pin_code]','$r_ds_reg[state]','$r_ds_reg[election_card]','$r_ds_reg[latest_electricity_bill]','$r_ds_reg[passport]','$r_ds_reg[bank_account_passport]','$r_ds_reg[main_page_transaction_page]','$r_ds_reg[other]','$r_ds_reg[txt_other]','$r_ds_reg[radio_proof_id]','$r_ds_reg[radio_photographs_signatory]','$r_ds_reg[estimated_charges]','$r_ds_reg[prepared_by]','$r_ds_reg[work_done_by]','$r_ds_reg[cust_code]','$r_ds_reg[year]','$r_ds_reg[generic_status]','$r_ds_reg[form_status]','$r_ds_reg[pan_number]')");
				
				mysql_query("insert into forms_token values('digital_signature',	'ds_no',	'$ds_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$ds_new_id', DIGITAL SIGNATURE', '$r_ds_reg[year]', '$r_ds_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_ds_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  digital_signature where ds_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$ds_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$ds_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$ds_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    
			//// if form already exists i.e. if second task created from same form
		   if($ds_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists 
		   
		 }// End Digital Signature
		  ////////End Digital Signature
		  
		  //Shop Act Registration
		if($r_search_form['task_name'] == 'Shop Act Registration')
		 {
		 $sar_new_id='';
		 mysql_select_db($from_db);
		   $sq_sar_reg = mysql_query("select * from  shop_act_registration where sar_no='$r_task_master[input_type_id]'");
		   while($r_sar_reg = mysql_fetch_assoc($sq_sar_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_sar_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_sar_reg1 = mysql_query("select sar_no from  shop_act_registration");
				$sar_new_id = mysql_num_rows($sq_sar_reg1) + 1;
				$sar_new_id = 'SAR'.$sar_new_id;
				
				
		        mysql_query("insert into  shop_act_registration values('$sar_new_id','$r_sar_reg[date]','$token_no','$r_sar_reg[name_of_firm]','$r_sar_reg[penalty]','$r_sar_reg[radio_constitution]','$r_sar_reg[name_of_authorised_signatory]','$r_sar_reg[address1]','$r_sar_reg[address2]','$r_sar_reg[address3]','$r_sar_reg[address4]','$r_sar_reg[city]','$r_sar_reg[state]','$r_sar_reg[pin_code]','$r_sar_reg[nature_of_business]','$r_sar_reg[electricity_bill_owned]','$r_sar_reg[muncipal_tax_reciept_owned]','$r_sar_reg[index_2]','$r_sar_reg[other_owned_proof]','$r_sar_reg[electricity_bill_rented]','$r_sar_reg[muncipal_tax_reciept_rented]','$r_sar_reg[certificate_rented]','$r_sar_reg[rent_agreement]','$r_sar_reg[noc]','$r_sar_reg[other_rented_proof]','$r_sar_reg[number_of_employees]','$r_sar_reg[date_of_commencement_of_business]','$r_sar_reg[estimated_charges]','$r_sar_reg[pan_of_company]','$r_sar_reg[pan_of_owner_of_premisis]','$r_sar_reg[business_branch]','$r_sar_reg[partnership_deed]','$r_sar_reg[private_limited]','$r_sar_reg[bill_no]','$r_sar_reg[bill_date]','$r_sar_reg[amount_recieved]','$r_sar_reg[certificate_recieved_on]','$r_sar_reg[shop_act_registration_no]','$r_sar_reg[other]','$r_sar_reg[prepared_by]','$r_sar_reg[work_done_by]','$r_sar_reg[approved_by]','$r_sar_reg[partnership_deed_doc]','$r_sar_reg[all_partners_address_proff]','$r_sar_reg[moa_and_aoa]','$r_sar_reg[certificate_of_incorporation]','$r_sar_reg[pan_copies]','$r_sar_reg[cust_code]','$r_sar_reg[year]','$r_sar_reg[generic_status]','$r_sar_reg[form_status]','$r_sar_reg[pan_number]')");
				
				mysql_query("insert into forms_token values('shop_act_registration',	'sar_no',	'$sar_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$sar_new_id', 'Shop Act Registration', '$r_sar_reg[year]', '$r_sar_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_sar_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  shop_act_registration where sar_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$sar_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$sar_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]','$sar_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		   //// if form already exists i.e. if second task created from same form
		   if($sar_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists 
		    
		 }// End Shop Act Registration
		  ////////End Shop Act Registration
		  
		  //Shop Act Renewal
		if($r_search_form['task_name'] == 'Shop Act Renewal')
		 {
		 $pr_new_id='';
		 mysql_select_db($from_db);
		   $sq_pr_reg = mysql_query("select * from  shop_act_renewal where pr_no='$r_task_master[input_type_id]'");
		   while($r_pr_reg = mysql_fetch_assoc($sq_pr_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pr_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_pr_reg1 = mysql_query("select pr_no from  shop_act_renewal");
				$pr_new_id = mysql_num_rows($sq_pr_reg1) + 1;
				$pr_new_id = 'SR'.$pr_new_id;
				
		        mysql_query("insert into  shop_act_renewal values('$pr_new_id','$r_pr_reg[date]','$token_no','$r_pr_reg[name_of_firm]','$r_pr_reg[late_fee]','$r_pr_reg[rdb_constitution]','$r_pr_reg[address_of_business_place1]','$r_pr_reg[address_of_business_place2]','$r_pr_reg[address_of_business_place3]','$r_pr_reg[address_of_business_place4]','$r_pr_reg[city]','$r_pr_reg[state]','$r_pr_reg[pin_code]','$r_pr_reg[period_of_renewa1]','$r_pr_reg[period_of_renewa2]','$r_pr_reg[shop_act_registration_no]','$r_pr_reg[original_shop_act_license]','$r_pr_reg[estimated_charges]','$r_pr_reg[pan_of_company]','$r_pr_reg[pan_of_owner_of_premisis]','$r_pr_reg[number_of_employees]','$r_pr_reg[change_in_number_of_employees]','$r_pr_reg[rd_change_in_number_of_employees]','$r_pr_reg[change_of_address]','$r_pr_reg[rd_change_of_address]','$r_pr_reg[business_branch]','$r_pr_reg[rd_business_branch]','$r_pr_reg[amount_recieved]','$r_pr_reg[amount_recieved_date]','$r_pr_reg[certificate_recieved_on]','$r_pr_reg[other]','$r_pr_reg[prepared_by]','$r_pr_reg[work_done_by]','$r_pr_reg[pan_number]','$r_pr_reg[year]','$r_pr_reg[cust_code]','$r_pr_reg[whether_renewal_or_change]','$r_pr_reg[change_in_ownership]','$r_pr_reg[change_in_business]','$r_pr_reg[change_in_ownership_info]','$r_pr_reg[change_in_business_info]','$r_pr_reg[new_address_of_electricity_bill]','$r_pr_reg[new_address_index_2]','$r_pr_reg[new_address_rent_agreement]','$r_pr_reg[new_address_noc]','$r_pr_reg[new_pan_of_copy]','$r_pr_reg[address_of_proff_change_person]','$r_pr_reg[form_status]','$r_pr_reg[generic_status]')");
				
				mysql_query("insert into forms_token values('shop_act_renewal',	'pr_no',	'$pr_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$pr_new_id', 'Shop Act Renewal', '$r_pr_reg[year]', '$r_pr_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_pr_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  shop_act_renewal where pr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$pr_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$pr_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$pr_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    /// if form already exists i.e. if second task created from same form
		   if($pr_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists 
		   
		 }// End Shop Act Renewal
		  ////////End Shop Act Renewal
		  
		  //Shop Act Cancellation
		if($r_search_form['task_name'] == 'Shop Act Cancellation')
		 {
		 $sac_new_id='';
		 mysql_select_db($from_db);
		   $sq_sac_reg = mysql_query("select * from  shop_act_cancellation where sac_no='$r_task_master[input_type_id]'");
		   while($r_sac_reg = mysql_fetch_assoc($sq_sac_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_sac_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_sac_reg1 = mysql_query("select sac_no from  shop_act_cancellation");
				$sac_new_id = mysql_num_rows($sq_sac_reg1) + 1;
				$sac_new_id = 'SAC'.$sac_new_id;
				
				
		        mysql_query("insert into  shop_act_cancellation values('$sac_new_id','$r_sac_reg[date]','$token_no','$r_sac_reg[name_of_firm]','$r_sac_reg[penalty]','$r_sac_reg[rdb_constitution]','$r_sac_reg[name_of_authorised_signatory]','$r_sac_reg[address_of_business_place1]','$r_sac_reg[address_of_business_place2]','$r_sac_reg[address_of_business_place3]','$r_sac_reg[address_of_business_place4]','$r_sac_reg[city]','$r_sac_reg[state]','$r_sac_reg[pin_code]','$r_sac_reg[renewal_validity1]','$r_sac_reg[renewal_validity2]','$r_sac_reg[original_shop_act_license]','$r_sac_reg[shop_act_registration_no]','$r_sac_reg[estimated_charges]','$r_sac_reg[since_when_cancellation_to_be_done]','$r_sac_reg[any_shop_act_dues_upto_cancellation_date]','$r_sac_reg[amount_recieved]','$r_sac_reg[prepared_by]','$r_sac_reg[work_done_by]','$r_sac_reg[pan_number]','$r_sac_reg[year]','$r_sac_reg[cust_code]','$r_sac_reg[application_in_writing_for_cancellation]','$r_sac_reg[form_status]','$r_sac_reg[generic_status]')");
				
				mysql_query("insert into forms_token values('shop_act_cancellation',	'sac_no',	'$sac_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$sac_new_id', 'Shop Act Cancellation', '$r_sac_reg[year]', '$r_sac_reg[cust_code]', 'form')");
				
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_sac_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  shop_act_cancellation where sac_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$sac_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$sac_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$sac_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		   /// if form already exists i.e. if second task created from same form
		   if($sac_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists 
		   
		 }// End Shop Act Cancellation
		  ////////End Shop Act Cancellation
		 
		 //Pan Registration
		if($r_search_form['task_name'] == 'PAN REGISTRATION')
		 {
		 mysql_select_db($from_db);
		 	//echo "from task master form id ".$r_task_master['input_type_id']."<br>";
		   $pr_new_id='';
		   $sq_pr_reg = mysql_query("select * from  pan_register where pr_no='$r_task_master[input_type_id]'");
		   while($r_pr_reg = mysql_fetch_assoc($sq_pr_reg))
		   {
		   		//echo "old form id ".$r_pr_reg['token_no']."<br>";
				mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pr_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   //echo "token number for pending task generated from new db ".$token_no."<br>";
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				
				}
		       
			    mysql_select_db($to_db);
				$sq_pr_reg1 = mysql_query("select pr_no from pan_register");
				$pr_new_id = mysql_num_rows($sq_pr_reg1) + 1;
				$pr_new_id = 'PR'.$pr_new_id;
				
				//echo "token number for pending task generated from new db $pr_new_id ".$token_no."<br>";
				
		        mysql_query("insert into  pan_register values('$pr_new_id', '$r_pr_reg[date]', '$token_no','$r_pr_reg[name]','$r_pr_reg[name_of_father]','$r_pr_reg[date_of_birth]','$r_pr_reg[address_of_business_place1]','$r_pr_reg[address_of_business_place2]','$r_pr_reg[address_of_business_place3]','$r_pr_reg[address_of_business_place4]','$r_pr_reg[city]','$r_pr_reg[state]','$r_pr_reg[pincode]','$r_pr_reg[pan_number]','$r_pr_reg[year]','$r_pr_reg[cust_code]','$r_pr_reg[address_of_communication]','$r_pr_reg[ration_card]','$r_pr_reg[election_card]','$r_pr_reg[passport]','$r_pr_reg[bank_account_passbook]','$r_pr_reg[main_page_transaction_page]','$r_pr_reg[photo]','$r_pr_reg[proof_of_date_of_birth]','$r_pr_reg[deed_of_partnership]','$r_pr_reg[certificate_of_incorporation]','$r_pr_reg[trust]','$r_pr_reg[trust_deed_and_registration_certificate]','$r_pr_reg[society_registration_certificate]','$r_pr_reg[deed_of_association_of_persons]','$r_pr_reg[estimated_charges]','$r_pr_reg[prepared_by]','$r_pr_reg[work_done_by]','$r_pr_reg[generic_status]','$r_pr_reg[form_status]')");
				
				mysql_query("insert into forms_token values('pan_register',	'pr_no', '$pr_new_id', '$token_no', '')");

				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$pr_new_id', 'PAN REGISTRATION', '$r_pr_reg[year]', '$r_pr_reg[cust_code]', 'form')");
				
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_pr_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  pan_register where pr_no = '$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$pr_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	 '$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$pr_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$pr_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
			  
			   
		   }
		   /// if form already exists i.e. if second task created from same form
		   if($pr_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End Pan Registration
		  ////////End Pan Registration	
		  
		  //Tan Registration
		if($r_search_form['task_name'] == 'TAN REGISTRATION')
		 {
		   $tr_new_id='';
		   mysql_select_db($from_db);
		   $sq_tr_reg = mysql_query("select * from  tan_register where tr_no='$r_task_master[input_type_id]'");
		   while($r_tr_reg = mysql_fetch_assoc($sq_tr_reg))
		   {
		   		mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_tr_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_tr_reg1 = mysql_query("select tr_no from  tan_register");
				$tr_new_id = mysql_num_rows($sq_tr_reg1) + 1;
				$tr_new_id = 'TR'.$tr_new_id;
				
				
		        mysql_query("insert into  tan_register values('$tr_new_id','$r_tr_reg[date]','$token_no','$r_tr_reg[name]','$r_tr_reg[name_of_partner_director_proprietor]','$r_tr_reg[date_of_incorporation]','$r_tr_reg[address1]','$r_tr_reg[address2]','$r_tr_reg[address3]','$r_tr_reg[address4]','$r_tr_reg[city]','$r_tr_reg[state]','$r_tr_reg[pincode]','$r_tr_reg[pan_number]','$r_tr_reg[year]','$r_tr_reg[cust_code]','$r_tr_reg[address_of_communication]','$r_tr_reg[ration_card]','$r_tr_reg[election_card]','$r_tr_reg[passport]','$r_tr_reg[bank_account_passbook]','$r_tr_reg[main_page_transaction_page]','$r_tr_reg[other]','$r_tr_reg[pan_card_xerox]','$r_tr_reg[deed_of_partnership]','$r_tr_reg[certificate_of_incorporation]','$r_tr_reg[trust]','$r_tr_reg[trust_deed_and_registration_certificate]','$r_tr_reg[society_registration_certificate]','$r_tr_reg[deed_of_association_of_persons]','$r_tr_reg[estimated_charges]','$r_tr_reg[prepared_by]','$r_tr_reg[work_done_by]','$r_tr_reg[generic_status]','$r_tr_reg[form_status]')");
				
				mysql_query("insert into forms_token values('tan_register',	'tr_no',	'$tr_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$tr_new_id', 'TAN REGISTRATION', '$r_tr_reg[year]', '$r_tr_reg[cust_code]', 'form')");
				
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_tr_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  tan_register where tr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$tr_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$tr_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$tr_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		   /// if form already exists i.e. if second task created from same form
		   if($tr_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End Tan Registration
		  ////////Tan Registration 
		  
		  
		  //PAN DUPLICATION REPRINT
		if($r_search_form['task_name'] == 'PAN DUPLICATION REPRINT')
		 {
		 $prd_new_id='';
		 mysql_select_db($from_db);
		   $sq_prd_reg = mysql_query("select * from  pan_duplicate_reprint where pr_d_no='$r_task_master[input_type_id]'");
		   while($r_prd_reg = mysql_fetch_assoc($sq_prd_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_prd_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_prd_reg1 = mysql_query("select pr_d_no from  pan_duplicate_reprint");
				$prd_new_id = mysql_num_rows($sq_prd_reg1) + 1;
				$prd_new_id = 'PD_R'.$prd_new_id;
				
				
		        mysql_query("insert into  pan_duplicate_reprint values('$prd_new_id','$r_prd_reg[date]','$token_no','$r_prd_reg[name]','$r_prd_reg[name_of_father]','$r_prd_reg[date_of_birth]','$r_prd_reg[address1]','$r_prd_reg[address2]','$r_prd_reg[address3]','$r_prd_reg[address4]','$r_prd_reg[city]','$r_prd_reg[state]','$r_prd_reg[pin_code]','$r_prd_reg[pan_number]','$r_prd_reg[year]','$r_prd_reg[cust_code]','$r_prd_reg[ration_card]','$r_prd_reg[election_card]','$r_prd_reg[passport]','$r_prd_reg[bank_account_passbook]','$r_prd_reg[main_page_transaction_page]','$r_prd_reg[photo]','$r_prd_reg[copy_of_pan]','$r_prd_reg[deed_of_partnership]','$r_prd_reg[certificate_of_incorporation]','$r_prd_reg[trust_deed_and_registration_certificate]','$r_prd_reg[society_registration_certificate]','$r_prd_reg[deed_of_association_of_persons]','$r_prd_reg[estimated_charges]','$r_prd_reg[prepared_by]','$r_prd_reg[work_done_by]','$r_prd_reg[generic_status]','$r_prd_reg[form_status]')");
				
				mysql_query("insert into forms_token values('pan_duplicate_reprint',	'pr_d_no',	'$prd_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$prd_new_id', 'PAN DUPLICATION REPRINT', '$r_prd_reg[year]', '$r_prd_reg[cust_code]', 'form')");
				
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_prd_reg[token_no]'");
		   $sq_delete = mysql_query("delete from pan_duplicate_reprint where pr_d_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$prd_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$prd_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$prd_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		   /// if form already exists i.e. if second task created from same form
		   if($prd_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End PAN DUPLICATION REPRINT
		  ////////PAN DUPLICATION REPRINT
		  
		  //TENTATIVE BALANCE SHEET
		if($r_search_form['task_name'] == 'TENTATIVE BALANCE SHEET')
		 {
		 $tpbs_new_id='';
		 mysql_select_db($from_db);
		   $sq_tpbs_reg = mysql_query("select * from  tantative_project_balance_sheet where tpbs_no='$r_task_master[input_type_id]'");
		   while($r_tpbs_reg = mysql_fetch_assoc($sq_tpbs_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_tpbs_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_tpbs_reg1 = mysql_query("select tpbs_no from  tantative_project_balance_sheet");
				$tpbs_new_id = mysql_num_rows($sq_tpbs_reg1) + 1;
				$tpbs_new_id = 'T_PBS'.$tpbs_new_id;
				
				
		        mysql_query("insert into  tantative_project_balance_sheet values('$tpbs_new_id','$r_pr_reg[date]','$token_no','$r_tpbs_reg[name_of_the_firm]','$r_tpbs_reg[rd_constitution]','$r_tpbs_reg[name_of_authorized_signatory]','$r_tpbs_reg[address_of_business_place1]','$r_tpbs_reg[address_of_business_place2]','$r_tpbs_reg[address_of_business_place3]','$r_tpbs_reg[address_of_business_place4]','$r_tpbs_reg[city]','$r_tpbs_reg[state]','$r_tpbs_reg[pincode]','$r_tpbs_reg[completion_date_stated]','$r_tpbs_reg[latest_balance_sheet_date]','$r_tpbs_reg[tentative_balance_sheet_to_be_submitted]','$r_tpbs_reg[period1]','$r_tpbs_reg[period2]','$r_tpbs_reg[rd_requirment]','$r_tpbs_reg[requirment_other]','$r_tpbs_reg[rd_asset_purchase_quotation]','$r_tpbs_reg[margin]','$r_tpbs_reg[rate_of_interest]','$r_tpbs_reg[stock_in_hand]','$r_tpbs_reg[sundry_debtors]','$r_tpbs_reg[sundry_creditors]','$r_tpbs_reg[existing_turnover]','$r_tpbs_reg[proposed_turnover]','$r_tpbs_reg[bill_number]','$r_tpbs_reg[bill_date]','$r_tpbs_reg[prepared_by]','$r_tpbs_reg[work_done_by]','$r_tpbs_reg[pan_number]','$r_tpbs_reg[year]','$r_tpbs_reg[cust_code]','$r_tpbs_reg[generic_status]','$r_tpbs_reg[form_status]')");
				
				mysql_query("insert into forms_token values('tantative_project_balance_sheet',	'tpbs_no',	'$tpbs_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$tpbs_new_id', 'TENTATIVE BALANCE SHEET', '$r_tpbs_reg[year]', '$r_tpbs_reg[cust_code]', 'form')");
				
			///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_tpbs_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  tantative_project_balance_sheet where tpbs_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$tpbs_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$tpbs_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$tpbs_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");	
		   }
		   /// if form already exists i.e. if second task created from same form
		   if($tpbs_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		    
		 }// End TENTATIVE BALANCE SHEET
		  ////////TENTATIVE BALANCE SHEET
		  
		 //RECTI U/S 154 OF INCOME TAX
		if($r_search_form['task_name'] == 'RECTI U/S 154 OF INCOME TAX')
		 {
		 $regi_new_id='';
		 mysql_select_db($from_db);
		   $sq_regi_reg = mysql_query("select * from rectification where regi_no='$r_task_master[input_type_id]'");
		   while($r_regi_reg = mysql_fetch_assoc($sq_regi_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_regi_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_regi_reg1 = mysql_query("select regi_no from  rectification");
				$regi_new_id = mysql_num_rows($sq_regi_reg1) + 1;
				$regi_new_id = 'R_154-'.$regi_new_id;
				
				
		        mysql_query("insert into  rectification values('$regi_new_id','$r_regi_reg[date]','$token_no','$r_regi_reg[rg_name]','$r_regi_reg[a_y]','$r_regi_reg[cpc_no]','$r_regi_reg[date_order]','$r_regi_reg[resion_notice]','$r_regi_reg[incom_tax]','$r_regi_reg[total_tax]','$r_regi_reg[contact_no]','$r_regi_reg[estimated_charges]','$r_regi_reg[client_reply]','$r_regi_reg[bill_date]','$r_regi_reg[bill_amount]','$r_regi_reg[reference_number]','$r_regi_reg[prepared_by]','$r_regi_reg[work_done_by]','$r_regi_reg[cust_code]','$r_regi_reg[year]','$r_regi_reg[generic_status]','$r_regi_reg[pan_number]','$r_regi_reg[form_status]','$r_regi_reg[address1]','$r_regi_reg[address2]','$r_regi_reg[address3]','$r_regi_reg[address4]','$r_regi_reg[city]','$r_regi_reg[state]','$r_regi_reg[pincode]','$r_regi_reg[date_of_birth]','$r_regi_reg[type_of_notice]','$r_regi_reg[depreciation]','$r_regi_reg[tds_credit]','$r_regi_reg[self_assessment_tax_credit]','$r_regi_reg[difference_in_chapter_via]','$r_regi_reg[non_issuance_of_refund]','$r_regi_reg[difference_in_interest_calculation]','$r_regi_reg[fbt]','$r_regi_reg[difference_in_various_heads_of_income]','$r_regi_reg[refund_of_current_year]','$r_regi_reg[other]','$r_regi_reg[date_of_receipt_of_the_notice]','$r_regi_reg[due_date_for_replying_to_the_notice]','$r_regi_reg[gorss_total_income]','$r_regi_reg[details_of_original_return]','$r_regi_reg[type_of_itr]','$r_regi_reg[rectification_done_for_rejected]','$r_regi_reg[tax_audit_applicable]')");
				
				mysql_query("insert into forms_token values('rectification',	'regi_no',	'$regi_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$regi_new_id', 'RECTI U/S 154 OF INCOME TAX', '$r_regi_reg[year]', '$r_regi_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_regi_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  rectification where regi_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$regi_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$regi_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
   		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$regi_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    /// if form already exists i.e. if second task created from same form
		   if($regi_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End RECTI U/S 154 OF INCOME TAX
		  ////////RECTI U/S 154 OF INCOME TAX
		  
		   //Project Report		 
		 if($r_search_form['task_name'] == 'PROJECT REPORT')
		 {
		 $pcr_new_id='';
		 mysql_select_db($from_db);
		   $sq_pcr_no_reg = mysql_query("select * from  project_report where pcr_no='$r_task_master[input_type_id]'");
		   while($r_pcr_no_reg = mysql_fetch_assoc($sq_pcr_no_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pcr_no_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_pcr_no_reg1 = mysql_query("select pcr_no from  project_report");
				$pcr_new_id = mysql_num_rows($sq_pcr_no_reg1) + 1;
				$pcr_new_id = 'PCR'.$pcr_new_id;
				
				
		        mysql_query("insert into  project_report values('$pcr_new_id','$r_pcr_no_reg[date]','$token_no','$r_pcr_no_reg[name_of_the_firm]','$r_pcr_no_reg[rd_constitution]','$r_pcr_no_reg[name_of_authorized_signatory]','$r_pcr_no_reg[address_of_business_place1]','$r_pcr_no_reg[address_of_business_place2]','$r_pcr_no_reg[address_of_business_place3]','$r_pcr_no_reg[address_of_business_place4]','$r_pcr_no_reg[city]','$r_pcr_no_reg[pin_code]','$r_pcr_no_reg[state]','$r_pcr_no_reg[pan_number]','$r_pcr_no_reg[requirement_term_loan]','$r_pcr_no_reg[name_of_the_bank_term_loan]','$r_pcr_no_reg[branch_term_loan]','$r_pcr_no_reg[amount_term_loan]','$r_pcr_no_reg[requirement_cash_credit]','$r_pcr_no_reg[name_of_the_bank_cash_credit]','$r_pcr_no_reg[branch_cash_credit]','$r_pcr_no_reg[amount_cash_credit]','$r_pcr_no_reg[requirement_bank_guarantee]','$r_pcr_no_reg[name_of_the_bank_guarantee]','$r_pcr_no_reg[branch_guarantee]','$r_pcr_no_reg[amount_guarantee]','$r_pcr_no_reg[asset_purchase_quotation]','$r_pcr_no_reg[margin]','$r_pcr_no_reg[rate_of_interest]','$r_pcr_no_reg[moratorium_period]','$r_pcr_no_reg[number_employee]','$r_pcr_no_reg[rd_registered_under_ssi]','$r_pcr_no_reg[estimated_charges]','$r_pcr_no_reg[rd_pan_proprietor]','$r_pcr_no_reg[rd_biodata_proprietor]','$r_pcr_no_reg[rd_if_partnership_firm_deed]','$r_pcr_no_reg[rd_if_private_lmt_comp_memo_artical]','$r_pcr_no_reg[profession_tax_number]','$r_pcr_no_reg[installed_capacity]', '$r_pcr_no_reg[proposed_capacity]', '$r_pcr_no_reg[electricity_load]', '$r_pcr_no_reg[prepared_by]', '$r_pcr_no_reg[work_done_by]', '$r_pcr_no_reg[year]', '$r_pcr_no_reg[cust_code]', '$r_pcr_no_reg[generic_status]','$r_pcr_no_reg[form_status]')");
				
				mysql_query("insert into forms_token values('project_report',	'pcr_no',	'$pcr_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$pcr_new_id', 'PROJECT REPORT', '$r_pcr_no_reg[year]', '$r_pcr_no_reg[cust_code]', 'form')");
				
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_pcr_no_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  project_report where pcr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks[tablename]',	'$r_generic_remarks[primary_field]',	'$pcr_new_id',	'$r_generic_remarks[by_emp]',	'$r_generic_remarks[date]',	'$r_generic_remarks[remarks]',	'$r_generic_remarks[time]',	'$r_generic_remarks[role]',	'$r_generic_remarks[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$pcr_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$pcr_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		   /// if form already exists i.e. if second task created from same form
		   if($pcr_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End PROJECT REPORT
		 /////////End Project Report
		  
		   //INCOME TAX ASSESSMENT
		if($r_search_form['task_name'] == 'INCOME TAX ASSESSMENT')
		 {
		 $ita_new_id='';
		 mysql_select_db($from_db);
		   $sq_ita_reg = mysql_query("select * from  income_tax_assessment where ita='$r_task_master[input_type_id]'");
		   while($r_ita_reg = mysql_fetch_assoc($sq_ita_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_ita_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_ita_reg1 = mysql_query("select ita from  income_tax_assessment");
				$ita_new_id = mysql_num_rows($sq_ita_reg1) + 1;
				$ita_new_id = 'ITA'.$ita_new_id;
				
				
		        mysql_query("insert into  income_tax_assessment values('$ita_new_id','$r_ita_reg[date]','$token_no','$r_ita_reg[name_firm]','$r_ita_reg[radio_constitution]','$r_ita_reg[name_authorised_signatory]','$r_ita_reg[address_of_business_place1]','$r_ita_reg[address_of_business_place2]','$r_ita_reg[address_of_business_place3]','$r_ita_reg[address_of_business_place4]','$r_ita_reg[city]','$r_ita_reg[state]','$r_ita_reg[pincode]','$r_ita_reg[rd_get_qutioniare_income_tax]','$r_ita_reg[rd_copy_balace_sheet_profit_loss]','$r_ita_reg[rd_get_details_invesment]','$r_ita_reg[get_details_invesment_text]','$r_ita_reg[rd_get_details_assets]','$r_ita_reg[get_details_assets_text]','$r_ita_reg[estimated_charges]','$r_ita_reg[rd_details_bank_accounts]','$r_ita_reg[rd_details_cash_details]','$r_ita_reg[rd_check_26_statement]','$r_ita_reg[check_26_statement_text]','$r_ita_reg[any_other_information]','$r_ita_reg[bill_no]','$r_ita_reg[bill_date]','$r_ita_reg[amount]','$r_ita_reg[prepared_by]','$r_ita_reg[work_done_by]','$r_ita_reg[cust_code]','$r_ita_reg[year]','$r_ita_reg[pan_number]','$r_ita_reg[generic_status]','$r_ita_reg[form_status]','$r_ita_reg[arrange_supporting_bill_text]')");
				
				mysql_query("insert into forms_token values('income_tax_assessment',	'ita',	'$ita_new_id',	'$token_no',  '')");
				
					mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$ita_new_id', 'INCOME TAX ASSESSMENT', '$r_ita_reg[year]', '$r_ita_reg[cust_code]', 'form')");
				
			 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_ita_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  income_tax_assessment where ita='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks[tablename]',	'$r_generic_remarks[primary_field]',	'$ita_new_id',	'$r_generic_remarks[by_emp]',	'$r_generic_remarks[date]',	'$r_generic_remarks[remarks]',	'$r_generic_remarks[time]',	'$r_generic_remarks[role]',	'$r_generic_remarks[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$ita_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$ita_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");	
		   }
		   /// if form already exists i.e. if second task created from same form
		   if($ita_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End INCOME TAX ASSESSMENT
		  ////////INCOME TAX ASSESSMENT	
		 	 
			  //Import and Export code reg
		 if($r_search_form['task_name'] == 'IMPORT AND EXPORT CODE REG')
		 {
		 $str_new_id='';
		 mysql_select_db($from_db);
		   $sq_str_no_reg = mysql_query("select * from  import_export_code_registration where str_no='$r_task_master[input_type_id]'");
		   while($r_str_no_reg = mysql_fetch_assoc($sq_str_no_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_str_no_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_str_no_reg1 = mysql_query("select str_no from  import_export_code_registration");
				$str_new_id = mysql_num_rows($sq_str_no_reg1) + 1;
				$str_new_id = 'IECR'.$str_new_id;
				
				
		        mysql_query("insert into  import_export_code_registration values('$str_new_id', '$r_str_no_reg[date]', '$r_str_no_reg[nwr_no]', '$r_str_no_reg[vn_no]', '$token_no',  '$r_str_no_reg[name_of_firm]', '$r_str_no_reg[penalty_rs]', '$r_str_no_reg[contitution]', '$r_str_no_reg[name_of_authorised_signatory]', '$r_str_no_reg[address1]', '$r_str_no_reg[address2]', '$r_str_no_reg[address3]', '$r_str_no_reg[address4]', '$r_str_no_reg[city]', '$r_str_no_reg[state]', '$r_str_no_reg[pin_code]', '$r_str_no_reg[pan_no]', '$r_str_no_reg[year]', '$r_str_no_reg[cust_code]', '$r_str_no_reg[business_proof_if_owned_electricity_bill]', '$r_str_no_reg[business_proof_if_owned_muncipal_tax_receipt]', '$r_str_no_reg[business_proof_if_owned_passport]', '$r_str_no_reg[business_proof_if_owned_drive_licence]', '$r_str_no_reg[business_proof_if_rented_electricity_bill]', '$r_str_no_reg[business_proof_if_rented_muncipal_tax_receipt]', '$r_str_no_reg[business_proof_if_rented_no_objection_certificate]', '$r_str_no_reg[address_proof_if_owned_electricity_bill]', '$r_str_no_reg[address_proof_if_owned_muncipal_tax_receipt]', '$r_str_no_reg[address_proof_if_owned_passport]', '$r_str_no_reg[address_proof_if_owned_drive_licence]', '$r_str_no_reg[address_proof_if_owned_election_card]', '$r_str_no_reg[address_rented_if_owned_electricity_bill]','$r_str_no_reg[address_rented_if_owned_muncipal_tax_receipt]','$r_str_no_reg[address_rented_if_owned_no_objection_certificate]','$r_str_no_reg[date_of_commencement_of_business]','$r_str_no_reg[estimated_charges]','$r_str_no_reg[shop_act_licence]','$r_str_no_reg[grampanchayat_no_objection_certificate]','$r_str_no_reg[pan_of_proprietor]','$r_str_no_reg[partnership]','$r_str_no_reg[pvt_ltd_company]','$r_str_no_reg[director]','$r_str_no_reg[nature_of_service]','$r_str_no_reg[branch_of_business]','$r_str_no_reg[name_of_bank]','$r_str_no_reg[branch_of_bank]','$r_str_no_reg[account_no]','$r_str_no_reg[micr_code]','$r_str_no_reg[partnership_deed]','$r_str_no_reg[memorandum_of_association]','$r_str_no_reg[profession_tax_no]','$r_str_no_reg[prepared_by]','$r_str_no_reg[work_done_by]','$r_str_no_reg[generic_status]','$r_str_no_reg[form_status]','$r_str_no_reg[approved_by]','$r_str_no_reg[moa_aoa]','$r_str_no_reg[cretificate_of_incorporation]','$r_str_no_reg[list_of_directors]','$r_str_no_reg[bank_certificate_private_ltd]','$r_str_no_reg[partnership_deed_proff]','$r_str_no_reg[list_of_all_partners]','$r_str_no_reg[address_of_proff]','$r_str_no_reg[bank_certificate_partnership]','$r_str_no_reg[bank_certificate]','$r_str_no_reg[company_letter_head_dup]','$r_str_no_reg[passport_size_photo]')");
				
				mysql_query("insert into forms_token values('import_export_code_registration',	'str_no',	'$str_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$str_new_id', 'IMPORT AND EXPORT CODE REG', '$r_str_no_reg[year]', '$r_str_no_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_str_no_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  import_export_code_registration where str_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$str_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$str_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$str_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		   /// if form already exists i.e. if second task created from same form
		   if($str_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		    
		 }// End IMPORT AND EXPORT CODE REG
		 ///// End IMPORT AND EXPORT CODE REG
		 
		 // EXCISE REGISTRATION
if($r_search_form['task_name'] == 'EXCISE REGISTRATION')
		 {
		 $er_no_new_id='';
		 mysql_select_db($from_db);
		   $sq_er_no_reg = mysql_query("select * from  excise_registration where er_no='$r_task_master[input_type_id]'");
		   while($res_er_no_reg = mysql_fetch_assoc($sq_er_no_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_er_no_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$res_er_no_reg1 = mysql_query("select er_no from  excise_registration");
				$er_no_new_id = mysql_num_rows($res_er_no_reg1) + 1;
				$er_no_new_id = 'ER'.$er_no_new_id;
				
				
		        mysql_query("insert into  excise_registration values('$er_no_new_id','$res_er_no_reg[date]','$token_no','$res_er_no_reg[name_of_the_firm]','$res_er_no_reg[constitution]','$res_er_no_reg[name_of_authorized_signatory]','$res_er_no_reg[address_of_business_place1]','$res_er_no_reg[address_of_business_place2]','$res_er_no_reg[address_of_business_place3]','$res_er_no_reg[address_of_business_place4]','$res_er_no_reg[city]','$res_er_no_reg[state]','$res_er_no_reg[pin_code]','$res_er_no_reg[electricity_bill_owned_b]','$res_er_no_reg[muncipal_tax_reciept_owned_b]','$res_er_no_reg[passport_owned_b]','$res_er_no_reg[driving_license_owned_b]','$res_er_no_reg[election_card_owned_b]','$res_er_no_reg[other_owned_b]','$res_er_no_reg[txt_other_owned_b]','$res_er_no_reg[electricity_bill_rented_b]','$res_er_no_reg[muncipal_tax_reciept_rented_b]','$res_er_no_reg[certificate_rented_b]','$res_er_no_reg[other_rented_b]','$res_er_no_reg[txt_other_rented_b]','$res_er_no_reg[electricity_bill_owned_r]','$res_er_no_reg[muncipal_tax_reciept_owned_r]','$res_er_no_reg[passport_owned_r]','$res_er_no_reg[driving_license_owned_r]','$res_er_no_reg[election_card_owned_r]','$res_er_no_reg[other_owned_r]','$res_er_no_reg[txt_other_owned_r]','$res_er_no_reg[electricity_bill_rented_r]','$res_er_no_reg[muncipal_tax_reciept_rented_r]','$res_er_no_reg[certificate_rented_r]','$res_er_no_reg[other_rented_r]','$res_er_no_reg[txt_other_rented_r]','$res_er_no_reg[date_of_commencement]','$res_er_no_reg[estimated_charges]','$res_er_no_reg[shop_act_license]','$res_er_no_reg[grampanchayat_noc]','$res_er_no_reg[pan]','$res_er_no_reg[pan_of_premisis]','$res_er_no_reg[vat_registration]','$res_er_no_reg[txt_vat_registration]','$res_er_no_reg[iec_registration]','$res_er_no_reg[txt_iec_registration]','$res_er_no_reg[name_of_bank]','$res_er_no_reg[branch]','$res_er_no_reg[account_number]','$res_er_no_reg[micr_code]','$res_er_no_reg[type_of_registration]','$res_er_no_reg[request_letter]','$res_er_no_reg[photo]','$res_er_no_reg[partnership_deed]','$res_er_no_reg[memorandum_and_articles_of_association]','$res_er_no_reg[profession_tax_no]','$res_er_no_reg[profession_tax_no_text]','$res_er_no_reg[prepared_by]','$res_er_no_reg[work_done_by]','$res_er_no_reg[cust_code]','$res_er_no_reg[year]','$res_er_no_reg[pan_number]','$res_er_no_reg[generic_status]','$res_er_no_reg[form_status]')");
				
				mysql_query("insert into forms_token values('excise_registration',	'er_no',	'$er_no_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$er_no_new_id', 'EXCISE REGISTRATION', '$res_er_no_reg[year]', '$res_er_no_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$res_er_no_reg[token_no]'");
		   $sq_delete = mysql_query("delete from  excise_registration where er_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$er_no_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$er_no_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$er_no_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    /// if form already exists i.e. if second task created from same form
		   if($er_no_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End EXCISE REGISTRATION
		 ////End EXCISE REGISTRATION
		 
		 // SSI CANCELLATION
if($r_search_form['task_name'] == 'SSI CANCELLATION')
		 {
		 $ssi_new_id='';
		 mysql_select_db($from_db);
		   $sq_ssi_can = mysql_query("select * from  ssi_cancellation where ssic_no='$r_task_master[input_type_id]'");
		   while($res_ssi_can = mysql_fetch_assoc($sq_ssi_can))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_ssi_can[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_ssi_can1 = mysql_query("select ssic_no from  ssi_cancellation");
				$ssi_new_id = mysql_num_rows($sq_ssi_can1) + 1;
				$ssi_new_id = 'SSIC'.$ssi_new_id;
				
				
		        mysql_query("insert into  ssi_cancellation values('$ssi_new_id','$res_ssi_can[date]','$token_no','$res_ssi_can[ssic_no]','$res_ssi_can[date]','$res_ssi_can[token_no]','$res_ssi_can[name_of_the_firm]','$res_ssi_can[penalty]','$res_ssi_can[rd_constitution]','$res_ssi_can[name_of_authorized_signatory]','$res_ssi_can[address_of_business_place1]','$res_ssi_can[address_of_business_place2]','$res_ssi_can[address_of_business_place3]','$res_ssi_can[address_of_business_place4]','$res_ssi_can[city]','$res_ssi_can[state]','$res_ssi_can[pincode]','$res_ssi_can[closing_down_of_business_activity]','$res_ssi_can[any_other_reason]','$res_ssi_can[other_reason]','$res_ssi_can[original_certificate_of_registration]','$res_ssi_can[estimated_charges]','$res_ssi_can[proof_showing_reason_for_cancellation]','$res_ssi_can[prepared_by]','$res_ssi_can[work_done_by]','$res_ssi_can[pan_number]','$res_ssi_can[year]','$res_ssi_can[cust_code]','$res_ssi_can[generic_status]','$res_ssi_can[form_status]')");
				
				mysql_query("insert into forms_token values('ssi_cancellation',	'ssic_no',	'$ssi_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$ssi_new_id', 'SSI CANCELLATION', '$res_ssi_can[year]', '$res_ssi_can[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$res_ssi_can[token_no]'");
		   $sq_delete = mysql_query("delete from  ssi_cancellation where ssic_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$ssi_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$ssi_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$ssi_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    /// if form already exists i.e. if second task created from same form
		   if($ssi_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End SSI CANCELLATION
		 //// End SSI CANCELLATION
		 
		 // VAT AND CST ADDRESS CHANGE
if($r_search_form['task_name'] == 'VAT AND CST ADDRESS CHANGE')
		 {
		 mysql_select_db($from_db);
		 $vat_cst_address_change_new_id='';
		   $sq_vat_cst_address_change = mysql_query("select * from  vat_cst_address_change where vcac_no='$r_task_master[input_type_id]'");
		   while($res_vat_cst_address_change = mysql_fetch_assoc($sq_vat_cst_address_change))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_vat_cst_address_change[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_vat_cst_address_change1 = mysql_query("select vcac_no from  vat_cst_address_change");
				$vat_cst_address_change_new_id = mysql_num_rows($sq_vat_cst_address_change1) + 1;
				$vat_cst_address_change_new_id = 'VCAC'.$vat_cst_address_change_new_id;
				
				
		        mysql_query("insert into  vat_cst_address_change values('$vat_cst_address_change_new_id','$res_vat_cst_address_change[date]','$token_no','$res_vat_cst_address_change[name_of_the_firm]','$res_vat_cst_address_change[constitution]','$res_vat_cst_address_change[name_of_authorized_signatory]','$res_vat_cst_address_change[old_address_of_business_place1]','$res_vat_cst_address_change[old_address_of_business_place2]','$res_vat_cst_address_change[old_address_of_business_place3]','$res_vat_cst_address_change[old_address_of_business_place4]','$res_vat_cst_address_change[old_city]','$res_vat_cst_address_change[old_pincode]','$res_vat_cst_address_change[old_state]','$res_vat_cst_address_change[new_address_of_business_place1]','$res_vat_cst_address_change[new_address_of_business_place2]','$res_vat_cst_address_change[new_address_of_business_place3]','$res_vat_cst_address_change[new_address_of_business_place4]','$res_vat_cst_address_change[new_city]','$res_vat_cst_address_change[new_pincode]','$res_vat_cst_address_change[new_state]','$res_vat_cst_address_change[electricity_bill_owned_b]','$res_vat_cst_address_change[muncipal_tax_reciept_owned_b]','$res_vat_cst_address_change[other_owned_b]','$res_vat_cst_address_change[txt_other_owned_b]','$res_vat_cst_address_change[electricity_bill_rented_b]','$res_vat_cst_address_change[muncipal_tax_reciept_rented_b]','$res_vat_cst_address_change[certificate_rented_b]','$res_vat_cst_address_change[other_rented_b]','$res_vat_cst_address_change[txt_other_rented_b]','$res_vat_cst_address_change[pan]','$res_vat_cst_address_change[pan_number]','$res_vat_cst_address_change[shop_act_license]','$res_vat_cst_address_change[letter]','$res_vat_cst_address_change[estimated_charges]','$res_vat_cst_address_change[prepared_by]','$res_vat_cst_address_change[work_done_by]','$res_vat_cst_address_change[pan_no]','$res_vat_cst_address_change[year]','$res_vat_cst_address_change[cust_code]','$res_vat_cst_address_change[vat_tin]','$res_vat_cst_address_change[amount_recived]','$res_vat_cst_address_change[balance_amount]','$res_vat_cst_address_change[remaining_amount]','$res_vat_cst_address_change[shop_act_lic]','$res_vat_cst_address_change[noc]','$res_vat_cst_address_change[generic_status]','$res_vat_cst_address_change[form_status]')");
				
				mysql_query("insert into forms_token values('vat_cst_address_change',	'vcac_no',	'$vat_cst_address_change_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$vat_cst_address_change_new_id', 'VAT AND CST ADDRESS CHANGE', '$res_vat_cst_address_change[year]', '$res_vat_cst_address_change[cust_code]', 'form')");
				
			///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$res_vat_cst_address_change[token_no]'");
		   $sq_delete = mysql_query("delete from  vat_cst_address_change where vcac_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$vat_cst_address_change_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$vat_cst_address_change_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$vat_cst_address_change_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");	
		   }
		    /// if form already exists i.e. if second task created from same form
		   if($vat_cst_address_change_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End VAT AND CST ADDRESS CHANGE
		 //// End VAT AND CST ADDRESS CHANGE
		 
		 // VAT AND CST CANCELLATION
if($r_search_form['task_name'] == 'VAT AND CST CANCELLATION')
		 {
		 $vat_cst_cancellation_new_id='';
		   $sq_vat_cst_cancellation = mysql_query("select * from  vat_cst_cancellation where vcc_no='$r_task_master[input_type_id]'");
		   while($res_vat_cst_cancellation = mysql_fetch_assoc($sq_vat_cst_cancellation))
		   {
		   
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_vat_cst_cancellation[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_vat_cst_cancellation1 = mysql_query("select vcc_no from  vat_cst_cancellation");
				$vat_cst_cancellation_new_id = mysql_num_rows($sq_vat_cst_cancellation1) + 1;
				$vat_cst_cancellation_new_id = 'VCC'.$vat_cst_cancellation_new_id;
				
				
		        mysql_query("insert into  vat_cst_cancellation values('$vat_cst_cancellation_new_id','$res_vat_cst_cancellation[date]','$token_no','$res_vat_cst_cancellation[name_firm]','$res_vat_cst_cancellation[radio_constitution]','$res_vat_cst_cancellation[name_authorised_signatory]','$res_vat_cst_cancellation[address_of_business_place1]','$res_vat_cst_cancellation[address_of_business_place2]','$res_vat_cst_cancellation[address_of_business_place3]','$res_vat_cst_cancellation[address_of_business_place4]','$res_vat_cst_cancellation[city]','$res_vat_cst_cancellation[state]','$res_vat_cst_cancellation[pincode]','$res_vat_cst_cancellation[letterhead_stamp]','$res_vat_cst_cancellation[cancellation_shop_license]','$res_vat_cst_cancellation[original_vat_cst_certi]','$res_vat_cst_cancellation[diss_partnership_firm]','$res_vat_cst_cancellation[last_return_challan]','$res_vat_cst_cancellation[form103]','$res_vat_cst_cancellation[estimated_charges]','$res_vat_cst_cancellation[prepared_by]','$res_vat_cst_cancellation[work_done_by]','$res_vat_cst_cancellation[intime]','$res_vat_cst_cancellation[cust_code]','$res_vat_cst_cancellation[year]','$res_vat_cst_cancellation[generic_status]','$res_vat_cst_cancellation[form_status]','$res_vat_cst_cancellation[pan_no]')");
				
				mysql_query("insert into forms_token values('vat_cst_cancellation',	'vcc_no',	'$vat_cst_cancellation_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$vat_cst_cancellation_new_id', 'VAT AND CST CANCELLATION', '$res_vat_cst_cancellation[year]', '$res_vat_cst_cancellation[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$res_vat_cst_cancellation[token_no]'");
		   $sq_delete = mysql_query("delete from  vat_cst_cancellation where vcc_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$vat_cst_cancellation_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$vat_cst_cancellation_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$vat_cst_cancellation_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    /// if form already exists i.e. if second task created from same form
		   if($vat_cst_cancellation_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End VAT AND CST CANCELLATION
		 ///End VAT AND CST CANCELLATION
		 	 
			 
		 // VAT AND CST CLEARENCE CERTIFICATE
if($r_search_form['task_name'] == 'VAT AND CST CLEARENCE CERTIFICATE')
		 {
		 mysql_select_db($from_db);
		 $vat_cst_clearence_certificate_new_id='';
		   $sq_vat_cst_clearence_certificate = mysql_query("select * from  vat_cst_clearence_certificate where vccc_no='$r_task_master[input_type_id]'");
		   while($res_vat_cst_clearence_certificate = mysql_fetch_assoc($sq_vat_cst_clearence_certificate))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_vat_cst_clearence_certificate[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_vat_cst_clearence_certificate1 = mysql_query("select vccc_no from  vat_cst_clearence_certificate");
				$vat_cst_clearence_certificate_new_id = mysql_num_rows($sq_vat_cst_clearence_certificate1) + 1;
				$vat_cst_clearence_certificate_new_id = 'VCCC'.$vat_cst_clearence_certificate_new_id;
				
				
		        mysql_query("insert into  vat_cst_clearence_certificate values('$vat_cst_clearence_certificate_new_id','$res_vat_cst_clearence_certificate[date]','$token_no','$res_vat_cst_clearence_certificate[name_of_the_firm]','$res_vat_cst_clearence_certificate[constitution]','$res_vat_cst_clearence_certificate[name_of_authorized_signatory]','$res_vat_cst_clearence_certificate[fees]','$res_vat_cst_clearence_certificate[amount_recived]','$res_vat_cst_clearence_certificate[balance_amount]','$res_vat_cst_clearence_certificate[remaining_amount]','$res_vat_cst_clearence_certificate[period_clearance_certi_start]','$res_vat_cst_clearence_certificate[period_clearance_certi_end]','$res_vat_cst_clearence_certificate[vat_cst_return_challan]','$res_vat_cst_clearence_certificate[vat_paid_challan]','$res_vat_cst_clearence_certificate[profession_tax_challan]','$res_vat_cst_clearence_certificate[vast_clearance_certificate]','$res_vat_cst_clearence_certificate[txt_vast_clearance_certificate]','$res_vat_cst_clearence_certificate[estimated_charges]','$res_vat_cst_clearence_certificate[prepared_by]','$res_vat_cst_clearence_certificate[work_done_by]','$res_vat_cst_clearence_certificate[cust_code]','$res_vat_cst_clearence_certificate[year]','$res_vat_cst_clearence_certificate[generic_status]','$res_vat_cst_clearence_certificate[form_status]','$res_vat_cst_clearence_certificate[pan_no]','$res_vat_cst_clearence_certificate[intime]')");
				
				mysql_query("insert into forms_token values('vat_cst_clearence_certificate',	'vccc_no',	'$vat_cst_clearence_certificate_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$vat_cst_clearence_certificate_new_id', 'VAT AND CST CLEARENCE CERTIFICATE', '$res_vat_cst_clearence_certificate[year]', '$res_vat_cst_clearence_certificate[cust_code]', 'form')");
				
			///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$res_vat_cst_clearence_certificate[token_no]'");
		   $sq_delete = mysql_query("delete from  vat_cst_clearence_certificate where vccc_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$vat_cst_clearence_certificate_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$vat_cst_clearence_certificate_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$vat_cst_clearence_certificate_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");	
		   }
		    
			/// if form already exists i.e. if second task created from same form
		   if($vat_cst_clearence_certificate_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End VAT AND CST CLEARENCE CERTIFICATE








// VAT ASSESSMENT
if($r_search_form['task_name'] == 'VAT ASSESSMENT')
		 {
		 mysql_select_db($from_db);
		 $vat_assessment_new_id='';
		   $sq_vat_assessment = mysql_query("select * from  vat_assessment where va_no='$r_task_master[input_type_id]'");
		   while($res_vat_assessment = mysql_fetch_assoc($sq_vat_assessment))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_vat_assessment[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_vat_assessment1 = mysql_query("select va_no from  vat_assessment");
				$vat_assessment_new_id = mysql_num_rows($sq_vat_assessment1) + 1;
				$vat_assessment_new_id = 'VA'.$vat_assessment_new_id;
				
				
		        mysql_query("insert into  vat_assessment values('$vat_assessment_new_id','$res_vat_assessment[date]','$token_no','$res_vat_assessment[name_of_the_firm]','$res_vat_assessment[rd_constitution]','$res_vat_assessment[name_of_authorized_signatory]','$res_vat_assessment[address_of_business_place1]','$res_vat_assessment[address_of_business_place2]','$res_vat_assessment[address_of_business_place3]','$res_vat_assessment[address_of_business_place4]','$res_vat_assessment[city]','$res_vat_assessment[state]','$res_vat_assessment[pincode]','$res_vat_assessment[period1]','$res_vat_assessment[period2]','$res_vat_assessment[compute_vat_cst]','$res_vat_assessment[compute_vat_cst_amount]','$res_vat_assessment[put_flag_tag_asset_purchases_sales]','$res_vat_assessment[estimated_charges]','$res_vat_assessment[rd_are_there_any_extra_ordinary_acti]','$res_vat_assessment[are_there_any_extra_ordinary_acti_text]','$res_vat_assessment[rd_is_there_any_asset_sales]','$res_vat_assessment[is_there_any_asset_sales_text]','$res_vat_assessment[rd_whether_any_deposit]','$res_vat_assessment[rd_letter_authority_form709]','$res_vat_assessment[rd_profession_tax_paid_challan]','$res_vat_assessment[rd_copy_balace_sheet]','$res_vat_assessment[any_other_information]','$res_vat_assessment[bill_no]','$res_vat_assessment[bill_date]','$res_vat_assessment[amount]','$res_vat_assessment[prepared_by]','$res_vat_assessment[work_done_by]','$res_vat_assessment[challan_of_rs_2500]','$res_vat_assessment[pan_number]','$res_vat_assessment[year]','$res_vat_assessment[cust_code]','$res_vat_assessment[c_form]','$res_vat_assessment[h_form]','$res_vat_assessment[export_sales_bils]','$res_vat_assessment[vat_applicable]','$res_vat_assessment[vat_audit_report_submidtted]','$res_vat_assessment[signed_vat_audit_report]','$res_vat_assessment[vat_cst_returns_revised]','$res_vat_assessment[j1_j2_returns_revised]','$res_vat_assessment[vat_challans_include_tds_certificates]','$res_vat_assessment[purchase_order]','$res_vat_assessment[cancelled_cheque]','$res_vat_assessment[suppliers_ledger_account]','$res_vat_assessment[payment_pending_from_client]','$res_vat_assessment[labour_bills]','$res_vat_assessment[scrap_sale]','$res_vat_assessment[scrap_sale_bill]','$res_vat_assessment[tds_on_scrap_sale]','$res_vat_assessment[balance_amount]','$res_vat_assessment[scrap_amount]','$res_vat_assessment[tds_scrap_amount]','$res_vat_assessment[generic_status]','$res_vat_assessment[form_status]')");
				
				mysql_query("insert into forms_token values('vat_assessment',	'va_no',	'$vat_assessment_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$vat_assessment_new_id', 'VAT ASSESSMENT', '$res_vat_assessment[year]', '$res_vat_assessment[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$res_vat_assessment[token_no]'");
		   $sq_delete = mysql_query("delete from  vat_assessment where va_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$vat_assessment_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$vat_assessment_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$vat_assessment_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    /// if form already exists i.e. if second task created from same form
		   if($vat_assessment_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }// End VAT ASSESSMENT
		 
		 
		 
		 
		 
		 // CHITFUND REGISTRATION
if($r_search_form['task_name'] == 'CHITFUND REGISTRATION')
		 {
		 $chitfund_regi_new_id='';
		 mysql_select_db($from_db);
		   $sq_chitfund_registration = mysql_query("select * from  chitfund_registration where cr_no='$r_task_master[input_type_id]'");
		   while($res_chitfund_registration = mysql_fetch_assoc($sq_chitfund_registration))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_chitfund_registration[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_chitfund_registration1 = mysql_query("select cr_no from  chitfund_registration");
				$chitfund_regi_new_id = mysql_num_rows($sq_chitfund_registration1) + 1;
				$chitfund_regi_new_id = 'CR'.$chitfund_regi_new_id;
				
				
		        mysql_query("insert into  chitfund_registration values('$chitfund_regi_new_id','$res_chitfund_registration[date]','$token_no','$res_chitfund_registration[cr_no]','$res_chitfund_registration[date]','$res_chitfund_registration[token_no]','$res_chitfund_registration[name_of_the_firm]','$res_chitfund_registration[constitution]','$res_chitfund_registration[name_of_authorized_signatory]','$res_chitfund_registration[address_of_business_place1]','$res_chitfund_registration[address_of_business_place2]','$res_chitfund_registration[address_of_business_place3]','$res_chitfund_registration[address_of_business_place4]','$res_chitfund_registration[city]','$res_chitfund_registration[state]','$res_chitfund_registration[pin_code]','$res_chitfund_registration[electricity_bill_owned_b]','$res_chitfund_registration[muncipal_tax_reciept_owned_b]','$res_chitfund_registration[passport_owned_b]','$res_chitfund_registration[driving_license_owned_b]','$res_chitfund_registration[election_card_owned_b]','$res_chitfund_registration[other_owned_b]','$res_chitfund_registration[txt_other_owned_b]','$res_chitfund_registration[electricity_bill_rented_b]','$res_chitfund_registration[muncipal_tax_reciept_rented_b]','$res_chitfund_registration[certificate_rented_b]','$res_chitfund_registration[other_rented_b]','$res_chitfund_registration[txt_other_rented_b]','$res_chitfund_registration[electricity_bill_owned_r]','$res_chitfund_registration[muncipal_tax_reciept_owned_r]','$res_chitfund_registration[passport_owned_r]','$res_chitfund_registration[driving_license_owned_r]','$res_chitfund_registration[election_card_owned_r]','$res_chitfund_registration[other_owned_r]','$res_chitfund_registration[txt_other_owned_r]','$res_chitfund_registration[electricity_bill_rented_r]','$res_chitfund_registration[muncipal_tax_reciept_rented_r]','$res_chitfund_registration[certificate_rented_r]','$res_chitfund_registration[other_rented_r]','$res_chitfund_registration[txt_other_rented_r]','$res_chitfund_registration[date_of_commencement]','$res_chitfund_registration[estimated_charges]','$res_chitfund_registration[shop_act_license]','$res_chitfund_registration[grampanchayat_noc]','$res_chitfund_registration[pan]','$res_chitfund_registration[pan_of_owner_premisis]','$res_chitfund_registration[place_of_business]','$res_chitfund_registration[place_of_business_text]','$res_chitfund_registration[name_of_bank]','$res_chitfund_registration[branch]','$res_chitfund_registration[account_number]','$res_chitfund_registration[micr_code]','$res_chitfund_registration[profession_tax_certificats]','$res_chitfund_registration[company_letter_head]','$res_chitfund_registration[photo]','$res_chitfund_registration[profession_tax_no]','$res_chitfund_registration[partnership_deed]','$res_chitfund_registration[memorandum_and_articles_of_association]','$res_chitfund_registration[covering_letter]','$res_chitfund_registration[prepared_by]','$res_chitfund_registration[work_done_by]','$res_chitfund_registration[cust_code]','$res_chitfund_registration[year]','$res_chitfund_registration[pan_number]','$res_chitfund_registration[form_status]','$res_chitfund_registration[generic_status]')");
				
				mysql_query("insert into forms_token values('chitfund_registration',	'cr_no',	'$chitfund_regi_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$chitfund_regi_new_id', 'CHITFUND REGISTRATION', '$res_chitfund_registration[year]', '$res_chitfund_registration[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$res_chitfund_registration[token_no]'");
		   $sq_delete = mysql_query("delete from  chitfund_registration where cr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$chitfund_regi_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$chitfund_regi_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$chitfund_regi_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		 
		   }
		   /// if form already exists i.e. if second task created from same form
		   if($chitfund_regi_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		  }// End CHITFUND REGISTRATION
		////// End CHITFUND REGISTRATION

// E-TDS REURNS Filling
if($r_search_form['task_name'] == 'E-TDS REURNS Filling')
		 {
		 $etds_filing_new_id='';
		 mysql_select_db($from_db);
		   $sq_etds_filing = mysql_query("select * from  e_tds_filing where etf_no='$r_task_master[input_type_id]'");
		   while($res_etds_filing = mysql_fetch_assoc($sq_etds_filing))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_etds_filing[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_etds_filing1 = mysql_query("select etf_no from  e_tds_filing");
				$etds_filing_new_id = mysql_num_rows($sq_etds_filing1) + 1;
				$etds_filing_new_id = 'ETF'.$etds_filing_new_id;
				
				
		        mysql_query("insert into  e_tds_filing values('$etds_filing_new_id','$res_etds_filing[date]','$token_no','$res_etds_filing[name_of_the_firm]','$res_etds_filing[tan_no]','$res_etds_filing[address1]','$res_etds_filing[address2]','$res_etds_filing[address3]','$res_etds_filing[address4]','$res_etds_filing[city]','$res_etds_filing[state]','$res_etds_filing[pincode]','$res_etds_filing[pan_no]','$res_etds_filing[year]','$res_etds_filing[cust_code]','$res_etds_filing[type_of_return]','$res_etds_filing[information_about_return]','$res_etds_filing[rate_of_tds_contractors]','$res_etds_filing[amount_paid_contractors]','$res_etds_filing[amount_deducted_as_tds_contractors]','$res_etds_filing[rate_of_tds_interest]','$res_etds_filing[amount_paid_interest]','$res_etds_filing[amount_deducted_as_tds_interest]','$res_etds_filing[rate_of_tds_commission_brokerage]','$res_etds_filing[amount_paid_commission_brokerage]','$res_etds_filing[amount_deducted_as_tds_commission_brokerage]','$res_etds_filing[rate_of_tds_professional_fess]','$res_etds_filing[amount_paid_professional_fess]','$res_etds_filing[amount_deducted_as_tds_professional_fess]','$res_etds_filing[rate_of_tds_rent]','$res_etds_filing[amount_paid_rent]','$res_etds_filing[amount_deducted_as_tds_rent]','$res_etds_filing[rate_of_tds_salary]','$res_etds_filing[amount_paid_salary]','$res_etds_filing[amount_deducted_as_tds_salary]','$res_etds_filing[rate_of_tds_other]','$res_etds_filing[amount_paid_other]','$res_etds_filing[amount_deducted_as_tds_other]','$res_etds_filing[details_of_tds_payment_made]','$res_etds_filing[bank_name]','$res_etds_filing[account_no]','$res_etds_filing[estimated_charges]','$res_etds_filing[bill_no]','$res_etds_filing[bill_date]','$res_etds_filing[amount]','$res_etds_filing[prepared_by]','$res_etds_filing[work_done_by]','$res_etds_filing[approved_by]','$res_etds_filing[generic_status]','$res_etds_filing[form_status]','$res_etds_filing[total_rate_of_tds]','$res_etds_filing[total_amount_paid]','$res_etds_filing[total_amount_deducted_as_tds]','$res_etds_filing[branch_of_bank]','$res_etds_filing[amount_of_cheque]')");
				
				mysql_query("insert into forms_token values('e_tds_filing',	'etf_no',	'$etds_filing_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$etds_filing_new_id', 'E-TDS REURNS Filling', '$res_etds_filing[year]', '$res_etds_filing[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$res_etds_filing[token_no]'");
		   $sq_delete = mysql_query("delete from  e_tds_filing where etf_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$etds_filing_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$etds_filing_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		     mysql_select_db($to_db);
			 
		     mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$etds_filing_new_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
			 
			  mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		   
		   /// if form already exists i.e. if second task created from same form
		   if($etds_filing_new_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		    
		 }// End E-TDS REURNS Filling
		 ////End E-TDS REURNS Filling
		 

	  
	  ///////// For will
	  
	  if($r_search_form['task_name'] == 'WILL')
		 {
		 mysql_select_db($from_db);
		 $will_no = '';
		   $sq_will1 = mysql_query("select * from will where will_no='$r_task_master[input_type_id]'");
		   while($r_will1 = mysql_fetch_assoc($sq_will1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_will1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_will2 = mysql_query("select will_no from will");
				$will_no = mysql_num_rows($sq_will2) + 1;
				$will_no = 'W'.$will_no;
				
				
				
		        mysql_query("insert into will values('$will_no',	'$r_will1[date]',	'$token_no',	'$r_will1[name_of_the_person_making_will]',	'$r_will1[age_of_will_making_person]',	'$r_will1[residential_address]',	'$r_will1[residential_address2]',	'$r_will1[residential_address3]',	'$r_will1[residential_address4]',	'$r_will1[city]',	'$r_will1[state]',	'$r_will1[pin_code]',	'$r_will1[reason_for_making_will]',	'$r_will1[details_of_loan]',	'$r_will1[nomination_made_on_assets_and_investments]',	'$r_will1[if_yes_nomination]',	'$r_will1[medical_certificate_from_doctor]',	'$r_will1[estimated_charges]',	'$r_will1[details_cash_in_hand]',	'$r_will1[previous_will_is_made]',	'$r_will1[why_changes_required]',	'$r_will1[executor_of_will]',	'$r_will1[custody_of_will]',	'$r_will1[bill_no]',	'$r_will1[bill_date]',	'$r_will1[amount]',	'$r_will1[prepared_by]',	'$r_will1[work_done_by]',	'$r_will1[approved_by]',	'$r_will1[cust_code]',	'$r_will1[year]',	'$r_will1[pan_number]',	'$r_will1[generic_status]',	'$r_will1[form_status]')");
				
				mysql_query("insert into forms_token values('will',	'will_no',	'$will_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$will_no', 'WILL', '$r_will1[year]', '$r_will1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_will3 = mysql_query("select * from will_assets where will_no='$r_task_master[input_type_id]'");
				while($r_will3 = mysql_fetch_assoc($sq_will3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into will_assets values('$will_no',	'$r_will3[sir_no]',	'$r_will3[name_of_assets]',	'$r_will3[closing_book_value]',	'$r_will3[market_value]',	'$r_will3[name_of_nominee]',	'$r_will3[benficiery_transferred]',	'$r_will3[relation_with_benficiery]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_will4 = mysql_query("select * from will_bank_details where will_no='$r_task_master[input_type_id]'");
				while($r_will4 = mysql_fetch_assoc($sq_will4))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into will_bank_details values('$will_no',	'$r_will4[sr_no]',	'$r_will4[name_of_bank]',	'$r_will4[bank_account_no]',	'$r_will4[amount]',	'$r_will4[nominee]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_will5 = mysql_query("select * from will_liability where will_no='$r_task_master[input_type_id]'");
				while($r_will5 = mysql_fetch_assoc($sq_will5))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into will_liability values('$will_no',	'$r_will5[sr_no]',	'$r_will5[name_of_liability]',	'$r_will5[closing_book_value]',	'$r_will5[market_value]',	'$r_will5[name_of_nominee]',	'$r_will5[benficiery_transferred]',	'$r_will5[relation_with_benficiery]')");
				}
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_will1[token_no]'");
		   $sq_delete = mysql_query("delete from will where will_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$will_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$will_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$will_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
				
		   }
		    
		   /// if form already exists i.e. if second task created from same form
		   if($will_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }
	  //// End of Will
	  
	  ///// For Gift Deed
	  	  if($r_search_form['task_name'] == 'GIFT DEED')
		 {
		 mysql_select_db($from_db);
		 $gd_no='';
		   $sq_gd1 = mysql_query("select * from gift_deed where gd_no='$r_task_master[input_type_id]'");
		   while($r_gd1 = mysql_fetch_assoc($sq_gd1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_gd1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_gd2 = mysql_query("select gd_no from gift_deed");
				$gd_no = mysql_num_rows($sq_gd2) + 1;
				$gd_no = 'GD'.$gd_no;
				
				
				
		        mysql_query("insert into gift_deed values('$gd_no',	'$r_gd1[date]',	'$token_no',	'$r_gd1[name_of_the_person_giving_gift]',	'$r_gd1[age_of_person_giving_gift]',	'$r_gd1[residential_address]',	'$r_gd1[residential_address2]',	'$r_gd1[residential_address3]',	'$r_gd1[residential_address4]',	'$r_gd1[city]',	'$r_gd1[state]',	'$r_gd1[pin_code]',	'$r_gd1[reason_for_gift]',	'$r_gd1[ownership_and_possession_of_the_property]',	'$r_gd1[stamp_paper]',	'$r_gd1[witness1]',	'$r_gd1[witness2]',	'$r_gd1[gift_deed_registered]',	'$r_gd1[estimated_charges]',	'$r_gd1[bill_no]',	'$r_gd1[bill_date]',	'$r_gd1[amount]',	'$r_gd1[prepared_by]',	'$r_gd1[work_done_by]',	'$r_gd1[approved_by]',	'$r_gd1[cust_code]',	'$r_gd1[year]',	'$r_gd1[pan_number]',	'$r_gd1[generic_status]',	'$r_gd1[form_status]',	'$r_gd1[ownership_and_possession_gift]')");
				
				mysql_query("insert into forms_token values('gift_deed',	'gd_no',	'$gd_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$gd_no', 'GIFT DEED', '$r_gd1[year]', '$r_gd1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_gd3 = mysql_query("select * from gift_deed_details where gd_no='$r_task_master[input_type_id]'");
				while($r_gd3 = mysql_fetch_assoc($sq_gd3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into gift_deed_details values('$gd_no',	'$r_gd3[sr_no]',	'$r_gd3[gift_to_be_given]',	'$r_gd3[details]',	'$r_gd3[movable_inmovable]',	'$r_gd3[category]',	'$r_gd3[approx_value]',	'$r_gd3[valued_by]',	'$r_gd3[beneficiery_to_whom_gift_is_given]',	'$r_gd3[relation_with_beneficiery]')");
				}
				
				  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_gd1[token_no]'");
		   $sq_delete = mysql_query("delete from gift_deed where gd_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$gd_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$gd_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$gd_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
			
		   }
		  /// if form already exists i.e. if second task created from same form
		   if($gd_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }
	  ///// End Gift Deed
	  
	  
	  //////// For Receipt and payment
	  
	  if($r_search_form['task_name'] == 'RECEIPT AND PAYMENT')
		 {
		 mysql_select_db($from_db);
		 $tpr_no = '';
		   $sq_tpr1 = mysql_query("select * from tax_payment_register where tpr_no='$r_task_master[input_type_id]'");
		   while($r_tpr1 = mysql_fetch_assoc($sq_tpr1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_tpr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_tpr2 = mysql_query("select tpr_no from tax_payment_register");
				$tpr_no = mysql_num_rows($sq_tpr2) + 1;
				$tpr_no = 'TPR'.$tpr_no;
				
				
				
		        mysql_query("insert into tax_payment_register values('$tpr_no',	'$r_tpr1[date]',	'$token_no',	'$r_tpr1[payment_details]',	'$r_tpr1[cin_no]',	'$r_tpr1[period]',	'$r_tpr1[period_to]',	'$r_tpr1[name_client]',	'$r_tpr1[company]',	'$r_tpr1[pan_number]',	'$r_tpr1[year]',	'$r_tpr1[cust_code]',	'$r_tpr1[income_tax]',	'$r_tpr1[vat]',	'$r_tpr1[service_tax]',	'$r_tpr1[tds]',	'$r_tpr1[prof_tax]',	'$r_tpr1[interest]',	'$r_tpr1[e_payment_charges]',	'$r_tpr1[fees_other]',	'$r_tpr1[total]',	'$r_tpr1[cheque_number]',	'$r_tpr1[cheque_date]',	'$r_tpr1[bank]',	'$r_tpr1[branch]',	'$r_tpr1[receiver]',	'$r_tpr1[attended_by]',	'$r_tpr1[authorised_by]',	'$r_tpr1[generic_status]',	'$r_tpr1[form_status]',	'$r_tpr1[grand_total]',	'$r_tpr1[payment_total]',	'$r_tpr1[net_amount]')");
				
				mysql_query("insert into forms_token values('tax_payment_register',	'tpr_no',	'$tpr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$tpr_no', 'RECEIPT AND PAYMENT', '$r_tpr1[year]', '$r_tpr1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_tpr3 = mysql_query("select * from tax_payment_details where reciept_no='$r_task_master[input_type_id]'");
				while($r_tpr3 = mysql_fetch_assoc($sq_tpr3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into tax_payment_details values('$tpr_no', '$r_tpr3[sir_no]',	'$r_tpr3[task_name]',	'$r_tpr3[period_from]',	'$r_tpr3[period_to]',	'$r_tpr3[task_amount]',	'$r_tpr3[interst_amount]',	'$r_tpr3[e_payment]',	'$r_tpr3[fees]',	'$r_tpr3[misc]',	'$r_tpr3[total]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_tpr4 = mysql_query("select * from tax_payment_amount_details where tpr_no='$r_task_master[input_type_id]'");
				while($r_tpr4 = mysql_fetch_assoc($sq_tpr4))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into tax_payment_amount_details values('$tpr_no', '$r_tpr4[sr_no]',	'$r_tpr4[task_name]',	'$r_tpr4[from_period_payment]',	'$r_tpr4[to_period_payment]',	'$r_tpr4[payment_amount]',	'$r_tpr4[payment_interest_amount]',	'$r_tpr4[total_payment_amount]',	'$r_tpr4[payment_date]',	'$r_tpr4[cin_number]')");
				}
			  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_tpr1[token_no]'");
		   $sq_delete = mysql_query("delete from tax_payment_register where tpr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$tpr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$tpr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$tpr_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");	
				
			
		   }
		   
		   /// if form already exists i.e. if second task created from same form
		   if($tpr_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		  
		 }
	  ///////// End Receipt and payment
	  
	   //////// VAT CST Registration
	  
	  if($r_search_form['task_name'] == 'VAT AND CST REGISTRATION')
		 {
		 mysql_select_db($from_db);
		 $vct_no = '';
		   $sq_vct1 = mysql_query("select * from vat_cst_registration where vct_no='$r_task_master[input_type_id]'");
		   while($r_vct1 = mysql_fetch_assoc($sq_vct1))
		   {
		   mysql_select_db($from_db);		   
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_vct1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_vct2 = mysql_query("select vct_no from vat_cst_registration");
				$vct_no = mysql_num_rows($sq_vct2) + 1;
				$vct_no = 'VCT'.$vct_no;
				
				
				
		        mysql_query("insert into vat_cst_registration values('$vct_no', '$r_vct1[date]',	'$token_no',	'$r_vct1[name_of_the_firm]',	'$r_vct1[penalty]',	'$r_vct1[constitution]',	'$r_vct1[name_of_authorized_signatory]',	'$r_vct1[address_of_business_place1]',	'$r_vct1[address_of_business_place2]', '$r_vct1[address_of_business_place3]',	'$r_vct1[address_of_business_place4]',	'$r_vct1[city]',	'$r_vct1[state]',	'$r_vct1[pin_code]',	'$r_vct1[electricity_bill_owned_b]',	'$r_vct1[muncipal_tax_reciept_owned_b]',	'$r_vct1[passport_owned_b]',	'$r_vct1[driving_license_owned_b]',	'$r_vct1[other_owned_b]',	'$r_vct1[txt_other_owned_b]',	'$r_vct1[electricity_bill_rented_b]',	'$r_vct1[muncipal_tax_reciept_rented_b]',	'$r_vct1[certificate_rented_b]',	'$r_vct1[other_rented_b]',	'$r_vct1[txt_other_rented_b]',	'$r_vct1[electricity_bill_owned_r]',	'$r_vct1[muncipal_tax_reciept_owned_r]',	'$r_vct1[passport_owned_r]',	'$r_vct1[driving_license_owned_r]',	'$r_vct1[election_card_owned_r]',	'$r_vct1[other_owned_r]',	'$r_vct1[txt_other_owned_r]',	'$r_vct1[electricity_bill_rented_r]',	'$r_vct1[muncipal_tax_reciept_rented_r]',	'$r_vct1[certificate_rented_r]',	'$r_vct1[other_rented_r]',	'$r_vct1[txt_other_rented_r]',	'$r_vct1[date_of_commencement]',	'$r_vct1[estimated_charges]',	'$r_vct1[shop_act_license]',	'$r_vct1[grampanchayat_noc]',	'$r_vct1[pan]',	'$r_vct1[pan_number]',	'$r_vct1[pan_of_premisis]',	'$r_vct1[premisis_pan_number]',	'$r_vct1[additional_place_of_business]',	'$r_vct1[place_name]',	'$r_vct1[name_of_bank]',	'$r_vct1[branch]',	'$r_vct1[account_number]',	'$r_vct1[micr_code]',	'$r_vct1[type_of_registration]',	'$r_vct1[exceeding_turnover]',	'$r_vct1[sale_purchase_bill]',	'$r_vct1[photo]',	'$r_vct1[partnership_deed]',	'$r_vct1[memorandum_and_articles_of_association]',	'$r_vct1[profession_tax_no]',	'$r_vct1[prepared_by]',	'$r_vct1[work_done_by]',	'$r_vct1[type_of_constitution]',	'$r_vct1[status_of_signatory]',	'$r_vct1[comosition]',	'$r_vct1[comosition_payble]',	'$r_vct1[chnage_in_constitution]',	'$r_vct1[cmb_chnage_in_constitution]',	'$r_vct1[part_transfer_of_business]',	'$r_vct1[cmb_part_transfer_of_business]',	'$r_vct1[full_transfer_of_business]',	'$r_vct1[cmb_full_transfer_of_business]',	'$r_vct1[voluntary_registration]',	'$r_vct1[name_of_introducing_dealer]',	'$r_vct1[tin_of_introducing_dealer_under_act]',	'$r_vct1[date_of_effect_which]',	'$r_vct1[exceeding_turnover_limit]',	'$r_vct1[main_nature]',	'$r_vct1[part_nature]',	'$r_vct1[cust_code]',	'$r_vct1[year]',	'$r_vct1[generic_status]',	'$r_vct1[form_status]',	'$r_vct1[owner_no_objection_certificate_business_place]',	'$r_vct1[owner_no_objection_certificate_address_place]',	'$r_vct1[chnage_in_constitution_with_effect_from]',	'$r_vct1[chnage_in_constitution_rc_no]',	'$r_vct1[part_transfer_of_business_tin]',	'$r_vct1[part_transfer_of_business_with_effect_from]',	'$r_vct1[full_transfer_of_business_with_effect]',	'$r_vct1[full_transfer_of_business_tin]')");
				
				mysql_query("insert into forms_token values('vat_cst_registration',	'vct_no',	'$vct_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$vct_no', 'VAT AND CST REGISTRATION', '$r_vct1[year]', '$r_vct1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_vct3 = mysql_query("select * from vat_cst_sales where vct_no='$r_task_master[input_type_id]'");
				while($r_vct3 = mysql_fetch_assoc($sq_vct3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into vat_cst_sales values('$vct_no', '$r_vct3[sr_no]',	'$r_vct3[date_of_sale]',	'$r_vct3[bill_no]',	'$r_vct3[name_and_address_of_the_vender]',	'$r_vct3[commodity]',	'$r_vct3[amount]')");
				}
				
				
				
				mysql_select_db($from_db);
				$sq_vct4 = mysql_query("select * from vat_cst_purchase where vct_no='$r_task_master[input_type_id]'");
				while($r_vct4 = mysql_fetch_assoc($sq_vct4))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into vat_cst_purchase values('$vct_no', '$r_vct4[sr_no]',	'$r_vct4[date_of_purchase]',	'$r_vct4[bill_no]',	'$r_vct4[name_and_address_of_vender]',	'$r_vct4[rc_no]',	'$r_vct4[commodity]',	'$r_vct4[amount]')");
				}
				
			  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_vct1[token_no]'");
		   $sq_delete = mysql_query("delete from vat_cst_registration where vct_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$vct_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$vct_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$vct_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
			
		   }
		   /// if form already exists i.e. if second task created from same form
		   if($vct_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		  
		 }
	  ///////// End vat cst registration
	  
	  
	  	   //////// For C Form
	  
	  if($r_search_form['task_name'] == 'C FORM')
		 {
		 mysql_select_db($from_db);
		 $cfr_no = '';
		   $sq_cfr1 = mysql_query("select * from c_form_register where cfr_no='$r_task_master[input_type_id]'");
		   while($r_cfr1 = mysql_fetch_assoc($sq_cfr1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_cfr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_cfr2 = mysql_query("select cfr_no from c_form_register");
				$cfr_no = mysql_num_rows($sq_cfr2) + 1;
				$cfr_no = 'CFR'.$cfr_no;
				
				
				
		        mysql_query("insert into c_form_register values('$cfr_no',	'$r_cfr1[date]',	'$token_no',	'$r_cfr1[name_of_the_firm]',	'$r_cfr1[rd_constitution]',	'$r_cfr1[name_of_authorized_signatory]',	'$r_cfr1[address_of_business_place1]',	'$r_cfr1[address_of_business_place2]',	'$r_cfr1[address_of_business_place3]',	'$r_cfr1[address_of_business_place4]',	'$r_cfr1[city]',	'$r_cfr1[state]',	'$r_cfr1[pincode]',	'$r_cfr1[pan_number]',	'$r_cfr1[year]',	'$r_cfr1[cust_code]',	'$r_cfr1[cms_purchases_bill]',	'$r_cfr1[shown_vat_return_Not_revised_return]',	'$r_cfr1[vat_challan_paid]',	'$r_cfr1[estimated_charges]',	'$r_cfr1[prepared_by]',	'$r_cfr1[work_done_by]',	'$r_cfr1[generic_status]',	'$r_cfr1[form_status]')");
				
				mysql_query("insert into forms_token values('c_form_register',	'cfr_no',	'$cfr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$cfr_no', 'C FORM', '$r_cfr1[year]', '$r_cfr1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_cfr3 = mysql_query("select * from cms_purchase_bill where cfr_no='$r_task_master[input_type_id]'");
				while($r_cfr3 = mysql_fetch_assoc($sq_cfr3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into cms_purchase_bill values('$cfr_no',	'$r_cfr3[name_of_the_form_issuing_dealer]',	'$r_cfr3[email_id]',	'$r_cfr3[cst_tin_no]',	'$r_cfr3[location_of_main_pob]',	'$r_cfr3[date_of_application]',	'$r_cfr3[mob_no]')");
				}
				
				
				
				mysql_select_db($from_db);
				$sq_cfr4 = mysql_query("select * from  cms_purchase_bill_lines where cfr_no='$r_task_master[input_type_id]'");
				while($r_cfr4 = mysql_fetch_assoc($sq_cfr4))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into  cms_purchase_bill_lines values('$cfr_no',	'$r_cfr4[sr_no]',	'$r_cfr4[form_type]',	'$r_cfr4[name_of_the_form_accepting_dealer]',	'$r_cfr4[cst_rc]',	'$r_cfr4[period_of_transaction_from]',	'$r_cfr4[period_of_transaction_to]',	'$r_cfr4[total_no_transaction]',	'$r_cfr4[total_value_of_transaction_including_tax]',	'$r_cfr4[description_of_goods]',	'$r_cfr4[email_id]',	'$r_cfr4[mob_no]')");
				}
				
			  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_cfr1[token_no]'");
		   $sq_delete = mysql_query("delete from c_form_register where cfr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$cfr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$cfr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$cfr_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
			
		   }
		   
		     /// if form already exists i.e. if second task created from same form
		   if($cfr_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		  
		 }
	  ///////// End C form
	  
	  
	  
	  
	  	   //////// For partnership dissolution
	  
	  if($r_search_form['task_name'] == 'PARTNERSHIP DISSOLUTION')
		 {
		 mysql_select_db($from_db);
		 $pd_no = '';
		   $sq_pd1 = mysql_query("select * from partnership_dissolution where pd_no='$r_task_master[input_type_id]'");
		   while($r_pd1 = mysql_fetch_assoc($sq_pd1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pd1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_pd2 = mysql_query("select pd_no from partnership_dissolution");
				$pd_no = mysql_num_rows($sq_pd2) + 1;
				$pd_no = 'PD'.$pd_no;
				
				
				
		        mysql_query("insert into partnership_dissolution values('$pd_no',	'$r_pd1[date]',	'$token_no',	'$r_pd1[name_partnership_firm]',	'$r_pd1[date_diss]',	'$r_pd1[reasion_diss]',	'$r_pd1[detail_of_diss]',	'$r_pd1[rdb_firm_regi]',	'$r_pd1[obtain_ori_partnership_deed]',	'$r_pd1[address_firm1]',	'$r_pd1[address_firm2]',	'$r_pd1[address_firm3]',	'$r_pd1[address_firm4]',	'$r_pd1[city]',	'$r_pd1[state]',	'$r_pd1[pincode]',	'$r_pd1[pro_sharing_ratio]',	'$r_pd1[signed_all_partners]',	'$r_pd1[estimated_charges]',	'$r_pd1[prepared_by]',	'$r_pd1[work_done_by]',	'$r_pd1[cust_code]',	'$r_pd1[year]',	'$r_pd1[upload_file]',	'$r_pd1[pan_number]',	'$r_pd1[generic_status]',	'$r_pd1[form_status]')");
				
				mysql_query("insert into forms_token values('partnership_dissolution',	'pd_no',	'$pd_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$pd_no', 'PARTNERSHIP DISSOLUTION', '$r_pd1[year]', '$r_pd1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_pd3 = mysql_query("select * from partnership_dissolution_assets where pd_no='$r_task_master[input_type_id]'");
				while($r_pd3 = mysql_fetch_assoc($sq_pd3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into partnership_dissolution_assets values('$pd_no',	'$r_pd3[sr_no]',	'$r_pd3[name_of_assets]',	'$r_pd3[book_value]',	'$r_pd3[market_value]',	'$r_pd3[mode_of_distribution]')");
				}
				
				
				
				mysql_select_db($from_db);
				$sq_pd4 = mysql_query("select * from  partnership_dissolution_liabilities where pd_no='$r_task_master[input_type_id]'");
				while($r_pd4 = mysql_fetch_assoc($sq_pd4))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into  partnership_dissolution_liabilities values('$pd_no',	'$r_pd4[sr_no]',	'$r_pd4[name_of_liabilities]',	'$r_pd4[book_value]',	'$r_pd4[market_value]',	'$r_pd4[mode_of_distribution]')");
				}
				
			 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_pd1[token_no]'");
		   $sq_delete = mysql_query("delete from partnership_dissolution where pd_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$pd_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$pd_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$pd_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
			
		   }
		   
		    /// if form already exists i.e. if second task created from same form
		   if($pd_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }
	  ///////// End Partnership dissolution
	  
	  
	  
	  
	  	   //////// For SSI Registration
	  
	  if($r_search_form['task_name'] == 'SSI REGISTRATION')
		 {
		   $ssir_no = '';
		   mysql_select_db($from_db);
		   $sq_ssir1 = mysql_query("select * from ssi_registration where ssir_no='$r_task_master[input_type_id]'");
		   while($r_ssir1 = mysql_fetch_assoc($sq_ssir1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_ssir1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_ssir2 = mysql_query("select ssir_no from ssi_registration");
				$ssir_no = mysql_num_rows($sq_ssir2) + 1;
				$ssir_no = 'SSIR'.$ssir_no;
				
				
				
		        mysql_query("insert into ssi_registration values('$ssir_no',	'$r_ssir1[date]',	'$token_no',	'$r_ssir1[name_of_the_firm]',	'$r_ssir1[constitution]',	'$r_ssir1[name_of_authorized_signatory]',	'$r_ssir1[address_of_business_place1]',	'$r_ssir1[address_of_business_place2]',	'$r_ssir1[address_of_business_place3]',	'$r_ssir1[address_of_business_place4]',	'$r_ssir1[city]',	'$r_ssir1[state]',	'$r_ssir1[pin_code]',	'$r_ssir1[electricity_bill_owned_b]',	'$r_ssir1[muncipal_tax_reciept_owned_b]',	'$r_ssir1[passport_owned_b]',	'$r_ssir1[driving_license_owned_b]',	'$r_ssir1[election_card_owned_b]',	'$r_ssir1[other_owned_b]',	'$r_ssir1[txt_other_owned_b]',	'$r_ssir1[electricity_bill_rented_b]',	'$r_ssir1[muncipal_tax_reciept_rented_b]',	'$r_ssir1[certificate_rented_b]',	'$r_ssir1[other_rented_b]',	'$r_ssir1[txt_other_rented_b]',	'$r_ssir1[electricity_bill_owned_r]',	'$r_ssir1[muncipal_tax_reciept_owned_r]',	'$r_ssir1[passport_owned_r]',	'$r_ssir1[driving_license_owned_r]',	'$r_ssir1[election_card_owned_r]',	'$r_ssir1[electricity_bill_rented_r]',	'$r_ssir1[other_owned_r]',	'$r_ssir1[txt_other_owned_r]',	'$r_ssir1[muncipal_tax_reciept_rented_r]',	'$r_ssir1[certificate_rented_r]',	'$r_ssir1[other_rented_r]',	'$r_ssir1[txt_other_rented_r]',	'$r_ssir1[date_of_commencement]',	'$r_ssir1[estimated_charges]',	'$r_ssir1[shop_act_license]',	'$r_ssir1[grampanchayat_noc]',	'$r_ssir1[pan]',	'$r_ssir1[pan_text]',	'$r_ssir1[details_of_plant_and_machinary_owned]',	'$r_ssir1[place_of_business]',	'$r_ssir1[place_of_business_text]',	'$r_ssir1[name_of_bank]',	'$r_ssir1[branch]',	'$r_ssir1[account_number]',	'$r_ssir1[micr_code]',	'$r_ssir1[request_letter]',	'$r_ssir1[electricity_load_in_factory]',	'$r_ssir1[partnership_deed]',	'$r_ssir1[memorandum_and_articles_of_association]',	'$r_ssir1[prepared_by]',	'$r_ssir1[work_done_by]',	'$r_ssir1[cust_code]',	'$r_ssir1[year]',	'$r_ssir1[pan_number]',	'$r_ssir1[generic_status]',	'$r_ssir1[form_status]',	'$r_ssir1[area_of_location]',	'$r_ssir1[nature_of_activity]',	'$r_ssir1[land]',	'$r_ssir1[building]',	'$r_ssir1[plant_and_machinery]',	'$r_ssir1[other_fixed_asset]',	'$r_ssir1[total]',	'$r_ssir1[investment_in_plant_and_machinery]',	'$r_ssir1[total_value]',	'$r_ssir1[hp]',	'$r_ssir1[kw]',	'$r_ssir1[managerial_and_officer_staff]',	'$r_ssir1[supervisory_and_workers]',	'$r_ssir1[whether_reg_under_factories_act]',	'$r_ssir1[nature_of_operation]',	'$r_ssir1[commodity_dealt_in]',	'$r_ssir1[category_of_business]',	'$r_ssir1[annual_turn_over]',	'$r_ssir1[annual_production]',	'$r_ssir1[annual_production_in_units]',	'$r_ssir1[date_of_intallation_machinery]',	'$r_ssir1[stamp_and_signature_on_form]',	'$r_ssir1[owner_no_objection_certificate_if_rented_business_place]',	'$r_ssir1[owner_no_objection_certificate_if_rented]')");
				
				mysql_query("insert into forms_token values('ssi_registration',	'ssir_no',	'$ssir_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$ssir_no', 'SSI REGISTRATION', '$r_ssir1[year]', '$r_ssir1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_ssir3 = mysql_query("select * from ssi_reg_raw_material_requirement where ssi_no='$r_task_master[input_type_id]'");
				while($r_ssir3 = mysql_fetch_assoc($sq_ssir3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into ssi_reg_raw_material_requirement values('$ssir_no',	'$r_ssir3[sr_no]',	'$r_ssir3[name]',	'$r_ssir3[item_code]',	'$r_ssir3[imported_indigenous]',	'$r_ssir3[annual_consumption_value]')");
				}
				  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_ssir1[token_no]'");
		   $sq_delete = mysql_query("delete from ssi_registration where ssir_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$ssir_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$ssir_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$ssir_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
			
		   }
		    //// if form already exists i.e. if second task created from same form
		   if($ssir_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		 }
	  ///////// End SSI Registration
	  
	  
	  
	  
	  	   //////// For ITR Salary
	  
	  if($r_search_form['task_name'] == 'ITR SALARY')
		 {
		 mysql_select_db($from_db);
		 $itr_no = '';
		   $sq_itr1 = mysql_query("select * from itr_salary where itr_no='$r_task_master[input_type_id]'");
		   while($r_itr1 = mysql_fetch_assoc($sq_itr1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_itr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_itr2 = mysql_query("select itr_no from itr_salary");
				$itr_no = mysql_num_rows($sq_itr2) + 1;
				$itr_no = 'ITR'.$itr_no;
				
				
				
		        mysql_query("insert into itr_salary values('$itr_no',	'$r_itr1[date]',	'$token_no',	'$r_itr1[name_of_the_firm]',	'$r_itr1[constitution]',	'$r_itr1[name_of_authorised_signatory]',	'$r_itr1[address_of_business_place1]',	'$r_itr1[address_of_business_place2]',	'$r_itr1[address_of_business_place3]',	'$r_itr1[address_of_business_place4]',	'$r_itr1[city]',	'$r_itr1[state]',	'$r_itr1[pincode]',	'$r_itr1[nature_of_business]',	'$r_itr1[account_maintained_by]',	'$r_itr1[lic_ppf]',	'$r_itr1[ulip_mutual_funds]',	'$r_itr1[educational_fees]',	'$r_itr1[housing_loan]',	'$r_itr1[mediclaim]',	'$r_itr1[donations]',	'$r_itr1[rent_paid]',	'$r_itr1[physically_handicapped]',	'$r_itr1[details_of_investment_during_year]',	'$r_itr1[details_of_assets_addition_during_year]',	'$r_itr1[explanation_of_bank_accounts]',	'$r_itr1[estimated_charges]',	'$r_itr1[details_of_bank_accounts]',	'$r_itr1[details_of_cash_deposited]',	'$r_itr1[check26]',	'$r_itr1[chk_advance_tax_and_tds_details]',	'$r_itr1[details_of_receipts_and_payments]',	'$r_itr1[details_of_abnormal_transactions]',	'$r_itr1[details_of_payment_of_statutory_dues]',	'$r_itr1[housing_loan_other_loan_statements]',	'$r_itr1[form_no_16]',	'$r_itr1[if_capital_asset_sold_purchase_details]',	'$r_itr1[if_nri_get_passport_copy]',	'$r_itr1[bill_no]',	'$r_itr1[bill_date]',	'$r_itr1[amount]',	'$r_itr1[prepared_by]',	'$r_itr1[work_done_by]',	'$r_itr1[approved_by]',	'$r_itr1[cust_code]',	'$r_itr1[year]',	'$r_itr1[pan_number]',	'$r_itr1[generic_status]',	'$r_itr1[form_status]',	'$r_itr1[details_of_investment_during_year_one]',	'$r_itr1[pan_no_for_donation]',	'$r_itr1[name_of_foundation]',	'$r_itr1[donation_amount]',	'$r_itr1[housing_loan_statements]',	'$r_itr1[housing_loan_interest_amount]',	'$r_itr1[housing_loan_principal_amount]',	'$r_itr1[housing_other_loan_statements_other]',	'$r_itr1[drawings_amount]',	'$r_itr1[shares_sale_purchase_ledger]',	'$r_itr1[sale_purchase_property_index2]',	'$r_itr1[income_from_other_interest]',	'$r_itr1[dividend]',	'$r_itr1[other_income]',	'$r_itr1[housing_loan_statements_other]',	'$r_itr1[housing_property]',	'$r_itr1[housing_property_amount]',	'$r_itr1[interest_on_housing_loan_amount]',	'$r_itr1[municipal_tax_paid_amount]',	'$r_itr1[other_expeness_amount]',	'$r_itr1[agricultural_income]',	'$r_itr1[exempt_income]',	'$r_itr1[if_nri_stay_182_days]',	'$r_itr1[txt_chk_lic_ppf]',	'$r_itr1[txt_chk_ulip_mutul_funds]',	'$r_itr1[txt_chk_education_fees]',	'$r_itr1[txt_chk_housing_loan]',	'$r_itr1[txt_chk_mediclaim]',	'$r_itr1[txt_chk_rent_paid]',	'$r_itr1[txt_chk_physically_handicapped]')");
				
				mysql_query("insert into forms_token values('itr_salary',	'itr_no',	'$itr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$itr_no', 'ITR SALARY', '$r_itr1[year]', '$r_itr1[cust_code]', 'form')");
			
			///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_itr1[token_no]'");
		   $sq_delete = mysql_query("delete from itr_salary where itr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$itr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$itr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$itr_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");	
		   }
		     //// if form already exists i.e. if second task created from same form
		   if($itr_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		    
		 }
	  ///////// End ITR Salary
	  
	  
	    //////// For ITR business
	  
	  if($r_search_form['task_name'] == 'ITR BUSINESS')
	  {
		 mysql_select_db($from_db);
		 $itr_no = '';
		   $sq_itr1 = mysql_query("select * from itr_business where itr_no='$r_task_master[input_type_id]'");
		   while($r_itr1 = mysql_fetch_assoc($sq_itr1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_itr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_itr2 = mysql_query("select itr_no from itr_business");
				$itr_no = mysql_num_rows($sq_itr2) + 1;
				$itr_no = 'ITR'.$itr_no;
				
		        mysql_query("insert into itr_business values('$itr_no',	'$r_itr1[date]',	'$token_no',	'$r_itr1[name_of_the_firm]',	'$r_itr1[constitution]',	'$r_itr1[name_of_authorised_signatory]',	'$r_itr1[address_of_business_place1]',	'$r_itr1[address_of_business_place2]',	'$r_itr1[address_of_business_place3]',	'$r_itr1[address_of_business_place4]',	'$r_itr1[city]',	'$r_itr1[state]',	'$r_itr1[pincode]',	'$r_itr1[nature_of_business]',	'$r_itr1[account_maintained_by]',	'$r_itr1[lic_ppf]',	'$r_itr1[ulip_mutual_funds]',	'$r_itr1[educational_fees]',	'$r_itr1[housing_loan]',	'$r_itr1[mediclaim]',	'$r_itr1[donations]',	'$r_itr1[rent_paid]',	'$r_itr1[physically_handicapped]',	'$r_itr1[details_of_investment_during_year]',	'$r_itr1[details_of_assets_addition_during_year]',	'$r_itr1[explanation_of_bank_accounts]',	'$r_itr1[estimated_charges]',	'$r_itr1[details_of_bank_accounts]',	'$r_itr1[details_of_cash_deposited]',	'$r_itr1[check26]',	'$r_itr1[chk_advance_tax_and_tds_details]',	'$r_itr1[details_of_receipts_and_payments]',	'$r_itr1[details_of_abnormal_transactions]',	'$r_itr1[details_of_payment_of_statutory_dues]',	'$r_itr1[housing_loan_other_loan_statements]',	'$r_itr1[form_no_16]',	'$r_itr1[if_capital_asset_sold_purchase_details]',	'$r_itr1[if_nri_get_passport_copy]',	'$r_itr1[bill_no]',	'$r_itr1[bill_date]',	'$r_itr1[amount]',	'$r_itr1[prepared_by]',	'$r_itr1[work_done_by]',	'$r_itr1[approved_by]',	'$r_itr1[cust_code]',	'$r_itr1[year]',	'$r_itr1[pan_number]',	'$r_itr1[generic_status]',	'$r_itr1[form_status]',	'$r_itr1[details_of_investment_during_year_one]',	'$r_itr1[pan_no_for_donation]',	'$r_itr1[name_of_foundation]',	'$r_itr1[donation_amount]',	'$r_itr1[housing_loan_statements]',	'$r_itr1[housing_loan_interest_amount]',	'$r_itr1[housing_loan_principal_amount]',	'$r_itr1[housing_other_loan_statements_other]',	'$r_itr1[drawings_amount]',	'$r_itr1[shares_sale_purchase_ledger]',	'$r_itr1[sale_purchase_property_index2]',	'$r_itr1[income_from_other_interest]',	'$r_itr1[dividend]',	'$r_itr1[other_income]',	'$r_itr1[housing_loan_statements_other]',	'$r_itr1[housing_property]',	'$r_itr1[housing_property_amount]',	'$r_itr1[interest_on_housing_loan_amount]',	'$r_itr1[municipal_tax_paid_amount]',	'$r_itr1[other_expeness_amount]',	'$r_itr1[agricultural_income]',	'$r_itr1[exempt_income]',	'$r_itr1[if_nri_stay_182_days]',	'$r_itr1[txt_chk_lic_ppf]',	'$r_itr1[txt_chk_ulip_mutul_funds]',	'$r_itr1[txt_chk_education_fees]',	'$r_itr1[txt_chk_housing_loan]',	'$r_itr1[txt_chk_mediclaim]',	'$r_itr1[txt_chk_rent_paid]',	'$r_itr1[txt_chk_physically_handicapped]')");
				
				mysql_query("insert into forms_token values('itr_business',	'itr_no',	'$itr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$itr_no', 'ITR BUSINESS', '$r_itr1[year]', '$r_itr1[cust_code]', 'form')");
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_itr1[token_no]'");
		   $sq_delete = mysql_query("delete from itr_business where itr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$itr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$itr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$itr_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		     //// if form already exists i.e. if second task created from same form
		   if($itr_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		    
		 }
	  ///////// End ITR business
	  
	  
	  
	    //////// For ITR CO-OPERATIVE
	  
	  if($r_search_form['task_name'] == 'ITR CO-OPERATIVE')
		 {
		 mysql_select_db($from_db);
		 $itr_no = '';
		   $sq_itr1 = mysql_query("select * from itr_co_operative where itr_no='$r_task_master[input_type_id]'");
		   while($r_itr1 = mysql_fetch_assoc($sq_itr1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_itr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_itr2 = mysql_query("select itr_no from itr_co_operative");
				$itr_no = mysql_num_rows($sq_itr2) + 1;
				$itr_no = 'ITR'.$itr_no;
				
				
				
		        mysql_query("insert into itr_co_operative values('$itr_no',	'$r_itr1[date]',	'$token_no',	'$r_itr1[name_of_the_firm]',	'$r_itr1[constitution]',	'$r_itr1[name_of_authorised_signatory]',	'$r_itr1[address_of_business_place1]',	'$r_itr1[address_of_business_place2]',	'$r_itr1[address_of_business_place3]',	'$r_itr1[address_of_business_place4]',	'$r_itr1[city]',	'$r_itr1[state]',	'$r_itr1[pincode]',	'$r_itr1[nature_of_business]',	'$r_itr1[account_maintained_by]',	'$r_itr1[lic_ppf]',	'$r_itr1[ulip_mutual_funds]',	'$r_itr1[educational_fees]',	'$r_itr1[housing_loan]',	'$r_itr1[mediclaim]',	'$r_itr1[donations]',	'$r_itr1[rent_paid]',	'$r_itr1[physically_handicapped]',	'$r_itr1[details_of_investment_during_year]',	'$r_itr1[details_of_assets_addition_during_year]',	'$r_itr1[explanation_of_bank_accounts]',	'$r_itr1[estimated_charges]',	'$r_itr1[details_of_bank_accounts]',	'$r_itr1[details_of_cash_deposited]',	'$r_itr1[check26]',	'$r_itr1[chk_advance_tax_and_tds_details]',	'$r_itr1[details_of_receipts_and_payments]',	'$r_itr1[details_of_abnormal_transactions]',	'$r_itr1[details_of_payment_of_statutory_dues]',	'$r_itr1[housing_loan_other_loan_statements]',	'$r_itr1[form_no_16]',	'$r_itr1[if_capital_asset_sold_purchase_details]',	'$r_itr1[if_nri_get_passport_copy]',	'$r_itr1[bill_no]',	'$r_itr1[bill_date]',	'$r_itr1[amount]',	'$r_itr1[prepared_by]',	'$r_itr1[work_done_by]',	'$r_itr1[approved_by]',	'$r_itr1[cust_code]',	'$r_itr1[year]',	'$r_itr1[pan_number]',	'$r_itr1[generic_status]',	'$r_itr1[form_status]',	'$r_itr1[details_of_investment_during_year_one]',	'$r_itr1[pan_no_for_donation]',	'$r_itr1[name_of_foundation]',	'$r_itr1[donation_amount]',	'$r_itr1[housing_loan_statements]',	'$r_itr1[housing_loan_interest_amount]',	'$r_itr1[housing_loan_principal_amount]',	'$r_itr1[housing_other_loan_statements_other]',	'$r_itr1[drawings_amount]',	'$r_itr1[shares_sale_purchase_ledger]',	'$r_itr1[sale_purchase_property_index2]',	'$r_itr1[income_from_other_interest]',	'$r_itr1[dividend]',	'$r_itr1[other_income]',	'$r_itr1[housing_loan_statements_other]',	'$r_itr1[housing_property]',	'$r_itr1[housing_property_amount]',	'$r_itr1[interest_on_housing_loan_amount]',	'$r_itr1[municipal_tax_paid_amount]',	'$r_itr1[other_expeness_amount]',	'$r_itr1[agricultural_income]',	'$r_itr1[exempt_income]',	'$r_itr1[if_nri_stay_182_days]',	'$r_itr1[txt_chk_lic_ppf]',	'$r_itr1[txt_chk_ulip_mutul_funds]',	'$r_itr1[txt_chk_education_fees]',	'$r_itr1[txt_chk_housing_loan]',	'$r_itr1[txt_chk_mediclaim]',	'$r_itr1[txt_chk_rent_paid]',	'$r_itr1[txt_chk_physically_handicapped]')");
				
				mysql_query("insert into forms_token values('itr_co_operative',	'itr_no',	'$itr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$itr_no', 'ITR CO-OPERATIVE', '$r_itr1[year]', '$r_itr1[cust_code]', 'form')");
				   ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_itr1[token_no]'");
		   $sq_delete = mysql_query("delete from itr_co_operative where itr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$itr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$itr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$itr_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    //// if form already exists i.e. if second task created from same form
		   if($itr_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		 
		 }
	  ///////// End ITR CO-OPERATIVE
	  
	  
	  
	  
	   //////// For ITR COMPANY
	  
	  if($r_search_form['task_name'] == 'ITR COMPANY')
		 {
		 mysql_select_db($from_db);
		 $itr_no = '';
		   $sq_itr1 = mysql_query("select * from itr_company where itr_no='$r_task_master[input_type_id]'");
		   while($r_itr1 = mysql_fetch_assoc($sq_itr1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_itr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_itr2 = mysql_query("select itr_no from itr_company");
				$itr_no = mysql_num_rows($sq_itr2) + 1;
				$itr_no = 'ITR'.$itr_no;
				
				
				
		        mysql_query("insert into itr_company values('$itr_no',	'$r_itr1[date]',	'$token_no',	'$r_itr1[name_of_the_firm]',	'$r_itr1[constitution]',	'$r_itr1[name_of_authorised_signatory]',	'$r_itr1[address_of_business_place1]',	'$r_itr1[address_of_business_place2]',	'$r_itr1[address_of_business_place3]',	'$r_itr1[address_of_business_place4]',	'$r_itr1[city]',	'$r_itr1[state]',	'$r_itr1[pincode]',	'$r_itr1[nature_of_business]',	'$r_itr1[account_maintained_by]',	'$r_itr1[lic_ppf]',	'$r_itr1[ulip_mutual_funds]',	'$r_itr1[educational_fees]',	'$r_itr1[housing_loan]',	'$r_itr1[mediclaim]',	'$r_itr1[donations]',	'$r_itr1[rent_paid]',	'$r_itr1[physically_handicapped]',	'$r_itr1[details_of_investment_during_year]',	'$r_itr1[details_of_assets_addition_during_year]',	'$r_itr1[explanation_of_bank_accounts]',	'$r_itr1[estimated_charges]',	'$r_itr1[details_of_bank_accounts]',	'$r_itr1[details_of_cash_deposited]',	'$r_itr1[check26]',	'$r_itr1[chk_advance_tax_and_tds_details]',	'$r_itr1[details_of_receipts_and_payments]',	'$r_itr1[details_of_abnormal_transactions]',	'$r_itr1[details_of_payment_of_statutory_dues]',	'$r_itr1[housing_loan_other_loan_statements]',	'$r_itr1[form_no_16]',	'$r_itr1[if_capital_asset_sold_purchase_details]',	'$r_itr1[if_nri_get_passport_copy]',	'$r_itr1[bill_no]',	'$r_itr1[bill_date]',	'$r_itr1[amount]',	'$r_itr1[prepared_by]',	'$r_itr1[work_done_by]',	'$r_itr1[approved_by]',	'$r_itr1[cust_code]',	'$r_itr1[year]',	'$r_itr1[pan_number]',	'$r_itr1[generic_status]',	'$r_itr1[form_status]',	'$r_itr1[details_of_investment_during_year_one]',	'$r_itr1[pan_no_for_donation]',	'$r_itr1[name_of_foundation]',	'$r_itr1[donation_amount]',	'$r_itr1[housing_loan_statements]',	'$r_itr1[housing_loan_interest_amount]',	'$r_itr1[housing_loan_principal_amount]',	'$r_itr1[housing_other_loan_statements_other]',	'$r_itr1[drawings_amount]',	'$r_itr1[shares_sale_purchase_ledger]',	'$r_itr1[sale_purchase_property_index2]',	'$r_itr1[income_from_other_interest]',	'$r_itr1[dividend]',	'$r_itr1[other_income]',	'$r_itr1[housing_loan_statements_other]',	'$r_itr1[housing_property]',	'$r_itr1[housing_property_amount]',	'$r_itr1[interest_on_housing_loan_amount]',	'$r_itr1[municipal_tax_paid_amount]',	'$r_itr1[other_expeness_amount]',	'$r_itr1[agricultural_income]',	'$r_itr1[exempt_income]',	'$r_itr1[if_nri_stay_182_days]',	'$r_itr1[txt_chk_lic_ppf]',	'$r_itr1[txt_chk_ulip_mutul_funds]',	'$r_itr1[txt_chk_education_fees]',	'$r_itr1[txt_chk_housing_loan]',	'$r_itr1[txt_chk_mediclaim]',	'$r_itr1[txt_chk_rent_paid]',	'$r_itr1[txt_chk_physically_handicapped]')");
				
				mysql_query("insert into forms_token values('itr_company',	'itr_no',	'$itr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$itr_no', 'ITR COMPANY', '$r_itr1[year]', '$r_itr1[cust_code]', 'form')");
				  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_itr1[token_no]'");
		   $sq_delete = mysql_query("delete from itr_company where itr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$itr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$itr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$itr_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		   //// if form already exists i.e. if second task created from same form
		   if($itr_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		 }
	  ///////// End ITR COMPANY
	  
	  
	    //////// For ITR TRUST
	  
	  if($r_search_form['task_name'] == 'ITR TRUST')
		 {
		 mysql_select_db($from_db);
		 $itr_no = '';
		   $sq_itr1 = mysql_query("select * from itr_trust where itr_no='$r_task_master[input_type_id]'");
		   while($r_itr1 = mysql_fetch_assoc($sq_itr1))
		   {
		   mysql_select_db($from_db);
		   
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_itr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_itr2 = mysql_query("select itr_no from itr_trust");
				$itr_no = mysql_num_rows($sq_itr2) + 1;
				$itr_no = 'ITR'.$itr_no;
				
				
				
		        mysql_query("insert into itr_trust values('$itr_no',	'$r_itr1[date]',	'$token_no',	'$r_itr1[name_of_the_firm]',	'$r_itr1[constitution]',	'$r_itr1[name_of_authorised_signatory]',	'$r_itr1[address_of_business_place1]',	'$r_itr1[address_of_business_place2]',	'$r_itr1[address_of_business_place3]',	'$r_itr1[address_of_business_place4]',	'$r_itr1[city]',	'$r_itr1[state]',	'$r_itr1[pincode]',	'$r_itr1[nature_of_business]',	'$r_itr1[account_maintained_by]',	'$r_itr1[lic_ppf]',	'$r_itr1[ulip_mutual_funds]',	'$r_itr1[educational_fees]',	'$r_itr1[housing_loan]',	'$r_itr1[mediclaim]',	'$r_itr1[donations]',	'$r_itr1[rent_paid]',	'$r_itr1[physically_handicapped]',	'$r_itr1[details_of_investment_during_year]',	'$r_itr1[details_of_assets_addition_during_year]',	'$r_itr1[explanation_of_bank_accounts]',	'$r_itr1[estimated_charges]',	'$r_itr1[details_of_bank_accounts]',	'$r_itr1[details_of_cash_deposited]',	'$r_itr1[check26]',	'$r_itr1[chk_advance_tax_and_tds_details]',	'$r_itr1[details_of_receipts_and_payments]',	'$r_itr1[details_of_abnormal_transactions]',	'$r_itr1[details_of_payment_of_statutory_dues]',	'$r_itr1[housing_loan_other_loan_statements]',	'$r_itr1[form_no_16]',	'$r_itr1[if_capital_asset_sold_purchase_details]',	'$r_itr1[if_nri_get_passport_copy]',	'$r_itr1[bill_no]',	'$r_itr1[bill_date]',	'$r_itr1[amount]',	'$r_itr1[prepared_by]',	'$r_itr1[work_done_by]',	'$r_itr1[approved_by]',	'$r_itr1[cust_code]',	'$r_itr1[year]',	'$r_itr1[pan_number]',	'$r_itr1[generic_status]',	'$r_itr1[form_status]',	'$r_itr1[details_of_investment_during_year_one]',	'$r_itr1[pan_no_for_donation]',	'$r_itr1[name_of_foundation]',	'$r_itr1[donation_amount]',	'$r_itr1[housing_loan_statements]',	'$r_itr1[housing_loan_interest_amount]',	'$r_itr1[housing_loan_principal_amount]',	'$r_itr1[housing_other_loan_statements_other]',	'$r_itr1[drawings_amount]',	'$r_itr1[shares_sale_purchase_ledger]',	'$r_itr1[sale_purchase_property_index2]',	'$r_itr1[income_from_other_interest]',	'$r_itr1[dividend]',	'$r_itr1[other_income]',	'$r_itr1[housing_loan_statements_other]',	'$r_itr1[housing_property]',	'$r_itr1[housing_property_amount]',	'$r_itr1[interest_on_housing_loan_amount]',	'$r_itr1[municipal_tax_paid_amount]',	'$r_itr1[other_expeness_amount]',	'$r_itr1[agricultural_income]',	'$r_itr1[exempt_income]',	'$r_itr1[if_nri_stay_182_days]',	'$r_itr1[txt_chk_lic_ppf]',	'$r_itr1[txt_chk_ulip_mutul_funds]',	'$r_itr1[txt_chk_education_fees]',	'$r_itr1[txt_chk_housing_loan]',	'$r_itr1[txt_chk_mediclaim]',	'$r_itr1[txt_chk_rent_paid]',	'$r_itr1[txt_chk_physically_handicapped]')");
				
				mysql_query("insert into forms_token values('itr_trust',	'itr_no',	'$itr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$itr_no', 'ITR TRUST', '$r_itr1[year]', '$r_itr1[cust_code]', 'form')");
				   ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_itr1[token_no]'");
		   $sq_delete = mysql_query("delete from itr_trust where itr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$itr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$itr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$itr_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    //// if form already exists i.e. if second task created from same form
		   if($itr_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		 
		 }
	  ///////// End ITR TRUST
	  
	  
	  
	  	    //////// For ITR TAX AUDIT
	  
	  if($r_search_form['task_name'] == 'ITR TAX AUDIT')
		 {
		 mysql_select_db($from_db);
		 $itr_no = '';
		   $sq_itr1 = mysql_query("select * from itr_tax_audit where itr_no='$r_task_master[input_type_id]'");
		   while($r_itr1 = mysql_fetch_assoc($sq_itr1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_itr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_itr2 = mysql_query("select itr_no from itr_tax_audit");
				$itr_no = mysql_num_rows($sq_itr2) + 1;
				$itr_no = 'ITR'.$itr_no;
				
				
				
		        mysql_query("insert into itr_tax_audit values('$itr_no',	'$r_itr1[date]',	'$token_no',	'$r_itr1[name_of_the_firm]',	'$r_itr1[constitution]',	'$r_itr1[name_of_authorised_signatory]',	'$r_itr1[address_of_business_place1]',	'$r_itr1[address_of_business_place2]',	'$r_itr1[address_of_business_place3]',	'$r_itr1[address_of_business_place4]',	'$r_itr1[city]',	'$r_itr1[state]',	'$r_itr1[pincode]',	'$r_itr1[nature_of_business]',	'$r_itr1[account_maintained_by]',	'$r_itr1[lic_ppf]',	'$r_itr1[ulip_mutual_funds]',	'$r_itr1[educational_fees]',	'$r_itr1[housing_loan]',	'$r_itr1[mediclaim]',	'$r_itr1[donations]',	'$r_itr1[rent_paid]',	'$r_itr1[physically_handicapped]',	'$r_itr1[details_of_investment_during_year]',	'$r_itr1[details_of_assets_addition_during_year]',	'$r_itr1[explanation_of_bank_accounts]',	'$r_itr1[estimated_charges]',	'$r_itr1[details_of_bank_accounts]',	'$r_itr1[details_of_cash_deposited]',	'$r_itr1[check26]',	'$r_itr1[chk_advance_tax_and_tds_details]',	'$r_itr1[details_of_receipts_and_payments]',	'$r_itr1[details_of_abnormal_transactions]',	'$r_itr1[details_of_payment_of_statutory_dues]',	'$r_itr1[housing_loan_other_loan_statements]',	'$r_itr1[form_no_16]',	'$r_itr1[if_capital_asset_sold_purchase_details]',	'$r_itr1[if_nri_get_passport_copy]',	'$r_itr1[bill_no]',	'$r_itr1[bill_date]',	'$r_itr1[amount]',	'$r_itr1[prepared_by]',	'$r_itr1[work_done_by]',	'$r_itr1[approved_by]',	'$r_itr1[cust_code]',	'$r_itr1[year]',	'$r_itr1[pan_number]',	'$r_itr1[generic_status]',	'$r_itr1[form_status]',	'$r_itr1[details_of_investment_during_year_one]',	'$r_itr1[pan_no_for_donation]',	'$r_itr1[name_of_foundation]',	'$r_itr1[donation_amount]',	'$r_itr1[housing_loan_statements]',	'$r_itr1[housing_loan_interest_amount]',	'$r_itr1[housing_loan_principal_amount]',	'$r_itr1[housing_other_loan_statements_other]',	'$r_itr1[drawings_amount]',	'$r_itr1[shares_sale_purchase_ledger]',	'$r_itr1[sale_purchase_property_index2]',	'$r_itr1[income_from_other_interest]',	'$r_itr1[dividend]',	'$r_itr1[other_income]',	'$r_itr1[housing_loan_statements_other]',	'$r_itr1[housing_property]',	'$r_itr1[housing_property_amount]',	'$r_itr1[interest_on_housing_loan_amount]',	'$r_itr1[municipal_tax_paid_amount]',	'$r_itr1[other_expeness_amount]',	'$r_itr1[agricultural_income]',	'$r_itr1[exempt_income]',	'$r_itr1[if_nri_stay_182_days]',	'$r_itr1[txt_chk_lic_ppf]',	'$r_itr1[txt_chk_ulip_mutul_funds]',	'$r_itr1[txt_chk_education_fees]',	'$r_itr1[txt_chk_housing_loan]',	'$r_itr1[txt_chk_mediclaim]',	'$r_itr1[txt_chk_rent_paid]',	'$r_itr1[txt_chk_physically_handicapped]')");
				
				mysql_query("insert into forms_token values('itr_tax_audit',	'itr_no',	'$itr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$itr_no', 'ITR TAX AUDIT', '$r_itr1[year]', '$r_itr1[cust_code]', 'form')");
				  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_itr1[token_no]'");
		   $sq_delete = mysql_query("delete from itr_tax_audit where itr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$itr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$itr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$itr_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    //// if form already exists i.e. if second task created from same form
		   if($itr_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		  
		 }
	  ///////// End ITR TAX AUDIT
	  
	  
	  
	   //////// For FORM 1A
	  
	  if($r_search_form['task_name'] == 'FORM 1A' || $r_search_form['task_name'] == 'DIN 1' || $r_search_form['task_name'] == 'FORM 8' || $r_search_form['task_name'] == 'FORM 32' || $r_search_form['task_name'] == 'FORM 1B' || $r_search_form['task_name'] == 'FORM 18' || $r_search_form['task_name'] == 'FORM 5'   || $r_search_form['task_name'] == 'FORM 2'  || $r_search_form['task_name'] == 'DIN 4'  || $r_search_form['task_name'] == 'COMPANY CLOSER')
		 {
		 mysql_select_db($from_db);
		 $fcroc_no = '';
		   $sq_fcroc1 = mysql_query("select * from private_cmpy_various_form_used where fcroc_no='$r_task_master[input_type_id]'");
		   while($r_fcroc1 = mysql_fetch_assoc($sq_fcroc1))
		   {
		   mysql_select_db($from_db);
		   
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_fcroc1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_fcroc2 = mysql_query("select fcroc_no from private_cmpy_various_form_used");
				$fcroc_no = mysql_num_rows($sq_fcroc2) + 1;
				$fcroc_no = 'FCROC'.$fcroc_no;
				
				
				
		        mysql_query("insert into private_cmpy_various_form_used values('$fcroc_no',	'$r_fcroc1[date]',	'$token_no',	'$r_fcroc1[name_of_the_company]',	'$r_fcroc1[change_address_form18_1]',	'$r_fcroc1[change_address_form18_2]',	'$r_fcroc1[change_address_form18_3]',	'$r_fcroc1[change_address_form18_4]',	'$r_fcroc1[city]',	'$r_fcroc1[pin_code]',	'$r_fcroc1[state]',	'$r_fcroc1[rd_din1]',	'$r_fcroc1[rd_din4]',	'$r_fcroc1[rd_change_name_of_existing_company]',	'$r_fcroc1[reasons_for_the_change_the_name]',	'$r_fcroc1[company_to_be_included_in_its_moa]',	'$r_fcroc1[rd_form_1_b]',	'$r_fcroc1[rd_recived_name_approval_letter]',	'$r_fcroc1[form_23_srn_number]',	'$r_fcroc1[rd_form_18]',	'$r_fcroc1[new_address]',	'$r_fcroc1[rdb_owned_by_company]',	'$r_fcroc1[rdb_owned_by_director]',	'$r_fcroc1[rdb_taken_on_lease_by_company]',	'$r_fcroc1[rdb_owned_by_any_other_entity]',	'$r_fcroc1[rdb_director_appointment]',	'$r_fcroc1[rdb_director_cessation]',	'$r_fcroc1[rd_form_23]',	'$r_fcroc1[rdb_alterration_in_object_clause]',	'$r_fcroc1[rdb_change_of_name]',	'$r_fcroc1[rdb_increase_in_authorised_capital_or_no_of_members]',	'$r_fcroc1[rdb_other]',	'$r_fcroc1[other_form_23_text]',	'$r_fcroc1[rd_form_2_return_allotment]',	'$r_fcroc1[rd_authorized_capital_form5]',	'$r_fcroc1[existing_authorized_capital]',	'$r_fcroc1[rdb_increase_authorised_capital]',	'$r_fcroc1[increase_authorised_capital]',	'$r_fcroc1[rdb_reduce_authorised_capital]',	'$r_fcroc1[reduce_authorised_capital]',	'$r_fcroc1[rdb_form8]',	'$r_fcroc1[rd_creation_of_charge]',	'$r_fcroc1[rdb_modification_charge]',	'$r_fcroc1[type_of_charge_on]',	'$r_fcroc1[particulars_of_the_charge_holder]',	'$r_fcroc1[amount_secured_by_the_charge]',	'$r_fcroc1[rate_of_interest]',	'$r_fcroc1[terms_of_payment]',	'$r_fcroc1[rdb_form_17_for_satisfaction]',	'$r_fcroc1[charge_creation_identification_no]',	'$r_fcroc1[date_of_satisfaction_charge_in_full]',	'$r_fcroc1[final_amount_secured]',	'$r_fcroc1[rdb_appointment_of_auditors_form_23_b]',	'$r_fcroc1[rdb_appointment_letter_recived]',	'$r_fcroc1[auditor_name]',	'$r_fcroc1[rdb_company_closer]',	'$r_fcroc1[rdb_two_year_balance_sheet_recived]',	'$r_fcroc1[rdb_recived_annexure_a_b_c]',	'$r_fcroc1[estimated_charges]',	'$r_fcroc1[pan_number]',	'$r_fcroc1[cust_code]',	'$r_fcroc1[year]',	'$r_fcroc1[generic_status]',	'$r_fcroc1[form_status]',	'$r_fcroc1[roc_category]')");
				
				mysql_query("insert into forms_token values('private_cmpy_various_form_used',	'fcroc_no',	'$fcroc_no',	'$token_no',  '$r_search_form[task_name]')");
				
				mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$fcroc_no', '$r_search_form[task_name]', '$r_fcroc1[year]', '$r_fcroc1[cust_code]', 'form')");
				
				
				
				mysql_select_db($from_db);
				$sq_fcroc3 = mysql_query("select * from private_cmpy_various_change_name_company where fcroc_no='$r_task_master[input_type_id]'");
				while($r_fcroc3 = mysql_fetch_assoc($sq_fcroc3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into private_cmpy_various_change_name_company values('$fcroc_no',	'$r_fcroc3[sir_no_change_name_of_existing_company]',	'$r_fcroc3[proposed_name_of_the_company]',	'$r_fcroc3[state_the_significance]',	'$r_fcroc3[roc_category]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_fcroc4 = mysql_query("select * from private_cmpy_various_din1 where fcroc_no='$r_task_master[input_type_id]'");
				while($r_fcroc4 = mysql_fetch_assoc($sq_fcroc4))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into private_cmpy_various_din1 values('$fcroc_no', '$r_fcroc4[sir_no_din1]',	'$r_fcroc4[name_of_directors_din1]',	'$r_fcroc4[roc_category]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_fcroc5 = mysql_query("select * from private_cmpy_various_din4 where fcroc_no='$r_task_master[input_type_id]'");
				while($r_fcroc5 = mysql_fetch_assoc($sq_fcroc5))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into private_cmpy_various_din4 values('$fcroc_no',	'$r_fcroc5[sir_no_din4]',	'$r_fcroc5[name_of_directors_din4]',	'$r_fcroc5[rdb_income_tax_pan]',	'$r_fcroc5[income_tax_pan_text]',	'$r_fcroc5[rdb_permanent_residential_address]',	'$r_fcroc5[permanent_residential_address_text]',	'$r_fcroc5[rdb_present_residential_address]',	'$r_fcroc5[present_residential_address_text]',	'$r_fcroc5[roc_category]')");
				}
				
				
				
				mysql_select_db($from_db);
				$sq_fcroc6 = mysql_query("select * from private_cmpy_various_dir_appointment where fcroc_no='$r_task_master[input_type_id]'");
				while($r_fcroc6 = mysql_fetch_assoc($sq_fcroc6))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into private_cmpy_various_dir_appointment values('$fcroc_no',	'$r_fcroc6[sir_no_director_appointment]',	'$r_fcroc6[name_of_director_appointment]',	'$r_fcroc6[din_number_appointment]',	'$r_fcroc6[roc_category]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_fcroc7 = mysql_query("select * from private_cmpy_various_dir_cessation where fcroc_no='$r_task_master[input_type_id]'");
				while($r_fcroc7 = mysql_fetch_assoc($sq_fcroc7))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into private_cmpy_various_dir_cessation values('$fcroc_no',	'$r_fcroc7[sir_no_cessation]',	'$r_fcroc7[director_cessation]',	'$r_fcroc7[din_number_cessation]',	'$r_fcroc7[roc_category]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_fcroc8 = mysql_query("select * from private_cmpy_various_dir_form2_re_allot where fcroc_no='$r_task_master[input_type_id]'");
				while($r_fcroc8 = mysql_fetch_assoc($sq_fcroc8))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into private_cmpy_various_dir_form2_re_allot values('$fcroc_no',	'$r_fcroc8[sir_no_form2_return_allotment]',	'$r_fcroc8[name_of_director_form2_return_allotment]',	'$r_fcroc8[number_of_shares_allotted]',	'$r_fcroc8[nominal_amount_per_share]',	'$r_fcroc8[roc_category]')");
				}
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_fcroc1[token_no]'");
		   $sq_delete = mysql_query("delete from private_cmpy_various_form_used where fcroc_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_task_master[input_type_id]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$fcroc_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_task_master[input_type_id]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$fcroc_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$fcroc_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		   }
		    //// if form already exists i.e. if second task created from same form
		   if($fcroc_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		     }
		   }
		   ////// End form already exists
		   
		 }
	  ///////// End FORM 1A
	  
	  
	  
	  		   
		  
		
	  }// End search form
	  
	  echo '<br />'."Task forms completed".'<br />';
	  //file_put_contents($log_file_for_split, "Task forms completed"."\r\n", FILE_APPEND | LOCK_EX);
	  
   }/// End if form
   
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////   
   // if schedular
   else if($r_task_master['input_type'] == "Scheduler")
   {
	   $schedule_id = '';
	   
	   mysql_select_db($from_db);
	   
      $sq_schedule = mysql_query("select * from schedule_master where schedule_id='$r_task_master[input_type_id]'");
	  while($r_schedule = mysql_fetch_assoc($sq_schedule))
	  {
	    //if($r_schedule['date_and_time_to_execute'] > date('Y-m-d'))
		//{
		echo $r_task_master['input_type_id'].'<br />';
		//file_put_contents($log_file_for_split, "Task forms completed".$r_task_master['input_type_id']."\r\n", FILE_APPEND | LOCK_EX);
		  mysql_select_db($to_db);
		  $sq_schedule1 = mysql_query("select schedule_id from schedule_master");
		  $schedule_id = mysql_num_rows($sq_schedule1) + 1;
		  $schedule_id = 'SCHEDULE-'.$schedule_id;
		  
		  mysql_query("insert into schedule_master values('$schedule_id',	'$r_schedule[name]',	'$r_schedule[date_and_time_to_execute]',	'$r_schedule[year]',	'$r_schedule[from_due_date]',	'$r_schedule[to_due_date]',	'$r_schedule[description]',	'$r_schedule[remarks]',	'$r_schedule[status]',	'$r_schedule[type]',	'$r_schedule[created_by]',	'$r_schedule[created_date]',	'$r_schedule[created_remarks]',	'$r_schedule[approved_by]',	'$r_schedule[approved_date]',	'$r_schedule[approved_remarks]',	'$r_schedule[authorized_by]',	'$r_schedule[authorized_date]',	'$r_schedule[authorized_remarks]',	'$r_schedule[work]',	'$r_schedule[last_run_on]',	'$r_schedule[flag]',	'$r_schedule[intime]',	'$r_schedule[tempcount]')");
		//}
		
		mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$schedule_id', 'SCHEDULER', '$r_schedule[year]', '', 'scheduler')");
	  
	  
	   		mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$schedule_id',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
	  $sq_search_form = mysql_query("select task_id, task_name, table_name, template_id from tasks where task_id='$r_task_master[task_id_from_tasks]'");
	  while($r_search_form = mysql_fetch_assoc($sq_search_form))
	  {
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		}
		
		 mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from schedule_master where schedule_id='$r_task_master[input_type_id]'");
		
		}
		
		 //// if form already exists i.e. if second task created from same form
		   if($schedule_id == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
	$sq_search_form = mysql_query("select task_id, task_name, table_name, template_id from tasks where task_id='$r_task_master[task_id_from_tasks]'");
	  		while($r_search_form = mysql_fetch_assoc($sq_search_form))
	  			{
		  	 mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		  		 }
		     }
		   }
		   ////// End form already exists
		
		echo "Task Schedular Completed";
		//file_put_contents($log_file_for_split, "Task Schedular Completed: "."\r\n", FILE_APPEND | LOCK_EX);
   
   }// End if schedular
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
   // if client token
   else if($r_task_master['input_type'] == "Client Token")
   {
      $token_no = '';
	mysql_select_db($from_db);
      $sq_token = mysql_query("select * from client_info where token_no='$r_task_master[input_type_id]'");

	  while($r_token = mysql_fetch_assoc($sq_token))
	  {
	      mysql_select_db($to_db);
		  $sq_token1 = mysql_query("select token_no from client_info");
		  $token_no = mysql_num_rows($sq_token1) + 1;
		  $token_no = 'T'.$token_no;
		  
		  mysql_query("insert into client_info values('$token_no',	'$r_token[date]',	'$r_token[client_name]',	'$r_token[company]',	'$r_token[contact_no]',	'$r_token[visitors_name]',	'$r_token[mob_no]',	'$r_token[in_time]',	'$r_token[out_time]',	'$r_token[email]',	'$r_token[client_replay]',	'$r_token[tan_reg]',	'$r_token[pan_reg]',	'$r_token[shopact_reg]',	'$r_token[shopact_renewal]',	'$r_token[shopact_cancellation]',	'$r_token[income_tax_return]',	'$r_token[vat_reg]',	'$r_token[status]',	'$r_token[department]',	'$r_token[visitor_remark]',	'$r_token[client_type]',	'$r_token[office_remark]',	'$r_token[attended_by]',	'$r_token[assigned_to]',	'$r_token[temp_count]',	'$r_token[approved_name]',	'$r_token[approved_date]',	'$r_token[approved_remarks]',	'$r_token[authorized_name]',	'$r_token[authorized_date]',	'$r_token[authorized_remarks]',	'$r_token[form_name]',	'$r_token[year]',	'$r_token[generic_status]')");
		  
		  
		  mysql_query("insert into rename_records values('$r_task_master[input_type_id]', '$token_no', 'CLIENT TOKEN', '$r_token[year]', '$r_token[client_name]', 'token')");
		  
		  
		   mysql_select_db($to_db);
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$token_no',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
		   
	  $sq_search_form = mysql_query("select task_id, task_name, table_name, template_id from tasks where task_id='$r_task_master[task_id_from_tasks]'");
	  while($r_search_form = mysql_fetch_assoc($sq_search_form))
	  {
		   mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
	   }
		   
		   
		   mysql_select_db($from_db);
		   $sq_delete = mysql_query("delete from client_info where token_no='$r_task_master[input_type_id]'");
		   
	  } 
	   //// if form already exists i.e. if second task created from same form
		   if($token_no == '')
		   {
		     
		      mysql_select_db($to_db);
			  $sq_already_exists = mysql_query("select old_id, new_id from rename_records where old_id='$r_task_master[input_type_id]'");
			  while($r_already_exists = mysql_fetch_assoc($sq_already_exists))
			  {
		   mysql_query("insert into task_master values('$task_id',	'$r_task_master[input_type]',	'$r_already_exists[new_id]',	'$r_task_master[year]',	'$r_task_master[task_description]',	'$r_task_master[task_remark]',	'$r_task_master[target_end_date]',	'$r_task_master[start_date]',	'$r_task_master[actual_end_date]',	'$r_task_master[assigned_to]',	'$r_task_master[assigned_remark]',	'$r_task_master[task_status]',	'$r_task_master[created_by]',	'$r_task_master[created_date]',	'$r_task_master[token_no]',	'$r_task_master[cust_code]',	'$r_task_master[task_id_from_tasks]',	'$r_task_master[cancel_remarks]',	'$r_task_master[intime]',	'$r_task_master[tempcount]',	'$r_task_master[generic_status]',	'$r_task_master[intime2]',	'$r_task_master[tempcount2]',	'$r_task_master[completion_percentage]')");
		   
	$sq_search_form = mysql_query("select task_id, task_name, table_name, template_id from tasks where task_id='$r_task_master[task_id_from_tasks]'");
	  		while($r_search_form = mysql_fetch_assoc($sq_search_form))
	  			{
		  	 mysql_query("insert into rename_records values('$r_task_master[task_id]', '$task_id', '$r_search_form[task_name]', '$r_task_master[year]', '$r_task_master[cust_code]', 'task')");
		  		 }
		     }
		   }
		   ////// End form already exists
	   	 echo "Task Client Token Completed".'<br />';
		 //file_put_contents($log_file_for_split, "Task Client Token Completed: "."\r\n", FILE_APPEND | LOCK_EX);
   }// End if Client Token
   
   
} // End pending tasks split
/////End Tasks Pending data Split


/// For Courier Outward
 mysql_select_db($from_db);
 $sq_co = mysql_query("select * from courier_details where status='Created' or status='Accepted' or status='Dispatched' or status='Checked'");
 while($r_co = mysql_fetch_assoc($sq_co))
 {
   mysql_select_db($to_db);
   $sq_co1 = mysql_query("select courier_code from courier_details");
   $courier_code = mysql_num_rows($sq_co1) + 1;
   $courier_code = 'C'.$courier_code;
   
   mysql_query("insert into courier_details values('$courier_code',	'$r_co[type]',	'$r_co[cust_code]',	'$r_co[content_1]',	'$r_co[content_2]',	'$r_co[content_3]',	'$r_co[content_4]',	'$r_co[content_5]',	'$r_co[remarks]',	'$r_co[courier_company_code]',	'$r_co[status]',	'$r_co[created_by]',	'$r_co[created_date]',	'$r_co[created_by_department]',	'$r_co[created_remarks]',	'$r_co[accepted_on]',	'$r_co[accepted_by]',	'$r_co[accepted_remarks]',	'$r_co[approved_ok]',	'$r_co[approved_date]',	'$r_co[approved_by]',	'$r_co[approved_remarks]',	'$r_co[delivered_code]',	'$r_co[delivered_date]',	'$r_co[delivered_remarks]',	'$r_co[delivery_acknowledged_by]',	'$r_co[authorized_date]',	'$r_co[authorized_by]',	'$r_co[authorized_remarks]',	'$r_co[returned_date]',	'$r_co[return_accepted_by]',	'$r_co[returned_reason]',	'$r_co[returned_remarks]',	'$r_co[dispatched_on]',	'$r_co[dispatched_by]',	'$r_co[dispatch_to_person]',	'$r_co[contact_no]',	'$r_co[in_time]',	'$r_co[out_time]',	'$r_co[checked_on]',	'$r_co[checked_by]',	'$r_co[checked_remarks]')");
   
   echo "Courier Outward Completed";
   //file_put_contents($log_file_for_split, "Courier Outward Completed: "."\r\n", FILE_APPEND | LOCK_EX);
 }

/// End Courier Outward
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////






////////////////////////// For file stock ////////////////////////////////////

 mysql_select_db($from_db);
 $sq_ward_stock = mysql_query("select * from ward_stock where file_qty >'0'");
 while($r_ward_stock = mysql_fetch_assoc($sq_ward_stock))
 {
	   mysql_select_db($to_db);
	   mysql_query("insert into ward_stock values('$r_ward_stock[cust_code]',	'$r_ward_stock[file_name]',	'$r_ward_stock[file_qty]',	'$r_ward_stock[last_receipt_date]',	'$r_ward_stock[last_issue_date]',	'$r_ward_stock[cupboard_no]',	'$r_ward_stock[cupboard_no2]',	'$r_ward_stock[period]',	'$r_ward_stock[remark]')");
 }



//////////////////////// End File Stock //////////////////////////////////////


/////// For Memo
mysql_select_db($from_db);
$sq_memo = mysql_query("select * from memo_details where status='Created' or status='Seen' or status='Memo Task Done'");
while($r_memo = mysql_fetch_assoc($sq_memo))
{
  echo $r_memo['memo_code'].'<br />';
  //file_put_contents($log_file_for_split, "Memo selected : ".$r_memo['memo_code']."\r\n", FILE_APPEND | LOCK_EX);
  mysql_select_db($to_db);
  $sq_emp = mysql_query("select * from emp where emp_no='$r_memo[created_by]'");
  while($r = mysql_fetch_assoc($sq_emp))
  {
		  if($r['dept_no'] == 'D1')
		  {
			 if($r['emp_no'] == 'D-074')
			 {
			 $code = 'ABD';
			 }
			 else if($r['emp_no'] == 'D-075')
			 {
			 $code = 'DBD';
			 }
			 else if($r['emp_no'] == 'D-001')
			 {
			 $code = 'PL';
			 }
			  else if($r['emp_no'] == 'D-002')
			 {
			 $code = 'PK';
			 }
			 else if($r['emp_no'] == 'D-041')
			 {
			 $code = 'R';
			 }
			 else
			 {
			 $code = 'M';
			 } 
		  }
		  else if($r['dept_no'] == 'D2')
		  {
			$code = 'OT';
		  }
		   else if($r['dept_no'] == 'D3')
		  {
			$code = 'A';
		  }
		   else if($r['dept_no'] == 'D4')
		  {
			$code = 'T';
		  }
		   else if($r['dept_no'] == 'D5')
		  {
			$code = 'AC';
		  }
		   else if($r['dept_no'] == 'D6')
		  {
		   if($r['emp_no'] == 'D-041')
			{
			 $code = 'R';
			}
			else
			{
			$code = 'AD';
			}
		  }
  
  
		  $sq1 = mysql_query("select * from memo_details where memo_code LIKE '$code%'");
		  $num_row = mysql_num_rows($sq1);
		  $count = $num_row + 1;
		  $lencount = strlen($count);
		  
		  if($lencount == 1)
		  {
			 $zeros = '00000';
		  }
		  else if($lencount == 2)
		  {
			 $zeros = '0000';
		  }
		  else if($lencount == 3)
		  {
			 $zeros = '000';
		  }
		  else if($lencount == 4)
		  {
			$zeros = '00';
		  }
		  else if($lencount == 5)
		  {
			$zeros = '0';
		  }
  
  $tot_code = $code.$zeros.$count;
  
  
  $sq_memo1 = mysql_query("insert into memo_details values('$tot_code',	'$r_memo[priority]',	'$r_memo[issued_to]',	'$r_memo[content_1]',	'$r_memo[content_2]',	'$r_memo[content_3]',	'$r_memo[content_4]',	'$r_memo[content_5]',	'$r_memo[content_6]',	'$r_memo[content_7]',	'$r_memo[content_8]',	'$r_memo[content_9]',	'$r_memo[content_10]',	'$r_memo[remarks]',	'$r_memo[status]',	'$r_memo[issued_time]',	'$r_memo[created_by]',	'$r_memo[issued_date]',	'$r_memo[created_by_department]',	'$r_memo[created_remarks]',	'$r_memo[completed_by]',	'$r_memo[completed_date]',	'$r_memo[completed_remarks]',	'$r_memo[approved_by]',	'$r_memo[approved_date]',	'$r_memo[approved_remarks]',	'$r_memo[authorized_by]',	'$r_memo[authorized_date]',	'$r_memo[authorized_remarks]',	'$r_memo[in_time]',	'$r_memo[temp_count]',	'$r_memo[task_done_by]',	'$r_memo[task_done_date]',	'$r_memo[task_done_remarks]',	'$r_memo[client_code]',	'$r_memo[subject]',	'$r_memo[rejected_remarks]',	'$r_memo[seen_time]',	'$r_memo[seen_by]',	'$r_memo[seen_date]',	'$r_memo[seen_remarks]',	'$r_memo[rejection_flag]',	'$r_memo[cc_1]',	'$r_memo[seen_date_cc_1]',	'$r_memo[remarks_cc_1]',	'$r_memo[cc_2]',	'$r_memo[seen_date_cc_2]',	'$r_memo[remarks_cc_2]',	'$r_memo[cc_3]',	'$r_memo[seen_date_cc_3]',	'$r_memo[remarks_cc_3]')");
  
 }

}
 echo "Memo completed<br>";
//file_put_contents($log_file_for_split, "Memo completed: "."\r\n", FILE_APPEND | LOCK_EX);
/////// End Memo
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


/////// For Notice
mysql_select_db($from_db);
$today_date = date('Y-m-d');
$sq_notice = mysql_query("select * from notice_master");
while($r_notice = mysql_fetch_assoc($sq_notice))
{
   echo $r_notice['notice_id'].'<br />';
   //file_put_contents($log_file_for_split, "Notice selected: ".$r_notice['notice_id']."\r\n", FILE_APPEND | LOCK_EX);
   mysql_select_db($to_db);
   $sq_notice1 = mysql_query("select notice_id from notice_master");
   $notice_id = mysql_num_rows($sq_notice1) + 1;
   $notice_id = "NOTICE-".$notice_id;
   
   
   mysql_query("insert into notice_master values('$notice_id',	'$r_notice[department_id]',	'$r_notice[subject]',	'$r_notice[contents]',	'$r_notice[start_date]',	'$r_notice[end_date]',	'$r_notice[status]',	'$r_notice[created_by]',	'$r_notice[created_date]',	'$r_notice[created_remarks]',	'$r_notice[approved_by]',	'$r_notice[approved_date]',	'$r_notice[approved_remarks]',	'$r_notice[authorized_by]',	'$r_notice[authorized_date]',	'$r_notice[authorized_remarks]',	'$r_notice[view_status]',	'$r_notice[intime]',	'$r_notice[tempcount]')");
   
   mysql_query("insert into rename_records values('$r_notice[notice_id]', '$notice_id', '', '', '', 'NOTICE BOARD')");
   
   mysql_select_db($from_db);
   $sq_seen_notice = mysql_query("select * from seen_notice where notice_id='$r_notice[notice_id]'");
   while($r_seen_notice = mysql_fetch_assoc($sq_seen_notice))
   {
     mysql_select_db($to_db);
	 mysql_query("insert into seen_notice values('$notice_id',	'$r_seen_notice[emp_no]',	'$r_seen_notice[seen_date]')");
   }
   
   

}
   echo "Notices completed<br>";
   //file_put_contents($log_file_for_split, "Notices completed: "."\r\n", FILE_APPEND | LOCK_EX);


/////// End Notice
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


////// Petty Cash
mysql_select_db($from_db);
$sq_petty_cash = mysql_query("select * from petty_cash_cum_daily_recovery_register where status='Created' or status='Updated' or status='Checked By Cashier' or status='Completed'");
while($r_petty_cash = mysql_fetch_assoc($sq_petty_cash))
{
   echo $r_petty_cash['pccdrr_no'].'<br />';
   //file_put_contents($log_file_for_split, "Petty cash selected: ".$r_petty_cash['pccdrr_no']."\r\n", FILE_APPEND | LOCK_EX);
   mysql_select_db($to_db);
   $sq_petty_cash1 = mysql_query("select pccdrr_no from petty_cash_cum_daily_recovery_register");
   $pccdrr_no = mysql_num_rows($sq_petty_cash1) + 1;
   $pccdrr_no = 'PCC'.$pccdrr_no;
   
   mysql_query("insert into petty_cash_cum_daily_recovery_register values('$pccdrr_no',	'$r_petty_cash[date]',	'$r_petty_cash[created_by]',	'$r_petty_cash[kms_reading_at_begin]',	'$r_petty_cash[ksm_reading_at_end_day]',	'$r_petty_cash[difference_in_kms]',	'$r_petty_cash[rate_applicable]',	'$r_petty_cash[total_travelling_amount]',	'$r_petty_cash[date_of_event]',	'$r_petty_cash[bike_name]',	'$r_petty_cash[bike_category]',	'$r_petty_cash[total]',	'$r_petty_cash[total_petty_cash_expenses]',	'$r_petty_cash[disallowance_in_travellomg_amount]',	'$r_petty_cash[disallowance_in_food_allowance]',	'$r_petty_cash[disallowance_in_general_expenses]',	'$r_petty_cash[total_disallowance]',	'$r_petty_cash[total_sanctioned]',	'$r_petty_cash[reason_for_disallowances]',	'$r_petty_cash[total_other_receipts]',	'$r_petty_cash[total_balance_available]',	'$r_petty_cash[closing_balance]',	'$r_petty_cash[link_from]',	'$r_petty_cash[total_food_allownace]',	'$r_petty_cash[opening_balance]',	'$r_petty_cash[status]')");
   
   mysql_query("insert into rename_records values('$r_petty_cash[pccdrr_no]', '$pccdrr_no', '', '', '', 'PETTY CASH')");
   
   
   mysql_select_db($from_db);
   $sq_p1 = mysql_query("select * from petty_cash_daily_recovery_register_client_name where pccdrr_no='$r_petty_cash[pccdrr_no]'");
   while($r_p1 = mysql_fetch_assoc($sq_p1))
   {
      mysql_select_db($to_db);
	  mysql_query("insert into petty_cash_daily_recovery_register_client_name values('$pccdrr_no',	'$r_p1[sir_no]',	'$r_p1[client_supplier_vendor_name]',	'$r_p1[contact_number]',	'$r_p1[purpose]',	'$r_p1[time]',	'$r_p1[area]',	'$r_p1[remark]',	'$r_p1[kms_working]',	'$r_p1[link_from]')");
   }
   
   
    mysql_select_db($from_db);
   $sq_p2 = mysql_query("select * from petty_cash_food_allowance where pccdrr_no='$r_petty_cash[pccdrr_no]'");
   while($r_p2 = mysql_fetch_assoc($sq_p2))
   {
      mysql_select_db($to_db);
	  mysql_query("insert into petty_cash_food_allowance values('$pccdrr_no',	'$r_p2[sir_no_food_allowance]',	'$r_p2[particulares]',	'$r_p2[food_allowance_amount]',	'$r_p2[remark_food_allowance]',	'$r_p2[link_from]')");
   }
   
   
   
   mysql_select_db($from_db);
   $sq_p3 = mysql_query("select * from petty_cash_other_expenses where pccdrr_no='$r_petty_cash[pccdrr_no]'");
   while($r_p3 = mysql_fetch_assoc($sq_p3))
   {
      mysql_select_db($to_db);
	  mysql_query("insert into petty_cash_other_expenses values('$pccdrr_no',	'$r_p3[sir_no_other_expenses]',	'$r_p3[other_expenses]',	'$r_p3[other_expenses_amount]',	'$r_p3[remark_expenses_amount]',	'$r_p3[link_from]')");
   }
   
   
   mysql_select_db($from_db);
   $sq_p4 = mysql_query("select * from petty_cash_other_receipts where pccdrr_no='$r_petty_cash[pccdrr_no]'");
   while($r_p4 = mysql_fetch_assoc($sq_p4))
   {
      mysql_select_db($to_db);
	  mysql_query("insert into petty_cash_other_receipts values('$pccdrr_no',	'$r_p4[sir_no_other_receipts]',	'$r_p4[receipts]',	'$r_p4[amount]',	'$r_p4[link_from]')");
   }
}
////// End petty Cash
echo "Petty cash completed<br>";
//file_put_contents($log_file_for_split, "Petty cash completed: "."\r\n", FILE_APPEND | LOCK_EX);

////// For Daily Recovery Register
mysql_select_db($from_db);
$sq_drr = mysql_query("select * from daily_recovery_register where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
while($r_drr = mysql_fetch_assoc($sq_drr))
{
   echo $r_drr['drr_no'].'<br />';
   //file_put_contents($log_file_for_split, "DRR selected: ".$r_drr['drr_no']."\r\n", FILE_APPEND | LOCK_EX);
   mysql_select_db($to_db);
   $sq_drr1 = mysql_query("select drr_no from daily_recovery_register");
   $drr_no = mysql_num_rows($sq_drr1) + 1;
   $drr_no = 'DRR'.$drr_no;
   
   mysql_query("insert into daily_recovery_register values('$drr_no',	'$r_drr[date]',	'$r_drr[assigned_to]',	'$r_drr[created_by]',	'$r_drr[intime]',	'$r_drr[status]',	'$r_drr[generic_status]')");
   
   mysql_select_db($from_db);
  $sq_drr2 = mysql_query("select * from commitment_of_daily_recovery_register_details where drr_no='$r_drr[drr_no]'");
  while($r_drr2 = mysql_fetch_assoc($sq_drr2))
  {
    mysql_select_db($to_db);
	mysql_query("insert into commitment_of_daily_recovery_register_details values('$drr_no',	'$r_drr2[sir_no_drr]',	'$r_drr2[client_supplier_vendor_name]',	'$r_drr2[purpose]',	'$r_drr2[amount_outstanding]',	'$r_drr2[net_amount]', '$r_drr2[amount_recovered]',	'$r_drr2[commetment_date]',	'$r_drr2[remark]',	'$r_drr2[kms_working]',	'$r_drr2[kms]',	'$r_drr2[incentative_percent]',	'$r_drr2[incentative]',	'$r_drr2[intime]')");
  }
}
////// End Daily Recovery Register

echo "Daily Recovery Register completed";
//file_put_contents($log_file_for_split, "Daily Recovery Register completed "."\r\n", FILE_APPEND | LOCK_EX);

///////////// For client token
$sq_token = mysql_query("select * from client_info where generic_status!='Authorized By Admin' and  generic_status!='Approved By Manager'");
while($r_token = mysql_fetch_assoc($sq_token))
{
          echo $r_token['token_no'].'<br />';
   		  mysql_select_db($to_db);
		  $sq_token1 = mysql_query("select token_no from client_info");
		  $token_no = mysql_num_rows($sq_token1) + 1;
		  $token_no = 'T'.$token_no;
		  
		  mysql_query("insert into client_info values('$token_no',	'$r_token[date]',	'$r_token[client_name]',	'$r_token[company]',	'$r_token[contact_no]',	'$r_token[visitors_name]',	'$r_token[mob_no]',	'$r_token[in_time]',	'$r_token[out_time]',	'$r_token[email]',	'$r_token[client_replay]',	'$r_token[tan_reg]',	'$r_token[pan_reg]',	'$r_token[shopact_reg]',	'$r_token[shopact_renewal]',	'$r_token[shopact_cancellation]',	'$r_token[income_tax_return]',	'$r_token[vat_reg]',	'$r_token[status]',	'$r_token[department]',	'$r_token[visitor_remark]',	'$r_token[client_type]',	'$r_token[office_remark]',	'$r_token[attended_by]',	'$r_token[assigned_to]',	'$r_token[temp_count]',	'$r_token[approved_name]',	'$r_token[approved_date]',	'$r_token[approved_remarks]',	'$r_token[authorized_name]',	'$r_token[authorized_date]',	'$r_token[authorized_remarks]',	'$r_token[form_name]',	'$r_token[year]',	'$r_token[generic_status]')");
}

echo "Seperate client tokens completed";

///////////// End client token
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



//////////////////////////// For Pending Forms /////////////////////////////////////
/*
	  	    //////// For ITR TAX AUDIT
	  
	 		mysql_select_db($from_db);
		   $sq_itr1 = mysql_query("select * from itr_tax_audit where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_itr1 = mysql_fetch_assoc($sq_itr1))
		   {
		        mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_itr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_itr2 = mysql_query("select itr_no from itr_tax_audit");
				$itr_no = mysql_num_rows($sq_itr2) + 1;
				$itr_no = 'ITR'.$itr_no;
				
				
				
		        mysql_query("insert into itr_tax_audit values('$itr_no',	'$r_itr1[date]',	'$token_no',	'$r_itr1[name_of_the_firm]',	'$r_itr1[constitution]',	'$r_itr1[name_of_authorised_signatory]',	'$r_itr1[address_of_business_place1]',	'$r_itr1[address_of_business_place2]',	'$r_itr1[address_of_business_place3]',	'$r_itr1[address_of_business_place4]',	'$r_itr1[city]',	'$r_itr1[state]',	'$r_itr1[pincode]',	'$r_itr1[nature_of_business]',	'$r_itr1[account_maintained_by]',	'$r_itr1[lic_ppf]',	'$r_itr1[ulip_mutual_funds]',	'$r_itr1[educational_fees]',	'$r_itr1[housing_loan]',	'$r_itr1[mediclaim]',	'$r_itr1[donations]',	'$r_itr1[rent_paid]',	'$r_itr1[physically_handicapped]',	'$r_itr1[details_of_investment_during_year]',	'$r_itr1[details_of_assets_addition_during_year]',	'$r_itr1[explanation_of_bank_accounts]',	'$r_itr1[estimated_charges]',	'$r_itr1[details_of_bank_accounts]',	'$r_itr1[details_of_cash_deposited]',	'$r_itr1[check26]',	'$r_itr1[chk_advance_tax_and_tds_details]',	'$r_itr1[details_of_receipts_and_payments]',	'$r_itr1[details_of_abnormal_transactions]',	'$r_itr1[details_of_payment_of_statutory_dues]',	'$r_itr1[housing_loan_other_loan_statements]',	'$r_itr1[form_no_16]',	'$r_itr1[if_capital_asset_sold_purchase_details]',	'$r_itr1[if_nri_get_passport_copy]',	'$r_itr1[bill_no]',	'$r_itr1[bill_date]',	'$r_itr1[amount]',	'$r_itr1[prepared_by]',	'$r_itr1[work_done_by]',	'$r_itr1[approved_by]',	'$r_itr1[cust_code]',	'$r_itr1[year]',	'$r_itr1[pan_number]',	'$r_itr1[generic_status]',	'$r_itr1[form_status]',	'$r_itr1[details_of_investment_during_year_one]',	'$r_itr1[pan_no_for_donation]',	'$r_itr1[name_of_foundation]',	'$r_itr1[donation_amount]',	'$r_itr1[housing_loan_statements]',	'$r_itr1[housing_loan_interest_amount]',	'$r_itr1[housing_loan_principal_amount]',	'$r_itr1[housing_other_loan_statements_other]',	'$r_itr1[drawings_amount]',	'$r_itr1[shares_sale_purchase_ledger]',	'$r_itr1[sale_purchase_property_index2]',	'$r_itr1[income_from_other_interest]',	'$r_itr1[dividend]',	'$r_itr1[other_income]',	'$r_itr1[housing_loan_statements_other]',	'$r_itr1[housing_property]',	'$r_itr1[housing_property_amount]',	'$r_itr1[interest_on_housing_loan_amount]',	'$r_itr1[municipal_tax_paid_amount]',	'$r_itr1[other_expeness_amount]',	'$r_itr1[agricultural_income]',	'$r_itr1[exempt_income]',	'$r_itr1[if_nri_stay_182_days]',	'$r_itr1[txt_chk_lic_ppf]',	'$r_itr1[txt_chk_ulip_mutul_funds]',	'$r_itr1[txt_chk_education_fees]',	'$r_itr1[txt_chk_housing_loan]',	'$r_itr1[txt_chk_mediclaim]',	'$r_itr1[txt_chk_rent_paid]',	'$r_itr1[txt_chk_physically_handicapped]')");
				
				mysql_query("insert into forms_token values('itr_tax_audit',	'itr_no',	'$itr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_itr1[itr_no]', '$itr_no', 'ITR TAX AUDIT', '$r_itr1[year]', '$r_itr1[cust_code]', 'form')");
				  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		//   $sq_delete = mysql_query("delete from client_info where token_no='$r_itr1[token_no]'");
		//   $sq_delete = mysql_query("delete from itr_tax_audit where itr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_itr1[itr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$itr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_itr1[itr_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$itr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   
		   }

	  ///////// End ITR TAX AUDIT
	  
	  
 ///////For Luxury Tax Registration
	       mysql_select_db($from_db);
		   $sq_luxury_reg1 = mysql_query("select * from luxury_tax_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_luxury_reg1 = mysql_fetch_assoc($sq_luxury_reg1))
		   {
		   		mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_luxury_reg1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_luxury_reg1 = mysql_query("select ltr_no from luxury_tax_registration");
				$ltr_new_id = mysql_num_rows($sq_luxury_reg1) + 1;
				$ltr_new_id = 'LTR'.$ltr_new_id;
				
				
				
		        mysql_query("insert into luxury_tax_registration values('$ltr_new_id',	'$r_luxury_reg1[date]',	'$token_no',	'$r_luxury_reg1[name_of_the_firm]',	'$r_luxury_reg1[rd_constitution]',	'$r_luxury_reg1[name_of_authorized_signatory]',	'$r_luxury_reg1[address_of_business_place1]',	'$r_luxury_reg1[address_of_business_place2]',	'$r_luxury_reg1[address_of_business_place3]',	'$r_luxury_reg1[address_of_business_place4]',	'$r_luxury_reg1[city]',	'$r_luxury_reg1[state]',	'$r_luxury_reg1[pin_code]',	'$r_luxury_reg1[electricity_bill_owned_b]',	'$r_luxury_reg1[muncipal_tax_reciept_owned_b]',	'$r_luxury_reg1[passport_owned_b]',	'$r_luxury_reg1[driving_license_owned_b]',	'$r_luxury_reg1[election_card_owned_b]',	'$r_luxury_reg1[other_owned_b]',	'$r_luxury_reg1[txt_other_owned_b]',	'$r_luxury_reg1[electricity_bill_rented_b]',	'$r_luxury_reg1[muncipal_tax_reciept_rented_b]',	'$r_luxury_reg1[certificate_rented_b]',	'$r_luxury_reg1[other_rented_b]',	'$r_luxury_reg1[txt_other_rented_b]',	'$r_luxury_reg1[electricity_bill_owned_a]',	'$r_luxury_reg1[muncipal_tax_reciept_owned_a]',	'$r_luxury_reg1[passport_owned_a]',	'$r_luxury_reg1[driving_license_owned_a]',	'$r_luxury_reg1[election_card_owned_a]',	'$r_luxury_reg1[other_owned_a]',	'$r_luxury_reg1[txt_other_owned_a]',	'$r_luxury_reg1[electricity_bill_rented_a]',	'$r_luxury_reg1[muncipal_tax_reciept_rented_a]',	'$r_luxury_reg1[certificate_rented_a]',	'$r_luxury_reg1[other_rented_a]',	'$r_luxury_reg1[txt_other_rented_a]',	'$r_luxury_reg1[date_of_commencement]',	'$r_luxury_reg1[estimated_charges]',	'$r_luxury_reg1[rd_shop_act_license]',	'$r_luxury_reg1[rd_grampanchayat_noc]',	'$r_luxury_reg1[rd_pan_proprietor]',	'$r_luxury_reg1[rd_pan_premises]',	'$r_luxury_reg1[nature_busi_lodge]',	'$r_luxury_reg1[nature_busi_num_room]',	'$r_luxury_reg1[nature_busi_rent_per_day]',	'$r_luxury_reg1[name_of_bank]',	'$r_luxury_reg1[branch]',	'$r_luxury_reg1[account_number]',	'$r_luxury_reg1[micr_code]',	'$r_luxury_reg1[rd_photo_signatory]',	'$r_luxury_reg1[rd_partnership_deed]',	'$r_luxury_reg1[rd_memorandum_and_articles_of_association]',	'$r_luxury_reg1[prof_tax_num]',	'$r_luxury_reg1[prepared_by]',	'$r_luxury_reg1[work_done_by]',	'$r_luxury_reg1[cust_code]',	'$r_luxury_reg1[year]',	'$r_luxury_reg1[pan_number]',	'$r_luxury_reg1[generic_status]',	'$r_luxury_reg1[form_status]')");
				
				mysql_query("insert into forms_token values('luxury_tax_registration',	'ltr_no',	'$ltr_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_luxury_reg1[ltr_no]', '$ltr_new_id', 'LUXURY TAX REGISTRATION', '$r_luxury_reg1[year]', '$r_luxury_reg1[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_luxury_reg1[token_no]'");
		 //  $sq_delete = mysql_query("delete from luxury_tax_registration where ltr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_luxury_reg1[ltr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$ltr_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_luxury_reg1[ltr_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$ltr_new_id',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		  
		   }
		    
		// End Luxury tax registration
		   ////////////////////End Luxury tax registration
		   /////Service Tax Registration
		mysql_select_db($from_db);
		   $sq_str_reg = mysql_query("select * from service_tax_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_str_reg = mysql_fetch_assoc($sq_str_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_str_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_str_reg1 = mysql_query("select str_no from service_tax_registration");
				$str_new_id = mysql_num_rows($sq_str_reg1) + 1;
				$str_new_id = 'STR'.$str_new_id;
				
				
		        mysql_query("insert into service_tax_registration values('$str_new_id',	'$r_str_reg[date]',	'$r_str_reg[nwr_no]',	'$r_str_reg[vn_no]',	'$token_no',	'$r_str_reg[name_of_firm]',	'$r_str_reg[penalty_rs]',	'$r_str_reg[constitution]',	'$r_str_reg[name_of_authorised_signatory]',	'$r_str_reg[address_of_business_place]',	'$r_str_reg[business_proof_if_owned_electricity_bill]',	'$r_str_reg[business_proof_if_owned_muncipal_tax_receipt]',	'$r_str_reg[business_proof_if_owned_passport]',	'$r_str_reg[business_proof_if_owned_drive_licence]',	'$r_str_reg[business_proof_if_rented_electricity_bill]',	'$r_str_reg[business_proof_if_rented_muncipal_tax_receipt]',	'$r_str_reg[business_proof_if_rented_rent_agreement]',	'$r_str_reg[business_proof_if_rented_no_objection_certificate]',	'$r_str_reg[business_proof_if_rented_other]',	'$r_str_reg[business_proof_if_rented_other_desc]',	'$r_str_reg[address_proof_if_owned_electricity_bill]',	'$r_str_reg[address_proof_if_owned_muncipal_tax_receipt]',	'$r_str_reg[address_proof_if_owned_passport]',	'$r_str_reg[address_proof_if_owned_drive_licence]',	'$r_str_reg[address_proof_if_owned_election_card]',	'$r_str_reg[address_rented_if_owned_electricity_bill]',	'$r_str_reg[address_rented_if_owned_muncipal_tax_receipt]',	 '$r_str_reg[address_rented_if_owned_rent_agreement]',	'$r_str_reg[address_rented_if_owned_no_objection_certificate]',	'$r_str_reg[address_rented_if_owned_other]',	'$r_str_reg[address_rented_if_owned_other_desc]',	'$r_str_reg[date_of_commencement_of_business]',	'$r_str_reg[estimated_charges]',	'$r_str_reg[amount_received]',	'$r_str_reg[amount]',	'$r_str_reg[amount_by]',	'$r_str_reg[bank]',	'$r_str_reg[bank_branch]',	'$r_str_reg[cheque_no]',	'$r_str_reg[cheque_date]',	'$r_str_reg[shop_act_licence]',	'$r_str_reg[grampanchayat_no_objection_certificate]',	'$r_str_reg[pan_of_proprietor]',	'$r_str_reg[partnership]',	'$r_str_reg[pvt_ltd_company]',	'$r_str_reg[director]',	'$r_str_reg[nature_of_service]',	'$r_str_reg[branch_of_business]',	'$r_str_reg[name_of_bank]',	'$r_str_reg[branch_of_bank]',	'$r_str_reg[account_no]',	'$r_str_reg[micr_code]',	'$r_str_reg[partnership_deed]',	'$r_str_reg[memorandum_of_association]',	'$r_str_reg[profession_tax_no]',	'$r_str_reg[prepared_by]',	'$r_str_reg[work_done_by]',	'$r_str_reg[approved_by_client]',	'$r_str_reg[sanctioned_by]',	'$r_str_reg[cust_code]',	'$r_str_reg[year]', '$r_str_reg[generic_status]',	'$r_str_reg[form_status]',	'$r_str_reg[pan_no]')");
				
				mysql_query("insert into forms_token values('service_tax_registration',	'str_no',	'$str_new_id',	'$token_no',  '')");				
				
				mysql_query("insert into rename_records values('$r_str_reg[str_no]', '$str_new_id', 'SERVICE TAX REGISTRATION', '$r_str_reg[year]', '$r_str_reg[cust_code]', 'form')");
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   //$sq_delete = mysql_query("delete from client_info where token_no='$r_str_reg[token_no]'");
		  //$sq_delete = mysql_query("delete from service_tax_registration where str_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_str_reg[str_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$str_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_str_reg[str_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$str_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		}
		   
		  ////////End service tax registration
	  ///////// For will
	  
	 mysql_select_db($from_db);
		   $sq_will1 = mysql_query("select * from will where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_will1 = mysql_fetch_assoc($sq_will1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_will1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_will2 = mysql_query("select will_no from will");
				$will_no = mysql_num_rows($sq_will2) + 1;
				$will_no = 'W'.$will_no;
				
				
				
		        mysql_query("insert into will values('$will_no',	'$r_will1[date]',	'$token_no',	'$r_will1[name_of_the_person_making_will]',	'$r_will1[age_of_will_making_person]',	'$r_will1[residential_address]',	'$r_will1[residential_address2]',	'$r_will1[residential_address3]',	'$r_will1[residential_address4]',	'$r_will1[city]',	'$r_will1[state]',	'$r_will1[pin_code]',	'$r_will1[reason_for_making_will]',	'$r_will1[details_of_loan]',	'$r_will1[nomination_made_on_assets_and_investments]',	'$r_will1[if_yes_nomination]',	'$r_will1[medical_certificate_from_doctor]',	'$r_will1[estimated_charges]',	'$r_will1[details_cash_in_hand]',	'$r_will1[previous_will_is_made]',	'$r_will1[why_changes_required]',	'$r_will1[executor_of_will]',	'$r_will1[custody_of_will]',	'$r_will1[bill_no]',	'$r_will1[bill_date]',	'$r_will1[amount]',	'$r_will1[prepared_by]',	'$r_will1[work_done_by]',	'$r_will1[approved_by]',	'$r_will1[cust_code]',	'$r_will1[year]',	'$r_will1[pan_number]',	'$r_will1[generic_status]',	'$r_will1[form_status]')");
				
				mysql_query("insert into forms_token values('will',	'will_no',	'$will_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_will1[will_no]', '$will_no', 'WILL', '$r_will1[year]', '$r_will1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_will3 = mysql_query("select * from will_assets where will_no='$r_will1[will_no]'");
				while($r_will3 = mysql_fetch_assoc($sq_will3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into will_assets values('$will_no',	'$r_will3[sir_no]',	'$r_will3[name_of_assets]',	'$r_will3[closing_book_value]',	'$r_will3[market_value]',	'$r_will3[name_of_nominee]',	'$r_will3[benficiery_transferred]',	'$r_will3[relation_with_benficiery]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_will4 = mysql_query("select * from will_bank_details where will_no='$r_will1[will_no]'");
				while($r_will4 = mysql_fetch_assoc($sq_will4))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into will_bank_details values('$will_no',	'$r_will4[sr_no]',	'$r_will4[name_of_bank]',	'$r_will4[bank_account_no]',	'$r_will4[amount]',	'$r_will4[nominee]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_will5 = mysql_query("select * from will_liability where will_no='$r_will1[will_no]'");
				while($r_will5 = mysql_fetch_assoc($sq_will5))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into will_liability values('$will_no',	'$r_will5[sr_no]',	'$r_will5[name_of_liability]',	'$r_will5[closing_book_value]',	'$r_will5[market_value]',	'$r_will5[name_of_nominee]',	'$r_will5[benficiery_transferred]',	'$r_will5[relation_with_benficiery]')");
				}
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   
		//   $sq_delete = mysql_query("delete from client_info where token_no='$r_will1[token_no]'");
		 //  $sq_delete = mysql_query("delete from will where will_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_will1[will_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$will_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_will1[will_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$will_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		  
		   }

	  //// End of Will
	  
	  ///// For Gift Deed
	  	mysql_select_db($from_db);
		   $sq_gd1 = mysql_query("select * from gift_deed where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_gd1 = mysql_fetch_assoc($sq_gd1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_gd1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_gd2 = mysql_query("select gd_no from gift_deed");
				$gd_no = mysql_num_rows($sq_gd2) + 1;
				$gd_no = 'GD'.$gd_no;
				
				
				
		        mysql_query("insert into gift_deed values('$gd_no',	'$r_gd1[date]',	'$token_no',	'$r_gd1[name_of_the_person_giving_gift]',	'$r_gd1[age_of_person_giving_gift]',	'$r_gd1[residential_address]',	'$r_gd1[residential_address2]',	'$r_gd1[residential_address3]',	'$r_gd1[residential_address4]',	'$r_gd1[city]',	'$r_gd1[state]',	'$r_gd1[pin_code]',	'$r_gd1[reason_for_gift]',	'$r_gd1[ownership_and_possession_of_the_property]',	'$r_gd1[stamp_paper]',	'$r_gd1[witness1]',	'$r_gd1[witness2]',	'$r_gd1[gift_deed_registered]',	'$r_gd1[estimated_charges]',	'$r_gd1[bill_no]',	'$r_gd1[bill_date]',	'$r_gd1[amount]',	'$r_gd1[prepared_by]',	'$r_gd1[work_done_by]',	'$r_gd1[approved_by]',	'$r_gd1[cust_code]',	'$r_gd1[year]',	'$r_gd1[pan_number]',	'$r_gd1[generic_status]',	'$r_gd1[form_status]',	'$r_gd1[ownership_and_possession_gift]')");
				
				mysql_query("insert into forms_token values('gift_deed',	'gd_no',	'$gd_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_gd1[gd_no]', '$gd_no', 'GIFT DEED', '$r_gd1[year]', '$r_gd1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_gd3 = mysql_query("select * from gift_deed_details where gd_no='$r_gd1[gd_no]'");
				while($r_gd3 = mysql_fetch_assoc($sq_gd3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into gift_deed_details values('$gd_no',	'$r_gd3[sr_no]',	'$r_gd3[gift_to_be_given]',	'$r_gd3[details]',	'$r_gd3[movable_inmovable]',	'$r_gd3[category]',	'$r_gd3[approx_value]',	'$r_gd3[valued_by]',	'$r_gd3[beneficiery_to_whom_gift_is_given]',	'$r_gd3[relation_with_beneficiery]')");
				}
				
				  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		  // $sq_delete = mysql_query("delete from client_info where token_no='$r_gd1[token_no]'");
		  // $sq_delete = mysql_query("delete from gift_deed where gd_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_gd1[gd_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$gd_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_gd1[gd_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$gd_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
	 }
	  ///// End Gift Deed
	  
	  
	  //////// For Receipt and payment
	  
	       mysql_select_db($from_db);
		   $sq_tpr1 = mysql_query("select * from tax_payment_register where generic_status!='Approved By GM' and generic_status!='Authorized By Admin' and generic_status!='Approved By Manager'");
		   while($r_tpr1 = mysql_fetch_assoc($sq_tpr1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_tpr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_tpr2 = mysql_query("select tpr_no from tax_payment_register");
				$tpr_no = mysql_num_rows($sq_tpr2) + 1;
				$tpr_no = 'TPR'.$tpr_no;
				
				
				
		        mysql_query("insert into tax_payment_register values('$tpr_no',	'$r_tpr1[date]',	'$token_no',	'$r_tpr1[payment_details]',	'$r_tpr1[cin_no]',	'$r_tpr1[period]',	'$r_tpr1[period_to]',	'$r_tpr1[name_client]',	'$r_tpr1[company]',	'$r_tpr1[pan_number]',	'$r_tpr1[year]',	'$r_tpr1[cust_code]',	'$r_tpr1[income_tax]',	'$r_tpr1[vat]',	'$r_tpr1[service_tax]',	'$r_tpr1[tds]',	'$r_tpr1[prof_tax]',	'$r_tpr1[interest]',	'$r_tpr1[e_payment_charges]',	'$r_tpr1[fees_other]',	'$r_tpr1[total]',	'$r_tpr1[cheque_number]',	'$r_tpr1[cheque_date]',	'$r_tpr1[bank]',	'$r_tpr1[branch]',	'$r_tpr1[receiver]',	'$r_tpr1[attended_by]',	'$r_tpr1[authorised_by]',	'$r_tpr1[generic_status]',	'$r_tpr1[form_status]',	'$r_tpr1[grand_total]',	'$r_tpr1[payment_total]',	'$r_tpr1[net_amount]')");
				
				mysql_query("insert into forms_token values('tax_payment_register',	'tpr_no',	'$tpr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_tpr1[tpr_no]', '$tpr_no', 'RECEIPT AND PAYMENT', '$r_tpr1[year]', '$r_tpr1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_tpr3 = mysql_query("select * from tax_payment_details where reciept_no='$r_tpr1[tpr_no]'");
				while($r_tpr3 = mysql_fetch_assoc($sq_tpr3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into tax_payment_details values('$tpr_no', '$r_tpr3[sir_no]',	'$r_tpr3[task_name]',	'$r_tpr3[period_from]',	'$r_tpr3[period_to]',	'$r_tpr3[task_amount]',	'$r_tpr3[interst_amount]',	'$r_tpr3[e_payment]',	'$r_tpr3[fees]',	'$r_tpr3[misc]',	'$r_tpr3[total]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_tpr4 = mysql_query("select * from tax_payment_amount_details where tpr_no='$r_tpr1[tpr_no]'");
				while($r_tpr4 = mysql_fetch_assoc($sq_tpr4))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into tax_payment_amount_details values('$tpr_no', '$r_tpr4[sr_no]',	'$r_tpr4[task_name]',	'$r_tpr4[from_period_payment]',	'$r_tpr4[to_period_payment]',	'$r_tpr4[payment_amount]',	'$r_tpr4[payment_interest_amount]',	'$r_tpr4[total_payment_amount]',	'$r_tpr4[payment_date]',	'$r_tpr4[cin_number]')");
				}
			  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		  // $sq_delete = mysql_query("delete from client_info where token_no='$r_tpr1[token_no]'");
		  // $sq_delete = mysql_query("delete from tax_payment_register where gd_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_tpr1[tpr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$tpr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_tpr1[tpr_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$tpr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		 
		  
		 }
	  ///////// End Receipt and payment
	  
	   //////// VAT CST Registration
	  
	mysql_select_db($from_db);
		   $sq_vct1 = mysql_query("select * from vat_cst_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_vct1 = mysql_fetch_assoc($sq_vct1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_vct1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_vct2 = mysql_query("select vct_no from vat_cst_registration");
				$vct_no = mysql_num_rows($sq_vct2) + 1;
				$vct_no = 'VCT'.$vct_no;
				
				
				
		        mysql_query("insert into vat_cst_registration values('$vct_no', '$r_vct1[date]',	'$token_no',	'$r_vct1[name_of_the_firm]',	'$r_vct1[penalty]',	'$r_vct1[constitution]',	'$r_vct1[name_of_authorized_signatory]',	'$r_vct1[address_of_business_place1]',	'$r_vct1[address_of_business_place2]', '$r_vct1[address_of_business_place3]',	'$r_vct1[address_of_business_place4]',	'$r_vct1[city]',	'$r_vct1[state]',	'$r_vct1[pin_code]',	'$r_vct1[electricity_bill_owned_b]',	'$r_vct1[muncipal_tax_reciept_owned_b]',	'$r_vct1[passport_owned_b]',	'$r_vct1[driving_license_owned_b]',	'$r_vct1[other_owned_b]',	'$r_vct1[txt_other_owned_b]',	'$r_vct1[electricity_bill_rented_b]',	'$r_vct1[muncipal_tax_reciept_rented_b]',	'$r_vct1[certificate_rented_b]',	'$r_vct1[other_rented_b]',	'$r_vct1[txt_other_rented_b]',	'$r_vct1[electricity_bill_owned_r]',	'$r_vct1[muncipal_tax_reciept_owned_r]',	'$r_vct1[passport_owned_r]',	'$r_vct1[driving_license_owned_r]',	'$r_vct1[election_card_owned_r]',	'$r_vct1[other_owned_r]',	'$r_vct1[txt_other_owned_r]',	'$r_vct1[electricity_bill_rented_r]',	'$r_vct1[muncipal_tax_reciept_rented_r]',	'$r_vct1[certificate_rented_r]',	'$r_vct1[other_rented_r]',	'$r_vct1[txt_other_rented_r]',	'$r_vct1[date_of_commencement]',	'$r_vct1[estimated_charges]',	'$r_vct1[shop_act_license]',	'$r_vct1[grampanchayat_noc]',	'$r_vct1[pan]',	'$r_vct1[pan_number]',	'$r_vct1[pan_of_premisis]',	'$r_vct1[premisis_pan_number]',	'$r_vct1[additional_place_of_business]',	'$r_vct1[place_name]',	'$r_vct1[name_of_bank]',	'$r_vct1[branch]',	'$r_vct1[account_number]',	'$r_vct1[micr_code]',	'$r_vct1[type_of_registration]',	'$r_vct1[exceeding_turnover]',	'$r_vct1[sale_purchase_bill]',	'$r_vct1[photo]',	'$r_vct1[partnership_deed]',	'$r_vct1[memorandum_and_articles_of_association]',	'$r_vct1[profession_tax_no]',	'$r_vct1[prepared_by]',	'$r_vct1[work_done_by]',	'$r_vct1[type_of_constitution]',	'$r_vct1[status_of_signatory]',	'$r_vct1[comosition]',	'$r_vct1[comosition_payble]',	'$r_vct1[chnage_in_constitution]',	'$r_vct1[cmb_chnage_in_constitution]',	'$r_vct1[part_transfer_of_business]',	'$r_vct1[cmb_part_transfer_of_business]',	'$r_vct1[full_transfer_of_business]',	'$r_vct1[cmb_full_transfer_of_business]',	'$r_vct1[voluntary_registration]',	'$r_vct1[name_of_introducing_dealer]',	'$r_vct1[tin_of_introducing_dealer_under_act]',	'$r_vct1[date_of_effect_which]',	'$r_vct1[exceeding_turnover_limit]',	'$r_vct1[main_nature]',	'$r_vct1[part_nature]',	'$r_vct1[cust_code]',	'$r_vct1[year]',	'$r_vct1[generic_status]',	'$r_vct1[form_status]',	'$r_vct1[owner_no_objection_certificate_business_place]',	'$r_vct1[owner_no_objection_certificate_address_place]',	'$r_vct1[chnage_in_constitution_with_effect_from]',	'$r_vct1[chnage_in_constitution_rc_no]',	'$r_vct1[part_transfer_of_business_tin]',	'$r_vct1[part_transfer_of_business_with_effect_from]',	'$r_vct1[full_transfer_of_business_with_effect]',	'$r_vct1[full_transfer_of_business_tin]')");
				
				mysql_query("insert into forms_token values('vat_cst_registration',	'vct_no',	'$vct_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_vct1[vct_no]', '$vct_no', 'VAT AND CST REGISTRATION', '$r_vct1[year]', '$r_vct1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_vct3 = mysql_query("select * from vat_cst_sales where vct_no='$r_vct1[vct_no]'");
				while($r_vct3 = mysql_fetch_assoc($sq_vct3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into vat_cst_sales values('$vct_no', '$r_vct3[sr_no]',	'$r_vct3[date_of_sale]',	'$r_vct3[bill_no]',	'$r_vct3[name_and_address_of_the_vender]',	'$r_vct3[commodity]',	'$r_vct3[amount]')");
				}
				
				
				
				mysql_select_db($from_db);
				$sq_vct4 = mysql_query("select * from vat_cst_purchase where vct_no='$r_vct1[vct_no]'");
				while($r_vct4 = mysql_fetch_assoc($sq_vct4))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into vat_cst_purchase values('$vct_no', '$r_vct4[sr_no]',	'$r_vct4[date_of_purchase]',	'$r_vct4[bill_no]',	'$r_vct4[name_and_address_of_vender]',	'$r_vct4[rc_no]',	'$r_vct4[commodity]',	'$r_vct4[amount]')");
				}
				
			  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_vct1[token_no]'");
		 //  $sq_delete = mysql_query("delete from vat_cst_registration where vct_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_vct1[vct_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$vct_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_vct1[vct_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$vct_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		 
		 }
	  ///////// End vat cst registration
	  
	  
	  	   //////// For C Form
	  
	 mysql_select_db($from_db);
		   $sq_cfr1 = mysql_query("select * from c_form_register where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_cfr1 = mysql_fetch_assoc($sq_cfr1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_cfr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_cfr2 = mysql_query("select cfr_no from c_form_register");
				$cfr_no = mysql_num_rows($sq_cfr2) + 1;
				$cfr_no = 'CFR'.$cfr_no;
				
				
				
		        mysql_query("insert into c_form_register values('$cfr_no',	'$r_cfr1[date]',	'$token_no',	'$r_cfr1[name_of_the_firm]',	'$r_cfr1[rd_constitution]',	'$r_cfr1[name_of_authorized_signatory]',	'$r_cfr1[address_of_business_place1]',	'$r_cfr1[address_of_business_place2]',	'$r_cfr1[address_of_business_place3]',	'$r_cfr1[address_of_business_place4]',	'$r_cfr1[city]',	'$r_cfr1[state]',	'$r_cfr1[pincode]',	'$r_cfr1[pan_number]',	'$r_cfr1[year]',	'$r_cfr1[cust_code]',	'$r_cfr1[cms_purchases_bill]',	'$r_cfr1[shown_vat_return_Not_revised_return]',	'$r_cfr1[vat_challan_paid]',	'$r_cfr1[estimated_charges]',	'$r_cfr1[prepared_by]',	'$r_cfr1[work_done_by]',	'$r_cfr1[generic_status]',	'$r_cfr1[form_status]')");
				
				mysql_query("insert into forms_token values('c_form_register',	'cfr_no',	'$cfr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_cfr1[cfr_no]', '$cfr_no', 'C FORM', '$r_cfr1[year]', '$r_cfr1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_cfr3 = mysql_query("select * from cms_purchase_bill where cfr_no='$r_cfr1[cfr_no]'");
				while($r_cfr3 = mysql_fetch_assoc($sq_cfr3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into cms_purchase_bill values('$cfr_no',	'$r_cfr3[name_of_the_form_issuing_dealer]',	'$r_cfr3[email_id]',	'$r_cfr3[cst_tin_no]',	'$r_cfr3[location_of_main_pob]',	'$r_cfr3[date_of_application]',	'$r_cfr3[mob_no]')");
				}
				
				
				
				mysql_select_db($from_db);
				$sq_cfr4 = mysql_query("select * from  cms_purchase_bill_lines where cfr_no='$r_cfr1[cfr_no]'");
				while($r_cfr4 = mysql_fetch_assoc($sq_cfr4))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into  cms_purchase_bill_lines values('$cfr_no',	'$r_cfr4[sr_no]',	'$r_cfr4[form_type]',	'$r_cfr4[name_of_the_form_accepting_dealer]',	'$r_cfr4[cst_rc]',	'$r_cfr4[period_of_transaction_from]',	'$r_cfr4[period_of_transaction_to]',	'$r_cfr4[total_no_transaction]',	'$r_cfr4[total_value_of_transaction_including_tax]',	'$r_cfr4[description_of_goods]',	'$r_cfr4[email_id]',	'$r_cfr4[mob_no]')");
				}
				
			  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		  // $sq_delete = mysql_query("delete from client_info where token_no='$r_cfr1[token_no]'");
		  // $sq_delete = mysql_query("delete from c_form_register where cfr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_cfr1[cfr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$cfr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_cfr1[cfr_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$cfr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		  
		  
		 }
	  ///////// End C form
	  
	  
	  
	  
	  	   //////// For partnership dissolution
	  mysql_select_db($from_db);
		   $sq_pd1 = mysql_query("select * from partnership_dissolution where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_pd1 = mysql_fetch_assoc($sq_pd1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pd1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_pd2 = mysql_query("select pd_no from partnership_dissolution");
				$pd_no = mysql_num_rows($sq_pd2) + 1;
				$pd_no = 'PD'.$pd_no;
				
				
				
		        mysql_query("insert into partnership_dissolution values('$pd_no',	'$r_pd1[date]',	'$token_no',	'$r_pd1[name_partnership_firm]',	'$r_pd1[date_diss]',	'$r_pd1[reasion_diss]',	'$r_pd1[detail_of_diss]',	'$r_pd1[rdb_firm_regi]',	'$r_pd1[obtain_ori_partnership_deed]',	'$r_pd1[address_firm1]',	'$r_pd1[address_firm2]',	'$r_pd1[address_firm3]',	'$r_pd1[address_firm4]',	'$r_pd1[city]',	'$r_pd1[state]',	'$r_pd1[pincode]',	'$r_pd1[pro_sharing_ratio]',	'$r_pd1[signed_all_partners]',	'$r_pd1[estimated_charges]',	'$r_pd1[prepared_by]',	'$r_pd1[work_done_by]',	'$r_pd1[cust_code]',	'$r_pd1[year]',	'$r_pd1[upload_file]',	'$r_pd1[pan_number]',	'$r_pd1[generic_status]',	'$r_pd1[form_status]')");
				
				mysql_query("insert into forms_token values('partnership_dissolution',	'pd_no',	'$pd_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_pd1[pd_no]', '$pd_no', 'PARTNERSHIP DISSOLUTION', '$r_pd1[year]', '$r_pd1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_pd3 = mysql_query("select * from partnership_dissolution_assets where pd_no='$r_pd1[pd_no]'");
				while($r_pd3 = mysql_fetch_assoc($sq_pd3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into partnership_dissolution_assets values('$pd_no',	'$r_pd3[sr_no]',	'$r_pd3[name_of_assets]',	'$r_pd3[book_value]',	'$r_pd3[market_value]',	'$r_pd3[mode_of_distribution]')");
				}
				
				
				
				mysql_select_db($from_db);
				$sq_pd4 = mysql_query("select * from  partnership_dissolution_liabilities where pd_no='$r_pd1[pd_no]'");
				while($r_pd4 = mysql_fetch_assoc($sq_pd4))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into  partnership_dissolution_liabilities values('$pd_no',	'$r_pd4[sr_no]',	'$r_pd4[name_of_liabilities]',	'$r_pd4[book_value]',	'$r_pd4[market_value]',	'$r_pd4[mode_of_distribution]')");
				}
				
			 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		  // $sq_delete = mysql_query("delete from client_info where token_no='$r_pd1[token_no]'");
		  // $sq_delete = mysql_query("delete from partnership_dissolution where pd_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_pd1[pd_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$pd_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_pd1[pd_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$pd_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		 
		 }
	  ///////// End Partnership dissolution
	  
	  
	  
	  
	  	   //////// For SSI Registration
mysql_select_db($from_db);
		   $sq_ssir1 = mysql_query("select * from ssi_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_ssir1 = mysql_fetch_assoc($sq_ssir1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_ssir1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_ssir2 = mysql_query("select ssir_no from ssi_registration");
				$ssir_no = mysql_num_rows($sq_ssir2) + 1;
				$ssir_no = 'SSIR'.$ssir_no;
				
				
				
		        mysql_query("insert into ssi_registration values('$ssir_no',	'$r_ssir1[date]',	'$token_no',	'$r_ssir1[name_of_the_firm]',	'$r_ssir1[constitution]',	'$r_ssir1[name_of_authorized_signatory]',	'$r_ssir1[address_of_business_place1]',	'$r_ssir1[address_of_business_place2]',	'$r_ssir1[address_of_business_place3]',	'$r_ssir1[address_of_business_place4]',	'$r_ssir1[city]',	'$r_ssir1[state]',	'$r_ssir1[pin_code]',	'$r_ssir1[electricity_bill_owned_b]',	'$r_ssir1[muncipal_tax_reciept_owned_b]',	'$r_ssir1[passport_owned_b]',	'$r_ssir1[driving_license_owned_b]',	'$r_ssir1[election_card_owned_b]',	'$r_ssir1[other_owned_b]',	'$r_ssir1[txt_other_owned_b]',	'$r_ssir1[electricity_bill_rented_b]',	'$r_ssir1[muncipal_tax_reciept_rented_b]',	'$r_ssir1[certificate_rented_b]',	'$r_ssir1[other_rented_b]',	'$r_ssir1[txt_other_rented_b]',	'$r_ssir1[electricity_bill_owned_r]',	'$r_ssir1[muncipal_tax_reciept_owned_r]',	'$r_ssir1[passport_owned_r]',	'$r_ssir1[driving_license_owned_r]',	'$r_ssir1[election_card_owned_r]',	'$r_ssir1[electricity_bill_rented_r]',	'$r_ssir1[other_owned_r]',	'$r_ssir1[txt_other_owned_r]',	'$r_ssir1[muncipal_tax_reciept_rented_r]',	'$r_ssir1[certificate_rented_r]',	'$r_ssir1[other_rented_r]',	'$r_ssir1[txt_other_rented_r]',	'$r_ssir1[date_of_commencement]',	'$r_ssir1[estimated_charges]',	'$r_ssir1[shop_act_license]',	'$r_ssir1[grampanchayat_noc]',	'$r_ssir1[pan]',	'$r_ssir1[pan_text]',	'$r_ssir1[details_of_plant_and_machinary_owned]',	'$r_ssir1[place_of_business]',	'$r_ssir1[place_of_business_text]',	'$r_ssir1[name_of_bank]',	'$r_ssir1[branch]',	'$r_ssir1[account_number]',	'$r_ssir1[micr_code]',	'$r_ssir1[request_letter]',	'$r_ssir1[electricity_load_in_factory]',	'$r_ssir1[partnership_deed]',	'$r_ssir1[memorandum_and_articles_of_association]',	'$r_ssir1[prepared_by]',	'$r_ssir1[work_done_by]',	'$r_ssir1[cust_code]',	'$r_ssir1[year]',	'$r_ssir1[pan_number]',	'$r_ssir1[generic_status]',	'$r_ssir1[form_status]',	'$r_ssir1[area_of_location]',	'$r_ssir1[nature_of_activity]',	'$r_ssir1[land]',	'$r_ssir1[building]',	'$r_ssir1[plant_and_machinery]',	'$r_ssir1[other_fixed_asset]',	'$r_ssir1[total]',	'$r_ssir1[investment_in_plant_and_machinery]',	'$r_ssir1[total_value]',	'$r_ssir1[hp]',	'$r_ssir1[kw]',	'$r_ssir1[managerial_and_officer_staff]',	'$r_ssir1[supervisory_and_workers]',	'$r_ssir1[whether_reg_under_factories_act]',	'$r_ssir1[nature_of_operation]',	'$r_ssir1[commodity_dealt_in]',	'$r_ssir1[category_of_business]',	'$r_ssir1[annual_turn_over]',	'$r_ssir1[annual_production]',	'$r_ssir1[annual_production_in_units]',	'$r_ssir1[date_of_intallation_machinery]',	'$r_ssir1[stamp_and_signature_on_form]',	'$r_ssir1[owner_no_objection_certificate_if_rented_business_place]',	'$r_ssir1[owner_no_objection_certificate_if_rented]')");
				
				mysql_query("insert into forms_token values('ssi_registration',	'ssir_no',	'$ssir_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_ssir1[ssir_no]', '$ssir_no', 'SSI REGISTRATION', '$r_ssir1[year]', '$r_ssir1[cust_code]', 'form')");
				
				mysql_select_db($from_db);
				$sq_ssir3 = mysql_query("select * from ssi_reg_raw_material_requirement where ssi_no='$r_ssir1[ssir_no]'");
				while($r_ssir3 = mysql_fetch_assoc($sq_ssir3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into ssi_reg_raw_material_requirement values('$ssir_no',	'$r_ssir3[sr_no]',	'$r_ssir3[name]',	'$r_ssir3[item_code]',	'$r_ssir3[imported_indigenous]',	'$r_ssir3[annual_consumption_value]')");
				}
				  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		  // $sq_delete = mysql_query("delete from client_info where token_no='$r_ssir1[token_no]'");
		 //  $sq_delete = mysql_query("delete from ssi_registration where ssir_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_ssir1[ssir_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$ssir_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_ssir1[ssir_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$ssir_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		 
		  
		 }
	  ///////// End SSI Registration
	  
	  
	  
	  
	  	   //////// For ITR Salary
	  
	       mysql_select_db($from_db);
		   $sq_itr1 = mysql_query("select * from itr_salary where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_itr1 = mysql_fetch_assoc($sq_itr1))
		   {
		        mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_itr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_itr2 = mysql_query("select itr_no from itr_salary");
				$itr_no = mysql_num_rows($sq_itr2) + 1;
				$itr_no = 'ITR'.$itr_no;
				
				
				
		        mysql_query("insert into itr_salary values('$itr_no',	'$r_itr1[date]',	'$token_no',	'$r_itr1[name_of_the_firm]',	'$r_itr1[constitution]',	'$r_itr1[name_of_authorised_signatory]',	'$r_itr1[address_of_business_place1]',	'$r_itr1[address_of_business_place2]',	'$r_itr1[address_of_business_place3]',	'$r_itr1[address_of_business_place4]',	'$r_itr1[city]',	'$r_itr1[state]',	'$r_itr1[pincode]',	'$r_itr1[nature_of_business]',	'$r_itr1[account_maintained_by]',	'$r_itr1[lic_ppf]',	'$r_itr1[ulip_mutual_funds]',	'$r_itr1[educational_fees]',	'$r_itr1[housing_loan]',	'$r_itr1[mediclaim]',	'$r_itr1[donations]',	'$r_itr1[rent_paid]',	'$r_itr1[physically_handicapped]',	'$r_itr1[details_of_investment_during_year]',	'$r_itr1[details_of_assets_addition_during_year]',	'$r_itr1[explanation_of_bank_accounts]',	'$r_itr1[estimated_charges]',	'$r_itr1[details_of_bank_accounts]',	'$r_itr1[details_of_cash_deposited]',	'$r_itr1[check26]',	'$r_itr1[chk_advance_tax_and_tds_details]',	'$r_itr1[details_of_receipts_and_payments]',	'$r_itr1[details_of_abnormal_transactions]',	'$r_itr1[details_of_payment_of_statutory_dues]',	'$r_itr1[housing_loan_other_loan_statements]',	'$r_itr1[form_no_16]',	'$r_itr1[if_capital_asset_sold_purchase_details]',	'$r_itr1[if_nri_get_passport_copy]',	'$r_itr1[bill_no]',	'$r_itr1[bill_date]',	'$r_itr1[amount]',	'$r_itr1[prepared_by]',	'$r_itr1[work_done_by]',	'$r_itr1[approved_by]',	'$r_itr1[cust_code]',	'$r_itr1[year]',	'$r_itr1[pan_number]',	'$r_itr1[generic_status]',	'$r_itr1[form_status]',	'$r_itr1[details_of_investment_during_year_one]',	'$r_itr1[pan_no_for_donation]',	'$r_itr1[name_of_foundation]',	'$r_itr1[donation_amount]',	'$r_itr1[housing_loan_statements]',	'$r_itr1[housing_loan_interest_amount]',	'$r_itr1[housing_loan_principal_amount]',	'$r_itr1[housing_other_loan_statements_other]',	'$r_itr1[drawings_amount]',	'$r_itr1[shares_sale_purchase_ledger]',	'$r_itr1[sale_purchase_property_index2]',	'$r_itr1[income_from_other_interest]',	'$r_itr1[dividend]',	'$r_itr1[other_income]',	'$r_itr1[housing_loan_statements_other]',	'$r_itr1[housing_property]',	'$r_itr1[housing_property_amount]',	'$r_itr1[interest_on_housing_loan_amount]',	'$r_itr1[municipal_tax_paid_amount]',	'$r_itr1[other_expeness_amount]',	'$r_itr1[agricultural_income]',	'$r_itr1[exempt_income]',	'$r_itr1[if_nri_stay_182_days]',	'$r_itr1[txt_chk_lic_ppf]',	'$r_itr1[txt_chk_ulip_mutul_funds]',	'$r_itr1[txt_chk_education_fees]',	'$r_itr1[txt_chk_housing_loan]',	'$r_itr1[txt_chk_mediclaim]',	'$r_itr1[txt_chk_rent_paid]',	'$r_itr1[txt_chk_physically_handicapped]')");
				
				mysql_query("insert into forms_token values('itr_salary',	'itr_no',	'$itr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_itr1[itr_no]', '$itr_no', 'ITR SALARY', '$r_itr1[year]', '$r_itr1[cust_code]', 'form')");
			
			///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		//   $sq_delete = mysql_query("delete from client_info where token_no='$r_itr1[token_no]'");
		//   $sq_delete = mysql_query("delete from itr_salary where itr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_itr1[itr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$itr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_itr1[itr_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$itr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		 
		 }
	  ///////// End ITR Salary
	  
	  
	    //////// For ITR business
		   mysql_select_db($from_db);
		   $sq_itr1 = mysql_query("select * from itr_business where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_itr1 = mysql_fetch_assoc($sq_itr1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_itr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   

		        mysql_select_db($to_db);
				$sq_itr2 = mysql_query("select itr_no from itr_business");
				$itr_no = mysql_num_rows($sq_itr2) + 1;
				$itr_no = 'ITR'.$itr_no;
				
				
				
		        mysql_query("insert into itr_business values('$itr_no',	'$r_itr1[date]',	'$token_no',	'$r_itr1[name_of_the_firm]',	'$r_itr1[constitution]',	'$r_itr1[name_of_authorised_signatory]',	'$r_itr1[address_of_business_place1]',	'$r_itr1[address_of_business_place2]',	'$r_itr1[address_of_business_place3]',	'$r_itr1[address_of_business_place4]',	'$r_itr1[city]',	'$r_itr1[state]',	'$r_itr1[pincode]',	'$r_itr1[nature_of_business]',	'$r_itr1[account_maintained_by]',	'$r_itr1[lic_ppf]',	'$r_itr1[ulip_mutual_funds]',	'$r_itr1[educational_fees]',	'$r_itr1[housing_loan]',	'$r_itr1[mediclaim]',	'$r_itr1[donations]',	'$r_itr1[rent_paid]',	'$r_itr1[physically_handicapped]',	'$r_itr1[details_of_investment_during_year]',	'$r_itr1[details_of_assets_addition_during_year]',	'$r_itr1[explanation_of_bank_accounts]',	'$r_itr1[estimated_charges]',	'$r_itr1[details_of_bank_accounts]',	'$r_itr1[details_of_cash_deposited]',	'$r_itr1[check26]',	'$r_itr1[chk_advance_tax_and_tds_details]',	'$r_itr1[details_of_receipts_and_payments]',	'$r_itr1[details_of_abnormal_transactions]',	'$r_itr1[details_of_payment_of_statutory_dues]',	'$r_itr1[housing_loan_other_loan_statements]',	'$r_itr1[form_no_16]',	'$r_itr1[if_capital_asset_sold_purchase_details]',	'$r_itr1[if_nri_get_passport_copy]',	'$r_itr1[bill_no]',	'$r_itr1[bill_date]',	'$r_itr1[amount]',	'$r_itr1[prepared_by]',	'$r_itr1[work_done_by]',	'$r_itr1[approved_by]',	'$r_itr1[cust_code]',	'$r_itr1[year]',	'$r_itr1[pan_number]',	'$r_itr1[generic_status]',	'$r_itr1[form_status]',	'$r_itr1[details_of_investment_during_year_one]',	'$r_itr1[pan_no_for_donation]',	'$r_itr1[name_of_foundation]',	'$r_itr1[donation_amount]',	'$r_itr1[housing_loan_statements]',	'$r_itr1[housing_loan_interest_amount]',	'$r_itr1[housing_loan_principal_amount]',	'$r_itr1[housing_other_loan_statements_other]',	'$r_itr1[drawings_amount]',	'$r_itr1[shares_sale_purchase_ledger]',	'$r_itr1[sale_purchase_property_index2]',	'$r_itr1[income_from_other_interest]',	'$r_itr1[dividend]',	'$r_itr1[other_income]',	'$r_itr1[housing_loan_statements_other]',	'$r_itr1[housing_property]',	'$r_itr1[housing_property_amount]',	'$r_itr1[interest_on_housing_loan_amount]',	'$r_itr1[municipal_tax_paid_amount]',	'$r_itr1[other_expeness_amount]',	'$r_itr1[agricultural_income]',	'$r_itr1[exempt_income]',	'$r_itr1[if_nri_stay_182_days]',	'$r_itr1[txt_chk_lic_ppf]',	'$r_itr1[txt_chk_ulip_mutul_funds]',	'$r_itr1[txt_chk_education_fees]',	'$r_itr1[txt_chk_housing_loan]',	'$r_itr1[txt_chk_mediclaim]',	'$r_itr1[txt_chk_rent_paid]',	'$r_itr1[txt_chk_physically_handicapped]')");
				
				mysql_query("insert into forms_token values('itr_business',	'itr_no',	'$itr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_itr1[itr_no]', '$itr_no', 'ITR BUSINESS', '$r_itr1[year]', '$r_itr1[cust_code]', 'form')");
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_itr1[token_no]'");
		 //  $sq_delete = mysql_query("delete from itr_business where itr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_itr1[itr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$itr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_itr1[itr_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$itr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		 
		    
		 }
	  ///////// End ITR business
	  
	  
	  
	    //////// For ITR CO-OPERATIVE
	  mysql_select_db($from_db);
		   $sq_itr1 = mysql_query("select * from itr_co_operative where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_itr1 = mysql_fetch_assoc($sq_itr1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_itr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_itr2 = mysql_query("select itr_no from itr_co_operative");
				$itr_no = mysql_num_rows($sq_itr2) + 1;
				$itr_no = 'ITR'.$itr_no;
				
				
				
		        mysql_query("insert into itr_co_operative values('$itr_no',	'$r_itr1[date]',	'$token_no',	'$r_itr1[name_of_the_firm]',	'$r_itr1[constitution]',	'$r_itr1[name_of_authorised_signatory]',	'$r_itr1[address_of_business_place1]',	'$r_itr1[address_of_business_place2]',	'$r_itr1[address_of_business_place3]',	'$r_itr1[address_of_business_place4]',	'$r_itr1[city]',	'$r_itr1[state]',	'$r_itr1[pincode]',	'$r_itr1[nature_of_business]',	'$r_itr1[account_maintained_by]',	'$r_itr1[lic_ppf]',	'$r_itr1[ulip_mutual_funds]',	'$r_itr1[educational_fees]',	'$r_itr1[housing_loan]',	'$r_itr1[mediclaim]',	'$r_itr1[donations]',	'$r_itr1[rent_paid]',	'$r_itr1[physically_handicapped]',	'$r_itr1[details_of_investment_during_year]',	'$r_itr1[details_of_assets_addition_during_year]',	'$r_itr1[explanation_of_bank_accounts]',	'$r_itr1[estimated_charges]',	'$r_itr1[details_of_bank_accounts]',	'$r_itr1[details_of_cash_deposited]',	'$r_itr1[check26]',	'$r_itr1[chk_advance_tax_and_tds_details]',	'$r_itr1[details_of_receipts_and_payments]',	'$r_itr1[details_of_abnormal_transactions]',	'$r_itr1[details_of_payment_of_statutory_dues]',	'$r_itr1[housing_loan_other_loan_statements]',	'$r_itr1[form_no_16]',	'$r_itr1[if_capital_asset_sold_purchase_details]',	'$r_itr1[if_nri_get_passport_copy]',	'$r_itr1[bill_no]',	'$r_itr1[bill_date]',	'$r_itr1[amount]',	'$r_itr1[prepared_by]',	'$r_itr1[work_done_by]',	'$r_itr1[approved_by]',	'$r_itr1[cust_code]',	'$r_itr1[year]',	'$r_itr1[pan_number]',	'$r_itr1[generic_status]',	'$r_itr1[form_status]',	'$r_itr1[details_of_investment_during_year_one]',	'$r_itr1[pan_no_for_donation]',	'$r_itr1[name_of_foundation]',	'$r_itr1[donation_amount]',	'$r_itr1[housing_loan_statements]',	'$r_itr1[housing_loan_interest_amount]',	'$r_itr1[housing_loan_principal_amount]',	'$r_itr1[housing_other_loan_statements_other]',	'$r_itr1[drawings_amount]',	'$r_itr1[shares_sale_purchase_ledger]',	'$r_itr1[sale_purchase_property_index2]',	'$r_itr1[income_from_other_interest]',	'$r_itr1[dividend]',	'$r_itr1[other_income]',	'$r_itr1[housing_loan_statements_other]',	'$r_itr1[housing_property]',	'$r_itr1[housing_property_amount]',	'$r_itr1[interest_on_housing_loan_amount]',	'$r_itr1[municipal_tax_paid_amount]',	'$r_itr1[other_expeness_amount]',	'$r_itr1[agricultural_income]',	'$r_itr1[exempt_income]',	'$r_itr1[if_nri_stay_182_days]',	'$r_itr1[txt_chk_lic_ppf]',	'$r_itr1[txt_chk_ulip_mutul_funds]',	'$r_itr1[txt_chk_education_fees]',	'$r_itr1[txt_chk_housing_loan]',	'$r_itr1[txt_chk_mediclaim]',	'$r_itr1[txt_chk_rent_paid]',	'$r_itr1[txt_chk_physically_handicapped]')");
				
				mysql_query("insert into forms_token values('itr_co_operative',	'itr_no',	'$itr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_itr1[itr_no]', '$itr_no', 'ITR CO-OPERATIVE', '$r_itr1[year]', '$r_itr1[cust_code]', 'form')");
				   ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		//   $sq_delete = mysql_query("delete from client_info where token_no='$r_itr1[token_no]'");
		//   $sq_delete = mysql_query("delete from itr_co_operative where itr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_itr1[itr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$itr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form

		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_itr1[itr_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$itr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		  
		 }
	  ///////// End ITR CO-OPERATIVE
	  
	  
	  
	  
	   //////// For ITR COMPANY
	  		mysql_select_db($from_db);
		   $sq_itr1 = mysql_query("select * from itr_company where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_itr1 = mysql_fetch_assoc($sq_itr1))
		   {
		   		mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_itr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_itr2 = mysql_query("select itr_no from itr_company");
				$itr_no = mysql_num_rows($sq_itr2) + 1;
				$itr_no = 'ITR'.$itr_no;
				
				
				
		        mysql_query("insert into itr_company values('$itr_no',	'$r_itr1[date]',	'$token_no',	'$r_itr1[name_of_the_firm]',	'$r_itr1[constitution]',	'$r_itr1[name_of_authorised_signatory]',	'$r_itr1[address_of_business_place1]',	'$r_itr1[address_of_business_place2]',	'$r_itr1[address_of_business_place3]',	'$r_itr1[address_of_business_place4]',	'$r_itr1[city]',	'$r_itr1[state]',	'$r_itr1[pincode]',	'$r_itr1[nature_of_business]',	'$r_itr1[account_maintained_by]',	'$r_itr1[lic_ppf]',	'$r_itr1[ulip_mutual_funds]',	'$r_itr1[educational_fees]',	'$r_itr1[housing_loan]',	'$r_itr1[mediclaim]',	'$r_itr1[donations]',	'$r_itr1[rent_paid]',	'$r_itr1[physically_handicapped]',	'$r_itr1[details_of_investment_during_year]',	'$r_itr1[details_of_assets_addition_during_year]',	'$r_itr1[explanation_of_bank_accounts]',	'$r_itr1[estimated_charges]',	'$r_itr1[details_of_bank_accounts]',	'$r_itr1[details_of_cash_deposited]',	'$r_itr1[check26]',	'$r_itr1[chk_advance_tax_and_tds_details]',	'$r_itr1[details_of_receipts_and_payments]',	'$r_itr1[details_of_abnormal_transactions]',	'$r_itr1[details_of_payment_of_statutory_dues]',	'$r_itr1[housing_loan_other_loan_statements]',	'$r_itr1[form_no_16]',	'$r_itr1[if_capital_asset_sold_purchase_details]',	'$r_itr1[if_nri_get_passport_copy]',	'$r_itr1[bill_no]',	'$r_itr1[bill_date]',	'$r_itr1[amount]',	'$r_itr1[prepared_by]',	'$r_itr1[work_done_by]',	'$r_itr1[approved_by]',	'$r_itr1[cust_code]',	'$r_itr1[year]',	'$r_itr1[pan_number]',	'$r_itr1[generic_status]',	'$r_itr1[form_status]',	'$r_itr1[details_of_investment_during_year_one]',	'$r_itr1[pan_no_for_donation]',	'$r_itr1[name_of_foundation]',	'$r_itr1[donation_amount]',	'$r_itr1[housing_loan_statements]',	'$r_itr1[housing_loan_interest_amount]',	'$r_itr1[housing_loan_principal_amount]',	'$r_itr1[housing_other_loan_statements_other]',	'$r_itr1[drawings_amount]',	'$r_itr1[shares_sale_purchase_ledger]',	'$r_itr1[sale_purchase_property_index2]',	'$r_itr1[income_from_other_interest]',	'$r_itr1[dividend]',	'$r_itr1[other_income]',	'$r_itr1[housing_loan_statements_other]',	'$r_itr1[housing_property]',	'$r_itr1[housing_property_amount]',	'$r_itr1[interest_on_housing_loan_amount]',	'$r_itr1[municipal_tax_paid_amount]',	'$r_itr1[other_expeness_amount]',	'$r_itr1[agricultural_income]',	'$r_itr1[exempt_income]',	'$r_itr1[if_nri_stay_182_days]',	'$r_itr1[txt_chk_lic_ppf]',	'$r_itr1[txt_chk_ulip_mutul_funds]',	'$r_itr1[txt_chk_education_fees]',	'$r_itr1[txt_chk_housing_loan]',	'$r_itr1[txt_chk_mediclaim]',	'$r_itr1[txt_chk_rent_paid]',	'$r_itr1[txt_chk_physically_handicapped]')");
				
				mysql_query("insert into forms_token values('itr_company',	'itr_no',	'$itr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_itr1[itr_no]', '$itr_no', 'ITR COMPANY', '$r_itr1[year]', '$r_itr1[cust_code]', 'form')");
				  ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   //$sq_delete = mysql_query("delete from client_info where token_no='$r_itr1[token_no]'");
		  // $sq_delete = mysql_query("delete from itr_company where itr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_itr1[itr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$itr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_itr1[itr_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$itr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		  
		 }
	  ///////// End ITR COMPANY
	  
	  
	    //////// For ITR TRUST
	  		mysql_select_db($from_db);
		   $sq_itr1 = mysql_query("select * from itr_trust where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_itr1 = mysql_fetch_assoc($sq_itr1))
		   {
		   		mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_itr1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_itr2 = mysql_query("select itr_no from itr_trust");
				$itr_no = mysql_num_rows($sq_itr2) + 1;
				$itr_no = 'ITR'.$itr_no;
				
				
				
		        mysql_query("insert into itr_trust values('$itr_no',	'$r_itr1[date]',	'$token_no',	'$r_itr1[name_of_the_firm]',	'$r_itr1[constitution]',	'$r_itr1[name_of_authorised_signatory]',	'$r_itr1[address_of_business_place1]',	'$r_itr1[address_of_business_place2]',	'$r_itr1[address_of_business_place3]',	'$r_itr1[address_of_business_place4]',	'$r_itr1[city]',	'$r_itr1[state]',	'$r_itr1[pincode]',	'$r_itr1[nature_of_business]',	'$r_itr1[account_maintained_by]',	'$r_itr1[lic_ppf]',	'$r_itr1[ulip_mutual_funds]',	'$r_itr1[educational_fees]',	'$r_itr1[housing_loan]',	'$r_itr1[mediclaim]',	'$r_itr1[donations]',	'$r_itr1[rent_paid]',	'$r_itr1[physically_handicapped]',	'$r_itr1[details_of_investment_during_year]',	'$r_itr1[details_of_assets_addition_during_year]',	'$r_itr1[explanation_of_bank_accounts]',	'$r_itr1[estimated_charges]',	'$r_itr1[details_of_bank_accounts]',	'$r_itr1[details_of_cash_deposited]',	'$r_itr1[check26]',	'$r_itr1[chk_advance_tax_and_tds_details]',	'$r_itr1[details_of_receipts_and_payments]',	'$r_itr1[details_of_abnormal_transactions]',	'$r_itr1[details_of_payment_of_statutory_dues]',	'$r_itr1[housing_loan_other_loan_statements]',	'$r_itr1[form_no_16]',	'$r_itr1[if_capital_asset_sold_purchase_details]',	'$r_itr1[if_nri_get_passport_copy]',	'$r_itr1[bill_no]',	'$r_itr1[bill_date]',	'$r_itr1[amount]',	'$r_itr1[prepared_by]',	'$r_itr1[work_done_by]',	'$r_itr1[approved_by]',	'$r_itr1[cust_code]',	'$r_itr1[year]',	'$r_itr1[pan_number]',	'$r_itr1[generic_status]',	'$r_itr1[form_status]',	'$r_itr1[details_of_investment_during_year_one]',	'$r_itr1[pan_no_for_donation]',	'$r_itr1[name_of_foundation]',	'$r_itr1[donation_amount]',	'$r_itr1[housing_loan_statements]',	'$r_itr1[housing_loan_interest_amount]',	'$r_itr1[housing_loan_principal_amount]',	'$r_itr1[housing_other_loan_statements_other]',	'$r_itr1[drawings_amount]',	'$r_itr1[shares_sale_purchase_ledger]',	'$r_itr1[sale_purchase_property_index2]',	'$r_itr1[income_from_other_interest]',	'$r_itr1[dividend]',	'$r_itr1[other_income]',	'$r_itr1[housing_loan_statements_other]',	'$r_itr1[housing_property]',	'$r_itr1[housing_property_amount]',	'$r_itr1[interest_on_housing_loan_amount]',	'$r_itr1[municipal_tax_paid_amount]',	'$r_itr1[other_expeness_amount]',	'$r_itr1[agricultural_income]',	'$r_itr1[exempt_income]',	'$r_itr1[if_nri_stay_182_days]',	'$r_itr1[txt_chk_lic_ppf]',	'$r_itr1[txt_chk_ulip_mutul_funds]',	'$r_itr1[txt_chk_education_fees]',	'$r_itr1[txt_chk_housing_loan]',	'$r_itr1[txt_chk_mediclaim]',	'$r_itr1[txt_chk_rent_paid]',	'$r_itr1[txt_chk_physically_handicapped]')");
				
				mysql_query("insert into forms_token values('itr_trust',	'itr_no',	'$itr_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_itr1[itr_no]', '$itr_no', 'ITR TRUST', '$r_itr1[year]', '$r_itr1[cust_code]', 'form')");
				   ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_itr1[token_no]'");
		 //  $sq_delete = mysql_query("delete from itr_trust where itr_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_itr1[itr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$itr_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_itr1[itr_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$itr_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		   
		 }
	  ///////// End ITR TRUST
	  
	  
	  
	  	
	  
	   //////// For FORM 1A
	  
	  		mysql_select_db($from_db);
		   $sq_fcroc1 = mysql_query("select * from private_cmpy_various_form_used where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_fcroc1 = mysql_fetch_assoc($sq_fcroc1))
		   {
		   mysql_select_db($from_db);
		        $sq_token_from_old = mysql_query("select * from client_info where token_no='$r_fcroc1[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		   
		        mysql_select_db($to_db);
				$sq_fcroc2 = mysql_query("select fcroc_no from private_cmpy_various_form_used");
				$fcroc_no = mysql_num_rows($sq_fcroc2) + 1;
				$fcroc_no = 'FCROC'.$fcroc_no;
				
				
				
		        mysql_query("insert into private_cmpy_various_form_used values('$fcroc_no',	'$r_fcroc1[date]',	'$token_no',	'$r_fcroc1[name_of_the_company]',	'$r_fcroc1[change_address_form18_1]',	'$r_fcroc1[change_address_form18_2]',	'$r_fcroc1[change_address_form18_3]',	'$r_fcroc1[change_address_form18_4]',	'$r_fcroc1[city]',	'$r_fcroc1[pin_code]',	'$r_fcroc1[state]',	'$r_fcroc1[rd_din1]',	'$r_fcroc1[rd_din4]',	'$r_fcroc1[rd_change_name_of_existing_company]',	'$r_fcroc1[reasons_for_the_change_the_name]',	'$r_fcroc1[company_to_be_included_in_its_moa]',	'$r_fcroc1[rd_form_1_b]',	'$r_fcroc1[rd_recived_name_approval_letter]',	'$r_fcroc1[form_23_srn_number]',	'$r_fcroc1[rd_form_18]',	'$r_fcroc1[new_address]',	'$r_fcroc1[rdb_owned_by_company]',	'$r_fcroc1[rdb_owned_by_director]',	'$r_fcroc1[rdb_taken_on_lease_by_company]',	'$r_fcroc1[rdb_owned_by_any_other_entity]',	'$r_fcroc1[rdb_director_appointment]',	'$r_fcroc1[rdb_director_cessation]',	'$r_fcroc1[rd_form_23]',	'$r_fcroc1[rdb_alterration_in_object_clause]',	'$r_fcroc1[rdb_change_of_name]',	'$r_fcroc1[rdb_increase_in_authorised_capital_or_no_of_members]',	'$r_fcroc1[rdb_other]',	'$r_fcroc1[other_form_23_text]',	'$r_fcroc1[rd_form_2_return_allotment]',	'$r_fcroc1[rd_authorized_capital_form5]',	'$r_fcroc1[existing_authorized_capital]',	'$r_fcroc1[rdb_increase_authorised_capital]',	'$r_fcroc1[increase_authorised_capital]',	'$r_fcroc1[rdb_reduce_authorised_capital]',	'$r_fcroc1[reduce_authorised_capital]',	'$r_fcroc1[rdb_form8]',	'$r_fcroc1[rd_creation_of_charge]',	'$r_fcroc1[rdb_modification_charge]',	'$r_fcroc1[type_of_charge_on]',	'$r_fcroc1[particulars_of_the_charge_holder]',	'$r_fcroc1[amount_secured_by_the_charge]',	'$r_fcroc1[rate_of_interest]',	'$r_fcroc1[terms_of_payment]',	'$r_fcroc1[rdb_form_17_for_satisfaction]',	'$r_fcroc1[charge_creation_identification_no]',	'$r_fcroc1[date_of_satisfaction_charge_in_full]',	'$r_fcroc1[final_amount_secured]',	'$r_fcroc1[rdb_appointment_of_auditors_form_23_b]',	'$r_fcroc1[rdb_appointment_letter_recived]',	'$r_fcroc1[auditor_name]',	'$r_fcroc1[rdb_company_closer]',	'$r_fcroc1[rdb_two_year_balance_sheet_recived]',	'$r_fcroc1[rdb_recived_annexure_a_b_c]',	'$r_fcroc1[estimated_charges]',	'$r_fcroc1[pan_number]',	'$r_fcroc1[cust_code]',	'$r_fcroc1[year]',	'$r_fcroc1[generic_status]',	'$r_fcroc1[form_status]',	'$r_fcroc1[roc_category]')");
				
				mysql_query("insert into forms_token values('private_cmpy_various_form_used',	'fcroc_no',	'$fcroc_no',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_fcroc1[fcroc_no]', '$fcroc_no', '$r_fcroc1[roc_category]', '$r_fcroc1[year]', '$r_fcroc1[cust_code]', 'form')");
				
				
				
				mysql_select_db($from_db);
				$sq_fcroc3 = mysql_query("select * from private_cmpy_various_change_name_company where fcroc_no='$r_fcroc1[fcroc_no]'");
				while($r_fcroc3 = mysql_fetch_assoc($sq_fcroc3))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into private_cmpy_various_change_name_company values('$fcroc_no',	'$r_fcroc3[sir_no_change_name_of_existing_company]',	'$r_fcroc3[proposed_name_of_the_company]',	'$r_fcroc3[state_the_significance]',	'$r_fcroc3[roc_category]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_fcroc4 = mysql_query("select * from private_cmpy_various_din1 where fcroc_no='$r_fcroc1[fcroc_no]'");
				while($r_fcroc4 = mysql_fetch_assoc($sq_fcroc4))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into private_cmpy_various_din1 values('$fcroc_no', '$r_fcroc4[sir_no_din1]',	'$r_fcroc4[name_of_directors_din1]',	'$r_fcroc4[roc_category]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_fcroc5 = mysql_query("select * from private_cmpy_various_din4 where fcroc_no='$r_fcroc1[fcroc_no]'");
				while($r_fcroc5 = mysql_fetch_assoc($sq_fcroc5))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into private_cmpy_various_din4 values('$fcroc_no',	'$r_fcroc5[sir_no_din4]',	'$r_fcroc5[name_of_directors_din4]',	'$r_fcroc5[rdb_income_tax_pan]',	'$r_fcroc5[income_tax_pan_text]',	'$r_fcroc5[rdb_permanent_residential_address]',	'$r_fcroc5[permanent_residential_address_text]',	'$r_fcroc5[rdb_present_residential_address]',	'$r_fcroc5[present_residential_address_text]',	'$r_fcroc5[roc_category]')");
				}
				
				
				
				mysql_select_db($from_db);
				$sq_fcroc6 = mysql_query("select * from private_cmpy_various_dir_appointment where fcroc_no='$r_fcroc1[fcroc_no]'");
				while($r_fcroc6 = mysql_fetch_assoc($sq_fcroc6))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into private_cmpy_various_dir_appointment values('$fcroc_no',	'$r_fcroc6[sir_no_director_appointment]',	'$r_fcroc6[name_of_director_appointment]',	'$r_fcroc6[din_number_appointment]',	'$r_fcroc6[roc_category]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_fcroc7 = mysql_query("select * from private_cmpy_various_dir_cessation where fcroc_no='$r_fcroc1[fcroc_no]'");
				while($r_fcroc7 = mysql_fetch_assoc($sq_fcroc7))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into private_cmpy_various_dir_cessation values('$fcroc_no',	'$r_fcroc7[sir_no_cessation]',	'$r_fcroc7[director_cessation]',	'$r_fcroc7[din_number_cessation]',	'$r_fcroc7[roc_category]')");
				}
				
				
				mysql_select_db($from_db);
				$sq_fcroc8 = mysql_query("select * from private_cmpy_various_dir_form2_re_allot where fcroc_no='$r_fcroc1[fcroc_no]'");
				while($r_fcroc8 = mysql_fetch_assoc($sq_fcroc8))
				{
				  mysql_select_db($to_db);
				  mysql_query("insert into private_cmpy_various_dir_form2_re_allot values('$fcroc_no',	'$r_fcroc8[sir_no_form2_return_allotment]',	'$r_fcroc8[name_of_director_form2_return_allotment]',	'$r_fcroc8[number_of_shares_allotted]',	'$r_fcroc8[nominal_amount_per_share]',	'$r_fcroc8[roc_category]')");
				}
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		  // $sq_delete = mysql_query("delete from client_info where token_no='$r_fcroc1[token_no]'");
		  // $sq_delete = mysql_query("delete from private_cmpy_various_form_used where fcroc_no='$r_task_master[input_type_id]'");
		   
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_fcroc1[fcroc_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$fcroc_no',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_fcroc1[fcroc_no]'");
		   while($r_generic_approvals = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals[tablename]',	'$fcroc_no',	'$r_generic_approvals[by]',	'$r_generic_approvals[date]',	'$r_generic_approvals[remarks]',	'$r_generic_approvals[time]',	'$r_generic_approvals[role]',	'$r_generic_approvals[accepted_rejected]',	'$r_generic_approvals[roc_category]')");
		   }
		
		 }
	  ///////// End FORM 1A
	  
	  
	  
	  
	    /////Service Tax Cancelletion
		mysql_select_db($from_db);
		   $sq_stc_reg = mysql_query("select * from service_tax_cancellation where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_stc_reg = mysql_fetch_assoc($sq_stc_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_stc_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_stc_reg1 = mysql_query("select stc_no from service_tax_cancellation");
				$stc_new_id = mysql_num_rows($sq_stc_reg1) + 1;
				$stc_new_id = 'STC'.$stc_new_id;
				
				
		        mysql_query("insert into service_tax_cancellation values('$stc_new_id','$r_stc_reg[date]','$token_no','$r_stc_reg[name_of_the_firm]','$r_stc_reg[penalty_rs]','$r_stc_reg[constitution]','$r_stc_reg[name_of_authorised_signatory]', '$r_stc_reg[address_of_business_place]', '$r_stc_reg[address_of_business_place2]', '$r_stc_reg[address_of_business_place3]','$r_stc_reg[address_of_business_place4]', '$r_stc_reg[city]','$r_stc_reg[state]','$r_stc_reg[pin_code]','$r_stc_reg[reason_for_cancellation]', '$r_stc_reg[any_other_reason_details]','$r_stc_reg[original_certificate_of_registration]','$r_stc_reg[estimated_charges]','$r_stc_reg[proof_of_reason_for_cancellation]','$r_stc_reg[prepared_by]','$r_stc_reg[work_done_by]',	'$r_stc_reg[approved_by]','$r_stc_reg[pan_number]','$r_stc_reg[cust_code]','$r_stc_reg[year]','$r_stc_reg[generic_status]','$r_stc_reg[form_status]')");
				
				mysql_query("insert into forms_token values('service_tax_cancellation',	'stc_no',	'$stc_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_stc_reg[stc_no]', '$stc_new_id', 'SERVICE TAX CANCELLATION', '$r_stc_reg[year]', '$r_stc_reg[cust_code]', 'form')");
				
				   ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   //$sq_delete = mysql_query("delete from client_info where token_no='$r_stc_reg[token_no]'");
		  // $sq_delete = mysql_query("delete from service_tax_cancellation where stc_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_stc_reg[stc_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$stc_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_stc_reg[stc_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$stc_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		 
		 }// End Service tax cancellation
		  ////////End service tax cancellation 
		  
		   /////Service Tax Return
		   mysql_select_db($from_db);
		   $sq_str_reg = mysql_query("select * from service_tax_return where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_str_reg = mysql_fetch_assoc($sq_str_reg))
		   {
		   		mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_str_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_str_reg1 = mysql_query("select str_no from service_tax_return");
				$st_ret_new_id = mysql_num_rows($sq_str_reg1) + 1;
				$st_ret_new_id = 'STR'.$st_ret_new_id;
				
				
		        mysql_query("insert into service_tax_return values('$st_ret_new_id','$r_str_reg[date]','$token_no','$r_str_reg[name_of_the_firm]','$r_str_reg[rd_constitution]','$r_str_reg[name_of_authorized_signatory]','$r_str_reg[address_of_business_place1]','$r_str_reg[address_of_business_place2]','$r_str_reg[address_of_business_place3]','$r_str_reg[address_of_business_place4]','$r_str_reg[city]','$r_str_reg[pin_code]','$r_str_reg[state]','$r_str_reg[return_type]','$r_str_reg[nature_of_service]','$r_str_reg[service_tax_number]','$r_str_reg[period_service_tax_return]','$r_str_reg[period_service_tax_return_to]','$r_str_reg[period_quarter_q3_q1]','$r_str_reg[billing_done]','$r_str_reg[billing_done_remark]','$r_str_reg[bill_no]','$r_str_reg[amount]','$r_str_reg[amount_received]',	'$r_str_reg[amount_received_remark]','$r_str_reg[service_tax_paid]','r_str_reg[service_tax_paid_remark]','$r_str_reg[set_off]', '$r_str_reg[set_off_remark]','$r_str_reg[rd_advance_service_tax_paid]','$r_str_reg[advance_service_tax_paid_yes]','$r_str_reg[rd_previous_set_off_balance]','$r_str_reg[previous_set_off_balance_yes]','$r_str_reg[any_other_information]','$r_str_reg[prepared_by]','$r_str_reg[work_done_by]','$r_str_reg[cust_code]','$r_str_reg[year]','$r_str_reg[upload_file]','$r_str_reg[pan_number]','$r_str_reg[generic_status]','$r_str_reg[form_status]')");
				
				mysql_query("insert into forms_token values('service_tax_return',	'str_no',	'$st_ret_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_str_reg[str_no]', '$st_ret_new_id', 'SERVICE TAX RETURNS', '$r_str_reg[year]', '$r_str_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   //$sq_delete = mysql_query("delete from client_info where token_no='$r_str_reg[token_no]'");
		  // $sq_delete = mysql_query("delete from service_tax_return where str_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_str_reg[str_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$st_ret_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");
				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_str_reg[str_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$st_ret_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		    
		 }// End Service tax return
		  ////////End service tax return
		  
		  /////Profession Tax Registration
		  mysql_select_db($from_db);
		   $sq_ptr_reg = mysql_query("select * from profession_tax_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_ptr_reg = mysql_fetch_assoc($sq_ptr_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_ptr_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_ptr_reg1 = mysql_query("select ptr_no from profession_tax_registration");
				$ptr_new_id = mysql_num_rows($sq_ptr_reg1) + 1;
				$ptr_new_id = 'PTR'.$ptr_new_id;
				
				
		        mysql_query("insert into profession_tax_registration values('$ptr_new_id', '$r_ptr_reg[date]', '$token_no', '$r_ptr_reg[name_of_the_firm]', '$r_ptr_reg[late_fee]', '$r_ptr_reg[constitution]', '$r_ptr_reg[name_of_authorized_signatory]', '$r_ptr_reg[address_of_business_place1]', '$r_ptr_reg[address_of_business_place2]', '$r_ptr_reg[address_of_business_place3]', '$r_ptr_reg[address_of_business_place4]', '$r_ptr_reg[city]','$r_ptr_reg[state]', '$r_ptr_reg[pincode]', '$r_ptr_reg[pan_no]', '$r_ptr_reg[pan_card_no]', '$r_ptr_reg[nature_of_business]', '$r_ptr_reg[no_of_employee]', '$r_ptr_reg[company_then]', '$r_ptr_reg[electricity_bill_owned_b]', '$r_ptr_reg[muncipal_tax_reciept_owned_b]', '$r_ptr_reg[passport_owned_b]', '$r_ptr_reg[driving_license_owned_b]', '$r_ptr_reg[election_card_owned_b]', '$r_ptr_reg[other_owned_b]', '$r_ptr_reg[txt_other_owned_b]', '$r_ptr_reg[electricity_bill_rented_b]', '$r_ptr_reg[muncipal_tax_reciept_rented_b]', '$r_ptr_reg[certificate_rented_b]','$r_ptr_reg[other_rented_b]', '$r_ptr_reg[txt_other_rented_b]', '$r_ptr_reg[electricity_bill_owned_r]', '$r_ptr_reg[muncipal_tax_reciept_owned_r]', '$r_ptr_reg[passport_owned_r]', '$r_ptr_reg[driving_license_owned_r]', '$r_ptr_reg[election_card_owned_r]', '$r_ptr_reg[other_owned_r]', '$r_ptr_reg[txt_other_owned_r]', '$r_ptr_reg[electricity_bill_rented_r]', '$r_ptr_reg[muncipal_tax_reciept_rented_r]', '$r_ptr_reg[certificate_rented_r]', '$r_ptr_reg[other_rented_r]', '$r_ptr_reg[txt_other_rented_r]', '$r_ptr_reg[date_of_commencement]', '$r_ptr_reg[estimated_charges]', '$r_ptr_reg[shop_act_license]', '$r_ptr_reg[grampanchayat_noc]', '$r_ptr_reg[pan]', '$r_ptr_reg[place_of_business]', '$r_ptr_reg[place_of_business_branch_addrs]', '$r_ptr_reg[name_of_bank]', '$r_ptr_reg[branch]', '$r_ptr_reg[account_number]', '$r_ptr_reg[micr_code]', '$r_ptr_reg[type_of_registration]', '$r_ptr_reg[partnership_deed]', '$r_ptr_reg[memorandum_and_articles_of_association]', '$r_ptr_reg[prepared_by]', '$r_ptr_reg[work_done_by]', '$r_ptr_reg[cust_code]', '$r_ptr_reg[year]', '$r_ptr_reg[upload_file]', '$r_ptr_reg[generic_status]', '$r_ptr_reg[form_status]', '$r_ptr_reg[cancelled_cheque_account]')");
				
				mysql_query("insert into forms_token values('profession_tax_registration',	'ptr_no',	'$ptr_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_ptr_reg[ptr_no]', '$ptr_new_id', 'PROFESSION TAX REGISTRATION', '$r_ptr_reg[year]', '$r_ptr_reg[cust_code]', 'form')");
				
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_ptr_reg[token_no]'");
		  // $sq_delete = mysql_query("delete from profession_tax_registration where ptr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_ptr_reg[ptr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$ptr_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_ptr_reg[ptr_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$ptr_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		   
		 }// End Profession Tax Registration
		  ////////End Profession Tax Registration
		 
		  /////Profession Tax Assessment
		  mysql_select_db($from_db);
		   $sq_pta_reg = mysql_query("select * from profession_tax_assessment where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_pta_reg = mysql_fetch_assoc($sq_pta_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pta_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_pta_reg1 = mysql_query("select pta_no from profession_tax_assessment");
				$pta_new_id = mysql_num_rows($sq_pta_reg1) + 1;
				$pta_new_id = 'PTA'.$pta_new_id;
				
				
				
		        mysql_query("insert into profession_tax_assessment values('$pta_new_id','$r_pta_reg[date]','$r_pta_reg[token_no]','$r_pta_reg[name_of_the_firm]','$r_pta_reg[rd_constitution]','$r_pta_reg[name_of_authorized_signatory]','$r_pta_reg[address_of_business_place1]','$r_pta_reg[address_of_business_place2]','$r_pta_reg[address_of_business_place3]','$r_pta_reg[address_of_business_place4]','$r_pta_reg[city]','$r_pta_reg[state]','$r_pta_reg[pincode]','$r_pta_reg[pan_no]','$r_pta_reg[professional_tax_paid_total_amount]','$r_pta_reg[difference_in_amount]','$r_pta_reg[year_of_latest_assessment]','$r_pta_reg[period1]','$r_pta_reg[period2]','$r_pta_reg[rd_stat_salaries_paid_monthwise]','$r_pta_reg[rd_stat_salaries_employee]','$r_pta_reg[number_of_employee]','$r_pta_reg[rd_statement_prof_tax_paid_monthwise]','$r_pta_reg[rd_arrange_challan_prof_tax_paid_monthwise]','$r_pta_reg[rd_copy_balance_sheet_profit_loss_account]','$r_pta_reg[rd_copy_prof_tax_regi_certificate]','$r_pta_reg[rd_copy_challan_prof_tax_paid]','$r_pta_reg[estimated_charges]','$r_pta_reg[rd_letter_authority_form709]','$r_pta_reg[any_other_information]','$r_pta_reg[bill_no]','$r_pta_reg[bill_date]','$r_pta_reg[amount]','$r_pta_reg[prepared_by]','$r_pta_reg[work_done_by]','$r_pta_reg[cust_code]','$r_pta_reg[year]','$r_pta_reg[upload_file]','$r_pta_reg[generic_status]','$r_pta_reg[form_status]')");
				
				mysql_query("insert into forms_token values('profession_tax_assessment',	'pta_no',	'$pta_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_pta_reg[pta_no]', '$pta_new_id', 'PROFESSION TAX ASSESSMENT', '$r_pta_reg[year]', '$r_pta_reg[cust_code]', 'form')");
				
			///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_pta_reg[token_no]'");
		 //  $sq_delete = mysql_query("delete from profession_tax_assessment where pta_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_pta_reg[pta_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$pta_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_pta_reg[pta_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$pta_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		    
		   
		   }// End Profession Tax Assessment
		  ////////End Profession Tax Assessment
		  
		  //Profession Tax Cancellation
		  mysql_select_db($from_db);
		   $sq_ptc_reg = mysql_query("select * from  profession_tax_cancellation where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_ptc_reg = mysql_fetch_assoc($sq_ptc_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_ptc_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_ptc_reg1 = mysql_query("select ptc_no from  profession_tax_cancellation");
				$ptc_new_id = mysql_num_rows($sq_ptc_reg1) + 1;
				$ptc_new_id = 'PTC'.$ptc_new_id;
				
				
		        mysql_query("insert into  profession_tax_cancellation values('$ptc_new_id','$r_ptc_reg[date]','$token_no','$r_ptc_reg[name_firm]','$r_ptc_reg[late_cancellation_interst]','$r_ptc_reg[radio_constitution]','$r_ptc_reg[name_authorised_signatory]','$r_ptc_reg[address_of_business_place1]','$r_ptc_reg[address_of_business_place2]','$r_ptc_reg[address_of_business_place3]','$r_ptc_reg[address_of_business_place4]','$r_ptc_reg[city]','$r_ptc_reg[state]','$r_ptc_reg[pincode]','$r_ptc_reg[pan_no]','$r_ptc_reg[prof_tax_reg_no]','$r_ptc_reg[closure_of_shop_act]','$r_ptc_reg[cross_65_year_age]','$r_ptc_reg[close_bussiness_activity]','$r_ptc_reg[any_other_reasion]','$r_ptc_reg[other_reson_details]','$r_ptc_reg[original_registration]','$r_ptc_reg[estimated_charges]','$r_ptc_reg[reasion_cancellation_of_registration]','$r_ptc_reg[radio_type_registration]','$r_ptc_reg[prepared_by]','$r_ptc_reg[work_done_by]','$r_ptc_reg[cust_code]','$r_ptc_reg[year]','$r_ptc_reg[upload_file]','$r_ptc_reg[generic_status]','$r_ptc_reg[form_status]')");
				
				mysql_query("insert into forms_token values('profession_tax_cancellation',	'ptc_no',	'$ptc_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_ptc_reg[ptc_no]', '$ptc_new_id', 'PRFOESSION TAX CANCELLATION', '$r_ptc_reg[year]', '$r_ptc_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		//   $sq_delete = mysql_query("delete from client_info where token_no='$r_ptc_reg[token_no]'");
		//   $sq_delete = mysql_query("delete from  profession_tax_cancellation where ptc_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_ptc_reg[ptc_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$ptc_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_ptc_reg[ptc_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$ptc_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		    
		 }// End Profession Tax Cancellation
		  ////////End Profession Tax Cancellation
		   
		   //Partnership Registration
		   mysql_select_db($from_db);
		   $sq_pr_reg = mysql_query("select * from  partnership_reg where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_pr_reg = mysql_fetch_assoc($sq_pr_reg))
		   {
		  mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pr_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_partnership_reg = mysql_query("select pr_no from  partnership_reg");
				$partnership_reg_id = mysql_num_rows($sq_partnership_reg) + 1;
				$partnership_reg_key = 'PR'.$partnership_reg_id;
				
				
		        mysql_query("insert into partnership_reg values('$partnership_reg_key','$r_pr_reg[date]','$token_no','$r_pr_reg[name_part_firm]','$r_pr_reg[regi_part_firm]','$r_pr_reg[part1_name]','$r_pr_reg[part1_address]','$r_pr_reg[part1_age]','$r_pr_reg[part1_occu]','$r_pr_reg[part2_name]','$r_pr_reg[part2_address]','$r_pr_reg[part2_age]','$r_pr_reg[part2_occu]','$r_pr_reg[part3_name]','$r_pr_reg[part3_address]','$r_pr_reg[part3_age]','$r_pr_reg[part3_occu]','$r_pr_reg[part4_name]','$r_pr_reg[part4_address]','$r_pr_reg[part4_age]','$r_pr_reg[part4_occu]','$r_pr_reg[nature_business]','$r_pr_reg[amount_capital]','$r_pr_reg[stamp_reg_rs]','$r_pr_reg[address_firm]','$r_pr_reg[remuneration_part]','$r_pr_reg[intrest_capital]','$r_pr_reg[profit_sharing]','$r_pr_reg[rdb_bank_account_oper]','$r_pr_reg[rdb_duration_of_partnership]','$r_pr_reg[estimat_charges]','$r_pr_reg[prepared_by]','$r_pr_reg[work_done_by]','$r_pr_reg[bank_account_operation]','$r_pr_reg[duration_of_partnership]','$r_pr_reg[pan_number]','$r_pr_reg[cust_code]','$r_pr_reg[year]','$r_pr_reg[generic_status]','$r_pr_reg[form_status]')");
				
				mysql_query("insert into forms_token values('partnership_reg',	'pr_no',	'$partnership_reg_key',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_pr_reg[pr_no]', '$partnership_reg_key', 'PARTNERSHIP REGISTRATION', '$r_pr_reg[year]', '$r_pr_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		//   $sq_delete = mysql_query("delete from client_info where token_no='$r_pr_reg[token_no]'");
		//   $sq_delete = mysql_query("delete from  partnership_reg where tpbs_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_pr_reg[pr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$partnership_reg_key',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_pr_reg[pr_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$partnership_reg_key',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		   
		 }// End Partnership Registration
		  ////////End Partnership Registration
		  
		  //Partnership Ammendments
		  mysql_select_db($from_db);
		   $sq_pa_reg = mysql_query("select * from  partnership_amendment where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_pa_reg = mysql_fetch_assoc($sq_pa_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pa_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_pa_reg1 = mysql_query("select pa_no from  partnership_amendment");
				$pa_new_id = mysql_num_rows($sq_pa_reg1) + 1;
				$pa_new_id = 'PA'.$pa_new_id;
				
				
		        mysql_query("insert into  partnership_amendment values('$pa_new_id','$r_pa_reg[date]','$token_no','$r_pa_reg[name_partnership_firm]','$r_pa_reg[req_name]','$r_pa_reg[address_of_business_place1]','$r_pa_reg[address_of_business_place2]','$r_pa_reg[address_of_business_place3]','$r_pa_reg[address_of_business_place4]','$r_pa_reg[city]','$r_pa_reg[state]','$r_pa_reg[pin_code]','$r_pa_reg[req_partners]','$r_pa_reg[req_profit_sharing_ration]','$r_pa_reg[req_loss_sharing_ration]','$r_pa_reg[req_captal]','$r_pa_reg[req_intrest_caf]','$r_pa_reg[req_other]','$r_pa_reg[date_amendment]','$r_pa_reg[details_amendment_partnership_deed]','$r_pa_reg[stamp_paper_regi]','$r_pa_reg[original_partnership_deed]','$r_pa_reg[sharing_ratio_partner]','$r_pa_reg[rdb_bank_account_oper]','$r_pa_reg[rdb_duration_of_partnership]','$r_pa_reg[estimated_charges]','$r_pa_reg[prepared_by]','$r_pa_reg[work_done_by]','$r_pa_reg[cust_code]','$r_pa_reg[year]','$r_pa_reg[upload_file]','$r_pa_reg[pan_number]','$r_pa_reg[generic_status]','$r_pa_reg[form_status]','$r_pa_reg[after_ammendment_req_name]','$r_pa_reg[after_ammendment_req_partners]','$r_pa_reg[name_of_partners]','$r_pa_reg[req_profit_sharing_ration_after_ammendment]','$r_pa_reg[req_loss_sharing_ration_after_ammendment]','$r_pa_reg[req_captal_after_ammendment]','$r_pa_reg[req_intrest_caf_after_ammendment]','$r_pa_reg[chnages_in_object]','$r_pa_reg[chnages_in_object_after_ammendment]','$r_pa_reg[additional_place_of_business]','$r_pa_reg[joint_account]')");
				mysql_query("insert into forms_token values('partnership_amendment',	'pa_no',	'$pa_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_pa_reg[pa_no]', '$pa_new_id', 'PARTNERSHIP AMMENDMENTS', '$r_pa_reg[year]', '$r_pa_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_pa_reg[token_no]'");
		 //  $sq_delete = mysql_query("delete from  partnership_amendment where pa_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_pa_reg[pa_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$pa_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_pa_reg[pa_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$pa_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		    
		 }// End Partnership Ammendments
		  ////////End Partnership Ammendments
		  
		  //Pvt Ltd Company Reg
		mysql_select_db($from_db);
		   $sq_plcr_reg = mysql_query("select * from private_limited_company_regi where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_plcr_reg = mysql_fetch_assoc($sq_plcr_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_plcr_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_plcr_reg1 = mysql_query("select plcr_no from  private_limited_company_regi");
				$plcr_new_id = mysql_num_rows($sq_plcr_reg1) + 1;
				$plcr_new_id = 'PLCR'.$plcr_new_id;
				
				
		        mysql_query("insert into  private_limited_company_regi values('$plcr_new_id','$r_plcr_reg[date]','$token_no','$r_plcr_reg[proposed_name_of_company]','$r_plcr_reg[alternative_name_company1]','$r_plcr_reg[alternative_name_company2]','$r_plcr_reg[alternative_name_company3]','$r_plcr_reg[alternative_name_company4]','$r_plcr_reg[alternative_name_company5]','$r_plcr_reg[number_of_directors]','$r_plcr_reg[address_of_business_place1]','$r_plcr_reg[address_of_business_place2]','$r_plcr_reg[address_of_business_place3]','$r_plcr_reg[address_of_business_place4]','$r_plcr_reg[city]','$r_plcr_reg[state]','$r_plcr_reg[pin_code]','$r_plcr_reg[pan_number]','$r_plcr_reg[near_police_station_address1]','$r_plcr_reg[near_police_station_address2]','$r_plcr_reg[near_police_station_address3]','$r_plcr_reg[near_police_station_address4]','$r_plcr_reg[near_police_station_city]','$r_plcr_reg[near_police_station_state]','$r_plcr_reg[near_police_station_pin_code]','$r_plcr_reg[main_obj_pro_company]','$r_plcr_reg[electricity_bill_owned]','$r_plcr_reg[muncipal_tax_reciept_owned]','$r_plcr_reg[passport_owned]','$r_plcr_reg[driving_license_owned]','$r_plcr_reg[election_card_owned]','$r_plcr_reg[other_owned]','$r_plcr_reg[txt_other_owned]','$r_plcr_reg[electricity_bill_rented]','$r_plcr_reg[muncipal_tax_reciept_rented]','$r_plcr_reg[certificate_rented]','$r_plcr_reg[other_rented]','$r_plcr_reg[txt_other_rented]','$r_plcr_reg[nature_of_bussiness]','$r_plcr_reg[estimated_charges]','$r_plcr_reg[pro_autho_capital]','$r_plcr_reg[pan_of_all_directors]','$r_plcr_reg[radio_photographs_directors]','$r_plcr_reg[director_share]','$r_plcr_reg[director_share_text]','$r_plcr_reg[prepared_by]','$r_plcr_reg[work_done_by]','$r_plcr_reg[cust_code]','$r_plcr_reg[year]','$r_plcr_reg[generic_status]','$r_plcr_reg[form_status]','$r_plcr_reg[type_of_company]','$r_plcr_reg[public_private]','$r_plcr_reg[category_of_company]','$r_plcr_reg[sub_category_of_company]','$r_plcr_reg[other_objects_of_the_businiess]','$r_plcr_reg[paid_up_capital_of_company]','$r_plcr_reg[face_value_per_share]','$r_plcr_reg[noc_by_directors]','$r_plcr_reg[owner_no_objection_certificate]','$r_plcr_reg[alternative_name_company1_reason]','$r_plcr_reg[alternative_name_company2_reason]','$r_plcr_reg[alternative_name_company3_reason]','$r_plcr_reg[alternative_name_company4_reason]','$r_plcr_reg[alternative_name_company5_reason]')");
				mysql_query("insert into forms_token values('private_limited_company_regi',	'plcr_no',	'$plcr_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_plcr_reg[plcr_no]', '$plcr_new_id', 'PVT LTD COMPANY REG', '$r_plcr_reg[year]', '$r_plcr_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_plcr_reg[token_no]'");
		 //  $sq_delete = mysql_query("delete from  private_limited_company_regi where plcr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_plcr_reg[plcr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$plcr_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_plcr_reg[plcr_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$plcr_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		  
		 }// End Pvt Ltd Company Reg
		  ////////End Pvt Ltd Company Reg
		   
		   //Digital Signature
		   mysql_select_db($from_db);
		   $sq_ds_reg = mysql_query("select * from digital_signature where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_ds_reg = mysql_fetch_assoc($sq_ds_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_ds_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_ds_reg1 = mysql_query("select ds_no from  digital_signature");
				$ds_new_id = mysql_num_rows($sq_ds_reg1) + 1;
				$ds_new_id = 'DS'.$ds_new_id;
				
				
		        mysql_query("insert into digital_signature values('$ds_new_id','$r_ds_reg[date]','$token_no','$r_ds_reg[name]','$r_ds_reg[name_father]','$r_ds_reg[date_birth]','$r_ds_reg[address_1]','$r_ds_reg[address_2]','$r_ds_reg[address_3]','$r_ds_reg[address_4]','$r_ds_reg[city]','$r_ds_reg[pin_code]','$r_ds_reg[state]','$r_ds_reg[election_card]','$r_ds_reg[latest_electricity_bill]','$r_ds_reg[passport]','$r_ds_reg[bank_account_passport]','$r_ds_reg[main_page_transaction_page]','$r_ds_reg[other]','$r_ds_reg[txt_other]','$r_ds_reg[radio_proof_id]','$r_ds_reg[radio_photographs_signatory]','$r_ds_reg[estimated_charges]','$r_ds_reg[prepared_by]','$r_ds_reg[work_done_by]','$r_ds_reg[cust_code]','$r_ds_reg[year]','$r_ds_reg[generic_status]','$r_ds_reg[form_status]','$r_ds_reg[pan_number]')");
				
				mysql_query("insert into forms_token values('digital_signature',	'ds_no',	'$ds_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_ds_reg[ds_no]', '$ds_new_id', DIGITAL SIGNATURE', '$r_ds_reg[year]', '$r_ds_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		  // $sq_delete = mysql_query("delete from client_info where token_no='$r_ds_reg[token_no]'");
		  // $sq_delete = mysql_query("delete from  digital_signature where ds_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_ds_reg[ds_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$ds_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_ds_reg[ds_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$ds_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		    
		   
		 }// End Digital Signature
		  ////////End Digital Signature
		  
		  //Shop Act Registration
		   mysql_select_db($from_db);
		   $sq_sar_reg = mysql_query("select * from  shop_act_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_sar_reg = mysql_fetch_assoc($sq_sar_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_sar_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_sar_reg1 = mysql_query("select sar_no from  shop_act_registration");
				$sar_new_id = mysql_num_rows($sq_sar_reg1) + 1;
				$sar_new_id = 'SAR'.$sar_new_id;
				
				
		        mysql_query("insert into  shop_act_registration values('$sar_new_id','$r_sar_reg[date]','$token_no','$r_sar_reg[name_of_firm]','$r_sar_reg[penalty]','$r_sar_reg[radio_constitution]','$r_sar_reg[name_of_authorised_signatory]','$r_sar_reg[address1]','$r_sar_reg[address2]','$r_sar_reg[address3]','$r_sar_reg[address4]','$r_sar_reg[city]','$r_sar_reg[state]','$r_sar_reg[pin_code]','$r_sar_reg[nature_of_business]','$r_sar_reg[electricity_bill_owned]','$r_sar_reg[muncipal_tax_reciept_owned]','$r_sar_reg[index_2]','$r_sar_reg[other_owned_proof]','$r_sar_reg[electricity_bill_rented]','$r_sar_reg[muncipal_tax_reciept_rented]','$r_sar_reg[certificate_rented]','$r_sar_reg[rent_agreement]','$r_sar_reg[noc]','$r_sar_reg[other_rented_proof]','$r_sar_reg[number_of_employees]','$r_sar_reg[date_of_commencement_of_business]','$r_sar_reg[estimated_charges]','$r_sar_reg[pan_of_company]','$r_sar_reg[pan_of_owner_of_premisis]','$r_sar_reg[business_branch]','$r_sar_reg[partnership_deed]','$r_sar_reg[private_limited]','$r_sar_reg[bill_no]','$r_sar_reg[bill_date]','$r_sar_reg[amount_recieved]','$r_sar_reg[certificate_recieved_on]','$r_sar_reg[shop_act_registration_no]','$r_sar_reg[other]','$r_sar_reg[prepared_by]','$r_sar_reg[work_done_by]','$r_sar_reg[approved_by]','$r_sar_reg[partnership_deed_doc]','$r_sar_reg[all_partners_address_proff]','$r_sar_reg[moa_and_aoa]','$r_sar_reg[certificate_of_incorporation]','$r_sar_reg[pan_copies]','$r_sar_reg[cust_code]','$r_sar_reg[year]','$r_sar_reg[generic_status]','$r_sar_reg[form_status]','$r_sar_reg[pan_number]')");
				
				mysql_query("insert into forms_token values('shop_act_registration',	'sar_no',	'$sar_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_sar_reg[sar_no]', '$sar_new_id', 'Shop Act Registration', '$r_sar_reg[year]', '$r_sar_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_sar_reg[token_no]'");
		 //  $sq_delete = mysql_query("delete from  shop_act_registration where sar_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_sar_reg[sar_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$sar_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_sar_reg[sar_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$sar_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		    
		 }// End Shop Act Registration
		  ////////End Shop Act Registration
		  
		  //Shop Act Renewal
		  mysql_select_db($from_db);
		   $sq_pr_reg = mysql_query("select * from shop_act_renewal where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_pr_reg = mysql_fetch_assoc($sq_pr_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pr_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_pr_reg1 = mysql_query("select pr_no from shop_act_renewal");
				$shp_a_new_id = mysql_num_rows($sq_pr_reg1) + 1;
				$shp_a_new_id = 'SR'.$shp_a_new_id;
				
				
		        mysql_query("insert into  shop_act_renewal values('$shp_a_new_id','$r_pr_reg[date]','$token_no','$r_pr_reg[name_of_firm]','$r_pr_reg[late_fee]','$r_pr_reg[rdb_constitution]','$r_pr_reg[address_of_business_place1]','$r_pr_reg[address_of_business_place2]','$r_pr_reg[address_of_business_place3]','$r_pr_reg[address_of_business_place4]','$r_pr_reg[city]','$r_pr_reg[state]','$r_pr_reg[pin_code]','$r_pr_reg[period_of_renewa1]','$r_pr_reg[period_of_renewa2]','$r_pr_reg[shop_act_registration_no]','$r_pr_reg[original_shop_act_license]','$r_pr_reg[estimated_charges]','$r_pr_reg[pan_of_company]','$r_pr_reg[pan_of_owner_of_premisis]','$r_pr_reg[number_of_employees]','$r_pr_reg[change_in_number_of_employees]','$r_pr_reg[rd_change_in_number_of_employees]','$r_pr_reg[change_of_address]','$r_pr_reg[rd_change_of_address]','$r_pr_reg[business_branch]','$r_pr_reg[rd_business_branch]','$r_pr_reg[amount_recieved]','$r_pr_reg[amount_recieved_date]','$r_pr_reg[certificate_recieved_on]','$r_pr_reg[other]','$r_pr_reg[prepared_by]','$r_pr_reg[work_done_by]','$r_pr_reg[pan_number]','$r_pr_reg[year]','$r_pr_reg[cust_code]','$r_pr_reg[whether_renewal_or_change]','$r_pr_reg[change_in_ownership]','$r_pr_reg[change_in_business]','$r_pr_reg[change_in_ownership_info]','$r_pr_reg[change_in_business_info]','$r_pr_reg[new_address_of_electricity_bill]','$r_pr_reg[new_address_index_2]','$r_pr_reg[new_address_rent_agreement]','$r_pr_reg[new_address_noc]','$r_pr_reg[new_pan_of_copy]','$r_pr_reg[address_of_proff_change_person]','$r_pr_reg[form_status]','$r_pr_reg[generic_status]')");
				
				mysql_query("insert into forms_token values('shop_act_renewal',	'pr_no',	'$shp_a_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_pr_reg[pr_no]', '$shp_a_new_id', 'Shop Act Renewal', '$r_pr_reg[year]', '$r_pr_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_pr_reg[token_no]'");
		 //  $sq_delete = mysql_query("delete from  shop_act_renewal where tpbs_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_pr_reg[pr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$shp_a_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_pr_reg[pr_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$shp_a_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		 }// End Shop Act Renewal
		  ////////End Shop Act Renewal
		  
		  //Shop Act Cancellation
		  mysql_select_db($from_db);
		   $sq_sac_reg = mysql_query("select * from  shop_act_cancellation where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_sac_reg = mysql_fetch_assoc($sq_sac_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_sac_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_sac_reg1 = mysql_query("select sac_no from  shop_act_cancellation");
				$sac_new_id = mysql_num_rows($sq_sac_reg1) + 1;
				$sac_new_id = 'SAC'.$sac_new_id;
				
				
		        mysql_query("insert into  shop_act_cancellation values('$sac_new_id','$r_sac_reg[date]','$token_no','$r_sac_reg[name_of_firm]','$r_sac_reg[penalty]','$r_sac_reg[rdb_constitution]','$r_sac_reg[name_of_authorised_signatory]','$r_sac_reg[address_of_business_place1]','$r_sac_reg[address_of_business_place2]','$r_sac_reg[address_of_business_place3]','$r_sac_reg[address_of_business_place4]','$r_sac_reg[city]','$r_sac_reg[state]','$r_sac_reg[pin_code]','$r_sac_reg[renewal_validity1]','$r_sac_reg[renewal_validity2]','$r_sac_reg[original_shop_act_license]','$r_sac_reg[shop_act_registration_no]','$r_sac_reg[estimated_charges]','$r_sac_reg[since_when_cancellation_to_be_done]','$r_sac_reg[any_shop_act_dues_upto_cancellation_date]','$r_sac_reg[amount_recieved]','$r_sac_reg[prepared_by]','$r_sac_reg[work_done_by]','$r_sac_reg[pan_number]','$r_sac_reg[year]','$r_sac_reg[cust_code]','$r_sac_reg[application_in_writing_for_cancellation]','$r_sac_reg[form_status]','$r_sac_reg[generic_status]')");
				
				mysql_query("insert into forms_token values('shop_act_cancellation',	'sac_no',	'$sac_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_sac_reg[sac_no]', '$sac_new_id', 'Shop Act Cancellation', '$r_sac_reg[year]', '$r_sac_reg[cust_code]', 'form')");
				
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		//   $sq_delete = mysql_query("delete from client_info where token_no='$r_sac_reg[token_no]'");
		  // $sq_delete = mysql_query("delete from  shop_act_cancellation where sac_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_sac_reg[sac_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$sac_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_sac_reg[sac_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$sac_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		 }// End Shop Act Cancellation
		  ////////End Shop Act Cancellation
		 
		 //Pan Registration
		 
		   mysql_select_db($from_db);
		   $sq_pr_reg = mysql_query("select * from pan_register where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_pr_reg = mysql_fetch_assoc($sq_pr_reg))
		   {
		   		//echo "token number for pending form ".$r_pr_reg['token_no']."<br>";
				mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pr_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   //echo "token number for pending form generated from old db ".$token_no."<br>";
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       	
			    mysql_select_db($to_db);
				$sq_pr_reg1 = mysql_query("select pr_no from pan_register");
				$pan_r_new_id = mysql_num_rows($sq_pr_reg1) + 1;
				$pan_r_new_id = 'PR'.$pan_r_new_id;
				
				//echo "token number for pending forms $pr_new_id ".$token_no."<br>";
		        mysql_query("insert into  pan_register values('$pan_r_new_id','$r_pr_reg[date]','$token_no','$r_pr_reg[name]','$r_pr_reg[name_of_father]','$r_pr_reg[date_of_birth]','$r_pr_reg[address_of_business_place1]','$r_pr_reg[address_of_business_place2]','$r_pr_reg[address_of_business_place3]','$r_pr_reg[address_of_business_place4]','$r_pr_reg[city]','$r_pr_reg[state]','$r_pr_reg[pincode]','$r_pr_reg[pan_number]','$r_pr_reg[year]','$r_pr_reg[cust_code]','$r_pr_reg[address_of_communication]','$r_pr_reg[ration_card]','$r_pr_reg[election_card]','$r_pr_reg[passport]','$r_pr_reg[bank_account_passbook]','$r_pr_reg[main_page_transaction_page]','$r_pr_reg[photo]','$r_pr_reg[proof_of_date_of_birth]','$r_pr_reg[deed_of_partnership]','$r_pr_reg[certificate_of_incorporation]','$r_pr_reg[trust]','$r_pr_reg[trust_deed_and_registration_certificate]','$r_pr_reg[society_registration_certificate]','$r_pr_reg[deed_of_association_of_persons]','$r_pr_reg[estimated_charges]','$r_pr_reg[prepared_by]','$r_pr_reg[work_done_by]','$r_pr_reg[generic_status]','$r_pr_reg[form_status]')");
				
				mysql_query("insert into forms_token values('pan_register',	'pr_no',	'$pan_r_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_pr_reg[pr_no]', '$pan_r_new_id', 'PAN REGISTRATION', '$r_pr_reg[year]', '$r_pr_reg[cust_code]', 'form')");
				
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		  // $sq_delete = mysql_query("delete from client_info where token_no='$r_pr_reg[token_no]'");
		  // $sq_delete = mysql_query("delete from  pan_register where tpbs_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_pr_reg[pr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$pan_r_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_pr_reg[pr_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$pan_r_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		   
		 }// End Pan Registration
		  ////////End Pan Registration	
		  
		  //Tan Registration
		  mysql_select_db($from_db);
		   $sq_tr_reg = mysql_query("select * from  tan_register where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_tr_reg = mysql_fetch_assoc($sq_tr_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_tr_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_tr_reg1 = mysql_query("select tr_no from  tan_register");
				$tr_new_id = mysql_num_rows($sq_tr_reg1) + 1;
				$tr_new_id = 'TR'.$tr_new_id;
				
				
		        mysql_query("insert into  tan_register values('$tr_new_id','$r_tr_reg[date]','$token_no','$r_tr_reg[name]','$r_tr_reg[name_of_partner_director_proprietor]','$r_tr_reg[date_of_incorporation]','$r_tr_reg[address1]','$r_tr_reg[address2]','$r_tr_reg[address3]','$r_tr_reg[address4]','$r_tr_reg[city]','$r_tr_reg[state]','$r_tr_reg[pincode]','$r_tr_reg[pan_number]','$r_tr_reg[year]','$r_tr_reg[cust_code]','$r_tr_reg[address_of_communication]','$r_tr_reg[ration_card]','$r_tr_reg[election_card]','$r_tr_reg[passport]','$r_tr_reg[bank_account_passbook]','$r_tr_reg[main_page_transaction_page]','$r_tr_reg[other]','$r_tr_reg[pan_card_xerox]','$r_tr_reg[deed_of_partnership]','$r_tr_reg[certificate_of_incorporation]','$r_tr_reg[trust]','$r_tr_reg[trust_deed_and_registration_certificate]','$r_tr_reg[society_registration_certificate]','$r_tr_reg[deed_of_association_of_persons]','$r_tr_reg[estimated_charges]','$r_tr_reg[prepared_by]','$r_tr_reg[work_done_by]','$r_tr_reg[generic_status]','$r_tr_reg[form_status]')");
				
				mysql_query("insert into forms_token values('tan_register',	'tr_no',	'$tr_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_tr_reg[tr_no]', '$tr_new_id', 'TAN REGISTRATION', '$r_tr_reg[year]', '$r_tr_reg[cust_code]', 'form')");
				
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_pr_reg[token_no]'");
		 //  $sq_delete = mysql_query("delete from  tan_register where tr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_tr_reg[tr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$tr_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_tr_reg[tr_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$tr_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		   
		 }// End Tan Registration
		  ////////Tan Registration 
		  
		  
		  //PAN DUPLICATION REPRINT
		  mysql_select_db($from_db);
		   $sq_prd_reg = mysql_query("select * from  pan_duplicate_reprint where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_prd_reg = mysql_fetch_assoc($sq_prd_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_prd_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_prd_reg1 = mysql_query("select pr_d_no from  pan_duplicate_reprint");
				$prd_new_id = mysql_num_rows($sq_prd_reg1) + 1;
				$prd_new_id = 'PD_R'.$prd_new_id;
				
				
		        mysql_query("insert into  pan_duplicate_reprint values('$prd_new_id','$r_prd_reg[date]','$token_no','$r_prd_reg[name]','$r_prd_reg[name_of_father]','$r_prd_reg[date_of_birth]','$r_prd_reg[address1]','$r_prd_reg[address2]','$r_prd_reg[address3]','$r_prd_reg[address4]','$r_prd_reg[city]','$r_prd_reg[state]','$r_prd_reg[pin_code]','$r_prd_reg[pan_number]','$r_prd_reg[year]','$r_prd_reg[cust_code]','$r_prd_reg[ration_card]','$r_prd_reg[election_card]','$r_prd_reg[passport]','$r_prd_reg[bank_account_passbook]','$r_prd_reg[main_page_transaction_page]','$r_prd_reg[photo]','$r_prd_reg[copy_of_pan]','$r_prd_reg[deed_of_partnership]','$r_prd_reg[certificate_of_incorporation]','$r_prd_reg[trust_deed_and_registration_certificate]','$r_prd_reg[society_registration_certificate]','$r_prd_reg[deed_of_association_of_persons]','$r_prd_reg[estimated_charges]','$r_prd_reg[prepared_by]','$r_prd_reg[work_done_by]','$r_prd_reg[generic_status]','$r_prd_reg[form_status]')");
				
				mysql_query("insert into forms_token values('pan_duplicate_reprint',	'pr_d_no',	'$prd_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_prd_reg[pr_d_no]', '$prd_new_id', 'PAN DUPLICATION REPRINT', '$r_prd_reg[year]', '$r_prd_reg[cust_code]', 'form')");
				
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_prd_reg[token_no]'");
		 //  $sq_delete = mysql_query("delete from  pan_duplicate_reprint where prd_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_prd_reg[pr_d_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$prd_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_prd_reg[pr_d_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$prd_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		   
		 }// End PAN DUPLICATION REPRINT
		  ////////PAN DUPLICATION REPRINT
		  
		  //TENTATIVE BALANCE SHEET
		  mysql_select_db($from_db);
		   $sq_tpbs_reg = mysql_query("select * from  tantative_project_balance_sheet where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_tpbs_reg = mysql_fetch_assoc($sq_tpbs_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_tpbs_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_tpbs_reg1 = mysql_query("select tpbs_no from tantative_project_balance_sheet");
				$tpbs_new_id = mysql_num_rows($sq_tpbs_reg1) + 1;
				$tpbs_new_id = 'T_PBS'.$tpbs_new_id;
				
				
		        mysql_query("insert into tantative_project_balance_sheet values('$tpbs_new_id','$r_pr_reg[date]','$token_no','$r_tpbs_reg[name_of_the_firm]','$r_tpbs_reg[rd_constitution]','$r_tpbs_reg[name_of_authorized_signatory]','$r_tpbs_reg[address_of_business_place1]','$r_tpbs_reg[address_of_business_place2]','$r_tpbs_reg[address_of_business_place3]','$r_tpbs_reg[address_of_business_place4]','$r_tpbs_reg[city]','$r_tpbs_reg[state]','$r_tpbs_reg[pincode]','$r_tpbs_reg[completion_date_stated]','$r_tpbs_reg[latest_balance_sheet_date]','$r_tpbs_reg[tentative_balance_sheet_to_be_submitted]','$r_tpbs_reg[period1]','$r_tpbs_reg[period2]','$r_tpbs_reg[rd_requirment]','$r_tpbs_reg[requirment_other]','$r_tpbs_reg[rd_asset_purchase_quotation]','$r_tpbs_reg[margin]','$r_tpbs_reg[rate_of_interest]','$r_tpbs_reg[stock_in_hand]','$r_tpbs_reg[sundry_debtors]','$r_tpbs_reg[sundry_creditors]','$r_tpbs_reg[existing_turnover]','$r_tpbs_reg[proposed_turnover]','$r_tpbs_reg[bill_number]','$r_tpbs_reg[bill_date]','$r_tpbs_reg[prepared_by]','$r_tpbs_reg[work_done_by]','$r_tpbs_reg[pan_number]','$r_tpbs_reg[year]','$r_tpbs_reg[cust_code]','$r_tpbs_reg[generic_status]','$r_tpbs_reg[form_status]')");
				
				mysql_query("insert into forms_token values('tantative_project_balance_sheet',	'tpbs_no',	'$tpbs_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_tpbs_reg[tpbs_no]', '$tpbs_new_id', 'TENTATIVE BALANCE SHEET', '$r_tpbs_reg[year]', '$r_tpbs_reg[cust_code]', 'form')");
				
			///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		  // $sq_delete = mysql_query("delete from client_info where token_no='$r_tpbs_reg[token_no]'");
		  // $sq_delete = mysql_query("delete from  tantative_project_balance_sheet where tpbs_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_tpbs_reg[tpbs_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$tpbs_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_tpbs_reg[tpbs_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$tpbs_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		    
		 }// End TENTATIVE BALANCE SHEET
		  ////////TENTATIVE BALANCE SHEET
		  
		 //RECTI U/S 154 OF INCOME TAX
		   mysql_select_db($from_db);
		   $sq_regi_reg = mysql_query("select * from  rectification where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_regi_reg = mysql_fetch_assoc($sq_regi_reg))
		   {
		        mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_regi_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_regi_reg1 = mysql_query("select regi_no from  rectification");
				$regi_new_id = mysql_num_rows($sq_regi_reg1) + 1;
				$regi_new_id = 'R_154-'.$regi_new_id;
				
				
		        mysql_query("insert into  rectification values('$regi_new_id','$r_regi_reg[date]','$token_no','$r_regi_reg[rg_name]','$r_regi_reg[a_y]','$r_regi_reg[cpc_no]','$r_regi_reg[date_order]','$r_regi_reg[resion_notice]','$r_regi_reg[incom_tax]','$r_regi_reg[total_tax]','$r_regi_reg[contact_no]','$r_regi_reg[estimated_charges]','$r_regi_reg[client_reply]','$r_regi_reg[bill_date]','$r_regi_reg[bill_amount]','$r_regi_reg[reference_number]','$r_regi_reg[prepared_by]','$r_regi_reg[work_done_by]','$r_regi_reg[cust_code]','$r_regi_reg[year]','$r_regi_reg[generic_status]','$r_regi_reg[pan_number]','$r_regi_reg[form_status]','$r_regi_reg[address1]','$r_regi_reg[address2]','$r_regi_reg[address3]','$r_regi_reg[address4]','$r_regi_reg[city]','$r_regi_reg[state]','$r_regi_reg[pincode]','$r_regi_reg[date_of_birth]','$r_regi_reg[type_of_notice]','$r_regi_reg[depreciation]','$r_regi_reg[tds_credit]','$r_regi_reg[self_assessment_tax_credit]','$r_regi_reg[difference_in_chapter_via]','$r_regi_reg[non_issuance_of_refund]','$r_regi_reg[difference_in_interest_calculation]','$r_regi_reg[fbt]','$r_regi_reg[difference_in_various_heads_of_income]','$r_regi_reg[refund_of_current_year]','$r_regi_reg[other]','$r_regi_reg[date_of_receipt_of_the_notice]','$r_regi_reg[due_date_for_replying_to_the_notice]','$r_regi_reg[gorss_total_income]','$r_regi_reg[details_of_original_return]','$r_regi_reg[type_of_itr]','$r_regi_reg[rectification_done_for_rejected]','$r_regi_reg[tax_audit_applicable]')");
				mysql_query("insert into forms_token values('rectification',	'regi_no',	'$regi_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_regi_reg[regi_no]', '$regi_new_id', 'RECTI U/S 154 OF INCOME TAX', '$r_regi_reg[year]', '$r_regi_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_regi_reg[token_no]'");
		 //  $sq_delete = mysql_query("delete from  rectification where regi_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_regi_reg[regi_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$regi_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_regi_reg[regi_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$regi_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		  
		   
		 }// End RECTI U/S 154 OF INCOME TAX
		  ////////RECTI U/S 154 OF INCOME TAX
		  
		   //Project Report	
		   mysql_select_db($from_db);	 
		   $sq_pcr_no_reg = mysql_query("select * from  project_report where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_pcr_no_reg = mysql_fetch_assoc($sq_pcr_no_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_pcr_no_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_pcr_no_reg1 = mysql_query("select pcr_no from  project_report");
				$pcr_new_id = mysql_num_rows($sq_pcr_no_reg1) + 1;
				$pcr_new_id = 'PCR'.$pcr_new_id;
				
				
		        mysql_query("insert into  project_report values('$pcr_new_id','$r_pcr_no_reg[date]','$token_no','$r_pcr_no_reg[name_of_the_firm]','$r_pcr_no_reg[rd_constitution]','$r_pcr_no_reg[name_of_authorized_signatory]','$r_pcr_no_reg[address_of_business_place1]','$r_pcr_no_reg[address_of_business_place2]','$r_pcr_no_reg[address_of_business_place3]','$r_pcr_no_reg[address_of_business_place4]','$r_pcr_no_reg[city]','$r_pcr_no_reg[pin_code]','$r_pcr_no_reg[state]','$r_pcr_no_reg[pan_number]','$r_pcr_no_reg[requirement_term_loan]','$r_pcr_no_reg[name_of_the_bank_term_loan]','$r_pcr_no_reg[branch_term_loan]','$r_pcr_no_reg[amount_term_loan]','$r_pcr_no_reg[requirement_cash_credit]','$r_pcr_no_reg[name_of_the_bank_cash_credit]','$r_pcr_no_reg[branch_cash_credit]','$r_pcr_no_reg[amount_cash_credit]','$r_pcr_no_reg[requirement_bank_guarantee]','$r_pcr_no_reg[name_of_the_bank_guarantee]','$r_pcr_no_reg[branch_guarantee]','$r_pcr_no_reg[amount_guarantee]','$r_pcr_no_reg[asset_purchase_quotation]','$r_pcr_no_reg[margin]','$r_pcr_no_reg[rate_of_interest]','$r_pcr_no_reg[moratorium_period]','$r_pcr_no_reg[number_employee]','$r_pcr_no_reg[rd_registered_under_ssi]','$r_pcr_no_reg[estimated_charges]','$r_pcr_no_reg[rd_pan_proprietor]','$r_pcr_no_reg[rd_biodata_proprietor]','$r_pcr_no_reg[rd_if_partnership_firm_deed]','$r_pcr_no_reg[rd_if_private_lmt_comp_memo_artical]','$r_pcr_no_reg[profession_tax_number]','$r_pcr_no_reg[installed_capacity]','$r_pcr_no_reg[proposed_capacity]','$r_pcr_no_reg[electricity_load]','$r_pcr_no_reg[prepared_by]','$r_pcr_no_reg[work_done_by]','$r_pcr_no_reg[year]','$r_pcr_no_reg[cust_code]','$r_pcr_no_reg[generic_status]','$r_pcr_no_reg[form_status]')");
				
				mysql_query("insert into forms_token values('project_report',	'pcr_no',	'$pcr_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_pcr_no_reg[pcr_no]', '$pcr_new_id', 'PROJECT REPORT', '$r_pcr_no_reg[year]', '$r_pcr_no_reg[cust_code]', 'form')");
				
				 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_pcr_no_reg[token_no]'");
		 //  $sq_delete = mysql_query("delete from  project_report where pcr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_pcr_no_reg[pcr_no]'");
		   while($r_generic_remarks = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks[tablename]',	'$r_generic_remarks[primary_field]',	'$pcr_new_id',	'$r_generic_remarks[by_emp]',	'$r_generic_remarks[date]',	'$r_generic_remarks[remarks]',	'$r_generic_remarks[time]',	'$r_generic_remarks[role]',	'$r_generic_remarks[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_pcr_no_reg[pcr_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$pcr_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		   
		 }// End PROJECT REPORT
		 /////////End Project Report
		  
		   //INCOME TAX ASSESSMENT
		   mysql_select_db($from_db);
		   $sq_ita_reg = mysql_query("select * from  income_tax_assessment where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_ita_reg = mysql_fetch_assoc($sq_ita_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_ita_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_ita_reg1 = mysql_query("select ita from  income_tax_assessment");
				$ita_new_id = mysql_num_rows($sq_ita_reg1) + 1;
				$ita_new_id = 'ITA'.$ita_new_id;
				
				
		        mysql_query("insert into  income_tax_assessment values('$ita_new_id', '$r_ita_reg[date]', '$token_no', '$r_ita_reg[name_firm]', '$r_ita_reg[radio_constitution]', '$r_ita_reg[name_authorised_signatory]', '$r_ita_reg[address_of_business_place1]', '$r_ita_reg[address_of_business_place2]', '$r_ita_reg[address_of_business_place3]', '$r_ita_reg[address_of_business_place4]', '$r_ita_reg[city]', '$r_ita_reg[state]', '$r_ita_reg[pincode]', '$r_ita_reg[rd_get_qutioniare_income_tax]', '$r_ita_reg[rd_copy_balace_sheet_profit_loss]', '$r_ita_reg[rd_get_details_invesment]', '$r_ita_reg[get_details_invesment_text]', '$r_ita_reg[rd_get_details_assets]', '$r_ita_reg[get_details_assets_text]','$r_ita_reg[estimated_charges]', '$r_ita_reg[rd_details_bank_accounts]', '$r_ita_reg[rd_details_cash_details]', '$r_ita_reg[rd_check_26_statement]', '$r_ita_reg[check_26_statement_text]', '$r_ita_reg[any_other_information]', '$r_ita_reg[bill_no]', '$r_ita_reg[bill_date]', '$r_ita_reg[amount]', '$r_ita_reg[prepared_by]', '$r_ita_reg[work_done_by]', '$r_ita_reg[cust_code]', '$r_ita_reg[year]', '$r_ita_reg[pan_number]', '$r_ita_reg[generic_status]', '$r_ita_reg[form_status]', '$r_ita_reg[arrange_supporting_bill_text]')");
				
				mysql_query("insert into forms_token values('income_tax_assessment',	'ita',	'$ita_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_ita_reg[ita]', '$ita_new_id', 'INCOME TAX ASSESSMENT', '$r_ita_reg[year]', '$r_ita_reg[cust_code]', 'form')");
				
			 ///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_ita_reg[token_no]'");
		 //  $sq_delete = mysql_query("delete from  income_tax_assessment where ita='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_ita_reg[ita]'");
		   while($r_generic_remarks = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks[tablename]',	'$r_generic_remarks[primary_field]',	'$ita_new_id',	'$r_generic_remarks[by_emp]',	'$r_generic_remarks[date]',	'$r_generic_remarks[remarks]',	'$r_generic_remarks[time]',	'$r_generic_remarks[role]',	'$r_generic_remarks[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_ita_reg[ita]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$ita_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		 }// End INCOME TAX ASSESSMENT
		  ////////INCOME TAX ASSESSMENT	
		 	 
			  //Import and Export code reg
			  mysql_select_db($from_db);
		   $sq_str_no_reg = mysql_query("select * from  import_export_code_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($r_str_no_reg = mysql_fetch_assoc($sq_str_no_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$r_str_no_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_str_no_reg1 = mysql_query("select str_no from  import_export_code_registration");
				$iecr_new_id = mysql_num_rows($sq_str_no_reg1) + 1;
				$iecr_new_id = 'IECR'.$iecr_new_id;
				
				
		        mysql_query("insert into  import_export_code_registration values('$iecr_new_id','$r_str_no_reg[date]','$r_str_no_reg[nwr_no]','$r_str_no_reg[vn_no]','$token_no','$r_str_no_reg[name_of_firm]','$r_str_no_reg[penalty_rs]','$r_str_no_reg[contitution]','$r_str_no_reg[name_of_authorised_signatory]','$r_str_no_reg[address1]','$r_str_no_reg[address2]','$r_str_no_reg[address3]','$r_str_no_reg[address4]','$r_str_no_reg[city]','$r_str_no_reg[state]','$r_str_no_reg[pin_code]','$r_str_no_reg[pan_no]','$r_str_no_reg[year]','$r_str_no_reg[cust_code]','$r_str_no_reg[business_proof_if_owned_electricity_bill]','$r_str_no_reg[business_proof_if_owned_muncipal_tax_receipt]','$r_str_no_reg[business_proof_if_owned_passport]','$r_str_no_reg[business_proof_if_owned_drive_licence]','$r_str_no_reg[business_proof_if_rented_electricity_bill]','$r_str_no_reg[business_proof_if_rented_muncipal_tax_receipt]','$r_str_no_reg[business_proof_if_rented_no_objection_certificate]','$r_str_no_reg[address_proof_if_owned_electricity_bill]','$r_str_no_reg[address_proof_if_owned_muncipal_tax_receipt]','$r_str_no_reg[address_proof_if_owned_passport]','$r_str_no_reg[address_proof_if_owned_drive_licence]','$r_str_no_reg[address_proof_if_owned_election_card]','$r_str_no_reg[address_rented_if_owned_electricity_bill]','$r_str_no_reg[address_rented_if_owned_muncipal_tax_receipt]','$r_str_no_reg[address_rented_if_owned_no_objection_certificate]','$r_str_no_reg[date_of_commencement_of_business]','$r_str_no_reg[estimated_charges]','$r_str_no_reg[shop_act_licence]','$r_str_no_reg[grampanchayat_no_objection_certificate]','$r_str_no_reg[pan_of_proprietor]','$r_str_no_reg[partnership]','$r_str_no_reg[pvt_ltd_company]','$r_str_no_reg[director]','$r_str_no_reg[nature_of_service]','$r_str_no_reg[branch_of_business]','$r_str_no_reg[name_of_bank]','$r_str_no_reg[branch_of_bank]','$r_str_no_reg[account_no]','$r_str_no_reg[micr_code]','$r_str_no_reg[partnership_deed]','$r_str_no_reg[memorandum_of_association]','$r_str_no_reg[profession_tax_no]','$r_str_no_reg[prepared_by]','$r_str_no_reg[work_done_by]','$r_str_no_reg[generic_status]','$r_str_no_reg[form_status]','$r_str_no_reg[approved_by]','$r_str_no_reg[moa_aoa]','$r_str_no_reg[cretificate_of_incorporation]','$r_str_no_reg[list_of_directors]','$r_str_no_reg[bank_certificate_private_ltd]','$r_str_no_reg[partnership_deed_proff]','$r_str_no_reg[list_of_all_partners]','$r_str_no_reg[address_of_proff]','$r_str_no_reg[bank_certificate_partnership]','$r_str_no_reg[bank_certificate]','$r_str_no_reg[company_letter_head_dup]','$r_str_no_reg[passport_size_photo]')");
				
				mysql_query("insert into forms_token values('import_export_code_registration',	'str_no',	'$iecr_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$r_str_no_reg[str_no]', '$iecr_new_id', 'IMPORT AND EXPORT CODE REG', '$r_str_no_reg[year]', '$r_str_no_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$r_str_no_reg[token_no]'");
		 //  $sq_delete = mysql_query("delete from  import_export_code_registration where str_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$r_str_no_reg[str_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$iecr_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$r_str_no_reg[str_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$iecr_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		    
		 }// End IMPORT AND EXPORT CODE REG
		 ///// End IMPORT AND EXPORT CODE REG
		 
		 // EXCISE REGISTRATION
		 mysql_select_db($from_db);
		   $sq_er_no_reg = mysql_query("select * from  excise_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($res_er_no_reg = mysql_fetch_assoc($sq_er_no_reg))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_er_no_reg[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$res_er_no_reg1 = mysql_query("select er_no from  excise_registration");
				$er_no_new_id = mysql_num_rows($res_er_no_reg1) + 1;
				$er_no_new_id = 'ER'.$er_no_new_id;
				
				
		        mysql_query("insert into  excise_registration values('$er_no_new_id','$res_er_no_reg[date]','$token_no','$res_er_no_reg[name_of_the_firm]','$res_er_no_reg[constitution]','$res_er_no_reg[name_of_authorized_signatory]','$res_er_no_reg[address_of_business_place1]','$res_er_no_reg[address_of_business_place2]','$res_er_no_reg[address_of_business_place3]','$res_er_no_reg[address_of_business_place4]','$res_er_no_reg[city]','$res_er_no_reg[state]','$res_er_no_reg[pin_code]','$res_er_no_reg[electricity_bill_owned_b]','$res_er_no_reg[muncipal_tax_reciept_owned_b]','$res_er_no_reg[passport_owned_b]','$res_er_no_reg[driving_license_owned_b]','$res_er_no_reg[election_card_owned_b]','$res_er_no_reg[other_owned_b]','$res_er_no_reg[txt_other_owned_b]','$res_er_no_reg[electricity_bill_rented_b]','$res_er_no_reg[muncipal_tax_reciept_rented_b]','$res_er_no_reg[certificate_rented_b]','$res_er_no_reg[other_rented_b]','$res_er_no_reg[txt_other_rented_b]','$res_er_no_reg[electricity_bill_owned_r]','$res_er_no_reg[muncipal_tax_reciept_owned_r]','$res_er_no_reg[passport_owned_r]','$res_er_no_reg[driving_license_owned_r]','$res_er_no_reg[election_card_owned_r]','$res_er_no_reg[other_owned_r]','$res_er_no_reg[txt_other_owned_r]','$res_er_no_reg[electricity_bill_rented_r]','$res_er_no_reg[muncipal_tax_reciept_rented_r]','$res_er_no_reg[certificate_rented_r]','$res_er_no_reg[other_rented_r]','$res_er_no_reg[txt_other_rented_r]','$res_er_no_reg[date_of_commencement]','$res_er_no_reg[estimated_charges]','$res_er_no_reg[shop_act_license]','$res_er_no_reg[grampanchayat_noc]','$res_er_no_reg[pan]','$res_er_no_reg[pan_of_premisis]','$res_er_no_reg[vat_registration]','$res_er_no_reg[txt_vat_registration]','$res_er_no_reg[iec_registration]','$res_er_no_reg[txt_iec_registration]','$res_er_no_reg[name_of_bank]','$res_er_no_reg[branch]','$res_er_no_reg[account_number]','$res_er_no_reg[micr_code]','$res_er_no_reg[type_of_registration]','$res_er_no_reg[request_letter]','$res_er_no_reg[photo]','$res_er_no_reg[partnership_deed]','$res_er_no_reg[memorandum_and_articles_of_association]','$res_er_no_reg[profession_tax_no]','$res_er_no_reg[profession_tax_no_text]','$res_er_no_reg[prepared_by]','$res_er_no_reg[work_done_by]','$res_er_no_reg[cust_code]','$res_er_no_reg[year]','$res_er_no_reg[pan_number]','$res_er_no_reg[generic_status]','$res_er_no_reg[form_status]')");
				
				mysql_query("insert into forms_token values('excise_registration',	'er_no',	'$er_no_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$res_er_no_reg[er_no]', '$er_no_new_id', 'EXCISE REGISTRATION', '$res_er_no_reg[year]', '$res_er_no_reg[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$res_er_no_reg[token_no]'");
		 //  $sq_delete = mysql_query("delete from  excise_registration where er_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$res_er_no_reg[er_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$er_no_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$res_er_no_reg[er_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$er_no_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		   
		 }// End EXCISE REGISTRATION
		 ////End EXCISE REGISTRATION
		 
		 // SSI CANCELLATION
		 mysql_select_db($from_db);
		   $sq_ssi_can = mysql_query("select * from  ssi_cancellation where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($res_ssi_can = mysql_fetch_assoc($sq_ssi_can))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_ssi_can[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_ssi_can1 = mysql_query("select ssic_no from  ssi_cancellation");
				$ssi_new_id = mysql_num_rows($sq_ssi_can1) + 1;
				$ssi_new_id = 'SSIC'.$ssi_new_id;
				
				
		        mysql_query("insert into  ssi_cancellation values('$ssi_new_id','$res_ssi_can[date]','$token_no','$res_ssi_can[ssic_no]','$res_ssi_can[date]','$res_ssi_can[token_no]','$res_ssi_can[name_of_the_firm]','$res_ssi_can[penalty]','$res_ssi_can[rd_constitution]','$res_ssi_can[name_of_authorized_signatory]','$res_ssi_can[address_of_business_place1]','$res_ssi_can[address_of_business_place2]','$res_ssi_can[address_of_business_place3]','$res_ssi_can[address_of_business_place4]','$res_ssi_can[city]','$res_ssi_can[state]','$res_ssi_can[pincode]','$res_ssi_can[closing_down_of_business_activity]','$res_ssi_can[any_other_reason]','$res_ssi_can[other_reason]','$res_ssi_can[original_certificate_of_registration]','$res_ssi_can[estimated_charges]','$res_ssi_can[proof_showing_reason_for_cancellation]','$res_ssi_can[prepared_by]','$res_ssi_can[work_done_by]','$res_ssi_can[pan_number]','$res_ssi_can[year]','$res_ssi_can[cust_code]','$res_ssi_can[generic_status]','$res_ssi_can[form_status]')");
				
				mysql_query("insert into forms_token values('ssi_cancellation',	'ssic_no',	'$ssi_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$res_ssi_can[ssic_no]', '$ssi_new_id', 'SSI CANCELLATION', '$res_ssi_can[year]', '$res_ssi_can[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$res_ssi_can[token_no]'");
		 //  $sq_delete = mysql_query("delete from  ssi_cancellation where ssic_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$res_ssi_can[ssic_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$ssi_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$res_ssi_can[ssic_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$ssi_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		
		 }// End SSI CANCELLATION
		 //// End SSI CANCELLATION
		 
		 // VAT AND CST ADDRESS CHANGE
		 mysql_select_db($from_db);
		   $sq_vat_cst_address_change = mysql_query("select * from  vat_cst_address_change where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($res_vat_cst_address_change = mysql_fetch_assoc($sq_vat_cst_address_change))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_vat_cst_address_change[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_vat_cst_address_change1 = mysql_query("select vcac_no from  vat_cst_address_change");
				$vat_cst_address_change_new_id = mysql_num_rows($sq_vat_cst_address_change1) + 1;
				$vat_cst_address_change_new_id = 'VCAC'.$vat_cst_address_change_new_id;
				
				
		        mysql_query("insert into  vat_cst_address_change values('$vat_cst_address_change_new_id','$res_vat_cst_address_change[date]','$token_no','$res_vat_cst_address_change[name_of_the_firm]','$res_vat_cst_address_change[constitution]','$res_vat_cst_address_change[name_of_authorized_signatory]','$res_vat_cst_address_change[old_address_of_business_place1]','$res_vat_cst_address_change[old_address_of_business_place2]','$res_vat_cst_address_change[old_address_of_business_place3]','$res_vat_cst_address_change[old_address_of_business_place4]','$res_vat_cst_address_change[old_city]','$res_vat_cst_address_change[old_pincode]','$res_vat_cst_address_change[old_state]','$res_vat_cst_address_change[new_address_of_business_place1]','$res_vat_cst_address_change[new_address_of_business_place2]','$res_vat_cst_address_change[new_address_of_business_place3]','$res_vat_cst_address_change[new_address_of_business_place4]','$res_vat_cst_address_change[new_city]','$res_vat_cst_address_change[new_pincode]','$res_vat_cst_address_change[new_state]','$res_vat_cst_address_change[electricity_bill_owned_b]','$res_vat_cst_address_change[muncipal_tax_reciept_owned_b]','$res_vat_cst_address_change[other_owned_b]','$res_vat_cst_address_change[txt_other_owned_b]','$res_vat_cst_address_change[electricity_bill_rented_b]','$res_vat_cst_address_change[muncipal_tax_reciept_rented_b]','$res_vat_cst_address_change[certificate_rented_b]','$res_vat_cst_address_change[other_rented_b]','$res_vat_cst_address_change[txt_other_rented_b]','$res_vat_cst_address_change[pan]','$res_vat_cst_address_change[pan_number]','$res_vat_cst_address_change[shop_act_license]','$res_vat_cst_address_change[letter]','$res_vat_cst_address_change[estimated_charges]','$res_vat_cst_address_change[prepared_by]','$res_vat_cst_address_change[work_done_by]','$res_vat_cst_address_change[pan_no]','$res_vat_cst_address_change[year]','$res_vat_cst_address_change[cust_code]','$res_vat_cst_address_change[vat_tin]','$res_vat_cst_address_change[amount_recived]','$res_vat_cst_address_change[balance_amount]','$res_vat_cst_address_change[remaining_amount]','$res_vat_cst_address_change[shop_act_lic]','$res_vat_cst_address_change[noc]','$res_vat_cst_address_change[generic_status]','$res_vat_cst_address_change[form_status]')");
				
				mysql_query("insert into forms_token values('vat_cst_address_change',	'vcac_no',	'$vat_cst_address_change_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$res_vat_cst_address_change[vcac_no]', '$vat_cst_address_change_new_id', 'VAT AND CST ADDRESS CHANGE', '$res_vat_cst_address_change[year]', '$res_vat_cst_address_change[cust_code]', 'form')");
				
			///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		  // $sq_delete = mysql_query("delete from client_info where token_no='$res_vat_cst_address_change[token_no]'");
		 //  $sq_delete = mysql_query("delete from  vat_cst_address_change where vcac_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$res_vat_cst_address_change[vcac_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$vat_cst_address_change_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$res_vat_cst_address_change[vcac_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$vat_cst_address_change_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		   
		 }// End VAT AND CST ADDRESS CHANGE
		 //// End VAT AND CST ADDRESS CHANGE
		 
		 // VAT AND CST CANCELLATION
		 mysql_select_db($from_db);
		   $sq_vat_cst_cancellation = mysql_query("select * from  vat_cst_cancellation where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($res_vat_cst_cancellation = mysql_fetch_assoc($sq_vat_cst_cancellation))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_vat_cst_cancellation[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_vat_cst_cancellation1 = mysql_query("select vcc_no from  vat_cst_cancellation");
				$vat_cst_cancellation_new_id = mysql_num_rows($sq_vat_cst_cancellation1) + 1;
				$vat_cst_cancellation_new_id = 'VCC'.$vat_cst_cancellation_new_id;
				
				
		        mysql_query("insert into  vat_cst_cancellation values('$vat_cst_cancellation_new_id','$res_vat_cst_cancellation[date]','$token_no','$res_vat_cst_cancellation[vcc_no]','$res_vat_cst_cancellation[date]','$res_vat_cst_cancellation[token_no]','$res_vat_cst_cancellation[name_firm]','$res_vat_cst_cancellation[radio_constitution]','$res_vat_cst_cancellation[name_authorised_signatory]','$res_vat_cst_cancellation[address_of_business_place1]','$res_vat_cst_cancellation[address_of_business_place2]','$res_vat_cst_cancellation[address_of_business_place3]','$res_vat_cst_cancellation[address_of_business_place4]','$res_vat_cst_cancellation[city]','$res_vat_cst_cancellation[state]','$res_vat_cst_cancellation[pincode]','$res_vat_cst_cancellation[letterhead_stamp]','$res_vat_cst_cancellation[cancellation_shop_license]','$res_vat_cst_cancellation[original_vat_cst_certi]','$res_vat_cst_cancellation[diss_partnership_firm]','$res_vat_cst_cancellation[last_return_challan]','$res_vat_cst_cancellation[form103]','$res_vat_cst_cancellation[estimated_charges]','$res_vat_cst_cancellation[prepared_by]','$res_vat_cst_cancellation[work_done_by]','$res_vat_cst_cancellation[intime]','$res_vat_cst_cancellation[cust_code]','$res_vat_cst_cancellation[year]','$res_vat_cst_cancellation[generic_status]','$res_vat_cst_cancellation[form_status]','$res_vat_cst_cancellation[pan_no]')");
				
				mysql_query("insert into forms_token values('vat_cst_cancellation',	'vcc_no',	'$vat_cst_cancellation_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$res_vat_cst_cancellation[vcc_no]', '$vat_cst_cancellation_new_id', 'VAT AND CST CANCELLATION', '$res_vat_cst_cancellation[year]', '$res_vat_cst_cancellation[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$res_vat_cst_cancellation[token_no]'");
		 //  $sq_delete = mysql_query("delete from  vat_cst_cancellation where vcc_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$res_vat_cst_cancellation[vcc_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$vat_cst_cancellation_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$res_vat_cst_cancellation[vcc_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$vat_cst_cancellation_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		 }// End VAT AND CST CANCELLATION
		 ///End VAT AND CST CANCELLATION
		 	 
			 
		 // VAT AND CST CLEARENCE CERTIFICATE
		 mysql_select_db($from_db);
		   $sq_vat_cst_clearence_certificate = mysql_query("select * from  vat_cst_clearence_certificate where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($res_vat_cst_clearence_certificate = mysql_fetch_assoc($sq_vat_cst_clearence_certificate))
		   {
		   mysql_select_db($from_db);
		   
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_vat_cst_clearence_certificate[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_vat_cst_clearence_certificate1 = mysql_query("select vccc_no from  vat_cst_clearence_certificate");
				$vat_cst_clearence_certificate_new_id = mysql_num_rows($sq_vat_cst_clearence_certificate1) + 1;
				$vat_cst_clearence_certificate_new_id = 'VCCC'.$vat_cst_clearence_certificate_new_id;
				
				
		        mysql_query("insert into  vat_cst_clearence_certificate values('$vat_cst_clearence_certificate_new_id','$res_vat_cst_clearence_certificate[date]','$token_no','$res_vat_cst_clearence_certificate[name_of_the_firm]','$res_vat_cst_clearence_certificate[constitution]','$res_vat_cst_clearence_certificate[name_of_authorized_signatory]','$res_vat_cst_clearence_certificate[fees]','$res_vat_cst_clearence_certificate[amount_recived]','$res_vat_cst_clearence_certificate[balance_amount]','$res_vat_cst_clearence_certificate[remaining_amount]','$res_vat_cst_clearence_certificate[period_clearance_certi_start]','$res_vat_cst_clearence_certificate[period_clearance_certi_end]','$res_vat_cst_clearence_certificate[vat_cst_return_challan]','$res_vat_cst_clearence_certificate[vat_paid_challan]','$res_vat_cst_clearence_certificate[profession_tax_challan]','$res_vat_cst_clearence_certificate[vast_clearance_certificate]','$res_vat_cst_clearence_certificate[txt_vast_clearance_certificate]','$res_vat_cst_clearence_certificate[estimated_charges]','$res_vat_cst_clearence_certificate[prepared_by]','$res_vat_cst_clearence_certificate[work_done_by]','$res_vat_cst_clearence_certificate[cust_code]','$res_vat_cst_clearence_certificate[year]','$res_vat_cst_clearence_certificate[generic_status]','$res_vat_cst_clearence_certificate[form_status]','$res_vat_cst_clearence_certificate[pan_no]','$res_vat_cst_clearence_certificate[intime]')");
				
				mysql_query("insert into forms_token values('vat_cst_clearence_certificate',	'vccc_no',	'$vat_cst_clearence_certificate_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$res_vat_cst_clearence_certificate[vccc_no]', '$vat_cst_clearence_certificate_new_id', 'VAT AND CST CLEARENCE CERTIFICATE', '$res_vat_cst_clearence_certificate[year]', '$res_vat_cst_clearence_certificate[cust_code]', 'form')");
				
			///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		  // $sq_delete = mysql_query("delete from client_info where token_no='$res_vat_cst_clearence_certificate[token_no]'");
		 //  $sq_delete = mysql_query("delete from  vat_cst_clearence_certificate where vccc_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$res_vat_cst_clearence_certificate[vccc_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$vat_cst_clearence_certificate_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$res_vat_cst_clearence_certificate[vccc_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$vat_cst_clearence_certificate_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		 
		   
		 }// End VAT AND CST CLEARENCE CERTIFICATE








// VAT ASSESSMENT
mysql_select_db($from_db);
		   $sq_vat_assessment = mysql_query("select * from  vat_assessment where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($res_vat_assessment = mysql_fetch_assoc($sq_vat_assessment))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_vat_assessment[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_vat_assessment1 = mysql_query("select va_no from  vat_assessment");
				$vat_assessment_new_id = mysql_num_rows($sq_vat_assessment1) + 1;
				$vat_assessment_new_id = 'VA'.$vat_assessment_new_id;
				
				
		        mysql_query("insert into  vat_assessment values('$vat_assessment_new_id','$res_vat_assessment[date]','$token_no','$res_vat_assessment[name_of_the_firm]','$res_vat_assessment[rd_constitution]','$res_vat_assessment[name_of_authorized_signatory]','$res_vat_assessment[address_of_business_place1]','$res_vat_assessment[address_of_business_place2]','$res_vat_assessment[address_of_business_place3]','$res_vat_assessment[address_of_business_place4]','$res_vat_assessment[city]','$res_vat_assessment[state]','$res_vat_assessment[pincode]','$res_vat_assessment[period1]','$res_vat_assessment[period2]','$res_vat_assessment[compute_vat_cst]','$res_vat_assessment[compute_vat_cst_amount]','$res_vat_assessment[put_flag_tag_asset_purchases_sales]','$res_vat_assessment[estimated_charges]','$res_vat_assessment[rd_are_there_any_extra_ordinary_acti]','$res_vat_assessment[are_there_any_extra_ordinary_acti_text]','$res_vat_assessment[rd_is_there_any_asset_sales]','$res_vat_assessment[is_there_any_asset_sales_text]','$res_vat_assessment[rd_whether_any_deposit]','$res_vat_assessment[rd_letter_authority_form709]','$res_vat_assessment[rd_profession_tax_paid_challan]','$res_vat_assessment[rd_copy_balace_sheet]','$res_vat_assessment[any_other_information]','$res_vat_assessment[bill_no]','$res_vat_assessment[bill_date]','$res_vat_assessment[amount]','$res_vat_assessment[prepared_by]','$res_vat_assessment[work_done_by]','$res_vat_assessment[challan_of_rs_2500]','$res_vat_assessment[pan_number]','$res_vat_assessment[year]','$res_vat_assessment[cust_code]','$res_vat_assessment[c_form]','$res_vat_assessment[h_form]','$res_vat_assessment[export_sales_bils]','$res_vat_assessment[vat_applicable]','$res_vat_assessment[vat_audit_report_submidtted]','$res_vat_assessment[signed_vat_audit_report]','$res_vat_assessment[vat_cst_returns_revised]','$res_vat_assessment[j1_j2_returns_revised]','$res_vat_assessment[vat_challans_include_tds_certificates]','$res_vat_assessment[purchase_order]','$res_vat_assessment[cancelled_cheque]','$res_vat_assessment[suppliers_ledger_account]','$res_vat_assessment[payment_pending_from_client]','$res_vat_assessment[labour_bills]','$res_vat_assessment[scrap_sale]','$res_vat_assessment[scrap_sale_bill]','$res_vat_assessment[tds_on_scrap_sale]','$res_vat_assessment[balance_amount]','$res_vat_assessment[scrap_amount]','$res_vat_assessment[tds_scrap_amount]','$res_vat_assessment[generic_status]','$res_vat_assessment[form_status]')");
				
				mysql_query("insert into forms_token values('vat_assessment',	'va_no',	'$vat_assessment_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$res_vat_assessment[va_no]', '$vat_assessment_new_id', 'VAT ASSESSMENT', '$res_vat_assessment[year]', '$res_vat_assessment[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		   //$sq_delete = mysql_query("delete from client_info where token_no='$res_vat_assessment[token_no]'");
		  // $sq_delete = mysql_query("delete from  vat_assessment where va_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$res_vat_assessment[va_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$vat_assessment_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$res_vat_assessment[va_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$vat_assessment_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		   
		   
		 }// End VAT ASSESSMENT
		 
		 
		 
		 
		 
		 // CHITFUND REGISTRATION
		 mysql_select_db($from_db);
		   $sq_chitfund_registration = mysql_query("select * from  chitfund_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($res_chitfund_registration = mysql_fetch_assoc($sq_chitfund_registration))
		   {
		   mysql_select_db($from_db);
		   
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_chitfund_registration[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_chitfund_registration1 = mysql_query("select cr_no from  chitfund_registration");
				$chitfund_regi_new_id = mysql_num_rows($sq_chitfund_registration1) + 1;
				$chitfund_regi_new_id = 'CR'.$chitfund_regi_new_id;
				
				
		        mysql_query("insert into  chitfund_registration values('$chitfund_regi_new_id','$res_chitfund_registration[date]','$token_no','$res_chitfund_registration[cr_no]','$res_chitfund_registration[date]','$res_chitfund_registration[token_no]','$res_chitfund_registration[name_of_the_firm]','$res_chitfund_registration[constitution]','$res_chitfund_registration[name_of_authorized_signatory]','$res_chitfund_registration[address_of_business_place1]','$res_chitfund_registration[address_of_business_place2]','$res_chitfund_registration[address_of_business_place3]','$res_chitfund_registration[address_of_business_place4]','$res_chitfund_registration[city]','$res_chitfund_registration[state]','$res_chitfund_registration[pin_code]','$res_chitfund_registration[electricity_bill_owned_b]','$res_chitfund_registration[muncipal_tax_reciept_owned_b]','$res_chitfund_registration[passport_owned_b]','$res_chitfund_registration[driving_license_owned_b]','$res_chitfund_registration[election_card_owned_b]','$res_chitfund_registration[other_owned_b]','$res_chitfund_registration[txt_other_owned_b]','$res_chitfund_registration[electricity_bill_rented_b]','$res_chitfund_registration[muncipal_tax_reciept_rented_b]','$res_chitfund_registration[certificate_rented_b]','$res_chitfund_registration[other_rented_b]','$res_chitfund_registration[txt_other_rented_b]','$res_chitfund_registration[electricity_bill_owned_r]','$res_chitfund_registration[muncipal_tax_reciept_owned_r]','$res_chitfund_registration[passport_owned_r]','$res_chitfund_registration[driving_license_owned_r]','$res_chitfund_registration[election_card_owned_r]','$res_chitfund_registration[other_owned_r]','$res_chitfund_registration[txt_other_owned_r]','$res_chitfund_registration[electricity_bill_rented_r]','$res_chitfund_registration[muncipal_tax_reciept_rented_r]','$res_chitfund_registration[certificate_rented_r]','$res_chitfund_registration[other_rented_r]','$res_chitfund_registration[txt_other_rented_r]','$res_chitfund_registration[date_of_commencement]','$res_chitfund_registration[estimated_charges]','$res_chitfund_registration[shop_act_license]','$res_chitfund_registration[grampanchayat_noc]','$res_chitfund_registration[pan]','$res_chitfund_registration[pan_of_owner_premisis]','$res_chitfund_registration[place_of_business]','$res_chitfund_registration[place_of_business_text]','$res_chitfund_registration[name_of_bank]','$res_chitfund_registration[branch]','$res_chitfund_registration[account_number]','$res_chitfund_registration[micr_code]','$res_chitfund_registration[profession_tax_certificats]','$res_chitfund_registration[company_letter_head]','$res_chitfund_registration[photo]','$res_chitfund_registration[profession_tax_no]','$res_chitfund_registration[partnership_deed]','$res_chitfund_registration[memorandum_and_articles_of_association]','$res_chitfund_registration[covering_letter]','$res_chitfund_registration[prepared_by]','$res_chitfund_registration[work_done_by]','$res_chitfund_registration[cust_code]','$res_chitfund_registration[year]','$res_chitfund_registration[pan_number]','$res_chitfund_registration[form_status]','$res_chitfund_registration[generic_status]')");
				
				mysql_query("insert into forms_token values('chitfund_registration',	'cr_no',	'$chitfund_regi_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$res_chitfund_registration[cr_no]', '$chitfund_regi_new_id', 'CHITFUND REGISTRATION', '$res_chitfund_registration[year]', '$res_chitfund_registration[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		 //  $sq_delete = mysql_query("delete from client_info where token_no='$res_chitfund_registration[token_no]'");
		 //  $sq_delete = mysql_query("delete from  chitfund_registration where cr_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$res_chitfund_registration[cr_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$chitfund_regi_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$res_chitfund_registration[cr_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$chitfund_regi_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		 
		   
		  }// End CHITFUND REGISTRATION
		////// End CHITFUND REGISTRATION

// E-TDS REURNS Filling
		   mysql_select_db($from_db);
		   $sq_etds_filing = mysql_query("select * from  e_tds_filing where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'");
		   while($res_etds_filing = mysql_fetch_assoc($sq_etds_filing))
		   {
		   mysql_select_db($from_db);
		   		$sq_token_from_old = mysql_query("select * from client_info where token_no='$res_etds_filing[token_no]'");
				while($r_token_from_old = mysql_fetch_assoc($sq_token_from_old))
				{
				   mysql_select_db($to_db);
				   $sq_token = mysql_query("select token_no from client_info");
				   $token_no = mysql_num_rows($sq_token) + 1;
				   $token_no = 'T'.$token_no;
				   
				   mysql_query("insert into client_info values('$token_no',	'$r_token_from_old[date]',	'$r_token_from_old[client_name]',	'$r_token_from_old[company]',	'$r_token_from_old[contact_no]',	'$r_token_from_old[visitors_name]',	'$r_token_from_old[mob_no]',	'$r_token_from_old[in_time]',	'$r_token_from_old[out_time]',	'$r_token_from_old[email]',	'$r_token_from_old[client_replay]',	'$r_token_from_old[tan_reg]',	'$r_token_from_old[pan_reg]',	'$r_token_from_old[shopact_reg]',	'$r_token_from_old[shopact_renewal]',	'$r_token_from_old[shopact_cancellation]',	'$r_token_from_old[income_tax_return]',	'$r_token_from_old[vat_reg]',	'$r_token_from_old[status]',	'$r_token_from_old[department]',	'$r_token_from_old[visitor_remark]',	'$r_token_from_old[client_type]',	'$r_token_from_old[office_remark]',	'$r_token_from_old[attended_by]',	'$r_token_from_old[assigned_to]',	'$r_token_from_old[temp_count]',	'$r_token_from_old[approved_name]',	'$r_token_from_old[approved_date]',	'$r_token_from_old[approved_remarks]',	'$r_token_from_old[authorized_name]',	'$r_token_from_old[authorized_date]',	'$r_token_from_old[authorized_remarks]',	'$r_token_from_old[form_name]',	'$r_token_from_old[year]',	'$r_token_from_old[generic_status]')");
				}
		       
			    mysql_select_db($to_db);
				$sq_etds_filing1 = mysql_query("select etf_no from  e_tds_filing");
				$etds_filing_new_id = mysql_num_rows($sq_etds_filing1) + 1;
				$etds_filing_new_id = 'ETF'.$etds_filing_new_id;
				
				
		        mysql_query("insert into  e_tds_filing values('$etds_filing_new_id','$res_etds_filing[date]','$token_no','$res_etds_filing[name_of_the_firm]','$res_etds_filing[tan_no]','$res_etds_filing[address1]','$res_etds_filing[address2]','$res_etds_filing[address3]','$res_etds_filing[address4]','$res_etds_filing[city]','$res_etds_filing[state]','$res_etds_filing[pincode]','$res_etds_filing[pan_no]','$res_etds_filing[year]','$res_etds_filing[cust_code]','$res_etds_filing[type_of_return]','$res_etds_filing[information_about_return]','$res_etds_filing[rate_of_tds_contractors]','$res_etds_filing[amount_paid_contractors]','$res_etds_filing[amount_deducted_as_tds_contractors]','$res_etds_filing[rate_of_tds_interest]','$res_etds_filing[amount_paid_interest]','$res_etds_filing[amount_deducted_as_tds_interest]','$res_etds_filing[rate_of_tds_commission_brokerage]','$res_etds_filing[amount_paid_commission_brokerage]','$res_etds_filing[amount_deducted_as_tds_commission_brokerage]','$res_etds_filing[rate_of_tds_professional_fess]','$res_etds_filing[amount_paid_professional_fess]','$res_etds_filing[amount_deducted_as_tds_professional_fess]','$res_etds_filing[rate_of_tds_rent]','$res_etds_filing[amount_paid_rent]','$res_etds_filing[amount_deducted_as_tds_rent]','$res_etds_filing[rate_of_tds_salary]','$res_etds_filing[amount_paid_salary]','$res_etds_filing[amount_deducted_as_tds_salary]','$res_etds_filing[rate_of_tds_other]','$res_etds_filing[amount_paid_other]','$res_etds_filing[amount_deducted_as_tds_other]','$res_etds_filing[details_of_tds_payment_made]','$res_etds_filing[bank_name]','$res_etds_filing[account_no]','$res_etds_filing[estimated_charges]','$res_etds_filing[bill_no]','$res_etds_filing[bill_date]','$res_etds_filing[amount]','$res_etds_filing[prepared_by]','$res_etds_filing[work_done_by]','$res_etds_filing[approved_by]','$res_etds_filing[generic_status]','$res_etds_filing[form_status]','$res_etds_filing[total_rate_of_tds]','$res_etds_filing[total_amount_paid]','$res_etds_filing[total_amount_deducted_as_tds]','$res_etds_filing[branch_of_bank]','$res_etds_filing[amount_of_cheque]')");
				
				mysql_query("insert into forms_token values('e_tds_filing',	'etf_no',	'$etds_filing_new_id',	'$token_no',  '')");
				
				mysql_query("insert into rename_records values('$res_etds_filing[etf_no]', '$etds_filing_new_id', 'E-TDS REURNS Filling', '$res_etds_filing[year]', '$res_etds_filing[cust_code]', 'form')");
				
				///////// For Generic Remarks of tasks forms
		   mysql_select_db($from_db);
		  // $sq_delete = mysql_query("delete from client_info where token_no='$res_etds_filing[token_no]'");
		 //  $sq_delete = mysql_query("delete from  e_tds_filing where etf_no='$r_task_master[input_type_id]'");
		   $sq_generic_remarks = mysql_query("select * from generic_remarks where id='$res_etds_filing[etf_no]'");
		   while($r_generic_remarks1 = mysql_fetch_assoc($sq_generic_remarks))
		   {
		   
		        mysql_select_db($to_db);
				
		        mysql_query("insert into generic_remarks values('$r_generic_remarks1[tablename]',	'$r_generic_remarks1[primary_field]',	'$etds_filing_new_id',	'$r_generic_remarks1[by_emp]',	'$r_generic_remarks1[date]',	'$r_generic_remarks1[remarks]',	'$r_generic_remarks1[time]',	'$r_generic_remarks1[role]',	'$r_generic_remarks1[roc_category]')");

				
		   }
		   /////////// For Generic Approvals of tasks form
		   mysql_select_db($from_db);
		   $sq_generic_approvals_form = mysql_query("select * from generic_approvals where id='$res_etds_filing[etf_no]'");
		   while($r_generic_approvals1 = mysql_fetch_assoc($sq_generic_approvals_form))
		   {
		   		mysql_select_db($to_db);
				
		 		mysql_query("insert into generic_approvals values('$r_generic_approvals1[tablename]',	'$etds_filing_new_id',	'$r_generic_approvals1[by]',	'$r_generic_approvals1[date]',	'$r_generic_approvals1[remarks]',	'$r_generic_approvals1[time]',	'$r_generic_approvals1[role]',	'$r_generic_approvals1[accepted_rejected]',	'$r_generic_approvals1[roc_category]')");
		   }
		   
		  
		 }// End E-TDS REURNS Filling
		 ////End E-TDS REURNS Filling
		 
echo "Seperate forms completed";      
//file_put_contents($log_file_for_split, "Seperate forms completed "."\r\n", FILE_APPEND | LOCK_EX);
*/	  
//////////////////////////// End Pending Forms //////////////////////////////////////



?>