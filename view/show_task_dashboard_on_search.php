<?php
include('../model/Model.php');

$input_type=$_GET['id1'];
$task_status=$_GET['id2'];
$assigned_to=$_GET['id3'];
$created_by=$_GET['id4'];
$inpute_id=$_GET['id5'];
$client_code=$_GET['id6'];
$tasks_from_task=$_GET['id7'];
$percentage_filter=$_GET['id8'];
$period_from=$_GET['id9'];
$period_to=$_GET['id10'];
 
$year=$_GET['id11'];
$group=$_GET['id12'];
$commitment_date=$_GET['id13'];

$total_all=0;

$today_date = date('Y-m-d');

echo "<script>alert('efgh');</script>";

//if(isset($_GET["page"])) {$page = $_GET["page"];} else {$page=1;};

//$start_from = ($page-1)*100;

if($group!='select')
{
$queary = "select * from cust_group, task_master where cust_group.group_no='$group' and task_master.cust_code=cust_group.cust_no and task_master.task_status!='Deleted' and ";
}
else
{
$queary = "select * from task_master where task_status!='Deleted' and ";
}
//$queary = "select * from task_master where task_status!='Deleted' and ";

if($input_type!='select')
{ $queary=$queary." input_type ='".$input_type."'";}
else
{ $queary=$queary." 1 ";}

//status check both regular and generic
if($task_status!='select')
{
	if ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin')
	{	$queary=$queary." and generic_status='".$task_status."'";	}
	else
	{	$queary=$queary." and task_status='".$task_status."'";	
        //Following line added by shrikant on 29Dec2017 
        $queary=$queary." and generic_status=''";}
}
else
{
	$queary=$queary." and 1 ";
}
//end status check

if($assigned_to!='select')
{  $queary=$queary." and assigned_to='".$assigned_to."'";}
else
{ $queary=$queary." and 1 ";}

if($created_by!='select')
{ $queary=$queary." and created_by='".$created_by."'";}
else
{ $queary=$queary." and 1 ";}

if($inpute_id!='select')
{  $queary=$queary." and input_type_id='".$inpute_id."'";}
else
{ $queary=$queary." and 1 ";}

if($client_code!='select')
{ $queary=$queary." and cust_code='".$client_code."'";}
else
{ $queary=$queary." and 1 ";}

if($tasks_from_task!='select')
{  $queary=$queary." and task_id_from_tasks='".$tasks_from_task."'";}
else
{ $queary=$queary." and 1 ";}

if($year!='select')
{  $queary=$queary." and year='".$year."'";}
else
{ $queary=$queary." and 1 ";}


