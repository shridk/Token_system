<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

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
        function check_field(id) {
            var field = document.getElementById(id);
 
            if (isNaN(field.value)) {
                alert('Not a number');
				
				field.value='';
            }
        }
    </script>
	
<script type="text/javascript">
	
	function btn_printenable(form)
{
var objA1 = document.getElementById('btn_addcustomer');
var objA2 = document.getElementById('add_new');
var a = document.getElementById('txt_customer_name').value;
var b = document.getElementById('txt_customer_address1').value;


 if(a!='' && b!='' )
{
  objA1.disabled = true;
  objA2.disabled = false;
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


    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Courier Company</title>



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
                                        <h2 class="art-postheader"><center>Update Supplier/Vendor Company</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
								<form action="#" name="customer_info"  method="post" >
<table class="table" width="700" align="center">
<?php


$sql=mysql_query("SELECT * from courier_company_master where courier_company_code='$_POST[txt_company_code]'");
while($row = mysql_fetch_assoc($sql))
{
?>							

<tr><td><label><b>Company Code<font color="#FF0000">*</font></b></label></td><td colspan="3"><input type="text" name="txt_comp_code" id="txt_comp_code" size="10" value="<?php echo $row['courier_company_code']; ?>"  /></td></tr>
<tr><td><label><b>Company Name<font color="#FF0000">*</font></b></label></td><td colspan="3"><input type="text" name="txt_comp_name" id="txt_comp_name" size="50" value="<?php echo $row['courier_company_name']; ?>" /></td></tr>
<tr><td rowspan="4"><label><b>Address<font color="#FF0000">*</font></b></label></td><td colspan="3"><input type="text" name="txt_comp_address1" id="txt_comp_address1" size="50" value="<?php echo $row['address_1']; ?>" /></td></tr>
<tr><td colspan="3"><input type="text" name="txt_comp_address2" id="txt_comp_address2" size="50"  value="<?php echo $row['address_2']; ?>" /></td></tr>
<tr><td colspan="3"><input type="text" name="txt_comp_address3" id="txt_comp_address3" size="50"  value="<?php echo $row['address_3']; ?>"  /></td></tr>
<tr><td colspan="3"><input type="text" name="txt_comp_address4" id="txt_comp_address4" size="50"  value="<?php echo $row['address_4']; ?>" /></td></tr>



<tr><td><label><b>City</b></label></td><td><input type="text" name="txt_city" id="txt_city" value="<?php echo $row['city']; ?>" /></td>
<td><label><b>Pin Code</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" onkeyup="check_field('txt_pin_code');" value="<?php echo $row['pin_code']; ?>" /></td>

<tr><td><label><b>State</b></label></td><td><input type="text" name="txt_state" id="txt_state" value="<?php echo $row['state']; ?>" /></td>
<td><label><b>Country</b></label></td><td colspan="3"><input type="text" name="txt_country" id="txt_country" value="<?php echo $row['country']; ?>" /></td></tr>

<tr><td><label><b>Phone<font color="#FF0000">*</font></b></label></td><td ><input type="text"  name="txt_phone_number" id="txt_phone_number" onkeyup="check_field('txt_phone_number');" value="<?php echo $row['phone_no'] ?>" /></td>
<td><label><b>Landline</b></label></td><td  colspan="3"><input type="text"  name="txt_landline" id="txt_landline" onkeyup="check_field('txt_landline');"  value="<?php echo $row['landline_no'] ?>" /></td>
</tr>


<tr><td><label><b>Email</b></label></td><td><input type="text" name="txt_email" id="txt_email"  value="<?php echo $row['email_id'] ?>"/></td>
<td><label><b>Alternate Email</b></label></td><td><input type="text" name="txt_email1" id="txt_email1" value="<?php echo $row['alternate_email'] ?>" /></td>
</tr>


<tr><td><label><b>Person Name</b></label></td><td><input type="text" name="txt_person_name" id="txt_person_name" value="<?php echo $row['person_name'] ?>" /></td>
<td><label><b>Contact No</b></label></td><td><input type="text" name="txt_contact_no" id="txt_contact_no" onkeyup="check_field('txt_contact_no');" value="<?php echo $row['contact_no'] ?>" /></td>
</tr>

<tr>
<td><label><b>Vendor Category</b></label></td><td><input type="text" name="txt_vendor_category" id="txt_vendor_category" value="<?php echo $row['vendor_caterory']?>"></td>
<td><label><b>Status</b></label></td><td><select name="cmb_status" id="cmb_status" <?php if($_SESSION['user_role']=='Admin' || $_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager'){}else { ?> disabled="disabled" <?php } ?> ><option><?php echo $row['status']?></option><option>Active</option><option>Inactive</option></select></td>
</tr>

<tr><td colspan="4"><center><input type="button" name="btn_updateinfo" id="btn_updateinfo" value="Update" onclick="btn_printenable(this.form)" /></center></td></tr>

</table>
<?php 
}
?>
</form>
<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4.js"></script>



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
