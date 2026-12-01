
<?php include("../model/Model_for_roc.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"[]>
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US" xml:lang="en">
<head>
<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />

</script>

	<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />

<script type="text/javascript" src="../../js/jquery.min.js"></script>
  <script type="text/javascript" src="../../js/jquery.timepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../../css/jquery.timepicker.css" />
<meta name="description" content="A jQuery timepicker plugin inspired by Google Calendar." />
  <script type="text/javascript" src="../../js/rainbow.js"></script>
  <link rel="stylesheet" type="text/css" href="../../css/rainbow.css" />

  <script type="text/javascript" src="../../js/jquery-ui.min.js"></script> 
  <link rel="stylesheet" type="text/css" href="../../css/jquery-ui.css" />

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
	
   
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>PRIVATE LIMITED COMPANY VARIOUS FORMS TO BE USED</title>


    <link rel="stylesheet" href="../../style.css" type="text/css" media="screen" />
   
    <script type="text/javascript" src="../../script.js"></script>
   <style type="text/css">
.art-post .layout-item-0 { padding-right: 10px;padding-left: 10px; }
   .ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   .ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
   </style>
   
   
   
   
   
<script type="text/javascript">
	function foo_din1() {
    if( typeof foo_din1.counter == 'undefined' ) {
        foo_din1.counter = 1;
    }
    foo_din1.counter++;
	var table = document.getElementById('dataTable_din1');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo_din1.counter;
}
        function addRow_din1(tableID) {
		
 
            var table = document.getElementById(tableID);
 
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);
 
            var colCount = table.rows[0].cells.length;
 
            for(var i=0; i<colCount; i++) {
 
                var newcell = row.insertCell(i);
 
                newcell.innerHTML = table.rows[0].cells[i].innerHTML;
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
            }foo_din1();
        }
 
        function deleteRow_din1(tableID) {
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
	function foo1() {
    if( typeof foo1.counter == 'undefined' ) {
        foo1.counter = 1;
    }
    foo1.counter++;
	var table = document.getElementById('dataTable_change_name_of_existing_company');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo1.counter;
}
        function addRow_change_name_of_existing_company(tableID) {
		
 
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
            }foo1();
        }
 
        function deleteRow_change_name_of_existing_company(tableID) {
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
	function foo2() {
    if( typeof foo2.counter == 'undefined' ) {
        foo2.counter = 1;
    }
    foo2.counter++;
	var table = document.getElementById('dataTable_director_appointment');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo2.counter;
}
        function addRow_director_appointment(tableID) {
		
 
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
            }foo2();
        }
 
        function deleteRow_director_appointment(tableID) {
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
	function foo3() {
    if( typeof foo3.counter == 'undefined' ) {
        foo3.counter = 1;
    }
    foo3.counter++;
	var table = document.getElementById('dataTable_director_cessation');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo3.counter;
}
        function addRow_director_cessation(tableID) {
		
 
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
            }foo3();
        }
 
        function deleteRow_director_cessation(tableID) {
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
	function foo4() {
    if( typeof foo4.counter == 'undefined' ) {
        foo4.counter = 1;
    }
    foo4.counter++;
	var table = document.getElementById('dataTable4');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo4.counter;
}
        function addRow4(tableID) {
		
 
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
            }foo4();
        }
 
        function deleteRow4(tableID) {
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
	function foo5() {
    if( typeof foo5.counter == 'undefined' ) {
        foo5.counter = 1;
    }
    foo5.counter++;
	var table = document.getElementById('dataTable_form2_return_allotment');
 
    var rowCount = table.rows.length;
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
row.cells[1].childNodes[0].value = foo5.counter;
}
        function addRow_form2_return_allotment(tableID) {
		
 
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
            }foo5();
        }
 
        function deleteRow_form2_return_allotment(tableID) {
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
	/*add row for din4*/
	function foo_din4() {
    if( typeof foo_din4.counter == 'undefined' ) {
        foo_din4.counter = 1;
    }
    foo_din4.counter++;
	var table = document.getElementById('dataTable_din4');
 
    var rowCount = table.rows.length;
	//alert(rowCount);
			
	for(var i=0; i<rowCount; i++)
{
var row = table.rows[i];
    //document.write(foo.counter+"<br />");
}
//alert("rdb_income_tax_pan"+foo_din4.counter);
row.cells[1].childNodes[0].value = foo_din4.counter;
row.cells[3].childNodes[0].setAttribute("name", "rdb_income_tax_pan"+foo_din4.counter);
row.cells[3].childNodes[0].setAttribute("id", "rdb_income_tax_pan"+foo_din4.counter);
row.cells[3].childNodes[0].setAttribute("value", "Yes");

row.cells[4].childNodes[0].setAttribute("name", "rdb_income_tax_pan"+foo_din4.counter);
row.cells[4].childNodes[0].setAttribute("id", "rdb_income_tax_pan"+foo_din4.counter);
row.cells[4].childNodes[0].setAttribute("value", "No");


row.cells[6].childNodes[0].setAttribute("name", "rdb_permanent_residential_address"+foo_din4.counter);
row.cells[6].childNodes[0].setAttribute("id", "rdb_permanent_residential_address"+foo_din4.counter);
row.cells[6].childNodes[0].setAttribute("value", "Yes");


row.cells[7].childNodes[0].setAttribute("name", "rdb_permanent_residential_address"+foo_din4.counter);
row.cells[7].childNodes[0].setAttribute("id", "rdb_permanent_residential_address"+foo_din4.counter);
row.cells[7].childNodes[0].setAttribute("value", "No");


row.cells[9].childNodes[0].setAttribute("name", "rdb_present_residential_address"+foo_din4.counter);
row.cells[9].childNodes[0].setAttribute("id", "rdb_present_residential_address"+foo_din4.counter);
row.cells[9].childNodes[0].setAttribute("value", "Yes");


row.cells[10].childNodes[0].setAttribute("name", "rdb_present_residential_address"+foo_din4.counter);
row.cells[10].childNodes[0].setAttribute("id", "rdb_present_residential_address"+foo_din4.counter);
row.cells[10].childNodes[0].setAttribute("value", "No");

}
        function addRow_din4(tableID) {
		
 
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
							
					case "radio":
                            newcell.childNodes[0].value = "";
                            break;
									
                    case "select-one":
                            newcell.childNodes[0].selectedIndex = 0;
                            break;
                }
            }foo_din4();
        }
 
        function deleteRow_din4(tableID) {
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

<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>PRIVATE LIMITED COMPANY VARIOUS FORMS TO BE USED</title>

<script src="../../calendar/src/js/jscal2.js"></script>
    <script src="../../calendar/src/js/lang/en.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/border-radius.css" />
    <link rel="stylesheet" type="text/css" href="../../calendar/src/css/steel/steel.css" />
<script type="text/javascript">
	
	
	function validatetxtbox(id)
	{
	  var str = document.getElementById(id).value;
	  var iChars = "!#$%^*[]\\\'/{}|\"<>`~";
	  for (var i = 0; i < document.getElementById(id).value.length; i++) {
	  
      if (iChars.indexOf(document.getElementById(id).value.charAt(i)) != -1) {
    		alert ("The box has special characters. \nThese are not allowed.\n");
			document.getElementById(id).value = '';
    		return false;
        }
    }
	  
	}
	
	function show_address()
{

document.getElementById("tblhideresaddr").style.display = 'none';
var str = document.getElementById("cmb_token_no").value;
var str1 = '';
		for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_addr.length; i++)
  		 {
   			if (document.frm_add_private_cmpy_various_form_used.rdb_addr[i].checked)
     		 {
       			 str1 = document.frm_add_private_cmpy_various_form_used.rdb_addr[i].value;
     		 }
   		}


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
var myTable = document.getElementById('tblresaddr');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","show_private_cmpy_various_form_used.php?id="+str+"&id1="+str1,true);
xmlhttp.send();
}


//display radio button text
function display_text_radio(id)
{
if(id=='rd_change_is_main_object')
 {
  for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_change_is_main_object.length; i++)
  {
    if(document.frm_add_private_cmpy_various_form_used.rd_change_is_main_object[i].checked)
      {
         str1 = document.frm_add_private_cmpy_various_form_used.rd_change_is_main_object[i].value;
         if(str1 == 'yes')
	     {
	         document.getElementById("txt_change_is_main_object_yes").disabled = false;
	     }
	else
	     {
	     document.getElementById("txt_change_is_main_object_yes").disabled = true;
	      document.getElementById("txt_change_is_main_object_yes").value = '';
	     }
       }
   }
 }

