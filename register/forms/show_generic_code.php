<html>
<body>
<tr><td><center>
<?php

$table_name = $_GET['id1'];
$primary_field = $_GET['id2'];
$form = $_GET['id3'];
$client = $_GET['id4'];
$f_year = $_GET['id5'];
$form_name = $_GET['id6'];
$update_file_name = $_GET['id7'];
$cmb = $_GET['id8'];

include("generic_existing_tasks.php"); 
include("complete_forms.php"); 
generic_existing_tasks($table_name, $primary_field, $form, $_SESSION['form_code'], $client, $f_year,'', 'Add');
complete_forms($table_name, $primary_field, $_SESSION['form_code'],'Add');
include("generic_file_upload.php");
generic_file_upload($client, $f_year, $form_name, $update_file_name, $_GET, $cmb, $_SESSION['form_code'],'Add');

?>
</center></td></tr>
</body>
</html>