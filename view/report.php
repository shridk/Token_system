<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<style type="text/css">
        .container {
                float: left;
                padding: 3px;
        }
        .container select{
                width: 20em;
        }
        input[type="button"]{
                width: 8em;
        }
        .low{
                position: relative; 
                top: 35px;
        }
</style>
<script type="text/javascript" src="../js/jquery-1.3.2.min.js"></script>
<script type="text/javascript">

$(function() {
		$(".low input[type='button']").click(function(){
				var arr = $(this).attr("name").split("2");
				var from = arr[0];
				var to = arr[1];
				$("#" + from + " option:selected").each(function(){
           $("#" + to).append($(this).clone());
		   $(this).remove();
        });
		});
});


</script>

<!--<script type="text/javascript">
alert("here");
        function GetSelected () {
            var select = document.getElementById ("right");
            var txt = "";
            for (var i = 0; i < select.options.length; i++) {
                var isSelected = select.options[i].selected;
				alert(isSelected);
                isSelected = (isSelected)? "selected" : "not selected";
                txt += "The " + i + " option is " + isSelected + "\n";
            }
            alert (txt);
        }
    </script>-->
	<script type="text/javascript" charset="utf-8">
		function selectAll1(chkObj){
			var multi=document.getElementById('left');
			if(chkObj.checked)
				for(i=0;i<multi.options.length;i++)
				multi.options[i].selected=true;
			else
				for(i=0;i<multi.options.length;i++)
				multi.options[i].selected=false;
				
			
		}
	</script>
	<script type="text/javascript" charset="utf-8">
		function selectAll2(){
			var multi=document.getElementById('right');
			var chkObj = document.getElementById('chk_select_all');
			if(chkObj.checked)
				for(i=0;i<multi.options.length;i++)
				multi.options[i].selected=true;
			else
				for(i=0;i<multi.options.length;i++)
				multi.options[i].selected=false;
				
			
		}
	</script>
<head>
<script type="text/javascript">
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
	xhr.open("POST", '../controller/upload_file.php');

	// Send the file
	xhr.send(formData);
}



</script>
<script type="text/javascript">
function validateForm()
{

 var x=document.forms["customer_info"]["txt_email"].value;
 if(x!=null || x!='')
 {
var atpos=x.indexOf("@");
var dotpos=x.lastIndexOf(".");
if (atpos<1 || dotpos<atpos+2 || dotpos+2>=x.length)
  {
  alert("Not a valid e-mail address");
  return false;
  }
  } 
}


</script>
<script type="text/javascript">
function validateForm()
{

 var x=document.forms["customer_info"]["txt_alternate_email"].value;
 if(x!=null || x!='')
 {
var atpos=x.indexOf("@");
var dotpos=x.lastIndexOf(".");
if (atpos<1 || dotpos<atpos+2 || dotpos+2>=x.length)
  {
  alert("Not a valid e-mail address");
  return false;
  }
  } 
}


</script>

<script type="text/javascript">
        function check_field(id) {
            var field = document.getElementById(id);
 
            if (isNaN(field.value)) {
                alert('Not a number');
				
				field.value='';
            }
        }
		
		
		
		
function btn_printenable(form)
{
var objA1 = document.getElementById('btn_addcustomer');
var objA2 = document.getElementById('add_new');
var a = document.getElementById('txt_customer_name').value;
var b = document.getElementById('txt_customer_address1').value;


 if(a!='' && b!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
 
}
}		
    </script>
<script type="text/javascript">
function submitForm(action) {

   form = document.getElementById('frm_print');

   form.action = action;
   form.submit();
}
</script>


<script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" />

<script type="text/javascript" src="../js/jquery.min.js"></script>
  <script type="text/javascript" src="../js/jquery.timepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../css/jquery.timepicker.css" />
<meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  <script type="text/javascript" src="../js/rainbow.js"></script>
  <link rel="stylesheet" type="text/css" href="../css/rainbow.css" />

  <script type="text/javascript" src="../js/jquery-ui.min.js"></script> 
  <link rel="stylesheet" type="text/css" href="../css/jquery-ui.css" />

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
    <title>Report</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <!--  <script type="text/javascript" src="../jquery.js"></script> -->
    <script type="text/javascript" src="../script.js"></script>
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
<!--	<ul class="art-hmenu">
		<li>
			<a href="dashboard.php" class="active">Client Token</a>
			<ul>
				<li>
                    <a href="createclient.php">Create Client Token</a>

                </li>
				<li>
                    <a href="updateclient_no.php">Update Client Token</a>

                </li>
				
			</ul>
		</li>	
		<li>
			<a href="#">Client</a>
			<ul>
			<li>
			<a href="search_for_update.php">Search Client</a>
			</li>
			<li>
			<a href="addcustomer.php">Add Client</a>
			</li>
			<li>
			<a href="updatecustomer.php">Update Client</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Group</a>
			<ul>
			<li>
			<a href="add_group.php">Add Group</a>
			</li>
			<li>
			<a href="update_group_select.php">Update Group</a>
			</li>
			</ul>
		</li>
		
		<li>
			<a href="#">Complete Work Register</a>
			<ul>
			<li>
			<a href="complete_work_reg.php">Create Complete Work Register</a>
			</li>
			<li>
			<a href="update_complete_work_reg.php">Update Complete Work Register</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Department</a>
			<ul>
			<li>
			<a href="add_dept.php">Add Department</a>
			</li>
			<li>
			<a href="update_dept_no.php">Update Department</a>
			</li>
			<li>
			<a href="tasks_add.php">Add Department Tasks</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Employee</a>
			<ul>
			<li>
			<a href="add_emp.php">Add Employee</a>
			</li>
			<li>
			<a href="update_emp_no.php">Update Employee</a>
			</li>
			</ul>
		</li> 
		<li>
			<a href="#">Register</a>
			<ul>
			<li>
			<a href="service_tax_reg.php">Service Tax Registration</a>
			</li>
			<li>
			<a href="update_service_tax_reg_select.php">Update Service Tax Registration</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="report.php">Report</a>
		</li> 
	</ul> -->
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
				 include('read_xml_roles.php');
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
                                        <h2 class="art-postheader"><center>Report</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">

	<form action="print_address.php" target="_blank" method="post" name="frm_print" id="frm_print" > 
	<table width="700">
