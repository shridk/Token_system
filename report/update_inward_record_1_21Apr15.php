<?php include("../model/Model.php"); 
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
$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Inward Record - Customer copy',0,1,'C');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
function total()

			{
		
			if (document.getElementById("txt_sales_book_file_qty").value=='')
			{
			document.getElementById("txt_sales_book_file_qty").value = 0;
			}
			if (document.getElementById("txt_sales_flat_file_qty").value=='')
			{
			document.getElementById("txt_sales_flat_file_qty").value = 0;
			}
			if (document.getElementById("txt_sales_box_file_qty").value=='')
			{
			document.getElementById("txt_sales_box_file_qty").value = 0;
			}
			
			if (document.getElementById("txt_purchase_flat_file_qty").value=='')
			{
			document.getElementById("txt_purchase_flat_file_qty").value = 0;
			}
			
			if (document.getElementById("txt_purchase_box_file_qty").value=='')
			{
			document.getElementById("txt_purchase_box_file_qty").value = 0;
			}
			if (document.getElementById("txt_bank_statment_folder_qty").value=='')
			{
			document.getElementById("txt_bank_statment_folder_qty").value = 0;
			}
			
			if (document.getElementById("txt_bank_statment_pass_book_qty").value=='')
			{
			document.getElementById("txt_bank_statment_pass_book_qty").value = 0;
			}
			
			if (document.getElementById("txt_bank_statment_flat_file_qty").value=='')
			{
			document.getElementById("txt_bank_statment_flat_file_qty").value = 0;
			}
			
			if (document.getElementById("txt_loan_statment_folder_qty").value=='')
			{
			document.getElementById("txt_loan_statment_folder_qty").value = 0;
			}
			
			if (document.getElementById("txt_loan_statment_flat_file_qty").value=='')
			{
			document.getElementById("txt_loan_statment_flat_file_qty").value = 0;
			}
			
			if (document.getElementById("txt_expenses_flat_file_qty").value=='')
			{
			document.getElementById("txt_expenses_flat_file_qty").value = 0;
			}
			
			
			if (document.getElementById("txt_expenses_box_file_qty").value=='')
			{
			document.getElementById("txt_expenses_box_file_qty").value = 0;
			}
			
			if (document.getElementById("txt_other_file_qty1").value=='')
			{
			document.getElementById("txt_other_file_qty1").value = 0;
			}
			if (document.getElementById("txt_other_file_qty2").value=='')
			{
			document.getElementById("txt_other_file_qty2").value = 0;
			}
			if (document.getElementById("txt_other_file_qty3").value=='')
			{
			document.getElementById("txt_other_file_qty3").value = 0;
			}
			if (document.getElementById("txt_other_file_qty4").value=='')
			{
			document.getElementById("txt_other_file_qty4").value = 0;
			}
			
			if (document.getElementById("txt_other_file_qty5").value=='')
			{
			document.getElementById("txt_other_file_qty5").value = 0;
			}
			
			if (document.getElementById("txt_other_file_qty6").value=='')
			{
			document.getElementById("txt_other_file_qty6").value = 0;
			}
			
document.getElementById("txt_total_qty").value = 
			   parseFloat(document.getElementById("txt_sales_book_file_qty").value) + 
			   parseFloat(document.getElementById("txt_sales_flat_file_qty").value) + 
			   parseFloat(document.getElementById("txt_sales_box_file_qty").value) +
			   
			   parseFloat(document.getElementById("txt_purchase_flat_file_qty").value)+
			   parseFloat(document.getElementById("txt_purchase_box_file_qty").value)+
			   
			   parseFloat(document.getElementById("txt_bank_statment_folder_qty").value)+
			   parseFloat(document.getElementById("txt_bank_statment_pass_book_qty").value)+
			   parseFloat(document.getElementById("txt_bank_statment_flat_file_qty").value)+	
			   
			   
			   parseFloat(document.getElementById("txt_loan_statment_folder_qty").value)+
			   parseFloat(document.getElementById("txt_loan_statment_flat_file_qty").value)+
			   
			   parseFloat(document.getElementById("txt_expenses_flat_file_qty").value)+
			   parseFloat(document.getElementById("txt_expenses_box_file_qty").value)+
			   
			   parseFloat(document.getElementById("txt_other_file_qty1").value)+
			   parseFloat(document.getElementById("txt_other_file_qty2").value)+
			   parseFloat(document.getElementById("txt_other_file_qty3").value)+
			   parseFloat(document.getElementById("txt_other_file_qty4").value)+
			   parseFloat(document.getElementById("txt_other_file_qty5").value)+
			   parseFloat(document.getElementById("txt_other_file_qty6").value);
			   	
			if (document.getElementById("txt_sales_book_file_qty").value==0)
			{
			document.getElementById("txt_sales_book_file_qty").value = '';
			}
			if (document.getElementById("txt_sales_flat_file_qty").value==0)
			{
			document.getElementById("txt_sales_flat_file_qty").value = '';
			}
			if (document.getElementById("txt_sales_box_file_qty").value==0)
			{
			document.getElementById("txt_sales_box_file_qty").value = '';
			}
			
			if (document.getElementById("txt_purchase_flat_file_qty").value==0)
			{
			document.getElementById("txt_purchase_flat_file_qty").value = '';
			}
			
			if (document.getElementById("txt_purchase_box_file_qty").value==0)
			{
			document.getElementById("txt_purchase_box_file_qty").value = '';
			}
			if (document.getElementById("txt_bank_statment_folder_qty").value==0)
			{
			document.getElementById("txt_bank_statment_folder_qty").value = '';
			}
			
			if (document.getElementById("txt_bank_statment_pass_book_qty").value==0)
			{
			document.getElementById("txt_bank_statment_pass_book_qty").value = '';
			}
			
			if (document.getElementById("txt_bank_statment_flat_file_qty").value==0)
			{
			document.getElementById("txt_bank_statment_flat_file_qty").value = '';
			}
			
			if (document.getElementById("txt_loan_statment_folder_qty").value==0)
			{
			document.getElementById("txt_loan_statment_folder_qty").value = '';
			}
			
			if (document.getElementById("txt_loan_statment_flat_file_qty").value==0)
			{
			document.getElementById("txt_loan_statment_flat_file_qty").value = '';
			}
			
			if (document.getElementById("txt_expenses_flat_file_qty").value==0)
			{
			document.getElementById("txt_expenses_flat_file_qty").value = '';
			}
			
			
			if (document.getElementById("txt_expenses_box_file_qty").value==0)
			{
			document.getElementById("txt_expenses_box_file_qty").value ='';
			}
			
			if (document.getElementById("txt_other_file_qty1").value==0)
			{
			document.getElementById("txt_other_file_qty1").value = '';
			}
			if (document.getElementById("txt_other_file_qty2").value==0)
			{
			document.getElementById("txt_other_file_qty2").value = '';
			}
			if (document.getElementById("txt_other_file_qty3").value==0)
			{
			document.getElementById("txt_other_file_qty3").value = '';
			} 	
			
			if (document.getElementById("txt_other_file_qty4").value==0)
			{
			document.getElementById("txt_other_file_qty4").value = '';
			} 
			
			if (document.getElementById("txt_other_file_qty5").value==0)
			{
			document.getElementById("txt_other_file_qty5").value = '';
			} 
			
			if (document.getElementById("txt_other_file_qty6").value==0)
			{
			document.getElementById("txt_other_file_qty6").value = '';
			}     
			}
			
			
