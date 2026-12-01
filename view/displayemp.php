<?php

include("../model/Model.php");

$id = $_GET['option'];

$sq = mysql_query("select * from emp where dept_no='$id' and  status<>'disabled'");

printf ( "<option value='Select'>Select</option>") ;

while($r = mysql_fetch_assoc($sq))
{
    $Options = Array ( 
        $id => Array ( 
             $r['emp_name'], 
        ) , 
    ) ; 
    forEach ( $Options [ $_GET [ 'option' ] ] as $Item ) {
        printf ( "<option value='$r[emp_name]'>%s</option>" , $Item , $Item) ;
    }
}

?>