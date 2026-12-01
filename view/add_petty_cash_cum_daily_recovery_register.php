<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
/////////////////////Calculation for Diff In Kms////////////
function calculate_diff_in_kms()
{
	
	var a= document.getElementById("txt_kms_reading_at_begin").value;
	var b= document.getElementById("txt_ksm_reading_at_end_day").value;
	var c= document.getElementById("txt_rate_applicable").value;
	
	//////////////////////chencked for kms at begin <= kms at end of day//////////////////////////
	//if(a <= b)
  //  {  
	  
	  var diff_in_kms = parseFloat(b) - parseFloat(a); 
	//}
	/*else
	{
	  alert("KMS begining is LESS THAN KMS end of day");
	  document.getElementById("txt_ksm_reading_at_end_day").value = 0;
	  
	}*/
	///////////////////////////////////////end//////////////////////////////////////////////////////
	
	diff_in_kms1 = diff_in_kms.toFixed(2);
		     if(isNaN(diff_in_kms1))
		     {
		       diff_in_kms1=0;
		     }
	
	document.getElementById("txt_difference_in_kms").value = diff_in_kms1 ;
	
	var total_travelling_amount = parseFloat(diff_in_kms1) * parseFloat(c)
	
	total_travelling_amount1 = total_travelling_amount.toFixed(2);
		     if(isNaN(total_travelling_amount1))
		     {
		       total_travelling_amount1=0;
		     }
			 
	
	document.getElementById("txt_total_travelling_amount").value = Math.round(total_travelling_amount1) ;
	
	document.getElementById('txt_total_petty_cash_expenses').value = Math.round(total_travelling_amount1);	
}

function check_kms_begin_less_kms_end()
{
  var a= document.getElementById("txt_kms_reading_at_begin").value;
  var b= document.getElementById("txt_ksm_reading_at_end_day").value;
  var diff = document.getElementById("txt_difference_in_kms").value;
  if(b <= a)
  { 	  
	  //alert("Enetr the correct kms reading");
	  alert("KMS Reading at the end of the day is greater than kms Reading at end begining ");
	  
	  diff = 0;
	  document.getElementById("txt_ksm_reading_at_end_day").value = 0;
  	  document.getElementById("txt_kms_reading_at_begin").value = 0;
	  document.getElementById("txt_difference_in_kms").value = 0;
  }
  

}

//////////////////////Calculation for Other expense amount////////////////	
function other_expenses_amount()
{	

                  /////////////for other expances/////////////
			var table = document.getElementById('dataTable_other_expenses');
		    var tot = 0;
            var rowCount = table.rows.length;
				
			for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox = row.cells[3].childNodes[0].value;
                if(txtBox=='')
				{
				txtBox=0;
				}
				var tot = parseFloat(tot) + parseFloat(txtBox);					
		        
             }
			 tot1 = tot.toFixed(2);
		     if(tot1=='')
		     {
		       tot1=0;
		     }
			 
			 ///////////////////////////end of other expences
			 
			 //////////////////////////for food allowance/////////////////////
			var table = document.getElementById('dataTable_food_allowance');
		    var tot_allowances = 0;
            var rowCount_food_allowance = table.rows.length;
				
			for(var i=0; i<rowCount_food_allowance; i++)
			{
                var row_food_allowance = table.rows[i];
				
                var txtBox_food_allowance = row_food_allowance.cells[3].childNodes[0].value;
                if(txtBox_food_allowance=='')
				{
				txtBox_food_allowance=0;
				}
				var tot_allowances = parseFloat(tot_allowances) + parseFloat(txtBox_food_allowance);	
				
             }
			 //////////////////////////end for food allowance/////////////////////
		   
		   tot_food_allowance = tot_allowances.toFixed(2);
		   if(tot_food_allowance=='')
		   {
		   tot_food_allowance=0;
		   }
		   
           document.getElementById('txt_total').value = tot1;
		   document.getElementById('txt_total_food_allownace').value = tot_food_allowance;
           var total_travelling_amount= document.getElementById("txt_total_travelling_amount").value
           var total_petty_cash_expenses= parseFloat(total_travelling_amount) +  parseFloat(tot1) +  parseFloat(tot_food_allowance);
        
           document.getElementById('txt_total_petty_cash_expenses').value = Math.round(total_petty_cash_expenses);	
}

/////////////////////////////Calculation for Checking Section///////////////////////////////
  function calculate_checking_section()
	{
	
	var a= document.getElementById("txt_disallowance_in_travellomg_amount").value;
	var b= document.getElementById("txt_disallowance_in_food_allowance").value;
	var c= document.getElementById("txt_disallowance_in_general_expenses").value;
	       if(a=='')
		   {
		   a=0;
		   }
		   if(b=='')
		   {
		   b=0;
		   }
		   if(c=='')
		   {
		   c=0;
		   }
	var total_disallowance = parseFloat(a) + parseFloat(b) + parseFloat(c); 
	
	document.getElementById("txt_total_disallowance").value = Math.round(total_disallowance) ;
	
	var total_petty_cash_expenses = document.getElementById('txt_total_petty_cash_expenses').value
	
	var total_sanctioned = parseFloat(total_petty_cash_expenses) - parseFloat(total_disallowance); 
	
	document.getElementById('txt_total_sanctioned').value = Math.round(total_sanctioned);	
	}
	//////////////////////////Calculation for Other recipt amount////////////////////////
	function other_recipts_amount()
   {	
    var table = document.getElementById('dataTable_receipts_amount');
		    var tot = 0;
            var rowCount = table.rows.length;
				
			for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox = row.cells[3].childNodes[0].value;
                if(txtBox=='')
				{
				txtBox=0;
				}
				var tot = parseFloat(tot) + parseFloat(txtBox);					
		        
             }
		   tot1 = tot.toFixed(2);
		   if(tot1=='')
		   {
		   tot1=0;
		   }
		   
           document.getElementById('txt_total_other_receipts').value = tot1;
		   
           total_petty_cash_expenses= document.getElementById('txt_total_petty_cash_expenses').value;	
		   total_disallowance = document.getElementById("txt_total_disallowance").value;
		   		    
		   opening_balace = document.getElementById('txt_opening_balance').value;
		   
		   var total_balance_available= parseFloat(tot1) + parseFloat(opening_balace);		
		   
		   if(isNaN(total_balance_available))
 		  {
				total_balance_available=0;
   		  }  
		  
		   document.getElementById('txt_total_balance_available').value = total_balance_available;
		   
		   
		  // var total_sanctioned= document.getElementById('txt_total_sanctioned').value;	 txt_total_disallowance //new changes
		  var total_sanctioned= document.getElementById('txt_total_disallowance').value;
		   var closing_balance =parseFloat(total_balance_available) - parseFloat(total_sanctioned);
		   
		    if(isNaN(closing_balance))
 		  {
				closing_balance=0;
   		  } 
		   document.getElementById('txt_closing_balance').value = closing_balance;
}



function total_balance_available()
{
		   
   total_other_receipts = document.getElementById('txt_total_other_receipts').value;
   
   opening_balace = document.getElementById('txt_opening_balance').value;
  
   var total_balance_available= parseFloat(total_other_receipts) +  parseFloat(opening_balace);
   document.getElementById('txt_total_balance_available').value = total_balance_available;
   
		   
}		
</script>

