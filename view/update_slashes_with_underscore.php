<?php


mysql_connect("localhost", "root", "");

//////////////////////////////////////////////////////////////////////Scripts to move pending data /////////////////////////////////////////////////////////////////////////////
$from_db = "client_token_appdb";

mysql_select_db($from_db) or die("Error in selecting database");

$sq_regi_reg = mysql_query("select regi_no from rectification");
while($r_regi_reg = mysql_fetch_assoc($sq_regi_reg))
{
   $regi_no = str_replace("/", '_' , $r_regi_reg['regi_no']);
   $sq_update_regi_no = mysql_query("update rectification set regi_no='$regi_no' where regi_no='$r_regi_reg[regi_no]'");
   $sq_forms_token = mysql_query("update forms_token set form_id='$regi_no' where form_id='$r_regi_reg[regi_no]'");
   $sq_generic_remarks = mysql_query("update generic_remarks set id='$regi_no' where id='$r_regi_reg[regi_no]'");
   $sq_generic_approvals = mysql_query("update generic_approvals set id='$regi_no' where id='$r_regi_reg[regi_no]'");
   $sq_task_master_update = mysql_query("update task_master set input_type_id='$regi_no' where input_type_id='$r_regi_reg[regi_no]'");
}

$sq_pdr = mysql_query("select pr_d_no from pan_duplicate_reprint");
while($r_pdr = mysql_fetch_assoc($sq_pdr))
{
   $pr_d_no = str_replace("/", '_' , $r_pdr['pr_d_no']);
   $sq_update_pdr_no = mysql_query("update pan_duplicate_reprint set pr_d_no='$pr_d_no' where pr_d_no='$r_pdr[pr_d_no]'");
   $sq_forms_token = mysql_query("update forms_token set form_id='$pr_d_no' where form_id='$r_pdr[pr_d_no]'");
   $sq_generic_remarks = mysql_query("update generic_remarks set id='$pr_d_no' where id='$r_pdr[pr_d_no]'");
   $sq_generic_approvals = mysql_query("update generic_approvals set id='$pr_d_no' where id='$r_pdr[pr_d_no]'");
   $sq_task_master_update = mysql_query("update task_master set input_type_id='$pr_d_no' where input_type_id='$r_pdr[pr_d_no]'");
}

$sq_tpbs = mysql_query("select tpbs_no from tantative_project_balance_sheet");
while($r_tpbs = mysql_fetch_assoc($sq_tpbs))
{
   $tpbs_no = str_replace("/", '_' , $r_tpbs['tpbs_no']);
   $sq_update_tpbs_no = mysql_query("update tantative_project_balance_sheet set tpbs_no='$tpbs_no' where tpbs_no='$r_tpbs[tpbs_no]'");
   $sq_forms_token = mysql_query("update forms_token set form_id='$tpbs_no' where form_id='$r_tpbs[tpbs_no]'");
   $sq_generic_remarks = mysql_query("update generic_remarks set id='$tpbs_no' where id='$r_tpbs[tpbs_no]'");
   $sq_generic_approvals = mysql_query("update generic_approvals set id='$tpbs_no' where id='$r_tpbs[tpbs_no]'");
   $sq_task_master_update = mysql_query("update task_master set input_type_id='$tpbs_no' where input_type_id='$r_tpbs[tpbs_no]'");
}



?>