<?php
if(isset($_GET['str1']))
{
$str1=$_GET['str1'];
	
//echo "****************".$id;
$path = $_GET['str3'];	
//echo $path;
		function is_dir_empty($dir) 
		{
		  if (!is_readable($dir)) return NULL; 
		  return (count(scandir($dir)) == 2);
		}
	
	 function view($path,$file)
	 {
	    $file1="/".$file;		
	    echo '<ul><tr><td><form action="../controller/generic_view_file.php"  method="post"  target="_blank">';
		echo '<input type="text" name="txt_filepath1" id="txt_filepath1" value ="'.$path.'" style="display:none"/>';
		echo '<input type="text" name="txt_filename1" id="txt_filename1" value ="'.$file1.'" style="display:none"/>';			
		echo '<input type="submit" value="view" id="btn_view" name="btn_view">';								
		echo '</form></td>';		
	 }
	 function download($path,$file)
	 {	    
		$file1="/".$file;
		echo '<td><form action="../controller/generic_download_file.php"  method="post">';
		echo '<input type="text" name="txt_filepath" id="txt_filepath" value ="'.$path.'" style="display:none"/>';
		echo '<input type="text" name="txt_filename" id="txt_filename" value ="'.$file1.'" style="display:none"/>';
		echo '<input type="submit" value="Download" id="btn_download" name="btn_download">';
		echo '</form></td></tr></ul>';	
	 }

	function createDir($path = '.')
	{	if (is_dir_empty($path)) {}
	  else{
		if ($handle = opendir($path)) 
		{
			echo "<ul>";			
			while (false !== ($file = readdir($handle))) 
			{
				if (is_dir($path.$file) && $file != '.' && $file !='..')
					printSubDir($file, $path, $queue);
				else if ($file != '.' && $file !='..')
					$queue[] = $file;
			}				
			printQueue($queue, $path);			
			echo "</ul>";
		}
		}
	}
	
	function printQueue($queue, $path)
	{		
		foreach ($queue as $file) 
		{
			printFile($file, $path);
		}		
	}
	
	function printFile($file, $path)
	{
		//echo "<li><a href=\"".$path.$file."\">$file</a></li>";		
		$path1=$path."/".$file;		
		//chdir($path1);
		//if(is_dir($path1))
		$string=$file;
		if(isset($_GET['str1']))
		{
		 $str1=$_GET['str1'];
			if($string[0]==$str1)
			{
			echo'<tr><td><li><a href="'. $_SERVER['PHP_SELF'].'?id=' . $path1 . '">'.$file.'</a></li></td></tr>';
			}
			if($str1=="All")
			{
			 echo'<tr><td><li><a href="'. $_SERVER['PHP_SELF'].'?id=' . $path1 . '">'.$file.'</a></li></td></tr>';			
			}
		}
		else
		{
		echo'<tr><td><li><a href="'. $_SERVER['PHP_SELF'].'?id=' . $path1 . '">'.$file.'</a></li></td></tr>';
		}				
		if(is_file($path1))
		{   //chdir($path);	
		    //echo'<li><a href="'. $path1.'">'.$file.'</a></li>';
			view($path,$file);	   
		    download($path,$file);
			//echo '<input type="submit" id="txt_view" name="txt_view" value="View" />';
		 }
		 
		
		
	}
	
	function printSubDir($dir, $path)
	{	  
		echo "<li><tr><td><span class=\"toggle\">$dir</span></td></tr>";
		createDir($path.$dir."/");
		echo "</li>";	   
	}
	
	
		if(isset($_GET['id']))
	{ //echo "******************************************************".$_GET['id'];
	 $path1=$_GET['id'];
	   echo'<tr><td><ul><b><a href="'. $_SERVER['PHP_SELF'].'?id1=' . $path1 . '">..</a></b></ul></td></tr>';
	 createDir($path1); }
	 else if(isset($_GET['id1']))
	 { //$path1=$_GET['id1'];
	   // chdir($path1);
	  echo'<tr><td><ul><b><a href="'. $_SERVER['PHP_SELF'].'?id1=' . $path . '">..</a></b></ul></td></tr>';
	 // $path2=explode("/",$path1);
	  //$i=sizeof($path2);
	 // $path1=str_replace("/".$path2[$i-1],"",$path1);
	  createDir($path);	 
	 }
	 else
	 createDir($path);
 }
 else
 { ?>
 <?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<style type="text/css">

div.table {
	float:left;
	position:relative;
	width:750px;
	height:300px;
	margin:0 0 37px 0;
	overflow:scroll
	}
</style>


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
    <title>Client Document Dashboard</title>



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
                                        
                                                                            </div>
                                <div class="art-postcontent">


<!--**********************************************************************************************************************************************************
-->

<script>
function filter_by_letter(anchor)
{   
//var str = anchor.getAttribute('value');
var  str1=document.getElementById("cmb_letter").value;
var  str3=document.getElementById("txt_path").value;
var str="hfgh";
//alert(str3);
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
//alert(str1);
xmlhttp.open("GET","client_document_filter.php?str1="+str1+"&str3="+str3,true);
xmlhttp.send();	
}
</script>

<!-- CSS For The Menu --> 
<link rel="stylesheet" href="document/style.css" /> 
 
<!-- Menu Start --> 
<div id="jQ-menu"> 
<table width="750">
<tr><td colspan="4"><h2 class="art-postheader"><center>Client Document Dashboard</center></h2></td></tr>
<tr><td><b>Select Starting Letter</b></td><td><select name="cmb_letter" id="cmb_letter" style="width:115px" onchange="filter_by_letter(this.value)">
<option selected="selected" value="Select">--Select--</option><option value="All">All</option>
<option value="A">A</option><option value="B">B</option>
<option value="C">C</option><option value="D">D</option>
<option value="E">E</option><option value="F">F</option>
<option value="G">G</option><option value="H">H</option>
<option value="I">I</option><option value="J">J</option>
<option value="K">K</option><option value="L">L</option>
<option value="M">M</option><option value="N">N</option>
<option value="O">O</option><option value="P">P</option>
<option value="Q">Q</option><option value="R">R</option>
<option value="S">S</option><option value="T">T</option>
<option value="U">U</option><option value="V">V</option>
<option value="W">W</option><option value="X">X</option>
<option value="Y">Y</option><option value="Z">Z</option>
</select></td>
</tr>
</table>
 
<table id="tblDisplay" width="750" align="center" style="border:hidden;">
<tbody>
<?php
//session_start();
if(isset($_GET['cmb_base_folder_name']))
{
$path = "D:/AadiSoftFileStore/".$_GET['cmb_base_folder_name'];
//$path = "../../AadiSoftFileStore/".$_GET['cmb_base_folder_name'];
}
else
{
 $path='';
}
echo '<input type="text" id="txt_path" name="txt_path" value="'.$path.'" style="display:none"/>';
function is_dir_empty($dir) {
  if (!is_readable($dir)) return NULL; 
  return (count(scandir($dir)) == 2);
}
		 
	 function view($path,$file)
	 {
	    $file1="/".$file;		
	    echo '<table><ul><tr><td><form action="../controller/generic_view_file.php"  method="post"  target="_blank">';
		echo '<input type="text" name="txt_filepath1" id="txt_filepath1" value ="'.$path.'" style="display:none"/>';
		echo '<input type="text" name="txt_filename1" id="txt_filename1" value ="'.$file1.'" style="display:none"/>';			
		//echo '<input type="submit" value="view" id="btn_view" name="btn_view">';								
		echo '</form></td>';		
	 }
	 
	 function download($path,$file)
	 {	    
		$file1="/".$file;
		echo '<td><form action="../controller/generic_download_file.php"  method="post">';
		echo '<input type="text" name="txt_filepath" id="txt_filepath" value ="'.$path.'" style="display:none"/>';
		echo '<input type="text" name="txt_filename" id="txt_filename" value ="'.$file1.'" style="display:none"/>';
		echo '<input type="submit" value="Download" id="btn_download" name="btn_download">';
		echo '</form></td></tr></ul></table>';	
	 }

	function createDir($path = '.')
	{	if (is_dir_empty($path)) {}
	  else{
		if ($handle = opendir($path)) 
		{
			echo "<ul>";			
			while (false !== ($file = readdir($handle))) 
			{
				if (is_dir($path.$file) && $file != '.' && $file !='..')
					printSubDir($file, $path, $queue);
				else if ($file != '.' && $file !='..')
					$queue[] = $file;
			}				
			printQueue($queue, $path);			
			echo "</ul>";
		}
		}
	}
	
	function printQueue($queue, $path)
	{		
		foreach ($queue as $file) 
		{
			printFile($file, $path);
		}		
	}
	
	function printFile($file, $path)
	{
		//echo "<li><a href=\"".$path.$file."\">$file</a></li>";		
		$path1=$path."/".$file;		
		//chdir($path1);
		//if(is_dir($path1))
		
		echo'<tr><td><li><a href="'. $_SERVER['PHP_SELF'].'?id=' . $path1 . '">'.$file.'</a></li></td></tr>';
						
		if(is_file($path1))
		{   //chdir($path);	
		    //echo'<li><a href="'. $path1.'">'.$file.'</a></li>';
			view($path,$file);	   
		    download($path,$file);
			//echo '<input type="submit" id="txt_view" name="txt_view" value="View" />';
		 }
		 
		
		
	}
	
	function printSubDir($dir, $path)
	{	  
		echo "<tr><td><li><span class=\"toggle\">$dir</span></td></tr>";
		createDir($path.$dir."/");
		echo "</li>";	   
	}
	
	
	if(isset($_GET['id']))
	{ //echo "******************************************************".$_GET['id'];
	 $path1=$_GET['id'];
	   echo'<tr><td><ul><b><a href="'. $_SERVER['PHP_SELF'].'?id1=' . $path1 . '">..</a></b></ul></td></tr>';
	 createDir($path1); }
	 else if(isset($_GET['id1']))
	 { //$path1=$_GET['id1'];
	   // chdir($path1);
	  echo'<tr><td><ul><b><a href="'. $_SERVER['PHP_SELF'].'?id1=' . $path . '">..</a></b></ul></td></tr>';
	 // $path2=explode("/",$path1);
	  //$i=sizeof($path2);
	 // $path1=str_replace("/".$path2[$i-1],"",$path1);
	  createDir($path);	 
	 }
	 else
	 createDir($path);
	 
	
	 
?>
</tbody>
</table>

</div> 
<!-- End Menu --> 
 
 
<!-- Add jQuery From the Google AJAX Libraries 
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.2.6/jquery.min.js"></script> 
 --> 
<!-- jQuery Color Plugin --> 
<script type="text/javascript" src="document/jquery.color.js"></script> 
<script type="text/javascript" src="document/jquery.min.js"></script> 
 
<!-- Import The jQuery Script --> 
<script type="text/javascript" src="document/jMenu.js"></script> 
 



<!--**********************************************************************************************************************************************************
-->

</div>

										
<!--<center><div id="error"></div></center> -->
<script src="../js/jquery-1.4.js" type="text/javascript"></script>
<script src="../js/ajax.js" type="text/javascript"></script>

      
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
<?php
 }	 
?> 




