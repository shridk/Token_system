<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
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
  <script type="text/javascript">
  function calctotal()
			{
			
			var table = document.getElementById('dataTable');
		    var tot = 0;
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox = row.cells[5].childNodes[0].value;

				var tot = parseFloat(tot) + parseFloat(txtBox);					
		       
            }
			
			total = tot.toFixed(2);
			
			document.getElementById('txt_total_value').value = total;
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
    <title>S S I REGISTRATION</title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
   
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

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>S S I REGISTRATION</title>

<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />
<script type="text/javascript">
	
	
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
	

//text box enable for check box 
function display_other_owned_b()
{

 if(document.frm_ssi_registration.other_owned_b.checked == true)
 {

	 document.getElementById("txt_other_owned_b").disabled = false;
 }
 if(document.frm_ssi_registration.other_owned_b.checked == false)
 {
	 document.getElementById("txt_other_owned_b").disabled = true;
 }
}

function display_other_rented_b()
{

 if(document.frm_ssi_registration.other_rented_b.checked == true)
 {

	 document.getElementById("txt_other_rented_b").disabled = false;
 }
 if(document.frm_ssi_registration.other_rented_b.checked == false)
 {
	 document.getElementById("txt_other_rented_b").disabled = true;
 }
}
function display_other_owned_r()
{

 if(document.frm_ssi_registration.other_owned_r.checked == true)
 {

	 document.getElementById("txt_other_owned_r").disabled = false;
 }
 if(document.frm_ssi_registration.other_owned_r.checked == false)
 {
	 document.getElementById("txt_other_owned_r").disabled = true;
 }
}
function display_other_rented_r()
{

 if(document.frm_ssi_registration.other_rented_r.checked == true)
 {

	 document.getElementById("txt_other_rented_r").disabled = false;
 }
 if(document.frm_ssi_registration.other_rented_r.checked == false)
 {
	 document.getElementById("txt_other_rented_r").disabled = true;
 }
}

//text box enable for yes radio button
function displayothertext(id)
{
if(id=='rd_pan')
{
for (var i=0; i < document.frm_ssi_registration.rd_pan.length; i++)
{
 if(document.frm_ssi_registration.rd_pan[i].checked)
 {
    str1 = document.frm_ssi_registration.rd_pan[i].value;
	
	if(str1 == 'recived')
	{
	 document.getElementById("txt_pan_text").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_pan_text").disabled = true;
	 document.getElementById("txt_pan_text").value = '';
	 }
 }
}
}

if(id=='rd_place_of_business')
{
for (var i=0; i < document.frm_ssi_registration.rd_place_of_business.length; i++)
{
 if(document.frm_ssi_registration.rd_place_of_business[i].checked)
 {
    str1 = document.frm_ssi_registration.rd_place_of_business[i].value;
	
	if(str1 == 'Yes')
	{
	 document.getElementById("txt_place_of_business_text").disabled = false;
	 }
	 else
	 {
	 document.getElementById("txt_place_of_business_text").disabled = true;
	 document.getElementById("txt_place_of_business_text").value = '';
	 }
 }
}
}


}
	
