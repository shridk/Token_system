<?php
ini_set("error_reporting", E_ALL & ~E_DEPRECATED);
 include("../model/Model.php"); 

define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=1;
$tot = 0;
 $str = '';
 $totamt = 0;
 
function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";

return $regis_date;

}
?>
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
    <title> Update Courier Inward</title>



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
   
   function button_enable()
{

  bt_create_token.style.display ='block' ;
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
<?php //include('generic_logout.php'); ?>                                                </div>
                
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
<!--div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
                <?php
				// include('read_xml_roles.php');
				// $link = new roles_xml();
				// $link->displaylinks();
                 ?>
                
						<div class="cleared"></div>
                    </div>
                </div>
		<div class="cleared"></div>
    </div>
</div-->

                          <div class="cleared"></div>
                        </div>
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
                                <div class="art-postmetadataheader">
                                        <h2 class="art-postheader"><center>Update Courier Inward</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								<br /><br /><center><form name="frm_courier_inward_update" id="frm_courier_inward_update" method="post" action="#">
<table border="1" align="center" width="700px">
<tr><td width="50%"><b> Courier Code</b>
<?php


//$courier_code = $_POST['cmb_courier'];
$courier_code = $_POST['txt_courier_code'];
$qry=mysql_query("select * from courier_inword where courier_code='$courier_code'");
$row=mysql_fetch_assoc($qry);
?> </td><td> 

<input type="text" name="txt_courier_code" id="txt_courier_code" value="<?php echo $row['courier_code']; ?>" disabled="disabled"/></td></tr>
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

<tr><td><b>Courier Company</b>&nbsp;&nbsp;</td><td><input type="text" name="txt_courier_code" id="txt_courier_code" value="<?php echo $row['courier_company_code']; ?>" disabled="disabled"/></td></tr>

<?php 
$sq1=mysql_query("Select * from emp where emp_no='$row[assigned_to]'");
$row3=mysql_fetch_assoc($sq1);
$emp_name=$row3['emp_name'];
?>
<tr><td><b>Assigned To</b></td><td><input type="text" name="txt_assigned_to" id="txt_assigned_to" value="<?php echo $row['assigned_to']; ?>" disabled="disabled" size="30" style="display:none"  /><input type="text" value="<?php echo $emp_name; ?>" disabled="disabled" size="30"  /></td></tr>


<tr><td><b>Status</b></td><td><input type="text" name="txt_status" id="txt_status" value="<?php echo $row['status']; ?>" disabled="disabled" /></td></tr>
<?php date_default_timezone_set('Asia/Calcutta');
$in_time = date('h:i a', $row['in_time']);?>
<tr><td><label><b>In Time</b></label></td><td colspan="3"><input type="text" name="txt_intime" id="txt_intime" size="30" value="<?php echo $in_time ?>" disabled="disabled"  /></tr>
<?php date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<tr><td><label><b>Out Time</b></label></td><td colspan="3"><input type="text" name="txt_outtime" id="txt_outtime" size="30" value="<?php echo $time ?>" disabled="disabled"  /></tr>
                        <?php 
						$pdf->SetWidths(array(95,95));

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Inward Courier Details',0,1,'C');

$pdf->Row(array('Courier Code', $courier_code.''));	
$pdf->Row(array('Type', $row['type']));	
$pdf->Row(array('Customer', $cust_name));	
$pdf->Row(array('Content 1 :', $row['content_1']));	
$pdf->Row(array('Content 2 :', $row['content_2']));
$pdf->Row(array('Content 3 :', $row['content_3']));
$pdf->Row(array('Content 4 :', $row['content_4']));
$pdf->Row(array('Content 5 :', $row['content_5']));
$pdf->Row(array('Remark	', $row['remarks']));
$pdf->Row(array('Courier Company ', $row['courier_company_code']));
$pdf->Row(array('Assigned To :', $emp_name));
$pdf->Row(array('Status	', $row['status']));
$pdf->Row(array('In Time	', $in_time));
$pdf->Row(array('Out Time', $time));

$sq3 = mysql_query("select * from dept where dept_no='$row[created_by_department]'");
$ro3 = mysql_fetch_assoc($sq3);
$dept_name = $ro3['dept_name'];
	
$sq4 = mysql_query("select * from emp where emp_no='$row[created_by]'");
$ro4 = mysql_fetch_assoc($sq4);	
$created_by = $ro4['emp_name'];

$sq1=mysql_query("Select * from emp where emp_no='$row[recieved_by]'");
$row3=mysql_fetch_assoc($sq1);
$emp_name=$row3['emp_name'];

$pdf->Row(array('Received By', $emp_name));
$pdf->Row(array('Received Date',dateconvert($row['recieved_date'])));
$pdf->Row(array('Received Remarks',$row['recieved_remarks']));


$pdf->SetFont('Arial','B',12);

 $pdf->Cell(190,6,'',0,1,'C');
 $pdf->Cell(190,6,'----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------',0,1,'C');
 $pdf->Cell(190,6,'',0,1,'C');

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Inward Courier Details',0,1,'C');

$pdf->Row(array('Courier Code', $courier_code.''));	
$pdf->Row(array('Type', $row['type']));	
$pdf->Row(array('Customer', $cust_name));	
$pdf->Row(array('Content 1 :', $row['content_1']));	
$pdf->Row(array('Content 2 :', $row['content_2']));
$pdf->Row(array('Content 3 :', $row['content_3']));
$pdf->Row(array('Content 4 :', $row['content_4']));
$pdf->Row(array('Content 5 :', $row['content_5']));
$pdf->Row(array('Remark	', $row['remarks']));
$pdf->Row(array('Courier Company ', $row[courier_company_code]));
$pdf->Row(array('Assigned To :', $emp_name));
$pdf->Row(array('Status	', $row['status']));
$pdf->Row(array('In Time	', $in_time));
$pdf->Row(array('Out Time', $time));

$pdf->Row(array('Received By', $emp_name));
$pdf->Row(array('Received Date',dateconvert($row['recieved_date'])));
$pdf->Row(array('Received Remarks',$row['recieved_remarks']));

ob_end_clean();
$pdf->Output();


?>
</table>

<div id="container">
		<div id="content" style="padding-top:-1px;">
	<div id="page-wrap">
		<div id="tabs">
    		<ul>

               
                <li><a href="#fragment-1">Recieve</a></li>				
        		<li><a href="#fragment-2">Acknowledge</a></li>				
        		<!--<li><a href="#fragment-3">Approve</a></li>
			    <li><a href="#fragment-4">Authorize</a></li> -->			
        				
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
	
	$sq4 = mysql_query("select * from emp where emp_no='$row[recieved_by]'");
	$ro4 = mysql_fetch_assoc($sq4);	
	$created_by = $ro4['emp_name'];
	
	

}
?>	   

