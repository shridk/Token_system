<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
function progress_bar()
{
    var randomValue = Math.floor(Math.random() * (100 - 10 + 1) + 10);
	
    var element = $("#demo-progress-bar").html();
	
    $("#demo-progress-bar").html("").html(element);
	
    $("#demo-progress-bar .bar").attr('aria-valuetransitiongoal',randomValue);
	
    var percent = $('#progress_bar-percent').val();
	
    if(percent=="percentage"){
        percent = true;
    }else{
        percent = false;
    }
	//alert("test");
    $("#demo-progress-bar .bar").progressbar({
        display_text: "fill",
        done: function(current_percentage) {
            $("#demo-progress-bar .bar span").show("slow");
        },
        use_percentage: percent
    });
	
}

function displaycustinfo()
{
var str = document.getElementById('txt_cust_code').value;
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
var myTable = document.getElementById('displaycustinfo');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","displaycustinfo.php?id="+str,true);
xmlhttp.send();
//document.getElementById('cmb_client_code1').value='';
}


function setintime()
{
  document.getElementById("txt_intime").value = document.getElementById("txt_intime1").value;
  
}

function token_type_check()
{

var type_token_value = document.getElementById('txt_type_ct').value;

if (type_token_value == 'By Incoming Phone')
{
document.getElementById("visitor_name").innerHTML = 'Receiver Name';
document.getElementById("visit_purpose").innerHTML = 'Phone Purpose';
setintime();
}

else if (type_token_value == 'By Incoming Email')
{
document.getElementById("visitor_name").innerHTML = 'Receiver Name';
document.getElementById("visit_purpose").innerHTML = 'Mail Purpose';
setintime();
}
else if(type_token_value == 'By Outgoing Phone')
{
document.getElementById("visitor_name").innerHTML = 'Caller Name';
document.getElementById("visit_purpose").innerHTML = 'Phone Purpose';
setintime();
}
else if(type_token_value == 'By Outgoing Email')
{
document.getElementById("visitor_name").innerHTML = 'Sender Name';
document.getElementById("visit_purpose").innerHTML = 'Mail Purpose';
setintime();
}
else
{
document.getElementById("visitor_name").innerHTML = 'Visitors Name';
document.getElementById("visit_purpose").innerHTML = 'Visit Purpose';
setintime();
}



if (type_token_value == 'Outside Visit')
{
var obj_in_time = document.getElementById('txt_intime');
var obj_out_time = document.getElementById('txt_outtime');
obj_in_time.disabled = false;
obj_out_time.disabled = false;
document.getElementById('txt_intime').value= '';
document.getElementById('visitor_name').innerHTML= 'Visitors To';
document.getElementById("visit_purpose").innerHTML = 'Visit Purpose';
}
else
{
var obj_in_time = document.getElementById('txt_intime');
var obj_out_time = document.getElementById('txt_outtime');
obj_in_time.disabled = true;
obj_out_time.disabled = true;

}
}




		



function btn_printenable(form)
{
var objA1 = document.getElementById('btn_addclient');
var objA3 = document.getElementById('btn_next');
var objA2 = document.getElementById('btn_reset');


var a = document.getElementById('txt_token_no').value;
var b = document.getElementById('txt_date').value;
var c = document.getElementById('txt_visitors_name').value;
var d = document.getElementById('txt_client_name').value;
var e = document.getElementById('txt_type_ct').value;
var f = document.getElementById('txt_dept').value;
var g = document.getElementById('txt_intime').value;
var outtime = document.getElementById('txt_outtime').value;
var select_form = document.getElementById('cmb_select_form').value;
var financial_year = document.getElementById('txt_year');
re = /^\s*([01]?\d|2[0-3]):?([0-5]\d)\s*([ap]m)$/;
 
 
 if(!customer_info.txt_intime.value.match(re)) 
 { 
 		//alert("Invalid time format: " + customer_info.txt_intime.value); 
 		customer_info.txt_intime.focus(); 
 		return false; 
 }
 
 
  if(outtime != '')
  {
	  
	  if(!customer_info.txt_outtime.value.match(re)) 
		 { 
 		//alert("Invalid Out time format: " + customer_info.txt_outtime.value); 
 		customer_info.txt_outtime.focus(); 
 		return false; 
 		}
	    
  }

 if(a!='' && b!='' && c!='' && d!='' && e!='Select' && f!='Select' && g!='')
{
  if(select_form != 'select' && financial_year.value.length!=9)
  { return false;}
  	
		
  objA1.disabled = true;
  objA2.disabled = true;
  objA3.disabled = false;
}
}
	
	

