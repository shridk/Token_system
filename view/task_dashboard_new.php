<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:950px;
	height:300px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>
	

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
  
  <script type="text/javascript">
function show_details(anchor)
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
			var myTable = document.getElementById('tblDisplay1');
			var tBody = myTable.getElementsByTagName('tbody')[0];
			tBody.innerHTML = xmlhttp.responseText;

		}
	}
	xmlhttp.open("GET","show_task_dashboard_details.php?id="+str,true);
	xmlhttp.send();
}

function show_task_dashboard_on_search(id)
{
	str1 = document.getElementById("txt_input_type").value;
	str2 = document.getElementById("txt_task_status").value;
	str3 = document.getElementById("cmb_assigned_to").value;
	str4 = document.getElementById("cmb_created_by").value;
    str5 = document.getElementById("cmb_inpute_id").value;
	str6 = document.getElementById("cmb_client_name").value;
	str7 = document.getElementById("cmb_task_from_tasks").value;	
	str8 = document.getElementById("cmb_perc").value;
	str9 = document.getElementById("cmb_period_from").value;	
	str10 = document.getElementById("cmb_period_to").value;
	str11 = document.getElementById("cmb_year").value;
	str12 = document.getElementById("cmb_group").value;
	
	
	if (Date.parse(str9.trim()) > Date.parse(str10.trim()))
{
	alert("Please check date range!\nFrom Date cannot be greater than To Date!")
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
			var myTable = document.getElementById('tblDisplay');
			var tBody = myTable.getElementsByTagName('tbody')[0];
			tBody.innerHTML = xmlhttp.responseText;
		}
	}
		
	xmlhttp.open("GET","show_task_dashboard_on_search.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+str7+"&id8="+str8+"&id9="+str9+"&id10="+str10+"&id11="+str11+"&id12="+str12,true);
	xmlhttp.send();
}

</script>

<script type="text/javascript" src="../js/jquery.min.js"></script> 
<script type="text/javascript">
  
          $(function(){
                $('#txt_input_type').change(function(){
				    $.get( "task_dashboard_inpute_id_load.php" , { option : $(this).val() } , function ( data ) {
                        $ ( '#cmb_inpute_id' ) . html ( data ) ;
						} ) ;
                });
            });
</script>

<script type="text/javascript">
  
          $(function(){
                $('#cmb_dept').change(function(){
				    $.get( "task_dashboard_tasks_load.php" , { option : $(this).val() } , function ( data ) {
                        $ ( '#cmb_task_from_tasks' ) . html ( data ) ;
						} ) ;
                });
            });
</script>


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
    <title>Task Dashboard</title>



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
<!--body onLoad="show_task_dashboard_on_search('id')"-->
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
<!--                    <div class="art-content-layout-row">

                        <div class="art-layout-cell art-sidebar1">
<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
zz                <?php
/*				 include('read_xml_roles.php');
				 $link = new roles_xml();
				 $link->displaylinks();
*/                 ?>
                
                                		<div class="cleared"></div>
                    </div>
                </div>
		<div class="cleared"></div>
    </div>
</div> -->

                          <div class="cleared"></div>
                        </div>
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
                                <div class="art-postmetadataheader">
                                        <h2 class="art-postheader"><center>Task Dashboard<a href="createclient.php">&nbsp;&nbsp;<input type="button" name="btn_back" id="btn_back" value="Home" /></a></center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								

<form name="frm_task_print" action="../report/task_dashboard_report.php" method="post" target="_blank">
<input type="text" name="txt_user_role" id="txt_user_role" value="<?php  echo $_SESSION['user_role']; ?>" style="display:none;" />
<input type="text" name="txt_emp_number" id="txt_emp_number" value="<?php  echo $_SESSION['emp_number']; ?>" style="display:none;" />

<table width="950">
<tr><td colspan="7"></td><td><input type="submit" name="button_print" id="button_print" value="Print" /></td></tr>
<tr>
<td><b>Input Type</b></td>
<td>
<select name="txt_input_type" id="txt_input_type" onchange="show_task_dashboard_on_search(this.value)">
<option value='select'>--Select--</option>
<option>Client Token</option><option>Courier Inward</option><option>Scheduler</option><option>Form</option></select></td>

<td><b>Task Status</b></td><td>
<select name="txt_task_status" id="txt_task_status" onchange="show_task_dashboard_on_search(this.value)">
<option value='select'>--Select--</option>
<option>Created</option><option>Work in progress</option><option> Completed</option><option>Cancelled</option><option>All Processes Complete</option>
<option>Approved By HOD</option><option>Approved By Manager</option><option>Approved By GM</option><option>Authorized By Admin</option></select></td>
 
<td><b>Assigned to</td><td><select name="cmb_assigned_to" id="cmb_assigned_to" style="width:130px" onchange="show_task_dashboard_on_search(this.value)">
<option value='select'>--Select--</option>

<?php
$qry=mysql_query("select emp_no,emp_name from emp where status!='disabled' order by emp_name");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
?>
</select></td>

