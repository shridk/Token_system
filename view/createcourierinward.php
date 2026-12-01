<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Create Courier</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <!--  <script type="text/javascript" src="../jquery.js"></script> -->
  <!--  <script type="text/javascript" src="../script.js"></script> -->
  
   <script type="text/javascript">
	
function btn_printenable(form)
{

var objB1 = document.getElementById('btn_print');

var a = document.getElementById('cmb_customer_code').value;
var b = document.getElementById('txt_content_1').value;
var c = document.getElementById('cmb_courier_company_code').value;
var Obj_print = document.getElementById('btn_print').value;

 if(a!='Select' && b!='' && c!='Select' )
{
  objB1.disabled = false;
  //objA1.disabled = true;
  
}
}
</script>

   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
   <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Courier Inward</title>
  
	
<script type="text/javascript">
function button_enable(form)
{
var objA1 = document.getElementById('btn_courier_inward_add');

var a = document.getElementById('cmb_customer_code').value;
var b = document.getElementById('txt_content_1').value;
var c = document.getElementById('cmb_courier_company_code').value;
var d = document.getElementById('cmb_assigned_to').value;
var e = document.getElementById('cmb_courier_company_code').value;

 if(a!='Select' && b!='' && c!='select' && d!='select' && e!='')
{
  objA1.disabled = true;
  //alert("__");
  bt_create_task.style.display ='block' ;
 // alert("++");
}
}
</script>