if(id=='rd_authorized_capital')
 {
  for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_authorized_capital.length; i++)
  {
    if(document.frm_add_private_cmpy_various_form_used.rd_authorized_capital[i].checked)
      {
         str1 = document.frm_add_private_cmpy_various_form_used.rd_authorized_capital[i].value;
         if(str1 == 'yes')
	     {
	         document.getElementById("txt_authorized_capital_yes").disabled = false;
	     }
	else
	     {
	     document.getElementById("txt_authorized_capital_yes").disabled = true;
	      document.getElementById("txt_authorized_capital_yes").value = '';
	     }
       }
   }
 }

if(id=='rd_authorized_capital')
 {
  for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_authorized_capital.length; i++)
  {
    if(document.frm_add_private_cmpy_various_form_used.rd_authorized_capital[i].checked)
      {
         str1 = document.frm_add_private_cmpy_various_form_used.rd_authorized_capital[i].value;
         if(str1 == 'yes')
	     {
	         document.getElementById("txt_authorized_capital_yes").disabled = false;
	     }
	else
	     {
	     document.getElementById("txt_authorized_capital_yes").disabled = true;
	      document.getElementById("txt_authorized_capital_yes").value = '';
	     }
       }
   }
 }

if(id=='rd_name_of_company')
 {
  for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_name_of_company.length; i++)
  {
    if(document.frm_add_private_cmpy_various_form_used.rd_name_of_company[i].checked)
      {
         str1 = document.frm_add_private_cmpy_various_form_used.rd_name_of_company[i].value;
         if(str1 == 'yes')
	     {
	         document.getElementById("txt_name_of_company_yes").disabled = false;
	     }
	else
	     {
	     document.getElementById("txt_name_of_company_yes").disabled = true;
	      document.getElementById("txt_name_of_company_yes").value = '';
	     }
       }
   }
 }

if(id=='rd_special_resolution_form23')
 {
  for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_special_resolution_form23.length; i++)
  {
    if(document.frm_add_private_cmpy_various_form_used.rd_special_resolution_form23[i].checked)
      {
         str1 = document.frm_add_private_cmpy_various_form_used.rd_special_resolution_form23[i].value;
         if(str1 == 'yes')
	     {
	         document.getElementById("txt_special_resolution_form23_yes").disabled = false;
	     }
	else
	     {
	     document.getElementById("txt_special_resolution_form23_yes").disabled = true;
	     document.getElementById("txt_special_resolution_form23_yes").value = '';
	     }
       }
   }
 }

if(id=='rd_creation_of_charge_form8')
 {
  for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge_form8.length; i++)
  {
    if(document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge_form8[i].checked)
      {
         str1 = document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge_form8[i].value;
         if(str1 == 'yes')
	     {
	         document.getElementById("txt_creation_of_charge_form8_yes").disabled = false;
	     }
	else
	     {
	     document.getElementById("txt_creation_of_charge_form8_yes").disabled = true;
	     document.getElementById("txt_creation_of_charge_form8_yes").value = '';
	     }
       }
   }
 }

if(id=='rd_creation_of_charge_form13')
 {
  for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge_form13.length; i++)
  {
    if(document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge_form13[i].checked)
      {
         str1 = document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge_form13[i].value;
         if(str1 == 'yes')
	     {
	         document.getElementById("txt_creation_of_charge_form13_yes").disabled = false;
	     }
	else
	     {
	     document.getElementById("txt_creation_of_charge_form13_yes").disabled = true;
	     document.getElementById("txt_creation_of_charge_form13_yes").value = '';
	     }
       }
   }
 }

if(id=='rd_satisfaction_of_charge_form17')
 {
  for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_satisfaction_of_charge_form17.length; i++)
  {
    if(document.frm_add_private_cmpy_various_form_used.rd_satisfaction_of_charge_form17[i].checked)
      {
         str1 = document.frm_add_private_cmpy_various_form_used.rd_satisfaction_of_charge_form17[i].value;
         if(str1 == 'yes')
	     {
	         document.getElementById("txt_satisfaction_of_charge_form17_yes").disabled = false;
	     }
	else
	     {
	     document.getElementById("txt_satisfaction_of_charge_form17_yes").disabled = true;
	     document.getElementById("txt_satisfaction_of_charge_form17_yes").value = '';
	     }
       }
   }
 }

if(id=='rd_annual_return_form20B')
 {
  for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_annual_return_form20B.length; i++)
  {
    if(document.frm_add_private_cmpy_various_form_used.rd_annual_return_form20B[i].checked)
      {
         str1 = document.frm_add_private_cmpy_various_form_used.rd_annual_return_form20B[i].value;
         if(str1 == 'yes')
	     {
	         document.getElementById("txt_annual_return_form20B_yes").disabled = false;
	     }
	else
	     {
	     document.getElementById("txt_annual_return_form20B_yes").disabled = true;
	     document.getElementById("txt_annual_return_form20B_yes").value = '';
	     }
       }
   }
 }


if(id=='rd_submission_balance_sheet_form23AC')
 {
  for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_submission_balance_sheet_form23AC.length; i++)
  {
    if(document.frm_add_private_cmpy_various_form_used.rd_submission_balance_sheet_form23AC[i].checked)
      {
         str1 = document.frm_add_private_cmpy_various_form_used.rd_submission_balance_sheet_form23AC[i].value;
         if(str1 == 'yes')
	     {
	         document.getElementById("txt_submission_balance_sheet_form23AC_yes").disabled = false;
	     }
	else
	     {
	     document.getElementById("txt_submission_balance_sheet_form23AC_yes").disabled = true;
	     document.getElementById("txt_submission_balance_sheet_form23AC_yes").value = '';
	     }
       }
   }
 }


if(id=='rd_submission_balance_sheet_form23ACA')
 {
  for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_submission_balance_sheet_form23ACA.length; i++)
  {
    if(document.frm_add_private_cmpy_various_form_used.rd_submission_balance_sheet_form23ACA[i].checked)
      {
         str1 = document.frm_add_private_cmpy_various_form_used.rd_submission_balance_sheet_form23ACA[i].value;
         if(str1 == 'yes')
	     {
	         document.getElementById("txt_submission_balance_sheet_form23ACA_yes").disabled = false;
	     }
	else
	     {
	     document.getElementById("txt_submission_balance_sheet_form23ACA_yes").disabled = true;
	     document.getElementById("txt_submission_balance_sheet_form23ACA_yes").value = '';
	     }
       }
   }
 }

if(id=='rd_appointment_auditors_form23B')
 {
  for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_appointment_auditors_form23B.length; i++)
  {
    if(document.frm_add_private_cmpy_various_form_used.rd_appointment_auditors_form23B[i].checked)
      {
         str1 = document.frm_add_private_cmpy_various_form_used.rd_appointment_auditors_form23B[i].value;
         if(str1 == 'yes')
	     {
	         document.getElementById("txt_appointment_auditors_form23B_yes").disabled = false;
	     }
	else
	     {
	     document.getElementById("txt_appointment_auditors_form23B_yes").disabled = true;
	     document.getElementById("txt_appointment_auditors_form23B_yes").value = '';
	     }
       }
   }
 }


}


function display_table_din1()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_din1.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rd_din1[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rd_din1[i].value;
		
		if(str == 'Yes')
		{
		
		document.getElementById("txt_name_of_directors_din1").disabled = false;

		}
		 else
		 {
	     		document.getElementById("txt_name_of_directors_din1").disabled = true;

		 }
		
	  }
   }
}



