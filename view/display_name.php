<?php
include("../model/Model.php");
$id = $_GET['option'];

$sq = mysql_query("select * from client_info where token_no='$id'");

printf ( "<option value='Select'>Select</option>") ;

while($r = mysql_fetch_assoc($sq))
{
    $Options = Array ( 
        $id => Array ( 
             $r['client_name'], 
        ) , 
    ) ; 
    forEach ( $Options [ $_GET [ 'option' ] ] as $Item ) {
        printf ( "<option value='$r[client_name]'>%s</option>" , $Item , $Item) ;
    }
}

?>