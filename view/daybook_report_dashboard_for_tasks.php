<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<style type="text/css">
div.table {
	float:left;
	position:relative;
	width:960px;
	height:250px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>
	
<script type="text/JavaScript">
<!--
function AutoRefresh( t ) {
	
	setTimeout("location.reload(true);", t);
}
//   -->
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
  
<script type="text/javascript">
function show_day_book(id)
{	
	var FromDt_get = document.getElementById("cmb_to_date").value;
	
	var dt=new Array();
	dt=FromDt_get.split('-');
	var n=dt.length;
	var FromDt=dt[n-1]+"-"+dt[n-2]+"-"+dt[n-3];
	//////////////////////////to clean table after change table///////////////////////
	var myTable = document.getElementById("tbl_show_day_book_Display1");
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML="";
	
	var myTable = document.getElementById("table_show_types");
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML="";
	
	var myTable = document.getElementById("table_show_clients");
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML="";
	
	//////////////////////////////////////////////////////////////////////////////////
	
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
	var myTable = document.getElementById('tbl_show_day_book_Display2');
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML = xmlhttp.responseText;
	}
	}
	
	xmlhttp.open("GET","day_book_combined_for_tasks.php?id1="+FromDt,true);
	
	xmlhttp.send();
	
}

function show_main_types(type)
{
	var selected_type = type;
	var selected_date_get = document.getElementById("cmb_to_date").value;
	
	var dt=new Array();
	dt=selected_date_get.split('-');
	var n=dt.length;
	var selected_date=dt[n-1]+"-"+dt[n-2]+"-"+dt[n-3];
	
	
	////////////////////sub type for specific features////////////////////
	
	if(selected_type=='Daily Working Register' || selected_type=='Outward Record' || selected_type=='Inward Record' || selected_type=='Notice' || selected_type=='Scheduler' || selected_type=='Petty Cash' || selected_type=='Timesheet')//
	{
	    alert("Subfeatures Not Exists !!");
		var myTable = document.getElementById("table_show_types");
		var tBody = myTable.getElementsByTagName('tbody')[0];
		tBody.innerHTML="";
		
		/////////////////////clear show client/employee table
		
		var myTable = document.getElementById("table_show_clients");
		var tBody = myTable.getElementsByTagName('tbody')[0];
		tBody.innerHTML="";
	
		return false;
	}
	
    ////////////////////to clean client table//////////////////////
	var myTable = document.getElementById("table_show_clients");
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
	var myTable = document.getElementById('table_show_types');
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML = xmlhttp.responseText;
	}
	}
	xmlhttp.open("GET","show_main_types.php?id1="+selected_type+"&id2="+selected_date,true);
	xmlhttp.send();
}

