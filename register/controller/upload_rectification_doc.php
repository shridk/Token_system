<html>
<body>
<?php
include("../model/Model_forms.php");
$file = $_FILES['my_uploaded_file']['name'];

move_uploaded_file($_FILES['my_uploaded_file']['tmp_name'],"../forms_doc/$file");

if($file!='')
{
$_SESSION['file_form'] = $file;
}
else
{
 $_SESSION['file_form'] = '';
}
?>
</body>
</html>