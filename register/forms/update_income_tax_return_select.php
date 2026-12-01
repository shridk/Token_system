<?php include("../model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script type="text/javascript">
function btnenable()
			{
			
            
		    var a= document.getElementById("txt_itr_no").value;
            
			
			if(a=='select')
			{
		alert("Select ITR No");
			return false
			}
			}
</script>
<script type="text/javascript" src="../js/jquery.min.js"></script> 
<script type="text/javascript">  
          $(function(){
		  
                $('#cmb_itr_category').change(function(){
				//alert("+");
                 //   console.log($(this));
				 //alert($(this).val());
                    $.get( "itr_category_combo.php" , { option : $(this).val() } , function ( data ) {
					
                        $ ( '#txt_itr_no' ) . html ( data ) ;
					//	alert("+++");						
						
                    } ) ;
                });
            });
		</script>

    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update INCOME TAX RETURN</title>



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
	<ul class="art-hmenu">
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
                                        <h2 class="art-postheader">
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">
							
<form name="frm_update_income_tax_return" action="update_income_tax_return.php" method="post" id="frm_update_income_tax_return">

<table width="750">
<tr><td colspan="4"><h2><center>Update INCOME TAX RETURN</center></h2></td></tr>
<!--<select name="cmb_itr_category" id="cmb_itr_category">
<option value="select">Select</option>
<option value="itr_salary">ITR SALARY</option>
<option value="itr_business">ITR BUSINESS</option>
<option value="itr_co_operative">ITR CO-OPERATIVE</option>
<option value="itr_company">ITR COMPANY</option>
<option value="itr_trust">ITR TRUST</option>
<option value="itr_notices">ITR NOTICES</option>
<option value="itr_tax_audit">ITR TAX AUDIT</option>
</select>
</td> -->

<?php
print_r($_POST);
		
if(isset($_POST['txt_origin']))
{
		if ($_POST['txt_origin']=='client_token')
		{
		$itr_category = $_POST['txt_form_name'];
		$sq_table_name = mysql_query("select table_name from tasks where task_name='$itr_category'");
		$row_table_name = mysql_fetch_assoc($sq_table_name);	
		$itr_table_name = $row_table_name['table_name'];
		?>
		<tr><td><label><b> Select ITR Category:</b></label></td><td>
        <select name="cmb_itr_category" id="cmb_itr_category">
		<?php  
		
		echo "<option value='".$_POST['txt_form_name']."' selected='selected'>".$itr_category."</option>";
		?>
		<td><label><b> Select ITR Number:</b></label></td><td>

		<select name="txt_itr_no" id="txt_itr_no">
		<?php  
		echo "<option value='".$_POST['txt_id']."' selected='selected'>".$_POST['txt_id']."</option>";
		?>
		</select></td>
		<!--
		
		<input type="text" name="form_name" id="form_name" value="<?php echo $_POST['client_code']; ?>" style="display:none" />
		
		<input type="text" name="client_code" id="client_code" value="<?php echo $_POST['client_code']; ?>" style="display:none"/>
		
			
		<input type="text" name="txt_form_name" id="txt_form_name" value="<?php echo $_POST['txt_form_name']; ?>" style="display:none" /> -->
      
	  <input type="text" name="token_no" id="token_no" value="<?php echo $_POST['token_no']; ?>" style="display:none"/>
	    <input type="text" name="txt_itr_table_name" id="txt_itr_table_name" value="<?php echo $itr_table_name; ?>" style="display:none" />
		<input type="text" name="txt_origin" id="txt_origin" value="<?php echo $_POST['txt_origin']; ?>" style="display:none" />
		
		<input type="text" name="txt_id" id="txt_id" value="<?php echo $_POST['txt_id']; ?>" style="display:none" />
		
		<?php
		}
}		
else
{
		?>
		<input type="text" name="txt_origin" id="txt_origin" value="direct_update_forms" style="display:none"/>
		<td><label><b> Select ITR Category:</b></label></td><td>
		<select name="cmb_itr_category" id="cmb_itr_category">
		<?php echo "<option value='".$_POST['cmb_itr_category']."' selected='selected'>".$_POST['cmb_itr_category']."</option>"; ?>
		<!--option value="select">Select</option>
		<option value="itr_salary">ITR SALARY</option>
		<option value="itr_business">ITR BUSINESS</option>
		<option value="itr_co_operative">ITR CO-OPERATIVE</option>
		<option value="itr_company">ITR COMPANY</option>
		<option value="itr_trust">ITR TRUST</option>
		<option value="itr_notices">ITR NOTICES</option>
		<option value="itr_tax_audit">ITR TAX AUDIT</option-->
		</select></td>

		<input type="text" name="txt_origin" id="txt_origin" value="direct_update_forms" style="display:none"/>
		<td><label><b> Select ITR Number:</b></label></td><td>

		<select name="txt_itr_no" id="txt_itr_no">		
		<?php echo "<option value='".$_POST['txt_id']."' selected='selected'>".$_POST['txt_id']."</option>"; ?>
		<!--option value="select">--Select--</option-->
		</td></select>
		<?php
}
?>
</tr>
</table>

<center><input type="submit" name="btn_next" id="btn_next" value="Next" /><input type="reset" name="btn_reset" value="Cancel" /></center>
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
