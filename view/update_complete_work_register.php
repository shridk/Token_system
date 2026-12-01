<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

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
<script type="text/javascript">
function displayimage()
{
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
var myTable = document.getElementById('displayimage');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","displayimage.php?",true);
xmlhttp.send();
}

</script>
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
	
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Complete Work Register</title>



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
                                        <h2 class="art-postheader"><center>Complete Work Register</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								<form action="#" name="customer_info"  method="post">
<table class="table" width="750" align="center">
<?php
$sq = mysql_query("select * from complete_work_reg where wcr_no='$_POST[txt_wcr_no]'");
while($row = mysql_fetch_assoc($sq))
{
?>


<tr><td><label><b>WCR NO*</b></label></td><td><input type="text" name="txt_wcr_no" id="txt_wcr_no" size="30" value="<?php echo $row['wcr_no']; ?>" disabled="disabled" /></td><td><b>Date*</b></td><td><input type="text" name="txt_date" id="txt_date" value="<?php echo $row['date']; ?>" /><button id="f_btn1">...</button></td>
</tr>

<tr><td><label><b>Name Of Client*</b></label></td><td colspan="3"><select name="txt_name_of_client" id="txt_name_of_client" style="width:200px">

<?php
$s1 = mysql_query("select * from customer_master where cust_code='$row[cust_code]'");
while($r = mysql_fetch_assoc($s1))
{
echo "<option selected='selected' value='$r[cust_code]'>$r[cust_name]</option>";
}
$sql= "select * from customer_master";
$result = mysql_query($sql);
while($row1 = mysql_fetch_array($result)) 
{
echo "<option value='$row1[cust_code]'>$row1[cust_name]</option>";
}

?>

</select>
</td></tr>


<tr><td><label><b>Company</b></b></label></td><td colspan="3"><input type="text" name="txt_company" id="txt_company" size="40" value="<?php echo $row['company']; ?>" /></td></tr>


<tr><td><label><b>Reg.No/Certificate No.</b></label></td><td colspan="3"><input type="text" name="txt_reg_no" id="txt_reg_no" size="40" value="<?php echo $row['reg_no']; ?>" /></td></tr>

<tr><td><label><b>Tally Receipt No.</b></label></td><td colspan="3"><input type="text" name="txt_tally_rec_no" id="txt_tally_rec_no" size="40" value="<?php echo $row['tally_rec_no']; ?>"  /></td></tr>

<tr></td><td><label><b>Work Done By</b></label></td><td colspan="3">

<select name="txt_work_done_by" id="txt_work_done_by" style="width:200px">
<?php
$s3 = mysql_query("select * from emp where emp_no='$row[work_done_by]' and  status<>'disabled'");
if($r3 = mysql_fetch_assoc($s3))
{
  echo "<option selected='selected' value='$r3[emp_no]'>$r3[emp_name]</option>";
}
else
{
  echo "<option selected='selected' value=''></option>";
}
$s2 = mysql_query("select * from emp where  status<>'disabled'");
while($r2 = mysql_fetch_assoc($s2))
{
  echo "<option value='$r2[emp_no]'>$r2[emp_name]</option>";
}

?>
</select>

</td>
</tr>

<tr></td><td><label><b>Amount Received</b></label></td><td  colspan="3"><input type="text"  name="txt_amt_reciv" id="txt_amt_reciv" size="40" value="<?php echo $row['amt_rev']; ?>" /></td>
</tr>


<tr><td><label><b>Attended By</b></label></td><td colspan="3">
<select name="txt_attended_by" id="txt_attended_by" style="width:200px">
<?php
$s3 = mysql_query("select * from emp where emp_no='$row[attended_by]' and  status<>'disabled'");
if($r3 = mysql_fetch_assoc($s3))
{
  echo "<option selected='selected' value='$r3[emp_no]'>$r3[emp_name]</option>";
}
else
{
  echo "<option selected='selected' value=''></option>";
}
$s2 = mysql_query("select * from emp where  status<>'disabled'");
while($r2 = mysql_fetch_assoc($s2))
{
  echo "<option value='$r2[emp_no]'>$r2[emp_name]</option>";
}

?>
</select>

</td>

<tr><td ><b>Upload Photo</b></td><td colspan="4"><input id="upload_file" type="file" name="upload_file" /> <input type="button" name="btn_upload" id="btn_uplaod" onclick="loadFile()" value="Upload" /><input type="button" name="btn_show" id="btn_show" onclick="displayimage()" value="Show" /><table id="displayimage"><tbody></tbody></table></td></tr>

<tr><td align="right" colspan="4"><a href="../upload/<?php echo $row['file_name']; ?>" title="<?php echo $row['file_name']; ?>" target="_blank"><img align="left" height="100px;" width="100" src="../upload/<?php echo $row['file_name']; ?>" /><input type="text" name="txt_upload_file1" id="txt_upload_file1" value="<?php echo $row['file_name']; ?>" style="display:none" /><b><?php echo $row['file_name']; ?></b></td></tr>

<tr><td colspan="4"><center><input type="button" name="btn_updatecompleteworkreg" id="btn_updatecompleteworkreg" value="Update"  /><input type="reset" name="btn_reset" value="Cancel" /></center></td></tr>

</table>
</form>
<?php
}
?>
<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script>

<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
      });
	  </script>
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_tally_entry_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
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
