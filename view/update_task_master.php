<?php include("../model/Model.php"); 
function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
$date='';
if($regis_date=='00-00-0000')
{
 $date;
}
else{
return $regis_date;
}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<script type="text/javascript">

function change_status_on_view(str)
{
	document.getElementById("txt_task_status").value = str;
}

function button_enable(form)
{
	var a = document.getElementById('txt_task_id').value;
	//var b = document.getElementById('txt_form_id').value;
	var c = document.getElementById('txt_input_type').value;
	var d = document.getElementById('txt_input_id').value;
	var complete_token = document.getElementById('btn_complete_token');
		if(a!='' && c!='select' && d!='select')
		{
		  complete_token.disabled = false;
		}

}

function change_status(process_id, val, i, task_id)
{   
	var str = process_id ;
    var str_val = val;
	var remark = document.getElementById("txt_done_remark"+i).value;
	var str_task_id = task_id;
	var created_by = document.getElementById("txt_created_by_code").value;
	var created_date = document.getElementById("txt_created_date").value;
	if(str_val == 'NA' && remark == '')
	{
		alert("Remark can not be left blank");
		//alert('btn_not_applicable'+i);
		var button_id_not_app = document.getElementById('btn_not_applicable'+i);
		button_id_not_app.disabled = false ;
		return false;
	}
	else if(str_val == 'DONE' && remark == '')
	{
		alert("Remark can not be left blank");
		//alert('btn_not_applicable'+i);
		var button_id_not_app = document.getElementById('btn_not_applicable'+i);
		button_id_not_app.disabled = false ;
		return false;
	}
	else
	{
		if (str_val == 'RESET')
		{
			document.getElementById(i).bgColor='#FFFFFF';		
			var button_id_done = document.getElementById('btn_done'+i);
			button_id_done.disabled = false ;
			var button_id_not_app = document.getElementById('btn_not_applicable'+i);
			button_id_not_app.disabled = false ;
			var button_id_reset = document.getElementById('btn_reset'+i);
			button_id_reset.disabled = true ;
		
		}
		else if(str_val == 'NA')
		{
			document.getElementById(i).bgColor='#FFFF99';
			var button_id_done = document.getElementById('btn_done'+i);
			button_id_done.disabled = true ;
			var button_id_not_app = document.getElementById('btn_not_applicable'+i);
			button_id_not_app.disabled = true ;
			var button_id_reset = document.getElementById('btn_reset'+i);
			button_id_reset.disabled = false ;
		}
		else if(str_val == 'DONE')
		{
			document.getElementById(i).bgColor='#AAFFAA';
			var button_id_done = document.getElementById('btn_done'+i);
			button_id_done.disabled = true ;
			var button_id_not_app = document.getElementById('btn_not_applicable'+i);
			button_id_not_app.disabled = true ;
			var button_id_reset = document.getElementById('btn_reset'+i);
			button_id_reset.disabled = false ;
		}
		
	}
	
	if (str == "")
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
//	alert("change_status.php?id="+str+"&id1="+str_val+"&id2="+remark+"&id3="+str_task_id+"&id4="+created_by+"&id5="+created_date);
	xmlhttp.open("GET","change_status.php?id="+str+"&id1="+str_val+"&id2="+remark+"&id3="+str_task_id+"&id4="+created_by+"&id5="+created_date,true);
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
    <title>Task</title>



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
                                                <?php include('generic_logout.php'); ?>
                                                </div>
                
            </div>
            <div class="cleared reset-box"></div>
<div class="art-bar art-nav">
<div class="art-nav-outer">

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
                                        <h2 class="art-postheader"><center>Task</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">


<?php /*mysql_connect('localhost', 'root', 'xampp123');


mysql_select_db($_SESSION['dbname']); */?>
								
<form action="../report/task_process_report.php"  target="_blank" name="frm_task_process" id="frm_task_process" method="post">
<table width="750">
<?php
$task_id = $_POST['cmb_task_id'];

$sq = mysql_query("select * from task_master where task_id='$task_id'");
while($row = mysql_fetch_assoc($sq))
{
$cust_name=mysql_query("select cust_name from customer_master where cust_code='$row[cust_code]'");
$row_cust_name=mysql_fetch_assoc($cust_name);
?>
<tr><td ><b>Task ID</b></td><td><input type="text" name="txt_task_id" id="txt_task_id" value = "<?php echo $task_id ; ?>" disabled="disabled"/><input type="text" name="txt_task_id_for_print" id="txt_task_id_for_print" value = "<?php echo $task_id ; ?>" style="display:none;"/></td><td><b>Customer Name</b></td><td colspan="2"><input type="text" name="txt_cust_name" id="txt_cust_name" value="<?php echo $row_cust_name['cust_name']; ?>" size="45" disabled="disabled" /></td></tr>


<!--style display none -->

<tr><td><b>Input Type</b></td><td><input type="text" name="txt_task_id" id="txt_task_id" value = "<?php echo $row['input_type']; ?>" disabled="disabled"/></td><td><b>Financial Year</b></td><td><input type="text" name="txt_financial_year" id="txt_financial_year" value = "<?php echo $row['year']; ?>" disabled="disabled"/></td></tr>

<td><b>Input ID</b></td><td><input type="text" name="txt_task_id" id="txt_task_id" value = "<?php echo $row['input_type_id']; ?>" disabled="disabled"/></td>
<td><b>Task Name</b></td><td><input type="text" name="txt_task_id" id="txt_task_id" value = "
<?php
$tsk_name = mysql_fetch_assoc(mysql_query("select task_name from tasks where task_id='$row[task_id_from_tasks]'"));
echo $tsk_name['task_name'];
?>" disabled="disabled"/></td>
</tr>
<tr><td><b>Year</b></td><td colspan="4"><input type="text" name="txt_task_id" id="txt_task_id" value = "<?php echo $row['year']; ?>" disabled="disabled"/></td></tr>

<!--<tr><td><b>Year</b></td><td><input type="text" name="txt_year" id="txt_year"/></td><td><b>From Name</b></td><td><input type="text" name="txt_form_name" id="txt_form_name" size="30" value="<?php /* echo $form_name;*/?>" /></td></tr> -->

<tr><td><b>Task Description</b></td><td colspan="4"><textarea name="task_desc" id="task_desc" cols="30" disabled="disabled"><?php echo $row['task_description']; ?></textarea></td></tr>

<tr><td><b>Task Remarks</b></td><td colspan="4"><input type="text" name="txt_task_remark" id="txt_task_remark" size="30" value = "<?php echo $row['task_remark']; ?>" disabled="disabled"/></td></tr>

<tr><td><b>Target End Date</b></td><td><input type="text" name="txt_target_end_date" id="txt_target_end_date" size="30" value = "<?php echo dateconvert($row['target_end_date']); ?>" disabled="disabled"/></td>
<?php
if($_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'General Manager' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Department head'  || $_SESSION['user_role']=='Employee')
{
?>
<td><b>Commitment Date </b></td><td><input type="text" name="txt_actual_end_date" id="txt_actual_end_date" size="20" value = "<?php echo dateconvert($row['actual_end_date']); ?>" /><input type="button" name="c_btn" id="c_btn" value="..." /></td></tr>
<?php
}
else
{
?>
<td><b>Commitment Date </b></td><td><input type="text" name="txt_actual_end_date" id="txt_actual_end_date" size="10" value = "<?php echo dateconvert($row['actual_end_date']); ?>" disabled="disabled" /></td></tr>
<?php
}
?>


<tr><td><b>Start Date </b></td><td colspan="4"><input type="text" name="txt_start_date" id="txt_start_date" size="10" value = "<?php echo dateconvert($row['start_date']); ?>" disabled="disabled"/></td></tr>

<tr><td><b>Assigned to</b></td><td><input type="text" name="txt_assigned_to" id="txt_assigned_to" size="25" value = "<?php 
	    $sq_assigned_to = mysql_query("select emp_name from emp where emp_no='$row[assigned_to]'");
	    $row_assigned_to = mysql_fetch_assoc($sq_assigned_to);	
	    $assigned_to = $row_assigned_to['emp_name'];

echo $assigned_to; ?>" disabled="disabled"/></td>


<?php
if($_SESSION['user_role'] == 'Admin' || $_SESSION['user_role'] == 'General Manager' || $_SESSION['user_role'] == 'Manager' || $_SESSION['user_role'] == 'Department head'  || $_SESSION['user_role']=='Employee')
{
?>
<td><b>Remarks</b></td><td colspan="4"><textarea name="txt_assigned_remark" id="txt_assigned_remark" cols="30" ><?php echo $row['assigned_remark']; ?></textarea></td>
<?php
}
else
{
?>
<td><b>Remarks</b></td><td colspan="4"><textarea name="txt_assigned_remark" id="txt_assigned_remark" cols="30" disabled="disabled"><?php echo $row['assigned_remark']; ?></textarea></td>

<?php
}
?>
</tr>

<tr><td><b>Task Status</b></td><td colspan="4"><input type="text" name="txt_task_status" id="txt_task_status" size="25" value = "<?php echo $row['task_status']; ?>" disabled="disabled"/></td></tr>

<tr><td><b>Created By </b></td><td><input type="text" name="txt_created_by" id="txt_created_by" size="25" value = "<?php 
		$sq_created_by = mysql_query("select emp_name,emp_no from emp where emp_no='$row[created_by]'");
	    $row_created_by = mysql_fetch_assoc($sq_created_by);	
	    $created_by = $row_created_by['emp_name'];	
		$created_code = $row_created_by['emp_no'];

echo $created_by; ?>" disabled="disabled"/> <input type="text" name="txt_created_by_code" id="txt_created_by_code" size="10" value="<?php echo $created_code; ?>" disabled="disabled" style="display:none"/> </td>

<td><b>Created Date</b></td><td><input type="text" name="txt_created_date" id="txt_created_date" size="10" value="<?php echo dateconvert($row['created_date']); ?>" disabled="disabled"/></td></tr>
<?php
if ($row['input_type']=='Manual' &&	$row['task_status']=='Created')
{ 
?> 
<tr><td colspan="4"><center><input type="button" value="Complete Task" name="btn_complete_task" id="btn_complete_task" onclick="change_status_on_view('Completed');complete_task_manually()" <?php if($row['task_status']=='Completed'){ ?> disabled="disabled" <?php } ?>/></center></td></tr>
<?php } ?>

<?php if ($_SESSION['user_role']=='Department head' || $_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager' || $_SESSION['user_role']=='Admin' || $_SESSION['user_role']=='Employee')
{
?>

<tr><td colspan="4"><center><input type="button" name="btn_update_task" id="btn_update_task" value="Update" onclick="update_task();"/></center></td></tr>
<tr><td colspan="4" <?php if($row['task_status']=='Created' || $row['task_status']=='Cancelled' || $row['task_status']=='Work in progress'){} else { ?> style="display:none" <?php } ?>><center><input type="text" name="txt_cancel_remarks" id="txt_cancel_remarks" value="<?php echo $row['cancel_remarks']; ?>" <?php if($row['task_status']=='Cancelled'){ ?> disabled="disabled" <?php } ?>/>&nbsp;&nbsp;<input type="button" value="Cancel Task" name="btn_cancel_task" id="btn_cancel_task" onclick="cancel_task()" <?php if($row['task_status']=='Cancelled'){ ?> disabled="disabled" <?php } ?>/></center></td></tr>
<?php
}
?>

&nbsp;&nbsp;&nbsp;

<tr><td colspan="4"><b><center><div id="update_task"></div></center></b></td>
</tr></table>

<table id="tbl_process" width="750" border="1">
<tr><td><b>Sr. No</b><td><b>Process Name</b></td><td><b>Not Applicable</b></td><!--<td><b>Not Applicable Remark</b></td> --><td><b>Done</b></td><td><b>Remark</b></td></td><td></td></tr>

<?php
    $i = 1;
	$bgcolor_na='#FFFF99';
	$bgcolor_done='#AAFFAA';
	$bgcolor_blank='#FFFFFF';	
	$date = date('Y-m-d');
	//to allow reset to hods and above
	if ($_SESSION['user_role']=='Department head' || $_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager' || $_SESSION['user_role']=='Admin')
	{	$allow_reset = 'Yes';	}
	else
	{	$allow_reset = 'No';	}
//	echo $_SESSION['user_role']."--".$row['assigned_to']."==".$_SESSION['emp_number'];
			$sq_task_details1 = mysql_query("select * from task_details where task_id='$task_id'");
        $res_task_details1 = mysql_fetch_assoc($sq_task_details1);
		 if($res_task_details1['sr_no'] == 0)
		 {
		   $sq_task_details = mysql_query("select * from task_details where task_id='$task_id'");
		 }
		 else
		 {
		    $sq_task_details = mysql_query("select * from task_details where task_id='$task_id' order by sr_no");
		 }
	while($res_task_details = mysql_fetch_assoc($sq_task_details))
	{
			//find process name from process id
			$sq_process_name = mysql_query("select process_name from process where process_id='$res_task_details[process_id]'");
			$row_process_name = mysql_fetch_assoc($sq_process_name);	
			$process_name = $row_process_name['process_name'];
			if($row['task_status']=='Cancelled' || ($_SESSION['user_role']=='Employee' && $row['assigned_to']!=$_SESSION['emp_number']))
			{
					if($res_task_details['process_status'] == 'NA')
					{	$remark = $res_task_details['remark'];
					echo "<tr bgcolor='".$bgcolor_na."' id='".$i."'>"."<td width='10'>"."<input type='text' name='txt_row' id='txt_row' value='".$i."' size='5' disabled='disabled' />"."</td>"."<td width='250'>".$process_name."</td>"."<td width='20'>"."<input type='button' name='btn_not_applicable".$i."' id='btn_not_applicable".$i."' value='NA' disabled='disabled' onclick='change_status(\"".$res_task_details['process_id']."\",\"NA\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");'/>"."</td>"."<td width='20'>"."<input type='button' name='btn_done".$i."' id='btn_done".$i."' value='DONE' disabled='disabled' onclick='change_status(\"".$res_task_details['process_id']."\",\"DONE\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");' />"."<td width='20'>"."<input type='text' name='txt_done_remark".$i."' id='txt_done_remark".$i."' size='30' value = '".$remark."' disabled='disabled' title='".$remark."'/>"."</td>"."</tr>";
					$i = $i + 1;
					}
					
					elseif($res_task_details['process_status'] == 'DONE')
					{	
					$remark = $res_task_details['remark'];
					echo "<tr bgcolor='".$bgcolor_done."' id='".$i."'>"."<td width='10'>"."<input type='text' name='txt_row' id='txt_row' value='".$i."' size='5' disabled='disabled'/>"."</td>"."<td width='250'>".$process_name."</td>"."<td width='20'>"."<input type='button' name='btn_not_applicable".$i."' id='btn_not_applicable".$i."' value='NA' disabled='disabled' onclick='change_status(\"".$res_task_details['process_id']."\",\"NA\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");'/>"."</td>"."<td width='20'>"."<input type='button' name='btn_done".$i."' id='btn_done".$i."' value='DONE' disabled='disabled' onclick='change_status(\"".$res_task_details['process_id']."\",\"DONE\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");' />"."<td width='20'>"."<input type='text' name='txt_done_remark".$i."' id='txt_done_remark".$i."' size='30' value = '".$remark."' disabled='disabled' title='".$remark."'/>"."</td>"."</tr>";
					$i = $i + 1;
					}
					
					elseif($res_task_details['process_status'] == '')
					{
					$remark = $res_task_details['remark'];	
					echo "<tr bgcolor='".$bgcolor_blank."' id='".$i."'>"."<td width='10'>"."<input type='text' name='txt_row' id='txt_row' value='".$i."' size='5' disabled='disabled'/>"."</td>"."<td width='250'>".$process_name."</td>"."<td width='20'>"."<input type='button' name='btn_not_applicable".$i."' id='btn_not_applicable".$i."' value='NA' disabled='disabled' onclick='change_status(\"".$res_task_details['process_id']."\",\"NA\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");'/>"."</td>"."<td width='20'>"."<input type='button' name='btn_done".$i."' id='btn_done".$i."' value='DONE' disabled='disabled' onclick='change_status(\"".$res_task_details['process_id']."\",\"DONE\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");' />"."<td width='20'>"."<input type='text' name='txt_done_remark".$i."' id='txt_done_remark".$i."' size='30' value = '".$remark."' disabled='disabled' title='".$remark."'/>"."</td>"."</tr>";
					$i = $i + 1;
					}
					
			}
			else
			{			
					if($res_task_details['process_status'] == 'NA')
					{	$remark = $res_task_details['remark'];
					echo "<tr bgcolor='".$bgcolor_na."' id='".$i."'>"."<td width='10'>"."<input type='text' name='txt_row' id='txt_row' value='".$i."' size='5' disabled='disabled' />"."</td>"."<td width='250'>".$process_name."</td>"."<td width='20'>"."<input type='button' name='btn_not_applicable".$i."' id='btn_not_applicable".$i."' value='NA' disabled='disabled' onclick='change_status(\"".$res_task_details['process_id']."\",\"NA\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");'/>"."</td>"."<td width='20'>"."<input type='button' name='btn_done".$i."' id='btn_done".$i."' value='DONE' disabled='disabled' onclick='change_status(\"".$res_task_details['process_id']."\",\"DONE\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");' />"."<td width='20'>"."<input type='text' name='txt_done_remark".$i."' id='txt_done_remark".$i."' size='30' value = '".$remark."' disabled='disabled' title='".$remark."'/>"."</td>";
						if ($allow_reset=='Yes')
						{
							echo "<td>"."<input type='button' name='btn_reset".$i."' id='btn_reset".$i."' value='RESET' onclick='change_status(\"".$res_task_details['process_id']."\",\"RESET\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");'/>"."</td>";
						}
						else
						{
							echo "<td style='display:none'>"."<input type='button' name='btn_reset".$i."' id='btn_reset".$i."' value='RESET' onclick='change_status(\"".$res_task_details['process_id']."\",\"RESET\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");' style='display:none'/>"."</td>";
						}
						echo "</tr>";
					$i = $i + 1;
					}
					
					elseif($res_task_details['process_status'] == 'DONE')
					{	
					$remark = $res_task_details['remark'];
					echo "<tr bgcolor='".$bgcolor_done."' id='".$i."'>"."<td width='10'>"."<input type='text' name='txt_row' id='txt_row' value='".$i."' size='5' disabled='disabled'/>"."</td>"."<td width='250'>".$process_name."</td>"."<td width='20'>"."<input type='button' name='btn_not_applicable".$i."' id='btn_not_applicable".$i."' value='NA' disabled='disabled' onclick='change_status(\"".$res_task_details['process_id']."\",\"NA\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");'/>"."</td>"."<td width='20'>"."<input type='button' name='btn_done".$i."' id='btn_done".$i."' value='DONE' disabled='disabled' onclick='change_status(\"".$res_task_details['process_id']."\",\"DONE\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");' />"."<td width='20'>"."<input type='text' name='txt_done_remark".$i."' id='txt_done_remark".$i."' size='30' value = '".$remark."' disabled='disabled' title='".$remark."'/>"."</td>";
						if ($allow_reset=='Yes')
						{
							echo "<td>"."<input type='button' name='btn_reset".$i."' id='btn_reset".$i."' value='RESET' onclick='change_status(\"".$res_task_details['process_id']."\",\"RESET\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");' />"."</td>";
						}
						else
						{
							echo "<td style='display:none'>"."<input type='button' name='btn_reset".$i."' id='btn_reset".$i."' value='RESET' onclick='change_status(\"".$res_task_details['process_id']."\",\"RESET\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");' style='display:none'/>"."</td>";
						}
					echo "</tr>";
							
					$i = $i + 1;
					}
					elseif($res_task_details['process_status'] == '')
					{	
					echo "<tr bgcolor='".$bgcolor_blank." 'id='".$i."'>"."<td width='10'>"."<input type='text' name='txt_row' id='txt_row' value='".$i."' size='5' disabled='disabled' />"."</td>"."<td width='250'>".$process_name."</td>"."<td width='20'>"."<input type='button' name='btn_not_applicable".$i."' id='btn_not_applicable".$i."' value='NA' onclick='change_status(\"".$res_task_details['process_id']."\",\"NA\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");'/>"."</td>"."<td width='20'>"."<input type='button' name='btn_done".$i."' id='btn_done".$i."' value='DONE' onclick='change_status(\"".$res_task_details['process_id']."\",\"DONE\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");' />"."<td width='20'>"."<input type='text' name='txt_done_remark".$i."' id='txt_done_remark".$i."' size='30'/>"."</td>";
						if ($allow_reset=='Yes')
						{
							echo "<td>"."<input type='button' name='btn_reset".$i."' id='btn_reset".$i."' disabled='disabled' value='RESET' onclick='change_status(\"".$res_task_details['process_id']."\",\"RESET\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");' />"."</td>";
						}
						else
						{
							echo "<td style='display:none'>"."<input type='button' name='btn_reset".$i."' id='btn_reset".$i."' value='RESET' onclick='change_status(\"".$res_task_details['process_id']."\",\"RESET\",\"".$i."\",\"".$task_id."\",\"".$row['created_by']."\",\"".$date ."\");' style='display:none'/>"."</td>";
						}
					echo "</tr>";
					$i = $i + 1;
					}
					
			}
	}

