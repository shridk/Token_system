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
			
			
			
			if (document.getElementById("txt_balance_sales_book_file_qty").value=='')
			{
			document.getElementById("txt_balance_sales_book_file_qty").value = 0;
			}
			if (document.getElementById("txt_balance_sales_flat_file_qty").value=='')
			{
			document.getElementById("txt_balance_sales_flat_file_qty").value = 0;
			}
			if (document.getElementById("txt_balance_sales_box_file_qty").value=='')
			{
			document.getElementById("txt_balance_sales_box_file_qty").value = 0;
			}
			
			if (document.getElementById("txt_balance_purchase_flat_file_qty").value=='')
			{
			document.getElementById("txt_balance_purchase_flat_file_qty").value = 0;
			}
			
			if (document.getElementById("txt_balance_purchase_box_file_qty").value=='')
			{
			document.getElementById("txt_balance_purchase_box_file_qty").value = 0;
			}
			if (document.getElementById("txt_balance_bank_statment_folder_qty").value=='')
			{
			document.getElementById("txt_balance_bank_statment_folder_qty").value = 0;
			}
			
			if (document.getElementById("txt_balance_bank_statment_pass_book_qty").value=='')
			{
			document.getElementById("txt_balance_bank_statment_pass_book_qty").value = 0;
			}
			
			if (document.getElementById("txt_balance_bank_statment_flat_file_qty").value=='')
			{
			document.getElementById("txt_balance_bank_statment_flat_file_qty").value = 0;
			}
			
			if (document.getElementById("txt_balance_loan_statment_folder_qty").value=='')
			{
			document.getElementById("txt_balance_loan_statment_folder_qty").value = 0;
			}
			
			if (document.getElementById("txt_balance_loan_statment_flat_file_qty").value=='')
			{
			document.getElementById("txt_balance_loan_statment_flat_file_qty").value = 0;
			}
			
			if (document.getElementById("txt_balance_expenses_flat_file_qty").value=='')
			{
			document.getElementById("txt_balance_expenses_flat_file_qty").value = 0;
			}

			if (document.getElementById("txt_balance_expenses_box_file_qty").value=='')
			{
			document.getElementById("txt_balance_expenses_box_file_qty").value = 0;
			}
			
			tot_kqty1 = 0;
			var kqty = document.getElementById("txt_k").value;
			for(m=0;m<kqty;m++)
			{
			  if (document.getElementById("txt_balance_other_file_qty"+m).value=='')
				{
					document.getElementById("txt_balance_other_file_qty"+m).value = 0;
				} 
				tot_kqty1 = tot_kqty1 + parseFloat(document.getElementById("txt_balance_other_file_qty"+m).value);
			}
			
