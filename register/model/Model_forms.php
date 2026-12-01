<?PHP
ini_set("error_reporting", E_ALL & ~E_DEPRECATED);
//mysql_connect('localhost', 'root', 'xampp123');
mysql_connect('localhost', 'root', '');


if(!isset($_SESSION))
 session_start();
mysql_select_db($_SESSION['dbname']);

        // include('fpdf.php');
CLASS Model {
 
     VAR $db;
	 public $result;
	 
	  FUNCTION Model() {
          //$this->db = mysql_connect('localhost', 'root', 'xampp123')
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


///////////////////Add Form Partnership Registration///////////////
	
public function add_partnership_reg($pr_no , $date , $token_no , $name_part_firm , $regi_part_firm  , 
$part1_name , $part1_address , $part1_age , $part1_occu , $part2_name , $part2_address , $part2_age , $part2_occu , 
$part3_name , $part3_address , $part3_age , $part3_occu , $part4_name , $part4_address , $part4_age , $part4_occu ,
$nature_business ,$amount_capital ,  $stamp_reg_rs , $address_firm , $remuneration_part , $intrest_capital , $profit_sharing , $rdb_bank_account_oper, 
$rdb_duration_of_partnership, $estimat_charges , $prepared_by , $work_done_by ,$bank_account_operation,$duration_of_partnership,$pan_number,$cust_code,$year)
{
  if($pr_no!='' && $date!='' && $token_no!='select' && $name_part_firm!='')
 {
 $date1=$this->dateconvert($date);

 $sq = "insert into partnership_reg values('$_SESSION[form_code]' , '$date1' , '$token_no' , '$name_part_firm' , '$regi_part_firm' , 
'$part1_name' , '$part1_address' , '$part1_age' , '$part1_occu' , '$part2_name' , '$part2_address' , '$part2_age' , '$part2_occu' , 
'$part3_name' , '$part3_address' , '$part3_age' , '$part3_occu' , '$part4_name' , '$part4_address' , '$part4_age' , '$part4_occu' ,
'$nature_business' ,'$amount_capital' ,  '$stamp_reg_rs' , '$address_firm' , '$remuneration_part' , '$intrest_capital' , '$profit_sharing' , '$rdb_bank_account_oper' , 
'$rdb_duration_of_partnership', '$estimat_charges' , '$prepared_by' , '$work_done_by','$bank_account_operation','$duration_of_partnership','$pan_number','$cust_code','$year','','')";

 $res = $this->query($sq);
 
 if($res)
   {
   echo $_SESSION['form_code']." "."Record Of Partnership Registration Save successfully";
   	 $this->forms_token('partnership_reg','pr_no',$_SESSION['form_code'],$token_no);

   }
 }
 else 
 {echo "Required Field Can't Be Left Blank";}
 
 
}


//code for update Partnership registration

public function update_partnership_reg($pr_no , $date , $token_no , $name_part_firm , $regi_part_firm  , 
$part1_name , $part1_address , $part1_age , $part1_occu , $part2_name , $part2_address , $part2_age , $part2_occu , 
$part3_name , $part3_address , $part3_age , $part3_occu , $part4_name , $part4_address , $part4_age , $part4_occu ,
$nature_business ,$amount_capital ,  $stamp_reg_rs , $address_firm , $remuneration_part , $intrest_capital , $profit_sharing , $rdb_bank_account_oper, 
$rdb_duration_of_partnership, $estimat_charges , $prepared_by , $work_done_by,$bank_account_operation,$duration_of_partnership )
{
    $date1=$this->dateconvert($date);

 $sq = "update partnership_reg set date='$date1', token_no='$token_no' ,name_part_firm='$name_part_firm', regi_part_firm='$regi_part_firm ', part1_name='$part1_name ', part1_address='$part1_address ', part1_age='$part1_age ', part1_occu='$part1_occu',part2_name='$part2_name', part2_address='$part2_address', part2_age='$part2_age', part2_occu='$part2_occu', part3_name='$part3_name', part3_address='$part3_address ', part3_age='$part3_age ', part3_occu='$part3_occu ',part4_name='$part4_name', part4_address='$part4_address', part4_age='$part4_age',part4_occu='$part4_occu',nature_business='$nature_business', amount_capital='$amount_capital', stamp_reg_rs='$stamp_reg_rs', address_firm='$address_firm', remuneration_part='$remuneration_part', intrest_capital='$intrest_capital', profit_sharing='$profit_sharing',rdb_bank_account_oper='$rdb_bank_account_oper', rdb_duration_of_partnership='$rdb_duration_of_partnership', estimat_charges='$estimat_charges', prepared_by='$prepared_by', work_done_by='$work_done_by',bank_account_operation='$bank_account_operation',duration_of_partnership='$duration_of_partnership' where pr_no='$pr_no'";

 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Partnership Registartion Updated Successfully";
   $this->forms_token('partnership_reg','pr_no',$pr_no,$token_no);

 }
 
 }
////////////////////////Code For Add Partnership Amendment/////////////////
public function add_amendment($pa_no,$date,$token_no,$name_partnership_firm,$req_name,$address_firm1,$address_firm2,$address_firm3,$address_firm4,$city,$state,$pincode,$req_partners,$req_profit_sharing_ration,$req_loss_sharing_ration,$req_captal,$req_intrest_caf,$req_other,$date_amendment,$details_amendment_partnership_deed,$stamp_paper_regi,$original_partnership_deed/*,$address_firm*/,$sharing_ratio_partner,$rdb_bank_account_oper,$rdb_duration_of_partnership,$estimated_charges,$prepared_by,$work_done_by,$cust_code,$year,$upload_file,$pan_number,$after_ammendment_req_name,$after_ammendment_req_partners,$name_of_partners,$req_profit_sharing_ration_after_ammendment,$req_loss_sharing_ration_after_ammendment,$req_captal_after_ammendment,$req_intrest_caf_after_ammendment,$chnages_in_object,$chnages_in_object_after_ammendment,$additional_place_of_business,$joint_account)
{
 if($pa_no!='' && $date!='' && $token_no!='select' && $name_partnership_firm!='')
  {
  $date1=$this->dateconvert($date);
  $date_amend=$this->dateconvert($date_amendment);
  
 $sq = "insert into partnership_amendment values('$pa_no','$date1','$token_no','$name_partnership_firm','$req_name','$address_firm1','$address_firm2','$address_firm3','$address_firm4','$city','$state','$pincode','$req_partners','$req_profit_sharing_ration','$req_loss_sharing_ration','$req_captal','$req_intrest_caf','$req_other','$date_amend','$details_amendment_partnership_deed','$stamp_paper_regi','$original_partnership_deed','$sharing_ratio_partner','$rdb_bank_account_oper','$rdb_duration_of_partnership','$estimated_charges','$prepared_by','$work_done_by','$cust_code','$year','$upload_file','$pan_number','','','$after_ammendment_req_name','$after_ammendment_req_partners','$name_of_partners','$req_profit_sharing_ration_after_ammendment','$req_loss_sharing_ration_after_ammendment','$req_captal_after_ammendment','$req_intrest_caf_after_ammendment','$chnages_in_object','$chnages_in_object_after_ammendment','$additional_place_of_business','$joint_account')";

 $res = $this->query($sq);
 
 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of Partnership Amendment Save Successfully";
    $this->forms_token('partnership_amendment','pa_no',$_SESSION['form_code'],$token_no);
 }
}
  else {echo "Required Field Can't Be Left Blank";}
 
 
}
////////////////////////////////////////Code for update partnership amendment/////////////////////////////////////////
public function update_amendment($pa_no,$date,$token_no,$name_partnership_firm,$req_name,$address_firm1,$address_firm2,$address_firm3,$address_firm4,$city,$state,$pincode,$req_partners,$req_profit_sharing_ration,$req_loss_sharing_ration,$req_captal,$req_intrest_caf,$req_other,$date_amendment,$details_amendment_partnership_deed,$stamp_paper_regi,$original_partnership_deed,$sharing_ratio_partner,$rdb_bank_account_oper,$rdb_duration_of_partnership,$estimated_charges,$prepared_by,$work_done_by,$after_ammendment_req_name,$after_ammendment_req_partners,$name_of_partners,$req_profit_sharing_ration_after_ammendment,$req_loss_sharing_ration_after_ammendment,$req_captal_after_ammendment,$req_intrest_caf_after_ammendment,$chnages_in_object,$chnages_in_object_after_ammendment,$additional_place_of_business,$joint_account)
{
  $date1=$this->dateconvert($date);
  $date_amend=$this->dateconvert($date_amendment);
 $sq = "update partnership_amendment set date='$date1',token_no='$token_no',name_partnership_firm='$name_partnership_firm',req_name='$req_name',address_of_business_place1='$address_firm1',address_of_business_place2='$address_firm2',address_of_business_place3='$address_firm3',address_of_business_place4='$address_firm4',city='$city',state='$state',pin_code='$pincode',req_partners='$req_partners',req_profit_sharing_ration='$req_profit_sharing_ration',req_loss_sharing_ration='$req_loss_sharing_ration',req_captal='$req_captal',req_intrest_caf='$req_intrest_caf',req_other='$req_other',date_amendment='$date_amend',details_amendment_partnership_deed='$details_amendment_partnership_deed',stamp_paper_regi='$stamp_paper_regi',original_partnership_deed='$original_partnership_deed',sharing_ratio_partner='$sharing_ratio_partner',rdb_bank_account_oper='$rdb_bank_account_oper',rdb_duration_of_partnership='$rdb_duration_of_partnership',estimated_charges='$estimated_charges',prepared_by='$prepared_by',work_done_by='$work_done_by',after_ammendment_req_name='$after_ammendment_req_name',after_ammendment_req_partners='$after_ammendment_req_partners',name_of_partners='$name_of_partners',req_profit_sharing_ration_after_ammendment='$req_profit_sharing_ration_after_ammendment',req_loss_sharing_ration_after_ammendment='$req_loss_sharing_ration_after_ammendment',req_captal_after_ammendment='$req_captal_after_ammendment',req_intrest_caf_after_ammendment='$req_intrest_caf_after_ammendment',chnages_in_object='$chnages_in_object',chnages_in_object_after_ammendment='$chnages_in_object_after_ammendment',additional_place_of_business='$additional_place_of_business',joint_account='$joint_account' where pa_no='$pa_no'";

 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Partnership Amendment Updated Successfully";
   $this->forms_token('partnership_amendment','pa_no',$pa_no,$token_no);
 }
 
}
/////////////////////////////////////////////////////add form partnership Dissolution/////////////////
public function add_dissolution($pd_no,$date,$token_no,$name_partnership_firm,$date_diss,$reasion_diss,$detail_of_diss,$rdb_firm_regi,$obtain_ori_partnership_deed,$address_firm1,$address_firm2,$address_firm3,$address_firm4,$city,$state,$pincode,$pro_sharing_ratio,$signed_all_partners,$estimated_charges,$prepared_by,$work_done_by,$cust_code,$year,$upload_file,$pan_number,$sr_no1,$name_of_assets1,$book_value1,$market_value1,$mode_of_distribution1,$sr_no2,$name_of_liabilities,$book_value2,$market_value2,$mode_of_distribution2)
{
 if($pd_no!='' && $date!='' && $token_no!='select' && $name_partnership_firm!='' && $date_diss!='' && $reasion_diss!='')
  {
  $date1=$this->dateconvert($date);
  $date_dissolution=$this->dateconvert($date_diss);
 $sq = "insert into partnership_dissolution values('$_SESSION[form_code]','$date1','$token_no','$name_partnership_firm','$date_dissolution','$reasion_diss','$detail_of_diss','$rdb_firm_regi','$obtain_ori_partnership_deed','$address_firm1','$address_firm2','$address_firm3','$address_firm4','$city','$state','$pincode','$pro_sharing_ratio','$signed_all_partners','$estimated_charges','$prepared_by','$work_done_by','$cust_code','$year','$upload_file','$pan_number','','')";
 
        $count = sizeof($sr_no1);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no1[$s]=='' )
			{
				 echo "Required fields can not be left blank *";
				 exit(0); 
			}
		}
		$count = sizeof($sr_no1);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no1[$s]!='')
			{
				
 $sq1 = mysql_query("insert into partnership_dissolution_assets values('$_SESSION[form_code]','$sr_no1[$s]','$name_of_assets1[$s]','$book_value1[$s]','$market_value1[$s]','$mode_of_distribution1[$s]')");          
			
			}
		}
 
 //////////////////////////////////////////////////////////////
        $count2 = sizeof($sr_no2);
		for($i=0;$i<$count2;$i++)
		{
			if($sr_no2[$i]=='')
			{
				 echo "Required fields can not be left blank **";
				 exit(0); 
			}
		}
		
		$count2 = sizeof($sr_no2);
		for($i=0;$i<$count2;$i++)
		{
			if($sr_no2[$i]!='')
			{
								
  $sq2 = mysql_query("insert into partnership_dissolution_liabilities values('$_SESSION[form_code]', '$sr_no2[$i]', '$name_of_liabilities[$i]','$book_value2[$i]','$market_value2[$i]', '$mode_of_distribution2[$i]')"); 
  
  
			}
		}

 $res = $this->query($sq);
 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of Partnership Dissolution Save Successfully";
   $this->forms_token('partnership_dissolution','pd_no',$_SESSION['form_code'],$token_no);
 }
 }
 else {echo "Required Field Can't Be Left Blank";}
 
}
///////////////////////////////////Code Update partnership Dissolution/////////////////////
public function update_dissolution($pd_no,$date,$token_no,$name_partnership_firm,$date_diss,$reasion_diss,$detail_of_diss,$rdb_firm_regi,$obtain_ori_partnership_deed,$address_firm1,$address_firm2,$address_firm3,$address_firm4,$city,$state,$pincode,$pro_sharing_ratio,$signed_all_partners,$estimated_charges,$prepared_by,$work_done_by,$sr_no1,$name_of_assets1,$book_value1,$market_value1,$mode_of_distribution1,$sr_no2,$name_of_liabilities,$book_value2,$market_value2,$mode_of_distribution2)
{
  $date1=$this->dateconvert($date);
  $date_dissolution=$this->dateconvert($date_diss);
 $sq = "update partnership_dissolution set date='$date1',token_no='$token_no',name_partnership_firm='$name_partnership_firm',date_diss='$date_dissolution',reasion_diss='$reasion_diss',detail_of_diss='$detail_of_diss',rdb_firm_regi='$rdb_firm_regi',obtain_ori_partnership_deed='$obtain_ori_partnership_deed',address_firm1='$address_firm1',address_firm2='$address_firm2',address_firm3='$address_firm3',address_firm4='$address_firm4',city='$city',state='$state',pincode='$pincode',pro_sharing_ratio='$pro_sharing_ratio',signed_all_partners='$signed_all_partners', estimated_charges='$estimated_charges',prepared_by='$prepared_by',work_done_by='$work_done_by' where pd_no='$pd_no'";

        $count = sizeof($sr_no1);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no1[$s]=='')
			{
				 echo "Required fields can not be left blank *";
				 exit(0); 
			}
		}
		$count = sizeof($sr_no1);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no1[$s]!='')
			{
				
 $sq1 = mysql_query("update partnership_dissolution_assets set  name_of_assets='$name_of_assets1[$s]',book_value='$book_value1[$s]',market_value='$market_value1[$s]',mode_of_distribution='$mode_of_distribution1[$s]' where pd_no='$pd_no' and sr_no='$sr_no1[$s]'");          
			
		   $count2 = sizeof($sr_no2);
		for($i=0;$i<$count2;$i++)
		{
			if($sr_no2[$i]=='')
			{
				 echo "Required fields can not be left blank **";
				 exit(0); 
			}
		}
		
		$count2 = sizeof($sr_no2);
		for($i=0;$i<$count2;$i++)
		{
			if($sr_no2[$i]!='')
			{
								
  $sq2 = mysql_query("update partnership_dissolution_liabilities set name_of_liabilities='$name_of_liabilities[$i]',book_value='$book_value2[$i]',market_value='$market_value2[$i]', mode_of_distribution='$mode_of_distribution2[$i]'where pd_no='$pd_no' and sr_no='$sr_no2[$i]'");      
  
  
			}
		}	
			
			$res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Partnership Dissolution Updated Successfully";
   $this->forms_token('partnership_dissolution_assets','sr_no',$sr_no1[$s],$token_no);
 }
			}
		}

}
/////////////////////////////////////////////////////////////////Code For Add Gift Deed///////////////////////////////////////////////////////
public function add_gift_deed($gd_no, $token_no, $date, $name_of_the_person_giving_gift, $age_of_person, $residential_address,$residential_address2,$residential_address3,$residential_address4,$city,$state,$pincode, $reason_for_gift, $ownership_and_possession, $stamp_paper, $witness, $witness1, $gift_registered, $estimated_charges,$bill_no,$bill_date, $amount,$prepared_by, $work_done_by, $approved_by, $client_code, $year, $pan_number,$ownership_and_possession_gift,$sr_no,$gift_to_be_given,$details,$movable_inmovable,$category,$approx_value,$valued_by,$beneficiery_to_whom_gift_is_given,$relation_with_beneficiery)
	{
	//echo "in insert";
	if($gd_no!='' && $token_no!='select' && $name_of_the_person_giving_gift!=''  ) 
	{
    $date1=$this->dateconvert($date);
	$date_bill=$this->dateconvert($bill_date);
	 $sq = "insert into gift_deed values('$_SESSION[form_code]', '$date1', '$token_no', '$name_of_the_person_giving_gift', '$age_of_person', '$residential_address','$residential_address2','$residential_address3','$residential_address4','$city','$state','$pincode', '$reason_for_gift','$ownership_and_possession', '$stamp_paper', '$witness', '$witness1', '$gift_registered', '$estimated_charges','$bill_no','$date_bill', '$amount','$prepared_by', '$work_done_by', '$approved_by','$client_code', '$year', '$pan_number','','','$ownership_and_possession_gift')";
	 $date =date('Y/m/d');
	
	
	    $count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]=='' )
			{
				 echo "Required fields can not be left blank *";
				 exit(0); 
			}
		}
		$count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]!='')
			{
			
		
	
 $sq1 = mysql_query("insert into gift_deed_details values('$_SESSION[form_code]','$sr_no[$s]','$gift_to_be_given[$s]','$details[$s]','$movable_inmovable[$s]','$category[$s]','$approx_value[$s]','$valued_by[$s]','$beneficiery_to_whom_gift_is_given[$s]','$relation_with_beneficiery[$s]')");          
				
			}
		}
	
     
	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo $_SESSION['form_code']." "."Gift Deed Record added successfully!!!";
	$this->forms_token('gift_deed','gd_no',$_SESSION['form_code'],$token_no);

	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	  mysql_close($this->db);
	}	
	
///////////////////////////////////////////////////////////Code For Update Gift Deed///////////////////////////////////////
public function update_gift_deed($gd_no, $token_no, $date, $name_of_the_person_giving_gift, $age_of_person,$residential_address,$residential_address2,$residential_address3,$residential_address4,$city,$state,$pincode, $reason_for_gift, $ownership_and_possession, $stamp_paper, $witness, $witness1, $gift_registered, $estimated_charges,$bill_no,$bill_date, $amount,$prepared_by, $work_done_by, $approved_by,$ownership_and_possession_gift,$sr_no,$gift_to_be_given,$details,$movable_inmovable,$category,$approx_value,$valued_by,$beneficiery_to_whom_gift_is_given,$relation_with_beneficier)
	{
	//echo "in insert";
	if($gd_no!='' && $token_no!='Select' && $name_of_the_person_giving_gift!='') 
	{
    $date1=$this->dateconvert($date);
	$date_bill=$this->dateconvert($bill_date);
	  $sq = "update gift_deed set date='$date1', token_no ='$token_no',name_of_the_person_giving_gift ='$name_of_the_person_giving_gift', age_of_person_giving_gift ='$age_of_person', residential_address='$residential_address',residential_address2='$residential_address2',residential_address3='$residential_address3',residential_address4='$residential_address4',city='$city',state='$state',pin_code='$pincode', reason_for_gift='$reason_for_gift', ownership_and_possession_of_the_property='$ownership_and_possession', stamp_paper ='$stamp_paper', witness1='$witness', witness2='$witness1', gift_deed_registered='$gift_registered', estimated_charges='$estimated_charges',bill_no='$bill_no',bill_date ='$date_bill', amount='$amount',prepared_by ='$prepared_by', work_done_by='$work_done_by', approved_by ='$approved_by',ownership_and_possession_gift='$ownership_and_possession_gift' where gd_no='$gd_no'";
	 $date =date('Y/m/d');
	
    
	    $count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]=='' )
			{
				 echo "Required fields can not be left blank";
				 exit(0); 
			}
		}
		$count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]!='')
			{

		
 $sq1 = mysql_query("update gift_deed_details set gift_to_be_given='$gift_to_be_given[$s]',details='$details[$s]',movable_inmovable='$movable_inmovable[$s]',category='$category[$s]',approx_value='$approx_value[$s]',valued_by='$valued_by[$s]',beneficiery_to_whom_gift_is_given='$beneficiery_to_whom_gift_is_given[$s]',relation_with_beneficiery='$relation_with_beneficier[$s]' where gd_no='$gd_no' and sr_no='$sr_no[$s]'");          
				
			}
		}
	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Gift Deed Record updated successfully!!!";
	  	$this->forms_token('gift_deed','gd_no',$gd_no,$token_no);

	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	  mysql_close($this->db);
	}	
/////////////////////////////////////////////////////////////////Code For Add Will Form////////////
public function add_will($will_no, $token_no, $date, $name_of_person,$person_age,$residential_address,$residential_address2,$residential_address3,$residential_address4,$city,$state,$pincode,  $reason_for_making_will, $details_of_loan, $nomination_made, $nomination_name, $medical_certificate, $estimated_charges , $details_of_cash_in_hand, $previous_will, $why_changes_required, $executor_of_will, $custody_of_will, $bill_no,$bill_date, $amount,$prepared_by, $work_done_by, $approved_by,$client_code, $year, $pan_number,$sr_no,$name_of_bank,$bank_account_no,$amount,$nominee,$sir_no1,$name_of_assets1,$closing_book_value1,$market_value1,$name_of_nominee1,$benficiery_transferred1,$relation_with_benficiery1,$sir_no2,$name_of_liability2,$closing_book_value2,$market_value2,$name_of_nominee2,$benficiery_transferred2,$relation_with_benficiery2)
	{
	
	if($will_no!='' && $token_no!='select' && $name_of_person!=''  ) 
	{
	
  $date1=$this->dateconvert($date);
  $date2=$this->dateconvert($bill_date);
  
	 $sq = "insert into will values('$_SESSION[form_code]','$date1','$token_no', '$name_of_person', '$person_age',  '$residential_address','$residential_address2','$residential_address3','$residential_address4','$city','$state','$pincode',  '$reason_for_making_will', '$details_of_loan', '$nomination_made', '$nomination_name', '$medical_certificate', '$estimated_charges' , '$details_of_cash_in_hand', '$previous_will', '$why_changes_required', '$executor_of_will', '$custody_of_will', '$bill_no','$date2', '$amount','$prepared_by', '$work_done_by', '$approved_by','$client_code', '$year', '$pan_number','','')";
	 $date =date('Y/m/d');
	
	
	   $count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]=='' )
			{
				 echo "Required fields can not be left blank *";
				 exit(0); 
			}
		}
		$count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]!='')
			{
				
				
		
		
 $sq1 = mysql_query("insert into will_bank_details values('$_SESSION[form_code]','$sr_no[$s]','$name_of_bank[$s]','$bank_account_no[$s]','$amount[$s]','$nominee[$s]')");          
				
			}
		}


    $count1 = sizeof($sir_no1);
		for($i=0;$i<$count1;$i++)
		{
			if($sir_no1[$i]=='')
			{
				 echo "Required fields can not be left blank **";
				 exit(0); 
			}
		}
		////////////////////////////////////////////////////
		$count1 = sizeof($sir_no1);
		for($i=0;$i<$count1;$i++)
		{
			if($sir_no1[$i]!='')
			{
								
		

  $sq2 = mysql_query("insert into will_assets values('$_SESSION[form_code]', '$sir_no1[$i]', '$name_of_assets1[$i]', '$closing_book_value1[$i]', '$market_value1[$i]', '$name_of_nominee1[$i]', '$benficiery_transferred1[$i]', '$relation_with_benficiery1[$i]')"); 
  
  

			}
		}
	 ///////////////////////////////////////////////////
	 $count2 = sizeof($sir_no2);
		for($i=0;$i<$count2;$i++)
		{
			if($sir_no2[$i]=='')
			{
				 echo "Required fields can not be left blank **";
				 exit(0); 
			}
		}
		
		$count2 = sizeof($sir_no2);
		for($i=0;$i<$count2;$i++)
		{
			if($sir_no2[$i]!='' || $name_of_liability2[$i]!='' )
			{
								
		

  $sq2 = mysql_query("insert into will_liability values('$_SESSION[form_code]', '$sir_no2[$i]', '$name_of_liability2[$i]', '$closing_book_value2[$i]', '$market_value2[$i]', '$name_of_nominee2[$i]', '$benficiery_transferred2[$i]', '$relation_with_benficiery2[$i]')"); 
  
  

			}
		}
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo $_SESSION['form_code']." "."Will Record added successfully!!!";
      $this->forms_token('will','will_no',$_SESSION['form_code'],$token_no);

	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	}		
	
///////////////////////////////////////////////////////////////Code for Update Will Form//////////////////////////////			
public function update_will($will_no, $token_no, $date, $name_of_person, $person_age,$residential_address, $reason_for_making_will, $details_of_loan, $nomination_made, $nomination_name, $medical_certificate, $estimated_charges ,$details_of_cash_in_hand, $previous_will, $why_changes_required, $executor_of_will, $custody_of_will, $bill_no,$bill_date, $amount,$prepared_by, $work_done_by, $approved_by,$sr_no,$name_of_bank,$bank_account_no,$amount,$nominee,$sir_no1,$name_of_assets1,$closing_book_value1,$market_value1,$name_of_nominee1,$benficiery_transferred1,$relation_with_benficiery1,$sir_no2,$name_of_liability2,$closing_book_value2,$market_value2,$name_of_nominee2,$benficiery_transferred2,$relation_with_benficiery2)
	{
	//echo "in insert";
	if($will_no!='' && $token_no!='Select' && $name_of_person!=''  ) 
	{
   $date1=$this->dateconvert($date);
   $date2=$this->dateconvert($bill_date);
	 $sq = "update will set date='$date1',token_no='$token_no',name_of_the_person_making_will='$name_of_person', age_of_will_making_person='$person_age', residential_address='$residential_address', reason_for_making_will='$reason_for_making_will', details_of_loan='$details_of_loan', nomination_made_on_assets_and_investments='$nomination_made', if_yes_nomination='$nomination_name', medical_certificate_from_doctor='$medical_certificate', estimated_charges='$estimated_charges' , details_cash_in_hand='$details_of_cash_in_hand', previous_will_is_made='$previous_will', why_changes_required='$why_changes_required', executor_of_will='$executor_of_will',custody_of_will='$custody_of_will',bill_no='$bill_no',bill_date='$date2', amount='$amount',prepared_by='$prepared_by', work_done_by='$work_done_by', approved_by='$approved_by' where will_no='$will_no'";
	 $date =date('Y/m/d');
	
	
	 $count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]=='' )
			{
				 echo "Required fields can not be left blank *";
				 exit(0); 
			}
		}
		$count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]!='')
			{
				
				
		
		
 $sq1 = mysql_query("update will_bank_details set name_of_bank='$name_of_bank[$s]',bank_account_no='$bank_account_no[$s]',amount='$amount[$s]',nominee='$nominee[$s]' where will_no='$will_no' and sr_no='$sr_no[$s]'");          
				
			}
		}


    $count1 = sizeof($sir_no1);
		for($i=0;$i<$count1;$i++)
		{
			if($sir_no1[$i]=='')
			{
				 echo "Required fields can not be left blank **";
				 exit(0); 
			}
		}
		////////////////////////////////////////////////////
		$count1 = sizeof($sir_no1);
		for($i=0;$i<$count1;$i++)
		{
			if($sir_no1[$i]!='')
			{
								
		

  $sq2 = mysql_query("update will_assets set name_of_assets	='$name_of_assets1[$i]', closing_book_value='$closing_book_value1[$i]', market_value='$market_value1[$i]',name_of_nominee='$name_of_nominee1[$i]', benficiery_transferred='$benficiery_transferred1[$i]', relation_with_benficiery='$relation_with_benficiery1[$i]' where will_no='$will_no' and sir_no='$sir_no1[$i]'"); 
  
  

			}
		}
	 ///////////////////////////////////////////////////
	 $count2 = sizeof($sir_no2);
		for($l=0;$l<$count2;$l++)
		{
			if($sir_no2[$l]=='')
			{
				 echo "Required fields can not be left blank **";
				 exit(0); 
			}
		}
		
		$count2 = sizeof($sir_no2);
		for($l=0;$l<$count2;$l++)
		{
			if($sir_no2[$l]!='' && $name_of_liability2[$l]!='' )
			{
								
		  

  $sq3 = mysql_query("update will_liability set  name_of_liability='$name_of_liability2[$l]', closing_book_value='$closing_book_value2[$l]',market_value='$market_value2[$l]', name_of_nominee='$name_of_nominee2[$l]', benficiery_transferred='$benficiery_transferred2[$l]', relation_with_benficiery='$relation_with_benficiery2[$l]' where will_no='$will_no' and sr_no='$sir_no2[$l]'"); 
  
  
			}
		}

     
	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Will Record updated successfully!!!";
	        $this->forms_token('will','will_no',$will_no,$token_no);

	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	}	