<script type="text/javascript">
function foo_peety_cash_client_vender_name() 
{ 
  /* if( typeof foo_peety_cash_client_vender_name.counter == 'undefined' ) 
   {
        foo_peety_cash_client_vender_name.counter = 1;
		alert(foo_peety_cash_client_vender_name);
    }
	foo_peety_cash_client_vender_name.counter++;*/
	foo_peety_cash_client_vender_name.counter = 0;
	var table = document.getElementById('table_peety_cash_client_vender_name_petty');
    var rowCount = table.rows.length;
	
	var table1 = document.getElementById('table_peety_cash_client_vender_name_daily');
    var rowCount1 = table1.rows.length;
	
	var foo_peety_cash_client_vender_name1 = parseInt(rowCount) + parseInt(rowCount1);
	
	for(var i=0; i<rowCount; i++)
	{
			var row = table.rows[i];
			foo_peety_cash_client_vender_name.counter++;
	}
	
	row.cells[1].childNodes[0].value = foo_peety_cash_client_vender_name1;
	row.cells[2].childNodes[0].setAttribute("id", "txt_cust_name"+foo_peety_cash_client_vender_name.counter);
	row.cells[3].childNodes[0].setAttribute("id", "txt_client_supplier_vendor_name_petty_cash"+foo_peety_cash_client_vender_name.counter);
	row.cells[4].childNodes[0].setAttribute("id", "txt_contact_number_petty_cash"+foo_peety_cash_client_vender_name.counter);
	
	row.cells[2].childNodes[0].setAttribute("name", "txt_cust_name"+foo_peety_cash_client_vender_name.counter);
	row.cells[3].childNodes[0].setAttribute("name", "txt_client_supplier_vendor_name_petty_cash"+foo_peety_cash_client_vender_name.counter);
	row.cells[4].childNodes[0].setAttribute("name", "txt_contact_number_petty_cash"+foo_peety_cash_client_vender_name.counter);
}

function addRow_peety_cash_client_vender_name(tableID) 
{
		    var table = document.getElementById(tableID);
 
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);
 
            var colCount = table.rows[0].cells.length;
 
            for(var i=0; i<colCount; i++) {
 
                var newcell = row.insertCell(i);
 
                newcell.innerHTML = table.rows[0].cells[i].innerHTML;
                //alert(newcell.childNodes);
                switch(newcell.childNodes[0].type) {
                    case "text":
                            newcell.childNodes[0].value = "";
                            break;
                    case "checkbox":
                            newcell.childNodes[0].checked = false;
                            break;
                    case "select-one":
                            newcell.childNodes[0].selectedIndex = 0;
                            break;
                }
            }foo_peety_cash_client_vender_name();
}
 
function delete_peety_cash_client_vender_name(tableID) 
{
            try 
			{
            var table = document.getElementById(tableID);
            var rowCount = table.rows.length;
 
            for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
                var chkbox = row.cells[0].childNodes[0];
                if(null != chkbox && true == chkbox.checked) {
                    if(rowCount <= 1) {
                        alert("Cannot delete all the rows.");
                        break;
                    }
                    table.deleteRow(i);
                    rowCount--;
                    i--;
                }
 
            }
            }catch(e) {
                alert(e);
            }
        }
</script>

<!--/////////////////////////////////////////////////////////direct to petty cash////////////////////////////////////// -->


<script type="text/javascript">
function foo() 
{
    if( typeof foo.counter == 'undefined' ) 
	{
        foo.counter = 1;
    }
    foo.counter++;
	var table = document.getElementById('table_direct_to_petty_cash');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
    row.cells[1].childNodes[0].value = foo.counter;
	row.cells[2].childNodes[0].setAttribute("id", "txt_cust_name"+foo.counter);
	row.cells[3].childNodes[0].setAttribute("id", "txt_client_name_petty_cash_direct"+foo.counter);
	row.cells[4].childNodes[0].setAttribute("id", "txt_contact_no_petty_cash_direct"+foo.counter);
	//alert(foo.counter);
}


function addRow_direct_to_petty_cash(tableID) 
{		
 
            var table = document.getElementById(tableID);
 
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);
 
            var colCount = table.rows[0].cells.length;
 
            for(var i=0; i<colCount; i++) {
 
                var newcell = row.insertCell(i);
 
                newcell.innerHTML = table.rows[0].cells[i].innerHTML;
                //alert(newcell.childNodes);
                switch(newcell.childNodes[0].type) {
                    case "text":
                            newcell.childNodes[0].value = "";
                            break;
                    case "checkbox":
                            newcell.childNodes[0].checked = false;
                            break;
                    case "select-one":
                            newcell.childNodes[0].selectedIndex = 0;
                            break;
                }
            }foo();
        }
 

function delete_direct_to_petty_cash(tableID) 
{
            try {
            var table = document.getElementById(tableID);
            var rowCount = table.rows.length;
 
            for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
                var chkbox = row.cells[0].childNodes[0];
                if(null != chkbox && true == chkbox.checked) {
                    if(rowCount <= 1) {
                        alert("Cannot delete all the rows.");
                        break;
                    }
                    table.deleteRow(i);
                    rowCount--;
                    i--;
                }
 
            }
            }catch(e) {
                alert(e);
            }
}		
	
	</script>
	

<!--/////////////////////////////////////////////////////////end direct to petty cash////////////////////////////////////// -->

<script type="text/javascript">
function foo_other_expenses() 
{
    if( typeof foo_other_expenses.counter == 'undefined' ) {
        foo_other_expenses.counter = 1;
    }
    foo_other_expenses.counter++;
	var table = document.getElementById('dataTable_other_expenses');
 
    var rowCount = table.rows.length;
			
		for(var i=0; i<rowCount; i++)
	{
	var row = table.rows[i];
		//document.write(foo.counter+"<br />");
	}
	row.cells[1].childNodes[0].value = foo_other_expenses.counter;
}
function addRow_other_expenses(tableID) 
{
		    var table = document.getElementById(tableID);
 
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);
 
            var colCount = table.rows[0].cells.length;
 
            for(var i=0; i<colCount; i++) {
 
                var newcell = row.insertCell(i);
 
                newcell.innerHTML = table.rows[0].cells[i].innerHTML;
                //alert(newcell.childNodes);
                switch(newcell.childNodes[0].type) {
                    case "text":
                            newcell.childNodes[0].value = "";
                            break;
                    case "checkbox":
                            newcell.childNodes[0].checked = false;
                            break;
                    case "select-one":
                            newcell.childNodes[0].selectedIndex = 0;
                            break;
                }
            }foo_other_expenses();
}
 
function deleteRow_other_expenses(tableID) 
{
            try 
			{
            var table = document.getElementById(tableID);
            var rowCount = table.rows.length;
 
            for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
                var chkbox = row.cells[0].childNodes[0];
                if(null != chkbox && true == chkbox.checked) {
                    if(rowCount <= 1) {
                        alert("Cannot delete all the rows.");
                        break;
                    }
                    table.deleteRow(i);
                    rowCount--;
                    i--;
                }
 
            }
            }catch(e) {
                alert(e);
            }
        }
</script>





<script type="text/javascript">
function foo_food_allowance() 
{
    if( typeof foo_food_allowance.counter == 'undefined' ) {
        foo_food_allowance.counter = 1;
    }
    foo_food_allowance.counter++;
	var table = document.getElementById('dataTable_food_allowance');
 
    var rowCount = table.rows.length;
			
		for(var i=0; i<rowCount; i++)
	{
	var row = table.rows[i];
		//document.write(foo.counter+"<br />");
	}
	row.cells[1].childNodes[0].value = foo_food_allowance.counter;
}
function addRow_food_allowance(tableID) 
{
		    var table = document.getElementById(tableID);
 
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);
 
            var colCount = table.rows[0].cells.length;
 
            for(var i=0; i<colCount; i++) {
 
                var newcell = row.insertCell(i);
 
                newcell.innerHTML = table.rows[0].cells[i].innerHTML;
                //alert(newcell.childNodes);
                switch(newcell.childNodes[0].type) {
                    case "text":
                            newcell.childNodes[0].value = "";
                            break;
                    case "checkbox":
                            newcell.childNodes[0].checked = false;
                            break;
                    case "select-one":
                            newcell.childNodes[0].selectedIndex = 0;
                            break;
                }
            }foo_food_allowance();
}
 
function deleteRow_food_allowance(tableID) 
{
            try 
			{
            var table = document.getElementById(tableID);
            var rowCount = table.rows.length;
 
            for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
                var chkbox = row.cells[0].childNodes[0];
                if(null != chkbox && true == chkbox.checked) {
                    if(rowCount <= 1) {
                        alert("Cannot delete all the rows.");
                        break;
                    }
                    table.deleteRow(i);
                    rowCount--;
                    i--;
                }
 
            }
            }catch(e) {
                alert(e);
            }
        }
