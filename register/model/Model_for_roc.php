<?PHP
ini_set("error_reporting", E_ALL & ~E_DEPRECATED);
mysql_connect('localhost', 'root', '');
mysql_select_db('client_token_appdb');

if(!isset($_SESSION))
 session_start();

mysql_select_db($_SESSION['dbname']);


        // include('fpdf.php');
CLASS Model {
 
     VAR $db;
	 public $result;
	 
	  FUNCTION Model() {
          $this->db = mysql_connect('localhost', 'root', '')
           or DIE ("Unable to connect to Database Server");
 
          MYSQL_SELECT_DB ($_SESSION['dbname'], $this->db) or DIE ("Could not select database");
     }
 
     FUNCTION query($sql) {
          $result = MYSQL_QUERY ($sql, $this->db) or DIE ("Invalid query='$ " . MYSQL_ERROR());
          RETURN $result;
     }
	 
    FUNCTION fetch($sql) {
          $data = ARRAY();
          $result = $this->query($sql);
 
          WHILE($row = MYSQL_FETCH_ASSOC($result)) {
               $data[] = $row;
          }
               RETURN $data;
     }
     ///////////////////////////
     FUNCTION getone($sql) {
     $result = $this->query($sql);
 
     IF(MYSQL_NUM_ROWS($result) == 0)
          $value = FALSE;
     ELSE
          $value = MYSQL_RESULT($result, 0);
          RETURN $value;
     }
////////// ///////////////////////////////////////////////
	 
//for date convert
public function dateconvert($regis_date) 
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
//end for date convert

///////////////////////////////////////////////////Code Add ROC Form//////////////////////////////////////////
public function add_private_cmpy_various_form_used($fcroc_no,$date,$token_no,$name_of_the_company,$change_address_form18_1,$change_address_form18_2,$change_address_form18_3,$change_address_form18_4,$city,$pin_code,$state,$rd_din1,$sir_no_din1,$name_of_directors_din1,$rd_din4,$sir_no_din4,$name_of_directors_din4,$rdb_income_tax_pan,$income_tax_pan_text,$rdb_permanent_residential_address,$permanent_residential_address_text,$rdb_present_residential_address,$present_residential_address_text,$rd_change_name_of_existing_company,$sir_no_change_name_of_existing_company,$proposed_name_of_the_company,$state_the_significance,$reasons_for_the_change_the_name,$company_to_be_included_in_its_moa,$rd_form_1_b,$rd_recived_name_approval_letter,$form_23_srn_number,$rd_form_18,$new_address,$rdb_owned_by_company,$rdb_owned_by_director,$rdb_taken_on_lease_by_company,$rdb_owned_by_any_other_entity,$rdb_director_appointment,$sir_no_director_appointment,$name_of_director_appointment,$din_number_appointment,$rdb_director_cessation,$sir_no_cessation,$director_cessation,$din_number_cessation,$rd_form_23,$rdb_alterration_in_object_clause,$rdb_change_of_name,$rdb_increase_in_authorised_capital_or_no_of_members,$rdb_other,$other_form_23_text,$rd_form_2_return_allotment,$sir_no_form2_return_allotment,$name_of_director_form2_return_allotment,$number_of_shares_allotted,
$nominal_amount_per_share,$rd_authorized_capital_form5,$existing_authorized_capital,$rdb_increase_authorised_capital,$increase_authorised_capital,$rdb_reduce_authorised_capital,$reduce_authorised_capital,$rdb_form8,$rd_creation_of_charge,$rdb_modification_charge,$type_of_charge_on,$particulars_of_the_charge_holder,$amount_secured_by_the_charge,$rate_of_interest,$terms_of_payment,$rdb_form_17_for_satisfaction,$charge_creation_identification_no,$date_of_satisfaction_charge_in_full,
$final_amount_secured,$rdb_appointment_of_auditors_form_23_b,$rdb_appointment_letter_recived,$auditor_name,$rdb_company_closer,$rdb_two_year_balance_sheet_recived,
$rdb_recived_annexure_a_b_c,$estimated_charges,$pan_number,$cust_code,$year,$roc_category)
{
  if($fcroc_no!='' && $date!='' && $token_no!='' && $name_of_the_company!='' && $change_address_form18_1!='')
  {
  $date1 = $this-> dateconvert($date);
  $date_satisfaction = $this-> dateconvert($date_of_satisfaction_charge_in_full);
  
 $sq = "insert into private_cmpy_various_form_used values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_company','$change_address_form18_1','$change_address_form18_2','$change_address_form18_3','$change_address_form18_4','$city','$pin_code','$state','$rd_din1','$rd_din4','$rd_change_name_of_existing_company',
 '$reasons_for_the_change_the_name','$company_to_be_included_in_its_moa','$rd_form_1_b','$rd_recived_name_approval_letter','$form_23_srn_number','$rd_form_18','$new_address','$rdb_owned_by_company','$rdb_owned_by_director','$rdb_taken_on_lease_by_company','$rdb_owned_by_any_other_entity','$rdb_director_appointment','$rdb_director_cessation',
 '$rd_form_23','rdb_alterration_in_object_clause','$rdb_change_of_name','$rdb_increase_in_authorised_capital_or_no_of_members','$rdb_other','$other_form_23_text','$rd_form_2_return_allotment',
 '$rd_authorized_capital_form5','$existing_authorized_capital','$rdb_increase_authorised_capital','$increase_authorised_capital','$rdb_reduce_authorised_capital','$reduce_authorised_capital','$rdb_form8','$rd_creation_of_charge','$rdb_modification_charge','$type_of_charge_on','$particulars_of_the_charge_holder','$amount_secured_by_the_charge','$rate_of_interest','$terms_of_payment','$rdb_form_17_for_satisfaction','$charge_creation_identification_no','$date_satisfaction','
$final_amount_secured','$rdb_appointment_of_auditors_form_23_b','$rdb_appointment_letter_recived','$auditor_name','$rdb_company_closer','$rdb_two_year_balance_sheet_recived','$rdb_recived_annexure_a_b_c','$estimated_charges','$pan_number','$cust_code','$year','','','$roc_category')";

//code for din1
$count = sizeof($sir_no_din1);
		
		$count = sizeof($sir_no_din1);
		for($s=0;$s<$count;$s++)
		{
			
 $sq1 = mysql_query("insert into private_cmpy_various_din1 values('$_SESSION[form_code]','$sir_no_din1[$s]','$name_of_directors_din1[$s]','$roc_category')");          
		
		}

//code for din4
		
		$count = sizeof($sir_no_din4);
		for($s=0;$s<$count;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_din4 values('$_SESSION[form_code]','$sir_no_din4[$s]','$name_of_directors_din4[$s]','$rdb_income_tax_pan[$s]','$income_tax_pan_text[$s]','$rdb_permanent_residential_address[$s]','$permanent_residential_address_text[$s]','$rdb_present_residential_address[$s]','$present_residential_address_text[$s]','$roc_category')");          
		
		}

//code for change_name_of_existing_company
$count = sizeof($sir_no_change_name_of_existing_company);
		
		for($s=0;$s<$count;$s++)
		{
			
 $sq1 = mysql_query("insert into private_cmpy_various_change_name_company values('$_SESSION[form_code]','$sir_no_change_name_of_existing_company[$s]','$proposed_name_of_the_company[$s]','$state_the_significance[$s]','$roc_category')");          
		}
		
		
		
//code for director_appointment
$count = sizeof($sir_no_director_appointment);
		
		for($s=0;$s<$count;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_dir_appointment values('$_SESSION[form_code]','$sir_no_director_appointment[$s]','$name_of_director_appointment[$s]','$din_number_appointment[$s]','$roc_category')");          
		
		}
		
//code for director_cessation
$count = sizeof($sir_no_cessation);
		
		for($s=0;$s<$count;$s++)
		{
			
 $sq1 = mysql_query("insert into private_cmpy_various_dir_cessation values('$_SESSION[form_code]','$sir_no_cessation[$s]','$director_cessation[$s]','$din_number_cessation[$s]','$roc_category')");          
		
		}
		
//code for director_cessation
$count = sizeof($sir_no_form2_return_allotment);
		
		for($s=0;$s<$count;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_dir_form2_re_allot values('$_SESSION[form_code]','$sir_no_form2_return_allotment[$s]','$name_of_director_form2_return_allotment[$s]','$number_of_shares_allotted[$s]','$nominal_amount_per_share[$s]','$roc_category')");          
		}
		
 $res = $this->query($sq);
 
 if($res)
 {
   echo $_SESSION['form_code']." Record of form (Private Limited Company Various Forms To Be Used) saved successfully";
   
     $this->forms_token('private_cmpy_various_form_used','fcroc_no',$_SESSION['form_code'],$token_no,$roc_category);

 }
 
}
else
		echo "Required Fields Can't Be Left Blank";

}

////////////////////////////////////////////////////////////Code For Update ROC//////////////////////////////
public function update_private_cmpy_various_form_used($fcroc_no,$date,$token_no,$name_of_the_company,$change_address_form18_1,$change_address_form18_2,$change_address_form18_3,$change_address_form18_4,$city,$pin_code,$state,$rd_din1,$sir_no_din1,$name_of_directors_din1,$rd_din4,$sir_no_din4,$name_of_directors_din4,$rdb_income_tax_pan,$income_tax_pan_text,$rdb_permanent_residential_address,$permanent_residential_address_text/*,$rd_creation_of_charge_form8*/,$rdb_present_residential_address,$present_residential_address_text,$rd_change_name_of_existing_company,$sir_no_change_name_of_existing_company,$proposed_name_of_the_company,$state_the_significance,$reasons_for_the_change_the_name,$company_to_be_included_in_its_moa,$rd_form_1_b,$rd_recived_name_approval_letter,$form_23_srn_number,$rd_form_18,$new_address,$rdb_owned_by_company,$rdb_owned_by_director,$rdb_taken_on_lease_by_company,$rdb_owned_by_any_other_entity,$rdb_director_appointment,$sir_no_director_appointment,$name_of_director_appointment,$din_number_appointment,$rdb_director_cessation,$sir_no_cessation,$director_cessation,$din_number_cessation,$rd_form_23,$rdb_alterration_in_object_clause,$rdb_change_of_name,$rdb_increase_in_authorised_capital_or_no_of_members,$rdb_other,$other_form_23_text,$rd_form_2_return_allotment,$sir_no_form2_return_allotment,$name_of_director_form2_return_allotment,$number_of_shares_allotted,
$nominal_amount_per_share,$rd_authorized_capital_form5,$existing_authorized_capital,$rdb_increase_authorised_capital,$increase_authorised_capital,$rdb_reduce_authorised_capital,$reduce_authorised_capital,$rdb_form8,$rd_creation_of_charge,$rdb_modification_charge,$type_of_charge_on,$particulars_of_the_charge_holder,$amount_secured_by_the_charge,$rate_of_interest,$terms_of_payment,$rdb_form_17_for_satisfaction,$charge_creation_identification_no,$date_of_satisfaction_charge_in_full,
$final_amount_secured,$rdb_appointment_of_auditors_form_23_b,$rdb_appointment_letter_recived,$auditor_name,$rdb_company_closer,$rdb_two_year_balance_sheet_recived,
$rdb_recived_annexure_a_b_c,$estimated_charges,$roc_category)
{
  $date1 = $this-> dateconvert($date);
  $date_satisfaction = $this-> dateconvert($date_of_satisfaction_charge_in_full);
 
 $sq = "update private_cmpy_various_form_used set date='$date1',token_no='$token_no',name_of_the_company='$name_of_the_company',change_address_form18_1='$change_address_form18_1',change_address_form18_2='$change_address_form18_2',change_address_form18_3='$change_address_form18_3',change_address_form18_4='$change_address_form18_4',city='$city',pin_code='$pin_code',state='$state',rd_din1='$rd_din1',rd_din4='$rd_din4',rd_change_name_of_existing_company='$rd_change_name_of_existing_company',reasons_for_the_change_the_name='$reasons_for_the_change_the_name',company_to_be_included_in_its_moa='$company_to_be_included_in_its_moa',rd_form_1_b='$rd_form_1_b',rd_recived_name_approval_letter='$rd_recived_name_approval_letter',form_23_srn_number='$form_23_srn_number',rd_form_18='$rd_form_18',new_address='$new_address',rdb_owned_by_company='$rdb_owned_by_company',rdb_owned_by_director='$rdb_owned_by_director',rdb_taken_on_lease_by_company='$rdb_taken_on_lease_by_company',rdb_owned_by_any_other_entity='$rdb_owned_by_any_other_entity',rdb_director_appointment='$rdb_director_appointment',rdb_director_cessation='$rdb_director_cessation',
 rdb_alterration_in_object_clause='$rdb_alterration_in_object_clause',rd_form_23='$rd_form_23',rdb_change_of_name='$rdb_change_of_name',rdb_increase_in_authorised_capital_or_no_of_members='$rdb_increase_in_authorised_capital_or_no_of_members',rdb_other='$rdb_other',other_form_23_text='$other_form_23_text',rd_form_2_return_allotment='$rd_form_2_return_allotment',rd_authorized_capital_form5='$rd_authorized_capital_form5',existing_authorized_capital='$existing_authorized_capital',rdb_increase_authorised_capital='$rdb_increase_authorised_capital',increase_authorised_capital='$increase_authorised_capital',rdb_reduce_authorised_capital='$rdb_reduce_authorised_capital',reduce_authorised_capital='$reduce_authorised_capital',rdb_form8='$rdb_form8',rd_creation_of_charge='$rd_creation_of_charge',rdb_modification_charge='$rdb_modification_charge',type_of_charge_on='$type_of_charge_on',particulars_of_the_charge_holder='$particulars_of_the_charge_holder',amount_secured_by_the_charge='$amount_secured_by_the_charge',rate_of_interest='$rate_of_interest',terms_of_payment='$terms_of_payment',rdb_form_17_for_satisfaction='$rdb_form_17_for_satisfaction',charge_creation_identification_no='$charge_creation_identification_no',date_of_satisfaction_charge_in_full='$date_satisfaction',final_amount_secured='$final_amount_secured',rdb_appointment_of_auditors_form_23_b='$rdb_appointment_of_auditors_form_23_b',rdb_appointment_letter_recived='$rdb_appointment_letter_recived',auditor_name='$auditor_name',rdb_company_closer='$rdb_company_closer',rdb_two_year_balance_sheet_recived='$rdb_two_year_balance_sheet_recived',rdb_recived_annexure_a_b_c='$rdb_recived_annexure_a_b_c',estimated_charges='$estimated_charges' where fcroc_no='$fcroc_no' and roc_category='$roc_category'";
 
 
 
 
 //code for din1
$count = sizeof($sir_no_din1);
		//query for delect previous record
		$sq_delete_din1 = mysql_query("delete from private_cmpy_various_din1 where fcroc_no='$fcroc_no' and roc_category='$roc_category'");		
		$count_din1 = sizeof($sir_no_din1);
		for($s=0;$s<$count_din1;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_din1 values('$fcroc_no','$sir_no_din1[$s]','$name_of_directors_din1[$s]','$roc_category')");          
		}


//code for din4
		//query for delect previous record
		$sq_delete_din4 = mysql_query("delete from private_cmpy_various_din4 where fcroc_no='$fcroc_no' and roc_category='$roc_category'");
		$count_din4 = sizeof($sir_no_din4);
		//echo $count_din4; 
		for($s=0;$s<$count_din4;$s++)
		{
		if($sir_no_din4[$s]!='')
		{	
 $sq1 = mysql_query("insert into private_cmpy_various_din4 values('$fcroc_no','$sir_no_din4[$s]','$name_of_directors_din4[$s]','$rdb_income_tax_pan[$s]','$income_tax_pan_text[$s]','$rdb_permanent_residential_address[$s]','$permanent_residential_address_text[$s]','$rdb_present_residential_address[$s]','$present_residential_address_text[$s]','$roc_category')");          
		}
		}

//code for change_name_of_existing_company
$count = sizeof($sir_no_change_name_of_existing_company);
        //query for delect previous record
		$sq_delete_name_company = mysql_query("delete from private_cmpy_various_change_name_company where fcroc_no='$fcroc_no' and roc_category='$roc_category'");
		$count_name_company = sizeof($sir_no_change_name_of_existing_company);
		for($s=0;$s<$count_name_company;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_change_name_company values('$fcroc_no','$sir_no_change_name_of_existing_company[$s]','$proposed_name_of_the_company[$s]','$state_the_significance[$s]','$roc_category')");          
		}
		
		
		
//code for director_appointment
$count = sizeof($sir_no_director_appointment);
		//query for delect previous record
		$sq_delete_dir_appointment = mysql_query("delete from private_cmpy_various_dir_appointment where fcroc_no='$fcroc_no' and roc_category='$roc_category'");
		$count_dir_appointment = sizeof($sir_no_director_appointment);
		for($s=0;$s<$count_dir_appointment;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_dir_appointment values('$fcroc_no','$sir_no_director_appointment[$s]','$name_of_director_appointment[$s]','$din_number_appointment[$s]','$roc_category')");          
		}
		
//code for director_cessation
$count = sizeof($sir_no_cessation);
		//query for delect previous record
		$sq_delete_cessation = mysql_query("delete from private_cmpy_various_dir_cessation where fcroc_no='$fcroc_no' and roc_category='$roc_category'");
		$count_cessation = sizeof($sir_no_cessation);
		for($s=0;$s<$count_cessation;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_dir_cessation values('$fcroc_no','$sir_no_cessation[$s]','$director_cessation[$s]','$din_number_cessation[$s]','$roc_category')");          
		}
		
//code for director_form2
 
$count = sizeof($sir_no_form2_return_allotment);
	//query for delect previous record
$sq_delete_re_allot = mysql_query("delete from private_cmpy_various_dir_form2_re_allot where fcroc_no='$fcroc_no' and roc_category='$roc_category'");
	
		$count_re_allot = sizeof($sir_no_form2_return_allotment);
		for($s=0;$s<$count_re_allot;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_dir_form2_re_allot values('$fcroc_no','$sir_no_form2_return_allotment[$s]','$name_of_director_form2_return_allotment[$s]','$number_of_shares_allotted[$s]','$nominal_amount_per_share[$s]','$roc_category')");          
		}



 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record of form (Private Limited Company Various Forms To Be Used) Update successfully";
    $this->forms_token('private_cmpy_various_form_used','fcroc_no',$fcroc_no,$token_no,$roc_category);
 }

}

 ///////////////////////////////////////Generic Funtions for ROC///////////////////////////////
  // form forms to token 