<script type="text/javascript">
$().ready(function() {
	alert("++");
	$("#cmb_customer_code").autocomplete("get_list.php", {
		width: 260,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	alert("+++");
	$("#cmb_customer_code").result(function(event, data, formatted) {
		$("#txt_client_code").val(data[1]);
	});
});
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
                                        <h2 class="art-postheader"><center>Courier Inward</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
<br /><br /><center><form name="frm_courier_inward_add" id="frm_courier_inward_add" method="post" action="../report/updatecourierinward.php" target="_balnk">
<table border="1" align="center" width="750">
<tr><td><b> Courier Code</b> </td><td> 
<?php
$count =0;
$qry=mysql_query("select courier_code from courier_inword;");
while ($row=mysql_fetch_assoc($qry))
{
	$count=$count + 1;
}
$count=$count + 1;
$count="CI".$count;
?>

<input type="text" name="txt_courier_code" id="txt_courier_code" value="<?php echo $count; ?>"  readonly="readonly" /></td></tr>

<tr><td><b>Type</b></td><td><input type="radio" name="rd_type" id="rd_type" value="small envelop" checked="checked" />Small Envelop&nbsp;&nbsp;<input type="radio" name="rd_type" id="rd_type" value="medium envelop"/>Medium Envelop<input type="radio" name="rd_type" id="rd_type" value="large envelop" /> Large Envelop</td></tr>

<tr><td><b>Customer <font color="#FF0000">*</font></b></td><td><select name="cmb_customer_code" id="cmb_customer_code" style="width:200px">
<option selected="Select">Select</option> 
<?php
$qry=mysql_query("select * from customer_master order by cust_name");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[cust_code]'> $row[cust_name]-$row[cust_code]</option>";
}


?>
</select> </td></tr>


<tr><td><b>Content 1 :</b><font color="#FF0000">*</font></td><td><input type="text" name="txt_content_1" id="txt_content_1" size="30" /></td></tr>
<tr><td><b>Content 2 :</b></td><td><input type="text" name="txt_content_2" id="txt_content_2" size="30" /></td></tr>
<tr><td><b>Content 3 :</b></td><td><input type="text" name="txt_content_3" id="txt_content_3" size="30"/></td></tr>
<tr><td><b>Content 4 :</b></td><td><input type="text" name="txt_content_4" id="txt_content_4" size="30"/></td></tr>
<tr><td><b>Content 5 :</b></td><td><input type="text" name="txt_content_5" id="txt_content_5" size="30" /></td></tr>

<tr><td><b>Remark</b></td><td><input type="text" name="txt_remarks" id="txt_remarks" size="30" /></td></tr>

<tr><td><b>Courier Company <font color="#FF0000">*</font></b>&nbsp;&nbsp;</td><td><input type="text" id="cmb_courier_company_code" name="cmb_courier_company_code" size="30" /></td></tr>

<tr><td><b>Assigned To<font color="#FF0000">*</font></b></td><td><select name="cmb_assigned_to" id="cmb_assigned_to" style="width:200px">
<option selected="Select">Select</option>

<?php
$qry=mysql_query("select * from emp where status!='disabled'");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
?>
</select></td></tr>


<tr><td><b>Status</b></td>
<td><input type="text" name="txt_status" id="txt_status" value="Recieved" disabled="disabled" size="30"></td><?php
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a', time());
?>
<tr><td><label><b>In Time</b></label></td><td colspan="3"><input type="text" name="txt_intime" id="txt_intime" size="30" value="<?php echo $time ?>" disabled="disabled"  /></tr>

<?php
$sq1 = mysql_query("select * from login where username='$_SESSION[txt_login_name]'");
while($ro1 = mysql_fetch_assoc($sq1))
{
    $sq2 = mysql_query("select * from emp where emp_no='$ro1[emp_no]'");
	$ro2 = mysql_fetch_assoc($sq2);
	$login_name = $ro2['emp_name'];
	
	
	$sq3 = mysql_query("select * from dept where dept_no='$ro2[dept_no]'");
	$ro3 = mysql_fetch_assoc($sq3);
	$dept_no = $ro3['dept_no'];
	$dept_name = $ro3['dept_name'];
}
?>
<tr><td><b>Received By</b></td><td><input type="text" name="txt_recieved_by1" id = "txt_recieved_by1"  disabled="disabled" value="<?php echo $login_name; ?>" size="30"/>
<input type="text" name="txt_recieved_by" id = "txt_recieved_by"  disabled="disabled" value="<?php echo $ro2['emp_no']; ?>" style="display:none;" size="30"/>
</td></tr>
<tr><td><b>Received Date</b></td><td><input type="text" name="txt_recieved_date" id = "txt_recieved_date"  disabled="disabled" value="<?php echo date('d-m-Y'); ?>" size="30"/></td></tr>

<tr><td><b>Received Remarks</b></td><td><input type="text" name="txt_recieved_remarks" id="txt_recieved_remarks" size="30" /></td></tr>


<tr><td colspan="2"><center>
<input type="button" name="btn_courier_inward_add" id="btn_courier_inward_add" value="Received" onclick="courier_inward_add();btn_printenable(this.form);" />
<input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" />
<input type="submit" name="btn_print" id="btn_print" value="Print" disabled="disabled"/></center>
</td></tr>
</table>
</form>

<center><table width="700" align="center">
<?php
//include("courier_inward_details_file_upload.php");
//courier_inward_details_file_upload($count,'createcourierinward.php',$_POST,'courier_code',$count);
include("generic_file_upload.php");
generic_file_upload('','','','createcourierinward.php',$_POST,'',$count, '/INTERNAL WORK/COURIER INWARD/', 'COURIER INWARD');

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




<!--<table width="750">
<tr><td colspan="2" id="bt_create_task" style="display:none"><center> -->
<?php
//include("generic_create_task.php"); 
/*include("create_token.php"); 
//generic_create_task('courier_inword','courier_code','Courier Inward',$code,'','','');
create_token('courier_inword','courier_code','Courier Inward',$code);*/
?>
<!--</center></td></tr>
</table> -->
<div id="error"></div>


<script type="text/javascript" src="../js/ajax.js"></script>
<!--<script type="text/javascript" src="../jquery.js"></script> -->
<script type="text/javascript" src="../js/jquery-1.4.js"></script>

</center>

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