////////////////////////////////////////////////////////////////////Code for Add Digital Signature////////////////////
public function add_digital_signature($ds_no,$date,$token_no,$name,$name_father,$date_birth,$address_1,$address_2,$address_3,$address_4,$city,$pin_code,$state,$election_card,$latest_electricity_bill,$passport,$bank_account_passport,$main_page_transaction_page,$other,$txt_other,$radio_proof_id,$radio_photographs_signatory,$estimated_charges,$prepared_by,$work_done_by,$cust_code,$year,$pan_number)
{
 if($ds_no!='' && $date!='' && $token_no!='select' && $name!='' && $name_father!='' && $date_birth!='' && $address_1!='')
 {
 $date1=$this->dateconvert($date);
 $date2=$this->dateconvert($date_birth);
 $sq = "insert into digital_signature values('$_SESSION[form_code]','$date1','$token_no','$name','$name_father','$date2','$address_1','$address_2','$address_3','$address_4','$city','$pin_code','$state','$election_card','$latest_electricity_bill','$passport','$bank_account_passport','$main_page_transaction_page','$other','$txt_other','$radio_proof_id','$radio_photographs_signatory','$estimated_charges','$prepared_by','$work_done_by','$cust_code','$year','','','$pan_number')";

 $res = $this->query($sq);
 
    if($res)
   {
   echo $_SESSION['form_code']." "."Record Of Digital Signature Save Successfully";
   }
 }
 else
 {
 echo "Required Field Can't Be Left Blank";
 }
 
}

//////////////////////////////////////////Update Digital Signature Form///////////////////////////////
public function update_digital_signature($ds_no,$date,$token_no,$name,$name_father,$date_birth,$address_1,$address_2,$address_3,$address_4,$city,$pin_code,$state,$election_card,$latest_electricity_bill,$passport,$bank_account_passport,$main_page_transaction_page,$other,$txt_other,$radio_proof_id,$radio_photographs_signatory,$estimated_charges,$prepared_by,$work_done_by)
{
if($ds_no!='' && $date!='' && $token_no!='select' && $name!='' && $name_father!='' && $date_birth!='' && $address_1!='')
 { 
  $date1=$this->dateconvert($date);
  $date2=$this->dateconvert($date_birth);
  
 $sq = 
 "update digital_signature set date='$date1',token_no='$token_no',name='$name',name_father='$name_father',date_birth='$date2',address_1='$address_1',address_2='$address_2',address_3='$address_3',address_4='$address_4',city='$city',pin_code='$pin_code',state='$state',election_card='$election_card',latest_electricity_bill='$latest_electricity_bill',passport='$passport',bank_account_passport='$bank_account_passport',main_page_transaction_page='$main_page_transaction_page',other='$other',txt_other='$txt_other',radio_proof_id='$radio_proof_id',radio_photographs_signatory='$radio_photographs_signatory',estimated_charges='$estimated_charges',prepared_by='$prepared_by',work_done_by='$work_done_by' where ds_no='$ds_no'";

 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Digital Signature Update Successfully";
   $this->forms_token('digital_signature','ds_no',$ds_no,$token_no);
 }
}
 else
 {
 echo "Required Field Can't Be Left Blank";
 }
 
}
/////////////////////////////////////////////////////////Code For Add Shop act Regstration///////////////////////////////
public function add_shop_act_registration($sar_no ,$date,$token_no,$name_of_firm,$radio_constitution ,$name_of_authorised_signatory , $address1,$address2,$address3,$address4,$city,$state,$pin_code,$nature_of_business,$pan_of_company,$penalty,
$electricity_bill_owned ,$muncipal_tax_reciept_owned,$index_2,$other_owned_proof,$electricity_bill_rented ,$muncipal_tax_reciept_rented ,$certificate_rented,$rent_agreement,$noc,$other_rented_proof, $number_of_employees,$date_of_commencement_of_business,$estimated_charges,$pan_of_owner_of_premisis,$business_branch,$partnership_deed,$private_limited,$bill_no,$bill_date,$amount_recieved,$certificate_recieved_on,$shop_act_registration_no,$other, $prepared_by,$work_done_by,$approved_by,$partnership_deed_doc,$all_partners_address_proff,$moa_and_aoa,$certificate_of_incorporation,$pan_copies,$cust_code,$finacial_year,$pan_number)
 {
  if($sar_no!='' && $date!='' && $token_no!='select' && $name_of_firm!='' && $radio_constitution!='' && $name_of_authorised_signatory!='')
  {
    $date1=$this->dateconvert($date);
	$date2=$this->dateconvert($date_of_commencement_of_business);
	$date3=$this->dateconvert($bill_date);	
	$date4=$this->dateconvert($certificate_recieved_on);

  $sq = "insert into shop_act_registration values('$_SESSION[form_code]','$date1','$token_no','$name_of_firm','$penalty','$radio_constitution','$name_of_authorised_signatory','$address1','$address2','$address3','$address4' ,'$city','$state','$pin_code','$nature_of_business','$electricity_bill_owned','$muncipal_tax_reciept_owned','$index_2','$other_owned_proof','$electricity_bill_rented','$muncipal_tax_reciept_rented','$certificate_rented','$rent_agreement','$noc','$other_rented_proof','$number_of_employees','$date2','$estimated_charges','$pan_of_company',' $pan_of_owner_of_premisis','$business_branch','$partnership_deed','$private_limited','$bill_no','$date3','$amount_recieved','$date4','$shop_act_registration_no','$other','$prepared_by','$work_done_by','$approved_by','$partnership_deed_doc','$all_partners_address_proff','$moa_and_aoa','$certificate_of_incorporation','$pan_copies','$cust_code','$finacial_year','','','$pan_number')";
  
 $res = $this->query($sq);
 
 if($res)
  {
   echo $_SESSION['form_code']." "."Record Of Shop Act Registration Save successfully";
   $this->forms_token('shop_act_registration','sar_no',$_SESSION['form_code'],$token_no);
  }
 }
 else {echo"Required Field Can't Be Left Blank";}
 	
}
////////////////////////////////////////////Code For Update Shop act Registration//////////////////////////////////
public function update_shop_act_registration($sar_no,$date,$token_no,$name_of_firm,$radio_constitution ,$name_of_authorised_signatory , $address1,$address2,$address3,$address4,$city,$state,$pin_code,$nature_of_business,$pan_of_company,$penalty ,$electricity_bill_owned ,$muncipal_tax_reciept_owned ,$index_2,$other_owned_proof,$electricity_bill_rented,$muncipal_tax_reciept_rented , $certificate_rented , $rent_agreement,$noc,$other_rented_proof, $number_of_employees , $date_of_commencement_of_business,$estimated_charges, $pan_of_owner_of_premisis ,$business_branch ,$partnership_deed ,$private_limited,$bill_no,$bill_date,$amount_recieved ,$certificate_recieved_on,$shop_act_registration_no, $other, $prepared_by,$work_done_by,$approved_by,$pan_no,$partnership_deed_doc,$all_partners_address_proff,$moa_and_aoa,$certificate_of_incorporation,$pan_copies)
 { 
    $date1=$this->dateconvert($date);
	$date2=$this->dateconvert($date_of_commencement_of_business);
	$date3=$this->dateconvert($bill_date);	
	$date4=$this->dateconvert($certificate_recieved_on);
	
  
  $sq = "update shop_act_registration set date='$date1',token_no='$token_no',name_of_firm='$name_of_firm',penalty='$penalty',radio_constitution='$radio_constitution',
  name_of_authorised_signatory='$name_of_authorised_signatory',address1='$address1',address2='$address2',address3='$address3',address4='$address4',city='$city',state='$state',pin_code='$pin_code',electricity_bill_owned='$electricity_bill_owned',other_owned_proof='$other_owned_proof',
  muncipal_tax_reciept_owned='$muncipal_tax_reciept_owned',index_2='$index_2',electricity_bill_rented='$electricity_bill_rented',muncipal_tax_reciept_rented='$muncipal_tax_reciept_rented',rent_agreement='$rent_agreement',noc='$noc',
  certificate_rented='$certificate_rented',other_rented_proof='$other_rented_proof',number_of_employees='$number_of_employees',date_of_commencement_of_business='$date2',
estimated_charges='$estimated_charges',pan_of_company='$pan_of_company',
pan_of_owner_of_premisis='$pan_of_owner_of_premisis',business_branch='$business_branch',partnership_deed='$partnership_deed',private_limited='$private_limited',bill_no='$bill_no',bill_date='$date3',
amount_recieved='$amount_recieved',certificate_recieved_on='$date4',shop_act_registration_no='$shop_act_registration_no',other='$other',prepared_by='$prepared_by',work_done_by='$work_done_by',approved_by='$approved_by',pan_number='$pan_no',partnership_deed_doc='$partnership_deed_doc',all_partners_address_proff='$all_partners_address_proff',moa_and_aoa='$moa_and_aoa',certificate_of_incorporation='$certificate_of_incorporation',pan_copies='$pan_copies' where sar_no = '$sar_no'";
 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Shop Act Registration Updated Successfully";
   $this->forms_token('shop_act_registration','sar_no',$sar_no,$token_no);
 }
 	
}
/////////////////////////////////////////////////Code For Add Shop act Renewal////////////////////////////////////////
public function add_shop_act_renewal($pr_no,$date,$token_no,$name_of_firm,$late_fee,$rdb_constitution,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$original_shop_act_license,$period_of_renewa1,$period_of_renewa2,$shop_act_registration_no,$estimated_charges,$pan_of_company,$pan_of_owner_of_premisis,$number_of_employees,$change_in_number_of_employees,$rd_change_in_number_of_employees,$change_of_address,$rd_change_of_address,$business_branch,$rd_business_branch,$amount_recieved,$amount_recieved_date,$certificate_recieved_on,$other,$prepared_by,$work_done_by,$pan_no,$finacial_year,$cust_code,$whether_renewal_or_change,$change_in_ownership,$change_in_business,$change_in_ownership_info,$change_in_business_info,$new_address_of_electricity_bill,$new_address_index_2,$new_address_rent_agreement,$new_address_noc,$new_pan_of_copy,$address_of_proff_change_person)

{
  if($pr_no!='' && $date!='' && $token_no!='select' && $name_of_firm!='' && $rdb_constitution!='' )
  {
    $date1=$this->dateconvert($date);
	$date2=$this->dateconvert($period_of_renewa1);
	$date3=$this->dateconvert($period_of_renewa2);	
	$date4=$this->dateconvert($amount_recieved_date);
	$date5=$this->dateconvert($certificate_recieved_on);

 $sq = "insert into shop_act_renewal values
('$_SESSION[form_code]','$date1','$token_no','$name_of_firm','$late_fee','$rdb_constitution','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pin_code','$date2','$date3','$shop_act_registration_no','$original_shop_act_license','$estimated_charges','$pan_of_company','$pan_of_owner_of_premisis','$number_of_employees','$change_in_number_of_employees','$rd_change_in_number_of_employees','$change_of_address','$rd_change_of_address','$business_branch','$rd_business_branch','$amount_recieved','$date4','$date5','$other','$prepared_by','$work_done_by','$pan_no','$finacial_year', '$cust_code','$whether_renewal_or_change','$change_in_ownership','$change_in_business','$change_in_ownership_info','$change_in_business_info','$new_address_of_electricity_bill','$new_address_index_2','$new_address_rent_agreement','$new_address_noc','$new_pan_of_copy','$address_of_proff_change_person','','')";

 $res = $this->query($sq);
 if($res)
 
   {
   echo $_SESSION['form_code']." "."Record Of Shop Act Renewal Saved Successfully";
   $this->forms_token('shop_act_renewal','pr_no',$_SESSION['form_code'],$token_no);
    }
  }
  else {echo "Required Field Can't Be Left Blank";}
 
}
///////////////////////////////////////Code For Update Shop Act Renewal ///////////////////////////////
public function  update_shop_act_renewal($pr_no,$date,$token_no,$name_of_firm,$late_fee,$rdb_constitution,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$original_shop_act_license,$period_of_renewa1,$period_of_renewa2,$shop_act_registration_no,$estimated_charges,$pan_of_company,$pan_of_owner_of_premisis,$number_of_employees,$change_in_number_of_employees,$rd_change_in_number_of_employees,$change_of_address,$rd_change_of_address,$business_branch,$rd_business_branch,$amount_recieved,$amount_recieved_date,$certificate_recieved_on,$other,$prepared_by,$work_done_by,$whether_renewal_or_change,$change_in_ownership,$change_in_business,$change_in_ownership_info,$change_in_business_info,$new_address_of_electricity_bill,$new_address_index_2,$new_address_rent_agreement,$new_address_noc,$new_pan_of_copy,$address_of_proff_change_person)
{
$date1=$this->dateconvert($date);
	$date2=$this->dateconvert($period_of_renewa1);
	$date3=$this->dateconvert($period_of_renewa2);	
	$date4=$this->dateconvert($amount_recieved_date);
	$date5=$this->dateconvert($certificate_recieved_on);
 $sq = "update shop_act_renewal set
date='$date1',token_no='$token_no',name_of_firm='$name_of_firm',late_fee='$late_fee',rdb_constitution='$rdb_constitution',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pin_code='$pin_code',original_shop_act_license='$original_shop_act_license',period_of_renewa1='$date2',period_of_renewa2='$date3',shop_act_registration_no='$shop_act_registration_no',estimated_charges='$estimated_charges',pan_of_company='$pan_of_company',
pan_of_owner_of_premisis='$pan_of_owner_of_premisis',number_of_employees='$number_of_employees',change_in_number_of_employees='$change_in_number_of_employees',rd_change_in_number_of_employees='$rd_change_in_number_of_employees',change_of_address='$change_of_address',rd_change_of_address='$rd_change_of_address',business_branch='$business_branch',
rd_business_branch='$rd_business_branch',amount_recieved='$amount_recieved',amount_recieved_date='$date4',certificate_recieved_on='$date5',other='$other',prepared_by='$prepared_by',work_done_by='$work_done_by',whether_renewal_or_change='$whether_renewal_or_change',change_in_ownership='$change_in_ownership',change_in_business='$change_in_business',change_in_ownership_info='$change_in_ownership_info',change_in_business_info='$change_in_business_info',new_address_of_electricity_bill='$new_address_of_electricity_bill',new_address_index_2='$new_address_index_2',new_address_rent_agreement='$new_address_rent_agreement',new_address_noc='$new_address_noc',new_pan_of_copy='$new_pan_of_copy',address_of_proff_change_person='$address_of_proff_change_person' where pr_no ='$pr_no'";

 $res = $this->query($sq);
 
 if($res)
{
   echo "Record Of Shop Act Renewal Updated Successfully";
    $this->forms_token('shop_act_renewal','pr_no',$pr_no,$token_no);
 }
 
}
/////////////////////////////////////Code For Add Shop Act Cancellation////////////////////
public function add_shop_act_cancellation($sac_no ,$date , $token_no , $name_of_firm , $penalty , $rdb_constitution , $name_of_authorised_signatory , $address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code ,$renewal_validity1,$renewal_validity2,$original_shop_act_license ,$shop_act_registration_no, $estimated_charges , $since_when_cancellation_to_be_done , $any_shop_act_dues_upto_cancellation_date , $amount_recieved , $prepared_by , $work_done_by,$pan_no, $finacial_year, $cust_code,$application_in_writing_for_cancellation )	
 {
 
 
    if($sac_no!='' && $date!='' && $token_no!='select' && $name_of_firm!='' && $rdb_constitution!='' &&    $name_of_authorised_signatory!='' && $address_of_business_place1!='')
  
  {
  $date1=$this->dateconvert($date);
   $date_renewal_validity1=$this->dateconvert($renewal_validity1);
   $date_renewal_validity2=$this->dateconvert($renewal_validity2);

  $sq = "insert into shop_act_cancellation values('$_SESSION[form_code]','$date1','$token_no','$name_of_firm','$penalty','$rdb_constitution','$name_of_authorised_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pin_code','$date_renewal_validity1','$date_renewal_validity2','$original_shop_act_license','$shop_act_registration_no','$estimated_charges','$since_when_cancellation_to_be_done','$any_shop_act_dues_upto_cancellation_date','$amount_recieved','$prepared_by','$work_done_by','$pan_no', '$finacial_year', '$cust_code','$application_in_writing_for_cancellation','','')";
 $res = $this->query($sq);
  if($res)
  {
   echo $_SESSION['form_code']." "."Record Of Shop Act Cancellation Save Successfully";
   $this->forms_token('shop_act_cancellation','sac_no',$_SESSION['form_code'],$token_no);
  } 
 }
 else {echo "Required Field Can't Be Left Blank";};
 
}
 
 //////////////////////////////////////Code For Update Shop Act Cancellation///////////////////////////////
 public function update_shop_act_cancellation($sac_no ,$date , $token_no , $name_of_firm , $penalty , $rdb_constitution , $name_of_authorised_signatory , $address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code ,$renewal_validity1,$renewal_validity2,$original_shop_act_license ,$shop_act_registration_no, $estimated_charges , $since_when_cancellation_to_be_done , $any_shop_act_dues_upto_cancellation_date , $amount_recieved , $prepared_by , $work_done_by,$pan_no, $finacial_year, $cust_code,$application_in_writing_for_cancellation)	
{
   $date1=$this->dateconvert($date);
   $date_renewal_validity1=$this->dateconvert($renewal_validity1);
   $date_renewal_validity2=$this->dateconvert($renewal_validity2);

  $sq = "update shop_act_cancellation set date='$date1' , token_no='$token_no' , name_of_firm='$name_of_firm' , penalty='$penalty' , rdb_constitution='$rdb_constitution' , name_of_authorised_signatory='$name_of_authorised_signatory' , address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pin_code='$pin_code' , renewal_validity1='$date_renewal_validity1',renewal_validity2='$date_renewal_validity2',original_shop_act_license='$original_shop_act_license' ,shop_act_registration_no='$shop_act_registration_no', estimated_charges='$estimated_charges' , since_when_cancellation_to_be_done='$since_when_cancellation_to_be_done' , any_shop_act_dues_upto_cancellation_date='$any_shop_act_dues_upto_cancellation_date' , amount_recieved='$amount_recieved' , prepared_by='$prepared_by' , work_done_by='$work_done_by',pan_number='$pan_no', year='$finacial_year', cust_code='$cust_code',application_in_writing_for_cancellation='$application_in_writing_for_cancellation' where sac_no = '$sac_no'";
 $res = $this->query($sq);
 
  if($res)
  {
   echo "Record Of Shop Act Cancellation Updated Successfully";
   $this->forms_token('shop_act_cancellation','sac_no',$sac_no,$token_no);

  }
 
}
////////////////////////////////////////////////////////Code For Add SSI Registration///////////////////
public function add_ssi_registration($ssir_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$election_card_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$electricity_bill_rented_r,$other_owned_r,$txt_other_owned_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$pan_text,$details_of_plant_and_machinary_owned,$place_of_business,$place_of_business_text,$name_of_bank,$branch,$account_number,$micr_code,$request_letter,$electricity_load_in_factory,$partnership_deed,$memorandum_and_articles_of_association,$prepared_by,$work_done_by,$cust_code,$year,$pan_number,$area_of_location,$nature_of_activity,$land,$building,$plant_and_machinery,$other_fixed_asset,$total,$investment_in_plant_and_machinery,$total_value,$hp,$kw,$managerial_and_officer_staff,$supervisory_and_workers,$whether_reg_under_factories_act,$sr_no,$name,$item_code,$imported_indigenous,$annual_consumption_value,$nature_of_operation,$commodity_dealt_in,$category_of_business,$annual_turn_over,$annual_production,$annual_production_in_units,$date_of_intallation_machinery,$stamp_and_signature_on_form,$owner_no_objection_certificate_if_rented_business_place,$owner_no_objection_certificate_if_rented)
{
 $date1=$this->dateconvert($date);
 $date2=$this->dateconvert($date_of_intallation_machinery);
 $date3=$this->dateconvert($date_of_commencement);

if ($ssir_no!='' && $date!='' && $token_no!='' && $name_of_the_firm!='' && $constitution!='' && $name_of_authorized_signatory!='' && $address_of_business_place1!='')
{ 
$sq = "insert into ssi_registration values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$constitution','$name_of_authorized_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pin_code','$electricity_bill_owned_b','$muncipal_tax_reciept_owned_b','$passport_owned_b','$driving_license_owned_b','$election_card_owned_b','$other_owned_b','$txt_other_owned_b','$electricity_bill_rented_b','$muncipal_tax_reciept_rented_b','$certificate_rented_b','$other_rented_b','$txt_other_rented_b','$electricity_bill_owned_r','$muncipal_tax_reciept_owned_r','$passport_owned_r','$driving_license_owned_r','$election_card_owned_r','$electricity_bill_rented_r','$other_owned_r','$txt_other_owned_r','$muncipal_tax_reciept_rented_r','$certificate_rented_r','$other_rented_r','$txt_other_rented_r','$date3','$estimated_charges','$shop_act_license','$grampanchayat_noc','$pan','$pan_text','$details_of_plant_and_machinary_owned','$place_of_business','$place_of_business_text','$name_of_bank','$branch','$account_number','$micr_code','$request_letter','$electricity_load_in_factory','$partnership_deed','$memorandum_and_articles_of_association','$prepared_by','$work_done_by','$cust_code','$year','$pan_number','','','$area_of_location','$nature_of_activity','$land','$building','$plant_and_machinery','$other_fixed_asset','$total','$investment_in_plant_and_machinery','$total_value','$hp','$kw','$managerial_and_officer_staff','$supervisory_and_workers','$whether_reg_under_factories_act','$nature_of_operation','$commodity_dealt_in','$category_of_business','$annual_turn_over','$annual_production','$annual_production_in_units','$date2','$stamp_and_signature_on_form','$owner_no_objection_certificate_if_rented_business_place','$owner_no_objection_certificate_if_rented')";


        $count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]=='' )
			{
				 echo "Required fields can not be left blank *";
				 exit(0); 
			}
		}
		$count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]!='')
			{
			
 $sq1 = mysql_query("insert into ssi_reg_raw_material_requirement values('$_SESSION[form_code]','$sr_no[$s]','$name[$s]','$item_code[$s]','$imported_indigenous[$s]','$annual_consumption_value[$s]')");          
		
			}
		}
     

	$res = $this->query($sq);
	 if($res)
	 {
	   echo $_SESSION['form_code']." "."Record Of SSI registration Added Successfully";
	   $this->forms_token('ssi_registration','ssir_no',$_SESSION['form_code'],$token_no);

	 }
}
else
	echo "Required Fields Can't Be Left Blank";

}

/////////////////////////////////Code For Update SSI Registration/////////////////////////
public function update_ssi_registration($ssir_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$election_card_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$electricity_bill_rented_r,$other_owned_r,$txt_other_owned_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$pan_text,$details_of_plant_and_machinary_owned,$place_of_business,$place_of_business_text,$name_of_bank,$branch,$account_number,$micr_code,$request_letter,$electricity_load_in_factory,$partnership_deed,$memorandum_and_articles_of_association,$prepared_by,$work_done_by,$area_of_location,$nature_of_activity,$land,$building,$plant_and_machinery,$other_fixed_asset,$total,$investment_in_plant_and_machinery,$total_value,$hp,$kw,$managerial_and_officer_staff,$supervisory_and_workers,$whether_reg_under_factories_act,$sr_no,$name,$item_code,$imported_indigenous,$annual_consumption_value,$nature_of_operation,$commodity_dealt_in,$category_of_business,$annual_turn_over,$annual_production,$annual_production_in_units,$date_of_intallation_machinery,$stamp_and_signature_on_form)
{

if ($ssir_no!='' && $date!='' && $token_no!='' && $name_of_the_firm!='' && $constitution!='' && $name_of_authorized_signatory!='' && $address_of_business_place1!='')
{ 
 $date1=$this->dateconvert($date);
 
 $date_intallation_machinery=$this->dateconvert($date_of_intallation_machinery);
 //echo $date_intallation_machinery; 
 $date_commencement=$this->dateconvert($date_of_commencement);
 
$sq = "update ssi_registration set ssir_no='$ssir_no',date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',constitution='$constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pin_code='$pin_code',electricity_bill_owned_b='$electricity_bill_owned_b',muncipal_tax_reciept_owned_b='$muncipal_tax_reciept_owned_b',passport_owned_b='$passport_owned_b',driving_license_owned_b='$driving_license_owned_b',election_card_owned_b='$election_card_owned_b',other_owned_b='$other_owned_b',txt_other_owned_b='$txt_other_owned_b',electricity_bill_rented_b='$electricity_bill_rented_b',muncipal_tax_reciept_rented_b='$muncipal_tax_reciept_rented_b',certificate_rented_b='$certificate_rented_b',other_rented_b='$other_rented_b',txt_other_rented_b='$txt_other_rented_b',electricity_bill_owned_r='$electricity_bill_owned_r',muncipal_tax_reciept_owned_r='$muncipal_tax_reciept_owned_r',passport_owned_r='$passport_owned_r',driving_license_owned_r='$driving_license_owned_r',election_card_owned_r='$election_card_owned_r',other_owned_r='$other_owned_r',txt_other_owned_r='$txt_other_owned_r',electricity_bill_rented_r='$electricity_bill_rented_r',muncipal_tax_reciept_rented_r='$muncipal_tax_reciept_rented_r',certificate_rented_r='$certificate_rented_r',other_rented_r='$other_rented_r',txt_other_rented_r='$txt_other_rented_r',date_of_commencement='$date_commencement',estimated_charges='$estimated_charges',shop_act_license='$shop_act_license',grampanchayat_noc='$grampanchayat_noc',pan='$pan',pan_text='$pan_text',details_of_plant_and_machinary_owned='$details_of_plant_and_machinary_owned',place_of_business='$place_of_business',place_of_business_text='$place_of_business_text',name_of_bank='$name_of_bank',branch='$branch',account_number='$account_number',micr_code='$micr_code',request_letter='$request_letter',electricity_load_in_factory='$electricity_load_in_factory',partnership_deed='$partnership_deed',memorandum_and_articles_of_association='$memorandum_and_articles_of_association',prepared_by='$prepared_by',work_done_by='$work_done_by',area_of_location='$area_of_location',nature_of_activity='$nature_of_activity',land='$land',building='$building',plant_and_machinery='$plant_and_machinery',other_fixed_asset='$other_fixed_asset',total='$total',investment_in_plant_and_machinery='$investment_in_plant_and_machinery',total_value='$total_value',hp='$hp',kw='$kw',managerial_and_officer_staff='$managerial_and_officer_staff',supervisory_and_workers='$supervisory_and_workers',whether_reg_under_factories_act='$whether_reg_under_factories_act',nature_of_operation='$nature_of_operation',commodity_dealt_in='$commodity_dealt_in',category_of_business='$category_of_business',annual_turn_over='$annual_turn_over',annual_production='$annual_production',annual_production_in_units='$annual_production_in_units',date_of_intallation_machinery='$date_intallation_machinery',stamp_and_signature_on_form='$stamp_and_signature_on_form' where ssir_no='$ssir_no'";

          $count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]=='' )
			{
				 echo "Required fields can not be left blank";
				 exit(0); 
			}
		}
		$count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]!='')
			{
			
				
 $sq1 = mysql_query("update ssi_reg_raw_material_requirement set name='$name[$s]',item_code='$item_code[$s]',imported_indigenous='$imported_indigenous[$s]',annual_consumption_value='$annual_consumption_value[$s]' where ssi_no='$ssir_no' and sr_no='$sr_no[$s]'");          
				
			}
		}
 $res = $this->query($sq);

 if($res)
 {
   echo "Record Of SSI Registration Updated Successfully";
   $this->forms_token('ssi_registration','ssir_no',$ssir_no,$token_no);
 }
}
else
	echo "Required Fields Can't Be Left Blank";

}
//////////////////////////////////////////Code For Add SSI Cancellation//////////////////

public function add_ssi_cancellation($ssic_no,$date,$token_no,$name_of_the_firm,$penalty,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$closing_down_of_business_activity,$any_other_reason,$other_reason,$original_certificate_of_registration,$estimated_charges,$proof_showing_reason_for_cancellation,$prepared_by,$work_done_by,$pan_no,$financial_year,$cust_code)
{

if ($ssic_no!='' && $date!='' && $token_no!='' && $name_of_the_firm!='' && $rd_constitution!='' && $name_of_authorized_signatory!='' && $address_of_business_place1!='')
{ 
  $date1=$this->dateconvert($date);
$sq = "insert into ssi_cancellation values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$penalty','$rd_constitution','$name_of_authorized_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pincode','$closing_down_of_business_activity','$any_other_reason','$other_reason','$original_certificate_of_registration','$estimated_charges','$proof_showing_reason_for_cancellation','$prepared_by','$work_done_by','$pan_no','$financial_year','$cust_code','','')";

 $res = $this->query($sq);

 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of SSI Cancellation Added Successfully";
   	     $this->forms_token('ssi_cancellation','ssic_no',$_SESSION['form_code'],$token_no);

 }
}
else
	echo "Required Fields Can't Be Left Blank";

}
//////////////////Code For Update SSI Cancellation/////////////////////
public function update_ssi_cancellation($ssic_no,$date,$token_no,$name_of_the_firm,$penalty,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$closing_down_of_business_activity,$any_other_reason,$other_reason,$original_certificate_of_registration,$estimated_charges,$proof_showing_reason_for_cancellation,$prepared_by,$work_done_by)
{
if ($ssic_no!='' && $date!='' && $token_no!='' && $name_of_the_firm!='' && $rd_constitution!='' && $name_of_authorized_signatory!='' && $address_of_business_place1!='')
{	
 $date1=$this->dateconvert($date);
$sq = "update ssi_cancellation set ssic_no='$ssic_no',date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',penalty='$penalty',rd_constitution='$rd_constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pincode='$pincode',closing_down_of_business_activity='$closing_down_of_business_activity',any_other_reason='$any_other_reason',other_reason='$other_reason',original_certificate_of_registration='$original_certificate_of_registration',estimated_charges='$estimated_charges',proof_showing_reason_for_cancellation='$proof_showing_reason_for_cancellation',prepared_by='$prepared_by',work_done_by='$work_done_by' where ssic_no='$ssic_no'";

 $res = $this->query($sq);

 if($res)
 {
   echo "Record Of SSI Cancellation Updated Successfully";
      $this->forms_token('ssi_cancellation','ssic_no',$ssic_no,$token_no);

 }
 }
else
	echo "Required Fields Can't Be Left Blank";
 


}
/////////////////////////////////Code  For  Add Import Export code Rergistration.//////////

