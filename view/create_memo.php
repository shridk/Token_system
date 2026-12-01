<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Create Memo</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <script type="text/javascript" src="../js/jquery_auto.js"></script> 
	<script type='text/javascript' src='../js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="../js/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#cmb_client_code1").autocomplete("get_list.php", {
		width: 260,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#cmb_client_code1").result(function(event, data, formatted) {
		$("#cmb_client_code").val(data[1]);
	});
});

function button_enable(form)
{
var objA1 = document.getElementById('btn_create_memo');
var objA2 = document.getElementById('file[]');
var objA3 = document.getElementById('btn_upload_file');
var a = document.getElementById('txt_memo_code').value;
var b = document.getElementById('cmb_issued_to').value;
var c = document.getElementById('txt_content_1').value;
var d = document.getElementById('cmb_client_code').value;

if(a!='' && b!='Select' && c!='' && d!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
  objA3.disabled = false;
  bt_create_task.style.display ='block' ;
}


}

</script>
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
                                        <h2 class="art-postheader"><center>Memo Details</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
<br /><br /><center><form name="frm_memo" id="frm_memo" method="post" action="#">
<table border="1" align="center" width="700px">

<?php
$code = '';
$count = 0;
$zeros = '';

$sq = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
while($r = mysql_fetch_assoc($sq))
{

  if($r['dept_no'] == 'D1')
  {
     if($r['emp_no'] == 'D-074')
	 {
	 $code = 'ABD';
	 }
	 else if($r['emp_no'] == 'D-075')
	 {
	 $code = 'DBD';
	 }
	  else if($r['emp_no'] == 'D-001')
	 {
	 $code = 'PL';
	 }
	  else if($r['emp_no'] == 'D-002')
	 {
	 $code = 'PK';
	 }
	  else if($r['emp_no'] == 'D-041')
	 {
	 $code = 'R';
	 }
	 else
	 {
     $code = 'M';
	} 
  }
  else if($r['dept_no'] == 'D2')
  {
    $code = 'OT';
  }
   else if($r['dept_no'] == 'D3')
  {
	$code = 'A';
  }
   else if($r['dept_no'] == 'D4')
  {
   	$code = 'T';
  }
   else if($r['dept_no'] == 'D5')
  {
   	$code = 'AC';
  }
   else if($r['dept_no'] == 'D6')
  {
   if($r['emp_no'] == 'D-041')
    {
	 $code = 'R';
	}
	else
	{
   	$code = 'AD';
	}
  }
  
  
  $sq1 = mysql_query("select * from memo_details where memo_code LIKE '$code%'");
  $num_row = mysql_num_rows($sq1);
  
  $count = $num_row + 1;
  
  $lencount = strlen($count);
  
  if($lencount == 1)
  {
     $zeros = '00000';
  }
  else if($lencount == 2)
  {
     $zeros = '0000';
  }
  else if($lencount == 3)
  {
     $zeros = '000';
  }
  else if($lencount == 4)
  {
    $zeros = '00';
  }
  else if($lencount == 5)
  {
    $zeros = '0';
  }
  
  $tot_code = $code.$zeros.$count;
}

?>
<tr><td><b> Memo Code</b> </td><td> 
<input type="text" name="txt_memo_code" id="txt_memo_code" value="<?php echo $tot_code; ?>"  disabled="disabled"/></td></tr>

<tr><td><b>Priority</b></td><td><input type="radio" name="rd_priority" id="rd_priority" value="Low" checked="checked" />Low <input type="radio" name="rd_priority" id="rd_priority" value="Medium"/>Medium <input type="radio" name="rd_priority" id="rd_priority" value="High" />High</td></tr>

<tr><td><b>Issued To<font color="#FF0000">*</font></b></td><td><select name="cmb_issued_to" id="cmb_issued_to" style="width:200px">
<option selected="Select">Select</option>

<?php
$qry=mysql_query("select * from emp where status!='disabled'");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
?>
</select></td></tr>
<tr><td><b>CC 1 :</b></td><td><select name="cmb_issued_to" id="cmb_cc_1" style="width:200px">
<option selected="Select">Select</option>

<?php
$qry=mysql_query("select * from emp where status!='disabled'");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
?>
</select></td></tr>
<tr><td><b>CC 2 :</b></td><td><select name="cmb_issued_to" id="cmb_cc_2" style="width:200px">
<option selected="Select">Select</option>

<?php
$qry=mysql_query("select * from emp where status!='disabled'");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
?>
</select></td></tr>
<tr><td><b>CC 3 :</b></td><td><select name="cmb_issued_to" id="cmb_cc_3" style="width:200px">
<option selected="Select">Select</option>

<?php
$qry=mysql_query("select * from emp where status!='disabled'");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
?>
</select></td></tr>

<tr><td><b>Client Name<font color="#FF0000">*</font></b></td><td>
<input type="text"  name="cmb_client_code1" id="cmb_client_code1" size="50"/>
</td>
<tr><td><b>Client Code</b></td><td>
<input type="text" name="cmb_client_code" id="cmb_client_code" disabled="disabled"/>
</td></tr>
<!--<select name="cmb_client_code" id="cmb_client_code" style="width:200px">
<option selected="Select">Select</option>
 -->
<?php
/*$qry=mysql_query("select * from customer_master");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[cust_code]'>$row[cust_name]</option>";
}*/

?>

