<?php
date_default_timezone_set('Asia/Calcutta');
echo "Start Time".date('g:i A')."<br>";
ob_start();
include '../model/split_database.php'; 
$content = ob_get_clean();
$file_name = "Split_Log".date('dMY_g_i_A');
file_put_contents("D:\AadiSoftFileStore\DB_Backup_MySQL_Data\\".$file_name.".htm", $content);
ob_end_flush();
echo "Split completed successfully, Please close the browser and login again<br>";

echo '<a href="D:\AadiSoftFileStore\DB_Backup_MySQL_Data\\'.$file_name.'.htm" target="_blank">Click Here To See History Log Of Split</a>'."<br>";
//exec("E:\AadiSoftFileStore\DB_Backup_MySQL_Data\\".$file_name.".htm");
echo "End Time".date('g:i A')."<br>";


?>

