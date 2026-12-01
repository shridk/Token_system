<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head><style type="text/css">

div.table {
	float:left;
	position:relative;
	width:770px;
	height:600px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>
<script type="text/javascript">
var prevRow = null;
var prevColor = null;
function toggle(it) {
  if (prevRow != null)
    {prevRow.style.backgroundColor = prevColor;}
  prevRow = it;
  prevColor = it.style.backgroundColor;
  if ((it.style.backgroundColor == "none") || (it.style.backgroundColor == ""))
    {it.style.backgroundColor = "#fecccc";}
  else
    {it.style.backgroundColor = "";}
}
</script>

<script type="text/javascript">
function showUser(anchor)
{
var str = anchor.getAttribute('value');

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
var myTable = document.getElementById('tblDisplay');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;

}
}
xmlhttp.open("GET","inward_dashboard1.php?id="+str,true);
xmlhttp.send();
}



function showcustdashboard(id)
{

/*if(str!='all')
{
 document.getElementById("cmb_cust_code").value="all"; 
}*/

str = document.getElementById("cmb_task").value
str2 = document.getElementById("cmb_type").value
str3 = document.getElementById("cmb_group").value
str4 = document.getElementById("cmb_status").value

var myTable = document.getElementById("tblDisplay");
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML="";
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
var myTable = document.getElementById('tblDisplay2');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","show_task_client_dashboard_for_scheduler.php?id="+str+"&id2="+str2+"&id3="+str3+"&id4="+str4,true);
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

<style type="text/css">
	body { background: #fff; color: #333; font-family: helvetica, arial, sans-serif; margin: 30px; font-size: 15px;  }
	h1, h2, h3 { color: #000; }
	h2, h3 { margin: 30px 0 10px 0; }
	h2:first-child, h3:first-child { margin-top: 0; }
	p, .p { margin: 10px 0 20px 0; }
	input.time, input.date { font-size: 13px; }
	input.time { width: 80px; }
	input.date { width: 90px; }
	a { color: #00f; }
	h1 a { color: #000; }
	image { border: 0; }

	.example { border: 1px solid #ddd; background: #f4f4f4; padding: 10px; margin: 10px 0 30px 0; }
	.example h3 { margin: 0 0 10px 0; }
	.example p { margin: 20px 0 0 0; }

	.code { font-family: Consolas, Monaco, "Courier New", Courier; margin: 20px 0 0 0; background: #333; }

	#container { margin: 0 auto; width: 700px; }
	h1 { font-size: 3.8em; color: #000; margin: 0 0 35px 0; }
	h1 .small { font-size: 0.4em; }*/
	h1 a { text-decoration: none }*/
	h2 { font-size: 1.5em; color: #000; }
	.byline { font-size: 1.5em; font-weight: bold; margin: 20px 0 0 0; }
	.byline a { text-decoration: none; }
	.description { font-size: 1.2em; margin: 20px 0 40px 0; font-style: italic;}
	#download { float: right; padding-top: 35px; }
	pre { background: #000; color: #fff; padding: 15px;}
	hr { border: 0; width: 80%; border-bottom: 1px solid #aaa}
	.footer { text-align:center; padding-top:30px; font-style: italic; }

	div.ui-datepicker { font-size: 11px; }
  </style>
	
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Task Client Dashboard</title>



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
                                                <form name="frm_logout" id="frm_logout" method="post" action="../index.php">
								<table><tr><td width="950" valign="top">
                                <h1 class="art-logo-name"><a href="./index.html">Dahotre &amp; Dahotre</a></h1>
                                <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
												
						        </td>
							<td width="200" style="text-align:left" valign="bottom">
							<font face="Times New Roman, Times, serif" size="+1" color="#E87640">
							<?php
						  
						  
						   echo $_SESSION['txt_login_name'];
						  ?></font> <input type="submit" name="btn_logout" id="btn_logout" value="Logout"  style="background-color:#FF9966"/><!--<a href="change_password.php">Change Password</a> -->
						 </td></tr></table>
						 </form>
                                                </div>
                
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
                                        <h2 class="art-postheader"><center>Task Client Dashboard</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
 <table>
 <tr>
<td width="100"><b>Task</b></td>
<form action="../report/task_client_dashboard_for_scheduler.php" name="frm_client_wise_report" method="post" target="_blank">
<td colspan="5">
<select style="width:120px" name="cmb_task" id="cmb_task" onchange="showcustdashboard(this.id)">
<option  selected="selected" style="width:200px;">Select</option>

<?php
$sq4= "select * from tasks order by task_name;";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[task_id]'>$rw3[task_name]</option>";
}
?>
</select>


</td>
<td><b>Type</b></td><td><select name="cmb_type" id="cmb_type" onchange="showcustdashboard(this.id)"><option>Select</option>
         <option>Yearly</option>
		<option>Half Yearly</option>
		<option>Quarterly</option>
		<option>Monthly</option></select>
</select>
 </td>

<td><b>Status</b></td><td><select name="cmb_status" id="cmb_status" onchange="showcustdashboard(this.id)"><option>Select</option>
<option value="Active">Active</option><option>Inactive</option><option>Blacklist</option>
</select>
</td>
 
<td><input type="submit" name="btn_report" id="btn_report" value="Print" /></td>

<td style="display:none"><b>Group</b></td><td style="display:none">
<select style="width:120px" name="cmb_group" id="cmb_group" onchange="showcustdashboard(this.id)">
<option  selected="selected" style="width:200px;">Select</option>

<?php
$sq5= "select  distinct cust_group from customer_master where cust_group<>'';";
$result5 = mysql_query($sq5);
while($rw5 = mysql_fetch_array($result5)) {
echo "<option value='$rw5[cust_group]'>$rw5[cust_group]</option>";
}
?>
</select>


</td>
</tr>
</table>
</form>
<table width="750">
<?php
echo '<tr>'.'<th width="65">'."Client Name".'</th>'.'<th width="100">'."Address".'</th>'.'<th width="20">'."Contact No".'</th>'.'<th width="50">'."Email".'</th>'.'<th width="50">'."Company".'</th>'.'</tr>';
?></table>
												<div style="overflow:auto" class="table">
		
		
		
										<table id="tblDisplay2" width="750">
<tbody>
											<?php
//											
//
//
//$sq = mysql_query("select * from cust_tasks,customer_master where status<>'Inactive' and status<>'Blacklist's and cust_tasks.cust_code=customer_master.cust_code order by cust_name");
//while($row = mysql_fetch_assoc($sq))
//{
//$num_rows = mysql_num_rows($sq);
//
// 
//echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="60">'.$row['cust_code'].'</td>'.'<td width="200">'.$row['cust_name'].'</td>'.'<td width="200">'.$row['address_1'].$row['address_2'].$row['address_3'].$row['address_4'].'</td>'.'<td width="30">'.$row['contact_no'].'</td>'.'<td width="30">'.$row['email'].'</td>'.'<td width="30">'.$row['company'].'</td>'.'</tr>';
//
//}
//
//
//?>

</tbody>
</table>
</div>	
<br /><br /><br />
<table border='0' id="tblDisplay" width="700" align="center">
<tbody>
</tbody>

</table>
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
