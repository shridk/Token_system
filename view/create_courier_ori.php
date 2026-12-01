<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Create Courier</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <!--  <script type="text/javascript" src="../jquery.js"></script> -->
  <!--  <script type="text/javascript" src="../script.js"></script> -->
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
   <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Courier Details</title>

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
                                        <h2 class="art-postheader"><center>Courier Details</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
<br /><br /><center><form name="frm_courier" id="frm_courier" method="post" action="#">
<table border="1" align="center" width="700px">
<tr><td><b> Courier Code</b> </td><td> 
<?php
$count =0;
$qry=mysql_query("select courier_code from courier_details;");
while ($row=mysql_fetch_assoc($qry))
{
	$count=$count + 1;
}
$count=$count + 1;
$count="C".$count;
?>

<input type="text" name="txt_courier_code" id="txt_courier_code" value="<?php echo $count; ?>" disabled="disabled"/></td></tr>

<tr><td><b>Type</b></td><td><input type="radio" name="rd_type" id="rd_type" value="small envelop" checked="checked" />Small Envelop&nbsp;&nbsp;<input type="radio" name="rd_type" id="rd_type" value="medium envelop"/>Medium Envelop<input type="radio" name="rd_type" id="rd_type" value="large envelop" /> Large Envelop</td></tr>

<tr><td><b>Customer <font color="#FF0000">*</font></b></td><td><select name="cmb_customer_code" id="cmb_customer_code" style="width:200px">
<option selected="Select">Select</option>

<?php
$qry=mysql_query("select * from customer_master where status<>'Inactive' order by cust_name");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[cust_code]'>$row[cust_name]</option>";
}


?>
</select></td></tr>

<tr><td><b>Content 1 :</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_content_1" id="txt_content_1" size="30" /></td></tr>
<tr><td><b>Content 2 :</b></td><td><input type="text" name="txt_content_2" id="txt_content_2" size="30" /></td></tr>
<tr><td><b>Content 3 :</b></td><td><input type="text" name="txt_content_3" id="txt_content_3" size="30"/></td></tr>
<tr><td><b>Content 4 :</b></td><td><input type="text" name="txt_content_4" id="txt_content_4" size="30"/></td></tr>
<tr><td><b>Content 5 :</b></td><td><input type="text" name="txt_content_5" id="txt_content_5" size="30" /></td></tr>

<tr><td><b>Remark</b></td><td><input type="text" name="txt_remarks" id="txt_remarks" size="30" /></td></tr>

<tr><td><b>Courier Company Code <font color="#FF0000">*</font></b>&nbsp;&nbsp;</td><td><select name="cmb_courier_company_code" id="cmb_courier_company_code">
<option selected="selected" value="select">Select</option>

<?php
$qry=mysql_query("select * from courier_company_master order by courier_company_name");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[courier_company_code]'>$row[courier_company_name]- $row[courier_company_code]</option>";
}


?>
</select></td></tr>


<tr><td><b>Status</b></td>
<td><input type="text" name="txt_status" id="txt_status" value="Created" disabled="disabled" size="30"></td><?php
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<tr><td><label><b>In Time</b></label></td><td colspan="3"><input type="text" name="txt_intime" id="txt_intime" size="30" value="<?php echo $time ?>" disabled="disabled"  /></tr>

<?php
$sq1 = mysql_query("select * from login where username='$_SESSION[txt_login_name]'");
while($ro1 = mysql_fetch_assoc($sq1))
{
    $sq2 = mysql_query("select * from emp where emp_no='$ro1[emp_no]'");
	$ro2 = mysql_fetch_assoc($sq2);
	$login_name = $ro2['emp_name'];
	
	
	$sq3 = mysql_query("select * from dept where dept_no='$ro2[dept_no]'");
	$ro3 = mysql_fetch_assoc($sq3);
	$dept_no = $ro3['dept_no'];
	$dept_name = $ro3['dept_name'];
}
?>
<tr><td><b>Created By</b></td><td><input type="text" name="txt_created_by1" id = "txt_created_by1"  disabled="disabled" value="<?php echo $login_name; ?>" size="30"/>
<input type="text" name="txt_created_by" id = "txt_created_by"  disabled="disabled" value="<?php echo $ro2['emp_no']; ?>" style="display:none;" size="30"/>
</td></tr>
<tr><td><b>Created Date</b></td><td><input type="text" name="txt_created_date" id = "txt_created_date"  disabled="disabled" value="<?php echo date('Y/m/d'); ?>" size="30"/></td></tr>
<tr><td><b>Created By Department</b></td><td>
<input type="text"   disabled="disabled" value="<?php echo $dept_name; ?>" size="30"/>
<input type="text" name="txt_created_by_department1" id = "txt_created_by_department1"  disabled="disabled" value="<?php echo $dept_name; ?>" size="30" style="display:none;"/>
<input type="text" name="txt_created_by_department" id = "txt_created_by_department"  disabled="disabled" value="<?php echo $dept_no; ?>" style="display:none" size="30"/></td></tr>
<tr><td><b>Created Remarks</b></td><td><input type="text" name="txt_created_remarks" id="txt_created_remarks" size="30" /></td></tr>
</table>
<input type="button" name="btn_create_courier" id="btn_create_courier" value="Save" onclick="create_courier();" />
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />
</form>

<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<!--<script type="text/javascript" src="../jquery.js"></script> -->
<script type="text/javascript" src="../js/jquery-1.4.js"></script>

</center>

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
