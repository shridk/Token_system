<?php include("../model/Model.php"); 
function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";

return $regis_date;

}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

<script type="text/javascript">
  function disable_data(id)
{ 
	alert(id);
	 //id.disabled = true ;
	  var button_id_done = document.getElementById('btn_done'+id);
	  button_id_done.disabled = true ;
	  var button_id_not_app = document.getElementById('btn_not_applicable'+id);
	  button_id_not_app.disabled = true ;
		  
		  
		  
}
function button_enable(form)
{
	var a = document.getElementById('txt_task_id').value;
	//var b = document.getElementById('txt_form_id').value;
	var c = document.getElementById('txt_input_type').value;
	var d = document.getElementById('txt_input_id').value;
	var complete_token = document.getElementById('btn_complete_token');
	var save_task = document.getElementById('btn_add_task');
		if(a!='' && c!='select' && d!='select')
		{
		  complete_token.disabled = false;
		  save_task.disabled = true;
		}

}

function change_status(process_id)
{   
	var str = process_id ;
	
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
	
	xmlhttp.open("GET","change_status.php?id="+str+"&id1=",true);
   // +button_id+"&id2="+button_id_not_app
	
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
								
 <form action="#" name="user_role" method="post">
<table width="750">
<?php 
$count = 0;
$sql1=mysql_query("SELECT task_id from task_master order by task_id");
while($row1 = mysql_fetch_assoc($sql1))
{
$count = $count + 1;
}
$var = $count + 1;
$code = 'TASK-'.$var;
?>

<?php
if(!empty($_POST))
{   //print_r($_POST);
	$gen_tablename = $_POST['gen_tablename'];
	$gen_type = $_POST['gen_type'];
	
	if(strpos($gen_tablename, '@') == true)
	{
	   // function to split # charactor
	   	list($gen_tablename,$form_name) = preg_split('[@]', $gen_tablename);
		
	  $gen_id = $_POST['gen_id'];
	  $gen_primary_field = $_POST['gen_primary_field'];
	  $gen_type = $_POST['gen_type'];
	
	  // here no need to select task name
	  $sq_form_name = mysql_query("select template_id,task_id from tasks where task_name='$form_name'");
	  $row_form_name = mysql_fetch_assoc($sq_form_name);	
	  $template_id = $row_form_name['template_id'];
	  $task_id_from_task = $row_form_name['task_id'];
		
	}

	elseif($gen_tablename!='client_info')
	{
	$gen_id = $_POST['gen_id'];
	$gen_primary_field = $_POST['gen_primary_field'];
	$gen_type = $_POST['gen_type'];
	
	$sq_form_name = mysql_query("select task_name,template_id,task_id from tasks where table_name='$gen_tablename'");
	$row_form_name = mysql_fetch_assoc($sq_form_name);	
	$form_name = $row_form_name['task_name'];
	$template_id = $row_form_name['template_id'];
	$task_id_from_task = $row_form_name['task_id'];
	}
	
	if ($gen_type=='Form')
	{
	$gen_id = $_POST['gen_id'];
	$gen_type = $_POST['gen_type'];
	$gen_primary_field = $_POST['gen_primary_field'];
	//echo "_______________________form";
	$gen_res=mysql_fetch_assoc(mysql_query("select token_no from $gen_tablename where $gen_primary_field='$gen_id'"));
	$cltname_res=mysql_fetch_assoc(mysql_query("select client_name from client_info where token_no='$gen_res[token_no]'"));
	$client_name = $cltname_res['client_name'];
	$cltno_res=mysql_fetch_assoc(mysql_query("select cust_code from customer_master where cust_name='$cltname_res[client_name]'"));
	$client_code = $cltno_res['cust_code'];
	
	$sq_financial_year = mysql_query("select year from $gen_tablename where $gen_primary_field='$gen_id'");
	$row_financial_year = mysql_fetch_assoc($sq_financial_year);	
	$financial_year = $row_financial_year['year'];
	
	//$financial_year = mysql_fetch_assoc(mysql_query("select year from $gen_tablename where regi_no='$gen_id'"));	
	//$financial_year = $row_financial_year['year'];
	}
	else
	{
	//echo "_______________________without form";
	$gen_id = $_POST['gen_id'];
	$gen_primary_field = $_POST['gen_primary_field'];
	$gen_type = $_POST['gen_type'];
	//$gen_type = $_POST['gen_type'];
	//print_r($_POST);
	
	$financial_year = $_POST['gen_financial_year'];
	$client_code = $_POST['gen_customer'];
	$task_id_from_task = $_POST['gen_task_id_from_task'];
	$cltname_res=mysql_fetch_assoc(mysql_query("select client_name from client_info where token_no='$gen_id'"));
   	$client_name = $cltname_res['client_name'];
	
	$sq_form_name = mysql_query("select form_name from $gen_tablename where $gen_primary_field='$gen_id'");
	$row_form_name = mysql_fetch_assoc($sq_form_name);	
	$form_name = $row_form_name['form_name'];
	
	$sq_template_id = mysql_query("select template_id,task_id from tasks where task_name='$form_name'");
	$row_template_id = mysql_fetch_assoc($sq_template_id);	
	$template_id = $row_template_id['template_id'];
	$gen_res['token_no']='';
	$cltno_res['cust_code']='';
	$cltname_res['client_name']='';
	$task_id_from_task = $row_template_id['task_id'];
	//$financial_year=date('Y')."-".(date('Y')+1);
	}

}
else//manual task creattion
{
	$gen_res['token_no']='';
	$cltno_res['cust_code']='';
	$cltname_res['client_name']='';
	$financial_year=date('Y')."-".(date('Y')+1);
}
?>
<tr><td ><b>Task ID</b></td><td colspan="4"><input type="text" name="txt_task_id" id="txt_task_id" value = "<?php echo $code ; ?>" disabled="disabled"/></td></tr>

<!--style display none -->
<input type="text" name="txt_task_id_form_tasks" id="txt_task_id_form_tasks" value = "<?php echo $task_id_from_task; ?>" style="display:none"/>

<?php
if($gen_tablename != 'client_info')
{
?>
<td style="display:none"><b> Token Number </b></td><td style="display:none"><input type="text" name = "cmb_token_no" id="cmb_token_no" value = "<?php echo $gen_res['token_no']; ?>" disabled="disabled"/></td>
<?php
}
else
{
?>
<td style="display:none"><b> Token Number </b></td><td style="display:none"><input type="text" name = "cmb_token_no" id="cmb_token_no" value = "<?php echo $_POST['gen_id'] ?>" disabled="disabled"/></td>
<?php }?>


<td><b>Client Name</b></td><td><select name="cmb_client_name" id="cmb_client_name" style="width:200px" disabled="disabled">
<option selected="selected" value="<?php if(!empty($_POST)){ echo $client_code; } ?>"><?php if(!empty($_POST)){ echo $client_name."-".$client_code; }?></option>
<option>Select</option>
<?php
$qry=mysql_query("select * from customer_master");
while ($row=mysql_fetch_assoc($qry))
{
    
	echo "<option value='$row[cust_code]'>$row[cust_name]-$row[cust_code]</option>";
}
?>
</select></td>




<tr><td><b>Input Type</b><font color="#FF0000">*</font></td><td ><select name="txt_input_type" id="txt_input_type" disabled="disabled">
<?php echo "<option value='$_POST[gen_type]' selected='selected'>".$_POST['gen_type']."</option>"; ?>
<option value='select'>--Select--</option>
<?php if(sizeof($_POST)==0){?><option selected="selected">Manual</option><?php } ?></select></td>

<td><b>Input ID</b><font color="#FF0000">*</font></td><td><select name="txt_input_id" id="txt_input_id" disabled="disabled">
<?php echo "<option value='$_POST[gen_id]' selected='selected'>".$_POST['gen_id']."</option>"; ?>
<option value='select'>--Select--</option>
<?php if(sizeof($_POST)==0){?><option selected="selected">Manual</option><?php } ?></select></td></select></td></tr>

<!--<tr><td><b>Form Name</b></td><td><input type="text" name="txt_form_name" id="txt_form_name" value="<?php /*echo $form_name;*/?>" /></td></tr> -->

<tr><td><b>Year</b></td><td ><input type="text" name="txt_year" id="txt_year" value="<?php echo $financial_year; ?>" <?php if(!empty($_POST) && $gen_type=='Form'){ ?>disabled="disabled"  <?php }?>/>

<?php if(!empty($_POST))
{
?>
<td><b>Form Name</b></td><td><input type="text" name="txt_form_name" id="txt_form_name" size="30" value="<?php echo $form_name; ?>" disabled="disabled"/>
<?php
}
?>
</td></tr>

<tr><td><b>Task Description</b></td><td colspan="4"><textarea name="task_desc" id="task_desc" cols="30"></textarea></td></tr>

<tr><td><b>Task Remarks</b></td><td colspan="4"><input type="text" name="txt_task_remark" id="txt_task_remark" size="30"/></td></tr>

<tr><td><b>Target End Date</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_target_end_date" id="txt_target_end_date" size="30"/><button id="f_btn1">...</button></td>

<td><b>Actual End Date </b></td><td><input type="text" name="txt_actual_end_date" id="txt_actual_end_date" size="10" disabled="disabled"/><button disabled="disabled" id="f_btn2">...</button></td></tr>



<tr><td><b>Start Date </b><font color="#FF0000">*</font></td><td colspan="4"><input type="text" name="txt_start_date" id="txt_start_date" size="10" value="<?php echo dateconvert(date('Y-m-d')); ?>"/><button id="f_btn3">...</button></td></tr>

<tr><td><b>Assigned to</b><font color="#FF0000">*</font></td><td><select name="txt_assigned_to" id="txt_assigned_to">
<option value='select'>--Select--</option>

<?php

$sql= "select * from emp where status!='disabled' order by emp_name";
$result = mysql_query($sql);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]: $row[emp_no] </option>";
}
?>
</select>
</td>
<td><b>Assigned Remark</b></td><td colspan="4"><textarea name="txt_assigned_remark" id="txt_assigned_remark" cols="30"></textarea></td>

