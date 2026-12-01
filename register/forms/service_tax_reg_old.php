<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>


<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />


	<script type="text/javascript" src="../../js/jquery.min.js"></script>
  <script type="text/javascript" src="../../js/jquery.timepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../../css/jquery.timepicker.css" />
<meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  <script type="text/javascript" src="../../js/rainbow.js"></script>
  <link rel="stylesheet" type="text/css" href="../../css/rainbow.css" />

  <script type="text/javascript" src="../../js/jquery-ui.min.js"></script> 
  <link rel="stylesheet" type="text/css" href="../../css/jquery-ui.css" />


    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Service Tax Registration</title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <!--  <script type="text/javascript" src="../../jquery.js"></script> -->
    <script type="text/javascript" src="../../script.js"></script>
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
	<ul class="art-hmenu">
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
		
	</ul>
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
                <ul class="art-vmenu">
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
</ul>
                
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
                                        <h2 class="art-postheader"><center>Service Tax Registration</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								<form action="#" name="service_tax_reg"  method="post">
<table class="table" width="750" align="center">
<?php
$count = 0;
$sql=mysql_query("SELECT str_no from service_tax_registration");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'STR'.$var;

?>

<tr><td><label><b>STR No.</b></label></td><td><input type="text" name="txt_str_no" id="txt_str_no" size="10" value="<?php echo $code; ?>" disabled="disabled" /></td><td style="display:none"><b>NWR No.</b><input type="text" name="txt_nwr_no" id="txt_nwr_no" size="10"/> <b>VN No.</b><input type="text" name="txt_vn_no" id="txt_vn_no" size="10" /> </td>

<td><b>Token No.</b></td>
<td><select name="cmb_token_no" id="cmb_token_no" style="width:100px">
    <option value="select">Select</option>
	<?php
	$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
	while($r4 = mysql_fetch_assoc($sql4))
	{
	  echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
	}
	
	?>
	</select>
</td>
</tr>
<tr><td width="150"><label><b>Name of the Firm</b></label></td><td colspan="5"><input type="text" name="txt_name_of_firm" id="txt_name_of_firm" size="50" />
</td></tr>
<tr><td ><b>If Registration is late then Penalty of Rs.</b></td><td colspan="5"><input type="text" name="txt_penalty" id="txt_penalty" size="50"  /></td></tr>



<tr><td><label><b>Constitution</b></label></td><td colspan="5"><input type="checkbox" name="proprietory" id="proprietory" value="yes" /><b>Proprietory</b>&nbsp; &nbsp; &nbsp;<input type="checkbox" name="partnership" id="partnership" value="yes" /><b>Partnership</b>&nbsp;&nbsp;&nbsp;<input type="checkbox" name="private_limited" id="private_limited" value="yes" /><b>Private Limited</b></td>
</tr>

<tr><td><label><b>Name of the Authorised Signatory</b></label></td><td colspan="5"><input type="text" name="txt_name_of_signatory" id="txt_name_of_signatory" size="50" /></td>
</tr>

<tr><td><label><b>Address of Business Place</b></label></td><td  colspan="5"><input type="text"  name="txt_add_of_place" id="txt_add_of_place" size="50"/></td>
</tr>
<tr><td colspan="6"><label><b><center>Proof of Business Address</center></b></label></td></tr>

<tr><td><label><b>IF Owned</b></label></td><td colspan="6"><b>Electricity Bill</b><input type="checkbox" name="electricity_bill_owned" id="electricity_bill_owned" value="yes" />&nbsp;&nbsp;&nbsp;<b>Municipal Tax Receipt</b><input type="checkbox" name="municipal_tax_receipt_owned" id="municipal_tax_receipt_owned" value="yes" />&nbsp;&nbsp;&nbsp;<b>Passport</b><input type="checkbox" name="passport_owned" id="passport_owned" value="yes" />&nbsp;&nbsp;&nbsp;<b>Drive License</b><input type="checkbox" name="drive_license_owned" id="drive_license_owned" value="yes" /></td></tr>

<tr><td><label><b>IF Rented</b></label></td><td colspan="6"><b>Electricity Bill</b><input type="checkbox" name="electricity_bill_rented" id="electricity_bill_rented" value="yes" />&nbsp;&nbsp;&nbsp;<b>Municipal Tax Receipt</b><input type="checkbox" name="municipal_tax_receipt_rented" id="municipal_tax_receipt_rented" value="yes" /><br /><b>Owner leave and license agreement registered or notarised owners No Objection Certificate</b><input type="checkbox" name="certificate_rented" id="certificate_rented" value="yes" /></td></tr>


<tr><td colspan="6"><label><b><center>Proof of Residential Address of Proprietor/All Partner/All Directors:</center></b></label></td></tr>