//show address fields
function show_address()
{

document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;
var str1 = '';
		for (var i=0; i < document.frm_ssi_registration.rdb_addr.length; i++)
  		 {
   			if (document.frm_ssi_registration.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_ssi_registration.rdb_addr[i].value;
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

<?php
$count = 0;
$sql1=mysql_query("SELECT ssir_no from ssi_registration order by ssir_no");
while($row1 = mysql_fetch_assoc($sql1))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'SSIR'.$var;
$date =date('d-m-Y');
?> 

<form name="frm_ssi_registration" action="#" method="post" id="frm_ssi_registration">
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>S S I REGISTRATION</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>SSIR No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_ssir_no" id="txt_ssir_no" size="10"  value="<?php echo $code; ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date </b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo $date ;?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" disabled="disabled">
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

<tr style="display:none"><td width="380"><b>Address Type</b></td><td><input type="radio" name="rdb_addr" id="rdb_addr" value="Permanent" onclick="show_address()" /><b>Permanent</b>
<input type="radio" name="rdb_addr" id="rdb_addr" value="Residential" onclick="show_address()" /><b>Residential</b>
</td></tr></table>

<table id="tblresaddr" border="1" width="750" align="center"><tbody></tbody></table>

<table id="tblhideresaddr" border="1" width="750" align="center"><tbody>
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
<tr><td width="380" ><label><b>Name Of The Firm</b></label></td><td><input type="text" name="txt_name_of_the_firm" id = "txt_name_of_the_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php  echo $client_code ;?>"  style="display:none"/></td></tr>


<tr><td width="380"><b>Finacial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled"/> </td></tr>

<!--<tr><td><label><b>Constitution</b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="	Proprietor"/>Propreitary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership"/>Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited"/>Private Limited</td></tr> -->
<tr><td><label><b>Constitution<font color="#FF0000">*</font></b></label></td><td><input type="radio" name="rd_constitution" id ="rd_constitution" value="Proprietary" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Proprietory')  
{ ?> checked="checked" <?php } } ?> checked="checked"/>Proprietary<input type="radio" name="rd_constitution" id ="rd_constitution" value="Partnership" onclick="display_wheter_for()" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Partnership')  
{ ?> checked="checked" <?php } } ?> />Partnership<input type="radio" name="rd_constitution" id ="rd_constitution" value="Private Limited" <?php if(isset($_POST['token_no']))
{ if($row_code['category']=='Private Limited')  
{ ?> checked="checked" <?php } }?>/>Private Limited</td></tr>

<tr><td><label><b>Name Of Authorized Signatory</b><font color="#FF0000">*</font></label></td><td><input type="text" name="txt_name_of_authorized_signatory" id = "txt_name_of_authorized_signatory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" /></td></tr>

<!--<tr><td rowspan="4"><label><b>Address Of Business Place</b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);" disabled="disabled"  maxlength ="30"></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" disabled="disabled" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" disabled="disabled" /></td></tr>
<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" disabled="disabled" /></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" disabled="disabled" /></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" disabled="disabled" /></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" disabled="disabled" /></td></tr> -->

<tr><td rowspan="4"><label><b>Address Of Business Place<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_address_of_business_place1" id="txt_address_of_business_place1" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"  maxlength ="30"></td></tr>

<tr><td><input type="text" name="txt_address_of_business_place2" id="txt_address_of_business_place2" size="50" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"  maxlength ="30"></td></tr>

<tr><td><input type="text" name="txt_address_of_business_place3" id="txt_address_of_business_place3" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>"></td></tr>

<tr><td><input type="text" name="txt_address_of_business_place4" id="txt_address_of_business_place4" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>"></td></tr>

<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"></td></tr>

<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"></td></tr>

<tr><td><b>Pincode</b></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" disabled="disabled" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" /></td></tr>

</tbody></table>
<table align="center" border="1" width="750">



<tr><td align="center" colspan="2"><b>Proof Of Business Place</b></td></tr>
<tr><td width="380">If Owned</td><td><input type="checkbox" name="electricity_bill_owned_b" id="electricity_bill_owned_b" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_b" id="muncipal_tax_reciept_owned_b" value="yes"/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_b" id="passport_owned_b" value="yes"/>Passport 
<br /><input type="checkbox" name="driving_license_owned_b" id="driving_license_owned_b" value="yes"/>Driving License<br /><input type="checkbox" name="election_card_owned_b" id="election_card_owned_b" value="yes"/>Election Card<br /><input type="checkbox" name="other_owned_b" id="other_owned_b" value="yes" onchange="display_other_owned_b()" />Other <input type="text" name="txt_other_owned_b" id="txt_other_owned_b" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled"/></td></tr>

<tr><td>If Rented</td><td><input type="checkbox" name="electricity_bill_rented_b" id="electricity_bill_rented_b" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_rented_b" id="muncipal_tax_reciept_rented_b" value="yes"/>
Municipal Tax Receipt<br /><input type="checkbox" name="certificate_rented_b" id="certificate_rented_b" value="yes"/>Leave and License Agreement <br />
<input type="checkbox" name="chk_owner_no_objection_certificate_if_rented_business_place" id="chk_owner_no_objection_certificate_if_rented_business_place" value="yes"  />Owners No Objection Certification(Registered Or Notarized)<br />

