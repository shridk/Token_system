<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
		
function button_enable(form)
{
var a = document.getElementById('cmb_department_id').value;
var b = document.getElementById('txt_subject').value;
var c = document.getElementById('txt_start_date').value;
var d = document.getElementById('txt_end_date').value;

if (Date.parse(d.trim()) < Date.parse(c.trim()))
{
	alert("Please check date range!\nFrom Date cannot be greater than To Date!")
	return false;
}

	var add = document.getElementById('btn_add_notice');
	if(a!='selected' && b!='' && c!='' && d!='')
	{
      add.disabled = true;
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
    <title>Add Notice</title>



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
                                        <h2 class="art-postheader"><center>Add Notice</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">


								
 <form action="#" name="frm_notice" id="frm_notice" method="post">
 <table width="750">
 
<?php 
$count = 0;
$sql1=mysql_query("select count(*) from notice_master");
$row1 = mysql_fetch_assoc($sql1);
$var = $row1['count(*)'] + 1;
$code = 'NOTICE-'.$var;
?>
<tr><td><b>Notice ID</b></td><td><input type="text" name="txt_notice_id" id="txt_notice_id" value = "<?php echo $code ; ?>" disabled="disabled"/></td>
<td><b>Department</b><font color="#FF0000">*</font></td><td><select name="cmb_department_id" id="cmb_department_id">
<option selected="Select">Select</option>
<option>General Notice</option>
<?php 
$count = 0;
$depts=mysql_query("select * from dept order by dept_name");
while ($row_depts = mysql_fetch_assoc($depts))
{
	echo "<option value=".$row_depts['dept_no'].">".$row_depts['dept_name']."</option>";
}
?>
</select></td></tr>
<tr><td><b>Subject<font color="#FF0000">*</font></b></td><td colspan="3"><input type="text" name="txt_subject" id="txt_subject" size="90"/></td></tr>
<tr><td><b>Contents</b></td><td colspan="3"><textarea name="txt_contents" id="txt_contents" cols="100" rows="10"></textarea></td></tr>
<tr><td><b>Start Date<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_start_date" id="txt_start_date" size="25" disabled="disabled"/>&nbsp;<button id="f_btn1">...</button></td>
<td><b>End Date<font color="#FF0000">*</font></b></td><td><input type="text" name="txt_end_date" id="txt_end_date" size="25" disabled="disabled"/>&nbsp;<button id="f_btn2">...</button></td></tr>
<tr><td><b>Status</b></td><td><input type="text" name="txt_status" id="txt_status" size="30" value="Created" disabled="disabled"/></td></tr>
<tr>
<?php
$sq1 = mysql_query("select * from login where username='$_SESSION[txt_login_name]'");
while($ro1 = mysql_fetch_assoc($sq1))
{
    $sq2 = mysql_query("select * from emp where emp_no='$ro1[emp_no]'");
	$ro2 = mysql_fetch_assoc($sq2);
	$login_name = $ro2['emp_name'];
}
?>
<td colspan="2"><b>Created By</b></td><td colspan="2"><input type="text" name="txt_created_by" id="txt_created_by" size="30" value="<?php echo $_SESSION['emp_number']; ?>" style="display:none"/><input type="text" name="txt_created_by1" id="txt_created_by1" size="30" value="<?php echo $login_name; ?>" disabled="disabled"/></td></tr>
<tr><td colspan="2"><b>Created Date </b></td><td colspan="2"><input type="text" name="txt_created_date" id="txt_created_date" value="<?php echo date('d-m-Y'); ?>" disabled="disabled"/></td></tr>
<tr><td colspan="2"><b>Created Remarks</b></td><td colspan="2"><input type="text" name="txt_created_remarks" id="txt_created_remarks" size="30"/></td></tr>

<tr><td colspan="5"><center>
<input type="button" name="btn_add_notice" id="btn_add_notice" value="Add Notice" onclick="add_notice();" /><input type="reset" name="btn_reset" id="btn_reset" value="Cancel" />
 </center></td></tr> 

						   
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_start_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_end_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	
	  	  

	  
	  			   </table></center>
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