</script>




<script type="text/javascript">
function foo_receipts_amount() 
{
    if( typeof foo_receipts_amount.counter == 'undefined' ) {
        foo_receipts_amount.counter = 1;
    }
    foo_receipts_amount.counter++;
	var table = document.getElementById('dataTable_receipts_amount');
 
    var rowCount = table.rows.length;
			
		for(var i=0; i<rowCount; i++)
	{
	var row = table.rows[i];
		//document.write(foo.counter+"<br />");
	}
	row.cells[1].childNodes[0].value = foo_receipts_amount.counter;
}
function addRow_receipts_amount(tableID) 
{
		    var table = document.getElementById(tableID);
 
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);
 
            var colCount = table.rows[0].cells.length;
 
            for(var i=0; i<colCount; i++) {
 
                var newcell = row.insertCell(i);
 
                newcell.innerHTML = table.rows[0].cells[i].innerHTML;
                //alert(newcell.childNodes);
                switch(newcell.childNodes[0].type) {
                    case "text":
                            newcell.childNodes[0].value = "";
                            break;
                    case "checkbox":
                            newcell.childNodes[0].checked = false;
                            break;
                    case "select-one":
                            newcell.childNodes[0].selectedIndex = 0;
                            break;
                }
            }foo_receipts_amount();
}
 
function deleteRow_receipts_amount(tableID) 
{
            try 
			{
            var table = document.getElementById(tableID);
            var rowCount = table.rows.length;
 
            for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
                var chkbox = row.cells[0].childNodes[0];
                if(null != chkbox && true == chkbox.checked) {
                    if(rowCount <= 1) {
                        alert("Cannot delete all the rows.");


                        break;
                    }
                    table.deleteRow(i);
                    rowCount--;
                    i--;
                }
 
            }
            }catch(e) {
                alert(e);
            }
}
		
		
		
////////////////////////////////validation of integer/////////////////////////////////////


function validation_integer_kms(id)
{	
    var kms_reading_at_begin = document.getElementById('txt_kms_reading_at_begin').value;
	var ksm_reading_at_end_day = document.getElementById('txt_ksm_reading_at_end_day').value;
	var rate_applicable = document.getElementById('txt_rate_applicable').value;
	var disallowance_in_travellomg_amount = document.getElementById('txt_disallowance_in_travellomg_amount').value;
	var disallowance_in_food_allowance = document.getElementById('txt_disallowance_in_food_allowance').value;
	var disallowance_in_general_expenses = document.getElementById('txt_disallowance_in_general_expenses').value; 
	var opening_balance = document.getElementById('txt_opening_balance').value; 	
	if(id == 'txt_kms_reading_at_begin')
	{
	  if(isNaN(kms_reading_at_begin)) 
	  { 
	    alert("Invalid data format.\nOnly numbers are allowed."); 
		document.getElementById('txt_kms_reading_at_begin').value = '';
		myForm.txt_myField.focus(); 					
		return (false); 
	  }
	}
    else if(id == 'txt_ksm_reading_at_end_day')
	{
	  if(isNaN(ksm_reading_at_end_day)) 
	  { 
	    alert("Invalid data format.\nOnly numbers are allowed."); 
		document.getElementById('txt_ksm_reading_at_end_day').value = '';
		myForm.txt_myField.focus(); 					
		return (false); 
	  }
	}
	else if(id == 'txt_rate_applicable')
	{
	  if(isNaN(rate_applicable)) 
	  { 
	    alert("Invalid data format.\nOnly numbers are allowed."); 
		document.getElementById('txt_rate_applicable').value = '';
		myForm.txt_myField.focus(); 					
		return (false); 
	  }
	}
	else if(id == 'txt_disallowance_in_travellomg_amount')
	{
	  if(isNaN(disallowance_in_travellomg_amount)) 
	  { 
	    alert("Invalid data format.\nOnly numbers are allowed."); 
		document.getElementById('txt_disallowance_in_travellomg_amount').value = '';
		myForm.txt_myField.focus(); 					
		return (false); 
	  }
	}
	else if(id == 'txt_disallowance_in_food_allowance')
	{
	  if(isNaN(disallowance_in_food_allowance)) 
	  { 
	    alert("Invalid data format.\nOnly numbers are allowed."); 
		document.getElementById('txt_disallowance_in_food_allowance').value = '';
		myForm.txt_myField.focus(); 					
		return (false); 
	  }
	}
	else if(id == 'txt_disallowance_in_general_expenses')
	{
	  if(isNaN(disallowance_in_general_expenses)) 
	  { 
	    alert("Invalid data format.\nOnly numbers are allowed."); 
		document.getElementById('txt_disallowance_in_general_expenses').value = '';
		myForm.txt_myField.focus(); 					
		return (false); 
	  }
	}
	else if(id == 'txt_opening_balance')
	{
	  if(isNaN(opening_balance)) 
	  { 
	    alert("Invalid data format.\nOnly numbers are allowed."); 
		document.getElementById('txt_opening_balance').value = '';
		myForm.txt_myField.focus(); 					
		return (false); 
	  }
	}
		/*var table = document.getElementById('table_daily_recovery_register');
		var net_amount = 0;
		var rowCount = table.rows.length;
			
			for(var i=0; i<rowCount; i++) 
			{
			var row = table.rows[i];
			var txtBox_recover_amount = row.cells[5].childNodes[0].value;
			if(isNaN(txtBox_recover_amount)) 
			   { 
				 alert("Invalid data format.\nOnly numbers are allowed."); 
				 row.cells[5].childNodes[0].value = '';
				 myForm.txt_myField.focus(); 					
				 return (false); 
			   }
			}*/
								
}	
		
		
function validation_integer_other_expences()
{	
	var table = document.getElementById('dataTable_other_expenses');
	var rowCount = table.rows.length;
		
		for(var i=0; i<rowCount; i++) 
		{
		var row = table.rows[i];
		var txtBox_amount = row.cells[3].childNodes[0].value;
		if(isNaN(txtBox_amount)) 
		   { 
			 alert("Invalid data format.\nOnly numbers are allowed."); 
			 row.cells[3].childNodes[0].value = '';
			 myForm.txt_myField.focus(); 					
			 return (false); 
		   }
		}
								
}	

function validation_integer_food_allowance()
{	
	var table = document.getElementById('dataTable_food_allowance');
	var rowCount = table.rows.length;
		
		for(var i=0; i<rowCount; i++) 
		{
		var row = table.rows[i];
		var txtBox_amount = row.cells[3].childNodes[0].value;
		if(isNaN(txtBox_amount)) 
		   { 
			 alert("Invalid data format.\nOnly numbers are allowed."); 
			 row.cells[3].childNodes[0].value = '';
			 myForm.txt_myField.focus(); 					
			 return (false); 
		   }
		}
								
}
		
function validation_integer_receipts()
{	
	var table = document.getElementById('dataTable_receipts_amount');
	var rowCount = table.rows.length;
		
		for(var i=0; i<rowCount; i++) 
		{
		var row = table.rows[i];
		var txtBox_amount = row.cells[3].childNodes[0].value;
		if(isNaN(txtBox_amount)) 
		   { 
			 alert("Invalid data format.\nOnly numbers are allowed."); 
			 row.cells[3].childNodes[0].value = '';
			 myForm.txt_myField.focus(); 					
			 return (false); 
		   }
		}
								
}
		
//////////////////////////////////////end of integer validation  /////////////////////////////////
		
</script>

<script type="text/javascript" src="../jquery.js"></script> 
<script type="text/javascript" src="../script.js"></script>
<script type='text/javascript' src='../js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="../js/jquery.autocomplete.css" />
<script type="text/javascript">
function show_client_phone_number(id)
{
	var id1 = id.substring(13);
	$("#"+id+"").autocomplete("get_list_client_petty_cash_phone_number.php", {	   
		width: 200,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#"+id+"").result(function(event, data, formatted) {
       // alert(data[2]);
		//alert(data[1]);
	
	var client_code = data[1] ;
	//alert(data[1]);

		$("#txt_client_supplier_vendor_name_petty_cash"+id1).val(data[1]);		
		$("#txt_contact_number_petty_cash"+id1).val(data[2]);
		//$("#txt_customer_name1").val(data[1]);
		
	});
}

