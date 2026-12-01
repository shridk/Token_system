// JavaScript Document
//var success = "Successfully done";
//here i call display function on display button click
/*$('#btn_addclient').click(function(){
		
			addclient();			   
});*/

var success = "Successfully done";
//here i call display function on display button click
$('#btn_updateclient').click(function(){
			
			updateclient();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_change_password').click(function(){								
			changepassword();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_addcustomer').click(function(){
	addcustomer();			   
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_updatecustomer').click(function(){
	
	updatecustomer();			   
});



var success = "Successfully done";
//here i call display function on display button click
$('#btn_addpartners').click(function(){
	addpartners();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_updatepartners').click(function(){
										

	updatepartners();			   
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_addcompleteworkreg').click(function(){
	
	addcompleteworkreg();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_updatecompleteworkreg').click(function(){
	
	updatecompleteworkreg();			   
});



var success = "Successfully done";
//here i call display function on display button click
$('#btn_addnewworkreg').click(function(){
	
	addnewworkreg();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_updatenewworkreg').click(function(){
	
	updatenewworkreg();			   
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_adddept').click(function(){
	
	adddept();			   
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_updatedept').click(function(){

	updatedept();			   
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_addemp').click(function(){

	addemp();			   
});


/*var success = "Successfully done";
//here i call display function on display button click
$('#btn_updateemp').click(function(){

	updateemp();			   
});*/


var success = "Successfully done";
//here i call display function on display button click
$('#btn_addgroup').click(function(){

	addgroup();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_updategroup').click(function(){

	updategroup();			   
});



var success = "Successfully done";
//here i call display function on display button click
$('#btn_addcust').click(function(){

	addcust();			   
});




var success = "Successfully done";
//here i call display function on display button click
$('#btn_addcusttasks').click(function(){
	addcusttasks();			   
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_updatecusttasks').click(function(){
	updatecusttasks();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_updateclienttasks').click(function(){
	updateclienttasks();			   
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_add_service_tax_reg').click(function(){
	servicetaxregister();			   
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_update_service_tax_reg').click(function(){
	updateservicetaxregister();			   
});



var success = "Successfully done";
//here i call display function on display button click
$('#btn_add_user').click(function(){
	add_user();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_add_inward_record').click(function(){
	add_inward_record();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_update_inward_record').click(function(){
	update_inward_record();			   
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_post_to_stock').click(function(){
	post_to_stock();			   
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_add_outward_record').click(function(){
	add_outward_record();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_update_outward_record').click(function(){
	update_outward_record();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_post_to_stock_outward').click(function(){
	post_to_stock_outward();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_add_roles').click(function(){
			addroles();
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_update_roles').click(function(){
			updateroles();
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_existing_stock_entry').click(function(){
	add_existing_stock();			   
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_add_gift_deed').click(function(){
			add_gift_deed();
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_update_gift_deed').click(function(){
			update_gift_deed();
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_addinfo').click(function(){
											
			addinfo();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_updateinfo').click(function(){
											
			updateinfo();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_update_user').click(function(){
			update_user();			   
});


function validateform(table_name)
{
var table = document.getElementById(table_name);
var rowCount = table.rows.length;
				
for(var i=0; i<rowCount; i++) {
var row = table.rows[i];	   
var objA1 = document.getElementById('btn_update_time_entry');
//var a = document.getElementById('txt_emp_id').value;
var b =  row.cells[5].childNodes[0].value;

if(b!='' )
{
  objA1.disabled = true;
}
else
{
	objA1.disabled = false;
	return false;
}	
}
}


function validateform1(table_name)
{
var table = document.getElementById(table_name);
var rowCount = table.rows.length;
				
for(var i=0; i<rowCount; i++) {
var row = table.rows[i];	   
var objA1 = document.getElementById('btn_authorise_time_entry');
//var a = document.getElementById('txt_emp_id').value;
var b =  row.cells[6].childNodes[0].value;

if(b!='')
{
  objA1.disabled = true;
}
else
{
	objA1.disabled = false;
	return false;
}	
}
}



function add_main_task(){	
	  var dept_no = $("#txt_dept_no").val();
	
      var table = document.getElementById('dataTable');
      var rowCount = table.rows.length;
		
	    
		var task_name = new Array();
		var task_desc = new Array();


	    var scheduler = new Array();
	           for(var i=0; i<rowCount; i++) 
			   {
                var row = table.rows[i];
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0];
				
				//var chk = document.getElementById(txtBox3).checked;
					//alert(txtBox3);
				 if(row.cells[3].childNodes[0].checked == true)
				 {	
				   //alert("test");
				 	var value = $(txtBox3).val();						
					
				 }
				 else
				 {
					var value = '';								
				 }
				 
	  			  task_name.push(txtBox1);
	              task_desc.push(txtBox2);	
				  scheduler.push(value);
				  

				}
				var bt_tasks = document.getElementById('btn_add_task');
				if(dept_no !='select')
				{
					bt_tasks.disabled = true;			
					
				}
				else
				{
					alert("Please Select Department");
					bt_tasks.disabled = false;	
					return false ;
				}
				
				if(task_name !='')
				{
					bt_tasks.disabled = true;			
					
				}
				else
				{
					alert("Please enter Task");
					bt_tasks.disabled = false;	
					return false ;
				}
	   
$.post('../controller/addtasks.php',{dept_no:dept_no,'task_name[]':task_name, 'task_desc[]':task_desc, 'scheduler[]':scheduler}, function(data){
				$('#error').text(data);
});
}

function addcusttasks(){

	   var taskid = new Array();
	   var tasktype = new Array();	   
	   var cust_code = $("#txt_customer_code").val();
	   
			 
	    var table = document.getElementById('dataTbl');
        var rowCount = table.rows.length;

				for(var i=0; i<=rowCount; i++) {

				 var chk = document.getElementById("chk_task"+i).checked;

				 if(document.getElementById("chk_task"+i).checked == true)
				 {	
				 	var task_id = $("#chk_task"+i).val();	
					var task_type = $("#cmb_type"+i).val();	
				 	taskid.push(task_id);
					tasktype.push(task_type);

				 }
				}
	if(task_id == '')
	{
 		 alert("Please select at least one Task");
		return false;
	}

$.post('../controller/addcusttasks.php', {cust_code:cust_code, 'taskid[]':taskid, 'tasktype[]':tasktype}, function(data){
				$('#error1').text(data);
});
}


function updatecusttasks(){

	   var taskid = new Array();
	   var tasktype = new Array();
	   var cust_code = $("#txt_customer_code").val();
	   
			 
	    var table = document.getElementById('dataTbl');
        var rowCount = table.rows.length;
        //rowCount=rowCount+5;
				for(var i=0; i<rowCount; i++) {

				 var chk = document.getElementById("chk_task"+i).checked;

				 if(document.getElementById("chk_task"+i).checked == true)
				 {	
				 	var task_id = $("#chk_task"+i).val();
					var task_type = $("#cmb_type"+i).val();
				 	taskid.push(task_id);
					tasktype.push(task_type);

				 }
				}
	if(task_id == '')
	{
 		 alert("Please select at least one Task");
		return false;
	}

$.post('../controller/updatecusttasks.php', {cust_code:cust_code, 'taskid[]':taskid, 'tasktype[]':tasktype}, function(data){
				$('#error1').text(data);
});
}


function updateclienttasks(){

	   var taskid = new Array();
	   var token_no = $("#txt_token_no").val();
	   

	    var table = document.getElementById('dataTbl');
        var rowCount = table.rows.length;

				for(var i=0; i<rowCount; i++) {

				 var chk = document.getElementById("chk_task"+i).checked;

				 if(document.getElementById("chk_task"+i).checked == true)
				 {	
				 	var task_id = $("#chk_task"+i).val();	
				 	taskid.push(task_id);
				 }
				
				}

if(taskid == '')
	{
 		 alert("Please select at least one Task");
		return false;
	}
	
$.post('../controller/updateclienttasks.php', {token_no:token_no, 'taskid[]':taskid}, function(data){
				$('#error1').text(data);
});
}


//Insert Client
function addclient(){

       var token_no = $("#txt_token_no").val();
	   var date = $("#txt_date").val();
	   var client_name = $("#txt_client_name").val();
	   var visitors_name = $("#txt_visitors_name").val();
	   var company = $("#txt_company").val();
	   var contact_no = $("#txt_contact_no").val();
	   var intime = $("#txt_intime").val();
	   var outtime = $("#txt_outtime").val();
	   var email = $("#txt_email").val();
	   var client_reply = $("#txt_client_reply").val();
	   var category= $("#txt_category").val();
	   var status= $("#txt_status").val();
	   var department= $("#txt_dept").val();
	   var visitor_remark= $("#txt_visitor_remark").val();
	   var type_of_ct= $("#txt_type_ct").val();
	   var office_remark= $("#txt_office_remark").val();
	   var attended_by = $("#txt_attended_by").val();
	   var mobile_no = $("#txt_mob_no").val();
	   var form_name = $("#cmb_select_form").val();
           var financial_year = $("#txt_year").val();
	 // regular expression to match required time format 


 re = /^\s*([01]?\d|2[0-3]):?([0-5]\d)\s*([ap]m)$/;
 
 
 if(!customer_info.txt_intime.value.match(re)) 
 { 
 		alert("Invalid In time format: " + customer_info.txt_intime.value); 
 		customer_info.txt_intime.focus(); 
 		return false; 
 }
  
  
  if(outtime != '')
  {
	  
	  if(!customer_info.txt_outtime.value.match(re)) 
		 { 
 		alert("Invalid Out time format: " + customer_info.txt_outtime.value); 
 		customer_info.txt_outtime.focus(); 
 		return false; 
 		}
	    
  }
	    
		if(document.getElementById("chk_tan_reg").checked==true)
		{
		
		var tan_reg = document.customer_info.chk_tan_reg.value;	
	
		}
		else
		{
			var tan_reg=''; 
		}
		if(document.getElementById("chk_pan_reg").checked==true)
		{
			var pan_reg = document.customer_info.chk_pan_reg.value;	
		}
		else
		{
			var pan_reg ='';
		}
	  
	  if(document.getElementById("chk_shopact_reg").checked==true)
		{
			var shopact_reg = document.customer_info.chk_shopact_reg.value;	
		}
		else
		{
			var shopact_reg ='';
		}
		
		
		if(document.getElementById("chk_shopact_renewal").checked==true)
		{
			var shopact_renewal = document.customer_info.chk_shopact_renewal.value;	
		}
		else
		{
		var shopact_renewal ='';	
		}
		
		
		if(document.getElementById("chk_shopact_cancel").checked==true)
		{
			var shopact_cancellation = document.customer_info.chk_shopact_cancel.value;	
		}
		else
		{
			var shopact_cancellation='';
		}
		
		if(document.getElementById("chk_income_tax_return").checked==true)
		{
			var income_tax_return = document.customer_info.chk_income_tax_return.value;	
		}
		else
		{
			var income_tax_return ='';
		}
		if(document.getElementById("chk_vat_reg").checked==true)
		{
			var vat_reg = document.customer_info.chk_vat_reg.value;	
		}
		else
		{
			var vat_reg ='';
		}
		
		
$.post('../controller/addclient.php', {token_no:token_no, date:date, client_name:client_name, visitors_name:visitors_name, company:company, contact_no:contact_no, intime:intime, outtime:outtime, email:email, client_reply:client_reply,status:status,department:department,visitor_remark:visitor_remark,office_remark:office_remark,attended_by:attended_by,tan_reg:tan_reg,pan_reg:pan_reg,shopact_reg:shopact_reg,shopact_renewal:shopact_renewal,shopact_cancellation:shopact_cancellation,income_tax_return:income_tax_return,vat_reg:vat_reg, type_of_ct:type_of_ct,mobile_no:mobile_no,form_name:form_name,financial_year:financial_year}, function(data){
				$('#error').text(data);
});
}


//Insert Client
function updateclient(){

       var token_no = $("#txt_token_no").val();
	   var date = $("#txt_date").val();
	   var client_name = $("#txt_client_name").val();
	   var visitors_name = $("#txt_visitors_name").val();
	   var company = $("#txt_company").val();
	   var contact_no = $("#txt_contact_no").val();
	   var intime = $("#txt_intime").val();
	   var outtime = $("#txt_outtime").val();
	   var email = $("#txt_email").val();
	   var client_reply = $("#txt_client_reply").val();
	   var category= $("#txt_category").val();
	   var status= $("#txt_status").val();
	   var department= $("#txt_dept").val();
	   var visitor_remark= $("#txt_visitor_remark").val();
	   var type_of_ct= $("#txt_type_ct").val();
	   var office_remark= $("#txt_office_remark").val();
	   var attended_by = $("#txt_attended_by").val();
	   var prepared_by = $("#txt_prepared_by").val();
	   var mobile = $("#txt_mob").val();
	   var assigned_to = $("#txt_assigned_to").val();
	   var form_name = $("#cmb_select_form").val();
           var financial_year = $("#txt_year").val();


// regular expression to match required time format 

 re = /^\s*([01]?\d|2[0-3]):?([0-5]\d)\s*([ap]m)$/;
 
 
 if(!customer_info.txt_intime.value.match(re)) 
 { 
 		alert("Invalid In time format: " + customer_info.txt_intime.value); 
 		customer_info.txt_intime.focus(); 
 		return false; 
 }
  
  
  if(outtime != '')
  {
	  
	  if(!customer_info.txt_outtime.value.match(re)) 
		 { 
 		alert("Invalid Out time format: " + customer_info.txt_outtime.value); 
 		customer_info.txt_outtime.focus(); 
 		return false; 
 		}
	    
  }
	   
		if(document.getElementById("chk_tan_reg").checked==true)
		{
		
		var tan_reg = document.customer_info.chk_tan_reg.value;	
		
		}
		else
		{
			var tan_reg=''; 
		}
		if(document.getElementById("chk_pan_reg").checked==true)
		{
			var pan_reg = document.customer_info.chk_pan_reg.value;	
		}
		else
		{
			var pan_reg ='';
		}
	  
	  if(document.getElementById("chk_shopact_reg").checked==true)
		{
			var shopact_reg = document.customer_info.chk_shopact_reg.value;	
		}
		else
		{
			var shopact_reg ='';
		}
		
		
		if(document.getElementById("chk_shopact_renewal").checked==true)
		{
			var shopact_renewal = document.customer_info.chk_shopact_renewal.value;	
		}
		else
		{
		var shopact_renewal ='';	
		}
		
		
		if(document.getElementById("chk_shopact_cancel").checked==true)
		{
			var shopact_cancellation = document.customer_info.chk_shopact_cancel.value;	
		}
		else
		{
			var shopact_cancellation='';
		}
		
		if(document.getElementById("chk_income_tax_return").checked==true)
		{
			var income_tax_return = document.customer_info.chk_income_tax_return.value;	
		}
		else
		{
			var income_tax_return ='';
		}
		if(document.getElementById("chk_vat_reg").checked==true)
		{
			var vat_reg = document.customer_info.chk_vat_reg.value;	
		}
		else
		{
			var vat_reg ='';
		}
		
   
$.post('../controller/updateclient.php', {token_no:token_no, date:date, client_name:client_name, visitors_name:visitors_name, company:company, contact_no:contact_no, mobile:mobile, intime:intime, outtime:outtime, email:email, client_reply:client_reply, category:category,status:status,department:department,visitor_remark:visitor_remark,office_remark:office_remark, attended_by:attended_by, prepared_by:prepared_by,tan_reg:tan_reg,pan_reg:pan_reg,shopact_reg:shopact_reg,shopact_renewal:shopact_renewal,shopact_cancellation:shopact_cancellation,income_tax_return:income_tax_return, vat_reg:vat_reg, type_of_ct:type_of_ct,assigned_to:assigned_to, form_name:form_name,financial_year:financial_year}, function(data){
				$('#error').text(data);
});
}

//Insert Customer
function addcustomer(){

       var cust_code = $("#txt_customer_code").val();
	   var cust_name = $("#txt_customer_name").val();
	   var cust_group = $("#txt_customer_group").val();
	   var company = $("#txt_company").val();
	   var address_1 = $("#txt_customer_address1").val();
	   var address_2 = $("#txt_customer_address2").val();
	   var address_3 = $("#txt_customer_address3").val();
	   var address_4 = $("#txt_customer_address4").val();
	   
	   var res_address_1 = $("#txt_customer_res_address1").val();
	   var res_address_2 = $("#txt_customer_res_address2").val();
	   var res_address_3 = $("#txt_customer_res_address3").val();
	   var res_address_4 = $("#txt_customer_res_address4").val();
	   
	   var city = $("#txt_city").val();
	   var pin_code = $("#txt_pin_code").val();
	   var state = $("#txt_state").val();
	   var country = $("#txt_country").val();
	   var res_city = $("#txt_res_city").val();
	   var res_pin_code = $("#txt_res_pin_code").val();
	   var res_state = $("#txt_res_state").val();
	   var res_country = $("#txt_res_country").val();
	   
	   var phone = $("#txt_landline").val();
	   
	   
	   
	   var person_name = $("#txt_person_name").val();
	   var b_date = $("#txt_bdate").val();
	   var email = $("#txt_email").val();
	   var alternate_email = $("#txt_alternate_email").val();
	   var contact_no = $("#txt_contact_number").val();
	   var alt_conntact_no = $("#txt_alt_contact_number").val();
	   var category = $("#txt_category").val();
	   var work_category= $("#txt_work_category").val();
	   var pan = $("#txt_pan").val();

	   
	   var role = $("#txt_role").val();
//	   alert(pan+role);
	   if(role=='Admin' || role=='Manager')
	   {
//		   alert("in if 1");
		   if (pan=='')
		   {
//			   		   alert("in if 2");
			   var cnfrm = confirm("Do you want to add Customer without PAN ?");
			   if (cnfrm==false)
			   {	return false;
			   }
			}
	   }
	   var tan_no = $("#txt_tan_no").val();
	   var service_tax_no = $("#txt_service_tax_no").val();
	   var din = $("#txt_din").val();
	   var digital_no = $("#txt_digital_no").val()
       var upload_file = $("#upload_file").val();
	   var status = $("#cmb_status").val();
       var regis_date = $("#txt_regis_date").val();
   	   var dist_frm_office = $("#txt_dist_frm_office").val();	   
		 
$.post('../controller/addcustomer.php', {cust_code:cust_code, cust_name:cust_name, cust_group:cust_group, company:company, address_1:address_1, address_2:address_2, address_3:address_3, address_4:address_4,res_address_1:res_address_1,res_address_2:res_address_2,res_address_3:res_address_3,res_address_4:res_address_4, city:city, pin_code:pin_code, state:state, country:country,res_city:res_city,res_pin_code:res_pin_code,res_state:res_state,res_country:res_country, phone:phone, person_name:person_name, b_date:b_date, email:email, alternate_email:alternate_email, contact_no:contact_no, alt_conntact_no:alt_conntact_no, category:category, work_category:work_category, pan:pan, tan_no:tan_no,service_tax_no:service_tax_no, din:din, digital_no:digital_no, upload_file:upload_file,status:status,regis_date:regis_date,dist_frm_office:dist_frm_office}, function(data){
				$('#error').text(data);
});
}



//Insert Customer
function updatecustomer(){

       var cust_code = $("#txt_customer_code").val();
	   var cust_name = $("#txt_customer_name").val();
	   var cust_group = $("#txt_customer_group").val();
	   var company = $("#txt_company").val();
	   var address_1 = $("#txt_customer_address1").val();
	   var address_2 = $("#txt_customer_address2").val();
	   var address_3 = $("#txt_customer_address3").val();
	   var address_4 = $("#txt_customer_address4").val();
	   
	   var res_address_1 = $("#txt_customer_res_address1").val();
	   var res_address_2 = $("#txt_customer_res_address2").val();
	   var res_address_3 = $("#txt_customer_res_address3").val();
	   var res_address_4 = $("#txt_customer_res_address4").val();
	   var city = $("#txt_city").val();
	   var pin_code = $("#txt_pin_code").val();
	   var state = $("#txt_state").val();
	   var country = $("#txt_country").val();
	   
	   var res_city = $("#txt_res_city").val();
	   var res_pin_code = $("#txt_res_pin_code").val();
	   var res_state = $("#txt_res_state").val();
	   var res_country = $("#txt_res_country").val();
	   
	   var phone = $("#txt_landline").val();
	   var person_name = $("#txt_person_name").val();
	   var b_date = $("#txt_bdate").val();
	   var email = $("#txt_email").val();
	   var alternate_email = $("#txt_alternate_email").val();
	   var contact_no = $("#txt_contact_number").val();
	   var alt_conntact_no = $("#txt_alt_contact_number").val();
	   var category = $("#txt_category").val();
	   var work_category= $("#txt_work_category").val();
	   var pan = $("#txt_pan").val();
	   var tan_no = $("#txt_tan_no").val();
	   var service_tax_no = $("#txt_service_tax_no").val();
	   var din = $("#txt_din").val();
	   var digital_no = $("#txt_digital_no").val();
	   var status = $("#cmb_status").val();
	   var status_remark = $("#txt_status_remark").val();
	   var regis_date = $("#txt_regis_date").val();
   	   var dist_frm_office = $("#txt_dist_frm_office").val();	   	   
	   
$.post('../controller/updatecustomer.php', {cust_code:cust_code, cust_name:cust_name, cust_group:cust_group,company:company,  address_1:address_1, address_2:address_2, address_3:address_3, address_4:address_4,res_address_1:res_address_1,res_address_2:res_address_2,res_address_3:res_address_3,res_address_4:res_address_4, city:city, pin_code:pin_code, state:state, country:country,res_city:res_city,res_pin_code:res_pin_code,res_state:res_state,res_country:res_country, phone:phone, person_name:person_name, b_date:b_date, email:email, alternate_email:alternate_email, contact_no:contact_no, alt_conntact_no:alt_conntact_no, category:category, work_category:work_category, pan:pan, tan_no:tan_no,service_tax_no:service_tax_no, din:din, digital_no:digital_no,status:status,status_remark:status_remark,regis_date:regis_date,dist_frm_office:dist_frm_office}, function(data){
				$('#error').text(data);
});
}

