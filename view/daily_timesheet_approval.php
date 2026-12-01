<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<script src="../calendar/src/js/jscal2.js"></script>
<script src="../calendar/src/js/lang/en.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
<link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
<link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" />


 
   <script type="text/javascript">
   
   function calcvariance()
   {
   
  //  alert("In 1");
	
      var table = document.getElementById('dataTable_for_admin_approve');
      var rowCount = table.rows.length;
	  var tot_app_hrs = 0;
	  var variance = 0;
	  var tot_variance = 0;
	  
	  
	 
      for(i=0;i<rowCount;i++)
			{
			   var time_reqd = document.getElementById("txt_time_req"+i).value;
			   var time_app = document.getElementById("txt_approved_hrs"+i).value;
			   
			   var mins = time_app.split(".");
			  
			  ifdotexists = time_reqd.indexOf(".")
		    //  alert(ifdotexists);
			  if(ifdotexists === -1)
			  {
			   time_reqd = parseInt(time_reqd) - 1;
			   time_reqd = time_reqd+".60";
			  } 
			  
			  if(mins[1] >= 60)
			  {
			    var hrs = mins[1] / 60;							
			    mins[0] = parseInt(mins[0]) + parseInt(hrs);	
				var diff = parseFloat(mins[1]) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{
				  diff = '0'+diff;
				}	
				var time = mins[0]+"."+diff;
				document.getElementById("txt_approved_hrs"+i).value = time;
				time_app = time;
			  }
			  
			  
			   
			  
			 variance = parseFloat(time_reqd) - parseFloat(time_app);
			 variance = variance.toFixed(2);
			 
			  var mins = variance.split(".");
			  if(mins[1] >= 60)
			  {
			    var hrs = mins[1] / 60;							
			    mins[0] = parseInt(mins[0]) + parseInt(hrs);	
				var diff = parseFloat(mins[1]) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{
				  diff = '0'+diff;
				}
				var time = mins[0]+"."+diff;
				//document.getElementById("txt_approved_hrs"+i).value = time;
				variance = time;
			  }
			 
			 document.getElementById("txt_variance"+i).value = variance;
			 tot_variance = tot_variance + parseFloat(variance);
			 tot_app_hrs = parseFloat(tot_app_hrs) + parseFloat(time_app);
		   }
		   
		      tot_app_hrs = tot_app_hrs.toFixed(2);
			  //tot_app_hrs = tot_app_hrs.toFixed(2);
			  var mins = tot_app_hrs.split(".");
			  if(mins[1] >= 60)
			  {
			    var hrs = mins[1] / 60;							
			    mins[0] = parseInt(mins[0]) + parseInt(hrs);	
				//var diff = parseFloat(mins[1]) - 60;	
				
				var diff = parseFloat(mins[1]) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{
				  diff = '0'+diff;
				}
				var time = mins[0]+"."+diff;
				//document.getElementById("txt_approved_hrs"+i).value = time;
				tot_app_hrs = time;
			  }
			  
			document.getElementById("txt_total_approved_hrs").value = tot_app_hrs;
			
			
			 tot_variance = tot_variance.toFixed(2);
			 
			 var mins = tot_variance.split(".");
			  if(mins[1] >= 60)
			  {
			    var hrs = mins[1] / 60;							
			    mins[0] = parseInt(mins[0]) + parseInt(hrs);	
				var diff = parseFloat(mins[1]) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{
				  diff = '0'+diff;
				}
				var time = mins[0]+"."+diff;
				//document.getElementById("txt_approved_hrs"+i).value = time;
				tot_variance = time;
			  }
			 document.getElementById("txt_total_variance").value = tot_variance;

   }
   
   
   
   function calcvariance1()
   {
   
   //alert("In 2");
      var table = document.getElementById('dataTable_for_other_approve');
      var rowCount = table.rows.length;
	  var tot_app_hrs = 0;
	  var variance = 0;
	  var tot_variance = 0;
	  var time_app_hr = 0;
	  var time_app_min = 0;
	  
	 
      for(i=0;i<rowCount;i++)
			{
			   var time_reqd = document.getElementById("txt_time_req"+i).value;
			   var time_app = document.getElementById("txt_approved_hrs"+i).value;
			   

			   ifdotexists = time_reqd.indexOf(".")
		      //alert(ifdotexists);
			  if(ifdotexists === -1)
			  {
			   time_reqd = parseInt(time_reqd) - 1;
			   time_reqd = time_reqd+".60";
			  } 
			  
			  var mins = time_app.split(".");

			  if(mins[1] >= 60)
			  {
			    var hrs = mins[1] / 60;							
			    mins[0] = parseInt(mins[0]) + parseInt(hrs);	
				//var diff = parseFloat(mins[1]) - 60;	
				var diff = parseFloat(mins[1]) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{
				  diff = '0'+diff;
				}
				var time = mins[0]+"."+diff;
				
				document.getElementById("txt_approved_hrs"+i).value = time;
				time_app = time;
			  }
			 variance = parseFloat(time_reqd) - parseFloat(time_app);
			 variance = variance.toFixed(2);
			 
			 
			  var mins = variance.split(".");
			  if(mins[1] >= 60)
			  {
			    var hrs = mins[1] / 60;							
			    mins[0] = parseInt(mins[0]) + parseInt(hrs);	
				//var diff = parseFloat(mins[1]) - 60;	
				var diff = parseFloat(mins[1]) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{
				  diff = '0'+diff;
				}
				var time = mins[0]+"."+diff;
				//document.getElementById("txt_approved_hrs"+i).value = time;
				variance = time;
			  }
			 
			 
			 document.getElementById("txt_variance"+i).value = variance;
			 tot_variance = tot_variance + parseFloat(variance);
			 //document.getElementById("txt_variance"+i).value = variance;
			
			// tot_app_hrs = parseFloat(tot_app_hrs) + parseFloat(time_app);
		   }
		  
		  
      		for(i=0;i<rowCount;i++)
			{
			   var time_reqd = document.getElementById("txt_time_req"+i).value;
			   var time_app = document.getElementById("txt_approved_hrs"+i).value;
			   
			  
			  var mins = time_app.split(".");
			  if(mins[0] == '')
			  {
			  mins[0] = 0;
			  }
			  if(mins[1] == '')
			  {
			  mins[1] = 0;
			  }
			  time_app_hr = parseInt(time_app_hr) + parseInt(mins[0]);
			  time_app_min = parseInt(time_app_min) + parseInt(mins[1]);
		   }
			  
			  tot_app_hrs = parseInt(time_app_hr)+"."+parseInt(time_app_min);
			  
			    if(time_app_min >= 60)
			  {
			    var hrs = time_app_min / 60;							
			    time_app_hr = parseInt(time_app_hr) + parseInt(hrs);	
				//var diff = parseFloat(mins[1]) - 60;	
				var diff = parseFloat(time_app_min) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{
				  diff = '0'+diff;
				}
				var time = time_app_hr+"."+diff;
				//document.getElementById("txt_approved_hrs"+i).value = time;
				tot_app_hrs = time;
			  }
		   
			 
			document.getElementById("txt_total_approved_hrs").value = tot_app_hrs;
			
			
			tot_variance = tot_variance.toFixed(2);
			 
			 var mins = tot_variance.split(".");
			  if(mins[1] >= 60)
			  {
			    var hrs = mins[1] / 60;							
			    mins[0] = parseInt(mins[0]) + parseInt(hrs);	
				var diff = parseFloat(mins[1]) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{
				  diff = '0'+diff;
				}
				var time = mins[0]+"."+diff;
				//document.getElementById("txt_approved_hrs"+i).value = time;
				tot_variance = time;
			  }
			 document.getElementById("txt_total_variance").value = tot_variance;
   }
   
   
   function calauthcvariance()
   {
   
    //alert("In 3");
      var table = document.getElementById('dataTable_for_admin_auth');

      var rowCount = table.rows.length;

	  var tot_auth_hrs = 0;
	  var tot_variance = 0;
	  var variance = 0;
	  var time_app_hr = 0;
	  var time_app_min = 0;
	  
      for(i=0;i<rowCount;i++)
			{

			   var time_reqd= document.getElementById("txt_time_req"+i).value;
			   var time_auth = document.getElementById("txt_auth_hrs"+i).value;
			   
			    ifdotexists = time_reqd.indexOf(".")
		      //alert(ifdotexists);
			  if(ifdotexists === -1)
			  {
			   time_reqd = parseInt(time_reqd) - 1;
			   time_reqd = time_reqd+".60";
			  } 
			  
		       var mins = time_auth.split(".");
			  
			  if(mins[1] >= 60)
			  {
			    var hrs = mins[1] / 60;							
			    mins[0] = parseInt(mins[0]) + parseInt(hrs);	
				var diff = parseFloat(mins[1]) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{
				  diff = '0'+diff;
				}	
				var time = mins[0]+"."+diff;
				document.getElementById("txt_auth_hrs"+i).value = time;
				time_auth = time;
			  }
			   
			   
			   tot_auth_hrs = parseFloat(tot_auth_hrs) + parseFloat(time_auth);
			   variance = parseFloat(time_reqd) - parseFloat(time_auth);
               variance = variance.toFixed(2);
			  
			  
			  
			   var mins = variance.split(".");
			  if(mins[1] >= 60)
			  {
			    var hrs = mins[1] / 60;							
			    mins[0] = parseInt(mins[0]) + parseInt(hrs);	
				var diff = parseFloat(mins[1]) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{
				  diff = '0'+diff;
				}	
				var time = mins[0]+"."+diff;
				//document.getElementById("txt_approved_hrs"+i).value = time;
				variance = time;
			  }
			 
			 
			 document.getElementById("txt_auth_variance"+i).value = variance;
			  tot_variance = tot_variance + parseFloat(variance);
			 //  document.getElementById("txt_auth_variance"+i).value = variance;
		   }
		   
		  /* tot_auth_hrs = tot_auth_hrs.toFixed(2);
		   var mins = tot_auth_hrs.split(".");
			  if(mins[1] >= 60)
			  {
			    var hrs = mins[1] / 60;							
			    mins[0] = parseInt(mins[0]) + parseInt(hrs);	
				var diff = parseFloat(mins[1]) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{                                      
				  diff = '0'+diff;
				}
				var time = mins[0]+"."+diff;
				//document.getElementById("txt_approved_hrs"+i).value = time;
				tot_auth_hrs = time;
			  }
		   document.getElementById("txt_total_authorized_hrs").value = tot_auth_hrs;*/
		   
		   
		   for(i=0;i<rowCount;i++)
			{
			   var time_app = document.getElementById("txt_auth_hrs"+i).value;
			   
			  
			  var mins = time_app.split(".");
			  if(mins[0] == '')
			  {
			  mins[0] = 0;
			  }
			  if(mins[1] == '')
			  {
			  mins[1] = 0;
			  }
			  time_app_hr = parseInt(time_app_hr) + parseInt(mins[0]);
			  time_app_min = parseInt(time_app_min) + parseInt(mins[1]);
		   }
			  
			  tot_app_hrs = parseInt(time_app_hr)+"."+parseInt(time_app_min);
			  
			    if(time_app_min >= 60)
			  {
			    var hrs = time_app_min / 60;							
			    time_app_hr = parseInt(time_app_hr) + parseInt(hrs);	
				//var diff = parseFloat(mins[1]) - 60;	
				var diff = parseFloat(time_app_min) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{
				  diff = '0'+diff;
				}
				var time = time_app_hr+"."+diff;
				//document.getElementById("txt_approved_hrs"+i).value = time;
				tot_app_hrs = time;
			  }
		   
			 
			document.getElementById("txt_total_authorized_hrs").value = tot_app_hrs;
		   
		   
		  
			 tot_variance = tot_variance.toFixed(2);
			 
			 var mins = tot_variance.split(".");
			  if(mins[1] >= 60)
			  {
			    var hrs = mins[1] / 60;							
			    mins[0] = parseInt(mins[0]) + parseInt(hrs);	
				var diff = parseFloat(mins[1]) - (parseInt(hrs) * 60);
				if(diff.toString().length == 1)
				{
				  diff = '0'+diff;
				}	
				var time = mins[0]+"."+diff;
				//document.getElementById("txt_approved_hrs"+i).value = time;
				tot_variance = time;
			  }
			 document.getElementById("txt_total_variance").value = tot_variance;
   }
   
   
   </script>
	
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Daily Timesheet Approval</title>

    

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
                        <!--div class="art-layout-cell art-sidebar1">