<div id="fragment-1" class="ui-tabs-panel">
<center>
<table border="1" width="700px">

<?php 
$sq1=mysql_query("Select * from emp where emp_no='$row[recieved_by]'");
$row3=mysql_fetch_assoc($sq1);
$emp_name=$row3['emp_name'];
?>

<tr><td width="50%"><b>Recieved By</b></td><td><input type="text" name="txt_recieved_by" id = "txt_recieved_by" value="<?php echo $emp_name; ?>" disabled="disabled"/></td></tr>
<tr><td><b>Recieved Date</b></td><td><input type="text" name="txt_recieved_date" id = "txt_recieved_date" value="<?php echo dateconvert($row['recieved_date']); ?>" disabled="disabled"/></td></tr>
<tr><td><b>Recieved Remarks</b></td><td><input type="text" name="txt_recieved_remarks" id="txt_recieved_remarks" value="<?php echo $row['recieved_remarks']; ?>" disabled="disabled" /></td></tr>
</table>
<!--<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />
 --><div id="error1"></div></div>


<?php if ($row['assigned_to']!='')
{
$sq5 = mysql_query("select * from emp where emp_no='$row[assigned_to]'");
$ro5 = mysql_fetch_assoc($sq5);	
$assigned_to = $ro5['emp_name'];
}
?>




<!--<div id="fragment-3" class="ui-tabs-panel">
<center><table border="1" width="700px"> -->


<?php /*if ($row['approved_by']!='')
{
$sq5 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
$ro5 = mysql_fetch_assoc($sq5);	
$approved_by = $ro5['emp_name'] ;
}*/
?>
<!--<input type="text" name="txt_approved_by" id = "txt_approved_by" disabled="disabled" value="<?php echo $_SESSION['emp_number'];  ?>" style="display:none"/></td></tr>
<tr><td><b>Approved By</b></td><td><input type="text" name="txt_approved_by1" id = "txt_approved_by1" disabled="disabled" value="<?php if ($row['approved_by']!=''){echo $approved_by;} else{echo $login_name;} ?>"/>

