<?php
include("../model/Model.php");
$dbconnection = new Model();

$partners = $_POST['partners'];
$client_id = $_POST['client_id'];

$dbconnection->updatepartners($partners, $client_id);

?>