public function forms_token($table_name,$primary_field,$form_code,$token_no,$roc_category)
{
    $sq_seach_token = mysql_query("select * from forms_token where token_no='$token_no'");
	//echo "Records ".mysql_num_rows($sq_seach_token);
	if((mysql_num_rows($sq_seach_token))>0)
	{
	//echo "REmove This message ";
	}
	else
	{
	  $sq = "insert into forms_token values('$table_name','$primary_field','$form_code','$token_no','$roc_category')";
	  $res=$this->query($sq);
	 // echo "Inserted successfully";
	
	}

	//if ($res )
		
} //end forms to token
  
  //////////////////////////generic remarks for roc/////////////////////////////////////////	
public function generic_remarks_for_roc($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key,$roc_category,$add_or_update)
{
   
	$intime = time();	
	if($remarks!='')
	{
    $date1=$this->dateconvert($date);
	
	
	if($add_or_update == 'Add')
{
$count = 0;
//echo $primary_field." ".$tablename;

$sql=mysql_query("SELECT $primary_field from $tablename");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
$code = $row["$primary_field"];
}

$var = $count;

formcodeqry: 

$var = $var + 1;                                     
$primary_key1 = 'FCROC'.$var;
$_SESSION['form_code'] = $primary_key1;


if($add_or_update == 'Add')
{
$sq_if_exists = mysql_query("select * from generic_remarks where tablename='$tablename' and id='$_SESSION[form_code]'");
if(mysql_num_rows($sq_if_exists) > 0)
{
  goto formcodeqry;
}
}
}
else
{
  $_SESSION['form_code'] = $primary_key;
}
	
	$sq1 = "insert into generic_remarks values ('$tablename','$primary_field','$_SESSION[form_code]','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','$roc_category')";
	
	$res=$this->query($sq1);
	 }  
	if ($res)
	echo "Remark Added Successfully";
	

	else
	{
	 echo "Please enter remark";
	}
	mysql_close($this->db);
}

