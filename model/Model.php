
<?PHP

$attachment_folder_name ='';
if(!isset($_SESSION))
 session_start();

/*if (file_exists("databases.xml")) 
{
$xml = simplexml_load_file("databases.xml");
}
else if(file_exists("model/databases.xml")) 
{
$xml = simplexml_load_file("model/databases.xml");
}
else if(file_exists("../model/databases.xml")) 
{
$xml = simplexml_load_file("../model/databases.xml");
}
else
{
  echo "Failed to open XML";
  exit(0);
}


  $server = "localhost";
  $_SESSION['server'] = $server;
  $uname = "root";
  $_SESSION['uname'] = $uname;
  $password = "";
  $_SESSION['pass'] = $password;
  //echo $server;
  mysql_connect($server, $uname, $password);
  $dbname = $_SESSION['company_name'];
  $_SESSION['dbname'] = $dbname;
  mysql_select_db($dbname) or die("Unable to connect db");
 


$array = array();
foreach($xml->children() as $child)
{   
   foreach($child->children() as $child1)
   {
     //echo $child->getName()." company name ".$_SESSION['company_name']."<br>";
     if($child->getName() == $_SESSION['company_name'])
	  {
	   //echo "xls ".$_SESSION['company_name']."<br>";
	  	array_push($array, $child1);
	  }
   }























}*/


//////////////////////////////////////////read database and attachment folder name/////////////////////////////////
ini_set("error_reporting", E_ALL & ~E_DEPRECATED);
$xml = new DOMDocument('1.0', 'utf-8');
$xml->formatOutput = true;
$xml->preserveWhiteSpace = false;
//$xml->load("E:/wamp/www/Token_system/model/databases.xml");
//$xml->load("model/databases.xml");

if (file_exists("databases.xml")) 
{
//echo "here";
$xml->load("databases.xml");
}
else if(file_exists("model/databases.xml")) 
{
//echo "here1";
$xml->load("model/databases.xml");
}
else if(file_exists("../model/databases.xml")) 
{
//echo "here2";
$xml->load("../model/databases.xml");
}
else
{
  echo "Failed to open XML";
  exit(0);
}



$arr = array();
//$xml_1 = simplexml_load_file("E:/wamp/www/Token_system/model/databases.xml");
//$xml_1 = simplexml_load_file("model/databases.xml");

if (file_exists("databases.xml")) 
{
$xml_1 = simplexml_load_file("databases.xml");
}
else if(file_exists("model/databases.xml")) 
{
$xml_1 = simplexml_load_file("model/databases.xml");
}
else if(file_exists("../model/databases.xml")) 
{
$xml_1 = simplexml_load_file("../model/databases.xml");
}
else
{
  echo "Failed to open XML";
  exit(0);
}


foreach($xml_1->children() as $child)
{   		
	$element = $xml->getElementsByTagName($child->getName())->item(0);	
	//echo $database->nodeValue; 
	if($child->getName() == $_SESSION['company_name'])
	{ 
		//echo $child->getName();
		$database = $element->getElementsByTagName('database_name')->item(0);
		$attachment_folder = $element->getElementsByTagName('attachment_folder_new_name')->item(0);		
		$dbname = $database->nodeValue;
                 // echo $dbname;
		$attachment_folder_name = $attachment_folder->nodeValue;
		$_SESSION['dbname'] = $dbname;
		$_SESSION['attachment_folder_name'] = $attachment_folder_name;
		//echo $attachment_folder_name;
	}
}







//////////////////////////////////////////end read database and attachment folder name/////////////////////////////////

//$link = mysql_connect('localhost', 'root', 'xampp123');
$link = mysql_connect('localhost', 'root', '');
if (!$link) 
{
    die('Could not connect: ' . mysql_error());
	exit();
}

//echo $dbname;
mysql_select_db($dbname) or die("Unable to connect db");


//echo "attachment folder name".$array[1];
//$attachment_folder_name = (string)$array[1];


if($attachment_folder_name !='')
	$_SESSION['attachment_folder_name'] = $attachment_folder_name;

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
          $result = MYSQL_QUERY ($sql, $this->db) or DIE ("Invalid query: " . MYSQL_ERROR());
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
     ///////////////////////////////////////////////
	
	




