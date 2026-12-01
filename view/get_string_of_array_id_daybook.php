<?php

function get_string_of_array_id_daybook($id_array)
{
	if(sizeof($id_array)!=0)
	{
		$string_id = implode(',',$id_array);
	}
	else
	{
	  $string_id = '';		
	}
	return($string_id);
}


?>