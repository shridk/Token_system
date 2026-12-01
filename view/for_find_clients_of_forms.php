
<?php
function for_find_clients_of_forms($table_name,$id_array,$feature_type,$status,$selected_date,$dept_no)
{
////////////////////////////////////////////code for ROC forms/////////////////////////////////////////////////////////////////////////////////////
	if($table_name == 'private_cmpy_various_form_used')
	{	
           if($status=='Completed' || $status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
		   {
				$size_of_array = sizeof($id_array);
				$count = 1;
				echo '<tr><th colspan="4"><center><font color="#663300"><b>CLIENTS OF '.$feature_type.'('.$status.')</b></font></center></th><tr>';
				for($i=0;$i<$size_of_array;$i++)
				{
				 $sq_forms_roc = mysql_query("select cust_code,fcroc_no,roc_category from private_cmpy_various_form_used where date='$selected_date' and form_status='Complete' and fcroc_no='$id_array[$i]' and roc_category='$feature_type'");
					 
					 while($res_forms_roc = mysql_fetch_array($sq_forms_roc))
					 {
						$client_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_forms_roc[cust_code]'"));
						
						if($count%2!=0)
						  echo '<tr style="background-color:#EED7ED">';   
						echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>'.$res_forms_roc['fcroc_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="../register/forms/private_cmpy_various_form_used_select.php" method="post">'.'<input type="text" id="txt_id" name="txt_id" value="'.$res_forms_roc['fcroc_no'].'" style="display:none" />'.'<input type="text" id="txt_form_name" name="txt_form_name" value="'.$feature_type.'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
												
						$count++;
					 }
				 }	
			}
			elseif($status=='Created' || $status=='Work In Progress')
			{ 
			   
				$size_of_array = sizeof($id_array);
				$count = 1;
				echo '<tr><th colspan="4"><center><font color="#663300"><b>CLIENTS OF '.$feature_type.'('.$status.')</b></font></center></th><tr>';
				for($i=0;$i<$size_of_array;$i++)
				{
				 $sq_forms_roc = mysql_query("select cust_code,fcroc_no,roc_category from private_cmpy_various_form_used where date='$selected_date' and form_status!='Complete' and fcroc_no='$id_array[$i]' and roc_category='$feature_type'");
					 
					 while($res_forms_roc = mysql_fetch_array($sq_forms_roc))
					 {
						$client_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_forms_roc[cust_code]'"));
						
						if($count%2!=0)
						  echo '<tr style="background-color:#EED7ED">';   
						echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>'.$res_forms_roc['fcroc_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="../register/forms/private_cmpy_various_form_used_select.php" method="post">'.'<input type="text" id="txt_id" name="txt_id" value="'.$res_forms_roc['fcroc_no'].'" style="display:none" />'.'<input type="text" id="txt_form_name" name="txt_form_name" value="'.$feature_type.'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
											
						$count++;
					 }
				 }	
			}
	
	}////////////////////////////////////////////code for ITR forms/////////////////////////////////////////////////////////////////////////////////////
	elseif($table_name == 'itr_salary' || $table_name == 'itr_business' || $table_name == 'itr_co_operative' || $table_name == 'itr_company' || $table_name == 'itr_trust' || $table_name == 'itr_tax_audit')
	{	
           if($status=='Completed' || $status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
		   {
	//////////////////////////////////////////////to find primary field////////////////////////////////////////////////////////////////// 
			   $find_primary_field = mysql_fetch_assoc(mysql_query("select distinct(primary_field) from generic_remarks where tablename='$table_name'"));
			   $primary_key = $find_primary_field['primary_field'];
			  
			   
				$size_of_array = sizeof($id_array);
				$count = 1;
				echo '<tr><th colspan="4"><center><font color="#663300"><b>CLIENTS OF '.$feature_type.'('.$status.')</b></font></center></th><tr>';
				for($i=0;$i<$size_of_array;$i++)
				{
				 $sq_forms_table_itr = mysql_query("select * from $table_name where date='$selected_date' and form_status='Complete' and $primary_key='$id_array[$i]'");
					 
					 while($res_forms_table_itr = mysql_fetch_array($sq_forms_table_itr))
					 {
						$client_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_forms_table_itr[cust_code]'"));
						
						if($count%2!=0)
						  echo '<tr style="background-color:#EED7ED">';   
						echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>'.$res_forms_table_itr[0].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="../register/forms/update_income_tax_return.php" method="post">'.'<input type="text" id="txt_itr_no" name="txt_itr_no" value="'.$res_forms_table_itr[0].'" style="display:none" />'.'<input type="text" id="txt_origin" name="txt_origin" value="direct_update_forms" style="display:none" />'.'<input type="text" id="cmb_itr_category" name="cmb_itr_category" value="'.$table_name.'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
						
						
						$count++;
					 }
				 }	
			}
			elseif($status=='Created' || $status=='Work In Progress')
			{
			
			
	//////////////////////////////////////////////to find primary field////////////////////////////////////////////////////////////////// 
			   $find_primary_field = mysql_fetch_assoc(mysql_query("select distinct(primary_field) from generic_remarks where tablename='$table_name'"));
			   $primary_key = $find_primary_field['primary_field'];
			  
			   
				$size_of_array = sizeof($id_array);
				$count = 1;
				echo '<tr><th colspan="4"><center><font color="#663300"><b>CLIENTS OF '.$feature_type.'('.$status.')</b></font></center></th><tr>';
				for($i=0;$i<$size_of_array;$i++)
				{
				 $sq_forms_table_itr = mysql_query("select * from $table_name where date='$selected_date' and form_status!='Complete' and $primary_key='$id_array[$i]'");
					 
					 while($res_forms_table_itr = mysql_fetch_array($sq_forms_table_itr))
					 {
						$client_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_forms_table_itr[cust_code]'"));
						
						if($count%2!=0)
						  echo '<tr style="background-color:#EED7ED">';   
						echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>'.$res_forms_table_itr[0].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="../register/forms/update_income_tax_return.php" method="post">'.'<input type="text" id="txt_itr_no" name="txt_itr_no" value="'.$res_forms_table_itr[0].'" style="display:none" />'.'<input type="text" id="txt_origin" name="txt_origin" value="direct_update_forms" style="display:none" />'.'<input type="text" id="cmb_itr_category" name="cmb_itr_category" value="'.$table_name.'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';				
						
						$count++;
					 }
				 }		
			
			}	
	
	}
	elseif($table_name=='tax_payment_register')////////////////for receipt and payment code
	{
		if($status=='Completed' || $status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
		   {
				$size_of_array = sizeof($id_array);
				$count = 1;
				echo '<tr><th colspan="7"><center><font color="#663300"><b>CLIENTS OF '.$feature_type.'('.$status.')</b></font></center></th><tr>';
				for($i=0;$i<$size_of_array;$i++)
				{
				 $sq_forms_receipt_and_payment = mysql_query("select cust_code,tpr_no,net_amount,payment_total,grand_total from tax_payment_register where date='$selected_date' and form_status='Complete' and tpr_no='$id_array[$i]'");
					 
					 while($res_forms_receipt_and_payment = mysql_fetch_array($sq_forms_receipt_and_payment))
					 {
						$client_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_forms_receipt_and_payment[cust_code]'"));
						
						if($count%2!=0)
						  echo '<tr style="background-color:#EED7ED">';   
						echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>'.$res_forms_receipt_and_payment['net_amount'].'</td><td>'.$res_forms_receipt_and_payment['payment_total'].'</td><td>'.$res_forms_receipt_and_payment['grand_total'].'</td><td>'.$res_forms_receipt_and_payment['tpr_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="../register/forms/tax_payment_update.php" method="post">'.'<input type="text" id="cmb_tpr_no" name="cmb_tpr_no" value="'.$res_forms_receipt_and_payment['tpr_no'].'" style="display:none" />'.'<input type="text" id="txt_form_name" name="txt_form_name" value="'.$feature_type.'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
												
						$count++;
					 }
				 }	
			}
			elseif($status=='Created' || $status=='Work In Progress')
			{ 
			   
				$size_of_array = sizeof($id_array);
				$count = 1;
				echo '<tr><th colspan="7"><center><font color="#663300"><b>CLIENTS OF '.$feature_type.'('.$status.')</b></font></center></th><tr>';
				for($i=0;$i<$size_of_array;$i++)
				{
				 $sq_forms_receipt_and_payment = mysql_query("select cust_code,tpr_no,net_amount,payment_total,grand_total from tax_payment_register where date='$selected_date' and form_status!='Complete' and tpr_no='$id_array[$i]'");
					 
					 while($res_forms_receipt_and_payment = mysql_fetch_array($sq_forms_receipt_and_payment))
					 {
						$client_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_forms_receipt_and_payment[cust_code]'"));
						
						if($count%2!=0)
						  echo '<tr style="background-color:#EED7ED">';   
						//echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>'.$res_forms_receipt_and_payment['tpr_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="../register/forms/tax_payment_register_select.php" method="post">'.'<input type="text" id="txt_id" name="txt_id" value="'.$res_forms_receipt_and_payment['tpr_no'].'" style="display:none" />'.'<input type="text" id="txt_form_name" name="txt_form_name" value="'.$feature_type.'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
						echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>Net Amount: '.$res_forms_receipt_and_payment['net_amount'].'</td><td>Payment Total: '.$res_forms_receipt_and_payment['payment_total'].'</td><td>Grand Total: '.$res_forms_receipt_and_payment['grand_total'].'</td><td>'.$res_forms_receipt_and_payment['tpr_no'].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="../register/forms/tax_payment_update.php" method="post">'.'<input type="text" id="cmb_tpr_no" name="cmb_tpr_no" value="'.$res_forms_receipt_and_payment['tpr_no'].'" style="display:none" />'.'<input type="text" id="txt_form_name" name="txt_form_name" value="'.$feature_type.'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';											
						$count++;
					 }
				 }	
			}
	
	}
	else//////////////////////////////////code other forms//////////////////////////////////////////////////////
	{
	
	
           if($status=='Completed' || $status=='Approved By HOD' || $status=='Approved By Manager' || $status=='Approved By GM' || $status=='Authorized By Admin')
		   {
	//////////////////////////////////////////////to find primary field////////////////////////////////////////////////////////////////// 
			   $find_primary_field = mysql_fetch_assoc(mysql_query("select distinct(primary_field) from generic_remarks where tablename='$table_name'"));
			   $primary_key = $find_primary_field['primary_field'];
			  
			   
				$size_of_array = sizeof($id_array);
				$count = 1;
				echo '<tr><th colspan="4"><center><font color="#663300"><b>CLIENTS OF '.$feature_type.'('.$status.')</b></font></center></th><tr>';
				for($i=0;$i<$size_of_array;$i++)
				{
				 $sq_forms_table_d2 = mysql_query("select * from $table_name where date='$selected_date' and form_status='Complete' and $primary_key='$id_array[$i]'");
					 
					 while($res_forms_table_d2 = mysql_fetch_array($sq_forms_table_d2))
					 {
						$client_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_forms_table_d2[cust_code]'"));
						$sq_update_link = mysql_query("select update_form_link from tasks where task_name='$feature_type'");
						while($res_update_link = mysql_fetch_array($sq_update_link)) 
						{
						if($count%2!=0)
						  echo '<tr style="background-color:#EED7ED">';   
						echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>'.$res_forms_table_d2[0].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="../register/forms/'.$res_update_link['update_form_link'].'" method="post">'.'<input type="text" id="txt_id" name="txt_id" value="'.$res_forms_table_d2[0].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
						 }
						
						$count++;
					 }
				 }	
			}
			elseif($status=='Created' || $status=='Work In Progress')
			{
			
			
	//////////////////////////////////////////////to find primary field////////////////////////////////////////////////////////////////// 
			   $find_primary_field = mysql_fetch_assoc(mysql_query("select distinct(primary_field) from generic_remarks where tablename='$table_name'"));
			   $primary_key = $find_primary_field['primary_field'];
			  
			   
				$size_of_array = sizeof($id_array);
				$count = 1;
				echo '<tr><th colspan="4"><center><font color="#663300"><b>CLIENTS OF '.$feature_type.'('.$status.')</b></font></center></th><tr>';
				for($i=0;$i<$size_of_array;$i++)
				{
				 $sq_forms_table_d2 = mysql_query("select * from $table_name where date='$selected_date' and form_status!='Complete' and $primary_key='$id_array[$i]'");
					 
					 while($res_forms_table_d2 = mysql_fetch_array($sq_forms_table_d2))
					 {
						$client_name_res = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$res_forms_table_d2[cust_code]'"));
						$sq_update_link = mysql_query("select update_form_link from tasks where task_name='$feature_type'");
						while($res_update_link = mysql_fetch_array($sq_update_link)) 
						{
						if($count%2!=0)
						  echo '<tr style="background-color:#EED7ED">';   
						echo '<td>'.$count.'</td><td>'.$client_name_res['cust_name'].'</td><td>'.$res_forms_table_d2[0].'</td><td><form name="frm_update" id="frm_update" target="_blank" action="../register/forms/'.$res_update_link['update_form_link'].'" method="post">'.'<input type="text" id="txt_id" name="txt_id" value="'.$res_forms_table_d2[0].'" style="display:none" />'.'<input type="submit" name="btn_for_update" id="btn_for_update" value="View"/></form></td></tr>';
						 }
						
						$count++;
					 }
				 }		
			
			}
	
	}
	
	



}


?>