function display_table_din4()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_din4.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rd_din4[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rd_din4[i].value;
		
		if(str == 'Yes')
		{
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_income_tax_pan1.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_income_tax_pan1[i].disabled = false;
				}
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_permanent_residential_address1.length; i++)
	            {
				    document.frm_add_private_cmpy_various_form_used.rdb_permanent_residential_address1[i].disabled = false;
				}
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_present_residential_address1.length; i++)
	            {
				    document.frm_add_private_cmpy_various_form_used.rdb_present_residential_address1[i].disabled = false;
				}
		 		document.getElementById("txt_name_of_directors_din4").disabled = false;
				document.getElementById("txt_present_residential_address").disabled = false;
				document.getElementById("txt_permanent_residential_address").disabled = false;
				document.getElementById("txt_income_tax_pan").disabled = false;

				
        
		}
		 else
		 {
		 
		       for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_income_tax_pan1.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_income_tax_pan1[i].disabled = true;
				}
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_permanent_residential_address1.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_permanent_residential_address1[i].disabled = true;
				}
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_present_residential_address1.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_present_residential_address1[i].disabled = true;

				}
	            document.getElementById("txt_name_of_directors_din4").disabled = true;
				document.getElementById("txt_income_tax_pan").disabled = true;
				document.getElementById("txt_present_residential_address").disabled = true;
				document.getElementById("txt_permanent_residential_address").disabled = true;
		 }
		
	  }
   }
}

function display_table_change_name_of_existing_company()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_change_name_of_existing_company.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rd_change_name_of_existing_company[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rd_change_name_of_existing_company[i].value;
		
		if(str == 'Yes')
		{
		        document.getElementById("txt_proposed_name_of_the_company").disabled = false;
				document.getElementById("txt_state_the_significance").disabled = false;
				document.getElementById("txt_reasons_for_the_change_the_name").disabled = false;
				document.getElementById("txt_main_objects_of_the_proposed_company_to_be_included_in_its_moa").disabled = false;
				
		}
		 else
		 {
	            document.getElementById("txt_proposed_name_of_the_company").disabled = true;
				document.getElementById("txt_state_the_significance").disabled = true;
				document.getElementById("txt_reasons_for_the_change_the_name").disabled = true;
				document.getElementById("txt_main_objects_of_the_proposed_company_to_be_included_in_its_moa").disabled = true;
		 }
		
	  }
   }
}


function display_table_form_1_b()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_form_1_b.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rd_form_1_b[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rd_form_1_b[i].value;
		
		if(str == 'Yes')
		{
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_recived_name_approval_letter.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rd_recived_name_approval_letter[i].disabled = false;
				}
				
				document.getElementById("txt_form_23_srn_number").disabled = false;

		}
		 else
		 {
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_recived_name_approval_letter.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rd_recived_name_approval_letter[i].disabled = true;
				}
	            document.getElementById("txt_form_23_srn_number").disabled = true;
		 }
		
	  }
   }
}



function display_table_form_18()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_form_18.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rd_form_18[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rd_form_18[i].value;
		
		if(str == 'Yes')
		{
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_owned_by_company.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_owned_by_company[i].disabled = false;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_owned_by_director.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_owned_by_director[i].disabled = false;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_taken_on_lease_by_company.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_taken_on_lease_by_company[i].disabled = false;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_owned_by_any_other_entity.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_owned_by_any_other_entity[i].disabled = false;
				}
				document.getElementById("txt_new_address").disabled = false;

		}
		 else
		 {
		          for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_owned_by_company.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_owned_by_company[i].disabled = true;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_owned_by_director.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_owned_by_director[i].disabled = true;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_taken_on_lease_by_company.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_taken_on_lease_by_company[i].disabled = true;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_owned_by_any_other_entity.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_owned_by_any_other_entity[i].disabled = true;
				}
				
		       
				
	            document.getElementById("txt_new_address").disabled = true;
		 }
		
	  }
   }
}

function display_director_appointment()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_director_appointment.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rdb_director_appointment[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rdb_director_appointment[i].value;
		
		if(str == 'Yes')
		{
				document.getElementById("txt_name_of_director_appointment").disabled = false;
				document.getElementById("txt_din_number_appointment").disabled = false;

		}
		 else
		 {
	            document.getElementById("txt_name_of_director_appointment").disabled = true;
				document.getElementById("txt_din_number_appointment").disabled = true;
		 }
		
	  }
   }
}


function display_director_cessation()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_director_cessation.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rdb_director_cessation[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rdb_director_cessation[i].value;
		
		if(str == 'Yes')
		{
				document.getElementById("txt_din_number_cessation").disabled = false;
				document.getElementById("txt_director_cessation").disabled = false;

		}
		 else
		 {
	            document.getElementById("txt_din_number_cessation").disabled = true;
				document.getElementById("txt_director_cessation").disabled = true;
		 }
		
	  }
   }
}




function display_form_23()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_form_23.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rd_form_23[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rd_form_23[i].value;
		
		if(str == 'Yes')
		{
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_alterration_in_object_clause.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_alterration_in_object_clause[i].disabled = false;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_change_of_name.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_change_of_name[i].disabled = false;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_increase_in_authorised_capital_or_no_of_members.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_increase_in_authorised_capital_or_no_of_members[i].disabled = false;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_other.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_other[i].disabled = false;
				}
				document.getElementById("txt_other_form23").disabled = false;

		}
		 else
		 {
		          for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_alterration_in_object_clause.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_alterration_in_object_clause[i].disabled = true;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_change_of_name.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_change_of_name[i].disabled = true;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_increase_in_authorised_capital_or_no_of_members.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_increase_in_authorised_capital_or_no_of_members[i].disabled = true;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_other.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_other[i].disabled = true;
				}
				
		       
				
	            document.getElementById("txt_other_form23").disabled = true;
		 }
		
	  }
   }
}



function display_form_2_return_allotment()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_form_2_return_allotment.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rd_form_2_return_allotment[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rd_form_2_return_allotment[i].value;
		
		if(str == 'Yes')
		{
				document.getElementById("txt_name_of_director_form2_return_allotment").disabled = false;
				document.getElementById("txt_number_of_shares_allotted").disabled = false;
				document.getElementById("txt_nominal_amount_per_share").disabled = false;


		}
		 else
		 {
	            document.getElementById("txt_name_of_director_form2_return_allotment").disabled = true;
				document.getElementById("txt_number_of_shares_allotted").disabled = true;
				document.getElementById("txt_nominal_amount_per_share").disabled = true;
		 }
		
	  }
   }
}



function display_authorized_capital_form5()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_authorized_capital_form5.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rd_authorized_capital_form5[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rd_authorized_capital_form5[i].value;
		
		if(str == 'Yes')
		{
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_increase_authorised_capital.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_increase_authorised_capital[i].disabled = false;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_reduce_authorised_capital.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_reduce_authorised_capital[i].disabled = false;
				}
				
				
				
				document.getElementById("txt_existing_authorized_capital").disabled = false;
				document.getElementById("txt_reduce_authorised_capital").disabled = false;
				document.getElementById("txt_increase_authorised_capital").disabled = false;

		}
		 else
		 {
		          for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_increase_authorised_capital.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_increase_authorised_capital[i].disabled = true;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_reduce_authorised_capital.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_reduce_authorised_capital[i].disabled = true;
				}
		       
			  
	            document.getElementById("txt_existing_authorized_capital").disabled = true;
				document.getElementById("txt_reduce_authorised_capital").disabled = true;
				document.getElementById("txt_increase_authorised_capital").disabled = true;
		 }
		
	  }
   }
}



function display_form8()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_form8.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rdb_form8[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rdb_form8[i].value;
		
		if(str == 'Yes')
		{
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge[i].disabled = false;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_modification_charge.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_modification_charge[i].disabled = false;
				}
				
				
				
				document.getElementById("txt_type_of_charge_on").disabled = false;
				document.getElementById("txt_particulars_of_the_charge_holder").disabled = false;
				document.getElementById("txt_amount_secured_by_the_charge").disabled = false;
				document.getElementById("txt_rate_of_interest").disabled = false;
				document.getElementById("txt_terms_of_payment").disabled = false;


		}
		 else
		 {
		          for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rd_creation_of_charge[i].disabled = true;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_modification_charge.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_modification_charge[i].disabled = true;
				}
		       
			  
	            document.getElementById("txt_type_of_charge_on").disabled = true;
				document.getElementById("txt_particulars_of_the_charge_holder").disabled = true;
				document.getElementById("txt_amount_secured_by_the_charge").disabled = true;
				document.getElementById("txt_rate_of_interest").disabled = true;
				document.getElementById("txt_terms_of_payment").disabled = true;
		 }
		
	  }
   }
}


