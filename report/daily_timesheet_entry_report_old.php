<?php ini_set("error_reporting", E_ALL & ~E_DEPRECATED); 
include("../model/Model.php"); 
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

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Daily Timesheet Entry',0,1,'C');

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<!--<script type="text/javascript" src="../script.js"></script> -->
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
	<script>
   $(function() {
     $("#refresh").on("click", function() {
        $("#mydiv").load("show_timesheet_dashboard.php")
        return false;
    })
  })
  
  
   $(function() {
     $("#btn_complete_timesheet").on("click", function() {
        $("#mydiv").load("show_timesheet_dashboard.php")
        return false;
    })
  })
  
  
  $(function() {
     $("#btn_add_daily_timesheet").on("click", function() {
        $("#mydiv").load("show_timesheet_dashboard.php")
        return false;
    })
  })
  
  
  
</script>

<script type="text/javascript">
function btn_complete_enable()
{

  if(document.getElementById("error1").innerHTML == 'Can not complete task, End Time can not be less than Start Time')
  {
     var objA1 = document.getElementById('btn_timesheet_complete');
	 objA1.disabled = false;
  }
}
</script>

	<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:950px;
	height:200px;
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


<!--<script type="text/javascript" src="../js/jquery.min.js"></script> -->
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

str1 = document.getElementById("cmb_cust_code").value;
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
xmlhttp.open("GET","showcustdashboard.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4,true);
xmlhttp.send();
}



function display_times()
{

  document.getElementById("txt_logged_in_time1").value = document.getElementById("txt_logged_in_time").value;
  document.getElementById("txt_time_till_now1").value = document.getElementById("txt_time_till_now").value;
  document.getElementById("txt_timesheet_hrs1").value = document.getElementById("txt_timesheet_hrs").value;
  document.getElementById("txt_correction_remark1").value = document.getElementById("txt_correction_remark").value;
}


</script>

   <!-- <script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" /> -->


  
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
<?php //include('../view/generic_logout.php'); ?>                                                </div>
                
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
                       <!-- <div class="art-layout-cell art-sidebar1">
<div class="art-box art-vmenublock">
   <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
               <?php
				/* include('read_xml_roles.php');
				 $link = new roles_xml();
				 $link->displaylinks();*/
                 ?>
                
                                		<div class="cleared"></div>
                    </div>
                </div>
		<div class="cleared"></div>
    </div> 
</div> 

                          <div class="cleared"></div>
                        </div> -->
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
                                <div class="art-postmetadataheader">
                                        <h2 class="art-postheader"><center>Daily Timesheet Entry       <a href="createclient.php"><input type="button" name="btn_back" id="btn_back" value="Back" /></a></center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								 <form action="../report/daily_timesheet_entry_report.php" name="daily_timesheet_entry" method="post" target="_blank">
			
    
            							  
<?php
$date = date("Y-m-d");
$date1 = date('d-M-y', strtotime($date)); 

?>
<table width="940" border="1" align="center">
<?php
$sql1 = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
while($ro1 = mysql_fetch_assoc($sql1))
{

$emp_name = $ro1['emp_name'];

}
?>
<tr><td><b>Employee ID</b></td><td><input type="text" name="txt_emp_id" id="txt_emp_id" readonly="readonly" value="<?php echo $_SESSION['emp_number']; ?>"  /></td>
<td><b>Employee Name</b></td><td><input type="text" name="txt_emp_name" id="txt_emp_name" value="<?php echo $emp_name; ?>" disabled="disabled" /></td></tr>


<?php

$pdf->SetFont('Arial','',9);
  $pdf->Cell(190,6,'',0,1,'C');

  $pdf->SetWidths(array(45,50,45,50));
$pdf->Row(array('Employee ID',$_SESSION['emp_number'], 'Employee Name',$emp_name));
$pdf->Row(array('Date', $date1, 'Day', date('l', strtotime($date))));

  $pdf->Cell(190,6,'',0,1,'C');
  
  
$pdf->SetFont('Arial','B',11);
$pdf->SetWidths(array(190));

$pdf->Cell(190,6,'Timesheet Dashboard',0,1,'C');

 $pdf->SetWidths(array(30,30,20,20,20,20,15,15,20));

$pdf->Row(array('Client Name','Department','Task','Start Time','End Time','Elapsed Time','Year','Period','Status'));
 $pdf->SetWidths(array(30,30,20,20,20,20,15,15,20));
?>



