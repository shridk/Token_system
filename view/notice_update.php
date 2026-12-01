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
    <title>Update Notice Details</title>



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
                                        <h2 class="art-postheader"><center>Update Notice Details </center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								<br /><br /><center>
 <form action="#" name="frm_notice" method="post">
 <table width="750">
 
<?php 
function dateconvert($regis_date) 
{
	 list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
	$regis_date = "$year-$month-$day";
	$date='';
	if($regis_date=='00-00-0000')
	{
	 $date;
	}
	else
	{
	return $regis_date;
	}
}

$count = 0;
$sql=mysql_query("select * from notice_master where notice_id='$_POST[cmb_notice]'");
$row = mysql_fetch_assoc($sql);
?>
<tr><td><b>Notice ID</b></td><td><input type="text" name="txt_notice_id" id="txt_notice_id" value = "<?php echo $row['notice_id']; ?>" /></td>
<td><b>Department</b></td><td><select name="cmb_department_id" id="cmb_department_id">
<?php
if ($row['department_id']=='General Notice')
{	
//$dept_name_res ="General Notice";
$dept_name='General Notice'	;?>
<option value="<?php echo $dept_name; ?>" selected="selected"><?php echo $dept_name; ?></option>
<?php
}
else
{	$dept_name_res=mysql_fetch_assoc(mysql_query("select dept_no,dept_name from dept where dept_no='$row[department_id]'"));	

    $dept_name = $dept_name_res['dept_no'];
	?>
	<option value="<?php echo $dept_name; ?>" selected="selected"><?php echo $dept_name_res['dept_name']; ?></option>
<?php	
}
?>

<option>General Notice</option>
<?php 
$count = 0;
$depts=mysql_query("select * from dept order by dept_name");
while ($row_depts = mysql_fetch_assoc($depts))
{
	echo "<option value=".$row_depts['dept_no'].">".$row_depts['dept_name']."</option>";
}
?>
</select></td></tr>
<tr><td><b>Subject<font color="#FF0000">*</font></b></td><td colspan="3"><input type="text" name="txt_subject" id="txt_subject" size="90" value="<?php echo $row['subject']; ?>"/></td></tr>
<tr><td><b>Contents</b></td><td colspan="3"><textarea name="txt_contents" id="txt_contents" cols="100" rows="10"><?php echo $row['contents']; ?></textarea></td></tr>
<tr><td><b>Start Date<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_start_date" id="txt_start_date" size="25" disabled="disabled" value="<?php echo dateconvert($row['start_date']); ?>"/>&nbsp;<button id="f_btn1">...</button></td>
<td><b>End Date<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_end_date" id="txt_end_date" size="25" disabled="disabled" value="<?php echo dateconvert($row['end_date']); ?>"/>&nbsp;<button id="f_btn2">...</button></td></tr>
<tr><td><b>Status</b></td><td colspan="3"><input type="text" name="txt_status" id="txt_status" size="30" value="<?php echo $row['status']; ?>" disabled="disabled"/></td></tr>
<tr><td colspan="4">
</td></tr>
</table>

						   
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_start_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
      });
	  </script>	
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_end_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
      });
	  </script>	

	  

				   <div id="content" style="padding-top:-1px;">

	<div id="page-wrap">

		<div id="tabs">
    		<ul>

               
                <li><a href="#fragment-1" onclick="rm_msg();">Create</a></li>	
        		<li><a href="#fragment-2" onclick="rm_msg();">Approve</a></li>				
        		<!--<li><a href="#fragment-3" onclick="rm_msg();">Authorized</a></li> -->

    	   </ul>
		   

	