function display_form_17_for_satisfaction()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_form_17_for_satisfaction.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rdb_form_17_for_satisfaction[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rdb_form_17_for_satisfaction[i].value;
		
		if(str == 'Yes')
		{
				document.getElementById("txt_charge_creation_identification_no").disabled = false;
				document.getElementById("f_btn_satisfaction").disabled = false;
				document.getElementById("txt_final_amount_secured").disabled = false;


		}
		 else
		 {
				document.getElementById("txt_charge_creation_identification_no").disabled = true;
				document.getElementById("f_btn_satisfaction").disabled = true;
				document.getElementById("txt_final_amount_secured").disabled = true;
		 }
		
	  }
   }
}




function display_appointment_of_auditors_form_23_b()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_appointment_of_auditors_form_23_b.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rdb_appointment_of_auditors_form_23_b[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rdb_appointment_of_auditors_form_23_b[i].value;
		
		if(str == 'Yes')
		{
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_appointment_letter_recived.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_appointment_letter_recived[i].disabled = false;
				}
				
				document.getElementById("txt_auditor_name").disabled = false;
				

		}
		 else
		 {
		          for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_appointment_letter_recived.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_appointment_letter_recived[i].disabled = true;
				}				
			
				document.getElementById("txt_auditor_name").disabled = true;
		 }
		
	  }
   }
}


function display_company_closer()
{   
	for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_company_closer.length; i++)
	{
	 if(document.frm_add_private_cmpy_various_form_used.rdb_company_closer[i].checked)
	 {
		str = document.frm_add_private_cmpy_various_form_used.rdb_company_closer[i].value;
		
		if(str == 'Yes')
		{
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_two_year_balance_sheet_recived.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_two_year_balance_sheet_recived[i].disabled = false;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_recived_annexure_a_b_c.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_recived_annexure_a_b_c[i].disabled = false;
				}
				
				document.getElementById("txt_estimated_charges").disabled = false;
				

		}
		 else
		 {
		          for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_two_year_balance_sheet_recived.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_two_year_balance_sheet_recived[i].disabled = true;
				}
				
				for (var i=0; i < document.frm_add_private_cmpy_various_form_used.rdb_recived_annexure_a_b_c.length; i++)
	            {
					document.frm_add_private_cmpy_various_form_used.rdb_recived_annexure_a_b_c[i].disabled = true;
				}				
			
				document.getElementById("txt_estimated_charges").disabled = true;
		 }
		
	  }
   }
}



function show_generic_code()
{
var remarks = $("#txt_generic_remarks").val();
	var bt_update_remark = document.getElementById('btn_generic_remarks');

	if(remarks=='' || bt_update_remark.disabled == false)
	{
		return false ;
	}
	
var str1 = document.getElementById("txt_table_name").value;
var str2 = document.getElementById("txt_primary_field").value;
var str3 = document.getElementById("txt_form").value;
var str4 = document.getElementById("txt_client").value;
var str5 = document.getElementById("txt_f_year").value;
var str6 = document.getElementById("txt_form_name").value;
var str7 = document.getElementById("txt_update_file_name").value;
var str8 = document.getElementById("txt_cmb").value;

var a = document.getElementById("txt_fcroc_no").value;
    var b = document.getElementById("txt_date").value;
    var c = document.getElementById("cmb_token_no").value;
    var d = document.getElementById("txt_name_of_the_company").value;
  
    var btn = document.getElementById("btn_add_private_cmpy_various_form_used");
	var btn_creat_task = document.getElementById('bt_create_task');
	var bt_save = document.getElementById('bt_save');
	  if(a!='' && b!='' && c!='select' && d!='')
	  { 
 		btn_creat_task.style.display ='block';
 		bt_save.style.display ='none';
 	  }
 	else
 	{
   		return false;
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
var myTable = document.getElementById('generic_code');
var tBody = myTable.getElementsByTagName('tbody')[0];
tBody.innerHTML = xmlhttp.responseText;
}
}
xmlhttp.open("GET","show_generic_code_for_roc.php?id1="+str1+"&id2="+str2+"&id3="+str3+"&id4="+str4+"&id5="+str5+"&id6="+str6+"&id7="+str7+"&id8="+str8,true);
xmlhttp.send();
}
	</script>

</head>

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
	
$count = 0;
$sql=mysql_query("SELECT fcroc_no from private_cmpy_various_form_used");
while($row = mysql_fetch_assoc($sql))
{
$count = $count + 1;
}

$var = $count + 1;
$code = 'FCROC'.$var;
$date =date('d-m-Y');
?>

<form name="frm_add_private_cmpy_various_form_used" action="#" method="post" id="frm_add_private_cmpy_various_form_used">
<table align="center" border="1" width="750">
<tr><td colspan="2"><h2><center>PRIVATE LIMITED COMPANY VARIOUS FORMS TO BE USED</center></h2></td></tr>
<?php

if(isset($_POST['token_no']))
	{
	$roc_category = $_POST['cmb_itr_category'];
	?>
	
<tr><td colspan="2">
<input type="text" id="txt_roc_category" name="txt_roc_category" value="<?php echo $roc_category; ?>" style="display:none"/>

<h2><center>

<?php


	    echo $roc_category;

?>

</center></h2>

</td></tr>

<?php
	}

?>

<tr><td colspan="2" align="center"><label><b>FCROC No.<font color="#FF0000">*</font></b></label><input type="text" name="txt_fcroc_no" id="txt_fcroc_no" size="10"  disabled="disabled" value="<?php echo $code; ?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<b>DATE <font color="#FF0000">*</font></b></label><input type="text" name="txt_date" id="txt_date" size="10" value="<?php echo $date; ?>" disabled="disabled" />
&nbsp;&nbsp;
<b>TOKEN NO.<font color="#FF0000">*</font></b>
<select name="cmb_token_no" id="cmb_token_no" style="width:100px" onchange="show_address()" disabled="disabled">

	<?php
    if(isset($_POST['token_no']))
	{
	    echo "<option value='$_POST[token_no]' selected='selected'>$_POST[token_no]</option>";
	}
	else
	{
	    echo " <option value='select' selected='selected'>Select</option>";
		$sql4 = mysql_query("select * from client_token_tasks where task_id='14'");
		while($r4 = mysql_fetch_assoc($sql4))
		{
	  		echo "<option value='$r4[token_no]'> $r4[token_no] </option>";
		}
	}
	
	?>
	</select>
	
	
</td>
</tr>

<?php 
if(isset($_POST['token_no']))
{
$sql = mysql_query("select * from client_info where token_no='$_POST[token_no]'");

$row = mysql_fetch_assoc($sql);

	$sq_code = mysql_query("select * from customer_master where cust_name='$row[client_name]'");
	$row_code = mysql_fetch_assoc($sq_code);	
	$client_code = $row_code['cust_code'];
	$financial_year = $row['year'];

}

?>


<tr><td><label><b>NAME OF THE COMPANY<font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_name_of_the_company" id = "txt_name_of_the_company" size="50" onkeyup="validatetxtbox(this.id);"  maxlength ="50" value = "<?php if(isset($_POST['token_no'])) {echo $row['client_name']; }?>" /><input type="text" name="txt_client_code" id="txt_client_code" value ="<?php if(isset($_POST['token_no'])) { echo $client_code ; }?>" style="display:none"/></td></tr>
<tr><td width="423"><b>FINANCIAL YEAR</b></td><td><input type="text" name="txt_finacial_year" id="txt_finacial_year" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row['year']; }?>" disabled="disabled"/></td></tr>
<tr><td><b>PAN NUMBER</b></td><td><input type="text" name="txt_pan_number" id="txt_pan_number" size="20" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pan_no']; }?>" disabled="disabled"/></td></tr>


<tr><td rowspan="4"><label><b>ADDRESS <font color="#FF0000">*</font></b></label></td><td><input type="text" name="txt_change_address_form18_1" id="txt_change_address_form18_1" size="50" onkeyup="validatetxtbox(this.id);" value="<?php if(isset($_POST['token_no'])) {echo $row_code['address_1']; }?>"  maxlength ="50"></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_2" id = "txt_change_address_form18_2" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_2']; }?>" size = "50" /></td></tr>
<tr><td><input type="text" name="txt_change_address_form18_3" id = "txt_change_address_form18_3" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_3']; }?>" value ="<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>" size = "50" /></td></tr>
<tr><td><input type="text" name = "txt_change_address_form18_4" id = "txt_change_address_form18_4" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['address_4']; }?>" size = "50" /></td></tr>

