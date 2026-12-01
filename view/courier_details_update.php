<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<link rel="stylesheet" href="../tabs.css" type="text/css" media="screen, projection"/>
<script type="text/javascript" src="../tab_js/jquery-1.3.2.min.js"></script>
	<script type="text/javascript" src="../tab_js/jquery-ui-1.7.custom.min.js"></script>
    <script type="text/javascript">
		$(function() {

			var $tabs = $('#tabs').tabs();
	
			$(".ui-tabs-panel").each(function(i){
	
			  var totalSize = $(".ui-tabs-panel").size() - 1;

		       });
			   
		});


function change_status(str)
{
	document.getElementById("txt_status").value = str;
}
    </script>
	
<script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" />

  

 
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
    <title> Update Courier Details</title>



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
   function validateform()
   {
     var a = document.getElementById("txt_wcr_no").value;
	 var b = document.getElementById("txt_date").value;
	 var c = document.getElementById("txt_name_of_client").value;
	 var obj1 = document.getElementById("btn_addcompleteworkreg");
	 
	 if(a!='' && b!='' && c!='select')
	 {
	    obj1.disabled = true;
	 }
	 else
	 {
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
<form name="frm_logout" id="frm_logout" method="post" action="../index.php">
								<table><tr><td width="950" valign="top">
                                <h1 class="art-logo-name"><a href="./index.html">Dahotre &amp; Dahotre</a></h1>
                                <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
												
						        </td>
							<td width="200" style="text-align:left" valign="bottom">
							<font face="Times New Roman, Times, serif" size="+1" color="#E87640">
							<?php
						  
						  
						   echo $_SESSION['txt_login_name'];
						  ?></font> <input type="submit" name="btn_logout" id="btn_logout" value="Logout"  style="background-color:#FF9966"/><!--<a href="change_password.php">Change Password</a> -->
						 </td></tr></table>
						 </form>                                                </div>
                
            </div>
            <div class="cleared reset-box"></div>
<div class="art-bar art-nav">
<div class="art-nav-outer">
	<!--<ul class="art-hmenu">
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
                                        <h2 class="art-postheader"><center>Update Courier Outward </center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								<br /><br /><center>
<form action="../report/courier_details_update.php" name="frm_courier" id="frm_courier" method="post" target="_blank">
<table border="1" align="center" width="700px">
<tr><td width="50%"><b> Courier Code</b><?php
$courier_code = $_POST['cmb_courier'];
$qry=mysql_query("select * from courier_details where courier_code='$courier_code'");
$row=mysql_fetch_assoc($qry);
?> </td><td> 

<input type="text" name="txt_courier_code" id="txt_courier_code" value="<?php echo $row['courier_code']; ?>" readonly="readonly"/></td></tr>

<?php $code = $row['courier_code']; ?>

<tr><td><b>Type</b></td><td><input type="text" name="txt_type" id="txt_type" value="<?php echo $row['type']; ?>" disabled="disabled" size="30"/></td></tr>
<?php 
$sq1=mysql_query("Select * from customer_master where cust_code='$row[cust_code]'");
while ($row3=mysql_fetch_assoc($sq1))
{
$cust_name=$row3['cust_name'];
}


?>
<tr><td><b>Customer</b></td><td><input type="text" name="txt_customer_code" id="txt_customer_code" value="<?php echo $row['cust_code']; ?>" disabled="disabled" size="30" style="display:none"  /><input type="text"  value="<?php echo $cust_name; ?>" disabled="disabled" size="30"  /></td></tr>
<tr><td><b>Content 1 :</b></td><td><input type="text" name="txt_content_1" id="txt_content_1" value="<?php echo $row['content_1']; ?>" disabled="disabled" size="30"/></td></tr>
<tr><td><b>Content 2 :</b></td><td><input type="text" name="txt_content_2" id="txt_content_2" value="<?php echo $row['content_2']; ?>" disabled="disabled" size="30"/></td></tr>
<tr><td><b>Content 3 :</b></td><td><input type="text" name="txt_content_3" id="txt_content_3" value="<?php echo $row['content_3']; ?>" disabled="disabled" size="30"/></td></tr>
<tr><td><b>Content 4 :</b></td><td><input type="text" name="txt_content_4" id="txt_content_4" value="<?php echo $row['content_4']; ?>" disabled="disabled" size="30"/></td></tr>
<tr><td><b>Content 5 :</b></td><td><input type="text" name="txt_content_5" id="txt_content_5" value="<?php echo $row['content_5']; ?>" disabled="disabled" size="30"/></td></tr>
<tr><td><b>Remark</b></td><td><input type="text" name="txt_remarks" id="txt_remarks" value="<?php echo $row['remarks']; ?>" disabled="disabled"/></td></tr>

<!--<tr><td><b>Courier Company Code</b></td><td><input type="text" name="txt_courier_company_code" id="txt_courier_company_code" value="<?php echo $row['courier_company_code']; ?>" disabled="disabled" size="30"/></td></tr>-->

<tr><td><b>Courier Company Code</b>&nbsp;&nbsp;</td><td><select name="txt_courier_company_code" id="txt_courier_company_code" disabled="disabled">

<?php
$qry2=mysql_query("select * from courier_company_master where courier_company_code='$row[courier_company_code]'");
while ($row2=mysql_fetch_assoc($qry2))
{
 echo "<option value='$row[courier_company_code]'> $row[courier_company_code]-$row2[courier_company_name]</option>";
 }
?>
<?php
$qry1=mysql_query("select * from courier_company_master");
while ($row1=mysql_fetch_assoc($qry1))
{
	echo "<option value='$row1[courier_company_code]'> $row1[courier_company_code]-$row1[courier_company_name]</option>";
}


?>
</select></td></tr>
<tr><td><b>Status</b></td><td><input type="text" name="txt_status" id="txt_status" value="<?php echo $row['status']; ?>" disabled="disabled" /></td></tr>

<tr><td><label><b>In Time</b></label></td><td colspan="3"><input type="text" name="txt_intime" id="txt_intime" size="30" value="<?php echo $row['in_time'] ?>" disabled="disabled"  /></tr>
<?php date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<tr><td><label><b>Out Time</b></label></td><td colspan="3"><input type="text" name="txt_outtime" id="txt_outtime" size="30" value="<?php echo $time ?>" disabled="disabled"  /></td></tr>
<tr><td colspan="3"> </td></tr>
<tr><td colspan="3"><center>
	<input type="submit" name="btn_print" id="btn_print" value="Print" /></center></td>
	</tr>
<tr><td colspan="3"> </td></tr>
</table>
</form>

<center><table width="700" align="center">
<?php
//include("courier_details_file_upload.php");
//courier_details_file_upload($code,'courier_details_update.php',$_POST,'courier_code',$code);

include("generic_file_upload.php");
generic_file_upload('','','','courier_details_update.php',$_POST,'cmb_courier',$code, '/INTERNAL WORK/COURIER/', 'COURIER OUTWARD');

?>
</table>
	   
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date_of_event",
        trigger    : "date_event",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	
	  
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "form_date",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
</center>



<div id="container">
		<div id="content" style="padding-top:-1px;">
	<div id="page-wrap">
		<div id="tabs">
    		<ul>

               
                <li><a href="#fragment-1">Create</a></li>	
    		    <li><a href="#fragment-2">Accept</a></li>
				<li><a href="#fragment-8">Checked</a></li>  
				<li><a href="#fragment-7">Dispatch</a></li>				                
        		<li><a href="#fragment-4">Deliver</a></li>
        		<li><a href="#fragment-3">Approve</a></li>			
			    <li><a href="#fragment-5">Authorize</a></li>			
        		<li><a href="#fragment-6">Return</a></li>  
		
    	   </ul>
		   

	
<?php
$sq1 = mysql_query("select * from login where username='$_SESSION[txt_login_name]'");
while($ro1 = mysql_fetch_assoc($sq1))
{
    $sq2 = mysql_query("select * from emp where emp_no='$ro1[emp_no]'");
	$ro2 = mysql_fetch_assoc($sq2);
	$login_name = $ro2['emp_name'];
	
	
	$sq3 = mysql_query("select * from dept where dept_no='$ro2[dept_no]'");
	$ro3 = mysql_fetch_assoc($sq3);
	$dept_name = $ro3['dept_name'];
	
	$sq4 = mysql_query("select * from emp where emp_no='$row[created_by]'");
	$ro4 = mysql_fetch_assoc($sq4);	
	$created_by = $ro4['emp_name'];
	
	

}
?>	   

<div id="fragment-1" class="ui-tabs-panel">
<center>
<table border="1" width="700px">

<tr><td width="50%"><b>Created By</b></td><td><input type="text" name="txt_created_by" id = "txt_created_by" value="<?php echo $created_by; ?>" disabled="disabled"/></td></tr>
<tr><td><b>Created Date</b></td><td><input type="text" name="txt_created_date" id = "txt_created_date" value="<?php echo $row['created_date']; ?>" disabled="disabled"/></td></tr>
<tr><td><b>Created By Deaprtment</b></td><td><input type="text" name="txt_created_by_department" id = "txt_created_by_department" value="<?php echo $row['created_by_department']; ?>" disabled="disabled" style="display:none;"/><input type="text"  value="<?php echo $dept_name; ?>" disabled="disabled"/></td></tr>
<tr><td><b>Created Remarks</b></td><td><input type="text" name="txt_created_remarks" id="txt_created_remarks" value="<?php echo $row['created_remarks']; ?>" disabled="disabled" /></td></tr>
</table>
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />
<div id="error1"></div></div>



<div id="fragment-2" class="ui-tabs-panel ui-tabs-hide">
<center><table border="1" width="700px">

<tr><td width="50%"><b>Accepted On</b></td><td><input type="text" name="txt_accepted_on" id = "txt_accepted_on" disabled="disabled"  value="<?php if ($row['accepted_on']=='0000-00-00'){echo date('Y/m/d');}else {echo $row['accepted_on'];	}?>" /></td></tr>

<?php if ($row['accepted_by']!='')
{
$sq5 = mysql_query("select * from emp where emp_no='$row[accepted_by]'");
$ro5 = mysql_fetch_assoc($sq5);	
}
?>

<tr><td><b>Accepted By</b></td><td><input type="text" name="txt_accepted_by1" id = "txt_accepted_by1" disabled="disabled" value="<?php if ($row['accepted_by']!=''){echo $ro5['emp_name'];} else{echo $login_name;} ?>"/>
<input type="text" name="txt_accepted_by" id = "txt_accepted_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Accepted Remarks</b></td><td><input type="text" name="txt_accepted_remarks" id="txt_accepted_remarks" value="<?php echo $row['accepted_remarks']; ?>"/></td></tr>
</table>
<?php 
 if(($_SESSION['user_role']=='Receptionist' || $_SESSION['user_role']=='Admin') && $row['status']=='Created')
 {
 ?>

<input type="button" name="btn_accept" id="btn_accept" value="Accept" onclick="change_status('Accepted')"/>
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />
<?php }?>

<div id="error1"></div></div>



<div id="fragment-8" class="ui-tabs-panel ui-tabs-hide">
<center><table border="1" width="700px">
<tr><td width="50%"><b>Checked On</b></td><td><input type="text" name="txt_checked_on" id = "txt_checked_on" disabled="disabled"  value="<?php if ($row['checked_on']=='0000-00-00'){echo date('Y/m/d');}else {echo $row['checked_on'];	}?>" /></td></tr>

<?php if ($row['checked_on']!='')
{
$sq5 = mysql_query("select * from emp where emp_no='$row[checked_by]'");
$ro5 = mysql_fetch_assoc($sq5);	
}
?>

<tr><td><b>Checked By</b></td><td><input type="text" name="txt_checked_by1" id = "txt_checked_by1" disabled="disabled" value="<?php if ($row['checked_by']!=''){echo $ro5['emp_name'];} else{echo $login_name;} ?>"/>
<input type="text" name="txt_checked_by" id = "txt_checked_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Checked Remarks</b></td><td><input type="text" name="txt_checked_remarks" id="txt_checked_remarks" value="<?php echo $row['checked_remarks']; ?>"/></td></tr>
</table>
<?php 
 if($_SESSION['user_role']=='Manager' &&  $row['status']=='Accepted')
 {
 ?>

<input type="button" name="btn_checked" id="btn_checked" value="Check" onclick="change_status('Checked')"/>
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />
<?php }?>

<div id="error1"></div></div>



<div id="fragment-3" class="ui-tabs-panel">
<center><table border="1" width="700px">
<?php if ($row['approved_by']!='')
{
$sq5 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
$ro5 = mysql_fetch_assoc($sq5);	
}
?>

<tr><td width="50%"><b>Approved OK </b></td><td><input type="radio" name="rd_approved_ok" id="rd_approved_ok"  value="yes" <?php if($row['approved_ok']=='yes'){?> checked="checked"<?php } ?> />Yes &nbsp;&nbsp;<input type="radio" name="rd_approved_ok" id="rd_approved_ok" value="no" <?php if($row['approved_ok']=='no'){?> checked="checked"<?php } ?>/>No</td></tr>
<tr><td><b>Approved Date</b></td><td><input type="text" name="txt_approved_date" id = "txt_approved_date" disabled="disabled" value="<?php if ($row['approved_date']=='0000-00-00'){echo date('Y/m/d');}else {echo $row['approved_date'];	}?>" /></td></tr>
<tr><td><b>Approved By</b></td><td><input type="text" name="txt_approved_by1" id = "txt_approved_by1" disabled="disabled" value="<?php if ($row['approved_by']!=''){echo $ro5['emp_name'];} else{echo $login_name;} ?>"/>
<input type="text" name="txt_approved_by" id = "txt_approved_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/>
</td></tr>
	<tr><td><b>Approved Remarks</b></td><td><input type="text" name="txt_approved_remarks" id="txt_approved_remarks" value="<?php echo $row['approved_remarks']; ?>"/></td></tr>
</table>
<?php 
 if($_SESSION['user_role']=='General Manager' &&  $row['status']=='Delivered')
 {
 ?>
<input type="button" name="btn_approve" id="btn_approve" value="Approve" onclick="change_status('Approved')" />
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />

<?php } ?>
<div id="error1"></div></div>




<div id="fragment-4" class="ui-tabs-panel">
<center><table border="1" width="700px">
<?php if ($row['delivery_acknowledged_by']!='')
{
$sq5 = mysql_query("select * from emp where emp_no='$row[delivery_acknowledged_by]'");
$ro5 = mysql_fetch_assoc($sq5);	
}
?>
<tr><td><b>Delivered Date</b></td><td><input type="text" name="txt_delivered_date" id = "txt_delivered_date" disabled="disabled" value="<?php if ($row['delivered_date']=='0000-00-00'){echo date('Y/m/d');}else {echo $row['delivered_date'];	}?>" /></td></tr>
<tr><td><b>Delivery Acknowledged By</b></td><td><input type="text" name="txt_delivery_acknowledged_by1" id="txt_delivery_acknowledged_by1" value="<?php if ($row['delivery_acknowledged_by']!=''){echo $ro5['emp_name'];} else{echo $login_name;} ?>" disabled="disabled"/>
<input type="text" name="txt_delivery_acknowledged_by" id="txt_delivery_acknowledged_by" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/>
</td></tr>
<tr><td width="50%"><b>Delivered Code</b></td><td><input type="text" name="txt_delivered_code" id = "txt_delivered_code" value="<?php echo $row['delivered_code']; ?>"/></td></tr>
<tr><td><b>Delivered Remarks</b></td><td><input type="text" name="txt_delivered_remarks" id="txt_delivered_remarks" value="<?php echo $row['delivered_remarks']; ?>"/></td></tr>
</table>
<?php 
 if(($_SESSION['user_role']=='Receptionist' || $_SESSION['user_role']=='Admin') &&  $row['status']=='Dispatched')
 {
 ?>

<input type="button" name="btn_deliver" id="btn_deliver" value="Deliver" onclick="change_status('Delivered')"/>
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />
<?php  }?>
<div id="error1"></div></div>




<div id="fragment-5" class="ui-tabs-panel">
<center><table border="1" width="700px">
<?php if ($row['authorized_by']!='')
{
$sq5 = mysql_query("select * from emp where emp_no='$row[authorized_by]'");
$ro5 = mysql_fetch_assoc($sq5);	
}
?>
<tr><td width="50%"><b>Authorized Date</b></td><td><input type="text" name="txt_authorized_date" id = "txt_authorized_date" disabled="disabled" value="<?php if ($row['authorized_date']=='0000-00-00'){echo date('Y/m/d');}else {echo $row['authorized_date'];	}?>" /></td></tr>
<tr><td><b>Authorized By</b></td><td><input type="text" name="txt_authorized_by1" id = "txt_authorized_by1" disabled="disabled" value="<?php if ($row['authorized_by']!=''){echo $ro5['emp_name'];} else{echo $login_name;} ?>"/>
<input type="text" name="txt_authorized_by" id = "txt_authorized_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/>
</td></tr>
<tr><td><b>Authorized Remarks</b></td><td><input type="text" name="txt_authorized_remarks" id="txt_authorized_remarks" value="<?php echo $row['authorized_remarks']; ?>"/></td></tr></table>
<?php 
 if($_SESSION['user_role']=='Admin' && $row['status']=='Approved')
 {
 ?>

<input type="button" name="btn_authorize" id="btn_authorize" value="Authorize" onclick="change_status('Authorized')" />
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />
<?php }?>
<div id="error1"></div></div>




<div id="fragment-6" class="ui-tabs-panel">
<center><table border="1" width="700px">
<?php if ($row['return_accepted_by']!='')
{
$sq5 = mysql_query("select * from emp where emp_no='$row[return_accepted_by]'");
$ro5 = mysql_fetch_assoc($sq5);	
}
?>
<tr><td width="50%"><b>Returned Date</b></td><td><input type="text" name="txt_returned_date" id = "txt_returned_date" disabled="disabled" value="<?php echo date('Y/m/d'); ?>" /></td></tr>
<tr><td><b>Return Accepted By</b></td><td><input type="text" name="txt_return_accepted_by1" id = "txt_return_accepted_by1" disabled="disabled" value="<?php if ($row['return_accepted_by']!=''){echo $ro5['emp_name'];} else{echo $login_name;} ?>" />
<input type="text" name="txt_return_accepted_by" id = "txt_return_accepted_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/>
</td></tr>
<tr><td><b>Returned Reason</b></td><td><input type="text" name="txt_returned_reason" id = "txt_returned_reason" value="<?php echo $row['returned_reason']; ?>" /></td></tr>
<tr><td><b>Returned Remarks</b></td><td><input type="text" name="txt_returned_remarks" id="txt_returned_remarks" value="<?php echo $row['returned_remarks']; ?>" /></td></tr></table>
<?php 
 if(($_SESSION['user_role']=='Receptionist' || $_SESSION['user_role']=='Admin') && $row['status']=='Authorized')
 {
 ?>
<input type="button" name="btn_return" id="btn_return" value="Return" onclick="change_status('Returned')"/>
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />

<?php } ?>
<div id="error1"></div></div>

<div id="fragment-7" class="ui-tabs-panel ui-tabs-hide">
<center><table border="1" width="700px">
<?php if ($row['dispatched_by']!='')
{
$sq5 = mysql_query("select * from emp where emp_no='$row[dispatched_by]'");
$ro5 = mysql_fetch_assoc($sq5);
}
?>
<tr><td width="50%"><b>Dispatched On</b></td><td><input type="text" name="txt_dispatched_on" id = "txt_dispatched_on" disabled="disabled"  value="<?php echo date('Y/m/d');?>" /></td></tr>
<tr><td><b>Dispatched By</b></td><td><input type="text" name="txt_dispatched_by" id = "txt_dispatched_by" disabled="disabled" value="<?php if ($row['dispatched_by']!=''){echo $ro5['emp_name'];} else{echo $login_name;} ?>"/>
<input type="text" name="txt_dispatched_by_no" id = "txt_dispatched_by_no" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Dispatch to Person</b></td><td><input type="text" name="txt_dispatch_to_person" id="txt_dispatch_to_person" value="<?php echo $row['dispatch_to_person'];  ?>" /></td></tr>
<tr><td><b>Contact No.</b></td><td><input type="text" name="txt_contact_no" id="txt_contact_no"  value="<?php echo $row['contact_no']; ?>"/></td></tr>
</table>
<?php 
 if(($_SESSION['user_role']=='Receptionist' || $_SESSION['user_role']=='Admin')  && $row['status']=='Checked' )
 {
 ?>
<input type="button" name="btn_dispatch" id="btn_dispatch" value="Dispatch" onclick="change_status('Dispatch')"/>
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />
<?php }?>
<div id="error1"></div></div>

</div></div></div></div>
<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script>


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