//Insert New Work Register
function addnewworkreg(){

       var nwr_no = $("#txt_nwr_no").val();
	   var date = $("#txt_date").val();
	   var name_of_client = $("#txt_name_of_client").val();
	   var company = $("#txt_company").val();
	   var department = $("#txt_department").val();
	   var transfet_to = $("#txt_transfer_to").val();


	   var tally_vno = $("#txt_tally_vno").val();
	   var tally_entry_date = $("#txt_tally_entry_date").val();
	   var work = $("#txt_work").val();
	   var attended_by = $("#txt_attended_by").val();
	  
			
		
		 
$.post('../controller/addnewworkreg.php', {nwr_no:nwr_no, date:date, name_of_client:name_of_client, company:company, department:department, transfet_to:transfet_to, tally_vno:tally_vno, tally_entry_date:tally_entry_date, work:work, attended_by:attended_by}, function(data){
				$('#error').text(data);
});
}

//Update New Work Register
function updatenewworkreg(){

       var nwr_no = $("#txt_nwr_no").val();
	   var date = $("#txt_date").val();
	   var name_of_client = $("#txt_name_of_client").val();
	   var company = $("#txt_company").val();
	   var department = $("#txt_department").val();
	   var transfet_to = $("#txt_transfer_to").val();
	   var tally_vno = $("#txt_tally_vno").val();
	   var tally_entry_date = $("#txt_tally_entry_date").val();
	   var work = $("#txt_work").val();
	   var attended_by = $("#txt_attended_by").val();
	  
			
		
		 
$.post('../controller/updatenewworkreg.php', {nwr_no:nwr_no, date:date, name_of_client:name_of_client, company:company, department:department, transfet_to:transfet_to, tally_vno:tally_vno, tally_entry_date:tally_entry_date, work:work, attended_by:attended_by}, function(data){
				$('#error').text(data);
});
}






//Insert Complete Work Register
function addcompleteworkreg(){

       var wcr_no = $("#txt_wcr_no").val();
	   var date = $("#txt_date").val();
	   var name_of_client = $("#txt_name_of_client").val();
	   var company = $("#txt_company").val();
	   var reg_no = $("#txt_reg_no").val();
	   var tally_rec_no = $("#txt_tally_rec_no").val();
	   var work_done_by = $("#txt_work_done_by").val();
	   var amt_rev = $("#txt_amt_reciv").val();
	   var attended_by = $("#txt_attended_by").val();
	   var upload_file = $("#upload_file").val();
			
		
		 
$.post('../controller/addcompleteworkreg.php', {wcr_no:wcr_no, date:date, name_of_client:name_of_client, company:company, reg_no:reg_no, tally_rec_no:tally_rec_no, work_done_by:work_done_by, amt_rev:amt_rev, attended_by:attended_by,upload_file:upload_file}, function(data){
				$('#error').text(data);
});
}

//Update Complete Work Register
function updatecompleteworkreg(){

        var wcr_no = $("#txt_wcr_no").val();
	   var date = $("#txt_date").val();
	   var name_of_client = $("#txt_name_of_client").val();
	   var company = $("#txt_company").val();
	   var reg_no = $("#txt_reg_no").val();
	   var tally_rec_no = $("#txt_tally_rec_no").val();
	   var work_done_by = $("#txt_work_done_by").val();
	   var amt_rev = $("#txt_amt_reciv").val();
	   var attended_by = $("#txt_attended_by").val();
	  
			
		
		 
$.post('../controller/updatecompleteworkreg.php', {wcr_no:wcr_no, date:date, name_of_client:name_of_client, company:company, reg_no:reg_no, tally_rec_no:tally_rec_no, work_done_by:work_done_by, amt_rev:amt_rev, attended_by:attended_by}, function(data){
				$('#error').text(data);
});
}




//Insert deparment
function adddept(){
       
       var dept_no = $("#txt_dept_no").val();
	   var dept_name = $("#txt_name_of_dept").val();
       var hod = $("#cmb_hade_dept").val();
$.post('../controller/adddept.php', {dept_no:dept_no, dept_name:dept_name, hod:hod}, function(data){
				$('#error').text(data);
});
}



//update Deparment
function updatedept(){

       var dept_no = $("#txt_dept_no").val();
	   var dept_name = $("#txt_name_of_dept").val();
	   var hod = $("#cmb_hade_dept").val();

$.post('../controller/updatedept.php', {dept_no:dept_no, dept_name:dept_name, hod:hod}, function(data){
				$('#error').text(data);
});
}

//Insert Emp
function validate_add_emp()
{

	  var a = document.getElementById("txt_emp_no").value;
	  var b = document.getElementById("txt_name_of_emp").value;
	  var c = document.getElementById("txt_dept").value;
	  var d = document.getElementById("txt_date_joining").value;
	  var e = document.getElementById("cmb_grade").value;
	  var f = document.getElementById("txt_qualification").value;
	  var g = document.getElementById("txt_salary").value;
	  var h = document.getElementById("cmb_type_of_employee").value;
	  var i = document.getElementById("cmb_company").value;
	  var j = document.getElementById("txt_address_of_emp1").value;
	  var k = document.getElementById("txt_city").value;
	  var l = document.getElementById("txt_state").value;
	  var m = document.getElementById("txt_pin_code").value;
	  var n = document.getElementById("txt_mobile_number").value;
	  var o = document.getElementById("txt_residential_number").value;
	
	  
	
	  var btn = document.getElementById("btn_addemp");
	 
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='' && h!='' && i!='' && j!='' && k!='' && l!='' && m!='' && n!='' && o!='')
	  { 
	   btn.disabled = true;
	  
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}	



//Insert Emp
function addemp(){

        var emp_no = $("#txt_emp_no").val();
		validate_add_emp();
	    var emp_name = $("#txt_name_of_emp").val();
        var dept = $("#txt_dept").val();
		var date_joining = $("#txt_date_joining").val();
        var grade = $("#cmb_grade").val();
		var qualification = $("#txt_qualification").val();
		var status = $("#cmb_status").val();
		var salary = $("#txt_salary").val();
		var type_of_employee = $("#cmb_type_of_employee").val();
		var company = $("#cmb_company").val();
		var address_of_emp1 = $("#txt_address_of_emp1").val();
		var address_of_emp2 = $("#txt_address_of_emp2").val();
		var address_of_emp3 = $("#txt_address_of_emp3").val();
		var address_of_emp4 = $("#txt_address_of_emp4").val();
		var city = $("#txt_city").val();
		var state = $("#txt_state").val();
		var pin_code = $("#txt_pin_code").val();
		var mobile_number = $("#txt_mobile_number").val();
		var residential_number = $("#txt_residential_number").val();




		var upload_file = $("#upload_file").val();
$.post('../controller/addemp.php', {emp_no:emp_no, emp_name:emp_name,dept:dept, date_joining:date_joining, grade:grade,upload_file:upload_file,qualification:qualification,status:status,salary:salary,type_of_employee:type_of_employee,company:company,address_of_emp1:address_of_emp1,address_of_emp2:address_of_emp2,address_of_emp3:address_of_emp3,address_of_emp4:address_of_emp4,city:city,state:state,pin_code:pin_code,mobile_number:mobile_number,residential_number:residential_number}, function(data){
				$('#error').text(data);
});
}



//update Emp

function validate_update_emp()
{

	  var a = document.getElementById("txt_emp_no").value;
	  var b = document.getElementById("txt_name_of_emp").value;
	  var c = document.getElementById("txt_dept").value;
	  var d = document.getElementById("txt_date_joining").value;
	  var e = document.getElementById("cmb_grade").value;
	  var f = document.getElementById("txt_qualification").value;
	  var g = document.getElementById("txt_salary").value;
	  var h = document.getElementById("cmb_type_of_employee").value;
	  var i = document.getElementById("cmb_company").value;
	  var j = document.getElementById("txt_address_of_emp1").value;
	  var k = document.getElementById("txt_city").value;
	  var l = document.getElementById("txt_state").value;
	  var m = document.getElementById("txt_pin_code").value;
	  var n = document.getElementById("txt_mobile_number").value;
	  var o = document.getElementById("txt_residential_number").value;
	
	  
	
	  var btn = document.getElementById("btn_updateemp");
	 
		
	  if(a!='' && b!='' && c!='select' && d!='' && e!='' && f!='' && g!='' && h!='' && i!='' && j!='' && k!='' && l!='' && m!='' && n!='' && o!='')
	  { 
	   btn.disabled = true;	  
	  
	  }
	  else
	  {
		  
		alert("Required fields can not be left blank");
		return false;
	    btn.disabled = false;
		
	  }

}	


function updateemp(){
		validate_update_emp();

        var emp_no = $("#txt_emp_no").val();
	    var emp_name = $("#txt_name_of_emp").val();
        var dept = $("#txt_dept").val();
		var date_joining = $("#txt_date_joining").val();
        var grade = $("#cmb_grade").val();
		var status = $("#cmb_status").val();
		var upload_file = $("#upload_file").val();
		
		var qualification = $("#txt_qualification").val();
		var salary = $("#txt_salary").val();
		var type_of_employee = $("#cmb_type_of_employee").val();
		var company = $("#cmb_company").val();
		var address_of_emp1 = $("#txt_address_of_emp1").val();
		var address_of_emp2 = $("#txt_address_of_emp2").val();
		var address_of_emp3 = $("#txt_address_of_emp3").val();
		var address_of_emp4 = $("#txt_address_of_emp4").val();
		var city = $("#txt_city").val();
		var state = $("#txt_state").val();
		var pin_code = $("#txt_pin_code").val();
		var mobile_number = $("#txt_mobile_number").val();
		var residential_number = $("#txt_residential_number").val();
		
$.post('../controller/updateemp.php', {emp_no:emp_no, emp_name:emp_name,dept:dept, date_joining:date_joining, grade:grade, status:status,upload_file:upload_file,qualification:qualification,salary:salary,type_of_employee:type_of_employee,company:company,address_of_emp1:address_of_emp1,address_of_emp2:address_of_emp2,address_of_emp3:address_of_emp3,address_of_emp4:address_of_emp4,city:city,state:state,pin_code:pin_code,mobile_number:mobile_number,residential_number:residential_number}, function(data){
				$('#error').text(data);
});
}


//add Group
function addgroup(){

      var group_no = $("#txt_group_no").val();
	   var group_name = $("#txt_group_name").val();
        var description = $("#txt_description").val();
	
$.post('../controller/addgroup.php', {group_no:group_no, group_name:group_name, description:description}, function(data){
				$('#error').text(data);
});
}



//add Group
function updategroup(){

      var group_no = $("#txt_group_no").val();
	   var group_name = $("#txt_group_name").val();
        var description = $("#txt_description").val();
	
$.post('../controller/updategroup.php', {group_no:group_no, group_name:group_name, description:description}, function(data){
				$('#error').text(data);
});
}



//update Emp
function addcust(){

      var sr_no = $("#txt_sir_no1").val();
	  var group_no = $("#txt_group_no").val();
       var cust_name = $("#txt_cust_name").val();

$.post('../controller/addcust.php', {sr_no:sr_no, group_no:group_no, cust_name:cust_name}, function(data){
				$('#error1').text(data);
});
}

function changepassword(){
	
	var uname = $("#txt_uname").val();
	var currentpass = $("#txt_current_password").val();
	var changepass = $("#txt_change_password").val();
	var confirmpass = $("#txt_confirm_password").val();

  
	$.post('../controller/changepassword.php', {uname:uname, currentpass:currentpass, changepass:changepass, confirmpass:confirmpass}, function(data){
				$('#error').text(data);
});
}