<tr><td><label><b>IF Owned</b></label></td><td colspan="6"><b>Electricity Bill</b><input type="checkbox" name="electricity_bill_address_owned" id="electricity_bill_address_owned" value="yes" />&nbsp;&nbsp;<b>Municipal Tax Receipt</b><input type="checkbox" name="municipal_tax_receipt_address_owned" id="municipal_tax_receipt_address_owned" value="yes" />&nbsp;&nbsp;&nbsp;<b>Passport</b><input type="checkbox" name="passport_address_owned" id="passport_address_owned" value="yes" />&nbsp;&nbsp;<b>Drive License</b><input type="checkbox" name="drive_license_address_owned" id="drive_license_address_owned" value="yes" />&nbsp;&nbsp;<b>Election Card</b><input type="checkbox" name="election_card_address_owned" id="election_card_address_owned" value="yes" /></td></tr>

<tr><td><label><b>IF Rented</b></label></td><td colspan="6"><b>Electricity Bill</b><input type="checkbox" name="electricity_bill_address_rented" id="electricity_bill_address_rented" value="yes" />&nbsp;&nbsp;&nbsp;<b>Municipal Tax Receipt</b><input type="checkbox" name="municipal_tax_receipt_address_rented" id="municipal_tax_receipt_address_rented" value="yes" /><br /><b>Leave and license agreement registered or notarised owners No Objection Certificate</b><input type="checkbox" name="objection_certificate_address_rented" id="objection_certificate_address_rented" value="yes" /></td></tr>


<tr><td><label><b>Date of Commencenent of Business</b></label></td><td colspan="5"><input type="text" name="txt_date_of_business" id="txt_date_of_business" /><button id="f_btn1">...</button></td>
</tr>
<tr><td><label><b>Estimated Charges(Including Out Of pocket Express And Govt.Fess)</b></label></td><td colspan="5"><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="30" /></td>
</tr>
<tr><td><label><b>Shop Act License</b></label><input type="checkbox" name="shop_act_license" id="shop_act_license" value="yes" /></td><td colspan="5"><b>Grampanchayat No Objection Certificate</b><input type="checkbox" name="grampanchayat_objection_certificate" id="grampanchayat_objection_certificate" value="yes" /></td>
</tr>


<tr><td colspan="8"><label><b>Pan Of Proprietor</b></label><input type="checkbox" name="pan_of_proprietor" id="pan_of_proprietor" value="yes" />&nbsp;<b>Partnership</b><input type="checkbox" name="chk_partnership" id="chk_partnership" value="yes" />&nbsp;<b>Private Limited Company & Partners</b><input type="checkbox" name="chk_private_limited" id="chk_private_limited" value="yes" />&nbsp;<b>Directors</b><input type="checkbox" name="chk_directors" id="chk_directors" value="yes" /></td>
</tr>

<tr><td><label><b>Nature of Service Provided</b></label></td><td colspan="5"><input type="text" name="txt_nature_provided" id="txt_nature_provided" size="30"/></td>
</tr>
<tr><td><label><b>Is There any additional place of Business or Branch</b></label></td><td colspan="5"><input type="text" name="txt_business_branch" id="txt_business_branch" size="30"/></td></tr>

<tr><td colspan="8"><label><b><center>Cancelled Cheque of Current Account</center></b></label></td></tr>
<tr><td><label><b>Name of Bank</b></label></td><td colspan="5"><input type="text" name="txt_name_of_bank" id="txt_name_of_bank" size="30"/></td></tr>
<tr><td><label><b>Branch</b></label></td><td colspan="5"><input type="text" name="txt_branch" id="txt_branch" size="30"/></td></tr>
<tr><td><label><b>Account Number</b></label></td><td colspan="5"><input type="text" name="txt_acc_no" id="txt_acc_no" size="30"/></td></tr>
<tr><td><label><b>Micr Code</b></label></td><td colspan="5"><input type="text" name="txt_micr_code" id="txt_micr_code" size="30"/></td></tr>

<tr><td><label><b>If Partnership Firm: Partnership Deed</b></label></td><td colspan="5"><input type="text" name="txt_partnership_firm" id="txt_partnership_firm" size="50"/></td></tr>

<tr><td><label><b>If private limited company: Memorandum and articles of association</b></label></td><td colspan="5"><input type="text" name="txt_private_limited" id="txt_private_limited" size="50"/></td></tr>

<tr><td><label><b>Profession Tax Number of Proprietor/Partners/Directors and Company</b></label></td><td colspan="5"><input type="text" name="txt_profession_tax_no" id="txt_profession_tax_no" size="50"/></td></tr>

<tr><td><label><b>Prepared By</b></label></td><td colspan="5">

<select name="txt_prepared_by" id="txt_prepared_by">
<option value=''>Select</option>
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

<tr><td><label><b>Work Done By</b></label></td><td colspan="5">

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
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date_of_business",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
      });
	  </script>

<tr><td colspan="6"><center><input type="button" name="btn_add_service_tax_reg" id="btn_add_service_tax_reg" value="Save" /><input type="reset" name="btn_reset" value="Cancel" /><a href="service_tax_reg.php"><input type="button" value="Add New" id="add_new" disabled="disabled"/></a></center></td></tr>

</table>
</form>
<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../../js/jquery-1.4.js"></script>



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
