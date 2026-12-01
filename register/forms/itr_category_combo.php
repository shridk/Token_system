<?php

include("../model/Model_forms.php");

$id = $_GET['option'];
echo $id;
$sq = mysql_query("select * from $id");

printf ( "<option value='select'>--Select--</option>") ;
while($r1 = mysql_fetch_assoc($sq))
{
    $Options = Array ( 
        $id => Array ( 
             $r1['itr_no'], 
        ) , 
    ) ; 
    forEach ( $Options [ $_GET [ 'option' ] ] as 

$Item ) {
        printf ( "<option value='$r1[itr_no]'>%s</option>" , $Item , $Item) ;
    }
}

?>


