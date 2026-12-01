<?php
$todays_date = date('dMY');
//$log_file_for_error = 'E:\wamp\www\latest copy\log\error_log_file_'.$todays_date.'.log';
//$log_file_for_split = 'E:\wamp\www\latest copy\log\split_log_file_'.$todays_date.'.log';


//////////////////backup of original db////////////////////////////////////////
       // $mysql_data_source = "E:\wamp\bin\mysql\mysql5.1.36\data";
		//$mysql_data_dest = "E:\AadiSoftFileStore\DB_Backup_MySQL_Data\\".$todays_date;
        $mysql_data_source = "D:\\xampp\\mysql\\data";
		$mysql_data_dest = "D:\AadiSoftFileStore\DB_Backup_MySQL_Data\\".$todays_date;
		
		if(mkdir($mysql_data_dest))
			{			
				//$mysql_data_dest = $mysql_data_dest."\\".$todays_date;
				$mysql_data_cmd= 'xcopy "'.$mysql_data_source.'" "'.$mysql_data_dest.'" /e/y';////for copy source to dest
				echo $mysql_data_cmd;
				//die;
				if(@system($mysql_data_cmd))//// to execute system command
				{
					echo "copied from".$mysql_data_source." to ".$mysql_data_dest."<br>";					
				}
				else
				{		
					echo "Error to Mysql data folder copy";
					exit();
				}
			}
			else
			{
				echo "folder created error".$mysql_data_dest."\\".$todays_date."<br>";
				exit();
			}
		
//exit();		
//////////////////backup of original db////////////////////////////////////////
mysql_connect("localhost", "root", "");

echo "Date: ".$todays_date."<br>";
//file_put_contents($log_file_for_split, "Date: ".$todays_date."\r\n", FILE_APPEND | LOCK_EX);

//////////////////////// Add database name to XML ////////////////////////////////////////////
//$xml = simplexml_load_file("databases.xml"); //This line will load the XML file.

//$sxe = new SimpleXMLElement($xml->asXML()); //In this line it create a SimpleXMLElement object with the source of the XML file.
//The following lines will add a new child and others child inside the previous child created.
if(!isset($_SESSION))
 session_start();
 
 if(isset($_POST))
	$dbname = $_POST['cmb_database_to_split'];
	if($dbname == 'select')
	{
		echo "Please select database<br>";
		exit();
	}
	else
	{
		echo "Databse selected to split: ".$dbname."<br>";
		//file_put_contents($log_file_for_split, "Databse selected to split: ".$dbname."\r\n", FILE_APPEND | LOCK_EX);
	}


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
  //file_put_contents($log_file_for_error, "Failed to open XML \r\n", FILE_APPEND | LOCK_EX);
  exit(0);
}

$array = array();
foreach($xml->children() as $child)
{   
   foreach($child->children() as $child1)
   {   
      if($child->getName() == $_POST['cmb_database_to_split'])
	  {	   
		array_push($array, $child1);
	  }
   }
}*/

$xml = new DOMDocument('1.0', 'utf-8');
$xml->formatOutput = true;
$xml->preserveWhiteSpace = false;
//$xml->load("E:/wamp/www/Token_system/model/databases.xml");
$xml->load("D:/xampp/htdocs/Token_system/model/databases.xml");

$element = $xml->getElementsByTagName($dbname)->item(0);

$database = $element->getElementsByTagName('database_name')->item(0);

$attachment_folder = $element->getElementsByTagName('attachment_folder_new_name')->item(0);

$database1 =  $database->nodeValue;
$database->nodeValue = $database1.'to'.date('dM_Y');
$element->replaceChild($database, $database);//////////////////for update db value


$attachment_folder1 =  $attachment_folder->nodeValue;

//////////////////////////////////////////////code for rename folder name//////////////////////////

	$s = "D:\AadiSoftFileStore\\".$attachment_folder1;
	$d = "D:\AadiSoftFileStore\\".$attachment_folder1.'to'.date('dMY');

	if(is_dir($s))
	{
		if(rename($s,$d))
		{
			echo "Rename main folder $s to $d";
			$folder_old_name = $rename_main_folder;			
		}
		else
		{
			echo "Rename main folder error";
			exit();
		}
	}
	else
	{
		echo "Error to rename main old folder name";
		exit();
	}

//////////////////////////////////////////////end code for rename folder name//////////////////////////

$attachment_folder->nodeValue = $attachment_folder1.'to'.date('dMY');
$element->replaceChild($attachment_folder, $attachment_folder);//////////////////for update folder name
//$xml->save("E:/wamp/www/Token_system/model/databases.xml");
$xml->save("D:/xampp/htdocs/Token_system/model/databases.xml");

$attachment_folder_name = $attachment_folder->nodeValue;

$_SESSION['split_folder_name'] = $attachment_folder_name;

echo "Attachment folder: ".$_SESSION['split_folder_name']."<br>";
//file_put_contents($log_file_for_split, "Attachment folder: ".$_SESSION['split_folder_name']."\r\n", FILE_APPEND | LOCK_EX);

/****************************////////////////////////////*************************************//////////////////////////////
$from_db = $dbname;
$to_db = "appdb_".$todays_date;
$intermidiate_from_db = "intermidiate".$todays_date;
$rename_from_db = $dbname."to".date('dM_Y');
$attachment_folder_old = $_SESSION['split_folder_name'];
$attachment_folder_new = 'Attachments_'.$todays_date;

////////////////to move all documents in new folder for split/*************************///////////////////////////**************************************/////////////////////////////
echo "New database name ".$to_db."<br>";
//file_put_contents($log_file_for_split, "New database name ".$to_db."\r\n", FILE_APPEND | LOCK_EX);
echo "Intermidiate Database: ".$intermidiate_from_db."<br>";
//file_put_contents($log_file_for_split, "Intermidiate Database: ".$intermidiate_from_db."\r\n", FILE_APPEND | LOCK_EX);

/////////////////////////////////////database and client document name store in session varibale///////////////////////
$_SESSION['original_db'] = $dbname;
$_SESSION['to_database'] = $to_db;
$_SESSION['from_database'] = $intermidiate_from_db;

//$_SESSION['attachment_folder_old'] = $rename_folder_name;
$_SESSION['attachment_folder_old'] = $attachment_folder_old;
$_SESSION['attachment_folder_new'] = $attachment_folder_new;


/////////////////////////////////////end database and client document name store in session varibale///////////////////////

//exit();

