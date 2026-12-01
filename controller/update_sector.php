<?php
include("../model/Model.php");
$dbconnection = new Model();
$sector_no = $_POST['sector_no'];
$name_of_sector = $_POST['name_of_sector'];
$dbconnection->update_sector($sector_no,$name_of_sector);

?>