<tr><td><b>Date</b></td><td><input type="text" name="txt_date" id="txt_date"  value="<?php echo $date1; ?>" disabled="disabled" /></td><td><b>Day</b></td><td><input type="text" name="txt_day" id="txt_day" disabled="disabled" value="<?php echo date('l', strtotime($date)); ?>" /></td></tr>
<tr><td colspan="4"><b><center>Task Entry</center></b></td></tr>
								  </table>
<center><table width="940" border="1">

 <tr><td width="41" style="display:none"><b>Sr. No</b></td><td width="154"><b><center>Client</center></b></td><td width="103"><b><center>Department</center></b></td><td width="204"><b><center>Task</center></b></td><td width="77"><b><center>Start Time</center></b></td><td style="display:none"><b><center>End Time</center></b></td><td style="display:none"><b><center>Elapsed Time</center></b></td><td width="87"><center><b>Year</b></center></td><td width="87"><center><b>Period</b></center></td><td style="display:none"><center><b>Remark</b></center></td></tr>
</table></center>

<center>
<table width="940" border="1" id="dataTable">
<tr><td width="" style="display:none"><input type="text" name="txt_sir_no" id="txt_sir_no" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width=""><select name="txt_client_name" id="txt_client_name" style="width:150px"><option value="select">Select</option>
<?php
$sq = mysql_query("select cust_code,cust_name from customer_master where status<>'Inactive' order by cust_name");
while($row = mysql_fetch_assoc($sq))
{
  	echo "<option value='$row[cust_code]'>$row[cust_name]</option>";
}


?>
</select></td>
<td width=""><select name="txt_dept" id="txt_dept" style="width:100px"><option value="select">Select</option>
<?php $sq = mysql_query("select * from dept");
while($row = mysql_fetch_assoc($sq))
{
  	echo "<option value='$row[dept_no]'>$row[dept_name]</option>";
}

?>

</select></td>
<td width=""><select name="txt_task" id="txt_task" style="width:200px;"><option value="select">Select</option></select></td>
<?php
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<td width=""><input type="text" name="txt_start_time" id="txt_start_time" size="8" onblur="validatetime()" onkeyup="calc_totaltime_reqd();"   value="<?php echo $time; ?>" />
 <script>
		  $(function() {
				$('#txt_start_time').timepicker();
		  });
 </script>
</td>
<td width=""  style="display:none"><input type="text" name="txt_end_time" id="txt_end_time" size="8" /></td>
<td width=""  style="display:none"><input type="text" name="txt_elapsed_time" id="txt_elapsed_time" size="8" /></td>
<td><input type="text" name="txt_year" id="txt_year" size="10"  /></td>
<td><input type="text" name="txt_priod" id="txt_priod" size="10" /></td>
<td style="display:none"><input type="text" name="txt_remark" id="txt_remark" size="30" /></td>
</tr>
<tr style="display:none">
<td>
<input type="text" name="txt_logged_in_time1" id="txt_logged_in_time1"  />
<input type="text" name="txt_time_till_now1" id="txt_time_till_now1" />
<input type="text" name="txt_timesheet_hrs1" id="txt_timesheet_hrs1"  />
<input type="text" name="txt_correction_remark1" id="txt_correction_remark1"  />
</td>
</tr>
</table>
<center>
<table width="940" border="1">
<tr style="display:none">
<td width="620"><b><center>Total</center></b></td><td width="20"><input type="text" name="txt_total_time_reqd" id="txt_total_time_reqd" size="10" value="<?php echo $row['total_time_reqd']; ?>"  /></td>
</tr>
<?php
$current_date = date('Y-m-d');
$sq_timesheet = mysql_query("select * from daily_timesheet_entry where emp_id='$_SESSION[emp_number]' and date='$current_date' and status!='Created'");
if($r_timesheet = mysql_fetch_assoc($sq_timesheet))
{
?>
<tr><td colspan="7"><center><input type="button" name="btn_add_daily_timesheet" id="btn_add_daily_timesheet" value="Save" onclick="daily_timesheet();" disabled="disabled"  /><input type="button" name="btn_complete_timesheet" id="btn_complete_timesheet" value="Complete Timesheet" onclick="complete_whole_timesheet()" disabled="disabled" /></center></td></tr>
<tr><td colspan="7"><b><center>Timesheet has already Completed</center></b></td></tr>

<?php
}
else
{
?>

<tr><td colspan="7"><center><input type="button" name="btn_add_daily_timesheet" id="btn_add_daily_timesheet" value="Save" onclick="daily_timesheet();"  /><a href="daily_timesheet_entry.php"><input type="button" name="btn_add_new " id="btn_add_new" value="Add New"  /></a><input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" /><input type="button" name="refresh" id="refresh" value="View Timesheet" /><input type="button" name="btn_complete_timesheet" id="btn_complete_timesheet" value="Complete Timesheet" onclick="display_times();complete_whole_timesheet()" /></center></td></tr>

<?php
}
?>


