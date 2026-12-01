<?php

mysql_connect("localhost", "root", "");

$array_old_db_counts = array();
$array_new_db_counts = array();

//$old_db = "client_token_appdb";
if(!isset($_SESSION))
 session_start();
 
$old_db = $_SESSION['original_db'];
mysql_select_db($old_db) or die("Error in selecting database");

$total_count_old_task = mysql_num_rows(mysql_query("select * from task_master where generic_status!='Approved By GM' and task_status!='Deleted' and task_status!='Cancelled' and generic_status!='Authorized By Admin'"));
$total_count_old_task = 'Old Tasks - '.$total_count_old_task;
array_push($array_old_db_counts,$total_count_old_task);

$total_count_old_client_token = mysql_num_rows(mysql_query("select * from client_info"));
$total_count_old_client_token = 'Old Client Token - '.$total_count_old_client_token;
array_push($array_old_db_counts,$total_count_old_client_token);


$total_count_old_memo = mysql_num_rows(mysql_query("select * from memo_details where status='Created' or status='Seen' or status='Memo Task Done'"));
$total_count_old_memo = 'Old Memo - '.$total_count_old_memo;
array_push($array_old_db_counts,$total_count_old_memo);

$total_count_old_scheduler = mysql_num_rows(mysql_query("select * from schedule_master"));
$total_count_old_scheduler = 'Old Schedule - '.$total_count_old_scheduler;
array_push($array_old_db_counts,$total_count_old_scheduler);

$total_count_old_notice = mysql_num_rows(mysql_query("select * from notice_master"));
$total_count_old_notice = 'Old Notice - '.$total_count_old_notice;
array_push($array_old_db_counts,$total_count_old_notice);

$total_count_old_courier = mysql_num_rows(mysql_query("select * from courier_details where status='Created' or status='Accepted' or status='Dispatched' or status='Checked'"));
$total_count_old_courier = 'Old Courier Outward - '.$total_count_old_courier;
array_push($array_old_db_counts,$total_count_old_courier);

$total_count_old_petty_cash = mysql_num_rows(mysql_query("select * from petty_cash_cum_daily_recovery_register where status='Created' or status='Updated' or status='Checked By Cashier' or status='Completed'"));
$total_count_old_petty_cash = 'Old Petty Cash - '.$total_count_old_petty_cash;
array_push($array_old_db_counts,$total_count_old_petty_cash);

