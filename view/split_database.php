<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Split Database</title>



    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

  <script type="text/javascript" src="../js/jquery_auto.js"></script> 
	<script type='text/javascript' src='../js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="../js/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#cmb_client_code1").autocomplete("get_list.php", {
		width: 260,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#cmb_client_code1").result(function(event, data, formatted) {
		$("#cmb_client_code").val(data[1]);
	});
});

function button_enable(form)
{
var objA1 = document.getElementById('btn_create_memo');
var a = document.getElementById('txt_memo_code').value;
var b = document.getElementById('cmb_issued_to').value;
var c = document.getElementById('txt_content_1').value;
var d = document.getElementById('cmb_client_code').value;

if(a!='' && b!='Select' && c!='' && d!='')
{
  objA1.disabled = true;
  bt_create_task.style.display ='block' ;
}


}

function alert_function()
{
	var db = document.getElementById('cmb_database_to_split').value;
	var btn = document.getElementById('btn_split');
	
	if(db!='select')
	{	
	    $temp = confirm("Do you want split database: "+db);
		if($temp == true)
		{
			document.getElementById("frm_split_ui").submit();
			 btn.disabled = true;  
			return false;
			
		}
		else
		{
			return false;
		}
	  
	}
	else
	{
		alert("Please select database to split");
		return false;
	}
}


</script>
  <!--  <script type="text/javascript" src="../script.js"></script> -->
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
   <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />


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
                       <!-- <div class="art-layout-cell art-sidebar1"> -->
<!--<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">
                    <div class="art-box-body art-vmenublockcontent-body">
               
                
                                		<div class="cleared"></div>
                    </div>
                </div>
		<div class="cleared"></div>
    </div>
</div>
 -->
                          <!--<div class="cleared"></div>
                        </div> -->
                        <div class="art-layout-cell art-content">
<div class="art-box art-post">
    <div class="art-box-body art-post-body">
<div class="art-post-inner art-article">
                                <div class="art-postmetadataheader">
                                        <h2 class="art-postheader"><center>Split Database</center>
                                </h2>
                                                                            </div>
                                <div class="art-postcontent">
								
<br /><br /><center><form name="frm_split_ui" id="frm_split_ui" method="post" action="split_files.php" onsubmit="alert_function();" >
<table border="1" align="center" width="700px">

<tr><td><b>Select Database to Split :</td>
<td><select name="cmb_database_to_split" id="cmb_database_to_split">
<option value="select" selected="selected">Select</option>
<?php
$arr = array();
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
else if(file_exists("view/split_database_new.php")) 
{

}
else if(file_exists("view/script_for_split_documents.php")) 
{

}
else if(file_exists("view/delete_folder_for_petty_cash.php")) 
{

}
else
{
  echo "Failed to open XML";
  exit(0);
}


foreach($xml->children() as $child)
{   
   array_push($arr, $child->getName());
}

$len = sizeof($arr);

/*for($i=0;$i<$len;$i++)
{
  echo "<option value='$arr[$i]'>$arr[$i]</option>";
}*/

echo "<option value='$_SESSION[company_name]'>$_SESSION[company_name]</option>";
 ?>
</select>
</td>
</tr>
<tr><td colspan="2"><center><input type="button" name="btn_split" id="btn_split" value="Split" onclick="alert_function();"  /></center></td></tr> <!--onclick="alert_function();" -->
</table>

</form>
<br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
<script type="text/javascript" src="../js/ajax.js"></script>
<!--<script type="text/javascript" src="../jquery.js"></script> -->
<!--<script type="text/javascript" src="../js/jquery-1.4.js"></script> -->

</center>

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