//for finding Client	
function find_client()
{       

//alert("Here");
document.getElementById("tr_btn").style.display='block';
		str1 = document.getElementById("txt_token_no").value;
		str2 = document.getElementById("cmb_select_form").value;
		str3 = document.getElementById("txt_cust_code").value;
		str4 = document.getElementById("txt_year").value;
		str5 = document.getElementById("txt_origin").value;
	if(str2 == 'select')
{
  return false ;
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
	var myTable = document.getElementById('table_form');
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML = xmlhttp.responseText;
	
	}
	}
	 
		var select_form = document.getElementById('cmb_select_form').value;
		
		{
		var financial_year = document.getElementById('txt_year');
					if(financial_year.value.length==9)
					{}
					else
					{alert("Please Enter Currect Financial Year");
					 return false;
					}
		}
		
	xmlhttp.open("POST","find_client.php?id="+str1+"&id1="+str2+"&id2="+str3+"&id3="+str4+"&id4="+str5,true);
	xmlhttp.send();
}

//year validation
function validateyearbox(id)
{
	var str = document.getElementById(id).value;
	if (document.getElementById(id).value.length < 4 )
	{	}
	else if (document.getElementById(id).value.length > 4)
	{	document.getElementById(id).value ='';	}
	else
	{
		var start_year =document.getElementById(id).value;
		var end_year=start_year;
		end_year++;
		document.getElementById(id).value = start_year+"-"+end_year;
	}
}

<script type="text/javascript">

function show_attachment()
{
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
var myTable = document.getElementById('tbl_show_attachment');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","show_attachment11.php",true);
xmlhttp.send();
}


    $(document).ready(function() {
        $(".deleteCustomer").click(function(ev) {
            ev.preventDefault();
            var msg = $(this).attr("title");
            $("#HiddenFieldRowId").val($(this).parent("tr").find(".id").val());
            confirm(msg + "?");
        });

        $("#btn_send_email").click(function(ev) {
            ev.preventDefault();
            $("#txt_item_code").val("");//cmb_category
            $("#txt_item_name").val("");
            $("#cmb_item_type").val("");
            $("#cmb_item_origin").val("");
			$("#txt_item_description").val("");


            $("#addNewCustomer").modal({
                onOpen: modalOpenAddCustomer,
                onClose: modalOnClose,
                persist: true,
                containerCss: ({ width: "500px", height: "500px", marginLeft: "-250px"})
            });
        });

        $("#addNewCustomerInstructionsImg").click(function(ev) {
            toggleAddCustomerInstructions();
        });

        $("#addNewCustomerInstructionsLink").click(function(ev) {
            ev.preventDefault();
            toggleAddCustomerInstructions();
        });

        $("#addNewCustomerInstructionsClose").click(function(ev) {
            ev.preventDefault();
            toggleAddCustomerInstructions();
        });

        $("#customerResponse").fadeOut(5000);
    });

    function confirm(message) {
        $("#confirm").modal({
            close: true,
            overlayId: 'confirmModalOverlay',
            containerId: 'confirmModalContainer',
            onClose: modalOnClose,
            onShow: function modalShow(dialog) {
                dialog.overlay.fadeIn('fast', function() {
                    dialog.container.fadeIn('fast', function() {
                        dialog.data.hide().slideDown('slow');
                    });
                });

                dialog.data.find(".confirmmessage").append(message);

                // Yes button clicked
                dialog.data.find("#ButtonYes").click(function(ev) {
                    ev.preventDefault();
                    $.modal.close();
                    alert('The customer would of been deleted.');
                    //$("#ButtonDeleteCustomer").click();
                });
            }
        })
    }

    function modalOpenAddCustomer(dialog) {
        dialog.overlay.fadeIn('fast', function() {
            dialog.container.fadeIn('fast', function() {
                dialog.data.hide().slideDown('slow');
            });
        });

        dialog.data.find(".modalheader span").html("Email Information");

        // if the user clicks "yes"
        dialog.data.find("#ButtonAddCustomer").click(function(ev) {
            ev.preventDefault();

            //Perfom validation
         //   if (Page_ClientValidate("addCustomer")) {
               // $.modal.close();
               // $("#ButtonHiddenAddCustomer").click();
          //  }
            
        });
    }

    function toggleAddCustomerInstructions() {
        $("#addNewCustomerFields").toggle();
        $("#addNewCustomerInstructions").toggle()
    }

   function modalOnClose(dialog) {
       dialog.data.fadeOut('fast', function() {
           dialog.container.slideUp('fast', function() {
               dialog.overlay.fadeOut('fast', function() {
                   $.modal.close(); // must call this to have SimpleModal                   
                   // re-insert the data correctly and
                   // clean up the dialog elements
               });
           });
       });
    }    
                                 
