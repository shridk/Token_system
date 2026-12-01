// JavaScript Document
var success = "Successfully done";
//here i call display function on display button click
$('#btn_additem').click(function(){
			insertitem();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_updateitem').click(function(){
			updateitem();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_addcustomer').click(function(){
			insertcustomer();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_updatecustomer').click(function(){
			updatecustomer();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_insertsupplier').click(function(){
			insertsupplier();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_updatesupplier').click(function(){
			updatesupplier();			   
});


var success = "Successfully done";
//here i call display function on display button click
$('#btn_addpart').click(function(){
			addpart();			   
});

var success = "Successfully done";
//here i call display function on display button click
$('#btn_updatebom').click(function(){
								   
			updatebom();			   
});
//here you put rest of the functions ie.(update and delete) and send them to your php scripts



var success = "Successfully done";
//here i call display function on display button click
$('#btn_addmir').click(function(){
								alert("Hi");
			addmir();			   
});
//here you put rest of the functions ie.(update and delete) and send them to your php scripts



var success = "Successfully done";
//here i call display function on display button click
$('#btn_addgrn').click(function(){
			addgrn();			   
});
//here you put rest of the functions ie.(update and delete) and send them to your php scripts




var success = "Successfully done";
//here i call display function on display button click
$('#btn_addpo').click(function(){
			addpo();			   
});
//here you put rest of the functions ie.(update and delete) and send them to your php scripts

//Inset Item
function insertitem(){

	
	   var material_cat = $("#txt_material_cat").val();
	   var part_no = $("#txt_part_no").val();
	   var part_cat = $("#txt_part_cat").val();
	   var part_name = $("#txt_part_name").val();
	   var part_type = $("#txt_part_type").val();
	   var uom_storage = $("#txt_uom_storage").val();
	   var uom_purchasing = $("#txt_uom_purchasing").val();
	   var size = $("#txt_size").val();
	   var std_weight = $("#txt_std_weight").val();
	   var std_volume = $("#txt_std_volume").val();
	   var supplier = $("#txt_supplier").val();
	   var customer = $("#txt_customer").val();
	    var std_cost = $("#txt_std_cost").val();
		
		
	   
$.post('../controller/insertitem.php', {material_cat:material_cat, part_no:part_no, part_cat:part_cat, part_name:part_name, part_type:part_type, uom_storage:uom_storage, uom_purchasing:uom_purchasing, size:size, std_weight:std_weight, std_volume:std_volume, supplier:supplier, customer:customer, std_cost:std_cost}, function(data){
				$('#error').text(data);
});
}


//Update Item
function updateitem(){

	  
	   var material_cat = $("#txt_material_cat").val();
	   var part_no = $("#txt_part_no").val();
	   var part_cat = $("#txt_part_cat").val();
	   var part_name = $("#txt_part_name").val();
	   var part_type = $("#txt_part_type").val();
	   var uom_storage = $("#txt_uom_storage").val();
	   var uom_purchasing = $("#txt_uom_purchasing").val();
	   var size = $("#txt_size").val();
	   var std_weight = $("#txt_std_weight").val();
	   var std_volume = $("#txt_std_volume").val();
	   var supplier = $("#txt_supplier").val();
	   var customer = $("#txt_customer").val();
	   var std_cost = $("#txt_std_cost").val();
	   
$.post('../controller/updateitem.php', {part_no:part_no, part_cat:part_cat, part_name:part_name, size:size, uom_storage:uom_storage, uom_purchasing:uom_purchasing, part_type:part_type, material_cat:material_cat, std_weight:std_weight, std_volume:std_volume, supplier:supplier, customer:customer, std_cost:std_cost}, function(data){
				$('#error').text(data);
});
}