/*$db = $sxe->addChild($to_db);
$db->addChild("database_name", $to_db);
////////////////end write old folder name in xml////////////////////////////

////////////////write new folder name in xml////////////////////////////
$db->addChild("attachment_folder_new_name", $attachment_folder_new);
//This next line will overwrite the original XML file with new data added
$sxe->asXML("databases.xml"); */
//$xml_1 = simplexml_load_file("E:/wamp/www/Token_system/model/databases.xml");
$xml_1 = simplexml_load_file("D:/xampp/htdocs/Token_system/model/databases.xml");
$db = $xml_1->addChild($to_db);
$db->addChild("database_name", $to_db);
$db->addChild("attachment_folder_new_name", $attachment_folder_new);
//$xml_1->asXML("E:/wamp/www/Token_system/model/databases.xml");
$xml_1->asXML("D:/xampp/htdocs/Token_system/model/databases.xml");
////////////////end write new folder name in xml////////////////////////////


//////////////////////to rename db create  db/////////////////////////////////////////////////////////
if(mysql_query("CREATE DATABASE $rename_from_db"))
{
	echo "From Database created successfully: ".$rename_from_db."<br>";
	//file_put_contents($log_file_for_split, "From Database created successfully: ".$intermidiate_from_db."\r\n", FILE_APPEND | LOCK_EX);
}
else
{
	echo "From database creation error: ".$rename_from_db."<br>";
	//file_put_contents($log_file_for_error, "From database creation error: ".$intermidiate_from_db."\r\n", FILE_APPEND | LOCK_EX);	
	exit();
}
//////////////////////end to rename db create  db/////////////////////////////////////////////////////////

if(mysql_query("CREATE DATABASE $to_db"))
{
	echo "To Database created successfully: ".$to_db."<br>";
	//file_put_contents($log_file_for_split, "To Database created successfully: ".$to_db."\r\n", FILE_APPEND | LOCK_EX);
}
else
{
	echo "To database creation error: ".$to_db."<br>";
	//file_put_contents($log_file_for_error, "To database creation error: ".$to_db."\r\n", FILE_APPEND | LOCK_EX);	
	exit();
	
}

if(mysql_query("CREATE DATABASE $intermidiate_from_db"))
{
	echo "From Database created successfully: ".$intermidiate_from_db."<br>";
	//file_put_contents($log_file_for_split, "From Database created successfully: ".$intermidiate_from_db."\r\n", FILE_APPEND | LOCK_EX);
}
else
{
	echo "From database creation error: ".$intermidiate_from_db."<br>";
	//file_put_contents($log_file_for_error, "From database creation error: ".$intermidiate_from_db."\r\n", FILE_APPEND | LOCK_EX);	
	exit();
}

////////////////////////////to check file exists /////////////////////////////////////////////
if(!file_exists("../view/split_database_new.php"))
{
	echo "File not exists: view/split_database_new.php <br>";
	//file_put_contents($log_file_for_error, "File not exists: view/split_database_new.php \r\n", FILE_APPEND | LOCK_EX);	
	exit();
}

if(!file_exists("../view/script_for_split_documents.php"))
{
	echo "File not exists: view/script_for_split_documents.php <br>";
	//file_put_contents($log_file_for_error, "File not exists: view/script_for_split_documents.php \r\n", FILE_APPEND | LOCK_EX);	
	exit();
}

if(!file_exists("../view/delete_folder_for_petty_cash.php"))
{
	echo "File not exists: view/delete_folder_for_petty_cash.php <br>";
	//file_put_contents($log_file_for_error, "File not exists: view/delete_folder_for_petty_cash.php \r\n", FILE_APPEND | LOCK_EX);	
	exit();
}

if(!file_exists("../view/delete_file_in_loop_forms.php"))
{
	echo "File not exists: view/delete_file_in_loop_forms.php <br>";
	//file_put_contents($log_file_for_error, "File not exists: view/delete_file_in_loop_forms.php \r\n", FILE_APPEND | LOCK_EX);	
	exit();
}

////////////////////////////end to check file exists /////////////////////////////////////////////



////////////////////////////////////for rename the database ////////////////////////////////

mysql_select_db($rename_from_db);

