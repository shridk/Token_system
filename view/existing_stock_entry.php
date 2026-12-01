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
			   parseFloat(document.getElementById("txt_other_file_qty3").value);
			   	 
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
				    
			}
			
			
</script>


<script type="text/javascript">
	
function btn_printenable(form)
{
var objA1 = document.getElementById('btn_existing_stock_entry');

var a = document.getElementById('txt_client_name').value;
var b = document.getElementById('txt_c_b_no').value;
var c = document.getElementById('txt_receiver_name').value;
var d = document.getElementById('txt_total_qty').value;



 if(a!='select' && b!='' && c!='Select' && d!='')
{
  objA1.disabled = true;
 
}
}

function cbnovalidation()
{

var objA=document.getElementById('txt_c_b_no').value;
var objB=document.getElementById('txt_cupboard_location').value;

if(document.getElementById('txt_c_b_no').value=='')
{
alert("Can not write in second text box");
document.getElementById('txt_cupboard_location').value = '';
}
}

	</script>
<script type="text/javascript">
function showtokendetails(str)
{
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
var myTable = document.getElementById('tblDisplay');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","displaytokendetails.php?id="+str,true);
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
    <title>Existing File Stock Entry</title>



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
                                        <h2 class="art-postheader"><center>Existing File Stock</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
				
<form name="frm_inward_record"  method="post" target="_blank">

<table width="700">
<tr><td><b>Date</b><font color="#FF0000">*</font></td><td colspan="5"><input type="text" name="txt_date" id="txt_date" value="<?php echo date('d-m-Y'); ?>" /><button id="f_btn1" disabled="disabled">...</button></td></tr>

<tr><td width="121"><b>Client Name</b><font color="#FF0000">*</font></td><td width="214" colspan="5">
<!--<input type="text" name="txt_client_name" id="txt_client_name"  /> -->
<select name="txt_client_name" id="txt_client_name" style="width:200px">
<option selected="selected" value="select">Select</option>

<?php
$q1 = mysql_query("select * from customer_master");
while($r1 = mysql_fetch_assoc($q1))
{
  echo "<option value='$r1[cust_code]'>$r1[cust_code] - $r1[cust_name]</option>";
}

?>
</td></tr>

<tr><td><b>C/B/No.</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_c_b_no" id="txt_c_b_no"  /></td><td><b>C/B/No.</b></td><td colspan="3"><input type="text" name="txt_cupboard_location" id="txt_cupboard_location" size="20" onkeyup="cbnovalidation()"  /></td></tr>

<table id="tblDisplay"  width="700">
<tbody>





</tbody>
</table>
</table>
<table width="700">
<tr><td width="121"><b>Receiver Name</b><font color="#FF0000">*</font></td><td colspan="5"><select name="txt_receiver_name" id="txt_receiver_name" style="width:150px;" >
<?php
$s1 = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]' and  status<>'disabled'");
while($rr1 = mysql_fetch_assoc($s1))
{
  echo "<option value='$rr1[emp_no]' selected='selected'>$rr1[emp_name]</option>";
}
?>
<?php
$sq3= "select * from emp where status<>'disabled'";
$result = mysql_query($sq3);
while($row3 = mysql_fetch_array($result)) 
{
if($row3['emp_no'] != $_SESSION['emp_number'])
{
echo "<option value='$row3[emp_no]'>$row3[emp_name]</option>";
}
}
?>
</select></td>
</tr>
</table>
</table>
<table width="700">

<tr><td colspan="2"><center><b>Particulars</b></center></td><td><center><b>Qty</b></center></td><td><center><b>Period</b></center></td><td><center><b>Remark</b></center></td></tr>
<tr><td rowspan="3"><br /><br /><label><b>Sales:</b></label></td><td>Book</td>
<td><center><input type="text" name="txt_sales_book_file_qty" id="txt_sales_book_file_qty" size="10" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_sales_book_file_period" id="txt_sales_book_file_period" size="10"  /></center></td>
<td><center><input type="text" name="txt_sales_book_file_remark" id="txt_sales_book_file_remark" size="10"  /></center></td></tr>

<tr><td>Flat File</td><td><center><input type="text" name="txt_sales_flat_file_qty" id="txt_sales_flat_file_qty" size="10" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_sales_flat_file_period" id="txt_sales_flat_file_period" size="10"  /></center></td>
<td><center><input type="text" name="txt_sales_flat_file_remark" id="txt_sales_flat_file_remark" size="10"  /></center></td>
</tr>
<tr><td>Box File</td><td><center><input type="text" name="txt_sales_box_file_qty" id="txt_sales_box_file_qty" size="10"   /></center></td>
<td><center><input type="text" name="txt_sales_box_file_period" id="txt_sales_box_file_period" size="10"   /></center></td>
<td><center><input type="text" name="txt_sales_box_file_remark" id="txt_sales_box_file_remark" size="10"   /></center></td></tr>


<tr><td rowspan="2"><br /><label><b>Purchase:</b></label></td>
<td>Flat File</td><td><center><input type="text" name="txt_purchase_flat_file_qty" id="txt_purchase_flat_file_qty" size="10" onkeyup="total()"   /></center></td>
<td><center><input type="text" name="txt_purchase_flat_file_period" id="txt_purchase_flat_file_period" size="10" /></center></td>
<td><center><input type="text" name="txt_purchase_flat_file_remark" id="txt_purchase_flat_file_remark" size="10" /></center></td></tr>

