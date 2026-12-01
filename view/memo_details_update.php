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
	
			 /** if (i != totalSize) {
			      next = i + 2;
		   		  $(this).append("<a href='#' class='next-tab mover' rel='" + next + "'>Next  &#187;</a>");
			  }
	  
			  if (i != 0) {
			      prev = i;
		   		  $(this).append("<a href='#' class='prev-tab mover' rel='" + prev + "'>&#171; Prev </a>");
			  }

   		
			});
	
			$('.next-tab, .prev-tab').click(function() {
			       var save_btn = document.getElementById('btn_add_personal_info');
				   if(save_btn.disabled == true)
				   {
		           	$tabs.tabs('select', $(this).attr("rel"));
		           	return false;
				   }
				   else
				   {
				   var r = confirm("Do you want to save Personal Information???");
				   	if (r==true)
  					{
  						add_personal_info();
						$tabs.tabs('select', $(this).attr("rel"));
						return false;
  					}
					else
  					{
  						return false;
  					}
				   
				   }*/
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
    <title>Update Memo Details</title>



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
   
   function rm_msg()
   {
     document.getElementById("error").innerHTML = '';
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
                                        <h2 class="art-postheader"><center>Update Memo Details </center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								<br /><br /><center><form name="frm_memo" id="frm_memo" method="post" action="#">
<table border="1" align="center" width="700px">
<tr><td width="50%"><b> Memo Code</b>
<?php
function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
$date='';
if($regis_date=='00-00-0000')
{
 $date;
}
else{
return $regis_date;
}
}

$memo_code = $_POST['cmb_memo'];
$qry=mysql_query("select * from memo_details where memo_code='$memo_code'");
$row=mysql_fetch_assoc($qry);

