
<?php
$xml = new DOMDocument('1.0', 'utf-8');
$xml->formatOutput = true;
$xml->preserveWhiteSpace = false;
$xml->load("attachment_path_xml.xml");


$arr = array();
$xml_1 = simplexml_load_file("attachment_path_xml.xml");
foreach($xml_1->children() as $child)
{   		
   echo $child;
	$element = $xml->getElementsByTagName($child->getName())->item(0);	
	//echo $database->nodeValue; 
	//if($child->getName() == $_SESSION['company_name'])
	{ 
		//echo $child->getName();
	//	$database = $element->getElementsByTagName('database_name')->item(0);
	//	$attachment_folder = $element->getElementsByTagName('attachment_folder_new_name')->item(0);		
	//	$dbname = $database->nodeValue;
	//	$attachment_folder_name = $attachment_folder->nodeValue;
		
	}
}
?>