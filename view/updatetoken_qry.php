<?php include("../model/Model.php"); ?>
<html>
<body>
<?php
$client=$_GET['id1'];
$token_type=$_GET['id2'];
$attended_by=$_GET['id3'];
$qry="select * from client_info where";
if($client!='All')
{ $qry=$qry." client_name='".$client."'";}
else
{ $qry=$qry." 1 ";}
if($token_type!='All')
{ $qry=$qry." and client_type='".$token_type."'";}
else
{ $qry=$qry." and 1 ";}
if($attended_by!='All')
{ $qry=$qry." and attended_by='".$attended_by."'";}
else
{ $qry=$qry." and 1 ";}
$qry=$qry." and status!='Complete'";
$qry=$qry." order by in_time desc";
//echo "query=".$qry;
?>
<tr><td width="182"><label><b> Select Token Number:</b></label></td><td width="560">
<select name="txt_token_no" id="txt_token_no" style="width:250px">
<option value='select'>Select</option>
<?php
$result = mysql_query("$qry");
while($row = mysql_fetch_assoc($result)) 
{
$res_attented_by = mysql_fetch_assoc(mysql_query("select emp_name as attended_by_name from emp where emp_no='$row[attended_by]'"));
echo "<option value='$row[token_no]'>$row[token_no] - $row[client_name] - $res_attented_by[attended_by_name]</option>";
//print_r($row);
}
?>
</select>
</td></tr>
</body>
</html>