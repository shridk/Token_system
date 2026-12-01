<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
function btnenable()
			{
			
            
		    var a= document.getElementById("txt_etf_no").value;
            
			
			if(a=='select')
			{
		alert("Select ETF No");
			return false
			}
			}
</script>


    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>E-TDS Filing</title>



    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
    <!--[if IE 6]><link rel="stylesheet" href="style.ie6.css" type="text/css" media="screen" /><![endif]-->
    <!--[if IE 7]><link rel="stylesheet" href="style.ie7.css" type="text/css" media="screen" /><![endif]-->

    <script type="text/javascript" src="../../jquery.js"></script>
    <script type="text/javascript" src="../../script.js"></script>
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
				 include('read_xml_roles_forms.php');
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
								<form action="update_e_tds_filing.php" method="post" name="update_e_tds_filing" onsubmit="return btnenable()">
<table width="750">
<tr><td colspan="4"><h2 class="art-postheader"><center>E-TDS Filing</center></h2></td></tr>
<tr><td colspan="4" width="250"><label><b><center>Select ETF Number:</b></label>
<!--<option value='select'>Select</option>
--><?php
/*$sql= "select * from e_tds_filing";
$result = mysql_query($sql);
while($row = mysql_fetch_array($result)) {
echo "<option value='$row[etf_no]'>$row[etf_no]- $row[name_of_the_firm]</option>";
}
*/
?>
<?php
if(isset($_POST['txt_origin']))
{
		if ($_POST['txt_origin']=='client_token')
		{
		?>
         <select name="cmb_etf_no" id="cmb_etf_no">
		<?php  
		echo "<option value='".$_POST['txt_id']."' selected='selected'>".$_POST['txt_id']."</option>";
		?>
   </select>
        <input type="text" name="token_no" id="token_no" value="<?php echo $_POST['token_no']; ?>" style="display:none"/>
		
		<input type="text" name="client_code" id="client_code" value="<?php echo $_POST['client_code']; ?>" style="display:none" />
		
		<input type="text" name="year" id="year" value="<?php echo $_POST['year']; ?>" style="display:none"/>
		
		<input type="text" name="txt_origin" id="txt_origin" value="<?php echo $_POST['txt_origin']; ?>" style="display:none" />
		
		<input type="text" name="txt_form_name" id="txt_form_name" value="<?php echo $_POST['txt_form_name']; ?>" style="display:none" />
		
				
	  <?php
		}
   }		
   else
      {
		?>
       <input type="text" name="txt_origin" id="txt_origin" value="direct_update_forms" style="display:none"/>
       <select name="cmb_etf_no" id="cmb_etf_no">
		<?php
			/*$sq = mysql_query("select * from e_tds_filing order by etf_no");
			while($r = mysql_fetch_assoc($sq))
			{
				 echo "<option value='$r[etf_no]'>$r[etf_no]</option>";
			}*/
			echo "<option value='".$_POST['txt_id']."' selected='selected'>".$_POST['txt_id']."</option>";
		?>
		</select>
		<?php
}
?>
<input type="submit" name="btn_next" id="btn_next" value="Next" /></center>
</td></tr>
</table>

<!--<tr><td colspan="5"><center><input type="submit" name="btn_next" id="btn_next" value="Next" /><input type="reset" name="btn_reset" value="Cancel" /></center></td></tr>-->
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