function servicetaxregister(){

       var str_no = $("#txt_str_no").val();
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
		
		if(constitution == '')
		{
		  	 alert("Please Select Constitution");
		  	return false;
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
   

$.post('../controller/service_tax_reg.php', {str_no:str_no, nwr_no:nwr_no, vn_no:vn_no, token_no:token_no, firm_name:firm_name, penalty:penalty, constitution:constitution, name_of_signatory:name_of_signatory, add_of_place:add_of_place, electricity_owned:electricity_owned, municipal_tax_receipt_owned:municipal_tax_receipt_owned, passport_owned:passport_owned, drive_license_owned:drive_license_owned, electricity_bill_rented:electricity_bill_rented, municipal_tax_receipt_rented:municipal_tax_receipt_rented, certificate_rented:certificate_rented, electricity_bill_address_owned:electricity_bill_address_owned, municipal_tax_receipt_address_owned:municipal_tax_receipt_address_owned, passport_address_owned:passport_address_owned, drive_license_address_owned:drive_license_address_owned, election_card_address_owned:election_card_address_owned, electricity_bill_address_rented:electricity_bill_address_rented, municipal_tax_receipt_address_rented:municipal_tax_receipt_address_rented, objection_certificate_address_rented:objection_certificate_address_rented, date_of_business:date_of_business, estimated_charges:estimated_charges, shop_act_license:shop_act_license, grampanchayat_objection_certificate:grampanchayat_objection_certificate, pan_of_proprietor:pan_of_proprietor, partnership1:partnership1, pvt_ltd1:pvt_ltd1, directors:directors, nature:nature, business_branch:business_branch, bank_name:bank_name, bank_branch:bank_branch, acc_no:acc_no, micr_code:micr_code, partnership_firm:partnership_firm, memorandum:memorandum, profession_tax:profession_tax, prepared_by:prepared_by, work_done_by:work_done_by, rent_agreement:rent_agreement, rent_agreement1:rent_agreement1, other1:other1, other1_desc:other1_desc, other2:other2, other2_desc:other2_desc, amt_received:amt_received, amt_by:amt_by, cheque_bank:cheque_bank, cheque_bank_branch:cheque_bank_branch, cheque_no:cheque_no, cheque_date:cheque_date, approved_by_client:approved_by_client, sanctioned_by:sanctioned_by}, function(data){
				$('#error').text(data);
});
}



function updateservicetaxregister(){

       var str_no = $("#txt_str_no").val();
	   var nwr_no = $("#txt_nwr_no").val();
	   var vn_no = $("#txt_vn_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var firm_name = $("#txt_name_of_firm").val();
	   var penalty = $("#txt_penalty").val();
	   	   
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
		
   
$.post('../controller/update_service_tax_reg.php', {str_no:str_no, nwr_no:nwr_no, vn_no:vn_no, token_no:token_no, firm_name:firm_name, penalty:penalty, constitution:constitution, name_of_signatory:name_of_signatory, add_of_place:add_of_place, electricity_owned:electricity_owned, municipal_tax_receipt_owned:municipal_tax_receipt_owned, passport_owned:passport_owned, drive_license_owned:drive_license_owned, electricity_bill_rented:electricity_bill_rented, municipal_tax_receipt_rented:municipal_tax_receipt_rented, certificate_rented:certificate_rented, electricity_bill_address_owned:electricity_bill_address_owned, municipal_tax_receipt_address_owned:municipal_tax_receipt_address_owned, passport_address_owned:passport_address_owned, drive_license_address_owned:drive_license_address_owned, election_card_address_owned:election_card_address_owned, electricity_bill_address_rented:electricity_bill_address_rented, municipal_tax_receipt_address_rented:municipal_tax_receipt_address_rented, objection_certificate_address_rented:objection_certificate_address_rented, date_of_business:date_of_business, estimated_charges:estimated_charges, shop_act_license:shop_act_license, grampanchayat_objection_certificate:grampanchayat_objection_certificate, pan_of_proprietor:pan_of_proprietor, partnership1:partnership1, pvt_ltd1:pvt_ltd1, directors:directors, nature:nature, business_branch:business_branch, bank_name:bank_name, bank_branch:bank_branch, acc_no:acc_no, micr_code:micr_code, partnership_firm:partnership_firm, memorandum:memorandum, profession_tax:profession_tax, prepared_by:prepared_by, work_done_by:work_done_by, rent_agreement:rent_agreement, rent_agreement1:rent_agreement1, other1:other1, other1_desc:other1_desc, other2:other2, other2_desc:other2_desc, amt_received:amt_received, amt_by:amt_by, cheque_bank:cheque_bank, cheque_bank_branch:cheque_bank_branch, cheque_no:cheque_no, cheque_date:cheque_date, approved_by_client:approved_by_client, sanctioned_by:sanctioned_by}, function(data){
				$('#error').text(data);
});
}


//Inset User Role
function add_user(){
	
	
	
      var table = document.getElementById('dataTable');
      var rowCount = table.rows.length;
		
	    
		var user_name = new Array();
		var password = new Array();
		var role = new Array();
		var emp_no = new Array();
	
		
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
	   
	            var cmb1 = row.cells[2].childNodes[0].value;
				var txtBox1 = row.cells[3].childNodes[0].value;
				var txtBox2 = row.cells[4].childNodes[0].value;
				var txtBox3 = row.cells[5].childNodes[0].value;
	  
	  			  emp_no.push(cmb1);
	              user_name.push(txtBox1);
				  password.push(txtBox2);
				  role.push(txtBox3);


				}
	   
$.post('../controller/add_user.php',{'emp_no[]':emp_no, 'user_name[]':user_name,'password[]':password,'role[]':role}, function(data){
				$('#error').text(data);
});
}


//add_Inward Record

function add_inward_record(){

       var inward_no = $("#txt_inward_no").val();
	   var date = $("#txt_date").val();
	   var token_no = $("#txt_token_no").val();
	   var cust_code = $("#txt_cust_code").val();
	   var c_b_no = $("#txt_c_b_no").val();
	   var receiver = $("#txt_receiver_name").val();
	   
	   var sales_book_file_qty = $("#txt_sales_book_file_qty").val();
	   var sales_flat_file_qty = $("#txt_sales_flat_file_qty").val();
	   var sales_box_file_qty = $("#txt_sales_box_file_qty").val();
	   
	   var sales_book_file_period = $("#txt_sales_book_file_period").val();
	   var sales_flat_file_period = $("#txt_sales_flat_file_period").val();
	   var sales_box_file_period = $("#txt_sales_box_file_period").val();
	   
	   var sales_book_file_remark = $("#txt_sales_book_file_remark").val();
	   var sales_flat_file_remark = $("#txt_sales_flat_file_remark").val();
	   var sales_box_file_remark = $("#txt_sales_box_file_remark").val();
	  
	   var purchase_flat_file_qty = $("#txt_purchase_flat_file_qty").val();
	   var purchase_box_file_qty = $("#txt_purchase_box_file_qty").val();
	   
	   var bank_statment_folder_qty = $("#txt_bank_statment_folder_qty").val();
	   var bank_statment_pass_book_qty = $("#txt_bank_statment_pass_book_qty").val();
	   var bank_statment_flat_file_qty = $("#txt_bank_statment_flat_file_qty").val();
	   
	   var loan_statment_folder_qty = $("#txt_loan_statment_folder_qty").val();
	   var loan_statment_flat_file_qty = $("#txt_loan_statment_flat_file_qty").val();
	   
	   var expenses_flat_file_qty = $("#txt_expenses_flat_file_qty").val();
	   var expenses_box_file_qty = $("#txt_expenses_box_file_qty").val();
	   
	   var other_file_name1 = $("#txt_other_file_name1").val();
	   var other_file_qty1 = $("#txt_other_file_qty1").val();
	   
	   var other_file_name2 = $("#txt_other_file_name2").val();
	   var other_file_qty2 = $("#txt_other_file_qty2").val();
	   
	   var other_file_name3 = $("#txt_other_file_name3").val();
	   var other_file_qty3 = $("#txt_other_file_qty3").val();
	   
	    var other_file_name4 = $("#txt_other_file_name4").val();
	   var other_file_qty4 = $("#txt_other_file_qty4").val();
	   
	    var other_file_name5 = $("#txt_other_file_name5").val();
	   var other_file_qty5 = $("#txt_other_file_qty5").val();
	   
	    var other_file_name6 = $("#txt_other_file_name6").val();
	   var other_file_qty6 = $("#txt_other_file_qty6").val();
	   
	   var total_qty = $("#txt_total_qty").val();
	   
	   var cupboard_location = $("#txt_cupboard_location").val();
	   
	   	   var purchase_flat_file_period = $("#txt_purchase_flat_file_period").val();
	   var purchase_box_file_period = $("#txt_purchase_box_file_period").val();
	   
	   var purchase_flat_file_remark = $("#txt_purchase_flat_file_remark").val();
	   var purchase_box_file_remark = $("#txt_purchase_box_file_remark").val();

var bank_statment_folder_period = $("#txt_bank_statment_folder_period").val();

	   var bank_statment_pass_book_period = $("#txt_bank_statment_pass_book_period").val();
	   var bank_statment_flat_file_period = $("#txt_bank_statment_flat_file_period").val();
	   
	   var bank_statment_folder_remark = $("#txt_bank_statment_folder_remark").val();
	   var bank_statment_pass_book_remark = $("#txt_bank_statment_pass_book_remark").val();
	   var bank_statment_flat_file_remark = $("#txt_bank_statment_flat_file_remark").val();


	   var loan_statment_folder_period = $("#txt_loan_statment_folder_period").val();
	   var loan_statment_flat_file_period = $("#txt_loan_statment_flat_file_period").val();
	   
	   var loan_statment_folder_remark = $("#txt_loan_statment_folder_remark").val();
	   var loan_statment_flat_file_remark = $("#txt_loan_statment_flat_file_remark").val();


	   var expenses_flat_file_period = $("#txt_expenses_flat_file_period").val();
	   var expenses_box_file_period = $("#txt_expenses_box_file_period").val();
	   
	   var expenses_flat_file_remark = $("#txt_expenses_flat_file_remark").val();
	   var expenses_box_file_remark = $("#txt_expenses_box_file_remark").val();

	   var other_file_period1 = $("#txt_other_file_period1").val();
	   var other_file_remark1 = $("#txt_other_file_remark1").val();

	   var other_file_period2 = $("#txt_other_file_period2").val();
	   var other_file_remark2 = $("#txt_other_file_remark2").val();

	   var other_file_period3 = $("#txt_other_file_period3").val();
	   var other_file_remark3 = $("#txt_other_file_remark3").val();


 var other_file_period4 = $("#txt_other_file_period4").val();
	   var other_file_remark4 = $("#txt_other_file_remark4").val();
	   
	    var other_file_period5 = $("#txt_other_file_period5").val();
	   var other_file_remark5 = $("#txt_other_file_remark5").val();
	   
	    var other_file_period6 = $("#txt_other_file_period6").val();
	   var other_file_remark6 = $("#txt_other_file_remark6").val();
	   
	   var in_time = $("#txt_in_time").val();
	
		 
$.post('../controller/add_inward_record.php', {inward_no:inward_no, date:date, token_no:token_no,cust_code:cust_code, c_b_no:c_b_no, receiver:receiver, sales_book_file_qty:sales_book_file_qty, sales_flat_file_qty:sales_flat_file_qty, sales_box_file_qty:sales_box_file_qty,purchase_flat_file_qty:purchase_flat_file_qty,purchase_box_file_qty:purchase_box_file_qty,bank_statment_folder_qty:bank_statment_folder_qty,bank_statment_pass_book_qty:bank_statment_pass_book_qty, bank_statment_flat_file_qty:bank_statment_flat_file_qty, loan_statment_folder_qty:loan_statment_folder_qty, loan_statment_flat_file_qty:loan_statment_flat_file_qty, expenses_flat_file_qty:expenses_flat_file_qty,expenses_box_file_qty:expenses_box_file_qty,other_file_name1:other_file_name1,other_file_qty1:other_file_qty1,other_file_name2:other_file_name2, other_file_qty2:other_file_qty2, other_file_name3:other_file_name3, other_file_qty3:other_file_qty3, other_file_name4:other_file_name4, other_file_qty4:other_file_qty4, other_file_name5:other_file_name5, other_file_qty5:other_file_qty5, other_file_name6:other_file_name6, other_file_qty6:other_file_qty6, total_qty:total_qty, cupboard_location:cupboard_location,  sales_book_file_period:sales_book_file_period, sales_flat_file_period:sales_flat_file_period, sales_box_file_period:sales_box_file_period, sales_book_file_remark:sales_book_file_remark, sales_flat_file_remark:sales_flat_file_remark, sales_box_file_remark:sales_box_file_remark, purchase_flat_file_period:purchase_flat_file_period, purchase_box_file_period:purchase_box_file_period, purchase_flat_file_remark:purchase_flat_file_remark, purchase_box_file_remark:purchase_box_file_remark, bank_statment_folder_period:bank_statment_folder_period, bank_statment_pass_book_period:bank_statment_pass_book_period, bank_statment_flat_file_period:bank_statment_flat_file_period, bank_statment_folder_remark:bank_statment_folder_remark, bank_statment_pass_book_remark:bank_statment_pass_book_remark, bank_statment_flat_file_remark:bank_statment_flat_file_remark, loan_statment_folder_period:loan_statment_folder_period, loan_statment_flat_file_period:loan_statment_flat_file_period, loan_statment_folder_remark:loan_statment_folder_remark, loan_statment_flat_file_remark:loan_statment_flat_file_remark, expenses_flat_file_period:expenses_flat_file_period, expenses_box_file_period:expenses_box_file_period, expenses_flat_file_remark:expenses_flat_file_remark, expenses_box_file_remark:expenses_box_file_remark, other_file_period1:other_file_period1, other_file_remark1:other_file_remark1, other_file_period2:other_file_period2, other_file_remark2:other_file_remark2, other_file_period3:other_file_period3, other_file_remark3:other_file_remark3, other_file_remark4:other_file_remark4, other_file_remark5:other_file_remark5, other_file_remark6:other_file_remark6, other_file_period4:other_file_period4, other_file_period5:other_file_period5, other_file_period6:other_file_period6,in_time:in_time}, function(data){
				$('#error_11').text(data);
});
}



//add_Inward Record

function update_inward_record(){

       var inward_no = $("#txt_inward_no").val();
	   var date = $("#txt_date").val();
	   var token_no = $("#txt_token_no").val();
	  var cust_code = $("#txt_client_name").val();
	   var c_b_no = $("#txt_c_b_no").val();
	   var receiver = $("#txt_receiver_name").val();
	   
	   var sales_book_file_qty = $("#txt_sales_book_file_qty").val();
	   var sales_flat_file_qty = $("#txt_sales_flat_file_qty").val();
	   var sales_box_file_qty = $("#txt_sales_box_file_qty").val();
	   
	   var sales_book_file_period = $("#txt_sales_book_file_period").val();
	   var sales_flat_file_period = $("#txt_sales_flat_file_period").val();
	   var sales_box_file_period = $("#txt_sales_box_file_period").val();
	   
	   var sales_book_file_remark = $("#txt_sales_book_file_remark").val();
	   var sales_flat_file_remark = $("#txt_sales_flat_file_remark").val();
	   var sales_box_file_remark = $("#txt_sales_box_file_remark").val();
	  
	   var purchase_flat_file_qty = $("#txt_purchase_flat_file_qty").val();
	   var purchase_box_file_qty = $("#txt_purchase_box_file_qty").val();
	   
	   var bank_statment_folder_qty = $("#txt_bank_statment_folder_qty").val();
	   var bank_statment_pass_book_qty = $("#txt_bank_statment_pass_book_qty").val();
	   var bank_statment_flat_file_qty = $("#txt_bank_statment_flat_file_qty").val();
	   
	   var loan_statment_folder_qty = $("#txt_loan_statment_folder_qty").val();
	   var loan_statment_flat_file_qty = $("#txt_loan_statment_flat_file_qty").val();
	   
	   var expenses_flat_file_qty = $("#txt_expenses_flat_file_qty").val();
	   var expenses_box_file_qty = $("#txt_expenses_box_file_qty").val();
	   
	   var other_file_name1 = $("#txt_other_file_name1").val();
	   var other_file_qty1 = $("#txt_other_file_qty1").val();
	   
	   var other_file_name2 = $("#txt_other_file_name2").val();
	   var other_file_qty2 = $("#txt_other_file_qty2").val();
	   
	   var other_file_name3 = $("#txt_other_file_name3").val();
	   var other_file_qty3 = $("#txt_other_file_qty3").val();
	   
	    var other_file_name4 = $("#txt_other_file_name4").val();
	   var other_file_qty4 = $("#txt_other_file_qty4").val();
	   
	    var other_file_name5 = $("#txt_other_file_name5").val();
	   var other_file_qty5 = $("#txt_other_file_qty5").val();
	   
	    var other_file_name6 = $("#txt_other_file_name6").val();
	   var other_file_qty6 = $("#txt_other_file_qty6").val();
	   
	   var total_qty = $("#txt_total_qty").val();
	   
	   var cupboard_location = $("#txt_cupboard_location").val();
	   
	   	   var purchase_flat_file_period = $("#txt_purchase_flat_file_period").val();
	   var purchase_box_file_period = $("#txt_purchase_box_file_period").val();
	   
	   var purchase_flat_file_remark = $("#txt_purchase_flat_file_remark").val();
	   var purchase_box_file_remark = $("#txt_purchase_box_file_remark").val();

var bank_statment_folder_period = $("#txt_bank_statment_folder_period").val();
	   var bank_statment_pass_book_period = $("#txt_bank_statment_pass_book_period").val();
	   var bank_statment_flat_file_period = $("#txt_bank_statment_flat_file_period").val();
	   
	   var bank_statment_folder_remark = $("#txt_bank_statment_folder_remark").val();
	   var bank_statment_pass_book_remark = $("#txt_bank_statment_pass_book_remark").val();
	   var bank_statment_flat_file_remark = $("#txt_bank_statment_flat_file_remark").val();


	   var loan_statment_folder_period = $("#txt_loan_statment_folder_period").val();
	   var loan_statment_flat_file_period = $("#txt_loan_statment_flat_file_period").val();
	   
	   var loan_statment_folder_remark = $("#txt_loan_statment_folder_remark").val();
	   var loan_statment_flat_file_remark = $("#txt_loan_statment_flat_file_remark").val();


	   var expenses_flat_file_period = $("#txt_expenses_flat_file_period").val();
	   var expenses_box_file_period = $("#txt_expenses_box_file_period").val();
	   
	   var expenses_flat_file_remark = $("#txt_expenses_flat_file_remark").val();
	   var expenses_box_file_remark = $("#txt_expenses_box_file_remark").val();

	   var other_file_period1 = $("#txt_other_file_period1").val();
	   var other_file_remark1 = $("#txt_other_file_remark1").val();

	   var other_file_period2 = $("#txt_other_file_period2").val();
	   var other_file_remark2 = $("#txt_other_file_remark2").val();

	   var other_file_period3 = $("#txt_other_file_period3").val();
	   var other_file_remark3 = $("#txt_other_file_remark3").val();
	   
	    var other_file_period4 = $("#txt_other_file_period4").val();
	   var other_file_remark4 = $("#txt_other_file_remark4").val();
	   
	    var other_file_period5 = $("#txt_other_file_period5").val();
	   var other_file_remark5 = $("#txt_other_file_remark5").val();
	   
	    var other_file_period6 = $("#txt_other_file_period6").val();
	   var other_file_remark6 = $("#txt_other_file_remark6").val();

	
		 
$.post('../controller/update_inward_record.php', {inward_no:inward_no, date:date, token_no:token_no,cust_code:cust_code, c_b_no:c_b_no, receiver:receiver, sales_book_file_qty:sales_book_file_qty, sales_flat_file_qty:sales_flat_file_qty, sales_box_file_qty:sales_box_file_qty,purchase_flat_file_qty:purchase_flat_file_qty,purchase_box_file_qty:purchase_box_file_qty,bank_statment_folder_qty:bank_statment_folder_qty,bank_statment_pass_book_qty:bank_statment_pass_book_qty, bank_statment_flat_file_qty:bank_statment_flat_file_qty, loan_statment_folder_qty:loan_statment_folder_qty, loan_statment_flat_file_qty:loan_statment_flat_file_qty, expenses_flat_file_qty:expenses_flat_file_qty,expenses_box_file_qty:expenses_box_file_qty,other_file_name1:other_file_name1,other_file_qty1:other_file_qty1,other_file_name2:other_file_name2, other_file_qty2:other_file_qty2, other_file_name3:other_file_name3, other_file_qty3:other_file_qty3, other_file_name4:other_file_name4, other_file_qty4:other_file_qty4, other_file_name5:other_file_name5, other_file_qty5:other_file_qty5, other_file_name6:other_file_name6, other_file_qty6:other_file_qty6, total_qty:total_qty, cupboard_location:cupboard_location,  sales_book_file_period:sales_book_file_period, sales_flat_file_period:sales_flat_file_period, sales_box_file_period:sales_box_file_period, sales_book_file_remark:sales_book_file_remark, sales_flat_file_remark:sales_flat_file_remark, sales_box_file_remark:sales_box_file_remark, purchase_flat_file_period:purchase_flat_file_period, purchase_box_file_period:purchase_box_file_period, purchase_flat_file_remark:purchase_flat_file_remark, purchase_box_file_remark:purchase_box_file_remark, bank_statment_folder_period:bank_statment_folder_period, bank_statment_pass_book_period:bank_statment_pass_book_period, bank_statment_flat_file_period:bank_statment_flat_file_period, bank_statment_folder_remark:bank_statment_folder_remark, bank_statment_pass_book_remark:bank_statment_pass_book_remark, bank_statment_flat_file_remark:bank_statment_flat_file_remark, loan_statment_folder_period:loan_statment_folder_period, loan_statment_flat_file_period:loan_statment_flat_file_period, loan_statment_folder_remark:loan_statment_folder_remark, loan_statment_flat_file_remark:loan_statment_flat_file_remark, expenses_flat_file_period:expenses_flat_file_period, expenses_box_file_period:expenses_box_file_period, expenses_flat_file_remark:expenses_flat_file_remark, expenses_box_file_remark:expenses_box_file_remark, other_file_period1:other_file_period1, other_file_remark1:other_file_remark1, other_file_period2:other_file_period2, other_file_remark2:other_file_remark2, other_file_period3:other_file_period3, other_file_remark3:other_file_remark3, other_file_remark4:other_file_remark4, other_file_remark5:other_file_remark5, other_file_remark6:other_file_remark6, other_file_period4:other_file_period4, other_file_period5:other_file_period5, other_file_period6:other_file_period6}, function(data){
				$('#error_12').text(data);
});
}

function post_to_stock(){


       var inward_no = $("#txt_inward_no").val();
	   var date = $("#txt_date").val();
	   var token_no = $("#txt_token_no").val();
	   var cust_code = $("#txt_client_name").val();
	   var c_b_no = $("#txt_c_b_no").val();
	   var receiver = $("#txt_receiver_name").val();
	  
	   var sales_book_file_qty = $("#txt_sales_book_file_qty").val();
	   var sales_flat_file_qty = $("#txt_sales_flat_file_qty").val();
	   var sales_box_file_qty = $("#txt_sales_box_file_qty").val();
	   
	   var purchase_flat_file_qty = $("#txt_purchase_flat_file_qty").val();
	   var purchase_box_file_qty = $("#txt_purchase_box_file_qty").val();
	   
	   var bank_statment_folder_qty = $("#txt_bank_statment_folder_qty").val();
	   var bank_statment_pass_book_qty = $("#txt_bank_statment_pass_book_qty").val();
	   var bank_statment_flat_file_qty = $("#txt_bank_statment_flat_file_qty").val();
	   
	   var loan_statment_folder_qty = $("#txt_loan_statment_folder_qty").val();
	   var loan_statment_flat_file_qty = $("#txt_loan_statment_flat_file_qty").val();
	   
	   var expenses_flat_file_qty = $("#txt_expenses_flat_file_qty").val();
	   var expenses_box_file_qty = $("#txt_expenses_box_file_qty").val();
	   
	   var other_file_name1 = $("#txt_other_file_name1").val();
	   var other_file_qty1 = $("#txt_other_file_qty1").val();
	   
	   var other_file_name2 = $("#txt_other_file_name2").val();
	   var other_file_qty2 = $("#txt_other_file_qty2").val();
	   
	   var other_file_name3 = $("#txt_other_file_name3").val();
	   var other_file_qty3 = $("#txt_other_file_qty3").val();
	   
	    var other_file_name4 = $("#txt_other_file_name4").val();
	   var other_file_qty4 = $("#txt_other_file_qty4").val();
	   
	    var other_file_name5 = $("#txt_other_file_name5").val();
	   var other_file_qty5 = $("#txt_other_file_qty5").val();
	   
	    var other_file_name6 = $("#txt_other_file_name6").val();
	   var other_file_qty6 = $("#txt_other_file_qty6").val();
	   
	   var total_qty = $("#txt_total_qty").val();
	   
	   var cupboard_location = $("#txt_cupboard_location").val();
	   
	
		 
$.post('../controller/post_to_stock.php', {inward_no:inward_no, date:date,token_no:token_no,cust_code:cust_code, c_b_no:c_b_no, receiver:receiver, sales_book_file_qty:sales_book_file_qty, sales_flat_file_qty:sales_flat_file_qty, sales_box_file_qty:sales_box_file_qty,purchase_flat_file_qty:purchase_flat_file_qty,purchase_box_file_qty:purchase_box_file_qty,bank_statment_folder_qty:bank_statment_folder_qty,bank_statment_pass_book_qty:bank_statment_pass_book_qty, bank_statment_flat_file_qty:bank_statment_flat_file_qty, loan_statment_folder_qty:loan_statment_folder_qty, loan_statment_flat_file_qty:loan_statment_flat_file_qty, expenses_flat_file_qty:expenses_flat_file_qty,expenses_box_file_qty:expenses_box_file_qty,other_file_name1:other_file_name1,other_file_qty1:other_file_qty1,other_file_name2:other_file_name2, other_file_qty2:other_file_qty2, other_file_name3:other_file_name3, other_file_qty3:other_file_qty3, other_file_name4:other_file_name4, other_file_qty4:other_file_qty4, other_file_name5:other_file_name5, other_file_qty5:other_file_qty5, other_file_name6:other_file_name6, other_file_qty6:other_file_qty6, total_qty:total_qty, cupboard_location:cupboard_location}, function(data){
				$('#error_12').text(data);
});
}





//add Outward Record

function add_outward_record(){

       var outward_no = $("#txt_outward_no").val();
	   var inward_no = $("#txt_inward_no").val();
	   var date = $("#txt_date").val();
	   var token_no = $("#txt_token_no").val();
	   var cust_code = $("#txt_client_name").val();
	   var c_b_no = $("#txt_c_b_no").val();
	   var giver = $("#txt_giver_name").val();
	   var visitor = $("#txt_visitor_name").val();
	   
	   var sales_book_file_qty = $("#txt_sales_book_file_qty").val();
	   var sales_flat_file_qty = $("#txt_sales_flat_file_qty").val();
	   var sales_box_file_qty = $("#txt_sales_box_file_qty").val();
	   
	   var purchase_flat_file_qty = $("#txt_purchase_flat_file_qty").val();
	   var purchase_box_file_qty = $("#txt_purchase_box_file_qty").val();
	   
	   var bank_statment_folder_qty = $("#txt_bank_statment_folder_qty").val();
	   var bank_statment_pass_book_qty = $("#txt_bank_statment_pass_book_qty").val();
	   var bank_statment_flat_file_qty = $("#txt_bank_statment_flat_file_qty").val();
	   
	   var loan_statment_folder_qty = $("#txt_loan_statment_folder_qty").val();
	   var loan_statment_flat_file_qty = $("#txt_loan_statment_flat_file_qty").val();
	   
	   var expenses_flat_file_qty = $("#txt_expenses_flat_file_qty").val();
	   var expenses_box_file_qty = $("#txt_expenses_box_file_qty").val();
	   
	   var kqty = $("#txt_k").val();
	    var discre = $("#txt_discrepancy").val();
	
	   var other_file_name = new Array();
	   var other_file_qty = new Array();

	   for(i=0;i<kqty;i++)
	   {
		   var a = $("#txt_other_file_name"+i).val();
		   var b = $("#txt_other_file_qty"+i).val();

		   other_file_name.push(a);
		   other_file_qty.push(b);
	   }
	   if(kqty == 0)
	   {
		  var a = $("#txt_other_file_name0").val();
		   var b = $("#txt_other_file_qty0").val();

		   other_file_name.push(a);
		   other_file_qty.push(b);  
	   }
	 /*  var other_file_name1 = $("#txt_other_file_name1").val();
	   var other_file_qty1 = $("#txt_other_file_qty1").val();
	   
	   var other_file_name2 = $("#txt_other_file_name2").val();
	   var other_file_qty2 = $("#txt_other_file_qty2").val();
	   
	   var other_file_name3 = $("#txt_other_file_name3").val();
	   var other_file_qty3 = $("#txt_other_file_qty3").val();*/
	   
	   var total_qty = $("#txt_total_qty").val();	   
	   var cupboard_location = $("#txt_cupboard_location").val();
	   var in_time = $("#txt_in_time").val();
	
		 
$.post('../controller/add_outward_record.php', {outward_no:outward_no,inward_no:inward_no, date:date,token_no:token_no,cust_code:cust_code, c_b_no:c_b_no, giver:giver, visitor:visitor, sales_book_file_qty:sales_book_file_qty, sales_flat_file_qty:sales_flat_file_qty, sales_box_file_qty:sales_box_file_qty,purchase_flat_file_qty:purchase_flat_file_qty,purchase_box_file_qty:purchase_box_file_qty,bank_statment_folder_qty:bank_statment_folder_qty,bank_statment_pass_book_qty:bank_statment_pass_book_qty, bank_statment_flat_file_qty:bank_statment_flat_file_qty, loan_statment_folder_qty:loan_statment_folder_qty, loan_statment_flat_file_qty:loan_statment_flat_file_qty, expenses_flat_file_qty:expenses_flat_file_qty,expenses_box_file_qty:expenses_box_file_qty, 'other_file_name[]':other_file_name, 'other_file_qty[]':other_file_qty, total_qty:total_qty, cupboard_location:cupboard_location, discre:discre,in_time:in_time}, function(data){
				$('#error_13').text(data);
});
}


//add_Inward Record

function update_outward_record(){

       var outward_no = $("#txt_outward_no").val();
	   var date = $("#txt_date").val();
	   var token_no = $("#txt_token_no").val();
	   var c_b_no = $("#txt_c_b_no").val();
	   var giver = $("#txt_giver_name").val();
	   var visitor = $("#txt_visitor_name").val();
	   
	   var sales_book_file_qty = $("#txt_sales_book_file_qty").val();
	   var sales_flat_file_qty = $("#txt_sales_flat_file_qty").val();
	   var sales_box_file_qty = $("#txt_sales_box_file_qty").val();
	   
	   var purchase_flat_file_qty = $("#txt_purchase_flat_file_qty").val();
	   var purchase_box_file_qty = $("#txt_purchase_box_file_qty").val();
	   
	   var bank_statment_folder_qty = $("#txt_bank_statment_folder_qty").val();
	   var bank_statment_pass_book_qty = $("#txt_bank_statment_pass_book_qty").val();
	   var bank_statment_flat_file_qty = $("#txt_bank_statment_flat_file_qty").val();
	   
	   var loan_statment_folder_qty = $("#txt_loan_statment_folder_qty").val();
	   var loan_statment_flat_file_qty = $("#txt_loan_statment_flat_file_qty").val();
	   
	   var expenses_flat_file_qty = $("#txt_expenses_flat_file_qty").val();
	   var expenses_box_file_qty = $("#txt_expenses_box_file_qty").val();
	   
	   var kqty = $("#txt_k").val();
	   var other_file_name = new Array();
	   var other_file_qty = new Array();

	   for(i=0;i<kqty;i++)
	   {
		   var a = $("#txt_other_file_name"+i).val();
		   var b = $("#txt_other_file_qty"+i).val();

		   other_file_name.push(a);
		   other_file_qty.push(b);
	   }
	   if(kqty == 0)
	   {
		  var a = $("#txt_other_file_name0").val();
		   var b = $("#txt_other_file_qty0").val();

		   other_file_name.push(a);
		   other_file_qty.push(b);  
	   }
	   
	/*   var other_file_name1 = $("#txt_other_file_name1").val();
	   var other_file_qty1 = $("#txt_other_file_qty1").val();
	   
	   var other_file_name2 = $("#txt_other_file_name2").val();
	   var other_file_qty2 = $("#txt_other_file_qty2").val();
	   
	   var other_file_name3 = $("#txt_other_file_name3").val();
	   var other_file_qty3 = $("#txt_other_file_qty3").val();*/
	   
	   var total_qty = $("#txt_total_qty").val();
	   
	   var cupboard_location = $("#txt_cupboard_location").val();
	   
	
		 
$.post('../controller/update_outward_record.php', {outward_no:outward_no, date:date,token_no:token_no, c_b_no:c_b_no, giver:giver, visitor:visitor, sales_book_file_qty:sales_book_file_qty, sales_flat_file_qty:sales_flat_file_qty, sales_box_file_qty:sales_box_file_qty,purchase_flat_file_qty:purchase_flat_file_qty,purchase_box_file_qty:purchase_box_file_qty,bank_statment_folder_qty:bank_statment_folder_qty,bank_statment_pass_book_qty:bank_statment_pass_book_qty, bank_statment_flat_file_qty:bank_statment_flat_file_qty, loan_statment_folder_qty:loan_statment_folder_qty, loan_statment_flat_file_qty:loan_statment_flat_file_qty, expenses_flat_file_qty:expenses_flat_file_qty,expenses_box_file_qty:expenses_box_file_qty,'other_file_name[]':other_file_name, 'other_file_qty[]':other_file_qty, total_qty:total_qty, cupboard_location:cupboard_location}, function(data){
				$('#error_12').text(data);
});
}



function post_to_stock_outward(){


       var outward_no = $("#txt_outward_no").val();
	   var date = $("#txt_date").val();
	   var token_no = $("#txt_token_no").val();
	   var cust_code = $("#txt_client_name").val();
	   var c_b_no = $("#txt_c_b_no").val();
	   var giver = $("#txt_giver_name").val();
	   
	   var sales_book_file_qty = $("#txt_sales_book_file_qty").val();
	   var sales_flat_file_qty = $("#txt_sales_flat_file_qty").val();
	   var sales_box_file_qty = $("#txt_sales_box_file_qty").val();
	   
	   var purchase_flat_file_qty = $("#txt_purchase_flat_file_qty").val();
	   var purchase_box_file_qty = $("#txt_purchase_box_file_qty").val();
	   
	   var bank_statment_folder_qty = $("#txt_bank_statment_folder_qty").val();
	   var bank_statment_pass_book_qty = $("#txt_bank_statment_pass_book_qty").val();
	   var bank_statment_flat_file_qty = $("#txt_bank_statment_flat_file_qty").val();
	   
	   var loan_statment_folder_qty = $("#txt_loan_statment_folder_qty").val();
	   var loan_statment_flat_file_qty = $("#txt_loan_statment_flat_file_qty").val();
	   
	   var expenses_flat_file_qty = $("#txt_expenses_flat_file_qty").val();
	   var expenses_box_file_qty = $("#txt_expenses_box_file_qty").val();
	   
	  /* var other_file_name1 = $("#txt_other_file_name1").val();
	   var other_file_qty1 = $("#txt_other_file_qty1").val();
	   
	   var other_file_name2 = $("#txt_other_file_name2").val();

	   var other_file_qty2 = $("#txt_other_file_qty2").val();
	   
	   var other_file_name3 = $("#txt_other_file_name3").val();
	   var other_file_qty3 = $("#txt_other_file_qty3").val();*/
	   
	   var kqty = $("#txt_k").val();
	   
	   var other_file_name1 = new Array();
	   var other_file_qty1 = new Array();

	   for(i=0;i<kqty;i++)
	   {
		   var a = $("#txt_other_file_name"+i).val();
		   var b = $("#txt_other_file_qty"+i).val();

		   other_file_name1.push(a);
		   other_file_qty1.push(b);
	   }

	  if(kqty == 0)
	   {
		  var a = $("#txt_other_file_name0").val();
		  var b = $("#txt_other_file_qty0").val();

		   other_file_name1.push(a);
		   other_file_qty1.push(b);  
	   }
	   
	   var total_qty = $("#txt_total_qty").val();	   
	   var cupboard_location = $("#txt_cupboard_location").val();

		
$.post('../controller/post_to_stock_outward.php', {outward_no:outward_no, date:date, token_no:token_no, cust_code:cust_code, c_b_no:c_b_no, giver:giver, sales_book_file_qty:sales_book_file_qty, sales_flat_file_qty:sales_flat_file_qty, sales_box_file_qty:sales_box_file_qty,purchase_flat_file_qty:purchase_flat_file_qty,purchase_box_file_qty:purchase_box_file_qty,bank_statment_folder_qty:bank_statment_folder_qty,bank_statment_pass_book_qty:bank_statment_pass_book_qty, bank_statment_flat_file_qty:bank_statment_flat_file_qty, loan_statment_folder_qty:loan_statment_folder_qty, loan_statment_flat_file_qty:loan_statment_flat_file_qty, expenses_flat_file_qty:expenses_flat_file_qty, expenses_box_file_qty:expenses_box_file_qty, 'other_file_name1[]':other_file_name1, 'other_file_qty1[]':other_file_qty1, total_qty:total_qty, cupboard_location:cupboard_location}, function(data){
				$('#error_12').text(data);
});
}


function addroles(){
	
	var role = $("#cmb_roles").val();
	var feature = new Array();
	
	var links = new Array();
	var loc = new Array();
	var parent = new Array();
	var priority = new Array();
	
	var btn_add_roles = document.getElementById("btn_add_roles");
 	for(var i=0; i<document.roles.chk_feature.length; i++)
  	{  
	           if(role == 'select')
				{
				  alert("Please Select Role");
				  return false;	
				}
   			if(document.roles.chk_feature[i].checked)
     		 {
       			 var f = document.roles.chk_feature[i].value;
				
				var txtBox1 = $("#txt_link"+i).val();
				var txtBox2 = $("#txt_location"+i).val();
				var txtBox3 = $("#txt_parent"+i).val();
				var txtBox4 = $("#txt_priority"+i).val();
				
				links.push(txtBox1);
				loc.push(txtBox2);
				parent.push(txtBox3);
				priority.push(txtBox4);
				
				feature.push(f);
     		 }
   	}
	
	
	
	  
		
	$.post('../controller/addroles.php', {role:role, 'feature[]':feature, 'links[]':links, 'loc[]':loc, 'parent[]':parent, 'priority[]':priority}, function(data){
				$('#error').text(data);
});
}


function updateroles(){
	
	var role = $("#txt_role").val();
	var feature = new Array();
	
	var links = new Array();
	var loc = new Array();
	var parent = new Array();
	var priority = new Array();
	
 	for(var i=0; i<document.roles.chk_feature.length; i++)
  	{
   			if(document.roles.chk_feature[i].checked)
     		 {
       			 var f = document.roles.chk_feature[i].value;
				 
				var txtBox1 = $("#txt_link"+i).val();
				var txtBox2 = $("#txt_location"+i).val();
				var txtBox3 = $("#txt_parent"+i).val();
				var txtBox4 = $("#txt_priority"+i).val();
				
				links.push(txtBox1);
				loc.push(txtBox2);
				parent.push(txtBox3);
				priority.push(txtBox4);
				
				feature.push(f);
     		 }
   	}
	$.post('../controller/updateroles.php', {role:role, 'feature[]':feature, 'links[]':links, 'loc[]':loc, 'parent[]':parent, 'priority[]':priority}, function(data){
				$('#error').text(data);
});
}


function add_existing_stock(){

	   var date = $("#txt_date").val();
	   var cust_code = $("#txt_client_name").val();
	   var c_b_no = $("#txt_c_b_no").val();
	   var receiver = $("#txt_receiver_name").val();
	   
	   var sales_book_file_qty = $("#txt_sales_book_file_qty").val();
	   var sales_flat_file_qty = $("#txt_sales_flat_file_qty").val();
	   var sales_box_file_qty = $("#txt_sales_box_file_qty").val();
	   
	   var sales_book_file_period = $("#txt_sales_book_file_period").val();
	   var sales_flat_file_period = $("#txt_sales_flat_file_period").val();
	   var sales_box_file_period = $("#txt_sales_box_file_period").val();
	   
	   var sales_book_file_remark = $("#txt_sales_book_file_remark").val();
	   var sales_flat_file_remark = $("#txt_sales_flat_file_remark").val();
	   var sales_box_file_remark = $("#txt_sales_box_file_remark").val();
	  
	   var purchase_flat_file_qty = $("#txt_purchase_flat_file_qty").val();
	   var purchase_box_file_qty = $("#txt_purchase_box_file_qty").val();
	   
	   var purchase_flat_file_period = $("#txt_purchase_flat_file_period").val();
	   var purchase_box_file_period = $("#txt_purchase_box_file_period").val();
	   
	   var purchase_flat_file_remark = $("#txt_purchase_flat_file_remark").val();
	   var purchase_box_file_remark = $("#txt_purchase_box_file_remark").val();
	   
	   var bank_statment_folder_qty = $("#txt_bank_statment_folder_qty").val();
	   var bank_statment_pass_book_qty = $("#txt_bank_statment_pass_book_qty").val();
	   var bank_statment_flat_file_qty = $("#txt_bank_statment_flat_file_qty").val();
	   
	   var bank_statment_folder_period = $("#txt_bank_statment_folder_period").val();
	   var bank_statment_pass_book_period = $("#txt_bank_statment_pass_book_period").val();
	   var bank_statment_flat_file_period = $("#txt_bank_statment_flat_file_period").val();
	   
	   var bank_statment_folder_remark = $("#txt_bank_statment_folder_remark").val();
	   var bank_statment_pass_book_remark = $("#txt_bank_statment_pass_book_remark").val();
	   var bank_statment_flat_file_remark = $("#txt_bank_statment_flat_file_remark").val();
	   
	   var loan_statment_folder_qty = $("#txt_loan_statment_folder_qty").val();
	   var loan_statment_flat_file_qty = $("#txt_loan_statment_flat_file_qty").val();
	   
	   var loan_statment_folder_period = $("#txt_loan_statment_folder_period").val();
	   var loan_statment_flat_file_period = $("#txt_loan_statment_flat_file_period").val();
	   
	   var loan_statment_folder_remark = $("#txt_loan_statment_folder_remark").val();
	   var loan_statment_flat_file_remark = $("#txt_loan_statment_flat_file_remark").val();
	   
	   var expenses_flat_file_qty = $("#txt_expenses_flat_file_qty").val();
	   var expenses_box_file_qty = $("#txt_expenses_box_file_qty").val();
	   
	   var expenses_flat_file_period = $("#txt_expenses_flat_file_period").val();
	   var expenses_box_file_period = $("#txt_expenses_box_file_period").val();
	   
	   var expenses_flat_file_remark = $("#txt_expenses_flat_file_remark").val();
	   var expenses_box_file_remark = $("#txt_expenses_box_file_remark").val();
	   
	   var other_file_name1 = $("#txt_other_file_name1").val();
	   var other_file_qty1 = $("#txt_other_file_qty1").val();
	   
	   var other_file_period1 = $("#txt_other_file_period1").val();
	   var other_file_remark1 = $("#txt_other_file_remark1").val();
	   	   
	   var other_file_name2 = $("#txt_other_file_name2").val();
	   var other_file_qty2 = $("#txt_other_file_qty2").val();
	   
	   var other_file_period2 = $("#txt_other_file_period2").val();
	   var other_file_remark2 = $("#txt_other_file_remark2").val();
	   
	   var other_file_name3 = $("#txt_other_file_name3").val();
	   var other_file_qty3 = $("#txt_other_file_qty3").val();
	   
	   var other_file_period3 = $("#txt_other_file_period3").val();
	   var other_file_remark3 = $("#txt_other_file_remark3").val();

	   
	   var total_qty = $("#txt_total_qty").val();
	   
	   var cupboard_location = $("#txt_cupboard_location").val();
	   
	
		 
$.post('../controller/add_existing_stock.php', {date:date, cust_code:cust_code, c_b_no:c_b_no, receiver:receiver, sales_book_file_qty:sales_book_file_qty, sales_flat_file_qty:sales_flat_file_qty, sales_box_file_qty:sales_box_file_qty,purchase_flat_file_qty:purchase_flat_file_qty,purchase_box_file_qty:purchase_box_file_qty,bank_statment_folder_qty:bank_statment_folder_qty,bank_statment_pass_book_qty:bank_statment_pass_book_qty, bank_statment_flat_file_qty:bank_statment_flat_file_qty, loan_statment_folder_qty:loan_statment_folder_qty, loan_statment_flat_file_qty:loan_statment_flat_file_qty, expenses_flat_file_qty:expenses_flat_file_qty,expenses_box_file_qty:expenses_box_file_qty,other_file_name1:other_file_name1,other_file_qty1:other_file_qty1,other_file_name2:other_file_name2, other_file_qty2:other_file_qty2, other_file_name3:other_file_name3, other_file_qty3:other_file_qty3, total_qty:total_qty, cupboard_location:cupboard_location, sales_book_file_period:sales_book_file_period, sales_flat_file_period:sales_flat_file_period, sales_box_file_period:sales_box_file_period, sales_book_file_remark:sales_book_file_remark, sales_flat_file_remark:sales_flat_file_remark, sales_box_file_remark:sales_box_file_remark, purchase_flat_file_period:purchase_flat_file_period, purchase_box_file_period:purchase_box_file_period, purchase_flat_file_remark:purchase_flat_file_remark, purchase_box_file_remark:purchase_box_file_remark, bank_statment_folder_period:bank_statment_folder_period, bank_statment_pass_book_period:bank_statment_pass_book_period, bank_statment_flat_file_period:bank_statment_flat_file_period, bank_statment_folder_remark:bank_statment_folder_remark, bank_statment_pass_book_remark:bank_statment_pass_book_remark, bank_statment_flat_file_remark:bank_statment_flat_file_remark, loan_statment_folder_period:loan_statment_folder_period, loan_statment_flat_file_period:loan_statment_flat_file_period, loan_statment_folder_remark:loan_statment_folder_remark, loan_statment_flat_file_remark:loan_statment_flat_file_remark, expenses_flat_file_period:expenses_flat_file_period, expenses_box_file_period:expenses_box_file_period, expenses_flat_file_remark:expenses_flat_file_remark, expenses_box_file_remark:expenses_box_file_remark, other_file_period1:other_file_period1, other_file_remark1:other_file_remark1, other_file_period2:other_file_period2, other_file_remark2:other_file_remark2, other_file_period3:other_file_period3, other_file_remark3:other_file_remark3}, function(data){
				$('#error_11').text(data);
});
}


var success = "Successfully done";
//here i call display function on display button click
$('#btn_create_courier').click(function(){
								
			create_courier();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_accept').click(function(){
			accept_courier();			   
});
var success = "Successfully done";
//here i call display function on display button click
$('#btn_approve').click(function(){
			approve_courier();			   
});
var success = "Successfully done";
//here i call display function on display button click
$('#btn_deliver').click(function(){
			deliver_courier();			   
});
var success = "Successfully done";
//here i call display function on display button click
$('#btn_authorize').click(function(){
			authorize_courier();			   
});
var success = "Successfully done";
//here i call display function on display button click
$('#btn_return').click(function(){
			return_courier();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_dispatch').click(function(){
			dispatch_courier();			   
});

function create_courier(){

var courier_code = $("#txt_courier_code").val();
var type = '';
 for (var i=0; i < document.frm_courier.rd_type.length; i++)
  		 {
   			if (document.frm_courier.rd_type[i].checked)
     		 {
       			 type = document.frm_courier.rd_type[i].value;
     		 }
   		}

var customer_code = $("#cmb_customer_code").val();
var content_1 = $("#txt_content_1").val();
var content_2 = $("#txt_content_2").val();
var content_3 = $("#txt_content_3").val();
var content_4 = $("#txt_content_4").val();
var content_5 = $("#txt_content_5").val();
var remarks = $("#txt_remarks").val();
var courier_company_code = $("#cmb_courier_company_code").val();
var status = $("#txt_status").val();
var created_by = $("#txt_created_by").val();
var created_date = $("#txt_created_date").val();
var created_by_department = $("#txt_created_by_department").val();
var created_remarks = $("#txt_created_remarks").val();
var in_time = $("#txt_intime").val();


 var objA1 = document.getElementById('btn_create_courier');

var a = document.getElementById('txt_courier_code').value;
var b = document.getElementById('cmb_customer_code').value;
var c = document.getElementById('txt_content_1').value;

var d = document.getElementById('cmb_courier_company_code').value;

 if(a!='' && b!='Select' && c!='' && d!='select')
{
  objA1.disabled = true;

}


$.post('../controller/create_courier.php',{courier_code:courier_code,type:type,customer_code:customer_code,content_1:content_1,content_2:content_2,content_3:content_3,content_4:content_4,content_5:content_5,remarks:remarks,courier_company_code:courier_company_code,status:status,created_by:created_by,created_date:created_date,created_by_department:created_by_department,created_remarks:created_remarks,in_time:in_time}, function(data){
				$('#error').text(data);
				
});
}


function accept_courier(){
var courier_code = $("#txt_courier_code").val();
var accepted_on = $("#txt_accepted_on").val();
var accepted_by= $("#txt_accepted_by").val();
var accepted_remarks = $("#txt_accepted_remarks").val();

				
$.post('../controller/accept_courier.php', {courier_code:courier_code,accepted_on:accepted_on,accepted_by:accepted_by,accepted_remarks:accepted_remarks}, function(data){

				$('#error').text(data);
				
});
}

function approve_courier(){
var courier_code = $("#txt_courier_code").val();
var approved_ok = '';
 for (var i=0; i < document.frm_courier.rd_approved_ok.length; i++)
  		 {
   			if (document.frm_courier.rd_approved_ok[i].checked)
     		 {
       			 approved_ok = document.frm_courier.rd_approved_ok[i].value;
     		 }
   		}
var approved_date = $("#txt_approved_date").val();
var approved_by = $("#txt_approved_by").val();
var approved_remarks = $("#txt_approved_remarks").val();
	 
				
$.post('../controller/approve_courier.php', {courier_code:courier_code,approved_ok:approved_ok,approved_date:approved_date,approved_by:approved_by,approved_remarks:approved_remarks}, function(data){

				$('#error').text(data);
				
});
}

function deliver_courier(){
var courier_code = $("#txt_courier_code").val();
var delivered_code = $("#txt_delivered_code").val();
var delivered_date = $("#txt_delivered_date").val();
var delivered_remarks = $("#txt_delivered_remarks").val();
var delivery_acknowledged_by = $("#txt_delivery_acknowledged_by").val();
				
$.post('../controller/deliver_courier.php', {courier_code:courier_code,delivered_code:delivered_code,delivered_date:delivered_date,delivered_remarks:delivered_remarks,delivery_acknowledged_by:delivery_acknowledged_by}, function(data){

				$('#error').text(data);
				
});
}

function authorize_courier(){
var courier_code = $("#txt_courier_code").val();
var authorized_date = $("#txt_authorized_date").val();
var authorized_by = $("#txt_authorized_by").val();
var authorized_remarks = $("#txt_authorized_remarks").val();

	 
				
$.post('../controller/authorize_courier.php', {courier_code:courier_code,authorized_date:authorized_date,authorized_by:authorized_by,authorized_remarks:authorized_remarks}, function(data){

				$('#error').text(data);
				
});
}

function return_courier(){
var courier_code = $("#txt_courier_code").val();
var returned_date = $("#txt_returned_date").val();
var return_accepted_by = $("#txt_return_accepted_by").val();
var returned_reason = $("#txt_returned_reason").val();
var returned_remarks = $("#txt_returned_remarks").val();

	 
				
$.post('../controller/return_courier.php', {courier_code:courier_code,returned_date:returned_date,return_accepted_by:return_accepted_by,returned_reason:returned_reason,returned_remarks:returned_remarks}, function(data){

				$('#error').text(data);
				
});
}


function dispatch_courier(){
var courier_code = $("#txt_courier_code").val();
var dispatched_on = $("#txt_dispatched_on").val();
var dispatched_by = $("#txt_dispatched_by_no").val();
var dispatch_to_person = $("#txt_dispatch_to_person").val();
var contact_no = $("#txt_contact_no").val();
var out_time = $("#txt_outtime").val();

	 
				
$.post('../controller/dispatch_courier.php', {courier_code:courier_code,dispatched_on:dispatched_on,dispatched_by:dispatched_by,dispatch_to_person:dispatch_to_person,contact_no:contact_no,out_time:out_time}, function(data){

				$('#error').text(data);
				
});
}

//code for memo

function create_memo(){

var memo_code = $("#txt_memo_code").val();
var priority = '';
 for (var i=0; i < document.frm_memo.rd_priority.length; i++)
  		 {
   			if (document.frm_memo.rd_priority[i].checked)
     		 {
       			 priority = document.frm_memo.rd_priority[i].value;
     		 }
   		}
var issued_to = $("#cmb_issued_to").val();
var content_1 = $("#txt_content_1").val();
var content_2 = $("#txt_content_2").val();
var content_3 = $("#txt_content_3").val();
var content_4 = $("#txt_content_4").val();
var content_5 = $("#txt_content_5").val();
var content_6 = $("#txt_content_6").val();
var content_7 = $("#txt_content_7").val();
var content_8 = $("#txt_content_8").val();
var content_9 = $("#txt_content_9").val();
var content_10 = $("#txt_content_10").val();

var remarks = $("#txt_remarks").val();

var status = $("#txt_status").val();
var created_by = $("#txt_created_by").val();
var issued_date = $("#txt_issued_date").val();
var created_by_department = $("#txt_created_by_department").val();
var created_remarks = $("#txt_created_remarks").val();
var issued_time = $("#txt_issued_time").val();
var client_code = $("#cmb_client_code").val();
var subject = $("#txt_subject").val();
var cc_1 = $("#cmb_cc_1").val();
if (cc_1=='Select')
{	cc_1='';	}
var cc_2 = $("#cmb_cc_2").val();
if (cc_2=='Select')
{	cc_2='';	}
var cc_3 = $("#cmb_cc_3").val();
if (cc_3=='Select')
{	cc_3='';	}




var objA1 = document.getElementById('btn_create_memo');

var a = document.getElementById('txt_memo_code').value;
var b = document.getElementById('cmb_issued_to').value;
var c = document.getElementById('txt_content_1').value;
var d = document.getElementById('cmb_client_code').value;

 if(a!='' && b!='Select' && c!='' && d!='')
{
  objA1.disabled = true;
}


$.post('../controller/create_memo.php',{memo_code:memo_code,priority:priority,issued_to:issued_to,content_1:content_1,content_2:content_2,content_3:content_3,content_4:content_4,content_5:content_5,content_6:content_6,content_7:content_7,content_8:content_8,content_9:content_9,content_10:content_10,remarks:remarks,status:status,created_by:created_by,issued_date:issued_date,created_by_department:created_by_department,created_remarks:created_remarks,issued_time:issued_time,client_code:client_code,subject:subject,cc_1:cc_1,cc_2:cc_2,cc_3:cc_3}, function(data){
				$('#error').text(data);
				
});

}

var success = "Successfully done";
//here i call display function on display button click
$('#btn_memo_update').click(function(){
			memo_update();			   
});

function memo_update(){
var memo_code = $("#txt_memo_code").val();
var content1 = $("#txt_content_1").val();
var content2 = $("#txt_content_2").val();
var content3 = $("#txt_content_3").val();
var content4 = $("#txt_content_4").val();
var content5 = $("#txt_content_5").val();
var content6 = $("#txt_content_6").val();
var content7 = $("#txt_content_7").val();
var content8 = $("#txt_content_8").val();
var content9 = $("#txt_content_9").val();
var content10 = $("#txt_content_10").val();
var remarks = $("#txt_remarks").val();
$.post('../controller/memo_update.php', {memo_code:memo_code,content1:content1,content2:content2,content3:content3,content4:content4,content5:content5,content6:content6,content7:content7,content8:content8,content9:content9,content10:content10,remarks:remarks}, function(data){

				$('#error').text(data);
});
}

var success = "Successfully done";
//here i call display function on display button click
$('#btn_memo_complete').click(function(){
			complete_memo();			   
});

function complete_memo(){
	    var rejected_remarks_new = $("#txt_rejected_remarks_new").val();
	if (rejected_remarks_new!='')
    {	
	alert("You have entered remark for Rejection, If you want to complete please remove the Rejection remark");
	return(false);
	}

var memo_code = $("#txt_memo_code").val();
var completed_by= $("#txt_completed_by").val();
var completed_date = $("#txt_completed_date").val();
var completed_remarks = $("#txt_completed_remarks").val();
$.post('../controller/complete_memo.php', {memo_code:memo_code,completed_by:completed_by,completed_date:completed_date,completed_remarks:completed_remarks}, function(data){

				$('#error').text(data);
});
}

function approve_memo(){
    var rejected_remarks_new = $("#txt_rejected_remarks_new").val();
	if (rejected_remarks_new!='')
    {	
	alert("You have entered remark for Rejection, If you want to approve please remove the Rejection remark");	
	return(false);
	}

var memo_code = $("#txt_memo_code").val();
var approved_by= $("#txt_approved_by").val();
var approved_date = $("#txt_approved_date").val();
var approved_remarks = $("#txt_approved_remarks").val();
$.post('../controller/approve_memo.php', {memo_code:memo_code,approved_by:approved_by,approved_date:approved_date,approved_remarks:approved_remarks}, function(data){

				$('#error').text(data);
});
}


var success = "Successfully done";
//here i call display function on display button click
$('#btn_memo_authorize').click(function(){
			authorize_memo();			   
});

function authorize_memo(){

    var rejected_remarks_new = $("#txt_rejected_remarks_new").val();
	if (rejected_remarks_new!='')
    {	
	alert("You have entered remark for Rejection, If you want to authorize please remove the Rejection remark");	
	return(false);
	}
	var memo_code = $("#txt_memo_code").val();
	var authorized_by= $("#txt_authorized_by").val();
	var authorized_date = $("#txt_authorized_date").val();
	var authorized_remarks = $("#txt_authorized_remarks").val();
	$.post('../controller/authorize_memo.php', {memo_code:memo_code,authorized_by:authorized_by,authorized_date:authorized_date,authorized_remarks:authorized_remarks}, function(data){
	
				$('#error').text(data);
	});
}

var success = "Successfully done";
//here i call display function on display button click
$('#btn_memo_task_done').click(function(){
			task_done_memo();

});

function task_done_memo(){

var memo_code = $("#txt_memo_code").val();
var task_done_by= $("#txt_task_done_by").val();
var task_done_date = $("#txt_task_done_date").val();
var task_done_remarks = $("#txt_task_done_remarks").val();
$.post('../controller/task_done_memo.php', {memo_code:memo_code,task_done_by:task_done_by,task_done_date:task_done_date,task_done_remarks:task_done_remarks}, function(data){

				$('#error').text(data);
});
}

//end of memo


function add_gift_deed(){

       var gd_no = $("#txt_gd_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var date = $("#txt_date").val();
	   var name_of_the_person_giving_gift = $("#txt_name_of_the_person_giving_gift").val();
	   var name_of_beneficiaries = $("#txt_name_of_beneficiaries").val();
	   var age_of_person = $("#txt_age_of_person").val();
	   var residential_address = $("#txt_residential_address").val();
	   var reason_for_gift = $("#txt_reason_for_gift").val();
	   var relation_with_person = $("#txt_relation_with_person").val();
	   var status = $("#cmb_status").val();
	  
		  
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
		
 
   
$.post('../controller/add_gift_deed.php', {gd_no:gd_no, token_no:token_no, date:date, name_of_the_person_giving_gift:name_of_the_person_giving_gift, name_of_beneficiaries:name_of_beneficiaries, age_of_person:age_of_person, residential_address:residential_address, reason_for_gift:reason_for_gift, relation_with_person:relation_with_person, ownership_and_possession:ownership_and_possession, stamp_paper:stamp_paper, witness:witness, witness1:witness1, gift_registered:gift_registered, estimated_charges:estimated_charges,bill_no:bill_no, bill_date:bill_date, amount:amount, prepared_by:prepared_by, work_done_by:work_done_by, approved_by:approved_by, status:status}, function(data){
				$('#error').text(data);
});
}


function update_gift_deed(){

       var gd_no = $("#txt_gd_no").val();
	   var token_no = $("#cmb_token_no").val();
	   var date = $("#txt_date").val();
	   var name_of_the_person_giving_gift = $("#txt_name_of_the_person_giving_gift").val();
	   var name_of_beneficiaries = $("#txt_name_of_beneficiaries").val();
	   var age_of_person = $("#txt_age_of_person").val();
	   var residential_address = $("#txt_residential_address").val();
	   var reason_for_gift = $("#txt_reason_for_gift").val();
	   var relation_with_person = $("#txt_relation_with_person").val();
	   var status = $("#cmb_status").val();
	  
	  if(status == 'Complete')
	  {
		  document.getElementById("btn_complete_work").disabled=false;
		  document.getElementById("btn_update_gift_deed").disabled=true;
	  }
	  else
	  {
		  document.getElementById("btn_complete_work").disabled=true;
		  document.getElementById("btn_update_gift_deed").disabled=false;
	  }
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
		
 
   
$.post('../controller/update_gift_deed.php', {gd_no:gd_no, token_no:token_no, date:date, name_of_the_person_giving_gift:name_of_the_person_giving_gift, name_of_beneficiaries:name_of_beneficiaries, age_of_person:age_of_person, residential_address:residential_address, reason_for_gift:reason_for_gift, relation_with_person:relation_with_person, ownership_and_possession:ownership_and_possession, stamp_paper:stamp_paper, witness:witness, witness1:witness1, gift_registered:gift_registered, estimated_charges:estimated_charges,bill_no:bill_no, bill_date:bill_date, amount:amount, prepared_by:prepared_by, work_done_by:work_done_by, approved_by:approved_by, status:status}, function(data){
				$('#error').text(data);
});
}


//Insert info
function addinfo(){

       var code = $("#txt_comp_code").val();
	   var name = $("#txt_comp_name").val();
	   var address1 = $("#txt_comp_address1").val();
	   var address2 = $("#txt_comp_address2").val();
	   var address3 = $("#txt_comp_address3").val();
	   var address4 = $("#txt_comp_address4").val();
	   var city = $("#txt_city").val();
	   var pin_code = $("#txt_pin_code").val();
	   var state = $("#txt_state").val();
	   var country = $("#txt_country").val();
	   var phone_number = $("#txt_phone_number").val();
	   var landline = $("#txt_landline").val();
	   var email = $("#txt_email").val();
	   var alternate_email = $("#txt_email1").val();
	   var person_name = $("#txt_person_name").val();
	   var contact_no = $("#txt_contact_no").val();
   	   var vendor_caterory = $("#txt_vendor_category").val();
   	   var status = $("#cmb_status").val();	   
	  
		 
$.post('../controller/addinfo.php', {code:code,name:name, address1:address1, address2:address2, address3:address3, address4:address4, city:city, pin_code:pin_code, state:state, country:country, phone_number:phone_number, landline:landline, email:email, alternate_email:alternate_email,person_name:person_name,contact_no:contact_no,vendor_caterory:vendor_caterory,status:status}, function(data){
				$('#error').text(data);
});
}


//Insert info
function updateinfo(){

       var code = $("#txt_comp_code").val();
	   var name = $("#txt_comp_name").val();
	   var address1 = $("#txt_comp_address1").val();
	   var address2 = $("#txt_comp_address2").val();
	   var address3 = $("#txt_comp_address3").val();
	   var address4 = $("#txt_comp_address4").val();
	   var city = $("#txt_city").val();
	   var pin_code = $("#txt_pin_code").val();
	   var state = $("#txt_state").val();
	   var country = $("#txt_country").val();
	   var phone_number = $("#txt_phone_number").val();
	   var landline = $("#txt_landline").val();
	   var email = $("#txt_email").val();
	   var alternate_email = $("#txt_email1").val();
	   var person_name = $("#txt_person_name").val();
	   var contact_no = $("#txt_contact_no").val();
   	   var vendor_caterory = $("#txt_vendor_category").val();
   	   var status = $("#cmb_status").val();	   
	   
	   
	  
		 
$.post('../controller/updateinfo.php', {code:code,name:name, address1:address1, address2:address2, address3:address3, address4:address4, city:city, pin_code:pin_code, state:state, country:country, phone_number:phone_number, landline:landline, email:email, alternate_email:alternate_email,person_name:person_name,contact_no:contact_no,vendor_caterory:vendor_caterory,status:status}, function(data){
				$('#error').text(data);
});
}
//update role



























function update_user(){
	
       
	   var user_name = $("#txt_username").val();
	   var password = $("#password").val();	 
	   var role =$("#txt_role").val();	
	   


$.post('../controller/update_user.php', {user_name:user_name,password:password,role:role}, function(data){
				$('#error').text(data);
});
}

var success = "Successfully done";
//here i call display function on display button click
$('#btn_memo_reject').click(function(){
			memo_reject();			   
});

function memo_reject(){
var memo_code = $("#txt_memo_code").val();
var rejected_remarks_old = $("#txt_rejected_remarks_old").val();
var rejected_remarks_new = $("#txt_rejected_remarks_new").val();
$.post('../controller/reject_memo.php', {memo_code:memo_code,rejected_remarks_old:rejected_remarks_old,rejected_remarks_new:rejected_remarks_new}, function(data){

				$('#error').text(data);
});
}

var success = "Successfully done";
//here i call display function on display button click
$('#btn_memo_seen').click(function(){
			memo_seen();			   
});

function memo_seen(){
var memo_code = $("#txt_memo_code").val();
var seen_by = $("#txt_seen_by").val();
var seen_date = $("#txt_seen_date").val();
var seen_remarks = $("#txt_seen_remarks").val();
$.post('../controller/seen_memo.php', {memo_code:memo_code,seen_by:seen_by,seen_date:seen_date,seen_remarks:seen_remarks}, function(data){

				$('#error').text(data);
});
}


//memo cc seen code

var success = "Successfully done";
//here i call display function on display button click
$('#btn_memo_seen_cc_1').click(function(){
			memo_seen_cc('1');			   
});
var success = "Successfully done";
//here i call display function on display button click
$('#btn_memo_seen_cc_2').click(function(){
			memo_seen_cc('2');			   
});
var success = "Successfully done";
//here i call display function on display button click
$('#btn_memo_seen_cc_3').click(function(){
			memo_seen_cc('3');			   
});


function memo_seen_cc(id){
var memo_code = $("#txt_memo_code").val();
var seen_date = $("#txt_seen_date").val();
var seen_remarks = $("#txt_seen_remarks").val();
$.post('../controller/seen_memo_cc.php', {memo_code:memo_code,seen_date:seen_date,seen_remarks:seen_remarks,id:id}, function(data){

				$('#error').text(data);
});
}

//end of memo cc seen code


/*/generic approve authorize code 15 jan 2013
var success = "Successfully done";
//here i call display function on display button click
$('#btn_generic_approve').click(function(){
			generic_approve();

});
*/

//generic approve authorize functions
function generic_hod()
{  

	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();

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




function courier_inward_add(){
var courier_code = $("#txt_courier_code").val();
var type = '';
 for (var i=0; i < document.frm_courier_inward_add.rd_type.length; i++)
  		 {
   			if (document.frm_courier_inward_add.rd_type[i].checked)
     		 {
       			 type = document.frm_courier_inward_add.rd_type[i].value;
     		 }
   		}

var customer_code = $("#cmb_customer_code").val();
var content_1 = $("#txt_content_1").val();
var content_2 = $("#txt_content_2").val();
var content_3 = $("#txt_content_3").val();
var content_4 = $("#txt_content_4").val();
var content_5 = $("#txt_content_5").val();
var remarks = $("#txt_remarks").val();
var courier_company_code = $("#cmb_courier_company_code").val();
var assigned_to = $("#cmb_assigned_to").val();
var status = $("#txt_status").val();
var in_time = $("#txt_intime").val();
var recieved_by = $("#txt_recieved_by").val();
var recieved_date = $("#txt_recieved_date").val();
var recieved_remarks = $("#txt_recieved_remarks").val();

 var objA1 = document.getElementById('btn_courier_inward_add');

var a = document.getElementById('cmb_customer_code').value;
var b = document.getElementById('txt_content_1').value;
var c = document.getElementById('cmb_courier_company_code').value;
var d = document.getElementById('cmb_assigned_to').value;
var e = document.getElementById('cmb_courier_company_code').value;

 if(a!='Select' && b!='' && c!='select' && d!='select' && e!='')
{
  objA1.disabled = true;

}


$.post('../controller/add_courier_inward.php',{courier_code:courier_code,type:type,customer_code:customer_code,content_1:content_1,content_2:content_2,content_3:content_3,content_4:content_4,content_5:content_5,remarks:remarks,courier_company_code:courier_company_code,assigned_to:assigned_to,status:status,in_time:in_time,recieved_by:recieved_by,recieved_date:recieved_date,recieved_remarks:recieved_remarks}, function(data){
				$('#error').text(data);
				
});
}



var success = "Successfully done";
//here i call display function on display button click
$('#btn_acknowledged').click(function(){
			acknowledged_inward_courier();			   
});

function acknowledged_inward_courier(){
	
var courier_code = $("#txt_courier_code").val();
var acknowledged_by= $("#txt_acknowledged_by").val();
var acknowledged_date = $("#txt_acknowledged_date").val();
var acknowledged_remarks = $("#txt_acknowledged_remarks1").val();
$.post('../controller/acknowledged_inward_courier.php', {courier_code:courier_code,acknowledged_by:acknowledged_by,acknowledged_date:acknowledged_date,acknowledged_remarks:acknowledged_remarks}, function(data){
				$('#error').text(data);
});
}



var success = "Successfully done";
//here i call display function on display button click
$('#btn_approve_courier_inward').click(function(){
			approve_inward_courier();			   
});

function approve_inward_courier(){
	
var courier_code = $("#txt_courier_code").val();
var approved_by= $("#txt_approved_by").val();
var approved_date = $("#txt_approved_date").val();
var approved_remarks = $("#txt_approved_remarks").val();


$.post('../controller/approve_inward_courier.php', {courier_code:courier_code,approved_by:approved_by,approved_date:approved_date,approved_remarks:approved_remarks}, function(data){
				$('#error').text(data);
});

}



var success = "Successfully done";
//here i call display function on display button click
$('#btn_authorize_courier_inward').click(function(){
			authorize_inward_courier();

});

function authorize_inward_courier(){

var courier_code = $("#txt_courier_code").val();
var authorized_date= $("#txt_authorized_date").val();
var authorized_by = $("#txt_authorized_by").val();
var authorized_remarks = $("#txt_authorized_remarks").val();
$.post('../controller/authorize_inward_courier.php', {courier_code:courier_code,authorized_date:authorized_date,authorized_by:authorized_by,authorized_remarks:authorized_remarks}, function(data){
				$('#error').text(data);
});
}




/////////////////////////////////////////////////////////////////////Timesheet////////////////////////////////
function daily_timesheet(){

       var emp_id = $("#txt_emp_id").val();
	   var date = $("#txt_date").val();
	   var total_time_reqd = $("#txt_total_time_reqd").val();
	   var date = $("#txt_day").val();
	 
	   
	   var client_id = $("#txt_client_name").val();
	   var dept_id = $("#txt_dept").val();
	   var task_id = $("#txt_task").val();
	   var start_time = $("#txt_start_time").val();
	   var year = $("#txt_year").val();
	   var priod = $("#txt_priod").val();
	   var remark = $("#txt_remark").val();
	   

	   
	   if(client_id=='select')
	   {
		alert("Select Client Name");
		return false;
	   }
	   if(dept_id=='select')
	   {
		alert("Select Department");
		return false;
	   }
	   
	    if(task_id=='select')
	   {
		alert("Select Task");
		return false;
	   }
	   
var objA1 = document.getElementById('btn_add_daily_timesheet');
var objA2 = document.getElementById('btn_add_new');
var objA3 = document.getElementById('refresh');

var a = document.getElementById('txt_client_name').value;

var b = document.getElementById('txt_dept').value;
var c = document.getElementById('txt_task').value;
var d = document.getElementById('txt_start_time').value;

 if(a!='select' && b!='select' && c!='select' && d!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
  objA3.disabled = false;
 
  
}
else
{  objA1.disabled = false;
  objA2.disabled = true;
  objA3.disabled = true;
  
	 return false;
}


	   var end_time = $("#txt_end_time").val();
	   var elapsed_time = $("#txt_elapsed_time").val();
      
$.post('../controller/daily_timesheet.php',{emp_id:emp_id, date:date, client_id:client_id,dept_id:dept_id, task_id:task_id, start_time:start_time, end_time:end_time, elapsed_time:elapsed_time,year:year,priod:priod,remark:remark}, function(data){
				$('#error').text(data);
});
}

function daily_timesheet_complete(){
 
       var timesheet_id = $("#txt_timesheet_id").val();
	   var timesheet_line_no = $("#txt_timesheet_line_no").val();
	   var start_time = $("#txt_start_time1").val();
	   var end_time = $("#txt_end_time1").val();
	   var remark = $("#txt_completed_remark").val();
      var objA1 = document.getElementById('btn_timesheet_complete');

var a = document.getElementById('txt_start_time').value;
var b = document.getElementById('txt_end_time1').value;

 if(a!='' && b!='')
{
  objA1.disabled = true;
 
  
}
else
{  
alert("Start Time or End Time can not be left blank");
objA1.disabled = false;
  
	 return false;
}

	   
$.post('../controller/daily_timesheet_complete.php',{timesheet_id:timesheet_id, timesheet_line_no:timesheet_line_no, end_time:end_time,start_time:start_time, remark:remark}, function(data){
				$('#error1').text(data);
});
}


function complete_whole_timesheet(){


       var con = confirm("Once timesheet is completed, Can not be updated again, Do you want to Complete Timesheet??");
	   if(con == false)
	   {
		 return false;   
	   }
	   
	   var c_r = document.getElementById("txt_correction_remark");
	   if(c_r.disabled = true)
	   {
		    c_r.disabled = false;  
	   }
	   
	   var correction_remark = $("#txt_correction_remark1").val();
	   
	   if(correction_remark == '')
	   {
		   alert("Please fill up the remark at the end of Timesheet");   
		   return false;
	   }
	   
       var emp_id = $("#txt_emp_id").val();
	   var date = $("#txt_date").val();
	   var logged_in_time = $("#txt_logged_in_time1").val();
	   var expected_time = $("#txt_time_till_now1").val();
	   var timesheet_hrs = $("#txt_timesheet_hrs1").val();
	   
      
$.post('../controller/complete_whole_timesheet.php',{emp_id:emp_id, date:date, logged_in_time:logged_in_time, expected_time:expected_time, timesheet_hrs:timesheet_hrs, correction_remark:correction_remark}, function(data){
				$('#error').text(data);
});
}

///////////////////////////////////////////////////////////////////////////
//Timeshhet Approve.
////////////////////////////////////////////////////

function update_daily_timesheet(){

	   var timesheet_id = $("#txt_timesheet_id").val();
       var emp_id = $("#txt_emp_id").val();
	    var table_name = $("#table_name").val();
	   validateform(table_name);
	   var total_appr_time = $("#txt_total_approved_hrs").val();
	   var total_variance = $("#txt_total_variance").val();
	 
	 
	  
	   
	  
	  // return false;
	   
	   var client_id = new Array();
	   var dept_id = new Array();
	   var task_id = new Array();
	   var actual_time = new Array();
	   var app_hrs = new Array();
	   var variance = new Array();
	   var remark = new Array();
	   var sr_no = new Array();
	   var appremark = new Array();
	  
	  	   var table = document.getElementById(table_name);
           var rowCount = table.rows.length;
		 

       for(var i=0; i<rowCount; i++) 
	   {
		        var row = table.rows[i];
		   
			  //	var cmb1 = row.cells[1].childNodes[0].value;
			    var txt1 = row.cells[0].childNodes[0].value;
                var cmb2 = row.cells[1].childNodes[0].value;
				var cmb3 = row.cells[2].childNodes[0].value;
                var txtBox1 = row.cells[3].childNodes[0].value;
				var txtBox2 = row.cells[7].childNodes[0].value;
				var txtBox3 = row.cells[8].childNodes[0].value;
				var txtBox4 = row.cells[9].childNodes[0].value;
				var txtBox5 = row.cells[10].childNodes[0].value;
				var txtBox6 = row.cells[11].childNodes[0].value;
				
				
	
				
				
			     // client_id.push(cmb1);
				  sr_no.push(txt1);
				  client_id.push(cmb2);
				  dept_id.push(cmb3);
				  task_id.push(txtBox1);
				  actual_time.push(txtBox2);
				  app_hrs.push(txtBox3);
				  variance.push(txtBox4);
				  remark.push(txtBox5);
				  appremark.push(txtBox6);
			
		}
	  

$.post('../controller/update_daily_timesheet.php',{timesheet_id:timesheet_id, emp_id:emp_id,total_appr_time:total_appr_time,'client_id[]':client_id, 'dept_id[]':dept_id,'task_id[]':task_id, 'actual_time[]':actual_time, 'app_hrs[]':app_hrs, 'variance[]':variance, 'remark[]':remark, 'sr_no[]':sr_no, 'appremark[]':appremark, 'total_variance':total_variance}, function(data){
				$('#error').text(data);
});
}


///////////////////////////////////////////////////////////////////////////Timeshhet Authorise.////////////////////////////////////////////////////
function authorise_daily_timesheet(){
	


	   var timesheet_id = $("#txt_timesheet_id").val();
       var emp_id = $("#txt_emp_id").val();
	   var total_auth_time = $("#txt_total_authorized_hrs").val();
	   var total_variance = $("#txt_total_variance").val();
	 
	 validateform1('dataTable_for_admin_auth');
	 
	   var client_id = new Array();
	   var dept_id = new Array();
	   var task_id = new Array();
	   var actual_time = new Array();
	   var app_hrs = new Array();
	   var auth_hrs = new Array();
	   var auth_variance = new Array();
	   var remark = new Array();
	   var sr_no = new Array();
	  
	  
	  	   var table = document.getElementById('dataTable_for_admin_auth');
           var rowCount = table.rows.length;

       for(var i=0; i<rowCount; i++) 
	   {
		   var row = table.rows[i];
		   
			  //	var cmb1 = row.cells[1].childNodes[0].value;
			    var txt1 = row.cells[0].childNodes[0].value;
                var cmb2 = row.cells[1].childNodes[0].value;
				var cmb3 = row.cells[2].childNodes[0].value;
                var txtBox1 = row.cells[3].childNodes[0].value;
				var txtBox2 = row.cells[7].childNodes[0].value;
				var txtBox3 = row.cells[8].childNodes[0].value;
				var txtBox4 = row.cells[9].childNodes[0].value;
				var txtBox5 = row.cells[10].childNodes[0].value;
				var txtBox6 = row.cells[13].childNodes[0].value;
				
				
				
			     // client_id.push(cmb1);

				  sr_no.push(txt1); 
				  client_id.push(cmb2);
				  dept_id.push(cmb3);
				  task_id.push(txtBox1);
				  actual_time.push(txtBox2);
				  app_hrs.push(txtBox3);
				  auth_hrs.push(txtBox4);
				  auth_variance.push(txtBox5);
				  remark.push(txtBox6);
			
		}
	  

$.post('../controller/authorise_daily_timesheet.php',{timesheet_id:timesheet_id, emp_id:emp_id,total_auth_time:total_auth_time,'client_id[]':client_id, 'dept_id[]':dept_id,'task_id[]':task_id, 'actual_time[]':actual_time, 'app_hrs[]':app_hrs,'auth_hrs[]':auth_hrs, 'auth_variance[]':auth_variance, 'remark[]':remark, 'sr_no[]':sr_no, 'total_variance':total_variance}, function(data){
				$('#error').text(data);
});
}



//5 march 2013 process, template , task
function add_process(){
 
	   var sr_no=new Array();
	   var process_name = new Array();
	   var desc = new Array();
       var btn_process = document.getElementById("btn_add_process");
	   
            var table = document.getElementById('dataTable');
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				var txtBox3 = row.cells[2].childNodes[0].value;
				if(txtBox3 == '')
				{
				  btn_process.disabled = false;
				  alert("Please Enter Process");
				  return false;	
				}
				else
				{
				  	btn_process.disabled = true;
				}
				}
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				
				
				for(var s=0;s<process_name.length;s++)
				 {
				   	if(process_name[s] == txtBox2)
					{
					 alert("Duplicate Process Entries for "+txtBox2);
 					 btn_process.disabled = false;
					 return false;
					}
				 }
				 
				sr_no.push(txtBox1);
				process_name.push(txtBox2);
				desc.push(txtBox3);
				}
	
		
$.post('../controller/add_process.php', { 'sr_no[]':sr_no, 'process_name[]':process_name, 'desc[]':desc}, function(data){
				$('#error').text(data);
});
}


function update_process(){
	   
	   var process_id=new Array();
	   var process_name = new Array();
	   var desc = new Array();
	

	   var table = document.getElementById('dataTable');
       var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
				var txtBox1 = row.cells[1].childNodes[0].value;
                var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				
				
				for(var s=0;s<process_name.length;s++)
				 {
				   	if(process_name[s] == txtBox2)
					{
					 alert("Duplicate Process Entries for "+txtBox2);
					 return false;
					}
				 }
				 
			      process_id.push(txtBox1);
				  process_name.push(txtBox2);
				  desc.push(txtBox3);
				 
				}
		
$.post('../controller/update_process.php', { 'process_id[]':process_id, 'process_name[]':process_name,'desc[]':desc}, function(data){
				$('#error').text(data);
});
}


