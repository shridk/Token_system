<html>
<body>
<?php
include("../model/Model.php");
$file = $_FILES['my_uploaded_file']['name'];
echo "upload_emp_photo/".$file;
move_uploaded_file($_FILES['my_uploaded_file']['tmp_name'],"../upload_emp_photo/$file");

if($file!='')
{
$_SESSION['file'] = $file;
}
else
{
 $_SESSION['file'] = '';
}
?>
</body>
</html>