<!--</select> --></td></tr>
<tr><td><b>Subject :</b></td><td><input type="text" name="txt_subject" id="txt_subject" size="50" maxlength="100" /></td></tr>

<tr><td><b>Content 1<font color="#FF0000">*</font> :</b></td><td><textarea name="txt_content_1" id="txt_content_1" cols="50" rows="5" onkeypress="if(this.value.length > 250){ return false; }"></textarea></td></tr>
<tr><td><b>Content 2 :</b></td><td><textarea name="txt_content_2" id="txt_content_2" cols="50" rows="5" onkeypress="if(this.value.length > 250){ return false; }"></textarea></td></tr>

<!------------------lower fields have been hidden-------------------- -->
<tr style="display:none"><td><b>Content 3 :</b></td><td><textarea name="txt_content_3" id="txt_content_3" cols="50" rows="5" onkeypress="if(this.value.length > 250){ return false; }"></textarea></td></tr>
<tr style="display:none"><td><b>Content 4 :</b></td><td><textarea name="txt_content_4" id="txt_content_4" cols="50" rows="5" onkeypress="if(this.value.length > 250){ return false; }"></textarea></td></tr>
<tr style="display:none"><td><b>Content 5 :</b></td><td><textarea name="txt_content_5" id="txt_content_5" cols="50" rows="5" onkeypress="if(this.value.length > 250){ return false; }"></textarea></td></tr>
<tr style="display:none"><td><b>Content 6 :</b></td><td><textarea name="txt_content_6" id="txt_content_6" cols="50" rows="5" onkeypress="if(this.value.length > 250){ return false; }"></textarea></td></tr>
<tr style="display:none"><td><b>Content 7 :</b></td><td><textarea name="txt_content_7" id="txt_content_7" cols="50" rows="5" onkeypress="if(this.value.length > 250){ return false; }"></textarea></td></tr>
<tr style="display:none"><td><b>Content 8 :</b></td><td><textarea name="txt_content_8" id="txt_content_8" cols="50" rows="5" onkeypress="if(this.value.length > 250){ return false; }"></textarea></td></tr>
<tr style="display:none"><td><b>Content 9 :</b></td><td><textarea name="txt_content_9" id="txt_content_9" cols="50" rows="5" onkeypress="if(this.value.length > 250){ return false; }"></textarea></td></tr>
<tr style="display:none"><td><b>Content 10 :</b></td><td><textarea name="txt_content_10" id="txt_content_10" cols="50" rows="5" onkeypress="if(this.value.length > 250){ return false; }"></textarea></td></tr>
<!-------------------------------------------------------------------------- -->

<tr><td><b>Remark</b></td><td><input type="text" name="txt_remarks" id="txt_remarks" size="30" maxlength="200"/></td></tr>



<tr><td><b>Status</b></td>
<td><input type="text" name="txt_status" id="txt_status" value="Created" disabled="disabled" size="30"></td><?php
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<tr><td><label><b>Issued Time</b></label></td><td colspan="3"><input type="text" name="txt_issued_time" id="txt_issued_time" size="30" value="<?php echo $time ?>" disabled="disabled"  /></tr>

<?php
$sq1 = mysql_query("select * from login where username='$_SESSION[txt_login_name]'");
while($ro1 = mysql_fetch_assoc($sq1))
{
    $sq2 = mysql_query("select * from emp where emp_no='$ro1[emp_no]' and status!='disabled'");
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
<tr><td><b>Issued Date</b></td><td><input type="text" name="txt_issued_date" id = "txt_issued_date"  disabled="disabled" value="<?php echo date('d-m-Y'); ?>" size="30"/></td></tr>
<tr><td><b>Created By Department</b></td><td>
<input type="text"   disabled="disabled" value="<?php echo $dept_name; ?>" size="30"/>
<input type="text" name="txt_created_by_department1" id = "txt_created_by_department1"  disabled="disabled" value="<?php echo $dept_name; ?>" size="30" style="display:none;"/>
<input type="text" name="txt_created_by_department" id = "txt_created_by_department"  disabled="disabled" value="<?php echo $dept_no; ?>" style="display:none" size="30"/></td></tr>
<tr><td><b>Created Remarks</b></td><td><input type="text" name="txt_created_remarks" id="txt_created_remarks" size="30" maxlength="200" /></td></tr>
<tr><td colspan="2"><center>
<input type="button" name="btn_create_memo" id="btn_create_memo" value="Send" onclick="create_memo();button_enable();" />
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />
</center>
</form>
</td></tr>
</table>
<table width="700">
<tr><td colspan="2">
<center>
<div id="error"></div>
</center>
</td></tr>
<tr><td id="bt_create_task" style="display:none" colspan="2">
<?php
//include("generic_create_task.php"); 
//$code=$tot_code;
?>
<center>
<?php
//generic_create_task('memo_details','memo_code','Memo',$code,'','','');
?>
</center>
</td></tr>
</table>

<table width="700" align="center">
<tr id="captionRow">

<?php
//include("memo_file_upload.php");
//memo_upload_file($count,'create_memo.php',$_POST,'memo_code',$count);
include("generic_file_upload.php");
generic_file_upload('','','','create_memo.php',$_POST,'',$tot_code, '/INTERNAL WORK/MEMO/', 'MEMO');

?>
</tr>
</table>


<script type="text/javascript" src="../js/ajax.js"></script>
<!--<script type="text/javascript" src="../jquery.js"></script> -->
<!--<script type="text/javascript" src="../js/jquery-1.4.js"></script> -->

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
