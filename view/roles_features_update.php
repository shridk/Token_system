<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>User Roles & Features</title>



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
                                        <h2 class="art-postheader"><center>User Roles & Features</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
<form name="roles" action="#" method="post">

<?php

/*$xml = simplexml_load_file("roles.xml");
$roles = array();
//echo $xml->getName() . "<br />";

foreach($xml->children() as $child)
{  
 // echo "\n".$child->getName();
   array_push($roles, $child);
}

?>

<?php
$xml1 = simplexml_load_file("features.xml");
$feature = array();
$location = array();
$link_file = array();
$parent = array();
$priority = array();
$name = array();
//echo $xml->getName() . "<br />";

foreach($xml1->children() as $child)
{
	$m = $child->getName();
   	array_push($feature, $m);

     
	//echo $m;
	echo $xml1->children();

	//foreach($xml1->children()->children() as $child1)
	foreach($child->children() as $child1)
	{  
 		// echo "\n".$child->getName();
   		$a = $child1->getName();
		if($a == 'location')
		{
   			array_push($location, $child1);
   		}
		
		if($a == 'link_file')
		{
   			array_push($link_file, $child1);
   		}
		
		if($a == 'parent_feature')
		{
			array_push($parent, $child1); 
		}
		if($a == 'priority')
		{
			array_push($priority, $child1); 
		}
		if($a == 'name')
		{
			array_push($name, $child1); 
		}
	}
}

?>
</td>
</tr>
</table>
<br /><br />
<table width="750">
<tr><td><b>Select Features : </b></td></tr>
</table>
<table width="750" id="dataTable">
<?php
$feature_len = sizeof($feature);
for($i=0;$i<$feature_len;$i++)
{
//$feature[$i] = str_replace("12345", " ", $feature[$i]);
?>
<tr><td style="padding:5px 250px;">
<?php
    echo '<input type="checkbox" name="chk_feature" id="chk_feature" value="'.$name[$i].'" />'.$name[$i]; 
	echo '<input type="text" name="txt_link'.$i.'" id="txt_link'.$i.'" value="'.$link_file[$i].'" style="display:none" />';
	echo '<input type="text" name="txt_location'.$i.'" id="txt_location'.$i.'" value="'.$location[$i].'" style="display:none" />';
	echo '<input type="text" name="txt_parent'.$i.'" id="txt_parent'.$i.'" value="'.$parent[$i].'" style="display:none" />';
	echo '<input type="text" name="txt_priority'.$i.'" id="txt_priority'.$i.'" value="'.$priority[$i].'" style="display:none" />';

 ?>
</td></tr>
<?php
}*/

?>
<center><table>
<?php
$role=$_POST['cmb_role'];
echo '<input type="text" name="txt_role'.'" id="txt_role'.'" value="'.$role.'" style="display:none" />';
$role_qry=mysql_query("select * from roles where role='$role' order by feature");
for ($i=0;$role_qry_result=mysql_fetch_assoc($role_qry);$i++)
{
	echo '<tr><td>';
    echo '<input type="checkbox" name="chk_feature" id="chk_feature" value="'.$role_qry_result['feature'].'" checked="checked"/>'.$role_qry_result['feature']; 
	echo '</td></tr>';
	echo '<input type="text" name="txt_link'.'" id="txt_link'.$i.'" value="'.$role_qry_result['link'].'" style="display:none" />';
	echo '<input type="text" name="txt_location'.'" id="txt_location'.$i.'" value="'.$role_qry_result['location'].'" style="display:none" />';
	echo '<input type="text" name="txt_parent'.'" id="txt_parent'.$i.'" value="'.$role_qry_result['parent_feature'].'" style="display:none" />';
	echo '<input type="text" name="txt_priority'.'" id="txt_priority'.$i.'" value="'.$role_qry_result['priority'].'" style="display:none" />';

}

?>

<tr><td colspan="2"><center><input type="button" name="btn_update_roles" id="btn_update_roles" value="Update"  /><input type="reset" name="btn_reset" id="btn_reset" value="Cancel" /></center></td></tr>
</table></center>

</form>

<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<!--<script type="text/javascript" src="../js/jquery-1.4.js"></script> -->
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