function add_template(){

  
   
	   var sr_no=new Array();
	   var templ_name = new Array();
	   var desc = new Array();
       var btn_template = document.getElementById("btn_add_template");
	   
            var table = document.getElementById('dataTable');
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				var txtBox3 = row.cells[2].childNodes[0].value;
				if(txtBox3 == '')
				{
				  btn_template.disabled = false;
				  alert("Please Enter Template Name");
				  return false;	
				}
				else
				{
				  	btn_template.disabled = true;
				}
				}
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				
				
				for(var s=0;s<templ_name.length;s++)
				 {
				   	if(templ_name[s] == txtBox2)
					{
					 alert("Duplicate Template Entries for "+txtBox2);
 					 btn_template.disabled = false;
					 return false;
					}
				 }
				 
				sr_no.push(txtBox1);
				templ_name.push(txtBox2);
				desc.push(txtBox3);
				}
	
		
$.post('../controller/add_template.php', { 'sr_no[]':sr_no, 'templ_name[]':templ_name, 'desc[]':desc}, function(data){
				$('#error').text(data);
});
}



function update_template(){
	 
	   var templ_id=new Array();
	   var templ_name = new Array();
	   var desc = new Array();
	

	   var table = document.getElementById('dataTable');
       var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
				var txtBox1 = row.cells[1].childNodes[0].value;
                var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				
				
				for(var s=0;s<templ_name.length;s++)
				 {
				   	if(templ_name[s] == txtBox2)
					{
					 alert("Duplicate Template Entries for "+txtBox2);
					 return false;
					}
				 }
				 
			      templ_id.push(txtBox1);
				  templ_name.push(txtBox2);
				  desc.push(txtBox3);
				 
				}
		
