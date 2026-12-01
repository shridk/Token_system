<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>User Roles & Features</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->
<script type="text/javascript">

function checkall()
{
if(document.roles.chk_all.checked == true)
 {
for(var i=0; i<document.roles.chk_feature.length; i++)
  {		
	document.roles.chk_feature[i].checked = true;
  }
  }
  
  
 if(document.roles.chk_all.checked == false)
 {
for(var i=0; i<document.roles.chk_feature.length; i++)
  {		
	document.roles.chk_feature[i].checked = false;
  }
}
}
</script>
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
<!--	<ul class="art-hmenu">
		<li>
			<a href="dashboard.php" class="active">Client Token</a>
			<ul>
				<li>
                    <a href="createclient.php">Create Client Token</a>

                </li>
				<li>
                    <a href="updateclient_no.php">Update Client Token</a>

                </li>
				
			</ul>
		</li>	
		<li>
			<a href="#">Client</a>
			<ul>
			<li>
			<a href="search_for_update.php">Search Client</a>
			</li>
			<li>
			<a href="addcustomer.php">Add Client</a>
			</li>
			<li>
			<a href="updatecustomer.php">Update Client</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Group</a>
			<ul>
			<li>
			<a href="add_group.php">Add Group</a>
			</li>
			<li>
			<a href="update_group_select.php">Update Group</a>
			</li>
			</ul>
		</li>
		
		<li>
			<a href="#">Complete Work Register</a>
			<ul>
			<li>
			<a href="complete_work_reg.php">Create Complete Work Register</a>
			</li>
			<li>
			<a href="update_complete_work_reg.php">Update Complete Work Register</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Department</a>
			<ul>
			<li>
			<a href="add_dept.php">Add Department</a>
			</li>
			<li>
			<a href="update_dept_no.php">Update Department</a>
			</li>
			<li>
			<a href="tasks_add.php">Add Department Tasks</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="#">Employee</a>
			<ul>
			<li>
			<a href="add_emp.php">Add Employee</a>
			</li>
			<li>
			<a href="update_emp_no.php">Update Employee</a>
			</li>
			</ul>
		</li> 
		<li>
			<a href="#">Register</a>
			<ul>
			<li>
			<a href="service_tax_reg.php">Service Tax Registration</a>
			</li>
			<li>
			<a href="update_service_tax_reg_select.php">Update Service Tax Registration</a>
			</li>
			</ul>
		</li>
		<li>
			<a href="report.php">Report</a>
		</li> 
	</ul> -->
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
		<table width="750">			
		<tr><td><b>Select Role</b></td>	<td>						
<?php

$xml = simplexml_load_file("roles.xml");
$roles = array();
//echo $xml->getName() . "<br />";

foreach($xml->children() as $child)
{  
 // echo "\n".$child->getName();
   array_push($roles, $child);
}

?>
<select name="cmb_roles" id="cmb_roles" style="width:200px">
<option selected="selected">Select</option>
<?php
$roles_len = sizeof($roles);
for($i=0;$i<$roles_len;$i++)
{
  echo "<option values=''>$roles[$i]</option>";
}
?>
</select>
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
<tr><td padding:5px 250px;><input type="checkbox" name="chk_all" id="chk_all" onchange="checkall()" value="yes" />Select All</td></tr>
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
}
?>
<tr><td colspan="2"><center><input type="button" name="btn_add_roles" id="btn_add_roles" value="Save"  /><input type="reset" name="btn_reset" id="btn_reset" value="Cancel" /></center></td></tr>
</table>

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