if ($_SESSION['user_role']=='Receptionist' || $_SESSION['user_role']=='Department head' || $_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager' || $_SESSION['user_role']=='Admin')
{}
else
{ $queary=$queary." and (created_by='".$_SESSION['emp_number']."' or assigned_to='".$_SESSION['emp_number']."')";}

//echo $queary;

if($percentage_filter=='0')
{
$queary = $queary." and completion_percentage='0'";;
}
else if($percentage_filter=='1')
{
$queary = $queary." and (completion_percentage>=1 and completion_percentage<=25)";;
}
else if($percentage_filter=='2')
{
$queary = $queary." and (completion_percentage>=26 and completion_percentage<=50)";;
}
else if($percentage_filter=='3')
{
$queary = $queary." and (completion_percentage>=51 and completion_percentage<=75)";;
}
else if($percentage_filter=='4')
{
$queary = $queary." and (completion_percentage>=76 and completion_percentage<=100)";
}
else
{
 $queary = $queary." and 1";
}


if($period_from != 'select')
{
  //$queary = $queary." and (target_end_date>='$period_from' and target_end_date<='$period_to' LIMIT $start_from,100)";
	$queary = $queary." and (target_end_date>='$period_from' and target_end_date<='$period_to')";
}


if($commitment_date != 'select')
{
  //$queary = $queary." and (target_end_date>='$period_from' and target_end_date<='$period_to' LIMIT $start_from,100)";
	$queary = $queary." and actual_end_date='$commitment_date'";
}

if($input_type=='select' &&
$task_status=='select' &&
$assigned_to=='select' &&
$created_by=='select' &&
$inpute_id=='select' &&
$client_code=='select' &&
$tasks_from_task=='select' &&
$percentage_filter=='all' &&
$period_from=='select' &&
 $year=='select' &&
$group=='select' &&
$commitment_date == 'select')
{

   $queary = $queary." and created_date='$today_date' and task_status='Created'";
}
//echo $queary;

$sq = mysql_query("$queary");
$total1 =0;
$total2 =0;
$total3 =0;
$total4 =0;
$total_all =0;
$date=date('Y-m-d');
while($row = mysql_fetch_assoc($sq))
{



$day = date('d', strtotime($row['target_end_date']));
$month = date('m', strtotime($row['target_end_date']));
$year = date('Y', strtotime($row['target_end_date']));

$date_seven_day_before = mktime (0, 0, 0, $month, $day - 7, $year);
$date_seven_day_before = date('Y-m-d', $date_seven_day_before);

$date_one_day_before = mktime (0, 0, 0, $month, $day - 1, $year);
$date_one_day_before = date('Y-m-d', $date_one_day_before);

//echo $date_seven_day_before;
$sq4 = mysql_query("select emp_name from emp where emp_no='$row[assigned_to]'");
$ro4 = mysql_fetch_assoc($sq4);
$assigned_to = $ro4['emp_name'];

$sq3 = mysql_query("select emp_name from emp where emp_no='$row[created_by]'");
$ro3 = mysql_fetch_assoc($sq3);	
$created_by = $ro3['emp_name'];

if($row['task_id_from_tasks']!='')
{
	$sq3 = mysql_query("select task_name from tasks where task_id='$row[task_id_from_tasks]'");
	$ro3 = mysql_fetch_assoc($sq3);	
	$task_name = $ro3['task_name'];
}
else
{	
$task_name = '';	
}



$sq_client_name = mysql_query("select cust_name from customer_master where cust_code='$row[cust_code]'");
$client_name = mysql_fetch_assoc($sq_client_name);

//echo $row['target_end_date'];


if($row['generic_status']!='' && ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin'))//$row['task_status']=='Completed' && 
{
$total_all = $total_all + 1;
//    00CC00
echo '<tr  onclick="toggle(this)" bgcolor="#66FF99">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['task_id'].' onclick="show_details(this)">'.$row['task_id'].'</a>'.'</td>'.'<td width="200">'.$client_name['cust_name'].'</td>'.'<td width="100">'.$task_name.'</td>'.'<td width="70">'.$row['year'].'</td>'.'<td width="57">'.$row['assigned_remark'].'</td>'.'<td width="100">'.$assigned_to.'</td>'.'<td width="100">'.$created_by.'</td>';
echo '<td width="60">'.$row['completion_percentage'].'</td>';
	
/*if ($task_status=='Approved By HOD' || $task_tatus=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin')
echo '<td>'.$row['generic_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
else
echo '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';*/

//if (($row['generic_status']=='Approved By HOD' || $row['generic_status']=='Approved By Manager' || $row['generic_status']=='Approved By GM' || $row['generic_status']=='Authorized By Admin') && ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin'))
echo '<td>'.$row['generic_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
//else
//echo '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
}
elseif($row['generic_status']=='')
{
$total_all = $total_all + 1;

echo '<tr  onclick="toggle(this)" bgcolor="#66FF99">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['task_id'].' onclick="show_details(this)">'.$row['task_id'].'</a>'.'</td>'.'<td width="200">'.$client_name['cust_name'].'</td>'.'<td width="100">'.$task_name.'</td>'.'<td width="70">'.$row['year'].'</td>'.'<td width="57">'.$row['assigned_remark'].'</td>'.'<td width="100">'.$assigned_to.'</td>'.'<td width="100">'.$created_by.'</td>';
echo '<td width="60">'.$row['completion_percentage'].'</td>';
	
/*if ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin')
echo '<td>'.$row['generic_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
else
echo '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';*/

//if (($row['generic_status']=='Approved By HOD' || $row['generic_status']=='Approved By Manager' || $row['generic_status']=='Approved By GM' || $row['generic_status']=='Authorized By Admin') && ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin'))
//echo '<td>'.$row['generic_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
//else
echo '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';


}



else if($date_seven_day_before==$date)
{ //FFFF00
$total_all = $total_all + 1;
echo '<tr  onclick="toggle(this)" bgcolor="#FFFF77">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['task_id'].' onclick="show_details(this)">'.$row['task_id'].'</a>'.'</td>'.'<td width="200">'.$client_name['cust_name'].'</td>'.'<td width="100">'.$task_name.'</td>'.'<td width="70">'.$row['year'].'</td>'.'<td width="57">'.$row['assigned_remark'].'</td>'.'<td width="100">'.$assigned_to.'</td>'.'<td width="100">'.$created_by.'</td>';
echo '<td width="60">'.$row['completion_percentage'].'</td>';
	
/*if ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin')
echo '<td>'.$row['generic_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
else
echo '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';*/

if (($row['generic_status']=='Approved By HOD' || $row['generic_status']=='Approved By Manager' || $row['generic_status']=='Approved By GM' || $row['generic_status']=='Authorized By Admin') && ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin'))
echo '<td>'.$row['generic_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
else
echo '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
}

else if ($date_one_day_before==$date || $row['target_end_date']==$date)
{
$total_all = $total_all + 1;
echo '<tr  onclick="toggle(this)" bgcolor="#FF9900">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['task_id'].' onclick="show_details(this)">'.$row['task_id'].'</a>'.'</td>'.'<td width="200">'.$client_name['cust_name'].'</td>'.'<td width="100">'.$task_name.'</td>'.'<td width="70">'.$row['year'].'</td>'.'<td width="57">'.$row['assigned_remark'].'</td>'.'<td width="100">'.$assigned_to.'</td>'.'<td width="100">'.$created_by.'</td>';
echo '<td width="60">'.$row['completion_percentage'].'</td>';
	
/*if ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin')
echo '<td>'.$row['generic_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
else
echo '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';*/

if (($row['generic_status']=='Approved By HOD' || $row['generic_status']=='Approved By Manager' || $row['generic_status']=='Approved By GM' || $row['generic_status']=='Authorized By Admin') && ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin'))
echo '<td>'.$row['generic_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
else
echo '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
}

else if($row['target_end_date'] < $date && ($row['task_status']!='Completed'))
{// FF0033
$total_all = $total_all + 1;
echo '<tr  onclick="toggle(this)" bgcolor="#FF8888">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['task_id'].' onclick="show_details(this)">'.$row['task_id'].'</a>'.'</td>'.'<td width="200">'.$client_name['cust_name'].'</td>'.'<td width="100">'.$task_name.'</td>'.'<td width="70">'.$row['year'].'</td>'.'<td width="57">'.$row['assigned_remark'].'</td>'.'<td width="100">'.$assigned_to.'</td>'.'<td width="100">'.$created_by.'</td>';
echo '<td width="60">'.$row['completion_percentage'].'</td>';
	
/*if ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin')
echo '<td>'.$row['generic_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
else
echo '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';*/

if (($row['generic_status']=='Approved By HOD' || $row['generic_status']=='Approved By Manager' || $row['generic_status']=='Approved By GM' || $row['generic_status']=='Authorized By Admin') && ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin'))
echo '<td>'.$row['generic_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
else
echo '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
}

elseif($row['task_status']!='Completed')
{
$total_all = $total_all + 1;
echo '<tr  onclick="toggle(this)">'.'<td width="40">'.'<a href="#bottom" onmouseover="" value='.$row['task_id'].' onclick="show_details(this)">'.$row['task_id'].'</a>'.'</td>'.'<td width="200">'.$client_name['cust_name'].'</td>'.'<td width="100">'.$task_name.'</td>'.'<td width="70">'.$row['year'].'</td>'.'<td width="57">'.$row['assigned_remark'].'</td>'.'<td width="100">'.$assigned_to.'</td>'.'<td width="100">'.$created_by.'</td>';
echo '<td width="60">'.$row['completion_percentage'].'</td>';
	
/*if ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin')
echo '<td>'.$row['generic_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
else
echo '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';*/

if (($row['generic_status']=='Approved By HOD' || $row['generic_status']=='Approved By Manager' || $row['generic_status']=='Approved By GM' || $row['generic_status']=='Authorized By Admin') && ($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin'))
echo '<td>'.$row['generic_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
else
echo '<td>'.$row['task_status'].'</td>'.'<td width="50">'.$row['task_description'].'</td>'.'</tr>';
}

}

echo '<tr><td colspan="11"><b>Total No. Of Records : '.$total_all.'</b></td></tr>';	
/*
$sql = "SELECT COUNT(task_id) FROM task_master"; 
$rs_result = mysql_query($sql); 
$row = mysql_fetch_row($rs_result); 
$total_records = $row[0]; 
$total_pages = ceil($total_records / 100); 
  
for ($i=1; $i<=$total_pages; $i++) { 
//        echo "<a href='task_dashboard.php?page=".$i."'>".$i.' '."</a> "; 
      echo "<a href='show_task_dashboard_on_search.php?page=".$i."'>".$i.' '."</a> "; 
		}; 
*/
?>
