<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />
<script type="text/javascript">

function chk_enable_combo(id)
{

 if(id=='chk_chnage_in_constitution')
 {

   if(document.frm_vat_cst_registration.chk_chnage_in_constitution.checked == true)
 {
     document.getElementById("txt_chnage_in_constitution").disabled = false;
	 
	 document.getElementById("txt_chnage_in_constitution_with_effect_from").disabled = false;
	 
	 document.getElementById("txt_chnage_in_constitution_rc_no").disabled = false;
	
 }
   else
   {  
     document.getElementById("txt_chnage_in_constitution").disabled = true;
	  document.getElementById("txt_chnage_in_constitution_with_effect_from").disabled = true;
	   document.getElementById("txt_chnage_in_constitution_rc_no").disabled = true;
	}
 }
 
 else if(id=='chk_part_transfer_of_business')
{

 if(document.frm_vat_cst_registration.chk_part_transfer_of_business.checked == true)
 {
 
     document.getElementById("txt_part_transfer_of_business").disabled = false;
	 document.getElementById("txt_part_transfer_of_business_tin").disabled = false;
	 document.getElementById("txt_part_transfer_of_business_with_effect_from").disabled = false;
 }
   else
   {
    document.getElementById("txt_part_transfer_of_business").disabled = true;
	document.getElementById("txt_part_transfer_of_business_tin").disabled = true;
	document.getElementById("txt_part_transfer_of_business_with_effect_from").disabled = true;
}
}
 
 else if(id=='chk_full_transfer_of_business')
{
 if(document.frm_vat_cst_registration.chk_full_transfer_of_business.checked == true)
 {
     document.getElementById("txt_full_transfer_of_business").disabled = false;
	 document.getElementById("txt_full_transfer_of_business_with_effect").disabled = false;
	 document.getElementById("txt_full_transfer_of_business_tin").disabled = false;
 }
   else
   {
    document.getElementById("txt_full_transfer_of_business").disabled = true;
	document.getElementById("txt_full_transfer_of_business_with_effect").disabled = true;
	document.getElementById("txt_full_transfer_of_business_tin").disabled = true;
}
}
 
 
 else if(id=='chk_voluntary_registration')
{
 if(document.frm_vat_cst_registration.chk_voluntary_registration.checked == true)
 {

     document.getElementById("txt_name_of_introducing_dealer").disabled = false;
	 document.getElementById("txt_tin_of_introducing_dealer_under_act").disabled = false;
	 document.getElementById("txt_date_of_effect_which").disabled = false;
	 document.getElementById("txt_exceeding_turnover_limit").disabled = false;
 }
   else
   {
   
     document.getElementById("txt_name_of_introducing_dealer").disabled = true;
	 document.getElementById("txt_tin_of_introducing_dealer_under_act").disabled = true;
	 document.getElementById("txt_date_of_effect_which").disabled = true;
	 document.getElementById("txt_exceeding_turnover_limit").disabled = true;

 	}
}
 
 
 }
 

///////////////////////////////////////////////////////////////////////////////////////////////


	
	function validatetxtbox(id)
	{
	  var str = document.getElementById(id).value;
	  var iChars = "!#$%^*[]\\\'/{}|\"<>`~";
	  for (var i = 0; i < document.getElementById(id).value.length; i++) {
	  
      if (iChars.indexOf(document.getElementById(id).value.charAt(i)) != -1) {
    		alert ("The box has special characters. \nThese are not allowed.\n");
			document.getElementById(id).value = '';
    		return false;
        }
    }
	  
	}
	//function for check box
	function display_other_text(id)
{

 if(id=='other_owned_b')
 {
   if(document.frm_vat_cst_registration.other_owned_b.checked == true)
 {
     document.getElementById("txt_other_owned_b").disabled = false;
 }
   else  
     document.getElementById("txt_other_owned_b").disabled = true;
 }
 
 
 else if(id=='other_rented_b')
{
 if(document.frm_vat_cst_registration.other_rented_b.checked == true)
 {
     document.getElementById("txt_other_rented_b").disabled = false;
 }
   else
    document.getElementById("txt_other_rented_b").disabled = true;
}

 else if(id=='other_owned_r')
 {
  if(document.frm_vat_cst_registration.other_owned_r.checked == true)
 {
     document.getElementById("txt_other_owned_r").disabled = false;
 }
 else
 document.getElementById("txt_other_owned_r").disabled = true;
 }
 
 else if(id=='other_rented_r')
 {
  if(document.frm_vat_cst_registration.other_rented_r.checked == true)
 {
     document.getElementById("txt_other_rented_r").disabled = false;
 }
 else
 document.getElementById("txt_other_rented_r").disabled = true; 
 }
 
  
}
	

