<?php
include('../model/Model.php');
$id = $_GET['id'];
//$sq_daily_recovery = mysql_query("select * from daily_recovery_register where drr_no='$id'");
$sql=mysql_query("SELECT * from petty_cash_cum_daily_recovery_register where pccdrr_no='$_GET[id]'");
while($row = mysql_fetch_assoc($sql))
{  //print_r($row);
  ?>
  <!--
  <table align="center" width="950">
  
  <tr><td>Other Expenses</td></tr>
  <tr><td></td></tr>
  
  </table> -->

<?php
}
//if($_SESSION['user_role'] !='Employee')
//{
?>
<tr><td colspan="9">
<form action="update_petty_cash_cum_daily_recovery_register.php" method="post" name="update_petty_cash_form_dashboard" id="update_petty_cash_form_dashboard">
<input type="text" name="cmb_pccdrr_no" id="cmb_pccdrr_no" value="<?php echo $id; ?>" style="display:none"/>
<center><input type="submit" name="btn_goto_update_petty_cash_dashoboard" id="btn_goto_update_petty_cash_dashoboard" value="Goto Update" /></center>
</form>
</td></tr>
<?php
//}
?>