</script>
 <link rel="stylesheet" href="../style.css" type="text/css" media="screen" /> 
 
<script type="text/javascript">

$(function() {


		$(".low input[type='button']").click(function(){
		
				var arr = $(this).attr("name").split("2");
				var from = arr[0];
				var to = arr[1];
				$("#" + from + " option:selected").each(function(){
           $("#" + to).append($(this).clone());
		   $(this).remove();
        });
		});
});





</script>
<!--?php

{
	$count = 0;
	
	$sql = mysql_query("SELECT  email FROM customer_master
	WHERE status ='Active' and 1 = ( FLOOR( DATEDIFF( DATE_ADD( DATE( NOW( ) ) , INTERVAL 7 
	DAY ) ,  `b_date` ) / 365.25 ) ) - ( FLOOR( DATEDIFF( DATE( NOW( ) ) ,  `b_date` ) / 365.25 ) ) 
	ORDER BY MONTH(  `b_date` ) , DAY(  `b_date` ) ");
	
	
	while($row = mysql_fetch_assoc($sql))
	{
	echo $count." ".$row['email']."</br>";
	$count = $count + 1;
	}
	
	$var = $count + 1;
	$code = $var;
}
?-->



<!--for task -->
<script type="text/javascript" src="../js/jquery.min.js"></script> 
<script type="text/javascript">  
          $(function(){
                $('#txt_dept').change(function(){
                 //   console.log($(this));
                    $.get( "dept_form_combo.php" , { option : $(this).val() } , function ( data ) {
                        $ ( '#cmb_select_form' ) . html ( data ) ;						
						
                    } ) ;
                });
            });
		</script>

<script type="text/javascript">
function submitForm(action) {

    form = document.getElementById('customer_info');

    form.action = action;
    form.submit();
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
    <title>Create Client Token</title>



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
<!--<script type="text/javascript" src="../js/jquery_auto.js"></script>  -->
	<script type='text/javascript' src='../js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="../js/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#cmb_client_code1").autocomplete("get_list.php", {
		width: 260,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#cmb_client_code1").result(function(event, data, formatted) {
		$("#txt_cust_code").val(data[1]);
		$("#txt_cust_code_1").val(data[1]);
		displaycustinfo();
	});
	
});
</script> 
<script type="text/javascript">
function btn_enable()
{
  
  if(document.getElementById("error").innerHTML == 'Out time can not be less than In time')
  {
     var objA1 = document.getElementById('btn_addclient');
	 objA1.disabled = false;
  }
}

</script>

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
<!--	<ul class="art-hmenu">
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
  <div class="art-postcontent">
<form action="../report/client_info.php" name="customer_info" id="customer_info"  method="post" onmousemove="btn_enable()">
</form>
<tr><td>

</td></tr>

<table width="750" id="table_form">
<tbody>
</tbody>
</table>
<table width="750">
<tr><td colspan="9"><center><img src="../HappyBirthDay.gif" / height="50" width="150"></center></<td><p id="demo"></p>

<script>
function myFunction() {
    document.getElementById("demo").innerHTML = "mail";
}
</script>
<FORM>
</FORM>
<!--?php
$res = $db->query("SELECT email FROM customer_master");


