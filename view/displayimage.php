<html>
<body>
<tr><td>
<?php
session_start();
echo $_SESSION['file'];

?>
<img align="middle" height="100px;" width="100" src="../upload/<?php echo $_SESSION['file']; ?>" /></td></tr>

</body>
</html>