function show_client_phone_direct_petty_cash(id)
{
    var id1 = id.substring(13);
	$("#"+id+"").autocomplete("get_list_client_petty_cash_phone_number.php", {
		width: 260,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#"+id+"").result(function(event, data, formatted) {
		var client_code = data[1];
		$("#txt_client_name_petty_cash_direct"+id1).val(data[1]);		
		$("#txt_contact_no_petty_cash_direct"+id1).val(data[2]);
		//$("#txt_customer_name1").val(data[1]);
		
	});
}
</script> 

<script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" />
<style type="text/css">
	body { background: #fff; color: #333; font-family: helvetica, arial, sans-serif; margin: 30px; font-size: 15px;  }
	h1, h2, h3 { color: #000; }
	h2, h3 { margin: 30px 0 10px 0; }
	h2:first-child, h3:first-child { margin-top: 0; }
	p, .p { margin: 10px 0 20px 0; }
	input.time, input.date { font-size: 13px; }
	input.time { width: 80px; }
	input.date { width: 90px; }
	a { color: #00f; }
	h1 a { color: #000; }
	image { border: 0; }

	.example { border: 1px solid #ddd; background: #f4f4f4; padding: 10px; margin: 10px 0 30px 0; }
	.example h3 { margin: 0 0 10px 0; }
	.example p { margin: 20px 0 0 0; }

	.code { font-family: Consolas, Monaco, "Courier New", Courier; margin: 20px 0 0 0; background: #333; }

	#container { margin: 0 auto; width: 700px; }
	h1 { font-size: 3.8em; color: #000; margin: 0 0 35px 0; }
	h1 .small { font-size: 0.4em; }*/
	h1 a { text-decoration: none }*/
	h2 { font-size: 1.5em; color: #000; }
	.byline { font-size: 1.5em; font-weight: bold; margin: 20px 0 0 0; }
	.byline a { text-decoration: none; }
	.description { font-size: 1.2em; margin: 20px 0 40px 0; font-style: italic;}
	#download { float: right; padding-top: 35px; }
	pre { background: #000; color: #fff; padding: 15px;}
	hr { border: 0; width: 80%; border-bottom: 1px solid #aaa}
	.footer { text-align:center; padding-top:30px; font-style: italic; }

	div.ui-datepicker { font-size: 11px; }
  </style>
	
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>PETTY CASH CUM DAILY RECOVERY REGISTER</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <!--  <script type="text/javascript" src="../jquery.js"></script> -->

   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
</head>
<body>
<div id="art-page-background-middle-texture">
<div id="art-page-background-glare-wrapper">
    <div id="art-page-background-glare"></div>
</div>
<div id="art-main">
    <div class="cleared reset-box"></div>
    <div class="art-box art-sheet">
        <div class="art-box-body art-sheet-body">
            <div class="art-header">
                <div class="art-logo">
<?php include('generic_logout.php'); ?>                                           </div>
                
            </div>
            <div class="cleared reset-box"></div>
<div class="art-bar art-nav">
<div class="art-nav-outer">

</div>
</div>
<div class="cleared reset-box"></div>
<div class="art-layout-wrapper">
     
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
                                <div class="art-postmetadataheader">
                                        <!--<h2 class="art-postheader"><center>Update Daily Recovery Register</center>
                                        </h2> -->
                                                                            </div>
                                <div class="art-postcontent">
								
<?php

$count = 0;
$sql=mysql_query("SELECT pccdrr_no from petty_cash_cum_daily_recovery_register");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'PCC'.$var;
$date =date('d-m-Y');

?>

<form name="frm_add_petty_cash_cum_daily_recovery_register" action="#" method="post" id="frm_add_petty_cash_cum_daily_recovery_register">

<center><table align="center" border="1" width="900">
<tr><td colspan="4"><h2><center>PETTY CASH CUM DAILY RECOVERY REGISTER</center></h2><center><a href="petty_cash_daily_dashoboard.php"><p align="center" style="color:#A23C0B"><b>Home</b></p></a></center></td></tr>


<tr><td ><label><b>PCCDRR No.<font color="#FF0000">*</font></b></label> <input type="text" name="txt_pccdrr_no" id="txt_pccdrr_no" size="10"  disabled="disabled" value="<?php echo $code; ?>"/>
</td>
<td>
<b>DATE <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo $date; ?>" disabled="disabled" /></td>
<td colspan="4">
<b>CREATED BY<font color="#FF0000">*</font></b>
<select name="cmb_created_by" id="cmb_created_by" style="width:200x" disabled="disabled">
	<?php 
	    
	    $sq_emp_name = mysql_query("select emp_name,emp_no from emp where emp_no = '$_SESSION[emp_number]'");
	    $row_emp_name = mysql_fetch_assoc($sq_emp_name);
	    echo "<option selected='selected' value='$row_emp_name[emp_no]'>$row_emp_name[emp_name]</option>";		
		/*$sql_assigned_to = mysql_query("select emp_no,emp_name from emp where status!='disabled' and $_SESSION[emp_no]");
		while($res_assigned_to = mysql_fetch_assoc($sql_assigned_to))
		{
			echo "<option value='$res_assigned_to[emp_no]'>$res_assigned_to[emp_name]: $res_assigned_to[emp_no] </option>";
		}*/
	?>
</select>
</td>
</tr>
</table></center>


	

<?php

///////////////////////////////////////////////// to show date of daily recovery register///////////////////////////////////////////////////////////

if(isset($_POST['txt_origin_daily_recovery']))    ////////////////to check the come form daily recovery
{   
    $i=1;
	?>
										<!-- DAILY RECOVERY REGISTER CLIENT NAME -->
	<center><table width="900" border="1">
	<input type="text" name="txt_petty_cash_get_pass" id="txt_petty_cash_get_pass" size="10" value="from_daily_recovery" style="display:none"/>
	<tr><td colspan="15"><b><center>DAILY RECOVERY REGISTER CLIENT NAME</center></b></td></tr>
	<tr><td width="65"><font size="-2"><b><center>Sr.No</center></b></font></td><td width="136"><font size="-2"><b><center>CLIENT/SUPPLIER VENDOR NAME</center></b></font></td><td width="95"><font size="-2"><b><center>CONTACT NUMBER</center></b></font></td><td width="108"><font size="-2"><b><center>PURPOSE</center></b></font></td><td width="56"><font size="-2"><b><center>TIME</center></b></font></td><td width="90"><font size="-2"><b><center>AREA</center></b></font></td><td width="185"><font size="-2"><b><center>REMARKS</center></b></font></td><td><font size="-2"><b><center>KMS WORKING</center></b></font></td></tr>
	</table></center>
	
	<center><table width="900" id="table_peety_cash_client_vender_name_daily" border="1">
	<?php
	$sql5 = mysql_query("select client_supplier_vendor_name,purpose,remark from commitment_of_daily_recovery_register_details where drr_no='$_POST[txt_drr_no_for_petty_cash]' order by sir_no_drr");
	while($row_h = mysql_fetch_assoc($sql5))
		{
		$sql_client_supplier_vendor = mysql_query("select cust_name,cust_code,phone_no from customer_master where cust_code='$row_h[client_supplier_vendor_name]'");
		while($res_client_supplier_vendor = mysql_fetch_assoc($sql_client_supplier_vendor))
		{ 
		?>
		
		<tr><TD width="3"><INPUT type="checkbox" name="chk[]" /></TD>
		<td width="5"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $i ?>" disabled="disabled" /></td>
		<td width="60"><input type="text"  name="txt_cust_name_to_show" id="txt_cust_name_to_show" size="11" disabled="disabled" value="<?php echo $res_client_supplier_vendor['cust_name'];   ?>"  title="<?php echo $res_client_supplier_vendor['cust_name'];?>"/></td> 
		<td width="5"><input type="text"  name="txt_client_supplier_vendor_name" id="txt_client_supplier_vendor_name" size="1" disabled="disabled" value="<?php echo $res_client_supplier_vendor['cust_code'];?>" />
		</td>
		<td width="56"><input type="text" name="txt_contact_number" id="txt_contact_number" size="11" value="<?php echo $res_client_supplier_vendor['phone_no']; ?>" disabled="disabled" title="<?php echo $res_client_supplier_vendor['phone_no'];}?>"/></td>
		<td width="50"><input type="text" name="txt_purpose" id="txt_purpose" size="14" value="<?php echo $row_h['purpose']; ?>" title="<?php echo $row_h['purpose'];?>"/></td>
		
		<!--///////////////////////////////////////////////// end to show date of daily recovery register/////////////////////////////////////////////////////////// -->
		<td width="39"><input type="text" name="txt_time_daily" id="txt_time_daily" size="4" /></td>
		<td width="48"><input type="text" name="txt_area_daily" id="txt_area_daily" size="10" /></td>
		<td width="95"><input type="text" name="txt_remark_daily" id="txt_remark_daily" size="28" value="<?php echo $row_h['remark']; ?>"/></td>
		<td width=""><input type="text" name="txt_kms_working_daily" id="txt_kms_working_daily" size="15"/></td>		
		</tr>
		
		<?php
		$i=$i+1 ;
	}
	?>
</table></center>
<center><table width="900" border="1">
<input type="text" name="txt_temp_link_for_petty_cash_client" id="txt_temp_link_for_petty_cash_client" size="17" value="direct_petty_cash" style="display:none"/>
<tr><td colspan="8"><b><center>PETTY CASH CLIENT NAME</center></b></td></tr>
<tr><td colspan="8">
<INPUT type="button" value="Add Row" onClick="addRow_peety_cash_client_vender_name('table_peety_cash_client_vender_name_petty')"/>
<INPUT type="button" value="Delete Row" onClick="delete_peety_cash_client_vender_name('table_peety_cash_client_vender_name_petty')"/>
</td></tr>
<tr><td width="65"><font size="-2"><b><center>Sr.No</center></b></font></td><td width="136"><font size="-2"><b><center>CLIENT/SUPPLIER VENDOR NAME</center></b></font></td><td width="95"><font size="-2"><b><center>CONTACT NUMBER</center></b></font></td><td width="108"><font size="-2"><b><center>PURPOSE</center></b></font></td><td width="56"><font size="-2"><b><center>TIME</center></b></font></td><td width="90"><font size="-2"><b><center>AREA</center></b></font></td><td width="185"><font size="-2"><b><center>REMARKS</center></b></font></td><td><font size="-2"><b><center>KMS WORKING</center></b></font></td></tr>
</table></center>

<center><table width="900" id="table_peety_cash_client_vender_name_petty" border="1">
<tr><TD width="3"><INPUT type="checkbox" name="chk[]" /></TD>
<td width="5"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="<?php echo $i ;?>" disabled="disabled" /></td>
<td width="60"><input type="text"  name="txt_cust_name1" id="txt_cust_name1" size="11" onkeyup="show_client_phone_number(this.id)"/></td> 
<td width="5"><input type="text"  name="txt_client_supplier_vendor_name_petty_cash1" id="txt_client_supplier_vendor_name_petty_cash1" size="1" disabled="disabled" />
</td>
<td width="56"><input type="text" name="txt_contact_number_petty_cash1" id="txt_contact_number_petty_cash1" size="11" disabled="disabled"/></td>
<td width="50"><input type="text" name="txt_purpose" id="txt_purpose" size="14" /></td>
<td width="39"><input type="text" name="txt_time" id="txt_time" size="4" /></td>
<td width="48"><input type="text" name="txt_area" id="txt_area" size="10" /></td>
<td width="95"><input type="text" name="txt_remark" id="txt_remark" size="28" /></td>
<td width=""><input type="text" name="txt_kms_working" id="txt_kms_working" size="15"/></td>
<!--<td width="" style="display:none"><input type="text" name="txt_link" id="txt_link" size="17" value="direct_petty_cash"/></td>
 --></tr>
</table></center>

 														<!-- to pass in ajax -->
														
<center><table width="900" border="1" style="display:none">
<input type="text" name="txt_petty_cash_get_pass" id="txt_petty_cash_get_pass" size="10" value="direct_petty_cash" style="display:none"/>
<tr><td colspan="8"><b><center>PETTY CASH CLIENT NAME</center></b></td></tr>
<tr><td colspan="8">
<INPUT type="button" value="Add Row" onClick="addRow_direct_to_petty_cash('table_direct_to_petty_cash')"/>
<INPUT type="button" value="Delete Row" onClick="delete_direct_to_petty_cash('table_direct_to_petty_cash')"/>
</td></tr><!--<tr><td width="65"><font size="-2"><b><center>Sr.No</center></b></font></td><td width="136"><font size="-2"><b><center>CLIENT/SUPPLIER VENDOR NAME</center></b></font></td><td width="95"><font size="-2"><b><center>CONTACT NUMBER</center></b></font></td><td width="108"><font size="-2"><b><center>PURPOSE</center></b></font></td><td width="56"><font size="-2"><b><center>TIME</center></b></font></td><td width="90"><font size="-2"><b><center>AREA</center></b></font></td><td width="185"><font size="-2"><b><center>REMARKS</center></b></font></td><td><font size="-2"><b><center>KMS WORKING</center></b></font></td></tr>
</table></center> -->

<center><table width="900" id="table_direct_to_petty_cash" border="1" style="display:none">

<tr><TD width="3"><INPUT type="checkbox" name="chk[]" /></TD>
<td width="5"><input type="text" name="txt_sir_no_direct" id="txt_sir_no_direct" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width="60"><input type="text"  name="txt_cust_name1" id="txt_cust_name1" size="11" onkeyup="show_client_phone_direct_petty_cash(this.id)"/></td> 
<td width="5"><input type="text"  name="txt_client_name_petty_cash_direct1" id="txt_client_name_petty_cash_direct1" size="1" disabled="disabled" /></td>
<td width="56"><input type="text" name="txt_contact_no_petty_cash_direct1" id="txt_contact_no_petty_cash_direct1" size="11" disabled="disabled"/></td>
<td width="50"><input type="text" name="txt_purpose_direct" id="txt_purpose_direct" size="14" /></td>
<td width="39"><input type="text" name="txt_time_direct" id="txt_time_direct" size="4" /></td>
<td width="48"><input type="text" name="txt_area_direct" id="txt_area_direct" size="10" /></td>
<td width="95"><input type="text" name="txt_remark_direct" id="txt_remark_direct" size="28" /></td>
<td width=""><input type="text" name="txt_kms_working_direct" id="txt_kms_working_direct" size="15"/></td></tr>
</table></center>

                                           <!-- end to pass in ajax -->


	<?php
}
else
{
?>
						<!-- Direct to petty cash -->
<center><table width="900" border="1">
<input type="text" name="txt_petty_cash_get_pass" id="txt_petty_cash_get_pass" size="10" value="direct_petty_cash" style="display:none"/>
<input type="text" name="txt_temp_link_for_petty_cash_client" id="txt_temp_link_for_petty_cash_client" size="17" value="" style="display:none"/>
<tr><td colspan="8"><b><center>PETTY CASH CLIENT NAME</center></b></td></tr>
<tr><td colspan="8">
<INPUT type="button" value="Add Row" onClick="addRow_direct_to_petty_cash('table_direct_to_petty_cash')"/>
<INPUT type="button" value="Delete Row" onClick="delete_direct_to_petty_cash('table_direct_to_petty_cash')"/>
</td></tr>
<tr><td width="65"><font size="-2"><b><center>Sr.No</center></b></font></td><td width="136"><font size="-2"><b><center>CLIENT/SUPPLIER VENDOR NAME<font color="#FF0000">*</font></center></b></font></td><td width="95"><font size="-2"><b><center>CONTACT NUMBER</center></b></font></td><td width="108"><font size="-2"><b><center>PURPOSE</center></b></font></td><td width="56"><font size="-2"><b><center>TIME</center></b></font></td><td width="90"><font size="-2"><b><center>AREA</center></b></font></td><td width="185"><font size="-2"><b><center>REMARKS</center></b></font></td><td><font size="-2"><b><center>KMS WORKING</center></b></font></td></tr>
</table></center>

<center><table width="900" id="table_direct_to_petty_cash" border="1">
<tr><TD width="3"><INPUT type="checkbox" name="chk[]" /></TD>
<td width="5"><input type="text" name="txt_sir_no_direct" id="txt_sir_no_direct" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width="60"><input type="text"  name="txt_cust_name1" id="txt_cust_name1" size="11" onkeyup="show_client_phone_direct_petty_cash(this.id)"/></td> 
<td width="5"><input type="text"  name="txt_client_name_petty_cash_direct1" id="txt_client_name_petty_cash_direct1" size="1" disabled="disabled" /></td>
<td width="56"><input type="text" name="txt_contact_no_petty_cash_direct1" id="txt_contact_no_petty_cash_direct1" size="11" disabled="disabled"/></td>
<td width="50"><input type="text" name="txt_purpose_direct" id="txt_purpose_direct" size="14" /></td>
<td width="39"><input type="text" name="txt_time_direct" id="txt_time_direct" size="4" /></td>
<td width="48"><input type="text" name="txt_area_direct" id="txt_area_direct" size="10" /></td>
<td width="95"><input type="text" name="txt_remark_direct" id="txt_remark_direct" size="28" /></td>
<td width=""><input type="text" name="txt_kms_working_direct" id="txt_kms_working_direct" size="15"/></td></tr>
</table></center>

										
										
										<!-- to pass in ajax-->
										
										
<center><table width="900" border="1" style="display:none">
	<!--<tr><td colspan="15"><b><center>DAILY RECOVERY REGISTER CLIENT NAME</center></b></td></tr>
	<tr><td width="65"><font size="-2"><b><center>Sr.No</center></b></font></td><td width="136"><font size="-2"><b><center>CLIENT/SUPPLIER VENDOR NAME</center></b></font></td><td width="95"><font size="-2"><b><center>CONTACT NUMBER</center></b></font></td><td width="108"><font size="-2"><b><center>PURPOSE</center></b></font></td><td width="56"><font size="-2"><b><center>TIME</center></b></font></td><td width="90"><font size="-2"><b><center>AREA</center></b></font></td><td width="185"><font size="-2"><b><center>REMARKS</center></b></font></td><td><font size="-2"><b><center>KMS WORKING</center></b></font></td></tr> -->
	</table></center>
	
	<center><table width="900" id="table_peety_cash_client_vender_name_daily" border="1" style="display:none">
			
		<tr><TD width="3"><INPUT type="checkbox" name="chk[]" /></TD>
		<td width="5"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
		<td width="60"><input type="text"  name="txt_cust_name_to_show" id="txt_cust_name_to_show" size="11" disabled="disabled"/></td> 
		<td width="5">
		<input type="text"  name="txt_client_supplier_vendor_name" id="txt_client_supplier_vendor_name" size="1" disabled="disabled"  />
		</td>
		<td width="56"><input type="text" name="txt_contact_number" id="txt_contact_number" size="11" /></td>		
		<td width="50"><input type="text" name="txt_purpose" id="txt_purpose" size="14" /></td>
		<td width="39"><input type="text" name="txt_time_daily" id="txt_time_daily" size="4" /></td>
		<td width="48"><input type="text" name="txt_area_daily" id="txt_area_daily" size="10" /></td>
		<td width="95"><input type="text" name="txt_remark_daily" id="txt_remark_daily" size="28" /></td>
		<td width=""><input type="text" name="txt_kms_working_daily" id="txt_kms_working_daily" size="15"/></td>
		</tr>
		</table></center>

<center><table width="900" border="1" style="display:none">
<tr><td colspan="8"><b><center>PETTY CASH CLIENT NAME</center></b></td></tr>
<tr><td colspan="8">
<INPUT type="button" value="Add Row" onClick="addRow_peety_cash_client_vender_name('table_peety_cash_client_vender_name_petty')"/>
<INPUT type="button" value="Delete Row" onClick="delete_peety_cash_client_vender_name('table_peety_cash_client_vender_name_petty')"/>
</td></tr>
<!--<tr><td width="65"><font size="-2"><b><center>Sr.No</center></b></font></td><td width="136"><font size="-2"><b><center>CLIENT/SUPPLIER VENDOR NAME</center></b></font></td><td width="95"><font size="-2"><b><center>CONTACT NUMBER</center></b></font></td><td width="108"><font size="-2"><b><center>PURPOSE</center></b></font></td><td width="56"><font size="-2"><b><center>TIME</center></b></font></td><td width="90"><font size="-2"><b><center>AREA</center></b></font></td><td width="185"><font size="-2"><b><center>REMARKS</center></b></font></td><td><font size="-2"><b><center>KMS WORKING</center></b></font></td></tr> -->
</table></center>

<center><table width="900" id="table_peety_cash_client_vender_name_petty" border="1" style="display:none">
<tr><TD width="3"><INPUT type="checkbox" name="chk[]" /></TD>
<td width="5"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width="60"><input type="text"  name="txt_cust_name1" id="txt_cust_name1" size="11" onkeyup="show_client_phone_number(this.id)"/></td> 
<td width="5">
<input type="text"  name="txt_client_supplier_vendor_name_petty_cash1" id="txt_client_supplier_vendor_name_petty_cash1" size="1" disabled="disabled" />
</td>
<td width="56"><input type="text" name="txt_contact_number_petty_cash1" id="txt_contact_number_petty_cash1" size="11" disabled="disabled"/></td>
<td width="50"><input type="text" name="txt_purpose" id="txt_purpose" size="14" /></td>
<td width="39"><input type="text" name="txt_time" id="txt_time" size="4" /></td>
<td width="48"><input type="text" name="txt_area" id="txt_area" size="10" /></td>
<td width="95"><input type="text" name="txt_remark" id="txt_remark" size="28" /></td>
<td width=""><input type="text" name="txt_kms_working" id="txt_kms_working" size="15"/></td>
</tr>
</table></center>
										
										
										
										
										
							<!-- end to pass in ajax-->			
										
										
										
										
										

<?php
}
?>


                        <!-- END Direct to petty cash -->



												<!--KMS Deatils -->

<center><table width="900">
<tr>

<td><b>KMS READING AT THE END OF THE DAY</b></td>
<td><input type="text" name="txt_ksm_reading_at_end_day" id="txt_ksm_reading_at_end_day" size="25" onkeyup="validation_integer_kms(this.id);calculate_diff_in_kms();other_expenses_amount();check_kms_begin_less_kms_end();" value="0"/></td>

<td><b>DATE OF EVENT <font color="#FF0000">*</font></b></td>
<td><input type="text" name="txt_date_of_event" id="txt_date_of_event" size="10" disabled="disabled"/><button id="date_event">..</button></td></td></tr>


<tr>
<td width="319"><b>KMS READING AT THE BEGINNING</b></td>
<td width=""><input type="text" name="txt_kms_reading_at_begin" id="txt_kms_reading_at_begin" size="25" onkeyup="validation_integer_kms(this.id);calculate_diff_in_kms();other_expenses_amount();check_kms_begin_less_kms_end();" value="0"/></td>
<td width="220"><b>BIKE NAME</b></td><td><input type="text" name="txt_bike_name" id="txt_bike_name" size="25" /></td></tr>

<tr><td><b>DIFFERENCE IN KMS</b></td><td><input type="text" name="txt_difference_in_kms" id="txt_difference_in_kms" size="25"  value="0" disabled="disabled"/><td>
<b>BIKE CATEGORY</b></td><td><input type="text" id="txt_bike_category" name="txt_bike_category" size="30"/></td></tr>

<tr><td><b>RATE APPLICABLE</b></td><td><input type="text" name="txt_rate_applicable" id="txt_rate_applicable" size="25" onkeyup="validation_integer_kms(this.id);calculate_diff_in_kms();other_expenses_amount();" value="0"/></td>
<td colspan="2"></td></tr>

<tr><td><b>TOTAL TRAVELLING AMOUNT</b></td><td><input type="text" name="txt_total_travelling_amount" id="txt_total_travelling_amount" size="25" value="0" disabled="disabled"/></td><td colspan="2"></td></tr>
</table></center>


											<!--end KMS Deatils -->


<center><table width="900" align="center">
<tr><td colspan="5"><b><center>OTHER EXPENSES (ATTACHMENT COMPULSORY)</center></b></td></tr>
<tr><td colspan="4">
<INPUT type="button" value="Add Row" onClick="addRow_other_expenses('dataTable_other_expenses')" /> 
<INPUT type="button" value="Delete Row" onClick="deleteRow_other_expenses('dataTable_other_expenses')" />
</td></tr>
<tr><td width="68"><b><center><font size="-2">SR.NO</font></center></b></td><td width="300"><b><center><font size="-2">OTHER EXPENSES</font></b></center></td><td width="150"><b><center><font size="-2">AMOUNT</font></center></b></td><td width=""><b><center><font size="-2">REMARK</font></center></b></td></tr>
</table></center>

<center><table width="900" align="center" id="dataTable_other_expenses">
<tr>
<td width="5"><INPUT type="checkbox" name="chk[]" /></td>
<td width="20"><input type="text" name="txt_sir_no_other_expenses" id="txt_sir_no_other_expenses" size="2" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width="300"><select name="txt_other_expenses" id="txt_other_expenses" style="width:200x"><!--input type="text" name="txt_other_expenses" id="txt_other_expenses" size="48" new change -->
<option value="select">Select</option>
<option value="POOJA EXPENSES">POOJA EXPENSES</option>
<option value="PRINTING AND STATIONERY">PRINTING AND STATIONERY</option>
<option value="REPAIRS AND MAINTAINENCE">REPAIRS AND MAINTAINENCE</option>
<option value="STAFF WELFARE">STAFF WELFARE</option>
<option value="POSTAGE AND TELEPHONE">POSTAGE AND TELEPHONE</option>
<option value="VEHICAL REPAIRS AND MAITAINENCE">VEHICAL REPAIRS AND MAITAINENCE</option>
<option value="OFFICE EXPENSES">OFFICE EXPENSES</option>
</select></td>
<td width="150"><input type="text" name="txt_other_expenses_amount" id="txt_other_expenses_amount" size="21" onkeyup="validation_integer_other_expences();other_expenses_amount();" value="0"/></td>
<td><input type="text" name="txt_remark_expenses_amount" id="txt_remark_expenses_amount" size="55"/></td>
</tr>
</table></center>

<center><table width="900" align="center">
<tr><td width="373"><center><b>TOTAL OF OTHER EXPENSES</b></center></td><td width=""><input type="text" name="txt_total" id="txt_total" size="20" value="0" disabled="disabled"/></td></tr>
</table></center>


<center><table width="900" align="center">
<tr><td colspan="5"><b><center>FOOD ALLOWANCE (ATTACHMENT COMPULSORY)</center></b></td></tr>

<tr><td colspan="4">
<INPUT type="button" value="Add Row" onClick="addRow_food_allowance('dataTable_food_allowance')" /> 
<INPUT type="button" value="Delete Row" onClick="deleteRow_food_allowance('dataTable_food_allowance')" />
</td></tr>
<tr><td width="68"><b><center><font size="-2">SR.NO</font></center></b></td><td width="300"><b><center><font size="-2">PARTICULARS</font></b></center></td><td width="150"><b><center><font size="-2">AMOUNT</font></center></b></td><td width=""><b><center><font size="-2">REMARK</font></center></b></td></tr>
</table></center>

<center><table width="900" align="center" id="dataTable_food_allowance">
<tr>
<td width="5"><INPUT type="checkbox" name="chk[]" /></td>
<td width="20"><input type="text" name="txt_sir_no_food_allowance" id="txt_sir_no_food_allowance" size="2" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width="300"><input type="text" name="txt_particulares" id="txt_particulares" size="48" ></td>
<td width="150"><input type="text" name="txt_food_allowance_amount" id="txt_food_allowance_amount" size="21" onkeyup="validation_integer_food_allowance();other_expenses_amount();" value="0"/></td>
<td><input type="text" name="txt_remark_food_allowance" id="txt_remark_food_allowance" size="55"/></td>
</tr>
</table></center>
 

<center><table width="900" align="center">

<tr><td width="373"><center><b>TOTAL OF FOOD ALLOWANCE</b></center></td><td width=""><input type="text" name="txt_total_food_allownace" id="txt_total_food_allownace" size="20" value="0" disabled="disabled"/></td></tr>

<tr><td><center><b>TOTAL PETTY CASH EXPENSES</b></center></td><td colspan="2"><input type="text" name="txt_total_petty_cash_expenses" id="txt_total_petty_cash_expenses" size="20" disabled="disabled" value="0"/></td></tr>
</table></center>

<center><table width="900" align="center">

<?php if($_SESSION['user_role'] == 'Cashier' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Admin'|| $_SESSION['user_role'] == 'General Manager')/////////////////////////////////////for Management///////////////////////////////////////////////////////
{?>
<tr><td colspan="4"><center><b>CHECKING SECTION</b></center></td></tr>
<tr><td width="255"><b>ALLOWANCE IN TRAVELLING AMOUNT</b></td><td><input type="text" name="txt_disallowance_in_travellomg_amount" id="txt_disallowance_in_travellomg_amount" size="25" onkeyup="validation_integer_kms(this.id);calculate_checking_section();" value="0"/></td><td><center><b>REASONS FOR DISALLOWANCES</b></center></td></tr>

<tr><td width="255"><b>ALLOWANCE IN FOOD ALLOWANCE</b></td><td><input type="text" name="txt_disallowance_in_food_allowance" id="txt_disallowance_in_food_allowance" size="25" onkeyup="validation_integer_kms(this.id);calculate_checking_section();" value="0"/></td><td rowspan="4"><textarea name="txt_reason_for_disallowances" id="txt_reason_for_disallowances" rows="6" cols="85"></textarea></td></tr>

<tr><td width="255"><b>ALLOWANCE IN GENERAL EXPENSES</b></td><td><input type="text" name="txt_disallowance_in_general_expenses" id="txt_disallowance_in_general_expenses" size="25" onkeyup="validation_integer_kms(this.id);calculate_checking_section();" value="0"/></td></tr>

<tr><td width="255"><b><!-- TOTAL ALLOWANCE -->TOTAL AMOUNT SANCTIONED</b></td><td><input type="text" name="txt_total_disallowance" id="txt_total_disallowance" size="25" value="0" disabled="disabled"/></td></tr>

<!-- After new changes -->
<tr style="display:none"><td width="255"><b>TOTAL AMOUNT SANCTIONED</b></td><td><input type="text" name="txt_total_sanctioned" id="txt_total_sanctioned" size="25" value="0" disabled="disabled"/></td></tr>
<!-- end After new changes -->
</table></center>


<center><table width="900" align="center">
<tr><td colspan="4">
<INPUT type="button" value="Add Row" onClick="addRow_receipts_amount('dataTable_receipts_amount')" /> 
<INPUT type="button" value="Delete Row" onClick="deleteRow_receipts_amount('dataTable_receipts_amount')" />
</td></tr>
<tr><td width="90"><b><center><font size="-2">SR.NO</font></center></b></td><td width="343"><center><font size="-2"><b>RECEIPTS</b></font></center></td><td width=""><b><center><font size="-2">AMOUNT</font></center></b></td></tr></table></center>


<center><table width="900" align="center" id="dataTable_receipts_amount">
<tr><td width="5"><INPUT type="checkbox" name="chk[]" /></td>
<td width="67"><input type="text" name="txt_sir_no_other_receipts" id="txt_sir_no_other_receipts" size="2" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width="342"><input type="text" name="txt_receipts" id="txt_receipts" size="56" /></td>
<td><input type="text" name="txt_amount" id="txt_amount" size="40" onkeyup="validation_integer_receipts();other_recipts_amount();" value="0"/></td>
</tr>
</table> </center>

<center><table width="900" align="center">

<tr><td width="438"><center><b>TOTAL OTHER RECEIPTS</b></center></td><td><input type="text" name="txt_total_other_receipts" id="txt_total_other_receipts" value="0" size="40" disabled="disabled"/></td></tr>

<tr><td width="438"><center><b>OPENING BALANCE</b></center></td><td><input type="text" name="txt_opening_balance" id="txt_opening_balance" value="0" size="40" onkeyup="validation_integer_kms(this.id);total_balance_available();other_recipts_amount();"/></td></tr>

<tr><td><center><b>TOTAL BALANCE AVAILABLE</b></center></td><td><input type="text" name="txt_total_balance_available" id="txt_total_balance_available" value="0"size="40" disabled="disabled"/></td></tr>

<tr><td><center><b>CLOSING BALANCE</b></center></td><td><input type="text" name="txt_closing_balance" id="txt_closing_balance" value="0" size="40" disabled="disabled"/></td></tr>
<?php 
}
else/////////////////////////////////////for employee///////////////////////////////////////////////////////
{?>

<tr><td colspan="4"><center><b>CHECKING SECTION</b></center></td></tr>
<tr><td width="255"><b>ALLOWANCE IN TRAVELLING AMOUNT</b></td><td><input type="text" name="txt_disallowance_in_travellomg_amount" id="txt_disallowance_in_travellomg_amount" size="25" onkeyup="validation_integer_kms(this.id);calculate_checking_section();" value="0" disabled="disabled"/></td><td><center><b>REASONS FOR DISALLOWANCES</b></center></td></tr>

<tr><td width="255"><b>ALLOWANCE IN FOOD ALLOWANCE</b></td><td><input type="text" name="txt_disallowance_in_food_allowance" id="txt_disallowance_in_food_allowance" size="25" onkeyup="validation_integer_kms(this.id);calculate_checking_section();" value="0" disabled="disabled"/></td><td rowspan="4"><textarea name="txt_reason_for_disallowances" id="txt_reason_for_disallowances" rows="6" cols="85" disabled="disabled"></textarea></td></tr>

<tr><td width="255"><b>ALLOWANCE IN GENERAL EXPENSES</b></td><td><input type="text" name="txt_disallowance_in_general_expenses" id="txt_disallowance_in_general_expenses" size="25" onkeyup="validation_integer_kms(this.id);calculate_checking_section();" value="0" disabled="disabled"/></td></tr>

<tr><td width="255"><b><!--TOTAL ALLOWANCE TOTAL--> AMOUNT SANCTIONED</b></td><td><input type="text" name="txt_total_disallowance" id="txt_total_disallowance" size="25" value="0" disabled="disabled"/></td></tr>

<tr style="display:none"><td width="255"><b>TOTAL AMOUNT SANCTIONED</b></td><td><input type="text" name="txt_total_sanctioned" id="txt_total_sanctioned" size="25" value="0" disabled="disabled"/></td></tr>
</table></center>


<center><table width="900" align="center">
<tr><td colspan="4">
<INPUT type="button" value="Add Row" onClick="addRow_receipts_amount('dataTable_receipts_amount')" disabled="disabled"/> 
<INPUT type="button" value="Delete Row" onClick="deleteRow_receipts_amount('dataTable_receipts_amount')" disabled="disabled"/>
</td></tr>
<tr><td width="90"><b><center><font size="-2">SR.NO</font></center></b></td><td width="343"><center><font size="-2"><b>RECEIPTS</b></font></center></td><td width=""><b><center><font size="-2">AMOUNT</font></center></b></td></tr></table></center>


<center><table width="900" align="center" id="dataTable_receipts_amount">
<tr><td width="5"><INPUT type="checkbox" name="chk[]" /></td>
<td width="67"><input type="text" name="txt_sir_no_other_receipts" id="txt_sir_no_other_receipts" size="2" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width="342"><input type="text" name="txt_receipts" id="txt_receipts" size="56" disabled="disabled"/></td>
<td><input type="text" name="txt_amount" id="txt_amount" size="40" onkeyup="validation_integer_receipts();other_recipts_amount();" value="0" disabled="disabled"/></td>
</tr>
</table> </center>

<center><table width="900" align="center">

<tr><td width="438"><center><b>TOTAL OTHER RECEIPTS</b></center></td><td><input type="text" name="txt_total_other_receipts" id="txt_total_other_receipts" value="0" size="40" disabled="disabled"/></td></tr>

<tr><td width="438"><center><b>OPENING BALANCE</b></center></td><td><input type="text" name="txt_opening_balance" id="txt_opening_balance" value="0" size="40" onkeyup="validation_integer_kms(this.id);total_balance_available();other_recipts_amount();" disabled="disabled"/></td></tr>

<tr><td><center><b>TOTAL BALANCE AVAILABLE</b></center></td><td><input type="text" name="txt_total_balance_available" id="txt_total_balance_available" value="0"size="40" disabled="disabled"/></td></tr>

<tr><td><center><b>CLOSING BALANCE</b></center></td><td><input type="text" name="txt_closing_balance" id="txt_closing_balance" value="0" size="40" disabled="disabled"/></td></tr>




<?php }?>

<tr><td id="bt_save" colspan="4">
<center><input type="button" name="btn_add_petty_cash_cum_daily_recovery_register" id="btn_add_petty_cash_cum_daily_recovery_register" value="Save" onclick="add_petty_cash_cum_daily_recovery_register();"  /></center>
</td></tr>
</table></center>
</form>
 <center><b><div id="error"></div></b></center>
<center><table align="center" width="900" style="display:none" id="petty_cash_file_upload_table"><tr><td>
<?php
//include("petty_cash_file_updoad.php");
//petty_cash_file_upload($code,'update_petty_cash_cum_daily_recovery_register.php',$_POST,'cmb_pccdrr_no',$code);
include("generic_file_upload.php");
generic_file_upload('','','','update_petty_cash_cum_daily_recovery_register.php',$_POST,'cmb_pccdrr_no',$code, '/INTERNAL WORK/PETTY CASH/', 'PETTY CASH');

?>
</td></tr></table></center>
		   
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date_of_event",
        trigger    : "date_event",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	
	  
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "form_date",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
</center>
                                     

<script type="text/javascript" src="../js/ajax.js"></script> 
<!--<script type="text/javascript" src="../js/jquery-1.4.js"></script> -->
<div class="art-content-layout">



    <div class="art-content-layout-row">
    <div class="art-layout-cell layout-item-0" style="width: 100%;">
       
       
    </div>
    </div>
</div>
<div class="art-content-layout">
    <div class="art-content-layout-row">
    <div class="art-layout-cell layout-item-0" style="width: 50%;">
        
    </div>
    </div>
</div>

                </div>
                <div class="cleared"></div>
                </div>

		<div class="cleared"></div>
    </div>
</div>

                          <div class="cleared"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cleared"></div>
            <div class="art-footer">
                <div class="art-footer-body">
                    <a href="#" class="art-rss-tag-icon" title="RSS"></a>
                            <div class="art-footer-text">
                               

<p>Copyright © 2011-12. Dahotre & Dahotre</p>
                                                            </div>
                    <div class="cleared"></div>
                </div>
            </div>
    		<div class="cleared"></div>
        </div>
    </div>
    <div class="cleared"></div>
    <p class="art-page-footer">Copyright © 2011-12. All Rights Reserved. Designed & Maintained By<a href="http://www.adikul.com/" target="_blank"> Aaditya Software Solutions</a></p>
    <div class="cleared"></div>
</div>
</div>

</body>
</html>