<tr><td><b>Approved Date</b></td><td><input type="text" name="txt_approved_date" id = "txt_approved_date" disabled="disabled" value="<?php if ($row['approved_date']=='0000-00-00'){echo date('d-m-Y');}else { echo  dateconvert($row['approved_date']);	}?>" /></td></tr>

<tr><td><b>Approved Remarks</b></td><td><input type="text" name="txt_approved_remarks" id="txt_approved_remarks" value="<?php echo $row['approved_remarks']; ?>"/></td></tr>
</table>
<?php 
 if(($_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager') && $row['status']=='Acknowledged')
 {
 ?>
<input type="button" name="btn_approve_courier_inward" id="btn_approve_courier_inward" value="Approve" onclick="change_status('Approved')" />
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /> -->

<?php } ?>
<!--<div id="error1"></div></div> -->




<!--<div id="fragment-4" class="ui-tabs-panel">
<center><table border="1" width="700px"> -->
<?php 
/*if ($row['authorized_by']!='')
{
$sq5 = mysql_query("select * from emp where emp_no='$row[authorized_by]'");
$ro5 = mysql_fetch_assoc($sq5);	
$authorized_by = $ro5['emp_name'];
}*/
?>

<!--<tr><td><b>Authorized By</b></td><td><input type="text" name="txt_authorized_by1" id = "txt_authorized_by1" disabled="disabled" value="<?php if ($row['authorized_by']!=''){echo $authorized_by;} else{echo $login_name;} ?>"/>
<input type="text" name="txt_authorized_by" id = "txt_authorized_by" disabled="disabled" value="<?php echo $_SESSION['emp_number'];  ?>" style="display:none"/>
</td></tr>

<tr><td width="50%"><b>Authorized Date</b></td><td><input type="text" name="txt_authorized_date" id = "txt_authorized_date" disabled="disabled" value="<?php if ($row['authorized_date']=='0000-00-00'){echo date('d-m-Y');}else { echo dateconvert($row['authorized_date']);	}?>" /></td></tr>

<tr><td><b>Authorized Remarks</b></td><td><input type="text" name="txt_authorized_remarks" id="txt_authorized_remarks" value="<?php echo $row['authorized_remarks']; ?>"/></td></tr></table> -->

<?php 
 /*if($_SESSION['user_role']=='Admin'  && $row['status']=='Approve')
 {*/
 ?>
<!--<input type="button" name="btn_authorize_courier_inward" id="btn_authorize_courier_inward" value="Authorize" onclick="change_status('Authorized')" />
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /> -->
<?php //}?>

<!--<div id="error1"></div></div> -->


</form>
<div id="fragment-2" class="ui-tabs-panel ui-tabs-hide">
<center><table border="1" width="700px">

<input type="text" name="txt_acknowledged_by" id = "txt_acknowledged_by" disabled="disabled" value="<?php echo $_SESSION['emp_number'];?>" style="display:none"/></td></tr>

<tr><td><b>Acknowledged By</b></td><td><input type="text" name="txt_acknowledged_by1" id = "txt_acknowledged_by1" disabled="disabled" 
value="<?php if ($row['acknowledge_by']!=''){echo $assigned_to;} else{echo $login_name;} ?>"/>

<tr><td width="50%"><b>Acknowledged Date</b></td><td><input type="text" name="txt_acknowledged_date" id = "txt_acknowledged_date" disabled="disabled"  value="<?php if ($row['acknowledge_date']=='0000-00-00'){echo date('d-m-Y');}else { echo dateconvert($row['acknowledge_date']);	}?>" /></td></tr>


<tr><td><b>Acknowledged Remarks</b></td><td><input type="text" name="txt_acknowledged_remarks1" id="txt_acknowledged_remarks1" 
value="<?php echo $row['acknowledge_remark']; ?>"/></td></tr>
</table>

<?php if ($row['assigned_to']==$_SESSION['emp_number'] && $row['status']=='Recieved')
{ ?>
<input type="button" name="btn_acknowledged" id="btn_acknowledged" value="Acknowledged" onclick="change_status('Acknowledged');button_enable();"/>
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />

<table width="700px">
<tr><td id="bt_create_token" style="display:none">
<center>
<?php
include("create_token.php"); 
create_token('courier_inword','courier_code','Courier Inward',$row['courier_code']);
?></center></td></tr>
</table>
<?php }?>

<div id="error1"></div></div>



</div></div></div></div>
<div i d="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script>


<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_tally_entry_date",
        trigger    : "f_btn2",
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
