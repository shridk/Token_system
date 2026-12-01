<?php include("../model/Model.php"); ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" />

</script>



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
	
   
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Upload File</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
   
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
                                                <form name="frm_logout" id="frm_logout" method="post" action="../../index.php">
								<table><tr><td width="950" valign="top">
                                <h1 class="art-logo-name"><a href="./index.html">Dahotre &amp; Dahotre</a></h1>
                                <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
												
						        </td>
							<td width="200" style="text-align:left" valign="bottom">
							<font face="Times New Roman, Times, serif" size="+1" color="#E87640">
							</font> 
						 </td></tr></table>
						 </form>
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


                          <div class="cleared"></div>
                        </div>
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
                                <div class="art-postmetadataheader">
                                        
                                                                            </div>
                                <div class="art-postcontent">
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Upload File</title>





<table width="750" border="1">
<?php
//////////////////////////////////////////////////////file upload code/////////////////////////////////////////////////////////////////




////////////////////////////// New Code////////////////////////////////////////////////////////////////////////
$code=$_POST['code'];
$next_path=$_POST['next_path'];
$module=$_POST['module'];

$attachment_log = "Add";
$attachment_log_duplicate = "Already Exists";


//$base_path = '../../AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].$next_path;
$base_path = 'D:/AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].$next_path;
//$base_path_duplicate = '../../AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].$next_path;
/////////////////  for creating datewise attachments path //////////////////////////


//////////////// End of datewise path creation////////////////////////////////////

upload_to_customer_folder($code, $next_path, $base_path, $attachment_log, $module);
//upload_to_customer_folder($code, $next_path, $base_path_duplicate, $attachment_log_duplicate, $module);
//////////////////////////////// New Code ///////////////////////////////////////////////////////////////////