//mysql_query("create table emp AS(select * from ".$from_db.".emp)");
mysql_query("create table 	c_form_register	AS(select * from ".$from_db.".	c_form_register	)");
mysql_query("create table 	chitfund_registration	AS(select * from ".$from_db.".	chitfund_registration	)");
mysql_query("create table 	client_info	AS(select * from ".$from_db.".	client_info	)");
mysql_query("create table 	client_token_tasks	AS(select * from ".$from_db.".	client_token_tasks	)");
mysql_query("create table 	cms_purchase_bill	AS(select * from ".$from_db.".	cms_purchase_bill	)");
mysql_query("create table 	cms_purchase_bill_lines	AS(select * from ".$from_db.".	cms_purchase_bill_lines	)");
mysql_query("create table 	commitment_of_daily_recovery_register_details	AS(select * from ".$from_db.".	commitment_of_daily_recovery_register_details	)");
mysql_query("create table 	complete_work_reg	AS(select * from ".$from_db.".	complete_work_reg	)");
mysql_query("create table 	courier_company_master	AS(select * from ".$from_db.".	courier_company_master	)");
mysql_query("create table 	courier_details	AS(select * from ".$from_db.".	courier_details	)");
mysql_query("create table 	courier_inword	AS(select * from ".$from_db.".	courier_inword	)");
mysql_query("create table 	cust_business_activities	AS(select * from ".$from_db.".	cust_business_activities	)");
mysql_query("create table 	cust_group	AS(select * from ".$from_db.".	cust_group	)");
mysql_query("create table 	cust_partners	AS(select * from ".$from_db.".	cust_partners	)");
mysql_query("create table 	cust_tasks	AS(select * from ".$from_db.".	cust_tasks	)");
mysql_query("create table 	customer_master	AS(select * from ".$from_db.".	customer_master	)");
mysql_query("create table 	daily_recovery_register	AS(select * from ".$from_db.".	daily_recovery_register	)");
mysql_query("create table 	daily_timesheet_entry	AS(select * from ".$from_db.".	daily_timesheet_entry	)");
mysql_query("create table 	daily_timesheet_entry_lines	AS(select * from ".$from_db.".	daily_timesheet_entry_lines	)");
mysql_query("create table 	department	AS(select * from ".$from_db.".	department	)");
mysql_query("create table 	dept	AS(select * from ".$from_db.".	dept	)");
mysql_query("create table 	digital_signature	AS(select * from ".$from_db.".	digital_signature	)");
mysql_query("create table 	e_tds_filing	AS(select * from ".$from_db.".	e_tds_filing	)");
mysql_query("create table 	emp	AS(select * from ".$from_db.".	emp	)");
mysql_query("create table 	excise_registration	AS(select * from ".$from_db.".	excise_registration	)");
mysql_query("create table 	file_upload	AS(select * from ".$from_db.".	file_upload	)");
mysql_query("create table 	form_template	AS(select * from ".$from_db.".	form_template	)");
mysql_query("create table 	forms_token	AS(select * from ".$from_db.".	forms_token	)");
mysql_query("create table 	generic_approvals	AS(select * from ".$from_db.".	generic_approvals	)");
mysql_query("create table 	generic_remarks	AS(select * from ".$from_db.".	generic_remarks	)");
mysql_query("create table 	gift_deed	AS(select * from ".$from_db.".	gift_deed	)");
mysql_query("create table 	gift_deed_details	AS(select * from ".$from_db.".	gift_deed_details	)");
mysql_query("create table 	group_info	AS(select * from ".$from_db.".	group_info	)");
mysql_query("create table 	import_export_code_registration	AS(select * from ".$from_db.".	import_export_code_registration	)");
mysql_query("create table 	income_tax_assessment	AS(select * from ".$from_db.".	income_tax_assessment	)");
mysql_query("create table 	income_tax_return	AS(select * from ".$from_db.".	income_tax_return	)");
mysql_query("create table 	inward_record	AS(select * from ".$from_db.".	inward_record	)");
mysql_query("create table 	itr_business	AS(select * from ".$from_db.".	itr_business	)");
mysql_query("create table 	itr_co_operative	AS(select * from ".$from_db.".	itr_co_operative	)");
mysql_query("create table 	itr_company	AS(select * from ".$from_db.".	itr_company	)");
mysql_query("create table 	itr_notices	AS(select * from ".$from_db.".	itr_notices	)");
mysql_query("create table 	itr_salary	AS(select * from ".$from_db.".	itr_salary	)");
mysql_query("create table 	itr_tax_audit	AS(select * from ".$from_db.".	itr_tax_audit	)");
mysql_query("create table 	itr_trust	AS(select * from ".$from_db.".	itr_trust	)");
mysql_query("create table 	login	AS(select * from ".$from_db.".	login	)");
mysql_query("create table 	luxury_tax_registration	AS(select * from ".$from_db.".	luxury_tax_registration	)");
mysql_query("create table 	memo_details	AS(select * from ".$from_db.".	memo_details	)");
mysql_query("create table 	new_work_reg	AS(select * from ".$from_db.".	new_work_reg	)");
mysql_query("create table 	notice_master	AS(select * from ".$from_db.".	notice_master	)");
mysql_query("create table 	outward_record	AS(select * from ".$from_db.".	outward_record	)");
mysql_query("create table 	pan_duplicate_reprint	AS(select * from ".$from_db.".	pan_duplicate_reprint	)");
mysql_query("create table 	pan_register	AS(select * from ".$from_db.".	pan_register	)");
mysql_query("create table 	partnership_amendment	AS(select * from ".$from_db.".	partnership_amendment	)");
mysql_query("create table 	partnership_dissolution	AS(select * from ".$from_db.".	partnership_dissolution	)");
mysql_query("create table 	partnership_dissolution_assets	AS(select * from ".$from_db.".	partnership_dissolution_assets	)");
mysql_query("create table 	partnership_dissolution_liabilities	AS(select * from ".$from_db.".	partnership_dissolution_liabilities	)");
mysql_query("create table 	partnership_reg	AS(select * from ".$from_db.".	partnership_reg	)");
mysql_query("create table 	petty_cash_cum_daily_recovery_register	AS(select * from ".$from_db.".	petty_cash_cum_daily_recovery_register	)");
mysql_query("create table 	petty_cash_daily_recovery_register_client_name	AS(select * from ".$from_db.".	petty_cash_daily_recovery_register_client_name	)");
mysql_query("create table 	petty_cash_food_allowance	AS(select * from ".$from_db.".	petty_cash_food_allowance	)");
mysql_query("create table 	petty_cash_other_expenses	AS(select * from ".$from_db.".	petty_cash_other_expenses	)");
mysql_query("create table 	petty_cash_other_receipts	AS(select * from ".$from_db.".	petty_cash_other_receipts	)");
mysql_query("create table 	private_cmpy_various_change_name_company	AS(select * from ".$from_db.".	private_cmpy_various_change_name_company	)");
mysql_query("create table 	private_cmpy_various_din1	AS(select * from ".$from_db.".	private_cmpy_various_din1	)");
mysql_query("create table 	private_cmpy_various_din4	AS(select * from ".$from_db.".	private_cmpy_various_din4	)");
mysql_query("create table 	private_cmpy_various_dir_appointment	AS(select * from ".$from_db.".	private_cmpy_various_dir_appointment	)");
mysql_query("create table 	private_cmpy_various_dir_cessation	AS(select * from ".$from_db.".	private_cmpy_various_dir_cessation	)");
mysql_query("create table 	private_cmpy_various_dir_form2_re_allot	AS(select * from ".$from_db.".	private_cmpy_various_dir_form2_re_allot	)");
mysql_query("create table 	private_cmpy_various_form_used	AS(select * from ".$from_db.".	private_cmpy_various_form_used	)");
mysql_query("create table 	private_limited_company_regi	AS(select * from ".$from_db.".	private_limited_company_regi	)");
mysql_query("create table 	process	AS(select * from ".$from_db.".	process	)");
mysql_query("create table 	process_template	AS(select * from ".$from_db.".	process_template	)");
mysql_query("create table 	profession_tax_assessment	AS(select * from ".$from_db.".	profession_tax_assessment	)");
mysql_query("create table 	profession_tax_cancellation	AS(select * from ".$from_db.".	profession_tax_cancellation	)");
mysql_query("create table 	profession_tax_registration	AS(select * from ".$from_db.".	profession_tax_registration	)");
mysql_query("create table 	project_report	AS(select * from ".$from_db.".	project_report	)");
mysql_query("create table 	rectification	AS(select * from ".$from_db.".	rectification	)");
mysql_query("create table 	roles	AS(select * from ".$from_db.".	roles	)");
mysql_query("create table 	schedule_master	AS(select * from ".$from_db.".	schedule_master	)");
mysql_query("create table 	sector	AS(select * from ".$from_db.".	sector	)");
mysql_query("create table 	seen_notice	AS(select * from ".$from_db.".	seen_notice	)");
mysql_query("create table 	service_tax_cancellation	AS(select * from ".$from_db.".	service_tax_cancellation	)");
mysql_query("create table 	service_tax_registration	AS(select * from ".$from_db.".	service_tax_registration	)");
mysql_query("create table 	service_tax_return	AS(select * from ".$from_db.".	service_tax_return	)");
mysql_query("create table 	shop_act_cancellation	AS(select * from ".$from_db.".	shop_act_cancellation	)");
mysql_query("create table 	shop_act_registration	AS(select * from ".$from_db.".	shop_act_registration	)");
mysql_query("create table 	shop_act_renewal	AS(select * from ".$from_db.".	shop_act_renewal	)");
mysql_query("create table 	ssi_cancellation	AS(select * from ".$from_db.".	ssi_cancellation	)");
mysql_query("create table 	ssi_reg_raw_material_requirement	AS(select * from ".$from_db.".	ssi_reg_raw_material_requirement	)");
mysql_query("create table 	ssi_registration	AS(select * from ".$from_db.".	ssi_registration	)");
mysql_query("create table 	stock_trans	AS(select * from ".$from_db.".	stock_trans	)");
mysql_query("create table 	sub_sector	AS(select * from ".$from_db.".	sub_sector	)");
mysql_query("create table 	tan_register	AS(select * from ".$from_db.".	tan_register	)");
mysql_query("create table 	tantative_project_balance_sheet	AS(select * from ".$from_db.".	tantative_project_balance_sheet	)");
mysql_query("create table 	task_details	AS(select * from ".$from_db.".	task_details	)");
mysql_query("create table 	task_master	AS(select * from ".$from_db.".	task_master	)");
mysql_query("create table 	tasks	AS(select * from ".$from_db.".	tasks	)");
mysql_query("create table 	tax_payment_amount_details	AS(select * from ".$from_db.".	tax_payment_amount_details	)");
mysql_query("create table 	tax_payment_details	AS(select * from ".$from_db.".	tax_payment_details	)");
mysql_query("create table 	tax_payment_register	AS(select * from ".$from_db.".	tax_payment_register	)");
mysql_query("create table 	temp_task_master_for_schedular	AS(select * from ".$from_db.".	temp_task_master_for_schedular	)");
mysql_query("create table 	template	AS(select * from ".$from_db.".	template	)");
mysql_query("create table 	vat_assessment	AS(select * from ".$from_db.".	vat_assessment	)");
mysql_query("create table 	vat_cst_address_change	AS(select * from ".$from_db.".	vat_cst_address_change	)");
mysql_query("create table 	vat_cst_cancellation	AS(select * from ".$from_db.".	vat_cst_cancellation	)");
mysql_query("create table 	vat_cst_clearence_certificate	AS(select * from ".$from_db.".	vat_cst_clearence_certificate	)");
mysql_query("create table 	vat_cst_purchase	AS(select * from ".$from_db.".	vat_cst_purchase	)");
mysql_query("create table 	vat_cst_registration	AS(select * from ".$from_db.".	vat_cst_registration	)");
mysql_query("create table 	vat_cst_sales	AS(select * from ".$from_db.".	vat_cst_sales	)");
mysql_query("create table 	ward_stock	AS(select * from ".$from_db.".	ward_stock	)");
mysql_query("create table 	will	AS(select * from ".$from_db.".	will	)");
mysql_query("create table 	will_assets	AS(select * from ".$from_db.".	will_assets	)");
mysql_query("create table 	will_bank_details	AS(select * from ".$from_db.".	will_bank_details	)");
mysql_query("create table 	will_liability	AS(select * from ".$from_db.".	will_liability	)");



