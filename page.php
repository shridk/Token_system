<?php include("model/Model.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<script type="text/JavaScript">
<!--
function AutoRefresh( t ) {
	
	setTimeout("location.reload(true);", t);
}
//   -->
</script>

<script type="text/javascript">

/*var seconds = 1;
var divid = "timediv";
var url = "page.php";
 
function refreshdiv(){

// The XMLHttpRequest object
var xmlHttp;
try{
xmlHttp=new XMLHttpRequest(); // Firefox, Opera 8.0+, Safari
}
catch (e){
try{
xmlHttp=new ActiveXObject("Msxml2.XMLHTTP"); // Internet Explorer
}
catch (e){
try{

xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
}
catch (e){

alert("Your browser does not support AJAX.");
return false;
}
}
}

 

// Timestamp for preventing IE caching the GET request

fetch_unix_timestamp = function()
{
return parseInt(new Date().getTime().toString().substring(0, 10))
}
var timestamp = fetch_unix_timestamp();
var nocacheurl = url+"?t="+timestamp;
// The code...
xmlHttp.onreadystatechange=function(){
if(xmlHttp.readyState==4){
document.getElementById(divid).innerHTML=xmlHttp.responseText;
setTimeout('refreshdiv()',seconds*1000);
}
}
xmlHttp.open("GET",nocacheurl,true);
xmlHttp.send(null);
}
// Start the refreshing process
var seconds;
window.onload = function startrefresh(){

setTimeout('refreshdiv()',seconds*1000);
}*/


</script>


<script type="text/javascript">

function notifyMe(featureType) {
   //alert(featureType);
  // Let's check if the browser supports notifications
  if (!("Notification" in window)) {
    alert("This browser does not support desktop notification");
  }

  // Let's check if the user is okay to get some notification
  else if (Notification.permission === "granted") {
    // If it's okay let's create a notification
    //var notification = new Notification("Hi there!");
	if (featureType == "clientToken")
	{
		createNotificationInstance();
	}
	else if (featureType == "Memo")
	{
		createNotificationInstance_Memo();
	}
	
	else if (featureType == "Inward")
	{
		createNotificationInstance_inward();
	}
	
	else if (featureType == "Outward")
	{
		createNotificationInstance_outward();
	}
	
	
	else if (featureType == "taskAssigned")
	{
		createNotificationInstance_task_assigned();
	}
	
	
	else if (featureType == "TaskReassign")
	{
		createNotificationInstanceTaskReassign();
	}
	
	
	else if (featureType == "TaskEndDate")
	{
		createNotificationInstanceTaskEndDate();
	}
	
	
	else if (featureType == "ScheduleRun")
	{
		createNotificationInstanceScheduleRun();
	}
	
	else if (featureType == "TaskComplete")
	{
		createNotificationInstanceTaskComplete();
	}
	
	else if (featureType == "DisplayNotice")
	{
		createNotificationInstanceDisplayNotice();
	}
	
  }

  // Otherwise, we need to ask the user for permission
  // Note, Chrome does not implement the permission static property
  // So we have to check for NOT 'denied' instead of 'default'
  else if (Notification.permission !== 'denied') {
    alert("Here in not denied");
    Notification.requestPermission(function (permission) {

      // Whatever the user answers, we make sure we store the information
      if(!('permission' in Notification)) {
        Notification.permission = permission;
      }

      // If the user is okay, let's create a notification
      if (permission === "granted") {
        var notification = new Notification("Hi there!");
		createNotificationInstance();
      }
    });
  }

  // At last, if the user already denied any notification, and you 
  // want to be respectful there is no need to bother him any more.
}
	
function notification()
{

 alert ("notification");
alert ("notification_one" );
 //var str = window.webkitNotifications.checkPermission();
 //   alert (" OKKKKKKKKKKKKK"+str+" OKKKKKKKKKKKKK");
 
 
if (window.webkitNotifications.checkPermission() == 0) { // 0 is PERMISSION_ALLOWED
   //  function defined in step 2
   alert ("OK");
    createNotificationInstance({ notificationType: 'simple' });
  }
 else {
        alert ("NOT OK");
        window.webkitNotifications.requestPermission();
	}
	  alert ("Exiting notification");
}




function createNotificationInstance() {
  //alert ("createNotificationInstance");
  //if (options.notificationType == 'simple') 
  {
    //alert("In if");
    var strVisitor = document.getElementById("txt_visitor_name").value;
	var strClient = document.getElementById("txt_client_name").value;
	var strClienttype = document.getElementById("txt_client_type").value;
	//var strDepartment = document.getElementById("txt_department").value;
	if(strClienttype == 'Client Visit')
	{
	  var icon = 'images/Customer_Male_Light.png';
	}
	if(strClienttype == 'By Incoming Email')
	{
	  var icon = 'images/by_incoming_Email.png';
	}
     
	 if(strClienttype == 'By Outgoing Email')
	{
	  var icon = 'images/by_outgoing_Email.png';
	}
	 if(strClienttype == 'By Incoming Phone')
	{
	  var icon = 'images/by_incoming_Phone.png';
	}
	if(strClienttype == 'By Outgoing Phone')
	{
	  var icon = 'images/by_outgoing_Phone.png';
	}
	var msgPopup = "Visitor : " + strVisitor + " ";
	//var msg2 = "| Client : " + strClient + " | Department : " + strDepartment;
	var msg2 = "| Client : " + strClient;

	//alert("After variables"+msgPopup+" "+msg2);

	var notification = new Notification("Dahotre & Dahotre Welcomes",{ icon: icon, body: msgPopup+"  "+msg2 } );
	//Notification.icon = icon;
	//notification.title = "Dahotre & Dahotre Welcomes";
	
  //// var a = window.webkitNotifications.createNotification(icon, "Dahotre & Dahotre Welcomes", msgPopup+"  "+msg2).show();
//var a =  window.webkitNotifications.createNotification("", "Notification title", "Notification text!");
	////a.show();

		setTimeout(function(){
        a.cancel();
        }, '15000');
//alert("Here");
//window.webkitNotifications.createNotification("", "Notification title", "Notification text!").show();
		
  ////} else if (options.notificationType == 'html') {
////	var url = 'https://www.google.co.in/';
    ////return window.webkitNotifications.createHTMLNotification(url).show();
  }
}



/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//function notification1()
//{
//
//
//if (window.webkitNotifications.checkPermission() == 0) { // 0 is PERMISSION_ALLOWED
//    // function defined in step 2
//    createNotificationInstance1({ notificationType: 'simple' });
//  }
// else {
//        window.webkitNotifications.requestPermission();
//      }
//}


//function createNotificationInstance1(options) {
  //if (options.notificationType == 'simple') 
  function createNotificationInstance_Memo() {
  {
    var strIssuedTo = document.getElementById("txt_issued_to").value;
	var strCratedBy = document.getElementById("txt_created_by").value;
	var strDepartment = document.getElementById("txt_department").value;
	//alert(str);
	var msgPopup = "Issued To : " + strIssuedTo + "\n";
	var msg2 = "| Created By : " + strCratedBy + " | Department : " + strDepartment;
    
	//var a = window.webkitNotifications.createNotification(
    //    'images/memo.png', 'Dahotre & Dahotre Welcomes', msgPopup + "\n" + msg2 );
	
	var notification = new Notification("Dahotre & Dahotre",{ icon: 'images/memo.png', body: msgPopup+"  "+msg2 } );
	
	a.show();
		setTimeout(function(){
        a.cancel();
        }, '15000');
		
  //} else if (options.notificationType == 'html') {
 //	var url = 'https://www.google.co.in/';
 //   return window.webkitNotifications.createHTMLNotification(url).show();
  }
}

//Notification for Inward//////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//function notification2()
//{
//
//
//if (window.webkitNotifications.checkPermission() == 0) { // 0 is PERMISSION_ALLOWED
//   //  function defined in step 2
//    createNotificationInstance2({ notificationType: 'simple' });
//  }
// else {
//        window.webkitNotifications.requestPermission();
//      }
//}


function createNotificationInstance_inward(options) {
{
  //if (options.notificationType == 'simple') {
//alert("In if");
    var strReciver = document.getElementById("txt_reciver_name").value;
	var strClient = document.getElementById("txt_cust_name").value;
	var icon = 'images/inward.png'
	
	/*if(strClienttype == 'Client Visit')
	{
	  var icon = 'images/Customer_Male_Light.png'
	}
	if(strClienttype == 'By Incoming Email')
	{
	  var icon = 'images/by_incoming_Email.png'
	}
     
	 if(strClienttype == 'By Outgoing Email')
	{
	  var icon = 'images/by_outgoing_Email.png'
	}
	 if(strClienttype == 'By Incoming Phone')
	{
	  var icon = 'images/by_incoming_Phone.png'
	}
	if(strClienttype == 'By Outgoing Phone')
	{
	  var icon = 'images/by_outgoing_Phone.png'
	}*/
	
	var msgPopup = "Reciver : " + strReciver + " ";
	//var msg2 = "| Client : " + strClient + " | Department : " + strDepartment;
	var msg2 = "| Client : " + strClient

	//alert("After variables"+msgPopup+" "+msg2);
var notification = new Notification("Dahotre & Dahotre",{ icon: 'images/inward.png', body: msgPopup+"  "+msg2 } );
	
   //var a = window.webkitNotifications.createNotification(icon, "Dahotre & Dahotre Welcomes", msgPopup+"  "+msg2).show();
//var a =  window.webkitNotifications.createNotification("", "Notification title", "Notification text!");
	a.show();

		setTimeout(function(){
        a.cancel();
        }, '15000');
//alert("Here");
//window.webkitNotifications.createNotification("", "Notification title", "Notification text!").show();
		
  //} else if (options.notificationType == 'html') {
//	var url = 'https://www.google.co.in/';
//    return window.webkitNotifications.createHTMLNotification(url).show();
  }
}


//////////////////////////////////////////////for task reassign///////////////////////////////////////////////////////
//function notificationTaskReassign()
//{
//
//
//if (window.webkitNotifications.checkPermission() == 0) { // 0 is PERMISSION_ALLOWED
//    // function defined in step 2
//    createNotificationInstanceTaskReassign({ notificationType: 'simple' });
//  }
// else {
//        window.webkitNotifications.requestPermission();
//      }
//}


function createNotificationInstanceTaskReassign(options) {
{
 // if (options.notificationType == 'simple') {
    var strReassignedTo = document.getElementById("txt_assigned_to").value;
    var strTaskId = document.getElementById("txt_task_id").value;	
	var strCratedBy = document.getElementById("txt_task_name").value;
	//alert(str);
	var icon = 'images/TASK.png'
	var msgPopup = "Task ID : " + strTaskId + "\n";
	var msg2 = "| Task Reassigned To : " + strReassignedTo;
	var msg3 = "| Task Name : " + strCratedBy;	
	
	var notification = new Notification("Dahotre & Dahotre",{ icon: 'images/TASK.png', body: msgPopup+"  "+msg2 + "\n" + msg3} );

   // var a = window.webkitNotifications.createNotification(icon, 'Dahotre & Dahotre Welcomes', msgPopup + "\n" + msg2 + "\n" + msg3);
	a.show();
		setTimeout(function(){
        a.cancel();
        }, '15000');
		
 // } else if (options.notificationType == 'html') {
//	var url = 'https://www.google.co.in/';
//    return window.webkitNotifications.createHTMLNotification(url).show();
  }
}

/////////////////////////////////////////end of pop up on reassign////////////////////////////////////////////////


//////////////////////////////////////////////for task target end date///////////////////////////////////////////////////////
//function notificationTaskEndDate()
//{
//
//if (window.webkitNotifications.checkPermission() == 0) { // 0 is PERMISSION_ALLOWED
//    // function defined in step 2
//    createNotificationInstanceTaskEndDate({ notificationType: 'simple' });
//  }
// else {
//        window.webkitNotifications.requestPermission();
//      }
//}


function createNotificationInstanceTaskEndDate(options) {

  //if (options.notificationType == 'simple') {
  {
    var strAssignedTo = document.getElementById("txt_assigned_to_for_task_end").value;
    var strTaskId = document.getElementById("txt_task_id_for_task_end").value;	
	var strCratedBy = document.getElementById("txt_task_name_for_task_end").value;
	//alert(str);
	var icon = 'images/TASK.png'
	var msgPopup = "END DATE TODAY !!!!\nTask ID : " + strTaskId + "\n";
	var msg2 = "| Task Assigned To : " + strAssignedTo;
	var msg3 = "| Task Name : " + strCratedBy;	
		var notification = new Notification("Dahotre & Dahotre",{ icon: 'images/TASK.png', body: msgPopup+"  "+msg2 + "\n" + msg3} );

   // var a = window.webkitNotifications.createNotification(icon, 'Dahotre & Dahotre Welcomes', msgPopup + "\n" + msg2 + "\n" + msg3);
	a.show();
		setTimeout(function(){
        a.cancel();
        }, '15000');
		
 // } else if (options.notificationType == 'html') {
//	var url = 'https://www.google.co.in/';
//    return window.webkitNotifications.createHTMLNotification(url).show();
  }
}

/////////////////////////////////////////end of pop up on target end date////////////////////////////////////////////////



//////////////////////////////////////////////pop on execute schedule///////////////////////////////////////////////////////
//function notificationScheduleRun()
//{
//
//if (window.webkitNotifications.checkPermission() == 0) { // 0 is PERMISSION_ALLOWED
//    // function defined in step 2
//    createNotificationInstanceScheduleRun({ notificationType: 'simple' });
//  }
// else {
//        window.webkitNotifications.requestPermission();
//      }
//}
//

function createNotificationInstanceScheduleRun(options) {
{
 // if (options.notificationType == 'simple') {
    var strTaskId = document.getElementById("txt_schedule_id").value;	
	var strScheduleName = document.getElementById("txt_schedule_name").value;
	//alert(str);
	var msgPopup = "Schedule ID : " + strTaskId + "\n";
	var msg2 = "| Schedule Name : " + strScheduleName;
	var notification = new Notification("Dahotre & Dahotre",{ icon: 'images/SCHEDULAR.png', body: msgPopup+"  "+msg2} );
   // var a = window.webkitNotifications.createNotification('images/SCHEDULAR.png', 'Dahotre & Dahotre Welcomes', msgPopup + "\n" + msg2);
	a.show();
		setTimeout(function(){
        a.cancel();
        }, '15000');
		
 // } else if (options.notificationType == 'html') {
//	var url = 'https://www.google.co.in/';
//    return window.webkitNotifications.createHTMLNotification(url).show();
  }
}

/////////////////////////////////////////end of pop on execute schedule///////////////////////////////////////////////

//////////////////////////////////////////////for task complete///////////////////////////////////////////////////////
//function notificationTaskComplete()
//{
//
//
//if (window.webkitNotifications.checkPermission() == 0) { // 0 is PERMISSION_ALLOWED
//    // function defined in step 2
//    createNotificationInstanceTaskComplete({ notificationType: 'simple' });
//  }
// else {
//        window.webkitNotifications.requestPermission();
//      }
//}

function createNotificationInstanceTaskComplete(options) {
{
 // if (options.notificationType == 'simple') {
 
    var strReassignedTo = document.getElementById("txt_assigned_to").value;
    var strTaskId = document.getElementById("txt_task_id").value;	
	var strCratedBy = document.getElementById("txt_task_name").value;
	//alert(str);
	var icon = 'images/TASK.png'
	var msgPopup = "Task ID : " + strTaskId + "\n";
	var msg2 = "| Task Completed By : " + strReassignedTo;
	var msg3 = "| Task Name : " + strCratedBy;	
		var notification = new Notification("Dahotre & Dahotre",{ icon: 'images/TASK.png', body: msgPopup+"  "+msg2+ "\n" + msg3} );

   // var a = window.webkitNotifications.createNotification(icon, 'Dahotre & Dahotre Welcomes', msgPopup + "\n" + msg2 + "\n" + msg3);
	a.show();
		setTimeout(function(){
        a.cancel();
        }, '15000');
		
 // } else if (options.notificationType == 'html') {
//	var url = 'https://www.google.co.in/';
//    return window.webkitNotifications.createHTMLNotification(url).show();
  }
}

/////////////////////////////////////////end of pop up on complete task////////////////////////////////////////////////


//////////////////////////////////////////////pop on notice display///////////////////////////////////////////////////////
//function notificationDisplayNotice()
//{
//
//if (window.webkitNotifications.checkPermission() == 0) { // 0 is PERMISSION_ALLOWED
//    // function defined in step 2
//    createNotificationInstanceDisplayNotice({ notificationType: 'simple' });
//  }
// else {
//        window.webkitNotifications.requestPermission();
//      }
//}

function createNotificationInstanceDisplayNotice(options) {
{
  //if (options.notificationType == 'simple') {
    var strNoticeID = document.getElementById("notice_id").value;
    var strSubject = document.getElementById("subject").value;	
	//alert(str);
	var icon = 'images/notice.png'
	var msgPopup = "Notice ID : " + strNoticeID + "\n";
	var msg2 = "| Subject : " + strSubject;
	var notification = new Notification("Dahotre & Dahotre",{ icon: 'images/notice.png', body: msgPopup+"  "+msg2} );
   // var a = window.webkitNotifications.createNotification(icon, 'Dahotre & Dahotre Welcomes', msgPopup + "\n" + msg2);
	a.show();
		setTimeout(function(){
        a.cancel();
        }, '15000');
		
 // } else if (options.notificationType == 'html') {
//	var url = 'https://www.google.co.in/';
//    return window.webkitNotifications.createHTMLNotification(url).show();
  }
}

/////////////////////////////////////////end of pop up on notice display////////////////////////////////////////////////

//Notification for Inward//////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//function notification3()
//{
//
//
//if (window.webkitNotifications.checkPermission() == 0) { // 0 is PERMISSION_ALLOWED
//   //  function defined in step 2
//    createNotificationInstance3({ notificationType: 'simple' });
//  }
// else {
//        window.webkitNotifications.requestPermission();
//      }
//}


function createNotificationInstance_outward(options) {
{

 // if (options.notificationType == 'simple') {
//alert("In if");
    var strGiver = document.getElementById("txt_giver_name").value;
	var strClient = document.getElementById("txt_cust_name_one").value;
	var icon = 'images/outward.png'
	
	/*if(strClienttype == 'Client Visit')
	{
	  var icon = 'images/Customer_Male_Light.png'
	}
	if(strClienttype == 'By Incoming Email')
	{
	  var icon = 'images/by_incoming_Email.png'
	}
     
	 if(strClienttype == 'By Outgoing Email')
	{
	  var icon = 'images/by_outgoing_Email.png'
	}
	 if(strClienttype == 'By Incoming Phone')

	{
	  var icon = 'images/by_incoming_Phone.png'
	}
	if(strClienttype == 'By Outgoing Phone')
	{
	  var icon = 'images/by_outgoing_Phone.png'
	}*/
	
	var msgPopup = "Giver : " + strGiver + " ";
	//var msg2 = "| Client : " + strClient + " | Department : " + strDepartment;
	var msg2 = "| Client : " + strClient

	//alert("After variables"+msgPopup+" "+msg2);
	var notification = new Notification("Dahotre & Dahotre",{ icon: 'images/outward.png', body: msgPopup+"  "+msg2} );

 //  var a = window.webkitNotifications.createNotification(icon, "Dahotre & Dahotre Welcomes", msgPopup+"  "+msg2).show();
//var a =  window.webkitNotifications.createNotification("", "Notification title", "Notification text!");
	a.show();

		setTimeout(function(){
        a.cancel();
        }, '15000');
//alert("Here");
//window.webkitNotifications.createNotification("", "Notification title", "Notification text!").show();
		
  //} else if (options.notificationType == 'html') {
//	var url = 'https://www.google.co.in/';
//    return window.webkitNotifications.createHTMLNotification(url).show();
  }
}


//Notification for Task assign//////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//function notification4()
//{
//
//
//if (window.webkitNotifications.checkPermission() == 0) { // 0 is PERMISSION_ALLOWED
//   //  function defined in step 2
//    createNotificationInstance4({ notificationType: 'simple' });
//  }
// else {
//        window.webkitNotifications.requestPermission();
//      }
//}


function createNotificationInstance_task_assigned(options) {
{

 // if (options.notificationType == 'simple') {
//alert("In if");
    var strAssignedTo = document.getElementById("txt_assigned_to").value;
	var icon = 'images/outward.png'
	
	
	var msgPopup = "Assigned To : " + strAssignedTo + " ";
	
	var notification = new Notification("Dahotre & Dahotre",{ icon: 'images/outward.png', body: msgPopup} );

  // var a = window.webkitNotifications.createNotification(icon, "Dahotre & Dahotre Welcomes", msgPopup).show();
//var a =  window.webkitNotifications.createNotification("", "Notification title", "Notification text!");
	a.show();

		setTimeout(function(){
        a.cancel();
        }, '15000');
//alert("Here");
//window.webkitNotifications.createNotification("", "Notification title", "Notification text!").show();
		
 // } else if (options.notificationType == 'html') {
//	var url = 'https://www.google.co.in/';
//    return window.webkitNotifications.createHTMLNotification(url).show();
  }
}

 
</script>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Pop Up Page</title>
</head>

<!--body onload="JavaScript:AutoRefresh(30000);"-->
<body onload="JavaScript:AutoRefresh(30000);">
<div id="timediv">
<?php 

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//For Client Token

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

$timediff = 0;
$sql = mysql_query("select * from client_info order by in_time DESC");
$row = mysql_fetch_assoc($sql);
{
  $time = time();
  $timediff = $time - $row['in_time'];
  $tempcount = $row['temp_count'];
  $intime = $row['in_time'];
  $token_no = $row['token_no'];
  $visitor_name = $row['visitors_name'];
  $client_name = $row['client_name'];
  $dept = $row['department'];
  $client_type=$row['client_type'];
  $time_for_log = $row['in_time'];
}
?>
<input type="text" name="txt_visitor_name" id="txt_visitor_name" value="<?php echo $visitor_name; ?>" style="display:none" />
<input type="text" name="txt_client_name" id="txt_client_name" value="<?php echo $client_name; ?>" style="display:none" />
<input type="text" name="txt_client_type" id="txt_client_type" value="<?php echo $client_type ?>" style="display:none" />
<?php

$m1 = mysql_query("select * from dept where dept_no='$dept'");
$rm1 = mysql_fetch_assoc($m1);
{
$dept_name = $rm1['dept_name'];
?>
<input type="text" name="txt_department" id="txt_department" value="<?php echo $rm1['dept_name']; ?>" style="display:none" />
<?php
}
?>
<?php
//echo $timediff; 
if($timediff > 1 && $timediff < 30)
{
 echo "Timedifference found";
 if($tempcount == 0)
 { 
    //echo('<meta http-equiv="refresh" content="1">');
	sleep(5);  
    $sql2 = mysql_query("update client_info set temp_count='1' where token_no='$token_no'");
	
	$dateFile = "log/".date('d-m-Y').".txt";

    $dataString = $client_name ."|". $dept_name ."|".$client_type."|" ." "."|". 'Client Token'."|". $time_for_log."\n";
    $fWrite = fopen($dateFile,"a");
    $wrote = fwrite($fWrite, $dataString);
    fclose($fWrite);
    print "File created and written to";
 }
  
 //echo $timediff;  
  //header( "refresh:15;url=page.php" );
  ////echo '<script type="text/javascript">notification();</script>'; 
  $str = "client_info";
  echo '<script type="text/javascript">notifyMe("clientToken");</script>'; 

}
else
{
  //echo $timediff;
  echo "No client added currently";
}






////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//For Memo

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//echo $_SESSION['user_role'];

if(isset($_SESSION['user_role']))
{
if(($_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager') || $_SESSION['user_role'] == 'Admin')
{
$timediff = 0;
$issued_to='';
$created_by='';

$sql = mysql_query("select * from memo_details order by in_time DESC");
$row = mysql_fetch_assoc($sql);
{
  $time = time();
  $timediff = $time - $row['in_time'];
  $tempcount = $row['temp_count'];
  $issued_to = $row['issued_to'];
  $created_by = $row['created_by'];
  $dept = $row['created_by_department'];
  $memo_code = $row['memo_code'];
  $client_code = $row['client_code'];
  $time_for_log = $row['in_time'];
}


$sql1 = mysql_query("select * from emp where emp_no='$issued_to'");
$row1 = mysql_fetch_assoc($sql1);
$emp_name = $row1['emp_name'];
?>
<input type="text" name="txt_issued_to" id="txt_issued_to" value="<?php echo $row1['emp_name']; ?>" style="display:none" />
<?php
$sql2 = mysql_query("select * from emp where emp_no='$created_by'");
$row2 = mysql_fetch_assoc($sql2);

?>
<input type="text" name="txt_created_by" id="txt_created_by" value="<?php echo $row2['emp_name']; ?>" style="display:none" />
<?php
$m1 = mysql_query("select * from dept where dept_no='$dept'");
$rm1 = mysql_fetch_assoc($m1);
$dept_name=$rm1['dept_name'];
?>

<?php
$client_name = mysql_query("select cust_name from customer_master where cust_code='$client_code'");
$row_client_name = mysql_fetch_assoc($client_name);
$cust_name=$row_client_name['cust_name'];
?>
<input type="text" name="txt_department" id="txt_department" value="<?php echo $rm1['dept_name']; ?>" style="display:none" />
<?php
if($timediff > 1 && $timediff < 30)
{

 if($tempcount == 0)
 { 
    //echo('<meta http-equiv="refresh" content="1">');
	sleep(5);  
    $sql2 = mysql_query("update memo_details set temp_count='1' where memo_code='$memo_code'");
	
	$dateFile = "log/".date('d-m-Y').".txt";

    $dataString = $cust_name ."|". $dept_name ."|".""."|".$row1['emp_name']."|".'Memo'."|". $time_for_log."\n";
	
    
    $fWrite = fopen($dateFile,"a");
    $wrote = fwrite($fWrite, $dataString);
    fclose($fWrite);
    print "file created and written to";
	
 }
  
  //echo '<script type="text/javascript">notification1();</script>'; 
  echo '<script type="text/javascript">notifyMe("Memo");</script>'; 

}
else
{
  echo "\nNo Memo added currently";
}
}
//////////////////////////////////////////// To Display Memo Pop Up for issued to person //////////////////////////////////////
else
{
$timediff = 0;
$issued_to='';
$created_by='';

$sql = mysql_query("select * from memo_details order by in_time DESC");
$row = mysql_fetch_assoc($sql);
{
  $time = time();
  $timediff = $time - $row['in_time'];
  $tempcount = $row['temp_count'];
  $issued_to = $row['issued_to'];
  $created_by = $row['created_by'];
  $dept = $row['created_by_department'];
  $memo_code = $row['memo_code'];
}


$sql1 = mysql_query("select * from emp where emp_no='$issued_to'");
$row1 = mysql_fetch_assoc($sql1);
?>
<input type="text" name="txt_issued_to" id="txt_issued_to" value="<?php echo $row1['emp_name']; ?>" style="display:none" />
<?php
$sql2 = mysql_query("select * from emp where emp_no='$created_by'");
$row2 = mysql_fetch_assoc($sql2);
?>
<input type="text" name="txt_created_by" id="txt_created_by" value="<?php echo $row2['emp_name']; ?>" style="display:none" />
<?php
}
$m1 = mysql_query("select * from dept where dept_no='$dept'");
while($rm1 = mysql_fetch_assoc($m1))
{
?>
<input type="text" name="txt_department" id="txt_department" value="<?php echo $rm1['dept_name']; ?>" style="display:none" />
<?php
if($timediff > 1 && $timediff < 30)
{
 if($_SESSION['emp_number'] == $issued_to)
 {
 if($tempcount == 0)
 { 
   // echo('<meta http-equiv="refresh" content="1">');
	sleep(5);  
    $sql2 = mysql_query("update memo_details set temp_count='1' where memo_code='$memo_code'");
 }
  
  echo '<script type="text/javascript">notification1();</script>'; 
}

}
else
{
  echo "\nNo Memo added currently";
}

}
}?>
<?php
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//For inward////////////////////////////////////
$timediff = 0;
$sql = mysql_query("select * from inward_record order by in_time DESC");
$row = mysql_fetch_assoc($sql);
{
  $time = time();
  $timediff = $time - $row['in_time'];
  $tempcount = $row['temp_count'];
  $intime = $row['in_time'];
  $inward_no = $row['inward_no'];
  $reciver_name = $row['reciver'];
  $client_name = $row['cust_code'];
  $time_for_log =$row['in_time'];
 
}
?>
<input type="text" name="txt_inward_no" id="txt_inward_no" value="<?php echo $inward_no; ?>" style="display:none" />
<?php
$m1 = mysql_query("select * from emp where emp_no='$reciver_name'");
$rm1 = mysql_fetch_assoc($m1);
$dept_no = $rm1['dept_no'];
$recvier_name =$rm1['emp_name'];
?>
<input type="text" name="txt_reciver_name" id="txt_reciver_name" value="<?php echo $rm1['emp_name']; ?>" style="display:none" />
<?php
$m1 = mysql_query("select * from customer_master where cust_code='$client_name'");
$rm1 = mysql_fetch_assoc($m1);
?>
<input type="text" name="txt_cust_name" id="txt_cust_name" value="<?php echo $rm1['cust_name']; ?>" style="display:none" />

<?php
$dept = mysql_query("select dept_name from dept where dept_no='$dept_no'");
$row_dept = mysql_fetch_assoc($dept);
?>



<?php
if($timediff > 1 && $timediff < 30)
{

 if($tempcount == 0)
 { 
   // echo('<meta http-equiv="refresh" content="1">');
	sleep(5);  
    $sql2 = mysql_query("update inward_record set temp_count='1' where inward_no='$inward_no'");
	
	$dateFile = "log/".date('d-m-Y').".txt";

    $dataString = $rm1['cust_name'] ."|". $row_dept['dept_name'] ."|".""."|".$recvier_name."|".'Inward'."|". $time_for_log."\n";

    $fWrite = fopen($dateFile,"a");
    $wrote = fwrite($fWrite, $dataString);
    fclose($fWrite);
    print "File created and written to";
 }
  
 //echo $timediff;  
  //header( "refresh:15;url=page.php" );
 // echo '<script type="text/javascript">notification2();</script>'; 
echo '<script type="text/javascript">notifyMe("Inward");</script>'; 
}
else
{
  echo "No Inward added currently";
}
?>

<?php
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//For Outward Record////////////////////////////////////
$timediff = 0;
$sql = mysql_query("select * from outward_record order by in_time DESC");
$row = mysql_fetch_assoc($sql);
{
  $time = time();
  $timediff = $time - $row['in_time'];
  $tempcount = $row['temp_count'];
  $intime = $row['in_time'];
  $outward_no = $row['outward_no'];
  $giver_name = $row['giver'];
  $client_name = $row['cust_code'];
  $time_for_log = $row['in_time'];
}
?>
<input type="text" name="txt_outward_no" id="txt_outward_no" value="<?php echo $outward_no; ?>" style="display:none" />
<?php
$m1 = mysql_query("select * from emp where emp_no='$giver_name'");
$rm1 = mysql_fetch_assoc($m1);
$dept_no_outward =$rm1['dept_no'];
$giver_name =$rm1['emp_name'];
?>
<input type="text" name="txt_giver_name" id="txt_giver_name" value="<?php echo $rm1['emp_name']; ?>" style="display:none" />
<?php
$m1 = mysql_query("select * from customer_master where cust_code='$client_name'");
$rm1 = mysql_fetch_assoc($m1);
?>
<?php
$dept_outward = mysql_query("select dept_name from dept where dept_no='$dept_no_outward'");
$row_dept_name_outward = mysql_fetch_assoc($dept_outward);
$dept_name_outward =$row_dept_name_outward['dept_name'];
?>
<input type="text" name="txt_cust_name_one" id="txt_cust_name_one" value="<?php echo $rm1['cust_name']; ?>" style="display:none" />
<?php


if($timediff > 1 && $timediff < 30)
{

 if($tempcount == 0)
 { 
    //echo('<meta http-equiv="refresh" content="1">');
	sleep(5);  
    $sql2 = mysql_query("update outward_record set temp_count='1' where outward_no='$outward_no'");
	
	$dateFile = "log/".date('d-m-Y').".txt";

    $dataString = $rm1['cust_name'] ."|". $dept_name_outward ."|".""."|".$giver_name."|".'Outward'."|". $time_for_log."\n";
	
    
    $fWrite = fopen($dateFile,"a");
    $wrote = fwrite($fWrite, $dataString);
    fclose($fWrite);
    print "File created and written to";
 }
  
 //echo $timediff;  
  //header( "refresh:15;url=page.php" );
  //echo '<script type="text/javascript">notification3();</script>'; 
echo '<script type="text/javascript">notifyMe("Outward");</script>'; 

}
else
{
  echo "No Outward added currently";
}
?>



<?php

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//For Task Assign
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$timediff = 0;

$sql = mysql_query("select * from task_master order by intime DESC");
$row = mysql_fetch_assoc($sql);
{
  $time = time();
  $timediff = $time - $row['intime'];
  $assigned_to = $row['assigned_to'];
  $tempcount = $row['tempcount'];
  $task_id = $row['task_id'];
  $cust_code = $row['cust_code'];
  $task_id_from_tasks = $row['task_id_from_tasks'];
  $time_for_log = $row['task_id_from_tasks']; 
  $time_for_log = $row['intime']; 
}
?>
<?php
$sq_emp = mysql_query("select * from emp where emp_no='$assigned_to'");
$r_emp = mysql_fetch_assoc($sq_emp);
$task_assigned_to = $r_emp['emp_name'];
$task_dept_no = $r_emp['dept_no'];

?>

<?php
$sq_cust_name = mysql_query("select cust_name from customer_master where cust_code='$cust_code'");
$r_cust_name = mysql_fetch_assoc($sq_cust_name);
$task_cust_name = $r_cust_name['cust_name'];

$sq_task = mysql_query("select task_name from tasks where task_id='$task_id_from_tasks'");
$r_task = mysql_fetch_assoc($sq_task);
$task_name = $r_task['task_name'];

$sq_dept_name = mysql_query("select dept_name from dept where dept_no='$task_dept_no'");
$r_dept_name = mysql_fetch_assoc($sq_dept_name);
$task_dept_name = $r_dept_name['dept_name'];


?>
<input type="text" name="txt_assigned_to" id="txt_assigned_to" value="<?php echo $r_emp['emp_name']; ?>" style="display:none" />
<?php
if($timediff > 1 && $timediff < 30)
{

  if($_SESSION['emp_number'] == $assigned_to)
  {
 if($tempcount == 0)
 { 
   // echo('<meta http-equiv="refresh" content="1">');
	sleep(5);  
    $sq_update_task = mysql_query("update task_master set tempcount='1' where task_id='$task_id'");
	
	$dateFile = "log/".date('d-m-Y').".txt";

    $dataString = $task_cust_name ."|". $task_dept_name ."|".""."|".$task_assigned_to."|".'Task'."|". $time_for_log."\n";
	
    
    $fWrite = fopen($dateFile,"a");
    $wrote = fwrite($fWrite, $dataString);
    fclose($fWrite);
    print "File created and written to";
 }
  
 //echo $timediff;  
  //header( "refresh:15;url=page.php" );
  //echo '<script type="text/javascript">notification4();</script>'; 
  echo '<script type="text/javascript">notifyMe("taskAssigned");</script>'; 

  }

}
else
{
  echo "No Tasks assigned currently";
}
?>

<?php
//////////////////////////////////////////////////////pop on reassign task/////////////////////////////////////////

if(isset($_SESSION['user_role']))
{
		
		$timediff = 0;
		$assigned_to='';
		$created_by='';
		
		$sql = mysql_query("select * from task_master order by intime DESC");
		$row = mysql_fetch_assoc($sql);
		{
		  $time = time();
		  $timediff = $time - $row['intime'];
		  $tempcount = $row['tempcount'];
		  $task_id = $row['task_id'];
		  $task_id_from_tasks = $row['task_id_from_tasks'];	
		  $assigned_to=$row['assigned_to'];	  
		  $time_for_log = $row['intime'];
		}
		
		$sql1 = mysql_query("select * from emp where emp_no='$assigned_to'");
		$row1 = mysql_fetch_assoc($sql1);
		$dept_no = $row1['dept_no'];
		$task_reassign_to = $row1['emp_name'];
		?>
		<?php
		$sql1 = mysql_query("select * from emp where emp_no='$assigned_to'");
		$row1 = mysql_fetch_assoc($sql1);
		?>
		<input type="text" name="txt_assigned_to" id="txt_assigned_to" value="<?php echo $row1['emp_name']; ?>" style="display:none" />
		<?php
		$sql2 = mysql_query("select * from tasks where task_id='$task_id_from_tasks'");
		$row2 = mysql_fetch_assoc($sql2);
		if(mysql_num_rows($sql2)>0)
		{
		}
		else
		{
			$row2['task_name']=' ';
		}
		?>
		<input type="text" name="txt_task_name" id="txt_task_name" value="<?php echo $row2['task_name']; ?>" style="display:none" /> 
		<input type="text" name="txt_task_id" id="txt_task_id" value="<?php echo $task_id; ?>" style="display:none" />	
		<?php
		$sq_cust_name = mysql_query("select cust_name from customer_master where cust_code='$cust_code'");
		$r_cust_name = mysql_fetch_assoc($sq_cust_name);
		$task_cust_name = $r_cust_name['cust_name'];

		$sq_task = mysql_query("select task_name from tasks where task_id='$task_id_from_tasks'");
		$r_task = mysql_fetch_assoc($sq_task);
		$task_name = $r_task['task_name'];

		$sq_dept_name = mysql_query("select dept_name from dept where dept_no='$dept_no'");
		$r_dept_name = mysql_fetch_assoc($sq_dept_name);
		$task_dept_name = $r_dept_name['dept_name'];


?>	
		<?php
		if($timediff > 1 && $timediff < 30)
		{
			if($_SESSION['emp_number'] == $assigned_to)
			{
			
				if($tempcount == 0)
				{ 
					//echo('<meta http-equiv="refresh" content="1">');
					sleep(5);  
					$sql2 = mysql_query("update task_master set tempcount='1' where task_id='$task_id'");
					
					$dateFile = "log/".date('d-m-Y').".txt";

                    $dataString = $task_cust_name ."|". $task_dept_name ."|".""."|".$task_reassign_to."|".'Task'."|". $time_for_log."\n";
	
   					$fWrite = fopen($dateFile,"a");
   					$wrote = fwrite($fWrite, $dataString);
  					fclose($fWrite);
                    print "File created and written to";
				}
				 
				echo '<script type="text/javascript">notifyMe("TaskReassign");</script>'; 
			}
		}
		else
		{
		  echo "\nNo Task Reassigned currently";
		}
}
///////////////////////////////////////////////end of pop up on reassign////////////////////////////////////////////
?>

<?php
//////////////////////////////////////////////////////pop on execute schedule/////////////////////////////////////////
if(isset($_SESSION['user_role']))
{
		$timediff = 0;
	
		$sql = mysql_query("select * from schedule_master order by intime DESC");
		$row = mysql_fetch_assoc($sql);
		{
		  $time = time();
		  $timediff = $time - $row['intime'];
		  $tempcount = $row['tempcount'];
		  $schedule_id = $row['schedule_id'];
  		  $schedule_name = $row['name'];
		  $time_for_log = $row['intime'];
		}
		?>
		<input type="text" name="txt_schedule_id" id="txt_schedule_id" value="<?php echo $schedule_id; ?>" style="display:none" /> 
		<input type="text" name="txt_schedule_name" id="txt_schedule_name" value="<?php echo $schedule_name; ?>" style="display:none" /> 
		<?php
		if($timediff > 1 && $timediff < 30)
		{
			if($_SESSION['user_role']=='Department head' || $_SESSION['user_role']=='Manager' || $_SESSION['user_role']=='General Manager' || $_SESSION['user_role']=='Admin')
			{
				if($tempcount == 0)
				{ 
					//echo('<meta http-equiv="refresh" content="1">');
					sleep(5);  
					$sql2 = mysql_query("update schedule_master set tempcount='1' where schedule_id='$schedule_id'");
					
					$dateFile = "log/".date('d-m-Y').".txt";

                    $dataString = $schedule_name ."|". " " ."|".""."|"." "."|".'Scheduler'."|". $time_for_log."\n";
	
   					$fWrite = fopen($dateFile,"a");
   					$wrote = fwrite($fWrite, $dataString);
  					fclose($fWrite);
                    print "File created and written to";
				}

				//echo '<script type="text/javascript">notificationScheduleRun();</script>'; 
				echo '<script type="text/javascript">notifyMe("ScheduleRun");</script>'; 

			}
		}
		else
		{
		  echo "\nNo Schedule Run Currently";
		}
}
///////////////////////////////////////////////end pop on execute schedule////////////////////////////////////////////
?>
<?php
//////////////////////////////////////////////////////pop on complete task/////////////////////////////////////////
if(isset($_SESSION['user_role']))
{
		$timediff = 0;
		$assigned_to='';
		$created_by='';
		
		$sql = mysql_query("select * from task_master order by intime2 DESC");
		$row = mysql_fetch_assoc($sql);
		{
		  $time = time();
		  $timediff = $time - $row['intime2'];
		  $tempcount = $row['tempcount2'];
		  $task_id = $row['task_id'];
		  $task_id_from_tasks = $row['task_id_from_tasks'];	
		  $assigned_to=$row['assigned_to'];	  
		  $created_by=$row['created_by'];
		  $cust_code=$row['cust_code'];
		  $task_id_from_tasks = $row['task_id_from_tasks'];
		  $time_for_log = $row['intime2'];
		}
		$sql1 = mysql_query("select * from emp where emp_no='$assigned_to'");
		while($row1 = mysql_fetch_assoc($sql1))
		{
		$dept_no = $row1['dept_no'];
		$emp_name_complete_task = $row1['emp_name'];
		?>
		<input type="text" name="txt_assigned_to" id="txt_assigned_to" value="<?php echo $row1['emp_name']; ?>" style="display:none" />
		<?php
		}
		$sql2 = mysql_query("select * from tasks where task_id='$task_id_from_tasks'");
		$row2 = mysql_fetch_assoc($sql2);
		$dept_no =$row2['dept_no'];
		if(mysql_num_rows($sql2)>0)
		{
		
		}
		else
		{
			$row2['task_name']=' ';
		}
		?>
		<?php
		$sq_cust_name = mysql_query("select cust_name from customer_master where cust_code='$cust_code'");
		$r_cust_name = mysql_fetch_assoc($sq_cust_name);
		$task_cust_name = $r_cust_name['cust_name'];

		$sq_task = mysql_query("select task_name from tasks where task_id='$task_id_from_tasks'");
		$r_task = mysql_fetch_assoc($sq_task);
		$task_name = $r_task['task_name'];

		$sq_dept_name = mysql_query("select dept_name from dept where dept_no='$dept_no'");
		$r_dept_name = mysql_fetch_assoc($sq_dept_name);
		$task_dept_name = $r_dept_name['dept_name'];


?>	
		<input type="text" name="txt_task_name" id="txt_task_name" value="<?php echo $row2['task_name']; ?>" style="display:none" /> 
		<input type="text" name="txt_task_id" id="txt_task_id" value="<?php echo $task_id; ?>" style="display:none" />		
		<?php
		if($timediff > 1 && $timediff < 30)
		{
			if($_SESSION['emp_number'] == $created_by)
			{
			
				if($tempcount == 0)
				{ 
					//echo('<meta http-equiv="refresh" content="1">');
					sleep(5);  
					$sql2 = mysql_query("update task_master set tempcount2='1' where task_id='$task_id'");
					
					$dateFile = "log/".date('d-m-Y').".txt";

                    $dataString = $task_cust_name ."|". $task_dept_name ."|".""."|".$emp_name_complete_task."|".'Task'."|". $time_for_log."\n";
	
   					$fWrite = fopen($dateFile,"a");
   					$wrote = fwrite($fWrite, $dataString);
  					fclose($fWrite);
                    print "File created and written to";
				}
				 
				//echo '<script type="text/javascript">notificationTaskComplete();</script>'; 
				echo '<script type="text/javascript">notifyMe("TaskComplete");</script>'; 
			}
		}
		else
		{
		  echo "\nNo Task Completed currently";
		}
}
///////////////////////////////////////////////end pop on complete task////////////////////////////////////////////
?>
<?php
//////////////////////////////////////////////////////pop on display notice/////////////////////////////////////////
if(isset($_SESSION['user_role']))
{
		$timediff = 0;
		$assigned_to='';
		$created_by='';
		
		$sql = mysql_query("select * from notice_master order by intime DESC");
		$row = mysql_fetch_assoc($sql);
		
		  $time = time();
		  $timediff = $time - $row['intime'];
		  $tempcount = $row['tempcount'];
		  $notice_id = $row['notice_id'];
		  $subject = $row['subject'];
		  $notice_dept_id = $row['department_id'];
		  $time_for_log = $row['intime'];
		?>
		<?php 
        $sq_dept_name = mysql_query("select dept_name from dept where dept_no='$notice_dept_id'");
		$r_dept_name = mysql_fetch_assoc($sq_dept_name);
		$notice_dept_name ='';
		$notice_dept_name = $r_dept_name['dept_name'];
		?>
		<input type="text" name="notice_id" id="notice_id" value="<?php echo $row['notice_id']; ?>"  style="display:none"/>
   		<input type="text" name="subject" id="subject" value="<?php echo $row['subject']; ?>" style="display:none"/>
		<?php
		if($timediff > 1 && $timediff < 30)
		{
				if($tempcount == 0)
				{ 
					//echo('<meta http-equiv="refresh" content="1">');
					sleep(5);  
					$sql2 = mysql_query("update notice_master set tempcount='1' where notice_id='$notice_id'");
					
					$dateFile = "log/".date('d-m-Y').".txt";

                    $dataString = $subject ."|". $notice_dept_name ."|".""."|"." "."|".'Notice'."|".$time_for_log."\n";
	
   					$fWrite = fopen($dateFile,"a");
   					$wrote = fwrite($fWrite, $dataString);
  					fclose($fWrite);
                    print "File created and written to";
				}
				 
				//echo '<script type="text/javascript">notificationDisplayNotice();</script>'; 
				echo '<script type="text/javascript">notifyMe("DisplayNotice");</script>'; 
		}
		else
		{
		  echo "\nNo Notice Added currently";
		}
}
///////////////////////////////////////////////end pop on display notice////////////////////////////////////////////
?>

<?php
//////////////////////////////////////////////////////pop up target end date/////////////////////////////////////////

if(isset($_SESSION['user_role']))
{
		
		$timediff = 0;
		$assigned_to='';
		$created_by='';
		$curdate = date('Y-m-d');
		
		$sql = mysql_query("SELECT * FROM task_master WHERE target_end_date='$curdate' and task_status!='Cancelled' and task_status!='Deleted' and assigned_to='$_SESSION[emp_number]'");
while ($row = mysql_fetch_assoc($sql))
{
		  $tempcount = $row['tempcount3'];
		  $task_id = $row['task_id'];
		  $task_id_from_tasks = $row['task_id_from_tasks'];	
		  $assigned_to=$row['assigned_to'];	 
		  $cust_code=$row['cust_code']; 
		  $time_for_log = $row['intime']; 
		  
		$sql1 = mysql_query("select * from emp where emp_no='$assigned_to'");
		$row1 = mysql_fetch_assoc($sql1);
		$target_end_date_emp_name = $row1['emp_name']; 
		$dept_no = $row1['dept_no'];
		?>
		
		<?php
		$sq_cust_name = mysql_query("select cust_name from customer_master where cust_code='$cust_code'");
		$r_cust_name = mysql_fetch_assoc($sq_cust_name);
		$task_cust_name = $r_cust_name['cust_name'];

		$sq_task = mysql_query("select task_name from tasks where task_id='$task_id_from_tasks'");
		$r_task = mysql_fetch_assoc($sq_task);
		$task_name = $r_task['task_name'];

		$sq_dept_name = mysql_query("select dept_name from dept where dept_no='$dept_no'");
		$r_dept_name = mysql_fetch_assoc($sq_dept_name);
		$task_dept_name = $r_dept_name['dept_name'];


?>	
		<input type="text" name="txt_assigned_to_for_task_end" id="txt_assigned_to_for_task_end" value="<?php echo $row1['emp_name']; ?>" style="display:none" />
		<?php
		$sql2 = mysql_query("select * from tasks where task_id='$task_id_from_tasks'");
		$row2 = mysql_fetch_assoc($sql2);
		if(mysql_num_rows($sql2)>0)
		{
		}
		else
		{
			$row2['task_name']=' ';
		}
		?>
		<input type="text" name="txt_task_name_for_task_end" id="txt_task_name_for_task_end" value="<?php echo $row2['task_name']; ?>" style="display:none" /> 
		<input type="text" name="txt_task_id_for_task_end" id="txt_task_id_for_task_end" value="<?php echo $task_id; ?>" style="display:none" />		
		<?php
				//echo $row['tempcount3'];
				if($row['tempcount3']=='0')
				{ 
			
					echo('<meta http-equiv="refresh" content="1">');
					$sq_update_task_master = mysql_query("update task_master set tempcount3='1' where task_id='$task_id' and tempcount3='0'");
					
					$dateFile = "log/".date('d-m-Y').".txt";

                    $dataString = $task_cust_name ."|". $task_dept_name ."|".""."|".$target_end_date_emp_name."|".'Task'."|".$time_for_log."\n";
	
   					$fWrite = fopen($dateFile,"a");
   					$wrote = fwrite($fWrite, $dataString);
  					fclose($fWrite);
                    print "File created and written to";
					
					?>
					
					<!--<input type="button" name="button" value="popup" onclick="notificationTaskEndDate();" /> -->
					<?php 
					//echo '<script type="text/javascript">notificationTaskEndDate();</script>';
					echo '<script type="text/javascript">notifyMe("TaskEndDate");</script>';
				}
				
				
				
				
}		

}
///////////////////////////////////////////////end of pop up target end date////////////////////////////////////////////
//echo time();

?>
</div>

</body>
</html>