<tr><td><label><b>CITY</b></label></td><td><input type="text" name="txt_city" id="txt_city" size="20" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['city']; }?>"  maxlength ="30"></td></tr>

<tr><td><label><b>PIN CODE</b></label></td><td><input type="text" name="txt_pin_code" id="txt_pin_code" size="20" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['pin_code']; }?>"  maxlength ="30"></td></tr>

<tr><td><label><b>STATE</b></label></td><td><input type="text" name="txt_state" id="txt_state" size="20" onkeyup="validatetxtbox(this.id);" value = "<?php if(isset($_POST['token_no'])) {echo $row_code['state']; }?>" maxlength ="30"></td></tr>





<tr><td colspan="2"><center><label><b>WHAT TYPE OF CHANGES IS REQUIRED TO BE MADE</b></label></center></td></tr>

<?php
////////////////////////////////////////////////////////////////////////DIN 1 //////////////////////////////////////////////////////////////////////////////
if (isset($_POST['token_no']) && $roc_category == 'DIN 1')
{
?>
<tr><td colspan="2"><center><label><b>DIN1</b></label><input type="radio" id="rd_din1" name="rd_din1" value="Yes" onclick="display_table_din1();"/><b>Yes</b><input type="radio" id="rd_din1" name="rd_din1" checked="checked" value="No" onclick="display_table_din1();"/><b>No</b></td></tr><!-- onclick="display_table_din1();"  -->
</table><!--close total table -->

<table width="750" id="table_din1">
<tr><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow_din1('dataTable_din1')"/>
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_din1('dataTable_din1')" /></td></tr>
<tr><td width="122"><b><center><font size="-2">SR.NO</font></center></b></td><!--<td width="109"><b><center>DIN</center></b></td><td width="80"><b><center>WHETHER FORM IS APPLICABLE</center></b></td><td width="100"><b><center>WHETHER FURTHER DETAILS ARE APPLICABLE</b></center></td> --><td width=""><b><center><font size="-2">NAME OF DIRECTOR</font></center></b></td></tr>
</table>

<table width="750" id="dataTable_din1"><tr>
<TD width="5"><INPUT type="checkbox" name="chk[]" /></TD>
<td width="5"><input type="text" name="txt_sir_no_din1" id="txt_sir_no_din1" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width="100"><input type="text" name="txt_name_of_directors_din1" id="txt_name_of_directors_din1" size="50" disabled="disabled"/></td>
</tr>
</table>
<?php
}
/////////////////////////////////////////////////////////////////////////// DIN 4/////////////////////////////////////////////////////////////
elseif(isset($_POST['token_no']) && $roc_category == 'DIN 4')
{
?>
<table width="750">
<tr><td colspan="2"><center><label><b>DIN4</b></label><input type="radio" id="rd_din4" name="rd_din4" value="Yes" onclick="display_table_din4()"/><b>Yes</b><input type="radio" id="rd_din4" name="rd_din4" value="No" checked="checked" onclick="display_table_din4()"/><b>No</b></center></td></tr><!-- -->
</table>

<table width="750" id="table_din4">
<tr><td colspan="5">
 <INPUT type="button" value="Add Row" onClick="addRow_din4('dataTable_din4')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_din4('dataTable_din4')" /></td></tr>

<tr><td width="70"><b><font size="-2">SR. NO</font></b></td><td width="98"><b><center><font size="-2">NAME OF DIRECTOR</font></center></b></td><td colspan="3"><b><center><font size="-2">WHAT TYPE OF CHANGES</font></center></b></td></tr>
<tr><td colspan="2"></td><td width="185"><font size="-2"><center>INCOME TAX PAN</center></font></td><td width="187"><font size="-2"><center>PERMANENT RESIDENTIAL ADDRESS</center></font></td><td width=""><font size="-2"><center>PRESENT RESIDENTIAL ADDRESS</center></font></td></tr>
</table>

<table width="750" id="dataTable_din4">
<tr><TD><INPUT type="checkbox" name="chk[]" /></TD>
<td><input type="text" name="txt_sir_no_din4" id="txt_sir_no_din4" size="1" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td><input type="text" name="txt_name_of_directors_din4" id="txt_name_of_directors_din4" size="10" disabled="disabled"/></td>
<td><input type="radio" name="rdb_income_tax_pan1" id="rdb_income_tax_pan1" value="Yes" disabled="disabled"/><font size="-2">Yes</font></td>
<td><input type="radio" name="rdb_income_tax_pan1" id="rdb_income_tax_pan1" value="No" disabled="disabled"/><font size="-2">No</font></center></td>

<td><input type="text" name="txt_income_tax_pan" id="txt_income_tax_pan" size="10" disabled="disabled"/></td>

<td><input type="radio" name="rdb_permanent_residential_address1" id="rdb_permanent_residential_address1" value="Yes" disabled="disabled"/><font size="-2">Yes</font></td>
<td><input type="radio" name="rdb_permanent_residential_address1" id="rdb_permanent_residential_address1" value="No" disabled="disabled"/><font size="-2">No</font></center></td>
<td><input type="text" name="txt_permanent_residential_address" id="txt_permanent_residential_address" size="10" disabled="disabled"/></td>


<td><input type="radio" name="rdb_present_residential_address1" id="rdb_present_residential_address1" value="Yes" disabled="disabled"/><font size="-2">Yes</font></td>
<td><input type="radio" name="rdb_present_residential_address1" id="rdb_present_residential_address1" value="No" disabled="disabled"/><font size="-2">No</font></center></td>
<td><input type="text" name="txt_present_residential_address" id="txt_present_residential_address" size="10" disabled="disabled"/>

</td></tr>
</table>

<?php
}
//////////////////////////////////////////////////////////FORM 1A ////////////////////////////////////////////////////////////////////////////////