/////////////////////////////////////////////////////////////////////intermidiate database//////////////////////////
mysql_select_db($intermidiate_from_db);

//mysql_query("create table emp AS(select * from ".$from_db.".emp)");
mysql_query("create table 	c_form_register	AS(select * from ".$from_db.".	c_form_register	)");
mysql_query("create table 	chitfund_registration	AS(select * from ".$from_db.".	chitfund_registration	)");
mysql_query("create table 	client_info	AS(select * from ".$from_db.".	client_info	)");
mysql_query("create table 	client_token_tasks	AS(select * from ".$from_db.".	client_token_tasks	)");
mysql_query("create table 	cms_purchase_bill	AS(select * from ".$from_db.".	cms_purchase_bill	)");
mysql_query("create table 	cms_purchase_bill_lines	AS(select * from ".$from_db.".	cms_purchase_bill_lines	)");
mysql_query("create table 	commitment_of_daily_recovery_register_details	AS(select * from ".$from_db.".	commitment_of_daily_recovery_register_details	)");
mysql_query("create table 	complete_work_reg	AS(select * from ".$from_db.".	complete_work_reg	)");
mysql_query("create table 	courier_company_master	AS(select * from ".$from_db.".	courier_company_master	)");
mysql_query("create table 	courier_details	AS(select * from ".$from_db.".	courier_details	)");
mysql_query("create table 	courier_inword	AS(select * from ".$from_db.".	courier_inword	)");
mysql_query("create table 	cust_business_activities	AS(select * from ".$from_db.".	cust_business_activities	)");
mysql_query("create table 	cust_group	AS(select * from ".$from_db.".	cust_group	)");
mysql_query("create table 	cust_partners	AS(select * from ".$from_db.".	cust_partners	)");
mysql_query("create table 	cust_tasks	AS(select * from ".$from_db.".	cust_tasks	)");
mysql_query("create table 	customer_master	AS(select * from ".$from_db.".	customer_master	)");
mysql_query("create table 	daily_recovery_register	AS(select * from ".$from_db.".	daily_recovery_register	)");
mysql_query("create table 	daily_timesheet_entry	AS(select * from ".$from_db.".	daily_timesheet_entry	)");
mysql_query("create table 	daily_timesheet_entry_lines	AS(select * from ".$from_db.".	daily_timesheet_entry_lines	)");
mysql_query("create table 	department	AS(select * from ".$from_db.".	department	)");
mysql_query("create table 	dept	AS(select * from ".$from_db.".	dept	)");
mysql_query("create table 	digital_signature	AS(select * from ".$from_db.".	digital_signature	)");
mysql_query("create table 	e_tds_filing	AS(select * from ".$from_db.".	e_tds_filing	)");
mysql_query("create table 	emp	AS(select * from ".$from_db.".	emp	)");
mysql_query("create table 	excise_registration	AS(select * from ".$from_db.".	excise_registration	)");
mysql_query("create table 	file_upload	AS(select * from ".$from_db.".	file_upload	)");
mysql_query("create table 	form_template	AS(select * from ".$from_db.".	form_template	)");
mysql_query("create table 	forms_token	AS(select * from ".$from_db.".	forms_token	)");
mysql_query("create table 	generic_approvals	AS(select * from ".$from_db.".	generic_approvals	)");
mysql_query("create table 	generic_remarks	AS(select * from ".$from_db.".	generic_remarks	)");
mysql_query("create table 	gift_deed	AS(select * from ".$from_db.".	gift_deed	)");
mysql_query("create table 	gift_deed_details	AS(select * from ".$from_db.".	gift_deed_details	)");
mysql_query("create table 	group_info	AS(select * from ".$from_db.".	group_info	)");
mysql_query("create table 	import_export_code_registration	AS(select * from ".$from_db.".	import_export_code_registration	)");
mysql_query("create table 	income_tax_assessment	AS(select * from ".$from_db.".	income_tax_assessment	)");
mysql_query("create table 	income_tax_return	AS(select * from ".$from_db.".	income_tax_return	)");
mysql_query("create table 	inward_record	AS(select * from ".$from_db.".	inward_record	)");
mysql_query("create table 	itr_business	AS(select * from ".$from_db.".	itr_business	)");
mysql_query("create table 	itr_co_operative	AS(select * from ".$from_db.".	itr_co_operative	)");
mysql_query("create table 	itr_company	AS(select * from ".$from_db.".	itr_company	)");
mysql_query("create table 	itr_notices	AS(select * from ".$from_db.".	itr_notices	)");
mysql_query("create table 	itr_salary	AS(select * from ".$from_db.".	itr_salary	)");
mysql_query("create table 	itr_tax_audit	AS(select * from ".$from_db.".	itr_tax_audit	)");
mysql_query("create table 	itr_trust	AS(select * from ".$from_db.".	itr_trust	)");
mysql_query("create table 	login	AS(select * from ".$from_db.".	login	)");
mysql_query("create table 	luxury_tax_registration	AS(select * from ".$from_db.".	luxury_tax_registration	)");
mysql_query("create table 	memo_details	AS(select * from ".$from_db.".	memo_details	)");
mysql_query("create table 	new_work_reg	AS(select * from ".$from_db.".	new_work_reg	)");
mysql_query("create table 	notice_master	AS(select * from ".$from_db.".	notice_master	)");
mysql_query("create table 	outward_record	AS(select * from ".$from_db.".	outward_record	)");
mysql_query("create table 	pan_duplicate_reprint	AS(select * from ".$from_db.".	pan_duplicate_reprint	)");
mysql_query("create table 	pan_register	AS(select * from ".$from_db.".	pan_register	)");
mysql_query("create table 	partnership_amendment	AS(select * from ".$from_db.".	partnership_amendment	)");
mysql_query("create table 	partnership_dissolution	AS(select * from ".$from_db.".	partnership_dissolution	)");
mysql_query("create table 	partnership_dissolution_assets	AS(select * from ".$from_db.".	partnership_dissolution_assets	)");
mysql_query("create table 	partnership_dissolution_liabilities	AS(select * from ".$from_db.".	partnership_dissolution_liabilities	)");
mysql_query("create table 	partnership_reg	AS(select * from ".$from_db.".	partnership_reg	)");
mysql_query("create table 	petty_cash_cum_daily_recovery_register	AS(select * from ".$from_db.".	petty_cash_cum_daily_recovery_register	)");
mysql_query("create table 	petty_cash_daily_recovery_register_client_name	AS(select * from ".$from_db.".	petty_cash_daily_recovery_register_client_name	)");
mysql_query("create table 	petty_cash_food_allowance	AS(select * from ".$from_db.".	petty_cash_food_allowance	)");
mysql_query("create table 	petty_cash_other_expenses	AS(select * from ".$from_db.".	petty_cash_other_expenses	)");
mysql_query("create table 	petty_cash_other_receipts	AS(select * from ".$from_db.".	petty_cash_other_receipts	)");
mysql_query("create table 	private_cmpy_various_change_name_company	AS(select * from ".$from_db.".	private_cmpy_various_change_name_company	)");
mysql_query("create table 	private_cmpy_various_din1	AS(select * from ".$from_db.".	private_cmpy_various_din1	)");
mysql_query("create table 	private_cmpy_various_din4	AS(select * from ".$from_db.".	private_cmpy_various_din4	)");
mysql_query("create table 	private_cmpy_various_dir_appointment	AS(select * from ".$from_db.".	private_cmpy_various_dir_appointment	)");
mysql_query("create table 	private_cmpy_various_dir_cessation	AS(select * from ".$from_db.".	private_cmpy_various_dir_cessation	)");
mysql_query("create table 	private_cmpy_various_dir_form2_re_allot	AS(select * from ".$from_db.".	private_cmpy_various_dir_form2_re_allot	)");
mysql_query("create table 	private_cmpy_various_form_used	AS(select * from ".$from_db.".	private_cmpy_various_form_used	)");
mysql_query("create table 	private_limited_company_regi	AS(select * from ".$from_db.".	private_limited_company_regi	)");
mysql_query("create table 	process	AS(select * from ".$from_db.".	process	)");
mysql_query("create table 	process_template	AS(select * from ".$from_db.".	process_template	)");
mysql_query("create table 	profession_tax_assessment	AS(select * from ".$from_db.".	profession_tax_assessment	)");
mysql_query("create table 	profession_tax_cancellation	AS(select * from ".$from_db.".	profession_tax_cancellation	)");
mysql_query("create table 	profession_tax_registration	AS(select * from ".$from_db.".	profession_tax_registration	)");
mysql_query("create table 	project_report	AS(select * from ".$from_db.".	project_report	)");
mysql_query("create table 	rectification	AS(select * from ".$from_db.".	rectification	)");
mysql_query("create table 	roles	AS(select * from ".$from_db.".	roles	)");
mysql_query("create table 	schedule_master	AS(select * from ".$from_db.".	schedule_master	)");
mysql_query("create table 	sector	AS(select * from ".$from_db.".	sector	)");
mysql_query("create table 	seen_notice	AS(select * from ".$from_db.".	seen_notice	)");
mysql_query("create table 	service_tax_cancellation	AS(select * from ".$from_db.".	service_tax_cancellation	)");
mysql_query("create table 	service_tax_registration	AS(select * from ".$from_db.".	service_tax_registration	)");
mysql_query("create table 	service_tax_return	AS(select * from ".$from_db.".	service_tax_return	)");
mysql_query("create table 	shop_act_cancellation	AS(select * from ".$from_db.".	shop_act_cancellation	)");
mysql_query("create table 	shop_act_registration	AS(select * from ".$from_db.".	shop_act_registration	)");
mysql_query("create table 	shop_act_renewal	AS(select * from ".$from_db.".	shop_act_renewal	)");
mysql_query("create table 	ssi_cancellation	AS(select * from ".$from_db.".	ssi_cancellation	)");
mysql_query("create table 	ssi_reg_raw_material_requirement	AS(select * from ".$from_db.".	ssi_reg_raw_material_requirement	)");
mysql_query("create table 	ssi_registration	AS(select * from ".$from_db.".	ssi_registration	)");
mysql_query("create table 	stock_trans	AS(select * from ".$from_db.".	stock_trans	)");
mysql_query("create table 	sub_sector	AS(select * from ".$from_db.".	sub_sector	)");
mysql_query("create table 	tan_register	AS(select * from ".$from_db.".	tan_register	)");
mysql_query("create table 	tantative_project_balance_sheet	AS(select * from ".$from_db.".	tantative_project_balance_sheet	)");
mysql_query("create table 	task_details	AS(select * from ".$from_db.".	task_details	)");
mysql_query("create table 	task_master	AS(select * from ".$from_db.".	task_master	)");
mysql_query("create table 	tasks	AS(select * from ".$from_db.".	tasks	)");
mysql_query("create table 	tax_payment_amount_details	AS(select * from ".$from_db.".	tax_payment_amount_details	)");
mysql_query("create table 	tax_payment_details	AS(select * from ".$from_db.".	tax_payment_details	)");
mysql_query("create table 	tax_payment_register	AS(select * from ".$from_db.".	tax_payment_register	)");
mysql_query("create table 	temp_task_master_for_schedular	AS(select * from ".$from_db.".	temp_task_master_for_schedular	)");
mysql_query("create table 	template	AS(select * from ".$from_db.".	template	)");
mysql_query("create table 	vat_assessment	AS(select * from ".$from_db.".	vat_assessment	)");
mysql_query("create table 	vat_cst_address_change	AS(select * from ".$from_db.".	vat_cst_address_change	)");
mysql_query("create table 	vat_cst_cancellation	AS(select * from ".$from_db.".	vat_cst_cancellation	)");
mysql_query("create table 	vat_cst_clearence_certificate	AS(select * from ".$from_db.".	vat_cst_clearence_certificate	)");
mysql_query("create table 	vat_cst_purchase	AS(select * from ".$from_db.".	vat_cst_purchase	)");
mysql_query("create table 	vat_cst_registration	AS(select * from ".$from_db.".	vat_cst_registration	)");
mysql_query("create table 	vat_cst_sales	AS(select * from ".$from_db.".	vat_cst_sales	)");
mysql_query("create table 	ward_stock	AS(select * from ".$from_db.".	ward_stock	)");
mysql_query("create table 	will	AS(select * from ".$from_db.".	will	)");
mysql_query("create table 	will_assets	AS(select * from ".$from_db.".	will_assets	)");
mysql_query("create table 	will_bank_details	AS(select * from ".$from_db.".	will_bank_details	)");
mysql_query("create table 	will_liability	AS(select * from ".$from_db.".	will_liability	)");