public function import_export_code_registration($str_no,$date ,$nwr_no, $vn_no, $token_no, $firm_name, $penalty, $contitution, $name_of_signatory, $address1,$address2,$address3,$address4,$city,$state,$pin_code,$pan_no,$finacial_year,$cust_code, $electricity_owned, $municipal_tax_receipt_owned, $passport_owned, $drive_license_owned , $electricity_bill_rented, $municipal_tax_receipt_rented, $certificate_rented, $electricity_bill_address_owned, $municipal_tax_receipt_address_owned, $passport_address_owned, $drive_license_address_owned, $election_card_address_owned, $electricity_bill_address_rented,$municipal_tax_receipt_address_rented, $objection_certificate_address_rented,
$date_of_business, $estimated_charges, $shop_act_license, $grampanchayat_objection_certificate, $pan_of_proprietor,  $partnership1,  $pvt_ltd1,  $directors, $nature, $business_branch, $bank_name, $bank_branch, $acc_no, $micr_code , $partnership_firm, $memorandum, $profession_tax, $prepared_by , $work_done_by,$approved_by,$moa_aoa,$cretificate_of_incorporation,$list_of_directors,$bank_certificate_private_ltd,$partnership_deed_proff,$list_of_all_partners,$address_of_proff,$bank_certificate_partnership,$bank_certificate,$company_letter_head_dup,$passport_size_photo)
	{
	//echo "in insert";
	if(/*$str_no!='' && $token_no!='select' &&*/ $firm_name!='' && $name_of_signatory!='') 
	{
    $date1=$this->dateconvert($date);
	$date_business=$this->dateconvert($date_of_business);
	 $sq = "insert into import_export_code_registration values ('$_SESSION[form_code]','$date1' ,'$nwr_no', '$vn_no', '$token_no', '$firm_name', '$penalty','$contitution','$name_of_signatory', '$address1','$address2','$address3','$address4','$city','$state','$pin_code','$pan_no','$finacial_year','$cust_code', '$electricity_owned', '$municipal_tax_receipt_owned', '$passport_owned', '$drive_license_owned','$electricity_bill_rented', '$municipal_tax_receipt_rented', '$certificate_rented', '$electricity_bill_address_owned', '$municipal_tax_receipt_address_owned', '$passport_address_owned', '$drive_license_address_owned', '$election_card_address_owned', '$electricity_bill_address_rented', '$municipal_tax_receipt_address_rented', '$objection_certificate_address_rented', '$date_business', '$estimated_charges', '$shop_act_license', '$grampanchayat_objection_certificate', '$pan_of_proprietor',  '$partnership1',  '$pvt_ltd1',  '$directors', '$nature', '$business_branch', '$bank_name', '$bank_branch', '$acc_no', '$micr_code' , '$partnership_firm', '$memorandum', '$profession_tax', '$prepared_by','$work_done_by','','','$approved_by','$moa_aoa','$cretificate_of_incorporation','$list_of_directors','$bank_certificate_private_ltd','$partnership_deed_proff','$list_of_all_partners','$address_of_proff','$bank_certificate_partnership','$bank_certificate','$company_letter_head_dup','$passport_size_photo')";
	 $date =date('Y/m/d');
	
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo $_SESSION['form_code']." "."Import Export Code Registration Save successfully!!";
	     $this->forms_token('import_export_code_registration', 'str_no', $_SESSION['form_code'], $token_no);

	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	}	
	////////////////////////Code For Update Import Export Code Registration/////////////////
public function update_import_export_code_registration($str_no,$date ,$nwr_no, $vn_no, $token_no, $firm_name, $penalty, $contitution, $name_of_signatory, $address1,$address2,$address3,$address4,$city,$state,$pin_code,$pan_no,$finacial_year,$cust_code, $electricity_owned, $municipal_tax_receipt_owned, $passport_owned, $drive_license_owned , $electricity_bill_rented, $municipal_tax_receipt_rented, $certificate_rented, $electricity_bill_address_owned, $municipal_tax_receipt_address_owned, $passport_address_owned, $drive_license_address_owned, $election_card_address_owned, $electricity_bill_address_rented,$municipal_tax_receipt_address_rented, $objection_certificate_address_rented,
$date_of_business, $estimated_charges, $shop_act_license, $grampanchayat_objection_certificate, $pan_of_proprietor,  $partnership1,  $pvt_ltd1,  $directors, $nature, $business_branch, $bank_name, $bank_branch, $acc_no, $micr_code , $partnership_firm, $memorandum, $profession_tax, $prepared_by , $work_done_by,$approved_by,$moa_aoa,$cretificate_of_incorporation,$list_of_directors,$bank_certificate_private_ltd,$partnership_deed_proff,$list_of_all_partners,$address_of_proff,$bank_certificate_partnership,$bank_certificate,$company_letter_head_dup,$passport_size_photo)
	{
	//echo "in insert";
	if($str_no!='' && $token_no!='select' && $firm_name!='' && $name_of_signatory!='') 
	{
      $date1=$this->dateconvert($date);
	$date_business=$this->dateconvert($date_of_business);

	 $sq = "update import_export_code_registration set date='$date1',nwr_no='$nwr_no', vn_no='$vn_no', token_no='$token_no', name_of_firm='$firm_name', penalty_rs='$penalty',  contitution='$contitution', name_of_authorised_signatory='$name_of_signatory', address1='$address1',address2='$address2',address3='address3',address4='address4' ,city='$city',state='$state',pin_code='$pin_code',pan_no='$pan_no',year='$finacial_year',cust_code='$cust_code',business_proof_if_owned_electricity_bill='$electricity_owned', business_proof_if_owned_muncipal_tax_receipt='$municipal_tax_receipt_owned', business_proof_if_owned_passport='$passport_owned', business_proof_if_owned_drive_licence='$drive_license_owned' , business_proof_if_rented_electricity_bill='$electricity_bill_rented',  business_proof_if_rented_muncipal_tax_receipt='$municipal_tax_receipt_rented', business_proof_if_rented_no_objection_certificate='$certificate_rented', address_proof_if_owned_electricity_bill='$electricity_bill_address_owned', address_proof_if_owned_muncipal_tax_receipt='$municipal_tax_receipt_address_owned', address_proof_if_owned_passport='$passport_address_owned', address_proof_if_owned_drive_licence='$drive_license_address_owned', address_proof_if_owned_election_card='$election_card_address_owned', address_rented_if_owned_electricity_bill='$electricity_bill_address_rented', address_rented_if_owned_muncipal_tax_receipt='$municipal_tax_receipt_address_rented', address_rented_if_owned_no_objection_certificate='$objection_certificate_address_rented', date_of_commencement_of_business='$date_business', estimated_charges='$estimated_charges', shop_act_licence='$shop_act_license', grampanchayat_no_objection_certificate='$grampanchayat_objection_certificate', pan_of_proprietor='$pan_of_proprietor',  partnership='$partnership1',  pvt_ltd_company='$pvt_ltd1',  director='$directors', nature_of_service='$nature', branch_of_business='$business_branch', name_of_bank='$bank_name', branch_of_bank='$bank_branch', account_no='$acc_no', micr_code='$micr_code' , partnership_deed='$partnership_firm', memorandum_of_association='$memorandum', profession_tax_no='$profession_tax', prepared_by='$prepared_by' , work_done_by='$work_done_by',approved_by='$approved_by',moa_aoa='$moa_aoa',cretificate_of_incorporation='$cretificate_of_incorporation',list_of_directors='$list_of_directors',bank_certificate_private_ltd='$bank_certificate_private_ltd',partnership_deed_proff='$partnership_deed_proff',list_of_all_partners='$list_of_all_partners',address_of_proff='$address_of_proff',bank_certificate_partnership='$bank_certificate_partnership',bank_certificate='$bank_certificate' ,company_letter_head_dup='$company_letter_head_dup',passport_size_photo='$passport_size_photo' where str_no='$str_no'";

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo "Import Export Code Registration updated successfully!!!";
	  $this->forms_token('import_export_code_registration','str_no',$str_no,$token_no);

	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	}
///////////////////////////////////////////////////////////////////////////code for add Project report///////////////
public function add_project_report($pcr_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$pin_code,$state,$pan_no,$requirement_term_loan,$name_of_the_bank_term_loan,$branch_term_loan,$amount_term_loan,$requirement_cash_credit,
$name_of_the_bank_cash_credit,$branch_cash_credit,$amount_cash_credit,$requirement_bank_guarantee,
$name_of_the_bank_guarantee,$branch_guarantee,$amount_guarantee,$asset_purchase_quotation,$margin,$rate_of_interest,$moratorium_period,$number_employee,$rd_registered_under_ssi,$estimated_charges,$rd_pan_proprietor,$rd_biodata_proprietor,$rd_if_partnership_firm_deed,$rd_if_private_lmt_comp_memo_artical,$profession_tax_number,$installed_capacity,$proposed_capacity,$electricity_load,$prepared_by,$work_done_by,$year,$cust_code)
{
 if($name_of_authorized_signatory!='' && $address_of_business_place1!='' && $rd_constitution!='')
 {
 $date1=$this->dateconvert($date);
 $sq = "insert into project_report values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$rd_constitution','$name_of_authorized_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$pin_code','$state','$pan_no','$requirement_term_loan','$name_of_the_bank_term_loan','$branch_term_loan','$amount_term_loan','$requirement_cash_credit','
$name_of_the_bank_cash_credit','$branch_cash_credit','$amount_cash_credit','$requirement_bank_guarantee','
$name_of_the_bank_guarantee','$branch_guarantee','$amount_guarantee','$asset_purchase_quotation','$margin','$rate_of_interest','$moratorium_period','$number_employee','$rd_registered_under_ssi','$estimated_charges','$rd_pan_proprietor','$rd_biodata_proprietor','$rd_if_partnership_firm_deed','$rd_if_private_lmt_comp_memo_artical','$profession_tax_number','$installed_capacity','$proposed_capacity','$electricity_load','$prepared_by','$work_done_by','$year','$cust_code','','')";

 $res = $this->query($sq);
 
 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of Project Report Save Successfully";
      $this->forms_token('project_report','pcr_no',$_SESSION['form_code'],$token_no);
 }
 }
 else{echo "Required Field Can't Be Left Blank";}
}

/////////////////////////////////////Code for update project Report////////////////////////////////
public function update_project_report($pcr_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$pin_code,$state,$pan_no,$requirement_term_loan,$name_of_the_bank_term_loan,$branch_term_loan,$amount_term_loan,$requirement_cash_credit,
$name_of_the_bank_cash_credit,$branch_cash_credit,$amount_cash_credit,$requirement_bank_guarantee,
$name_of_the_bank_guarantee,$branch_guarantee,$amount_guarantee,$asset_purchase_quotation,$margin,$rate_of_interest,$moratorium_period,$number_employee,$rd_registered_under_ssi,$estimated_charges,$rd_pan_proprietor,$rd_biodata_proprietor,$rd_if_partnership_firm_deed,$rd_if_private_lmt_comp_memo_artical,$profession_tax_number,$installed_capacity,$proposed_capacity,$electricity_load,$prepared_by,$work_done_by)
{
  $date1=$this->dateconvert($date);

 $sq = "update project_report set date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',rd_constitution='$rd_constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',pin_code='$pin_code',state='$state',pan_number='$pan_no',requirement_term_loan='$requirement_term_loan',name_of_the_bank_term_loan='$name_of_the_bank_term_loan',branch_term_loan='$branch_term_loan',amount_term_loan='$amount_term_loan',requirement_cash_credit='$requirement_cash_credit',name_of_the_bank_cash_credit='$name_of_the_bank_cash_credit',branch_cash_credit='$branch_cash_credit',amount_cash_credit='$amount_cash_credit',requirement_bank_guarantee='$requirement_bank_guarantee',name_of_the_bank_guarantee='$name_of_the_bank_guarantee',branch_guarantee='$branch_guarantee',amount_guarantee='$amount_guarantee',asset_purchase_quotation='$asset_purchase_quotation',margin='$margin',rate_of_interest='$rate_of_interest',moratorium_period='$moratorium_period',number_employee='$number_employee',rd_registered_under_ssi='$rd_registered_under_ssi',estimated_charges='$estimated_charges',rd_pan_proprietor='$rd_pan_proprietor',rd_biodata_proprietor='$rd_biodata_proprietor',rd_if_partnership_firm_deed='$rd_if_partnership_firm_deed',rd_if_private_lmt_comp_memo_artical='$rd_if_private_lmt_comp_memo_artical',profession_tax_number='$profession_tax_number',installed_capacity='$installed_capacity',proposed_capacity='$proposed_capacity',electricity_load='$electricity_load',prepared_by='$prepared_by',work_done_by='$work_done_by' where pcr_no='$pcr_no'";

 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Project Report Update Successfully";
 }

}
			
///////////////////////////////////////////////	Code For Add Service tax Registration//////////////
public function service_tax_reg($str_no,$date, $nwr_no, $vn_no, $token_no, $firm_name, $penalty,  $constitution, $name_of_signatory, $add_of_place, $electricity_owned, $municipal_tax_receipt_owned, $passport_owned, $drive_license_owned , $electricity_bill_rented, $municipal_tax_receipt_rented, $certificate_rented, $electricity_bill_address_owned, $municipal_tax_receipt_address_owned, $passport_address_owned, $drive_license_address_owned, $election_card_address_owned, $electricity_bill_address_rented,$municipal_tax_receipt_address_rented, $objection_certificate_address_rented, $date_of_business, $estimated_charges, $shop_act_license, $grampanchayat_objection_certificate, $pan_of_proprietor,  $partnership1,  $pvt_ltd1,  $directors, $nature, $business_branch, $bank_name, $bank_branch, $acc_no, $micr_code , $partnership_firm, $memorandum, $profession_tax, $prepared_by , $work_done_by, $rent_agreement, $rent_agreement1, $other1, $other1_desc, $other2, $other2_desc,  $amt_received,$amount, $amt_by, $cheque_bank, $cheque_bank_branch, $cheque_no, $cheque_date, $approved_by_client, $sanctioned_by,$pan_no,$cust_code,$year)
	{
	//echo "in insert";
	if($str_no!='' && $token_no!='select' && $firm_name!='' && $name_of_signatory!='' && $add_of_place!='' && $date!='') 
	{
   $date1=$this->dateconvert($date);
   $date_business=$this->dateconvert($date_of_business);
   $date_cheque=$this->dateconvert($cheque_date);
	 $sq = "insert into service_tax_registration values ('$_SESSION[form_code]','$date1', '$nwr_no', '$vn_no', '$token_no', '$firm_name', '$penalty',  '$constitution', '$name_of_signatory', '$add_of_place', '$electricity_owned', '$municipal_tax_receipt_owned', '$passport_owned', '$drive_license_owned' , '$electricity_bill_rented', '$municipal_tax_receipt_rented', '$rent_agreement', '$certificate_rented', '$other1', '$other1_desc', '$electricity_bill_address_owned', '$municipal_tax_receipt_address_owned', '$passport_address_owned', '$drive_license_address_owned', '$election_card_address_owned', '$electricity_bill_address_rented', '$municipal_tax_receipt_address_rented', '$rent_agreement1', '$objection_certificate_address_rented', '$other2', '$other2_desc', '$date_business', '$estimated_charges',  '$amt_received','$amount', '$amt_by', '$cheque_bank', '$cheque_bank_branch', '$cheque_no', '$date_cheque', ' $shop_act_license', '$grampanchayat_objection_certificate', '$pan_of_proprietor',  '$partnership1',  '$pvt_ltd1',  '$directors', '$nature', '$business_branch', '$bank_name', '$bank_branch', '$acc_no', '$micr_code' , '$partnership_firm', '$memorandum', '$profession_tax', '$prepared_by' , '$work_done_by', '$approved_by_client', '$sanctioned_by','$cust_code','$year','','','$pan_no')";
	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo $_SESSION['form_code']." "."Entry for Service Tax Registration done successfully!!!";
	  	  	  $this->forms_token('service_tax_registration','str_no',$_SESSION['form_code'],$token_no);
	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	}
	

////////////////////////////////////////Code For Update Service Tax Registration/////////////////////////////////////
public function update_service_tax_reg($str_no,$date, $nwr_no, $vn_no, $token_no, $firm_name, $penalty,  $constitution,  $name_of_signatory, $add_of_place, $electricity_owned, $municipal_tax_receipt_owned, $passport_owned, $drive_license_owned , $electricity_bill_rented, $municipal_tax_receipt_rented, $certificate_rented, $electricity_bill_address_owned, $municipal_tax_receipt_address_owned, $passport_address_owned, $drive_license_address_owned, $election_card_address_owned, $electricity_bill_address_rented,$municipal_tax_receipt_address_rented, $objection_certificate_address_rented, $date_of_business, $estimated_charges, $shop_act_license, $grampanchayat_objection_certificate, $pan_of_proprietor,  $partnership1,  $pvt_ltd1,  $directors, $nature, $business_branch, $bank_name, $bank_branch, $acc_no, $micr_code , $partnership_firm, $memorandum, $profession_tax, $prepared_by , $work_done_by, $rent_agreement, $rent_agreement1, $other1, $other1_desc, $other2, $other2_desc, $amt_received,$amount,$amt_by, $cheque_bank, $cheque_bank_branch, $cheque_no, $cheque_date, $approved_by_client, $sanctioned_by)
	{
	//echo "in insert";
	if($str_no!='' && $token_no!='select' && $firm_name!='' && $name_of_signatory!='' && $add_of_place!='') 
	{
	$date1=$this->dateconvert($date);   
 $date_business=$this->dateconvert($date_of_business);
   $date_cheque=$this->dateconvert($cheque_date);
	 $sq = "update service_tax_registration set date='$date1',nwr_no='$nwr_no', vn_no='$vn_no', token_no='$token_no', name_of_firm='$firm_name', penalty_rs='$penalty',  constitution='$constitution', name_of_authorised_signatory='$name_of_signatory', address_of_business_place='$add_of_place', business_proof_if_owned_electricity_bill='$electricity_owned', business_proof_if_owned_muncipal_tax_receipt='$municipal_tax_receipt_owned', business_proof_if_owned_passport='$passport_owned', business_proof_if_owned_drive_licence='$drive_license_owned' , business_proof_if_rented_electricity_bill='$electricity_bill_rented',  business_proof_if_rented_muncipal_tax_receipt='$municipal_tax_receipt_rented', business_proof_if_rented_no_objection_certificate='$certificate_rented', address_proof_if_owned_electricity_bill='$electricity_bill_address_owned', address_proof_if_owned_muncipal_tax_receipt='$municipal_tax_receipt_address_owned', address_proof_if_owned_passport='$passport_address_owned', address_proof_if_owned_drive_licence='$drive_license_address_owned', address_proof_if_owned_election_card='$election_card_address_owned', address_rented_if_owned_electricity_bill='$electricity_bill_address_rented', address_rented_if_owned_muncipal_tax_receipt='$municipal_tax_receipt_address_rented', address_rented_if_owned_no_objection_certificate='$objection_certificate_address_rented', date_of_commencement_of_business='$date_business', estimated_charges='$estimated_charges', shop_act_licence='$shop_act_license', grampanchayat_no_objection_certificate='$grampanchayat_objection_certificate', pan_of_proprietor='$pan_of_proprietor',  partnership='$partnership1',  pvt_ltd_company='$pvt_ltd1',  director='$directors', nature_of_service='$nature', branch_of_business='$business_branch', name_of_bank='$bank_name', branch_of_bank='$bank_branch', account_no='$acc_no', micr_code='$micr_code' , partnership_deed='$partnership_firm', memorandum_of_association='$memorandum', profession_tax_no='$profession_tax', prepared_by='$prepared_by' , work_done_by='$work_done_by', business_proof_if_rented_rent_agreement='$rent_agreement',business_proof_if_rented_other='$other1', business_proof_if_rented_other_desc='$other1_desc',address_rented_if_owned_no_objection_certificate = '$rent_agreement1', address_rented_if_owned_other='$other2', address_rented_if_owned_other_desc='$other2_desc', amount_received='$amt_received',amount='$amount', amount_by='$amt_by', bank='$cheque_bank', bank_branch='$cheque_bank_branch', cheque_no='$cheque_no', cheque_date='$date_cheque', approved_by_client='$approved_by_client', sanctioned_by='$sanctioned_by' where str_no='$str_no'";

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo "Service Tax Registration updated successfully!!!";
	  	  $this->forms_token('service_tax_registration','str_no',$str_no,$token_no);	  
	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else


	  {
	    echo "Required fields can not be left blank";
	  }
	}
	//////////////////////////////////////////////////Code for add service tax cancellation////////////////
	public function add_service_tax_cancellation($stc_no, $token_no, $date, $name_of_frim, $penalty_of_rs, $constitution,$name_of_authorised_signatory, $address_of_business_place,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code, $reason_for_cancellation,$reason_name,$origanal_certificate_of_registration,$estimated_charges,$proof_for_cancellation_or_registration,$prepared_by, $work_done_by, $approved_by,$pan_no,$cust_code,$year)
	{
	//echo "in insert";
	if($stc_no!='' && $token_no!='Select' && $name_of_frim!=''  ) 
	{
	 $date1=$this->dateconvert($date);
	 $sq = "insert into service_tax_cancellation values('$_SESSION[form_code]','$date1','$token_no','$name_of_frim', '$penalty_of_rs', '$constitution','$name_of_authorised_signatory','$address_of_business_place','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pin_code','$reason_for_cancellation','$reason_name','$origanal_certificate_of_registration','$estimated_charges','$proof_for_cancellation_or_registration','$prepared_by','$work_done_by','$approved_by','$pan_no','$cust_code','$year','','')";
	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo $_SESSION['form_code']." "."Service Tax Record added successfully!!!";
	  	  $this->forms_token('service_tax_cancellation','stc_no',$_SESSION['form_code'],$token_no);
	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	}
////////////////////////////////////////////Update service tax cancellation///////////
public function update_service_tax_cancellation($stc_no, $token_no, $date, $name_of_frim, $penalty_of_rs, $constitution, $name_of_authorised_signatory, $address_of_business_place,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code, $reason_for_cancellation, $reason_name,$origanal_certificate_of_registration,$estimated_charges,$proof_for_cancellation_or_registration,$prepared_by, $work_done_by, $approved_by)
	{
	//echo "in insert";
	if($stc_no!='' && $token_no!='Select' && $name_of_frim!=''  ) 
	{
    	 $date1=$this->dateconvert($date);
	 $sq = "update service_tax_cancellation set date='$date1',token_no ='$token_no',name_of_the_firm ='$name_of_frim', penalty_rs='$penalty_of_rs', constitution='$constitution', name_of_authorised_signatory ='$name_of_authorised_signatory', address_of_business_place='$address_of_business_place',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pin_code='$pin_code',reason_for_cancellation ='$reason_for_cancellation', any_other_reason_details ='$reason_name',original_certificate_of_registration ='$origanal_certificate_of_registration',estimated_charges='$estimated_charges',proof_of_reason_for_cancellation='$proof_for_cancellation_or_registration',prepared_by='$prepared_by',work_done_by='$work_done_by',approved_by='$approved_by' where stc_no='$stc_no'";
	 
	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Service Tax Record updated successfully!!!";
	  	  $this->forms_token('service_tax_cancellation','stc_no',$stc_no,$token_no);
	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	}	
	//////////////////////////////////////////////////Code For Add Service Tax Return//////////////////////////////
	public function add_service_tax_return($str_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$pin_code,$state,$return_type,$nature_of_service,$service_tax_number,$period_service_tax_return,$period_service_tax_return_to,$period_quarter_q3_q1,$billing_done,$billing_done_remark,$bill_no,$amount,$amount_received,$amount_received_remark,$service_tax_paid,$service_tax_paid_remark,$set_off,$set_off_remark,$rd_advance_service_tax_paid,$advance_service_tax_paid_yes,$rd_previous_set_off_balance,$previous_set_off_balance_yes,$any_other_information,$prepared_by,$work_done_by,$cust_code,$year,$upload_file,$pan_number)
{
 if ($str_no!='' && $date!='' && $token_no!='' && $name_of_the_firm!='' && $rd_constitution!='' && $name_of_authorized_signatory!='' && $address_of_business_place1!='' && $return_type!='' )
	{
	$date1=$this->dateconvert($date);
	$date_service_tax_return=$this->dateconvert($period_service_tax_return);
	$date_service_tax_return_to=$this->dateconvert($period_service_tax_return_to);
	
 $sq = "insert into service_tax_return values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$rd_constitution','$name_of_authorized_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$pin_code','$state','$return_type','$nature_of_service','$service_tax_number','$date_service_tax_return','$date_service_tax_return_to','$period_quarter_q3_q1', '$billing_done','$billing_done_remark','$bill_no','$amount','$amount_received','$amount_received_remark','$service_tax_paid','$service_tax_paid_remark','$set_off','$set_off_remark','$rd_advance_service_tax_paid','$advance_service_tax_paid_yes','$rd_previous_set_off_balance','$previous_set_off_balance_yes','$any_other_information','$prepared_by','$work_done_by','$cust_code','$year','$upload_file','$pan_number','','')";

 $res = $this->query($sq);
 
	 if($res)
	 {
	   echo $_SESSION['form_code']." "."Record Of Service Tax Return Save Successfully";
	   $this->forms_token('service_tax_return','str_no',$_SESSION['form_code'],$token_no);
	 }

  }
	else
		echo "Required Fields Can't Be Left Blank";
	 
}

//////////////////////////////////////////Code For Update Serivice Tax Return//////////////
public function update_service_tax_return($str_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$pin_code,$state,$return_type,$nature_of_service,$service_tax_number,$period_service_tax_return,$period_service_tax_return_to,$period_quarter_q3_q1,$billing_done,$billing_done_remark,$bill_no,$amount,$amount_received,$amount_received_remark,$service_tax_paid,$service_tax_paid_remark,$set_off,$set_off_remark,$rd_advance_service_tax_paid,$advance_service_tax_paid_yes,$rd_previous_set_off_balance,$previous_set_off_balance_yes,$any_other_information,$prepared_by,$work_done_by)
{
    $date1=$this->dateconvert($date);
	$date_service_tax_return=$this->dateconvert($period_service_tax_return);
	$date_service_tax_return_to=$this->dateconvert($period_service_tax_return_to);
	
 $sq = "update service_tax_return set date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',rd_constitution='$rd_constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',pin_code='$pin_code',state='$state',return_type='$return_type',nature_of_service='$nature_of_service',service_tax_number='$service_tax_number',period_service_tax_return='$date_service_tax_return',period_service_tax_return_to='$date_service_tax_return_to',period_quarter_q3_q1='$period_quarter_q3_q1',billing_done='$billing_done',billing_done_remark='$billing_done_remark',bill_no='$bill_no',amount='$amount',amount_received='$amount_received',amount_received_remark='$amount_received_remark',service_tax_paid='$service_tax_paid',service_tax_paid_remark='$service_tax_paid_remark',set_off='$set_off',set_off_remark='$set_off_remark',rd_advance_service_tax_paid='$rd_advance_service_tax_paid',advance_service_tax_paid_yes='$advance_service_tax_paid_yes',rd_previous_set_off_balance='$rd_previous_set_off_balance',previous_set_off_balance_yes='$previous_set_off_balance_yes',any_other_information='$any_other_information',prepared_by='$prepared_by',work_done_by='$work_done_by' where str_no='$str_no'";

 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Service Tax Return Update Successfully";
   $this->forms_token('service_tax_return','str_no',$str_no,$token_no);
 }

} 
///////////////////////////////////Code For Add Excise Tax Registration//////////////////////
public function add_excise_registration($er_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$election_card_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$other_owned_r,$txt_other_owned_r,$electricity_bill_rented_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$pan_of_premisis,$vat_registration,
$txt_vat_registration,$iec_registration,$txt_iec_registration,$name_of_bank,$branch,$account_number,$micr_code,$type_of_registration,$request_letter,$photo,$partnership_deed,$memorandum_and_articles_of_association,$profession_tax_no,$profession_tax_no_text,$prepared_by,$work_done_by,$cust_code,$year,$pan_number)
{


if ($er_no!='' && $date!='' && $token_no!='' && $name_of_the_firm!='' && $constitution!='' && $name_of_authorized_signatory!='' && $address_of_business_place1!='')
{ 
$date1=$this->dateconvert($date);
$date_commencement=$this->dateconvert($date_of_commencement);

$sq = "insert into excise_registration values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$constitution','$name_of_authorized_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pin_code','$electricity_bill_owned_b','$muncipal_tax_reciept_owned_b','$passport_owned_b','$driving_license_owned_b','$election_card_owned_b','$other_owned_b','$txt_other_owned_b','$electricity_bill_rented_b','$muncipal_tax_reciept_rented_b','$certificate_rented_b','$other_rented_b','$txt_other_rented_b','$electricity_bill_owned_r','$muncipal_tax_reciept_owned_r','$passport_owned_r','$driving_license_owned_r','$election_card_owned_r','$other_owned_r','$txt_other_owned_r','$electricity_bill_rented_r','$muncipal_tax_reciept_rented_r','$certificate_rented_r','$other_rented_r','$txt_other_rented_r','$date_commencement','$estimated_charges','$shop_act_license','$grampanchayat_noc','$pan','$pan_of_premisis','$vat_registration','$txt_vat_registration','$iec_registration','$txt_iec_registration','$name_of_bank','$branch','$account_number','$micr_code','$type_of_registration','$request_letter','$photo','$partnership_deed','$memorandum_and_articles_of_association','$profession_tax_no','$profession_tax_no_text','$prepared_by','$work_done_by','$cust_code','$year','$pan_number','','')";

	$res = $this->query($sq);
	 if($res)
	 {
	   echo $_SESSION['form_code']." "."Record Of Excise registration Added Successfully";
	   $this->forms_token('excise_registration','er_no',$_SESSION['form_code'],$token_no);
	 }
}
else
	echo "Required Fields Can't Be Left Blank";

}
////////////////////////////////////////Code for Update Excise Tax Registaion////////////////////////
public function update_excise_registration($er_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$election_card_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$other_owned_r,$txt_other_owned_r,$electricity_bill_rented_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$pan_of_premisis,$vat_registration,
$txt_vat_registration,$iec_registration,$txt_iec_registration,$name_of_bank,$branch,$account_number,$micr_code,$type_of_registration,$request_letter,$photo,$partnership_deed,$memorandum_and_articles_of_association,$profession_tax_no,$profession_tax_no_text,$prepared_by,$work_done_by){

$date1=$this->dateconvert($date);
$date_commencement=$this->dateconvert($date_of_commencement);

$sq = "update excise_registration set er_no='$er_no',date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',constitution='$constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pin_code='$pin_code',electricity_bill_owned_b='$electricity_bill_owned_b',muncipal_tax_reciept_owned_b='$muncipal_tax_reciept_owned_b',passport_owned_b='$passport_owned_b',driving_license_owned_b='$driving_license_owned_b',election_card_owned_b='$election_card_owned_b',other_owned_b='$other_owned_b',txt_other_owned_b='$txt_other_owned_b',electricity_bill_rented_b='$electricity_bill_rented_b',muncipal_tax_reciept_rented_b='$muncipal_tax_reciept_rented_b',certificate_rented_b='$certificate_rented_b',other_rented_b='$other_rented_b',txt_other_rented_b='$txt_other_rented_b',electricity_bill_owned_r='$electricity_bill_owned_r',muncipal_tax_reciept_owned_r='$muncipal_tax_reciept_owned_r',passport_owned_r='$passport_owned_r',driving_license_owned_r='$driving_license_owned_r',election_card_owned_r='$election_card_owned_r',other_owned_r='$other_owned_r',txt_other_owned_r='$txt_other_owned_r',electricity_bill_rented_r='$electricity_bill_rented_r',muncipal_tax_reciept_rented_r='$muncipal_tax_reciept_rented_r',certificate_rented_r='$certificate_rented_r',other_rented_r='$other_rented_r',txt_other_rented_r='$txt_other_rented_r',date_of_commencement='$date_commencement',estimated_charges='$estimated_charges',shop_act_license='$shop_act_license',grampanchayat_noc='$grampanchayat_noc',pan='$pan',pan_of_premisis='$pan_of_premisis',vat_registration='$vat_registration',txt_vat_registration='$txt_vat_registration',iec_registration='$iec_registration',txt_iec_registration='$txt_iec_registration',name_of_bank='$name_of_bank',branch='$branch',account_number='$account_number',micr_code='$micr_code',type_of_registration='$type_of_registration',request_letter='$request_letter',photo='$photo',partnership_deed='$partnership_deed',memorandum_and_articles_of_association='$memorandum_and_articles_of_association',profession_tax_no='$profession_tax_no',profession_tax_no_text='$profession_tax_no_text',prepared_by='$prepared_by',work_done_by='$work_done_by' where er_no='$er_no'";


$res = $this->query($sq);
 
if($res)
 {
   echo "Record Of Excise Registration updated Successfully";
   	   $this->forms_token('excise_registration','er_no',$er_no,$token_no);

 }
 
}
//////////////////////////////////////////////////Code For Add Vat Cst Registration//////////////////////////////
public function add_vat_cst_registration($vct_no,$date,$token_no,$name_of_the_firm,$penalty,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$other_owned_r,$txt_other_owned_r,$electricity_bill_rented_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$pan_number,$pan_of_premisis,$premisis_pan_number,$additional_place_of_business,$place_name,$name_of_bank,$branch,$account_number,$micr_code,$type_of_registration,$exceeding_turnover,$sale_purchase_bill,$photo,$partnership_deed,$memorandum_and_articles_of_association,$profession_tax_no,$prepared_by,$work_done_by,$type_of_constitution,$status_of_signatory,$sr_no,$date_of_sale,$bill_no,$name_and_address_of_vender,$commodity,$amount,$sr_number,$date_of_purchase,$bill_number,$name_and_address_of_vender_purchase,$rc_no,$commodity_purchase,$comosition,$amount_purchase,$comosition_payble,$chnage_in_constitution,$cmb_chnage_in_constitution,$part_transfer_of_business,$cmb_part_transfer_of_business,$full_transfer_of_business,$cmb_full_transfer_of_business,$voluntary_registration,$name_of_introducing_dealer,$tin_of_introducing_dealer_under_act,$date_of_effect_which,$exceeding_turnover_limit,$main_nature,$part_nature,$cust_code,$year,$owner_no_objection_certificate_business_place,$owner_no_objection_certificate_address_place,$chnage_in_constitution_with_effect_from,$chnage_in_constitution_rc_no,$part_transfer_of_business_tin,$part_transfer_of_business_with_effect_from,$full_transfer_of_business_with_effect,$full_transfer_of_business_tin)
{

if ($vct_no!='' && $date!='' && $token_no!='' && $name_of_the_firm!='' && $constitution!='' && $name_of_authorized_signatory!='' && $address_of_business_place1!='')
{ 

$date1=$this->dateconvert($date);
$date2=$this->dateconvert($date_of_commencement);
$date3=$this->dateconvert($date_of_effect_which);

$sq = "insert into vat_cst_registration values('$_SESSION[form_code]', '$date1', '$token_no', '$name_of_the_firm', '$penalty', '$constitution', '$name_of_authorized_signatory', '$address_of_business_place1', '$address_of_business_place2', '$address_of_business_place3', '$address_of_business_place4', '$city', '$state', '$pin_code', '$electricity_bill_owned_b', '$muncipal_tax_reciept_owned_b', '$passport_owned_b', '$driving_license_owned_b', '$other_owned_b', '$txt_other_owned_b', '$electricity_bill_rented_b', '$muncipal_tax_reciept_rented_b', '$certificate_rented_b', '$other_rented_b', '$txt_other_rented_b', '$electricity_bill_owned_r', '$muncipal_tax_reciept_owned_r', '$passport_owned_r', '$driving_license_owned_r', '$election_card_owned_r', '$other_owned_r', '$txt_other_owned_r', '$electricity_bill_rented_r', '$muncipal_tax_reciept_rented_r', '$certificate_rented_r', '$other_rented_r', '$txt_other_rented_r', '$date2', '$estimated_charges','$shop_act_license', '$grampanchayat_noc', '$pan', '$pan_number', '$pan_of_premisis', '$premisis_pan_number', '$additional_place_of_business', '$place_name', '$name_of_bank', '$branch', '$account_number', '$micr_code', '$type_of_registration', '$exceeding_turnover', '$sale_purchase_bill', '$photo', '$partnership_deed', '$memorandum_and_articles_of_association', '$profession_tax_no', '$prepared_by', '$work_done_by', '$type_of_constitution', '$status_of_signatory', '$comosition', '$comosition_payble', '$chnage_in_constitution', '$cmb_chnage_in_constitution', '$part_transfer_of_business', '$cmb_part_transfer_of_business', '$full_transfer_of_business', '$cmb_full_transfer_of_business', '$voluntary_registration', '$name_of_introducing_dealer', '$tin_of_introducing_dealer_under_act', '$date3', '$exceeding_turnover_limit', '$main_nature', '$part_nature', '$cust_code', '$year', '', '','$owner_no_objection_certificate_business_place','$owner_no_objection_certificate_address_place','$chnage_in_constitution_with_effect_from','$chnage_in_constitution_rc_no','$part_transfer_of_business_tin','$part_transfer_of_business_with_effect_from','$full_transfer_of_business_with_effect','$full_transfer_of_business_tin')";

	    $count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]=='')
			{
				 echo "Required fields can not be left blank *";
				 exit(0); 
			}
		}
		$count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]!='')
			{
				
				
		//$date4=$this->display_date($date_of_sale[$s]);
		
 $sq1 = mysql_query("insert into vat_cst_sales values('$_SESSION[form_code]','$sr_no[$s]','$date_of_sale[$s]','$bill_no[$s]','$name_and_address_of_vender[$s]','$commodity[$s]','$amount[$s]')");          
				
			}
		}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $count1 = sizeof($sr_number);
		for($i=0;$i<$count1;$i++)
		{
			if($sr_number[$i]=='')
			{
				 echo "Required fields can not be left blank **";
				 exit(0); 
			}
		}
		
		$count1 = sizeof($sr_number);
		for($i=0;$i<$count1;$i++)
		{
			if($sr_number[$i]!='')
			{
								
		//$date5=$this->display_date($date_of_purchase[$i]);

  $sq2 = mysql_query("insert into vat_cst_purchase values('$_SESSION[form_code]', '$sr_number[$i]', '$date_of_purchase[$i]', '$bill_number[$i]', '$name_and_address_of_vender_purchase[$i]', '$rc_no[$i]', '$commodity_purchase[$i]', '$amount_purchase[$i]')"); 
  
 

			}
		}


	$res = $this->query($sq);
	 if($res)
	 {
	   echo $_SESSION['form_code']." "."Record Of Vat & Cst registration Added Successfully";
	   $this->forms_token('vat_cst_registration','vct_no',$_SESSION['form_code'],$token_no);

	 }
}
else
	echo "Required Fields Can't Be Left Blank";

}

