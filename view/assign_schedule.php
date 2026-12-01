<?php include("../model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">

<head>
<style type="text/css">
        .container {
                float: left;
                padding: 3px;
        }
        .container select{
                width: 20em;
        }
        input[type="button"]{
                width: 8em;
        }
        .low{
                position: relative; 
                top: 35px;
        }
</style> 
<script type="text/javascript" src="../js/jquery-1.3.2.min.js"></script>

<script type="text/javascript">
      function GetSelected () {
     var count =right.options.length      
	//alert(count)
	document.getElementById("txt_count").value=count;
	
       }
    </script>
<script type="text/javascript">

$(function() {

		$(".low input[type='button']").click(function(){
				var arr = $(this).attr("name").split("2");
				var from = arr[0];
				var to = arr[1];
				

				$("#" + from + " option:selected").each(function(){
           $("#" + to).append($(this).clone());
		   $(this).remove();
        });
		});
		
});


</script>

<!--<script type="text/javascript">
alert("here");
        function GetSelected () {
            var select = document.getElementById ("right");
            var txt = "";
            for (var i = 0; i < select.options.length; i++) {
                var isSelected = select.options[i].selected;
				alert(isSelected);
                isSelected = (isSelected)? "selected" : "not selected";
                txt += "The " + i + " option is " + isSelected + "\n";
            }
            alert (txt);
        }
    </script>-->
	<script type="text/javascript" charset="utf-8">
		function selectAll1(chkObj){
			var multi=document.getElementById('left');
			
			if(chkObj.checked)
				for(i=0;i<multi.options.length;i++)
				multi.options[i].selected=true;
			else
				for(i=0;i<multi.options.length;i++)
				multi.options[i].selected=false;
				
			
		}
		
		function count()
		{
		var multi=document.getElementById('left');
		alert(left.options.selected.length)
		//multi.options[i].selected.length;
		
		
		}
		
	</script>
	
	
	<script type="text/javascript" charset="utf-8">
		function selectAll2(){
			var multi=document.getElementById('right');
			var chkObj = document.getElementById('chk_select_all');
			if(chkObj.checked)
				for(i=0;i<multi.options.length;i++)
				multi.options[i].selected=true;
			else
				for(i=0;i<multi.options.length;i++)
				multi.options[i].selected=false;
				
			
		}
	</script>


<script type="text/javascript">
function loadFile() {
	// Retrieve the FileList object from the referenced element ID
	var myFileList = document.getElementById('upload_file').files;
 
	// Grab the first File Object from the FileList
	var myFile = myFileList[0];
 
	// Set some variables containing the three attributes of the file
	var myFileName = myFile.name;
	var myFileSize = myFile.size;
	var myFileType = myFile.type;
 
	// Alert the information we just gathered
	alert("FileName: " + myFileName + "- FileSize: " + myFileSize + " - FileType: " + myFileType);
 
	// Let's upload the complete file object
	uploadFile(myFile);
}

function uploadFile(myFileObject) {
	// Open Our formData Object
	var formData = new FormData();
 
	// Append our file to the formData object
	// Notice the first argument "file" and keep it in mind
	formData.append('my_uploaded_file', myFileObject);

	// Create our XMLHttpRequest Object
	var xhr = new XMLHttpRequest();
 
	// Open our connection using the POST method
	xhr.open("POST", '../controller/upload_file.php');

	// Send the file
	xhr.send(formData);
}



</script>
<script type="text/javascript">
function validateForm()
{

 var x=document.forms["customer_info"]["txt_email"].value;
 if(x!=null || x!='')
 {
var atpos=x.indexOf("@");
var dotpos=x.lastIndexOf(".");
if (atpos<1 || dotpos<atpos+2 || dotpos+2>=x.length)
  {
  alert("Not a valid e-mail address");
  return false;
  }
  } 
}


</script>
<script type="text/javascript">
function validateForm()
{

 var x=document.forms["customer_info"]["txt_alternate_email"].value;
 if(x!=null || x!='')
 {
var atpos=x.indexOf("@");
var dotpos=x.lastIndexOf(".");
if (atpos<1 || dotpos<atpos+2 || dotpos+2>=x.length)
  {
  alert("Not a valid e-mail address");
  return false;
  }
  } 
}


</script>

<script type="text/javascript">
        function check_field(id) {
            var field = document.getElementById(id);
 
            if (isNaN(field.value)) {
                alert('Not a number');
				
				field.value='';
            }
        }
		
		
		
		
function btn_printenable(form)
{
var objA1 = document.getElementById('btn_addcustomer');
var objA2 = document.getElementById('add_new');
var a = document.getElementById('txt_customer_name').value;
var b = document.getElementById('txt_customer_address1').value;


 if(a!='' && b!='')
{
  objA1.disabled = true;
  objA2.disabled = false;
 
}
}		
    </script>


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
    <title>Assign Schedules Tasks</title>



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
                                        <h2 class="art-postheader"><center>Assign Tasks</center>
                                        </h2>
                                                                            </div>
                                <div class="art-postcontent">

	<form action="#" method="post" name="frm_assign_tasks" id="frm_assign_tasks" > 
	<?php
	
	function dateconvert($regis_date) 
	{
		 list($day, $month, $year) = preg_split('[-]', $regis_date);//split('[-]', $regis_date);
		$regis_date = "$year-$month-$day";
		$date='';
		if($regis_date=='00-00-0000')
		{
		 $date;
		}
		else
		{
		return $regis_date;
		}
	}
			$schedular_date=mysql_fetch_assoc(mysql_query("select to_due_date from schedule_master where schedule_id='$_POST[cmb_schedule_id]'"));
	?>
	<table width="700">
	<tr><td><b>Assign To: </b></td><td>
	<select name="cmb_emp" id="cmb_emp" style="width:200px">
	<?php
	$sq_emp = mysql_query("select * from emp where status!='disabled'");
	while($r_emp = mysql_fetch_assoc($sq_emp))
	{
	  echo "<option value='$r_emp[emp_no]'>$r_emp[emp_name]</option>";
	}
	?></select></td>
	<td><b>Target End Date :</b></td><td><input type="text" name="txt_target_end_date" id="txt_target_end_date" size="25" value="<?php echo dateconvert($schedular_date['to_due_date']); ?>"/>&nbsp;<button id="f_btn1">...</button>
	<script type="text/javascript">//<![CDATA[
      Calendar.setup({
        inputField : "txt_target_end_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%Y-%m-%d"
      });
	  </script>		
	</td></tr>
	<tr><td><b>Assign Remarks</b></td><td colspan="3"><input type="text" name="txt_remarks" id="txt_remarks" size="80"/></td></tr>
	<tr><td colspan="4"><b>Select Client</b></td></tr>
<tr><td colspan="4">

  <div class="container">
  
    <select name="cmb_cust_to_select1[]" id="left" size="30" multiple="multiple">
	
		<?php
	/*$sq_schedule = mysql_query("select input_type_id, cust_code,task_id from temp_task_master_for_schedular where input_type_id='$_POST[cmb_schedule_id]'");
	while($r_schedule = mysql_fetch_assoc($sq_schedule))
	{
		$sq_cust = mysql_query("select cust_code, cust_name from customer_master where cust_code='$r_schedule[cust_code]'");
		$r_cust = mysql_fetch_assoc($sq_cust);
		echo "<option value='$r_schedule[task_id]'>$r_cust[cust_name]</option>";
	}*/

	$sq_schedule = mysql_query("select t.input_type_id, t.cust_code, t.task_id, c.cust_name, c.cust_code from temp_task_master_for_schedular t, customer_master c where t.input_type_id='$_POST[cmb_schedule_id]' and t.cust_code=c.cust_code order by c.cust_name");
	
	while($r_schedule = mysql_fetch_assoc($sq_schedule))
	{
	echo "<option value='$r_schedule[task_id]'>$r_schedule[cust_name]</option>";
	}

	?>
    </select><br />
	<b>Select All</b><input type="checkbox" onclick="selectAll1(this);"/>
	<b>Selected To Assign :</b><input type="text" name="txt_count" id="txt_count" size="5" />
  </div>

  <div class="low container">
    <input name="left2right" value="Add" type="button" onmousemove="GetSelected ();"><br>
    <input name="right2left" value="Remove" type="button">
	
  </div>

  <div class="container">
   <select name="right[]" id="right" size="30" multiple="multiple">
   </select><br />
	<input type="checkbox" onclick="selectAll2(this);" id="chk_select_all" name="chk_select_all" checked="checked" style="display:none" />
	
  </div>
	 
</td></tr>
<tr><td colspan="4">
<input type="text" name="cmb_schedule_id" id="cmb_schedule_id" value="<?php echo $_POST['cmb_schedule_id']; ?>" style="display:none"/>
<center><input type="button" name="btn_assign_task" id="btn_assign_task" value="Assign Task" onclick="assign_schedule_task()"/>&nbsp;<input type="submit" name="btn_add_new" id="btn_add_new" value="Add New" disabled="disabled"/></center></td></tr>	
</table>
</form>
								
									 <div id="error"></div>

<script type="text/javascript" src="../js/ajax.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script> 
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
