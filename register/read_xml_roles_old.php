<?php mysql_connect('localhost', 'root', 'xampp123') or DIE ("Unable to connect to Database Server");
mysql_select_db('client_token_appdb') or DIE ("Could not select database");
 ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>

</head>

<body>
<?php
if(!isset($_SESSION))
session_start();

class roles_xml 
{

//////
function displaylinks()
{
	$features = array();
	$links = array();
	$loc = array();
	$parent = array();
	$priority = array();
	$buf_parent = '';
	
	$sq1 = mysql_query("select * from roles where role='$_SESSION[user_role]' order by parent_feature");
	while($r1 = mysql_fetch_assoc($sq1))
	{	
	 if($buf_parent != $r1['parent_feature'])
	 {
	  $sq = mysql_query("select * from roles where role='$_SESSION[user_role]' and parent_feature='$r1[parent_feature]' order by priority");
	  while($r = mysql_fetch_assoc($sq))
	   {
   			array_push($features, $r['feature']);
			array_push($links, $r['link']);
			array_push($loc, $r['location']);
			array_push($parent, $r['parent_feature']);
			array_push($priority, $r['priority']);
		}
		$buf_parent = $r1['parent_feature'];
	  }
	}
?>
 <ul class="art-vmenu">
<?php
$feature_len = sizeof($features);
$parent_len = sizeof($parent);
$count = 0;

$buf = '';
for($i=0;$i<$feature_len;$i++)
{
if($parent[$i]!=$buf)
{
//$loc[$i] = str_replace(">", "\\", $loc[$i]);

?>
	<li>
	<?php
		if ($features[$i]=='Memo')
		{
						$res_created_by_me_count=(mysql_fetch_assoc(mysql_query("select count(*) from memo_details where created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')")));
		$res_issued_to_me_count=(mysql_fetch_assoc(mysql_query("select count(*) from memo_details where issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')")));
		$issued_to_me=$res_issued_to_me_count['count(*)'];
		$created_by_me=$res_created_by_me_count['count(*)'];

		?>
		<a href="<?php echo $loc[$i].$links[$i]; ?>" title="<?php  echo "Issued:".$issued_to_me." Created:".$created_by_me; ?>"><?php echo $features[$i]; ?>
		<?php
		if($_SESSION['user_role'] == 'Manager')
		{
		$qry=mysql_query("select count(*) from memo_details where status='Completed' or (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')) or (issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')) or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00')");
		}
		else if($_SESSION['user_role'] == 'Admin')
		{
		$qry=mysql_query("select count(*) from memo_details where status='Approved' or (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')) or (issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')) or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00')");
		}
		else
		{
		$qry=mysql_query("select count(*) from memo_details where (created_by='$_SESSION[emp_number]' and (status='Created' or status='Memo Task Done')) or (issued_to='$_SESSION[emp_number]' and (status='Created' or status='Seen')) or (cc_1='$_SESSION[emp_number]' and seen_date_cc_1='0000-00-00') or (cc_2='$_SESSION[emp_number]' and seen_date_cc_2='0000-00-00') or (cc_3='$_SESSION[emp_number]' and seen_date_cc_3='0000-00-00')");
		}
		$res=(mysql_fetch_assoc($qry));
		 echo $res['count(*)']>0 ? "(<blink><b><font color='red'>".$res['count(*)']."</font></b></blink>)" : "";
		
		}
		else
		{ ?>
		<a href="#"><?php echo $features[$i]; ?>
		<?php
		}
	?></a>

	<ul>
	  <?php
	  
		for($s=0;$s<$parent_len;$s++)
		{
		  if($parent[$i] == $parent[$s])
		  {
		    if($priority[$i] != $priority[$s])
			{
		    $count = $count + 1;
			}
		  }
		}
		
	   		for($k=0;$k<$count;$k++)
	   		{	
			//$loc[$i] = str_replace(">", "\\", $loc[$i]);	
			$i = $i + 1;
	  		?>
				<li><a href="../view/<?php echo $loc[$i].$links[$i]; ?>"><?php echo $features[$i]; ?></a></li>
			<?php
				//$i = $i + 1;
			}

		$i = $i - $count;
		$count = 0;

		?>	
	</ul>
	</li>
<?php
$buf = $parent[$i];
}
}
?>
</ul>
<?php
}
//////

}


//$link = new roles_xml();
//$link->displaylinks();


?>
</body>
</html>