<td><b>Created By</b></td><td>
<select style="width:120px" name="cmb_created_by" id="cmb_created_by" onchange="show_task_dashboard_on_search(this.value)">
<option value='select'>--Select--</option> 
<?php
$qry=mysql_query("select emp_no,emp_name from emp where status!='disabled' order by emp_name");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
?>
</select>
</td></tr>

<tr>
<td><b>Input ID</td><td><select name="cmb_inpute_id" id="cmb_inpute_id" style="width:115px" onchange="show_task_dashboard_on_search(this.value)">
<option value='select'>--Select--</option>

</select></td>
<td><b>Client Name</td><td><select name="cmb_client_name" id="cmb_client_name" style="width:115px" onchange="show_task_dashboard_on_search(this.value)">
<option value='select'>--Select--</option>
<?php
//$sq_name = mysql_query("select distinct(cust_code) from task_master");
//while($row_cust_code = mysql_fetch_assoc($sq_name))
//{
 // $sq_client_name = mysql_query("select cust_name,cust_code from customer_master where cust_code = '$row_cust_code[cust_code]'");
 
  $sq_client_name = mysql_query("select cust_name, cust_code from customer_master where status!='Inactive' order by cust_name");
  while($row_name = mysql_fetch_assoc($sq_client_name))
  {
    echo "<option value='$row_name[cust_code]'>$row_name[cust_name]</option>";
  }
//}
?>
</select></td>
<td><b>Department</td><td><select name="cmb_dept" id="cmb_dept" style="width:115px" >
<option value='select'>--Select--</option>
<?php
$sq_dept = mysql_query("select * from dept");
while($row_dept = mysql_fetch_assoc($sq_dept))
{
  echo "<option value='$row_dept[dept_no]'>$row_dept[dept_name]</option>";
}
?>
</select></td>
<td><b>Tasks</td><td><select name="cmb_task_from_tasks" id="cmb_task_from_tasks" style="width:115px"  onchange="show_task_dashboard_on_search(this.value)">
<option value='select'>--Select--</option>
</select></td>
</tr>
<tr><td><b>Percentage</td><td><select name="cmb_perc" id="cmb_perc" style="width:115px"  onchange="show_task_dashboard_on_search(this.value)">
<option value='all'>--Select--</option>
<option value='0'>0</option>
<option value='1'>1-25</option>
<option value='2'>26-50</option>
<option value='3'>51-75</option>
<option value='4'>76-100</option>
</select></td>
<td><b>Start Date: </b></td>
<td>
<select name="cmb_period_from" id="cmb_period_from" style="width:115px" onchange="show_task_dashboard_on_search(this.value)">
<option selected="selected" value="select">--Select--</option>
<?php
$sq_task = mysql_query("select distinct target_end_date from task_master order by target_end_date desc");
while($r_task = mysql_fetch_assoc($sq_task))
{
   echo "<option value='$r_task[target_end_date]'>$r_task[target_end_date]</option>";
}
?>
</select> 
</td> 

<td><b>Target End Date: </b></td> 
<td> 
<select name="cmb_period_to" id="cmb_period_to" style="width:115px" onchange="show_task_dashboard_on_search(this.value)"> 
<?php
$sq_task = mysql_query("select distinct target_end_date from task_master order by target_end_date");
while($r_task = mysql_fetch_assoc($sq_task))
{
   echo "<option value='$r_task[target_end_date]' selected='selected'>$r_task[target_end_date]</option>";
}
?>
</select>

</td>

<td><b>Financial Year: </b></td> 
<td> 
<select name="cmb_year" id="cmb_year" style="width:115px" onchange="show_task_dashboard_on_search(this.value)"> 
<option selected="selected" value="select">--Select--</option>
<?php
$sq_task = mysql_query("select distinct year from task_master where year <>''");
while($r_task = mysql_fetch_assoc($sq_task))
{
   echo "<option value='$r_task[year]'>$r_task[year]</option>";
}
?>
</select>

</td></tr>
<tr><td><b>Group: </b></td> 
<td> 
<select name="cmb_group" id="cmb_group" style="width:115px" onchange="show_task_dashboard_on_search(this.value)"> 
<option selected="selected" value="select">--Select--</option>
<?php
$sq_group = mysql_query("select group_no,group_name from group_info order by group_name");
while($r_group = mysql_fetch_assoc($sq_group))
{
   echo "<option value='$r_group[group_no]'>$r_group[group_name]</option>";
}
?>
</select>


</td>
<td><a href = "task_dashboard_1.php"><input type="button" name="btn_dispatch" id="btn_dispatch" value="Display All"/></a></td>
</tr>
</table>
</form>
<table width="950">
<tr><td colspan="11"><b><center>Task Dashboard</center></b></td></tr>

<?php
echo '<tr>'.'<th width="29">'."".'</th>'.'<th width="50">'."Task Id.".'</th>'.'<th width="190">'."Client Name".'</th>'.'<th width="100">'."Task".'</th>'.'<th width="55">'."Year".'</th>'.'<th width="57">'."Input Id".'</th>'.'<th width="90">'."Assigned to".'</th>'.'<th width="90">'."Created By".'</th>'.'<th width="50">'."Compl-<br>etion %".'</th>'.'<th>'."Task Status".'</th>'.'<th>'."Task Desc".'</th>'.'</tr>';
?></table>
		
