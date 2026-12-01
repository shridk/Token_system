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
var str3 = document.getElementById('cmb_grade').value;
var str4 = document.getElementById('cmb_type_of_employee').value;
var str5 = document.getElementById('cmb_company').value;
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
xmlhttp.open("GET","show_emp_dashboard.php?id="+str+"&id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5,true);
xmlhttp.send();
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
                                        <h2 class="art-postheader"><center>Employee</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
							
<form name="frm_emp_dashboard" id="frm_emp_dashboard" method="post" action="../report/emp_dashboard_report.php" target="_blank">					
<table width="750">
<tr><td><b>Department: </b></td>

<td><select name="cmb_dept_name" id="cmb_dept_name" style="width:150px" onchange="emp_dashboard()">
<option value="all" selected="selected">--All--</option>
<?php
$sq_dept= "select * from dept";
$result_dept = mysql_query($sq_dept);
while($r_dept = mysql_fetch_array($result_dept)) 
{
echo "<option value='$r_dept[dept_no]'>$r_dept[dept_name]</option>";
}
?>
</select>
</td>

<td><b>Status:</b></td>
<td><select name="cmb_status" id="cmb_status" style="width:150px" onchange="emp_dashboard()">
<option value="all" selected="selected">All</option>
<option value="active">Active</option>
<option value="disabled">Disabled</option>
</select>
</td>

<td><b>Role: </b></td>
<td>
<?php
$xml = simplexml_load_file("roles.xml");
$roles = array();
foreach($xml->children() as $child)
{  
   array_push($roles, $child);
}
?>

<select name="cmb_role" id="cmb_role" style="width:150px" onchange="emp_dashboard()">
<option selected="selected" value="all">--All--</option>
<?php
$roles_len = sizeof($roles);
for($i=0;$i<$roles_len;$i++)
{
  echo "<option values='$roles[$i]'>$roles[$i]</option>";
}
?>
</select>

</td><td></td>
</tr>
<tr><td>
<label><b>Grade</b></label></td>
<td>
<select name="cmb_grade" id="cmb_grade" onchange="emp_dashboard()">
<option selected="selected" value="all">--All--</option>
<option>A</option>
<option>B</option>
<option>C</option>
<option>D</option>
<option>T</option>
</select>
</td><td><b>Type of Employee</b></td><td><select name="cmb_type_of_employee" id="cmb_type_of_employee" onchange="emp_dashboard()"
><option value="all">--All--</option><option>Employee</option><option>Article</option></select></td>

<td><b>Company</b></td><td ><select name="cmb_company" id="cmb_company" style="width:100px;" onchange="emp_dashboard()">
<option value="all">--All--</option><option>A.B. DAHOTRE AND CO.</option><option>DIWAKAR B. DAHOTRE AND CO.</option><option>DAHOTRE AND DAHOTRE</option><option>RASHMI PROFESSIONAL SERVICES</option><option>SHOBHA ENTERPRISES</option><option>ESAR ENTERPRISES</option><option>ELLIE BURO</option></select></td>

<td><input type="submit" name="btn_print_emp" id="btn_print_emp" value="Print" /></td>
</tr>
</table>
</form>

<br /><br /><br />
<table width="750" >

<tr><td width="52"><b>Emp No.</b></td><td width="172"><b>Employee Name</b></td><td width="120"><b>Department</b></td><td width="88"><b>Status</b></td><td width="102"><b>Role</b></td><td width="80"><b>Salary</b></td><td width=""><b>Mobile Number</b></td></tr></table>

<div class="table">
<table width="750" border="1" id="tblEmpDashboard">
<tbody>
<?php
$total = 0;

$sq_emp = mysql_query("select * from emp order by emp_name");
while($r_emp = mysql_fetch_assoc($sq_emp))
{
  $sq_dept = mysql_query("select * from dept where dept_no='$r_emp[dept_no]'");
  while($r_dept = mysql_fetch_assoc($sq_dept))
  {
   $sq_role = mysql_query("select * from login where emp_no='$r_emp[emp_no]'");
 	 while($r_role = mysql_fetch_assoc($sq_role))
 	 {
	   $total = $total + 1;
    ?>	
	 <tr><td width="100"><?php echo $r_emp['emp_no']; ?></td><td width="280"><?php echo $r_emp['emp_name']; ?></td><td width="150"><?php echo $r_dept['dept_name']; ?></td><td width="150"><?php echo $r_emp['status']; ?></td><td width="150"><?php echo $r_role['role']; ?></td><td width="150"><?php echo $r_emp['salary']; ?></td><td width="150"><?php echo $r_emp['mobile_number']; ?></td></tr>
	<?php
    }
	}
}

?>


<tr><td colspan="7"><b> Total no. of Employees: <?php echo $total; ?></b> </td></tr>

</tbody>
</table>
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
