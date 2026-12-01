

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


// code validation 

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
	 //  btn_creat_task.style.display ='block' ;
	  // bt_save.style.display ='none';
	  
	  }
	  else
	  {
	    btn.disabled = false;
	  }

}

// end code validation 


// code add

function add_private_cmpy_various_form_used()
{	
  if(validate_generic_remark_compulsory()==false)
   {return false ;}
	
	validate_private_cmpy_various_form_used();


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
	
	var roc_category=$("#txt_roc_category").val();
	
	////////////////////////////////////// DIN 1 /////////////////////////////////////////////////////
	if(roc_category == 'DIN 1')
	{
	var rd_din1= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_din1.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_din1[i].checked)
     		 {
       			 rd_din1 = document.frm_add_private_cmpy_various_form_used.rd_din1[i].value;
     		 }
   		}


	var table = document.getElementById('dataTable_din1');
      var rowCount = table.rows.length;
		
	    
		var sir_no_din1 = new Array();
		var name_of_directors_din1 = new Array();
				
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
								
	  
	  			  sir_no_din1.push(txtBox1);
	              name_of_directors_din1.push(txtBox2);
				}	
			
	}
	else
	{
		rd_din1 = '';
		sir_no_din1 = '';
		name_of_directors_din1 = '';
    }
