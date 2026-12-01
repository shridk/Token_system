<?php

include("../model/Model.php");

$id = $_GET['option'];
echo $id;
$sq = mysql_query("select * from dept where dept_no='$id'");

printf( "<option value='All'>All</option>") ;

while($r = mysql_fetch_assoc($sq))
{



$sql = mysql_query("select * from tasks where dept_no='$r[dept_no]' and type='form'");
while($r1 = mysql_fetch_assoc($sql))
{
    $Options = Array ( 
        $id => Array ( 
             $r1['task_name'], 
        ) , 
    ) ; 


    forEach ( $Options [ $_GET [ 'option' ] ] as $Item ) {
        printf ( "<option value='$r1[task_name]'>%s</option>" , $Item , $Item) ;
    }

















}

}

?>