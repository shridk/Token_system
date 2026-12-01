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
<script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" />

    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Client Token</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

    <script type="text/javascript" src="../jquery.js"></script>
    <script type="text/javascript" src="../script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
   <script type="text/javascript">
function loadFile() {
	// Retrieve the FileList object from the referenced element ID
	var myFileList = document.getElementById('upload_file').files;
 
	// Grab the first File Object from the FileList
	var myFile = myFileList[0];
 
	// Set some variables containing the three attributes of the file
	var myFileName = myFile.name;
	var myFileSize = myFile.size;
	var myFileType = myFile.type;
 
	// Alert the information we just gathered
	alert("FileName: " + myFileName + "- FileSize: " + myFileSize + " - FileType: " + myFileType);
 
	// Let's upload the complete file object
	uploadFile(myFile);
}

function uploadFile(myFileObject) {
	// Open Our formData Object
	var formData = new FormData();
 
	// Append our file to the formData object
	// Notice the first argument "file" and keep it in mind
	formData.append('my_uploaded_file', myFileObject);

	// Create our XMLHttpRequest Object
	var xhr = new XMLHttpRequest();
 
	// Open our connection using the POST method
	xhr.open("POST", '../controller/upload_file.php');

	// Send the file
	xhr.send(formData);
}



</script>
</script>
<link href="../_assets/css/StyleSheet.css" rel="stylesheet" type="text/css" />
<link href="../_assets/css/confirm.css" rel="stylesheet" type="text/css" />    
<script src="../_assets/js/jquery-1.2.6.min.js" type="text/javascript"></script>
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
                containerCss: ({ width: "600px", height: "550px", marginLeft: "-250px"})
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
	


    function confirm1(message) {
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

<script type="text/javascript">
    $(document).ready(function() {
        $(".deleteCustomer").click(function(ev) {
            ev.preventDefault();
            var msg = $(this).attr("title");
            $("#HiddenFieldRowId").val($(this).parent("tr").find(".id").val());
            confirm(msg + "?");
        });

        $("#addNewCustomerImg3").click(function(ev) {
            ev.preventDefault();
            $("#txt_item_code").val("");
            $("#txt_item_name").val("");
            $("#cmb_item_type").val("");
            $("#cmb_item_origin").val("");
			$("#txt_item_description").val("");


            $("#addNewCustomer3").modal({
                onOpen: modalOpenAddCustomer,
                onClose: modalOnClose,
                persist: true,
                containerCss: ({ width: "600px", height: "550px", marginLeft: "-250px"})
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
	


    function confirm1(message) {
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

        dialog.data.find(".modalheader span").html("Add Sectors");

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
	
function btn_printenable(form)
{
var objA1 = document.getElementById('btn_updatecustomer');
var a = document.getElementById('txt_customer_name').value;
var b = document.getElementById('txt_customer_address1').value;
var c = document.getElementById('txt_landline').value;
var d = document.getElementById('txt_email').value;

 if(a!='' && b!='' && c!='' && d!='')
{
  objA1.disabled = true;

}
}

function btn_update_enable()
{
  if(document.getElementById("error").innerHTML == 'PAN is mandatory')
  {
     var objA1 = document.getElementById('btn_updatecustomer');
	 objA1.disabled = false;
  }
}
   

</script>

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


<script type="text/javascript">
function validateForm()
{

 var x=document.forms["customer_info"]["txt_email"].value;
 if(x!=null || x!='')
 {
var atpos=x.indexOf("@");
var dotpos=x.lastIndexOf(".");
if (atpos<1 || dotpos<atpos+2 || dotpos+2>=x.length)
  {
  alert("Not a valid e-mail address");
  return false;
  }
  } 
}


</script>

<script type="text/javascript">
    $(document).ready(function() {
        $(".deleteCustomer").click(function(ev) {
            ev.preventDefault();
            var msg = $(this).attr("title");
            $("#HiddenFieldRowId").val($(this).parent("tr").find(".id").val());
            confirm(msg + "?");
        });

        $("#addNewCustomerImg1").click(function(ev) {
            ev.preventDefault();
            $("#txt_item_code").val("");
            $("#txt_item_name").val("");
            $("#cmb_item_type").val("");
            $("#cmb_item_origin").val("");
			$("#txt_item_description").val("");


            $("#generateTextboxes").modal({
                onOpen: modalOpenAddCustomer,
                onClose: modalOnClose,
                persist: true,
                containerCss: ({ width: "600px", height: "550px", marginLeft: "-250px"})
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

    function confirm1(message) {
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

        dialog.data.find(".modalheader span").html("Add Partners");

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


<script type="text/javascript">

function enableaddpartner()
{
	var category = document.getElementById('txt_category').value;
	var add_partners = document.getElementById('addNewCustomerImg1');
	var no_of_partners = document.getElementById('txt_no_of_partners');	
	
	if (category=='Partnership' || category=='Private Limited' || category=='Public Limited')
	{
		add_partners.disabled=false;
		no_of_partners.disabled=false;
	}
	else
	{
		add_partners.disabled=true;
		no_of_partners.disabled=true;
	}

}



function validateForm()
{

 var x=document.forms["customer_info"]["txt_alternate_email"].value;
 if(x!=null || x!='')
 {
var atpos=x.indexOf("@");
var dotpos=x.lastIndexOf(".");
if (atpos<1 || dotpos<atpos+2 || dotpos+2>=x.length)
  {
  alert("Not a valid e-mail address");
  return false;
  }
  } 
}


</script>

<script type="text/javascript">
        function check_field(id) {
            var field = document.getElementById(id);
 
            if (isNaN(field.value)) {
                alert('Not a number');
				
				field.value='';
            }
        }
		
		
		function generate_textboxes(val, ivar)
{
// alert(ivar);
  my_div.innerHTML = '';
// alert(val);
 increvar = ivar;
 ivar = ivar + 1;
 
 for(var i=0;i<val;i++)
 {
   my_div.innerHTML = my_div.innerHTML + "<br>Partner "+ivar+" : <input type='text' name='txt_partner"+increvar+"' id='txt_partner"+increvar+"' />";
   ivar = ivar + 1;
   increvar = increvar + 1;
 }
 document.getElementById("txt_no_partners").value = increvar;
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
<?php include('generic_logout.php'); ?>                                                </div>
                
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
                                <div class="art-postmetadataheader">
                                        <h2 class="art-postheader"><center>Update Client</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								<?php
$sql="SELECT * FROM customer_master WHERE cust_code = '$_POST[txt_customer_name1]'";
$result = mysql_query($sql);
$row = mysql_fetch_assoc($result);
//while ($row = mysql_fetch_assoc($result)) 
{


?>

<table width="750"   onmouseover="btn_update_enable()">
<form name="customer_info" enctype="multipart/form-data" action="../report/client_details_report.php" method="post" target="_blank">
<tr><td colspan="4"><img align="right" height="100px;" src="../upload/<?php echo $row['photo_name']; ?>" ><b>Upload Photo</b><input id="upload_file" type="file" name="upload_file" /><input type="button" name="btn_upload" id="btn_uplaod" onclick="loadFile()" value="Upload" /></td></tr>

<tr><td><label><b>Client Code<font color="#FF0000">*</font></b></label></td><td colspan="3"><input type="text" name="txt_customer_code" id="txt_customer_code" size="30"  value="<?php echo $row['cust_code']; ?>" disabled="disabled"/>

<input type="text" name="txt_customer_code_for_report" id="txt_customer_code_for_report" size="30"  value="<?php echo $row['cust_code']; ?>" style="display:none" />
</td>
</tr>
<tr><td><label><b>Client Name<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_customer_name" id="txt_customer_name" size="40" value="<?php echo $row['cust_name']; ?>" />

<?php
$sq2="SELECT * FROM cust_group WHERE cust_no='$row[cust_code]'";
$result = mysql_query($sq2);
if ($row1 = mysql_fetch_assoc($result)) 
{

$sq3="SELECT * FROM group_info WHERE group_no='$row1[group_no]'";
$result1 = mysql_query($sq3);
while ($row2 = mysql_fetch_assoc($result1)) 
{
?>
</td><td><label><b>Client Group</b></label></td><td colspan="3"><input type="text" name="txt_customer_group" id="txt_customer_group" size="40" value="<?php echo $row2['group_name']; ?>" disabled="disabled" />
</td></tr>
<?php
}
}
else
{
?>
</td><td><label><b>Client Group</b></label></td><td colspan="3"><input type="text" name="txt_customer_group" id="txt_customer_group" size="40" disabled="disabled" />
</td></tr>
<?php
}
?>
<tr><td><label><b>Company</b></label></td><td colspan="3"><input type="text" name="txt_company" id="txt_company" size="50" value="<?php echo $row['company']; ?>" /></td></tr>
<tr><td rowspan="4"><label><b><br /><br />Address<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_customer_address1" id="txt_customer_address1" size="50" value="<?php echo $row['address_1']; ?>" /></td><td rowspan="4"><label><b><br /><br />Residential Address</b></label></td><td><input type="text" name="txt_customer_res_address1" id="txt_customer_res_address1" size="50" value="<?php echo $row['res_address_1']; ?>" /></td></tr>
<tr><td><input type="text" name="txt_customer_address2" id="txt_customer_address2" size="50" value="<?php echo $row['address_2']; ?>"  /></td><td><input type="text" name="txt_customer_res_address2" id="txt_customer_res_address2" size="50" value="<?php echo $row['res_address_2']; ?>"  /></td></tr>
<tr><td><input type="text" name="txt_customer_address3" id="txt_customer_address3" size="50" value="<?php echo $row['address_3']; ?>"  /></td><td><input type="text" name="txt_customer_res_address3" id="txt_customer_res_address3" size="50" value="<?php echo $row['res_address_3']; ?>"  /></td></tr>
<tr><td><input type="text" name="txt_customer_address4" id="txt_customer_address4" size="50" value="<?php echo $row['address_4']; ?>"  /></td><td><input type="text" name="txt_customer_res_address4" id="txt_customer_res_address4" size="50" value="<?php echo $row['res_address_4']; ?>"  /></td></tr>


<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>" /></td><td><label><b>City</b></label></td><td><input type="text" name="txt_res_city" id="txt_res_city" value="<?php echo $row['res_city']; ?>" /></td></tr>
<tr><td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" onKeyUp="check_field('txt_pin_code');" value="<?php echo $row['pin_code']; ?>" /></td>
<td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_res_pin_code" id="txt_res_pin_code" onKeyUp="check_field('txt_pin_code');" value="<?php echo $row['res_pin_code']; ?>" /></td></tr>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state"  value="<?php echo $row['state']; ?>"/></td><td><label><b>State</b></label></td><td><input type="text" name="txt_res_state" id="txt_res_state"  value="<?php echo $row['res_state']; ?>"/></td></tr>
<tr>
<td><label><b>Country</b></label></td><td><input type="text" name="txt_country" id="txt_country" value="<?php echo $row['country']; ?>" /></td><td><label><b>Country</b></label></td><td><input type="text" name="txt_res_country" id="txt_res_country" value="<?php echo $row['res_country']; ?>" /></td></tr>

<!--<tr></td><td><label><b>Phone</b></label></td><td  colspan="3"><input type="text"  name="txt_landline" id="txt_landline" value="<?php echo $row['phone_no']; ?>"/></td>
</tr> -->

<tr><td><label><b>Phone</b></label><font color="#FF0000">*</font></td><td ><input type="text" name="txt_landline" id="txt_landline"  onkeyup="check_field('txt_landline');" value="<?php echo $row['phone_no']; ?>"/></td>
<td><label><b>Register Date:</b></label></td><td><input type="text" name="txt_regis_date" id="txt_regis_date" value="<?php echo dateconvert($row['regis_date']); ?>"/><button id="f_btn2">...</button></td></tr>


<tr><td><label><b>Person Name</b></label></td><td><input type="text" name="txt_person_name" id="txt_person_name" value="<?php echo $row['person_name']; ?>" /></td>
<td><label><b>Birth Date:</b></label></td><td><input type="text" name="txt_bdate" id="txt_bdate" value="<?php echo dateconvert($row['b_date']); ?>" /><button id="f_btn1">...</button></td></tr>

<tr><td><label><b>Email</b></label><font color="#FF0000">*</font></td><td><input type="text" name="txt_email" id="txt_email" value="<?php echo $row['email']; ?>" onblur="validateForm()" /></td><td><label><b>Alternate Email</b></label></td><td><input type="text" name="txt_alternate_email" id="txt_alternate_email" value="<?php echo $row['alt_email']; ?>" onblur="validateForm()" /></td></tr>


<tr><td><label><b>Contact Number</b></label></td><td><input type="text" name="txt_contact_number" id="txt_contact_number" onKeyUp="check_field('txt_contact_number');" value="<?php echo $row['contact_no']; ?>"  /></td>
<td><label><b>Phone</b></label></td><td  colspan="3"><input type="text"  name="txt_alt_contact_number" id="txt_alt_contact_number" onKeyUp="check_field('txt_alt_contact_number');" value="<?php echo $row['alt_contact_no']; ?>" /></td></tr>

<tr><td><label><b>Category</b></label></td><td><select style="width:130px"  name="txt_category" id="txt_category" onchange="enableaddpartner()">
<option><?php echo $row['category']; ?></option>
<option></option>
<option>Proprietory</option>
<option>Partnership</option>
<option>Private Limited</option>
<option>HUF</option>
<option>Individual</option>
<option>Co-Operative</option>
<option>Trust</option>
<option>Public Limited</option>
<option>N.R.I</option>
<option>Foreign Company</option>
</select>

<input type="button" name="btn_add_partners" id="addNewCustomerImg1" value="Edit Partner/Director Details" <?php if($row['category']=='Partnership' || $row['category']=='Private Limited' || $row['category']=='Public Limited'){}else {?>disabled="disabled"<?php } ?>/>
<br />
<?php $no_of_partners=mysql_fetch_assoc(mysql_query("select count(*) from cust_partners where client_id='$row[cust_code]'")); ?>
<b>No of Partners/Directors</b><input type="text" name="txt_no_of_partners1" id="txt_no_of_partners1" disabled="disabled" value="<?php echo $no_of_partners['count(*)']; ?>"/>
</td>
<td><label><b>Work Category</b></label></td><td  colspan="3"><select  style="width:130px" name="txt_work_category" id="txt_work_category"><option><?php echo $row['work_category']; ?></option><option></option><option>IT</option><option>Service tax</option></select><input type="button" id="addNewCustomerImg" value="Add Tasks" /></td></tr>

<tr><td><label><b>PAN</b></label></td><td><input type="text" name="txt_pan" id="txt_pan" value="<?php echo $row['pan_no']; ?>" /></td>
<td><label><b>TAN</b></label></td><td><input type="text" name="txt_tan_no" id="txt_tan_no" maxlength="15" value="<?php echo $row['tan_no']; ?>" /></td>
</tr>

<tr><td><label><b>Service Tax NO</b></label></td><td><input type="text" name="txt_service_tax_no" id="txt_service_tax_no" value="<?php echo $row['service_tax_no']; ?>"/></td>
<td><label><b>DIN</b></label></td><td><input type="text" name="txt_din" id="txt_din" value="<?php echo $row['din']; ?>" /></td></tr>
<tr><td><label><b>Digital Number</b></label></td><td><input type="text" name="txt_digital_no" id="txt_digital_no" value="<?php echo $row['digital_no']; ?>" /></td><td><b>Status</b></td><td><select name="cmb_status" id="cmb_status"><option selected="selected"><?php echo $row['status']; ?></option>
<?php 
 if($_SESSION['user_role']=='Admin' || $_SESSION['user_role']=='Manager')
{ ?>
<option>Active</option>
<option>Inactive</option>
<?php } ?>
<option>Blacklist</option></select>&nbsp;&nbsp;&nbsp;</td></tr>
<tr><td><b>Distance From Office</b></td><td><input type="text" name="txt_dist_frm_office" id="txt_dist_frm_office" value="<?php echo $row['dist_frm_office']; ?>"/><b>(in KM)</b></td><td><b>Remarks</b></td><td><input type="text" name="txt_status_remark" id="txt_status_remark" maxlength="250" value="<?php echo $row['status_remark']; ?>"/></td></tr>
</table>

<?php

}


?>

<table width="750" border="1">
<tr><td><center>
<input type="button" id="addNewCustomerImg3" value="Update Sectors" />
</center>
</td>
</tr>
<tr><td><center><input type="button" name="btn_updatecustomer" id="btn_updatecustomer" value="Update" onclick="btn_printenable(this.form)"/><input type="reset" name="btn_reset" value="Cancel" />
<input type="submit" name="btn_print_details" id="btn_print_details" value="Print Client Details" />
</center></td></tr>
<tr><td>
</form>
<?php 
//include("file_upload_for_basic_folder.php");
$client_code = $row['cust_code'];
//file_upload_for_basic($client_code,'update_customer1.php',$_POST,'txt_customer_name1',$client_code);
include("generic_file_upload.php");
generic_file_upload($client_code,'','','update_customer1.php',$_POST,'txt_customer_name1',$client_code, '', 'CLIENT');

?>
</td></tr>
</table>
</form>
<div id="error"></div>
<!--<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script>
 --><script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_bdate",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	   <script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_regis_date",
        trigger    : "f_btn2",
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


<div id="addNewCustomer" style="display:none;">
<div class="modalheader"><span></span></div>
<div class="modalbody">
<div style="padding:10px;">
    
<div id="addNewCustomerFields">
 <form id="addcusttasks" action="#"  method="post">
	<div style="overflow:auto" id="timediv" class="table">									   
<table id="dataTbl">

<?php
$buf = '';
$i = 0;
$checked = '';
$sql = mysql_query("select * from tasks order by dept_no");
while($r1 = mysql_fetch_assoc($sql))
{

  if($buf != $r1['dept_no'])
  {
  ?>
 <tr><td><label><b><br /><br />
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
  $q1 = mysql_query("select * from cust_tasks where cust_code='$_POST[txt_customer_name1]' and task_id='$r1[task_id]'");
  if($rq1 = mysql_fetch_assoc($q1))
  {
   	$checked = 'checked="checked"';
	$work_type = $rq1['work_type'];
  }
  else
  {
  	$checked = '';
	$work_type='Select';
  }
  echo '<input type="checkbox" value="'.$r1['task_id'].'@'.$r1['dept_no'].'" name="chk_task'.$i.'" id="chk_task'.$i.'" '.$checked.' />'; 
  
  ?>
  <label><b><?php echo $r1['task_name']; ?></b></label>
  <label><?php echo $r1['task_desc']; ?></label>
		<select name="cmb_type<?php echo $i; ?>" id="cmb_type<?php echo $i; ?>">
		<option selected="selected" value="<?php echo $work_type; ?>"><?php echo $work_type; ?></option>
		<option>Yearly</option>
		<option>Half Yearly</option>
		<option>Quarterly</option>
		<option>Monthly</option>
		</select>
<br /> 
  <?php
  $i = $i + 1;
}
else
{
 ?>
  </label></td></tr>
  <tr><td>
 <?php 
 
  $q1 = mysql_query("select * from cust_tasks where cust_code='$_POST[txt_customer_name1]' and task_id='$r1[task_id]'");
  if($rq1 = mysql_fetch_assoc($q1))
  {
   	$checked = 'checked="checked"';
	$work_type = $rq1['work_type'];
  }
  else
  {
  	$checked = '';
	$work_type='Select';
  }
 
 echo '<input type="checkbox" value="'.$r1['task_id'].'@'.$r1['dept_no'].'" name="chk_task'.$i.'" id="chk_task'.$i.'" '.$checked.' />'; ?>
  <label><b><?php echo $r1['task_name']; ?></b></label>
  <label><?php echo $r1['task_desc']; ?></label>
		<select name="cmb_type<?php echo $i; ?>" id="cmb_type<?php echo $i; ?>">
		<option selected="selected" value="<?php echo $work_type; ?>"><?php echo $work_type; ?></option>
		<option>Yearly</option>
		<option>Half Yearly</option>
		<option>Quarterly</option>
		<option>Monthly</option>
		</select>
<br /> 
  <?php 
  $i = $i + 1;
}
}

?>

</td></tr>
</table>
</div>
 


<center><input type="button" name="btn_updatecusttasks" id="btn_updatecusttasks"  value="Update"  /></center>
</form>
 <center><div id="error1"></div> </center>
</div>

</div></div>

</div>


<?php  /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  ?>
<div id="generateTextboxes" style="display:none;">
<div class="modalheader">Update Partners/Directors</div>
<div class="modalbody">
<div style="padding:10px;">
    
<div id="addNewCustomerFields">
 <form id="addcusttasks" action="#"  method="post">
 
 <b>Existing Partners: </b>
	<!--<div id="my_div"></div>	 -->									   
 <center>
 <?php 
  $var = 0; 
  $sq_cust_partners = mysql_query("select * from cust_partners where client_id='$_POST[txt_customer_name1]'");
  while($r_cust_partners = mysql_fetch_assoc($sq_cust_partners))
  {
    echo "Partner ".($var+1)." : <input type='text' name='txt_partner".$var."' id='txt_partner".$var."' value='".$r_cust_partners['partner_name']."' /><br />";
	
	$var = $var + 1;
  }
  
 ?>
 </center>
  <br /><b>No. of Additional Partners: </b> <input type="text" name="txt_no_of_partners" id="txt_no_of_partners" onkeyup="generate_textboxes(this.value, <?php echo $var; ?>);"  />
  
  <?php $no_of_partners=mysql_fetch_assoc(mysql_query("select count(*) from cust_partners where client_id='$row[cust_code]'")); ?>
  <input type="text" name="txt_no_partners" id="txt_no_partners" style="display:none" value="<?php echo $no_of_partners['count(*)']; ?>"  />

  
  
  
   
   <center>
  <div id="my_div"></div>	
  </center>
  <br />
 <center><input type="button" name="btn_updatepartners" id="btn_updatepartners"  value="Update" /></center>



</form>
 <center><div id="error2"></div> </center>
</div>

</div></div>

</div>



<div id="addNewCustomer3" style="display:none;">
<div class="modalheader">Update Sectors</div>
<div class="modalbody">
<div style="padding:10px;">
    
<div id="addNewCustomerFields">
 <form id="addcusttasks" action="#"  method="post">
	<div style="overflow:auto" id="timediv" class="table">										   

<table id="dataTbl2">
<tr><td>
<?php
$buf = '';
$i = 0;
$sql = mysql_query("select * from sub_sector order by sector_id");
while($r1 = mysql_fetch_assoc($sql))
{

  if($buf != $r1['sector_id'])
  {
  ?>
  <label><b><br /><br />
  <?php
  $sql1 = mysql_query("select * from sector where sector_id='$r1[sector_id]'");
  while($r2 = mysql_fetch_assoc($sql1))
  {
  echo '<input type="checkbox" name="chk_sub_sector'.$i.'" id="chk_sub_sector'.$i.'" style="display:none" />'; 
  echo $r2['sector_name']."\n";
  $buf = $r1['sector_id'];
  $i = $i + 1;
  }
  ?>
  </b></label></td></tr>
  <tr><td>
  
  <?php 
  
  $q1 = mysql_query("select * from cust_business_activities where cust_code='$_POST[txt_customer_name1]' and sub_sector_code='$r1[code]'");
  if($rq1 = mysql_fetch_assoc($q1))
  {
   	$checked = 'checked="checked"';
  }
  else
  {
  	$checked = '';
  }
  
  echo '<input type="checkbox" value="'.$r1['code'].'" name="chk_sub_sector'.$i.'" id="chk_sub_sector'.$i.'" '.$checked.' />'; ?>
  <label><b><?php echo $r1['sub_sector']; ?></b></label>
  <br /> 
  <?php
  $i = $i + 1;
}
else
{
 ?>
  </label></td></tr>
  <tr><td>
 <?php 
  $q1 = mysql_query("select * from cust_business_activities where cust_code='$_POST[txt_customer_name1]' and sub_sector_code='$r1[code]'");
  if($rq1 = mysql_fetch_assoc($q1))
  {
   	$checked = 'checked="checked"';
  }
  else
  {
  	$checked = '';
  }
 
 echo '<input type="checkbox" value="'.$r1['code'].'" name="chk_sub_sector'.$i.'" id="chk_sub_sector'.$i.'" '.$checked.' />'; ?>
  <label><b><?php echo $r1['sub_sector']; ?></b></label>
    	
  <br /> 
  <?php 
  $i = $i + 1;
}
}

?>

</td></tr>
</table>
</div>
 <center><input type="button" name="btn_add_nature_of_work" id="btn_add_nature_of_work" onclick="update_nature_of_work()" value="Update"  /></center>

</form>
 <center><div id="error3"></div> </center>
</div>




</div></div></div>


<script type="text/javascript" src="../js/ajax.js"></script>


</body>
</html>