<tr><td colspan="5"><b>Select Client</b></td></tr>
<tr><td colspan="3">
  <div class="container">
    <select name="cmb_cust_to_select1[]" id="left" size="5" multiple="multiple">
		<?php
	$sql = mysql_query("select * from customer_master where status!='Inactive' and status!='Blacklist' order by cust_name");
	while($r1 = mysql_fetch_assoc($sql))
	{
	  echo "<option value='$r1[cust_code]'>$r1[cust_name]</option>";
	}
	
	?>
    </select><br />
	<b>Select All</b><input type="checkbox" onclick="selectAll1(this);"/>
  </div>

  <div class="low container">
    <input name="left2right" value="add" type="button" ><br>
    <input name="right2left" value="remove" type="button">
  </div>

  <div class="container">
   <select name="right[]" id="right" size="5" multiple="multiple">
   </select><br />
	<input type="checkbox" onclick="selectAll2(this);" id="chk_select_all" name="chk_select_all" checked="checked" style="display:none" />
  </div>
	 
</td></tr>
<tr>
<td colspan="2">
<center>
<b class="tblfont">Address Type: </b>
<input type="radio" name="type1" value="office" align="left" checked="checked"/><b class="tblfont"> Office Address</b>&nbsp;&nbsp;
<input type="radio" name="type1"  value="residential"/><b class="tblfont"> Residential Address</b>
<center>
</td>
</tr>
<tr><td><center><input type="button" name="btn_print" id="btn_print" value="Print" onclick="selectAll2();submitForm('print_address.php');"  /><input type="button" name="btn_print" id="btn_print" value="Print New" onclick="selectAll2();submitForm('print_address_new.php');" /></center></td></tr>	
</table>
<br />
</form>
								
<form name="reprt" action="../report/print_address.php" method="post" target="_blank">
<table width="700">
	
<tr><td><b>Select Client No.</b></td><td><select name="txt_cust_no" id="txt_cust_no"><option selected="selected">Select</option>

<?php

$sql= "select * from customer_master  where status!='Inactive' and status!='Blacklist'";
$result = mysql_query($sql);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[cust_code]'>$row[cust_code]-$row[cust_name]</option>";
}

?>

</select></td>
</tr>
<tr>
<td colspan="2">
<center>
<b class="tblfont">Address Type: </b>
<input type="radio" name="type2" value="office" align="left" checked="checked"/><b class="tblfont"> Office Address</b>&nbsp;&nbsp;
<input type="radio" name="type2"  value="residential"/><b class="tblfont"> Residential Address</b>
&nbsp;&nbsp;&nbsp;&nbsp;
<input type="submit" name="btn_print" id="btn_print" class="btn btn-xs buttonstyle" value="Print Address" />
<center>
</td>
</tr>


</table>
</form>

<form name="reprt" action="../report/print_all_address.php" method="post" target="_blank">
<table width="700">

<tr><td><b class="tblfont">Print All Adresses</b></td>
<td><b class="tblfont">Address Type: </b>
<input type="radio" name="type3" value="office" align="left" checked="checked"/><b class="tblfont"> Office Address</b>&nbsp;&nbsp;
<input type="radio" name="type3"  value="residential"/><b class="tblfont"> Residential Address</b>
&nbsp;&nbsp;

</select><input type="submit" name="btn_print" id="btn_print" class="btn btn-xs buttonstyle" value="Print All Address" /></td>

</table>

</form>
<br />

<form name="reprt" action="../report/client_wise_report.php" method="post" target="_blank">
<table width="700">
<tr><td><b>Select Client</b></td><td><select name="txt_cust_no" id="txt_cust_no" style="width:200px;"><option selected="selected">Select</option>

<?php

$sql= "select * from customer_master";
$result = mysql_query($sql);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[cust_code]'>$row[cust_code]-$row[cust_name]</option>";
}

?>

</select><input type="submit" name="btn_print" id="btn_print" value="Print" /></td></tr>
</table>
</form>



</td></tr></table>
<form name="reprt" action="../report/cupboard_wise_report.php" method="post" target="_blank">
<table width="700">
<tr><td width="170"><b>Select Cupboard No.</b></td><td><select name="txt_cupboard_no" id="txt_cupboard_no" style="width:200px;"><option selected="selected">Select</option>
<option>1</option><option>2</option>

</select><input type="submit" name="btn_print" id="btn_print" value="Print" /></td></tr>
</table>
</form>

<form name="reprt" action="../report/client_wise_descripancy_report.php" method="post" target="_blank">
<table width="700">
<tr><td colspan="4"><b><center>Descripancy Report</b></center></td></tr>
<tr><td><b>Select Client</b></td><td><select name="txt_cust_no" id="txt_cust_no" style="width:200px;"><option selected="selected">Select</option>

<?php

$sql= "select * from customer_master";
$result = mysql_query($sql);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[cust_code]'>$row[cust_code]-$row[cust_name]</option>";
}

?>

</select><input type="submit" name="btn_print" id="btn_print" value="Print" /></td></tr>
</table>
</form>
</td></tr></table>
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
