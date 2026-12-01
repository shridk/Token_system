<?php

include("../model/Model.php");

$id = $_GET['option'];
echo $id;
$sq = mysql_query("select task_id,task_name from tasks where dept_no='$id'");

printf ( "<option value='select'>--Select--</option>") ;
while($r1 = mysql_fetch_assoc($sq))
{
    $Options = Array ( 
        $id => Array ( 
             $r1['task_name'], 
        ) , 
    ) ; 
    forEach ( $Options [ $_GET [ 'option' ] ] as $Item ) {
        printf ( "<option value='$r1[task_id]'>%s</option>" , $Item , $Item) ;
    }
}

?>