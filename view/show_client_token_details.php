<?php
include('../model/Model.php');
include("generic_approve_manager.php");
$id = $_GET['id'];
?>

<form name="frm_client_token" id="frm_client_token" method="post" action="#">
<input type="text" name="txt_token_no" id="txt_token_no" value="<?php echo $id; ?>" style="display:none"/> <!--to pass memo_code -->
<table>

<?php

$sq = mysql_query("select * from client_info where token_no='$id'");
$row=mysql_fetch_assoc($sq);

$client_type = $row['client_type'];
//echo "Client Type : ".$client_type ;


echo "<tr><th>Field </th><th>Details</th><tr>";
echo "<tr><td width='30%' align='center'>Token Number</td><td>".$row['token_no']."</td></tr>";
echo "<tr><td width='30%' align='center'>Client Type </td><td>".$row['client_type']."</td></tr>";
echo "<tr><td width='30%' align='center'>Temp Count </td><td>".$row['temp_count']."</td></tr>";
echo "<tr><td width='30%' align='center'>Office Remark</td><td>".$row['office_remark']."</td></tr>";
echo "<tr><td width='30%' align='center'>Vat Register </td><td>".$row['vat_reg']."</td></tr>";
echo "<tr><td width='30%' align='center'>Income Tax Return</td><td>".$row['income_tax_return']."</td></tr>";
//echo "<tr><td width='30%' align='center'>Vat Register </td><td>".$row['vat_reg']."</td></tr>";
echo "<tr><td width='30%' align='center'>Shopact Cancellation</td><td>".$row['shopact_cancellation']."</td></tr>";
echo "<tr><td width='30%' align='center'>Shopact Renewal</td><td>".$row['shopact_renewal']."</td></tr>";
echo "<tr><td width='30%' align='center'>Shopact Register</td><td>".$row['shopact_reg']."</td></tr>";
echo "<tr><td width='30%' align='center'>Pan Register</td><td>".$row['pan_reg']."</td></tr>";
echo "<tr><td width='30%' align='center'>Tan Register</td><td>".$row['tan_reg']."</td></tr>";
echo "<tr><td width='30%' align='center'>Client Replay</td><td>".$row['client_replay']."</td></tr>";
echo "<tr><td width='30%' align='center'>Email Id</td><td>".$row['email']."</td></tr>";
echo "<tr><td width='30%' align='center'>Mobile Number</td><td>".$row['mob_no']."</td></tr>"; 
echo "<tr><td  width='30%' align='center'>Contact Number</td><td>".$row['contact_no']."</td></tr>";

?>
<?php
if($row['status']=='Complete')
{
?>
<tr><td colspan="2" align="center" width="940"><center><?php generic_approve_authorize('client_info','token_no',$id); ?></center></td></tr>
<?php
}
?>
</table>
</form>
<!--<div id="error"></div>
<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/jquery.js"></script> 
 -->