$.post('../controller/update_template.php', { 'templ_id[]':templ_id, 'templ_name[]':templ_name,'desc[]':desc}, function(data){
				$('#error').text(data);
});
}

var success = "Successfully done";
//here i call display function on display button click
$('#btn_add_task').click(function(){
		add_task();			   
});

function validate_task()
    {
	  var a = document.getElementById("txt_input_type").value;
	  var b = document.getElementById("txt_target_end_date").value;
	  var c = document.getElementById("txt_assigned_to").value;
	  var d = document.getElementById("txt_input_id").value;
	  
	  
	  var btn = document.getElementById("btn_add_task");
		
	  if(a!='' && b!='' && c!='select' && d!='' )
	  { 
	    btn.disabled = true;
	  }
	  else
	  {
	    btn.disabled = false;
	  }
	}

function add_task(){
       var task_id = $("#txt_task_id").val();
	   var input_type = $("#txt_input_type").val();
	   var input_id = $("#txt_input_id").val();
	   var year = $("#txt_year").val();
	   var task_desc = $("#task_desc").val();
	   var task_remark = $("#txt_task_remark").val();
	   var target_end_date = $("#txt_target_end_date").val();
	   var actual_end_date = $("#txt_actual_end_date").val();
	   var start_date = $("#txt_start_date").val();	
	   var assigned_to = $("#txt_assigned_to").val();	
	   var assigned_remark = $("#txt_assigned_remark").val();
	   var task_status = $("#txt_task_status").val();
	   var created_by = $("#txt_created_by").val();
	   var created_date = $("#txt_created_date").val();
	   var client_name = $("#cmb_client_name").val();
	   var task_id_from_tasks = $("#txt_task_id_form_tasks").val();
	   
	   //validation
	  var a = document.getElementById("txt_input_type").value;
	  var b = document.getElementById("txt_input_id").value;
	  var c = document.getElementById("txt_target_end_date").value;
	  var d = document.getElementById("txt_assigned_to").value;
		  
	  var btn = document.getElementById("btn_add_task");

if (Date.parse(start_date.trim()) > Date.parse(target_end_date.trim()))
{
	alert("Please check date range!\nStart Date cannot be greater than End Date!")
	return false;
}
	
	  if(a!='' && b!='' && c!='' && d!='select' )
	  { 
	    btn.disabled = true;
		document.getElementById('bt_create_task').style.display ='none' ;		 

	  }
	  else
	  {
	    btn.disabled = false;
	  }//end of validation	   
$.post('../controller/add_task.php',{task_id:task_id, input_type:input_type,input_id:input_id, year:year, task_desc:task_desc, task_remark:task_remark, target_end_date:target_end_date,actual_end_date:actual_end_date,start_date:start_date,assigned_to:assigned_to,assigned_remark:assigned_remark, task_status:task_status ,created_by:created_by ,created_date:created_date ,client_name:client_name,task_id_from_tasks:task_id_from_tasks}, function(data){
				$('#error').text(data);
});
}