//display text for radio button

function display_text(id)
{
if(id=='rd_pan')
{

for (var i=0; i < document.frm_vat_cst_registration.rd_pan.length; i++)
{
 if(document.frm_vat_cst_registration.rd_pan[i].checked)
 {
    str1 = document.frm_vat_cst_registration.rd_pan[i].value;
	
	if(str1 == 'Received')
	{
	 document.getElementById("txt_pan_number1").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_pan_number1").disabled = true;
	 document.getElementById("txt_pan_number1").value = '';
	 }
 }
}
}

if(id=='rd_pan_of_premisis')
{
for (var i=0; i < document.frm_vat_cst_registration.rd_pan_of_premisis.length; i++)
{
 if(document.frm_vat_cst_registration.rd_pan_of_premisis[i].checked)
 {
    str1 = document.frm_vat_cst_registration.rd_pan_of_premisis[i].value;
	
	if(str1 == 'Received')
	{
	 document.getElementById("txt_premisis_pan_number").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_premisis_pan_number").disabled = true;
	 document.getElementById("txt_premisis_pan_number").value = '';
	 }
 }
}
}


if(id=='rd_additional_place_of_business')
{
for (var i=0; i < document.frm_vat_cst_registration.rd_additional_place_of_business.length; i++)
{
 if(document.frm_vat_cst_registration.rd_additional_place_of_business[i].checked)
 {
    str1 = document.frm_vat_cst_registration.rd_additional_place_of_business[i].value;
	
	if(str1 == 'yes')
	{
	 document.getElementById("txt_place_name").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_place_name").disabled = true;
	 document.getElementById("txt_place_name").value = '';
	 }
 }
}
}

if(id=='rd_type_of_registration')
{
for (var i=0; i < document.frm_vat_cst_registration.rd_type_of_registration.length; i++)
{
 if(document.frm_vat_cst_registration.rd_type_of_registration[i].checked)
 {
    str1 = document.frm_vat_cst_registration.rd_type_of_registration[i].value;
	
	if(str1 == 'Exceeding Turnover Limit')
	{
	 document.getElementById("txt_exceeding_turnover").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_exceeding_turnover").disabled = true;
	 document.getElementById("txt_exceeding_turnover").value = '';
	 }
 }
}
}

if(id=='txt_exceeding_turnover')
{
  var limit = document.getElementById("txt_exceeding_turnover").value;
  for (var i=0; i < document.frm_vat_cst_registration.rd_sale_purchase_bill.length; i++)
  {  
  if(limit>500000)
     { 	 
	 document.frm_vat_cst_registration.rd_sale_purchase_bill[i].disabled = false;
     }
	 else
	 {
	 document.frm_vat_cst_registration.rd_sale_purchase_bill[i].disabled = true;
	 }
   }
}

}


