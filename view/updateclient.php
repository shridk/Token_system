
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
<!--<script type="text/javascript" src="../js/jquery.min.js"></script>
  <script type="text/javascript" src="../js/jquery.timepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../css/jquery.timepicker.css" />
<meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  <script type="text/javascript" src="../js/rainbow.js"></script>
  <link rel="stylesheet" type="text/css" href="../css/rainbow.css" />

  <script type="text/javascript" src="../js/jquery-ui.min.js"></script>  
  <link rel="stylesheet" type="text/css" href="../css/jquery-ui.css" /> -->
<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:550px;
	height:400px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>

<link href="../_assets/css/StyleSheet.css" rel="stylesheet" type="text/css" />
<link href="../_assets/css/confirm.css" rel="stylesheet" type="text/css" />    
<!--<script src="../_assets/js/jquery-1.2.6.min.js" type="text/javascript"></script> -->
<script src="../_assets/js/jquery.simplemodal-1.1.1.js" type="text/javascript"></script>

 <script type="text/javascript">
    $(document).ready(function() {
        $(".deleteCustomer").click(function(ev) {
            ev.preventDefault();
            var msg = $(this).attr("title");
            $("#HiddenFieldRowId").val($(this).parent("tr").find(".id").val());
            confirm(msg + "?");
        });

        $("#addNewCustomerImg").click(function(ev) {
            ev.preventDefault();
            $("#txt_item_code").val("");
            $("#txt_item_name").val("");
            $("#cmb_item_type").val("");
            $("#cmb_item_origin").val("");
			$("#txt_item_description").val("");


            $("#addNewCustomer").modal({
                onOpen: modalOpenAddCustomer,
                onClose: modalOnClose,
                persist: true,
                containerCss: ({ width: "600px", height: "550px", marginLeft: "-250px", marginTop: "55px"})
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

        dialog.data.find(".modalheader span").html("Add Tasks");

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

    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Client Token</title>

    <script type="text/javascript">
	function validatestatus()
	{
	  var status = document.getElementById("txt_status").value;
	  var uname = document.getElementById("txt_session_name").value;
	  var type_of_ct = document.getElementById("txt_type_ct").value;

	  var obj1 = document.getElementById("btn_updateclient");
	  if(status == 'Complete' && uname!='admin')
	  {
	    if(type_of_ct != 'Select')
		{
	   	 obj1.disabled = true;
		}
	  }
	  else
	  {
	    obj1.disabled = false;
	  }
	}

function btn_enable(form)
{
var select_form = document.getElementById('cmb_select_form').value;
var financial_year = document.getElementById('txt_year');
var objA1 = document.getElementById('btn_updateclient');
var objA3 = document.getElementById('btn_next');


  if(select_form != 'select' && financial_year.value.length==9)
  {
	objA1.disabled = true ;
	objA3.disabled = false; 


  }
  else
  {
    objA1.disabled = false ;
	objA3.disabled = true; 
  }

}



//create form


function find_client()
{       

//alert("Here");
        //document.getElementById("tr_btn").style.display='block';
		str1 = document.getElementById("txt_token_no").value;
		str2 = document.getElementById("cmb_select_form").value;
		str3 = document.getElementById("txt_cust_code").value;
		str4 = document.getElementById("txt_year").value;
		str5 = document.getElementById("txt_origin").value;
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
		/*var btn_creat_task = document.getElementById('bt_create_task');
		
		if(select_form == 'select')
		{
		  btn_creat_task.style.display ='block' ;
		 
		
		}*/
		//else
		{
		var financial_year = document.getElementById('txt_year');
					if(financial_year.value.length==9)
					{}
					else
					{alert("Please Enter Currect Financial Year");
					 return false;
					}
		}
		
	xmlhttp.open("POST","find_client_for_update.php?id="+str1+"&id1="+str2+"&id2="+str3+"&id3="+str4+"&id4="+str5,true);
	xmlhttp.send();
}


//end of create form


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

	</script>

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

    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

<!--    <script type="text/javascript" src="../jquery.js"></script>
 -->    <script type="text/javascript" src="../script.js"></script>
  
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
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
<?php include('generic_logout.php'); ?>                                                </div>
                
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
                                        <h2 class="art-postheader"><center>Update Client Token</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent"><?php

$sq = mysql_query("select * from client_info where token_no='$_POST[txt_token_no]'");
while($row = mysql_fetch_assoc($sq))
{
$token_no = $_POST['txt_token_no'];
?>

<?php

    $sq_table_name = mysql_query("select cust_code from customer_master where cust_name='$row[client_name]'");
	$row_table_name = mysql_fetch_assoc($sq_table_name);	
	$table_name = $row_table_name['cust_code'];

?>

<form action="../report/client_info.php" name="customer_info"  method="post" target="_blank" >
<table class="table" width="750" align="center" border="1">
<input type="text" name="txt_origin" id="txt_origin" value="client_token" style="display:none"/>
<tr style="display:none"><td><input type="text" name="txt_session_name" id="txt_session_name" value="<?php echo $_SESSION['txt_login_name']; ?>" /></td></tr>

<!--<tr><td colspan="6"><b><center>Client Token</center></b></td></tr>
 -->
<tr><td><label><b>Token NO<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_token_no" id="txt_token_no" size="30" value="<?php echo $row['token_no']; ?>" readonly="readonly" /></td><td><label><b>Date<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo dateconvert($row['date']); ?>" disabled="disabled" />

<!--<input type="text" name="txt_date" id="txt_date" size="10" value="<!--?php echo $row['date']; ?>" style="display:none"/> -->

<button id="f_btn1">...</button></td></tr>

<?php
$current_date = date('Y-m-d');
if($row['date'] != $current_date && $row['status'] != 'Complete')
{
  ?>
  
  <tr><td><b>Update Date</b></td><td colspan="3"><input type="text" name="txt_update_date" id="txt_update_date" value="<?php echo dateconvert($current_date); ?>" disabled="disabled" /></td></tr>
  <?php
}

?>

<tr><td><b>Type of Client Tokens<font color="#FF0000">*</font></b></td><td colspan="3">
<?php
$tokentype_array = array("By Incoming Email","By Outgoing Email","By Incoming Phone","By Outgoing Phone","Outside Visit","Client Visit");

$len = sizeof($tokentype_array);
?>
<select name="txt_type_ct" id="txt_type_ct" disabled="disabled">
<option selected="selected"><?php echo $row['client_type']; ?></option>
<?php

for($i=0;$i<$len;$i++)
{
    if($tokentype_array[$i] != $row['client_type'])
	{
	  echo "<option value='$tokentype_array[$i]'>$tokentype_array[$i]</option>";
    }
}
?>


</select></td></tr>

<tr><td><label><b>Client Name<font color="#FF0000">*</font></b></label></td><td colspan="3"><input type="text" name="txt_client_name" id="txt_client_name" size="30" disabled="disabled" value="<?php echo $row['client_name']; ?>" /></td><input type="text" name="txt_cust_code" id="txt_cust_code" size="10"  onkeyup="displaycustinfo()" disabled="disabled" value="<?php echo $table_name; ?>" style="display:none"/></tr>

<tr><td><label><b>Company</b></label></td><td colspan="3"><input type="text" name="txt_company" id="txt_company" size="30" value="<?php echo $row['company']; ?>" disabled="disabled" /></td></tr>

<tr><td><label><b>Contact NO</b></label></td><td colspan="3"><input type="text" name="txt_contact_no" id="txt_contact_no" size="30" value="<?php echo $row['contact_no']; ?>" disabled="disabled" /></td></tr>

<?php

//$intime = date('h:i a', $row['in_time']);
if($row['client_type']=='Outside Visit')
{
     date_default_timezone_set('Asia/Calcutta');
    $intime = date('h:i a', $row['in_time']);
	if($row['out_time'] == '')
	{
	   date_default_timezone_set('Asia/Calcutta');
	   $outtime = date('h:i a', time());

	}
	else if($row['out_time'] != '' && $row['status'] == 'Complete')
	{
	  // date_default_timezone_set('Asia/Calcutta');
	   $outtime = date('h:i a', $row['out_time']);
	}
	else
	{
	   $outtime = date('h:i a', $row['out_time']);
	}
	
	
}
else if($row['status'] == 'Complete')
{
	date_default_timezone_set('Asia/Calcutta');
	$outtime = date('h:i a', $row['out_time']);
	$intime = date('h:i a', $row['in_time']);
	
}
else
{
    date_default_timezone_set('Asia/Calcutta');
	$intime = date('h:i a', $row['in_time']);
	$outtime = date('h:i a', time());
}
?>
<tr><td><label><b>In time</b></label></td><td colspan="3"><input type="text" name="txt_intime" id="txt_intime" size="30" value="<?php echo $intime; ?>" disabled="disabled" /></td>
</tr>
<?php
if($row['client_type'] != 'Outside Visit')
{
?>
<tr><td><label><b>Out time</b></label></td><td colspan="3"><input type="text" name="txt_outtime" id="txt_outtime" size="30" value="<?php echo $outtime; ?>" disabled="disabled" /></td>
</tr>
<?php
}
else if($row['client_type'] == 'Outside Visit' && $row['status'] == 'Complete')
{
?>
<tr><td><label><b>Out time</b></label></td><td colspan="3"><input type="text" name="txt_outtime" id="txt_outtime" size="30" value="<?php echo $outtime; ?>" disabled="disabled" /></td>
</tr>
<?php
}
else
{
?>
<tr><td><label><b>Out time</b></label></td><td colspan="3"><input type="text" name="txt_outtime" id="txt_outtime" size="30" value="<?php echo $outtime; ?>" /></td>
</tr>
<script type="text/javascript">
		  $(function() {
			$('#txt_outtime').timepicker();
		  });
		</script>
<?php
}
?>

<tr><td><label><b>Email</b></label></td><td colspan="3"><input type="text" name="txt_email" id="txt_email" size="30" value="<?php echo $row['email']; ?>" disabled="disabled"/></td></tr>

<tr><td><label id="label_to_change"><b>Visitors Name<font color="#FF0000">*</font></b></label></td><td colspan="3"><input type="text" name="txt_visitors_name" id="txt_visitors_name" size="30" value="<?php echo $row['visitors_name']; ?>" /></td></tr>

<tr><td><label><b>Visit Purpose</b></label></td><td><input type="text" name="txt_client_reply" id="txt_client_reply" size="30" value="<?php echo $row['client_replay']; ?>" /></td><td><label><b>Mobile No.</b></label></td><td><input type="text" name="txt_mob" id="txt_mob" size="20" value="<?php echo $row['mob_no']; ?>" /></td></tr>
<tr style="display:none"><td><label><b>Category</b></label></td>

<td colspan="3">

<a href="tan_registration.php"><b>TAN Registration</b></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="chk_tan_reg" id="chk_tan_reg" value="TAN Registration" <?php 
if($row['tan_reg']!='')
{
?> checked="checked" <?php } ?> />

&nbsp;&nbsp;&nbsp;<a href="pan_registration.php"><b>PAN Registration</b></a>&nbsp;&nbsp;<input type="checkbox" name="chk_pan_reg" id="chk_pan_reg" value="PAN Registration" <?php 
if($row['pan_reg']!='')
{
?> checked="checked" <?php } ?> />

&nbsp;&nbsp;&nbsp;<a href="shopact_registration.php"><b>Shopact Registration</b></a><input type="checkbox" name="chk_shopact_reg" id="chk_shopact_reg" value="Shopact Registration" <?php 
if($row['shopact_reg']!='')
{
?> checked="checked" <?php } ?>
/>&nbsp;&nbsp;&nbsp;<a href="shopact_renewal.php"><b>Shopact Renewal</b></a><input type="checkbox" name="chk_shopact_renewal" id="chk_shopact_renewal" value="Shopact Renewal"  <?php 
if($row['shopact_renewal']!='')
{
?> checked="checked" <?php } ?>

/>
<br /><a href="shopact_cancellation.php"><b>Shopact Cancellation</b></a><input type="checkbox" name="chk_shopact_cancel" id="chk_shopact_cancel" value="Shopact Cancellation"  <?php 
if($row['shopact_cancellation']!='')
{
?> checked="checked" <?php } ?>/>
&nbsp; &nbsp;<a href="income_tax_return.php"><b>Income Tax return</b></a><input type="checkbox" name="chk_income_tax_return" id="chk_income_tax_return" value="Income Tax return"  <?php 
if($row['income_tax_return']!='')
{
?> checked="checked" <?php } ?>/>
&nbsp;&nbsp;&nbsp;<a href="vat_registration.php"><b>VAT Registration</b></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="chk_vat_reg" id="chk_vat_reg" value="VAT Registration"  <?php 
if($row['vat_reg']!='')
{
?> checked="checked" <?php } ?>/></td></tr>
<?php
$status = $row['status'];
?>

<tr>
<td><label><b>Status</b></label></td><td colspan="3"><select name="txt_status" id="txt_status"><option selected="selected"><?php echo $row['status']; ?></option><option>Complete</option><option>Pending</option><option>Workin Progress</option></select></td>
</tr>





<!--</td><td><b>Selected Form</b></td><td><input type="text" name="cmb_select_form" id="cmb_select_form" size="30" value="<?php echo $row['form_name']; ?>" disabled="disabled"/></td> -->

<?php 

if($row['form_name']=='select' || $row['form_name']=='')
{
?>
<tr>

<td><label><b>Department</b></label></td><td colspan="3"><select name="txt_dept" id="txt_dept">

<?php
$dept_no =  $row['department'];
$sq5 = mysql_query("select * from dept where dept_no='$row[department]'");
while($r = mysql_fetch_assoc($sq5))
{
echo "<option selected='selected' value='$r[dept_no]'>$r[dept_name]</option>";

}
$sq2= "select * from dept";
$result1 = mysql_query($sq2);
while($row1 = mysql_fetch_array($result1)) 
{
echo "<option value='$row1[dept_no]'>$row1[dept_name]</option>";
}
?>

</select><input type="button" id="addNewCustomerImg" value="Add Tasks" style="display:none" />
</td>
</tr>

<tr><td><label><b>Select Form/Tasks</b></label></td><td><select name="cmb_select_form" id="cmb_select_form" style="width:250px">
<?php
$form_name =  $row['form_name'];
//echo "select * from tasks where task_name='$row[form_name]'";
$sq_form_name = mysql_query("select * from tasks where task_name='$row[form_name]'");
while($res_form_name = mysql_fetch_assoc($sq_form_name))
{
?>
<option value='Select'>Select</option>
<?php 
echo "<option selected='selected' value='$res_form_name[task_name]'>$res_form_name[task_name]</option>";
}
?>
</select>
</td>
<td><b>Financial Year</b></td><td><input type="text" name="txt_year" id="txt_year" onkeyup="validateyearbox(this.id)"  value="<?php echo $row['year']; ?>" /> e.g. 2013-2014</td>



<?php
}
else
{
?>
<tr>

<td><label><b>Department</b></label></td><td colspan="3"><select name="txt_dept" id="txt_dept" disabled="disabled" style="width:250px">
<?php
$dept_no =  $row['department'];
$sq5 = mysql_query("select * from dept where dept_no='$row[department]'");
while($r = mysql_fetch_assoc($sq5))
{
?>

<option value='Select'>Select</option>
<?php
echo "<option selected='selected' value='$r[dept_no]'>$r[dept_name]</option>";


}
?>

</select><input type="button" id="addNewCustomerImg" value="Add Tasks" style="display:none" />
</td>
</tr>

<td><b>Selected Form/Tasks</b></td><td><input type="text" name="cmb_select_form" id="cmb_select_form" size="50" value="<?php echo $row['form_name']; ?>" disabled="disabled"/></td> 
<td><b>Financial Year</b></td><td><input type="text" name="txt_year" id="txt_year" value="<?php echo $row['year']; ?>" disabled="disabled"/></td>

<?php
}
?>


</tr>

<tr><td><label><b>Visitor Remark</b></label></td><td colspan="3"><input type="text" name="txt_visitor_remark" id="txt_visitor_remark" size="30" value="<?php echo $row['visitor_remark']; ?>" /></td></tr>

<tr><td><label><b>Office Remark</b></label></td><td colspan="3"><input type="text" name="txt_office_remark" id="txt_office_remark" size="30" value="<?php echo $row['office_remark']; ?>" /></td></tr>


<tr><td><label><b>Attended By</b></label></td><td>
<?php
$attended_by = '';
$sq10 = mysql_query("select * from emp where emp_no='$row[attended_by]' and  status<>'disabled'");
while($r1 = mysql_fetch_assoc($sq10))
{
  $attended_by = $r1['emp_name'];
  $attended_by_no = $r1['emp_no'];
}

?>


<select name="txt_attended_by" id="txt_attended_by">
<option value='select'>Select</option>
<?php

$sq4= "select * from emp where  status<>'disabled'";
$result = mysql_query($sq4);
echo "<option selected='selected' value='$attended_by_no'>$attended_by</option>";
while($row1 = mysql_fetch_array($result)) 
{
echo "<option value='$row1[emp_no]'>$row1[emp_name]</option>";
}

?>

</select></td><td><label><b>Assigned To</b></label></td><td>
<?php
$assigned_to = '';
$assigned_to_no = '';
$sq10 = mysql_query("select * from emp where emp_no='$row[assigned_to]' and  status<>'disabled'");
while($r1 = mysql_fetch_assoc($sq10))
{
  $assigned_to = $r1['emp_name'];
  $assigned_to_no = $r1['emp_no'];
}

?>
<select name="txt_assigned_to" id="txt_assigned_to">
<option value='select'>Select</option>
<?php

$sq4= "select * from emp where status<>'disabled'";
$result = mysql_query($sq4);
echo "<option selected='selected' value='$assigned_to_no'>$assigned_to</option>";
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}

?>

</select></td></tr>


<?php
if($_SESSION['txt_login_name'] != 'admin' && $status == 'Complete')
{

?>
<tr><td colspan="4"><center><input type="button" name="btn_updateclient" id="btn_updateclient" value="Update" disabled="disabled" />
<input type="submit" name="btn_print" id="btn_print" value="Print" /><input type="reset" name="btn_reset" value="Cancel" /></center></td></tr>
<?php
}
else
{

?>
<tr><td colspan="4"><center><input type="button" name="btn_updateclient" id="btn_updateclient" value="Update" onclick="validatestatus();btn_enable(this.form);" /><input type="submit" name="btn_print" id="btn_print" value="Print" /><input type="reset" name="btn_reset" value="Cancel" /><input type="button" name="btn_next" id="btn_next" onclick="find_client();" value="Next" disabled="disabled" /></center></td></tr>


<?php
}
?>
</table>
</form>

<table width="750" id="table_form">
<tbody>
</tbody>
</table>

<?php
}
?>



<div id="error"></div>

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
       
    </div><div class="art-layout-cell layout-item-0" style="width: 50%;">
        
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


<div id="addNewCustomer" style="display:none;">
<div class="modalheader"><span></span></div>
<div class="modalbody">
<div style="padding:10px;">

<div id="addNewCustomerFields">
 <form id="addcusttasks" action="#"  method="post">
	<div style="overflow:auto" id="timediv" class="table">									   
<table id="dataTbl">
<tr><td>
<?php
$buf = '';

$i = 0;
$checked = '';

$sql = mysql_query("select * from tasks where dept_no='$dept_no'");
while($r1 = mysql_fetch_assoc($sql))
{

  if($buf != $r1['dept_no'])
  {
  ?>
  <label><b><br /><br />
  <?php
  $sql1 = mysql_query("select * from dept where dept_no='$r1[dept_no]'");
  while($r2 = mysql_fetch_assoc($sql1))
  {
   echo '<input type="checkbox" value="'.$r1['task_id'].'@'.$r1['dept_no'].'" name="chk_task'.$i.'" id="chk_task'.$i.'" style="display:none" />'; 
   echo $r2['dept_name']."\n";
   $buf = $r1['dept_no'];
    $i = $i + 1;
  }
  ?>
  </b></label></td></tr>
  <tr><td>
  <?php 
  $q1 = mysql_query("select * from client_token_tasks where token_no='$token_no' and task_id='$r1[task_id]'");
  if($rq1 = mysql_fetch_assoc($q1))
  {
   	$checked = 'checked="checked"';
  }
  else
  {
  	$checked = '';
  }
  echo '<input type="checkbox" value="'.$r1['task_id'].'@'.$r1['dept_no'].'" name="chk_task'.$i.'" id="chk_task'.$i.'" '.$checked.' />'; 
  
  ?>
  <label><b><?php echo $r1['task_name']; ?></b></label>
  <label><?php echo $r1['task_desc']; ?></label> <br /> 
  <?php
  $i = $i + 1;
}
else
{
 ?>
  </label></td></tr>
  <tr><td>
 <?php 
 
 $q1 = mysql_query("select * from client_token_tasks where token_no='$token_no' and task_id='$r1[task_id]'");
  if($rq1 = mysql_fetch_assoc($q1))
  {
   	$checked = 'checked="checked"';
  }
  else
  {
  	$checked = '';
  }
 
 echo '<input type="checkbox" value="'.$r1['task_id'].'@'.$r1['dept_no'].'" name="chk_task'.$i.'" id="chk_task'.$i.'" '.$checked.' />'; ?>
  <label><b><?php echo $r1['task_name']; ?></b></label>
  <label><?php echo $r1['task_desc']; ?></label> <br /> 
  <?php 
  $i = $i + 1;
}
}

?>

</td></tr>
</table>
</div>

 

<center><input type="button" name="btn_updateclienttasks" id="btn_updateclienttasks" value="Save" /></center>
</form>
 <center><div id="error1"></div> </center>
</div>

</div></div></div>

<script type="text/javascript" src="../js/ajax.js"></script>

</body>
</html>