//Insert Customer
function insertcustomer(){

       var cust_code = $("#txt_customer_code").val();
	   var cust_name = $("#txt_customer_name").val();
	   var address_1 = $("#txt_customer_address1").val();
	   var address_2 = $("#txt_customer_address2").val();
	   var address_3 = $("#txt_customer_address3").val();
	   var address_4 = $("#txt_customer_address4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var country = $("#txt_country").val();
	   var person_name = $("#txt_person_name").val();
	   var contact_number = $("#txt_contact_number").val();
	   var email = $("#txt_email").val();
	   var pin_code = $("#txt_pin_code").val();
	   var excise_reg = $("#txt_regno").val();
	   var pan= $("#txt_pan").val();
	   var mst_no = $("#txt_mstno").val();
	   var cst_no = $("#txt_cstno").val();
	
			
		
		 
$.post('../controller/insertcustomer.php', {cust_code:cust_code, cust_name:cust_name, address_1:address_1, address_2:address_2, address_3:address_3, address_4:address_4, city:city, state:state, country:country, person_name:person_name, contact_number:contact_number, email:email, pin_code:pin_code, excise_reg:excise_reg, pan:pan, mst_no:mst_no, cst_no:cst_no }, function(data){
				$('#error').text(data);
});
}


//Update customer
function updatecustomer(){
      
	   var cust_code = $("#txt_customer_code").val();
	   var cust_name = $("#txt_customer_name").val();
	   var address_1 = $("#txt_customer_address1").val();
	   var address_2 = $("#txt_customer_address2").val();
	   var address_3 = $("#txt_customer_address3").val();
	   var address_4 = $("#txt_customer_address4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var country = $("#txt_country").val();
	   var person_name = $("#txt_person_name").val();
	   var contact_number = $("#txt_contact_number").val();
	   var email = $("#txt_email").val();
	   var pin_code = $("#txt_pin_code").val();
	   var excise_reg = $("#txt_regno").val();
	   var pan= $("#txt_pan").val();
	   var mst_no = $("#txt_mstno").val();
	   var cst_no = $("#txt_cstno").val();
	
		
		 
$.post('../controller/updatecustomer.php', {cust_code:cust_code, cust_name:cust_name, address_1:address_1, address_2:address_2, address_3:address_3, address_4:address_4, city:city, state:state, country:country, person_name:person_name, contact_number:contact_number, email:email, pin_code:pin_code, excise_reg:excise_reg, pan:pan, mst_no:mst_no, cst_no:cst_no }, function(data){
				$('#error').text(data);
});
}

//Insert supplier
function insertsupplier(){

	   var supl_code = $("#txt_supplier_code").val();
	   var supl_name = $("#txt_supplier_name").val();
	   var address_1 = $("#txt_supplier_address1").val();
	   var address_2 = $("#txt_supplier_address2").val();
	   var address_3 = $("#txt_supplier_address3").val();
	   var address_4 = $("#txt_supplier_address4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var country = $("#txt_country").val();
	   var person_name = $("#txt_person_name").val();
	   var contact_number = $("#txt_contact_number").val();
	   var email = $("#txt_email").val();
	   var pin_code = $("#txt_pin_code").val();
	   var excise_reg = $("#txt_regno").val();
	   var pan= $("#txt_pan").val();
	   var mst_no = $("#txt_mstno").val();
	   var cst_no = $("#txt_cstno").val();
	
			
		
		 
$.post('../controller/insertsupplier.php', {supl_code:supl_code, supl_name:supl_name, address_1:address_1, address_2:address_2, address_3:address_3, address_4:address_4, city:city, state:state, country:country, person_name:person_name, contact_number:contact_number, email:email, pin_code:pin_code, excise_reg:excise_reg, pan:pan, mst_no:mst_no, cst_no:cst_no }, function(data){
				$('#error').text(data);
});
}

//Update supplier
function updatesupplier(){
        
	   var supl_code = $("#txt_supplier_code").val();
	   var supl_name = $("#txt_supplier_name").val();
	   var address_1 = $("#txt_supplier_address1").val();
	   var address_2 = $("#txt_supplier_address2").val();
	   var address_3 = $("#txt_supplier_address3").val();
	   var address_4 = $("#txt_supplier_address4").val();
	   var city = $("#txt_city").val();
	   var state = $("#txt_state").val();
	   var country = $("#txt_country").val();
	   var person_name = $("#txt_person_name").val();
	   var contact_number = $("#txt_contact_number").val();
	   var email = $("#txt_email").val();
	   var pin_code = $("#txt_pin_code").val();
	   var excise_reg = $("#txt_regno").val();
	   var pan= $("#txt_pan").val();
	   var mst_no = $("#txt_mstno").val();
	   var cst_no = $("#txt_cstno").val();
	
			
		
		 
$.post('../controller/updatesupplier.php', {supl_code:supl_code, supl_name:supl_name, address_1:address_1, address_2:address_2, address_3:address_3, address_4:address_4, city:city, state:state, country:country, person_name:person_name, contact_number:contact_number, email:email, pin_code:pin_code, excise_reg:excise_reg, pan:pan, mst_no:mst_no, cst_no:cst_no }, function(data){
				$('#error').text(data);
});
}



//Insert part
function addpart(){

       var part_no = $("#txt_part_no").val();
	   var comp_part_no = $("#txt_comp_part_no").val();
	   var comp_qty = $("#txt_qty").val();
	   var operation_1 = $("#txt_op1").val();
	   var operation_2 = $("#txt_op2").val();
	   var operation_3 = $("#txt_op3").val();
	   var operation_4 = $("#txt_op4").val();
	   var operation_5 = $("#txt_op5").val();

	
			
		
		 
$.post('../controller/addpart.php', {part_no:part_no, comp_part_no:comp_part_no, comp_qty:comp_qty, operation_1:operation_1, operation_2:operation_2, operation_3:operation_3, operation_4:operation_4, operation_5:operation_5 }, function(data){
				$('#error').text(data);
});
}

//Update BOM

function updatebom(){

       var part_no = $("#txt_part_no").val();
	   var comp_part_no = $("#txt_comp_part_no").val();
	   var comp_qty = $("#txt_qty").val();
	   var operation_1 = $("#txt_op1").val();
	   var operation_2 = $("#txt_op2").val();
	   var operation_3 = $("#txt_op3").val();
	   var operation_4 = $("#txt_op4").val();
	   var operation_5 = $("#txt_op5").val();

	
			
		
		 
$.post('../controller/updatebom.php', {part_no:part_no, comp_part_no:comp_part_no, comp_qty:comp_qty, operation_1:operation_1, operation_2:operation_2, operation_3:operation_3, operation_4:operation_4, operation_5:operation_5 }, function(data){
				$('#error').text(data);
});
}

//Insert MIR
function addmir(){
alert("In function");
        var doc_no = $("#txt_mir").val();
	   var doc_date = $("#txt_date").val();
	   var trans_type = $("#txt_trans_type").val();
	  
	   alert("Hiiii");
	   var part_no = new Array();
	   var qty = new Array();
	   var posted_qty = new Array();
	   
	   
	   var table = document.getElementById('dataTable');
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var cmb = row.cells[2].childNodes[0].value;
				var txtBox1 = row.cells[1].childNodes[0].value;
				var txtBox2 = row.cells[3].childNodes[0].value;
				  
				  
				  part_no.push(cmb);
				  qty.push(txtBox1);
				  posted_qty.push(txtBox2);
				}
		 
$.post('../controller/addmir.php', {'part_no[]':part_no, 'qty[]':qty,'posted_qty[]':posted_qty, doc_no:doc_no, doc_date:doc_date, trans_type:trans_type}, function(data){
				$('#error').text(data);
});
}





//Insert GRN

function addgrn(){

       var grn_no = $("#txt_grn").val();
	   var grn_date = $("#txt_date").val();
	   var supl_code = $("#txt_supplier_code").val();
	   var grn_remarks_1 = $("#txt_remark1").val();
	   var grn_remarks_2 = $("#txt_remark2").val();
	   var grn_remarks_3 = $("#txt_remark3").val();
	   var grn_remarks_4 = $("#txt_remark4").val();
	   var grn_remarks_5 = $("#txt_remark5").val();
	   var grn_posting_status = $("#txt_posting_status").val();
	   
	   
	   var part_no = new Array();
	   var qty_received = new Array();
	   var qty_accepted = new Array();
	   var qty_rejected = new Array();
	   for(i=0;i<=9;i++)
	   {
		  var a =  $("#part_no"+i).val();
		  part_no.push(a);
		  
		  var b =  $("#txt_qty_rec"+i).val();
		  qty_received.push(b);
		  
		  var c =  $("#txt_qty_accepted"+i).val();
		  qty_accepted.push(c);
		  
		  var c =  $("#txt_qty_rejected"+i).val();
		  qty_rejected .push(c);
		    
	   }
	
	   
		 
$.post('../controller/addgrn.php', { 'part_no[]':part_no, 'qty_received[]':qty_received,'qty_accepted[]':qty_accepted , 'qty_rejected[]':qty_rejected, grn_no:grn_no, grn_date:grn_date, supl_code:supl_code, grn_remarks_1:grn_remarks_1, grn_remarks_2:grn_remarks_2, grn_remarks_3:grn_remarks_3, grn_remarks_4:grn_remarks_4, grn_remarks_5:grn_remarks_5, grn_posting_status:grn_posting_status }, function(data){
				$('#error').text(data);
});
}




//Insert Purchase Order
function addpo(){

       var po_no = $("#txt_po_no").val();
	   var po_date = $("#txt_po_date").val();
	   var supl_code = $("#txt_supllier_code").val();
	   var excise_value = $("#txt_excise_registration_number").val();
	   var mst_value = $("#txt_mst_number").val();
	   var cst_value = $("#txt_cst_number").val();
	   var freight_term = $("#txt_freight").val();
	   var octroi_term = $("#txt_payment_terms").val();
	
	   
		 
$.post('../controller/addpo.php', {po_no:po_no, po_date:po_date, supl_code:supl_code, excise_value:excise_value, mst_value:mst_value, cst_value:cst_value, freight_term:freight_term, octroi_term:octroi_term }, function(data){

				$('#error').text(data);
				
});
}