//code for address 
	function show_address()
{

document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;
var str1 = '';
		for (var i=0; i < document.frm_vat_cst_registration.rdb_addr.length; i++)
  		 {
   			if (document.frm_vat_cst_registration.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_vat_cst_registration.rdb_addr[i].value;
     		 }
   		}


if (str=="")
{
document.getElementById("txtHint").innerHTML="";
return;
}
if (window.XMLHttpRequest)
{// code for IE7+, Firefox, Chrome, Opera, Safari
xmlhttp=new XMLHttpRequest();
}
else
{// code for IE6, IE5
xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
}
xmlhttp.onreadystatechange=function()
{
if (xmlhttp.readyState==4 && xmlhttp.status==200)
{
var myTable = document.getElementById('tblresaddr');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","show_address_tantative_project_balance_sheet.php?id="+str+"&id1="+str1,true);
xmlhttp.send();
}


function show_generic_code()
{
var remarks = $("#txt_generic_remarks").val();
	var bt_update_remark = document.getElementById('btn_generic_remarks');

	if(remarks=='' || bt_update_remark.disabled == false)
	{
		return false ;
	}
	
var str1 = document.getElementById("txt_table_name").value;
var str2 = document.getElementById("txt_primary_field").value;
var str3 = document.getElementById("txt_form").value;
var str4 = document.getElementById("txt_client").value;
var str5 = document.getElementById("txt_f_year").value;
var str6 = document.getElementById("txt_form_name").value;
var str7 = document.getElementById("txt_update_file_name").value;
var str8 = document.getElementById("txt_cmb").value;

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
 		btn_creat_task.style.display ='block';
 		bt_save.style.display ='none';
 	  }
 	else
 	{
   		return false;
 	}
		
if (window.XMLHttpRequest)
{// code for IE7+, Firefox, Chrome, Opera, Safari
xmlhttp=new XMLHttpRequest();
}
else
{// code for IE6, IE5
xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
}
xmlhttp.onreadystatechange=function()
{
if (xmlhttp.readyState==4 && xmlhttp.status==200)
{
var myTable = document.getElementById('generic_code');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","show_generic_code.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+str7+"&id8="+str8,true);
xmlhttp.send();
}

	</script>

<script type="text/javascript">
function chkenable()
{

for (var i=0; i < document.frm_vat_cst_registration.rdb_comosition.length; i++)
{
 if(document.frm_vat_cst_registration.rdb_comosition[i].checked)
 {
    str = document.frm_vat_cst_registration.rdb_comosition[i].value;
	
	if(str == 'Yes')
	{
	 document.getElementById("txt_comosition_payble").disabled = false;
	}
	 else
	 {
	 document.getElementById("txt_comosition_payble").disabled = true;
	
	 }
	
}
}
}
</script>
<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />

</script>

	<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />

<script type="text/javascript" src="../../js/jquery.min.js"></script>
  <script type="text/javascript" src="../../js/jquery.timepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../../css/jquery.timepicker.css" />
<meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  <script type="text/javascript" src="../../js/rainbow.js"></script>
  <link rel="stylesheet" type="text/css" href="../../css/rainbow.css" />

  <script type="text/javascript" src="../../js/jquery-ui.min.js"></script> 
  <link rel="stylesheet" type="text/css" href="../../css/jquery-ui.css" />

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
	
   
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>VAT & CST REGISTRATION</title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
   
    <script type="text/javascript" src="../../script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>

<script type="text/javascript">
	function foo() {
    if( typeof foo.counter == 'undefined' ) {
        foo.counter = 1;
    }
    foo.counter++;
	var table = document.getElementById('dataTable');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo.counter;
}
        function addRow(tableID) {
		
 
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
 
        function deleteRow(tableID) {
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
	
<script type="text/javascript">
	function foo1() {
    if( typeof foo1.counter == 'undefined' ) {
        foo1.counter = 1;
    }
    foo1.counter++;
	var table = document.getElementById('dataTable1');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo1.counter;
}
        function addRow1(tableID) {
		
 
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
            }foo1();
        }
 
        function deleteRow1(tableID) {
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

<script type="text/javascript">
var prevRow = null;
var prevColor = null;
function toggle(it) {
  if (prevRow != null)
    {prevRow.style.backgroundColor = prevColor;}
  prevRow = it;
  prevColor = it.style.backgroundColor;
  if ((it.style.backgroundColor == "none") || (it.style.backgroundColor == ""))
    {it.style.backgroundColor = "#fecccc";}
  else
    {it.style.backgroundColor = "";}
}
</script>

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
                                                <?php include('generic_logout.php'); ?>
                                                </div>
                
            </div>
            <div class="cleared reset-box"></div>
<div class="art-bar art-nav">
<div class="art-nav-outer">
</div>
</div>
<div class="cleared reset-box"></div>
<div class="art-layout-wrapper">
                <div class="art-content-layout">
                    <div class="art-content-layout-row">
                        <div class="art-layout-cell art-sidebar1">
<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
                <?php
				 include('read_xml_roles_forms.php');
				 $link = new roles_xml();
				 $link->displaylinks();
                 ?>
                
                                		<div class="cleared"></div>
                    </div>
                </div>
		<div class="cleared"></div>
    </div>
</div>

                          <div class="cleared"></div>
                        </div>
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
                                <div class="art-postmetadataheader">
                                        
                                                                            </div>
                                <div class="art-postcontent">






<?php
$count = 0;
$sql1=mysql_query("SELECT vct_no from vat_cst_registration order by vct_no");
while($row1 = mysql_fetch_assoc($sql1))
{
$count = $count + 1;
}
$var = $count + 1;
$code = 'VCT'.$var;
?> 


<form name="frm_vat_cst_registration" action="#" method="post" id="frm_vat_cst_registration">
<table align="center" border="1" width="750">
<tr><td colspan="6"><h2><center>VAT & CST Registration</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>VCT No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_vct_no" id="txt_vct_no" size="10" disabled="disabled" value="<?php echo $code; ?>" />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
<b>Date <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?PHP echo date('d-m-Y'); ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" onchange="show_address()" disabled="disabled">
    <option value="select">Select</option>
	<?php
    if(isset($_POST['token_no']))
	{
	    echo "<option value='$_POST[token_no]' selected='selected'>$_POST[token_no]</option>";
	}
	else
	{
	    echo " <option value='select' selected='selected'>Select</option>";
		$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
		while($r4 = mysql_fetch_assoc($sql4))
		{
	  		echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
		}
	}
	
	?>
	</select>
	
</td>
</tr>

<?php 
if(isset($_POST['token_no']))
{
$sql = mysql_query("select * from client_info where token_no='$_POST[token_no]'");

$row = mysql_fetch_assoc($sql);

	$sq_code = mysql_query("select * from customer_master where cust_name='$row[client_name]'");
	$row_code = mysql_fetch_assoc($sq_code);	
	$client_code = $row_code['cust_code'];
	$financial_year = $row['year'];

}
?>

<tr style="display:none"><td width="380" ><b>Address Type</b></td><td><input type="radio" name="rdb_addr" id="rdb_addr" value="Permanent" onclick="show_address()" checked="checked" /><b>Permanent</b>
<input type="radio" name="rdb_addr" id="rdb_addr" value="Residential" onclick="show_address()" /><b>Residential</b>
</td></tr></table>
<table id="tblresaddr" border="1"  align="center" width="750"><tbody></tbody></table>
<table id="tblhideresaddr" border="1"  align="center" width="750"><tbody>

<tr><td width="380" ><label><b>Name Of The Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value="<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>" disabled="disabled"><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php if(isset($_POST['token_no'])) {echo $client_code; }?>" style="display:none" /></td></tr>

<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled"/></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled"/></td></tr>

<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietory" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Proprietory')  
{ ?> checked="checked" <?php } } ?> checked="checked"/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" onclick="display_wheter_for()" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Partnership')  
{ ?> checked="checked" <?php } } ?> />Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/>Private Limited</td></tr>

<!--<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary"/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"/>Private Limited</td></tr> -->

<tr><td><label><b>Name Of Authorized Signatory<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

<!--<tr><td rowspan="4"><label><b>Address Of Business Place <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="200"></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place2" id = "txt_address_of_business_place2" size = "50" /></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place3" id = "txt_address_of_business_place3" size = "50" /></td></tr>
<tr><td><input type="text" name = "txt_address_of_business_place4" id = "txt_address_of_business_place4" size = "50" /></td></tr>

<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr>

<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30"></td></tr> -->
<tr><td rowspan="4"><label><b>Address Of Business Place<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"  maxlength ="30"></td></tr>

<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"  maxlength ="30"></td></tr>

<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>"></td></tr>

<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>"></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"></td></tr>

<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"></td></tr>

<tr><td><b>Pincode</b></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"></td></tr>

</tbody></table>
<table align="center" border="1" width="750">

<tr><td width="380" rowspan="15"><b><br /><br /><br /><br /><br /><br />Type of Registration</b></td></tr>
<tr><td colspan="4"><input type="checkbox" name="chk_chnage_in_constitution" id="chk_chnage_in_constitution" value="chnage in constitution"  onchange="chk_enable_combo(this.id)" />Change In Constitution</td></tr>
<tr><td >Change in Constitution From To</td><td><input type="text" name="txt_chnage_in_constitution" id="txt_chnage_in_constitution" disabled="disabled"/></td></tr>
<tr><td>With Effect From</td><td><input type="text" name="txt_chnage_in_constitution_with_effect_from" id="txt_chnage_in_constitution_with_effect_from" disabled="disabled"/></td></tr>
<tr><td>R.C. No. (Previous)</td><td><input type="text" name="txt_chnage_in_constitution_rc_no" id="txt_chnage_in_constitution_rc_no" disabled="disabled"/></td></tr>

<tr><td colspan="4"><input type="checkbox" name="chk_part_transfer_of_business" id="chk_part_transfer_of_business" value="Part Transfer Of Business"  onchange="chk_enable_combo(this.id)" />Part Transfer Of Business</td></tr>
<tr><td>Business Transferred From</td><td><input type="text" name="txt_part_transfer_of_business" id="txt_part_transfer_of_business"  disabled="disabled"/></td></tr>
<tr><td>TIN</td><td><input type="text" name="txt_part_transfer_of_business_tin" id="txt_part_transfer_of_business_tin"  disabled="disabled"/></td></tr>
<tr><td>With Effect From</td><td><input type="text" name="txt_part_transfer_of_business_with_effect_from" id="txt_part_transfer_of_business_with_effect_from"  disabled="disabled"/></td></tr>

<tr><td colspan="4"><input type="checkbox" name="chk_full_transfer_of_business" id="chk_full_transfer_of_business" value="Full Transfer of Business" onchange="chk_enable_combo(this.id)"  />Full Transfer Of Business</td></tr>
<tr><td>Business Transferred From</td><td><input type="text" name="txt_full_transfer_of_business" id="txt_full_transfer_of_business"  disabled="disabled"></td></tr>
<tr><td>With Effect</td><td><input type="text" name="txt_full_transfer_of_business_with_effect" id="txt_full_transfer_of_business_with_effect"  disabled="disabled"></td></tr>
<tr><td>TIN</td><td><input type="text" name="txt_full_transfer_of_business_tin" id="txt_full_transfer_of_business_tin"  disabled="disabled"></td></tr>
<tr><td colspan="4">Voluntary Registration<input type="checkbox" name="chk_voluntary_registration" id="chk_voluntary_registration" value="Voluntary Registration" onchange="chk_enable_combo(this.id)"  /></td></tr>
</table>
<table width="750">

<tr><td><b>NAME OF THE INTRODUCING DEALER </b></td><td><input type="text" name="txt_name_of_introducing_dealer" id="txt_name_of_introducing_dealer" disabled="disabled" /></td></tr>

<tr><td><b>TIN OF INTRODUCING DEALER UNDER MVAT ACT 2002</b></td><td><input type="text" name="txt_tin_of_introducing_dealer_under_act" id="txt_tin_of_introducing_dealer_under_act" disabled="disabled"/></td></tr>

<tr><td><b>DATE ON WHICH TURNOVER EXCEEDS THE LIMIT</b></td><td><input type="text" name="txt_date_of_effect_which" id="txt_date_of_effect_which" disabled="disabled" disabled="disabled" /><button id="f_btn3">...</button></td></tr>

<tr><td><b>EXCEEDING TURNOVER LIMIT</b></td><td><input type="text" name="txt_exceeding_turnover_limit" id="txt_exceeding_turnover_limit" disabled="disabled" /></td></tr>


<tr><td width="380"><b>Type of Constitution</b></td><td><select name="txt_type_of_constitution" id="txt_type_of_constitution"><option>Select</option><option>PUBLIC  LTD</option><option>HUF</option><option>CO-OP</option><option>TRUST</option><option>JOINT VENTURE</option><option>Pvt Ltd.</option><option>Partnership</option><option>Proprietorship</option></select></td></tr>
<tr><td><b>Status Of Signatory</b></td><td><select name="txt_status_of_signatory" id="txt_status_of_signatory"><option>Select</option><option>PROPRIETOR</option><option>PARTNER</option><option>KARTA</option><option>DIRECTOR</option><option>MANAGER</option><option>PRINCIPAL OFFICER</option><option>AUTHORISED PERSON</option></select></td></tr>

</table>

<table width="750" border="1">
<tr><td colspan="8"><b><center>Sales</b></center></td></tr>
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="75"><b><center>Sr.No</center></b></td><td width="120"><b><center>DATE OF SALE</center></b></td><td width="95"><b><center>BILL NO</center></b></td><td width="200"><b><center>NAME AND ADDRESS OF THE VENDOR</b></center></td><td width="100"><b><center>COMMODITY</center></b></td><td><b>AMOUNT (RS)</b></b></td></tr>
</table>

<table width="750" id="dataTable" border="1"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td><td width="110"><input type="text" name="txt_date_of_sale" id="txt_date_of_sale" size="15"/>
</td>
<td width="50"><input type="text" name="txt_bill_no" id="txt_bill_no" size="10" /></td>
<td width="145"><input type="text" name="txt_name_and_address_of_vender" id="txt_name_and_address_of_vender" size="28" /></td>
<td width="90"><input type="text" name="txt_commodity" id="txt_commodity" size="12" /></td>
<td width="100"><input type="text" name="txt_amount" id="txt_amount" size="15" /></td>

</tr>
</table> 


<table width="750" border="1">
<tr><td colspan="8"><b><center> Purchases</b></center></td></tr>
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow1('dataTable1')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow1('dataTable1')" /></td></tr>
<tr><td width="70"><b><center>Sr.No</center></b></td><td width="120"><b><center>DATE OF PURCHASE</center></b></td><td width="90"><b><center>BILL NO</center></b></td><td width="175"><b><center>NAME AND ADDRESS OF THE VENDOR</b></center></td><td width="95"><b><center>R.C.No</center></b></td><td width="100"><b><center>COMMODITY</center></b></td><td width="80"><b>AMOUNT (RS)</b></b></td></tr>
</table>

<table width="750" id="dataTable1" border="1"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td><td width="130"><input type="text" name="txt_date_of_sale" id="txt_date_of_sale" size="13"/>
</td>
<td width="40"><input type="text" name="txt_bill_no" id="txt_bill_no" size="10" /></td>
<td width="180"><input type="text" name="txt_name_and_address_of_vender" id="txt_name_and_address_of_vender" size="25" /></td>
<td width="100"><input type="text" name="txt_rc_no" id="txt_rc_no" size="10" /></td>
<td width="100"><input type="text" name="txt_commodity" id="txt_commodity" size="10" /></td>
<td width="70"><input type="text" name="txt_amount" id="txt_amount" size="9" /></td>

</tr>
</table> 

<table align="center" border="1" width="750">
<tr><td colspan="5"><b><center>Nature Of Business</center></b></td></tr>
<tr><td><b>Main Nature</b></td><td><select name="txt_main_nature" id="txt_main_nature"><option value="">Select</option><option>RESELLER</option><option>MANUFACTURER</option><option>RETAILER</option><option>IMPORTER</option><option>EXPORTER</option><option>WORK CONTRACTOR</option><option>LEASING</option><option>REASTURANT</option><option>COMMISSION AGENT</option></select></td></tr>


<tr><td><b>Part Nature</b></td><td><select name="txt_part_nature" id="txt_part_nature"><option value="">Select</option><option>RESELLER</option><option>MANUFACTURER</option><option>RETAILER</option><option>IMPORTER</option><option>EXPORTER</option></select></td></tr>

<tr><td><b>Do You Want To Opt For Composition Scheme In Lieu Of Sales Tax Payable?</b></td><td><b>Yes</b><input type="radio" name="rdb_comosition" id="rdb_comosition" value="Yes" onclick="chkenable(this.id)" /><b>No</b><input type="radio" name="rdb_comosition" id="rdb_comosition" value="No" onclick="chkenable(this.id)" /><select name="txt_comosition_payble" id="txt_comosition_payble" disabled="disabled"><option value="">Select</option><option>RETAILER</option><option>RESTAURANT/CATERER</option><option>BAKERY</option><option>SECOND HAND PASSENGER MOTOR VEHICAL DEALER</option><option>MANDADP DECORATOR</option></select></td></tr>
<tr><td width="380" ><label><b>If Registration Is Late Then Penalty Of Rs.</b></label></td><td><input type="text" name="txt_penalty" id = "txt_penalty" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td align="center" colspan="2"><b>Proof Of Business Place</b></td></tr>
<tr><td>If Owned</td><td><input type="checkbox" name="electricity_bill_owned_b" id="electricity_bill_owned_b" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_b" id="muncipal_tax_reciept_owned_b" value="yes"/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_b" id="passport_owned_b" value="yes"/>Passport 
<br /><input type="checkbox" name="driving_license_owned_b" id="driving_license_owned_b" value="yes"/>Driving License<br /><input type="checkbox" name="other_owned_b" id="other_owned_b" value="yes"  onchange="display_other_text(this.id)" />Other <input type="text" name="txt_other_owned_b" id="txt_other_owned_b" size="20" disabled="disabled" /></td></tr>

<tr><td>If Rented</td><td><input type="checkbox" name="electricity_bill_rented_b" id="electricity_bill_rented_b" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_b" id="muncipal_tax_reciept_rented_b" value="yes"/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_b" id="certificate_rented_b" value="yes"/>Leave and License Agreement<br />
<input type="checkbox" name="chk_owner_no_objection_certificate_business_place" id="chk_owner_no_objection_certificate_business_place" value="yes"  />Owners No Objection Certification(Registered Or Notarized)<br />
<input type="checkbox" name="other_rented_b" id="other_rented_b" value="yes"  onchange="display_other_text(this.id)"/>Other <input type="text" name="txt_other_rented_b" id="txt_other_rented_b" size="20" disabled="disabled"/></td></tr>


<tr><td align="center" colspan="2"><b>Proof Of Residential Address Of Proprietor/All Partners/All Directors</b></td></tr>
<tr><td>If Owned</td><td><input type="checkbox" name="electricity_bill_owned_r" id="electricity_bill_owned_r" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_r" id="muncipal_tax_reciept_owned_r" value="yes"/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_r" id="passport_owned_r" value="yes"/>Passport 
<br /><input type="checkbox" name="driving_license_owned_r" id="driving_license_owned_r" value="yes"/>Driving License<br /><input type="checkbox" name="election_card_owned_r" id="election_card_owned_r" value="yes"/>Election Card<br /><input type="checkbox" name="other_owned_r" id="other_owned_r" value="yes"  onchange="display_other_text(this.id)"/>Other <input type="text" name="txt_other_owned_r" id="txt_other_owned_r" size="20" disabled="disabled"  /></td></tr>

<tr><td>If Rented</td><td><input type="checkbox" name="electricity_bill_rented_r" id="electricity_bill_rented_r" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_r" id="muncipal_tax_reciept_rented_r" value="yes"/> 
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_r" id="certificate_rented_r" value="yes"/>Leave and License Agreement<br />

<input type="checkbox" name="chk_owner_no_objection_certificate_address_place" id="chk_owner_no_objection_certificate_address_place" value="yes"  />Owners No Objection Certification(Registered Or Notarized)<br />

<input type="checkbox" name="other_rented_r" id="other_rented_r" value="yes"  onchange="display_other_text(this.id)"/>Other <input type="text" name="txt_other_rented_r" id="txt_other_rented_r" size="20" disabled="disabled" /></td></tr>

<tr><td><label><b>Date Of Commencement of Business</b></label></td><td><input type="text" name="txt_date_of_commencement" id="txt_date_of_commencement" size="10" disabled="disabled" /><button id="f_btn2">...</button></td></tr>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50"></td></tr>

<tr><td><label><b>Shop Act License</b></label></td><td><input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Received"/>Received<input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="Not Received"/>Not Received</td></tr>
<tr><td><label><b>Grampanchayat No Objection Certificate</b></label></td><td><input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="Received"/>Received<input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="Not Received"/>Not Received</td></tr>

<tr><td><label><b>P A N of (Proprietor/Partnership <br />/Private Limited Company & Partners/Directors)</b></label></td><td><input type="radio" name="rd_pan" id ="rd_pan" value="Received" onclick="display_text(this.id)"/>Received<input type="radio" name="rd_pan" id ="rd_pan" value="Not Received" onclick="display_text(this.id)"/>Not Received <br /><label><b>P A N Number</b></label> <input type="text" name="txt_pan_number1" id="txt_pan_number1" size="30" disabled="disabled"/></td></tr>


<tr><td><label><b>PAN Of Owner Of Premises</b></label></td><td><input type="radio" name="rd_pan_of_premisis" id ="rd_pan_of_premisis" value="Received" onclick="display_text(this.id)"/>Received<input type="radio" name="rd_pan_of_premisis" id ="rd_pan_of_premisis" value="Not Received" onclick="display_text(this.id)"/>Not Received <br /><label><b>P A N Number</b></label> <input type="text" name="txt_premisis_pan_number" id="txt_premisis_pan_number" size="30" disabled="disabled"/></td></tr>

<tr><td><label><b>Is There Any Additional Place Of Business</b></label></td><td><input type="radio" name="rd_additional_place_of_business" id ="rd_additional_place_of_business" value="yes" onclick="display_text(this.id)"/>Yes<input type="radio" name="rd_additional_place_of_business" id ="rd_additional_place_of_business" value="no" onclick="display_text(this.id)"/>No<br /><label><b>Place Name</b></label> <input type="text" name="txt_place_name" id="txt_place_name" size="30" disabled="disabled"/></td></tr>

<tr><td colspan="2" align="center"><b>Cancelled Cheque of Current Account</b></td></tr>
<tr><td><label><b>Name Of Bank</b></label></td><td><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>Branch</b></label></td><td><input type="text" name="txt_branch" id="txt_branch" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>Account Number</b></label></td><td><input type="text" name="txt_account_number" id="txt_account_number" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>MICR code</b></label></td><td><input type="text" name="txt_micr_code" id="txt_micr_code" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr style="display:none;"><td><label><b>Type Of Registration</b></label></td><td><input type="radio" name="rd_type_of_registration" id ="rd_type_of_registration" value="Voluntary" onclick="display_text(this.id)"/>Voluntary<input type="radio" name="rd_type_of_registration" id ="rd_type_of_registration" value="Exceeding Turnover Limit" onclick="display_text(this.id)"/>Exceeding Turnover Limit <br /><label><b>Exceeding Turnover</b></label> <input type="text" name="txt_exceeding_turnover" id="txt_exceeding_turnover" size="30" disabled="disabled" onkeypress="display_text(this.id);"/></td></tr>


<tr><td><label><b>Sales and Purchase Bill</b></label></td><td><input type="radio" name="rd_sale_purchase_bill" id ="rd_sale_purchase_bill" value="Received"/>Received<input type="radio" name="rd_sale_purchase_bill" id ="rd_sale_purchase_bill" value="Not Received"/>Not Received</td></tr>


<tr><td><label><b>Two Pasport Size Color Photos</b></label></td><td><input type="radio" name="rd_photo" id ="rd_photo" value="Received"/>Received<input type="radio" name="rd_photo" id ="rd_photo" value="Not Received"/>Not Received</td></tr>

<tr><td><label><b>If Partnership Firm : Partnership Deed</b></label></td><td><input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="Received"/>Received<input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="Not Received"/>Not Received</td></tr>
<tr><td><label><b>If Private Limited Company :<br /> Memorandum and Articles of Association</b></label></td><td><input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="Received"/>Received<input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="Not Received"/>Not Received</td></tr>
<tr><td><label><b>Profession Tax Number of (Proprietor/Partnership <br />/Private Limited Company & Partners/Directors)</b></label></td><td><input type="text" id="txt_profession_tax_no" name="txt_profession_tax_no" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

<tr style="display:none;"><td><label><b>Prepared By</b></label></td>
<td><select name="txt_prepared_by" id="txt_prepared_by">
<option value=''>Select</option>
<?php
$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row1 = mysql_fetch_array($result1)) 
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}
?>
</select></td></tr>