//////////////////////////////////////////////////////////////////new database //////////////////////////////////////////////////////////////////////
mysql_select_db($to_db);
mysql_query("create table 	c_form_register	AS(select * from ".$from_db.".	c_form_register	 limit 0	)");
mysql_query("create table 	chitfund_registration	AS(select * from ".$from_db.".	chitfund_registration	 limit 0	)");
mysql_query("create table 	client_info	AS(select * from ".$from_db.".	client_info	 limit 0	)");
mysql_query("create table 	client_token_tasks	AS(select * from ".$from_db.".	client_token_tasks	 limit 0	)");
mysql_query("create table 	cms_purchase_bill	AS(select * from ".$from_db.".	cms_purchase_bill	 limit 0	)");
mysql_query("create table 	cms_purchase_bill_lines	AS(select * from ".$from_db.".	cms_purchase_bill_lines	 limit 0	)");
mysql_query("create table 	commitment_of_daily_recovery_register_details	AS(select * from ".$from_db.".	commitment_of_daily_recovery_register_details	 limit 0	)");
mysql_query("create table 	complete_work_reg	AS(select * from ".$from_db.".	complete_work_reg	 limit 0	)");
mysql_query("create table 	courier_company_master	AS(select * from ".$from_db.".	courier_company_master		)");
mysql_query("create table 	courier_details	AS(select * from ".$from_db.".	courier_details	 limit 0	)");
mysql_query("create table 	courier_inword	AS(select * from ".$from_db.".	courier_inword	 limit 0	)");
mysql_query("create table 	cust_business_activities	AS(select * from ".$from_db.".	cust_business_activities		)");
mysql_query("create table 	cust_group	AS(select * from ".$from_db.".	cust_group		)");
mysql_query("create table 	cust_partners	AS(select * from ".$from_db.".	cust_partners		)");
mysql_query("create table 	cust_tasks	AS(select * from ".$from_db.".	cust_tasks		)");
mysql_query("create table 	customer_master	AS(select * from ".$from_db.".	customer_master		)");
mysql_query("create table 	daily_recovery_register	AS(select * from ".$from_db.".	daily_recovery_register	 limit 0	)");
mysql_query("create table 	daily_timesheet_entry	AS(select * from ".$from_db.".	daily_timesheet_entry	 limit 0	)");
mysql_query("create table 	daily_timesheet_entry_lines	AS(select * from ".$from_db.".	daily_timesheet_entry_lines	 limit 0	)");
mysql_query("create table 	department	AS(select * from ".$from_db.".	department		)");
mysql_query("create table 	dept	AS(select * from ".$from_db.".	dept		)");
mysql_query("create table 	digital_signature	AS(select * from ".$from_db.".	digital_signature	 limit 0	)");
mysql_query("create table 	e_tds_filing	AS(select * from ".$from_db.".	e_tds_filing	 limit 0	)");
mysql_query("create table 	emp	AS(select * from ".$from_db.".	emp		)");
mysql_query("create table 	excise_registration	AS(select * from ".$from_db.".	excise_registration	 limit 0	)");
mysql_query("create table 	file_upload	AS(select * from ".$from_db.".	file_upload	 limit 0	)");
mysql_query("create table 	form_template	AS(select * from ".$from_db.".	form_template		)");
mysql_query("create table 	forms_token	AS(select * from ".$from_db.".	forms_token	 limit 0	)");
mysql_query("create table 	generic_approvals	AS(select * from ".$from_db.".	generic_approvals	 limit 0	)");
mysql_query("create table 	generic_remarks	AS(select * from ".$from_db.".	generic_remarks	 limit 0	)");

