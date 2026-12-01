<?php
include("../model/Model.php");
$dbconnect = new Model();


$sector_no = $_POST['sector_no'];
$sr_no = $_POST['sr_no'];
$sub_sector_name = $_POST['sub_sector_name'];
$code = $_POST['code'];
$dbconnect->update_sub_sector($sector_no,$sr_no,$sub_sector_name,$code);

?>