function complete_token(){
	       var token_no = $("#cmb_token_no").val();
	   //var complete_status = $("#btn_complete_token").val();
	   document.getElementById('btn_complete_token').disabled = true;
       $.post('../controller/complete_token.php', {token_no:token_no}, function(data){
				$('#error').text(data);
});
}


function add_form_template(){
	
	//alert("template");

     //var dept_id = $("#txt_dept").val();
	 //var template_name = $("#txt_templ_no").val();
	  //validateform1();
	   
	   var form_id = new Array();
	   var form_name = new Array();
	   var department = new Array();
	   var templ_name = new Array();
	   var desc = new Array();
	   
	   var objA1 = document.getElementById('btn_add_form_template');
	   
	   var table = document.getElementById('dataTable');
       var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
				var txtBox1 = row.cells[1].childNodes[0].value;
                var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				var txtBox5 = row.cells[5].childNodes[0].value;
				
				for(var s=0;s<form_name.length;s++)
				 {
				   	if(form_name[s] == txtBox2)
					{
					 alert("Duplicate Form Entries");
					 objA1.disabled = false;
					 return false;
					}
				 }
				
			      form_id.push(txtBox1);
				  form_name.push(txtBox2);
				  department.push(txtBox3);
				  templ_name.push(txtBox4);
				  desc.push(txtBox5);
				  
				}
	

	
$.post('../controller/add_form_template.php',{'form_id[]':form_id,'form_name[]':form_name,'department[]':department,'templ_name[]':templ_name,'desc[]':desc}, function(data){
				$('#error').text(data);
});
}


function add_template_process(){

   
     //var dept_id = $("#txt_dept").val();
	 var template_name = $("#txt_templ_no").val();
	  //validateform1();
	   
	   var sr_no = new Array();
	   var process_name = new Array();
	   var remark = new Array();
	   
	   var objA1 = document.getElementById('btn_template_process');

	   var table = document.getElementById('dataTable');
       var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				var txtBox1 = row.cells[1].childNodes[0].value;
                var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				
				for(var s=0;s<process_name.length;s++)
				 {
				   	if(process_name[s] == txtBox2)
					{
					 alert("Duplicate Process Entries");
					 objA1.disabled = false;
					 return false;
					}
				 }
				
			      sr_no.push(txtBox1);
				  process_name.push(txtBox2);
				  remark.push(txtBox3);
				}
	

	
$.post('../controller/add_template_process.php',{template_name:template_name,'sr_no[]':sr_no,'process_name[]':process_name,'remark[]':remark}, function(data){
				$('#error').text(data);
});
}


////////////////////////////////////////////////////////////////////////Update Template Process///////////////////////////////////////////////////////////////////

function update_template_process(){

   
     //var dept_id = $("#txt_dept").val();
	 var template_name = $("#txt_templ_no").val();
	  //validateform1();
	  
	   var sr_no = new Array();
	   var process_name = new Array();
	   var remark = new Array();
	   
	   var objA1 = document.getElementById('btn_update_template_process');

	   var table = document.getElementById('dataTable');
       var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				var txtBox1 = row.cells[1].childNodes[0].value;
                var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;
				
				for(var s=0;s<process_name.length;s++)
				 {
				   	if(process_name[s] == txtBox2)
					{
					 alert("Duplicate Process Entries");
					 objA1.disabled = false;
					 return false;
					}
				 }
				
			      sr_no.push(txtBox1);
				  process_name.push(txtBox2);
				  remark.push(txtBox3);
				}
	alert(process_name);

	
$.post('../controller/update_template_process.php',{template_name:template_name,'sr_no[]':sr_no,'process_name[]':process_name,'remark[]':remark}, function(data){
				$('#error').text(data);
});
}



function cancel_task(){
	    var task_id = $("#txt_task_id").val();
	    var cancel_remarks = $("#txt_cancel_remarks").val();
	   //var complete_status = $("#btn_complete_token").val();
       $.post('../controller/cancel_task.php', {task_id:task_id,cancel_remarks:cancel_remarks}, function(data){
				$('#error').text(data);
});
}

function complete_task_manually(){
	    var task_id = $("#txt_task_id").val();

       $.post('../controller/complete_task_manually.php', {task_id:task_id}, function(data){
				$('#error').text(data);
});
}

////////////////////////////////////////////////schedular////////////////////////////////////////////////
var success = "Successfully done";
//here i call display function on display button click
$('#btn_add_schedule').click(function(){
			add_schedule();			   
});

//////////add_schedule///////////////////////////////

function add_schedule()
{
		var schedule_id = $("#txt_schedule_id").val();
		var work_id = $("#cmb_work_id").val();
		var schedule_name = $("#txt_schedule_name").val();
		var schedule_date = $("#txt_schedule_date").val();
		var schedule_year_from = $("#txt_schedule_year_from").val();
		var schedule_year_to = $("#txt_schedule_year_to").val();
		var from_due_date = $("#txt_from_due_date").val();
		var to_due_date = $("#txt_to_due_date").val();
		var schedule_desc = $("#txt_schedule_desc").val();
		var schedule_remarks = $("#txt_schedule_remarks").val();
		var status = $("#txt_status").val();
		var type = $("#cmb_type").val();
		var created_by = $("#txt_created_by").val();
		var created_date = $("#txt_created_date").val();
		var created_remarks = $("#txt_created_remarks").val();
		
		
var a = document.getElementById('txt_schedule_name').value;
var b = document.getElementById('txt_schedule_date').value;
var c = document.getElementById('txt_schedule_year_from').value;
var d = document.getElementById('txt_schedule_year_to').value;
var e = document.getElementById('txt_from_due_date').value;
var f = document.getElementById('txt_to_due_date').value;

if (Date.parse(e.trim()) > Date.parse(f.trim()) || Date.parse(b.trim()) > Date.parse(e.trim()))
{
	alert("Please check date range!\nFrom Date cannot be greater than To Date!")
	return false;
}

var add = document.getElementById('btn_add_schedule');
	if(a!='' && b!='' && c!='' && d!='' && e!='' && f!='')
	{
      add.disabled = true;
	}
		
				
		$.post('../controller/add_schedule.php', {schedule_id:schedule_id,work_id:work_id, schedule_name:schedule_name, schedule_date:schedule_date, schedule_year_from:schedule_year_from, schedule_year_to:schedule_year_to, from_due_date:from_due_date, to_due_date:to_due_date, schedule_desc:schedule_desc, schedule_remarks:schedule_remarks, status:status, type:type, created_by:created_by, created_date:created_date,created_remarks:created_remarks}, function(data){
						$('#error').text(data);
		});
}


function schedule_update(){
		var schedule_id = $("#txt_schedule_id").val();
		var work_id = $("#cmb_work_id").val();
		var schedule_name = $("#txt_schedule_name").val();
		var schedule_date = $("#txt_schedule_date").val();
		var schedule_year_from = $("#txt_schedule_year_from").val();
		var from_due_date = $("#txt_from_due_date").val();
		var to_due_date = $("#txt_to_due_date").val();
		if (from_due_date > to_due_date)
		{
				alert("From Due Date can't be greater than To Due Date !!!");
				return (false);
		}
		var schedule_desc = $("#txt_schedule_desc").val();
		var schedule_remarks = $("#txt_schedule_remarks").val();
		var status = $("#txt_status").val();
		var type = $("#cmb_type").val();

		var created_by = $("#txt_created_by").val();
		var created_date = $("#txt_created_date").val();
		var created_remarks = $("#txt_created_remarks").val();
		
		$.post('../controller/update_schedule.php', {schedule_id:schedule_id, work_id:work_id, schedule_name:schedule_name,  schedule_date:schedule_date, schedule_year_from:schedule_year_from, from_due_date:from_due_date, to_due_date:to_due_date, schedule_desc:schedule_desc, schedule_remarks:schedule_remarks, status:status, type:type, created_by:created_by, created_date:created_date,created_remarks:created_remarks}, function(data){
						$('#error').text(data);
});
}


function execute_schedule()
{

		var schedule_id = $("#txt_schedule_id").val();

$.post('../controller/execute_schedule.php', {schedule_id:schedule_id}, function(data){
						$('#error').text(data);
		});
}

function assign_schedule_task()
{


	var seltask = new Array();
	
	var emp = $("#cmb_emp").val();
	var remarks = $("#txt_remarks").val();
	var target_end_date = $("#txt_target_end_date").val();
	
	for (var i = 0; i < right.options.length; i++)
	{
		if (right.options[i])
		{
			seltask.push(right.options[i].value);
		}
	}

	var btn = document.getElementById("btn_assign_task");
	var btn1 = document.getElementById("btn_add_new");
	btn1.disabled = true;
	if(seltask.length != 0)
	{
		btn.disabled = true;
		btn1.disabled = false;
	}
	else
	{
		alert("No Tasks Selected");
		btn.disabled = false;
		return false;
	}

$.post('../controller/assign_schedule_task.php', {'seltask[]':seltask,emp:emp,remarks:remarks,target_end_date:target_end_date}, function(data){
						$('#error').text(data);
		});
}

var success = "Successfully done";
//here i call display function on display button click
$('#btn_schedule_approve').click(function(){
			approve_schedule();			   
});

function approve_schedule()
{
	var schedule_id = $("#txt_schedule_id").val();
	var approved_by= $("#txt_approved_by").val();
	var approved_date = $("#txt_approved_date").val();
	var approved_remarks = $("#txt_approved_remarks").val();

	$.post('../controller/approve_schedule.php', {schedule_id:schedule_id,approved_by:approved_by,approved_date:approved_date,approved_remarks:approved_remarks}, function(data){

				$('#error').text(data);
});
}

var success = "Successfully done";
//here i call display function on display button click
$('#btn_schedule_authorize').click(function(){
			authorize_schedule();			   
});

function authorize_schedule()
{
	var schedule_id = $("#txt_schedule_id").val();
	var authorized_by= $("#txt_authorized_by").val();
	var authorized_date = $("#txt_authorized_date").val();
	var authorized_remarks = $("#txt_authorized_remarks").val();

	$.post('../controller/authorize_schedule.php', {schedule_id:schedule_id,authorized_by:authorized_by,authorized_date:authorized_date,authorized_remarks:authorized_remarks}, function(data){
	
				$('#error').text(data);
	});
}


function reset_schedule()
{

		var schedule_id = $("#txt_schedule_id").val();

$.post('../controller/reset_schedule.php', {schedule_id:schedule_id}, function(data){
						$('#error').text(data);
		});
}



//////////////////////////// Client Partners ///////////////////////////////////////

function addpartners(){
	    var client_id = $("#txt_customer_code").val();
		var no_of_partners = $("#txt_no_of_partners").val();
		
	    var partners = new Array();
		
		for(var i=0;i<no_of_partners;i++)
		{
		  var partner = $("#txt_partner"+i).val();
		  partners.push(partner);
  		 
	    }
		
	//	alert(partners);
	   //var complete_status = $("#btn_complete_token").val();
       $.post('../controller/add_partners.php', {client_id:client_id, 'partners[]':partners}, function(data){
				$('#error2').text(data);
});
}


function updatepartners(){
	    var client_id = $("#txt_customer_code").val();
		
		var no_of_partners = $("#txt_no_partners").val();
		
	    var partners = new Array();
		
		for(var i=0;i<no_of_partners;i++)
		{
		  var partner = $("#txt_partner"+i).val();
		  partners.push(partner);
	    }
		
	//	alert(partners);
	   //var complete_status = $("#btn_complete_token").val();
       $.post('../controller/update_partners.php', {client_id:client_id, 'partners[]':partners}, function(data){
				$('#error2').text(data);
});
}

/////////////////////////////////////// End of client partners functions //////////////////////////////////////////


/////////////////////////////////////Nature of work //////////////////////////////////////////


function add_sector()
{

		var sector_no = $("#txt_sector_no").val();
		var name_of_sector = $("#txt_name_of_sector").val();
		if(name_of_sector=='')
		{
			alert("Please Enter Sector Name");	
			return(false);
		}
		
$.post('../controller/add_sector.php', {sector_no:sector_no,name_of_sector:name_of_sector}, function(data){
						$('#error').text(data);
		});
}

function update_sector()
{

		var sector_no = $("#txt_sector_no").val();
		var name_of_sector = $("#txt_name_of_sector").val();
		var btn_updatesect = document.getElementById('btn_updatesect');		
		if(name_of_sector=='')
		{
			alert("Please Enter Sector Name");
			return(false);
		}
		else
		{
			btn_updatesect.disabled = true;
		}
		
$.post('../controller/update_sector.php', {sector_no:sector_no,name_of_sector:name_of_sector}, function(data){
						$('#error').text(data);
		});
}

function add_sub_sector(){

var sector_no = $("#txt_sector_no").val();
var sr_no = new Array();
var sub_sector_name = new Array();
var code = new Array();

var objA1 = document.getElementById('btn_sub_sector');

var table = document.getElementById('dataTable');
var rowCount = table.rows.length;

for(var i=0; i<rowCount; i++) {
var row = table.rows[i];
var txtBox1 = row.cells[1].childNodes[0].value;
var txtBox2 = row.cells[2].childNodes[0].value;
var txtBox3 = row.cells[3].childNodes[0].value;

for(var s=0;s<sub_sector_name.length;s++)
 {
	if(sub_sector_name[s] == txtBox2)
	{
	 alert("Duplicate Sub Sector Entries");
	 objA1.disabled = false;
	 return false;
	}
 }

  sr_no.push(txtBox1);
  sub_sector_name.push(txtBox2);
  code.push(txtBox3);
}

$.post('../controller/add_sub_sector.php',{sector_no:sector_no,'sr_no[]':sr_no,'sub_sector_name[]':sub_sector_name,'code[]':code}, function(data){
				$('#error').text(data);
});
}