////////////////////////////////////// END DIN 1 /////////////////////////////////////////////////////
			
			
////////////////////////////////////// DIN 4 /////////////////////////////////////////////////////
	if(roc_category == 'DIN 4')
	{
	var rd_din4= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_din4.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_din4[i].checked)
     		 {
       			 rd_din4 = document.frm_add_private_cmpy_various_form_used.rd_din4[i].value;
     		 }
   		}
	

	var table = document.getElementById('dataTable_din4');
      var rowCount = table.rows.length;
		
	    
		var sir_no_din4 = new Array();
		var name_of_directors_din4 = new Array();
		var rdb_income_tax_pan = new Array();
		var income_tax_pan_text = new Array();
		
		var rdb_permanent_residential_address = new Array();
		var permanent_residential_address_text = new Array();
		
		var rdb_present_residential_address = new Array();
		var present_residential_address_text = new Array();
		
				
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				//var txtBox3 = row.cells[3].childNodes[0].value;
				
				
				var j = i + 1;
				
				rdb_income_tax_pan_no = '';
				var radios = document.getElementsByName('rdb_income_tax_pan'+j);
				for (var m=0; m < radios.length; m++)
  		 		{
					if (radios[m].checked)
     				{
       			 		rdb_income_tax_pan_no = radios[m].value;
     		 		}
			 
		 		}
		 
				var txtBox5 = row.cells[5].childNodes[0].value;
				
				
				rdb_permanent_residential_address_no = '';
				var radios = document.getElementsByName('rdb_permanent_residential_address'+j);
				for (var m=0; m < radios.length; m++)
  		 		{
					if (radios[m].checked)
     				{
       			 		rdb_permanent_residential_address_no = radios[m].value;
     		 		}
			 
		 		}
				
				var txtBox8 = row.cells[8].childNodes[0].value;
				
				
				rdb_present_residential_address_no = '';
				var radios = document.getElementsByName('rdb_present_residential_address'+j);
				for (var m=0; m < radios.length; m++)
  		 		{
					if (radios[m].checked)
     				{
       			 		rdb_present_residential_address_no = radios[m].value;
     		 		}
			 
		 		}
				
				
				var txtBox11 = row.cells[11].childNodes[0].value;
								
	  
	  			  sir_no_din4.push(txtBox1);
	              name_of_directors_din4.push(txtBox2);
				  rdb_income_tax_pan.push(rdb_income_tax_pan_no);
	              income_tax_pan_text.push(txtBox5);
				  rdb_permanent_residential_address.push(rdb_permanent_residential_address_no);
	              permanent_residential_address_text.push(txtBox8);
				  rdb_present_residential_address.push(rdb_present_residential_address_no);
	              present_residential_address_text.push(txtBox11);
				  
				}	
				
	}
	else
	{
		rd_din4= '';
		sir_no_din4 = '';
		name_of_directors_din4 = '';
		rdb_income_tax_pan = '';
		income_tax_pan_text = '';		
		rdb_permanent_residential_address = '';
		permanent_residential_address_text = '';		
		rdb_present_residential_address = '';
	    present_residential_address_text = '';
	}
	////////////////////////////////////// END DIN 4 /////////////////////////////////////////////////////
	
	
	////////////////////////////////////// DIN 4 /////////////////////////////////////////////////////
	if(roc_category == 'FORM 1A')
	{
	
	var rd_change_name_of_existing_company= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_change_name_of_existing_company.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_change_name_of_existing_company[i].checked)
     		 {
       			 rd_change_name_of_existing_company = document.frm_add_private_cmpy_various_form_used.rd_change_name_of_existing_company[i].value;
     		 }
   		}
	
	
	var table = document.getElementById('dataTable_change_name_of_existing_company');
      var rowCount = table.rows.length;
		
	    
		var sir_no_change_name_of_existing_company = new Array();
		var proposed_name_of_the_company = new Array();
		var state_the_significance = new Array();		
				
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;							
	  
	  			  sir_no_change_name_of_existing_company.push(txtBox1);
	              proposed_name_of_the_company.push(txtBox2);
				  state_the_significance.push(txtBox3);
	              
				}	
				

	
	
	var reasons_for_the_change_the_name = $("#txt_reasons_for_the_change_the_name").val();
	var company_to_be_included_in_its_moa = $("#txt_main_objects_of_the_proposed_company_to_be_included_in_its_moa").val();
	}
	else
	{
		rd_change_name_of_existing_company= ''
		var sir_no_change_name_of_existing_company = '';
		var proposed_name_of_the_company ='';
		var state_the_significance ='';
		var reasons_for_the_change_the_name = '';
	    var company_to_be_included_in_its_moa='';
	}
	
	//////////////////////////////////////////////// END FORM 1A //////////////////////////////////////////////////////
	
	
	////////////////////////////////////// FORM 1B /////////////////////////////////////////////////////
	if(roc_category == 'FORM 1B')
	{

	var rd_form_1_b= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_form_1_b.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_form_1_b[i].checked)
     		 {
       			 rd_form_1_b = document.frm_add_private_cmpy_various_form_used.rd_form_1_b[i].value;
     		 }
   		}
		
		
	var rd_recived_name_approval_letter= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_recived_name_approval_letter.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_recived_name_approval_letter[i].checked)
     		 {
       			 rd_recived_name_approval_letter = document.frm_add_private_cmpy_various_form_used.rd_recived_name_approval_letter[i].value;
     		 }
   		}

	
   
	var form_23_srn_number = $("#txt_form_23_srn_number").val();
	
	}
	
	else
	{
	var rd_form_1_b= '';
	var rd_recived_name_approval_letter= '';
	var form_23_srn_number = '';
	}
	
	////////////////////////////////////////////////////////FORM 18 ////////////////////////////////////
	
	if(roc_category == 'FORM 18')
	{
    var rd_form_18= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_form_18.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_form_18[i].checked)
     		 {
       			 rd_form_18 = document.frm_add_private_cmpy_various_form_used.rd_form_18[i].value;
     		 }
   		}
		
     var new_address = $("#txt_new_address").val();
  
	var rdb_owned_by_company= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_owned_by_company.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_owned_by_company[i].checked)
     		 {
       			 rdb_owned_by_company = document.frm_add_private_cmpy_various_form_used.rdb_owned_by_company[i].value;
     		 }
   		}
		
	var rdb_owned_by_director= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_owned_by_director.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_owned_by_director[i].checked)
     		 {
       			 rdb_owned_by_director = document.frm_add_private_cmpy_various_form_used.rdb_owned_by_director[i].value;
     		 }
   		}
	
		
   
	var rdb_taken_on_lease_by_company= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_taken_on_lease_by_company.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_taken_on_lease_by_company[i].checked)
     		 {
       			 rdb_taken_on_lease_by_company = document.frm_add_private_cmpy_various_form_used.rdb_taken_on_lease_by_company[i].value;
     		 }
   		}
	
	
    var rdb_owned_by_any_other_entity= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_owned_by_any_other_entity.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_owned_by_any_other_entity[i].checked)
     		 {
       			 rdb_owned_by_any_other_entity = document.frm_add_private_cmpy_various_form_used.rdb_owned_by_any_other_entity[i].value;
     		 }
   		}
		
	}
	else
	{
	var rd_form_18= '';
	var new_address = '';
	var rdb_owned_by_company= '';
	var rdb_owned_by_director= '';
	var rdb_taken_on_lease_by_company= '';
	var rdb_owned_by_any_other_entity= '';
	}
	
	/////////////////////////////////////////// END FORM 18 ////////////////////////////////////////////////
	
	if(roc_category == 'FORM 32')
	{

	var rdb_director_appointment= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_director_appointment.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_director_appointment[i].checked)
     		 {
       			 rdb_director_appointment = document.frm_add_private_cmpy_various_form_used.rdb_director_appointment[i].value;
     		 }
   		}

      var table = document.getElementById('dataTable_director_appointment');
      var rowCount = table.rows.length;
			    
		var sir_no_director_appointment = new Array();
		var name_of_director_appointment = new Array();
		var din_number_appointment = new Array();		
				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;							
	  
	  			  sir_no_director_appointment.push(txtBox1);
	              name_of_director_appointment.push(txtBox2);
				  din_number_appointment.push(txtBox3);
	              
				}	
				
	
	
	var rdb_director_cessation= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_director_cessation.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_director_cessation[i].checked)
     		 {
       			 rdb_director_cessation = document.frm_add_private_cmpy_various_form_used.rdb_director_cessation[i].value;
     		 }
   		}
	
	var table = document.getElementById('dataTable_director_cessation');
      var rowCount = table.rows.length;
			    
		var sir_no_cessation = new Array();
		var director_cessation = new Array();
		var din_number_cessation = new Array();		
				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;							
	  
	  			  sir_no_cessation.push(txtBox1);
	              director_cessation.push(txtBox2);
				  din_number_cessation.push(txtBox3);
	              
				}	
	}
	else
	{

	 var rdb_director_appointment='';	
	 var sir_no_director_appointment='';
	 var name_of_director_appointment='';
	 var din_number_appointment='';
	 var rdb_director_cessation='';
	 var sir_no_cessation='';
	 var director_cessation='';
	 var din_number_cessation='';
	}
		
		
	////////////////////////////////////// FORM 23 /////////////////////////////////////////////////////
	if(roc_category == 'FORM 23')
	{
	var rd_form_23= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_form_23.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_form_23[i].checked)
     		 {
       			 rd_form_23 = document.frm_add_private_cmpy_various_form_used.rd_form_23[i].value;
     		 }
   		}

	var rdb_alterration_in_object_clause= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_alterration_in_object_clause.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_alterration_in_object_clause[i].checked)
     		 {
       			 rdb_alterration_in_object_clause = document.frm_add_private_cmpy_various_form_used.rdb_alterration_in_object_clause[i].value;
     		 }
   		}
	
	var rdb_change_of_name= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_change_of_name.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_change_of_name[i].checked)
     		 {
       			 rdb_change_of_name = document.frm_add_private_cmpy_various_form_used.rdb_change_of_name[i].value;
     		 }
   		}
			
			
	var rdb_increase_in_authorised_capital_or_no_of_members= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_increase_in_authorised_capital_or_no_of_members.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_increase_in_authorised_capital_or_no_of_members[i].checked)
     		 {
       			 rdb_increase_in_authorised_capital_or_no_of_members = document.frm_add_private_cmpy_various_form_used.rdb_increase_in_authorised_capital_or_no_of_members[i].value;
     		 }
   		}
			
	var rdb_other= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_other.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_other[i].checked)
     		 {
       			 rdb_other = document.frm_add_private_cmpy_various_form_used.rdb_other[i].value;
     		 }
   		}
		
	var other_form_23_text = $("#txt_other_form23").val();
	
	}
	else
	{
	var rd_form_23= '';
	var rdb_alterration_in_object_clause= '';
	var rdb_change_of_name= '';
	var rdb_increase_in_authorised_capital_or_no_of_members= '';
	var rdb_other= '';
	var other_form_23_text = '';
    }
	//////////////////////////////////////////////// END FORM 23 //////////////////////////////////////////////////////
	
	
	////////////////////////////////////// FORM 2 /////////////////////////////////////////////////////
	if(roc_category == 'FORM 2')
	{
	
	var rd_form_2_return_allotment= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_form_2_return_allotment.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_form_2_return_allotment[i].checked)
     		 {
       			 rd_form_2_return_allotment = document.frm_add_private_cmpy_various_form_used.rd_form_2_return_allotment[i].value;
     		 }
   		}
	
	var table = document.getElementById('dataTable_form2_return_allotment');
      var rowCount = table.rows.length;
			    
		var sir_no_form2_return_allotment = new Array();
		var name_of_director_form2_return_allotment = new Array();
		var number_of_shares_allotted = new Array();	
		var nominal_amount_per_share = new Array();		

				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;							
	            var txtBox4 = row.cells[4].childNodes[0].value;							

	  			  sir_no_form2_return_allotment.push(txtBox1);
	              name_of_director_form2_return_allotment.push(txtBox2);
				  number_of_shares_allotted.push(txtBox3);
				  nominal_amount_per_share.push(txtBox3);
	              
				}	
	}
	else
	{
			var rd_form_2_return_allotment= '';
		var sir_no_form2_return_allotment = '';
		var name_of_director_form2_return_allotment = '';
		var number_of_shares_allotted = '';	
		var nominal_amount_per_share = '';		

     }
				
				
	//////////////////////////////////////////////// END FORM 2 //////////////////////////////////////////////////////
	
	
	////////////////////////////////////// FORM 5 /////////////////////////////////////////////////////
	if(roc_category == 'FORM 5')
	{
				
				
     var rd_authorized_capital_form5= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_authorized_capital_form5.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_authorized_capital_form5[i].checked)
     		 {
       			 rd_authorized_capital_form5 = document.frm_add_private_cmpy_various_form_used.rd_authorized_capital_form5[i].value;
     		 }
   		}
	

	var existing_authorized_capital = $("#txt_existing_authorized_capital").val();

    var rdb_increase_authorised_capital= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_increase_authorised_capital.length; i++)

  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_increase_authorised_capital[i].checked)
     		 {
       			 rdb_increase_authorised_capital = document.frm_add_private_cmpy_various_form_used.rdb_increase_authorised_capital[i].value;
     		 }
   		}
	
	var increase_authorised_capital = $("#txt_increase_authorised_capital").val();
	
	var rdb_reduce_authorised_capital= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_reduce_authorised_capital.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_reduce_authorised_capital[i].checked)
     		 {
       			 rdb_reduce_authorised_capital = document.frm_add_private_cmpy_various_form_used.rdb_reduce_authorised_capital[i].value;
     		 }
   		}
		
	var reduce_authorised_capital = $("#txt_reduce_authorised_capital").val();
 }
 else
	{
	var rd_authorized_capital_form5= '';
	var existing_authorized_capital = '';
    var rdb_increase_authorised_capital= '';
	var increase_authorised_capital = '';
	var rdb_reduce_authorised_capital= '';
	var reduce_authorised_capital = '';
	}
	
	//////////////////////////////////////////////// END FORM 5 //////////////////////////////////////////////////////
	
	
	////////////////////////////////////// FORM 8 /////////////////////////////////////////////////////
	if(roc_category == 'FORM 8')
	{
	
	var rdb_form8= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_form8.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_form8[i].checked)
     		 {
       			 rdb_form8 = document.frm_add_private_cmpy_various_form_used.rdb_form8[i].value;
     		 }
   		}
	
	
	var rd_creation_of_charge= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge[i].checked)
     		 {
       			 rd_creation_of_charge = document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge[i].value;
     		 }
   		}
		
	
	var rdb_modification_charge= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_modification_charge.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_modification_charge[i].checked)
     		 {
       			 rdb_modification_charge = document.frm_add_private_cmpy_various_form_used.rdb_modification_charge[i].value;
     		 }
   		}
	
	var type_of_charge_on = $("#txt_type_of_charge_on").val();
	var particulars_of_the_charge_holder = $("#txt_particulars_of_the_charge_holder").val();
	var amount_secured_by_the_charge = $("#txt_amount_secured_by_the_charge").val();
	var rate_of_interest = $("#txt_rate_of_interest").val();
	var terms_of_payment = $("#txt_terms_of_payment").val();
	
	}
	else
	{
	var rdb_form8= '';
	var rd_creation_of_charge= '';
	var rdb_modification_charge= '';
	var type_of_charge_on = '';
	var particulars_of_the_charge_holder = '';
	var amount_secured_by_the_charge = '';
	var rate_of_interest = '';
	var terms_of_payment = '';
	}
	
	
	//////////////////////////////////////////////// END FORM 8 //////////////////////////////////////////////////////
	
	
	////////////////////////////////////// FORM 17 /////////////////////////////////////////////////////
	if(roc_category == 'FORM 17')
	{
			
	
	var rdb_form_17_for_satisfaction= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_form_17_for_satisfaction.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_form_17_for_satisfaction[i].checked)
     		 {
       			 rdb_form_17_for_satisfaction = document.frm_add_private_cmpy_various_form_used.rdb_form_17_for_satisfaction[i].value;
     		 }
   		}
		
	
	var charge_creation_identification_no = $("#txt_charge_creation_identification_no").val();
	var date_of_satisfaction_charge_in_full = $("#txt_date_of_satisfaction_charge_in_full").val();
	var final_amount_secured = $("#txt_final_amount_secured").val();
	}
	else
	{
	var rdb_form_17_for_satisfaction= '';
	var charge_creation_identification_no = '';
	var date_of_satisfaction_charge_in_full = '';
	var final_amount_secured = '';
	}
	
	
	//////////////////////////////////////////////// END FORM 8 //////////////////////////////////////////////////////
	
	
	////////////////////////////////////// FORM 23B /////////////////////////////////////////////////////
	if(roc_category == 'FORM 23B')
	{
			
	
	var rdb_appointment_of_auditors_form_23_b= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_appointment_of_auditors_form_23_b.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_appointment_of_auditors_form_23_b[i].checked)
     		 {
       			 rdb_appointment_of_auditors_form_23_b = document.frm_add_private_cmpy_various_form_used.rdb_appointment_of_auditors_form_23_b[i].value;
     		 }
   		}
		
	var rdb_appointment_letter_recived= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_appointment_letter_recived.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_appointment_letter_recived[i].checked)
     		 {
       			 rdb_appointment_letter_recived = document.frm_add_private_cmpy_various_form_used.rdb_appointment_letter_recived[i].value;
     		 }
   		}
	
	
	var auditor_name=$("#txt_auditor_name").val();
	}
	else
	{
	var rdb_appointment_of_auditors_form_23_b= '';
	var rdb_appointment_letter_recived= '';
	var auditor_name='';
	}
	
	
	//////////////////////////////////////////////// END FORM 23B //////////////////////////////////////////////////////
	
	

   if(roc_category == 'COMPANY CLOSER')
	{
		
	var rdb_company_closer= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_company_closer.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_company_closer[i].checked)
     		 {
       			 rdb_company_closer = document.frm_add_private_cmpy_various_form_used.rdb_company_closer[i].value;
     		 }
   		}
		
	var rdb_two_year_balance_sheet_recived= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_two_year_balance_sheet_recived.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_two_year_balance_sheet_recived[i].checked)
     		 {
       			 rdb_two_year_balance_sheet_recived = document.frm_add_private_cmpy_various_form_used.rdb_two_year_balance_sheet_recived[i].value;
     		 }
   		}
		
	var rdb_recived_annexure_a_b_c= '';
        for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_recived_annexure_a_b_c.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_recived_annexure_a_b_c[i].checked)
     		 {
       			 rdb_recived_annexure_a_b_c = document.frm_add_private_cmpy_various_form_used.rdb_recived_annexure_a_b_c[i].value;
     		 }
   		}
		
	var estimated_charges=$("#txt_estimated_charges").val();
	}
	else
	{
		var rdb_company_closer= '';
		var rdb_two_year_balance_sheet_recived= '';
		var rdb_recived_annexure_a_b_c= '';
		var estimated_charges='';
	}
	var pan_number=$("#txt_pan_number").val();
	var cust_code=$("#txt_client_code").val();
    var year=$("#txt_finacial_year").val();
	
	
	