///////////////////////////////////////////////////////Code For Update VatCst Registration//////////////////////////////////
public function update_vat_cst_registration($vct_no,$date,$token_no,$name_of_the_firm,$penalty,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$other_owned_r,$txt_other_owned_r,$electricity_bill_rented_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$pan_number,$pan_of_premisis,$premisis_pan_number,$additional_place_of_business,$place_name,$name_of_bank,$branch,$account_number,$micr_code,$type_of_registration,$exceeding_turnover,$sale_purchase_bill,$photo,$partnership_deed,$memorandum_and_articles_of_association,$profession_tax_no,$prepared_by,$work_done_by,$type_of_constitution,$status_of_signatory,$sr_no,$date_of_sale,$bill_no,$name_and_address_of_vender,$commodity,$amount,$sr_number,$date_of_purchase,$bill_number,$name_and_address_of_vender_purchase,$rc_no,$commodity_purchase,$comosition,$amount_purchase,$comosition_payble,$chnage_in_constitution,$cmb_chnage_in_constitution,$part_transfer_of_business,$cmb_part_transfer_of_business,$full_transfer_of_business,$cmb_full_transfer_of_business,$voluntary_registration,$name_of_introducing_dealer,$tin_of_introducing_dealer_under_act,$date_of_effect_which,$exceeding_turnover_limit,$main_nature,$part_nature,$owner_no_objection_certificate_business_place,$owner_no_objection_certificate_address_place,$chnage_in_constitution_with_effect_from,$chnage_in_constitution_rc_no,$part_transfer_of_business_tin,$part_transfer_of_business_with_effect_from,$full_transfer_of_business_with_effect,$full_transfer_of_business_tin)
{
$date1=$this->dateconvert($date);
$date2=$this->dateconvert($date_of_commencement);
$date3=$this->dateconvert($date_of_effect_which);

$sq = "update vat_cst_registration set vct_no='$vct_no',date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',penalty='$penalty',constitution='$constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pin_code='$pin_code',electricity_bill_owned_b='$electricity_bill_owned_b',muncipal_tax_reciept_owned_b='$muncipal_tax_reciept_owned_b',passport_owned_b='$passport_owned_b',driving_license_owned_b='$driving_license_owned_b',other_owned_b='$other_owned_b',txt_other_owned_b='$txt_other_owned_b',electricity_bill_rented_b='$electricity_bill_rented_b',muncipal_tax_reciept_rented_b='$muncipal_tax_reciept_rented_b',certificate_rented_b='$certificate_rented_b',other_rented_b='$other_rented_b',txt_other_rented_b='$txt_other_rented_b',electricity_bill_owned_r='$electricity_bill_owned_r',muncipal_tax_reciept_owned_r='$muncipal_tax_reciept_owned_r',passport_owned_r='$passport_owned_r',driving_license_owned_r='$driving_license_owned_r',election_card_owned_r='$election_card_owned_r',other_owned_r='$other_owned_r',txt_other_owned_r='$txt_other_owned_r',electricity_bill_rented_r='$electricity_bill_rented_r',muncipal_tax_reciept_rented_r='$muncipal_tax_reciept_rented_r',certificate_rented_r='$certificate_rented_r',other_rented_r='$other_rented_r',txt_other_rented_r='$txt_other_rented_r',date_of_commencement='$date2',estimated_charges='$estimated_charges',shop_act_license='$shop_act_license',grampanchayat_noc='$grampanchayat_noc',pan='$pan',pan_number='$pan_number',pan_of_premisis='$pan_of_premisis',premisis_pan_number='$premisis_pan_number',additional_place_of_business='$additional_place_of_business',place_name='$place_name',name_of_bank='$name_of_bank',branch='$branch',account_number='$account_number',micr_code='$micr_code',type_of_registration='$type_of_registration',exceeding_turnover='$exceeding_turnover',sale_purchase_bill='$sale_purchase_bill',photo='$photo',partnership_deed='$partnership_deed',memorandum_and_articles_of_association='$memorandum_and_articles_of_association',profession_tax_no='$profession_tax_no',prepared_by='$prepared_by',work_done_by='$work_done_by',type_of_constitution='$type_of_constitution',status_of_signatory='$status_of_signatory',comosition='$comosition', comosition_payble='$comosition_payble',chnage_in_constitution='$chnage_in_constitution',cmb_chnage_in_constitution='$cmb_chnage_in_constitution',part_transfer_of_business='$part_transfer_of_business',cmb_part_transfer_of_business='$cmb_part_transfer_of_business',full_transfer_of_business='$full_transfer_of_business',cmb_full_transfer_of_business='$cmb_full_transfer_of_business',voluntary_registration='$voluntary_registration',name_of_introducing_dealer='$name_of_introducing_dealer',tin_of_introducing_dealer_under_act='$tin_of_introducing_dealer_under_act',date_of_effect_which='$date3',exceeding_turnover_limit='$exceeding_turnover_limit',main_nature='$main_nature',part_nature='$part_nature',owner_no_objection_certificate_business_place='$owner_no_objection_certificate_business_place',owner_no_objection_certificate_address_place='$owner_no_objection_certificate_address_place',chnage_in_constitution_with_effect_from='$chnage_in_constitution_with_effect_from',chnage_in_constitution_rc_no='$chnage_in_constitution_rc_no',part_transfer_of_business_tin='$part_transfer_of_business_tin',part_transfer_of_business_with_effect_from='$part_transfer_of_business_with_effect_from',full_transfer_of_business_with_effect='$full_transfer_of_business_with_effect',full_transfer_of_business_tin='$full_transfer_of_business_tin' where vct_no='$vct_no'";

        $count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]=='' )
			{
				 echo "Required fields can not be left blank";
				 exit(0); 
			}
		}
		$count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]!='')
			{
			
			//$date4=$this->display_date($date_of_sale[$s]);	
				
 $sq1 = mysql_query("update vat_cst_sales set date_of_sale='$date_of_sale[$s]',bill_no='$bill_no[$s]',name_and_address_of_the_vender='$name_and_address_of_vender[$s]',commodity='$commodity[$s]',amount='$amount[$s]' where vct_no='$vct_no' and sr_no='$sr_no[$s]'");          
				
			}
		}
		
		
		  $count1 = sizeof($sr_number);
		for($i=0;$i<$count1;$i++)
		{
			if($sr_number[$i]=='')
			{
				 echo "Required fields can not be left blank **";
				 exit(0); 
			}
		}
		
		$count1 = sizeof($sr_number);
		for($i=0;$i<$count1;$i++)
		{
			if($sr_number[$i]!='')
			{
								
		//$date5=$this->display_date($date_of_purchase[$i]);

  $sq2 = mysql_query("update vat_cst_purchase set date_of_purchase='$date_of_purchase[$i]', bill_no='$bill_number[$i]', name_and_address_of_vender='$name_and_address_of_vender_purchase[$i]', rc_no='$rc_no[$i]', commodity='$commodity_purchase[$i]', amount='$amount_purchase[$i]' where vct_no='$vct_no' and sr_no='$sr_number[$i]'"); 
  
 

			}
		}

		
$res = $this->query($sq);
 
if($res)
 {
   echo "Record Of Vat & Cst registration Updated Successfully";
	$this->forms_token('vat_cst_registration','vct_no',$vct_no,$token_no);

 }
 
}
//////////////////////////////////////////////Code for add vat cst address chnage/////////////////////////////////////////////
public function add_vat_cst_address_change($vcac_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$old_address_of_business_place1,$old_address_of_business_place2,$old_address_of_business_place3,$old_address_of_business_place4,$old_city,$old_pincode,$old_state,$new_address_of_business_place1,$new_address_of_business_place2,$new_address_of_business_place3,$new_address_of_business_place4,$new_city,$new_pincode,$new_state,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$pan,$pan_number,$shop_act_license,$letter,$estimated_charges,$prepared_by,$work_done_by,$pan_no,$financial_year,$cust_code,$vat_tin,$amount_recived,$balance_amount,$remaining_amount,$shop_act_lic,$noc)
{

  $date1=$this->dateconvert($date);

if ($vcac_no!='' && $date!='' && $token_no!='' && $name_of_the_firm!='' && $constitution!='' && $name_of_authorized_signatory!='' && $old_address_of_business_place1!='' && $new_address_of_business_place1!='' && $old_city!=''&& $old_pincode!=''&& $old_state!=''&& $new_city!=''&& $new_pincode!=''&& $new_state!='')
{ 
$sq = "insert into vat_cst_address_change values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$constitution','$name_of_authorized_signatory','$old_address_of_business_place1','$old_address_of_business_place2','$old_address_of_business_place3','$old_address_of_business_place4','$old_city','$old_pincode','$old_state','$new_address_of_business_place1','$new_address_of_business_place2','$new_address_of_business_place3','$new_address_of_business_place4','$new_city','$new_pincode','$new_state','$electricity_bill_owned_b','$muncipal_tax_reciept_owned_b','$other_owned_b','$txt_other_owned_b','$electricity_bill_rented_b','$muncipal_tax_reciept_rented_b','$certificate_rented_b','$other_rented_b','$txt_other_rented_b','$pan','$pan_number','$shop_act_license','$letter','$estimated_charges','$prepared_by','$work_done_by','$pan_no','$financial_year','$cust_code','$vat_tin','$amount_recived','$balance_amount','$remaining_amount','$shop_act_lic','$noc','','')";

	$res = $this->query($sq);
	 if($res)
	 {
	   echo $_SESSION['form_code']." "."Record Of VAT CST Address registration Added Successfully";
	 }
	  $this->forms_token('vat_cst_address_change','vcac_no',$_SESSION['form_code'],$token_no);
}
else
	echo "Required Fields Can't Be Left Blank";
}


////////////////////////////////////////////////////Code For Update vat cst address chnage///////////////////////////////////////
public function update_vat_cst_address_change($vcac_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$old_address_of_business_place1,$old_address_of_business_place2,$old_address_of_business_place3,$old_address_of_business_place4,$old_city,$old_pincode,$old_state,$new_address_of_business_place1,$new_address_of_business_place2,$new_address_of_business_place3,$new_address_of_business_place4,$new_city,$new_pincode,$new_state,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$pan,$pan_number,$shop_act_license,$letter,$estimated_charges,$prepared_by,$work_done_by,$pan_no,$financial_year,$cust_code,$vat_tin,$amount_recived,$balance_amount,$remaining_amount,$shop_act_lic,$noc)
{
  $date1=$this->dateconvert($date);

$sq = "update vat_cst_address_change set vcac_no='$vcac_no',date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',constitution='$constitution',name_of_authorized_signatory='$name_of_authorized_signatory',old_address_of_business_place1='$old_address_of_business_place1',old_address_of_business_place2='$old_address_of_business_place2',old_address_of_business_place3='$old_address_of_business_place3',old_address_of_business_place4='$old_address_of_business_place4',old_city='$old_city',old_pincode='$old_pincode',old_state='$old_state',new_address_of_business_place1='$new_address_of_business_place1',new_address_of_business_place2='$new_address_of_business_place2',new_address_of_business_place3='$new_address_of_business_place3',new_address_of_business_place4='$new_address_of_business_place4',new_city='$new_city',new_pincode='$new_pincode',new_state='$new_state',electricity_bill_owned_b='$electricity_bill_owned_b',muncipal_tax_reciept_owned_b='$muncipal_tax_reciept_owned_b',other_owned_b='$other_owned_b',txt_other_owned_b='$txt_other_owned_b',electricity_bill_rented_b='$electricity_bill_rented_b',muncipal_tax_reciept_rented_b='$muncipal_tax_reciept_rented_b',certificate_rented_b='$certificate_rented_b',other_rented_b='$other_rented_b',txt_other_rented_b='$txt_other_rented_b',pan='$pan',pan_number='$pan_number',shop_act_license='$shop_act_license',letter='$letter',estimated_charges='$estimated_charges',prepared_by='$prepared_by',work_done_by='$work_done_by',pan_no='$pan_no',year='$financial_year',cust_code='$cust_code',vat_tin='$vat_tin',amount_recived='$amount_recived',balance_amount='$balance_amount',remaining_amount='$remaining_amount',shop_act_lic='$shop_act_lic',noc='$noc' where vcac_no='$vcac_no'";


$res = $this->query($sq);
 
if($res)
 {
   echo "Record Of VAT CST Address Registration updated Successfully";
   $this->forms_token('vat_cst_address_change','vcac_no',$vcac_no,$token_no);
 }
 
 
}
/////////////////////////////////////Code for Add Vat cst cancelation//////////////////////////////////
public function add_vat_cst_cancellation($vcc_no,$date,$token_no,$name_firm,$radio_constitution,$name_authorised_signatory,$address_firm1,$address_firm2,$address_firm3,$address_firm4,$city,$state,$pincode,$letterhead_stamp,$cancellation_shop_license,$original_vat_cst_certi,$diss_partnership_firm,$last_return_challan,$form103,$estimated_charges,$prepared_by,$work_done_by,$pan_no,$cust_code,$year)
{
  $date1=$this->dateconvert($date);

$time=time();
 if($vcc_no!='' && $date!='' && $token_no!='select' && $name_firm!='' && $radio_constitution!='' && $name_authorised_signatory!='' && $address_firm1!='')
 {
 $sq = "insert into vat_cst_cancellation values('$_SESSION[form_code]','$date1','$token_no','$name_firm','$radio_constitution','$name_authorised_signatory','$address_firm1','$address_firm2','$address_firm3','$address_firm4','$city','$state','$pincode','$letterhead_stamp','$cancellation_shop_license','$original_vat_cst_certi','$diss_partnership_firm','$last_return_challan','$form103','$estimated_charges','$prepared_by','$work_done_by','$time','$cust_code','$year','','','$pan_no')";

 $res = $this->query($sq);
 
 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of VAT & CST Cancellation Save Successfully";
   $this->forms_token('vat_cst_cancellation','vcc_no',$_SESSION['form_code'],$token_no);   
 }
 }
  else
  { 
  echo "Required Field Can't Be Left Blank";
  }
}

///////////////////////////////////////////Code For Update Vat cst cancellation////////////////////////
public function update_vat_cst_cancellation($vcc_no,$date,$token_no,$name_firm,$radio_constitution,$name_authorised_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$letterhead_stamp,$cancellation_shop_license,$original_vat_cst_certi,$diss_partnership_firm,$last_return_challan,$form103,$estimated_charges,$prepared_by,$work_done_by)
{
  $date1=$this->dateconvert($date);

 $sq = "update vat_cst_cancellation set date='$date1',token_no='$token_no',name_firm='$name_firm',radio_constitution='$radio_constitution',name_authorised_signatory='$name_authorised_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pincode='$pincode',letterhead_stamp='$letterhead_stamp',cancellation_shop_license='$cancellation_shop_license',original_vat_cst_certi='$original_vat_cst_certi',diss_partnership_firm='$diss_partnership_firm',last_return_challan='$last_return_challan',form103='$form103',estimated_charges='$estimated_charges',prepared_by='$prepared_by',work_done_by='$work_done_by' where vcc_no='$vcc_no'";

 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of VAT & CST Cancellation Update Successfully";
   $this->forms_token('vat_cst_cancellation','vcc_no',$vcc_no,$token_no);   
 }
 
}

///////////////////////////////////////////////Code For Add Vat clearance certficate//////////////////////////////////
public function add_vat_cst_clearence_certificate($vccc_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$period_clearance_certi_start,$period_clearance_certi_end,$vat_cst_return_challan,$vat_paid_challan,$profession_tax_challan,$vast_clearance_certificate,$txt_vast_clearance_certificate,$estimated_charges,$prepared_by,$work_done_by,$pan_no,$financial_year,$cust_code,$amount_recived,$balance_amount,$remaining_amount,$fees)
{

  $date1=$this->dateconvert($date);
  $date2=$this->dateconvert($period_clearance_certi_start);
  $date3=$this->dateconvert($period_clearance_certi_end);

$time=time();
if ($vccc_no!='' && $date!='' && $token_no!='' && $name_of_the_firm!='' && $constitution!='' && $name_of_authorized_signatory!='')
{	
$sq = "insert into vat_cst_clearence_certificate values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$constitution','$name_of_authorized_signatory','$fees','$amount_recived','$balance_amount','$remaining_amount','$date2','$date3','$vat_cst_return_challan','$vat_paid_challan','$profession_tax_challan','$vast_clearance_certificate','$txt_vast_clearance_certificate','$estimated_charges','$prepared_by','$work_done_by','$cust_code'
,'$financial_year','','','$pan_no','$time')";
$res = $this->query($sq);

 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of VAT & CST Clearance Certificate Added Successfully";
   $this->forms_token('vat_cst_clearence_certificate','vccc_no',$_SESSION['form_code'],$token_no);
 }
 }
else
	echo "Required Fields Can't Be Left Blank";
 

}
/////////////////////////////////Code for Update Vat Clearance Certificate////////////////////////////////////
public function update_vat_cst_clearence_certificate($vccc_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$period_clearance_certi_start,$period_clearance_certi_end,$vat_cst_return_challan,$vat_paid_challan,$profession_tax_challan,$vast_clearance_certificate,$txt_vast_clearance_certificate,$estimated_charges,$prepared_by,$work_done_by,$pan_no,$financial_year,$cust_code,$amount_recived,$balance_amount,$remaining_amount,$fess)
{
if ($vccc_no!='' && $date!='' && $token_no!='' && $name_of_the_firm!='' && $constitution!='' && $name_of_authorized_signatory!='')
{	
    $date1=$this->dateconvert($date);
	$date2=$this->dateconvert($period_clearance_certi_start);

	$date3=$this->dateconvert($period_clearance_certi_end);
	
$sq = "update vat_cst_clearence_certificate set vccc_no='$vccc_no',date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',constitution='$constitution',name_of_authorized_signatory='$name_of_authorized_signatory',period_clearance_certi_start='$date2',period_clearance_certi_end='$date3',vat_cst_return_challan='$vat_cst_return_challan',vat_paid_challan='$vat_paid_challan',profession_tax_challan='$profession_tax_challan',vast_clearance_certificate='$vast_clearance_certificate',txt_vast_clearance_certificate='$txt_vast_clearance_certificate',estimated_charges='$estimated_charges',prepared_by='$prepared_by',work_done_by='$work_done_by',pan_no='$pan_no',year='$financial_year',cust_code='$cust_code',amount_recived='$amount_recived',balance_amount='$balance_amount',remaining_amount='$remaining_amount',fees='$fess' where vccc_no='$vccc_no'";

 $res = $this->query($sq);

 if($res)
 {
   echo "Record Of VAT & CST Clearance Certificate Updated Successfully";
    $this->forms_token('vat_cst_clearence_certificate','vccc_no',$vccc_no,$token_no);
 }
 }
else
	echo "Required Fields Can't Be Left Blank";
}

/////////////////////////////Code For add vat assesment///////////////////////////////////
public function add_vat_assessment($va_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$period1,$period2,$compute_vat_cst,$compute_vat_cst_amount,$put_flag_tag_asset_purchases_sales,$estimated_charges,$rd_are_there_any_extra_ordinary_acti,$are_there_any_extra_ordinary_acti_text,$rd_is_there_any_asset_sales,$is_there_any_asset_sales_text,$rd_whether_any_deposit,$rd_letter_authority_form709,$rd_profession_tax_paid_challan,$rd_copy_balace_sheet,$any_other_information,$bill_no,$bill_date,$amount,$prepared_by,$work_done_by,$challan_of_rs_2500,$pan_no,$financial_year,$cust_code,$c_form,$h_form,$export_sales_bils,$vat_applicable,$vat_audit_report_submidtted,$signed_vat_audit_report,$vat_cst_returns_revised,$j1_j2_returns_revised,$vat_challans_include_tds_certificates,$purchase_order,$cancelled_cheque,$suppliers_ledger_account,$payment_pending_from_client,$labour_bills,$scrap_sale,$scrap_sale_bill,$tds_on_scrap_sale,$balance_amount,$scrap_amount,$tds_scrap_amount)
{

if($va_no!='' && $date!='' && $token_no!='select' && $name_of_the_firm!='' && $rd_constitution!='' && $name_of_authorized_signatory!='' && $address_of_business_place1!='')
 {
 $date1=$this->dateconvert($date);
 $date2=$this->dateconvert($period1);
 $date3=$this->dateconvert($period2);
 $date4=$this->dateconvert($bill_date);
 
 $sq = "insert into vat_assessment values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$rd_constitution','$name_of_authorized_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pincode','$date2','$date3','$compute_vat_cst','$compute_vat_cst_amount','$put_flag_tag_asset_purchases_sales','$estimated_charges','$rd_are_there_any_extra_ordinary_acti','$are_there_any_extra_ordinary_acti_text','$rd_is_there_any_asset_sales','$is_there_any_asset_sales_text','$rd_whether_any_deposit','$rd_letter_authority_form709','$rd_profession_tax_paid_challan','$rd_copy_balace_sheet','$any_other_information','$bill_no','$date4','$amount','$prepared_by','$work_done_by','$challan_of_rs_2500','$pan_no','$financial_year','$cust_code', '$c_form','$h_form','$export_sales_bils','$vat_applicable','$vat_audit_report_submidtted','$signed_vat_audit_report','$vat_cst_returns_revised','$j1_j2_returns_revised','$vat_challans_include_tds_certificates','$purchase_order','$cancelled_cheque','$suppliers_ledger_account','$payment_pending_from_client','$labour_bills','$scrap_sale','$scrap_sale_bill',
 '$tds_on_scrap_sale','$balance_amount','$scrap_amount','$tds_scrap_amount','','')";

 $res = $this->query($sq);
 
 if($res)
  {
   echo $_SESSION['form_code']." "."Record Of VAT Assessment Added Successfully";
      $this->forms_token('vat_assessment','va_no',$_SESSION['form_code'],$token_no);

   }
 }
 else {echo "Required Field Can't Be Left Blank" ;}
}

