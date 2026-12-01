<?php include('../model/Model.php'); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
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

<link href="../_assets/css/StyleSheet.css" rel="stylesheet" type="text/css" />
<link href="../_assets/css/confirm.css" rel="stylesheet" type="text/css" />    
<script src="../_assets/js/jquery-1.2.6.min.js" type="text/javascript"></script>
<script src="../_assets/js/jquery.simplemodal-1.1.1.js" type="text/javascript"></script>
	
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Group</title>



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
  
  
  <script type="text/javascript">
  
  
function showUser()
{
str = document.getElementById('txt_group_no').value;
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
xmlhttp.open("GET","showcustomer.php?id="+str,true);
xmlhttp.send();
}
	
	function btn_printenable(form)
{
var objA1 = document.getElementById('btn_updategroup');
var objA2 = document.getElementById('addNewCustomerImg');
var objA3 = document.getElementById('txt_add_new_group');
var objA4 = document.getElementById('btn_refresh');
var a = document.getElementById('txt_group_no').value;
var b = document.getElementById('txt_group_name').value;
var c = document.getElementById('txt_description').value;


 if(a!='' && b!='' &&c!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
  objA3.disabled = false;
  objA4.disabled = false;
}
}
</script>
<script type="text/javascript">
	
	function btn_printenable1(form)
{
var objA1 = document.getElementById('btn_addcust');
var objA2 = document.getElementById('btn_add_new');
var a = document.getElementById('txt_sir_no1').value;
var b = document.getElementById('txt_group_no1').value;
var c = document.getElementById('txt_cust_name').value;


 if(a!='' && b!='' &&c!='select')
{
  objA1.disabled = true;
  objA2.disabled = false;
}
}
</script>
<script type="text/javascript">
	
function delete_from_group(a,b,grp_name,clt_name)
{
	var str = a;
    var str_val = b;
	var str_grp_name=grp_name;
	var str_clt_name=clt_name;
	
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
	var myTable = document.getElementById('tbl_delete_group');
	var tBody = myTable.getElementsByTagName('tbody')[0];
	tBody.innerHTML = xmlhttp.responseText;
	}
	}
//	alert("Go to C:\\"+grp_name+"\\ and cut the folder named \n"+clt_name+"\n then go to C:\\NOT IN ANY GROUP\\ and paste the folder \n"+clt_name+"\n there and click OK");
	var cnfrm = confirm("Are you sure You want to delete client from Group?");
	if(cnfrm==false)
	{		}
	else
	{
		xmlhttp.open("GET","delete_from_group.php?id="+str+"&id1="+str_val+"&id2="+str_grp_name+"&id3="+str_clt_name,true);
		xmlhttp.send();
	}
}
</script>
<script type="text/javascript">
   
function blanktxt()
{

if(document.getElementById("error1").innerHTML != " ")
{
 var hide1 = " ";
 document.getElementById("error1").innerHTML = hide1;
 document.getElementById("error").innerHTML = hide1;
}

var objA1 = document.getElementById('btn_addcust');
var objA2 = document.getElementById('btn_add_new');
var srno = document.getElementById('txt_sir_no1').value;
srno = parseFloat(srno) + 1;


document.getElementById('txt_cust_name').value = 'select';

document.getElementById('txt_sir_no1').value = srno;

objA2.disabled = true;
objA1.disabled = false;

}

   
   
   function disableit(form)
{
var objA1 = document.getElementById('btn_addcust');
var objA2 = document.getElementById('btn_add_new');

var srno = document.getElementById('txt_sir_no1').value;
var a = document.getElementById('cmb_part_type').value;
var b = document.getElementById('cmb_mat_type').value;
var c = document.getElementById('txt_part_name1').value;
var d = document.getElementById('txt_size1').value;
var e = document.getElementById('txt_part_uom_storage1').value;
var g = document.getElementById('txt_part_qty1').value;
var h = document.getElementById('txt_part_comp_part_no1').value; 

if(srno!='' && a!='select1' && b!='select1' && h!='select' && c!='' && d!='' && e!='')
{
  objA2.disabled = false;
  objA1.disabled = true;
}
}
   
   
function run()
{
var a= document.getElementById('txt_group_no').value;

document.getElementById('txt_group_no1').value = a;
showsrno();
}

</script>

<script type="text/javascript">
   function showsrno()
{
str = document.getElementById('txt_group_no').value;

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
var myTable = document.getElementById('dataTable');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","showsrno.php?id="+str,true);
xmlhttp.send();
}

</script>



