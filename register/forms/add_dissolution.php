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
    <title>Partnership Dissolution</title>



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
<title>Partnership Dissolution</title>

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
	
	function show_address()
{

document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;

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
//alert(str+str1);
xmlhttp.open("GET","show_address_partnership_dissolution.php?id="+str,true);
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


// TO upload File
function loadFile() {

	// Retrieve the FileList object from the referenced element ID
	var myFileList = document.getElementById('upload_file').files;
 
	// Grab the first File Object from the FileList
	var myFile = myFileList[0];
 
	// Set some variables containing the three attributes of the file
	var myFileName = myFile.name;
	var myFileSize = myFile.size;
	var myFileType = myFile.type;
 
	// Alert the information we just gathered
	alert("FileName: " + myFileName + "- FileSize: " + myFileSize + " - FileType: " + myFileType);
 
	// Let's upload the complete file object
	uploadFile(myFile);
}

function uploadFile(myFileObject) {

	// Open Our formData Object
	var formData = new FormData();
 
	// Append our file to the formData object
	// Notice the first argument "file" and keep it in mind
	formData.append('my_uploaded_file', myFileObject);

	// Create our XMLHttpRequest Object
	var xhr = new XMLHttpRequest();
 
	// Open our connection using the POST method
	xhr.open("POST", '../controller/upload_rectification_doc.php');

	// Send the file
	xhr.send(formData);
}


	</script>


</head>

<?php
$count = 0;
$sql=mysql_query("SELECT pd_no from partnership_dissolution");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'PD'.$var;
$date =date('d-m-Y');
?>


<form name="frm_partnership_diss" action="#" method="post" id="frm_partnership_diss">

<table align="center" border="1" width="750">
<tr><td colspan="2" width="380"><h2><center>Partnership Dissolution</center></h2></td></tr>
<tr><td colspan="2" align="center"><label><b>PD No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_pd_no" id="txt_pd_no" size="10" disabled="disabled" value="<?php echo $code; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Date<font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo $date; ?>" disabled="disabled"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>Token No.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" onchange="show_address()" disabled="disabled">
    	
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
<tr style="display:none"><td width="380"><b>Upload Document</b></td><td><input type="file" id="upload_file" name="upload_file"/><input type="button" name="btn_upload" id="btn_uplaod" onclick="loadFile()" value="Upload" /></td></tr>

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

<tr><td width="380"><label><b>Name Of The Partnership Firm<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_partnership_firm" id="txt_name_partnership_firm" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>"><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>" style="display:none"/></td></tr>

<tr><td width="380"><b>Financial Year</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled"/></td></tr>

<tr><td><b>PAN Number</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled"/></td></tr>



<tr><td rowspan="4"><label><b>Address Of Firm</b></label></td><td><input type="text" name="txt_address_firm1" id="txt_address_firm1" size="50" onkeyup="validatetxtbox(this.id);" maxlength ="30" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"></td></tr>
<tr><td><input type="text" name="txt_address_firm2" id="txt_address_firm2" size="50" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>"/></td></tr>
<tr><td><input type="text" name="txt_address_firm3" id="txt_address_firm3" size="50" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>"/></td></tr>
<tr><td><input type="text" name="txt_address_firm4" id="txt_address_firm4" size="50" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>"/></td></tr>
<tr><td><b>City</b></td><td><input type="text" name="txt_city" id="txt_city" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"/></td></tr>
<tr><td><b>State</b></td><td><input type="text" name="txt_state" id="txt_state" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>"/></td></tr>
<tr><td><b>Pin Code</b></td><td><input type="text" name="txt_pincode" id="txt_pincode" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"/></td></tr>
</tbody></table>
<table width="750" border="1">
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow('dataTable')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow('dataTable')" /></td></tr>
<tr><td width="50"><b><center>Sr.No</center></b></td><td width="100"><b><center>NAME OF ASSETS</center></b></td><td width="100"><b><center>BOOK VALUE</center></b></td><td width="150"><b><center>MARKET VALUE</b></center></td><td width="100"><b><center>MODE OF DISTRIBUTION</center></b></td></tr>
</table>

<table width="750" id="dataTable" border="1"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="25"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td><td width="130"><input type="text" name="txt_name_of_assets" id="txt_name_of_assets" size="20"/>
</td>
<td width="40"><input type="text" name="txt_book_value" id="txt_book_value" size="20" /></td>
<td width="200"><input type="text" name="txt_market_value" id="txt_market_value" size="20" /></td>
<td width="100"><input type="text" name="txt_mode_of_distribution" id="txt_mode_of_distribution" size="20" /></td>

</tr>
</table>
<table width="750" border="1">
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow1('dataTable1')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow1('dataTable1')" /></td></tr>
<tr><td width="50"><b><center>Sr.No</center></b></td><td width="100"><b><center>NAME OF LIABILITIES</center></b></td><td width="100"><b><center>BOOK VALUE</center></b></td><td width="150"><b><center>MARKET VALUE</b></center></td><td width="100"><b><center>MODE OF DISTRIBUTION</center></b></td></tr>
</table>

<table width="750" id="dataTable1" border="1"><tr><TD width="5"><INPUT type="checkbox" name="chk[]" /></TD><td width="25"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td><td width="130"><input type="text" name="txt_name_of_liabilities" id="txt_name_of_liabilities" size="20"/>
</td>
<td width="40"><input type="text" name="txt_book_value" id="txt_book_value" size="20" /></td>
<td width="200"><input type="text" name="txt_market_value" id="txt_market_value" size="20" /></td>
<td width="100"><input type="text" name="txt_mode_of_distribution" id="txt_mode_of_distribution" size="20" /></td>

</tr>
</table>

<table align="center" border="1" width="750">
<tr><td width="380"><label><b>Date Of Dissolution<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_date_diss" id="txt_date_diss" size="20" disabled="disabled"><button id="f_btn2">...</button></td></tr>

<tr><td><label><b>Reasons For Dissolution<font color="#FF0000">*</font></b></label></td><td>
<textarea name="txt_reasion_diss" id="txt_reasion_diss"  onkeyup="validatetxtbox(this.id);" rows="2" cols="38"></textarea>
</td></tr>

<tr><td><label><b>Details Of Assets And Liabilities To be Distributed After Dissolution</b></label></td><td>
<textarea name="txt_detail_of_diss" id="txt_detail_of_diss"  onkeyup="validatetxtbox(this.id);" rows="2" cols="38"></textarea>
</td></tr>


<tr><td><label><b>Whether Partnership Firm is Registered</b></label></td><td><input type="radio" name="rdb_firm_regi" id="rdb_firm_regi" value="yes">Yes&nbsp;&nbsp; &nbsp; 	&nbsp;&nbsp;<input type="radio" name="rdb_firm_regi" id="rdb_firm_regi" value="no">No</td></tr>

<tr><td><label><b>Obtain Original Partnership Deed</b></label></td><td><input type="radio" name="rdb_obtain_ori_partnership_deed" id="rdb_obtain_ori_partnership_deed" value="yes">Yes&nbsp;&nbsp; &nbsp; 	&nbsp;&nbsp;<input type="radio" name="rdb_obtain_ori_partnership_deed" id="rdb_obtain_ori_partnership_deed" value="no">No</td></tr>




<tr><td><label><b>Profit Sharing Ratio Of Partners</b></label></td><td><input type="text" name="txt_pro_sharing_ratio" id="txt_pro_sharing_ratio" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="20" ></td></tr>

<tr><td><label><b>Form To Be Signed By All Partners And Notarized </b></label></td><td><input type="radio" name="rdb_signed_all_partners" id="rdb_signed_all_partners" value="yes">Yes&nbsp;&nbsp; &nbsp; 	&nbsp;&nbsp;<input type="radio" name="rdb_signed_all_partners" id="rdb_signed_all_partners" value="no">No</td></tr>


<tr><td><label><b>Estimated Charges <br /> (Including Government fees And<br /> Out Of Pocket Expenses And Stamp Paper )</b></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="50"></td></tr>

<tr style="display:none"><td><label><b>Prepared By</b></label></td>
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

<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_partnership_diss" id="btn_partnership_diss" value="Save" onclick="add_partnership_dissolution();show_generic_code();"/></center>
</td></tr>


<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="partnership_dissolution" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="pd_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="PARTNERSHIP DISSOLUTION" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_dissolution.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_pd_no" />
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
generic_remarks('partnership_dissolution','pd_no',$code,'Add','PD');
?>
</tr></table>






<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->


<script type="text/javascript">//<![CDATA[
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
        inputField : "txt_date_diss",
        trigger    : "f_btn2",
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