$.post('../controller/add_private_cmpy_various_form_used.php', {fcroc_no:fcroc_no,date:date,token_no:token_no,name_of_the_company:name_of_the_company,change_address_form18_1:change_address_form18_1,change_address_form18_2:change_address_form18_2,change_address_form18_3:change_address_form18_3,change_address_form18_4:change_address_form18_4,city:city,pin_code:pin_code,state:state,

rd_din1:rd_din1,'sir_no_din1[]':sir_no_din1,'name_of_directors_din1[]':name_of_directors_din1,

rd_din4:rd_din4,'sir_no_din4[]':sir_no_din4,'name_of_directors_din4[]':name_of_directors_din4,'rdb_income_tax_pan[]':rdb_income_tax_pan,'income_tax_pan_text[]':income_tax_pan_text,'rdb_permanent_residential_address[]':rdb_permanent_residential_address,'permanent_residential_address_text[]':permanent_residential_address_text,'rdb_present_residential_address[]':rdb_present_residential_address,'present_residential_address_text[]':present_residential_address_text,


rd_change_name_of_existing_company:rd_change_name_of_existing_company,'sir_no_change_name_of_existing_company[]':sir_no_change_name_of_existing_company,'proposed_name_of_the_company[]':proposed_name_of_the_company,'state_the_significance[]':state_the_significance,

reasons_for_the_change_the_name:reasons_for_the_change_the_name,company_to_be_included_in_its_moa:company_to_be_included_in_its_moa,rd_form_1_b:rd_form_1_b,rd_recived_name_approval_letter:rd_recived_name_approval_letter,form_23_srn_number:form_23_srn_number,rd_form_18:rd_form_18,new_address:new_address,rdb_owned_by_company:rdb_owned_by_company,rdb_owned_by_director:rdb_owned_by_director,rdb_taken_on_lease_by_company:rdb_taken_on_lease_by_company,rdb_owned_by_any_other_entity:rdb_owned_by_any_other_entity,


rdb_director_appointment:rdb_director_appointment,'sir_no_director_appointment[]':sir_no_director_appointment,'name_of_director_appointment[]':name_of_director_appointment,'din_number_appointment[]':din_number_appointment,

rdb_director_cessation:rdb_director_cessation,'sir_no_cessation[]':sir_no_cessation,'director_cessation[]':director_cessation,'din_number_cessation[]':din_number_cessation,rd_form_23:rd_form_23,

rdb_alterration_in_object_clause:rdb_alterration_in_object_clause,rdb_change_of_name:rdb_change_of_name,rdb_increase_in_authorised_capital_or_no_of_members:rdb_increase_in_authorised_capital_or_no_of_members,rdb_other:rdb_other,other_form_23_text:other_form_23_text,

rd_form_2_return_allotment:rd_form_2_return_allotment,'sir_no_form2_return_allotment[]':sir_no_form2_return_allotment,'name_of_director_form2_return_allotment[]':name_of_director_form2_return_allotment,'number_of_shares_allotted[]':number_of_shares_allotted,'nominal_amount_per_share[]':nominal_amount_per_share,

rd_authorized_capital_form5:rd_authorized_capital_form5,existing_authorized_capital:existing_authorized_capital,rdb_increase_authorised_capital:rdb_increase_authorised_capital,increase_authorised_capital:increase_authorised_capital,rdb_reduce_authorised_capital:rdb_reduce_authorised_capital,reduce_authorised_capital:reduce_authorised_capital,

rdb_form8:rdb_form8,rd_creation_of_charge:rd_creation_of_charge,rdb_modification_charge:rdb_modification_charge,type_of_charge_on:type_of_charge_on,particulars_of_the_charge_holder:particulars_of_the_charge_holder,amount_secured_by_the_charge:amount_secured_by_the_charge,rate_of_interest:rate_of_interest,terms_of_payment:terms_of_payment,rdb_form_17_for_satisfaction:rdb_form_17_for_satisfaction,charge_creation_identification_no:charge_creation_identification_no,
date_of_satisfaction_charge_in_full:date_of_satisfaction_charge_in_full,final_amount_secured:final_amount_secured,rdb_appointment_of_auditors_form_23_b:rdb_appointment_of_auditors_form_23_b,rdb_appointment_letter_recived:rdb_appointment_letter_recived,auditor_name:auditor_name,rdb_company_closer:rdb_company_closer,rdb_two_year_balance_sheet_recived:rdb_two_year_balance_sheet_recived,rdb_recived_annexure_a_b_c:rdb_recived_annexure_a_b_c,estimated_charges:estimated_charges,pan_number:pan_number,cust_code:cust_code,year:year,roc_category:roc_category
}, 
function(data){
$('#error').text(data);

});
}


