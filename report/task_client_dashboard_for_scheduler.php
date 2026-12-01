<?php
define('FPDF_FONTPATH', 'font/');
require('mc_table.php');

$pdf=new PDF_MC_Table();
$pdf->Open();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);
$i=1;
//Table with 20 rows and 4 columns

  $pdf->SetFont('Arial','B',12);
  $pdf->Cell(190,6,'Task wise Client Report',0,1,'C');

       $pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','B',9);
	   $sq1 = mysql_query("select * from tasks where task_id='$_POST[cmb_task]'");
       while($row1 = mysql_fetch_assoc($sq1))
       {
	   $task_name=$row1['task_name'];
	   }
	   
	   $pdf->SetWidths(array(195));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	   $pdf->Row1(array("$task_name"));
	   $pdf->SetWidths(array(15,20,45,45,20,30,20));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	   
	   $pdf->Row1(array('Sr.No','Client Code', 'Client Name', 'Address','Contact No','Email','Company'));
	   
      $queary = "select * from cust_tasks,customer_master where task_id='$_POST[cmb_task]'";

     if($_POST['cmb_type']!='Select')
     { 
	 $queary=$queary." and work_type='$_POST[cmb_type]'";
	 }
     else
     { 
	 $queary=$queary."and 1 ";
	 }
     if($_POST['cmb_group']!='Select')
     { 
	 $queary=$queary." and cust_group='$_POST[cmb_group]'";
	 }
     else
     { 
	 $queary=$queary."and 1 ";
	 }
     if($_POST['cmb_status']!='Select')
     { 
	 $queary=$queary." and status='$_POST[cmb_status]'";
	 }
     else
     { 
	 $queary=$queary."and 1 ";
	 }

     $queary=$queary." and cust_tasks.cust_code=customer_master.cust_code order by cust_name";
     $sq = mysql_query($queary);
	 
	   //$sq = mysql_query("select * from cust_tasks,customer_master where task_id='$_POST[cmb_task]' and work_type='$_POST[cmb_type]' and  status<>'Inactive' and       cust_tasks.cust_code=customer_master.cust_code order by cust_name");
       while($row = mysql_fetch_assoc($sq))
       {
     
	   $pdf->SetWidths(array(15,20,45,45,20,30,20));
       srand(microtime()*1000000);	
       $pdf->SetFont('Arial','B',9);
	 
	 
	  // $sq3 =mysql_query("select * from customer_master where cust_code ='$row[cust_code]' order by cust_name");
      // while($row3 = mysql_fetch_assoc($sq3))
      // {
	   $pdf->SetFont('Arial','',9);
	  // $pdf->Row(array("$i",$row3['cust_code'], $row3['cust_name'], $row3['address_1'].$row3['address_2'].$row3['address_3'].$row3['address_4'],$row3['contact_no'],$row3['email'])); 
	   $pdf->Row(array("$i",$row['cust_code'], $row['cust_name'], $row['address_1'].$row['address_2'].$row['address_3'].$row['address_4'],$row['contact_no'],$row['email'],$row['company'])); 
	  // }
	    $i=$i+1;
	   }
	 
	  	 
	 $pdf->Output();
?>