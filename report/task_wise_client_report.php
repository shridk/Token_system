<?php
define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=1;
//Table with 20 rows and 4 columns
$id=$_POST['cmb_task1'];
$id2=$_POST['cmb_type'];
$id3=$_POST['cmb_group'];
$id4=$_POST['cmb_status'];
$id5=$_POST['cmb_client_name'];
$id6=$_POST['cmb_task2'];
$id7=$_POST['cmb_task3'];
$id8=$_POST['cmb_task4'];
$task_status = $_POST['cmb_task_status'];

  $pdf->SetFont('Arial','B',12);
  $pdf->Cell(190,6,'Task wise Client Report',0,1,'C');

       $pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);
	   $task_name1='';
	   $sq1 = mysql_query("select * from tasks where task_id='$_POST[cmb_task1]'");
       while($row1 = mysql_fetch_assoc($sq1))
       {
	   $task_name1=$row1['task_name'];
	   }
	   $task_name2='';
	    $sq1 = mysql_query("select * from tasks where task_id='$_POST[cmb_task2]'");
       while($row1 = mysql_fetch_assoc($sq1))
       {
	   $task_name2=$row1['task_name'];
	   }
	   $task_name3='';
	    $sq1 = mysql_query("select * from tasks where task_id='$_POST[cmb_task3]'");
       while($row1 = mysql_fetch_assoc($sq1))
       {
	   $task_name3=$row1['task_name'];
	   }
	   $task_name4='';
	     $sq1 = mysql_query("select * from tasks where task_id='$_POST[cmb_task4]'");
       while($row1 = mysql_fetch_assoc($sq1))
       {
	   $task_name4=$row1['task_name'];
	   }
	   
	   $pdf->SetWidths(array(195));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	   $pdf->Row1(array("$task_name1"." - "."$task_name2"." - "."$task_name3"." - "."$task_name4"));
	   $pdf->SetWidths(array(15,20,45,45,20,30,20));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	   
	   $pdf->Row1(array('Sr.No','Client Code', 'Client Name', 'Address','Contact No','Email','Company'));
	   
    //echo $task_status;
//echo "6".$id6;	
//echo "7".$id7;
//echo "8".$id8;
$count='';
//$queary = "select  distinct (cust_tasks.cust_code),task_id, work_type, cust_group, status, cust_name, address_1, address_2, address_3,address_4, contact_no, email, company from cust_tasks,customer_master where";

$queary = "select (cust_tasks.cust_code) from cust_tasks,customer_master,task_master where 1 ";

/*SELECT cust_code
FROM cust_tasks
WHERE task_id =  '75'
AND cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '62'
AND cust_code
IN (
(
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '67'
AND cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '128'
)
)
)
)
*/

if($id!='Select' &&  $id6=='Select' && $id7=='Select' && $id8=='Select')
{ 
//echo "here1";
$queary="SELECT DISTINCT(cust_tasks.cust_code) FROM cust_tasks,customer_master,task_master WHERE"."  cust_tasks.task_id ='".$id."'";}
else
{  $queary=$queary."and 1 ";}

if($id!='Select' && $id6!='Select' && $id7=='Select' && $id8=='Select')
{ 
//echo "here2";

//$queary=$queary."  task_id ='".$id."' and  task_id ='".$id6."'";}

$queary = "SELECT DISTINCT(cust_tasks.cust_code)
FROM cust_tasks,customer_master,task_master
WHERE cust_tasks.task_id =  '".$id."'
AND cust_tasks.cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '".$id6."'
)";
}
else
{ 
 $queary=$queary."and 1 ";}

if($id!='Select' && $id6!='Select' && $id7!='Select'  && $id8=='Select')
{ 
//echo "here3";
//$queary=$queary."  task_id='".$id."' and task_id='".$id6."' and task_id='".$id7."'";}
$queary = "SELECT DISTINCT(cust_tasks.cust_code)
FROM cust_tasks,customer_master,task_master
WHERE cust_tasks.task_id =  '".$id."'
AND cust_tasks.cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '".$id6."'
AND cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '".$id7."'
)
)";
}
else
{ $queary=$queary."and 1 ";}