<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
               <!--?php
				 include('read_xml_roles.php');
				 $link = new roles_xml();
				 $link->displaylinks();
                 ?-->
                
                                		<div class="cleared"></div>
                    <!--/div-->
               <!-- </div> -->
		<div class="cleared"></div>
   <!-- </div> -->
<!--</div> -->

                          <div class="cleared"></div>
                        </div>
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
                                <div class="art-postmetadataheader">
                                        <h2 class="art-postheader"><center>Timesheet Approve</center>
                                        </h2><a href="daily_timesheet_approve.php"><input type="button" name="btn_back" id="btn_back" value="Back" /></a>
                                                                            </div>
                                <div class="art-postcontent">
								
								<?php
	function get_time_ago($time_stamp, $time_stamp1)
  {
    $time_difference = $time_stamp1 - $time_stamp;
	
	
	
    if ($time_difference >= 60 * 60 * 24 * 365.242199)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	
        //return get_time_ago_string($time_stamp, 60 * 60 * 24 * 365.242199, 'year');
    }
    elseif ($time_difference >= 60 * 60 * 24 * 30.4368499)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24 * 30.4368499, 'month');
    }
    elseif ($time_difference >= 60 * 60 * 24 * 7)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24 * 7, 'week');
    }
    elseif ($time_difference >= 60 * 60 * 24)
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60 * 60 * 24, 'day');
    }
    elseif ($time_difference >= 60 * 60)
    {
	 	$time_difference = $time_difference / 60;
		return $time_difference;
	

	  // return get_time_ago_string($time_stamp, 60, 'minute');
    }
    else
    {
		$time_difference = $time_difference / 60;
		return $time_difference;
	

       // return get_time_ago_string($time_stamp, 60, 'minute');
    }
}		
?>
<?php 
/////////////////////////////////////////////////////////////////////////////////////For Admin////////////////////////////////////////////////////////////////////////
if($_SESSION['user_role']=='Admin')
{
  $timesheet_id = $_POST['rdb_emp_no'];
  $sq_tsht  = mysql_query("select * from daily_timesheet_entry where timesheet_id='$timesheet_id'");
  while($r_tsht = mysql_fetch_assoc($sq_tsht))
  {
    $sts = $r_tsht['status'];
  }
  
	  if($sts != 'completed')
	  {
	?>
	
	<form action="#" name="frm_daily_approval" method="post">
	<?php
	
	
	$sql = mysql_query("select * from daily_timesheet_entry where timesheet_id='$timesheet_id'");
	while($row = mysql_fetch_assoc($sql))
	{
	$date = date('d-M-y', strtotime($row['date']));
	
	?>
	<table width="400" align="right">
	<?php
	echo '<tr>'.'<td>'.'<b>'."Logged In Time : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_logged_in_time" id="txt_logged_in_time" value="'.$row['logged_in_time'].'" disabled="disabled" />'.'</td>'.'</tr>';
	echo '<tr>'.'<td>'.'<b>'."Total Hrs : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_time_till_now" id="txt_time_till_now" value="'.$row['expected_time_hrs'].'" disabled="disabled" />'.'</td>'.'</tr>';
	echo '<tr>'.'<td>'.'<b>'."Timesheet Hrs : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_timesheet_hrs" id="txt_timesheet_hrs" value="'.$row['timesheet_hrs'].'" disabled="disabled" />'.'</td>'.'</tr>';	
	
	?>
	
	</table>
	<table width="950" border="1" >
	<input type="text" name="txt_timesheet_id" id="txt_timesheet_id" value="<?php echo $timesheet_id; ?>" style="display:none"  />
	<tr><td><b>Employee ID</b></td><td><input type="text" name="txt_emp_id" id="txt_emp_id" value="<?php echo $row['emp_id']; ?>" disabled="disabled"  /></td>
	<?php
	$dept_name = '';
	$emp_name='';
	$sq = mysql_query("select * from emp where emp_no='$row[emp_id]' and status<>'Disabled'");
	while($r1 = mysql_fetch_assoc($sq))
	{
	   $emp_name = $r1['emp_name'];
	   //$designatn = $r1['designation'];
	   $sq2 = mysql_query("select * from dept where dept_no='$r1[dept_no]'");
	   while($r2 = mysql_fetch_assoc($sq2))
	   {
		 $dept_name = $r2['dept_name'];
	   }
	}
	?>
	<td><b>Employee Name</b></td><td><input type="text" name="txt_emp_name" id="txt_emp_name" disabled="disabled"  value="<?php echo $emp_name; ?>" /></td></tr>
	<tr><td><b>Date</b></td><td colspan="4"><input type="text" name="txt_date" id="txt_date" value="<?php echo $date; ?>" disabled="disabled"  /></td>
	</tr>
    <tr><td><b>Correction Remark </b></td><td colspan="4"><input type="text" name="txt_correction_remark" id="txt_correction_remark" value="<?php echo $row['correction_remark']; ?>" title="<?php echo $row['correction_remark']; ?>" disabled="disabled" size="100"  /></td>
	</tr>
	<tr style="display:none"><td><b>Department</b></td><td colspan="4"><input type="text" name="txt_dept" id="txt_dept" disabled="disabled" value="<?php echo $dept_name; ?>" /></td></tr>
	<tr><td colspan="4"><b><center>Time Entries</center></b></td></tr>
									  </table>
	<table width="950" border="1">
	<tr><td width="38"><b>Sr.No</b></td><td width="78"><b><center>Client</center></b></td><td><b><center>Department</center></b></td><td width="70"><b><center>Task</center></b></td><td width="72"><b><center>Process</center></b></td><td width="52"><b><center>Year</center></b></td><td width="52"><b><center>Period</center></b></td><td width="55"><b><center>Actual Time (Hrs.Min)</center></b></td><td width="52"><b><center>Appr. Hrs (Hrs.Min)</center></b></td><td width="55"><b><center>Auth. Hrs (Hrs.Min)</center></b></td><td width="55"><b><center>Auth. Variance (Hrs.Min)</center></b></td><td width="75"><b><center>Completed Remark</center></b></td><td><b><center>Appr. Remark</center></b></td><td><b><center>Auth. Remark</center></b></td></tr>
	</table>
	<table width="950" id="dataTable_for_admin_auth" border="1">
	<?php
	/*if($_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Team Lead')
	{*/
	$tot_min = 0;
	$tot_hr = 0;
	$increvar = 1;
	$s = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$timesheet_id' order by timesheet_line_no");
	$client_name = "";
	$task_name = ''; 
	$dept_name = '';
	$i = 0;
	$total_minutes = 0;
	$total_hours = 0;
	$counter = 1;
	
	
	
	while($m = mysql_fetch_assoc($s))
	{
	
	$timediff = get_time_ago($m['start_time'], $m['end_time']);
	$to_show_start_time = date('h:i a', $m['start_time']);
	$to_show_end_time = date('h:i a', $m['end_time']);
	
	if($timediff < 60)
	{
	 $tot_min = $tot_min + intval($timediff);
	 $total_minutes = $total_minutes + intval($timediff);
	 $timediff = "0.".intval($timediff);
	}
	else
	{
	//$timediff = $timediff / 60;
	//$timediff = intval($timediff)." Hours";
	  $timediffhr = $timediff / 60;
	  $tot_hr =  $tot_hr + intval($timediffhr);
	  $timediff = intval($timediffhr); 
	  $timediffmin = intval($timediffhr);
	  $t = $timediffhr - $timediffmin;
	  $t = $t * 60;
	  $t = intval($t);
	   $total_hours = $total_hours + $timediff;
	  if($t != 0)
	  {
		$timediff = $timediff.".".$t;
		$total_minutes = $total_minutes + $t;
	  }
	}
	
	
	$sq6 = mysql_query("select * from  customer_master where cust_code='$m[client_id]'");
	while($r6 = mysql_fetch_assoc($sq6))
	{
	$client_name = $r6['cust_name'];
	}
	
	$sq5 = mysql_query("select * from dept where dept_no='$m[dept_id]'");
	while($r5 = mysql_fetch_assoc($sq5))
	{
	  $dept_name = $r5['dept_name'];
	}
	
	
	$sq4 = mysql_query("select * from tasks where task_id='$m[task_id]'");
	while($r4 = mysql_fetch_assoc($sq4))
	{
	  $task_name = $r4['task_name'];
	}
	
	$process_name = '';
	$sq_process = mysql_query("select * from process where process_id='$m[process_id]'");
	while($r_process = mysql_fetch_assoc($sq_process))
	{
	  $process_name = $r_process['process_name'];
	}
	$date = date('Y-m-d'); 
	
	if($m['authorized_time'] == '')
	{
	  $authtime = $timediff;
	}
	else
	{
	  $authtime = $m['authorized_time'];
	}
	
	
	if($m['auth_variance'] == '')
	{
	  $authvar = 0;
	}
	else
	{
	  $authvar = $m['auth_variance'];
	}
	
	//$m['elapsed_time'] = date('h:i a', $m['elapsed_time']);
	
	
	echo '<tr>'.'<td width="30">'.'<input type="text" name="txt_sir_no'.$i.'" id="txt_sir_no'.$i.'" size="1" onkeyup="checkforduplicate()" value="'.$m['timesheet_line_no'].'" disabled="disabled" />'.'</td>'.
	'<td width="100">'.'<input type="text" name="txt_project_name'.$i.'" id="txt_project_name'.$i.'" value="'.$m['client_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_project" id="txt_project" value="'.$client_name.'" disabled="disabled" title="'.$client_name.'" size="8" />'.'</td>'.
	'<td width="60">'.'<input type="text" name="txt_dept_name'.$i.'" id="txt_dept_name'.$i.'" value="'.$m['dept_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_dept" id="txt_dept" value="'.$dept_name.'" disabled="disabled" title="'.$dept_name.'" size="8" />'.
	'</td>'.'<td width="60">'.'<input type="text" name="txt_task_name'.$i.'" id="txt_task_name'.$i.'" value="'.$m['task_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_task" id="txt_task" value="'.$task_name.'" disabled="disabled" title="'.$task_name.'" size="8" />'.'</td>'.
	'<td width="80">'.'<input type="text" name="txt_process_name'.$i.'" id="txt_process_name'.$i.'" value="'.$m['process_id'].'"  disabled="disabled" style="display:none" />'.'<input type="text" name="txt_process'.$i.'" id="txt_process'.$i.'" value="'.$process_name.'" title="'.$process_name.'"  disabled="disabled" size="8" />'.'</td>'.
	'<td width="70">'.'<input type="text" name="txt_year'.$i.'" id="txt_year'.$i.'" size="3" value="'.$m['year'].'"  title="'.$m['year'].'" disabled="disabled"  />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_period'.$i.'" id="txt_period'.$i.'" size="3" value="'.$m['period'].'"  title="'.$m['period'].'" disabled="disabled"  />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_time_req'.$i.'" id="txt_time_req'.$i.'" size="3" value="'.$timediff.'" disabled="disabled" title="'.$to_show_start_time.'-'.$to_show_end_time.'"  />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_approved_hrs'.$i.'" id="txt_approved_hrs'.$i.'" size="3" onkeyup="calcvariance();" maxlength="5" disabled="disabled" value="'.$m['approved_time'].'"  />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_auth_hrs'.$i.'" id="txt_auth_hrs'.$i.'" size="3" onkeyup="calauthcvariance();" maxlength="5"  value="'.$authtime.'"  />'.'</td>'.
	'<td width="70">'.'<input type="text" name="txt_auth_variance'.$i.'" id="txt_auth_variance'.$i.'" size="5"  onkeyup="calc_approved_hrs();" disabled="disabled"  value="'.$authvar.'" />'.'</td>'.'<td width="80">'.'<input type="text" name="txt_remark'.$i.'" id="txt_remark'.$i.'" size="8" value="'.$m['remark'].'"  title="'.$m['remark'].'" disabled="disabled" />'.'</td>'.
	'<td width="80">'.'<input type="text" name="txt_app_remark'.$i.'" id="txt_app_remark'.$i.'" size="8" value="'.$m['approved_remark'].'"  title="'.$m['approved_remark'].'" disabled="disabled" />'.'</td>'.
	'<td width="80">'.'<input type="text" name="txt_remark'.$i.'" id="txt_remark'.$i.'" size="8" value="'.$m['authorized_remark'].'" title="'.$m['authorized_remark'].'"  />'.'</td>'.'</tr>';
	?>
	
	<?php
	$i = $i + 1;
	$counter = $counter + 1;
	$increvar = $increvar + 1;
	$process_name = '';
	}
	
	?>
	
	</table>
	<table width="950" border="1">
	<?php
	//$tot_min = round($tot_min);
	//$tot_hr = round($tot_hr);
	//$tot_comp_time = round($tot_comp_time, 2);
	if($total_minutes > 60)
	{
	  $hr = $total_minutes/60;
	  $total_hours = $total_hours + intval($hr);
	  $total_minutes = $total_minutes - (intval($hr) * 60);
	}
	$total_minutes = substr($total_minutes, 0, 2);
	
	?>
	<tr><td width="410"></td>
	<td width="60"><b><center>Total</center></b></td><td width="50"><input type="text" name="txt_time_req_total" id="txt_time_req_total" size="3" value="<?php  echo  $total_hours.".".$total_minutes; ?>" disabled="disabled" /></td>
	
	<!-- value="<!--?php  echo $row['total_time_reqd']; ?" -->
	<td width="50"><input type="text" name="txt_total_approved_hrs" id="txt_total_approved_hrs" size="3" value="<?php  echo $row['total_approved_time']; ?>"  disabled="disabled" /></td>
	
	
	
	<?php
	if($row['total_authorized_time'] == '')
	{
	  $auth_time =  $total_hours.".".$total_minutes;
	}
	else
	{
	  $auth_time = $row['total_authorized_time'];
	  //$auth_time = round($row['total_authorized_time'], 2);
	}
	
	
	
	if($row['total_auth_variance'] == '')
	{
	  $total_variance =  '';
	}
	else
	{
	  $total_variance = $row['total_auth_variance'];
	}
	
	
	?>
	<td width="55"><input type="text" name="txt_total_authorized_hrs" id="txt_total_authorized_hrs" size="3" value="<?php echo $auth_time; ?>"  disabled="disabled" /></td>
	<td width="50"><input type="text" name="txt_total_variance" id="txt_total_variance" size="3" value="<?php echo $total_variance; ?>"  disabled="disabled" /></td>
	
	<td width="245"></td>
	</tr>
	 
	<?php
	if($_SESSION['emp_number'] == $row['emp_id'])
	{
	?> 
	<tr><td colspan="8"><center><input type="button" name="btn_authorise_time_entry" id="btn_authorise_time_entry" value="Authorize" onclick="authorise_daily_timesheet();" disabled="disabled"  /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>
	<?php
	}
	else if($row['status'] == 'authorized')
	{
	 
	  ?>
	  <tr><td colspan="8"><center><input type="button" name="btn_authorise_time_entry" id="btn_authorise_time_entry" value="Authorize" onclick="authorise_daily_timesheet();" disabled="disabled" /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>
	  <tr><td colspan="8"><b><center>Timesheet has already Authorised.</center></b></td></tr>
	  
	  <?php
	}
	
	else if($row['status'] == 'approved')
	{
	?>
	  <tr><td colspan="8"><center><input type="button" name="btn_authorise_time_entry" id="btn_authorise_time_entry" value="Authorize" onclick="authorise_daily_timesheet();" /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>
	
	
	<?php
	}
?>
</table>
<br /><br />

</form>
<?php
}
}
/////End of if(status==completed) if
else
{
?>
 <form action="#" name="frm_daily_approval" method="post">
<?php
$timesheet_id = $_POST['rdb_emp_no'];

$sql = mysql_query("select * from daily_timesheet_entry where timesheet_id='$timesheet_id'");
while($row = mysql_fetch_assoc($sql))
{
$date = date('d-M-y', strtotime($row['date']));

?>
<table width="400" align="right">
<?php
echo '<tr>'.'<td>'.'<b>'."Logged In Time : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_logged_in_time" id="txt_logged_in_time" value="'.$row['logged_in_time'].'" disabled="disabled" />'.'</td>'.'</tr>';
echo '<tr>'.'<td>'.'<b>'."Total Hrs : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_time_till_now" id="txt_time_till_now" value="'.$row['expected_time_hrs'].'" disabled="disabled" />'.'</td>'.'</tr>';
echo '<tr>'.'<td>'.'<b>'."Timesheet Hrs : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_timesheet_hrs" id="txt_timesheet_hrs" value="'.$row['timesheet_hrs'].'" disabled="disabled" />'.'</td>'.'</tr>';


?>

</table>
<table width="950" border="1" >
<input type="text" name="txt_timesheet_id" id="txt_timesheet_id" value="<?php echo $timesheet_id; ?>" style="display:none"  />
<tr><td><b>Employee ID</b></td><td><input type="text" name="txt_emp_id" id="txt_emp_id" value="<?php echo $row['emp_id']; ?>" disabled="disabled"  /></td>
<?php
$dept_name = '';
$emp_name='';

$sq = mysql_query("select * from emp where emp_no='$row[emp_id]' and status<>'Disabled'");
while($r1 = mysql_fetch_assoc($sq))
{
   $emp_name = $r1['emp_name'];
   //$designatn = $r1['designation'];
   $sq2 = mysql_query("select * from dept where dept_no='$r1[dept_no]'");
   while($r2 = mysql_fetch_assoc($sq2))
   {
     $dept_name = $r2['dept_name'];
   }
}
?>
<td><b>Employee Name</b></td><td><input type="text" name="txt_emp_name" id="txt_emp_name" disabled="disabled"  value="<?php echo $emp_name; ?>" /></td></tr>
<tr><td><b>Date</b></td><td colspan="4"><input type="text" name="txt_date" id="txt_date" value="<?php echo $date; ?>" disabled="disabled"  /></td>
</tr>
<tr><td><b>Correction Remark </b></td><td colspan="4"><input type="text" name="txt_correction_remark" id="txt_correction_remark" value="<?php echo $row['correction_remark']; ?>" title="<?php echo $row['correction_remark']; ?>" disabled="disabled" size="100"  /></td>
	</tr>
<tr style="display:none"><td><b>Department</b></td><td colspan="4"><input type="text" name="txt_dept" id="txt_dept" disabled="disabled" value="<?php echo $dept_name; ?>" /></td></tr>
<tr><td colspan="4"><b><center>Time Entries</center></b></td></tr>
								  </table>
<table width="950" border="1">
<!--<tr><td width="38"><b>Sr.No</b></td><td width="130"><b><center>Client</center></b></td><td width="130"><b><center>Department</center></b></td><td width="110"><b><center>Task</center></b></td><td width="110"><b><center>Year</center></b></td><td width="110"><b><center>Period</center></b></td><td width="70"><b><center>Actual Time(Hrs)</center></b></td><td width="80"><b><center>Approved Hrs.</center></b></td><td width="80"><b><center>variance</center></b></td><td width="70"><b><center>Created Remark</center></b></td><td width="70"><b><center>Completed Remark</center></b></td><td width="70"><b><center>Approved Remark</center></b></td></tr>
 -->
 <tr><td width="38"><b>Sr.No</b></td><td width="92"><b><center>Client</center></b></td><td width="72"><b><center>Department</center></b></td><td width="82"><b><center>Task</center></b></td><td width="107"><b><center>Process</center></b></td><td width="65"><b><center>Year</center></b></td><td width="65"><b><center>Period</center></b></td><td width="65"><b><center>Actual Time (Hrs.Min)</center></b></td><td width="65"><b><center>Approved Hrs.(Hrs.Min)</center></b></td><td width="65"><b><center>Variance (Hrs.Min)</center></b></td><!--<td width="80"><b><center>Created Remark</center></b></td--><td><b><center>Completed Remark</center></b></td><td><b><center>Approved Remark</center></b></td></tr>

 
 <input type="text" name="table_name" id="table_name" value="dataTable_for_admin_approve" style="display:none" />
</table>
<table width="950" id="dataTable_for_admin_approve" border="1">
<?php
$tot_min = 0;
$tot_hr = 0;
$increvar = 1;
$s = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$timesheet_id' order by timesheet_line_no");
$client_name = "";
$task_name = ''; 
$dept_name='';
$i = 0;
$total_minutes = 0;
$total_hours = 0;

$counter = 1;


while($m = mysql_fetch_assoc($s))
{

$timediff = get_time_ago($m['start_time'], $m['end_time']);

$to_show_start_time = date('h:i a', $m['start_time']);
$to_show_end_time = date('h:i a', $m['end_time']);

if($timediff < 60)
{
 
 $tot_min = $tot_min + intval($timediff);
 $total_minutes = $total_minutes + intval($timediff);
 $timediff = "0.".intval($timediff);
}
else
{
//$timediff = $timediff / 60;
//$timediff = intval($timediff)." Hours";
  $timediffhr = $timediff / 60;
  $tot_hr =  $tot_hr + intval($timediffhr);
  $timediff = intval($timediffhr); 
  $timediffmin = intval($timediffhr);
  $t = $timediffhr - $timediffmin;
  $t = $t * 60;
  $t = intval($t);
   $total_hours = $total_hours + $timediff;
  if($t != 0)
  {
    $timediff = $timediff.".".$t;
	$total_minutes = $total_minutes + $t;
  }
  
 
}


$sq6 = mysql_query("select * from  customer_master where cust_code='$m[client_id]'");
while($r6 = mysql_fetch_assoc($sq6))
{
$client_name = $r6['cust_name'];
}

$sq5 = mysql_query("select * from dept where dept_no='$m[dept_id]'");
while($r5 = mysql_fetch_assoc($sq5))
{
  $dept_name = $r5['dept_name'];
}


$sq4 = mysql_query("select * from tasks where task_id='$m[task_id]'");
while($r4 = mysql_fetch_assoc($sq4))
{
  $task_name = $r4['task_name'];
}

$process_name = '';
$sq_process = mysql_query("select * from process where process_id='$m[process_id]'");
while($r_process = mysql_fetch_assoc($sq_process))
{
  $process_name = $r_process['process_name'];
}

$date = date('Y-m-d'); 

if($m['app_variance'] == '')
{
  $appvar = 0;
}
else
{
  $appvar = $m['app_variance'];
}

//$m['elapsed_time'] = date('h:i a', $m['elapsed_time']);


echo '<tr>'.'<td width="30">'.'<input type="text" name="txt_sir_no'.$i.'" id="txt_sir_no'.$i.'" size="1" onkeyup="checkforduplicate()" value="'.$m['timesheet_line_no'].'" disabled="disabled" />'.'</td>'.
'<td width="100">'.'<input type="text" name="txt_project_name'.$i.'" id="txt_project_name'.$i.'" value="'.$m['client_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_project" id="txt_project" value="'.$client_name.'" disabled="disabled" title="'.$client_name.'" size="10" />'.'</td>'.
'<td width="60">'.'<input type="text" name="txt_dept_name'.$i.'" id="txt_dept_name'.$i.'" value="'.$m['dept_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_dept" id="txt_dept" value="'.$dept_name.'" disabled="disabled" title="'.$dept_name.'" size="8" />'.
'</td>'.'<td width="60">'.'<input type="text" name="txt_task_name'.$i.'" id="txt_task_name'.$i.'" value="'.$m['task_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_task" id="txt_task" value="'.$task_name.'" disabled="disabled" title="'.$task_name.'" size="10" />'.'</td>'.
'<td width="80">'.'<input type="text" name="txt_process_name'.$i.'" id="txt_process_name'.$i.'" value="'.$m['process_id'].'"  disabled="disabled" style="display:none" />'.'<input type="text" name="txt_process'.$i.'" id="txt_process'.$i.'" value="'.$process_name.'" title="'.$process_name.'"  disabled="disabled" size="15" />'.'</td>'.
'<td width="70">'.'<input type="text" name="txt_year'.$i.'" id="txt_year'.$i.'" size="5" value="'.$m['year'].'" title="'.$m['year'].'" disabled="disabled"  />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_period'.$i.'" id="txt_period'.$i.'" size="5" value="'.$m['period'].'" title="'.$m['period'].'" disabled="disabled" />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_time_req'.$i.'" id="txt_time_req'.$i.'" size="5" value="'.$timediff.'" disabled="disabled" 
title="'.$to_show_start_time.'-'.$to_show_end_time.'"/>'.'</td>'.'<td width="70">'.'<input type="text" name="txt_approved_hrs'.$i.'" id="txt_approved_hrs'.$i.'" size="5" onkeyup="calcvariance();" maxlength="5"  value="'.$timediff.'"  />'.'</td>'.
'<td width="70">'.'<input type="text" name="txt_variance'.$i.'" id="txt_variance'.$i.'" size="5"  onkeyup="calc_approved_hrs();" disabled="disabled" value="'.$appvar.'" />'.'</td>'.
'<td width="80">'.'<input type="text" name="txt_remark'.$i.'" id="txt_remark'.$i.'" size="10" value="'.$m['remark'].'" title="'.$m['remark'].'" disabled="disabled" />'.'</td>'.
'<td width="80">'.'<input type="text" name="txt_app_remark'.$i.'" id="txt_app_remark'.$i.'" size="10" value="'.$m['approved_remark'].'" title="'.$m['approved_remark'].'" />'.'</td>'.
'</tr>';


?>

<?php
$i = $i + 1;
$increvar = $increvar + 1;
$process_name = '';
$counter = $counter + 1;
}

?>


</table>
<table width="950" border="1">
<?php
//$tot_min = round($tot_min);
//$tot_hr = round($tot_hr);
//$tot_comp_time = round($tot_comp_time, 2);
if($total_minutes > 60)
{
  $hr = $total_minutes/60;
  $total_hours = $total_hours + intval($hr);
 $total_minutes = $total_minutes - (intval($hr) * 60);
}
$total_minutes = substr($total_minutes, 0, 2);
?>
<tr><td width="500"></td>
<td width="60"><b><center>Total</center></b></td><td width="40"><input type="text" name="txt_time_req_total" id="txt_time_req_total" size="8" value="<?php  echo $total_hours.".".$total_minutes; ?>" disabled="disabled" /></td>

<!-- value="<!--?php  echo $row['total_time_reqd']; ?" -->
<?php
if($row['total_approved_time'] == '')
{
  $app_time =  $total_hours.".".$total_minutes;
}
else
{
  $app_time = $row['total_approved_time'];
 // $app_time = round($row['total_approved_time'], 2);
}


if($row['total_approved_variance'] == '')
{
  $total_variance =  '';
}
else
{
  $total_variance = $row['total_approved_variance'];
}


?>
<td width="40"><input type="text" name="txt_total_approved_hrs" id="txt_total_approved_hrs" size="5"  value="<?php echo $app_time; ?>" disabled="disabled" /></td>
<td width="40"><input type="text" name="txt_total_variance" id="txt_total_variance" size="5" disabled="disabled" value="<?php echo $total_variance; ?>" /></td>
<td width="180"></td>
</tr>

<?php
if($_SESSION['emp_number'] == $row['emp_id'])
{
?> 
<tr><td colspan="8"><center><input type="button" name="btn_update_time_entry" id="btn_update_time_entry" value="Approve" onclick="update_daily_timesheet();" disabled="disabled"  /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>
<?php
}
else
{
if($row['status'] == 'approved')
{
  
  ?>
<tr><td colspan="8"><center><input type="button" name="btn_update_time_entry" id="btn_update_time_entry" value="Approve" onclick="update_daily_timesheet();" disabled="disabled"  /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>  
<tr><td colspan="8"><b><center>Timesheet has already approved.</center></b></td></tr>
  <?php

}
else
{
?>
<tr><td colspan="8"><center><input type="button" name="btn_update_time_entry" id="btn_update_time_entry" value="Approve" onclick="update_daily_timesheet();"  /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>
<?php
}
}
?>
</table>

	</form>
    
	<?php
}
//// end of status == completed else
}
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//For Role other than Admin
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

else if($_SESSION['user_role'] == 'Manager')
{

?>								
<form action="#" name="frm_daily_approval" method="post">
<?php
$timesheet_id = $_POST['rdb_emp_no'];

$sql = mysql_query("select * from daily_timesheet_entry where timesheet_id='$timesheet_id'");
while($row = mysql_fetch_assoc($sql))
	{
	$date = date('d-M-y', strtotime($row['date']));
	
	?>
	<table width="400" align="right">
	<?php
	echo '<tr>'.'<td>'.'<b>'."Logged In Time : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_logged_in_time" id="txt_logged_in_time" value="'.$row['logged_in_time'].'" disabled="disabled" />'.'</td>'.'</tr>';
	echo '<tr>'.'<td>'.'<b>'."Total Hrs : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_time_till_now" id="txt_time_till_now" value="'.$row['expected_time_hrs'].'" disabled="disabled" />'.'</td>'.'</tr>';
	echo '<tr>'.'<td>'.'<b>'."Timesheet Hrs : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_timesheet_hrs" id="txt_timesheet_hrs" value="'.$row['timesheet_hrs'].'" disabled="disabled" />'.'</td>'.'</tr>';
	?>
	
	
	</table>
	<?php
	$sq_check_login = mysql_query("select emp_no, role from login where emp_no='$row[emp_id]'");
	while($r_chk_login = mysql_fetch_assoc($sq_check_login))
	{
	if($r_chk_login['role'] == 'Department head')
	{
	
	?>
	<table width="950" border="1">
	<input type="text" name="txt_timesheet_id" id="txt_timesheet_id" value="<?php echo $timesheet_id; ?>" style="display:none"  />
	<tr><td><b>Employee ID</b></td><td><input type="text" name="txt_emp_id" id="txt_emp_id" value="<?php echo $row['emp_id']; ?>" disabled="disabled"  /></td>
	<?php
	$dept_name = '';
	$emp_name='';
	$sq = mysql_query("select * from emp where emp_no='$row[emp_id]' and status<>'Disabled'");
	while($r1 = mysql_fetch_assoc($sq))
	{
	   $emp_name = $r1['emp_name'];
	   //$designatn = $r1['designation'];
	   $sq2 = mysql_query("select * from dept where dept_no='$r1[dept_no]'");
	   while($r2 = mysql_fetch_assoc($sq2))
	   {
		 $dept_name = $r2['dept_name'];
	   }
	}
	?>
	<td><b>Employee Name</b></td><td><input type="text" name="txt_emp_name" id="txt_emp_name" disabled="disabled"  value="<?php echo $emp_name; ?>" /></td></tr>
	<tr><td><b>Date</b></td><td colspan="4"><input type="text" name="txt_date" id="txt_date" value="<?php echo $date; ?>" disabled="disabled"  /></td>
	</tr>
    <tr><td><b>Correction Remark </b></td><td colspan="4"><input type="text" name="txt_correction_remark" id="txt_correction_remark" value="<?php echo $row['correction_remark']; ?>" title="<?php echo $row['correction_remark']; ?>" disabled="disabled" size="100"  /></td>
	</tr>
	<tr style="display:none"><td><b>Department</b></td><td colspan="4"><input type="text" name="txt_dept" id="txt_dept" disabled="disabled" value="<?php echo $dept_name; ?>" /></td></tr>
	<tr><td colspan="4"><b><center>Time Entries</center></b></td></tr>
									  </table>
	<table width="950" border="1">
	<tr><td width="38"><b>Sr.No</b></td><td width="92"><b><center>Client</center></b></td><td width="72"><b><center>Department</center></b></td><td width="82"><b><center>Task</center></b></td><td width="107"><b><center>Process</center></b></td><td width="65"><b><center>Year</center></b></td><td width="65"><b><center>Period</center></b></td><td width="65"><b><center>Actual Time (Hrs.Min)</center></b></td><td width="65"><b><center>Approved Hrs (Hrs.Min)</center></b></td><td width="65"><b><center>Variance (Hrs.Min)</center></b></td><td><b><center>Completed Remark</center></b></td><td><b><center>Approved Remark</center></b></td></tr>
	<input type="text" name="table_name" id="table_name" value="dataTable_for_other_approve" style="display:none" />
	</table>
	<table width="950" id="dataTable_for_other_approve" border="1">
	<?php
	$tot_min = 0;
	$tot_hr = 0;
	$increvar = 1;
	$s = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$timesheet_id' order by timesheet_line_no");
	$client_name = "";
	$task_name = ''; 
	$dept_name='';
	$i = 0;
	$tot_comp_time = 0;
	$total_minutes = 0;
	$total_hours = 0;
	$counter = 1;
	
	
	while($m = mysql_fetch_assoc($s))
	{
	
	$timediff = get_time_ago($m['start_time'], $m['end_time']);
	$to_show_start_time = date('h:i a', $m['start_time']);
	$to_show_end_time = date('h:i a', $m['end_time']);
	
	if($timediff < 60)
	{
	 
	 $tot_min = $tot_min + intval($timediff);
	 $total_minutes = $total_minutes + intval($timediff);
	 $timediff = "0.".intval($timediff);
	}
	else
	{
	//$timediff = $timediff / 60;
	//$timediff = intval($timediff)." Hours";
	  $timediffhr = $timediff / 60;
	  $tot_hr =  $tot_hr + intval($timediffhr);
	  $timediff = intval($timediffhr); 
	  $timediffmin = intval($timediffhr);
	  $t = $timediffhr - $timediffmin;
	  $t = $t * 60;
	  $t = intval($t);
	   $total_hours = $total_hours + $timediff;
	  if($t != 0)
	  {
		$timediff = $timediff.".".$t;
		$total_minutes = $total_minutes + $t;
	  }
	  
	 
	}
	//echo $timediff;
	
	//$tot_comp_time = $tot_comp_time + $timediff;
	//echo  $tot_comp_time;
	
	$sq6 = mysql_query("select * from  customer_master where cust_code='$m[client_id]'");
	while($r6 = mysql_fetch_assoc($sq6))
	{
	$client_name = $r6['cust_name'];
	}
	
	$sq5 = mysql_query("select * from dept where dept_no='$m[dept_id]'");
	while($r5 = mysql_fetch_assoc($sq5))
	{
	  $dept_name = $r5['dept_name'];
	}
	
	
	$sq4 = mysql_query("select * from tasks where task_id='$m[task_id]'");
	while($r4 = mysql_fetch_assoc($sq4))
	{
	  $task_name = $r4['task_name'];
	}
	
	$process_name = '';
	$sq_process = mysql_query("select * from process where process_id='$m[process_id]'");
	while($r_process = mysql_fetch_assoc($sq_process))
	{
	  $process_name = $r_process['process_name'];
	}
	
	$date = date('Y-m-d'); 
	
	if($m['approved_time'] == '')
	{
	  $apptime = $timediff;
	}
	else
	{
	  $apptime = $m['approved_time'];
	}
	
	
	if($m['app_variance'] == '')
	{
	  $appvar = 0;
	}
	else
	{
	  $appvar = $m['app_variance'];
	}
	//$m['elapsed_time'] = date('h:i a', $m['elapsed_time']);
	
	
	echo '<tr>'.'<td width="30">'.'<input type="text" name="txt_sir_no'.$i.'" id="txt_sir_no'.$i.'" size="1" onkeyup="checkforduplicate()" value="'.$m['timesheet_line_no'].'" disabled="disabled" />'.'</td>'.
	'<td width="100">'.'<input type="text" name="txt_project_name'.$i.'" id="txt_project_name'.$i.'" value="'.$m['client_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_project" id="txt_project" value="'.$client_name.'" disabled="disabled" title="'.$client_name.'" size="10" />'.'</td>'.
	'<td width="60">'.'<input type="text" name="txt_dept_name'.$i.'" id="txt_dept_name'.$i.'" value="'.$m['dept_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_dept" id="txt_dept" value="'.$dept_name.'" disabled="disabled" title="'.$dept_name.'" size="8" />'.
	'</td>'.'<td width="60">'.'<input type="text" name="txt_task_name'.$i.'" id="txt_task_name'.$i.'" value="'.$m['task_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_task" id="txt_task" value="'.$task_name.'" disabled="disabled" title="'.$task_name.'" size="10" />'.'</td>'.
	'<td width="80">'.'<input type="text" name="txt_process_name'.$i.'" id="txt_process_name'.$i.'" value="'.$m['process_id'].'"  disabled="disabled" style="display:none" />'.'<input type="text" name="txt_process'.$i.'" id="txt_process'.$i.'" value="'.$process_name.'" title="'.$process_name.'"  disabled="disabled" size="15" />'.'</td>'.
	'<td width="70">'.'<input type="text" name="txt_year'.$i.'" id="txt_year'.$i.'" size="5" value="'.$m['year'].'"  title="'.$m['year'].'" disabled="disabled"  />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_period'.$i.'" id="txt_period'.$i.'" size="5" value="'.$m['period'].'" title="'.$m['period'].'" disabled="disabled"/>'.'</td>'.'<td width="70">'.'<input type="text" name="txt_time_req'.$i.'" id="txt_time_req'.$i.'" size="5" title="'.$to_show_start_time.'-'.$to_show_end_time.'" value="'.$timediff.'" disabled="disabled" />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_approved_hrs'.$i.'" id="txt_approved_hrs'.$i.'" size="5" onkeyup="calcvariance1();" maxlength="5"  value="'.$apptime.'"  />'.'</td>'.
	'<td width="70">'.'<input type="text" name="txt_variance'.$i.'" id="txt_variance'.$i.'" size="5"  onkeyup="calc_approved_hrs();" disabled="disabled" value="'.$appvar.'" />'.'</td>'.
	'<td width="80">'.'<input type="text" name="txt_remark'.$i.'" id="txt_remark'.$i.'" size="10" value="'.$m['remark'].'" onkeyup="calc_approved_hrs();" title="'.$m['remark'].'" disabled="disabled" />'.'</td>'.'<td width="80">'.'<input type="text" name="txt_app_remark'.$i.'" id="txt_app_remark'.$i.'" size="10" value="'.$m['approved_remark'].'" title="'.$m['approved_remark'].'" />'.'</td>'.'</tr>';
	
	
	?>
	
	<?php
	$i = $i + 1;
	$increvar = $increvar + 1;
	$process_name = '';
	$counter = $counter + 1;
	}
	
	?>
	
	</table>
	<table width="950" border="1">
	<?php
	//$tot_min = round($tot_min);
	//$tot_hr = round($tot_hr);
	//$tot_comp_time = round($tot_comp_time, 2);
	if($total_minutes > 60)
	{
	  $hr = $total_minutes/60;
	  $total_hours = $total_hours + intval($hr);
	  //$total_minutes = $total_minutes - 60;
	  $total_minutes = $total_minutes - (intval($hr) * 60);
	
	}
	
	$total_minutes = substr($total_minutes, 0, 2);
	
	if(strlen($total_minutes) == 1)
	{
	  $total_minutes = '0'.$total_minutes;
	}
	
	?>
	<tr><td width="500"></td>
	<td width="60"><b><center>Total</center></b></td><td width="40"><input type="text" name="txt_time_req_total" id="txt_time_req_total" size="5" value="<?php  echo $total_hours.".".$total_minutes; ?>" disabled="disabled" /></td>
	
	<!-- value="<!--?php  echo $row['total_time_reqd']; ?" -->
	<?php
	if($row['total_approved_time'] == '')
	{
	  $app_time = $total_hours.".".$total_minutes;
	}
	else
	{
	  $app_time = $row['total_approved_time'];
	  //$app_time = round($row['total_approved_time'], 2);
	}
	
	if($row['total_approved_variance'] == '')
	{
	  $total_variance =  '';
	}
	else
	{
	  $total_variance = $row['total_approved_variance'];
	}
	
	
	
	?>
	<td width="40"><input type="text" name="txt_total_approved_hrs" id="txt_total_approved_hrs" size="5" value="<?php  echo $app_time; ?>" disabled="disabled" /></td>
	<td width="40"><input type="text" name="txt_total_variance" id="txt_total_variance" size="5"  value="<?php echo $total_variance; ?>" disabled="disabled" /></td>
	
	
	<td width="180"></td>
	</tr>
	
	<?php
	if($_SESSION['emp_number'] == $row['emp_id'])
	{
	?> 
	<tr><td colspan="8"><center><input type="button" name="btn_update_time_entry" id="btn_update_time_entry" value="Approve" onclick="update_daily_timesheet();" disabled="disabled" /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>
	<?php
	}
	else
	{
	if($row['status'] == 'approved')
	{
	  
	  ?>
	<tr><td colspan="8"><center><input type="button" name="btn_update_time_entry" id="btn_update_time_entry" value="Approve" onclick="update_daily_timesheet();" disabled="disabled"  /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>  
	<tr><td colspan="8"><b><center>Timesheet has already approved.</center></b></td></tr>
	  <?php
	
	}
	else
	{
	?>
	<tr><td colspan="8"><center><input type="button" name="btn_update_time_entry" id="btn_update_time_entry" value="Approve" onclick="update_daily_timesheet();"  /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>
	<?php
	}
	}
	?>
	</table>
	<?php
	
	}
	else
	{
	//
	//
	//
	?>
	<table width="950" border="1" >
	<input type="text" name="txt_timesheet_id" id="txt_timesheet_id" value="<?php echo $timesheet_id; ?>" style="display:none"  />
	<tr><td><b>Employee ID</b></td><td><input type="text" name="txt_emp_id" id="txt_emp_id" value="<?php echo $row['emp_id']; ?>" disabled="disabled"  /></td>
	<?php
	$dept_name = '';
	$emp_name='';
	$sq = mysql_query("select * from emp where emp_no='$row[emp_id]' and status<>'Disabled'");
	while($r1 = mysql_fetch_assoc($sq))
	{
	   $emp_name = $r1['emp_name'];
	   //$designatn = $r1['designation'];
	   $sq2 = mysql_query("select * from dept where dept_no='$r1[dept_no]'");
	   while($r2 = mysql_fetch_assoc($sq2))
	   {
		 $dept_name = $r2['dept_name'];
	   }
	}
	?>
	<td><b>Employee Name</b></td><td><input type="text" name="txt_emp_name" id="txt_emp_name" disabled="disabled"  value="<?php echo $emp_name; ?>" /></td></tr>
	<tr><td><b>Date</b></td><td colspan="4"><input type="text" name="txt_date" id="txt_date" value="<?php echo $date; ?>" disabled="disabled"  /></td>
	</tr>
   <tr><td><b>Correction Remark </b></td><td colspan="4"><input type="text" name="txt_correction_remark" id="txt_correction_remark" value="<?php echo $row['correction_remark']; ?>" title="<?php echo $row['correction_remark']; ?>" disabled="disabled" size="100"  /></td>
	</tr>
	<tr style="display:none"><td><b>Department</b></td><td colspan="4"><input type="text" name="txt_dept" id="txt_dept" disabled="disabled" value="<?php echo $dept_name; ?>" /></td></tr>
	<tr><td colspan="4"><b><center>Time Entries</center></b></td></tr>
									  </table>
	<table width="950" border="1">
	<tr><td width="38"><b>Sr.No</b></td><td width="78"><b><center>Client</center></b></td><td><b><center>Department</center></b></td><td width="70"><b><center>Task</center></b></td><td width="72"><b><center>Process</center></b></td><td width="52"><b><center>Year</center></b></td><td width="52"><b><center>Period</center></b></td><td width="55"><b><center>Actual Time (Hrs.Min)</center></b></td><td width="52"><b><center>Appr. Hrs (Hrs.Min)</center></b></td><td width="55"><b><center>Auth. Hrs (Hrs.Min)</center></b></td><td width="55"><b><center>Auth. Variance (Hrs.Min)</center></b></td><td width="75"><b><center>Completed Remark</center></b></td><td><b><center>Appr. Remark</center></b></td><td><b><center>Auth. Remark</center></b></td></tr>
	</table>
	<table width="950" id="dataTable_for_admin_auth" border="1">
	<?php
	/*if($_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Team Lead')
	{*/
	$tot_min = 0;
	$tot_hr = 0;
	$increvar = 1;
	$s = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$timesheet_id' order by timesheet_line_no");
	$client_name = "";
	$task_name = ''; 
	$dept_name = '';
	$i = 0;
	$total_minutes = 0;
	$total_hours = 0;
	$counter = 1;
	
	
	
	while($m = mysql_fetch_assoc($s))
	{
	
	$timediff = get_time_ago($m['start_time'], $m['end_time']);
	$to_show_start_time = date('h:i a', $m['start_time']);
	$to_show_end_time = date('h:i a', $m['end_time']);
	
	if($timediff < 60)
	{
	 $tot_min = $tot_min + intval($timediff);
	 $total_minutes = $total_minutes + intval($timediff);
	 $timediff = "0.".intval($timediff);
	}
	else
	{
	//$timediff = $timediff / 60;
	//$timediff = intval($timediff)." Hours";
	  $timediffhr = $timediff / 60;
	  $tot_hr =  $tot_hr + intval($timediffhr);
	  $timediff = intval($timediffhr); 
	  $timediffmin = intval($timediffhr);
	  $t = $timediffhr - $timediffmin;
	  $t = $t * 60;
	  $t = intval($t);
	   $total_hours = $total_hours + $timediff;
	  if($t != 0)
	  {
		$timediff = $timediff.".".$t;
		$total_minutes = $total_minutes + $t;
	  }
	}
	
	
	$sq6 = mysql_query("select * from  customer_master where cust_code='$m[client_id]'");
	while($r6 = mysql_fetch_assoc($sq6))
	{
	$client_name = $r6['cust_name'];
	}
	
	$sq5 = mysql_query("select * from dept where dept_no='$m[dept_id]'");
	while($r5 = mysql_fetch_assoc($sq5))
	{
	  $dept_name = $r5['dept_name'];
	}
	
	
	$sq4 = mysql_query("select * from tasks where task_id='$m[task_id]'");
	while($r4 = mysql_fetch_assoc($sq4))
	{
	  $task_name = $r4['task_name'];
	}
	
	$process_name = '';
	$sq_process = mysql_query("select * from process where process_id='$m[process_id]'");
	while($r_process = mysql_fetch_assoc($sq_process))
	{
	  $process_name = $r_process['process_name'];
	}
	$date = date('Y-m-d'); 
	
	if($m['authorized_time'] == '')
	{
	  $authtime = $timediff;
	}
	else
	{
	  $authtime = $m['authorized_time'];
	}
	
	
	if($m['auth_variance'] == '')
	{
	  $authvar = 0;
	}
	else
	{
	  $authvar = $m['auth_variance'];
	}
	
	//$m['elapsed_time'] = date('h:i a', $m['elapsed_time']);
	
	
	echo '<tr>'.'<td width="30">'.'<input type="text" name="txt_sir_no'.$i.'" id="txt_sir_no'.$i.'" size="1" onkeyup="checkforduplicate()" value="'.$m['timesheet_line_no'].'" disabled="disabled" />'.'</td>'.
	'<td width="100">'.'<input type="text" name="txt_project_name'.$i.'" id="txt_project_name'.$i.'" value="'.$m['client_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_project" id="txt_project" value="'.$client_name.'" disabled="disabled" title="'.$client_name.'" size="8" />'.'</td>'.
	'<td width="60">'.'<input type="text" name="txt_dept_name'.$i.'" id="txt_dept_name'.$i.'" value="'.$m['dept_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_dept" id="txt_dept" value="'.$dept_name.'" disabled="disabled" title="'.$dept_name.'" size="8" />'.
	'</td>'.'<td width="60">'.'<input type="text" name="txt_task_name'.$i.'" id="txt_task_name'.$i.'" value="'.$m['task_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_task" id="txt_task" value="'.$task_name.'" disabled="disabled" title="'.$task_name.'" size="8" />'.'</td>'.
	'<td width="80">'.'<input type="text" name="txt_process_name'.$i.'" id="txt_process_name'.$i.'" value="'.$m['process_id'].'"  disabled="disabled" style="display:none" />'.'<input type="text" name="txt_process'.$i.'" id="txt_process'.$i.'" value="'.$process_name.'" title="'.$process_name.'"  disabled="disabled" size="8" />'.'</td>'.
	'<td width="70">'.'<input type="text" name="txt_year'.$i.'" id="txt_year'.$i.'" size="3" value="'.$m['year'].'"  title="'.$m['year'].'" disabled="disabled"  />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_period'.$i.'" id="txt_period'.$i.'" size="3" value="'.$m['period'].'"  title="'.$m['period'].'" disabled="disabled"  />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_time_req'.$i.'" id="txt_time_req'.$i.'" size="3" value="'.$timediff.'" disabled="disabled" title="'.$to_show_start_time.'-'.$to_show_end_time.'" />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_approved_hrs'.$i.'" id="txt_approved_hrs'.$i.'" size="3" onkeyup="calcvariance();" maxlength="5" disabled="disabled" value="'.$m['approved_time'].'"  />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_auth_hrs'.$i.'" id="txt_auth_hrs'.$i.'" size="3" onkeyup="calauthcvariance();" maxlength="5"  value="'.$authtime.'"  />'.'</td>'.
	'<td width="70">'.'<input type="text" name="txt_auth_variance'.$i.'" id="txt_auth_variance'.$i.'" size="5"  onkeyup="calc_approved_hrs();" disabled="disabled"  value="'.$authvar.'" />'.'</td>'.'<td width="80">'.'<input type="text" name="txt_remark'.$i.'" id="txt_remark'.$i.'" size="8" value="'.$m['remark'].'"  title="'.$m['remark'].'" disabled="disabled" />'.'</td>'.
	'<td width="80">'.'<input type="text" name="txt_app_remark'.$i.'" id="txt_app_remark'.$i.'" size="8" value="'.$m['approved_remark'].'"  title="'.$m['approved_remark'].'" disabled="disabled" />'.'</td>'.
	'<td width="80">'.'<input type="text" name="txt_remark'.$i.'" id="txt_remark'.$i.'" size="8" value="'.$m['authorized_remark'].'" title="'.$m['authorized_remark'].'"  />'.'</td>'.'</tr>';
	?>
	
	<?php
	$i = $i + 1;
	$counter = $counter + 1;
	$increvar = $increvar + 1;
	$process_name = '';
	}
	
	?>
	
	</table>
	<table width="950" border="1">
	<?php
	//$tot_min = round($tot_min);
	//$tot_hr = round($tot_hr);
	//$tot_comp_time = round($tot_comp_time, 2);
	if($total_minutes > 60)
	{
	  $hr = $total_minutes/60;
	  $total_hours = $total_hours + intval($hr);
	  $total_minutes = $total_minutes - (intval($hr) * 60);
	}
	$total_minutes = substr($total_minutes, 0, 2);
	
	?>
	<tr><td width="410"></td>
	<td width="60"><b><center>Total</center></b></td><td width="50"><input type="text" name="txt_time_req_total" id="txt_time_req_total" size="3" value="<?php  echo  $total_hours.".".$total_minutes; ?>" disabled="disabled" /></td>
	
	<!-- value="<!--?php  echo $row['total_time_reqd']; ?" -->
	<td width="50"><input type="text" name="txt_total_approved_hrs" id="txt_total_approved_hrs" size="3" value="<?php  echo $row['total_approved_time']; ?>"  disabled="disabled" /></td>
	
	
	
	<?php
	if($row['total_authorized_time'] == '')
	{
	  $auth_time =  $total_hours.".".$total_minutes;
	}
	else
	{
	  $auth_time = $row['total_authorized_time'];
	  //$auth_time = round($row['total_authorized_time'], 2);
	}
	
	
	
	if($row['total_auth_variance'] == '')
	{
	  $total_variance =  '';
	}
	else
	{
	  $total_variance = $row['total_auth_variance'];
	}
	
	
	?>
	<td width="55"><input type="text" name="txt_total_authorized_hrs" id="txt_total_authorized_hrs" size="3" value="<?php echo $auth_time; ?>"  disabled="disabled" /></td>
	<td width="50"><input type="text" name="txt_total_variance" id="txt_total_variance" size="3" value="<?php echo $total_variance; ?>"  disabled="disabled" /></td>
	
	<td width="245"></td>
	</tr>
	 
	<?php
	if($_SESSION['emp_number'] == $row['emp_id'])
	{
	?> 
	<tr><td colspan="8"><center><input type="button" name="btn_authorise_time_entry" id="btn_authorise_time_entry" value="Authorize" onclick="authorise_daily_timesheet();" disabled="disabled"  /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>
	<?php
	}
	else if($row['status'] == 'authorized')
	{
	 
	  ?>
	  <tr><td colspan="8"><center><input type="button" name="btn_authorise_time_entry" id="btn_authorise_time_entry" value="Authorize" onclick="authorise_daily_timesheet();" disabled="disabled" /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>
	  <tr><td colspan="8"><b><center>Timesheet has already Authorised.</center></b></td></tr>
	  
	  <?php
	}
	
	else if($row['status'] == 'approved')
	{
	?>
	  <tr><td colspan="8"><center><input type="button" name="btn_authorise_time_entry" id="btn_authorise_time_entry" value="Authorize" onclick="authorise_daily_timesheet();" /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>
	
	
	<?php
	}
?>
</table>
<?php	
	//
	//
	//
	}
/////////////////////////////////////////////////////////
	}
	}
	?>
	</form>
	<?php
}

////////////////////////////////////////////////////////////////For Department Head //////////////////////////////////////////
else if($_SESSION['user_role'] == 'Department head')
{
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//For Role other than Admin
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
?>								
<form action="#" name="frm_daily_approval" method="post">
<?php
$timesheet_id = $_POST['rdb_emp_no'];

$sql = mysql_query("select * from daily_timesheet_entry where timesheet_id='$timesheet_id'");
while($row = mysql_fetch_assoc($sql))
{
$date = date('d-M-y', strtotime($row['date']));

?>
<table width="400" align="right">
<?php
echo '<tr>'.'<td>'.'<b>'."Logged In Time : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_logged_in_time" id="txt_logged_in_time" value="'.$row['logged_in_time'].'" disabled="disabled" />'.'</td>'.'</tr>';
echo '<tr>'.'<td>'.'<b>'."Total Hrs : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_time_till_now" id="txt_time_till_now" value="'.$row['expected_time_hrs'].'" disabled="disabled" />'.'</td>'.'</tr>';
echo '<tr>'.'<td>'.'<b>'."Timesheet Hrs : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_timesheet_hrs" id="txt_timesheet_hrs" value="'.$row['timesheet_hrs'].'" disabled="disabled" />'.'</td>'.'</tr>';
?>


</table>
<table width="950" border="1">
<input type="text" name="txt_timesheet_id" id="txt_timesheet_id" value="<?php echo $timesheet_id; ?>" style="display:none"  />
<tr><td><b>Employee ID</b></td><td><input type="text" name="txt_emp_id" id="txt_emp_id" value="<?php echo $row['emp_id']; ?>" disabled="disabled"  /></td>
<?php
$dept_name = '';
$emp_name='';
$sq = mysql_query("select * from emp where emp_no='$row[emp_id]' and status<>'Disabled'");
while($r1 = mysql_fetch_assoc($sq))
{
   $emp_name = $r1['emp_name'];
   //$designatn = $r1['designation'];
   $sq2 = mysql_query("select * from dept where dept_no='$r1[dept_no]'");
   while($r2 = mysql_fetch_assoc($sq2))
   {
     $dept_name = $r2['dept_name'];
   }
}
?>
<td><b>Employee Name</b></td><td><input type="text" name="txt_emp_name" id="txt_emp_name" disabled="disabled"  value="<?php echo $emp_name; ?>" /></td></tr>
<tr><td><b>Date</b></td><td colspan="4"><input type="text" name="txt_date" id="txt_date" value="<?php echo $date; ?>" disabled="disabled"  /></td>
</tr>
<tr><td><b>Correction Remark </b></td><td colspan="4"><input type="text" name="txt_correction_remark" id="txt_correction_remark" value="<?php echo $row['correction_remark']; ?>" title="<?php echo $row['correction_remark']; ?>" disabled="disabled" size="100"  /></td>
	</tr>
<tr style="display:none"><td><b>Department</b></td><td colspan="4"><input type="text" name="txt_dept" id="txt_dept" disabled="disabled" value="<?php echo $dept_name; ?>" /></td></tr>
<tr><td colspan="4"><b><center>Time Entries</center></b></td></tr>
								  </table>
<table width="950" border="1">
<tr><td width="38"><b>Sr.No</b></td><td width="92"><b><center>Client</center></b></td><td width="72"><b><center>Department</center></b></td><td width="82"><b><center>Task</center></b></td><td width="107"><b><center>Process</center></b></td><td width="65"><b><center>Year</center></b></td><td width="65"><b><center>Period</center></b></td><td width="65"><b><center>Actual Time (Hrs.Min)</center></b></td><td width="65"><b><center>Approved Hrs (Hrs.Min)</center></b></td><td width="65"><b><center>Variance (Hrs.Min)</center></b></td><td><b><center>Completed Remark</center></b></td><td><b><center>Approved Remark</center></b></td></tr>
<input type="text" name="table_name" id="table_name" value="dataTable_for_other_approve" style="display:none" />
</table>
<table width="950" id="dataTable_for_other_approve" border="1">
<?php
/*if($_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Team Lead')
{*/
$tot_min = 0;
$tot_hr = 0;
$increvar = 1;
$s = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$timesheet_id' order by timesheet_line_no");
$client_name = "";
$task_name = ''; 
$dept_name='';
$i = 0;
$tot_comp_time = 0;
$total_minutes = 0;
$total_hours = 0;
$counter = 1;


while($m = mysql_fetch_assoc($s))
{

$timediff = get_time_ago($m['start_time'], $m['end_time']);

$to_show_start_time = date('h:i a', $m['start_time']);
$to_show_end_time = date('h:i a', $m['end_time']);

if($timediff < 60)
{
 
 $tot_min = $tot_min + intval($timediff);
 $total_minutes = $total_minutes + intval($timediff);
 $timediff = "0.".intval($timediff);
}
else
{
//$timediff = $timediff / 60;
//$timediff = intval($timediff)." Hours";
  $timediffhr = $timediff / 60;
  $tot_hr =  $tot_hr + intval($timediffhr);
  $timediff = intval($timediffhr); 
  $timediffmin = intval($timediffhr);
  $t = $timediffhr - $timediffmin;
  $t = $t * 60;
  $t = intval($t);
   $total_hours = $total_hours + $timediff;
  if($t != 0)
  {
    $timediff = $timediff.".".$t;
	$total_minutes = $total_minutes + $t;
  }
  
 
}
//echo $timediff;

//$tot_comp_time = $tot_comp_time + $timediff;
//echo  $tot_comp_time;

$sq6 = mysql_query("select * from  customer_master where cust_code='$m[client_id]'");
while($r6 = mysql_fetch_assoc($sq6))
{
$client_name = $r6['cust_name'];
}

$sq5 = mysql_query("select * from dept where dept_no='$m[dept_id]'");
while($r5 = mysql_fetch_assoc($sq5))
{
  $dept_name = $r5['dept_name'];
}


$sq4 = mysql_query("select * from tasks where task_id='$m[task_id]'");
while($r4 = mysql_fetch_assoc($sq4))
{
  $task_name = $r4['task_name'];
}

$process_name = '';
$sq_process = mysql_query("select * from process where process_id='$m[process_id]'");
while($r_process = mysql_fetch_assoc($sq_process))
{
  $process_name = $r_process['process_name'];
}

$date = date('Y-m-d'); 

if($m['approved_time'] == '')
{
  $apptime = $timediff;
}
else
{
  $apptime = $m['approved_time'];
}


if($m['app_variance'] == '')
{
  $appvar = 0;
}
else
{
  $appvar = $m['app_variance'];
}
//$m['elapsed_time'] = date('h:i a', $m['elapsed_time']);


echo '<tr>'.'<td width="30">'.'<input type="text" name="txt_sir_no'.$i.'" id="txt_sir_no'.$i.'" size="1" onkeyup="checkforduplicate()" value="'.$m['timesheet_line_no'].'" disabled="disabled" />'.'</td>'.
'<td width="100">'.'<input type="text" name="txt_project_name'.$i.'" id="txt_project_name'.$i.'" value="'.$m['client_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_project" id="txt_project" value="'.$client_name.'" disabled="disabled" title="'.$client_name.'" size="10" />'.'</td>'.
'<td width="60">'.'<input type="text" name="txt_dept_name'.$i.'" id="txt_dept_name'.$i.'" value="'.$m['dept_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_dept" id="txt_dept" value="'.$dept_name.'" disabled="disabled" title="'.$dept_name.'" size="8" />'.
'</td>'.'<td width="60">'.'<input type="text" name="txt_task_name'.$i.'" id="txt_task_name'.$i.'" value="'.$m['task_id'].'" disabled="disabled" style="display:none" />'.'<input type="text" name="txt_task" id="txt_task" value="'.$task_name.'" disabled="disabled" title="'.$task_name.'" size="10" />'.'</td>'.
'<td width="80">'.'<input type="text" name="txt_process_name'.$i.'" id="txt_process_name'.$i.'" value="'.$m['process_id'].'"  disabled="disabled" style="display:none" />'.'<input type="text" name="txt_process'.$i.'" id="txt_process'.$i.'" value="'.$process_name.'" title="'.$process_name.'"  disabled="disabled" size="15" />'.'</td>'.
'<td width="70">'.'<input type="text" name="txt_year'.$i.'" id="txt_year'.$i.'" size="5" value="'.$m['year'].'"  title="'.$m['year'].'" disabled="disabled"  />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_period'.$i.'" id="txt_period'.$i.'" size="5" value="'.$m['period'].'" title="'.$m['period'].'" disabled="disabled"/>'.'</td>'.'<td width="70">'.'<input type="text" name="txt_time_req'.$i.'" id="txt_time_req'.$i.'" size="5" value="'.$timediff.'" disabled="disabled" title="'.$to_show_start_time.'-'.$to_show_end_time.'" />'.'</td>'.'<td width="70">'.'<input type="text" name="txt_approved_hrs'.$i.'" id="txt_approved_hrs'.$i.'" size="5" onkeyup="calcvariance1();" maxlength="5"  value="'.$apptime.'"  />'.'</td>'.
'<td width="70">'.'<input type="text" name="txt_variance'.$i.'" id="txt_variance'.$i.'" size="5"  onkeyup="calc_approved_hrs();" disabled="disabled" value="'.$appvar.'" />'.'</td>'.
'<td width="80">'.'<input type="text" name="txt_remark'.$i.'" id="txt_remark'.$i.'" size="10" value="'.$m['remark'].'" onkeyup="calc_approved_hrs();" title="'.$m['remark'].'" disabled="disabled" />'.'</td>'.'<td width="80">'.'<input type="text" name="txt_app_remark'.$i.'" id="txt_app_remark'.$i.'" size="10" value="'.$m['approved_remark'].'" title="'.$m['approved_remark'].'" />'.'</td>'.'</tr>';


?>

<?php
$i = $i + 1;
$increvar = $increvar + 1;
$process_name = '';
$counter = $counter + 1;
}

?>

</table>
<table width="950" border="1">
<?php
//$tot_min = round($tot_min);
//$tot_hr = round($tot_hr);
//$tot_comp_time = round($tot_comp_time, 2);
if($total_minutes > 60)
{
  $hr = $total_minutes/60;
  $total_hours = $total_hours + intval($hr);
  //$total_minutes = $total_minutes - 60;
  $total_minutes = $total_minutes - (intval($hr) * 60);

}

$total_minutes = substr($total_minutes, 0, 2);

if(strlen($total_minutes) == 1)
{
  $total_minutes = '0'.$total_minutes;
}

?>
<tr><td width="500"></td>
<td width="60"><b><center>Total</center></b></td><td width="40"><input type="text" name="txt_time_req_total" id="txt_time_req_total" size="5" value="<?php  echo $total_hours.".".$total_minutes; ?>" disabled="disabled" /></td>

<!-- value="<!--?php  echo $row['total_time_reqd']; ?" -->
<?php
if($row['total_approved_time'] == '')
{
  $app_time = $total_hours.".".$total_minutes;
}
else
{
  $app_time = $row['total_approved_time'];
  //$app_time = round($row['total_approved_time'], 2);
}

if($row['total_approved_variance'] == '')
{
  $total_variance =  '';
}
else
{
  $total_variance = $row['total_approved_variance'];
}



?>
<td width="40"><input type="text" name="txt_total_approved_hrs" id="txt_total_approved_hrs" size="5" value="<?php  echo $app_time; ?>" disabled="disabled" /></td>
<td width="40"><input type="text" name="txt_total_variance" id="txt_total_variance" size="5"  value="<?php echo $total_variance; ?>" disabled="disabled" /></td>


<td width="180"></td>
</tr>

<?php
if($_SESSION['emp_number'] == $row['emp_id'])
{
?> 
<tr><td colspan="8"><center><input type="button" name="btn_update_time_entry" id="btn_update_time_entry" value="Approve" onclick="update_daily_timesheet();" disabled="disabled" /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>
<?php
}
else
{
if($row['status'] == 'approved')
{
  
  ?>
<tr><td colspan="8"><center><input type="button" name="btn_update_time_entry" id="btn_update_time_entry" value="Approve" onclick="update_daily_timesheet();" disabled="disabled"  /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>  
<tr><td colspan="8"><b><center>Timesheet has already approved.</center></b></td></tr>
  <?php

}
else
{
?>
<tr><td colspan="8"><center><input type="button" name="btn_update_time_entry" id="btn_update_time_entry" value="Approve" onclick="update_daily_timesheet();"  /><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>
<?php
}
}
?>
</table>

</form>
<?php
}
}
?>




<center><b><div id="error"></div></b></center>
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
