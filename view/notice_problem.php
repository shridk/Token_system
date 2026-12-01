<?php
include("../model/Model.php");
///////////////////////code for general notice//////////////////////////////////
/*$count = 1;
$sql=mysql_query("select * from notice_master where department_id='G'");
while($sq_res = mysql_fetch_assoc($sql))
{
	//echo " ".$sq_res['notice_id']."<br>";
	echo "update notice_master set department_id='General Notice' where notice_id='$sq_res[notice_id]';";
	echo "<br>";
	$count++;
}
	echo "G".$count;
///////////////////////end code for general notice//////////////////////////////////


///////////////////////code for blank name/////////////////////////////////
/*$count = 1;
$sql=mysql_query("select * from notice_master where department_id!='' and department_id!='General Notice' and department_id!='G'");
while($sq_res = mysql_fetch_assoc($sql))
{
	$dept_name=mysql_query("select dept_no,dept_name from dept where dept_name='$sq_res[department_id]'");	
	while($dept_name_res = mysql_fetch_assoc($dept_name))
	{
	//echo " ".$sq_res['notice_id']."<br>";
		echo "update notice_master set department_id='$dept_name_res[dept_no]' where notice_id='$sq_res[notice_id]';";
		echo "<br>";
	}
	$count++;
}
	echo "Name Dept".$count;
///////////////////////end code for name notice/////////////////////////////////


///////////////////////code for blank notice/////////////////////////////////
/*$count = 1;
$sql=mysql_query("select * from notice_master where department_id=''");
while($sq_res = mysql_fetch_assoc($sql))
{
	//$dept_name=mysql_query("select dept_no,dept_name from dept where dept_name='$sq_res[department_id]'");	
	//while($dept_name_res = mysql_fetch_assoc($dept_name))
	//{
	//echo " ".$sq_res['notice_id']."<br>";
		//echo "update notice_master set department_id='$sq_res[dept_no]' where notice_id='$sq_res[notice_id]';";
		//echo "<br>";
	//}
	$count++;
}
	echo "Blank Dept".$count;*/
///////////////////////end code for blank notice/////////////////////////////////

?>
