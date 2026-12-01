<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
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
<script>
/*function gen_qry()
{
var client=document.getElementById("txt_client").value;
var token_type=document.getElementById("txt_token_type").value;
var attended_by=document.getElementById("txt_attended_by").value;


/*var qry="select * from client_info where";
if(client!='All')
{ qry=qry+" client_name='"+client+"'";}
else
{ qry=qry+" 1 ";}
if(token_type!='All')
{ qry=qry+" and client_type='"+token_type+"'";}
else
{ qry=qry+" and 1 ";}
if(attended_by!='All')
{ qry=qry+" and attended_by='"+attended_by+"'";}
else
{ qry=qry+" and 1 ";}
qry=qry+";";
alert(qry);

var myTable = document.getElementById("table_display");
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
xmlhttp.open("GET","updatetoken_qry.php?id1="+client,true);
//+"&id2="+token_type+"&id3="+attended_by
xmlhttp.send();
}*/



function gen_qry()
{
var client=document.getElementById("txt_client").value;
var token_type=document.getElementById("txt_token_type").value;
var attended_by=document.getElementById("txt_attended_by").value;
	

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
var myTable = document.getElementById('table_display');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","updatetoken_qry.php?id1="+client+"&id2="+token_type+"&id3="+attended_by,true);
xmlhttp.send();
}

function validate()
{
  var val = document.getElementById("txt_token_no").value;
 
  if(val == 'select')
  {
    alert("Please select Token Number");
	return false;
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
                                <div class="art-postcontent">
								<form action="updateclient.php" method="post" name="update_info" onsubmit="return validate();">
<table width="745">
<tr><td><label><b> Client:</b></label></td>
<td><select name="txt_client" id="txt_client" style="width:250px" onchange="gen_qry()">
<option selected="selected" value="All">--All--</option>
<?php
$sql= "select distinct(client_name) from client_info order by client_name";
$result = mysql_query($sql);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[client_name]'>$row[client_name]</option>";
}
?>
</select></td></tr>
<tr><td><label><b> Token Type:</b></label></td><td>
<select name="txt_token_type" id="txt_token_type" style="width:250px" onchange="gen_qry()">
<option selected="selected" value="All">--All--</option>
<option>By Incoming Email</option>
<option>By Outgoing Email</option>
<option>By Incoming Phone</option>
<option>By Outgoing Phone</option>
<option>Outside Visit</option>
<option>Client Visit</option>
</select>
</td></tr>
<tr><td><label><b> Attended by:</b></label></td><td>
<select name="txt_attended_by" id="txt_attended_by" style="width:250px" onchange="gen_qry()">
<option selected="selected" value="All">--All--</option>
<?php
/*$sql= "select distinct(attended_by) from client_info order by attended_by";
$result = mysql_query($sql);
while($row = mysql_fetch_array($result)) 
{
$res_attented_by = mysql_fetch_assoc(mysql_query("select emp_name as attended_by_name from emp where emp_no='$row[attended_by]'"));
echo "<option value='$row[attended_by]'>$res_attented_by[attended_by_name]</option>";
}*/
$sql= mysql_query("select distinct(client_info.attended_by),emp.emp_name from client_info,emp where emp.emp_no=client_info.attended_by and emp.status!='disabled' order by client_info.attended_by");
while($row = mysql_fetch_array($sql))
{
	echo "<option value='$row[attended_by]'>$row[emp_name]</option>";
}
?>
</select>
</td></tr>
</table>
<table id="table_display">
<tbody></tbody>
</table>

<center><input type="submit" name="btn_next" id="btn_next" value="Next" /><input type="reset" name="btn_reset" value="Cancel" />
</center>
</form>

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