</script>
<script type="text/javascript">
	
function btn_printenable(form)
{
var objA1 = document.getElementById('btn_update_inward_record');
var objA2 = document.getElementById('btn_post_to_stock');

var a = document.getElementById('txt_inward_no').value;
var b = document.getElementById('txt_token_no').value;
var c = document.getElementById('txt_receiver_name').value;
var d = document.getElementById('txt_c_b_no').value;

 if(a!='' && b!='Select' && c!='Select' && d!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
}
}
	
	function btn_enableshowdetails()
		{
		 var a = document.getElementById('btn_post_to_stock');
		 
		
		  a.disabled = true;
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
	
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Inward Record</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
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
                                                <?php //include('generic_logout.php'); ?>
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
	//			 include('read_xml_roles.php');
		//		 $link = new roles_xml();
			//	 $link->displaylinks();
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
                                        <h2 class="art-postheader"><center>Update Inward Record</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
<?php
$sq = mysql_query("select * from inward_record where inward_no='$_POST[txt_inward_no]'");
while($row = mysql_fetch_assoc($sq))
{
if($row['sales_book_file_qty']==0 )
{
$row['sales_book_file_qty']='';
}
if($row['sales_flat_file_qty']==0 )
{
$row['sales_flat_file_qty']='';
}
if($row['sales_box_file_qty']==0 )
{
$row['sales_box_file_qty']='';
}
if($row['purchase_flat_file_qty']==0 )
{
$row['purchase_flat_file_qty']='';
}
if($row['purchase_box_file_qty']==0 )
{
$row['purchase_box_file_qty']='';
}
if($row['bank_statment_folder_qty']==0 )
{
$row['bank_statment_folder_qty']='';
}
if($row['bank_statment_pass_book_qty']==0 )
{
$row['bank_statment_pass_book_qty']='';
}
if($row['bank_statment_flat_file_qty']==0 )
{
$row['bank_statment_flat_file_qty']='';
}
if($row['loan_statment_folder_qty']==0 )
{
$row['loan_statment_folder_qty']='';
}
if($row['loan_statment_flat_file_qty']==0 )
{
$row['loan_statment_flat_file_qty']='';
}
if($row['expenses_flat_file_qty']==0 )
{
$row['expenses_flat_file_qty']='';
}
if($row['expenses_box_file_qty']==0 )
{
$row['expenses_box_file_qty']='';
}
if($row['other_file_qty1']==0 )
{
$row['other_file_qty1']='';
}
if($row['other_file_qty2']==0 )
{
$row['other_file_qty2']='';
}

if($row['other_file_qty3']==0 )
{
$row['other_file_qty3']='';
}
if($row['other_file_qty4']==0 )
{
$row['other_file_qty4']='';
}
if($row['other_file_qty5']==0 )
{
$row['other_file_qty5']='';
}
if($row['other_file_qty6']==0 )
{
$row['other_file_qty6']='';
}

 $pdf->SetWidths(array(190));
      srand(microtime()*1000000);	
    $pdf->SetFont('Arial','',9);
	  //$pdf->Row1(array('Particulars'));
	  
?>
<form action="../report/update_inward_record_1.php" name="frm_inward_record"  method="post" target="_blank">
<table width="700">
<tr><td><b>Inward No.<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_inward_no" id="txt_inward_no" value="<?php echo $row['inward_no'] ?>" readonly="readonly"/>
</td><td><b>Date</b></td><td><input type="text" name="txt_date" id="txt_date" value="<?php echo $row['date'] ?>" /><button id="f_btn1" disabled="disabled">...</button></td></tr>
<tr><td><b>Token No.<font color="#FF0000">*</font></b></td><td colspan="4">
<input type="text" name="txt_token_no" id="txt_token_no" value="<?php echo $row['token_no']; ?>" disabled="disabled" />
</td></tr>
<tr><td><b>C/B/No.<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_c_b_no" id="txt_c_b_no" value="<?php echo $row['c_b_no'] ?>"  /></td>
<td><b>C/B/No.</b></td><td colspan="3"><input type="text" name="txt_cupboard_location" id="txt_cupboard_location" size="20" value="<?php echo $row['cupboard_location'] ?>"  /></td></tr>
<?php
$sq4= "select * from client_info where token_no='$row[token_no]'";
$result = mysql_query($sq4);
while($row4 = mysql_fetch_array($result)) 
{
$client_name = $row4['client_name'];
$company_name = $row4['company'];
 ?>
<tr><td><b>Client Name</b></td><td>
<input type="text" name="txt_client_name_duplicate" id="txt_client_name_duplicate" value="<?php echo $row4['client_name']; ?>" title="<?php echo $row4['client_name']; ?>" disabled="disabled" />
<input type="text" name="txt_client_name" id="txt_client_name" value="<?php echo $row['cust_code']; ?>" style="display:none"  />


</td><td><b>Company Name</b></td><td><input type="text" name="txt_company_name" id="txt_company_name" disabled="disabled" value="<?php echo $row4['company']  ?>" title="<?php echo $row4['company']  ?>" /></td></tr>
<?php 
}


$sq5= "select * from emp where emp_no='$row[reciver]' and  status<>'disabled'";
$result = mysql_query($sq5);
while($row5 = mysql_fetch_array($result)) 
{
 ?>

<tr><td><b>Receiver Name<font color="#FF0000">*</font></b></td><td><select name="txt_receiver_name" id="txt_receiver_name" style="width:150px;" >
<option selected="selected" value="<?php $row5['emp_no']  ?>"><?php echo $row5['emp_name'] ?></option>
<?php



echo "<option selected='selected' value='$row5[emp_no]'>$row5[emp_name]</option>";
$sq3= "select * from emp where  status<>'disabled'";
$result = mysql_query($sq3);
while($row3 = mysql_fetch_array($result)) 
{
echo "<option value='$row3[emp_no]'>$row3[emp_name]</option>";
}

?>
</select>
<?php }?>
<?php
$sq6= "select * from client_info where token_no='$row[token_no]'";
$result = mysql_query($sq6);
while($row6 = mysql_fetch_array($result)) 
{
?>
</td><td><b>Visitor Name</b></td><td><input type="text" name="txt_visitor_name" id="txt_visitor_name" disabled="disabled" value="<?php echo $row6['visitors_name'] ?>" title="<?php echo $row6['visitors_name'] ?>" /></td>
<?php 
$visitors_name = $row6['visitors_name'];
}

?>
</tr>
</table>
<table width="700">
<tr><td colspan="2"><center><b>Particulars</b></center></td><td colspan="3"><center><b>Qty</b></center></td><td><center><b>Period</b></center></td><td><center><b>Remark</b></center></td></tr>

<tr><td rowspan="3"><br /><br /><label><b>Sales:</b></label></td><td>Book</td><td colspan="3"><center><input type="text" name="txt_sales_book_file_qty" id="txt_sales_book_file_qty" size="10" value="<?php echo $row['sales_book_file_qty'] ?>" onkeyup="total()" /></center></td>
<td><center><input type="text" name="txt_sales_book_file_period" id="txt_sales_book_file_period" size="10" value="<?php echo $row['sales_book_file_period'] ?>"  /></center></td>
<td><center><input type="text" name="txt_sales_book_file_remark" id="txt_sales_book_file_remark" size="10" value="<?php echo $row['sales_book_file_remark'] ?>"  /></center></td></tr>

</tr>

<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_sales_flat_file_qty" id="txt_sales_flat_file_qty" size="10"  value="<?php echo $row['sales_flat_file_qty'] ?>" onkeyup="total()" /></center></td>
<td><center><input type="text" name="txt_sales_flat_file_period" id="txt_sales_flat_file_period" size="10"  value="<?php echo $row['sales_flat_file_period'] ?>"  /></center></td>
<td><center><input type="text" name="txt_sales_flat_file_remark" id="txt_sales_flat_file_remark" size="10"  value="<?php echo $row['sales_flat_file_remark'] ?>" /></center></td>

</tr>

<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_sales_box_file_qty" id="txt_sales_box_file_qty" size="10" value="<?php echo $row['sales_box_file_qty'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_sales_box_file_period" id="txt_sales_box_file_period" size="10" value="<?php echo $row['sales_box_file_period'] ?>"   /></center></td>
<td><center><input type="text" name="txt_sales_box_file_remark" id="txt_sales_box_file_remark" size="10" value="<?php echo $row['sales_box_file_remark'] ?>"   /></center></td></tr>



<tr><td rowspan="2"><br /><label><b>Purchase:</b></label></td><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_purchase_flat_file_qty" id="txt_purchase_flat_file_qty" size="10" value="<?php echo $row['purchase_flat_file_qty'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_purchase_flat_file_period" id="txt_purchase_flat_file_period" size="10" value="<?php echo $row['purchase_flat_file_period'] ?>" /></center></td>
<td><center><input type="text" name="txt_purchase_flat_file_remark" id="txt_purchase_flat_file_remark" size="10" value="<?php echo $row['purchase_flat_file_remark'] ?>" /></center></td></tr>


<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_purchase_box_file_qty" id="txt_purchase_box_file_qty" size="10" value="<?php echo $row['purchase_box_file_qty'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_purchase_box_file_period" id="txt_purchase_box_file_period" size="10" value="<?php echo $row['purchase_box_file_period'] ?>" /></center></td>
<td><center><input type="text" name="txt_purchase_box_file_remark" id="txt_purchase_box_file_remark" size="10" value="<?php echo $row['purchase_box_file_remark'] ?>" /></center></td></tr>



<tr><td rowspan="3"><br /><br /><label><b>Bank Statment:</b></label></td><td>Folder</td><td colspan="3"><center><input type="text" name="txt_bank_statment_folder_qty" id="txt_bank_statment_folder_qty" size="10"  value="<?php echo $row['bank_statment_folder_qty'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_folder_period" id="txt_bank_statment_folder_period" size="10" value="<?php echo $row['bank_statement_folder_period'] ?>" /></center></td>
<td><center><input type="text" name="txt_bank_statment_folder_remark" id="txt_bank_statment_folder_remark" size="10" value="<?php echo $row['bank_statement_folder_remark'] ?>" /></center></td></tr>


<tr><td>Pass Book</td><td colspan="3"><center><input type="text" name="txt_bank_statment_pass_book_qty" id="txt_bank_statment_pass_book_qty" size="10" value="<?php echo $row['bank_statment_pass_book_qty'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_pass_book_period" id="txt_bank_statment_pass_book_period" size="10" value="<?php echo $row['bank_statement_pass_book_period'] ?>"    /></center></td>
<td><center><input type="text" name="txt_bank_statment_pass_book_remark" id="txt_bank_statment_pass_book_remark" size="10" value="<?php echo $row['bank_statement_pass_book_remark'] ?>"  /></center></td>
</tr>


<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_bank_statment_flat_file_qty" id="txt_bank_statment_flat_file_qty" size="10" value="<?php echo $row['bank_statment_flat_file_qty'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_flat_file_period" id="txt_bank_statment_flat_file_period" size="10" value="<?php echo $row['bank_statement_flat_file_period'] ?>"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_flat_file_remark" id="txt_bank_statment_flat_file_remark" size="10" value="<?php echo $row['bank_statement_flat_file_remark'] ?>" /></center></td>
</tr>



<tr><td rowspan="2"><br /><label><b>Loan Statment:</b></label></td><td>Folder</td><td colspan="3"><center><input type="text" name="txt_loan_statment_folder_qty" id="txt_loan_statment_folder_qty" size="10"  value="<?php echo $row['loan_statment_folder_qty'] ?>"  onkeyup="total()" /></center></td>
<td><center><input type="text" name="txt_loan_statment_folder_period" id="txt_loan_statment_folder_period" size="10" value="<?php echo $row['loan_statement_folder_period'] ?>" /></center></td>
<td><center><input type="text" name="txt_loan_statment_folder_remark" id="txt_loan_statment_folder_remark" size="10" value="<?php echo $row['loan_statement_folder_remark'] ?>"  /></center></td>
</tr>



<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_loan_statment_flat_file_qty" id="txt_loan_statment_flat_file_qty" size="10"  value="<?php echo $row['loan_statment_flat_file_qty'] ?>" onkeyup="total()"   /></center></td>
<td><center><input type="text" name="txt_loan_statment_flat_file_period" id="txt_loan_statment_flat_file_period" size="10"  value="<?php echo $row['loan_statement_flat_file_period'] ?>" /></center></td>
<td><center><input type="text" name="txt_loan_statment_flat_file_remark" id="txt_loan_statment_flat_file_remark" size="10"  value="<?php echo $row['loan_statement_flat_file_remark'] ?>" /></center></td></tr>



<tr><td rowspan="2"><br /><label><b>Expenses:</b></label></td><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_expenses_flat_file_qty" id="txt_expenses_flat_file_qty" size="10" value="<?php echo $row['expenses_flat_file_qty'] ?>" onkeyup="total()" /></center></td>
<td><center><input type="text" name="txt_expenses_flat_file_period" id="txt_expenses_flat_file_period" size="10" value="<?php echo $row['expenses_flat_file_period'] ?>"  /></center></td>
<td><center><input type="text" name="txt_expenses_flat_file_remark" id="txt_expenses_flat_file_remark" size="10" value="<?php echo $row['expenses_flat_file_remark'] ?>" /></center></td></tr>


<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_expenses_box_file_qty" id="txt_expenses_box_file_qty" size="10" value="<?php echo $row['expenses_box_file_qty'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_expenses_box_file_period" id="txt_expenses_box_file_period" size="10" value="<?php echo $row['expenses_box_file_period'] ?>" /></center></td>
<td><center><input type="text" name="txt_expenses_box_file_remark" id="txt_expenses_box_file_remark" size="10"  value="<?php echo $row['expenses_box_file_remark'] ?>" /></center></td></tr>





<tr><td rowspan="6"><br /><br /><br /><br /><label><b>Other:</b></label></td><td><input type="text" name="txt_other_file_name1" id="txt_other_file_name1" value="<?php echo $row['other_file_name1'] ?>" /></td><td colspan="3"><center><input type="text" name="txt_other_file_qty" id="txt_other_file_qty1" size="10" value="<?php echo $row['other_file_qty1'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_other_file_period1" id="txt_other_file_period1" size="10" value="<?php echo $row['other_file_period1'] ?>" /></center></td>
<td><center><input type="text" name="txt_other_file_remark1" id="txt_other_file_remark1" size="10"  value="<?php echo $row['other_file_remark1'] ?>" /></center></td></tr>



<tr><td><input type="text" name="txt_other_file_name2" id="txt_other_file_name2" value="<?php echo $row['other_file_name2'] ?>" /></td><td colspan="3"><center><input type="text" name="txt_other_file_qty2" id="txt_other_file_qty2" size="10" value="<?php echo $row['other_file_qty2'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_other_file_period2" id="txt_other_file_period2" size="10" value="<?php echo $row['other_file_period2'] ?>"  /></center></td>
<td><center><input type="text" name="txt_other_file_remark2" id="txt_other_file_remark2" size="10" value="<?php echo $row['other_file_remark2'] ?>" /></center></td>
</tr>



<tr><td><input type="text" name="txt_other_file_name3" id="txt_other_file_name3" value="<?php echo $row['other_file_name3'] ?>" /></td><td colspan="3"><center><input type="text" name="txt_other_file_qty3" id="txt_other_file_qty3" size="10" value="<?php echo $row['other_file_qty3'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_other_file_period3" id="txt_other_file_period3" size="10" value="<?php echo $row['other_file_period3'] ?>" /></center></td>
<td><center><input type="text" name="txt_other_file_remark3" id="txt_other_file_remark3" size="10" value="<?php echo $row['other_file_remark3'] ?>" /></center></td>
</tr>

<tr><td><input type="text" name="txt_other_file_name4" id="txt_other_file_name4" value="<?php echo $row['other_file_name4'] ?>" /></td><td colspan="3"><center><input type="text" name="txt_other_file_qty4" id="txt_other_file_qty4" size="10" value="<?php echo $row['other_file_qty4'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_other_file_period4" id="txt_other_file_period4" size="10" value="<?php echo $row['other_file_period4'] ?>" /></center></td>
<td><center><input type="text" name="txt_other_file_remark4" id="txt_other_file_remark4" size="10" value="<?php echo $row['other_file_remark4'] ?>" /></center></td>
</tr>


<tr><td><input type="text" name="txt_other_file_name5" id="txt_other_file_name5" value="<?php echo $row['other_file_name5'] ?>" /></td><td colspan="3"><center><input type="text" name="txt_other_file_qty5" id="txt_other_file_qty5" size="10" value="<?php echo $row['other_file_qty5'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_other_file_period5" id="txt_other_file_period5" size="10" value="<?php echo $row['other_file_period5'] ?>" /></center></td>
<td><center><input type="text" name="txt_other_file_remark5" id="txt_other_file_remark5" size="10" value="<?php echo $row['other_file_remark5'] ?>" /></center></td>
</tr>


<tr><td><input type="text" name="txt_other_file_name6" id="txt_other_file_name6" value="<?php echo $row['other_file_name6'] ?>" /></td><td colspan="3"><center><input type="text" name="txt_other_file_qty6" id="txt_other_file_qty6" size="10" value="<?php echo $row['other_file_qty6'] ?>" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_other_file_period6" id="txt_other_file_period6" size="10" value="<?php echo $row['other_file_period6'] ?>" /></center></td>
<td><center><input type="text" name="txt_other_file_remark6" id="txt_other_file_remark6" size="10" value="<?php echo $row['other_file_remark6'] ?>" /></center></td>
</tr>



<tr><td></td><td><b>Total</b><input type="button" name="btn_total" value="Total" onclick="total()" /></td>
<td colspan="5"><input type="text" name="txt_total_qty" id="txt_total_qty" size="10"  value="<?php echo $row['total_qty'] ?>"  style="margin:0px 18px" /></td></tr>

<tr><td colspan="8"><center><input type="button" name="btn_update_inward_record" id="btn_update_inward_record" value="Update" onclick="btn_printenable(this.form)" /><input type="button" name="btn_post_to_stock" id="btn_post_to_stock" value="Post to File Stock" disabled="disabled" onclick="btn_enableshowdetails(this.form)" />
<input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" /><input type="submit" name="btn_print" id="btn_print" value="Print" /></center></td></tr>

</table>

</form>
<?php 
	 $pdf->SetWidths(array(20,20,20,30,20,20,30,30));
      srand(microtime()*1000000);	
$pdf->Row(array('Inward No.', $row['inward_no'], 'Date', $row['date'],'Token No.',$row['token_no'],'Visitor Name', $visitors_name));
	  $pdf->SetWidths(array(20,70,30,70));

	  $pdf->Row(array('C/B/No.', $row['c_b_no'], 'C/B/No.', $row['cupboard_location']));
	  $pdf->Row(array('Client Name ', $client_name, 'Company Name', $company_name));


$pdf->SetWidths(array(30,40,10,20,90));

$pdf->SetFont('Arial','B',9);

$pdf->Row(array('', 'Particulars', 'Qty','Period','Remark'));
    $pdf->SetFont('Arial','',9);

	$pdf->Row(array('Sales:', 'Book', $row['sales_book_file_qty'],$row['sales_book_file_period'],$row['sales_book_file_remark']));
$pdf->Row(array('', 'Flat File', $row['sales_flat_file_qty'],$row['sales_flat_file_period'],$row['sales_flat_file_remark']));
$pdf->Row(array('', 'Box File', $row['sales_box_file_qty'],$row['sales_box_file_period'],$row['sales_box_file_remark']));

$pdf->Row(array('Purchase:', 'Flat File', $row['purchase_flat_file_qty'],$row['purchase_flat_file_period'],$row['purchase_flat_file_remark']));
$pdf->Row(array('', 'Box File', $row['purchase_box_file_qty'],$row['purchase_box_file_period'],$row['purchase_box_file_remark']));

$pdf->Row(array('Bank Statment:', 'Folder', $row['bank_statment_folder_qty'],$row['bank_statement_folder_period'],$row['bank_statement_folder_remark']));
$pdf->Row(array('', 'Pass Book', $row['bank_statment_pass_book_qty'],$row['bank_statement_pass_book_period'],$row['bank_statement_pass_book_remark']));
$pdf->Row(array('', 'Flat File', $row['bank_statment_flat_file_qty'],$row['bank_statement_flat_file_period'],$row['bank_statement_flat_file_remark']));

$pdf->Row(array('Loan Statement:', 'Folder', $row['loan_statment_folder_qty'],$row['loan_statement_folder_period'],$row['loan_statement_folder_remark']));
$pdf->Row(array('', 'Flat File', $row['loan_statment_flat_file_qty'],$row['loan_statement_flat_file_period'],$row['loan_statement_flat_file_remark']));

$pdf->Row(array('Expenses:', 'Flat File', $row['expenses_flat_file_qty'],$row['expenses_flat_file_period'],$row['expenses_flat_file_remark']));
$pdf->Row(array('', 'Box File', $row['expenses_box_file_qty'],$row['expenses_box_file_period'],$row['expenses_box_file_remark']));

if($row['other_file_name1']){
	$pdf->Row(array('Other:',$row['other_file_name1'] , $row['other_file_qty1'],$row['other_file_period1'],$row['other_file_remark1']));
}
else{
	$pdf->Row(array('Other:','','','',''));
}

if($row['other_file_name2']){
	$pdf->Row(array('',$row['other_file_name2'] , $row['other_file_qty2'],$row['other_file_period2'],$row['other_file_remark2']));
	if($row['other_file_name3']){
		$pdf->Row(array('',$row['other_file_name3'] , $row['other_file_qty3'],$row['other_file_period3'],$row['other_file_remark3']));
		if($row['other_file_name4']){
			$pdf->Row(array('',$row['other_file_name4'] , $row['other_file_qty4'],$row['other_file_period4'],$row['other_file_remark4']));
			if($row['other_file_name5']){
				$pdf->Row(array('',$row['other_file_name5'] , $row['other_file_qty5'],$row['other_file_period5'],$row['other_file_remark5']));
				if($row['other_file_name6']){
					$pdf->Row(array('',$row['other_file_name6'] , $row['other_file_qty6'],$row['other_file_period6'],$row['other_file_remark6']));
				}
			}
		}
	}
}
else{
//	$pdf->Row(array('','','','',''));
}

$pdf->SetWidths(array(30,40,120));
$pdf->Row(array('','Total',$row['total_qty']));

$pdf->SetFont('Arial','B',12);
// $pdf->Cell(190,6,'',0,1,'C');
 $pdf->Cell(190,6,'----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------',0,1,'C');
 //$pdf->Cell(190,6,'',0,1,'C');

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,6,'Inward Record - Customer copy',0,1,'C');
 $pdf->SetWidths(array(190));
      srand(microtime()*1000000);	
    $pdf->SetFont('Arial','',9);
	  //$pdf->Row1(array('Particulars'));
	 
	 $pdf->SetWidths(array(20,20,20,30,20,20,30,30));
      srand(microtime()*1000000);	
$pdf->Row(array('Inward No.', $row['inward_no'], 'Date', $row['date'],'Token No.',$row['token_no'],'Visitor Name', $visitors_name));

	  $pdf->SetWidths(array(20,70,30,70));

	  $pdf->Row(array('C/B/No.', $row['c_b_no'], 'C/B/No.', $row['cupboard_location']));
$pdf->Row(array('Client Name ', $client_name, 'Company Name', $company_name));

$pdf->SetWidths(array(30,40,10,20,90));

$pdf->SetFont('Arial','B',9);

$pdf->Row(array('', 'Particulars', 'Qty','Period','Remark'));
    $pdf->SetFont('Arial','',9);

	$pdf->Row(array('Sales:', 'Book', $row['sales_book_file_qty'],$row['sales_book_file_period'],$row['sales_book_file_remark']));
$pdf->Row(array('', 'Flat File', $row['sales_flat_file_qty'],$row['sales_flat_file_period'],$row['sales_flat_file_remark']));
$pdf->Row(array('', 'Box File', $row['sales_box_file_qty'],$row['sales_box_file_period'],$row['sales_box_file_remark']));

$pdf->Row(array('Purchase:', 'Flat File', $row['purchase_flat_file_qty'],$row['purchase_flat_file_period'],$row['purchase_flat_file_remark']));
$pdf->Row(array('', 'Box File', $row['purchase_box_file_qty'],$row['purchase_box_file_period'],$row['purchase_box_file_remark']));

$pdf->Row(array('Bank Statment:', 'Folder', $row['bank_statment_folder_qty'],$row['bank_statement_folder_period'],$row['bank_statement_folder_remark']));
$pdf->Row(array('', 'Pass Book', $row['bank_statment_pass_book_qty'],$row['bank_statement_pass_book_period'],$row['bank_statement_pass_book_remark']));
$pdf->Row(array('', 'Flat File', $row['bank_statment_flat_file_qty'],$row['bank_statement_flat_file_period'],$row['bank_statement_flat_file_remark']));

$pdf->Row(array('Loan Statement:', 'Folder', $row['loan_statment_folder_qty'],$row['loan_statement_folder_period'],$row['loan_statement_folder_remark']));
$pdf->Row(array('', 'Flat File', $row['loan_statment_flat_file_qty'],$row['loan_statement_flat_file_period'],$row['loan_statement_flat_file_remark']));

$pdf->Row(array('Expenses:', 'Flat File', $row['expenses_flat_file_qty'],$row['expenses_flat_file_period'],$row['expenses_flat_file_remark']));
$pdf->Row(array('', 'Box File', $row['expenses_box_file_qty'],$row['expenses_box_file_period'],$row['expenses_box_file_remark']));

if($row['other_file_name1']){
	$pdf->Row(array('Other:',$row['other_file_name1'] , $row['other_file_qty1'],$row['other_file_period1'],$row['other_file_remark1']));
}
else{
	$pdf->Row(array('Other:','','','',''));
}

if($row['other_file_name2']){
	$pdf->Row(array('',$row['other_file_name2'] , $row['other_file_qty2'],$row['other_file_period2'],$row['other_file_remark2']));
	if($row['other_file_name3']){
		$pdf->Row(array('',$row['other_file_name3'] , $row['other_file_qty3'],$row['other_file_period3'],$row['other_file_remark3']));
		if($row['other_file_name4']){
			$pdf->Row(array('',$row['other_file_name4'] , $row['other_file_qty4'],$row['other_file_period4'],$row['other_file_remark4']));
			if($row['other_file_name5']){
				$pdf->Row(array('',$row['other_file_name5'] , $row['other_file_qty5'],$row['other_file_period5'],$row['other_file_remark5']));
				if($row['other_file_name6']){
					$pdf->Row(array('',$row['other_file_name6'] , $row['other_file_qty6'],$row['other_file_period6'],$row['other_file_remark6']));
				}
			}
		}
	}
}
else{
//	$pdf->Row(array('','','','',''));
}

$pdf->SetWidths(array(30,40,120));
$pdf->Row(array('','Total',$row['total_qty']));

}?>
<div id="error_12"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script>


<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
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
<?php

ob_end_clean();
$pdf->Output();
?>