while ($row = $db->fetchInto($res)) {
    $id = $row[0];
}


$id = $db->fetchOne($res);

$data = $db->getAll($res);
foreach($data as $row)
{
    $id = $row[0];
}
?>


?-->
<tr><td colspan="9"><b><center>
  Customer Birthday List 
    <?php
  echo " From ";
$Today=date('d-M-y');
echo "$Today";
echo " To ";

$NewDate=Date('d-M-y', strtotime("+6 days"));
echo "$NewDate";
?>
</center></b></td></tr>
<?php
echo '<tr>'.'<th width="120">'."Customer Name".'</th>'.'<th width="70">'."Birth Date".'</th>'.'<th width="70">'."Phone No".'</th>'.'<th width="136">'."Email".'</th>'.'</tr>';
?></table>
	<table id="tblDisplay2" width="750">
<tbody>

<?php
										
//echo $diff;
/*
$sq1 = mysql_query("SELECT  `cust_name`,`email` ,`phone_no` , `b_date` , FLOOR( DATEDIFF( DATE( NOW( ) ) ,  `b_date` ) / 365.25 ) AS age_now, FLOOR( DATEDIFF( DATE_ADD( DATE( NOW( ) ) , INTERVAL 30 
DAY ) ,  `b_date` ) / 365.25 ) AS age_future
FROM customer_master
WHERE status ='Active' and 1 = ( FLOOR( DATEDIFF( DATE_ADD( DATE( NOW( ) ) , INTERVAL 7 
DAY ) ,  `b_date` ) / 365.25 ) ) - ( FLOOR( DATEDIFF( DATE( NOW( ) ) ,  `b_date` ) / 365.25 ) ) 
ORDER BY MONTH(  `b_date` ) , DAY(  `b_date` ) ");
*/


$sq1 = mysql_query("SELECT  `cust_name`,`email` ,`phone_no` , `b_date` , FLOOR( DATEDIFF( DATE( NOW( ) ) ,  `b_date` ) / 365.25 ) AS age_now, FLOOR( DATEDIFF( DATE_ADD( DATE( NOW( ) ) , INTERVAL 30 
DAY ) ,  `b_date` ) / 365.25 ) AS age_future
FROM customer_master
WHERE status ='Active' and 1 = ( FLOOR( DATEDIFF( DATE_ADD( DATE( NOW( ) ) , INTERVAL 7 
DAY ) ,  DATE_ADD(b_date, INTERVAL 1
DAY ) ) / 365.25 ) ) - ( FLOOR( DATEDIFF( DATE( NOW( ) ) ,  DATE_ADD(b_date, INTERVAL 1
DAY ) ) / 365.25 ) ) 
ORDER BY MONTH(  `b_date` ) , DAY(  `b_date` ) ");


$count =0;
while($row1 = mysql_fetch_assoc($sq1))
{
$NewDate=date('d-M', strtotime($row1['b_date']));

if($count % 2 == 0)
{
echo '<tr style="background-color:#FFCCCC">'.'<th width="200">'.$row1['cust_name'].'</th>'.'<th width="120">'.$NewDate.'</th>'.'<th width="120">'.$row1['phone_no'].'</th>'.'<th width="136">'.$row1['email'].'</th>'.'</tr>';
}
else
{
echo '<tr>'.'<th width="200">'.$row1['cust_name'].'</th>'.'<th width="120">'.$NewDate.'</th>'.'<th width="120">'.$row1['phone_no'].'</th>'.'<th width="136">'.$row1['email'].'</th>'.'</tr>';
}
$count = $count+1;
}

?>
</tbody>
</table>

<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
      });
	  </script>

<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script> 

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
                                

<p>Copyright � 2011-12. Dahotre & Dahotre</p>
                                                            </div>
                    <div class="cleared"></div>
                </div>
            </div>
    		<div class="cleared"></div>
        </div>
    </div>
    <div class="cleared"></div>
   <p class="art-page-footer">Copyright � 2011-12. All Rights Reserved. Designed & Maintained By<a href="http://www.adikul.com/" target="_blank"> Aaditya Software Solutions</a></p>
    <div class="cleared"></div>
</div>
</div>

</body>
</html>
