<?php
include('../model/Model.php');
$id = $_GET['id'];

echo "<table>";

$sq5 = mysql_query("select * from courier_details where courier_code='$id'");

$row=mysql_fetch_assoc($sq5);
echo "<tr><th> Content No. </th><th>Content</th><tr>";
echo "<tr><td width='30%' align='center'>1</td><td>".$row['content_1']."</td></tr>";
echo "<tr><td>2</td><td>".$row['content_2']."</td></tr>";
echo "<tr><td>3</td><td>".$row['content_3']."</td></tr>";
echo "<tr><td>4</td><td>".$row['content_4']."</td></tr>";
echo "<tr><td>5</td><td>".$row['content_5']."</td></tr>";
echo "<tr><td colspan='2'>"?>
      <form action='courier_details_update.php' method='post' name='frm_select_update_courier' id='frm_select_update_courier'>
      <input type="text" name="cmb_courier" id="cmb_courier" value="<?php echo $id; ?>" style="display:none"/>
	  <center><input type="submit" name="btn_goto_update_courier" id="btn_goto_update_courier" value="Goto Update" /></center>
</form>
<?php 
echo "</td></tr></table>";

?>