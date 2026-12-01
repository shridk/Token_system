
<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>DAILY WORKING REGISTER</title>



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
<script type="text/javascript">
	function foo() {
    if( typeof foo.counter == 'undefined' ) {
        foo.counter = 1;
    }
    foo.counter++;
	var table = document.getElementById('table_daily_recovery_register');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo.counter;
	
	row.cells[9].childNodes[0].setAttribute("id", foo.counter);
	row.cells[8].childNodes[0].setAttribute("id", "txt_commetment_date"+foo.counter);
	
	row.cells[2].childNodes[0].setAttribute("id", "txt_cust_name"+foo.counter);
	row.cells[3].childNodes[0].setAttribute("id", "txt_client_supplier_vendor_name"+foo.counter);
	row.cells[5].childNodes[0].setAttribute("id", "txt_amount_outstanding"+foo.counter);
//
	$("#txt_cust_name"+foo.counter).autocomplete("get_list_client_daily_recovery.php", {
		width: 260,
		matchContains: true,
		mustMatch: true,
		selectFirst: false
	});
	
	$("#txt_cust_name"+foo.counter).result(function(event, data, formatted) {
	
	var client_code = data[1] ;
		$("#txt_client_supplier_vendor_name"+foo.counter).val(data[1]);		
		$("#txt_amount_outstanding"+foo.counter).val(data[2]);
	});
//

}
        function addRow(tableID) {
		
 
            var table = document.getElementById(tableID);
 
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);
 
            var colCount = table.rows[0].cells.length;
 
            for(var i=0; i<colCount; i++) {
 
                var newcell = row.insertCell(i);
 
                newcell.innerHTML = table.rows[0].cells[i].innerHTML;
                //alert(newcell.childNodes);
                switch(newcell.childNodes[0].type) {
                    case "text":
                            newcell.childNodes[0].value = "";
                            break;
                    case "checkbox":
                            newcell.childNodes[0].checked = false;
                            break;
                    case "select-one":
                            newcell.childNodes[0].selectedIndex = 0;
                            break;
                }
            }foo();
        }
 
        function deleteRow(tableID) {
            try {
            var table = document.getElementById(tableID);
            var rowCount = table.rows.length;
 
            for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
                var chkbox = row.cells[0].childNodes[0];
                if(null != chkbox && true == chkbox.checked) {
                    if(rowCount <= 1) {
                        alert("Cannot delete all the rows.");
                        break;
                    }
                    table.deleteRow(i);
                    rowCount--;
                    i--;
                }
 
            }
            }catch(e) {
                alert(e);
            }
        }
		
		
		
	
	</script>

<script type="text/javascript">
$().ready(function()
{
	$("#txt_cust_name1").autocomplete("get_list_client_daily_recovery.php", {
		width: 260,
		matchContains: true,
		mustMatch: true,
		selectFirst: false
	});
	
	$("#txt_cust_name1").result(function(event, data, formatted) {
	
	var client_code = data[1] ;
		$("#txt_client_supplier_vendor_name1").val(data[1]);		
		$("#txt_amount_outstanding1").val(data[2]);
	});
});
</script> 

<!--<script type="text/javascript">
function calculate_net_amount()
		{ 
		
	        var table = document.getElementById('table_daily_recovery_register');
		    var net_amount = 0;
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox1 = row.cells[4].childNodes[0].value;
				var txtBox2 = row.cells[5].childNodes[0].value;
			
				if(txtBox1=='')
				{
				txtBox1=0;
				}
				
				if(txtBox2=='')
				{
				txtBox2=0;
				}
								
				var net_amount = parseFloat(txtBox1) - parseFloat(txtBox2);	
				
		      	row.cells[6].childNodes[0].value = parseFloat(net_amount);
							
            }
		}	
</script>  -->

 <script type='text/javascript' src='../js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="../js/jquery.autocomplete.css" />
<script type="text/javascript">
function showCalendar(id)
{

var id1 = id.substring(13);

	$("#"+id+"").autocomplete("get_list_client_daily_recovery.php", {
		width: 260,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#"+id+"").result(function(event, data, formatted) {
    //alert(data[2]);
	//alert(data[1]);
	//alert(data[0]);
	
	var client_code = data[1] ;
		$("#txt_client_supplier_vendor_name"+id1).val(data[1]);		
		$("#txt_amount_outstanding"+id1).val(data[2]);
		//$("#txt_customer_name1").val(data[1]);
		
	});
}
</script> 