mysql_query("create table 	gift_deed	AS(select * from ".$from_db.".	gift_deed	 limit 0	)");

mysql_query("create table 	gift_deed_details	AS(select * from ".$from_db.".	gift_deed_details	 limit 0	)");
mysql_query("create table 	group_info	AS(select * from ".$from_db.".	group_info		)");
mysql_query("create table 	import_export_code_registration	AS(select * from ".$from_db.".	import_export_code_registration	 limit 0	)");
mysql_query("create table 	income_tax_assessment	AS(select * from ".$from_db.".	income_tax_assessment	 limit 0	)");
mysql_query("create table 	income_tax_return	AS(select * from ".$from_db.".	income_tax_return	 limit 0	)");
mysql_query("create table 	inward_record	AS(select * from ".$from_db.".	inward_record	 limit 0	)");
mysql_query("create table 	itr_business	AS(select * from ".$from_db.".	itr_business	 limit 0	)");
mysql_query("create table 	itr_co_operative	AS(select * from ".$from_db.".	itr_co_operative	 limit 0	)");
mysql_query("create table 	itr_company	AS(select * from ".$from_db.".	itr_company	 limit 0	)");
mysql_query("create table 	itr_notices	AS(select * from ".$from_db.".	itr_notices	 limit 0	)");
mysql_query("create table 	itr_salary	AS(select * from ".$from_db.".	itr_salary	 limit 0	)");
mysql_query("create table 	itr_tax_audit	AS(select * from ".$from_db.".	itr_tax_audit	 limit 0	)");
mysql_query("create table 	itr_trust	AS(select * from ".$from_db.".	itr_trust	 limit 0	)");
mysql_query("create table 	login	AS(select * from ".$from_db.".	login		)");
mysql_query("create table 	luxury_tax_registration	AS(select * from ".$from_db.".	luxury_tax_registration	 limit 0	)");
mysql_query("create table 	memo_details	AS(select * from ".$from_db.".	memo_details	 limit 0	)");
mysql_query("create table 	new_work_reg	AS(select * from ".$from_db.".	new_work_reg	 limit 0	)");
mysql_query("create table 	notice_master	AS(select * from ".$from_db.".	notice_master	 limit 0	)");
mysql_query("create table 	outward_record	AS(select * from ".$from_db.".	outward_record	 limit 0	)");
mysql_query("create table 	pan_duplicate_reprint	AS(select * from ".$from_db.".	pan_duplicate_reprint	 limit 0	)");
mysql_query("create table 	pan_register	AS(select * from ".$from_db.".	pan_register	 limit 0	)");
mysql_query("create table 	partnership_amendment	AS(select * from ".$from_db.".	partnership_amendment	 limit 0	)");
mysql_query("create table 	partnership_dissolution	AS(select * from ".$from_db.".	partnership_dissolution	 limit 0	)");
mysql_query("create table 	partnership_dissolution_assets	AS(select * from ".$from_db.".	partnership_dissolution_assets	 limit 0	)");
mysql_query("create table 	partnership_dissolution_liabilities	AS(select * from ".$from_db.".	partnership_dissolution_liabilities	 limit 0	)");
mysql_query("create table 	partnership_reg	AS(select * from ".$from_db.".	partnership_reg	 limit 0	)");
mysql_query("create table 	petty_cash_cum_daily_recovery_register	AS(select * from ".$from_db.".	petty_cash_cum_daily_recovery_register	 limit 0	)");
mysql_query("create table 	petty_cash_daily_recovery_register_client_name	AS(select * from ".$from_db.".	petty_cash_daily_recovery_register_client_name	 limit 0	)");
mysql_query("create table 	petty_cash_food_allowance	AS(select * from ".$from_db.".	petty_cash_food_allowance	 limit 0	)");
mysql_query("create table 	petty_cash_other_expenses	AS(select * from ".$from_db.".	petty_cash_other_expenses	 limit 0	)");
mysql_query("create table 	petty_cash_other_receipts	AS(select * from ".$from_db.".	petty_cash_other_receipts	 limit 0	)");
mysql_query("create table 	private_cmpy_various_change_name_company	AS(select * from ".$from_db.".	private_cmpy_various_change_name_company	 limit 0	)");
mysql_query("create table 	private_cmpy_various_din1	AS(select * from ".$from_db.".	private_cmpy_various_din1	 limit 0	)");
mysql_query("create table 	private_cmpy_various_din4	AS(select * from ".$from_db.".	private_cmpy_various_din4	 limit 0	)");
mysql_query("create table 	private_cmpy_various_dir_appointment	AS(select * from ".$from_db.".	private_cmpy_various_dir_appointment	 limit 0	)");
mysql_query("create table 	private_cmpy_various_dir_cessation	AS(select * from ".$from_db.".	private_cmpy_various_dir_cessation	 limit 0	)");
mysql_query("create table 	private_cmpy_various_dir_form2_re_allot	AS(select * from ".$from_db.".	private_cmpy_various_dir_form2_re_allot	 limit 0	)");
mysql_query("create table 	private_cmpy_various_form_used	AS(select * from ".$from_db.".	private_cmpy_various_form_used	 limit 0	)");
mysql_query("create table 	private_limited_company_regi	AS(select * from ".$from_db.".	private_limited_company_regi	 limit 0	)");
mysql_query("create table 	process	AS(select * from ".$from_db.".	process		)");
mysql_query("create table 	process_template	AS(select * from ".$from_db.".	process_template		)");
mysql_query("create table 	profession_tax_assessment	AS(select * from ".$from_db.".	profession_tax_assessment	 limit 0	)");
mysql_query("create table 	profession_tax_cancellation	AS(select * from ".$from_db.".	profession_tax_cancellation	 limit 0	)");
mysql_query("create table 	profession_tax_registration	AS(select * from ".$from_db.".	profession_tax_registration	 limit 0	)");
mysql_query("create table 	project_report	AS(select * from ".$from_db.".	project_report	 limit 0	)");
mysql_query("create table 	rectification	AS(select * from ".$from_db.".	rectification	 limit 0	)");
mysql_query("create table 	roles	AS(select * from ".$from_db.".	roles		)");
mysql_query("create table 	schedule_master	AS(select * from ".$from_db.".	schedule_master	 limit 0	)");
mysql_query("create table 	sector	AS(select * from ".$from_db.".	sector	 limit 0	)");
mysql_query("create table 	seen_notice	AS(select * from ".$from_db.".	seen_notice	 limit 0	)");
mysql_query("create table 	service_tax_cancellation	AS(select * from ".$from_db.".	service_tax_cancellation	 limit 0	)");
mysql_query("create table 	service_tax_registration	AS(select * from ".$from_db.".	service_tax_registration	 limit 0	)");
mysql_query("create table 	service_tax_return	AS(select * from ".$from_db.".	service_tax_return	 limit 0	)");
mysql_query("create table 	shop_act_cancellation	AS(select * from ".$from_db.".	shop_act_cancellation	 limit 0	)");
mysql_query("create table 	shop_act_registration	AS(select * from ".$from_db.".	shop_act_registration	 limit 0	)");
mysql_query("create table 	shop_act_renewal	AS(select * from ".$from_db.".	shop_act_renewal	 limit 0	)");
mysql_query("create table 	ssi_cancellation	AS(select * from ".$from_db.".	ssi_cancellation	 limit 0	)");
mysql_query("create table 	ssi_reg_raw_material_requirement	AS(select * from ".$from_db.".	ssi_reg_raw_material_requirement	 limit 0	)");
mysql_query("create table 	ssi_registration	AS(select * from ".$from_db.".	ssi_registration	 limit 0	)");
mysql_query("create table 	stock_trans	AS(select * from ".$from_db.".	stock_trans	 limit 0	)");
mysql_query("create table 	sub_sector	AS(select * from ".$from_db.".	sub_sector		)");
mysql_query("create table 	tan_register	AS(select * from ".$from_db.".	tan_register	 limit 0	)");
mysql_query("create table 	tantative_project_balance_sheet	AS(select * from ".$from_db.".	tantative_project_balance_sheet	 limit 0	)");
mysql_query("create table 	task_details	AS(select * from ".$from_db.".	task_details	 limit 0	)");
mysql_query("create table 	task_master	AS(select * from ".$from_db.".	task_master	 limit 0	)");
mysql_query("create table 	tasks	AS(select * from ".$from_db.".	tasks		)");
mysql_query("create table 	tax_payment_amount_details	AS(select * from ".$from_db.".	tax_payment_amount_details	 limit 0	)");
mysql_query("create table 	tax_payment_details	AS(select * from ".$from_db.".	tax_payment_details	 limit 0	)");
mysql_query("create table 	tax_payment_register	AS(select * from ".$from_db.".	tax_payment_register	 limit 0	)");
mysql_query("create table 	temp_task_master_for_schedular	AS(select * from ".$from_db.".	temp_task_master_for_schedular	 limit 0	)");
mysql_query("create table 	template	AS(select * from ".$from_db.".	template		)");
mysql_query("create table 	vat_assessment	AS(select * from ".$from_db.".	vat_assessment	 limit 0	)");
mysql_query("create table 	vat_cst_address_change	AS(select * from ".$from_db.".	vat_cst_address_change	 limit 0	)");
mysql_query("create table 	vat_cst_cancellation	AS(select * from ".$from_db.".	vat_cst_cancellation	 limit 0	)");
mysql_query("create table 	vat_cst_clearence_certificate	AS(select * from ".$from_db.".	vat_cst_clearence_certificate	 limit 0	)");
mysql_query("create table 	vat_cst_purchase	AS(select * from ".$from_db.".	vat_cst_purchase	 limit 0	)");
mysql_query("create table 	vat_cst_registration	AS(select * from ".$from_db.".	vat_cst_registration	 limit 0	)");
mysql_query("create table 	vat_cst_sales	AS(select * from ".$from_db.".	vat_cst_sales	 limit 0	)");
mysql_query("create table 	ward_stock	AS(select * from ".$from_db.".	ward_stock	 limit 0	)");
mysql_query("create table 	will	AS(select * from ".$from_db.".	will	 limit 0	)");
mysql_query("create table 	will_assets	AS(select * from ".$from_db.".	will_assets	 limit 0	)");
mysql_query("create table 	will_bank_details	AS(select * from ".$from_db.".	will_bank_details	 limit 0	)");
mysql_query("create table 	will_liability	AS(select * from ".$from_db.".	will_liability	 limit 0	)");

