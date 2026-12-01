<?php include("../model/Model.php"); 
function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";

return $regis_date;

}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
function loadFile() {
	// Retrieve the FileList object from the referenced element ID
	var myFileList = document.getElementById('upload_file').files;
 
	// Grab the first File Object from the FileList
	alert(myFileList.length);
	/*for (var i = 0; i < myFileList.length; i++) 
	{

    // get item
    file = files.item(i);
    //or
    file = files[i];

    alert(file.name);
	}*/
	
	var myFile = myFileList[0];
 	//alert(myFile.name);
	// Set some variables containing the three attributes of the file
	var myFileName = myFile.name;
	var myFileSize = myFile.size;
	var myFileType = myFile.type;
 
	// Alert the information we just gathered
	alert("FileName: " + myFileName + "- FileSize: " + myFileSize + " - FileType: " + myFileType);
 
	// Let's upload the complete file object
	alert(myFile);
	uploadFile(myFile);
}

function uploadFile(myFileObject) {
alert(myFileObject);
	// Open Our formData Object
	var formData = new FormData();
 
	// Append our file to the formData object
	// Notice the first argument "file" and keep it in mind
	//alert(myFileObject);
	formData.append('my_uploaded_file', myFileObject);

	// Create our XMLHttpRequest Object
	var xhr = new XMLHttpRequest();
 
	// Open our connection using the POST method
	xhr.open("POST", '../controller/upload_emp_photo.php');
	alert("test");

	// Send the file
	xhr.send(formData);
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
                                        <h2 class="art-postheader"><center>Employee</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								<form action="#" name="customer_info"  method="post" enctype="multipart/form-data" >
<table class="table" width="750" align="center">
<?php
$count = 0;
$sql=mysql_query("SELECT * from emp where emp_no='$_POST[txt_emp_no]'");
$code = $_POST['txt_emp_no'];

while($row = mysql_fetch_assoc($sql))
{
	echo "HIII".$row['photo_name'];
?>
<tr><td colspan="4"><img align="right" height="100px;" src="../upload_emp_photo/<?php echo $row['photo_name']; ?>" ><b>Upload Photo</b><input id="upload_file" type="file" name="upload_file" /><input type="button" name="btn_upload" id="btn_uplaod" onclick="loadFile()" value="Upload" /></td></tr>
<tr><td><label><b>Emp No</b></label></td><td colspan="3"><input type="text" name="txt_emp_no" id="txt_emp_no" size="30"   value="<?php echo $row['emp_no'] ?>" disabled="disabled" /></td>
</tr>
<tr><td><label><b>Name Of Employee</b></label></td><td colspan="3"><input type="text" name="txt_name_of_emp" id="txt_name_of_emp" size="30" value="<?php echo $row['emp_name']; ?>" />
</td></tr>

<tr><td><label><b>Date Of Joining</b></label></td><td colspan="3"><input type="text" name="txt_date_joining" id="txt_date_joining" size="30" value="<?php echo dateconvert($row['date_of_joining']); ?>" /><button id="f_btn1">...</button>
</td></tr>



<tr><td><label><b>Department</b></label></td><td colspan="3">
<select name="txt_dept" id="txt_dept">
<?php
$sq3=mysql_query("SELECT * from dept where dept_no='$row[dept_no]'");
while($r = mysql_fetch_assoc($sq3))
{
	echo "<option selected='selected' value='$r[dept_no]'>$r[dept_name]</option>";
}
?>
<?php
$sq2= "select * from dept";
$result = mysql_query($sq2);
while($row1 = mysql_fetch_array($result)) 
{
echo "<option value='$row1[dept_no]'>$row1[dept_name]</option>";
}
?>

</select>
</td></tr>

<tr><td><label><b>Grade</b></label></td>
<td>
<select name="cmb_grade" id="cmb_grade">
<option selected="selected"><?php echo $row['grade']; ?></option>
<option>A</option>
<option>B</option>
<option>C</option>
<option>D</option>
<option>T</option>
</td><td><b>Qualification</b></td><td><input type="text" name="txt_qualification" id="txt_qualification" value="<?php echo $row['qualification'];  ?>" /></td></tr>

<tr><td><label><b>Status</b></label></td><td colspan="3">
<select name="cmb_status" id="cmb_status">
<option selected="selected"><?php echo $row['status']; ?></option>
<option  value="active">Active</option>
<option value="disabled">Disabled</option>
</select>

</td></tr>
<tr>
<?php if($row['salary']==0){$row['salary']='';} ?>
<td><b>Salary</b></td><td><input type="text" name="txt_salary" id="txt_salary" value="<?php echo $row['salary'];  ?>"  /></td><td><b>Type of Employee</b></td><td><select name="cmb_type_of_employee" id="cmb_type_of_employee">
<?php echo "<option value='$row[type_of_employee]'>$row[type_of_employee]</option>";?>
<option>Employee</option><option>Article</option></select></td></tr>
<tr>
<tr><td><b>Company</b></td><td colspan="4"><select name="cmb_company" id="cmb_company">
<?php echo "<option value='$row[company]'>$row[company]</option>";?>
<option>A.B. DAHOTRE AND CO.</option><option>DIWAKAR B. DAHOTRE AND CO.</option><option>DAHOTRE AND DAHOTRE</option><option>RASHMI PROFESSIONAL SERVICES</option><option>SHOBHA ENTERPRISES</option><option>ESAR ENTERPRISES</option><option>ELLIE BURO</option></select>
</td></tr>
<tr><td rowspan="4"><b><br /><br />Address</b></td><td colspan="4" ><input type="text" name="txt_address_of_emp1" id="txt_address_of_emp1" size="40"  value="<?php echo $row['address_of_emp1'];  ?>"   /></td></tr>
<tr><td colspan="4"><input type="text" name="txt_address_of_emp2" id="txt_address_of_emp2" size="40"  value="<?php echo $row['address_of_emp2'];  ?>"  /></td></tr>
<tr><td colspan="4"><input type="text" name="txt_address_of_emp3" id="txt_address_of_emp3" size="40"  value="<?php echo $row['address_of_emp3'];  ?>"  /></td></tr>
<tr><td colspan="4"><input type="text" name="txt_address_of_emp4" id="txt_address_of_emp4" size="40"  value="<?php echo $row['address_of_emp4'];  ?>"  /></td></tr>
<tr><td><b>City</b></td><td colspan="4"><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city'];  ?>" /></td></tr>
<tr><td><b>State</b></td><td colspan="4"><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state'];  ?>" /></td></tr>
<?php if($row['pin_code']==0){$row['pin_code']='';} ?>
<tr><td><b>Pin code</b></td><td colspan="4"><input type="text" name="txt_pin_code" id="txt_pin_code" value="<?php echo $row['pin_code'];  ?>" onkeyup="check_field('txt_pin_code');" /></td></tr>
<?php if($row['mobile_number']==0){$row['mobile_number']='';} ?>
<tr><td><b>Mobile Number</b></td><td><input type="text" name="txt_mobile_number" id="txt_mobile_number" value="<?php echo $row['mobile_number'];  ?>" onkeyup="check_field('txt_mobile_number');"/></td>
<?php if($row['residential_number']==0){$row['residential_number']='';} ?>
<td><b>Residential Number</b></td><td><input type="text" name="txt_residential_number" id="txt_residential_number" value="<?php echo $row['residential_number'];  ?>" onkeyup="check_field('txt_residential_number');" /></td></tr>

<tr><td colspan="4"><center><input type="button" name="btn_updateemp" id="btn_updateemp" value="Update" onclick="updateemp();"/></center></td></tr>

</table>
</form>
<?php
}
?>

<center><table align="center" width="750" id="employee_file_upload_table"><tr><td>
<?php
//include("employee_file_updoad.php");
//employee_file_upload($code,'update_emp.php',$_POST,'txt_emp_no',$code);
include("generic_file_upload.php");
generic_file_upload('','','','update_emp.php',$_POST,'txt_emp_no',$code, '/INTERNAL WORK/HR/', 'EMPLOYEE');

?>
</td></tr></table></center>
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