function show_all_clients(dept_no,day_book_selection,table_name,selected_date,status,feature_sub_type,id_array)/*,id_array*/
{   	
	var size_of_array = id_array.length;	
	if(size_of_array == 0 && (day_book_selection=='Client Token' || day_book_selection=='Courier Inward' || day_book_selection=='Courier Outward' || day_book_selection=='Daily Working Register' || day_book_selection=='Tasks' || day_book_selection=='Outward Record' || day_book_selection=='Inward Record' || day_book_selection=='Forms'))//
	{
		alert("Client Not Exists !!");
		var myTable = document.getElementById("table_show_clients");
		var tBody = myTable.getElementsByTagName('tbody')[0];
		tBody.innerHTML="";	
		return false;
	}
	
	if(size_of_array == 0 && (day_book_selection=='Memo' || day_book_selection=='Timesheet' || day_book_selection=='Petty Cash'))
	{
		alert("Employee Not Exists !!");
		var myTable = document.getElementById("table_show_clients");
		var tBody = myTable.getElementsByTagName('tbody')[0];
		tBody.innerHTML="";
		return false;
	}
	
	if(size_of_array == 0 && (day_book_selection=='Notice'))
	{
		alert("Notice Not Exists !!");
		var myTable = document.getElementById("table_show_clients");
		var tBody = myTable.getElementsByTagName('tbody')[0];
		tBody.innerHTML="";
		return false;
	}
	
	if(size_of_array == 0 && (day_book_selection=='Scheduler'))
	{
		alert("Scheduler Not Exists !!");
		var myTable = document.getElementById("table_show_clients");
		var tBody = myTable.getElementsByTagName('tbody')[0];
		tBody.innerHTML="";
		return false;
	}
	
	if(id_array === undefined)
	{
		alert("undefined");
	}
	var myTable = document.getElementById("table_show_clients");
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML="";
	
	//////////////////////////////////for on click on main table count then show clients table//////////////////////
	if(feature_sub_type == 'Client Token' || feature_sub_type == 'Memo' || feature_sub_type == 'Courier Inward' || feature_sub_type == 'Courier Outward' || feature_sub_type == 'Forms' || feature_sub_type == 'Timesheet' || feature_sub_type == 'Tasks' || feature_sub_type == 'Notice' || feature_sub_type == 'Scheduler' || feature_sub_type == 'Inward Record' || feature_sub_type == 'Outward Record' || feature_sub_type == 'Petty Cash' || feature_sub_type == 'Daily Working Register')
	{
	var myTable = document.getElementById("table_show_types");
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML="";	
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
	var myTable = document.getElementById('table_show_clients');
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML = xmlhttp.responseText;
	}
	}
     //alert(dept_no+day_book_selection+table_name+selected_date+status+feature_sub_type+id_array)
	xmlhttp.open("GET","show_clients.php?id="+dept_no+"&id1="+day_book_selection+"&id2="+table_name+"&id3="+selected_date+"&id4="+status+"&id5="+feature_sub_type+"&id6="+id_array,true);
	xmlhttp.send();
}
function show_all_clients_on_form(dept_no,day_book_selection,table_name,selected_date)
{   

alert(dept_no+day_book_selection+table_name+selected_date)		
    
	
	var myTable = document.getElementById("table_show_clients");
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
	var myTable = document.getElementById('table_show_clients');
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML = xmlhttp.responseText;
	}
	}
	xmlhttp.open("GET","show_forms.php?id="+dept_no+"&id1="+day_book_selection+"&id2="+table_name+"&id3="+selected_date,true);
	xmlhttp.send();
}


///////////////////code for expand//////////////////////////////////
function toggle_visibility(tbid,lnkid)
{ 
  if(document.all){document.getElementById(tbid).style.display = document.getElementById(tbid).style.display == "block" ? "none" : "block";}
  else{document.getElementById(tbid).style.display = document.getElementById(tbid).style.display == "table" ? "none" : "table";}
  document.getElementById(lnkid).value = document.getElementById(lnkid).value == "[-] Collapse" ? "[+] Expand" : "[-] Collapse";
}


function show_day_book_for_tasks(id)
{	
alert(id);

	var FromDt_get = document.getElementById("cmb_to_date").value;
	
	var dt=new Array();
	dt=FromDt_get.split('-');
	var n=dt.length;
	var FromDt=dt[n-1]+"-"+dt[n-2]+"-"+dt[n-3];
	//////////////////////////to clean table after change table///////////////////////
	var myTable = document.getElementById("tbl_show_day_book_Display1");
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML="";
	
	var myTable = document.getElementById("table_show_types");
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML="";
	
	var myTable = document.getElementById("table_show_clients");
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML="";
	
	//////////////////////////////////////////////////////////////////////////////////
	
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
	var myTable = document.getElementById('tbl1');
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML = xmlhttp.responseText;
	}
	}
	
	xmlhttp.open("GET","day_book_for_tasks.php?id1="+FromDt,true);
	
	xmlhttp.send();
	
}


</script>


<style type="text/css">
#tbl1,#tbl2,#tbl3,#tbl4,#tbl5,#tbl6 {display:none;}
#lnk1,#lnk2,#lnk3,#lnk4,#lnk5,#lnk6 {border:none;background:none;width:85px;}
/*td {FONT-SIZE: 75%; MARGIN: 0px; COLOR: #000000;}
td {FONT-FAMILY: verdana,helvetica,arial,sans-serif}
a {TEXT-DECORATION: none;}*/
</style>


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
    <title>DAY BOOK</title>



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
<body onload="show_day_book();">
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
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
<!--<form name="frm_daily_recovery_register_dashboard" id="frm_daily_recovery_register_dashboard" action="../report/daily_recovery_dashboard_print.php" method="post" target="_blank"> -->
						
                                <div class="art-postmetadataheader">
                                       <!-- <h2 class="art-postheader"><center>Daily Working Register</center>
                                        </h2> -->
										<center></center>
                                                                            </div>
                                <div class="art-postcontent">					
								
								
								
								
								