//end of add//////

////////////////////////////////////////////////////////Code For Upate ROC Form////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function button_enable_update_private_cmpy_various_form_used()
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

function update_private_cmpy_various_form_used()
{

    if(validate_generic_remark_compulsory()==false)
    {return false ;}
	
	button_enable_update_private_cmpy_various_form_used();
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
	
	var roc_category=$("#txt_roc_category").val();

	
	
	////////////////////////////////////// DIN 1 /////////////////////////////////////////////////////
	if(roc_category == 'DIN 1')
	{
	var rd_din1= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_din1.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_din1[i].checked)
     		 {
       			 rd_din1 = document.frm_update_private_cmpy_various_form_used.rd_din1[i].value;
     		 }
   		}


	var table = document.getElementById('dataTable_din1');
      var rowCount = table.rows.length;
		
	    
		var sir_no_din1 = new Array();
		var name_of_directors_din1 = new Array();
				
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
								
	  
	  			  sir_no_din1.push(txtBox1);
	              name_of_directors_din1.push(txtBox2);
				}	
			
	}
	else
	{
		rd_din1 = '';
		sir_no_din1 = '';
		name_of_directors_din1 = '';
    }
////////////////////////////////////// END DIN 1 /////////////////////////////////////////////////////
			
			
////////////////////////////////////// DIN 4 /////////////////////////////////////////////////////
	if(roc_category == 'DIN 4')
	{
	var rd_din4= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_din4.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_din4[i].checked)
     		 {
       			 rd_din4 = document.frm_update_private_cmpy_various_form_used.rd_din4[i].value;
     		 }
   		}
	

	var table = document.getElementById('dataTable_din4');
      var rowCount = table.rows.length;
		
	    
		var sir_no_din4 = new Array();
		var name_of_directors_din4 = new Array();
		var rdb_income_tax_pan = new Array();
		var income_tax_pan_text = new Array();
		
		var rdb_permanent_residential_address = new Array();
		var permanent_residential_address_text = new Array();
		
		var rdb_present_residential_address = new Array();
		var present_residential_address_text = new Array();
		
				
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				//var txtBox3 = row.cells[3].childNodes[0].value;
				
				
				var j = i + 1;
				
				rdb_income_tax_pan_no = '';
				var radios = document.getElementsByName('rdb_income_tax_pan'+j);
				for (var m=0; m < radios.length; m++)
  		 		{
					if (radios[m].checked)
     				{
       			 		rdb_income_tax_pan_no = radios[m].value;
     		 		}
			 
		 		}
		 
				var txtBox5 = row.cells[5].childNodes[0].value;
				
				
				rdb_permanent_residential_address_no = '';
				var radios = document.getElementsByName('rdb_permanent_residential_address'+j);
				for (var m=0; m < radios.length; m++)
  		 		{
					if (radios[m].checked)
     				{
       			 		rdb_permanent_residential_address_no = radios[m].value;
     		 		}
			 
		 		}
				
				var txtBox8 = row.cells[8].childNodes[0].value;
				
				
				rdb_present_residential_address_no = '';
				var radios = document.getElementsByName('rdb_present_residential_address'+j);
				for (var m=0; m < radios.length; m++)
  		 		{
					if (radios[m].checked)
     				{
       			 		rdb_present_residential_address_no = radios[m].value;
     		 		}
			 
		 		}
				
				
				var txtBox11 = row.cells[11].childNodes[0].value;
								
	  
	  			  sir_no_din4.push(txtBox1);
	              name_of_directors_din4.push(txtBox2);
				  rdb_income_tax_pan.push(rdb_income_tax_pan_no);
	              income_tax_pan_text.push(txtBox5);
				  rdb_permanent_residential_address.push(rdb_permanent_residential_address_no);
	              permanent_residential_address_text.push(txtBox8);
				  rdb_present_residential_address.push(rdb_present_residential_address_no);
	              present_residential_address_text.push(txtBox11);
				 
				}	
				
	}
	else
	{
		rd_din4= '';
		sir_no_din4 = '';
		name_of_directors_din4 = '';
		rdb_income_tax_pan = '';
		income_tax_pan_text = '';		
		rdb_permanent_residential_address = '';
		permanent_residential_address_text = '';		
		rdb_present_residential_address = '';
	    present_residential_address_text = '';
	}
	////////////////////////////////////// END DIN 4 /////////////////////////////////////////////////////
	
	
	////////////////////////////////////// DIN 4 /////////////////////////////////////////////////////
	if(roc_category == 'FORM 1A')
	{
	
	var rd_change_name_of_existing_company= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_change_name_of_existing_company.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_change_name_of_existing_company[i].checked)
     		 {
       			 rd_change_name_of_existing_company = document.frm_update_private_cmpy_various_form_used.rd_change_name_of_existing_company[i].value;
     		 }
   		}
	
	
	var table = document.getElementById('dataTable_change_name_of_existing_company');
      var rowCount = table.rows.length;
		
	    
		var sir_no_change_name_of_existing_company = new Array();
		var proposed_name_of_the_company = new Array();
		var state_the_significance = new Array();		
				
	           for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;							
	  
	  			  sir_no_change_name_of_existing_company.push(txtBox1);
	              proposed_name_of_the_company.push(txtBox2);
				  state_the_significance.push(txtBox3);
	              
				}	
				

	
	
	var reasons_for_the_change_the_name = $("#txt_reasons_for_the_change_the_name").val();
	var company_to_be_included_in_its_moa = $("#txt_main_objects_of_the_proposed_company_to_be_included_in_its_moa").val();
	}
	else
	{
		rd_change_name_of_existing_company= ''
		var sir_no_change_name_of_existing_company = '';
		var proposed_name_of_the_company ='';
		var state_the_significance ='';
		var reasons_for_the_change_the_name = '';
	    var company_to_be_included_in_its_moa='';
	}
	
	//////////////////////////////////////////////// END FORM 1A //////////////////////////////////////////////////////
	
	
	////////////////////////////////////// FORM 1B /////////////////////////////////////////////////////
	if(roc_category == 'FORM 1B')
	{

	var rd_form_1_b= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_form_1_b.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_form_1_b[i].checked)
     		 {
       			 rd_form_1_b = document.frm_update_private_cmpy_various_form_used.rd_form_1_b[i].value;
     		 }
   		}
		
		
	var rd_recived_name_approval_letter= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_recived_name_approval_letter.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_recived_name_approval_letter[i].checked)
     		 {
       			 rd_recived_name_approval_letter = document.frm_update_private_cmpy_various_form_used.rd_recived_name_approval_letter[i].value;
     		 }
   		}


   
	var form_23_srn_number = $("#txt_form_23_srn_number").val();
	
	}
	
	else
	{
	var rd_form_1_b= '';
	var rd_recived_name_approval_letter= '';
	var form_23_srn_number = '';
	}
	
	////////////////////////////////////////////////////////FORM 18 ////////////////////////////////////
	
	if(roc_category == 'FORM 18')
	{
    var rd_form_18= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_form_18.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_form_18[i].checked)
     		 {
       			 rd_form_18 = document.frm_update_private_cmpy_various_form_used.rd_form_18[i].value;
     		 }
   		}
		
     var new_address = $("#txt_new_address").val();
  
	var rdb_owned_by_company= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_owned_by_company.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_owned_by_company[i].checked)
     		 {
       			 rdb_owned_by_company = document.frm_update_private_cmpy_various_form_used.rdb_owned_by_company[i].value;
     		 }
   		}
		
	var rdb_owned_by_director= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_owned_by_director.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_owned_by_director[i].checked)
     		 {
       			 rdb_owned_by_director = document.frm_update_private_cmpy_various_form_used.rdb_owned_by_director[i].value;
     		 }
   		}
	
		
   
	var rdb_taken_on_lease_by_company= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_taken_on_lease_by_company.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_taken_on_lease_by_company[i].checked)
     		 {
       			 rdb_taken_on_lease_by_company = document.frm_update_private_cmpy_various_form_used.rdb_taken_on_lease_by_company[i].value;
     		 }
   		}
	
	
    var rdb_owned_by_any_other_entity= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_owned_by_any_other_entity.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_owned_by_any_other_entity[i].checked)
     		 {
       			 rdb_owned_by_any_other_entity = document.frm_update_private_cmpy_various_form_used.rdb_owned_by_any_other_entity[i].value;
     		 }
   		}
		
	}
	else
	{
	var rd_form_18= '';
	var new_address = '';
	var rdb_owned_by_company= '';
	var rdb_owned_by_director= '';
	var rdb_taken_on_lease_by_company= '';
	var rdb_owned_by_any_other_entity= '';
	}
	
	/////////////////////////////////////////// END FORM 18 ////////////////////////////////////////////////
	
	if(roc_category == 'FORM 32')
	{

	var rdb_director_appointment= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_director_appointment.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_director_appointment[i].checked)
     		 {
       			 rdb_director_appointment = document.frm_update_private_cmpy_various_form_used.rdb_director_appointment[i].value;
     		 }
   		}

      var table = document.getElementById('dataTable_director_appointment');
      var rowCount = table.rows.length;
			    
		var sir_no_director_appointment = new Array();
		var name_of_director_appointment = new Array();
		var din_number_appointment = new Array();		
				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;							
	  
	  			  sir_no_director_appointment.push(txtBox1);
	              name_of_director_appointment.push(txtBox2);
				  din_number_appointment.push(txtBox3);
	              
				}	
				
	
	
	var rdb_director_cessation= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_director_cessation.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_director_cessation[i].checked)
     		 {
       			 rdb_director_cessation = document.frm_update_private_cmpy_various_form_used.rdb_director_cessation[i].value;
     		 }
   		}
	
	var table = document.getElementById('dataTable_director_cessation');
      var rowCount = table.rows.length;
			    
		var sir_no_cessation = new Array();
		var director_cessation = new Array();
		var din_number_cessation = new Array();		
				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;							
	  
	  			  sir_no_cessation.push(txtBox1);
	              director_cessation.push(txtBox2);
				  din_number_cessation.push(txtBox3);
	              
				}	
	}
	else
	{

	 var rdb_director_appointment='';	
	 var sir_no_director_appointment='';
	 var name_of_director_appointment='';
	 var din_number_appointment='';
	 var rdb_director_cessation='';
	 var sir_no_cessation='';
	 var director_cessation='';
	 var din_number_cessation='';
	}
		
		
	////////////////////////////////////// FORM 1B /////////////////////////////////////////////////////
	if(roc_category == 'FORM 23')
	{
	var rd_form_23= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_form_23.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_form_23[i].checked)
     		 {
       			 rd_form_23 = document.frm_update_private_cmpy_various_form_used.rd_form_23[i].value;
     		 }
   		}

	var rdb_alterration_in_object_clause= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_alterration_in_object_clause.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_alterration_in_object_clause[i].checked)
     		 {
       			 rdb_alterration_in_object_clause = document.frm_update_private_cmpy_various_form_used.rdb_alterration_in_object_clause[i].value;
     		 }
   		}
	
	var rdb_change_of_name= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_change_of_name.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_change_of_name[i].checked)
     		 {
       			 rdb_change_of_name = document.frm_update_private_cmpy_various_form_used.rdb_change_of_name[i].value;
     		 }
   		}
			
			
	var rdb_increase_in_authorised_capital_or_no_of_members= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_increase_in_authorised_capital_or_no_of_members.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_increase_in_authorised_capital_or_no_of_members[i].checked)
     		 {
       			 rdb_increase_in_authorised_capital_or_no_of_members = document.frm_update_private_cmpy_various_form_used.rdb_increase_in_authorised_capital_or_no_of_members[i].value;
     		 }
   		}
			
	var rdb_other= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_other.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_other[i].checked)
     		 {
       			 rdb_other = document.frm_update_private_cmpy_various_form_used.rdb_other[i].value;
     		 }
   		}
		
	var other_form_23_text = $("#txt_other_form23").val();
	
	}
	else
	{
	var rd_form_23= '';
	var rdb_alterration_in_object_clause= '';
	var rdb_change_of_name= '';
	var rdb_increase_in_authorised_capital_or_no_of_members= '';
	var rdb_other= '';
	var other_form_23_text = '';
    }
	//////////////////////////////////////////////// END FORM 23 //////////////////////////////////////////////////////
	
	
	////////////////////////////////////// FORM 2 /////////////////////////////////////////////////////
	if(roc_category == 'FORM 2')
	{
	
	var rd_form_2_return_allotment= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_form_2_return_allotment.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_form_2_return_allotment[i].checked)
     		 {
       			 rd_form_2_return_allotment = document.frm_update_private_cmpy_various_form_used.rd_form_2_return_allotment[i].value;
     		 }
   		}
	
	var table = document.getElementById('dataTable_form2_return_allotment');
      var rowCount = table.rows.length;
			    
		var sir_no_form2_return_allotment = new Array();
		var name_of_director_form2_return_allotment = new Array();
		var number_of_shares_allotted = new Array();	
		var nominal_amount_per_share = new Array();		

				
	           for(var i=0; i<rowCount; i++)
			   {
                var row = table.rows[i];	   
	           
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[2].childNodes[0].value;
				var txtBox3 = row.cells[3].childNodes[0].value;							
	            var txtBox4 = row.cells[4].childNodes[0].value;							

	  			  sir_no_form2_return_allotment.push(txtBox1);
	              name_of_director_form2_return_allotment.push(txtBox2);
				  number_of_shares_allotted.push(txtBox3);
				  nominal_amount_per_share.push(txtBox3);
	              
				}	
	}
	else
	{
			var rd_form_2_return_allotment= '';
		var sir_no_form2_return_allotment = '';
		var name_of_director_form2_return_allotment = '';
		var number_of_shares_allotted = '';	
		var nominal_amount_per_share = '';		

     }
				
				
	//////////////////////////////////////////////// END FORM 2 //////////////////////////////////////////////////////
	
	
	////////////////////////////////////// FORM 5 /////////////////////////////////////////////////////
	if(roc_category == 'FORM 5')
	{
				
				
     var rd_authorized_capital_form5= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_authorized_capital_form5.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_authorized_capital_form5[i].checked)
     		 {
       			 rd_authorized_capital_form5 = document.frm_update_private_cmpy_various_form_used.rd_authorized_capital_form5[i].value;
     		 }
   		}
	

	var existing_authorized_capital = $("#txt_existing_authorized_capital").val();

    var rdb_increase_authorised_capital= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_increase_authorised_capital.length; i++)

  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_increase_authorised_capital[i].checked)
     		 {
       			 rdb_increase_authorised_capital = document.frm_update_private_cmpy_various_form_used.rdb_increase_authorised_capital[i].value;
     		 }
   		}
	
	var increase_authorised_capital = $("#txt_increase_authorised_capital").val();
	
	var rdb_reduce_authorised_capital= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_reduce_authorised_capital.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_reduce_authorised_capital[i].checked)
     		 {
       			 rdb_reduce_authorised_capital = document.frm_update_private_cmpy_various_form_used.rdb_reduce_authorised_capital[i].value;
     		 }
   		}
		
	var reduce_authorised_capital = $("#txt_reduce_authorised_capital").val();
 }
 else
	{
	var rd_authorized_capital_form5= '';
	var existing_authorized_capital = '';
    var rdb_increase_authorised_capital= '';
	var increase_authorised_capital = '';
	var rdb_reduce_authorised_capital= '';
	var reduce_authorised_capital = '';
	}
	
	//////////////////////////////////////////////// END FORM 5 //////////////////////////////////////////////////////
	
	
	////////////////////////////////////// FORM 8 /////////////////////////////////////////////////////
	if(roc_category == 'FORM 8')
	{
			
	
	var rdb_form8= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_form8.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_form8[i].checked)
     		 {
       			 rdb_form8 = document.frm_update_private_cmpy_various_form_used.rdb_form8[i].value;
     		 }
   		}
	
	
	var rd_creation_of_charge= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rd_creation_of_charge.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rd_creation_of_charge[i].checked)
     		 {
       			 rd_creation_of_charge = document.frm_update_private_cmpy_various_form_used.rd_creation_of_charge[i].value;
     		 }
   		}
		
	
	var rdb_modification_charge= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_modification_charge.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_modification_charge[i].checked)
     		 {
       			 rdb_modification_charge = document.frm_update_private_cmpy_various_form_used.rdb_modification_charge[i].value;
     		 }
   		}
	
	var type_of_charge_on = $("#txt_type_of_charge_on").val();
	var particulars_of_the_charge_holder = $("#txt_particulars_of_the_charge_holder").val();
	var amount_secured_by_the_charge = $("#txt_amount_secured_by_the_charge").val();
	var rate_of_interest = $("#txt_rate_of_interest").val();
	var terms_of_payment = $("#txt_terms_of_payment").val();
	
	}
	else
	{
	var rdb_form8= '';
	var rd_creation_of_charge= '';
	var rdb_modification_charge= '';
	var type_of_charge_on = '';
	var particulars_of_the_charge_holder = '';
	var amount_secured_by_the_charge = '';
	var rate_of_interest = '';
	var terms_of_payment = '';
	}
	
	
	//////////////////////////////////////////////// END FORM 8 //////////////////////////////////////////////////////
	
	
	////////////////////////////////////// FORM 17 /////////////////////////////////////////////////////
	if(roc_category == 'FORM 17')
	{
			
	
	var rdb_form_17_for_satisfaction= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_form_17_for_satisfaction.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_form_17_for_satisfaction[i].checked)
     		 {
       			 rdb_form_17_for_satisfaction = document.frm_update_private_cmpy_various_form_used.rdb_form_17_for_satisfaction[i].value;
     		 }
   		}
		
	
	var charge_creation_identification_no = $("#txt_charge_creation_identification_no").val();
	var date_of_satisfaction_charge_in_full = $("#txt_date_of_satisfaction_charge_in_full").val();
	var final_amount_secured = $("#txt_final_amount_secured").val();
	}
	else
	{
	var rdb_form_17_for_satisfaction= '';
	var charge_creation_identification_no = '';
	var date_of_satisfaction_charge_in_full = '';
	var final_amount_secured = '';
	}
	
	
	//////////////////////////////////////////////// END FORM 8 //////////////////////////////////////////////////////
	
	
	////////////////////////////////////// FORM 23B /////////////////////////////////////////////////////
	if(roc_category == 'FORM 23B')
	{
			
	
	var rdb_appointment_of_auditors_form_23_b= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_appointment_of_auditors_form_23_b.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_appointment_of_auditors_form_23_b[i].checked)
     		 {
       			 rdb_appointment_of_auditors_form_23_b = document.frm_update_private_cmpy_various_form_used.rdb_appointment_of_auditors_form_23_b[i].value;
     		 }
   		}
		
	var rdb_appointment_letter_recived= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_appointment_letter_recived.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_appointment_letter_recived[i].checked)
     		 {
       			 rdb_appointment_letter_recived = document.frm_update_private_cmpy_various_form_used.rdb_appointment_letter_recived[i].value;
     		 }
   		}
	
	
	var auditor_name=$("#txt_auditor_name").val();
	}
	else
	{
	var rdb_appointment_of_auditors_form_23_b= '';
	var rdb_appointment_letter_recived= '';
	var auditor_name='';
	}
	
	
	//////////////////////////////////////////////// END FORM 23B //////////////////////////////////////////////////////
	
	

   if(roc_category == 'COMPANY CLOSER')
	{
		
	var rdb_company_closer= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_company_closer.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_company_closer[i].checked)
     		 {
       			 rdb_company_closer = document.frm_update_private_cmpy_various_form_used.rdb_company_closer[i].value;
     		 }
   		}
		
	var rdb_two_year_balance_sheet_recived= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_two_year_balance_sheet_recived.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_two_year_balance_sheet_recived[i].checked)
     		 {
       			 rdb_two_year_balance_sheet_recived = document.frm_update_private_cmpy_various_form_used.rdb_two_year_balance_sheet_recived[i].value;
     		 }
   		}
		
	var rdb_recived_annexure_a_b_c= '';
        for (var i=0; i < document.frm_update_private_cmpy_various_form_used.rdb_recived_annexure_a_b_c.length; i++)
  		 {
   			if (document.frm_update_private_cmpy_various_form_used.rdb_recived_annexure_a_b_c[i].checked)
     		 {
       			 rdb_recived_annexure_a_b_c = document.frm_update_private_cmpy_various_form_used.rdb_recived_annexure_a_b_c[i].value;
     		 }
   		}
		
	var estimated_charges=$("#txt_estimated_charges").val();
	}
	else
	{
		var rdb_company_closer= '';
		var rdb_two_year_balance_sheet_recived= '';
		var rdb_recived_annexure_a_b_c= '';
		var estimated_charges='';
	}
	

