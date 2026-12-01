<?php include("../model/Model.php"); 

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
//Table with 20 rows and 4 columns

//$pdf->SetFont('Arial','B',12);
//$pdf->Cell(190,6,'Courier Details',0,1,'C');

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
<div id="art-page-background-glare-wrapper"></div>
</div>
<!--<div class="cleared"></div>-->
</div>
<div id="art-main">
  <!--div class="cleared reset-box"></div-->
  <div class="art-box art-sheet">
    <div class="art-box-body art-sheet-body">
      <!--<div class="art-header"></div>
              <div class="cleared reset-box"></div>-->
      <!--<div class="art-layout-wrapper">
                <div class="art-content-layout">
                  <div class="art-content-layout-row">
                    <!--<div class="art-layout-cell art-sidebar1">
                      <div class="art-box art-vmenublock">
                        <div class="art-box-body art-vmenublock-body">
                          <!--<div class="art-bar art-vmenublockheader">
                            <h3 class="t">MENU</h3>
                          </div>
                          <div class="art-box art-vmenublockcontent">
                            <!--<div class="art-box-body art-vmenublockcontent-body">
                              <div class="cleared"></div>
                            </div>>
                          </div>
                          <div class="cleared"></div>
                        </div>
                      </div>
                      <div class="cleared"></div>
                    </div>-->
      <div class="art-layout-cell art-content">
        <div class="art-box art-post">
          <div class="art-box-body art-post-body">
            <div class="art-post-inner art-article">
              <div class="art-postmetadataheader">
                <h2 class="art-postheader">
                  <center>
                    Update Courier Details
                  </center>
                </h2>
              </div>
              <div class="art-postcontent"> <br />
                  <br />
                  <center>
                    <form name="frm_courier" id="frm_courier" method="post" action="#">
                      <table border="1" align="center" width="700px">
                        <tr>
                          <td width="50%"><b> Courier Code</b>
                              <?php
//$courier_code = $_POST['cmb_courier'];
$courier_code = $_POST['txt_courier_code'];
//$courier_code = document.getElementById("txt_courier_code");
$qry=mysql_query("select * from courier_details where courier_code='$courier_code'");
$row=mysql_fetch_assoc($qry);
?>
                          </td>
                          <td><input type="text" name="txt_courier_code" id="txt_courier_code" value="<?php echo $row['courier_code']; ?>" disabled="disabled"/></td>
                        </tr>
                        <tr>
                          <td><b>Type</b></td>
                          <td><input type="text" name="txt_type" id="txt_type" value="<?php echo $row['type']; ?>" disabled="disabled" size="30"/></td>
                        </tr>
                        <?php 
$sq1=mysql_query("Select * from customer_master where cust_code='$row[cust_code]'");
while ($row3=mysql_fetch_assoc($sq1))
{
$cust_name=$row3['cust_name'];
}
?>
                        <tr>
                          <td><b>Customer</b></td>
                          <td><input type="text" name="txt_customer_code" id="txt_customer_code" value="<?php echo $row['cust_code']; ?>" disabled="disabled" size="30" style="display:none"  />
                              <input name="text" type="text" disabled="disabled"  value="<?php echo $cust_name; ?>" size="30"  /></td>
                        </tr>
                        <tr>
                          <td><b>Content 1 :</b></td>
                          <td><input type="text" name="txt_content_1" id="txt_content_1" value="<?php echo $row['content_1']; ?>" disabled="disabled" size="30"/></td>
                        </tr>
                        <tr>
                          <td><b>Content 2 :</b></td>
                          <td><input type="text" name="txt_content_2" id="txt_content_2" value="<?php echo $row['content_2']; ?>" disabled="disabled" size="30"/></td>
                        </tr>
                        <tr>
                          <td><b>Content 3 :</b></td>
                          <td><input type="text" name="txt_content_3" id="txt_content_3" value="<?php echo $row['content_3']; ?>" disabled="disabled" size="30"/></td>
                        </tr>
                        <tr>
                          <td><b>Content 4 :</b></td>
                          <td><input type="text" name="txt_content_4" id="txt_content_4" value="<?php echo $row['content_4']; ?>" disabled="disabled" size="30"/></td>
                        </tr>
                        <tr>
                          <td><b>Content 5 :</b></td>
                          <td><input type="text" name="txt_content_5" id="txt_content_5" value="<?php echo $row['content_5']; ?>" disabled="disabled" size="30"/></td>
                        </tr>
                        <tr>
                          <td><b>Remark</b></td>
                          <td><input type="text" name="txt_remarks" id="txt_remarks" value="<?php echo $row['remarks']; ?>" disabled="disabled"/></td>
                        </tr>
                        <!--<tr><td><b>Courier Company Code</b></td><td><input type="text" name="txt_courier_company_code" id="txt_courier_company_code" value="<?php echo $row['courier_company_code']; ?>" disabled="disabled" size="30"/></td></tr>-->
                        <tr>
                          <td><b>Courier Company Code</b>&nbsp;&nbsp;</td>
                          <td><select name="txt_courier_company_code" id="txt_courier_company_code" disabled="disabled">
                              <?php
$qry2=mysql_query("select * from courier_company_master where courier_company_code='$row[courier_company_code]'");
while ($row2=mysql_fetch_assoc($qry2))
{
$courier_company_name = $row2['courier_company_name'];
 echo "<option value='$row[courier_company_code]'> $row[courier_company_code] -$row2[courier_company_name]</option>";
 }