document.getElementById("txt_balance_qty").value = 
			   parseFloat(document.getElementById("txt_balance_sales_book_file_qty").value) + 
			   parseFloat(document.getElementById("txt_balance_sales_flat_file_qty").value) + 
			   parseFloat(document.getElementById("txt_balance_sales_box_file_qty").value) +
			   
			   parseFloat(document.getElementById("txt_balance_purchase_flat_file_qty").value)+
			   parseFloat(document.getElementById("txt_balance_purchase_box_file_qty").value)+
			   
			   parseFloat(document.getElementById("txt_balance_bank_statment_folder_qty").value)+
			   parseFloat(document.getElementById("txt_balance_bank_statment_pass_book_qty").value)+
			   parseFloat(document.getElementById("txt_balance_bank_statment_flat_file_qty").value)+	
			   
			   
			   parseFloat(document.getElementById("txt_balance_loan_statment_folder_qty").value)+
			   parseFloat(document.getElementById("txt_balance_loan_statment_flat_file_qty").value)+
			   
			   parseFloat(document.getElementById("txt_balance_expenses_flat_file_qty").value)+
			   parseFloat(document.getElementById("txt_balance_expenses_box_file_qty").value)+
			   
			   parseFloat(tot_kqty1); 
			   
			   
		/*	if (document.getElementById("txt_balance_sales_book_file_qty").value==0)
			{
			document.getElementById("txt_balance_sales_book_file_qty").value = '';
			}
			if (document.getElementById("txt_balance_sales_flat_file_qty").value==0)
			{
			document.getElementById("txt_balance_sales_flat_file_qty").value ='';
			}
			if (document.getElementById("txt_balance_sales_box_file_qty").value==0)
			{
			document.getElementById("txt_balance_sales_box_file_qty").value ='';
			}
			
			if (document.getElementById("txt_balance_purchase_flat_file_qty").value==0)
			{
			document.getElementById("txt_balance_purchase_flat_file_qty").value = '';
			}
			
			if (document.getElementById("txt_balance_purchase_box_file_qty").value==0)
			{
			document.getElementById("txt_balance_purchase_box_file_qty").value = '';
			}
			if (document.getElementById("txt_balance_bank_statment_folder_qty").value==0)
			{
			document.getElementById("txt_balance_bank_statment_folder_qty").value = '';
			}
			
			if (document.getElementById("txt_balance_bank_statment_pass_book_qty").value==0)
			{
			document.getElementById("txt_balance_bank_statment_pass_book_qty").value = '';
			}
			
			if (document.getElementById("txt_balance_bank_statment_flat_file_qty").value==0)
			{
			document.getElementById("txt_balance_bank_statment_flat_file_qty").value = '';
			}
			
			if (document.getElementById("txt_balance_loan_statment_folder_qty").value==0)
			{
			document.getElementById("txt_balance_loan_statment_folder_qty").value = '';
			}
			
			if (document.getElementById("txt_balance_loan_statment_flat_file_qty").value==0)
			{
			document.getElementById("txt_balance_loan_statment_flat_file_qty").value = '';
			}
			
			if (document.getElementById("txt_balance_expenses_flat_file_qty").value==0)
			{
			document.getElementById("txt_balance_expenses_flat_file_qty").value = '';
			}

			if (document.getElementById("txt_balance_expenses_box_file_qty").value==0)
			{
			document.getElementById("txt_balance_expenses_box_file_qty").value = '';
			}
			
			tot_kqty1 = 0;
			var kqty = document.getElementById("txt_k").value;
			for(m=0;m<kqty;m++)
			{
			  if (document.getElementById("txt_balance_other_file_qty"+m).value==0)
				{
					document.getElementById("txt_balance_other_file_qty"+m).value = '';
				} 
			}*/
			}
			
			
</script>
<script type="text/javascript">
function qtyvalidation()
{

var a = document.getElementById("txt_sales_book_file_inward_qty").value
var b = document.getElementById("txt_sales_book_file_qty").value
document.getElementById("txt_balance_sales_book_file_qty").value =parseFloat(a) - parseFloat(b);
if(a-b < 0)
{
				  document.getElementById('txt_balance_sales_book_file_qty').style.color="#FF0000";
				  document.getElementById('txt_discrepancy').value = "Yes";
}
}

function qtyvalidation1()
{
var c =document.getElementById("txt_sales_flat_file_inward_qty").value
var d =document.getElementById("txt_sales_flat_file_qty").value
document.getElementById("txt_balance_sales_flat_file_qty").value=parseFloat(c)-parseFloat(d);
if(c -d < 0)
{
document.getElementById('txt_balance_sales_flat_file_qty').style.color="#FF0000";
 document.getElementById('txt_discrepancy').value = "Yes";
}
}

function qtyvalidation2()
{
var e =document.getElementById("txt_sales_box_file_inward_qty").value
var f =document.getElementById("txt_sales_box_file_qty").value
document.getElementById("txt_balance_sales_box_file_qty").value=parseFloat(e)-parseFloat(f);
if(e -f < 0)
{
document.getElementById('txt_balance_sales_box_file_qty').style.color="#FF0000";
 document.getElementById('txt_discrepancy').value = "Yes";
}

}

function qtyvalidation12()
{
var g =document.getElementById("txt_purchase_flat_file_inward_qty").value
var h =document.getElementById("txt_purchase_flat_file_qty").value
document.getElementById("txt_balance_purchase_flat_file_qty").value=parseFloat(g)-parseFloat(h);
if(g -h < 0)
{
document.getElementById('txt_balance_purchase_flat_file_qty').style.color="#FF0000";
 document.getElementById('txt_discrepancy').value = "Yes";
}

}