//////////////////////////////////////////Code For Update Vat Assesment///////////////////////////////////////////
public function update_vat_assessment($va_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$period1,$period2,$compute_vat_cst,$compute_vat_cst_amount,$put_flag_tag_asset_purchases_sales,$estimated_charges,$rd_are_there_any_extra_ordinary_acti,$are_there_any_extra_ordinary_acti_text,$rd_is_there_any_asset_sales,$is_there_any_asset_sales_text,$rd_whether_any_deposit,$rd_letter_authority_form709,$rd_profession_tax_paid_challan,$rd_copy_balace_sheet,$any_other_information,$bill_no,$bill_date,$amount,$prepared_by,$work_done_by,$challan_of_rs_2500,$pan_no,$financial_year,$cust_code,$c_form,$h_form,$export_sales_bils,$vat_applicable,$vat_audit_report_submidtted,$signed_vat_audit_report,$vat_cst_returns_revised,$j1_j2_returns_revised,$vat_challans_include_tds_certificates,$purchase_order,$cancelled_cheque,$suppliers_ledger_account,$payment_pending_from_client,$labour_bills,$scrap_sale,$scrap_sale_bill,$tds_on_scrap_sale,$balance_amount,$scrap_amount,$tds_scrap_amount)
{
 $date1=$this->dateconvert($date);
 $date2=$this->dateconvert($period1);
 $date3=$this->dateconvert($period2);
 $date4=$this->dateconvert($bill_date);
 
 $sq = "update vat_assessment set date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',rd_constitution='$rd_constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pincode='$pincode',period1='$date2',period2='$date3',compute_vat_cst='$compute_vat_cst',compute_vat_cst_amount='$compute_vat_cst_amount',put_flag_tag_asset_purchases_sales='$put_flag_tag_asset_purchases_sales',estimated_charges='$estimated_charges',rd_are_there_any_extra_ordinary_acti='$rd_are_there_any_extra_ordinary_acti',are_there_any_extra_ordinary_acti_text='$are_there_any_extra_ordinary_acti_text',rd_is_there_any_asset_sales='$rd_is_there_any_asset_sales',is_there_any_asset_sales_text='$is_there_any_asset_sales_text',rd_whether_any_deposit='$rd_whether_any_deposit',rd_letter_authority_form709='$rd_letter_authority_form709',rd_profession_tax_paid_challan='$rd_profession_tax_paid_challan',rd_copy_balace_sheet='$rd_copy_balace_sheet',any_other_information='$any_other_information',bill_no='$bill_no',bill_date='$date4',amount='$amount',prepared_by='$prepared_by',work_done_by='$work_done_by',challan_of_rs_2500='$challan_of_rs_2500',pan_number='$pan_no',year='$financial_year',cust_code='$cust_code',c_form='$c_form',h_form='$h_form',export_sales_bils='$export_sales_bils',vat_applicable='$vat_applicable' ,vat_audit_report_submidtted='$vat_audit_report_submidtted',signed_vat_audit_report='$signed_vat_audit_report',vat_cst_returns_revised='$vat_cst_returns_revised',j1_j2_returns_revised='$j1_j2_returns_revised',vat_challans_include_tds_certificates='$vat_challans_include_tds_certificates',purchase_order='$purchase_order',cancelled_cheque='$cancelled_cheque',suppliers_ledger_account='$suppliers_ledger_account',payment_pending_from_client='$payment_pending_from_client',labour_bills='$labour_bills',labour_bills='$scrap_sale',scrap_sale_bill='$scrap_sale_bill',tds_on_scrap_sale='$tds_on_scrap_sale',balance_amount='$balance_amount',scrap_amount='$scrap_amount',tds_scrap_amount='$tds_scrap_amount' where va_no='$va_no'";

 $res = $this->query($sq);
 
 if($res)
  {
   echo "Record Of VAT Assessment Update Successfully";
   }

}

///////////////////////////////////////////////////Code For Add C Form Register /////////////////////////////////////////////
public function add_c_form_register($cfr_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$financial_year,$cust_code,$cms_purchases_bill,$shown_vat_return_Not_revised_return,$vat_challan_paid,$estimated_charges,$prepared_by,$work_done_by,$cfr_no_for_cms,$name_of_issuing_dealer,$email,$cst_tin,$location_of_main_pob,$date_of_application,$mobile_no,$sr_no,$form_type,$name_of_the_form_accepting_dealer,$cst_rc,$period_of_transaction_from,$period_of_transaction_to,$total_no_transaction,$total_value_of_transaction_including_tax,$description_of_goods,$email_id,$mob_no)
{
 if($cfr_no!='' && $date!='' && $token_no!='select' && $name_of_the_firm!='' && $rd_constitution!='' && $name_of_authorized_signatory!='' && $address_of_business_place1!='' && $cfr_no_for_cms!='' && $name_of_issuing_dealer!='' && $email_id!='')
 {
 $date1=$this->dateconvert($date);
 if($date_of_application=='')
   $date2='';
 else
   $date2=$this->dateconvert($date_of_application);
   
     
 $sq = "insert into c_form_register values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$rd_constitution','$name_of_authorized_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pincode','$pan_no','$financial_year','$cust_code', '$cms_purchases_bill','$shown_vat_return_Not_revised_return','$vat_challan_paid','$estimated_charges','$prepared_by','$work_done_by','','')";

        $count = sizeof($sr_no);
	
		$count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]!='')
			{
				
 $sq1 = mysql_query("insert into cms_purchase_bill values('$_SESSION[form_code]','$name_of_issuing_dealer','$email','$cst_tin','$location_of_main_pob','$period_of_transaction_from','$mobile_no')");          
	
   			
		$sq2 = mysql_query("insert into cms_purchase_bill_lines values ('$_SESSION[form_code]','$sr_no[$s]','$form_type[$s]', '$name_of_the_form_accepting_dealer[$s]','$cst_rc[$s]','$period_of_transaction_from[$s]','$period_of_transaction_to[$s]','$total_no_transaction[$s]','$total_value_of_transaction_including_tax[$s]','$description_of_goods[$s]','$email_id[$s]','$mob_no[$s]')");
			}
		}
 
 
 $res = $this->query($sq);
 
 if($res)
 {

   echo $_SESSION['form_code']." "."Record Of C Form Register Save Successfully";
      $this->forms_token('c_form_register','cfr_no',$_SESSION['form_code'],$token_no);

 }
 }
 else{echo "Required Field Can't Be Left Blank";}
}


/////////////////////////////////////Code For Update C Form Register///////////////////////////////////////////////////////
public function update_c_form_register($cfr_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$cms_purchases_bill,$shown_vat_return_Not_revised_return,$vat_challan_paid,$estimated_charges,$prepared_by,$work_done_by,$cfr_no_for_cms,$name_of_issuing_dealer,$email,$cst_tin,$location_of_main_pob,$date_of_application,$mobile_no,$sr_no,$form_type,$name_of_the_form_accepting_dealer,$cst_rc,$period_of_transaction_from,$period_of_transaction_to,$total_no_transaction,$total_value_of_transaction_including_tax,$description_of_goods,$email_id,$mob_no)
{

$date1=$this->dateconvert($date);
 
   
 $sq = "update c_form_register set date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',rd_constitution='$rd_constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pincode='$pincode',cms_purchases_bill='$cms_purchases_bill',shown_vat_return_Not_revised_return='$shown_vat_return_Not_revised_return',vat_challan_paid='$vat_challan_paid',estimated_charges='$estimated_charges',prepared_by='$prepared_by',work_done_by='$work_done_by' where cfr_no='$cfr_no'";

		$count = sizeof($sr_no);
		
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]!='')
			{
				
if($date_of_application=='')
   $date2='';
 else
   $date2=$this->dateconvert($date_of_application);
				
 $sq1 = mysql_query("update cms_purchase_bill set name_of_the_form_issuing_dealer='$name_of_issuing_dealer',email_id='$email',cst_tin_no='$cst_tin',location_of_main_pob='$location_of_main_pob',date_of_application='$date2',mob_no='$mobile_no' where cfr_no='$cfr_no_for_cms'"); 
 
 
				
		$sq2 = mysql_query("update cms_purchase_bill_lines set form_type='$form_type[$s]',name_of_the_form_accepting_dealer='$name_of_the_form_accepting_dealer[$s]', cst_rc='$cst_rc[$s]',period_of_transaction_from='$period_of_transaction_from[$s]',period_of_transaction_to='$period_of_transaction_to[$s]',total_no_transaction='$total_no_transaction[$s]',total_value_of_transaction_including_tax='$total_value_of_transaction_including_tax[$s]',description_of_goods='$description_of_goods[$s]',email_id='$email_id[$s]',mob_no='$mob_no[$s]' where cfr_no='$cfr_no_for_cms' and sr_no='$sr_no[$s]'");
			}
		}
		
  
 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of C Form Register Update Successfully";
         $this->forms_token('c_form_register','cfr_no',$cfr_no,$token_no);
 }

}
//////////////////////////////////////Code for add Luxuery tax registration///////////////////////////////
public function add_luxury_tax_registration($ltr_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$election_card_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_a,$muncipal_tax_reciept_owned_a,$passport_owned_a,$driving_license_owned_a,$election_card_owned_a,$other_owned_a,$txt_other_owned_a,$electricity_bill_rented_a,$muncipal_tax_reciept_rented_a,$certificate_rented_a,$other_rented_a,$txt_other_rented_a,$date_of_commencement,$estimated_charges,$rd_shop_act_license,$rd_grampanchayat_noc,$rd_pan_proprietor,$rd_pan_premises,$nature_busi_lodge,$nature_busi_num_room,$nature_busi_rent_per_day,$name_of_bank,$branch,$account_number,$micr_code,$rd_photo_signatory,$rd_partnership_deed,$rd_memorandum_and_articles_of_association,$prof_tax_num,$prepared_by,$work_done_by,$cust_code,$year,$pan_number)
{
 if($ltr_no!='' && $date!='' && $token_no!='select' && $name_of_the_firm!='' && $rd_constitution!='' && $name_of_authorized_signatory!='' && $address_of_business_place1!='')
 { 
 $date1=$this->dateconvert($date);
 $date_commencement=$this->dateconvert($date_of_commencement);
 $sq = "insert into luxury_tax_registration values('$_SESSION[form_code]', '$date1', '$token_no','$name_of_the_firm','$rd_constitution','$name_of_authorized_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pin_code','$electricity_bill_owned_b','$muncipal_tax_reciept_owned_b','$passport_owned_b','$driving_license_owned_b','$election_card_owned_b','$other_owned_b','$txt_other_owned_b','$electricity_bill_rented_b','$muncipal_tax_reciept_rented_b','$certificate_rented_b','$other_rented_b','$txt_other_rented_b','$electricity_bill_owned_a','$muncipal_tax_reciept_owned_a','$passport_owned_a','$driving_license_owned_a','$election_card_owned_a','$other_owned_a','$txt_other_owned_a','$electricity_bill_rented_a','$muncipal_tax_reciept_rented_a','$certificate_rented_a','$other_rented_a','$txt_other_rented_a','$date_commencement','$estimated_charges','$rd_shop_act_license','$rd_grampanchayat_noc','$rd_pan_proprietor','$rd_pan_premises','$nature_busi_lodge','$nature_busi_num_room','$nature_busi_rent_per_day','$name_of_bank','$branch','$account_number','$micr_code','$rd_photo_signatory','$rd_partnership_deed','$rd_memorandum_and_articles_of_association','$prof_tax_num','$prepared_by','$work_done_by','$cust_code','$year','$pan_number','','')";

 $res = $this->query($sq);
 
 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of Luxury Tax Register Save Successfully";
   $this->forms_token('luxury_tax_registration','ltr_no',$_SESSION['form_code'],$token_no);

 }
}
 else{echo "Required Field Can't Be Left Blank";}
}


///////////////////////////////////////////////////////Code For Update luxuery tax registration////////////////////////////////////
public function update_luxury_tax_registration($ltr_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$election_card_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_a,$muncipal_tax_reciept_owned_a,$passport_owned_a,$driving_license_owned_a,$election_card_owned_a,$other_owned_a,$txt_other_owned_a,$electricity_bill_rented_a,$muncipal_tax_reciept_rented_a,$certificate_rented_a,$other_rented_a,$txt_other_rented_a,$date_of_commencement,$estimated_charges,$rd_shop_act_license,$rd_grampanchayat_noc,$rd_pan_proprietor,$rd_pan_premises,$nature_busi_lodge,$nature_busi_num_room,$nature_busi_rent_per_day,$name_of_bank,$branch,$account_number,$micr_code,$rd_photo_signatory,$rd_partnership_deed,$rd_memorandum_and_articles_of_association,$prof_tax_num,$prepared_by,$work_done_by)
{
 $date1=$this->dateconvert($date);
 $date_commencement=$this->dateconvert($date_of_commencement);
 $sq = "update luxury_tax_registration set date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',rd_constitution='$rd_constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',pin_code='$pin_code',state='$state',electricity_bill_owned_b='$electricity_bill_owned_b',muncipal_tax_reciept_owned_b='$muncipal_tax_reciept_owned_b',passport_owned_b='$passport_owned_b',driving_license_owned_b='$driving_license_owned_b',election_card_owned_b='$election_card_owned_b',other_owned_b='$other_owned_b',txt_other_owned_b='$txt_other_owned_b',electricity_bill_rented_b='$electricity_bill_rented_b',muncipal_tax_reciept_rented_b='$muncipal_tax_reciept_rented_b',certificate_rented_b='$certificate_rented_b',other_rented_b='$other_rented_b',txt_other_rented_b='$txt_other_rented_b',electricity_bill_owned_a='$electricity_bill_owned_a',muncipal_tax_reciept_owned_a='$muncipal_tax_reciept_owned_a',passport_owned_a='$passport_owned_a',driving_license_owned_a='$driving_license_owned_a',election_card_owned_a='$election_card_owned_a',other_owned_a='$other_owned_a',txt_other_owned_a='$txt_other_owned_a',electricity_bill_rented_a='$electricity_bill_rented_a',muncipal_tax_reciept_rented_a='$muncipal_tax_reciept_rented_a',certificate_rented_a='$certificate_rented_a',
other_rented_a='$other_rented_a',txt_other_rented_a='$txt_other_rented_a',date_of_commencement='$date_commencement',estimated_charges='$estimated_charges',rd_shop_act_license='$rd_shop_act_license',rd_grampanchayat_noc='$rd_grampanchayat_noc',rd_pan_proprietor='$rd_pan_proprietor',rd_pan_premises='$rd_pan_premises',nature_busi_lodge='$nature_busi_lodge',nature_busi_num_room='$nature_busi_num_room',nature_busi_rent_per_day='$nature_busi_rent_per_day',name_of_bank='$name_of_bank',branch='$branch',account_number='$account_number',micr_code='$micr_code',rd_photo_signatory='$rd_photo_signatory',rd_partnership_deed='$rd_partnership_deed',rd_memorandum_and_articles_of_association='$rd_memorandum_and_articles_of_association',prof_tax_num='$prof_tax_num',prepared_by='$prepared_by',work_done_by='$work_done_by' where ltr_no='$ltr_no'";

 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Luxury Tax Register Update Successfully";
      $this->forms_token('luxury_tax_registration','ltr_no',$ltr_no,$token_no);

 }

}
////////////////////////////////////////////////Codr For Add Chitfund Registration////////////////////////////////////////////////
public function add_chitfund_registration($cr_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$election_card_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$other_owned_r,$txt_other_owned_r,$electricity_bill_rented_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$pan_of_owner_premisis,$place_of_business,$place_of_business_text,$name_of_bank,$branch,$account_number,$micr_code,$profession_tax_certificates,$company_letter_heads,$photo,$profession_tax_no,$partnership_deed,$memorandum_and_articles_of_association,$covering_letter,$prepared_by,$work_done_by,$cust_code,$finacial_year,$pan_number)
{


 
if ($cr_no!='' && $date!='' && $token_no!='' && $name_of_the_firm!='' && $constitution!='' && $name_of_authorized_signatory!='' && $address_of_business_place1!='')
{ 
$date1=$this->dateconvert($date);
$date_commencement=$this->dateconvert($date_of_commencement);

$sq = "insert into chitfund_registration values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$constitution','$name_of_authorized_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pin_code','$electricity_bill_owned_b','$muncipal_tax_reciept_owned_b','$passport_owned_b','$driving_license_owned_b','$election_card_owned_b','$other_owned_b','$txt_other_owned_b','$electricity_bill_rented_b','$muncipal_tax_reciept_rented_b','$certificate_rented_b','$other_rented_b','$txt_other_rented_b','$electricity_bill_owned_r','$muncipal_tax_reciept_owned_r','$passport_owned_r','$driving_license_owned_r','$election_card_owned_r','$other_owned_r','$txt_other_owned_r','$electricity_bill_rented_r','$muncipal_tax_reciept_rented_r','$certificate_rented_r','$other_rented_r','$txt_other_rented_r','$date_commencement','$estimated_charges','$shop_act_license','$grampanchayat_noc','$pan','$pan_of_owner_premisis','$place_of_business','$place_of_business_text','$name_of_bank','$branch','$account_number','$micr_code',
'$profession_tax_certificates','$company_letter_heads','$photo','$profession_tax_no','$partnership_deed','$memorandum_and_articles_of_association','$covering_letter','$prepared_by','$work_done_by','$cust_code','$finacial_year','$pan_number','','')";

	$res = $this->query($sq);
	 if($res)
	 {
	   echo $_SESSION['form_code']." "."Record Of Chit fund registration Added Successfully";
  	   $this->forms_token('chitfund_registration','cr_no',$_SESSION['form_code'],$token_no);

	 }
}
else
	echo "Required Fields Can't Be Left Blank";

}

/////////////////////////////////////Code For Update Chitfund Registration//////////////////////////////////
public function update_chitfund_registration($cr_no,$date,$token_no,$name_of_the_firm,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$election_card_owned_b,$other_owned_b,$txt_other_owned_b,$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$other_owned_r,$txt_other_owned_r,$electricity_bill_rented_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$pan_of_owner_premisis,$place_of_business,$place_of_business_text,$name_of_bank,$branch,$account_number,$micr_code,$profession_tax_certificates,$company_letter_heads,$photo,$profession_tax_no,$partnership_deed,$memorandum_and_articles_of_association,$covering_letter,$prepared_by,$work_done_by)
{
$date1=$this->dateconvert($date);
$date_commencement=$this->dateconvert($date_of_commencement);

$sq = "update chitfund_registration set cr_no='$cr_no',date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',constitution='$constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pin_code='$pin_code',electricity_bill_owned_b='$electricity_bill_owned_b',muncipal_tax_reciept_owned_b='$muncipal_tax_reciept_owned_b',passport_owned_b='$passport_owned_b',driving_license_owned_b='$driving_license_owned_b',election_card_owned_b='$election_card_owned_b',other_owned_b='$other_owned_b',txt_other_owned_b='$txt_other_owned_b',

electricity_bill_rented_b='$electricity_bill_rented_b',muncipal_tax_reciept_rented_b='$muncipal_tax_reciept_rented_b',certificate_rented_b='$certificate_rented_b',other_rented_b='$other_rented_b',txt_other_rented_b='$txt_other_rented_b',

electricity_bill_owned_r='$electricity_bill_owned_r',muncipal_tax_reciept_owned_r='$muncipal_tax_reciept_owned_r',passport_owned_r='$passport_owned_r',driving_license_owned_r='$driving_license_owned_r',election_card_owned_r='$election_card_owned_r',other_owned_r='$other_owned_r',txt_other_owned_r='$txt_other_owned_r',

electricity_bill_rented_r='$electricity_bill_rented_r',muncipal_tax_reciept_rented_r='$muncipal_tax_reciept_rented_r',certificate_rented_r='$certificate_rented_r',other_rented_r='$other_rented_r',txt_other_rented_r='$txt_other_rented_r',

date_of_commencement='$date_commencement',estimated_charges='$estimated_charges',shop_act_license='$shop_act_license',grampanchayat_noc='$grampanchayat_noc',pan='$pan',pan_of_owner_premisis='$pan_of_owner_premisis',place_of_business='$place_of_business',place_of_business_text='$place_of_business_text',name_of_bank='$name_of_bank',branch='$branch',account_number='$account_number',micr_code='$micr_code',profession_tax_certificats='$profession_tax_certificates',company_letter_head='$company_letter_heads',photo='$photo',profession_tax_no='$profession_tax_no',partnership_deed='$partnership_deed',memorandum_and_articles_of_association='$memorandum_and_articles_of_association',covering_letter='$covering_letter',prepared_by='$prepared_by',work_done_by='$work_done_by' where cr_no='$cr_no'";


$res = $this->query($sq);
 
if($res)
 {
   echo "Record Of Chitfund register updated Successfully";
   $this->forms_token('chitfund_registration','cr_no',$cr_no,$token_no);

 }
 
}
///////////////////////////////////////////////////////////////Code for Add Profession tax registration/////////////////////////////////////
public function add_profession_tax_registration($ptr_no,$date,$token_no,$name_of_the_firm,$late_fee,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$pan_card_no,$nature_of_business,$no_of_employee,$company_then
,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$election_card_owned_b,$other_owned_b,$txt_other_owned_b,
$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$other_owned_r,$txt_other_owned_r,$electricity_bill_rented_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$place_of_business,$place_of_business_branch_addrs,$name_of_bank,$branch,$account_number,$micr_code,$type_of_registration,$partnership_deed,$memorandum_and_articles_of_association,$prepared_by,$work_done_by,$cust_code,$year,$file,$cancelled_cheque_account)
{
if($ptr_no!='' && $date!='' && $token_no!='select' && $name_of_the_firm!='' && $constitution!='' && $name_of_authorized_signatory!='')
 {
 $date1=$this->dateconvert($date);
 $date_commencement=$this->dateconvert($date_of_commencement);
 $sq = "insert into profession_tax_registration values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$late_fee','$constitution','$name_of_authorized_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pincode','$pan_no','$pan_card_no','$nature_of_business','$no_of_employee','$company_then','$electricity_bill_owned_b','$muncipal_tax_reciept_owned_b','$passport_owned_b','$driving_license_owned_b','$election_card_owned_b','$other_owned_b','$txt_other_owned_b','$electricity_bill_rented_b','$muncipal_tax_reciept_rented_b','$certificate_rented_b','$other_rented_b','$txt_other_rented_b','$electricity_bill_owned_r','$muncipal_tax_reciept_owned_r','$passport_owned_r','$driving_license_owned_r','$election_card_owned_r','$other_owned_r','$txt_other_owned_r','$electricity_bill_rented_r','$muncipal_tax_reciept_rented_r','$certificate_rented_r','$other_rented_r','$txt_other_rented_r','$date_commencement','$estimated_charges','$shop_act_license','$grampanchayat_noc','$pan','$place_of_business','$place_of_business_branch_addrs','$name_of_bank','$branch','$account_number','$micr_code','$type_of_registration','$partnership_deed','$memorandum_and_articles_of_association','$prepared_by','$work_done_by','$cust_code','$year','$file','','','$cancelled_cheque_account')";


 $res = $this->query($sq);
 
 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of Profession Tax registration Added Successfully";
   $this->forms_token('profession_tax_registration','ptr_no',$_SESSION['form_code'],$token_no);
 }
 }
  else{echo "Required Field Can't Be Left Blank";}
}

////////////////////////////////////////Code For Update profession tax Registration////////////////////////////////
public function update_profession_tax_registration($ptr_no,$date,$token_no,$name_of_the_firm,$late_fee,$constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$pan_card_no,$nature_of_business,$no_of_employee,$company_then
,$electricity_bill_owned_b,$muncipal_tax_reciept_owned_b,$passport_owned_b,$driving_license_owned_b,$election_card_owned_b,$other_owned_b,$txt_other_owned_b,
$electricity_bill_rented_b,$muncipal_tax_reciept_rented_b,$certificate_rented_b,$other_rented_b,$txt_other_rented_b,$electricity_bill_owned_r,$muncipal_tax_reciept_owned_r,$passport_owned_r,$driving_license_owned_r,$election_card_owned_r,$other_owned_r,$txt_other_owned_r,$electricity_bill_rented_r,$muncipal_tax_reciept_rented_r,$certificate_rented_r,$other_rented_r,$txt_other_rented_r,$date_of_commencement,$estimated_charges,$shop_act_license,$grampanchayat_noc,$pan,$place_of_business,$place_of_business_branch_addrs,$name_of_bank,$branch,$account_number,$micr_code,$type_of_registration,$partnership_deed,$memorandum_and_articles_of_association,$prepared_by,$work_done_by,$cancelled_cheque_account)
{
 $date1=$this->dateconvert($date);
 $date_commencement=$this->dateconvert($date_of_commencement);
 
$sq = "update profession_tax_registration set ptr_no='$ptr_no',date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',late_fee='$late_fee',constitution='$constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pincode='$pincode',electricity_bill_owned_b='$electricity_bill_owned_b',muncipal_tax_reciept_owned_b='$muncipal_tax_reciept_owned_b',passport_owned_b='$passport_owned_b',driving_license_owned_b='$driving_license_owned_b',election_card_owned_b='$election_card_owned_b',other_owned_b='$other_owned_b',txt_other_owned_b='$txt_other_owned_b',electricity_bill_rented_b='$electricity_bill_rented_b',muncipal_tax_reciept_rented_b='$muncipal_tax_reciept_rented_b',certificate_rented_b='$certificate_rented_b',other_rented_b='$other_rented_b',txt_other_rented_b='$txt_other_rented_b',electricity_bill_owned_r='$electricity_bill_owned_r',muncipal_tax_reciept_owned_r='$muncipal_tax_reciept_owned_r',passport_owned_r='$passport_owned_r',driving_license_owned_r='$driving_license_owned_r',election_card_owned_r='$election_card_owned_r',other_owned_r='$other_owned_r',txt_other_owned_r='$txt_other_owned_r',electricity_bill_rented_r='$electricity_bill_rented_r',muncipal_tax_reciept_rented_r='$muncipal_tax_reciept_rented_r',certificate_rented_r='$certificate_rented_r',other_rented_r='$other_rented_r',txt_other_rented_r='$txt_other_rented_r',date_of_commencement='$date_commencement',estimated_charges='$estimated_charges',shop_act_license='$shop_act_license',grampanchayat_noc='$grampanchayat_noc',pan='$pan',place_of_business='$place_of_business',place_of_business_branch_addrs='$place_of_business_branch_addrs',name_of_bank='$name_of_bank',branch='$branch',account_number='$account_number',micr_code='$micr_code',type_of_registration='$type_of_registration',partnership_deed='$partnership_deed',memorandum_and_articles_of_association='$memorandum_and_articles_of_association',prepared_by='$prepared_by',work_done_by='$work_done_by',pan_no='$pan_no',pan_card_no='$pan_card_no',nature_of_business='$nature_of_business',no_of_employee='$no_of_employee',company_then='$company_then',cancelled_cheque_account='$cancelled_cheque_account' where ptr_no='$ptr_no'";

$res = $this->query($sq);
 
if($res)
 {
   echo "Record Of Profession Tax Registration updated Successfully";
   $this->forms_token('profession_tax_registration','ptr_no',$ptr_no,$token_no);
 }
 
}

/////////////////////////////////////////////////////////////////Code For Add Profession tax Assesment//////////////////////////
public function add_profession_tax_assessment($pta_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$professional_tax_paid_total_amount,$difference_in_amount,$year_of_latest_assessment,$period1,$period2,$rd_stat_salaries_paid_monthwise,$rd_stat_salaries_employee,$number_of_employee,$rd_statement_prof_tax_paid_monthwise,$rd_arrange_challan_prof_tax_paid_monthwise,$rd_copy_balance_sheet_profit_loss_account,$rd_copy_prof_tax_regi_certificate,$rd_copy_challan_prof_tax_paid,$estimated_charges,$rd_letter_authority_form709,$any_other_information,$bill_no,$bill_date,$amount,$prepared_by,$work_done_by,$cust_code,$year,$file)
{

if($pta_no!='' && $date!='' && $token_no!='select' && $name_of_the_firm!='' && $rd_constitution!='' && $name_of_authorized_signatory!='' && $address_of_business_place1!='')
 {
 $date1=$this->dateconvert($date);
 $date_period1=$this->dateconvert($period1);
 $date_period2=$this->dateconvert($period2);
 $date_bill=$this->dateconvert($bill_date);
 
 $sq = "insert into profession_tax_assessment values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$rd_constitution','$name_of_authorized_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pincode', '$pan_no','$professional_tax_paid_total_amount','$difference_in_amount','$year_of_latest_assessment','$date_period1','$date_period2','$rd_stat_salaries_paid_monthwise','$rd_stat_salaries_employee','$number_of_employee','$rd_statement_prof_tax_paid_monthwise','$rd_arrange_challan_prof_tax_paid_monthwise','$rd_copy_balance_sheet_profit_loss_account','$rd_copy_prof_tax_regi_certificate','$rd_copy_challan_prof_tax_paid','$estimated_charges','$rd_letter_authority_form709','$any_other_information','$bill_no','$date_bill','$amount','$prepared_by','$work_done_by','$cust_code','$year','$file','','')";

 $res = $this->query($sq);
 
 if($res)
  {
   echo $_SESSION['form_code']." "."Record Of Profession Tax Assessment Added Successfully";
   $this->forms_token('profession_tax_assessment','pta_no',$_SESSION['form_code'],$token_no);
   }
 }
 else {echo "Required Field Can't Be Left Blank" ;}
}

