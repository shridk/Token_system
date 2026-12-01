<?php
error_reporting(E_ALL);

date_default_timezone_set('Europe/London');

/** PHPExcel */
require_once '../Classes/PHPExcel.php';

$objPHPExcel = new PHPExcel();

$objPHPExcel->getProperties()->setCreator("Maarten Balliauw")
							 ->setLastModifiedBy("Maarten Balliauw")
							 ->setTitle("Office 2007 XLSX Test Document")
							 ->setSubject("Office 2007 XLSX Test Document")
							 ->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
							 ->setKeywords("office 2007 openxml php")
							 ->setCategory("Test result file");


// Add some data

$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('B1','Dahotre & Dahotre');
			
$objPHPExcel->getActiveSheet()->getStyle('B1')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('B1')->getFont()->setSize(14);


$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('B2', "Customer Infomation");
			
$objPHPExcel->getActiveSheet()->getStyle('B2')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('B2')->getFont()->setSize(12);



$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A3','Customer Code')
			->setCellValue('B3','Customer Name')
			->setCellValue('C3','Company')
            ->setCellValue('D3','Address 1')
            ->setCellValue('E3','Address 2')
            ->setCellValue('F3','Address 3')
			->setCellValue('G3','Address 4')
			->setCellValue('H3','City')
			->setCellValue('I3','Pin Code')
			->setCellValue('J3','State')
			->setCellValue('K3','Email ID')
			->setCellValue('L3','Contact No.')
			->setCellValue('M3','Alternate Contact No.');
			
			
//mysql_connect('localhost', 'root', 'xampp123');
mysql_connect('localhost', 'root', '');
mysql_select_db('client_token_appdb');


$i =4;
$sq = mysql_query("select * from customer_master");
while($row = mysql_fetch_assoc($sq))
{
 $objPHPExcel->setActiveSheetIndex(0)
    	        ->setCellValue('A'.$i,$row['cust_code'])
				->setCellValue('B'.$i,$row['cust_name'])
				->setCellValue('C'.$i,$row['company'])
				->setCellValue('D'.$i,$row['address_1'])
				->setCellValue('E'.$i,$row['address_2'])
				->setCellValue('F'.$i,$row['address_3'])
				->setCellValue('G'.$i,$row['address_4'])
				->setCellValue('H'.$i,$row['city'])
				->setCellValue('I'.$i,$row['pin_code'])
				->setCellValue('J'.$i,$row['state'])
				->setCellValue('K'.$i,$row['email'])
				->setCellValue('L'.$i,$row['contact_no'])
				->setCellValue('M'.$i,$row['alt_contact_no']);		
			
				$i = $i + 1;
}

$objPHPExcel->getActiveSheet()->setTitle("Customer Infomation");

$objPHPExcel->getActiveSheet()->getStyle('A3')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('B3')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('C3')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('D3')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('E3')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('F3')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('G3')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('H3')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('I3')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('J3')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('K3')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('L3')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('M3')->getFont()->setBold(true);

// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);


// Save Excel 2007 file

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save(str_replace('.php', '.xlsx', __FILE__));


// Echo memory peak usage
echo date('H:i:s') . " Done writing file.\r\n";			
			
			
?>
