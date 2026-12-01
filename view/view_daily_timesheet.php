<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<script type="text/javascript" src="../script.js"></script>
<script type="text/javascript" src="../js/jquery.min.js"></script> 
  
  <script type="text/javascript">
  
          $(function(){
                $('#txt_dept').change(function(){
                 //   console.log($(this));
                    $.get( "dept_work_combo.php" , { option : $(this).val() } , function ( data ) {
                        $ ( '#txt_task' ) . html ( data ) ;
                    } ) ;
                });
            });
		

			
			
			
			
			function validatetime()
			{
				for(i=1;i<=10;i++)
				{
			 	 var time = document.getElementById("txt_time_req"+i).value;
				 if(time != '')
				 {
			 	 var remainder = parseFloat(time) % 0.25;
			     if(remainder != 0)
			 	 	{
			   			 alert("Please Enter Valid Time");
						 document.getElementById("txt_time_req"+i).value = '';
			 		 }
				   }
			  	}
			}
			
			
		</script>

		
		<script type="text/javascript">
	  function calc_totaltime_reqd()
	  {

	        var total_time_reqd = 0;
		    var table = document.getElementById('dataTable');
            var rowCount = table.rows.length;

            for(i=1;i<=rowCount;i++)
			{
				var a =  document.getElementById('txt_time_req'+i).value;
				if(a == '')
				{
				  a = 0;
				}
				total_time_reqd = parseFloat(total_time_reqd) + parseFloat(a);
			}
		
		 document.getElementById('txt_total_time_reqd').value = total_time_reqd;
	  }
	</script>
	<script type="text/javascript">
	function foo() {

    if( typeof foo.counter == 'undefined' ) {
        foo.counter = 1;
    }
    foo.counter++;
	var table = document.getElementById('dataTable');
 
            var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo.counter;
}
        function addRow(tableID) {
 
            var table = document.getElementById(tableID);
 
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);
 
            var colCount = table.rows[0].cells.length;
 
            for(var i=0; i<colCount; i++) {
 
                var newcell = row.insertCell(i);
 
                newcell.innerHTML = table.rows[0].cells[i].innerHTML;
                //alert(newcell.childNodes);
                switch(newcell.childNodes[0].type) {
                    case "text":
                            newcell.childNodes[0].value = "";
                            break;
                    case "checkbox":
                            newcell.childNodes[0].checked = false;
                            break;
                    case "select-one":
                            newcell.childNodes[0].selectedIndex = 0;
                            break;
                }
            }foo();
        }
 
        function deleteRow(tableID) {
            try {
            var table = document.getElementById(tableID);
            var rowCount = table.rows.length;
 
            for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
                var chkbox = row.cells[0].childNodes[0];
                if(null != chkbox && true == chkbox.checked) {
                    if(rowCount <= 1) {
                        alert("Cannot delete all the rows.");
                        break;
                    }
                    table.deleteRow(i);
                    rowCount--;
                    i--;
                }
 
            }
            }catch(e) {
                alert(e);
            }
        }
	</script>
	
	<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:770px;
	height:300px;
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
xmlhttp.open("GET","show_timesheet_details.php?id="+str,true);
xmlhttp.send();
}



function showcustdashboard()
{

str1 = document.getElementById("txt_emp_id").value;

str2 = document.getElementById("cmb_status").value;
str3 = document.getElementById("cmb_from_date").value;
str4 = document.getElementById("cmb_to_date").value;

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
var myTable = document.getElementById('tblDisplay2');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","showemptimesheet.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4,true);
xmlhttp.send();

}






</script>

    <script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" />

<!--<script type="text/javascript" src="../js/jquery.min.js"></script> -->
<script type="text/javascript" src="../js/jquery.timepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../css/jquery.timepicker.css" />
  <meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  <script type="text/javascript" src="../js/rainbow.js"></script>
  <link rel="stylesheet" type="text/css" href="../css/rainbow.css" />

 <!-- <script type="text/javascript" src="../js/jquery-ui.min.js"></script>  -->
  <link rel="stylesheet" type="text/css" href="../css/jquery-ui.css" />

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Daily Timesheet Entry</title>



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
                                        <h2 class="art-postheader"><center>Daily Timesheet Entry</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">

