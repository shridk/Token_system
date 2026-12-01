<?php
/////////////code to download file//////////
$path =$_POST['txt_filepath'];
$filename = $_POST['txt_filename'];
$fullPath = $path.$filename;
if (file_exists($fullPath))
{       
        header('Content-Description: File Transfer'); 
        header('Content-Type: application/octet-stream'); 
        header('Content-Length: ' . filesize($fullPath)); 
        header('Content-Disposition: attachment; filename="' .$filename. '"'); 
		readfile($fullPath);		
        exit();
}
?>