$code = $row['memo_code'];
?> </td><td> 
<input type="text" name="txt_memo_code" id="txt_memo_code" value="<?php echo $row['memo_code']; ?>" disabled="disabled"/></td></tr>
<tr><td><b>Priority</b></td><td><input type="text" name="txt_priority" id="txt_priority" value="<?php echo $row['priority']; ?>" disabled="disabled" size="30"/></td></tr>
<?php 
$sq1=mysql_query("Select * from emp where emp_no='$row[issued_to]'");
while ($row3=mysql_fetch_assoc($sq1))
{
$emp_name=$row3['emp_name'];
}
?>
<tr><td><b>Issued To</b></td><td><input type="text" name="txt_issued_to" id="txt_issued_to" value="<?php echo $row['issued_to']; ?>" disabled="disabled" size="30" style="display:none"  /><input type="text" value="<?php echo $emp_name; ?>" disabled="disabled" size="30"  /></td></tr>
<?php 
$sq1=mysql_query("Select * from customer_master where cust_code='$row[client_code]'");
$row3=mysql_fetch_assoc($sq1);
$cust_name=$row3['cust_name'];
?>
<tr><td><b>Client (Code - Name)</b></td><td><input type="text" name="txt_client_code" id="txt_client_code" value="<?php echo $row['client_code']; ?>" disabled="disabled" size="30" style="display:none"/><input type="text" value="<?php echo $row['client_code']." - ".$cust_name; ?>" disabled="disabled" size="30"/></td></tr>
<tr><td><b>Subject</b></td><td><input type="text" name="txt_subject" id="txt_subject" value="<?php echo $row['subject']; ?>" disabled="disabled" size="30"/></td></tr>
<?php if ($row['status']=='Created')
{

?>
<tr><td><b>Content 1<font color="#FF0000">*</font> :</b></td><td><textarea name="txt_content_1" id="txt_content_1" cols="50" rows="5"><?php echo $row['content_1']; ?></textarea></td></tr>
<tr><td><b>Content 2 :</b></td><td><textarea name="txt_content_2" id="txt_content_2" cols="50" rows="5"><?php echo $row['content_2']; ?></textarea></td></tr>

<!------------------lower fields have been hidden-------------------- -->
<tr style="display:none"><td><b>Content 3 :</b></td><td><textarea name="txt_content_3" id="txt_content_3" cols="50" rows="5"><?php echo $row['content_3']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 4 :</b></td><td><textarea name="txt_content_4" id="txt_content_4" cols="50" rows="5"><?php echo $row['content_4']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 5 :</b></td><td><textarea name="txt_content_5" id="txt_content_5" cols="50" rows="5"><?php echo $row['content_5']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 6 :</b></td><td><textarea name="txt_content_6" id="txt_content_6" cols="50" rows="5"><?php echo $row['content_6']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 7 :</b></td><td><textarea name="txt_content_7" id="txt_content_7" cols="50" rows="5"><?php echo $row['content_7']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 8 :</b></td><td><textarea name="txt_content_8" id="txt_content_8" cols="50" rows="5"><?php echo $row['content_8']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 9 :</b></td><td><textarea name="txt_content_9" id="txt_content_9" cols="50" rows="5"><?php echo $row['content_9']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 10 :</b></td><td><textarea name="txt_content_10" id="txt_content_10" cols="50" rows="5"><?php echo $row['content_10']; ?></textarea></td></tr>
<!-------------------------------------------------------------------------- -->
<tr><td><b>Remark</b></td><td><input type="text" name="txt_remarks" id="txt_remarks" value="<?php echo $row['remarks']; ?>"/></td></tr> 
<tr><td><b>Rejected Remark</b></td><td><textarea name="txt_rejected_remarks_old" id="txt_rejected_remarks_old" cols="50" rows="5" disabled="disabled"><?php echo $row['rejected_remarks']; ?></textarea><input type="text" name="txt_rejected_remarks_new" id="txt_rejected_remarks_new"/></td></tr> 

<?php
}
else if ($row['status']!='Created')
{ 

?>
<tr><td><b>Content 1 :</b> <font color="#FF0000">*</font></td><td><textarea name="txt_content_1" id="txt_content_1" cols="50" rows="5" disabled="disabled"><?php echo $row['content_1']; ?></textarea></td></tr>
<tr><td><b>Content 2 :</b></td><td><textarea name="txt_content_2" id="txt_content_2" cols="50" rows="5" disabled="disabled"><?php echo $row['content_2']; ?></textarea></td></tr>
<!------------------lower fields have been hidden-------------------- -->
<tr style="display:none"><td><b>Content 3 :</b></td><td><textarea name="txt_content_3" id="txt_content_3" cols="50" rows="5" disabled="disabled"><?php echo $row['content_3']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 4 :</b></td><td><textarea name="txt_content_4" id="txt_content_4" cols="50" rows="5" disabled="disabled"><?php echo $row['content_4']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 5 :</b></td><td><textarea name="txt_content_5" id="txt_content_5" cols="50" rows="5" disabled="disabled"><?php echo $row['content_5']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 6 :</b></td><td><textarea name="txt_content_6" id="txt_content_6" cols="50" rows="5" disabled="disabled"><?php echo $row['content_6']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 7 :</b></td><td><textarea name="txt_content_7" id="txt_content_7" cols="50" rows="5" disabled="disabled"><?php echo $row['content_7']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 8 :</b></td><td><textarea name="txt_content_8" id="txt_content_8" cols="50" rows="5" disabled="disabled"><?php echo $row['content_8']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 9 :</b></td><td><textarea name="txt_content_9" id="txt_content_9" cols="50" rows="5" disabled="disabled"><?php echo $row['content_9']; ?></textarea></td></tr>
<tr style="display:none"><td><b>Content 10 :</b></td><td><textarea name="txt_content_10" id="txt_content_10" cols="50" rows="5" disabled="disabled"><?php echo $row['content_10']; ?></textarea></td></tr>
<!-------------------------------------------------------------------------- -->

<tr><td><b>Remark</b></td><td><input type="text" name="txt_remarks" id="txt_remarks" value="<?php echo $row['remarks']; ?>" disabled="disabled"/></td></tr>
<tr><td><b>Rejected Remark</b></td><td><textarea name="txt_rejected_remarks_old" id="txt_rejected_remarks_old" cols="50" rows="5" disabled="disabled"><?php echo $row['rejected_remarks']; ?></textarea><input type="text" name="txt_rejected_remarks_new" id="txt_rejected_remarks_new"/></td></tr> 

<?php
} ?>
<tr><td><b>Status</b></td><td><input type="text" name="txt_status" id="txt_status" value="<?php echo $row['status']; ?>" disabled="disabled" /></td></tr>
<tr><td><label><b>Issued Time</b></label></td><td colspan="3"><input type="text" name="txt_issued_time" id="txt_issued_time" size="30" value="<?php echo $row['issued_time'] ?>" disabled="disabled"  /></tr>
</table>