///////////////////////////////End Generic Remrk///////////////////////////////////////////////////////////////
 
 ///////////////////////////Generic Complete form for ROC/////////////////////////////////////////////////////
 // form complete forms
public function complete_forms_for_roc($table_name,$primary_field,$form_code)
{
	if(strpos($table_name,'@') == true)
		{
	  	   	list($table_name,$categary) = preg_split('[@]', $table_name);
			$sq = "update $table_name set form_status='Complete' where $primary_field='$form_code' and roc_category='$categary'";
			$res=$this->query($sq);

			if ($res )			
			echo "Form Completed Successfully";
		}
	
}
 //end of complete forms///////////////////////////////////////////////////////////////////////////////////////

//////////////////////////////////////generic approve authorize functions for ROC//////////////////////////////
public function generic_hod_for_roc($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key,$roc_category)
{  
	 $date1=$this->dateconvert($date);
	$sq = "update $tablename set generic_status='Approved By HOD' where $primary_field='$primary_key' and roc_category='$roc_category'";
	$res=$this->query($sq);
	$intime = time();	
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Accepted','$roc_category')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Approved By HOD Successfully";
		
}
/////////////////////////End of Genric Approve Hod///////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////
public function generic_approve_for_roc($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key,$roc_category)
{  
    $date1=$this->dateconvert($date);
	$sq = "update $tablename set generic_status='Approved By Manager' where $primary_field='$primary_key' and roc_category='$roc_category'";
	$res=$this->query($sq);
	$intime = time();	
	$sq1 = "insert into generic_approvals values      ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Accepted','$roc_category')";
	
	$res1=$this->query($sq1);
	
	if ($res && $res1)
		echo "Approved By Manager Successfully";
		
}   
        
