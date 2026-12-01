<?php 
libxml_disable_entity_loader(false);
//echo "hello";
session_start();

if(isset($_POST['cmb_database_name']))
{
	$_SESSION['company_name'] = $_POST['cmb_database_name'];
}
else
{		

	//$_SESSION['company_name'] = 'appdb_1Feb_2014';
	
//}


	$xml = new DOMDocument('1.0', 'utf-8');
	$xml->formatOutput = true;
	$xml->preserveWhiteSpace = false;
	//$xml->load("E:/wamp/www/Token_system/model/databases.xml");
       // $xml->load("/opt/lampp/htdcos/xampp/Token_system/model/databases.xml");
        $xml->load("model/databases.xml");
	
	$count = 0;
	//$xml_1 = simplexml_load_file("E:/wamp/www/Token_system/model/databases.xml");
        //$xml_1 = simplexml_load_file("/opt/lampp/htdcos/xampp/Token_system/model/databases.xml");
         $xml_1 = simplexml_load_file("model/databases.xml");
	foreach($xml_1->children() as $child)
	{   		
		$element = $xml->getElementsByTagName($child->getName())->item(0);					
		$database = $element->getElementsByTagName('database_name')->item(0);
		$attachment_folder = $element->getElementsByTagName('attachment_folder_new_name')->item(0);		
		$dbname = $database->nodeValue;
		$attachment_folder_name = $attachment_folder->nodeValue;
		
		if(!strstr($dbname,'to'))
		{				
			$count = mb_substr_count($dbname, "_");			
			if($count == 1)
			{
				
				$_SESSION['company_name'] = $dbname;
			}		

		}
		
	}
}

//echo "session name ".$_SESSION['company_name']."<br>";
include('model/Model.php'); 

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Login</title>

<script type="text/javascript" src="stmenu.js"></script>

    <link rel="stylesheet" href="style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

    <script type="text/javascript" src="jquery.js"></script>
    <script type="text/javascript" src="script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
   <style type="text/css">

div.table {
	float:left;
	position:relative;
	width:800px;
	height:300px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>

<script type="text/javascript">

function openpopup()
{
var x;
var r=confirm("Do you want to open pop up page!");
if (r==true)
  {
        var url = 'page.php';
        window.open(url,'_blank');
        //window.focus();
  }
else
  {
    x="You pressed Cancel!";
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
                                                 <h1 class="art-logo-name"><a href="./index.html">Dahotre &amp; Dahotre</a></h1>
                                                                         <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
                                                </div>
                
            </div>
            <div class="cleared reset-box"></div>
<div class="art-bar art-nav">
<div class="art-nav-outer">
	<ul class="art-hmenu"><!--<script type="text/javascript" src="main_menu.js"></script> -->
		
	</ul>
</div>
</div>
<div class="cleared reset-box"></div>
<div class="art-layout-wrapper">
                <div class="art-content-layout">
                    <div class="art-content-layout-row">
                        <div class="art-layout-cell art-sidebar1">
<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
               
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
              <ul class="art-vmenu">
	
</ul> 
                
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
                                <!--div class="art-postmetadataheader">
                                        <h2 class="art-postheader"><center>Welcome</center>
                                        </h2>
<h1>System Under maintenance.. Will be available from 4th Jan 2016 </h1>
					<center> <img align="middle" src="happy-new-year-2015-quotes.jpg" height="300"  width="450"/></center>
                                                                            </div-->
                                <div class="art-postcontent">
								<?php

if(isset($_SESSION['txt_login_name']))
{

$sq1 = mysql_query("update login set login_status='Inactive' where username='$_SESSION[txt_login_name]' and password='$_SESSION[password]'");
//session_destroy();
}
?>
											<form action="view/dashboard.php" method="post" name="login">
<center><table align="center" >
<?php
$_SESSION['statusval'] = 'all';
$_SESSION['file'] = '';

if(isset($_POST['cmb_database_name']))
{
?>
<tr style="display:none"><td width="100"><label><b>User Name:</b></label></td><td><input type="text" name="txt_login_name" id="txt_login_name" size="30"   value="abd"  /></td></tr>
<tr><td width="100"><label><b>User Name:</b></label></td><td><input type="text" name="txt_login_name_temp" id="txt_login_name_temp" size="30" disabled="disabled" value="abd" /></td></tr>
<?php
}
else
{
?>
<tr><td width="100"><label><b>User Name:</b></label></td><td><input type="text" name="txt_login_name" id="txt_login_name" size="30" /></td></tr>
<?php 
}?>
<tr><td width="100"><label><b>Password:</b></label></td><td ><input type="password" size="30"  name="txt_password" id="txt_password" /></td></tr>

<tr><td colspan="2"><center><input type="submit"  name="btn_login" id="btn_login" value="Login" onclick="openpopup();" /><input type="reset" name="btn_reset" value="Cancel" /></center></td></tr></table></center>
</form>
<br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
<div id="error"></div>
<script type="text/javascript" src="js/ajax.js"></script>
<script type="text/javascript" src="js/jquery-1.4"></script> 




<div class="art-content-layout">
    <div class="art-content-layout-row">
    <div class="art-layout-cell layout-item-0" style="width: 100%;">
      
    </div>
    </div>
</div>
<div class="art-content-layout">
    <div class="art-content-layout-row">
    <div class="art-layout-cell layout-item-0" style="width: 50%;">
       
    </div><div class="art-layout-cell layout-item-0" style="width: 50%;">
        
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
                                

<p>Copyright © 2011-12. Dahotre & Dahotre</p>                                                            </div>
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
