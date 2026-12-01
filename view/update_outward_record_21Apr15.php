<?php include("../model/Model.php"); ?>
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
			
			/*if (document.getElementById("txt_other_file_qty1").value=='')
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
			}*/
			tot_kqty = 0;
			var kqty = document.getElementById("txt_k").value;
			for(m=0;m<kqty;m++)
			{
			  if (document.getElementById("txt_other_file_qty"+m).value=='')
				{
					document.getElementById("txt_other_file_qty"+m).value = 0;
				} 
				tot_kqty = tot_kqty + parseFloat(document.getElementById("txt_other_file_qty"+m).value);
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
			   parseFloat(tot_kqty);
			   
			   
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
			
			for(m=0;m<kqty;m++)
			{
			  if (document.getElementById("txt_other_file_qty"+m).value==0)
				{
					document.getElementById("txt_other_file_qty"+m).value = '';
				} 
			}    
		}
			
			
</script>


<script type="text/javascript">
	
function btn_printenable(form)
{

var objA1 = document.getElementById('btn_update_outward_record');
var objA2 = document.getElementById('btn_post_to_stock_outward');

var a = document.getElementById('txt_outward_no').value;
var b = document.getElementById('txt_token_no').value;
var c = document.getElementById('txt_giver_name').value;

 if(a!='' && b!='Select' && c!='Select' )
{
  objA1.disabled = true;
  objA2.disabled = false;
}
}
	
	function btn_enableshowdetails()
		{
		 var a = document.getElementById('btn_post_to_stock_outward');
		 
		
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
	
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Inward Record</title>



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
	<!--<ul class="art-hmenu">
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
                                        <h2 class="art-postheader"><center>Update Outward Record</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
<?php
$sq1 = mysql_query("select * from outward_record where outward_no='$_POST[txt_outward_no]'");
while($row = mysql_fetch_assoc($sq1))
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




/////////////////////////////dateconvert function//////////////////////
function dateconvert($regis_date) 
{
	list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
	$regis_date = "$year-$month-$day";
	$date='';
	if($regis_date=='00-00-0000')
	{
	 $date;
	}
	else
	{
	 return $regis_date;
	}
}
///////////////////////end of dateconvert///////////////////////////
$code = $row['outward_no'];
?>

<form action="../report/update_outward_record_1.php" name="frm_inward_record"  method="post" target="_blank">
<table width="700">
<!--tr><td>Outward No.</td><td><input type="text" name="txt_outward_no" id="txt_outward_no" value="<?php echo $row['outward_no'] ?>" disabled="disabled" /-->
<tr><td>Outward No.</td><td><input type="text" name="txt_outward_no" id="txt_outward_no" value="<?php echo $row['outward_no'] ?>" readonly="readonly" />
</td><td>Date</td><td><input type="text" name="txt_date" id="txt_date" value="<?php echo dateconvert($row['date']); ?>" disabled="disabled"/><!--<button id="f_btn1" disabled="disabled">...</button> --></td></tr>

<tr style="display:none;"><td>Token No</td><td colspan="4"><select name="txt_token_no" id="txt_token_no" style="width:150px;" >
<option>Select</option><option selected="selected"></option>
</select>
</td></tr>
<tr><td>C/B/No</td><td><input type="text" name="txt_c_b_no" id="txt_c_b_no" value="<?php echo $row['c_b_no'] ?>"  /></td><td>C/B/No.</td><td colspan="3"><input type="text" name="txt_cupboard_location" id="txt_cupboard_location" size="20" value="<?php echo $row['cupboard_location'] ?>"  /></td></tr>
<?php
$sq4= "select cust_code,cust_name from customer_master where cust_code='$row[cust_code]'";
$result = mysql_query($sq4);
while($row4 = mysql_fetch_array($result)) 
{
 ?>
<tr><td>Client Name</td><td colspan="3"><select name="txt_client_name" id="txt_client_name" style="width:150px;" >
<?php 
echo "<option selected='selected' value='$row4[cust_code]'> $row4[cust_name]</option>";
?>
</select>

</td><td style="display:none;">Company Name</td><td style="display:none;"><input type="text" name="txt_company_name" id="txt_company_name" value="<?php echo $row4['company']  ?>" /></td></tr>
<?php }?>
<?php
$sq5= "select emp_no,emp_name from emp where emp_no='$row[giver]' and  status<>'disabled'";
$result = mysql_query($sq5);
while($row5 = mysql_fetch_array($result)) 
{
 ?>

<tr><td>Receiver Name</td><td colspan=""><select name="txt_giver_name" id="txt_giver_name" style="width:150px;" >
<option selected="selected" value="<?php $row5['emp_no']  ?>"><?php echo $row5['emp_name'] ?></option>
<?php
echo "<option selected='selected' value='$row5[emp_no]'>$row5[emp_name]</option>";
$sq3= "select emp_no,emp_name from emp where  status<>'disabled'";
$result = mysql_query($sq3);
while($row3 = mysql_fetch_array($result)) 
{
echo "<option value='$row3[emp_no]'>$row3[emp_name]</option>";
}

?>
</select>
<?php }?>

</td>
<td>Visitor Name</td><td><input type="text" name="txt_visitor_name" id="txt_visitor_name" value="<?php echo $row['visitor_name'] ?>" /></td>

</tr>

</table>
<table width="700">
<tr><td colspan="2"><center><b>Particulars</b></center></td><td colspan="2"><center><b>Qty</b></center></td></tr>
<tr><td rowspan="3"><br /><br /><label><b>Sales:</b></label></td><td>Book</td><td colspan="3"><center><input type="text" name="txt_sales_book_file_qty" id="txt_sales_book_file_qty" size="10" value="<?php echo $row['sales_book_file_qty'] ?>" onkeyup="total();" /></center></td></tr>
<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_sales_flat_file_qty" id="txt_sales_flat_file_qty" size="10"  value="<?php echo $row['sales_flat_file_qty'] ?>" onkeyup="total();" /></center></td></tr>
<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_sales_box_file_qty" id="txt_sales_box_file_qty" size="10" value="<?php echo $row['sales_box_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>


<tr><td rowspan="2"><br /><label><b>Purchase:</b></label></td><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_purchase_flat_file_qty" id="txt_purchase_flat_file_qty" size="10" value="<?php echo $row['purchase_flat_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>
<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_purchase_box_file_qty" id="txt_purchase_box_file_qty" size="10" value="<?php echo $row['purchase_box_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>


<tr><td rowspan="3"><br /><br /><label><b>Bank Statment:</b></label></td><td>Folder</td><td colspan="3"><center><input type="text" name="txt_bank_statment_folder_qty" id="txt_bank_statment_folder_qty" size="10"  value="<?php echo $row['bank_statment_folder_qty'] ?>" onkeyup="total();"  /></center></td></tr>
<tr><td>Pass Book</td><td colspan="3"><center><input type="text" name="txt_bank_statment_pass_book_qty" id="txt_bank_statment_pass_book_qty" size="10" value="<?php echo $row['bank_statment_pass_book_qty'] ?>" onkeyup="total();"  /></center></td></tr>
<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_bank_statment_flat_file_qty" id="txt_bank_statment_flat_file_qty" size="10" value="<?php echo $row['bank_statment_flat_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>


<tr><td rowspan="2"><br /><label><b>Loan Statment:</b></label></td><td>Folder</td><td colspan="3"><center><input type="text" name="txt_loan_statment_folder_qty" id="txt_loan_statment_folder_qty" size="10"  value="<?php echo $row['loan_statment_folder_qty'] ?>" onkeyup="total();"  /></center></td></tr>
<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_loan_statment_flat_file_qty" id="txt_loan_statment_flat_file_qty" size="10"  value="<?php echo $row['loan_statment_flat_file_qty'] ?>" onkeyup="total();"   /></center></td></tr>


<tr><td rowspan="2"><br /><label><b>Expenses:</b></label></td><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_expenses_flat_file_qty" id="txt_expenses_flat_file_qty" size="10" value="<?php echo $row['expenses_flat_file_qty'] ?>" onkeyup="total();" /></center></td></tr>
<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_expenses_box_file_qty" id="txt_expenses_box_file_qty" size="10" value="<?php echo $row['expenses_box_file_qty'] ?>" onkeyup="total();"  /></center></td></tr>

<?php
$file_names = array();
$str = strtok($row['other_file_name'], "||");
while ($str != false)
{
 array_push($file_names, $str);
 $str = strtok("||");
}


$file_qty = array();
$str1 = strtok($row['other_file_qty'], "||");
while (strlen($str1) != 0)
{
 array_push($file_qty, $str1);
 $str1 = strtok("||");
}

$filecount = sizeof($file_names);

for($i=0;$i<$filecount;$i++)
{
if($file_qty[$i] == 0)
{
  $file_qty[$i] = '';
}
echo '<tr>'.'<td>'.'<b>Other:</b>'.'</td>'.'<td>'.'<input type="text" name="txt_other_file_name'.$i.'" id="txt_other_file_name'.$i.'" value="'.$file_names[$i].'" />'.'</td>'.'<td colspan="3">'.'<center>'.'<input type="text" name="txt_other_file_qty'.$i.'" id="txt_other_file_qty'.$i.'" size="10" value="'.$file_qty[$i].'" onkeyup="total();"  />'.'</center>'.'</td>'.'</tr>';
}
if($filecount == 0)
{
 echo '<tr style="display:none">'.'<td>'.'<b>Other:</b>'.'</td>'.'<td>'.'<input type="text" name="txt_other_file_name0" id="txt_other_file_name0" value="" />'.'</td>'.'<td colspan="3">'.'<center>'.'<input type="text" name="txt_other_file_qty0" id="txt_other_file_qty0" size="10" value="0"  />'.'</center>'.'</td>'.'</tr>';
}


?>
<input type="text" name="txt_k" id="txt_k" value="<?php echo $filecount; ?>" style="display:none" />

<tr><td></td><td><b>Total</b><input type="button" name="btn_total" value="Total" onclick="total()" /></td><td colspan="3"><center><input type="text" name="txt_total_qty" id="txt_total_qty" size="10"  value="<?php echo $row['total_qty'] ?>" /></center></td></tr>

<tr><td colspan="4"><center><input type="button" name="btn_update_outward_record" id="btn_update_outward_record" value="Update" onclick="btn_printenable(this.form)" /><input type="button" name="btn_post_to_stock_outward" id="btn_post_to_stock_outward" value="Post to File Stock" disabled="disabled" onclick="btn_enableshowdetails(this.form)" /><input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" /><input type="submit" name="btn_print" id="btn_print" value="Print" /></center></td></tr>

</table>
</form>

<center><table width="700" align="center">
<?php
include("update_outward_file_upload.php");
update_outward_file_upload($code,'update_outward_record.php',$_POST,'outward_no',$code);
?>
</table>
	   
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date_of_event",
        trigger    : "date_event",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	
	  
	  <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "form_date",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
</center>

<?php }?>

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
