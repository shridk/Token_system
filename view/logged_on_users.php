<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
 <style type="text/css">
.art-post .layout-item-0 { border-top-style:solid;border-right-style:solid;border-bottom-style:solid;border-left-style:solid;border-top-width:1px;border-right-width:1px;border-bottom-width:1px;border-left-width:1px;border-top-color:#3E81A8;border-right-color:#3E81A8;border-bottom-color:#3E81A8;border-left-color:#3E81A8; color: #132834; background:repeat #CFE2ED; padding-right: 10px;padding-left: 10px; }
.art-post .layout-item-1 { border-top-style:solid;border-right-style:solid;border-bottom-style:solid;border-left-style:solid;border-top-width:1px;border-right-width:1px;border-bottom-width:1px;border-left-width:1px;border-top-color:#3E81A8;border-right-color:#3E81A8;border-bottom-color:#3E81A8;border-left-color:#3E81A8;border-top:none !important; color: #132834; background:repeat #CFE2ED; padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
<link rel="stylesheet" href="../css_slide/style.css" type="text/css" media="screen" />
  	<link rel="stylesheet" href="../css_slide/slide.css" type="text/css" media="screen" />


<script src="../js_slide/jquery-1.3.2.min.js" type="text/javascript"></script>
	<!-- Sliding effect -->
	<script src="../js_slide/slide.js" type="text/javascript"></script>
	
<script type="text/javascript">
function btnenable()
			{
			
            
		    var a= document.getElementById("cmb_courier").value;
            
			
			if(a=='Select')
			{
		alert("Select Courier Code");
			return false
			}
			}
</script>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Logged On Users</title>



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
<div id="toppanel">
	<div id="panel">
		<div class="content clearfix">
			<div class="left" wi>
				<center>
<table width="100%">
<tr>
<?php
$q1=mysql_query("select * from dept order by dept_no");
while ($r1=mysql_fetch_assoc($q1))
{
echo '<td valign="top"><table align="center">';
echo '<tr><th colspan="2">'.$r1['dept_name'].'</th></tr>';
//$q2=mysql_query("SELECT * FROM login, emp WHERE login.emp_no = emp.emp_no AND dept_no =  '$r1[dept_no]' ORDER BY login_status");
$q2=mysql_query("SELECT * FROM login, emp WHERE login.emp_no = emp.emp_no AND dept_no =  '$r1[dept_no]' and emp.status!='disabled' ORDER BY login_status");
while ($r2=mysql_fetch_assoc($q2))
{
echo '<tr><td>';
if ($r2['login_status']=='Active')
	echo '<img src="../images/greendot.jpg" width="8" height="8" />';
else
	echo '<img src="../images/reddot.jpg" width="8" height="8" />';	
echo "</td><td>".$r2['emp_name']."</td></tr>";
}
echo '</table></td>';
}
?>
</tr></table>

			</center>	
			</div>
			

							<div id="error_17" align="right"></div>
		</div>
</div> <!-- /login -->	

	<!-- The tab on top -->	
	<div class="tab">
		<ul class="login">
			<li class="left">&nbsp;</li>
			<li>Welcome <?php $sqemp = mysql_query("select * from emp where emp_no='$_SESSION[emp_number]'");
			                   $rowemp = mysql_fetch_assoc($sqemp);
							   echo $rowemp['emp_name'];
			  ?></li>
			<li class="sep">|</li>
			<li id="toggle">
				<a id="open" class="open" href="#">List of Users</a>
				<a id="close" style="display: none;" class="close" href="#">Close Panel</a>			</li>
			<li class="right">&nbsp;</li>
		</ul> 
	</div> <!-- / top -->
</div>
<br /><br />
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
                                       
                                                                            </div>
                                <div class="art-postcontent">
								

<!--
<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery.js"></script> 
-->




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
