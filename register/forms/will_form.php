<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
	
function btn_printenable(form)
{

var objA1 = document.getElementById('btn_add_will');

var objA2 = document.getElementById('add_new');

var a = document.getElementById('txt_w_no').value;
var b = document.getElementById('cmb_token_no').value;
var c = document.getElementById('txt_name_of_person').value;


 if(a!='' && b!='select' && c!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
 
}
}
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


    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Will</title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <!--  <script type="text/javascript" src="../../jquery.js"></script> -->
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
	function foo2() {
    if( typeof foo2.counter == 'undefined' ) {
        foo2.counter = 1;
    }
    foo2.counter++;
	var table = document.getElementById('dataTable2');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo2.counter;
}
        function addRow2(tableID) {
		
 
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
            }foo2();
        }
 
        function deleteRow2(tableID) {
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

  var a = document.getElementById("txt_w_no").value;
	  var b = document.getElementById("txt_date").value;
	  var c = document.getElementById("cmb_token_no").value;
	  var d = document.getElementById("txt_residential_address").value;
  
	  var btn = document.getElementById("btn_add_will");
	  var btn_creat_task = document.getElementById('bt_create_task');
	  var bt_save = document.getElementById('bt_save');
		
		
	  if(a!='' && b!='' && c!='select' && d!='')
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
<?php include('generic_logout.php'); ?>                                                </div>
                
            </div>
            <div class="cleared reset-box"></div>
<div class="art-bar art-nav">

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
								
								<form action="#" name="frm_will"  method="post">
<table class="table" width="750" align="center">
<tr><td colspan="2"><h2 class="art-postheader"><center>WILL</center></h2></td></tr>
<?php
$count = 0;
$sql=mysql_query("SELECT will_no from will");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'W'.$var;

?>

<tr><td><label><b>W No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_w_no" id="txt_w_no" size="10" value="<?php echo $code; ?>" disabled="disabled" /></td><td style="display:none"><b>NWR No.</b><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10"/> <b>VN No.</b><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" /></td>
<td><b>TOKEN No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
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
<b>DATE</b>&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="txt_date" id="txt_date" value="<?php echo date('d-m-Y'); ?>" size="8" disabled="disabled" /></td>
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
<tr><td width="320"><label><b>NAME OF THE PERSON MAKING WILL<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_person" id="txt_name_of_person" size="50" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>" /><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php  echo $client_code ;?>"  style="display:none"/>
</td>
</tr>
<tr><td width="380"><b>Financial Year</b></td><td colspan="5"><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled"/></td></tr>

<!--<tr><td><b>NAME OF THE PERSON WHO WILL BE THE BENEFICIARIES</b></td><td colspan="5"><input type="text" name="txt_beneficiaries_name" id="txt_beneficiaries_name" size="50"  /></td></tr>
-->

<!--<tr><td><b>RESIDENTIAL ADDRESS</b></td><td colspan="5"><textarea name="txt_residential_address" id="txt_residential_address" cols="50" ></textarea></td></tr>
 -->


<tr><td rowspan="4"><label><b>RESIDENTIAL ADDRESS<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_residential_address" id="txt_residential_address" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"  maxlength ="30"></td></tr>

<tr><td colspan="5"><input type="text" name="txt_residential_address2" id="txt_residential_address2" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"  maxlength ="30"></td></tr>

<tr><td colspan="5"><input type="text" name="txt_residential_address3" id="txt_residential_address3" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>"></td></tr>

<tr><td colspan="5"><input type="text" name="txt_residential_address4" id="txt_residential_address4" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>"></td></tr>

<tr><td ><b>City</b></td><td colspan="5"><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"></td></tr>

<tr><td><b>State</b></td><td colspan="5"><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"></td></tr>

<tr><td><b>Pincode</b></td><td colspan="5"><input type="text" name="txt_pincode" id="txt_pincode" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"></td></tr>

</td></tr>

<tr><td><b>PAN Number</b></td><td colspan="5"><input type="text" name="txt_pan_number" id="txt_pan_number" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" /></td></tr>


<tr><td><b>AGE OG THE PERSON MAKING WILL</b></td><td colspan="5"><input type="text" name="txt_person_age" id="txt_person_age" size="20"  /></td></tr>

</table>
<table width="750" border="1">
<tr><td colspan="8"><b><center>BANK DETAILS</b></center></td></tr>
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="20"><b><center>Sr.No</center></b></td><td width="109"><b><center>NAME OF THE BANK</center></b></td><td width="80"><b><center>BANK ACCOUNT NO.</center></b></td><td width="100"><b><center>AMOUNT</b></center></td><td width="100"><b><center>NOMINEE</center></b></td></tr>
</table>

<table width="750" id="dataTable" border="1"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="5"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td><td width="185"><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="25"/>
</td>
<td width="100"><input type="text" name="txt_bank_account_no" id="txt_bank_account_no" size="20" /></td>
<td width="180"><input type="text" name="txt_amount" id="txt_amount" size="20" /></td>
<td width="180"><input type="text" name="txt_nominee" id="txt_nominee" size="20" /></td>

</tr>
</table> 

<table width="750" border="1">
<tr><td colspan="8"><b><center>Asset Transfer Table</b></center></td></tr>
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow1('dataTable1')" />

 <INPUT type="button" value="Delete Row" onClick="deleteRow1('dataTable1')" /></td></tr>
<tr><td width="60"><b><center>Sr.No</center></b></td><td width="125"><b><center>Name of Asset</center></b></td><td width="80"><b><center>Closing Book Value</center></b></td><td width="90"><b><center>Market Value</b></center></td><td width="80"><b><center>Name of Nominee</center></b></td><td width="100"><b><center>Beneficiery to Whom Asset is to be Transferred</center></b></td><td width="80"><b>Relation with Beneficiery </b></b></td></tr>
</table>

<table width="750" id="dataTable1" border="1"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td><td width="130"><input type="text" name="txt_name_of_assets" id="txt_name_of_assets" size="20"/>
</td>
<td width="45"><input type="text" name="txt_closing_book_value" id="txt_closing_book_value" size="12" /></td>
<td width="50"><input type="text" name="txt_market_value" id="txt_market_value" size="12" /></td>
<td width="100"><input type="text" name="txt_name_of_nominee" id="txt_name_of_nominee" size="12" /></td>
<td width="100"><input type="text" name="txt_benficiery_transferred" id="txt_benficiery_transferred" size="12" /></td>
<td width="100"><input type="text" name="txt_relation_with_benficiery" id="txt_relation_with_benficiery" size="12" /></td>

</tr>
</table> 


<table width="750" border="1">
<tr><td colspan="8"><b><center>Liability Transfer Table</b></center></td></tr>
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow2('dataTable2')" />

 <INPUT type="button" value="Delete Row" onClick="deleteRow2('dataTable2')" /></td></tr>
<tr><td width="60"><b><center>Sr.No</center></b></td><td width="125"><b><center>Name of Liability</center></b></td><td width="80"><b><center>Closing Book Value</center></b></td><td width="90"><b><center>Market Value</b></center></td><td width="100"><b><center>Name of Nominee</center></b></td><td width="100"><b><center>Beneficiery to Whom Liability is to be Transferred</center></b></td><td width="80"><b>Relation with Beneficiery </b></b></td></tr>
</table>

<table width="750" id="dataTable2" border="1"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no2" id="txt_sir_no2" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td><td width="130"><input type="text" name="txt_name_of_liability2" id="txt_name_of_liability2" size="20"/>
</td>
<td width="40"><input type="text" name="txt_closing_book_value2" id="txt_closing_book_value2" size="12" /></td>
<td width="50"><input type="text" name="txt_market_value2" id="txt_market_value2" size="12" /></td>
<td width="100"><input type="text" name="txt_name_of_nominee2" id="txt_name_of_nominee2" size="12" /></td>
<td width="100"><input type="text" name="txt_benficiery_transferred2" id="txt_benficiery_transferred2" size="12" /></td>
<td width="100"><input type="text" name="txt_relation_with_benficiery2" id="txt_relation_with_benficiery2" size="12" /></td>

</tr>
</table> 


<table width="750">


<tr><td width="400"><b>REASON FOR MAKING WILL</b></td><td colspan="5"><input type="text" name="txt_reason_for_making_will" id="txt_reason_for_making_will" size="40" /></td></tr>

<!--<tr><td><b>DETAILS OF FIXED ASSETS</b></td><td colspan="5"><input type="text" name="txt_details_of_fixed_assets" id="txt_details_of_fixed_assets" size="40" /></td></tr>
 -->
<!--<tr><td><b>DETAILS OF INVESTMENT</b></td><td colspan="5"><input type="text" name="txt_details_of_fixed_investment" id="txt_details_of_fixed_investment" size="40" /></td></tr> -->

<tr><td><b>DETAILS OF LOANS(IF ANY)</b></td><td colspan="5"><input type="text" name="txt_details_of_loan" id="txt_details_of_loan" size="40" /></td></tr>

<tr><td><b>WHETHER NOMINATION HAVE BEEN MADE ON ASSETS AND INVESTMENTS</b></td><td colspan="5"><input type="radio" name="rdb_nomination_made" id="rdb_nomination_made" value="YES" /><b>YES</b><input type="radio" name="rdb_nomination_made" id="rdb_nomination_made" value="NO" /><b>NO</b></td></tr>

<tr><td><b>IF YES WHOSE NOMINATIONS</b></td><td colspan="5"><input type="text" name="txt_nomination_name" id="txt_nomination_name" size="40" /></td></tr>

<tr><td><b>MEDICAL CERTIFICATE FROM DOCTOR IS REQUIRED</b></td><td colspan="5"><input type="radio" name="rdb_medical_certificate" id="rdb_medical_certificate" value="Recived"><b>RECEIVED</b><input type="radio" name="rdb_medical_certificate" id="rdb_medical_certificate" value="Not Recived"><b>NOT RECEIVED</b></td></tr>

<tr><td><b>ESTIMATED CHARGES<br />(INCLUDING OUT OF POCKET EXPENSES AND GOVT.FESS)</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" /></td></tr>

<!--<tr><td><b>DETAILS OF ALL BANK ACCOUNTS WITH THE DETAILS OF NOMINATIONS</b></td><td colspan="5"><input type="text" name="txt_details_of_all_bank_accounts" id="txt_details_of_all_bank_accounts" size="40" /></td></tr>
 -->
<tr><td><b>DETAILS OF CASH IN HAND</b></td><td colspan="5"><input type="text" name="txt_details_of_cash_in_hand" id="txt_details_of_cash_in_hand" size="40" /></td></tr>

<!--<tr><td><b>RELATIONSHIP WITH THE BENEFICIARIES</b></td><td colspan="5"><input type="text" name="txt_relationship_with_beneficiaries" id="txt_relationship_with_beneficiaries" size="40" /></td></tr>
 -->
<tr><td><b>WHETHER ANY PREVIOUS WILL IS MADE</b></td><td colspan="5"><input type="radio" name="rdb_previous_will" id="rdb_previous_will" value="YES" /><b>YES</b><input type="radio" name="rdb_previous_will" id="rdb_previous_will" value="NO" /><b>NO</b></td></tr>

<tr><td><b>IF YES WHY CHANGES ARE REQUIRED IN IT</b></td><td colspan="5"><input type="text" name="txt_why_changes_required" id="txt_why_changes_required" size="40" /></td></tr>

<tr><td><b>WHO WILL BE THE EXECUTOR OF WILL</b></td><td colspan="5"><input type="text" name="txt_executor_of_will" id="txt_executor_of_will" size="40" /></td></tr>

<tr><td><b>CUSTODY OF WILL</b></td><td colspan="5"><input type="text" name="txt_custody_of_will" id="txt_custody_of_will" size="40" /></td></tr>

<!--<tr><td><b>WITNESS</b></td><td colspan="5"><input type="text" name="txt_witness" id="txt_witness" size="40" /></td></tr>
 -->
<tr><td colspan="7"><center><b>BILL NO.</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" /><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" disabled="disabled" /><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" /></center></tr>


<tr style="display:none"><td><label><b>PREPARED BY</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<option value=''>Select</option>
<?php

$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row1 = mysql_fetch_array($result1)) 
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}

?>

</select>

</td></tr>

<tr style="display:none;"><td><label><b>WORK DONE BY</b></label></td><td colspan="5">

<select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>

</select>
</td></tr>
<tr style="display:none;"><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>

</select>
</td></tr>


<!--<tr><td colspan="6"><center><input type="button" name="btn_add_will" id="btn_add_will" value="Save" onclick="btn_printenable(this.form)" /><input type="reset" name="btn_reset" value="Cancel" /><a href="will_form.php"><input type="button" value="Add New" name="add_new" id="add_new" disabled="disabled"/></a></center></td></tr> -->


<tr><td id="bt_save" colspan="6">
<center><input type="button" name="btn_add_will" id="btn_add_will" value="Save" onclick="add_will();show_generic_code();"/></center>
</td></tr>

<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="will" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="will_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="WILL" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_will.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="txt_will_no" />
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
generic_remarks('will','will_no',$code,'Add','W');
?>







<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4"></script>


<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_bill_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>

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