function qtyvalidation3()
{
var i =document.getElementById("txt_purchase_box_file_inward_qty").value
var j =document.getElementById("txt_purchase_box_file_qty").value
document.getElementById("txt_balance_purchase_box_file_qty").value=parseFloat(i)-parseFloat(j);
if(i -j < 0)
{
document.getElementById('txt_balance_purchase_box_file_qty').style.color="#FF0000";
 document.getElementById('txt_discrepancy').value = "Yes";
}

}
function qtyvalidation4()
{
var k =document.getElementById("txt_bank_statment_folder_inward_qty").value
var l =document.getElementById("txt_bank_statment_folder_qty").value
document.getElementById("txt_balance_bank_statment_folder_qty").value=parseFloat(k)-parseFloat(l);
if(k -l < 0)
{
document.getElementById('txt_balance_bank_statment_folder_qty').style.color="#FF0000";
 document.getElementById('txt_discrepancy').value = "Yes";
}
}
function qtyvalidation5()
{
var x =document.getElementById("txt_bank_statment_pass_book_inward_qty").value
var y =document.getElementById("txt_bank_statment_pass_book_qty").value
document.getElementById("txt_balance_bank_statment_pass_book_qty").value=parseFloat(x)-parseFloat(y);
if(x -y < 0)
{
document.getElementById('txt_balance_bank_statment_pass_book_qty').style.color="#FF0000";
 document.getElementById('txt_discrepancy').value = "Yes";
}
}
function qtyvalidation6()
{
var bfinward =document.getElementById("txt_bank_statment_flat_file_inward_qty").value
var bfqty =document.getElementById("txt_bank_statment_flat_file_qty").value
document.getElementById("txt_balance_bank_statment_flat_file_qty").value=parseFloat(bfinward)-parseFloat(bfqty);
if(bfinward -bfqty < 0)
{
document.getElementById('txt_balance_bank_statment_flat_file_qty').style.color="#FF0000";
 document.getElementById('txt_discrepancy').value = "Yes";
}

}
function qtyvalidation7()
{
var lfolder =document.getElementById("txt_loan_statment_folder_inward_qty").value
var lqty =document.getElementById("txt_loan_statment_folder_qty").value
document.getElementById("txt_balance_loan_statment_folder_qty").value=parseFloat(lfolder)-parseFloat(lqty);
if(lfolder -lqty < 0)
{
document.getElementById('txt_balance_loan_statment_folder_qty').style.color="#FF0000";
 document.getElementById('txt_discrepancy').value = "Yes";
}

}

function qtyvalidation8()
{
var m =document.getElementById("txt_loan_statment_flat_file_inward_qty").value
var n =document.getElementById("txt_loan_statment_flat_file_qty").value
document.getElementById("txt_balance_loan_statment_flat_file_qty").value=parseFloat(m)-parseFloat(n);
if(m -n < 0)
{
document.getElementById('txt_balance_loan_statment_flat_file_qty').style.color="#FF0000";
 document.getElementById('txt_discrepancy').value = "Yes";
}
}

function qtyvalidation9()
{
var o =document.getElementById("txt_expenses_flat_file_inward_qty").value
var p =document.getElementById("txt_expenses_flat_file_qty").value
document.getElementById("txt_balance_expenses_flat_file_qty").value=parseFloat(o)-parseFloat(p);
if(o -p < 0)
{
document.getElementById('txt_balance_expenses_flat_file_qty').style.color="#FF0000";
 document.getElementById('txt_discrepancy').value = "Yes";
}
}

function qtyvalidation10()
{
var q =document.getElementById("txt_expenses_box_file_inward_qty").value
var r =document.getElementById("txt_expenses_box_file_qty").value
document.getElementById("txt_balance_expenses_box_file_qty").value=parseFloat(q)-parseFloat(r);
if(q -r < 0)
{
document.getElementById('txt_balance_expenses_box_file_qty').style.color="#FF0000";
 document.getElementById('txt_discrepancy').value = "Yes";
}
}