<?php

$time = time(); 
date_default_timezone_set('Asia/Calcutta');
$time = date('h:i a',intval ($time));

?>							
<form action="day_book_print_for_tasks.php" name="frm_day_book" method="post" target="_blank">
	
<center><table width="100%">
<tr><td colspan="4"><h1><font size="+1"><center>Day Book For Tasks</center></font></h1><center><a href="createclient.php"><p align="center" style="color:#A23C0B"><b>Home</b></p></a></center></td></tr>


<tr>

<td width="300" align="center">

<input type="submit" name="bt_day_book_print" id="bt_day_book_print" value="Print"></td>

<td><b><center>Date :</center></b></td><td><input type="text" name="cmb_to_date" id="cmb_to_date" size="10" value="<?php echo date('d-m-Y'); ?>" />&nbsp;<button id="f_btn1">...</button>
<!-- validation for selection of today date and before today date -->
<input type="text" name="txt_today_date" id="txt_today_date" size="10" value="<?php echo date('d-m-Y'); ?>" style="display:none"/>
<!-- end --><input type="button" name="btn_refresh" id="btn_refresh" value="Refresh" onclick="JavaScript:AutoRefresh();"/>
<b>Time : <?php echo $time; ?></td></tr>
</table></center>

<script type="text/javascript">//<![CDATA[
        Calendar.setup({
        inputField : "cmb_to_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide(); show_day_book(this.id); },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>	

<center><table border="1" align="center" width="100%">
<tr>
<th width="107"></th>
<?php
$dept_sq = mysql_query("select dept_name from dept order by dept_no");
while ($dept_res = mysql_fetch_assoc($dept_sq))
{
		echo '<th width="">';
		for ($i=0;$i<strlen($dept_res['dept_name']);$i++)
		{
			echo $dept_res['dept_name'][$i];
			if($i%5==0 && $i!=0)
				echo "<br>";
		}
		echo '</th>';
}
?>
<th width="50">Totals</th>
</tr>

<!--tr>
<th width="107"></th>
<th width="90">MANAGE<br />MENT</th>
<th width="90">ROC</th>
<th width="90">ALLIED<BR />SERV<BR />ICES</th>
<th width="90">AUDIT</th>
<th width="90">TAXATI<BR />ON</th>
<th width="90">ACCOUN<BR />TS</th>
<th width="90">ADMINI<BR />STRAT<BR />ION</th>
<th width="90">VAT</th>
<th width="90">OTHER<BR />WORK</th>
<th width="90">EXCISE</th>
<th width="50">Totals</th>
</tr-->

</table></center>
</form>
<!--td bgcolor="#FFCCCC" align="right"><input class="lnk" id="lnk1" type="button" value="[+] Expand" onclick="toggle_visibility('tbl1','lnk1');"></td-->

<!--table width="900px" border="0" align="center" cellpadding="4" cellspacing="0">
<tr bgcolor="#FFCCCC" height="15">
<th><a href="#buttom" class="lnk" id="lnk1" onclick="toggle_visibility('tbl1','lnk1')" title="Tasks">Tasks</a></th>
</tr>

<tr>
<td colspan="4">
<table width="100%" border="1" cellpadding="4" cellspacing="0" id="tbl1" class="tbl">
<tbody>
</tbody>
</table></td></tr></table!-->







<div style="overflow:auto" class="table">
<table id="tbl_show_day_book_Display2" width="100%">
<tbody>
</tbody>
</table>
</div>	 
<br /><br />
<table border='1' id="tbl_show_day_book_Display1" align="center" width="100%">
<tbody>
</tbody>
</table>		
</div>
<div>
<table border='1' id="table_show_types" align="center" width="100%">
<tbody>
</tbody>
</table>
<div>
<br /><table border='1' id="table_show_clients" align="center" width="100%">
<tbody>
</tbody>
</table>
<div>
<table border='1' id="table_show_status_wise_types" align="center" width="100%">
<tbody>
</tbody>
</table>	
</div>		
<br />
<div>

<table width="100%" border="1" cellpadding="4" cellspacing="0" id="tbl1" class="tbl">



</table>

</div>					

      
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