//////////////////////////////////////////////////Code For Update Profession tax Assesment///////////////////////////////
public function update_profession_tax_assessment($pta_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$professional_tax_paid_total_amount,$difference_in_amount,$year_of_latest_assessment,$period1,$period2,$rd_stat_salaries_paid_monthwise,$rd_stat_salaries_employee,$number_of_employee,$rd_statement_prof_tax_paid_monthwise,$rd_arrange_challan_prof_tax_paid_monthwise,$rd_copy_balance_sheet_profit_loss_account,$rd_copy_prof_tax_regi_certificate,$rd_copy_challan_prof_tax_paid,$estimated_charges,$rd_letter_authority_form709,$any_other_information,$bill_no,$bill_date,$amount,$prepared_by,$work_done_by)
{
 $date1=$this->dateconvert($date);
 $date_period1=$this->dateconvert($period1);
 $date_period2=$this->dateconvert($period2);
 $date_bill=$this->dateconvert($bill_date);
 
 $sq = "update profession_tax_assessment set  date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',rd_constitution='$rd_constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pincode='$pincode',period1='$date_period1',period2='$date_period2',rd_stat_salaries_paid_monthwise='$rd_stat_salaries_paid_monthwise',rd_stat_salaries_employee='$rd_stat_salaries_employee',number_of_employee='$number_of_employee',rd_statement_prof_tax_paid_monthwise='$rd_statement_prof_tax_paid_monthwise',rd_arrange_challan_prof_tax_paid_monthwise='$rd_arrange_challan_prof_tax_paid_monthwise',rd_copy_balance_sheet_profit_loss_account='$rd_copy_balance_sheet_profit_loss_account',rd_copy_prof_tax_regi_certificate='$rd_copy_prof_tax_regi_certificate',rd_copy_challan_prof_tax_paid='$rd_copy_challan_prof_tax_paid',estimated_charges='$estimated_charges',rd_letter_authority_form709='$rd_letter_authority_form709',any_other_information='$any_other_information',bill_no='$bill_no',bill_date='$date_bill',amount='$amount',prepared_by='$prepared_by',work_done_by='$work_done_by',pan_no='$pan_no',professional_tax_paid_total_amount='$professional_tax_paid_total_amount',difference_in_amount='$difference_in_amount',year_of_latest_assessment='$year_of_latest_assessment' where pta_no='$pta_no'";

 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Profession Tax Assessment Update Successfully";
   $this->forms_token('profession_tax_assessment','pta_no',$pta_no,$token_no);
 }
 
}
///////////////////////////////////////Code For addProfession tax cancellation//////////////////////////
public function add_profession_tax_cancellation($ptc_no,$date,$token_no,$name_firm,$late_cancellation_interst,$radio_constitution,$name_authorised_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$prof_tax_reg_no,$closure_of_shop_act,$cross_65_year_age,$close_bussiness_activity,$any_other_reasion,$other_reson_details,$original_registration,$estimated_charges,$reasion_cancellation_of_registration,$radio_type_registration,$prepared_by,$work_done_by,$cust_code,$year,$rd_reasion_cancellation_of_registration)
{
 if($ptc_no!='' && $date!='' && $token_no!='select' && $name_firm!='' && $name_authorised_signatory!='')
 {
  $date1=$this->dateconvert($date);

 $sq = "insert into profession_tax_cancellation values('$_SESSION[form_code]','$date1','$token_no','$name_firm','$late_cancellation_interst','$radio_constitution','$name_authorised_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pincode','$pan_no','$prof_tax_reg_no','$closure_of_shop_act','$cross_65_year_age','$close_bussiness_activity','$any_other_reasion','$other_reson_details','$original_registration','$estimated_charges','$reasion_cancellation_of_registration','$radio_type_registration','$prepared_by','$work_done_by','$cust_code','$year','$rd_reasion_cancellation_of_registration','','')";

 $res = $this->query($sq);
 
 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of Profession Tax Cancellation Save Successfully";
   $this->forms_token('profession_tax_cancellation','ptc_no',$_SESSION['form_code'],$token_no);
 }
 }
 else
 {
  echo "Required Field Can't Be Left Blank";
  }
}

///////////////////////////////////////Code Update profession tax cancellation/////////////////////////
public function update_profession_tax_cancellation($ptc_no,$date,$token_no,$name_firm,$late_cancellation_interst,$radio_constitution,$name_authorised_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$prof_tax_reg_no,$closure_of_shop_act,$cross_65_year_age,$close_bussiness_activity,$any_other_reasion,$other_reson_details,$original_registration,$estimated_charges,$reasion_cancellation_of_registration,$radio_type_registration,$prepared_by,$work_done_by,$rd_reasion_cancellation_of_registration)
{
 $date1=$this->dateconvert($date);

$sq = "update profession_tax_cancellation set date='$date1',token_no='$token_no',name_firm='$name_firm',late_cancellation_interst='$late_cancellation_interst',radio_constitution='$radio_constitution',name_authorised_signatory='$name_authorised_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pincode='$pincode',cross_65_year_age='$cross_65_year_age',close_bussiness_activity='$close_bussiness_activity',any_other_reasion='$any_other_reasion',other_reson_details='$other_reson_details',original_registration='$original_registration',estimated_charges='$estimated_charges',reasion_cancellation_of_registration='$reasion_cancellation_of_registration',radio_type_registration='$radio_type_registration',prepared_by='$prepared_by',work_done_by='$work_done_by',pan_no='$pan_no',prof_tax_reg_no='$prof_tax_reg_no',closure_of_shop_act='$closure_of_shop_act',upload_file='$rd_reasion_cancellation_of_registration' where ptc_no='$ptc_no'";


 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Profession Tax Cancellation Update Successfully";
   $this->forms_token('profession_tax_cancellation','ptc_no',$ptc_no,$token_no);
 }
 else
 {
 echo "Error";
 }
 
}
////////////////////////////////////Code For Add Receipt and payment////////////////////
public function add_tax_payment_register($tpr_no,$date,$token_no,$payment_details,$cin_no,$period,$period_to,$name_client,$company,$pan_number,$year,$cust_code,$income_tax,$vat,$service_tax,$tds,$prof_tax,$interest,$e_payment_charges,$fees_other,$total,$cheque_number,$cheque_date,$bank,$branch,$receiver,$attended_by,$authorised_by,$grand_total,$sr_no,$task_name,$period_from_reciept,$period_to_reciept,$task_amount,$interst_amount,$e_payment,$fees,$misc,$total,$sr_no1,$task_name1,$from_period_payment,$to_period_payment,$payment_amount,$payment_interest_amount,$total_payment_amount,$payment_date,$cin_number,$payment_total,$net_amount)
{
if($tpr_no!='' && $date!='' && $token_no!='select' && $cin_no!='select' && $payment_details!='' && $name_client!='' && $company!='' /*&& $cin_no!=''*/)
 {
	//if(($payment_details=='yes' && $cin_no!='') ||($payment_details=='no' /*&& $cin_no=='Select'*/))
	//{
	 $date1=$this->dateconvert($date);
	 $date_period=$this->dateconvert($period);
	 $date_period_to=$this->dateconvert($period_to);
	 $date_cheque=$this->dateconvert($cheque_date);
	 
		 $sq = "insert into tax_payment_register values('$_SESSION[form_code]','$date1','$token_no','$payment_details','$cin_no','$date_period','$date_period_to','$name_client','$company','$pan_number','$year','$cust_code','$income_tax','$vat','$service_tax','$tds','$prof_tax','$interest','$e_payment_charges','$fees_other','','$cheque_number','$date_cheque','$bank','$branch','$receiver','$attended_by','$authorised_by','','','$grand_total','$payment_total','$net_amount')";
		
		
		 $count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]=='')
			{
				 echo "Required fields can not be left blank *";
				 exit(0); 
			}
		}
		$count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]!='')
			{
				
				
		
 $sq1 = mysql_query("insert into tax_payment_details values('$_SESSION[form_code]','$sr_no[$s]','$task_name[$s]','$period_from_reciept[$s]','$period_to_reciept[$s]','$task_amount[$s]','$interst_amount[$s]','$e_payment[$s]','$fees[$s]','$misc[$s]','$total[$s]')");          
				//echo "**";
			}
		}
		/////////////////////////////////////////
		
		  $count1 = sizeof($sr_no1);
		for($i=0;$i<$count1;$i++)
		{
			if($sr_no1[$i]=='')
			{
				 echo "Required fields can not be left blank **";
				 exit(0); 
			}
		}
		
		$count1 = sizeof($sr_no1);
		for($i=0;$i<$count1;$i++)
		{
			if($sr_no1[$i]!='')
			{
								

		

  $sq2 = mysql_query("insert into tax_payment_amount_details values('$_SESSION[form_code]', '$sr_no1[$i]', '$task_name1[$i]','$from_period_payment[$i]','$to_period_payment[$i]','$payment_amount[$i]','$payment_interest_amount[$i]','$total_payment_amount[$i]','$payment_date[$i]','$cin_number[$i]')"); 
  

			}
		}
		
		
		 $res = $this->query($sq);
		 
		 if($res)
		 {
		   echo $_SESSION['form_code']." "."Record Of Tax Payment Register Save Successfully";
		   $this->forms_token('tax_payment_register','tpr_no',$_SESSION['form_code'],$token_no);
		 }
 	//}

 }
 else{echo "Required Field Can't Be Left Blank";}
}



////////////////////////////////////////Code For Update Receipt and payment///////////////////////////
public function update_tax_payment_register($tpr_no,$date,$token_no,$payment_details,$cin_no,$period,$period_to,$name_client,$company,$year,$pan_number,$income_tax,$vat,$service_tax,$tds,$prof_tax,$interest,$e_payment_charges,$fees_other,$total,$cheque_number,$cheque_date,$bank,$branch,$receiver,$attended_by,$authorised_by,$grand_total,$sr_no,$task_name,$period_from_reciept,$period_to_reciept,$task_amount,$interst_amount,$e_payment,$fees,$misc,$total,$sr_no1,$task_name1,$from_period_payment,$to_period_payment,$payment_amount,$payment_interest_amount,$total_payment_amount,$payment_date,$cin_number,$payment_total,$net_amount)
{
if($tpr_no!='' && $date!='' && $token_no!='select' && $cin_no!='select' && $payment_details!='' && $name_client!='' && $company!='')
 {
	//if(($payment_details=='yes' && $cin_no!='') ||($payment_details=='no' && $cin_no==''))
	//{
	 $date1=$this->dateconvert($date);
	 $date_period=$this->dateconvert($period);
	 $date_period_to=$this->dateconvert($period_to);
	 $date_cheque=$this->dateconvert($cheque_date);
	 
 //$sq = "update tax_payment_register set date='$date1',token_no='$token_no',payment_details='$payment_details',cin_no='$cin_no',period='$date_period',period_to='$date_period_to',name_client='$name_client',company='$company',year='$year',pan_number='$pan_number',income_tax='$income_tax',vat='$vat',service_tax='$service_tax',tds='$tds',prof_tax='$prof_tax',interest='$interest',e_payment_charges='$e_payment_charges',fees_other='$fees_other',total='$total',cheque_number='$cheque_number',cheque_date='$date_cheque',bank='$bank',branch='$branch',receiver='$receiver',attended_by='$attended_by',authorised_by='$authorised_by',grand_total='$grand_total',payment_total='$payment_total',net_amount='$net_amount' where tpr_no='$tpr_no'";
$sq = "update tax_payment_register set token_no='$token_no',payment_details='$payment_details',cin_no='$cin_no',period='$date_period',period_to='$date_period_to',name_client='$name_client',company='$company',year='$year',pan_number='$pan_number',income_tax='$income_tax',vat='$vat',service_tax='$service_tax',tds='$tds',prof_tax='$prof_tax',interest='$interest',e_payment_charges='$e_payment_charges',fees_other='$fees_other',total='$total',cheque_number='$cheque_number',cheque_date='$date_cheque',bank='$bank',branch='$branch',receiver='$receiver',attended_by='$attended_by',authorised_by='$authorised_by',grand_total='$grand_total',payment_total='$payment_total',net_amount='$net_amount' where tpr_no='$tpr_no'";


        $count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]=='' )
			{
				 echo "Required fields can not be left blank *";
				 exit(0); 
			}
		}
		
		$sq_delete=mysql_query("delete from tax_payment_details where reciept_no='$tpr_no'");
		
		$count = sizeof($sr_no);
		for($s=0;$s<$count;$s++)
		{
			if($sr_no[$s]!='')
			{
				
		
 $sq1 = mysql_query("insert into tax_payment_details values('$tpr_no','$sr_no[$s]','$task_name[$s]','$period_from_reciept[$s]','$period_to_reciept[$s]','$task_amount[$s]','$interst_amount[$s]','$e_payment[$s]','$fees[$s]','$misc[$s]','$total[$s]')");          
				//echo "**";
			}
		}
        
		//////////////////////////////////////////////////
		 $count1 = sizeof($sr_no1);
		for($i=0;$i<$count1;$i++)
		{
			if($sr_no1[$i]=='' )
			{
				 echo "Required fields can not be left blank **";
				 exit(0); 
			}
		}
		
		$sq_delete_row=mysql_query("delete from tax_payment_amount_details where tpr_no='$tpr_no'");
		
		$count1 = sizeof($sr_no1);
		for($i=0;$i<$count1;$i++)
		{
			if($sr_no1[$i]!='')
			{
								

		

  $sq2 = mysql_query("insert into tax_payment_amount_details values('$tpr_no', '$sr_no1[$i]', '$task_name1[$i]','$from_period_payment[$i]','$to_period_payment[$i]','$payment_amount[$i]','$payment_interest_amount[$i]','$total_payment_amount[$i]','$payment_date[$i]','$cin_number[$i]')"); 
   

			}
		}
		
		
		
		
 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Tax Payment Register Update Successfully";
   $this->forms_token('tax_payment_register','tpr_no',$tpr_no,$token_no);
 }
	//}
 	//else{echo "CIN No Can't Be Left Blank";}
 }
 else{echo "Required Field Can't Be Left Blank";}
}
//////////////////////////////////////////////Code For Add Tentitive balance sheet////////////
public function add_tantative_project_balance_sheet($tpbs_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$completion_date_stated,$latest_balance_sheet_date,$tentative_balance_sheet_to_be_submitted,$period1,$period2,$rd_requirment,$requirment_other,$rd_asset_purchase_quotation,$margin,$rate_of_interest,$stock_in_hand,$sundry_debtors,$sundry_creditors,$existing_turnover,$proposed_turnover,$bill_number,$bill_date,$prepared_by,$work_done_by,$pan_no,$financial_year,$cust_code)
{
  if( $date!='' && $token_no!='Select' && $name_of_the_firm!='' && $rd_constitution!='' && $name_of_authorized_signatory!='')
  {
 $date1=$this->dateconvert($date);
 $date_completion_date_stated=$this->dateconvert($completion_date_stated);
 $date_latest_balance_sheet=$this->dateconvert($latest_balance_sheet_date);
 $date_period1=$this->dateconvert($period1);
 $date_period2=$this->dateconvert($period2);
 $date_bill=$this->dateconvert($bill_date);
 
$sq = "insert into tantative_project_balance_sheet values('$_SESSION[form_code]','$date1','$token_no','$name_of_the_firm','$rd_constitution','$name_of_authorized_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pincode','$date_completion_date_stated','$date_latest_balance_sheet','$tentative_balance_sheet_to_be_submitted','$date_period1','$date_period2','$rd_requirment','$requirment_other','$rd_asset_purchase_quotation','$margin','$rate_of_interest','$stock_in_hand','$sundry_debtors','$sundry_creditors','$existing_turnover','$proposed_turnover','$bill_number','$date_bill','$prepared_by','$work_done_by','$pan_no','$financial_year','$cust_code','','')";

	$res = $this->query($sq);
	 if($res)
	 {
	   echo $_SESSION['form_code']." "."Record Of Tentative Project Balance Sheet Save Successfully";
           $this->forms_token('tantative_project_balance_sheet','tpbs_no',$_SESSION['form_code'],$token_no);
	 }
  }
  else{echo "Required Field Can't Be Left Blank";}
}


//////////////////////////////////////////Code For Update tentitive balance sheet///////////////////////
public function update_tantative_project_balance_sheet($tpbs_no,$date,$token_no,$name_of_the_firm,$rd_constitution,$name_of_authorized_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$completion_date_stated,$latest_balance_sheet_date,$tentative_balance_sheet_to_be_submitted,$period1,$period2,$rd_requirment,$requirment_other,$rd_asset_purchase_quotation,$margin,$rate_of_interest,$stock_in_hand,$sundry_debtors,$sundry_creditors,$existing_turnover,$proposed_turnover,$bill_number,$bill_date,$prepared_by,$work_done_by,$pan_no,$financial_year,$cust_code)
{
   if( $date!='' &&  $name_of_the_firm!='' && $rd_constitution!='' && $name_of_authorized_signatory!='')
  {
   $date1=$this->dateconvert($date);
 $date_completion_date_stated=$this->dateconvert($completion_date_stated);
 $date_latest_balance_sheet=$this->dateconvert($latest_balance_sheet_date);
 $date_period1=$this->dateconvert($period1);
 $date_period2=$this->dateconvert($period2);
 $date_bill=$this->dateconvert($bill_date);
$sq = "update tantative_project_balance_sheet set date='$date1',token_no='$token_no',name_of_the_firm='$name_of_the_firm',rd_constitution='$rd_constitution',name_of_authorized_signatory='$name_of_authorized_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pincode='$pincode',completion_date_stated='$date_completion_date_stated',latest_balance_sheet_date='$date_latest_balance_sheet',tentative_balance_sheet_to_be_submitted='$tentative_balance_sheet_to_be_submitted',period1='$date_period1',period2='$date_period2', rd_requirment='$rd_requirment',requirment_other='$requirment_other',rd_asset_purchase_quotation='$rd_asset_purchase_quotation',margin='$margin',rate_of_interest='$rate_of_interest',stock_in_hand='$stock_in_hand',sundry_debtors='$sundry_debtors',sundry_creditors='$sundry_creditors',existing_turnover='$existing_turnover',proposed_turnover='$proposed_turnover',bill_number='$bill_number',bill_date='$date_bill',prepared_by='$prepared_by',work_done_by='$work_done_by',pan_number='$pan_no',year='$financial_year',cust_code='$cust_code' where tpbs_no='$tpbs_no'";

	$res = $this->query($sq);
	 if($res)
	 {
	   echo "Record Of Tentative Project Balance Sheet Update Successfully";
	      $this->forms_token('tantative_project_balance_sheet','tpbs_no',$tpbs_no,$token_no);

	 }
	}
	else{ echo "Required fields can not be left blank"; }
}

///////////////////////////////////////////////////////////Code for Addprivate limited company ///////////////////
public function add_private_limited_company_regi($plcr_no,$date,$token_no,$proposed_name_of_company,$alternative_name_company1,$alternative_name_company2,$alternative_name_company3,$alternative_name_company4,$alternative_name_company5,$number_of_directors,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$pan_no,$near_police_station_address1,$near_police_station_address2,$near_police_station_address3,$near_police_station_address4,$near_police_station_city,$near_police_station_state,$near_police_station_pin_code,$main_obj_pro_company,$electricity_bill_owned,$muncipal_tax_reciept_owned,$passport_owned,$driving_license_owned,$election_card_owned,$other_owned,$txt_other_owned,$electricity_bill_rented,$muncipal_tax_reciept_rented,$certificate_rented,$other_rented,$txt_other_rented,$nature_of_bussiness,$estimated_charges,$pro_autho_capital,$pan_of_all_directors,$radio_photographs_directors,$director_share,$director_share_text,$prepared_by,$work_done_by,$cust_code,$year,$type_of_company,$public_private,$category_of_company,$sub_category_of_company,$other_objects_of_the_businiess,$paid_up_capital_of_company,$face_value_per_share,$noc_by_directors,$owner_no_objection_certificate,$alternative_name_company1_reason,$alternative_name_company2_reason,$alternative_name_company3_reason,$alternative_name_company4_reason,$alternative_name_company5_reason)
{
 if($plcr_no!='' && $date!='' && $token_no!='select' && $number_of_directors!='' && $address_of_business_place1!='' && $main_obj_pro_company!='')
  {
  $date1=$this->dateconvert($date);
 $sq = "insert into private_limited_company_regi values('$_SESSION[form_code]','$date1','$token_no','$proposed_name_of_company','$alternative_name_company1','$alternative_name_company2','$alternative_name_company3','$alternative_name_company4','$alternative_name_company5','$number_of_directors','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pin_code','$pan_no','$near_police_station_address1','$near_police_station_address2','$near_police_station_address3','$near_police_station_address4','$near_police_station_city','$near_police_station_state','$near_police_station_pin_code','$main_obj_pro_company','$electricity_bill_owned','$muncipal_tax_reciept_owned','$passport_owned','$driving_license_owned','$election_card_owned','$other_owned','$txt_other_owned','$electricity_bill_rented','$muncipal_tax_reciept_rented','$certificate_rented','$other_rented','$txt_other_rented','$nature_of_bussiness','$estimated_charges','$pro_autho_capital','$pan_of_all_directors','$radio_photographs_directors','$director_share','$director_share_text','$prepared_by','$work_done_by','$cust_code','$year','','','$type_of_company','$public_private','$category_of_company','$sub_category_of_company','$other_objects_of_the_businiess','$paid_up_capital_of_company','$face_value_per_share','$noc_by_directors','$owner_no_objection_certificate','$alternative_name_company1_reason','$alternative_name_company2_reason','$alternative_name_company3_reason','$alternative_name_company4_reason','$alternative_name_company5_reason')";
 
 
 
 
 
 
 $res = $this->query($sq);
 
 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of Private Limited Company Registration Save Successfully";
   $this->forms_token('private_limited_company_regi','plcr_no',$_SESSION['form_code'],$token_no);
 }
}
else {echo "Required Field Can't Be Left Blank"; }
 
}
///////////////////Code For Update Private comapny registration///////////////////////
/*public function update_private_limited_company_regi($plcr_no,$date,$token_no,$proposed_name_of_company,$alternative_name_company1,$alternative_name_company2,$alternative_name_company3,$alternative_name_company4,$alternative_name_company5,$number_of_directors,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$near_police_station_address1,$near_police_station_address2,$near_police_station_address3,$near_police_station_address4,$near_police_station_city,$near_police_station_state,$near_police_station_pin_code,$main_obj_pro_company,$electricity_bill_owned,$muncipal_tax_reciept_owned,$passport_owned,$driving_license_owned,$election_card_owned,$other_owned,$txt_other_owned,$electricity_bill_rented,$muncipal_tax_reciept_rented,$certificate_rented,$other_rented,$txt_other_rented,$nature_of_bussiness,$estimated_charges,$pro_autho_capital,$pan_of_all_directors,$radio_photographs_directors,$director_share,$director_share_text,$prepared_by,$work_done_by,$type_of_company,$public_private,$category_of_company,$sub_category_of_company,$other_objects_of_the_businiess,$paid_up_capital_of_company,$face_value_per_share,$noc_by_directors,$owner_no_objection_certificate,$alternative_name_company1_reason,$alternative_name_company2_reason,$alternative_name_company3_reason,$alternative_name_company4_reason,$alternative_name_company5_reason)
{
 $date1=$this->dateconvert($date); 
 $sq = "update private_limited_company_regi set date='$date1',token_no='$token_no',proposed_name_of_company='$proposed_name_of_company',alternative_name_company1='$alternative_name_company1',alternative_name_company2='$alternative_name_company2',alternative_name_company3='$alternative_name_company3',alternative_name_company4='$alternative_name_company4',alternative_name_company5='$alternative_name_company5',number_of_directors='$number_of_directors',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pin_code='$pin_code',near_police_station_address1='$near_police_station_address1',near_police_station_address2='$near_police_station_address2',near_police_station_address3='$near_police_station_address3',near_police_station_address4='$near_police_station_address4',near_police_station_city='$near_police_station_city',near_police_station_state='$near_police_station_state',near_police_station_pin_code='$near_police_station_pin_code',main_obj_pro_company='$main_obj_pro_company',electricity_bill_owned='$electricity_bill_owned',muncipal_tax_reciept_owned='$muncipal_tax_reciept_owned',passport_owned='$passport_owned',driving_license_owned='$driving_license_owned',election_card_owned='$election_card_owned',other_owned='$other_owned',txt_other_owned='$txt_other_owned',electricity_bill_rented='$electricity_bill_rented',muncipal_tax_reciept_rented='$muncipal_tax_reciept_rented',certificate_rented='$certificate_rented',other_rented='$other_rented',txt_other_rented='$txt_other_rented',nature_of_bussiness='$nature_of_bussiness',estimated_charges='$estimated_charges',pro_autho_capital='$pro_autho_capital',pan_of_all_directors='$pan_of_all_directors',radio_photographs_directors='$radio_photographs_directors',director_share='$director_share',director_share_text='$director_share_text',prepared_by='$prepared_by',work_done_by='$work_done_by',type_of_company	='$type_of_company',public_private='$public_private',category_of_company='$category_of_company',sub_category_of_company	='$sub_category_of_company',other_objects_of_the_businiess='$other_objects_of_the_businiess',paid_up_capital_of_company='$paid_up_capital_of_company',face_value_per_share='$face_value_per_share',noc_by_directors='$noc_by_directors',owner_no_objection_certificate='$owner_no_objection_certificate',alternative_name_company1_reason='$alternative_name_company1_reason',alternative_name_company2_reason='$alternative_name_company2_reason',alternative_name_company3_reason='$alternative_name_company3_reason',alternative_name_company4_reason='$alternative_name_company4_reason',alternative_name_company5_reason='$alternative_name_company5_reason' where plcr_no='$plcr_no'";

 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Private Limited Company Registration Save Successfully";
   $this->forms_token('private_limited_company_regi','plcr_no',$plcr_no,$token_no);
 }
 
}*/