function qtyvalidation11()
{
var iother =document.getElementById("txt_other_file_inward_qty1").value
var other =document.getElementById("txt_other_file_qty1").value
document.getElementById("txt_balance_other_file_qty1").value=parseFloat(iother)-parseFloat(other);
if(iother - other < 0)
{
document.getElementById('txt_balance_other_file_qty1').style.color="#FF0000";
 document.getElementById('txt_discrepancy').value = "Yes";
}
}


function qtyvalidation13()
{
var k = document.getElementById("txt_k").value;

for(i=0;i<k;i++)
{
	var iother =document.getElementById("txt_other_file_inward_qty"+i).value
	var other =document.getElementById("txt_other_file_qty"+i).value
	
	if(other == '')
	{
	  other = 0;
	}
	document.getElementById("txt_balance_other_file_qty"+i).value=parseFloat(iother)-parseFloat(other);
	if(iother - other < 0)
	{
		document.getElementById('txt_balance_other_file_qty'+i).style.color="#FF0000";
		 document.getElementById('txt_discrepancy').value = "Yes";
	}
}
}
</script>
<script type="text/javascript">
	
function btn_printenable(form)
{

var objA1 = document.getElementById('btn_add_outward_record');
var objB1 = document.getElementById('btn_print');

var a = document.getElementById('txt_outward_no').value;
var b = document.getElementById('txt_total_qty').value;
var c = document.getElementById('txt_giver_name').value;
var Obj_print = document.getElementById('btn_print').value;

 if(a!='' && b!='' && c!='Select' )
{
  objB1.disabled = false;
  objA1.disabled = true;
  
}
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
    <title>Outward Record</title>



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
                                        <h2 class="art-postheader"><center>Outward Record</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
<?php
$count = 0;
$sql=mysql_query("SELECT outward_no from outward_record order by outward_no");
  while($row = mysql_fetch_assoc($sql))
   {
  		 $count = $count + 1;
   }
  $var = $count + 1;
  $code = $var;
  $date =date('d-m-Y'); 
 								

//$sq = mysql_query("select * from inward_record where cust_code='$_POST[txt_cust_code]'");
//while($row = mysql_fetch_assoc($sq))
//{
$sales_book=0;
$sales_flat=0;
$sales_box=0;
$purchase_flat=0;
$purchase_box=0;
$bank_folder=0;
$bank_pass_book=0;
$bank_flat=0;
$loan_folder=0;
$loan_flat =0;
$expenses_flat=0;
$expenses_box=0;
$other=0;
$total = 0;
$cupboard1 = '';
$cupboard2 = '';

$other_quantity = array();
$other_name = array();

if(isset($_POST['txt_token_no']))
{
$sq10 = mysql_query("select * from ward_stock where cust_code='$_POST[txt_cust_code]'");
}
else
{
$str = $_POST['txt_cust_code'];
$cust_code= strtok($str, '@');
$cbno = strtok('@');

$sq10 = mysql_query("select * from ward_stock where cust_code='$cust_code' and cupboard_no='$cbno'");
}
while($row10 = mysql_fetch_assoc($sq10))
{
   $cupboard1 = $row10['cupboard_no'];
   $cupboard2 = $row10['cupboard_no2'];
   
   if($row10['file_name'] == 'Sales Book')
   {
     $sales_book = $row10['file_qty'];
   }
    else if($row10['file_name'] == 'Sales Flat File')
   {
     $sales_flat = $row10['file_qty'];
   }
   else if($row10['file_name'] == 'Sales Box File')
   {
     $sales_box = $row10['file_qty'];
   }
   
   else if($row10['file_name'] == 'Purchase Flat File')
   {
     $purchase_flat = $row10['file_qty'];
   }
   
   else if($row10['file_name'] == 'Purchase Box File')
   {
     $purchase_box = $row10['file_qty'];
   }
   
   else if($row10['file_name'] == 'Bank statement Folder')
   {
     $bank_folder = $row10['file_qty'];
   }
   
   else if($row10['file_name'] == 'Bank statement Pass book')
   {
     $bank_pass_book = $row10['file_qty'];
   }
   
   else if($row10['file_name'] == 'Bank statement Flat File')
   {
     $bank_flat = $row10['file_qty'];
   }
   
   else if($row10['file_name'] == 'Loan statement Folder')
   {
     $loan_folder = $row10['file_qty'];
   }

   else if($row10['file_name'] == 'Loan statement Flat File')
   {
     $loan_flat = $row10['file_qty'];
   }
   
   else if($row10['file_name'] == 'Expenses Flat File')
   {
     $expenses_flat = $row10['file_qty'];
   }
   
   else if($row10['file_name'] == 'Expenses Box File')
   {
     $expenses_box = $row10['file_qty'];
   }
   
  else 
   {
      array_push($other_quantity, $row10['file_qty']);
	  array_push($other_name, $row10['file_name']);
	  $other = $other + $row10['file_qty'];
   }
   
$total =  $sales_book + $sales_flat + $sales_box + $purchase_flat + $purchase_box + $bank_folder + $bank_pass_book + $bank_flat + $loan_folder + $loan_flat + $expenses_flat + $expenses_box + $other;
}
	
?>
							
<form action="../report/update_outward_record_1.php" name="frm_outward_record"  method="post" target="_blank">
<table width="700">
<tr><td>Outward No.<font color="#FF0000">*</font></td><td><input type="text" name="txt_outward_no" id="txt_outward_no" value="<?php echo $code; ?>" readonly="readonly" />
</td><td>Date</td><td><input type="text" name="txt_date" id="txt_date" value="<?php echo $date ?>" disabled="disabled" /><!--<button id="f_btn1" disabled="disabled">...</button> --></td></tr>


<tr><td>Client Name</td><td><select name="txt_client_name" id="txt_client_name" style="width:150px;" >
<?php
$sq7= "select cust_code,cust_name from customer_master where cust_code='$cust_code'";
$result7 = mysql_query($sq7);
while($row7 = mysql_fetch_array($result7)) 
{


echo "<option value ='$row7[cust_code]' selected='selected'>$row7[cust_name]</option>";
}?>
</select>


<!--<tr><td>Inward No.</td><td colspan="4"><input type="text" name="txt_inward_no" id="txt_inward_no"  disabled="disabled" />
 --></td>
 <td>Visitor Name </td>
 <td>
 <?php
 if(isset($_POST['txt_token_no']))
 {
 ?>
      <input type="text" name="txt_visitor_name" id="txt_visitor_name" value="<?php echo $_POST['txt_visitors_name']; ?>" />
 <?php
 }
 else
 {
 ?>
      <input type="text" name="txt_visitor_name" id="txt_visitor_name" />
 <?php
 }
 ?>
 
 </td>
 </tr>

<!--<tr><td>Token No</td><td colspan="4"><select name="txt_token_no" id="txt_token_no" style="width:150px;" >
<option>Select</option><option selected="selected"></option>
</select>
</td></tr> -->

<td>C/B/No</td><td><input type="text" name="txt_c_b_no" id="txt_c_b_no" value="<?php echo $cupboard1 ?>"  /></td><td>C/B/No.</td><td colspan="3"><input type="text" name="txt_cupboard_location" id="txt_cupboard_location" size="20" value="<?php echo $cupboard2 ?>"  /></td></tr>

<?php
$sq5= "select emp_no,emp_name from emp where status<>'disabled'";
$result = mysql_query($sq5);
while($row5 = mysql_fetch_array($result)) 
{
 ?>

<tr><td>Giver Name<font color="#FF0000">*</font></td><td colspan="5"><select name="txt_giver_name" id="txt_giver_name" style="width:150px;" >

<?php
$s1 = mysql_query("select emp_no,emp_name from emp where emp_no='$_SESSION[emp_number]' and  status<>'disabled'");
while($rr1 = mysql_fetch_assoc($s1))
{
  echo "<option value='$rr1[emp_no]' selected='selected'>$rr1[emp_name]</option>";
}
?>
<!--<option selected="selected" >Select</option> -->
<?php
$sq3= "select emp_no,emp_name from emp where  status<>'disabled'";
$result = mysql_query($sq3);
while($row3 = mysql_fetch_array($result)) 
{
if($row3['emp_no'] != $_SESSION['emp_number'])
{
echo "<option value='$row3[emp_no]'>$row3[emp_name]</option>";
}
}

?>
</select>
<?php 
}
?>

</tr>
</table>
<table width="700">

<tr><td colspan="2"><center><b>Particulars</b></center></td><td colspan="3"><center><b>Available Qty</b></center></td><td><center><b>Qty</b></center></td><td><b><center>Balance Qty</center></b></td></tr>

<tr><td rowspan="3"><br /><br /><label><b>Sales:</b></label></td><td>Book</td><td colspan="3"><center><input type="text" name="txt_sales_book_file_inward_qty" id="txt_sales_book_file_inward_qty"  size="10" value="<?php echo $sales_book ?>" disabled="disabled" /></center></td><td><center><input type="text" name="txt_sales_book_file_qty" id="txt_sales_book_file_qty" size="10" onkeyup="qtyvalidation();" onblur="total()" /></center></td><td><center><input type="text" name="txt_balance_sales_book_file_qty" id="txt_balance_sales_book_file_qty" size="10" disabled="disabled" value="<?php echo $sales_book ?>"  /></center></td></tr>

<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_sales_flat_file_inward_qty" id="txt_sales_flat_file_inward_qty"  size="10"  value="<?php echo $sales_flat ?>" disabled="disabled" /></center></td><td><center><input type="text" name="txt_sales_flat_file_qty" id="txt_sales_flat_file_qty" size="10" onkeyup="qtyvalidation1();" onblur="total()" /></center></td><td><center><input type="text" name="txt_balance_sales_flat_file_qty" id="txt_balance_sales_flat_file_qty" size="10" disabled="disabled"  value="<?php echo $sales_flat ?>" /></center></td> </tr>

<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_sales_box_file_inward_qty" id="txt_sales_box_file_inward_qty" size="10" value="<?php echo $sales_box ?>" disabled="disabled"  /></center></td><td><center><input type="text" name="txt_sales_box_file_qty" id="txt_sales_box_file_qty" size="10"  onkeyup="qtyvalidation2();" onblur="total()" /></center></td><td><center><input type="text" name="txt_balance_sales_box_file_qty" id="txt_balance_sales_box_file_qty" size="10"  disabled="disabled" value="<?php echo $sales_box ?>"  /></center></td></tr>


<tr><td rowspan="2"><br /><label><b>Purchase:</b></label></td><td>Flat File</td>
<td colspan="3"><center><input type="text"  name="txt_purchase_flat_file_inward_qty" id="txt_purchase_flat_file_inward_qty" size="10" value="<?php echo $purchase_flat ?>"  disabled="disabled" /></center></td>
<td><center><input type="text" name="txt_purchase_flat_file_qty" id="txt_purchase_flat_file_qty" size="10"  onkeyup="qtyvalidation12();" onblur="total()" /></center></td><td><center><input type="text" name="txt_balance_purchase_flat_file_qty" id="txt_balance_purchase_flat_file_qty" size="10"  disabled="disabled" value="<?php echo $purchase_flat ?>"  /></center></td></tr>

<tr><td>Box File</td><td colspan="3"><center><input type="text" name="txt_purchase_box_file_inward_qty" id="txt_purchase_box_file_inward_qty"  size="10" value="<?php echo $purchase_box ?>" disabled="disabled"  /></center></td>
<td><center><input type="text" name="txt_purchase_box_file_qty" id="txt_purchase_box_file_qty" size="10"   onkeyup="qtyvalidation3();" onblur="total()"  /></center></td><td><center><input type="text" name="txt_balance_purchase_box_file_qty" id="txt_balance_purchase_box_file_qty" size="10"  disabled="disabled" value="<?php echo $purchase_box ?>" /></center></td></tr>


<tr><td rowspan="3"><br /><br /><label><b>Bank Statment:</b></label></td><td>Folder</td>
<td colspan="3"><center><input type="text"  size="10" name="txt_bank_statment_folder_inward_qty" id="txt_bank_statment_folder_inward_qty"  value="<?php echo $bank_folder ?>"  disabled="disabled" /></center></td>
<td><center><input type="text" name="txt_bank_statment_folder_qty" id="txt_bank_statment_folder_qty" size="10"  onkeyup="qtyvalidation4();" onblur="total()"   /></center></td><td><center><input type="text" name="txt_balance_bank_statment_folder_qty" id="txt_balance_bank_statment_folder_qty" size="10" disabled="disabled" value="<?php echo $bank_folder ?>" /></center></td>
</tr>

<tr><td>Pass Book</td><td colspan="3"><center><input type="text" size="10" name="txt_bank_statment_pass_book_inward_qty" id="txt_bank_statment_pass_book_inward_qty" value="<?php echo $bank_pass_book ?>" disabled="disabled"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_pass_book_qty" id="txt_bank_statment_pass_book_qty" size="10" onkeyup="qtyvalidation5();" onblur="total()"  /></center></td><td><center><input type="text" name="txt_balance_bank_statment_pass_book_qty" id="txt_balance_bank_statment_pass_book_qty" size="10" disabled="disabled" value="<?php echo $bank_pass_book ?>"  /></center></td>
 </tr>

<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_bank_statment_flat_file_inward_qty" id="txt_bank_statment_flat_file_inward_qty"  size="10" value="<?php echo $bank_flat ?>" disabled="disabled"  /></center></td>
<td><center><input type="text" name="txt_bank_statment_flat_file_qty" id="txt_bank_statment_flat_file_qty" size="10"  onkeyup="qtyvalidation6();" onblur="total()"  /></center></td>
<td><center><input type="text" name="txt_balance_bank_statment_flat_file_qty" id="txt_balance_bank_statment_flat_file_qty" size="10" disabled="disabled" value="<?php echo $bank_flat ?>"  /></center></td>
</tr>


<tr><td rowspan="2"><br /><label><b>Loan Statment:</b></label></td><td>Folder</td>
<td colspan="3"><center><input type="text"  size="10"  name="txt_loan_statment_folder_inward_qty" id="txt_loan_statment_folder_inward_qty"  value="<?php echo  $loan_folder ?>" disabled="disabled"  /></center></td>
<td><center><input type="text" name="txt_loan_statment_folder_qty" id="txt_loan_statment_folder_qty" size="10"  onkeyup="qtyvalidation7();" onblur="total()"  /></center></td><td><center><input type="text" name="txt_balance_loan_statment_folder_qty" id="txt_balance_loan_statment_folder_qty" size="10" disabled="disabled"  value="<?php echo  $loan_folder ?>"   /></center></td>
</tr>

<tr><td>Flat File</td><td colspan="3"><center><input type="text" name="txt_loan_statment_flat_file_inward_qty" id="txt_loan_statment_flat_file_inward_qty"  size="10"  value="<?php echo  $loan_flat ?>" disabled="disabled"   /></center></td>
<td><center><input type="text" name="txt_loan_statment_flat_file_qty" id="txt_loan_statment_flat_file_qty" size="10"  onkeyup="qtyvalidation8();" onblur="total()" /></center></td><td><center><input type="text" name="txt_balance_loan_statment_flat_file_qty" id="txt_balance_loan_statment_flat_file_qty" size="10" disabled="disabled"  value="<?php echo  $loan_flat ?>"  /></center></td>
 </tr>


<tr><td rowspan="2"><br /><label><b>Expenses:</b></label></td><td>Flat File</td>
<td colspan="3"><center><input type="text" name="txt_expenses_flat_file_inward_qty" id="txt_expenses_flat_file_inward_qty"  size="10" value="<?php echo $expenses_flat ?>" disabled="disabled" /></center></td>
<td><center><input type="text" name="txt_expenses_flat_file_qty" id="txt_expenses_flat_file_qty" size="10"  onkeyup="qtyvalidation9();" onblur="total()"  /></center></td><td><center><input type="text" name="txt_balance_expenses_flat_file_qty" id="txt_balance_expenses_flat_file_qty" size="10" disabled="disabled" value="<?php echo $expenses_flat ?>"  /></center></td>
</tr>

<tr><td>Box File</td><td colspan="3"><center><input type="text"  name="txt_expenses_box_file_inward_qty" id="txt_expenses_box_file_inward_qty"  size="10" value="<?php echo $expenses_box ?>" disabled="disabled"  /></center></td>
<td><center><input type="text" name="txt_expenses_box_file_qty" id="txt_expenses_box_file_qty" size="10"  onkeyup="qtyvalidation10();" onblur="total()" /></center></td><td><center><input type="text" name="txt_balance_expenses_box_file_qty" id="txt_balance_expenses_box_file_qty" size="10" disabled="disabled" value="<?php echo $expenses_box ?>"   /></center></td>
 </tr>


<?php
$other_file_count = sizeof($other_name);

for($k=0;$k<$other_file_count;$k++)
{
  ?>
  <tr><td><label><b>Other:</b></label></td><td><?php echo '<input type="text" name="txt_other_file_name'.$k.'" id="txt_other_file_name'.$k.'" value="'.$other_name[$k].'" />'.'</td>'.'
<td colspan="3">'.'<center>'.'<input type="text" name="txt_other_file_inward_qty'.$k.'" id="txt_other_file_inward_qty'.$k.'"  size="10" value="'.$other_quantity[$k].'" disabled="disabled"  />'.'</center>'.'</td>'.'
<td>'.'<center>'.'<input type="text" name="txt_other_file_qty'.$k.'" id="txt_other_file_qty'.$k.'" size="10"  onkeyup="qtyvalidation13();" onblur="total();"  />'.'</center>'.'</td>'.'<td>'.'<center>'.'<input type="text" name="txt_balance_other_file_qty'.$k.'" id="txt_balance_other_file_qty'.$k.'" size="10" disabled="disabled" value="'.$other_quantity[$k].'"   />'.'</center>'.'</td>'.'</tr>';

}

if($other_file_count == 0)
{
?>
 <tr style="display:none"><td><label><b>Other:</b></label></td><td><?php echo '<input type="text" name="txt_other_file_name0" id="txt_other_file_name0" value="" />'.'</td>'.'
<td colspan="3">'.'<center>'.'<input type="text" name="txt_other_file_inward_qty0" id="txt_other_file_inward_qty0"  size="10" value="0" disabled="disabled"  />'.'</center>'.'</td>'.'
<td>'.'<center>'.'<input type="text" name="txt_other_file_qty0" id="txt_other_file_qty0" size="10"  onkeyup="qtyvalidation13();"  />'.'</center>'.'</td>'.'<td>'.'<center>'.'<input type="text" name="txt_balance_other_file_qty0" id="txt_balance_other_file_qty0" size="10" disabled="disabled" value="0"   />'.'</center>'.'</td>'.'</tr>';

}
?>


<input type="text" name="txt_k" id="txt_k" value="<?php echo $k; ?>" style="display:none" />
<input type="text" name="txt_discrepancy" id="txt_discrepancy" style="display:none" />

<tr><td><b>Total<font color="#FF0000">*</font></b><input type="button" name="btn_total" value="Total" onclick="total()" /></td><td colspan="4" style="text-align:right"><input type="text"  size="10"  value="<?php echo $total; ?>" disabled="disabled" /></td><!--<td><center><input type="text" name="txt_last_total_qty" id="txt_last_total_qty" size="10" value="<?php echo $last_total_qty; ?>"  /></center></td> --><td><center><input type="text" name="txt_total_qty" id="txt_total_qty" size="10"  /></center></td>
<td><center><input type="text" name="txt_balance_qty" id="txt_balance_qty" size="10" disabled="disabled"  value="<?php echo $total; ?>"  /></center></td>
</tr>



<?php 
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<tr style="display:none;"><td><label><b>In Time</b></label></td><td colspan="3"><input type="text" name="txt_in_time" id="txt_in_time" size="30" value="<?php echo $time ?>" disabled="disabled"  /></tr>
<tr><td colspan="7"><center><input type="button" name="btn_add_outward_record" id="btn_add_outward_record" value="Save" onclick="btn_printenable(this.form)" /><input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" /><input type="submit" name="btn_print" id="btn_print" value="Print" disabled="disabled"/></center></td></tr>

</table>

</form>

<center><table width="700" align="center">
<?php
//include("update_outward_file_upload.php");
//update_outward_file_upload($code,'outward_record.php',$_POST,'outward_no',$code);
include("generic_file_upload.php");
generic_file_upload('','','','outward_record.php',$_POST,'txt_cust_code',$code, '/INTERNAL WORK/OUTWARD/', 'OUTWARD');

?>
</table>

<div id="error_13"></div>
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
