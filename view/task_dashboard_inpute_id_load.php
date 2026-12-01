
<?php

include("../model/Model.php");

$id = $_GET['option'];
echo $id;
$sq = mysql_query("select distinct(input_type_id) from task_master where input_type='$id'");

printf ( "<option value='select'>--Select--</option>") ;
while($r1 = mysql_fetch_assoc($sq))
{
    $Options = Array ( 
        $id => Array ( 
             $r1['input_type_id'], 
        ) , 
    ) ; 
    forEach ( $Options [ $_GET [ 'option' ] ] as $Item ) {
        printf ( "<option value='$r1[input_type_id]'>%s</option>" , $Item , $Item) ;
    }
}

?>