<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<script type="text/javascript">
	
/*function btn_printenable(form)
{

var objA1 = document.getElementById('btn_add_gift_deed');

var objA2 = document.getElementById('add_new');

var a = document.getElementById('txt_gd_no').value;
var b = document.getElementById('cmb_token_no').value;
var c = document.getElementById('txt_name_of_the_person_giving_gift').value;

var btn_creat_task = document.getElementById('bt_create_task');
var bt_save = document.getElementById('bt_save');
 if(a!='' && b!='select' && c!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
  btn_creat_task.style.display ='block' ;
  bt_save.style.display ='none';
 
}
}*/
</script>

<script type="text/javascript">
function showresaddr(str)
{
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
xmlhttp.open("GET","showresaddr.php?id="+str,true);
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
    <title>GIFT DEED</title>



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
                                       
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
								<form action="#" name="frm_gift_deed"  method="post">
<table class="table" width="750" align="center">
<tr><td colspan="3"> <h2><center>GIFT DEED</center></h2></td></tr>
<?php
$count = 0;
$sql=mysql_query("SELECT gd_no from gift_deed");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'GD'.$var;

?>

<tr><td><label><b>GD No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_gd_no" id="txt_gd_no" size="10" value="<?php echo $code; ?>" disabled="disabled" /></td><td style="display:none"><b>NWR No.</b><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10"/> <b>VN No.</b><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" /></td>
<td><b>TOKEN No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:80px" onchange="showresaddr(this.value)" disabled="disabled">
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
	</td><td>
<b>DATE</b><input type="text" name="txt_date" id="txt_date" value="<?php echo date('d-m-Y'); ?>" size="10" disabled="disabled" /></td>
</tr>

<!--<tr><td><b>STATUS</b></td>
<td colspan="5"><select name="cmb_status" id="cmb_status">

<option>Pending</option>
<option>Assigned</option>
<option>Work in Progress</option>
<option>Complete</option>
</select>
</td></tr>-->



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


<tr><td width="340"><label><b>NAME OF PERSON GIVING GIFT<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_the_person_giving_gift" id="txt_name_of_the_person_giving_gift" size="50" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"/>
<input type="text" name="txt_client_code" id="txt_client_code" value ="<?php  echo $client_code ;?>"  style="display:none"/></td></tr>

<tr><td width="380"><b>Financial Year</b></td><td colspan="5"><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled" /></td></tr>

<!--<tr><td><b>NAME OF THE PERSON WHO WILL BE THE BENEFICIARIES</b></td><td colspan="5"><input type="text" name="txt_name_of_beneficiaries" id="txt_name_of_beneficiaries" size="30"  /></td></tr>-->



<!--<tr><td><b>RESIDENTIAL ADDRESS OF BENEFICIARY</b></td><td colspan="5">
<table id="tblresaddr">
<tbody>
<textarea name="txt_residential_address" id="txt_residential_address" cols="50" ></textarea>
</tbody>
</table> -->


<tr><td rowspan="4"><label><b>RESIDENTIAL ADDRESS OF BENEFICIARY<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_residential_address" id="txt_residential_address" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"  maxlength ="30"></td></tr>

<tr><td colspan="5"><input type="text" name="txt_residential_address2" id="txt_residential_address2" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"  maxlength ="30"></td></tr>

<tr><td colspan="5"><input type="text" name="txt_residential_address3" id="txt_residential_address3" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>"></td></tr>

<tr><td colspan="5"><input type="text" name="txt_residential_address4" id="txt_residential_address4" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>"></td></tr>

<tr><td ><b>City</b></td><td colspan="5"><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"></td></tr>

<tr><td><b>State</b></td><td colspan="5"><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"></td></tr>

<tr><td><b>Pincode</b></td><td colspan="5"><input type="text" name="txt_pincode" id="txt_pincode" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"></td></tr>

</td></tr>
<tr><td><b>PAN Number</b></td><td colspan="5"><input type="text" name="txt_pan_number" id="txt_pan_number" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" /></td></tr>

</table>
<table width="750" border="1">
<tr><td colspan="10"><b><center>DETAILS OF GIFT</b></center></td></tr>
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="70"><b><center><font size="-2">Sr.No</font></center></b></td><td width="80"><b><center><font size="-2">GIFT TO BE GIVEN</font></center></b></td><td width="140"><b><center><font size="-2">DETAILS</font></center></b></td><td width="80"><b><center><font size="-2">MOVABLE/<br />IMMOVABLE</font></b></center></td><td width="70"><b><center><font size="-2">CATEGORY</font></center></b></td><td width="50"><b><font size="-2">APPROX VALUE</font></b></b></td><td width="60"><b><font size="-2">VALUED BY</font></b></b></td><td><b><font size="-2">BENEFICIERY TO WHOM GIFT IS GIVEN</font></b></b></td><td><b><font size="-2">RELATION WITH BENEFICIERY </font></b></b></td></tr>
</table>

<table width="750" id="dataTable" border="1"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="1"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td><td width="60"><input type="text" name="txt_gift_to_be_given" id="txt_gift_to_be_given" size="10"/>
</td>
<td width="40"><input type="text" name="txt_details" id="txt_details" size="20" /></td>
<td width="60"><input type="text" name="txt_movable_inmovable" id="txt_movable_inmovable" size="10" /></td>
<td width="60"><select name="cmb_category" id="cmb_category" style="width:70px;"><option value="">Select</option><option>RESIDETIAL</option><option>AGRICULTURE</option><option>COMMERCIAL</option></select></td>
<td width="40"><input type="text" name="txt_approx_value" id="txt_approx_value" size="3" /></td>
<td width="60"><select  name="txt_valued_by" id="txt_valued_by" style="width:60px;"><option value="">Select</option><option>RECNOR VALUE</option><option>VALUER</option><option>DECLARATION</option></select></td>
<td width="60"><input type="text" name="txt_beneficiery_to_whom_gift_is_given" id="txt_beneficiery_to_whom_gift_is_given" size="9" /></td>
<td width="60"><input type="text" name="txt_relation_with_beneficiery" id="txt_relation_with_beneficiery" size="7" /></td>
</tr>
</table> 

<table width="750">

<tr><td width="380"><b>AGE OF THE PERSON GIVING GIFT</b></td><td colspan="5"><input type="text" name="txt_age_of_person" id="txt_age_of_person" size="40" /></td></tr>


<tr><td><b>REASON FOR GIFT</b></td><td colspan="5"><input type="text" name="txt_reason_for_gift" id="txt_reason_for_gift" size="40" /></td></tr>


<!--<tr><td><b>RELATION WITH THE PERSON RECEIVING GIFT</b></td><td colspan="5"><input type="text" name="txt_relation_with_person" id="txt_relation_with_person" size="40" /></td></tr>
 -->
<tr><td><b>DOES THE DONER HAVE ABSOLUTE OWNERSHIP AND POSSESSION OF THE PROPERTY TO BE GIFTED</b></td><td colspan="5"><input type="radio" name="rdb_ownership_and_possession" id="rdb_ownership_and_possession" value="YES" /><b>YES</b> <input type="radio" name="rdb_ownership_and_possession" id="rdb_ownership_and_possession" value="NO" /><b>NO</b><input type="text" name="txt_ownership_and_possession" id="txt_ownership_and_possession" size="30" /></td></tr>

<tr><td><b>STAMP PAPER AS PER THE PROPERTY INVOLVED</b></td><td colspan="5">

<input type="radio" name="rdb_stamp_paper" id="rdb_stamp_paper" value="yes" /><b>RECEIVED</b>
<input type="radio" name="rdb_stamp_paper" id="rdb_stamp_paper" value="no" /><b>NOT RECEIVED</b> 
<!--<input type="text" name="txt_stamp_paper" id="txt_stamp_paper" size="40" /> --></td></tr>

<tr><td><b>WITNESS 1</b></td><td colspan="5"><input type="text" name="txt_witness" id="txt_witness" size="40" /></td></tr>
<tr><td><b>WITNESS 2</b></td><td colspan="5"><input type="text" name="txt_witness1" id="txt_witness1" size="40" /></td></tr>

<tr><td><b>WHETHER GIFT DEED IS TO BE REGISTERED</b></td><td colspan="5"><input type="radio" name="rdb_gift_registered" id="rdb_gift_registered" value="YES" /><b>YES</b> <input type="radio" name="rdb_gift_registered" id="rdb_gift_registered" value="NO" /><b>NO</b></td></tr>



<tr><td><b>ESTIMATED CHARGES<br />(INCLUDING OUT OF POCKET EXPENSES AND GOVT.FEES)</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" /></td></tr>


<tr><td colspan="7"><center><b>BILL NO.</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" /><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" disabled="disabled" /><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" /></center></tr>


<tr style="display:none;"><td><label><b>PREPARED BY</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">

<?php
$s1 = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]' and status<>'disabled'");
while($rr1 = mysql_fetch_assoc($s1))
{
  echo "<option value='$rr1[emp_no]' selected='selected'>$rr1[emp_name]</option>";
}
?>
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

<tr style="display:none"><td><label><b>WORK DONE BY</b></label></td><td colspan="5">

<select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row11 = mysql_fetch_array($result)) 
{
echo "<option value='$row11[emp_no]'>$row11[emp_name]</option>";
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

<!--<tr><td colspan="6"><center><input type="button" name="btn_add_gift_deed" id="btn_add_gift_deed" value="Save" onclick="btn_printenable(this.form)" /><input type="reset" name="btn_reset" value="Cancel" /><a href="gift_deed.php"><input type="button" value="Add New" name="add_new" id="add_new" disabled="disabled"/></a></center></td></tr> -->


<tr><td id="bt_save" colspan="6">
<center><input type="button" name="btn_add_gift_deed" id="btn_add_gift_deed" value="Save" onclick="add_gift_deed();show_generic_code();"></center>
</td></tr>

<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="gift_deed" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="gd_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="GIFT DEED" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_gift_deed.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="txt_gd_no" />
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
generic_remarks('gift_deed','gd_no',$code,'Add','GD');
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