$.post('../controller/update_private_cmpy_various_form_used.php', {fcroc_no:fcroc_no,date:date,token_no:token_no,name_of_the_company:name_of_the_company,change_address_form18_1:change_address_form18_1,change_address_form18_2:change_address_form18_2,change_address_form18_3:change_address_form18_3,change_address_form18_4:change_address_form18_4,city:city,pin_code:pin_code,state:state,

rd_din1:rd_din1,'sir_no_din1[]':sir_no_din1,'name_of_directors_din1[]':name_of_directors_din1,

rd_din4:rd_din4,'sir_no_din4[]':sir_no_din4,'name_of_directors_din4[]':name_of_directors_din4,'rdb_income_tax_pan[]':rdb_income_tax_pan,'income_tax_pan_text[]':income_tax_pan_text,'rdb_permanent_residential_address[]':rdb_permanent_residential_address,'permanent_residential_address_text[]':permanent_residential_address_text,'rdb_present_residential_address[]':rdb_present_residential_address,'present_residential_address_text[]':present_residential_address_text,


rd_change_name_of_existing_company:rd_change_name_of_existing_company,'sir_no_change_name_of_existing_company[]':sir_no_change_name_of_existing_company,'proposed_name_of_the_company[]':proposed_name_of_the_company,'state_the_significance[]':state_the_significance,

reasons_for_the_change_the_name:reasons_for_the_change_the_name,company_to_be_included_in_its_moa:company_to_be_included_in_its_moa,rd_form_1_b:rd_form_1_b,rd_recived_name_approval_letter:rd_recived_name_approval_letter,form_23_srn_number:form_23_srn_number,rd_form_18:rd_form_18,new_address:new_address,rdb_owned_by_company:rdb_owned_by_company,rdb_owned_by_director:rdb_owned_by_director,rdb_taken_on_lease_by_company:rdb_taken_on_lease_by_company,rdb_owned_by_any_other_entity:rdb_owned_by_any_other_entity,


rdb_director_appointment:rdb_director_appointment,'sir_no_director_appointment[]':sir_no_director_appointment,'name_of_director_appointment[]':name_of_director_appointment,'din_number_appointment[]':din_number_appointment,

rdb_director_cessation:rdb_director_cessation,'sir_no_cessation[]':sir_no_cessation,'director_cessation[]':director_cessation,'din_number_cessation[]':din_number_cessation,rd_form_23:rd_form_23,

rdb_alterration_in_object_clause:rdb_alterration_in_object_clause,rdb_change_of_name:rdb_change_of_name,rdb_increase_in_authorised_capital_or_no_of_members:rdb_increase_in_authorised_capital_or_no_of_members,rdb_other:rdb_other,other_form_23_text:other_form_23_text,

rd_form_2_return_allotment:rd_form_2_return_allotment,'sir_no_form2_return_allotment[]':sir_no_form2_return_allotment,'name_of_director_form2_return_allotment[]':name_of_director_form2_return_allotment,'number_of_shares_allotted[]':number_of_shares_allotted,'nominal_amount_per_share[]':nominal_amount_per_share,

rd_authorized_capital_form5:rd_authorized_capital_form5,existing_authorized_capital:existing_authorized_capital,rdb_increase_authorised_capital:rdb_increase_authorised_capital,increase_authorised_capital:increase_authorised_capital,rdb_reduce_authorised_capital:rdb_reduce_authorised_capital,reduce_authorised_capital:reduce_authorised_capital,

rdb_form8:rdb_form8,rd_creation_of_charge:rd_creation_of_charge,rdb_modification_charge:rdb_modification_charge,type_of_charge_on:type_of_charge_on,particulars_of_the_charge_holder:particulars_of_the_charge_holder,amount_secured_by_the_charge:amount_secured_by_the_charge,rate_of_interest:rate_of_interest,terms_of_payment:terms_of_payment,rdb_form_17_for_satisfaction:rdb_form_17_for_satisfaction,charge_creation_identification_no:charge_creation_identification_no,
date_of_satisfaction_charge_in_full:date_of_satisfaction_charge_in_full,final_amount_secured:final_amount_secured,rdb_appointment_of_auditors_form_23_b:rdb_appointment_of_auditors_form_23_b,rdb_appointment_letter_recived:rdb_appointment_letter_recived,auditor_name:auditor_name,rdb_company_closer:rdb_company_closer,rdb_two_year_balance_sheet_recived:rdb_two_year_balance_sheet_recived,rdb_recived_annexure_a_b_c:rdb_recived_annexure_a_b_c,estimated_charges:estimated_charges,roc_category:roc_category
}, 
function(data){
$('#error').text(data);
});
}
//end of update