<script src="../calendar/src/js/jscal2.js"></script>
    <script src="../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../calendar/src/css/steel/steel.css" />
    
    
    <script type="text/javascript">
	
		function ShowCal(id)
		{
 			var table = document.getElementById('table_daily_recovery_register');
			var rowCount = table.rows.length;
               
				Calendar.setup({
        					inputField : "txt_commetment_date"+id,
        					trigger    : id,
        					onSelect   : function() { this.hide() },
        					showTime   : 12,
        					dateFormat : "%d-%m-%Y"
      				});
		}
		function validation_integer()
		{ 
		
	        var table = document.getElementById('table_daily_recovery_register');
		    var net_amount = 0;
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) 
				{
                var row = table.rows[i];
				var txtBox_recover_amount = row.cells[5].childNodes[0].value;
			    if(isNaN(txtBox_recover_amount)) 
				   { 
					 alert("Invalid data format.\nOnly numbers are allowed."); 
					 row.cells[5].childNodes[0].value = '';
					 myForm.txt_myField.focus(); 					
					 return (false); 
				   }
				}
								
		}	
		
		
		function validation_integer_kms()
		{ 
		
	        var table = document.getElementById('table_daily_recovery_register');
		    var net_amount = 0;
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) 
				{
                var row = table.rows[i];
				var txtBox_recover_amount = row.cells[12].childNodes[0].value;
			    if(isNaN(txtBox_recover_amount)) 
				   { 
					 alert("Invalid data format.\nOnly numbers are allowed."); 
					 row.cells[12].childNodes[0].value = '';
					 myForm.txt_myField.focus(); 					
					 return (false); 
				   }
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
<?php include('generic_logout.php'); ?>                                             </div>
                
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
                        <!--<div class="art-layout-cell art-sidebar1">
<div class="art-box art-vmenublock">
    <div class="art-box-body art-vmenublock-body">
                <div class="art-bar art-vmenublockheader">
                    <h3 class="t">MENU</h3>
                </div>
                <div class="art-box art-vmenublockcontent">-->
				
                 <div class="art-box-body art-vmenublockcontent-body">
              <?php /*?> <?php
				 include('read_xml_roles.php');
				 $link = new roles_xml();
				 $link->displaylinks();
                 ?><?php */?>
                
                                		<div class="cleared"></div>
                   <!-- </div>
                </div>-->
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
                                       <!-- <h2 class="art-postheader"><center>Department</center>
                                        </h2> -->
                                                                            </div>
                                <div class="art-postcontent">
								



<?php
$count = 0;
$sql=mysql_query("select drr_no from daily_recovery_register");
while($row = mysql_fetch_assoc($sql))
{

$count = $count + 1;

}

$var = $count + 1;
$code = 'DRR'.$var;
$date =date('d-m-Y');

?>
<form name="frm_add_daily_recovery_register" action="#" method="post" id="frm_add_daily_recovery_register">
<table width="940">
<tr><td colspan="3"><h2><center>DAILY WORKING REGISTER</center></h2><center><a href="daily_recovery_register_dashboard.php"><p align="center" style="color:#A23C0B"><b>Home</b></p></a></center></td></tr>
</table>
<table align="center" border="1" width="940">


<tr><td ><label><b>DRR No.<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_drr_no" id="txt_drr_no" size="10"  disabled="disabled" value="<?php echo $code; ?>"/>
</td>
<td>
<b>DATE <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo $date; ?>" disabled="disabled" />
<!--<button id="form_date">...</button> --></td>
<td colspan="4">
<b>ASSIGNED TO<font color="#FF0000">*</font></b>
<select name="cmb_assigned_to" id="cmb_assigned_to" style="width:200x">

	<?php 
		$sql_assigned_to = mysql_query("select emp_no,emp_name from emp where status!='disabled' order by emp_name");
		while($res_assigned_to = mysql_fetch_assoc($sql_assigned_to))
		{
			echo "<option value='$res_assigned_to[emp_no]'>$res_assigned_to[emp_name]: $res_assigned_to[emp_no] </option>";
		}
	
	?>
	</select>
	
	
</td>
</tr>

</table>

<table width="940" border="1">
<tr><td colspan="15">
<INPUT type="button" value="Add Row" onClick="addRow('table_daily_recovery_register')"/>
 
<INPUT type="button" value="Delete Row" onClick="deleteRow('table_daily_recovery_register')"/></td></tr>
<tr><td width="63"><font size="-2"><b><center>Sr.No</center></b></font></td><td width="144"><font size="-2"><b><center>CLIENT/SUPPLIER VENDOR NAME<font color="#FF0000">*</font></center></b></font></td><td width="87"><font size="-2"><b><center>PURPOSE<font color="#FF0000">*</font></center></b></font></td><td width="66"><font size="-2"><b><center>AMOUNT OUT<br />STANDING<font color="#FF0000">*</font></center></b></font></td><td width="67"><font size="-2"><b><center>AMOUNT RECOVERED</center></b></font></td><td width="67"><font size="-2"><b><center>NET AMOUNT</center></b></font></td><td width="103"><font size="-2"><b><center>COMMITMENT DATE</center></b></font></td><td width="66"><font size="-2"><b><center>REMARKS</center></b></font></td><td width="68"><font size="-2"><b><center>KMS WORKING</center></b></font></td><td width="49"><font size="-2"><b><center>KMS</center></b></font></td><td width="50"><font size="-2"><b><center>INCENTIVE PERCENT</center></b></font></td><td width=""><font size="-2"><b><center>INCENTIVE</center></b></font></td></tr>

</table>

<table width="940" id="table_daily_recovery_register" border="1"><tr><TD width="3"><INPUT type="checkbox" name="chk[]" /></TD>
<td width="5"><input type="text" name="txt_sir_no_drr" id="txt_sir_no_drr" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<!--td><input type="text"  name="txt_cust_name1" id="txt_cust_name1" size="11" onkeyup="showCalendar(this.id)" /></td-->
<td><input type="text" name="txt_cust_name1" id="txt_cust_name1" size="11" /></td>
<td width="10"><input type="text"  name="txt_client_supplier_vendor_name1" id="txt_client_supplier_vendor_name1" size="2" disabled="disabled"  />
</td>
<td width=""><input type="text" name="txt_purpose" id="txt_purpose" size="10" /></td>
<td width=""><input type="text" name="txt_amount_outstanding1" id="txt_amount_outstanding1" size="6" onkeyup="validation_integer()"/></td>
<td width=""><input type="text" name="txt_amount_recovered" id="txt_amount_recovered" size="6" onkeyup="calculate_net_amount();" /></td>
<td width=""><input type="text" name="txt_net_amount" id="txt_net_amount" size="6" /></td>
<td width=""><input type="text" name="txt_commetment_date1" id="txt_commetment_date1" size="7" /></td>
<td><input type="button" name="1" id="1" value=".." onClick="ShowCal(this.id)" /></td>
<td width=""><input type="text" name="txt_remark" id="txt_remark" size="6" /></td>
<td width=""><input type="text" name="txt_kms_working" id="txt_kms_working" size="6"  /></td>
<td width=""><input type="text" name="txt_kms" id="txt_kms" size="3" onkeyup="validation_integer_kms()"/></td>
<!--<td width=""><input type="text" name="txt_incentative_percent" id="txt_incentative_percent" size="6"  /></td> -->
<td width=""><select name="txt_incentative_percent" id="txt_incentative_percent" style="width:200x" onchange="calculate_incentive()">
<option value="01">01</option>
<option value="0.5">0.5</option>
<option value="0">0</option>
</select>
</td>
<td width=""><input type="text" name="txt_incentative" id="txt_incentative" size="4"  /></td>



</tr>
</table>


<table width="940">
<tr><td id="bt_save" colspan="4">
<center><input type="button" name="btn_add_daily_recovery_register" id="btn_add_daily_recovery_register" value="Save" onclick="add_daily_recovery_register();"/>

<!--<input type="button" name="btn_link_to_petty_cash" id="btn_link_to_petty_cash" value="Petty Cash" disabled="disabled"/> -->

</center>
</td></tr>

</table>
</form>
<center><div id="error"></div></center>
<br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
<script type="text/javascript" src="../js/ajax.js"></script> 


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