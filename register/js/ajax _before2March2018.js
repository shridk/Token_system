//////////////////////////gmenric remark//////////////////////////////////////

function generic_remarks()
{
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_generic_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	var add_or_update = $("#txt_add_or_update").val();
	var start_code = $("#txt_start_code").val();
	
	check_remark = document.getElementById('txt_generic_remarks').value;	 

   if(check_remark == '')
    { alert("Please Enter Remark");
  	  return false ;
	}
	else
	{
		document.getElementById('btn_generic_remarks').disabled=true;
	}
	$.post('../controller/generic_remarks.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key, add_or_update:add_or_update, start_code:start_code}, function(data){
	
					$('#error_remark').text(data);
	});
}

////////////////////////////end of genric remark/////////////////////////////




///generic approve authorize functions
function generic_hod()
{  

	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();

	document.getElementById('btn_generic_hod').disabled=true;
	
	$.post('../controller/generic_hod.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key}, function(data){
	
					$('#error').text(data);
	});
}


function generic_approve()
{
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	
	document.getElementById('btn_generic_approve').disabled=true;
	document.getElementById('btn_rejection').disabled=true;

	
	$.post('../controller/generic_approve.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key}, function(data){
	
					$('#error').text(data);
	});
}

function generic_gm()
{
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	 
	document.getElementById('btn_generic_gm').disabled=true;
	
	$.post('../controller/generic_gm.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key}, function(data){
	
					$('#error').text(data);
	});
}

function generic_authorize()
{
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	
	document.getElementById('btn_generic_authorize').disabled=true;
	
	$.post('../controller/generic_authorize.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key}, function(data){
	
					$('#error').text(data);
	});
}



function generic_reject()
{
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	if (document.getElementById('btn_generic_authorize'))
	{	document.getElementById('btn_generic_authorize').disabled=true;	}
	else if (document.getElementById('btn_generic_gm'))
	{	document.getElementById('btn_generic_gm').disabled=true;	}
	else if (document.getElementById('btn_generic_approve'))
	{	document.getElementById('btn_generic_approve').disabled=true;	}
	document.getElementById('btn_rejection').disabled=true;
	$.post('../controller/generic_reject.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key}, function(data){
	
					$('#error').text(data);
	});
}

//end of generic approve authorize functions



//for complete forms
function complete_forms()
{  
	var table_name = $("#table_name").val();
	var primary_field = $("#primary_field").val();
	var form_code = $("#form_code").val();
	var net_amount = $("#txt_net_amount").val();
	
	

	if(table_name=='tax_payment_register')
	{  
		if(net_amount=='' || (net_amount!='0.00' && net_amount!='0'))
		{
			if(net_amount == '')
			{
			   net_amount = "Blank";	
			}
		alert("Canot Complete Form, Please make sure that Net Amount is Zero");
		return false;
		}
	}
	

	$.post('../controller/complete_forms.php', {table_name:table_name,primary_field:primary_field,form_code:form_code}, function(data){
	
					$('#error').text(data);
	});
}

//end complete forms

//complete token
function complete_token(){
		       var token_no = $("#cmb_token_no").val();
	   //var complete_status = $("#btn_complete_token").val();
       $.post('../controller/complete_token.php', {token_no:token_no}, function(data){
				$('#error').text(data);
});
}
//end complete token
///////////////////////////Generic remark validation//////////////////////////////////////////

function validate_generic_remark_compulsory()
{
	var remarks = $("#txt_generic_remarks").val();
	var bt_update_remark = document.getElementById('btn_generic_remarks');

	if(remarks=='' || bt_update_remark.disabled == false)
	{
		alert("Please Enter Remark");
		return false ;
	}
	else
	{
		return true ;
	}
}
//////////////////////code for magnitary fields///////////////////////////////////
function validate_partnershipreg()
    {
	  var a = document.getElementById("txt_pr").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_partnership_firm").value;
	  
	  
	  var btn = document.getElementById("btn_partnership_reg");
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  
	  if(a!='' && b!='' && c!='select' && d!='' )
	  { 
	    btn.disabled = true;
		//btn_creat_task.style.display ='block' ;//add this
	    //bt_save.style.display ='none';//two line for enable button 
	  }
	  else
	  {
	    btn.disabled = false;
	  }
	}

// //////////////////add forms Partnership Registration///////////////////////////////////////
function partnershipreg(){
	   if(validate_generic_remark_compulsory()==false)
       {return false ;}
       validate_partnershipreg();
       var pr = $("#txt_pr").val();
	   var date = $("#txt_date").val();
	   var token_no = $("#cmb_token_no").val();
	   var name_part_firm = $("#txt_name_of_the_partnership_firm").val();
	   var regi_part_firm = $("#txt_late_fee").val();
	   
	   var part1_name = $("#txt_1_partner_name").val();
	   var part1_address = $("#txt_1_partner_address").val();
	   var part1_age = $("#txt_1_partner_age").val();
	   var part1_occu = $("#txt_1_partner_occupation").val();
	   
	   var part2_name = $("#txt_2_partner_name").val();
	   var part2_address = $("#txt_2_partner_address").val();
	   var part2_age = $("#txt_2_partner_age").val();
	   var part2_occu = $("#txt_2_partner_occupation").val();
	   
	   var part3_name = $("#txt_3_partner_name").val();
	   var part3_address = $("#txt_3_partner_address").val();
	   var part3_age = $("#txt_3_partner_age").val();
	   var part3_occu = $("#txt_3_partner_occupation").val();
	   
	   var part4_name = $("#txt_4_partner_name").val();
	   var part4_address = $("#txt_4_partner_address").val();
	   var part4_age = $("#txt_4_partner_age").val();
	   var part4_occu = $("#txt_4_partner_occupation").val();
	   
	   var nature_business = $("#txt_nature_of_business").val();
	   var amount_capital = $("#txt_amount_of_capital").val();
	   var stamp_reg_rs = $("#txt_stamp_paper_regd").val();
	   var address_firm =$("#txt_address_of_firm").val();
	   var remuneration_part = $("#txt_remuration_to_partner").val();
	   var intrest_capital = $("#txt_interest_to_capital").val();
	   var profit_sharing = $("#txt_profit_sharing_ratio").val();
	
       var rdb_bank_account_oper = '';
        for (var i=0; i < document.frm_partnership_reg.rdb_bank_account_operation.length; i++)
  		 {
   			if (document.frm_partnership_reg.rdb_bank_account_operation[i].checked)
     		 {
       			 rdb_bank_account_oper = document.frm_partnership_reg.rdb_bank_account_operation[i].value;
     		 }
   		}
		
		//for duration
		var rdb_duration_of_partnership = '';
		for (var i=0; i < document.frm_partnership_reg.rdb_duration_of_partnership.length; i++)
  		 {
   			if (document.frm_partnership_reg.rdb_duration_of_partnership[i].checked)
     		 {
       			 rdb_duration_of_partnership = document.frm_partnership_reg.rdb_duration_of_partnership[i].value;
     		 }
   		}
		 
		var estimat_charges = $("#txt_estimated_charges").val();
		var prepared_by = $("#txt_prepared_by").val();
		var work_done_by = $("#txt_work_done_by").val();
		
		//new code
		var bank_account_operation = $("#txt_bank_account_operation").val();
		var duration_of_partnership = $("#txt_duration_of_partnership").val();
	    var pan_number = $("#txt_pan_number").val();
	    var cust_code = $("#txt_client_code").val();
	    var year = $("#txt_finacial_year").val();
	  
$.post('../controller/add_partnershipreg.php', {pr:pr, date:date, token_no:token_no, name_part_firm:name_part_firm, regi_part_firm:regi_part_firm , part1_name:part1_name , part1_address:part1_address , part1_age:part1_age , part1_occu:part1_occu, part2_name:part2_name, part2_address:part2_address, part2_age:part2_age, part2_occu:part2_occu, part3_name:part3_name, part3_address:part3_address , part3_age:part3_age , part3_occu:part3_occu ,part4_name:part4_name, part4_address:part4_address, part4_age:part4_age,part4_occu:part4_occu,nature_business:nature_business, amount_capital:amount_capital, stamp_reg_rs:stamp_reg_rs, address_firm:address_firm, remuneration_part:remuneration_part, intrest_capital:intrest_capital, profit_sharing:profit_sharing,rdb_bank_account_oper:rdb_bank_account_oper, rdb_duration_of_partnership:rdb_duration_of_partnership, estimat_charges:estimat_charges, prepared_by:prepared_by, work_done_by:work_done_by,bank_account_operation:bank_account_operation,duration_of_partnership:duration_of_partnership,pan_number:pan_number,cust_code:cust_code,year:year}, function(data){
				$('#error').text(data);
});
}

/////////////////////////////Code for Validation/////////////////////////////
function button_enable_update_partnership_reg()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_partnership_reg');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
		  
}
///////////////////////////////////////////////////Code for update partnership registration/////////////////////////////////
function upd_partnershipreg(){

       if(validate_generic_remark_compulsory()==false)
       {return false ;}
  
       button_enable_update_partnership_reg();
	   
       var pr_no = $("#txt_pr").val();
	   var date = $("#txt_date").val();
	   var token_no = $("#cmb_token_no").val();
	   var name_part_firm = $("#txt_name_of_the_partnership_firm").val();
	   var regi_part_firm = $("#txt_late_fee").val();
	   var part1_name = $("#txt_1_partner_name").val();
	   var part1_address = $("#txt_1_partner_address").val();
	   var part1_age = $("#txt_1_partner_age").val();
	   var part1_occu = $("#txt_1_partner_occupation").val(); 
	   var part2_name = $("#txt_2_partner_name").val();
	   var part2_address = $("#txt_2_partner_address").val();
	   var part2_age = $("#txt_2_partner_age").val();
	   var part2_occu = $("#txt_2_partner_occupation").val();
	   var part3_name = $("#txt_3_partner_name").val();
	   var part3_address = $("#txt_3_partner_address").val();
	   var part3_age = $("#txt_3_partner_age").val();
	   var part3_occu = $("#txt_3_partner_occupation").val(); 
	   var part4_name = $("#txt_4_partner_name").val();
	   var part4_address = $("#txt_4_partner_address").val();
	   var part4_age = $("#txt_4_partner_age").val();
	   var part4_occu = $("#txt_4_partner_occupation").val(); 
	   var nature_business = $("#txt_nature_of_business").val();
	   var amount_capital = $("#txt_amount_of_capital").val();
	   var stamp_reg_rs = $("#txt_stamp_paper_regd").val();
	   var address_firm =$("#txt_address_of_firm").val();
	   var remuneration_part = $("#txt_remuration_to_partner").val();
	   var intrest_capital = $("#txt_interest_to_capital").val();
	   var profit_sharing = $("#txt_profit_sharing_ratio").val();
	//for radio button 
	// for operation 

        var rdb_bank_account_oper = '';
        for (var i=0; i < document.frm_update_partnership_reg.rdb_bank_account_operation.length; i++)
  		 {
   			if (document.frm_update_partnership_reg.rdb_bank_account_operation[i].checked)
     		 {
       			 rdb_bank_account_oper = document.frm_update_partnership_reg.rdb_bank_account_operation[i].value;
     		 }
   		}
		
		//for duration
		var rdb_duration_of_partnership = '';
		for (var i=0; i < document.frm_update_partnership_reg.rdb_duration_of_partnership.length; i++)
  		 {
   			if (document.frm_update_partnership_reg.rdb_duration_of_partnership[i].checked)
     		 {
       			 rdb_duration_of_partnership = document.frm_update_partnership_reg.rdb_duration_of_partnership[i].value;
     		 }
   		}
		 
		var estimat_charges = $("#txt_estimated_charges").val();
		var prepared_by = $("#txt_prepared_by").val();
		var work_done_by = $("#txt_work_done_by").val();
		
		var bank_account_operation = $("#txt_bank_account_operation").val();
		var duration_of_partnership = $("#txt_duration_of_partnership").val();
	    

	
$.post('../controller/update_partnershipreg.php', {pr_no:pr_no, date:date, token_no:token_no, name_part_firm:name_part_firm, regi_part_firm:regi_part_firm , part1_name:part1_name , part1_address:part1_address , part1_age:part1_age , part1_occu:part1_occu, part2_name:part2_name, part2_address:part2_address, part2_age:part2_age, part2_occu:part2_occu, part3_name:part3_name, part3_address:part3_address , part3_age:part3_age , part3_occu:part3_occu ,part4_name:part4_name, part4_address:part4_address, part4_age:part4_age,part4_occu:part4_occu,nature_business:nature_business, amount_capital:amount_capital, stamp_reg_rs:stamp_reg_rs, address_firm:address_firm, remuneration_part:remuneration_part, intrest_capital:intrest_capital, profit_sharing:profit_sharing,rdb_bank_account_oper:rdb_bank_account_oper, rdb_duration_of_partnership:rdb_duration_of_partnership, estimat_charges:estimat_charges, prepared_by:prepared_by, work_done_by:work_done_by,bank_account_operation:bank_account_operation,duration_of_partnership:duration_of_partnership}, function(data){
				$('#error').text(data);
});
}
//////////////////////////////////////////////code for magnitary fields////////////////////////////////////////////////////////
function validate_partnership_amendment()
{
	
	  var a = document.getElementById("txt_pa_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_partnership_firm").value;
	
	  var btn = document.getElementById("btn_partnership_amendment");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
		
	  if(a!='' && b!='' && c!='select' && d!='')
	  { 
	   btn.disabled = true;
	  // btn_creat_task.style.display ='block' ;
	  // bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}
///////////////////////////////////Code for add partnership amendment////////////////////////////
function add_partnership_amendment()
{    
    
	 if(validate_generic_remark_compulsory()==false)
     {return false ;}
	validate_partnership_amendment();
	var pa_no = $("#txt_pa_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_partnership_firm = $("#txt_name_partnership_firm").val();
	var req_name = $("#txt_req_name").val();
	
	var address_firm1 = $("#txt_address_firm1").val();
	var address_firm2 = $("#txt_address_firm2").val();
	var address_firm3 = $("#txt_address_firm3").val();
	var address_firm4 = $("#txt_address_firm4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	
	var req_partners = $("#txt_req_partners").val();
    var req_profit_sharing_ration = $("#txt_req_profit_sharing_ration").val();
	var req_loss_sharing_ration = $("#txt_req_loss_sharing_ration").val();
	var req_captal = $("#txt_req_captal").val();
	var req_intrest_caf = $("#txt_req_intrest_caf").val();
	var req_other = $("#txt_req_other").val();
    var date_amendment = $("#txt_date_amendment").val();
	var details_amendment_partnership_deed = $("#txt_details_amendment_partnership_deed").val();
	var stamp_paper_regi = $("#txt_stamp_paper_regi").val();
	
	
	//var original_partnership_deed = $("#txt_original_partnership_deed").val();
	
	var original_partnership_deed = '';
		for (var i=0; i < document.frm_partnership_amendment.txt_original_partnership_deed.length; i++)
  		 {
   			if (document.frm_partnership_amendment.txt_original_partnership_deed[i].checked)
     		 {
       			 original_partnership_deed = document.frm_partnership_amendment.txt_original_partnership_deed[i].value;
     		 }
   		}	
	
	//var address_firm = $("#txt_address_firm").val();
	var sharing_ratio_partner = $("#txt_sharing_ratio_partner").val();
	
	var rdb_bank_account_oper = '';
        for (var i=0; i < document.frm_partnership_amendment.rdb_bank_account_operation.length; i++)
  		 {
   			if (document.frm_partnership_amendment.rdb_bank_account_operation[i].checked)
     		 {
       			 rdb_bank_account_oper = document.frm_partnership_amendment.rdb_bank_account_operation[i].value;
     		 }
   		}
		
		//for duration
		var rdb_duration_of_partnership = '';
		for (var i=0; i < document.frm_partnership_amendment.rdb_duration_of_partnership.length; i++)
  		 {
   			if (document.frm_partnership_amendment.rdb_duration_of_partnership[i].checked)
     		 {
       			 rdb_duration_of_partnership = document.frm_partnership_amendment.rdb_duration_of_partnership[i].value;
     		 }
   		}
	
	var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();
	var upload_file = $("#upload_file").val();
	var pan_number = $("#txt_pan_number").val();
	
	var after_ammendment_req_name = $("#txt_after_ammendment_req_name").val();
	var after_ammendment_req_partners = $("#txt_after_ammendment_req_partners").val();
	
	var name_of_partners = $("#txt_name_of_partners").val();
	var req_profit_sharing_ration_after_ammendment = $("#txt_req_profit_sharing_ration_after_ammendment").val();
	
	var req_loss_sharing_ration_after_ammendment = $("#txt_req_loss_sharing_ration_after_ammendment").val();
	
	var req_captal_after_ammendment = $("#txt_req_captal_after_ammendment").val();
	
	var req_intrest_caf_after_ammendment = $("#txt_req_intrest_caf_after_ammendment").val();
	
	var chnages_in_object = $("#txt_chnages_in_object").val();
	
	var chnages_in_object_after_ammendment = $("#txt_chnages_in_object_after_ammendment").val();
	
	var additional_place_of_business = $("#txt_additional_place_of_business").val();
	
	var joint_account = $("#txt_joint_account").val();
	
	
	
$.post('../controller/add_amendment.php', { pa_no:pa_no ,date:date,token_no:token_no, name_partnership_firm:name_partnership_firm , req_name:req_name , address_firm1:address_firm1,address_firm2:address_firm2,address_firm3:address_firm3,address_firm4:address_firm4,city:city,state:state,pincode:pincode , req_partners:req_partners , req_profit_sharing_ration:req_profit_sharing_ration , req_loss_sharing_ration:req_loss_sharing_ration , req_captal:req_captal , req_intrest_caf:req_intrest_caf , req_other:req_other , date_amendment:date_amendment , details_amendment_partnership_deed:details_amendment_partnership_deed , stamp_paper_regi:stamp_paper_regi , original_partnership_deed:original_partnership_deed /*,address_firm:address_firm*/ ,sharing_ratio_partner:sharing_ratio_partner ,rdb_bank_account_oper:rdb_bank_account_oper,rdb_duration_of_partnership:rdb_duration_of_partnership , estimated_charges:estimated_charges , prepared_by:prepared_by, work_done_by:work_done_by,cust_code:cust_code,year:year,upload_file:upload_file,pan_number:pan_number,after_ammendment_req_name:after_ammendment_req_name,after_ammendment_req_partners:after_ammendment_req_partners,name_of_partners:name_of_partners,req_profit_sharing_ration_after_ammendment:req_profit_sharing_ration_after_ammendment,req_loss_sharing_ration_after_ammendment:req_loss_sharing_ration_after_ammendment,req_captal_after_ammendment:req_captal_after_ammendment,req_intrest_caf_after_ammendment:req_intrest_caf_after_ammendment,chnages_in_object:chnages_in_object,chnages_in_object_after_ammendment:chnages_in_object_after_ammendment,additional_place_of_business:additional_place_of_business,joint_account:joint_account}, 
function(data){
$('#error').text(data);
});	
	
}
///////////////////////////////////////////////Code For Validation//////////////////////////////
function button_enable_update_partnership_amendment()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_partnership_amendment');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
///////////////////////////////////////////Code For  Update Partnership amendment////////////////////////////////
function update_partnership_amendment()
{   
    if(validate_generic_remark_compulsory()==false)
   {return false ;}
  
    button_enable_update_partnership_amendment();

	var pa_no = $("#txt_pa_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_partnership_firm = $("#txt_name_partnership_firm").val();
	var req_name = $("#txt_req_name").val();
	
	var address_firm1 = $("#txt_address_firm1").val();
	var address_firm2 = $("#txt_address_firm2").val();
	var address_firm3 = $("#txt_address_firm3").val();
	var address_firm4 = $("#txt_address_firm4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	
	var req_partners = $("#txt_req_partners").val();
    var req_profit_sharing_ration = $("#txt_req_profit_sharing_ration").val();
	var req_loss_sharing_ration = $("#txt_req_loss_sharing_ration").val();
	var req_captal = $("#txt_req_captal").val();
	var req_intrest_caf = $("#txt_req_intrest_caf").val();
	var req_other = $("#txt_req_other").val();
    var date_amendment = $("#txt_date_amendment").val();
	var details_amendment_partnership_deed = $("#txt_details_amendment_partnership_deed").val();
	var stamp_paper_regi = $("#txt_stamp_paper_regi").val();
	//var original_partnership_deed = $("#txt_original_partnership_deed").val();
	
	
	var original_partnership_deed = '';
		for (var i=0; i < document.frm_update_partnership_amendment.txt_original_partnership_deed.length; i++)
  		 {
   			if (document.frm_update_partnership_amendment.txt_original_partnership_deed[i].checked)
     		 {
       			 original_partnership_deed = document.frm_update_partnership_amendment.txt_original_partnership_deed[i].value;
     		 }
   		}	
	
	var sharing_ratio_partner = $("#txt_sharing_ratio_partner").val();
	
	var rdb_bank_account_oper = '';
        for (var i=0; i < document.frm_update_partnership_amendment.rdb_bank_account_operation.length; i++)
  		 {
   			if (document.frm_update_partnership_amendment.rdb_bank_account_operation[i].checked)
     		 {
       			 rdb_bank_account_oper = document.frm_update_partnership_amendment.rdb_bank_account_operation[i].value;
     		 }
   		}
		
		//for duration
		var rdb_duration_of_partnership = '';
		for (var i=0; i < document.frm_update_partnership_amendment.rdb_duration_of_partnership.length; i++)
  		 {
   			if (document.frm_update_partnership_amendment.rdb_duration_of_partnership[i].checked)
     		 {
       			 rdb_duration_of_partnership = document.frm_update_partnership_amendment.rdb_duration_of_partnership[i].value;
     		 }
   		}

	var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	var after_ammendment_req_name = $("#txt_after_ammendment_req_name").val();
	var after_ammendment_req_partners = $("#txt_after_ammendment_req_partners").val();
	
	var name_of_partners = $("#txt_name_of_partners").val();
	var req_profit_sharing_ration_after_ammendment = $("#txt_req_profit_sharing_ration_after_ammendment").val();
	
	var req_loss_sharing_ration_after_ammendment = $("#txt_req_loss_sharing_ration_after_ammendment").val();
	
	var req_captal_after_ammendment = $("#txt_req_captal_after_ammendment").val();
	
	var req_intrest_caf_after_ammendment = $("#txt_req_intrest_caf_after_ammendment").val();
	
	var chnages_in_object = $("#txt_chnages_in_object").val();
	
	var chnages_in_object_after_ammendment = $("#txt_chnages_in_object_after_ammendment").val();
	
	var additional_place_of_business = $("#txt_additional_place_of_business").val();
	
	var joint_account = $("#txt_joint_account").val();
	
$.post('../controller/update_amendment.php', { pa_no:pa_no ,date:date,token_no:token_no, name_partnership_firm:name_partnership_firm , req_name:req_name , address_firm1:address_firm1,address_firm2:address_firm2,address_firm3:address_firm3,address_firm4:address_firm4,city:city,state:state,pincode:pincode , req_partners:req_partners , req_profit_sharing_ration:req_profit_sharing_ration , req_loss_sharing_ration:req_loss_sharing_ration , req_captal:req_captal , req_intrest_caf:req_intrest_caf , req_other:req_other , date_amendment:date_amendment , details_amendment_partnership_deed:details_amendment_partnership_deed , stamp_paper_regi:stamp_paper_regi , original_partnership_deed:original_partnership_deed ,sharing_ratio_partner:sharing_ratio_partner ,rdb_bank_account_oper:rdb_bank_account_oper,rdb_duration_of_partnership:rdb_duration_of_partnership , estimated_charges:estimated_charges , prepared_by:prepared_by, work_done_by:work_done_by,after_ammendment_req_name:after_ammendment_req_name,after_ammendment_req_partners:after_ammendment_req_partners,name_of_partners:name_of_partners,req_profit_sharing_ration_after_ammendment:req_profit_sharing_ration_after_ammendment,req_loss_sharing_ration_after_ammendment:req_loss_sharing_ration_after_ammendment,req_captal_after_ammendment:req_captal_after_ammendment,req_intrest_caf_after_ammendment:req_intrest_caf_after_ammendment,chnages_in_object:chnages_in_object,chnages_in_object_after_ammendment:chnages_in_object_after_ammendment,additional_place_of_business:additional_place_of_business,joint_account:joint_account}, 
function(data){
$('#error').text(data);
});	
	
}
//////////////////////////////////Code For Validation////////
function validate_partnership_dissolution()
{
	
	  var a = document.getElementById("txt_pd_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_partnership_firm").value;
	  var e = document.getElementById("txt_date_diss").value;
	  var f = document.getElementById("txt_reasion_diss").value;
	  
	  var btn = document.getElementById("btn_partnership_diss");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');

		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='')
	  { 
	   btn.disabled = true;
	 //  btn_creat_task.style.display ='block' ;
	 //  bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}
/////////////////////////////Code add partnership dissolution///////////////
function add_partnership_dissolution()
{   
    if(validate_generic_remark_compulsory()==false)
   {return false ;}
    validate_partnership_dissolution();
	var pd_no = $("#txt_pd_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_partnership_firm = $("#txt_name_partnership_firm").val();
	var date_diss = $("#txt_date_diss").val();
	var reasion_diss = $("#txt_reasion_diss").val();
	var detail_of_diss = $("#txt_detail_of_diss").val();
	
	
	var rdb_firm_regi = '';
		for (var i=0; i < document.frm_partnership_diss.rdb_firm_regi.length; i++)
  		 {
   			if (document.frm_partnership_diss.rdb_firm_regi[i].checked)
     		 {
       			 rdb_firm_regi = document.frm_partnership_diss.rdb_firm_regi[i].value;
     		 }
   		}
		
	
	var obtain_ori_partnership_deed = '';
		for (var i=0; i < document.frm_partnership_diss.rdb_obtain_ori_partnership_deed.length; i++)
  		 {
   			if (document.frm_partnership_diss.rdb_obtain_ori_partnership_deed[i].checked)
     		 {
       			 obtain_ori_partnership_deed = document.frm_partnership_diss.rdb_firm_regi[i].value;
     		 }
   		}
	
	var address_firm1 = $("#txt_address_firm1").val();
	var address_firm2 = $("#txt_address_firm2").val();
	var address_firm3 = $("#txt_address_firm3").val();
	var address_firm4 = $("#txt_address_firm4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	
	var pro_sharing_ratio = $("#txt_pro_sharing_ratio").val();
	
	var signed_all_partners = '';
		for (var i=0; i < document.frm_partnership_diss.rdb_signed_all_partners.length; i++)
  		 {
   			if (document.frm_partnership_diss.rdb_signed_all_partners[i].checked)
     		 {
       			 signed_all_partners = document.frm_partnership_diss.rdb_signed_all_partners[i].value;
     		 }
   		}
	
	
    var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();
	var upload_file = $("#upload_file").val();
	var pan_number = $("#txt_pan_number").val();
	

	var table = document.getElementById('dataTable');
      var rowCount = table.rows.length;
		
	    
		var sr_no1 = new Array();
		var name_of_assets1 = new Array();
		var book_value1 = new Array();
		var market_value1 = new Array();
		var mode_of_distribution1 = new Array();
		
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
			
				
				
	  
	  			  sr_no1.push(txtBox1);
	              name_of_assets1.push(txtBox2);
				  book_value1.push(txtBox3);
				  market_value1.push(txtBox4);
				  mode_of_distribution1.push(txtBox5);
				  
				 


				}
	
	var table = document.getElementById('dataTable1');
      var rowCount = table.rows.length;
		
	    
		var sr_no2 = new Array();
		var name_of_liabilities = new Array();
		var book_value2 = new Array();
		var market_value2 = new Array();
		var mode_of_distribution2 = new Array();
		
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
			
				
				
	  
	  			  sr_no2.push(txtBox1);
	              name_of_liabilities.push(txtBox2);
				  book_value2.push(txtBox3);
				  market_value2.push(txtBox4);
				  mode_of_distribution2.push(txtBox5);
				  
				 


				}
	
$.post('../controller/add_dissolution.php', { pd_no:pd_no ,date:date,token_no:token_no, name_partnership_firm:name_partnership_firm , date_diss:date_diss , reasion_diss:reasion_diss , detail_of_diss:detail_of_diss , rdb_firm_regi:rdb_firm_regi , obtain_ori_partnership_deed:obtain_ori_partnership_deed , address_firm1:address_firm1,address_firm2:address_firm2,address_firm3:address_firm3,address_firm4:address_firm4,city:city,state:state,pincode:pincode , pro_sharing_ratio:pro_sharing_ratio , signed_all_partners:signed_all_partners , estimated_charges:estimated_charges , prepared_by:prepared_by , work_done_by:work_done_by ,cust_code:cust_code,year:year,upload_file:upload_file,pan_number:pan_number,'sr_no1[]':sr_no1,'name_of_assets1[]':name_of_assets1,'book_value1[]':book_value1,'market_value1[]':market_value1,'mode_of_distribution1[]':mode_of_distribution1,'sr_no2[]':sr_no2,'name_of_liabilities[]':name_of_liabilities,'book_value2[]':book_value2,'market_value2':market_value2,'mode_of_distribution2':mode_of_distribution2}, 
function(data){
$('#error').text(data);
});	
}

///////////////////////////////////Code for Update validation//////////////////
function button_enable_update_partnership_dissoltuion()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_partnership_diss');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
////////////////////////////////////Code for update partnership Dissolution///////////////
function update_partnership_dissoltuion()
{
	
	 
	if(validate_generic_remark_compulsory()==false)
   {return false ;}
  
    button_enable_update_partnership_dissoltuion();
	var pd_no = $("#txt_pd_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_partnership_firm = $("#txt_name_partnership_firm").val();
	var date_diss = $("#txt_date_diss").val();
	
	var reasion_diss = $("#txt_reasion_diss").val();
	var detail_of_diss = $("#txt_detail_of_diss").val();
   
	
	var rdb_firm_regi = '';
		for (var i=0; i < document.frm_update_partnership_diss.rdb_firm_regi.length; i++)
  		 {
   			if (document.frm_update_partnership_diss.rdb_firm_regi[i].checked)
     		 {
       			 rdb_firm_regi = document.frm_update_partnership_diss.rdb_firm_regi[i].value;
     		 }
   		}
	
	var obtain_ori_partnership_deed = '';
		for (var i=0; i < document.frm_update_partnership_diss.rdb_obtain_ori_partnership_deed.length; i++)
  		 {
   			if (document.frm_update_partnership_diss.rdb_obtain_ori_partnership_deed[i].checked)
     		 {
       			 obtain_ori_partnership_deed = document.frm_update_partnership_diss.rdb_firm_regi[i].value;
     		 }
   		}
	var address_firm1 = $("#txt_address_firm1").val();
	var address_firm2 = $("#txt_address_firm2").val();
	var address_firm3 = $("#txt_address_firm3").val();
	var address_firm4 = $("#txt_address_firm4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var pro_sharing_ratio = $("#txt_pro_sharing_ratio").val();
	var signed_all_partners = '';
		for (var i=0; i < document.frm_update_partnership_diss.rdb_signed_all_partners.length; i++)
  		 {
   			if (document.frm_update_partnership_diss.rdb_signed_all_partners[i].checked)
     		 {
       			 signed_all_partners = document.frm_update_partnership_diss.rdb_signed_all_partners[i].value;
     		 }
   		}
	
    var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	//////////////////////////////////////////////////////////////
	
	//////////////////////////////////////////////////////////////////////////////
	var table = document.getElementById('dataTable');
      var rowCount = table.rows.length;
		//alert(rowCount);
	    
		var sr_no1 = new Array();
		var name_of_assets1 = new Array();
		var book_value1 = new Array();
		var market_value1 = new Array();
		var mode_of_distribution1 = new Array();
		
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
			
				
				
	  
	  			  sr_no1.push(txtBox1);
	              name_of_assets1.push(txtBox2);
				  book_value1.push(txtBox3);
				  market_value1.push(txtBox4);
				  mode_of_distribution1.push(txtBox5);
				  
				 


				}
	////////////////////////////////////////////////////////////////
	var table = document.getElementById('dataTable1');
      var rowCount = table.rows.length;
		//alert(rowCount);
	    
		var sr_no2 = new Array();
		var name_of_liabilities = new Array();
		var book_value2 = new Array();
		var market_value2 = new Array();
		var mode_of_distribution2 = new Array();
		
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
			
				
				
	  
	  			  sr_no2.push(txtBox1);
	              name_of_liabilities.push(txtBox2);
				  book_value2.push(txtBox3);
				  market_value2.push(txtBox4);
				  mode_of_distribution2.push(txtBox5);
				  
				 


				}
	
$.post('../controller/update_dissolution.php', { pd_no:pd_no ,date:date,token_no:token_no, name_partnership_firm:name_partnership_firm , date_diss:date_diss , reasion_diss:reasion_diss , detail_of_diss:detail_of_diss , rdb_firm_regi:rdb_firm_regi , obtain_ori_partnership_deed:obtain_ori_partnership_deed , address_firm1:address_firm1,address_firm2:address_firm2,address_firm3:address_firm3,address_firm4:address_firm4,city:city,state:state,pincode:pincode , pro_sharing_ratio:pro_sharing_ratio , signed_all_partners:signed_all_partners , estimated_charges:estimated_charges , prepared_by:prepared_by , work_done_by:work_done_by,'sr_no1[]':sr_no1,'name_of_assets1[]':name_of_assets1,'book_value1[]':book_value1,'market_value1[]':market_value1,'mode_of_distribution1[]':mode_of_distribution1,'sr_no2[]':sr_no2,'name_of_liabilities[]':name_of_liabilities,'book_value2[]':book_value2,'market_value2':market_value2,'mode_of_distribution2':mode_of_distribution2 }, 
function(data){
$('#error').text(data);
});
		
}
////////////////////////////////////////////Code For Validation/////////////

function validate_gift_deed()
	{
	  var a = document.getElementById("txt_gd_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_person_giving_gift").value;
	  var e = document.getElementById("txt_residential_address").value;
	  
	  var btn = document.getElementById("btn_add_gift_deed");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
		
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='')
	  { 
	    btn.disabled = true;
		//btn_creat_task.style.display ='block' ;
	   // bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
	  }
	}
//////////////////////////////////Code For Form Add gift deed//////////////
function add_gift_deed(){
	    if(validate_generic_remark_compulsory()==false)
       {return false ;}
       validate_gift_deed();
       var gd_no = $("#txt_gd_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var date = $("#txt_date").val();
	   var name_of_the_person_giving_gift = $("#txt_name_of_the_person_giving_gift").val();
	   //var name_of_beneficiaries = $("#txt_name_of_beneficiaries").val();
	   var age_of_person = $("#txt_age_of_person").val();
 
	   var residential_address = $("#txt_residential_address").val();
	   var residential_address2 = $("#txt_residential_address2").val();
	   var residential_address3 = $("#txt_residential_address3").val();
	   var residential_address4 = $("#txt_residential_address4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var pincode = $("#txt_pincode").val();
	   
	   var reason_for_gift = $("#txt_reason_for_gift").val();
	   //var relation_with_person = $("#txt_relation_with_person").val();
	   //var status = $("#cmb_status").val();
	  
		  
		 var ownership_and_possession = '';
		 for (var i=0; i < document.frm_gift_deed.rdb_ownership_and_possession.length; i++)
  		 {
   			if (document.frm_gift_deed.rdb_ownership_and_possession[i].checked)
     		 {
       			 ownership_and_possession = document.frm_gift_deed.rdb_ownership_and_possession[i].value;
     		 }
   		}
		
	  // var stamp_paper = $("#txt_stamp_paper").val();
	  
	   var stamp_paper = '';
		 for (var i=0; i < document.frm_gift_deed.rdb_stamp_paper.length; i++)
  		 {
   			if (document.frm_gift_deed.rdb_stamp_paper[i].checked)
     		 {
       			 stamp_paper = document.frm_gift_deed.rdb_stamp_paper[i].value;
     		 }
   		}
		
		
	   var witness = $("#txt_witness").val();
	   var witness1 = $("#txt_witness1").val();
	   
	    var gift_registered = '';
		 for (var i=0; i < document.frm_gift_deed.rdb_gift_registered.length; i++)
  		 {
   			if (document.frm_gift_deed.rdb_gift_registered[i].checked)
     		 {
       			 gift_registered = document.frm_gift_deed.rdb_gift_registered[i].value;
     		 }
   		}
	   var estimated_charges = $("#txt_estimated_charges").val();
	  
	   var bill_no = $("#txt_bill_no").val();
	   var bill_date = $("#txt_bill_date").val();
	   var amount = $("#txt_amount").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();	
	   var approved_by = $("#txt_approved_by").val();	
		
	   var client_code = $("#txt_client_code").val();
	   var year = $("#txt_finacial_year").val();	
	   var pan_number = $("#txt_pan_number").val();	
	   var ownership_and_possession_gift = $("#txt_ownership_and_possession").val();
       
	   var table = document.getElementById('dataTable');
       var rowCount = table.rows.length;
		
	    
		var sr_no = new Array();
		var gift_to_be_given = new Array();
		var details = new Array();
		var movable_inmovable = new Array();
		var category = new Array();
		var approx_value = new Array();
		var valued_by = new Array();
	    var beneficiery_to_whom_gift_is_given = new Array();
	    var relation_with_beneficiery = new Array();
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				var txtBox7 = row.cells[7].childNodes[0].value;
				var txtBox8 = row.cells[8].childNodes[0].value;
				var txtBox9 = row.cells[9].childNodes[0].value;
				
	  
	  			  sr_no.push(txtBox1);
	              gift_to_be_given.push(txtBox2);
				  details.push(txtBox3);
				  movable_inmovable.push(txtBox4);
				  category.push(txtBox5);
				  approx_value.push(txtBox6);
				  valued_by.push(txtBox7);
				  beneficiery_to_whom_gift_is_given.push(txtBox8);
				  relation_with_beneficiery.push(txtBox9);
				 


				}
  
$.post('../controller/add_gift_deed.php', {gd_no:gd_no, token_no:token_no, date:date, name_of_the_person_giving_gift:name_of_the_person_giving_gift,age_of_person:age_of_person, residential_address:residential_address,residential_address2:residential_address2, residential_address3:residential_address3,residential_address4:residential_address4,city:city,state:state,pincode:pincode,reason_for_gift:reason_for_gift, ownership_and_possession:ownership_and_possession, stamp_paper:stamp_paper, witness:witness, witness1:witness1, gift_registered:gift_registered, estimated_charges:estimated_charges,bill_no:bill_no, bill_date:bill_date, amount:amount, prepared_by:prepared_by, work_done_by:work_done_by, approved_by:approved_by,client_code:client_code,year:year,pan_number:pan_number,ownership_and_possession_gift:ownership_and_possession_gift,'sr_no[]':sr_no,'gift_to_be_given[]':gift_to_be_given,'details[]':details,'movable_inmovable[]':movable_inmovable,'category[]':category,'approx_value[]':approx_value,'valued_by[]':valued_by,'beneficiery_to_whom_gift_is_given[]':beneficiery_to_whom_gift_is_given,'relation_with_beneficiery[]':relation_with_beneficiery}, function(data){
				$('#error').text(data);
});
}
////////////////////////////////////////////////////Code For Update Validation//////////////////////////////////////
function button_enable_update_gift_deed()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_gift_deed');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
//////////////////////////////Code For Update Gift Deed/////////////////////////
function update_gift_deed(){
	  
	   if(validate_generic_remark_compulsory()==false)
       {return false ;}
	   
       button_enable_update_gift_deed();
	   
       var gd_no = $("#txt_gd_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var date = $("#txt_date").val();
	   var name_of_the_person_giving_gift = $("#txt_name_of_the_person_giving_gift").val();
	   //var name_of_beneficiaries = $("#txt_name_of_beneficiaries").val();
	   var age_of_person = $("#txt_age_of_person").val();
	   var residential_address = $("#txt_residential_address").val();
	   var residential_address2 = $("#txt_residential_address2").val();
	   var residential_address3 = $("#txt_residential_address3").val();
	   var residential_address4 = $("#txt_residential_address4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var pincode = $("#txt_pincode").val();

	   var reason_for_gift = $("#txt_reason_for_gift").val();
	   //var relation_with_person = $("#txt_relation_with_person").val();
	   //var status = $("#cmb_status").val();
	/*  if(status == 'Complete')
	  {
		  document.getElementById("btn_complete_work").disabled=false;
		  document.getElementById("btn_update_gift_deed").disabled=true;
	  }
	  else
	  {
		  document.getElementById("btn_complete_work").disabled=true;
		  document.getElementById("btn_update_gift_deed").disabled=false;
	  }*/
		  var ownership_and_possession = '';
		 for (var i=0; i < document.frm_gift_deed.rdb_ownership_and_possession.length; i++)
  		 {
   			if (document.frm_gift_deed.rdb_ownership_and_possession[i].checked)
     		 {
       			 ownership_and_possession = document.frm_gift_deed.rdb_ownership_and_possession[i].value;
     		 }
   		}

	   //var stamp_paper = $("#txt_stamp_paper").val();
	    var stamp_paper = '';
		 for (var i=0; i < document.frm_gift_deed.rdb_stamp_paper.length; i++)
  		 {
   			if (document.frm_gift_deed.rdb_stamp_paper[i].checked)
     		 {
       			 stamp_paper = document.frm_gift_deed.rdb_stamp_paper[i].value;
     		 }
   		}
	   var witness = $("#txt_witness").val();
	   var witness1 = $("#txt_witness1").val();
	   
	    var gift_registered = '';
		 for (var i=0; i < document.frm_gift_deed.rdb_gift_registered.length; i++)
  		 {
   			if (document.frm_gift_deed.rdb_gift_registered[i].checked)
     		 {
       			 gift_registered = document.frm_gift_deed.rdb_gift_registered[i].value;
     		 }
   		}
	   var estimated_charges = $("#txt_estimated_charges").val();
	  
	   var bill_no = $("#txt_bill_no").val();
	   var bill_date = $("#txt_bill_date").val();
	   var amount = $("#txt_amount").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();	
	   var approved_by = $("#txt_approved_by").val();
	   var ownership_and_possession_gift = $("#txt_ownership_and_possession").val();
	  
	  var complete_token = document.getElementById('btn_complete_token');
      var update_button = document.getElementById('btn_update_gift_deed');
      var btn_creat_task = document.getElementById('bt_create_task');
      var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}

     var table = document.getElementById('dataTable');
       var rowCount = table.rows.length;
		
	   
		var sr_no = new Array();
		var gift_to_be_given = new Array();
		var details = new Array();
		var movable_inmovable = new Array();
		var category = new Array();
		var approx_value = new Array();
		var valued_by = new Array();
	    var beneficiery_to_whom_gift_is_given = new Array();
	    var relation_with_beneficiery = new Array();
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				var txtBox7 = row.cells[7].childNodes[0].value;
				var txtBox8 = row.cells[8].childNodes[0].value;
				var txtBox9 = row.cells[9].childNodes[0].value;
				
	  
	  			  sr_no.push(txtBox1);
	              gift_to_be_given.push(txtBox2);
				  details.push(txtBox3);
				  movable_inmovable.push(txtBox4);
				  category.push(txtBox5);
				  approx_value.push(txtBox6);
				  valued_by.push(txtBox7);
				  beneficiery_to_whom_gift_is_given.push(txtBox8);
				  relation_with_beneficiery.push(txtBox9);
				 

				}
  

$.post('../controller/update_gift_deed.php', {gd_no:gd_no, token_no:token_no, date:date, name_of_the_person_giving_gift:name_of_the_person_giving_gift,age_of_person:age_of_person,residential_address:residential_address,residential_address2:residential_address2, residential_address3:residential_address3,residential_address4:residential_address4,city:city,state:state,pincode:pincode, reason_for_gift:reason_for_gift, ownership_and_possession:ownership_and_possession, stamp_paper:stamp_paper, witness:witness, witness1:witness1, gift_registered:gift_registered, estimated_charges:estimated_charges,bill_no:bill_no, bill_date:bill_date, amount:amount, prepared_by:prepared_by, work_done_by:work_done_by, approved_by:approved_by,ownership_and_possession_gift:ownership_and_possession_gift,'sr_no[]':sr_no,'gift_to_be_given[]':gift_to_be_given,'details[]':details,'movable_inmovable[]':movable_inmovable,'category[]':category,'approx_value[]':approx_value,'valued_by[]':valued_by,'beneficiery_to_whom_gift_is_given[]':beneficiery_to_whom_gift_is_given,'relation_with_beneficiery[]':relation_with_beneficiery}, function(data){
				$('#error').text(data);
});
}
////////////////////////////////////////Code For Add Will Validation////////////////
function validate_will()
	{
	  var a = document.getElementById("txt_w_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_residential_address").value;
  
	  var btn = document.getElementById("btn_add_will");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
		
		
	  if(a!='' && b!='' && c!='select' && d!='')
	  { 
	    btn.disabled = true;
		//btn_creat_task.style.display ='block' ;
	    //bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
	  }
	}
///////////////////////////////////////////////////////////////Code for Add Form Will //////////////////////////////////////////////////////////
function add_will(){
	   
	   if(validate_generic_remark_compulsory()==false)
       {return false ;}
	   
       validate_will();
       var will_no = $("#txt_w_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var date = $("#txt_date").val();
	   var name_of_person = $("#txt_name_of_person").val();
	   //var beneficiaries_name = $("#txt_beneficiaries_name").val();
	   var person_age = $("#txt_person_age").val();
	   
	   var residential_address = $("#txt_residential_address").val();
	   var residential_address2 = $("#txt_residential_address2").val();
	   var residential_address3 = $("#txt_residential_address3").val();
	   var residential_address4 = $("#txt_residential_address4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var pincode = $("#txt_pincode").val();
	   
	   var reason_for_making_will = $("#txt_reason_for_making_will").val();
	   //var details_of_fixed_assets = $("#txt_details_of_fixed_assets").val();
	  // var details_of_fixed_investment = $("#txt_details_of_fixed_investment").val();
	   var details_of_loan = $("#txt_details_of_loan").val();
		  
		 var nomination_made = '';
		 for (var i=0; i < document.frm_will.rdb_nomination_made.length; i++)
  		 {
   			if (document.frm_will.rdb_nomination_made[i].checked)
     		 {
       			 nomination_made = document.frm_will.rdb_nomination_made[i].value;
     		 }
   		}
		
	   var nomination_name = $("#txt_nomination_name").val();
	   
	   var medical_certificate = '';
		 for (var i=0; i < document.frm_will.rdb_medical_certificate.length; i++)
  		 {
   			if (document.frm_will.rdb_medical_certificate[i].checked)
     		 {
       			 medical_certificate = document.frm_will.rdb_medical_certificate[i].value;
     		 }
   		}
	   
	  // var medical_certificate = $("#txt_medical_certificate").val();
	   var estimated_charges = $("#txt_estimated_charges").val();
	   //var details_of_all_bank_accounts = $("#txt_details_of_all_bank_accounts").val();
	   var details_of_cash_in_hand = $("#txt_details_of_cash_in_hand").val();
	   //var relationship_with_beneficiaries = $("#txt_relationship_with_beneficiaries").val();
		
		
		var previous_will = '';
		 for (var i=0; i < document.frm_will.rdb_previous_will.length; i++)
  		 {
   			if (document.frm_will.rdb_previous_will[i].checked)
     		 {
       			 previous_will = document.frm_will.rdb_previous_will[i].value;
     		 }
   		}
		
	   var why_changes_required = $("#txt_why_changes_required").val();
	   var executor_of_will = $("#txt_executor_of_will").val();
	   var custody_of_will = $("#txt_custody_of_will").val();
	   //var witness = $("#txt_witness").val();
	   var bill_no = $("#txt_bill_no").val();
	   var bill_date = $("#txt_bill_date").val();
	   var amount = $("#txt_amount").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();	
	   var approved_by = $("#txt_approved_by").val();	
		        
	   var client_code = $("#txt_client_code").val();
	   var year = $("#txt_finacial_year").val();	
	   var pan_number = $("#txt_pan_number").val();	
   
       var table = document.getElementById('dataTable');
       var rowCount = table.rows.length;
		
	    
		var sr_no = new Array();
		var name_of_bank = new Array();
		var bank_account_no = new Array();
		var amount = new Array();
		var nominee = new Array();
		
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				
				
	  			  sr_no.push(txtBox1);
	              name_of_bank.push(txtBox2);
				  bank_account_no.push(txtBox3);
				  amount.push(txtBox4);
				  nominee.push(txtBox5);
				

				}
        
		
	  var table = document.getElementById('dataTable1');
      var rowCount = table.rows.length;
		
	    
		var sir_no1 = new Array();
		var name_of_assets1 = new Array();
		var closing_book_value1 = new Array();
		var market_value1 = new Array();
		var name_of_nominee1 = new Array();
		var benficiery_transferred1 = new Array();
		var relation_with_benficiery1 = new Array();
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				var txtBox7 = row.cells[7].childNodes[0].value;
				
				
	  
	  			  sir_no1.push(txtBox1);
	              name_of_assets1.push(txtBox2);
				  closing_book_value1.push(txtBox3);
				  market_value1.push(txtBox4);
				  name_of_nominee1.push(txtBox5);
				  benficiery_transferred1.push(txtBox6);
				  relation_with_benficiery1.push(txtBox7);
				 


				}
				
		 var table = document.getElementById('dataTable2');
         var rowCount = table.rows.length;
		
	    
		var sir_no2 = new Array();
		var name_of_liability2 = new Array();
		var closing_book_value2 = new Array();
		var market_value2 = new Array();
		var name_of_nominee2 = new Array();
		var benficiery_transferred2 = new Array();
		var relation_with_benficiery2 = new Array();
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				var txtBox7 = row.cells[7].childNodes[0].value;
				
				
	  
	  			  sir_no2.push(txtBox1);
	              name_of_liability2.push(txtBox2);
				  closing_book_value2.push(txtBox3);
				  market_value2.push(txtBox4);
				  name_of_nominee2.push(txtBox5);
				  benficiery_transferred2.push(txtBox6);
				  relation_with_benficiery2.push(txtBox7);
				 


				}
$.post('../controller/add_will.php', {will_no:will_no, token_no:token_no, date:date, name_of_person:name_of_person, person_age:person_age, residential_address:residential_address,residential_address2:residential_address2, residential_address3:residential_address3,residential_address4:residential_address4,city:city,state:state,pincode:pincode, reason_for_making_will:reason_for_making_will, details_of_loan:details_of_loan, nomination_made:nomination_made, nomination_name:nomination_name, medical_certificate:medical_certificate, estimated_charges:estimated_charges, details_of_cash_in_hand:details_of_cash_in_hand, previous_will:previous_will, why_changes_required:why_changes_required, executor_of_will:executor_of_will, custody_of_will:custody_of_will, bill_no:bill_no, bill_date:bill_date, amount:amount, prepared_by:prepared_by, work_done_by:work_done_by, approved_by:approved_by,client_code:client_code,year:year,pan_number:pan_number,'sr_no[]':sr_no,'name_of_bank[]':name_of_bank,'bank_account_no[]':bank_account_no,'amount[]':amount,'nominee[]':nominee,'sir_no1[]':sir_no1,'name_of_assets1[]':name_of_assets1,'closing_book_value1[]':closing_book_value1,'market_value1[]':market_value1,'name_of_nominee1[]':name_of_nominee1,'benficiery_transferred1[]':benficiery_transferred1,'relation_with_benficiery1[]':relation_with_benficiery1,'sir_no2[]':sir_no2,'name_of_liability2[]':name_of_liability2,'closing_book_value2[]':closing_book_value2,'market_value2[]':market_value2,'name_of_nominee2[]':name_of_nominee2,'benficiery_transferred2[]':benficiery_transferred2,'relation_with_benficiery2[]':relation_with_benficiery2}, function(data){
				$('#error').text(data);
});
}
////////////////////////////////Code for Update Validation////////////////////////////////////////////////
function button_enable_update_will()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_will');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
/////////////////////////////Code Update Will///////////////////////////////////////////////////////////
function update_will(){
       
	   if(validate_generic_remark_compulsory()==false)
       {return false ;}
	   
       button_enable_update_will();
       var will_no = $("#txt_w_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var date = $("#txt_date").val();
	   var name_of_person = $("#txt_name_of_person").val();
	   //var beneficiaries_name = $("#txt_beneficiaries_name").val();
	   var person_age = $("#txt_person_age").val();
	   var residential_address = $("#txt_residential_address").val();
	   var reason_for_making_will = $("#txt_reason_for_making_will").val();
	   var details_of_fixed_assets = $("#txt_details_of_fixed_assets").val();
	   var details_of_fixed_investment = $("#txt_details_of_fixed_investment").val();
	   var details_of_loan = $("#txt_details_of_loan").val();
		  
		 var nomination_made = '';
		 for (var i=0; i < document.frm_will.rdb_nomination_made.length; i++)
  		 {
   			if (document.frm_will.rdb_nomination_made[i].checked)
     		 {
       			 nomination_made = document.frm_will.rdb_nomination_made[i].value;
     		 }
   		}
		
	   var nomination_name = $("#txt_nomination_name").val();
	   
	    var medical_certificate = '';
		 for (var i=0; i < document.frm_will.rdb_medical_certificate.length; i++)
  		 {
   			if (document.frm_will.rdb_medical_certificate[i].checked)
     		 {
       			 medical_certificate = document.frm_will.rdb_medical_certificate[i].value;
     		 }
   		}
	   
	   //var medical_certificate = $("#txt_medical_certificate").val();
	   var estimated_charges = $("#txt_estimated_charges").val();
	   var details_of_all_bank_accounts = $("#txt_details_of_all_bank_accounts").val();
	   var details_of_cash_in_hand = $("#txt_details_of_cash_in_hand").val();
	   var relationship_with_beneficiaries = $("#txt_relationship_with_beneficiaries").val();
		
		
		var previous_will = '';
		 for (var i=0; i < document.frm_will.rdb_previous_will.length; i++)
  		 {
   			if (document.frm_will.rdb_previous_will[i].checked)
     		 {
       			 previous_will = document.frm_will.rdb_previous_will[i].value;
     		 }
   		}
		
	   var why_changes_required = $("#txt_why_changes_required").val();
	   var executor_of_will = $("#txt_executor_of_will").val();
	   var custody_of_will = $("#txt_custody_of_will").val();
	   var witness = $("#txt_witness").val();
	   var bill_no = $("#txt_bill_no").val();
	   var bill_date = $("#txt_bill_date").val();
	   var amount = $("#txt_amount").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();	
	   var approved_by = $("#txt_approved_by").val();	
		
       var table = document.getElementById('dataTable');
       var rowCount = table.rows.length;
		
	    
		var sr_no = new Array();
		var name_of_bank = new Array();
		var bank_account_no = new Array();
		var amount = new Array();
		var nominee = new Array();
		
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				
				
	  			  sr_no.push(txtBox1);
	              name_of_bank.push(txtBox2);
				  bank_account_no.push(txtBox3);
				  amount.push(txtBox4);
				  nominee.push(txtBox5);
				

				}
        
		
	  var table = document.getElementById('dataTable1');
      var rowCount = table.rows.length;
		
	    
		var sir_no1 = new Array();
		var name_of_assets1 = new Array();
		var closing_book_value1 = new Array();
		var market_value1 = new Array();
		var name_of_nominee1 = new Array();
		var benficiery_transferred1 = new Array();
		var relation_with_benficiery1 = new Array();
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				var txtBox7 = row.cells[7].childNodes[0].value;
				
				
	  
	  			  sir_no1.push(txtBox1);
	              name_of_assets1.push(txtBox2);
				  closing_book_value1.push(txtBox3);
				  market_value1.push(txtBox4);
				  name_of_nominee1.push(txtBox5);
				  benficiery_transferred1.push(txtBox6);
				  relation_with_benficiery1.push(txtBox7);
				 


				}
				
		 var table = document.getElementById('dataTable2');
         var rowCount = table.rows.length;
		
	    
		var sir_no2 = new Array();
		var name_of_liability2 = new Array();
		var closing_book_value2 = new Array();
		var market_value2 = new Array();
		var name_of_nominee2 = new Array();
		var benficiery_transferred2 = new Array();
		var relation_with_benficiery2 = new Array();
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				var txtBox7 = row.cells[7].childNodes[0].value;
				
				
	  
	  			  sir_no2.push(txtBox1);
	              name_of_liability2.push(txtBox2);
				  closing_book_value2.push(txtBox3);
				  market_value2.push(txtBox4);
				  name_of_nominee2.push(txtBox5);
				  benficiery_transferred2.push(txtBox6);
				  relation_with_benficiery2.push(txtBox7);
				 

				}
   
$.post('../controller/update_will.php', {will_no:will_no, token_no:token_no, date:date, name_of_person:name_of_person, person_age:person_age, residential_address:residential_address, reason_for_making_will:reason_for_making_will, details_of_fixed_assets:details_of_fixed_assets, details_of_fixed_investment:details_of_fixed_investment, details_of_loan:details_of_loan, nomination_made:nomination_made, nomination_name:nomination_name, medical_certificate:medical_certificate, estimated_charges:estimated_charges, details_of_all_bank_accounts:details_of_all_bank_accounts, details_of_cash_in_hand:details_of_cash_in_hand, relationship_with_beneficiaries:relationship_with_beneficiaries, previous_will:previous_will, why_changes_required:why_changes_required, executor_of_will:executor_of_will, custody_of_will:custody_of_will, witness:witness, bill_no:bill_no, bill_date:bill_date, amount:amount, prepared_by:prepared_by, work_done_by:work_done_by, approved_by:approved_by,'sr_no[]':sr_no,'name_of_bank[]':name_of_bank,'bank_account_no[]':bank_account_no,'amount[]':amount,'nominee[]':nominee,'sir_no1[]':sir_no1,'name_of_assets1[]':name_of_assets1,'closing_book_value1[]':closing_book_value1,'market_value1[]':market_value1,'name_of_nominee1[]':name_of_nominee1,'benficiery_transferred1[]':benficiery_transferred1,'relation_with_benficiery1[]':relation_with_benficiery1,'sir_no2[]':sir_no2,'name_of_liability2[]':name_of_liability2,'closing_book_value2[]':closing_book_value2,'market_value2[]':market_value2,'name_of_nominee2[]':name_of_nominee2,'benficiery_transferred2[]':benficiery_transferred2,'relation_with_benficiery2[]':relation_with_benficiery2}, function(data){
				$('#error').text(data);
});
}
//////////////////////////////////////////////////Validation for add Digital Signature///////////////////
function validatedigital_signature()
	{
	  
	  var a = document.getElementById("txt_ds_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name").value;
	  var e = document.getElementById("txt_name_father").value;
	  var f = document.getElementById("txt_date_birth").value;
	  var g = document.getElementById("txt_address_1").value;
	  
	  var btn = document.getElementById("btn_digital_signature");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='')
	  { 
	    btn_creat_task.style.display ='block' ;
	   // bt_save.style.display ='none';
	   // btn.disabled = true;
	  }
	  else
	  {
	    btn.disabled = false;
	  }
	}
////////////////////////////////////////Code Add Form Digital signature////////////////////////////
function add_digital_signature()
{  
    if(validate_generic_remark_compulsory()==false)
       {
		   return false ;
	   }
	
	validatedigital_signature();
	var ds_no = $("#txt_ds_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name = $("#txt_name").val();
	var name_father = $("#txt_name_father").val();
	var date_birth = $("#txt_date_birth").val();
	var address_1 = $("#txt_address_1").val();
	var address_2 = $("#txt_address_2").val();
	var address_3 = $("#txt_address_3").val();
	var address_4 = $("#txt_address_4").val();
	var city = $("#txt_city").val();
	var pin_code = $("#txt_pin_code").val();
	var state = $("#txt_state").val();
	var election_card = '';
		
   			if (document.frm_add_digital_signature.election_card.checked == true)
     		 {
       			 election_card = document.frm_add_digital_signature.election_card.value;
     		 }
   		
	var latest_electricity_bill = '';
		
   			if (document.frm_add_digital_signature.latest_electricity_bill.checked == true)
     		 {
       			 latest_electricity_bill = document.frm_add_digital_signature.latest_electricity_bill.value;
     		 }	
		
	var passport = '';
		
   			if (document.frm_add_digital_signature.passport.checked == true)
     		 {
       			 passport = document.frm_add_digital_signature.passport.value;
     		 }
   		
	var bank_account_passport = '';
		
   			if (document.frm_add_digital_signature.bank_account_passport.checked == true)
     		 {
       			 bank_account_passport = document.frm_add_digital_signature.bank_account_passport.value;
     		 }	
	
	var main_page_transaction_page = '';
		
   			if (document.frm_add_digital_signature.main_page_transaction_page.checked == true)
     		 {
       			 main_page_transaction_page = document.frm_add_digital_signature.main_page_transaction_page.value;
     		 }	
			 
	var other = '';
		
   			if (document.frm_add_digital_signature.other.checked == true)
     		 {
       			 other = document.frm_add_digital_signature.other.value;
     		 }	
	var txt_other = $("#txt_other").val();
	var radio_proof_id = '';
        for (var i=0; i < document.frm_add_digital_signature.radio_proof_id.length; i++)
  		 {
   			if (document.frm_add_digital_signature.radio_proof_id[i].checked)
     		 {
       			 radio_proof_id = document.frm_add_digital_signature.radio_proof_id[i].value;
     		 }
   		}
		
    var radio_photographs_signatory = '';
        for (var i=0; i < document.frm_add_digital_signature.radio_photographs_signatory.length; i++)
  		 {
   			if (document.frm_add_digital_signature.radio_photographs_signatory[i].checked)
     		 {
       			 radio_photographs_signatory = document.frm_add_digital_signature.radio_photographs_signatory[i].value;
     		 }
   		}
		
	
    var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	var cust_code=$("#txt_client_code").val();
	var year=$("#txt_finacial_year").val();

        var pan_number=$("#txt_pan_number").val();

	
$.post('../controller/add_digital_signature.php', {ds_no:ds_no,date:date,token_no:token_no,name:name,name_father:name_father,date_birth:date_birth,address_1:address_1,address_2:address_2,address_3:address_3,address_4:address_4,city:city,pin_code:pin_code,state:state,election_card:election_card,latest_electricity_bill:latest_electricity_bill,passport:passport,bank_account_passport:bank_account_passport,main_page_transaction_page:main_page_transaction_page,other:other,txt_other:txt_other,radio_proof_id:radio_proof_id,radio_photographs_signatory:radio_photographs_signatory,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by ,cust_code:cust_code,year:year,pan_number:pan_number}, 
function(data){
$('#error').text(data);
});	
}
///////////////////////////////////////Code For Update Validation//////////////////////////////////
function button_enable_update_digital_signature()
{
 var a = document.getElementById("txt_name_father").value;
 var b = document.getElementById("txt_date_birth").value;
// var c = document.getElementById("cmb_token_no").value;
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_digital_signature');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	if(a!='' && b!='' )
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	else
	{
	    btn.disabled = false;
	 }
		  
}
//////////////////////////////////Code For Update Digital signature form////////////////////////
function update_digital_signature()
{  
    if(validate_generic_remark_compulsory()==false)
       {
		   return false ;}
    button_enable_update_digital_signature();
	var ds_no = $("#txt_ds_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name = $("#txt_name").val();
	var name_father = $("#txt_name_father").val();
	var date_birth = $("#txt_date_birth").val();
	var address_1 = $("#txt_address_1").val();
	var address_2 = $("#txt_address_2").val();
	var address_3 = $("#txt_address_3").val();
	var address_4 = $("#txt_address_4").val();
	var city = $("#txt_city").val();
	var pin_code = $("#txt_pin_code").val();
	var state = $("#txt_state").val();

	
	var election_card = '';
		
   			if (document.frm_update_digital_signature.election_card.checked == true)
     		 {
       			 election_card = document.frm_update_digital_signature.election_card.value;
     		 }
   		
	var latest_electricity_bill = '';
		
   			if (document.frm_update_digital_signature.latest_electricity_bill.checked == true)
     		 {
       			 latest_electricity_bill = document.frm_update_digital_signature.latest_electricity_bill.value;
     		 }	
		
	var passport = '';
		
   			if (document.frm_update_digital_signature.passport.checked == true)
     		 {
       			 passport = document.frm_update_digital_signature.passport.value;
     		 }
   		
	var bank_account_passport = '';
		
   			if (document.frm_update_digital_signature.bank_account_passport.checked == true)
     		 {
       			 bank_account_passport = document.frm_update_digital_signature.bank_account_passport.value;
     		 }	
	
	var main_page_transaction_page = '';
		
   			if (document.frm_update_digital_signature.main_page_transaction_page.checked == true)
     		 {
       			 main_page_transaction_page = document.frm_update_digital_signature.main_page_transaction_page.value;
     		 }	
	
	var other = '';
		
   			if (document.frm_update_digital_signature.other.checked == true)
     		 {
       			 other = document.frm_update_digital_signature.other.value;
     		 }	
	var txt_other = $("#txt_other").val();
	
	var radio_proof_id = '';
        for (var i=0; i < document.frm_update_digital_signature.radio_proof_id.length; i++)
  		 {
   			if (document.frm_update_digital_signature.radio_proof_id[i].checked)
     		 {
       			 radio_proof_id = document.frm_update_digital_signature.radio_proof_id[i].value;
     		 }
   		}
		
    var radio_photographs_signatory = '';
        for (var i=0; i < document.frm_update_digital_signature.radio_photographs_signatory.length; i++)
  		 {
   			if (document.frm_update_digital_signature.radio_photographs_signatory[i].checked)
     		 {
       			 radio_photographs_signatory = document.frm_update_digital_signature.radio_photographs_signatory[i].value;
     		 }
   		}
		
	
    var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
$.post('../controller/update_digital_signature.php', {ds_no:ds_no,date:date,token_no:token_no,name:name,name_father:name_father,date_birth:date_birth,address_1:address_1,address_2:address_2,address_3:address_3,address_4:address_4,city:city,pin_code:pin_code,state:state,election_card:election_card,latest_electricity_bill:latest_electricity_bill,passport:passport,bank_account_passport:bank_account_passport,main_page_transaction_page:main_page_transaction_page,other:other,txt_other:txt_other,radio_proof_id:radio_proof_id,radio_photographs_signatory:radio_photographs_signatory,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by }, 
function(data){
$('#error').text(data);
});
	
	
}
/////////////////////////////////////////////////Validation for add Shop act registration//////////////////
function validate_shop_act_regi()
{
      var a = document.getElementById("txt_sar_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_firm").value;
	  var e = document.getElementById("radio_constitution").value;
	  var f = document.getElementById("txt_name_of_authorised_signatory").value;
	 
	  
	  var btn = document.getElementById("btn_shop_act_regi");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	   var radio_constitution = '';
		for (var i=0; i < document.frm_shop_act_regi.radio_constitution.length; i++)
  		 {
   			if (document.frm_shop_act_regi.radio_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_shop_act_regi.radio_constitution[i].value;
     		 }
   		}
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && radio_constitution!='')
	  { 
	   
	    btn.disabled = true;
		//btn_creat_task.style.display ='block' ;
	   // bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
	  }
}
///////////////////////////////////////	Code For Add shop act registration////////////////////
function shop_act_regi()
{   
     if(validate_generic_remark_compulsory()==false)
       {return false ;}
	validate_shop_act_regi();
	var sar_no = $("#txt_sar_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_firm = $("#txt_name_of_firm").val();
	
	var radio_constitution = '';
		for (var i=0; i < document.frm_shop_act_regi.radio_constitution.length; i++)
  		 {
   			if (document.frm_shop_act_regi.radio_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_shop_act_regi.radio_constitution[i].value;
     		 }
   		}
	
	var name_of_authorised_signatory = $("#txt_name_of_authorised_signatory").val();
	var address1 = $("#txt_address1").val();
	var address2 = $("#txt_address2").val();
	var address3 = $("#txt_address3").val();
	var address4 = $("#txt_address4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pincode").val();
	var nature_of_business = $("#txt_nature_of_business").val();
	var pan_of_company = $("#txt_pan_of_company").val();
	var penalty = $("#txt_penalty").val();
	var finacial_year = $("#txt_finacial_year").val();
	
	var electricity_bill_owned = '';
		
   			if (document.frm_shop_act_regi.electricity_bill_owned.checked == true)
     		 {
       			 electricity_bill_owned = document.frm_shop_act_regi.electricity_bill_owned.value;
     		 }
   		
	var muncipal_tax_reciept_owned = '';
		
   			if (document.frm_shop_act_regi.muncipal_tax_reciept_owned.checked == true)
     		 {
       			 muncipal_tax_reciept_owned = document.frm_shop_act_regi.muncipal_tax_reciept_owned.value;
     		 }	
			 
	var index_2 = '';
		
   			if (document.frm_shop_act_regi.chk_index_2.checked == true)
     		 {
       			 index_2 = document.frm_shop_act_regi.chk_index_2.value;
     		 }			 
		
	var other_owned_proof = $("#txt_other_owned_proof").val();
	
	var electricity_bill_rented = '';
		
   			if (document.frm_shop_act_regi.electricity_bill_rented.checked == true)
     		 {
       			 electricity_bill_rented = document.frm_shop_act_regi.electricity_bill_rented.value;
     		 }	
			 		 
	var muncipal_tax_reciept_rented = '';
		if (document.frm_shop_act_regi.muncipal_tax_reciept_rented.checked== true)
     		 {
       			 muncipal_tax_reciept_rented = document.frm_shop_act_regi.muncipal_tax_reciept_rented.value;
				 
     		 }
   	
	var rent_agreement = '';
		
   			if (document.frm_shop_act_regi.chk_rent_agreement.checked == true)
     		 {
       			 rent_agreement = document.frm_shop_act_regi.chk_rent_agreement.value;
				 
     		 }
			 
			 
			 
	var noc = '';	
   	if (document.frm_shop_act_regi.chk_noc.checked == true)
     		 {
       			 noc = document.frm_shop_act_regi.chk_noc.value;
     		 }	
			 
			 
    var certificate_rented = '';
	
   			if (document.frm_shop_act_regi.certificate_rented.checked == true)
     		 {
       			 certificate_rented = document.frm_shop_act_regi.certificate_rented.value;
				 
     		 }
   	
			
	var other_rented_proof = $("#txt_other_rented_proof").val();
	
	var partnership_deed_doc = '';	
   	if (document.frm_shop_act_regi.chk_partnership_deed.checked == true)
     		 {
       			 partnership_deed_doc = document.frm_shop_act_regi.chk_partnership_deed.value;
     		 }	
			 
			 
	var all_partners_address_proff = '';	
   	if (document.frm_shop_act_regi.chk_all_partners_address_proff.checked == true)
     		 {
       			 all_partners_address_proff = document.frm_shop_act_regi.chk_all_partners_address_proff.value;
     		 }	
			 
    var moa_and_aoa = '';	

   	if (document.frm_shop_act_regi.chk_moa_and_aoa.checked == true)
     		 {
       			 moa_and_aoa = document.frm_shop_act_regi.chk_moa_and_aoa.value;
     		 }	
			 
	 var certificate_of_incorporation = '';	
   	 if (document.frm_shop_act_regi.chk_certificate_of_incorporation.checked == true)
     		 {
       			 certificate_of_incorporation = document.frm_shop_act_regi.chk_certificate_of_incorporation.value;
     		 }			 
			 
	 var pan_copies = '';	
   	 if (document.frm_shop_act_regi.chk_pan_copies.checked == true)
     		 {
       			 pan_copies = document.frm_shop_act_regi.chk_pan_copies.value;
     		 }		 
	
	
	var number_of_employees = $("#txt_number_of_employees").val();
	var date_of_commencement_of_business = $("#txt_date_of_commencement_of_business").val();
	var estimated_charges = $("#txt_estimated_charges").val();
	var pan_of_owner_of_premisis = $("#txt_pan_of_owner_of_premisis").val();
	var business_branch = $("#txt_business_branch").val();
	
	var partnership_deed = '';
		for (var i=0; i < document.frm_shop_act_regi.rdb_partnership_deed.length; i++)
  		 {
   			if (document.frm_shop_act_regi.rdb_partnership_deed[i].checked)
     		 {
       			 partnership_deed = document.frm_shop_act_regi.rdb_partnership_deed[i].value;
     		 }
   		}
		
		var private_limited = '';
		for (var i=0; i < document.frm_shop_act_regi.rdb_private_limited.length; i++)
  		 {
   			if (document.frm_shop_act_regi.rdb_private_limited[i].checked)
     		 {
       			 private_limited = document.frm_shop_act_regi.rdb_private_limited[i].value;
     		 }
   		}
		

	var bill_no = $("#txt_bill_no").val();
	var bill_date = $("#txt_bill_date").val();
	var amount_recieved = $("#txt_amount_recieved").val();
	var certificate_recieved_on = $("#txt_certificate_recieved_on").val();
	var shop_act_registration_no = $("#txt_shop_act_registration_no").val();
	var other = $("#txt_other").val();
    var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var approved_by = $("#txt_approved_by").val();
	var cust_code = $("#txt_client_code").val();
	var pan_number = $("#txt_pan_number").val();
	$.post('../controller/add_shop_act_registration.php', {sar_no:sar_no,date:date,token_no:token_no,name_of_firm:name_of_firm, 
radio_constitution:radio_constitution,name_of_authorised_signatory:name_of_authorised_signatory ,address1:address1,address2:address2,address3:address3,address4:address4,city:city,state:state,pin_code:pin_code,nature_of_business:nature_of_business,pan_of_company:pan_of_company,penalty:penalty,electricity_bill_owned:electricity_bill_owned,muncipal_tax_reciept_owned:muncipal_tax_reciept_owned,index_2:index_2,other_owned_proof:other_owned_proof, electricity_bill_rented:electricity_bill_rented,muncipal_tax_reciept_rented:muncipal_tax_reciept_rented , certificate_rented:certificate_rented,rent_agreement:rent_agreement,noc:noc,other_rented_proof:other_rented_proof,number_of_employees:number_of_employees,date_of_commencement_of_business:date_of_commencement_of_business,estimated_charges:estimated_charges, pan_of_owner_of_premisis:pan_of_owner_of_premisis, business_branch:business_branch,partnership_deed:partnership_deed,private_limited:private_limited, bill_no:bill_no,bill_date:bill_date,amount_recieved:amount_recieved , certificate_recieved_on:certificate_recieved_on,shop_act_registration_no:shop_act_registration_no,other:other,prepared_by:prepared_by,work_done_by:work_done_by,approved_by:approved_by,partnership_deed_doc:partnership_deed_doc,all_partners_address_proff:all_partners_address_proff,moa_and_aoa:moa_and_aoa,certificate_of_incorporation:certificate_of_incorporation,pan_copies:pan_copies,cust_code:cust_code,finacial_year:finacial_year,pan_number:pan_number}, 
		   function(data){
				$('#error').text(data);
});	
}
	
	////////////////////////////////////////////////////////////////Code For Update Shop act Registration////////////////////////////
	function button_enable_upd_shop_act_regi()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_shop_act_regi');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
/////////////////////////////////////Code For Update Shop act Registration//////////////////////
function upd_shop_act_regi()
{
	if(validate_generic_remark_compulsory()==false)
       {return false ;}
	button_enable_upd_shop_act_regi();   
	var sar_no = $("#txt_sar_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_firm = $("#txt_name_of_firm").val();
	
	var radio_constitution = '';
		for (var i=0; i < document.frm_shop_act_regi.radio_constitution.length; i++)
  		 {
   			if (document.frm_shop_act_regi.radio_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_shop_act_regi.radio_constitution[i].value;
     		 }
   		}
	
	var name_of_authorised_signatory = $("#txt_name_of_authorised_signatory").val();
	var address1 = $("#txt_address1").val();
	var address2 = $("#txt_address2").val();
	var address3 = $("#txt_address3").val();
	var address4 = $("#txt_address4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pincode").val();
	var nature_of_business = $("#txt_nature_of_business").val();
	var pan_of_company = $("#txt_pan_of_company").val();
	var penalty = $("#txt_penalty").val();
	
	var pan_no = $("#txt_pan_no").val();
    
	
	
	var electricity_bill_owned = '';
		
   			if (document.frm_shop_act_regi.electricity_bill_owned.checked == true)
     		 {
       			 electricity_bill_owned = document.frm_shop_act_regi.electricity_bill_owned.value;
     		 }
   		
	var muncipal_tax_reciept_owned = '';
		
   			if (document.frm_shop_act_regi.muncipal_tax_reciept_owned.checked == true)
     		 {
       			 muncipal_tax_reciept_owned = document.frm_shop_act_regi.muncipal_tax_reciept_owned.value;
     		 }	
		
		
	var index_2 = '';
		
   			if (document.frm_shop_act_regi.chk_index_2.checked == true)
     		 {
       			 index_2 = document.frm_shop_act_regi.chk_index_2.value;
     		 }		
		
		
		
	var other_owned_proof = $("#txt_other_owned_proof").val();
	
	var electricity_bill_rented = '';
		
   			if (document.frm_shop_act_regi.electricity_bill_rented.checked == true)
     		 {
       			 electricity_bill_rented = document.frm_shop_act_regi.electricity_bill_rented.value;
     		 }	
			 		 
	var muncipal_tax_reciept_rented = '';
		for (var i=0; i < document.frm_shop_act_regi.muncipal_tax_reciept_rented.length; i++)
  		 {
   			if (document.frm_shop_act_regi.muncipal_tax_reciept_rented[i].checked)
     		 {
       			 muncipal_tax_reciept_rented = document.frm_shop_act_regi.muncipal_tax_reciept_rented[i].value;
     		 }
   		}
		
	var rent_agreement = '';
		
   			if (document.frm_shop_act_regi.chk_rent_agreement.checked == true)
     		 {
       			 rent_agreement = document.frm_shop_act_regi.chk_rent_agreement.value;
     		 }
			 
			 
	var noc = '';	
   	if (document.frm_shop_act_regi.chk_noc.checked == true)
     		 {
       			 noc = document.frm_shop_act_regi.chk_noc.value;
     		 }		
		
		
    var certificate_rented = '';
		for (var i=0; i < document.frm_shop_act_regi.certificate_rented.length; i++)
  		 {
   			if (document.frm_shop_act_regi.certificate_rented[i].checked)
     		 {
       			 certificate_rented = document.frm_shop_act_regi.certificate_rented[i].value;
     		 }
   		}
			
	var other_rented_proof = $("#txt_other_rented_proof").val();
	
	var partnership_deed_doc = '';	
   	if (document.frm_shop_act_regi.chk_partnership_deed.checked == true)
     		 {
       			 partnership_deed_doc = document.frm_shop_act_regi.chk_partnership_deed.value;
     		 }	
			 
			 
	var all_partners_address_proff = '';	
   	if (document.frm_shop_act_regi.chk_all_partners_address_proff.checked == true)
     		 {
       			 all_partners_address_proff = document.frm_shop_act_regi.chk_all_partners_address_proff.value;
     		 }	
			 
    var moa_and_aoa = '';	
   	if (document.frm_shop_act_regi.chk_moa_and_aoa.checked == true)
     		 {
       			 moa_and_aoa = document.frm_shop_act_regi.chk_moa_and_aoa.value;
     		 }	
			 
	 var certificate_of_incorporation = '';	
   	 if (document.frm_shop_act_regi.chk_certificate_of_incorporation.checked == true)
     		 {
       			 certificate_of_incorporation = document.frm_shop_act_regi.chk_certificate_of_incorporation.value;
     		 }			 
			 
	 var pan_copies = '';	
   	 if (document.frm_shop_act_regi.chk_pan_copies.checked == true)
     		 {
       			 pan_copies = document.frm_shop_act_regi.chk_pan_copies.value;
     		 }		 
	
	
	
	var number_of_employees = $("#txt_number_of_employees").val();
	var date_of_commencement_of_business = $("#txt_date_of_commencement_of_business").val();
	var estimated_charges = $("#txt_estimated_charges").val();
	var pan_of_owner_of_premisis = $("#txt_pan_of_owner_of_premisis").val();
	var business_branch = $("#txt_business_branch").val();
	
	var partnership_deed = '';
		for (var i=0; i < document.frm_shop_act_regi.rdb_partnership_deed.length; i++)
  		 {
   			if (document.frm_shop_act_regi.rdb_partnership_deed[i].checked)
     		 {
       			 partnership_deed = document.frm_shop_act_regi.rdb_partnership_deed[i].value;
     		 }
   		}
		
		var private_limited = '';
		for (var i=0; i < document.frm_shop_act_regi.rdb_private_limited.length; i++)
  		 {
   			if (document.frm_shop_act_regi.rdb_private_limited[i].checked)
     		 {
       			 private_limited = document.frm_shop_act_regi.rdb_private_limited[i].value;
     		 }
   		}

	var bill_no = $("#txt_bill_no").val();
	var bill_date = $("#txt_bill_date").val();
	var amount_recieved = $("#txt_amount_recieved").val();
	var certificate_recieved_on = $("#txt_certificate_recieved_on").val();
	var shop_act_registration_no = $("#txt_shop_act_registration_no").val();
	var other = $("#txt_other").val();
    var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var approved_by = $("#txt_approved_by").val();
	//var cust_code = $("#txt_cust_code").val();
	
$.post('../controller/update_shop_act_registration.php', {sar_no:sar_no,date:date,token_no:token_no,name_of_firm:name_of_firm, 
radio_constitution:radio_constitution,name_of_authorised_signatory:name_of_authorised_signatory ,address1:address1,address2:address2,address3:address3,address4:address4,city:city,state:state,pin_code:pin_code,nature_of_business:nature_of_business,pan_of_company:pan_of_company,penalty:penalty,electricity_bill_owned:electricity_bill_owned,muncipal_tax_reciept_owned:muncipal_tax_reciept_owned,index_2:index_2,other_owned_proof:other_owned_proof, electricity_bill_rented:electricity_bill_rented,muncipal_tax_reciept_rented:muncipal_tax_reciept_rented , certificate_rented:certificate_rented,rent_agreement:rent_agreement,noc:noc,other_rented_proof:other_rented_proof,number_of_employees:number_of_employees,date_of_commencement_of_business:date_of_commencement_of_business,estimated_charges:estimated_charges, pan_of_owner_of_premisis:pan_of_owner_of_premisis, business_branch:business_branch,partnership_deed:partnership_deed,private_limited:private_limited, bill_no:bill_no,bill_date:bill_date,amount_recieved:amount_recieved , certificate_recieved_on:certificate_recieved_on,shop_act_registration_no:shop_act_registration_no,other:other,prepared_by:prepared_by,work_done_by:work_done_by,approved_by:approved_by,pan_no:pan_no,partnership_deed_doc:partnership_deed_doc,all_partners_address_proff:all_partners_address_proff,moa_and_aoa:moa_and_aoa,certificate_of_incorporation:certificate_of_incorporation,pan_copies:pan_copies}, 
		   function(data){
				$('#error').text(data);
});	
}
////////////////////////////////Code Validation add Shop act Renewal /////////////////////////////////////////
function validate_shop_act_renewal()
{
	
	  var a = document.getElementById("txt_pr_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_address_of_business_place1").value;
	  
	  var btn = document.getElementById("btn_shop_act_renewal");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	  
	  var rdb_constitution = '';
		for (var i=0; i < document.frm_shop_act_renewal.rd_constitution.length; i++)
  		 {
   			if (document.frm_shop_act_renewal.rd_constitution[i].checked)
     		 {
       			 rdb_constitution = document.frm_shop_act_renewal.rd_constitution[i].value;
     		 }
   		}
			
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && rdb_constitution!='')
	  { 
	   
		btn.disabled = true;
		//btn_creat_task.style.display ='block' ;
	   // bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
	  }
}
////////////////////////////////Code For Add For Shop Act Renewal/////////////////////////////////////////
function shop_act_renewal()
{	
if(validate_generic_remark_compulsory()==false)
       {return false ;}
	validate_shop_act_renewal();
	var pr_no = $("#txt_pr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_firm = $("#txt_name_of_firm").val();
	var late_fee = $("#txt_late_fee").val();
	var rdb_constitution = '';
		for (var i=0; i < document.frm_shop_act_renewal.rd_constitution.length; i++)
  		 {
   			if (document.frm_shop_act_renewal.rd_constitution[i].checked)
     		 {
       			 rdb_constitution = document.frm_shop_act_renewal.rd_constitution[i].value;
     		 }
   		}
	
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();
	
	var period_of_renewa1 = $("#txt_period_of_renewal1").val();
	var period_of_renewa2 = $("#txt_period_of_renewal2").val();
		
	var shop_act_registration_no = $("#txt_shop_act_registration_no").val();	
	
	var original_shop_act_license = '';
		for (var i=0; i < document.frm_shop_act_renewal.rd_original_shop_act_license.length; i++)
  		 {
   			if (document.frm_shop_act_renewal.rd_original_shop_act_license[i].checked)
     		 {
       			 original_shop_act_license = document.frm_shop_act_renewal.rd_original_shop_act_license[i].value;
     		 }
   		}

	var estimated_charges = $("#txt_estimated_charges").val();
	var pan_of_company = $("#txt_pan_of_company").val();
	var pan_of_owner_of_premisis = $("#txt_pan_of_owner_of_premisis").val();
	var number_of_employees = $("#txt_number_of_employees").val();
    var change_in_number_of_employees = $("#txt_change_in_number_of_employees").val();
	
	var rd_change_in_number_of_employees = '';
		for (var i=0; i < document.frm_shop_act_renewal.rd_change_in_number_of_employees.length; i++)
  		 {
   			if (document.frm_shop_act_renewal.rd_change_in_number_of_employees[i].checked)
     		 {
       			 rd_change_in_number_of_employees = document.frm_shop_act_renewal.rd_change_in_number_of_employees[i].value;
     		 }
   		}
	
	var change_of_address = $("#txt_change_of_address").val();
	
	var rd_change_of_address = '';
		for (var i=0; i < document.frm_shop_act_renewal.rd_change_of_address.length; i++)
  		 {
   			if (document.frm_shop_act_renewal.rd_change_of_address[i].checked)
     		 {
       			 rd_change_of_address = document.frm_shop_act_renewal.rd_change_of_address[i].value;
     		 }
   		}
	
	var business_branch = $("#txt_business_branch").val();
	
	var rd_business_branch = '';
		for (var i=0; i < document.frm_shop_act_renewal.rd_business_branch.length; i++)
  		 {
   			if (document.frm_shop_act_renewal.rd_business_branch[i].checked)
     		 {
       			 rd_business_branch = document.frm_shop_act_renewal.rd_business_branch[i].value;
     		 }
   		}
	
	var amount_recieved = $("#txt_amount_recieved").val();
	var amount_recieved_date = $("#txt_amount_recieved_date").val();
	var certificate_recieved_on = $("#txt_certificate_recieved_on").val();
	var other = $("#txt_other").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	var pan_no = $("#txt_pan_no").val();
	var finacial_year = $("#txt_finacial_year").val();
	var cust_code = $("#txt_cust_code").val();
	
	var whether_renewal_or_change = '';
		for (var i=0; i < document.frm_shop_act_renewal.rdb_whether_renewal_or_change.length; i++)
  		 {
   			if (document.frm_shop_act_renewal.rdb_whether_renewal_or_change[i].checked)
     		 {
       			 whether_renewal_or_change = document.frm_shop_act_renewal.rdb_whether_renewal_or_change[i].value;
     		 }
   		}
		
	var change_in_ownership = '';
		for (var i=0; i < document.frm_shop_act_renewal.rdb_change_in_ownership.length; i++)
  		 {
   			if (document.frm_shop_act_renewal.rdb_change_in_ownership[i].checked)
     		 {
       			 change_in_ownership = document.frm_shop_act_renewal.rdb_change_in_ownership[i].value;
     		 }
   		}	
	
	
	var change_in_business = '';
		for (var i=0; i < document.frm_shop_act_renewal.rdb_change_in_business.length; i++)
  		 {
   			if (document.frm_shop_act_renewal.rdb_change_in_business[i].checked)
     		 {
       			 change_in_business = document.frm_shop_act_renewal.rdb_change_in_business[i].value;
     		 }
   		}	
		
		
	
	var change_in_ownership_info = $("#txt_change_in_ownership").val();
	var change_in_business_info = $("#txt_change_in_business").val();
	
	 var new_address_of_electricity_bill = '';	
   	 if (document.frm_shop_act_renewal.chk_new_address_of_electricity_bill.checked == true)
     		 {
       			 new_address_of_electricity_bill = document.frm_shop_act_renewal.chk_new_address_of_electricity_bill.value;
     		 }	
    
	var new_address_index_2 = '';	
   	 if (document.frm_shop_act_renewal.rdb_new_address_index_2.checked == true)
     		 {
       			 new_address_index_2 = document.frm_shop_act_renewal.rdb_new_address_index_2.value;
     		 }
			 
    var new_address_rent_agreement = '';	
   	 if (document.frm_shop_act_renewal.rdb_new_address_rent_agreement.checked == true)
     		 {
       			 new_address_rent_agreement = document.frm_shop_act_renewal.rdb_new_address_rent_agreement.value;
     		 }	
			 
    var new_address_noc = '';	
   	 if (document.frm_shop_act_renewal.rdb_new_address_noc.checked == true)
     		 {
       			 new_address_noc = document.frm_shop_act_renewal.rdb_new_address_noc.value;
     		 }
			 
    var new_pan_of_copy = '';	
   	 if (document.frm_shop_act_renewal.chk_pan_of_copy.checked == true)
     		 {
       			 new_pan_of_copy = document.frm_shop_act_renewal.chk_pan_of_copy.value;
     		 }	
			 
    var address_of_proff_change_person = '';	
   	 if (document.frm_shop_act_renewal.rdb_address_of_proff_change_person.checked == true)
     		 {
       			 address_of_proff_change_person = document.frm_shop_act_renewal.rdb_address_of_proff_change_person.value;
     		 }				 
	
	
$.post('../controller/add_shop_act_renewal.php', { pr_no:pr_no , date:date , token_no:token_no , name_of_firm:name_of_firm , late_fee:late_fee , rdb_constitution:rdb_constitution , address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code ,period_of_renewa1:period_of_renewa1,period_of_renewa2:period_of_renewa2,shop_act_registration_no:shop_act_registration_no, original_shop_act_license:original_shop_act_license , estimated_charges:estimated_charges , pan_of_company:pan_of_company , pan_of_owner_of_premisis:pan_of_owner_of_premisis ,number_of_employees:number_of_employees , change_in_number_of_employees:change_in_number_of_employees ,rd_change_in_number_of_employees:rd_change_in_number_of_employees,change_of_address:change_of_address ,rd_change_of_address:rd_change_of_address, business_branch:business_branch ,rd_business_branch:rd_business_branch , amount_recieved:amount_recieved ,amount_recieved_date:amount_recieved_date, certificate_recieved_on:certificate_recieved_on , other:other , prepared_by:prepared_by, work_done_by:work_done_by,pan_no:pan_no,finacial_year:finacial_year,cust_code:cust_code,whether_renewal_or_change:whether_renewal_or_change,change_in_ownership:change_in_ownership,change_in_business:change_in_business,change_in_ownership_info:change_in_ownership_info,change_in_business_info:change_in_business_info,new_address_of_electricity_bill:new_address_of_electricity_bill,new_address_index_2:new_address_index_2,new_address_rent_agreement:new_address_rent_agreement,new_address_noc:new_address_noc,new_pan_of_copy:new_pan_of_copy,address_of_proff_change_person:address_of_proff_change_person }, 
function(data){
$('#error').text(data);
});
	
}	
///////////////Code For Update Shop Act Renewal///////////////////////////
function button_enable_upd_shop_act_renewal()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_shop_act_renewal');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
////////////////////////Code For Update Shop act Renewal////////////////////////
function upd_shop_act_renewal()
{  

 if(validate_generic_remark_compulsory()==false)
       {return false ;}
	   
    button_enable_upd_shop_act_renewal();
	var pr_no = $("#txt_pr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_firm = $("#txt_name_of_firm").val();
	var late_fee = $("#txt_late_fee").val();
	
	var rdb_constitution = '';
		for (var i=0; i < document.frm_update_shop_act_renewal.rdb_constitution.length; i++)
  		 {
   			if (document.frm_update_shop_act_renewal.rdb_constitution[i].checked)
     		 {
       			 rdb_constitution = document.frm_update_shop_act_renewal.rdb_constitution[i].value;
     		 }
   		}
	
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();
	
	var period_of_renewa1 = $("#txt_period_of_renewal1").val();
	var period_of_renewa2 = $("#txt_period_of_renewal2").val();
		
	var shop_act_registration_no = $("#txt_shop_act_registration_no").val();
	
	var original_shop_act_license = '';
		for (var i=0; i < document.frm_update_shop_act_renewal.rd_original_shop_act_license.length; i++)
  		 {
   			if (document.frm_update_shop_act_renewal.rd_original_shop_act_license[i].checked)
     		 {
       			 original_shop_act_license = document.frm_update_shop_act_renewal.rd_original_shop_act_license[i].value;
     		 }
   		}
		
	var estimated_charges = $("#txt_estimated_charges").val();
	var pan_of_company = $("#txt_pan_of_company").val();
	var pan_of_owner_of_premisis = $("#txt_pan_of_owner_of_premisis").val();
	var number_of_employees = $("#txt_number_of_employees").val();
    var change_in_number_of_employees = $("#txt_change_in_number_of_employees").val();
	
	var rd_change_in_number_of_employees = '';
		for (var i=0; i < document.frm_update_shop_act_renewal.rd_change_in_number_of_employees.length; i++)
  		 {
   			if (document.frm_update_shop_act_renewal.rd_change_in_number_of_employees[i].checked)
     		 {
       			 rd_change_in_number_of_employees = document.frm_update_shop_act_renewal.rd_change_in_number_of_employees[i].value;
     		 }
   		}
	
	var change_of_address = $("#txt_change_of_address").val();
	
	var rd_change_of_address = '';
		for (var i=0; i < document.frm_update_shop_act_renewal.rd_change_of_address.length; i++)
  		 {
   			if (document.frm_update_shop_act_renewal.rd_change_of_address[i].checked)
     		 {
       			 rd_change_of_address = document.frm_update_shop_act_renewal.rd_change_of_address[i].value;
     		 }
   		}
	
	var business_branch = $("#txt_business_branch").val();
	
	var rd_business_branch = '';
		for (var i=0; i < document.frm_update_shop_act_renewal.rd_business_branch.length; i++)
  		 {
   			if (document.frm_update_shop_act_renewal.rd_business_branch[i].checked)
     		 {
       			 rd_business_branch = document.frm_update_shop_act_renewal.rd_business_branch[i].value;
     		 }
   		}
	
	var amount_recieved = $("#txt_amount_recieved").val();
	var amount_recieved_date = $("#txt_amount_recieved_date").val();
	var certificate_recieved_on = $("#txt_certificate_recieved_on").val();
	var other = $("#txt_other").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	
	
	var whether_renewal_or_change = '';
		for (var i=0; i < document.frm_update_shop_act_renewal.rdb_whether_renewal_or_change.length; i++)
  		 {
   			if (document.frm_update_shop_act_renewal.rdb_whether_renewal_or_change[i].checked)
     		 {
       			 whether_renewal_or_change = document.frm_update_shop_act_renewal.rdb_whether_renewal_or_change[i].value;
     		 }
   		}
		
	var change_in_ownership = '';
		for (var i=0; i < document.frm_update_shop_act_renewal.rdb_change_in_ownership.length; i++)
  		 {
   			if (document.frm_update_shop_act_renewal.rdb_change_in_ownership[i].checked)
     		 {
       			 change_in_ownership = document.frm_update_shop_act_renewal.rdb_change_in_ownership[i].value;
     		 }
   		}	
	
	
	var change_in_business = '';
		for (var i=0; i < document.frm_update_shop_act_renewal.rdb_change_in_business.length; i++)
  		 {
   			if (document.frm_update_shop_act_renewal.rdb_change_in_business[i].checked)
     		 {
       			 change_in_business = document.frm_update_shop_act_renewal.rdb_change_in_business[i].value;
     		 }
   		}	
		
		
	
	var change_in_ownership_info = $("#txt_change_in_ownership").val();
	var change_in_business_info = $("#rdb_change_in_business").val();
	
	 var new_address_of_electricity_bill = '';	
   	 if (document.frm_update_shop_act_renewal.chk_new_address_of_electricity_bill.checked == true)
     		 {
       			 new_address_of_electricity_bill = document.frm_update_shop_act_renewal.chk_new_address_of_electricity_bill.value;
     		 }	
    
	var new_address_index_2 = '';	
   	 if (document.frm_update_shop_act_renewal.rdb_new_address_index_2.checked == true)
     		 {
       			 new_address_index_2 = document.frm_update_shop_act_renewal.rdb_new_address_index_2.value;
     		 }
			 
    var new_address_rent_agreement = '';	
   	 if (document.frm_update_shop_act_renewal.rdb_new_address_rent_agreement.checked == true)
     		 {
       			 new_address_rent_agreement = document.frm_update_shop_act_renewal.rdb_new_address_rent_agreement.value;
     		 }	
			 
    var new_address_noc = '';	
   	 if (document.frm_update_shop_act_renewal.rdb_new_address_noc.checked == true)
     		 {
       			 new_address_noc = document.frm_update_shop_act_renewal.rdb_new_address_noc.value;
     		 }
			 
    var new_pan_of_copy = '';	
   	 if (document.frm_update_shop_act_renewal.chk_pan_of_copy.checked == true)
     		 {
       			 new_pan_of_copy = document.frm_update_shop_act_renewal.chk_pan_of_copy.value;
     		 }	
			 
    var address_of_proff_change_person = '';	
   	 if (document.frm_update_shop_act_renewal.rdb_address_of_proff_change_person.checked == true)
     		 {
       			 address_of_proff_change_person = document.frm_update_shop_act_renewal.rdb_address_of_proff_change_person.value;
     		 }				 
	
	
$.post('../controller/update_shop_act_renewal.php', { pr_no:pr_no , date:date , token_no:token_no , name_of_firm:name_of_firm , late_fee:late_fee , rdb_constitution:rdb_constitution , address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code ,period_of_renewa1:period_of_renewa1,period_of_renewa2:period_of_renewa2,shop_act_registration_no:shop_act_registration_no, original_shop_act_license:original_shop_act_license , estimated_charges:estimated_charges , pan_of_company:pan_of_company , pan_of_owner_of_premisis:pan_of_owner_of_premisis ,number_of_employees:number_of_employees , change_in_number_of_employees:change_in_number_of_employees ,rd_change_in_number_of_employees:rd_change_in_number_of_employees,change_of_address:change_of_address ,rd_change_of_address:rd_change_of_address, business_branch:business_branch ,rd_business_branch:rd_business_branch , amount_recieved:amount_recieved ,amount_recieved_date:amount_recieved_date, certificate_recieved_on:certificate_recieved_on , other:other , prepared_by:prepared_by, work_done_by:work_done_by,whether_renewal_or_change:whether_renewal_or_change,change_in_ownership:change_in_ownership,change_in_business:change_in_business,change_in_ownership_info:change_in_ownership_info,change_in_business_info:change_in_business_info,new_address_of_electricity_bill:new_address_of_electricity_bill,new_address_index_2:new_address_index_2,new_address_rent_agreement:new_address_rent_agreement,new_address_noc:new_address_noc,new_pan_of_copy:new_pan_of_copy,address_of_proff_change_person:address_of_proff_change_person}, 
function(data){
$('#error').text(data);
});
}

////////////////////////////////////////Validation for Shop act Cancellation//////////
function validate_shop_act_cancellation()
	{
	  
	  var a = document.getElementById("txt_sac_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorised_signatory").value;
	  var g = document.getElementById("txt_address_of_business_place1").value;
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  var btn = document.getElementById("btn_shop_act_cancelation");
	  var rdb_constitution = '';
		for (var i=0; i < document.frm_shop_act_cancellaton.rd_constitution.length; i++)
  		 {
   			if (document.frm_shop_act_cancellaton.rd_constitution[i].checked)
     		 {
       			 rdb_constitution = document.frm_shop_act_cancellaton.rd_constitution[i].value;
     		 }
   		}
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='' && rdb_constitution!='')
	  { 	 

	    
	    btn.disabled = true;
		
	 // btn_creat_task.style.display ='block' ;//add this
	  // bt_save.style.display ='none';//two line for
	  }
	  else
	  {
	    btn.disabled = false;
	  }
	}

/////////////////////////////Code For Add Shop act Cancellation///////////////////

function shop_act_cancellation()
{   
     if(validate_generic_remark_compulsory()==false)
       {return false ;}
	validate_shop_act_cancellation();
	var sac_no = $("#txt_sac_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_firm = $("#txt_name_of_firm").val();
	var penalty = $("#txt_penalty").val();
	
	var rdb_constitution = '';
		for (var i=0; i < document.frm_shop_act_cancellaton.rd_constitution.length; i++)
  		 {
   			if (document.frm_shop_act_cancellaton.rd_constitution[i].checked)
     		 {
       			 rdb_constitution = document.frm_shop_act_cancellaton.rd_constitution[i].value;
     		 }
   		}
		
	var name_of_authorised_signatory = $("#txt_name_of_authorised_signatory").val();
    

	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pincode").val();
	
	var renewal_validity1 = $("#txt_renewal_validity1").val();
	var renewal_validity2 = $("#txt_renewal_validity2").val();
	
    var original_shop_act_license = '';
		for (var i=0; i < document.frm_shop_act_cancellaton.rd_original_shop_act_license.length; i++)
  		 {
   			if (document.frm_shop_act_cancellaton.rd_original_shop_act_license[i].checked)
     		 {
       			 original_shop_act_license = document.frm_shop_act_cancellaton.rd_original_shop_act_license[i].value;
     		 }
   		}
	var shop_act_registration_no = $("#txt_shop_act_registration_no").val();	
	var estimated_charges = $("#txt_estimated_charges").val();
	var since_when_cancellation_to_be_done = $("#txt_since_when_cancellation_to_be_done").val();
	var any_shop_act_dues_upto_cancellation_date = $("#txt_any_shop_act_dues_upto_cancellation_date").val();
	var amount_recieved = $("#txt_amount_recieved").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	var pan_no = $("#txt_pan_no").val();
	var finacial_year = $("#txt_finacial_year").val();
	var cust_code = $("#txt_cust_code").val();
	
	var application_in_writing_for_cancellation = '';
		for (var i=0; i < document.frm_shop_act_cancellaton.rdb_application_in_writing_for_cancellation.length; i++)
  		 {
   			if (document.frm_shop_act_cancellaton.rdb_application_in_writing_for_cancellation[i].checked)
     		 {
       			 application_in_writing_for_cancellation = document.frm_shop_act_cancellaton.rdb_application_in_writing_for_cancellation[i].value;
     		 }
   		}
	
	
	$.post('../controller/add_shop_act_cancellation.php', {sac_no:sac_no , date:date , token_no:token_no , name_of_firm:name_of_firm , penalty:penalty , rdb_constitution:rdb_constitution,name_of_authorised_signatory:name_of_authorised_signatory , address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code ,renewal_validity1:renewal_validity1, renewal_validity2:renewal_validity2, original_shop_act_license:original_shop_act_license ,shop_act_registration_no:shop_act_registration_no,estimated_charges:estimated_charges ,since_when_cancellation_to_be_done:since_when_cancellation_to_be_done , any_shop_act_dues_upto_cancellation_date:any_shop_act_dues_upto_cancellation_date ,amount_recieved:amount_recieved , prepared_by:prepared_by , work_done_by:work_done_by ,pan_no:pan_no,finacial_year:finacial_year,cust_code:cust_code,application_in_writing_for_cancellation:application_in_writing_for_cancellation}, function(data){
				$('#error').text(data);
});
}

/////////////////////////////////////////Update validation for Shop act Cancellation//////////////////////////////
function button_enable_upde_shop_act_cancellation()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_shop_act_cancelation');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')

	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
		  
}
///////////////////////////////////////////Code For Update shop act Cancellation//////////////////

function upde_shop_act_cancellation()
{
	 if(validate_generic_remark_compulsory()==false)
       {return false ;}
	 button_enable_upde_shop_act_cancellation();  
	var sac_no = $("#txt_sac_no").val();

	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_firm = $("#txt_name_of_firm").val();
	var penalty = $("#txt_penalty").val();
	
	var rdb_constitution = '';
		for (var i=0; i < document.frm_update_shop_act_cancellaton.rdb_constitution.length; i++)
  		 {
   			if (document.frm_update_shop_act_cancellaton.rdb_constitution[i].checked)
     		 {
       			 rdb_constitution = document.frm_update_shop_act_cancellaton.rdb_constitution[i].value;
     		 }
   		}
	
	var name_of_authorised_signatory = $("#txt_name_of_authorised_signatory").val();
    
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pincode").val();
	
	var renewal_validity1 = $("#txt_renewal_validity1").val();
	var renewal_validity2 = $("#txt_renewal_validity2").val();
	
    var original_shop_act_license = '';
		for (var i=0; i < document.frm_update_shop_act_cancellaton.rd_original_shop_act_license.length; i++)
  		 {
   			if (document.frm_update_shop_act_cancellaton.rd_original_shop_act_license[i].checked)
     		 {
       			 original_shop_act_license = document.frm_update_shop_act_cancellaton.rd_original_shop_act_license[i].value;
     		 }
   		}
	
	var shop_act_registration_no = $("#txt_shop_act_registration_no").val();	
	var estimated_charges = $("#txt_estimated_charges").val();
	var since_when_cancellation_to_be_done = $("#txt_since_when_cancellation_to_be_done").val();
	var any_shop_act_dues_upto_cancellation_date = $("#txt_any_shop_act_dues_upto_cancellation_date").val();
	var amount_recieved = $("#txt_amount_recieved").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	var pan_no = $("#txt_pan_no").val();
	var finacial_year = $("#txt_finacial_year").val();
	var cust_code = $("#txt_cust_code").val();
	
	var application_in_writing_for_cancellation = '';
	
		for (var i=0; i < document.frm_update_shop_act_cancellaton.rdb_application_in_writing_for_cancellation.length; i++)
  		 {
   			if (document.frm_update_shop_act_cancellaton.rdb_application_in_writing_for_cancellation[i].checked)
     		 {
       			 application_in_writing_for_cancellation = document.frm_update_shop_act_cancellaton.rdb_application_in_writing_for_cancellation[i].value;
     		 }
   		}
	
	$.post('../controller/update_shop_act_cancellation.php', {sac_no:sac_no , date:date , token_no:token_no , name_of_firm:name_of_firm , penalty:penalty , rdb_constitution:rdb_constitution,name_of_authorised_signatory:name_of_authorised_signatory , address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code ,renewal_validity1:renewal_validity1, renewal_validity2:renewal_validity2, original_shop_act_license:original_shop_act_license ,shop_act_registration_no:shop_act_registration_no,estimated_charges:estimated_charges ,since_when_cancellation_to_be_done:since_when_cancellation_to_be_done , any_shop_act_dues_upto_cancellation_date:any_shop_act_dues_upto_cancellation_date ,amount_recieved:amount_recieved , prepared_by:prepared_by , work_done_by:work_done_by,pan_no:pan_no,finacial_year:finacial_year,cust_code:cust_code,application_in_writing_for_cancellation:application_in_writing_for_cancellation }, function(data){
				$('#error').text(data);
});
}

//////////////////////////////////Add validation for SSI Registration////////////////////////////////////////
function validate_ssi_registration()
{
	  
	  var a = document.getElementById("txt_ssir_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_address_of_business_place1").value;
	
	  var btn = document.getElementById("btn_ssi_registration");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='')
	  { 
	    var constitution = '';
		for (var i=0; i < document.frm_ssi_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_constitution[i].checked)
     		 {
				constitution = document.frm_ssi_registration.rd_constitution[i].value;
     		 }
   		}
	    btn.disabled = true;
		//btn_creat_task.style.display ='block' ;
	    //bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
	  }
}

/////////////////////////////////////Code For add SSI Registration////////////////////////////////////
function add_ssi_registration()
{
    if(validate_generic_remark_compulsory()==false)
       {return false ;}
	   
	validate_ssi_registration();

	var ssir_no = $("#txt_ssir_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var constitution= '';
        for (var i=0; i < document.frm_ssi_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_ssi_registration.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();
 	
	var electricity_bill_owned_b = '';
   			if (document.frm_ssi_registration.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_ssi_registration.electricity_bill_owned_b.value;
     		 }
   	var muncipal_tax_reciept_owned_b = '';
   			if (document.frm_ssi_registration.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_ssi_registration.muncipal_tax_reciept_owned_b.value;
     		 }
   	var passport_owned_b = '';
   			if (document.frm_ssi_registration.passport_owned_b.checked == true)
     		 {
       			 passport_owned_b = document.frm_ssi_registration.passport_owned_b.value;
     		 }	
   	var driving_license_owned_b = '';
   			if (document.frm_ssi_registration.driving_license_owned_b.checked == true)
     		 {
       			 driving_license_owned_b = document.frm_ssi_registration.driving_license_owned_b.value;
     		 }	
	var election_card_owned_b = '';
   			if (document.frm_ssi_registration.election_card_owned_b.checked == true)
     		 {
       			 election_card_owned_b = document.frm_ssi_registration.election_card_owned_b.value;
     		 }
	var other_owned_b = '';
		
   			if (document.frm_ssi_registration.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_ssi_registration.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();
		 			 
			 
			 
	var electricity_bill_rented_b = '';
   			if (document.frm_ssi_registration.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_ssi_registration.electricity_bill_rented_b.value;
     		 }	
			
	var muncipal_tax_reciept_rented_b = '';
   			if (document.frm_ssi_registration.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_ssi_registration.muncipal_tax_reciept_rented_b.value;
     		 }				 
	var certificate_rented_b = '';
   			if (document.frm_ssi_registration.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_ssi_registration.certificate_rented_b.value;
     		 }	
	var other_rented_b = '';
		
   			if (document.frm_ssi_registration.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_ssi_registration.other_rented_b.value;
     		 }	
			 
	var txt_other_rented_b = $("#txt_other_rented_b").val();
		 
			 
			 
	var electricity_bill_owned_r = '';
   			if (document.frm_ssi_registration.electricity_bill_owned_r.checked == true)
     		 {
       			 electricity_bill_owned_r = document.frm_ssi_registration.electricity_bill_owned_r.value;
     		 }	
			 
	var muncipal_tax_reciept_owned_r = '';
   			if (document.frm_ssi_registration.muncipal_tax_reciept_owned_r.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_r = document.frm_ssi_registration.muncipal_tax_reciept_owned_r.value;
     		 }	
	var passport_owned_r = '';
   			if (document.frm_ssi_registration.passport_owned_r.checked == true)
     		 {
       			 passport_owned_r = document.frm_ssi_registration.passport_owned_r.value;
     		 }	
	var driving_license_owned_r = '';
   			if (document.frm_ssi_registration.driving_license_owned_r.checked == true)
     		 {
       			 driving_license_owned_r = document.frm_ssi_registration.driving_license_owned_r.value;
     		 }	
	var election_card_owned_r = '';
   			if (document.frm_ssi_registration.election_card_owned_r.checked == true)
     		 {
       			 election_card_owned_r = document.frm_ssi_registration.election_card_owned_r.value;
     		 }		
	var other_owned_r = '';
		
   			if (document.frm_ssi_registration.other_owned_r.checked == true)
     		 {
       			 other_owned_r = document.frm_ssi_registration.other_owned_r.value;
     		 }	
			 
	var txt_other_owned_r = $("#txt_other_owned_r").val();		 
			 
	var electricity_bill_rented_r = '';
   			if (document.frm_ssi_registration.electricity_bill_rented_r.checked == true)
     		 {
       			 electricity_bill_rented_r = document.frm_ssi_registration.electricity_bill_rented_r.value;
     		 }
	var muncipal_tax_reciept_rented_r = '';
   			if (document.frm_ssi_registration.muncipal_tax_reciept_rented_r.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_r = document.frm_ssi_registration.muncipal_tax_reciept_rented_r.value;
     		 }	
	var certificate_rented_r = '';
   			if (document.frm_ssi_registration.certificate_rented_r.checked == true)
     		 {
       			 certificate_rented_r = document.frm_ssi_registration.certificate_rented_r.value;
     		 }
	var other_rented_r = '';
		
   			if (document.frm_ssi_registration.other_rented_r.checked == true)
     		 {
       			 other_rented_r = document.frm_ssi_registration.other_rented_r.value;
     		 }	
			 
	var txt_other_rented_r = $("#txt_other_rented_r").val();					 
			 
    var date_of_commencement = $("#txt_date_of_commencement").val();
    var estimated_charges = $("#txt_estimated_charges").val();
	var shop_act_license= '';
        for (var i=0; i < document.frm_ssi_registration.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_shop_act_license[i].checked)
     		 {
       			 shop_act_license = document.frm_ssi_registration.rd_shop_act_license[i].value;
     		 }
   		}
	var grampanchayat_noc= '';
        for (var i=0; i < document.frm_ssi_registration.rd_grampanchayat_noc.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_grampanchayat_noc[i].checked)
     		 {
       			 grampanchayat_noc = document.frm_ssi_registration.rd_grampanchayat_noc[i].value;
     		 }
   		}	 
	var pan= '';
        for (var i=0; i < document.frm_ssi_registration.rd_pan.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_pan[i].checked)
     		 {
       			 pan = document.frm_ssi_registration.rd_pan[i].value;
     		 }
   		}


    var pan_text = $("#txt_pan_text").val();	
	
	var details_of_plant_and_machinary_owned = $("#txt_details_of_plant_and_machinary_owned").val();		
	var place_of_business= '';
        for (var i=0; i < document.frm_ssi_registration.rd_place_of_business.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_place_of_business[i].checked)
     		 {
       			 place_of_business = document.frm_ssi_registration.rd_place_of_business[i].value;
     		 }
   		}
		
	var place_of_business_text = $("#txt_place_of_business_text").val();		
	var name_of_bank = $("#txt_name_of_bank").val();
	var branch = $("#txt_branch").val();
	var account_number = $("#txt_account_number").val();
	var micr_code = $("#txt_micr_code").val();
	var details_of_plant_and_machinary_owned = $("#txt_details_of_plant_and_machinary_owned").val();		
	var request_letter= '';
        for (var i=0; i < document.frm_ssi_registration.rd_request_letter.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_request_letter[i].checked)
     		 {
       			 request_letter = document.frm_ssi_registration.rd_request_letter[i].value;
     		 }
   		}	
	var electricity_load_in_factory = $("#txt_electricity_load_in_factory").val();		
	var partnership_deed= '';
        for (var i=0; i < document.frm_ssi_registration.rd_partnership_deed.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_partnership_deed[i].checked)
     		 {
       			 partnership_deed = document.frm_ssi_registration.rd_partnership_deed[i].value;
     		 }
   		}
	var memorandum_and_articles_of_association= '';
        for (var i=0; i < document.frm_ssi_registration.rd_memorandum_and_articles_of_association.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_memorandum_and_articles_of_association[i].checked)
     		 {
       			 memorandum_and_articles_of_association = document.frm_ssi_registration.rd_memorandum_and_articles_of_association[i].value;
     		 }
   		}		
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var cust_code=$("#txt_client_code").val();
    var year=$("#txt_finacial_year").val();
	var pan_number=$("#txt_pan_number").val();
	
	/////////////////////////New Chnages /////////////////////////////////
	
	var area_of_location = $("#cmb_area_of_location").val();
	var nature_of_activity = $("#cmb_nature_of_activity").val();
	var land = $("#txt_land").val();
	var building = $("#txt_building").val();
	var plant_and_machinery = $("#txt_plant_and_machinery").val();
	var other_fixed_asset = $("#txt_other_fixed_asset").val();
	var total = $("#txt_total").val();
	var investment_in_plant_and_machinery = $("#txt_investment_in_plant_and_machinery").val();
	var total_value = $("#txt_total_value").val();
	var hp = $("#txt_hp").val();
	var kw = $("#txt_kw").val();
	var managerial_and_officer_staff = $("#txt_managerial_and_officer_staff").val();
	var supervisory_and_workers = $("#txt_supervisory_and_workers").val();
	var whether_reg_under_factories_act= '';
        for (var i=0; i < document.frm_ssi_registration.rdb_whether_reg_under_factories_act.length; i++)
  		 {
   			if (document.frm_ssi_registration.rdb_whether_reg_under_factories_act[i].checked)
     		 {
       			 whether_reg_under_factories_act = document.frm_ssi_registration.rdb_whether_reg_under_factories_act[i].value;
     		 }
   		}	
	
	
	var table = document.getElementById('dataTable');
      var rowCount = table.rows.length;
		
	    
		var sr_no = new Array();
		var name = new Array();
		var item_code = new Array();
		var imported_indigenous = new Array();
		var annual_consumption_value = new Array();
	
	
	
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
		
				
				
	  
	  			  sr_no.push(txtBox1);
	              name.push(txtBox2);
				  item_code.push(txtBox3);
				  imported_indigenous.push(txtBox4);
				  annual_consumption_value.push(txtBox5);
			

				}
				
				//////////////////////////////////////////////////new 6 may chnages ///////////////////////////////////////////////////////////////////////
				var nature_of_operation = $("#cmb_nature_of_operation").val();
				var commodity_dealt_in = $("#txt_commodity_dealt_in").val();
				var category_of_business = $("#cmb_category_of_business").val();
				var annual_turn_over = $("#txt_annual_turn_over").val();
				var annual_production = $("#txt_annual_production").val();
				var annual_production_in_units = $("#txt_annual_production_in_units").val();
				var date_of_intallation_machinery = $("#txt_date_of_intallation_machinery").val();
				
				var stamp_and_signature_on_form= '';
                 for (var i=0; i < document.frm_ssi_registration.rd_stamp_and_signature_on_form.length; i++)
  		          {
   			        if (document.frm_ssi_registration.rd_stamp_and_signature_on_form[i].checked)
     		          {
       			       stamp_and_signature_on_form = document.frm_ssi_registration.rd_stamp_and_signature_on_form[i].value;
     		           }
   		           }	
				   
			  var owner_no_objection_certificate_if_rented_business_place = '';
   			     if (document.frm_ssi_registration.chk_owner_no_objection_certificate_if_rented_business_place.checked == true)
     		  {
       			 owner_no_objection_certificate_if_rented_business_place = document.frm_ssi_registration.chk_owner_no_objection_certificate_if_rented_business_place.value;
     		  }   
			 
			  var owner_no_objection_certificate_if_rented = '';
   			     if (document.frm_ssi_registration.chk_owner_no_objection_certificate_if_rented.checked == true)
     		  {
       			 owner_no_objection_certificate_if_rented = document.frm_ssi_registration.chk_owner_no_objection_certificate_if_rented.value;
     		  }   
	            
$.post('../controller/add_ssi_registration.php', {ssir_no:ssir_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,passport_owned_b:passport_owned_b,driving_license_owned_b:driving_license_owned_b,election_card_owned_b:election_card_owned_b,other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,	   
electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,
other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,electricity_bill_owned_r:electricity_bill_owned_r,muncipal_tax_reciept_owned_r:muncipal_tax_reciept_owned_r,passport_owned_r:passport_owned_r,driving_license_owned_r:driving_license_owned_r,election_card_owned_r:election_card_owned_r,
other_owned_r:other_owned_r,txt_other_owned_r:txt_other_owned_r,electricity_bill_rented_r:electricity_bill_rented_r,muncipal_tax_reciept_rented_r:muncipal_tax_reciept_rented_r,certificate_rented_r:certificate_rented_r,other_rented_r:other_rented_r,txt_other_rented_r:txt_other_rented_r,date_of_commencement:date_of_commencement,estimated_charges:estimated_charges,shop_act_license:shop_act_license,grampanchayat_noc:grampanchayat_noc,pan:pan,pan_text:pan_text,details_of_plant_and_machinary_owned:details_of_plant_and_machinary_owned,place_of_business:place_of_business,place_of_business_text:place_of_business_text,name_of_bank:name_of_bank,branch:branch,account_number:account_number,micr_code:micr_code,request_letter:request_letter,electricity_load_in_factory:electricity_load_in_factory,partnership_deed:partnership_deed,memorandum_and_articles_of_association:memorandum_and_articles_of_association,prepared_by:prepared_by,work_done_by:work_done_by,cust_code:cust_code,year:year,pan_number:pan_number,area_of_location:area_of_location,nature_of_activity:nature_of_activity,land:land,building:building,plant_and_machinery:plant_and_machinery,other_fixed_asset:other_fixed_asset,total:total,investment_in_plant_and_machinery:investment_in_plant_and_machinery,total_value:total_value,hp:hp,kw:kw,managerial_and_officer_staff:managerial_and_officer_staff,supervisory_and_workers:supervisory_and_workers,whether_reg_under_factories_act:whether_reg_under_factories_act,'sr_no[]':sr_no,'name[]':name,'item_code[]':item_code,'imported_indigenous[]':imported_indigenous,'annual_consumption_value[]':annual_consumption_value,nature_of_operation:nature_of_operation,commodity_dealt_in:commodity_dealt_in,category_of_business:category_of_business,annual_turn_over:annual_turn_over,annual_production:annual_production,annual_production_in_units:annual_production_in_units,date_of_intallation_machinery:date_of_intallation_machinery,stamp_and_signature_on_form:stamp_and_signature_on_form,owner_no_objection_certificate_if_rented_business_place:owner_no_objection_certificate_if_rented_business_place,owner_no_objection_certificate_if_rented:owner_no_objection_certificate_if_rented}, 
function(data){
$('#error').text(data);
});
}
///////////////////////////////////////////Code Validation Update SSi Registration////////////////

function button_enable_update_ssi_registration()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_ssi_registration');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
////////////////////////////////Code for update SSI Registration
function update_ssi_registration()
{    

     if(validate_generic_remark_compulsory()==false)
       {return false ;}
    button_enable_update_ssi_registration()
	var ssir_no = $("#txt_ssir_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var constitution= '';
        for (var i=0; i < document.frm_ssi_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_ssi_registration.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();
 	
	var electricity_bill_owned_b = '';
   			if (document.frm_ssi_registration.electricity_bill_owned_b.checked == true)
     		 {

       			 electricity_bill_owned_b = document.frm_ssi_registration.electricity_bill_owned_b.value;
     		 }
   	var muncipal_tax_reciept_owned_b = '';
   			if (document.frm_ssi_registration.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_ssi_registration.muncipal_tax_reciept_owned_b.value;
     		 }
   	var passport_owned_b = '';
   			if (document.frm_ssi_registration.passport_owned_b.checked == true)
     		 {
       			 passport_owned_b = document.frm_ssi_registration.passport_owned_b.value;
     		 }	
   	var driving_license_owned_b = '';
   			if (document.frm_ssi_registration.driving_license_owned_b.checked == true)
     		 {
       			 driving_license_owned_b = document.frm_ssi_registration.driving_license_owned_b.value;
     		 }	
	var election_card_owned_b = '';
   			if (document.frm_ssi_registration.election_card_owned_b.checked == true)
     		 {
       			 election_card_owned_b = document.frm_ssi_registration.election_card_owned_b.value;
     		 }
	var other_owned_b = '';
		
   			if (document.frm_ssi_registration.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_ssi_registration.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();
		 			 
			 
		
	var electricity_bill_rented_b = '';
   			if (document.frm_ssi_registration.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_ssi_registration.electricity_bill_rented_b.value;
     		 }	
			
	var muncipal_tax_reciept_rented_b = '';
   			if (document.frm_ssi_registration.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_ssi_registration.muncipal_tax_reciept_rented_b.value;
     		 }				 
	var certificate_rented_b = '';
   			if (document.frm_ssi_registration.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_ssi_registration.certificate_rented_b.value;
     		 }	
	var other_rented_b = '';
		
   			if (document.frm_ssi_registration.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_ssi_registration.other_rented_b.value;
     		 }	
			 
	var txt_other_rented_b = $("#txt_other_rented_b").val();
		 
			 
			 
	var electricity_bill_owned_r = '';
   			if (document.frm_ssi_registration.electricity_bill_owned_r.checked == true)
     		 {
       			 electricity_bill_owned_r = document.frm_ssi_registration.electricity_bill_owned_r.value;
     		 }	
			 
	var muncipal_tax_reciept_owned_r = '';
   			if (document.frm_ssi_registration.muncipal_tax_reciept_owned_r.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_r = document.frm_ssi_registration.muncipal_tax_reciept_owned_r.value;
     		 }	
	var passport_owned_r = '';
   			if (document.frm_ssi_registration.passport_owned_r.checked == true)
     		 {
       			 passport_owned_r = document.frm_ssi_registration.passport_owned_r.value;
     		 }	
	var driving_license_owned_r = '';
   			if (document.frm_ssi_registration.driving_license_owned_r.checked == true)
     		 {
       			 driving_license_owned_r = document.frm_ssi_registration.driving_license_owned_r.value;
     		 }	
	var election_card_owned_r = '';
   			if (document.frm_ssi_registration.election_card_owned_r.checked == true)
     		 {
       			 election_card_owned_r = document.frm_ssi_registration.election_card_owned_r.value;
     		 }		
	var other_owned_r = '';
		
   			if (document.frm_ssi_registration.other_owned_r.checked == true)
     		 {
       			 other_owned_r = document.frm_ssi_registration.other_owned_r.value;
     		 }	
			 
	var txt_other_owned_r = $("#txt_other_owned_r").val();		 
		 
	var electricity_bill_rented_r = '';
   			if (document.frm_ssi_registration.electricity_bill_rented_r.checked == true)
     		 {
       			 electricity_bill_rented_r = document.frm_ssi_registration.electricity_bill_rented_r.value;
     		 }
			 
	var muncipal_tax_reciept_rented_r = '';
   			if (document.frm_ssi_registration.muncipal_tax_reciept_rented_r.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_r = document.frm_ssi_registration.muncipal_tax_reciept_rented_r.value;
     		 }	
			 	
	var certificate_rented_r = '';
   			if (document.frm_ssi_registration.certificate_rented_r.checked == true)
     		 {
       			 certificate_rented_r = document.frm_ssi_registration.certificate_rented_r.value;
     		 }
				
	var other_rented_r = '';
		
   			if (document.frm_ssi_registration.other_rented_r.checked == true)
     		 {
       			 other_rented_r = document.frm_ssi_registration.other_rented_r.value;
     		 }	
			 
	var txt_other_rented_r = $("#txt_other_rented_r").val();					 
			 
    var date_of_commencement = $("#txt_date_of_commencement").val();
    var estimated_charges = $("#txt_estimated_charges").val();
	var shop_act_license= '';
        for (var i=0; i < document.frm_ssi_registration.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_shop_act_license[i].checked)
     		 {
       			 shop_act_license = document.frm_ssi_registration.rd_shop_act_license[i].value;
     		 }
   		}
	var grampanchayat_noc= '';
        for (var i=0; i < document.frm_ssi_registration.rd_grampanchayat_noc.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_grampanchayat_noc[i].checked)
     		 {
       			 grampanchayat_noc = document.frm_ssi_registration.rd_grampanchayat_noc[i].value;
     		 }
   		}	 
	var pan= '';
        for (var i=0; i < document.frm_ssi_registration.rd_pan.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_pan[i].checked)
     		 {
       			 pan = document.frm_ssi_registration.rd_pan[i].value;
     		 }
   		}

 
    var pan_text = $("#txt_pan_text").val();	
	
	var details_of_plant_and_machinary_owned = $("#txt_details_of_plant_and_machinary_owned").val();		
	var place_of_business= '';
        for (var i=0; i < document.frm_ssi_registration.rd_place_of_business.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_place_of_business[i].checked)
     		 {
       			 place_of_business = document.frm_ssi_registration.rd_place_of_business[i].value;
     		 }
   		}
			
	var place_of_business_text = $("#txt_place_of_business_text").val();		
	var name_of_bank = $("#txt_name_of_bank").val();
	var branch = $("#txt_branch").val();
	var account_number = $("#txt_account_number").val();
	var micr_code = $("#txt_micr_code").val();
	var details_of_plant_and_machinary_owned = $("#txt_details_of_plant_and_machinary_owned").val();		
	var request_letter= '';
        for (var i=0; i < document.frm_ssi_registration.rd_request_letter.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_request_letter[i].checked)
     		 {
       			 request_letter = document.frm_ssi_registration.rd_request_letter[i].value;
     		 }
   		}	
	var electricity_load_in_factory = $("#txt_electricity_load_in_factory").val();		
	var partnership_deed= '';
        for (var i=0; i < document.frm_ssi_registration.rd_partnership_deed.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_partnership_deed[i].checked)
     		 {
       			 partnership_deed = document.frm_ssi_registration.rd_partnership_deed[i].value;
     		 }
   		}
	var memorandum_and_articles_of_association= '';
        for (var i=0; i < document.frm_ssi_registration.rd_memorandum_and_articles_of_association.length; i++)
  		 {
   			if (document.frm_ssi_registration.rd_memorandum_and_articles_of_association[i].checked)
     		 {
       			 memorandum_and_articles_of_association = document.frm_ssi_registration.rd_memorandum_and_articles_of_association[i].value;
     		 }
   		}		
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
    /////////////////////////////new chnages.............../////////////
	var area_of_location = $("#cmb_area_of_location").val();
	var nature_of_activity = $("#cmb_nature_of_activity").val();
	var land = $("#txt_land").val();
	var building = $("#txt_building").val();
	var plant_and_machinery = $("#txt_plant_and_machinery").val();
	var other_fixed_asset = $("#txt_other_fixed_asset").val();
	var total = $("#txt_total").val();
	var investment_in_plant_and_machinery = $("#txt_investment_in_plant_and_machinery").val();
	var total_value = $("#txt_total_value").val();
	var hp = $("#txt_hp").val();
	var kw = $("#txt_kw").val();
	var managerial_and_officer_staff = $("#txt_managerial_and_officer_staff").val();
	var supervisory_and_workers = $("#txt_supervisory_and_workers").val();
	var whether_reg_under_factories_act= '';
        for (var i=0; i < document.frm_ssi_registration.rdb_whether_reg_under_factories_act.length; i++)
  		 {
   			if (document.frm_ssi_registration.rdb_whether_reg_under_factories_act[i].checked)
     		 {
       			 whether_reg_under_factories_act = document.frm_ssi_registration.rdb_whether_reg_under_factories_act[i].value;
     		 }
   		}	
	
	
	var table = document.getElementById('dataTable');
      var rowCount = table.rows.length;
		
	    
		var sr_no = new Array();
		var name = new Array();
		var item_code = new Array();
		var imported_indigenous = new Array();
		var annual_consumption_value = new Array();
	
	
	
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
		
				
				
	  
	  			  sr_no.push(txtBox1);
	              name.push(txtBox2);
				  item_code.push(txtBox3);
				  imported_indigenous.push(txtBox4);
				  annual_consumption_value.push(txtBox5);
			

				}
				//////////////////////////////////////////////////new 6 may chnages ///////////////////////////////////////////////////////////////////////
				var nature_of_operation = $("#cmb_nature_of_operation").val();
				var commodity_dealt_in = $("#txt_commodity_dealt_in").val();
				var category_of_business = $("#cmb_category_of_business").val();
				var annual_turn_over = $("#txt_annual_turn_over").val();
				var annual_production = $("#txt_annual_production").val();
				var annual_production_in_units = $("#txt_annual_production_in_units").val();
				var date_of_intallation_machinery = $("#txt_date_of_intallation_machinery").val();
				
				var stamp_and_signature_on_form= '';
                 for (var i=0; i < document.frm_ssi_registration.rd_stamp_and_signature_on_form.length; i++)
  		          {
   			        if (document.frm_ssi_registration.rd_stamp_and_signature_on_form[i].checked)
     		          {
       			       stamp_and_signature_on_form = document.frm_ssi_registration.rd_stamp_and_signature_on_form[i].value;
     		           }
   		           }	
				   
				   
				    var owner_no_objection_certificate_if_rented_business_place = '';
   			     if (document.frm_ssi_registration.chk_owner_no_objection_certificate_if_rented_business_place.checked == true)
     		  {
       			 owner_no_objection_certificate_if_rented_business_place = document.frm_ssi_registration.chk_owner_no_objection_certificate_if_rented_business_place.value;
     		  }   
			 
			  var owner_no_objection_certificate_if_rented = '';
   			     if (document.frm_ssi_registration.chk_owner_no_objection_certificate_if_rented.checked == true)
     		  {
       			 owner_no_objection_certificate_if_rented = document.frm_ssi_registration.chk_owner_no_objection_certificate_if_rented.value;
     		  }   

$.post('../controller/update_ssi_registration.php', {ssir_no:ssir_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,passport_owned_b:passport_owned_b,driving_license_owned_b:driving_license_owned_b,election_card_owned_b:election_card_owned_b,other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,	   
electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,
other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,electricity_bill_owned_r:electricity_bill_owned_r,muncipal_tax_reciept_owned_r:muncipal_tax_reciept_owned_r,passport_owned_r:passport_owned_r,driving_license_owned_r:driving_license_owned_r,election_card_owned_r:election_card_owned_r,
other_owned_r:other_owned_r,txt_other_owned_r:txt_other_owned_r,electricity_bill_rented_r:electricity_bill_rented_r,muncipal_tax_reciept_rented_r:muncipal_tax_reciept_rented_r,certificate_rented_r:certificate_rented_r,other_rented_r:other_rented_r,txt_other_rented_r:txt_other_rented_r,date_of_commencement:date_of_commencement,estimated_charges:estimated_charges,shop_act_license:shop_act_license,grampanchayat_noc:grampanchayat_noc,pan:pan,pan_text:pan_text,details_of_plant_and_machinary_owned:details_of_plant_and_machinary_owned,place_of_business:place_of_business,place_of_business_text:place_of_business_text,name_of_bank:name_of_bank,branch:branch,account_number:account_number,micr_code:micr_code,request_letter:request_letter,electricity_load_in_factory:electricity_load_in_factory,partnership_deed:partnership_deed,memorandum_and_articles_of_association:memorandum_and_articles_of_association,prepared_by:prepared_by,work_done_by:work_done_by,area_of_location:area_of_location,nature_of_activity:nature_of_activity,land:land,building:building,plant_and_machinery:plant_and_machinery,other_fixed_asset:other_fixed_asset,total:total,investment_in_plant_and_machinery:investment_in_plant_and_machinery,total_value:total_value,hp:hp,kw:kw,managerial_and_officer_staff:managerial_and_officer_staff,supervisory_and_workers:supervisory_and_workers,whether_reg_under_factories_act:whether_reg_under_factories_act,'sr_no[]':sr_no,'name[]':name,'item_code[]':item_code,'imported_indigenous[]':imported_indigenous,'annual_consumption_value[]':annual_consumption_value,nature_of_operation:nature_of_operation,commodity_dealt_in:commodity_dealt_in,category_of_business:category_of_business,annual_turn_over:annual_turn_over,annual_production:annual_production,annual_production_in_units:annual_production_in_units,date_of_intallation_machinery:date_of_intallation_machinery,stamp_and_signature_on_form:stamp_and_signature_on_form,owner_no_objection_certificate_if_rented_business_place:owner_no_objection_certificate_if_rented_business_place,owner_no_objection_certificate_if_rented:owner_no_objection_certificate_if_rented}, 
function(data){
$('#error').text(data);
});
}
////////////////////////////////////////Validation for add SSI cancellation/////////////
function validate_ssi_cancellation()
{
	 // 
//	  var a = document.getElementById("txt_ssic_no").value;
//	  var b = document.getElementById("txt_date").value;
//	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_address_of_business_place1").value;
	
	  var btn = document.getElementById("btn_ssi_cancellation");
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  if(/*a!='' && b!='' && c!='select' &&*/ d!='' && e!='' && f!='' && g!='')
	  { 
	    var constitution = '';
		for (var i=0; i < document.frm_ssi_cancellation.rd_constitution.length; i++)
  		 {
   			if (document.frm_ssi_cancellation.rd_constitution[i].checked)
     		 {
				constitution = document.frm_ssi_cancellation.rd_constitution[i].value;
     		 }
   		}
	    btn.disabled = true;
		// btn_creat_task.style.display ='block' ;//add this
	  // bt_save.style.display ='none';//two line for enable button 
	  }
	  else
	  {
	    btn.disabled = false;
	  }
}

////////////////////////////////////////Code for add SSI Cancellation///////
function add_ssi_cancellation()
{   

     if(validate_generic_remark_compulsory()==false)
       {return false ;}
	validate_ssi_cancellation();
	var ssic_no = $("#txt_ssic_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var penalty = $("#txt_penalty").val();	
	var rd_constitution= '';
        for (var i=0; i < document.frm_ssi_cancellation.rd_constitution.length; i++)
  		 {
   			if (document.frm_ssi_cancellation.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_ssi_cancellation.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_financial_year").val();
	var cust_code = $("#txt_cust_code").val();
	
 	var closing_down_of_business_activity = '';
   			if (document.frm_ssi_cancellation.closing_down_of_business_activity.checked == true)
     		 {
       			 closing_down_of_business_activity = document.frm_ssi_cancellation.closing_down_of_business_activity.value;
     		 }
   	var any_other_reason = '';
   			if (document.frm_ssi_cancellation.any_other_reason.checked == true)
     		 {
       			 any_other_reason = document.frm_ssi_cancellation.any_other_reason.value;
     		 }
	var other_reason = $("#txt_other_reason").val();
	var original_certificate_of_registration= '';
        for (var i=0; i < document.frm_ssi_cancellation.rd_original_certificate_of_registration.length; i++)
  		 {
   			if (document.frm_ssi_cancellation.rd_original_certificate_of_registration[i].checked)
     		 {
       			 original_certificate_of_registration = document.frm_ssi_cancellation.rd_original_certificate_of_registration[i].value;
     		 }
   		}
	
    var estimated_charges = $("#txt_estimated_charges").val();	
	var proof_showing_reason_for_cancellation = $("#txt_proof_showing_reason_for_cancellation").val();		
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
$.post('../controller/add_ssi_cancellation.php', {ssic_no:ssic_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,penalty:penalty,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pincode:pincode,closing_down_of_business_activity:closing_down_of_business_activity,any_other_reason:any_other_reason,other_reason:other_reason,original_certificate_of_registration:original_certificate_of_registration,estimated_charges:estimated_charges,proof_showing_reason_for_cancellation:proof_showing_reason_for_cancellation,prepared_by:prepared_by,work_done_by:work_done_by,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code}, 
function(data){
$('#error').text(data);
});
}
////////////////////////////////////validation For Update SSI Cancellation//////////////////////////////
function button_enable_update_ssi_cancellation()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_ssi_cancellation');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
//////////////////////////////////////////Code For Update SSI Cancellation////////////////////////
function update_ssi_cancellation()
{   
    if(validate_generic_remark_compulsory()==false)
       {return false ;}
	button_enable_update_ssi_cancellation();   
	var ssic_no = $("#txt_ssic_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var penalty = $("#txt_penalty").val();	
	var rd_constitution= '';
        for (var i=0; i < document.frm_ssi_cancellation.rd_constitution.length; i++)
  		 {
   			if (document.frm_ssi_cancellation.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_ssi_cancellation.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_financial_year").val();
	var cust_code = $("#txt_cust_code").val();

 	var closing_down_of_business_activity = '';
   			if (document.frm_ssi_cancellation.closing_down_of_business_activity.checked == true)
     		 {
       			 closing_down_of_business_activity = document.frm_ssi_cancellation.closing_down_of_business_activity.value;
     		 }
   	var any_other_reason = '';
   			if (document.frm_ssi_cancellation.any_other_reason.checked == true)
     		 {
       			 any_other_reason = document.frm_ssi_cancellation.any_other_reason.value;
     		 }
	var other_reason = $("#txt_other_reason").val();
	var original_certificate_of_registration= '';
        for (var i=0; i < document.frm_ssi_cancellation.rd_original_certificate_of_registration.length; i++)
  		 {
   			if (document.frm_ssi_cancellation.rd_original_certificate_of_registration[i].checked)
     		 {
       			 original_certificate_of_registration = document.frm_ssi_cancellation.rd_original_certificate_of_registration[i].value;
     		 }
   		}
	
    var estimated_charges = $("#txt_estimated_charges").val();	
	var proof_showing_reason_for_cancellation = $("#txt_proof_showing_reason_for_cancellation").val();		
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
$.post('../controller/update_ssi_cancellation.php', {ssic_no:ssic_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,penalty:penalty,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pincode:pincode,closing_down_of_business_activity:closing_down_of_business_activity,any_other_reason:any_other_reason,other_reason:other_reason,original_certificate_of_registration:original_certificate_of_registration,estimated_charges:estimated_charges,proof_showing_reason_for_cancellation:proof_showing_reason_for_cancellation,prepared_by:prepared_by,work_done_by:work_done_by,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code,}, 
function(data){
$('#error').text(data);
});
}

///////////////////////////////////Code For Validfation//////////////////////
function  validate_import_export()
{
	  /*var a = document.getElementById("txt_pa_no").value;
	  var b = document.getElementById("txt_date").value;*/
	//  var c = document.getElementById("txt_name_of_firm").value;*/
	  var d = document.getElementById("txt_name_of_signatory").value;
	
	  var btn = document.getElementById("btn_add_import_export_code_registration");
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  if(/*a!='' && b!='' &&c!='' &&*/  d!='')
	  { 
	 //  btn_creat_task.style.display ='block' ;//add this
	 //  bt_save.style.display ='none';//two line for enable button 
	   	   btn.disabled = true;
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}
///////////////////////////////////////Code For Add Import Export code Registration/////////////////
function add_import_export_code_registration(){
	   
	    if(validate_generic_remark_compulsory()==false)
       {return false ;}
	   validate_import_export();
       var str_no = $("#txt_str_no").val();
	   var date=$("#txt_date").val();
	   var nwr_no = $("#txt_nwr_no").val();
	   var vn_no = $("#txt_vn_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var firm_name = $("#txt_name_of_firm").val();
	   var penalty = $("#txt_penalty").val();
	   
	   var address1 = $("#txt_address1").val();
	   var address2 = $("#txt_address2").val();
	   var address3 = $("#txt_address3").val();
	   var address4 = $("#txt_address4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var pin_code = $("#txt_pincode").val();
	   var pan_no = $("#txt_pan_no").val();
	   var finacial_year = $("#txt_finacial_year").val();
	   var cust_code = $("#txt_cust_code").val();
		  
		var contitution = '';
		 for (var i=0; i < document.frm_add_import_export_code_registration.radio_constitution.length; i++)
  		 {
   			if (document.frm_add_import_export_code_registration.radio_constitution[i].checked)
     		 {
       			 contitution = document.frm_add_import_export_code_registration.radio_constitution[i].value;
     		 }
   		}
		
		
		if(contitution =='')
		{
		  alert("Please Select Constitution");
		  return false;
		}
		
		
	   var name_of_signatory = $("#txt_name_of_signatory").val();
	   //var add_of_place = $("#txt_add_of_place").val();
		
	
		if(document.getElementById("electricity_bill_owned").checked==true)
		{
			var electricity_owned = document.frm_add_import_export_code_registration.electricity_bill_owned.value;	
		}
		else
		{
		var electricity_owned ='';	
		}
		
		
		if(document.getElementById("municipal_tax_receipt_owned").checked==true)
		{
			var municipal_tax_receipt_owned = document.frm_add_import_export_code_registration.municipal_tax_receipt_owned.value;	
		}
		else
		{
			var municipal_tax_receipt_owned='';
		}
		
		if(document.getElementById("passport_owned").checked==true)
		{
			var passport_owned = document.frm_add_import_export_code_registration.passport_owned.value;	
		}
		else
		{
			var passport_owned ='';
		}
		if(document.getElementById("drive_license_owned").checked==true)
		{
			var drive_license_owned = document.frm_add_import_export_code_registration.drive_license_owned.value;	
		}
		else
		{
			var drive_license_owned ='';
		}
		
		
		
		if(document.getElementById("electricity_bill_rented").checked==true)
		{
			var electricity_bill_rented = document.frm_add_import_export_code_registration.electricity_bill_rented.value;	
		}
		else
		{
			var electricity_bill_rented='';
		}
		
		if(document.getElementById("municipal_tax_receipt_rented").checked == true)
		{
			var municipal_tax_receipt_rented = document.frm_add_import_export_code_registration.municipal_tax_receipt_rented.value;	
		}
		else
		{
			var municipal_tax_receipt_rented ='';
		}
		
		if(document.getElementById("certificate_rented").checked == true)
		{
			var certificate_rented = document.frm_add_import_export_code_registration.certificate_rented.value;	
		}
		else
		{
			var certificate_rented ='';
		}
		
		
		
		if(document.getElementById("electricity_bill_address_owned").checked==true)
		{
			var electricity_bill_address_owned = document.frm_add_import_export_code_registration.electricity_bill_address_owned.value;	
		}
		else
		{
		var electricity_bill_address_owned ='';	
		}
		
		
		if(document.getElementById("municipal_tax_receipt_address_owned").checked==true)
		{
			var municipal_tax_receipt_address_owned = document.frm_add_import_export_code_registration.municipal_tax_receipt_address_owned.value;	
		}
		else
		{
			var municipal_tax_receipt_address_owned='';
		}
		
		if(document.getElementById("passport_address_owned").checked==true)
		{
			var passport_address_owned = document.frm_add_import_export_code_registration.passport_address_owned.value;	
		}
		else
		{
			var passport_address_owned ='';
		}
		
		
		if(document.getElementById("drive_license_address_owned").checked==true)
		{
			var drive_license_address_owned = document.frm_add_import_export_code_registration.drive_license_address_owned.value;	
		}
		else
		{
			var drive_license_address_owned ='';
		}
		
		if(document.getElementById("election_card_address_owned").checked==true)
		{
			var election_card_address_owned = document.frm_add_import_export_code_registration.election_card_address_owned.value;	
		}
		else
		{
			var election_card_address_owned ='';
		}
		
		
		
		if(document.getElementById("electricity_bill_address_rented").checked==true)
		{
			var electricity_bill_address_rented = document.frm_add_import_export_code_registration.electricity_bill_address_rented.value;	
		}
		else
		{
			var electricity_bill_address_rented='';
		}
		
		if(document.getElementById("municipal_tax_receipt_address_rented").checked == true)
		{
			var municipal_tax_receipt_address_rented = document.frm_add_import_export_code_registration.municipal_tax_receipt_address_rented.value;	
		}
		else
		{
			var municipal_tax_receipt_address_rented ='';
		}
		
		if(document.getElementById("objection_certificate_address_rented").checked == true)
		{
			var objection_certificate_address_rented = document.frm_add_import_export_code_registration.objection_certificate_address_rented.value;	
		}
		else
		{
			var objection_certificate_address_rented ='';
		}
		
		
	   var date_of_business = $("#txt_date_of_business").val();
	   var estimated_charges = $("#txt_estimated_charges").val();
	   
	   if(document.getElementById("shop_act_license").checked==true)
		{
			var shop_act_license = document.frm_add_import_export_code_registration.shop_act_license.value;	
		}
		else
		{
			var shop_act_license='';
		}
		
		if(document.getElementById("grampanchayat_objection_certificate").checked == true)
		{
			var grampanchayat_objection_certificate = document.frm_add_import_export_code_registration.grampanchayat_objection_certificate.value;	
		}
		else
		{
			var grampanchayat_objection_certificate ='';
		}
		
		if(document.getElementById("pan_of_proprietor").checked == true)
		{
			var pan_of_proprietor = document.frm_add_import_export_code_registration.pan_of_proprietor.value;	
		}
		else
		{
			var pan_of_proprietor ='';
		}
		
		
		if(document.getElementById("grampanchayat_objection_certificate").checked == true)
		{
			var grampanchayat_objection_certificate = document.frm_add_import_export_code_registration.grampanchayat_objection_certificate.value;	
		}
		else
		{
			var grampanchayat_objection_certificate ='';
		}
		
		if(document.getElementById("pan_of_proprietor").checked == true)
		{
			var pan_of_proprietor = document.frm_add_import_export_code_registration.pan_of_proprietor.value;	
		}
		else
		{
			var pan_of_proprietor ='';
		}
		
		
		if(document.getElementById("chk_partnership").checked == true)
		{
			var partnership1 = document.frm_add_import_export_code_registration.chk_partnership.value;	
		}
		else
		{
			var partnership1 ='';
		}
		
		
		if(document.getElementById("chk_private_limited").checked == true)
		{
			var pvt_ltd1 = document.frm_add_import_export_code_registration.chk_private_limited.value;	
		}
		else
		{
			var pvt_ltd1 ='';
		}
		
		
		if(document.getElementById("chk_directors").checked == true)
		{
			var directors = document.frm_add_import_export_code_registration.chk_directors.value;	
		}
		else
		{
			var directors ='';
		}
		
		if(document.getElementById("chk_moa_aoa").checked==true)
		{
			var moa_aoa = document.frm_add_import_export_code_registration.chk_moa_aoa.value;	
		}
		else
		{
		var moa_aoa ='';	
		}
		
	   var nature = $("#txt_nature_provided").val();
	   var business_branch = $("#txt_business_branch").val();
	   var bank_name = $("#txt_name_of_bank").val();
	   var bank_branch = $("#txt_branch").val();
	   var acc_no = $("#txt_acc_no").val();
	   
	   var micr_code = $("#txt_micr_code").val();
	   var partnership_firm = $("#txt_partnership_firm").val();
	   var memorandum = $("#txt_private_limited").val();
	   var profession_tax = $("#txt_profession_tax_no").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();	
	   var approved_by = $("#txt_approved_by").val();	
	  
	   if(document.getElementById("chk_moa_aoa").checked==true)
		{
			var moa_aoa = document.frm_add_import_export_code_registration.chk_moa_aoa.value;	
		}
		else
		{
		var moa_aoa ='';	
		}
		
		if(document.getElementById("chk_cretificate_of_incorporation").checked==true)
		{
			var cretificate_of_incorporation = document.frm_add_import_export_code_registration.chk_cretificate_of_incorporation.value;	
		}
		else
		{
		var cretificate_of_incorporation ='';	
		}
		
		if(document.getElementById("chk_list_of_directors").checked==true)
		{
			var list_of_directors = document.frm_add_import_export_code_registration.chk_list_of_directors.value;	
		}
		else
		{
		var list_of_directors ='';	
		}
		
		if(document.getElementById("chk_bank_certificate_private_ltd").checked==true)
		{
			var bank_certificate_private_ltd = document.frm_add_import_export_code_registration.chk_bank_certificate_private_ltd.value;	
		}
		else
		{
		var bank_certificate_private_ltd ='';	
		}
		
		if(document.getElementById("chk_partnership_deed").checked==true)
		{
			var partnership_deed_proff = document.frm_add_import_export_code_registration.chk_partnership_deed.value;	
		}
		else
		{
		var partnership_deed_proff ='';	
		}
	
		if(document.getElementById("chk_list_of_all_partners").checked==true)
		{
			var list_of_all_partners = document.frm_add_import_export_code_registration.chk_list_of_all_partners.value;	
		}
		else
		{
		var list_of_all_partners ='';	
		}
	
		
		if(document.getElementById("chk_address_of_proff").checked==true)
		{
			var address_of_proff = document.frm_add_import_export_code_registration.chk_address_of_proff.value;	
		}
		else
		{
		var address_of_proff ='';	
		}
		
		if(document.getElementById("chk_bank_certificate_partnership").checked==true)
		{
			var bank_certificate_partnership = document.frm_add_import_export_code_registration.chk_bank_certificate_partnership.value;	
		}
		else
		{
		var bank_certificate_partnership ='';	
		}
		
		var bank_certificate = '';
		 for (var i=0; i < document.frm_add_import_export_code_registration.rdb_bank_certificate.length; i++)
  		 {
   			if (document.frm_add_import_export_code_registration.rdb_bank_certificate[i].checked)
     		 {
       			 bank_certificate = document.frm_add_import_export_code_registration.rdb_bank_certificate[i].value;
     		 }
   		}
		
		
		var company_letter_head_dup = '';
		 for (var i=0; i < document.frm_add_import_export_code_registration.rd_company_letter_head_dup.length; i++)
  		 {
   			if (document.frm_add_import_export_code_registration.rd_company_letter_head_dup[i].checked)
     		 {
       			 company_letter_head_dup = document.frm_add_import_export_code_registration.rd_company_letter_head_dup[i].value;
     		 }
   		}
		var passport_size_photo = '';
		 for (var i=0; i < document.frm_add_import_export_code_registration.rd_passport_size_photo.length; i++)
  		 {
   			if (document.frm_add_import_export_code_registration.rd_passport_size_photo[i].checked)
     		 {
       			 passport_size_photo = document.frm_add_import_export_code_registration.rd_passport_size_photo[i].value;
     		 }
   		}

$.post('../controller/import_export_code_registration.php', {str_no:str_no,date:date ,nwr_no:nwr_no, vn_no:vn_no, token_no:token_no, firm_name:firm_name, penalty:penalty,contitution:contitution, name_of_signatory:name_of_signatory, address1:address1,address2:address2,address3:address3,address4:address4,city:city,state:state,pin_code:pin_code,pan_no:pan_no,finacial_year:finacial_year,cust_code:cust_code, electricity_owned:electricity_owned, municipal_tax_receipt_owned:municipal_tax_receipt_owned, passport_owned:passport_owned, drive_license_owned:drive_license_owned, electricity_bill_rented:electricity_bill_rented, municipal_tax_receipt_rented:municipal_tax_receipt_rented, certificate_rented:certificate_rented, electricity_bill_address_owned:electricity_bill_address_owned, municipal_tax_receipt_address_owned:municipal_tax_receipt_address_owned, passport_address_owned:passport_address_owned, drive_license_address_owned:drive_license_address_owned, election_card_address_owned:election_card_address_owned, electricity_bill_address_rented:electricity_bill_address_rented, municipal_tax_receipt_address_rented:municipal_tax_receipt_address_rented, objection_certificate_address_rented:objection_certificate_address_rented, date_of_business:date_of_business, estimated_charges:estimated_charges, shop_act_license:shop_act_license, grampanchayat_objection_certificate:grampanchayat_objection_certificate, pan_of_proprietor:pan_of_proprietor, partnership1:partnership1, pvt_ltd1:pvt_ltd1, directors:directors, nature:nature, business_branch:business_branch, bank_name:bank_name, bank_branch:bank_branch, acc_no:acc_no, micr_code:micr_code, partnership_firm:partnership_firm, memorandum:memorandum, profession_tax:profession_tax, prepared_by:prepared_by, work_done_by:work_done_by,approved_by:approved_by,moa_aoa:moa_aoa,cretificate_of_incorporation:cretificate_of_incorporation,list_of_directors:list_of_directors,bank_certificate_private_ltd:bank_certificate_private_ltd,partnership_deed_proff:partnership_deed_proff,list_of_all_partners:list_of_all_partners,address_of_proff:address_of_proff,bank_certificate_partnership:bank_certificate_partnership,bank_certificate:bank_certificate,company_letter_head_dup:company_letter_head_dup,passport_size_photo:passport_size_photo}, function(data){
			$('#error').text(data);
});

}
///////////////////////Validation for Update//////////
function button_enable_update_import_export_code_registration()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_import_export_code_registration');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
//////////////////////////////////////////////////////////Code For Update Import Export Code Registration////////////////
function update_import_export_code_registration(){
       
	    if(validate_generic_remark_compulsory()==false)
       {return false ;}
	   button_enable_update_import_export_code_registration();
       var str_no = $("#txt_str_no").val();
	   var date=$("#txt_date").val();
	   var nwr_no = $("#txt_nwr_no").val();
	   var vn_no = $("#txt_vn_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var firm_name = $("#txt_name_of_firm").val();
	   var penalty = $("#txt_penalty").val();
	   	   
		
	   var address1 = $("#txt_address1").val();
	   var address2 = $("#txt_address2").val();
	   var address3 = $("#txt_address3").val();
	   var address4 = $("#txt_address4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var pin_code = $("#txt_pincode").val();
	   var pan_no = $("#txt_pan_no").val();
	   var finacial_year = $("#txt_finacial_year").val();
	   var cust_code = $("#txt_cust_code").val();
		  
		var contitution = '';
		 for (var i=0; i < document.frm_update_import_export_code_registration.radio_constitution.length; i++)
  		 {
   			if (document.frm_update_import_export_code_registration.radio_constitution[i].checked)
     		 {
       			 contitution = document.frm_update_import_export_code_registration.radio_constitution[i].value;
     		 }
   		}
		
		
		if(contitution =='')
		{
		  alert("Please Select Constitution");
		  return false;
		}
		
		
	   var name_of_signatory = $("#txt_name_of_signatory").val();
	  // var add_of_place = $("#txt_add_of_place").val();
		
		
		if(document.getElementById("electricity_bill_owned").checked==true)
		{
			var electricity_owned = document.frm_update_import_export_code_registration.electricity_bill_owned.value;	
		}
		else
		{
		var electricity_owned ='';	
		}
		
		
		if(document.getElementById("municipal_tax_receipt_owned").checked==true)
		{
			var municipal_tax_receipt_owned = document.frm_update_import_export_code_registration.municipal_tax_receipt_owned.value;	
		}
		else
		{
			var municipal_tax_receipt_owned='';
		}
		
		if(document.getElementById("passport_owned").checked==true)
		{
			var passport_owned = document.frm_update_import_export_code_registration.passport_owned.value;	
		}
		else
		{
			var passport_owned ='';
		}
		if(document.getElementById("drive_license_owned").checked==true)
		{
			var drive_license_owned = document.frm_update_import_export_code_registration.drive_license_owned.value;	
		}
		else
		{
			var drive_license_owned ='';
		}
		
		
		
		if(document.getElementById("electricity_bill_rented").checked==true)
		{
			var electricity_bill_rented = document.frm_update_import_export_code_registration.electricity_bill_rented.value;	
		}
		else
		{
			var electricity_bill_rented='';
		}
		
		if(document.getElementById("municipal_tax_receipt_rented").checked == true)
		{
			var municipal_tax_receipt_rented = document.frm_update_import_export_code_registration.municipal_tax_receipt_rented.value;	
		}
		else
		{
			var municipal_tax_receipt_rented ='';
		}
		
		if(document.getElementById("certificate_rented").checked == true)
		{
			var certificate_rented = document.frm_update_import_export_code_registration.certificate_rented.value;	
		}
		else
		{
			var certificate_rented ='';
		}
		
		
		
		if(document.getElementById("electricity_bill_address_owned").checked==true)
		{
			var electricity_bill_address_owned = document.frm_update_import_export_code_registration.electricity_bill_address_owned.value;	
		}
		else
		{
		var electricity_bill_address_owned ='';	
		}
		
		
		if(document.getElementById("municipal_tax_receipt_address_owned").checked==true)
		{
			var municipal_tax_receipt_address_owned = document.frm_update_import_export_code_registration.municipal_tax_receipt_address_owned.value;	
		}
		else
		{
			var municipal_tax_receipt_address_owned='';
		}
		
		if(document.getElementById("passport_address_owned").checked==true)
		{
			var passport_address_owned = document.frm_update_import_export_code_registration.passport_address_owned.value;	
		}
		else
		{
			var passport_address_owned ='';
		}
		
		
		if(document.getElementById("drive_license_address_owned").checked==true)
		{
			var drive_license_address_owned = document.frm_update_import_export_code_registration.drive_license_address_owned.value;	
		}
		else
		{
			var drive_license_address_owned ='';
		}
		
		if(document.getElementById("election_card_address_owned").checked==true)
		{
			var election_card_address_owned = document.frm_update_import_export_code_registration.election_card_address_owned.value;	
		}
		else
		{
			var election_card_address_owned ='';
		}
		
		
		
		if(document.getElementById("electricity_bill_address_rented").checked==true)
		{
			var electricity_bill_address_rented = document.frm_update_import_export_code_registration.electricity_bill_address_rented.value;	
		}
		else
		{
			var electricity_bill_address_rented='';
		}
		
		if(document.getElementById("municipal_tax_receipt_address_rented").checked == true)
		{
			var municipal_tax_receipt_address_rented = document.frm_update_import_export_code_registration.municipal_tax_receipt_address_rented.value;	
		}
		else
		{
			var municipal_tax_receipt_address_rented ='';
		}
		
		if(document.getElementById("objection_certificate_address_rented").checked == true)
		{
			var objection_certificate_address_rented = document.frm_update_import_export_code_registration.objection_certificate_address_rented.value;	
		}
		else
		{
			var objection_certificate_address_rented ='';
		}
		
		
		
		
		
		
	   var date_of_business = $("#txt_date_of_business").val();
	   var estimated_charges = $("#txt_estimated_charges").val();
	   
	   if(document.getElementById("shop_act_license").checked==true)
		{
			var shop_act_license = document.frm_update_import_export_code_registration.shop_act_license.value;	
		}
		else
		{
			var shop_act_license='';
		}
		
		if(document.getElementById("grampanchayat_objection_certificate").checked == true)
		{
			var grampanchayat_objection_certificate = document.frm_update_import_export_code_registration.grampanchayat_objection_certificate.value;	
		}
		else
		{
			var grampanchayat_objection_certificate ='';
		}
		
		if(document.getElementById("pan_of_proprietor").checked == true)
		{
			var pan_of_proprietor = document.frm_update_import_export_code_registration.pan_of_proprietor.value;	
		}
		else
		{
			var pan_of_proprietor ='';
		}
		
		
		if(document.getElementById("grampanchayat_objection_certificate").checked == true)
		{
			var grampanchayat_objection_certificate = document.frm_update_import_export_code_registration.grampanchayat_objection_certificate.value;	
		}
		else
		{
			var grampanchayat_objection_certificate ='';
		}
		
		if(document.getElementById("pan_of_proprietor").checked == true)
		{
			var pan_of_proprietor = document.frm_update_import_export_code_registration.pan_of_proprietor.value;	
		}
		else
		{
			var pan_of_proprietor ='';
		}
		
		
		if(document.getElementById("chk_partnership").checked == true)
		{
			var partnership1 = document.frm_update_import_export_code_registration.chk_partnership.value;	
		}
		else
		{
			var partnership1 ='';
		}
		
		
		if(document.getElementById("chk_private_limited").checked == true)
		{
			var pvt_ltd1 = document.frm_update_import_export_code_registration.chk_private_limited.value;	
		}
		else
		{
			var pvt_ltd1 ='';
		}
		
		
		if(document.getElementById("chk_directors").checked == true)
		{
			var directors = document.frm_update_import_export_code_registration.chk_directors.value;	
		}
		else
		{
			var directors ='';
		}
		
	   var nature = $("#txt_nature_provided").val();
	   var business_branch = $("#txt_business_branch").val();
	   var bank_name = $("#txt_name_of_bank").val();
	   var bank_branch = $("#txt_branch").val();
	   var acc_no = $("#txt_acc_no").val();
	   
	   var micr_code = $("#txt_micr_code").val();
	   var partnership_firm = $("#txt_partnership_firm").val();
	   var memorandum = $("#txt_private_limited").val();
	   var profession_tax = $("#txt_profession_tax_no").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();		
	   var approved_by = $("#txt_approved_by").val();		
   
       if(document.getElementById("chk_moa_aoa").checked==true)
		{
			var moa_aoa = document.frm_update_import_export_code_registration.chk_moa_aoa.value;	
		}
		else
		{
		var moa_aoa ='';	
		}
		
		if(document.getElementById("chk_cretificate_of_incorporation").checked==true)
		{
			var cretificate_of_incorporation = document.frm_update_import_export_code_registration.chk_cretificate_of_incorporation.value;	
		}
		else
		{
		var cretificate_of_incorporation ='';	
		}
		
		if(document.getElementById("chk_list_of_directors").checked==true)
		{
			var list_of_directors = document.frm_update_import_export_code_registration.chk_list_of_directors.value;	
		}
		else
		{
		var list_of_directors ='';	
		}
		
		if(document.getElementById("chk_bank_certificate_private_ltd").checked==true)
		{
			var bank_certificate_private_ltd = document.frm_update_import_export_code_registration.chk_bank_certificate_private_ltd.value;	
		}
		else
		{
		var bank_certificate_private_ltd ='';	
		}
		
		if(document.getElementById("chk_partnership_deed").checked==true)
		{
			var partnership_deed_proff = document.frm_update_import_export_code_registration.chk_partnership_deed.value;	
		}
		else
		{
		var partnership_deed_proff ='';	
		}
	
		if(document.getElementById("chk_list_of_all_partners").checked==true)
		{
			var list_of_all_partners = document.frm_update_import_export_code_registration.chk_list_of_all_partners.value;	
		}
		else
		{
		var list_of_all_partners ='';	
		}
	
		
		if(document.getElementById("chk_address_of_proff").checked==true)
		{
			var address_of_proff = document.frm_update_import_export_code_registration.chk_address_of_proff.value;	
		}
		else
		{
		var address_of_proff ='';	
		}
		
		if(document.getElementById("chk_bank_certificate_partnership").checked==true)
		{
			var bank_certificate_partnership = document.frm_update_import_export_code_registration.chk_bank_certificate_partnership.value;	
		}
		else
		{
		var bank_certificate_partnership ='';	
		}
		
		var bank_certificate = '';
		 for (var i=0; i < document.frm_update_import_export_code_registration.rdb_bank_certificate.length; i++)
  		 {
   			if (document.frm_update_import_export_code_registration.rdb_bank_certificate[i].checked)
     		 {
       			 bank_certificate = document.frm_update_import_export_code_registration.rdb_bank_certificate[i].value;
     		 }
   		}
		
		
		var company_letter_head_dup = '';
		 for (var i=0; i < document.frm_update_import_export_code_registration.rd_company_letter_head_dup.length; i++)
  		 {
   			if (document.frm_update_import_export_code_registration.rd_company_letter_head_dup[i].checked)
     		 {
       			 company_letter_head_dup = document.frm_update_import_export_code_registration.rd_company_letter_head_dup[i].value;
     		 }
   		}
		
		var passport_size_photo = '';
		 for (var i=0; i < document.frm_update_import_export_code_registration.rd_passport_size_photo.length; i++)
  		 {
   			if (document.frm_update_import_export_code_registration.rd_passport_size_photo[i].checked)
     		 {
       			 passport_size_photo = document.frm_update_import_export_code_registration.rd_passport_size_photo[i].value;
     		 }
   		}


  
$.post('../controller/update_import_export_code_registration.php', {str_no:str_no,date:date, nwr_no:nwr_no, vn_no:vn_no, token_no:token_no, firm_name:firm_name, penalty:penalty,contitution:contitution, name_of_signatory:name_of_signatory, address1:address1,address2:address2,address3:address3,address4:address4,city:city,state:state,pin_code:pin_code,pan_no:pan_no,finacial_year:finacial_year,cust_code:cust_code, electricity_owned:electricity_owned, municipal_tax_receipt_owned:municipal_tax_receipt_owned, passport_owned:passport_owned, drive_license_owned:drive_license_owned, electricity_bill_rented:electricity_bill_rented, municipal_tax_receipt_rented:municipal_tax_receipt_rented, certificate_rented:certificate_rented, electricity_bill_address_owned:electricity_bill_address_owned, municipal_tax_receipt_address_owned:municipal_tax_receipt_address_owned, passport_address_owned:passport_address_owned, drive_license_address_owned:drive_license_address_owned, election_card_address_owned:election_card_address_owned, electricity_bill_address_rented:electricity_bill_address_rented, municipal_tax_receipt_address_rented:municipal_tax_receipt_address_rented, objection_certificate_address_rented:objection_certificate_address_rented, date_of_business:date_of_business, estimated_charges:estimated_charges, shop_act_license:shop_act_license, grampanchayat_objection_certificate:grampanchayat_objection_certificate, pan_of_proprietor:pan_of_proprietor, partnership1:partnership1, pvt_ltd1:pvt_ltd1, directors:directors, nature:nature, business_branch:business_branch, bank_name:bank_name, bank_branch:bank_branch, acc_no:acc_no, micr_code:micr_code, partnership_firm:partnership_firm, memorandum:memorandum, profession_tax:profession_tax, prepared_by:prepared_by, work_done_by:work_done_by,approved_by:approved_by,moa_aoa:moa_aoa,cretificate_of_incorporation:cretificate_of_incorporation,list_of_directors:list_of_directors,bank_certificate_private_ltd:bank_certificate_private_ltd,partnership_deed_proff:partnership_deed_proff,list_of_all_partners:list_of_all_partners,address_of_proff:address_of_proff,bank_certificate_partnership:bank_certificate_partnership,bank_certificate:bank_certificate,company_letter_head_dup:company_letter_head_dup,passport_size_photo:passport_size_photo}, function(data){
				$('#error').text(data);
});
}
///////////////////////////////Validation for add project report/////////////
function validate_project_report()
{
	
	  /*var a = document.getElementById("txt_pa_no").value;
	  var b = document.getElementById("txt_date").value;*/
	  var c = document.getElementById("txt_name_of_authorized_signatory").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	
	  var btn = document.getElementById("btn_add_project_report");
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  if(/*a!='' && b!='' && */ c!='' && d!='')
	  { 
	   btn.disabled = true;
	  // btn_creat_task.style.display ='block' ;//add this
	 //  bt_save.style.display ='none';//two line for enable button 
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}

///////////////////////////Code For Add Form Project Report////////////
function add_project_report()
{    
    if(validate_generic_remark_compulsory()==false)
     {return false ;}
	   
    validate_project_report();
  	var pcr_no = $("#txt_pcr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
		   
	var rd_constitution= '';
        for (var i=0; i < document.frm_add_project_report.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_project_report.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_add_project_report.rd_constitution[i].value;
     		 }
   		}
				
    var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var pin_code = $("#txt_pin_code").val();
	var state = $("#txt_state").val();
	var pan_no=$("#txt_pan_no").val();
	
	var requirement_term_loan = '';
		
   			if (document.frm_add_project_report.requirement_term_loan.checked == true)
     		 {
       			 requirement_term_loan = document.frm_add_project_report.requirement_term_loan.value;
     		 }	
			 
	var name_of_the_bank_term_loan = $("#cmb_name_of_the_bank_term_loan").val();
	var branch_term_loan = $("#cmb_branch_term_loan").val();
	var amount_term_loan = $("#txt_amount_term_loan").val();
			 			 
	var requirement_cash_credit = '';
		
   			if (document.frm_add_project_report.requirement_cash_credit.checked == true)
     		 {
       			 requirement_cash_credit = document.frm_add_project_report.requirement_cash_credit.value;
     		 }
			 
    var name_of_the_bank_cash_credit = $("#cmb_name_of_the_bank_cash_credit").val();
	var branch_cash_credit = $("#cmb_branch_cash_credit").val();
	var amount_cash_credit = $("#txt_amount_cash_credit").val();
			 	
	var requirement_bank_guarantee = '';
		
   			if (document.frm_add_project_report.requirement_bank_guarantee.checked == true)
     		 {
       			 requirement_bank_guarantee = document.frm_add_project_report.requirement_bank_guarantee.value;
     		 }
			 
	var name_of_the_bank_guarantee = $("#cmb_name_of_the_bank_guarantee").val();
	var branch_guarantee = $("#cmb_branch_guarantee").val();
	var amount_guarantee = $("#txt_amount_guarantee").val();
	
	var asset_purchase_quotation= '';
        for (var i=0; i < document.frm_add_project_report.rd_asset_purchase_quotation.length; i++)
  		 {
   			if (document.frm_add_project_report.rd_asset_purchase_quotation[i].checked)
     		 {
       			 asset_purchase_quotation = document.frm_add_project_report.rd_asset_purchase_quotation[i].value;
     		 }
   		}
		
	
	var margin = $("#txt_margin").val();
	var rate_of_interest = $("#txt_rate_of_interest").val();
	var moratorium_period = $("#txt_moratorium_period").val();
	var number_employee = $("#txt_number_employee").val();
	
	var rd_registered_under_ssi= '';
        for (var i=0; i < document.frm_add_project_report.rd_registered_under_ssi.length; i++)
  		 {
   			if (document.frm_add_project_report.rd_registered_under_ssi[i].checked)
     		 {
       			 rd_registered_under_ssi = document.frm_add_project_report.rd_registered_under_ssi[i].value;
     		 }
   		}

	var estimated_charges = $("#txt_estimated_charges").val();
	
	var rd_pan_proprietor = $("#txt_pan_proprietor").val();
       		
	var rd_biodata_proprietor= '';
        for (var i=0; i < document.frm_add_project_report.rd_biodata_proprietor.length; i++)
  		 {
   			if (document.frm_add_project_report.rd_biodata_proprietor[i].checked)
     		 {
       			 rd_biodata_proprietor = document.frm_add_project_report.rd_biodata_proprietor[i].value;
     		 }
   		}
		
	var rd_if_partnership_firm_deed= '';
        for (var i=0; i < document.frm_add_project_report.rd_if_partnership_firm_deed.length; i++)
  		 {
   			if (document.frm_add_project_report.rd_if_partnership_firm_deed[i].checked)
     		 {
       			 rd_if_partnership_firm_deed = document.frm_add_project_report.rd_if_partnership_firm_deed[i].value;
     		 }
   		}
	var rd_if_private_lmt_comp_memo_artical= '';
        for (var i=0; i < document.frm_add_project_report.rd_if_private_lmt_comp_memo_artical.length; i++)
  		 {
   			if (document.frm_add_project_report.rd_if_private_lmt_comp_memo_artical[i].checked)
     		 {
       			 rd_if_private_lmt_comp_memo_artical = document.frm_add_project_report.rd_if_private_lmt_comp_memo_artical[i].value;
     		 }
   		}
	
	
	var profession_tax_number = $("#txt_profession_tax_number").val();
	var installed_capacity = $("#txt_installed_capacity").val();
	var proposed_capacity = $("#txt_proposed_capacity").val();
	var electricity_load = $("#txt_electricity_load").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	var year=$("#txt_finacial_year").val();
    var cust_code=$("#txt_client_code").val();
   
		
$.post('../controller/add_project_report.php', {pcr_no:pcr_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,pin_code:pin_code,state:state,pan_no:pan_no,requirement_term_loan:requirement_term_loan,name_of_the_bank_term_loan:name_of_the_bank_term_loan,branch_term_loan:branch_term_loan,amount_term_loan:amount_term_loan,requirement_cash_credit:requirement_cash_credit,name_of_the_bank_cash_credit:name_of_the_bank_cash_credit,branch_cash_credit:branch_cash_credit,amount_cash_credit:amount_cash_credit,requirement_bank_guarantee:requirement_bank_guarantee,name_of_the_bank_guarantee:name_of_the_bank_guarantee,branch_guarantee:branch_guarantee,amount_guarantee:amount_guarantee,asset_purchase_quotation:asset_purchase_quotation,margin:margin,rate_of_interest:rate_of_interest,moratorium_period:moratorium_period,number_employee:number_employee,rd_registered_under_ssi:rd_registered_under_ssi,estimated_charges:estimated_charges,rd_pan_proprietor:rd_pan_proprietor,rd_biodata_proprietor:rd_biodata_proprietor,rd_if_partnership_firm_deed:rd_if_partnership_firm_deed,rd_if_private_lmt_comp_memo_artical:rd_if_private_lmt_comp_memo_artical,profession_tax_number:profession_tax_number,installed_capacity:installed_capacity,proposed_capacity:proposed_capacity,electricity_load:electricity_load,prepared_by:prepared_by,work_done_by:work_done_by,year:year,cust_code:cust_code}, 
function(data){
$('#error').text(data);
});
}

//////////////////////////////Code for validation  Update project Report///////////////
function button_enable_update_project_report()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_project_report');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}

///////////////////////Code For Update form project Report///////////////////
function update_project_report()
{    
    if(validate_generic_remark_compulsory()==false)
     {return false ;}
	button_enable_update_project_report(); 
  	var pcr_no = $("#txt_pcr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
		   
	var rd_constitution= '';
        for (var i=0; i < document.frm_update_project_report.rd_constitution.length; i++)
  		 {
   			if (document.frm_update_project_report.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_update_project_report.rd_constitution[i].value;
     		 }
   		}
		
    var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var pin_code = $("#txt_pin_code").val();
	var state = $("#txt_state").val();
	var pan_no=$("#txt_pan_number").val();

	
	var requirement_term_loan = '';
		
   			if (document.frm_update_project_report.requirement_term_loan.checked == true)
     		 {
       			 requirement_term_loan = document.frm_update_project_report.requirement_term_loan.value;
     		 }	
			 
	var name_of_the_bank_term_loan = $("#cmb_name_of_the_bank_term_loan").val();
	var branch_term_loan = $("#cmb_branch_term_loan").val();
	var amount_term_loan = $("#txt_amount_term_loan").val();
			  
	var requirement_cash_credit = '';
   			if (document.frm_update_project_report.requirement_cash_credit.checked == true)
     		 {
       			 requirement_cash_credit = document.frm_update_project_report.requirement_cash_credit.value;
     		 }	
	

    var name_of_the_bank_cash_credit = $("#cmb_name_of_the_bank_cash_credit").val();
	var branch_cash_credit = $("#cmb_branch_cash_credit").val();
	var amount_cash_credit = $("#txt_amount_cash_credit").val();
					
	var requirement_bank_guarantee = '';
			if (document.frm_update_project_report.requirement_bank_guarantee.checked == true)
     		 {
       			 requirement_bank_guarantee = document.frm_update_project_report.requirement_bank_guarantee.value;
     		 }	 
	 
	var name_of_the_bank_guarantee = $("#cmb_name_of_the_bank_guarantee").val();
	var branch_guarantee = $("#cmb_branch_guarantee").val();
	var amount_guarantee = $("#txt_amount_guarantee").val();
			 
	var asset_purchase_quotation= '';
        for (var i=0; i < document.frm_update_project_report.rd_asset_purchase_quotation.length; i++)
  		 {
   			if (document.frm_update_project_report.rd_asset_purchase_quotation[i].checked)
     		 {
       			 asset_purchase_quotation = document.frm_update_project_report.rd_asset_purchase_quotation[i].value;
     		 }
   		}
	
	var margin = $("#txt_margin").val();
	var rate_of_interest = $("#txt_rate_of_interest").val();
    var moratorium_period = $("#txt_moratorium_period").val();
	var number_employee = $("#txt_number_employee").val();
	
	var rd_registered_under_ssi= '';
        for (var i=0; i < document.frm_update_project_report.rd_registered_under_ssi.length; i++)
  		 {
   			if (document.frm_update_project_report.rd_registered_under_ssi[i].checked)
     		 {
       			 rd_registered_under_ssi = document.frm_update_project_report.rd_registered_under_ssi[i].value;
     		 }
   		}
		
	var estimated_charges = $("#txt_estimated_charges").val();
	
	
    var rd_pan_proprietor = $("#txt_pan_proprietor").val();
		
	var rd_biodata_proprietor= '';
        for (var i=0; i < document.frm_update_project_report.rd_biodata_proprietor.length; i++)
  		 {
   			if (document.frm_update_project_report.rd_biodata_proprietor[i].checked)
     		 {
       			 rd_biodata_proprietor = document.frm_update_project_report.rd_biodata_proprietor[i].value;
     		 }
   		}
		
	var rd_if_partnership_firm_deed= '';
        for (var i=0; i < document.frm_update_project_report.rd_if_partnership_firm_deed.length; i++)
  		 {
   			if (document.frm_update_project_report.rd_if_partnership_firm_deed[i].checked)
     		 {
       			 rd_if_partnership_firm_deed = document.frm_update_project_report.rd_if_partnership_firm_deed[i].value;
     		 }
   		}
	var rd_if_private_lmt_comp_memo_artical= '';
        for (var i=0; i < document.frm_update_project_report.rd_if_private_lmt_comp_memo_artical.length; i++)
  		 {
   			if (document.frm_update_project_report.rd_if_private_lmt_comp_memo_artical[i].checked)
     		 {
       			 rd_if_private_lmt_comp_memo_artical = document.frm_update_project_report.rd_if_private_lmt_comp_memo_artical[i].value;
     		 }
   		}
	
	
	var profession_tax_number = $("#txt_profession_tax_number").val();
	var installed_capacity = $("#txt_installed_capacity").val();
	var proposed_capacity = $("#txt_proposed_capacity").val();
	var electricity_load = $("#txt_electricity_load").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var year=$("#txt_finacial_year").val();
  

	
$.post('../controller/update_project_report.php', {pcr_no:pcr_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,pin_code:pin_code,state:state,pan_no:pan_no,requirement_term_loan:requirement_term_loan,name_of_the_bank_term_loan:name_of_the_bank_term_loan,branch_term_loan:branch_term_loan,amount_term_loan:amount_term_loan,requirement_cash_credit:requirement_cash_credit,name_of_the_bank_cash_credit:name_of_the_bank_cash_credit,branch_cash_credit:branch_cash_credit,amount_cash_credit:amount_cash_credit,requirement_bank_guarantee:requirement_bank_guarantee,name_of_the_bank_guarantee:name_of_the_bank_guarantee,branch_guarantee:branch_guarantee,amount_guarantee:amount_guarantee,asset_purchase_quotation:asset_purchase_quotation,margin:margin,rate_of_interest:rate_of_interest,moratorium_period:moratorium_period,number_employee:number_employee,rd_registered_under_ssi:rd_registered_under_ssi,estimated_charges:estimated_charges,rd_pan_proprietor:rd_pan_proprietor,rd_biodata_proprietor:rd_biodata_proprietor,rd_if_partnership_firm_deed:rd_if_partnership_firm_deed,rd_if_private_lmt_comp_memo_artical:rd_if_private_lmt_comp_memo_artical,profession_tax_number:profession_tax_number,installed_capacity:installed_capacity,proposed_capacity:proposed_capacity,electricity_load:electricity_load,prepared_by:prepared_by,work_done_by:work_done_by,year:year}, 
function(data){
$('#error').text(data);
});
	
}
///////////////////////////////////////////////////////////////Exicse Department Form////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////Code For Validation srvice tax registration/////////////
function validate_service_tax_reg()
{
	var a = document.getElementById('txt_str_no').value;
    var b = document.getElementById('cmb_token_no').value;
    var c = document.getElementById('txt_name_of_firm').value;
    var d = document.getElementById('txt_name_of_signatory').value;
    var e = document.getElementById('txt_add_of_place').value;
    var f=document.getElementById('txt_date').value;
    if(a!='' && b!='select' && c!='' && d!='' && e!='' && f!='')
   { 
     //bt_create_task.style.display ='block' ;
     //bt_save.style.display ='none';
   }
}

////////////////////////////////////Code For ad service tax registration/////////////////////////////////
function servicetaxregister(){
	
if(validate_generic_remark_compulsory()==false)
   {return false ;}

        validate_service_tax_reg();
		var str_no = $("#txt_str_no").val();
		var date= $("#txt_date").val();
	   var nwr_no = $("#txt_nwr_no").val();
	   var vn_no = $("#txt_vn_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var firm_name = $("#txt_name_of_firm").val();
	   var penalty = $("#txt_penalty").val();
		  
		var constitution = '';
		 for (var i=0; i < document.service_tax_reg.rdb_constitution.length; i++)
  		 {
   			if (document.service_tax_reg.rdb_constitution[i].checked)
     		 {
       			 constitution = document.service_tax_reg.rdb_constitution[i].value;
     		 }
   		}
		
   var name_of_signatory = $("#txt_name_of_signatory").val();
	   var add_of_place = $("#txt_add_of_place").val();
		
		

		if(document.getElementById("electricity_bill_owned").checked==true)
		{
			var electricity_owned = document.service_tax_reg.electricity_bill_owned.value;	
		}
		else
		{
		var electricity_owned ='';	
		}
		
		
		if(document.getElementById("municipal_tax_receipt_owned").checked==true)
		{
			var municipal_tax_receipt_owned = document.service_tax_reg.municipal_tax_receipt_owned.value;	
		}
		else
		{
			var municipal_tax_receipt_owned='';
		}
		
		if(document.getElementById("passport_owned").checked==true)
		{
			var passport_owned = document.service_tax_reg.passport_owned.value;	
		}
		else
		{
			var passport_owned ='';
		}
		if(document.getElementById("drive_license_owned").checked==true)
		{
			var drive_license_owned = document.service_tax_reg.drive_license_owned.value;	
		}
		else
		{
			var drive_license_owned ='';
		}
		
		

		if(document.getElementById("electricity_bill_rented").checked==true)
		{
			var electricity_bill_rented = document.service_tax_reg.electricity_bill_rented.value;	
		}
		else
		{
			var electricity_bill_rented='';
		}
		
		if(document.getElementById("municipal_tax_receipt_rented").checked == true)
		{
			var municipal_tax_receipt_rented = document.service_tax_reg.municipal_tax_receipt_rented.value;	
		}
		else
		{
			var municipal_tax_receipt_rented = '';
		}
		
		
		if(document.getElementById("chk_rent_agreement").checked == true)
		{
			var rent_agreement = document.service_tax_reg.chk_rent_agreement.value;	
		}
		else
		{
			var rent_agreement ='';
		}
		
		
		if(document.getElementById("certificate_rented").checked == true)
		{
			var certificate_rented = document.service_tax_reg.certificate_rented.value;	
		}
		else
		{
			var certificate_rented ='';
		}
		
		
		if(document.getElementById("chk_other").checked == true)
		{
			var other1 = document.service_tax_reg.chk_other.value;	
		}
		else
		{
			var other1 = '';
		}
		
		var other1_desc = $("#txt_other").val();
		
		
		if(document.getElementById("electricity_bill_address_owned").checked==true)
		{
			var electricity_bill_address_owned = document.service_tax_reg.electricity_bill_address_owned.value;	
		}
		else
		{
		var electricity_bill_address_owned ='';	
		}
		
		
		if(document.getElementById("municipal_tax_receipt_address_owned").checked==true)
		{
			var municipal_tax_receipt_address_owned = document.service_tax_reg.municipal_tax_receipt_address_owned.value;	
		}
		else
		{
			var municipal_tax_receipt_address_owned='';
		}
		
		if(document.getElementById("passport_address_owned").checked==true)
		{
			var passport_address_owned = document.service_tax_reg.passport_address_owned.value;	
		}
		else
		{
			var passport_address_owned ='';
		}
		
		
		if(document.getElementById("drive_license_address_owned").checked==true)
		{
			var drive_license_address_owned = document.service_tax_reg.drive_license_address_owned.value;	
		}
		else
		{
			var drive_license_address_owned ='';
		}
		
		if(document.getElementById("election_card_address_owned").checked==true)
		{
			var election_card_address_owned = document.service_tax_reg.election_card_address_owned.value;	
		}
		else
		{
			var election_card_address_owned ='';
		}
		
		
		
		if(document.getElementById("electricity_bill_address_rented").checked==true)
		{
			var electricity_bill_address_rented = document.service_tax_reg.electricity_bill_address_rented.value;	
		}
		else
		{
			var electricity_bill_address_rented='';
		}
		
		if(document.getElementById("municipal_tax_receipt_address_rented").checked == true)
		{
			var municipal_tax_receipt_address_rented = document.service_tax_reg.municipal_tax_receipt_address_rented.value;	
		}
		else
		{
			var municipal_tax_receipt_address_rented ='';
		}
		
		
		if(document.getElementById("chk_rent_agreement1").checked == true)
		{
			var rent_agreement1 = document.service_tax_reg.chk_rent_agreement1.value;	
		}
		else
		{
			var rent_agreement1 ='';
		}
		
		if(document.getElementById("objection_certificate_address_rented").checked == true)
		{
			var objection_certificate_address_rented = document.service_tax_reg.objection_certificate_address_rented.value;	
		}
		else
		{
			var objection_certificate_address_rented ='';
		}
		
		
		if(document.getElementById("chk_other_or_not").checked == true)
		{
			var other2 = document.service_tax_reg.chk_other_or_not.value;	
		}
		else
		{
			var other2 = '';
		}
		
		var other2_desc = $("#txt_other1").val();
		
		
	   var date_of_business = $("#txt_date_of_business").val();
	   var estimated_charges = $("#txt_estimated_charges").val();
	   
	   if(document.getElementById("shop_act_license").checked==true)
		{
			var shop_act_license = document.service_tax_reg.shop_act_license.value;	
		}
		else
		{
			var shop_act_license='';
		}
		
		if(document.getElementById("grampanchayat_objection_certificate").checked == true)
		{
			var grampanchayat_objection_certificate = document.service_tax_reg.grampanchayat_objection_certificate.value;	
		}
		else
		{
			var grampanchayat_objection_certificate ='';
		}
		
		if(document.getElementById("pan_of_proprietor").checked == true)
		{
			var pan_of_proprietor = document.service_tax_reg.pan_of_proprietor.value;	
		}
		else
		{
			var pan_of_proprietor ='';
		}
		
		
		if(document.getElementById("grampanchayat_objection_certificate").checked == true)
		{
			var grampanchayat_objection_certificate = document.service_tax_reg.grampanchayat_objection_certificate.value;	
		}
		else
		{
			var grampanchayat_objection_certificate ='';
		}
		
		if(document.getElementById("pan_of_proprietor").checked == true)
		{
			var pan_of_proprietor = document.service_tax_reg.pan_of_proprietor.value;	
		}
		else
		{
			var pan_of_proprietor ='';
		}
		
		
		if(document.getElementById("chk_partnership").checked == true)
		{
			var partnership1 = document.service_tax_reg.chk_partnership.value;	
		}
		else
		{
			var partnership1 ='';
		}
		
		
		if(document.getElementById("chk_private_limited").checked == true)
		{
			var pvt_ltd1 = document.service_tax_reg.chk_private_limited.value;	
		}
		else
		{
			var pvt_ltd1 ='';
		}
		
		
		if(document.getElementById("chk_directors").checked == true)
		{
			var directors = document.service_tax_reg.chk_directors.value;	
		}
		else
		{
			var directors ='';
		}
		
		
		var amt_received = '';
		for (var i=0; i < document.service_tax_reg.rdb_amount_received.length; i++)
  		 {
   			if (document.service_tax_reg.rdb_amount_received[i].checked)
     		 {
       			 amt_received = document.service_tax_reg.rdb_amount_received[i].value;
     		 }
   		}
		
			var amount = $("#txt_amount").val();

		var amt_by = '';
		for (var i=0; i < document.service_tax_reg.rdb_estimated_charges_by.length; i++)
  		 {
   			if (document.service_tax_reg.rdb_estimated_charges_by[i].checked)
     		 {
       			 amt_by = document.service_tax_reg.rdb_estimated_charges_by[i].value;
     		 }
   		}
		
		 var cheque_bank = $("#txt_bank_name").val();
		 var cheque_bank_branch = $("#txt_bank_branch").val();
		 var cheque_no = $("#txt_cheque_no").val();
		 var cheque_date = $("#txt_cheque_date").val();
		
	   var nature = $("#txt_nature_provided").val();
	   var business_branch = $("#txt_business_branch").val();
	   var bank_name = $("#txt_name_of_bank").val();
	   var bank_branch = $("#txt_branch").val();
	   var acc_no = $("#txt_acc_no").val();
	   
	   var micr_code = $("#txt_micr_code").val();
	   var partnership_firm = $("#txt_partnership_firm").val();
	   var memorandum = $("#txt_private_limited").val();
	   var profession_tax = $("#txt_profession_tax_no").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();		
		
		if(document.getElementById("chk_approved_by_client").checked==true)
		{
			var approved_by_client = document.service_tax_reg.chk_approved_by_client.value;	
		}
		else
		{
			var approved_by_client='';
		}
		
		var sanctioned_by = $("#cmb_sanctioned_by").val();
	var pan_no = $("#txt_pan_no").val();
	var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();

$.post('../controller/service_tax_reg.php', {str_no:str_no,date:date, nwr_no:nwr_no, vn_no:vn_no, token_no:token_no, firm_name:firm_name, penalty:penalty, constitution:constitution, name_of_signatory:name_of_signatory, add_of_place:add_of_place, electricity_owned:electricity_owned, municipal_tax_receipt_owned:municipal_tax_receipt_owned, passport_owned:passport_owned, drive_license_owned:drive_license_owned, electricity_bill_rented:electricity_bill_rented, municipal_tax_receipt_rented:municipal_tax_receipt_rented, certificate_rented:certificate_rented, electricity_bill_address_owned:electricity_bill_address_owned, municipal_tax_receipt_address_owned:municipal_tax_receipt_address_owned, passport_address_owned:passport_address_owned, drive_license_address_owned:drive_license_address_owned, election_card_address_owned:election_card_address_owned, electricity_bill_address_rented:electricity_bill_address_rented, municipal_tax_receipt_address_rented:municipal_tax_receipt_address_rented, objection_certificate_address_rented:objection_certificate_address_rented, date_of_business:date_of_business, estimated_charges:estimated_charges, shop_act_license:shop_act_license, grampanchayat_objection_certificate:grampanchayat_objection_certificate, pan_of_proprietor:pan_of_proprietor, partnership1:partnership1, pvt_ltd1:pvt_ltd1, directors:directors, nature:nature, business_branch:business_branch, bank_name:bank_name, bank_branch:bank_branch, acc_no:acc_no, micr_code:micr_code, partnership_firm:partnership_firm, memorandum:memorandum, profession_tax:profession_tax, prepared_by:prepared_by, work_done_by:work_done_by, rent_agreement:rent_agreement, rent_agreement1:rent_agreement1, other1:other1, other1_desc:other1_desc, other2:other2, other2_desc:other2_desc, amt_received:amt_received,amount:amount, amt_by:amt_by, cheque_bank:cheque_bank, cheque_bank_branch:cheque_bank_branch, cheque_no:cheque_no, cheque_date:cheque_date, approved_by_client:approved_by_client, sanctioned_by:sanctioned_by,pan_no:pan_no,cust_code:cust_code,year:year}, function(data){
				$('#error').text(data);
});
}
///////////////////////////////////////Code For validation///////////////////////////////
function button_enable_updateservicetaxregister()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_service_tax_reg');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');

   
		
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
////////////////////////////////Code For Update_service_tax_registration//////////////////////////////////////



function updateservicetaxregister(){
	if(validate_generic_remark_compulsory()==false)
      {return false ;}
	  var constitution = '';
		 for (var i=0; i < document.update_service_tax_reg.rdb_constitution.length; i++)
  		 {
   			if (document.update_service_tax_reg.rdb_constitution[i].checked)
     		 {
       			 constitution = document.update_service_tax_reg.rdb_constitution[i].value;
     		 }
   		}
		
		if(constitution == '')
		{
		  	alert("Please Select Constitution");
		  	return false;
		}
		
	  button_enable_updateservicetaxregister();

       var str_no = $("#txt_str_no").val();
	   var date= $("#txt_date").val();
	   var nwr_no = $("#txt_nwr_no").val();
	   var vn_no = $("#txt_vn_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var firm_name = $("#txt_name_of_firm").val();
	   var penalty = $("#txt_penalty").val();
	   	   
		
		
	   var name_of_signatory = $("#txt_name_of_signatory").val();
	   var add_of_place = $("#txt_add_of_place").val();
		
		
		if(document.getElementById("electricity_bill_owned").checked==true)
		{
			var electricity_owned = document.update_service_tax_reg.electricity_bill_owned.value;	
		}
		else
		{
		var electricity_owned ='';	
		}
		
		
		if(document.getElementById("municipal_tax_receipt_owned").checked==true)
		{
			var municipal_tax_receipt_owned = document.update_service_tax_reg.municipal_tax_receipt_owned.value;	
		}
		else
		{
			var municipal_tax_receipt_owned='';
		}
		
		if(document.getElementById("passport_owned").checked==true)
		{
			var passport_owned = document.update_service_tax_reg.passport_owned.value;	
		}
		else
		{
			var passport_owned ='';
		}
		if(document.getElementById("drive_license_owned").checked==true)
		{
			var drive_license_owned = document.update_service_tax_reg.drive_license_owned.value;	
		}
		else
		{
			var drive_license_owned ='';
		}
		
		
		
		if(document.getElementById("electricity_bill_rented").checked==true)
		{
			var electricity_bill_rented = document.update_service_tax_reg.electricity_bill_rented.value;	
		}
		else
		{
			var electricity_bill_rented='';
		}
		
		if(document.getElementById("municipal_tax_receipt_rented").checked == true)
		{
			var municipal_tax_receipt_rented = document.update_service_tax_reg.municipal_tax_receipt_rented.value;	
		}
		else
		{
			var municipal_tax_receipt_rented ='';
		}
		
		if(document.getElementById("chk_rent_agreement").checked == true)
		{
			var rent_agreement = document.update_service_tax_reg.chk_rent_agreement.value;	
		}
		else
		{
			var rent_agreement ='';
		}
		
		
		if(document.getElementById("certificate_rented").checked == true)
		{
			var certificate_rented = document.update_service_tax_reg.certificate_rented.value;	
		}
		else
		{
			var certificate_rented ='';
		}
		
		
		if(document.getElementById("chk_other").checked == true)
		{
			var other1 = document.update_service_tax_reg.chk_other.value;	
		}
		else
		{
			var other1 = '';
		}
		
		var other1_desc = $("#txt_other").val();
		
		
		
		if(document.getElementById("electricity_bill_address_owned").checked==true)
		{
			var electricity_bill_address_owned = document.update_service_tax_reg.electricity_bill_address_owned.value;	
		}
		else
		{
		var electricity_bill_address_owned ='';	
		}
		
		
		if(document.getElementById("municipal_tax_receipt_address_owned").checked==true)
		{
			var municipal_tax_receipt_address_owned = document.update_service_tax_reg.municipal_tax_receipt_address_owned.value;	
		}
		else
		{
			var municipal_tax_receipt_address_owned='';
		}
		
		if(document.getElementById("passport_address_owned").checked==true)
		{
			var passport_address_owned = document.update_service_tax_reg.passport_address_owned.value;	
		}
		else
		{
			var passport_address_owned ='';
		}
		
		
		if(document.getElementById("drive_license_address_owned").checked==true)
		{
			var drive_license_address_owned = document.update_service_tax_reg.drive_license_address_owned.value;	
		}
		else
		{
			var drive_license_address_owned ='';
		}
		
		if(document.getElementById("election_card_address_owned").checked==true)
		{
			var election_card_address_owned = document.update_service_tax_reg.election_card_address_owned.value;	
		}
		else
		{
			var election_card_address_owned ='';
		}
		
		
		
		if(document.getElementById("electricity_bill_address_rented").checked==true)
		{
			var electricity_bill_address_rented = document.update_service_tax_reg.electricity_bill_address_rented.value;	
		}
		else
		{
			var electricity_bill_address_rented='';
		}
		
		if(document.getElementById("municipal_tax_receipt_address_rented").checked == true)
		{
			var municipal_tax_receipt_address_rented = document.update_service_tax_reg.municipal_tax_receipt_address_rented.value;	
		}
		else
		{
			var municipal_tax_receipt_address_rented ='';
		}
		
		
		if(document.getElementById("chk_rent_agreement1").checked == true)
		{
			var rent_agreement1 = document.update_service_tax_reg.chk_rent_agreement1.value;	
		}
		else
		{
			var rent_agreement1 ='';
		}
		
		
		if(document.getElementById("objection_certificate_address_rented").checked == true)
		{
			var objection_certificate_address_rented = document.update_service_tax_reg.objection_certificate_address_rented.value;	
		}
		else
		{
			var objection_certificate_address_rented ='';
		}
		
		if(document.getElementById("chk_other_or_not").checked == true)
		{
			var other2 = document.update_service_tax_reg.chk_other_or_not.value;	
		}
		else
		{
			var other2 = '';
		}
		
		var other2_desc = $("#txt_other1").val();
		
		
	   var date_of_business = $("#txt_date_of_business").val();
	   var estimated_charges = $("#txt_estimated_charges").val();
	   
	   if(document.getElementById("shop_act_license").checked==true)
		{
			var shop_act_license = document.update_service_tax_reg.shop_act_license.value;	
		}
		else
		{
			var shop_act_license='';
		}
		
		if(document.getElementById("grampanchayat_objection_certificate").checked == true)
		{
			var grampanchayat_objection_certificate = document.update_service_tax_reg.grampanchayat_objection_certificate.value;	
		}
		else
		{
			var grampanchayat_objection_certificate ='';
		}
		
		if(document.getElementById("pan_of_proprietor").checked == true)
		{
			var pan_of_proprietor = document.update_service_tax_reg.pan_of_proprietor.value;	
		}
		else
		{
			var pan_of_proprietor ='';
		}
		
		
		if(document.getElementById("grampanchayat_objection_certificate").checked == true)
		{
			var grampanchayat_objection_certificate = document.update_service_tax_reg.grampanchayat_objection_certificate.value;	
		}
		else
		{
			var grampanchayat_objection_certificate ='';
		}
		
		if(document.getElementById("pan_of_proprietor").checked == true)
		{
			var pan_of_proprietor = document.update_service_tax_reg.pan_of_proprietor.value;	
		}
		else
		{
			var pan_of_proprietor ='';
		}
		
		
		if(document.getElementById("chk_partnership").checked == true)
		{
			var partnership1 = document.update_service_tax_reg.chk_partnership.value;	
		}
		else
		{
			var partnership1 ='';
		}
		
		
		if(document.getElementById("chk_private_limited").checked == true)
		{
			var pvt_ltd1 = document.update_service_tax_reg.chk_private_limited.value;	
		}
		else
		{
			var pvt_ltd1 ='';
		}
		
		
		if(document.getElementById("chk_directors").checked == true)
		{
			var directors = document.update_service_tax_reg.chk_directors.value;	
		}
		else
		{
			var directors ='';
		}
		
		var amt_received = '';
		for (var i=0; i < document.update_service_tax_reg.rdb_amount_received.length; i++)
  		 {
   			if (document.update_service_tax_reg.rdb_amount_received[i].checked)
     		 {
       			 amt_received = document.update_service_tax_reg.rdb_amount_received[i].value;
     		 }
   		}
		
		var amount=$("#txt_amount").val();
		var amt_by = '';
		for (var i=0; i < document.update_service_tax_reg.rdb_estimated_charges_by.length; i++)
  		 {
   			if (document.update_service_tax_reg.rdb_estimated_charges_by[i].checked)
     		 {
       			 amt_by = document.update_service_tax_reg.rdb_estimated_charges_by[i].value;
     		 }
   		}
		
		 var cheque_bank = $("#txt_bank_name").val();
		 var cheque_bank_branch = $("#txt_bank_branch").val();
		 var cheque_no = $("#txt_cheque_no").val();
		 var cheque_date = $("#txt_cheque_date").val();
		
	   var nature = $("#txt_nature_provided").val();
	   var business_branch = $("#txt_business_branch").val();
	   var bank_name = $("#txt_name_of_bank").val();
	   var bank_branch = $("#txt_branch").val();
	   var acc_no = $("#txt_acc_no").val();
	   
	   var micr_code = $("#txt_micr_code").val();
	   var partnership_firm = $("#txt_partnership_firm").val();
	   var memorandum = $("#txt_private_limited").val();
	   var profession_tax = $("#txt_profession_tax_no").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();		
	   
	   if(document.getElementById("chk_approved_by_client").checked==true)
		{
			var approved_by_client = document.update_service_tax_reg.chk_approved_by_client.value;	
		}
		else
		{
			var approved_by_client='';
		}
		
		var sanctioned_by = $("#cmb_sanctioned_by").val();
		
   
$.post('../controller/update_service_tax_reg.php', {str_no:str_no,date:date, nwr_no:nwr_no, vn_no:vn_no, token_no:token_no, firm_name:firm_name, penalty:penalty, constitution:constitution, name_of_signatory:name_of_signatory, add_of_place:add_of_place, electricity_owned:electricity_owned, municipal_tax_receipt_owned:municipal_tax_receipt_owned, passport_owned:passport_owned, drive_license_owned:drive_license_owned, electricity_bill_rented:electricity_bill_rented, municipal_tax_receipt_rented:municipal_tax_receipt_rented, certificate_rented:certificate_rented, electricity_bill_address_owned:electricity_bill_address_owned, municipal_tax_receipt_address_owned:municipal_tax_receipt_address_owned, passport_address_owned:passport_address_owned, drive_license_address_owned:drive_license_address_owned, election_card_address_owned:election_card_address_owned, electricity_bill_address_rented:electricity_bill_address_rented, municipal_tax_receipt_address_rented:municipal_tax_receipt_address_rented, objection_certificate_address_rented:objection_certificate_address_rented, date_of_business:date_of_business, estimated_charges:estimated_charges, shop_act_license:shop_act_license, grampanchayat_objection_certificate:grampanchayat_objection_certificate, pan_of_proprietor:pan_of_proprietor, partnership1:partnership1, pvt_ltd1:pvt_ltd1, directors:directors, nature:nature, business_branch:business_branch, bank_name:bank_name, bank_branch:bank_branch, acc_no:acc_no, micr_code:micr_code, partnership_firm:partnership_firm, memorandum:memorandum, profession_tax:profession_tax, prepared_by:prepared_by, work_done_by:work_done_by, rent_agreement:rent_agreement, rent_agreement1:rent_agreement1, other1:other1, other1_desc:other1_desc, other2:other2, other2_desc:other2_desc, amt_received:amt_received,amount:amount, amt_by:amt_by, cheque_bank:cheque_bank, cheque_bank_branch:cheque_bank_branch, cheque_no:cheque_no, cheque_date:cheque_date, approved_by_client:approved_by_client, sanctioned_by:sanctioned_by}, function(data){
				$('#error').text(data);
});
}
////////////////////////////////////////Code For Validation Service tax cancellation//////////////
function validate_service_tax_cancellation()
{
var a = document.getElementById('txt_stc_no').value;
var b = document.getElementById('cmb_token_no').value;
var c = document.getElementById('txt_name_of_the_firm').value;

var origanal_certificate_of_registration = '';
for (var i=0; i < document.frm_service_tax_cancellation.rdb_origanal_certificate_of_registration.length; i++)
 {
  if (document.frm_service_tax_cancellation.rdb_origanal_certificate_of_registration[i].checked)
     {
        origanal_certificate_of_registration = document.frm_service_tax_cancellation.rdb_origanal_certificate_of_registration[i].value;
     }
 }

var constitution = '';
 for (var i=0; i < document.frm_service_tax_cancellation.rdb_constitution.length; i++)
 {
   	if (document.frm_service_tax_cancellation.rdb_constitution[i].checked)
     {
        constitution = document.frm_service_tax_cancellation.rdb_constitution[i].value;
     }
  }
 if(a!='' && b!='select' && c!='' && origanal_certificate_of_registration!='' && constitution!='' )
{
  //bt_create_task.style.display ='block' ;
  //bt_save.style.display ='none';
}
}
//////////////////////////////////////////////////////////Code for Add service tax cancellation///////////////////////////
function add_service_tax_cancellation(){
	
	   if(validate_generic_remark_compulsory()==false)
        {return false ;}    
		
	   validate_service_tax_cancellation();
       var stc_no = $("#txt_stc_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var date = $("#txt_date").val();
	   var name_of_frim = $("#txt_name_of_the_firm").val();
	   var penalty_of_rs = $("#txt_penalty_of_rs").val();

		  
		var constitution = '';
		 for (var i=0; i < document.frm_service_tax_cancellation.rdb_constitution.length; i++)
  		 {
   			if (document.frm_service_tax_cancellation.rdb_constitution[i].checked)
     		 {
       			 constitution = document.frm_service_tax_cancellation.rdb_constitution[i].value;
     		 }
   		}
		
		if(constitution == '')
		{
		  	 alert("Please Select Constitution");
		  	 return false;
		}
		
		
	   var name_of_authorised_signatory = $("#txt_name_of_authorised_signatory").val();
	   //var address_of_business_place = $("#txt_address_of_business_place").val();
	   
	   var address_of_business_place = $("#txt_address_of_business_place").val();
	   var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	   var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	   var address_of_business_place4 = $("#txt_address_of_business_place4").val();
		
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var pin_code = $("#txt_pincode").val();
	   
	    var reason_for_cancellation = '';
		 for (var i=0; i < document.frm_service_tax_cancellation.rdb_reason_for_cancellation.length; i++)
  		 {
   			if (document.frm_service_tax_cancellation.rdb_reason_for_cancellation[i].checked)
     		 {
       			 reason_for_cancellation = document.frm_service_tax_cancellation.rdb_reason_for_cancellation[i].value;
     		 }
   		}
		if(reason_for_cancellation == '')
		{
		  	 alert("SELECT REASON FOR CANCELLATION");
		  	 return false;
		}
	   
	   
	   var reason_name = $("#txt_reasan").val();
	   

	   var origanal_certificate_of_registration = '';
		 for (var i=0; i < document.frm_service_tax_cancellation.rdb_origanal_certificate_of_registration.length; i++)
  		 {
   			if (document.frm_service_tax_cancellation.rdb_origanal_certificate_of_registration[i].checked)
     		 {
       			 origanal_certificate_of_registration = document.frm_service_tax_cancellation.rdb_origanal_certificate_of_registration[i].value;
     		 }
   		}
		
		if(origanal_certificate_of_registration == '')
		{
		  	 alert("OBTAIN ORIGINAL CERTIFICATE OF REGISTRATION YES OR NO");
		  	 return false;
		}
	   var estimated_charges = $("#txt_estimated_charges").val();
	   var proof_for_cancellation_or_registration = $("#txt_proof_for_cancellation_or_registration").val();
	  
	    var prepared_by = $("#txt_prepared_by").val();
 	   var work_done_by = $("#txt_work_done_by").val();	
	   var approved_by = $("#txt_approved_by").val();	
		var pan_no = $("#txt_pan_no").val();
		var cust_code = $("#txt_client_code").val();
		var year = $("#txt_finacial_year").val();

   	
$.post('../controller/add_service_tax_cancellation.php', {stc_no:stc_no, token_no:token_no, date:date, name_of_frim:name_of_frim, penalty_of_rs:penalty_of_rs, constitution:constitution, name_of_authorised_signatory:name_of_authorised_signatory, address_of_business_place:address_of_business_place,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code, reason_for_cancellation:reason_for_cancellation, reason_name:reason_name, origanal_certificate_of_registration:origanal_certificate_of_registration, estimated_charges:estimated_charges, proof_for_cancellation_or_registration:proof_for_cancellation_or_registration, prepared_by:prepared_by, work_done_by:work_done_by, approved_by:approved_by,pan_no:pan_no,cust_code:cust_code,year:year}, function(data){
				$('#error').text(data);
});
}

///////////////////////////Code For Validation//////////////////////////////
function button_enable_service_tax_cancellation()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_service_tax_cancellation');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
///////////////////////////////////////Update Service Tax Cancellation///////////////////
function update_service_tax_cancellation(){
	
	  if(validate_generic_remark_compulsory()==false)
        {return false ;}
      
	   button_enable_service_tax_cancellation();
       var stc_no = $("#txt_stc_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var date = $("#txt_date").val();
	   var name_of_frim = $("#txt_name_of_the_firm").val();
	   var penalty_of_rs = $("#txt_penalty_of_rs").val();

		  
		var constitution = '';
		 for (var i=0; i < document.frm_service_tax_cancellation.rdb_constitution.length; i++)
  		 {
   			if (document.frm_service_tax_cancellation.rdb_constitution[i].checked)
     		 {
       			 constitution = document.frm_service_tax_cancellation.rdb_constitution[i].value;
     		 }
   		}
		
		if(constitution == '')
		{
		  	 alert("Please Select Constitution");
		  	 return false;
		}
		
	
	   var name_of_authorised_signatory = $("#txt_name_of_authorised_signatory").val();
	   var address_of_business_place = $("#txt_address_of_business_place").val();
	   var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	   var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	   var address_of_business_place4 = $("#txt_address_of_business_place4").val();
		
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var pin_code = $("#txt_pincode").val();
	   
	   var reason_for_cancellation = '';
		 for (var i=0; i < document.frm_service_tax_cancellation.rdb_reason_for_cancellation.length; i++)
  		 {
   			if (document.frm_service_tax_cancellation.rdb_reason_for_cancellation[i].checked)
     		 {
       			 reason_for_cancellation = document.frm_service_tax_cancellation.rdb_reason_for_cancellation[i].value;
     		 }
   		}
		
		if(reason_for_cancellation == '')
		{
		  	 alert("SELECT REASON FOR CANCELLATION");
		  	 return false;
		}
	   
	  
	   var reason_name = $("#txt_reasan").val();
	   
	   var origanal_certificate_of_registration = '';
		 for (var i=0; i < document.frm_service_tax_cancellation.rdb_origanal_certificate_of_registration.length; i++)
  		 {
   			if (document.frm_service_tax_cancellation.rdb_origanal_certificate_of_registration[i].checked)
     		 {
       			 origanal_certificate_of_registration = document.frm_service_tax_cancellation.rdb_origanal_certificate_of_registration[i].value;
     		 }
   		}
		
		if(origanal_certificate_of_registration == '')
		{
		  	 alert("OBTAIN ORIGINAL CERTIFICATE OF REGISTRATION YES OR NO");
		  	 return false;
		}
	  
	   var estimated_charges = $("#txt_estimated_charges").val();
	   var proof_for_cancellation_or_registration = $("#txt_proof_for_cancellation_or_registration").val();
	  
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();	
	   var approved_by = $("#txt_approved_by").val();	
		
 
   
$.post('../controller/update_service_tax_cancellation.php', {stc_no:stc_no, token_no:token_no, date:date, name_of_frim:name_of_frim, penalty_of_rs:penalty_of_rs, constitution:constitution, name_of_authorised_signatory:name_of_authorised_signatory, address_of_business_place:address_of_business_place,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code,reason_for_cancellation:reason_for_cancellation, reason_name:reason_name,origanal_certificate_of_registration:origanal_certificate_of_registration, estimated_charges:estimated_charges, proof_for_cancellation_or_registration:proof_for_cancellation_or_registration, prepared_by:prepared_by, work_done_by:work_done_by, approved_by:approved_by}, function(data){
				$('#error').text(data);
});
}
///////////////////////////////////////validation for service tax return//////////////
function validate_service_tax_return()
{
	  
	 // var a = document.getElementById("txt_str_no").value;
//	  var b = document.getElementById("txt_date").value;
//	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("rdb_return_type").value;
	 //var h = document.getElementById("txt_address_of_business_place1").value;
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	
	  var btn = document.getElementById("btn_add_service_tax_return");
		
	  if(/*a!='' && b!='' && c!='select' &&*/ d!='' && e!='' && f!='' && g!='' )
	  { 
	    var rd_constitution = '';
		for (var i=0; i < document.frm_add_service_tax_return.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_service_tax_return.rd_constitution[i].checked)
     		 {
				rd_constitution = document.frm_add_service_tax_return.rd_constitution[i].value;
     		 }
   		}
		var return_type= '';
        for (var i=0; i < document.frm_add_service_tax_return.rdb_return_type.length; i++)
  		 {
   			if (document.frm_add_service_tax_return.rdb_return_type[i].checked)
     		 {
       			 return_type = document.frm_add_service_tax_return.rdb_return_type[i].value;
     		 }
   		}
		
	    btn.disabled = true;
		//btn_creat_task.style.display ='block' ;
	   // bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
		return false;

	  }
	  
}
//////////////////////////////////////////////////////Code For Add Service Tax Return/////////////////
function add_service_tax_return()
{  
  if(validate_generic_remark_compulsory()==false)
   {return false ;}
   
    validate_service_tax_return();  
	var str_no = $("#txt_str_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();

		
		var rd_constitution = '';
		for (var i=0; i < document.frm_add_service_tax_return.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_service_tax_return.rd_constitution[i].checked)
     		 {
				 
       			 rd_constitution = document.frm_add_service_tax_return.rd_constitution[i].value;
				 
     		 }
   		}
		
		
		
				
    var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var pin_code = $("#txt_pin_code").val();
	var state = $("#txt_state").val();
	
		
	var return_type = '';
		for (var i=0; i < document.frm_add_service_tax_return.rdb_return_type.length; i++)
  		 {
   			if (document.frm_add_service_tax_return.rdb_return_type[i].checked)
     		 {
       			 return_type = document.frm_add_service_tax_return.rdb_return_type[i].value;
				
     		 }
   		}	
		
	var nature_of_service = $("#txt_nature_of_service").val();
   
	var service_tax_number = $("#txt_service_tax_number").val();
	var period_service_tax_return = $("#txt_period_service_tax_return").val();
	
    var period_service_tax_return_to = $("#txt_period_service_tax_return_to").val();
	var period_quarter_q3_q1 = $("#cmb_period_quarter_q3_q1").val();
	//var period_quarter_q4_q2 = $("#cmb_period_quarter_q4_q2").val();
	var billing_done= '';
        for (var i=0; i < document.frm_add_service_tax_return.rdb_billing_done.length; i++)
  		 {
   			if (document.frm_add_service_tax_return.rdb_billing_done[i].checked)
     		 {
       			billing_done = document.frm_add_service_tax_return.rdb_billing_done[i].value;
     		 }
   		}
	
	var billing_done_remark = $("#txt_billing_done_remark").val();
	var bill_no = $("#txt_bill_no").val();
	var amount = $("#txt_amount").val();
	
	var amount_received= '';
        for (var i=0; i < document.frm_add_service_tax_return.rdb_amount_received.length; i++)
  		 {
   			if (document.frm_add_service_tax_return.rdb_amount_received[i].checked)
     		 {
       			amount_received = document.frm_add_service_tax_return.rdb_amount_received[i].value;
     		 }
   		}
	
	var amount_received_remark = $("#txt_amount_received_remark").val();
	
	var service_tax_paid= '';
        for (var i=0; i < document.frm_add_service_tax_return.rdb_service_tax_paid.length; i++)
  		 {
   			if (document.frm_add_service_tax_return.rdb_service_tax_paid[i].checked)
     		 {
       			service_tax_paid = document.frm_add_service_tax_return.rdb_service_tax_paid[i].value;
     		 }
   		}
	
	var service_tax_paid_remark = $("#txt_service_tax_paid_remark").val();
	
	///var service_tax_paid1 = $("#txt_service_tax_paid1").val();
	//var service_tax_paid2 = $("#txt_service_tax_paid2").val();
	var set_off= '';
        for (var i=0; i < document.frm_add_service_tax_return.rdb_set_off.length; i++)
  		 {
   			if (document.frm_add_service_tax_return.rdb_set_off[i].checked)
     		 {
       			set_off = document.frm_add_service_tax_return.rdb_set_off[i].value;
     		 }
   		}
	
	var set_off_remark = $("#txt_set_off_remark").val();
	//var set_off1 = $("#txt_set_off1").val();
	//var set_off2 = $("#txt_set_off2").val();
	
	var rd_advance_service_tax_paid= '';
        for (var i=0; i < document.frm_add_service_tax_return.rd_advance_service_tax_paid.length; i++)
  		 {
   			if (document.frm_add_service_tax_return.rd_advance_service_tax_paid[i].checked)
     		 {
       			 rd_advance_service_tax_paid = document.frm_add_service_tax_return.rd_advance_service_tax_paid[i].value;
     		 }
   		}
	
	var advance_service_tax_paid_yes = $("#txt_advance_service_tax_paid_yes").val();
	
	var rd_previous_set_off_balance= '';
        for (var i=0; i < document.frm_add_service_tax_return.rd_previous_set_off_balance.length; i++)
  		 {
   			if (document.frm_add_service_tax_return.rd_previous_set_off_balance[i].checked)
     		 {
       			 rd_previous_set_off_balance = document.frm_add_service_tax_return.rd_previous_set_off_balance[i].value;
     		 }
   		}
		
	var previous_set_off_balance_yes = $("#txt_previous_set_off_balance_yes").val();
	var any_other_information = $("#txt_any_other_information").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
    var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();
	var upload_file = $("#upload_file").val();
	var pan_number = $("#txt_pan_number").val();

    
$.post('../controller/add_service_tax_return.php', {str_no:str_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,pin_code:pin_code,state:state,return_type:return_type,nature_of_service:nature_of_service,service_tax_number:service_tax_number,period_service_tax_return:period_service_tax_return,period_service_tax_return_to:period_service_tax_return_to,period_quarter_q3_q1:period_quarter_q3_q1,billing_done:billing_done,billing_done_remark:billing_done_remark,bill_no:bill_no,amount:amount,amount_received:amount_received,amount_received_remark:amount_received_remark,service_tax_paid:service_tax_paid,service_tax_paid_remark:service_tax_paid_remark,set_off:set_off,set_off_remark:set_off_remark,rd_advance_service_tax_paid:rd_advance_service_tax_paid,advance_service_tax_paid_yes:advance_service_tax_paid_yes,rd_previous_set_off_balance:rd_previous_set_off_balance,previous_set_off_balance_yes:previous_set_off_balance_yes,any_other_information:any_other_information,prepared_by:prepared_by,work_done_by:work_done_by,cust_code:cust_code,year:year,upload_file:upload_file,pan_number:pan_number}, 
function(data){
$('#error').text(data);
});
	
	
}


///////////////////////////////////////////////////////////Validation for Update Service Tax Return//////////////////////////////
function button_enable_service_tax_return()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_add_service_tax_return');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
//////////////////////////////////////////////////////Code for Upddate Service Tax Return////////////////////////////
function update_service_tax_return()
{
	if(validate_generic_remark_compulsory()==false)
       {return false ;}
	   
    button_enable_service_tax_return();
	var str_no = $("#txt_str_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
		   
	var rd_constitution= '';
        for (var i=0; i < document.frm_update_service_tax_return.rd_constitution.length; i++)
  		 {
   			if (document.frm_update_service_tax_return.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_update_service_tax_return.rd_constitution[i].value;
     		 }
   		}
				
    var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var pin_code = $("#txt_pin_code").val();
	var state = $("#txt_state").val();
	
	var return_type= '';
        for (var i=0; i < document.frm_update_service_tax_return.rdb_return_type.length; i++)
  		 {
   			if (document.frm_update_service_tax_return.rdb_return_type[i].checked)
     		 {
       			 return_type = document.frm_update_service_tax_return.rdb_return_type[i].value;
     		 }
   		}
		if(return_type=='')
		{
			alert("Select Service Tax Return Type");
			return false;
		}
	var nature_of_service = $("#txt_nature_of_service").val();
	var service_tax_number = $("#txt_service_tax_number").val();
	var period_service_tax_return = $("#txt_period_service_tax_return").val();
	
    var period_service_tax_return_to = $("#txt_period_service_tax_return_to").val();
	var period_quarter_q3_q1 = $("#cmb_period_quarter_q3_q1").val();
	//var period_quarter_q4_q2 = $("#cmb_period_quarter_q4_q2").val();
	
	var billing_done= '';
        for (var i=0; i < document.frm_update_service_tax_return.rdb_billing_done.length; i++)
  		 {
   			if (document.frm_update_service_tax_return.rdb_billing_done[i].checked)
     		 {
       			billing_done = document.frm_update_service_tax_return.rdb_billing_done[i].value;
     		 }
   		}
	
	var billing_done_remark = $("#txt_billing_done_remark").val();

	var bill_no = $("#txt_bill_no").val();
	var amount = $("#txt_amount").val();
	
	
	var amount_received= '';
        for (var i=0; i < document.frm_update_service_tax_return.rdb_amount_received.length; i++)
  		 {
   			if (document.frm_update_service_tax_return.rdb_amount_received[i].checked)
     		 {
       			amount_received = document.frm_update_service_tax_return.rdb_amount_received[i].value;
     		 }
   		}
	
	var amount_received_remark = $("#txt_amount_received_remark").val();
	
	var service_tax_paid= '';
        for (var i=0; i < document.frm_update_service_tax_return.rdb_service_tax_paid.length; i++)
  		 {
   			if (document.frm_update_service_tax_return.rdb_service_tax_paid[i].checked)
     		 {
       			service_tax_paid = document.frm_update_service_tax_return.rdb_service_tax_paid[i].value;
     		 }
   		}
	
	var service_tax_paid_remark = $("#txt_service_tax_paid_remark").val();
	
	///var service_tax_paid1 = $("#txt_service_tax_paid1").val();
	//var service_tax_paid2 = $("#txt_service_tax_paid2").val();
	var set_off= '';
        for (var i=0; i < document.frm_update_service_tax_return.rdb_set_off.length; i++)
  		 {
   			if (document.frm_update_service_tax_return.rdb_set_off[i].checked)
     		 {
       			set_off = document.frm_update_service_tax_return.rdb_set_off[i].value;
     		 }
   		}
	
	var set_off_remark = $("#txt_set_off_remark").val();
	
	var rd_advance_service_tax_paid= '';
        for (var i=0; i < document.frm_update_service_tax_return.rd_advance_service_tax_paid.length; i++)
  		 {
   			if (document.frm_update_service_tax_return.rd_advance_service_tax_paid[i].checked)
     		 {
       			 rd_advance_service_tax_paid = document.frm_update_service_tax_return.rd_advance_service_tax_paid[i].value;
     		 }
   		}
	
	var advance_service_tax_paid_yes = $("#txt_advance_service_tax_paid_yes").val();
	
	var rd_previous_set_off_balance= '';
        for (var i=0; i < document.frm_update_service_tax_return.rd_previous_set_off_balance.length; i++)
  		 {
   			if (document.frm_update_service_tax_return.rd_previous_set_off_balance[i].checked)
     		 {
       			 rd_previous_set_off_balance = document.frm_update_service_tax_return.rd_previous_set_off_balance[i].value;
     		 }
   		}
		
	var previous_set_off_balance_yes = $("#txt_previous_set_off_balance_yes").val();
	var any_other_information = $("#txt_any_other_information").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();



$.post('../controller/update_service_tax_return.php', {str_no:str_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,pin_code:pin_code,state:state,return_type:return_type,nature_of_service:nature_of_service,service_tax_number:service_tax_number,period_service_tax_return:period_service_tax_return,period_service_tax_return_to:period_service_tax_return_to,period_quarter_q3_q1:period_quarter_q3_q1,billing_done:billing_done,billing_done_remark:billing_done_remark,bill_no:bill_no,amount:amount,amount_received:amount_received,amount_received_remark:amount_received_remark,service_tax_paid:service_tax_paid,service_tax_paid_remark:service_tax_paid_remark,set_off:set_off,set_off_remark:set_off_remark,rd_advance_service_tax_paid:rd_advance_service_tax_paid,advance_service_tax_paid_yes:advance_service_tax_paid_yes,rd_previous_set_off_balance:rd_previous_set_off_balance,previous_set_off_balance_yes:previous_set_off_balance_yes,any_other_information:any_other_information,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});
	
	
}

///////////////////////////////////////////Validation add Excise Tax Registration/////////////////////////////
function validate_excise_tax_registration()
{
	  var a = document.getElementById("txt_er_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_address_of_business_place1").value;
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	  var btn = document.getElementById("btn_excise_registration");
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='')
	  { 
	    var constitution = '';
		for (var i=0; i < document.frm_excise_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_constitution[i].checked)
     		 {
				constitution = document.frm_excise_registration.rd_constitution[i].value;
     		 }
   		}

	    btn.disabled = true;
	//	btn_creat_task.style.display ='block' ;
	//    bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
	  }
}

////////////////////////////////////////////////Code For Add Excise Registration///////////////////////////
function add_excise_registration()
{
   if(validate_generic_remark_compulsory()==false)
     {return false ;}
   
    validate_excise_tax_registration();
	var er_no = $("#txt_er_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var constitution= '';
        for (var i=0; i < document.frm_excise_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_excise_registration.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();
 	
	var electricity_bill_owned_b = '';
   			if (document.frm_excise_registration.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_excise_registration.electricity_bill_owned_b.value;
     		 }
   	var muncipal_tax_reciept_owned_b = '';
   			if (document.frm_excise_registration.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_excise_registration.muncipal_tax_reciept_owned_b.value;
     		 }
   	var passport_owned_b = '';
   			if (document.frm_excise_registration.passport_owned_b.checked == true)
     		 {
       			 passport_owned_b = document.frm_excise_registration.passport_owned_b.value;
     		 }	
   	var driving_license_owned_b = '';
   			if (document.frm_excise_registration.driving_license_owned_b.checked == true)
     		 {
       			 driving_license_owned_b = document.frm_excise_registration.driving_license_owned_b.value;
     		 }	
	var election_card_owned_b = '';
   			if (document.frm_excise_registration.election_card_owned_b.checked == true)
     		 {
       			 election_card_owned_b = document.frm_excise_registration.election_card_owned_b.value;
     		 }			 
	
	var other_owned_b = '';
		
   			if (document.frm_excise_registration.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_excise_registration.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();

	
	
	var electricity_bill_rented_b = '';
   			if (document.frm_excise_registration.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_excise_registration.electricity_bill_rented_b.value;
     		 }				 
	var muncipal_tax_reciept_rented_b = '';
   			if (document.frm_excise_registration.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_excise_registration.muncipal_tax_reciept_rented_b.value;
     		 }				 
	var certificate_rented_b = '';
   			if (document.frm_excise_registration.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_excise_registration.certificate_rented_b.value;
     		 }	
			 
	var other_rented_b = '';
		
   			if (document.frm_excise_registration.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_excise_registration.other_rented_b.value;
     		 }	
			 
	var txt_other_rented_b = $("#txt_other_rented_b").val();
	 
	
	
	var electricity_bill_owned_r = '';
   			if (document.frm_excise_registration.electricity_bill_owned_r.checked == true)
     		 {
       			 electricity_bill_owned_r = document.frm_excise_registration.electricity_bill_owned_r.value;
     		 }	
	var muncipal_tax_reciept_owned_r = '';
   			if (document.frm_excise_registration.muncipal_tax_reciept_owned_r.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_r = document.frm_excise_registration.muncipal_tax_reciept_owned_r.value;
     		 }	
	var passport_owned_r = '';
   			if (document.frm_excise_registration.passport_owned_r.checked == true)
     		 {
       			 passport_owned_r = document.frm_excise_registration.passport_owned_r.value;
     		 }	
	var driving_license_owned_r = '';
   			if (document.frm_excise_registration.driving_license_owned_r.checked == true)
     		 {
       			 driving_license_owned_r = document.frm_excise_registration.driving_license_owned_r.value;
     		 }	
	var election_card_owned_r = '';
   			if (document.frm_excise_registration.election_card_owned_r.checked == true)
     		 {
       			 election_card_owned_r = document.frm_excise_registration.election_card_owned_r.value;
     		 }			 
	
	var other_owned_r = '';
		
   			if (document.frm_excise_registration.other_owned_r.checked == true)
     		 {
       			 other_owned_r = document.frm_excise_registration.other_owned_r.value;
     		 }	
			 
	var txt_other_owned_r = $("#txt_other_owned_r").val();

	
	var electricity_bill_rented_r = '';
   			if (document.frm_excise_registration.electricity_bill_rented_r.checked == true)
     		 {
       			 electricity_bill_rented_r = document.frm_excise_registration.electricity_bill_rented_r.value;
     		 }
	var muncipal_tax_reciept_rented_r = '';
   			if (document.frm_excise_registration.muncipal_tax_reciept_rented_r.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_r = document.frm_excise_registration.muncipal_tax_reciept_rented_r.value;
     		 }	
	var certificate_rented_r = '';
   			if (document.frm_excise_registration.certificate_rented_r.checked == true)
     		 {
       			 certificate_rented_r = document.frm_excise_registration.certificate_rented_r.value;
     		 }
			 
	var other_rented_r = '';
		
   			if (document.frm_excise_registration.other_rented_r.checked == true)
     		 {
       			 other_rented_r = document.frm_excise_registration.other_rented_r.value;
     		 }	
			 
	var txt_other_rented_r = $("#txt_other_rented_r").val();			
	
    var date_of_commencement = $("#txt_date_of_commencement").val();
    var estimated_charges = $("#txt_estimated_charges").val();
	var shop_act_license= '';
        for (var i=0; i < document.frm_excise_registration.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_shop_act_license[i].checked)
     		 {
       			 shop_act_license = document.frm_excise_registration.rd_shop_act_license[i].value;
     		 }
   		}
	var grampanchayat_noc= '';
        for (var i=0; i < document.frm_excise_registration.rd_grampanchayat_noc.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_grampanchayat_noc[i].checked)
     		 {
       			 grampanchayat_noc = document.frm_excise_registration.rd_grampanchayat_noc[i].value;
     		 }
   		}	 
	var pan = $("#txt_pan").val();
   
	var pan_of_premisis= '';
        for (var i=0; i < document.frm_excise_registration.rd_pan_of_premisis.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_pan_of_premisis[i].checked)
     		 {
       			 pan_of_premisis = document.frm_excise_registration.rd_pan_of_premisis[i].value;
     		 }
   		}
		
	var vat_registration= '';
        for (var i=0; i < document.frm_excise_registration.rd_vat_registration.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_vat_registration[i].checked)
     		 {
       			 vat_registration = document.frm_excise_registration.rd_vat_registration[i].value;
     		 }
   		}
	var txt_vat_registration = $("#txt_vat_registration").val();	

    var iec_registration= '';
        for (var i=0; i < document.frm_excise_registration.rd_iec_registration.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_iec_registration[i].checked)
     		 {
       			 iec_registration = document.frm_excise_registration.rd_iec_registration[i].value;
     		 }
   		}
	
	var txt_iec_registration = $("#txt_iec_registration").val();

	var name_of_bank = $("#txt_name_of_bank").val();
	var branch = $("#txt_branch").val();
	var account_number = $("#txt_account_number").val();
	var micr_code = $("#txt_micr_code").val();
	var type_of_registration = '';
        for (var i=0; i < document.frm_excise_registration.rd_type_of_registration .length; i++)
  		 {
   			if (document.frm_excise_registration.rd_type_of_registration [i].checked)
     		 {
       			 type_of_registration  = document.frm_excise_registration.rd_type_of_registration [i].value;
     		 }
   		}
	var request_letter = '';
        for (var i=0; i < document.frm_excise_registration.rd_request_letter .length; i++)
  		 {
   			if (document.frm_excise_registration.rd_request_letter [i].checked)
     		 {
       			 request_letter  = document.frm_excise_registration.rd_request_letter [i].value;
     		 }
   		}
	var photo= '';
        for (var i=0; i < document.frm_excise_registration.rd_photo.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_photo[i].checked)
     		 {
       			 photo = document.frm_excise_registration.rd_photo[i].value;
     		 }
   		}	
	var partnership_deed= '';
        for (var i=0; i < document.frm_excise_registration.rd_partnership_deed.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_partnership_deed[i].checked)
     		 {
       			 partnership_deed = document.frm_excise_registration.rd_partnership_deed[i].value;
     		 }
   		}
	var memorandum_and_articles_of_association= '';
        for (var i=0; i < document.frm_excise_registration.rd_memorandum_and_articles_of_association.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_memorandum_and_articles_of_association[i].checked)
     		 {
       			 memorandum_and_articles_of_association = document.frm_excise_registration.rd_memorandum_and_articles_of_association[i].value;
     		 }
   		}	
	var profession_tax_no= '';
        for (var i=0; i < document.frm_excise_registration.rd_profession_tax_no.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_profession_tax_no[i].checked)
     		 {
       			 profession_tax_no = document.frm_excise_registration.rd_profession_tax_no[i].value;
     		 }
   		}		
	var profession_tax_no_text = $("#txt_profession_tax_no_text").val();		
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
    var cust_code=$("#txt_client_code").val();
    var year=$("#txt_finacial_year").val();
	var pan_number=$("#txt_pan_number").val();
	
$.post('../controller/add_excise_registration.php', {er_no:er_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,passport_owned_b:passport_owned_b,driving_license_owned_b:driving_license_owned_b,election_card_owned_b:election_card_owned_b,other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,	   
electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,electricity_bill_owned_r:electricity_bill_owned_r,muncipal_tax_reciept_owned_r:muncipal_tax_reciept_owned_r,passport_owned_r:passport_owned_r,driving_license_owned_r:driving_license_owned_r,election_card_owned_r:election_card_owned_r,other_owned_r:other_owned_r,txt_other_owned_r:txt_other_owned_r,electricity_bill_rented_r:electricity_bill_rented_r,muncipal_tax_reciept_rented_r:muncipal_tax_reciept_rented_r,certificate_rented_r:certificate_rented_r,other_rented_r:other_rented_r,txt_other_rented_r:txt_other_rented_r,date_of_commencement:date_of_commencement,estimated_charges:estimated_charges,shop_act_license:shop_act_license,grampanchayat_noc:grampanchayat_noc,pan:pan,pan_of_premisis:pan_of_premisis,vat_registration:vat_registration,txt_vat_registration:txt_vat_registration,iec_registration:iec_registration,txt_iec_registration:txt_iec_registration,name_of_bank:name_of_bank,branch:branch,account_number:account_number,micr_code:micr_code,type_of_registration:type_of_registration,request_letter:request_letter,photo:photo,partnership_deed:partnership_deed,memorandum_and_articles_of_association:memorandum_and_articles_of_association,profession_tax_no:profession_tax_no,profession_tax_no_text:profession_tax_no_text,prepared_by:prepared_by,work_done_by:work_done_by,cust_code:cust_code,year:year,pan_number:pan_number}, 
function(data){
$('#error').text(data);
});
}
/////////////////////////////////////////Validation for Update Excise tax Registration//////////////////////////////////
function button_enable_excise_registration()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_excise_registration');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
////////////////////////////////////////Code For Update Excise Tax Registration/////////////////////////////////

function update_excise_registration()
{
   if(validate_generic_remark_compulsory()==false)
   {return false ;}
   
   button_enable_excise_registration();
   
	var er_no = $("#txt_er_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var constitution= '';
        for (var i=0; i < document.frm_excise_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_excise_registration.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();
	
 	var electricity_bill_owned_b = '';
   			if (document.frm_excise_registration.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_excise_registration.electricity_bill_owned_b.value;
     		 }
   	var muncipal_tax_reciept_owned_b = '';
   			if (document.frm_excise_registration.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_excise_registration.muncipal_tax_reciept_owned_b.value;
     		 }
   	var passport_owned_b = '';
   			if (document.frm_excise_registration.passport_owned_b.checked == true)
     		 {
       			 passport_owned_b = document.frm_excise_registration.passport_owned_b.value;
     		 }	
   	var driving_license_owned_b = '';
   			if (document.frm_excise_registration.driving_license_owned_b.checked == true)
     		 {
       			 driving_license_owned_b = document.frm_excise_registration.driving_license_owned_b.value;
     		 }	
	var election_card_owned_b = '';
   			if (document.frm_excise_registration.election_card_owned_b.checked == true)
     		 {
       			 election_card_owned_b = document.frm_excise_registration.election_card_owned_b.value;
     		 }			 
	var other_owned_b = '';
		
   			if (document.frm_excise_registration.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_excise_registration.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();

	
	var electricity_bill_rented_b = '';
   			if (document.frm_excise_registration.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_excise_registration.electricity_bill_rented_b.value;
     		 }				 
	var muncipal_tax_reciept_rented_b = '';
   			if (document.frm_excise_registration.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_excise_registration.muncipal_tax_reciept_rented_b.value;
     		 }				 
	var certificate_rented_b = '';
   			if (document.frm_excise_registration.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_excise_registration.certificate_rented_b.value;
     		 }	
			 
	var other_rented_b = '';
		
   			if (document.frm_excise_registration.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_excise_registration.other_rented_b.value;
     		 }	
			 
	var txt_other_rented_b = $("#txt_other_rented_b").val();
	var electricity_bill_owned_r = '';
   			if (document.frm_excise_registration.electricity_bill_owned_r.checked == true)
     		 {
       			 electricity_bill_owned_r = document.frm_excise_registration.electricity_bill_owned_r.value;
     		 }	
	var muncipal_tax_reciept_owned_r = '';
   			if (document.frm_excise_registration.muncipal_tax_reciept_owned_r.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_r = document.frm_excise_registration.muncipal_tax_reciept_owned_r.value;
     		 }	
	var passport_owned_r = '';
   			if (document.frm_excise_registration.passport_owned_r.checked == true)
     		 {
       			 passport_owned_r = document.frm_excise_registration.passport_owned_r.value;
     		 }	
	var driving_license_owned_r = '';
   			if (document.frm_excise_registration.driving_license_owned_r.checked == true)
     		 {
       			 driving_license_owned_r = document.frm_excise_registration.driving_license_owned_r.value;
     		 }	
	var election_card_owned_r = '';
   			if (document.frm_excise_registration.election_card_owned_r.checked == true)
     		 {
       			 election_card_owned_r = document.frm_excise_registration.election_card_owned_r.value;
     		 }

			 
    var other_owned_r = '';
		
   			if (document.frm_excise_registration.other_owned_r.checked == true)
     		 {
       			 other_owned_r = document.frm_excise_registration.other_owned_r.value;
     		 }	
			 
	var txt_other_owned_r = $("#txt_other_owned_r").val();
	var electricity_bill_rented_r = '';
   			if (document.frm_excise_registration.electricity_bill_rented_r.checked == true)
     		 {
       			 electricity_bill_rented_r = document.frm_excise_registration.electricity_bill_rented_r.value;
     		 }
	var muncipal_tax_reciept_rented_r = '';
   			if (document.frm_excise_registration.muncipal_tax_reciept_rented_r.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_r = document.frm_excise_registration.muncipal_tax_reciept_rented_r.value;
     		 }	
	var certificate_rented_r = '';
   			if (document.frm_excise_registration.certificate_rented_r.checked == true)
     		 {
       			 certificate_rented_r = document.frm_excise_registration.certificate_rented_r.value;
     		 }
			 
	var other_rented_r = '';
		
   			if (document.frm_excise_registration.other_rented_r.checked == true)
     		 {
       			 other_rented_r = document.frm_excise_registration.other_rented_r.value;
     		 }	
			 
	var txt_other_rented_r = $("#txt_other_rented_r").val();
	
    var date_of_commencement = $("#txt_date_of_commencement").val();
    var estimated_charges = $("#txt_estimated_charges").val();
	var shop_act_license= '';
        for (var i=0; i < document.frm_excise_registration.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_shop_act_license[i].checked)
     		 {
       			 shop_act_license = document.frm_excise_registration.rd_shop_act_license[i].value;
     		 }
   		}
	var grampanchayat_noc= '';
        for (var i=0; i < document.frm_excise_registration.rd_grampanchayat_noc.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_grampanchayat_noc[i].checked)
     		 {
       			 grampanchayat_noc = document.frm_excise_registration.rd_grampanchayat_noc[i].value;
     		 }
   		}	 
	var pan = $("#txt_pan").val(); 
	var pan_of_premisis= '';
        for (var i=0; i < document.frm_excise_registration.rd_pan_of_premisis.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_pan_of_premisis[i].checked)
     		 {
       			 pan_of_premisis = document.frm_excise_registration.rd_pan_of_premisis[i].value;
     		 }
   		}
		
	var vat_registration= '';
        for (var i=0; i < document.frm_excise_registration.rd_vat_registration.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_vat_registration[i].checked)
     		 {
       			 vat_registration = document.frm_excise_registration.rd_vat_registration[i].value;
     		 }
   		}
	var txt_vat_registration = $("#txt_vat_registration").val();	

    var iec_registration= '';
        for (var i=0; i < document.frm_excise_registration.rd_iec_registration.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_iec_registration[i].checked)
     		 {
       			 iec_registration = document.frm_excise_registration.rd_iec_registration[i].value;
     		 }
   		}
	
	var txt_iec_registration = $("#txt_iec_registration").val();

	var name_of_bank = $("#txt_name_of_bank").val();
	var branch = $("#txt_branch").val();

	var account_number = $("#txt_account_number").val();
	var micr_code = $("#txt_micr_code").val();
	var type_of_registration = '';
        for (var i=0; i < document.frm_excise_registration.rd_type_of_registration .length; i++)
  		 {
   			if (document.frm_excise_registration.rd_type_of_registration [i].checked)
     		 {
       			 type_of_registration  = document.frm_excise_registration.rd_type_of_registration [i].value;
     		 }
   		}
	var request_letter = '';
        for (var i=0; i < document.frm_excise_registration.rd_request_letter .length; i++)
  		 {
   			if (document.frm_excise_registration.rd_request_letter [i].checked)
     		 {
       			 request_letter  = document.frm_excise_registration.rd_request_letter [i].value;
     		 }
   		}
	var photo= '';
        for (var i=0; i < document.frm_excise_registration.rd_photo.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_photo[i].checked)
     		 {
       			 photo = document.frm_excise_registration.rd_photo[i].value;
     		 }
   		}	
	var partnership_deed= '';
        for (var i=0; i < document.frm_excise_registration.rd_partnership_deed.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_partnership_deed[i].checked)
     		 {
       			 partnership_deed = document.frm_excise_registration.rd_partnership_deed[i].value;
     		 }
   		}
	var memorandum_and_articles_of_association= '';
        for (var i=0; i < document.frm_excise_registration.rd_memorandum_and_articles_of_association.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_memorandum_and_articles_of_association[i].checked)
     		 {
       			 memorandum_and_articles_of_association = document.frm_excise_registration.rd_memorandum_and_articles_of_association[i].value;
     		 }
   		}
	var profession_tax_no= '';
        for (var i=0; i < document.frm_excise_registration.rd_profession_tax_no.length; i++)
  		 {
   			if (document.frm_excise_registration.rd_profession_tax_no[i].checked)
     		 {
       			 profession_tax_no = document.frm_excise_registration.rd_profession_tax_no[i].value;
     		 }
   		}
	var profession_tax_no_text = $("#txt_profession_tax_no_text").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
$.post('../controller/update_excise_registration.php', {er_no:er_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,passport_owned_b:passport_owned_b,driving_license_owned_b:driving_license_owned_b,election_card_owned_b:election_card_owned_b,other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,	   
electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,electricity_bill_owned_r:electricity_bill_owned_r,muncipal_tax_reciept_owned_r:muncipal_tax_reciept_owned_r,passport_owned_r:passport_owned_r,driving_license_owned_r:driving_license_owned_r,election_card_owned_r:election_card_owned_r,other_owned_r:other_owned_r,txt_other_owned_r:txt_other_owned_r,electricity_bill_rented_r:electricity_bill_rented_r,muncipal_tax_reciept_rented_r:muncipal_tax_reciept_rented_r,certificate_rented_r:certificate_rented_r,other_rented_r:other_rented_r,txt_other_rented_r:txt_other_rented_r,date_of_commencement:date_of_commencement,estimated_charges:estimated_charges,shop_act_license:shop_act_license,grampanchayat_noc:grampanchayat_noc,pan:pan,pan_of_premisis:pan_of_premisis,vat_registration:vat_registration,txt_vat_registration:txt_vat_registration,iec_registration:iec_registration,txt_iec_registration:txt_iec_registration,name_of_bank:name_of_bank,branch:branch,account_number:account_number,micr_code:micr_code,type_of_registration:type_of_registration,request_letter:request_letter,photo:photo,partnership_deed:partnership_deed,memorandum_and_articles_of_association:memorandum_and_articles_of_association,profession_tax_no:profession_tax_no,profession_tax_no_text:profession_tax_no_text,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});
}
/////////////////////////////////////////////////////////////VAT  Department//////////////////////////////////////
//////////////////////////////////Validation for Vat CST Registration/////////////////////////////////////////
function validate_vat_cst_registration()
{
	  var a = document.getElementById("txt_vct_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_address_of_business_place1").value;
	  var btn = document.getElementById("btn_vat_cst_registration");
	  
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	   var constitution = '';
		for (var i=0; i < document.frm_vat_cst_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_constitution[i].checked)
     		 {
				constitution = document.frm_vat_cst_registration.rd_constitution[i].value;
				
     		 }
   		}
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='' && constitution!='')
	  { 
	   

	    btn.disabled = true;
		//btn_creat_task.style.display ='block' ;
	    //bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
	  }
}

///////////////////////////////////Code For Add Vat Cst Registration/////////////////////////////////////////
function add_vat_cst_registration()
{    
    if(validate_generic_remark_compulsory()==false)
   {return false ;}
   
	validate_vat_cst_registration();
	var vct_no = $("#txt_vct_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var penalty = $("#txt_penalty").val();	
	var constitution= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_vat_cst_registration.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
    
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();	
	
 	var electricity_bill_owned_b = '';
   			if (document.frm_vat_cst_registration.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_vat_cst_registration.electricity_bill_owned_b.value;
     		 }
   	var muncipal_tax_reciept_owned_b = '';
   			if (document.frm_vat_cst_registration.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_vat_cst_registration.muncipal_tax_reciept_owned_b.value;
     		 }
   	var passport_owned_b = '';
   			if (document.frm_vat_cst_registration.passport_owned_b.checked == true)
     		 {
       			 passport_owned_b = document.frm_vat_cst_registration.passport_owned_b.value;
     		 }	
   	var driving_license_owned_b = '';
   			if (document.frm_vat_cst_registration.driving_license_owned_b.checked == true)
     		 {
       			 driving_license_owned_b = document.frm_vat_cst_registration.driving_license_owned_b.value;
     		 }	
	var other_owned_b = '';
		
   			if (document.frm_vat_cst_registration.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_vat_cst_registration.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();
	
	
	var electricity_bill_rented_b = '';
   			if (document.frm_vat_cst_registration.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_vat_cst_registration.electricity_bill_rented_b.value;
     		 }				 
	var muncipal_tax_reciept_rented_b = '';
   			if (document.frm_vat_cst_registration.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_vat_cst_registration.muncipal_tax_reciept_rented_b.value;
     		 }				 
	var certificate_rented_b = '';
   			if (document.frm_vat_cst_registration.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_vat_cst_registration.certificate_rented_b.value;
     		 }					 
	
	var other_rented_b = '';
		
   			if (document.frm_vat_cst_registration.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_vat_cst_registration.other_rented_b.value;
     		 }	
	var txt_other_rented_b = $("#txt_other_rented_b").val();
	
	
	var electricity_bill_owned_r = '';
   			if (document.frm_vat_cst_registration.electricity_bill_owned_r.checked == true)
     		 {
       			 electricity_bill_owned_r = document.frm_vat_cst_registration.electricity_bill_owned_r.value;
     		 }	
	var muncipal_tax_reciept_owned_r = '';
   			if (document.frm_vat_cst_registration.muncipal_tax_reciept_owned_r.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_r = document.frm_vat_cst_registration.muncipal_tax_reciept_owned_r.value;
     		 }	
	var passport_owned_r = '';
   			if (document.frm_vat_cst_registration.passport_owned_r.checked == true)
     		 {
       			 passport_owned_r = document.frm_vat_cst_registration.passport_owned_r.value;
     		 }	
	var driving_license_owned_r = '';
   			if (document.frm_vat_cst_registration.driving_license_owned_r.checked == true)
     		 {
       			 driving_license_owned_r = document.frm_vat_cst_registration.driving_license_owned_r.value;
     		 }	
	var election_card_owned_r = '';
   			if (document.frm_vat_cst_registration.election_card_owned_r.checked == true)
     		 {
       			 election_card_owned_r = document.frm_vat_cst_registration.election_card_owned_r.value;
     		 }			 
	
	var other_owned_r = '';
		
   			if (document.frm_vat_cst_registration.other_owned_r.checked == true)
     		 {
       			 other_owned_r = document.frm_vat_cst_registration.other_owned_r.value;
     		 }	
			 
	var txt_other_owned_r = $("#txt_other_owned_r").val();
	
	var electricity_bill_rented_r = '';
   			if (document.frm_vat_cst_registration.electricity_bill_rented_r.checked == true)
     		 {
       			 electricity_bill_rented_r = document.frm_vat_cst_registration.electricity_bill_rented_r.value;
     		 }
	var muncipal_tax_reciept_rented_r = '';
   			if (document.frm_vat_cst_registration.muncipal_tax_reciept_rented_r.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_r = document.frm_vat_cst_registration.muncipal_tax_reciept_rented_r.value;
     		 }	
	var certificate_rented_r = '';
   			if (document.frm_vat_cst_registration.certificate_rented_r.checked == true)
     		 {
       			 certificate_rented_r = document.frm_vat_cst_registration.certificate_rented_r.value;
     		 }
			 
	var other_rented_r = '';
		
   			if (document.frm_vat_cst_registration.other_rented_r.checked == true)
     		 {
       			 other_rented_r = document.frm_vat_cst_registration.other_rented_r.value;
     		 }	
			 
	var txt_other_rented_r = $("#txt_other_rented_r").val();
	
    var date_of_commencement = $("#txt_date_of_commencement").val();
    var estimated_charges = $("#txt_estimated_charges").val();
	var shop_act_license= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_shop_act_license[i].checked)
     		 {
       			 shop_act_license = document.frm_vat_cst_registration.rd_shop_act_license[i].value;
     		 }
   		}
	var grampanchayat_noc= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_grampanchayat_noc.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_grampanchayat_noc[i].checked)
     		 {
       			 grampanchayat_noc = document.frm_vat_cst_registration.rd_grampanchayat_noc[i].value;

     		 }
   		}	 
	var pan= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_pan.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_pan[i].checked)
     		 {
       			 pan = document.frm_vat_cst_registration.rd_pan[i].value;
     		 }
   		}	
	var pan_number = $("#txt_pan_number1").val();
	
	var pan_of_premisis= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_pan_of_premisis.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_pan_of_premisis[i].checked)
     		 {
       			 pan_of_premisis = document.frm_vat_cst_registration.rd_pan_of_premisis[i].value;
     		 }
   		}
		
	var premisis_pan_number = $("#txt_premisis_pan_number").val();
	var additional_place_of_business= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_additional_place_of_business.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_additional_place_of_business[i].checked)
     		 {
       			 additional_place_of_business = document.frm_vat_cst_registration.rd_additional_place_of_business[i].value;
     		 }
   		}
	var place_name = $("#txt_place_name").val();
	var name_of_bank = $("#txt_name_of_bank").val();
	var branch = $("#txt_branch").val();
	var account_number = $("#txt_account_number").val();
	var micr_code = $("#txt_micr_code").val();
	var type_of_registration = '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_type_of_registration .length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_type_of_registration [i].checked)
     		 {
       			 type_of_registration  = document.frm_vat_cst_registration.rd_type_of_registration [i].value;
     		 }
   		}
	var exceeding_turnover = $("#txt_exceeding_turnover").val();
	
	var sale_purchase_bill= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_sale_purchase_bill.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_sale_purchase_bill[i].checked)
     		 {
       			 sale_purchase_bill = document.frm_vat_cst_registration.rd_sale_purchase_bill[i].value;
     		 }
   		}	
	
	var photo= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_photo.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_photo[i].checked)
     		 {
       			 photo = document.frm_vat_cst_registration.rd_photo[i].value;
     		 }
   		}	
	var partnership_deed= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_partnership_deed.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_partnership_deed[i].checked)
     		 {
       			 partnership_deed = document.frm_vat_cst_registration.rd_partnership_deed[i].value;
     		 }
   		}
	var memorandum_and_articles_of_association= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_memorandum_and_articles_of_association.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_memorandum_and_articles_of_association[i].checked)
     		 {
       			 memorandum_and_articles_of_association = document.frm_vat_cst_registration.rd_memorandum_and_articles_of_association[i].value;
     		 }
   		}		
	var profession_tax_no  = $("#txt_profession_tax_no").val();		
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	var type_of_constitution = $("#txt_type_of_constitution").val();
	var status_of_signatory = $("#txt_status_of_signatory").val();
	
	
	var table = document.getElementById('dataTable');
      var rowCount = table.rows.length;
		
	    
		var sr_no = new Array();
		var date_of_sale = new Array();
		var bill_no = new Array();
		var name_and_address_of_vender = new Array();
		var commodity = new Array();
		var amount = new Array();
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				
				
	  
	  			  sr_no.push(txtBox1);
	              date_of_sale.push(txtBox2);
				  bill_no.push(txtBox3);
				  name_and_address_of_vender.push(txtBox4);
				  commodity.push(txtBox5);
				  amount.push(txtBox6);
				 


				}
				
				
	  var table = document.getElementById('dataTable1');
      var rowCount = table.rows.length;
		
	    
		var sr_number = new Array();
		var date_of_purchase = new Array();
		var bill_number = new Array();
		var name_and_address_of_vender_purchase = new Array();
		var rc_no = new Array();
		var commodity_purchase = new Array();
		var amount_purchase = new Array();
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				var txtBox7 = row.cells[7].childNodes[0].value;
				
				
	  
	  			  sr_number.push(txtBox1);
	              date_of_purchase.push(txtBox2);
				  bill_number.push(txtBox3);
				  name_and_address_of_vender_purchase.push(txtBox4);
				  rc_no.push(txtBox5);
				  commodity_purchase.push(txtBox6);
				  amount_purchase.push(txtBox7);
				 


				}
				
				
				
		var comosition= '';
        for (var i=0; i < document.frm_vat_cst_registration.rdb_comosition.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rdb_comosition[i].checked)
     		 {
       			 comosition = document.frm_vat_cst_registration.rdb_comosition[i].value;
     		 }
   		}	
	
	 var comosition_payble = $("#txt_comosition_payble").val();
	 
	  var chnage_in_constitution = '';
   			if (document.frm_vat_cst_registration.chk_chnage_in_constitution.checked == true)
     		 {
       			 chnage_in_constitution = document.frm_vat_cst_registration.chk_chnage_in_constitution.value;
     		 }
			
			 
	 var cmb_chnage_in_constitution = $("#txt_chnage_in_constitution").val();		 
	 
	 var part_transfer_of_business = '';
   			if (document.frm_vat_cst_registration.chk_part_transfer_of_business.checked == true)
     		 {
       			 part_transfer_of_business = document.frm_vat_cst_registration.chk_part_transfer_of_business.value;
     		 }
			 
	var cmb_part_transfer_of_business = $("#txt_part_transfer_of_business").val();	
	
	var full_transfer_of_business = '';
   			if (document.frm_vat_cst_registration.chk_full_transfer_of_business.checked == true)
     		 {
       			 full_transfer_of_business = document.frm_vat_cst_registration.chk_full_transfer_of_business.value;
     		 }
	
	var cmb_full_transfer_of_business = $("#txt_full_transfer_of_business").val();
	
	
	var voluntary_registration = '';
   			if (document.frm_vat_cst_registration.chk_voluntary_registration.checked == true)
     		 {
       			 voluntary_registration = document.frm_vat_cst_registration.chk_voluntary_registration.value;
     		 }
	
	var name_of_introducing_dealer = $("#txt_name_of_introducing_dealer").val();
	var tin_of_introducing_dealer_under_act = $("#txt_tin_of_introducing_dealer_under_act").val();
	var date_of_effect_which = $("#txt_date_of_effect_which").val();
	var exceeding_turnover_limit = $("#txt_exceeding_turnover_limit").val();
	
	var main_nature = $("#txt_main_nature").val();
	//var sub_nature = $("#txt_sub_nature").val();
	var part_nature = $("#txt_part_nature").val();
	//var part_sub_nature = $("#txt_part_sub_nature").val();
	var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();
	
	var owner_no_objection_certificate_business_place = '';	
   	if (document.frm_vat_cst_registration.chk_owner_no_objection_certificate_business_place.checked == true)
     	{
       	owner_no_objection_certificate_business_place = document.frm_vat_cst_registration.chk_owner_no_objection_certificate_business_place.value;
     	}
		
	var owner_no_objection_certificate_address_place = '';	
   	if (document.frm_vat_cst_registration.chk_owner_no_objection_certificate_address_place.checked == true)
     	{
       	owner_no_objection_certificate_address_place = document.frm_vat_cst_registration.chk_owner_no_objection_certificate_address_place.value;
     	}	
	
	var chnage_in_constitution_with_effect_from = $("#txt_chnage_in_constitution_with_effect_from").val();
	var chnage_in_constitution_rc_no = $("#txt_chnage_in_constitution_rc_no").val();
	
	var part_transfer_of_business_tin = $("#txt_part_transfer_of_business_tin").val();
	var part_transfer_of_business_with_effect_from = $("#txt_part_transfer_of_business_with_effect_from").val();
	
	var full_transfer_of_business_with_effect = $("#txt_full_transfer_of_business_with_effect").val();
	var full_transfer_of_business_tin = $("#txt_full_transfer_of_business_tin").val();
	
$.post('../controller/add_vat_cst_registration.php', {vct_no:vct_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,penalty:penalty,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,passport_owned_b:passport_owned_b,driving_license_owned_b:driving_license_owned_b,other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,electricity_bill_owned_r:electricity_bill_owned_r,muncipal_tax_reciept_owned_r:muncipal_tax_reciept_owned_r,passport_owned_r:passport_owned_r,driving_license_owned_r:driving_license_owned_r,election_card_owned_r:election_card_owned_r,other_owned_r:other_owned_r,txt_other_owned_r:txt_other_owned_r,electricity_bill_rented_r:electricity_bill_rented_r,muncipal_tax_reciept_rented_r:muncipal_tax_reciept_rented_r,certificate_rented_r:certificate_rented_r,other_rented_r:other_rented_r,txt_other_rented_r:txt_other_rented_r,date_of_commencement:date_of_commencement,estimated_charges:estimated_charges,shop_act_license:shop_act_license,grampanchayat_noc:grampanchayat_noc,pan:pan,pan_number:pan_number,pan_of_premisis:pan_of_premisis,premisis_pan_number:premisis_pan_number,additional_place_of_business:additional_place_of_business,place_name:place_name,name_of_bank:name_of_bank,branch:branch,account_number:account_number,micr_code:micr_code,type_of_registration:type_of_registration,exceeding_turnover:exceeding_turnover,sale_purchase_bill:sale_purchase_bill,photo:photo,partnership_deed:partnership_deed,memorandum_and_articles_of_association:memorandum_and_articles_of_association,profession_tax_no:profession_tax_no,prepared_by:prepared_by,work_done_by:work_done_by,type_of_constitution:type_of_constitution,status_of_signatory:status_of_signatory,'sr_no[]':sr_no,'date_of_sale[]':date_of_sale,'bill_no[]':bill_no,'name_and_address_of_vender[]':name_and_address_of_vender,'commodity[]':commodity,'amount[]':amount,'sr_number[]':sr_number,'date_of_purchase[]':date_of_purchase,'bill_number[]':bill_number,'name_and_address_of_vender_purchase[]':name_and_address_of_vender_purchase,'rc_no[]':rc_no,'commodity_purchase[]':commodity_purchase,'amount_purchase[]':amount_purchase,comosition:comosition,comosition_payble:comosition_payble,chnage_in_constitution:chnage_in_constitution,cmb_chnage_in_constitution:cmb_chnage_in_constitution,part_transfer_of_business:part_transfer_of_business,cmb_part_transfer_of_business:cmb_part_transfer_of_business,full_transfer_of_business:full_transfer_of_business,cmb_full_transfer_of_business:cmb_full_transfer_of_business,voluntary_registration:voluntary_registration,name_of_introducing_dealer:name_of_introducing_dealer,tin_of_introducing_dealer_under_act:tin_of_introducing_dealer_under_act,date_of_effect_which:date_of_effect_which,exceeding_turnover_limit:exceeding_turnover_limit,main_nature:main_nature,part_nature:part_nature,cust_code:cust_code,year:year,owner_no_objection_certificate_business_place:owner_no_objection_certificate_business_place,owner_no_objection_certificate_address_place:owner_no_objection_certificate_address_place,chnage_in_constitution_with_effect_from:chnage_in_constitution_with_effect_from,chnage_in_constitution_rc_no:chnage_in_constitution_rc_no,part_transfer_of_business_tin:part_transfer_of_business_tin,part_transfer_of_business_with_effect_from:part_transfer_of_business_with_effect_from,full_transfer_of_business_with_effect:full_transfer_of_business_with_effect,full_transfer_of_business_tin:full_transfer_of_business_tin}, 
function(data){
$('#error').text(data);
});
}
/////////////////////////////////////////Validation Update Vat Cst Registration///////////////////////////////////
function button_enable_update_vat_cst_registration()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_vat_cst_registration');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
/////////////////////////////////Code For Update vat cst registration///////////////////////
function update_vat_cst_registration()
{   
      if(validate_generic_remark_compulsory()==false)
   {return false ;}
   
    button_enable_update_vat_cst_registration();
	var vct_no = $("#txt_vct_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var penalty = $("#txt_penalty").val();	
	var constitution= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_vat_cst_registration.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
    
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();	
	
	
 	var electricity_bill_owned_b = '';
   			if (document.frm_vat_cst_registration.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_vat_cst_registration.electricity_bill_owned_b.value;
     		 }
   	var muncipal_tax_reciept_owned_b = '';
   			if (document.frm_vat_cst_registration.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_vat_cst_registration.muncipal_tax_reciept_owned_b.value;
     		 }
   	var passport_owned_b = '';
   			if (document.frm_vat_cst_registration.passport_owned_b.checked == true)
     		 {
       			 passport_owned_b = document.frm_vat_cst_registration.passport_owned_b.value;
     		 }	
   	var driving_license_owned_b = '';
   			if (document.frm_vat_cst_registration.driving_license_owned_b.checked == true)
     		 {
       			 driving_license_owned_b = document.frm_vat_cst_registration.driving_license_owned_b.value;
     		 }	
	var other_owned_b = '';
		
   			if (document.frm_vat_cst_registration.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_vat_cst_registration.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();
	
	
	var electricity_bill_rented_b = '';
   			if (document.frm_vat_cst_registration.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_vat_cst_registration.electricity_bill_rented_b.value;
     		 }				 
	var muncipal_tax_reciept_rented_b = '';
   			if (document.frm_vat_cst_registration.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_vat_cst_registration.muncipal_tax_reciept_rented_b.value;
     		 }				 
	var certificate_rented_b = '';
   			if (document.frm_vat_cst_registration.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_vat_cst_registration.certificate_rented_b.value;
     		 }					 
	
	var other_rented_b = '';
		
   			if (document.frm_vat_cst_registration.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_vat_cst_registration.other_rented_b.value;
     		 }	
	var txt_other_rented_b = $("#txt_other_rented_b").val();
	
	
	var electricity_bill_owned_r = '';
   			if (document.frm_vat_cst_registration.electricity_bill_owned_r.checked == true)
     		 {
       			 electricity_bill_owned_r = document.frm_vat_cst_registration.electricity_bill_owned_r.value;
     		 }	
	var muncipal_tax_reciept_owned_r = '';
   			if (document.frm_vat_cst_registration.muncipal_tax_reciept_owned_r.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_r = document.frm_vat_cst_registration.muncipal_tax_reciept_owned_r.value;
     		 }	
	var passport_owned_r = '';
   			if (document.frm_vat_cst_registration.passport_owned_r.checked == true)
     		 {
       			 passport_owned_r = document.frm_vat_cst_registration.passport_owned_r.value;
     		 }	
	var driving_license_owned_r = '';
   			if (document.frm_vat_cst_registration.driving_license_owned_r.checked == true)
     		 {
       			 driving_license_owned_r = document.frm_vat_cst_registration.driving_license_owned_r.value;
     		 }	
	var election_card_owned_r = '';
   			if (document.frm_vat_cst_registration.election_card_owned_r.checked == true)
     		 {
       			 election_card_owned_r = document.frm_vat_cst_registration.election_card_owned_r.value;
     		 }			 
	
	var other_owned_r = '';
		
   			if (document.frm_vat_cst_registration.other_owned_r.checked == true)
     		 {
       			 other_owned_r = document.frm_vat_cst_registration.other_owned_r.value;
     		 }	
			 
	var txt_other_owned_r = $("#txt_other_owned_r").val();
	
	var electricity_bill_rented_r = '';
   			if (document.frm_vat_cst_registration.electricity_bill_rented_r.checked == true)
     		 {
       			 electricity_bill_rented_r = document.frm_vat_cst_registration.electricity_bill_rented_r.value;
     		 }
	var muncipal_tax_reciept_rented_r = '';
   			if (document.frm_vat_cst_registration.muncipal_tax_reciept_rented_r.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_r = document.frm_vat_cst_registration.muncipal_tax_reciept_rented_r.value;
     		 }	
	var certificate_rented_r = '';
   			if (document.frm_vat_cst_registration.certificate_rented_r.checked == true)
     		 {
       			 certificate_rented_r = document.frm_vat_cst_registration.certificate_rented_r.value;
     		 }
			 
	var other_rented_r = '';
		
   			if (document.frm_vat_cst_registration.other_rented_r.checked == true)
     		 {
       			 other_rented_r = document.frm_vat_cst_registration.other_rented_r.value;
     		 }	
			 
	var txt_other_rented_r = $("#txt_other_rented_r").val();
	
    var date_of_commencement = $("#txt_date_of_commencement").val();
    var estimated_charges = $("#txt_estimated_charges").val();
	var shop_act_license= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_shop_act_license[i].checked)
     		 {
       			 shop_act_license = document.frm_vat_cst_registration.rd_shop_act_license[i].value;
     		 }
   		}
	var grampanchayat_noc= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_grampanchayat_noc.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_grampanchayat_noc[i].checked)
     		 {
       			 grampanchayat_noc = document.frm_vat_cst_registration.rd_grampanchayat_noc[i].value;
     		 }
   		}	 
	var pan= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_pan.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_pan[i].checked)
     		 {
       			 pan = document.frm_vat_cst_registration.rd_pan[i].value;
     		 }
   		}	
	var pan_number = $("#txt_pan_number").val();
	var pan_of_premisis= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_pan_of_premisis.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_pan_of_premisis[i].checked)
     		 {
       			 pan_of_premisis = document.frm_vat_cst_registration.rd_pan_of_premisis[i].value;
     		 }
   		}
		
	var premisis_pan_number = $("#txt_premisis_pan_number").val();
	var additional_place_of_business= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_additional_place_of_business.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_additional_place_of_business[i].checked)
     		 {
       			 additional_place_of_business = document.frm_vat_cst_registration.rd_additional_place_of_business[i].value;
     		 }
   		}
	var place_name = $("#txt_place_name").val();
	var name_of_bank = $("#txt_name_of_bank").val();
	var branch = $("#txt_branch").val();
	var account_number = $("#txt_account_number").val();
	var micr_code = $("#txt_micr_code").val();
	var type_of_registration = '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_type_of_registration .length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_type_of_registration [i].checked)
     		 {
       			 type_of_registration  = document.frm_vat_cst_registration.rd_type_of_registration [i].value;
     		 }
   		}
	var exceeding_turnover = $("#txt_exceeding_turnover").val();
	
	var photo= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_photo.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_photo[i].checked)
     		 {
       			 photo = document.frm_vat_cst_registration.rd_photo[i].value;
     		 }
   		}	
	
	var sale_purchase_bill= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_sale_purchase_bill.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_sale_purchase_bill[i].checked)
     		 {
       			 photo = document.frm_vat_cst_registration.rd_sale_purchase_bill[i].value;
     		 }
   		}	
	var partnership_deed= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_partnership_deed.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_partnership_deed[i].checked)
     		 {
       			 partnership_deed = document.frm_vat_cst_registration.rd_partnership_deed[i].value;
     		 }
   		}
	var memorandum_and_articles_of_association= '';
        for (var i=0; i < document.frm_vat_cst_registration.rd_memorandum_and_articles_of_association.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rd_memorandum_and_articles_of_association[i].checked)
     		 {
       			 memorandum_and_articles_of_association = document.frm_vat_cst_registration.rd_memorandum_and_articles_of_association[i].value;
     		 }
   		}		
	var profession_tax_no  = $("#txt_profession_tax_no").val();		
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();

    var type_of_constitution = $("#txt_type_of_constitution").val();
	var status_of_signatory = $("#txt_status_of_signatory").val();
	
	
	var table = document.getElementById('dataTable');
      var rowCount = table.rows.length;
		
	    
		var sr_no = new Array();
		var date_of_sale = new Array();
		var bill_no = new Array();
		var name_and_address_of_vender = new Array();
		var commodity = new Array();
		var amount = new Array();
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				
				
	  
	  			  sr_no.push(txtBox1);
	              date_of_sale.push(txtBox2);
				  bill_no.push(txtBox3);
				  name_and_address_of_vender.push(txtBox4);
				  commodity.push(txtBox5);
				  amount.push(txtBox6);
				 


				}
				
				
	  var table = document.getElementById('dataTable1');
      var rowCount = table.rows.length;
		
	    
		var sr_number = new Array();
		var date_of_purchase = new Array();
		var bill_number = new Array();
		var name_and_address_of_vender_purchase = new Array();
		var rc_no = new Array();
		var commodity_purchase = new Array();
		var amount_purchase = new Array();
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				var txtBox7 = row.cells[7].childNodes[0].value;
				
				
	  
	  			  sr_number.push(txtBox1);
	              date_of_purchase.push(txtBox2);
				  bill_number.push(txtBox3);
				  name_and_address_of_vender_purchase.push(txtBox4);
				  rc_no.push(txtBox5);
				  commodity_purchase.push(txtBox6);
				  amount_purchase.push(txtBox7);
				 


				}
				
				
				
		var comosition= '';
        for (var i=0; i < document.frm_vat_cst_registration.rdb_comosition.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rdb_comosition[i].checked)
     		 {
       			 comosition = document.frm_vat_cst_registration.rdb_comosition[i].value;
     		 }
   		}	
	
	 var comosition_payble = $("#txt_comosition_payble").val();
       var chnage_in_constitution = '';
   			if (document.frm_vat_cst_registration.chk_chnage_in_constitution.checked == true)
     		 {
       			 chnage_in_constitution = document.frm_vat_cst_registration.chk_chnage_in_constitution.value;
     		 }
			
			 
	 var cmb_chnage_in_constitution = $("#txt_chnage_in_constitution").val();		 
	 
	 var part_transfer_of_business = '';
   			if (document.frm_vat_cst_registration.chk_part_transfer_of_business.checked == true)
     		 {
       			 part_transfer_of_business = document.frm_vat_cst_registration.chk_part_transfer_of_business.value;
     		 }
			 
	var cmb_part_transfer_of_business = $("#txt_part_transfer_of_business").val();	
	
	var full_transfer_of_business = '';
   			if (document.frm_vat_cst_registration.chk_full_transfer_of_business.checked == true)
     		 {
       			 full_transfer_of_business = document.frm_vat_cst_registration.chk_full_transfer_of_business.value;
     		 }
	
	var cmb_full_transfer_of_business = $("#txt_full_transfer_of_business").val();
	
	
	var voluntary_registration = '';
   			if (document.frm_vat_cst_registration.chk_voluntary_registration.checked == true)
     		 {
       			 voluntary_registration = document.frm_vat_cst_registration.chk_voluntary_registration.value;
     		 }
	
	var name_of_introducing_dealer = $("#txt_name_of_introducing_dealer").val();
	var tin_of_introducing_dealer_under_act = $("#txt_tin_of_introducing_dealer_under_act").val();
	var date_of_effect_which = $("#txt_date_of_effect_which").val();
	var exceeding_turnover_limit = $("#txt_exceeding_turnover_limit").val();
	
	var main_nature = $("#txt_main_nature").val();
	//var sub_nature = $("#txt_sub_nature").val();
	var part_nature = $("#txt_part_nature").val();
	//var part_sub_nature = $("#txt_part_sub_nature").val();
	
	var owner_no_objection_certificate_business_place = '';	
   	if (document.frm_vat_cst_registration.chk_owner_no_objection_certificate_business_place.checked == true)
     	{
       	owner_no_objection_certificate_business_place = document.frm_vat_cst_registration.chk_owner_no_objection_certificate_business_place.value;
     	}
		
	var owner_no_objection_certificate_address_place = '';	
   	if (document.frm_vat_cst_registration.chk_owner_no_objection_certificate_address_place.checked == true)
     	{
       	owner_no_objection_certificate_address_place = document.frm_vat_cst_registration.chk_owner_no_objection_certificate_address_place.value;
     	}	
	
	var chnage_in_constitution_with_effect_from = $("#txt_chnage_in_constitution_with_effect_from").val();
	var chnage_in_constitution_rc_no = $("#txt_chnage_in_constitution_rc_no").val();
	
	var part_transfer_of_business_tin = $("#txt_part_transfer_of_business_tin").val();
	var part_transfer_of_business_with_effect_from = $("#txt_part_transfer_of_business_with_effect_from").val();
	
	var full_transfer_of_business_with_effect = $("#txt_full_transfer_of_business_with_effect").val();
	var full_transfer_of_business_tin = $("#txt_full_transfer_of_business_tin").val();
	
$.post('../controller/update_vat_cst_registration.php', {vct_no:vct_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,penalty:penalty,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,passport_owned_b:passport_owned_b,driving_license_owned_b:driving_license_owned_b,other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,electricity_bill_owned_r:electricity_bill_owned_r,muncipal_tax_reciept_owned_r:muncipal_tax_reciept_owned_r,passport_owned_r:passport_owned_r,driving_license_owned_r:driving_license_owned_r,election_card_owned_r:election_card_owned_r,other_owned_r:other_owned_r,txt_other_owned_r:txt_other_owned_r,electricity_bill_rented_r:electricity_bill_rented_r,muncipal_tax_reciept_rented_r:muncipal_tax_reciept_rented_r,certificate_rented_r:certificate_rented_r,other_rented_r:other_rented_r,txt_other_rented_r:txt_other_rented_r,date_of_commencement:date_of_commencement,estimated_charges:estimated_charges,shop_act_license:shop_act_license,grampanchayat_noc:grampanchayat_noc,pan:pan,pan_number:pan_number,pan_of_premisis:pan_of_premisis,premisis_pan_number:premisis_pan_number,additional_place_of_business:additional_place_of_business,place_name:place_name,name_of_bank:name_of_bank,branch:branch,account_number:account_number,micr_code:micr_code,type_of_registration:type_of_registration,exceeding_turnover:exceeding_turnover,sale_purchase_bill:sale_purchase_bill,photo:photo,partnership_deed:partnership_deed,memorandum_and_articles_of_association:memorandum_and_articles_of_association,profession_tax_no:profession_tax_no,prepared_by:prepared_by,work_done_by:work_done_by,type_of_constitution:type_of_constitution,status_of_signatory:status_of_signatory,'sr_no[]':sr_no,'date_of_sale[]':date_of_sale,'bill_no[]':bill_no,'name_and_address_of_vender[]':name_and_address_of_vender,'commodity[]':commodity,'amount[]':amount,'sr_number[]':sr_number,'date_of_purchase[]':date_of_purchase,'bill_number[]':bill_number,'name_and_address_of_vender_purchase[]':name_and_address_of_vender_purchase,'rc_no[]':rc_no,'commodity_purchase[]':commodity_purchase,'amount_purchase[]':amount_purchase,comosition:comosition,comosition_payble:comosition_payble,chnage_in_constitution:chnage_in_constitution,cmb_chnage_in_constitution:cmb_chnage_in_constitution,part_transfer_of_business:part_transfer_of_business,cmb_part_transfer_of_business:cmb_part_transfer_of_business,full_transfer_of_business:full_transfer_of_business,cmb_full_transfer_of_business:cmb_full_transfer_of_business,voluntary_registration:voluntary_registration,name_of_introducing_dealer:name_of_introducing_dealer,tin_of_introducing_dealer_under_act:tin_of_introducing_dealer_under_act,date_of_effect_which:date_of_effect_which,exceeding_turnover_limit:exceeding_turnover_limit,main_nature:main_nature,part_nature:part_nature,owner_no_objection_certificate_business_place:owner_no_objection_certificate_business_place,owner_no_objection_certificate_address_place:owner_no_objection_certificate_address_place,chnage_in_constitution_with_effect_from:chnage_in_constitution_with_effect_from,chnage_in_constitution_rc_no:chnage_in_constitution_rc_no,part_transfer_of_business_tin:part_transfer_of_business_tin,part_transfer_of_business_with_effect_from:part_transfer_of_business_with_effect_from,full_transfer_of_business_with_effect:full_transfer_of_business_with_effect,full_transfer_of_business_tin:full_transfer_of_business_tin}, 
function(data){
$('#error').text(data);
});
}
///////////////////////////////////////////Validation for Add vat cst address change ////////////////
function validate_vat_cst_address_change()
{

	  var a = document.getElementById("txt_vcac_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_old_address_of_business_place1").value;
  	  var h = document.getElementById("txt_old_city").value;
	  var i = document.getElementById("txt_old_pincode").value;
	  var j = document.getElementById("txt_old_state").value;
	  var k = document.getElementById("txt_new_address_of_business_place1").value;
	  var l = document.getElementById("txt_new_city").value;
	  var m = document.getElementById("txt_new_pincode").value;
	  var n = document.getElementById("txt_new_state").value;	  
      
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	  
	  var btn = document.getElementById("btn_vat_cst_address_change");
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!=''&& h!=''&& i!=''&& j!=''&& k!=''&& l!=''&& m!=''&& n!='')
	  { 
	    var constitution = '';
		for (var i=0; i < document.frm_vat_cst_address_change.rd_constitution.length; i++)
  		 {
   			if (document.frm_vat_cst_address_change.rd_constitution[i].checked)
     		 {
				constitution = document.frm_vat_cst_address_change.rd_constitution[i].value;
     		 }
   		}

	    btn.disabled = true;
		//btn_creat_task.style.display ='block' ;
	    //bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}
///////////////////////////////////////////code for add vat cst address chanage/////////////////////////////
function add_vat_cst_address_change()
{
    if(validate_generic_remark_compulsory()==false)
        {return false ;}
	validate_vat_cst_address_change();
	var vcac_no = $("#txt_vcac_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var constitution= '';
        for (var i=0; i < document.frm_vat_cst_address_change.rd_constitution.length; i++)
  		 {
   			if (document.frm_vat_cst_address_change.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_vat_cst_address_change.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var old_address_of_business_place1 = $("#txt_old_address_of_business_place1").val();
	var old_address_of_business_place2 = $("#txt_old_address_of_business_place2").val();
	var old_address_of_business_place3 = $("#txt_old_address_of_business_place3").val();
	var old_address_of_business_place4 = $("#txt_old_address_of_business_place4").val();
	var old_city = $("#txt_old_city").val();
	var old_pincode = $("#txt_old_pincode").val();	
	var old_state = $("#txt_old_state").val();
	
	var new_address_of_business_place1 = $("#txt_new_address_of_business_place1").val();
	var new_address_of_business_place2 = $("#txt_new_address_of_business_place2").val();
	var new_address_of_business_place3 = $("#txt_new_address_of_business_place3").val();
	var new_address_of_business_place4 = $("#txt_new_address_of_business_place4").val();
	var new_city = $("#txt_new_city").val();
	var new_pincode = $("#txt_new_pincode").val();	
	var new_state = $("#txt_new_state").val();
	
	var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_financial_year").val();
	var cust_code = $("#txt_cust_code").val();
	var vat_tin = $("#txt_vat_tin").val();
	var amount_recived = $("#txt_amount_recived").val();
	var balance_amount = $("#txt_balance_amount").val();
	var remaining_amount = $("#txt_remaining_amount").val();
	
	var shop_act_lic= '';
        for (var i=0; i < document.frm_vat_cst_address_change.rdb_shop_act_lic.length; i++)
  		 {
   			if (document.frm_vat_cst_address_change.rdb_shop_act_lic[i].checked)
     		 {
       			 shop_act_lic = document.frm_vat_cst_address_change.rdb_shop_act_lic[i].value;
     		 }
   		}
	
 	var electricity_bill_owned_b = '';
   			if (document.frm_vat_cst_address_change.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_vat_cst_address_change.electricity_bill_owned_b.value;
     		 }
   	var muncipal_tax_reciept_owned_b = '';
   			if (document.frm_vat_cst_address_change.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_vat_cst_address_change.muncipal_tax_reciept_owned_b.value;
     		 }
			 
			 
		var noc = '';
   			if (document.frm_vat_cst_address_change.chk_noc.checked == true)
     		 {
       			 noc = document.frm_vat_cst_address_change.chk_noc.value;
     		 }		 
			 
	var other_owned_b = '';
		
   			if (document.frm_vat_cst_address_change.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_vat_cst_address_change.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();
	
	var electricity_bill_rented_b = '';
   			if (document.frm_vat_cst_address_change.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_vat_cst_address_change.electricity_bill_rented_b.value;
     		 }				 
	var muncipal_tax_reciept_rented_b = '';
   			if (document.frm_vat_cst_address_change.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_vat_cst_address_change.muncipal_tax_reciept_rented_b.value;
     		 }				 
	var certificate_rented_b = '';
   			if (document.frm_vat_cst_address_change.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_vat_cst_address_change.certificate_rented_b.value;
     		 }	
	var other_rented_b = '';
		
   			if (document.frm_vat_cst_address_change.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_vat_cst_address_change.other_rented_b.value;
     		 }	
			 
	var txt_other_rented_b = $("#txt_other_rented_b").val();
	var pan= '';
        for (var i=0; i < document.frm_vat_cst_address_change.rd_pan.length; i++)
  		 {
   			if (document.frm_vat_cst_address_change.rd_pan[i].checked)
     		 {
       			 pan = document.frm_vat_cst_address_change.rd_pan[i].value;
     		 }
   		}
	var pan_number = $("#txt_pan_number").val();
	var shop_act_license= '';
        for (var i=0; i < document.frm_vat_cst_address_change.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_vat_cst_address_change.rd_shop_act_license[i].checked)
     		 {
       			 shop_act_license = document.frm_vat_cst_address_change.rd_shop_act_license[i].value;
     		 }
   		}	
	var letter = '';
        for (var i=0; i < document.frm_vat_cst_address_change.rd_letter .length; i++)
  		 {
   			if (document.frm_vat_cst_address_change.rd_letter [i].checked)
     		 {
       			 letter  = document.frm_vat_cst_address_change.rd_letter [i].value;
     		 }
   		}
	var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();

$.post('../controller/add_vat_cst_address_change.php',{vcac_no:vcac_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,old_address_of_business_place1:old_address_of_business_place1,old_address_of_business_place2:old_address_of_business_place2,old_address_of_business_place3:old_address_of_business_place3,old_address_of_business_place4:old_address_of_business_place4,old_city:old_city,old_pincode:old_pincode,old_state:old_state,new_address_of_business_place1:new_address_of_business_place1,new_address_of_business_place2:new_address_of_business_place2,new_address_of_business_place3:new_address_of_business_place3,new_address_of_business_place4:new_address_of_business_place4,new_city:new_city,new_pincode:new_pincode,new_state:new_state,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,
other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,pan:pan,pan_number:pan_number,shop_act_license:shop_act_license,letter:letter,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code,vat_tin:vat_tin,amount_recived:amount_recived,balance_amount:balance_amount,remaining_amount:remaining_amount,shop_act_lic:shop_act_lic,noc:noc}, 
function(data){
$('#error').text(data);
});
}
//////////////////////////////////////////////////////////Validate update vat cst address chnage////////////////////////////////////////////
function button_enable_vat_cst_address_change()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_vat_cst_address_change');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
//////////////////////////////Code For Update vat cst address change /////////////////////////////////
function update_vat_cst_address_change()
{
	if(validate_generic_remark_compulsory()==false)
        {return false ;}
    button_enable_vat_cst_address_change();
	var vcac_no = $("#txt_vcac_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var constitution= '';
        for (var i=0; i < document.frm_vat_cst_address_change.rd_constitution.length; i++)
  		 {
   			if (document.frm_vat_cst_address_change.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_vat_cst_address_change.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var old_address_of_business_place1 = $("#txt_old_address_of_business_place1").val();
	var old_address_of_business_place2 = $("#txt_old_address_of_business_place2").val();
	var old_address_of_business_place3 = $("#txt_old_address_of_business_place3").val();
	var old_address_of_business_place4 = $("#txt_old_address_of_business_place4").val();
	var old_city = $("#txt_old_city").val();
	var old_pincode = $("#txt_old_pincode").val();	
	var old_state = $("#txt_old_state").val();
	
	var new_address_of_business_place1 = $("#txt_new_address_of_business_place1").val();
	var new_address_of_business_place2 = $("#txt_new_address_of_business_place2").val();
	var new_address_of_business_place3 = $("#txt_new_address_of_business_place3").val();
	var new_address_of_business_place4 = $("#txt_new_address_of_business_place4").val();
	var new_city = $("#txt_new_city").val();
	var new_pincode = $("#txt_new_pincode").val();	
	var new_state = $("#txt_new_state").val();
	
	var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_financial_year").val();
	var cust_code = $("#txt_cust_code").val();
	var vat_tin = $("#txt_vat_tin").val();
	var amount_recived = $("#txt_amount_recived").val();
	var balance_amount = $("#txt_balance_amount").val();
	var remaining_amount = $("#txt_remaining_amount").val();
	
	var shop_act_lic= '';
        for (var i=0; i < document.frm_vat_cst_address_change.rdb_shop_act_lic.length; i++)
  		 {
   			if (document.frm_vat_cst_address_change.rdb_shop_act_lic[i].checked)
     		 {
       			 shop_act_lic = document.frm_vat_cst_address_change.rdb_shop_act_lic[i].value;
     		 }
   		}
		
 	var electricity_bill_owned_b = '';
   			if (document.frm_vat_cst_address_change.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_vat_cst_address_change.electricity_bill_owned_b.value;
     		 }
   	var muncipal_tax_reciept_owned_b = '';
   			if (document.frm_vat_cst_address_change.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_vat_cst_address_change.muncipal_tax_reciept_owned_b.value;
     		 }
			 
	var noc = '';
   			if (document.frm_vat_cst_address_change.chk_noc.checked == true)
     		 {
       			 noc = document.frm_vat_cst_address_change.chk_noc.value;
     		 }				 
			 
	var other_owned_b = '';
		
   			if (document.frm_vat_cst_address_change.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_vat_cst_address_change.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val(); 
	
	var electricity_bill_rented_b = '';
   			if (document.frm_vat_cst_address_change.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_vat_cst_address_change.electricity_bill_rented_b.value;
     		 }				 
	var muncipal_tax_reciept_rented_b = '';
   			if (document.frm_vat_cst_address_change.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_vat_cst_address_change.muncipal_tax_reciept_rented_b.value;
     		 }				 
	var certificate_rented_b = '';
   			if (document.frm_vat_cst_address_change.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_vat_cst_address_change.certificate_rented_b.value;
     		 }	
	
	var other_rented_b = '';
		
   			if (document.frm_vat_cst_address_change.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_vat_cst_address_change.other_rented_b.value;
     		 }	
			 
	var txt_other_rented_b = $("#txt_other_rented_b").val();
	
	
	var pan= '';
        for (var i=0; i < document.frm_vat_cst_address_change.rd_pan.length; i++)
  		 {
   			if (document.frm_vat_cst_address_change.rd_pan[i].checked)
     		 {
       			 pan = document.frm_vat_cst_address_change.rd_pan[i].value;
     		 }
   		}
		
	var pan_number = $("#txt_pan_number").val();
	var shop_act_license= '';
        for (var i=0; i < document.frm_vat_cst_address_change.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_vat_cst_address_change.rd_shop_act_license[i].checked)
     		 {
       			 shop_act_license = document.frm_vat_cst_address_change.rd_shop_act_license[i].value;
     		 }
   		}	
	var letter = '';
        for (var i=0; i < document.frm_vat_cst_address_change.rd_letter .length; i++)
  		 {
   			if (document.frm_vat_cst_address_change.rd_letter [i].checked)
     		 {
       			 letter  = document.frm_vat_cst_address_change.rd_letter [i].value;
     		 }
   		}
	var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();

$.post('../controller/update_vat_cst_address_change.php',{vcac_no:vcac_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,old_address_of_business_place1:old_address_of_business_place1,old_address_of_business_place2:old_address_of_business_place2,old_address_of_business_place3:old_address_of_business_place3,old_address_of_business_place4:old_address_of_business_place4,old_city:old_city,old_pincode:old_pincode,old_state:old_state,new_address_of_business_place1:new_address_of_business_place1,new_address_of_business_place2:new_address_of_business_place2,new_address_of_business_place3:new_address_of_business_place3,new_address_of_business_place4:new_address_of_business_place4,new_city:new_city,new_pincode:new_pincode,new_state:new_state,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,
other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,pan:pan,pan_number:pan_number,shop_act_license:shop_act_license,letter:letter,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code,vat_tin:vat_tin,amount_recived:amount_recived,balance_amount:balance_amount,remaining_amount:remaining_amount,shop_act_lic:shop_act_lic,noc:noc}, 
function(data){
$('#error').text(data);
});
}
///////////////////////////////////////////Validation for vat cst cancellation//////////////////////////////
function validate_vat_cst_cancellation()
{

      var a = document.getElementById("txt_vcc_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;

	  var f = document.getElementById("txt_name_of_authorized_signatory").value;

	  var g = document.getElementById("txt_address_firm1").value;
	  var btn = document.getElementById("btn_vat_cst_cancellation");

	  var btn_creat_task = document.getElementById('bt_create_task');

	  var bt_save = document.getElementById('bt_save');

var radio_constitution  = '';
		for (var i=0; i < document.frm_vat_cst_cancellation.rd_constitution.length; i++)
  		 {
   			if (document.frm_vat_cst_cancellation.rd_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_vat_cst_cancellation.rd_constitution[i].value;
     		 }
   		}	
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='' && radio_constitution!='')
	  { 
	   
	  // btn_creat_task.style.display ='block' ;
	   //bt_save.style.display ='none';

		btn.disabled = true;
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}

//////////////////////////////////////Code For Add vat cst cancellation////////////////////////////////////
function add_vat_cst_cancellation(){

    if(validate_generic_remark_compulsory()==false)
        {return false ;}
	validate_vat_cst_cancellation();

    var vcc_no = $("#txt_vcc_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_firm = $("#txt_name_of_the_firm").val();

	 var radio_constitution = '';
		for (var i=0; i < document.frm_vat_cst_cancellation.rd_constitution.length; i++)
  		 {
   			if (document.frm_vat_cst_cancellation.rd_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_vat_cst_cancellation.rd_constitution[i].value;
     		 }
   		}	
	
			 		 
	var name_authorised_signatory = $("#txt_name_of_authorized_signatory").val();
	
	var address_firm1 = $("#txt_address_firm1").val();
	var address_firm2 = $("#txt_address_firm2").val();
	var address_firm3 = $("#txt_address_firm3").val();
	var address_firm4 = $("#txt_address_firm4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	
	var letterhead_stamp = '';
		for (var i=0; i < document.frm_vat_cst_cancellation.rd_letterhead_stamp.length; i++)
  		 {
   			if (document.frm_vat_cst_cancellation.rd_letterhead_stamp[i].checked)
     		 {
       			 letterhead_stamp = document.frm_vat_cst_cancellation.rd_letterhead_stamp[i].value;
     		 }
   		}
	
	var cancellation_shop_license = '';
		for (var i=0; i < document.frm_vat_cst_cancellation.rd_cancellation_shop_license.length; i++)
  		 {
   			if (document.frm_vat_cst_cancellation.rd_cancellation_shop_license[i].checked)
     		 {
       			 cancellation_shop_license = document.frm_vat_cst_cancellation.rd_cancellation_shop_license[i].value;
     		 }
   		}	
	var original_vat_cst_certi = '';
		for (var i=0; i < document.frm_vat_cst_cancellation.rd_original_vat_cst_certi.length; i++)
  		 {
   			if (document.frm_vat_cst_cancellation.rd_original_vat_cst_certi[i].checked)
     		 {
       			 original_vat_cst_certi = document.frm_vat_cst_cancellation.rd_original_vat_cst_certi[i].value;
     		 }
   		}	
	var diss_partnership_firm = '';
		for (var i=0; i < document.frm_vat_cst_cancellation.rd_diss_partnership_firm.length; i++)
  		 {
   			if (document.frm_vat_cst_cancellation.rd_diss_partnership_firm[i].checked)
     		 {
       			 diss_partnership_firm = document.frm_vat_cst_cancellation.rd_diss_partnership_firm[i].value;
     		 }
   		}	
	var last_return_challan = '';
		for (var i=0; i < document.frm_vat_cst_cancellation.rd_last_return_challan.length; i++)
  		 {
   			if (document.frm_vat_cst_cancellation.rd_last_return_challan[i].checked)
     		 {
       			 last_return_challan = document.frm_vat_cst_cancellation.rd_last_return_challan[i].value;
     		 }
   		}	
	var form103 = '';
		for (var i=0; i < document.frm_vat_cst_cancellation.rd_form103.length; i++)
  		 {
   			if (document.frm_vat_cst_cancellation.rd_form103[i].checked)
     		 {
       			 form103 = document.frm_vat_cst_cancellation.rd_form103[i].value;
     		 }
   		}	
	
   	var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var pan_no = $("#txt_pan_no").val();
	var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();

$.post('../controller/add_vat_cst_cancellation.php', {
vcc_no:vcc_no,date:date,token_no:token_no,name_firm:name_firm,radio_constitution:radio_constitution,name_authorised_signatory:name_authorised_signatory,address_firm1:address_firm1,address_firm2:address_firm2,address_firm3:address_firm3,address_firm4:address_firm4,city:city,state:state,pincode:pincode,letterhead_stamp:letterhead_stamp,cancellation_shop_license:cancellation_shop_license,original_vat_cst_certi:original_vat_cst_certi,diss_partnership_firm:diss_partnership_firm,last_return_challan:last_return_challan,form103:form103,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by,pan_no:pan_no,cust_code:cust_code,year:year}, 
function(data){
$('#error').text(data);
});
	
}
////////////////////////////////////////Validation for Update vat cst canellation//////////////////////////////////
function button_enable_vat_cst_cancellation()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_vat_cst_cancellation');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
///////////////////////////////////////////Code for Update Vat Cst cancellation////////////////////////////////////////
function update_vat_cst_cancellation(){
	
	if(validate_generic_remark_compulsory()==false)
        {return false ;}
		
	button_enable_vat_cst_cancellation();	
	
    var vcc_no = $("#txt_vcc_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_firm = $("#txt_name_firm").val();
	
	 var radio_constitution = '';
		for (var i=0; i < document.frm_update_vat_cst_cancellation.rd_constitution.length; i++)
  		 {
   			if (document.frm_update_vat_cst_cancellation.rd_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_update_vat_cst_cancellation.rd_constitution[i].value;
     		 }
   		}
		
	var name_authorised_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	
	var letterhead_stamp = '';
		for (var i=0; i < document.frm_update_vat_cst_cancellation.rd_letterhead_stamp.length; i++)
  		 {
   			if (document.frm_update_vat_cst_cancellation.rd_letterhead_stamp[i].checked)
     		 {
       			 letterhead_stamp = document.frm_update_vat_cst_cancellation.rd_letterhead_stamp[i].value;
     		 }
   		}
	var cancellation_shop_license = '';
		for (var i=0; i < document.frm_update_vat_cst_cancellation.rd_cancellation_shop_license.length; i++)
  		 {
   			if (document.frm_update_vat_cst_cancellation.rd_cancellation_shop_license[i].checked)
     		 {
       			 cancellation_shop_license = document.frm_update_vat_cst_cancellation.rd_cancellation_shop_license[i].value;
     		 }
   		}
	var original_vat_cst_certi = '';
		for (var i=0; i < document.frm_update_vat_cst_cancellation.rd_original_vat_cst_certi.length; i++)
  		 {
   			if (document.frm_update_vat_cst_cancellation.rd_original_vat_cst_certi[i].checked)
     		 {
       			 original_vat_cst_certi = document.frm_update_vat_cst_cancellation.rd_original_vat_cst_certi[i].value;
     		 }
   		}	
	var diss_partnership_firm = '';
		for (var i=0; i < document.frm_update_vat_cst_cancellation.rd_diss_partnership_firm.length; i++)
  		 {
   			if (document.frm_update_vat_cst_cancellation.rd_diss_partnership_firm[i].checked)
     		 {
       			 diss_partnership_firm = document.frm_update_vat_cst_cancellation.rd_diss_partnership_firm[i].value;
     		 }
   		}	
	var last_return_challan = '';
		for (var i=0; i < document.frm_update_vat_cst_cancellation.rd_last_return_challan.length; i++)
  		 {
   			if (document.frm_update_vat_cst_cancellation.rd_last_return_challan[i].checked)
     		 {
       			 last_return_challan = document.frm_update_vat_cst_cancellation.rd_last_return_challan[i].value;
     		 }
   		}	
	var form103 = '';
		for (var i=0; i < document.frm_update_vat_cst_cancellation.rd_form103.length; i++)
  		 {
   			if (document.frm_update_vat_cst_cancellation.rd_form103[i].checked)
     		 {
       			 form103 = document.frm_update_vat_cst_cancellation.rd_form103[i].value;
     		 }
   		}	
	
	var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
$.post('../controller/update_vat_cst_cancellation.php', {
vcc_no:vcc_no,date:date,token_no:token_no,name_firm:name_firm,radio_constitution:radio_constitution,name_authorised_signatory:name_authorised_signatory,address_of_business_place1:address_of_business_place1, address_of_business_place2:address_of_business_place2, address_of_business_place3:address_of_business_place3, address_of_business_place4:address_of_business_place4, city:city, state:state, pincode:pincode,letterhead_stamp:letterhead_stamp,cancellation_shop_license:cancellation_shop_license,original_vat_cst_certi:original_vat_cst_certi,diss_partnership_firm:diss_partnership_firm,last_return_challan:last_return_challan,form103:form103,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});	
}
//////////////////////////////////////////////Validation for add Vat cst clearance certificate/////////////////////////////////
function validate_vat_cst_clearence_certificate()
{
	  
	  var a = document.getElementById("txt_vccc_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var btn = document.getElementById("btn_vat_cst_clearence_certificate");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');

		var constitution = '';
		for (var i=0; i < document.frm_vat_cst_clearence_certificate.rd_constitution.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rd_constitution[i].checked)
     		 {
				constitution = document.frm_vat_cst_clearence_certificate.rd_constitution[i].value;
     		 }
   		}
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && constitution!='')
	  { 
	    
       btn.disabled = true;
	  // btn_creat_task.style.display ='block' ;
	  // bt_save.style.display ='none';
		
	  }
	  else
	  {

	    btn.disabled = false;
	  }
}

/////////////////////////////////////////Code For add vat cst clearance certificate///////////////////////
function add_vat_cst_clearence_certificate()
{
	
    if(validate_generic_remark_compulsory()==false)
        {return false ;}
		
	validate_vat_cst_clearence_certificate();
	var vccc_no = $("#txt_vccc_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var constitution= '';
        for (var i=0; i < document.frm_vat_cst_clearence_certificate.rd_constitution.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_vat_cst_clearence_certificate.rd_constitution[i].value;
     		 }
   		}
		
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var period_clearance_certi_start = $("#txt_period_clearance_certi_start").val();
	var period_clearance_certi_end = $("#txt_period_clearance_certi_end").val();
	
	var vat_cst_return_challan= '';
        for (var i=0; i < document.frm_vat_cst_clearence_certificate.rd_vat_cst_return_challan.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rd_vat_cst_return_challan[i].checked)
     		 {
       			 vat_cst_return_challan = document.frm_vat_cst_clearence_certificate.rd_vat_cst_return_challan[i].value;
     		 }
   		}
	var vat_paid_challan= '';
        for (var i=0; i < document.frm_vat_cst_clearence_certificate.rd_vat_paid_challan.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rd_vat_paid_challan[i].checked)
     		 {
       			 vat_paid_challan = document.frm_vat_cst_clearence_certificate.rd_vat_paid_challan[i].value;
     		 }
   		}
	var profession_tax_challan= '';
        for (var i=0; i < document.frm_vat_cst_clearence_certificate.rd_profession_tax_challan.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rd_profession_tax_challan[i].checked)
     		 {
       			 profession_tax_challan = document.frm_vat_cst_clearence_certificate.rd_profession_tax_challan[i].value;
     		 }
   		}
	var vast_clearance_certificate= '';
        for (var i=0; i < document.frm_vat_cst_clearence_certificate.rd_vast_clearance_certificate.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rd_vast_clearance_certificate[i].checked)
     		 {
       			 vast_clearance_certificate = document.frm_vat_cst_clearence_certificate.rd_vast_clearance_certificate[i].value;
     		 }
   		}
	var txt_vast_clearance_certificate = $("#txt_vast_clearance_certificate").val();
    var estimated_charges = $("#txt_estimated_charges").val();	
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_finacial_year").val();
	var cust_code = $("#txt_client_code").val();
	
	var amount_recived = $("#txt_amount_recived").val();
	var balance_amount = $("#txt_balance_amount").val();
	var remaining_amount = $("#txt_remaining_amount").val();
	
	var fess= '';
        for (var i=0; i < document.frm_vat_cst_clearence_certificate.rdb_fess.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rdb_fess[i].checked)
     		 {
       			 fess = document.frm_vat_cst_clearence_certificate.rdb_fess[i].value;
     		 }
   		}
	
$.post('../controller/add_vat_cst_clearence_certificate.php', {vccc_no:vccc_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,period_clearance_certi_start:period_clearance_certi_start,period_clearance_certi_end:period_clearance_certi_end,vat_cst_return_challan:vat_cst_return_challan,vat_paid_challan:vat_paid_challan,profession_tax_challan:profession_tax_challan,vast_clearance_certificate:vast_clearance_certificate,txt_vast_clearance_certificate:txt_vast_clearance_certificate,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code,amount_recived:amount_recived,balance_amount:balance_amount,remaining_amount:remaining_amount,fess:fess}, 
function(data){
$('#error').text(data);
});

}

//////////////////////////////////////////////////Validation for Update vat clearance certificate///////////////////////////////////
function button_enable_vat_cst_clearence_certificate()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_vat_cst_clearence_certificate');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
////////////////////////////////////////////Code For Update Vat clearance certificate/////////////////////////////////////
function update_vat_cst_clearence_certificate()
{
	
    if(validate_generic_remark_compulsory()==false)
        {return false ;}
    button_enable_vat_cst_clearence_certificate();
	var vccc_no = $("#txt_vccc_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var constitution= '';
        for (var i=0; i < document.frm_vat_cst_clearence_certificate.rd_constitution.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_vat_cst_clearence_certificate.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var period_clearance_certi_start = $("#txt_period_clearance_certi_start").val();
	var period_clearance_certi_end = $("#txt_period_clearance_certi_end").val();

	var vat_cst_return_challan= '';
        for (var i=0; i < document.frm_vat_cst_clearence_certificate.rd_vat_cst_return_challan.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rd_vat_cst_return_challan[i].checked)
     		 {
       			 vat_cst_return_challan = document.frm_vat_cst_clearence_certificate.rd_vat_cst_return_challan[i].value;
     		 }
   		}
	var vat_paid_challan= '';
        for (var i=0; i < document.frm_vat_cst_clearence_certificate.rd_vat_paid_challan.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rd_vat_paid_challan[i].checked)
     		 {
       			 vat_paid_challan = document.frm_vat_cst_clearence_certificate.rd_vat_paid_challan[i].value;
     		 }
   		}
		
	var profession_tax_challan= '';
        for (var i=0; i < document.frm_vat_cst_clearence_certificate.rd_profession_tax_challan.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rd_profession_tax_challan[i].checked)
     		 {
       			 profession_tax_challan = document.frm_vat_cst_clearence_certificate.rd_profession_tax_challan[i].value;
     		 }
   		}
	var vast_clearance_certificate= '';
        for (var i=0; i < document.frm_vat_cst_clearence_certificate.rd_vast_clearance_certificate.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rd_vast_clearance_certificate[i].checked)
     		 {
       			 vast_clearance_certificate = document.frm_vat_cst_clearence_certificate.rd_vast_clearance_certificate[i].value;
     		 }
   		}
	
    var txt_vast_clearance_certificate = $("#txt_vast_clearance_certificate").val();
    var estimated_charges = $("#txt_estimated_charges").val();	
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();

    var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_financial_year").val();
	var cust_code = $("#txt_cust_code").val();
	
	var amount_recived = $("#txt_amount_recived").val();
	var balance_amount = $("#txt_balance_amount").val();
	var remaining_amount = $("#txt_remaining_amount").val();
	
	var fess= '';
        for (var i=0; i < document.frm_vat_cst_clearence_certificate.rdb_fess.length; i++)
  		 {
   			if (document.frm_vat_cst_clearence_certificate.rdb_fess[i].checked)
     		 {
       			 fess = document.frm_vat_cst_clearence_certificate.rdb_fess[i].value;
     		 }
   		}

$.post('../controller/update_vat_cst_clearence_certificate.php', {vccc_no:vccc_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,period_clearance_certi_start:period_clearance_certi_start,period_clearance_certi_end:period_clearance_certi_end,vat_cst_return_challan:vat_cst_return_challan,vat_paid_challan:vat_paid_challan,profession_tax_challan:profession_tax_challan,vast_clearance_certificate:vast_clearance_certificate,txt_vast_clearance_certificate:txt_vast_clearance_certificate,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code,amount_recived:amount_recived,balance_amount:balance_amount,remaining_amount:remaining_amount,fess:fess}, 
function(data){
$('#error').text(data);
});

}
////////////////////////////////////////////////Validation for add vat assesment//////////////////////////////

function validate_vat_assessment()//in use
{
	
      var a = document.getElementById("txt_va_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_address_of_business_place1").value;
	  var btn = document.getElementById("btn_add_vat_assessment");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='')
	  { 
	   var rd_constitution= '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_add_vat_assessment.rd_constitution[i].value;
     		 }
   		}
		btn.disabled = true;
	//	btn_creat_task.style.display ='block' ;
	//    bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}
////////////////////////////////Code For Add Vat Assesment///////////////////////////////////////////
function add_vat_assessment()
{
	if(validate_generic_remark_compulsory()==false)
      {return false ;}
	  
    validate_vat_assessment();
	var va_no = $("#txt_va_no").val();

	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
		   
	var rd_constitution= '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_add_vat_assessment.rd_constitution[i].value;
     		 }
   		}
		
		
    var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var period1 = $("#txt_period1").val();
	var period2 = $("#txt_period2").val();
	
	
		
	var compute_vat_cst = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_compute_vat_cst.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_compute_vat_cst[i].checked)
     		 {
       			 compute_vat_cst = document.frm_add_vat_assessment.rd_compute_vat_cst[i].value;
     		 }
   		}	
    
	var compute_vat_cst_amount = $("#txt_compute_vat_cst_amount").val();
	
	
	var put_flag_tag_asset_purchases_sales = $("#txt_put_flag_tag_asset_purchases_sales").val();
	var estimated_charges = $("#txt_estimated_charges").val();

	var rd_are_there_any_extra_ordinary_acti= '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_are_there_any_extra_ordinary_acti.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_are_there_any_extra_ordinary_acti[i].checked)
     		 {
       			 rd_are_there_any_extra_ordinary_acti = document.frm_add_vat_assessment.rd_are_there_any_extra_ordinary_acti[i].value;
     		 }
   		}
	var are_there_any_extra_ordinary_acti_text = $("#txt_are_there_any_extra_ordinary_acti_text").val();	
	var rd_is_there_any_asset_sales= '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_is_there_any_asset_sales.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_is_there_any_asset_sales[i].checked)
     		 {
       			 rd_is_there_any_asset_sales = document.frm_add_vat_assessment.rd_is_there_any_asset_sales[i].value;
     		 }
   		}

    var is_there_any_asset_sales_text = $("#txt_is_there_any_asset_sales_text").val();
	var rd_whether_any_deposit= '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_whether_any_deposit.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_whether_any_deposit[i].checked)
     		 {
       			 rd_whether_any_deposit = document.frm_add_vat_assessment.rd_whether_any_deposit[i].value;
     		 }
   		}
		
		
	 var challan_of_rs_2500= '';
        for (var i=0; i < document.frm_add_vat_assessment.rdb_challan_of_rs_2500.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rdb_challan_of_rs_2500[i].checked)
     		 {
       			 challan_of_rs_2500 = document.frm_add_vat_assessment.rdb_challan_of_rs_2500[i].value;
     		 }
   		}	
		
		
	var rd_letter_authority_form709= '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_letter_authority_form709.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_letter_authority_form709[i].checked)
     		 {
       			 rd_letter_authority_form709 = document.frm_add_vat_assessment.rd_letter_authority_form709[i].value;
     		 }
   		}
	
		
	var rd_profession_tax_paid_challan = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_profession_tax_paid_challan.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_profession_tax_paid_challan[i].checked)
     		 {
       			 rd_profession_tax_paid_challan = document.frm_add_vat_assessment.rd_profession_tax_paid_challan[i].value;
     		 }
   		}		


    var rd_copy_balace_sheet= '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_copy_balace_sheet.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_copy_balace_sheet[i].checked)
     		 {
       			 rd_copy_balace_sheet = document.frm_add_vat_assessment.rd_copy_balace_sheet[i].value;
     		 }
   		}		

    var any_other_information = $("#txt_any_other_information").val();
	var bill_no = $("#txt_bill_no").val();
	var bill_date = $("#txt_bill_date").val();
	var amount = $("#txt_amount").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_financial_year").val();
	var cust_code = $("#txt_cust_code").val();

    var c_form = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_c_form.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_c_form[i].checked)
     		 {
       			 c_form = document.frm_add_vat_assessment.rd_c_form[i].value;
     		 }
   		}	
     
	  var h_form = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_h_form.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_h_form[i].checked)
     		 {
       			 h_form = document.frm_add_vat_assessment.rd_h_form[i].value;
     		 }
   		}
		
		
		var export_sales_bils = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_export_sales_bils.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_export_sales_bils[i].checked)
     		 {
       			 export_sales_bils = document.frm_add_vat_assessment.rd_export_sales_bils[i].value;
     		 }
   		}
	   
	   var vat_applicable = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_vat_applicable.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_vat_applicable[i].checked)
     		 {
       			 vat_applicable = document.frm_add_vat_assessment.rd_vat_applicable[i].value;
     		 }
   		}
		
		
		var vat_audit_report_submidtted = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_vat_audit_report_submidtted.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_vat_audit_report_submidtted[i].checked)
     		 {
       			 vat_audit_report_submidtted = document.frm_add_vat_assessment.rd_vat_audit_report_submidtted[i].value;
     		 }
   		}
		
		var signed_vat_audit_report = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_signed_vat_audit_report.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_signed_vat_audit_report[i].checked)
     		 {
       			 signed_vat_audit_report = document.frm_add_vat_assessment.rd_signed_vat_audit_report[i].value;
     		 }
   		}
		
		var vat_cst_returns_revised = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_vat_cst_returns_revised.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_vat_cst_returns_revised[i].checked)
     		 {
       			 vat_cst_returns_revised = document.frm_add_vat_assessment.rd_vat_cst_returns_revised[i].value;
     		 }
   		}
		
		var j1_j2_returns_revised = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_j1_j2_returns_revised.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_j1_j2_returns_revised[i].checked)
     		 {
       			 j1_j2_returns_revised = document.frm_add_vat_assessment.rd_j1_j2_returns_revised[i].value;
     		 }
   		}
		
		var vat_challans_include_tds_certificates = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_vat_challans_include_tds_certificates.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_vat_challans_include_tds_certificates[i].checked)
     		 {
       			 vat_challans_include_tds_certificates = document.frm_add_vat_assessment.rd_vat_challans_include_tds_certificates[i].value;
     		 }
   		}
		
		
		var purchase_order = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_purchase_order.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_purchase_order[i].checked)
     		 {
       			 purchase_order = document.frm_add_vat_assessment.rd_purchase_order[i].value;
     		 }
   		}
		
		
		var cancelled_cheque = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_cancelled_cheque.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_cancelled_cheque[i].checked)
     		 {
       			 cancelled_cheque = document.frm_add_vat_assessment.rd_cancelled_cheque[i].value;
     		 }
   		}
	    
		
		var suppliers_ledger_account = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_suppliers_ledger_account.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_suppliers_ledger_account[i].checked)
     		 {
       			 suppliers_ledger_account = document.frm_add_vat_assessment.rd_suppliers_ledger_account[i].value;
     		 }
   		}
		
		var payment_pending_from_client = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_payment_pending_from_client.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_payment_pending_from_client[i].checked)
     		 {
       			 payment_pending_from_client = document.frm_add_vat_assessment.rd_payment_pending_from_client[i].value;
     		 }
   		}
		
		var labour_bills = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_labour_bills.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_labour_bills[i].checked)
     		 {
       			 labour_bills = document.frm_add_vat_assessment.rd_labour_bills[i].value;
     		 }
   		}
		
		var scrap_sale = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_scrap_sale.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_scrap_sale[i].checked)
     		 {
       			 scrap_sale = document.frm_add_vat_assessment.rd_scrap_sale[i].value;
     		 }
   		}
		
		
		
		var scrap_sale_bill = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_scrap_sale_bill.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_scrap_sale_bill[i].checked)
     		 {
       			 scrap_sale_bill = document.frm_add_vat_assessment.rd_scrap_sale_bill[i].value;
     		 }
   		}
		
		var tds_on_scrap_sale = '';
        for (var i=0; i < document.frm_add_vat_assessment.rd_tds_on_scrap_sale.length; i++)
  		 {
   			if (document.frm_add_vat_assessment.rd_tds_on_scrap_sale[i].checked)
     		 {
       			 tds_on_scrap_sale = document.frm_add_vat_assessment.rd_tds_on_scrap_sale[i].value;
     		 }
   		}
	
	var balance_amount = $("#txt_balance_amount").val();
	var scrap_amount = $("#txt_scrap_amount").val();
	var tds_scrap_amount = $("#txt_tds_scrap_amount").val();
	 
	 
$.post('../controller/add_vat_assessment.php', {va_no:va_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1, address_of_business_place2:address_of_business_place2, address_of_business_place3:address_of_business_place3, address_of_business_place4:address_of_business_place4, city:city, state:state, pincode:pincode, period1:period1, period2:period2,compute_vat_cst:compute_vat_cst,compute_vat_cst_amount:compute_vat_cst_amount,put_flag_tag_asset_purchases_sales:put_flag_tag_asset_purchases_sales,estimated_charges:estimated_charges,rd_are_there_any_extra_ordinary_acti:rd_are_there_any_extra_ordinary_acti,are_there_any_extra_ordinary_acti_text:are_there_any_extra_ordinary_acti_text,rd_is_there_any_asset_sales:rd_is_there_any_asset_sales,is_there_any_asset_sales_text:is_there_any_asset_sales_text,rd_whether_any_deposit:rd_whether_any_deposit,rd_letter_authority_form709:rd_letter_authority_form709,rd_profession_tax_paid_challan:rd_profession_tax_paid_challan,rd_copy_balace_sheet:rd_copy_balace_sheet,any_other_information:any_other_information,bill_no:bill_no,bill_date:bill_date,amount:amount,prepared_by:prepared_by,work_done_by:work_done_by,challan_of_rs_2500:challan_of_rs_2500,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code,c_form:c_form,h_form:h_form,export_sales_bils:export_sales_bils,vat_applicable:vat_applicable,vat_audit_report_submidtted:vat_audit_report_submidtted,signed_vat_audit_report:signed_vat_audit_report,vat_cst_returns_revised:vat_cst_returns_revised,j1_j2_returns_revised:j1_j2_returns_revised,vat_challans_include_tds_certificates:vat_challans_include_tds_certificates,purchase_order:purchase_order,
cancelled_cheque:cancelled_cheque,suppliers_ledger_account:suppliers_ledger_account,
payment_pending_from_client:payment_pending_from_client,labour_bills:labour_bills,scrap_sale:scrap_sale,scrap_sale_bill:scrap_sale_bill,tds_on_scrap_sale:tds_on_scrap_sale,balance_amount:balance_amount,scrap_amount:scrap_amount,tds_scrap_amount:tds_scrap_amount}, 
function(data){
$('#error').text(data);
});
	
}

/////////////////////////////Validation for update Vat assesment//////////////////////////////////////
function button_enable_vat_assessment()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_vat_assessment');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
/////////////////////////////////////Code For Update Vat Assesment//////////////////////////////////////

function update_vat_assessment()
{
	if(validate_generic_remark_compulsory()==false)
      {return false ;}
   
   button_enable_vat_assessment();
	var va_no = $("#txt_va_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
		   
	var rd_constitution= '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_constitution.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_update_vat_assessment.rd_constitution[i].value;
     		 }
   		}
		
		
    var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var period1 = $("#txt_period1").val();
	var period2 = $("#txt_period2").val();

 
	var compute_vat_cst = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_compute_vat_cst.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_compute_vat_cst[i].checked)
     		 {
       			 compute_vat_cst = document.frm_update_vat_assessment.rd_compute_vat_cst[i].value;
     		 }
   		}	
    
	var compute_vat_cst_amount = $("#txt_compute_vat_cst_amount").val();


	
	var put_flag_tag_asset_purchases_sales = $("#txt_put_flag_tag_asset_purchases_sales").val();
	var estimated_charges = $("#txt_estimated_charges").val();

	var rd_are_there_any_extra_ordinary_acti= '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_are_there_any_extra_ordinary_acti.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_are_there_any_extra_ordinary_acti[i].checked)
     		 {
       			 rd_are_there_any_extra_ordinary_acti = document.frm_update_vat_assessment.rd_are_there_any_extra_ordinary_acti[i].value;
     		 }
   		}
	var are_there_any_extra_ordinary_acti_text = $("#txt_are_there_any_extra_ordinary_acti_text").val();
	
	var rd_is_there_any_asset_sales= '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_is_there_any_asset_sales.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_is_there_any_asset_sales[i].checked)
     		 {
       			 rd_is_there_any_asset_sales = document.frm_update_vat_assessment.rd_is_there_any_asset_sales[i].value;
     		 }
   		}

    var is_there_any_asset_sales_text = $("#txt_is_there_any_asset_sales_text").val();

	var rd_whether_any_deposit= '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_whether_any_deposit.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_whether_any_deposit[i].checked)
     		 {
       			 rd_whether_any_deposit = document.frm_update_vat_assessment.rd_whether_any_deposit[i].value;
     		 }
   		}
		
		
	var rd_letter_authority_form709= '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_letter_authority_form709.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_letter_authority_form709[i].checked)
     		 {
       			 rd_letter_authority_form709 = document.frm_update_vat_assessment.rd_letter_authority_form709[i].value;
     		 }
   		}
	
		
	var rd_profession_tax_paid_challan = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_profession_tax_paid_challan.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_profession_tax_paid_challan[i].checked)
     		 {
       			 rd_profession_tax_paid_challan = document.frm_update_vat_assessment.rd_profession_tax_paid_challan[i].value;
     		 }
   		}		

    var challan_of_rs_2500= '';
        for (var i=0; i < document.frm_update_vat_assessment.rdb_challan_of_rs_2500.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rdb_challan_of_rs_2500[i].checked)
     		 {
       			 challan_of_rs_2500 = document.frm_update_vat_assessment.rdb_challan_of_rs_2500[i].value;
     		 }
   		}	

    var rd_copy_balace_sheet= '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_copy_balace_sheet.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_copy_balace_sheet[i].checked)
     		 {
       			 rd_copy_balace_sheet = document.frm_update_vat_assessment.rd_copy_balace_sheet[i].value;
     		 }
   		}		

    var any_other_information = $("#txt_any_other_information").val();
	var bill_no = $("#txt_bill_no").val();
	var bill_date = $("#txt_bill_date").val();
	var amount = $("#txt_amount").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
   
    var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_financial_year").val();
	var cust_code = $("#txt_cust_code").val();
     
	  var c_form = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_c_form.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_c_form[i].checked)
     		 {
       			 c_form = document.frm_update_vat_assessment.rd_c_form[i].value;
     		 }
   		}	
     
	  var h_form = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_h_form.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_h_form[i].checked)
     		 {
       			 h_form = document.frm_update_vat_assessment.rd_h_form[i].value;
     		 }
   		}
		
		
		var export_sales_bils = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_export_sales_bils.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_export_sales_bils[i].checked)
     		 {
       			 export_sales_bils = document.frm_update_vat_assessment.rd_export_sales_bils[i].value;
     		 }
   		}
	   
	   var vat_applicable = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_vat_applicable.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_vat_applicable[i].checked)
     		 {
       			 vat_applicable = document.frm_update_vat_assessment.rd_vat_applicable[i].value;
     		 }
   		}
		
		
		var vat_audit_report_submidtted = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_vat_audit_report_submidtted.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_vat_audit_report_submidtted[i].checked)
     		 {
       			 vat_audit_report_submidtted = document.frm_update_vat_assessment.rd_vat_audit_report_submidtted[i].value;
     		 }
   		}
		
		var signed_vat_audit_report = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_signed_vat_audit_report.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_signed_vat_audit_report[i].checked)
     		 {
       			 signed_vat_audit_report = document.frm_update_vat_assessment.rd_signed_vat_audit_report[i].value;
     		 }
   		}
		
		var vat_cst_returns_revised = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_vat_cst_returns_revised.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_vat_cst_returns_revised[i].checked)
     		 {
       			 vat_cst_returns_revised = document.frm_update_vat_assessment.rd_vat_cst_returns_revised[i].value;
     		 }
   		}
		
		var j1_j2_returns_revised = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_j1_j2_returns_revised.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_j1_j2_returns_revised[i].checked)
     		 {
       			 j1_j2_returns_revised = document.frm_update_vat_assessment.rd_j1_j2_returns_revised[i].value;
     		 }
   		}
		
		var vat_challans_include_tds_certificates = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_vat_challans_include_tds_certificates.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_vat_challans_include_tds_certificates[i].checked)
     		 {
       			 vat_challans_include_tds_certificates = document.frm_update_vat_assessment.rd_vat_challans_include_tds_certificates[i].value;
     		 }
   		}
		
		
		var purchase_order = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_purchase_order.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_purchase_order[i].checked)
     		 {
       			 purchase_order = document.frm_update_vat_assessment.rd_purchase_order[i].value;
     		 }
   		}
		
		
		var cancelled_cheque = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_cancelled_cheque.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_cancelled_cheque[i].checked)
     		 {
       			 cancelled_cheque = document.frm_update_vat_assessment.rd_cancelled_cheque[i].value;
     		 }
   		}
	    
		
		var suppliers_ledger_account = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_suppliers_ledger_account.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_suppliers_ledger_account[i].checked)
     		 {
       			 suppliers_ledger_account = document.frm_update_vat_assessment.rd_suppliers_ledger_account[i].value;
     		 }
   		}
		
		var payment_pending_from_client = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_payment_pending_from_client.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_payment_pending_from_client[i].checked)
     		 {
       			 payment_pending_from_client = document.frm_update_vat_assessment.rd_payment_pending_from_client[i].value;
     		 }
   		}
		
		var labour_bills = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_labour_bills.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_labour_bills[i].checked)
     		 {
       			 labour_bills = document.frm_update_vat_assessment.rd_labour_bills[i].value;
     		 }
   		}
		
		var scrap_sale = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_scrap_sale.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_scrap_sale[i].checked)
     		 {
       			 scrap_sale = document.frm_update_vat_assessment.rd_scrap_sale[i].value;
     		 }
   		}
		
		
		
		var scrap_sale_bill = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_scrap_sale_bill.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_scrap_sale_bill[i].checked)
     		 {
       			 scrap_sale_bill = document.frm_update_vat_assessment.rd_scrap_sale_bill[i].value;
     		 }
   		}
		
		var tds_on_scrap_sale = '';
        for (var i=0; i < document.frm_update_vat_assessment.rd_tds_on_scrap_sale.length; i++)
  		 {
   			if (document.frm_update_vat_assessment.rd_tds_on_scrap_sale[i].checked)
     		 {
       			 tds_on_scrap_sale = document.frm_update_vat_assessment.rd_tds_on_scrap_sale[i].value;
     		 }
   		}
	
	var balance_amount = $("#txt_balance_amount").val();
	var scrap_amount = $("#txt_scrap_amount").val();
	var tds_scrap_amount = $("#txt_tds_scrap_amount").val(); 
	 
$.post('../controller/update_vat_assessment.php', {va_no:va_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1, address_of_business_place2:address_of_business_place2, address_of_business_place3:address_of_business_place3, address_of_business_place4:address_of_business_place4, city:city, state:state, pincode:pincode, period1:period1, period2:period2,compute_vat_cst:compute_vat_cst,compute_vat_cst_amount:compute_vat_cst_amount,put_flag_tag_asset_purchases_sales:put_flag_tag_asset_purchases_sales,estimated_charges:estimated_charges,rd_are_there_any_extra_ordinary_acti:rd_are_there_any_extra_ordinary_acti,are_there_any_extra_ordinary_acti_text:are_there_any_extra_ordinary_acti_text,rd_is_there_any_asset_sales:rd_is_there_any_asset_sales,is_there_any_asset_sales_text:is_there_any_asset_sales_text,rd_whether_any_deposit:rd_whether_any_deposit,rd_letter_authority_form709:rd_letter_authority_form709,rd_profession_tax_paid_challan:rd_profession_tax_paid_challan,rd_copy_balace_sheet:rd_copy_balace_sheet,any_other_information:any_other_information,bill_no:bill_no,bill_date:bill_date,amount:amount,prepared_by:prepared_by,work_done_by:work_done_by,challan_of_rs_2500:challan_of_rs_2500,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code,c_form:c_form,h_form:h_form,export_sales_bils:export_sales_bils,vat_applicable:vat_applicable,vat_audit_report_submidtted:vat_audit_report_submidtted,signed_vat_audit_report:signed_vat_audit_report,vat_cst_returns_revised:vat_cst_returns_revised,j1_j2_returns_revised:j1_j2_returns_revised,vat_challans_include_tds_certificates:vat_challans_include_tds_certificates,purchase_order:purchase_order,
cancelled_cheque:cancelled_cheque,suppliers_ledger_account:suppliers_ledger_account,
payment_pending_from_client:payment_pending_from_client,labour_bills:labour_bills,scrap_sale:scrap_sale,scrap_sale_bill:scrap_sale_bill,tds_on_scrap_sale:tds_on_scrap_sale,balance_amount:balance_amount,scrap_amount:scrap_amount,tds_scrap_amount:tds_scrap_amount}, 
function(data){
$('#error').text(data);
});
	
}

//////////////////////////////////Validation for C Form Register ///////////////////////////////////////////////////////////////
function validate_c_form_register()
{
	
      var a = document.getElementById("txt_cfr_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_address_of_business_place1").value;
	  
	  var btn = document.getElementById("btn_c_form_register");
     
	  var h = document.getElementById("txt_name_of_issuing_dealer").value;
	  var i = document.getElementById("txt_email_id").value;
	  
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
 
var table = document.getElementById('dataTable');
var rowCount = table.rows.length;
	
 var rd_constitution= '';
        for (var i=0; i < document.frm_add_c_form_register.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_c_form_register.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_add_c_form_register.rd_constitution[i].value;
     		 }
   		}
			
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='' && h!='' && i!=''/* && j!='' && k!=''*/ && rd_constitution!='')
	  { 
	  
		btn.disabled = true;
		//  btn_creat_task.style.display ='block' ;//add this
	   //bt_save.style.display ='none';//two line for enable button 
		
	  }
	  else
	  {
	    btn.disabled = false;
	  }
}

///////////////////////////////////////////////Code for add C Form Register /////////////////////////////////////
function add_c_form_register()
{
    if(validate_generic_remark_compulsory()==false)
      {return false ;}
   
    validate_c_form_register();
	var cfr_no = $("#txt_cfr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
		
	var rd_constitution= '';
        for (var i=0; i < document.frm_add_c_form_register.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_c_form_register.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_add_c_form_register.rd_constitution[i].value;
     		 }
   		}
		
		
    var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	
	var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_financial_year").val();
	var cust_code = $("#txt_cust_code").val();
	
	var cms_purchases_bill = $("#txt_cms_purchases_bill").val();
	
	var shown_vat_return_Not_revised_return= '';
        for (var i=0; i < document.frm_add_c_form_register.rd_shown_vat_return_Not_revised_return.length; i++)
  		 {
   			if (document.frm_add_c_form_register.rd_shown_vat_return_Not_revised_return[i].checked)
     		 {
       			 shown_vat_return_Not_revised_return = document.frm_add_c_form_register.rd_shown_vat_return_Not_revised_return[i].value;
     		 }
   		}

	var vat_challan_paid= '';
        for (var i=0; i < document.frm_add_c_form_register.rd_vat_challan_paid.length; i++)
  		 {
   			if (document.frm_add_c_form_register.rd_vat_challan_paid[i].checked)
     		 {
       			 vat_challan_paid = document.frm_add_c_form_register.rd_vat_challan_paid[i].value;
     		 }
   		}
	
    var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();


     var cfr_no_for_cms = $("#txt_cfr_no_for_cms").val();
	// validate_cms_purchase_bill()
	 var name_of_issuing_dealer = $("#txt_name_of_issuing_dealer").val();
	 var email = $("#txt_email_id").val();
	 var cst_tin = $("#txt_cst_tin").val();
	 var location_of_main_pob = $("#txt_location_of_main_pob").val();
	 var date_of_application = $("#txt_date_of_application").val();
	 var mobile_no = $("#txt_mob_no").val();
	
      var table = document.getElementById('dataTable');
      var rowCount = table.rows.length;
		
	    
		var sr_no = new Array();
		var form_type = new Array();
		var name_of_the_form_accepting_dealer = new Array();
		var cst_rc = new Array();
		var period_of_transaction_from = new Array();
		var period_of_transaction_to = new Array();
		var total_no_transaction = new Array();
		var total_value_of_transaction_including_tax = new Array();
	    var description_of_goods = new Array();
		var email_id = new Array();
		var mob_no = new Array();
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				var txtBox7 = row.cells[7].childNodes[0].value;
				var txtBox8 = row.cells[8].childNodes[0].value;
				var txtBox9 = row.cells[9].childNodes[0].value;
				var txtBox10 = row.cells[10].childNodes[0].value;
				var txtBox11 = row.cells[11].childNodes[0].value;
				
	  
	  			  sr_no.push(txtBox1);
				  form_type.push(txtBox2);
	              name_of_the_form_accepting_dealer.push(txtBox3);
				  cst_rc.push(txtBox4);
				  period_of_transaction_from.push(txtBox5);
				  period_of_transaction_to.push(txtBox6);
				  total_no_transaction.push(txtBox7);
				  total_value_of_transaction_including_tax.push(txtBox8);
				  description_of_goods.push(txtBox9);
				  email_id.push(txtBox10);
				  mob_no.push(txtBox11);


				}
   

$.post('../controller/add_c_form_register.php', {cfr_no:cfr_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pincode:pincode,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code,cms_purchases_bill:cms_purchases_bill,shown_vat_return_Not_revised_return:shown_vat_return_Not_revised_return,vat_challan_paid:vat_challan_paid,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by,cfr_no_for_cms:cfr_no_for_cms,name_of_issuing_dealer:name_of_issuing_dealer,email:email,cst_tin:cst_tin,location_of_main_pob:location_of_main_pob,date_of_application:date_of_application,mobile_no:mobile_no,'sr_no[]':sr_no,'form_type[]':form_type, 'name_of_the_form_accepting_dealer[]':name_of_the_form_accepting_dealer,'cst_rc[]':cst_rc,'period_of_transaction_from[]':period_of_transaction_from,'period_of_transaction_to[]':period_of_transaction_to,'total_no_transaction[]':total_no_transaction,'total_value_of_transaction_including_tax[]':total_value_of_transaction_including_tax,'description_of_goods[]':description_of_goods,'email_id[]':email_id,'mob_no[]':mob_no}, 
function(data){
$('#error').text(data);
});
	
	
}
///////////////////////////////////////////////////////Validation for Update C Form Register///////////////////
function button_enable_c_form_register()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_c_form_register');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
////////////////////////////////////////////Code For update C From  Register//////////////////////////////////////
function update_c_form_register()
{
	if(validate_generic_remark_compulsory()==false)
      {return false ;}
	  
	button_enable_c_form_register();
	var cfr_no = $("#txt_cfr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
		
	var rd_constitution= '';
        for (var i=0; i < document.frm_update_c_form_register.rd_constitution.length; i++)
  		 {
   			if (document.frm_update_c_form_register.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_update_c_form_register.rd_constitution[i].value;
     		 }
   		}
		
		
    var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	
	var cms_purchases_bill = $("#txt_cms_purchases_bill").val();
	
	var shown_vat_return_Not_revised_return= '';
        for (var i=0; i < document.frm_update_c_form_register.rd_shown_vat_return_Not_revised_return.length; i++)
  		 {
   			if (document.frm_update_c_form_register.rd_shown_vat_return_Not_revised_return[i].checked)
     		 {
       			 shown_vat_return_Not_revised_return = document.frm_update_c_form_register.rd_shown_vat_return_Not_revised_return[i].value;
     		 }
   		}

	var vat_challan_paid= '';
        for (var i=0; i < document.frm_update_c_form_register.rd_vat_challan_paid.length; i++)
  		 {
   			if (document.frm_update_c_form_register.rd_vat_challan_paid[i].checked)
     		 {
       			 vat_challan_paid = document.frm_update_c_form_register.rd_vat_challan_paid[i].value;
     		 }
   		}
	
		
    var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	

     var cfr_no_for_cms = $("#txt_cfr_no_for_cms").val();
	 //alert(cfr_no_for_cms);
	 var name_of_issuing_dealer = $("#txt_name_of_issuing_dealer").val();
	 var email = $("#txt_email_id").val();
	 var cst_tin = $("#txt_cst_tin").val();
	 var location_of_main_pob = $("#txt_location_of_main_pob").val();
	 var date_of_application = $("#txt_date_of_application").val();
	 var mobile_no = $("#txt_mob_no").val();
	
      var table = document.getElementById('dataTable');
      var rowCount = table.rows.length;
		
	    
		var sr_no = new Array();
		var form_type = new Array();
		var name_of_the_form_accepting_dealer = new Array();
		var cst_rc = new Array();
		var period_of_transaction_from = new Array();
		var period_of_transaction_to = new Array();
		var total_no_transaction = new Array();
		var total_value_of_transaction_including_tax = new Array();
	    var description_of_goods = new Array();
		var email_id = new Array();
		var mob_no = new Array();
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				var txtBox7 = row.cells[7].childNodes[0].value;
				var txtBox8 = row.cells[8].childNodes[0].value;
				var txtBox9 = row.cells[9].childNodes[0].value;
				var txtBox10 = row.cells[10].childNodes[0].value;
				var txtBox11 = row.cells[11].childNodes[0].value;
				
	  
	  			  sr_no.push(txtBox1);
				  form_type.push(txtBox2);
	              name_of_the_form_accepting_dealer.push(txtBox3);
				  cst_rc.push(txtBox4);
				  period_of_transaction_from.push(txtBox5);
				  period_of_transaction_to.push(txtBox6);
				  total_no_transaction.push(txtBox7);
				  total_value_of_transaction_including_tax.push(txtBox8);
				  description_of_goods.push(txtBox9);
				  email_id.push(txtBox10);
				  mob_no.push(txtBox11);


				}
               
$.post('../controller/update_c_form_register.php', {cfr_no:cfr_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pincode:pincode,cms_purchases_bill:cms_purchases_bill,shown_vat_return_Not_revised_return:shown_vat_return_Not_revised_return,vat_challan_paid:vat_challan_paid,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by,cfr_no_for_cms:cfr_no_for_cms,name_of_issuing_dealer:name_of_issuing_dealer,email:email,cst_tin:cst_tin,location_of_main_pob:location_of_main_pob,date_of_application:date_of_application,mobile_no:mobile_no,'sr_no[]':sr_no,'form_type[]':form_type, 'name_of_the_form_accepting_dealer[]':name_of_the_form_accepting_dealer,'cst_rc[]':cst_rc,'period_of_transaction_from[]':period_of_transaction_from,'period_of_transaction_to[]':period_of_transaction_to,'total_no_transaction[]':total_no_transaction,'total_value_of_transaction_including_tax[]':total_value_of_transaction_including_tax,'description_of_goods[]':description_of_goods,'email_id[]':email_id,'mob_no[]':mob_no}, 
function(data){
$('#error').text(data);
});
	
	
}
/////////////////////////////////Validation for Add Luxuery tax Registration////////////////////////////////////////////
function validate_luxury_tax_registration()
{
	var a = document.getElementById("txt_ltr_no").value;
	var b = document.getElementById("txt_date").value;
 	var c = document.getElementById("cmb_token_no").value;
    var d = document.getElementById("txt_name_of_the_firm").value;
    var e= document.getElementById("txt_name_of_authorized_signatory").value; 
	
    var btn = document.getElementById("btn_luxury_tax_registration");
	var btn_creat_task = document.getElementById('bt_create_task');
	var bt_save = document.getElementById('bt_save');
	  if(a!='' && b!='' && c!='select' && d!=''&& e!='')
	  { 
	   btn.disabled = true;
	  // btn_creat_task.style.display ='block' ;
	  // bt_save.style.display ='none';
	  
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}
//////////////////////////////Code For Add Luxuery Tax Registration////////////////////////////////////////////
function add_luxury_tax_registration()
{
	 if(validate_generic_remark_compulsory()==false)
       {return false ;}
   
    validate_luxury_tax_registration();
	var ltr_no = $("#txt_ltr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
		   
	var rd_constitution= '';
        for (var i=0; i < document.frm_add_luxury_tax_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_luxury_tax_registration.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_add_luxury_tax_registration.rd_constitution[i].value;
     		 }
   		}
		
		
    var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();
	
//code for business place
	var electricity_bill_owned_b = '';
		
   			if (document.frm_add_luxury_tax_registration.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_add_luxury_tax_registration.electricity_bill_owned_b.value;
     		 }
   		
	var muncipal_tax_reciept_owned_b = '';
		
   			if (document.frm_add_luxury_tax_registration.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_add_luxury_tax_registration.muncipal_tax_reciept_owned_b.value;
     		 }	
		
	var passport_owned_b = '';
		
   			if (document.frm_add_luxury_tax_registration.passport_owned_b.checked == true)
     		 {
       			 passport_owned_b = document.frm_add_luxury_tax_registration.passport_owned_b.value;
     		 }
   		
	var driving_license_owned_b = '';
		
   			if (document.frm_add_luxury_tax_registration.driving_license_owned_b.checked == true)
     		 {
       			 driving_license_owned_b = document.frm_add_luxury_tax_registration.driving_license_owned_b.value;
     		 }	
	
	var election_card_owned_b = '';
		
   			if (document.frm_add_luxury_tax_registration.election_card_owned_b.checked == true)
     		 {
       			 election_card_owned_b = document.frm_add_luxury_tax_registration.election_card_owned_b.value;
     		 }	
	 var other_owned_b = '';
		
   			if (document.frm_add_luxury_tax_registration.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_add_luxury_tax_registration.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();
	 
	       //if rented
	
	var electricity_bill_rented_b = '';
		
   			if (document.frm_add_luxury_tax_registration.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_add_luxury_tax_registration.electricity_bill_rented_b.value;
     		 }	
			  
	var muncipal_tax_reciept_rented_b = '';
		
   			if (document.frm_add_luxury_tax_registration.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_add_luxury_tax_registration.muncipal_tax_reciept_rented_b.value;
     		 }	
			 				
	var certificate_rented_b = '';
		
   			if (document.frm_add_luxury_tax_registration.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_add_luxury_tax_registration.certificate_rented_b.value;
     		 }
	var other_rented_b = '';
		
   			if (document.frm_add_luxury_tax_registration.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_add_luxury_tax_registration.other_rented_b.value;
     		 }	
			 
	var txt_other_rented_b = $("#txt_other_rented_b").val();
			 
			 
			 
 //code for residential address
			 
	var electricity_bill_owned_a = '';
		
   			if (document.frm_add_luxury_tax_registration.electricity_bill_owned_a.checked == true)
     		 {
       			 electricity_bill_owned_a = document.frm_add_luxury_tax_registration.electricity_bill_owned_a.value;
     		 }
   		
	var muncipal_tax_reciept_owned_a = '';
		
   			if (document.frm_add_luxury_tax_registration.muncipal_tax_reciept_owned_a.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_a = document.frm_add_luxury_tax_registration.muncipal_tax_reciept_owned_a.value;
     		 }	
		
	var passport_owned_a = '';
		
   			if (document.frm_add_luxury_tax_registration.passport_owned_a.checked == true)
     		 {
       			 passport_owned_a = document.frm_add_luxury_tax_registration.passport_owned_a.value;
     		 }
   		
	var driving_license_owned_a = '';
		
   			if (document.frm_add_luxury_tax_registration.driving_license_owned_a.checked == true)
     		 {
       			 driving_license_owned_a = document.frm_add_luxury_tax_registration.driving_license_owned_a.value;
     		 }	
	
	var election_card_owned_a = '';
		
   			if (document.frm_add_luxury_tax_registration.election_card_owned_a.checked == true)
     		 {
       			 election_card_owned_a = document.frm_add_luxury_tax_registration.election_card_owned_a.value;
     		 }	
	var other_owned_a = '';
		
   			if (document.frm_add_luxury_tax_registration.other_owned_a.checked == true)
     		 {
       			 other_owned_a = document.frm_add_luxury_tax_registration.other_owned_a.value;
     		 }	
			 
	var txt_other_owned_a = $("#txt_other_owned_a").val();
			 
	//if rented
	
	var electricity_bill_rented_a = '';
		
   			if (document.frm_add_luxury_tax_registration.electricity_bill_rented_a.checked == true)
     		 {
       			 electricity_bill_rented_a = document.frm_add_luxury_tax_registration.electricity_bill_rented_a.value;
     		 }	
			 
			 
	var muncipal_tax_reciept_rented_a = '';
		
   			if (document.frm_add_luxury_tax_registration.muncipal_tax_reciept_rented_a.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_a = document.frm_add_luxury_tax_registration.muncipal_tax_reciept_rented_a.value;
     		 }	
			 		
					
	var certificate_rented_a = '';
		
   			if (document.frm_add_luxury_tax_registration.certificate_rented_a.checked == true)
     		 {
       			 certificate_rented_a = document.frm_add_luxury_tax_registration.certificate_rented_a.value;
     		 }	

    var other_rented_a = '';
		
   			if (document.frm_add_luxury_tax_registration.other_rented_a.checked == true)
     		 {
       			 other_rented_a = document.frm_add_luxury_tax_registration.other_rented_a.value;
     		 }	
			 
	var txt_other_rented_a = $("#txt_other_rented_a").val();
	
	var date_of_commencement = $("#txt_date_of_commencement").val();
	var estimated_charges = $("#txt_estimated_charges").val();	

	var rd_shop_act_license= '';
        for (var i=0; i < document.frm_add_luxury_tax_registration.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_add_luxury_tax_registration.rd_shop_act_license[i].checked)
     		 {
       			 rd_shop_act_license = document.frm_add_luxury_tax_registration.rd_shop_act_license[i].value;
     		 }
   		}
	var rd_grampanchayat_noc= '';
        for (var i=0; i < document.frm_add_luxury_tax_registration.rd_grampanchayat_noc.length; i++)
  		 {
   			if (document.frm_add_luxury_tax_registration.rd_grampanchayat_noc[i].checked)
     		 {
       			 rd_grampanchayat_noc = document.frm_add_luxury_tax_registration.rd_grampanchayat_noc[i].value;
     		 }
   		}
		
	var rd_pan_proprietor = $("#txt_pan_proprietor").val();
	var rd_pan_premises = $("#txt_pan_premises").val();
	
	var nature_busi_lodge = $("#txt_nature_busi_lodge").val();
	var nature_busi_num_room = $("#txt_nature_busi_num_room").val();
	var nature_busi_rent_per_day = $("#txt_nature_busi_rent_per_day").val();

    var name_of_bank = $("#txt_name_of_bank").val();
	var branch = $("#txt_branch").val();
	var account_number = $("#txt_account_number").val();
	var micr_code = $("#txt_micr_code").val();
    
	var rd_photo_signatory= '';
        for (var i=0; i < document.frm_add_luxury_tax_registration.rd_photo_signatory.length; i++)
  		 {
   			if (document.frm_add_luxury_tax_registration.rd_photo_signatory[i].checked)
     		 {
       			 rd_photo_signatory = document.frm_add_luxury_tax_registration.rd_photo_signatory[i].value;
     		 }
   		}
	var rd_partnership_deed= '';
        for (var i=0; i < document.frm_add_luxury_tax_registration.rd_partnership_deed.length; i++)
  		 {
   			if (document.frm_add_luxury_tax_registration.rd_partnership_deed[i].checked)
     		 {
       			 rd_partnership_deed = document.frm_add_luxury_tax_registration.rd_partnership_deed[i].value;
     		 }
   		}
	var rd_memorandum_and_articles_of_association= '';
        for (var i=0; i < document.frm_add_luxury_tax_registration.rd_memorandum_and_articles_of_association.length; i++)
  		 {
   			if (document.frm_add_luxury_tax_registration.rd_memorandum_and_articles_of_association[i].checked)
     		 {
       			 rd_memorandum_and_articles_of_association = document.frm_add_luxury_tax_registration.rd_memorandum_and_articles_of_association[i].value;
     		 }

   		}

   	var prof_tax_num= '';
        for (var i=0; i < document.frm_add_luxury_tax_registration.rd_prof_tax_num.length; i++)
  		 {
   			if (document.frm_add_luxury_tax_registration.rd_prof_tax_num[i].checked)
     		 {
       			 prof_tax_num = document.frm_add_luxury_tax_registration.rd_prof_tax_num[i].value;
     		 }
   		}

	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
    var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();
	var pan_number = $("#txt_pan_number").val();
	
$.post('../controller/add_luxury_tax_registration.php', {ltr_no:ltr_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,passport_owned_b:passport_owned_b,driving_license_owned_b:driving_license_owned_b,election_card_owned_b:election_card_owned_b,other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,
electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,electricity_bill_owned_a:electricity_bill_owned_a,muncipal_tax_reciept_owned_a:muncipal_tax_reciept_owned_a,passport_owned_a:passport_owned_a,driving_license_owned_a:driving_license_owned_a,election_card_owned_a:election_card_owned_a,other_owned_a:other_owned_a,txt_other_owned_a:txt_other_owned_a,electricity_bill_rented_a:electricity_bill_rented_a,muncipal_tax_reciept_rented_a:muncipal_tax_reciept_rented_a,certificate_rented_a:certificate_rented_a,other_rented_a:other_rented_a,txt_other_rented_a:txt_other_rented_a,date_of_commencement:date_of_commencement,estimated_charges:estimated_charges,rd_shop_act_license:rd_shop_act_license,rd_grampanchayat_noc:rd_grampanchayat_noc,rd_pan_proprietor:rd_pan_proprietor,rd_pan_premises:rd_pan_premises,nature_busi_lodge:nature_busi_lodge,nature_busi_num_room:nature_busi_num_room,nature_busi_rent_per_day:nature_busi_rent_per_day,name_of_bank:name_of_bank,branch:branch,account_number:account_number,micr_code:micr_code,rd_photo_signatory:rd_photo_signatory,rd_partnership_deed:rd_partnership_deed,rd_memorandum_and_articles_of_association:rd_memorandum_and_articles_of_association,prof_tax_num:prof_tax_num,prepared_by:prepared_by,work_done_by:work_done_by,cust_code:cust_code,year:year,pan_number:pan_number}, 
function(data){
$('#error').text(data);
});
	
}
///////////////////////////////////////////////////////Validation for Update Luxuery tax Registration//////////////////////
function button_enable_luxury_tax_registration()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_luxury_tax_registration');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
//////////////////////////////////////////Code For update Luxuery tax Regisrtation//////////////////////////
function update_luxury_tax_registration()
{
    if(validate_generic_remark_compulsory()==false)
      {return false ;}
   button_enable_luxury_tax_registration();
   
	var ltr_no = $("#txt_ltr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
		   
	var rd_constitution= '';
        for (var i=0; i < document.frm_update_luxury_tax_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_update_luxury_tax_registration.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_update_luxury_tax_registration.rd_constitution[i].value;
     		 }
   		}
		
		
    var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();
	
//code for business place
	var electricity_bill_owned_b = '';
		
   			if (document.frm_update_luxury_tax_registration.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_update_luxury_tax_registration.electricity_bill_owned_b.value;
     		 }
   		
	var muncipal_tax_reciept_owned_b = '';
		
   			if (document.frm_update_luxury_tax_registration.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_update_luxury_tax_registration.muncipal_tax_reciept_owned_b.value;
     		 }	
		
	var passport_owned_b = '';
		
   			if (document.frm_update_luxury_tax_registration.passport_owned_b.checked == true)
     		 {
       			 passport_owned_b = document.frm_update_luxury_tax_registration.passport_owned_b.value;
     		 }
   		
	var driving_license_owned_b = '';
		
   			if (document.frm_update_luxury_tax_registration.driving_license_owned_b.checked == true)
     		 {
       			 driving_license_owned_b = document.frm_update_luxury_tax_registration.driving_license_owned_b.value;
     		 }	
	
	var election_card_owned_b = '';
		
   			if (document.frm_update_luxury_tax_registration.election_card_owned_b.checked == true)
     		 {
       			 election_card_owned_b = document.frm_update_luxury_tax_registration.election_card_owned_b.value;
     		 }
			 
    var other_owned_b = '';
		
   			if (document.frm_update_luxury_tax_registration.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_update_luxury_tax_registration.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();

			 
	       //if rented
	
	var electricity_bill_rented_b = '';
		
   			if (document.frm_update_luxury_tax_registration.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_update_luxury_tax_registration.electricity_bill_rented_b.value;
     		 }	
			  
	var muncipal_tax_reciept_rented_b = '';
		
   			if (document.frm_update_luxury_tax_registration.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_update_luxury_tax_registration.muncipal_tax_reciept_rented_b.value;
     		 }	
			 				
	var certificate_rented_b = '';
		
   			if (document.frm_update_luxury_tax_registration.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_update_luxury_tax_registration.certificate_rented_b.value;
     		 }
			 
	var other_rented_b = '';
		
   			if (document.frm_update_luxury_tax_registration.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_update_luxury_tax_registration.other_rented_b.value;
     		 }	
			 
	var txt_other_rented_b = $("#txt_other_rented_b").val();
		 
			 
 //code for residential address
			 
	var electricity_bill_owned_a = '';
		
   			if (document.frm_update_luxury_tax_registration.electricity_bill_owned_a.checked == true)
     		 {
       			 electricity_bill_owned_a = document.frm_update_luxury_tax_registration.electricity_bill_owned_a.value;
     		 }
   		
	var muncipal_tax_reciept_owned_a = '';
		
   			if (document.frm_update_luxury_tax_registration.muncipal_tax_reciept_owned_a.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_a = document.frm_update_luxury_tax_registration.muncipal_tax_reciept_owned_a.value;
     		 }	
		
	var passport_owned_a = '';
		
   			if (document.frm_update_luxury_tax_registration.passport_owned_a.checked == true)
     		 {
       			 passport_owned_a = document.frm_update_luxury_tax_registration.passport_owned_a.value;
     		 }
   		
	var driving_license_owned_a = '';
		
   			if (document.frm_update_luxury_tax_registration.driving_license_owned_a.checked == true)
     		 {
       			 driving_license_owned_a = document.frm_update_luxury_tax_registration.driving_license_owned_a.value;
     		 }	
	
	var election_card_owned_a = '';
		
   			if (document.frm_update_luxury_tax_registration.election_card_owned_a.checked == true)
     		 {
       			 election_card_owned_a = document.frm_update_luxury_tax_registration.election_card_owned_a.value;
     		 }
	var other_owned_a = '';
		
   			if (document.frm_update_luxury_tax_registration.other_owned_a.checked == true)
     		 {
       			 other_owned_a = document.frm_update_luxury_tax_registration.other_owned_a.value;
     		 }	
			 
	var txt_other_owned_a = $("#txt_other_owned_a").val();

			 
	//if rented
	
	var electricity_bill_rented_a = '';
		
   			if (document.frm_update_luxury_tax_registration.electricity_bill_rented_a.checked == true)
     		 {
       			 electricity_bill_rented_a = document.frm_update_luxury_tax_registration.electricity_bill_rented_a.value;
     		 }	
			 
			 
	var muncipal_tax_reciept_rented_a = '';
		
   			if (document.frm_update_luxury_tax_registration.muncipal_tax_reciept_rented_a.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_a = document.frm_update_luxury_tax_registration.muncipal_tax_reciept_rented_a.value;
     		 }	
			 		
					
	var certificate_rented_a = '';
		
   			if (document.frm_update_luxury_tax_registration.certificate_rented_a.checked == true)
     		 {
       			 certificate_rented_a = document.frm_update_luxury_tax_registration.certificate_rented_a.value;
     		 }	
			 
	var other_rented_a = '';
		
   			if (document.frm_update_luxury_tax_registration.other_rented_a.checked == true)
     		 {
       			 other_rented_a = document.frm_update_luxury_tax_registration.other_rented_a.value;
     		 }	
			 
	var txt_other_rented_a = $("#txt_other_rented_a").val();
	
	var date_of_commencement = $("#txt_date_of_commencement").val();
	var estimated_charges = $("#txt_estimated_charges").val();	

	var rd_shop_act_license= '';
        for (var i=0; i < document.frm_update_luxury_tax_registration.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_update_luxury_tax_registration.rd_shop_act_license[i].checked)
     		 {
       			 rd_shop_act_license = document.frm_update_luxury_tax_registration.rd_shop_act_license[i].value;
     		 }
   		}
	var rd_grampanchayat_noc= '';
        for (var i=0; i < document.frm_update_luxury_tax_registration.rd_grampanchayat_noc.length; i++)
  		 {
   			if (document.frm_update_luxury_tax_registration.rd_grampanchayat_noc[i].checked)
     		 {
       			 rd_grampanchayat_noc = document.frm_update_luxury_tax_registration.rd_grampanchayat_noc[i].value;
     		 }
   		}
		
	var rd_pan_proprietor = $("#txt_pan_proprietor").val();
	var rd_pan_premises = $("#txt_pan_premises").val();
	
	var nature_busi_lodge = $("#txt_nature_busi_lodge").val();
	var nature_busi_num_room = $("#txt_nature_busi_num_room").val();
	var nature_busi_rent_per_day = $("#txt_nature_busi_rent_per_day").val();

    var name_of_bank = $("#txt_name_of_bank").val();
	var branch = $("#txt_branch").val();
	var account_number = $("#txt_account_number").val();
	var micr_code = $("#txt_micr_code").val();
    
	var rd_photo_signatory= '';
        for (var i=0; i < document.frm_update_luxury_tax_registration.rd_photo_signatory.length; i++)
  		 {
   			if (document.frm_update_luxury_tax_registration.rd_photo_signatory[i].checked)
     		 {
       			 rd_photo_signatory = document.frm_update_luxury_tax_registration.rd_photo_signatory[i].value;
     		 }
   		}
	var rd_partnership_deed= '';
        for (var i=0; i < document.frm_update_luxury_tax_registration.rd_partnership_deed.length; i++)
  		 {
   			if (document.frm_update_luxury_tax_registration.rd_partnership_deed[i].checked)
     		 {
       			 rd_partnership_deed = document.frm_update_luxury_tax_registration.rd_partnership_deed[i].value;
     		 }
   		}
	var rd_memorandum_and_articles_of_association= '';
        for (var i=0; i < document.frm_update_luxury_tax_registration.rd_memorandum_and_articles_of_association.length; i++)
  		 {
   			if (document.frm_update_luxury_tax_registration.rd_memorandum_and_articles_of_association[i].checked)
     		 {
       			 rd_memorandum_and_articles_of_association = document.frm_update_luxury_tax_registration.rd_memorandum_and_articles_of_association[i].value;
     		 }
   		}

    var prof_tax_num= '';
        for (var i=0; i < document.frm_update_luxury_tax_registration.rd_prof_tax_num.length; i++)
  		 {
   			if (document.frm_update_luxury_tax_registration.rd_prof_tax_num[i].checked)
     		 {
       			 prof_tax_num = document.frm_update_luxury_tax_registration.rd_prof_tax_num[i].value;
     		 }
   		}

	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();

	
$.post('../controller/update_luxury_tax_registration.php', {ltr_no:ltr_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,passport_owned_b:passport_owned_b,driving_license_owned_b:driving_license_owned_b,election_card_owned_b:election_card_owned_b,other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,
electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,electricity_bill_owned_a:electricity_bill_owned_a,muncipal_tax_reciept_owned_a:muncipal_tax_reciept_owned_a,passport_owned_a:passport_owned_a,driving_license_owned_a:driving_license_owned_a,election_card_owned_a:election_card_owned_a,other_owned_a:other_owned_a,txt_other_owned_a:txt_other_owned_a,electricity_bill_rented_a:electricity_bill_rented_a,muncipal_tax_reciept_rented_a:muncipal_tax_reciept_rented_a,certificate_rented_a:certificate_rented_a,other_rented_a:other_rented_a,txt_other_rented_a:txt_other_rented_a,date_of_commencement:date_of_commencement,estimated_charges:estimated_charges,rd_shop_act_license:rd_shop_act_license,rd_grampanchayat_noc:rd_grampanchayat_noc,rd_pan_proprietor:rd_pan_proprietor,rd_pan_premises:rd_pan_premises,nature_busi_lodge:nature_busi_lodge,nature_busi_num_room:nature_busi_num_room,nature_busi_rent_per_day:nature_busi_rent_per_day,name_of_bank:name_of_bank,branch:branch,account_number:account_number,micr_code:micr_code,rd_photo_signatory:rd_photo_signatory,rd_partnership_deed:rd_partnership_deed,rd_memorandum_and_articles_of_association:rd_memorandum_and_articles_of_association,prof_tax_num:prof_tax_num,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});
	
}

///////////////////////////////////////////Validation for Add Chitfund Registration///////////////////////////////

function validate_chitfund_registration()
{
	  
	  var a = document.getElementById("txt_cr_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_address_of_business_place1").value;
	
	  var btn = document.getElementById("btn_chitfund_registration");
	   var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='')
	  { 
	    var constitution = '';
		for (var i=0; i < document.frm_chitfund_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_constitution[i].checked)
     		 {
				constitution = document.frm_chitfund_registration.rd_constitution[i].value;
     		 }
   		}
	    btn.disabled = true;
		//btn_creat_task.style.display ='block' ;//add this
	  // bt_save.style.display ='none';//two line for enable button 
	  }
	  else
	  {
	    btn.disabled = false;
	  }
}

///////////////////////////////Code For Add Chitfund Registration//////////////////////////////////////////
function add_chitfund_registration()
{
   if(validate_generic_remark_compulsory()==false)
       {return false ;}
   
	validate_chitfund_registration();

	var cr_no = $("#txt_cr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var constitution= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_chitfund_registration.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();

	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();
	
 	var electricity_bill_owned_b = '';
   			if (document.frm_chitfund_registration.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_chitfund_registration.electricity_bill_owned_b.value;
     		 }
   	var muncipal_tax_reciept_owned_b = '';
   			if (document.frm_chitfund_registration.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_chitfund_registration.muncipal_tax_reciept_owned_b.value;
     		 }
   	var passport_owned_b = '';
   			if (document.frm_chitfund_registration.passport_owned_b.checked == true)
     		 {
       			 passport_owned_b = document.frm_chitfund_registration.passport_owned_b.value;
     		 }	
   	var driving_license_owned_b = '';
   			if (document.frm_chitfund_registration.driving_license_owned_b.checked == true)
     		 {
       			 driving_license_owned_b = document.frm_chitfund_registration.driving_license_owned_b.value;
     		 }	
	var election_card_owned_b = '';
   			if (document.frm_chitfund_registration.election_card_owned_b.checked == true)
     		 {
       			 election_card_owned_b = document.frm_chitfund_registration.election_card_owned_b.value;
     		 }
			 
	var other_owned_b = '';
		
   			if (document.frm_chitfund_registration.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_chitfund_registration.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();

	var electricity_bill_rented_b = '';
   			if (document.frm_chitfund_registration.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_chitfund_registration.electricity_bill_rented_b.value;
     		 }				 
	var muncipal_tax_reciept_rented_b = '';
   			if (document.frm_chitfund_registration.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_chitfund_registration.muncipal_tax_reciept_rented_b.value;
     		 }				 
	var certificate_rented_b = '';
   			if (document.frm_chitfund_registration.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_chitfund_registration.certificate_rented_b.value;
     		 }	
			 
	var other_rented_b = '';
		
   			if (document.frm_chitfund_registration.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_chitfund_registration.other_rented_b.value;
     		 }	
	var txt_other_rented_b = $("#txt_other_rented_b").val();
	
	var electricity_bill_owned_r = '';
   			if (document.frm_chitfund_registration.electricity_bill_owned_r.checked == true)
     		 {
       			 electricity_bill_owned_r = document.frm_chitfund_registration.electricity_bill_owned_r.value;
     		 }	
	var muncipal_tax_reciept_owned_r = '';
   			if (document.frm_chitfund_registration.muncipal_tax_reciept_owned_r.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_r = document.frm_chitfund_registration.muncipal_tax_reciept_owned_r.value;

     		 }	
	var passport_owned_r = '';
   			if (document.frm_chitfund_registration.passport_owned_r.checked == true)
     		 {
       			 passport_owned_r = document.frm_chitfund_registration.passport_owned_r.value;
     		 }	
	var driving_license_owned_r = '';
   			if (document.frm_chitfund_registration.driving_license_owned_r.checked == true)
     		 {
       			 driving_license_owned_r = document.frm_chitfund_registration.driving_license_owned_r.value;
     		 }	
	var election_card_owned_r = '';
   			if (document.frm_chitfund_registration.election_card_owned_r.checked == true)
     		 {
       			 election_card_owned_r = document.frm_chitfund_registration.election_card_owned_r.value;
     		 }	
    var other_owned_r = '';
		
   			if (document.frm_chitfund_registration.other_owned_r.checked == true)
     		 {
       			 other_owned_r = document.frm_chitfund_registration.other_owned_r.value;
     		 }	
			 
	var txt_other_owned_r = $("#txt_other_owned_r").val();
	
	var electricity_bill_rented_r = '';
   			if (document.frm_chitfund_registration.electricity_bill_rented_r.checked == true)
     		 {
       			 electricity_bill_rented_r = document.frm_chitfund_registration.electricity_bill_rented_r.value;
     		 }
	var muncipal_tax_reciept_rented_r = '';
   			if (document.frm_chitfund_registration.muncipal_tax_reciept_rented_r.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_r = document.frm_chitfund_registration.muncipal_tax_reciept_rented_r.value;
     		 }	
	var certificate_rented_r = '';
   			if (document.frm_chitfund_registration.certificate_rented_r.checked == true)
     		 {
       			 certificate_rented_r = document.frm_chitfund_registration.certificate_rented_r.value;
     		 }
			 
    var other_rented_r = '';
		
   			if (document.frm_chitfund_registration.other_rented_r.checked == true)
     		 {
       			 other_rented_r = document.frm_chitfund_registration.other_rented_r.value;
     		 }	
			 
	var txt_other_rented_r = $("#txt_other_rented_r").val();
    var date_of_commencement = $("#txt_date_of_commencement").val();
    var estimated_charges = $("#txt_estimated_charges").val();
	var shop_act_license= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_shop_act_license[i].checked)
     		 {
       			 shop_act_license = document.frm_chitfund_registration.rd_shop_act_license[i].value;
     		 }
   		}
	var grampanchayat_noc= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_grampanchayat_noc.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_grampanchayat_noc[i].checked)
     		 {
       			 grampanchayat_noc = document.frm_chitfund_registration.rd_grampanchayat_noc[i].value;
     		 }
   		}	 
		
	var pan = $("#txt_pan").val();
	var pan_of_owner_premisis = $("#txt_pan_of_owner_premisis").val();
	var place_of_business= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_place_of_business.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_place_of_business[i].checked)
     		 {
       			 place_of_business = document.frm_chitfund_registration.rd_place_of_business[i].value;
     		 }
   		}
	var place_of_business_text = $("#txt_place_of_business_text").val();
	var name_of_bank = $("#txt_name_of_bank").val();
	var branch = $("#txt_branch").val();
	var account_number = $("#txt_account_number").val();
	var micr_code = $("#txt_micr_code").val();
	
	
	
	
	var profession_tax_certificates= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_profession_tax_certificates.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_profession_tax_certificates[i].checked)
     		 {
       			 profession_tax_certificates = document.frm_chitfund_registration.rd_profession_tax_certificates[i].value;
     		 }
   		}	
		
		var company_letter_heads= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_company_letter_heads.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_company_letter_heads[i].checked)
     		 {
       			 company_letter_heads = document.frm_chitfund_registration.rd_company_letter_heads[i].value;
     		 }
   		}	

		
		
	var photo= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_photo.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_photo[i].checked)
     		 {
       			 photo = document.frm_chitfund_registration.rd_photo[i].value;
     		 }
   		}	
	var profession_tax_no = $("#txt_profession_tax_no").val();		
	var partnership_deed= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_partnership_deed.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_partnership_deed[i].checked)
     		 {
       			 partnership_deed = document.frm_chitfund_registration.rd_partnership_deed[i].value;
     		 }
   		}
	var memorandum_and_articles_of_association= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_memorandum_and_articles_of_association.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_memorandum_and_articles_of_association[i].checked)
     		 {
       			 memorandum_and_articles_of_association = document.frm_chitfund_registration.rd_memorandum_and_articles_of_association[i].value;
     		 }
   		}		
	var covering_letter= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_covering_letter.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_covering_letter[i].checked)
     		 {
       			 covering_letter = document.frm_chitfund_registration.rd_covering_letter[i].value;
     		 }
   		}		
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var pan_number = $("#txt_pan_number").val();
	var cust_code = $("#txt_client_code").val();
	var finacial_year = $("#txt_finacial_year").val();

$.post('../controller/add_chitfund_registration.php', {cr_no:cr_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,passport_owned_b:passport_owned_b,driving_license_owned_b:driving_license_owned_b,election_card_owned_b:election_card_owned_b,other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,
electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,electricity_bill_owned_r:electricity_bill_owned_r,muncipal_tax_reciept_owned_r:muncipal_tax_reciept_owned_r,passport_owned_r:passport_owned_r,driving_license_owned_r:driving_license_owned_r,election_card_owned_r:election_card_owned_r,other_owned_r:other_owned_r,txt_other_owned_r:txt_other_owned_r,electricity_bill_rented_r:electricity_bill_rented_r,muncipal_tax_reciept_rented_r:muncipal_tax_reciept_rented_r,certificate_rented_r:certificate_rented_r,other_rented_r:other_rented_r,txt_other_rented_r:txt_other_rented_r,date_of_commencement:date_of_commencement,estimated_charges:estimated_charges,shop_act_license:shop_act_license,grampanchayat_noc:grampanchayat_noc,pan:pan,pan_of_owner_premisis:pan_of_owner_premisis,place_of_business:place_of_business,place_of_business_text:place_of_business_text,name_of_bank:name_of_bank,branch:branch,account_number:account_number,micr_code:micr_code,profession_tax_certificates:profession_tax_certificates,company_letter_heads:company_letter_heads,photo:photo,profession_tax_no:profession_tax_no,partnership_deed:partnership_deed,memorandum_and_articles_of_association:memorandum_and_articles_of_association,covering_letter:covering_letter,prepared_by:prepared_by,work_done_by:work_done_by,pan_number:pan_number,cust_code:cust_code,finacial_year:finacial_year}, 
function(data){
$('#error').text(data);
});
}
///////////////////////////////////////////////validation for update Chitfund Registration/////////////////////////////
function button_enable_chitfund_registration()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_chitfund_registration');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
///////////////////////////////////Code For Update Chitfund Registration////////////////////////////////////////////

function update_chitfund_registration()
{
	if(validate_generic_remark_compulsory()==false)
      {return false ;}
   
    button_enable_chitfund_registration();
	
	var cr_no = $("#txt_cr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var constitution= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_chitfund_registration.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();
	
 	var electricity_bill_owned_b = '';
   			if (document.frm_chitfund_registration.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_chitfund_registration.electricity_bill_owned_b.value;
     		 }
   	var muncipal_tax_reciept_owned_b = '';
   			if (document.frm_chitfund_registration.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_chitfund_registration.muncipal_tax_reciept_owned_b.value;
     		 }
   	var passport_owned_b = '';
   			if (document.frm_chitfund_registration.passport_owned_b.checked == true)
     		 {
       			 passport_owned_b = document.frm_chitfund_registration.passport_owned_b.value;
     		 }	
   	var driving_license_owned_b = '';
   			if (document.frm_chitfund_registration.driving_license_owned_b.checked == true)
     		 {
       			 driving_license_owned_b = document.frm_chitfund_registration.driving_license_owned_b.value;
     		 }	
	var election_card_owned_b = '';
   			if (document.frm_chitfund_registration.election_card_owned_b.checked == true)
     		 {
       			 election_card_owned_b = document.frm_chitfund_registration.election_card_owned_b.value;
     		 }
			 
	var other_owned_b = '';
		
   			if (document.frm_chitfund_registration.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_chitfund_registration.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();

	var electricity_bill_rented_b = '';
   			if (document.frm_chitfund_registration.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_chitfund_registration.electricity_bill_rented_b.value;
     		 }				 
	var muncipal_tax_reciept_rented_b = '';
   			if (document.frm_chitfund_registration.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_chitfund_registration.muncipal_tax_reciept_rented_b.value;
     		 }				 
	var certificate_rented_b = '';
   			if (document.frm_chitfund_registration.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_chitfund_registration.certificate_rented_b.value;
     		 }	
			 
	var other_rented_b = '';
		
   			if (document.frm_chitfund_registration.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_chitfund_registration.other_rented_b.value;
     		 }	
	var txt_other_rented_b = $("#txt_other_rented_b").val();
	
	var electricity_bill_owned_r = '';
   			if (document.frm_chitfund_registration.electricity_bill_owned_r.checked == true)
     		 {
       			 electricity_bill_owned_r = document.frm_chitfund_registration.electricity_bill_owned_r.value;
     		 }	
	var muncipal_tax_reciept_owned_r = '';
   			if (document.frm_chitfund_registration.muncipal_tax_reciept_owned_r.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_r = document.frm_chitfund_registration.muncipal_tax_reciept_owned_r.value;
     		 }	
	var passport_owned_r = '';
   			if (document.frm_chitfund_registration.passport_owned_r.checked == true)
     		 {
       			 passport_owned_r = document.frm_chitfund_registration.passport_owned_r.value;
     		 }	
	var driving_license_owned_r = '';
   			if (document.frm_chitfund_registration.driving_license_owned_r.checked == true)
     		 {
       			 driving_license_owned_r = document.frm_chitfund_registration.driving_license_owned_r.value;
     		 }	
	var election_card_owned_r = '';
   			if (document.frm_chitfund_registration.election_card_owned_r.checked == true)
     		 {
       			 election_card_owned_r = document.frm_chitfund_registration.election_card_owned_r.value;
     		 }	
    var other_owned_r = '';
		
   			if (document.frm_chitfund_registration.other_owned_r.checked == true)
     		 {
       			 other_owned_r = document.frm_chitfund_registration.other_owned_r.value;
     		 }	
			 
	var txt_other_owned_r = $("#txt_other_owned_r").val();
	
	var electricity_bill_rented_r = '';
   			if (document.frm_chitfund_registration.electricity_bill_rented_r.checked == true)
     		 {
       			 electricity_bill_rented_r = document.frm_chitfund_registration.electricity_bill_rented_r.value;
     		 }
	var muncipal_tax_reciept_rented_r = '';
   			if (document.frm_chitfund_registration.muncipal_tax_reciept_rented_r.checked == true)
     		 {

       			 muncipal_tax_reciept_rented_r = document.frm_chitfund_registration.muncipal_tax_reciept_rented_r.value;
     		 }	
	var certificate_rented_r = '';
   			if (document.frm_chitfund_registration.certificate_rented_r.checked == true)
     		 {
       			 certificate_rented_r = document.frm_chitfund_registration.certificate_rented_r.value;
     		 }
			 
    var other_rented_r = '';
		
   			if (document.frm_chitfund_registration.other_rented_r.checked == true)
     		 {
       			 other_rented_r = document.frm_chitfund_registration.other_rented_r.value;
     		 }	
			 
	var txt_other_rented_r = $("#txt_other_rented_r").val();
    var date_of_commencement = $("#txt_date_of_commencement").val();
    var estimated_charges = $("#txt_estimated_charges").val();
	var shop_act_license= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_shop_act_license[i].checked)
     		 {
       			 shop_act_license = document.frm_chitfund_registration.rd_shop_act_license[i].value;
     		 }
   		}
	var grampanchayat_noc= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_grampanchayat_noc.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_grampanchayat_noc[i].checked)
     		 {
       			 grampanchayat_noc = document.frm_chitfund_registration.rd_grampanchayat_noc[i].value;
     		 }
   		}	 
		
	var pan = $("#txt_pan").val();
	var pan_of_owner_premisis = $("#txt_pan_of_owner_premisis").val();
	var place_of_business= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_place_of_business.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_place_of_business[i].checked)
     		 {
       			 place_of_business = document.frm_chitfund_registration.rd_place_of_business[i].value;
     		 }
   		}
	var place_of_business_text = $("#txt_place_of_business_text").val();
	var name_of_bank = $("#txt_name_of_bank").val();
	var branch = $("#txt_branch").val();
	var account_number = $("#txt_account_number").val();
	var micr_code = $("#txt_micr_code").val();
	
	var profession_tax_certificates= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_profession_tax_certificates.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_profession_tax_certificates[i].checked)
     		 {
       			 profession_tax_certificates = document.frm_chitfund_registration.rd_profession_tax_certificates[i].value;
     		 }
   		}	
		
		var company_letter_heads= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_company_letter_heads.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_company_letter_heads[i].checked)
     		 {
       			 company_letter_heads = document.frm_chitfund_registration.rd_company_letter_heads[i].value;
     		 }
   		}	
	
	var photo= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_photo.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_photo[i].checked)
     		 {
       			 photo = document.frm_chitfund_registration.rd_photo[i].value;
     		 }
   		}	
	var profession_tax_no = $("#txt_profession_tax_no").val();		
	var partnership_deed= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_partnership_deed.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_partnership_deed[i].checked)
     		 {
       			 partnership_deed = document.frm_chitfund_registration.rd_partnership_deed[i].value;
     		 }
   		}
	var memorandum_and_articles_of_association= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_memorandum_and_articles_of_association.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_memorandum_and_articles_of_association[i].checked)
     		 {
       			 memorandum_and_articles_of_association = document.frm_chitfund_registration.rd_memorandum_and_articles_of_association[i].value;
     		 }
   		}		
	var covering_letter= '';
        for (var i=0; i < document.frm_chitfund_registration.rd_covering_letter.length; i++)
  		 {
   			if (document.frm_chitfund_registration.rd_covering_letter[i].checked)
     		 {
       			 covering_letter = document.frm_chitfund_registration.rd_covering_letter[i].value;
     		 }
   		}		
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
$.post('../controller/update_chitfund_registration.php', {cr_no:cr_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,passport_owned_b:passport_owned_b,driving_license_owned_b:driving_license_owned_b,election_card_owned_b:election_card_owned_b,other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,
electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,electricity_bill_owned_r:electricity_bill_owned_r,muncipal_tax_reciept_owned_r:muncipal_tax_reciept_owned_r,passport_owned_r:passport_owned_r,driving_license_owned_r:driving_license_owned_r,election_card_owned_r:election_card_owned_r,other_owned_r:other_owned_r,txt_other_owned_r:txt_other_owned_r,electricity_bill_rented_r:electricity_bill_rented_r,muncipal_tax_reciept_rented_r:muncipal_tax_reciept_rented_r,certificate_rented_r:certificate_rented_r,other_rented_r:other_rented_r,txt_other_rented_r:txt_other_rented_r,date_of_commencement:date_of_commencement,estimated_charges:estimated_charges,shop_act_license:shop_act_license,grampanchayat_noc:grampanchayat_noc,pan:pan,pan_of_owner_premisis:pan_of_owner_premisis,place_of_business:place_of_business,place_of_business_text:place_of_business_text,name_of_bank:name_of_bank,branch:branch,account_number:account_number,micr_code:micr_code,profession_tax_certificates:profession_tax_certificates,company_letter_heads:company_letter_heads,photo:photo,profession_tax_no:profession_tax_no,partnership_deed:partnership_deed,memorandum_and_articles_of_association:memorandum_and_articles_of_association,covering_letter:covering_letter,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});
}

////////////////////////////////////////////////Validation for add Profession tax registration///////////////////////////////
function validate_profession_tax_registration()
{
	  
	  var a = document.getElementById("txt_ptr_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	 // var g = document.getElementById("txt_address_of_business_place").value;
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	
	  var btn = document.getElementById("btn_profession_tax_registration");
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='')
	  { 
	    var constitution = '';
		for (var i=0; i < document.frm_profession_tax_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_constitution[i].checked)
     		 {
				constitution = document.frm_profession_tax_registration.rd_constitution[i].value;
     		 }
   		}
	    btn.disabled = true;
		//btn_creat_task.style.display ='block' ;
	    //bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
		return false;
	  }
}

/////////////////////////////////////Code For Add Profession tax registration///////////////////////////////////
function add_profession_tax_registration()
{
    if(validate_generic_remark_compulsory()==false)
       {return false ;}
   
	validate_profession_tax_registration();
   
	var ptr_no = $("#txt_ptr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var late_fee = $("#txt_late_fee").val();
	var constitution= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_profession_tax_registration.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
    var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
		
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var pan_no = $("#txt_pan_no").val();
	
	var pan_card_no= '';
	
        for (var i=0; i < document.frm_profession_tax_registration.rdb_pan_card_no.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rdb_pan_card_no[i].checked)
     		 {
       			 pan_card_no = document.frm_profession_tax_registration.rdb_pan_card_no[i].value;
     		 }
   		}
		
	
	var nature_of_business = $("#txt_nature_of_business").val();
	var no_of_employee = $("#txt_no_of_employee").val();
	
	var company_then= '';
	
        for (var i=0; i < document.frm_profession_tax_registration.rdb_company_then.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rdb_company_then[i].checked)
     		 {
       			 company_then = document.frm_profession_tax_registration.rdb_company_then[i].value;
     		 }
   		}
	
	
 	var electricity_bill_owned_b = '';
   			if (document.frm_profession_tax_registration.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_profession_tax_registration.electricity_bill_owned_b.value;
     		 }
   	var muncipal_tax_reciept_owned_b = '';
   			if (document.frm_profession_tax_registration.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_profession_tax_registration.muncipal_tax_reciept_owned_b.value;
     		 }
   	var passport_owned_b = '';
   			if (document.frm_profession_tax_registration.passport_owned_b.checked == true)
     		 {
       			 passport_owned_b = document.frm_profession_tax_registration.passport_owned_b.value;
     		 }	
   	var driving_license_owned_b = '';
   			if (document.frm_profession_tax_registration.driving_license_owned_b.checked == true)
     		 {
       			 driving_license_owned_b = document.frm_profession_tax_registration.driving_license_owned_b.value;
     		 }	
	var election_card_owned_b = '';
   			if (document.frm_profession_tax_registration.election_card_owned_b.checked == true)
     		 {
       			 election_card_owned_b = document.frm_profession_tax_registration.election_card_owned_b.value;
     		 }
			 
	var other_owned_b = '';
		
   			if (document.frm_profession_tax_registration.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_profession_tax_registration.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();


			 
	var electricity_bill_rented_b = '';
   			if (document.frm_profession_tax_registration.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_profession_tax_registration.electricity_bill_rented_b.value;
     		 }				 

	var muncipal_tax_reciept_rented_b = '';
   			if (document.frm_profession_tax_registration.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_profession_tax_registration.muncipal_tax_reciept_rented_b.value;
     		 }				 
	var certificate_rented_b = '';
   			if (document.frm_profession_tax_registration.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_profession_tax_registration.certificate_rented_b.value;
     		 }	
			 
	var other_rented_b = '';
		
   			if (document.frm_profession_tax_registration.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_profession_tax_registration.other_rented_b.value;
     		 }	
			 
	var txt_other_rented_b = $("#txt_other_rented_b").val();		 
	
	
	
	var electricity_bill_owned_r = '';
   			if (document.frm_profession_tax_registration.electricity_bill_owned_r.checked == true)
     		 {
       			 electricity_bill_owned_r = document.frm_profession_tax_registration.electricity_bill_owned_r.value;
     		 }	
	var muncipal_tax_reciept_owned_r = '';
   			if (document.frm_profession_tax_registration.muncipal_tax_reciept_owned_r.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_r = document.frm_profession_tax_registration.muncipal_tax_reciept_owned_r.value;
     		 }	
	var passport_owned_r = '';
   			if (document.frm_profession_tax_registration.passport_owned_r.checked == true)
     		 {
       			 passport_owned_r = document.frm_profession_tax_registration.passport_owned_r.value;
     		 }	
	var driving_license_owned_r = '';
   			if (document.frm_profession_tax_registration.driving_license_owned_r.checked == true)
     		 {
       			 driving_license_owned_r = document.frm_profession_tax_registration.driving_license_owned_r.value;
     		 }	
	var election_card_owned_r = '';
   			if (document.frm_profession_tax_registration.election_card_owned_r.checked == true)
     		 {
       			 election_card_owned_r = document.frm_profession_tax_registration.election_card_owned_r.value;
     		 }	
			 
	var other_owned_r = '';
		
   			if (document.frm_profession_tax_registration.other_owned_r.checked == true)
     		 {
       			 other_owned_r = document.frm_profession_tax_registration.other_owned_r.value;
     		 }	
			 
	var txt_other_owned_r = $("#txt_other_owned_r").val();
		 
			 
	
	var electricity_bill_rented_r = '';
   			if (document.frm_profession_tax_registration.electricity_bill_rented_r.checked == true)
     		 {
       			 electricity_bill_rented_r = document.frm_profession_tax_registration.electricity_bill_rented_r.value;
     		 }
	var muncipal_tax_reciept_rented_r = '';
   			if (document.frm_profession_tax_registration.muncipal_tax_reciept_rented_r.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_r = document.frm_profession_tax_registration.muncipal_tax_reciept_rented_r.value;
     		 }	
	var certificate_rented_r = '';
   			if (document.frm_profession_tax_registration.certificate_rented_r.checked == true)
     		 {
       			 certificate_rented_r = document.frm_profession_tax_registration.certificate_rented_r.value;
     		 }
	
	var other_rented_r = '';
		
   			if (document.frm_profession_tax_registration.other_rented_r.checked == true)
     		 {
       			 other_rented_r = document.frm_profession_tax_registration.other_rented_r.value;
     		 }	
			 
	var txt_other_rented_r = $("#txt_other_rented_r").val();

	
	
    var date_of_commencement = $("#txt_date_of_commencement").val();
    var estimated_charges = $("#txt_estimated_charges").val();
	var shop_act_license= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_shop_act_license[i].checked)
     		 {
       			 shop_act_license = document.frm_profession_tax_registration.rd_shop_act_license[i].value;
     		 }
   		}
	var grampanchayat_noc= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_grampanchayat_noc.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_grampanchayat_noc[i].checked)
     		 {
       			 grampanchayat_noc = document.frm_profession_tax_registration.rd_grampanchayat_noc[i].value;
     		 }
   		}	 
	var pan= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_pan.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_pan[i].checked)
     		 {
       			 pan = document.frm_profession_tax_registration.rd_pan[i].value;
     		 }
   		}	 
	var place_of_business= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_place_of_business.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_place_of_business[i].checked)
     		 {
       			 place_of_business = document.frm_profession_tax_registration.rd_place_of_business[i].value;
     		 }
   		}
		
	var place_of_business_branch_addrs = $("#txt_place_of_business_branch_addrs").val();
		
	var name_of_bank = $("#txt_name_of_bank").val();
	var branch = $("#txt_branch").val();
	var account_number = $("#txt_account_number").val();
	var micr_code = $("#txt_micr_code").val();
	var type_of_registration= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_type_of_registration.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_type_of_registration[i].checked)
     		 {
       			 type_of_registration = document.frm_profession_tax_registration.rd_type_of_registration[i].value;
     		 }
   		}
	
	var partnership_deed= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_partnership_deed.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_partnership_deed[i].checked)
     		 {
       			 partnership_deed = document.frm_profession_tax_registration.rd_partnership_deed[i].value;
     		 }
   		}
	var memorandum_and_articles_of_association= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_memorandum_and_articles_of_association.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_memorandum_and_articles_of_association[i].checked)
     		 {
       			 memorandum_and_articles_of_association = document.frm_profession_tax_registration.rd_memorandum_and_articles_of_association[i].value;
     		 }
   		}		
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
    var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();
	var upload_file = $("#upload_file").val();
	var cancelled_cheque_account= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_cancelled_cheque_account.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_cancelled_cheque_account[i].checked)
     		 {
       			 cancelled_cheque_account = document.frm_profession_tax_registration.rd_cancelled_cheque_account[i].value;
     		 }
   		}		

	
$.post('../controller/add_profession_tax_registration.php', {ptr_no:ptr_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,late_fee:late_fee,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pincode:pincode,pan_no:pan_no,pan_card_no:pan_card_no,nature_of_business:nature_of_business,no_of_employee:no_of_employee,company_then:company_then,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,passport_owned_b:passport_owned_b,driving_license_owned_b:driving_license_owned_b,election_card_owned_b:election_card_owned_b,other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,
electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,electricity_bill_owned_r:electricity_bill_owned_r,muncipal_tax_reciept_owned_r:muncipal_tax_reciept_owned_r,passport_owned_r:passport_owned_r,driving_license_owned_r:driving_license_owned_r,election_card_owned_r:election_card_owned_r,
other_owned_r:other_owned_r,txt_other_owned_r:txt_other_owned_r,electricity_bill_rented_r:electricity_bill_rented_r,muncipal_tax_reciept_rented_r:muncipal_tax_reciept_rented_r,certificate_rented_r:certificate_rented_r,other_rented_r:other_rented_r,txt_other_rented_r:txt_other_rented_r,date_of_commencement:date_of_commencement,estimated_charges:estimated_charges,shop_act_license:shop_act_license,grampanchayat_noc:grampanchayat_noc,pan:pan,place_of_business:place_of_business,place_of_business_branch_addrs:place_of_business_branch_addrs,name_of_bank:name_of_bank,branch:branch,account_number:account_number,micr_code:micr_code,type_of_registration:type_of_registration,partnership_deed:partnership_deed,memorandum_and_articles_of_association:memorandum_and_articles_of_association,prepared_by:prepared_by,work_done_by:work_done_by,cust_code:cust_code,year:year,upload_file:upload_file,cancelled_cheque_account:cancelled_cheque_account}, 
function(data){  
                $('#error').text(data);
});
}

///////////////////////////////////Validation for Update Profession tax registration///////////////////////////
function button_enable_profession_tax_registration()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_profession_tax_registration');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
///////////////////////////////////////////////Code For Update Profession tax registration///////////////////////////////////

function update_profession_tax_registration()
{
    if(validate_generic_remark_compulsory()==false)
       {return false ;}
	   
    button_enable_profession_tax_registration();
	
	var ptr_no = $("#txt_ptr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var late_fee = $("#txt_late_fee").val();
	var constitution= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_constitution.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_constitution[i].checked)
     		 {
       			 constitution = document.frm_profession_tax_registration.rd_constitution[i].value;
     		 }
   		}
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	
	var address_of_business_place1 = $("#txt_address_of_business_place").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var pan_no = $("#txt_pan_no").val();
	
	var pan_card_no= '';
	
        for (var i=0; i < document.frm_profession_tax_registration.rdb_pan_card_no.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rdb_pan_card_no[i].checked)
     		 {
       			 pan_card_no = document.frm_profession_tax_registration.rdb_pan_card_no[i].value;
     		 }
   		}
		
	
	var nature_of_business = $("#txt_nature_of_business").val();
	var no_of_employee = $("#txt_no_of_employee").val();
	
	var company_then= '';
	
        for (var i=0; i < document.frm_profession_tax_registration.rdb_company_then.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rdb_company_then[i].checked)
     		 {
       			 company_then = document.frm_profession_tax_registration.rdb_company_then[i].value;
     		 }
   		}
	
 	var electricity_bill_owned_b = '';
   			if (document.frm_profession_tax_registration.electricity_bill_owned_b.checked == true)
     		 {
       			 electricity_bill_owned_b = document.frm_profession_tax_registration.electricity_bill_owned_b.value;
     		 }
   	var muncipal_tax_reciept_owned_b = '';
   			if (document.frm_profession_tax_registration.muncipal_tax_reciept_owned_b.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_b = document.frm_profession_tax_registration.muncipal_tax_reciept_owned_b.value;
     		 }
   	var passport_owned_b = '';
   			if (document.frm_profession_tax_registration.passport_owned_b.checked == true)
     		 {
       			 passport_owned_b = document.frm_profession_tax_registration.passport_owned_b.value;
     		 }	
   	var driving_license_owned_b = '';
   			if (document.frm_profession_tax_registration.driving_license_owned_b.checked == true)
     		 {
       			 driving_license_owned_b = document.frm_profession_tax_registration.driving_license_owned_b.value;
     		 }	
	var election_card_owned_b = '';
   			if (document.frm_profession_tax_registration.election_card_owned_b.checked == true)
     		 {
       			 election_card_owned_b = document.frm_profession_tax_registration.election_card_owned_b.value;
     		 }	
			 
	var other_owned_b = '';
		
   			if (document.frm_profession_tax_registration.other_owned_b.checked == true)
     		 {
       			 other_owned_b = document.frm_profession_tax_registration.other_owned_b.value;
     		 }	
			 
	var txt_other_owned_b = $("#txt_other_owned_b").val();

			 
	var electricity_bill_rented_b = '';
   			if (document.frm_profession_tax_registration.electricity_bill_rented_b.checked == true)
     		 {
       			 electricity_bill_rented_b = document.frm_profession_tax_registration.electricity_bill_rented_b.value;
     		 }				 
	var muncipal_tax_reciept_rented_b = '';
   			if (document.frm_profession_tax_registration.muncipal_tax_reciept_rented_b.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_b = document.frm_profession_tax_registration.muncipal_tax_reciept_rented_b.value;
     		 }				 
	var certificate_rented_b = '';
   			if (document.frm_profession_tax_registration.certificate_rented_b.checked == true)
     		 {
       			 certificate_rented_b = document.frm_profession_tax_registration.certificate_rented_b.value;
     		 }	
			 
	var other_rented_b = '';
		
   			if (document.frm_profession_tax_registration.other_rented_b.checked == true)
     		 {
       			 other_rented_b = document.frm_profession_tax_registration.other_rented_b.value;
     		 }	
			 
	var txt_other_rented_b = $("#txt_other_rented_b").val();		 
    
	var electricity_bill_owned_r = '';
   			if (document.frm_profession_tax_registration.electricity_bill_owned_r.checked == true)
     		 {
       			 electricity_bill_owned_r = document.frm_profession_tax_registration.electricity_bill_owned_r.value;
     		 }	
	var muncipal_tax_reciept_owned_r = '';
   			if (document.frm_profession_tax_registration.muncipal_tax_reciept_owned_r.checked == true)
     		 {
       			 muncipal_tax_reciept_owned_r = document.frm_profession_tax_registration.muncipal_tax_reciept_owned_r.value;
     		 }	
	var passport_owned_r = '';
   			if (document.frm_profession_tax_registration.passport_owned_r.checked == true)
     		 {
       			 passport_owned_r = document.frm_profession_tax_registration.passport_owned_r.value;
     		 }	
	var driving_license_owned_r = '';
   			if (document.frm_profession_tax_registration.driving_license_owned_r.checked == true)
     		 {
       			 driving_license_owned_r = document.frm_profession_tax_registration.driving_license_owned_r.value;
     		 }	
	var election_card_owned_r = '';
   			if (document.frm_profession_tax_registration.election_card_owned_r.checked == true)
     		 {
       			 election_card_owned_r = document.frm_profession_tax_registration.election_card_owned_r.value;
     		 }
			 
	var other_owned_r = '';
		
   			if (document.frm_profession_tax_registration.other_owned_r.checked == true)
     		 {
       			 other_owned_r = document.frm_profession_tax_registration.other_owned_r.value;
     		 }	
			 
	var txt_other_owned_r = $("#txt_other_owned_r").val();
	
	
	var electricity_bill_rented_r = '';
   			if (document.frm_profession_tax_registration.electricity_bill_rented_r.checked == true)
     		 {
       			 electricity_bill_rented_r = document.frm_profession_tax_registration.electricity_bill_rented_r.value;
     		 }
	var muncipal_tax_reciept_rented_r = '';
   			if (document.frm_profession_tax_registration.muncipal_tax_reciept_rented_r.checked == true)
     		 {
       			 muncipal_tax_reciept_rented_r = document.frm_profession_tax_registration.muncipal_tax_reciept_rented_r.value;
     		 }	
	var certificate_rented_r = '';
   			if (document.frm_profession_tax_registration.certificate_rented_r.checked == true)
     		 {
       			 certificate_rented_r = document.frm_profession_tax_registration.certificate_rented_r.value;
     		 }
			 
	var other_rented_r = '';
		
   			if (document.frm_profession_tax_registration.other_rented_r.checked == true)
     		 {
       			 other_rented_r = document.frm_profession_tax_registration.other_rented_r.value;
     		 }	
			 
	var txt_other_rented_r = $("#txt_other_rented_r").val();
		 
	
	
    var date_of_commencement = $("#txt_date_of_commencement").val();
    var estimated_charges = $("#txt_estimated_charges").val();
	var shop_act_license= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_shop_act_license.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_shop_act_license[i].checked)
     		 {
       			 shop_act_license = document.frm_profession_tax_registration.rd_shop_act_license[i].value;
     		 }
   		}
	var grampanchayat_noc= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_grampanchayat_noc.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_grampanchayat_noc[i].checked)
     		 {
       			 grampanchayat_noc = document.frm_profession_tax_registration.rd_grampanchayat_noc[i].value;
     		 }
   		}	 
	var pan= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_pan.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_pan[i].checked)
     		 {
       			 pan = document.frm_profession_tax_registration.rd_pan[i].value;
     		 }
   		}	 
	var place_of_business= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_place_of_business.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_place_of_business[i].checked)
     		 {
       			 place_of_business = document.frm_profession_tax_registration.rd_place_of_business[i].value;
     		 }
   		}
		
	var place_of_business_branch_addrs = $("#txt_place_of_business_branch_addrs").val();
	var name_of_bank = $("#txt_name_of_bank").val();
	var branch = $("#txt_branch").val();
	var account_number = $("#txt_account_number").val();
	var micr_code = $("#txt_micr_code").val();
	var type_of_registration= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_type_of_registration.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_type_of_registration[i].checked)
     		 {
       			 type_of_registration = document.frm_profession_tax_registration.rd_type_of_registration[i].value;
     		 }
   		}
		
	var partnership_deed= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_partnership_deed.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_partnership_deed[i].checked)
     		 {
       			 partnership_deed = document.frm_profession_tax_registration.rd_partnership_deed[i].value;
     		 }
   		}
	var memorandum_and_articles_of_association= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_memorandum_and_articles_of_association.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_memorandum_and_articles_of_association[i].checked)
     		 {
       			 memorandum_and_articles_of_association = document.frm_profession_tax_registration.rd_memorandum_and_articles_of_association[i].value;
     		 }
   		}		
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	var cancelled_cheque_account= '';
        for (var i=0; i < document.frm_profession_tax_registration.rd_cancelled_cheque_account.length; i++)
  		 {
   			if (document.frm_profession_tax_registration.rd_cancelled_cheque_account[i].checked)
     		 {
       			 cancelled_cheque_account = document.frm_profession_tax_registration.rd_cancelled_cheque_account[i].value;
     		 }
   		}		

$.post('../controller/update_profession_tax_registration.php', {ptr_no:ptr_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,late_fee:late_fee,constitution:constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pincode:pincode,pan_no:pan_no,pan_card_no:pan_card_no,nature_of_business:nature_of_business,no_of_employee:no_of_employee,company_then:company_then,electricity_bill_owned_b:electricity_bill_owned_b,muncipal_tax_reciept_owned_b:muncipal_tax_reciept_owned_b,passport_owned_b:passport_owned_b,driving_license_owned_b:driving_license_owned_b,election_card_owned_b:election_card_owned_b,other_owned_b:other_owned_b,txt_other_owned_b:txt_other_owned_b,
electricity_bill_rented_b:electricity_bill_rented_b,muncipal_tax_reciept_rented_b:muncipal_tax_reciept_rented_b,certificate_rented_b:certificate_rented_b,other_rented_b:other_rented_b,txt_other_rented_b:txt_other_rented_b,electricity_bill_owned_r:electricity_bill_owned_r,muncipal_tax_reciept_owned_r:muncipal_tax_reciept_owned_r,passport_owned_r:passport_owned_r,driving_license_owned_r:driving_license_owned_r,election_card_owned_r:election_card_owned_r,
other_owned_r:other_owned_r,txt_other_owned_r:txt_other_owned_r,electricity_bill_rented_r:electricity_bill_rented_r,muncipal_tax_reciept_rented_r:muncipal_tax_reciept_rented_r,certificate_rented_r:certificate_rented_r,other_rented_r:other_rented_r,txt_other_rented_r:txt_other_rented_r,date_of_commencement:date_of_commencement,estimated_charges:estimated_charges,shop_act_license:shop_act_license,grampanchayat_noc:grampanchayat_noc,pan:pan,place_of_business:place_of_business,place_of_business_branch_addrs:place_of_business_branch_addrs,name_of_bank:name_of_bank,branch:branch,account_number:account_number,micr_code:micr_code,type_of_registration:type_of_registration,partnership_deed:partnership_deed,memorandum_and_articles_of_association:memorandum_and_articles_of_association,prepared_by:prepared_by,work_done_by:work_done_by,cancelled_cheque_account:cancelled_cheque_account}, 
function(data){
$('#error').text(data);
});
}

//////////////////////////////////////////////////////////////////Validation for Add profession tax Assesment////////////////////////
function validate_profession_tax_assessment()
{
      var a = document.getElementById("txt_pta_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("rd_constitution").value;
	  var f = document.getElementById("txt_name_of_authorized_signatory").value;
	  var g = document.getElementById("txt_address_of_business_place1").value;
	  
	  var btn = document.getElementById("btn_profession_tax_assessment");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='')
	  { 
	   var rd_constitution= '';
        for (var i=0; i < document.frm_profession_tax_assessment.rd_constitution.length; i++)
  		 {
   			if (document.frm_profession_tax_assessment.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_profession_tax_assessment.rd_constitution[i].value;
     		 }
   		}
		btn.disabled = true;
		//btn_creat_task.style.display ='block' ;
	    //bt_save.style.display ='none';
		
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}

////////////////////////////////////////////Code For Add Profession tax Assesment/////////////////////
function add_profession_tax_assessment()
{
	if(validate_generic_remark_compulsory()==false)
       {return false ;}
   
    validate_profession_tax_assessment();
	var pta_no = $("#txt_pta_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
		
	var rd_constitution= '';
        for (var i=0; i < document.frm_profession_tax_assessment.rd_constitution.length; i++)
  		 {
   			if (document.frm_profession_tax_assessment.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_profession_tax_assessment.rd_constitution[i].value;
     		 }
   		}
		
		
    var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	
    var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var pan_no = $("#txt_pan_no").val();
	var professional_tax_paid_total_amount = $("#txt_professional_tax_paid_total_amount").val();
	var difference_in_amount = $("#txt_difference_in_amount").val();
	var year_of_latest_assessment = $("#txt_year_of_latest_assessment").val();
	var period1 = $("#txt_period1").val();
	var period2 = $("#txt_period2").val();
	
	
	var rd_stat_salaries_paid_monthwise= '';
        for (var i=0; i < document.frm_profession_tax_assessment.rd_stat_salaries_paid_monthwise.length; i++)
  		 {
   			if (document.frm_profession_tax_assessment.rd_stat_salaries_paid_monthwise[i].checked)
     		 {
       			 rd_stat_salaries_paid_monthwise = document.frm_profession_tax_assessment.rd_stat_salaries_paid_monthwise[i].value;
     		 }
   		}

	var rd_stat_salaries_employee= '';
        for (var i=0; i < document.frm_profession_tax_assessment.rd_stat_salaries_employee.length; i++)
  		 {
   			if (document.frm_profession_tax_assessment.rd_stat_salaries_employee[i].checked)
     		 {
       			 rd_stat_salaries_employee = document.frm_profession_tax_assessment.rd_stat_salaries_employee[i].value;
     		 }
   		}
	var number_of_employee = $("#txt_number_of_employee").val();
	
	var rd_statement_prof_tax_paid_monthwise= '';
        for (var i=0; i < document.frm_profession_tax_assessment.rd_statement_prof_tax_paid_monthwise.length; i++)
  		 {
   			if (document.frm_profession_tax_assessment.rd_statement_prof_tax_paid_monthwise[i].checked)
     		 {
       			 rd_statement_prof_tax_paid_monthwise = document.frm_profession_tax_assessment.rd_statement_prof_tax_paid_monthwise[i].value;
     		 }
   		}

	var rd_arrange_challan_prof_tax_paid_monthwise= '';
        for (var i=0; i < document.frm_profession_tax_assessment.rd_arrange_challan_prof_tax_paid_monthwise.length; i++)
  		 {
   			if (document.frm_profession_tax_assessment.rd_arrange_challan_prof_tax_paid_monthwise[i].checked)
     		 {
       			 rd_arrange_challan_prof_tax_paid_monthwise = document.frm_profession_tax_assessment.rd_arrange_challan_prof_tax_paid_monthwise[i].value;
     		 }
   		}
		
		
	var rd_copy_balance_sheet_profit_loss_account= '';
        for (var i=0; i < document.frm_profession_tax_assessment.rd_copy_balance_sheet_profit_loss_account.length; i++)
  		 {
   			if (document.frm_profession_tax_assessment.rd_copy_balance_sheet_profit_loss_account[i].checked)
     		 {
       			 rd_copy_balance_sheet_profit_loss_account = document.frm_profession_tax_assessment.rd_copy_balance_sheet_profit_loss_account[i].value;
     		 }
   		}
		
	var rd_copy_prof_tax_regi_certificate = '';
        for (var i=0; i < document.frm_profession_tax_assessment.rd_copy_prof_tax_regi_certificate.length; i++)
  		 {
   			if (document.frm_profession_tax_assessment.rd_copy_prof_tax_regi_certificate[i].checked)
     		 {

       			 rd_copy_prof_tax_regi_certificate = document.frm_profession_tax_assessment.rd_copy_prof_tax_regi_certificate[i].value;
     		 }
   		}		


    var rd_copy_challan_prof_tax_paid= '';
        for (var i=0; i < document.frm_profession_tax_assessment.rd_copy_challan_prof_tax_paid.length; i++)
  		 {
   			if (document.frm_profession_tax_assessment.rd_copy_challan_prof_tax_paid[i].checked)
     		 {
       			 rd_copy_challan_prof_tax_paid = document.frm_profession_tax_assessment.rd_copy_challan_prof_tax_paid[i].value;
     		 }
   		}		



    var estimated_charges = $("#txt_estimated_charges").val();
	
	var rd_letter_authority_form709= '';
        for (var i=0; i < document.frm_profession_tax_assessment.rd_letter_authority_form709.length; i++)
  		 {
   			if (document.frm_profession_tax_assessment.rd_letter_authority_form709[i].checked)
     		 {
       			 rd_letter_authority_form709 = document.frm_profession_tax_assessment.rd_letter_authority_form709[i].value;
     		 }
   		}		


    var any_other_information = $("#txt_any_other_information").val();
	var bill_no = $("#txt_bill_no").val();
	var bill_date = $("#txt_bill_date").val();
	var amount = $("#txt_amount").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
    var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();
	var upload_file = $("#upload_file").val();

$.post('../controller/add_profession_tax_assessment.php', {pta_no:pta_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1, address_of_business_place2:address_of_business_place2, address_of_business_place3:address_of_business_place3, address_of_business_place4:address_of_business_place4, city:city, state:state, pincode:pincode,pan_no:pan_no,professional_tax_paid_total_amount:professional_tax_paid_total_amount,difference_in_amount:difference_in_amount,year_of_latest_assessment:year_of_latest_assessment, period1:period1, period2:period2,rd_stat_salaries_paid_monthwise:rd_stat_salaries_paid_monthwise,rd_stat_salaries_employee:rd_stat_salaries_employee,number_of_employee:number_of_employee,rd_statement_prof_tax_paid_monthwise:rd_statement_prof_tax_paid_monthwise,rd_arrange_challan_prof_tax_paid_monthwise:rd_arrange_challan_prof_tax_paid_monthwise,rd_copy_balance_sheet_profit_loss_account:rd_copy_balance_sheet_profit_loss_account,rd_copy_prof_tax_regi_certificate:rd_copy_prof_tax_regi_certificate,rd_copy_challan_prof_tax_paid:rd_copy_challan_prof_tax_paid,estimated_charges:estimated_charges,rd_letter_authority_form709:rd_letter_authority_form709,any_other_information:any_other_information,bill_no:bill_no,bill_date:bill_date,amount:amount,prepared_by:prepared_by,work_done_by:work_done_by,cust_code:cust_code,year:year,upload_file:upload_file}, 
function(data){
$('#error').text(data);
});
	
	
}

//////////////////////////////////////////////////Validation for Update Profession tax assesment//////////////////////////////////
function button_enable_profession_tax_assessment()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_profession_tax_assessment');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	} 
}
///////////////////////////////////Code For Update Profession tax Assesment////////////////////////////
function update_profession_tax_assessment()
{
	
    if(validate_generic_remark_compulsory()==false)
     {return false ;}
	 
    button_enable_profession_tax_assessment();
	var pta_no = $("#txt_pta_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
		
	var rd_constitution= '';
        for (var i=0; i < document.frm_update_profession_tax_assessment.rd_constitution.length; i++)
  		 {
   			if (document.frm_update_profession_tax_assessment.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_update_profession_tax_assessment.rd_constitution[i].value;
     		 }
   		}
		
		
    var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
		
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var pan_no = $("#txt_pan_no").val();
	var professional_tax_paid_total_amount = $("#txt_professional_tax_paid_total_amount").val();
	var difference_in_amount = $("#txt_difference_in_amount").val();
	var year_of_latest_assessment = $("#txt_year_of_latest_assessment").val();
    var period1 = $("#txt_period1").val();
	var period2 = $("#txt_period2").val();

	var rd_stat_salaries_paid_monthwise= '';
        for (var i=0; i < document.frm_update_profession_tax_assessment.rd_stat_salaries_paid_monthwise.length; i++)
  		 {
   			if (document.frm_update_profession_tax_assessment.rd_stat_salaries_paid_monthwise[i].checked)
     		 {
       			 rd_stat_salaries_paid_monthwise = document.frm_update_profession_tax_assessment.rd_stat_salaries_paid_monthwise[i].value;
     		 }
   		}

	var rd_stat_salaries_employee= '';
        for (var i=0; i < document.frm_update_profession_tax_assessment.rd_stat_salaries_employee.length; i++)
  		 {
   			if (document.frm_update_profession_tax_assessment.rd_stat_salaries_employee[i].checked)
     		 {
       			 rd_stat_salaries_employee = document.frm_update_profession_tax_assessment.rd_stat_salaries_employee[i].value;
     		 }
   		}
	var number_of_employee = $("#txt_number_of_employee").val();
	var rd_statement_prof_tax_paid_monthwise= '';
        for (var i=0; i < document.frm_update_profession_tax_assessment.rd_statement_prof_tax_paid_monthwise.length; i++)
  		 {
   			if (document.frm_update_profession_tax_assessment.rd_statement_prof_tax_paid_monthwise[i].checked)
     		 {
       			 rd_statement_prof_tax_paid_monthwise = document.frm_update_profession_tax_assessment.rd_statement_prof_tax_paid_monthwise[i].value;
     		 }
   		}

	var rd_arrange_challan_prof_tax_paid_monthwise= '';
        for (var i=0; i < document.frm_update_profession_tax_assessment.rd_arrange_challan_prof_tax_paid_monthwise.length; i++)
  		 {
   			if (document.frm_update_profession_tax_assessment.rd_arrange_challan_prof_tax_paid_monthwise[i].checked)
     		 {
       			 rd_arrange_challan_prof_tax_paid_monthwise = document.frm_update_profession_tax_assessment.rd_arrange_challan_prof_tax_paid_monthwise[i].value;
     		 }
   		}
		
		
	var rd_copy_balance_sheet_profit_loss_account= '';
        for (var i=0; i < document.frm_update_profession_tax_assessment.rd_copy_balance_sheet_profit_loss_account.length; i++)
  		 {
   			if (document.frm_update_profession_tax_assessment.rd_copy_balance_sheet_profit_loss_account[i].checked)
     		 {
       			 rd_copy_balance_sheet_profit_loss_account = document.frm_update_profession_tax_assessment.rd_copy_balance_sheet_profit_loss_account[i].value;
     		 }
   		}
		
	var rd_copy_prof_tax_regi_certificate = '';
        for (var i=0; i < document.frm_update_profession_tax_assessment.rd_copy_prof_tax_regi_certificate.length; i++)
  		 {
   			if (document.frm_update_profession_tax_assessment.rd_copy_prof_tax_regi_certificate[i].checked)
     		 {
       			 rd_copy_prof_tax_regi_certificate = document.frm_update_profession_tax_assessment.rd_copy_prof_tax_regi_certificate[i].value;
     		 }
   		}		


    var rd_copy_challan_prof_tax_paid= '';
        for (var i=0; i < document.frm_update_profession_tax_assessment.rd_copy_challan_prof_tax_paid.length; i++)
  		 {
   			if (document.frm_update_profession_tax_assessment.rd_copy_challan_prof_tax_paid[i].checked)
     		 {
       			 rd_copy_challan_prof_tax_paid = document.frm_update_profession_tax_assessment.rd_copy_challan_prof_tax_paid[i].value;
     		 }
   		}		



    var estimated_charges = $("#txt_estimated_charges").val();
	
	var rd_letter_authority_form709= '';
        for (var i=0; i < document.frm_update_profession_tax_assessment.rd_letter_authority_form709.length; i++)
  		 {
   			if (document.frm_update_profession_tax_assessment.rd_letter_authority_form709[i].checked)
     		 {
       			 rd_letter_authority_form709 = document.frm_update_profession_tax_assessment.rd_letter_authority_form709[i].value;
     		 }
   		}		


    var any_other_information = $("#txt_any_other_information").val();
	var bill_no = $("#txt_bill_no").val();
	var bill_date = $("#txt_bill_date").val();
	var amount = $("#txt_amount").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();


$.post('../controller/update_profession_tax_assessment.php', {pta_no:pta_no,date:date,token_no:token_no,name_of_the_firm:name_of_the_firm,rd_constitution:rd_constitution,name_of_authorized_signatory:name_of_authorized_signatory,address_of_business_place1:address_of_business_place1, address_of_business_place2:address_of_business_place2, address_of_business_place3:address_of_business_place3, address_of_business_place4:address_of_business_place4, city:city, state:state, pincode:pincode,pan_no:pan_no,professional_tax_paid_total_amount:professional_tax_paid_total_amount,difference_in_amount:difference_in_amount,year_of_latest_assessment:year_of_latest_assessment, period1:period1, period2:period2,rd_stat_salaries_paid_monthwise:rd_stat_salaries_paid_monthwise,rd_stat_salaries_employee:rd_stat_salaries_employee,number_of_employee:number_of_employee,rd_statement_prof_tax_paid_monthwise:rd_statement_prof_tax_paid_monthwise,rd_arrange_challan_prof_tax_paid_monthwise:rd_arrange_challan_prof_tax_paid_monthwise,rd_copy_balance_sheet_profit_loss_account:rd_copy_balance_sheet_profit_loss_account,rd_copy_prof_tax_regi_certificate:rd_copy_prof_tax_regi_certificate,rd_copy_challan_prof_tax_paid:rd_copy_challan_prof_tax_paid,estimated_charges:estimated_charges,rd_letter_authority_form709:rd_letter_authority_form709,any_other_information:any_other_information,bill_no:bill_no,bill_date:bill_date,amount:amount,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});
	
	
}

///////////////////////////////////////Validation for add profession tax cancellation//////////////////////
function validate_profession_tax_cancellation()
{
      var a = document.getElementById("txt_ptc_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	  var e = document.getElementById("txt_name_of_authorized_signatory").value;
	  
	  var btn = document.getElementById("btn_profession_tax_cancellation");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='')
	  { 
	 
		btn.disabled = true;
		//btn_creat_task.style.display ='block' ;
	    //bt_save.style.display ='none';
	  }
	  else
	  {
	    btn.disabled = false;
		return false;
	  }

}

///////////////////////////////Code For Add profession tax cancellation//////////////////////////////
function add_profession_tax_cancellation()
{
     if(validate_generic_remark_compulsory()==false)
        {return false ;}
	validate_profession_tax_cancellation();
    var ptc_no = $("#txt_ptc_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_firm = $("#txt_name_of_the_firm").val();
	var late_cancellation_interst = $("#txt_late_cancellation_interst").val();
	
    var radio_constitution = '';
		for (var i=0; i < document.frm_add_profession_tax_cancellation.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_profession_tax_cancellation.rd_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_add_profession_tax_cancellation.rd_constitution[i].value;
     		 }
   		}
			 		 
	var name_authorised_signatory = $("#txt_name_of_authorized_signatory").val();	
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
    var pan_no = $("#txt_pan_no").val();
	
	var prof_tax_reg_no = '';
		for (var i=0; i < document.frm_add_profession_tax_cancellation.rdb_prof_tax_reg_no.length; i++)
  		 {
   			if (document.frm_add_profession_tax_cancellation.rdb_prof_tax_reg_no[i].checked)
     		 {
       			 prof_tax_reg_no = document.frm_add_profession_tax_cancellation.rdb_prof_tax_reg_no[i].value;
     		 }
   		}
		
		
		var closure_of_shop_act = '';
		for (var i=0; i < document.frm_add_profession_tax_cancellation.rdb_closure_of_shop_act.length; i++)
  		 {
   			if (document.frm_add_profession_tax_cancellation.rdb_closure_of_shop_act[i].checked)
     		 {
       			 closure_of_shop_act = document.frm_add_profession_tax_cancellation.rdb_closure_of_shop_act[i].value;
     		 }
   		}
		
   		
	var cross_65_year_age = '';
		
   			if (document.frm_add_profession_tax_cancellation.cross_65_year_age.checked == true)
     		 {
       			 cross_65_year_age = document.frm_add_profession_tax_cancellation.cross_65_year_age.value;
     		 }	
	
	var close_bussiness_activity = '';
		
   			if (document.frm_add_profession_tax_cancellation.close_bussiness_activity.checked == true)
     		 {
       			 close_bussiness_activity = document.frm_add_profession_tax_cancellation.close_bussiness_activity.value;
     		 }	
			 
	var any_other_reasion = '';
		
   			if (document.frm_add_profession_tax_cancellation.any_other_reasion.checked == true)
     		 {
       			 any_other_reasion = document.frm_add_profession_tax_cancellation.any_other_reasion.value;
     		 }	
	
	var other_reson_details = $("#txt_other_reson_details").val();
	
	 var original_registration = '';
		for (var i=0; i < document.frm_add_profession_tax_cancellation.rd_original_registration.length; i++)
  		 {
   			if (document.frm_add_profession_tax_cancellation.rd_original_registration[i].checked)
     		 {
       			 original_registration = document.frm_add_profession_tax_cancellation.rd_original_registration[i].value;
     		 }
   		}
	
	var estimated_charges = $("#txt_estimated_charges").val();
	
	var rd_reasion_cancellation_of_registration = '';
		for (var i=0; i < document.frm_add_profession_tax_cancellation.rd_reasion_cancellation_of_registration.length; i++)
  		 {
   			if (document.frm_add_profession_tax_cancellation.rd_reasion_cancellation_of_registration[i].checked)
     		 {
       			 rd_reasion_cancellation_of_registration = document.frm_add_profession_tax_cancellation.rd_reasion_cancellation_of_registration[i].value;
     		 }
   		}


    var reasion_cancellation_of_registration = $("#txt_reasion_cancellation_of_registration").val();
	
	
	var radio_type_registration = '';
        for (var i=0; i < document.frm_add_profession_tax_cancellation.radio_type_registration.length; i++)
  		 {
   			if (document.frm_add_profession_tax_cancellation.radio_type_registration[i].checked)
     		 {
       			 radio_type_registration = document.frm_add_profession_tax_cancellation.radio_type_registration[i].value;
     		 }
   		}
	
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();
	//var upload_file = $("#upload_file").val();
$.post('../controller/add_profession_tax_cancellation.php', {
ptc_no:ptc_no,date:date,token_no:token_no,name_firm:name_firm,late_cancellation_interst:late_cancellation_interst,radio_constitution:radio_constitution,name_authorised_signatory:name_authorised_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2, address_of_business_place3:address_of_business_place3, address_of_business_place4:address_of_business_place4, city:city, state:state, pincode:pincode,pan_no:pan_no,prof_tax_reg_no:prof_tax_reg_no,closure_of_shop_act:closure_of_shop_act,cross_65_year_age:cross_65_year_age,close_bussiness_activity:close_bussiness_activity,any_other_reasion:any_other_reasion,other_reson_details:other_reson_details,original_registration:original_registration,estimated_charges:estimated_charges,reasion_cancellation_of_registration:reasion_cancellation_of_registration,radio_type_registration:radio_type_registration,prepared_by:prepared_by,work_done_by:work_done_by,cust_code:cust_code,year:year,rd_reasion_cancellation_of_registration:rd_reasion_cancellation_of_registration}, 
function(data){
$('#error').text(data);
});
	
	
}
/////////////////////////////////////////validation for update Profession tax cancellation//////////////////////
function button_enable_update_profession_tax_cancellation()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_profession_tax_cancellation');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
 
}
/////////////////////////////////////Code For Update profession tax Cancellation///////////////////////////////////
function update_profession_tax_cancellation(){
      if(validate_generic_remark_compulsory()==false)
        {return false ;}
 	button_enable_update_profession_tax_cancellation();
    var ptc_no = $("#txt_ptc_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_firm = $("#txt_name_firm").val();
	var late_cancellation_interst = $("#txt_late_cancellation_interst").val();
	
   var radio_constitution = '';
		for (var i=0; i < document.frm_update_profession_tax_cancellation.rd_constitution.length; i++)
  		 {
   			if (document.frm_update_profession_tax_cancellation.rd_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_update_profession_tax_cancellation.rd_constitution[i].value;
     		 }
   		}

			 		 
	var name_authorised_signatory = $("#txt_name_authorised_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
    var pan_no = $("#txt_pan_no").val();
	
	var prof_tax_reg_no = '';
		for (var i=0; i < document.frm_update_profession_tax_cancellation.rdb_prof_tax_reg_no.length; i++)
  		 {
   			if (document.frm_update_profession_tax_cancellation.rdb_prof_tax_reg_no[i].checked)
     		 {
       			 prof_tax_reg_no = document.frm_update_profession_tax_cancellation.rdb_prof_tax_reg_no[i].value;
     		 }
   		}
		
		
		var closure_of_shop_act = '';
		for (var i=0; i < document.frm_update_profession_tax_cancellation.rdb_closure_of_shop_act.length; i++)
  		 {
   			if (document.frm_update_profession_tax_cancellation.rdb_closure_of_shop_act[i].checked)
     		 {
       			 closure_of_shop_act = document.frm_update_profession_tax_cancellation.rdb_closure_of_shop_act[i].value;
     		 }
   		}
   		
	var cross_65_year_age = '';
		
   			if (document.frm_update_profession_tax_cancellation.cross_65_year_age.checked == true)
     		 {
       			 cross_65_year_age = document.frm_update_profession_tax_cancellation.cross_65_year_age.value;
     		 }	
	
	var close_bussiness_activity = '';
		
   			if (document.frm_update_profession_tax_cancellation.close_bussiness_activity.checked == true)
     		 {
       			 close_bussiness_activity = document.frm_update_profession_tax_cancellation.close_bussiness_activity.value;
     		 }	
			 
	var any_other_reasion = '';
		
   			if (document.frm_update_profession_tax_cancellation.any_other_reasion.checked == true)
     		 {
       			 any_other_reasion = document.frm_update_profession_tax_cancellation.any_other_reasion.value;
     		 }	
	var other_reson_details = $("#txt_other_reson_details").val();
	var original_registration = '';
		for (var i=0; i < document.frm_update_profession_tax_cancellation.rd_original_registration.length; i++)
  		 {
   			if (document.frm_update_profession_tax_cancellation.rd_original_registration[i].checked)
     		 {
       			 original_registration = document.frm_update_profession_tax_cancellation.rd_original_registration[i].value;
     		 }
   		}
	

	var estimated_charges = $("#txt_estimated_charges").val();
	
	var rd_reasion_cancellation_of_registration = '';
		for (var i=0; i < document.frm_update_profession_tax_cancellation.rd_reasion_cancellation_of_registration.length; i++)
  		 {
   			if (document.frm_update_profession_tax_cancellation.rd_reasion_cancellation_of_registration[i].checked)
     		 {
       			 rd_reasion_cancellation_of_registration = document.frm_update_profession_tax_cancellation.rd_reasion_cancellation_of_registration[i].value;
     		 }
   		}

	
	var reasion_cancellation_of_registration = $("#txt_reasion_cancellation_of_registration").val();
	
	
	var radio_type_registration = '';
        for (var i=0; i < document.frm_update_profession_tax_cancellation.radio_type_registration.length; i++)
  		 {
   			if (document.frm_update_profession_tax_cancellation.radio_type_registration[i].checked)
     		 {
       			 radio_type_registration = document.frm_update_profession_tax_cancellation.radio_type_registration[i].value;
     		 }
   		}
	
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
$.post('../controller/update_profession_tax_cancellation.php', {
ptc_no:ptc_no,date:date,token_no:token_no,name_firm:name_firm,late_cancellation_interst:late_cancellation_interst,radio_constitution:radio_constitution,name_authorised_signatory:name_authorised_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2, address_of_business_place3:address_of_business_place3, address_of_business_place4:address_of_business_place4, city:city, state:state, pincode:pincode,pan_no:pan_no,prof_tax_reg_no:prof_tax_reg_no,closure_of_shop_act:closure_of_shop_act,cross_65_year_age:cross_65_year_age,close_bussiness_activity:close_bussiness_activity,any_other_reasion:any_other_reasion,other_reson_details:other_reson_details,original_registration:original_registration,estimated_charges:estimated_charges,reasion_cancellation_of_registration:reasion_cancellation_of_registration,radio_type_registration:radio_type_registration,prepared_by:prepared_by,work_done_by:work_done_by,rd_reasion_cancellation_of_registration:rd_reasion_cancellation_of_registration}, 
function(data){
$('#error').text(data);
});
	
	
}

///////////////////////////////////////////////////Taxation Department////////////////////////////////////////////
//////////////////////////////////////Validation for Add Reciept and payment///////////////////////////////////////
function validate_tax_payment_register()
{
	  var d= '';
        for (var i=0; i < document.frm_add_tax_payment_register.rd_payment_details.length; i++)
  		 {
   			if (document.frm_add_tax_payment_register.rd_payment_details[i].checked)
     		 {
       			 d = document.frm_add_tax_payment_register.rd_payment_details[i].value;
     		 }
   		}
		//alert(d);
	  var e = document.getElementById("txt_cin_no").value;
	  var f = document.getElementById("txt_name_client").value;
	  var g = document.getElementById("txt_company").value;
	  
	  
	  var btn = document.getElementById("btn_tax_payment_register");
	 // alert("test");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	
	  if(/*a!='' && b!='' && c!='select' &&*/ e!='select' && d!='' && f!='' && g!='')
	  { 
		
	    var payment_details= '';
        for (var i=0; i < document.frm_add_tax_payment_register.rd_payment_details.length; i++)
  		 {
   			if (document.frm_add_tax_payment_register.rd_payment_details[i].checked)
     		 {
       			 payment_details = document.frm_add_tax_payment_register.rd_payment_details[i].value;
     		 }
   		}
	  
	   		btn.disabled = true;
	  }
	  else
	  {
		alert("Required Field Can't Be Left Blank");
	    btn.disabled = false;
	  }

}
/////////////////////////////////////Code For Add Receipt and Payment////////////////////////////////////////////
function add_tax_payment_register()
{
	if(validate_generic_remark_compulsory()==false)
      {return false ;}
	  
    validate_tax_payment_register();
	var tpr_no = $("#txt_tpr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	
	var payment_details= '';
        for (var i=0; i < document.frm_add_tax_payment_register.rd_payment_details.length; i++)
  		 {
   			if (document.frm_add_tax_payment_register.rd_payment_details[i].checked)
     		 {
       			 payment_details = document.frm_add_tax_payment_register.rd_payment_details[i].value;
     		 }
   		}
	
    var cin_no = $("#txt_cin_no").val();
	
	var period = $("#txt_period").val();
	var period_to = $("#txt_period_to").val();
	
	var name_client = $("#txt_name_client").val();
	
	var company = $("#txt_company").val();
	
	var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();
	var pan_number = $("#txt_pan_number").val();
	
	var income_tax = $("#txt_income_tax").val();
	var vat = $("#txt_vat").val();
	
    var service_tax = $("#txt_service_tax").val();
	var tds = $("#txt_tds").val();
	var prof_tax = $("#txt_prof_tax").val();
	
	var interest = $("#txt_interest").val();
	var e_payment_charges = $("#txt_e_payment_charges").val();
	var fees_other = $("#txt_fees_other").val();
	var total = $("#txt_total").val();
	var cheque_number = $("#txt_cheque_number").val();
	var cheque_date = $("#txt_cheque_date").val();
	
	var bank = $("#txt_bank").val();
	var branch = $("#txt_branch").val();
	var receiver = $("#txt_receiver").val();
	var attended_by = $("#txt_attended_by").val();
	var authorised_by = $("#txt_authorised_by").val();
    var grand_total = $("#txt_grand_total").val();
	var payment_total = $("#txt_payment_total").val();
	var net_amount = $("#txt_net_amount").val();
	
	
	var table = document.getElementById('table_tax_payment');
      var rowCount = table.rows.length;
		
	    
		var sr_no = new Array();
		var task_name = new Array();
		var period_from_reciept = new Array();
		var period_to_reciept = new Array();
		var task_amount = new Array();
		var interst_amount = new Array();
		var e_payment = new Array();
		var fees = new Array();
		var misc = new Array();
		var total = new Array();
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
			    var txtBox7 = row.cells[7].childNodes[0].value;
				var txtBox8 = row.cells[8].childNodes[0].value;
				var txtBox9 = row.cells[9].childNodes[0].value;
				var txtBox10 = row.cells[10].childNodes[0].value;
			
				
				
	  
	  			  sr_no.push(txtBox1);
	              task_name.push(txtBox2);
				  period_from_reciept.push(txtBox3);
				  period_to_reciept.push(txtBox4);
				  task_amount.push(txtBox5);
				  interst_amount.push(txtBox6);
				  e_payment.push(txtBox7);
				  fees.push(txtBox8);
				  misc.push(txtBox9);
				  total.push(txtBox10);
				 


				}
				
				
		  var table = document.getElementById('table_tax_payment_amount');
       var rowCount = table.rows.length;
		
	    
		var sr_no1 = new Array();
		var task_name1 = new Array();
		var from_period_payment = new Array();
		var to_period_payment = new Array();
		var payment_amount = new Array();
		var payment_interest_amount = new Array();
		var total_payment_amount = new Array();
		var payment_date = new Array();
		var cin_number = new Array();
		
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				var txtBox7 = row.cells[7].childNodes[0].value;
				var txtBox8 = row.cells[8].childNodes[0].value;
				var txtBox9 = row.cells[9].childNodes[0].value;
				
			
				
				
	  
	  			  sr_no1.push(txtBox1);
	              task_name1.push(txtBox2);
				  from_period_payment.push(txtBox3);
				  to_period_payment.push(txtBox4);
				  payment_amount.push(txtBox5);
				  payment_interest_amount.push(txtBox6);
				  total_payment_amount.push(txtBox7);
                  payment_date.push(txtBox8);
				  cin_number.push(txtBox9);

				}
				
	
//	var upload_file = $("#upload_file").val();
 
$.post('../controller/add_tax_payment_register.php', {tpr_no:tpr_no,date:date,token_no:token_no,payment_details:payment_details,cin_no:cin_no,period:period,period_to:period_to,name_client:name_client,company:company,cust_code:cust_code,year:year,pan_number:pan_number,income_tax:income_tax,vat:vat,service_tax:service_tax,tds:tds,prof_tax:prof_tax,interest:interest,e_payment_charges:e_payment_charges,fees_other:fees_other,total:total,cheque_number:cheque_number,cheque_date:cheque_date,bank:bank,branch:branch,receiver:receiver,attended_by:attended_by,authorised_by:authorised_by,grand_total:grand_total,'sr_no[]':sr_no,'task_name[]':task_name,'period_from_reciept[]':period_from_reciept,'period_to_reciept[]':period_to_reciept,'task_amount[]':task_amount,'interst_amount[]':interst_amount,'e_payment[]':e_payment,'fees[]':fees,'misc[]':misc,'total[]':total,'sr_no1[]':sr_no1,'task_name1[]':task_name1,'from_period_payment[]':from_period_payment,'to_period_payment[]':to_period_payment,'payment_amount[]':payment_amount,'payment_interest_amount[]':payment_interest_amount,'total_payment_amount[]':total_payment_amount,'payment_date[]':payment_date,'cin_number[]':cin_number,payment_total:payment_total,net_amount:net_amount}, 
function(data){
$('#error').text(data);
});
	
	
}

//////////////////////////////////////Validation for Update Receipt and payment////////////////////
function button_enable_tax_payment_register()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_tax_payment_register');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
///////////////////////////////Code ofr Update Receipt and Payment///////////////////////////

function update_tax_payment_register()
{
   if(validate_generic_remark_compulsory()==false)
      {return false ;}
	  
   button_enable_tax_payment_register();
   
	var tpr_no = $("#txt_tpr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var payment_details;
        for (var i=0; i < document.frm_update_tax_payment_register.rd_payment_details.length; i++)
  		 {
   			if (document.frm_update_tax_payment_register.rd_payment_details[i].checked)
     		 {
       			 payment_details = document.frm_update_tax_payment_register.rd_payment_details[i].value;
     		 }
   		}
				
    var cin_no = $("#txt_cin_no").val();
	
	var period = $("#txt_period").val();
	var period_to = $("#txt_period_to").val();
	var name_client = $("#txt_name_client").val();
	
	var company = $("#txt_company").val();
	
	var year = $("#txt_finacial_year").val();
	var pan_number = $("#txt_pan_number").val();
	
	var income_tax = $("#txt_income_tax").val();
	var vat = $("#txt_vat").val();
	
    var service_tax = $("#txt_service_tax").val();
	var tds = $("#txt_tds").val();
	var prof_tax = $("#txt_prof_tax").val();
	
	var interest = $("#txt_interest").val();
	var e_payment_charges = $("#txt_e_payment_charges").val();
	var fees_other = $("#txt_fees_other").val();
	var total = $("#txt_total").val();
	var cheque_number = $("#txt_cheque_number").val();
	var cheque_date = $("#txt_cheque_date").val();
	
	var bank = $("#txt_bank").val();
	var branch = $("#txt_branch").val();
	var receiver = $("#txt_receiver").val();
	var attended_by = $("#txt_attended_by").val();
	var authorised_by = $("#txt_authorised_by").val();
    var grand_total = $("#txt_grand_total").val();
	var payment_total = $("#txt_payment_total").val();
	var net_amount = $("#txt_net_amount").val();
	
	var table = document.getElementById('table_tax_payment');
      var rowCount = table.rows.length;
		
	    
		var sr_no = new Array();
		var task_name = new Array();
		var period_from_reciept = new Array();
		var period_to_reciept = new Array();
		var task_amount = new Array();
		var interst_amount = new Array();
		var e_payment = new Array();
		var fees = new Array();
		var misc = new Array();
		var total = new Array();
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
			    var txtBox7 = row.cells[7].childNodes[0].value;
				var txtBox8 = row.cells[8].childNodes[0].value;
				var txtBox9 = row.cells[9].childNodes[0].value;
				var txtBox10 = row.cells[10].childNodes[0].value;
			
				
				
	  
	  			  sr_no.push(txtBox1);
	              task_name.push(txtBox2);
				  period_from_reciept.push(txtBox3);
				  period_to_reciept.push(txtBox4);
				  task_amount.push(txtBox5);
				  interst_amount.push(txtBox6);
				  e_payment.push(txtBox7);
				  fees.push(txtBox8);
				  misc.push(txtBox9);
				  total.push(txtBox10);
				 


				}
				
              
	   var table = document.getElementById('table_tax_payment_amount');
       var rowCount = table.rows.length;
		
	    
		var sr_no1 = new Array();
		var task_name1 = new Array();
		var from_period_payment = new Array();
		var to_period_payment = new Array();
		var payment_amount = new Array();
		var payment_interest_amount = new Array();
		var total_payment_amount = new Array();
		var payment_date = new Array();
		var cin_number = new Array();
		
	
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				var txtBox6 = row.cells[6].childNodes[0].value;
				var txtBox7 = row.cells[7].childNodes[0].value;
				var txtBox8 = row.cells[8].childNodes[0].value;
				var txtBox9 = row.cells[9].childNodes[0].value;
				
			
				
				
	  
	  			  sr_no1.push(txtBox1);
	              task_name1.push(txtBox2);
				  from_period_payment.push(txtBox3);
				  to_period_payment.push(txtBox4);
				  payment_amount.push(txtBox5);
				  payment_interest_amount.push(txtBox6);
				  total_payment_amount.push(txtBox7);
                  payment_date.push(txtBox8);
				  cin_number.push(txtBox9);

				}
				
			  
$.post('../controller/update_tax_payment_register.php', {tpr_no:tpr_no,date:date,token_no:token_no,payment_details:payment_details,cin_no:cin_no,period:period,period_to:period,name_client:name_client,company:company,year:year,pan_number:pan_number,income_tax:income_tax,vat:vat,service_tax:service_tax,tds:tds,prof_tax:prof_tax,interest:interest,e_payment_charges:e_payment_charges,fees_other:fees_other,total:total,cheque_number:cheque_number,cheque_date:cheque_date,bank:bank,branch:branch,receiver:receiver,attended_by:attended_by,authorised_by:authorised_by,grand_total:grand_total,'sr_no[]':sr_no,'task_name[]':task_name,' period_from_reciept[]': period_from_reciept,'period_to_reciept':period_from_reciept,'task_amount[]':task_amount,'interst_amount[]':interst_amount,'e_payment[]':e_payment,'fees[]':fees,'misc[]':misc,'total[]':total,'sr_no1[]':sr_no1,'task_name1[]':task_name1,'from_period_payment[]':from_period_payment,'to_period_payment[]':to_period_payment,'payment_amount[]':payment_amount,'payment_interest_amount[]':payment_interest_amount,'total_payment_amount[]':total_payment_amount,'payment_date[]':payment_date,'cin_number[]':cin_number,payment_total:payment_total,net_amount:net_amount}, 
function(data){
$('#error').text(data);
});

	
}

/////////////////////////////////////////////Accounts Department////////////////////
////////////////////////////////////////////validation Tentitive balance sheet//////////////////////
function validate_tantative_project_balance_sheet()//in use
{
	//alert("here");
	  /*var a = document.getElementById("txt_pa_no").value;
	  var b = document.getElementById("txt_date").value;*/
	  var c = document.getElementById("txt_name_of_authorized_signatory").value;
	  var d = document.getElementById("txt_name_of_the_firm").value;
	
	  var btn = document.getElementById("btn_add_tantative_project_balance_sheet");
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  if(c!='' && d!='')
	  { 
	   btn.disabled = true;
	  // btn_creat_task.style.display ='block' ;//add this
	  // bt_save.style.display ='none';//two line for enable button 
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}
/////////////////////////////add Tentitive Balance sheet //////////////////
function add_tantative_project_balance_sheet()
{
	if(validate_generic_remark_compulsory()==false)
      {return false ;}
   
	validate_tantative_project_balance_sheet();
	var tpbs_no = $("#txt_tpbs_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var rd_constitution= '';
        for (var i=0; i < document.frm_add_tantative_project_balance_sheet.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_tantative_project_balance_sheet.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_add_tantative_project_balance_sheet.rd_constitution[i].value;
     		 }
   		}
	
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
		
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var period1 = $("#txt_period1").val();
	var period2 = $("#txt_period2").val();
	var completion_date_stated=$("#txt_completion_date_stated").val();
	var latest_balance_sheet_date=$("#txt_latest_balance_sheet_date").val();
	var tentative_balance_sheet_to_be_submitted=$("#txt_tentative_balance_sheet_to_be_submitted").val();
	
	var rd_requirment= '';
        for (var i=0; i < document.frm_add_tantative_project_balance_sheet.rd_requirment.length; i++)
  		 {
   			if (document.frm_add_tantative_project_balance_sheet.rd_requirment[i].checked)
     		 {
       			 rd_requirment = document.frm_add_tantative_project_balance_sheet.rd_requirment[i].value;
     		 }
   		}
		
	var requirment_other = $("#txt_requirment_other").val();
	var rd_asset_purchase_quotation= '';
        for (var i=0; i < document.frm_add_tantative_project_balance_sheet.rd_asset_purchase_quotation.length; i++)
  		 {
   			if (document.frm_add_tantative_project_balance_sheet.rd_asset_purchase_quotation[i].checked)
     		 {
       			 rd_asset_purchase_quotation = document.frm_add_tantative_project_balance_sheet.rd_asset_purchase_quotation[i].value;
     		 }
   		}
		
	var margin = $("#txt_margin").val();
	var rate_of_interest = $("#txt_rate_of_interest").val();
	var stock_in_hand = $("#txt_stock_in_hand").val();
	var sundry_debtors = $("#txt_sundry_debtors").val();
	var sundry_creditors = $("#txt_sundry_creditors").val();
	var existing_turnover = $("#txt_existing_turnover").val();
    var proposed_turnover = $("#txt_proposed_turnover").val();	
	var bill_number = $("#txt_bill_number").val();	
	var bill_date = $("#txt_bill_date").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
   
   var pan_no = $("#txt_pan_no").val();
   var financial_year = $("#txt_finacial_year").val();
   var cust_code=$("#txt_client_code").val();
   
   
$.post('../controller/add_tantative_project_balance_sheet.php', {tpbs_no:tpbs_no, date:date, token_no:token_no, name_of_the_firm:name_of_the_firm, rd_constitution:rd_constitution, name_of_authorized_signatory:name_of_authorized_signatory, address_of_business_place1:address_of_business_place1, address_of_business_place2:address_of_business_place2, address_of_business_place3:address_of_business_place3, address_of_business_place4:address_of_business_place4, city:city, state:state, pincode:pincode,completion_date_stated:completion_date_stated,latest_balance_sheet_date:latest_balance_sheet_date,tentative_balance_sheet_to_be_submitted:tentative_balance_sheet_to_be_submitted,period1:period1, period2:period2, rd_requirment:rd_requirment, requirment_other:requirment_other,rd_asset_purchase_quotation:rd_asset_purchase_quotation,margin:margin,rate_of_interest:rate_of_interest,stock_in_hand:stock_in_hand,sundry_debtors:sundry_debtors,sundry_creditors:sundry_creditors,existing_turnover:existing_turnover,proposed_turnover:proposed_turnover,bill_number:bill_number,bill_date:bill_date,prepared_by:prepared_by,work_done_by:work_done_by,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code},
function(data){
$('#error').text(data);
});
}

//////////////////////////////////////Validation for update tentitive balance sheet/////////////////////
function button_enable_tantative_project_balance_sheet()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_tantative_project_balance_sheet');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
/////////////////////////////////////////Code For Update tentitive balance sheet////////////////

function update_tantative_project_balance_sheet()
{
	if(validate_generic_remark_compulsory()==false)
       {return false ;}
   
	button_enable_tantative_project_balance_sheet();
	
	var tpbs_no = $("#txt_tpbs_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_firm = $("#txt_name_of_the_firm").val();
	var rd_constitution= '';
        for (var i=0; i < document.frm_update_tantative_project_balance_sheet.rd_constitution.length; i++)
  		 {
   			if (document.frm_update_tantative_project_balance_sheet.rd_constitution[i].checked)
     		 {
       			 rd_constitution = document.frm_update_tantative_project_balance_sheet.rd_constitution[i].value;
     		 }
   		}
	
	var name_of_authorized_signatory = $("#txt_name_of_authorized_signatory").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
		
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	
	var completion_date_stated=$("#txt_completion_date_stated").val();
	var latest_balance_sheet_date=$("#txt_latest_balance_sheet_date").val();
	var tentative_balance_sheet_to_be_submitted=$("#txt_tentative_balance_sheet_to_be_submitted").val();
	
	var pincode = $("#txt_pincode").val();
	var period1 = $("#txt_period1").val();
	var period2 = $("#txt_period2").val();
	
	var rd_requirment= '';
        for (var i=0; i < document.frm_update_tantative_project_balance_sheet.rd_requirment.length; i++)
  		 {
   			if (document.frm_update_tantative_project_balance_sheet.rd_requirment[i].checked)
     		 {
       			 rd_requirment = document.frm_update_tantative_project_balance_sheet.rd_requirment[i].value;
     		 }
   		}
		
	var requirment_other = $("#txt_requirment_other").val();
	var rd_asset_purchase_quotation= '';
        for (var i=0; i < document.frm_update_tantative_project_balance_sheet.rd_asset_purchase_quotation.length; i++)
  		 {
   			if (document.frm_update_tantative_project_balance_sheet.rd_asset_purchase_quotation[i].checked)
     		 {
       			 rd_asset_purchase_quotation = document.frm_update_tantative_project_balance_sheet.rd_asset_purchase_quotation[i].value;
     		 }
   		}
		
	var margin = $("#txt_margin").val();
	var rate_of_interest = $("#txt_rate_of_interest").val();
	var stock_in_hand = $("#txt_stock_in_hand").val();
	var sundry_debtors = $("#txt_sundry_debtors").val();
	var sundry_creditors = $("#txt_sundry_creditors").val();
	var existing_turnover = $("#txt_existing_turnover").val();
    var proposed_turnover = $("#txt_proposed_turnover").val();	
	var bill_number = $("#txt_bill_number").val();	
	var bill_date = $("#txt_bill_date").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
   
   var pan_no = $("#txt_pan_no").val();
   var financial_year = $("#txt_finacial_year").val();
   var cust_code = $("#txt_cust_code").val();
   
$.post('../controller/update_tantative_project_balance_sheet.php', {tpbs_no:tpbs_no, date:date, token_no:token_no, name_of_the_firm:name_of_the_firm, rd_constitution:rd_constitution, name_of_authorized_signatory:name_of_authorized_signatory, address_of_business_place1:address_of_business_place1, address_of_business_place2:address_of_business_place2, address_of_business_place3:address_of_business_place3, address_of_business_place4:address_of_business_place4, city:city, state:state, pincode:pincode, completion_date_stated:completion_date_stated,latest_balance_sheet_date:latest_balance_sheet_date,tentative_balance_sheet_to_be_submitted:tentative_balance_sheet_to_be_submitted, period1:period1 ,period2:period2,rd_requirment:rd_requirment, requirment_other:requirment_other,rd_asset_purchase_quotation:rd_asset_purchase_quotation,margin:margin,rate_of_interest:rate_of_interest,stock_in_hand:stock_in_hand,sundry_debtors:sundry_debtors,sundry_creditors:sundry_creditors,existing_turnover:existing_turnover,proposed_turnover:proposed_turnover,bill_number:bill_number,bill_date:bill_date,prepared_by:prepared_by,work_done_by:work_done_by,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code},
function(data){
$('#error').text(data);
});
}

////////////////////////////Validation for add private company/////////////////////////
function validate_private_limited_company_regi()
{
	
	  var a = document.getElementById("txt_plcr_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_proposed_name_of_company").value;
	  var e = document.getElementById("txt_number_of_directors").value;
	  var f = document.getElementById("txt_address_of_business_place1").value;
	  var g = document.getElementById("txt_main_obj_pro_company").value;

	  var btn = document.getElementById("btn_private_limited_company_regi");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
		
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='')
	  { 
	   btn.disabled = true;
	   //btn_creat_task.style.display ='block' ;
	   //bt_save.style.display ='none';
	  
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}

/////////////////////////////////////Code For add pvt ltd comny//////////////////////////////
function add_private_limited_company_regi()
{
	if(validate_generic_remark_compulsory()==false)
       {return false ;}
   
	validate_private_limited_company_regi();
	var plcr_no = $("#txt_plcr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var proposed_name_of_company = $("#txt_proposed_name_of_company").val();
	var alternative_name_company1 = $("#txt_alternative_name_company1").val();
	var alternative_name_company2 = $("#txt_alternative_name_company2").val();
	var alternative_name_company3 = $("#txt_alternative_name_company3").val();
	var alternative_name_company4 = $("#txt_alternative_name_company4").val();
	var alternative_name_company5 = $("#txt_alternative_name_company5").val();
	
	var number_of_directors = $("#txt_number_of_directors").val();
    
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();
	var pan_no=$("#txt_pan_number").val();
	
	var near_police_station_address1 = $("#txt_near_police_station_address1").val();
	var near_police_station_address2 = $("#txt_near_police_station_address2").val();
	var near_police_station_address3 = $("#txt_near_police_station_address3").val();
	var near_police_station_address4 = $("#txt_near_police_station_address4").val();
	var near_police_station_city = $("#txt_near_police_station_city").val();
	var near_police_station_state = $("#txt_near_police_station_state").val();
	var near_police_station_pin_code = $("#txt_near_police_station_pin_code").val();   
	
	var main_obj_pro_company = $("#txt_main_obj_pro_company").val();
	
	//if owned
	var electricity_bill_owned = '';
		
   			if (document.frm_private_company_registration.electricity_bill_owned.checked == true)
     		 {
       			 electricity_bill_owned = document.frm_private_company_registration.electricity_bill_owned.value;
     		 }
   		
	var muncipal_tax_reciept_owned = '';
		
   			if (document.frm_private_company_registration.muncipal_tax_reciept_owned.checked == true)
     		 {
       			 muncipal_tax_reciept_owned = document.frm_private_company_registration.muncipal_tax_reciept_owned.value;
     		 }	
		
	var passport_owned = '';
		
   			if (document.frm_private_company_registration.passport_owned.checked == true)
     		 {
       			 passport_owned = document.frm_private_company_registration.passport_owned.value;
     		 }
   		
	var driving_license_owned = '';
		
   			if (document.frm_private_company_registration.driving_license_owned.checked == true)
     		 {
       			 driving_license_owned = document.frm_private_company_registration.driving_license_owned.value;
     		 }	
	
	var election_card_owned = '';
		
   			if (document.frm_private_company_registration.election_card_owned.checked == true)
     		 {
       			 election_card_owned = document.frm_private_company_registration.election_card_owned.value;
     		 }	
		
	var other_owned = '';
		
   			if (document.frm_private_company_registration.other_owned.checked == true)
     		 {
       			 other_owned = document.frm_private_company_registration.other_owned.value;
     		 }	
			 
	var txt_other_owned = $("#txt_other_owned").val();	
		
	//if rented
	
	var electricity_bill_rented = '';
		
   			if (document.frm_private_company_registration.electricity_bill_rented.checked == true)
     		 {
       			 electricity_bill_rented = document.frm_private_company_registration.electricity_bill_rented.value;
     		 }	
			 
			 
	var muncipal_tax_reciept_rented = '';
		
   			if (document.frm_private_company_registration.muncipal_tax_reciept_rented.checked == true)
     		 {
       			 muncipal_tax_reciept_rented = document.frm_private_company_registration.muncipal_tax_reciept_rented.value;
     		 }	
			 		
					
	var certificate_rented = '';
		
   			if (document.frm_private_company_registration.certificate_rented.checked == true)
     		 {
       			 certificate_rented = document.frm_private_company_registration.certificate_rented.value;
     		 }
		
    var other_rented = '';
		
   			if (document.frm_private_company_registration.other_rented.checked == true)
     		 {
       			 other_rented = document.frm_private_company_registration.other_rented.value;
     		 }	
			 
	var txt_other_rented = $("#txt_other_rented").val();
	
	
	var nature_of_bussiness = $("#txt_nature_of_bussiness").val();
	var estimated_charges = $("#txt_estimated_charges").val();
	var pro_autho_capital = $("#txt_pro_autho_capital").val();
	
	var pan_of_all_directors = '';
        for (var i=0; i < document.frm_private_company_registration.rd_pan_of_all_directors.length; i++)
  		 {
   			if (document.frm_private_company_registration.rd_pan_of_all_directors[i].checked)
     		 {
       			 pan_of_all_directors = document.frm_private_company_registration.rd_pan_of_all_directors[i].value;
     		 }
   		}

	
	var radio_photographs_directors = '';
        for (var i=0; i < document.frm_private_company_registration.radio_photographs_directors.length; i++)
  		 {
   			if (document.frm_private_company_registration.radio_photographs_directors[i].checked)
     		 {
       			 radio_photographs_directors = document.frm_private_company_registration.radio_photographs_directors[i].value;
     		 }
   		}

	var director_share = '';
        for (var i=0; i < document.frm_private_company_registration.rd_director_share.length; i++)
  		 {
   			if (document.frm_private_company_registration.rd_director_share[i].checked)
     		 {
       			 director_share = document.frm_private_company_registration.rd_director_share[i].value;
     		 }
   		}	
	var director_share_text = $("#txt_director_share_text").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var cust_code=$("#txt_client_code").val();
    var year=$("#txt_finacial_year").val();
   //////////////////////////////////////////////
     //var reason_for_selecting_the_above_name=$("#txt_reason_for_selecting_the_above_name").val();
	 var type_of_company=$("#cmb_type_of_company").val();
	 
	 var public_private = '';
        for (var i=0; i < document.frm_private_company_registration.rdb_public_private.length; i++)
  		 {
   			if (document.frm_private_company_registration.rdb_public_private[i].checked)
     		 {
       			 public_private = document.frm_private_company_registration.rdb_public_private[i].value;
     		 }
   		}	
	 
	 var category_of_company=$("#cmb_category_of_company").val();
     var sub_category_of_company=$("#cmb_sub_category_of_company").val();
     var other_objects_of_the_businiess=$("#txt_other_objects_of_the_businiess").val();
	 var paid_up_capital_of_company=$("#txt_paid_up_capital_of_company").val();
	 var face_value_per_share=$("#txt_face_value_per_share").val();		 
   
     var noc_by_directors = '';
		
   			if (document.frm_private_company_registration.noc_by_directors.checked == true)
     		 {
       			 noc_by_directors = document.frm_private_company_registration.noc_by_directors.value;
     		 }	
	
	var owner_no_objection_certificate = '';
		
   			if (document.frm_private_company_registration.owner_no_objection_certificate.checked == true)
     		 {
       			 owner_no_objection_certificate = document.frm_private_company_registration.owner_no_objection_certificate.value;
     		 }	
			 /////////////////////////////////////////////6 May New Chnages //////////////////////////////
		 var alternative_name_company1_reason=$("#txt_alternative_name_company1_reason").val();		
		 var alternative_name_company2_reason=$("#txt_alternative_name_company2_reason").val();		
		 var alternative_name_company3_reason=$("#txt_alternative_name_company3_reason").val();		
		 var alternative_name_company4_reason=$("#txt_alternative_name_company4_reason").val();		
	     var alternative_name_company5_reason=$("#txt_alternative_name_company5_reason").val();		
	    
			  
   
$.post('../controller/add_private_limited_company_regi.php', {plcr_no:plcr_no, date:date, token_no:token_no, proposed_name_of_company:proposed_name_of_company, alternative_name_company1:alternative_name_company1,alternative_name_company2:alternative_name_company2,alternative_name_company3:alternative_name_company3,alternative_name_company4:alternative_name_company4,alternative_name_company5:alternative_name_company5 , number_of_directors:number_of_directors , address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code ,pan_no:pan_no, near_police_station_address1:near_police_station_address1 , near_police_station_address2:near_police_station_address2 , near_police_station_address3:near_police_station_address3 ,near_police_station_address4:near_police_station_address4,near_police_station_city:near_police_station_city,near_police_station_state:near_police_station_state,near_police_station_pin_code:near_police_station_pin_code , main_obj_pro_company:main_obj_pro_company , electricity_bill_owned:electricity_bill_owned, muncipal_tax_reciept_owned:muncipal_tax_reciept_owned , passport_owned:passport_owned , driving_license_owned:driving_license_owned , election_card_owned:election_card_owned ,other_owned:other_owned,txt_other_owned:txt_other_owned,electricity_bill_rented:electricity_bill_rented , muncipal_tax_reciept_rented:muncipal_tax_reciept_rented , 
certificate_rented:certificate_rented,other_rented:other_rented,txt_other_rented:txt_other_rented,nature_of_bussiness:nature_of_bussiness,estimated_charges:estimated_charges,pro_autho_capital:pro_autho_capital,pan_of_all_directors:pan_of_all_directors,radio_photographs_directors:radio_photographs_directors,director_share:director_share,director_share_text:director_share_text, prepared_by:prepared_by,work_done_by:work_done_by,cust_code:cust_code,year:year,type_of_company:type_of_company,public_private:public_private,category_of_company:category_of_company,sub_category_of_company:sub_category_of_company,other_objects_of_the_businiess:other_objects_of_the_businiess,paid_up_capital_of_company:paid_up_capital_of_company,face_value_per_share:face_value_per_share,noc_by_directors:noc_by_directors,owner_no_objection_certificate:owner_no_objection_certificate,alternative_name_company1_reason:alternative_name_company1_reason,alternative_name_company2_reason:alternative_name_company2_reason,alternative_name_company3_reason:alternative_name_company3_reason,alternative_name_company4_reason:alternative_name_company4_reason,alternative_name_company5_reason:alternative_name_company5_reason}, function(data){
											$('#error').text(data);
});	
}


/////////////////////////////////////////////validation for update private limited company/////////////////////////////////////////////
function button_enable_private_limited_company_regi()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_private_limited_company_regi');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
////////////////////////////////////////////Code For Update private limited company////////////////////////////////
function update_private_limited_company_regi()
{

	if(validate_generic_remark_compulsory()==false)
      {return false ;}
	  
	button_enable_private_limited_company_regi();
	
	var plcr_no = $("#txt_plcr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var proposed_name_of_company = $("#txt_proposed_name_of_company").val();
	var alternative_name_company1 = $("#txt_alternative_name_company1").val();
	var alternative_name_company2 = $("#txt_alternative_name_company2").val();
	var alternative_name_company3 = $("#txt_alternative_name_company3").val();
	var alternative_name_company4 = $("#txt_alternative_name_company4").val();
	var alternative_name_company5 = $("#txt_alternative_name_company5").val();
	
	var number_of_directors = $("#txt_number_of_directors").val();
    
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pin_code = $("#txt_pin_code").val();   
	var pan_no=$("#txt_pan_number").val();   
	
	var near_police_station_address1 = $("#txt_near_police_station_address1").val();
	var near_police_station_address2 = $("#txt_near_police_station_address2").val();
	var near_police_station_address3 = $("#txt_near_police_station_address3").val();
	var near_police_station_address4 = $("#txt_near_police_station_address4").val();
	var near_police_station_city = $("#txt_near_police_station_city").val();
	var near_police_station_state = $("#txt_near_police_station_state").val();
	var near_police_station_pin_code = $("#txt_near_police_station_pin_code").val();   
	
	var main_obj_pro_company = $("#txt_main_obj_pro_company").val();
	
	//if owned
	var electricity_bill_owned = '';
		
   			if (document.frm_update_private_company_registration.electricity_bill_owned.checked == true)
     		 {
       			 electricity_bill_owned = document.frm_update_private_company_registration.electricity_bill_owned.value;
     		 }
   		
	var muncipal_tax_reciept_owned = '';
		
   			if (document.frm_update_private_company_registration.muncipal_tax_reciept_owned.checked == true)
     		 {
       			 muncipal_tax_reciept_owned = document.frm_update_private_company_registration.muncipal_tax_reciept_owned.value;
     		 }	
		
	var passport_owned = '';
		
   			if (document.frm_update_private_company_registration.passport_owned.checked == true)
     		 {
       			 passport_owned = document.frm_update_private_company_registration.passport_owned.value;
     		 }
   		
	var driving_license_owned = '';
		
   			if (document.frm_update_private_company_registration.driving_license_owned.checked == true)
     		 {
       			 driving_license_owned = document.frm_update_private_company_registration.driving_license_owned.value;
     		 }	
	
	var election_card_owned = '';
		
   			if (document.frm_update_private_company_registration.election_card_owned.checked == true)
     		 {
       			 election_card_owned = document.frm_update_private_company_registration.election_card_owned.value;
     		 }	
		
	var other_owned = '';
		
   			if (document.frm_update_private_company_registration.other_owned.checked == true)
     		 {
       			 other_owned = document.frm_update_private_company_registration.other_owned.value;
     		 }	
			 
	var txt_other_owned = $("#txt_other_owned").val();	
		
	//if rented
	
	var electricity_bill_rented = '';
		
   			if (document.frm_update_private_company_registration.electricity_bill_rented.checked == true)
     		 {
       			 electricity_bill_rented = document.frm_update_private_company_registration.electricity_bill_rented.value;
     		 }	
			 
			 
	var muncipal_tax_reciept_rented = '';
		
   			if (document.frm_update_private_company_registration.muncipal_tax_reciept_rented.checked == true)
     		 {
       			 muncipal_tax_reciept_rented = document.frm_update_private_company_registration.muncipal_tax_reciept_rented.value;
     		 }	
			 		
					
	var certificate_rented = '';
		
   			if (document.frm_update_private_company_registration.certificate_rented.checked == true)
     		 {
       			 certificate_rented = document.frm_update_private_company_registration.certificate_rented.value;
     		 }
		
    var other_rented = '';
		
   			if (document.frm_update_private_company_registration.other_rented.checked == true)
     		 {
       			 other_rented = document.frm_update_private_company_registration.other_rented.value;
     		 }	

			 
	var txt_other_rented = $("#txt_other_rented").val();
	
	
	var nature_of_bussiness = $("#txt_nature_of_bussiness").val();
	var estimated_charges = $("#txt_estimated_charges").val();
	var pro_autho_capital = $("#txt_pro_autho_capital").val();
	
	var pan_of_all_directors = '';
        for (var i=0; i < document.frm_update_private_company_registration.rd_pan_of_all_directors.length; i++)
  		 {
   			if (document.frm_update_private_company_registration.rd_pan_of_all_directors[i].checked)
     		 {
       			 pan_of_all_directors = document.frm_update_private_company_registration.rd_pan_of_all_directors[i].value;
     		 }
   		}

	
	var radio_photographs_directors = '';
        for (var i=0; i < document.frm_update_private_company_registration.radio_photographs_directors.length; i++)
  		 {
   			if (document.frm_update_private_company_registration.radio_photographs_directors[i].checked)
     		 {
       			 radio_photographs_directors = document.frm_update_private_company_registration.radio_photographs_directors[i].value;
     		 }
   		}

	var director_share = '';
        for (var i=0; i < document.frm_update_private_company_registration.rd_director_share.length; i++)
  		 {
   			if (document.frm_update_private_company_registration.rd_director_share[i].checked)
     		 {
       			 director_share = document.frm_update_private_company_registration.rd_director_share[i].value;
     		 }
   		}	
	var director_share_text = $("#txt_director_share_text").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	 //////////////////////////////////////////////
    // var reason_for_selecting_the_above_name=$("#txt_reason_for_selecting_the_above_name").val();
	 var type_of_company=$("#cmb_type_of_company").val();
	 
	 var public_private = '';
        for (var i=0; i < document.frm_update_private_company_registration.rdb_public_private.length; i++)
  		 {
   			if (document.frm_update_private_company_registration.rdb_public_private[i].checked)
     		 {
       			 public_private = document.frm_update_private_company_registration.rdb_public_private[i].value;
     		 }
   		}	
	 
	 var category_of_company=$("#cmb_category_of_company").val();
     var sub_category_of_company=$("#cmb_sub_category_of_company").val();
     var other_objects_of_the_businiess=$("#txt_other_objects_of_the_businiess").val();
	 var paid_up_capital_of_company=$("#txt_paid_up_capital_of_company").val();
	 var face_value_per_share=$("#txt_face_value_per_share").val();		 
   
     var noc_by_directors = '';
		
   			if (document.frm_update_private_company_registration.noc_by_directors.checked == true)
     		 {
       			 noc_by_directors = document.frm_update_private_company_registration.noc_by_directors.value;
     		 }	
	
	var owner_no_objection_certificate = '';
		
   			if (document.frm_update_private_company_registration.owner_no_objection_certificate.checked == true)
     		 {
       			 owner_no_objection_certificate = document.frm_update_private_company_registration.owner_no_objection_certificate.value;
     		 }		
		 /////////////////////////////////////////////6 May New Chnages //////////////////////////////
		 var alternative_name_company1_reason=$("#txt_alternative_name_company1_reason").val();		
		 var alternative_name_company2_reason=$("#txt_alternative_name_company2_reason").val();		
		 var alternative_name_company3_reason=$("#txt_alternative_name_company3_reason").val();		
		 var alternative_name_company4_reason=$("#txt_alternative_name_company4_reason").val();		
	     var alternative_name_company5_reason=$("#txt_alternative_name_company5_reason").val();	
		
		 
$.post('../controller/update_private_limited_company_regi.php', {plcr_no:plcr_no, date:date, token_no:token_no, proposed_name_of_company:proposed_name_of_company, alternative_name_company1:alternative_name_company1,alternative_name_company2:alternative_name_company2,alternative_name_company3:alternative_name_company3,alternative_name_company4:alternative_name_company4,alternative_name_company5:alternative_name_company5 , number_of_directors:number_of_directors , address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pin_code:pin_code ,pan_no:pan_no, near_police_station_address1:near_police_station_address1 , near_police_station_address2:near_police_station_address2 , near_police_station_address3:near_police_station_address3 ,near_police_station_address4:near_police_station_address4,near_police_station_city:near_police_station_city,near_police_station_state:near_police_station_state,near_police_station_pin_code:near_police_station_pin_code , main_obj_pro_company:main_obj_pro_company , electricity_bill_owned:electricity_bill_owned, muncipal_tax_reciept_owned:muncipal_tax_reciept_owned , passport_owned:passport_owned , driving_license_owned:driving_license_owned , election_card_owned:election_card_owned ,other_owned:other_owned,txt_other_owned:txt_other_owned,electricity_bill_rented:electricity_bill_rented , muncipal_tax_reciept_rented:muncipal_tax_reciept_rented , 
certificate_rented:certificate_rented,other_rented:other_rented,txt_other_rented:txt_other_rented,nature_of_bussiness:nature_of_bussiness,estimated_charges:estimated_charges,pro_autho_capital:pro_autho_capital,pan_of_all_directors:pan_of_all_directors,radio_photographs_directors:radio_photographs_directors,director_share:director_share,director_share_text:director_share_text, prepared_by:prepared_by,work_done_by:work_done_by,type_of_company:type_of_company,public_private:public_private,category_of_company:category_of_company,sub_category_of_company:sub_category_of_company,other_objects_of_the_businiess:other_objects_of_the_businiess,paid_up_capital_of_company:paid_up_capital_of_company,face_value_per_share:face_value_per_share,noc_by_directors:noc_by_directors,owner_no_objection_certificate:owner_no_objection_certificate,alternative_name_company1_reason:alternative_name_company1_reason,alternative_name_company2_reason:alternative_name_company2_reason,alternative_name_company3_reason:alternative_name_company3_reason,alternative_name_company4_reason:alternative_name_company4_reason,alternative_name_company5_reason:alternative_name_company5_reason}, function(data){
											$('#error').text(data);
});	
}

///////////////////////////////////////////////////Code For Add private liited company various form to be used///////////////////////////////////////////////////////
function validate_private_cmpy_various_form_used()
{
	var a = document.getElementById("txt_fcroc_no").value;
var b = document.getElementById("txt_date").value;
 var c = document.getElementById("cmb_token_no").value;
  var d = document.getElementById("txt_name_of_the_company").value;
  
   var btn = document.getElementById("btn_add_private_cmpy_various_form_used");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
	  if(a!='' && b!='' && c!='select' && d!='')
	  { 
	   btn.disabled = true;
	   btn_creat_task.style.display ='block' ;
	   bt_save.style.display ='none';
	  
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}
//////////////////////////////////////////////////////////////////////Code For Add Private limited company various form to be used ////
function add_private_cmpy_various_form_used()
{   
    if(validate_generic_remark_compulsory()==false)
      {return false ;}
	validate_private_cmpy_various_form_used()
  	var fcroc_no = $("#txt_fcroc_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_company = $("#txt_name_of_the_company").val();
			
    var change_address_form18_1 = $("#txt_change_address_form18_1").val();
	var change_address_form18_2 = $("#txt_change_address_form18_2").val();
	var change_address_form18_3 = $("#txt_change_address_form18_3").val();
	var change_address_form18_4 = $("#txt_change_address_form18_4").val();
	var city = $("#txt_city").val();
	var pin_code = $("#txt_pin_code").val();
	var state = $("#txt_state").val();	 
	var change_of_directors_form32 = $("#cmb_change_of_directors_form32").val();
	
	var rd_change_is_main_object= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_change_is_main_object.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_change_is_main_object[i].checked)
     		 {
       			 rd_change_is_main_object = document.frm_add_private_cmpy_various_form_used.rd_change_is_main_object[i].value;
     		 }
   		}
	
	var change_is_main_object_yes = $("#txt_change_is_main_object_yes").val();
	
	var rd_authorized_capital= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_authorized_capital.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_authorized_capital[i].checked)
     		 {
       			 rd_authorized_capital = document.frm_add_private_cmpy_various_form_used.rd_authorized_capital[i].value;
     		 }
   		}
		
	var authorized_capital_yes = $("#txt_authorized_capital_yes").val();
	
	var rd_name_of_company= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_name_of_company.length; i++)

  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_name_of_company[i].checked)
     		 {
       			 rd_name_of_company = document.frm_add_private_cmpy_various_form_used.rd_name_of_company[i].value;
     		 }
   		}
	
	var name_of_company_yes = $("#txt_name_of_company_yes").val();
	
	var rd_special_resolution_form23= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_special_resolution_form23.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_special_resolution_form23[i].checked)
     		 {
       			 rd_special_resolution_form23 = document.frm_add_private_cmpy_various_form_used.rd_special_resolution_form23[i].value;
     		 }
   		}
		
	var special_resolution_form23_yes = $("#txt_special_resolution_form23_yes").val();
	
	var rd_creation_of_charge_form8= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge_form8.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge_form8[i].checked)
     		 {
       			 rd_creation_of_charge_form8 = document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge_form8[i].value;
     		 }
   		}
	
	var creation_of_charge_form8_yes = $("#txt_creation_of_charge_form8_yes").val();
	
	var rd_creation_of_charge_form13= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge_form13.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge_form13[i].checked)
     		 {
       			 rd_creation_of_charge_form13 = document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge_form13[i].value;
     		 }
   		}
		
	var creation_of_charge_form13_yes = $("#txt_creation_of_charge_form13_yes").val();
	
	var rd_satisfaction_of_charge_form17= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_satisfaction_of_charge_form17.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_satisfaction_of_charge_form17[i].checked)
     		 {
       			 rd_satisfaction_of_charge_form17 = document.frm_add_private_cmpy_various_form_used.rd_satisfaction_of_charge_form17[i].value;
     		 }
   		}
	
	var satisfaction_of_charge_form17_yes = $("#txt_satisfaction_of_charge_form17_yes").val();
	
	var rd_annual_return_form20B= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_annual_return_form20B.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_annual_return_form20B[i].checked)
     		 {
       			 rd_annual_return_form20B = document.frm_add_private_cmpy_various_form_used.rd_annual_return_form20B[i].value;
     		 }
   		}
		
	var annual_return_form20B_yes = $("#txt_annual_return_form20B_yes").val();
	
	var rd_submission_balance_sheet_form23AC= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_submission_balance_sheet_form23AC.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_submission_balance_sheet_form23AC[i].checked)
     		 {
       			 rd_submission_balance_sheet_form23AC = document.frm_add_private_cmpy_various_form_used.rd_submission_balance_sheet_form23AC[i].value;
     		 }
   		}
	
	var submission_balance_sheet_form23AC_yes = $("#txt_submission_balance_sheet_form23AC_yes").val();
	
	var rd_submission_balance_sheet_form23ACA= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_submission_balance_sheet_form23ACA.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_submission_balance_sheet_form23ACA[i].checked)
     		 {
       			 rd_submission_balance_sheet_form23ACA = document.frm_add_private_cmpy_various_form_used.rd_submission_balance_sheet_form23ACA[i].value;
     		 }
   		}
		
	var submission_balance_sheet_form23ACA_yes = $("#txt_submission_balance_sheet_form23ACA_yes").val();
	
	var rd_appointment_auditors_form23B= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_appointment_auditors_form23B.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_appointment_auditors_form23B[i].checked)
     		 {
       			 rd_appointment_auditors_form23B = document.frm_add_private_cmpy_various_form_used.rd_appointment_auditors_form23B[i].value;
     		 }
   		}
	
	var appointment_auditors_form23B_yes = $("#txt_appointment_auditors_form23B_yes").val();
	
	var rd_get_loan_agreement_from_bank= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_get_loan_agreement_from_bank.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_get_loan_agreement_from_bank[i].checked)
     		 {
       			 rd_get_loan_agreement_from_bank = document.frm_add_private_cmpy_various_form_used.rd_get_loan_agreement_from_bank[i].value;
     		 }
   		}
		
    var rd_have_digital_signature_bank_manager= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_have_digital_signature_bank_manager.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_have_digital_signature_bank_manager[i].checked)
     		 {
       			 rd_have_digital_signature_bank_manager = document.frm_add_private_cmpy_various_form_used.rd_have_digital_signature_bank_manager[i].value;
     		 }
   		}
	
	var rd_get_digital_signature_bank_manager= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_get_digital_signature_bank_manager.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_get_digital_signature_bank_manager[i].checked)
     		 {
       			 rd_get_digital_signature_bank_manager = document.frm_add_private_cmpy_various_form_used.rd_get_digital_signature_bank_manager[i].value;
     		 }
   		}
		
	
	var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var cust_code=$("#txt_client_code").val();
    var year=$("#txt_finacial_year").val();
	
$.post('../controller/add_private_cmpy_various_form_used.php', {fcroc_no:fcroc_no,date:date,token_no:token_no,name_of_the_company:name_of_the_company,change_address_form18_1:change_address_form18_1,change_address_form18_2:change_address_form18_2,change_address_form18_3:change_address_form18_3,change_address_form18_4:change_address_form18_4,city:city,pin_code:pin_code,state:state,change_of_directors_form32:change_of_directors_form32,rd_change_is_main_object:rd_change_is_main_object,change_is_main_object_yes:change_is_main_object_yes,rd_authorized_capital:rd_authorized_capital,authorized_capital_yes:authorized_capital_yes,rd_name_of_company:rd_name_of_company,name_of_company_yes:name_of_company_yes,rd_special_resolution_form23:rd_special_resolution_form23,special_resolution_form23_yes:special_resolution_form23_yes,rd_creation_of_charge_form8:rd_creation_of_charge_form8,creation_of_charge_form8_yes:creation_of_charge_form8_yes,rd_creation_of_charge_form13:rd_creation_of_charge_form13,creation_of_charge_form13_yes:creation_of_charge_form13_yes,rd_satisfaction_of_charge_form17:rd_satisfaction_of_charge_form17,satisfaction_of_charge_form17_yes:satisfaction_of_charge_form17_yes,rd_annual_return_form20B:rd_annual_return_form20B,annual_return_form20B_yes:annual_return_form20B_yes,rd_submission_balance_sheet_form23AC:rd_submission_balance_sheet_form23AC,submission_balance_sheet_form23AC_yes:submission_balance_sheet_form23AC_yes,rd_submission_balance_sheet_form23ACA:rd_submission_balance_sheet_form23ACA,submission_balance_sheet_form23ACA_yes:submission_balance_sheet_form23ACA_yes,rd_appointment_auditors_form23B:rd_appointment_auditors_form23B,appointment_auditors_form23B_yes:appointment_auditors_form23B_yes,rd_get_loan_agreement_from_bank:rd_get_loan_agreement_from_bank,rd_have_digital_signature_bank_manager:rd_have_digital_signature_bank_manager,rd_get_digital_signature_bank_manager:rd_get_digital_signature_bank_manager,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by,cust_code:cust_code,year:year}, 
function(data){
$('#error').text(data);
});
}

//////////////////////////////////////////////////////////////////////validation for Update private limited various  form to used//////
function button_enable_private_cmpy_various_form_used()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_private_cmpy_various_form_used');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}
//////////////////////////////////////////////////////////////Code For Add private limited company various form to be used/////////////////
function update_private_cmpy_various_form_used()
{   
    if(validate_generic_remark_compulsory()==false)
      {return false ;}
	  
    button_enable_private_cmpy_various_form_used();
  	var fcroc_no = $("#txt_fcroc_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_of_the_company = $("#txt_name_of_the_company").val();
			
    var change_address_form18_1 = $("#txt_change_address_form18_1").val();
	var change_address_form18_2 = $("#txt_change_address_form18_2").val();
	var change_address_form18_3 = $("#txt_change_address_form18_3").val();
	var change_address_form18_4 = $("#txt_change_address_form18_4").val();
	var city = $("#txt_city").val();
	var pin_code = $("#txt_pin_code").val();
	var state = $("#txt_state").val();	 
	var change_of_directors_form32 = $("#cmb_change_of_directors_form32").val();
	
	var rd_change_is_main_object= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_change_is_main_object.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_change_is_main_object[i].checked)
     		 {
       			 rd_change_is_main_object = document.frm_update_private_cmpy_various_form_used.rd_change_is_main_object[i].value;
     		 }
   		}
	
	var change_is_main_object_yes = $("#txt_change_is_main_object_yes").val();
	
	var rd_authorized_capital= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_authorized_capital.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_authorized_capital[i].checked)
     		 {
       			 rd_authorized_capital = document.frm_update_private_cmpy_various_form_used.rd_authorized_capital[i].value;
     		 }
   		}
		
	var authorized_capital_yes = $("#txt_authorized_capital_yes").val();
	
	var rd_name_of_company= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_name_of_company.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_name_of_company[i].checked)
     		 {
       			 rd_name_of_company = document.frm_update_private_cmpy_various_form_used.rd_name_of_company[i].value;
     		 }
   		}
	
	var name_of_company_yes = $("#txt_name_of_company_yes").val();
	
	var rd_special_resolution_form23= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_special_resolution_form23.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_special_resolution_form23[i].checked)
     		 {
       			 rd_special_resolution_form23 = document.frm_update_private_cmpy_various_form_used.rd_special_resolution_form23[i].value;
     		 }
   		}
		
	var special_resolution_form23_yes = $("#txt_special_resolution_form23_yes").val();
	
	var rd_creation_of_charge_form8= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_creation_of_charge_form8.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_creation_of_charge_form8[i].checked)
     		 {
       			 rd_creation_of_charge_form8 = document.frm_update_private_cmpy_various_form_used.rd_creation_of_charge_form8[i].value;
     		 }
   		}
	
	var creation_of_charge_form8_yes = $("#txt_creation_of_charge_form8_yes").val();
	
	var rd_creation_of_charge_form13= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_creation_of_charge_form13.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_creation_of_charge_form13[i].checked)
     		 {
       			 rd_creation_of_charge_form13 = document.frm_update_private_cmpy_various_form_used.rd_creation_of_charge_form13[i].value;
     		 }
   		}
		
	var creation_of_charge_form13_yes = $("#txt_creation_of_charge_form13_yes").val();
	
	var rd_satisfaction_of_charge_form17= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_satisfaction_of_charge_form17.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_satisfaction_of_charge_form17[i].checked)
     		 {
       			 rd_satisfaction_of_charge_form17 = document.frm_update_private_cmpy_various_form_used.rd_satisfaction_of_charge_form17[i].value;
     		 }
   		}
	
	var satisfaction_of_charge_form17_yes = $("#txt_satisfaction_of_charge_form17_yes").val();
	
	var rd_annual_return_form20B= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_annual_return_form20B.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_annual_return_form20B[i].checked)
     		 {
       			 rd_annual_return_form20B = document.frm_update_private_cmpy_various_form_used.rd_annual_return_form20B[i].value;
     		 }
   		}
		
	var annual_return_form20B_yes = $("#txt_annual_return_form20B_yes").val();
	
	var rd_submission_balance_sheet_form23AC= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_submission_balance_sheet_form23AC.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_submission_balance_sheet_form23AC[i].checked)
     		 {
       			 rd_submission_balance_sheet_form23AC = document.frm_update_private_cmpy_various_form_used.rd_submission_balance_sheet_form23AC[i].value;
     		 }
   		}
	
	var submission_balance_sheet_form23AC_yes = $("#txt_submission_balance_sheet_form23AC_yes").val();
	
	var rd_submission_balance_sheet_form23ACA= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_submission_balance_sheet_form23ACA.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_submission_balance_sheet_form23ACA[i].checked)
     		 {
       			 rd_submission_balance_sheet_form23ACA = document.frm_update_private_cmpy_various_form_used.rd_submission_balance_sheet_form23ACA[i].value;
     		 }
   		}
		
	var submission_balance_sheet_form23ACA_yes = $("#txt_submission_balance_sheet_form23ACA_yes").val();
	
	var rd_appointment_auditors_form23B= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_appointment_auditors_form23B.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_appointment_auditors_form23B[i].checked)
     		 {
       			 rd_appointment_auditors_form23B = document.frm_update_private_cmpy_various_form_used.rd_appointment_auditors_form23B[i].value;
     		 }
   		}
	
	var appointment_auditors_form23B_yes = $("#txt_appointment_auditors_form23B_yes").val();
	
	var rd_get_loan_agreement_from_bank= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_get_loan_agreement_from_bank.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_get_loan_agreement_from_bank[i].checked)
     		 {
       			 rd_get_loan_agreement_from_bank = document.frm_update_private_cmpy_various_form_used.rd_get_loan_agreement_from_bank[i].value;
     		 }
   		}
		
    var rd_have_digital_signature_bank_manager= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_have_digital_signature_bank_manager.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_have_digital_signature_bank_manager[i].checked)
     		 {
       			 rd_have_digital_signature_bank_manager = document.frm_update_private_cmpy_various_form_used.rd_have_digital_signature_bank_manager[i].value;
     		 }
   		}
	
	var rd_get_digital_signature_bank_manager= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_get_digital_signature_bank_manager.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_get_digital_signature_bank_manager[i].checked)
     		 {
       			 rd_get_digital_signature_bank_manager = document.frm_update_private_cmpy_various_form_used.rd_get_digital_signature_bank_manager[i].value;
     		 }
   		}
		
	
	var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
$.post('../controller/update_private_cmpy_various_form_used.php', {fcroc_no:fcroc_no,date:date,token_no:token_no,name_of_the_company:name_of_the_company,change_address_form18_1:change_address_form18_1,change_address_form18_2:change_address_form18_2,change_address_form18_3:change_address_form18_3,change_address_form18_4:change_address_form18_4,city:city,pin_code:pin_code,state:state,change_of_directors_form32:change_of_directors_form32,rd_change_is_main_object:rd_change_is_main_object,change_is_main_object_yes:change_is_main_object_yes,rd_authorized_capital:rd_authorized_capital,authorized_capital_yes:authorized_capital_yes,rd_name_of_company:rd_name_of_company,name_of_company_yes:name_of_company_yes,rd_special_resolution_form23:rd_special_resolution_form23,special_resolution_form23_yes:special_resolution_form23_yes,rd_creation_of_charge_form8:rd_creation_of_charge_form8,creation_of_charge_form8_yes:creation_of_charge_form8_yes,rd_creation_of_charge_form13:rd_creation_of_charge_form13,creation_of_charge_form13_yes:creation_of_charge_form13_yes,rd_satisfaction_of_charge_form17:rd_satisfaction_of_charge_form17,satisfaction_of_charge_form17_yes:satisfaction_of_charge_form17_yes,rd_annual_return_form20B:rd_annual_return_form20B,annual_return_form20B_yes:annual_return_form20B_yes,rd_submission_balance_sheet_form23AC:rd_submission_balance_sheet_form23AC,submission_balance_sheet_form23AC_yes:submission_balance_sheet_form23AC_yes,rd_submission_balance_sheet_form23ACA:rd_submission_balance_sheet_form23ACA,submission_balance_sheet_form23ACA_yes:submission_balance_sheet_form23ACA_yes,rd_appointment_auditors_form23B:rd_appointment_auditors_form23B,appointment_auditors_form23B_yes:appointment_auditors_form23B_yes,rd_get_loan_agreement_from_bank:rd_get_loan_agreement_from_bank,rd_have_digital_signature_bank_manager:rd_have_digital_signature_bank_manager,rd_get_digital_signature_bank_manager:rd_get_digital_signature_bank_manager,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});
}





//////////////////////////////////////////////income tax return/////////////////////////////////////////


function validate_income_tax_retrun()
{
//var objA1 = document.getElementById('btn_add_income_tax_return');
//var objA2 = document.getElementById('add_new');
var a = document.getElementById('cmb_token_no').value;
var b = document.getElementById('txt_name_of_frim').value;
var c = document.getElementById('chk_contitution').value;
var d = document.getElementById('txt_name_of_authorised_signatory').value;
var e = document.getElementById('txt_address_of_business_place1').value;
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');

 if(a!='' && b!='' && c!='' && d!='')
{
  //objA1.disabled = true;
  //objA2.disabled = false;
 // btn_creat_task.style.display ='block' ;
 // bt_save.style.display ='none';
}
else
{return false ;}

}



function add_income_tax_return(){
	   
	   if(validate_generic_remark_compulsory()==false)
        {return false ;}
  
       validate_income_tax_retrun();
       var itr_no = $("#txt_itr_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var date = $("#txt_date").val();
	   var name_of_frim = $("#txt_name_of_frim").val();
	  
	   var contitution = '';
		 for (var i=0; i < document.frm_income_tax_return.chk_contitution.length; i++)
  		 {
   			if (document.frm_income_tax_return.chk_contitution[i].checked)
     		 {
       			 contitution = document.frm_income_tax_return.chk_contitution[i].value;
     		 }
   		}
	 

       var name_of_authorised_signatory = $("#txt_name_of_authorised_signatory").val();
	   var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	   var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	   var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	   var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var pincode = $("#txt_pincode").val();
	   
	   var nature_of_business = $("#txt_nature_of_business").val();
	   
	   //var account_maintained = $("#txt_account_maintained").val();
		  
		  
		  var account_maintained = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_account_maintained.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_account_maintained[i].checked)
     		 {
       			 account_maintained = document.frm_income_tax_return.rdb_account_maintained[i].value;
     		 }
   		} 
		  
		if(document.getElementById("chk_lic_ppf").checked == true)
		{
			var lic_ppf = document.frm_income_tax_return.chk_lic_ppf.value;	
		}
		else
		{
			var lic_ppf ='';
		}
		
		if(document.getElementById("chk_ulip_mutul_funds").checked == true)
		{
			var ulip_mutul_funds = document.frm_income_tax_return.chk_ulip_mutul_funds.value;	
		}
		else
		{
			var ulip_mutul_funds ='';
		}
		
		
		
		if(document.getElementById("chk_education_fees").checked == true)
		{
			var education_fees = document.frm_income_tax_return.chk_education_fees.value;	
		}
		else
		{
			var education_fees ='';
		}
		
		
	   if(document.getElementById("chk_housing_loan").checked == true)
		{
			var housing_loan = document.frm_income_tax_return.chk_housing_loan.value;	
		}
		else
		{
			var housing_loan ='';
		}
		
		 if(document.getElementById("chk_mediclaim").checked == true)
		{
			var mediclaim = document.frm_income_tax_return.chk_mediclaim.value;	
		}
		else
		{
			var mediclaim ='';
		}
		
		if(document.getElementById("chk_donations").checked == true)
		{
			var donations = document.frm_income_tax_return.chk_donations.value;	
		}
		else
		{
			var donations ='';
		}
		
		if(document.getElementById("chk_rent_paid").checked == true)
		{
			var rent_paid = document.frm_income_tax_return.chk_rent_paid.value;	
		}
		else
		{
			var rent_paid ='';
		}
		
		if(document.getElementById("chk_physically_handicapped").checked == true)
		{
			var physically_handicapped = document.frm_income_tax_return.chk_physically_handicapped.value;	
		}
		else
		{
			var physically_handicapped ='';
		}
	   
	  
	 
	   
	   var details_of_investment_during_year = $("#txt_details_of_investment_during_year").val();
	   var details_of_assets_addition_during_year = $("#txt_details_of_assets_addition_during_year").val();
	   var explanation_of_bank_accounts = $("#txt_explanation_of_bank_accounts").val();
	   var estimated_charges = $("#txt_estimated_charges").val();
	   
	   
	   //var details_of_bank_accounts = $("#txt_details_of_bank_accounts").val();
	    var details_of_bank_accounts = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_details_of_bank_accounts.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_details_of_bank_accounts[i].checked)
     		 {
       			 details_of_bank_accounts = document.frm_income_tax_return.rdb_details_of_bank_accounts[i].value;
     		 }
   		} 
	   
	   var details_of_cash_deposited = $("#txt_details_of_cash_deposited").val();
	   var check_26_statment = $("#txt_check_26_statment").val();
	   var check_advance_tax_and_tds_details = $("#txt_check_advance_tax_and_tds_details").val();
	   var details_of_receipts_and_payments = $("#txt_details_of_receipts_and_payments").val();
	   var details_of_abnormal_transactions = $("#txt_details_of_abnormal_transactions").val();
	   var details_of_payment_of_statutory_dues = $("#txt_details_of_payment_of_statutory_dues").val();
	   var housing_loan_other_loan_statements = $("#txt_housing_loan_other_loan_statements").val();
	   
	   
	   
	   
	   var form_no_16 = $("#txt_form_no_16").val();
	   var if_capital_asset_sold_purchase_details = $("#txt_if_capital_asset_sold_purchase_details").val();
	   
	   //var if_nri_get_passport_copy = $("#txt_if_nri_get_passport_copy").val();
	   
	   var if_nri_get_passport_copy = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_if_nri_get_passport_copy.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_if_nri_get_passport_copy[i].checked)
     		 {
       			 if_nri_get_passport_copy = document.frm_income_tax_return.rdb_if_nri_get_passport_copy[i].value;
     		 }
   		} 
	   
	   
	   var bill_no = $("#txt_bill_no").val();
	   var bill_date = $("#txt_bill_date").val();
	   var amount = $("#txt_amount").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();	
	   var approved_by = $("#txt_approved_by").val();	
	   var itr_category = $("#cmb_itr_category").val();			
       var cust_code = $("#txt_client_code").val();
	   var year = $("#txt_finacial_year").val();
	   var pan_number = $("#txt_pan_number").val();
	  
	   <!----------------------------New---------------------->
	   var details_of_investment_during_year = $("#txt_donation_recipt_details").val();
	   var pan_no_for_donation = $("#txt_pan_no_for_donation").val();
	   var name_of_foundation = $("#txt_name_of_foundation").val();
	   var donation_amount = $("#txt_donation_amount").val();
	   
	    var housing_loan_statements = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_housing_loan_statements.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_housing_loan_statements[i].checked)
     		 {
       			 housing_loan_statements = document.frm_income_tax_return.rdb_housing_loan_statements[i].value;
     		 }
   		} 
	   
	    var housing_loan_interest_amount = $("#txt_housing_loan_interest_amount").val();
		var housing_loan_principal_amount = $("#txt_housing_loan_principal_amount").val();
		
		 var housing_other_loan_statements = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_housing_other_loan_statements.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_housing_other_loan_statements[i].checked)
     		 {
       			 housing_other_loan_statements = document.frm_income_tax_return.rdb_housing_other_loan_statements[i].value;
     		 }
   		} 
		
		
	    var drawings_amount = $("#txt_drawings_amount").val(); 
		
		var shares_sale_purchase_ledger = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_shares_sale_purchase_ledger.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_shares_sale_purchase_ledger[i].checked)
     		 {
       			 shares_sale_purchase_ledger = document.frm_income_tax_return.rdb_shares_sale_purchase_ledger[i].value;
     		 }
   		} 
		
		var sale_purchase_property_index2 = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_sale_purchase_property_index2.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_sale_purchase_property_index2[i].checked)
     		 {
       			 sale_purchase_property_index2 = document.frm_income_tax_return.rdb_sale_purchase_property_index2[i].value;
     		 }
   		} 
	    var income_from_other_interest = $("#txt_income_from_other_interest").val();
		var dividend = $("#txt_dividend").val();
		var other_income = $("#txt_other_income").val();
		
		var housing_loan_statements_other = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_housing_loan_statements_other_source.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_housing_loan_statements_other_source[i].checked)
     		 {
       			 housing_loan_statements_other = document.frm_income_tax_return.rdb_housing_loan_statements_other_source[i].value;
     		 }
   		} 
		
		var housing_property = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_housing_property.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_housing_property[i].checked)
     		 {
       			 housing_property = document.frm_income_tax_return.rdb_housing_property[i].value;
     		 }
   		} 
		
		var housing_property_amount = $("#txt_housing_property_amount").val();
		var interest_on_housing_loan_amount = $("#txt_interest_on_housing_loan_amount").val();
		var municipal_tax_paid_amount = $("#txt_municipal_tax_paid_amount").val();
		var other_expeness_amount = $("#txt_other_expeness_amount").val();
		var agricultural_income = $("#txt_agricultural_income").val();
		var exempt_income = $("#txt_exempt_income").val();
		
		var if_nri_stay_182_days = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_if_nri_stay_182_days.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_if_nri_stay_182_days[i].checked)
     		 {
       			 if_nri_stay_182_days = document.frm_income_tax_return.rdb_if_nri_stay_182_days[i].value;
     		 }
   		} 
		
	   //alert(itr_category);
	   
	   
	   var txt_chk_lic_ppf = $("#txt_chk_lic_ppf").val();
	   var txt_chk_ulip_mutul_funds = $("#txt_chk_ulip_mutul_funds").val();
	   var txt_chk_education_fees = $("#txt_chk_education_fees").val();
	   var txt_chk_housing_loan = $("#txt_chk_housing_loan").val();
	   var txt_chk_mediclaim = $("#txt_chk_mediclaim").val();
	   var txt_chk_rent_paid = $("#txt_chk_rent_paid").val();
	   
	   var txt_chk_physically_handicapped = $("#txt_chk_physically_handicapped").val();
	   
	   
	   
$.post('../controller/add_income_tax_return.php', {itr_no:itr_no,token_no:token_no, date:date, name_of_frim:name_of_frim, contitution:contitution, name_of_authorised_signatory:name_of_authorised_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pincode:pincode, nature_of_business:nature_of_business, account_maintained:account_maintained, lic_ppf:lic_ppf, ulip_mutul_funds:ulip_mutul_funds, education_fees:education_fees, housing_loan:housing_loan, mediclaim:mediclaim, donations:donations, rent_paid:rent_paid, physically_handicapped:physically_handicapped,details_of_investment_during_year:details_of_investment_during_year,details_of_assets_addition_during_year:details_of_assets_addition_during_year,explanation_of_bank_accounts:explanation_of_bank_accounts,estimated_charges:estimated_charges,details_of_bank_accounts:details_of_bank_accounts,details_of_cash_deposited:details_of_cash_deposited,check_26_statment:check_26_statment,check_advance_tax_and_tds_details:check_advance_tax_and_tds_details,details_of_receipts_and_payments:details_of_receipts_and_payments,details_of_abnormal_transactions:details_of_abnormal_transactions,details_of_payment_of_statutory_dues:details_of_payment_of_statutory_dues,housing_loan_other_loan_statements:housing_loan_other_loan_statements,form_no_16:form_no_16,if_capital_asset_sold_purchase_details:if_capital_asset_sold_purchase_details,if_nri_get_passport_copy:if_nri_get_passport_copy,bill_no:bill_no,bill_date:bill_date,amount:amount, prepared_by:prepared_by, work_done_by:work_done_by, approved_by:approved_by,itr_category:itr_category,cust_code:cust_code,year:year,pan_number:pan_number,
	   details_of_investment_during_year:details_of_investment_during_year,pan_no_for_donation:pan_no_for_donation,name_of_foundation:name_of_foundation,donation_amount:donation_amount,housing_loan_statements:housing_loan_statements,housing_loan_interest_amount:housing_loan_interest_amount,housing_loan_principal_amount:housing_loan_principal_amount,housing_other_loan_statements:housing_other_loan_statements,drawings_amount:drawings_amount,shares_sale_purchase_ledger:shares_sale_purchase_ledger,sale_purchase_property_index2:sale_purchase_property_index2,income_from_other_interest:income_from_other_interest,dividend:dividend,other_income:other_income,housing_loan_statements_other:housing_loan_statements_other,housing_property:housing_property,housing_property_amount:housing_property_amount,interest_on_housing_loan_amount:interest_on_housing_loan_amount,municipal_tax_paid_amount:municipal_tax_paid_amount,other_expeness_amount:other_expeness_amount,agricultural_income:agricultural_income,exempt_income:exempt_income,if_nri_stay_182_days:if_nri_stay_182_days,
	   
	   txt_chk_lic_ppf:txt_chk_lic_ppf,txt_chk_ulip_mutul_funds:txt_chk_ulip_mutul_funds,txt_chk_education_fees:txt_chk_education_fees,txt_chk_housing_loan:txt_chk_housing_loan,txt_chk_mediclaim:txt_chk_mediclaim,txt_chk_rent_paid:txt_chk_rent_paid,txt_chk_physically_handicapped:txt_chk_physically_handicapped}, function(data){
				$('#error').text(data);
});

}



function button_enable_update_income_tax_return()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_income_tax_return');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}



function update_income_tax_return(){
	
	   if(validate_generic_remark_compulsory()==false)
       {return false ;}
  
       button_enable_update_income_tax_return();
       var itr_no = $("#txt_itr_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var date = $("#txt_date").val();
	   var name_of_frim = $("#txt_name_of_frim").val();
	  
	   var contitution = '';
		 for (var i=0; i < document.frm_income_tax_return.chk_contitution.length; i++)
  		 {
   			if (document.frm_income_tax_return.chk_contitution[i].checked)
     		 {
       			 contitution = document.frm_income_tax_return.chk_contitution[i].value;
     		 }
   		}
	 

       var name_of_authorised_signatory = $("#txt_name_of_authorised_signatory").val();
	   var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	   var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	   var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	   var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var pincode = $("#txt_pincode").val();
	   
	   var nature_of_business = $("#txt_nature_of_business").val();
	   //var account_maintained = $("#txt_account_maintained").val();
		
		 var account_maintained = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_account_maintained.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_account_maintained[i].checked)
     		 {
       			 account_maintained = document.frm_income_tax_return.rdb_account_maintained[i].value;
     		 }
   		} 
		  
		if(document.getElementById("chk_lic_ppf").checked == true)
		{
			var lic_ppf = document.frm_income_tax_return.chk_lic_ppf.value;	
		}
		else
		{
			var lic_ppf ='';
		}
		
		if(document.getElementById("chk_ulip_mutul_funds").checked == true)
		{
			var ulip_mutul_funds = document.frm_income_tax_return.chk_ulip_mutul_funds.value;	
		}
		else
		{
			var ulip_mutul_funds ='';
		}
		
		
		
		if(document.getElementById("chk_education_fees").checked == true)
		{
			var education_fees = document.frm_income_tax_return.chk_education_fees.value;	
		}
		else
		{
			var education_fees ='';
		}
		
		
	   if(document.getElementById("chk_housing_loan").checked == true)
		{
			var housing_loan = document.frm_income_tax_return.chk_housing_loan.value;	
		}
		else
		{
			var housing_loan ='';
		}
		
		 if(document.getElementById("chk_mediclaim").checked == true)
		{
			var mediclaim = document.frm_income_tax_return.chk_mediclaim.value;	
		}
		else
		{
			var mediclaim ='';
		}
		
		if(document.getElementById("chk_donations").checked == true)
		{
			var donations = document.frm_income_tax_return.chk_donations.value;	
		}
		else
		{
			var donations ='';
		}
		
		if(document.getElementById("chk_rent_paid").checked == true)
		{
			var rent_paid = document.frm_income_tax_return.chk_rent_paid.value;	
		}
		else
		{
			var rent_paid ='';
		}
		
		if(document.getElementById("chk_physically_handicapped").checked == true)
		{
			var physically_handicapped = document.frm_income_tax_return.chk_physically_handicapped.value;	
		}
		else
		{
			var physically_handicapped ='';
		}
	   
	   
	   var details_of_investment_during_year = $("#txt_details_of_investment_during_year").val();
	   var details_of_assets_addition_during_year = $("#txt_details_of_assets_addition_during_year").val();
	   var explanation_of_bank_accounts = $("#txt_explanation_of_bank_accounts").val();
	   var estimated_charges = $("#txt_estimated_charges").val();
	   
	    
	   //var details_of_bank_accounts = $("#txt_details_of_bank_accounts").val();
	    var details_of_bank_accounts = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_details_of_bank_accounts.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_details_of_bank_accounts[i].checked)
     		 {
       			 details_of_bank_accounts = document.frm_income_tax_return.rdb_details_of_bank_accounts[i].value;
     		 }
   		} 
	   
	   
	  
	   var details_of_cash_deposited = $("#txt_details_of_cash_deposited").val();
	   var check_26_statment = $("#txt_check_26_statment").val();
	   var check_advance_tax_and_tds_details = $("#txt_check_advance_tax_and_tds_details").val();
	   var details_of_receipts_and_payments = $("#txt_details_of_receipts_and_payments").val();
	   var details_of_abnormal_transactions = $("#txt_details_of_abnormal_transactions").val();
	   var details_of_payment_of_statutory_dues = $("#txt_details_of_payment_of_statutory_dues").val();
	   var housing_loan_other_loan_statements = $("#txt_housing_loan_other_loan_statements").val();
	   var form_no_16 = $("#txt_form_no_16").val();
	   var if_capital_asset_sold_purchase_details = $("#txt_if_capital_asset_sold_purchase_details").val();
	  
	  // var if_nri_get_passport_copy = $("#txt_if_nri_get_passport_copy").val();
	    var if_nri_get_passport_copy = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_if_nri_get_passport_copy.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_if_nri_get_passport_copy[i].checked)
     		 {
       			 if_nri_get_passport_copy = document.frm_income_tax_return.rdb_if_nri_get_passport_copy[i].value;
     		 }
   		} 
	   
	  
	   var bill_no = $("#txt_bill_no").val();
	   var bill_date = $("#txt_bill_date").val();
	   var amount = $("#txt_amount").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();	
	   var approved_by = $("#txt_approved_by").val();	
	   var itr_category = $("#cmb_itr_category").val();			
      
	  // var cust_code = $("#txt_client_code").val();
	   var year = $("#txt_finacial_year").val();
	   var pan_number = $("#txt_pan_number").val();	
     // alert(itr_category);
	   <!----------------------------New---------------------->
	   var details_of_investment_during_year = $("#txt_donation_recipt_details").val();
	   var pan_no_for_donation = $("#txt_pan_no_for_donation").val();
	   var name_of_foundation = $("#txt_name_of_foundation").val();
	   var donation_amount = $("#txt_donation_amount").val();
	   
	    var housing_loan_statements = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_housing_loan_statements.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_housing_loan_statements[i].checked)
     		 {
       			 housing_loan_statements = document.frm_income_tax_return.rdb_housing_loan_statements[i].value;
     		 }
   		} 
	   
	    var housing_loan_interest_amount = $("#txt_housing_loan_interest_amount").val();
		var housing_loan_principal_amount = $("#txt_housing_loan_principal_amount").val();
		
		 var housing_other_loan_statements = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_housing_other_loan_statements.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_housing_other_loan_statements[i].checked)
     		 {
       			 housing_other_loan_statements = document.frm_income_tax_return.rdb_housing_other_loan_statements[i].value;
     		 }
   		} 
		
		
	    var drawings_amount = $("#txt_drawings_amount").val(); 
		
		var shares_sale_purchase_ledger = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_shares_sale_purchase_ledger.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_shares_sale_purchase_ledger[i].checked)
     		 {
       			 shares_sale_purchase_ledger = document.frm_income_tax_return.rdb_shares_sale_purchase_ledger[i].value;
     		 }
   		} 
		
		var sale_purchase_property_index2 = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_sale_purchase_property_index2.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_sale_purchase_property_index2[i].checked)
     		 {
       			 sale_purchase_property_index2 = document.frm_income_tax_return.rdb_sale_purchase_property_index2[i].value;
     		 }
   		} 
	    var income_from_other_interest = $("#txt_income_from_other_interest").val();
		var dividend = $("#txt_dividend").val();
		var other_income = $("#txt_other_income").val();
		
		var housing_loan_statements_other = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_housing_loan_statements_other_source.length; i++)
  		 {

   			if (document.frm_income_tax_return.rdb_housing_loan_statements_other_source[i].checked)
     		 {
       			 housing_loan_statements_other = document.frm_income_tax_return.rdb_housing_loan_statements_other_source[i].value;
     		 }
   		} 
		
		var housing_property = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_housing_property.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_housing_property[i].checked)
     		 {
       			 housing_property = document.frm_income_tax_return.rdb_housing_property[i].value;
     		 }
   		} 
		
		var housing_property_amount = $("#txt_housing_property_amount").val();
		var interest_on_housing_loan_amount = $("#txt_interest_on_housing_loan_amount").val();
		var municipal_tax_paid_amount = $("#txt_municipal_tax_paid_amount").val();
		var other_expeness_amount = $("#txt_other_expeness_amount").val();
		var agricultural_income = $("#txt_agricultural_income").val();
		var exempt_income = $("#txt_exempt_income").val();
		
		var if_nri_stay_182_days = '';
		 for (var i=0; i < document.frm_income_tax_return.rdb_if_nri_stay_182_days.length; i++)
  		 {
   			if (document.frm_income_tax_return.rdb_if_nri_stay_182_days[i].checked)
     		 {
       			 if_nri_stay_182_days = document.frm_income_tax_return.rdb_if_nri_stay_182_days[i].value;
     		 }
   		} 
//alert(itr_category);
 	   var txt_chk_lic_ppf = $("#txt_chk_lic_ppf").val();
	   var txt_chk_ulip_mutul_funds = $("#txt_chk_ulip_mutul_funds").val();
	   var txt_chk_education_fees = $("#txt_chk_education_fees").val();
	   var txt_chk_housing_loan = $("#txt_chk_housing_loan").val();
	   var txt_chk_mediclaim = $("#txt_chk_mediclaim").val();
	   var txt_chk_rent_paid = $("#txt_chk_rent_paid").val();
	   var txt_chk_physically_handicapped = $("#txt_chk_physically_handicapped").val();
	   var table_name = $("#txt_table_name").val();

     
     
$.post('../controller/update_income_tax_return.php', {itr_no:itr_no, token_no:token_no, date:date, name_of_frim:name_of_frim, contitution:contitution, name_of_authorised_signatory:name_of_authorised_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pincode:pincode, nature_of_business:nature_of_business, account_maintained:account_maintained, lic_ppf:lic_ppf, ulip_mutul_funds:ulip_mutul_funds, education_fees:education_fees, housing_loan:housing_loan, mediclaim:mediclaim, donations:donations, rent_paid:rent_paid, physically_handicapped:physically_handicapped,details_of_investment_during_year:details_of_investment_during_year,details_of_assets_addition_during_year:details_of_assets_addition_during_year,explanation_of_bank_accounts:explanation_of_bank_accounts,estimated_charges:estimated_charges,details_of_bank_accounts:details_of_bank_accounts,details_of_cash_deposited:details_of_cash_deposited,check_26_statment:check_26_statment,check_advance_tax_and_tds_details:check_advance_tax_and_tds_details,details_of_receipts_and_payments:details_of_receipts_and_payments,details_of_abnormal_transactions:details_of_abnormal_transactions,details_of_payment_of_statutory_dues:details_of_payment_of_statutory_dues,housing_loan_other_loan_statements:housing_loan_other_loan_statements,form_no_16:form_no_16,if_capital_asset_sold_purchase_details:if_capital_asset_sold_purchase_details,if_nri_get_passport_copy:if_nri_get_passport_copy,bill_no:bill_no,bill_date:bill_date,amount:amount, prepared_by:prepared_by, work_done_by:work_done_by, approved_by:approved_by,itr_category:itr_category,itr_category:itr_category,year:year,pan_number:pan_number, details_of_investment_during_year:details_of_investment_during_year,pan_no_for_donation:pan_no_for_donation,name_of_foundation:name_of_foundation,donation_amount:donation_amount,housing_loan_statements:housing_loan_statements,housing_loan_interest_amount:housing_loan_interest_amount,housing_loan_principal_amount:housing_loan_principal_amount,housing_other_loan_statements:housing_other_loan_statements,drawings_amount:drawings_amount,shares_sale_purchase_ledger:shares_sale_purchase_ledger,sale_purchase_property_index2:sale_purchase_property_index2,income_from_other_interest:income_from_other_interest,dividend:dividend,other_income:other_income,housing_loan_statements_other:housing_loan_statements_other,housing_property:housing_property,housing_property_amount:housing_property_amount,interest_on_housing_loan_amount:interest_on_housing_loan_amount,municipal_tax_paid_amount:municipal_tax_paid_amount,other_expeness_amount:other_expeness_amount,agricultural_income:agricultural_income,exempt_income:exempt_income,if_nri_stay_182_days:if_nri_stay_182_days,txt_chk_lic_ppf:txt_chk_lic_ppf,txt_chk_ulip_mutul_funds:txt_chk_ulip_mutul_funds,txt_chk_education_fees:txt_chk_education_fees,txt_chk_housing_loan:txt_chk_housing_loan,txt_chk_mediclaim:txt_chk_mediclaim,txt_chk_rent_paid:txt_chk_rent_paid,txt_chk_physically_handicapped:txt_chk_physically_handicapped,table_name:table_name
}, function(data){
				$('#error').text(data);
});
}


///////////////////////////////////////end of income tax return///////////////////////////////////////////




///////////////////////////////////////rectification//////////////////////////////////////////////////////


function validate_rectification_of_incomet_tax()
	{

	  var a = document.getElementById("txt_r154_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name").value; 
	  
	  var btn = document.getElementById("btn_rectification_incom_tax");
	  var btn_creat_task = document.getElementById('bt_create_task');
      var bt_save = document.getElementById('bt_save');
		
	  if(a!='' && b!='' && c!='select' && d!='')
	  { 
	 
	    btn.disabled = true;
		//btn_creat_task.style.display ='block' ;
	   // bt_save.style.display ='none';
		
	  }
	  else
	  {
	    btn.disabled = false;
	  }
	}
	
	
	

function rectification_of_incomet_tax()
{	 	
  // alert(validate_generic_remark_compulsory());
   if(validate_generic_remark_compulsory()==false)
   {return false ;}
   
    validate_rectification_of_incomet_tax();
    var regi_no =$("#txt_r154_no").val();
	var rg_date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var rg_name = $("#txt_name").val();
	var ay = $("#txt_ay").val();
	var cpc_no = $("#txt_cpc_no").val();
	var date_order =$("#txt_date_of_order").val();
	//var resion_notice = $("#txt_reason_for_notice").val();
	var incom_tax = $("#txt_aggreate_income_tax_liability").val();
	var total_tax = $("#txt_total_tax_credit_allowed").val();
	var contact_no = $("#txt_contact_no").val();
	var estimated_charges = $("#txt_estimated_charges").val();
	var client_reply = $("#txt_client_reply").val();
	var bill_date = $("#txt_bill_date").val();
	var bill_amount = $("#txt_bill_amount").val();
	var reference_number = $("#txt_reference_number").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();
	var pan_number = $("#txt_pan_number").val();
	
	var address1 = $("#txt_address1").val();
	var address2 = $("#txt_address2").val();
	var address3 = $("#txt_address3").val();
	var address4 = $("#txt_address4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var date_of_birth = $("#txt_date_of_birth").val();
	
	var type_of_notice = $("#txt_type_of_notice").val();
	
	var depreciation = '';
		
   			if (document.frm_rectification_us_incom_tax.chk_depreciation.checked == true)
     		 {
       			 depreciation = document.frm_rectification_us_incom_tax.chk_depreciation.value;
     		 }
			 
   var tds_credit = '';
		
   			if (document.frm_rectification_us_incom_tax.chk_tds_credit.checked == true)
     		 {
       			 tds_credit = document.frm_rectification_us_incom_tax.chk_tds_credit.value;
     		 }	
			 
	var self_assessment_tax_credit = '';
		
   			if (document.frm_rectification_us_incom_tax.chk_self_assessment_tax_credit.checked == true)
     		 {
       			 self_assessment_tax_credit = document.frm_rectification_us_incom_tax.chk_self_assessment_tax_credit.value;
     		 }	
	
	var difference_in_chapter_via = '';
		
   			if (document.frm_rectification_us_incom_tax.chk_difference_in_chapter_via.checked == true)
     		 {
       			 difference_in_chapter_via = document.frm_rectification_us_incom_tax.chk_difference_in_chapter_via.value;
     		 }
			 
   var non_issuance_of_refund = '';
		
   			if (document.frm_rectification_us_incom_tax.chk_non_issuance_of_refund.checked == true)
     		 {
       			 non_issuance_of_refund = document.frm_rectification_us_incom_tax.chk_non_issuance_of_refund.value;
     		 }
			 
 var difference_in_interest_calculation = '';
		
   			if (document.frm_rectification_us_incom_tax.chk_difference_in_interest_calculation.checked == true)
     		 {
       			 difference_in_interest_calculation = document.frm_rectification_us_incom_tax.chk_difference_in_interest_calculation.value;
     		 }	
			 
	 var fbt = '';
		
   			if (document.frm_rectification_us_incom_tax.chk_fbt.checked == true)
     		 {
       			 fbt = document.frm_rectification_us_incom_tax.chk_fbt.value;
     		 }
			 
	var difference_in_various_heads_of_income = '';
		
   			if (document.frm_rectification_us_incom_tax.chk_difference_in_various_heads_of_income.checked == true)
     		 {
       			 difference_in_various_heads_of_income = document.frm_rectification_us_incom_tax.chk_difference_in_various_heads_of_income.value;
     		 }
			 
	var refund_of_current_year = '';
		
   			if (document.frm_rectification_us_incom_tax.chk_refund_of_current_year.checked == true)
     		 {
       			 refund_of_current_year = document.frm_rectification_us_incom_tax.chk_refund_of_current_year.value;
     		 }	
			 
	var other = '';
		
   			if (document.frm_rectification_us_incom_tax.chk_other.checked == true)
     		 {
       			 other = document.frm_rectification_us_incom_tax.chk_other.value;
     		 }			 
	
	
	
	var date_of_receipt_of_the_notice = $("#txt_date_of_receipt_of_the_notice").val();
	var due_date_for_replying_to_the_notice = $("#txt_due_date_for_replying_to_the_notice").val();
	var gorss_total_income = $("#txt_gorss_total_income").val();
	var details_of_original_return = $("#txt_details_of_original_return").val();
   	var type_of_itr = $("#txt_type_of_itr").val();
	
	var rectification_done_for_rejected = '';
		for (var i=0; i < document.frm_rectification_us_incom_tax.rdb_rectification_done_for_rejected.length; i++)
  		 {
   			if (document.frm_rectification_us_incom_tax.rdb_rectification_done_for_rejected[i].checked)
     		 {
       			 rectification_done_for_rejected = document.frm_rectification_us_incom_tax.rdb_rectification_done_for_rejected[i].value;
     		 }
   		}
		
		var tax_audit_applicable = '';
		for (var i=0; i < document.frm_rectification_us_incom_tax.rdb_tax_audit_applicable.length; i++)
  		 {
   			if (document.frm_rectification_us_incom_tax.rdb_tax_audit_applicable[i].checked)
     		 {
       			 tax_audit_applicable = document.frm_rectification_us_incom_tax.rdb_tax_audit_applicable[i].value;
     		 }
   		}
		
	//alert("Please Enter Remark");
	
	
	
	

	
	$.post('../controller/add_rectification.php', { regi_no:regi_no,rg_date:rg_date, token_no:token_no , rg_name:rg_name ,ay:ay , cpc_no:cpc_no , date_order:date_order,incom_tax:incom_tax,total_tax:total_tax,contact_no:contact_no,estimated_charges:estimated_charges,client_reply:client_reply,bill_date:bill_date,bill_amount:bill_amount,reference_number:reference_number,prepared_by:prepared_by, work_done_by:work_done_by,cust_code:cust_code,year:year,pan_number:pan_number,address1:address1,address2:address2,address3:address3,address4:address4,city:city,state:state,pincode:pincode,date_of_birth:date_of_birth,type_of_notice:type_of_notice,depreciation:depreciation,tds_credit:tds_credit,self_assessment_tax_credit:self_assessment_tax_credit,difference_in_chapter_via:difference_in_chapter_via,non_issuance_of_refund:non_issuance_of_refund,difference_in_interest_calculation:difference_in_interest_calculation,fbt:fbt,difference_in_various_heads_of_income:difference_in_various_heads_of_income,refund_of_current_year:refund_of_current_year,other:other,date_of_receipt_of_the_notice:date_of_receipt_of_the_notice,due_date_for_replying_to_the_notice:due_date_for_replying_to_the_notice,gorss_total_income:gorss_total_income,details_of_original_return:details_of_original_return,type_of_itr:type_of_itr,rectification_done_for_rejected:rectification_done_for_rejected,tax_audit_applicable:tax_audit_applicable}, function(data){
				$('#error').text(data);
});	
	
}




function button_enable_update_rectification()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_rectification_incom_tax');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}



function upd_rectification_of_incomet_tax()
{	  
   if(validate_generic_remark_compulsory()==false)
   {return false ;}
  
    button_enable_update_rectification();

    var regi_no =$("#txt_r154_no").val();
	var rg_date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var rg_name = $("#txt_name").val();
	var ay = $("#txt_ay").val();
	var cpc_no = $("#txt_cpc_no").val();
	var date_order =$("#txt_date_of_order").val();
	//var resion_notice = $("#txt_reason_for_notice").val();
	var incom_tax = $("#txt_aggreate_income_tax_liability").val();
	var total_tax = $("#txt_total_tax_credit_allowed").val();
	var contact_no = $("#txt_contact_no").val();
	var estimated_charges = $("#txt_estimated_charges").val();
	var client_reply = $("#txt_client_reply").val();
	var bill_date = $("#txt_bill_date").val();
	var bill_amount = $("#txt_bill_amount").val();
	var reference_number = $("#txt_reference_number").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	var address1 = $("#txt_address1").val();
	var address2 = $("#txt_address2").val();
	var address3 = $("#txt_address3").val();
	var address4 = $("#txt_address4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var date_of_birth = $("#txt_date_of_birth").val();
	
	var type_of_notice = $("#txt_type_of_notice").val();
	
	var depreciation = '';
		
   			if (document.frm_update_rectification_us_incom_tax.chk_depreciation.checked == true)
     		 {
       			 depreciation = document.frm_update_rectification_us_incom_tax.chk_depreciation.value;
     		 }
			 
   var tds_credit = '';
		
   			if (document.frm_update_rectification_us_incom_tax.chk_tds_credit.checked == true)
     		 {
       			 tds_credit = document.frm_update_rectification_us_incom_tax.chk_tds_credit.value;
     		 }	
			 
	var self_assessment_tax_credit = '';
		
   			if (document.frm_update_rectification_us_incom_tax.chk_self_assessment_tax_credit.checked == true)
     		 {
       			 self_assessment_tax_credit = document.frm_update_rectification_us_incom_tax.chk_self_assessment_tax_credit.value;
     		 }	
	
	var difference_in_chapter_via = '';
		
   			if (document.frm_update_rectification_us_incom_tax.chk_difference_in_chapter_via.checked == true)
     		 {
       			 difference_in_chapter_via = document.frm_update_rectification_us_incom_tax.chk_difference_in_chapter_via.value;
     		 }
			 
   var non_issuance_of_refund = '';
		
   			if (document.frm_update_rectification_us_incom_tax.chk_non_issuance_of_refund.checked == true)
     		 {
       			 non_issuance_of_refund = document.frm_update_rectification_us_incom_tax.chk_non_issuance_of_refund.value;
     		 }
			 
 var difference_in_interest_calculation = '';
		
   			if (document.frm_update_rectification_us_incom_tax.chk_difference_in_interest_calculation.checked == true)
     		 {
       			 difference_in_interest_calculation = document.frm_update_rectification_us_incom_tax.chk_difference_in_interest_calculation.value;
     		 }	
			 
	 var fbt = '';
		
   			if (document.frm_update_rectification_us_incom_tax.chk_fbt.checked == true)
     		 {
       			 fbt = document.frm_update_rectification_us_incom_tax.chk_fbt.value;
     		 }
			 
	var difference_in_various_heads_of_income = '';
		
   			if (document.frm_update_rectification_us_incom_tax.chk_difference_in_various_heads_of_income.checked == true)
     		 {
       			 difference_in_various_heads_of_income = document.frm_update_rectification_us_incom_tax.chk_difference_in_various_heads_of_income.value;
     		 }
			 
	var refund_of_current_year = '';
		
   			if (document.frm_update_rectification_us_incom_tax.chk_refund_of_current_year.checked == true)
     		 {
       			 refund_of_current_year = document.frm_update_rectification_us_incom_tax.chk_refund_of_current_year.value;
     		 }	
			 
	var other = '';
		
   			if (document.frm_update_rectification_us_incom_tax.chk_other.checked == true)
     		 {
       			 other = document.frm_update_rectification_us_incom_tax.chk_other.value;
     		 }			 
	
	
	
	var date_of_receipt_of_the_notice = $("#txt_date_of_receipt_of_the_notice").val();
	var due_date_for_replying_to_the_notice = $("#txt_due_date_for_replying_to_the_notice").val();
	var gorss_total_income = $("#txt_gorss_total_income").val();
	var details_of_original_return = $("#txt_details_of_original_return").val();
   	var type_of_itr = $("#txt_type_of_itr").val();
	
	var rectification_done_for_rejected = '';
		for (var i=0; i < document.frm_update_rectification_us_incom_tax.rdb_rectification_done_for_rejected.length; i++)
  		 {
   			if (document.frm_update_rectification_us_incom_tax.rdb_rectification_done_for_rejected[i].checked)
     		 {
       			 rectification_done_for_rejected = document.frm_update_rectification_us_incom_tax.rdb_rectification_done_for_rejected[i].value;
     		 }
   		}
		
		var tax_audit_applicable = '';
		for (var i=0; i < document.frm_update_rectification_us_incom_tax.rdb_tax_audit_applicable.length; i++)
  		 {
   			if (document.frm_update_rectification_us_incom_tax.rdb_tax_audit_applicable[i].checked)
     		 {
       			 tax_audit_applicable = document.frm_update_rectification_us_incom_tax.rdb_tax_audit_applicable[i].value;
     		 }
   		}
	
	
	$.post('../controller/update_rectification.php', { regi_no:regi_no , rg_date:rg_date, token_no:token_no , rg_name:rg_name ,ay:ay , cpc_no:cpc_no , date_order:date_order ,incom_tax:incom_tax , total_tax:total_tax , contact_no:contact_no , estimated_charges:estimated_charges , client_reply:client_reply ,bill_date:bill_date,bill_amount:bill_amount,reference_number:reference_number,
		  prepared_by:prepared_by, work_done_by:work_done_by,address1:address1,address2:address2,address3:address3,address4:address4,city:city,state:state,pincode:pincode,date_of_birth:date_of_birth,type_of_notice:type_of_notice,depreciation:depreciation,tds_credit:tds_credit,self_assessment_tax_credit:self_assessment_tax_credit,difference_in_chapter_via:difference_in_chapter_via,non_issuance_of_refund:non_issuance_of_refund,difference_in_interest_calculation:difference_in_interest_calculation,fbt:fbt,difference_in_various_heads_of_income:difference_in_various_heads_of_income,refund_of_current_year:refund_of_current_year,other:other,date_of_receipt_of_the_notice:date_of_receipt_of_the_notice,due_date_for_replying_to_the_notice:due_date_for_replying_to_the_notice,gorss_total_income:gorss_total_income,details_of_original_return:details_of_original_return,type_of_itr:type_of_itr,rectification_done_for_rejected:rectification_done_for_rejected,tax_audit_applicable:tax_audit_applicable}, function(data){
				$('#error').text(data);
});	
}



///////////////////////////////////////////////////////////////////end of rectification////////////////////////////////////////////////



///////////////////////////////////////////////////////////////////income tax assessment////////////////////////////////////////////////

function validation_income_tax_assessment()
{

var a = document.getElementById('txt_name_of_the_firm').value;
var b = document.getElementById('rd_constitution').value;
var c = document.getElementById('txt_name_of_authorized_signatory').value;
var d = document.getElementById('txt_address_of_business_place1').value;
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');

var btn = document.getElementById('btn_income_tax_assessment');

var radio_constitution = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_add_income_tax_assessment.rd_constitution[i].value;
     		 }
   		}

	if(a!='' && b!='' && c!='' && radio_constitution!='')
	{
		btn.disabled = true;
      //btn_creat_task.style.display ='block' ;
	  //bt_save.style.display ='none';
	}
	else
	  {
	    btn.disabled = false;
	  }


}



function add_income_tax_assessment()
{   
    if(validate_generic_remark_compulsory()==false)
    {return false ;}
	validation_income_tax_assessment();
    var ita = $("#txt_ita_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_firm = $("#txt_name_of_the_firm").val();

	
    var radio_constitution = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_constitution.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_add_income_tax_assessment.rd_constitution[i].value;
     		 }
   		}
			 		 
	var name_authorised_signatory = $("#txt_name_of_authorized_signatory").val();
	
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();

   		
	var rd_get_qutioniare_income_tax = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_get_qutioniare_income_tax.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_get_qutioniare_income_tax[i].checked)
     		 {
       			 rd_get_qutioniare_income_tax = document.frm_add_income_tax_assessment.rd_get_qutioniare_income_tax[i].value;
     		 }
   		}
	
	/*var rd_prepare_answer_per_qutioniare = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_prepare_answer_per_qutioniare.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_prepare_answer_per_qutioniare[i].checked)
     		 {
       			 rd_prepare_answer_per_qutioniare = document.frm_add_income_tax_assessment.rd_prepare_answer_per_qutioniare[i].value;
     		 }
   		}*/
		
	var rd_copy_balace_sheet_profit_loss = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_copy_balace_sheet_profit_loss.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_copy_balace_sheet_profit_loss[i].checked)
     		 {
       			 rd_copy_balace_sheet_profit_loss = document.frm_add_income_tax_assessment.rd_copy_balace_sheet_profit_loss[i].value;
     		 }
   		}
	
	/*var rd_prepare_letter_authority = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_prepare_letter_authority.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_prepare_letter_authority[i].checked)
     		 {
       			 rd_prepare_letter_authority = document.frm_add_income_tax_assessment.rd_prepare_letter_authority[i].value;
     		 }
   		}
		*/
	
	var rd_get_details_invesment = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_get_details_invesment.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_get_details_invesment[i].checked)
     		 {
       			 rd_get_details_invesment = document.frm_add_income_tax_assessment.rd_get_details_invesment[i].value;
     		 }
   		}
		
	var get_details_invesment_text = $("#txt_get_details_invesment_text").val();

    var rd_get_details_assets = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_get_details_assets.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_get_details_assets[i].checked)
     		 {
       			 rd_get_details_assets = document.frm_add_income_tax_assessment.rd_get_details_assets[i].value;
     		 }
   		}
	
	var get_details_assets_text = $("#txt_get_details_assets_text").val();
  	/*var rd_arrange_supporting_bill = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_arrange_supporting_bill.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_arrange_supporting_bill[i].checked)
     		 {
       			 rd_arrange_supporting_bill = document.frm_add_income_tax_assessment.rd_arrange_supporting_bill[i].value;
     		 }
   		}
		
	var arrange_supporting_bill_text = $("#txt_arrange_supporting_bill_text").val();*/
	
	var estimated_charges = $("#txt_estimated_charges").val();
		
	var rd_details_bank_accounts = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_details_bank_accounts.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_details_bank_accounts[i].checked)
     		 {
       			 rd_details_bank_accounts = document.frm_add_income_tax_assessment.rd_details_bank_accounts[i].value;
     		 }
   		}
	
	
	var rd_details_cash_details = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_details_cash_details.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_details_cash_details[i].checked)
     		 {
       			 rd_details_cash_details = document.frm_add_income_tax_assessment.rd_details_cash_details[i].value;
     		 }
   		}
	
	var rd_check_26_statement = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_check_26_statement.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_check_26_statement[i].checked)
     		 {
       			 rd_check_26_statement = document.frm_add_income_tax_assessment.rd_check_26_statement[i].value;
     		 }
   		}
	var check_26_statement_text = $("#txt_check_26_statement_text").val();
	
/*	var rd_check_advance_tax = '';
		for (var i=0; i < document.frm_add_income_tax_assessment.rd_check_advance_tax.length; i++)
  		 {
   			if (document.frm_add_income_tax_assessment.rd_check_advance_tax[i].checked)
     		 {
       			 rd_check_advance_tax = document.frm_add_income_tax_assessment.rd_check_advance_tax[i].value;
     		 }
   		}
	
	var check_advance_tax_text = $("#txt_check_advance_tax_text").val();*/	
	
	var any_other_information = $("#txt_any_other_information").val();
	var bill_no = $("#txt_bill_no").val();	
	var bill_date = $("#txt_bill_date").val();
	var amount = $("#txt_amount").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var cust_code = $("#txt_client_code").val();
	var year = $("#txt_finacial_year").val();
	var upload_file = $("#upload_file").val();
	var pan_number = $("#txt_pan_number").val();
    var arrange_supporting_bill_text = $("#txt_arrange_supporting_bill_text").val();

$.post('../controller/add_income_tax_assessment.php', {ita:ita,date:date,token_no:token_no,name_firm:name_firm,radio_constitution:radio_constitution,name_authorised_signatory:name_authorised_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pincode:pincode,rd_get_qutioniare_income_tax:rd_get_qutioniare_income_tax/*,rd_prepare_answer_per_qutioniare:rd_prepare_answer_per_qutioniare*/,rd_copy_balace_sheet_profit_loss:rd_copy_balace_sheet_profit_loss/*,rd_prepare_letter_authority:rd_prepare_letter_authority*/,rd_get_details_invesment:rd_get_details_invesment,get_details_invesment_text:get_details_invesment_text,rd_get_details_assets:rd_get_details_assets,get_details_assets_text:get_details_assets_text/*,rd_arrange_supporting_bill:rd_arrange_supporting_bill,arrange_supporting_bill_text:arrange_supporting_bill_text*/,estimated_charges:estimated_charges,rd_details_bank_accounts:rd_details_bank_accounts,rd_details_cash_details:rd_details_cash_details,rd_check_26_statement:rd_check_26_statement,check_26_statement_text:check_26_statement_text/*,rd_check_advance_tax:rd_check_advance_tax,check_advance_tax_text:check_advance_tax_text*/,any_other_information:any_other_information,bill_no:bill_no,bill_date:bill_date,amount:amount,prepared_by:prepared_by,work_done_by:work_done_by,cust_code:cust_code,year:year,upload_file:upload_file,pan_number:pan_number,arrange_supporting_bill_text:arrange_supporting_bill_text}, 
function(data){

$('#error').text(data);
});	
}


function button_enable_update_income_tax_assessment()
{

var a = document.getElementById('txt_name_of_the_firm').value;
var b = document.getElementById('rd_constitution').value;
var c = document.getElementById('txt_name_of_authorized_signatory').value;
var d = document.getElementById('txt_address_of_business_place1').value;
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_income_tax_assessment');
var btn_creat_task = document.getElementById('bt_create_task');

var radio_constitution = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_constitution.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_update_income_tax_assessment.rd_constitution[i].value;
     		 }
   		}
var bt_save = document.getElementById('bt_save');
	if(a!='' && b!='' && c!='' && radio_constitution!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}



function update_income_tax_assessment()
{
	if(validate_generic_remark_compulsory()==false)
    {return false ;}
	button_enable_update_income_tax_assessment();
    var ita = $("#txt_ita_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name_firm = $("#txt_name_of_the_firm").val();
	
    var radio_constitution = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_constitution.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_constitution[i].checked)
     		 {
       			 radio_constitution = document.frm_update_income_tax_assessment.rd_constitution[i].value;
     		 }
   		}
			 		 
	var name_authorised_signatory = $("#txt_name_of_authorized_signatory").val();
	
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();

   		
	var rd_get_qutioniare_income_tax = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_get_qutioniare_income_tax.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_get_qutioniare_income_tax[i].checked)
     		 {
       			 rd_get_qutioniare_income_tax = document.frm_update_income_tax_assessment.rd_get_qutioniare_income_tax[i].value;
     		 }
   		}
	
	/*var rd_prepare_answer_per_qutioniare = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_prepare_answer_per_qutioniare.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_prepare_answer_per_qutioniare[i].checked)
     		 {
       			 rd_prepare_answer_per_qutioniare = document.frm_update_income_tax_assessment.rd_prepare_answer_per_qutioniare[i].value;
     		 }
   		}*/
		
	var rd_copy_balace_sheet_profit_loss = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_copy_balace_sheet_profit_loss.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_copy_balace_sheet_profit_loss[i].checked)
     		 {
       			 rd_copy_balace_sheet_profit_loss = document.frm_update_income_tax_assessment.rd_copy_balace_sheet_profit_loss[i].value;
     		 }
   		}
	
	/*var rd_prepare_letter_authority = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_prepare_letter_authority.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_prepare_letter_authority[i].checked)
     		 {
       			 rd_prepare_letter_authority = document.frm_update_income_tax_assessment.rd_prepare_letter_authority[i].value;
     		 }
   		}*/
		
	
	var rd_get_details_invesment = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_get_details_invesment.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_get_details_invesment[i].checked)
     		 {
       			 rd_get_details_invesment = document.frm_update_income_tax_assessment.rd_get_details_invesment[i].value;
     		 }
   		}
		
	var get_details_invesment_text = $("#txt_get_details_invesment_text").val();

    var rd_get_details_assets = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_get_details_assets.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_get_details_assets[i].checked)
     		 {
       			 rd_get_details_assets = document.frm_update_income_tax_assessment.rd_get_details_assets[i].value;
     		 }
   		}
	
	var get_details_assets_text = $("#txt_get_details_assets_text").val();
	
  	/*var rd_arrange_supporting_bill = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_arrange_supporting_bill.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_arrange_supporting_bill[i].checked)
     		 {
       			 rd_arrange_supporting_bill = document.frm_update_income_tax_assessment.rd_arrange_supporting_bill[i].value;
     		 }
   		}*/
		
	//var arrange_supporting_bill_text = $("#txt_arrange_supporting_bill_text").val();
	
	var estimated_charges = $("#txt_estimated_charges").val();
		
	var rd_details_bank_accounts = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_details_bank_accounts.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_details_bank_accounts[i].checked)
     		 {
       			 rd_details_bank_accounts = document.frm_update_income_tax_assessment.rd_details_bank_accounts[i].value;
     		 }
   		}
	
	
	var rd_details_cash_details = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_details_cash_details.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_details_cash_details[i].checked)
     		 {
       			 rd_details_cash_details = document.frm_update_income_tax_assessment.rd_details_cash_details[i].value;
     		 }
   		}
	
	var rd_check_26_statement = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_check_26_statement.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_check_26_statement[i].checked)
     		 {
       			 rd_check_26_statement = document.frm_update_income_tax_assessment.rd_check_26_statement[i].value;
     		 }
   		}
	var check_26_statement_text = $("#txt_check_26_statement_text").val();
	
	/*var rd_check_advance_tax = '';
		for (var i=0; i < document.frm_update_income_tax_assessment.rd_check_advance_tax.length; i++)
  		 {
   			if (document.frm_update_income_tax_assessment.rd_check_advance_tax[i].checked)
     		 {
       			 rd_check_advance_tax = document.frm_update_income_tax_assessment.rd_check_advance_tax[i].value;
     		 }
   		}
	
	var check_advance_tax_text = $("#txt_check_advance_tax_text").val();	*/
	var any_other_information = $("#txt_any_other_information").val();
	var bill_no = $("#txt_bill_no").val();	
	var bill_date = $("#txt_bill_date").val();
	var amount = $("#txt_amount").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	var year = $("#txt_finacial_year").val();
	var arrange_supporting_bill_text = $("#txt_arrange_supporting_bill_text").val();

$.post('../controller/update_income_tax_assessment.php', {ita:ita,date:date,token_no:token_no,name_firm:name_firm,radio_constitution:radio_constitution,name_authorised_signatory:name_authorised_signatory,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pincode:pincode,rd_get_qutioniare_income_tax:rd_get_qutioniare_income_tax/*,rd_prepare_answer_per_qutioniare:rd_prepare_answer_per_qutioniare*/,rd_copy_balace_sheet_profit_loss:rd_copy_balace_sheet_profit_loss/*,rd_prepare_letter_authority:rd_prepare_letter_authority*/,rd_get_details_invesment:rd_get_details_invesment,get_details_invesment_text:get_details_invesment_text,rd_get_details_assets:rd_get_details_assets,get_details_assets_text:get_details_assets_text/*,rd_arrange_supporting_bill:rd_arrange_supporting_bill,arrange_supporting_bill_text:arrange_supporting_bill_text*/,estimated_charges:estimated_charges,rd_details_bank_accounts:rd_details_bank_accounts,rd_details_cash_details:rd_details_cash_details,rd_check_26_statement:rd_check_26_statement,check_26_statement_text:check_26_statement_text/*,rd_check_advance_tax:rd_check_advance_tax,check_advance_tax_text:check_advance_tax_text*/,any_other_information:any_other_information,bill_no:bill_no,bill_date:bill_date,amount:amount,prepared_by:prepared_by,work_done_by:work_done_by,year:year,arrange_supporting_bill_text:arrange_supporting_bill_text}, 
function(data){

$('#error').text(data);
});
		
}







///////////////////////////////////////////////////////////////////end income tax assessment////////////////////////////////////////////////



///////////////////////////////////////////////////////////////////etds filling/return////////////////////////////////////////////////


function validate_e_tds()
{

var objA1 = document.getElementById('btn_add_etds_filing');

var objA2 = document.getElementById('add_new');

var a = document.getElementById('txt_etf_no').value;
var b = document.getElementById('cmb_token_no').value;
var c = document.getElementById('txt_name_of_frim').value;
var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');

 if(a!='' && b!='select' && c!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
 // btn_creat_task.style.display ='block' ;
	  //  bt_save.style.display ='none';
}
}


function add_etds_filing()
{	
       if(validate_generic_remark_compulsory()==false)
        {return false ;}

       validate_e_tds();
       var etf_no = $("#txt_etf_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var date = $("#txt_date").val();
	   var name_of_frim = $("#txt_name_of_frim").val();
	   var tan_number = $("#txt_tan_number").val();
	   //var name = $("#txt_name").val();
	   var address1 = $("#txt_address1").val();
	   var address2 = $("#txt_address2").val();
	   var address3 = $("#txt_address3").val();
	   var address4 = $("#txt_address4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var pincode = $("#txt_pincode").val();
	   var pan_no = $("#txt_pan_no").val();
	   var financial_year = $("#txt_financial_year").val();	
	   var cust_code = $("#txt_cust_code").val();	
	   
		var type_of_return = '';
		 for (var i=0; i < document.frm_e_tds_filing.rdb_type_of_return.length; i++)
  		 {
   			if (document.frm_e_tds_filing.rdb_type_of_return[i].checked)
     		 {
       			 type_of_return = document.frm_e_tds_filing.rdb_type_of_return[i].value;
     		 }
   		}  
		
	  
	   var information_about_return = '';
		 for (var i=0; i < document.frm_e_tds_filing.rdb_information_about_return.length; i++)
  		 {
   			if (document.frm_e_tds_filing.rdb_information_about_return[i].checked)
     		 {
       			 information_about_return = document.frm_e_tds_filing.rdb_information_about_return[i].value;
     		 }
   		}  
        
		var rate_of_tds_contractors = $("#txt_rate_of_tds_contractors").val();	
	    var amount_paid_contractors = $("#txt_amount_paid_contractors").val();	
		var amount_deducted_as_tds_contractors = $("#txt_amount_deducted_as_tds_contractors").val();
		
		var rate_of_tds_interest = $("#txt_rate_of_tds_interest").val();	
		var amount_paid_interest = $("#txt_amount_paid_interest").val();	
		var amount_deducted_as_tds_interest = $("#txt_amount_deducted_as_tds_interest").val();
		
		var rate_of_tds_commission_brokerage = $("#txt_rate_of_tds_commission_brokerage").val();	
		var amount_paid_commission_brokerage = $("#txt_amount_paid_commission_brokerage").val();	
		var amount_deducted_as_tds_commission_brokerage = $("#txt_amount_deducted_as_tds_commission_brokerage").val();
		
		var rate_of_tds_professional_fess = $("#txt_rate_of_tds_professional_fess").val();	
		var amount_paid_professional_fess = $("#txt_amount_paid_professional_fess").val();	
		var amount_deducted_as_tds_professional_fess = $("#txt_amount_deducted_as_tds_professional_fess").val();
		
		var rate_of_tds_rent = $("#txt_rate_of_tds_rent").val();
		var amount_paid_rent = $("#txt_amount_paid_rent").val();
		var amount_deducted_as_tds_rent = $("#txt_amount_deducted_as_tds_rent").val();
		
		var rate_of_tds_salary = $("#txt_rate_of_tds_salary").val();
		var amount_paid_salary = $("#txt_amount_paid_salary").val();
		var amount_deducted_as_tds_salary = $("#txt_amount_deducted_as_tds_salary").val();
		
		var rate_of_tds_other = $("#txt_rate_of_tds_other").val();
		var amount_paid_other = $("#txt_amount_paid_other").val();
		var amount_deducted_as_tds_other = $("#txt_amount_deducted_as_tds_other").val();
		
		
		var details_of_tds_payment_made = '';
		 for (var i=0; i < document.frm_e_tds_filing.rdb_details_of_tds_payment_made.length; i++)
  		 {
   			if (document.frm_e_tds_filing.rdb_details_of_tds_payment_made[i].checked)
     		 {
       			 details_of_tds_payment_made = document.frm_e_tds_filing.rdb_details_of_tds_payment_made[i].value;
     		 }
   		}  
		
		
	   var bank_name = $("#txt_bank_name").val();
	   var account_no = $("#txt_account_no").val();
		
	  // var compile_all_data = $("#txt_compile_all_data").val();
	  //var validate_the_e_tds = $("#txt_validate_the_e_tds").val();
	   //var prepare_cd_and_submit = $("#txt_prepare_cd_and_submit").val();
	   var estimated_charges = $("#txt_estimated_charges").val();
	   var bill_no = $("#txt_bill_no").val();
	   var bill_date = $("#txt_bill_date").val();
	   var amount = $("#txt_amount").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();	
	   var approved_by = $("#txt_approved_by").val();	
	   
	   var total_rate_of_tds = $("#txt_total_rate_of_tds").val();
	   var total_amount_paid = $("#txt_total_amount_paid").val();
	   var total_amount_deducted_as_tds = $("#txt_total_amount_deducted_as_tds").val();	
	   var branch_of_bank = $("#txt_branch_of_bank").val();	
	   var amount_of_cheque = $("#txt_amount_of_cheque").val();	

       
$.post('../controller/add_etds_filing.php', {etf_no:etf_no, token_no:token_no, date:date, name_of_frim:name_of_frim, tan_number:tan_number, address1:address1,address2:address2,address3:address3,address4:address4,city:city,state:state,pincode:pincode, pan_no:pan_no,financial_year:financial_year,cust_code:cust_code, type_of_return:type_of_return,information_about_return:information_about_return, 
rate_of_tds_contractors:rate_of_tds_contractors, amount_paid_contractors:amount_paid_contractors, amount_deducted_as_tds_contractors:amount_deducted_as_tds_contractors,
	   rate_of_tds_interest:rate_of_tds_interest,amount_paid_interest:amount_paid_interest, amount_deducted_as_tds_interest:amount_deducted_as_tds_interest,
	   
	   rate_of_tds_commission_brokerage:rate_of_tds_commission_brokerage, amount_paid_commission_brokerage:amount_paid_commission_brokerage, amount_deducted_as_tds_commission_brokerage:amount_deducted_as_tds_commission_brokerage,
	   
	   rate_of_tds_professional_fess:rate_of_tds_professional_fess, amount_paid_professional_fess:amount_paid_professional_fess,amount_deducted_as_tds_professional_fess:amount_deducted_as_tds_professional_fess,rate_of_tds_rent:rate_of_tds_rent,amount_paid_rent:amount_paid_rent,amount_deducted_as_tds_rent:amount_deducted_as_tds_rent,rate_of_tds_other:rate_of_tds_other,rate_of_tds_salary:rate_of_tds_salary,amount_paid_salary:amount_paid_salary,amount_deducted_as_tds_salary:amount_deducted_as_tds_salary,amount_paid_other:amount_paid_other,amount_deducted_as_tds_other:amount_deducted_as_tds_other,details_of_tds_payment_made:details_of_tds_payment_made,bank_name:bank_name,account_no:account_no,estimated_charges:estimated_charges, bill_no:bill_no, bill_date:bill_date, amount:amount, prepared_by:prepared_by, work_done_by:work_done_by, approved_by:approved_by,total_rate_of_tds:total_rate_of_tds,total_amount_paid:total_amount_paid,total_amount_deducted_as_tds:total_amount_deducted_as_tds,branch_of_bank:branch_of_bank,amount_of_cheque:amount_of_cheque}, function(data){
				$('#error').text(data);
});
}

function button_enable_update_etds_filling()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_etds_filing');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}


function update_etds_filing(){
	
       if(validate_generic_remark_compulsory()==false)
        {return false ;}
		
	   button_enable_update_etds_filling();	
       var etf_no = $("#txt_etf_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var date = $("#txt_date").val();
	   var name_of_frim = $("#txt_name_of_frim").val();
	   var tan_number = $("#txt_tan_number").val();
	   //var name = $("#txt_name").val();
	   var address1 = $("#txt_address1").val();
	   var address2 = $("#txt_address2").val();
	   var address3 = $("#txt_address3").val();
	   var address4 = $("#txt_address4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var pincode = $("#txt_pincode").val();
	   var pan_no = $("#txt_pan_no").val();
	   var financial_year = $("#txt_financial_year").val();	
	   var cust_code = $("#txt_cust_code").val();	
	   
		var type_of_return = '';
		 for (var i=0; i < document.frm_e_tds_filing.rdb_type_of_return.length; i++)
  		 {
   			if (document.frm_e_tds_filing.rdb_type_of_return[i].checked)
     		 {
       			 type_of_return = document.frm_e_tds_filing.rdb_type_of_return[i].value;
     		 }
   		}  
		
	  
	   var information_about_return = '';
		 for (var i=0; i < document.frm_e_tds_filing.rdb_information_about_return.length; i++)
  		 {
   			if (document.frm_e_tds_filing.rdb_information_about_return[i].checked)
     		 {
       			 information_about_return = document.frm_e_tds_filing.rdb_information_about_return[i].value;
     		 }
   		}  
        
		var rate_of_tds_contractors = $("#txt_rate_of_tds_contractors").val();	
	    var amount_paid_contractors = $("#txt_amount_paid_contractors").val();	
		var amount_deducted_as_tds_contractors = $("#txt_amount_deducted_as_tds_contractors").val();
		
		var rate_of_tds_interest = $("#txt_rate_of_tds_interest").val();	
		var amount_paid_interest = $("#txt_amount_paid_interest").val();	
		var amount_deducted_as_tds_interest = $("#txt_amount_deducted_as_tds_interest").val();
		
		var rate_of_tds_commission_brokerage = $("#txt_rate_of_tds_commission_brokerage").val();	
		var amount_paid_commission_brokerage = $("#txt_amount_paid_commission_brokerage").val();	
		var amount_deducted_as_tds_commission_brokerage = $("#txt_amount_deducted_as_tds_commission_brokerage").val();
		
		var rate_of_tds_professional_fess = $("#txt_rate_of_tds_professional_fess").val();	
		var amount_paid_professional_fess = $("#txt_amount_paid_professional_fess").val();	
		var amount_deducted_as_tds_professional_fess = $("#txt_amount_deducted_as_tds_professional_fess").val();
		
		var rate_of_tds_rent = $("#txt_rate_of_tds_rent").val();
		var amount_paid_rent = $("#txt_amount_paid_rent").val();
		var amount_deducted_as_tds_rent = $("#txt_amount_deducted_as_tds_rent").val();
		
		var rate_of_tds_salary = $("#txt_rate_of_tds_salary").val();
		var amount_paid_salary = $("#txt_amount_paid_salary").val();
		var amount_deducted_as_tds_salary = $("#txt_amount_deducted_as_tds_salary").val();
		
		var rate_of_tds_other = $("#txt_rate_of_tds_other").val();
		var amount_paid_other = $("#txt_amount_paid_other").val();
		var amount_deducted_as_tds_other = $("#txt_amount_deducted_as_tds_other").val();
		
		
		var details_of_tds_payment_made = '';
		 for (var i=0; i < document.frm_e_tds_filing.rdb_details_of_tds_payment_made.length; i++)
  		 {
   			if (document.frm_e_tds_filing.rdb_details_of_tds_payment_made[i].checked)
     		 {
       			 details_of_tds_payment_made = document.frm_e_tds_filing.rdb_details_of_tds_payment_made[i].value;
     		 }
   		}  
		
		
	   var bank_name = $("#txt_bank_name").val();
	   var account_no = $("#txt_account_no").val();
		
	   //var compile_all_data = $("#txt_compile_all_data").val();
	   //var validate_the_e_tds = $("#txt_validate_the_e_tds").val();
	   //var prepare_cd_and_submit = $("#txt_prepare_cd_and_submit").val();
	   
	   var estimated_charges = $("#txt_estimated_charges").val();
	   var bill_no = $("#txt_bill_no").val();
	   var bill_date = $("#txt_bill_date").val();
	   var amount = $("#txt_amount").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var work_done_by = $("#txt_work_done_by").val();	
	   var approved_by = $("#txt_approved_by").val();	
	   
	   var total_rate_of_tds = $("#txt_total_rate_of_tds").val();
	   var total_amount_paid = $("#txt_total_amount_paid").val();
	   var total_amount_deducted_as_tds = $("#txt_total_amount_deducted_as_tds").val();	
	   var branch_of_bank = $("#txt_branch_of_bank").val();	
	   var amount_of_cheque = $("#txt_amount_of_cheque").val();	

  
   
$.post('../controller/update_etds_filing.php', {etf_no:etf_no, token_no:token_no, date:date, name_of_frim:name_of_frim, tan_number:tan_number , address1:address1,address2:address2,address3:address3,address4:address4,city:city,state:state,pincode:pincode, pan_no:pan_no,financial_year:financial_year,cust_code:cust_code, type_of_return:type_of_return,information_about_return:information_about_return, 
rate_of_tds_contractors:rate_of_tds_contractors, amount_paid_contractors:amount_paid_contractors, amount_deducted_as_tds_contractors:amount_deducted_as_tds_contractors,
	   rate_of_tds_interest:rate_of_tds_interest,amount_paid_interest:amount_paid_interest, amount_deducted_as_tds_interest:amount_deducted_as_tds_interest,
	   
	   rate_of_tds_commission_brokerage:rate_of_tds_commission_brokerage, amount_paid_commission_brokerage:amount_paid_commission_brokerage, amount_deducted_as_tds_commission_brokerage:amount_deducted_as_tds_commission_brokerage,
	   
	   rate_of_tds_professional_fess:rate_of_tds_professional_fess, amount_paid_professional_fess:amount_paid_professional_fess,amount_deducted_as_tds_professional_fess:amount_deducted_as_tds_professional_fess,rate_of_tds_rent:rate_of_tds_rent,amount_paid_rent:amount_paid_rent,amount_deducted_as_tds_rent:amount_deducted_as_tds_rent,rate_of_tds_other:rate_of_tds_other,rate_of_tds_salary:rate_of_tds_salary,amount_paid_salary:amount_paid_salary,amount_deducted_as_tds_salary:amount_deducted_as_tds_salary,amount_paid_other:amount_paid_other,amount_deducted_as_tds_other:amount_deducted_as_tds_other,details_of_tds_payment_made:details_of_tds_payment_made,bank_name:bank_name,account_no:account_no/*,compile_all_data:compile_all_data, validate_the_e_tds:validate_the_e_tds, prepare_cd_and_submit:prepare_cd_and_submit*/,estimated_charges:estimated_charges, bill_no:bill_no, bill_date:bill_date, amount:amount, prepared_by:prepared_by, work_done_by:work_done_by, approved_by:approved_by,total_rate_of_tds:total_rate_of_tds,total_amount_paid:total_amount_paid,total_amount_deducted_as_tds:total_amount_deducted_as_tds,branch_of_bank:branch_of_bank,amount_of_cheque:amount_of_cheque}, function(data){
				$('#error').text(data);
});
}


///////////////////////////////////////////////////////////////////end etds filling/return////////////////////////////////////////////////

///////////////////////////////////////////////////////////////////pan register////////////////////////////////////////////////

function validate_pan_register()
{
	
	  /*var a = document.getElementById("txt_pa_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;*/
	  var d = document.getElementById("txt_name").value;
	
	  var btn = document.getElementById("btn_add_pan_register");
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  if(/*a!='' && b!='' && c!='select' &&*/ d!='')
	  { 
	   btn.disabled = true;
	   //btn_creat_task.style.display ='block' ;//add this
	   //bt_save.style.display ='none';//two line for enable button 
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}	


function add_pan_register()
{
	 if(validate_generic_remark_compulsory()==false)
        {return false ;}
    validate_pan_register();
	var pr_no = $("#txt_pr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name = $("#txt_name").val();
	var name_of_father = $("#txt_name_of_father").val();
	var date_of_birth = $("#txt_date_of_birth").val();
	
	
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_financial_year").val();
	var cust_code = $("#txt_cust_code").val();
	
	var address_of_communication = $("#txt_address_of_communication").val();

	
	
	
	var ration_card = '';
			if (document.frm_add_pan_register.ration_card.checked == true)
     		 {
       			 ration_card = document.frm_add_pan_register.ration_card.value;
     		 }
			
   	var election_card = '';
		
   			if (document.frm_add_pan_register.election_card.checked == true)
     		 {
       			 election_card = document.frm_add_pan_register.election_card.value;
     		 }
   		
	var passport = '';
		
   			if (document.frm_add_pan_register.passport.checked == true)
     		 {
       			 passport = document.frm_add_pan_register.passport.value;
     		 }
   		
	var bank_account_passbook = '';
		
   			if (document.frm_add_pan_register.bank_account_passbook.checked == true)
     		 {
       			 bank_account_passbook = document.frm_add_pan_register.bank_account_passbook.value;
     		 }	
	
	var main_page_transaction_page = '';
		
   			if (document.frm_add_pan_register.main_page_transaction_page.checked == true)
     		 {
       			 main_page_transaction_page = document.frm_add_pan_register.main_page_transaction_page.value;
     		 }	
			 
	var photo= '';
        for (var i=0; i < document.frm_add_pan_register.rd_photo.length; i++)
  		 {
   			if (document.frm_add_pan_register.rd_photo[i].checked)
     		 {

       			 photo = document.frm_add_pan_register.rd_photo[i].value;
     		 }
   		}
	var proof_of_date_of_birth = $("#txt_proof_of_date_of_birth").val();
	var deed_of_partnership= '';
        for (var i=0; i < document.frm_add_pan_register.rd_deed_of_partnership.length; i++)
  		 {
   			if (document.frm_add_pan_register.rd_deed_of_partnership[i].checked)
     		 {
       			 deed_of_partnership = document.frm_add_pan_register.rd_deed_of_partnership[i].value;
     		 }
   		}
	var certificate_of_incorporation= '';
        for (var i=0; i < document.frm_add_pan_register.rd_certificate_of_incorporation.length; i++)
  		 {
   			if (document.frm_add_pan_register.rd_certificate_of_incorporation[i].checked)
     		 {
       			 certificate_of_incorporation = document.frm_add_pan_register.rd_certificate_of_incorporation[i].value;
     		 }
   		}

    var trust= '';
        for (var i=0; i < document.frm_add_pan_register.rd_trust.length; i++)
  		 {
   			if (document.frm_add_pan_register.rd_trust[i].checked)
     		 {
       			 trust = document.frm_add_pan_register.rd_trust[i].value;
     		 }
   		}



	var trust_deed_and_registration_certificate= '';
        for (var i=0; i < document.frm_add_pan_register.rd_trust_deed_and_registration_certificate.length; i++)
  		 {
   			if (document.frm_add_pan_register.rd_trust_deed_and_registration_certificate[i].checked)
     		 {
       			 trust_deed_and_registration_certificate = document.frm_add_pan_register.rd_trust_deed_and_registration_certificate[i].value;
     		 }
   		}
	var society_registration_certificate= '';
        for (var i=0; i < document.frm_add_pan_register.rd_society_registration_certificate.length; i++)
  		 {
   			if (document.frm_add_pan_register.rd_society_registration_certificate[i].checked)
     		 {
       			 society_registration_certificate = document.frm_add_pan_register.rd_society_registration_certificate[i].value;
     		 }
   		}
	var deed_of_association_of_persons= '';
        for (var i=0; i < document.frm_add_pan_register.rd_deed_of_association_of_persons.length; i++)
  		 {
   			if (document.frm_add_pan_register.rd_deed_of_association_of_persons[i].checked)
     		 {
       			 deed_of_association_of_persons = document.frm_add_pan_register.rd_deed_of_association_of_persons[i].value;
     		 }
   		}		
	
    var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
	
	
	
	
	

$.post('../controller/add_pan_register.php', {pr_no:pr_no,date:date,token_no:token_no,name:name,name_of_father:name_of_father,date_of_birth:date_of_birth,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pincode:pincode,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code,address_of_communication:address_of_communication,ration_card:ration_card,election_card:election_card,passport:passport,bank_account_passbook:bank_account_passbook,main_page_transaction_page:main_page_transaction_page,photo:photo,proof_of_date_of_birth:proof_of_date_of_birth,deed_of_partnership:deed_of_partnership,certificate_of_incorporation:certificate_of_incorporation,trust:trust,trust_deed_and_registration_certificate:trust_deed_and_registration_certificate,society_registration_certificate:society_registration_certificate,deed_of_association_of_persons:deed_of_association_of_persons,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});
	
	
}


function button_enable_update_pan_register()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_pan_register');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}



function update_pan_register()
{

    if(validate_generic_remark_compulsory()==false)
        {return false ;}
	button_enable_update_pan_register();
	var pr_no = $("#txt_pr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name = $("#txt_name").val();
	var name_of_father = $("#txt_name_of_father").val();
	var date_of_birth = $("#txt_date_of_birth").val();
	var address_of_business_place1 = $("#txt_address_of_business_place1").val();
	var address_of_business_place2 = $("#txt_address_of_business_place2").val();
	var address_of_business_place3 = $("#txt_address_of_business_place3").val();
	var address_of_business_place4 = $("#txt_address_of_business_place4").val();
	
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_financial_year").val();
	var cust_code = $("#txt_cust_code").val();
	
	var address_of_communication = $("#txt_address_of_communication").val();

	var ration_card = '';
			if (document.frm_update_pan_register.ration_card.checked == true)
     		 {
       			 ration_card = document.frm_update_pan_register.ration_card.value;
     		 }
			
   	var election_card = '';
		
   			if (document.frm_update_pan_register.election_card.checked == true)
     		 {
       			 election_card = document.frm_update_pan_register.election_card.value;
     		 }
   		
	var passport = '';
		
   			if (document.frm_update_pan_register.passport.checked == true)
     		 {
       			 passport = document.frm_update_pan_register.passport.value;
     		 }
   		
	var bank_account_passbook = '';
		
   			if (document.frm_update_pan_register.bank_account_passbook.checked == true)
     		 {
       			 bank_account_passbook = document.frm_update_pan_register.bank_account_passbook.value;
     		 }	
	
	var main_page_transaction_page = '';
		
   			if (document.frm_update_pan_register.main_page_transaction_page.checked == true)
     		 {
       			 main_page_transaction_page = document.frm_update_pan_register.main_page_transaction_page.value;
     		 }	
			 
	var photo= '';
        for (var i=0; i < document.frm_update_pan_register.rd_photo.length; i++)
  		 {
   			if (document.frm_update_pan_register.rd_photo[i].checked)
     		 {
       			 photo = document.frm_update_pan_register.rd_photo[i].value;
     		 }
   		}
	var proof_of_date_of_birth = $("#txt_proof_of_date_of_birth").val();
	var deed_of_partnership= '';
        for (var i=0; i < document.frm_update_pan_register.rd_deed_of_partnership.length; i++)
  		 {
   			if (document.frm_update_pan_register.rd_deed_of_partnership[i].checked)
     		 {
       			 deed_of_partnership = document.frm_update_pan_register.rd_deed_of_partnership[i].value;
     		 }
   		}
	var certificate_of_incorporation= '';
        for (var i=0; i < document.frm_update_pan_register.rd_certificate_of_incorporation.length; i++)
  		 {
   			if (document.frm_update_pan_register.rd_certificate_of_incorporation[i].checked)
     		 {
       			 certificate_of_incorporation = document.frm_update_pan_register.rd_certificate_of_incorporation[i].value;
     		 }
   		}

    var trust= '';
        for (var i=0; i < document.frm_update_pan_register.rd_trust.length; i++)
  		 {
   			if (document.frm_update_pan_register.rd_trust[i].checked)
     		 {
       			 trust = document.frm_update_pan_register.rd_trust[i].value;
     		 }
   		}

	var trust_deed_and_registration_certificate= '';
        for (var i=0; i < document.frm_update_pan_register.rd_trust_deed_and_registration_certificate.length; i++)
  		 {
   			if (document.frm_update_pan_register.rd_trust_deed_and_registration_certificate[i].checked)
     		 {
       			 trust_deed_and_registration_certificate = document.frm_update_pan_register.rd_trust_deed_and_registration_certificate[i].value;
     		 }
   		}
	var society_registration_certificate= '';
        for (var i=0; i < document.frm_update_pan_register.rd_society_registration_certificate.length; i++)
  		 {
   			if (document.frm_update_pan_register.rd_society_registration_certificate[i].checked)
     		 {
       			 society_registration_certificate = document.frm_update_pan_register.rd_society_registration_certificate[i].value;
     		 }
   		}
	var deed_of_association_of_persons= '';
        for (var i=0; i < document.frm_update_pan_register.rd_deed_of_association_of_persons.length; i++)
  		 {
   			if (document.frm_update_pan_register.rd_deed_of_association_of_persons[i].checked)
     		 {
       			 deed_of_association_of_persons = document.frm_update_pan_register.rd_deed_of_association_of_persons[i].value;
     		 }
   		}		
	
    var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();


$.post('../controller/update_pan_register.php', {pr_no:pr_no,date:date,token_no:token_no,name:name,name_of_father:name_of_father,date_of_birth:date_of_birth,address_of_business_place1:address_of_business_place1,address_of_business_place2:address_of_business_place2,address_of_business_place3:address_of_business_place3,address_of_business_place4:address_of_business_place4,city:city,state:state,pincode:pincode,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code,address_of_communication:address_of_communication,ration_card:ration_card,election_card:election_card,passport:passport,bank_account_passbook:bank_account_passbook,main_page_transaction_page:main_page_transaction_page,photo:photo,proof_of_date_of_birth:proof_of_date_of_birth,deed_of_partnership:deed_of_partnership,certificate_of_incorporation:certificate_of_incorporation,trust:trust,trust_deed_and_registration_certificate:trust_deed_and_registration_certificate,society_registration_certificate:society_registration_certificate,deed_of_association_of_persons:deed_of_association_of_persons,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});
}


///////////////////////////////////////////////////////////////////end pan register////////////////////////////////////////////////


///////////////////////////////////////////////////////////////////tan register////////////////////////////////////////////////



function validate_tan_register()
{
	  
	  var a = document.getElementById("txt_tr_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_name").value;
	  var e = document.getElementById("txt_date_of_incorporation").value;
	  var f = document.getElementById("txt_address1").value;
	
	  var btn = document.getElementById("btn_add_tan_register");
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  if(/*a!='' && b!='' && c!='select' &&*/ d!='' && e!='' && f!='')
	  { 
	    btn.disabled = true;
	//	btn_creat_task.style.display ='block' ;//add this
	 //  bt_save.style.display ='none';//two line for enable button 
	  }
	  else
	  {
	    btn.disabled = false;
	  }
}


function add_tan_register()
{
	if(validate_generic_remark_compulsory()==false)
        {return false ;}
		
	validate_tan_register();
	var tr_no = $("#txt_tr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name = $("#txt_name").val();
	var name_of_partner_director_proprietor = $("#txt_name_of_partner_director_proprietor").val();
	var date_of_incorporation = $("#txt_date_of_incorporation").val();
	var address1 = $("#txt_address1").val();
	var address2 = $("#txt_address2").val();
	var address3 = $("#txt_address3").val();
	var address4 = $("#txt_address4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	
	var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_financial_year").val();
	var cust_code = $("#txt_cust_code").val();
	
	var address_of_communication = $("#txt_address_of_communication").val();
	
	
	var ration_card = '';
			if (document.frm_add_tan_register.ration_card.checked == true)
     		 {
       			 ration_card = document.frm_add_tan_register.ration_card.value;
     		 }
			
   	var election_card = '';
		
   			if (document.frm_add_tan_register.election_card.checked == true)
     		 {
       			 election_card = document.frm_add_tan_register.election_card.value;
     		 }
   		
	var passport = '';
		
   			if (document.frm_add_tan_register.passport.checked == true)
     		 {
       			 passport = document.frm_add_tan_register.passport.value;
     		 }
   		
	var bank_account_passbook = '';
		
   			if (document.frm_add_tan_register.bank_account_passbook.checked == true)
     		 {
       			 bank_account_passbook = document.frm_add_tan_register.bank_account_passbook.value;
     		 }	
	
	var main_page_transaction_page = '';
		
   			if (document.frm_add_tan_register.main_page_transaction_page.checked == true)
     		 {
       			 main_page_transaction_page = document.frm_add_tan_register.main_page_transaction_page.value;
     		 }	
	var other = $("#txt_other").val();		 
	var pan_card_xerox = '';
        for (var i=0; i < document.frm_add_tan_register.rd_pan_card_xerox.length; i++)
  		 {
   			if (document.frm_add_tan_register.rd_pan_card_xerox[i].checked)
     		 {
       			 pan_card_xerox = document.frm_add_tan_register.rd_pan_card_xerox[i].value;
     		 }
   		}
	var deed_of_partnership= '';
        for (var i=0; i < document.frm_add_tan_register.rd_deed_of_partnership.length; i++)
  		 {
   			if (document.frm_add_tan_register.rd_deed_of_partnership[i].checked)
     		 {
       			 deed_of_partnership = document.frm_add_tan_register.rd_deed_of_partnership[i].value;
     		 }
   		}
	var certificate_of_incorporation= '';
        for (var i=0; i < document.frm_add_tan_register.rd_certificate_of_incorporation.length; i++)
  		 {
   			if (document.frm_add_tan_register.rd_certificate_of_incorporation[i].checked)
     		 {
       			 certificate_of_incorporation = document.frm_add_tan_register.rd_certificate_of_incorporation[i].value;
     		 }
   		}

     var trust= '';
        for (var i=0; i < document.frm_add_tan_register.rd_trust.length; i++)
  		 {
   			if (document.frm_add_tan_register.rd_trust[i].checked)
     		 {
       			 trust = document.frm_add_tan_register.rd_trust[i].value;
     		 }
   		}
 
	var trust_deed_and_registration_certificate= '';
        for (var i=0; i < document.frm_add_tan_register.rd_trust_deed_and_registration_certificate.length; i++)
  		 {
   			if (document.frm_add_tan_register.rd_trust_deed_and_registration_certificate[i].checked)
     		 {
       			 trust_deed_and_registration_certificate = document.frm_add_tan_register.rd_trust_deed_and_registration_certificate[i].value;
     		 }
   		}
	var society_registration_certificate= '';
        for (var i=0; i < document.frm_add_tan_register.rd_society_registration_certificate.length; i++)
  		 {
   			if (document.frm_add_tan_register.rd_society_registration_certificate[i].checked)
     		 {
       			 society_registration_certificate = document.frm_add_tan_register.rd_society_registration_certificate[i].value;
     		 }
   		}
	var deed_of_association_of_persons= '';
        for (var i=0; i < document.frm_add_tan_register.rd_deed_of_association_of_persons.length; i++)
  		 {
   			if (document.frm_add_tan_register.rd_deed_of_association_of_persons[i].checked)
     		 {
       			 deed_of_association_of_persons = document.frm_add_tan_register.rd_deed_of_association_of_persons[i].value;
     		 }
   		}		
	
    var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();
//alert("save");

$.post('../controller/add_tan_register.php', {tr_no:tr_no,date:date,token_no:token_no,name:name,name_of_partner_director_proprietor:name_of_partner_director_proprietor,date_of_incorporation:date_of_incorporation,address1:address1,address2:address2,address3:address3,address4:address4,city:city,state:state,pincode:pincode,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code,address_of_communication:address_of_communication,ration_card:ration_card,election_card:election_card,passport:passport,bank_account_passbook:bank_account_passbook,main_page_transaction_page:main_page_transaction_page,other:other,pan_card_xerox:pan_card_xerox,deed_of_partnership:deed_of_partnership,certificate_of_incorporation:certificate_of_incorporation,trust:trust,trust_deed_and_registration_certificate:trust_deed_and_registration_certificate,society_registration_certificate:society_registration_certificate,deed_of_association_of_persons:deed_of_association_of_persons,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});	
}


function button_enable_update_tan_register()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_tan_register');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}





function update_tan_register()
{
    if(validate_generic_remark_compulsory()==false)
        {return false ;}
		
	button_enable_update_tan_register();
	var tr_no = $("#txt_tr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name = $("#txt_name").val();
	var name_of_partner_director_proprietor = $("#txt_name_of_partner_director_proprietor").val();
	var date_of_incorporation = $("#txt_date_of_incorporation").val();
	
	var address1 = $("#txt_address1").val();
	var address2 = $("#txt_address2").val();
	var address3 = $("#txt_address3").val();
	var address4 = $("#txt_address4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	
	var pan_no = $("#txt_pan_no").val();
	var financial_year = $("#txt_financial_year").val();
	var cust_code = $("#txt_cust_code").val();
	
	var address_of_communication = $("#txt_address_of_communication").val();
	
	var ration_card = '';
			if (document.frm_update_tan_register.ration_card.checked == true)
     		 {
       			 ration_card = document.frm_update_tan_register.ration_card.value;
     		 }
			
   	var election_card = '';
		
   			if (document.frm_update_tan_register.election_card.checked == true)
     		 {
       			 election_card = document.frm_update_tan_register.election_card.value;
     		 }
   		
	var passport = '';
		
   			if (document.frm_update_tan_register.passport.checked == true)
     		 {
       			 passport = document.frm_update_tan_register.passport.value;
     		 }
   		
	var bank_account_passbook = '';
		
   			if (document.frm_update_tan_register.bank_account_passbook.checked == true)
     		 {
       			 bank_account_passbook = document.frm_update_tan_register.bank_account_passbook.value;
     		 }	
	
	var main_page_transaction_page = '';
		
   			if (document.frm_update_tan_register.main_page_transaction_page.checked == true)
     		 {
       			 main_page_transaction_page = document.frm_update_tan_register.main_page_transaction_page.value;
     		 }	
			 
	var pan_card_xerox = '';
        for (var i=0; i < document.frm_update_tan_register.rd_pan_card_xerox.length; i++)
  		 {
   			if (document.frm_update_tan_register.rd_pan_card_xerox[i].checked)
     		 {
       			 pan_card_xerox = document.frm_update_tan_register.rd_pan_card_xerox[i].value;
     		 }
   		}
	var deed_of_partnership= '';
        for (var i=0; i < document.frm_update_tan_register.rd_deed_of_partnership.length; i++)
  		 {
   			if (document.frm_update_tan_register.rd_deed_of_partnership[i].checked)
     		 {
       			 deed_of_partnership = document.frm_update_tan_register.rd_deed_of_partnership[i].value;
     		 }
   		}
	var certificate_of_incorporation= '';
        for (var i=0; i < document.frm_update_tan_register.rd_certificate_of_incorporation.length; i++)
  		 {
   			if (document.frm_update_tan_register.rd_certificate_of_incorporation[i].checked)
     		 {
       			 certificate_of_incorporation = document.frm_update_tan_register.rd_certificate_of_incorporation[i].value;
     		 }
   		}

     var trust= '';
        for (var i=0; i < document.frm_update_tan_register.rd_trust.length; i++)
  		 {
   			if (document.frm_update_tan_register.rd_trust[i].checked)
     		 {
       			 trust = document.frm_update_tan_register.rd_trust[i].value;
     		 }
   		}
	
	var trust_deed_and_registration_certificate= '';
        for (var i=0; i < document.frm_update_tan_register.rd_trust_deed_and_registration_certificate.length; i++)
  		 {
   			if (document.frm_update_tan_register.rd_trust_deed_and_registration_certificate[i].checked)
     		 {
       			 trust_deed_and_registration_certificate = document.frm_update_tan_register.rd_trust_deed_and_registration_certificate[i].value;
     		 }
   		}
	var society_registration_certificate= '';
        for (var i=0; i < document.frm_update_tan_register.rd_society_registration_certificate.length; i++)
  		 {
   			if (document.frm_update_tan_register.rd_society_registration_certificate[i].checked)
     		 {
       			 society_registration_certificate = document.frm_update_tan_register.rd_society_registration_certificate[i].value;
     		 }
   		}
	var deed_of_association_of_persons= '';
        for (var i=0; i < document.frm_update_tan_register.rd_deed_of_association_of_persons.length; i++)
  		 {
   			if (document.frm_update_tan_register.rd_deed_of_association_of_persons[i].checked)
     		 {
       			 deed_of_association_of_persons = document.frm_update_tan_register.rd_deed_of_association_of_persons[i].value;
     		 }
   		}		
	
    var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();


$.post('../controller/update_tan_register.php', {tr_no:tr_no,date:date,token_no:token_no,name:name,name_of_partner_director_proprietor:name_of_partner_director_proprietor,date_of_incorporation:date_of_incorporation,address1:address1,address2:address2,address3:address3,address4:address4,city:city,state:state,pincode:pincode,pan_no:pan_no,financial_year:financial_year,cust_code:cust_code,address_of_communication:address_of_communication,ration_card:ration_card,election_card:election_card,passport:passport,bank_account_passbook:bank_account_passbook,main_page_transaction_page:main_page_transaction_page,pan_card_xerox:pan_card_xerox,deed_of_partnership:deed_of_partnership,certificate_of_incorporation:certificate_of_incorporation,trust:trust,trust_deed_and_registration_certificate:trust_deed_and_registration_certificate,society_registration_certificate:society_registration_certificate,deed_of_association_of_persons:deed_of_association_of_persons,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});
	
}





///////////////////////////////////////////////////////////////////end tan register////////////////////////////////////////////////




///////////////////////////////////////////////////////////////////pan / duplicate register////////////////////////////////////////////////


function validate_pan_duplicate_reprint()
{
	
	  /*var a = document.getElementById("txt_pa_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;*/
	  var d = document.getElementById("txt_name").value;
	
	  var btn = document.getElementById("btn_add_pan_duplicate_reprint");
	  var btn_creat_task = document.getElementById('bt_create_task');//add this
	  var bt_save = document.getElementById('bt_save');//two line for enable button 
		
	  if(/*a!='' && b!='' && c!='select' &&*/ d!='')
	  { 
	   btn.disabled = true;
	  // btn_creat_task.style.display ='block' ;//add this
	 //  bt_save.style.display ='none';//two line for enable button 
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}



function add_pan_duplicate_reprint()
{
	 if(validate_generic_remark_compulsory()==false)
        {return false ;}
		
    validate_pan_duplicate_reprint();
	var pr_no = $("#txt_pd_r_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name = $("#txt_name").val();
	var name_of_father = $("#txt_name_of_father").val();
	var date_of_birth = $("#txt_date_of_birth").val();
	var address1 = $("#txt_address1").val();
	var address2 = $("#txt_address2").val();
	var address3 = $("#txt_address3").val();
   	var address4 = $("#txt_address4").val();
    var city= $("#txt_city").val();
	var state= $("#txt_state").val();
	var pan_no= $("#txt_pan_no").val();
	var pin_code= $("#txt_pincode").val();
	var year=$("#txt_financial_year").val();
	var cust_code=$("#txt_cust_code").val();
			
	var ration_card = '';
			if (document.frm_add_pan_duplicate_reprint.ration_card.checked == true)
     		 {
       			 ration_card = document.frm_add_pan_duplicate_reprint.ration_card.value;
     		 }
				
   	var election_card = '';
		
   			if (document.frm_add_pan_duplicate_reprint.election_card.checked == true)
     		 {
       			 election_card = document.frm_add_pan_duplicate_reprint.election_card.value;
     		 }
   		
	var passport = '';
		
   			if (document.frm_add_pan_duplicate_reprint.passport.checked == true)
     		 {
       			 passport = document.frm_add_pan_duplicate_reprint.passport.value;
     		 }
   		
	var bank_account_passbook = '';
		
   			if (document.frm_add_pan_duplicate_reprint.bank_account_passbook.checked == true)
     		 {
       			 bank_account_passbook = document.frm_add_pan_duplicate_reprint.bank_account_passbook.value;
     		 }	
	
	var main_page_transaction_page = '';
		
   			if (document.frm_add_pan_duplicate_reprint.main_page_transaction_page.checked == true)
     		 {
       			 main_page_transaction_page = document.frm_add_pan_duplicate_reprint.main_page_transaction_page.value;
     		 }	
		 
	var photo= '';
        for (var i=0; i < document.frm_add_pan_duplicate_reprint.rd_photo.length; i++)
  		 {
   			if (document.frm_add_pan_duplicate_reprint.rd_photo[i].checked)
     		 {
       			 photo = document.frm_add_pan_duplicate_reprint.rd_photo[i].value;
     		 }
   		}

	var copy_of_pan= '';
        for (var i=0; i < document.frm_add_pan_duplicate_reprint.rd_copy_of_pan.length; i++)
  		 {
   			if (document.frm_add_pan_duplicate_reprint.rd_copy_of_pan[i].checked)
     		 {
       			 copy_of_pan = document.frm_add_pan_duplicate_reprint.rd_copy_of_pan[i].value;
     		 }
   		}

	var deed_of_partnership= '';
        for (var i=0; i < document.frm_add_pan_duplicate_reprint.rd_deed_of_partnership.length; i++)
  		 {
   			if (document.frm_add_pan_duplicate_reprint.rd_deed_of_partnership[i].checked)
     		 {
       			 deed_of_partnership = document.frm_add_pan_duplicate_reprint.rd_deed_of_partnership[i].value;
     		 }
   		}
	var certificate_of_incorporation= '';
        for (var i=0; i < document.frm_add_pan_duplicate_reprint.rd_certificate_of_incorporation.length; i++)
  		 {
   			if (document.frm_add_pan_duplicate_reprint.rd_certificate_of_incorporation[i].checked)
     		 {
       			 certificate_of_incorporation = document.frm_add_pan_duplicate_reprint.rd_certificate_of_incorporation[i].value;
     		 }
   		}

	var trust_deed_and_registration_certificate= '';
        for (var i=0; i < document.frm_add_pan_duplicate_reprint.rd_trust_deed_and_registration_certificate.length; i++)
  		 {
   			if (document.frm_add_pan_duplicate_reprint.rd_trust_deed_and_registration_certificate[i].checked)
     		 {

       			 trust_deed_and_registration_certificate = document.frm_add_pan_duplicate_reprint.rd_trust_deed_and_registration_certificate[i].value;
     		 }
   		}
	var society_registration_certificate= '';
        for (var i=0; i < document.frm_add_pan_duplicate_reprint.rd_society_registration_certificate.length; i++)
  		 {
   			if (document.frm_add_pan_duplicate_reprint.rd_society_registration_certificate[i].checked)
     		 {
       			 society_registration_certificate = document.frm_add_pan_duplicate_reprint.rd_society_registration_certificate[i].value;
     		 }
   		}
	var deed_of_association_of_persons= '';
        for (var i=0; i < document.frm_add_pan_duplicate_reprint.rd_deed_of_association_of_persons.length; i++)
  		 {
   			if (document.frm_add_pan_duplicate_reprint.rd_deed_of_association_of_persons[i].checked)
     		 {
       			 deed_of_association_of_persons = document.frm_add_pan_duplicate_reprint.rd_deed_of_association_of_persons[i].value;
     		 }
   		}		

    var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();


$.post('../controller/add_pan_duplicate_reprint.php', {pr_no:pr_no,date:date,token_no:token_no,name:name,name_of_father:name_of_father,date_of_birth:date_of_birth,address1:address1,address2:address2,address3:address3,address4:address4,city:city,state:state,pin_code:pin_code,pan_no:pan_no,year:year,cust_code:cust_code,ration_card:ration_card,election_card:election_card,passport:passport,bank_account_passbook:bank_account_passbook,main_page_transaction_page:main_page_transaction_page,photo:photo,copy_of_pan:copy_of_pan,deed_of_partnership:deed_of_partnership,certificate_of_incorporation:certificate_of_incorporation,trust_deed_and_registration_certificate:trust_deed_and_registration_certificate,society_registration_certificate:society_registration_certificate,deed_of_association_of_persons:deed_of_association_of_persons,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});
	
	
}



function button_enable_update_pan_duplicate_reprint()
{
var complete_token = document.getElementById('btn_complete_token');
var update_button = document.getElementById('btn_update_pan_duplicate_reprint');
var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
	//if(a!='' && b!='' && c!='')
	{
      btn_creat_task.style.display ='block' ;
	  bt_save.style.display ='none';
	  complete_token.disabled = false;
	  update_button.disabled = true;
	}
	
		  
}



function update_pan_duplicate_reprint()
{
    if(validate_generic_remark_compulsory()==false)
        {return false ;}
	button_enable_update_pan_duplicate_reprint();
	var pr_no = $("#txt_pr_no").val();
	var date = $("#txt_date").val();
	var token_no = $("#cmb_token_no").val();
	var name = $("#txt_name").val();
	var name_of_father = $("#txt_name_of_father").val();
	var date_of_birth = $("#txt_date_of_birth").val();
    var address1 = $("#txt_address1").val();
	var address2 = $("#txt_address2").val();
	var address3 = $("#txt_address3").val();
	var address4 = $("#txt_address4").val();
	var city = $("#txt_city").val();
	var state = $("#txt_state").val();
	var pincode = $("#txt_pincode").val();
	
	var pan_no = $("#txt_pan_no").val();
	//var financial_year = $("#txt_financial_year").val();
	//var cust_code = $("#txt_cust_code").val();
	var ration_card = '';
			if (document.frm_update_pan_duplicate_reprint.ration_card.checked == true)
     		 {
       			 ration_card = document.frm_update_pan_duplicate_reprint.ration_card.value;
     		 }
			
   	var election_card = '';
		
   			if (document.frm_update_pan_duplicate_reprint.election_card.checked == true)
     		 {
       			 election_card = document.frm_update_pan_duplicate_reprint.election_card.value;
     		 }
   		
	var passport = '';
		
   			if (document.frm_update_pan_duplicate_reprint.passport.checked == true)
     		 {
       			 passport = document.frm_update_pan_duplicate_reprint.passport.value;
     		 }
   		
	var bank_account_passbook = '';
		
   			if (document.frm_update_pan_duplicate_reprint.bank_account_passbook.checked == true)
     		 {
       			 bank_account_passbook = document.frm_update_pan_duplicate_reprint.bank_account_passbook.value;
     		 }	
	
	var main_page_transaction_page = '';
		
   			if (document.frm_update_pan_duplicate_reprint.main_page_transaction_page.checked == true)
     		 {
       			 main_page_transaction_page = document.frm_update_pan_duplicate_reprint.main_page_transaction_page.value;
     		 }	
			 
	var photo= '';
        for (var i=0; i < document.frm_update_pan_duplicate_reprint.rd_photo.length; i++)
  		 {
   			if (document.frm_update_pan_duplicate_reprint.rd_photo[i].checked)
     		 {
       			 photo = document.frm_update_pan_duplicate_reprint.rd_photo[i].value;
     		 }
   		}
	var copy_of_pan= '';
        for (var i=0; i < document.frm_update_pan_duplicate_reprint.rd_copy_of_pan.length; i++)
  		 {
   			if (document.frm_update_pan_duplicate_reprint.rd_copy_of_pan[i].checked)
     		 {
       			 copy_of_pan = document.frm_update_pan_duplicate_reprint.rd_copy_of_pan[i].value;
     		 }
   		}
	var deed_of_partnership= '';
        for (var i=0; i < document.frm_update_pan_duplicate_reprint.rd_deed_of_partnership.length; i++)
  		 {
   			if (document.frm_update_pan_duplicate_reprint.rd_deed_of_partnership[i].checked)
     		 {
       			 deed_of_partnership = document.frm_update_pan_duplicate_reprint.rd_deed_of_partnership[i].value;
     		 }
   		}
	var certificate_of_incorporation= '';
        for (var i=0; i < document.frm_update_pan_duplicate_reprint.rd_certificate_of_incorporation.length; i++)
  		 {
   			if (document.frm_update_pan_duplicate_reprint.rd_certificate_of_incorporation[i].checked)
     		 {
       			 certificate_of_incorporation = document.frm_update_pan_duplicate_reprint.rd_certificate_of_incorporation[i].value;
     		 }
   		}

	var trust_deed_and_registration_certificate= '';
        for (var i=0; i < document.frm_update_pan_duplicate_reprint.rd_trust_deed_and_registration_certificate.length; i++)
  		 {
   			if (document.frm_update_pan_duplicate_reprint.rd_trust_deed_and_registration_certificate[i].checked)
     		 {
       			 trust_deed_and_registration_certificate = document.frm_update_pan_duplicate_reprint.rd_trust_deed_and_registration_certificate[i].value;
     		 }
   		}
	var society_registration_certificate= '';
        for (var i=0; i < document.frm_update_pan_duplicate_reprint.rd_society_registration_certificate.length; i++)
  		 {
   			if (document.frm_update_pan_duplicate_reprint.rd_society_registration_certificate[i].checked)
     		 {
       			 society_registration_certificate = document.frm_update_pan_duplicate_reprint.rd_society_registration_certificate[i].value;
     		 }
   		}
	var deed_of_association_of_persons= '';
        for (var i=0; i < document.frm_update_pan_duplicate_reprint.rd_deed_of_association_of_persons.length; i++)
  		 {
   			if (document.frm_update_pan_duplicate_reprint.rd_deed_of_association_of_persons[i].checked)
     		 {
       			 deed_of_association_of_persons = document.frm_update_pan_duplicate_reprint.rd_deed_of_association_of_persons[i].value;
     		 }
   		}		
	
    var estimated_charges = $("#txt_estimated_charges").val();
	var prepared_by = $("#txt_prepared_by").val();
	var work_done_by = $("#txt_work_done_by").val();

$.post('../controller/update_pan_duplicate_reprint.php', {pr_no:pr_no,date:date,token_no:token_no,name:name,name_of_father:name_of_father,date_of_birth:date_of_birth,address1:address1,address2:address2,address3:address3,address4:address4,city:city,state:state,pincode:pincode,pan_no:pan_no,ration_card:ration_card,election_card:election_card,passport:passport,bank_account_passbook:bank_account_passbook,main_page_transaction_page:main_page_transaction_page,photo:photo,copy_of_pan:copy_of_pan,deed_of_partnership:deed_of_partnership,certificate_of_incorporation:certificate_of_incorporation,trust_deed_and_registration_certificate:trust_deed_and_registration_certificate,society_registration_certificate:society_registration_certificate,deed_of_association_of_persons:deed_of_association_of_persons,estimated_charges:estimated_charges,prepared_by:prepared_by,work_done_by:work_done_by}, 
function(data){
$('#error').text(data);
});
}




///////////////////////////////////////////////////////////////////end pan / duplicate register////////////////////////////////////////////////

