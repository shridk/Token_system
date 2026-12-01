<?php 

	include("labels.php");
    $Final_addresses=array();

	// Load the library
	$labels = new Labels;

	// Specify the format
	$config['format'] = 'html';
	//$config['format'] = 'word';
	// Specify the address layout, using HTML <br /> tags to determine line breaks
	// The elements listed here become the address array keys (see below)
	//$config['layout'] = "first_name last_name<br />address_1<br />address_2<br />town<br />county<br />postcode";
	$config['layout'] = "first_name<br />last_name<br />address_1<br />address_2<br />address_3<br />address_4<br />city_pin<br />phone_no";
	$config['$labels_down'] = 6;
	$labels->initialize($config);

	// List the addresses to used on the labels
	// Notice how the array keys correpond to the 'layout' element above
	 include('../model/Model.php');
	//$i=1;
	$count=0;
	$str = '';
	$str1 = '';

$custnames = $_POST['right'];

$arrlen = sizeof($custnames);

for($i=0;$i<$arrlen;$i++)
{
    $sq =mysql_query("select * from customer_master where cust_code='$custnames[$i]'");
	while($m = mysql_fetch_assoc($sq))
	{  
		array_push($Final_addresses, array(    
					'first_name'=>$m['cust_name'],
					'last_name'=>$m['cust_group'],
					'address_1'=>$m['address_1'],
					'address_2'=>$m['address_2'],
					'address_3'=>$m['address_3'],
					'address_4'=>$m['address_4'],
					'city_pin'=>$m['city']." ".$m['pin_code'],
					'phone_no'=>$m['phone_no']."\\".$m['contact_no']."\\".$m['alt_contact_no'],
					
				));
	}
}
	// Output the labels
	$labels->output($Final_addresses);
	
?>