</table></center>

</form>

<!--<center><b><div id="error"></div></b></center>
<script type="text/javascript" src="../js/ajax.js"></script><br /> -->
<div id="error"></div>
<!--<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script> -->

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
        inputField : "txt_tally_entry_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
      });
	  </script>
<br />
<table width="940">
<tr><td colspan="11"><b><center>Timesheet Dashboard</center></b></td></tr>
<?php
echo '<tr>'.'<th width="50">'."".'</th>'.'<th width="220">'."Client Name".'</th>'.'<th width="50">'."Department".'</th>'.'<th width="190">'."Task".'</th>'.'<th width="70">'."Start Time ".'</th>'.'<th width="80">'."End Time".'</th>'.'<th width="90">'."Elapsed Time".'</th>'.'<th width="90">'."Year".'</th>'.'<th width="90">'."Period".'</th>'.'<th width="90">'."Status".'</th>'.'</tr>';
?>
</table>

<div id="mydiv">
												<div style="overflow:auto" class="table">
		
		
		
										<table id="tblDisplay2" width="940">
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
								
$current_date = date('Y-m-d'); 
$total_minutes = 0;
$total_hours = 0;
$correctn_remark = '';

$sq1 = mysql_query("select * from daily_timesheet_entry where emp_id='$_SESSION[emp_number]' and date='$current_date'");
while($row1 = mysql_fetch_assoc($sq1))
{

$correctn_remark = $row1['correction_remark'];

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
 $total_minutes = $total_minutes + intval($timediff);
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
  $total_hours = $total_hours + $timediff;
  if($t != 0)
  {
    $total_minutes = $total_minutes + $t;
    $timediff = $timediff." ".$t." Min";
  }
}

//$timediffseconds = $outtime - $row2['start_time'];

$start_time = date('h:i a', $row2['start_time']);
$end_time = date('h:i a', $endtime);

 echo '<tr bgcolor="#ffffff" onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row1['timesheet_id']."@".$row2['timesheet_line_no'].' onclick="showUser(this)">'.'Details'.'</a>'.'</td>'.'<td width="158">'.$row3['cust_name'].'</td>'.'<td width="83">'.$row4['dept_name'].'</td>'.'<td width="140">'.$row5['task_name'].'</td>'.'<td width="67" style="text-align:right">'.$start_time.'</td>'.'<td width="73" style="text-align:right">'.$end_time.'</td>'.'<td width="85">'.$timediff.'</td>'.'<td width="77">'.$row2['year'].'</td>'.'<td width="82">'.$row2['period'].'</td>'.'<td width="">'.$row2['status'].'</td>'.'</tr>';
$pdf->SetFont('Arial','',9);

$pdf->Row(array($row3['cust_name'],$row4['dept_name'] ,$row5['task_name'] , $start_time, $end_time, $timediff , $row2['year'],$row2['period'] , $row2['status']));

 }

}
}
}
}

if($total_minutes > 60)
{
  $hr = $total_minutes/60;
  $total_hours = $total_hours + intval($hr);
  //$total_minutes = $total_minutes - 60;
  $total_minutes = $total_minutes - (intval($hr) * 60);
}

?>
<tr><td colspan="11"><b>Total Time Worked: </b><?php echo $total_hours." Hrs ".$total_minutes." Min "; ?></td></tr>
</tbody>
</table>
<br /><br /><br />

<?php
 
 $pdf->SetWidths(array(30,160));
 
$pdf->Row(array('Total Time Worked:',$total_hours." Hrs ".$total_minutes." Min "));

?>
</div>	
<br /><br /><br /><br />
<center><form name="frm_timesheet_details" method="post" action="#">

<table border='0' id="tblDisplay" width="750" align="center" onmouseover="btn_complete_enable()">
<tbody>	
</tbody>
</table>
</form>
<br /><br />
<br /><br /><br />
<table border='0' width="400" align="right">
<?php  
//////////////////////////// Code To Display Login Time ///////////////////////////////////////     