mysql_query("CREATE TABLE IF NOT EXISTS `rename_records` (  `old_id` varchar(30) NOT NULL,  `new_id` varchar(30) NOT NULL,  `form_or_task_name` text NOT NULL,  `year` varchar(20) NOT NULL,  `cust_code` varchar(20) NOT NULL,  `type` varchar(20) NOT NULL)");

/////////////////////code for add not in any group client in cust_group ////////////////////////
$num_rows = mysql_num_rows(mysql_query("select group_no from group_info"))+1;
$group_no = 'G'.$num_rows;
mysql_query("insert into group_info values ('$group_no','NOT IN ANY GROUP','NOT IN ANY GROUP Description')");

$count = 1;
$sq_not_in_group_client = mysql_query("select cust_code from customer_master where customer_master.cust_group=''");
while($res_not_in_group_client = mysql_fetch_assoc($sq_not_in_group_client))
{
	mysql_query("insert into cust_group values('$count','$group_no','$res_not_in_group_client[cust_code]')");
	$count ++;
}
/////////////////////////////////////////////////////////////////////End of intermidiate database//////////////////////////







//////////////delete from db from XML /////////////////////////
//$database_to_delete = 

//echo "splited";
//exit();

////////////////////// End Add database name to XML ////////////////////////////////////////
///////////////////////////////////////////////////////Scripts to move pending data //////////////////////////////////////////////////////////////////


/////////////////script for split database////////////////////////
include("../view/split_database_new.php");

//exit();
/////////////////script for split documents////////////////////////
include("../view/script_for_split_documents.php");
//exit();
////////////////////script for petty cash//////////////////////
//include_once('../view/delete_folder_for_petty_cash.php');
//include_once('../view/delete_folder_for_petty_cash.php');

//if(is_dir())
//include("../view/counts_for_split_database.php");
//include __DIR__ . '../view/delete_folder_for_petty_cash.php';
//include __DIR__ . '../view/counts_for_split_database.php';
//'/inc/globals.inc.php';
//include("$_SERVER[DOCUMENT_ROOT]/config/config.php");


?>