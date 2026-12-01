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
var objA1 = document.getElementById('btn_add_inward_record');
var objB1 = document.getElementById('btn_print');
var a = document.getElementById('txt_inward_no').value;
var b = document.getElementById('txt_token_no').value;
var c = document.getElementById('txt_receiver_name').value;
var d = document.getElementById('txt_total_qty').value;
var Obj_print = document.getElementById('btn_print').value;


 if(a!='' && b!='Select' && c!='Select' && d!='')
{
  objA1.disabled = true;
  objB1.disabled = false;
 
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
    <title>Inward Record</title>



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
                                        <h2 class="art-postheader"><center>Inward Record</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
<?php
$count = 0;
$sql=mysql_query("SELECT inward_no from inward_record order by inward_no");
  while($row = mysql_fetch_assoc($sql))
   {
      $count = $count + 1;
   }
    $var = $count + 1;
   $code = $var;
  //$date =date('Y/m/d'); 
   $date =date('Y-m-d'); 
   ?>								
<form name="frm_inward_record"  method="post" target="_blank" action="../report/update_inward_record_1.php">
<table width="700">
<tr><td><b>Inward No.</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_inward_no" id="txt_inward_no" value="<?php echo $code; ?>"  readonly="readonly" />
</td><td><b>Date</b></td><td><input type="text" name="txt_date" id="txt_date" value="<?php echo dateconvert($date); ?>" /><button id="f_btn1" disabled="disabled">...</button></td></tr>
<tr><td><b>Token No</b><font color="#FF0000">*</font></td><td colspan="3"><select name="txt_token_no" id="txt_token_no" style="width:150px;" onchange="showtokendetails(this.value)">

<?php
if(isset($_POST['txt_token_no_1']))
{
   $sql1= "select * from client_info where token_no='$_SESSION[token_no]'";
   $result1 = mysql_query($sql1);
   while($row1 = mysql_fetch_array($result1)) 
   {
		echo "<option value='$row1[token_no]'>$row1[token_no] - $row1[client_name]</option>";
    }

}
else
{
    ?>
	<option>Select</option>
	<?php
	$sql1= "select * from client_info";
	$result1 = mysql_query($sql1);
	while($row1 = mysql_fetch_array($result1)) 
	{
		echo "<option value='$row1[token_no]'>$row1[token_no] - $row1[client_name]</option>";
	}
}
?>
</select>
</td>
</tr>
<tr><td><b>C/B/No.</b></td><td><input type="text" name="txt_c_b_no" id="txt_c_b_no"  /></td><td><b>C/B/No.</b></td><td colspan="3"><input type="text" name="txt_cupboard_location" id="txt_cupboard_location" size="20" onkeyup="cbnovalidation()"  /></td></tr>

<table id="tblDisplay"  width="700">
<tbody>
<?php
if(isset($_POST['txt_token_no_1']))
{
?>
<tr><td width="121"><b>Client Name</b></td><td width="214">
<input type="text" name="txt_client_name" id="txt_client_name" value="<?php echo $_POST['txt_client_name_1']; ?>" title="<?php echo $_POST['txt_client_name_1']; ?>"  />
<input type="text" name="txt_cust_code" id="txt_cust_code" style="display:none" value="<?php echo $_POST['txt_cust_code_1']; ?>" />
</td><td><b>Company Name</b></td><td ><input type="text" name="txt_company_name" id="txt_company_name" value="<?php echo $_POST['txt_company_1']; ?>" title="<?php echo $_POST['txt_company_1']; ?>" /></td></tr>

<tr><td><b>Visitor Name</b></td><td colspan="3"><input type="text" name="txt_visitor_name" id="txt_visitor_name" value="<?php echo $_POST['txt_visitors_name']; ?>" title="<?php echo $_POST['txt_visitors_name']; ?>" /></td>
</tr>
<?php
}
else
{
?>
<tr><td width="121"><b>Client Name</b></td><td width="214">
<input type="text" name="txt_client_name" id="txt_client_name"  />
<input type="text" name="txt_cust_code" id="txt_cust_code" style="display:none" />
</td><td><b>Company Name</b></td><td ><input type="text" name="txt_company_name" id="txt_company_name" /></td></tr>

<tr><td><b>Visitor Name</b></td><td colspan="3"><input type="text" name="txt_visitor_name" id="txt_visitor_name" /></td>
</tr>


<?php
}
?>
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
$sq3= "select * from emp where  status<>'disabled'";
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
<tr><td colspan="2"><center><b>Particulars</b></center></td><td colspan="3"><center><b>Qty</b></center></td><td><center><b>Period</b></center></td><td><center><b>Remark</b></center></td></tr>
<tr><td rowspan="3"><br /><br /><label><b>Sales:</b></label></td><td>Book</td><td colspan="3"><center><input type="text" name="txt_sales_book_file_qty" id="txt_sales_book_file_qty" size="10" onkeyup="total()" /></center></td>
<td><center><input type="text" name="txt_sales_book_file_period" id="txt_sales_book_file_period" size="10"  /></center></td>
<td><center><input type="text" name="txt_sales_book_file_remark" id="txt_sales_book_file_remark" size="10"  /></center></td></tr>



<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_sales_flat_file_qty" id="txt_sales_flat_file_qty" size="10" onkeyup="total()" /></center></td>
<td><center><input type="text" name="txt_sales_flat_file_period" id="txt_sales_flat_file_period" size="10"  /></center></td>
<td><center><input type="text" name="txt_sales_flat_file_remark" id="txt_sales_flat_file_remark" size="10"  /></center></td>
</tr>

<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_sales_box_file_qty" id="txt_sales_box_file_qty" size="10" onkeyup="total()" /></center></td>
<td><center><input type="text" name="txt_sales_box_file_period" id="txt_sales_box_file_period" size="10"   /></center></td>
<td><center><input type="text" name="txt_sales_box_file_remark" id="txt_sales_box_file_remark" size="10"   /></center></td></tr>



<tr><td rowspan="2"><br /><label><b>Purchase:</b></label></td><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_purchase_flat_file_qty" id="txt_purchase_flat_file_qty" size="10" onkeyup="total()"   /></center></td>
<td><center><input type="text" name="txt_purchase_flat_file_period" id="txt_purchase_flat_file_period" size="10" /></center></td>
<td><center><input type="text" name="txt_purchase_flat_file_remark" id="txt_purchase_flat_file_remark" size="10" /></center></td></tr>


<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_purchase_box_file_qty" id="txt_purchase_box_file_qty" size="10" onkeyup="total()" /></center></td>
<td><center><input type="text" name="txt_purchase_box_file_period" id="txt_purchase_box_file_period" size="10" /></center></td>
<td><center><input type="text" name="txt_purchase_box_file_remark" id="txt_purchase_box_file_remark" size="10" /></center></td></tr>

<tr><td rowspan="3"><br /><br /><label><b>Bank Statment:</b></label></td><td>Folder</td><td colspan="3"><center><input type="text" name="txt_bank_statment_folder_qty" id="txt_bank_statment_folder_qty" size="10"  onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_folder_period" id="txt_bank_statment_folder_period" size="10" /></center></td>
<td><center><input type="text" name="txt_bank_statment_folder_remark" id="txt_bank_statment_folder_remark" size="10" /></center></td></tr>



<tr><td>Pass Book</td><td colspan="3"><center><input type="text" name="txt_bank_statment_pass_book_qty" id="txt_bank_statment_pass_book_qty" size="10"  onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_pass_book_period" id="txt_bank_statment_pass_book_period" size="10"    /></center></td>
<td><center><input type="text" name="txt_bank_statment_pass_book_remark" id="txt_bank_statment_pass_book_remark" size="10"  /></center></td>
</tr>


<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_bank_statment_flat_file_qty" id="txt_bank_statment_flat_file_qty" size="10"  onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_flat_file_period" id="txt_bank_statment_flat_file_period" size="10"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_flat_file_remark" id="txt_bank_statment_flat_file_remark" size="10" /></center></td>
</tr>



<tr><td rowspan="2"><br /><label><b>Loan Statment:</b></label></td><td>Folder</td><td colspan="3"><center><input type="text" name="txt_loan_statment_folder_qty" id="txt_loan_statment_folder_qty" size="10" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_loan_statment_folder_period" id="txt_loan_statment_folder_period" size="10" /></center></td>
<td><center><input type="text" name="txt_loan_statment_folder_remark" id="txt_loan_statment_folder_remark" size="10"  /></center></td>
</tr>




<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_loan_statment_flat_file_qty" id="txt_loan_statment_flat_file_qty" size="10" onkeyup="total()" /></center></td>
<td><center><input type="text" name="txt_loan_statment_flat_file_period" id="txt_loan_statment_flat_file_period" size="10" /></center></td>
<td><center><input type="text" name="txt_loan_statment_flat_file_remark" id="txt_loan_statment_flat_file_remark" size="10" /></center></td></tr>



<tr><td rowspan="2"><br /><label><b>Expenses:</b></label></td><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_expenses_flat_file_qty" id="txt_expenses_flat_file_qty" size="10" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_expenses_flat_file_period" id="txt_expenses_flat_file_period" size="10"  /></center></td>
<td><center><input type="text" name="txt_expenses_flat_file_remark" id="txt_expenses_flat_file_remark" size="10" /></center></td></tr>



<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_expenses_box_file_qty" id="txt_expenses_box_file_qty" size="10" onkeyup="total()"   /></center></td>
<td><center><input type="text" name="txt_expenses_box_file_period" id="txt_expenses_box_file_period" size="10" /></center></td>
<td><center><input type="text" name="txt_expenses_box_file_remark" id="txt_expenses_box_file_remark" size="10"/></center></td></tr>





<tr><td rowspan="6"><br /><br /><br /><br /><label><b>Other:</b></label></td><td><input type="text" name="txt_other_file_name1" id="txt_other_file_name1" /></td><td colspan="3"><center><input type="text" name="txt_other_file_qty" id="txt_other_file_qty1" size="10" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_other_file_period1" id="txt_other_file_period1" size="10" /></center></td>
<td><center><input type="text" name="txt_other_file_remark1" id="txt_other_file_remark1" size="10"/></center></td></tr>

<tr><td><input type="text" name="txt_other_file_name2" id="txt_other_file_name2" /></td><td  colspan="3"><center><input type="text" name="txt_other_file_qty2" id="txt_other_file_qty2" size="10" onkeyup="total()"  /></center></td>
<td><center><input type="text" name="txt_other_file_period2" id="txt_other_file_period2" size="10"  /></center></td>
<td><center><input type="text" name="txt_other_file_remark2" id="txt_other_file_remark2" size="10"/></center></td>
</tr>


<tr><td><input type="text" name="txt_other_file_name3" id="txt_other_file_name3" /></td><td colspan="3"><center><input type="text" name="txt_other_file_qty3" id="txt_other_file_qty3" size="10" onkeyup="total()"   /></center></td>
<td><center><input type="text" name="txt_other_file_period3" id="txt_other_file_period3" size="10" /></center></td>
<td><center><input type="text" name="txt_other_file_remark3" id="txt_other_file_remark3" size="10"/></center></td>
</tr>


<tr><td><input type="text" name="txt_other_file_name4" id="txt_other_file_name4" /></td><td colspan="3"><center><input type="text" name="txt_other_file_qty4" id="txt_other_file_qty4" size="10" onkeyup="total()"   /></center></td>
<td><center><input type="text" name="txt_other_file_period4" id="txt_other_file_period4" size="10" /></center></td>
<td><center><input type="text" name="txt_other_file_remark4" id="txt_other_file_remark4" size="10"/></center></td>
</tr>

<tr><td><input type="text" name="txt_other_file_name5" id="txt_other_file_name5" /></td><td colspan="3"><center><input type="text" name="txt_other_file_qty5" id="txt_other_file_qty5" size="10" onkeyup="total()"   /></center></td>
<td><center><input type="text" name="txt_other_file_period5" id="txt_other_file_period5" size="10" /></center></td>
<td><center><input type="text" name="txt_other_file_remark5" id="txt_other_file_remark5" size="10"/></center></td>
</tr>

<tr><td><input type="text" name="txt_other_file_name6" id="txt_other_file_name6" /></td><td colspan="3"><center><input type="text" name="txt_other_file_qty6" id="txt_other_file_qty6" size="10" onkeyup="total()"   /></center></td>
<td><center><input type="text" name="txt_other_file_period6" id="txt_other_file_period6" size="10" /></center></td>
<td><center><input type="text" name="txt_other_file_remark6" id="txt_other_file_remark6" size="10"/></center></td>
</tr>


<tr><td></td><td><b>Total<font color="#FF0000">*</font></b><input type="button" name="btn_total" value="Total" onclick="total()" /></td><td colspan="5"><input type="text" name="txt_total_qty" id="txt_total_qty" size="10" style="margin:0px 18px"  /></td></tr>
<!--<tr><td colspan="2"><b>Cupboard Location</b></td><td colspan="3"><center><input type="text" name="txt_cupboard_location" id="txt_cupboard_location" size="20"  /></center></td></tr>
 -->
<!--<tr><td><b>Giver By</b></td><td><select name="txt_giver_by" id="txt_giver_by" style="width:150px;" >
<option>Select</option>
<!--?php
$sq3= "select * from emp";
$result = mysql_query($sq3);
while($row3 = mysql_fetch_array($result)) 
{
echo "<option value='$row3[emp_no]'>$row3[emp_name]</option>";
}

?>
</select>
</td><td><b>Attention To</b></td><td><select name="txt_attention_to" id="txt_attention_to" style="width:150px;" >
<option>Select</option>
php
$sq3= "select * from emp";
$result = mysql_query($sq3);
while($row3 = mysql_fetch_array($result)) 
{
echo "<option value='$row3[emp_no]'>$row3[emp_name]</option>";
}

?>
</select></td></tr> -->
<?php 
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<tr style="display:none;"><td><label><b>In Time</b></label></td><td colspan="3"><input type="text" name="txt_in_time" id="txt_in_time" size="30" value="<?php echo $time ?>" disabled="disabled"  /></tr>
<tr><td colspan="8"><center><input type="button" name="btn_add_inward_record" id="btn_add_inward_record" value="Save"  onclick="btn_printenable(this.form)" />
<input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" />
<input type="submit" name="btn_print" id="btn_print" value="Print" disabled="disabled"/></center></td></tr>
</table>
</form>


<center><table width="700" align="center">
<?php
//include("update_inward_file_upload.php");
//update_inward_file_upload($code,'inward_record.php',$_POST,'inward_no',$code);
include("generic_file_upload.php");
generic_file_upload('','','','inward_record.php',$_POST,'',$code, '/INTERNAL WORK/INWARD/', 'INWARD');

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

<div id="error_11"></div>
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