/////////////////////////////////////Generic Approve for GM///////////////////////////////////////////////////////////
public function generic_gm_for_roc($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key,$roc_category)
{   $date1=$this->dateconvert($date);
	$sq = "update $tablename set generic_status='Approved By GM' where $primary_field='$primary_key' and roc_category='$roc_category'";
	$res=$this->query($sq);
	$intime = time();
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Accepted','$roc_category')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Approved By GM Successfully";
	
}
//////////////////////////////////////////////////Generic Authorize for  ROC//////////////////////////////////
public function generic_authorize_for_roc($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key,$roc_category)
{    
    $date1=$this->dateconvert($date);
	$sq = "update $tablename set generic_status='Authorized By Admin' where $primary_field='$primary_key' and roc_category='$roc_category'";
	$res=$this->query($sq);
	$intime = time();
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Accepted','$roc_category')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Authorized Successfully";
	
}  
//////////////////////////////////Generic Reject for ROC ///////////////////////////////////////////////////////
public function generic_reject_for_roc($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key,$roc_category)
{ 
    $date1=$this->dateconvert($date);
	$chk_status = mysql_fetch_assoc(mysql_query("select generic_status from $tablename where $primary_field='$primary_key'"));
	if ($chk_status['generic_status']=='Approved By GM')
	{	$sq = "update $tablename set generic_status='Approved By Manager' where $primary_field='$primary_key' and roc_category='$roc_category'";	}
	else if ($chk_status['generic_status']=='Approved By Manager')
	{	$sq = "update $tablename set generic_status='Approved By HOD' where $primary_field='$primary_key' and roc_category='$roc_category'";	}	
	else if ($chk_status['generic_status']=='Approved By HOD')
	{	$sq = "update $tablename set generic_status='' where $primary_field='$primary_key' and roc_category='$roc_category'";	}	
	$res=$this->query($sq);
	$intime = time();
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Rejected','$roc_category')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Rejected Successfully";
	mysql_close($this->db);		
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////

  
  

}//model class ends

?>