</tr>

<tr><td><b>Task Status</b></td><td colspan="4"><select name="txt_task_status" id="txt_task_status"><option>Created</option><option>Work in progress</option></td></tr>

<tr><td><b>Created By </b></td><td><select name="txt_created_by" id="txt_created_by" disabled="disabled">
<option value=''>--Select--</option>

<?php
$row = mysql_fetch_array(mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'")) ;
echo "<option value='$row[emp_no]' selected='selected'>$row[emp_name]</option>";
?>

<?php
$sql= "select * from emp";
$result = mysql_query($sql);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
?>
</select></td>

<td><b>Created Date</b></td><td><input type="text" name="txt_created_date" id="txt_created_date" size="10" value="<?php echo dateconvert(date('Y-m-d')); ?>" disabled="disabled"/></td></tr><!--<button id="f_btn4">...</button> -->
     
    
<center>
<table width="750" border="1">

<tr><td colspan="5"><center><input type="button" name="btn_add_task" id="btn_add_task" value="Save" onclick="button_enable(this.id);"/><input type="reset" name="btn_reset" id="btn_reset" value="Cancel" />&nbsp;
<input type="button" name="btn_complete_token" id="btn_complete_token" value="Complete Token" onclick="complete_token()" disabled="disabled" <?php if(!empty($_POST)){} else {?>style="display:none"<?php }?> <?php if (!empty($_POST)){ if($_POST['gen_type']=='Task'){?>style="display:none"<?php }}?>/>
</td></tr> 
</center>

<tr><td>
<center><b><div id="error"></div></b></center>
</td></tr>


<tr><td id="bt_create_task" style="display:none" colspan="5">
<?php
include("generic_create_task.php"); 
?>
<center>
<?php
generic_create_task('task_master','task_id','Task',$code,'','','');
?>
</center>
</td></tr>
</table>

&nbsp;&nbsp;&nbsp;

<?php if(!empty($_POST))
{
?>

<table id="tbl_process" width="750" border="1">
<tr><td><b>Sr. No</b><td><b>Process Name</b></td><td><b>Not Applicable</b></td><!--<td><b>Not Applicable Remark</b></td> --><td><b>Done</b></td><td><b>Remark</b></td></td></tr>
<?php
	$diff =0;
	$i = 1;
    $sq_tempate_id = mysql_query("select process_id from process_template where template_id='$template_id' order by sr_no");
	while($row_tempate = mysql_fetch_assoc($sq_tempate_id))
	{
	//echo "process id:-".$row_tempate['process_id'];
	$sq_process_name = mysql_query("select * from process where process_id='$row_tempate[process_id]'");
	$row_process_name = mysql_fetch_assoc($sq_process_name);	
	$process_name = $row_process_name['process_name'];
	
	echo '<tr id="'.$i.'">'.'<td width="60">'.'<input type="text" name="txt_row" id="txt_row" value="'.$i.'" size="5" disabled="disabled" />'.'</td>'.'<td width="250">'.$process_name.'</td>'.'<td>'.'<input type="button" name="btn_not_applicable'.$i.'" id="btn_not_applicable'.$i.'" value="NA" disabled="disabled" onclick="change_status('.$row['process_id'].'); disable_data('.$i.');"/>'.'</td>'/*.'<td>'.'<input type="text" name="txt_not_applicable_remark'.$i.'" id="txt_not_applicable_remark'.$i.'" size="30"/>'.'</td>'.'</td>'*/.'<td>'.'<input type="button" name="btn_done'.$i.'" id="btn_done'.$i.'" disabled="disabled" value="DONE" onclick="change_status('.$row['process_id'].');disable_data('.$i.');" />'.'<td>'.'<input type="text" name="txt_done_remark'.$i.'" id="txt_done_remark'.$i.'" size="30" disabled="disabled"/>'.'</td>'.'</tr>';
	$i = $i + 1;
	}

?>
<!--<tr><td>1.</td><td>Process1</td><td><input type="button" name="btn_not_applicable" id="btn_not_applicable" value="Not Applicable" onclick="change_status(this.id)"/></td><td><input type="text" name="txt_not_applicable_remark" id="txt_not_applicable_remark" size="30"/></td><td><input type="button" name="btn_done" id="btn_done" value="done"/><td><input type="text" name="txt_done_remark" id="txt_done_remark" size="30"/></td></td></tr> -->
</table>
<?php
}
		
?>				   
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_target_end_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	
	  
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_actual_end_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	   <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_start_date",
        trigger    : "f_btn3",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>				
	  
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_created_date",
        trigger    : "f_btn4",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	  			   </table></center>
                                     </form>
									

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