$total_count_old_daily_recovery = mysql_num_rows(mysql_query("select * from daily_recovery_register where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
$total_count_old_daily_recovery = 'Old Daily Recovery - '.$total_count_old_daily_recovery;
array_push($array_old_db_counts,$total_count_old_daily_recovery);

$total_count_old_file_stock = mysql_num_rows(mysql_query("select * from ward_stock where file_qty >'0'"));
$total_count_old_file_stock = 'Old File Stock - '.$total_count_old_file_stock;
array_push($array_old_db_counts,$total_count_old_file_stock);
//mysql_select_db($old_db) or die("Error in selecting database");

////////////////////////////////////////////////tax payment //////////////////////////////
$total_old_count_tax_payment_register_test1 = mysql_num_rows(mysql_query("select * from tax_payment_register,task_master where tax_payment_register.tpr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_tax_payment_register_test2 = mysql_num_rows(mysql_query("select * from tax_payment_register,task_master where tax_payment_register.generic_status!='Approved By GM' and tax_payment_register.generic_status!='Authorized By Admin' and tax_payment_register.tpr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_tax_payment_register_1 = $total_old_count_tax_payment_register_test1 - $total_old_count_tax_payment_register_test2;

$total_old_count_tax_payment_register = $total_old_count_tax_payment_register_1 + mysql_num_rows(mysql_query("select * from tax_payment_register where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////end tax payment //////////////////////////////


////////////////////////////////////////////////rectification//////////////////////////////
$total_old_count_rectification_test1 = mysql_num_rows(mysql_query("select * from rectification,task_master where rectification.regi_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_rectification_test2 = mysql_num_rows(mysql_query("select * from rectification,task_master where rectification.generic_status!='Approved By GM' and rectification.generic_status!='Authorized By Admin' and rectification.regi_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_rectification_1 = $total_old_count_rectification_test1 - $total_old_count_rectification_test2;

$total_old_count_rectification = $total_old_count_rectification_1 + mysql_num_rows(mysql_query("select * from rectification where rectification.generic_status!='Approved By GM' and rectification.generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////end rectification//////////////////////////////


//$total_old_count_rectification = $total_old_count_rectification_test2 - $total_old_count_rectification_tes1;
//rectification.generic_status!='Approved By GM' and rectification.generic_status!='Authorized By Admin' and 
//generic_status='' and task_status!='Deleted' and task_status!='Cancelled' and input_type='Form'


////////////////////////////////////////////////vat cst registration ////////////////////////////////////////

$total_old_count_vat_cst_registration_test1 = mysql_num_rows(mysql_query("select * from vat_cst_registration,task_master where vat_cst_registration.vct_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_vat_cst_registration_test2 = mysql_num_rows(mysql_query("select * from vat_cst_registration,task_master where vat_cst_registration.generic_status!='Approved By GM' and vat_cst_registration.generic_status!='Authorized By Admin' and vat_cst_registration.vct_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_vat_cst_registration_1 = $total_old_count_vat_cst_registration_test1 - $total_old_count_vat_cst_registration_test2;


$total_old_count_vat_cst_registration = $total_old_count_vat_cst_registration_1 + mysql_num_rows(mysql_query("select * from vat_cst_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////end vat cst registration ////////////////////////////////////////

////////////////////////////////////////////////vat cst address address ////////////////////////////////////////
$total_old_count_vat_cst_address_change_test1 = mysql_num_rows(mysql_query("select * from vat_cst_address_change,task_master where vat_cst_address_change.vcac_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_vat_cst_address_change_test2 = mysql_num_rows(mysql_query("select * from vat_cst_address_change,task_master where vat_cst_address_change.generic_status!='Approved By GM' and vat_cst_address_change.generic_status!='Authorized By Admin' and vat_cst_address_change.vcac_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_vat_cst_address_change_1 = $total_old_count_vat_cst_address_change_test1 - $total_old_count_vat_cst_address_change_test2;


$total_old_count_vat_cst_address_change = $total_old_count_vat_cst_address_change_1 + mysql_num_rows(mysql_query("select * from vat_cst_address_change where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////end vat cst address address ////////////////////////////////////////

////////////////////////////////////////////////vat cst cancellation ////////////////////////////////////////
$total_old_count_vat_cst_cancellation_test1 = mysql_num_rows(mysql_query("select * from vat_cst_cancellation,task_master where vat_cst_cancellation.vcc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_vat_cst_cancellation_test2 = mysql_num_rows(mysql_query("select * from vat_cst_cancellation,task_master where vat_cst_cancellation.generic_status!='Approved By GM' and vat_cst_cancellation.generic_status!='Authorized By Admin' and vat_cst_cancellation.vcc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_vat_cst_cancellation_1 = $total_old_count_vat_cst_cancellation_test1 - $total_old_count_vat_cst_cancellation_test2;

$total_old_count_vat_cst_cancellation = $total_old_count_vat_cst_cancellation_1 + mysql_num_rows(mysql_query("select * from vat_cst_cancellation where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////end vat cst cancellation ////////////////////////////////////////


////////////////////////////////////////////////vat cst clearence certificate ////////////////////////////////////////
$total_old_count_vat_cst_clearence_certificate_test1 = mysql_num_rows(mysql_query("select * from vat_cst_clearence_certificate,task_master where vat_cst_clearence_certificate.vccc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_vat_cst_clearence_certificate_test2 = mysql_num_rows(mysql_query("select * from vat_cst_clearence_certificate,task_master where vat_cst_clearence_certificate.generic_status!='Approved By GM' and vat_cst_clearence_certificate.generic_status!='Authorized By Admin' and vat_cst_clearence_certificate.vccc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_vat_cst_clearence_certificate_1 = $total_old_count_vat_cst_clearence_certificate_test1 - $total_old_count_vat_cst_clearence_certificate_test2;

$total_old_count_vat_cst_clearence_certificate = $total_old_count_vat_cst_clearence_certificate_1 + mysql_num_rows(mysql_query("select * from vat_cst_clearence_certificate where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////end vat cst clearence certificate ////////////////////////////////////////

/////////////////////////////////////////////vat assessment////////////////////////////////////

$total_old_count_vat_assessment_test1 = mysql_num_rows(mysql_query("select * from vat_assessment,task_master where vat_assessment.va_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_vat_assessment_test2 = mysql_num_rows(mysql_query("select * from vat_assessment,task_master where vat_assessment.generic_status!='Approved By GM' and vat_assessment.generic_status!='Authorized By Admin' and vat_assessment.va_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_vat_assessment_1 = $total_old_count_vat_assessment_test1 - $total_old_count_vat_assessment_test2;

$total_old_count_vat_assessment = $total_old_count_vat_assessment_1 + mysql_num_rows(mysql_query("select * from vat_assessment where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
/////////////////////////////////////////////end vat assessment////////////////////////////////////

/////////////////////////////////////////////c form register ////////////////////////////////////
$total_old_count_c_form_register_test1 = mysql_num_rows(mysql_query("select * from c_form_register,task_master where c_form_register.cfr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_c_form_register_test2 = mysql_num_rows(mysql_query("select * from c_form_register,task_master where c_form_register.generic_status!='Approved By GM' and c_form_register.generic_status!='Authorized By Admin' and c_form_register.cfr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_c_form_register_1 = $total_old_count_c_form_register_test1 - $total_old_count_c_form_register_test2;

$total_old_count_c_form_register = $total_old_count_c_form_register_1 + mysql_num_rows(mysql_query("select * from c_form_register where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
/////////////////////////////////////////////end c form register ////////////////////////////////////


/////////////////////////////////////////////luxury tax register ////////////////////////////////////
$total_old_count_luxury_tax_registration_test1 = mysql_num_rows(mysql_query("select * from luxury_tax_registration,task_master where luxury_tax_registration.ltr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_luxury_tax_registration_test2 = mysql_num_rows(mysql_query("select * from luxury_tax_registration,task_master where luxury_tax_registration.generic_status!='Approved By GM' and luxury_tax_registration.generic_status!='Authorized By Admin' and luxury_tax_registration.ltr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_luxury_tax_registration_1 = $total_old_count_luxury_tax_registration_test1 - $total_old_count_luxury_tax_registration_test2;


$total_old_count_luxury_tax_registration = $total_old_count_luxury_tax_registration_1 + mysql_num_rows(mysql_query("select * from luxury_tax_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
/////////////////////////////////////////////end luxury tax register ////////////////////////////////////

/////////////////////////////////////////////chitfund register ////////////////////////////////////

$total_old_count_chitfund_registration_test1 = mysql_num_rows(mysql_query("select * from chitfund_registration,task_master where chitfund_registration.cr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_chitfund_registration_test2 = mysql_num_rows(mysql_query("select * from chitfund_registration,task_master where chitfund_registration.generic_status!='Approved By GM' and chitfund_registration.generic_status!='Authorized By Admin' and chitfund_registration.cr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_chitfund_registration_1 = $total_old_count_chitfund_registration_test1 - $total_old_count_chitfund_registration_test2;

$total_old_count_chitfund_registration = $total_old_count_chitfund_registration_1 + mysql_num_rows(mysql_query("select * from chitfund_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));

/////////////////////////////////////////////end chitfund register ////////////////////////////////////


/////////////////////////////////////////////service tax register ////////////////////////////////////
$total_old_count_service_tax_registration_test1 = mysql_num_rows(mysql_query("select * from service_tax_registration,task_master where service_tax_registration.str_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_service_tax_registration_test2 = mysql_num_rows(mysql_query("select * from service_tax_registration,task_master where service_tax_registration.generic_status!='Approved By GM' and service_tax_registration.generic_status!='Authorized By Admin' and service_tax_registration.str_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_service_tax_registration_1 = $total_old_count_service_tax_registration_test1 - $total_old_count_service_tax_registration_test2;

$total_old_count_service_tax_registration = $total_old_count_service_tax_registration_1 + mysql_num_rows(mysql_query("select * from service_tax_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
/////////////////////////////////////////////end service tax register ////////////////////////////////////

/////////////////////////////////////////////service tax cancellation ////////////////////////////////////

$total_old_count_service_tax_cancellation_test1 = mysql_num_rows(mysql_query("select * from service_tax_cancellation,task_master where service_tax_cancellation.stc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_service_tax_cancellation_test2 = mysql_num_rows(mysql_query("select * from service_tax_cancellation,task_master where service_tax_cancellation.generic_status!='Approved By GM' and service_tax_cancellation.generic_status!='Authorized By Admin' and service_tax_cancellation.stc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_service_tax_cancellation_1 = $total_old_count_service_tax_cancellation_test1 - $total_old_count_service_tax_cancellation_test2;

$total_old_count_service_tax_cancellation = $total_old_count_service_tax_cancellation_1 + mysql_num_rows(mysql_query("select * from service_tax_cancellation where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
/////////////////////////////////////////////end service tax cancellation ////////////////////////////////////

/////////////////////////////////////////////service tax return ////////////////////////////////////

$total_old_count_service_tax_return_test1 = mysql_num_rows(mysql_query("select * from service_tax_return,task_master where service_tax_return.str_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_service_tax_return_test2 = mysql_num_rows(mysql_query("select * from service_tax_return,task_master where service_tax_return.generic_status!='Approved By GM' and service_tax_return.generic_status!='Authorized By Admin' and service_tax_return.str_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_service_tax_return_1 = $total_old_count_service_tax_return_test1 - $total_old_count_service_tax_return_test2;

$total_old_count_service_tax_return = $total_old_count_service_tax_return_1 + mysql_num_rows(mysql_query("select * from service_tax_return where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
/////////////////////////////////////////////end service tax return ////////////////////////////////////

/////////////////////////////////////////////e tds filling /////////////////////////////////////////
$total_old_count_e_tds_filing_test1 = mysql_num_rows(mysql_query("select * from e_tds_filing,task_master where e_tds_filing.etf_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_e_tds_filing_test2 = mysql_num_rows(mysql_query("select * from e_tds_filing,task_master where e_tds_filing.generic_status!='Approved By GM' and e_tds_filing.generic_status!='Authorized By Admin' and e_tds_filing.etf_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_e_tds_filing_1 = $total_old_count_e_tds_filing_test1 - $total_old_count_e_tds_filing_test2;

$total_old_count_e_tds_filing = $total_old_count_e_tds_filing_1 + mysql_num_rows(mysql_query("select * from e_tds_filing where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
/////////////////////////////////////////////end e tds filling ////////////////////////////////////

/////////////////////////////////////////////profession tax regsiter ////////////////////////////////////
$total_old_count_profession_tax_registration_test1 = mysql_num_rows(mysql_query("select * from profession_tax_registration,task_master where profession_tax_registration.ptr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_profession_tax_registration_test2 = mysql_num_rows(mysql_query("select * from profession_tax_registration,task_master where profession_tax_registration.generic_status!='Approved By GM' and profession_tax_registration.generic_status!='Authorized By Admin' and profession_tax_registration.ptr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_profession_tax_registration_1 = $total_old_count_profession_tax_registration_test1 - $total_old_count_profession_tax_registration_test2;

$total_old_count_profession_tax_registration = $total_old_count_profession_tax_registration_1 + mysql_num_rows(mysql_query("select * from profession_tax_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
/////////////////////////////////////////////profession tax regsiter ////////////////////////////////////

//////////////////////////////////////////////profession tax assessment/////////////////////////////

$total_old_count_profession_tax_assessment_test1 = mysql_num_rows(mysql_query("select * from profession_tax_assessment,task_master where profession_tax_assessment.pta_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_profession_tax_assessment_test2 = mysql_num_rows(mysql_query("select * from profession_tax_assessment,task_master where profession_tax_assessment.generic_status!='Approved By GM' and profession_tax_assessment.generic_status!='Authorized By Admin' and profession_tax_assessment.pta_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_profession_tax_assessment_1 = $total_old_count_profession_tax_assessment_test1 - $total_old_count_profession_tax_assessment_test2;

$total_old_count_profession_tax_assessment = $total_old_count_profession_tax_assessment_1 + mysql_num_rows(mysql_query("select * from profession_tax_assessment where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));

//////////////////////////////////////////////end profession tax assessment/////////////////////////////
///////////////////////////////////////profession_tax_cancellation/////////////////////////////////////
$total_old_count_profession_tax_cancellation_test1 = mysql_num_rows(mysql_query("select * from profession_tax_cancellation,task_master where profession_tax_cancellation.ptc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_profession_tax_cancellation_test2 = mysql_num_rows(mysql_query("select * from profession_tax_cancellation,task_master where profession_tax_cancellation.generic_status!='Approved By GM' and profession_tax_cancellation.generic_status!='Authorized By Admin' and profession_tax_cancellation.ptc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_profession_tax_cancellation_1 = $total_old_count_profession_tax_cancellation_test1 - $total_old_count_profession_tax_cancellation_test2;

$total_old_count_profession_tax_cancellation = $total_old_count_profession_tax_cancellation_1 + mysql_num_rows(mysql_query("select * from profession_tax_cancellation where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
///////////////////////////////////////////end profession_tax_cancellation/////////////////////////////////////////////////////


/////////////////////////////////////////partnership_reg//////////////////////////////////////////////////////
$total_old_count_partnership_reg_test1 = mysql_num_rows(mysql_query("select * from partnership_reg,task_master where partnership_reg.pr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and task_master.task_id_from_tasks='19'"));

$total_old_count_partnership_reg_test2 = mysql_num_rows(mysql_query("select * from partnership_reg,task_master where partnership_reg.generic_status!='Approved By GM' and partnership_reg.generic_status!='Authorized By Admin' and partnership_reg.pr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and task_master.task_id_from_tasks='19'"));

$total_old_count_partnership_reg_1 = $total_old_count_partnership_reg_test1 - $total_old_count_partnership_reg_test2;

$total_old_count_partnership_reg = $total_old_count_partnership_reg_1 + mysql_num_rows(mysql_query("select * from partnership_reg where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
//////////////////////////////////////////end partnership_reg////////////////////////////////////////////

/////////////////////////////////////////////////////partnership_amendment/////////////////////////////////////
$total_old_count_partnership_amendment_test1 = mysql_num_rows(mysql_query("select * from partnership_amendment,task_master where partnership_amendment.pa_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_partnership_amendment_test2 = mysql_num_rows(mysql_query("select * from partnership_amendment,task_master where partnership_amendment.generic_status!='Approved By GM' and partnership_amendment.generic_status!='Authorized By Admin' and partnership_amendment.pa_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_partnership_amendment_1 = $total_old_count_partnership_amendment_test1 - $total_old_count_partnership_amendment_test2;

$total_old_count_partnership_amendment = $total_old_count_partnership_amendment_1 + mysql_num_rows(mysql_query("select * from partnership_amendment where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////////end partnership_amendment////////////////////////////////////////////

////////////////////////////////////////////////////////partnership_dissolution/////////////////////////////////
$total_old_count_partnership_dissolution_test1 = mysql_num_rows(mysql_query("select * from partnership_dissolution,task_master where partnership_dissolution.pd_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_partnership_dissolution_test2 = mysql_num_rows(mysql_query("select * from partnership_dissolution,task_master where partnership_dissolution.generic_status!='Approved By GM' and partnership_dissolution.generic_status!='Authorized By Admin' and partnership_dissolution.pd_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_partnership_dissolution_1 = $total_old_count_partnership_dissolution_test1 - $total_old_count_partnership_dissolution_test2;

$total_old_count_partnership_dissolution = $total_old_count_partnership_dissolution_1 + mysql_num_rows(mysql_query("select * from partnership_dissolution where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////////// end partnership_dissolution/////////////////////////////////////////////

/////////////////////////////////////////////////////////////gift_deed////////////////////////////////////////
$total_old_count_gift_deed_test1 = mysql_num_rows(mysql_query("select * from gift_deed,task_master where gift_deed.gd_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_gift_deed_test2 = mysql_num_rows(mysql_query("select * from gift_deed,task_master where gift_deed.generic_status!='Approved By GM' and gift_deed.generic_status!='Authorized By Admin' and gift_deed.gd_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_gift_deed_1 = $total_old_count_gift_deed_test1 - $total_old_count_gift_deed_test2;

$total_old_count_gift_deed = $total_old_count_gift_deed_1 + mysql_num_rows(mysql_query("select * from gift_deed where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
///////////////////////////////////////////////////////// end gift_deed////////////////////////////////////////////////////////

/////////////////////////////////////////////////////////////will/////////////////////////////////////////
$total_old_count_will_test1 = mysql_num_rows(mysql_query("select * from will,task_master where will.will_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_will_test2 = mysql_num_rows(mysql_query("select * from will,task_master where will.generic_status!='Approved By GM' and will.generic_status!='Authorized By Admin' and will.will_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_will_1 = $total_old_count_will_test1 - $total_old_count_will_test2;

$total_old_count_will = $total_old_count_will_1 + mysql_num_rows(mysql_query("select * from will where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////// end will////////////////////////////////////////////////

/////////////////////////////////////////////////////////private_limited_company_regi///////////////////////////////////
$total_old_count_private_limited_company_regi_test1 = mysql_num_rows(mysql_query("select * from private_limited_company_regi,task_master where private_limited_company_regi.plcr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_private_limited_company_regi_test2 = mysql_num_rows(mysql_query("select * from private_limited_company_regi,task_master where private_limited_company_regi.generic_status!='Approved By GM' and private_limited_company_regi.generic_status!='Authorized By Admin' and private_limited_company_regi.plcr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_private_limited_company_regi_1 = $total_old_count_private_limited_company_regi_test1 - $total_old_count_private_limited_company_regi_test2;

$total_old_count_private_limited_company_regi = $total_old_count_private_limited_company_regi_1 + mysql_num_rows(mysql_query("select * from private_limited_company_regi where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
//////////////////////////////////////// end private_limited_company_regi////////////////////////////////////////////////////

///////////////////////////////////////////////digital_signature////////////////////////////////////////////////////////////////////
$total_old_count_digital_signature_test1 = mysql_num_rows(mysql_query("select * from digital_signature,task_master where digital_signature.ds_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_digital_signature_test2 = mysql_num_rows(mysql_query("select * from digital_signature,task_master where digital_signature.generic_status!='Approved By GM' and digital_signature.generic_status!='Authorized By Admin' and digital_signature.ds_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_digital_signature_1 = $total_old_count_digital_signature_test1 - $total_old_count_digital_signature_test2;

$total_old_count_digital_signature = $total_old_count_digital_signature_1 + mysql_num_rows(mysql_query("select * from digital_signature where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
/////////////////////////////////////// end digital_signature/////////////////////////////////////////////////////////////////////////

/////////////////////////////////////////////////////shop_act_registration/////////////////////////////////////////////////
$total_old_count_shop_act_registration_test1 = mysql_num_rows(mysql_query("select * from shop_act_registration,task_master where shop_act_registration.sar_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_shop_act_registration_test2 = mysql_num_rows(mysql_query("select * from shop_act_registration,task_master where shop_act_registration.generic_status!='Approved By GM' and shop_act_registration.generic_status!='Authorized By Admin' and shop_act_registration.sar_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_shop_act_registration_1 = $total_old_count_shop_act_registration_test1 - $total_old_count_shop_act_registration_test2;

$total_old_count_shop_act_registration = $total_old_count_shop_act_registration_1 + mysql_num_rows(mysql_query("select * from shop_act_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
///////////////////////////////////////////////end shop_act_registration//////////////////////////////////////////////////

///////////////////////////////////////////////shop_act_renewal///////////////////////////////////////////////////
$total_old_count_shop_act_renewal_test1 = mysql_num_rows(mysql_query("select * from shop_act_renewal,task_master where shop_act_renewal.pr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_shop_act_renewal_test2 = mysql_num_rows(mysql_query("select * from shop_act_renewal,task_master where shop_act_renewal.generic_status!='Approved By GM' and shop_act_renewal.generic_status!='Authorized By Admin' and shop_act_renewal.pr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_shop_act_renewal_1 = $total_old_count_shop_act_renewal_test1 - $total_old_count_shop_act_renewal_test2;

$total_old_count_shop_act_renewal = $total_old_count_shop_act_renewal_1 + mysql_num_rows(mysql_query("select * from shop_act_renewal where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
//////////////////////////////////end shop_act_renewal////////////////////////////////////////////////////////////////

///////////////////////////////////////shop_act_cancellation////////////////////////////////////////////////////////
$total_old_count_shop_act_cancellation_test1 = mysql_num_rows(mysql_query("select * from shop_act_cancellation,task_master where shop_act_cancellation.sac_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_shop_act_cancellation_test2 = mysql_num_rows(mysql_query("select * from shop_act_cancellation,task_master where shop_act_cancellation.generic_status!='Approved By GM' and shop_act_cancellation.generic_status!='Authorized By Admin' and shop_act_cancellation.sac_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_shop_act_cancellation_1 = $total_old_count_shop_act_cancellation_test1 - $total_old_count_shop_act_cancellation_test2;

$total_old_count_shop_act_cancellation = $total_old_count_shop_act_cancellation_1 + mysql_num_rows(mysql_query("select * from shop_act_cancellation where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
///////////////////////////////////////////////////end shop_act_cancellation////////////////////////////////////////////////

///////////////////////////////////////////////////pan_register/////////////////////////////////////////////////////////////
$total_old_count_pan_register_test1 = mysql_num_rows(mysql_query("select * from pan_register,task_master where pan_register.pr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and task_master.task_id_from_tasks='30'"));

$total_old_count_pan_register_test2 = mysql_num_rows(mysql_query("select * from pan_register,task_master where pan_register.generic_status!='Approved By GM' and pan_register.generic_status!='Authorized By Admin' and pan_register.pr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and task_master.task_id_from_tasks='30'"));

$total_old_count_pan_register_1 = $total_old_count_pan_register_test1 - $total_old_count_pan_register_test2;

$total_old_count_pan_register = $total_old_count_pan_register_1 + mysql_num_rows(mysql_query("select * from pan_register where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////////end pan_register//////////////////////////////////////////////////////

/////////////////////////////////////////////////////////tan_register////////////////////////////////////////
$total_old_count_tan_register_test1 = mysql_num_rows(mysql_query("select * from tan_register,task_master where tan_register.tr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_tan_register_test2 = mysql_num_rows(mysql_query("select * from tan_register,task_master where tan_register.generic_status!='Approved By GM' and tan_register.generic_status!='Authorized By Admin' and tan_register.tr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_tan_register_1 = $total_old_count_tan_register_test1 - $total_old_count_tan_register_test2;

$total_old_count_tan_register = $total_old_count_tan_register_1 + mysql_num_rows(mysql_query("select * from tan_register where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
/////////////////////////////////////////////////////end tan_register/////////////////////////////////////////////

//////////////////////////////////////////////////pan_duplicate_reprint/////////////////////////////////////////////
$total_old_count_pan_duplicate_reprint_test1 = mysql_num_rows(mysql_query("select * from pan_duplicate_reprint,task_master where pan_duplicate_reprint.pr_d_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_pan_duplicate_reprint_test2 = mysql_num_rows(mysql_query("select * from pan_duplicate_reprint,task_master where pan_duplicate_reprint.generic_status!='Approved By GM' and pan_duplicate_reprint.generic_status!='Authorized By Admin' and pan_duplicate_reprint.pr_d_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_pan_duplicate_reprint_1 = $total_old_count_pan_duplicate_reprint_test1 - $total_old_count_pan_duplicate_reprint_test2;

$total_old_count_pan_duplicate_reprint = $total_old_count_pan_duplicate_reprint_1 + mysql_num_rows(mysql_query("select * from pan_duplicate_reprint where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
/////////////////////////////////////////////end pan_duplicate_reprint/////////////////////////////////////////////////

///////////////////////////////////////////////////////////tantative_project_balance_sheet///////////////////////////////////
$total_old_count_tantative_project_balance_sheet_test1 = mysql_num_rows(mysql_query("select * from tantative_project_balance_sheet,task_master where tantative_project_balance_sheet.tpbs_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_tantative_project_balance_sheet_test2 = mysql_num_rows(mysql_query("select * from tantative_project_balance_sheet,task_master where tantative_project_balance_sheet.generic_status!='Approved By GM' and tantative_project_balance_sheet.generic_status!='Authorized By Admin' and tantative_project_balance_sheet.tpbs_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_tantative_project_balance_sheet_1 = $total_old_count_tantative_project_balance_sheet_test1 - $total_old_count_tantative_project_balance_sheet_test2;

$total_old_count_tantative_project_balance_sheet = $total_old_count_tantative_project_balance_sheet_1 + mysql_num_rows(mysql_query("select * from tantative_project_balance_sheet where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////////end tantative_project_balance_sheet////////////////////////////////////////

////////////////////////////////////////////////////////ssi_registration///////////////////////////////////////////////
$total_old_count_ssi_registration_test1 = mysql_num_rows(mysql_query("select * from ssi_registration,task_master where ssi_registration.ssir_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_ssi_registration_test2 = mysql_num_rows(mysql_query("select * from ssi_registration,task_master where ssi_registration.generic_status!='Approved By GM' and ssi_registration.generic_status!='Authorized By Admin' and ssi_registration.ssir_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_ssi_registration_1 = $total_old_count_ssi_registration_test1 - $total_old_count_ssi_registration_test2;

$total_old_count_ssi_registration = $total_old_count_ssi_registration_1 + mysql_num_rows(mysql_query("select * from ssi_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
/////////////////////////////////////////////////////end ssi_registration/////////////////////////////////////////////////

///////////////////////////////////////////////////////////////ssi_cancellation//////////////////////////////////////////////////
$total_old_count_ssi_cancellation_test1 = mysql_num_rows(mysql_query("select * from ssi_cancellation,task_master where ssi_cancellation.ssic_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_ssi_cancellation_test2 = mysql_num_rows(mysql_query("select * from ssi_cancellation,task_master where ssi_cancellation.generic_status!='Approved By GM' and ssi_cancellation.generic_status!='Authorized By Admin' and ssi_cancellation.ssic_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_ssi_cancellation_1 = $total_old_count_ssi_cancellation_test1 - $total_old_count_ssi_cancellation_test2;

$total_old_count_ssi_cancellation = $total_old_count_ssi_cancellation_1 + mysql_num_rows(mysql_query("select * from ssi_cancellation where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////////////////end ssi_cancellation/////////////////////////////////////////////////////

/////////////////////////////////////////////////////////////excise_registration///////////////////////////////////////////////////////
$total_old_count_excise_registration_test1 = mysql_num_rows(mysql_query("select * from excise_registration,task_master where excise_registration.er_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_excise_registration_test2 = mysql_num_rows(mysql_query("select * from excise_registration,task_master where excise_registration.generic_status!='Approved By GM' and excise_registration.generic_status!='Authorized By Admin' and excise_registration.er_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_excise_registration_1 = $total_old_count_excise_registration_test1 - $total_old_count_excise_registration_test2;

$total_old_count_excise_registration = $total_old_count_excise_registration_1 + mysql_num_rows(mysql_query("select * from excise_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
///////////////////////////////////////////////////////////end excise_registration///////////////////////////////////////////////////

//////////////////////////////////////////////////////////////import_export_code_registration///////////////////////////////////////////
$total_old_count_import_export_code_registration_test1 = mysql_num_rows(mysql_query("select * from import_export_code_registration,task_master where import_export_code_registration.str_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_import_export_code_registration_test2 = mysql_num_rows(mysql_query("select * from import_export_code_registration,task_master where import_export_code_registration.generic_status!='Approved By GM' and import_export_code_registration.generic_status!='Authorized By Admin' and import_export_code_registration.str_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_import_export_code_registration_1 = $total_old_count_import_export_code_registration_test1 - $total_old_count_import_export_code_registration_test2;

$total_old_count_import_export_code_registration = $total_old_count_import_export_code_registration_1 + mysql_num_rows(mysql_query("select * from import_export_code_registration where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
///////////////////////////////////////////////////////////////end import_export_code_registration///////////////////////////////////////////

/////////////////////////////////////////////////////////////////project_report/////////////////////////////////////////////////////////
$total_old_count_project_report_test1 = mysql_num_rows(mysql_query("select * from project_report,task_master where project_report.pcr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_project_report_test2 = mysql_num_rows(mysql_query("select * from project_report,task_master where project_report.generic_status!='Approved By GM' and project_report.generic_status!='Authorized By Admin' and project_report.pcr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_project_report_1 = $total_old_count_project_report_test1 - $total_old_count_project_report_test2;

$total_old_count_project_report = $total_old_count_project_report_1 + mysql_num_rows(mysql_query("select * from project_report where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
//////////////////////////////////////////////////////////////////end project_report/////////////////////////////////////////////////////

/////////////////////////////////////////////////////////////////////itr_salary//////////////////////////////////////////////////////////////
$total_old_count_itr_salary_test1 = mysql_num_rows(mysql_query("select * from itr_salary,task_master where itr_salary.itr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and  task_master.task_id_from_tasks='40'"));

$total_old_count_itr_salary_test2 = mysql_num_rows(mysql_query("select * from itr_salary,task_master where itr_salary.generic_status!='Approved By GM' and itr_salary.generic_status!='Authorized By Admin' and itr_salary.itr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and task_master.input_type='Form' and task_master.task_id_from_tasks='40'"));

$total_old_count_itr_salary_1 = $total_old_count_itr_salary_test1 - $total_old_count_itr_salary_test2;

$total_old_count_itr_salary = $total_old_count_itr_salary_1 + mysql_num_rows(mysql_query("select * from itr_salary where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
//////////////////////////////////////////////////////////////////end itr_salary//////////////////////////////////////////////////////////////

//////////////////////////////////////////////////////////////////itr_business////////////////////////////////////////////////////////////////
$total_old_count_itr_business_test1 = mysql_num_rows(mysql_query("select * from itr_business,task_master where itr_business.itr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and  task_master.task_id_from_tasks='41'"));

$total_old_count_itr_business_test2 = mysql_num_rows(mysql_query("select * from itr_business,task_master where itr_business.generic_status!='Approved By GM' and itr_business.generic_status!='Authorized By Admin' and itr_business.itr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and  task_master.task_id_from_tasks='41'"));

$total_old_count_itr_business_1 = $total_old_count_itr_business_test1 - $total_old_count_itr_business_test2;

$total_old_count_itr_business = $total_old_count_itr_business_1 + mysql_num_rows(mysql_query("select * from itr_business where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
//////////////////////////////////////////////////////////end itr_business/////////////////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////itr_co_operative///////////////////////////////////////////////////
$total_old_count_itr_co_operative_test1 = mysql_num_rows(mysql_query("select * from itr_co_operative,task_master where itr_co_operative.itr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and  task_master.task_id_from_tasks='42'"));

$total_old_count_itr_co_operative_test2 = mysql_num_rows(mysql_query("select * from itr_co_operative,task_master where itr_co_operative.generic_status!='Approved By GM' and itr_co_operative.generic_status!='Authorized By Admin' and itr_co_operative.itr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'  and  task_master.task_id_from_tasks='42'"));

$total_old_count_itr_co_operative_1 = $total_old_count_itr_co_operative_test1 - $total_old_count_itr_co_operative_test2;

$total_old_count_itr_co_operative = $total_old_count_itr_co_operative_1 + mysql_num_rows(mysql_query("select * from itr_co_operative where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
///////////////////////////////////////////////////////////end itr_co_operative////////////////////////////////////////////////

/////////////////////////////////////////////////////////itr_company///////////////////////////////////////////////////
$total_old_count_itr_company_test1 = mysql_num_rows(mysql_query("select * from itr_company,task_master where itr_company.itr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and  task_master.task_id_from_tasks='43'"));

$total_old_count_itr_company_test2 = mysql_num_rows(mysql_query("select * from itr_company,task_master where itr_company.generic_status!='Approved By GM' and itr_company.generic_status!='Authorized By Admin' and itr_company.itr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and task_master.task_id_from_tasks='43'"));

$total_old_count_itr_company_1 = $total_old_count_itr_company_test1 - $total_old_count_itr_company_test2;

$total_old_count_itr_company = $total_old_count_itr_company_1 + mysql_num_rows(mysql_query("select * from itr_company where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
//////////////////////////////////////////////////////////end itr_company//////////////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////itr_trust///////////////////////////////////////////////////////////////////////
$total_old_count_itr_trust_test1 = mysql_num_rows(mysql_query("select * from itr_trust,task_master where itr_trust.itr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and  task_master.task_id_from_tasks='44'"));

$total_old_count_itr_trust_test2 = mysql_num_rows(mysql_query("select * from itr_trust,task_master where itr_trust.generic_status!='Approved By GM' and itr_trust.generic_status!='Authorized By Admin' and itr_trust.itr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and  task_master.task_id_from_tasks='44'"));

$total_old_count_itr_trust_1 = $total_old_count_itr_trust_test1 - $total_old_count_itr_trust_test2;

$total_old_count_itr_trust = $total_old_count_itr_trust_1 + mysql_num_rows(mysql_query("select * from itr_trust where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////////////end itr_trust//////////////////////////////////////////////////////////////////

//////////////////////////////////////////////////////////itr_tax_audit/////////////////////////////////////////////////////////////
$total_old_count_itr_tax_audit_test1 = mysql_num_rows(mysql_query("select * from itr_tax_audit,task_master where itr_tax_audit.itr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and  task_master.task_id_from_tasks='46'"));

$total_old_count_itr_tax_audit_test2 = mysql_num_rows(mysql_query("select * from itr_tax_audit,task_master where itr_tax_audit.generic_status!='Approved By GM' and itr_tax_audit.generic_status!='Authorized By Admin' and itr_tax_audit.itr_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and  task_master.task_id_from_tasks='46'"));

$total_old_count_itr_tax_audit_1 = $total_old_count_itr_tax_audit_test1 - $total_old_count_itr_tax_audit_test2;

$total_old_count_itr_tax_audit = $total_old_count_itr_tax_audit_1 + mysql_num_rows(mysql_query("select * from itr_tax_audit where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
///////////////////////////////////////////////////////end itr_tax_audit///////////////////////////////////////////////////////////

///////////////////////////////////////////////////////income_tax_assessment//////////////////////////////////////////////////////
$total_old_count_income_tax_assessment_test1 = mysql_num_rows(mysql_query("select * from income_tax_assessment,task_master where income_tax_assessment.ita = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_income_tax_assessment_test2 = mysql_num_rows(mysql_query("select * from income_tax_assessment,task_master where income_tax_assessment.generic_status!='Approved By GM' and income_tax_assessment.generic_status!='Authorized By Admin' and income_tax_assessment.ita = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'"));

$total_old_count_income_tax_assessment_1 = $total_old_count_income_tax_assessment_test1 - $total_old_count_income_tax_assessment_test2;

$total_old_count_income_tax_assessment = $total_old_count_income_tax_assessment_1 + mysql_num_rows(mysql_query("select * from income_tax_assessment where generic_status!='Approved By GM' and generic_status!='Authorized By Admin'"));
////////////////////////////////////////////////////////end income_tax_assessment//////////////////////////////////////////////

////////////////////////////////////////////////////////private_cmpy_various_form_used/////////////////////////////////////////
$total_old_count_form_32_test1 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 32'"));

$total_old_count_form_32_test2 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.generic_status!='Approved By GM' and private_cmpy_various_form_used.generic_status!='Authorized By Admin' and private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 32'"));

$total_old_count_form_32_1 = $total_old_count_form_32_test1 - $total_old_count_form_32_test2;

$total_old_count_form_32 = $total_old_count_form_32_1 + mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where generic_status!='Approved By GM' and generic_status!='Authorized By Admin' and roc_category='FORM 32'"));
//////////////////////////////////////////////////////////end private_cmpy_various_form_used////////////////////////////////////

/////////////////////////////////////////////////////private_cmpy_various_form_used//////////////////////////////
$total_old_count_company_closer_test1 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='COMPANY CLOSER'"));

$total_old_count_company_closer_test2 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.generic_status!='Approved By GM' and private_cmpy_various_form_used.generic_status!='Authorized By Admin' and private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='COMPANY CLOSER'"));

$total_old_count_company_closer_1 = $total_old_count_company_closer_test1 - $total_old_count_company_closer_test2;

$total_old_count_company_closer = $total_old_count_company_closer_1 + mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where generic_status!='Approved By GM' and generic_status!='Authorized By Admin' and roc_category='COMPANY CLOSER'"));
////////////////////////////////////////////////////end private_cmpy_various_form_used//////////////////////////

//////////////////////////////////////////////////////private_cmpy_various_form_used///////////////////
$total_old_count_form_8_test1 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 8'"));

$total_old_count_form_8_test2 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.generic_status!='Approved By GM' and private_cmpy_various_form_used.generic_status!='Authorized By Admin' and private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 8'"));

$total_old_count_form_8_1 = $total_old_count_form_8_test1 - $total_old_count_form_8_test2;

$total_old_count_form_8 = $total_old_count_form_8_1 + mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where generic_status!='Approved By GM' and generic_status!='Authorized By Admin' and roc_category='FORM 8'"));
////////////////////////////////////////////////////end private_cmpy_various_form_used/////////////////////////

//////////////////////////////////////////////////////private_cmpy_various_form_used///////////////////
$total_old_count_form_2_test1 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 2'"));

$total_old_count_form_2_test2 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.generic_status!='Approved By GM' and private_cmpy_various_form_used.generic_status!='Authorized By Admin' and private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 2'"));

$total_old_count_form_2_1 = $total_old_count_form_2_test1 - $total_old_count_form_2_test2;

$total_old_count_form_2 = $total_old_count_form_2_1 + mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where generic_status!='Approved By GM' and generic_status!='Authorized By Admin' and roc_category='FORM 2'"));
//////////////////////////////////////////////////end private_cmpy_various_form_used/////////////////////////

//////////////////////////////////////////////////////private_cmpy_various_form_used///////////////////
$total_old_count_form_5_test1 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 5'"));

$total_old_count_form_5_test2 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.generic_status!='Approved By GM' and private_cmpy_various_form_used.generic_status!='Authorized By Admin' and private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 5'"));

$total_old_count_form_5_1 = $total_old_count_form_5_test1 - $total_old_count_form_5_test2;

$total_old_count_form_5 = $total_old_count_form_5_1 + mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where generic_status!='Approved By GM' and generic_status!='Authorized By Admin' and roc_category='FORM 5'"));
//////////////////////////////////////////////////end private_cmpy_various_form_used/////////////////////////

//////////////////////////////////////////////////private_cmpy_various_form_used///////////////////
$total_old_count_form_18_test1 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 18'"));

$total_old_count_form_18_test2 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.generic_status!='Approved By GM' and private_cmpy_various_form_used.generic_status!='Authorized By Admin' and private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 18'"));

$total_old_count_form_18_1 = $total_old_count_form_18_test1 - $total_old_count_form_18_test2;

$total_old_count_form_18 = $total_old_count_form_18_1 + mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where generic_status!='Approved By GM' and generic_status!='Authorized By Admin' and roc_category='FORM 18'"));
//////////////////////////////////////////////////end private_cmpy_various_form_used/////////////////////////

//////////////////////////////////////////////////private_cmpy_various_form_used///////////////////
$total_old_count_form_1a_test1 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 1A'"));

$total_old_count_form_1a_test2 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.generic_status!='Approved By GM' and private_cmpy_various_form_used.generic_status!='Authorized By Admin' and private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 1A'"));

$total_old_count_form_1a_1 = $total_old_count_form_1a_test1 - $total_old_count_form_1a_test2;

$total_old_count_form_1a = $total_old_count_form_1a_1 + mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where generic_status!='Approved By GM' and generic_status!='Authorized By Admin' and roc_category='FORM 1A'"));
//////////////////////////////////////////////////end private_cmpy_various_form_used/////////////////////////

//////////////////////////////////////////////////private_cmpy_various_form_used///////////////////
$total_old_count_form_1b_test1 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'  and private_cmpy_various_form_used.roc_category='FORM 1B'"));

$total_old_count_form_1b_test2 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.generic_status!='Approved By GM' and private_cmpy_various_form_used.generic_status!='Authorized By Admin' and private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='FORM 1B'"));

$total_old_count_form_1b_1 = $total_old_count_form_1b_test1 - $total_old_count_form_1b_test2;

$total_old_count_form_1b = $total_old_count_form_1b_1 + mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where generic_status!='Approved By GM' and generic_status!='Authorized By Admin' and roc_category='FORM 1B'"));
//////////////////////////////////////////////////end private_cmpy_various_form_used/////////////////////////

//////////////////////////////////////////////////private_cmpy_various_form_used///////////////////
$total_old_count_din_1_test1 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='DIN 1'"));

$total_old_count_din_1_test2 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.generic_status!='Approved By GM' and private_cmpy_various_form_used.generic_status!='Authorized By Admin' and private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='DIN 1'"));

$total_old_count_din_1_1 = $total_old_count_din_1_test1 - $total_old_count_din_1_test2;

$total_old_count_din_1 = $total_old_count_din_1_1 + mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where generic_status!='Approved By GM' and generic_status!='Authorized By Admin' and roc_category='DIN 1'"));
//////////////////////////////////////////////////end private_cmpy_various_form_used/////////////////////////

//////////////////////////////////////////////////private_cmpy_various_form_used///////////////////
$total_old_count_din_4_test1 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form' and private_cmpy_various_form_used.roc_category='DIN 4'"));

$total_old_count_din_4_test2 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used,task_master where private_cmpy_various_form_used.generic_status!='Approved By GM' and private_cmpy_various_form_used.generic_status!='Authorized By Admin' and private_cmpy_various_form_used.fcroc_no = task_master.input_type_id and task_master.generic_status='' and task_master.task_status!='Deleted' and task_master.task_status!='Cancelled' and task_master.input_type='Form'  and private_cmpy_various_form_used.roc_category='DIN 4'"));

$total_old_count_din_4_1 = $total_old_count_din_4_test1 - $total_old_count_din_4_test2;

$total_old_count_din_4 = $total_old_count_din_4_1 + mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where generic_status!='Approved By GM' and generic_status!='Authorized By Admin' and roc_category='DIN 4'"));
//////////////////////////////////////////////////end private_cmpy_various_form_used/////////////////////////
////////////////////////////////////////////////////////////////////end/////////////////////////////////////////////////////////////////////////////

$total_old_count_tax_payment_register ='Old tax payment register - '.$total_old_count_tax_payment_register;
$total_old_count_rectification ='Old rectification - '.$total_old_count_rectification;
$total_old_count_vat_cst_registration ='Old vat cst registration - '.$total_old_count_vat_cst_registration;
$total_old_count_vat_cst_address_change ='Old vat cst address change - '.$total_old_count_vat_cst_address_change;
$total_old_count_vat_cst_cancellation ='Old vat cst cancellation - '.$total_old_count_vat_cst_cancellation;
$total_old_count_vat_cst_clearence_certificate ='Old vat cst clearence certificate - '.$total_old_count_vat_cst_clearence_certificate;
$total_old_count_vat_assessment ='Old vat assessment - '.$total_old_count_vat_assessment;
$total_old_count_c_form_register ='Old c form register - '.$total_old_count_c_form_register;
$total_old_count_luxury_tax_registration ='Old luxury tax registration - '.$total_old_count_luxury_tax_registration;
$total_old_count_chitfund_registration ='Old chitfund registration - '.$total_old_count_chitfund_registration;
$total_old_count_service_tax_registration ='Old service tax registration - '.$total_old_count_service_tax_registration;
$total_old_count_service_tax_cancellation ='Old service tax cancellation - '.$total_old_count_service_tax_cancellation;
$total_old_count_service_tax_return ='Old service tax return - '.$total_old_count_service_tax_return;
$total_old_count_e_tds_filing ='Old e tds filing - '.$total_old_count_e_tds_filing;
$total_old_count_profession_tax_registration ='Old profession tax registration - '.$total_old_count_profession_tax_registration;
$total_old_count_profession_tax_assessment ='Old profession tax assessment - '.$total_old_count_profession_tax_assessment;
$total_old_count_profession_tax_cancellation ='Old profession tax cancellation - '.$total_old_count_profession_tax_cancellation;
$total_old_count_partnership_reg ='Old partnership reg - '.$total_old_count_partnership_reg;
$total_old_count_partnership_amendment ='Old partnership amendment - '.$total_old_count_partnership_amendment;
$total_old_count_partnership_dissolution ='Old partnership dissolution - '.$total_old_count_partnership_dissolution;
$total_old_count_gift_deed ='Old gift deed - '.$total_old_count_gift_deed;
$total_old_count_will ='Old will - '.$total_old_count_will;
$total_old_count_private_limited_company_regi ='Old private limited company regi - '.$total_old_count_private_limited_company_regi;
$total_old_count_digital_signature ='Old digital signature - '.$total_old_count_digital_signature;
$total_old_count_shop_act_registration ='Old shop act registration - '.$total_old_count_shop_act_registration;
$total_old_count_shop_act_renewal ='Old shop act renewal - '.$total_old_count_shop_act_renewal;
$total_old_count_shop_act_cancellation ='Old shop act cancellation - '.$total_old_count_shop_act_cancellation;
$total_old_count_pan_register ='Old pan register - '.$total_old_count_pan_register;
$total_old_count_tan_register ='Old tan register - '.$total_old_count_tan_register;
$total_old_count_pan_duplicate_reprint ='Old pan duplicate reprint - '.$total_old_count_pan_duplicate_reprint;
$total_old_count_tantative_project_balance_sheet ='Old tantative project balance sheet - '.$total_old_count_tantative_project_balance_sheet;
$total_old_count_ssi_registration ='Old ssi registration - '.$total_old_count_ssi_registration;
$total_old_count_ssi_cancellation ='Old ssi cancellation - '.$total_old_count_ssi_cancellation;
$total_old_count_excise_registration ='Old excise registration - '.$total_old_count_excise_registration;
$total_old_count_import_export_code_registration ='Old import export code registration - '.$total_old_count_import_export_code_registration;
$total_old_count_project_report ='Old project report - '.$total_old_count_project_report;
$total_old_count_itr_salary ='Old itr salary - '.$total_old_count_itr_salary;
$total_old_count_itr_business ='Old itr business - '.$total_old_count_itr_business;
$total_old_count_itr_co_operative ='Old itr co operative - '.$total_old_count_itr_co_operative;
$total_old_count_itr_company ='Old itr company - '.$total_old_count_itr_company;
$total_old_count_itr_trust ='Old itr trust - '.$total_old_count_itr_trust;
$total_old_count_itr_tax_audit ='Old itr tax audit - '.$total_old_count_itr_tax_audit;
$total_old_count_income_tax_assessment ='Old income tax assessment - '.$total_old_count_income_tax_assessment;
$total_old_count_form_32 ='Old FORM 32 - '.$total_old_count_form_32;
$total_old_count_company_closer ='Old COMPANY CLOSER - '.$total_old_count_company_closer;
$total_old_count_form_8 ='Old FORM 8 - '.$total_old_count_form_8;
$total_old_count_form_2 ='Old FORM 2 - '.$total_old_count_form_2;
$total_old_count_form_5 ='Old FORM 5 - '.$total_old_count_form_5;
$total_old_count_form_18 ='Old FORM 18 - '.$total_old_count_form_18;
$total_old_count_form_1b ='Old FORM 1B - '.$total_old_count_form_1b;
$total_old_count_din_1 ='Old DIN 1 - '.$total_old_count_din_1;
$total_old_count_form_1a ='Old FORM 1A - '.$total_old_count_form_1a;
$total_old_count_din_4 ='Old DIN 4 - '.$total_old_count_din_4;


array_push($array_old_db_counts,$total_old_count_tax_payment_register);
array_push($array_old_db_counts,$total_old_count_rectification);
array_push($array_old_db_counts,$total_old_count_vat_cst_registration);
array_push($array_old_db_counts,$total_old_count_vat_cst_address_change);
array_push($array_old_db_counts,$total_old_count_vat_cst_cancellation);
array_push($array_old_db_counts,$total_old_count_vat_cst_clearence_certificate);
array_push($array_old_db_counts,$total_old_count_vat_assessment);
array_push($array_old_db_counts,$total_old_count_c_form_register);
array_push($array_old_db_counts,$total_old_count_luxury_tax_registration);
array_push($array_old_db_counts,$total_old_count_chitfund_registration);
array_push($array_old_db_counts,$total_old_count_service_tax_registration);
array_push($array_old_db_counts,$total_old_count_service_tax_cancellation);
array_push($array_old_db_counts,$total_old_count_service_tax_return);
array_push($array_old_db_counts,$total_old_count_e_tds_filing);
array_push($array_old_db_counts,$total_old_count_profession_tax_registration);
array_push($array_old_db_counts,$total_old_count_profession_tax_assessment);
array_push($array_old_db_counts,$total_old_count_profession_tax_cancellation);
array_push($array_old_db_counts,$total_old_count_partnership_reg);
array_push($array_old_db_counts,$total_old_count_partnership_amendment);
array_push($array_old_db_counts,$total_old_count_partnership_dissolution);
array_push($array_old_db_counts,$total_old_count_gift_deed);
array_push($array_old_db_counts,$total_old_count_will);
array_push($array_old_db_counts,$total_old_count_private_limited_company_regi);
array_push($array_old_db_counts,$total_old_count_digital_signature);
array_push($array_old_db_counts,$total_old_count_shop_act_registration);
array_push($array_old_db_counts,$total_old_count_shop_act_renewal);
array_push($array_old_db_counts,$total_old_count_shop_act_cancellation);
array_push($array_old_db_counts,$total_old_count_pan_register);
array_push($array_old_db_counts,$total_old_count_tan_register);
array_push($array_old_db_counts,$total_old_count_pan_duplicate_reprint);
array_push($array_old_db_counts,$total_old_count_tantative_project_balance_sheet);
array_push($array_old_db_counts,$total_old_count_ssi_registration);
array_push($array_old_db_counts,$total_old_count_ssi_cancellation);
array_push($array_old_db_counts,$total_old_count_excise_registration);
array_push($array_old_db_counts,$total_old_count_import_export_code_registration);
array_push($array_old_db_counts,$total_old_count_project_report);
array_push($array_old_db_counts,$total_old_count_itr_salary);
array_push($array_old_db_counts,$total_old_count_itr_business);
array_push($array_old_db_counts,$total_old_count_itr_co_operative);
array_push($array_old_db_counts,$total_old_count_itr_company);
array_push($array_old_db_counts,$total_old_count_itr_trust);
array_push($array_old_db_counts,$total_old_count_itr_tax_audit);
array_push($array_old_db_counts,$total_old_count_income_tax_assessment);
array_push($array_old_db_counts,$total_old_count_form_32);
array_push($array_old_db_counts,$total_old_count_company_closer);
array_push($array_old_db_counts,$total_old_count_form_8);
array_push($array_old_db_counts,$total_old_count_form_2);
array_push($array_old_db_counts,$total_old_count_form_5);
array_push($array_old_db_counts,$total_old_count_form_18);
array_push($array_old_db_counts,$total_old_count_form_1b);
array_push($array_old_db_counts,$total_old_count_din_1);
array_push($array_old_db_counts,$total_old_count_form_1a);
array_push($array_old_db_counts,$total_old_count_din_4);




//$new_db = "client_token_appdb_30jan2014";
$new_db = $_SESSION['to_database'];

mysql_select_db($new_db) or die("Error in selecting database");
$total_count_new_task = mysql_num_rows(mysql_query("select * from task_master where generic_status = '' and task_status!='Deleted' and task_status!='Cancelled'"));
$total_count_new_task = 'New Tasks - '.$total_count_new_task;
array_push($array_new_db_counts,$total_count_new_task);


$total_count_new_client_token = mysql_num_rows(mysql_query("select * from client_info"));
$total_count_new_client_token = 'New Client Token - '.$total_count_new_client_token;
array_push($array_new_db_counts,$total_count_new_client_token);


$total_count_new_memo = mysql_num_rows(mysql_query("select * from memo_details where status='Created' or status='Seen' or status='Memo Task Done'"));
$total_count_new_memo = 'New Memo - '.$total_count_new_memo;
array_push($array_new_db_counts,$total_count_new_memo);

$total_count_new_scheduler = mysql_num_rows(mysql_query("select * from schedule_master"));
$total_count_new_scheduler = 'New Schedule - '.$total_count_new_scheduler;
array_push($array_new_db_counts,$total_count_new_scheduler);

$total_count_new_notice = mysql_num_rows(mysql_query("select * from notice_master"));
$total_count_new_notice = 'New Notice - '.$total_count_new_notice;
array_push($array_new_db_counts,$total_count_new_notice);

$total_count_new_courier = mysql_num_rows(mysql_query("select * from courier_details where status='Created' or status='Accepted' or status='Dispatched' or status='Checked'"));
$total_count_new_courier = 'New Courier Outward - '.$total_count_new_courier;
array_push($array_new_db_counts,$total_count_new_courier);

$total_count_new_petty_cash = mysql_num_rows(mysql_query("select * from petty_cash_cum_daily_recovery_register"));
$total_count_new_petty_cash = 'New Petty Cash - '.$total_count_new_petty_cash;
array_push($array_new_db_counts,$total_count_new_petty_cash);

$total_count_new_daily_recovery = mysql_num_rows(mysql_query("select * from daily_recovery_register"));
$total_count_new_daily_recovery = 'New Daily Recovery - '.$total_count_new_daily_recovery;
array_push($array_new_db_counts,$total_count_new_daily_recovery);

$total_count_new_file_stock = mysql_num_rows(mysql_query("select * from ward_stock"));
$total_count_new_file_stock = 'New File Stock - '.$total_count_new_file_stock;
array_push($array_new_db_counts,$total_count_new_file_stock);

$total_new_count_tax_payment_register = mysql_num_rows(mysql_query("select * from tax_payment_register"));
$total_new_count_rectification = mysql_num_rows(mysql_query("select * from rectification"));
$total_new_count_vat_cst_registration = mysql_num_rows(mysql_query("select * from vat_cst_registration"));
$total_new_count_vat_cst_address_change = mysql_num_rows(mysql_query("select * from vat_cst_address_change"));
$total_new_count_vat_cst_cancellation = mysql_num_rows(mysql_query("select * from vat_cst_cancellation"));
$total_new_count_vat_cst_clearence_certificate = mysql_num_rows(mysql_query("select * from vat_cst_clearence_certificate"));
$total_new_count_vat_assessment = mysql_num_rows(mysql_query("select * from vat_assessment"));
$total_new_count_c_form_register = mysql_num_rows(mysql_query("select * from c_form_register"));
$total_new_count_luxury_tax_registration = mysql_num_rows(mysql_query("select * from luxury_tax_registration"));
$total_new_count_chitfund_registration = mysql_num_rows(mysql_query("select * from chitfund_registration"));
$total_new_count_service_tax_registration = mysql_num_rows(mysql_query("select * from service_tax_registration"));
$total_new_count_service_tax_cancellation = mysql_num_rows(mysql_query("select * from service_tax_cancellation"));
$total_new_count_service_tax_return = mysql_num_rows(mysql_query("select * from service_tax_return"));
$total_new_count_e_tds_filing = mysql_num_rows(mysql_query("select * from e_tds_filing"));
$total_new_count_profession_tax_registration = mysql_num_rows(mysql_query("select * from profession_tax_registration"));
$total_new_count_profession_tax_assessment = mysql_num_rows(mysql_query("select * from profession_tax_assessment"));
$total_new_count_profession_tax_cancellation = mysql_num_rows(mysql_query("select * from profession_tax_cancellation"));
$total_new_count_partnership_reg = mysql_num_rows(mysql_query("select * from partnership_reg"));
$total_new_count_partnership_amendment = mysql_num_rows(mysql_query("select * from partnership_amendment"));
$total_new_count_partnership_dissolution = mysql_num_rows(mysql_query("select * from partnership_dissolution"));
$total_new_count_gift_deed = mysql_num_rows(mysql_query("select * from gift_deed"));
$total_new_count_will = mysql_num_rows(mysql_query("select * from will"));
$total_new_count_private_limited_company_regi = mysql_num_rows(mysql_query("select * from private_limited_company_regi"));
$total_new_count_digital_signature = mysql_num_rows(mysql_query("select * from digital_signature"));
$total_new_count_shop_act_registration = mysql_num_rows(mysql_query("select * from shop_act_registration"));
$total_new_count_shop_act_renewal = mysql_num_rows(mysql_query("select * from shop_act_renewal"));
$total_new_count_shop_act_cancellation = mysql_num_rows(mysql_query("select * from shop_act_cancellation"));
$total_new_count_pan_register = mysql_num_rows(mysql_query("select * from pan_register"));
$total_new_count_tan_register = mysql_num_rows(mysql_query("select * from tan_register"));
$total_new_count_pan_duplicate_reprint = mysql_num_rows(mysql_query("select * from pan_duplicate_reprint"));
$total_new_count_tantative_project_balance_sheet = mysql_num_rows(mysql_query("select * from tantative_project_balance_sheet"));
$total_new_count_ssi_registration = mysql_num_rows(mysql_query("select * from ssi_registration"));
$total_new_count_ssi_cancellation = mysql_num_rows(mysql_query("select * from ssi_cancellation"));
$total_new_count_excise_registration = mysql_num_rows(mysql_query("select * from excise_registration"));
$total_new_count_import_export_code_registration = mysql_num_rows(mysql_query("select * from import_export_code_registration"));
$total_new_count_project_report = mysql_num_rows(mysql_query("select * from project_report"));
$total_new_count_itr_salary = mysql_num_rows(mysql_query("select * from itr_salary"));
$total_new_count_itr_business = mysql_num_rows(mysql_query("select * from itr_business"));
$total_new_count_itr_co_operative = mysql_num_rows(mysql_query("select * from itr_co_operative"));
$total_new_count_itr_company = mysql_num_rows(mysql_query("select * from itr_company"));
$total_new_count_itr_trust = mysql_num_rows(mysql_query("select * from itr_trust"));
$total_new_count_itr_tax_audit = mysql_num_rows(mysql_query("select * from itr_tax_audit"));
$total_new_count_income_tax_assessment = mysql_num_rows(mysql_query("select * from income_tax_assessment"));

$total_new_count_form_32 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where roc_category='FORM 32'"));
$total_new_count_company_closer = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where roc_category='COMPANY CLOSER'"));
$total_new_count_form_8 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where roc_category='FORM 8'"));
$total_new_count_form_2 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where roc_category='FORM 2'"));
$total_new_count_form_5 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where roc_category='FORM 5'"));
$total_new_count_form_18 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where roc_category='FORM 18'"));
$total_new_count_form_1a = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where roc_category='FORM 1A'"));
$total_new_count_form_1b = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where roc_category='FORM 1B'"));
$total_new_count_din_1 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where roc_category='DIN 1'"));
$total_new_count_din_4 = mysql_num_rows(mysql_query("select * from private_cmpy_various_form_used where roc_category='DIN 4'"));


$total_new_count_tax_payment_register ='New tax payment register - '.$total_new_count_tax_payment_register;
$total_new_count_rectification ='New rectification - '.$total_new_count_rectification;
$total_new_count_vat_cst_registration ='New vat cst registration - '.$total_new_count_vat_cst_registration;
$total_new_count_vat_cst_address_change ='New vat cst address change - '.$total_new_count_vat_cst_address_change;
$total_new_count_vat_cst_cancellation ='New vat cst cancellation - '.$total_new_count_vat_cst_cancellation;
$total_new_count_vat_cst_clearence_certificate ='New vat cst clearence certificate - '.$total_new_count_vat_cst_clearence_certificate;
$total_new_count_vat_assessment ='New vat assessment - '.$total_new_count_vat_assessment;
$total_new_count_c_form_register ='New c form register - '.$total_new_count_c_form_register;
$total_new_count_luxury_tax_registration ='New luxury tax registration - '.$total_new_count_luxury_tax_registration;
$total_new_count_chitfund_registration ='New chitfund registration - '.$total_new_count_chitfund_registration;
$total_new_count_service_tax_registration ='New service tax registration - '.$total_new_count_service_tax_registration;
$total_new_count_service_tax_cancellation ='New service tax cancellation - '.$total_new_count_service_tax_cancellation;
$total_new_count_service_tax_return ='New service tax return - '.$total_new_count_service_tax_return;
$total_new_count_e_tds_filing ='New e tds filing - '.$total_new_count_e_tds_filing;
$total_new_count_profession_tax_registration ='New profession tax registration - '.$total_new_count_profession_tax_registration;
$total_new_count_profession_tax_assessment ='New profession tax assessment - '.$total_new_count_profession_tax_assessment;
$total_new_count_profession_tax_cancellation ='New profession tax cancellation - '.$total_new_count_profession_tax_cancellation;
$total_new_count_partnership_reg ='New partnership reg - '.$total_new_count_partnership_reg;
$total_new_count_partnership_amendment ='New partnership amendment - '.$total_new_count_partnership_amendment;
$total_new_count_partnership_dissolution ='New partnership dissolution - '.$total_new_count_partnership_dissolution;
$total_new_count_gift_deed ='New gift deed - '.$total_new_count_gift_deed;
$total_new_count_will ='New will - '.$total_new_count_will;
$total_new_count_private_limited_company_regi ='New private limited company regi - '.$total_new_count_private_limited_company_regi;
$total_new_count_digital_signature ='New digital signature - '.$total_new_count_digital_signature;
$total_new_count_shop_act_registration ='New shop act registration - '.$total_new_count_shop_act_registration;
$total_new_count_shop_act_renewal ='New shop act renewal - '.$total_new_count_shop_act_renewal;
$total_new_count_shop_act_cancellation ='New shop act cancellation - '.$total_new_count_shop_act_cancellation;
$total_new_count_pan_register ='New pan register - '.$total_new_count_pan_register;
$total_new_count_tan_register ='New tan register - '.$total_new_count_tan_register;
$total_new_count_pan_duplicate_reprint ='New pan duplicate reprint - '.$total_new_count_pan_duplicate_reprint;
$total_new_count_tantative_project_balance_sheet ='New tantative project balance sheet - '.$total_new_count_tantative_project_balance_sheet;
$total_new_count_ssi_registration ='New ssi registration - '.$total_new_count_ssi_registration;
$total_new_count_ssi_cancellation ='New ssi cancellation - '.$total_new_count_ssi_cancellation;
$total_new_count_excise_registration ='New excise registration - '.$total_new_count_excise_registration;
$total_new_count_import_export_code_registration ='New import export code registration - '.$total_new_count_import_export_code_registration;
$total_new_count_project_report ='New project report - '.$total_new_count_project_report;
$total_new_count_itr_salary ='New itr salary - '.$total_new_count_itr_salary;
$total_new_count_itr_business ='New itr business - '.$total_new_count_itr_business;
$total_new_count_itr_co_operative ='New itr co operative - '.$total_new_count_itr_co_operative;
$total_new_count_itr_company ='New itr company - '.$total_new_count_itr_company;
$total_new_count_itr_trust ='New itr trust - '.$total_new_count_itr_trust;
$total_new_count_itr_tax_audit ='New itr tax audit - '.$total_new_count_itr_tax_audit;
$total_new_count_income_tax_assessment ='New income tax assessment - '.$total_new_count_income_tax_assessment;
$total_new_count_form_32 ='New FORM 32 - '.$total_new_count_form_32;
$total_new_count_company_closer ='New COMPANY CLOSER - '.$total_new_count_company_closer;
$total_new_count_form_8 ='New FORM 8 - '.$total_new_count_form_8;
$total_new_count_form_2 ='New FORM 2 - '.$total_new_count_form_2;
$total_new_count_form_5 ='New FORM 5 - '.$total_new_count_form_5;
$total_new_count_form_18 ='New FORM 18 - '.$total_new_count_form_18;
$total_new_count_form_1b ='New FORM 1B - '.$total_new_count_form_1b;
$total_new_count_din_1 ='New DIN 1 - '.$total_new_count_din_1;
$total_new_count_form_1a ='New FORM 1A - '.$total_new_count_form_1a;
$total_new_count_din_4 ='New DIN 4 - '.$total_new_count_din_4;

array_push($array_new_db_counts,$total_new_count_tax_payment_register);
array_push($array_new_db_counts,$total_new_count_rectification);
array_push($array_new_db_counts,$total_new_count_vat_cst_registration);
array_push($array_new_db_counts,$total_new_count_vat_cst_address_change);
array_push($array_new_db_counts,$total_new_count_vat_cst_cancellation);
array_push($array_new_db_counts,$total_new_count_vat_cst_clearence_certificate);
array_push($array_new_db_counts,$total_new_count_vat_assessment);
array_push($array_new_db_counts,$total_new_count_c_form_register);
array_push($array_new_db_counts,$total_new_count_luxury_tax_registration);
array_push($array_new_db_counts,$total_new_count_chitfund_registration);
array_push($array_new_db_counts,$total_new_count_service_tax_registration);
array_push($array_new_db_counts,$total_new_count_service_tax_cancellation);
array_push($array_new_db_counts,$total_new_count_service_tax_return);
array_push($array_new_db_counts,$total_new_count_e_tds_filing);
array_push($array_new_db_counts,$total_new_count_profession_tax_registration);
array_push($array_new_db_counts,$total_new_count_profession_tax_assessment);
array_push($array_new_db_counts,$total_new_count_profession_tax_cancellation);
array_push($array_new_db_counts,$total_new_count_partnership_reg);
array_push($array_new_db_counts,$total_new_count_partnership_amendment);
array_push($array_new_db_counts,$total_new_count_partnership_dissolution);
array_push($array_new_db_counts,$total_new_count_gift_deed);
array_push($array_new_db_counts,$total_new_count_will);
array_push($array_new_db_counts,$total_new_count_private_limited_company_regi);
array_push($array_new_db_counts,$total_new_count_digital_signature);
array_push($array_new_db_counts,$total_new_count_shop_act_registration);
array_push($array_new_db_counts,$total_new_count_shop_act_renewal);
array_push($array_new_db_counts,$total_new_count_shop_act_cancellation);
array_push($array_new_db_counts,$total_new_count_pan_register);
array_push($array_new_db_counts,$total_new_count_tan_register);
array_push($array_new_db_counts,$total_new_count_pan_duplicate_reprint);
array_push($array_new_db_counts,$total_new_count_tantative_project_balance_sheet);
array_push($array_new_db_counts,$total_new_count_ssi_registration);
array_push($array_new_db_counts,$total_new_count_ssi_cancellation);
array_push($array_new_db_counts,$total_new_count_excise_registration);
array_push($array_new_db_counts,$total_new_count_import_export_code_registration);
array_push($array_new_db_counts,$total_new_count_project_report);
array_push($array_new_db_counts,$total_new_count_itr_salary);
array_push($array_new_db_counts,$total_new_count_itr_business);
array_push($array_new_db_counts,$total_new_count_itr_co_operative);
array_push($array_new_db_counts,$total_new_count_itr_company);
array_push($array_new_db_counts,$total_new_count_itr_trust);
array_push($array_new_db_counts,$total_new_count_itr_tax_audit);
array_push($array_new_db_counts,$total_new_count_income_tax_assessment);
array_push($array_new_db_counts,$total_new_count_form_32);
array_push($array_new_db_counts,$total_new_count_company_closer);
array_push($array_new_db_counts,$total_new_count_form_8);
array_push($array_new_db_counts,$total_new_count_form_2);
array_push($array_new_db_counts,$total_new_count_form_5);
array_push($array_new_db_counts,$total_new_count_form_18);
array_push($array_new_db_counts,$total_new_count_form_1b);
array_push($array_new_db_counts,$total_new_count_din_1);
array_push($array_new_db_counts,$total_new_count_form_1a);
array_push($array_new_db_counts,$total_new_count_din_4);


echo "<table border='1' width='500'>";
echo "<tr><td colspan='2'><center>Discrepancy Report</center></td></tr>";
/*for($i=0;$i<sizeof($array_old_db_counts);$i++)
{
	echo "<tr><td>".$array_old_db_counts[$i]."</td></tr>";
}

for($i=0;$i<sizeof($array_new_db_counts);$i++)
{
	echo "<tr><td>".$array_new_db_counts[$i]."</td></tr>";
}*/


//for($i=0;$i<sizeof($array_old_db_counts);$i++)
{
	for($j=0,$i=0;$j<sizeof($array_new_db_counts),$i<sizeof($array_old_db_counts);$j++,$i++)
	{
		
		echo "<tr><td>".$array_old_db_counts[$i]."</td><td>".$array_new_db_counts[$j]."</td></tr>";
		//echo "<tr><td>".$array_new_db_counts[$i]."</td></tr>";
	}

}


mysql_select_db($new_db) or die("Error in selecting database");
$res_group = mysql_fetch_assoc(mysql_query("select * from group_info where group_name='NOT IN ANY GROUP'"));
mysql_query("delete from cust_group where group_no='$res_group[group_no]'");
mysql_query("delete from group_info where group_name='NOT IN ANY GROUP'");

echo "</table>";


///////////////////delete database/////////////////////////
/*$username = "root"; 
$password = ""; 
$hostname = "localhost"; 
$dbname   = $old_db;
 
$dumpfname = $dbname .".sql";

$command = "D:\\wamp\\bin\\mysql\\mysql5.1.36\\bin\\mysqldump -u $username $dbname  > E:\AadiSoftFileStore\\$dumpfname"; //-p $password $dbname  > E:\AadiSoftFileStore\\test1.sql
	

//echo $command;
if(!system($command))
{
	echo "Backup successfully on location E:\AadiSoftFileStore\\$dumpfname";
}
else
{
	echo "Error to Backup database $dumpfname";
	exit();
}*/


$username = "root"; 
$password = ""; 
$hostname = "localhost";
$dbname   = $old_db; 
$dumpfname = $dbname .".sql";

$delete_path = "DeletedDatabase".date('dMY');

$db_backup_path = "D:\AadiSoftFileStore\DB_Backup_MySQL_Data";
if(chdir($db_backup_path))
{
	if(mkdir($delete_path))
	{	
		$dest = $db_backup_path."\\".$delete_path;
		//$command = "E:\\wamp\\bin\\mysql\\mysql5.1.36\\bin\\mysqldump -u $username $dbname  > $dest\\$dumpfname"; //-p $password $dbname  > E:\AadiSoftFileStore\\test1.sql		
		$command = "D:\\xampp\\mysql\\bin\\mysqldump -u $username $dbname  > $dest\\$dumpfname"; //-p $password $dbname  > E:\AadiSoftFileStore\\test1.sql		
		echo $command;
		if(!system($command))
		{
			echo "Backup successfully on location D:\AadiSoftFileStore\\$dumpfname";
		}
		else
		{
			echo "Error to Backup database $dumpfname";
			exit();
		}
	}
	else
	{
		echo "Folder creation error";
		exit();
	}
}
 
 
//$link = mysql_connect('localhost', 'root', 'xampp123');
$link = mysql_connect('localhost', 'root', '');
if (!$link) {
    die('Could not connect: ' . mysql_error());
}

$sql = "DROP DATABASE $dbname";
if (mysql_query($sql, $link)) {
    echo "Database $dbname was successfully dropped\n";
} else {
    echo 'Error dropping database: ' . mysql_error() . "\n";
}

?>