elseif(isset($_POST['token_no']) && $roc_category == 'FORM 1A')
{
?>

<table width="750">
<tr><td><center><label><b>CHANGING THE NAME OF AN EXISTING COMPANY (FORM 1A) </b></label><input type="radio" id="rd_change_name_of_existing_company" name="rd_change_name_of_existing_company" value="Yes" onclick="display_table_change_name_of_existing_company()"/><b>Yes</b><input type="radio" id="rd_change_name_of_existing_company" name="rd_change_name_of_existing_company"  value="No" checked="checked" onclick="display_table_change_name_of_existing_company()"/><b>No</b></center></td></tr>

<!--<tr><td colspan="5"><b><center></b></center></td></tr>
--></table>

<table width="750" id="table_change_name_of_existing_company">
<tr><td colspan="3">
 <INPUT type="button" value="Add Row" onClick="addRow_change_name_of_existing_company('dataTable_change_name_of_existing_company')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_change_name_of_existing_company('dataTable_change_name_of_existing_company')" /></td></tr>
<tr><td width="108"><b><center><font size="-2">SR.NO</font></center></b></td><td width="313"><b><center><font size="-2">PROPOSED NAME OF THE COMPANY</font></center></b></td>
<td><b><center><font size="-2">STATE THE SIGNIFICANCE</font></b></center></td></tr>
</table>

<table width="750" id="dataTable_change_name_of_existing_company">
<tr><TD><INPUT type="checkbox" name="chk[]" /></TD>

<td><input type="text" name="txt_sir_no_change_name_of_existing_company" id="txt_sir_no_change_name_of_existing_company" size="6" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td><input type="text" name="txt_proposed_name_of_the_company" id="txt_proposed_name_of_the_company" size="40" disabled="disabled"></td>
<td><input type="text" name="txt_state_the_significance" id="txt_state_the_significance" size="40" disabled="disabled"/></td>
</tr>
</table> 


<table width="750" border="1" align="center">
<tr><td width="426"><b><font size="-2">REASONS FOR CHANGE IN NAME</font></b></td><td><input type="text" name="txt_reasons_for_the_change_the_name" id="txt_reasons_for_the_change_the_name" size="30" disabled="disabled"/></td></tr>

<tr><td><b><font size="-2">MAIN OBJECTS OF THE PROPOSED COMPANY<br /> TO BE INCLUDED IN ITS MOA</font></b></td><td><input type="text" name="txt_main_objects_of_the_proposed_company_to_be_included_in_its_moa" id="txt_main_objects_of_the_proposed_company_to_be_included_in_its_moa" size="30" disabled="disabled"/></td></tr>

<?php
}
//////////////////////////////////////////////////////////////Form 1B /////////////////////////////////////////////////////////////
elseif(isset($_POST['token_no']) && $roc_category == 'FORM 1B')
{
?>

<tr><td colspan="2"><center><label><b>FORM 1B </b></label><input type="radio" id="rd_form_1_b" name="rd_form_1_b" value="Yes" onclick="display_table_form_1_b()"/><b>Yes</b><input type="radio" id="rd_form_1_b" name="rd_form_1_b" value="No" checked="checked" onclick="display_table_form_1_b()"/><b>No</b></center></td></tr>

<tr><td><b><font size="-2">RECEIVED NAME APPROVAL LETTER</font></b></td><td><b><font size="-2">Received</font></b><input type="radio" name="rd_recived_name_approval_letter" id="rd_recived_name_approval_letter" value="Yes" disabled="disabled"/><b> <font size="-2">Not Received</font></b><input type="radio" name="rd_recived_name_approval_letter" id="rd_recived_name_approval_letter" value="No" disabled="disabled"/></td></tr>

<tr><td><b><font size="-2">FORM 23 SRN NUMBER</font></b></td><td><input type="text" name="txt_form_23_srn_number" id="txt_form_23_srn_number" disabled="disabled"/></td></tr>
<?php
}
/////////////////////////////////////////////////Form 18 //////////////////////////////////////////////////////////////////////////
elseif(isset($_POST['token_no']) && $roc_category == 'FORM 18')
{
?>

<tr><td colspan="2"><center><label><b>FORM 18 </b></label><input type="radio" id="rd_form_18" name="rd_form_18" value="Yes" onclick="display_table_form_18()"/><b>Yes</b><input type="radio" id="rd_form_18" name="rd_form_18" value="No" checked="checked" onclick="display_table_form_18()"/><b>No</b></center></td></tr>

<tr><td><b><font size="-2">NEW ADDRESS</font></b></td><td>
<textarea name="txt_new_address" id="txt_new_address" disabled="disabled" rows="3" cols="45"></textarea>
</td></tr>

<tr><td colspan="6"><b><font size="-2">REGISTERED OFFICE IS</font></b></td></tr>
<tr><td><font size="-2">OWNED BY COMPANY</font></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_owned_by_company" id="rdb_owned_by_company" value="Yes" disabled="disabled" /><b><font size="-2">No</font></b><input type="radio" name="rdb_owned_by_company" id="rdb_owned_by_company" value="No" disabled="disabled"/></td></tr>

<tr><td><font size="-2">OWNED BY DIRECTOR (NOT TAKEN ON LEASE BY COMPANY)</font></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_owned_by_director" id="rdb_owned_by_director" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_owned_by_director" id="rdb_owned_by_director" value="No" disabled="disabled" /></td></tr>

<tr><td><font size="-2">TAKEN ON LEASE BY COMPANY</font></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_taken_on_lease_by_company" id="rdb_taken_on_lease_by_company" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_taken_on_lease_by_company" id="rdb_taken_on_lease_by_company" value="No" disabled="disabled"/></td></tr>

<tr><td><font size="-2">OWNED BY ANY OTHER ENTITY/ PERSON (NOT TAKEN ON LEASE BY COMPANY)</font></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_owned_by_any_other_entity" id="rdb_owned_by_any_other_entity" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_owned_by_any_other_entity" id="rdb_owned_by_any_other_entity" value="No" disabled="disabled"/></td></tr>
</table>
<?php
}
///////////////////////////////////////////////////////////////////Form 32///////////////////////////////////////////
elseif(isset($_POST['token_no']) && $roc_category == 'FORM 32')
{
?>
<table width="750" border="1" align="center">
<tr><td colspan="4"><center><b>DIRECTOR APPOINTMENT</b>&nbsp;&nbsp;&nbsp;&nbsp;
<input type="radio" name="rdb_director_appointment" id="rdb_director_appointment" value="Yes" onclick="display_director_appointment()"/><b>Yes</b><input type="radio" name="rdb_director_appointment" id="rdb_director_appointment" value="No" checked="checked" onclick="display_director_appointment()"/><b>No</b></center>
</tr>

<tr><td colspan="3">
 <INPUT type="button" value="Add Row" onClick="addRow_director_appointment('dataTable_director_appointment')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_director_appointment('dataTable_director_appointment')" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
<tr><td width="108"><b><center><font size="-2">SR.NO</font></center></b></td><td width="313"><b><center><font size="-2">NAME OF DIRECTOR</font></b></center></td><td width=""><b><center><font size="-2">DIN NUMBER</font></b></center></td></tr>

</table>

<table width="750" id="dataTable_director_appointment" border="1"><tr><TD width="15"><INPUT type="checkbox" name="chk[]" /></TD><td width="5"><input type="text" name="txt_sir_no_director_appointment" id="txt_sir_no_director_appointment" size="6" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width="150"><input type="text" name="txt_name_of_director_appointment" id="txt_name_of_director_appointment" size="40" disabled="disabled"/></td>
<td width="150"><input type="text" name="txt_din_number_appointment" id="txt_din_number_appointment" size="40" disabled="disabled"/></td>

</tr>
</table> 

<table width="750" border="1" align="center">

<tr><td colspan="4"><center><b>DIRECTOR CESSATION</b>&nbsp;&nbsp;&nbsp;&nbsp;
<input type="radio" name="rdb_director_cessation" id="rdb_director_cessation" value="Yes" onclick="display_director_cessation()"/><b>Yes</b><input type="radio" name="rdb_director_cessation" id="rdb_director_cessation" value="No" checked="checked" onclick="display_director_cessation()"/><b>No</b></center>
</tr>

<tr><td colspan="3">
 <INPUT type="button" value="Add Row" onClick="addRow_director_cessation('dataTable_director_cessation')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_director_cessation('dataTable_director_cessation')" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b></b></td></tr>
<tr><td width="108"><b><center><font size="-2">SR.NO</font></center></b></td><td width="313"><b><center><font size="-2">NAME OF DIRECTOR</font></b></center></td><td width=""><b><center><font size="-2">DIN NUMBER</font></b></center></td></tr>

</table>

<table width="750" id="dataTable_director_cessation" border="1"><tr><TD width="15"><INPUT type="checkbox" name="chk[]" /></TD>
<td width="5"><input type="text" name="txt_sir_no_cessation" id="txt_sir_no_cessation" size="6" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width="120"><input type="text" name="txt_director_cessation" id="txt_director_cessation" size="40" disabled="disabled"></td>
<td width="150"><input type="text" name="txt_din_number_cessation" id="txt_din_number_cessation" size="40" disabled="disabled"/></td>
</tr>
</table> 
<table width="750" border="1" align="center">
<?php 
}

//////////////////////////////////////////////////////Form 23 /////////////////////////////////////////////////////////////////////////////////
if(isset($_POST['token_no']) && $roc_category == 'FORM 23')
{
?>

<tr><td colspan="4"><center><b>FORM 23</b>&nbsp;&nbsp;&nbsp;&nbsp;
<input type="radio" name="rd_form_23" id="rd_form_23" value="Yes" onclick="display_form_23()"/><b>Yes</b><input type="radio" name="rd_form_23" id="rd_form_23" value="No" onclick="display_form_23()" checked="checked"/><b>No</b></center>
</tr>

<tr><td colspan="2"><b><font size="-2">WHAT TYPE OF USE</font></b></td></tr>
<tr><td width="423"><b><font size="-2">ALTERATION IN OBJECT CLAUSE</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_alterration_in_object_clause" id="rdb_alterration_in_object_clause" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_alterration_in_object_clause" id="rdb_alterration_in_object_clause" value="No" disabled="disabled"/></td></tr>

<tr><td><b><font size="-2">CHANGE OF NAME</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_change_of_name" id="rdb_change_of_name" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_change_of_name" id="rdb_change_of_name" value="No" disabled="disabled"/></td></tr>

<tr><td><b><font size="-2">INCREASE IN AUTHORISED CAPITAL OR NUMBER OF MEMBERS</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_increase_in_authorised_capital_or_no_of_members" id="rdb_increase_in_authorised_capital_or_no_of_members" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_increase_in_authorised_capital_or_no_of_members" id="rdb_increase_in_authorised_capital_or_no_of_members" value="No" disabled="disabled"/></td></tr>

<tr><td><b><font size="-2">OTHER</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_other" id="rdb_other" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_other" id="rdb_other" value="No" disabled="disabled"/><input type="text" name="txt_other_form23" id="txt_other_form23" disabled="disabled"/></td></tr>
</table>
<?php
}
/////////////////////////////////////////////////////////////////////////////Form 2 ///////////////////////////////////////////////////////

