<html>
<head>
<script type="text/javascript">
function show_pending_tokens()
{
$.get('show_pending_tokens.php', function(data) { 
     //alert();
	var d = data.split("|");
	
	 if(d[0] != 0)
	 {
	   alert("Number of Pending Tokens: "+d[0]+"\nPlease Complete Pending Tokens");
	 }
	 else if(d[1] != 'completed')
	 {
	   alert("Plz Complete Your Today's Timesheet");
	 }
	 else
	 {
	   window.open('../index.php', '_self', false);
	 }
	 
	 
});
 
}


</script>
</head>
<body>
 <form name="frm_logout" id="frm_logout" method="post" action="#">
								<table><tr><td width="950" valign="top">
                                <h1 class="art-logo-name"><a href="./index.html">Dahotre &amp; Dahotre</a></h1>
                                <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
												
						        </td>
							<td width="200" style="text-align:left" valign="bottom">
							<font face="Times New Roman, Times, serif" size="+1" color="#E87640">
							<?php
						  
						  
						   echo $_SESSION['txt_login_name'];
						  ?></font> <input type="button" name="btn_logout" id="btn_logout" value="Logout"  style="background-color:#FF9966" onClick="show_pending_tokens();" /><!--<a href="change_password.php">Change Password</a> -->
						 </td></tr></table>
						 </form>
</body>


</html>