<?php 
include("../model/Model.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head><style type="text/css">

div.table {
	float:left;
	position:relative;
	width:760px;
	height:300px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>
<script type="text/javascript">
var prevRow = null;
var prevColor = null;
function toggle(it) {
  if (prevRow != null)
    {prevRow.style.backgroundColor = prevColor;}
  prevRow = it;
  prevColor = it.style.backgroundColor;
  if ((it.style.backgroundColor == "none") || (it.style.backgroundColor == ""))
    {it.style.backgroundColor = "#fecccc";}
  else
    {it.style.backgroundColor = "";}
}
</script>
<script type="text/javascript">
function reject_chk()
{
//alert("here");
document.getElementById('btn_memo_reject').disabled = true;
}
function reject_remark_chk()
{
//alert("here");
document.getElementById('btn_memo_reject').disabled = false;
}
</script>
<script type="text/javascript">
function showUser(anchor)
{
var str = anchor.getAttribute('value');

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
xmlhttp.open("GET","show_all_forms_on_detail.php?id="+str,true);
xmlhttp.send();
}



function showcustdashboard(id)
{

str1 = document.getElementById("cmb_frm_name").value;
str2 = document.getElementById("cmb_token_no").value;
var FromDt_get = document.getElementById("cmb_from_date").value;
var ToDt_get = document.getElementById("cmb_to_date").value;

var dt=new Array();
dt=FromDt_get.split('-');
var n=dt.length;
var FromDt=dt[n-1]+"-"+dt[n-2]+"-"+dt[n-3];

dt=ToDt_get.split('-');
n=dt.length;
var ToDt=dt[n-1]+"-"+dt[n-2]+"-"+dt[n-3];

str3 = document.getElementById("cmb_year").value;
str4 = document.getElementById("cmb_cust_code").value;
str5 = document.getElementById("cmb_net_amount").value;
str6 = document.getElementById("cmb_form_status").value;
str7 = document.getElementById("cmb_approve_authorize_status").value;
str8 = document.getElementById("cmb_payment_type").value;

if (Date.parse(FromDt.trim()) > Date.parse(ToDt.trim()))
{
	alert("Please check date range!\nFrom Date cannot be greater than To Date!")
	return false;
}

var myTable = document.getElementById("tblDisplay");
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML="";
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
var myTable = document.getElementById('tblDisplay2');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}


xmlhttp.open("GET","show_receipt_payment_details.php?id1="+str1+"&id2="+str2+"&id3="+FromDt+"&id4="+ToDt+"&id5="+str3+"&id6="+str4+"&id7="+str5+"&id8="+str6+"&id9="+str7+"&id10="+str8,true);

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
    <title>Receipt and Payment Dashboard </title>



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
<body onload="showcustdashboard('id');">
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
                                        <h2 class="art-postheader"><center>Receipt and Payment Dashboard </center>
                                        </h2>
                                                                            </div>
											
                                <div class="art-postcontent">
<table width="750"><tr>
<td style="display:none"><b>Form Name</b></td>
<td style="display:none;"><select style="width:120px" name="cmb_frm_name" id="cmb_frm_name" onchange="showcustdashboard(this.id)" >
<option value='tax_payment_register' selected="selected">RECEIPT AND PAYMENT</option>
</select>

</td>

<td style="display:none"><b>Token No</b></td>
<td style="display:none"><select style="width:120px" name="cmb_token_no" id="cmb_token_no" onchange="showcustdashboard(this.id)" >
<option value='All' selected="selected">--All--</option>
<?php
$sq4= "SELECT token_no FROM  `client_info` ORDER BY  `client_info`.`in_time` DESC ";
$result1 = mysql_query($sq4);
while($rw3 = mysql_fetch_array($result1)) {
echo "<option value='$rw3[token_no]'>$rw3[token_no]</option>";
}

?>
</select>
</td>
<td><b>From Date</b></td><td>
<input type="text" name="cmb_from_date" id="cmb_from_date" size="10" value="<?php echo date('d-m-Y'); ?>"/>&nbsp;<button id="f_btn1">...</button><!--<option value='all' selected="selected">--All--</option> -->
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "cmb_from_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide(); showcustdashboard(this.id); },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	

</td><td>
<b>To Date</b></td><td>
<input type="text" name="cmb_to_date" id="cmb_to_date" size="10" value="<?php echo date('d-m-Y'); ?>"/>&nbsp;<button id="f_btn2">...</button><!--<option value='all' selected="selected">--All--</option> -->
<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "cmb_to_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide(); showcustdashboard(this.id); },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	
</td>
<td><b>Financial Year</b></td><td>
<select style="width:120px" name="cmb_year" id="cmb_year" onchange="showcustdashboard(this.id)" >
<option value='All' selected="selected">All</option>
<?php 
$sq3 = mysql_query("select distinct(year) from client_info order by year");// where table_name!=''");
while($row33 = mysql_fetch_assoc($sq3))
{
		if (strlen($row33['year'])==9)
		{	echo '<option value="'.$row33['year'].'">'.$row33['year'].'</option>';	}
		else
		{}
}
?>
</select>
</td>
</tr>
<tr>
<td><b>Client</b></td><td>
<select style="width:120px" name="cmb_cust_code" id="cmb_cust_code" onchange="showcustdashboard(this.id)" >
<option value='All' selected="selected">All</option>
<?php 
$sq3 = mysql_query("select cust_code,cust_name from customer_master order by cust_name");
while($row33 = mysql_fetch_assoc($sq3))
{
	echo '<option value="'.$row33['cust_code'].'">'.$row33['cust_name'].'</option>';
}
?>
</select>
</td>
<td><b>Net Amount</b></td><td>
<select style="width:120px" name="cmb_net_amount" id="cmb_net_amount" onchange="showcustdashboard(this.id)" >
<option value='All' selected="selected">All</option>
<?php 
/*$sq4 = mysql_query("select net_amount from tax_payment_register order by tpr_no");
while($row34 = mysql_fetch_assoc($sq4))
{
	echo '<option value="'.$row34['net_amount'].'">'.$row34['net_amount'].'</option>';
}*/
?>
<option value="0">0</option>
<option value="1">1 and Above</option>
</select>
</td>
<td><b>Form Status</b></td><td>
<select style="width:120px" name="cmb_form_status" id="cmb_form_status" onchange="showcustdashboard(this.id)" >
<option value='All' selected="selected">All</option>
<option value="Complete">Completed</option>
<option value="">Created</option>
</select>
</td>
</tr>
<tr>
<td><b>Approve/Authorize Status</b></td><td>
<select style="width:120px" name="cmb_approve_authorize_status" id="cmb_approve_authorize_status" onchange="showcustdashboard(this.id)" >
<option value='All' selected="selected">All</option>
<option>Approved By HOD</option>
<option>Approved By Manager</option>
<option>Approved By GM</option>
<option>Authorized By Admin</option>
</select>
</td>
<td><label><b>Type<font color="#FF0000">*</font></b></label></td><td><select name="cmb_payment_type" id = "cmb_payment_type" onchange="showcustdashboard(this.id)">
<option selected="selected">All</option>
<option>Task Amount</option><option>Interest 
Amount</option><option>E- Payment</option><option>Fees</option><option>Misc</option></select></td>
</table>


<table width="750">
<?php
//@@@

echo '<tr><td width="45"></td><td align="center" width="45"><center><b>Code</b></td><td align="center" width="50"><center><b>Date</b></td><td align="center" width="50"><center><b>Token No</b></td><td align="center" width="45"><center><b>Financial Year</b></td><td align="center" width="40"><center><b>Status</b></td><td align="center" width="190"><center><b>Name</b></td><td align="center" width="40"><center><b>Net Amount</b></td></tr>';
?></table>


<div style="overflow:auto" class="table">


<table id="tblDisplay2" width="750">
<tbody>
<?php
/*echo '<tr bgcolor="'.$bgcolor.'" onclick="toggle(this)">'.'<td width="50">'.'<a href="#bottom" onmouseover="" value='.$row['memo_code'].' onclick="showUser(this)">'.'Details'.'</a>';
echo '<td width="70">'.$row['memo_code'].'</td><td width="50">'.$row['priority'].'</td><td width="150">'.$issued_to.'</td><td width="70">'.$row['issued_date'].'</td><td width="150">'.$created_by.'</td><td width="110">'.$dept_name.'</td><td width="65">'.$row['status'].'</td><td>'.$row['subject'].'</td></tr>';

echo '<tr><td colspan="9"><b>Total No. Of Records : '.$total.'</b></td></tr>';
*/
?>

</tbody>
</table>
</div>	
<br /><br /><br />
<table border='0' id="tblDisplay" width="750">
<tbody>
</tbody>
</table>

<!--<div id="error"></div> -->
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery.js"></script> 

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
                               
<a name="bottom"></a>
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
