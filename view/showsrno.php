
<html>
<body>

<?php
$id = $_GET['id'];
?>
<?php 
include("../model/Model.php");
$count = 0;
$sq1 = mysql_query("select * from cust_group where group_no='$id'");
while($rq1 = mysql_fetch_assoc($sq1))
{
  $count = $count + 1;
}

$count = $count + 1;

?>

<input type="text" name="txt_sir_no1" id="txt_sir_no1" value="<?php echo $count; ?>" />
</body>
</html>
