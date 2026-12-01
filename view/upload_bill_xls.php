<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>


 
          <script type="text/javascript">
	function validate_company()
	{
	  var company_name = document.getElementById('cmb_company').value;
	  if(company_name=='')
		{
	 		alert("Please select Company Name");	
	 		return false;
		}
		else
		{
		   document.getElementById("btn_save").disabled = true;
		}
	}
	</script>
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Print PDF Bill</title>


 <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap-responsive.min.css" rel="stylesheet">
   <!-- <link href="../assets/css/custom.css" rel="stylesheet"> -->
    
    <link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
    
	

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
				 //action="../controller/sendmail/sendmail.php"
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
<div class="art-post-inner  art-article">
  <div class="art-postcontent">



<?php

setlocale(LC_ALL, 'ja_JP.UTF8');
$file_name = $_POST['upload_file'];

$file = fopen("../upload_bills/".$file_name,"r");
$count = 0;
$var = 0;
$var1 = 0;
$increvar = 0;
$address1 = '';
$address2 = '';
$address3 = '';
$counter = 0;


mysql_query("SET NAMES sjis");

while(!feof($file))
  {
     $filedata = fgetcsv($file);
	 //echo "in while";
	 
	 
	 	//  echo "if 1";
		if($count == 0)
		{
		       $cust_name = $filedata[0];
		
			   //$bill_no = $filedata[1];
                           $bill_no = $filedata[2];
			  // echo $filedata[2];
			   //$filedata[2] = str_replace("/", "-", $filedata[2]);
                            $filedata[3] = str_replace("/", "-", $filedata[3]);
			 //  echo $filedata[2];;
			   //$bill_date = date('d-m-Y', strtotime($filedata[2]));
                           $bill_date = date('d-m-Y', strtotime($filedata[3]));
		}
		
                 //if ($filedata[0]=='' && $filedata[1]=='' && $filedata[2]=='' && $filedata[3]=='' && $filedata[4]=='' )
                 //{
                   //$count++;
                 //  continue 0;
                 //}
		
		 if($count > 0 && $filedata[0]!='' &&  $var1 == 0)
		 {
		       if($increvar == 0)
			   {
			     $address1 = $filedata[0];
				 $increvar = $increvar + 1;
			   }
			   else if($increvar == 1)
			   {
			     $address2 = $filedata[0];
				 $increvar = $increvar + 1;
			   }
			   else if($increvar == 2)
			   {
			     $address3 = $filedata[0];
				 $increvar = $increvar + 1;
			   }
		 }
		 else if($count > $counter && $filedata[0] == "" && $filedata[0] != "Narration:" && $var == 0)
		 {
		         //$sq_insert_particulars = mysql_query("insert into bill_particular_details values('$filedata[1]','$filedata[9]')");
                           
                           if($filedata[11] != "" && $filedata[12] != "")
                           {
                               $filedata[2] = $filedata[2]."  (".$filedata[11].$filedata[12].")";
                           }
                           $sq_insert_particulars = mysql_query("insert into bill_particular_details values('$filedata[2]','$filedata[13]')");
				 $var1 = 1;
		 }
		 /*else if($count > $counter && $filedata[0] == "" && $filedata[0] != "Narration:" && $var == 0)
		 {
		         $sq_insert_particulars = mysql_query("insert into bill_particular_details values('$filedata[1]','$filedata[9]')");
				 $var1 = 1;
		 }*/
		 else if($count > $counter && $filedata[0] == "Narration:")
		 {
		         $narration = $filedata[1];
				 $var = 1;
		 }
		 else if($count > $counter && $filedata[0] != "" && $filedata[1] != "" && $filedata[0] != "Narration:")
		 {
		         //echo "here".$filedata[0]." ".$filedata[1]."OK";
                            $amount_in_words = $filedata[0];
				 $amount = $filedata[1];
		 }
 
	$count++;
 }
 
 $sq_insert_bill = mysql_query("insert into bill_xls_data values('$cust_name', '$address1', '$address2', '$address3', '$bill_no', '$bill_date','$narration', '$amount_in_words', '$amount')");
  

fclose($file);

?>
<legend>Print PDF of Bill</legend>

<form action="../report/bill_report.php" method="post" name="frm_bill" onsubmit="return validate_company();" target="_blank"><center>

<table width="750">
<tr>
   <td><b>Select Company</b><font color="#FF0000">*</font></td>
   <td>
       <select name="cmb_company" id="cmb_company" style="width:350px">
       <option value="">Select</option>
        <option>A.B. DAHOTRE AND CO. - ABAPD7539AST001</option>
       <option>DIWAKAR B. DAHOTRE AND CO. - ABFPD0098KST001</option>
       <option>DAHOTRE AND DAHOTRE - AAKFM0853DST001</option>
       </select></td></tr>


<tr><td colspan="2"><center><input type="submit" name="btn_Save" id="btn_save" value="Print PDF Bill" />

<?php

echo '<a href="../view/bill_xls_import.php"><input type="button" name="btn_back" id="btn_back" value="Back" /></a> ';



?>
</center></td></tr>
</table>
</form>



<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery-1.4"></script> 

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
                                

<p>Copyright � 2011-12. Dahotre & Dahotre</p>
                                                            </div>
                    <div class="cleared"></div>
                </div>
            </div>
    		<div class="cleared"></div>
        </div>
    </div>
    <div class="cleared"></div>
   <p class="art-page-footer">Copyright � 2011-12. All Rights Reserved. Designed & Maintained By<a href="http://www.adikul.com/" target="_blank"> Aaditya Software Solutions</a></p>
    <div class="cleared"></div>
</div>
</div>

</body>
</html>