function update_sub_sector(){

var sector_no = $("#txt_sector_no").val();
var sr_no = new Array();
var sub_sector_name = new Array();
var code = new Array();

var objA1 = document.getElementById('btn_sub_sector');

var table = document.getElementById('dataTable');
var rowCount = table.rows.length;

for(var i=0; i<rowCount; i++) {
var row = table.rows[i];
var txtBox1 = row.cells[1].childNodes[0].value;
var txtBox2 = row.cells[2].childNodes[0].value;
var txtBox3 = row.cells[3].childNodes[0].value;


  sr_no.push(txtBox1);
  sub_sector_name.push(txtBox2);
  code.push(txtBox3);
}
$.post('../controller/update_sub_sector.php',{sector_no:sector_no,'sr_no[]':sr_no,'sub_sector_name[]':sub_sector_name,'code[]':code}, function(data){
				$('#error').text(data);
});
}

function add_nature_of_work(){
	   var code = new Array();
	   var cust_code = $("#txt_customer_code").val();
	   
			 
	    var table = document.getElementById('dataTbl2');
        var rowCount = table.rows.length;
		
				for(var i=0; i<rowCount; i++) {
				 var chk = document.getElementById("chk_sub_sector"+i).checked;
				 if(document.getElementById("chk_sub_sector"+i).checked == true)
				 {	
				 	var code1 = $("#chk_sub_sector"+i).val();
				 	code.push(code1);
				 }
				}
				
	if(code == '')
	{
 		 alert("Please select at least one Sector");
		 return false;
	}
	
	
$.post('../controller/add_nature_of_work.php', {cust_code:cust_code, 'code[]':code}, function(data){
				$('#error3').text(data);
});
}



function update_nature_of_work(){
	   var code = new Array();
	   var cust_code = $("#txt_customer_code").val();
	   
			 
	    var table = document.getElementById('dataTbl2');
        var rowCount = table.rows.length;
		alert(rowCount)
				for(var i=0; i<rowCount; i++) {
				 var chk = document.getElementById("chk_sub_sector"+i).checked;
				 if(document.getElementById("chk_sub_sector"+i).checked == true)
				 {	
                                     
				 	var code1 = $("#chk_sub_sector"+i).val();
				 	code.push(code1);
				 }
				}
				
	if(code == '')
	{
 		 alert("Please select at least one Sector");
		 return false;
	}


	
	
$.post('../controller/update_nature_of_work.php', {cust_code:cust_code, 'code[]':code}, function(data){
				$('#error3').text(data);
});
}
////////////////////////////// End of nature of work ///////////////////////////////





////////////////////////////////reassign task from dashboard function///////////////////////////

function reassign_task_to(){
	   var reassigned_to = $("#cmb_reassigned_to").val();
	   var task_id = $("#reassign_to_task_id").val();	   
$.post('../controller/reassign_task_to.php', {reassigned_to:reassigned_to,task_id:task_id}, function(data){
				$('#error_reassign').text(data);
});
}


///////////////////////////////end reassign task from dashboard function////////////////////////////


////////////////////////////////////////////notice board/////////////////////////////////////////////
function add_notice()
{
		var notice_id = $("#txt_notice_id").val();
		var department_id = $("#cmb_department_id").val();
		var subject = $("#txt_subject").val();
		var contents = $("#txt_contents").val();
		var start_date = $("#txt_start_date").val();
		var end_date = $("#txt_end_date").val();
		var status = $("#txt_status").val();
		var created_by = $("#txt_created_by").val();
		var created_date = $("#txt_created_date").val();
		var created_remarks = $("#txt_created_remarks").val();
		
		var a = document.getElementById('cmb_department_id').value;
		var b = document.getElementById('txt_subject').value;
		var c = document.getElementById('txt_start_date').value;
		var d = document.getElementById('txt_end_date').value;
		if (Date.parse(d.trim()) < Date.parse(c.trim()))
		{
			alert("Please check date range!\nFrom Date cannot be greater than To Date!")
			return false;
		}
		
		var add = document.getElementById('btn_add_notice');
		if(a!='Select' && b!='' && c!='' && d!='')
		{
			add.disabled = true;
		}

		$.post('../controller/add_notice.php', {notice_id:notice_id,department_id:department_id,subject:subject,contents:contents,start_date:start_date,end_date:end_date,status:status,created_by:created_by,created_date:created_date,created_remarks:created_remarks}, function(data){
				$('#error').text(data);
});
}

function update_notice()
{
		var notice_id = $("#txt_notice_id").val();
		var department_id = $("#cmb_department_id").val();
		var subject = $("#txt_subject").val();
		var contents = $("#txt_contents").val();
		var start_date = $("#txt_start_date").val();
		var end_date = $("#txt_end_date").val();
		var status = $("#txt_status").val();
		var created_by = $("#txt_created_by").val();
		var created_date = $("#txt_created_date").val();
		var created_remarks = $("#txt_created_remarks").val();

		var a = document.getElementById('cmb_department_id').value;
		var b = document.getElementById('txt_subject').value;
		var c = document.getElementById('txt_start_date').value;
		var d = document.getElementById('txt_end_date').value;

		if (Date.parse(d.trim()) < Date.parse(c.trim()))
		{
			alert("Please check date range!\nFrom Date cannot be greater than To Date!")
			return false;
		}
		
		var add = document.getElementById('btn_update_notice_select');
		if(a!='Select' && b!='' && c!='' && d!='')
		{

		}


		$.post('../controller/update_notice.php', {notice_id:notice_id,department_id:department_id,subject:subject,contents:contents,start_date:start_date,end_date:end_date,status:status,created_by:created_by,created_date:created_date,created_remarks:created_remarks}, function(data){
				$('#error').text(data);
});
}

function approve_notice()
{
		var notice_id = $("#txt_notice_id").val();
		var approved_by= $("#txt_approved_by").val();
		var approved_date = $("#txt_approved_date").val();
		var approved_remarks = $("#txt_approved_remarks").val();
		$.post('../controller/approve_notice.php', {notice_id:notice_id,approved_by:approved_by,approved_date:approved_date,approved_remarks:approved_remarks}, function(data){
		
						$('#error').text(data);
		});
}

function authorize_notice()
{
 	var notice_id = $("#txt_notice_id").val();
	var authorized_by= $("#txt_authorized_by").val();
	var authorized_date = $("#txt_authorized_date").val();
	var authorized_remarks = $("#txt_authorized_remarks").val();
	$.post('../controller/authorize_notice.php', {notice_id:notice_id,authorized_by:authorized_by,authorized_date:authorized_date,authorized_remarks:authorized_remarks}, function(data){
	
				$('#error').text(data);
	});
}

function display_notice()
{
 	var notice_id = $("#txt_notice_id").val();
	$.post('../controller/display_notice.php', {notice_id:notice_id}, function(data){
	
				$('#error').text(data);
	});
}


function seen_notice()
{
 	var notice_id = $("#txt_notice_id").val();
 	var emp_no = $("#txt_emp_no").val();
	document.getElementById('btn_seen_notice').disabled=true;
	$.post('../controller/seen_notice.php', {notice_id:notice_id,emp_no:emp_no}, function(data){
	
				$('#error').text(data);
	});
}


function add_nature_of_work(){

	   var code = new Array();
	   var cust_code = $("#txt_customer_code").val();
	   
			 
	    var table = document.getElementById('dataTbl');
        var rowCount = table.rows.length;

				for(var i=0; i<=rowCount; i++) {

				 var chk = document.getElementById("chk_task"+i).checked;

				 if(document.getElementById("chk_task"+i).checked == true)
				 {	
				 	var code = $("#chk_task"+i).val();	
				 	code.push(code);

				 }
				}
	if(code == '')
	{
 		 alert("Please select at least one Task");
		return false;
	}
	alert("thfdfsddf");
$.post('../controller/add_nature_of_work.php', {cust_code:cust_code, 'code[]':code}, function(data){
				$('#error1').text(data);
});
}

//////////////////////////////////////end of notice board////////////////////////////////////////////////


/////////////////////////////////////for daily recovery register/////////////////////////////////////////
function add_daily_recovery_register()
{
	
	  var drr_no = $("#txt_drr_no").val();
	  var date = $("#txt_date").val();
	  var assigned_to = $("#cmb_assigned_to").val();
	  
  
	  var table = document.getElementById('table_daily_recovery_register');
      var rowCount = table.rows.length;
			    
		var sir_no_drr = new Array();
		var client_supplier_vendor_code = new Array();
		var purpose = new Array();	
		var amount_outstanding = new Array();
		var amount_recovered = new Array();
		//var net_amount = new Array();
		var commetment_date = new Array();
		var remark = new Array();
		var kms_working = new Array();
		var kms = new Array();
		var incentative_percent = new Array();
		var incentative = new Array();
	
				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[3].childNodes[0].value;
				var txtBox3 = row.cells[4].childNodes[0].value;		
				var txtBox4 = row.cells[5].childNodes[0].value;
				var txtBox5 = row.cells[7].childNodes[0].value;
				var txtBox6 = row.cells[8].childNodes[0].value;
				var txtBox7 = row.cells[10].childNodes[0].value;
				var txtBox8 = row.cells[11].childNodes[0].value;
				var txtBox9 = row.cells[12].childNodes[0].value;
				var txtBox10 = row.cells[13].childNodes[0].value;
				var txtBox11 = row.cells[14].childNodes[0].value;
				//var txtBox11 = row.cells[13].childNodes[0].value;
				
	  
	  			  
				  sir_no_drr.push(txtBox1);  
				  client_supplier_vendor_code.push(txtBox2);  
		 		  purpose.push(txtBox3); 	
		          amount_outstanding.push(txtBox4);  
				  amount_recovered.push(txtBox5);  
				  //net_amount.push(txtBox6);  
				  commetment_date.push(txtBox6);  
				  remark.push(txtBox7); 
				  kms_working.push(txtBox8); 
				  kms.push(txtBox9); 
				  incentative_percent.push(txtBox10);  
				  incentative.push(txtBox11);  
	              
				}	
		
			    if(client_supplier_vendor_code != '' && purpose !='' && amount_outstanding !='')
				{	
					document.getElementById('btn_add_daily_recovery_register').disabled = true;
				}
				else
				{   alert("Required Fields Can't Be Left Blank")
					return false;
				}
				
				
				//document.getElementById('btn_link_to_petty_cash').disabled = false;
$.post('../controller/add_daily_recovery_register.php', {drr_no:drr_no,date:date,assigned_to:assigned_to,'sir_no_drr[]':sir_no_drr,'client_supplier_vendor_code[]':client_supplier_vendor_code,'purpose[]':purpose,'amount_outstanding[]':amount_outstanding,'amount_recovered[]':amount_recovered,'commetment_date[]':commetment_date,'remark[]':remark,'kms_working[]':kms_working,'kms[]':kms,'incentative_percent[]':incentative_percent,'incentative[]':incentative}, function(data){
				$('#error').text(data);
});

}

/////////////////////////////////////for daily recovery register/////////////////////////////////////////


function update_daily_recovery_register()
{
	
	  var drr_no = $("#txt_drr_no").val();
	  var date = $("#txt_date").val();
	  
	  
	  var table = document.getElementById('table_daily_recovery_register');
      var rowCount = table.rows.length;
			    
		var sir_no_drr = new Array();
		//var client_supplier_vendor_name = new Array();
		var purpose = new Array();	
		var net_amount = new Array();
		var amount_recovered = new Array();
		//var net_amount = new Array();
		var commetment_date = new Array();
		var remark = new Array();
		var kms_working = new Array();
		var kms = new Array();
		var incentative_percent = new Array();
		var incentative = new Array();
				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				//var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox2 = row.cells[3].childNodes[0].value;		
				var txtBox3 = row.cells[7].childNodes[0].value;
				var txtBox4 = row.cells[5].childNodes[0].value;
				var txtBox5 = row.cells[8].childNodes[0].value;
				var txtBox6 = row.cells[10].childNodes[0].value;
				var txtBox7 = row.cells[11].childNodes[0].value;
				var txtBox8 = row.cells[12].childNodes[0].value;
				var txtBox9 = row.cells[13].childNodes[0].value;
				var txtBox10 = row.cells[14].childNodes[0].value;
				//var txtBox11 = row.cells[11].childNodes[0].value;
					  			  
				  sir_no_drr.push(txtBox1);  
				  //client_supplier_vendor_name.push(txtBox2);  
		 		  purpose.push(txtBox2); 	
		          net_amount.push(txtBox3);  
				  amount_recovered.push(txtBox4);  
				  //net_amount.push(txtBox6);  
				  commetment_date.push(txtBox5);  
				  remark.push(txtBox6); 
				  kms_working.push(txtBox7);  
				  kms.push(txtBox8); 
				  incentative_percent.push(txtBox9);  
				  incentative.push(txtBox10);  
				  
			
			
			if (net_amount == 0)
			{
				 if(amount_recovered!='' && remark!='' && incentative_percent!='')
				{
					document.getElementById('btn_update_daily_recovery_register').disabled = true;
					var amount_outstanding_temp = $("#txt_amount_outstanding_temp").val();
					document.getElementById('btn_complete_form').disabled = false;
					document.getElementById('btn_link_to_petty_cash').disabled = false;
					
				}
				else
				{
					alert("Required Field Can't Blank");
					return false;
					
				}
			}
			else
			{
				 if(commetment_date!='' && amount_recovered!='' && remark!='' && incentative_percent!='')
				{
					document.getElementById('btn_update_daily_recovery_register').disabled = true;
					document.getElementById('btn_complete_form').disabled = false;
					document.getElementById('btn_link_to_petty_cash').disabled = false;
					
				}
				else
				{
					alert("Required Field Can't Blank");
					return false;
					
				}
			}
       }	//end of for loop
				
				
				
$.post('../controller/update_daily_recovery_register.php', {drr_no:drr_no,date:date,'sir_no_drr[]':sir_no_drr,'purpose[]':purpose,'net_amount[]':net_amount,'amount_recovered[]':amount_recovered,'commetment_date[]':commetment_date,'remark[]':remark,'kms_working[]':kms_working,'kms[]':kms,'incentative_percent[]':incentative_percent,'incentative[]':incentative}, function(data){
				$('#error').text(data);
});

}

function update_daily_recovery_register_status()
{	
	 var drr_no = $("#txt_drr_no").val();
	 document.getElementById('btn_complete_form').disabled = true;
	 document.getElementById('btn_link_to_petty_cash').disabled = false;
	 
$.post('../controller/update_daily_recovery_register_status.php', {drr_no:drr_no}, function(data){
				$('#error').text(data);
});

}


/////////////////////////////////////end for daily recovery register/////////////////////////////////////////


var success = "Successfully done";
//here i call display function on display button click
$('#btn_checked').click(function(){
checked_courier();			   
});


function checked_courier(){
var courier_code = $("#txt_courier_code").val();

var checked_date = $("#txt_checked_on").val();
var checked_by = $("#txt_checked_by").val();
var checked_remarks = $("#txt_checked_remarks").val();
	 
				
$.post('../controller/checked_courier.php', {courier_code:courier_code,checked_date:checked_date,checked_by:checked_by,checked_remarks:checked_remarks}, function(data){

$('#error').text(data);
				
});
}






/////////////////////////////////add PETTY CASH CUM DAILY RECOVERY REGISTER//////////////////////////////////////

function add_petty_cash_cum_daily_recovery_register()
{   
	  var pccdrr_no = $("#txt_pccdrr_no").val();
	  var date = $("#txt_date").val();
	  var created_by = $("#cmb_created_by").val();
	  var kms_reading_at_begin = $("#txt_kms_reading_at_begin").val();
	  var ksm_reading_at_end_day = $("#txt_ksm_reading_at_end_day").val();
	  var difference_in_kms = $("#txt_difference_in_kms").val();
	  var rate_applicable = $("#txt_rate_applicable").val();
	  var total_travelling_amount = $("#txt_total_travelling_amount").val();
	  var date_of_event = $("#txt_date_of_event").val();
	  
	  if(date_of_event != '')
	  {
		document.getElementById('btn_add_petty_cash_cum_daily_recovery_register').disabled = true;  
	  }
	  else
	  {
		  alert("Required Field Can't Blank");
		  return false;
		  
	  }
	  
	  var bike_name = $("#txt_bike_name").val();
	  var bike_category = $("#txt_bike_category").val();
	  var total = $("#txt_total").val();
	  var total_petty_cash_expenses = $("#txt_total_petty_cash_expenses").val();
	  var disallowance_in_travellomg_amount = $("#txt_disallowance_in_travellomg_amount").val();
	  var disallowance_in_food_allowance = $("#txt_disallowance_in_food_allowance").val();
	  var disallowance_in_general_expenses = $("#txt_disallowance_in_general_expenses").val();
	  var total_disallowance = $("#txt_total_disallowance").val();

	  var total_sanctioned = $("#txt_total_sanctioned").val();
	  var reason_for_disallowances = $("#txt_reason_for_disallowances").val();
	  var total_other_receipts = $("#txt_total_other_receipts").val();
	  var total_balance_available = $("#txt_total_balance_available").val();
	  var closing_balance = $("#txt_closing_balance").val();
	  var total_food_allownace = $("#txt_total_food_allownace").val();
	  var opening_balance = $("#txt_opening_balance").val();

      var petty_cash_get_pass = $("#txt_petty_cash_get_pass").val();  //to check direct petty cash or from daily recovery form
	  var link_form2 = $("#txt_temp_link_for_petty_cash_client").val();
	 
if(petty_cash_get_pass == 'from_daily_recovery')               //from the daily recovery
{
		var table = document.getElementById('table_peety_cash_client_vender_name_daily');
		var rowCount = table.rows.length;
			
		var sir_no1 = new Array();
		var client_supplier_vendor_name1 = new Array();	
		var contact_number1 = new Array();
		var purpose1 = new Array();
		var time1 = new Array();
		var area1 = new Array();
		var remark1 = new Array();
		var kms_working1 = new Array();
		//var link_form1 = new Array();
		   for(var i=0; i<rowCount; i++)
			   {
				var row = table.rows[i];	   
			   
				var txtBox_sir_no1 = row.cells[1].childNodes[0].value;
				var txtBox_client1 = row.cells[3].childNodes[0].value;		
				var txtBox_contact_number = row.cells[4].childNodes[0].value;
				var txtBox_purpose1 = row.cells[5].childNodes[0].value;
				var txtBox_time1 = row.cells[6].childNodes[0].value;
				var txtBox_area1 = row.cells[7].childNodes[0].value;
				var txtBox_remark1 = row.cells[8].childNodes[0].value;
				var txtBox_kms_working1 = row.cells[9].childNodes[0].value;
				//var txtBox_link_form1 = row.cells[10].childNodes[0].value;
				  sir_no1.push(txtBox_sir_no1);  
				  client_supplier_vendor_name1.push(txtBox_client1); 	
				  contact_number1.push(txtBox_contact_number);  
				  purpose1.push(txtBox_purpose1);  
				  time1.push(txtBox_time1);  
				  area1.push(txtBox_area1);  
				  remark1.push(txtBox_remark1); 
				  kms_working1.push(txtBox_kms_working1);
				 // link_form1.push(txtBox_link_form1);
				  //alert(link_form1);
				}			
				
		  var table = document.getElementById('table_peety_cash_client_vender_name_petty');
		  var rowCount = table.rows.length;
					
			var sir_no2 = new Array();
			var client_supplier_vendor_name2 = new Array();	
			var contact_number2 = new Array();
			var purpose2 = new Array();
			var time2 = new Array();
			var area2 = new Array();
			var remark2 = new Array();
			var kms_working2 = new Array();
			//var link_form2 = new Array();
		   for(var i=0; i<rowCount; i++)
		   {
			var row = table.rows[i];	   
		   
			var txtBox_sir_no2 = row.cells[1].childNodes[0].value;
			var txtBox_client2 = row.cells[3].childNodes[0].value;		
			var txtBox_contact_number2 = row.cells[4].childNodes[0].value;
			var txtBox_purpose2 = row.cells[5].childNodes[0].value;
			var txtBox_time2 = row.cells[6].childNodes[0].value;
			var txtBox_area2 = row.cells[7].childNodes[0].value;
			var txtBox_remark2 = row.cells[8].childNodes[0].value;
			var txtBox_kms_working2 = row.cells[9].childNodes[0].value;
			//var txtBox_link_form2 = row.cells[10].childNodes[0].value='direct_petty_cash';
			  sir_no2.push(txtBox_sir_no2);  
			  client_supplier_vendor_name2.push(txtBox_client2); 	
			  contact_number2.push(txtBox_contact_number2);  
			  purpose2.push(txtBox_purpose2);  
			  time2.push(txtBox_time2);  
			  area2.push(txtBox_area2);  
			  remark2.push(txtBox_remark2); 
			  kms_working2.push(txtBox_kms_working2);
			}	
			
			////////////////////////////////////////to pass empty paramter of direct petty cash//////////////////////////
			
		var table = document.getElementById('table_direct_to_petty_cash');
		var rowCount = table.rows.length;			
		var sir_no_direct = new Array();
		var client_name_petty_cash_direct = new Array();	
		var contact_no_petty_cash_direct = new Array();
		var purpose_direct = new Array();
		var time_direct = new Array();
		var area_direct = new Array();
		var remark_direct = new Array();
		var kms_working_direct = new Array();
			for(var i=0; i<rowCount; i++)
			   {
				var row = table.rows[i];
				var txtBox1 = row.cells[1].childNodes[0].value='';

				var txtBox2 = row.cells[3].childNodes[0].value='';		
				var txtBox3 = row.cells[4].childNodes[0].value='';
				var txtBox4 = row.cells[5].childNodes[0].value='';
				var txtBox5 = row.cells[6].childNodes[0].value='';
				var txtBox6 = row.cells[7].childNodes[0].value='';
				var txtBox7 = row.cells[8].childNodes[0].value='';
				var txtBox8 = row.cells[9].childNodes[0].value='';
				  sir_no_direct.push(txtBox1);  
				  client_name_petty_cash_direct.push(txtBox2); 	
				  contact_no_petty_cash_direct.push(txtBox3);  
				  purpose_direct.push(txtBox4);  
				  time_direct.push(txtBox5);  
				  area_direct.push(txtBox6);  
				  remark_direct.push(txtBox7); 
				  kms_working_direct.push(txtBox8);
				}	
			
			//////////////////////////////////////end to pass empty paramter of direct petty cash//////////////////////////

}
else
{
  		var table = document.getElementById('table_direct_to_petty_cash');
		var rowCount = table.rows.length;			
		var sir_no_direct = new Array();
		var client_name_petty_cash_direct = new Array();	
		var contact_no_petty_cash_direct = new Array();
		var purpose_direct = new Array();
		var time_direct = new Array();
		var area_direct = new Array();
		var remark_direct = new Array();
		var kms_working_direct = new Array();
			for(var i=0; i<rowCount; i++)
			   {
				var row = table.rows[i];
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[3].childNodes[0].value;		
				var txtBox3 = row.cells[4].childNodes[0].value;
				var txtBox4 = row.cells[5].childNodes[0].value;
				var txtBox5 = row.cells[6].childNodes[0].value;
				var txtBox6 = row.cells[7].childNodes[0].value;
				var txtBox7 = row.cells[8].childNodes[0].value;
				var txtBox8 = row.cells[9].childNodes[0].value;
				  sir_no_direct.push(txtBox1);  
				  client_name_petty_cash_direct.push(txtBox2); 	
				  contact_no_petty_cash_direct.push(txtBox3);  
				  purpose_direct.push(txtBox4);  
				  time_direct.push(txtBox5);  
				  area_direct.push(txtBox6);  
				  remark_direct.push(txtBox7); 
				  kms_working_direct.push(txtBox8);		
				  
				   if(client_name_petty_cash_direct!='')
				{
					document.getElementById('btn_add_petty_cash_cum_daily_recovery_register').disabled = true;
										
				}
				else
				{
					alert("Required Field Can't Blank");
					return false;
					
				}
				}	
				
		///////////////////////////to pass empty paramter//////////////////////////////////////
				
		var table = document.getElementById('table_peety_cash_client_vender_name_daily');
		var rowCount = table.rows.length;
			
		var sir_no1 = new Array();
		var client_supplier_vendor_name1 = new Array();	
		var contact_number1 = new Array();
		var purpose1 = new Array();
		var time1 = new Array();
		var area1 = new Array();
		var remark1 = new Array();
		var kms_working1 = new Array();
		   for(var i=0; i<rowCount; i++)
			   {
				var row = table.rows[i];	   
			   				  
				var txtBox_sir_no1 = row.cells[1].childNodes[0].value = '';
				var txtBox_client1 = row.cells[3].childNodes[0].value = '';		
				var txtBox_contact_number = row.cells[4].childNodes[0].value = '';
				var txtBox_purpose1 = row.cells[5].childNodes[0].value = '';
				var txtBox_time1 = row.cells[6].childNodes[0].value = '';
				var txtBox_area1 = row.cells[7].childNodes[0].value = '';
				var txtBox_remark1 = row.cells[8].childNodes[0].value = '';
				var txtBox_kms_working1 = row.cells[9].childNodes[0].value = '';
				  sir_no1.push(txtBox_sir_no1);  
				  client_supplier_vendor_name1.push(txtBox_client1); 	
				  contact_number1.push(txtBox_contact_number);  
				  purpose1.push(txtBox_purpose1);  
				  time1.push(txtBox_time1);  
				  area1.push(txtBox_area1);  
				  remark1.push(txtBox_remark1); 
				  kms_working1.push(txtBox_kms_working1);
				}			
				
		  var table = document.getElementById('table_peety_cash_client_vender_name_petty');
		  var rowCount = table.rows.length;
					
			var sir_no2 = new Array();
			var client_supplier_vendor_name2 = new Array();	
			var contact_number2 = new Array();
			var purpose2 = new Array();
			var time2 = new Array();
			var area2 = new Array();
			var remark2 = new Array();
			var kms_working2 = new Array();
		   for(var i=0; i<rowCount; i++)
		   {
			var row = table.rows[i];	   
		   			  
			var txtBox_sir_no2 = row.cells[1].childNodes[0].value = '';
			var txtBox_client2 = row.cells[3].childNodes[0].value = '';		
			var txtBox_contact_number2 = row.cells[4].childNodes[0].value = '';
			var txtBox_purpose2 = row.cells[5].childNodes[0].value = '';
			var txtBox_time2 = row.cells[6].childNodes[0].value = '';
			var txtBox_area2 = row.cells[7].childNodes[0].value = '';
			var txtBox_remark2 = row.cells[8].childNodes[0].value = '';
			var txtBox_kms_working2 = row.cells[9].childNodes[0].value = '';
			  sir_no2.push(txtBox_sir_no2);  
			  client_supplier_vendor_name2.push(txtBox_client2); 	
			  contact_number2.push(txtBox_contact_number2);  
			  purpose2.push(txtBox_purpose2);  
			  time2.push(txtBox_time2);  
			  area2.push(txtBox_area2);  
			  remark2.push(txtBox_remark2); 
			  kms_working2.push(txtBox_kms_working2);
			}	     
	 ///////////////////////////end of to pass empty paramter//////////////////////////////////////
}

	  var table = document.getElementById('dataTable_other_expenses');
      var rowCount = table.rows.length;
			    
		var sir_no_other_expenses = new Array();
		var other_expenses = new Array();	
		var other_expenses_amount = new Array();
		var remark_expenses_amount = new Array();
	
				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;		
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				
					  			  
				  sir_no_other_expenses.push(txtBox1);  
		 		  other_expenses.push(txtBox2); 	
		          other_expenses_amount.push(txtBox3);  
				  remark_expenses_amount.push(txtBox4);  
			
				}	
				
				
		var table = document.getElementById('dataTable_food_allowance');
        var rowCount = table.rows.length;
			    
		var sir_no_food_allowance = new Array();
		var particulares = new Array();	
		var food_allowance_amount = new Array();
		var remark_food_allowance = new Array();
	
				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox_sir_no_food_allowance = row.cells[1].childNodes[0].value;
				var txtBox_particulares = row.cells[2].childNodes[0].value;		
				var txtBox_food_allowance_amount = row.cells[3].childNodes[0].value;
				var txtBox_remark_food_allowance = row.cells[4].childNodes[0].value;				
					  			  
				  sir_no_food_allowance.push(txtBox_sir_no_food_allowance);  
		 		  particulares.push(txtBox_particulares); 	
		          food_allowance_amount.push(txtBox_food_allowance_amount);  
				  remark_food_allowance.push(txtBox_remark_food_allowance);  
			
				}	
				
		var table = document.getElementById('dataTable_receipts_amount');
        var rowCount = table.rows.length;
			    
		var sir_no_other_receipts = new Array();
		var receipts = new Array();	
		var amount = new Array();
	
	
				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;		
				var txtBox3 = row.cells[3].childNodes[0].value;
				
			  			  
				  sir_no_other_receipts.push(txtBox1);  
		 		  receipts.push(txtBox2); 	
		          amount.push(txtBox3);  

			
				}			
				
				var petty_cash_file_upload_table = document.getElementById('petty_cash_file_upload_table');				
				petty_cash_file_upload_table.style.display ='block' ;
				