<div style="overflow:auto" class="table">																
<table id="tblDisplay" width="950">																
<tbody>



<?php
if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; }; 
$start_from = ($page-1) * 100; 

$diff =0;

	$sq = mysql_query("select * from task_master where (created_by='$_SESSION[emp_number]' or assigned_to='$_SESSION[emp_number]') and task_status='Created' and task_status!='Cancelled' LIMIT $start_from, 100");
	//$sq = mysql_query("select * from task_master where (created_by='$_SESSION[emp_number]' or assigned_to='$_SESSION[emp_number]') and task_status='Created' and task_status!='Cancelled' ");
	$total =0;
	while($row = mysql_fetch_assoc($sq))
	{
			$total=$total+1;
			$sq3 = mysql_query("select * from emp where emp_no='$row[assigned_to]'");
			$ro3 = mysql_fetch_assoc($sq3);	
			$assigned_to = $ro3['emp_name'];
			
			$sq3 = mysql_query("select * from emp where emp_no='$row[created_by]'");
			$ro3 = mysql_fetch_assoc($sq3);	
			$created_by = $ro3['emp_name'];
			
			if($row['task_id_from_tasks']!='')
			{
				$sq3 = mysql_query("select task_name from tasks where task_id='$row[task_id_from_tasks]'");
				$ro3 = mysql_fetch_assoc($sq3);	
				$task_name = $ro3['task_name'];
			}
			else
			{	$task_name = '';	}
			
			$sq_client_name = mysql_query("select cust_name from customer_master where cust_code = '$row[cust_code]'");
			$client_name = mysql_fetch_assoc($sq_client_name);
			
			
			echo '<tr onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['task_id'].' onclick="show_details(this)">'.'Details'.'</a>'.'</td>'.'<td width="60">'.$row['task_id'].'</td>'.'<td width="200">'.$client_name['cust_name'].'</td>'.'<td width="110">'.$task_name.'</td>'.'<td width="60">'.$row['year'].'</td>'.'<td width="57">'.$row['input_type_id'].'</td>'.'<td width="100">'.$assigned_to.'</td>'.'<td width="100">'.$created_by.'</td><td width="60">'.$row['completion_percentage'].'</td>';
			echo ($row['generic_status']!='') ? '<td>'.$row['generic_status'].'</td>'.'</tr>' : '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
			
	}
	echo '<tr><td colspan="11"><b> :Total No. Of Records '.$total.'</b></td></tr>';
	echo '<tr><td colspan="11">';
	echo '</td></tr>';

?>

</tbody>
</table>
</div><?php

$sql = "SELECT COUNT(task_id) FROM task_master where (created_by='$_SESSION[emp_number]' or assigned_to='$_SESSION[emp_number]') and task_status='Created' and task_status!='Cancelled'"; 
$rs_result = mysql_query($sql); 
$row = mysql_fetch_row($rs_result); 

$total_records = $row[0];
$total_pages = ceil($total_records / 100); 
  
//for ($i=1; $i<=$total_pages; $i++ ) { 
//    echo "<a href='task_dashboard.php?page=".$i."'>".$i.'  '."</a> "; 
//}


$totalpage      = $total_pages;
$currentpage    = (isset($_GET['page']) ? $_GET['page'] : 1);
$firstpage      = 1;
$lastpage       = $totalpage;
$loopcounter = ( ( ( $currentpage + 2 ) <= $lastpage ) ? ( $currentpage + 2 ) : $lastpage );
$startCounter =  ( ( ( $currentpage - 2 ) >= 3 ) ? ( $currentpage - 2 ) : 1 );
$pagination = "";
if($totalpage >= 1)
                {
					$prev = $currentpage-1;
                    $pagination .= '<a  href="task_dashboard.php?page=1" class="paginate_click" id="1-page">First </a>';
                    if($currentpage != 1)
						$pagination .= "<a  href='task_dashboard.php?page= ".$prev."' class='paginate_click' id='1-page'>Prev </a>";
                    //for($i = $startCounter; $i <= $loopcounter; $i++)
                    if($currentpage)
					{
                        $pagination .= '<a  href="task_dashboard.php?page='.$currentpage.'">'.$currentpage.' </a>';
                    }
					$next = $currentpage+1;
					if($currentpage < $totalpage)
						$pagination .= "<a  href='task_dashboard.php?page=".$next."' class='paginate_click' id='1-page'>Next </a>";
                    $pagination .= '<a href="task_dashboard.php?page='.$totalpage.'" class="paginate_click" id="'.$totalpage.'-page"> Last</a>';
                }
echo $pagination;


?>


<br /><br />

<!--table for display details  -->
<table border='0' id="tblDisplay1" width="950" align="center">
<tbody>
</tbody>

</table>
															
<b><center><div id="error"></div></center></b>
<script src="../js/jquery-1.4.js" type="text/javascript"></script>
<!--script src="../js/ajax.js" type="text/javascript"></script-->

      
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