//////////////////////////gmenric remark//////////////////////////////////////

function generic_remarks_for_roc()
{
	
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_generic_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	var roc_category = $("#txt_roc_category").val();
	var add_or_update = $("#txt_add_or_update").val();
	
	check_remark = document.getElementById('txt_generic_remarks').value;	 
	if(check_remark == '')
    { alert("Please Enter Remark");
  	  return false ;
	}
	else
	{
		document.getElementById('btn_generic_remarks').disabled=true;
	}
	
	$.post('../controller/generic_remarks_for_roc.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key,roc_category:roc_category, add_or_update:add_or_update}, function(data){
	
					$('#error_remark').text(data);
	});
}


////////////////////////////end of genric remark/////////////////////////////


//generic approve authorize functions
function generic_hod_for_roc()
{  
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
    var roc_category = $("#txt_roc_category").val();
	
	$.post('../controller/generic_hod_for_roc.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key,roc_category:roc_category}, function(data){
	
					$('#error').text(data);
	});
}

function generic_approve_for_roc()
{   
   
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	var roc_category = $("#txt_roc_category").val();
	
	$.post('../controller/generic_approve_for_roc.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key,roc_category:roc_category}, function(data){
	
					$('#error').text(data);
	});
}

function generic_gm_for_roc()
{   

	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	var roc_category = $("#txt_roc_category").val();
	
	$.post('../controller/generic_gm_for_roc.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key,roc_category:roc_category}, function(data){
	
					$('#error').text(data);
	});
}

