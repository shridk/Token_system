<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Welcome to Client Token System</title>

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
                                <div class="art-postmetadataheader">
                                        <h2 class="art-postheader"><center>Welcome</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
											<form action="index.php" method="post" name="login">
<center><table align="center" border="1" >

<tr><td width="200"><label><b>Select Database</b></label></td><td width="300">

<select name="cmb_database_name" id="cmb_database_name" style="width:300px"> 
<?php

$arr_node = array();
if (file_exists("databases.xml")) 
{
$xml = simplexml_load_file("databases.xml");
}
else if(file_exists("model/databases.xml")) 
{
$xml = simplexml_load_file("model/databases.xml");
}
else if(file_exists("../model/databases.xml")) 
{
$xml = simplexml_load_file("../model/databases.xml");
}
else
{
  echo "Failed to open XML";
  exit(0);
}


foreach($xml->children() as $child)
{   
//	foreach($child->children() as $child1)
   {
  		array_push($arr_node, $child->getName());
		//array_push($arr, $child1->getName());
   }
}


/*$len = sizeof($arr);

for($i=0;$i<$len;$i++)
{
  echo "<option value='$arr[$i]'>$arr[$i]</option>";
}*/


$xml = new DOMDocument('1.0', 'utf-8');
$xml->formatOutput = true;
$xml->preserveWhiteSpace = false;
$xml->load("model/databases.xml");

$arr = array();
$xml_1 = simplexml_load_file("model/databases.xml");
foreach($xml_1->children() as $child)
{   		
	$element = $xml->getElementsByTagName($child->getName())->item(0);
	$database = $element->getElementsByTagName('database_name')->item(0);
	array_push($arr, $database->nodeValue);  
}

$len = sizeof($arr);

for($i=0;$i<$len;$i++)
{
  echo "<option value='$arr_node[$i]'>$arr[$i]</option>";
}
?>
</select>
</td></tr>

<!--<tr><td width="200"><label><b>Select folder name </b></label></td><td width="300">

<select name="cmb_folder_name" id="cmb_folder_name" style="width:300px"> 
<option value='Select' selected="selected">Select</option> -->
<?php

/*$array_folder_name = array();
foreach($xml->children() as $child)
{   
	foreach($child->children() as $child1)
   {
  		array_push($array_folder_name, $child1);
	//	echo "client name ".$child1.'<br>';
		//array_push($arr, $child1->getName());
   }

}*/

 //print_r($array_folder_name);
 /*for($i=0;$i<sizeof($array_folder_name);$i++)
 {
 	 echo "<option value='$array_folder_name[$i]'>$array_folder_name[$i]</option>";
 }*/

?>
<!--</select>
</td></tr> -->
<!--<tr><td align="right" colspan="2">
<a href="view/create_new_db.php">Add New Company</a></td></tr> -->
<tr><td colspan="2"><center><input type="submit" name="btn_login" id="btn_login" value="Login" /><input type="reset" name="btn_reset" value="Cancel" /></center></td></tr></table></center>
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