<tr><td>Box File</td><td><center><input type="text" name="txt_purchase_box_file_qty" id="txt_purchase_box_file_qty" size="10" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_purchase_box_file_period" id="txt_purchase_box_file_period" size="10"   /></center></td>
<td><center><input type="text" name="txt_purchase_box_file_remark" id="txt_purchase_box_file_remark" size="10"  /></center></td></tr>


<tr><td rowspan="3"><br /><br /><label><b>Bank Statment:</b></label></td><td>Folder</td><td>
<center><input type="text" name="txt_bank_statment_folder_qty" id="txt_bank_statment_folder_qty" size="10"  onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_folder_period" id="txt_bank_statment_folder_period" size="10" /></center></td>
<td><center><input type="text" name="txt_bank_statment_folder_remark" id="txt_bank_statment_folder_remark" size="10" /></center></td></tr>



<tr><td>Pass Book</td>
<td><center><input type="text" name="txt_bank_statment_pass_book_qty" id="txt_bank_statment_pass_book_qty" size="10"  onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_pass_book_period" id="txt_bank_statment_pass_book_period" size="10"    /></center></td>
<td><center><input type="text" name="txt_bank_statment_pass_book_remark" id="txt_bank_statment_pass_book_remark" size="10"  /></center></td>
</tr>
<tr><td>Flat File</td>
<td><center><input type="text" name="txt_bank_statment_flat_file_qty" id="txt_bank_statment_flat_file_qty" size="10"  onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_flat_file_period" id="txt_bank_statment_flat_file_period" size="10"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_flat_file_remark" id="txt_bank_statment_flat_file_remark" size="10" /></center></td>
</tr>


<tr><td rowspan="2"><br /><label><b>Loan Statment:</b></label></td>
<td>Folder</td><td><center><input type="text" name="txt_loan_statment_folder_qty" id="txt_loan_statment_folder_qty" size="10" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_loan_statment_folder_period" id="txt_loan_statment_folder_period" size="10" /></center></td>
<td><center><input type="text" name="txt_loan_statment_folder_remark" id="txt_loan_statment_folder_remark" size="10"  /></center></td>
</tr>


<tr><td>Flat File</td>
<td><center><input type="text" name="txt_loan_statment_flat_file_qty" id="txt_loan_statment_flat_file_qty" size="10" onkeyup="total()" /></center></td>
<td><center><input type="text" name="txt_loan_statment_flat_file_period" id="txt_loan_statment_flat_file_period" size="10" /></center></td>
<td><center><input type="text" name="txt_loan_statment_flat_file_remark" id="txt_loan_statment_flat_file_remark" size="10" /></center></td></tr>


<tr><td rowspan="2"><br /><label><b>Expenses:</b></label></td>
<td>Flat File</td><td><center><input type="text" name="txt_expenses_flat_file_qty" id="txt_expenses_flat_file_qty" size="10" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_expenses_flat_file_period" id="txt_expenses_flat_file_period" size="10"  /></center></td>
<td><center><input type="text" name="txt_expenses_flat_file_remark" id="txt_expenses_flat_file_remark" size="10" /></center></td></tr>


<tr><td>Box File</td><td><center><input type="text" name="txt_expenses_box_file_qty" id="txt_expenses_box_file_qty" size="10" onkeyup="total()"   /></center></td>
<td><center><input type="text" name="txt_expenses_box_file_period" id="txt_expenses_box_file_period" size="10" /></center></td>
<td><center><input type="text" name="txt_expenses_box_file_remark" id="txt_expenses_box_file_remark" size="10"/></center></td></tr>


<tr><td rowspan="3"><br /><br /><label><b>Other:</b></label></td>
<td><input type="text" name="txt_other_file_name1" id="txt_other_file_name1" /></td>
<td><center><input type="text" name="txt_other_file_qty1" id="txt_other_file_qty1" size="10" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_other_file_period1" id="txt_other_file_period1" size="10" /></center></td>
<td><center><input type="text" name="txt_other_file_remark1" id="txt_other_file_remark1" size="10"/></center></td></tr>

<tr><td><input type="text" name="txt_other_file_name2" id="txt_other_file_name2" /></td>
<td><center><input type="text" name="txt_other_file_qty2" id="txt_other_file_qty2" size="10" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_other_file_period2" id="txt_other_file_period2" size="10"  /></center></td>
<td><center><input type="text" name="txt_other_file_remark2" id="txt_other_file_remark2" size="10"/></center></td>
</tr>

<tr><td><input type="text" name="txt_other_file_name3" id="txt_other_file_name3" /></td>
<td><center><input type="text" name="txt_other_file_qty3" id="txt_other_file_qty3" size="10" onkeyup="total()" /></center></td>
<td><center><input type="text" name="txt_other_file_period3" id="txt_other_file_period3" size="10" /></center></td>
<td><center><input type="text" name="txt_other_file_remark3" id="txt_other_file_remark3" size="10"/></center></td>
</tr>

<tr><td></td><td><b>Total<font color="#FF0000">*</font></b><input type="button" name="btn_total" value="Total" onclick="total()" /></td><td><center><input type="text" name="txt_total_qty" id="txt_total_qty" size="10"  /></center></td><td colspan="2"></td></tr>

<tr><td colspan="5"><center><input type="button" name="btn_existing_stock_entry" id="btn_existing_stock_entry" value="Post to Stock"  onclick="btn_printenable(this.form)" />
<input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" /></center></td></tr>

</table>

</form>
<div id="error_11"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script>


<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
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
