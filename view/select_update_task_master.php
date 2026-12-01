<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
  
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Client Token</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
   
    <script type="text/javascript" src="../jquery.js"></script>
    <script type="text/javascript" src="../script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
<script>

function validate()
{
 // var val_task_id = document.getElementById("cmb_task_id").value;
  var val_assigned_to = document.getElementById("cmb_assigned_to").value;
  var val_input_type = document.getElementById("cmb_input_type").value;
  
 /* if(val_task_id == 'select')
  {
    alert("Please Select Task ID");
	return false;
  }*/
  if(val_assigned_to == 'select')
  {
    alert("Please Select Assigned to");
	return false;
  }
  if(val_input_type == 'select')
    {
    alert("Please Select Input Type");
	return false;
  }
  
}
</script>

<script type="text/javascript" src="../js/jquery.min.js"></script> 
<script type="text/javascript">
  
         /* $(function(){
                $('#cmb_input_type').change(function(){
				    $.get( "select_search_task_id.php" , { option : $(this).val() } , function ( data ) {
                        $ ( '#cmb_task_id' ) . html ( data ) ;
						} ) ;
                });
            });*/
			
			
function show_task_id_on_search(id)
{
	str1 = document.getElementById("cmb_input_type").value;
    str2 = document.getElementById("cmb_inpute_id").value;
	str3 = document.getElementById("cmb_client_name").value;
    str4 = document.getElementById("cmb_assigned_to").value;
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
		
	xmlhttp.open("GET","task_id_load_on_selection_update.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4,true);
	xmlhttp.send();
}


</script>
<script type="text/javascript" src="../js/jquery.min.js"></script> 
<script type="text/javascript">
  
        /*  $(function(){
                $('#cmb_input_type').change(function(){
				    $.get( "task_dashboard_inpute_id_load.php" , { option : $(this).val() } , function ( data ) {
                        $ ( '#cmb_inpute_id' ) . html ( data ) ;
						} ) ;
                });
            });*/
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
						  ?></font> <input type="submit" name="btn_logout" id="btn_logout" value="Logout"  style="background-color:#FF9966"/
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
                                        <h2 class="art-postheader"><center>Update Task</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
<form action="update_task_master.php" method="post" name="frm_select_update_task_master" id="frm_select_update_task_master" onsubmit="return validate();">
<table width="750" align="center">
<tr><td><label><b>Input Type</b></label></td>
<td><select name="cmb_input_type" id="cmb_input_type" style="width:250px" onchange="show_task_id_on_search(this.value)">
<option value='select'>--Select--</option>
<option>Client Token</option><option>Courier Inward</option><option>Scheduler</option><option>Form</option></select>
</select></td></tr>

<tr><td><b>Input ID</b></td><td><select name="cmb_inpute_id" id="cmb_inpute_id" style="width:250px" onchange="show_task_id_on_search(this.value)">
<option value='select'>--Select--</option>

</select></td></tr>
<tr><td><b>Client Name</b></td><td><select name="cmb_client_name" id="cmb_client_name" style="width:250px" onchange="show_task_id_on_search(this.value)">
<option value='select'>--Select--</option>
<?php
$sq_name = mysql_query("select distinct(cust_code) from task_master");
while($row_cust_code = mysql_fetch_assoc($sq_name))
{
  $sq_client_name = mysql_query("select cust_name,cust_code from customer_master where cust_code = '$row_cust_code[cust_code]'");
  $row_name = mysql_fetch_assoc($sq_client_name);
  echo "<option value='$row_name[cust_code]'>$row_name[cust_name]</option>";
}
?>
</select></td></tr>
<?php
 if($_SESSION['user_role']=='Admin' || $_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager')
 {
?>
<tr><td><b>Assigned to</td><td><select name="cmb_assigned_to" id="cmb_assigned_to" style="width:250px" onchange="show_task_id_on_search(this.value)">
<option value='select'>--Select--</option>

<?php
$qry=mysql_query("select emp_no,emp_name from emp where status!='disabled' order by emp_name");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
?>
</select></td></tr>

<?php
}
else
{
?>
<tr><td><b>Assigned to</td><td><select name="cmb_assigned_to" id="cmb_assigned_to" style="width:250px" onchange="show_task_id_on_search(this.value)">
<?php
$qry=mysql_query("select emp_no,emp_name from emp where emp_no='$_SESSION[emp_number]'");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[emp_no]'>$row[emp_name]</option>";
}
?>
</select></td></tr>
<?php
}
?>


</table>

<!--table for display Task Id  -->
<table border='0' id="tblDisplay" width="750" align="center">
<tbody>
</tbody>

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