<table width="750">
<?php 
if($_SESSION['user_role'] == 'Admin')
{
?>
<tr><td><b>Employee:</b></td><td width="90"><select name="txt_emp_id" id="txt_emp_id" style="width:150px" onchange="showcustdashboard()"  style="width:50px;"><option value="all">All</option>
<?php
$sq = mysql_query("select emp_no,emp_name from emp where status<>'disabled'");
while($row = mysql_fetch_assoc($sq))
{
  	echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}


?>
</select></td>
<td><b>Status:</b></td>
<td>
<select style="width:120px" name="cmb_status" id="cmb_status" onchange="showcustdashboard()">
<option value='all' selected="selected">--All--</option>

<?php
$sq5= "select distinct status from daily_timesheet_entry_lines";
$result2 = mysql_query($sq5);
while($rw4 = mysql_fetch_array($result2)) 
{
echo "<option value='$rw4[status]'>$rw4[status]</option>";
}

?>
</select>

</td>

<td><b>From Date: </b></td>
<td>
<select style="width:120px" name="cmb_from_date" id="cmb_from_date" onchange="showcustdashboard()">
<?php
$current_date = date("Y-m-d");
$sq5= "select distinct date from daily_timesheet_entry order by date desc";
echo "<option value='$current_date' selected='selected'>$current_date</option>";
$result2 = mysql_query($sq5);
while($rw4 = mysql_fetch_array($result2)) {
echo "<option value='$rw4[date]'>$rw4[date]</option>";
}

?>
</select>

</td>

<td><b>To Date: </b></td>
<td colspan="5">
<select style="width:120px" name="cmb_to_date" id="cmb_to_date" onchange="showcustdashboard()">
<?php
$current_date = date("Y-m-d");
$sq5= "select distinct date from daily_timesheet_entry order by date desc";
echo "<option value='$current_date' selected='selected'>$current_date</option>";
$result2 = mysql_query($sq5);
while($rw4 = mysql_fetch_array($result2)) {
echo "<option value='$rw4[date]'>$rw4[date]</option>";
}

?>
</select>

</td>
</tr>
</table>
<table width="750">
<tr><td colspan="9"><b><center>Timesheet Dashboard</center></b></td></tr>
<?php
echo '<tr>'.'<th width="50">'."".'</th>'.'<th width="180">'."Client Name".'</th>'.'<th width="50">'."Department".'</th>'.'<th width="190">'."Task".'</th>'.'<th width="70">'."Start Time ".'</th>'.'<th width="80">'."End Time".'</th>'.'<th width="90">'."Elapsed Time".'</th>'.'<th width="90">'."Status".'</th>'.'</tr>';
?></table>
<div style="overflow:auto" class="table">		
<table id="tblDisplay2" width="750">
<tbody>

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
								

$sq1 = mysql_query("select * from daily_timesheet_entry");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from  daily_timesheet_entry_lines where timesheet_id='$row1[timesheet_id]'");
while($row2 = mysql_fetch_assoc($sq2))
{

if($row2['end_time'] == '')
{
  $endtime = time();
}
else
{
  $endtime = $row2['end_time'];
}
$sq3 = mysql_query("select * from customer_master where cust_code='$row2[client_id]'");
while($row3 = mysql_fetch_assoc($sq3))
{
$sq4 = mysql_query("select * from dept where dept_no='$row2[dept_id]'");
while($row4 = mysql_fetch_assoc($sq4))
{
$sq5 = mysql_query("select * from tasks where task_id='$row2[task_id]'");
while($row5 = mysql_fetch_assoc($sq5))
{


$timediff = get_time_ago($row2['start_time'], $endtime);

if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
 
}
else
{
//$timediff = $timediff / 60;
//$timediff = intval($timediff)." Hours";
  $timediffhr = $timediff / 60;
  $timediff = intval($timediffhr)." Hrs"; 
  $timediffmin = intval($timediffhr);
  $t = $timediffhr - $timediffmin;
  $t = $t * 60;
  $t = intval($t);
  if($t != 0)
  {
    $timediff = $timediff." ".$t." Min";

  }
}

//$timediffseconds = $outtime - $row2['start_time'];
date_default_timezone_set('Asia/Calcutta');
$start_time = date('h:i a', $row2['start_time']);
$end_time = date('h:i a', $endtime);

 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row1['timesheet_id']."@".$row2['timesheet_line_no'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="150">'.$row3['cust_name'].'</td>'.'<td width="75">'.$row4['dept_name'].'</td>'.'<td width="100">'.$row5['task_name'].'</td>'.'<td width="40" style="text-align:right">'.$start_time.'</td>'.'<td width="50" style="text-align:right">'.$end_time.'</td>'.'<td width="50">'.$timediff.'</td>'.'<td width="90">'.$row2['status'].'</td>'.'</tr>';
}

}
}
}
}
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
else
{
?>
<tr><td colspan="9"><b><center>Timesheet Dashboard</center></b></td></tr>
<?php
echo '<tr>'.'<th width="50">'."".'</th>'.'<th width="180">'."Client Name".'</th>'.'<th width="50">'."Department".'</th>'.'<th width="190">'."Task".'</th>'.'<th width="70">'."Start Time ".'</th>'.'<th width="80">'."End Time".'</th>'.'<th width="90">'."Elapsed Time".'</th>'.'<th width="90">'."Status".'</th>'.'</tr>';
?></table>
<div style="overflow:auto" class="table">		
<table id="tblDisplay2" width="750">
<tbody>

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
								

$sq1 = mysql_query("select * from daily_timesheet_entry where emp_id='$_SESSION[emp_number]'");
while($row1 = mysql_fetch_assoc($sq1))
{
$sq2 = mysql_query("select * from  daily_timesheet_entry_lines where timesheet_id='$row1[timesheet_id]'");
while($row2 = mysql_fetch_assoc($sq2))
{

if($row2['end_time'] == '')
{
  $endtime = time();
}
else
{
  $endtime = $row2['end_time'];
}
$sq3 = mysql_query("select * from customer_master where cust_code='$row2[client_id]'");
while($row3 = mysql_fetch_assoc($sq3))
{
$sq4 = mysql_query("select * from dept where dept_no='$row2[dept_id]'");
while($row4 = mysql_fetch_assoc($sq4))
{
$sq5 = mysql_query("select * from tasks where task_id='$row2[task_id]'");
while($row5 = mysql_fetch_assoc($sq5))
{


$timediff = get_time_ago($row2['start_time'], $endtime);

if($timediff < 60)
{
 $timediff = intval($timediff)." Minutes";
 
}
else
{
//$timediff = $timediff / 60;
//$timediff = intval($timediff)." Hours";
  $timediffhr = $timediff / 60;
  $timediff = intval($timediffhr)." Hrs"; 
  $timediffmin = intval($timediffhr);
  $t = $timediffhr - $timediffmin;
  $t = $t * 60;
  $t = intval($t);
  if($t != 0)
  {
    $timediff = $timediff." ".$t." Min";

  }
}

//$timediffseconds = $outtime - $row2['start_time'];

$start_time = date('h:i a', $row2['start_time']);
$end_time = date('h:i a', $endtime);

 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row1['timesheet_id']."@".$row2['timesheet_line_no'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="150">'.$row3['cust_name'].'</td>'.'<td width="75">'.$row4['dept_name'].'</td>'.'<td width="100">'.$row5['task_name'].'</td>'.'<td width="40" style="text-align:right">'.$start_time.'</td>'.'<td width="50" style="text-align:right">'.$end_time.'</td>'.'<td width="50">'.$timediff.'</td>'.'<td width="90">'.$row2['status'].'</td>'.'</tr>';
}

}
}
}
}
}
?>
</tbody>
</table>
</div>	
<br /><br /><br />
<table border='0' id="tblDisplay" width="750" align="center">
<tbody>

</tbody>
</table>
<!--<div id="error1"></div> -->
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery.js"></script> 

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
                               

<p>Copyright � 2011-12. Dahotre & Dahotre</p>
                                                            </div>
                    <div class="cleared"></div>
                </div>
            </div>
    		<div class="cleared"></div>
        </div>
    </div>
    <div class="cleared"></div>
   <p class="art-page-footer">Copyright � 2011-12. All Rights Reserved. Designed & Maintained By<a href="http://www.adikul.com/" target="_blank"> Aaditya Software Solutions</a></p>
    <div class="cleared"></div>
</div>
</div>

</body>
</html>