<?php
$sq1 = mysql_query("select * from login where username='$_SESSION[txt_login_name]'");
while($ro1 = mysql_fetch_assoc($sq1))
{
    $sq2 = mysql_query("select * from emp where emp_no='$ro1[emp_no]'");
	$ro2 = mysql_fetch_assoc($sq2);
	$login_name = $ro2['emp_name'];
	
	$sq3 = mysql_query("select * from emp where emp_no='$row[created_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$created_by = $ro3['emp_name'];

	$sq3 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$approved_by = $ro3['emp_name'];

	$sq3 = mysql_query("select * from emp where emp_no='$row[authorized_by]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$authorized_by = $ro3['emp_name'];	
	
}
?>	   

<div id="fragment-1" class="ui-tabs-panel">
<center> 
<table border="1" width="700px" align="left">
<tr>
<td colspan="2"><b>Created By</b></td><td colspan="2"><input type="text" name="txt_created_by" id="txt_created_by" size="30" value="<?php echo $row['created_by']; ?>" style="display:none"/><input type="text" name="txt_created_by1" id="txt_created_by1" size="30" value="<?php echo $created_by; ?>" disabled="disabled"/></td></tr>
<tr><td colspan="2"><b>Created Date </b></td><td colspan="2"><input type="text" name="txt_created_date" id="txt_created_date" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/></td></tr>
<tr><td colspan="2"><b>Created Remarks</b></td><td colspan="2"><input type="text" name="txt_created_remarks" id="txt_created_remarks" value="<?php echo $row['created_remarks']; ?>" size="30"  <?php echo($row['status']=='Created') ? " " : "disabled='disabled'"; ?> /></td></tr>
</table></center>
<?php 
if($_SESSION['emp_number']== $row['created_by'] && $row['status']=='Created')
{
?>
<input type="button" name="btn_notice_update" id="btn_notice_update" value="Update" onclick="update_notice()"/>
<input type="button" name="btn_notice_cancel" id="btn_notice_cancel" value="Cancel" />
<?php
}
?>
<!--<div id="error1"></div--></div>

<div id="fragment-2" class="ui-tabs-panel">
<center><table border="1" width="700px" align="left"> 
<tr><td><b>Approved By</b></td><td><input type="text" name="txt_approved_by" id="txt_approved_by" size="30" value="<?php echo $_SESSION['emp_number']; ?>" style="display:none"/><input type="text" name="txt_approved_by1" id = "txt_approved_by1" disabled="disabled" value="<?php if ($row['approved_by']!=''){echo $approved_by;} else{echo $login_name;} ?>"/>
<tr><td width="50%"><b>Approved Date</b></td><td><input type="text" name="txt_approved_date" id = "txt_approved_date" disabled="disabled"  value="<?php if ($row['approved_date']=='0000-00-00'){echo date('d-m-Y');}else {echo dateconvert($row['approved_date']);	}?>" /></td></tr>

<input type="text" name="txt_approved_by" id = "txt_approved_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Approved Remarks</b></td><td><input type="text" name="txt_approved_remarks" id="txt_approved_remarks" value="<?php echo $row['approved_remarks']; ?>"/></td></tr>
</table></center>
<?php 
if($_SESSION['user_role']=='Department head' && $row['status']=='Created')
{
 ?>

<input type="button" name="btn_notice_approve" id="btn_notice_approve" value="Approve" onclick="change_status('Approved');approve_notice();"/>
<input type="button" name="btn_notice_cancel" id="btn_notice_cancel" value="Cancel" />
<?php
}

if($_SESSION['user_role']=='Department head' && $row['status']=='Approved')
{
?>
<input type="button" name="btn_display_notice" id="btn_display_notice" value="Display Notice" onclick="display_notice()" <?php if($row['view_status']!='Enabled'){} else{ ?> disabled="disabled" <?php } ?>/>
<?php
}
 ?>

<!--<div id="error1"></div> --></div>

<br />
<div id="fragment-3" class="ui-tabs-panel"> 
<center><!--<table border="1" width="700px" align="left">
<tr><td><b>Authorized By</b></td><td><input type="text" name="txt_authorized_by" id="txt_authorized_by" size="30" value="<?php echo $_SESSION['emp_number']; ?>" style="display:none"/><input type="text" name="txt_authorized_by1" id = "txt_authorized_by1" disabled="disabled" value="<?php if ($row['authorized_by']!=''){echo $authorized_by;} else{echo $login_name;} ?>"/>
<tr><td width="50%"><b>Authorized Date</b></td><td><input type="text" name="txt_authorized_date" id = "txt_authorized_date" disabled="disabled"  value="<?php if ($row['authorized_date']=='0000-00-00'){echo date('d-m-Y');}else {echo dateconvert($row['authorized_date']);	}?>" /></td></tr>

<input type="text" name="txt_authorized_by" id = "txt_authorized_by" disabled="disabled" value="<?php echo $ro2['emp_no'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Authorized Remarks</b></td><td><input type="text" name="txt_authorized_remarks" id="txt_authorized_remarks" value="<?php echo $row['authorized_remarks']; ?>"/></td></tr>
</table> -->
<?php 
if($_SESSION['user_role']=='Admin')
{
	if($row['status']=='Approved')
	{
	
 ?>

<!--<input type="button" name="btn_notice_authorize" id="btn_notice_authorize" value="Authorize" onclick="change_status('Authorized');authorize_notice();"/>
<input type="button" name="btn_notice_cancel" id="btn_notice_cancel" value="Cancel" /> -->

<?php 
	}
?>
<?php
	if($row['status']=='Authorized')
	{
?>
<!--<input type="button" name="btn_display_notice" id="btn_display_notice" value="Display Notice" onclick="display_notice()" <?php if($row['view_status']!='Enabled'){} else{ ?> disabled="disabled" <?php } ?>/> -->
<?php
	}
}
?>


  <br />
  </center></div>

  </div></div></div>
  <div id="error"></div>
</form>
<?php 
//include("notice_board_file_upload.php");
$code =$_POST['cmb_notice'];
//notice_file_upload($code,'notice_update.php',$_POST,'cmb_notice',$code);
include("generic_file_upload.php");
generic_file_upload('','','','notice_update.php',$_POST,'cmb_notice',$code, '/INTERNAL WORK/NOTICE BOARD/', 'NOTICE BOARD');

?>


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

            <div class="cleared"></div></
            <div class="art-footer">
                <div class="art-footer-body">
                    <a href="#" class="art-rss-tag-icon" title="RSS"></a>
                            <div class="art-footer-text">
                             

<p>Copyright © 2011-12. Dahotre & Dahotre</p>
                                                            </div>
                    <div class="cleared"></div>
                </div>
            </div></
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