public function update_private_limited_company_regi($plcr_no,$date,$token_no,$proposed_name_of_company,$alternative_name_company1,$alternative_name_company2,$alternative_name_company3,$alternative_name_company4,$alternative_name_company5,$number_of_directors,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pin_code,$pan_no,$near_police_station_address1,$near_police_station_address2,$near_police_station_address3,$near_police_station_address4,$near_police_station_city,$near_police_station_state,$near_police_station_pin_code,$main_obj_pro_company,$electricity_bill_owned,$muncipal_tax_reciept_owned,$passport_owned,$driving_license_owned,$election_card_owned,$other_owned,$txt_other_owned,$electricity_bill_rented,$muncipal_tax_reciept_rented,$certificate_rented,$other_rented,$txt_other_rented,$nature_of_bussiness,$estimated_charges,$pro_autho_capital,$pan_of_all_directors,$radio_photographs_directors,$director_share,$director_share_text,$prepared_by,$work_done_by,$type_of_company,$public_private,$category_of_company,$sub_category_of_company,$other_objects_of_the_businiess,$paid_up_capital_of_company,$face_value_per_share,$noc_by_directors,$owner_no_objection_certificate,$alternative_name_company1_reason,$alternative_name_company2_reason,$alternative_name_company3_reason,$alternative_name_company4_reason,$alternative_name_company5_reason)
{
//echo $near_police_station_pin_code;
//echo $main_obj_pro_company;
 $date1=$this->dateconvert($date); 
 $sq = "update private_limited_company_regi set date='$date1',token_no='$token_no',proposed_name_of_company='$proposed_name_of_company',alternative_name_company1='$alternative_name_company1',alternative_name_company2='$alternative_name_company2',alternative_name_company3='$alternative_name_company3',alternative_name_company4='$alternative_name_company4',alternative_name_company5='$alternative_name_company5',number_of_directors='$number_of_directors',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pin_code='$pin_code',near_police_station_address1='$near_police_station_address1',near_police_station_address2='$near_police_station_address2',near_police_station_address3='$near_police_station_address3',near_police_station_address4='$near_police_station_address4',near_police_station_city='$near_police_station_city',near_police_station_state='$near_police_station_state',near_police_station_pin_code='$near_police_station_pin_code',main_obj_pro_company='$main_obj_pro_company',electricity_bill_owned='$electricity_bill_owned',muncipal_tax_reciept_owned='$muncipal_tax_reciept_owned',passport_owned='$passport_owned',driving_license_owned='$driving_license_owned',election_card_owned='$election_card_owned',other_owned='$other_owned',txt_other_owned='$txt_other_owned',electricity_bill_rented='$electricity_bill_rented',muncipal_tax_reciept_rented='$muncipal_tax_reciept_rented',certificate_rented='$certificate_rented',other_rented='$other_rented',txt_other_rented='$txt_other_rented',nature_of_bussiness='$nature_of_bussiness',estimated_charges='$estimated_charges',pro_autho_capital='$pro_autho_capital',pan_of_all_directors='$pan_of_all_directors',radio_photographs_directors='$radio_photographs_directors',director_share='$director_share',director_share_text='$director_share_text',prepared_by='$prepared_by',work_done_by='$work_done_by',type_of_company	='$type_of_company',public_private='$public_private',category_of_company='$category_of_company',sub_category_of_company	='$sub_category_of_company',other_objects_of_the_businiess='$other_objects_of_the_businiess',paid_up_capital_of_company='$paid_up_capital_of_company',face_value_per_share='$face_value_per_share',noc_by_directors='$noc_by_directors',owner_no_objection_certificate='$owner_no_objection_certificate',alternative_name_company1_reason='$alternative_name_company1_reason',alternative_name_company2_reason='$alternative_name_company2_reason',alternative_name_company3_reason='$alternative_name_company3_reason',alternative_name_company4_reason='$alternative_name_company4_reason',alternative_name_company5_reason='$alternative_name_company5_reason' where plcr_no='$plcr_no'";

 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of Private Limited Company Registration Save Successfully";
   $this->forms_token('private_limited_company_regi','plcr_no',$plcr_no,$token_no);
 }
 
}
///////////////////////////////////////Code add Private company various for to be used/////////////////
public function add_private_cmpy_various_form_used($fcroc_no,$date,$token_no,$name_of_the_company,$change_address_form18_1,$change_address_form18_2,$change_address_form18_3,$change_address_form18_4,$city,$pin_code,$state,$rd_din1,$sir_no_din1,$name_of_directors_din1,$rd_din4,$sir_no_din4,$name_of_directors_din4,$rdb_income_tax_pan,$income_tax_pan_text,$rdb_permanent_residential_address,$permanent_residential_address_text,$rdb_present_residential_address,$present_residential_address_text,$rd_change_name_of_existing_company,$sir_no_change_name_of_existing_company,$proposed_name_of_the_company,$state_the_significance,$reasons_for_the_change_the_name,$company_to_be_included_in_its_moa,$rd_form_1_b,$rd_recived_name_approval_letter,$form_23_srn_number,$rd_form_18,$new_address,$rdb_owned_by_company,$rdb_owned_by_director,$rdb_taken_on_lease_by_company,$rdb_owned_by_any_other_entity,$rdb_director_appointment,$sir_no_director_appointment,$name_of_director_appointment,$din_number_appointment,$rdb_director_cessation,$sir_no_cessation,$director_cessation,$din_number_cessation,$rd_form_23,$rdb_alterration_in_object_clause,$rdb_change_of_name,$rdb_increase_in_authorised_capital_or_no_of_members,$rdb_other,$other_form_23_text,$rd_form_2_return_allotment,$sir_no_form2_return_allotment,$name_of_director_form2_return_allotment,$number_of_shares_allotted,
$nominal_amount_per_share,$rd_authorized_capital_form5,$existing_authorized_capital,$rdb_increase_authorised_capital,$increase_authorised_capital,$rdb_reduce_authorised_capital,$reduce_authorised_capital,$rdb_form8,$rd_creation_of_charge,$rdb_modification_charge,$type_of_charge_on,$particulars_of_the_charge_holder,$amount_secured_by_the_charge,$rate_of_interest,$terms_of_payment,$rdb_form_17_for_satisfaction,$charge_creation_identification_no,$date_of_satisfaction_charge_in_full,
$final_amount_secured,$rdb_appointment_of_auditors_form_23_b,$rdb_appointment_letter_recived,$auditor_name,$rdb_company_closer,$rdb_two_year_balance_sheet_recived,
$rdb_recived_annexure_a_b_c,$estimated_charges,$pan_number,$cust_code,$year)
{
  if($fcroc_no!='' && $date!='' && $token_no!='' && $name_of_the_company!='' && $change_address_form18_1!='')
  {
  $date1 = $this-> dateconvert($date);
  $date_satisfaction = $this->dateconvert($date_of_satisfaction_charge_in_full);
 $sq = "insert into private_cmpy_various_form_used values('$fcroc_no','$date1','$token_no','$name_of_the_company','$change_address_form18_1','$change_address_form18_2','$change_address_form18_3','$change_address_form18_4','$city','$pin_code','$state','$rd_din1','$rd_din4','$rd_change_name_of_existing_company',
 '$reasons_for_the_change_the_name','$company_to_be_included_in_its_moa','$rd_form_1_b','$rd_recived_name_approval_letter','$form_23_srn_number','$rd_form_18','$new_address','$rdb_owned_by_company','$rdb_owned_by_director','$rdb_taken_on_lease_by_company','$rdb_owned_by_any_other_entity','$rdb_director_appointment','$rdb_director_cessation',
 '$rdb_alterration_in_object_clause','$rd_form_23','$rdb_change_of_name','$rdb_increase_in_authorised_capital_or_no_of_members','$rdb_other','$other_form_23_text','$rd_form_2_return_allotment',
 '$rd_authorized_capital_form5','$existing_authorized_capital','$rdb_increase_authorised_capital','$increase_authorised_capital','$rdb_reduce_authorised_capital','$reduce_authorised_capital','$rdb_form8','$rd_creation_of_charge','$rdb_modification_charge','$type_of_charge_on','$particulars_of_the_charge_holder','$amount_secured_by_the_charge','$rate_of_interest','$terms_of_payment','$rdb_form_17_for_satisfaction','$charge_creation_identification_no','$date_satisfaction','
$final_amount_secured','$rdb_appointment_of_auditors_form_23_b','$rdb_appointment_letter_recived','$auditor_name','$rdb_company_closer','$rdb_two_year_balance_sheet_recived','$rdb_recived_annexure_a_b_c','$estimated_charges','$pan_number','$cust_code','$year','','')";

//code for din1
$count = sizeof($sir_no_din1);
		
		$count = sizeof($sir_no_din1);
		for($s=0;$s<$count;$s++)
		{
		if($sir_no_din1[$s]!='')
			{	
 $sq1 = mysql_query("insert into private_cmpy_various_din1 values('$fcroc_no','$sir_no_din1[$s]','$name_of_directors_din1[$s]')");          
		    }
		}

//code for din4
		
		$count = sizeof($sir_no_din4);
		for($s=0;$s<$count;$s++)
		{
		if($sir_no_din4[$s]!='')
			{	
 $sq1 = mysql_query("insert into private_cmpy_various_din4 values('$fcroc_no','$sir_no_din4[$s]','$name_of_directors_din4[$s]','$rdb_income_tax_pan[$s]','$income_tax_pan_text[$s]','$rdb_permanent_residential_address[$s]','$permanent_residential_address_text[$s]','$rdb_present_residential_address[$s]','$present_residential_address_text[$s]')");          
		     }
		}

//code for change_name_of_existing_company
$count = sizeof($sir_no_change_name_of_existing_company);
		
		for($s=0;$s<$count;$s++)
		{
		if($sir_no_change_name_of_existing_company[$s]!='')
			{		
 $sq1 = mysql_query("insert into private_cmpy_various_change_name_company values('$fcroc_no','$sir_no_change_name_of_existing_company[$s]','$proposed_name_of_the_company[$s]','$state_the_significance[$s]')");          
		     }
		}
		
		
		
//code for director_appointment
$count = sizeof($sir_no_director_appointment);
		
		for($s=0;$s<$count;$s++)
		{
		if($sir_no_director_appointment[$s]!='')
			{
 $sq1 = mysql_query("insert into private_cmpy_various_dir_appointment values('$fcroc_no','$sir_no_director_appointment[$s]','$name_of_director_appointment[$s]','$din_number_appointment[$s]')");          
		    }
		}
		
//code for director_cessation
$count = sizeof($sir_no_cessation);
		
		for($s=0;$s<$count;$s++)
		{
		if($sir_no_cessation[$s]!='')
			{	
 $sq1 = mysql_query("insert into private_cmpy_various_dir_cessation values('$fcroc_no','$sir_no_cessation[$s]','$director_cessation[$s]','$din_number_cessation[$s]')");          
		    }
		}
		
//code for director_cessation
$count = sizeof($sir_no_form2_return_allotment);
		
		for($s=0;$s<$count;$s++)
		{
		if($sir_no_form2_return_allotment[$s]!='')
			{
 $sq1 = mysql_query("insert into private_cmpy_various_dir_form2_re_allot values('$fcroc_no','$sir_no_form2_return_allotment[$s]','$name_of_director_form2_return_allotment[$s]','$number_of_shares_allotted[$s]','$nominal_amount_per_share[$s]')");               }
		}
		
 $res = $this->query($sq);
 
 if($res)
 {
   echo $_SESSION['form_code']." "."Record of form (Private Limited Company Various Forms To Be Used) saved successfully";
     $this->forms_token('private_cmpy_various_form_used','fcroc_no',$_SESSION['form_code'],$token_no);

 }
 
}
else
		echo "Required Fields Can't Be Left Blank";

}
///////////////////////////////////////Code For Update private comapny various form to be used ////////////

///////////////////////////////////////Code Update Private company various for to be used/////////////////
public function update_private_cmpy_various_form_used($fcroc_no,$date,$token_no,$name_of_the_company,$change_address_form18_1,$change_address_form18_2,$change_address_form18_3,$change_address_form18_4,$city,$pin_code,$state,$rd_din1,$sir_no_din1,$name_of_directors_din1,$rd_din4,$sir_no_din4,$name_of_directors_din4,$rdb_income_tax_pan,$income_tax_pan_text,$rdb_permanent_residential_address,$permanent_residential_address_text/*,$rd_creation_of_charge_form8*/,$rdb_present_residential_address,$present_residential_address_text,$rd_change_name_of_existing_company,$sir_no_change_name_of_existing_company,$proposed_name_of_the_company,$state_the_significance,$reasons_for_the_change_the_name,$company_to_be_included_in_its_moa,$rd_form_1_b,$rd_recived_name_approval_letter,$form_23_srn_number,$rd_form_18,$new_address,$rdb_owned_by_company,$rdb_owned_by_director,$rdb_taken_on_lease_by_company,$rdb_owned_by_any_other_entity,$rdb_director_appointment,$sir_no_director_appointment,$name_of_director_appointment,$din_number_appointment,$rdb_director_cessation,$sir_no_cessation,$director_cessation,$din_number_cessation,$rd_form_23,$rdb_alterration_in_object_clause,$rdb_change_of_name,$rdb_increase_in_authorised_capital_or_no_of_members,$rdb_other,$other_form_23_text,$rd_form_2_return_allotment,$sir_no_form2_return_allotment,$name_of_director_form2_return_allotment,$number_of_shares_allotted,
$nominal_amount_per_share,$rd_authorized_capital_form5,$existing_authorized_capital,$rdb_increase_authorised_capital,$increase_authorised_capital,$rdb_reduce_authorised_capital,$reduce_authorised_capital,$rdb_form8,$rd_creation_of_charge,$rdb_modification_charge,$type_of_charge_on,$particulars_of_the_charge_holder,$amount_secured_by_the_charge,$rate_of_interest,$terms_of_payment,$rdb_form_17_for_satisfaction,$charge_creation_identification_no,$date_of_satisfaction_charge_in_full,
$final_amount_secured,$rdb_appointment_of_auditors_form_23_b,$rdb_appointment_letter_recived,$auditor_name,$rdb_company_closer,$rdb_two_year_balance_sheet_recived,
$rdb_recived_annexure_a_b_c,$estimated_charges)
{
  $date1 = $this-> dateconvert($date);
  $date_satisfaction = $this-> dateconvert($date_of_satisfaction_charge_in_full);
 
 $sq = "update private_cmpy_various_form_used set date='$date1',token_no='$token_no',name_of_the_company='$name_of_the_company',change_address_form18_1='$change_address_form18_1',change_address_form18_2='$change_address_form18_2',change_address_form18_3='$change_address_form18_3',change_address_form18_4='$change_address_form18_4',city='$city',pin_code='$pin_code',state='$state',rd_din1='$rd_din1',rd_din4='$rd_din4',rd_change_name_of_existing_company='$rd_change_name_of_existing_company',reasons_for_the_change_the_name='$reasons_for_the_change_the_name',company_to_be_included_in_its_moa='$company_to_be_included_in_its_moa',rd_form_1_b='$rd_form_1_b',rd_recived_name_approval_letter='$rd_recived_name_approval_letter',form_23_srn_number='$form_23_srn_number',rd_form_18='$rd_form_18',new_address='$new_address',rdb_owned_by_company='$rdb_owned_by_company',rdb_owned_by_director='$rdb_owned_by_director',rdb_taken_on_lease_by_company='$rdb_taken_on_lease_by_company',rdb_owned_by_any_other_entity='$rdb_owned_by_any_other_entity',rdb_director_appointment='$rdb_director_appointment',rdb_director_cessation='$rdb_director_cessation',
 rdb_alterration_in_object_clause='$rdb_alterration_in_object_clause',rd_form_23='$rd_form_23',rdb_change_of_name='$rdb_change_of_name',rdb_increase_in_authorised_capital_or_no_of_members='$rdb_increase_in_authorised_capital_or_no_of_members',rdb_other='$rdb_other',other_form_23_text='$other_form_23_text',rd_form_2_return_allotment='$rd_form_2_return_allotment',rd_authorized_capital_form5='$rd_authorized_capital_form5',existing_authorized_capital='$existing_authorized_capital',rdb_increase_authorised_capital='$rdb_increase_authorised_capital',increase_authorised_capital='$increase_authorised_capital',rdb_reduce_authorised_capital='$rdb_reduce_authorised_capital',reduce_authorised_capital='$reduce_authorised_capital',rdb_form8='$rdb_form8',rd_creation_of_charge='$rd_creation_of_charge',rdb_modification_charge='$rdb_modification_charge',type_of_charge_on='$type_of_charge_on',particulars_of_the_charge_holder='$particulars_of_the_charge_holder',amount_secured_by_the_charge='$amount_secured_by_the_charge',rate_of_interest='$rate_of_interest',terms_of_payment='$terms_of_payment',rdb_form_17_for_satisfaction='$rdb_form_17_for_satisfaction',charge_creation_identification_no='$charge_creation_identification_no',date_of_satisfaction_charge_in_full='$date_satisfaction',final_amount_secured='$final_amount_secured',rdb_appointment_of_auditors_form_23_b='$rdb_appointment_of_auditors_form_23_b',rdb_appointment_letter_recived='$rdb_appointment_letter_recived',auditor_name='$auditor_name',rdb_company_closer='$rdb_company_closer',rdb_two_year_balance_sheet_recived='$rdb_two_year_balance_sheet_recived',rdb_recived_annexure_a_b_c='$rdb_recived_annexure_a_b_c',estimated_charges='$estimated_charges' where fcroc_no='$fcroc_no'";
 

 //code for din1
$count = sizeof($sir_no_din1);
		//query for delect previous record
		$sq_delete_din1 = mysql_query("delete from private_cmpy_various_din1 where fcroc_no='$fcroc_no'");		
		$count_din1 = sizeof($sir_no_din1);
		for($s=0;$s<$count_din1;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_din1 values('$fcroc_no','$sir_no_din1[$s]','$name_of_directors_din1[$s]')");          
		}


//code for din4
		//query for delect previous record
		$sq_delete_din4 = mysql_query("delete from private_cmpy_various_din4 where fcroc_no='$fcroc_no'");
		$count_din4 = sizeof($sir_no_din4);
		for($s=0;$s<$count_din4;$s++)
		{
			
 $sq1 = mysql_query("insert into private_cmpy_various_din4 values('$fcroc_no','$sir_no_din4[$s]','$name_of_directors_din4[$s]','$rdb_income_tax_pan[$s]','$income_tax_pan_text[$s]','$rdb_permanent_residential_address[$s]','$permanent_residential_address_text[$s]','$rdb_present_residential_address[$s]','$present_residential_address_text[$s]')");          
		
		}

//code for change_name_of_existing_company
$count = sizeof($sir_no_change_name_of_existing_company);
        //query for delect previous record
		$sq_delete_name_company = mysql_query("delete from private_cmpy_various_change_name_company where fcroc_no='$fcroc_no'");
		$count_name_company = sizeof($sir_no_change_name_of_existing_company);
		for($s=0;$s<$count_name_company;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_change_name_company values('$fcroc_no','$sir_no_change_name_of_existing_company[$s]','$proposed_name_of_the_company[$s]','$state_the_significance[$s]')");          
		}
		
		
		
//code for director_appointment
$count = sizeof($sir_no_director_appointment);
		//query for delect previous record
		$sq_delete_dir_appointment = mysql_query("delete from private_cmpy_various_dir_appointment where fcroc_no='$fcroc_no'");
		$count_dir_appointment = sizeof($sir_no_director_appointment);
		for($s=0;$s<$count_dir_appointment;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_dir_appointment values('$fcroc_no','$sir_no_director_appointment[$s]','$name_of_director_appointment[$s]','$din_number_appointment[$s]')");          
		}
		
//code for director_cessation
$count = sizeof($sir_no_cessation);
		//query for delect previous record
		$sq_delete_cessation = mysql_query("delete from private_cmpy_various_dir_cessation where fcroc_no='$fcroc_no'");
		$count_cessation = sizeof($sir_no_cessation);
		for($s=0;$s<$count_cessation;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_dir_cessation values('$fcroc_no','$sir_no_cessation[$s]','$director_cessation[$s]','$din_number_cessation[$s]')");          
		}
		
//code for director_form2
 
$count = sizeof($sir_no_form2_return_allotment);
	//query for delect previous record
$sq_delete_re_allot = mysql_query("delete from private_cmpy_various_dir_form2_re_allot where fcroc_no='$fcroc_no'");
	
		$count_re_allot = sizeof($sir_no_form2_return_allotment);
		for($s=0;$s<$count_re_allot;$s++)
		{
 $sq1 = mysql_query("insert into private_cmpy_various_dir_form2_re_allot values('$fcroc_no','$sir_no_form2_return_allotment[$s]','$name_of_director_form2_return_allotment[$s]','$number_of_shares_allotted[$s]','$nominal_amount_per_share[$s]')");          
		}



 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record of form (Private Limited Company Various Forms To Be Used) Update successfully";
   $this->forms_token('private_cmpy_various_form_used','fcroc_no',$fcroc_no,$token_no);
 }

}


////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////function for income tax return////////////////////////////////////////