<input type="checkbox" name="other_rented_b" id="other_rented_b" value="yes" onchange="display_other_rented_b()" />Other <input type="text" name="txt_other_rented_b" id="txt_other_rented_b" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled"/></td></tr>


<tr><td align="center" colspan="2"><b>Proof Of Residential Address Of Proprietor/All Partners/All Directors</b></td></tr>
<tr><td>If Owned</td><td><input type="checkbox" name="electricity_bill_owned_r" id="electricity_bill_owned_r" value="yes"/>Electricity Bill <br /><input type="checkbox" name="muncipal_tax_reciept_owned_r" id="muncipal_tax_reciept_owned_r" value="yes"/> Municipal Tax Receipt <br /><input type="checkbox" name="passport_owned_r" id="passport_owned_r" value="yes"/>Passport 
<br /><input type="checkbox" name="driving_license_owned_r" id="driving_license_owned_r" value="yes"/>Driving License<br /><input type="checkbox" name="election_card_owned_r" id="election_card_owned_r" value="yes"/>Election Card<br /><input type="checkbox" name="other_owned_r" id="other_owned_r" value="yes" onchange="display_other_owned_r()"/>Other <input type="text" name="txt_other_owned_r" id="txt_other_owned_r" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled"/></td></tr>

<tr><td>If Rented</td><td>
<input type="checkbox" name="electricity_bill_rented_r" id="electricity_bill_rented_r" value="yes"/>Electricity Bill <br />
<input type="checkbox" name="muncipal_tax_reciept_rented_r" id="muncipal_tax_reciept_rented_r" value="yes"/> Municipal Tax Receipt<br />
<input type="checkbox" name="certificate_rented_r" id="certificate_rented_r" value="yes"/>Leave and License Agreement<br />
<input type="checkbox" name="chk_owner_no_objection_certificate_if_rented" id="chk_owner_no_objection_certificate_if_rented" value="yes"  />Owners No Objection Certification(Registered Or Notarized)<br />
<input type="checkbox" name="other_rented_r" id="other_rented_r" value="yes" onchange="display_other_rented_r()" />Other 
<input type="text" name="txt_other_rented_r" id="txt_other_rented_r" size="20" onkeyup="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled"/></td></tr>
<!--------------------------------------------------New Chnages -------------------------------------------------------------->
<tr><td><label><b>Area of Location:</b></label></td><td><select name="cmb_area_of_location" id="cmb_area_of_location" ><option value="">Select</option><option>Rural</option><option>Urban</option><option>Metropolitan</option></select></td></tr>

<!------------------------- 6 may new changes -------------------------------->
<tr><td><label><b>Nature of Operation:</b></label></td><td><select name="cmb_nature_of_operation" id="cmb_nature_of_operation" ><option value="">Select</option><option>PERENNIAL </option><option>SEASONAL</option><option>CASUAL</option></select></td></tr>


<tr><td><label><b>Nature of Activity:</b></label></td><td><select name="cmb_nature_of_activity" id="cmb_nature_of_activity" ><option value="">Select</option><option>Manufacturing/Assembling</option><option>Processing</option><option>Job Work</option><option>Repairing/Servicing</option></select></td></tr>

<tr><td><label><b>Commodity Dealt In:</b></label></td><td><input type="text" name="txt_commodity_dealt_in" id="txt_commodity_dealt_in" /></td></tr>

<tr><td><label><b>Category of Business:</b></label></td><td><select name="cmb_category_of_business" id="cmb_category_of_business"><option value="">Select</option><option>MICRO</option><option>SMALL </option><option>LARGE</option></select></td></tr>

<tr><td><b>Annual Turn Over</b></td><td><input type="text" name="txt_annual_turn_over" id="txt_annual_turn_over" /></td></tr>

<tr><td><b>Annual Production</b></td><td><input type="text" name="txt_annual_production" id="txt_annual_production" /></td></tr>

<tr><td><b>Annual Production In Units</b></td><td><input type="text" name="txt_annual_production_in_units" id="txt_annual_production_in_units" /></td></tr>
<!----------------------------------------->