<script type="text/javascript">
function showUser2()
{
str = document.getElementById('txt_part_no').value;
str1 = document.getElementById('cmb_part_type').value;
str2 = document.getElementById('cmb_mat_type').value;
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
var myTable = document.getElementById('tblDisplay2');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","showcombo.php?id="+str+"&id1="+str1+"&id2="+str2,true);
xmlhttp.send();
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
                containerCss: ({ width: "500px", height: "200px", marginLeft: "-250px"})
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
        $("#confirm1").modal({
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

        dialog.data.find(".modalheader span").html("Add New Client");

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
<form name="frm_logout" id="frm_logout" method="post" action="../index.php">
								<table><tr><td width="950" valign="top">
                                <h1 class="art-logo-name"><a href="./index.html">Dahotre &amp; Dahotre</a></h1>
                                <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
												
						        </td>
							<td width="200" style="text-align:left" valign="bottom">
							<font face="Times New Roman, Times, serif" size="+1" color="#E87640">
							<?php
						  
						  
						   echo $_SESSION['txt_login_name'];
						  ?></font> <input type="submit" name="btn_logout" id="btn_logout" value="Logout"  style="background-color:#FF9966"/><!--<a href="change_password.php">Change Password</a> -->
						 </td></tr></table>
						 </form>                                                </div>
                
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
                                        <h2 class="art-postheader"><center>Update Group</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								<form action="group_wise_clients.php" name="group_info"  method="post"  target="_blank">
<table class="table" width="750" align="center" border="1">
<?php
$count = 0;
$s= mysql_query("select * from group_info where group_no='$_POST[txt_group_no]'");
  while($row = mysql_fetch_assoc($s))
   {
   

   ?>
<tr><td><label><b>Group No.</b></label></td><td colspan="2"><input type="text" name="txt_group_no" id="txt_group_no" size="30"  value="<?php echo $row['group_no']?>" disabled="disabled"/></td></tr>

<input type="text" name="txt_group_no_print" id="txt_group_no_print" value="<?php echo $row['group_no']?>" style="display:none"/>
<tr><td><label><b>Group Name</b></label></td><td colspan="3"><input type="text" name="txt_group_name" id="txt_group_name" size="30"onblur="showsrno()" value="<?php echo $row['group_name']?>" disabled="disabled"/></td></tr>




<tr><td><label><b>Description</b></label></td><td colspan="3"><input type="text" name="txt_description" id="txt_description" size="30" onblur="run()" onfocus="run()"  value="<?php echo $row['description']?>" /></td></tr>




<tr><td colspan="4"><center><input type="button" name="btn_updategroup" id="btn_updategroup" value="Update"  />
<input type="button" id="addNewCustomerImg" value="Add Client" onclick="showUser2()"/>
<input type="button" name="btn_refresh" id="btn_refresh" onClick="showUser()"  value="Refresh"/><input type="submit" value="Print" />
<!--<input type="reset" name="btn_reset" value="Cancel" />--></center>
<!--<input type="reset" name="btn_reset" value="Cancel" />--></td></tr>

</table>
</form>
<div id="error"></div>
<br /><br />

<table border='0' id="tblDisplay">
<tbody>
<?php
$i=1;

echo '<tr>'.'<th width="100">'."Sr. No.".'</th>'.'<th width="100">'."Group No.".'</th>'.'<th width="100">'."Customer ID.".'</th>'.'<th width="500">'."Customer Name".'</th><th></th>'.'</tr>';
$sql="SELECT * FROM group_info WHERE group_no='$row[group_no]'";
$result = mysql_query($sql);
while ($row2 = mysql_fetch_assoc($result)) 
{
$sq2 =mysql_query("select * from cust_group where group_no='$row2[group_no]'");

while ($row5 = mysql_fetch_assoc($sq2))
{ 
$sq3 =mysql_query("select * from customer_master where cust_code='$row5[cust_no]'");
while ($r = mysql_fetch_assoc($sq3))
{ 
echo '<tr bgcolor="#ffffff">'.'<td width="100">';
echo $i.'</td>'.'<td width="100">'.$row5['group_no'].'</td>'.'<td width="100">'.$row5['cust_no'].'</td>'.'<td width="500">'.$r['cust_name'];
echo '</td><td><input type="button" name="btn_delete_from_group" id="btn_delete_from_group" value="Delete" onclick="delete_from_group(\''.$row5['group_no'].'\',\''.$row5['cust_no'].'\',\''.$row['group_name'].'\',\''.$r['cust_name'].'\')"/></td>'.'</tr>';
}
$i= $i + 1;
}
}
?>
</tbody>

<table id="tbl_delete_group">
<tbody>
</tbody>
</table>

</table>

<?php }?>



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
<div id="addNewCustomer" style="display:none;">
<div class="modalheader"><span></span></div>
<div class="modalbody">
<div style="padding:10px;">
    
<div id="addNewCustomerFields">
 <form id="additems" action="#"  method="post" name="frmbom" onmousemove="run()">
										   
<table>
<tr><td width="150"><b>Sr No*</b></td><td><!--<input type="text" name="txt_sir_no1" id="txt_sir_no1"  /> -->

<table border='0' id="dataTable" width="10px">
<tbody>
</tbody>
</table>

</td></tr><tr>
<td width="150"><b>Group Number</b></td>
<td><input type="text" name="txt_group_no1" id="txt_group_no1" disabled="disabled"/>
</td></tr>

<tr>
<td width="150"><b>Client Name</b></td>
<td><select name="txt_cust_name" id="txt_cust_name" style="width:200px">
<option value='select'>Select</option>
<?php
$sql= "select * from customer_master where cust_group=''";
$result = mysql_query($sql);
while($row = mysql_fetch_array($result)) 
{
echo "<option value='$row[cust_code]'>$row[cust_name]</option>";
}

?>

</select>
</td></tr>


</table>
 <center><input type="button" name="btn_addcust" id="btn_addcust"  value="Save" onclick="btn_printenable1(this.form)" /><input type="button" name="btn_reset" value="Add New" id="btn_add_new" onclick="blanktxt()" disabled="disabled" /></center>

</form>
 <center><div id="error1"></div> </center>
</div>

</div></div>

</div>
<script type="text/javascript" src="../js/ajax.js"></script>
</body>
</html>
