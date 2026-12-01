<?php

include("../model/Model.php");

$id = $_GET['option'];
echo $id;
$sq = mysql_query("select role from login where emp_no='$id'");
while($r1 = mysql_fetch_assoc($sq))
{
    $Options = Array ( 
        $id => Array ( 
             $r1['role'], 
        ) , 
    ) ; 
    forEach ( $Options [ $_GET [ 'option' ] ] as $Item ) {
        printf ( "<option value='$r1[role]'>%s</option>" , $Item , $Item) ;
    }
}

$xml = simplexml_load_file("roles.xml");
$roles_array = array();
//echo $xml->getName() . "<br />";

foreach($xml->children() as $child)
{  
 // echo "\n".$child->getName();
   array_push($roles_array, $child);
}

$len_roles = sizeof($roles_array);
for($j=0;$j<$len_roles;$j++)
{
   if($roles_array[$j] != $r['role'])
   {
     echo "<option value='$roles_array[$j]'>$roles_array[$j]</option>";
   }
}

?>