elseif(isset($_POST['token_no']) && $roc_category == 'FORM 2')
{
?>

<table width="750" border="1" align="center">

<tr><td colspan="4"><center><b>FORM 2 (RETURN OF ALLOTMENT)</b>&nbsp;&nbsp;&nbsp;&nbsp;
<input type="radio" name="rd_form_2_return_allotment" id="rd_form_2_return_allotment" value="Yes" onclick="display_form_2_return_allotment()"/><b>Yes</b><input type="radio" name="rd_form_2_return_allotment" id="rd_form_2_return_allotment" value="No" onclick="display_form_2_return_allotment()" checked="checked"/><b>No</b></center>
</tr>


<tr><td colspan="4">
 <INPUT type="button" value="Add Row" onClick="addRow_form2_return_allotment('dataTable_form2_return_allotment')" />
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_form2_return_allotment('dataTable_form2_return_allotment')" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
<tr><td width="98"><b><center><font size="-2">SR.NO</font></center></b></td><td width="159"><b><center><font size="-2">NAME DIRECTOR</font></b></center></td><td width="190"><b><center><font size="-2">NUMBER OF SHARES ALLOTTED</font></center></b></td><td width=""><b><center><font size="-2">NOMINAL AMOUNT PER SHARE</font></center></b></td></tr>

</table>

<table width="750" id="dataTable_form2_return_allotment" border="1"><tr><TD width="15"><INPUT type="checkbox" name="chk[]" /></TD>

<td width="5"><input type="text" name="txt_sir_no_form2_return_allotment" id="txt_sir_no_form2_return_allotment" size="6" onkeyup="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width="100"><input type="text" name="txt_name_of_director_form2_return_allotment" id="txt_name_of_director_form2_return_allotment" disabled="disabled"/></td>
<td width="120"><input type="text" name="txt_number_of_shares_allotted" id="txt_number_of_shares_allotted" size="25" disabled="disabled"></td>
<td width="150"><input type="text" name="txt_nominal_amount_per_share" id="txt_nominal_amount_per_share" size="40" disabled="disabled"/></td>
</tr>
</table> 

<table width="750">
<?php
}
//////////////////////////////////////////////Form 5 /////////////////////////////////////////////////////////
elseif(isset($_POST['token_no']) && $roc_category == 'FORM 5')
{
?>

<tr><td colspan="4"><center><b>AUTHORIZED CAPITAL FORM 5</b>&nbsp;&nbsp;&nbsp;&nbsp;
<input type="radio" name="rd_authorized_capital_form5" id="rd_authorized_capital_form5" value="Yes" onclick="display_authorized_capital_form5()"/><b>Yes</b><input type="radio" name="rd_authorized_capital_form5" id="rd_authorized_capital_form5" value="No" checked="checked" onclick="display_authorized_capital_form5()"/><b>No</b></center>
</tr>

<tr><td width="423"><b><font size="-2">EXISTING AUTHORIZED CAPITAL</font></b></td><td><input type="text" name="txt_existing_authorized_capital" id="txt_existing_authorized_capital" disabled="disabled"/></td></tr>

<tr><td width=""><b><font size="-2">INCREASE AUTHORISED CAPITAL</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_increase_authorised_capital" id="rdb_increase_authorised_capital" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_increase_authorised_capital" id="rdb_increase_authorised_capital" value="No" disabled="disabled"/><input type="text" name="txt_increase_authorised_capital" id="txt_increase_authorised_capital" disabled="disabled"/></td></tr>

<tr><td width=""><b><font size="-2">REDUCE AUTHORISED CAPITAL</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_reduce_authorised_capital" id="rdb_reduce_authorised_capital" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_reduce_authorised_capital" id="rdb_reduce_authorised_capital" value="No" disabled="disabled"/><input type="text" name="txt_reduce_authorised_capital" id="txt_reduce_authorised_capital" disabled="disabled"/></td></tr>
<?php
}
/////////////////////////////////////////////////////////Form 8 ///////////////////////////////////////////////////////////
elseif(isset($_POST['token_no']) && $roc_category == 'FORM 8')
{
?>
<tr><td colspan="3"><center><b>FORM 8</b>&nbsp;&nbsp;<input type="radio" name="rdb_form8" id="rdb_form8" value="Yes" onclick="display_form8()"/><b>Yes</b><input type="radio" name="rdb_form8" id="rdb_form8" value="No" checked="checked" onclick="display_form8()"/><b>No</b></center></td></tr>

<tr><td><b><font size="-2">CREATION OF CHARGE</font></b><td><b><font size="-2">Yes</font></b><input type="radio" name="rd_creation_of_charge" id="rd_creation_of_charge" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rd_creation_of_charge" id="rd_creation_of_charge" value="No" disabled="disabled"/></center></td></tr>

<tr><td width="350"><b><font size="-2">MODIFICATION OF CHARGE</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_modification_charge" id="rdb_modification_charge" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_modification_charge" id="rdb_modification_charge" value="No" disabled="disabled"/></td>

<tr><td width="350"><b><font size="-2">TYPE OF CHARGE A CHARGE ON</font></b></td><td><select name="txt_type_of_charge_on" id="txt_type_of_charge_on" disabled="disabled"><option value="">Select</option><option>UNCALLED SHARE CAPITAL</option><option>IMMOVABLE PROPERTY</option><option>ANY INTEREST IN IMMOVABLE PROPERTY</option><option>BOOK DEBTS</option><option>MOVABLE PROPERTY (NOT BEING PLEDGE)</option><option>FLOATING CHARGE</option><option>CALLS MADE BUT NOT PAID</option><option>SHIP</option><option>GOODWILL</option><option>PATENT, LICENSE UNDER A PATENT</option><option>TRADEMARK</option><option>COPYRIGHT OR LICENSE UNDER A COPYRIGHT</option><option>OTHERS</option></select></td></tr>


<tr><td width="350"><b><font size="-2">PARTICULARS OF THE CHARGE HOLDER (BANK NAME)</font></b></td><td><input type="text" name="txt_particulars_of_the_charge_holder" id="txt_particulars_of_the_charge_holder" size="30" disabled="disabled"/></td></tr>

<tr><td width="350"><b><font size="-2">AMOUNT SECURED BY THE CHARGE</font></b></td><td><input type="text" name="txt_amount_secured_by_the_charge" id="txt_amount_secured_by_the_charge" size="30" disabled="disabled"/></td></tr>

<tr><td width="350"><b><font size="-2">RATE OF INTEREST</font></b></td><td><input type="text" name="txt_rate_of_interest" id="txt_rate_of_interest" size="30" disabled="disabled"/></td></tr>

<tr><td width="350"><b><font size="-2">TERMS OF REPAYMENT</font></b></td><td><input type="text" name="txt_terms_of_payment" id="txt_terms_of_payment" size="30" disabled="disabled"/></td></tr>

<!-- code for ajax to pass values form 8 -->

<tr style="display:none"><td colspan="2"><center><label><b>DIN1</b></label><input type="radio" id="rd_din1" name="rd_din1" value="Yes" onClick="display_table_din1();"/><b>Yes</b><input type="radio" id="rd_din1" name="rd_din1" checked="checked" value="No" onClick="display_table_din1();"/><b>No</b></td></tr>


<tr style="display:none"><td colspan="15">
 <INPUT type="button" value="Add Row" onClick="addRow_din1('dataTable_din1')"/>
 
 <INPUT type="button" value="Delete Row" onClick="deleteRow_din1('dataTable_din1')" /></td></tr>
<tr style="display:none"><td width="122"><b><center><font size="-2">SR.NO</font></center></b></td><!--<td width="109"><b><center>DIN</center></b></td><td width="80"><b><center>WHETHER FORM IS APPLICABLE</center></b></td><td width="100"><b><center>WHETHER FURTHER DETAILS ARE APPLICABLE</b></center></td> --><td width=""><b><center><font size="-2">NAME OF DIRECTOR</font></center></b></td></tr>

<tr style="display:none"><table width="750" id="dataTable_din1"><tr style="display:none">
<TD width="5"><INPUT type="checkbox" name="chk[]" /></TD>
<td width="5"><input type="text" name="txt_sir_no_din1" id="txt_sir_no_din1" size="1" onKeyUp="checkforduplicate()" value="1" disabled="disabled" /></td>
<td width="100"><input type="text" name="txt_name_of_directors_din1" id="txt_name_of_directors_din1" size="50" disabled="disabled"/></td>
</tr>
</tr>


<!--end code for ajax to pass values form 8 -->

<?php
}
/////////////////////////////////////////////Form 17 ///////////////////////////////////////////////////////////////
elseif(isset($_POST['token_no']) && $roc_category == 'FROM 17')
{
?>


<tr><td colspan="2"><center><b>FROM 17 (PARTICULARS FOR SATISFACTION OF CHARGES)</b>&nbsp;&nbsp;<input type="radio" name="rdb_form_17_for_satisfaction" id="rdb_form_17_for_satisfaction" value="Yes" onclick="display_form_17_for_satisfaction()"/><b>Yes</b><input type="radio" name="rdb_form_17_for_satisfaction" id="rdb_form_17_for_satisfaction" value="No" onclick="display_form_17_for_satisfaction()" checked="checked"/><b>No</b></center></td></tr>

<tr><td width="350"><b><font size="-2">CHARGE CREATION IDENTIFICATION (ID) NUMBER</font></b></td><td><input type="text" name="txt_charge_creation_identification_no" id="txt_charge_creation_identification_no" size="30" disabled="disabled"/></td></tr>

<tr><td width="350"><b><font size="-2">DATE OF SATISFACTION OF CHARGE IN FULL</font></b></td><td><input type="text" name="txt_date_of_satisfaction_charge_in_full" id="txt_date_of_satisfaction_charge_in_full" size="15" disabled="disabled"/><button id="f_btn_satisfaction" disabled="disabled">...</button></td></tr>

<tr><td width="350"><b><font size="-2">FINAL AMOUNT SECURED</font></b></td><td><input type="text" name="txt_final_amount_secured" id="txt_final_amount_secured" size="30" disabled="disabled"/></td></tr>
<?php
}
////////////////////////////////////////////////////Form 23B////////////////////////////////////////////////////
elseif(isset($_POST['token_no']) && $roc_category == 'FORM 23B')
{
?>

<tr><td colspan="2"><center><b>APPOINTMENT OF AUDITORS FORM 23B</b>&nbsp;&nbsp;<input type="radio" name="rdb_appointment_of_auditors_form_23_b" id="rdb_appointment_of_auditors_form_23_b" value="Yes" onclick="display_appointment_of_auditors_form_23_b()"/><b>Yes</b><input type="radio" name="rdb_appointment_of_auditors_form_23_b" id="rdb_appointment_of_auditors_form_23_b" value="No" checked="checked" onclick="display_appointment_of_auditors_form_23_b()"/><b>No</b></center></td></tr>


<tr><td width="350"><b><font size="-2">APPOINTMENT LETTER RECEIVED</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_appointment_letter_recived" id="rdb_appointment_letter_recived" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_appointment_letter_recived" id="rdb_appointment_letter_recived" value="No" disabled="disabled" /></td></tr>

<tr><td width="350"><b><font size="-2">AUDITOR NAME</font></b></td><td><input type="text" name="txt_auditor_name" id="txt_auditor_name" size="30" disabled="disabled"/></td></tr>
<?php
}
else if(isset($_POST['token_no']) && $roc_category == 'COMPANY CLOSER')
{
?>

<tr><td colspan="2"><center><b>COMPANY CLOSER</b>&nbsp;&nbsp;<input type="radio" name="rdb_company_closer" id="rdb_company_closer" value="Yes" onclick="display_company_closer()"/><b>Yes</b><input type="radio" name="rdb_company_closer" id="rdb_company_closer" value="No" onclick="display_company_closer()" checked="checked"/><b>No</b></center></td></tr>

<tr><td width="350"><b><font size="-2">TWO YEAR NIL BALANCE SHEET RECEIVED</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_two_year_balance_sheet_recived" id="rdb_two_year_balance_sheet_recived" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_two_year_balance_sheet_recived" id="rdb_two_year_balance_sheet_recived" value="No" disabled="disabled"/></td></tr>

<tr><td width="350"><b><font size="-2">RECEIVED ANNEXURE-A, ANNEXURE-B AND ANNEXURE-C BY CLIENT AFTER SIGNATURE AND NOTARY</font></b></td><td><b><font size="-2">Yes</font></b><input type="radio" name="rdb_recived_annexure_a_b_c" id="rdb_recived_annexure_a_b_c" value="Yes" disabled="disabled"/><b><font size="-2">No</font></b><input type="radio" name="rdb_recived_annexure_a_b_c" id="rdb_recived_annexure_a_b_c" value="No" disabled="disabled"/></td></tr>

<tr><td><label><b><font size="-2">ESTIMATED CHARGES</font></b><br /><font size="-2">(INCLUDING OUT OF POCKET EXPENSE AND GOVT. FEES)</font></label></td><td><input type="text" name="txt_estimated_charges" id="txt_estimated_charges" size="20" disabled="disabled"></td></tr>
</table>
<?php 
}
?>