public function add_income_tax_return($itr_no, $date, $token_no, $name_of_frim, $contitution, $name_of_authorised_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,  $nature_of_business,  $account_maintained, $lic_ppf, $ulip_mutul_funds, $education_fees, $housing_loan, $mediclaim, $donations , $rent_paid, $physically_handicapped, $details_of_investment_during_year, $details_of_assets_addition_during_year, $explanation_of_bank_accounts, $estimated_charges, $details_of_bank_accounts, $details_of_cash_deposited, $check_26_statment,$check_advance_tax_and_tds_details,$details_of_receipts_and_payments,$details_of_abnormal_transactions,$details_of_payment_of_statutory_dues,$housing_loan_other_loan_statements,$form_no_16,$if_capital_asset_sold_purchase_details,$if_nri_get_passport_copy,$bill_no,$bill_date,$amount,$prepared_by,$work_done_by, $approved_by,$itr_category,$cust_code,$year,$pan_number,$details_of_investment_during_year,$pan_no_for_donation,$name_of_foundation,$donation_amount,$housing_loan_statements,$housing_loan_interest_amount,$housing_loan_principal_amount,$housing_other_loan_statements,$drawings_amount,$shares_sale_purchase_ledger,$sale_purchase_property_index2,$income_from_other_interest,$dividend,$other_income,$housing_loan_statements_other,$housing_property,$housing_property_amount,$interest_on_housing_loan_amount,$municipal_tax_paid_amount,$other_expeness_amount,$agricultural_income,$exempt_income,$if_nri_stay_182_days,$txt_chk_lic_ppf,$txt_chk_ulip_mutul_funds,$txt_chk_education_fees,$txt_chk_housing_loan,$txt_chk_mediclaim,$txt_chk_rent_paid,$txt_chk_physically_handicapped)
	{
	$date1=$this->dateconvert($date);
	$date2=$this->dateconvert($bill_date);
	
	if($itr_no!='' && $token_no!='select' && $name_of_frim!='' && $itr_category!='select' && $contitution!='' && $name_of_authorised_signatory!='') 
	{
	
	 $sq = "insert into $itr_category values('$_SESSION[form_code]','$date1','$token_no','$name_of_frim','$contitution','$name_of_authorised_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pincode','$nature_of_business','$account_maintained','$lic_ppf','$ulip_mutul_funds','$education_fees','$housing_loan','$mediclaim','$donations' ,'$rent_paid','$physically_handicapped','$details_of_investment_during_year','$details_of_assets_addition_during_year','$explanation_of_bank_accounts', '$estimated_charges','$details_of_bank_accounts','$details_of_cash_deposited','$check_26_statment','$check_advance_tax_and_tds_details','$details_of_receipts_and_payments','$details_of_abnormal_transactions','$details_of_payment_of_statutory_dues','$housing_loan_other_loan_statements','$form_no_16','$if_capital_asset_sold_purchase_details','$if_nri_get_passport_copy','$bill_no','$date2','$amount','$prepared_by','$work_done_by','$approved_by','$cust_code','$year','$pan_number','','','$details_of_investment_during_year','$pan_no_for_donation','$name_of_foundation','$donation_amount','$housing_loan_statements','$housing_loan_interest_amount','$housing_loan_principal_amount','$housing_other_loan_statements','$drawings_amount','$shares_sale_purchase_ledger','$sale_purchase_property_index2','$income_from_other_interest','$dividend','$other_income','$housing_loan_statements','$housing_property','$housing_property_amount','$interest_on_housing_loan_amount','$municipal_tax_paid_amount','$other_expeness_amount','$agricultural_income','$exempt_income','$if_nri_stay_182_days','$txt_chk_lic_ppf','$txt_chk_ulip_mutul_funds','$txt_chk_education_fees','$txt_chk_housing_loan','$txt_chk_mediclaim','$txt_chk_rent_paid','$txt_chk_physically_handicapped')";
	 //echo $sq ;
	 $date =date('Y/m/d');  
	$res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo $_SESSION['form_code']." "."Income Tax Return Record done successfully!!!";
	  $this->forms_token($itr_category,'itr_no',$_SESSION['form_code'],$token_no);
	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	  
	   mysql_close($this->db);

}	
	
	
	public function update_income_tax_return($itr_no, $token_no, $date, $name_of_frim, $contitution, $name_of_authorised_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,  $nature_of_business,  $account_maintained, $lic_ppf, $ulip_mutul_funds, $education_fees, $housing_loan, $mediclaim, $donations , $rent_paid, $physically_handicapped, $details_of_investment_during_year, $details_of_assets_addition_during_year, $explanation_of_bank_accounts, $estimated_charges, $details_of_bank_accounts, $details_of_cash_deposited, $check_26_statment,$check_advance_tax_and_tds_details,$details_of_receipts_and_payments,$details_of_abnormal_transactions,$details_of_payment_of_statutory_dues,$housing_loan_other_loan_statements,$form_no_16,$if_capital_asset_sold_purchase_details,$if_nri_get_passport_copy,$bill_no,$bill_date,$amount,$prepared_by,$work_done_by, $approved_by,$itr_table_name,
	$details_of_investment_during_year,$pan_no_for_donation,$name_of_foundation,$donation_amount,$housing_loan_statements,$housing_loan_interest_amount,$housing_loan_principal_amount,$housing_other_loan_statements,$drawings_amount,$shares_sale_purchase_ledger,$sale_purchase_property_index2,$income_from_other_interest,$dividend,$other_income,$housing_loan_statements_other,$housing_property,$housing_property_amount,$interest_on_housing_loan_amount,$municipal_tax_paid_amount,$other_expeness_amount,$agricultural_income,$exempt_income,$if_nri_stay_182_days,$txt_chk_lic_ppf,$txt_chk_ulip_mutul_funds,$txt_chk_education_fees,$txt_chk_housing_loan,$txt_chk_mediclaim,$txt_chk_rent_paid,$txt_chk_physically_handicapped)
	{
	$date1=$this->dateconvert($date);
	$date2=$this->dateconvert($bill_date);
	
	if($name_of_frim!='' && $contitution!='' && $name_of_authorised_signatory!='') 
	{
	 $sq = "update $itr_table_name set date='$date1',token_no='$token_no',name_of_the_firm='$name_of_frim', constitution='$contitution', name_of_authorised_signatory='$name_of_authorised_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pincode='$pincode',nature_of_business='$nature_of_business',account_maintained_by='$account_maintained',lic_ppf='$lic_ppf',ulip_mutual_funds='$ulip_mutul_funds',educational_fees='$education_fees',housing_loan='$housing_loan',mediclaim='$mediclaim',donations='$donations' ,rent_paid='$rent_paid',physically_handicapped='$physically_handicapped',details_of_investment_during_year='$details_of_investment_during_year',details_of_assets_addition_during_year='$details_of_assets_addition_during_year',explanation_of_bank_accounts='$explanation_of_bank_accounts',estimated_charges='$estimated_charges',details_of_bank_accounts='$details_of_bank_accounts',details_of_cash_deposited='$details_of_cash_deposited',check26='$check_26_statment',chk_advance_tax_and_tds_details='$check_advance_tax_and_tds_details',details_of_receipts_and_payments='$details_of_receipts_and_payments',details_of_abnormal_transactions='$details_of_abnormal_transactions',details_of_payment_of_statutory_dues='$details_of_payment_of_statutory_dues',housing_loan_other_loan_statements='$housing_loan_other_loan_statements',form_no_16='$form_no_16',if_capital_asset_sold_purchase_details='$if_capital_asset_sold_purchase_details',if_nri_get_passport_copy='$if_nri_get_passport_copy',bill_no='$bill_no',bill_date='$date2',amount='$amount',prepared_by='$prepared_by',work_done_by='$work_done_by', approved_by='$approved_by',details_of_investment_during_year_one='$details_of_investment_during_year',pan_no_for_donation='$pan_no_for_donation',name_of_foundation='$name_of_foundation',donation_amount='$donation_amount',housing_loan_statements='$housing_loan_statements',housing_loan_interest_amount='$housing_loan_interest_amount',housing_loan_principal_amount='$housing_loan_principal_amount',housing_other_loan_statements_other='$housing_other_loan_statements',drawings_amount='$drawings_amount',shares_sale_purchase_ledger='$shares_sale_purchase_ledger',sale_purchase_property_index2='$sale_purchase_property_index2',income_from_other_interest='$income_from_other_interest',dividend='$dividend',other_income='$other_income',housing_loan_statements_other='$housing_loan_statements_other',housing_property 	='$housing_property',housing_property_amount='$housing_property_amount',interest_on_housing_loan_amount='$interest_on_housing_loan_amount',municipal_tax_paid_amount='$municipal_tax_paid_amount',other_expeness_amount ='$other_expeness_amount',agricultural_income='$agricultural_income',exempt_income='$exempt_income',if_nri_stay_182_days='$if_nri_stay_182_days',txt_chk_lic_ppf='$txt_chk_lic_ppf',txt_chk_ulip_mutul_funds='$txt_chk_ulip_mutul_funds',txt_chk_education_fees='$txt_chk_education_fees',txt_chk_housing_loan='$txt_chk_housing_loan',txt_chk_mediclaim='$txt_chk_mediclaim',txt_chk_rent_paid='$txt_chk_rent_paid',txt_chk_physically_handicapped='$txt_chk_physically_handicapped' where itr_no='$itr_no'";
	 
	// $date =date('Y/m/d');
	   
   
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo "Income Tax Return Record updated successfully!!!";
	  $this->forms_token($itr_table_name,'itr_no',$itr_no,$token_no);
	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	  
	   mysql_close($this->db);
}

///////////////////////////////////end function for income tax return////////////////////////////////////////



///////////////////////////////////function for rectification////////////////////////////////////////


public function add_rectification($regi_no,$date ,$token_no,$rg_name, $ay ,$cpc_no, $date_order , $incom_tax , $total_tax , $contact_no , $estimated_charges , 
 $client_reply ,$bill_date,$bill_amount,$reference_number, $prepared_by , $work_done_by, $cust_code, $year,$pan_number,$address1,$address2,$address3,$address4,$city,$state,$pincode,$date_of_birth,$type_of_notice,$depreciation,$tds_credit,$self_assessment_tax_credit,$difference_in_chapter_via,$non_issuance_of_refund,$difference_in_interest_calculation,$fbt,$difference_in_various_heads_of_income,$refund_of_current_year,$other,$date_of_receipt_of_the_notice,$due_date_for_replying_to_the_notice,$gorss_total_income,$details_of_original_return,$type_of_itr,$rectification_done_for_rejected,$tax_audit_applicable)
{

   if($regi_no!='' && $date!='' && $token_no!='select' && $rg_name!='')
  {
    $date1=$this->dateconvert($date);
    $date2=$this->dateconvert($bill_date);
    $date3=$this->dateconvert($date_of_birth);
    $date4=$this->dateconvert($date_of_receipt_of_the_notice);
    $date5=$this->dateconvert($due_date_for_replying_to_the_notice);
    $date6=$this->dateconvert($date_order);

 $sq = "insert into rectification values('$_SESSION[form_code]','$date1' ,'$token_no','$rg_name', '$ay' ,'$cpc_no', '$date6' ,'' , '$incom_tax' , '$total_tax' , '$contact_no' , '$estimated_charges' , '$client_reply' ,'$date2','$bill_amount','$reference_number', '$prepared_by' , '$work_done_by', '$cust_code', '$year','','$pan_number','','$address1','$address2','$address3','$address4','$city','$state','$pincode','$date3','$type_of_notice','$depreciation','$tds_credit','$self_assessment_tax_credit','$difference_in_chapter_via','$non_issuance_of_refund','$difference_in_interest_calculation','$fbt','$difference_in_various_heads_of_income','$refund_of_current_year','$other','$date4','$date5','$gorss_total_income','$details_of_original_return','$type_of_itr','$rectification_done_for_rejected','$tax_audit_applicable')";
 $res = $this->query($sq);
 
   if($res)
   {
     echo $_SESSION['form_code']." "."Record Of Rectification Saved Successfully";
	 $this->forms_token('rectification','regi_no',$_SESSION['form_code'],$token_no);
   }
  }
 else{ echo "Required Field Can't Be Left Blank"; }
 
   mysql_close($this->db);
 
} 


public function update_rectification($regi_no,$date ,$token_no,$rg_name, $ay ,$cpc_no, $date_order  , $incom_tax , $total_tax , $contact_no , $estimated_charges , $client_reply, $bill_date , $bill_amount,$reference_number,$prepared_by , $work_done_by,$address1,$address2,$address3,$address4,$city,$state,$pincode,$date_of_birth,$type_of_notice,$depreciation,$tds_credit,$self_assessment_tax_credit,$difference_in_chapter_via,$non_issuance_of_refund,$difference_in_interest_calculation,$fbt,$difference_in_various_heads_of_income,$refund_of_current_year,$other,$date_of_receipt_of_the_notice,$due_date_for_replying_to_the_notice,$gorss_total_income,$details_of_original_return,$type_of_itr,$rectification_done_for_rejected,$tax_audit_applicable)
 
 {
  $date1=$this->dateconvert($date);
  $date2=$this->dateconvert($bill_date);
  $date3=$this->dateconvert($date_of_birth);
  $date4=$this->dateconvert($date_of_receipt_of_the_notice);
  $date5=$this->dateconvert($due_date_for_replying_to_the_notice);
  $date6=$this->dateconvert($date_order);
  
 $sq = "update rectification set date='$date1',token_no='$token_no',rg_name='$rg_name',a_y='$ay' ,cpc_no='$cpc_no', date_order='$date6'  , incom_tax='$incom_tax' , total_tax='$total_tax' , contact_no='$contact_no' , estimated_charges='$estimated_charges' , client_reply='$client_reply',bill_date='$date2',bill_amount='$bill_amount',reference_number='$reference_number', work_done_by='$work_done_by',address1='$address1',address2='$address2',address3='$address3',address4='$address4',city='$city',state='$state',pincode='$pincode',
 date_of_birth='$date3',type_of_notice='$type_of_notice', depreciation='$depreciation',tds_credit='$tds_credit', self_assessment_tax_credit='$self_assessment_tax_credit',difference_in_chapter_via='$difference_in_chapter_via', non_issuance_of_refund='$non_issuance_of_refund',difference_in_interest_calculation='$difference_in_interest_calculation',fbt='$fbt',difference_in_various_heads_of_income='$difference_in_various_heads_of_income', refund_of_current_year='$refund_of_current_year',other='$other',date_of_receipt_of_the_notice='$date4',due_date_for_replying_to_the_notice='$date5',gorss_total_income='$gorss_total_income',details_of_original_return='$details_of_original_return',type_of_itr='$type_of_itr',rectification_done_for_rejected='$rectification_done_for_rejected',tax_audit_applicable='$tax_audit_applicable' where regi_no = '$regi_no'";
 $res = $this->query($sq);
 
	 if($res)
	 {
	   echo "Record Of Retification Updated Successfully";
	   $this->forms_token('rectification','regi_no',$regi_no,$token_no);
	 }
	 
	  mysql_close($this->db);
 }
 


 
 

///////////////////////////////////function for rectification////////////////////////////////////////


///////////////////////////////////function for income tax assessment////////////////////////////////////////


public function add_income_tax_assessment($ita,$date,$token_no,$name_firm,$radio_constitution,$name_authorised_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$rd_get_qutioniare_income_tax/*,$rd_prepare_answer_per_qutioniare*/,$rd_copy_balace_sheet_profit_loss/*,$rd_prepare_letter_authority*/,$rd_get_details_invesment,$get_details_invesment_text,$rd_get_details_assets,$get_details_assets_text/*,$rd_arrange_supporting_bill,$arrange_supporting_bill_text*/,$estimated_charges,$rd_details_bank_accounts,$rd_details_cash_details,$rd_check_26_statement,$check_26_statement_text/*,$rd_check_advance_tax,$check_advance_tax_text*/,$any_other_information,$bill_no,$bill_date,$amount,$prepared_by,$work_done_by,$cust_code,$year,$pan_number,$arrange_supporting_bill_text)
 {
    $date1=$this->dateconvert($date);
	$bill_date1=$this->dateconvert($bill_date);		
    if ($ita!='' && $date!='' && $token_no!='' && $name_firm!='' && $radio_constitution!='' && $name_authorised_signatory!='')
	{	
	$sq = "insert into income_tax_assessment values('$_SESSION[form_code]','$date1','$token_no','$name_firm','$radio_constitution','$name_authorised_signatory','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pincode','$rd_get_qutioniare_income_tax','$rd_copy_balace_sheet_profit_loss','$rd_get_details_invesment','$get_details_invesment_text','$rd_get_details_assets','$get_details_assets_text','$estimated_charges','$rd_details_bank_accounts','$rd_details_cash_details','$rd_check_26_statement','$check_26_statement_text','$any_other_information','$bill_no','$bill_date1','$amount','$prepared_by','$work_done_by','$cust_code','$year','$pan_number','','','$arrange_supporting_bill_text')";
	
	$res = $this->query($sq);
	
		 if($res)
		 {
		   echo $_SESSION['form_code']." "."Record Of Income Tax Assessment Saved Successfully";
		   $this->forms_token('income_tax_assessment','ita',$_SESSION['form_code'],$token_no);
		 }
	 }
	else
		{echo "Required Fields Can't Be Left Blank";}
		
	mysql_close($this->db);
	 
	
 }
 
 
public function update_income_tax_assessment($ita,$date,$token_no,$name_firm,$radio_constitution,$name_authorised_signatory,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$rd_get_qutioniare_income_tax,/*$rd_prepare_answer_per_qutioniare,*/$rd_copy_balace_sheet_profit_loss/*,$rd_prepare_letter_authority*/,$rd_get_details_invesment,$get_details_invesment_text,$rd_get_details_assets,$get_details_assets_text/*,$rd_arrange_supporting_bill,$arrange_supporting_bill_text*/,$estimated_charges,$rd_details_bank_accounts,$rd_details_cash_details,$rd_check_26_statement,$check_26_statement_text,/*$rd_check_advance_tax,$check_advance_tax_text,*/$any_other_information,$bill_no,$bill_date,$amount,$prepared_by,$work_done_by,$year,$arrange_supporting_bill_text)
 {
    $date1=$this->dateconvert($date);
	$bill_date1=$this->dateconvert($bill_date);		
    if ($ita!='' && $date!='' && $token_no!='' && $name_firm!='' && $radio_constitution!='' && $name_authorised_signatory!='')
	{	
	
	$sq = "update income_tax_assessment set date='$date1',name_firm='$name_firm',radio_constitution='$radio_constitution',name_authorised_signatory='$name_authorised_signatory',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pincode='$pincode',rd_get_qutioniare_income_tax='$rd_get_qutioniare_income_tax',rd_copy_balace_sheet_profit_loss='$rd_copy_balace_sheet_profit_loss',rd_get_details_invesment='$rd_get_details_invesment',get_details_invesment_text='$get_details_invesment_text',rd_get_details_assets='$rd_get_details_assets',get_details_assets_text='$get_details_assets_text',estimated_charges='$estimated_charges',rd_details_bank_accounts='$rd_details_bank_accounts',rd_details_cash_details='$rd_details_cash_details',rd_check_26_statement='$rd_check_26_statement',check_26_statement_text='$check_26_statement_text',any_other_information='$any_other_information',bill_no='$bill_no',bill_date='$bill_date1',amount='$amount',prepared_by='$prepared_by',work_done_by='$work_done_by',arrange_supporting_bill_text='$arrange_supporting_bill_text' where ita='$ita'";
	
	$res = $this->query($sq);
	
		 if($res)
		 {
		   echo "Income Tax Assessment Update Successfully";
		   $this->forms_token('income_tax_assessment','ita',$ita,$token_no);
		 }
	 }
	else
		{echo "Required Fields Can't Be Left Blank";}
		
		mysql_close($this->db);
	 
	
 }

///////////////////////////////////end function for income tax assessment////////////////////////////////////////



///////////////////////////////////function for etds filling and return////////////////////////////////////////

public function add_etds_filing($etf_no, $token_no, $date, $name_of_frim, $tan_number,$address1,$address2,$address3,$address4,$city,$state,$pincode, $pan_no,$financial_year, $cust_code,$type_of_return, $information_about_return, $rate_of_tds_contractors,$amount_paid_contractors,$amount_deducted_as_tds_contractors,$rate_of_tds_interest,$amount_paid_interest,$amount_deducted_as_tds_interest,$rate_of_tds_commission_brokerage,$amount_paid_commission_brokerage,$amount_deducted_as_tds_commission_brokerage,$rate_of_tds_professional_fess,$amount_paid_professional_fess,$amount_deducted_as_tds_professional_fess,$rate_of_tds_rent,$amount_paid_rent,$amount_deducted_as_tds_rent, $rate_of_tds_salary,$amount_paid_salary,$amount_deducted_as_tds_salary,$rate_of_tds_other,$amount_paid_other,$amount_deducted_as_tds_other,$details_of_tds_payment_made,$bank_name,$account_no,$estimated_charges, $bill_no,$bill_date, $amount,$prepared_by, $work_done_by, $approved_by,$total_rate_of_tds,$total_amount_paid,$total_amount_deducted_as_tds,$branch_of_bank,$amount_of_cheque)
	{
	//echo "in insert";
	if($etf_no!='' && $token_no!='select' && $name_of_frim!=''  ) 
	{
	$date1=$this->dateconvert($date);
	$date_bill=$this->dateconvert($bill_date);
    
	 $sq = "insert into e_tds_filing values('$_SESSION[form_code]','$date1','$token_no','$name_of_frim', '$tan_number','$address1','$address2','$address3','$address4','$city','$state','$pincode','$pan_no','$financial_year','$cust_code', '$type_of_return', '$information_about_return', '$rate_of_tds_contractors','$amount_paid_contractors', '$amount_deducted_as_tds_contractors','$rate_of_tds_interest','$amount_paid_interest','$amount_deducted_as_tds_interest','$rate_of_tds_commission_brokerage','$amount_paid_commission_brokerage','$amount_deducted_as_tds_commission_brokerage','$rate_of_tds_professional_fess','$amount_paid_professional_fess','$amount_deducted_as_tds_professional_fess','$rate_of_tds_rent','$amount_paid_rent','$amount_deducted_as_tds_rent', '$rate_of_tds_salary','$amount_paid_salary','$amount_deducted_as_tds_salary','$rate_of_tds_other','$amount_paid_other','$amount_deducted_as_tds_other','$details_of_tds_payment_made','$bank_name','$account_no','$estimated_charges', '$bill_no','$date_bill', '$amount','$prepared_by', '$work_done_by','$approved_by','','','$total_rate_of_tds','$total_amount_paid','$total_amount_deducted_as_tds','$branch_of_bank','$amount_of_cheque')";
	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo $_SESSION['form_code']." "."E-TDS Record Added successfully!!!";
	  	     $this->forms_token('e_tds_filing','etf_no',$_SESSION['form_code'],$token_no);

	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	  
	  mysql_close($this->db);
}
	
	
	
	
public function update_etds_filing($etf_no, $token_no, $date, $name_of_frim, $tan_number,$address1,$address2,$address3,$address4,$city,$state,$pincode, $pan_no,$financial_year, $cust_code,$type_of_return, $information_about_return, $rate_of_tds_contractors,$amount_paid_contractors,$amount_deducted_as_tds_contractors,$rate_of_tds_interest,$amount_paid_interest,$amount_deducted_as_tds_interest,$rate_of_tds_commission_brokerage,$amount_paid_commission_brokerage,$amount_deducted_as_tds_commission_brokerage,$rate_of_tds_professional_fess,$amount_paid_professional_fess,$amount_deducted_as_tds_professional_fess,$rate_of_tds_rent,$amount_paid_rent,$amount_deducted_as_tds_rent, $rate_of_tds_salary,$amount_paid_salary,$amount_deducted_as_tds_salary,$rate_of_tds_other,$amount_paid_other,$amount_deducted_as_tds_other,$details_of_tds_payment_made,$bank_name,$account_no,$estimated_charges, $bill_no,$bill_date, $amount,$prepared_by, $work_done_by, $approved_by,$total_rate_of_tds,$total_amount_paid,$total_amount_deducted_as_tds,$branch_of_bank,$amount_of_cheque)
	{
	//echo "in insert";
	if($etf_no!='' && $token_no!='Select' && $name_of_frim!=''  ) 
	{
     $date1=$this->dateconvert($date);
	$date_bill=$this->dateconvert($bill_date);
	 $sq = "update e_tds_filing set date='$date1', token_no ='$token_no',name_of_the_firm ='$name_of_frim', tan_no='$tan_number',address1='$address1',address2='$address2',address3='$address3',address4='$address4',city='$city',state='$state',pincode='$pincode',pan_no='$pan_no',year='$financial_year',cust_code='$cust_code',type_of_return='$type_of_return',information_about_return='$information_about_return',rate_of_tds_contractors='$rate_of_tds_contractors',amount_paid_contractors='$amount_paid_contractors',amount_deducted_as_tds_contractors='$amount_deducted_as_tds_contractors',rate_of_tds_interest='$rate_of_tds_interest',amount_paid_interest='$amount_paid_interest',amount_deducted_as_tds_interest='$amount_deducted_as_tds_interest',rate_of_tds_commission_brokerage='$rate_of_tds_commission_brokerage',amount_paid_commission_brokerage='$amount_paid_commission_brokerage',amount_deducted_as_tds_commission_brokerage='$amount_deducted_as_tds_commission_brokerage',rate_of_tds_professional_fess='$rate_of_tds_professional_fess',amount_paid_professional_fess='$amount_paid_professional_fess',amount_deducted_as_tds_professional_fess='$amount_deducted_as_tds_professional_fess',rate_of_tds_rent='$rate_of_tds_rent',amount_paid_rent='$amount_paid_rent',amount_deducted_as_tds_rent='$amount_deducted_as_tds_rent', rate_of_tds_salary='$rate_of_tds_salary',amount_paid_salary='$amount_paid_salary',amount_deducted_as_tds_salary='$amount_deducted_as_tds_salary',rate_of_tds_other='$rate_of_tds_other',amount_paid_other='$amount_paid_other',amount_deducted_as_tds_other='$amount_deducted_as_tds_other',details_of_tds_payment_made='$details_of_tds_payment_made',bank_name='$bank_name',account_no='$account_no',estimated_charges='$estimated_charges',bill_no='$bill_no',bill_date ='$date_bill', amount='$amount',prepared_by='$prepared_by',work_done_by='$work_done_by',approved_by='$approved_by',total_rate_of_tds='$total_rate_of_tds',total_amount_paid='$total_amount_paid',total_amount_deducted_as_tds='$total_amount_deducted_as_tds',branch_of_bank='$branch_of_bank',amount_of_cheque='$amount_of_cheque' where etf_no='$etf_no'";
	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "E-TDS Record updated successfully!!!";
  	     $this->forms_token('e_tds_filing','etf_no',$etf_no,$token_no);
	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	  
	  mysql_close($this->db);
}



///////////////////////////////////end function for etds filling and return////////////////////////////////////////


///////////////////////////////////function pan register////////////////////////////////////////

public function add_pan_register($pr_no,$date,$token_no,$name,$name_of_father,$date_of_birth,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$financial_year,$cust_code,$address_of_communication,$ration_card,$election_card,$passport,$bank_account_passbook,$main_page_transaction_page,$photo,$proof_of_date_of_birth,$deed_of_partnership,$certificate_of_incorporation,$trust,$trust_deed_and_registration_certificate,$society_registration_certificate,$deed_of_association_of_persons,$estimated_charges,$prepared_by,$work_done_by)
{
$date1=$this->dateconvert($date);
$date_of_birth1=$this->dateconvert($date_of_birth);

 $sq = "insert into pan_register values('$_SESSION[form_code]','$date1','$token_no','$name','$name_of_father','$date_of_birth1','$address_of_business_place1','$address_of_business_place2','$address_of_business_place3','$address_of_business_place4','$city','$state','$pincode','$pan_no','$financial_year','$cust_code','$address_of_communication','$ration_card','$election_card','$passport','$bank_account_passbook','$main_page_transaction_page','$photo','$proof_of_date_of_birth','$deed_of_partnership','$certificate_of_incorporation','$trust','$trust_deed_and_registration_certificate','$society_registration_certificate','$deed_of_association_of_persons','$estimated_charges','$prepared_by','$work_done_by','','')";

 $res = $this->query($sq);
 
 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of PAN Register Added Successfully";
      $this->forms_token('pan_register','pr_no',$_SESSION['form_code'],$token_no);

 }
 
 	  mysql_close($this->db);

}



public function update_pan_register($pr_no,$date,$token_no,$name,$name_of_father,$date_of_birth,$address_of_business_place1,$address_of_business_place2,$address_of_business_place3,$address_of_business_place4,$city,$state,$pincode,$pan_no,$financial_year,$cust_code,$address_of_communication,$ration_card,$election_card,$passport,$bank_account_passbook,$main_page_transaction_page,$photo,$proof_of_date_of_birth,$deed_of_partnership,$certificate_of_incorporation,$trust_deed_and_registration_certificate,$society_registration_certificate,$deed_of_association_of_persons,$estimated_charges,$prepared_by,$work_done_by)
{
$date1=$this->dateconvert($date);
$date_of_birth1=$this->dateconvert($date_of_birth);

 $sq = "update pan_register set pr_no='$pr_no',date='$date1',token_no='$token_no',name='$name',name_of_father='$name_of_father',date_of_birth='$date_of_birth1',ration_card='$ration_card',election_card='$election_card',passport='$passport',bank_account_passbook='$bank_account_passbook',main_page_transaction_page='$main_page_transaction_page',photo='$photo',proof_of_date_of_birth='$proof_of_date_of_birth',deed_of_partnership='$deed_of_partnership',certificate_of_incorporation='$certificate_of_incorporation',trust_deed_and_registration_certificate='$trust_deed_and_registration_certificate',society_registration_certificate='$society_registration_certificate',deed_of_association_of_persons='$deed_of_association_of_persons',estimated_charges='$estimated_charges',prepared_by='$prepared_by',work_done_by='$work_done_by',address_of_business_place1='$address_of_business_place1',address_of_business_place2='$address_of_business_place2',address_of_business_place3='$address_of_business_place3',address_of_business_place4='$address_of_business_place4',city='$city',state='$state',pincode='$pincode',pan_number='$pan_no',year='$financial_year',cust_code='$cust_code',address_of_communication='$address_of_communication' where pr_no='$pr_no'";

 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of PAN register Updated Successfully";
   $this->forms_token('pan_register','pr_no',$pr_no,$token_no);
 }
 
 mysql_close($this->db);
 
}


///////////////////////////////////end function pan register////////////////////////////////////////


///////////////////////////////////function tan register////////////////////////////////////////



public function add_tan_register($tr_no,$date,$token_no,$name,$name_of_partner_director_proprietor,$date_of_incorporation,$address1,$address2,$address3,$address4,$city,$state,$pincode,$pan_no,$financial_year,$cust_code,$address_of_communication,$ration_card,$election_card,$passport,$bank_account_passbook,$main_page_transaction_page,$other,$pan_card_xerox,$deed_of_partnership,$certificate_of_incorporation,$trust,$trust_deed_and_registration_certificate,$society_registration_certificate,$deed_of_association_of_persons,$estimated_charges,$prepared_by,$work_done_by)
{
if ($tr_no!='' && $date!='' && $token_no!='' && $name!='' && $date_of_incorporation!='' && $address1!='')
{	
    $date1=$this->dateconvert($date);
    $date_incorporation=$this->dateconvert($date_of_incorporation);
 $sq = "insert into tan_register values('$_SESSION[form_code]','$date1','$token_no','$name','$name_of_partner_director_proprietor','$date_incorporation','$address1','$address2','$address3','$address4','$city','$state','$pincode','$pan_no','$financial_year','$cust_code','$address_of_communication','$ration_card','$election_card','$passport','$bank_account_passbook','$main_page_transaction_page','$other','$pan_card_xerox','$deed_of_partnership','$certificate_of_incorporation','$trust','$trust_deed_and_registration_certificate','$society_registration_certificate','$deed_of_association_of_persons','$estimated_charges','$prepared_by','$work_done_by','','')";

 $res = $this->query($sq);
 
 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of TAN Register Added Successfully";
         $this->forms_token('tan_register','tr_no',$_SESSION['form_code'],$token_no);

 }
}
else
	{echo "Required Fields Can't Be Left Blank";  }
	 mysql_close($this->db);

}



public function update_tan_register($tr_no,$date,$token_no,$name,$name_of_partner_director_proprietor,$date_of_incorporation,$address1,$address2,$address3,$address4,$city,$state,$pincode,$pan_no,$financial_year,$cust_code,$address_of_communication,$ration_card,$election_card,$passport,$bank_account_passbook,$main_page_transaction_page,$pan_card_xerox,$deed_of_partnership,$certificate_of_incorporation,$trust,$trust_deed_and_registration_certificate,$society_registration_certificate,$deed_of_association_of_persons,$estimated_charges,$prepared_by,$work_done_by)
{
    $date1=$this->dateconvert($date);
    $date_incorporation=$this->dateconvert($date_of_incorporation);
	
$sq = "update tan_register set tr_no='$tr_no',date='$date1',token_no='$token_no',name='$name',name_of_partner_director_proprietor='$name_of_partner_director_proprietor',date_of_incorporation='$date_incorporation',ration_card='$ration_card',election_card='$election_card',passport='$passport',bank_account_passbook='$bank_account_passbook',main_page_transaction_page='$main_page_transaction_page',pan_card_xerox='$pan_card_xerox',deed_of_partnership='$deed_of_partnership',certificate_of_incorporation='$certificate_of_incorporation',trust_deed_and_registration_certificate='$trust_deed_and_registration_certificate',society_registration_certificate='$society_registration_certificate',deed_of_association_of_persons='$deed_of_association_of_persons',estimated_charges='$estimated_charges',prepared_by='$prepared_by',work_done_by='$work_done_by',address1='$address1',address2='$address2',address3='$address3',address4='$address4',city='$city',state='$state',pincode='$pincode',pan_number='$pan_no',year='$financial_year',cust_code='$cust_code',address_of_communication='$address_of_communication',trust='$trust' where tr_no='$tr_no'";


$res = $this->query($sq);
 
if($res)
 {
   echo "Record Of TAN register updated Successfully";
      $this->forms_token('tan_register','tr_no',$tr_no,$token_no);

 }
 
  mysql_close($this->db);
 
}
	
	
	
	
///////////////////////////////////end function tan register////////////////////////////////////////



///////////////////////////////////function pan duplicate reprint////////////////////////////////////////

public function add_pan_duplicate_reprint($pr_no,$date,$token_no,$name,$name_of_father,$date_of_birth,$address1,$address2,$address3,$address4,$city,$state,$pin_code,$pan_no,$year,$cust_code,$ration_card,$election_card,$passport,$bank_account_passbook,$main_page_transaction_page,$photo,$copy_of_pan,$copy_of_pan,$certificate_of_incorporation,$trust_deed_and_registration_certificate,$society_registration_certificate,$deed_of_association_of_persons,$estimated_charges,$prepared_by,$work_done_by)
{
$date1=$this->dateconvert($date);
$date_birth=$this->dateconvert($date_of_birth);
 $sq = "insert into pan_duplicate_reprint values('$_SESSION[form_code]','$date1','$token_no','$name','$name_of_father','$date_birth','$address1','$address2','$address3','$address4','$city','$state','$pin_code','$pan_no','$year','$cust_code','$ration_card','$election_card','$passport','$bank_account_passbook','$main_page_transaction_page','$photo','$copy_of_pan','$copy_of_pan','$certificate_of_incorporation','$trust_deed_and_registration_certificate','$society_registration_certificate','$deed_of_association_of_persons','$estimated_charges','$prepared_by','$work_done_by','','')";

 $res = $this->query($sq);
 
 if($res)
 {
   echo $_SESSION['form_code']." "."Record Of PAN Register Added Successfully";
   $this->forms_token('pan_duplicate_reprint','pr_d_no',$_SESSION['form_code'],$token_no);
 }
 
 mysql_close($this->db);
}


public function update_pan_duplicate_reprint($pr_no,$date,$token_no,$name,$name_of_father,$date_of_birth,$address1,$address2,$address3,$address4,$city,$state,$pincode,$pan_no,$ration_card,$election_card,$passport,$bank_account_passbook,$main_page_transaction_page,$photo,$copy_of_pan,$deed_of_partnership,$certificate_of_incorporation,$trust_deed_and_registration_certificate,$society_registration_certificate,$deed_of_association_of_persons,$estimated_charges,$prepared_by,$work_done_by)
{
$date1=$this->dateconvert($date);
$date_birth=$this->dateconvert($date_of_birth);
 $sq = "update pan_duplicate_reprint set pr_d_no='$pr_no',date='$date1',token_no='$token_no',name='$name',name_of_father='$name_of_father',date_of_birth='$date_birth',address1='$address1',address2='$address2',address3='$address3',address4='$address4' ,city='$city' , state='$state' ,pin_code='$pincode',pan_number='$pan_no' ,ration_card='$ration_card',election_card='$election_card' ,passport='$passport' ,bank_account_passbook='$bank_account_passbook' ,main_page_transaction_page='$main_page_transaction_page' ,photo='$photo',copy_of_pan='$copy_of_pan',deed_of_partnership='$deed_of_partnership',certificate_of_incorporation='$certificate_of_incorporation',trust_deed_and_registration_certificate='$trust_deed_and_registration_certificate',society_registration_certificate='$society_registration_certificate',deed_of_association_of_persons='$deed_of_association_of_persons',estimated_charges='$estimated_charges',prepared_by='$prepared_by',work_done_by='$work_done_by' where pr_d_no='$pr_no'";

 $res = $this->query($sq);
 
 if($res)
 {
   echo "Record Of PAN Duplicate/Reprint Updated Successfully";
   $this->forms_token('pan_duplicate_reprint','pr_d_no',$pr_no,$token_no);
 }
 
 mysql_close($this->db);
 
}


///////////////////////////////////end function pan duplicate reprint////////////////////////////////////////




 //////////////////////////generic remarks/////////////////////////////////////////	
public function generic_remarks($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key,$add_or_update,$start_code)
{
	$intime = time();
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
$primary_key1 = $start_code.$var;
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
//echo $_SESSION['form_code'];
	
	
	$sq1 = "insert into generic_remarks values ('$tablename','$primary_field','$_SESSION[form_code]','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','')";
	$res=$this->query($sq1);
	if ($res)
		echo "Remark Added Successfully";
	mysql_close($this->db);
}


//generic approve authorize functions
public function generic_hod($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key)
{
	$sq = "update $tablename set generic_status='Approved By HOD' where $primary_field='$primary_key'";
	$res=$this->query($sq);
	$intime = time();	
	$date1=$this->dateconvert($date);
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Accepted','')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Approved By Hod Successfully";
}

public function generic_approve($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key)
{
	$sq = "update $tablename set generic_status='Approved By Manager' where $primary_field='$primary_key'";
	$res=$this->query($sq);
	$intime = time();
	$date1=$this->dateconvert($date);	
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Accepted','')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Approved By Manager Successfully";
}

public function generic_gm($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key)
{
	$sq = "update $tablename set generic_status='Approved By GM' where $primary_field='$primary_key'";
	$res=$this->query($sq);
	$intime = time();
	$date1=$this->dateconvert($date);
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Accepted','')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Approved By GM Successfully";
}

public function generic_authorize($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key)
{
	$sq = "update $tablename set generic_status='Authorized By Admin' where $primary_field='$primary_key'";
	$res=$this->query($sq);
	$intime = time();
	$date1=$this->dateconvert($date);
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Accepted','')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Authorized Successfully";
}  


public function generic_reject($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key)
{
	$chk_status = mysql_fetch_assoc(mysql_query("select generic_status from $tablename where $primary_field='$primary_key'"));
	if ($chk_status['generic_status']=='Approved By GM')
	{	$sq = "update $tablename set generic_status='Approved By Manager' where $primary_field='$primary_key'";	}
	else if ($chk_status['generic_status']=='Approved By Manager')
	{	$sq = "update $tablename set generic_status='Approved By HOD' where $primary_field='$primary_key'";	}	
	else if ($chk_status['generic_status']=='Approved By HOD')
	{	$sq = "update $tablename set generic_status='' where $primary_field='$primary_key'";	}	
	$res=$this->query($sq);
	$intime = time();
	$date1 = $this->dateconvert($date);
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Rejected','')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Rejected Successfully";
	mysql_close($this->db);		
}
//generic approve authorize functions


// form complete forms
public function complete_forms($table_name,$primary_field,$form_code)
{
	$sq = "update $table_name set form_status='Complete' where $primary_field='$form_code'";
	$res=$this->query($sq);

	if ($res )
		echo "Form Completed Successfully";
} //end of complete forms


//complete token
public function complete_token($token_no)
	{
	      $status = 'Complete';
	      $outtime = time();
	  $sq = "update client_info set status='$status',out_time='$outtime' where token_no='$token_no'";
	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	  $value = FALSE;
	  echo "ERROR";
	 }
     else 
	  {	  
	  echo "Token Completed Successfully !!-".$token_no;
	   $value = TRUE;
	   RETURN $value;
	  }
	 
	  mysql_close($this->db);
	 }
	 
	 //end complete token
	 
	 
  // form forms to token 
public function forms_token($table_name,$primary_field,$form_code,$token_no)
{
    $sq_seach_token = mysql_query("select * from forms_token where token_no='$token_no'");
	//echo "Records ".mysql_num_rows($sq_seach_token);
	if((mysql_num_rows($sq_seach_token))>0)
	{
	//echo "REmove This message ";
	}
	else
	{
	  $sq = "insert into forms_token values('$table_name','$primary_field','$form_code','$token_no','')";
	  $res=$this->query($sq);

	 // echo "Inserted successfully";
	
	}

	//if ($res )
		
} //end forms to token
  
  

}//model class ends

?>