public function addclient($token_no, $date, $client_name, $visitors_name, $company, $contact_no,  $intime,  $outtime, $email, $client_reply, $status, $department, $visitor_remark, $office_remark,$attended_by,$tan_reg,$pan_reg, $shopact_renewal,$shopact_reg,$shopact_cancellation,$income_tax_return,$vat_reg, $type_of_ct,$mobile_no,$form_name,$year)
	{

	//echo "in insert";
           if($form_name!='select' && strlen($year)!=9)
	{ echo "Please Enter Currect Financial Year";
	  exit(0);
	}
	if($token_no!='' && $visitors_name!='' && $date!='' && $client_name!='' && $type_of_ct!='Select' && $department!='Select' && $intime!='') 
	{
	
 $tempcount = 0;  
 date_default_timezone_set('Asia/Calcutta');                                                 
 if($type_of_ct == "Outside Visit")
 {
        
 	$intime = strtotime("$date $intime");
	if($outtime!='')
	{
 	date_default_timezone_set('Asia/Calcutta');
    	$outtime = strtotime("$date $outtime");
		$diff = $outtime - $intime;
		if($diff < 0)
		{
		  echo "Out time can not be less than In time";
		  exit(0);
		}
		//$outtime = $outtime-19800;
		//$intime = $intime-19800;
	}
	
 }
 else
 {
   $intime = time(); 
 }
 //echo "sec=".$outtime;
 $code = $token_no;
 $count = 0;
$sql=mysql_query("SELECT token_no from client_info order by token_no");
  while($row = mysql_fetch_assoc($sql))
   {
   $count = $count + 1;
   }
    $var = $count + 1;
   $code = 'T'.$var;
   


   $date=$this->dateconvert($date);
	 $sq = "insert into client_info values ('$code', '$date', '$client_name', '$company', '$contact_no', '$visitors_name', '$mobile_no', '$intime', '$outtime', '$email', '$client_reply', '$tan_reg','$pan_reg', '$shopact_renewal', '$shopact_reg', '$shopact_cancellation', '$income_tax_return', '$vat_reg', '$status', '$department', '$visitor_remark', '$type_of_ct', '$office_remark', '$attended_by','', '$tempcount', '', '', '', '', '', '','$form_name','$year','')";
	 $_SESSION['token_no'] = $code;
	$date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo $code." Token added successfully!!!";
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
	
	
	public function updateclient($token_no, $date,  $client_name, $visitors_name, $company, $contact_no,  $intime,  $outtime, $email, $client_reply, $status,$department, $visitor_remark, $office_remark, $attended_by,$tan_reg,$pan_reg,$shopact_reg, $shopact_renewal,$shopact_cancellation,$income_tax_return,$vat_reg, $type_of_ct, $mobile, $assigned_to,$form_name,$year)
	{
	//echo "in insert";

$date=$this->dateconvert($date);
	if($form_name!='select' && strlen($year)!=9)
	{ echo "Please Enter Currect Financial Year";
	  exit(0);
	}

	if($token_no!='' && $type_of_ct != 'Select') 








	{
	
	$current_date = date('Y-m-d'); 
 	date_default_timezone_set('Asia/Calcutta');
	
	 if($type_of_ct == 'Outside Visit')
	{
		   $outtime = strtotime("$current_date $outtime");
		   //validation
		   $intime = strtotime("$date $intime");
		   
			if($outtime!='')
			{
    			//$outtime = strtotime("$current_date $outtime");
				$diff = $outtime - $intime;
				//echo " ".$diff;
				if($diff < 0)
				{
		 		 echo "Out time can not be less than In time";
		  		 exit(0);
		    }
	        }
	}
		
	$sq1 = mysql_query("select * from client_info where token_no='$token_no'");
	while($r = mysql_fetch_assoc($sq1))
	{
	
	    if($r['client_type'] != 'Outside Visit')
		{
	    	if($r['status'] == 'Complete')
			{
	       		$outtime = $r['out_time'];
			}
			else
			{    
	  		 	$outtime = time();
			}
		}
	}
	 
	 $sq = "update client_info set date='$date', client_name='$client_name', visitors_name='$visitors_name', company='$company',contact_no='$contact_no', mob_no='$mobile', out_time='$outtime', email='$email', client_replay='$client_reply', status='$status', visitor_remark='$visitor_remark', office_remark='$office_remark', attended_by='$attended_by', tan_reg='$tan_reg', pan_reg='$pan_reg', shopact_reg='$shopact_reg', shopact_renewal ='$shopact_renewal', shopact_cancellation ='$shopact_cancellation', income_tax_return='$income_tax_return', vat_reg='$vat_reg', department='$department', client_type='$type_of_ct', assigned_to='$assigned_to',form_name='$form_name',year='$year' where token_no='$token_no'";
	 
 	$_SESSION['token_no'] = $token_no;
	$date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Token updated successfully!!!";
	   $value = TRUE;
	   RETURN $value;
	  }
	  }
	  else
	  {
	    echo "Required field can not be left blank";
	  }
  	  mysql_close($this->db);
}
	
	
	public function addcustomer($cust_code, $cust_name,$cust_group, $company, $address_1,  $address_2,  $address_3,  $address_4,$res_address_1,$res_address_2,$res_address_3,$res_address_4,$city, $pin_code, $state, $country,$res_city,$res_pin_code,$res_state,$res_country, $phone, $person_name, $b_date, $email, $alternate_email, $contact_no, $alt_contact_no, $category, $work_category, $pan, $tan_no, $service_tax_no,$din,$digital_no,$status,$file,$regis_date,$dist_frm_office)
{    $b_date1=$this->dateconvert($b_date);
        $regis_date1=$this->dateconvert($regis_date);

	//echo "in insert";
	$cust_group ='';
	if($cust_name!='' && $address_1!='' && $email!='' && $phone!='')
	{
			if($_SESSION['user_role']=='Admin' || $_SESSION['user_role']=='Manager')
			{	 
			
			}
			else
			{
					if($pan == '')
					{
							echo "PAN is mandatory";
							exit(0);
					}
			}
			if ($pan!='')
			{
					$sqduplicate_custname = mysql_query("select * from customer_master where pan_no='$pan'");
					if($row_duplicate = mysql_fetch_assoc($sqduplicate_custname))
					{
							echo "Duplicate PAN Entry !!!";
							echo " Customer Code :$row_duplicate[cust_code] Customer Name :$row_duplicate[cust_name]";
							mysql_close($this->db);
							exit(0);
					}
			}
			
			if ($contact_no!='')
			{
					$sqduplicate_custname = mysql_query("select * from customer_master where contact_no='$contact_no'");
					if($row_duplicate = mysql_fetch_assoc($sqduplicate_custname))
					{
							echo "Duplicate Contact No Entry !!!";
							echo " Customer Code :$row_duplicate[cust_code] Customer Name :$row_duplicate[cust_name]";
							mysql_close($this->db);
							exit(0);
					}
			}
			
			if ($cust_name!='')
			{
					$sqduplicate_custname = mysql_query("select * from customer_master where cust_name='$cust_name'");
					if($row_duplicate = mysql_fetch_assoc($sqduplicate_custname))
					{
							echo "Duplicate Customer Entry !!!";
							echo " Customer Code :$row_duplicate[cust_code] Customer Name :$row_duplicate[cust_name]";
							mysql_close($this->db);
							exit(0);
					}
			}
			
			$count = 0;
			$sql=mysql_query("SELECT cust_code from customer_master order by cust_code");
			while($row = mysql_fetch_assoc($sql))
			{
					$count = $count + 1;
			}
			
			$var = $count + 1;
			$code = $var;
			
			//$res_not_in_any_group = mysql_fetch_assoc(mysql_query("select group_no from group_info where group_name='$cust_group'"));
			//$count_of_cust_group = mysql_fetch_assoc(mysql_query("select max(sir_no) as sr_no_last from cust_group"));
			//$sr_no_cust_group = $count_of_cust_group['sr_no_last'] + 1;
			//$group_no = $res_not_in_any_group['group_no'];
			$sq = "insert into customer_master  values ('$code', '$cust_name','$cust_group','$company', '$address_1', '$address_2', '$address_3', '$address_4','$res_address_1','$res_address_2','$res_address_3','$res_address_4','$city', '$pin_code', '$state', '$country', '$res_city','$res_pin_code','$res_state','$res_country','$phone','$person_name', '$b_date1', '$email','$alternate_email', '$contact_no', '$alt_contact_no', '$category', '$work_category', '$pan', '$tan_no','$service_tax_no', '$din','$digital_no','$status','$file','','$regis_date1','$dist_frm_office')";
			//$sq_cust_group = "insert into cust_group values('$sr_no_cust_group','$group_no','$code')";
			//$res_group = $this->query($sq_cust_group);


			$res = $this->query($sq);
			if(!$res)
			{
					$value = FALSE;
					echo "ERROR";
			}
			ELSE
			{	  
					echo "Customer added successfully!!!";
					$this->addcustomer_create_dir($cust_name);					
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


	
public function updatecustomer($cust_code, $cust_name,$cust_group,$company, 
$address_1, $address_2,  $address_3,  $address_4,$res_address_1,$res_address_2,$res_address_3,$res_address_4, $city, $pin_code, $state, $country,$res_city,$res_pin_code,$res_state,$res_country, $phone, $person_name, $b_date, $email, $alternate_email, $contact_no, $alt_contact_no, $category, $work_category, $pan, $tan_no, $service_tax_no, $din,$digital_no, $status,$file,$status_remark,$regis_date,$dist_frm_office)
{       $b_date1=$this->dateconvert($b_date);
        $regis_date1=$this->dateconvert($regis_date);

		//echo "in insert";
		if($cust_name!='' && $email!='' && $phone!='')
		{

                                 if($_SESSION['user_role']=='Admin' || $_SESSION['user_role']=='Manager')
				{	 
	
				}
				else
				{
	 			 	if($pan == '')
	  				{
	    				  echo "PAN is mandatory";
					  exit(0);
	  				}
				}       
				$sq = "update customer_master set cust_name ='$cust_name',cust_group='$cust_group',company='$company',address_1='$address_1',address_2='$address_2',address_3='$address_3',address_4='$address_4',res_address_1='$res_address_1',res_address_2='$res_address_2',res_address_3='$res_address_3',res_address_4='$res_address_4',city='$city',pin_code ='$pin_code',state='$state',country='$country',state='$state', res_city='$res_city', res_pin_code='$res_pin_code',res_state='$res_state',res_country='$res_country',phone_no='$phone',person_name ='$person_name', b_date='$b_date1',email='$email',alt_email ='$alternate_email', contact_no='$contact_no',alt_contact_no='$alt_contact_no',category='$category',work_category='$work_category',pan_no ='$pan',tan_no ='$tan_no',service_tax_no='$service_tax_no',din='$din',digital_no='$digital_no',status='$status',photo_name='$file',status_remark='$status_remark',regis_date='$regis_date1',dist_frm_office='$dist_frm_office' where cust_code='$cust_code'";
				//echo $status_remark;
				$res = $this->query($sq);
				$this->updatecustomer_create_dir($cust_code,$cust_name);				
				if(!$res)
				{
						$value = FALSE;
						echo "ERROR";
				}
				ELSE
				{	  
						echo "Customer updated successfully!!!";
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



	
	public function addnewworkreg($nwr_no, $date, $name_of_client, $company, $department, $transfet_to, $tally_vno, $tally_entry_date, $work,$attended_by)
	{
	//echo "in insert";
	if($nwr_no!='' && $name_of_client!='select' &&  $department!='select' ) 
	{

	 $sq = "insert into new_work_reg values ('$nwr_no', '$date','$name_of_client', '$company', '$department', '$transfet_to', '$tally_vno','$tally_entry_date', '$work', '$attended_by')";
	 
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "New Work Register added successfully!!!";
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
	
	public function updatenewworkreg($nwr_no, $date, $name_of_client, $company, $department, $transfet_to, $tally_vno, $tally_entry_date, $work,$attended_by,$file)

	{
	//echo "in insert";
	if($nwr_no!='')
	{
	$sq = "update new_work_reg set date ='$date',name_of_client='$name_of_client',company='$company',department='$department',transfer_to='$transfet_to',tally_vno='$tally_vno',tally_entry_date ='$tally_entry_date',work='$work',attended_by='$attended_by', where nwr_no='$nwr_no'";
	 $res = $this->query($sq);
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "New Work Register updated successfully!!!";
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
	
	
	public function addcompleteworkreg($wcr_no, $date, $name_of_client, $company, $reg_no, $tally_rec_no, $work_done_by, $amt_rev, $attended_by,$file)
	{
	//echo "in insert";
	if($wcr_no!='' && $name_of_client!='select' && $date!='')
	{

	 $sq = "insert into complete_work_reg values ('$wcr_no', '$date','$name_of_client', '$company', '$reg_no', '$tally_rec_no', '$work_done_by','$amt_rev', '$attended_by','$file')";

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 	$value = FALSE;
		echo "ERROR";
	 }
      ELSE
	  {	  
	  echo "Complete Work Register added successfully!!!";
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
	
	public function updatecompleteworkreg($wcr_no, $date, $name_of_client, $company, $reg_no, $tally_rec_no, $work_done_by, $amt_rev, $attended_by ,$file)

	{
	//echo "in insert";
	if($wcr_no!='' && $date!='')
	{
	$sq = "update complete_work_reg set date ='$date',cust_code='$name_of_client',company='$company',reg_no='$reg_no',tally_rec_no='$tally_rec_no',work_done_by='$work_done_by',amt_rev ='$amt_rev',attended_by='$attended_by', file_name='$file' where wcr_no='$wcr_no'";
	 $res = $this->query($sq);
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Complete Work Register updated successfully!!!";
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
	
		
	public function adddept($dept_no, $dept_name, $hod)
	{
	//echo "in insert";
	if($dept_no!='' && $dept_name!='') 
	{
	$dept_name_temp="%".$dept_name."%";
	$dept_name_duplicate_check=mysql_query("select * from dept where upper(dept_name) like upper('$dept_name_temp')");
if(mysql_num_rows($dept_name_duplicate_check)>0)
{
			echo "Duplicate Department Name !!!";
}//end of if for duplicate
else
{
	 $sq = "insert into dept values ('$dept_no','$dept_name', '$hod')";
	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Department added successfully!!!";
	   $value = TRUE;
	   RETURN $value;
	  }
	  }
}//end of else for dplicate	  
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
mysql_close($this->db);	  
}
	
	public function updatedept($dept_no, $dept_name, $hod)
	{
	//echo "in insert";
	if($dept_no!='') 
	{
	
	 $sq = "update dept set dept_name='$dept_name', hod='$hod' where dept_no='$dept_no'";
	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Department updated successfully!!!";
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
		
		
public function addemp($emp_no, $emp_name,$dept, $date_joining, $grade,$file,$qualification,$salary,$status,$type_of_employee,$company,$address_of_emp1,$address_of_emp2,$address_of_emp3,$address_of_emp4,$city,$state,$pin_code,$mobile_number,$residential_number)
{
	$date_joining1=$this->dateconvert($date_joining);
	//echo "in insert";
	if($emp_no!='' && $emp_name!='' && $dept!='select' && $date_joining!='' && $grade!='' && $qualification!='' && $salary!='' && $type_of_employee!='' && $company!='' && $address_of_emp1!='' && $city!='' && $state!='' && $pin_code!='' && $mobile_number!='' && $residential_number!=''   ) 
	{
	$emp_name_temp="%".$emp_name."%";
	$emp_name_duplicate_check=mysql_query("select * from emp where upper(emp_name) like upper('$emp_name_temp')");
if(mysql_num_rows($emp_name_duplicate_check)>0)
{
			echo "Duplicate Employee Name !!!";
}//end of if for duplicate
else
{
    //$date_joining1=$this->dateconvert($date_joining) ;
	 $sq = "insert into emp values ('$emp_no','$emp_name','$dept', '$date_joining1', '$grade','$status','$file','$qualification','$salary','$type_of_employee','$company','$address_of_emp1','$address_of_emp2','$address_of_emp3','$address_of_emp4','$city','$state','$pin_code','$mobile_number','$residential_number')";
	  $date =date('Y-m-d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)




	 {
	 $value = FALSE;
	 echo "ERROR";
	 }
      ELSE



	  {	  
	   echo "Employee added successfully!!!";
	   $value = TRUE;
	   RETURN $value;
	  }
}//end of if for duplicate
	  }//end of if for mandatory fields
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
mysql_close($this->db);
}
	
public function updateemp($emp_no, $emp_name,$dept, $date_joining, $grade, $status,$file,$qualification,$salary,$type_of_employee,$company,$address_of_emp1,$address_of_emp2,$address_of_emp3,$address_of_emp4,$city,$state,$pin_code,$mobile_number,$residential_number)
	{
	$date_joining1=$this->dateconvert($date_joining);
	//echo "in insert";
	if($emp_no!='' && $emp_name!='' && $dept!='select') 
	{
	//$date_joining1=$this->dateconvert($date_joining) ;
	 $sq = "update emp set emp_name='$emp_name',dept_no='$dept', date_of_joining='$date_joining1', grade='$grade', status='$status',photo_name='$file',qualification='$qualification',salary='$salary',type_of_employee='$type_of_employee',company='$company',address_of_emp1='$address_of_emp1',address_of_emp2='$address_of_emp2',address_of_emp3='$address_of_emp3',address_of_emp4='$address_of_emp4',city='$city',state='$state',pin_code='$pin_code',mobile_number='$mobile_number',residential_number='$residential_number' where emp_no='$emp_no'";
	 $date =date('d/m/Y');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Employee updated successfully!!!";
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
	
	
	
	
	
public function addgroup($group_no, $group_name,$description)
{
		if($group_no!='' && $group_name!='' && $description!='' ) 
		{
			$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';
            //$base_path = '../../AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].'/';
				if (chdir($base_path))
				{	
					if(is_dir($group_name))
					{
						echo $group_name."	Group name already exists please change group name";
						exit();
					}
					else
					{
					$sq = "insert into group_info values ('$group_no','$group_name','$description')";
					$date =date('Y/m/d');
					}
				}
				else
				{
				exit();
				}	 
			 $res = $this->query($sq);
			
			 if(!$res)
			 {
				$value = FALSE;
				echo "ERROR";
			 }
			  ELSE
			  {	  
			  echo "Group added successfully!!!";
				$this->addgroup_create_dir($group_name);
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
		
		
		
		
		
public function updategroup($group_no, $group_name,$description)
{
	//echo "in insert";
	if($group_no!='' && $group_name!='' && $description!='') 
	{
	 $sq_old_group_name = mysql_query("select group_name from group_info where group_no='$group_no'");
	 $old_cust_group_name = mysql_fetch_assoc($sq_old_group_name);
	 mysql_query("update customer_master set cust_group='$group_name' where cust_group='$old_cust_group_name[group_name]'");
	 $sq = "update group_info set group_name='$group_name',description='$description' where group_no='$group_no'";
	 $date =date('Y/m/d');
	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Group updated successfully!!!";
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
		
		
		
		
		
		
		
		
		
		
		
		
public function addcust($sr_no, $group_no,$cust_name)
	{
	//echo "in insert";
	if($sr_no!='' && $group_no!='' && $cust_name!='select') 
	{
 	 $grp_name=mysql_fetch_assoc(mysql_query("select group_name from group_info where group_no='$group_no'"));
	 mysql_query("update customer_master set cust_group='$grp_name[group_name]' where cust_code='$cust_name'");
	 $sq = "insert into cust_group values ('$sr_no','$group_no','$cust_name')";
	 $date =date('Y/m/d');

	 $res = $this->query($sq);
 	 $res_cust_name = mysql_fetch_assoc(mysql_query("select cust_name from customer_master where cust_code='$cust_name'"));
	 $this->delete_old_create_new($res_cust_name['cust_name'],$grp_name['group_name']);	
	

	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Customer added successfully!!!";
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
	
	
public function addtasks($dept_no, $taskname, $taskdesc,$scheduler)
{	
	$count = sizeof($taskname);	
    
	$count_of_tasks = mysql_fetch_assoc(mysql_query("select max(task_id) as count_task_id from tasks"));
	//echo "table count".$count_of_tasks['count_task_id'];	
	$task_count = $count_of_tasks['count_task_id']+1;
	//echo "increament count".$task_count;
	
	$count_task_id = $count_of_tasks['count_task_id'];
	
	if($dept_no!='select')
	{
	for($i=0;$i<$count;$i++)
	{
	  if($taskname[$i]=='')
	  {
	    echo "Required fields can not be left blank";
		exit(0);
	  }	 
	}
	
	for($i=0;$i<$count;$i++)
	{	 


	 if($taskname[$i]!='' && $task_count!='')
	 {		    
		$sq1 = mysql_query("insert into tasks values('$task_count','$dept_no','$taskname[$i]','$taskdesc[$i]','','','','','$scheduler[$i]','')"); 	
		$task_count++;					
	 }
			
	}	   
		 
	 if($sq1)
	 {
	   echo "Tasks added successfully!!!";
	   //mysql_close($this->db);	   
	 }
	 
 }
	  else
	  {
	        echo "Required fields can not be left blank";
	    
	  }  
	 
	  
	  mysql_close($this->db);
	}
	
	
	public function addcusttasks($cust_code, $taskid, $tasktype)
	{
	//echo "in insert";
	$count = sizeof($taskid);
    
	if($cust_code!='')
	{
	
	for($i=0;$i<$count;$i++)
	{
	
		if($taskid[$i]!='[object Window]')
		{
	 		 $task_id = strtok($taskid[$i], '@');
	  		$dept_no = strtok('@');
			$task_type = $tasktype[$i];
	  		if($task_id!='' || $dept_no!='')
	  		$sq = mysql_query("insert into cust_tasks values('$cust_code', '$dept_no', '$task_id', '$task_type')");
		}
	}
	
	 if(!$sq)
	 {
	 		$value = FALSE;
			echo "ERROR";
	 }
      ELSE
	  {	  
	  		echo "Customer Tasks added successfully!!!";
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
	
	
	
	public function updatecusttasks($cust_code, $taskid, $tasktype)
	{
	//echo "in insert";
	$count = sizeof($taskid);
    
	if($cust_code!='')
	{
	
	$sql = mysql_query("delete from cust_tasks where cust_code='$cust_code'");
	
	for($i=0;$i<$count;$i++)
	{
	
		if($taskid[$i]!='[object Window]')
		{
	 		 $task_id = strtok($taskid[$i], '@');
	  		$dept_no = strtok('@');
			$task_type = $tasktype[$i];
			if($task_id!='' || $dept_no!='')
	  		$sq = mysql_query("insert into cust_tasks values('$cust_code', '$dept_no', '$task_id', '$task_type')");
		}
		
	}
	
	 if(!$sq)
	 {
	 		$value = FALSE;
			echo "ERROR";
	 }
      ELSE
	  {	  
	  		echo "Customer Tasks Updated successfully!!!";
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
	
	
	public function updateclienttasks($token_no, $taskid)
	{
	//echo "in insert";
	$count = sizeof($taskid);
    
	if($token_no!='')
	{
	
	$sql = mysql_query("delete from client_token_tasks where token_no='$token_no'");
	
	for($i=0;$i<$count;$i++)
	{
	
		if($taskid[$i]!='[object Window]')
		{
	 		 $task_id = strtok($taskid[$i], '@');
	  		$dept_no = strtok('@');
	  		if($task_id!='' || $dept_no!='')
	  		$sq = mysql_query("insert into client_token_tasks values('$token_no', '$task_id')");
		}
		
	}
	
	 if(!$sq)
	 {
	 		$value = FALSE;
			echo "ERROR";
	 }
      ELSE
	  {	  
	  		echo "Client Tasks Updated successfully!!!";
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
	
	
	public function changepassword($uname, $currentpass, $changepass, $confirmpass)
	{
	if($uname!='' && $currentpass!=''  &&  $changepass!='' && $confirmpass!='')
	{
	//echo "in insert";
	 $sq = mysql_query("select * from login where username ='$uname' and password='$currentpass'");
	 if($row = mysql_fetch_assoc($sq))
	 {
	 
	   if($changepass == $confirmpass)
	   {
	   $sq1 = "update login set password='$changepass' where username ='$uname' and password='$currentpass'";
	    $res = $this->query($sq1);
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {
	  echo "Password Changed successfully!!";
	   $value = TRUE;
	   RETURN $value;
	  }

	   }
	   else
	   {
	     echo "Confirm Password";
	   }
	 }
	 else
	 {
	   echo "You have entered wrong password";
	 }
	}
	  else
	  {
	    echo "Required fields can not be left blank";
	  }
	  mysql_close($this->db);
	}	
	
	
	
	public function service_tax_reg($str_no, $nwr_no, $vn_no, $token_no, $firm_name, $penalty,  $constitution, $name_of_signatory, $add_of_place, $electricity_owned, $municipal_tax_receipt_owned, $passport_owned, $drive_license_owned , $electricity_bill_rented, $municipal_tax_receipt_rented, $certificate_rented, $electricity_bill_address_owned, $municipal_tax_receipt_address_owned, $passport_address_owned, $drive_license_address_owned, $election_card_address_owned, $electricity_bill_address_rented,$municipal_tax_receipt_address_rented, $objection_certificate_address_rented, $date_of_business, $estimated_charges, $shop_act_license, $grampanchayat_objection_certificate, $pan_of_proprietor,  $partnership1,  $pvt_ltd1,  $directors, $nature, $business_branch, $bank_name, $bank_branch, $acc_no, $micr_code , $partnership_firm, $memorandum, $profession_tax, $prepared_by , $work_done_by, $rent_agreement, $rent_agreement1, $other1, $other1_desc, $other2, $other2_desc,  $amt_received, $amt_by, $cheque_bank, $cheque_bank_branch, $cheque_no, $cheque_date, $approved_by_client, $sanctioned_by)
	{
	//echo "in insert";
	if($str_no!='' && $token_no!='select' && $firm_name!='' && $name_of_signatory!='' && $add_of_place!='') 
	{

	 $sq = "insert into service_tax_registration values ('$str_no', '$nwr_no', '$vn_no', '$token_no', '$firm_name', '$penalty',  '$constitution', '$name_of_signatory', '$add_of_place', '$electricity_owned', '$municipal_tax_receipt_owned', '$passport_owned', '$drive_license_owned' , '$electricity_bill_rented', '$municipal_tax_receipt_rented', '$rent_agreement', '$certificate_rented', '$other1', '$other1_desc', '$electricity_bill_address_owned', '$municipal_tax_receipt_address_owned', '$passport_address_owned', '$drive_license_address_owned', '$election_card_address_owned', '$electricity_bill_address_rented', '$municipal_tax_receipt_address_rented', '$rent_agreement1', '$objection_certificate_address_rented', '$other2', '$other2_desc', '$date_of_business', '$estimated_charges',  '$amt_received', '$amt_by', '$cheque_bank', '$cheque_bank_branch', '$cheque_no', '$cheque_date', ' $shop_act_license', '$grampanchayat_objection_certificate', '$pan_of_proprietor',  '$partnership1',  '$pvt_ltd1',  '$directors', '$nature', '$business_branch', '$bank_name', '$bank_branch', '$acc_no', '$micr_code' , '$partnership_firm', '$memorandum', '$profession_tax', '$prepared_by' , '$work_done_by', '$approved_by_client', '$sanctioned_by')";
	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo "Entry for Service Tax Registration done successfully!!!";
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
	
	
	public function update_service_tax_reg($str_no, $nwr_no, $vn_no, $token_no, $firm_name, $penalty,  $constitution,  $name_of_signatory, $add_of_place, $electricity_owned, $municipal_tax_receipt_owned, $passport_owned, $drive_license_owned , $electricity_bill_rented, $municipal_tax_receipt_rented, $certificate_rented, $electricity_bill_address_owned, $municipal_tax_receipt_address_owned, $passport_address_owned, $drive_license_address_owned, $election_card_address_owned, $electricity_bill_address_rented,$municipal_tax_receipt_address_rented, $objection_certificate_address_rented, $date_of_business, $estimated_charges, $shop_act_license, $grampanchayat_objection_certificate, $pan_of_proprietor,  $partnership1,  $pvt_ltd1,  $directors, $nature, $business_branch, $bank_name, $bank_branch, $acc_no, $micr_code , $partnership_firm, $memorandum, $profession_tax, $prepared_by , $work_done_by,  $rent_agreement, $rent_agreement1, $other1, $other1_desc, $other2, $other2_desc, $amt_received, $amt_by, $cheque_bank, $cheque_bank_branch, $cheque_no, $cheque_date, $approved_by_client, $sanctioned_by)
	{
	//echo "in insert";
	if($str_no!='' && $token_no!='select' && $firm_name!='' && $name_of_signatory!='' && $add_of_place!='') 
	{

	 $sq = "update service_tax_registration set nwr_no='$nwr_no', vn_no='$vn_no', token_no='$token_no', name_of_firm='$firm_name', penalty_rs='$penalty',  constitution='$constitution', name_of_authorised_signatory='$name_of_signatory', address_of_business_place='$add_of_place', business_proof_if_owned_electricity_bill='$electricity_owned', business_proof_if_owned_muncipal_tax_receipt='$municipal_tax_receipt_owned', business_proof_if_owned_passport='$passport_owned', business_proof_if_owned_drive_licence='$drive_license_owned' , business_proof_if_rented_electricity_bill='$electricity_bill_rented',  business_proof_if_rented_muncipal_tax_receipt='$municipal_tax_receipt_rented', business_proof_if_rented_no_objection_certificate='$certificate_rented', address_proof_if_owned_electricity_bill='$electricity_bill_address_owned', address_proof_if_owned_muncipal_tax_receipt='$municipal_tax_receipt_address_owned', address_proof_if_owned_passport='$passport_address_owned', address_proof_if_owned_drive_licence='$drive_license_address_owned', address_proof_if_owned_election_card='$election_card_address_owned', address_rented_if_owned_electricity_bill='$electricity_bill_address_rented', address_rented_if_owned_muncipal_tax_receipt='$municipal_tax_receipt_address_rented', address_rented_if_owned_no_objection_certificate='$objection_certificate_address_rented', date_of_commencement_of_business='$date_of_business', estimated_charges='$estimated_charges', shop_act_licence='$shop_act_license', grampanchayat_no_objection_certificate='$grampanchayat_objection_certificate', pan_of_proprietor='$pan_of_proprietor',  partnership='$partnership1',  pvt_ltd_company='$pvt_ltd1',  director='$directors', nature_of_service='$nature', branch_of_business='$business_branch', name_of_bank='$bank_name', branch_of_bank='$bank_branch', account_no='$acc_no', micr_code='$micr_code' , partnership_deed='$partnership_firm', memorandum_of_association='$memorandum', profession_tax_no='$profession_tax', prepared_by='$prepared_by' , work_done_by='$work_done_by', business_proof_if_rented_rent_agreement='$rent_agreement', business_proof_if_rented_other='$other1', business_proof_if_rented_other_desc='$other1_desc', address_rented_if_owned_rent_agreement='$rent_agreement1', address_rented_if_owned_other='$other2', address_rented_if_owned_other_desc='$other2_desc', amount_received='$amt_received', amount_by='$amt_by', bank='$cheque_bank', bank_branch='$cheque_bank_branch', cheque_no='$cheque_no', cheque_date='$cheque_date', approved_by_client='$approved_by_client', sanctioned_by='$sanctioned_by' where str_no='$str_no'";

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo "Service Tax Registration updated successfully!!!";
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
		
public function add_user($emp_no, $user_name,$password,$role)
{

	if($user_name!=''  ) 
	{
		$count = sizeof($user_name);
		for($s=0;$s<$count;$s++)
		{
			if($user_name[$s]=='' || $password[$s]=='' || $role[$s]=='Select')
			{
				 echo "Required fields can not be left blank";
				 exit(0); 
			}
		}
		
		
		$count = sizeof($user_name);
	
				
				
		
		for($s=0;$s<$count;$s++)
		{
			if($user_name[$s]!='')
			{
			
			    $user_name_check1=mysql_query("select emp_no from login where emp_no='$emp_no[$s]'");
				if(mysql_num_rows($user_name_check1)>0)
				{
					echo $emp_no[$s]." User already exists !!";
					exit(0);
				}//end of if for duplicate
				
				$user_name_check=mysql_query("select * from login where username = '$user_name[$s]'");
				if(mysql_num_rows($user_name_check)>0)
				{
					echo "Duplicate User Name ".$user_name[$s]." !!!";
					exit(0);
				}//end of if for duplicate
			}
		}
		
		
		
		for($s=0;$s<$count;$s++)
		{
			if($user_name[$s]!='')
			{
				 $sq = mysql_query("insert into login values ('$emp_no[$s]', '$user_name[$s]', '$password[$s]', '$role[$s]', '', '', '')");
			}
		}
		if(!$sq)
		{
			$value = FALSE;
			echo " ERROR";
		}
		else
		{	  
			echo "User added successfully!!! ";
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
	
public function add_inward_record($inward_no, $date, $token_no,$cust_code, $c_b_no, $receiver, $sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty, $purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty,$expenses_box_file_qty,$other_file_name1, $other_file_qty1,$other_file_name2,$other_file_qty2,$other_file_name3, $other_file_qty3,$total_qty,$cupboard_location, $sales_book_file_period, $sales_flat_file_period, $sales_box_file_period, $sales_book_file_remark, $sales_flat_file_remark, $sales_box_file_remark, $purchase_flat_file_period , $purchase_box_file_period , $purchase_flat_file_remark, $purchase_box_file_remark, $bank_statment_folder_period , $bank_statment_pass_book_period , $bank_statment_flat_file_period, $bank_statment_folder_remark, $bank_statment_pass_book_remark, $bank_statment_flat_file_remark, $loan_statment_folder_period, $loan_statment_flat_file_period, $loan_statment_folder_remark, $loan_statment_flat_file_remark, $expenses_flat_file_period, $expenses_box_file_period, $expenses_flat_file_remark, $expenses_box_file_remark, $other_file_period1, $other_file_remark1, $other_file_period2, $other_file_remark2, $other_file_period3, $other_file_remark3, $other_file_name4, $other_file_qty4, $other_file_name5, $other_file_qty5, $other_file_name6, $other_file_qty6, $other_file_period4, $other_file_remark4, $other_file_period5, $other_file_remark5, $other_file_period6, $other_file_remark6,$in_time)
	{
	$date1=$this->dateconvert($date);
	$in_time = time();
    $tempcount = 0;
	//echo "in insert";
	
	$count = 0;
$sql=mysql_query("SELECT inward_no from inward_record order by inward_no");
  while($row = mysql_fetch_assoc($sql))
   {
      $count = $count + 1;
   }
    $var = $count + 1;
   $inward_no = $var;
	
	if($inward_no!='' && $token_no!='' && $receiver!='Select' && $total_qty!='') 
	{

	 $sq = "insert into inward_record values('$inward_no','$date1', '$token_no','$cust_code', '$c_b_no', '$receiver', '$sales_book_file_qty', '$sales_book_file_period', '$sales_book_file_remark', '$sales_flat_file_qty', '$sales_flat_file_period', '$sales_flat_file_remark', '$sales_box_file_qty', '$sales_box_file_period', '$sales_box_file_remark', '$purchase_flat_file_qty', '$purchase_flat_file_period', '$purchase_flat_file_remark', '$purchase_box_file_qty', '$purchase_box_file_period', '$purchase_box_file_remark', '$bank_statment_folder_qty', '$bank_statment_folder_period', '$bank_statment_folder_remark', '$bank_statment_pass_book_qty', '$bank_statment_pass_book_period', '$bank_statment_pass_book_remark', '$bank_statment_flat_file_qty', '$bank_statment_flat_file_period', '$bank_statment_flat_file_remark', '$loan_statment_folder_qty',  '$loan_statment_folder_period', '$loan_statment_folder_remark', '$loan_statment_flat_file_qty', '$loan_statment_flat_file_period', '$loan_statment_flat_file_remark', '$expenses_flat_file_qty', '$expenses_flat_file_period', '$expenses_flat_file_remark', '$expenses_box_file_qty', '$expenses_box_file_period', '$expenses_box_file_remark', '$other_file_name1', '$other_file_qty1', '$other_file_period1', '$other_file_remark1', '$other_file_name2', '$other_file_qty2', '$other_file_period2', '$other_file_remark2', '$other_file_name3', '$other_file_qty3', '$other_file_period3', '$other_file_remark3', '$other_file_name4', '$other_file_qty4', '$other_file_period4', '$other_file_remark4', '$other_file_name5', '$other_file_qty5', '$other_file_period5', '$other_file_remark5', '$other_file_name6', '$other_file_qty6', '$other_file_period6', '$other_file_remark6', '$total_qty', '$cupboard_location', '','$in_time','$tempcount', '', '', '', '', '', '', '')";
	 $date =date('Y-m-d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo $inward_no." Inward Record added successfully!!!";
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
	
	
	
	public function update_inward_record($inward_no, $date, $token_no,$cust_code, $c_b_no, $receiver, $sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty, $purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty,$expenses_box_file_qty,$other_file_name1, $other_file_qty1,$other_file_name2,$other_file_qty2,$other_file_name3, $other_file_qty3,$total_qty,$cupboard_location, $sales_book_file_period, $sales_flat_file_period, $sales_box_file_period, $sales_book_file_remark, $sales_flat_file_remark, $sales_box_file_remark, $purchase_flat_file_period , $purchase_box_file_period , $purchase_flat_file_remark, $purchase_box_file_remark, $bank_statment_folder_period , $bank_statment_pass_book_period , $bank_statment_flat_file_period, $bank_statment_folder_remark, $bank_statment_pass_book_remark, $bank_statment_flat_file_remark, $loan_statment_folder_period, $loan_statment_flat_file_period, $loan_statment_folder_remark, $loan_statment_flat_file_remark, $expenses_flat_file_period, $expenses_box_file_period, $expenses_flat_file_remark, $expenses_box_file_remark, $other_file_period1, $other_file_remark1, $other_file_period2, $other_file_remark2, $other_file_period3, $other_file_remark3, $other_file_name4, $other_file_qty4, $other_file_name5, $other_file_qty5, $other_file_name6, $other_file_qty6, $other_file_period4, $other_file_remark4, $other_file_period5, $other_file_remark5, $other_file_period6, $other_file_remark6)
	{
	$date1=$this->dateconvert($date);
	//echo "in insert";
	if($inward_no!='' && $token_no!='' && $receiver!='select' && $c_b_no!='') 
	{

	 $sq = "update inward_record set date='$date1', token_no ='$token_no', c_b_no='$c_b_no', reciver='$receiver', sales_book_file_qty='$sales_book_file_qty', sales_book_file_period='$sales_book_file_period', sales_book_file_remark='$sales_book_file_remark', sales_flat_file_qty ='$sales_flat_file_qty', sales_flat_file_period ='$sales_flat_file_period', sales_flat_file_remark ='$sales_flat_file_remark', sales_box_file_qty='$sales_box_file_qty', sales_box_file_period='$sales_box_file_period', sales_box_file_remark='$sales_box_file_remark', purchase_flat_file_qty='$purchase_flat_file_qty', purchase_flat_file_period='$purchase_flat_file_period', purchase_flat_file_remark='$purchase_flat_file_remark', purchase_box_file_qty ='$purchase_box_file_qty', purchase_box_file_period ='$purchase_box_file_period', purchase_box_file_remark ='$purchase_box_file_remark', bank_statment_folder_qty='$bank_statment_folder_qty', bank_statement_folder_period='$bank_statment_folder_period',  bank_statement_folder_remark='$bank_statment_folder_remark', bank_statment_pass_book_qty='$bank_statment_pass_book_qty', bank_statement_pass_book_period='$bank_statment_pass_book_period', bank_statement_pass_book_remark='$bank_statment_pass_book_remark', bank_statment_flat_file_qty='$bank_statment_flat_file_qty', bank_statement_flat_file_period='$bank_statment_flat_file_period', bank_statement_flat_file_remark='$bank_statment_flat_file_remark', loan_statment_folder_qty='$loan_statment_folder_qty', loan_statement_folder_period='$loan_statment_folder_period', loan_statement_folder_remark='$loan_statment_folder_remark', loan_statment_flat_file_qty='$loan_statment_flat_file_qty', loan_statement_flat_file_period='$loan_statment_flat_file_period', loan_statement_flat_file_remark='$loan_statment_flat_file_remark', expenses_flat_file_qty ='$expenses_flat_file_qty', expenses_flat_file_period ='$expenses_flat_file_period', expenses_flat_file_remark ='$expenses_flat_file_remark', expenses_box_file_qty ='$expenses_box_file_qty', expenses_box_file_period ='$expenses_box_file_period', expenses_box_file_remark ='$expenses_box_file_remark', other_file_name1 ='$other_file_name1',other_file_qty1 ='$other_file_qty1', other_file_period1 ='$other_file_period1', other_file_remark1 ='$other_file_remark1', other_file_name2 ='$other_file_name2',other_file_qty2='$other_file_qty2', other_file_period2='$other_file_period2', other_file_remark2='$other_file_remark2', other_file_name3 ='$other_file_name3', other_file_qty3 ='$other_file_qty3', other_file_period3 ='$other_file_period3', other_file_remark3 ='$other_file_remark3', other_file_name4 ='$other_file_name4', other_file_qty4 ='$other_file_qty4', other_file_period4 ='$other_file_period4', other_file_remark4 ='$other_file_remark4', other_file_name5 ='$other_file_name5', other_file_qty5 ='$other_file_qty5', other_file_period5 ='$other_file_period5', other_file_remark5 ='$other_file_remark5', other_file_name6 ='$other_file_name6', other_file_qty6 ='$other_file_qty6', other_file_period6 ='$other_file_period6', other_file_remark6 ='$other_file_remark6',total_qty='$total_qty',cupboard_location='$cupboard_location' where inward_no='$inward_no'";
	 $date =date('Y-m-d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Inward Record Updated successfully!!!";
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
	
	
	public function post_to_stock($inward_no, $date, $token_no,$cust_code, $c_b_no, $receiver, $sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty, $purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty,$expenses_box_file_qty,$other_file_name1, $other_file_qty1,$other_file_name2,$other_file_qty2,$other_file_name3, $other_file_qty3, $other_file_name4, $other_file_qty4, $other_file_name5, $other_file_qty5, $other_file_name6, $other_file_qty6, $total_qty,$cupboard_location)
	{
	//echo "in insert";
	if($inward_no!='' && $token_no!='' && $receiver!='select' && $c_b_no!='') 
	{
	$date =date('Y/m/d');
	//$other_qty = $other_file_qty1 + $other_file_qty2 + $other_file_qty3;
	$current_time = date('h:i a', time());
	
	//$file_names = array('Sales Book','Sales Flat File','Sales Box File','Purchase Flat File','Purchase Box File','Bank statement Folder','Bank statement Pass book','Bank statement Flat File','Loan statement Folder','Loan statement Flat File','Expenses Flat File','Expenses Box File','Other');
	
	$file_names = array('Sales Book','Sales Flat File','Sales Box File','Purchase Flat File','Purchase Box File','Bank statement Folder','Bank statement Pass book','Bank statement Flat File','Loan statement Folder','Loan statement Flat File','Expenses Flat File','Expenses Box File', $other_file_name1, $other_file_name2, $other_file_name3, $other_file_name4, $other_file_name5, $other_file_name6);


  // $file_qty = array($sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty,$purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty,$expenses_box_file_qty,$other_qty);
  
  $file_qty = array($sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty,$purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty, $expenses_box_file_qty, $other_file_qty1, $other_file_qty2, $other_file_qty3, $other_file_qty4, $other_file_qty5, $other_file_qty6);
   
   
   $count = sizeof($file_qty);
   
   for($i=0;$i<$count;$i++)
   {
     if($file_qty[$i] != '0' && $file_qty[$i] != '')
	 {
	  $sq2 = mysql_query("insert into stock_trans values('','$date','$inward_no','$cust_code','$file_names[$i]','+$file_qty[$i]','$_SESSION[txt_login_name]','$current_time')");
	 }
   }
   
   
  for($i=0;$i<$count;$i++)
   {
     if($file_qty[$i] != '')
	 {
	  if($file_qty[$i] != '0')
	 {
	   $m1 = mysql_query("select * from ward_stock where file_name='$file_names[$i]' and cust_code='$cust_code' AND (cupboard_no='$c_b_no' OR cupboard_no2='$c_b_no')");
	   if($rm1 = mysql_fetch_assoc($m1))
	   {
	       $tot_qty = $rm1['file_qty'] + $file_qty[$i];
		   $sq1 = mysql_query("update ward_stock set file_qty='$tot_qty' where file_name='$rm1[file_name]' and cust_code='$cust_code'");
	   }
	   else
	   {
	   		$sq1 = mysql_query("insert into ward_stock values('$cust_code','$file_names[$i]','$file_qty[$i]','$date','','$c_b_no','$cupboard_location','','')");
			
	   }
	   }
	 }
   }
       $sq2=mysql_query("update inward_record set status='Posted' where inward_no='$inward_no'");
	 	
	 if(!$sq1)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  

	  echo "Inward Posted to stock!!!";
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
	

public function add_outward_record($outward_no, $date,$cust_code, $c_b_no, $giver, $visitor, $sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty, $purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty,$expenses_box_file_qty, $other_file_name, $other_file_qty, $total_qty,$cupboard_location, $discre)
	{
	$date1=$this->dateconvert($date);
	$in_time = time();
    $tempcount = 0;
	//echo "in insert";
	if($outward_no!='' && $giver!='Select'  && $total_qty!='') 
	{
	$other_file_count = sizeof($other_file_qty);
	
	$str_file_name = '';
	$str_file_qty = '';
	


	
	for($m=0;$m<$other_file_count;$m++)
	{ 
		if($other_file_qty[$m] == '')
		{
	  		$other_file_qty[$m] = 0;
		}
	/*	if($str_file_name == '' && $m == 0)
		{
		  $str_file_name = $other_file_name[$m];
		}
		else
		{*/
		  $str_file_name = $str_file_name.'||'.$other_file_name[$m];
	//	}
		/*if($str_file_qty == ''  && $m == 0)
		{
		   $str_file_qty = $other_file_qty[$m];
		}
		else
		{*/
			$str_file_qty = $str_file_qty.'||'.$other_file_qty[$m]; 
       // }	
	}
	
	
	$count = 0;
	$sql=mysql_query("SELECT outward_no from outward_record order by outward_no");
  	while($row = mysql_fetch_assoc($sql))
   	{
  		 $count = $count + 1;
   	}
  	$var = $count + 1;
  	$outward_no = $var;

	 $sq = "insert into outward_record values('$outward_no','','$date1', '$visitor','$cust_code', '$c_b_no', '$giver', '$sales_book_file_qty', '$sales_flat_file_qty', '$sales_box_file_qty', '$purchase_flat_file_qty','$purchase_box_file_qty','$bank_statment_folder_qty','$bank_statment_pass_book_qty','$bank_statment_flat_file_qty', '$loan_statment_folder_qty', '$loan_statment_flat_file_qty','$expenses_flat_file_qty','$expenses_box_file_qty','$str_file_name','$str_file_qty','$total_qty','$cupboard_location','', '$discre','$in_time','$tempcount', '', '', '', '', '', '', '')";
	 
	 //$date =date('Y/m/d');
		 
	 $res = $this->query($sq);
	
	 if(!$res)

	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo $outward_no." Outward Record added successfully!!!";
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
	
	
	public function update_outward_record($outward_no, $date, $token_no, $c_b_no, $giver, $visitor, $sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty, $purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty,$expenses_box_file_qty,$other_file_name, $other_file_qty,$total_qty,$cupboard_location)
	{
	$date1=$this->dateconvert($date);
	//echo "in insert";
	if($outward_no!='' ) 
	{
	$other_file_count = sizeof($other_file_qty);
	
	$str_file_name = '';
	$str_file_qty = '';
	
	
	for($m=0;$m<$other_file_count;$m++)
	{ 
		if($other_file_qty[$m] == '')
		{
	  		$other_file_qty[$m] = 0;
		}
	/*	if($str_file_name == '')
		{
		  $str_file_name = $other_file_name[$m];
		}
		else
		{*/
		  $str_file_name = $str_file_name.'||'.$other_file_name[$m];
		//}
		/*if($str_file_qty == '')
		{
		   $str_file_qty = $other_file_qty[$m];
		}
		else
		{*/
			$str_file_qty = $str_file_qty.'||'.$other_file_qty[$m]; 
      //  }	
	}
	
	 $sq = "update outward_record set date='$date1', c_b_no='$c_b_no', giver='$giver', sales_book_file_qty='$sales_book_file_qty', sales_flat_file_qty ='$sales_flat_file_qty', sales_box_file_qty='$sales_box_file_qty', purchase_flat_file_qty='$purchase_flat_file_qty',purchase_box_file_qty ='$purchase_box_file_qty',bank_statment_folder_qty='$bank_statment_folder_qty',bank_statment_pass_book_qty='$bank_statment_pass_book_qty',bank_statment_flat_file_qty='$bank_statment_flat_file_qty', loan_statment_folder_qty='$loan_statment_folder_qty', loan_statment_flat_file_qty='$loan_statment_flat_file_qty',expenses_flat_file_qty ='$expenses_flat_file_qty',expenses_box_file_qty ='$expenses_box_file_qty',other_file_name='$str_file_name',other_file_qty='$str_file_qty', total_qty='$total_qty',cupboard_location='$cupboard_location', visitor_name='$visitor' where outward_no='$outward_no'";
	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Outward Record Updated successfully!!!";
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
	
	
	public function post_to_stock_outward($outward_no, $date, $token_no,$cust_code, $c_b_no, $giver, $sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty, $purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty,$expenses_box_file_qty, $other_file_name, $other_file_qty, $total_qty,$cupboard_location)
	{
	//echo "in insert";
	if($outward_no!=''  && $giver!='select') 
	{
	$date =date('Y/m/d');
	//$other_qty = $other_file_qty1 + $other_file_qty2 + $other_file_qty3;
	$other_file_count = sizeof($other_file_qty);
	
	$current_time = date('h:i a', time());
	
	$file_names = array('Sales Book','Sales Flat File','Sales Box File','Purchase Flat File','Purchase Box File','Bank statement Folder','Bank statement Pass book','Bank statement Flat File','Loan statement Folder','Loan statement Flat File','Expenses Flat File','Expenses Box File');
	
	for($l=0;$l<$other_file_count;$l++)
	{
	  array_push($file_names, $other_file_name[$l]);
	}


   $file_qty = array($sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty,$purchase_box_file_qty, $bank_statment_folder_qty, $bank_statment_pass_book_qty, $bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty, $expenses_flat_file_qty, $expenses_box_file_qty);
   
   for($l=0;$l<$other_file_count;$l++)
	{
	  if($other_file_qty[$l] == '')
		{
	  		$other_file_qty[$l] = 0;
		}
	  array_push($file_qty, $other_file_qty[$l]);
	}
   
   $count = sizeof($file_qty);
   
   for($i=0;$i<$count;$i++)
   {
     if($file_qty[$i] != '0')
	 {
	  $sq2 = mysql_query("insert into stock_trans values('','$date','$outward_no','$cust_code','$file_names[$i]','-$file_qty[$i]','$_SESSION[txt_login_name]','$current_time')");
	 }
   }
   
   
  for($i=0;$i<$count;$i++)
   {
     if($file_qty[$i] != '0')
	 {
	   $m1 = mysql_query("select * from ward_stock where file_name='$file_names[$i]' and cust_code='$cust_code' AND (cupboard_no='$c_b_no' OR cupboard_no2='$c_b_no')");
	   if($rm1 = mysql_fetch_assoc($m1))
	   {
	       $tot_qty = $rm1['file_qty'] - $file_qty[$i];
		   $sq2 = mysql_query("update ward_stock set file_qty='$tot_qty',last_issue_date='$date' where file_name='$rm1[file_name]' and cust_code='$cust_code' AND (cupboard_no='$c_b_no' OR cupboard_no2='$c_b_no')");
	   }
/*	   else
	   {
	   		$sq1 = mysql_query("insert into ward_stock values('$cust_code', '$file_names[$i]','$file_qty[$i]','','$date','$c_b_no','$cupboard_location')");
	   }*/
	 }
   }
   
	 $sq2=mysql_query("update outward_record set status='Posted' where outward_no='$outward_no'");	
	 if(!$sq2)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Outward Posted to stock!!!";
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
	
	
public function addroles($role, $feature, $links, $loc, $parent, $priority)
	{
		if($role!='Select' && $feature!='')
		{   
		
		  $count = sizeof($feature);
		  
		   for($i=0;$i<$count;$i++)
		  {
		     
		    $loc[$i] = str_replace("\\", '>', $loc[$i]);
			$sq2 = mysql_query("select * from roles where role='$role' and feature='$feature[$i]'");
		    $num_row_new = mysql_num_rows($sq2); 
		    if($num_row_new != 0)
			{
				echo $feature[$i]." Feature already exists";
				return false;		
			}
			}
			
		  
		  
		 
		  for($i=0;$i<$count;$i++)
		  {
		     
		    $loc[$i] = str_replace("\\", '>', $loc[$i]);
			$sq2 = mysql_query("select * from roles where role='$role' and feature='$feature[$i]'");
		    $num_row_new = mysql_num_rows($sq2); 
		    if($num_row_new == 0)
			{
			
			$sq = mysql_query("insert into roles values('$role','$feature[$i]', '$links[$i]', '$loc[$i]', '$parent[$i]', '$priority[$i]')");




			}
			}
			
	      
		  if(!$sq)
			{
			$value = FALSE;
			echo "ERROR";
			}
			else
			{
			echo "Features added successfully for $role role";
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
	
//update roles code
public function updateroles($role, $feature, $links, $loc, $parent, $priority)
{
	if($role!='Select' && $feature!='')
	{
		$count = sizeof($feature);
		$sq = mysql_query("delete from roles where role='$role'");
		for($i=0;$i<$count;$i++)
		{
			$loc[$i] = str_replace("\\", '>', $loc[$i]);
			$sq1 = mysql_query("insert into roles values('$role','$feature[$i]', '$links[$i]', '$loc[$i]', '$parent[$i]', '$priority[$i]')");
    	}
	 	if(!$sq1)
		{

			$value = FALSE;
			echo "ERROR";
		}
		else
		{
			echo "Features added successfully for $role role";
			$value = TRUE;
			RETURN $value;
		}

	}
	else
	{
		echo "Required fields can not be left blank";
	}
	mysql_close($this->db);
}//end of updaterole	
	
public function add_existing_stock($date, $cust_code, $c_b_no, $receiver, $sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty, $purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty,$expenses_box_file_qty,$other_file_name1, $other_file_qty1,$other_file_name2,$other_file_qty2,$other_file_name3, $other_file_qty3,$total_qty,$cupboard_location, $sales_book_file_period, $sales_flat_file_period, $sales_box_file_period, $sales_book_file_remark, $sales_flat_file_remark, $sales_box_file_remark, $purchase_flat_file_period , $purchase_box_file_period , $purchase_flat_file_remark, $purchase_box_file_remark, $bank_statment_folder_period , $bank_statment_pass_book_period , $bank_statment_flat_file_period, $bank_statment_folder_remark, $bank_statment_pass_book_remark, $bank_statment_flat_file_remark, $loan_statment_folder_period, $loan_statment_flat_file_period, $loan_statment_folder_remark, $loan_statment_flat_file_remark, $expenses_flat_file_period, $expenses_box_file_period, $expenses_flat_file_remark, $expenses_box_file_remark, $other_file_period1, $other_file_remark1, $other_file_period2, $other_file_remark2, $other_file_period3, $other_file_remark3)
	{
	$date1=$this->dateconvert($date);
	//echo "in insert";
	if($date!='' && $cust_code!='select' && $receiver!='select' && $c_b_no!='') 
	{
	$date =date('Y/m/d');
	//$other_qty = $other_file_qty1 + $other_file_qty2 + $other_file_qty3;
	$current_time = date('h:i a', time());
	
	//$file_names = array('Sales Book','Sales Flat File','Sales Box File','Purchase Flat File','Purchase Box File','Bank statement Folder','Bank statement Pass book','Bank statement Flat File','Loan statement Folder','Loan statement Flat File','Expenses Flat File','Expenses Box File','Other');
	
	$file_names = array('Sales Book','Sales Flat File','Sales Box File','Purchase Flat File','Purchase Box File','Bank statement Folder','Bank statement Pass book','Bank statement Flat File','Loan statement Folder','Loan statement Flat File','Expenses Flat File','Expenses Box File', $other_file_name1, $other_file_name2, $other_file_name3);


  // $file_qty = array($sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty,$purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty,$expenses_box_file_qty,$other_qty);
  
  $file_qty = array($sales_book_file_qty, $sales_flat_file_qty, $sales_box_file_qty, $purchase_flat_file_qty,$purchase_box_file_qty,$bank_statment_folder_qty,$bank_statment_pass_book_qty,$bank_statment_flat_file_qty, $loan_statment_folder_qty, $loan_statment_flat_file_qty,$expenses_flat_file_qty, $expenses_box_file_qty, $other_file_qty1, $other_file_qty2, $other_file_qty3);
  
  
  $file_period = array($sales_book_file_period, $sales_flat_file_period, $sales_box_file_period, $purchase_flat_file_period,$purchase_box_file_period,$bank_statment_folder_period,$bank_statment_pass_book_period,$bank_statment_flat_file_period, $loan_statment_folder_period, $loan_statment_flat_file_period,$expenses_flat_file_period, $expenses_box_file_period, $other_file_period1, $other_file_period2, $other_file_period3);
  
    $file_remark = array($sales_book_file_remark, $sales_flat_file_remark, $sales_box_file_remark, $purchase_flat_file_remark,$purchase_box_file_remark,$bank_statment_folder_remark,$bank_statment_pass_book_remark,$bank_statment_flat_file_remark, $loan_statment_folder_remark, $loan_statment_flat_file_remark,$expenses_flat_file_remark, $expenses_box_file_remark, $other_file_remark1, $other_file_remark2, $other_file_remark3);
   
   $count = sizeof($file_qty);
   
   for($i=0;$i<$count;$i++)
   {
     if($file_qty[$i] != '0' && $file_qty[$i] != '')
	 {
	  $sq2 = mysql_query("insert into stock_trans values('','$date1','Misc','$cust_code','$file_names[$i]','+$file_qty[$i]','$_SESSION[txt_login_name]','$current_time')");
	 }
   }
   
   
  for($i=0;$i<$count;$i++)
   {
     if($file_qty[$i] != '')
	 {
	  if($file_qty[$i] != '0')
	 {
	   $m1 = mysql_query("select * from ward_stock where file_name='$file_names[$i]' and cust_code='$cust_code'");
	   if($rm1 = mysql_fetch_assoc($m1))
	   {
	       $tot_qty = $rm1['file_qty'] + $file_qty[$i];
		   $sq1 = mysql_query("update ward_stock set file_qty='$tot_qty' where file_name='$rm1[file_name]' and cust_code='$cust_code'");
	   }
	   else
	   {
	   		$sq1 = mysql_query("insert into ward_stock values('$cust_code','$file_names[$i]','$file_qty[$i]','$date1','','$c_b_no','$cupboard_location', '$file_period[$i]', '$file_remark[$i]')");
			
	   }
	   }
	 }
   }
	 	
	 if(!$sq1)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Files Posted to stock!!!";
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
	
		
		public function create_courier($courier_code,$type,$customer_code,$content_1,$content_2,$content_3,$content_4,$content_5,$remarks,$courier_company_code,$status,$created_by,$created_date,$created_by_department,$created_remarks,$in_time)
	{
	//echo "in insert";
	if($courier_code!='' && $customer_code!='Select' && $content_1!='' && $courier_company_code!='select') 
	{
	
	$count =0;
$qry=mysql_query("select courier_code from courier_details;");
while ($row=mysql_fetch_assoc($qry))
{
	$count=$count + 1;
}
$count=$count + 1;
$courier_code="C".$count;
	
	 $sq = "insert into courier_details values ('$courier_code','$type','$customer_code','$content_1','$content_2','$content_3','$content_4','$content_5','$remarks','$courier_company_code','$status','$created_by','$created_date','$created_by_department','$created_remarks','','','','','','','','','','','','','','','','','','','','','','','$in_time','','','','')";
	 
	  $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo $courier_code." Courier Created successfully!!!";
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
	
	public function accept_courier($courier_code,$accepted_on,$accepted_by,$accepted_remarks)
	{
		
		$sq = "update courier_details set status='Accepted',accepted_on='$accepted_on',accepted_by='$accepted_by',accepted_remarks='$accepted_remarks' where courier_code='$courier_code'";
		$res=$this->query($sq);
		if ($res)
			echo "Courier Accepted Successfully";
			mysql_close($this->db);
	}
	public function approve_courier($courier_code,$approved_ok,$approved_date,$approved_by,$approved_remarks)
	{
		
		$sq = "update courier_details set status='Approved',approved_ok='$approved_ok',approved_date='$approved_date',approved_by='$approved_by',approved_remarks='$approved_remarks' where courier_code='$courier_code'";
		$res=$this->query($sq);
		if ($res)
			echo "Courier Approved Successfully";
			mysql_close($this->db);
	}
	public function deliver_courier($courier_code,$delivered_code,$delivered_date,$delivered_remarks,$delivery_acknowledged_by)
	{
		
		$sq = "update courier_details set status='Delivered',delivered_code='$delivered_code',delivered_date='$delivered_date',delivered_remarks='$delivered_remarks',delivery_acknowledged_by='$delivery_acknowledged_by' where courier_code='$courier_code'";
		$res=$this->query($sq);
		if ($res)
			echo "Courier Delivered Successfully";
			mysql_close($this->db);
	}
	public function authorize_courier($courier_code,$authorized_date,$authorized_by,$authorized_remarks)
	{
		
		$sq = "update courier_details set status='Authorized',authorized_date='$authorized_date',authorized_by='$authorized_by',authorized_remarks='$authorized_remarks' where courier_code='$courier_code'";
		$res=$this->query($sq);
		if ($res)
			echo "Courier Authorized Successfully";
			mysql_close($this->db);
	}
	public function return_courier($courier_code,$returned_date,$return_accepted_by,$returned_reason,$returned_remarks)
	{

		$sq = "update courier_details set status='Returned',courier_code='$courier_code',returned_date='$returned_date',return_accepted_by='$return_accepted_by',returned_reason='$returned_reason',returned_remarks='$returned_remarks' where courier_code='$courier_code'";
		$res=$this->query($sq);
		if ($res)
			echo "Courier Returned Successfully";
			mysql_close($this->db);
	}
	
	
	public function dispatch_courier($courier_code,$dispatched_on,$dispatched_by,$dispatch_to_person,$contact_no,$out_time)
	{

		$sq = "update courier_details set status='Dispatched',courier_code='$courier_code',dispatched_on='$dispatched_on',dispatched_by='$dispatched_by',dispatch_to_person='$dispatch_to_person',contact_no='$contact_no',out_time='$out_time' where courier_code='$courier_code'";
		$res=$this->query($sq);
		if ($res)
			echo "Courier Dispatch Successfully";
			mysql_close($this->db);
	}
	

//memo 4 jan 2013

public function create_memo($memo_code,$priority,$issued_to,$content_1,$content_2,$content_3,$content_4,$content_5,$content_6,$content_7,$content_8,$content_9,$content_10,$remarks,$status,$created_by,$issued_date,$created_by_department,$created_remarks,$issued_time,$client_code,$subject,$cc_1,$cc_2,$cc_3)
{
	if($memo_code!='' && $issued_to!='Select' && $content_1!='' && $client_code!='') 
	{
	$intime = time();
	
	$code = '';
$count = 0;
$zeros = '';

$sq = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
while($r = mysql_fetch_assoc($sq))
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
}

	$memo_code = $tot_code;
	
	$issued_date=$this->dateconvert($issued_date);
	
	 $sq = "insert into memo_details values ('$memo_code','$priority','$issued_to','$content_1','$content_2','$content_3','$content_4','$content_5','$content_6','$content_7','$content_8','$content_9','$content_10','$remarks','$status','$issued_time','$created_by','$issued_date','$created_by_department','$created_remarks','','','','','','','','','','$intime','0','','','','$client_code','$subject','','','','','','','$cc_1','','','$cc_2','','','$cc_3','','')";

	  $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo $memo_code." Memo Sent successfully!!!";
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




public function memo_update($memo_code,$content_1,$content_2,$content_3,$content_4,$content_5,$content_6,$content_7,$content_8,$content_9,$content_10,$remarks)
{
	if($content_1!='') 
	{
	 $sq = "update memo_details set content_1='$content_1',content_2='$content_2',content_3='$content_3',content_4='$content_4',content_5='$content_5',content_6='$content_6',content_7='$content_7',content_8='$content_8',content_9='$content_9',content_10='$content_10',remarks='$remarks' where memo_code='$memo_code'";
	  $res = $this->query($sq);
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo "Memo Updated successfully!!!";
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

	public function complete_memo($memo_code,$completed_date,$completed_by,$completed_remarks)
	{
		$completed_date=$this->dateconvert_memo($completed_date);
		$sq = "update memo_details set status='Completed',completed_by='$completed_by',completed_date='$completed_date',completed_remarks='$completed_remarks' where memo_code='$memo_code'";
		$res=$this->query($sq);
		if ($res)
			echo "Memo Completed Successfully";
			mysql_close($this->db);
	}
	
	public function approve_memo($memo_code,$approved_date,$approved_by,$approved_remarks)
	{
		$approved_date=$this->dateconvert_memo($approved_date);
		$sq = "update memo_details set status='Approved',approved_by='$approved_by',approved_date='$approved_date',approved_remarks='$approved_remarks' where memo_code='$memo_code'";
		$res=$this->query($sq);
		if ($res)
			echo "Memo Approved Successfully";
			mysql_close($this->db);
	}
	
	
	
	public function authorize_memo($memo_code,$authorized_date,$authorized_by,$authorized_remarks)
	{
		$authorized_date=$this->dateconvert_memo($authorized_date);
		$sq = "update memo_details set status='Authorized',authorized_by='$authorized_by',authorized_date='$authorized_date',authorized_remarks='$authorized_remarks',rejection_flag='' where memo_code='$memo_code'";
		$res=$this->query($sq);
		if ($res)
			echo "Memo Authorized Successfully";
			mysql_close($this->db);
	}	
	
		public function task_done_memo($memo_code,$task_done_date,$task_done_by,$task_done_remarks)
	{
		$task_done_date=$this->dateconvert_memo($task_done_date);
		$sq = "update memo_details set status='Memo Task Done',task_done_by='$task_done_by',task_done_date='$task_done_date',task_done_remarks='$task_done_remarks' where memo_code='$memo_code'";
		$res=$this->query($sq);
		if ($res)
			echo "Status Updated to Memo Task Done Successfully";
			mysql_close($this->db);
	}
		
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

public function dateconvert_memo($regis_date) 
{
	if($regis_date=='')
	{
		return $regis_date;
	}
	else
	{
		$regis_date = date('Y/m/d H:i:s', strtotime($regis_date));
		return $regis_date;
	}
}

//end for date convert
	
//end of memo 4 jan 2013

	
	public function add_gift_deed($gd_no, $token_no, $date, $name_of_the_person_giving_gift, $name_of_beneficiaries, $age_of_person, $residential_address, $reason_for_gift, $relation_with_person, $ownership_and_possession, $stamp_paper, $witness, $witness1, $gift_registered, $estimated_charges,$bill_no,$bill_date, $amount,$prepared_by, $work_done_by, $approved_by, $status)
	{
	//echo "in insert";
	if($gd_no!='' && $token_no!='select' && $name_of_the_person_giving_gift!=''  ) 
	{

	 $sq = "insert into gift_deed values('$gd_no', '$date', '$token_no', '$name_of_the_person_giving_gift', '$name_of_beneficiaries', '$age_of_person', '$residential_address', '$reason_for_gift', '$relation_with_person', '$ownership_and_possession', '$stamp_paper', '$witness', '$witness1', '$gift_registered', '$estimated_charges','$bill_no','$bill_date', '$amount','$prepared_by', '$work_done_by', '$approved_by', '$status')";
	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Gift Deed Record added successfully!!!";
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
	
	
	public function update_gift_deed($gd_no, $token_no, $date, $name_of_the_person_giving_gift, $name_of_beneficiaries, $age_of_person, $residential_address, $reason_for_gift, $relation_with_person, $ownership_and_possession, $stamp_paper, $witness, $witness1, $gift_registered, $estimated_charges,$bill_no,$bill_date, $amount,$prepared_by, $work_done_by, $approved_by, $status)
	{
	//echo "in insert";
	if($gd_no!='' && $token_no!='Select' && $name_of_the_person_giving_gift!='') 
	{

	  $sq = "update gift_deed set date='$date', token_no ='$token_no',name_of_the_person_giving_gift ='$name_of_the_person_giving_gift', name_of_beneficiaries='$name_of_beneficiaries', age_of_person_giving_gift ='$age_of_person', residential_address='$residential_address', reason_for_gift='$reason_for_gift', relation_with_person_receiving_gift ='$relation_with_person', ownership_and_possession_of_the_property='$ownership_and_possession', stamp_paper ='$stamp_paper', witness1='$witness', witness2='$witness1', gift_deed_registered='$gift_registered', estimated_charges='$estimated_charges',bill_no='$bill_no',bill_date ='$bill_date', amount='$amount',prepared_by ='$prepared_by', work_done_by='$work_done_by', approved_by ='$approved_by', status='$status' where gd_no='$gd_no'";

	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  

	  echo "Gift Deed Record updated successfully!!!";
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
	
		
	public function addinfo($code, $name, $address1,  $address2,  $address3, $address4, $city, $pin_code, $state, $country, $phone_number, $landline, $email, $alternate_email,$person_name,$contact_no,$vendor_caterory,$status)
	{
	//echo "in insert";
	if($code!='' && $name!='' && $address1!='' && $phone_number!='') 
	{

$count = 0;
$sql=mysql_query("SELECT courier_company_code from courier_company_master order by courier_company_code");
  while($row = mysql_fetch_assoc($sql))
   {
      $count = $count + 1;
   }
    $var = $count + 1;
   $code = "C".$var;


	 $sq = "insert into courier_company_master values('$code', '$name', '$address1',  '$address2',  '$address3', '$address4', '$city', '$pin_code', '$state', '$country', '$phone_number', '$landline', '$email', '$alternate_email','$person_name','$contact_no','$vendor_caterory','$status')";
	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo $code." Courier Company Info added successfully!!!";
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
	
	public function updateinfo($code, $name, $address1,  $address2,  $address3, $address4, $city, $pin_code, $state, $country, $phone_number, $landline, $email, $alternate_email,$person_name,$contact_no,$vendor_caterory,$status)
	{
	//echo "in insert";
	if($code!='' && $name!='' && $address1!='' && $phone_number!='') 
	{

	 $sq = "update courier_company_master set courier_company_name='$name',address_1='$address1', address_2='$address2', address_3='$address3',address_4='$address4',city='$city',pin_code='$pin_code',state='$state', country='$country', phone_no='$phone_number', landline_no='$landline', email_id='$email', alternate_email='$alternate_email',person_name='$person_name',contact_no='$contact_no',vendor_caterory='$vendor_caterory',status='$status' where courier_company_code	='$code'";
	 $date =date('Y/m/d');
	

	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Courier Company info updated successfully!!!";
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
	
	public function update_user($user_name, $password, $role)
	{
            
   
	    if($user_name == '')  
		{
		  echo "Required fields can not be left blank";
		  exit(0);
		}  

	
	 
	    if($password == '')  
		{
		  echo "Required fields can not be left blank";
		  exit(0);
		}  

	
	
	
	
	
	  $sq = mysql_query("update login set password='$password', role='$role' where emp_no='$user_name'");
       
		 
	 if(!$sq)
	 {
	 		$value = FALSE;
			echo "ERROR";
	  }
      ELSE
	  {	  
	  		echo "User Password and role updated successfully!!!";
	   		$value = TRUE;
	   		RETURN $value;
	  }
	  mysql_close($this->db);
	  }
	  
	  
	  
	  	public function reject_memo($memo_code,$rejected_remarks_old,$rejected_remarks_new)
	{
		if ($rejected_remarks_new!='')
		{
			$qry=mysql_query("select status from memo_details where memo_code='$memo_code'");
			$row=mysql_fetch_assoc($qry);
			if ($row['status']=='Approved')
			{ $status='Completed'; }
			else if ($row['status']=='Completed')
			{ $status='Memo Task Done'; }
			else if ($row['status']=='Memo Task Done')
			{ $status='Created'; }
			$qry=mysql_query("select emp_name from emp where emp_no='$_SESSION[emp_number]'");
			$row=mysql_fetch_assoc($qry);
			if ($rejected_remarks_new!='')
			{
				$remark=$rejected_remarks_old.$row['emp_name'].":".$rejected_remarks_new."\n";
				$sq = "update memo_details set status='$status',rejected_remarks='$remark',rejection_flag='Rejected' where memo_code='$memo_code'";
			}
			else

			{
				$sq = "update memo_details set status='$status',rejection_flag='Rejected' where memo_code='$memo_code'";
			}
			$res=$this->query($sq);
			if ($res)
				echo "Memo Rejected Successfully";
		}
		else
		{		echo "Rejected Remark Is Mandatory";	}
				mysql_close($this->db);
	}
	
	public function seen_memo($memo_code,$seen_by,$seen_date,$seen_remarks)
	{
		$seentime = time();
		$seen_date=$this->dateconvert_memo($seen_date);
		$sq = "update memo_details set status='Seen',seen_time='$seentime',seen_by='$seen_by',seen_date='$seen_date',seen_remarks='$seen_remarks' where memo_code='$memo_code' and status='Created'";
		$res=$this->query($sq);
		if ($res)
			echo "Memo Seen Successfully";
			mysql_close($this->db);

	}
	
	public function seen_memo_cc($memo_code,$seen_date,$seen_remarks,$cc_id)
	{
	$seen_date=$this->dateconvert_memo($seen_date);
		if ($cc_id=='1')
		{
			$sq = "update memo_details set seen_date_cc_1='$seen_date',remarks_cc_1='$seen_remarks' where memo_code='$memo_code'";		
		}
		else if ($cc_id=='2')
		{
			$sq = "update memo_details set seen_date_cc_2='$seen_date',remarks_cc_2='$seen_remarks' where memo_code='$memo_code'";		
		}
		else if ($cc_id=='3')
		{
			$sq = "update memo_details set seen_date_cc_3='$seen_date',remarks_cc_3='$seen_remarks' where memo_code='$memo_code'";		
		}
				
		$res=$this->query($sq);
		if ($res)
			echo "Memo Seen Successfully";
			mysql_close($this->db);

	}
	
	
	//generic approve authorize functions
public function generic_hod($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key)
{
	$sq = "update $tablename set generic_status='Approved By HOD' where $primary_field='$primary_key'";
	$res=$this->query($sq);
	$intime = time();
	//echo "date".$date;
    $date=$this->dateconvert($date);	
	$date1 = date('Y-m-d');
	//echo "after conversion date".$date1;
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
	
    //$date1=$this->dateconvert($date);	
	$date1 = date('Y-m-d');
	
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
	//echo "date".$date;
    //$date1=$this->dateconvert($date);	
	//echo "after conversion date".$date1;
	$date1 = date('Y-m-d');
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
    //$date=$this->dateconvert($date);	
	$date1 = date('Y-m-d');
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Rejected','')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Rejected Successfully";
	mysql_close($this->db);		
}

//generic approve authorize functions




// Courier Inward



public function add_courier_inward($courier_code,$type,$customer_code,$content_1,$content_2,$content_3,$content_4,$content_5,$remarks,$courier_company_code,$assigned_to,$status,$in_time,$recieved_by,$recieved_date,$recieved_remarks)
	{
	$intime = time();
	$recieved_date=$this->dateconvert($recieved_date);
		
	if($customer_code!='Select' && $content_1!='' && $courier_company_code!='select' && $assigned_to!='select' && $courier_company_code!='') 
	{
	 //$recieved_date1=$this->dateconvert($recieved_date) ;
	 
	 $count =0;
$qry=mysql_query("select courier_code from courier_inword;");
while ($row=mysql_fetch_assoc($qry))
{
	$count=$count + 1;
}
$count=$count + 1;
$courier_code="CI".$count;
	 
	 
	 $sq = "insert into courier_inword values ('$courier_code','$type','$customer_code','$content_1','$content_2','$content_3','$content_4','$content_5','$remarks','$courier_company_code','$assigned_to','$status','$intime','$recieved_by','$recieved_date','$recieved_remarks','','','','','','','','','','','')";
	 
	  $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo $courier_code." Courier Inward successfully!!!";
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



public function acknowledged_inward_courier($courier_code,$acknowledged_by,$acknowledged_date,$acknowledged_remarks)
	{
	    $qry=mysql_query("select status from courier_inword where courier_code='$courier_code'");
		$row=mysql_fetch_assoc($qry);
		
		$status='Acknowledged'; 
		$outtime = time();
	    $acknowledged_date=$this->dateconvert($acknowledged_date);
		
		$sq = "update courier_inword set status='$status',acknowledge_by='$acknowledged_by',acknowledge_date='$acknowledged_date',acknowledge_remark='$acknowledged_remarks',out_time = '$outtime' where courier_code='$courier_code'";
	     
	$res = $this->query($sq);
	
	
		if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	 }
      ELSE
	  {	  
	  echo "Courier Inward Acknowledged Updated Successfully!!!";
	   $value = TRUE;
	   RETURN $value;
	  }
	
	  mysql_close($this->db);
	}
	
	public function approve_inward_courier($courier_code,$approved_by,$approved_date,$approved_remarks)
	{
	    $qry=mysql_query("select status from courier_inword where courier_code='$courier_code'");
		$row=mysql_fetch_assoc($qry);
		
		$status='Approve'; 
		$approved_date=$this->dateconvert($approved_date);
		
		$sq = "update courier_inword set status='$status',approved_by='$approved_by',approved_date='$approved_date',approved_remarks='$approved_remarks' where courier_code='$courier_code'";
	     
	$res = $this->query($sq);
	
	
		if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	 }
      ELSE
	  {	  
	  echo "Courier Inward Approve Updated Successfully!!!";
	   $value = TRUE;
	   RETURN $value;
	  }
	
	  mysql_close($this->db);
	}

public function authorize_inward_courier($courier_code,$authorized_date,$authorized_by,$authorized_remarks)
	{
	    $qry=mysql_query("select status from courier_inword where courier_code='$courier_code'");
		$row=mysql_fetch_assoc($qry);
		
		$status='Authorize'; 
		$authorized_date=$this->dateconvert($authorized_date);
		
		$sq = "update courier_inword set status='$status',authorized_date='$authorized_date',authorized_by='$authorized_by',authorized_remarks='$authorized_remarks' where courier_code='$courier_code'";
	     
	$res = $this->query($sq);


	
	
		if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	 }
      ELSE
	  {	  
	  echo "Courier Inward Authorize Updated Successfully!!!";
	   $value = TRUE;
	   RETURN $value;
	  }
	
	  mysql_close($this->db);
	}


// End Courier Inward


//////////////////////////////////////////////////////////////Timesheet//////////////////////////////////////////////////

public function daily_timesheet($emp_id, $date, $client_id, $dept_id, $task_id, $start_time, $end_time, $elapsed_time,$year,$priod,$remark)
	{



     

	if($emp_id!='' && $dept_id!='select' && $task_id!='select' ) 
	{
	  $var  = 0;
	  $counter = 0;

    // echo $start_time;

     date_default_timezone_set('Asia/Calcutta');
     $current_date = date('Y-m-d');
	 $st_time = strtotime("$current_date $start_time");
	 



	// echo $st_time;
	

      $sq_timesheet = mysql_query("select * from daily_timesheet_entry where emp_id='$emp_id' and date='$current_date'");
	  if($r_timesheet = mysql_fetch_assoc($sq_timesheet))
      {
	      $code = $r_timesheet['timesheet_id'];
	  }
     else
	 {
	    $s = mysql_query("select * from daily_timesheet_entry");
	 	while($m = mysql_fetch_assoc($s))
	 	{
	    		$var = $var + 1;
		}
	 	$var = $var + 1;
		$code = 'T'.$var;
		
		$sq_dept = mysql_query("select * from emp where emp_no='$emp_id'");
		while($r_dept = mysql_fetch_assoc($sq_dept))
		{
		  $dept = $r_dept['dept_no'];
		}
		//$first_login_time_res = mysql_fetch_assoc(mysql_query("select first_login_time from login where emp_no='$_SESSION[emp_number]'"));
		//echo ""
		//$first_login_time = $first_login_time_res['first_login_time'];
		//$start_time = date('h:i a', $first_login_time);



		

		$sq2 = mysql_query("insert into daily_timesheet_entry values('$code', '$emp_id', '$current_date', '$dept', '', '', '', '', '', '', 'Created','','','')");
	 }
	 
	

    
	  if($client_id!='select' || $dept_id!='select' || $task_id!='select' || $start_time!='')
	  {



	  

	     $sq_lines = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$code'");
		 $r_lines = mysql_num_rows($sq_lines);
		 $r_lines = $r_lines + 1;
	     $sq3 = mysql_query("insert into daily_timesheet_entry_lines values('$code', '$r_lines', '$client_id', '$dept_id', '$task_id','', '$st_time', '$end_time', '$elapsed_time', '', '', '','','','','','$year','$priod','$remark','Created','')");
	  }
	
	 
	 if(!$sq3)
	 {
	 		$value = FALSE;
			echo "ERROR";
	  }
      ELSE
	  {	  
	  		echo "Timesheet entry added successfully!!!";
	   		$value = TRUE;
	   		RETURN $value;
	  }
	  }
	  else
	  {
			echo "Required fields can not be left blank";
	  }
	}	
	
	
	
	public function daily_timesheet_complete($timesheet_id, $timesheet_line_no, $end_time,$start_time, $remark)
	{
	if($start_time == '')
	{
	  echo "Start time can not be left blank";
	  exit(0);
	}
	else if($end_time == '')
	{
	  echo "End time can not be left blank";
	  exit(0);
	}
	function get_time_ago($time_stamp, $time_stamp1)
  {
    $time_difference = $time_stamp1 - $time_stamp;
	
	
	
    if ($time_difference >= 60 * 60 * 24 * 365.242199)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	
        //return get_time_ago_string($time_stamp, 60 * 60 * 24 * 365.242199, 'year');
    }
    elseif ($time_difference >= 60 * 60 * 24 * 30.4368499)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24 * 30.4368499, 'month');
    }
    elseif ($time_difference >= 60 * 60 * 24 * 7)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24 * 7, 'week');
    }
    elseif ($time_difference >= 60 * 60 * 24)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24, 'day');
    }
    elseif ($time_difference >= 60 * 60)
    {
	 	$time_difference = $time_difference / 60;
		return $time_difference;
	

	  // return get_time_ago_string($time_stamp, 60, 'minute');
    }
    else
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60, 'minute');
    }
}			
	//echo "in insert";
	if($end_time!='' ) 
	{
      
     //$end_time = time();
	 date_default_timezone_set('Asia/Calcutta');
	 $date = date('Y-m-d');
	// echo $end_time;
	// echo $start_time;
	 
	$end_time = strtotime("$date $end_time");
	$start_time = strtotime("$date $start_time");
	
	//echo $end_time;
	//echo " ".$start_time;
	
	if($start_time > $end_time)
	{
	  echo "Can not complete task, End Time can not be less than Start Time";
	  exit(0);
	}
	 
	 $timediff = get_time_ago($start_time, $end_time);

if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
 
}
else
{
//$timediff = $timediff / 60;
//$timediff = intval($timediff)." Hours";
  $timediffhr = $timediff / 60;
  $timediff = intval($timediffhr)." Hrs"; 
  $timediffmin = intval($timediffhr);
  $t = $timediffhr - $timediffmin;
  $t = $t * 60;
  $t = intval($t);
  if($t != 0)
  {
    $timediff = $timediff." ".$t." Min";
  }
}
	
	$timediff = strtotime("$date $timediff");
	
	 // echo $timediff;
	// $time_diff = strtotime("$date $time_diff");
	  //echo $time_diff;
	// $sq1=mysql_query("update daily_timesheet_entry set status='Complete' where timesheet_id='$timesheet_id'");
	 
	 $sq = "update daily_timesheet_entry_lines set start_time='$start_time', end_time='$end_time',elapsed_time='$timediff',remark='$remark',status='Complete' where timesheet_id='$timesheet_id' and timesheet_line_no='$timesheet_line_no'";
	
	 $date =date('Y/m/d');
	 
	 $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Timesheet Completed successfully!!!";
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


	

	public function update_daily_timesheet($timesheet_id, $emp_id, $total_appr_time, $client_id, $dept_id, $task_id,$actual_time, $app_hrs, $variance, $remark, $sr_no, $appremark, $total_variance)
	{
    
        
    date_default_timezone_set('Asia/Calcutta');
	$date = date('Y-m-d');
	 
	//$app_hrs = strtotime("$date $app_hrs");
	
	//$variance = strtotime("$date $variance");
	
	
	
    $count = sizeof($client_id);
	
	for($s=0;$s<$count;$s++)
	{
	    if($app_hrs[$s] == '')  
		{
		  echo "Required fields can not be left blank";
		  exit(0);
		}  
	}
	
	$sq1 = mysql_query("update daily_timesheet_entry set status='approved',total_approved_time='$total_appr_time', total_approved_variance='$total_variance' where timesheet_id='$timesheet_id'");
	 

	for($i=0;$i<$count;$i++)
	{
	  $sq = mysql_query("update daily_timesheet_entry_lines set approved_time='$app_hrs[$i]',app_variance='$variance[$i]', status='approved', approved_remark='$appremark[$i]' where timesheet_id='$timesheet_id' and timesheet_line_no='$sr_no[$i]'");




	}	
		 
	 if(!$sq)
	 {
	 		$value = FALSE;
			echo "ERROR";
	  }
      ELSE
	  {	  
	  		echo "Timesheet Approved successfully!!!";
	   		$value = TRUE;
	   		RETURN $value;
	  }
	  mysql_close($this->db);
	  }
	
	

    public function authorise_daily_timesheet($timesheet_id, $emp_id, $total_auth_time, $client_id, $dept_id, $task_id, $actual_time, $app_hrs,$auth_hrs, $auth_variance, $remark, $sr_no, $total_variance)
	{
        
    date_default_timezone_set('Asia/Calcutta');
	$date = date('Y-m-d');
	 
	//$app_hrs = strtotime("$date $app_hrs");
	
	//$variance = strtotime("$date $variance");
	
	
	
    $count = sizeof($client_id);
	
	for($s=0;$s<$count;$s++)
	{
	    if($auth_hrs[$s] == '')  
		{
		  echo "Required fields can not be left blank";
		  exit(0);
		}  
	}
	
	$sq1 = mysql_query("update daily_timesheet_entry set status='authorized',total_authorized_time='$total_auth_time', total_auth_variance='$total_variance' where timesheet_id='$timesheet_id'");
	 
	for($i=0;$i<$count;$i++)
	{
	  $sq = mysql_query("update daily_timesheet_entry_lines set authorized_time='$auth_hrs[$i]',auth_variance='$auth_variance[$i]',authorized_remark='$remark[$i]', status='authorized' where timesheet_id='$timesheet_id' and timesheet_line_no='$sr_no[$i]'");
	}	
		 
	 if(!$sq)
	 {
	 		$value = FALSE;
			echo "ERROR";
	  }
      ELSE
	  {	  
	  		echo "Timesheet Authorized successfully!!!";

	   		$value = TRUE;
	   		RETURN $value;
	  }
	  mysql_close($this->db);
	  }
	
	  
	  
	    public function complete_whole_timesheet($emp_id, $date, $logged_in_time, $expected_time, $timesheet_hrs, $correction_remark)
	{



	

    date_default_timezone_set('Asia/Calcutta');
	$current_date = date('Y-m-d');








	




	  $sq_timesheet = mysql_query("select * from daily_timesheet_entry where emp_id='$emp_id' and date='$current_date'");
	  while($r_timesheet = mysql_fetch_assoc($sq_timesheet))
      {	   
	   $sq_lines = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$r_timesheet[timesheet_id]' and status='Created'");
	   $num_row = mysql_num_rows($sq_lines);
	   if($num_row != 0)
	   {
	   	//echo "total time".$timesheet_hrs;
	   	 //$sq1 = mysql_query("update daily_timesheet_entry set timesheet_hrs='$timesheet_hrs' where timesheet_id='$r_timesheet[timesheet_id]'");
	   
	     echo "Can not complete timesheet, Some tasks are Pending";		 
		 exit(0);
	   }
	  



	  echo "total time ".$timesheet_hrs;
	  $sq1 = mysql_query("update daily_timesheet_entry set status='completed', total_time_reqd='$timesheet_hrs',logged_in_time='$logged_in_time', expected_time_hrs='$expected_time', timesheet_hrs='$timesheet_hrs', correction_remark='$correction_remark' where timesheet_id='$r_timesheet[timesheet_id]'");   
	  }
	  
	
  
		 

	 if(!$sq1)
	 {
	 		$value = FALSE;
			echo "ERROR";
	  }
      ELSE
	  {	  
	  		echo "Timesheet Completed successfully!!!";
	   		$value = TRUE;
	   		RETURN $value;
	  }
	  mysql_close($this->db);
	  }



	//for task
	
	public function add_process($sr_no,$process_name, $desc)
	{
	$count = sizeof($sr_no);
	for($i=0;$i<$count;$i++)
	{

		if($process_name[$i]=='')
		  {
			echo "Required Field Can not be Left Blank";
			exit(0);
		  }
		$sql2 = mysql_query("select * from process where process_name='$process_name[$i]'");
		$num_rows = mysql_num_rows($sql2);
		if($num_rows > 0)
		{
	 		 echo "Same Process already exists";
	  		 exit(0);
		}
	}
	 
  for($s=0;$s<$count;$s++)
   {
		if($process_name[$s]!='')
		{
		      $sq = mysql_query("insert into process values('', '$process_name[$s]','$desc[$s]')");
		}	
   }
	 if(!$sq)
	 {
	    $value = FALSE;
	    echo "ERROR";
	 }
      ELSE
	 {	  
	  echo "Process Added successfully!!!";
	   $value = TRUE;
	   RETURN $value;
	 }
        mysql_close($this->db);
	}

public function update_process($process_id, $process_name,$desc)
	{
	$count = sizeof($process_id);
	for($i=0;$i<$count;$i++)
	{
		if($process_name[$i]=='')
		  {
			echo "Required Field Can not be Left Blank";
			exit(0);
		  }
		
	}
	 
  for($s=0;$s<$count;$s++)
   {
		if($process_name[$s]!='')
		{
		
		      $sq1 = mysql_query("update process set process_name='$process_name[$s]' where process_id='$process_id[$s]'");
		}	
   }
	 if(!$sq1)
	 {
	    $value = FALSE;
	    echo "ERROR";
	 }
      ELSE
	 {	  
	  echo "Process Updated successfully!!!";
	   $value = TRUE;
	   RETURN $value;
	 }
         mysql_close($this->db);
	}

public function add_template($sr_no,$templ_name, $desc)
	{
	$count = sizeof($sr_no);
	for($i=0;$i<$count;$i++)
	{
		if($templ_name[$i]=='')
		  {
			echo "Required Field Can not be Left Blank";
			exit(0);
		  }
		$sql2 = mysql_query("select * from template where templ_name='$templ_name[$i]'");
		$num_rows = mysql_num_rows($sql2);

		if($num_rows > 0)
		{
	 		 echo "Same Template already exists";
	  		 exit(0);
		}
	}
	 
  for($s=0;$s<$count;$s++)
   {
		if($templ_name[$s]!='')
		{
			  ///ShriAdded 1Feb18
			  $sqNum = mysql_query("select * from template");
		      $num_rows = mysql_num_rows($sqNum) + 1;
			  ///ShriAdded 1Feb18
		      $sq = mysql_query("insert into template values('$num_rows', '$templ_name[$s]','$desc[$s]','')");
		}	
   }
	 if(!$sq)
	 {
	    $value = FALSE;
	    echo "ERROR";
	 }
      ELSE
	 {	  
	  echo "Template Added successfully!!!";
	   $value = TRUE;
	   RETURN $value;
	 }
        mysql_close($this->db);
	}

public function update_template($templ_id, $templ_name,$desc)
	{
	$count = sizeof($templ_id);

	for($i=0;$i<$count;$i++)
	{
		if($templ_name[$i]=='')
		  {
			echo "Required Field Can not be Left Blank";
			exit(0);
		  }
		
	}
	 
  for($s=0;$s<$count;$s++)
   {
		if($templ_name[$s]!='')
		{
		//echo $desc[$s];
		      $sq1 = mysql_query("update template set templ_name='$templ_name[$s]' where templ_id='$templ_id[$s]'");
		}	
   }
	 if(!$sq1)
	 {
	    $value = FALSE;
	    echo "ERROR";
	 }
      ELSE
	 {	  
	  echo "Template Updated successfully!!!";
	   $value = TRUE;
	   RETURN $value;
	 }
         mysql_close($this->db);
	}
	
	public function add_task($task_id,$input_type,$input_id,$year,$task_desc,$task_remark,$target_end_date,$start_date,$actual_end_date,$assigned_to,$assigned_remark,$task_status,$created_by,$created_date,$client_name,$task_id_from_tasks)
{
$target_end_date1=$this->dateconvert($target_end_date);
$start_date1=$this->dateconvert($start_date);
$actual_end_date1=$this->dateconvert($actual_end_date);
$created_date1=$this->dateconvert($created_date);

  $intime = time();
if ($input_type!='' && $target_end_date!='' && $assigned_to!='select' && $input_id!='' && $task_id_from_tasks!='' && $year!='' && $input_type!='' && $input_id!='' && $client_name!='')
	{
	//echo "Task Id FRom Task".$task_id_from_tasks;
	
$count = 0;
$sql1=mysql_query("SELECT task_id from task_master order by task_id");
while($row1 = mysql_fetch_assoc($sql1))
{
$count = $count + 1;
}
$var = $count + 1;
$task_id = 'TASK-'.$var;
	
	
  $sq = "insert into task_master values('$task_id','$input_type','$input_id','$year','$task_desc','$task_remark','$target_end_date1','$start_date1','$actual_end_date1','$assigned_to','$assigned_remark','$task_status','$created_by','$created_date1','','$client_name','$task_id_from_tasks','', '$intime', '0', '','','0','0')";
  
	$res = $this->query($sq);
 
    if($res)
   	{
   		echo $task_id." Task Saved Successfully";
		//echo "task_id_from_tasks".$task_id_from_tasks;
			$this->add_task_details($task_id,$task_id_from_tasks);
		
   	}

  }
 
	 else
    {
	 echo "Required Field Can't Be Left Blank";
 	}
 
}
        public function add_task_details($task_id,$task_id_from_tasks)
			{
			//find template id form tasks table
			$sq_template_id = mysql_query("select template_id from tasks where task_id='$task_id_from_tasks'");
			$row_template_id = mysql_fetch_assoc($sq_template_id);	
			$template_id = $row_template_id['template_id'];
						
			//find process id from template
			$sq_process_id = mysql_query("select process_id, sr_no from process_template where template_id='$template_id'");
				while($row_process_id = mysql_fetch_assoc($sq_process_id))
				{	
				$process_id = $row_process_id['process_id'];
				$sr_no = $row_process_id['sr_no'];
				$sq_task_id = "insert into task_details values('$task_id','$process_id','$sr_no','','','','')";
				$sq_result = $this->query($sq_task_id);
				}
		   
			}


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
	 
	 public function add_template_process($template_name,$sr_no,$process_name,$remark)
	{
	
	
	if($process_name!='select') 
	{
	
	$sq_delete = mysql_query("delete from process_template where template_id='$template_name'");
	
	$count = sizeof($sr_no);
	 for($i=0;$i<$count;$i++)
	{
		if($process_name[$i]=='select')
		  {
			echo "Required Field Can not be Left Blank";
			exit(0);
		  }
		$sql2 = mysql_query("select * from process_template where process_id='$process_name[$i]' and template_id='$template_name'");
		$num_rows = mysql_num_rows($sql2);
		if($num_rows > 0)
		{
	 		 echo "Same Process for selected Template already exists";
	  		 exit(0);
		}
	}
	 
            for($s=0;$s<$count;$s++)
		{
		if($process_name[$s]!='' )
			{
		
		   $sq1= mysql_query("select * from process where process_id='$process_name[$s]'");
		   while($row = mysql_fetch_assoc($sq1))
		  { 

		   $sq = mysql_query("insert into process_template values($template_name,'$sr_no[$s]','$row[process_id]','$remark[$s]')");
		  
		}	
	}
	}
	 if(!$sq)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Template Process added successfully!!!";	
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
	
	
	
		//////////////////////////////////////////////////////////////////////////////////////Update Template Process//////////////////////////////////
	
	 public function update_template_process($template_name,$sr_no,$process_name,$remark)
	{
	
	
	if($process_name!='select') 
	{
	
	$count = sizeof($sr_no);
	 for($i=0;$i<$count;$i++)
	{
		if($process_name[$i]=='select')
		  {
			echo "Required Field Can not be Left Blank";
			exit(0);
		  }
		//$sql2 = mysql_query("select * from process_template where process_id='$process_name[$i]' and template_id='$template_name'");
		//$num_rows = mysql_num_rows($sql2);
		//if($num_rows > 0)
		//{
	 	//	 echo "Same Process for selected Template already exists";
	  	//	 exit(0);
		//}
	}
	 
         for($s=0;$s<$count;$s++)
		{
		if($process_name[$s]!='' )
		{
		//echo $process_name[$s];
		//echo $template_name;
		//echo "**".$sr_no[$s];
	//	echo "Here";
	//	echo $process_name[$s];
		   $sq_process= mysql_query("select * from process where process_id='$process_name[$s]'");
		  while($row = mysql_fetch_assoc($sq_process))
		 { 
           echo $template_name." ";
		   echo $remark[$s]." ";
		   echo $sr_no[$s];
		 
		     $sq2 = mysql_query("update process_template set process_id='$row[process_id]', remark='$remark[$s]' where template_id='$template_name' and sr_no='$sr_no[$s]'");
	 	}	
	   }
	 }
	 if(!$sq_process)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Template Process Updated Successfully!!!";	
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
	
	
	public function add_form_template($form_id,$form_name,$department,$templ_name,$desc)
	{
	
	
	if($form_name!='select') 
	{
	
	$count = sizeof($form_id);
	 for($i=0;$i<$count;$i++)
	{
		if($form_name[$i]=='select' || $department[$i]=='select' || $templ_name[$i]=='select' )
		  {
			echo "Required Field Can not be Left Blank";
			exit(0);
		  }
		$sql2 = mysql_query("select * from form_template where form_name='$form_name[$i]'");
		$num_rows = mysql_num_rows($sql2);
		if($num_rows > 0)
		{
	 		 echo "Form Template already Exists";
	  		 exit(0);
		}
	}
	 
         for($s=0;$s<$count;$s++)
		{
		if($form_name[$s]!='' )
		{
		
		   $sq = mysql_query("insert into form_template values($form_id[$s],'$form_name[$s]','$department[$s]','$templ_name[$s]','$desc[$s]')");
                   $sq_update_task ="update tasks set template_id='$templ_name[$s]' where task_name='$form_name[$s]'";
		   $this->query($sq_update_task);
		  
		}	
	
	}
	 if(!$sq)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	  
	  echo "Template Assigned to Form successfully!!!";	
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




		public function complete_task_manually($task_id)
	{
			$intime2=time();
			$tempcount2=0;
			$actual_end_date=date('Y-m-d');
			$sq = "update task_master set task_status='Completed',actual_end_date='$actual_end_date',intime2='$intime2',tempcount2='$tempcount2' where task_id='$task_id'";
			$res = $this->query($sq);
			if(!$res)
			{
					$value = FALSE;
					echo "ERROR";
			}
			else
			{	  
					echo "Task Completed successfully!!!";
					$value = TRUE;
					RETURN $value;
			}
	}








public function cancel_task($task_id,$cancel_remarks)
{
	if ($cancel_remarks=='')
	{
		echo "Please Enter Cancel Remarks !!!";
	}
	else
	{
		$actual_end_date=date('Y-m-d');
		$sq = "update task_master set task_status='Cancelled',actual_end_date='$actual_end_date',cancel_remarks='$cancel_remarks' where task_id='$task_id'";
		$res = $this->query($sq);
		
		if(!$res)
		{
				$value = FALSE;
				echo "ERROR";
		}
		ELSE
		{	  
				echo "Task Cancelled successfully!!!";
				$value = TRUE;
				RETURN $value;
		}
	}
}


//end of task
	  public function add_schedule($schedule_id,$work_id,$schedule_name,$schedule_date,$schedule_year_from,$schedule_year_to,$from_due_date,$to_due_date,$schedule_desc,$schedule_remarks,$status,$type,$created_by,$created_date,$created_remarks)
{
	if ($schedule_name=='' || $schedule_date=='' || $schedule_year_from=='' || $schedule_year_to=='' || $from_due_date=='' || $to_due_date=='')
	{
		echo "Enter Required Fields !!!";
	}
	else
	{
				$year= $schedule_year_from."-".$schedule_year_to;
				$intime = time();
				$schedule_date1=$this->dateconvert($schedule_date);
				$from_due_date1=$this->dateconvert($from_due_date);
				$to_due_date1=$this->dateconvert($to_due_date);
				$created_date1=$this->dateconvert($created_date);
				
				$sq = "insert into schedule_master values ('$schedule_id','$schedule_name','$schedule_date1','$year','$from_due_date1','$to_due_date1','$schedule_desc','$schedule_remarks','$status','$type','$created_by','$created_date1','$created_remarks','','','','','','','$work_id','','','$intime','0')";
				$res=$this->query($sq);
				if ($res)
					echo "Schedule Added Successfully";
		
	}
}  

public function update_schedule($schedule_id,$work_id,$schedule_name,$schedule_date,$schedule_year_from,$from_due_date,$to_due_date,$schedule_desc,$schedule_remarks,$status,$type,$created_by,$created_date,$created_remarks)
{
	if ($schedule_name=='' || $schedule_date=='' || $schedule_year_from=='' || $from_due_date=='' || $to_due_date=='')
	{
		echo "Enter Required Fields !!!";
	}
	else
	{
		$year= $schedule_year_from;
		
		$schedule_date1=$this->dateconvert($schedule_date);
		$from_due_date1=$this->dateconvert($from_due_date);
		$to_due_date1=$this->dateconvert($to_due_date);
		$created_date1=$this->dateconvert($created_date);
				
		$sq = "update schedule_master set work='$work_id',name='$schedule_name',date_and_time_to_execute='$schedule_date1',year='$year',from_due_date='$from_due_date1',to_due_date='$to_due_date1',description='$schedule_desc',remarks='$schedule_remarks',status='$status',type='$type',created_by='$created_by',created_date='$created_date1',created_remarks='$created_remarks' where schedule_id='$schedule_id'";
		$res=$this->query($sq);
		if ($res)
			echo "Schedule Updated Successfully";			
	}

} 

public function execute_schedule($schedule_id)
{
		//$read_schedule = mysql_query("select * from schedule_master where schedule_id='$schedule_id' and flag!='Executed' and authorized_by!=''");

		$read_schedule = mysql_query("select * from schedule_master where schedule_id='$schedule_id' and flag!='Executed' and approved_by!=''");

		if (mysql_num_rows($read_schedule)>0)
		{
				$res_read_schedule = mysql_fetch_assoc($read_schedule);
				// data in variables for temp_task_master_for_schedular<== comes from schedule_master
				$input_type='Scheduler';
				$input_type_id=$res_read_schedule['schedule_id'];
				$year=$res_read_schedule['year'];
				$task_description=$res_read_schedule['description'];
				$task_remark=$res_read_schedule['remarks'];
				$target_end_date=$res_read_schedule['to_due_date'];
				$start_date=$res_read_schedule['from_due_date'];
				$task_status='Created';
				$created_by=$res_read_schedule['created_by'];
				$created_date=date('Y-m-d');
				$count = 0;
				//code to auto generate task_id in temp_task_master_for_schedular
				$sql1=mysql_query("select max(task_id) from temp_task_master_for_schedular");
				$row1 = mysql_fetch_assoc($sql1);
				$temp_id = $row1['max(task_id)'] + 1;
				//gain list of customers having that task
				$read_cust_tasks = mysql_query("select cust_code from cust_tasks where task_id='$res_read_schedule[work]' and work_type='$res_read_schedule[type]'");
				$total_task_counter = 0;
				while($res_cust_tasks = mysql_fetch_assoc($read_cust_tasks))
				{
						//generate tasks into temp table
						$cust_code=$res_cust_tasks['cust_code'];
						$chk_disabled = mysql_fetch_assoc(mysql_query("select status from customer_master where cust_code='$cust_code'"));
						if ($chk_disabled['status']=='Inactive' || $chk_disabled['status']=='Blacklist')
						{
							//for blacklist or inactive customers
						}
						else
						{

							$test=mysql_query("insert into temp_task_master_for_schedular values ('$temp_id','$input_type','$input_type_id','$year','$task_description','$task_remark','$target_end_date','$start_date','','','','$task_status','$created_by','$created_date','','$cust_code')");
							//increment task_id in temp_task_master_for_schedular
							$temp_id++;
							$total_task_counter++;
							//echo "Task ID=".$temp_id." Total Task Counter=".$total_task_counter;
							//create entries in task_header and task_details
							
						}
				}
				echo "Total No of Tasks Created By Schedular = ".$total_task_counter;
				date_default_timezone_set('Asia/Calcutta');		//to save time of last executed on
				$last_executed_date = date('Y-m-d h:m:s A');
				mysql_query("update schedule_master set flag='Executed',last_run_on='$last_executed_date' where schedule_id='$schedule_id'");
				
		}
		else
		{ 	
			$result=mysql_fetch_assoc(mysql_query("select * from schedule_master where schedule_id='$schedule_id'"));
			if ($result['authorized_by']=='')
			{	echo $result['schedule_id']." is not Authorized";	}
			
			if ($result['flag']=='Executed')
			{	echo $result['schedule_id']." is already Executed on ".$result['last_run_on'];	}
			
		}
//		mysql_close($this->db);
}



public function assign_schedule_task($seltask,$emp,$remarks,$target_end_date_ip)
{
$target_end_date_ip1=$this->dateconvert($target_end_date_ip);
//		echo "emp=".$emp." remarks=".$remarks." date=".$target_end_date;
		$taskcount = sizeof($seltask);
		if($seltask[0]=='')
		{
			echo "No task selected";
		}
		else
		{		
			for($i=0;$i<$taskcount;$i++)
			{
					$data_from_temp=mysql_fetch_assoc(mysql_query("select * from temp_task_master_for_schedular where task_id='$seltask[$i]'"));
					$task_id_old = $data_from_temp['task_id'];	//used to delete record from
					//to find work i.e task_id from tasks to use to search template
					//to fill entries in task_details
					$input_type_id = $data_from_temp['input_type_id'];
					$find_work_from_schedular_master=mysql_fetch_assoc(mysql_query("select work from schedule_master where schedule_id='$input_type_id'"));
					$work_id=$find_work_from_schedular_master['work'];
					//$task_id = $data_from_temp['task_id'];	//is not necessary new task_id for task_master to be used
					//code to auto generate task_id in task_master
					$sql1_tsk_mstr=mysql_query("select count(*) from task_master");
					$row_tsk_mstr = mysql_fetch_assoc($sql1_tsk_mstr);
					$task_id = "TASK-".($row_tsk_mstr['count(*)'] + 1);
							
					$input_type = $data_from_temp['input_type'];
					$input_type_id = $data_from_temp['input_type_id'];
					$year = $data_from_temp['year'];
					$task_description = $data_from_temp['task_description'];
					$task_remark = $data_from_temp['task_remark'];
					if ($target_end_date_ip!='')
					{	$target_end_date = $target_end_date_ip1;	}
					else
					{	$target_end_date = $data_from_temp['target_end_date'];	}
					$start_date = $data_from_temp['start_date'];
					//$actual_end_date = $data_from_temp['actual_end_date'];	//is not necessary 
					$assigned_to = $emp;
					if ($remarks!='')
					{	$assigned_remark = $remarks;	}
					else
					{	$assigned_remark = $data_from_temp['assigned_remark'];	}
					$task_status = 'Created';
					$created_by = $_SESSION['emp_number'];
					$created_date = $data_from_temp['created_date'];
					//$token_no = $data_from_temp['token_no'];	//is not necessary 
					$cust_code = $data_from_temp['cust_code'];
                 			$intime = time();
					$sq_ins = "insert into task_master values ('$task_id','$input_type','$input_type_id','$year','$task_description','$task_remark','$target_end_date','$start_date','','$assigned_to','$assigned_remark','$task_status','$created_by','$created_date','','$cust_code','$work_id','', '$intime', '0', '','','0','0')";
//					echo $sq_ins;
					$this->add_task_details($task_id,$work_id);
					$res_ins=$this->query($sq_ins);					
					if ($res_ins)
					{
							$sq_del = "delete from temp_task_master_for_schedular where task_id='$task_id_old'";
							$res_del=$this->query($sq_del);
							if ($res_del)
							{	
								//echo "deleted id=$task_id_old successfully";
							}
							else
							{
								//echo "delete error";
							}
							//echo "insert id=$task_id successfully";
						
					}
					else
					{
						//echo "insert error";
					}
			}
			echo "No of tasks assigned =".$taskcount;
		}	
		mysql_close($this->db);
}


public function approve_schedule($schedule_id,$approved_date,$approved_by,$approved_remarks)
{
		$approved_date1=$this->dateconvert($approved_date);
		
		$sq = "update schedule_master set status='Approved',approved_by='$approved_by',approved_date='$approved_date1',approved_remarks='$approved_remarks' where schedule_id='$schedule_id'";
		$res=$this->query($sq);
		if ($res)
			echo "Schedule Approved Successfully";
		mysql_close($this->db);
}

public function authorize_schedule($schedule_id,$authorized_date,$authorized_by,$authorized_remarks)
{
		$authorized_date1=$this->dateconvert($authorized_date);
		$sq = "update schedule_master set status='Authorized',authorized_by='$authorized_by',authorized_date='$authorized_date1',authorized_remarks='$authorized_remarks' where schedule_id='$schedule_id'";
		$res=$this->query($sq);
		if ($res)
			echo "Schedule Authorized Successfully";
		mysql_close($this->db);

}

public function reset_schedule($schedule_id)
{
		$sq = "update schedule_master set date_and_time_to_execute='0000-00-00',approved_by='',approved_date='0000-00-00',approved_remarks='',authorized_by='',authorized_date='0000-00-00',authorized_remarks='',flag='',status='Created' where schedule_id='$schedule_id'";
		$res=$this->query($sq);
		if ($res)
			echo "Schedule Reset Successfully";
		
}


////////////////////////////////////// Client Partners ///////////////////////////////////////////////

public function addpartners($partners,$client_id)
{

		$partnercount = sizeof($partners);
		for($i=0;$i<$partnercount;$i++)
		{
		        if($partners[$i] != '')
				{
				$sq = "insert into cust_partners values('$client_id','$partners[$i]')";
				}
				$res = $this->query($sq);
		}		
		echo "Partners Added successfully!!!";

}



public function updatepartners($partners, $client_id)
{

        $sq_delete = mysql_query("delete from cust_partners where client_id='$client_id'");
		$partnercount = sizeof($partners);
		for($i=0;$i<$partnercount;$i++)
		{
		         if($partners[$i] != '')
				 {
					$sq = mysql_query("insert into cust_partners values('$client_id','$partners[$i]')");
				 }  
				
		}	
		echo "Partners Updated successfully!!!";			
}

////////////////////////// End of client partners //////////////////////////////

//////////////////////////// Nature of work ///////////////////////////////////

public function add_sector($sector_no,$name_of_sector)
{
		$sq = "insert into sector values ('$sector_no','$name_of_sector')";
		$res=$this->query($sq);
		if ($res)
			echo "Sector Added Successfully";
		
}

public function update_sector($sector_no,$name_of_sector)
{
		$sq = "update sector set sector_name='$name_of_sector' where sector_id='$sector_no'";
		$res=$this->query($sq);
		if ($res)
			echo "Sector Updated Successfully";
		
}

public function add_sub_sector($sector_no,$sr_no,$sub_sector_name,$code)
{


		if($sector_no!='select') 
		{
			
			$count = sizeof($sr_no);
			for($i=0;$i<$count;$i++)
			{
				if($sub_sector_name[$i]=='' || $code[$i]=='')
				{
					echo "Required Field Can not be Left Blank";
					exit(0);
				}
				$sql2 = mysql_query("select * from sub_sector where sub_sector='$sub_sector_name[$i]' and sector_id='$sector_no'");
				$num_rows = mysql_num_rows($sql2);
				if($num_rows > 0)
				{
					echo "Same Sub Sector for selected Sector already exists";
					exit(0);
				}
			}
			
			for($s=0;$s<$count;$s++)
			{
				if($sub_sector_name[$s]!='' )
				{
						$sq = mysql_query("insert into sub_sector values('$sector_no','$sub_sector_name[$s]','$code[$s]')");
				}
			}
			if(!$sq)
			{
				$value = FALSE;
				echo "ERROR";
			}
			ELSE
			{	  
				echo "Sub Sectors added successfully!!!";	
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


public function update_sub_sector($sector_no,$sr_no,$sub_sector_name,$code)
{
		if($sector_no!='select') 
		{
			$count = sizeof($sr_no);
			for($i=0;$i<$count;$i++)
			{
				if($sub_sector_name[$i]=='' || $code[$i]=='')
				{
					echo "Required Field Can not be Left Blank";
					exit(0);
				}
				/*$sql2 = mysql_query("select * from sub_sector where sub_sector='$sub_sector_name[$i]' and sector_id='$sector_no'");
				$num_rows = mysql_num_rows($sql2);
				if($num_rows > 0)
				{
					echo "Same Sub Sector for selected Sector already exists";
					exit(0);
				}*/
			}
			$sq =mysql_query("delete from sub_sector where sector_id='$sector_no'");			
			for($s=0;$s<$count;$s++)
			{
				if($sub_sector_name[$s]!='' )
				{
						$sq = mysql_query("insert into sub_sector values('$sector_no','$sub_sector_name[$s]','$code[$s]')");
				}
			}
			if(!$sq)
			{
				$value = FALSE;
				echo "ERROR";
			}
			ELSE
			{	  
				echo "Sub Sectors Updated successfully!!!";	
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


public function add_nature_of_work($cust_code, $code)
		{
		//echo "in insert";
		$count = sizeof($code);
		
		if($cust_code!='')
		{
		
		for($i=0;$i<$count;$i++)
		{
			$sq = mysql_query("insert into cust_business_activities values('$cust_code', '$code[$i]')");
		}
		
		 if(!$sq)
		 {
				$value = FALSE;
				echo "ERROR";
		 }
		  ELSE
		  {	  
				echo "Customer Sectors added successfully!!!";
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
	
	
	
	public function update_nature_of_work($cust_code, $code)

		{
		//echo "in insert";
		$count = sizeof($code);
		
		if($cust_code!='')
		{
		
		$sq_del = mysql_query("delete from cust_business_activities where cust_code='$cust_code'");
		for($i=0;$i<$count;$i++)
		{
			$sq = mysql_query("insert into cust_business_activities values('$cust_code', '$code[$i]')");
		}
		
		 if(!$sq)
		 {
				$value = FALSE;
				echo "ERROR";
		 }
		  ELSE
		  {	  
				echo "Customer Sectors Updated successfully!!!";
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
////////////////////////////////// End of nature of work //////////////////////////////


/////////////////////////////////////functions of directory structure////////////////////////////////////
public function addcustomer_create_dir($cust_name)
{
		$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';

		if (chdir($base_path))
		{
			chdir('NOT IN ANY GROUP');
























			@mkdir($cust_name);
			chdir($cust_name);
			@mkdir('BASIC');
		}

}
public function updatecustomer_create_dir($cust_code,$cust_name)
{
		$old_dir_name = mysql_fetch_assoc(mysql_query("select cust_name,cust_group from customer_master where cust_code='$cust_code'"));
		$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';

		
		if (chdir($base_path))
		{
			echo $old_dir_name['cust_group'];
			if ($old_dir_name['cust_group']=='')
			{	$old_dir_name['cust_group']='NOT IN ANY GROUP';	}
			else
			{}
			chdir($old_dir_name['cust_group']);
			@rename($old_dir_name['cust_name'],$cust_name);
		}

}

public function addgroup_create_dir($group_name)
{
		$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';

		if (chdir($base_path))
		{	
			if(is_dir($group_name))
			{
				echo $group_name."Folder already exists please change group name";
				exit();
			}
			else
			{
				@mkdir($group_name);	
			}
		
		}
}

public function delete_old_create_new($cust,$group)
{
		$folder_customer_name = $cust;
		$folder_group_name = $group;
		
				$base_path = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';

				if (chdir($base_path))
				{
					//@mkdir($folder_group_name);
					if(is_dir($folder_group_name))				
						chdir($folder_group_name);
					@mkdir($folder_customer_name);
					chdir($folder_customer_name);
					$path =getcwd();//."\\";
		
				}
				else
				{ 	}
				
		$dest = $path;
		$source = 'D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\NOT IN ANY GROUP\\'.$folder_customer_name;

		chdir('D:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\NOT IN ANY GROUP\\');

		$cmd= 'xcopy "'.$source.'" "'.$dest.'" /e/i/Q';
		if(@system($cmd))
		{
//			$this->rmdir_recursive($source);
			$cmd= 'rmdir "'.$source.'" /S/Q';
			@system($cmd);
		}
		return(0);
}

public function dir_is_empty($dir)
{
  if (!is_readable($dir)) return NULL;
  return (count(scandir($dir)) == 2);
}
/////////////////////////////////end of functions of directory structure////////////////////////////////////
	


//////////////////////////////////////reassign task from dashboard function////////////////////////////////
public function reassign_task_to($reassigned_to,$task_id)
{
		$intime = time();
		$sq = "update task_master set assigned_to='$reassigned_to',intime='$intime',tempcount='0' where task_id='$task_id'";
		$res=$this->query($sq);
		if ($res)
			echo "Task Reassigned Successfully";
}

//////////////////////////////////////end reassign task from dashboard function////////////////////////////////

////////////////////////////////////////////notice board/////////////////////////////////////////////

public function add_notice($notice_id,$department_id,$subject,$contents,$start_date,$end_date,$status,$created_by,$created_date,$created_remarks)
{
	$start_date1=$this->dateconvert($start_date);
	$end_date1=$this->dateconvert($end_date);
	$created_date1=$this->dateconvert($created_date);
	
	if($notice_id!='' && $department_id!='Select' && $subject!='' && $start_date!='' && $end_date!='') 
	{
	$intime = time();

	
	
	$count = 0;
$sql1=mysql_query("select count(*) from notice_master");
$row1 = mysql_fetch_assoc($sql1);
$var = $row1['count(*)'] + 1;
$notice_id = 'NOTICE-'.$var;

	 $sq = "insert into notice_master values ('$notice_id','$department_id','$subject','$contents','$start_date1','$end_date1','$status','$created_by','$created_date1','$created_remarks','','','','','','','','$intime','0')";

	  $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	echo "ERROR";
	}
      ELSE
	  {	 
	  echo $notice_id." Notice Added successfully!!!";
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


public function update_notice($notice_id,$department_id,$subject,$contents,$start_date,$end_date,$status,$created_by,$created_date,$created_remarks)
{
	$start_date1=$this->dateconvert($start_date);
	$end_date1=$this->dateconvert($end_date);
	$created_date1=$this->dateconvert($created_date);
	
	if($notice_id!='' && $department_id!='Select' && $subject!='' && $start_date!='' && $end_date!='') 
	{	
	 $sq = "update notice_master set department_id='$department_id',subject='$subject',contents='$contents',start_date='$start_date1',end_date='$end_date1',created_by='$created_by',created_date='$created_date1',created_remarks='$created_remarks' where notice_id='$notice_id'";

	  $res = $this->query($sq);
	
	 if(!$res)
	 {
	 $value = FALSE;
	 echo "ERROR";
	 }
      ELSE
	  {	 
	   echo "Notice Updated successfully!!!";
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

public function approve_notice($notice_id,$approved_date,$approved_by,$approved_remarks)
{
	$approved_date1=$this->dateconvert($approved_date);
	$sq = "update notice_master set status='Approved',approved_by='$approved_by',approved_date='$approved_date1',approved_remarks='$approved_remarks' where notice_id='$notice_id'";
	
	$res=$this->query($sq);
	if ($res)
		echo "Notice Approved Successfully";
		mysql_close($this->db);
}

public function authorize_notice($notice_id,$authorized_date,$authorized_by,$authorized_remarks)
{
	$authorized_date1=$this->dateconvert($authorized_date);
	$sq = "update notice_master set status='Authorized',authorized_by='$authorized_by',authorized_date='$authorized_date1',authorized_remarks='$authorized_remarks'  where notice_id='$notice_id'";
	$res=$this->query($sq);
	if ($res)
		echo "Notice Authorized Successfully";
		mysql_close($this->db);
}

public function display_notice($notice_id)
{
	$sq = "update notice_master set view_status='Enabled' where notice_id='$notice_id'";
	$res=$this->query($sq);
	if ($res)
		echo "Notice Put Up Successfully";
		mysql_close($this->db);
}

public function seen_notice($notice_id,$emp_no)
{
	$seen_date=date('Y-m-d');
	$sq = "insert into seen_notice values('$notice_id','$emp_no','$seen_date')";
	$res=$this->query($sq);
	if ($res)
		echo "Notice Acknowledge Successfully";
		mysql_close($this->db);
}


//////////////////////////////////////end of notice board////////////////////////////////////////////////


////////////////////////////////////Code For Add Daily Recovery Register///////////////////////////////////////////////////////////////////////////////
public function add_daily_recovery_register($drr_no,$date,$assigned_to,$sir_no_drr,$client_supplier_vendor_code,$purpose,$amount_outstanding,$amount_recovered,$commetment_date, $remark,$kms_working,$kms,$incentative_percent,$incentative)
{

$net_amount = $amount_outstanding;
$date1=$this->dateconvert($date);
//to search latest code of form avoid duplicate primary key error
$sql=mysql_query("SELECT drr_no from daily_recovery_register order by drr_no");
$count = 0 ;
while($row = mysql_fetch_assoc($sql))
   {
   $count = $count + 1;
   }
    $var = $count + 1;
    $code = 'DRR'.$var;
	
//end of to search latest code of form avoid duplicate primary key error
if ($code!='' && $date!='')
{ 

       //$date1=$this->dateconvert($date);
  	  
        $sq = "insert into daily_recovery_register values('$code', '$date1', '$assigned_to','$_SESSION[emp_number]','','Created','')";

	    $count = sizeof($sir_no_drr);
		for($s=0;$s<$count;$s++)
		{
			if($sir_no_drr[$s]=='' || $client_supplier_vendor_code[$s]=='' || $purpose[$s]=='' || $amount_outstanding[$s]=='')
			{
				 echo "Required fields can not be left blank *";
				 exit(0); 
			}
		}
		$count = sizeof($sir_no_drr);

		for($s=0;$s<$count;$s++)
		{
            
			if($sir_no_drr[$s]!='')
			{
		   //$date = new DateTime($commetment_date[$s]);
           //$date->format('Y-m-d H:i:s');
		   
		   $commetment_date1[$s]=$this->dateconvert($commetment_date[$s]);
	       
		$sq1 = mysql_query("insert into commitment_of_daily_recovery_register_details values('$code','$sir_no_drr[$s]','$client_supplier_vendor_code[$s]','$purpose[$s]','$amount_outstanding[$s]','$net_amount[$s]','$amount_recovered[$s]','$commetment_date1[$s]','$remark[$s]','$kms_working[$s]','$kms[$s]','$incentative_percent[$s]','$incentative[$s]','')"); 		
			

			}
		}

	$res = $this->query($sq);
	  //$res1 = $this->query($sq1);
	 if($res)
	 {
	   echo "Record of Daily Working Register Added Successfully";
	   mysql_close($this->db);
	   
	   //$this->forms_token('vat_cst_registration','vct_no',$vct_no,$token_no);

	 }
}
else
	
	echo "Required Fields Can't Be Left Blank";

}

///////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////Code For update Daily Recovery Register///////////////////////////////////////////////////////////////////////////////
public function update_daily_recovery_register($drr_no,$date,$sir_no_drr,$purpose,$net_amount,$amount_recovered,$commetment_date, $remark,$kms_working,$kms,$incentative_percent,$incentative)
{

if ($drr_no!='' && $date!='' && $amount_recovered!='' && $commetment_date!='' && $remark!='' && $incentative_percent!='')
{ 

       //$date1=$this->dateconvert($date);
	  // $commetment_date1[$s] = $this->dateconvert($commetment_date);
      $intime = time();
      $sq = "update daily_recovery_register set intime='$intime',status='Updated' where drr_no='$drr_no'";

		$count = sizeof($sir_no_drr);
		for($s=0;$s<$count;$s++)
		{$intime = time();
		    if($net_amount[$s] == 0) // not complsory to select commitment date
			{
				if($net_amount[$s]>=0 && $sir_no_drr[$s]!='' && $amount_recovered[$s]!='' && $remark[$s]!='' && $incentative_percent[$s]!='')
				{
				$commetment_date1[$s]=$this->dateconvert($commetment_date[$s]);
			$sq1 = mysql_query("update commitment_of_daily_recovery_register_details set net_amount='$net_amount[$s]',amount_recovered='$amount_recovered[$s]',commetment_date='$commetment_date1[$s]',remark='$remark[$s]',kms_working='$kms_working[$s]',kms='$kms[$s]',incentative_percent='$incentative_percent[$s]',incentative='$incentative[$s]',intime='$intime' where drr_no='$drr_no' and sir_no_drr='$sir_no_drr[$s]'");   	
					
				}
				else
				{
					echo "Required fields can not be left blank *";
					exit(0); 
					
				}
			}
			else //complsory to select commitment date
			{
			
			if($net_amount[$s]>=0 && $sir_no_drr[$s]!='' && $amount_recovered[$s]!='' && $commetment_date[$s]!='' && $remark[$s]!='' && $incentative_percent[$s]!='')
				{
				$commetment_date1[$s]=$this->dateconvert($commetment_date[$s]);
			$sq1 = mysql_query("update commitment_of_daily_recovery_register_details set net_amount='$net_amount[$s]',amount_recovered='$amount_recovered[$s]',commetment_date='$commetment_date1[$s]',remark='$remark[$s]',kms_working='$kms_working[$s]',kms='$kms[$s]',incentative_percent='$incentative_percent[$s]',incentative='$incentative[$s]',intime='$intime' where drr_no='$drr_no' and sir_no_drr='$sir_no_drr[$s]'");   	
					
				}
				else
				{
					echo "Required fields can not be left blank *";
					exit(0); 
					
				}
			
			}
		}

	$res = $this->query($sq);
	  //$res1 = $this->query($sq1);
	 if($res)
	 {
	   echo "Daily Working Register Updated Successfully";
	   
	   mysql_close($this->db);
	   //$this->forms_token('vat_cst_registration','vct_no',$vct_no,$token_no);

	 }
}
else
	
	echo "Required Fields Can't Be Left Blank";

}


public function update_daily_recovery_register_status($drr_no)
{
	$status = "Complete";
	$sq = "update daily_recovery_register set status='$status' where drr_no='$drr_no'";
	
	$res = $this->query($sq);
	if ($res)
	{
		echo "Record of Daily Working Register Completed Successfully";
		mysql_close($this->db);
	}
		
}

//////////////////////////////////////////////////////////////////end of daily recovery/////////////////////////////////////////

public function checked_courier($courier_code,$checked_date,$checked_by,$checked_remarks)
{

$sq = "update courier_details set status='Checked',courier_code='$courier_code',checked_on='$checked_date',checked_by='$checked_by',checked_remarks='$checked_remarks' where courier_code='$courier_code'";
 $res=$this->query($sq);
 if ($res)
 echo "Courier Checked Successfully";
 mysql_close($this->db);
}




/////////////////////////////PETTY CASH CUM DAILY RECOVERY REGISTER///////////////////////////////////////////////////////////////////////////////
public function add_petty_cash_cum_daily_recovery_register($pccdrr_no,$date,$created_by,$kms_reading_at_begin,$ksm_reading_at_end_day,$difference_in_kms,$rate_applicable,$total_travelling_amount,$date_of_event,$bike_name,$bike_category,$total,$total_petty_cash_expenses,$disallowance_in_travellomg_amount,$disallowance_in_food_allowance,$disallowance_in_general_expenses,$total_disallowance,$total_sanctioned,$reason_for_disallowances,$total_other_receipts,$total_balance_available,$closing_balance,$link_from,$total_food_allownace,$opening_balance,$sir_no1,$client_supplier_vendor_name1,$contact_number1,$purpose1,$time1,$area1,$remark1,$kms_working1,$sir_no2,$client_supplier_vendor_name2,$contact_number2,$purpose2,$time2,$area2,$remark2,$kms_working2,$link_form2,
$sir_no_direct,$client_name_petty_cash_direct,$contact_no_petty_cash_direct,$purpose_direct,$time_direct,$area_direct,$remark_direct,$kms_working_direct,

$sir_no_other_expenses,$other_expenses,$other_expenses_amount,$remark_expenses_amount,$sir_no_other_receipts,$receipts,$amount,$sir_no_food_allowance,$particulares,$food_allowance_amount,$remark_food_allowance)
{
   $date1=$this->dateconvert($date);
   $date_of_event1=$this->dateconvert($date_of_event);
   
$sql=mysql_query("SELECT pccdrr_no from petty_cash_cum_daily_recovery_register order by pccdrr_no");
$count = 0 ;
while($row = mysql_fetch_assoc($sql))
   {
   $count = $count + 1;
   }
    $var = $count + 1;
    $code = 'PCC'.$var;
	
       if ($code!='' && $created_by!='' && $date_of_event1!='' )
       {    	   
        $sq = "insert into petty_cash_cum_daily_recovery_register values('$code', '$date1', '$created_by','$kms_reading_at_begin','$ksm_reading_at_end_day','$difference_in_kms','$rate_applicable','$total_travelling_amount','$date_of_event1','$bike_name','$bike_category','$total','$total_petty_cash_expenses','$disallowance_in_travellomg_amount','$disallowance_in_food_allowance','$disallowance_in_general_expenses','$total_disallowance','$total_sanctioned','$reason_for_disallowances','$total_other_receipts','$total_balance_available','$closing_balance','$link_from','$total_food_allownace','$opening_balance','Created')";

		$count1 = sizeof($sir_no1);
		for($s=0;$s<$count1;$s++)
		{            
		  if($sir_no1[$s]!='' && $client_supplier_vendor_name1[$s]!='')
			{
			
		$sq1 = mysql_query("insert into petty_cash_daily_recovery_register_client_name values('$code','$sir_no1[$s]','$client_supplier_vendor_name1[$s]','$contact_number1[$s]','$purpose1[$s]','$time1[$s]','$area1[$s]','$remark1[$s]','$kms_working1[$s]','$link_from')"); 			
			}
		}
      //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	  
		
		$count2 = sizeof($sir_no2);
		for($i=0;$i<$count2;$i++)
		{
			if($sir_no2[$i]!='' && $client_supplier_vendor_name2[$i]!='')
			{
		$sq2 = mysql_query("insert into petty_cash_daily_recovery_register_client_name values('$code','$sir_no2[$i]','$client_supplier_vendor_name2[$i]','$contact_number2[$i]','$purpose2[$i]','$time2[$i]','$area2[$i]','$remark2[$i]','$kms_working2[$i]','$link_form2')"); 
			}
		}
		//////////////////////////////////////////////////////direct petty cash//////////////////////////////////////////////////////////////////////////////
		
			
		$count_direct_petty = sizeof($sir_no_direct);
		for($i=0;$i<$count_direct_petty;$i++)
		{         
			if($sir_no_direct[$i]!='' && $client_name_petty_cash_direct[$i]!='')
			{		
			   	   
		$sq2 = mysql_query("insert into petty_cash_daily_recovery_register_client_name values('$code','$sir_no_direct[$i]','$client_name_petty_cash_direct[$i]','$contact_no_petty_cash_direct[$i]','$purpose_direct[$i]','$time_direct[$i]','$area_direct[$i]','$remark_direct[$i]','$kms_working_direct[$i]','$link_from')"); 	
		    }
		}
			
		
		////////////////////////////////////////////////////////end direct petty cash///////////////////////////////////////////////////
		
	 
		$count3 = sizeof($sir_no_other_expenses);
		for($p=0;$p<$count3;$p++)
		{
            
			if($sir_no_other_expenses[$p]!='')
			{
		$sq3 = mysql_query("insert into petty_cash_other_expenses values('$code','$sir_no_other_expenses[$p]','$other_expenses[$p]','$other_expenses_amount[$p]','$remark_expenses_amount[$p]','$link_from')"); 		
			}
		}
	
		////////////////////////////////////////////////////////////////////////////
	   
		
		$count4 = sizeof($sir_no_other_receipts);
		for($m=0;$m<$count4;$m++)
		{
            
			if($sir_no_other_receipts[$m]!='')
			{
		$sq4 = mysql_query("insert into petty_cash_other_receipts values('$code','$sir_no_other_receipts[$m]','$receipts[$m]','$amount[$m]','$link_from')");		
			
			}
		}
		//////////////////////////////////////////////////////////////////////////////////////////////////////////
		
		//,$sir_no_food_allowance,$particulares,$food_allowance_amount,$remark_food_allowance
		$count_food_allowance = sizeof($sir_no_food_allowance);

		for($p=0;$p<$count_food_allowance;$p++)
		{
            
			if($sir_no_food_allowance[$p]!='')
			{
		$sq4 = mysql_query("insert into petty_cash_food_allowance values('$code','$sir_no_food_allowance[$p]','$particulares[$p]','$food_allowance_amount[$p]','$remark_food_allowance[$p]','$link_from')");		
			
			}
		}
	  
	$res = $this->query($sq);
	  //$res1 = $this->query($sq1);
	 if($res)
	 {
	   echo "Petty cash cum daily recovery register saved Successfully";
	   mysql_close($this->db);  
	

	 }
}
else
{	
	echo "Required Fields Can't Be Left Blank";
}

}

////////////////////////////////////PETTY CASH CUM DAILY RECOVERY REGISTER///////////////////////////////////////////////////////////////////////////////
public function update_petty_cash_cum_daily_recovery_register(
$pccdrr_no,$date,$created_by,$kms_reading_at_begin,$ksm_reading_at_end_day,$difference_in_kms,$rate_applicable,$total_travelling_amount,$date_of_event,$bike_name,$bike_category,$total,$total_petty_cash_expenses,$disallowance_in_travellomg_amount,$disallowance_in_food_allowance,$disallowance_in_general_expenses,$total_disallowance,$total_sanctioned,$reason_for_disallowances,$total_other_receipts,$total_balance_available,$closing_balance,$link_from,$total_food_allownace,$opening_balance,$sir_no1,$client_supplier_vendor_name1,$contact_number1,$purpose1,$time1,$area1,$remark1,$kms_working1,$sir_no2,$client_supplier_vendor_name2,$contact_number2,$purpose2,$time2,$area2,$remark2,$kms_working2,
$sir_no_other_expenses,$other_expenses,$other_expenses_amount,$remark_expenses_amount,$sir_no_other_receipts,$receipts,$amount,$sir_no_food_allowance,$particulares,$food_allowance_amount,$remark_food_allowance
)
{

       //$form_status = "Updated" ; 
       if ($pccdrr_no!='' && $date!='')
       { 

      // $date1=$this->dateconvert($date);
	   $date_of_event1=$this->dateconvert($date_of_event);
	   
        $sq = "update petty_cash_cum_daily_recovery_register set kms_reading_at_begin='$kms_reading_at_begin',ksm_reading_at_end_day='$ksm_reading_at_end_day',difference_in_kms='$difference_in_kms',rate_applicable='$rate_applicable',total_travelling_amount='$total_travelling_amount',date_of_event='$date_of_event1',bike_name='$bike_name',bike_category='$bike_category',total='$total',total_petty_cash_expenses='$total_petty_cash_expenses',disallowance_in_travellomg_amount='$disallowance_in_travellomg_amount',disallowance_in_food_allowance='$disallowance_in_food_allowance',disallowance_in_general_expenses='$disallowance_in_general_expenses',total_disallowance='$total_disallowance',total_sanctioned='$total_sanctioned',reason_for_disallowances='$reason_for_disallowances',total_other_receipts='$total_other_receipts',total_balance_available='$total_balance_available',closing_balance='$closing_balance',total_food_allownace='$total_food_allownace',opening_balance='$opening_balance',status='Updated'  where pccdrr_no='$pccdrr_no'";

		
		////////////////////////////////////////////////daily recovery record update///////////////////////////////
		if($link_from == 'from_daily_recovery')
		{
		$count_daily = sizeof($sir_no1);
			for($a=0;$a<$count_daily;$a++)
			{            
			  if($sir_no1[$a]!='' && $client_supplier_vendor_name1[$a]!='')
				{				
			       
			$sq1 = mysql_query("update petty_cash_daily_recovery_register_client_name set purpose='$purpose1[$a]',time='$time1[$a]',area='$area1[$a]',remark='$remark1[$a]',kms_working='$kms_working1[$a]' where pccdrr_no='$pccdrr_no' and sir_no='$sir_no1[$a]' and link_from='from_daily_recovery'");
					

					
				}
			}
		}
		
		
		///////////////////////////petty cash record update///////////////////////////////////////////////
		//if()
		//{
		$count_petty = sizeof($sir_no2);
			for($a=0;$a<$count_petty;$a++)
			{            
			  if($sir_no2[$a]!='' && $client_supplier_vendor_name2[$a]!='')
				{				
				
			$sq1 = mysql_query("update petty_cash_daily_recovery_register_client_name set purpose='$purpose2[$a]',time='$time2[$a]',area='$area2[$a]',remark='$remark2[$a]',kms_working='$kms_working2[$a]' where pccdrr_no='$pccdrr_no' and sir_no='$sir_no2[$a]' and link_from='direct_petty_cash'"); 		
                 }					
			}
         //}
		
		
		///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		$count3 = sizeof($sir_no_other_expenses);
		for($p=0;$p<$count3;$p++)
		{
            
			if($sir_no_other_expenses[$p]!='')
			{
		 
	   
		$sq3 = mysql_query("update petty_cash_other_expenses set other_expenses='$other_expenses[$p]',other_expenses_amount='$other_expenses_amount[$p]',remark_expenses_amount='$remark_expenses_amount[$p]' where pccdrr_no='$pccdrr_no' and sir_no_other_expenses='$sir_no_other_expenses[$p]'"); 		
			
		}
		}
	
		////////////////////////////////////////////////////////////////////////////
	    		
		$count4 = sizeof($sir_no_other_receipts);
		for($m=0;$m<$count4;$m++)
		{
            
			if($sir_no_other_receipts[$m]!='')
			{
		$sq4 = mysql_query("update petty_cash_other_receipts set receipts='$receipts[$m]',amount='$amount[$m]' where pccdrr_no='$pccdrr_no' and sir_no_other_receipts='$sir_no_other_receipts[$m]'"); 		
			
			}
		}
		//////////////////////////////////////////////////////////////////////////////////////////////////////////
		
		
		$count_food_allowance = sizeof($sir_no_food_allowance);
		for($p=0;$p<$count_food_allowance;$p++)
		{            
			if($sir_no_food_allowance[$p]!='')
			{
		$sq4 = mysql_query("update petty_cash_food_allowance set particulares='$particulares[$p]',food_allowance_amount='$food_allowance_amount[$p]',remark_food_allowance='$remark_food_allowance[$p]' where pccdrr_no='$pccdrr_no' and sir_no_food_allowance='$sir_no_food_allowance[$p]'");		
			
			}
		}
		
		/////////////////////////////////////////////////////////////////////////////////////////////////////////
	  
	$res = $this->query($sq);
	  //$res1 = $this->query($sq1);
	 if($res)
	 {
	   echo "Petty cash cum daily recovery register updated successfully";
	   mysql_close($this->db);
	   
	

	 }
}
else
	
	echo "Required Fields Can't Be Left Blank**";

}



////////////////////////////////////////function for complete status/////////////////////////////////



public function complete_petty_cash_form($pccdrr_no)
{
	$status = "Completed";
	$sq = "update petty_cash_cum_daily_recovery_register set status='$status' where pccdrr_no='$pccdrr_no'";
	
	$res = $this->query($sq);
	if ($res)
	{
		echo "Petty cash cum daily recovery register completed successfully";
		mysql_close($this->db);
	}
		
}



/////////////////////////////////////////////checked by cashier////////////////////////////////////


public function checked_petty_cash($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key)
{
	$sq = "update $tablename set status='Checked By Cashier' where $primary_field='$primary_key'";
	$res=$this->query($sq);
	$intime = time();	
	$date1 = $this->dateconvert($date);
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Accepted','')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Checked By Cashier Successfully";
}




public function petty_cash_approve_by_manager($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key)
{
	$sq = "update $tablename set status='Approved By Manager' where $primary_field='$primary_key'";
	$res=$this->query($sq);
	$intime = time();	
	$date1=$this->dateconvert($date);
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Accepted','')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Approved By Manager Successfully";
}



public function petty_cash_authorized_by_admin($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key)
{
	$sq = "update $tablename set status='Authorized By Admin' where $primary_field='$primary_key'";
	$res=$this->query($sq);
	$intime = time();	
	$date1=$this->dateconvert($date);
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Accepted','')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Authorized By Admin Successfully";		
		
}
////////////////////////////////////////////end checked by cashier//////////////////////////////////

public function petty_cash_rejection($emp_no,$date,$remarks,$tablename,$primary_field,$primary_key)
{    
    $date1=$this->dateconvert($date);
	$chk_status = mysql_fetch_assoc(mysql_query("select status from $tablename where $primary_field='$primary_key'"));
	if ($chk_status['status']=='Approved By Manager')
	{	$sq = "update $tablename set status='Checked By Cashier' where $primary_field='$primary_key'";	}
	else if ($chk_status['status']=='Checked By Cashier')
	{	$sq = "update $tablename set status='Completed' where $primary_field='$primary_key'";	}	
	else if ($chk_status['status']=='Completed')
	{	$sq = "update $tablename set status='Created' where $primary_field='$primary_key'";	}	
	 	
	$res=$this->query($sq);
    
	$intime = time();
	$sq1 = "insert into generic_approvals values ('$tablename','$primary_key','$emp_no','$date1','$remarks','$intime','$_SESSION[user_role]','Rejected','')";
	$res1=$this->query($sq1);
	if ($res && $res1)
		echo "Rejected Successfully";
	mysql_close($this->db);		
}
//////////////////////////////////////end of petty cash//////////////////////////////////////////////////////////////////////////////


/////update task///////////////////////////////////////

public function update_task($task_id, $commitment_date, $remark)
{    
	 if($commitment_date!='' && $remark!='')
	 {
	    $commitment_date = date('Y-m-d', strtotime($commitment_date));
		$var = 0;
		
		$sq_update = mysql_query("update task_master set actual_end_date='$commitment_date', assigned_remark='$remark' where task_id='$task_id'");
		
	//Insert entry to timesheet
	$task_master_data = mysql_fetch_assoc(mysql_query("select * from task_master where task_id='$task_id'"));
	$emp_no = $task_master_data['assigned_to'];
	
	$sql_qry = mysql_query("select * from daily_timesheet_entry where emp_id='$emp_no' and date='$commitment_date'");
	if ((mysql_num_rows($sql_qry))==0)
	{
		$s = mysql_query("select * from daily_timesheet_entry");
	 	while($m = mysql_fetch_assoc($s))
	 	{
	    		$var = $var + 1;
		}
	 	$var = $var + 1;
		$code = 'T'.$var;
		$res_dept_emp = mysql_fetch_assoc(mysql_query("select dept_no from emp where emp_no='$emp_no'"));
		$dept=$res_dept_emp['dept_no'];
		mysql_query("insert into daily_timesheet_entry values('$code', '$emp_no', '$commitment_date', '$dept', '', '', '', '', '', '', 'Created','','','')");
		$timesheet_master_id=$code;
	}
	else
	{
		$res_sql_qry = mysql_fetch_assoc($sql_qry);
		$timesheet_master_id=$res_sql_qry['timesheet_id'];
	}
	
	
	
	$tasks_data = mysql_fetch_assoc(mysql_query("select dept_no from tasks where task_id='$task_master_data[task_id_from_tasks]'"));
	$client_id = $task_master_data['cust_code'];
	$dept_id = $tasks_data['dept_no'];
	$task_id_from_tasks = $task_master_data['task_id_from_tasks'];
	$st_time = time();
	$end_time = time();
	$elapsed_time = $end_time-$st_time;
	$year = $task_master_data['year'];
	$sq_lines = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$timesheet_master_id'");
	$r_lines = mysql_num_rows($sq_lines);
	$r_lines = $r_lines + 1;
    $sq3 = mysql_query("insert into daily_timesheet_entry_lines values('$timesheet_master_id', '$r_lines', '$client_id', '$dept_id', '$task_id_from_tasks','', '$st_time', '$end_time', '$elapsed_time', '', '', '','','$remark','','','$year','','','Created','')");
		
		
		echo "Task Updated Successfully";
		
		
	}
	else
	{
		echo "Please Enter Commitment Date and Remarks";
	}
	mysql_close($this->db);	
}


//////////////////////////////////////////////////





}
?>