function generic_authorize_for_roc()
{
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	var roc_category = $("#txt_roc_category").val();
	
	$.post('../controller/generic_authorize_for_roc.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key,roc_category:roc_category}, function(data){
	
					$('#error').text(data);
	});
}

function generic_reject_for_roc()
{
	var emp_no = $("#txt_emp_no").val();
	var date = $("#txt_date").val();
	var remarks = $("#txt_remarks").val();
	var tablename = $("#txt_tablename").val();
	var primary_field = $("#txt_primary_field").val();
	var primary_key = $("#txt_primary_key").val();
	var roc_category = $("#txt_roc_category").val();
	
	if (document.getElementById('btn_generic_authorize'))
	{	document.getElementById('btn_generic_authorize').disabled=true;	}
	else if (document.getElementById('btn_generic_gm'))
	{	document.getElementById('btn_generic_gm').disabled=true;	}
	else if (document.getElementById('btn_generic_approve'))
	{	document.getElementById('btn_generic_approve').disabled=true;	}
	document.getElementById('btn_rejection').disabled=true;
	$.post('../controller/generic_reject_for_roc.php', {emp_no:emp_no,date:date,remarks:remarks,tablename:tablename,primary_field:primary_field,primary_key:primary_key,roc_category:roc_category}, function(data){
	
					$('#error').text(data);
	});
}

//end of generic approve authorize functions



//for complete forms
function complete_forms_for_roc()
{ 
	var table_name = $("#table_name").val();
	var primary_field = $("#primary_field").val();
	var form_code = $("#form_code").val();
	$.post('../controller/complete_forms_for_roc.php', {table_name:table_name,primary_field:primary_field,form_code:form_code}, function(data){
	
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