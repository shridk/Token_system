<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<script type="text/javascript">
	
function btn_printenable(form)
{

var objA1 = document.getElementById('btn_add_gift_deed');

var objA2 = document.getElementById('add_new');

var a = document.getElementById('txt_gd_no').value;
var b = document.getElementById('cmb_token_no').value;
var c = document.getElementById('txt_name_of_the_person_giving_gift').value;


 if(a!='' && b!='select' && c!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
 
}
}
</script>

<script type="text/javascript">
function showresaddr(str)
{
if (str=="")
{
document.getElementById("txtHint").innerHTML="";
return;
}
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
var myTable = document.getElementById('tblresaddr');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","showresaddr.php?id="+str,true);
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
    <title>GIFT DEED</title>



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
                                        <h2 class="art-postheader"><center>GIFT DEED</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
								<form action="#" name="frm_gift_deed"  method="post">
<table class="table" width="750" align="center">
<?php
$count = 0;
$sql=mysql_query("SELECT gd_no from gift_deed");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'GD'.$var;

?>

<tr><td><label><b>GD No.<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_gd_no" id="txt_gd_no" size="10" value="<?php echo $code; ?>" disabled="disabled" /></td><td style="display:none"><b>NWR No.</b><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10"/> <b>VN No.</b><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" /></td>
<td><b>TOKEN No.<font color="#FF0000">*</font></b></td>
<td>
<select name="cmb_token_no" id="cmb_token_no" style="width:80px" onchange="showresaddr(this.value)">
    <option value="select">Select</option>
	<?php
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}
	  $date =date('Y/m/d'); 
	?>
	</select>
	
</td><td><b>DATE</b></td><td><input type="text" name="txt_date" id="txt_date" value="<?php echo $date; ?>" size="8" disabled="disabled" /><button id="f_btn1" disabled="disabled">...</button></td>
</tr>

<tr><td><b>STATUS</b></td>
<td colspan="5"><select name="cmb_status" id="cmb_status">

<option>Pending</option>
<option>Assigned</option>
<option>Work in Progress</option>
<option>Complete</option>
</select>
</td></tr>



<tr><td width="340"><label><b>NAME OF PERSON GIVING GIFT<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_the_person_giving_gift" id="txt_name_of_the_person_giving_gift" size="50" />
</td>
</tr>

<tr><td><b>NAME OF THE PERSON WHO WILL BE THE BENEFICIARIES</b></td><td colspan="5"><input type="text" name="txt_name_of_beneficiaries" id="txt_name_of_beneficiaries" size="30"  /></td></tr>


<tr><td><b>AGE OF THE PERSON GIVING GIFT</b></td><td colspan="5"><input type="text" name="txt_age_of_person" id="txt_age_of_person" size="40" /></td></tr>

<tr><td><b>RESIDENTIAL ADDRESS OF BENEFICIARY</b></td><td colspan="5">
<table id="tblresaddr">
<tbody>
<!--<textarea name="txt_residential_address" id="txt_residential_address" cols="50" ></textarea> -->
</tbody>
</table>
</td></tr>

<tr><td><b>REASON FOR GIFT</b></td><td colspan="5"><input type="text" name="txt_reason_for_gift" id="txt_reason_for_gift" size="40" /></td></tr>


<tr><td><b>RELATION WITH THE PERSON RECEIVING GIFT</b></td><td colspan="5"><input type="text" name="txt_relation_with_person" id="txt_relation_with_person" size="40" /></td></tr>

<tr><td><b>DOES THE DONER HAVE ABSOLUTE OWNERSHIP AND POSSESSION OF THE PROPERTY TO BE GIFTED</b></td><td colspan="5"><input type="radio" name="rdb_ownership_and_possession" id="rdb_ownership_and_possession" value="YES" /><b>YES</b> <input type="radio" name="rdb_ownership_and_possession" id="rdb_ownership_and_possession" value="NO" /><b>NO</b></td></tr>

<tr><td><b>STAMP PAPER AS PER THE PROPERTY INVOLVED IN THE GIFT WILL BE REQUIRED</b></td><td colspan="5">

<input type="radio" name="rdb_stamp_paper" id="rdb_stamp_paper" value="yes" /><b>YES</b>
<input type="radio" name="rdb_stamp_paper" id="rdb_stamp_paper" value="no" /><b>NO</b> 
<!--<input type="text" name="txt_stamp_paper" id="txt_stamp_paper" size="40" /> --></td></tr>

<tr><td><b>WITNESS 1</b></td><td colspan="5"><input type="text" name="txt_witness" id="txt_witness" size="40" /></td></tr>
<tr><td><b>WITNESS 2</b></td><td colspan="5"><input type="text" name="txt_witness1" id="txt_witness1" size="40" /></td></tr>

<tr><td><b>WHETHER GIFT DEED IS TO BE REGISTERED</b></td><td colspan="5"><input type="radio" name="rdb_gift_registered" id="rdb_gift_registered" value="YES" /><b>YES</b> <input type="radio" name="rdb_gift_registered" id="rdb_gift_registered" value="NO" /><b>NO</b></td></tr>



<tr><td><b>ESTIMATED CHARGES<br />(INCLUDING OUT OF POCKET EXPENSES AND GOVT.FEES)</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" /></td></tr>


<tr><td colspan="7"><center><b>BILL NO.</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" /><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20" /><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" /></center></tr>


<tr><td><label><b>PREPARED BY</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">

<?php
$s1 = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]' and status<>'disabled'");
while($rr1 = mysql_fetch_assoc($s1))
{
  echo "<option value='$rr1[emp_no]' selected='selected'>$rr1[emp_name]</option>";
}
?>
<?php

$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row1 = mysql_fetch_array($result1)) 
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}

?>

</select>

</td></tr>

<tr><td><label><b>WORK DONE BY</b></label></td><td colspan="5">

<select name="txt_work_done_by" id="txt_work_done_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>

</select>
</td></tr>
<tr><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">
<option value=''>Select</option>
<?php

$sq4 = "select * from emp";
$result = mysql_query($sq4);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>

</select>
</td></tr>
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
        inputField : "txt_bill_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
      });
	  </script>

<tr><td colspan="6"><center><input type="button" name="btn_add_gift_deed" id="btn_add_gift_deed" value="Save" onclick="btn_printenable(this.form)" /><input type="reset" name="btn_reset" value="Cancel" /><a href="gift_deed.php"><input type="button" value="Add New" name="add_new" id="add_new" disabled="disabled"/></a></center></td></tr>

</table>
</form>
<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4.js"></script>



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