if($id!='Select' && $id6!='Select' && $id7!='Select' && $id8!='Select')
{ 
//echo "here4";
//$queary=$queary." task_id='".$id."' and task_id='".$id6."' and task_id='".$id7."' and task_id='".$id8."'";}

$queary = "SELECT DISTINCT(cust_tasks.cust_code)
FROM cust_tasks,customer_master,task_master
WHERE cust_tasks.task_id =  '".$id."'
AND cust_tasks.cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '".$id6."'
AND cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '".$id7."'
AND cust_code
IN (
SELECT cust_code
FROM cust_tasks
WHERE task_id =  '".$id8."'
)
)
)";

}
else
{ $queary=$queary."and 1 ";}



//$queary = "select  distinct (cust_code) from cust_tasks,customer_master where";

/*if($id!='Select' &&  $id6=='Select' && $id7=='Select' && $id8=='Select')
{ 
//echo "here1";
$queary=$queary."  task_id ='".$id."'";}
else
{  $queary;}

if($id!='Select' && $id6!='Select' && $id7=='Select' && $id8=='Select')
{ 
//echo "here2";
$queary=$queary."  task_id ='".$id."' and  task_id ='".$id6."'";}
else
{ 
 $queary;}

if($id!='Select' && $id6!='Select' && $id7!='Select'  && $id8=='Select')
{ 
//echo "here3";
$queary=$queary."  task_id='".$id."' and task_id='".$id6."' and task_id='".$id7."'";}
else
{ $queary;}

if($id!='Select' && $id6!='Select' && $id7!='Select' && $id8!='Select')
{ 
//echo "here4";
$queary=$queary." task_id='".$id."' and task_id='".$id6."' and task_id='".$id7."' and task_id='".$id8."'";}
else
{ $queary;}
*/


if($id2!='Select')
{ $queary=$queary." and work_type='".$id2."'";}
else
{ $queary=$queary." and 1 ";}


if($id3!='Select')
{ $queary=$queary." and cust_group='".$id3."'";}
else
{ $queary=$queary."and 1 ";}

if($id4!='Select')
{ $queary=$queary." and status='".$id4."'";}
else
 {$queary=$queary."and 1 ";}
 
 if($task_status!='Select')
{ $queary=$queary." and task_status!='Completed'";}
else
 {$queary=$queary."and task_status='Completed'";}
 
 if($id5!='Select')
{ $queary=$queary." and customer_master.cust_code='".$id5."'";}
else
 {$queary=$queary."and 1 ";}

$queary=$queary." and cust_tasks.cust_code=customer_master.cust_code and customer_master.cust_code=task_master.cust_code order by cust_name ";

//echo $queary;

$sq = mysql_query($queary);
while($row = mysql_fetch_assoc($sq))
{
$num_rows = mysql_num_rows($sq);
$count=$num_rows;

$sq1 = mysql_query("select * from customer_master where cust_code='$row[cust_code]'");
while($r1 = mysql_fetch_assoc($sq1))
{
$pdf->SetWidths(array(15,20,45,45,20,30,20));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	 
	 
	   
	   $pdf->SetFont('Arial','',9);
	  // $pdf->Row(array("$i",$row3['cust_code'], $row3['cust_name'], $row3['address_1'].$row3['address_2'].$row3['address_3'].$row3['address_4'],$row3['contact_no'],$row3['email'])); 
	   $pdf->Row(array("$i",$row['cust_code'], $r1['cust_name'], $r1['address_1'].$r1['address_2'].$r1['address_3'].$r1['address_4'],$r1['contact_no'],$r1['email'],$r1['company'])); 
	  }
	    $i=$i+1;
	   }
	 
	  	 
	 $pdf->Output();
?>