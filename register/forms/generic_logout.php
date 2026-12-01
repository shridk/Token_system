<html>
<head>
<script type="text/javascript">
function show_pending_tokens()
{
$.get('show_pending_tokens.php', function(data) { 
     //alert();
	 if(data == 0)
	 {
	   window.open('../../index.php', '_self', false);
	 }
	 else
	 {
	   alert("Number of Pending Tokens:"+data+"\n\nPlease Complete Pending Tokens");
	 }
	 
});
}
</script>
</head>
<body>
 <form name="frm_logout" id="frm_logout" method="post" action="../../index.php">
								<table><tr><td width="950" valign="top">
                                <h1 class="art-logo-name"><a href="./index.html">Dahotre &amp; Dahotre</a></h1>
                                <h2 class="art-logo-text">CHARTERED ACCOUNTANTS</h2>
												
						        </td>
							<td width="200" style="text-align:left" valign="bottom">
							<font face="Times New Roman, Times, serif" size="+1" color="#E87640">
							<?php
						  
						  
						   echo $_SESSION['txt_login_name'];
						  ?></font> <input type="button" name="btn_logout" id="btn_logout" value="Logout"  style="background-color:#FF9966" onClick="show_pending_tokens()" /><!--<a href="change_password.php">Change Password</a> -->
						 </td></tr></table>
						 </form>
</body>


</html>