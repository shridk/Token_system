<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" />

	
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
<script type="text/javascript">
function validate()
{

var empno = '';
var table = document.getElementById('tblDisplay');
var rowCount = table.rows.length;
   if(rowCount == 1)
   {
     alert("No such Records Found");
	 return false;
   }
  for (var i=0; i < document.dashboard.rdb_emp_no.length; i++)
   {
   if (document.dashboard.rdb_emp_no[i].checked)
      {
        empno = document.dashboard.rdb_emp_no[i].value;
      }
   }
    
   if(empno == '')
   {
     alert("Select Radio Button");
	 return false;
   }

}


function emplist()
{
var str = ''
for (var i=0; i < document.dashboard.rdb_emp_no.length; i++)
  		 {
   			if (document.dashboard.rdb_emp_no[i].checked)
     		 {
       			 str = document.dashboard.rdb_emp_no[i].value;
     		 }
   		}

if(str == '')
{
  alert("Select Radio Button");
  return;
}
var myTable = document.getElementById("tblDisplay");
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML="";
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
var myTable = document.getElementById('tblDisplay');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","daily_timesheet_approval.php?id="+str,true);
xmlhttp.send();
}




function datewisedashboard()
{
var str = document.getElementById("cmb_from_date").value;
var str1 = document.getElementById("cmb_to_date").value;
var str2 = document.getElementById("cmb_dept").value;

var from_date = document.getElementById("cmb_from_date").value;
var to_date = document.getElementById("cmb_to_date").value;


      var fromdate = from_date.split('-');
        from_date = new Date();
        from_date.setFullYear(fromdate[2],fromdate[1]-1,fromdate[0]);
        var todate = to_date.split('-');
        to_date = new Date();
        to_date.setFullYear(todate[2],todate[1]-1,todate[0]);
        if (from_date > to_date ) 
        {
            alert("Invalid Date Range!\nStart Date cannot be after End Date!");
            return false;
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
//var myTable = document.getElementById('tblDisplay');
//var tBody = myTable.getElementsByTagName('div')[0];
//tBody.innerHTML = xmlhttp.responseText;
var myTable = document.getElementById('test');
myTable.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","datewisedashboard.php?id="+str+"&id1="+str1+"&id2="+str2,true);
xmlhttp.send();

}




function deptwisedashboard()
{
var str = document.getElementById("cmb_from_date").value;
var str1 = document.getElementById("cmb_to_date").value;

var from_date = document.getElementById("cmb_from_date").value;
var to_date = document.getElementById("cmb_to_date").value;

    if (Date.parse(from_date) > Date.parse(to_date))
{
	alert("Please check date range!\nFrom Date cannot be greater than To Date!");
	return false;
}
		
if (window.XMLHttpRequest)
{// code for IE7+, Firefox, Chrome, Opera, Safari
xmlhttp=new XMLHttpRequest();
}
else
{// code for IE6, IE5
xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
}
//xmlhttp.open("GET","emp_date_wise_approve_dashboard.php?id="+str+"&id1="+str1+"&id2="+str2+"&id3="+str3, true);
xmlhttp.open("GET","filter_wise_self_timesheet_dashboard.php?id="+str+"&id1="+str1, true);

xmlhttp.onreadystatechange=function()
{
if (xmlhttp.readyState==4 && xmlhttp.status==200)
{
//var myTable = document.getElementById('tblDisplay');
//var tBody = myTable.getElementsByTagName('div')[0];
//tBody.innerHTML = xmlhttp.responseText;
var myTable = document.getElementById('mydiv');
myTable.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.send('');

}

</script>
</head>
<body onLoad="deptwisedashboard();">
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
                                        <h2 class="art-postheader"><center>Timesheet Approval</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								<form name="dashboard" action="self_timesheet_details.php" method="post" onsubmit="return validate();">	
<table width="750">
<tr>
<?php
$date1 = date('Y-m-d');
$date2 = date('d-M-y', strtotime($date1));
?>

<td><center><b>From Date</b> <select name="cmb_from_date" id="cmb_from_date" style="width:150px" onchange="deptwisedashboard();">
<?php
echo "<option value='$date1' selected='selected'>$date2</option>";
$s = mysql_query("select distinct date from daily_timesheet_entry  where emp_id='$_SESSION[emp_number]' order by date desc");
while($m = mysql_fetch_assoc($s))
{
$date = date('d-M-y', strtotime($m['date']));
echo "<option value='$m[date]'>$date</option>";
}
?>
</select></center></td>
<td>
<b>To Date</b>
<select name="cmb_to_date" id="cmb_to_date" style="width:150px" onchange="deptwisedashboard()">
<?php
echo "<option value='$date1' selected='selected'>$date2</option>";
$s = mysql_query("select distinct date from daily_timesheet_entry  where emp_id='$_SESSION[emp_number]' order by date desc");
while($m = mysql_fetch_assoc($s))
{
$date = date('d-M-y', strtotime($m['date']));
if($date2 != $date)
{
echo "<option value='$m[date]'>$date</option>";
}
}
 ?>
</select>
</td>
</tr>
<tr></tr>
<tr></tr>
</table>
<br /><br /><br />
<div id="mydiv">
<table width="750" id="tblDisplay">
<tbody>
<tr><th width="10"></th><th style="background-color:#FFC993;">Employee Name</th><th style="background-color:#FFC993;">Timesheet Entry Date</th><th width="" style="background-color:#FFC993;">Status</th></tr>
<?php
$count = 0;

  $sq_emp = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
  $r_emp = mysql_fetch_assoc($sq_emp);
   
  $sq_timesheet = mysql_query("select * from daily_timesheet_entry where emp_id='$_SESSION[emp_number]' and status!='Created' order by date desc");
	while($r_timesheet = mysql_fetch_assoc($sq_timesheet))
	{
		  echo '<tr onclick="toggle(this)">'.'<td width="10" border="1">'.'<input type="radio" value='.$r_timesheet['timesheet_id'].' name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'<td width="300" style="background-color:#FADED1">'.$r_emp['emp_name'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r_timesheet['date'].'</td>'.'<td width="200" style="background-color:#FADED1">'.$r_timesheet['status'].'</td>'.'</tr>';

            $count = $count + 1;

	}
	if($count == 1)
    {
     echo '<tr style="display:none">'.'<td>'.'<input type="radio" value="0" name="rdb_emp_no" id="rdb_emp_no" />'.'</td>'.'</tr>';
    }

?>
<tr><td colspan="5"><center><input type="submit" name="btn_submit" id="btn_submit"  value="Show Details" /></center></td></tr>
</tbody>
</table> 
</div>
</form>  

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