function upload_to_customer_folder($code, $next_path, $base_path, $attachment_log, $module)
{
	if($module == 'TASK')
	{
	        $client_code = $_POST['client_code'];
			$financial_year = $_POST['financial_year'];
			$form_name = $_POST['form_name'];
			
			$res_customer = mysql_fetch_assoc(mysql_query("select cust_code,cust_name from customer_master where cust_code='$client_code'"));
			
			$folder_customer_name = $res_customer['cust_name'];
			$sq_cust_group = mysql_query("select group_no from cust_group where cust_no='$res_customer[cust_code]'");
			if (mysql_num_rows($sq_cust_group)>0)
			{
					$res_cust_group=mysql_fetch_assoc($sq_cust_group);
					$res_group = mysql_fetch_assoc(mysql_query("select * from group_info where group_no='$res_cust_group[group_no]'"));
					$folder_group_name = $res_group['group_name'];
			}
			else
			{
					$folder_group_name = 'NOT IN ANY GROUP';
			}
			
			if ($folder_customer_name=='' || $financial_year=='' || $form_name=='')
			{	echo "ERROR !!!";	}
			else
			{		
					//$base_path = 'E:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';
					if (chdir($base_path))
					{
						chdir($folder_group_name);
						@mkdir($folder_customer_name);
						chdir($folder_customer_name);
						@mkdir($financial_year);
						chdir($financial_year);	
						@mkdir($form_name);
						chdir($form_name);	
						$path =getcwd();//."\\";
			
					}
					else
					{ 	}
					
					$total_path = $path."\\";
					
					//code to replace \ with /
					for ($counter=0;$counter<strlen($total_path);$counter++)
					{
							if($total_path[$counter]=='\\')
							{	$total_path[$counter]='/';	}
							else
							{}				
					}
			  echo"<tr><th>File Stored Successfully in:</th></tr>";
			  //////////////////////////New Code For Multiple file upload////////////////
			  
			  for ($i = 0; $i < count($_FILES['file']['name']); $i++) {
			  if ($_FILES["file"]["error"][$i] > 0)
				{
				echo "<tr><th>FILE UPLOAD ERROR !!!</th></tr>";
			
				}
			  else
				{
				
				$fullpath=$total_path;
				//print_r ($_FILES["file"]["name"]);
				if (file_exists($fullpath . $_FILES["file"]["name"][$i]))
				  {
				  echo "<tr><th>".$_FILES["file"]["name"][$i] . " already exists.</th></tr> ";
				  }
				 else
				  {
				  $fullpath=$total_path;
				  $ext = substr(strrchr($_FILES['file']['name'][$i], "."), 1); 
			
			   //$fPath = md5(rand() * time()) . ".$ext";
				 
				  $result = copy($_FILES['file']['tmp_name'][$i], $fullpath . $_FILES['file']['name'][$i]);
				 if (strlen($ext) > 0)
				 {
				 	echo "<tr><td> " . $fullpath . $_FILES["file"]["name"][$i]."</td></tr>";
			
				 }
				  ////////// code to add data in log file ////////////////////
				 
				  //////////////////////////////////////////////////////////
			   }
			  }
			 }	
	       }
	}
	else if($module == 'CLIENT')
	{
	           				$client_code = $_POST['client_code'];
							$res_customer = mysql_fetch_assoc(mysql_query("select cust_code,cust_name from customer_master where cust_code='$client_code'"));
							
							$folder_customer_name = $res_customer['cust_name'];
							$sq_cust_group = mysql_query("select group_no from cust_group where cust_no='$res_customer[cust_code]'");
							if (mysql_num_rows($sq_cust_group)>0)
							{
									$res_cust_group=mysql_fetch_assoc($sq_cust_group);
									$res_group = mysql_fetch_assoc(mysql_query("select * from group_info where group_no='$res_cust_group[group_no]'"));
									$folder_group_name = $res_group['group_name'];
							}
							else
							{
									$folder_group_name = 'NOT IN ANY GROUP';
							}
							
							if ($folder_customer_name=='')
							{	echo "ERROR !!!";	}
							else
							{		
									//$base_path = 'E:\AadiSoftFileStore\\'.$_SESSION['attachment_folder_name'].'\\';
						//	$base_path = 'C:\AadiSoftFileStore/'.$_SESSION['attachment_folder_name'].'/';
							
									if (chdir($base_path))
									{
										chdir($folder_group_name);
										@mkdir($folder_customer_name);
										chdir($folder_customer_name);
										@mkdir('BASIC');
										chdir('BASIC');	
										$path =getcwd();//."\\";
							
									}
									else
									{ 	}
									
									$total_path = $path."\\";
		
		//code to replace \ with /
								for ($counter=0;$counter<strlen($total_path);$counter++)
								{
										if($total_path[$counter]=='\\')
										{	$total_path[$counter]='/';	}
										else
										{}				
								}
						
						 
						
						
						 echo"<tr><th>File Stored Successfully in:</th></tr>";
						  //////////////////////////New Code For Multiple file upload////////////////
						  
						  for ($i = 0; $i < count($_FILES['file']['name']); $i++) {
						  if ($_FILES["file"]["error"][$i] > 0)
							{
						echo "<tr><th>FILE UPLOAD ERROR !!!</th></tr>";
					
						}
					  else
						{
						
						
						$fullpath=$total_path;
						//print_r ($_FILES["file"]["name"]);
						if (file_exists($fullpath . $_FILES["file"]["name"][$i]))
						  {
						  echo "<tr><th>".$_FILES["file"]["name"][$i] . " already exists.</th></tr> ";
						  }
						 else
						  {
						  $fullpath=$total_path;
						  $ext = substr(strrchr($_FILES['file']['name'][$i], "."), 1); 
					
					   //$fPath = md5(rand() * time()) . ".$ext";
					  
						  $result = copy($_FILES['file']['tmp_name'][$i], $fullpath . $_FILES['file']['name'][$i]);
					
						 if (strlen($ext) > 0)
						 {
						 echo "<tr><td> " . $fullpath . $_FILES["file"]["name"][$i]."</td></tr>";
					
						 }
					   }
					  }
					 }	
					}

	
	}
	else
	{
					if (chdir($base_path))
					{
						@mkdir($code);
						chdir($code);	
						$path =getcwd();//."\\";
					}
					else
					{ 	}
					
					$total_path = $path."\\";
			
					//code to replace \ with /
					for ($counter=0;$counter<strlen($total_path);$counter++)
					{
							if($total_path[$counter]=='\\')
							{	$total_path[$counter]='/';	}
							else
							{}				
					}
			echo "<tr><th>File Stored Successfully in:</th></tr>";
			  //if ($_FILES["file"]["error"] > 0)
			  for ($i = 0; $i < count($_FILES['file']['name']); $i++)
			  {
			  if ($_FILES["file"]["error"][$i] > 0)
				{
				echo "<tr><th>FILE UPLOAD ERROR !!!</th></tr>";
			
				}
			  else
				{
				$fullpath=$total_path;
				if (file_exists($fullpath . $_FILES["file"]["name"][$i]))
				  {
				  echo "<tr><th>".$_FILES["file"]["name"][$i] . " already exists.</th></tr> ";
				  }
				else
				  {
				  //move_uploaded_file($_FILES["file"]["tmp_name"][$i], $fullpath . $_FILES["file"]["name"][$i]);	
				  
				  copy($_FILES["file"]["tmp_name"][$i], $fullpath . $_FILES["file"]["name"][$i]);
				  echo "<tr><td> " . $fullpath . $_FILES["file"]["name"][$i]."</td></tr>";
				  
				  ////////// code to add data in log file ////////////////////
				  
				  
				  //////////////////////////////////////////////////////////
				  }
				}
			   }
			
			
	}
}


///////////////////////code to show exhisting files//////////////////////////
////////////to mantain data in POST array and to send back to original form link///////////////
echo '<form method="post" action="../view/'.$_POST['txt_page_link'].'"/>';	
$keys_of_post = array_keys($_POST);
$values_of_post = array_values($_POST);

for ($i=0;$i<sizeof($keys_of_post);$i++)
	{
		echo '<input type="text" name="'.$keys_of_post[$i].'" id="'.$keys_of_post[$i].'" value ="'.$values_of_post[$i].'" style="display:none" />';
	}
	echo '<tr><td><center><input type="submit" value="BACK"></center></td></tr>';
	echo '</form>';
	
	
//////////////////////////////////////////////////////file upload code/////////////////////////////////////////////////////////////////	
?>
</table>



<br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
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
                               

<p>Copyright ? 2011-12. Dahotre & Dahotre</p>
                                                            </div>
                    <div class="cleared"></div>
                </div>
            </div>
    		<div class="cleared"></div>
        </div>
    </div>
    <div class="cleared"></div>
     <p class="art-page-footer">Copyright ? 2011-12. All Rights Reserved. Designed & Maintained By<a href="http://www.adikul.com/" target="_blank"> Aaditya Software Solutions</a></p>
    <div class="cleared"></div>
</div>
</div>

</body>
</html>
