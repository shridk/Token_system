<?php
define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=0;
//Table with 20 rows and 4 columns


$input_type=$_POST['txt_input_type'];
$task_status=$_POST['txt_task_status'];
$assigned_to=$_POST['cmb_assigned_to'];
$created_by=$_POST['cmb_created_by'];
$inpute_id=$_POST['cmb_inpute_id'];
$client_code=$_POST['cmb_client_name'];
$tasks_from_task=$_POST['cmb_task_from_tasks'];
$percentage_filter=$_POST['cmb_perc'];
$period_from=$_POST['cmb_period_from'];
$period_to=$_POST['cmb_period_to'];
$year=$_POST['cmb_year'];
$user_role=$_POST['txt_user_role'];
$emp_number=$_POST['txt_emp_number'];



  $pdf->SetFont('Arial','B',12);
  $pdf->Cell(195,6,'Task List',0,1,'C');

       $pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);   
	
	   $pdf->SetWidths(array(12,15,40,23,18,15,20,20,13,17));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	   
	   $pdf->Row1(array('Sr.No','Task Id', 'Client Name', 'Task', 'Year','Input Id','Assigned to','Created By','Completion %','Status'));

$queary = "select * from task_master where task_status!='Deleted' and ";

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
	{	$queary=$queary." and task_status='".$task_status."'";		}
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


if ($user_role=='Department head' || $user_role=='Manager' || $user_role=='General Manager' || $user_role=='Admin')
{}
else
{ $queary=$queary." and (created_by='".$emp_number."' or assigned_to='".$emp_number."')";}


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
  $queary = $queary." and (target_end_date>='$period_from' and target_end_date<='$period_to')";
}

//echo $queary;

$sq = mysql_query("$queary");
$total1 =0;
$total2 =0;
$total3 =0;
$total4 =0;
$total_all =0;

while($row = mysql_fetch_assoc($sq))
{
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
{	$task_name = '';	}



$sq_client_name = mysql_query("select cust_name from customer_master where cust_code='$row[cust_code]'");
$client_name = mysql_fetch_assoc($sq_client_name);

	
$total_all = $total_all + 1;
  		
			    if($task_status=='Approved By HOD' || $task_status=='Approved By Manager' || $task_status=='Approved By GM' || $task_status=='Authorized By Admin')
				{
				$status = $row['generic_status'];
				}
				else 
				{ 
				$status= $row['task_status'];
				}
				$i=$i+1;
       			$pdf->SetWidths(array(12,15,40,23,18,15,20,20,13,17));
       			srand(microtime()*1000000);	
       			$pdf->SetFont('Arial','',9);	   
	   			$pdf->Row(array($i, $row['task_id'], $client_name['cust_name'], $task_name, $row['year'],$row['input_type_id'],$assigned_to,$created_by,$row['completion_percentage'],$status));
		
	}
       
 $pdf->Output();
?>