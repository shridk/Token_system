<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
function btnenable()
			{
			
            
		    var a= document.getElementById("cmb_memo").value;
            			
			if(a=='Select')
			{
		alert("Select Memo Code");
			return false
			}
			}
</script>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Memo Details</title>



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
   <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Courier Details</title>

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
                                        <h2 class="art-postheader"><center>Update Memo Details</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
<form name="frm_memo" id="frm_memo" method="post" action="memo_details_update.php" onsubmit="return btnenable()">
<br /><br /><table border="1" align="center" width="700">
<tr><td width="50%"><b>Select Memo Code</b></td><td>
<b>Memo Code - Subject</b><br />
<select name="cmb_memo" id="cmb_memo">
<option value="Select" style="width:150px;">Select</option>
<?php

if($_SESSION['user_role'] == 'Manager')
{
$qry=mysql_query("select * from memo_details where status='Completed' or (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done' or status='Seen')) or (issued_to='$_SESSION[emp_number]' and status='Created') or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00') ORDER BY issued_date DESC , issued_time DESC");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[memo_code]'> $row[memo_code]-$row[subject]</option>";
}
}
else if($_SESSION['user_role'] == 'Admin')
{
$qry=mysql_query("select * from memo_details where status='Approved' or (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done' or status='Seen')) or (issued_to='$_SESSION[emp_number]' and status='Created') or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00') ORDER BY issued_date DESC , issued_time DESC");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[memo_code]'> $row[memo_code] - $row[subject]</option>";
}
}
else
{
$qry=mysql_query("select * from memo_details where (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done' or status='Seen')) or (issued_to='$_SESSION[emp_number]' and status='Created') or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00') ORDER BY issued_date DESC , issued_time DESC");
while ($row=mysql_fetch_assoc($qry))
{
	echo "<option value='$row[memo_code]'> $row[memo_code]-$row[subject]</option>";
}
}


?>
</select>
</td></tr>
</table>
<center><input type="submit" name="btn_memo_details_select_update" value="Update"/>
</form>
<!--
<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery.js"></script> 
-->

<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script>


<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_tally_entry_date",
        trigger    : "f_btn2",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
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

</body>
</html>