<table width="750">
<tr><td id="bt_save" colspan="2">
<center><input type="button" name="btn_add_private_cmpy_various_form_used" id="btn_add_private_cmpy_various_form_used" value="Save" onclick="add_private_cmpy_various_form_used();show_generic_code();"  /></center>
</td></tr>

<?php 
$roc_category_table = "private_cmpy_various_form_used@".$roc_category;
 ?>
<tr style="display:none">
<td><input type="text" name="txt_table_name" id="txt_table_name" value="<?php echo $roc_category_table; ?>" />
<input type="text" name="txt_primary_field" id="txt_primary_field" value="fcroc_no" />
<input type="text" name="txt_form" id="txt_form" value="Form" />
<input type="text" name="txt_client" id="txt_client" value="<?php echo $client_code; ?>" />
<input type="text" name="txt_f_year" id="txt_f_year" value="<?php echo $financial_year; ?>" />
<input type="text" name="txt_form_name" id="txt_form_name" value="<?php echo $roc_category; ?>" />
<input type="text" name="txt_update_file_name" id="txt_update_file_name" value="update_private_cmpy_various_form_used.php" />
<input type="text" name="txt_cmb" id="txt_cmb" value="cmb_fcroc_no" />
</td>
</tr>
</table>
</form>

<table width="750">
<tr>
<td width="750" id="bt_create_task" style="display:none" colspan="2"><center><input type="button" disabled="disabled" value="Save" />
</center>
</td>
</tr>
</table>
<table width="750" id="generic_code">
<tbody>


</tbody>
</table>
<center><div id="error"></div></center>
<?php	
include("generic_remarks_for_roc.php"); 
generic_remarks_for_roc('private_cmpy_various_form_used','fcroc_no',$code,$roc_category,'Add');
?>



<script type="text/javascript" src="../js/ajax_private_company_various_forms.js"></script> 
<script type="text/javascript" src="../js/jquery-1.4.js"></script>
<!--<script type="text/javascript" src="../js/jquery.js"></script> -->

<script type="text/javascript">//<![avi[
      Calendar.setup({
        inputField : "txt_date",
        trigger    : "f_btn1",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
      });
	  </script>
	  
	   <script type="text/javascript">//<![AVI[
      Calendar.setup({
        inputField : "txt_date_of_satisfaction_charge_in_full",
        trigger    : "f_btn_satisfaction",
        onSelect   : function() { this.hide() },
        showTime   : 12,
        dateFormat : "%d-%m-%Y"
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