<?php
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
 $pdf->Cell(190,6,'Address',0,1,'C');

$radio=$_POST['type2'];

$sq1 =mysql_query("select * from customer_master where cust_code='$_POST[txt_cust_no]'");


$pdf->Ln(4);
	   $pdf->SetFont('Arial','',10);
	   $pdf->SetFont('Arial','',8);
	   

if($radio == 'office')
{
$sq1 =mysql_query("select * from customer_master where cust_code='$_POST[txt_cust_no]'");	   
while($m = mysql_fetch_assoc($sq1))
{  

 if($m['address_1']!='')
	  {
	    $str = $str.$m['address_1']."\n";
	  }
	  if($m['address_2']!='')
	  {
	    $str = $str.$m['address_2']."\n";
	  }
	  if($m['address_3']!='')
	  {
	    $str = $str.$m['address_3']."\n";
	  }if($m['address_4']!='')
	  {
	    $str = $str.$m['address_4']."\n";
	  }
	  
       
	  $pdf->SetWidths(array(190));
      srand(microtime()*1000000);	
    
	  $pdf->Row(array($m['cust_name']."\n"."Group No.:".$m['cust_group']."\n".$m['company']."\n".$str.$m['city']."\t"."-".$m['pin_code']));
	  
	  $pdf->SetWidths(array(50,140));
      srand(microtime()*1000000);	
   
	}  
  }
  else if($radio == 'residential')
{
$sq1 =mysql_query("select * from customer_master where cust_code='$_POST[txt_cust_no]'");	   
while($m = mysql_fetch_assoc($sq1))
{  

 if($m['res_address_1']!='')
	  {
	    $str = $str.$m['res_address_1']."\n";
	  }
	  if($m['res_address_2']!='')
	  {
	    $str = $str.$m['res_address_2']."\n";
	  }
	  if($m['res_address_3']!='')
	  {
	    $str = $str.$m['res_address_3']."\n";
	  }if($m['res_address_4']!='')
	  {
	    $str = $str.$m['res_address_4']."\n";
	  }
	  
       
	  $pdf->SetWidths(array(190));
      srand(microtime()*1000000);	
    
	  $pdf->Row(array($m['cust_name']."\n".$str.$m['city']."\t"."-".$m['pin_code']));
	  
	  $pdf->SetWidths(array(50,140));
      srand(microtime()*1000000);	
   
	}  
}
	 $pdf->Output();
?>