<?php include("model/Model_forms.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Update Client Token</title>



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
<script>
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
                                        <h2 class="art-postheader"><center>Forms</center>
										                                        </h2>
										  </div>
                                <div class="art-postcontent">
								
								
	<?php 
	
	if($_POST['txt_dept']=='SHOP ACT')
	{ ?>							
	<table width="750"><tr height="40"><td colspan="4"><b><center>SHOP ACT</center></b></td></tr>
	<tr height="40"><td>Shop Act Registration</td><td><a href="forms/shop_act_registration.php"><b>Add Shop Act Registration</b></a></td><td><a href="forms/shop_act_registration_select.php"><b>Update Shop Act Registration</b></a></td></tr>
	<tr height="40"><td>Shop Act Renewal</td><td><a href="forms/shop_act_renewal.php"><b>Add Shop Act Renewal</b></a></td><td><a href="forms/shop_act_renewal_select_for_update.php"><b>Update Shop Act Renewal</b></a></td></tr>
	<tr height="40"><td>Shop Act Cancellation</td><td><a href="forms/shop_act_cancellation.php"><b>Add Shop Act Cancellation</b></a></td><td><a href="forms/shop_act_cancellation_for_update.php"><b>Update Shop Act Cancellation</b></a></td></tr>
	
	</table>
	   <?php
	}
	else if($_POST['txt_dept']=='TAXATION DEPT REG TOKEN') {?>
	<table width="750"><tr height="40"><td colspan="4"><b><center>TAXATION DEPT REG TOKEN</center></b></td></tr>
	<tr height="40"><td>TAX PAYMENT</td><td><a href="forms/tax_payment_add.php"><b>Add Tax Payment</b></a></td><td><a href="forms/tax_payment._select_for_update.php"><b>Update Tax Payment</b></a></td></tr>
	</table>
	
	<?php
	}
	else if($_POST['txt_dept']=='INCOME TAX') {?>
	<table width="750"><tr height="40"><td colspan="4"><b><center>INCOME TAX</center></b></td></tr>
	<tr height="40"><td>RECTI U/S 154 OF INCOME TAX</td><td><a href="forms/rectification_of_income_tax.php"><b>Add RECTI U/S 154 OF INCOME TAX</b></a></td><td><a href="forms/rectification_of_income_tax_for_update.php"><b>Update RECTI U/S 154 OF INCOME TAX</b></a></td></tr>
		
		<!--<tr height="40"><td><a href="forms/income_tax_return_dashboard.php">INCOME TAX RETURNS</a></td><td><a href="forms/income_tax_return.php"><b>Add INCOME TAX RETURNS</b></a></td><td><a href="forms/update_income_tax_return_select.php"><b>Update INCOME TAX RETURNS</b></a></td></tr> -->

	<tr height="40"><td><a href="#">INCOME TAX ASSESSMENT</a></td><td><a href="forms/add_income_tax_assessment.php"><b>Add INCOME TAX ASSESSMENT</b></a></td><td><a href="forms/select_income_tax_assessment_for_update.php"><b>Update INCOME TAX ASSESSMENT</b></a></td></tr>	

	</table>
	
	<?php
	}
	else if($_POST['txt_dept']=='VAT') {?>
	<table width="750"><tr height="40"><td colspan="4"><b><center>VAT</center></b></td></tr>
	<tr height="40"><td>VAT & CST REGISTRATION</td><td><a href="forms/add_vat_cst_registration.php"><b>Add VAT & CST REGISTRATION</b></a></td><td><a href="forms/vat_cst_registration_select.php"><b>Update VAT & CST REGISTRATION</b></a></td></tr>
	
	<tr height="40"><td>VAT & CST ADDRESS CHANGE</td><td><a href="forms/add_vat_cst_address_change.php"><b>Add VAT & CST ADDRESS CHANGE</b></a></td><td><a href="forms/vat_cst_address_change_select.php"><b>Update VAT & CST ADDRESS CHANGE</b></a></td></tr>
	
	<tr height="40"><td>VAT & CST CANCELLATION</td><td><a href="forms/add_vat_cst_cancellation.php"><b>Add VAT & CST CANCELLATION</b></a></td><td><a href="forms/vat_cst_cancellation_select.php"><b>Update VAT & CST CANCELLATION</b></a></td></tr>
	
	<tr height="40"><td>VAT  & CST CLEARENCE CERTIFICATE</td><td><a href="forms/add_vat_cst_clearence_certificate.php"><b>Add VAT  & CST CLEARENCE CERTIFICATE</b></a></td><td><a href="forms/vat_cst_clearence_certificate_select.php"><b>Update VAT  & CST CLEARENCE CERTIFICATE</b></a></td></tr>
	
	<tr height="40"><td>VAT ASSESSMENT</td><td><a href="forms/add_vat_assessment.php"><b>Add VAT ASSESSMENT</b></a></td><td><a href="forms/vat_assessment_select.php"><b>Update VAT ASSESSMENT</b></a></td></tr>
		
	<tr height="40"><td>C FORM</td><td><a href="forms/add_c_form_register.php"><b>Add C FORM</b></a></td><td><a href="forms/c_form_register_select.php"><b>Update C FORM</b></a></td></tr>	
	
	<tr height="40"><td>LUXURY TAX REGISTRATION</td><td><a href="forms/add_luxury_tax_registration.php"><b>Add LUXURY TAX REGISTRATION</b></a></td><td><a href="forms/luxury_tax_registration_select.php"><b>Update LUXURY TAX REGISTRATION</b></a></td></tr>
	
	<tr height="40"><td>CHITFUND REGISTRATION</td><td><a href="forms/add_chitfund_registration.php"><b>Add CHITFUND REGISTRATION</b></a></td><td><a href="forms/chitfund_registration_select.php"><b>Update CHITFUND REGISTRATION</b></a></td></tr>
	
	</table>
	
	<?php
	}
	
	else if($_POST['txt_dept']=='SERVICE TAX') {?>
	<table width="750"><tr height="40"><td colspan="4"><b><center>SERVICE TAX</center></b></td></tr>
	
	
	<tr height="40"><td><a href="forms/service_tax_registration_dashbaord.php">SERVICE TAX REGISTRATION</a></td><td><a href="forms/service_tax_reg.php"><b>Add SERVICE TAX REGISTRATION</b></a></td><td><a href="forms/update_service_tax_reg_select.php"><b>Update SERVICE TAX REGISTRATION</b></a></td></tr>
	
	<tr height="40"><td><a href="forms/service_tax_cancellation_dashboard.php">SERVICE TAX CANCELLATION</a></td><td><a href="forms/service_tax_cancellation.php"><b>Add SERVICE TAX CANCELLATION</b></a></td><td><a href="forms/update_service_tax_cancellation_select.php"><b>Update SERVICE TAX CANCELLATION</b></a></td></tr>
		
		<tr height="40"><td>SERVICE TAX RETURNS</td><td><a href="forms/add_service_tax_return.php"><b>Add SERVICE TAX RETURNS</b></a></td><td><a href="forms/service_tax_return_select.php"><b>Update SERVICE TAX RETURNS</b></a></td></tr>
		
	</table>
	
	<?php
	}
	else if($_POST['txt_dept']=='PROFESSION TAX') {?>
	<table width="750"><tr height="40"><td colspan="4"><b><center>PROFESSION TAX</center></b></td></tr>
	<tr height="40"><td>PROFESSION TAX REGISTRATION</td><td><a href="forms/add_profession_tax_registration.php"><b>Add PROFESSION TAX REGISTRATION</b></a></td><td><a href="forms/profession_tax_registration_select.php"><b>Update PROFESSION TAX REGISTRATION</b></a></td></tr>
	
	<tr height="40"><td>PROFESSION TAX ASSESSMENT</td><td><a href="forms/add_profession_tax_assessment.php"><b>Add PROFESSION TAX ASSESSMENT</b></a></td><td><a href="forms/profession_tax_assessment_select.php"><b>Update PROFESSION TAX ASSESSMENT</b></a></td></tr>
	
	<tr height="40"><td>PRFOESSION TAX CANCELLATION</td><td><a href="forms/add_profession_tax_cancellation.php"><b>Add PRFOESSION TAX CANCELLATION</b></a></td><td><a href="forms/profession_tax_cancellation_select.php"><b>Update PRFOESSION TAX CANCELLATION</b></a></td></tr>
	
	
	
		</table>
	
	
	<?php
	}
	else if($_POST['txt_dept']=='PARTNERSHIP AND  DEED') {?>
	<table width="750"><tr height="40"><td colspan="4"><b><center>PARTNERSHIP AND  DEED</center></b></td></tr>
	<tr height="40"><td>PARTNERSHIP REGISTRATION</td><td><a href="forms/PartnershipRegistration.php"><b>Add PARTNERSHIP REGISTRATION</b></a></td><td><a href="forms/partnership_reg_select.php"><b>Update PARTNERSHIP REGISTRATION</b></a></td></tr>
	
	<tr height="40"><td>PARTNERSHIP AMMENDMENTS</td><td><a href="forms/add_ammendment.php"><b>Add PARTNERSHIP AMMENDMENTS</b></a></td><td><a href="forms/amendment_select.php"><b>Update PARTNERSHIP AMMENDMENTS</b></a></td></tr>
	
	<tr height="40"><td>PARTNERSHIP DISSOLUTION</td><td><a href="forms/add_dissolution.php"><b>Add PARTNERSHIP DISSOLUTION</b></a></td><td><a href="forms/dissolution_select.php"><b>Update PARTNERSHIP DISSOLUTION</b></a></td></tr>
	
	<tr height="40"><td><a href="forms/gift_deed_dashboard.php">GIFT DEED</a></td><td><a href="forms/gift_deed.php"><b>Add GIFT DEED</b></a></td><td><a href="forms/update_gift_deed_select.php"><b>Update GIFT DEED</b></a></td></tr>
	
	<tr height="40"><td><a href="forms/will_dashboard.php">WILL</a></td><td><a href="forms/will_form.php"><b>Add WILL</b></a></td><td><a href="forms/update_will_select.php"><b>Update WILL</b></a></td></tr>
	
		</table>
		
		<?php
	}
	else if($_POST['txt_dept']=='ROC') {?>
	<table width="750"><tr height="40"><td colspan="4"><b><center>ROC</center></b></td></tr>
	<tr height="40"><td>Various Forms to be used</td><td><a href="forms/add_private_company_various_form_to_be_used.php"><b>Add Various Forms to be used</b></a></td><td><a href="forms/private_cmpy_various_form_used_select.php"><b>Update Various Forms to be used</b></a></td></tr>
	
	<tr height="40"><td>PVT LTD COMPANY REG</td><td><a href="forms/add_private_company_registration.php"><b>Add PVT LTD COMPANY REG</b></a></td><td><a href="forms/private_company_registration_select.php"><b>Update PVT LTD COMPANY REG</b></a></td></tr>
	
	<tr height="40"><td>DIGITAL SIGNATURE</td><td><a href="forms/add_digital_signature.php"><b>Add DIGITAL SIGNATURE</b></a></td><td><a href="forms/digital_signature_select.php"><b>Update DIGITAL SIGNATURE</b></a></td></tr>
	
		</table>
		
		<?php
	}
	else if($_POST['txt_dept']=='PAN/TAN') {?>
	<table width="750"><tr height="40"><td colspan="4"><b><center>PAN/TAN</center></b></td></tr>
	<tr height="40"><td>PAN REGISTRATION</td><td><a href="forms/add_pan_register.php"><b>Add PAN REGISTRATION</b></a></td><td><a href="forms/pan_register_select.php"><b>Update PAN REGISTRATION</b></a></td></tr>
	
	<tr height="40"><td>TAN REGISTRATION</td><td><a href="forms/add_tan_register.php"><b>Add TAN REGISTRATION</b></a></td><td><a href="forms/tan_register_select.php"><b>Update TAN REGISTRATION</b></a></td></tr>
	
	<tr height="40"><td>PAN DUPLICATION/REPRINT</td><td><a href="forms/add_pan_duplicate_reprint.php"><b>Add PAN DUPLICATION/REPRINT</b></a></td><td><a href="forms/pan_duplicate_reprint_select.php"><b>Update PAN DUPLICATION/REPRINT</b></a></td></tr>
	
		</table>
	
	<?php
	}
	
	else if($_POST['txt_dept']=='ACC. DEPT REGISTER TOKEN') {?>
	<table width="750"><tr height="20"><td colspan="4"><b><center>ACC. DEPT REGISTER TOKEN</center></b></td></tr>
	<tr height="40"><td>TENTATIVE BALANCE SHEET</td><td><a href="forms/add_tantative_project_balance_sheet.php"><b>Add TENTATIVE BALANCE SHEET</b></a></td><td><a href="forms/tantative_project_balance_select.php"><b>Update TENTATIVE BALANCE SHEET</b></a></td></tr>		
	</table>
	
	
	<?php
	}
	else if($_POST['txt_dept']=='OTHER') {?>
	<table width="750"><tr height="40"><td colspan="4"><b><center>OTHER</center></b></td></tr>
	<tr height="40"><td>SSI REGISTRATION</td><td><a href="forms/add_ssi_registration.php"><b>Add SSI REGISTRATION</b></a></td><td><a href="forms/ssi_registration_select.php"><b>Update SSI REGISTRATION</b></a></td></tr>
	
	<tr height="40"><td>SSI CANCELLATION</td><td><a href="forms/add_ssi_cancellation.php"><b>Add SSI CANCELLATION</b></a></td><td><a href="forms/ssi_cancellation_select.php"><b>Update SSI CANCELLATION</b></a></td></tr>
	
	<tr height="40"><td>EXCISE REGISTRATION</td><td><a href="forms/add_excise_registration.php"><b>Add EXCISE REGISTRATION</b></a></td><td><a href="forms/excise_registration_select.php"><b>Update EXCISE REGISTRATION</b></a></td></tr>
	
	<tr height="40"><td><a href="forms/import_export_code_registration_dashboard.php">IMPORT AND EXPORT CODE REG</a></td><td><a href="forms/import_export_code_registration.php"><b>Add IMPORT AND EXPORT CODE REG</b></a></td><td><a href="forms/update_import_export_code_registration_select.php"><b>Update IMPORT AND EXPORT CODE REG</b></a></td></tr>
		
	
	<tr height="40"><td>PROJECT REPORT</td><td><a href="forms/add_project_report.php"><b>Add PROJECT REPORT</b></a></td><td><a href="forms/project_report_select.php"><b>Update PROJECT REPORT</b></a></td></tr>
	
		</table>
		
		
	<?php
	}
	
	else if($_POST['txt_dept']=='E-TDS') {?>
	<table width="750"><tr height="40"><td colspan="4"><b><center>E-TDS</center></b></td></tr>
	<tr height="40"><td><a href="forms/etds_dashboard.php">E-TDS REURNS /Filling</a></td><td><a href="forms/e_tds_filing.php"><b>Add E-TDS REURNS /Filling</b></a></td><td><a href="forms/update_e_tds_filing_select.php"><b>Update E-TDS REURNS /Filling</b></a></td></tr>
		
	</table>
	
	<?php
	}
	?>
 <tr><td><center><a href="forms.php"><input type="button" name="btn_back" id="btn_back" value="Back" /></a></center></td></tr>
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