$.post('../controller/add_petty_cash_cum_daily_recovery_register.php', {pccdrr_no:pccdrr_no,date:date,created_by:created_by,kms_reading_at_begin:kms_reading_at_begin,ksm_reading_at_end_day:ksm_reading_at_end_day,difference_in_kms:difference_in_kms,rate_applicable:rate_applicable,total_travelling_amount:total_travelling_amount,date_of_event:date_of_event,bike_name:bike_name,bike_category:bike_category,total:total,total_petty_cash_expenses:total_petty_cash_expenses,disallowance_in_travellomg_amount:disallowance_in_travellomg_amount,disallowance_in_food_allowance:disallowance_in_food_allowance,disallowance_in_general_expenses:disallowance_in_general_expenses,total_disallowance:total_disallowance,total_sanctioned:total_sanctioned,reason_for_disallowances:reason_for_disallowances,total_other_receipts:total_other_receipts,total_balance_available:total_balance_available,closing_balance:closing_balance,petty_cash_get_pass:petty_cash_get_pass,total_food_allownace:total_food_allownace,opening_balance:opening_balance,

'sir_no1[]':sir_no1,'client_supplier_vendor_name1[]':client_supplier_vendor_name1,'contact_number1[]':contact_number1,'purpose1[]':purpose1,'time1[]':time1,'area1[]':area1,'remark1[]':remark1,'kms_working1[]':kms_working1,

'sir_no2[]':sir_no2,'client_supplier_vendor_name2[]':client_supplier_vendor_name2,'contact_number2[]':contact_number2,'purpose2[]':purpose2,'time2[]':time2,'area2[]':area2,'remark2[]':remark2,'kms_working2[]':kms_working2,link_form2:link_form2,

'sir_no_direct[]':sir_no_direct,'client_name_petty_cash_direct[]':client_name_petty_cash_direct,'contact_no_petty_cash_direct[]':contact_no_petty_cash_direct,'purpose_direct[]':purpose_direct,'time_direct[]':time_direct,'area_direct[]':area_direct,'remark_direct[]':remark_direct,'kms_working_direct[]':kms_working_direct,

'sir_no_other_expenses[]':sir_no_other_expenses,'other_expenses[]':other_expenses,'other_expenses_amount[]':other_expenses_amount,'remark_expenses_amount[]':remark_expenses_amount,'sir_no_other_receipts[]':sir_no_other_receipts,'receipts[]':receipts,'amount[]':amount,

'sir_no_food_allowance[]':sir_no_food_allowance,'particulares[]':particulares,'food_allowance_amount[]':food_allowance_amount,'remark_food_allowance[]':remark_food_allowance}, function(data){
				$('#error').text(data);



});

}

/////////////////////////////////update PETTY CASH CUM DAILY RECOVERY REGISTER//////////////////////////////////////
function update_petty_cash_cum_daily_recovery_register()
{
	  var pccdrr_no = $("#txt_pccdrr_no").val();
	  var date = $("#txt_date").val();
	  var created_by = $("#cmb_created_by").val();
	  var kms_reading_at_begin = $("#txt_kms_reading_at_begin").val();
	  var ksm_reading_at_end_day = $("#txt_ksm_reading_at_end_day").val();
	  var difference_in_kms = $("#txt_difference_in_kms").val();
	  var rate_applicable = $("#txt_rate_applicable").val();
	  var total_travelling_amount = $("#txt_total_travelling_amount").val();
	  var date_of_event = $("#txt_date_of_event").val();
	  var bike_name = $("#txt_bike_name").val();
	  var bike_category = $("#txt_bike_category").val();
	  var total = $("#txt_total").val();
	  var total_petty_cash_expenses = $("#txt_total_petty_cash_expenses").val();
	  var disallowance_in_travellomg_amount = $("#txt_disallowance_in_travellomg_amount").val();
	  var disallowance_in_food_allowance = $("#txt_disallowance_in_food_allowance").val();
	  var disallowance_in_general_expenses = $("#txt_disallowance_in_general_expenses").val();
	  var total_disallowance = $("#txt_total_disallowance").val();
	  var total_sanctioned = $("#txt_total_sanctioned").val();
	  var reason_for_disallowances = $("#txt_reason_for_disallowances").val();
	  var total_other_receipts = $("#txt_total_other_receipts").val();
	  var total_balance_available = $("#txt_total_balance_available").val();
	  var closing_balance = $("#txt_closing_balance").val();
	  var total_food_allownace = $("#txt_total_food_allownace").val();
	  var opening_balance = $("#txt_opening_balance").val();

      var petty_cash_get_pass = $("#txt_petty_cash_get_pass").val();  //to check direct petty cash or from daily recovery form
	  var temp_link_for_petty_cash_client = $("#txt_temp_link_for_petty_cash_client").val();
     
if(petty_cash_get_pass == 'from_daily_recovery')               //from the daily recovery
{      
		var table = document.getElementById('table_peety_cash_client_vender_name_daily');
		var rowCount = table.rows.length;
			
		var sir_no1 = new Array();
		var client_supplier_vendor_name1 = new Array();	
		var contact_number1 = new Array();
		var purpose1 = new Array();
		var time1 = new Array();
		var area1 = new Array();
		var remark1 = new Array();
		var kms_working1 = new Array();
		   for(var i=0; i<rowCount; i++)
			   {
				var row = table.rows[i];	   
			   
				var txtBox_sir_no1 = row.cells[1].childNodes[0].value;
				var txtBox_client1 = row.cells[3].childNodes[0].value;		
				var txtBox_contact_number = row.cells[4].childNodes[0].value;
				var txtBox_purpose1 = row.cells[5].childNodes[0].value;
				var txtBox_time1 = row.cells[6].childNodes[0].value;
				var txtBox_area1 = row.cells[7].childNodes[0].value;
				var txtBox_remark1 = row.cells[8].childNodes[0].value;
				var txtBox_kms_working1 = row.cells[9].childNodes[0].value;
				  sir_no1.push(txtBox_sir_no1);  
				  client_supplier_vendor_name1.push(txtBox_client1); 	
				  contact_number1.push(txtBox_contact_number);  
				  purpose1.push(txtBox_purpose1);  
				  time1.push(txtBox_time1);  
				  area1.push(txtBox_area1);  
				  remark1.push(txtBox_remark1); 
				  kms_working1.push(txtBox_kms_working1);
				  //alert(client_supplier_vendor_name1);
				}	
				
}
else //if(petty_cash_get_pass !='from_daily_recovery')
{      // alert("2 if "+temp_link_for_petty_cash_client);
	    var table = document.getElementById('table_peety_cash_client_vender_name_daily');
		var rowCount = table.rows.length;			
		var sir_no1 = new Array();
		var client_supplier_vendor_name1 = new Array();	
		var contact_number1 = new Array();
		var purpose1 = new Array();
		var time1 = new Array();
		var area1 = new Array();
		var remark1 = new Array();
		var kms_working1 = new Array();
		
		for(var i=0; i<rowCount; i++)
			   {
				var row = table.rows[i];	   
			   				  
				var txtBox_sir_no1 = '';
				var txtBox_client1 = '';		
				var txtBox_contact_number = '';
				var txtBox_purpose1 = '';
				var txtBox_time1 =  '';
				var txtBox_area1 =  '';
				var txtBox_remark1 = '';
				var txtBox_kms_working1 = '';
				  sir_no1.push(txtBox_sir_no1);  
				  client_supplier_vendor_name1.push(txtBox_client1); 	
				  contact_number1.push(txtBox_contact_number);  
				  purpose1.push(txtBox_purpose1);  
				  time1.push(txtBox_time1);  
				  area1.push(txtBox_area1);  
				  remark1.push(txtBox_remark1); 
				  kms_working1.push(txtBox_kms_working1);
				 
				}
	
}

		  
var table = document.getElementById('table_peety_cash_client_vender_name_petty');//////////////for petty cash
		  var rowCount = table.rows.length;
					
			var sir_no2 = new Array();
			var client_supplier_vendor_name2 = new Array();	
			var contact_number2 = new Array();
			var purpose2 = new Array();
			var time2 = new Array();
			var area2 = new Array();
			var remark2 = new Array();
			var kms_working2 = new Array();
		   for(var i=0; i<rowCount; i++)
		   {
			var row = table.rows[i];	   
		   
			var txtBox_sir_no2 = row.cells[1].childNodes[0].value;
			var txtBox_client2 = row.cells[3].childNodes[0].value;		
			var txtBox_contact_number2 = row.cells[4].childNodes[0].value;
			var txtBox_purpose2 = row.cells[5].childNodes[0].value;
			var txtBox_time2 = row.cells[6].childNodes[0].value;
			var txtBox_area2 = row.cells[7].childNodes[0].value;
			var txtBox_remark2 = row.cells[8].childNodes[0].value;
			var txtBox_kms_working2 = row.cells[9].childNodes[0].value;
			  sir_no2.push(txtBox_sir_no2);  
			  client_supplier_vendor_name2.push(txtBox_client2); 	
			  contact_number2.push(txtBox_contact_number2);  
			  purpose2.push(txtBox_purpose2);  
			  time2.push(txtBox_time2);  
			  area2.push(txtBox_area2);  
			  remark2.push(txtBox_remark2); 
			  kms_working2.push(txtBox_kms_working2);					 
			}	

	  var table = document.getElementById('dataTable_other_expenses');
      var rowCount = table.rows.length;
			    
		var sir_no_other_expenses = new Array();
		var other_expenses = new Array();	
		var other_expenses_amount = new Array();
		var remark_expenses_amount = new Array();
	
				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;		
				var txtBox3 = row.cells[3].childNodes[0].value;
				var txtBox4 = row.cells[4].childNodes[0].value;
				
					  			  
				  sir_no_other_expenses.push(txtBox1);  
		 		  other_expenses.push(txtBox2); 	
		          other_expenses_amount.push(txtBox3);  
				  remark_expenses_amount.push(txtBox4);  
			
				}	
				
				
		var table = document.getElementById('dataTable_food_allowance');
        var rowCount = table.rows.length;
			    
		var sir_no_food_allowance = new Array();
		var particulares = new Array();	
		var food_allowance_amount = new Array();
		var remark_food_allowance = new Array();
	
				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox_sir_no_food_allowance = row.cells[1].childNodes[0].value;
				var txtBox_particulares = row.cells[2].childNodes[0].value;		
				var txtBox_food_allowance_amount = row.cells[3].childNodes[0].value;
				var txtBox_remark_food_allowance = row.cells[4].childNodes[0].value;				
					  			  
				  sir_no_food_allowance.push(txtBox_sir_no_food_allowance);  
		 		  particulares.push(txtBox_particulares); 	
		          food_allowance_amount.push(txtBox_food_allowance_amount);  
				  remark_food_allowance.push(txtBox_remark_food_allowance);  
			
				}	
				
		var table = document.getElementById('dataTable_receipts_amount');
        var rowCount = table.rows.length;
			    
		var sir_no_other_receipts = new Array();
		var receipts = new Array();	
		var amount = new Array();
				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;		
				var txtBox3 = row.cells[3].childNodes[0].value;
				
			  			  
				  sir_no_other_receipts.push(txtBox1);  
		 		  receipts.push(txtBox2); 	
		          amount.push(txtBox3);  

			
				}			
				
				
	 document.getElementById('btn_update_private_cmpy_various_form_used').disabled = true;
	 document.getElementById('btn_complete_petty_cash').disabled = false;
	 //document.getElementById('btn_checked_petty_cash').disabled = false;	 
	 
$.post('../controller/update_petty_cash_cum_daily_recovery_register.php', {	   
pccdrr_no:pccdrr_no,date:date,created_by:created_by,kms_reading_at_begin:kms_reading_at_begin,ksm_reading_at_end_day:ksm_reading_at_end_day,difference_in_kms:difference_in_kms,rate_applicable:rate_applicable,total_travelling_amount:total_travelling_amount,date_of_event:date_of_event,bike_name:bike_name,bike_category:bike_category,total:total,total_petty_cash_expenses:total_petty_cash_expenses,disallowance_in_travellomg_amount:disallowance_in_travellomg_amount,disallowance_in_food_allowance:disallowance_in_food_allowance,disallowance_in_general_expenses:disallowance_in_general_expenses,total_disallowance:total_disallowance,total_sanctioned:total_sanctioned,reason_for_disallowances:reason_for_disallowances,total_other_receipts:total_other_receipts,total_balance_available:total_balance_available,closing_balance:closing_balance,petty_cash_get_pass:petty_cash_get_pass,total_food_allownace:total_food_allownace,opening_balance:opening_balance,
'sir_no1[]':sir_no1,'client_supplier_vendor_name1[]':client_supplier_vendor_name1,'contact_number1[]':contact_number1,'purpose1[]':purpose1,'time1[]':time1,'area1[]':area1,'remark1[]':remark1,'kms_working1[]':kms_working1,

'sir_no2[]':sir_no2,'client_supplier_vendor_name2[]':client_supplier_vendor_name2,'contact_number2[]':contact_number2,'purpose2[]':purpose2,'time2[]':time2,'area2[]':area2,'remark2[]':remark2,'kms_working2[]':kms_working2,

'sir_no_other_expenses[]':sir_no_other_expenses,'other_expenses[]':other_expenses,'other_expenses_amount[]':other_expenses_amount,'remark_expenses_amount[]':remark_expenses_amount,'sir_no_other_receipts[]':sir_no_other_receipts,'receipts[]':receipts,'amount[]':amount,

'sir_no_food_allowance[]':sir_no_food_allowance,'particulares[]':particulares,'food_allowance_amount[]':food_allowance_amount,'remark_food_allowance[]':remark_food_allowance
	   }, function(data){	
	   
				$('#error').text(data);
});

}

//////////////////////////////////////////////////////////////for approveal/////////////////////////////////////////////////
function complete_petty_cash_form()
{	
	 var pccdrr_no = $("#txt_pccdrr_no").val();
	 document.getElementById('btn_complete_petty_cash').disabled = true;
	 //document.getElementById('btn_link_to_petty_cash').disabled = false;	 
$.post('../controller/complete_petty_cash_form.php', {pccdrr_no:pccdrr_no}, function(data){
				$('#error').text(data);
});

}

function checked_petty_cash()
{		 
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	document.getElementById('btn_checked_approved_auhtorized_petty_cash').disabled = true;
	document.getElementById('btn_petty_cash_rejection').disabled = true;
	$.post('../controller/checked_petty_cash.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key}, function(data){
	
					$('#error_petty_cash').text(data);
	});
}


function petty_cash_approve_by_manager()
{		 
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	document.getElementById('btn_checked_approved_auhtorized_petty_cash').disabled = true;
	document.getElementById('btn_petty_cash_rejection').disabled = true;
	
	$.post('../controller/petty_cash_approve_by_manager.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key}, function(data){
	
					$('#error_petty_cash').text(data);
	});
}


function petty_cash_authorized_by_admin()
{		 
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	document.getElementById('btn_checked_approved_auhtorized_petty_cash').disabled = true;
	document.getElementById('btn_petty_cash_rejection').disabled = true;

	
	$.post('../controller/petty_cash_authorized_by_admin.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key}, function(data){
	
					$('#error_petty_cash').text(data);
	});
}


////////////////////////////////rejection///////////////////////////////////



function petty_cash_rejection()
{		 
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	document.getElementById('btn_checked_approved_auhtorized_petty_cash').disabled = true;
	document.getElementById('btn_petty_cash_rejection').disabled = true;
	
	$.post('../controller/petty_cash_rejection.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key}, function(data){	
					$('#error_petty_cash').text(data);
	});
}



////////////////////////////////////end of rejection//////////////////////////////////////////

//////////////////////////////////////////////////////end of petty cash////////////////////////////////////////////

function update_task()
{		 

	var task_id = $("#txt_task_id_for_print").val();
	var commitment_date = $("#txt_actual_end_date").val();
	var remark = $("#txt_assigned_remark").val();
	

	$.post('../controller/update_task.php', {task_id:task_id, commitment_date:commitment_date, remark:remark}, function(data){	
					$('#update_task').text(data);
	});
}
