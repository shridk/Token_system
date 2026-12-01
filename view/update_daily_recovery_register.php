
<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>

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


	
    <!--
    Created by Artisteer v3.1.0.46558
    Base template (without user's data) checked by http://validator.w3.org : "This page is valid XHTML 1.0 Transitional"
    -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>DAILY WORKING REGISTER</title>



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
function calculate_net_amount()
		{ 
		    var total_amount_recovered = 0;
	        var table = document.getElementById('table_daily_recovery_register');
			var total_amount_outstanding = document.getElementById('txt_total_amount_outstanding');
			//total_amount_recovered = document.getElementById('txt_total_amount_recovered').value;
			//var total_net_amount = document.getElementById('txt_total_net_amount');
		    var net_amount = 0;
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) 
				{
                var row = table.rows[i];
				
                var txtBox1 = row.cells[4].childNodes[0].value;
				var txtBox2 = row.cells[5].childNodes[0].value;
				var txtBox3 = row.cells[6].childNodes[0].value;
			
				if(txtBox1=='')
				{
				txtBox1=0;
				}
				
				if(txtBox2=='')
				{
				txtBox2=0;
				}
								
				var net_amount = parseFloat(txtBox3) - parseFloat(txtBox2);				
				//alert(net_amount);
				if(net_amount<0)
				{
				 
				  alert("Please Enetr Correct Amount");	
				  txtBox1 = row.cells[5].childNodes[0].value = '';
				}
				//alert(txtBox3);
				row.cells[7].childNodes[0].value = parseFloat(net_amount); 
				//alert(parseFloat(net_amount));
				//var temp_total_recovered_amount=0;
                //var temp_total_recovered_amount = temp_total_recovered_amount + parseFloat(net_amount);
				//alert(temp_total_recovered_amount);
				//row.cells[4].childNodes[0].value = parseFloat(net_amount);
			    		
            }
			
		}	
		function calculate_total_recovered_amount()
		{
		var table = document.getElementById('table_daily_recovery_register');
		    var tot = 0;
			var tot_net_amount=0
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox = row.cells[5].childNodes[0].value;

				var tot = parseFloat(tot) + parseFloat(txtBox);					
		        
            }
			//tot1 = tot.toFixed(2);
			//alert(tot1);
		   document.getElementById('txt_total_amount_recovered').value = tot;
		   
		  }
		  
		   //////////////////////////////////////////////////////////////////////////////
		   function calculate_total_net_amount()
		{
		   var table = document.getElementById('table_daily_recovery_register');
		   var tot_net_amount=0
           var rowCount = table.rows.length;
		   for(var i=0; i<rowCount; i++) 
		   {
		        var row = table.rows[i];
				
                var txtBox = row.cells[7].childNodes[0].value;

				var tot_net_amount = parseFloat(tot_net_amount) + parseFloat(txtBox);		
           }
			document.getElementById('txt_total_net_amount').value = tot_net_amount;
		
		}
		
		
		
		function calculate_total_kms()
		{
		var table = document.getElementById('table_daily_recovery_register');
		    var tot = 0;
			var tot_net_amount=0
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox = row.cells[12].childNodes[0].value;
				var tot = parseFloat(tot) + parseFloat(txtBox);					
		        
            }
			  document.getElementById('txt_total_kms').value = tot;
						
		}
		
		
		
		function calculate_incentive()
		{ 
		    var table = document.getElementById('table_daily_recovery_register');
		    var net_amount = 0;
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
				
                var row = table.rows[i];
				var txtBox1 = row.cells[5].childNodes[0].value;
				var txtBox2 = row.cells[13].childNodes[0].value;
			
				if(txtBox1=='')
				{
				txtBox1=0;
				}
				
				if(txtBox2=='')
				{
				txtBox2=0;
				}
								
				var incentive = (parseFloat(txtBox1) * parseFloat(txtBox2))/100;
				
		      	row.cells[14].childNodes[0].value = parseFloat(incentive);
							
            }
			var tot = 0;
			var tot_net_amount=0
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox = row.cells[13].childNodes[0].value;

				var tot = parseFloat(tot) + parseFloat(txtBox);					
		        
            }
		   document.getElementById('txt_total_incentive_percentage').value = tot;
		   
		   
		    var tot_incentive = 0;
			//var tot_net_amount=0
            var rowCount = table.rows.length;
				
				for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
				
                var txtBox = row.cells[14].childNodes[0].value;

				var tot_incentive = parseFloat(tot_incentive) + parseFloat(txtBox);					
		        
            }
		   document.getElementById('txt_total_incentive').value = tot_incentive;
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
				   { row.cells[5].childNodes[0].value = '';
					 alert("Invalid data format.\nOnly numbers are allowed."); 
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
<?php include('generic_logout.php'); ?>                                            </div>
                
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
								

<script src="../../../Token_system_30_april/calendar/src/js/jscal2.js"></script>
    <script src="../../../Token_system_30_april/calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../../Token_system_30_april/calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../../Token_system_30_april/calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../../Token_system_30_april/calendar/src/css/steel/steel.css" />
<script type="text/javascript">
	
	
	</script>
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
	</script>
    



<?php

function dateconvert($regis_date) {
list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
$regis_date = "$year-$month-$day";
$date='';
if($regis_date=='00-00-0000')
{
 $date;
}
else{
return $regis_date;
}
}

$sql=mysql_query("select *  from daily_recovery_register where drr_no='$_POST[cmb_drr_no]'");
while($row = mysql_fetch_assoc($sql))
{
  $drr_no = $row['drr_no'];
?>
<form name="frm_add_daily_recovery_register" action="add_petty_cash_cum_daily_recovery_register.php" method="post" id="frm_add_daily_recovery_register" >
<table width="940">
<tr><td colspan="4"><h2><center>DAILY WORKING REGISTER </center></h2><center><a href="daily_recovery_register_dashboard.php"><p align="center" style="color:#A23C0B"><b>Home</b></p></a></center></td></tr>
</table>
<table align="center" border="1" width="940">

<tr><td><label><b>DRR No.<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_drr_no" id="txt_drr_no" size="10"  disabled="disabled" value="<?php echo $drr_no; ?>"/>
<input type="text" name="txt_drr_no_for_petty_cash" id="txt_drr_no_for_petty_cash" size="10" value="<?php echo $drr_no; ?>" style="display:none"/>
<input type="text" name="txt_origin_daily_recovery" id="txt_origin_daily_recovery" size="10" value="origin_daily_recovery" style="display:none"/>

</td><td>
<b>DATE <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo dateconvert($row['date']); ?>" disabled="disabled" />
<!--<button id="form_date">...</button> --></td>
<td colspan="4">
<b>ASSIGNED TO<font color="#FF0000">*</font></b></td><td>
<select name="cmb_assigned_to" id="cmb_assigned_to" style="width:200x" disabled="disabled">

	<?php 
		$sql_assigned_to = mysql_query("select emp_no,emp_name from emp where emp_no='$row[assigned_to]'");
		$res_assigned_to = mysql_fetch_assoc($sql_assigned_to);		
		echo "<option value='$res_assigned_to[emp_no]'>$res_assigned_to[emp_name]: $res_assigned_to[emp_no] </option>";
			
	?>
	</select>
	
	
</td>
</tr>

<?php 

$status = $row['status']; //to check status bellow
} ?>
</table>

<table width="940" border="1">
<tr><td colspan="15" style="display:none;">
<INPUT type="button" value="Add Row" onClick="addRow('table_daily_recovery_register')" style="display:none;"/>
 
<INPUT type="button" value="Delete Row" onClick="deleteRow('table_daily_recovery_register')" style="display:none;"/></td></tr>
<tr><td width="66"><font size="-2"><b><center>Sr.No</center></b></font></td><td width="103"><font size="-2"><b><center>CLIENT/SUPPLIER VENDOR NAME</center></b></font></td><td width="88"><font size="-2"><b><center>PURPOSE</center></b></font></td><td width="67"><font size="-2"><b><center>AMOUNT OUT<br />STANDING</center></b></font></td><td width="66"><font size="-2"><b><center>AMOUNT RECOVERED<font color="#FF0000">*</font></center></b></font></td><td width="67"><font size="-2"><b><center>NET AMOUNT</center></b></font></td><td width="103"><font size="-2"><b><center>COMMITMENT DATE<font color="#FF0000">*</font></center></b></font></td><td width="88"><font size="-2"><b><center>REMARKS<font color="#FF0000">*</font></center></b></font></td><td width="69"><font size="-2"><b><center>KMS WORKING</center></b></font></td><td width="55"><font size="-2"><b><center>KMS</center></b></font></td><td width="55"><font size="-2"><b><center>INCENTIVE PERCENT<font color="#FF0000">*</font></center></b></font></td><td width=""><font size="-2"><b><center>INCENTIVE</center></b></font></td></tr>

</table>

<table width="940" id="table_daily_recovery_register" border="1">
<?php 
$i=1;
$total_amount_outstanding_record = 0 ;
$total_net_amount_record = 0;
$total_amount_outstanding = 0;
$total_incentative_percent = 0;
$total_net_amount = 0;
$total_kms = 0;
$total_incentative = 0;

$sq_status = mysql_query("select status from daily_recovery_register where drr_no='$_POST[cmb_drr_no]'");
$res_status  = mysql_fetch_assoc($sq_status);
if($res_status['status'] == 'Complete') 
{
$sql5 = mysql_query("select * from  commitment_of_daily_recovery_register_details where drr_no='$_POST[cmb_drr_no]' order by sir_no_drr");
for($j=0;$row_h = mysql_fetch_assoc($sql5);$j++)
{
$amount_outstanding[$j] = $row_h['amount_outstanding'] ;
$total_amount_outstanding_record++;
$total_amount_outstanding += $row_h['amount_outstanding'];
$total_incentative_percent += $row_h['incentative_percent'];
$total_kms += $row_h['kms'];
$total_incentative += $row_h['incentative'];
$total_net_amount_record ++;
$total_net_amount += $row_h['net_amount'];

?>
<tr><TD width="3" style="display:none;"><INPUT type="checkbox" name="chk[]" /></TD>
<td width="8"><input type="text" name="txt_sir_no_drr" id="txt_sir_no_drr" size="6" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td>

<!--<textarea name="txt_client_supplier_vendor_name" id="txt_client_supplier_vendor_name"></textarea> -->
<td width="60"><!--<select name="txt_client_supplier_vendor_name" id="txt_client_supplier_vendor_name" style="width:100px;" disabled="disabled"> -->

<input type="txt_client_supplier_vendor_name" id="txt_client_supplier_vendor_name" size="12" disabled="disabled" value="<?php $sql_client_supplier_vendor = mysql_query("select cust_name,cust_code from customer_master where cust_code='$row_h[client_supplier_vendor_name]'");
while($res_client_supplier_vendor = mysql_fetch_assoc($sql_client_supplier_vendor))
{ echo $res_client_supplier_vendor['cust_name'];   ?>"  title="<?php echo $res_client_supplier_vendor['cust_name'];}?>" />
 
<!--</select> --></td>

<td width=""><input type="text" name="txt_purpose" id="txt_purpose" size="10" value="<?php echo $row_h['purpose'] ?>" disabled="disabled" /></td>
<td width=""><input type="text" name="txt_amount_outstanding" id="txt_amount_outstanding" size="6" value="<?php echo $row_h['amount_outstanding']; ?>" disabled="disabled" onkeyup="calculate_net_amount();" /></td>

<td width=""><input type="text" name="txt_amount_recovered" id="txt_amount_recovered" size="6" value="<?php echo $row_h['amount_recovered']; ?>"  onkeyup="validation_integer();calculate_net_amount();calculate_total_recovered_amount();" /></td>

<td width="" style="display:none"><input type="text" name="txt_net_amount" id="txt_net_amount" size="6" value="<?php echo $row_h['net_amount']; ?>" disabled="disabled" /></td>
<td width=""><input type="text" name="txt_net_amount_temp" id="txt_net_amount_temp" size="6" value="<?php echo $row_h['net_amount']; ?>" disabled="disabled" /></td>
<td width=""><input type="text" name="txt_commetment_date<?php echo $i; ?>" id="txt_commetment_date<?php echo $i; ?>" size="7" disabled="disabled" value="<?php 
echo dateconvert($row_h['commetment_date']);?>"/></td>

<td><input type="button" name="<?php echo $i; ?>" id="<?php echo $i; ?>" value=".." onClick="ShowCal(this.id)" /></td>                 
<td width=""><input type="text" name="txt_remark" id="txt_remark" size="10" value="<?php echo $row_h['remark']; ?>" /></td>
<td width=""><input type="text" name="txt_kms_working" id="txt_kms_working" size="6" value="<?php echo $row_h['kms_working']; ?>"  /></td>
<td width=""><input type="text" name="txt_kms" id="txt_kms" size="4" value="<?php echo $row_h['kms']; ?>" onkeyup="validation_integer_kms();calculate_total_kms();"/></td>
<td width=""><select name="txt_incentative_percent" id="txt_incentative_percent" style="width:200x" onchange="calculate_incentive();">
<?php
echo "<option value='$row_h[incentative_percent]'>$row_h[incentative_percent]</option>";
?>

<option value="01">01</option>
<option value="0.5">0.5</option>
<option value="0">0</option>
</select>
</td>
	
<td width=""><input type="text" name="txt_incentative" id="txt_incentative" size="5" value="<?php echo $row_h['incentative']; ?>" disabled="disabled"/></td>
</tr>
<?php
$i=$i+1 ;
} 
}
else
{
$sql5 = mysql_query("select * from  commitment_of_daily_recovery_register_details where drr_no='$_POST[cmb_drr_no]' order by sir_no_drr");
for($j=0;$row_h = mysql_fetch_assoc($sql5);$j++)
{
$amount_outstanding[$j] = $row_h['amount_outstanding'] ;
$total_amount_outstanding_record++;
$total_amount_outstanding += $row_h['amount_outstanding'];
$total_incentative_percent += $row_h['incentative_percent'];
$total_kms += $row_h['kms'];
$total_incentative += $row_h['incentative'];
$total_net_amount_record ++;
$total_net_amount += $row_h['net_amount'];

?>
<tr><TD width="3" style="display:none;"><INPUT type="checkbox" name="chk[]" /></TD>
<td width="8"><input type="text" name="txt_sir_no_drr" id="txt_sir_no_drr" size="6" onkeyup="checkforduplicate()" value="<?php echo $i; ?>" disabled="disabled" /></td>

<!--<textarea name="txt_client_supplier_vendor_name" id="txt_client_supplier_vendor_name"></textarea> -->
<td width="60"><!--<select name="txt_client_supplier_vendor_name" id="txt_client_supplier_vendor_name" style="width:100px;" disabled="disabled"> -->

<input type="txt_client_supplier_vendor_name" id="txt_client_supplier_vendor_name" size="12" disabled="disabled" value="<?php $sql_client_supplier_vendor = mysql_query("select cust_name,cust_code from customer_master where cust_code='$row_h[client_supplier_vendor_name]'");
while($res_client_supplier_vendor = mysql_fetch_assoc($sql_client_supplier_vendor))
{ echo $res_client_supplier_vendor['cust_name'];   ?>"  title="<?php echo $res_client_supplier_vendor['cust_name'];}?>" />
 
<!--</select> --></td>

<td width=""><input type="text" name="txt_purpose" id="txt_purpose" size="10" value="<?php echo $row_h['purpose'] ?>" disabled="disabled" /></td>
<td width=""><input type="text" name="txt_amount_outstanding" id="txt_amount_outstanding" size="6" value="<?php echo $row_h['amount_outstanding']; ?>" disabled="disabled" onkeyup="calculate_net_amount();" /></td>

<td width=""><input type="text" name="txt_amount_recovered" id="txt_amount_recovered" size="6" value="0" onkeyup="validation_integer();calculate_net_amount();calculate_total_recovered_amount();" /></td>

<td width="" style="display:none"><input type="text" name="txt_net_amount" id="txt_net_amount" size="6" value="<?php echo $row_h['net_amount']; ?>" disabled="disabled" /></td>
<td width=""><input type="text" name="txt_net_amount_temp" id="txt_net_amount_temp" size="6" value="<?php echo $row_h['net_amount']; ?>" disabled="disabled" /></td>
<td width=""><input type="text" name="txt_commetment_date<?php echo $i; ?>" id="txt_commetment_date<?php echo $i; ?>" size="7" disabled="disabled" value="<?php 
echo dateconvert($row_h['commetment_date']); ?>"/></td>

<td><input type="button" name="<?php echo $i; ?>" id="<?php echo $i; ?>" value=".." onClick="ShowCal(this.id)" /></td>                 
<td width=""><input type="text" name="txt_remark" id="txt_remark" size="10" value="<?php echo $row_h['remark']; ?>" /></td>
<td width=""><input type="text" name="txt_kms_working" id="txt_kms_working" size="6" value="<?php echo $row_h['kms_working']; ?>"  /></td>
<td width=""><input type="text" name="txt_kms" id="txt_kms" size="4" value="<?php echo $row_h['kms']; ?>" onkeyup="validation_integer_kms();calculate_total_kms();"/></td>
<td width=""><select name="txt_incentative_percent" id="txt_incentative_percent" style="width:200x" onchange="calculate_incentive();">
<?php
echo "<option value='$row_h[incentative_percent]'>$row_h[incentative_percent]</option>";
?>

<option value="01">01</option>
<option value="0.5">0.5</option>
<option value="0">0</option>
</select>
</td>
	
<td width=""><input type="text" name="txt_incentative" id="txt_incentative" size="5" value="<?php echo $row_h['incentative']; ?>" disabled="disabled"/></td>
</tr>
<?php
$i=$i+1 ;
} 


}
?>
</table>


<?php

for($t= 0 ;$t<$total_amount_outstanding_record ;$t++)
{
 if($amount_outstanding[$t] == 0)
 {
 $amount_outstanding_temp = 0;
 echo '<input type="text" name="txt_amount_outstanding_temp" id="txt_amount_outstanding_temp" size="6" value="'.$amount_outstanding_temp.'" style="display:none;"/>';
 
 }
 else
 {
  $amount_outstanding_temp = 1;
 }
 
}

for($s= 0 ;$t<$total_net_amount_record ;$s++)
{
 if($total_net_amount[$s] == 0)
 {
 $total_net_amount = 0;
 echo '<input type="text" name="txt_total_net_amount_temp" id="total_net_amount" size="6" value="'.$total_net_amount.'" style="display:none;"/>';
 }
 else
 {
  $total_net_amount = 1;
 }
 
}

?>

<table width="940" border="1">
<tr><td width="66"><font size="-2"><b><center>Total</center></b></font></td><td width="103"><font size="-2"><b><center>-</center></b></font></td><td width="88"><font size="-2"><b><center>-</center></b></font></td><td width="67"><font size="-2"><b><center><input type="text" name="txt_total_amount_outstanding" id="txt_total_amount_outstanding" value="<?php echo $total_amount_outstanding; ?>" disabled="disabled" size="6"/></center></b></font></td><td width="66"><font size="-2"><b><center><input type="text" name="txt_total_amount_recovered" id="txt_total_amount_recovered" disabled="disabled" size="6"/></center></b></font></td><td width="67"><font size="-2"><b><center><input type="text" name="txt_total_net_amount" id="txt_total_net_amount" value="<?php echo $total_net_amount; ?>" disabled="disabled" size="6"/></center></b></font></td><td width="103"><font size="-2"><b><center>-</center></b></font></td><td width="88"><font size="-2"><b><center>-</center></b></font></td><td width="69"><font size="-2"><b><center>-</center></b></font></td><td width="55"><font size="-2"><b><center><input type="text" name="txt_total_kms" id="txt_total_kms" value="<?php echo $total_kms; ?>" disabled="disabled" size="4"/></center></b></font></td><td width="51"><font size="-2"><b><center><input type="text" name="txt_total_incentive_percentage" id="txt_total_incentive_percentage" value="<?php echo $total_incentative_percent; ?>" disabled="disabled" size="3"/></center></b></font></td><td width=""><font size="-2"><b><center><input type="text" name="txt_total_incentive" id="txt_total_incentive" value="<?php echo $total_incentative; ?>" disabled="disabled" size="5"/></center></b></font></td></tr>
</table>

<table width="940">
<tr><td id="bt_save" colspan="4">
<center>
<?php
if($_SESSION['user_role'] == 'General Manager')
{
?>
<input type="button" name="btn_update_daily_recovery_register" id="btn_update_daily_recovery_register" value="Update" onclick="update_daily_recovery_register();"/>


<?php
}
else if($status=='Complete')
{
?>
<input type="button" name="btn_update_daily_recovery_register" id="btn_update_daily_recovery_register" value="Update" onclick="update_daily_recovery_register();" disabled="disabled"/>
<!--<input type="submit" name="btn_link_to_petty_cash" id="btn_link_to_petty_cash" value="Petty Cash" style="display:none"/>
<input type="button" name="btn_complete_form" id="btn_complete_form" value="Complete" disabled="disabled" style="display:none"/> -->
<?php
}
else
{
?>
  <input type="button" name="btn_update_daily_recovery_register" id="btn_update_daily_recovery_register" value="Update" onclick="update_daily_recovery_register();"/>
<?php
}
?>

<?php
//if($status=='Complete')
{
?>
<input type="submit" name="btn_link_to_petty_cash" id="btn_link_to_petty_cash" value="Petty Cash" disabled="disabled"/>
<?php
}
?>

<?php
//if($amount_outstanding_temp==0 && $status!='Complete')
{
?>
<input type="button" name="btn_complete_form" id="btn_complete_form" value="Complete" onclick="update_daily_recovery_register_status();" disabled="disabled"/>
<!--<input type="button" name="btn_add_daily_recovery_register" id="btn_add_daily_recovery_register" style="display:none"/>
<input type="submit" name="btn_link_to_petty_cash" id="btn_link_to_petty_cash" value="Petty Cash" style="display:none"/> -->
<?php
}
?>



</form>
<form action="../report/daily_recovery_register_update_print.php" name="frm_daily_recovery_register_update_print" id="frm_daily_recovery_register_update_print" method="post" target="_blank">



<input type="submit" name="btn_daily_recovery_register_update_print" id="btn_daily_recovery_register_update_print" value="Print"/>
<input type="text" name="txt_daily_recovery_register_post_key" id="txt_daily_recovery_register_post_key" value="<?php echo $_POST['cmb_drr_no']; ?>"  style="display:none"/>
</form>

</center>

</td></tr>

</table>
<!--<tr><td><center><div id="error"></div></center></td></tr>
 -->
<?php


//if($row['status'] == )
if($status == 'Complete')
{
include("generic_approve_authorize_for_drr.php");
generic_approve_authorize('daily_recovery_register','drr_no',$drr_no);
}


?>
<tr><td><center><div id="error"></div></center></td></tr>


<br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />


<script type="text/javascript" src="../js/ajax.js"></script> 
<!--<script type="text/javascript" src="../js/jquery-1.4.js"></script> -->
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->
	  
     <script type="text/javascript">//<![AVI[
      Calendar.setup({
        inputField : "txt_commetment_date",
        trigger    : "form_date",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
      });
	  </script>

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