<tr style="display:none;"><td><label><b>Work Done By</b></label></td>
<td><select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>
</select></td></tr>

<!--<tr><td colspan="2">
<center><input type="button" name="btn_vat_cst_registration" id="btn_vat_cst_registration" value="Save" onclick="add_vat_cst_registration()" /></center>
</td></tr>

</table> -->

<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_vat_cst_registration" id="btn_vat_cst_registration" value="Save" onclick="add_vat_cst_registration();show_generic_code();" /></center>
</td></tr>

<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="vat_cst_registration" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="vct_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="VAT AND CST REGISTRATION" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_vat_cst_registration.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_vct_no" />
</td>
</tr>
</table>
</form>

<table width="750">
<tr>
<td width="750" id="bt_create_task" style="display:none" colspan="2"><center><input type="button" disabled="disabled" value="Save" />
</center>
</td>
</tr>
</table>
<table width="750" id="generic_code">
<tbody>


</tbody>
</table>
<center><div id="error"></div></center>
<?php	
include("generic_remarks.php"); 
generic_remarks('vat_cst_registration','vct_no',$code,'Add','VCT');
?>
</tr></table>


<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->

</form>

<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_date_of_commencement",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	  
	  
	  <script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_date_of_effect_which",
        trigger    : "f_btn3",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	  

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
