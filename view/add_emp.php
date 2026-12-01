<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:750px;
	height:300px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>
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
	xhr.open("POST", '../controller/upload_emp_photo.php');

	// Send the file
	xhr.send(formData);
}

function emp_dashboard()
{
var str = document.getElementById('cmb_dept_name').value;
var str1 = document.getElementById('cmb_status').value;
var str2 = document.getElementById('cmb_role').value;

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
var myTable = document.getElementById('tblEmpDashboard');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;

}
}
xmlhttp.open("GET","show_emp_dashboard.php?id="+str+"&id1="+str1+"&id2="+str2,true);
xmlhttp.send();
}

function show_attachment()
{
var code = document.getElementById('txt_emp_no').value;
//alert("test");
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
var myTable = document.getElementById('employee_file_upload_table');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;

}

//var employee_file_upload_table = document.getElementById('employee_file_upload_table');				
//employee_file_upload_table.style.display ='block' ;

}
xmlhttp.open("POST","show_attachment.php?id="+code,true);
xmlhttp.send();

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


	
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Employee</title>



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
 <script type="text/javascript">
      function btn_enable()
	  {
	    var objA1 = document.getElementById("btn_addemp");
		var a = document.getElementById("txt_emp_no").value;
		var b = document.getElementById("txt_name_of_emp").value;
		var c = document.getElementById("txt_dept").value;
		
		if(a!='' && b!='' && c!='select')
		{
		  objA1.disabled = true;
		}
		else
		{
		   objA1.disabled = false;
		   return false;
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
                                       
                                                                            </div>
                                <div class="art-postcontent">
								<?php 								
$sq_emplist = mysql_query("SELECT * from emp");
$num_row = mysql_num_rows($sq_emplist);
$num_row = $num_row +1 ;
$code = 'D-'.$num_row;
?>
								<form action="update_emp.php" name="customer_info"  method="post" enctype="multipart/form-data" >
								<table class="table" width="750" align="center">
								 <tr><td colspan="6"><h2 class="art-postheader"><center>Employee</center>
                                        </h2></td></tr>
								<tr><td><label><b>Emp No</b><font color="#FF0000">*</font></label></td><td colspan="2"><input type="text" name="txt_emp_no1" id="txt_emp_no1" size="30"   value="<?php echo $code ?>" disabled="disabled"/></td><td><b>Upload Photo</b><input id="upload_file" type="file" name="upload_file" /> <input type="button" name="btn_upload" id="btn_uplaod" onclick="loadFile()" value="Upload" /></td>
</tr>
<input type="text" name="txt_emp_no" id="txt_emp_no" size="30" style="display:none" value="<?php echo $code ?>" />
<tr><td><label><b>Name Of Employee</b><font color="#FF0000">*</font></label></td><td colspan="3"><input type="text" name="txt_name_of_emp" id="txt_name_of_emp" size="30" />
</td></tr>

<tr><td><label><b>Date Of Joining</b><font color="#FF0000">*</font></label></td><td colspan="3"><input type="text" name="txt_date_joining" id="txt_date_joining" size="30" /><button id="f_btn1">...</button>
</td></tr>
<tr><td><label><b>Department</b><font color="#FF0000">*</font></label></td><td colspan="3"><select name="txt_dept" id="txt_dept">
<option value='select'>Select</option>
<?php
$sql= "select * from dept";
$result = mysql_query($sql);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[dept_no]'>$row[dept_name]</option>";
}

?>
</select>
</td></tr>
<tr>
<td>
<label><b>Grade</b><font color="#FF0000">*</font></label></td>
<td>
<select name="cmb_grade" id="cmb_grade">
<option selected="selected" value="">Select</option>
<option>A</option>
<option>B</option>
<option>C</option>
<option>D</option>
<option>T</option>
</select>
</td>
<td><b>Qualification</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_qualification" id="txt_qualification" /></td>
</tr>
<tr><td><b>Status</b><font color="#FF0000">*</font></td><td colspan="6"><select name="cmb_status" id="cmb_status">
<option  value="active">Active</option>
<option value="disabled">Disabled</option>
</select></td></tr>
<tr><td><b>Salary</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_salary" id="txt_salary" /></td><td><b>Type of Employee</b><font color="#FF0000">*</font></td><td><select name="cmb_type_of_employee" id="cmb_type_of_employee"><option value="">Select</option><option>Employee</option><option>Article</option></select></td></tr>
<tr>
<tr><td><b>Company</b><font color="#FF0000">*</font></td><td colspan="4"><select name="cmb_company" id="cmb_company"><option value="">Select</option><option>A.B. DAHOTRE AND CO.</option><option>DIWAKAR B. DAHOTRE AND CO.</option><option>DAHOTRE AND DAHOTRE</option><option>RASHMI PROFESSIONAL SERVICES</option><option>SHOBHA ENTERPRISES</option><option>ESAR ENTERPRISES</option><option>ELLIE BURO</option></select></td></tr>
<tr><td rowspan="4"><b><br /><br />Address</b><font color="#FF0000">*</font></td><td colspan="4" ><input type="text" name="txt_address_of_emp1" id="txt_address_of_emp1" size="40" /></td></tr>
<tr><td colspan="4"><input type="text" name="txt_address_of_emp2" id="txt_address_of_emp2" size="40" /></td></tr>
<tr><td colspan="4"><input type="text" name="txt_address_of_emp3" id="txt_address_of_emp3" size="40" /></td></tr>
<tr><td colspan="4"><input type="text" name="txt_address_of_emp4" id="txt_address_of_emp4" size="40" /></td></tr>
<tr><td><b>City</b><font color="#FF0000">*</font></td><td colspan="4"><input type="text" name="txt_city" id="txt_city" /></td></tr>
<tr><td><b>State</b><font color="#FF0000">*</font></td><td colspan="4"><input type="text" name="txt_state" id="txt_state" /></td></tr>
<tr><td><b>Pin code</b><font color="#FF0000">*</font></td><td colspan="4"><input type="text" name="txt_pin_code" id="txt_pin_code" onkeyup="check_field('txt_pin_code');"  /></td></tr>
<tr><td><b>Mobile Number</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_mobile_number" id="txt_mobile_number" onkeyup="check_field('txt_mobile_number');"  /></td><td><b>Residential Number</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_residential_number" id="txt_residential_number" onkeyup="check_field('txt_residential_number');"  /></td></tr>
<td colspan="4"><center><input type="button" name="btn_addemp" id="btn_addemp" value="Save"/>

<input type="submit" name="btn_attachment" id="btn_attachment" value="Attachment"  disabled="disabled"/>
								</table>
								
								
								</form>
<!--<center><table align="center" width="750" id="employee_file_upload_table">
<tr><td> -->

<?php
//include("employee_file_updoad.php");
//employee_file_upload($code,'update_emp.php',$_POST,'txt_emp_no',$code);
//employee_file_upload($emp_name,'update_emp.php',$_POST,'txt_emp_no',$emp_name);
/*$sq_emp_name = mysql_query("select emp_name,emp_no from emp where emp_no='$code'");
while($res_emp_name = mysql_fetch_assoc($sq_emp_name))
{

	//if($res_emp_name['emp_no']==$code)
	{
		echo "$res_emp_name[emp_no]==$code";
		$emp_name = $res_emp_name['emp_name'];
		echo "<tr><td>";
		
		//employee_file_upload($emp_name,'update_emp.php',$_POST,'txt_emp_no',$emp_name);
		echo "</td></tr>";
	}
}
*/
?>

<!--</td></tr>
</table></center> -->
								
<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script>

<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date_joining",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
      
<br /><br /><br />

</div>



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