$today_date = date('Y-m-d');
$current_time = time();
//$logged_in_time = '';
//print_r($_SESSION['emp_number']);
//echo "select * from login where emp_no='$_SESSION[emp_number]' and date='$today_date'";
$sq_timesheet = mysql_query("select * from daily_timesheet_entry where emp_id='$_SESSION[emp_number]' and date='$current_date'");
if($r_timesheet = mysql_fetch_assoc($sq_timesheet))
{      
  $sq_login = mysql_query("select * from login where emp_no='$_SESSION[emp_number]' and date='$today_date'");
  while($r_login = mysql_fetch_assoc($sq_login))
  {
  
    $logged_in_time1 = $r_login['first_login_time'];
  	if($r_timesheet['status']=='Created')
  	{
    		$time_till_now = get_time_ago($r_login['first_login_time'], $current_time);
			
	} 
	else
	{
	      $sq_timesheet_lines = mysql_query("select * from daily_timesheet_entry_lines where timesheet_id='$r_timesheet[timesheet_id]' order by timesheet_line_no");
			while($r_timesheet_lines = mysql_fetch_assoc($sq_timesheet_lines))
			{   
			     $last_end_time = $r_timesheet_lines['end_time'];
			}
			$time_till_now = get_time_ago($r_login['first_login_time'], $last_end_time);
    }
  }
}
//else if(mysql_num_rows($sq_timesheet) == 0)
else
{
  $sq_login = mysql_query("select * from login where emp_no='$_SESSION[emp_number]' and date='$today_date'");
  while($r_login = mysql_fetch_assoc($sq_login))
  {
    		 $time_till_now = get_time_ago($r_login['first_login_time'], $current_time);
			 $logged_in_time = $r_login['first_login_time'];
			
  }
}
 
$time_till_now = 0;
if($time_till_now < 60)
{
 $time_till_now = intval($time_till_now)." Minutes";
}
else
{
  $timediffhr = $time_till_now / 60;
  $time_till_now = intval($timediffhr)." Hrs"; 
  $timediffmin = intval($timediffhr);
  $t = $timediffhr - $timediffmin;
  $t = $t * 60;
  $t = intval($t);
  if($t != 0)
  {
    $time_till_now = $time_till_now." ".$t." Min";
  }

}

date_default_timezone_set('Asia/Calcutta');
//date_format
//DATE_FORMAT(NOW(),'%b %d %Y %h:%i %p')
//date('h:i a',$logged_in_time) 
echo '<tr>'.'<td>'.'<b>'."Logged In Time : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_logged_in_time" id="txt_logged_in_time" value="'.date('h:i a',$logged_in_time).'" disabled="disabled" />'.'</td>'.'</tr>';

echo '<tr>'.'<td>'.'<b>'."Total Hrs : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_time_till_now" id="txt_time_till_now" value="'.$time_till_now.'" disabled="disabled" />'.'</td>'.'</tr>';

echo '<tr>'.'<td>'.'<b>'."Timesheet Hrs : ".'</b>'.'</td>'.'<td>'.'<input type="text" name="txt_timesheet_hrs" id="txt_timesheet_hrs" value="'.$total_hours.' Hrs '.$total_minutes.' Min '.'" disabled="disabled" />'.'</td>'.'</tr>';


$pdf->Cell(190,6,'',0,1,'C');

 $pdf->SetWidths(array(30,30));
 
$pdf->Row(array('Logged In Time :',date('h:i a',$logged_in_time)));
$pdf->Row(array('Total Hrs :',$time_till_now));
$pdf->Row(array('Timesheet Hrs :',$total_hours.' Hrs '.$total_minutes.' Min '));

?>

</table>
</div>


<table border='0' width="940" align="center">
<tr><td><b>Remark: </b></td><td><input type="text" name="txt_correction_remark" id="txt_correction_remark" size="100" disabled="disabled" value="<?php echo $correctn_remark;  ?>" title="<?php echo $correctn_remark;  ?>"  /></td></tr>
</table>
<br /><br />

</center>


     <script type="text/javascript">
		   		$(function() {
			  		 $('#txt_end_time1').timepicker();
		   		});
	</script>
<!-- <div id="error1"></div> -->
<script type="text/javascript" src="../js/ajax.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script>  -->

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
<?php
ob_end_clean();
$pdf->Output();
?>