<tr><td colspan="4"><label><b><center>Investment In Fixed Assets(In Rs)</center></b></label></td></tr>
<tr><td><b>land</b></td><td><input type="text" name="txt_land" id="txt_land" /></td></tr>
<tr><td><b>Building</b></td><td><input type="text" name="txt_building" id="txt_building" /></td></tr>
<tr><td><b>Plant and Machinery</b></td><td><input type="text" name="txt_plant_and_machinery" id="txt_plant_and_machinery" /></td></tr>
<tr><td><b>Other Fixed Assets</b></td><td><input type="text" name="txt_other_fixed_asset" id="txt_other_fixed_asset" /></td></tr>
<tr><td><b>Total</b></td><td><input type="text" name="txt_total" id="txt_total" /></td></tr>
<tr><td><b>Investment in Plant & Machinery(Original value Rs.)<br />(Details to be Furnished at Appendix B)</b></td><td><input type="text" name="txt_investment_in_plant_and_machinery" id="txt_investment_in_plant_and_machinery" /></td></tr>
<tr><td><b>Total</b></td><td><input type="text" name="txt_total" id="txt_total" /></td></tr>

<table width="750" border="1">
<tr><td colspan="8"><b><center>Raw Material Requirement</b></center></td></tr>
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="60"><b><center>Sr.No</center></b></td><td width="140"><b><center>Name</center></b></td><td width="100"><b><center>Item Code</center></b></td><td width="200"><b><center>Imported/Indigenous</b></center></td><td width="100"><b><center>Annual Consumption Value In Rs.</center></b></td></tr>
</table>

<table width="750" id="dataTable" border="1"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="10"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td><td width="130"><input type="text" name="txt_name" id="txt_name" size="20"/>
</td><td width="40"><input type="text" name="txt_item_code" id="txt_item_code" size="20" /></td>
<td width="200"><input type="text" name="txt_imported_indigenous" id="txt_imported_indigenous" size="20" /></td>
<td width="100"><input type="text" name="txt_annual_consumption_value" id="txt_annual_consumption_value" onfocus="calctotal()"  onblur="calctotal()" size="10" /></td>


</tr>
</table> 


<table width="750">
<tr><td width="625"><b>Total</b></td><td><input type="text" name="txt_total_value" id="txt_total_value" size="10" /></td></tr>
</table>
<table width="750">
<!---------------------6 may new change-------------------------------------->
<tr><td><b>Date of Installation of Machinery</b></td><td><input type="text" name="txt_date_of_intallation_machinery" id="txt_date_of_intallation_machinery" disabled="disabled" /><button id="f_btn3">...</button></td></tr>
<!-------------------------------------------------------->
<tr><td><b>Power load(1 H.P.=0.795 K.W.) HP/K.W.</b></td><td><input type="text" name="txt_hp" id="txt_hp" /><b>/</b><input type="text" name="txt_kw" id="txt_kw" /></td></tr>

<tr><td colspan="4"><center><b>Employment</b></center></td></tr>
<tr><td><b>Managerial & Officer Staff</b></td><td><input type="text" name="txt_managerial_and_officer_staff" id="txt_managerial_and_officer_staff" /></td></tr>

<tr><td><b>Supervisory and Workers</b></td><td><input type="text" name="txt_supervisory_and_workers" id="txt_supervisory_and_workers" /></td></tr>

<tr><td><b>Whether Registered under Factories Act</b></td><td><b>Yes</b><input type="radio" name="rdb_whether_reg_under_factories_act" id="rdb_whether_reg_under_factories_act" value="Yes" /><b>No</b><input type="radio" name="rdb_whether_reg_under_factories_act" id="rdb_whether_reg_under_factories_act" value="No" /></td></tr>
<!---------------------------------------------------------------------------------------------------------------------------->



<tr><td><label><b>Date Of Commencement of Business</b></label></td><td><input type="text" name="txt_date_of_commencement" id="txt_date_of_commencement" size="10" disabled="disabled" /><button id="f_btn2">...</button></td></tr>
<tr><td><label><b>Estimated Charges</b><br />(Including Out Of Pocket Expense And Govt. Fees)</label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50"></td></tr>