?>
</table>

<table border="1" width="750">
<tr><td><center><input type="submit" name="btn_print" id="btn_print" value="Print" /></center></td></tr>
</table>
</form>
<table border="1">
<tr><td>
<?php
$financial_year = $row['year'];
$client_code = $row['cust_code'];
$code = $row['task_id'];
$tsk_name = mysql_fetch_assoc(mysql_query("select task_name from tasks where task_id='$row[task_id_from_tasks]'"));

if($tsk_name['task_name'] =='RECTI U/S 154 OF INCOME TAX')
{
	$task_name_upload = 'RECTIFICATION US 154 OF INCOME TAX ACT';
}
elseif($tsk_name['task_name'] =='ABD/DBD CHECKING')
{
	$task_name_upload = 'ABD DBD CHECKING';
}
elseif($tsk_name['task_name'] =='DEFECTIVE RETURN NOTICE U/S 139(9) ')
{
	$task_name_upload = 'DEFECTIVE RETURN NOTICE U_S 139(9)';
}
else
{
	$task_name_upload = $tsk_name['task_name'];
}

//$name_of_folder = $row['task_id']."_".$tsk_name['task_name'];
$name_of_folder = $row['task_id']."_".$task_name_upload;
if ($row['task_status']=='Completed' || $row['task_status']=='Cancelled')
{
include("generic_file_upload_download_only.php");
generic_file_upload_download_only($client_code,$financial_year,$name_of_folder,'update_task_master.php',$_POST,'cmb_task_id',$code);
}
else
{
include("generic_file_upload.php");
//generic_file_upload($client_code,$financial_year,$name_of_folder,'update_task_master.php',$_POST,'cmb_task_id',$code);
generic_file_upload($client_code,$financial_year,$name_of_folder,'update_task_master.php',$_POST,'cmb_task_id', $code, '/', 'TASK');
}
?>
</td></tr>

<?php
if ($row['task_status']=='All Processes Complete')
{
?>
<tr><td>
<center><input type="button" value="Complete Task" name="btn_complete_task" id="btn_complete_task" onclick="change_status_on_view('Completed');complete_task_manually()" <?php if($row['task_status']=='Completed'){ ?> disabled="disabled" <?php
}
?>/></center>
</td></tr>
<?php
}
else if ($row['task_status']=='Completed')
{
	echo '<tr><td><center><input type="button" value="Complete Task" name="btn_complete_task" id="btn_complete_task" disabled="disabled"/></center></td></tr>';
	include("generic_approve_authorize.php");
	echo '<tr><td>';
	generic_approve_authorize('task_master','task_id',$task_id);
	echo '</td></tr>';	
}
}
?>
						   

	  			   </table></center>
                                     
									 <div id="error"></div>

<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>

<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_actual_end_date",
        trigger    : "c_btn",
        onSelect   : function() { this.hide() },
        showTime   : 12,
		dateFormat : "%d-%m-%Y",
      });
	  
	  
</script>     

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