<div id="container">
		<div id="content" style="padding-top:-1px;">
	<div id="page-wrap">
		<div id="tabs">
    		<ul>

               
                <li><a href="#fragment-1" onclick="rm_msg();">Create</a></li>	
				<li><a href="#fragment-6" onclick="rm_msg();">Seen</a></li>					
        		<li><a href="#fragment-5" onclick="rm_msg();">Task Done</a></li>					
    		    <li><a href="#fragment-2" onclick="rm_msg();">Complete</a></li>			
        		<li style="display:none"><a href="#fragment-3" onclick="rm_msg();">Approve</a></li>				
        		<li style="display:none"><a href="#fragment-4" onclick="rm_msg();">Authorized</a></li>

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
	
	$sq3 = mysql_query("select * from emp where emp_no='$row[created_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$created_by = $ro3['emp_name'];

	$sq3 = mysql_query("select * from emp where emp_no='$row[completed_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$completed_by = $ro3['emp_name'];

	$sq3 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$approved_by = $ro3['emp_name'];

	$sq3 = mysql_query("select * from emp where emp_no='$row[authorized_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$authorized_by = $ro3['emp_name'];	
	
	$sq3 = mysql_query("select * from emp where emp_no='$row[task_done_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$task_done_by = $ro3['emp_name'];	
	
	$sq3 = mysql_query("select * from emp where emp_no='$row[seen_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$seen_by = $ro3['emp_name'];
	
	$sq3 = mysql_query("select * from emp where emp_no='$row[cc_1]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$cc1 = $ro3['emp_name'];
	
	$sq3 = mysql_query("select * from emp where emp_no='$row[cc_2]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$cc2 = $ro3['emp_name'];
	
	$sq3 = mysql_query("select * from emp where emp_no='$row[cc_3]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$cc3 = $ro3['emp_name'];
}
?>	   

<div id="fragment-1" class="ui-tabs-panel">
<center>
<table border="1" width="700px" align="left">

<tr><td width="50%"><b>Created By</b></td><td><input type="text" name="txt_created_by" id = "txt_created_by" value="<?php echo $created_by; ?>" disabled="disabled"/></td></tr>
<tr><td><b>Issued Date</b></td><td><input type="text" name="txt_issued_date" id = "txt_issued_date" value="<?php echo dateconvert($row['issued_date']); ?>" disabled="disabled"/></td></tr>
<tr><td><b>Created By Deaprtment</b></td><td><input type="text" name="txt_created_by_department" id = "txt_created_by_department" value="<?php echo $row['created_by_department']; ?>" disabled="disabled" style="display:none;"/><input type="text"  value="<?php echo $dept_name; ?>" disabled="disabled"/></td></tr>
<tr><td><b>Created Remarks</b></td><td><input type="text" name="txt_created_remarks" id="txt_created_remarks" value="<?php echo $row['created_remarks']; ?>" disabled="disabled" /></td></tr>
</table>
<?php 
if($_SESSION['emp_number']== $row['created_by'] && $row['status']=='Created')
{
?>
<input type="button" name="btn_memo_update" id="btn_memo_update" value="Update" />
<input type="button" name="btn_memo_cancel" id="btn_memo_cancel" value="Cancel" />
<?php
}
?>
<!--<div id="error1"></div--></div>



<div id="fragment-2" class="ui-tabs-panel ui-tabs-hide">
<center><table border="1" width="700px" align="left">
<tr><td><b>Completed By</b></td><td><input type="text" name="txt_completed_by1" id = "txt_completed_by1" disabled="disabled" value="<?php if ($row['completed_by']!=''){echo $completed_by;} else{echo $login_name;} ?>"/>
<tr><td width="50%"><b>Completed Date</b></td><td><input type="text" name="txt_completed_date" id = "txt_completed_date" disabled="disabled"  value="<?php if ($row['completed_date']=='0000-00-00'){echo date('d-m-Y');}else {echo dateconvert($row['completed_date']);	}?>" /></td></tr>

<input type="text" name="txt_completed_by" id = "txt_completed_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Completed Remarks</b></td><td><input type="text" name="txt_completed_remarks" id="txt_completed_remarks" value="<?php echo $row['completed_remarks']; ?>"/></td></tr>
</table>
<?php 
if($_SESSION['emp_number']== $row['created_by'] && $row['status']=='Memo Task Done')
{
 ?>

<input type="button" name="btn_memo_complete" id="btn_memo_complete" value="Complete" onclick="change_status('Completed')"/>
<input type="button" name="btn_memo_reject" id="btn_memo_reject" value="Rejected" onclick="change_status('Created')"/><input type="button" name="btn_memo_cancel" id="btn_memo_cancel" value="Cancel" />
<?php
}
?>

<!--<div id="error1"></div> --></div>


<div id="fragment-3" class="ui-tabs-panel" style="display:none">
<center><table border="1" width="700px" align="left">
<tr><td><b>Approved By</b></td><td><input type="text" name="txt_approved_by1" id = "txt_approved_by1" disabled="disabled" value="<?php if ($row['approved_by']!=''){echo $approved_by;} else{echo $login_name;} ?>"/>
<tr><td width="50%"><b>Approved Date</b></td><td><input type="text" name="txt_approved_date" id = "txt_approved_date" disabled="disabled"  value="<?php if ($row['approved_date']=='0000-00-00'){echo date('d-m-Y');}else {echo dateconvert($row['approved_date']);	}?>" /></td></tr>

<input type="text" name="txt_approved_by" id = "txt_approved_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Approved Remarks</b></td><td><input type="text" name="txt_approved_remarks" id="txt_approved_remarks" value="<?php echo $row['approved_remarks']; ?>"/></td></tr>
</table>
<?php 
 if(($_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager') && $row['status']=='Completed')
 {
 ?>

<input type="button" name="btn_memo_approve" id="btn_memo_approve" value="Approve" onclick="change_status('Approved')"/>
<input type="button" name="btn_memo_reject" id="btn_memo_reject" value="Rejected" onclick="change_status('Memo Task Done')"/>
<input type="button" name="btn_memo_cancel" id="btn_memo_cancel" value="Cancel" />
<?php
 }
 ?>

<!--<div id="error1"></div> --></div>




<div id="fragment-4" class="ui-tabs-panel" style="display:none">
<center><table border="1" width="700px" align="left">
<tr><td><b>Authorized By</b></td><td><input type="text" name="txt_authorized_by1" id = "txt_authorized_by1" disabled="disabled" value="<?php if ($row['authorized_by']!=''){echo $authorized_by;} else{echo $login_name;} ?>"/>
<tr><td width="50%"><b>Authorized Date</b></td><td><input type="text" name="txt_authorized_date" id = "txt_authorized_date" disabled="disabled"  value="<?php if ($row['authorized_date']=='0000-00-00'){echo date('d-m-Y');}else {echo dateconvert($row['authorized_date']);	}?>" /></td></tr>

<input type="text" name="txt_authorized_by" id = "txt_authorized_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Authorized Remarks</b></td><td><input type="text" name="txt_authorized_remarks" id="txt_authorized_remarks" value="<?php echo $row['authorized_remarks']; ?>"/></td></tr>
</table>
<?php 
 if($_SESSION['user_role']=='Admin' && $row['status']=='Approved')
 {
 ?>

<input type="button" name="btn_memo_authorize" id="btn_memo_authorize" value="Authorize" onclick="change_status('Authorized')"/>
<input type="button" name="btn_memo_reject" id="btn_memo_reject" value="Rejected" onclick="change_status('Completed')"/>
<input type="button" name="btn_memo_cancel" id="btn_memo_cancel" value="Cancel" />
<?php
 }
 ?>

<!--<div id="error1"></div> --></div>
<div id="fragment-5" class="ui-tabs-panel ui-tabs-hide">
<center><table border="1" width="700px" align="left">
<tr><td><b>Task Done By</b></td><td><input type="text" name="txt_task_done_by1" id = "txt_task_done_by1" disabled="disabled" value="<?php if ($row['task_done_by']!=''){echo $task_done_by;} else{echo $login_name;} ?>"/>
<tr><td width="50%"><b>Task Done Date</b></td><td><input type="text" name="txt_task_done_date" id = "txt_task_done_date" disabled="disabled"  value="<?php if ($row['task_done_date']=='0000-00-00'){echo date('d-m-Y');}else {echo dateconvert($row['task_done_date']);	}?>" /></td></tr>

<input type="text" name="txt_task_done_by" id = "txt_task_done_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Task Done Remarks</b></td><td><input type="text" name="txt_task_done_remarks" id="txt_task_done_remarks" value="<?php echo $row['task_done_remarks']; ?>"/></td></tr>
</table>
<?php 
if($_SESSION['emp_number']== $row['issued_to']  && $row['status']=='Seen')
{
 ?>
<input type="button" name="btn_memo_task_done" id="btn_memo_task_done" value="Task Done" onclick="change_status('Memo Task Done')"/>
<input type="button" name="btn_memo_cancel" id="btn_memo_cancel" value="Cancel" />
<?php
}
?>
<!--<div id="error1"></div> --></div>

<div id="fragment-6" class="ui-tabs-panel ui-tabs-hide">
<center><table border="1" width="700px" align="left">
<tr><td><b>Seen By</b></td><td><input type="text" name="txt_seen_by1" id = "txt_seen_by1" disabled="disabled" value="<?php
if ($_SESSION['emp_number']==$row['issued_to'])
{
	if ($row['seen_by']!='')
	{	echo $seen_by;	} 
	else
	{	echo $login_name;	} 
}
else if($_SESSION['emp_number']==$row['cc_1'] && $row['seen_date_cc_1']=='0000-00-00')
{
	echo $cc1;
}
else if($_SESSION['emp_number']==$row['cc_2'] && $row['seen_date_cc_2']=='0000-00-00')
{
	echo $cc2;
}
else if($_SESSION['emp_number']==$row['cc_3'] && $row['seen_date_cc_3']=='0000-00-00')
{
	echo $cc3;
}
else
{
	echo "";
}

?>"/>
<tr><td width="50%"><b>Seen Date</b></td><td><input type="text" name="txt_seen_date" id = "txt_seen_date" disabled="disabled"  value="<?php if ($row['task_done_date']=='0000-00-00'){echo date('d-m-Y');}else {echo dateconvert($row['task_done_date']);	}?>" /></td></tr>
<input type="text" name="txt_seen_by" id = "txt_seen_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Seen Remarks</b></td><td><input type="text" name="txt_seen_remarks" id="txt_seen_remarks" value="<?php
if ($_SESSION['emp_number']==$row['issued_to'])
{
	if ($row['seen_remarks']!='')
	{	echo $row['seen_remarks'];	} 
	else
	{	echo "";	} 
}
else if($_SESSION['emp_number']==$row['cc_1'])
{
	echo $row['remarks_cc_1'];
}
else if($_SESSION['emp_number']==$row['cc_2'])
{
	echo $row['remarks_cc_2'];
}
else if($_SESSION['emp_number']==$row['cc_3'])
{
	echo $row['remarks_cc_3'];
}
else
{
	echo "";
}

?>"/></td></tr>
</table>
<?php 
if($_SESSION['emp_number']== $row['issued_to']  && $row['status']=='Created')
{
?>
<input type="button" name="btn_memo_seen" id="btn_memo_seen" value="Seen" onclick="change_status('Seen')"/>
<?php 
}
?>
<?php 
if($_SESSION['emp_number']==$row['cc_1'] && $row['seen_date_cc_1']=='0000-00-00')
{
?>
<input type="button" name="btn_memo_seen_cc_1" id="btn_memo_seen_cc_1" value="Seen" onclick="change_status('Seen')"/>
<?php 
}
?>
<?php 
if($_SESSION['emp_number']==$row['cc_2'] && $row['seen_date_cc_2']=='0000-00-00')
{
?>
<input type="button" name="btn_memo_seen_cc_2" id="btn_memo_seen_cc_2" value="Seen" onclick="change_status('Seen')"/>
<?php 
}
?>
<?php 
if($_SESSION['emp_number']==$row['cc_3'] && $row['seen_date_cc_3']=='0000-00-00')
{
?>
<input type="button" name="btn_memo_seen_cc_3" id="btn_memo_seen_cc_3" value="Seen" onclick="change_status('Seen')"/>
<?php 
}
?>
<!--<div id="error1"></div> --></div>
</div></div></div></div>




</form>
<div id="error"></div>

<table width="700" align="center">
<tr id="captionRow">

<?php
//include("memo_update_file_upload.php");
//memo_update_upload_file($code,'memo_details_update.php',$_POST,'memo_code',$code);
include("generic_file_upload.php");
generic_file_upload('','','','memo_details_update.php',$_POST,'cmb_memo',$code, '/INTERNAL WORK/MEMO/', 'MEMO');
?>
</tr>
</table>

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