<tr><td><label><b>Shop Act License</b></label></td><td><input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="recived"/>Received<input type="radio" name="rd_shop_act_license" id ="rd_shop_act_license" value="not recived"/>Not Received</td></tr>
<tr><td><label><b>Grampanchayat No Objection Certificate</b></label></td><td><input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="recived"/>Received<input type="radio" name="rd_grampanchayat_noc" id ="rd_grampanchayat_noc" value="not recived"/>Not Received</td></tr>

<tr><td><label><b>P A N of (Proprietor/Partnership <br />/Private Limited Company & Partners/Directors)</b></label></td><td><input type="radio" name="rd_pan" id ="rd_pan" value="recived" onclick="displayothertext(this.id)"/>Received<input type="radio" name="rd_pan" id ="rd_pan" value="not recived" onclick="displayothertext(this.id)"/>Not Received<br /><input type="text" name="txt_pan_text" id="txt_pan_text" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled"/></td></tr>

<tr><td><label><b>Details of Plant and Machinary Owned</b></label></td><td><input type="text" name="txt_details_of_plant_and_machinary_owned" id="txt_details_of_plant_and_machinary_owned" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="200"></td></tr>

<tr><td><label><b>Is there any additional Place of Business</b></label></td><td><input type="radio" name="rd_place_of_business" id ="rd_place_of_business" value="Yes" onclick="displayothertext(this.id)"/>Yes<input type="radio" name="rd_place_of_business" id ="rd_place_of_business" value="No" onclick="displayothertext(this.id)"/>No &nbsp; <input type="text" name="txt_place_of_business_text" id="txt_place_of_business_text" size="30" onkeyup="validatetxtbox(this.id);"  maxlength ="30" disabled="disabled"/></td></tr>

<tr><td colspan="2" align="center"><b>Cancelled Cheque of Current Account</b></td></tr>
<tr><td><label><b>Name Of Bank</b></label></td><td><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>Branch</b></label></td><td><input type="text" name="txt_branch" id="txt_branch" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>Account Number</b></label></td><td><input type="text" name="txt_account_number" id="txt_account_number" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>MICR code</b></label></td><td><input type="text" name="txt_micr_code" id="txt_micr_code" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>

<tr><td><label><b>Request Letter On Letterhead Of the Company</b></label></td><td><input type="radio" name="rd_request_letter" id ="rd_request_letter" value="recived"/>Received<input type="radio" name="rd_request_letter" id ="rd_request_letter" value="not recived"/>Not Received</td></tr>

<!----------------------new 6 may chnages-------------------------------------->
<tr><td><label><b>Stamp and Signature On Form</b></label></td><td><input type="radio" name="rd_stamp_and_signature_on_form" id ="rd_stamp_and_signature_on_form" value="recived"/>Received<input type="radio" name="rd_stamp_and_signature_on_form" id ="rd_stamp_and_signature_on_form" value="not recived"/>Not Received</td></tr>

<!-------------------------------------------------->
<tr><td><label><b>Electricity Load in the Factory</b></label></td><td><input type="text" name="txt_electricity_load_in_factory" id="txt_electricity_load_in_factory" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50"></td></tr>
<tr><td><label><b>If Partnership Firm : Partnership Deed</b></label></td><td><input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="recived"/>Received<input type="radio" name="rd_partnership_deed" id ="rd_partnership_deed" value="not recived"/>Not Received</td></tr>
<tr><td><label><b>If Private Limited Company :<br /> Memorandum and Articles of Association</b></label></td><td><input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="recived"/>Received<input type="radio" name="rd_memorandum_and_articles_of_association" id ="rd_memorandum_and_articles_of_association" value="not recived"/>Not Received</td></tr>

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
<center><input type="button" name="btn_ssi_registration" id="btn_ssi_registration" value="Save" onclick="add_ssi_registration()"   /></center>
</td></tr> -->


<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_ssi_registration" id="btn_ssi_registration" value="Save" onclick="add_ssi_registration();show_generic_code();"/></center>
</td></tr>

<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="ssi_registration" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="ssir_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="SSI REGISTRATION" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_ssi_registration.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_sar_no" />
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
generic_remarks('ssi_registration','ssir_no',$code,'Add','SSIR');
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
        inputField : "txt_date_of_intallation_machinery",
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