?>
                              <?php
$qry1=mysql_query("select * from courier_company_master");
while ($row1=mysql_fetch_assoc($qry1))
{
	echo "<option value='$row1[courier_company_code]'> $row1[courier_company_code]-$row1[courier_company_name]</option>";
}


?>
                          </select></td>
                        </tr>
                        <tr>
                          <td><b>Status</b></td>
                          <td><input type="text" name="txt_status" id="txt_status" value="<?php echo $row['status']; ?>" disabled="disabled" /></td>
                        </tr>
                        <tr>
                          <td><label><b>In Time</b></label></td>
                          <td colspan="3"><input type="text" name="txt_intime" id="txt_intime" size="30" value="<?php echo $row['in_time'] ?>" disabled="disabled"  /></td>
                        </tr>
                        <?php date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
                        <tr>
                          <td><label><b>Out Time</b></label></td>
                          <td colspan="3"><input type="text" name="txt_outtime" id="txt_outtime" size="30" value="<?php echo $time ?>" disabled="disabled"  /></td>
                        </tr>
                        <?php 
						$pdf->SetWidths(array(95,95));

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Outward Courier Details',0,1,'C');

$pdf->Row(array('Courier Code', $courier_code.''));	
$pdf->Row(array('Type', $row['type']));	
$pdf->Row(array('Customer', $cust_name));	
$pdf->Row(array('Content 1 :', $row['content_1']));	
$pdf->Row(array('Content 2 :', $row['content_2']));
$pdf->Row(array('Content 3 :', $row['content_3']));
$pdf->Row(array('Content 4 :', $row['content_4']));
$pdf->Row(array('Content 5 :', $row['content_5']));
$pdf->Row(array('Remark	', $row['remarks']));
$pdf->Row(array('Courier Company Code  	', $row['courier_company_code'].'-'.$courier_company_name));
$pdf->Row(array('Status	', $row['status']));
$pdf->Row(array('In Time	', $row['in_time']));
$pdf->Row(array('Out Time', $time));

$sq3 = mysql_query("select * from dept where dept_no='$row[created_by_department]'");
$ro3 = mysql_fetch_assoc($sq3);
$dept_name = $ro3['dept_name'];
	
$sq4 = mysql_query("select * from emp where emp_no='$row[created_by]'");
$ro4 = mysql_fetch_assoc($sq4);	
$created_by = $ro4['emp_name'];

$pdf->Row(array('Created By', $created_by));
$pdf->Row(array('Created Date',$row['created_date']));
$pdf->Row(array('Created By Deaprtment',$dept_name));
$pdf->Row(array('Created Remarks',$row['created_remarks']));


$pdf->SetFont('Arial','B',12);
 $pdf->Cell(190,6,'',0,1,'C');
 $pdf->Cell(190,6,'----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------',0,1,'C');
 $pdf->Cell(190,6,'',0,1,'C');

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Outward Courier Details',0,1,'C');

$pdf->Row(array('Courier Code', $courier_code.''));	
$pdf->Row(array('Type', $row['type']));	
$pdf->Row(array('Customer', $cust_name));	
$pdf->Row(array('Content 1 :', $row['content_1']));	
$pdf->Row(array('Content 2 :', $row['content_2']));
$pdf->Row(array('Content 3 :', $row['content_3']));
$pdf->Row(array('Content 4 :', $row['content_4']));
$pdf->Row(array('Content 5 :', $row['content_5']));
$pdf->Row(array('Remark	', $row['remarks']));
$pdf->Row(array('Courier Company Code  	', $row['courier_company_code'].'-'.$courier_company_name));
$pdf->Row(array('Status	', $row['status']));
$pdf->Row(array('In Time	', $row['in_time']));
$pdf->Row(array('Out Time', $time));

$pdf->Row(array('Created By', $created_by));
$pdf->Row(array('Created Date',$row['created_date']));
$pdf->Row(array('Created By Deaprtment',$dept_name));
$pdf->Row(array('Created Remarks',$row['created_remarks']));

ob_end_clean();
$pdf->Output();


?>
						
                      </table>
					  
                      <!--div id="container">
                      <div id="content" style="padding-top:-1px;">
                      <div id="page-wrap">
                      <div id="tabs">
                      <ul>
                        <li></li>
                      </ul>
                      <div id="fragment-7" class="ui-tabs-panel ui-tabs-hide">
                        <div id="error1"></div>
                      </div>
                    </form>
                  </center>
              </div>
            </div>
          </div>
        </div-->
        <center>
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
          <!--<div class="art-content-layout">
            <div class="art-content-layout-row">
              <div class="art-layout-cell layout-item-0" style="width: 100%;"> </div>
            </div>
          </div>-->
          <!--<div class="art-content-layout">
            <div class="art-content-layout-row">
              <div class="art-layout-cell layout-item-0" style="width: 50%;"> </div>
            </div>
          </div>-->
        </center>
      </div>
      <!--<center>
                      <div class="cleared"></div>
                    </center>-->
    </div>
    <center>
      <div class="cleared"></div>
    </center>
  </div>
</div>
<center>
                <div class="cleared"></div>
</center>
            <!--/div>
          <!--/div>
        <!--/div>
    <!--/div-->
    <div class"cleared"></div>
</body>
</html>
