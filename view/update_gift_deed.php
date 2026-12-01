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


    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update GIFT DEED</title>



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
function submitForm(action) {

    form = document.getElementById('frm_gift_deed');
    form.action = action;
    form.submit();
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
                                        <h2 class="art-postheader"><center> Update GIFT DEED</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
								<form action="../report/gift_deed.php" name="frm_gift_deed" id="frm_gift_deed"  method="post" target="_blank">
<table class="table" width="750" align="center">
<?php

$sq = mysql_query("select * from gift_deed where gd_no='$_POST[txt_gd_no]'");
while($row = mysql_fetch_assoc($sq))
{
if($row['bill_date']=='0000-00-00')
{
$row['bill_date']='';
}
if($row['amount']=='0')
{
$row['amount']='';
}
?>

<tr><td><label><b>GD No.<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_gd_no" id="txt_gd_no" size="10" value="<?php echo $row['gd_no']; ?>" disabled="disabled" /><input type="text" name="txt_gd_no" id="txt_gd_no" size="10" value="<?php echo $row['gd_no']; ?>" style="display:none;" /></td><td style="display:none"><b>NWR No.</b><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10"/> <b>VN No.</b><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" /></td>
<td><b>TOKEN No.<font color="#FF0000">*</font></b></td>
<td>
<select name="cmb_token_no" id="cmb_token_no" style="width:80px">
   
	<?php
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}
	  $date =date('Y/m/d'); 
	?>
	</select>
	
</td><td><b>DATE</b></td><td><input type="text" name="txt_date" id="txt_date" value="<?php echo $row['date']; ?>" size="8" disabled="disabled" /><button id="f_btn1">...</button></td>
</tr>

<tr><td><b>STATUS</b></td>
<td colspan="5">
<?php $statusarr = array('Pending','Assigned','Work in Progress','Complete'); ?>
<select name="cmb_status" id="cmb_status">

<?php
echo "<option value='$row[status]'>$row[status]</option>";
$arrlen = sizeof($statusarr);
for($i=0;$i<$arrlen;$i++)
{
  if($statusarr[$i] != $row['status'])
  {
  	echo "<option value='$statusarr[$i]'>$statusarr[$i]</option>";
  }
}
?>
</select>
</td></tr>

<tr><td width="340"><label><b>NAME OF PERSON GIVING GIFT<font color="#FF0000">*</font></b></label></td><td colspan="5"><input type="text" name="txt_name_of_the_person_giving_gift" id="txt_name_of_the_person_giving_gift" size="50" value="<?php echo $row['name_of_the_person_giving_gift']; ?>" />
</td>
</tr>

<tr><td><b>NAME OF THE PERSON WHO WILL BE THE BENEFICIARIES</b></td><td colspan="5"><input type="text" name="txt_name_of_beneficiaries" id="txt_name_of_beneficiaries" size="30" 
 value="<?php echo $row['name_of_beneficiaries']; ?>" /></td></tr>


<tr><td><b>AGE OF THE PERSON GIVING GIFT</b></td><td colspan="5"><input type="text" name="txt_age_of_person" id="txt_age_of_person" size="40" value="<?php echo $row['age_of_person_giving_gift']; ?>" /></td></tr>

<tr><td><b>RESIDENTIAL ADDRESS</b></td><td colspan="5"><textarea name="txt_residential_address" id="txt_residential_address" cols="50" ><?php echo $row['residential_address'] ?></textarea></td></tr>

<tr><td><b>REASON FOR GIFT</b></td><td colspan="5"><input type="text" name="txt_reason_for_gift" id="txt_reason_for_gift" size="40" value="<?php echo $row['reason_for_gift']; ?>" /></td></tr>


<tr><td><b>RELATION WITH THE PERSON RECEIVING GIFT</b></td><td colspan="5"><input type="text" name="txt_relation_with_person" id="txt_relation_with_person" size="40" 
value="<?php echo $row['relation_with_person_receiving_gift']; ?>" /></td></tr>

<tr><td><b>DOES THE DONER HAVE ABSOLUTE OWNERSHIP AND POSSESSION OF THE PROPERTY TO BE GIFTED</b></td><td colspan="5"><input type="radio" name="rdb_ownership_and_possession" id="rdb_ownership_and_possession" value="YES" <?php if($row['ownership_and_possession_of_the_property']=='YES')
{ ?> checked="checked" <?php }?> /><b>YES</b> <input type="radio" name="rdb_ownership_and_possession" id="rdb_ownership_and_possession" value="NO"<?php if($row['ownership_and_possession_of_the_property']=='NO')
{ ?> checked="checked" <?php }?> /><b>NO</b></td></tr>

<tr><td><b>STAMP PAPER AS PER THE PROPERTY INVOLVED IN THE GIFT WILL BE REQUIRED</b></td><td colspan="5">

<input type="radio" name="rdb_stamp_paper" id="rdb_stamp_paper" value="yes" <?php if($row['stamp_paper'] == 'yes') { ?> checked="checked" <?php } ?>  /><b>YES</b>
<input type="radio" name="rdb_stamp_paper" id="rdb_stamp_paper" value="no" <?php if($row['stamp_paper'] == 'no') { ?> checked="checked" <?php } ?>  /><b>NO</b> 


</td></tr>

<tr><td><b>WITNESS 1</b></td><td colspan="5"><input type="text" name="txt_witness" id="txt_witness" size="40"  value="<?php echo $row['witness1']; ?>" /></td></tr>

<tr><td><b>WITNESS 2</b></td><td colspan="5"><input type="text" name="txt_witness1" id="txt_witness1" size="40"  value="<?php echo $row['witness2']; ?>" /></td></tr>


<tr><td><b>WHETHER GIFT DEED IS TO BE REGISTERED</b></td><td colspan="5"><input type="radio" name="rdb_gift_registered" id="rdb_gift_registered" value="YES"  <?php if($row['gift_deed_registered']=='YES')
{ ?> checked="checked" <?php }?>/><b>YES</b> <input type="radio" name="rdb_gift_registered" id="rdb_gift_registered" value="NO"  <?php if($row['gift_deed_registered']=='NO')
{ ?> checked="checked" <?php }?> /><b>NO</b></td></tr>



<tr><td><b>ESTIMATED CHARGES<br />(INCLUDING OUT OF POCKET EXPENSES AND GOVT.FEES)</b></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="40" value="<?php echo $row['estimated_charges']; ?>" /></td></tr>


<tr><td colspan="7"><center><b>BILL NO.</b><input type="text" name="txt_bill_no" id="txt_bill_no" size="20" value="<?php echo $row['bill_no']; ?>"/><b>DATE.</b><input type="text" name="txt_bill_date" id="txt_bill_date" size="20"  value="<?php echo $row['bill_date']; ?>"/><button id="f_btn2" >...</button><b>AMOUNT.</b><input type="text" name="txt_amount" id="txt_amount" size="20" value="<?php echo $row['amount']; ?>" /></center></tr>


<tr><td><label><b>PREPARED BY</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<?php
$sq51 = mysql_query("select * from emp where emp_no='$row[prepared_by]'");
while($r1 = mysql_fetch_assoc($sq51))
{
  echo "<option value='$r1[emp_no]' selected='selected'>$r1[emp_name]</option>";
}
$sq41 = "select * from emp";
$result1 = mysql_query($sq41);
while($row11 = mysql_fetch_array($result1)) 
{
if($row11['emp_no'] != $row['prepared_by'])
{
echo "<option value='$row11[emp_no]'>$row11[emp_name]</option>";
}
}

?>
</select>
</td></tr>


<tr><td><label><b>WORK DONE BY</b></label></td><td colspan="5">
<select name="txt_work_done_by" id="txt_work_done_by">
<?php
$count = 0;
$sq5 = mysql_query("select * from emp where emp_no='$row[work_done_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]' selected='selected'>$r[emp_name]</option>";
  $count = 1;
}
if($count == 0)
{
  echo "<option value=''></option>";
}
$sq4= "select * from emp";
$result = mysql_query($sq4);
while($row1 = mysql_fetch_array($result)) 
{
if($row1['emp_no'] != $row['work_done_by'])
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}
}

?>
</select>
</td></tr><tr><td><label><b>APPROVED BY</b></label></td><td colspan="5">

<select name="txt_approved_by" id="txt_approved_by">

<?php
$count = 0;
$sq5 = mysql_query("select * from emp where emp_no='$row[approved_by]'");
while($r = mysql_fetch_assoc($sq5))
{
  echo "<option value='$r[emp_no]' selected='selected'>$r[emp_name]</option>";
  $count = 1;
}
if($count == 0)
{
  echo "<option value=''></option>";
}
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

<tr><td colspan="6"><center><input type="button" name="btn_update_gift_deed" id="btn_update_gift_deed" value="Update" /><input type="reset" name="btn_reset" value="Cancel" /><input type="submit" name="btn_print" id="btn_print" value="Print" onclick="submitForm('../report/gift_deed.php')" /><input type="submit" name="btn_complete_work" id="btn_complete_work" value="Complete Work Register" disabled="disabled" onclick="submitForm('complete_work_reg.php')" /></center></td></tr>

</table>
</form>
<?php } ?>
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
